<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cpmi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Cpmi_model');
		$this->load->model('P3mi_model');
		$this->load->model('Checklist_model');
		$this->load->library('form_validation');
		$this->load->library('pagination');
	}

	public function index()
	{
		$keyword = $this->input->get('search');

		$config = [
			'base_url' => base_url('cpmi/index'),
			'total_rows' => $this->Cpmi_model->countAllCpmi($keyword),
			'per_page' => 10,
			'uri_segment' => 3,
			'full_tag_open' => '<nav><ul class="pagination">',
			'full_tag_close' => '</ul></nav>',
			'first_link' => 'First',
			'last_link' => 'Last',
			'next_link' => '&raquo;',
			'prev_link' => '&laquo;',
			'cur_tag_open' => '<li class="active"><a href="#">',
			'cur_tag_close' => '</a></li>',
			'num_tag_open' => '<li>',
			'num_tag_close' => '</li>'
		];

		$this->pagination->initialize($config);
		$start = $this->uri->segment(3) ?? 0;

		$data = [
			'cpmi' => $this->Cpmi_model->getPagedCpmi($config['per_page'], $start, $keyword),
			'pagination' => $this->pagination->create_links(),
			'start' => $start,
			'keyword' => $keyword
		];

		$this->load->view('cpmi/index', $data);
	}

	public function tambah()
	{
		$this->form_validation->set_rules('nama_cpmi', 'Nama CPMI', 'required');
		$this->form_validation->set_rules('nik', 'NIK', 'required|numeric|exact_length[16]');
		$this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required');
		$this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
		$this->form_validation->set_rules('jalan', 'Jalan', 'required');
		$this->form_validation->set_rules('kecamatan_id', 'Kecamatan', 'required');
		$this->form_validation->set_rules('kelurahan_id', 'Kelurahan', 'required');
		$this->form_validation->set_rules('agama', 'Agama', 'required');
		$this->form_validation->set_rules('status_pernikahan', 'Status Pernikahan', 'required');
		$this->form_validation->set_rules('pekerjaan', 'Pekerjaan', 'required');
		$this->form_validation->set_rules('no_tlp', 'No. Telepon', 'required|numeric');
		$this->form_validation->set_rules('no_tlp_keluarga', 'No. Telepon Keluarga', 'required|numeric');
		$this->form_validation->set_rules('hubungan_keluarga', 'Hubungan Keluarga', 'required');
		$this->form_validation->set_rules('jenis_pekerjaan', 'Jenis Pekerjaan', 'required');
		$this->form_validation->set_rules('pendidikan_terakhir', 'Pendidikan Terakhir', 'required');
		$this->form_validation->set_rules('negara_tujuan', 'Negara Tujuan', 'required');
		$this->form_validation->set_rules('id_p3mi', 'P3MI', 'required');

		if ($this->form_validation->run() == FALSE) {
			$data = [
				'p3mi' => $this->P3mi_model->getAllP3mi() ?? [],
				'kecamatan' => $this->Cpmi_model->getKecamatanList() ?? [],
				'kelurahan' => $this->Cpmi_model->getKelurahanList() ?? [],
				'jabatan' => $this->Cpmi_model->getJabatanList() ?? []
			];
			$this->load->view('cpmi/tambah', $data);
		} else {
			$data_cpmi = [
				'nama_cpmi' => $this->input->post('nama_cpmi', TRUE),
				'nik' => $this->input->post('nik', TRUE),
				'tempat_lahir' => $this->input->post('tempat_lahir', TRUE),
				'tanggal_lahir' => $this->input->post('tanggal_lahir', TRUE),
				'jk' => $this->input->post('jenis_kelamin', TRUE),
				'jalan' => $this->input->post('jalan', TRUE),
				'kelurahan_id' => $this->input->post('kelurahan_id', TRUE),
				'kecamatan_id' => $this->input->post('kecamatan_id', TRUE),
				'agama' => $this->input->post('agama', TRUE),
				'status_pernikahan' => $this->input->post('status_pernikahan', TRUE),
				'pekerjaan' => $this->input->post('pekerjaan', TRUE),
				'no_tlp' => $this->input->post('no_tlp', TRUE),
				'no_tlp_keluarga' => $this->input->post('no_tlp_keluarga', TRUE),
				'hubungan_keluarga' => $this->input->post('hubungan_keluarga', TRUE),
				'jenis_pekerjaan' => $this->input->post('jenis_pekerjaan', TRUE),
				'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir', TRUE),
				'negara_tujuan' => $this->input->post('negara_tujuan', TRUE),
				'jabatan_id' => $this->input->post('pekerjaan_dilamar', TRUE),
				'id_p3mi' => $this->input->post('id_p3mi', TRUE),
				'status_checklist' => 'Belum Lengkap'
			];

			$id_cpmi = $this->Cpmi_model->tambahCpmi($data_cpmi);

			$berkas = $this->input->post('berkas');
			$catatan = $this->input->post('catatan');

			$data_berkas = [
				'id_cpmi' => $id_cpmi,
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

			$this->Cpmi_model->tambahBerkasCpmi($data_berkas);

			$this->cekStatusChecklist($id_cpmi);

			$this->session->set_flashdata('success', 'Data CPMI berhasil ditambahkan');
			redirect('cpmi');
		}
	}

	public function updateStatus()
	{
		header('Content-Type: application/json');
		$id_cpmi = $this->input->post('id_cpmi');
		$status = $this->input->post('status');

		if (!$id_cpmi || !$status) {
			echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
			return;
		}

		$data = [
			'id_cpmi' => $id_cpmi,
			'status' => $status
		];

		$result = $this->Cpmi_model->updateVerifikasi($id_cpmi, $data);

		if ($result) {
			echo json_encode(['success' => true, 'message' => 'Data berhasil diperbarui']);
		} else {
			echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data']);
		}
	}

	public function updatePengesahan()
	{
		header('Content-Type: application/json');
		$id_cpmi = $this->input->post('id_cpmi');
		$status = $this->input->post('pengesahan');

		if (!$id_cpmi || !$status) {
			echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
			return;
		}

		$data = [
			'id_cpmi' => $id_cpmi,
			'status_pengesahan' => $status
		];

		$result = $this->Cpmi_model->updatePengesahan($id_cpmi, $data);

		if ($result) {
			echo json_encode(['success' => true, 'message' => 'Data berhasil diperbarui']);
		} else {
			echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data']);
		}
	}


	private function cekStatusChecklist($id_cpmi)
	{
		$berkas = $this->Cpmi_model->getBerkasCpmi($id_cpmi);

		$all_checked = true;
		foreach ($berkas as $key => $value) {
			if (in_array($key, ['ektp', 'fotocopi_kk', 'fotocopi_akte_lahir', 'fotocopi_surat_nikah', 'fotocopy_sertifikat_kompetensi', 'surat_izin_keluarga', 'perjanjian_penempatan', 'surat_pernyataan_cpmi'])) {
				if ($value != 1) {
					$all_checked = false;
					break;
				}
			}
		}

		$status_checklist = $all_checked ? 'Lengkap' : 'Belum Lengkap';
		$this->Cpmi_model->updateStatusChecklist($id_cpmi, $status_checklist);
	}

	public function edit($id_cpmi)
	{
		$data['cpmi'] = $this->Cpmi_model->getCpmiById($id_cpmi);

		if (!$data['cpmi']) {
			show_404();
		}

		$data += [
			'kecamatan_list' => $this->Cpmi_model->getKecamatanList(),
			'kelurahan_list' => $this->Cpmi_model->getKelurahanList(),
			'agama_list' => $this->Cpmi_model->getAgamaList(),
			'hubungan_keluarga' => $this->Cpmi_model->getHubunganKeluarga(),
			'status_pernikahan_list' => $this->Cpmi_model->getStatusPernikahanList(),
			'pendidikan_terakhir' => $this->Cpmi_model->getPendidikanTerakhir(),
			'p3mi' => $this->P3mi_model->getAllP3mi(),
			'jabatan' => $this->Cpmi_model->getJabatanList(),
			'jenis_kelamin' => ['Laki-laki', 'Perempuan'],
		];

		$this->load->view('cpmi/edit', $data);
	}

	public function update()
	{
		$this->form_validation->set_rules('nama_cpmi', 'Nama CPMI', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->edit($this->input->post('id_cpmi'));
		} else {
			$id_cpmi = $this->input->post('id_cpmi');
			$data = [
				'nama_cpmi' => $this->input->post('nama_cpmi'),
				'nik' => $this->input->post('nik'),
				'tempat_lahir' => $this->input->post('tempat_lahir'),
				'tanggal_lahir' => $this->input->post('tanggal_lahir'),
				'jk' => $this->input->post('jenis_kelamin'),
				'jalan' => $this->input->post('jalan'),
				'kelurahan_id' => $this->input->post('kelurahan'),
				'kecamatan_id' => $this->input->post('kecamatan'),
				'agama' => $this->input->post('agama'),
				'status_pernikahan' => $this->input->post('status_pernikahan'),
				'pekerjaan' => $this->input->post('pekerjaan'),
				'no_tlp' => $this->input->post('no_tlp'),
				'no_tlp_keluarga' => $this->input->post('no_tlp_keluarga'),
				'hubungan_keluarga' => $this->input->post('hubungan_keluarga'),
				'jenis_pekerjaan' => $this->input->post('pekerjaan'),
				'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
				'negara_tujuan' => $this->input->post('negara_tujuan'),
				'id_p3mi' => $this->input->post('id_p3mi'),
				'jabatan_id' => $this->input->post('pekerjaan_dilamar', TRUE),
				'status_checklist' => $this->input->post('status_checklist')
			];

			$this->Cpmi_model->updateCpmi($id_cpmi, $data);
			$this->cekStatusChecklist($id_cpmi);

			$this->session->set_flashdata('success', 'Data CPMI berhasil diperbarui');
			redirect('cpmi');
		}
	}

	public function hapus($id_cpmi)
	{
		$this->Cpmi_model->hapusCpmi($id_cpmi);
		$this->session->set_flashdata('success', 'Data CPMI berhasil dihapus');
		redirect('cpmi');
	}

	public function edit_checklist($id_cpmi)
	{
		$this->load->model('Checklist_model');
		$this->load->model('Cpmi_model');

		$checklist = $this->Checklist_model->get_by_cpmi($id_cpmi);

		if (!$checklist) {
			$checklist = [
				'id_cpmi' => $id_cpmi,
				'catatan' => json_encode([])
			];
		}

		$data['cpmi'] = $this->Cpmi_model->getCpmiById($id_cpmi);
		$data['checklist'] = $checklist;

		$this->load->view('checklist/edit', $data);
	}

	public function update_checklist($id_cpmi)
	{
		$this->load->model('Checklist_model');

		$berkas = $this->input->post('berkas');
		$catatan = $this->input->post('catatan');

		$all_fields = [
			'ektp',
			'fotocopi_kk',
			'fotocopi_akte_lahir',
			'fotocopi_surat_nikah',
			'fotocopy_sertifikat_kompetensi',
			'surat_izin_keluarga',
			'perjanjian_penempatan',
			'surat_pernyataan_cpmi'
		];

		$data = [
			'id_cpmi' => $id_cpmi
		];

		foreach ($all_fields as $field) {
			$data[$field] = isset($berkas[$field]) ? 1 : 0;
			$catatan[$field] = isset($catatan[$field]) ? $catatan[$field] : '';
		}

		$data['catatan'] = json_encode($catatan);

		$existing_checklist = $this->Checklist_model->get_by_cpmi($id_cpmi);

		if ($existing_checklist) {
			$this->Checklist_model->update($id_cpmi, $data);
			$this->cekStatusChecklist($id_cpmi);
		} else {
			$this->Checklist_model->insert($data);
			$this->cekStatusChecklist($id_cpmi);
		}

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Checklist berhasil diperbarui!</div>');
		redirect('cpmi');
	}

	public function get_kelurahan()
	{
		$id_kecamatan = $this->input->post('id_kecamatan');
		$kelurahan = $this->Cpmi_model->getKelurahanByKecamatan($id_kecamatan);
		echo json_encode($kelurahan);
	}

	public function detail($id_cpmi)
	{
		$data = [
			'cpmi' => $this->Cpmi_model->getById($id_cpmi),
			'semua_cpmi' => $this->Cpmi_model->getAllCpmi(),
			'title' => 'Detail Cpmi'
		];
		$this->load->view('cpmi/detail', $data);
	}

	public function cetak_surat($id_cpmi)
	{
		$this->load->library('pdf');

		$data['cpmi'] = $this->Cpmi_model->getById($id_cpmi);

		if ($data['cpmi']['status_checklist'] != "Lengkap") {
			$this->session->set_flashdata('error', 'Status checklist belum lengkap!');
			redirect('cpmi/detail/' . $id_cpmi);
		}

		$html = $this->load->view('cpmi/surat_pernyataan', $data, true);

		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'portrait');
		$this->pdf->render();

		$this->pdf->stream("Surat_Pernyataan_CPMI_" . $id_cpmi . ".pdf", array("Attachment" => 0));
	}
}
