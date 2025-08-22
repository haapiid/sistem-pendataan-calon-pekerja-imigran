<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function getTotalCPMI() {
        return $this->db->count_all('cpmi');
    }

    //public function getTotalLaporan() {
       // $this->db->from('laporan');
        //return $this->db->count_all_results();
    //}

    public function getTotalUser() {
        return $this->db->count_all('user');
    }

    public function getCPMIBasedOnCountry() {
        $this->db->select('negara_tujuan, COUNT(*) as total');
        $this->db->group_by('negara_tujuan');
        $query = $this->db->get('cpmi');
        return $query->result_array();
    }
}
