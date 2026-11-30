<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Sistem LUMINA: Kontrol & Audit serta Pengaturan Kebijakan.
 */
class Sistem extends Auth_Controller
{
	public function kontrol_audit()
	{
		$this->authorize('kontrol_audit', 'lihat');

		$jurnal_sum = $this->db
			->select('COALESCE(SUM(debet), 0) AS total_debet, COALESCE(SUM(kredit), 0) AS total_kredit')
			->from('detail_jurnal_umum')
			->get()
			->row();

		$selisih = $jurnal_sum ? abs((float) $jurnal_sum->total_debet - (float) $jurnal_sum->total_kredit) : 0.0;
		$penyusutan_belum = $this->db->where('status_posting', 'Belum')->count_all_results('penyusutan');
		$trx_tanpa_jurnal = $this->db
			->from('input_transaksi AS t')
			->join('jurnal_umum AS j', 'j.transaksi_id = t.id', 'left')
			->where('t.status', 'OK')
			->where('j.id IS NULL', NULL, FALSE)
			->count_all_results();

		$rows = array(
			array(
				'pemeriksaan' => 'Keseimbangan Debet & Kredit Jurnal Umum',
				'hasil'       => 'Selisih Rp ' . number_format($selisih, 0, ',', '.'),
				'status'      => ($selisih < 0.01) ? 'SEIMBANG' : 'DIBATALKAN',
			),
			array(
				'pemeriksaan' => 'Transaksi Aktif Tanpa Jurnal',
				'hasil'       => $trx_tanpa_jurnal . ' transaksi',
				'status'      => ($trx_tanpa_jurnal === 0) ? 'OK' : 'DIBATALKAN',
			),
			array(
				'pemeriksaan' => 'Jadwal Penyusutan Belum Diposting',
				'hasil'       => $penyusutan_belum . ' baris',
				'status'      => ($penyusutan_belum === 0) ? 'OK' : 'Belum',
			),
		);

		$columns = array(
			array('key' => 'pemeriksaan', 'label' => 'Pemeriksaan Sistem'),
			array('key' => 'hasil', 'label' => 'Hasil Pengecekan'),
			array('key' => 'status', 'label' => 'Status', 'type' => 'badge'),
		);

		$this->render_module(
			'Kontrol & Audit',
			'Pengecekan integritas data pembukuan LUMINA.',
			$columns,
			$rows,
			array('periode' => $this->get_active_periode())
		);
	}

	public function pengaturan()
	{
		$this->authorize('pengaturan', 'lihat');

		$data = array(
			'title'      => 'Pengaturan Sistem',
			'breadcrumb' => 'Pengaturan Sistem',
			'p'          => $this->db->get_where('pengaturan', array('id' => 1))->row(),
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('sistem/pengaturan', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Simpan perubahan kebijakan akuntansi perusahaan.
	 */
	public function simpan_pengaturan()
	{
		$this->authorize('pengaturan', 'ubah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Pengaturan');
		}

		$nama = trim((string) $this->input->post('nama_perusahaan', TRUE));
		$subjudul = trim((string) $this->input->post('subjudul_perusahaan', TRUE));
		$tgl_awal = trim((string) $this->input->post('tgl_awal_pembukuan', TRUE));
		$batas_kap = max(0.0, (float) $this->input->post('batas_kapitalisasi'));
		$hari_peringatan = max(1, (int) $this->input->post('hari_peringatan_jatuh_tempo'));
		$stok_min = max(0.0, (float) $this->input->post('stok_minimum_default'));
		$umur_def = max(1, (int) $this->input->post('umur_manfaat_default'));

		if ($nama === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_awal)) {
			$this->session->set_flashdata('lumina_err', 'Nama perusahaan dan tanggal awal pembukuan wajib diisi dengan benar.');
			redirect('Pengaturan');
		}

		$this->db->where('id', 1)->update('pengaturan', array(
			'nama_perusahaan'             => $nama,
			'subjudul_perusahaan'         => $subjudul,
			'tgl_awal_pembukuan'          => $tgl_awal,
			'batas_kapitalisasi'          => round($batas_kap, 2),
			'hari_peringatan_jatuh_tempo' => $hari_peringatan,
			'stok_minimum_default'        => round($stok_min, 2),
			'umur_manfaat_default'        => $umur_def,
		));

		$this->session->set_flashdata('lumina_ok', 'Pengaturan sistem berhasil diperbarui.');
		redirect('Pengaturan');
	}
}
