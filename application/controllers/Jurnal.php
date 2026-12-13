<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jurnal extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->authorize('jurnal_umum', 'lihat');
		$this->load->helper('jurnal');
	}

	public function index()
	{
		$periode = $this->get_active_periode();
		$default_year = ! empty($periode['tgl_lap']) ? date('Y', strtotime($periode['tgl_lap'])) : date('Y');
		$year_filter = $this->resolve_year_filter('jurnal_umum', 'tanggal', $default_year);

		$sql = "
			SELECT
				v_jurnal_umum.no_jurnal,
				v_jurnal_umum.tanggal,
				v_jurnal_umum.jenis_jurnal,
				v_jurnal_umum.sumber,
				v_jurnal_umum.kode_akun,
				v_jurnal_umum.nama_akun,
				v_jurnal_umum.nama_pihak,
				v_jurnal_umum.debet,
				v_jurnal_umum.kredit,
				v_jurnal_umum.keterangan,
				v_jurnal_umum.jurnal_umum_id,
				v_jurnal_umum.baris_ke,
				COALESCE(NULLIF(it.keterangan, ''), a.nama_aset) AS nama_aset_trx
			FROM " . v_jurnal_umum_sql() . "
			LEFT JOIN penyusutan AS p ON p.jurnal_umum_id = v_jurnal_umum.jurnal_umum_id AND v_jurnal_umum.sumber = 'DEP'
			LEFT JOIN daftar_aset_tetap AS a ON a.id = p.aset_tetap_id
			LEFT JOIN input_transaksi AS it ON it.id = a.transaksi_beli_id
		";

		$params = array();
		if ($year_filter['selected'] !== 'all') {
			$yr = $year_filter['selected'];
			$sql .= " WHERE v_jurnal_umum.tanggal >= ? AND v_jurnal_umum.tanggal <= ? ";
			$params[] = $yr . '-01-01';
			$params[] = $yr . '-12-31';
		}

		$sql .= " ORDER BY v_jurnal_umum.tanggal DESC, v_jurnal_umum.jurnal_umum_id DESC, v_jurnal_umum.baris_ke ASC";

		$rows = $this->db->query($sql, $params)->result_array();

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
			'subtitle'     => 'Catatan seluruh baris jurnal debet dan kredit dari transaksi / penyusutan.',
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
