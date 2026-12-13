<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller seluruh laporan akuntansi & monitoring proyek/anggaran LUMINA.
 */
class Laporan extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Lumina_report_model');
	}

	public function buku_besar()
	{
		$this->authorize('buku_besar', 'lihat');
		list($pengaturan, $periode, $tgl_awal) = $this->_context();

		$akun_list = $this->db
			->select('id, kode_akun, nama_akun, pos_saldo')
			->from('kode_akun')
			->where('aktif', 1)
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$selected_id = (int) $this->input->get('akun_id');
		if ($selected_id <= 0 && ! empty($akun_list)) {
			$selected_id = (int) $akun_list[0]['id'];
		}

		$laporan = $this->Lumina_report_model->get_buku_besar(
			$selected_id,
			$tgl_awal,
			$periode['tgl_mulai'],
			$periode['tgl_lap']
		);

		$this->_render_view('laporan/buku_besar', array(
			'title'       => 'Buku Besar',
			'pengaturan'  => $pengaturan,
			'periode'     => $periode,
			'akun_list'   => $akun_list,
			'selected_id' => $selected_id,
			'laporan'     => $laporan,
		));
	}

	public function buku_besar_pembantu()
	{
		$this->authorize('buku_besar_pembantu', 'lihat');
		list($pengaturan, $periode, $tgl_awal) = $this->_context();

		$pihak_list = $this->db
			->select('id, kode_bantu, nama, status')
			->from('kode_bantu')
			->where('aktif', 1)
			->order_by('kode_bantu', 'ASC')
			->get()
			->result_array();

		$selected_id = (int) $this->input->get('kode_bantu_id');
		if ($selected_id <= 0 && ! empty($pihak_list)) {
			$selected_id = (int) $pihak_list[0]['id'];
		}

		$laporan = $this->Lumina_report_model->get_buku_besar_pembantu(
			$selected_id,
			$tgl_awal,
			$periode['tgl_mulai'],
			$periode['tgl_lap']
		);

		$this->_render_view('laporan/buku_besar_pembantu', array(
			'title'       => 'Buku Besar Pembantu',
			'pengaturan'  => $pengaturan,
			'periode'     => $periode,
			'pihak_list'  => $pihak_list,
			'selected_id' => $selected_id,
			'laporan'     => $laporan,
		));
	}

	public function neraca_saldo()
	{
		$this->authorize('neraca_saldo', 'lihat');
		list($pengaturan, $periode, $tgl_awal) = $this->_context();

		$laporan = $this->Lumina_report_model->get_neraca_saldo($tgl_awal, $periode['tgl_mulai'], $periode['tgl_lap']);

		$this->_render_view('laporan/neraca_saldo', array(
			'title'      => 'Neraca Saldo',
			'pengaturan' => $pengaturan,
			'periode'    => $periode,
			'laporan'    => $laporan,
		));
	}

	public function neraca_lajur()
	{
		$this->authorize('neraca_lajur', 'lihat');
		list($pengaturan, $periode, $tgl_awal) = $this->_context();

		$laporan = $this->Lumina_report_model->get_neraca_lajur($tgl_awal, $periode['tgl_mulai'], $periode['tgl_lap']);

		$this->_render_view('laporan/neraca_lajur', array(
			'title'      => 'Neraca Lajur',
			'pengaturan' => $pengaturan,
			'periode'    => $periode,
			'laporan'    => $laporan,
		));
	}

	public function laba_rugi()
	{
		$this->authorize('laba_rugi', 'lihat');
		list($pengaturan, $periode, $tgl_awal) = $this->_context();

		$laporan = $this->Lumina_report_model->get_laba_rugi($tgl_awal, $periode['tgl_mulai'], $periode['tgl_lap']);

		$this->_render_view('laporan/laba_rugi', array(
			'title'      => 'Laporan Laba Rugi',
			'pengaturan' => $pengaturan,
			'periode'    => $periode,
			'laporan'    => $laporan,
		));
	}

	public function neraca()
	{
		$this->authorize('neraca', 'lihat');
		list($pengaturan, $periode, $tgl_awal) = $this->_context();

		$laporan = $this->Lumina_report_model->get_neraca($tgl_awal, $periode['tgl_mulai'], $periode['tgl_lap']);

		$this->_render_view('laporan/neraca', array(
			'title'      => 'Laporan Neraca',
			'pengaturan' => $pengaturan,
			'periode'    => $periode,
			'laporan'    => $laporan,
		));
	}

	public function analisis_proyek()
	{
		$this->authorize('analisis_proyek', 'lihat');
		list($pengaturan, $periode, $tgl_awal) = $this->_context();

		$dari = $this->input->get('dari');
		$sampai = $this->input->get('sampai');
		$dari_tgl = ($dari && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) ? $dari : $tgl_awal;
		$sampai_tgl = ($sampai && preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) ? $sampai : $periode['tgl_lap'];

		$laporan = $this->Lumina_report_model->get_analisis_proyek($dari_tgl, $sampai_tgl);

		$this->_render_view('laporan/analisis_proyek', array(
			'title'      => 'Analisis Proyek',
			'pengaturan' => $pengaturan,
			'periode'    => $periode,
			'dari_tgl'   => $dari_tgl,
			'sampai_tgl' => $sampai_tgl,
			'laporan'    => $laporan,
		));
	}

	public function anggaran()
	{
		$this->authorize('anggaran', 'lihat');
		list($pengaturan, $periode) = $this->_context();

		$tahun_filter = $this->input->get('tahun');
		$bulan_filter = $this->input->get('bulan');
		$tahun = ($tahun_filter !== NULL && $tahun_filter !== '') ? (int) $tahun_filter : 0;
		$bulan = ($bulan_filter !== NULL && $bulan_filter !== '') ? (int) $bulan_filter : 0;

		$rows = $this->Lumina_report_model->get_anggaran_realisasi($tahun > 0 ? $tahun : NULL, ($bulan >= 1 && $bulan <= 12) ? $bulan : NULL);

		$this->_render_view('laporan/anggaran', array(
			'title'        => 'Anggaran & Realisasi',
			'pengaturan'   => $pengaturan,
			'periode'      => $periode,
			'rows'         => $rows,
			'tahun_filter' => $tahun,
			'bulan_filter' => $bulan,
		));
	}

	/**
	 * Halaman formulir khusus untuk menambah atau mengubah pos anggaran bulanan.
	 *
	 * @param int $id ID anggaran (0 = tambah baru)
	 */
	public function anggaran_form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('anggaran', $id > 0 ? 'ubah' : 'tambah');
		list($pengaturan, $periode) = $this->_context();

		$item = NULL;
		if ($id > 0) {
			$item = $this->db->get_where('anggaran', array('id' => $id))->row();
			if ( ! $item) {
				$this->session->set_flashdata('lumina_err', 'Data anggaran tidak ditemukan.');
				redirect('Anggaran');
			}
		}

		$akun_list = $this->db
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_laporan', 'LABA RUGI')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$proyek_list = $this->db
			->from('daftar_proyek')
			->where('aktif', 1)
			->order_by('id', 'ASC')
			->get()
			->result_array();

		$this->_render_view('laporan/anggaran_form', array(
			'title'             => $item ? 'Ubah Anggaran Bulanan' : 'Tambah Anggaran Bulanan',
			'breadcrumb_parent' => array('label' => 'Anggaran', 'url' => 'Anggaran'),
			'pengaturan'        => $pengaturan,
			'periode'           => $periode,
			'item'              => $item,
			'akun_list'         => $akun_list,
			'proyek_list'       => $proyek_list,
		));
	}

	/**
	 * Simpan atau perbarui pos anggaran bulanan per akun dan proyek.
	 */
	public function simpan_anggaran()
	{
		$id = (int) $this->input->post('id');
		$this->authorize('anggaran', $id > 0 ? 'ubah' : 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Anggaran');
		}

		$tahun = (int) $this->input->post('tahun');
		$bulan = (int) $this->input->post('bulan');
		$akun_id = (int) $this->input->post('akun_id');
		$proyek_id = (int) $this->input->post('proyek_id');
		$nilai_anggaran = (float) $this->input->post('nilai_anggaran');
		$keterangan = trim((string) $this->input->post('keterangan', TRUE));

		if ($tahun < 2000 || $tahun > 2100 || $bulan < 1 || $bulan > 12) {
			$this->session->set_flashdata('lumina_err', 'Tahun dan bulan anggaran harus valid (bulan 1 sampai 12).');
			redirect('Anggaran');
		}
		if ($nilai_anggaran < 0) {
			$this->session->set_flashdata('lumina_err', 'Nilai anggaran tidak boleh kurang dari 0.');
			redirect('Anggaran');
		}

		$akun_ok = $this->db->where('id', $akun_id)->where('aktif', 1)->count_all_results('kode_akun') > 0;
		$proyek_ok = $this->db->where('id', $proyek_id)->where('aktif', 1)->count_all_results('daftar_proyek') > 0;
		if ( ! $akun_ok || ! $proyek_ok) {
			$this->session->set_flashdata('lumina_err', 'Akun laba rugi dan proyek wajib dipilih dari daftar aktif.');
			redirect('Anggaran');
		}

		$dup = $this->db
			->where('tahun', $tahun)
			->where('bulan', $bulan)
			->where('akun_id', $akun_id)
			->where('proyek_id', $proyek_id)
			->where('id !=', $id)
			->count_all_results('anggaran');

		if ($dup > 0) {
			$this->session->set_flashdata('lumina_err', 'Anggaran untuk kombinasi periode, akun, dan proyek tersebut sudah ada. Klik Ubah pada baris yang sudah ada.');
			redirect('Anggaran');
		}

		$data = array(
			'tahun'          => $tahun,
			'bulan'          => $bulan,
			'akun_id'        => $akun_id,
			'proyek_id'      => $proyek_id,
			'nilai_anggaran' => $nilai_anggaran,
			'keterangan'     => $keterangan !== '' ? $keterangan : NULL,
		);

		if ($id > 0) {
			$this->db->where('id', $id)->update('anggaran', $data);
			$this->session->set_flashdata('lumina_ok', 'Data anggaran berhasil diperbarui.');
		} else {
			$this->db->insert('anggaran', $data);
			$this->session->set_flashdata('lumina_ok', 'Anggaran baru berhasil disimpan.');
		}

		redirect('Anggaran');
	}

	/**
	 * Hapus satu baris anggaran berdasarkan ID.
	 */
	public function hapus_anggaran()
	{
		$this->authorize('anggaran', 'hapus');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Anggaran');
		}

		$id = (int) $this->input->post('id');
		if ($id <= 0) {
			$this->session->set_flashdata('lumina_err', 'Data anggaran tidak ditemukan.');
			redirect('Anggaran');
		}

		$this->db->where('id', $id)->delete('anggaran');
		$this->session->set_flashdata('lumina_ok', 'Baris anggaran berhasil dihapus.');
		redirect('Anggaran');
	}

	private function _context()
	{
		$pengaturan = $this->Lumina_report_model->get_pengaturan();
		$periode = $this->get_active_periode();
		$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
			? $pengaturan->tgl_awal_pembukuan
			: $periode['tgl_mulai'];

		return array($pengaturan, $periode, $tgl_awal);
	}

	private function _render_view($view, $data)
	{
		$data['breadcrumb'] = $data['title'];
		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view($view, $data);
		$this->load->view('partials/footer', $data);
	}
}
