<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
Class Vote extends CI_Controller
{
	public function __construct() {
		parent::__construct();
		 $this->load->model('Vote_model','VM');
    }
		public function index()
		{
			$this->load->view('vote/vote');
		}

}
?>
