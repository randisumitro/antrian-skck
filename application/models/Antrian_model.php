<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Antrian_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function generate_no_antrian()
	{
		$today = date('Y-m-d');
		$prefix = 'A' . date('d');

		$this->db->where('tanggal', $today);
		$count = $this->db->count_all_results('antrian');

		$no_urut = $count + 1;
		return $prefix . str_pad($no_urut, 3, '0', STR_PAD_LEFT);
	}

	public function insert_antrian($data)
	{
		return $this->db->insert('antrian', $data);
	}

	public function get_antrian_by_no($no_antrian)
	{
		$this->db->where('no_antrian', $no_antrian);
		$query = $this->db->get('antrian');
		return $query->row();
	}

	public function get_antrian_terakhir_hari_ini()
	{
		$this->db->where('tanggal', date('Y-m-d'));
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get('antrian');
		return $query->row();
	}

	public function get_antrian_menunggu($limit = 10)
	{
		$this->db->where('tanggal', date('Y-m-d'));
		$this->db->where('status', 'menunggu');
		$this->db->order_by('id', 'ASC');
		$this->db->limit($limit);
		$query = $this->db->get('antrian');
		return $query->result();
	}

	public function get_antrian_dipanggil($limit = 5)
	{
		$this->db->where('tanggal', date('Y-m-d'));
		$this->db->where('status', 'dipanggil');
		$this->db->order_by('waktu_panggil', 'DESC');
		$this->db->limit($limit);
		$query = $this->db->get('antrian');
		return $query->result();
	}

	public function get_antrian_dipanggil_today()
	{
		$this->db->where('tanggal', date('Y-m-d'));
		$this->db->where('status', 'dipanggil');
		$this->db->order_by('waktu_panggil', 'DESC');
		$query = $this->db->get('antrian');
		return $query->result();
	}

	public function get_antrian_selesai_today()
	{
		$this->db->where('tanggal', date('Y-m-d'));
		$this->db->where('status', 'selesai');
		$this->db->order_by('waktu_selesai', 'DESC');
		$query = $this->db->get('antrian');
		return $query->result();
	}

	public function get_next_antrian()
	{
		$this->db->where('tanggal', date('Y-m-d'));
		$this->db->where('status', 'menunggu');
		$this->db->order_by('id', 'ASC');
		$this->db->limit(1);
		$query = $this->db->get('antrian');
		return $query->row();
	}

	public function update_status($id, $status, $loket = null)
	{
		$data = array('status' => $status);

		if ($status == 'dipanggil') {
			$data['waktu_panggil'] = date('Y-m-d H:i:s');
			$data['loket'] = $loket;
		} elseif ($status == 'selesai') {
			$data['waktu_selesai'] = date('Y-m-d H:i:s');
		}

		$this->db->where('id', $id);
		return $this->db->update('antrian', $data);
	}

	public function get_statistik_harian($tanggal = null)
	{
		if (!$tanggal) {
			$tanggal = date('Y-m-d');
		}

		$this->db->where('tanggal', $tanggal);
		$total = $this->db->count_all_results('antrian');

		$this->db->where('tanggal', $tanggal);
		$this->db->where('status', 'menunggu');
		$menunggu = $this->db->count_all_results('antrian');

		$this->db->where('tanggal', $tanggal);
		$this->db->where('status', 'dipanggil');
		$dipanggil = $this->db->count_all_results('antrian');

		$this->db->where('tanggal', $tanggal);
		$this->db->where('status', 'selesai');
		$selesai = $this->db->count_all_results('antrian');

		$this->db->where('tanggal', $tanggal);
		$this->db->where('status', 'batal');
		$batal = $this->db->count_all_results('antrian');

		return array(
			'total' => $total,
			'menunggu' => $menunggu,
			'dipanggil' => $dipanggil,
			'selesai' => $selesai,
			'batal' => $batal
		);
	}

	public function get_laporan_range($tanggal_awal, $tanggal_akhir)
	{
		$laporan = [];
		$current = strtotime($tanggal_awal);
		$end = strtotime($tanggal_akhir);

		while ($current <= $end) {
			$tanggal = date('Y-m-d', $current);
			$statistik = $this->get_statistik_harian($tanggal);
			$statistik['tanggal'] = $tanggal;
			$laporan[] = $statistik;
			$current = strtotime('+1 day', $current);
		}

		return $laporan;
	}

	public function get_laporan_detil($tanggal_awal, $tanggal_akhir)
	{
		$this->db->where('tanggal >=', $tanggal_awal);
		$this->db->where('tanggal <=', $tanggal_akhir);
		$this->db->order_by('tanggal', 'DESC');
		$this->db->order_by('waktu_daftar', 'DESC');
		$query = $this->db->get('antrian');
		return $query->result();
	}
}
