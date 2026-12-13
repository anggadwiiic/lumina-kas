<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Master Data LUMINA: Kode Akun, Kode Bantu (Pihak), dan Saldo Awal.
 */
class Master extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Lumina_report_model');
		$this->load->model('Lumina_aset_model');
	}

	public function kode_akun()
	{
		$this->authorize('kode_akun', 'lihat');

		$pengaturan = $this->Lumina_report_model->get_pengaturan();
		$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
			? $pengaturan->tgl_awal_pembukuan
			: date('Y-m-01');

		$rows = $this->db
			->select('ka.*, COALESCE(SUM(sa.debet), 0) AS saldo_debet, COALESCE(SUM(sa.kredit), 0) AS saldo_kredit')
			->from('kode_akun AS ka')
			->join('saldo_awal_akun AS sa', 'sa.akun_id = ka.id', 'left')
			->group_by('ka.id')
			->order_by('ka.kode_akun', 'ASC')
			->get()
			->result_array();

		$this->_render('master/kode_akun', array(
			'title'    => 'Kode Akun',
			'tgl_awal' => $tgl_awal,
			'rows'     => $rows,
		));
	}

	/**
	 * Halaman formulir khusus untuk menambah atau mengubah Kode Akun beserta Saldo Awalnya.
	 *
	 * @param int $id ID kode akun (0 = tambah baru)
	 */
	public function kode_akun_form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('kode_akun', $id > 0 ? 'ubah' : 'tambah');

		$pengaturan = $this->Lumina_report_model->get_pengaturan();
		$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
			? $pengaturan->tgl_awal_pembukuan
			: date('Y-m-01');

		$item = NULL;
		$saldo_awal = array('debet' => 0.0, 'kredit' => 0.0);
		if ($id > 0) {
			$item = $this->db->get_where('kode_akun', array('id' => $id))->row();
			if (! $item) {
				$this->session->set_flashdata('lumina_err', 'Kode akun tidak ditemukan.');
				redirect('KodeAkun');
			}
			$sa = $this->db
				->select('COALESCE(SUM(debet), 0) AS debet, COALESCE(SUM(kredit), 0) AS kredit')
				->get_where('saldo_awal_akun', array('akun_id' => $id))
				->row();
			if ($sa) {
				$saldo_awal['debet'] = (float) $sa->debet;
				$saldo_awal['kredit'] = (float) $sa->kredit;
			}
		}

		$this->_render('master/kode_akun_form', array(
			'title'             => $item ? 'Ubah Kode Akun: ' . $item->kode_akun : 'Tambah Kode Akun',
			'breadcrumb_parent' => array('label' => 'Kode Akun', 'url' => 'KodeAkun'),
			'item'              => $item,
			'saldo_awal'        => $saldo_awal,
			'tgl_awal'          => $tgl_awal,
		));
	}

	public function simpan_akun()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KodeAkun');
		}

		$id = (int) $this->input->post('id');
		$this->authorize('kode_akun', $id > 0 ? 'ubah' : 'tambah');
		$form_url = $id > 0 ? 'Master/kode_akun_form/' . $id : 'Master/kode_akun_form';

		$kode_akun      = trim((string) $this->input->post('kode_akun', TRUE));
		$nama_akun      = trim((string) $this->input->post('nama_akun', TRUE));
		$pos_saldo_in   = trim((string) $this->input->post('pos_saldo', TRUE));
		$pos_laporan_in = trim((string) $this->input->post('pos_laporan', TRUE));
		$kelas_in       = trim((string) $this->input->post('kelas', TRUE));
		$aktif          = $this->input->post('aktif') ? 1 : 0;

		if ($kode_akun === '' || $nama_akun === '') {
			$this->session->set_flashdata('lumina_err', 'Kode akun dan nama akun wajib diisi.');
			redirect($form_url);
		}

		// Pastikan data target benar-benar ada saat mode edit
		$existing = NULL;
		if ($id > 0) {
			$existing = $this->db->get_where('kode_akun', array('id' => $id))->row();
			if (! $existing) {
				$this->session->set_flashdata('lumina_err', 'Kode akun tidak ditemukan.');
				redirect('KodeAkun');
			}
		}

		// Cek duplikasi kode_akun untuk insert maupun update
		$this->db->where('kode_akun', $kode_akun);
		if ($id > 0) {
			$this->db->where('id !=', $id);
		}
		if ($this->db->count_all_results('kode_akun') > 0) {
			$this->session->set_flashdata('lumina_err', 'Kode akun ' . $kode_akun . ' sudah terdaftar.');
			redirect($form_url);
		}

		$allowed_kelas = array('LAIN', 'PEND', 'BEBAN', 'KAS', 'BANK', 'PIUTANG', 'UTANG', 'PERLENGKAPAN', 'ASET', 'AKUM');
		$pos_saldo     = in_array($pos_saldo_in, array('DEBET', 'KREDIT', '-'), TRUE) ? $pos_saldo_in : 'DEBET';
		$pos_laporan   = in_array($pos_laporan_in, array('NERACA', 'LABA RUGI', 'LAPORAN PERUBAHAN EKUITAS', '-'), TRUE) ? $pos_laporan_in : 'NERACA';
		$kelas         = in_array($kelas_in, $allowed_kelas, TRUE) ? $kelas_in : 'LAIN';
		$grup          = $this->Lumina_report_model->classify_grup($kode_akun, $pos_saldo);

		if ($existing && $existing->pos_laporan === $pos_laporan && $existing->pos_saldo === $pos_saldo) {
			$pilihan_pendapatan = (int) $existing->pilihan_pendapatan;
			$pilihan_beban      = (int) $existing->pilihan_beban;
		} else {
			$nama_lower   = strtolower($nama_akun);
			$is_auto_akun = (strpos($nama_lower, 'penyusutan') !== FALSE)
				|| (strpos($nama_lower, 'perlengkapan') !== FALSE)
				|| (strpos($nama_lower, 'penjualan aset') !== FALSE);

			$pilihan_pendapatan = ($pos_laporan === 'LABA RUGI' && $pos_saldo === 'KREDIT' && ! $is_auto_akun) ? 1 : 0;
			$pilihan_beban      = ($pos_laporan === 'LABA RUGI' && $pos_saldo === 'DEBET' && ! $is_auto_akun) ? 1 : 0;
		}

		$data = array(
			'kode_akun'          => $kode_akun,
			'nama_akun'          => $nama_akun,
			'pos_saldo'          => $pos_saldo,
			'pos_laporan'        => $pos_laporan,
			'grup'               => $grup,
			'kelas'              => $kelas,
			'pilihan_pendapatan' => $pilihan_pendapatan,
			'pilihan_beban'      => $pilihan_beban,
			'aktif'              => $aktif,
		);

		$this->db->trans_start();

		if ($id > 0) {
			$this->db->where('id', $id)->update('kode_akun', $data);
			$target_akun_id = $id;
			$msg_ok         = 'Kode akun berhasil diperbarui.';
		} else {
			$this->db->insert('kode_akun', $data);
			$target_akun_id = (int) $this->db->insert_id();
			$msg_ok         = 'Kode akun baru berhasil ditambahkan.';
		}

		// Pastikan user yang berhak mengubah kode_akun maupun saldo_awal dapat menyinkronkan saldo awal
		if ($target_akun_id > 0 && (rbac_can('saldo_awal', 'ubah') || rbac_can('kode_akun', 'ubah'))) {
			$saldo_debet  = round(max(0.0, $this->_parse_nominal($this->input->post('saldo_debet'))), 2);
			$saldo_kredit = round(max(0.0, $this->_parse_nominal($this->input->post('saldo_kredit'))), 2);

			$pengaturan = $this->Lumina_report_model->get_pengaturan();
			$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
				? $pengaturan->tgl_awal_pembukuan
				: date('Y-m-01');

			$rows_sa = $this->db
				->order_by('id', 'ASC')
				->get_where('saldo_awal_akun', array('akun_id' => $target_akun_id))
				->result();

			if (! empty($rows_sa)) {
				if ($saldo_debet > 0 || $saldo_kredit > 0) {
					$primary_id = (int) $rows_sa[0]->id;
					foreach ($rows_sa as $row_sa) {
						if ($row_sa->tgl_saldo_awal === $tgl_awal) {
							$primary_id = (int) $row_sa->id;
							break;
						}
					}

					if (count($rows_sa) > 1) {
						$this->db->where('akun_id', $target_akun_id)
							->where('id !=', $primary_id)
							->delete('saldo_awal_akun');
					}

					$this->db->where('id', $primary_id)->update('saldo_awal_akun', array(
						'tgl_saldo_awal' => $tgl_awal,
						'debet'          => $saldo_debet,
						'kredit'         => $saldo_kredit,
					));
				} else {
					$this->db->where('akun_id', $target_akun_id)->delete('saldo_awal_akun');
				}
			} elseif ($saldo_debet > 0 || $saldo_kredit > 0) {
				$this->db->insert('saldo_awal_akun', array(
					'akun_id'        => $target_akun_id,
					'tgl_saldo_awal' => $tgl_awal,
					'debet'          => $saldo_debet,
					'kredit'         => $saldo_kredit,
				));
			}

			// Sinkronkan saldo awal akun ASET / AKUM ke daftar_aset_tetap
			$this->Lumina_aset_model->sync_aset_from_saldo_awal($target_akun_id, $tgl_awal);
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->session->set_flashdata('lumina_err', 'Gagal menyimpan data kode akun.');
			redirect($form_url);
		}
		
		$this->session->set_flashdata('lumina_ok', $msg_ok);
		redirect('KodeAkun');
	}

	private function _parse_nominal($raw)
	{
		$str = trim((string) $raw);
		if ($str === '') {
			return 0.0;
		}
		$str = preg_replace('/[^0-9.,-]/', '', $str);

		if (strpos($str, ',') !== FALSE) {
			$str = str_replace('.', '', $str);
			$str = str_replace(',', '.', $str);
		} elseif (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $str)) {
			$str = str_replace('.', '', $str);
		}

		return (float) $str;
	}

	public function kode_bantu()
	{
		$this->authorize('kode_bantu', 'lihat');

		$rows = $this->db
			->from('kode_bantu')
			->order_by('kode_bantu', 'ASC')
			->get()
			->result_array();

		$this->_render('master/kode_bantu', array(
			'title' => 'Kode Bantu (Pihak)',
			'rows'  => $rows,
		));
	}

	/**
	 * Halaman formulir khusus untuk menambah atau mengubah Kode Bantu (Pihak).
	 *
	 * @param int $id ID pihak (0 = tambah baru)
	 */
	public function kode_bantu_form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('kode_bantu', $id > 0 ? 'ubah' : 'tambah');

		$item = NULL;
		if ($id > 0) {
			$item = $this->db->get_where('kode_bantu', array('id' => $id))->row();
			if (! $item) {
				$this->session->set_flashdata('lumina_err', 'Data pihak tidak ditemukan.');
				redirect('KodeBantu');
			}
		}

		$this->_render('master/kode_bantu_form', array(
			'title'             => $item ? 'Ubah Pihak: ' . $item->kode_bantu : 'Tambah Pihak (Pelanggan / Pemasok)',
			'breadcrumb_parent' => array('label' => 'Kode Bantu', 'url' => 'KodeBantu'),
			'item'              => $item,
		));
	}

	/**
	 * Simpan atau perbarui data Pihak (Pelanggan / Pemasok).
	 */
	public function simpan_bantu()
	{
		$id = (int) $this->input->post('id');
		$this->authorize('kode_bantu', $id > 0 ? 'ubah' : 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KodeBantu');
		}

		$kode_bantu = trim((string) $this->input->post('kode_bantu', TRUE));
		$nama = trim((string) $this->input->post('nama', TRUE));
		$status = trim((string) $this->input->post('status', TRUE));
		$telepon = trim((string) $this->input->post('telepon', TRUE));
		$email = trim((string) $this->input->post('email', TRUE));
		$alamat = trim((string) $this->input->post('alamat', TRUE));
		$aktif = $this->input->post('aktif') ? 1 : 0;

		if ($kode_bantu === '' || $nama === '' || ! in_array($status, array('PIUTANG', 'UTANG', '-'), TRUE)) {
			$this->session->set_flashdata('lumina_err', 'Kode bantu, nama pihak, dan jenis (PIUTANG/UTANG) wajib diisi.');
			redirect('KodeBantu');
		}

		$data = array(
			'kode_bantu' => $kode_bantu,
			'nama'       => $nama,
			'status'     => $status,
			'telepon'    => $telepon !== '' ? $telepon : NULL,
			'email'      => $email !== '' ? $email : NULL,
			'alamat'     => $alamat !== '' ? $alamat : NULL,
			'aktif'      => $aktif,
		);

		if ($id > 0) {
			$this->db->where('id', $id)->update('kode_bantu', $data);
			$this->session->set_flashdata('lumina_ok', 'Data pihak berhasil diperbarui.');
		} else {
			$dup = $this->db->where('kode_bantu', $kode_bantu)->count_all_results('kode_bantu');
			if ($dup > 0) {
				$this->session->set_flashdata('lumina_err', 'Kode bantu ' . $kode_bantu . ' sudah terdaftar.');
				redirect('KodeBantu');
			}
			$this->db->insert('kode_bantu', $data);
			$this->session->set_flashdata('lumina_ok', 'Pihak baru berhasil ditambahkan.');
		}

		redirect('KodeBantu');
	}

	/**
	 * Arahkan rute lama SaldoAwal ke menu gabungan Kode Akun & Saldo Awal.
	 */
	public function saldo_awal()
	{
		redirect('KodeAkun');
	}

	/**
	 * Simpan atau perbarui saldo awal satu akun pada tanggal awal pembukuan.
	 */
	public function simpan_saldo_awal_akun()
	{
		$this->authorize('saldo_awal', 'ubah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('SaldoAwal');
		}

		$akun_id = (int) $this->input->post('akun_id');
		$debet = max(0.0, (float) $this->input->post('debet'));
		$kredit = max(0.0, (float) $this->input->post('kredit'));
		$pengaturan = $this->Lumina_report_model->get_pengaturan();
		$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
			? $pengaturan->tgl_awal_pembukuan
			: date('Y-m-01');

		if ($akun_id <= 0) {
			$this->session->set_flashdata('lumina_err', 'Pilih akun yang valid.');
			redirect('SaldoAwal');
		}

		$existing = $this->db->get_where('saldo_awal_akun', array(
			'akun_id'        => $akun_id,
			'tgl_saldo_awal' => $tgl_awal,
		))->row();

		if ($existing) {
			$this->db->where('id', (int) $existing->id)->update('saldo_awal_akun', array(
				'debet'  => round($debet, 2),
				'kredit' => round($kredit, 2),
			));
		} else {
			$this->db->insert('saldo_awal_akun', array(
				'akun_id'        => $akun_id,
				'tgl_saldo_awal' => $tgl_awal,
				'debet'          => round($debet, 2),
				'kredit'         => round($kredit, 2),
			));
		}

		$this->session->set_flashdata('lumina_ok', 'Saldo awal akun berhasil disimpan.');
		redirect('SaldoAwal');
	}

	/**
	 * Simpan saldo awal pihak (kode bantu) dan sinkronkan faktur SA-XXX di piutang_utang.
	 */
	public function simpan_saldo_awal_bantu()
	{
		$this->authorize('saldo_awal', 'ubah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('SaldoAwal');
		}

		$kode_bantu_id = (int) $this->input->post('kode_bantu_id');
		$saldo_awal = max(0.0, (float) $this->input->post('saldo_awal'));
		$jatuh_tempo = trim((string) $this->input->post('jatuh_tempo'));
		$pengaturan = $this->Lumina_report_model->get_pengaturan();
		$tgl_awal = ($pengaturan && ! empty($pengaturan->tgl_awal_pembukuan))
			? $pengaturan->tgl_awal_pembukuan
			: date('Y-m-01');

		$kb = $this->db->get_where('kode_bantu', array('id' => $kode_bantu_id))->row();
		if (! $kb || ! in_array($kb->status, array('PIUTANG', 'UTANG'), TRUE)) {
			$this->session->set_flashdata('lumina_err', 'Pihak tidak valid.');
			redirect('SaldoAwal');
		}

		$this->db->trans_begin();

		$existing = $this->db->get_where('saldo_awal_bantu', array(
			'kode_bantu_id'  => $kode_bantu_id,
			'tgl_saldo_awal' => $tgl_awal,
		))->row();

		$jt_val = preg_match('/^\d{4}-\d{2}-\d{2}$/', $jatuh_tempo) ? $jatuh_tempo : NULL;

		if ($existing) {
			$sb_id = (int) $existing->id;
			$this->db->where('id', $sb_id)->update('saldo_awal_bantu', array(
				'saldo_awal'  => round($saldo_awal, 2),
				'jatuh_tempo' => $jt_val,
			));
		} else {
			$this->db->insert('saldo_awal_bantu', array(
				'kode_bantu_id'  => $kode_bantu_id,
				'tgl_saldo_awal' => $tgl_awal,
				'saldo_awal'     => round($saldo_awal, 2),
				'jatuh_tempo'    => $jt_val,
				'keterangan'     => 'Saldo awal ' . $kb->nama,
			));
			$sb_id = (int) $this->db->insert_id();
		}

		// Sinkronkan 1:1 ke tabel piutang_utang agar bisa dilunasi di Input Transaksi
		$faktur = $this->db->get_where('piutang_utang', array('saldo_awal_bantu_id' => $sb_id))->row();
		if ($faktur) {
			$sisa = $saldo_awal - (float) $faktur->nilai_dibayar;
			$status_f = ($sisa <= 0.01) ? 'LUNAS' : (((float) $faktur->nilai_dibayar > 0.0) ? 'SEBAGIAN' : 'BELUM LUNAS');
			$this->db->where('id', (int) $faktur->id)->update('piutang_utang', array(
				'nilai_faktur'  => round($saldo_awal, 2),
				'jatuh_tempo'   => $jt_val,
				'status_faktur' => $status_f,
			));
		} elseif ($saldo_awal > 0.0) {
			$this->db->insert('piutang_utang', array(
				'kode_faktur'         => 'SA-' . $kb->kode_bantu,
				'jenis_faktur'        => $kb->status,
				'kode_bantu_id'       => $kode_bantu_id,
				'sumber'              => 'Saldo Awal',
				'saldo_awal_bantu_id' => $sb_id,
				'tgl_faktur'          => $tgl_awal,
				'jatuh_tempo'         => $jt_val,
				'nilai_faktur'        => round($saldo_awal, 2),
				'nilai_dibayar'       => 0.00,
				'status_faktur'       => 'BELUM LUNAS',
				'keterangan'          => 'Faktur saldo awal ' . $kb->nama,
			));
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('lumina_err', 'Gagal menyimpan saldo awal pihak.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('lumina_ok', 'Saldo awal pihak berhasil disimpan.');
		}

		redirect('SaldoAwal');
	}

	/**
	 * Hapus Kode Akun secara permanen hanya jika belum pernah dipakai pada transaksi, jurnal,
	 * saldo awal bernilai, rekening kas/bank, aset, perlengkapan, maupun anggaran.
	 *
	 * @param int $id ID kode akun target.
	 */
	public function hapus_akun($id)
	{
		$this->authorize('kode_akun', 'hapus');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KodeAkun');
		}

		$akun_id = (int) $id;
		$akun = $akun_id > 0 ? $this->db->get_where('kode_akun', array('id' => $akun_id))->row() : NULL;
		if (! $akun) {
			$this->session->set_flashdata('lumina_err', 'Kode akun tidak ditemukan.');
			redirect('KodeAkun');
		}

		$alasan = $this->_cek_relasi_kode_akun($akun_id);
		if ($alasan !== NULL) {
			$this->session->set_flashdata('lumina_err', 'Kode akun ' . $akun->kode_akun . ' tidak dapat dihapus karena ' . $alasan . '. Nonaktifkan saja jika tidak dipakai.');
			redirect('KodeAkun');
		}

		$this->db->trans_start();
		$this->db->where('akun_id', $akun_id)->delete('saldo_awal_akun');
		$this->db->where('id', $akun_id)->delete('kode_akun');
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->session->set_flashdata('lumina_err', 'Gagal menghapus kode akun ' . $akun->kode_akun . '.');
		} else {
			$this->session->set_flashdata('lumina_ok', 'Kode akun ' . $akun->kode_akun . ' berhasil dihapus.');
		}

		redirect('KodeAkun');
	}

	/**
	 * Hapus Kode Bantu (Pelanggan/Pemasok) hanya jika belum pernah dipakai pada transaksi,
	 * jurnal, piutang/utang, maupun saldo awal pihak bernilai.
	 *
	 * @param int $id ID kode bantu target.
	 */
	public function hapus_bantu($id)
	{
		$this->authorize('kode_bantu', 'hapus');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('KodeBantu');
		}

		$bantu_id = (int) $id;
		$bantu = $bantu_id > 0 ? $this->db->get_where('kode_bantu', array('id' => $bantu_id))->row() : NULL;
		if (! $bantu) {
			$this->session->set_flashdata('lumina_err', 'Data pihak tidak ditemukan.');
			redirect('KodeBantu');
		}

		$alasan = $this->_cek_relasi_kode_bantu($bantu_id);
		if ($alasan !== NULL) {
			$this->session->set_flashdata('lumina_err', 'Pihak ' . $bantu->kode_bantu . ' tidak dapat dihapus karena ' . $alasan . '. Nonaktifkan saja jika tidak dipakai.');
			redirect('KodeBantu');
		}

		$this->db->trans_start();
		$this->db->where('kode_bantu_id', $bantu_id)->delete('saldo_awal_bantu');
		$this->db->where('id', $bantu_id)->delete('kode_bantu');
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->session->set_flashdata('lumina_err', 'Gagal menghapus pihak ' . $bantu->kode_bantu . '.');
		} else {
			$this->session->set_flashdata('lumina_ok', 'Pihak ' . $bantu->kode_bantu . ' berhasil dihapus.');
		}

		redirect('KodeBantu');
	}

	/**
	 * Periksa apakah Kode Akun masih direferensikan oleh tabel operasional/akuntansi lain.
	 *
	 * @param int $akun_id ID kode akun.
	 * @return string|null Deskripsi relasi yang masih ada, atau NULL jika aman dihapus.
	 */
	private function _cek_relasi_kode_akun($akun_id)
	{
		if ($this->db->where('akun_id', $akun_id)->count_all_results('detail_jurnal_umum') > 0) {
			return 'sudah tercatat di Jurnal Umum';
		}
		$dipakai_trx = $this->db
			->group_start()
			->where('akun_lawan_id', $akun_id)
			->or_where('rincian_akun_id', $akun_id)
			->group_end()
			->count_all_results('input_transaksi');
		if ($dipakai_trx > 0) {
			return 'sudah digunakan pada Input Transaksi';
		}
		if ($this->db->where('akun_id', $akun_id)->count_all_results('rekening_kas_bank') > 0) {
			return 'terhubung dengan Rekening Kas/Bank';
		}
		$dipakai_plk = $this->db
			->group_start()
			->where('akun_stok_id', $akun_id)
			->or_where('akun_beban_id', $akun_id)
			->group_end()
			->count_all_results('perlengkapan');
		if ($dipakai_plk > 0) {
			return 'terhubung dengan item Perlengkapan';
		}
		$dipakai_kat = $this->db
			->group_start()
			->where('akun_aset_id', $akun_id)
			->or_where('akun_akumulasi_id', $akun_id)
			->or_where('akun_beban_susut_id', $akun_id)
			->group_end()
			->count_all_results('kategori_aset');
		if ($dipakai_kat > 0) {
			return 'terhubung dengan Kategori Aset';
		}
		$dipakai_aset = $this->db
			->group_start()
			->where('akun_aset_id', $akun_id)
			->or_where('akun_akumulasi_id', $akun_id)
			->or_where('akun_beban_id', $akun_id)
			->group_end()
			->count_all_results('daftar_aset_tetap');
		if ($dipakai_aset > 0) {
			return 'terhubung dengan Daftar Aset Tetap';
		}
		if ($this->db->where('akun_id', $akun_id)->count_all_results('anggaran') > 0) {
			return 'sudah memiliki data Anggaran';
		}
		$saldo_nonzero = $this->db
			->where('akun_id', $akun_id)
			->group_start()
			->where('debet !=', 0)
			->or_where('kredit !=', 0)
			->group_end()
			->count_all_results('saldo_awal_akun');
		if ($saldo_nonzero > 0) {
			return 'memiliki nominal Saldo Awal';
		}

		return NULL;
	}

	/**
	 * Periksa apakah Kode Bantu masih direferensikan oleh transaksi, faktur, jurnal, atau saldo awal bernilai.
	 *
	 * @param int $bantu_id ID kode bantu.
	 * @return string|null Deskripsi relasi yang masih ada, atau NULL jika aman dihapus.
	 */
	private function _cek_relasi_kode_bantu($bantu_id)
	{
		if ($this->db->where('kode_bantu_id', $bantu_id)->count_all_results('detail_jurnal_umum') > 0) {
			return 'sudah tercatat di Jurnal Umum';
		}
		if ($this->db->where('kode_bantu_id', $bantu_id)->count_all_results('input_transaksi') > 0) {
			return 'sudah digunakan pada Input Transaksi';
		}
		if ($this->db->where('kode_bantu_id', $bantu_id)->count_all_results('piutang_utang') > 0) {
			return 'memiliki riwayat faktur Piutang/Utang';
		}
		$saldo_nonzero = $this->db
			->where('kode_bantu_id', $bantu_id)
			->where('saldo_awal !=', 0)
			->count_all_results('saldo_awal_bantu');
		if ($saldo_nonzero > 0) {
			return 'memiliki nominal Saldo Awal Pihak';
		}

		return NULL;
	}

	private function _render($view, $data)
	{
		$data['breadcrumb'] = $data['title'];
		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view($view, $data);
		$this->load->view('partials/footer', $data);
	}
}
