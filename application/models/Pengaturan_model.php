<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get()
	{
		$query = $this->db->get('pengaturan');
		if ($query->num_rows() > 0) {
			return $query->row();
		}
		// Return default jika kosong
		return (object)[
			'nama_instansi' => 'Polres Simalungun',
			'alamat_instansi' => 'Jl. Sudirman No. 1',
			'jumlah_loket' => 3,
			'jam_buka' => '08:00:00',
			'jam_tutup' => '15:00:00',
			'prefix_antrian' => 'A'
		];
	}

	public function update($data)
	{
		// Cek apakah sudah ada data
		$query = $this->db->get('pengaturan');
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$this->db->where('id', $row->id);
			return $this->db->update('pengaturan', $data);
		} else {
			return $this->db->insert('pengaturan', $data);
		}
	}

	public function get_jumlah_loket()
	{
		$pengaturan = $this->get();
		return $pengaturan->jumlah_loket ?: 3;
	}

	public function get_prefix_antrian()
	{
		$pengaturan = $this->get();
		return $pengaturan->prefix_antrian ?: 'A';
	}
}
