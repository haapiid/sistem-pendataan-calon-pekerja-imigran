<?php
defined('BASEPATH') or exit('No direct script access allowed');

function cek_user()
{
    $ci = &get_instance();
    if (!$ci->session->userdata('logged_in')) {
        redirect('auth/login'); // Redirect ke halaman login jika belum login
    }
}
