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
		$rows = $this->db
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
				COALESCE(NULLIF(it.keterangan, ''), a.nama_aset) AS nama_aset_trx
			", FALSE)
			->from('v_jurnal_umum AS v')
			->join('penyusutan AS p', "p.jurnal_umum_id = v.jurnal_umum_id AND v.sumber = 'DEP'", 'left')
			->join('daftar_aset_tetap AS a', 'a.id = p.aset_tetap_id', 'left')
			->join('input_transaksi AS it', 'it.id = a.transaksi_beli_id', 'left')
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
