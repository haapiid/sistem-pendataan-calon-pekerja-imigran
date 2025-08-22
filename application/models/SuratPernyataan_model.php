<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SuratPernyataan_model extends CI_Model
{

	public function getAllSurat()
	{
		$this->db->select('suratpernyataan.*, cpmi.nama_cpmi, cpmi.negara_tujuan');
		$this->db->from('suratpernyataan');
		$this->db->join('cpmi', 'suratpernyataan.id_cpmi = cpmi.id_cpmi');
		return $this->db->get()->result_array();
	}

	public function getSuratById($id)
	{
		$this->db->select('suratpernyataan.*, cpmi.nama_cpmi, cpmi.negara_tujuan');
		$this->db->from('suratpernyataan');
		$this->db->join('cpmi', 'suratpernyataan.id_cpmi = cpmi.id_cpmi');
		$this->db->where('suratpernyataan.id_surat', $id);
		return $this->db->get()->row_array();
	}

	public function insertSurat($data)
	{
		return $this->db->insert('suratpernyataan', $data);
	}

	public function updateSurat($id, $data)
	{
		$this->db->where('id_surat', $id);
		return $this->db->update('suratpernyataan', $data);
	}

	public function deleteSurat($id)
	{
		return $this->db->delete('suratpernyataan', ['id_surat' => $id]);
	}

	public function getAllCpmi()
	{
		return $this->db->get('cpmi')->result_array();
	}

	public function getSuratWithCpmi($id_cpmi)
	{
		$this->db->select('
            suratpernyataan.*, 
            cpmi.nama_cpmi, 
            cpmi.nik,  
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
            cpmi.hubungan_keluarga,
            cpmi.negara_tujuan,
			kelurahan.kelurahan,
			kecamatan.kecamatan,
			jabatan.jabatan,
        ');
		$this->db->from('suratpernyataan');
		$this->db->join('cpmi', 'cpmi.id_cpmi = suratpernyataan.id_cpmi', 'left');
		$this->db->join('kelurahan', 'cpmi.kelurahan_id = kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'cpmi.kecamatan_id = kecamatan.id_kecamatan', 'left');
		$this->db->join('jabatan', 'cpmi.jabatan_id = jabatan.id_jabatan', 'left');
		$this->db->where('suratpernyataan.id_surat', $id_cpmi);


		$query = $this->db->get();
		return $query->row_array(); // Mengembalikan satu baris data sebagai array
	}





}
?>