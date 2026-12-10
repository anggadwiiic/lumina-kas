<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
			->select("
				v.no_jurnal,
				v.tanggal,
				v.jenis_jurnal,
				v.sumber,
				v.kode_akun,
				v.nama_akun,
				v.nama_pihak,
				v.debet,
				v.kredit,
				v.keterangan,
				v.jurnal_umum_id,
				v.baris_ke,
				COALESCE(NULLIF(it.keterangan, ''), a.nama_aset) AS nama_aset_trx
			", FALSE)
			->from('v_jurnal_umum AS v')
			->join('penyusutan AS p', "p.jurnal_umum_id = v.jurnal_umum_id AND v.sumber = 'DEP'", 'left')
			->join('daftar_aset_tetap AS a', 'a.id = p.aset_tetap_id', 'left')
			->join('input_transaksi AS it', 'it.id = a.transaksi_beli_id', 'left');

		if ($year_filter['selected'] !== 'all') {
			$yr = $year_filter['selected'];
			$this->db->where('v.tanggal >=', $yr . '-01-01');
			$this->db->where('v.tanggal <=', $yr . '-12-31');
		}

		$rows = $this->db
			->order_by('v.tanggal', 'DESC')
			->order_by('v.jurnal_umum_id', 'DESC')
			->order_by('v.baris_ke', 'ASC')
			->get()
			->result_array();

		foreach ($rows as &$r) {
			if ($r['sumber'] === 'DEP' && ! empty($r['nama_aset_trx'])) {
				if ((float) $r['debet'] > 0.0) {
					$r['nama_akun'] = 'Beban Penyusutan - ' . $r['nama_aset_trx'];
				} elseif ((float) $r['kredit'] > 0.0) {
					$r['nama_akun'] = 'Akumulasi Penyusutan - ' . $r['nama_aset_trx'];
				}
			}
		}
		unset($r);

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