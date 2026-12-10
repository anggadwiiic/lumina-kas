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
			->select('t.id, t.id_transaksi, t.tanggal, jt.nama_jenis, t.no_bukti, t.keterangan, t.kas_bank, t.nominal_dicatat, p.nama_proyek, kb.nama AS nama_pihak, t.kode_jurnal, t.status')
			->from('input_transaksi AS t')
			->join('jenis_transaksi AS jt', 'jt.id = t.jenis_transaksi_id', 'left')
			->join('daftar_proyek AS p', 'p.id = t.proyek_id', 'left')
			->join('kode_bantu AS kb', 'kb.id = t.kode_bantu_id', 'left');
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

		// Bangun Ringkasan Jurnal (Debet / Kredit) per transaksi sesuai kolom V pada sheet Input Transaksi Excel
		$ringkasan_map = array();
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
				$ringkasan_map[$tid][] = $jl['nama_akun'] . ' (' . $sisi . ')';
			}
		}

		foreach ($rows as &$r) {
			$tid = (int) $r['id'];
			$r['ringkasan_jurnal'] = isset($ringkasan_map[$tid]) ? implode(' / ', $ringkasan_map[$tid]) : '-';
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

		$data = array(
			'title'                => $batal_trx ? 'Pembatalan Transaksi' : 'Tambah Transaksi Baru',
			'breadcrumb'           => $batal_trx ? 'Pembatalan Transaksi' : 'Tambah Transaksi',
			'periode'              => $periode,
			'meta'                 => $meta,
			'umur_manfaat_default' => $umur_manfaat_default,
			'batal_trx'            => $batal_trx,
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

		$tanggal = trim((string) $this->input->get('tanggal', TRUE));
		if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
			$tanggal = date('Y-m-d');
		}

		$stats = $this->Lumina_transaksi_model->get_perlengkapan_stats($tanggal);
		return $this->json_response(array('ok' => TRUE, 'items' => array_values($stats)));
	}
}
