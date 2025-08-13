<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('main_model');
		
	}
	
	public function index()
	{
		//menghitung kalkulator
		if(isset($_POST['hitung'])){
			$bil1 = $_POST['a'];
			$bil2 = $_POST['b'];
			$operasi = $_POST['operasi'];
			switch ($operasi) {
				case 'tambah':
					$hasil = $bil1+$bil2;
				break;
				case 'kurang':
					$hasil = $bil1-$bil2;
				break;
				case 'kali':
					$hasil = $bil1*$bil2;
				break;
				case 'bagi':
					$hasil = $bil1/$bil2;
				break;			
			}
			$data = array(
				"a"	=> $bil1,
				"b"	=> $bil2,
				'jenis'	=> $operasi,
				"total"	=> $hasil
			);
			$this->main_model->insert($data);
			$x['hasil']  = $hasil;
			$x['q']  = $this->main_model->getData();
			$this->load->view('welcome_message',$x);
		}else{
			$x['q']  = $this->main_model->getData();
			$x['hasil']  = 0;
			$this->load->view('welcome_message',$x);
		}
	}


	public function delete($id='')
	{
		$this->db->query("delete from hasil where id='$id'");
		redirect('welcome','refresh');
	}
}
