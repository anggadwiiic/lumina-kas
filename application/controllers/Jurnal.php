<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jurnal extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->authorize('jurnal_umum', 'lihat');
	}

	public function index()
	{
		$periode = $this->get_active_periode();
		$default_year = ! empty($periode['tgl_lap']) ? date('Y', strtotime($periode['tgl_lap'])) : date('Y');
		$year_filter = $this->resolve_year_filter('v_jurnal_umum', 'tanggal', $default_year);

		$this->db
			->select('no_jurnal, tanggal, jenis_jurnal, sumber, kode_akun, nama_akun, nama_pihak, debet, kredit, keterangan')
			->from('v_jurnal_umum');
		if ($year_filter['selected'] !== 'all') {
			$yr = $year_filter['selected'];
			$this->db->where('tanggal >=', $yr . '-01-01');
			$this->db->where('tanggal <=', $yr . '-12-31');
		}
		$rows = $this->db
			->order_by('tanggal', 'DESC')
			->order_by('jurnal_umum_id', 'DESC')
			->order_by('baris_ke', 'ASC')
			->get()
			->result_array();

		$month_groups = $this->group_rows_by_month($rows, 'tanggal');
		foreach ($month_groups as &$mg) {
			$total_debet = 0.0;
			$total_kredit = 0.0;
			foreach ($mg['rows'] as $mr) {
				$total_debet += (float) $mr['debet'];
				$total_kredit += (float) $mr['kredit'];
			}
			$mg['total_debet'] = $total_debet;
			$mg['total_kredit'] = $total_kredit;
		}
		unset($mg);

		$data = array(
			'title'        => 'Jurnal Umum',
			'breadcrumb'   => 'Jurnal Umum',
			'subtitle'     => 'Catatan seluruh baris jurnal debet dan kredit dari transaksi maupun penyusutan.',
			'periode'      => $periode,
			'modul_kode'   => 'jurnal_umum',
			'year_filter'  => $year_filter,
			'month_groups' => $month_groups,
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('jurnal/index', $data);
		$this->load->view('partials/footer', $data);
	}
}
