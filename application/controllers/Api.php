<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Antrian_model');
		$this->load->model('Pengguna_model');
		$this->load->model('Pengaturan_model');
		$this->load->helper('url');
	}

	public function index()
	{
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode([
				'status' => 'success',
				'message' => 'API Antrian SKCK v1.0',
				'endpoints' => [
					'GET /api/info' => 'Informasi sistem',
					'GET /api/antrian/now' => 'Antrian saat ini',
					'GET /api/antrian/status/{no_antrian}' => 'Cek status antrian',
					'POST /api/antrian/ambil' => 'Ambil nomor antrian',
					'GET /api/statistik/harian' => 'Statistik hari ini'
				]
			]));
	}

	public function info()
	{
		$pengaturan = $this->Pengaturan_model->get();
		
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode([
				'status' => 'success',
				'data' => [
					'nama_instansi' => $pengaturan->nama_instansi,
					'alamat' => $pengaturan->alamat_instansi,
					'jam_operasional' => $pengaturan->jam_buka . ' - ' . $pengaturan->jam_tutup,
					'tanggal' => date('Y-m-d'),
					'jam' => date('H:i:s')
				]
			]));
	}

	public function antrian_now()
	{
		$menunggu = $this->Antrian_model->get_antrian_menunggu(50);
		$dipanggil = $this->Antrian_model->get_antrian_dipanggil(5);
		$selesai = $this->Antrian_model->get_antrian_selesai_today();
		$statistik = $this->Antrian_model->get_statistik_harian();

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode([
				'status' => 'success',
				'timestamp' => date('Y-m-d H:i:s'),
				'data' => [
					'statistik' => $statistik,
					'menunggu' => $menunggu,
					'dipanggil' => $dipanggil,
					'selesai' => $selesai
				]
			]));
	}

	public function cek_status($no_antrian = null)
	{
		if (!$no_antrian) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'message' => 'Nomor antrian diperlukan'
				]));
			return;
		}

		$antrian = $this->Antrian_model->get_antrian_by_no($no_antrian);

		if ($antrian) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'success',
					'data' => [
						'no_antrian' => $antrian->no_antrian,
						'nama' => $antrian->nama,
						'status' => $antrian->status,
						'loket' => $antrian->loket,
						'tanggal' => $antrian->tanggal,
						'waktu_daftar' => $antrian->waktu_daftar,
						'waktu_panggil' => $antrian->waktu_panggil,
						'waktu_selesai' => $antrian->waktu_selesai,
						'keperluan' => $antrian->keperluan
					]
				]));
		} else {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'message' => 'Antrian tidak ditemukan'
				]));
		}
	}

	public function ambil_antrian()
	{
	$this->load->helper('form');
		$this->load->library('form_validation');

		// Set rules
		$this->form_validation->set_rules('nik', 'NIK', 'required|exact_length[16]');
		$this->form_validation->set_rules('nama', 'Nama', 'required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'message' => validation_errors()
				]));
			return;
		}

		// Cek duplikasi NIK hari ini
		$nik = $this->input->post('nik');
		$this->db->where('nik', $nik);
		$this->db->where('tanggal', date('Y-m-d'));
		$cek = $this->db->get('antrian');
		
		if ($cek->num_rows() > 0) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'message' => 'NIK sudah mengambil antrian hari ini'
				]));
			return;
		}

		// Generate nomor antrian
		$no_antrian = $this->Antrian_model->generate_no_antrian();

		$data_insert = [
			'no_antrian' => $no_antrian,
			'nik' => $nik,
			'nama' => $this->input->post('nama'),
			'alamat' => $this->input->post('alamat'),
			'telepon' => $this->input->post('telepon'),
			'keperluan' => $this->input->post('keperluan') ?: 'Baru',
			'status' => 'menunggu',
			'tanggal' => date('Y-m-d')
		];

		if ($this->Antrian_model->insert_antrian($data_insert)) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'success',
					'message' => 'Antrian berhasil dibuat',
					'data' => [
						'no_antrian' => $no_antrian,
						'nik' => $data_insert['nik'],
						'nama' => $data_insert['nama'],
						'tanggal' => $data_insert['tanggal'],
						'status' => 'menunggu',
						'qr_url' => site_url('antrian/cek_status/' . urlencode($no_antrian))
					]
				]));
		} else {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'message' => 'Gagal membuat antrian'
				]));
		}
	}

	public function statistik_harian()
	{
		$tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
		$statistik = $this->Antrian_model->get_statistik_harian($tanggal);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode([
				'status' => 'success',
				'tanggal' => $tanggal,
				'data' => $statistik
			]));
	}
}
