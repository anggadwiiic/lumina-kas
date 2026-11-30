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
		$rows = $this->db
			->select('no_jurnal, tanggal, jenis_jurnal, sumber, kode_akun, nama_akun, nama_pihak, debet, kredit, keterangan')
			->from('v_jurnal_umum')
			->order_by('tanggal', 'DESC')
			->order_by('jurnal_umum_id', 'DESC')
			->order_by('baris_ke', 'ASC')
			->get()
			->result_array();

		$columns = array(
			array('key' => 'no_jurnal', 'label' => 'No. Jurnal'),
			array('key' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date'),
			array('key' => 'jenis_jurnal', 'label' => 'Tipe', 'type' => 'badge'),
			array('key' => 'kode_akun', 'label' => 'Kode Akun'),
			array('key' => 'nama_akun', 'label' => 'Nama Akun'),
			array('key' => 'nama_pihak', 'label' => 'Pihak'),
			array('key' => 'debet', 'label' => 'Debet', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'kredit', 'label' => 'Kredit', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'keterangan', 'label' => 'Keterangan'),
		);

		$this->render_module(
			'Jurnal Umum',
			'Catatan seluruh baris jurnal debet dan kredit dari transaksi maupun penyusutan.',
			$columns,
			$rows,
			array(
				'periode'    => $this->get_active_periode(),
				'modul_kode' => 'jurnal_umum',
			)
		);
	}
}
