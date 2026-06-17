<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Antrian_model');
		$this->load->model('Pengguna_model');
		$this->load->model('Pengaturan_model');
		$this->load->helper(['url', 'form']);
		$this->load->library(['session', 'form_validation']);
		
		// Cek login dan level admin
		if (!$this->session->userdata('logged_in')) {
			redirect('petugas/login');
		}
		
		if ($this->session->userdata('level') !== 'admin') {
			$this->session->set_flashdata('error', 'Akses ditolak. Hanya admin yang boleh mengakses.');
			redirect('petugas/dashboard');
		}
	}

	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Dashboard Admin';
		
		// Statistik hari ini
		$data['statistik_hari_ini'] = $this->Antrian_model->get_statistik_harian();
		
		// Statistik 7 hari terakhir
		$data['statistik_mingguan'] = $this->get_statistik_mingguan();
		
		// Total petugas
		$data['total_petugas'] = count($this->Pengguna_model->get_all());
		
		// Antrian terbaru
		$data['antrian_terbaru'] = $this->Antrian_model->get_antrian_menunggu(10);
		
		// Rata-rata waktu pelayanan
		$data['rata_rata_waktu'] = $this->get_rata_rata_waktu_pelayanan();
		
		$this->load->view('templates/header', $data);
		$this->load->view('admin/dashboard', $data);
		$this->load->view('templates/footer');
	}

	public function pengguna()
	{
		$data['title'] = 'Manajemen Pengguna';
		$data['pengguna'] = $this->Pengguna_model->get_all();
		
		$this->load->view('templates/header', $data);
		$this->load->view('admin/pengguna', $data);
		$this->load->view('templates/footer');
	}

	public function tambah_pengguna()
	{
		$data['title'] = 'Tambah Pengguna';
		
		$this->form_validation->set_rules('username', 'Username', 'required|is_unique[pengguna.username]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
		$this->form_validation->set_rules('level', 'Level', 'required');
		
		if ($this->form_validation->run() === FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('admin/form_pengguna', $data);
			$this->load->view('templates/footer');
		} else {
			$data_insert = [
				'username' => $this->input->post('username'),
				'password' => md5($this->input->post('password')),
				'nama_lengkap' => $this->input->post('nama_lengkap'),
				'level' => $this->input->post('level'),
				'loket' => $this->input->post('loket'),
				'status' => 'aktif'
			];
			
			$this->Pengguna_model->insert($data_insert);
			$this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan');
			redirect('admin/pengguna');
		}
	}

	public function edit_pengguna($id)
	{
		$data['title'] = 'Edit Pengguna';
		$data['user'] = $this->Pengguna_model->get_by_id($id);
		
		if (!$data['user']) {
			show_404();
		}
		
		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
		$this->form_validation->set_rules('level', 'Level', 'required');
		
		if ($this->form_validation->run() === FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('admin/form_pengguna_edit', $data);
			$this->load->view('templates/footer');
		} else {
			$data_update = [
				'nama_lengkap' => $this->input->post('nama_lengkap'),
				'level' => $this->input->post('level'),
				'loket' => $this->input->post('loket'),
				'status' => $this->input->post('status')
			];
			
			// Update password jika diisi
			if ($this->input->post('password')) {
				$data_update['password'] = md5($this->input->post('password'));
			}
			
			$this->Pengguna_model->update($id, $data_update);
			$this->session->set_flashdata('success', 'Pengguna berhasil diupdate');
			redirect('admin/pengguna');
		}
	}

	public function hapus_pengguna($id)
	{
		// Cek jangan hapus diri sendiri
		if ($id == $this->session->userdata('user_id')) {
			$this->session->set_flashdata('error', 'Tidak dapat menghapus akun sendiri');
			redirect('admin/pengguna');
		}
		
		$this->Pengguna_model->delete($id);
		$this->session->set_flashdata('success', 'Pengguna berhasil dihapus');
		redirect('admin/pengguna');
	}

	public function pengaturan()
	{
		$data['title'] = 'Pengaturan Sistem';
		$data['pengaturan'] = $this->Pengaturan_model->get();
		
		$this->form_validation->set_rules('nama_instansi', 'Nama Instansi', 'required');
		$this->form_validation->set_rules('jumlah_loket', 'Jumlah Loket', 'required|numeric');
		
		if ($this->form_validation->run() === FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('admin/pengaturan', $data);
			$this->load->view('templates/footer');
		} else {
			$data_update = [
				'nama_instansi' => $this->input->post('nama_instansi'),
				'alamat_instansi' => $this->input->post('alamat_instansi'),
				'jumlah_loket' => $this->input->post('jumlah_loket'),
				'jam_buka' => $this->input->post('jam_buka'),
				'jam_tutup' => $this->input->post('jam_tutup'),
				'prefix_antrian' => $this->input->post('prefix_antrian')
			];
			
			$this->Pengaturan_model->update($data_update);
			$this->session->set_flashdata('success', 'Pengaturan berhasil disimpan');
			redirect('admin/pengaturan');
		}
	}

	public function laporan()
	{
		$data['title'] = 'Laporan Statistik';
		
		// Filter tanggal
		$tanggal_awal = $this->input->get('tanggal_awal') ?: date('Y-m-d', strtotime('-7 days'));
		$tanggal_akhir = $this->input->get('tanggal_akhir') ?: date('Y-m-d');
		
		$data['tanggal_awal'] = $tanggal_awal;
		$data['tanggal_akhir'] = $tanggal_akhir;
		$data['laporan_harian'] = $this->Antrian_model->get_laporan_range($tanggal_awal, $tanggal_akhir);
		
		$this->load->view('templates/header', $data);
		$this->load->view('admin/laporan', $data);
		$this->load->view('templates/footer');
	}

	public function export_excel()
	{
		$tanggal_awal = $this->input->get('tanggal_awal') ?: date('Y-m-d', strtotime('-7 days'));
		$tanggal_akhir = $this->input->get('tanggal_akhir') ?: date('Y-m-d');
		
		$data['laporan'] = $this->Antrian_model->get_laporan_detil($tanggal_awal, $tanggal_akhir);
		$data['tanggal_awal'] = $tanggal_awal;
		$data['tanggal_akhir'] = $tanggal_akhir;
		
		$this->load->view('admin/export_excel', $data);
	}

	private function get_statistik_mingguan()
	{
		$statistik = [];
		for ($i = 6; $i >= 0; $i--) {
			$tanggal = date('Y-m-d', strtotime("-$i days"));
			$statistik[] = [
				'tanggal' => $tanggal,
				'data' => $this->Antrian_model->get_statistik_harian($tanggal)
			];
		}
		return $statistik;
	}

	private function get_rata_rata_waktu_pelayanan()
	{
		$this->db->select('AVG(TIMESTAMPDIFF(MINUTE, waktu_panggil, waktu_selesai)) as rata_rata');
		$this->db->where('tanggal', date('Y-m-d'));
		$this->db->where('status', 'selesai');
		$this->db->where('waktu_panggil IS NOT NULL');
		$this->db->where('waktu_selesai IS NOT NULL');
		$query = $this->db->get('antrian');
		$result = $query->row();
		return round($result->rata_rata ?: 0, 1);
	}
}
