<?php
class Laporan_model extends CI_Model
{

	public function getAllCpmi($keyword = null, $bulan = null, $tahun = null)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, kelurahan.kelurahan AS kelurahan, kecamatan.kecamatan AS kecamatan, jabatan.jabatan AS jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = cpmi.kelurahan_id', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = cpmi.kecamatan_id', 'left');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('status_pengesahan', 'Disahkan');

		if (!empty($keyword)) {
			$this->db->group_start();
			$this->db->like('cpmi.nama_cpmi', $keyword);
			$this->db->or_like('cpmi.nik', $keyword);
			$this->db->or_like('p3mi.nama_p3mi', $keyword);
			$this->db->or_like('jabatan.jabatan', $keyword);
			$this->db->group_end();
		}

		if (!empty($bulan) && !empty($tahun)) {
			$this->db->where('MONTH(cpmi.created_at)', $bulan);
			$this->db->where('YEAR(cpmi.created_at)', $tahun);
		}

		$this->db->order_by('cpmi.created_at', 'DESC');
		return $this->db->get()->result_array();
	}

	public function getLaporanPerBulan($bulan, $tahun)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->where('status_pengesahan', 'Disahkan');

		if ($bulan && $tahun) {
			$this->db->where('MONTH(cpmi.created_at)', $bulan);
			$this->db->where('YEAR(cpmi.created_at)', $tahun);
		}

		return $this->db->get()->result_array();
	}

	public function countAllCpmi($keyword = null, $bulan = null, $tahun = null, $negara = null, $pekerjaan = null)
	{
		$this->db->from('cpmi');
		$this->db->where('status_pengesahan', 'Disahkan');

		if (!empty($keyword)) {
			$this->db->group_start();
			$this->db->like('nama_cpmi', $keyword);
			$this->db->or_like('nik', $keyword);
			$this->db->or_like('negara_tujuan', $keyword);
			$this->db->or_like('status', $keyword);
			$this->db->or_like('pendidikan_terakhir', $keyword);
			$this->db->or_like('kecamatan', $keyword);
			$this->db->or_like('jenis_pekerjaan', $keyword);
			$this->db->or_like('nama_p3mi', $keyword);
			$this->db->group_end();
		}

		return $this->db->count_all_results();
	}


	public function getPagedCpmi($limit, $start, $keyword = null, $bulan = null, $tahun = null, $negara = null, $pekerjaan = null)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, kecamatan.kecamatan, kelurahan.kelurahan, jabatan.jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('kecamatan', 'kecamatan.id_kecamatan = cpmi.kecamatan_id');
		$this->db->join('kelurahan', 'kelurahan.id_kelurahan = cpmi.kelurahan_id');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id');
		$this->db->where('status_pengesahan', 'Disahkan');

		if (!empty($keyword)) {
			$this->db->group_start();
			$this->db->like('nama_cpmi', $keyword);
			$this->db->or_like('nik', $keyword);
			$this->db->or_like('negara_tujuan', $keyword);
			$this->db->or_like('status', $keyword);
			$this->db->or_like('pendidikan_terakhir', $keyword);
			$this->db->or_like('kecamatan', $keyword);
			$this->db->or_like('jenis_pekerjaan', $keyword);
			$this->db->or_like('p3mi.nama_p3mi', $keyword);
			$this->db->group_end();
		}

		$this->db->order_by('cpmi.created_at', 'DESC');
		$this->db->limit($limit, $start);

		return $this->db->get()->result_array();
	}

	public function filterByJenisKelamin($jk)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, jabatan.jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('cpmi.jk', $jk);
		$this->db->where('status_pengesahan', 'Disahkan');
		return $this->db->get()->result_array();
	}

	public function filterByJabatan($id_jabatan)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, jabatan.jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('cpmi.jabatan_id', $id_jabatan);
		$this->db->where('status_pengesahan', 'Disahkan');
		return $this->db->get()->result_array();
	}

	public function filterByNegaraTujuan($negara)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, jabatan.jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('cpmi.negara_tujuan', $negara);
		$this->db->where('status_pengesahan', 'Disahkan');
		return $this->db->get()->result_array();
	}

	public function filterByKecamatan($kecamatan_id)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, jabatan.jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('cpmi.kecamatan_id', $kecamatan_id);
		$this->db->where('status_pengesahan', 'Disahkan');
		return $this->db->get()->result_array();
	}

	public function filterByPendidikan($pendidikan)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, jabatan.jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('cpmi.pendidikan_terakhir', $pendidikan);
		$this->db->where('status_pengesahan', 'Disahkan');
		return $this->db->get()->result_array();
	}

	public function getNegaraTujuanList()
	{
		$this->db->distinct();
		$this->db->select('negara_tujuan');
		$this->db->from('cpmi');
		return $this->db->get()->result_array();
	}

	public function getLaporanByNIK($nik)
	{
		$this->db->select("cpmi.*, p3mi.nama_p3mi, jabatan.jabatan");
		$this->db->from('cpmi');
		$this->db->join('p3mi', 'p3mi.id_p3mi = cpmi.id_p3mi', 'left');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('cpmi.nik', $nik);
		$this->db->where('status_pengesahan', 'Disahkan');
		return $this->db->get()->result_array();
	}

	public function countByPendidikan($pendidikan, $tahun)
	{
		return $this->db->where('pendidikan_terakhir', $pendidikan)
			->where('YEAR(created_at)', $tahun)
			->where('status_pengesahan', 'Disahkan')
			->count_all_results('cpmi');
	}

	public function countByGender($gender, $tahun)
	{
		return $this->db->where('jk', $gender)
			->where('YEAR(created_at)', $tahun)
			->where('status_pengesahan', 'Disahkan')
			->count_all_results('cpmi');
	}

	public function countTotal($tahun)
	{
		return $this->db->where('YEAR(created_at)', $tahun)
			->where('status_pengesahan', 'Disahkan')
			->count_all_results('cpmi');
	}

	public function getNegaraTujuan($tahun)
	{
		return $this->db->select('negara_tujuan, COUNT(*) as total')
			->where('YEAR(created_at)', $tahun)
			->where('status_pengesahan', 'Disahkan')
			->group_by('negara_tujuan')
			->order_by('total', 'DESC')
			->get('cpmi')
			->result_array();
	}

	public function getKecamatan($tahun)
	{
		return $this->db->select('kecamatan.kecamatan as kecamatan, COUNT(cpmi.id_cpmi) as total')
			->from('cpmi')
			->join('kecamatan', 'kecamatan.id_kecamatan = cpmi.kecamatan_id')
			->where('YEAR(cpmi.created_at)', $tahun)
			->where('status_pengesahan', 'Disahkan')
			->group_by('cpmi.kecamatan_id')
			->order_by('total', 'DESC')
			->get()
			->result_array();
	}

	public function getJabatan($tahun)
	{
		return $this->db->select('jabatan.jabatan as jabatan, COUNT(cpmi.id_cpmi) as total')
			->from('cpmi')
			->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id')
			->where('YEAR(cpmi.created_at)', $tahun)
			->where('status_pengesahan', 'Disahkan')
			->group_by('cpmi.jabatan_id')
			->order_by('total', 'DESC')
			->get()
			->result_array();
	}

	public function getRekapBulanan($tahun)
	{
		$this->db->select("
		    MONTH(cpmi.created_at) as bulan,
		    COUNT(*) as total,
		    SUM(CASE WHEN jabatan.jabatan = 'nelayan' THEN 1 ELSE 0 END) as abk,
		    SUM(CASE WHEN jabatan.jabatan != 'nelayan' THEN 1 ELSE 0 END) as non_abk
		");
		$this->db->from('cpmi');
		$this->db->join('jabatan', 'jabatan.id_jabatan = cpmi.jabatan_id', 'left');
		$this->db->where('YEAR(cpmi.created_at)', $tahun);
		$this->db->where('status_pengesahan', 'Disahkan');
		$this->db->group_by('MONTH(cpmi.created_at)');
		$this->db->order_by('bulan', 'ASC');
		return $this->db->get()->result_array();
	}
}