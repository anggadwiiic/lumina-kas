<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Mesin perhitungan laporan keuangan LUMINA.
 * Seluruh rumus mengacu langsung pada workbook LUMINA_SYSTEM_BARUU.xlsm:
 * roll-forward saldo awal, Neraca Lajur, Neraca Saldo, Laba Rugi, Neraca,
 * Buku Besar, Buku Besar Pembantu, dan Analisis Proyek.
 */
class Lumina_report_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('jurnal');
	}

	/**
	 * Ambil konfigurasi kebijakan pembukuan perusahaan (baris id = 1).
	 *
	 * @return object|null
	 */
	public function get_pengaturan()
	{
		return $this->db->get_where('pengaturan', array('id' => 1))->row();
	}

	/**
	 * Klasifikasi grup laporan akun berdasarkan kode akun (sesuai Saldo Awal!V7).
	 *
	 * @param string $kode_akun
	 * @param string $pos_saldo
	 * @return string
	 */
	public function classify_grup($kode_akun, $pos_saldo)
	{
		if ($kode_akun === '' || $pos_saldo === '-') {
			return '-';
		}

		$kode = (int) $kode_akun;
		if ($kode < 1200) {
			return 'LANCAR';
		}
		if ($kode < 2000) {
			return 'TETAP';
		}
		if ($kode < 3000) {
			return 'KEW';
		}
		if ($kode < 4000) {
			return 'EKUITAS';
		}
		if ($kode < 5000) {
			return 'PEND';
		}
		if ($kode < 5200) {
			return 'HPP';
		}
		if ($kode < 6100) {
			return 'BIAYA';
		}
		if ($kode < 6200) {
			return 'PEND';
		}

		return 'BIAYA';
	}

	/**
	 * Hitung saldo awal periode berjalan (per TGL_MULAI) untuk setiap akun.
	 * Rumus Excel (Saldo Awal!G7:H7): saldo awal pembukuan + mutasi jurnal [TGL_AWAL, TGL_MULAI).
	 *
	 * @param string $tgl_awal  Tanggal awal pembukuan (Y-m-d)
	 * @param string $tgl_mulai Tanggal awal bulan periode aktif (Y-m-d)
	 * @return array Daftar akun beserta saldo_awal_debet, saldo_awal_kredit, dan grup_kode
	 */
	public function get_roll_forward_saldo_awal($tgl_awal, $tgl_mulai)
	{
		$akun_list = $this->db
			->select('ka.id, ka.kode_akun, ka.nama_akun, ka.pos_saldo, ka.pos_laporan, ka.grup, ka.kelas, COALESCE(sa.debet, 0) AS sa_debet, COALESCE(sa.kredit, 0) AS sa_kredit')
			->from('kode_akun AS ka')
			->join('saldo_awal_akun AS sa', 'sa.akun_id = ka.id', 'left')
			->where('ka.aktif', 1)
			->order_by('ka.kode_akun', 'ASC')
			->get()
			->result_array();

		$pre_mutasi = $this->_sum_jurnal_per_akun($tgl_awal, $tgl_mulai, FALSE);

		$result = array();
		foreach ($akun_list as $akun) {
			$id = (int) $akun['id'];
			$sa_net = (float) $akun['sa_debet'] - (float) $akun['sa_kredit'];
			$pre_d = isset($pre_mutasi[$id]) ? $pre_mutasi[$id]['debet'] : 0.0;
			$pre_k = isset($pre_mutasi[$id]) ? $pre_mutasi[$id]['kredit'] : 0.0;

			$awal_debet = 0.0;
			$awal_kredit = 0.0;

			if ($akun['pos_saldo'] === 'DEBET') {
				$awal_debet = $sa_net + $pre_d - $pre_k;
			} elseif ($akun['pos_saldo'] === 'KREDIT') {
				$awal_kredit = -$sa_net - $pre_d + $pre_k;
			}

			$grup_kode = ($akun['grup'] && $akun['grup'] !== '-')
				? $akun['grup']
				: $this->classify_grup($akun['kode_akun'], $akun['pos_saldo']);

			$result[$id] = array(
				'id'                => $id,
				'kode_akun'         => $akun['kode_akun'],
				'nama_akun'         => $akun['nama_akun'],
				'pos_saldo'         => $akun['pos_saldo'],
				'pos_laporan'       => $akun['pos_laporan'],
				'grup'              => $grup_kode,
				'kelas'             => $akun['kelas'],
				'saldo_awal_debet'  => round($awal_debet, 2),
				'saldo_awal_kredit' => round($awal_kredit, 2),
			);
		}

		return $result;
	}

	/**
	 * Hitung Neraca Lajur 10 kolom (NS, Penyesuaian, NSD, Laba Rugi, Neraca)
	 * untuk periode [TGL_MULAI, TGL_LAP].
	 *
	 * @param string $tgl_awal
	 * @param string $tgl_mulai
	 * @param string $tgl_lap
	 * @return array ['rows' => ..., 'totals' => ...]
	 */
	public function get_neraca_lajur($tgl_awal, $tgl_mulai, $tgl_lap)
	{
		$saldo_awal = $this->get_roll_forward_saldo_awal($tgl_awal, $tgl_mulai);
		$mutasi = $this->_sum_jurnal_per_akun($tgl_mulai, $tgl_lap, TRUE);

		$rows = array();
		$totals = array(
			'ns_debet'      => 0.0,
			'ns_kredit'     => 0.0,
			'adj_debet'     => 0.0,
			'adj_kredit'    => 0.0,
			'nsd_debet'     => 0.0,
			'nsd_kredit'    => 0.0,
			'lr_debet'      => 0.0,
			'lr_kredit'     => 0.0,
			'neraca_debet'  => 0.0,
			'neraca_kredit' => 0.0,
		);

		foreach ($saldo_awal as $id => $akun) {
			$mut_d = isset($mutasi[$id]) ? $mutasi[$id]['debet'] : 0.0;
			$mut_k = isset($mutasi[$id]) ? $mutasi[$id]['kredit'] : 0.0;

			// Di LUMINA terbaru, jurnal ADJ sudah digabung ke jurnal_umum (Jurnal Penyesuaian diarsipkan),
			// sehingga kolom Neraca Saldo mencakup seluruh mutasi periode berjalan (sesuai Neraca Lajur!E7:F7).
			$ns_debet = 0.0;
			$ns_kredit = 0.0;
			if ($akun['pos_saldo'] === 'DEBET') {
				$ns_debet = $akun['saldo_awal_debet'] + $mut_d - $mut_k;
			} elseif ($akun['pos_saldo'] === 'KREDIT') {
				$ns_kredit = $akun['saldo_awal_kredit'] - $mut_d + $mut_k;
			}

			$adj_debet = 0.0;
			$adj_kredit = 0.0;
			$net_nsd = $ns_debet - $ns_kredit + $adj_debet - $adj_kredit;
			$nsd_debet = max($net_nsd, 0.0);
			$nsd_kredit = max(-$net_nsd, 0.0);

			$is_lr = ($akun['pos_laporan'] === 'LABA RUGI');
			$is_neraca = ($akun['pos_laporan'] === 'NERACA' || $akun['pos_laporan'] === 'LAPORAN PERUBAHAN EKUITAS');

			$lr_debet = $is_lr ? $nsd_debet : 0.0;
			$lr_kredit = $is_lr ? $nsd_kredit : 0.0;
			$neraca_debet = $is_neraca ? $nsd_debet : 0.0;
			$neraca_kredit = $is_neraca ? $nsd_kredit : 0.0;

			$row = array(
				'id'            => $id,
				'kode_akun'     => $akun['kode_akun'],
				'nama_akun'     => $akun['nama_akun'],
				'pos_saldo'     => $akun['pos_saldo'],
				'pos_laporan'   => $akun['pos_laporan'],
				'grup'          => $akun['grup'],
				'ns_debet'      => $ns_debet,
				'ns_kredit'     => $ns_kredit,
				'adj_debet'     => $adj_debet,
				'adj_kredit'    => $adj_kredit,
				'nsd_debet'     => $nsd_debet,
				'nsd_kredit'    => $nsd_kredit,
				'lr_debet'      => $lr_debet,
				'lr_kredit'     => $lr_kredit,
				'neraca_debet'  => $neraca_debet,
				'neraca_kredit' => $neraca_kredit,
			);

			$rows[] = $row;
			foreach ($totals as $key => $_) {
				$totals[$key] += $row[$key];
			}
		}

		return array(
			'rows'   => $rows,
			'totals' => $totals,
		);
	}

	/**
	 * Hitung Neraca Saldo periode [TGL_MULAI, TGL_LAP].
	 *
	 * @param string $tgl_awal
	 * @param string $tgl_mulai
	 * @param string $tgl_lap
	 * @return array
	 */
	public function get_neraca_saldo($tgl_awal, $tgl_mulai, $tgl_lap)
	{
		$lajur = $this->get_neraca_lajur($tgl_awal, $tgl_mulai, $tgl_lap);
		$rows = array();

		foreach ($lajur['rows'] as $r) {
			$rows[] = array(
				'kode_akun' => $r['kode_akun'],
				'nama_akun' => $r['nama_akun'],
				'debet'     => $r['ns_debet'],
				'kredit'    => $r['ns_kredit'],
			);
		}

		$total_debet = $lajur['totals']['ns_debet'];
		$total_kredit = $lajur['totals']['ns_kredit'];
		$selisih = round($total_debet - $total_kredit, 0);

		return array(
			'rows'         => $rows,
			'total_debet'  => $total_debet,
			'total_kredit' => $total_kredit,
			'selisih'      => $selisih,
			'seimbang'     => ($selisih == 0.0),
		);
	}

	/**
	 * Hitung Laporan Laba Rugi (Pendapatan, HPP, Biaya Operasional & Lainnya, Laba Bersih).
	 *
	 * @param string $tgl_awal
	 * @param string $tgl_mulai
	 * @param string $tgl_lap
	 * @return array
	 */
	public function get_laba_rugi($tgl_awal, $tgl_mulai, $tgl_lap)
	{
		$lajur = $this->get_neraca_lajur($tgl_awal, $tgl_mulai, $tgl_lap);

		$pendapatan = array();
		$hpp = array();
		$biaya = array();
		$total_pendapatan = 0.0;
		$total_hpp = 0.0;
		$total_biaya = 0.0;

		foreach ($lajur['rows'] as $r) {
			if ($r['pos_laporan'] !== 'LABA RUGI') {
				continue;
			}

			if ($r['grup'] === 'PEND') {
				$jumlah = $r['lr_kredit'] - $r['lr_debet'];
				$pendapatan[] = array(
					'kode_akun' => $r['kode_akun'],
					'nama_akun' => $r['nama_akun'],
					'jumlah'    => $jumlah,
				);
				$total_pendapatan += $jumlah;
			} elseif ($r['grup'] === 'HPP') {
				$jumlah = $r['lr_debet'] - $r['lr_kredit'];
				$hpp[] = array(
					'kode_akun' => $r['kode_akun'],
					'nama_akun' => $r['nama_akun'],
					'jumlah'    => $jumlah,
				);
				$total_hpp += $jumlah;
			} elseif ($r['grup'] === 'BIAYA') {
				$jumlah = $r['lr_debet'] - $r['lr_kredit'];
				$biaya[] = array(
					'kode_akun' => $r['kode_akun'],
					'nama_akun' => $r['nama_akun'],
					'jumlah'    => $jumlah,
				);
				$total_biaya += $jumlah;
			}
		}

		$laba_bersih = $total_pendapatan - $total_hpp - $total_biaya;

		return array(
			'pendapatan'       => $pendapatan,
			'hpp'              => $hpp,
			'biaya'            => $biaya,
			'total_pendapatan' => $total_pendapatan,
			'total_hpp'        => $total_hpp,
			'total_biaya'      => $total_biaya,
			'laba_bersih'      => $laba_bersih,
		);
	}

	/**
	 * Hitung Laporan Neraca (Aset Lancar, Aset Tetap, Liabilitas, Ekuitas + Laba Berjalan).
	 *
	 * @param string $tgl_awal
	 * @param string $tgl_mulai
	 * @param string $tgl_lap
	 * @return array
	 */
	public function get_neraca($tgl_awal, $tgl_mulai, $tgl_lap)
	{
		$lajur = $this->get_neraca_lajur($tgl_awal, $tgl_mulai, $tgl_lap);
		$laba_rugi = $this->get_laba_rugi($tgl_awal, $tgl_mulai, $tgl_lap);

		$aset_lancar = array();
		$aset_tetap = array();
		$liabilitas = array();
		$ekuitas = array();

		$total_aset_lancar = 0.0;
		$total_aset_tetap = 0.0;
		$total_liabilitas = 0.0;
		$total_ekuitas = 0.0;

		foreach ($lajur['rows'] as $r) {
			if ($r['grup'] === 'LANCAR') {
				$jumlah = $r['neraca_debet'] - $r['neraca_kredit'];
				$aset_lancar[] = array(
					'kode_akun' => $r['kode_akun'],
					'nama_akun' => $r['nama_akun'],
					'jumlah'    => $jumlah,
				);
				$total_aset_lancar += $jumlah;
			} elseif ($r['grup'] === 'TETAP') {
				$jumlah = $r['neraca_debet'] - $r['neraca_kredit'];
				$aset_tetap[] = array(
					'kode_akun' => $r['kode_akun'],
					'nama_akun' => $r['nama_akun'],
					'jumlah'    => $jumlah,
				);
				$total_aset_tetap += $jumlah;
			} elseif ($r['grup'] === 'KEW') {
				$jumlah = $r['neraca_kredit'] - $r['neraca_debet'];
				$liabilitas[] = array(
					'kode_akun' => $r['kode_akun'],
					'nama_akun' => $r['nama_akun'],
					'jumlah'    => $jumlah,
				);
				$total_liabilitas += $jumlah;
			} elseif ($r['grup'] === 'EKUITAS') {
				$jumlah = $r['neraca_kredit'] - $r['neraca_debet'];
				$ekuitas[] = array(
					'kode_akun' => $r['kode_akun'],
					'nama_akun' => $r['nama_akun'],
					'jumlah'    => $jumlah,
				);
				$total_ekuitas += $jumlah;
			}
		}

		$laba_berjalan = $laba_rugi['laba_bersih'];
		$total_ekuitas += $laba_berjalan;
		$total_aset = $total_aset_lancar + $total_aset_tetap;
		$total_pasiva = $total_liabilitas + $total_ekuitas;
		$selisih = round($total_aset - $total_pasiva, 0);

		return array(
			'aset_lancar'       => $aset_lancar,
			'aset_tetap'        => $aset_tetap,
			'liabilitas'        => $liabilitas,
			'ekuitas'           => $ekuitas,
			'laba_berjalan'     => $laba_berjalan,
			'total_aset_lancar' => $total_aset_lancar,
			'total_aset_tetap'  => $total_aset_tetap,
			'total_aset'        => $total_aset,
			'total_liabilitas'  => $total_liabilitas,
			'total_ekuitas'     => $total_ekuitas,
			'total_pasiva'      => $total_pasiva,
			'selisih'           => $selisih,
			'seimbang'          => ($selisih == 0.0),
		);
	}

	/**
	 * Ambil Buku Besar untuk satu akun (Saldo Awal roll-forward + mutasi kronologis periode aktif).
	 *
	 * @param int    $akun_id
	 * @param string $tgl_awal
	 * @param string $tgl_mulai
	 * @param string $tgl_lap
	 * @return array
	 */
	public function get_buku_besar($akun_id, $tgl_awal, $tgl_mulai, $tgl_lap)
	{
		$saldo_awal_all = $this->get_roll_forward_saldo_awal($tgl_awal, $tgl_mulai);
		$akun = isset($saldo_awal_all[(int) $akun_id]) ? $saldo_awal_all[(int) $akun_id] : NULL;

		if (! $akun) {
			return array('akun' => NULL, 'saldo_awal' => 0.0, 'entries' => array(), 'saldo_akhir' => 0.0);
		}

		$saldo_awal = $akun['saldo_awal_debet'] + $akun['saldo_awal_kredit'];
		$sql = "SELECT tanggal, no_jurnal, bukti_transaksi, keterangan, debet, kredit
				FROM " . v_jurnal_umum_sql() . "
				WHERE akun_id = ?
				  AND tanggal >= ?
				  AND tanggal <= ?
				ORDER BY tanggal ASC, jurnal_umum_id ASC, baris_ke ASC";
		$mutasi = $this->db
			->query($sql, array((int) $akun_id, $tgl_mulai, $tgl_lap))
			->result_array();

		$saldo = $saldo_awal;
		$entries = array();
		foreach ($mutasi as $row) {
			$d = (float) $row['debet'];
			$k = (float) $row['kredit'];
			$saldo += ($akun['pos_saldo'] === 'DEBET') ? ($d - $k) : ($k - $d);

			$entries[] = array(
				'tanggal'         => $row['tanggal'],
				'no_jurnal'       => $row['no_jurnal'],
				'bukti_transaksi' => $row['bukti_transaksi'] ? $row['bukti_transaksi'] : $row['no_jurnal'],
				'keterangan'      => $row['keterangan'],
				'debet'           => $d,
				'kredit'          => $k,
				'saldo'           => $saldo,
			);
		}

		return array(
			'akun'        => $akun,
			'saldo_awal'  => $saldo_awal,
			'entries'     => $entries,
			'saldo_akhir' => $saldo,
		);
	}

	/**
	 * Ambil Buku Besar Pembantu (Piutang/Utang) untuk satu pihak (kode_bantu_id).
	 *
	 * @param int    $kode_bantu_id
	 * @param string $tgl_awal
	 * @param string $tgl_mulai
	 * @param string $tgl_lap
	 * @return array
	 */
	public function get_buku_besar_pembantu($kode_bantu_id, $tgl_awal, $tgl_mulai, $tgl_lap)
	{
		$pihak = $this->db
			->select('kb.id, kb.kode_bantu, kb.nama, kb.status, COALESCE(sa.saldo_awal, 0) AS sa_dasar')
			->from('kode_bantu AS kb')
			->join('saldo_awal_bantu AS sa', 'sa.kode_bantu_id = kb.id', 'left')
			->where('kb.id', (int) $kode_bantu_id)
			->get()
			->row_array();

		if (! $pihak) {
			return array('pihak' => NULL, 'saldo_awal' => 0.0, 'entries' => array(), 'saldo_akhir' => 0.0);
		}

		$sql_pre = "SELECT COALESCE(SUM(debet), 0) AS d, COALESCE(SUM(kredit), 0) AS k
					FROM " . v_jurnal_umum_sql() . "
					WHERE kode_bantu_id = ?
					  AND tanggal >= ?
					  AND tanggal < ?";
		$pre = $this->db
			->query($sql_pre, array((int) $kode_bantu_id, $tgl_awal, $tgl_mulai))
			->row();

		$pre_d = $pre ? (float) $pre->d : 0.0;
		$pre_k = $pre ? (float) $pre->k : 0.0;
		$is_piutang = ($pihak['status'] === 'PIUTANG');
		$saldo_awal = (float) $pihak['sa_dasar'] + ($is_piutang ? ($pre_d - $pre_k) : ($pre_k - $pre_d));

		$sql_mutasi = "SELECT tanggal, no_jurnal, bukti_transaksi, keterangan, debet, kredit
					   FROM " . v_jurnal_umum_sql() . "
					   WHERE kode_bantu_id = ?
						 AND tanggal >= ?
						 AND tanggal <= ?
					   ORDER BY tanggal ASC, jurnal_umum_id ASC, baris_ke ASC";
		$mutasi = $this->db
			->query($sql_mutasi, array((int) $kode_bantu_id, $tgl_mulai, $tgl_lap))
			->result_array();

		$saldo = $saldo_awal;
		$entries = array();
		foreach ($mutasi as $row) {
			$d = (float) $row['debet'];
			$k = (float) $row['kredit'];
			$saldo += $is_piutang ? ($d - $k) : ($k - $d);

			$entries[] = array(
				'tanggal'         => $row['tanggal'],
				'no_jurnal'       => $row['no_jurnal'],
				'bukti_transaksi' => $row['bukti_transaksi'] ? $row['bukti_transaksi'] : $row['no_jurnal'],
				'keterangan'      => $row['keterangan'],
				'debet'           => $d,
				'kredit'          => $k,
				'saldo'           => $saldo,
			);
		}

		return array(
			'pihak'       => $pihak,
			'saldo_awal'  => $saldo_awal,
			'entries'     => $entries,
			'saldo_akhir' => $saldo,
		);
	}

	/**
	 * Hitung Analisis Keuntungan Proyek / Kegiatan (sesuai sheet Analisis Proyek).
	 *
	 * @param string $dari_tgl
	 * @param string $sampai_tgl
	 * @return array
	 */
	public function get_analisis_proyek($dari_tgl, $sampai_tgl)
	{
		$proyek_list = $this->db
			->select('id, nama_proyek')
			->from('daftar_proyek')
			->where('aktif', 1)
			->order_by('id', 'ASC')
			->get()
			->result_array();

		$trx_rows = $this->db
			->select('t.proyek_id, jt.kelas_lr, COUNT(t.id) AS jumlah_trx, COALESCE(SUM(t.nominal_dicatat), 0) AS total_nominal')
			->from('input_transaksi AS t')
			->join('jenis_transaksi AS jt', 'jt.id = t.jenis_transaksi_id', 'inner')
			->where('t.status', 'OK')
			->where('t.tanggal >=', $dari_tgl)
			->where('t.tanggal <=', $sampai_tgl)
			->where_in('jt.kelas_lr', array('PEND', 'BEBAN'))
			->group_by('t.proyek_id, jt.kelas_lr')
			->get()
			->result_array();

		$by_proyek = array();
		$unassigned_pend = 0.0;
		$unassigned_beban = 0.0;
		$unassigned_trx = 0;

		foreach ($trx_rows as $tr) {
			$pid = $tr['proyek_id'] ? (int) $tr['proyek_id'] : 0;
			$nom = (float) $tr['total_nominal'];
			$cnt = (int) $tr['jumlah_trx'];
			if ($pid === 0) {
				if ($tr['kelas_lr'] === 'PEND') {
					$unassigned_pend += $nom;
				} else {
					$unassigned_beban += $nom;
				}
				$unassigned_trx += $cnt;
			} else {
				if (! isset($by_proyek[$pid])) {
					$by_proyek[$pid] = array('pend' => 0.0, 'beban' => 0.0, 'trx' => 0);
				}
				if ($tr['kelas_lr'] === 'PEND') {
					$by_proyek[$pid]['pend'] += $nom;
				} else {
					$by_proyek[$pid]['beban'] += $nom;
				}
				$by_proyek[$pid]['trx'] += $cnt;
			}
		}

		$rows = array();
		$tot_pend = 0.0;
		$tot_beban = 0.0;

		foreach ($proyek_list as $p) {
			$pid = (int) $p['id'];
			$pend = isset($by_proyek[$pid]) ? $by_proyek[$pid]['pend'] : 0.0;
			$beban = isset($by_proyek[$pid]) ? $by_proyek[$pid]['beban'] : 0.0;
			$trx = isset($by_proyek[$pid]) ? $by_proyek[$pid]['trx'] : 0;
			$laba = $pend - $beban;
			$tot_pend += $pend;
			$tot_beban += $beban;

			$rows[] = array(
				'nama_proyek' => $p['nama_proyek'],
				'pendapatan'  => $pend,
				'beban'       => $beban,
				'laba'        => $laba,
				'margin'      => ($pend > 0.0) ? ($laba / $pend) : NULL,
				'jumlah_trx'  => $trx,
			);
		}

		$unassigned_laba = $unassigned_pend - $unassigned_beban;
		$tot_pend += $unassigned_pend;
		$tot_beban += $unassigned_beban;
		$tot_laba = $tot_pend - $tot_beban;

		$rows[] = array(
			'nama_proyek' => 'Tidak diberi proyek (transaksi)',
			'pendapatan'  => $unassigned_pend,
			'beban'       => $unassigned_beban,
			'laba'        => $unassigned_laba,
			'margin'      => ($unassigned_pend > 0.0) ? ($unassigned_laba / $unassigned_pend) : NULL,
			'jumlah_trx'  => $unassigned_trx,
		);

		foreach ($rows as &$r) {
			$r['kontribusi'] = ($tot_laba != 0.0) ? ($r['laba'] / $tot_laba) : 0.0;
		}
		unset($r);

		// Rekonsiliasi dengan Jurnal Umum (termasuk penyusutan & penyesuaian)
		$sql_ju = "SELECT ka.grup, COALESCE(SUM(v_jurnal_umum.debet), 0) AS d, COALESCE(SUM(v_jurnal_umum.kredit), 0) AS k
				   FROM " . v_jurnal_umum_sql() . "
				   INNER JOIN kode_akun AS ka ON ka.id = v_jurnal_umum.akun_id
				   WHERE v_jurnal_umum.tanggal >= ?
					 AND v_jurnal_umum.tanggal <= ?
					 AND ka.grup IN ('PEND', 'HPP', 'BIAYA')
				   GROUP BY ka.grup";
		$ju_rows = $this->db
			->query($sql_ju, array($dari_tgl, $sampai_tgl))
			->result_array();

		$ju_pend = 0.0;
		$ju_beban = 0.0;
		foreach ($ju_rows as $jr) {
			if ($jr['grup'] === 'PEND') {
				$ju_pend += (float) $jr['k'] - (float) $jr['d'];
			} else {
				$ju_beban += (float) $jr['d'] - (float) $jr['k'];
			}
		}

		return array(
			'rows'            => $rows,
			'total_pend'      => $tot_pend,
			'total_beban'     => $tot_beban,
			'total_laba'      => $tot_laba,
			'ju_pend'         => $ju_pend,
			'ju_beban'        => $ju_beban,
			'ju_laba'         => $ju_pend - $ju_beban,
			'unalloc_pend'    => $ju_pend - $tot_pend,
			'unalloc_beban'   => $ju_beban - $tot_beban,
			'unalloc_laba'    => ($ju_pend - $ju_beban) - $tot_laba,
		);
	}

	/**
	 * Ambil daftar anggaran beserta realisasi aktual dari jurnal dan status selisihnya.
	 * Realisasi dihitung per (tahun, bulan, akun, proyek) dari jurnal_umum/detail_jurnal_umum
	 * sehingga transaksi batal (COR) otomatis saling meniadakan.
	 *
	 * @param int|null $tahun Filter tahun (opsional)
	 * @param int|null $bulan Filter bulan 1..12 (opsional)
	 * @return array
	 */
	public function get_anggaran_realisasi($tahun = NULL, $bulan = NULL)
	{
		$def_proyek = $this->db->get_where('daftar_proyek', array('proyek_umum_default' => 1))->row();
		$default_proyek_id = $def_proyek ? (int) $def_proyek->id : 6;

		$this->db
			->select('a.*, ka.kode_akun, ka.nama_akun, ka.pos_saldo, ka.pos_laporan, p.nama_proyek')
			->from('anggaran AS a')
			->join('kode_akun AS ka', 'ka.id = a.akun_id', 'left')
			->join('daftar_proyek AS p', 'p.id = a.proyek_id', 'left');

		if (! empty($tahun)) {
			$this->db->where('a.tahun', (int) $tahun);
		}
		if (! empty($bulan)) {
			$this->db->where('a.bulan', (int) $bulan);
		}

		$budgets = $this->db
			->order_by('a.tahun', 'DESC')
			->order_by('a.bulan', 'DESC')
			->order_by('ka.kode_akun', 'ASC')
			->order_by('p.nama_proyek', 'ASC')
			->get()
			->result_array();

		if (empty($budgets)) {
			return array();
		}

		$this->db
			->select('YEAR(ju.tanggal) AS thn, MONTH(ju.tanggal) AS bln, jd.akun_id, COALESCE(t.proyek_id, ' . $default_proyek_id . ') AS pid, COALESCE(SUM(jd.debet), 0) AS total_debet, COALESCE(SUM(jd.kredit), 0) AS total_kredit', FALSE)
			->from('detail_jurnal_umum AS jd')
			->join('jurnal_umum AS ju', 'ju.id = jd.jurnal_umum_id', 'inner')
			->join('input_transaksi AS t', 't.id = ju.transaksi_id', 'left');

		if (! empty($tahun)) {
			$this->db->where('YEAR(ju.tanggal)', (int) $tahun, FALSE);
		}
		if (! empty($bulan)) {
			$this->db->where('MONTH(ju.tanggal)', (int) $bulan, FALSE);
		}

		$actuals = $this->db
			->group_by('YEAR(ju.tanggal), MONTH(ju.tanggal), jd.akun_id, COALESCE(t.proyek_id, ' . $default_proyek_id . ')', FALSE)
			->get()
			->result_array();

		$actual_map = array();
		foreach ($actuals as $act) {
			$key = ((int) $act['thn']) . ':' . ((int) $act['bln']) . ':' . ((int) $act['akun_id']) . ':' . ((int) $act['pid']);
			$actual_map[$key] = array(
				'debet'  => (float) $act['total_debet'],
				'kredit' => (float) $act['total_kredit'],
			);
		}

		$rows = array();
		foreach ($budgets as $b) {
			$key = ((int) $b['tahun']) . ':' . ((int) $b['bulan']) . ':' . ((int) $b['akun_id']) . ':' . ((int) $b['proyek_id']);
			$d = isset($actual_map[$key]) ? $actual_map[$key]['debet'] : 0.0;
			$k = isset($actual_map[$key]) ? $actual_map[$key]['kredit'] : 0.0;

			$is_kredit = ($b['pos_saldo'] === 'KREDIT');
			$realisasi = $is_kredit ? ($k - $d) : ($d - $k);
			$target = (float) $b['nilai_anggaran'];
			$selisih = $is_kredit ? ($realisasi - $target) : ($target - $realisasi);
			$persen = ($target > 0.0) ? (($realisasi / $target) * 100.0) : 0.0;

			if ($is_kredit) {
				$status_label = ($realisasi >= $target) ? 'Tercapai' : 'Di Bawah Target';
				$badge_class = ($realisasi >= $target) ? 'badge-success' : 'badge-warning';
			} else {
				$status_label = ($realisasi <= $target) ? 'Aman / Hemat' : 'Melebihi Batas';
				$badge_class = ($realisasi <= $target) ? 'badge-success' : 'badge-danger';
			}

			$b['realisasi']    = $realisasi;
			$b['selisih']      = $selisih;
			$b['persen']       = $persen;
			$b['status_label'] = $status_label;
			$b['badge_class']  = $badge_class;
			$rows[] = $b;
		}

		return $rows;
	}

	/**
	 * Jumlahkan mutasi debet & kredit per akun dalam rentang tanggal tertentu.
	 *
	 * @param string $start_date        Batas bawah inklusif (>=)
	 * @param string $end_date          Batas atas
	 * @param bool   $inclusive_end     TRUE untuk <= $end_date, FALSE untuk < $end_date
	 * @return array<int, array{debet: float, kredit: float}>
	 */
	private function _sum_jurnal_per_akun($start_date, $end_date, $inclusive_end = TRUE)
	{
		$op_end = $inclusive_end ? '<=' : '<';
		$sql = "SELECT akun_id, COALESCE(SUM(debet), 0) AS total_debet, COALESCE(SUM(kredit), 0) AS total_kredit
				FROM " . v_jurnal_umum_sql() . "
				WHERE tanggal >= ?
				  AND tanggal " . $op_end . " ?
				GROUP BY akun_id";

		$rows = $this->db
			->query($sql, array($start_date, $end_date))
			->result_array();

		$map = array();
		foreach ($rows as $row) {
			$map[(int) $row['akun_id']] = array(
				'debet'  => (float) $row['total_debet'],
				'kredit' => (float) $row['total_kredit'],
			);
		}

		return $map;
	}

	/**
	 * Hitung status peringatan jatuh tempo untuk satu baris faktur piutang/utang.
	 *
	 * @param array       $row             Data faktur (status_faktur, sisa, jatuh_tempo).
	 * @param int         $hari_peringatan Ambang hari peringatan sebelum jatuh tempo (default 7).
	 * @param string|null $tgl_acuan       Tanggal acuan YYYY-MM-DD (default hari ini WIB).
	 * @return array{level: string, label: string}
	 */
	public function hitung_status_tempo($row, $hari_peringatan = 7, $tgl_acuan = NULL)
	{
		$hari_peringatan = max(1, (int) $hari_peringatan);
		$tgl_acuan = $tgl_acuan ? $tgl_acuan : date('Y-m-d');
		$status = isset($row['status_faktur']) ? strtoupper((string) $row['status_faktur']) : '';
		$sisa = isset($row['sisa']) ? (float) $row['sisa'] : 0.0;
		$jatuh_tempo = isset($row['jatuh_tempo']) ? trim((string) $row['jatuh_tempo']) : '';

		if ($status === 'LUNAS' || $status === 'DIBATALKAN' || $sisa <= 0.0) {
			return array('level' => 'done', 'label' => ($status === 'DIBATALKAN' ? 'Dibatalkan' : 'Selesai'));
		}

		if ($jatuh_tempo === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $jatuh_tempo)) {
			return array('level' => 'none', 'label' => 'Tanpa Tempo');
		}

		$selisih_hari = (int) floor((strtotime($jatuh_tempo) - strtotime($tgl_acuan)) / 86400);

		if ($selisih_hari < 0) {
			return array('level' => 'overdue', 'label' => 'Lewat ' . abs($selisih_hari) . ' Hari');
		}
		if ($selisih_hari === 0) {
			return array('level' => 'due_soon', 'label' => 'Jatuh Tempo Hari Ini');
		}
		if ($selisih_hari <= $hari_peringatan) {
			return array('level' => 'due_soon', 'label' => 'H-' . $selisih_hari . ' Tempo');
		}

		return array('level' => 'ok', 'label' => 'Aman (' . $selisih_hari . ' hr)');
	}

	/**
	 * Ambil ringkasan jumlah faktur piutang/utang yang lewat atau mendekati jatuh tempo.
	 *
	 * @param int         $hari_peringatan Ambang hari peringatan dari pengaturan.
	 * @param string|null $tgl_acuan       Tanggal acuan YYYY-MM-DD (default hari ini WIB).
	 * @return array{lewat: int, mendekati: int, batas_hari: int}
	 */
	public function get_ringkasan_tempo($hari_peringatan = 7, $tgl_acuan = NULL)
	{
		$hari_peringatan = max(1, (int) $hari_peringatan);
		$rows = $this->db
			->select('jatuh_tempo, status_faktur, (nilai_faktur - nilai_dibayar) AS sisa')
			->from('piutang_utang')
			->where_not_in('status_faktur', array('LUNAS', 'DIBATALKAN'))
			->get()
			->result_array();

		$lewat = 0;
		$mendekati = 0;
		foreach ($rows as $r) {
			$info = $this->hitung_status_tempo($r, $hari_peringatan, $tgl_acuan);
			if ($info['level'] === 'overdue') {
				$lewat++;
			} elseif ($info['level'] === 'due_soon') {
				$mendekati++;
			}
		}

		return array(
			'lewat'      => $lewat,
			'mendekati'  => $mendekati,
			'batas_hari' => $hari_peringatan,
		);
	}
}
