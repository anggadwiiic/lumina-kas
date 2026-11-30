<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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

		$rows = $this->db
			->select('t.id, t.id_transaksi, t.tanggal, jt.nama_jenis, t.no_bukti, t.keterangan, t.kas_bank, t.nominal_dicatat, p.nama_proyek, kb.nama AS nama_pihak, t.kode_jurnal, t.status')
			->from('input_transaksi AS t')
			->join('jenis_transaksi AS jt', 'jt.id = t.jenis_transaksi_id', 'left')
			->join('daftar_proyek AS p', 'p.id = t.proyek_id', 'left')
			->join('kode_bantu AS kb', 'kb.id = t.kode_bantu_id', 'left')
			->order_by('t.tanggal', 'DESC')
			->order_by('t.id', 'DESC')
			->get()
			->result_array();

		$data = array(
			'title'      => 'Input Transaksi',
			'breadcrumb' => 'Input Transaksi',
			'periode'    => $periode,
			'rows'       => $rows,
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('transaksi/index', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Halaman formulir khusus untuk mencatat transaksi baru atau jurnal pembalik (?batal=ID).
	 */
	public function tambah()
	{
		$this->authorize('input_transaksi', 'tambah');

		$periode = $this->get_active_periode();
		$meta = $this->Lumina_transaksi_model->get_form_metadata($periode['tgl_lap']);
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
			'title'      => $batal_trx ? 'Pembatalan Transaksi' : 'Tambah Transaksi Baru',
			'breadcrumb' => $batal_trx ? 'Pembatalan Transaksi' : 'Tambah Transaksi',
			'periode'    => $periode,
			'meta'       => $meta,
			'batal_trx'  => $batal_trx,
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
	 * Endpoint AJAX untuk menghitung stok & harga rata-rata bergerak perlengkapan pada tanggal terpilih.
	 */
	public function perlengkapan_info()
	{
		$this->authorize('input_transaksi', 'lihat');

		$tanggal = trim((string) $this->input->get('tanggal', TRUE));
		if ( ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
			$tanggal = date('Y-m-d');
		}

		$stats = $this->Lumina_transaksi_model->get_perlengkapan_stats($tanggal);
		return $this->json_response(array('ok' => TRUE, 'items' => array_values($stats)));
	}
}
