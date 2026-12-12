<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model pengelolaan Aset Tetap dan mesin Penyusutan Otomatis LUMINA.
 *
 * Mengimplementasikan aturan pada sheet `Daftar Aset Tetap`, `Penyusutan`,
 * dan `Pengaturan!D7:D13` di workbook LUMINA_SYSTEM_BARUU.xlsm:
 * - Metode Garis Lurus dengan konvensi bulan penuh (mulai bulan perolehan).
 * - Rumus susut/bulan: ROUND((harga_perolehan - nilai_residu) / (umur_tahun * 12), 0).
 * - Batas posting otomatis: DEP_POST = MAX(TGL_LAP, EOMONTH(MAX(tgl_transaksi_OK), 0)).
 * - Idempoten: satu aset hanya memiliki maksimal satu jurnal DEP per bulan.
 */
class Lumina_aset_model extends CI_Model
{
	/**
	 * Hitung penyusutan bulanan menggunakan metode Garis Lurus.
	 *
	 * @param float $harga_perolehan
	 * @param float $nilai_residu
	 * @param int   $umur_tahun
	 * @return float
	 */
	public function calculate_monthly_depreciation($harga_perolehan, $nilai_residu, $umur_tahun)
	{
		$bulan_total = max(1, (int) $umur_tahun * 12);
		$dasar_susut = max(0.0, (float) $harga_perolehan - (float) $nilai_residu);
		return (float) round($dasar_susut / $bulan_total, 0);
	}

	/**
	 * Hasilkan kode aset berikutnya dengan format ASET-XXX.
	 *
	 * @return string
	 */
	public function generate_next_kode_aset()
	{
		$rows = $this->db->select('kode_aset')->from('daftar_aset_tetap')->get()->result_array();
		$max_num = 0;
		foreach ($rows as $r) {
			if (preg_match('/(\d+)$/', $r['kode_aset'], $m)) {
				$num = (int) $m[1];
				if ($num > $max_num) {
					$max_num = $num;
				}
			}
		}
		return 'ASET-' . str_pad((string) ($max_num + 1), 3, '0', STR_PAD_LEFT);
	}

	/**
	 * Daftarkan aset tetap baru secara otomatis dari transaksi Pembelian Aset Tetap.
	 *
	 * @param int        $transaksi_beli_id ID baris pada tabel input_transaksi
	 * @param string     $nama_aset         Nama aset (diambil dari keterangan transaksi)
	 * @param int        $kategori_aset_id  ID kategori pada tabel kategori_aset
	 * @param string     $tgl_perolehan     Tanggal pembelian (Y-m-d)
	 * @param float      $harga_perolehan   Harga perolehan (>= batas_kapitalisasi)
	 * @param int|null   $umur_tahun        Umur manfaat dalam tahun dari input transaksi
	 * @param float|null $nilai_residu      Nilai residu (Rp) dari input transaksi
	 * @return int       ID aset yang baru dibuat
	 */
	public function register_from_transaksi($transaksi_beli_id, $nama_aset, $kategori_aset_id, $tgl_perolehan, $harga_perolehan, $umur_tahun = NULL, $nilai_residu = NULL)
	{
		$kategori = $this->db->get_where('kategori_aset', array('id' => (int) $kategori_aset_id))->row();
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();

		if (! $kategori) {
			throw new RuntimeException('Kategori aset tidak ditemukan.');
		}

		$harga_perolehan = round((float) $harga_perolehan, 2);
		$umur_default = ($pengaturan && (int) $pengaturan->umur_manfaat_default > 0)
			? (int) $pengaturan->umur_manfaat_default
			: 4;

		// Prioritaskan umur_tahun dari form transaksi; fallback ke kategori lalu pengaturan default
		if ($umur_tahun !== NULL && (int) $umur_tahun > 0) {
			$umur_final = (int) $umur_tahun;
		} elseif ((int) $kategori->umur_tahun > 0) {
			$umur_final = (int) $kategori->umur_tahun;
		} else {
			$umur_final = $umur_default;
		}

		// Prioritaskan nominal nilai_residu (Rp) dari form transaksi; fallback ke persentase kategori (0%)
		if ($nilai_residu !== NULL) {
			$residu_final = round(max(0.0, (float) $nilai_residu), 2);
		} else {
			$residu_persen = (float) $kategori->residu_persen;
			$residu_final = (float) round($harga_perolehan * ($residu_persen / 100.0), 0);
		}

		if ($residu_final >= $harga_perolehan) {
			throw new RuntimeException('Nilai residu harus lebih kecil daripada harga perolehan aset.');
		}

		$susut_per_bulan = $this->calculate_monthly_depreciation($harga_perolehan, $residu_final, $umur_final);

		// Konvensi bulan penuh: penyusutan dimulai pada awal bulan tanggal perolehan.
		$mulai_disusutkan = date('Y-m-01', strtotime($tgl_perolehan));

		$data = array(
			'kode_aset'         => $this->generate_next_kode_aset(),
			'nama_aset'         => $nama_aset,
			'kategori_aset_id'  => (int) $kategori_aset_id,
			'sumber'            => 'Transaksi',
			'transaksi_beli_id' => (int) $transaksi_beli_id,
			'tgl_perolehan'     => $tgl_perolehan,
			'mulai_disusutkan'  => $mulai_disusutkan,
			'harga_perolehan'   => $harga_perolehan,
			'umur_tahun'        => $umur_final,
			'nilai_residu'      => $residu_final,
			'akum_awal'         => 0.00,
			'susut_per_bulan'   => $susut_per_bulan,
			'akun_aset_id'      => (int) $kategori->akun_aset_id,
			'akun_akumulasi_id' => (int) $kategori->akun_akumulasi_id,
			'akun_beban_id'     => (int) $kategori->akun_beban_susut_id,
			'status_manual'     => 'Aktif',
			'status_aset'       => 'Aktif',
		);

		$this->db->insert('daftar_aset_tetap', $data);
		return (int) $this->db->insert_id();
	}
	/**
	 * Hitung total akumulasi penyusutan aset sebelum tanggal pelepasan.
	 * Rumus Excel (Input Transaksi!BR): akum_awal + SUM(penyusutan WHERE tgl_akhir_bulan < tgl_pelepasan).
	 *
	 * @param int    $aset_id
	 * @param string $tgl_pelepasan Format Y-m-d
	 * @return float
	 */
	public function get_akumulasi_sebelum_tanggal($aset_id, $tgl_pelepasan)
	{
		$aset = $this->db->get_where('daftar_aset_tetap', array('id' => (int) $aset_id))->row();
		if (! $aset) {
			return 0.0;
		}

		$row = $this->db
			->select('COALESCE(SUM(nilai_penyusutan), 0) AS total_susut')
			->from('penyusutan')
			->where('aset_tetap_id', (int) $aset_id)
			->where('tgl_akhir_bulan <', $tgl_pelepasan)
			->where('status_posting', 'Diposting')
			->get()
			->row();

		$posted = $row ? (float) $row->total_susut : 0.0;
		return (float) $aset->akum_awal + $posted;
	}

	/**
	 * Tandai aset sebagai Dijual atau Dihapus saat transaksi Pelepasan Aset Tetap diposting.
	 *
	 * @param int    $aset_id
	 * @param int    $transaksi_lepas_id
	 * @param string $tgl_lepas
	 * @param float  $harga_jual
	 * @return void
	 */
	public function mark_disposed($aset_id, $transaksi_lepas_id, $tgl_lepas, $harga_jual)
	{
		$status = ((float) $harga_jual > 0.0) ? 'Dijual' : 'Dihapus';
		$this->db->where('id', (int) $aset_id);
		$this->db->update('daftar_aset_tetap', array(
			'transaksi_lepas_id' => (int) $transaksi_lepas_id,
			'status_aset'        => $status,
			'tgl_berhenti'       => $tgl_lepas,
		));
	}

	/**
	 * Pulihkan status aset jika transaksi Pelepasan Aset Tetap dibatalkan oleh koreksi COR.
	 *
	 * @param int $transaksi_lepas_id
	 * @return void
	 */
	public function revert_disposal($transaksi_lepas_id)
	{
		$aset = $this->db->get_where('daftar_aset_tetap', array('transaksi_lepas_id' => (int) $transaksi_lepas_id))->row();
		if (! $aset) {
			return;
		}

		$status_pulih = ($aset->status_manual === 'Tidak Digunakan') ? 'Tidak Digunakan' : 'Aktif';
		$tgl_pulih = ($aset->status_manual === 'Tidak Digunakan') ? $aset->tgl_berhenti_manual : NULL;

		$this->db->where('id', (int) $aset->id);
		$this->db->update('daftar_aset_tetap', array(
			'transaksi_lepas_id' => NULL,
			'status_aset'        => $status_pulih,
			'tgl_berhenti'       => $tgl_pulih,
		));
	}

	/**
	 * Nonaktifkan aset bila transaksi Pembelian Aset Tetap asalnya dibatalkan oleh koreksi COR.
	 *
	 * @param int    $transaksi_beli_id
	 * @param string $tgl_koreksi
	 * @return void
	 */
	public function revert_purchase($transaksi_beli_id, $tgl_koreksi)
	{
		$aset = $this->db->get_where('daftar_aset_tetap', array('transaksi_beli_id' => (int) $transaksi_beli_id))->row();
		if (! $aset) {
			return;
		}

		$this->db->where('id', (int) $aset->id);
		$this->db->update('daftar_aset_tetap', array(
			'status_manual'       => 'Tidak Digunakan',
			'tgl_berhenti_manual' => $tgl_koreksi,
			'status_aset'         => 'Dihapus',
			'tgl_berhenti'        => $tgl_koreksi,
			'keterangan'          => 'Dibatalkan melalui koreksi transaksi',
		));
	}

	/**
	 * Hitung batas akhir penyusutan otomatis: DEP_POST = MAX(TGL_LAP, EOMONTH(MAX(tgl_transaksi_OK), 0)).
	 *
	 * @param string $tgl_lap Tanggal laporan aktif (Y-m-d)
	 * @return string Tanggal akhir bulan DEP_POST (Y-m-d)
	 */
	public function resolve_dep_post_date($tgl_lap)
	{
		$eom_lap = date('Y-m-t', strtotime($tgl_lap));
		$row = $this->db
			->select('MAX(tanggal) AS max_tgl')
			->from('input_transaksi')
			->where('status', 'OK')
			->get()
			->row();

		if ($row && ! empty($row->max_tgl)) {
			$eom_trx = date('Y-m-t', strtotime($row->max_tgl));
			return ($eom_trx > $eom_lap) ? $eom_trx : $eom_lap;
		}

		return $eom_lap;
	}

	/**
	 * Generate dan posting jurnal penyusutan bulanan (DEP-{kode_aset}-{YYYYMM})
	 * secara idempoten dari jadwal_awal_penyusutan sampai batas DEP_POST.
	 *
	 * Catatan: Method ini aman dipanggil berulang kali; entri bulan yang sudah
	 * memiliki baris pada `penyusutan` atau `jurnal_umum` tidak akan dibuat ganda.
	 *
	 * @param string|null $tgl_lap Tanggal laporan aktif; jika NULL memakai DEP_POST saat ini
	 * @param int|null    $user_id ID user pencatat
	 * @return int        Jumlah entri penyusutan baru yang diposting
	 */
	public function sync_penyusutan($tgl_lap = NULL, $user_id = NULL)
	{
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
		if (! $pengaturan) {
			return 0;
		}

		$jadwal_awal_default = date('Y-m-t', strtotime($pengaturan->jadwal_awal_penyusutan));
		$dep_post = $this->resolve_dep_post_date($tgl_lap ? $tgl_lap : date('Y-m-d'));

		$aset_list = $this->db
			->from('daftar_aset_tetap')
			->order_by('kode_aset', 'ASC')
			->get()
			->result_array();

		$start_eom = $jadwal_awal_default;
		foreach ($aset_list as $aset_cek) {
			if ((float) $aset_cek['akum_awal'] <= 0.0 && ! empty($aset_cek['mulai_disusutkan'])) {
				$eom_aset = date('Y-m-t', strtotime($aset_cek['mulai_disusutkan']));
				if ($eom_aset < $start_eom) {
					$start_eom = $eom_aset;
				}
			}
		}

		if ($dep_post < $start_eom) {
			return 0;
		}

		$months = $this->_build_month_ends($start_eom, $dep_post);
		$posted_count = 0;

		foreach ($aset_list as $aset) {
			$aset_id = (int) $aset['id'];
			$umur_tahun = max(1, (int) $aset['umur_tahun']);
			$bulan_total = $umur_tahun * 12;
			$eom_mulai = date('Y-m-t', strtotime($aset['mulai_disusutkan']));
			// Aset yang sudah memiliki akum_awal tetap mengikuti jadwal_awal_penyusutan pengaturan
			if ((float) $aset['akum_awal'] > 0.0 && $eom_mulai < $jadwal_awal_default) {
				$eom_mulai = $jadwal_awal_default;
			}
			$eom_selesai = date('Y-m-t', strtotime(date('Y-m-01', strtotime($eom_mulai)) . ' +' . ($bulan_total - 1) . ' months'));
			$batas_susut = max(0.0, (float) $aset['harga_perolehan'] - (float) $aset['nilai_residu']);
			$susut_bln = (float) $aset['susut_per_bulan'];
			$tgl_berhenti = ! empty($aset['tgl_berhenti']) ? $aset['tgl_berhenti'] : NULL;

			$prior_row = $this->db
				->select('COALESCE(SUM(nilai_penyusutan), 0) AS total_prior')
				->from('penyusutan')
				->where('aset_tetap_id', $aset_id)
				->where('tgl_akhir_bulan <', $start_eom)
				->get()
				->row();
			$akum_berjalan = (float) $aset['akum_awal'] + ($prior_row ? (float) $prior_row->total_prior : 0.0);

			foreach ($months as $eom) {
				if ($eom < $eom_mulai || $eom > $eom_selesai) {
					continue;
				}
				if ($tgl_berhenti !== NULL && $eom >= $tgl_berhenti) {
					continue;
				}

				$existing = $this->db
					->get_where('penyusutan', array(
						'aset_tetap_id'   => $aset_id,
						'tgl_akhir_bulan' => $eom,
					))
					->row();

				if ($existing) {
					$akum_berjalan += (float) $existing->nilai_penyusutan;
					continue;
				}

				$sisa_disusutkan = max(0.0, round($batas_susut - $akum_berjalan, 2));
				if ($sisa_disusutkan <= 0.0) {
					continue;
				}

				$nilai_susut = ($eom === $eom_selesai)
					? $sisa_disusutkan
					: min($susut_bln, $sisa_disusutkan);

				$akum_berjalan = round($akum_berjalan + $nilai_susut, 2);
				$nilai_buku = max(0.0, round((float) $aset['harga_perolehan'] - $akum_berjalan, 2));
				$ym = date('Ym', strtotime($eom));
				$label_bln = date('m/Y', strtotime($eom));
				$no_jurnal = 'DEP-' . $aset['kode_aset'] . '-' . $ym;

				$jurnal_exists = $this->db->get_where('jurnal_umum', array('no_jurnal' => $no_jurnal))->row();
				if ($jurnal_exists) {
					$jurnal_id = (int) $jurnal_exists->id;
				} else {
					$this->db->insert('jurnal_umum', array(
						'no_jurnal'        => $no_jurnal,
						'tanggal'          => $eom,
						'jenis_jurnal'     => 'ADJ',
						'sumber'           => 'DEP',
						'transaksi_id'     => NULL,
						'bukti_transaksi'  => $no_jurnal,
						'keterangan'       => 'Penyusutan ' . $aset['nama_aset'] . ' ' . $label_bln,
						'referensi_sumber' => 'Penyusutan ' . $aset['kode_aset'] . ' ' . $label_bln,
						'dibuat_oleh'      => $user_id ? (int) $user_id : NULL,
					));
					$jurnal_id = (int) $this->db->insert_id();

					$this->db->insert_batch('detail_jurnal_umum', array(
						array(
							'jurnal_umum_id' => $jurnal_id,
							'baris_ke'       => 1,
							'akun_id'        => (int) $aset['akun_beban_id'],
							'kode_bantu_id'  => NULL,
							'debet'          => $nilai_susut,
							'kredit'         => 0.00,
						),
						array(
							'jurnal_umum_id' => $jurnal_id,
							'baris_ke'       => 2,
							'akun_id'        => (int) $aset['akun_akumulasi_id'],
							'kode_bantu_id'  => NULL,
							'debet'          => 0.00,
							'kredit'         => $nilai_susut,
						),
					));
				}

				$this->db->insert('penyusutan', array(
					'aset_tetap_id'    => $aset_id,
					'tgl_akhir_bulan'  => $eom,
					'nilai_penyusutan' => $nilai_susut,
					'akumulasi_total'  => $akum_berjalan,
					'nilai_buku'       => $nilai_buku,
					'status_posting'   => 'Diposting',
					'jurnal_umum_id'   => $jurnal_id,
				));

				$posted_count++;
			}
		}

		$this->db->where('id', 1)->update('pengaturan', array(
			'penyusutan_diposting_sampai' => $dep_post,
		));

		return $posted_count;
	}

	/**
	 * Hasilkan daftar tanggal akhir bulan (Y-m-t) secara berurutan antara dua tanggal.
	 *
	 * @param string $start_eom
	 * @param string $end_eom
	 * @return string[]
	 */
	private function _build_month_ends($start_eom, $end_eom)
	{
		$list = array();
		$cursor = date('Y-m-01', strtotime($start_eom));
		$limit = date('Y-m-01', strtotime($end_eom));

		while ($cursor <= $limit) {
			$list[] = date('Y-m-t', strtotime($cursor));
			$cursor = date('Y-m-01', strtotime($cursor . ' +1 month'));
		}

		return $list;
	}

	/**
	 * Sinkronkan baris `sumber = 'Saldo Awal'` pada `daftar_aset_tetap`
	 * ketika `saldo_awal_akun` untuk akun kelas ASET atau AKUM diubah/ditambah.
	 *
	 * @param int         $akun_id  ID pada tabel kode_akun
	 * @param string|null $tgl_awal Tanggal awal pembukuan (Y-m-d)
	 * @return void
	 */
	public function sync_aset_from_saldo_awal($akun_id, $tgl_awal = NULL)
	{
		$akun = $this->db->get_where('kode_akun', array('id' => (int) $akun_id))->row();
		if (! $akun || ! in_array($akun->kelas, array('ASET', 'AKUM'), TRUE)) {
			return;
		}

		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
		if ($tgl_awal === NULL) {
			$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
				? $pengaturan->tgl_awal_pembukuan
				: date('Y-m-01');
		}

		$sa = $this->db
			->select('COALESCE(SUM(debet), 0) AS debet, COALESCE(SUM(kredit), 0) AS kredit')
			->get_where('saldo_awal_akun', array('akun_id' => (int) $akun_id))
			->row();

		$sa_debet  = $sa ? (float) $sa->debet : 0.0;
		$sa_kredit = $sa ? (float) $sa->kredit : 0.0;

		if ($akun->kelas === 'ASET') {
			$target_nilai = round(max(0.0, $sa_debet - $sa_kredit), 2);

			$aset_rows = $this->db
				->order_by('id', 'ASC')
				->get_where('daftar_aset_tetap', array(
					'akun_aset_id' => (int) $akun_id,
					'sumber'       => 'Saldo Awal',
				))
				->result();

			if (empty($aset_rows)) {
				if ($target_nilai <= 0.0) {
					return;
				}

				// Cari kategori aset yang terhubung dengan akun ini, atau gunakan kategori aktif pertama
				$kategori = $this->db->get_where('kategori_aset', array('akun_aset_id' => (int) $akun_id))->row();
				if (! $kategori) {
					$kategori = $this->db->where('aktif', 1)->order_by('id', 'ASC')->get('kategori_aset')->row();
				}
				if (! $kategori) {
					return;
				}

				$umur_default = ($pengaturan && (int) $pengaturan->umur_manfaat_default > 0)
					? (int) $pengaturan->umur_manfaat_default
					: 4;
				$umur_tahun    = ((int) $kategori->umur_tahun > 0) ? (int) $kategori->umur_tahun : $umur_default;
				$nilai_residu  = (float) round($target_nilai * ((float) $kategori->residu_persen / 100.0), 0);
				$susut_bulanan = $this->calculate_monthly_depreciation($target_nilai, $nilai_residu, $umur_tahun);

				$this->db->insert('daftar_aset_tetap', array(
					'kode_aset'         => $this->generate_next_kode_aset(),
					'nama_aset'         => $akun->nama_akun,
					'kategori_aset_id'  => (int) $kategori->id,
					'sumber'            => 'Saldo Awal',
					'tgl_perolehan'     => $tgl_awal,
					'mulai_disusutkan'  => date('Y-m-01', strtotime($tgl_awal)),
					'harga_perolehan'   => $target_nilai,
					'umur_tahun'        => $umur_tahun,
					'nilai_residu'      => $nilai_residu,
					'akum_awal'         => 0.00,
					'susut_per_bulan'   => $susut_bulanan,
					'akun_aset_id'      => (int) $akun_id,
					'akun_akumulasi_id' => (int) $kategori->akun_akumulasi_id,
					'akun_beban_id'     => (int) $kategori->akun_beban_susut_id,
					'status_manual'     => 'Aktif',
					'status_aset'       => 'Aktif',
				));
				return;
			}

			// Jika saldo awal dinolkan dan aset belum memiliki riwayat penyusutan/pelepasan, bersihkan baris saldo awal
			if ($target_nilai <= 0.0) {
				foreach ($aset_rows as $row_aset) {
					$has_dep = $this->db->where('aset_tetap_id', (int) $row_aset->id)->count_all_results('penyusutan') > 0;
					if (! $has_dep && empty($row_aset->transaksi_lepas_id)) {
						$this->db->where('id', (int) $row_aset->id)->delete('daftar_aset_tetap');
					} else {
						$this->db->where('id', (int) $row_aset->id)->update('daftar_aset_tetap', array(
							'harga_perolehan' => 0.00,
							'susut_per_bulan' => 0.00,
						));
						$this->_recalculate_jadwal_penyusutan((int) $row_aset->id);
					}
				}
				return;
			}

			$total_lama = 0.0;
			foreach ($aset_rows as $row_aset) {
				$total_lama += (float) $row_aset->harga_perolehan;
			}

			$target_row = end($aset_rows);
			$selisih    = round($target_nilai - $total_lama, 2);
			$harga_baru = max(0.0, round((float) $target_row->harga_perolehan + $selisih, 2));
			$susut_baru = $this->calculate_monthly_depreciation($harga_baru, (float) $target_row->nilai_residu, (int) $target_row->umur_tahun);

			$update_aset = array(
				'harga_perolehan' => $harga_baru,
				'susut_per_bulan' => $susut_baru,
			);
			// Jika 1 akun berpasangan 1:1 dengan 1 aset saldo awal, selaraskan juga nama asetnya
			if (count($aset_rows) === 1) {
				$update_aset['nama_aset'] = $akun->nama_akun;
			}

			$this->db->where('id', (int) $target_row->id)->update('daftar_aset_tetap', $update_aset);
			$this->_recalculate_jadwal_penyusutan((int) $target_row->id);
			return;
		}

		if ($akun->kelas === 'AKUM') {
			$target_akum = round(max(0.0, $sa_kredit - $sa_debet), 2);

			$aset_rows = $this->db
				->order_by('id', 'ASC')
				->get_where('daftar_aset_tetap', array(
					'akun_akumulasi_id' => (int) $akun_id,
					'sumber'            => 'Saldo Awal',
				))
				->result();

			if (empty($aset_rows)) {
				return;
			}

			$total_akum_lama = 0.0;
			foreach ($aset_rows as $row_aset) {
				$total_akum_lama += (float) $row_aset->akum_awal;
			}

			$selisih = round($target_akum - $total_akum_lama, 2);
			if (abs($selisih) < 0.01) {
				return;
			}

			$target_row = end($aset_rows);
			$akum_baru  = max(0.0, round((float) $target_row->akum_awal + $selisih, 2));

			$this->db->where('id', (int) $target_row->id)->update('daftar_aset_tetap', array(
				'akum_awal' => $akum_baru,
			));
			$this->_recalculate_jadwal_penyusutan((int) $target_row->id);
		}
	}

	/**
	 * Sinkronisasi arah sebaliknya: memperbarui `saldo_awal_akun` dari total
	 * `daftar_aset_tetap` (sumber = 'Saldo Awal') untuk akun aset & akumulasi terkait.
	 *
	 * @param int      $akun_aset_id
	 * @param int|null $akun_akumulasi_id
	 * @return void
	 */
	public function sync_saldo_awal_from_aset($akun_aset_id, $akun_akumulasi_id = NULL)
	{
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
		$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
			? $pengaturan->tgl_awal_pembukuan
			: date('Y-m-01');

		if ((int) $akun_aset_id > 0) {
			$sum_aset = $this->db
				->select('COALESCE(SUM(harga_perolehan), 0) AS total')
				->get_where('daftar_aset_tetap', array(
					'akun_aset_id' => (int) $akun_aset_id,
					'sumber'       => 'Saldo Awal',
				))
				->row();
			$total_debet = $sum_aset ? round((float) $sum_aset->total, 2) : 0.00;
			$this->_upsert_saldo_awal_akun((int) $akun_aset_id, $tgl_awal, $total_debet, 0.00);
		}

		if ((int) $akun_akumulasi_id > 0) {
			$sum_akum = $this->db
				->select('COALESCE(SUM(akum_awal), 0) AS total')
				->get_where('daftar_aset_tetap', array(
					'akun_akumulasi_id' => (int) $akun_akumulasi_id,
					'sumber'            => 'Saldo Awal',
				))
				->row();
			$total_kredit = $sum_akum ? round((float) $sum_akum->total, 2) : 0.00;
			$this->_upsert_saldo_awal_akun((int) $akun_akumulasi_id, $tgl_awal, 0.00, $total_kredit);
		}
	}

	/**
	 * Hitung ulang jadwal penyusutan dan jurnal DEP jika harga perolehan atau akumulasi awal berubah.
	 *
	 * @param int $aset_id
	 * @return void
	 */
	private function _recalculate_jadwal_penyusutan($aset_id)
	{
		$aset = $this->db->get_where('daftar_aset_tetap', array('id' => (int) $aset_id))->row();
		if (! $aset) {
			return;
		}

		$jadwal = $this->db
			->order_by('tgl_akhir_bulan', 'ASC')
			->get_where('penyusutan', array('aset_tetap_id' => (int) $aset_id))
			->result();

		if (empty($jadwal)) {
			return;
		}

		$batas_susut   = max(0.0, (float) $aset->harga_perolehan - (float) $aset->nilai_residu);
		$akum_berjalan = (float) $aset->akum_awal;
		$susut_bln     = (float) $aset->susut_per_bulan;

		foreach ($jadwal as $p) {
			$sisa_disusutkan = max(0.0, $batas_susut - $akum_berjalan);
			$nilai_susut     = round(min($susut_bln, $sisa_disusutkan), 2);
			$akum_berjalan   = round($akum_berjalan + $nilai_susut, 2);
			$nilai_buku      = max(0.0, round((float) $aset->harga_perolehan - $akum_berjalan, 2));

			$this->db->where('id', (int) $p->id)->update('penyusutan', array(
				'nilai_penyusutan' => $nilai_susut,
				'akumulasi_total'  => $akum_berjalan,
				'nilai_buku'       => $nilai_buku,
			));

			if (! empty($p->jurnal_umum_id)) {
				$this->db->where('jurnal_umum_id', (int) $p->jurnal_umum_id)
					->where('debet >', 0)
					->update('detail_jurnal_umum', array('debet' => $nilai_susut));

				$this->db->where('jurnal_umum_id', (int) $p->jurnal_umum_id)
					->where('kredit >', 0)
					->update('detail_jurnal_umum', array('kredit' => $nilai_susut));
			}
		}
	}

	/**
	 * Helper insert/update saldo_awal_akun agar selaras dengan daftar_aset_tetap.
	 */
	private function _upsert_saldo_awal_akun($akun_id, $tgl_awal, $debet, $kredit)
	{
		$existing = $this->db->get_where('saldo_awal_akun', array(
			'akun_id'        => (int) $akun_id,
			'tgl_saldo_awal' => $tgl_awal,
		))->row();

		if ($debet <= 0.0 && $kredit <= 0.0) {
			if ($existing) {
				$this->db->where('id', (int) $existing->id)->delete('saldo_awal_akun');
			}
			return;
		}

		if ($existing) {
			$this->db->where('id', (int) $existing->id)->update('saldo_awal_akun', array(
				'debet'  => $debet,
				'kredit' => $kredit,
			));
		} else {
			$this->db->insert('saldo_awal_akun', array(
				'akun_id'        => (int) $akun_id,
				'tgl_saldo_awal' => $tgl_awal,
				'debet'          => $debet,
				'kredit'         => $kredit,
			));
		}
	}

	/**
	 * Memperbarui nama aset, kategori aset, tanggal perolehan, dan harga perolehan,
	 * serta menyelaraskan jurnal pembelian/saldo awal dan jadwal penyusutan terkait.
	 *
	 * @param int         $id
	 * @param array       $input
	 * @param string|null $tgl_lap
	 * @param int|null    $user_id
	 * @return array ['ok' => bool, 'message' => string]
	 */
	public function update_aset($id, $input, $tgl_lap = NULL, $user_id = NULL)
	{
		$id = (int) $id;
		$aset = $this->db->get_where('daftar_aset_tetap', array('id' => $id))->row();

		if (! $aset) {
			return array('ok' => FALSE, 'message' => 'Data aset tetap tidak ditemukan.');
		}

		if ($aset->status_aset === 'Dilepas') {
			return array('ok' => FALSE, 'message' => 'Aset yang sudah dilepas tidak dapat diubah.');
		}

		$nama_aset = trim((string) (isset($input['nama_aset']) ? $input['nama_aset'] : ''));
		if ($nama_aset === '') {
			return array('ok' => FALSE, 'message' => 'Nama aset wajib diisi.');
		}

		$kategori_aset_id = isset($input['kategori_aset_id']) ? (int) $input['kategori_aset_id'] : 0;
		$kategori = $this->db->get_where('kategori_aset', array('id' => $kategori_aset_id))->row();
		if (! $kategori) {
			return array('ok' => FALSE, 'message' => 'Kategori aset tidak valid.');
		}

		$tgl_perolehan = trim((string) (isset($input['tgl_perolehan']) ? $input['tgl_perolehan'] : ''));
		if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_perolehan) || strtotime($tgl_perolehan) === FALSE) {
			return array('ok' => FALSE, 'message' => 'Tanggal perolehan tidak valid.');
		}

		$harga_raw = isset($input['harga_perolehan']) ? trim((string) $input['harga_perolehan']) : '0';
		$harga_clean = preg_replace('/[^0-9,.-]/', '', $harga_raw);
		if (strpos($harga_clean, ',') !== FALSE) {
			$harga_clean = str_replace(',', '.', str_replace('.', '', $harga_clean));
		} elseif (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $harga_clean)) {
			$harga_clean = str_replace('.', '', $harga_clean);
		}
		$harga_perolehan = round((float) $harga_clean, 2);

		if ($harga_perolehan <= 0.0) {
			return array('ok' => FALSE, 'message' => 'Harga perolehan harus lebih dari 0.');
		}

		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
		if ($aset->sumber === 'Transaksi') {
			$batas_kap = $pengaturan ? (float) $pengaturan->batas_kapitalisasi : 500000.0;
			if ($harga_perolehan < $batas_kap) {
				return array(
					'ok'      => FALSE,
					'message' => 'Harga perolehan di bawah batas kapitalisasi aset (Rp ' . number_format($batas_kap, 0, ',', '.') . ').',
				);
			}
		}

		$nilai_residu = (float) $aset->nilai_residu;
		if ($harga_perolehan <= $nilai_residu) {
			return array(
				'ok'      => FALSE,
				'message' => 'Harga perolehan harus lebih besar daripada nilai residu aset (Rp ' . number_format($nilai_residu, 0, ',', '.') . ').',
			);
		}

		$old_akun_aset_id = (int) $aset->akun_aset_id;
		$old_akun_akum_id = (int) $aset->akun_akumulasi_id;
		$mulai_disusutkan = date('Y-m-01', strtotime($tgl_perolehan));
		$susut_per_bulan  = $this->calculate_monthly_depreciation($harga_perolehan, $nilai_residu, (int) $aset->umur_tahun);

		$this->db->trans_begin();

		try {
			$this->db->where('id', $id)->update('daftar_aset_tetap', array(
				'nama_aset'         => $nama_aset,
				'kategori_aset_id'  => $kategori_aset_id,
				'tgl_perolehan'     => $tgl_perolehan,
				'mulai_disusutkan'  => $mulai_disusutkan,
				'harga_perolehan'   => $harga_perolehan,
				'susut_per_bulan'   => $susut_per_bulan,
				'akun_aset_id'      => (int) $kategori->akun_aset_id,
				'akun_akumulasi_id' => (int) $kategori->akun_akumulasi_id,
				'akun_beban_id'     => (int) $kategori->akun_beban_susut_id,
			));
			// 1. Selaraskan transaksi pembelian & jurnal umum asal jika sumber = Transaksi
			if ($aset->sumber === 'Transaksi' && ! empty($aset->transaksi_beli_id)) {
				$trx_id = (int) $aset->transaksi_beli_id;
				$trx = $this->db->get_where('input_transaksi', array('id' => $trx_id))->row();

				if ($trx && $trx->status === 'OK') {
					$this->db->where('id', $trx_id)->update('input_transaksi', array(
						'tanggal'          => $tgl_perolehan,
						'kategori_aset_id' => $kategori_aset_id,
						'nominal'          => $harga_perolehan,
						'nominal_dicatat'  => $harga_perolehan,
						'keterangan'       => $nama_aset,
					));

					$jurnal = $this->db->get_where('jurnal_umum', array('transaksi_id' => $trx_id))->row();
					if (! $jurnal && ! empty($trx->id_transaksi)) {
						$jurnal = $this->db->get_where('jurnal_umum', array('no_jurnal' => $trx->id_transaksi))->row();
					}

					if ($jurnal) {
						$this->db->where('id', (int) $jurnal->id)->update('jurnal_umum', array(
							'tanggal'    => $tgl_perolehan,
							'keterangan' => $nama_aset,
						));

						$this->db
							->where('jurnal_umum_id', (int) $jurnal->id)
							->where('debet >', 0)
							->update('detail_jurnal_umum', array(
								'akun_id' => (int) $kategori->akun_aset_id,
								'debet'   => $harga_perolehan,
							));

						$this->db
							->where('jurnal_umum_id', (int) $jurnal->id)
							->where('kredit >', 0)
							->update('detail_jurnal_umum', array(
								'kredit' => $harga_perolehan,
							));
					}
				}
			} elseif ($aset->sumber === 'Saldo Awal') {
				// 2. Selaraskan saldo_awal_akun jika sumber = Saldo Awal
				$this->sync_saldo_awal_from_aset($old_akun_aset_id, $old_akun_akum_id);
				if ((int) $kategori->akun_aset_id !== $old_akun_aset_id || (int) $kategori->akun_akumulasi_id !== $old_akun_akum_id) {
					$this->sync_saldo_awal_from_aset((int) $kategori->akun_aset_id, (int) $kategori->akun_akumulasi_id);
				}
			}

			// 3. Hapus jadwal penyusutan & jurnal DEP lama milik aset ini lalu hitung ulang
			$dep_rows = $this->db
				->select('jurnal_umum_id')
				->get_where('penyusutan', array('aset_tetap_id' => $id))
				->result_array();

			$jurnal_ids = array();
			foreach ($dep_rows as $dr) {
				if (! empty($dr['jurnal_umum_id'])) {
					$jurnal_ids[] = (int) $dr['jurnal_umum_id'];
				}
			}

			$dep_jurnals = $this->db
				->select('id')
				->where('sumber', 'DEP')
				->like('no_jurnal', 'DEP-' . $aset->kode_aset . '-', 'after')
				->get('jurnal_umum')
				->result_array();
			foreach ($dep_jurnals as $dj) {
				$jurnal_ids[] = (int) $dj['id'];
			}
			$jurnal_ids = array_values(array_unique($jurnal_ids));

			$this->db->where('aset_tetap_id', $id)->delete('penyusutan');
			if (! empty($jurnal_ids)) {
				$this->db->where_in('jurnal_umum_id', $jurnal_ids)->delete('detail_jurnal_umum');
				$this->db->where_in('id', $jurnal_ids)->delete('jurnal_umum');
			}

			$target_tgl = $tgl_lap ? $tgl_lap : date('Y-m-d');
			if ($pengaturan && ! empty($pengaturan->penyusutan_diposting_sampai) && $pengaturan->penyusutan_diposting_sampai > $target_tgl) {
				$target_tgl = $pengaturan->penyusutan_diposting_sampai;
			}
			$this->sync_penyusutan($target_tgl, $user_id);

			if ($this->db->trans_status() === FALSE) {
				throw new RuntimeException('Gagal memperbarui data aset tetap.');
			}

			$this->db->trans_commit();
			return array('ok' => TRUE, 'message' => 'Data aset ' . $aset->kode_aset . ' berhasil diperbarui.');
		} catch (Throwable $e) {
			$this->db->trans_rollback();
			return array('ok' => FALSE, 'message' => $e->getMessage());
		}
	}
}
