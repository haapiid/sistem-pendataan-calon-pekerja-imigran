<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SuratPernyataan extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('SuratPernyataan_model');
		$this->load->library('session');
	}

	public function index()
	{
		$data['suratpernyataan'] = $this->SuratPernyataan_model->getAllSurat();
		$this->load->view('suratpernyataan/index', $data);
	}

	public function tambah()
	{
		$data['cpmi'] = $this->SuratPernyataan_model->getAllCpmi();

		if ($this->input->post()) {
			$dataInsert = [
				'id_cpmi' => $this->input->post('id_cpmi'),
				'biaya_penempatan' => $this->input->post('biaya_penempatan'),
				'cara_membayar' => $this->input->post('cara_membayar'),
				'masa_kontrak' => $this->input->post('masa_kontrak')
			];
			$this->SuratPernyataan_model->insertSurat($dataInsert);
			redirect('suratpernyataan');
		}

		$this->load->view('suratpernyataan/tambah', $data);
	}

	public function edit($id)
	{
		$data['biaya_penempatan'] = [
			[
				'value' => 'Ya',
				'biaya' => 'Adanya biaya penempatan'
			],
			[
				'value' => 'Tidak',
				'biaya' => 'Tidak ada'
			],
		];
		$data['cara_pembayaran'] = ['Bayar Awal', 'Potong Gaji'];
		$data['surat'] = $this->SuratPernyataan_model->getSuratById($id);
		$data['cpmi'] = $this->SuratPernyataan_model->getAllCpmi();

		if ($this->input->post()) {
			$dataUpdate = [
				'id_cpmi' => $this->input->post('id_cpmi'),
				'biaya_penempatan' => $this->input->post('biaya_penempatan'),
				'cara_membayar' => $this->input->post('cara_membayar'),
				'masa_kontrak' => $this->input->post('masa_kontrak')
			];
			$this->SuratPernyataan_model->updateSurat($id, $dataUpdate);
			redirect('suratpernyataan');
		}
		$this->load->view('suratpernyataan/edit', $data);
	}

	public function delete($id)
	{
		$this->SuratPernyataan_model->deleteSurat($id);
		redirect('suratpernyataan');
	}

	public function get_cpmi_data($id_cpmi)
	{
		$cpmi = $this->db->get_where('cpmi', ['id_cpmi' => $id_cpmi])->row_array();

		if ($cpmi) {
			echo json_encode(['success' => true, 'cpmi' => $cpmi]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
		}
	}


	public function cetak_ada($id_surat)
	{
		$data['surat'] = $this->SuratPernyataan_model->getSuratWithCpmi($id_surat);

		$dompdfPath = FCPATH . 'vendor/autoload.php';

		if (!file_exists($dompdfPath)) {
			die("Error: DomPDF not found at $dompdfPath");
		}

		require_once $dompdfPath;

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true);
		$options->set('isHtml5ParserEnabled', true);
		$options->set('defaultFont', 'Arial');

		$dompdf = new \Dompdf\Dompdf($options);

		$html = $this->load->view('suratpernyataan/cetak_ada', $data, true);

		$dompdf->setPaper('A4', 'portrait');
		$dompdf->loadHtml($html);

		$dompdf->render();

		$filename = "Surat_Pernyataan_" . strtoupper($data['surat']['nama_cpmi']) . ".pdf";
		$dompdf->stream($filename, [
			'Attachment' => false
		]);
	}

	public function cetak_tidak_ada($id_surat)
	{
		$data['surat'] = $this->SuratPernyataan_model->getSuratWithCpmi($id_surat);

		$dompdfPath = FCPATH . 'vendor/autoload.php';

		if (!file_exists($dompdfPath)) {
			die("Error: DomPDF not found at $dompdfPath");
		}

		require_once $dompdfPath;

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true);
		$options->set('isHtml5ParserEnabled', true);
		$options->set('defaultFont', 'Arial');

		$dompdf = new \Dompdf\Dompdf($options);

		$html = $this->load->view('suratpernyataan/cetak_tidak_ada', $data, true);

		$dompdf->setPaper('A4', 'portrait');
		$dompdf->loadHtml($html);

		$dompdf->render();

		$filename = "Surat_Pernyataan_" . strtoupper($data['surat']['nama_cpmi']) . ".pdf";
		$dompdf->stream($filename, [
			'Attachment' => false
		]);
	}

}
?>