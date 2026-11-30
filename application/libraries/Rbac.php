<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rbac
{
	protected $CI;
	protected $cache = array();

	public function __construct()
	{
		$this->CI =& get_instance();
	}

	public function permissions_for_role($role_id)
	{
		$role_id = (int) $role_id;
		if ($role_id <= 0) {
			return array();
		}

		if (isset($this->cache[$role_id])) {
			return $this->cache[$role_id];
		}

		$rows = $this->CI->db
			->select('kode_modul, boleh_lihat, boleh_tambah, boleh_ubah, boleh_hapus, boleh_print')
			->from('hak_akses_role')
			->where('role_id', $role_id)
			->get()
			->result_array();

		$permissions = array();
		foreach ($rows as $row) {
			$permissions[$row['kode_modul']] = array(
				'lihat'  => (bool) $row['boleh_lihat'],
				'tambah' => (bool) $row['boleh_tambah'],
				'ubah'   => (bool) $row['boleh_ubah'],
				'hapus'  => (bool) $row['boleh_hapus'],
				'print'  => (bool) $row['boleh_print'],
			);
		}

		$this->cache[$role_id] = $permissions;
		return $permissions;
	}

	public function can($kode_modul, $aksi = 'lihat', $role_id = NULL)
	{
		if ($role_id === NULL) {
			$role_id = $this->CI->session->userdata('role_id');
		}

		$permissions = $this->permissions_for_role($role_id);
		return ! empty($permissions[$kode_modul][$aksi]);
	}
}
