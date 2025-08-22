<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Wawancara extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		setlocale(LC_TIME, 'id_ID.utf8');
		$this->load->model('Wawancara_model');
		$this->load->model('Cpmi_model');
	}

	public function index()
	{
		$data['wawancara'] = $this->Wawancara_model->getAllWawancara();

		$data['cpmi'] = $this->Cpmi_model->getAllCpmi();
		$data['cpmi_object'] = $this->Cpmi_model->getAllCpmiAsObject();

		$this->load->view('wawancara/index', $data);
	}

	public function tambah()
	{
		$data['cpmi'] = $this->Cpmi_model->getCpmiStatusBelum();
		$this->load->view('wawancara/tambah', $data);
	}

	public function simpan()
	{
		$data = [
			'id_cpmi' => $this->input->post('id_cpmi'),
			'hasil_wawancara' => json_encode($this->input->post('hasil_wawancara'))
		];

		$this->Wawancara_model->simpan($data);
		redirect('wawancara');
	}

	public function edit($id)
	{
		$data['wawancara'] = $this->Wawancara_model->getById($id);
		$data['cpmi'] = $this->Cpmi_model->getAllCpmi();
		$this->load->view('wawancara/edit', $data);
	}

	public function update($id)
	{
		$data = [
			'id_cpmi' => $this->input->post('id_cpmi'),
			'hasil_wawancara' => json_encode($this->input->post('hasil_wawancara'))
		];

		$this->Wawancara_model->update($id, $data);
		redirect('wawancara');
	}

	public function hapus($id)
	{
		$this->Wawancara_model->hapus($id);
		redirect('wawancara');
	}

	public function cetak($id_cpmi)
	{
		$data['wawancara'] = $this->Wawancara_model->get_wawancara_by_cpmi($id_cpmi);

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

		$html = $this->load->view('wawancara/cetak', $data, true);

		$dompdf->setPaper('A4', 'portrait');
		$dompdf->loadHtml($html);

		$dompdf->render();

		$filename = "Hasil_Wawancara_" . strtoupper($data['wawancara']['nama_cpmi']) . ".pdf";
		$dompdf->stream($filename, [
			'Attachment' => false
		]);
	}


}
?>