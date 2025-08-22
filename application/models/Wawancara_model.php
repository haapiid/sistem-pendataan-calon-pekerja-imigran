<?php
class Wawancara_model extends CI_Model
{

	public function getAllWawancara()
	{
		return $this->db->get('wawancara')->result();
	}

	public function getById($id)
	{
		return $this->db->get_where('wawancara', ['id_wawancara' => $id])->row();
	}

	public function simpan($data)
	{
		return $this->db->insert('wawancara', $data);
	}

	public function update($id, $data)
	{
		return $this->db->where('id_wawancara', $id)->update('wawancara', $data);
	}

	public function hapus($id)
	{
		return $this->db->where('id_wawancara', $id)->delete('wawancara');
	}

	public function countAllWawancara()
	{
		return $this->db->count_all('wawancara');
	}

	public function getRecentWawancara()
	{
		$this->db->order_by('tanggal_wawancara', 'DESC');
		$query = $this->db->get('wawancara', 5);
		return $query->result_array();
	}

	//  Tambahkan metode ini
	public function get_wawancara_by_cpmi($id_cpmi)
	{
		$this->db->select('
        wawancara.*, 
        cpmi.nama_cpmi, 
        cpmi.nik, 
        cpmi.jk, 
        cpmi.tempat_lahir, 
        cpmi.tanggal_lahir, 
        cpmi.jalan, 
        cpmi.kelurahan_id, 
        cpmi.kecamatan_id, 
        cpmi.agama, 
        cpmi.status_pernikahan, 
        cpmi.pekerjaan, 
        cpmi.no_tlp, 
        cpmi.no_tlp_keluarga, 
        cpmi.jenis_pekerjaan, 
        cpmi.pendidikan_terakhir, 
        cpmi.negara_tujuan, 
        cpmi.hubungan_keluarga, 
        cpmi.id_p3mi,
	   kelurahan.kelurahan,
	   kecamatan.kecamatan,
	   p3mi.nama_p3mi,
	   jabatan.jabatan
    ');
		$this->db->from('wawancara');
		$this->db->join('cpmi', 'cpmi.id_cpmi = wawancara.id_cpmi', 'left');
		$this->db->join('kelurahan', 'cpmi.kelurahan_id = kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'cpmi.kecamatan_id = kecamatan.id_kecamatan', 'left');
		$this->db->join('p3mi', 'cpmi.id_p3mi = p3mi.id_p3mi', 'left');
		$this->db->join('jabatan', 'cpmi.jabatan_id = jabatan.id_jabatan', 'left');
		$this->db->where('wawancara.id_cpmi', $id_cpmi);
		$query = $this->db->get();

		return $query->row_array(); // GANTI INI supaya hasilnya array
	}


}
?>