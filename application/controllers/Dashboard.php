<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Beranda (Home) LUMINA.
 * Menampilkan pemilih periode laporan dan ringkasan posisi serta kinerja keuangan
 * sesuai sheet Home pada LUMINA_SYSTEM_BARUU.xlsm.
 */
class Dashboard extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->authorize('home', 'lihat');
		$this->load->model('Lumina_report_model');
		$this->load->model('Lumina_aset_model');
	}

	public function index()
	{
		$pengaturan = $this->Lumina_report_model->get_pengaturan();
		$periode = $this->get_active_periode();
		$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
			? $pengaturan->tgl_awal_pembukuan
			: $periode['tgl_mulai'];

		$neraca = $this->Lumina_report_model->get_neraca($tgl_awal, $periode['tgl_mulai'], $periode['tgl_lap']);
		$laba_rugi = $this->Lumina_report_model->get_laba_rugi($tgl_awal, $periode['tgl_mulai'], $periode['tgl_lap']);
		$hari_peringatan = ($pengaturan && (int) $pengaturan->hari_peringatan_jatuh_tempo > 0)
			? (int) $pengaturan->hari_peringatan_jatuh_tempo
			: 7;
		$tempo_alert = $this->Lumina_report_model->get_ringkasan_tempo($hari_peringatan);

		$data = array(
			'title'       => 'Beranda',
			'breadcrumb'  => 'Beranda',
			'pengaturan'  => $pengaturan,
			'periode'     => $periode,
			'tempo_alert' => $tempo_alert,
			'keuangan'   => array(
				'total_aset'        => $neraca['total_aset'],
				'total_aset_lancar' => $neraca['total_aset_lancar'],
				'total_aset_tetap'  => $neraca['total_aset_tetap'],
				'total_liabilitas'  => $neraca['total_liabilitas'],
				'total_ekuitas'     => $neraca['total_ekuitas'],
				'total_pendapatan'  => $laba_rugi['total_pendapatan'],
				'total_beban'       => $laba_rugi['total_hpp'] + $laba_rugi['total_biaya'],
				'laba_bersih'       => $laba_rugi['laba_bersih'],
				'seimbang'          => $neraca['seimbang'],
				'selisih'           => $neraca['selisih'],
			),
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('dashboard', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Simpan pilihan periode (Tanggal, Bulan, Tahun) ke sesi dan sinkronkan penyusutan otomatis.
	 */
	public function set_periode()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Dashboard');
		}

		$tahun   = (int) $this->input->post('tahun');
		$bulan   = (int) $this->input->post('bulan');
		$tanggal = (int) $this->input->post('tanggal');

		$tahun   = ($tahun >= 2000 && $tahun <= 2100) ? $tahun : (int) date('Y');
		$bulan   = ($bulan >= 1 && $bulan <= 12) ? $bulan : (int) date('n');
		$tanggal = ($tanggal >= 1 && $tanggal <= 31) ? $tanggal : 31;

		$this->session->set_userdata('lumina_periode', array(
			'tanggal' => $tanggal,
			'bulan'   => $bulan,
			'tahun'   => $tahun,
		));

		$periode = $this->get_active_periode();
		$this->Lumina_aset_model->sync_penyusutan($periode['tgl_lap'], $this->session->userdata('user_id'));

		redirect('Dashboard');
	}
}
