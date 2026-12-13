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
			->select('u.id, u.role_id, u.username, u.nama_lengkap, u.email, r.kode_role, r.nama_role, u.aktif, u.login_terakhir')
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
			'title'             => $item ? 'Ubah User: ' . $item->username : 'Tambah User Baru',
			'breadcrumb'        => $item ? 'Ubah User' : 'Tambah User',
			'breadcrumb_parent' => array('label' => 'Manajemen User', 'url' => 'Users'),
			'item'              => $item,
			'roles'             => $roles,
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

		if ($username === '' || $nama_lengkap === '' || $role_id <= 0) {
			$this->session->set_flashdata('lumina_err', 'Username, nama lengkap, dan role wajib diisi.');
			redirect('Users');
		}

		$data = array(
			'role_id'      => $role_id,
			'username'     => $username,
			'nama_lengkap' => $nama_lengkap,
			'email'        => $email !== '' ? $email : NULL,
		);

		if ($id > 0) {
			if ($password !== '') {
				$data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
			}
			$this->db->where('id', $id)->update('users', $data);
			if ($id === (int) $this->session->userdata('user_id')) {
				$role_row = $this->db->get_where('roles', array('id' => $role_id))->row();
				$sess_update = array(
					'username'     => $username,
					'nama_lengkap' => $nama_lengkap,
					'role_id'      => $role_id,
				);
				if ($role_row) {
					$sess_update['kode_role'] = $role_row->kode_role;
					$sess_update['nama_role'] = $role_row->nama_role;
				}
				$this->session->set_userdata($sess_update);
			}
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
			$data['aktif'] = 1;
			$data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
			$this->db->insert('users', $data);
			$this->session->set_flashdata('lumina_ok', 'User baru berhasil ditambahkan.');
		}

		redirect('Users');
	}

	/**
	 * Mengubah status aktif/nonaktif akun user non-owner dengan proteksi akun yang sedang login.
	 * Mendukung permintaan AJAX JSON maupun POST standar.
	 *
	 * @param int $id ID user target.
	 */
	public function toggle_status($id)
	{
		$this->authorize('manajemen_user', 'ubah');
		$is_ajax = $this->input->is_ajax_request();

		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('Users');
		}

		$user_id = (int) $id;
		$respond_error = function($msg, $code = 400) use ($is_ajax) {
			if ($is_ajax) {
				return $this->json_response(array(
					'status'    => 'danger',
					'message'   => $msg,
					'csrf_hash' => $this->security->get_csrf_hash(),
				), $code);
			}
			$this->session->set_flashdata('lumina_err', $msg);
			redirect('Users');
		};

		if ($user_id <= 0) {
			return $respond_error('User tidak valid.', 400);
		}

		if ($user_id === (int) $this->session->userdata('user_id')) {
			return $respond_error('Anda tidak dapat menonaktifkan akun yang sedang digunakan.', 403);
		}

		$user = $this->db
			->select('u.id, u.username, u.aktif, r.kode_role')
			->from('users AS u')
			->join('roles AS r', 'r.id = u.role_id', 'left')
			->where('u.id', $user_id)
			->limit(1)
			->get()
			->row();

		if ( ! $user) {
			return $respond_error('User tidak ditemukan.', 404);
		}

		if (strtolower((string) $user->kode_role) === 'owner') {
			return $respond_error('Akun Owner tidak dapat dinonaktifkan.', 403);
		}

		$next_status = ((int) $user->aktif === 1) ? 0 : 1;
		$this->db->where('id', $user_id)->update('users', array('aktif' => $next_status));

		$pesan = $next_status === 1
			? 'Akun user ' . $user->username . ' berhasil diaktifkan.'
			: 'Akun user ' . $user->username . ' berhasil dinonaktifkan.';

		if ($is_ajax) {
			return $this->json_response(array(
				'status'    => 'success',
				'message'   => $pesan,
				'aktif'     => $next_status,
				'csrf_hash' => $this->security->get_csrf_hash(),
			));
		}

		$this->session->set_flashdata('lumina_ok', $pesan);
		redirect('Users');
	}
}
