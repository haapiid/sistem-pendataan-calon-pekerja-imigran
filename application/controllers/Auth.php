<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->library('session');
	}

	public function login()
	{
		if ($this->session->userdata('username')) {
			redirect('dashboard');
		}

		if ($this->input->post()) {
			$username = trim($this->input->post('username'));
			$password = trim($this->input->post('password'));

			$user = $this->User_model->cekLogin($username);

			if ($user && password_verify($password, $user['password'])) {
				$this->session->set_userdata([
					'id_user' => $user['id_user'],
					'username' => $user['username'],
					'role' => $user['role']
				]);

				redirect('dashboard');
			} else {
				$this->session->set_flashdata('error', 'Username atau Password salah!');
				redirect('auth/login');
			}
		}

		$this->load->view('auth/login');
	}


	public function logout()
	{
		$this->session->unset_userdata(['id_user', 'username', 'role']);
		$this->session->set_flashdata('error', 'Anda telah logout.');
		redirect('auth/login');
	}
}
