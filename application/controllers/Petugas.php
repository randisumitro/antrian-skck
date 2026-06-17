<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Antrian_model');
		$this->load->model('Pengguna_model');
		$this->load->helper('url');
		$this->load->library('session');

		// Jika belum login dan bukan di method login/logout, redirect ke login
		$method = $this->router->fetch_method();
		if (!$this->session->userdata('logged_in') && !in_array($method, ['login', 'logout'])) {
			redirect('petugas/login');
		}
	}

	public function login()
	{
		$this->load->helper('form');
		$this->load->library('form_validation');

		if ($this->input->post()) {
			$this->form_validation->set_rules('username', 'Username', 'required');
			$this->form_validation->set_rules('password', 'Password', 'required');

			if ($this->form_validation->run() === TRUE) {
				$username = $this->input->post('username');
				$password = md5($this->input->post('password'));

				$user = $this->Pengguna_model->login($username, $password);

				if ($user) {
					$this->session->set_userdata([
						'logged_in' => true,
						'user_id' => $user->id,
						'nama' => $user->nama_lengkap,
						'level' => $user->level,
						'loket' => $user->loket
					]);
					redirect('petugas/dashboard');
				} else {
					$data['error'] = 'Username atau password salah';
				}
			}
		}

		$data['title'] = 'Login Petugas';
		$this->load->view('petugas/login', $data);
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('petugas/login');
	}

	public function dashboard()
	{
		$data['title'] = 'Dashboard Petugas';
		$data['antrian_menunggu'] = $this->Antrian_model->get_antrian_menunggu(50);
		$data['antrian_dipanggil'] = $this->Antrian_model->get_antrian_dipanggil_today();
		$data['antrian_selesai'] = $this->Antrian_model->get_antrian_selesai_today();
		$this->load->view('petugas/dashboard', $data);
	}

	public function panggil($id)
	{
		$loket = $this->session->userdata('loket') ?: 1;
		$this->Antrian_model->update_status($id, 'dipanggil', $loket);
		redirect('petugas/dashboard');
	}

	public function selesai($id)
	{
		$this->Antrian_model->update_status($id, 'selesai', null);
		redirect('petugas/dashboard');
	}

	public function batal($id)
	{
		$this->Antrian_model->update_status($id, 'batal', null);
		redirect('petugas/dashboard');
	}
}
