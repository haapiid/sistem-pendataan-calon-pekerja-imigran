<?php
class P3mi_model extends CI_Model {
    
    // Mengambil semua data P3MI
    public function getAllP3mi() {
        return $this->db->get('p3mi')->result_array();
    }

    // Menambahkan data P3MI
    public function tambahP3mi($data) {
        return $this->db->insert('p3mi', $data);
    }

    // Mengambil data P3MI berdasarkan ID
    public function getP3miById($id) {
        return $this->db->get_where('p3mi', ['id_p3mi' => $id])->row_array();
    }

    // Mengupdate data P3MI
    public function updateP3mi($id, $data) {
        $this->db->where('id_p3mi', $id);
        return $this->db->update('p3mi', $data);
    }

    // Menghapus data P3MI
    public function hapusP3mi($id) {
        $this->db->where('id_p3mi', $id);
        return $this->db->delete('p3mi');
    }

    // Menghitung total P3MI
    public function countAllP3mi() {
        return $this->db->count_all('p3mi');
    }
}
