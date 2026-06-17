<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Antrian extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Antrian_model');
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
	}

	public function index()
	{
		$data['title'] = 'Antrian SKCK - Ambil Nomor';
		$data['antrian_terakhir'] = $this->Antrian_model->get_antrian_terakhir_hari_ini();
		$this->load->view('antrian/ambil', $data);
	}

	public function ambil()
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('nik', 'NIK', 'required|min_length[16]|max_length[16]');
		$this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'required');

		if ($this->form_validation->run() === FALSE)
		{
			$data['title'] = 'Ambil Nomor Antrian';
			$data['antrian_terakhir'] = $this->Antrian_model->get_antrian_terakhir_hari_ini();
			$this->load->view('antrian/ambil', $data);
		}
		else
		{
			$no_antrian = $this->Antrian_model->generate_no_antrian();

			$data_insert = array(
				'no_antrian' => $no_antrian,
				'nik' => $this->input->post('nik'),
				'nama' => $this->input->post('nama'),
				'alamat' => $this->input->post('alamat'),
				'telepon' => $this->input->post('telepon'),
				'keperluan' => $this->input->post('keperluan'),
				'status' => 'menunggu',
				'tanggal' => date('Y-m-d')
			);

			$this->Antrian_model->insert_antrian($data_insert);

			$data['title'] = 'Nomor Antrian Anda';
			$data['no_antrian'] = $no_antrian;
			$data['nama'] = $this->input->post('nama');
			$data['antrian'] = $this->Antrian_model->get_antrian_by_no($no_antrian);

			$this->load->view('antrian/cetak', $data);
		}
	}

	public function display()
	{
		$data['title'] = 'Display Antrian SKCK';
		$data['antrian_dipanggil'] = $this->Antrian_model->get_antrian_dipanggil();
		$data['antrian_menunggu'] = $this->Antrian_model->get_antrian_menunggu(10);
		$this->load->view('antrian/display', $data);
	}

	public function api_display()
	{
		header('Content-Type: application/json');
		$data = array(
			'dipanggil' => $this->Antrian_model->get_antrian_dipanggil(),
			'menunggu' => $this->Antrian_model->get_antrian_menunggu(10)
		);
		echo json_encode($data);
	}

	public function api_panggil()
	{
		header('Content-Type: application/json');

		$loket = $this->input->post('loket');
		if (!$loket) {
			echo json_encode(['success' => false, 'message' => 'Loket tidak valid']);
			return;
		}

		$antrian = $this->Antrian_model->get_next_antrian();

		if ($antrian) {
			$this->Antrian_model->update_status($antrian->id, 'dipanggil', $loket);
			echo json_encode([
				'success' => true,
				'antrian' => $antrian,
				'loket' => $loket
			]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Tidak ada antrian']);
		}
	}

	public function cek_status($no_antrian = null)
	{
		if (!$no_antrian) {
			$data['title'] = 'Cek Status Antrian';
			$data['antrian'] = null;
		} else {
			$data['title'] = 'Status Antrian ' . $no_antrian;
			$data['antrian'] = $this->Antrian_model->get_antrian_by_no(urldecode($no_antrian));
		}

		$this->load->view('antrian/cek_status', $data);
	}
}
