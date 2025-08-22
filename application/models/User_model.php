<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{

	public function getAllUsers()
	{
		return $this->db->get('user')->result_array();
	}

	public function getUserById($id)
	{
		return $this->db->get_where('user', ['id_user' => $id])->row_array();
	}

	public function insertUser($data)
	{
		$data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
		return $this->db->insert('user', $data);
	}

	public function updateUser($id, $data)
	{
		// Hash password jika diupdate
		if (!empty($data['password'])) {
			$data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
		}
		$this->db->where('id_user', $id);
		return $this->db->update('user', $data);
	}

	public function deleteUser($id)
	{
		return $this->db->delete('user', ['id_user' => $id]);
	}

	public function cekLogin($username)
	{
		// Ambil data user berdasarkan username
		return $this->db->get_where('user', ['username' => $username])->row_array();
	}
}
