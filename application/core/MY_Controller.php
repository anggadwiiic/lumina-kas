<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('rbac');
		$this->load->helper('rbac');
	}

	protected function json_response($data, $status_code = 200)
	{
		return $this->output
			->set_status_header($status_code)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($data));
	}
}

class Auth_Controller extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('logged') !== TRUE || empty($this->session->userdata('role_id'))) {
			$this->session->sess_destroy();
			if ($this->input->is_ajax_request()) {
				$this->json_response(array(
					'status'   => 'danger',
					'message'  => 'Sesi login telah berakhir. Silakan masuk kembali.',
					'redirect' => site_url('Auth'),
				), 401)->_display();
				exit;
			}

			redirect('Auth');
		}

		// Pastikan akun yang sedang login masih berstatus aktif di database (real-time revocation saat dinonaktifkan Owner)
		$uid = (int) $this->session->userdata('user_id');
		$aktif_row = $uid > 0
			? $this->db->select('aktif')->get_where('users', array('id' => $uid))->row()
			: NULL;

		if ( ! $aktif_row || (int) $aktif_row->aktif !== 1) {
			$this->session->sess_destroy();
			if ($this->input->is_ajax_request()) {
				$this->json_response(array(
					'status'   => 'danger',
					'message'  => 'Akun Anda telah dinonaktifkan. Hubungi Owner.',
					'redirect' => site_url('Auth'),
				), 401)->_display(); 
				exit;
			}

			redirect('Auth');
		}
	}

	protected function authorize($kode_modul, $aksi = 'lihat')
	{
		if ($this->rbac->can($kode_modul, $aksi)) {
			return TRUE;
		}

		if ($this->input->is_ajax_request()) {
			$this->json_response(array(
				'status'  => 'danger',
				'message' => 'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
			), 403)->_display();
			exit;
		}

		show_error('Anda tidak memiliki hak akses untuk membuka halaman ini.', 403, 'Akses Ditolak');
	}

	protected function get_active_periode()
	{
		$pengaturan = $this->db->get_where('pengaturan', array('id' => 1))->row();
		$saved = $this->session->userdata('lumina_periode');

		if (is_array($saved) && isset($saved['tahun'], $saved['bulan'], $saved['tanggal'])) {
			$tahun   = (int) $saved['tahun'];
			$bulan   = (int) $saved['bulan'];
			$tanggal = (int) $saved['tanggal'];
		} else {
			$ref_date = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
				? $pengaturan->tgl_awal_pembukuan
				: date('Y-m-d');
			$tahun   = (int) date('Y', strtotime($ref_date));
			$bulan   = (int) date('n', strtotime($ref_date));
			$tanggal = (int) date('t', strtotime($ref_date));
		}

		$tgl_mulai = sprintf('%04d-%02d-01', $tahun, $bulan);
		$akhir_bln = (int) date('t', strtotime($tgl_mulai));
		$tgl_lap   = sprintf('%04d-%02d-%02d', $tahun, $bulan, min($tanggal, $akhir_bln));

		return array(
			'tanggal'   => $tanggal,
			'bulan'     => $bulan,
			'tahun'     => $tahun,
			'tgl_mulai' => $tgl_mulai,
			'tgl_lap'   => $tgl_lap,
		);
	}

	protected function render_module($title, $subtitle, $columns, $rows, $options = array())
	{
		$data = array(
			'title'      => $title,
			'breadcrumb' => $title,
			'subtitle'   => $subtitle,
			'columns'    => $columns,
			'rows'       => $rows,
			'notice'         => isset($options['notice']) ? $options['notice'] : '',
			'notice_variant' => isset($options['notice_variant']) ? $options['notice_variant'] : 'info',
			'periode'    => isset($options['periode']) ? $options['periode'] : NULL,
			'modul_kode' => isset($options['modul_kode']) ? $options['modul_kode'] : '',
			'empty_text' => isset($options['empty_text']) ? $options['empty_text'] : 'Belum ada data untuk ditampilkan.',
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('modul_list', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Kelompokkan baris data berdasarkan bulan (YYYY-MM) dengan mempertahankan urutan asli.
	 *
	 * @param array  $rows
	 * @param string $date_key
	 * @return array
	 */
	protected function group_rows_by_month($rows, $date_key = 'tanggal')
	{
		$nama_bulan = array(
			1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
			5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
			9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
		);

		$groups = array();
		foreach ($rows as $row) {
			$raw = isset($row[$date_key]) ? (string) $row[$date_key] : '';
			$ts = $raw !== '' ? strtotime($raw) : FALSE;
			if ($ts === FALSE) {
				$ym = 'tanpa-tanggal';
				$label = 'Tanpa Tanggal';
			} else {
				$ym = date('Y-m', $ts);
				$m = (int) date('n', $ts);
				$label = (isset($nama_bulan[$m]) ? $nama_bulan[$m] : date('F', $ts)) . ' ' . date('Y', $ts);
			}

			if (! isset($groups[$ym])) {
				$groups[$ym] = array(
					'ym'    => $ym,
					'label' => $label,
					'rows'  => array(),
				);
			}
			$groups[$ym]['rows'][] = $row;
		}

		return array_values($groups);
	}

	/**
	 * Ambil daftar tahun tersedia dari tabel dan tentukan filter tahun aktif dari query GET ?tahun=.
	 *
	 * @param string      $table
	 * @param string      $date_col
	 * @param string|null $default_year
	 * @return array
	 */
	protected function resolve_year_filter($table, $date_col = 'tanggal', $default_year = NULL)
	{
		$rows = $this->db
			->select("DISTINCT YEAR({$date_col}) AS tahun", FALSE)
			->from($table)
			->where("{$date_col} IS NOT NULL", NULL, FALSE)
			->order_by('tahun', 'ASC')
			->get()
			->result_array();

		$years = array();
		foreach ($rows as $r) {
			$y = (string) (isset($r['tahun']) ? (int) $r['tahun'] : 0);
			if ($y > 0) {
				$years[] = $y;
			}
		}

		$raw = trim((string) $this->input->get('tahun', TRUE));
		if ($raw === 'all' || $raw === '') {
			$selected = 'all';
		} elseif ($raw !== '' && in_array($raw, $years, TRUE)) {   
			$selected = $raw;
		} elseif ($default_year !== NULL && in_array((string) $default_year, $years, TRUE)) {
			$selected = (string) $default_year;
		} elseif (! empty($years)) {
			$selected = end($years);
		} else {
			$selected = $default_year !== NULL ? (string) $default_year : date('Y');
		}

		return array(
			'years'    => $years,
			'selected' => $selected,
		);
	}
}
