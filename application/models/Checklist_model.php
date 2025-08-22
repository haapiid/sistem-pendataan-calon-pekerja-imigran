<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checklist_model extends CI_Model
{

	public function getAll()
	{
		$this->db->select('checklist.*, cpmi.nama_cpmi, checklist.catatan,
            (ektp + fotocopi_kk + fotocopi_akte_lahir + fotocopi_surat_nikah + 
            fotocopy_sertifikat_kompetensi + surat_izin_keluarga + perjanjian_penempatan + surat_pernyataan_cpmi) as total');
		$this->db->join('cpmi', 'cpmi.id_cpmi = checklist.id_cpmi');
		return $this->db->get('checklist')->result();
	}

	public function update($id_cpmi, $data)
	{

		$this->db->where('id_cpmi', $id_cpmi);
		$this->db->update('cpmi_berkas', $data);
	}

	public function insert($data)
	{
		$this->db->insert('cpmi_berkas', $data);
	}

	public function getById($id_checklist)
	{
		return $this->db->get_where('checklist', ['id_checklist' => $id_checklist])->row_array();
	}

	public function simpan()
	{
		$data = $this->input->post();
		$this->db->insert('checklist', $data);
	}

	public function hapus($id)
	{
		$this->db->where('id_checklist', $id);
		$this->db->delete('checklist');
	}

	public function get_ber_by_cpmi($id_cpmi)
	{
		$this->db->select('*');
		$this->db->from('checklist');
		$this->db->where('id_cpmi', $id_cpmi);

		$query = $this->db->get();
		return $query->row();
	}

	public function getChecklistByCpmiId($id_cpmi)
	{
		return $this->db->get_where('checklist', ['id_cpmi' => $id_cpmi])->result_array();
	}

	public function get_by_cpmi($id_cpmi)
	{
		return $this->db->get_where('cpmi_berkas', ['id_cpmi' => $id_cpmi])->row_array();
	}

}
