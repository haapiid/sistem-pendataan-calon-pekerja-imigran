<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checklist extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Checklist_model');
		$this->load->model('Cpmi_model');
	}

	public function index()
	{
		$data['checklist'] = $this->Checklist_model->getAll();
		$this->load->view('templates/header');
		$this->load->view('checklist/index', $data);
		$this->load->view('templates/footer');
	}

	public function tambah()
	{
		$data['cpmi'] = $this->Cpmi_model->getAllCpmi();
		$this->load->view('templates/header');
		$this->load->view('cpmi', $data);
		$this->load->view('templates/footer');
	}

	public function simpan()
	{
		$data = [
			'id_cpmi' => $this->input->post('id_cpmi'),
			'ektp' => $this->input->post('ektp') ? 1 : 0,
			'fotocopi_kk' => $this->input->post('fotocopi_kk') ? 1 : 0,
			'fotocopi_akte_lahir' => $this->input->post('fotocopi_akte_lahir') ? 1 : 0,
			'fotocopi_surat_nikah' => $this->input->post('fotocopi_surat_nikah') ? 1 : 0,
			'fotocopy_sertifikat_kompetensi' => $this->input->post('fotocopy_sertifikat_kompetensi') ? 1 : 0,
			'surat_izin_keluarga' => $this->input->post('surat_izin_keluarga') ? 1 : 0,
			'perjanjian_penempatan' => $this->input->post('perjanjian_penempatan') ? 1 : 0,
			'surat_pernyataan_cpmi' => $this->input->post('surat_pernyataan_cpmi') ? 1 : 0,
		];

		// Menambahkan catatan jika ada
		$catatan = $this->input->post('catatan');
		if ($catatan) {
			$data['catatan'] = $catatan;
		}

		$this->Checklist_model->simpan($data);
		redirect('cpmi');
	}


	public function edit($id)
	{
		$data['checklist'] = $this->Checklist_model->getById($id);
		$data['cpmi'] = $this->Cpmi_model->getAllCpmi();

		if (!empty($data['checklist']['catatan'])) {
			$data['checklist']['catatan'] = json_decode($data['checklist']['catatan'], true);
		}

		$data['berkas'] = [
			'ektp' => 'E-KTP',
			'fotocopi_kk' => 'Fotokopi KK',
			'fotocopi_akte_lahir' => 'Fotokopi Akte Lahir',
			'fotocopi_surat_nikah' => 'Fotokopi Surat Nikah',
			'fotocopy_sertifikat_kompetensi' => 'Fotokopi Sertifikat Kompetensi',
			'surat_izin_keluarga' => 'Surat Izin Keluarga',
			'perjanjian_penempatan' => 'Perjanjian Penempatan',
			'surat_pernyataan_cpmi' => 'Surat Pernyataan CPMI'
		];

		$this->load->view('templates/header');
		$this->load->view('cpmi/edit_checklist', $data); // ✅ Ganti ke view yang benar
		$this->load->view('templates/footer');
	}




	public function update($id_cpmi)
	{
		$berkas = $this->input->post('berkas');
		$catatan = $this->input->post('catatan');

		$data_berkas = [
			'ektp' => isset($berkas['ektp']) ? 1 : 0,
			'fotocopi_kk' => isset($berkas['fotocopi_kk']) ? 1 : 0,
			'fotocopi_akte_lahir' => isset($berkas['fotocopi_akte_lahir']) ? 1 : 0,
			'fotocopi_surat_nikah' => isset($berkas['fotocopi_surat_nikah']) ? 1 : 0,
			'fotocopy_sertifikat_kompetensi' => isset($berkas['fotocopy_sertifikat_kompetensi']) ? 1 : 0,
			'surat_izin_keluarga' => isset($berkas['surat_izin_keluarga']) ? 1 : 0,
			'perjanjian_penempatan' => isset($berkas['perjanjian_penempatan']) ? 1 : 0,
			'surat_pernyataan_cpmi' => isset($berkas['surat_pernyataan_cpmi']) ? 1 : 0,
			'catatan' => json_encode($catatan)
		];

		$this->Checklist_model->update($id_cpmi, $data_berkas);

		$this->cekStatusChecklist($id_cpmi);

		// Set pesan sukses dan redirect
		$this->session->set_flashdata('success', 'Checklist berkas berhasil diperbarui');
		redirect('cpmi');
	}


	public function hapus($id)
	{
		$this->Checklist_model->hapus($id);
		redirect('cpmi');
	}
}
