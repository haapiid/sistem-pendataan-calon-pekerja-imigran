<?php

class P3mi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('P3mi_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['p3mi'] = $this->P3mi_model->getAllp3mi();
		$this->load->view('p3mi/index', $data);	
	}

	public function tambah()
	{
		$this->form_validation->set_rules('nama_p3mi', 'Nama P3MI', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('p3mi/tambah');
		} else {
			$data = [
				'nama_p3mi' => $this->input->post('nama_p3mi'),
				'email' => $this->input->post('email'),
				'sip3mi' => $this->input->post('sip3mi'),
				'kontak' => $this->input->post('kontak'),
				'alamat' => $this->input->post('alamat')
			];

			$this->P3mi_model->tambahp3mi($data);
			redirect('p3mi');
		}
	}

	public function edit($id)
	{
		if (empty($id)) {
			show_error('ID tidak diterima.');
		}

		// Mengambil data dari model
		$data['p3mi'] = $this->P3mi_model->getP3miById($id);

		// Cek jika data tidak ditemukan
		if (!$data['p3mi']) {
			show_error('Data tidak ditemukan.');
		}

		// Aturan validasi input
		$this->form_validation->set_rules('nama_p3mi', 'Nama P3MI', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('p3mi/edit', $data);
		} else {
			$updateData = [
				'nama_p3mi' => $this->input->post('nama_p3mi'),
				'email' => $this->input->post('email'),
				'sip3mi' => $this->input->post('sip3mi'),
				'kontak' => $this->input->post('kontak'),
				'alamat' => $this->input->post('alamat')
			];

			$this->P3mi_model->updateP3mi($id, $updateData);
			redirect('p3mi');
		}
	}


	public function hapus($id_p3mi)
	{
		$this->P3mi_model->hapusp3mi($id_p3mi);
		redirect('p3mi');
	}
}
