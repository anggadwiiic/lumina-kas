<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('AuthModel');
	}

	public function index()
	{
		if ($this->session->userdata('logged') === TRUE) {
			redirect('Dashboard');
		}

		$data['page_title'] = 'Masuk';
		$this->load->view('login', $data);
	}

	public function login()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			return $this->json_response(array(
				'status'  => 'danger',
				'title'   => 'Metode Tidak Valid',
				'message' => 'Permintaan harus menggunakan POST.',
			), 405);
		}

		$username = trim((string) $this->input->post('username', TRUE));
		$password = (string) $this->input->post('password');

		if ($username === '' || $password === '') {
			return $this->json_response(array(
				'status'  => 'danger',
				'title'   => 'Data Belum Lengkap',
				'message' => 'Username atau email dan kata sandi wajib diisi.',
			));
		}

		$user = $this->AuthModel->find_active_by_username($username);

		if ( ! $user || ! password_verify($password, $user->password_hash)) {
			return $this->json_response(array(
				'status'  => 'danger',
				'title'   => 'Gagal Masuk',
				'message' => 'Username, email, atau kata sandi yang Anda masukkan salah.',
			));
		}

		$this->session->sess_regenerate(TRUE);
		$this->AuthModel->update_last_login($user->id);

		$this->session->set_userdata(array(
			'user_id'      => (int) $user->id,
			'role_id'      => (int) $user->role_id,
			'kode_role'    => $user->kode_role,
			'nama_role'    => $user->nama_role,
			'username'     => $user->username,
			'nama_lengkap' => $user->nama_lengkap,
			'logged'       => TRUE,
		));

		return $this->json_response(array(
			'status'   => 'success',
			'title'    => 'Berhasil',
			'message'  => 'Selamat datang, ' . $user->nama_lengkap . '.',
			'redirect' => site_url('Dashboard'),
		));
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('Auth');
	}
}
