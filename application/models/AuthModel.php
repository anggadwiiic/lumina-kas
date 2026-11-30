<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuthModel extends CI_Model
{
	private $table = 'users';
	private $roles_table = 'roles';

	/**
	 * Cari user aktif berdasarkan username atau email.
	 *
	 * @param string $identity Username atau alamat email user.
	 * @return object|null
	 */
	public function find_active_by_username($identity)
	{
		return $this->db
			->select('u.id, u.role_id, u.username, u.email, u.password_hash, u.nama_lengkap, u.aktif, r.kode_role, r.nama_role')
			->from($this->table . ' AS u')
			->join($this->roles_table . ' AS r', 'r.id = u.role_id', 'left')
			->group_start()
				->where('u.username', $identity)
				->or_where('u.email', $identity)
			->group_end()
			->where('u.aktif', 1)
			->limit(1)
			->get()
			->row();
	}

	public function update_last_login($id)
	{
		$this->db->where('id', (int) $id);
		return $this->db->update($this->table, array(
			'login_terakhir' => date('Y-m-d H:i:s'),
		));
	}
}
