<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model inti transaksi operasional dan Rule Engine 25 Jenis Transaksi LUMINA.
 *
 * Mengimplementasikan aturan bisnis pada sheet `Pengaturan!B48:M72`,
 * `Input Transaksi`, dan `Perlengkapan` di workbook LUMINA_SYSTEM_BARUU.xlsm:
 * - Validasi 25 aturan input + peringatan duplikat non-blokir.
 * - Moving-average tertimbang perlengkapan hingga tanggal transaksi.
 * - Resolver token jurnal (#kode, @KB, @R, @K, @STOK, @BEBANITEM, @ASETKAT, @DISP, @REV).
 * - Pelepasan aset tetap 4-leg (kas/bank, akumulasi, harga perolehan, laba/rugi).
 * - Koreksi pembatalan transaksi (COR) yang membalik jurnal & memulihkan status faktur/aset.
 * - Pelunasan piutang/utang (FP/FU) dengan validasi kesamaan pihak dan anti-overpayment.
 */
class Lumina_transaksi_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Lumina_aset_model');
	}

	/**
	 * Ambil seluruh data referensi yang dibutuhkan oleh form Input Transaksi pintar.
	 *
	 * @param string|null $tgl_acuan Tanggal untuk statistik stok perlengkapan
	 * @return array
	 */
	public function get_form_metadata($tgl_acuan = NULL)
	{
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();

		$jenis = $this->db
			->from('jenis_transaksi')
			->where('aktif', 1)
			->order_by('urutan', 'ASC')
			->get()
			->result_array();

		$rekening = $this->db
			->select('r.id, r.akun_id, r.jenis, r.keterangan, r.rekening_default, ka.kode_akun, ka.nama_akun')
			->from('rekening_kas_bank AS r')
			->join('kode_akun AS ka', 'ka.id = r.akun_id', 'inner')
			->where('r.aktif', 1)
			->order_by('r.jenis', 'ASC')
			->order_by('r.id', 'ASC')
			->get()
			->result_array();

		$akun_pend = $this->db
			->select('id, kode_akun, nama_akun')
			->from('kode_akun')
			->where('aktif', 1)
			->where('pilihan_pendapatan', 1)
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$akun_beban = $this->db
			->select('id, kode_akun, nama_akun')
			->from('kode_akun')
			->where('aktif', 1)
			->where('pilihan_beban', 1)
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$akun_semua = $this->db
			->select('id, kode_akun, nama_akun, pos_saldo')
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_saldo !=', '-')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$perlengkapan = array_values($this->get_perlengkapan_stats($tgl_acuan));

		$kategori_aset = $this->db
			->from('kategori_aset')
			->where('aktif', 1)
			->order_by('id', 'ASC')
			->get()
			->result_array();

		$aset_aktif = $this->db
			->select('id, kode_aset, nama_aset, harga_perolehan, status_aset')
			->from('daftar_aset_tetap')
			->where('status_aset', 'Aktif')
			->order_by('kode_aset', 'ASC')
			->get()
			->result_array();

		$pihak = $this->db
			->select('id, kode_bantu, nama, status')
			->from('kode_bantu')
			->where('aktif', 1)
			->order_by('kode_bantu', 'ASC')
			->get()
			->result_array();

		$faktur_terbuka = $this->db
			->select('pu.id, pu.kode_faktur, pu.jenis_faktur, pu.kode_bantu_id, kb.nama AS nama_pihak, pu.tgl_faktur, pu.jatuh_tempo, pu.nilai_faktur, pu.nilai_dibayar, (pu.nilai_faktur - pu.nilai_dibayar) AS sisa, pu.status_faktur')
			->from('piutang_utang AS pu')
			->join('kode_bantu AS kb', 'kb.id = pu.kode_bantu_id', 'left')
			->where_in('pu.status_faktur', array('BELUM LUNAS', 'SEBAGIAN'))
			->order_by('pu.tgl_faktur', 'ASC')
			->get()
			->result_array();

		$trx_bisa_batal = $this->db
			->select('t.id, t.id_transaksi, t.tanggal, jt.nama_jenis, t.nominal_dicatat, t.keterangan')
			->from('input_transaksi AS t')
			->join('jenis_transaksi AS jt', 'jt.id = t.jenis_transaksi_id', 'left')
			->where('t.status', 'OK')
			->where('t.kode_jurnal !=', 'COR')
			->order_by('t.id', 'DESC')
			->get()
			->result_array();

		// Tempatkan opsi bawaan (Umum / Tanpa Proyek) di posisi paling atas daftar.
		$proyek = $this->db
			->from('daftar_proyek')
			->where('aktif', 1)
			->order_by('proyek_umum_default', 'DESC')
			->order_by('id', 'ASC')
			->get()
			->result_array();

		return array(
			'pengaturan'         => $pengaturan,
			'batas_kapitalisasi' => $pengaturan ? (float) $pengaturan->batas_kapitalisasi : 500000.0,
			'jenis_transaksi'    => $jenis,
			'rekening_kas_bank'  => $rekening,
			'akun_pendapatan'    => $akun_pend,
			'akun_beban'         => $akun_beban,
			'akun_semua'         => $akun_semua,
			'perlengkapan'       => $perlengkapan,
			'kategori_aset'      => $kategori_aset,
			'aset_aktif'         => $aset_aktif,
			'pihak_list'         => $pihak,
			'faktur_terbuka'     => $faktur_terbuka,
			'trx_bisa_batal'     => $trx_bisa_batal,
			'proyek_list'        => $proyek,
		);
	}

	/**
	 * Hitung stok berjalan dan harga rata-rata tertimbang (moving-average) seluruh perlengkapan
	 * hingga tanggal tertentu (mengecualikan transaksi DIBATALKAN).
	 *
	 * Rumus Excel (Perlengkapan!K8:T8 & Input Transaksi!AJ7):
	 * - avg_cost = (nilai_awal + SUM beli_rp) / (qty_awal + SUM beli_qty)
	 * - stok_akhir = qty_awal + SUM beli_qty - SUM pakai_qty
	 * - nilai_stok = nilai_awal + SUM beli_rp - SUM pakai_rp
	 *
	 * @param string|null $tgl_sampai  Batas tanggal inklusif (Y-m-d); NULL = seluruh transaksi aktif
	 * @param bool        $only_active TRUE = hanya perlengkapan aktif; FALSE = termasuk nonaktif untuk master CRUD
	 * @return array
	 */
	public function get_perlengkapan_stats($tgl_sampai = NULL, $only_active = TRUE)
	{
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
		$stok_min_default = $pengaturan ? (float) $pengaturan->stok_minimum_default : 2.0;

		$this->db
			->select('p.*, ks.kode_akun AS kode_akun_stok, ks.nama_akun AS nama_akun_stok, kb.kode_akun AS kode_akun_beban, kb.nama_akun AS nama_akun_beban')
			->from('perlengkapan AS p')
			->join('kode_akun AS ks', 'ks.id = p.akun_stok_id', 'left')
			->join('kode_akun AS kb', 'kb.id = p.akun_beban_id', 'left');

		if ($only_active) {
			$this->db->where('p.aktif', 1);
		}

		$items = $this->db
			->order_by('p.kode', 'ASC')
			->get()
			->result_array();

		$this->db
			->select('t.perlengkapan_id, jt.token_debet, COALESCE(SUM(t.jumlah_unit), 0) AS total_qty, COALESCE(SUM(t.nominal_dicatat), 0) AS total_rp')
			->from('input_transaksi AS t')
			->join('jenis_transaksi AS jt', 'jt.id = t.jenis_transaksi_id', 'inner')
			->where('t.status', 'OK')
			->where('t.perlengkapan_id IS NOT NULL', NULL, FALSE)
			->where_in('jt.token_debet', array('@STOK', '@BEBANITEM'));

		if (! empty($tgl_sampai)) {
			$this->db->where('t.tanggal <=', $tgl_sampai);
		}

		$trx_rows = $this->db->group_by('t.perlengkapan_id, jt.token_debet')->get()->result_array();

		$agg = array();
		foreach ($trx_rows as $tr) {
			$pid = (int) $tr['perlengkapan_id'];
			if (! isset($agg[$pid])) {
				$agg[$pid] = array('beli_qty' => 0.0, 'beli_rp' => 0.0, 'pakai_qty' => 0.0, 'pakai_rp' => 0.0);
			}
			if ($tr['token_debet'] === '@STOK') {
				$agg[$pid]['beli_qty'] += (float) $tr['total_qty'];
				$agg[$pid]['beli_rp']  += (float) $tr['total_rp'];
			} else {
				$agg[$pid]['pakai_qty'] += (float) $tr['total_qty'];
				$agg[$pid]['pakai_rp']  += (float) $tr['total_rp'];
			}
		}

		$result = array();
		foreach ($items as $item) {
			$pid = (int) $item['id'];
			$qty_awal = (float) $item['qty_awal'];
			$nilai_awal = (float) $item['nilai_awal'];
			$beli_qty = isset($agg[$pid]) ? $agg[$pid]['beli_qty'] : 0.0;
			$beli_rp  = isset($agg[$pid]) ? $agg[$pid]['beli_rp'] : 0.0;
			$pakai_qty = isset($agg[$pid]) ? $agg[$pid]['pakai_qty'] : 0.0;
			$pakai_rp  = isset($agg[$pid]) ? $agg[$pid]['pakai_rp'] : 0.0;

			$total_qty_masuk = $qty_awal + $beli_qty;
			$avg_cost = ($total_qty_masuk > 0.0) ? (($nilai_awal + $beli_rp) / $total_qty_masuk) : 0.0;
			$stok_akhir = $qty_awal + $beli_qty - $pakai_qty;
			$nilai_stok = $nilai_awal + $beli_rp - $pakai_rp;
			$batas_min = ($item['stok_minimum'] !== NULL) ? (float) $item['stok_minimum'] : $stok_min_default;

			if ($total_qty_masuk <= 0.0) {
				$status_stok = 'BELUM ADA';
			} elseif ($stok_akhir <= 0.0) {
				$status_stok = 'HABIS';
			} elseif ($stok_akhir <= $batas_min) {
				$status_stok = 'MENIPIS';
			} else {
				$status_stok = 'TERSEDIA';
			}

			$item['beli_qty']    = $beli_qty;
			$item['beli_rp']     = $beli_rp;
			$item['pakai_qty']   = $pakai_qty;
			$item['pakai_rp']    = $pakai_rp;
			$item['stok_akhir']  = $stok_akhir;
			$item['nilai_stok']  = $nilai_stok;
			$item['avg_cost']    = $avg_cost;
			$item['status_stok'] = $status_stok;

			$result[$pid] = $item;
		}

		return $result;
	}

	/**
	 * Jalankan 25+ validasi bisnis LUMINA terhadap input transaksi dan siapkan data ternormalisasi.
	 *
	 * @param array $raw Input mentah dari POST form
	 * @return array ['ok' => bool, 'errors' => string[], 'warnings' => string[], 'prepared' => array]
	 */
	public function validate_and_prepare($raw)
	{
		$errors = array();
		$warnings = array();

		$tanggal = isset($raw['tanggal']) ? trim((string) $raw['tanggal']) : '';
		$jenis_id = isset($raw['jenis_transaksi_id']) ? (int) $raw['jenis_transaksi_id'] : 0;
		$nominal = isset($raw['nominal']) ? (float) $raw['nominal'] : 0.0;
		$keterangan = isset($raw['keterangan']) ? trim((string) $raw['keterangan']) : '';
		$kas_bank = isset($raw['kas_bank']) ? trim((string) $raw['kas_bank']) : '-';
		$rekening_bank_id = ! empty($raw['rekening_bank_id']) ? (int) $raw['rekening_bank_id'] : NULL;
		$rincian_id = ! empty($raw['rincian_id']) ? (int) $raw['rincian_id'] : NULL;
		$akun_lawan_id = ! empty($raw['akun_lawan_id']) ? (int) $raw['akun_lawan_id'] : NULL;
		$kode_bantu_id = ! empty($raw['kode_bantu_id']) ? (int) $raw['kode_bantu_id'] : NULL;
		$jumlah_unit = (isset($raw['jumlah_unit']) && $raw['jumlah_unit'] !== '') ? (float) $raw['jumlah_unit'] : NULL;
		$jatuh_tempo = ! empty($raw['jatuh_tempo']) ? trim((string) $raw['jatuh_tempo']) : NULL;
		$ref_id = ! empty($raw['ref_id']) ? (int) $raw['ref_id'] : NULL;
		$proyek_id = ! empty($raw['proyek_id']) ? (int) $raw['proyek_id'] : NULL;
		$kode_jurnal_override = isset($raw['kode_jurnal']) ? trim((string) $raw['kode_jurnal']) : '';
		$no_bukti = isset($raw['no_bukti']) ? trim((string) $raw['no_bukti']) : NULL;
		$konfirmasi_ganda = ! empty($raw['konfirmasi_ganda']);

		$umur_tahun = (isset($raw['umur_tahun']) && $raw['umur_tahun'] !== '') ? (int) $raw['umur_tahun'] : NULL;
		$nilai_residu = 0.0;
		if (isset($raw['nilai_residu']) && trim((string) $raw['nilai_residu']) !== '') {
			$residu_clean = preg_replace('/[^0-9,.-]/', '', trim((string) $raw['nilai_residu']));
			if (strpos($residu_clean, ',') !== FALSE) {
				$residu_clean = str_replace(',', '.', str_replace('.', '', $residu_clean));
			} elseif (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $residu_clean)) {
				$residu_clean = str_replace('.', '', $residu_clean);
			}
			$nilai_residu = round((float) $residu_clean, 2);
		}

		// 1. Validasi tanggal
		if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || strtotime($tanggal) === FALSE) {
			$errors[] = 'Isi tanggal transaksi yang valid.';
		}

		// 2. Validasi jenis transaksi
		$rule = ($jenis_id > 0)
			? $this->db->get_where('jenis_transaksi', array('id' => $jenis_id, 'aktif' => 1))->row_array()
			: NULL;
		if (! $rule) {
			$errors[] = 'Pilih jenis transaksi yang valid.';
			return array('ok' => FALSE, 'errors' => $errors, 'warnings' => $warnings, 'prepared' => array());
		}

		$is_rev = ($rule['token_debet'] === '@REV');
		$is_disp = ($rule['token_debet'] === '@DISP');
		$is_pakai_item = ($rule['token_debet'] === '@BEBANITEM');
		$is_beli_item = ($rule['token_debet'] === '@STOK');
		$is_beli_aset = ($rule['token_debet'] === '@ASETKAT');

		// 3. Validasi keterangan
		if ($keterangan === '') {
			$errors[] = 'Isi keterangan transaksi.';
		}

		// 4. Validasi kode jurnal (REG/ADJ/COR)
		$kode_jurnal = ($kode_jurnal_override !== '') ? $kode_jurnal_override : $rule['jenis_jurnal'];
		if (! in_array($kode_jurnal, array('REG', 'ADJ', 'COR'), TRUE)) {
			$errors[] = 'Jenis jurnal harus REG, ADJ, atau COR.';
		}

		// 5. Validasi nominal dasar
		if (! $is_rev && ! $is_pakai_item) {
			if ($is_disp) {
				if ($nominal < 0.0) {
					$errors[] = 'Harga jual pelepasan aset tidak boleh negatif (isi 0 jika dihapus).';
				}
			} elseif ($nominal <= 0.0) {
				$errors[] = 'Nominal harus lebih dari 0.';
			}
		}

		// 6. Validasi Kas / Bank
		$akun_kb_id = NULL;
		$rekening_id_final = NULL;
		$need_kb = ((int) $rule['pakai_kas_bank'] === 1) && ! ($is_disp && $nominal <= 0.0);

		if ($need_kb) {
			if (! in_array($kas_bank, array('Kas', 'Bank'), TRUE)) {
				$errors[] = 'Pilih metode pembayaran Kas atau Bank.';
			} elseif ($kas_bank === 'Kas') {
				$rek = $this->db->get_where('rekening_kas_bank', array('jenis' => 'Kas', 'aktif' => 1))->row();
				if (! $rek) {
					$errors[] = 'Rekening Kas default belum dikonfigurasi di Pengaturan.';
				} else {
					$akun_kb_id = (int) $rek->akun_id;
					$rekening_id_final = (int) $rek->id;
				}
			} else {
				if ($rekening_bank_id) {
					$rek = $this->db->get_where('rekening_kas_bank', array('id' => $rekening_bank_id, 'jenis' => 'Bank', 'aktif' => 1))->row();
				} else {
					$rek = $this->db->order_by('rekening_default', 'DESC')->get_where('rekening_kas_bank', array('jenis' => 'Bank', 'aktif' => 1))->row();
				}
				if (! $rek) {
					$errors[] = 'Rekening bank tidak dikenal atau tidak aktif.';
				} else {
					$akun_kb_id = (int) $rek->akun_id;
					$rekening_id_final = (int) $rek->id;
				}
			}
		} else {
			$kas_bank = '-';
		}

		// 7. Mapping & validasi Rincian sesuai grup_rincian
		$rincian_akun_id = NULL;
		$perlengkapan_id = NULL;
		$kategori_aset_id = NULL;
		$aset_tetap_id = NULL;

		$grup_rincian = $rule['grup_rincian'];
		if ($grup_rincian !== 'NONE') {
			if (! $rincian_id) {
				$errors[] = 'Kolom Rincian wajib diisi.';
			} elseif (in_array($grup_rincian, array('PEND', 'BEBAN', 'AKUN'), TRUE)) {
				$akun_r = $this->db->get_where('kode_akun', array('id' => $rincian_id, 'aktif' => 1))->row();
				if (! $akun_r) {
					$errors[] = 'Akun Rincian tidak valid.';
				} else {
					$rincian_akun_id = (int) $akun_r->id;
				}
			} elseif ($grup_rincian === 'ITEM') {
				$item = $this->db->get_where('perlengkapan', array('id' => $rincian_id, 'aktif' => 1))->row();
				if (! $item) {
					$errors[] = 'Item tidak ada di daftar Perlengkapan.';
				} else {
					$perlengkapan_id = (int) $item->id;
				}
			} elseif ($grup_rincian === 'KAT') {
				$kat = $this->db->get_where('kategori_aset', array('id' => $rincian_id, 'aktif' => 1))->row();
				if (! $kat) {
					$errors[] = 'Kategori aset tidak valid.';
				} else {
					$kategori_aset_id = (int) $kat->id;
				}
			} elseif ($grup_rincian === 'ASET') {
				$aset = $this->db->get_where('daftar_aset_tetap', array('id' => $rincian_id))->row();
				if (! $aset) {
					$errors[] = 'Aset tidak ditemukan di Daftar Aset Tetap.';
				} elseif ($aset->status_aset !== 'Aktif') {
					$errors[] = 'Aset ini sudah pernah dilepas atau tidak aktif.';
				} else {
					$aset_tetap_id = (int) $aset->id;
				}
			}
		}

		// 8. Validasi Akun Lawan / Tujuan
		if ($rule['grup_akun_lawan'] !== 'NONE') {
			if (! $akun_lawan_id) {
				$errors[] = 'Kolom Akun Lawan / Tujuan wajib diisi.';
			} else {
				$akun_k = $this->db->get_where('kode_akun', array('id' => $akun_lawan_id, 'aktif' => 1))->row();
				if (! $akun_k) {
					$errors[] = 'Akun Lawan / Tujuan tidak valid.';
				}
			}

			if ($rule['token_debet'] === '@K' && $rule['token_kredit'] === '@KB' && $akun_kb_id && $akun_lawan_id === $akun_kb_id) {
				$errors[] = 'Sumber dan tujuan transfer kas/bank tidak boleh sama.';
			}
			if ($rule['grup_rincian'] === 'AKUN' && $rincian_akun_id && $akun_lawan_id === $rincian_akun_id) {
				$errors[] = 'Akun debet dan akun kredit tidak boleh sama.';
			}
		} else {
			$akun_lawan_id = NULL;
		}

		// 9. Validasi Pihak (Kode Bantu)
		if ($rule['pihak'] !== '-') {
			if (! $kode_bantu_id) {
				$errors[] = 'Pilih Pihak (pelanggan / pemasok).';
			} else {
				$kb = $this->db->get_where('kode_bantu', array('id' => $kode_bantu_id, 'aktif' => 1))->row();
				if (! $kb || $kb->status !== $rule['pihak']) {
					$errors[] = 'Status Pihak di Kode Bantu harus sesuai (' . $rule['pihak'] . ').';
				}
			}
		} else {
			$kode_bantu_id = NULL;
		}

		// 10. Validasi Jatuh Tempo transaksi kredit
		if ($rule['pihak'] !== '-' && $rule['grup_ref'] === 'NONE') {
			if (empty($jatuh_tempo) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $jatuh_tempo)) {
				$errors[] = 'Isi tanggal jatuh tempo transaksi kredit.';
			} elseif ($tanggal !== '' && $jatuh_tempo < $tanggal) {
				$errors[] = 'Tanggal jatuh tempo tidak boleh sebelum tanggal transaksi.';
			}
		} else {
			$jatuh_tempo = NULL;
		}

		// 11. Validasi Ref Faktur (FP/FU) atau Ref Transaksi (COR)
		$ref_faktur_id = NULL;
		$ref_transaksi_batal_id = NULL;
		if (in_array($rule['grup_ref'], array('FP', 'FU'), TRUE)) {
			if (! $ref_id) {
				$errors[] = 'Pilih faktur yang akan dilunasi pada kolom Ref.';
			} else {
				$faktur = $this->db->get_where('piutang_utang', array('id' => $ref_id))->row();
				$expected_jenis = ($rule['grup_ref'] === 'FP') ? 'PIUTANG' : 'UTANG';
				if (! $faktur) {
					$errors[] = 'Faktur referensi tidak ditemukan.';
				} elseif ($faktur->jenis_faktur !== $expected_jenis) {
					$errors[] = 'Jenis faktur tidak sesuai dengan transaksi.';
				} elseif (in_array($faktur->status_faktur, array('LUNAS', 'DIBATALKAN'), TRUE)) {
					$errors[] = 'Faktur ini sudah lunas atau dibatalkan.';
				} else {
					if ($kode_bantu_id && (int) $faktur->kode_bantu_id !== $kode_bantu_id) {
						$errors[] = 'Pihak pada pembayaran harus sama dengan pihak pada faktur asal.';
					}
					$sisa = (float) $faktur->nilai_faktur - (float) $faktur->nilai_dibayar;
					if ($nominal > $sisa + 0.01) {
						$errors[] = 'Nominal pembayaran melebihi sisa tagihan faktur (Rp ' . number_format($sisa, 0, ',', '.') . ').';
					}
					$ref_faktur_id = (int) $faktur->id;
				}
			}
		} elseif ($rule['grup_ref'] === 'TRX') {
			if (! $ref_id) {
				$errors[] = 'Pilih transaksi asal yang akan dibatalkan pada kolom Ref.';
			} else {
				$asal = $this->db->get_where('input_transaksi', array('id' => $ref_id))->row();
				if (! $asal) {
					$errors[] = 'Transaksi referensi tidak ditemukan.';
				} elseif ($asal->kode_jurnal === 'COR') {
					$errors[] = 'Transaksi koreksi tidak bisa dibatalkan lagi.';
				} elseif ($asal->status === 'DIBATALKAN') {
					$errors[] = 'Transaksi ini sudah pernah dibatalkan.';
				} else {
					$ref_transaksi_batal_id = (int) $asal->id;
				}
			}
		}

		// 12. Validasi Perlengkapan & hitung Moving-Average Cost
		$avg_cost = NULL;
		$nominal_dicatat = $nominal;

		if ($is_beli_item || $is_pakai_item) {
			if ($jumlah_unit === NULL || $jumlah_unit <= 0.0) {
				$errors[] = 'Isi Jumlah (unit) perlengkapan lebih dari 0.';
			}
		} else {
			$jumlah_unit = NULL;
		}

		if ($is_pakai_item && $perlengkapan_id && $jumlah_unit > 0.0 && $tanggal !== '') {
			$stats = $this->get_perlengkapan_stats($tanggal);
			$item_stat = isset($stats[$perlengkapan_id]) ? $stats[$perlengkapan_id] : NULL;
			if (! $item_stat || $item_stat['avg_cost'] <= 0.0) {
				$errors[] = 'Harga item belum ada (belum ada saldo awal atau pembelian hingga tanggal tersebut).';
			} elseif ($jumlah_unit > $item_stat['stok_akhir'] + 0.0001) {
				$errors[] = 'Stok perlengkapan tidak cukup (tersedia ' . number_format($item_stat['stok_akhir'], 2, ',', '.') . ' ' . $item_stat['satuan'] . ').';
			} else {
				$avg_cost = round((float) $item_stat['avg_cost'], 4);
				$nominal_dicatat = (float) round($jumlah_unit * $avg_cost, 0);
				$nominal = 0.0;
			}
		}

		// 13. Validasi Batas Kapitalisasi, Umur Manfaat & Nilai Residu Pembelian Aset Tetap
		if ($is_beli_aset) {
			$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
			$batas_kap = $pengaturan ? (float) $pengaturan->batas_kapitalisasi : 500000.0;
			$umur_def = ($pengaturan && (int) $pengaturan->umur_manfaat_default > 0)
				? (int) $pengaturan->umur_manfaat_default
				: 4;

			if ($nominal < $batas_kap) {
				$errors[] = 'Di bawah batas kapitalisasi aset (Rp ' . number_format($batas_kap, 0, ',', '.') . ') - catat sebagai Pembayaran Biaya Operasional.';
			}

			if ($umur_tahun === NULL) {
				$umur_tahun = $umur_def;
			} elseif ($umur_tahun < 1 || $umur_tahun > 100) {
				$errors[] = 'Umur manfaat aset harus diisi antara 1 hingga 100 tahun.';
			}

			if ($nilai_residu < 0.0) {
				$errors[] = 'Nilai residu aset tidak boleh negatif.';
			} elseif ($nominal > 0.0 && $nilai_residu >= $nominal) {
				$errors[] = 'Nilai residu aset harus lebih kecil daripada harga perolehan.';
			}
		} else {
			$umur_tahun = NULL;
			$nilai_residu = 0.0;
		}

		// 14. Peringatan duplikat non-blokir (cek transaksi tanggal, jenis, nominal, keterangan sama)
		if (empty($errors) && ! $konfirmasi_ganda && ! $is_rev) {
			$dup = $this->db
				->where('tanggal', $tanggal)
				->where('jenis_transaksi_id', $jenis_id)
				->where('nominal_dicatat', $nominal_dicatat)
				->where('keterangan', $keterangan)
				->where('status', 'OK')
				->count_all_results('input_transaksi');
			if ($dup > 0) {
				$warnings[] = 'Ditemukan transaksi identik pada tanggal, jenis, nominal, dan keterangan yang sama. Centang konfirmasi jika bukan duplikat.';
			}
		}

		$prepared = array(
			'tanggal'                => $tanggal,
			'jenis_transaksi_id'     => $jenis_id,
			'nominal'                => $nominal,
			'nominal_dicatat'        => $is_rev ? 0.0 : $nominal_dicatat,
			'keterangan'             => $keterangan,
			'kas_bank'               => $kas_bank,
			'rekening_bank_id'       => $rekening_id_final,
			'akun_kb_id'             => $akun_kb_id,
			'rincian_akun_id'        => $rincian_akun_id,
			'akun_lawan_id'          => $akun_lawan_id,
			'perlengkapan_id'        => $perlengkapan_id,
			'kategori_aset_id'       => $kategori_aset_id,
			'aset_tetap_id'          => $aset_tetap_id,
			'kode_bantu_id'          => $kode_bantu_id,
			'jumlah_unit'            => $jumlah_unit,
			'harga_rata_rata'        => $avg_cost,
			'jatuh_tempo'            => $jatuh_tempo,
			'ref_faktur_id'          => $ref_faktur_id,
			'ref_transaksi_batal_id' => $ref_transaksi_batal_id,
			'proyek_id'              => $proyek_id,
			'kode_jurnal'            => $kode_jurnal,
			'no_bukti'               => ($no_bukti !== '') ? $no_bukti : NULL,
			'rule'                   => $rule,
			'perlengkapan_id'        => $perlengkapan_id,
			'kategori_aset_id'       => $kategori_aset_id,
			'aset_tetap_id'          => $aset_tetap_id,
			'umur_tahun'             => $umur_tahun,
			'nilai_residu'           => $nilai_residu,
			'kode_bantu_id'          => $kode_bantu_id,
		);

		return array(
			'ok'       => empty($errors) && empty($warnings),
			'errors'   => $errors,
			'warnings' => $warnings,
			'prepared' => $prepared,
		);
	}

	/**
	 * Simpan transaksi baru beserta jurnal umum (2-4 leg), update faktur/aset/perlengkapan,
	 * serta sinkronisasi penyusutan otomatis dalam satu DB Transaction atomik.
	 *
	 * @param array    $raw
	 * @param int|null $user_id
	 * @param string|null $tgl_lap
	 * @return array ['ok' => bool, 'id_transaksi' => string, 'errors' => string[], 'warnings' => string[]]
	 */
	public function simpan_transaksi($raw, $user_id = NULL, $tgl_lap = NULL)
	{
		$check = $this->validate_and_prepare($raw);
		// if ($tanggal > date('Y-m-d')) {
		// 	$errors[] = 'Tanggal transaksi tidak boleh melebihi hari ini (' . date('d/m/Y') . ').';
		// }
		if (! $check['ok']) {
			return array(
				'ok'       => FALSE,
				'errors'   => $check['errors'],
				'warnings' => $check['warnings'],
			);
		}

		$p = $check['prepared'];
		$rule = $p['rule'];

		$this->db->trans_begin();

		try {
			$id_transaksi = $this->_generate_next_id_transaksi();

			$insert_trx = array(
				'id_transaksi'           => $id_transaksi,
				'tanggal'                => $p['tanggal'],
				'jenis_transaksi_id'     => $p['jenis_transaksi_id'],
				'nominal'                => $p['nominal'],
				'nominal_dicatat'        => $p['nominal_dicatat'],
				'keterangan'             => $p['keterangan'],
				'kas_bank'               => $p['kas_bank'],
				'rekening_bank_id'       => $p['rekening_bank_id'],
				'rincian_akun_id'        => $p['rincian_akun_id'],
				'akun_lawan_id'          => $p['akun_lawan_id'],
				'perlengkapan_id'        => $p['perlengkapan_id'],
				'kategori_aset_id'       => $p['kategori_aset_id'],
				'aset_tetap_id'          => $p['aset_tetap_id'],
				'kode_bantu_id'          => $p['kode_bantu_id'],
				'jumlah_unit'            => $p['jumlah_unit'],
				'harga_rata_rata'        => $p['harga_rata_rata'],
				'jatuh_tempo'            => $p['jatuh_tempo'],
				'ref_faktur_id'          => $p['ref_faktur_id'],
				'ref_transaksi_batal_id' => $p['ref_transaksi_batal_id'],
				'proyek_id'              => $p['proyek_id'],
				'kode_jurnal'            => $p['kode_jurnal'],
				'no_bukti'               => $p['no_bukti'],
				'status'                 => 'OK',
				'dibuat_oleh'            => $user_id ? (int) $user_id : NULL,
			);

			$this->db->insert('input_transaksi', $insert_trx);
			$trx_id = (int) $this->db->insert_id();

			// Efek samping per tipe transaksi
			if ($rule['token_debet'] === '@ASETKAT') {
				$this->Lumina_aset_model->register_from_transaksi(
					$trx_id,
					$p['keterangan'],
					$p['kategori_aset_id'],
					$p['tanggal'],
					$p['nominal_dicatat'],
					$p['umur_tahun'],
					$p['nilai_residu']
				);
			} elseif ($rule['token_debet'] === '@DISP') {
				$this->Lumina_aset_model->mark_disposed(
					$p['aset_tetap_id'],
					$trx_id,
					$p['tanggal'],
					$p['nominal_dicatat']
				);
			} elseif ($rule['pihak'] !== '-' && $rule['grup_ref'] === 'NONE') {
				$this->db->insert('piutang_utang', array(
					'kode_faktur'         => $id_transaksi,
					'jenis_faktur'        => $rule['pihak'],
					'kode_bantu_id'       => $p['kode_bantu_id'],
					'sumber'              => 'Transaksi',
					'transaksi_sumber_id' => $trx_id,
					'tgl_faktur'          => $p['tanggal'],
					'jatuh_tempo'         => $p['jatuh_tempo'],
					'nilai_faktur'        => $p['nominal_dicatat'],
					'nilai_dibayar'       => 0.00,
					'status_faktur'       => 'BELUM LUNAS',
					'keterangan'          => $p['keterangan'],
				));
			} elseif (in_array($rule['grup_ref'], array('FP', 'FU'), TRUE) && $p['ref_faktur_id']) {
				$this->_apply_faktur_payment($p['ref_faktur_id'], $p['nominal_dicatat']);
			} elseif ($rule['token_debet'] === '@REV' && $p['ref_transaksi_batal_id']) {
				$this->_apply_cancellation_side_effects($p['ref_transaksi_batal_id'], $p['tanggal']);
			}

			// Bentuk leg jurnal & pastikan seimbang
			$resolved = $this->_resolve_journal_legs($p, $id_transaksi);
			if (empty($resolved['legs'])) {
				throw new RuntimeException('Gagal menyusun baris jurnal dari transaksi.');
			}

			$sum_d = 0.0;
			$sum_k = 0.0;
			foreach ($resolved['legs'] as $leg) {
				$sum_d += (float) $leg['debet'];
				$sum_k += (float) $leg['kredit'];
			}
			if (abs($sum_d - $sum_k) > 0.01 || ($sum_d + $sum_k) <= 0.0) {
				throw new RuntimeException('Jurnal yang terbentuk tidak seimbang (Debet=' . $sum_d . ', Kredit=' . $sum_k . ').');
			}

			$this->db->insert('jurnal_umum', array(
				'no_jurnal'        => $id_transaksi,
				'tanggal'          => $p['tanggal'],
				'jenis_jurnal'     => $p['kode_jurnal'],
				'sumber'           => 'TRX',
				'transaksi_id'     => $trx_id,
				'bukti_transaksi'  => $p['no_bukti'] ? $p['no_bukti'] : $id_transaksi,
				'keterangan'       => $resolved['keterangan'],
				'referensi_sumber' => 'Input Transaksi ' . $id_transaksi,
				'dibuat_oleh'      => $user_id ? (int) $user_id : NULL,
			));
			$jurnal_id = (int) $this->db->insert_id();

			$detail_rows = array();
			foreach ($resolved['legs'] as $idx => $leg) {
				$detail_rows[] = array(
					'jurnal_umum_id' => $jurnal_id,
					'baris_ke'       => $idx + 1,
					'akun_id'        => (int) $leg['akun_id'],
					'kode_bantu_id'  => $leg['kode_bantu_id'] ? (int) $leg['kode_bantu_id'] : NULL,
					'debet'          => round((float) $leg['debet'], 2),
					'kredit'         => round((float) $leg['kredit'], 2),
				);
			}
			$this->db->insert_batch('detail_jurnal_umum', $detail_rows);

			// Sinkronkan penyusutan otomatis hingga DEP_POST (sesuai Excel)
			$this->Lumina_aset_model->sync_penyusutan($tgl_lap, $user_id);

			if ($this->db->trans_status() === FALSE) {
				throw new RuntimeException('Terjadi kegagalan transaksi database.');
			}

			$this->db->trans_commit();

			return array(
				'ok'           => TRUE,
				'id_transaksi' => $id_transaksi,
				'errors'       => array(),
				'warnings'     => array(),
			);
		} catch (Throwable $e) {
			$this->db->trans_rollback();
			return array(
				'ok'       => FALSE,
				'errors'   => array($e->getMessage()),
				'warnings' => array(),
			);
		}
	}

	/**
	 * Terjemahkan token aturan transaksi menjadi 2 hingga 4 baris jurnal seimbang.
	 *
	 * @param array  $p            Data transaksi yang sudah tervalidasi
	 * @param string $id_transaksi
	 * @return array ['keterangan' => string, 'legs' => array]
	 */
	private function _resolve_journal_legs($p, $id_transaksi)
	{
		$rule = $p['rule'];
		$legs = array();
		$ket = $p['keterangan'];

		// 1. Koreksi - Pembatalan Transaksi (COR): balik seluruh leg jurnal transaksi asal
		if ($rule['token_debet'] === '@REV') {
			$asal = $this->db->get_where('input_transaksi', array('id' => (int) $p['ref_transaksi_batal_id']))->row();
			$jurnal_asal = $this->db->get_where('jurnal_umum', array('transaksi_id' => (int) $p['ref_transaksi_batal_id']))->row();
			if (! $asal || ! $jurnal_asal) {
				throw new RuntimeException('Jurnal transaksi asal tidak ditemukan untuk dibatalkan.');
			}

			$detail_asal = $this->db
				->order_by('baris_ke', 'ASC')
				->get_where('detail_jurnal_umum', array('jurnal_umum_id' => (int) $jurnal_asal->id))
				->result_array();

			foreach ($detail_asal as $d) {
				$legs[] = array(
					'akun_id'       => (int) $d['akun_id'],
					'kode_bantu_id' => $d['kode_bantu_id'] ? (int) $d['kode_bantu_id'] : NULL,
					'debet'         => (float) $d['kredit'],
					'kredit'        => (float) $d['debet'],
				);
			}

			$ket = '[KOREKSI ' . $asal->id_transaksi . '] ' . $p['keterangan'];
			return array('keterangan' => $ket, 'legs' => $legs);
		}

		// 2. Pelepasan Aset Tetap (hingga 4-leg sesuai Input Transaksi!AQ:AS)
		if ($rule['token_debet'] === '@DISP') {
			$aset = $this->db->get_where('daftar_aset_tetap', array('id' => (int) $p['aset_tetap_id']))->row();
			if (! $aset) {
				throw new RuntimeException('Aset tetap tidak ditemukan.');
			}

			$harga_jual = (float) $p['nominal_dicatat'];
			$harga_perolehan = (float) $aset->harga_perolehan;
			$dakum = $this->Lumina_aset_model->get_akumulasi_sebelum_tanggal($aset->id, $p['tanggal']);
			$selisih = $harga_perolehan - $dakum - $harga_jual;

			if ($harga_jual > 0.0) {
				$legs[] = array('akun_id' => (int) $p['akun_kb_id'], 'kode_bantu_id' => NULL, 'debet' => $harga_jual, 'kredit' => 0.0);
			}
			if ($dakum > 0.0) {
				$legs[] = array('akun_id' => (int) $aset->akun_akumulasi_id, 'kode_bantu_id' => NULL, 'debet' => $dakum, 'kredit' => 0.0);
			}
			$legs[] = array('akun_id' => (int) $aset->akun_aset_id, 'kode_bantu_id' => NULL, 'debet' => 0.0, 'kredit' => $harga_perolehan);

			if (abs($selisih) > 0.01) {
				if ($selisih > 0.0) {
					$akun_rugi = $this->_get_akun_id_by_kode('6203');
					$legs[] = array('akun_id' => $akun_rugi, 'kode_bantu_id' => NULL, 'debet' => $selisih, 'kredit' => 0.0);
				} else {
					$akun_laba = $this->_get_akun_id_by_kode('6102');
					$legs[] = array('akun_id' => $akun_laba, 'kode_bantu_id' => NULL, 'debet' => 0.0, 'kredit' => abs($selisih));
				}
			}

			return array('keterangan' => $ket, 'legs' => $legs);
		}

		// 3. Transaksi standar 2-leg berdasarkan token_debet & token_kredit
		$akun_debet_id = $this->_resolve_token_akun($rule['token_debet'], $p);
		$akun_kredit_id = $this->_resolve_token_akun($rule['token_kredit'], $p);

		$bantu_debet = ($rule['pihak'] !== '-' && $rule['sisi_bantu'] === 'D') ? $p['kode_bantu_id'] : NULL;
		$bantu_kredit = ($rule['pihak'] !== '-' && $rule['sisi_bantu'] === 'K') ? $p['kode_bantu_id'] : NULL;

		$legs[] = array(
			'akun_id'       => $akun_debet_id,
			'kode_bantu_id' => $bantu_debet,
			'debet'         => (float) $p['nominal_dicatat'],
			'kredit'        => 0.0,
		);
		$legs[] = array(
			'akun_id'       => $akun_kredit_id,
			'kode_bantu_id' => $bantu_kredit,
			'debet'         => 0.0,
			'kredit'        => (float) $p['nominal_dicatat'],
		);

		return array('keterangan' => $ket, 'legs' => $legs);
	}

	/**
	 * Terjemahkan satu token akun (@KB, @R, @K, @STOK, @BEBANITEM, @ASETKAT, #kode) ke ID kode_akun.
	 *
	 * @param string $token
	 * @param array  $p
	 * @return int
	 */
	private function _resolve_token_akun($token, $p)
	{
		if ($token === '@KB') {
			return (int) $p['akun_kb_id'];
		}
		if ($token === '@R') {
			return (int) $p['rincian_akun_id'];
		}
		if ($token === '@K') {
			return (int) $p['akun_lawan_id'];
		}
		if ($token === '@STOK' || $token === '@BEBANITEM') {
			$item = $this->db->get_where('perlengkapan', array('id' => (int) $p['perlengkapan_id']))->row();
			if (! $item) {
				throw new RuntimeException('Item perlengkapan tidak ditemukan.');
			}
			return ($token === '@STOK') ? (int) $item->akun_stok_id : (int) $item->akun_beban_id;
		}
		if ($token === '@ASETKAT') {
			$kat = $this->db->get_where('kategori_aset', array('id' => (int) $p['kategori_aset_id']))->row();
			if (! $kat) {
				throw new RuntimeException('Kategori aset tidak ditemukan.');
			}
			return (int) $kat->akun_aset_id;
		}
		if (substr($token, 0, 1) === '#') {
			return $this->_get_akun_id_by_kode(substr($token, 1));
		}

		throw new RuntimeException('Token akun tidak dikenal: ' . $token);
	}

	/**
	 * Cari ID akun berdasarkan kode_akun (misal '1103' atau '6203').
	 *
	 * @param string $kode
	 * @return int
	 */
	private function _get_akun_id_by_kode($kode)
	{
		$row = $this->db->get_where('kode_akun', array('kode_akun' => (string) $kode))->row();
		if (! $row) {
			throw new RuntimeException('Kode akun ' . $kode . ' tidak ditemukan di master Kode Akun.');
		}
		return (int) $row->id;
	}

	/**
	 * Perbarui nilai_dibayar dan status_faktur saat pelunasan piutang/utang diposting.
	 *
	 * @param int   $faktur_id
	 * @param float $nominal_bayar
	 * @return void
	 */
	private function _apply_faktur_payment($faktur_id, $nominal_bayar)
	{
		$faktur = $this->db->get_where('piutang_utang', array('id' => (int) $faktur_id))->row();
		if (! $faktur) {
			throw new RuntimeException('Faktur pelunasan tidak ditemukan.');
		}

		$dibayar_baru = (float) $faktur->nilai_dibayar + (float) $nominal_bayar;
		$sisa = (float) $faktur->nilai_faktur - $dibayar_baru;
		$status_baru = ($sisa <= 0.01) ? 'LUNAS' : 'SEBAGIAN';

		$this->db->where('id', (int) $faktur_id)->update('piutang_utang', array(
			'nilai_dibayar' => round($dibayar_baru, 2),
			'status_faktur' => $status_baru,
		));
	}

	/**
	 * Terapkan efek pembatalan pada transaksi asal saat COR diposting.
	 *
	 * @param int    $trx_asal_id
	 * @param string $tgl_koreksi
	 * @return void
	 */
	private function _apply_cancellation_side_effects($trx_asal_id, $tgl_koreksi)
	{
		$asal = $this->db->get_where('input_transaksi', array('id' => (int) $trx_asal_id))->row();
		if (! $asal) {
			return;
		}

		$this->db->where('id', (int) $trx_asal_id)->update('input_transaksi', array('status' => 'DIBATALKAN'));

		$rule_asal = $this->db->get_where('jenis_transaksi', array('id' => (int) $asal->jenis_transaksi_id))->row();
		if (! $rule_asal) {
			return;
		}

		// Jika transaksi asal adalah kredit, batalkan fakturnya (bila belum ada pembayaran).
		if ($rule_asal->pihak !== '-' && $rule_asal->grup_ref === 'NONE') {
			$faktur = $this->db->get_where('piutang_utang', array('transaksi_sumber_id' => (int) $trx_asal_id))->row();
			if ($faktur) {
				$this->db->where('id', (int) $faktur->id)->update('piutang_utang', array(
					'status_faktur' => 'DIBATALKAN',
				));
			}
		}

		// Jika transaksi asal adalah pelunasan FP/FU, kurangi nilai_dibayar pada faktur terkait.
		if (in_array($rule_asal->grup_ref, array('FP', 'FU'), TRUE) && $asal->ref_faktur_id) {
			$faktur = $this->db->get_where('piutang_utang', array('id' => (int) $asal->ref_faktur_id))->row();
			if ($faktur) {
				$dibayar_baru = max(0.0, (float) $faktur->nilai_dibayar - (float) $asal->nominal_dicatat);
				$status_baru = ($dibayar_baru <= 0.01) ? 'BELUM LUNAS' : (($dibayar_baru < (float) $faktur->nilai_faktur - 0.01) ? 'SEBAGIAN' : 'LUNAS');
				$this->db->where('id', (int) $faktur->id)->update('piutang_utang', array(
					'nilai_dibayar' => round($dibayar_baru, 2),
					'status_faktur' => $status_baru,
				));
			}
		}

		// Jika transaksi asal adalah pembelian atau pelepasan aset, pulihkan status aset terkait.
		if ($rule_asal->token_debet === '@ASETKAT') {
			$this->Lumina_aset_model->revert_purchase($trx_asal_id, $tgl_koreksi);
		} elseif ($rule_asal->token_debet === '@DISP') {
			$this->Lumina_aset_model->revert_disposal($trx_asal_id);
		}
	}

	/**
	 * Hasilkan ID transaksi berikutnya dengan format TRX-XXXX.
	 *
	 * @return string
	 */
	private function _generate_next_id_transaksi()
	{
		$rows = $this->db->select('id_transaksi')->from('input_transaksi')->get()->result_array();
		$max_num = 0;
		foreach ($rows as $r) {
			if (preg_match('/(\d+)$/', $r['id_transaksi'], $m)) {
				$num = (int) $m[1];
				if ($num > $max_num) {
					$max_num = $num;
				}
			}
		}
		return 'TRX-' . str_pad((string) ($max_num + 1), 4, '0', STR_PAD_LEFT);
	}
}
