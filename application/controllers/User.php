<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	public function index()
	{
		$data['users'] = $this->User_model->getAllUsers();
		$this->load->view('user/index', $data);
	}

	public function tambah()
	{
		if ($this->input->post()) {
			$data = [
				'username' => $this->input->post('username'),
				'password' => $this->input->post('password'),
				'role' => $this->input->post('role')
			];
			$this->User_model->insertUser($data);
			redirect('user');
		}

		$this->load->view('user/tambah');
	}

	public function edit($id)
	{
		$data['user'] = $this->User_model->getUserById($id);

		if ($this->input->post()) {
			$updateData = [
				'username' => $this->input->post('username'),
				'role' => $this->input->post('role')
			];

			if (!empty($this->input->post('password'))) {
				$updateData['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
			}

			$this->User_model->updateUser($id, $updateData);
			redirect('user');
		}

		$this->load->view('user/edit', $data);
	}

	public function hapus($id)
	{
		$this->User_model->deleteUser($id);
		redirect('user');
	}
}
