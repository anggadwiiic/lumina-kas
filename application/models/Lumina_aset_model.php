<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
	 * @param int    $transaksi_beli_id ID baris pada tabel input_transaksi
	 * @param string $nama_aset         Nama aset (diambil dari keterangan transaksi)
	 * @param int    $kategori_aset_id  ID kategori pada tabel kategori_aset
	 * @param string $tgl_perolehan     Tanggal pembelian (Y-m-d)
	 * @param float  $harga_perolehan   Harga perolehan (>= batas_kapitalisasi)
	 * @return int   ID aset yang baru dibuat
	 */
	public function register_from_transaksi($transaksi_beli_id, $nama_aset, $kategori_aset_id, $tgl_perolehan, $harga_perolehan)
	{
		$kategori = $this->db->get_where('kategori_aset', array('id' => (int) $kategori_aset_id))->row();
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();

		if ( ! $kategori) {
			throw new RuntimeException('Kategori aset tidak ditemukan.');
		}

		$umur_default = $pengaturan ? (int) $pengaturan->umur_manfaat_default : 4;
		$umur_tahun = ((int) $kategori->umur_tahun > 0) ? (int) $kategori->umur_tahun : $umur_default;
		$residu_persen = (float) $kategori->residu_persen;
		$nilai_residu = (float) round((float) $harga_perolehan * ($residu_persen / 100.0), 0);
		$susut_per_bulan = $this->calculate_monthly_depreciation($harga_perolehan, $nilai_residu, $umur_tahun);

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
			'harga_perolehan'   => (float) $harga_perolehan,
			'umur_tahun'        => $umur_tahun,
			'nilai_residu'      => $nilai_residu,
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
		if ( ! $aset) {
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
		if ( ! $aset) {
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
		if ( ! $aset) {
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
		if ( ! $pengaturan) {
			return 0;
		}

		$jadwal_awal = date('Y-m-t', strtotime($pengaturan->jadwal_awal_penyusutan));
		$dep_post = $this->resolve_dep_post_date($tgl_lap ? $tgl_lap : date('Y-m-d'));

		if ($dep_post < $jadwal_awal) {
			return 0;
		}

		$aset_list = $this->db
			->from('daftar_aset_tetap')
			->order_by('kode_aset', 'ASC')
			->get()
			->result_array();

		$months = $this->_build_month_ends($jadwal_awal, $dep_post);
		$posted_count = 0;

		foreach ($aset_list as $aset) {
			$aset_id = (int) $aset['id'];
			$eom_mulai = date('Y-m-t', strtotime($aset['mulai_disusutkan']));
			$batas_susut = max(0.0, (float) $aset['harga_perolehan'] - (float) $aset['nilai_residu']);
			$akum_berjalan = (float) $aset['akum_awal'];
			$susut_bln = (float) $aset['susut_per_bulan'];
			$tgl_berhenti = ! empty($aset['tgl_berhenti']) ? $aset['tgl_berhenti'] : NULL;

			foreach ($months as $eom) {
				if ($eom < $eom_mulai) {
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

				$sisa_disusutkan = max(0.0, $batas_susut - $akum_berjalan);
				$nilai_susut = min($susut_bln, $sisa_disusutkan);
				if ($nilai_susut <= 0.0) {
					continue;
				}

				$akum_berjalan += $nilai_susut;
				$nilai_buku = max(0.0, (float) $aset['harga_perolehan'] - $akum_berjalan);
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
}
