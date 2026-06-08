<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Home extends CI_Controller {
	public function __construct() {
		parent::__construct();
        $this->load->model('General_model','GM');
	}
	public function index(){
	   $this->load->view('index');
	 }
	public function people(){
	   $this->load->view('people');
	 }
	 public function contact(){
	   $this->load->view('contact');
	 }
}
?>
