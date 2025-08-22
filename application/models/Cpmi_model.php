<?php
class Cpmi_model extends CI_Model
{
	public function getAllCpmi()
	{
		$this->db->select('cpmi.*, kelurahan.kelurahan AS nama_kelurahan, kecamatan.kecamatan AS nama_kecamatan');
		$this->db->from('cpmi');
		$this->db->join('kelurahan', 'cpmi.kelurahan_id = kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'cpmi.kecamatan_id = kecamatan.id_kecamatan', 'left');
		return $this->db->get()->result_array();
	}

	public function getAllCpmiAsObject()
	{
		return $this->db->get('cpmi')->result();
	}

	public function tambahCpmi($data)
	{
		if ($this->db->get_where('cpmi', ['nik' => $data['nik']])->num_rows() > 0) {
			return false;
		}
		$this->db->insert('cpmi', $data);
		return $this->db->insert_id();
	}

	public function getCpmiById($id)
	{
		return $this->db->get_where('cpmi', ['id_cpmi' => $id])->row_array();
	}

	public function updateCpmi($id, $data)
	{
		$this->db->where('id_cpmi', $id);
		return $this->db->update('cpmi', $data) ? true : false;
	}

	public function hapusCpmi($id)
	{
		return $this->db->delete('cpmi', ['id_cpmi' => $id]) ? true : false;
	}

	public function countAllCpmi($keyword = null)
	{
		if (!empty($keyword)) {
			$this->db->group_start();
			$this->db->like('nama_cpmi', $keyword);
			$this->db->or_like('nik', $keyword);
			$this->db->or_like('negara_tujuan', $keyword);
			$this->db->or_like('status_checklist', $keyword);
			$this->db->or_where('LOWER(status)', strtolower($keyword));
			$this->db->group_end();
		}

		$query = $this->db->get('cpmi');

		return $query->num_rows();
	}

	public function getCpmiStatusBelum()
	{
		return $this->db->get_where('cpmi', ['status' => 'Sudah'])->result_array();
	}


	public function getPagedCpmi($limit, $start, $keyword = null)
	{
		$this->db->limit($limit, $start);
		if (!empty($keyword)) {
			$this->db->group_start();
			$this->db->like('cpmi.nama_cpmi', $keyword);
			$this->db->or_like('cpmi.nik', $keyword);
			$this->db->or_like('cpmi.negara_tujuan', $keyword);
			$this->db->or_like('cpmi.status_checklist', $keyword);
			$this->db->or_like('cpmi.status', $keyword);
			$this->db->group_end();
		}
		$this->db->select('cpmi.*, kelurahan.kelurahan AS nama_kelurahan, kecamatan.kecamatan AS nama_kecamatan, cpmi_berkas.id AS id_berkas, cpmi_berkas.catatan AS catatan,jabatan.jabatan');
		$this->db->from('cpmi');
		$this->db->join('kelurahan', 'cpmi.kelurahan_id = kelurahan.id_kelurahan', 'left');
		$this->db->join('kecamatan', 'cpmi.kecamatan_id = kecamatan.id_kecamatan', 'left');
		$this->db->join('cpmi_berkas', 'cpmi.id_cpmi = cpmi_berkas.id_cpmi', 'left');
		$this->db->join('jabatan', 'cpmi.jabatan_id = jabatan.id_jabatan', 'left');
		return $this->db->get()->result_array();
	}

	public function getRecentCpmi()
	{
		$this->db->order_by('created_at', 'DESC');
		return $this->db->get('cpmi', 5)->result_array();
	}

	public function updateChecklist($id, $status)
	{
		return $this->db->update('cpmi', ['status_checklist' => $status], ['id_cpmi' => $id]) ? true : false;
	}

	public function getChecklistStatus($id)
	{
		return $this->db->select('status_checklist')->get_where('cpmi', ['id_cpmi' => $id])->row_array();
	}

	public function getKelurahanList()
	{
		return $this->db->get('kelurahan')->result_array();
	}

	public function getJabatanList()
	{
		return $this->db->get('jabatan')->result_array();
	}

	public function getKecamatanList()
	{
		return $this->db->get('kecamatan')->result_array();
	}

	public function getAgamaList()
	{
		return ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
	}

	public function getStatusPernikahanList()
	{
		return ['Belum Menikah', 'Menikah', 'Cerai Hidup', 'Cerai Mati'];
	}

	public function getById($id_cpmi)
	{
		return $this->db->get_where('cpmi', ['id_cpmi' => $id_cpmi])->row_array();
	}

	public function getHubunganKeluarga()
	{
		return ['Suami', 'Istri', 'Anak', 'Orang Tua', 'Adik', 'Kakak', 'Lainnya'];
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
            cpmi.kelurahan, 
            cpmi.kecamatan, 
            cpmi.agama, 
            cpmi.status_pernikahan, 
            cpmi.pekerjaan, 
            cpmi.no_tlp, 
            cpmi.no_tlp_keluarga, 
            cpmi.jenis_pekerjaan, 
            cpmi.pendidikan_terakhir, 
            cpmi.hubungan_keluarga,
            cpmi.negara_tujuan
        ');
		$this->db->from('suratpernyataan');
		$this->db->join('cpmi', 'cpmi.id_cpmi = suratpernyataan.id_cpmi', 'left');
		$this->db->where('suratpernyataan.id_surat', $id_cpmi);
		return $this->db->get()->row_array();
	}

	public function updateVerifikasi($id_cpmi, $data)
	{
		$this->db->where('id_cpmi', $id_cpmi);
		return $this->db->update('cpmi', $data);
	}

	public function updatePengesahan($id_cpmi, $data)
	{
		$this->db->where('id_cpmi', $id_cpmi);
		return $this->db->update('cpmi', $data);
	}

	public function getPendidikanTerakhir()
	{
		return ['SD', 'SMP', 'SMA/SMK', 'Diploma', 'Sarjana'];
	}

	public function tambahBerkasCpmi($data)
	{
		return $this->db->insert('cpmi_berkas', $data);
	}

	public function getBerkasCpmi($id_cpmi)
	{
		return $this->db->get_where('cpmi_berkas', ['id_cpmi' => $id_cpmi])->row_array();
	}

	public function updateBerkasCpmi($id_cpmi, $data)
	{
		$this->db->where('id_cpmi', $id_cpmi);
		return $this->db->update('cpmi_berkas', $data);
	}

	public function hapusBerkasCpmi($id_cpmi)
	{
		return $this->db->delete('cpmi_berkas', ['id_cpmi' => $id_cpmi]);
	}

	public function updateStatusChecklist($id_cpmi, $status_checklist)
	{
		$this->db->where('id_cpmi', $id_cpmi);
		return $this->db->update('cpmi', ['status_checklist' => $status_checklist]);
	}
}