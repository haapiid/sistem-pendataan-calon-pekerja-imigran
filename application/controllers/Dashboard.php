<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Dashboard_model');
        $this->load->model('P3mi_model'); // Tambahkan pemanggilan model P3MI
        $this->load->library('session');

        // Cek apakah user sudah login
        if (!$this->session->userdata('username')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['total_cpmi'] = $this->Dashboard_model->getTotalCPMI();
        //$data['total_laporan'] = $this->Dashboard_model->getTotalLaporan();
        $data['total_user'] = $this->Dashboard_model->getTotalUser();
        $data['total_p3mi'] = $this->P3mi_model->countAllP3mi(); // Ambil jumlah total P3MI
        $data['grafik_cpmi'] = $this->Dashboard_model->getCPMIBasedOnCountry();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
