<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class COPO extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('Auth_model');
    $this->load->model('COPO_New_model', 'CM');
    $this->load->model('General_model', 'GM');
		if($this->Auth_model->is_logged_in('staff')) {
		    if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin') && !$this->Auth_model->is_auth_user('tadmin') && !$this->Auth_model->is_auth_user('clerk') && !$this->Auth_model->is_auth_user('hod') && !$this->Auth_model->is_auth_user('staff')) {
				//print_r($this->session);
				echo $this->load->view('404', '', TRUE);
				die();
			}
		} else {
			redirect('login');
		}
	}
  public function index(){
    $this->copo_attainment();
  }
  public function copo_attainment()
  {
      $this->load->view('staff/copo_attainment');
  }

}

?>
