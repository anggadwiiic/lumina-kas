<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Manajemen User & Peran (RBAC) LUMINA.
 */
class Users extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->authorize('manajemen_user', 'lihat');
	}

	public function index()
	{
		$rows = $this->db
			->select('u.id, u.role_id, u.username, u.nama_lengkap, u.email, r.nama_role, u.aktif, u.login_terakhir')
			->from('users AS u')
			->join('roles AS r', 'r.id = u.role_id', 'left')
			->order_by('u.id', 'ASC')
			->get()
			->result_array();

		$data = array(
			'title'      => 'Manajemen User',
			'breadcrumb' => 'Manajemen User',
			'rows'       => $rows,
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('users/index', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Halaman formulir khusus untuk menambah atau mengubah akun pengguna.
	 *
	 * @param int $id ID user (0 = tambah baru)
	 */
	public function form($id = 0)
	{
		$id = (int) $id;
		$this->authorize('manajemen_user', $id > 0 ? 'ubah' : 'tambah');

		$item = NULL;
		if ($id > 0) {
			$item = $this->db->get_where('users', array('id' => $id))->row();
			if ( ! $item) {
				$this->session->set_flashdata('lumina_err', 'Data pengguna tidak ditemukan.');
				redirect('Users');
			}
		}

		$roles = $this->db->order_by('id', 'ASC')->get('roles')->result_array();

		$data = array(
			'title'      => $item ? 'Ubah User: ' . $item->username : 'Tambah User Baru',
			'breadcrumb' => $item ? 'Ubah User' : 'Tambah User',
			'item'       => $item,
			'roles'      => $roles,
		);

		$this->load->view('partials/head', $data);
		$this->load->view('partials/navbar', $data);
		$this->load->view('partials/breadcrumb', $data);
		$this->load->view('users/form', $data);
		$this->load->view('partials/footer', $data);
	}

	/**
	 * Simpan user baru atau perbarui data/password user menggunakan Bcrypt.
	 */
	public function simpan()
	{
		$id = (int) $this->input->post('id');
		$this->authorize('manajemen_user', $id > 0 ? 'ubah' : 'tambah');

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Users');
		}

		$username = trim((string) $this->input->post('username', TRUE));
		$nama_lengkap = trim((string) $this->input->post('nama_lengkap', TRUE));
		$email = trim((string) $this->input->post('email', TRUE));
		$role_id = (int) $this->input->post('role_id');
		$password = (string) $this->input->post('password');
		$aktif = $this->input->post('aktif') ? 1 : 0;

		if ($username === '' || $nama_lengkap === '' || $role_id <= 0) {
			$this->session->set_flashdata('lumina_err', 'Username, nama lengkap, dan role wajib diisi.');
			redirect('Users');
		}

		$data = array(
			'role_id'      => $role_id,
			'username'     => $username,
			'nama_lengkap' => $nama_lengkap,
			'email'        => $email !== '' ? $email : NULL,
			'aktif'        => $aktif,
		);

		if ($id > 0) {
			if ($password !== '') {
				$data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
			}
			$this->db->where('id', $id)->update('users', $data);
			$this->session->set_flashdata('lumina_ok', 'Data user berhasil diperbarui.');
		} else {
			if (strlen($password) < 6) {
				$this->session->set_flashdata('lumina_err', 'Kata sandi user baru minimal 6 karakter.');
				redirect('Users');
			}
			$dup = $this->db->where('username', $username)->count_all_results('users');
			if ($dup > 0) {
				$this->session->set_flashdata('lumina_err', 'Username ' . $username . ' sudah digunakan.');
				redirect('Users');
			}
			$data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
			$this->db->insert('users', $data);
			$this->session->set_flashdata('lumina_ok', 'User baru berhasil ditambahkan.');
		}

		redirect('Users');
	}
}
