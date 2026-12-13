<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller modul operasional: Kas & Bank, Piutang & Utang, Perlengkapan,
 * Kategori Aset, Daftar Aset Tetap, dan Jadwal Penyusutan.
 */
class Operasional extends Auth_Controller
{
	/* =========================================================================
	 * 1. KAS & BANK
	 * ========================================================================= */

	/**
	 * Menampilkan daftar rekening kas tunai dan bank operasional beserta aksi pengelolaan.
	 */
	public function kas_bank()
	{
		$this->authorize('kas_bank', 'lihat');

		$rows = $this->db
			->select('r.id, r.akun_id, r.jenis, ka.kode_akun, ka.nama_akun, r.keterangan, r.rekening_default, r.aktif')
			->from('rekening_kas_bank AS r')
			->join('kode_akun AS ka', 'ka.id = r.akun_id', 'left')
			->order_by('r.jenis', 'ASC')
			->order_by('ka.kode_akun', 'ASC')
			->get()
			->result_array();

		$this->_render_view('operasional/kas_bank', array(
			'title'   => 'Kas & Bank',
			'rows'    => $rows,
			'periode' => $this->get_active_periode(),
		));
	}

	/**
	 * Formulir untuk menambah atau mengubah rekening kas/bank operasional.
	 *
	 * @param int $id ID rekening (0 = tambah baru).
	 */
	public function kas_bank_form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('kas_bank', $id > 0 ? 'ubah' : 'tambah');

		$item = NULL;
		if ($id > 0) {
			$item = $this->db->get_where('rekening_kas_bank', array('id' => $id))->row();
			if (! $item) {
				$this->session->set_flashdata('lumina_err', 'Rekening kas/bank tidak ditemukan.');
				redirect('KasBank');
			}
		}

		$akun_list = $this->db
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_laporan', 'NERACA')
			->where('pos_saldo', 'DEBET')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$this->_render_view('operasional/kas_bank_form', array(
			'title'             => $item ? 'Ubah Rekening Kas / Bank' : 'Tambah Rekening Kas / Bank',
			'breadcrumb_parent' => array('label' => 'Kas & Bank', 'url' => 'KasBank'),
			'item'              => $item,
			'akun_list'         => $akun_list,
		));
	}

	/**
	 * Menyimpan rekening kas/bank baru atau memperbarui data yang ada.
	 * Jika ditandai sebagai default, status default pada rekening lain berjenis sama otomatis dilepas.
	 */
	public function simpan_kas_bank()
	{
		$id = (int) $this->input->post('id');
		$this->authorize('kas_bank', $id > 0 ? 'ubah' : 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KasBank');
		}

		$akun_id = (int) $this->input->post('akun_id');
		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$keterangan = trim((string) $this->input->post('keterangan', TRUE));
		$rekening_default = $this->input->post('rekening_default') ? 1 : 0;
		$aktif = $this->input->post('aktif') ? 1 : 0;

		if (! in_array($jenis, array('Kas', 'Bank'), TRUE)) {
			$this->session->set_flashdata('lumina_err', 'Jenis rekening harus Kas atau Bank.');
			redirect('KasBank');
		}

		$akun_ok = $this->db->where('id', $akun_id)->where('aktif', 1)->count_all_results('kode_akun') > 0;
		if (! $akun_ok) {
			$this->session->set_flashdata('lumina_err', 'Akun kas/bank wajib dipilih dari Kode Akun yang aktif.');
			redirect('KasBank');
		}

		$dup_akun = $this->db->where('akun_id', $akun_id)->where('id !=', $id)->count_all_results('rekening_kas_bank');
		if ($dup_akun > 0) {
			$this->session->set_flashdata('lumina_err', 'Akun tersebut sudah terdaftar di daftar Kas & Bank.');
			redirect('KasBank');
		}

		if ($rekening_default === 1 && $aktif === 0) {
			$this->session->set_flashdata('lumina_err', 'Rekening default harus berstatus aktif.');
			redirect('KasBank');
		}

		$data = array(
			'akun_id'          => $akun_id,
			'jenis'            => $jenis,
			'keterangan'       => $keterangan !== '' ? $keterangan : NULL,
			'rekening_default' => $rekening_default,
			'aktif'            => $aktif,
		);

		$this->db->trans_start();
		if ($rekening_default === 1) {
			$this->db->where('jenis', $jenis)->where('id !=', $id)->update('rekening_kas_bank', array('rekening_default' => 0));
		}
		if ($id > 0) {
			$this->db->where('id', $id)->update('rekening_kas_bank', $data);
		} else {
			$this->db->insert('rekening_kas_bank', $data);
		}
		$this->db->trans_complete();

		$this->session->set_flashdata('lumina_ok', $id > 0 ? 'Rekening kas/bank berhasil diperbarui.' : 'Rekening kas/bank baru berhasil ditambahkan.');
		redirect('KasBank');
	}

	/**
	 * Menghapus rekening kas/bank secara permanen bila belum pernah dipakai di transaksi
	 * dan bukan rekening default aktif.
	 *
	 * @param int $id ID rekening kas/bank target.
	 */
	public function hapus_kas_bank($id)
	{
		$this->authorize('kas_bank', 'hapus');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KasBank');
		}

		$rek_id = (int) $id;
		$rek = $rek_id > 0 ? $this->db->get_where('rekening_kas_bank', array('id' => $rek_id))->row() : NULL;
		if (! $rek) {
			$this->session->set_flashdata('lumina_err', 'Rekening kas/bank tidak ditemukan.');
			redirect('KasBank');
		}

		if ($this->db->where('rekening_bank_id', $rek_id)->count_all_results('input_transaksi') > 0) {
			$this->session->set_flashdata('lumina_err', 'Rekening tidak dapat dihapus karena sudah dipakai pada transaksi. Nonaktifkan saja.');
			redirect('KasBank');
		}

		if ((int) $rek->rekening_default === 1) {
			$this->session->set_flashdata('lumina_err', 'Rekening default tidak dapat dihapus. Pindahkan status default ke rekening lain terlebih dahulu.');
			redirect('KasBank');
		}

		$this->db->where('id', $rek_id)->delete('rekening_kas_bank');
		$this->session->set_flashdata('lumina_ok', 'Rekening kas/bank berhasil dihapus.');
		redirect('KasBank');
	}

	/* =========================================================================
	 * 2. PIUTANG & UTANG
	 * ========================================================================= */

	public function piutang_utang()
	{
		$this->authorize('piutang_utang', 'lihat');
		$this->load->model('Lumina_report_model');

		$pengaturan = $this->Lumina_report_model->get_pengaturan();
		$hari_peringatan = ($pengaturan && (int) $pengaturan->hari_peringatan_jatuh_tempo > 0)
			? (int) $pengaturan->hari_peringatan_jatuh_tempo
			: 7;

		$rows = $this->db
			->select('pu.kode_faktur, pu.jenis_faktur, kb.nama AS nama_pihak, pu.tgl_faktur, pu.jatuh_tempo, pu.nilai_faktur, pu.nilai_dibayar, (pu.nilai_faktur - pu.nilai_dibayar) AS sisa, pu.status_faktur')
			->from('piutang_utang AS pu')
			->join('kode_bantu AS kb', 'kb.id = pu.kode_bantu_id', 'left')
			->order_by('pu.tgl_faktur', 'DESC')
			->get()
			->result_array();

		$lewat = 0;
		$mendekati = 0;
		foreach ($rows as &$r) {
			$info = $this->Lumina_report_model->hitung_status_tempo($r, $hari_peringatan);
			$r['peringatan_tempo'] = $info['label'];
			if ($info['level'] === 'overdue') {
				$lewat++;
			} elseif ($info['level'] === 'due_soon') {
				$mendekati++;
			}
		}
		unset($r);

		$columns = array(
			array('key' => 'kode_faktur', 'label' => 'Kode Faktur'),
			array('key' => 'jenis_faktur', 'label' => 'Jenis'),
			array('key' => 'nama_pihak', 'label' => 'Pihak'),
			array('key' => 'tgl_faktur', 'label' => 'Tgl Faktur', 'type' => 'date'),
			array('key' => 'jatuh_tempo', 'label' => 'Jatuh Tempo', 'type' => 'date'),
			array('key' => 'peringatan_tempo', 'label' => 'Peringatan Tempo', 'type' => 'badge'),
			array('key' => 'nilai_faktur', 'label' => 'Nilai Faktur', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'nilai_dibayar', 'label' => 'Dibayar', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'sisa', 'label' => 'Sisa', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'status_faktur', 'label' => 'Status', 'type' => 'badge'),
		);

		$extra = array('periode' => $this->get_active_periode());
		if ($lewat > 0 || $mendekati > 0) {
			$bagian = array();
			if ($lewat > 0) $bagian[] = $lewat . ' faktur lewat jatuh tempo';
			if ($mendekati > 0) $bagian[] = $mendekati . ' faktur mendekati jatuh tempo (<= ' . $hari_peringatan . ' hari)';
			$extra['notice'] = 'Peringatan Tempo: ' . implode(', ', $bagian) . '. Segera tindak lanjuti pembayaran melalui Input Transaksi.';
			$extra['notice_variant'] = ($lewat > 0) ? 'danger' : 'warning';
		}

		$this->render_module(
			'Piutang & Utang',
			'Daftar tagihan piutang pelanggan dan utang ke pemasok. Pelunasan dicatat melalui menu Input Transaksi.',
			$columns,
			$rows,
			$extra
		);
	}

	/* =========================================================================
	 * 3. PERLENGKAPAN
	 * ========================================================================= */

	public function perlengkapan()
	{
		$this->authorize('perlengkapan', 'lihat');
		$this->load->model('Lumina_transaksi_model');

		$periode = $this->get_active_periode();
		$rows = array_values($this->Lumina_transaksi_model->get_perlengkapan_stats($periode['tgl_lap'], FALSE));

		$this->_render_view('operasional/perlengkapan', array(
			'title'   => 'Perlengkapan',
			'periode' => $periode,
			'rows'    => $rows,
		));
	}

	/**
	 * Halaman formulir khusus untuk menambah atau mengubah item perlengkapan.
	 *
	 * @param int $id ID item perlengkapan (0 = tambah baru)
	 */
	public function perlengkapan_form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('perlengkapan', $id > 0 ? 'ubah' : 'tambah');

		$item = NULL;
		if ($id > 0) {
			$item = $this->db->get_where('perlengkapan', array('id' => $id))->row();
			if (! $item) {
				$this->session->set_flashdata('lumina_err', 'Item perlengkapan tidak ditemukan.');
				redirect('Perlengkapan');
			}
		}

		$akun_stok = $this->db
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_laporan', 'NERACA')
			->where('pos_saldo', 'DEBET')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$akun_beban = $this->db
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_laporan', 'LABA RUGI')
			->where('pos_saldo', 'DEBET')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$this->_render_view('operasional/perlengkapan_form', array(
			'title'             => $item ? 'Ubah Perlengkapan: ' . $item->kode : 'Tambah Item Perlengkapan',
			'breadcrumb_parent' => array('label' => 'Perlengkapan', 'url' => 'Perlengkapan'),
			'item'              => $item,
			'akun_stok'         => $akun_stok,
			'akun_beban'        => $akun_beban,
		));
	}

	/**
	 * Simpan item perlengkapan baru atau perbarui data perlengkapan yang ada.
	 */
	public function simpan_perlengkapan()
	{
		$id = (int) $this->input->post('id');
		$this->authorize('perlengkapan', $id > 0 ? 'ubah' : 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Perlengkapan');
		}

		$kode = strtoupper(trim((string) $this->input->post('kode', TRUE)));
		$nama = trim((string) $this->input->post('nama_perlengkapan', TRUE));
		$akun_stok_id = (int) $this->input->post('akun_stok_id');
		$akun_beban_id = (int) $this->input->post('akun_beban_id');
		$qty_awal = (float) $this->input->post('qty_awal');
		$nilai_awal = (float) $this->input->post('nilai_awal');
		$stok_min_raw = trim((string) $this->input->post('stok_minimum', TRUE));
		$stok_minimum = ($stok_min_raw === '') ? NULL : max(0.0, (float) $stok_min_raw);
		$satuan = trim((string) $this->input->post('satuan', TRUE));
		$keterangan = trim((string) $this->input->post('keterangan', TRUE));
		$aktif = $this->input->post('aktif') ? 1 : 0;

		if ($kode === '' || $nama === '') {
			$this->session->set_flashdata('lumina_err', 'Kode dan nama perlengkapan wajib diisi.');
			redirect('Perlengkapan');
		}
		if ($qty_awal < 0 || $nilai_awal < 0) {
			$this->session->set_flashdata('lumina_err', 'Qty awal dan nilai awal tidak boleh bernilai negatif.');
			redirect('Perlengkapan');
		}
		if ($qty_awal > 0 && $nilai_awal <= 0) {
			$this->session->set_flashdata('lumina_err', 'Jika Qty awal lebih dari 0, Nilai awal wajib diisi.');
			redirect('Perlengkapan');
		}

		$akun_stok_ok = $this->db->where('id', $akun_stok_id)->where('aktif', 1)->count_all_results('kode_akun') > 0;
		$akun_beban_ok = $this->db->where('id', $akun_beban_id)->where('aktif', 1)->count_all_results('kode_akun') > 0;
		if (! $akun_stok_ok || ! $akun_beban_ok) {
			$this->session->set_flashdata('lumina_err', 'Akun stok dan akun beban wajib dipilih dari daftar akun aktif.');
			redirect('Perlengkapan');
		}

		$dup_kode = $this->db->where('kode', $kode)->where('id !=', $id)->count_all_results('perlengkapan');
		if ($dup_kode > 0) {
			$this->session->set_flashdata('lumina_err', 'Kode perlengkapan ' . $kode . ' sudah digunakan.');
			redirect('Perlengkapan');
		}

		$dup_nama = $this->db->where('nama_perlengkapan', $nama)->where('id !=', $id)->count_all_results('perlengkapan');
		if ($dup_nama > 0) {
			$this->session->set_flashdata('lumina_err', 'Nama perlengkapan "' . $nama . '" sudah terdaftar.');
			redirect('Perlengkapan');
		}

		$data = array(
			'kode'              => $kode,
			'nama_perlengkapan' => $nama,
			'akun_stok_id'      => $akun_stok_id,
			'akun_beban_id'     => $akun_beban_id,
			'qty_awal'          => $qty_awal,
			'nilai_awal'        => $nilai_awal,
			'stok_minimum'      => $stok_minimum,
			'satuan'            => $satuan !== '' ? $satuan : 'unit',
			'keterangan'        => $keterangan !== '' ? $keterangan : NULL,
			'aktif'             => $aktif,
		);

		if ($id > 0) {
			$this->db->where('id', $id)->update('perlengkapan', $data);
			$this->session->set_flashdata('lumina_ok', 'Data perlengkapan ' . $kode . ' berhasil diperbarui.');
		} else {
			$this->db->insert('perlengkapan', $data);
			$this->session->set_flashdata('lumina_ok', 'Perlengkapan baru ' . $kode . ' berhasil ditambahkan.');
		}

		redirect('Perlengkapan');
	}

	/**
	 * Hapus item perlengkapan secara permanen hanya jika belum pernah dipakai pada transaksi
	 * dan tidak memiliki qty/nilai stok awal.
	 *
	 * @param int $id ID item perlengkapan target.
	 */
	public function hapus_perlengkapan($id)
	{
		$this->authorize('perlengkapan', 'hapus');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Perlengkapan');
		}

		$item_id = (int) $id;
		$item = $item_id > 0 ? $this->db->get_where('perlengkapan', array('id' => $item_id))->row() : NULL;
		if (! $item) {
			$this->session->set_flashdata('lumina_err', 'Item perlengkapan tidak ditemukan.');
			redirect('Perlengkapan');
		}

		if ($this->db->where('perlengkapan_id', $item_id)->count_all_results('input_transaksi') > 0) {
			$this->session->set_flashdata('lumina_err', 'Item "' . $item->nama_perlengkapan . '" tidak dapat dihapus karena sudah dipakai pada transaksi. Nonaktifkan saja.');
			redirect('Perlengkapan');
		}

		if ((float) $item->qty_awal > 0 || (float) $item->nilai_awal > 0) {
			$this->session->set_flashdata('lumina_err', 'Item "' . $item->nama_perlengkapan . '" masih memiliki stok awal. Nolkan qty dan nilai awal terlebih dahulu atau nonaktifkan item.');
			redirect('Perlengkapan');
		}

		$this->db->where('id', $item_id)->delete('perlengkapan');
		$this->session->set_flashdata('lumina_ok', 'Item perlengkapan "' . $item->nama_perlengkapan . '" berhasil dihapus.');
		redirect('Perlengkapan');
	}

	/* =========================================================================
	 * 4. KATEGORI ASET TETAP
	 * ========================================================================= */

	/**
	 * Menampilkan daftar master kategori aset tetap beserta pemetaan akun default-nya.
	 */
	public function kategori_aset()
	{
		$this->authorize('kategori_aset', 'lihat');

		$rows = $this->db
			->select('
				k.*,
				CONCAT(ka.kode_akun, " - ", ka.nama_akun) AS akun_aset,
				CONCAT(kak.kode_akun, " - ", kak.nama_akun) AS akun_akumulasi,
				CONCAT(kb.kode_akun, " - ", kb.nama_akun) AS akun_beban
			')
			->from('kategori_aset AS k')
			->join('kode_akun AS ka', 'ka.id = k.akun_aset_id', 'left')
			->join('kode_akun AS kak', 'kak.id = k.akun_akumulasi_id', 'left')
			->join('kode_akun AS kb', 'kb.id = k.akun_beban_susut_id', 'left')
			->order_by('k.nama_kategori', 'ASC')
			->get()
			->result_array();

		$this->_render_view('operasional/kategori_aset', array(
			'title' => 'Kategori Aset Tetap',
			'rows'  => $rows,
		));
	}

	/**
	 * Formulir untuk menambah atau mengubah Kategori Aset Tetap.
	 *
	 * @param int $id ID kategori aset (0 = tambah baru)
	 */
	public function kategori_aset_form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('kategori_aset', $id > 0 ? 'ubah' : 'tambah');

		$item = NULL;
		if ($id > 0) {
			$item = $this->db->get_where('kategori_aset', array('id' => $id))->row();
			if (! $item) {
				$this->session->set_flashdata('lumina_err', 'Kategori aset tidak ditemukan.');
				redirect('KategoriAset');
			}
		}

		$akun_aset = $this->db
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_laporan', 'NERACA')
			->where('pos_saldo', 'DEBET')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$akun_akumulasi = $this->db
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_laporan', 'NERACA')
			->where('pos_saldo', 'KREDIT')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$akun_beban = $this->db
			->from('kode_akun')
			->where('aktif', 1)
			->where('pos_laporan', 'LABA RUGI')
			->where('pos_saldo', 'DEBET')
			->order_by('kode_akun', 'ASC')
			->get()
			->result_array();

		$this->_render_view('operasional/kategori_aset_form', array(
			'title'             => $item ? 'Ubah Kategori Aset: ' . $item->nama_kategori : 'Tambah Kategori Aset',
			'breadcrumb_parent' => array('label' => 'Kategori Aset', 'url' => 'KategoriAset'),
			'item'              => $item,
			'akun_aset'         => $akun_aset,
			'akun_akumulasi'    => $akun_akumulasi,
			'akun_beban'        => $akun_beban,
		));
	}

	/**
	 * Menyimpan kategori aset baru atau memperbarui data kategori aset yang ada.
	 */
	public function simpan_kategori_aset()
	{
		$id = (int) $this->input->post('id');
		$this->authorize('kategori_aset', $id > 0 ? 'ubah' : 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KategoriAset');
		}

		$form_url            = $id > 0 ? 'Operasional/kategori_aset_form/' . $id : 'Operasional/kategori_aset_form';
		$nama_kategori       = trim((string) $this->input->post('nama_kategori', TRUE));
		$akun_aset_id        = (int) $this->input->post('akun_aset_id');
		$akun_akumulasi_id   = (int) $this->input->post('akun_akumulasi_id');
		$akun_beban_susut_id = (int) $this->input->post('akun_beban_susut_id');
		$aktif               = $this->input->post('aktif') ? 1 : 0;

		if ($nama_kategori === '') {
			$this->session->set_flashdata('lumina_err', 'Nama kategori aset wajib diisi.');
			redirect($form_url);
		}

		$valid_aset  = $this->db->where('id', $akun_aset_id)->where('aktif', 1)->count_all_results('kode_akun') > 0;
		$valid_akum  = $this->db->where('id', $akun_akumulasi_id)->where('aktif', 1)->count_all_results('kode_akun') > 0;
		$valid_beban = $this->db->where('id', $akun_beban_susut_id)->where('aktif', 1)->count_all_results('kode_akun') > 0;

		if (! $valid_aset || ! $valid_akum || ! $valid_beban) {
			$this->session->set_flashdata('lumina_err', 'Akun Aset, Akun Akumulasi, dan Akun Beban Penyusutan wajib dipilih dari akun aktif.');
			redirect($form_url);
		}

		$dup = $this->db
			->where('nama_kategori', $nama_kategori)
			->where('id !=', $id)
			->count_all_results('kategori_aset');

		if ($dup > 0) {
			$this->session->set_flashdata('lumina_err', 'Nama kategori "' . $nama_kategori . '" sudah terdaftar.');
			redirect($form_url);
		}

		// Default 0 agar pembelian aset mengikuti input transaksi / pengaturan.umur_manfaat_default
		$data = array(
			'nama_kategori'       => $nama_kategori,
			'akun_aset_id'        => $akun_aset_id,
			'akun_akumulasi_id'   => $akun_akumulasi_id,
			'akun_beban_susut_id' => $akun_beban_susut_id,
			'umur_tahun'          => 0,
			'residu_persen'       => 0.00,
			'aktif'               => $aktif,
		);

		if ($id > 0) {
			$this->db->where('id', $id)->update('kategori_aset', $data);
			$this->session->set_flashdata('lumina_ok', 'Kategori aset "' . $nama_kategori . '" berhasil diperbarui.');
		} else {
			$this->db->insert('kategori_aset', $data);
			$this->session->set_flashdata('lumina_ok', 'Kategori aset baru "' . $nama_kategori . '" berhasil ditambahkan.');
		}

		redirect('KategoriAset');
	}

	/**
	 * Menghapus kategori aset secara permanen hanya jika belum dipakai pada
	 * Daftar Aset Tetap maupun Input Transaksi.
	 *
	 * @param int $id ID kategori aset target.
	 */
	public function hapus_kategori_aset($id)
	{
		$this->authorize('kategori_aset', 'hapus');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KategoriAset');
		}

		$kat_id = (int) $id;
		$kat = $kat_id > 0 ? $this->db->get_where('kategori_aset', array('id' => $kat_id))->row() : NULL;
		if (! $kat) {
			$this->session->set_flashdata('lumina_err', 'Kategori aset tidak ditemukan.');
			redirect('KategoriAset');
		}

		if ($this->db->where('kategori_aset_id', $kat_id)->count_all_results('daftar_aset_tetap') > 0) {
			$this->session->set_flashdata('lumina_err', 'Kategori "' . $kat->nama_kategori . '" tidak dapat dihapus karena sudah digunakan pada Daftar Aset Tetap. Nonaktifkan saja.');
			redirect('KategoriAset');
		}

		if ($this->db->where('kategori_aset_id', $kat_id)->count_all_results('input_transaksi') > 0) {
			$this->session->set_flashdata('lumina_err', 'Kategori "' . $kat->nama_kategori . '" tidak dapat dihapus karena sudah tercatat pada Input Transaksi. Nonaktifkan saja.');
			redirect('KategoriAset');
		}

		$this->db->where('id', $kat_id)->delete('kategori_aset');
		$this->session->set_flashdata('lumina_ok', 'Kategori aset "' . $kat->nama_kategori . '" berhasil dihapus.');
		redirect('KategoriAset');
	}

	/* =========================================================================
	 * 5. DAFTAR ASET TETAP & PENYUSUTAN
	 * ========================================================================= */

	/**
	 * Menampilkan daftar inventaris aset tetap beserta kode akun aset terkait,
	 * nilai residu, penyusutan per bulan, dan tombol aksi edit.
	 */
	public function aset_tetap()
	{
		$this->authorize('daftar_aset_tetap', 'lihat');

		$rows = $this->db
			->select('a.id, a.kode_aset, a.nama_aset, a.sumber, k.nama_kategori, CONCAT(ka.kode_akun, " - ", ka.nama_akun) AS akun_aset, a.tgl_perolehan, a.harga_perolehan, a.nilai_residu, a.umur_tahun, a.susut_per_bulan, a.status_aset')
			->from('daftar_aset_tetap AS a')
			->join('kategori_aset AS k', 'k.id = a.kategori_aset_id', 'left')
			->join('kode_akun AS ka', 'ka.id = a.akun_aset_id', 'left')
			->where_in('a.status_aset', array('Aktif', 'Tidak Digunakan'))
			->order_by('a.kode_aset', 'ASC')
			->get()
			->result_array();

		$this->_render_view('operasional/aset_tetap', array(
			'title'   => 'Daftar Aset Tetap',
			'rows'    => $rows,
			'periode' => $this->get_active_periode(),
		));
	}

	/**
	 * Formulir untuk mengubah nama aset, kategori aset, tanggal perolehan, dan harga perolehan.
	 *
	 * @param int $id ID aset tetap target.
	 */
	public function aset_tetap_form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('daftar_aset_tetap', 'ubah');

		$item = $id > 0 ? $this->db->get_where('daftar_aset_tetap', array('id' => $id))->row() : NULL;
		if (! $item) {
			$this->session->set_flashdata('lumina_err', 'Data aset tetap tidak ditemukan.');
			redirect('AsetTetap');
		}

		if ($item->status_aset === 'Dilepas') {
			$this->session->set_flashdata('lumina_err', 'Aset yang sudah dilepas tidak dapat diubah.');
			redirect('AsetTetap');
		}

		$kategori_list = $this->db
			->from('kategori_aset')
			->group_start()
			->where('aktif', 1)
			->or_where('id', (int) $item->kategori_aset_id)
			->group_end()
			->order_by('nama_kategori', 'ASC')
			->get()
			->result_array();

		$this->_render_view('operasional/aset_tetap_form', array(
			'title'             => 'Ubah Aset Tetap: ' . $item->kode_aset,
			'breadcrumb_parent' => array('label' => 'Daftar Aset Tetap', 'url' => 'AsetTetap'),
			'item'              => $item,
			'kategori_list'     => $kategori_list,
		));
	}

	/**
	 * Menyimpan perubahan data aset tetap.
	 */
	public function simpan_aset_tetap()
	{
		$id = (int) $this->input->post('id');
		$this->authorize('daftar_aset_tetap', 'ubah');

		if (strtoupper($this->input->method()) !== 'POST' || $id <= 0) {
			redirect('AsetTetap');
		}

		$this->load->model('Lumina_aset_model');
		$periode = $this->get_active_periode();

		$res = $this->Lumina_aset_model->update_aset(
			$id,
			$this->input->post(NULL, TRUE),
			$periode['tgl_lap'],
			$this->session->userdata('user_id')
		);

		if ($res['ok']) {
			$this->session->set_flashdata('lumina_ok', $res['message']);
			redirect('AsetTetap');
		} else {
			$this->session->set_flashdata('lumina_err', $res['message']);
			redirect('Operasional/aset_tetap_form/' . $id);
		}
	}

	/**
	 * Menyelaraskan dan menampilkan jadwal penyusutan bulanan aset tetap
	 * beserta informasi umur manfaat, progres bulan penyusutan, dan kode akun terkait.
	 */
	public function penyusutan()
	{
		$this->authorize('penyusutan', 'lihat');
		$this->load->model('Lumina_aset_model');

		$periode = $this->get_active_periode();
		$newly_posted = $this->Lumina_aset_model->sync_penyusutan($periode['tgl_lap'], $this->session->userdata('user_id'));

		$rows = $this->db
			->select('p.aset_tetap_id, p.tgl_akhir_bulan, a.kode_aset, a.nama_aset, a.umur_tahun, CONCAT(kb.kode_akun, " / ", kak.kode_akun) AS akun_terkait, p.nilai_penyusutan, p.akumulasi_total, p.nilai_buku, p.status_posting')
			->from('penyusutan AS p')
			->join('daftar_aset_tetap AS a', 'a.id = p.aset_tetap_id', 'left')
			->join('kode_akun AS kb', 'kb.id = a.akun_beban_id', 'left')
			->join('kode_akun AS kak', 'kak.id = a.akun_akumulasi_id', 'left')
			->order_by('p.tgl_akhir_bulan', 'ASC')
			->order_by('a.kode_aset', 'ASC')
			->get()
			->result_array();

		$bulan_ke = array();
		foreach ($rows as &$r) {
			$aid = (int) $r['aset_tetap_id'];
			if (! isset($bulan_ke[$aid])) {
				$bulan_ke[$aid] = 0;
			}
			$bulan_ke[$aid]++;
			$total_bln = max(1, (int) $r['umur_tahun'] * 12);
			$r['umur_info'] = (int) $r['umur_tahun'] . ' thn';
			$r['progres_susut'] = $bulan_ke[$aid] . ' / ' . $total_bln . ' bln';
		}
		unset($r);

		usort($rows, function ($a, $b) {
			if ($a['tgl_akhir_bulan'] !== $b['tgl_akhir_bulan']) {
				return strcmp($b['tgl_akhir_bulan'], $a['tgl_akhir_bulan']);
			}
			return strcmp($a['kode_aset'], $b['kode_aset']);
		});

		$columns = array(
			array('key' => 'tgl_akhir_bulan', 'label' => 'Akhir Bulan', 'type' => 'date'),
			array('key' => 'kode_aset', 'label' => 'Kode Aset'),
			array('key' => 'nama_aset', 'label' => 'Nama Aset'),
			array('key' => 'umur_info', 'label' => 'Umur'),
			array('key' => 'progres_susut', 'label' => 'Bulan Ke-'),
			array('key' => 'akun_terkait', 'label' => 'Akun (Beban / Akum.)'),
			array('key' => 'nilai_penyusutan', 'label' => 'Penyusutan', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'akumulasi_total', 'label' => 'Akumulasi', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'nilai_buku', 'label' => 'Nilai Buku', 'type' => 'currency', 'align' => 'right'),
			array('key' => 'status_posting', 'label' => 'Posting', 'type' => 'badge'),
		);

		$notice = 'Penyusutan digenerate otomatis per akhir bulan sampai batas periode aktif (' . date('d/m/Y', strtotime($periode['tgl_lap'])) . ') atau tanggal transaksi terakhir. Sisa bulan sesuai umur manfaat akan muncul otomatis saat periode berikutnya aktif.';
		if ($newly_posted > 0) {
			$notice .= ' Baru saja memposting ' . $newly_posted . ' baris penyusutan baru ke Jurnal Umum.';
		}

		$this->render_module(
			'Penyusutan Aset Tetap',
			'Jadwal & Status Posting Penyusutan Bulanan Aset Tetap (Metode Garis Lurus)',
			$columns,
			$rows,
			array(
				'periode'    => $periode,
				'notice'     => $notice,
				'modul_kode' => 'penyusutan',
			)
		);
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
