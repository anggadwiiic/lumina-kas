<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Input Transaksi pintar LUMINA (25 Jenis Transaksi).
 */
class Transaksi extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Lumina_transaksi_model');
	}

	public function index()
	{
		$this->authorize('input_transaksi', 'lihat');

		$periode = $this->get_active_periode();
		$default_year = ! empty($periode['tgl_lap']) ? date('Y', strtotime($periode['tgl_lap'])) : date('Y');
		$year_filter = $this->resolve_year_filter('input_transaksi', 'tanggal', $default_year);

		$this->db
			->select('
				t.id,
				t.id_transaksi,
				t.tanggal,
				jt.nama_jenis,
				jt.pihak,
				jt.grup_ref,
				t.no_bukti,
				t.keterangan,
				t.kas_bank,
				t.nominal_dicatat,
				p.nama_proyek,
				kb.nama AS nama_pihak,
				t.kode_jurnal,
				t.status,
				ka_asal.nama_akun AS nama_beban_faktur_asal
			')
			->from('input_transaksi AS t')
			->join('jenis_transaksi AS jt', 'jt.id = t.jenis_transaksi_id', 'left')
			->join('daftar_proyek AS p', 'p.id = t.proyek_id', 'left')
			->join('kode_bantu AS kb', 'kb.id = t.kode_bantu_id', 'left')
			->join('piutang_utang AS pu', 'pu.id = t.ref_faktur_id', 'left')
			->join('input_transaksi AS t_asal', 't_asal.id = pu.transaksi_sumber_id', 'left')
			->join('kode_akun AS ka_asal', 'ka_asal.id = t_asal.rincian_akun_id', 'left');

		if ($year_filter['selected'] !== 'all') {
			$yr = $year_filter['selected'];
			$this->db->where('t.tanggal >=', $yr . '-01-01');
			$this->db->where('t.tanggal <=', $yr . '-12-31');
		}

		$rows = $this->db
			->order_by('t.tanggal', 'DESC')
			->order_by('t.id', 'DESC')
			->get()
			->result_array();

		// Ambil baris detail jurnal (Debet / Kredit) per transaksi
		$lines_map = array();
		if (! empty($rows)) {
			$trx_ids = array_map('intval', array_column($rows, 'id'));
			$jurnal_lines = $this->db
				->select('ju.transaksi_id, ka.nama_akun, d.debet, d.kredit')
				->from('jurnal_umum AS ju')
				->join('detail_jurnal_umum AS d', 'd.jurnal_umum_id = ju.id', 'inner')
				->join('kode_akun AS ka', 'ka.id = d.akun_id', 'left')
				->where_in('ju.transaksi_id', $trx_ids)
				->order_by('ju.transaksi_id', 'ASC')
				->order_by('d.baris_ke', 'ASC')
				->get()
				->result_array();

			foreach ($jurnal_lines as $jl) {
				$tid = (int) $jl['transaksi_id'];
				$sisi = ((float) $jl['debet'] > 0.0) ? 'D' : 'K';
				$lines_map[$tid][] = array(
					'nama_akun' => (string) $jl['nama_akun'],
					'sisi'      => $sisi,
				);
			}
		}

		foreach ($rows as &$r) {
			$tid = (int) $r['id'];
			$pihak = isset($r['pihak']) ? (string) $r['pihak'] : '-';
			$grup_ref = isset($r['grup_ref']) ? (string) $r['grup_ref'] : 'NONE';
			$r['badge_utang_piutang'] = '';

			if ($pihak === 'UTANG') {
				$r['badge_utang_piutang'] = ($grup_ref === 'FU') ? 'Pelunasan Utang' : 'Utang';
			} elseif ($pihak === 'PIUTANG') {
				$r['badge_utang_piutang'] = ($grup_ref === 'FP') ? 'Pelunasan Piutang' : 'Piutang';
			}

			if (! isset($lines_map[$tid])) {
				$r['ringkasan_jurnal'] = '-';
				continue;
			}

			$trx_lines = $lines_map[$tid];

			// Sesuaikan label Utang berdasarkan Nama Beban pada transaksi Utang / Pelunasan Utang
			if ($pihak === 'UTANG') {
				if ($grup_ref === 'NONE') {
					$nama_beban = '';
					foreach ($trx_lines as $ln) {
						if ($ln['sisi'] === 'D') {
							$nama_beban = $ln['nama_akun'];
							break;
						}
					}
					$label_utang = $this->_map_nama_utang($nama_beban);
					foreach ($trx_lines as &$ln) {
						if ($ln['sisi'] === 'K') {
							$ln['nama_akun'] = $label_utang;
						}
					}
					unset($ln);
				} elseif ($grup_ref === 'FU') {
					$label_utang = $this->_map_nama_utang($r['nama_beban_faktur_asal']);
					foreach ($trx_lines as &$ln) {
						if ($ln['sisi'] === 'D') {
							$ln['nama_akun'] = $label_utang;
						}
					}
					unset($ln);
				}
			}

			$formatted = array();
			foreach ($trx_lines as $ln) {
				$formatted[] = $ln['nama_akun'] . ' (' . $ln['sisi'] . ')';
			}
			$r['ringkasan_jurnal'] = implode(' / ', $formatted);
		}
		unset($r);

		$month_groups = $this->group_rows_by_month($rows, 'tanggal');
		foreach ($month_groups as &$mg) {
			$total_nominal = 0.0;
			foreach ($mg['rows'] as $mr) {
				if (isset($mr['status']) && $mr['status'] === 'OK') {
					$total_nominal += (float) $mr['nominal_dicatat'];
				}
			}
			$mg['total_nominal'] = $total_nominal;
		}
		unset($mg);

		$data = array(
			'title'        => 'Input Transaksi',
			'breadcrumb'   => 'Input Transaksi',
			'periode'      => $periode,
			'rows'         => $rows,
			'year_filter'  => $year_filter,
			'month_groups' => $month_groups,
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('transaksi/index', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Memetakan nama akun beban ke klasifikasi nama utang pada tampilan riwayat transaksi.
	 *
	 * @param string|null $nama_beban
	 * @return string
	 */
	private function _map_nama_utang($nama_beban)
	{
		$lower = strtolower(trim((string) $nama_beban));
		if ($lower === '') {
			return 'Utang usaha';
		}
		if (strpos($lower, 'gaji') !== FALSE || strpos($lower, 'upah') !== FALSE || strpos($lower, 'honor') !== FALSE) {
			return 'Utang gaji';
		}
		if (strpos($lower, 'pajak') !== FALSE) {
			return 'Utang pajak';
		}
		if (strpos($lower, 'lain') !== FALSE) {
			return 'Utang lain lain';
		}
		return 'Utang usaha';
	}

	public function tambah()
	{
		$this->authorize('input_transaksi', 'tambah');

		$periode = $this->get_active_periode();
		$meta = $this->Lumina_transaksi_model->get_form_metadata($periode['tgl_lap']);
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
		$umur_manfaat_default = ($pengaturan && (int) $pengaturan->umur_manfaat_default > 0)
			? (int) $pengaturan->umur_manfaat_default
			: 4;

		$batal_id = (int) $this->input->get('batal');
		$batal_trx = NULL;

		if ($batal_id > 0) {
			$batal_trx = $this->db
				->where('id', $batal_id)
				->where('status', 'OK')
				->where('kode_jurnal !=', 'COR')
				->get('input_transaksi')
				->row();
		}

		$kategori_map = array(
			'pendapatan'  => 'Pendapatan & Piutang',
			'biaya'       => 'Biaya & Utang',
			'aset'        => 'Perlengkapan & Aset Tetap',
			'penyesuaian' => 'Penyesuaian & Transfer Kas',
			'modal'       => 'Modal, Prive & Koreksi',
		);
		$kat_param = trim((string) $this->input->get('kategori', TRUE));
		$kategori_aktif = (empty($batal_trx) && isset($kategori_map[$kat_param])) ? $kat_param : '';
		$kategori_label = $kategori_aktif !== '' ? $kategori_map[$kategori_aktif] : '';

		$page_title = $batal_trx
			? 'Pembatalan Transaksi'
			: ($kategori_label !== '' ? $kategori_label : 'Tambah Transaksi Baru');

		$data = array(
			'title'                => $page_title,
			'breadcrumb'           => $batal_trx ? 'Pembatalan Transaksi' : ($kategori_label !== '' ? $kategori_label : 'Tambah Transaksi'),
			'breadcrumb_parent'    => array('label' => 'Input Transaksi', 'url' => 'Transaksi'),
			'periode'              => $periode,
			'meta'                 => $meta,
			'umur_manfaat_default' => $umur_manfaat_default,
			'batal_trx'            => $batal_trx,
			'kategori_aktif'       => $kategori_aktif,
			'kategori_label'       => $kategori_label,
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('transaksi/form', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Endpoint AJAX untuk memvalidasi dan menyimpan transaksi baru ke database.
	 */
	/**
	 * Endpoint AJAX untuk memvalidasi dan menyimpan transaksi baru ke database.
	 */
	public function simpan()
	{
		$this->authorize('input_transaksi', 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			return $this->json_response(array(
				'ok'      => FALSE,
				'errors'  => array('Metode request tidak valid.'),
			), 405);
		}

		$periode = $this->get_active_periode();
		$payload = $this->input->post(NULL, TRUE);
		$user_id = $this->session->userdata('user_id');

		$hari_ini = date('Y-m-d');
		$tanggal = isset($payload['tanggal']) ? trim((string) $payload['tanggal']) : '';
		if ($tanggal === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || strtotime($tanggal) === FALSE) {
			return $this->json_response(array(
				'ok'     => FALSE,
				'errors' => array('Tanggal transaksi tidak valid.'),
			), 422);
		}
		if ($tanggal > $hari_ini) {
			return $this->json_response(array(
				'ok'     => FALSE,
				'errors' => array('Tanggal transaksi tidak boleh melebihi hari ini (' . date('d/m/Y', strtotime($hari_ini)) . ').'),
			), 422);
		}

		$result = $this->Lumina_transaksi_model->simpan_transaksi($payload, $user_id, $periode['tgl_lap']);
		return $this->json_response($result, $result['ok'] ? 200 : 422);
	}

	/**
	 * Endpoint AJAX untuk membatalkan transaksi secara langsung dari Riwayat Transaksi
	 * dengan membuat jurnal pembalik (COR) otomatis sesuai aturan Excel.
	 */
	public function batalkan()
	{
		$this->authorize('input_transaksi', 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			return $this->json_response(array(
				'ok'     => FALSE,
				'errors' => array('Metode request tidak valid.'),
			), 405);
		}

		$trx_id = (int) $this->input->post('trx_id');
		$asal = $this->db->get_where('input_transaksi', array('id' => $trx_id))->row();
		if (! $asal) {
			return $this->json_response(array(
				'ok'     => FALSE,
				'errors' => array('Transaksi yang dipilih tidak ditemukan.'),
			), 404);
		}

		$cor_rule = $this->db->get_where('jenis_transaksi', array('token_debet' => '@REV', 'aktif' => 1))->row();
		if (! $cor_rule) {
			return $this->json_response(array(
				'ok'     => FALSE,
				'errors' => array('Aturan pembatalan (COR) belum tersedia.'),
			), 500);
		}

		$periode = $this->get_active_periode();
		$user_id = $this->session->userdata('user_id');

		$payload = array(
			'jenis_transaksi_id' => (int) $cor_rule->id,
			'tanggal'            => $asal->tanggal,
			'nominal'            => 0,
			'keterangan'         => 'Pembatalan ' . $asal->id_transaksi,
			'ref_id'             => (int) $asal->id,
			'konfirmasi_ganda'   => 1,
		);

		$result = $this->Lumina_transaksi_model->simpan_transaksi($payload, $user_id, $periode['tgl_lap']);
		if ($result['ok']) {
			$this->session->set_flashdata('lumina_ok', 'Transaksi ' . $asal->id_transaksi . ' berhasil dibatalkan (' . $result['id_transaksi'] . ').');
		}
		return $this->json_response($result, $result['ok'] ? 200 : 422);
	}

	/**
	 * Endpoint AJAX untuk menghitung stok & harga rata-rata bergerak perlengkapan pada tanggal terpilih.
	 */
	public function perlengkapan_info()
	{
		$this->authorize('input_transaksi', 'lihat');

		$hari_ini = date('Y-m-d');
		$tanggal = trim((string) $this->input->get('tanggal', TRUE));
		if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $tanggal > $hari_ini) {
			$tanggal = $hari_ini;
		}

		$stats = $this->Lumina_transaksi_model->get_perlengkapan_stats($tanggal);
		return $this->json_response(array('ok' => TRUE, 'items' => array_values($stats)));
	}
}
