<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bantuan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
	}

	public function index()
	{
		$data['title'] = 'Bantuan & Panduan Penggunaan';
		$this->load->view('templates/header', $data);
		$this->load->view('bantuan/index', $data);
		$this->load->view('templates/footer');
	}

	public function pemohon()
	{
		$data['title'] = 'Panduan Pemohon SKCK';
		$this->load->view('templates/header', $data);
		$this->load->view('bantuan/pemohon', $data);
		$this->load->view('templates/footer');
	}

	public function petugas()
	{
		$data['title'] = 'Panduan Petugas';
		$this->load->view('templates/header', $data);
		$this->load->view('bantuan/petugas', $data);
		$this->load->view('templates/footer');
	}

	public function faq()
	{
		$data['title'] = 'FAQ - Pertanyaan Umum';
		$this->load->view('templates/header', $data);
		$this->load->view('bantuan/faq', $data);
		$this->load->view('templates/footer');
	}
}
