<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Jabatan_model');
		$this->load->model('Cpmi_model');
		$this->load->model('Laporan_model');
		$this->load->helper('url');
		$this->load->library('pagination');
	}

	public function periode()
	{
		// Get filter parameters
		$keyword = $this->input->get('search');
		$bulan = $this->input->get('bulan');
		$tahun = $this->input->get('tahun');
		$negara = $this->input->get('negara');
		$pekerjaan = $this->input->get('pekerjaan');

		$current_year = date('Y');
		if (!empty($tahun) && $tahun > $current_year) {
			$data = [
				'laporan' => [],
				'pagination' => '',
				'keyword' => $keyword,
				'bulan' => $bulan,
				'tahun' => $tahun,
				'start' => 0
			];
			$this->load->view('laporan/periode', $data);
			return;
		}

		if (!empty($bulan) && ($bulan < 1 || $bulan > 12)) {
			$bulan = null;
		}

		$config['base_url'] = base_url('laporan/periode');
		$config['total_rows'] = $this->Laporan_model->countAllCpmi($keyword, $bulan, $tahun, $negara, $pekerjaan);
		$config['per_page'] = 10;
		$config['uri_segment'] = 3;
		$config['reuse_query_string'] = true;

		$config['full_tag_open'] = '<nav><ul class="pagination">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['first_link'] = 'First';
		$config['last_link'] = 'Last';
		$config['next_link'] = '&raquo;';
		$config['prev_link'] = '&laquo;';
		$config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close'] = '</span></li>';
		$config['num_tag_open'] = '<li class="page-item">';
		$config['num_tag_close'] = '</li>';
		$config['attributes'] = array('class' => 'page-link');

		$this->pagination->initialize($config);

		$start = $this->uri->segment(3) ? $this->uri->segment(3) : 0;

		$data = [
			'laporan' => $this->Laporan_model->getPagedCpmi($config['per_page'], $start, $keyword, $bulan, $tahun, $negara, $pekerjaan),
			'pagination' => $this->pagination->create_links(),
			'start' => $start,
			'keyword' => $keyword,
			'bulan' => $bulan,
			'tahun' => $tahun
		];

		$this->load->view('laporan/periode', $data);
	}

	public function index()
	{
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');

		$data = [
			'laporan' => $this->Laporan_model->getLaporanPerBulan($bulan, $tahun),
			'bulan' => $bulan,
			'tahun' => $tahun
		];

		$this->load->view('laporan/periode', $data);
	}

	public function kategori()
	{
		$data = [
			'jenis_kelamin' => ['Laki-laki', 'Perempuan'],
			'jabatan' => $this->Jabatan_model->getAllJabatan(),
			'kecamatan' => $this->Cpmi_model->getKecamatanList(),
			'pendidikan' => ['SD', 'SMA', 'SMP', 'Diploma', 'Sarjana'],
			'cpmi' => $this->Laporan_model->getAllCpmi(),
			'negara_tujuan' => $this->Laporan_model->getNegaraTujuanList(),
			'title' => 'Laporan Berdasarkan Kategori'
		];

		$this->load->view('laporan/kategori', $data);
	}

	public function filter_data()
	{
		$filter_type = $this->input->post('filter_type');
		$filter_value = $this->input->post('filter_value');

		if ($filter_value === 'all') {
			$data['cpmi'] = $this->Laporan_model->getAllCpmi();
		} else {
			switch ($filter_type) {
				case 'jenis_kelamin':
					$data['cpmi'] = $this->Laporan_model->filterByJenisKelamin($filter_value);
					break;
				case 'jabatan':
					$data['cpmi'] = $this->Laporan_model->filterByJabatan($filter_value);
					break;
				case 'negara_tujuan':
					$data['cpmi'] = $this->Laporan_model->filterByNegaraTujuan($filter_value);
					break;
				case 'kecamatan':
					$data['cpmi'] = $this->Laporan_model->filterByKecamatan($filter_value);
					break;
				case 'pendidikan':
					$data['cpmi'] = $this->Laporan_model->filterByPendidikan($filter_value);
					break;
				default:
					$data['cpmi'] = $this->Laporan_model->getAllCpmi();
					break;
			}
		}

		$this->load->view('partials/table-kategori', $data);
	}

	public function export_pdf()
	{
		$bulan = $this->input->get('bulan');
		$tahun = $this->input->get('tahun');

		$data['title'] = "Rekapitulasi Permohonan Verifikasi Perjanjian Penempatan CPMI Bulan " . date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun));
		$data['laporan'] = $this->Laporan_model->getAllCpmi(null, $bulan, $tahun);

		$data['jumlah_abk'] = 0;
		$data['jumlah_non_abk'] = 0;

		foreach ($data['laporan'] as $row) {
			if (isset($row['jabatan']) && strtolower($row['jabatan']) == 'nelayan') {
				$data['jumlah_abk']++;
			} else {
				$data['jumlah_non_abk']++;
			}
		}

		$dompdfPath = FCPATH . 'vendor/autoload.php';

		if (!file_exists($dompdfPath)) {
			die("DomPDF tidak ditemukan di $dompdfPath");
		}

		require_once $dompdfPath;

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true);
		$options->set('isHtml5ParserEnabled', true);
		$options->set('defaultFont', 'Arial');

		$dompdf = new \Dompdf\Dompdf($options);
		$html = $this->load->view('laporan/cetak-periode', $data, true);
		$dompdf->setPaper('A4', 'landscape');
		$dompdf->loadHtml($html);
		$dompdf->render();

		$filename = "Rekap_CPMI_" . date('F_Y', mktime(0, 0, 0, $bulan, 1, $tahun)) . ".pdf";
		$dompdf->stream($filename, ['Attachment' => false]);
	}

	public function rekap_jumlah_perkategori_pdf()
	{
		$tahun = $this->input->get('tahun') ?? date('Y');

		$data['title'] = "REKAPITULASI PENERBITAN PENGESAHAN PERJANJIAN PENEMPATAN CPMI TAHUN $tahun";

		$data['pendidikan'] = [
			'SD' => $this->Laporan_model->countByPendidikan('SD', $tahun),
			'SMP' => $this->Laporan_model->countByPendidikan('SMP', $tahun),
			'SMA' => $this->Laporan_model->countByPendidikan('SMA', $tahun),
			'SMK' => $this->Laporan_model->countByPendidikan('SMK', $tahun),
			'D III' => $this->Laporan_model->countByPendidikan('Diploma', $tahun),
			'Total' => $this->Laporan_model->countTotal($tahun)
		];

		$data['negara_tujuan'] = $this->Laporan_model->getNegaraTujuan($tahun);

		$data['kecamatan'] = $this->Laporan_model->getKecamatan($tahun);

		$data['jenis_kelamin'] = [
			'Laki-laki' => $this->Laporan_model->countByGender('Laki-laki', $tahun),
			'Perempuan' => $this->Laporan_model->countByGender('Perempuan', $tahun),
			'Total' => $this->Laporan_model->countTotal($tahun)
		];

		$data['jabatan'] = $this->Laporan_model->getJabatan($tahun);

		$dompdfPath = FCPATH . 'vendor/autoload.php';
		require_once $dompdfPath;

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true);
		$options->set('defaultFont', 'Arial');

		$dompdf = new \Dompdf\Dompdf($options);
		$html = $this->load->view('laporan/cetak-kategori', $data, true);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->loadHtml($html);
		$dompdf->render();

		$filename = "Rekap_CPMI_Tahun_{$tahun}.pdf";
		$dompdf->stream($filename, ['Attachment' => false]);
	}

	public function rekap_bulanan_pdf($tahun = null)
	{
		$tahun = $tahun ?? date('Y');
		$data['tahun'] = $tahun;
		$data['rekap'] = $this->Laporan_model->getRekapBulanan($tahun);
		$data['total_tahunan'] = array_sum(array_column($data['rekap'], 'total'));

		// Load DomPDF
		$dompdfPath = FCPATH . 'vendor/autoload.php';
		require_once $dompdfPath;

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true);
		$options->set('defaultFont', 'Arial');

		$dompdf = new \Dompdf\Dompdf($options);
		$html = $this->load->view('laporan/rekap-bulanan', $data, true);
		$dompdf->setPaper('A4', 'landscape');
		$dompdf->loadHtml($html);
		$dompdf->render();

		$filename = "Rekap_Bulanan_CPMI_{$tahun}.pdf";
		$dompdf->stream($filename, ['Attachment' => false]);
	}
}