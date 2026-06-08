<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Admin extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('Auth_model');
		if($this->Auth_model->is_logged_in('staff')) {
		    if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin') && !$this->Auth_model->is_auth_user('tadmin') && !$this->Auth_model->is_auth_user('clerk') && !$this->Auth_model->is_auth_user('hod') && !$this->Auth_model->is_auth_user('staff')) {
				//print_r($this->session);
				echo $this->load->view('404', '', TRUE);
				die();
			}
		} else {
			redirect('login');
		}
		$this->load->model('Admin_model', 'AM');
		$this->load->model('Staff_model', 'SM');
		$this->load->model('Result_Analysis_Model', 'RM');
		$this->load->model('General_model', 'GM');
		$this->load->model('Consolidated_Quotawise_Perforamance_Model', 'CM');
	}
public function internal_assessment(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	// $this->output->enable_profiler(TRUE);
	$this->load->view('admin/internal_assessment');

}
 
}
public function get_internal_assessment(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
	echo validation_errors();
	} else
	{
		$cycle=$this->input->post('cycle');
	$res=$this->AM->get_internal_assessment($cycle);
	  echo json_encode($res);
	}
}
// public function result_publish(){
// 	$this->load->view('admin/result_publish');
// }
public function regular_results(){
	//var_dump($this->session);
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
 	$this->load->view('admin/regular_results');
}
 }
// public function get_result_publish_details(){
// 	$res=$this->AM->get_result_publish_details();
// 	  echo json_encode($res);
// }
public function get_regular_results_menu(){
	$res=$this->AM->get_regular_results_menu();
	  echo json_encode($res);
}
public function revaluation_results(){
	//var_dump($this->session);
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
 	$this->load->view('admin/revaluation_results');
}
 }
 public function get_revaluation_results_menu(){
 	$res=$this->AM->get_revaluation_results_menu();
 	  echo json_encode($res);
 }
public function get_cat_publish_details(){
	 //$this->session->set_userdata('progress',76);
	$res=$this->AM->get_cat_publish_details();
	  echo json_encode($res);
}
// public function publish_final_internal_marks(){
// 		$this->session->set_userdata('progress', 0);
// 	$this->load->view('admin/final_internal_marks');
// }
public function get_final_internal_marks(){
	 //$this->session->set_userdata('progress',76);
	$res=$this->AM->get_final_internal_marks();
	  echo json_encode($res);
}
public function publish_final_internal_marks(){
$this->AM->set_progress($program=null,$batch=null,$section=null,'progress_final_internal_marks');
	$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
$this->form_validation->set_rules('status','status','trim|required|xss_clean');
$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
$this->load->view('admin/publish_final_internal_marks');
} else
{
	$cycle=$this->session->userdata('cycle');
$program = $this->input->post('program');
$batch = $this->input->post('batch');
$section=$this->input->post('section');
$status=$this->input->post('status');
$regulation=$this->input->post('regulation');
$this->AM->set_progress($program,$batch,$section,'progress_final_internal_marks');
	$res = $this->AM->publish_final_internal_marks($regulation,$program,$batch,$section,$status,$cycle);
//var_dump($res);
	echo json_encode($res);
}
}

public function academic_report(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
$this->form_validation->set_rules('status','status','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
$this->load->view('admin/academic_report');
} else
{
$cycle=$this->session->userdata('cycle');
$program = $this->input->post('program');
$batch = $this->input->post('batch');
$section=$this->input->post('section');
$status=$this->input->post('status');
$regulation=$this->input->post('regulation');
$res = $this->AM->academic_report($program,$batch,$section,$regulation,$status);
//var_dump($res);
	echo json_encode($res);
}
}
}
public function get_academic_report(){
	 //$this->session->set_userdata('progress',76);
	$res=$this->AM->get_academic_report();
	  echo json_encode($res);
}
public function internal_update(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
$this->form_validation->set_rules('cat','cat','trim|required|xss_clean');
$this->form_validation->set_rules('status','status','trim|required|xss_clean');
$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
$this->load->view('admin/internal_assessment');
} else
{
$program = $this->input->post('program');
$cat = $this->input->post('cat');
$status=$this->input->post('status');
$cycle=$this->input->post('cycle');
	$res = $this->AM->internal_update($program, $cat,$status,$cycle);
	echo json_encode($res);
}
}
}
public function publish_cat_marks(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
$this->AM->set_progress($program=null,$batch=null,$section=null,'progress_cat_marks');
$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
$this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
$this->form_validation->set_rules('cat','cat','trim|required|xss_clean');
$this->form_validation->set_rules('status','status','trim|required|xss_clean');
$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
 $this->load->view('admin/publish_cat_marks');
} else
{
$program = $this->input->post('program');
$batch   = $this->input->post('batch');
$section   = $this->input->post('section');
$cat = $this->input->post('cat');
$status=$this->input->post('status');
$regulation=$this->input->post('regulation');
$this->AM->set_progress($program,$batch,$section,'progress_cat_marks');
	$res = $this->AM->publish_cat_marks($regulation,$program,$batch,$section, $cat,$status);
	echo json_encode($res);
}
}
}
// public function get_progress(){
//
//  $progress=$this->session->userdata('progress');
//  $msg=$this->session->userdata('progress_msg');
// 	echo json_encode(array('progress'=>$progress,'msg'=>$msg));
// }
public function get_progress(){
		$program = $this->input->post('program');
		$batch   = $this->input->post('batch');
		$section   = $this->input->post('section');
		$tab = $this->input->post('tab');
	  $res= $this->AM->get_progress($program,$batch,$section,$tab);
	 	echo json_encode($res);
}
public function get_progress_2(){
	$res= $this->AM->get_progress_2();
	echo json_encode($res);
}
public function regular_result_publish(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->AM->set_progress($program=null,$batch=null,$section=null,'progress_regular_results');
	$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
$this->form_validation->set_rules('type','Type','trim|required|xss_clean');
$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
$this->form_validation->set_rules('option','Option','trim|required|xss_clean');
$this->form_validation->set_rules('sem[]','Semesters','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
$this->load->view('admin/regular_results');
} else
{
	$cycle=$this->session->userdata('cycle');
$program = $this->input->post('program');
$batch = $this->input->post('batch');
$section=$this->input->post('section');
$status=$this->input->post('status');
$type=$this->input->post('type');
$option=$this->input->post('option');
$sem=$this->input->post('sem[]');
//var_dump($this->input->post());

if($type=='pdf'){
		$res = $this->AM->regular_results_pdf($program,$batch,$section,$sem,$status,$cycle,$option);
}else if($type=='result'){
	$this->AM->set_progress($program,$batch,$section,'progress_regular_results');
		$res = $this->AM->regular_results_publish($program,$batch,$section,$sem,$status,$cycle,$option);
}
//var_dump($res);
	echo json_encode($res);
}
}
}
public function revaluation_results_publish(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->AM->set_progress($program=null,$batch=null,$section=null,'progress_revaluation_results');
	$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
$this->form_validation->set_rules('type','Type','trim|required|xss_clean');
$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
$this->form_validation->set_rules('option','Option','trim|required|xss_clean');
$this->form_validation->set_rules('sem[]','Semesters','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
$this->load->view('admin/revaluation_results');
} else
{
	$cycle=$this->session->userdata('cycle');
$program = $this->input->post('program');
$batch = $this->input->post('batch');
$section=$this->input->post('section');
$status=$this->input->post('status');
$type=$this->input->post('type');
$option=$this->input->post('option');
$sem=$this->input->post('sem[]');
if($type=='pdf'){
		$res = $this->AM->revaluation_results_pdf($program,$batch,$section,$sem,$status,$cycle,$option);
}else if($type=='result'){
		$this->AM->set_progress($program,$batch,$section,'progress_revaluation_results');
		$res = $this->AM->revaluation_results_publish($program,$batch,$section,$sem,$status,$cycle,$option);
}
//var_dump($res);
	echo json_encode($res);
}
}
}
public function ko(){
	$res = $this->AM->get_send_result_pdf('2022-11-01',3122211001033);
}
// public function result_publish_update(){
// 	$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
// $this->form_validation->set_rules('valuation','valuation','trim|required|xss_clean');
// $this->form_validation->set_rules('status','status','trim|required|xss_clean');
// if ($this->form_validation->run() == FALSE) {
// $this->load->view('admin/result_publish');
// } else
// {
// $program = $this->input->post('program');
// $valuation = $this->input->post('valuation');
// $status=$this->input->post('status');
// 	$res = $this->AM->result_publish_update($program, $valuation,$status);
// 	echo json_encode($res);
// }
// }
public function lock_unlock_cat_1(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_cat_1');
}
}
public function lock_unlock_cat_2(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_cat_2');
}
}
public function lock_unlock_cat_3(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_cat_3');
}
}
public function lock_unlock_cat_4(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_cat_4');
}
}
public function  get_lock_unlock_cat(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('cat','CAT','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$cat=$this->input->post('cat');
		$res=$this->AM->get_lock_unlock_cat($cycle,$cat);
	//	$res=$this->AM->get_lock_unlock_cat($cycle);
		echo json_encode($res);
	}
}
public function lock_unlock_sat(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_sat');
}
}
public function  get_lock_unlock_sat(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_lock_unlock_sat($cycle);
		echo json_encode($res);
	}
}
public function lock_unlock_assignment_1(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_assignment_1');
}
}
public function lock_unlock_assignment_2(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_assignment_2');
}
}
public function lock_unlock_assignment_3(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_assignment_3');
}
}
public function  get_lock_unlock_assignment(){
	$this->form_validation->set_rules('ass','Assignment','trim|required|xss_clean');
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				$ass=$this->input->post('ass');
				$cycle=$this->input->post('cycle');
				$res=$this->AM->get_lock_unlock_assignment($cycle,$ass);
				echo json_encode($res);
			}
}
public function lock_unlock_esemlab(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_esemlab');
}
}
public function  get_lock_unlock_esemlab(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_lock_unlock_esemlab($cycle);
		echo json_encode($res);
	}
}
public function lock_unlock_arrear_esemlab(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_arrear_esemlab');
}
}
public function  get_lock_unlock_arrear_esemlab(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM-> get_lock_unlock_arrear_esemlab($cycle);
		echo json_encode($res);
	}
}
public function  get_lock_unlock_project_lab_internals(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_lock_unlock_project_lab_internals($cycle);
		echo json_encode($res);
	}
}
public function lock_unlock_project_lab(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lock_unlock_project_lab');
}
}
public function  get_lock_unlock_project_lab(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_lock_unlock_project_lab($cycle);
		echo json_encode($res);
	}
}
public function cat_pending_1(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
//	$this->session->set_userdata('progress', 0);
	$this->load->view('admin/cat_pending_1');
}
}
public function cat_pending_2(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
//	$this->session->set_userdata('progress', 0);
	$this->load->view('admin/cat_pending_2');
}
}
public function cat_pending_3(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
///	$this->session->set_userdata('progress', 0);
	$this->load->view('admin/cat_pending_3');
}
}
public function cat_pending_4(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	//$this->session->set_userdata('progress', 0);
	$this->load->view('admin/cat_pending_4');
}
}
public function  get_pending_cat_entries(){
	$this->form_validation->set_rules('cat','CAT','trim|required|xss_clean');
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	//$this->session->set_userdata('progress', 0);
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	} else
	{
		$cat=$this->input->post('cat');
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_pending_cat_entries($cycle,$cat);
		echo json_encode($res);
	}
}
public function sat_pending(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/sat_pending');
}
}
public function  get_pending_sat_entries(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_pending_sat_entries($cycle);
		echo json_encode($res);
	}
}
public function assignment_pending_1(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/assignment_pending_1');
}
}
public function assignment_pending_2(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/assignment_pending_2');
}
}
public function assignment_pending_3(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/assignment_pending_3');
}
}
public function  get_pending_assignment_entries(){
	$this->form_validation->set_rules('ass','ASS','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	} else
	{
		$ass=$this->input->post('ass');
			$cycle=$this->input->post('cycle');
		$res=$this->AM->get_pending_assignment_entries($cycle,$ass);
		echo json_encode($res);
	}
}
public function internal_lab_project_pending(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/internal_lab_project_pending');
}
}
public function  get_pending_internal_lab_project_entries(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_pending_internal_lab_project_entries($cycle);
		echo json_encode($res);
	}
}
public function endsem_lab_project_pending(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/endsem_lab_project_pending');
}
}
public function  get_pending_endsem_lab_project_entries(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AM->get_pending_endsem_lab_project_entries($cycle);
		echo json_encode($res);
	}
}
public function lock_unlock_cat_update(){
  $this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
	$this->form_validation->set_rules('markid','Markid','trim|required|xss_clean');
		$this->form_validation->set_rules('cat','CAT','trim|required|xss_clean');
	$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
	$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
          $staffid = $this->input->post('staffid');
					$markid = $this->input->post('markid');
					$cat = $this->input->post('cat');
					$subcode=$this->input->post('subcode');
					$regulation=substr($this->input->post('regulation'),1);
					$status = $this->input->post('status');
					$cycle=$this->input->post('cycle');
				$res = $this->AM->lock_unlock_cat($regulation,$markid,$subcode,$cat,$cycle,$staffid,$status);
			//	var_dump($this->input->post());
				echo json_encode($res);
			}
	}
	public function lock_unlock_sat_update(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
		$this->form_validation->set_rules('markid','Markid','trim|required|xss_clean');
			$this->form_validation->set_rules('sat','SAT','trim|required|xss_clean');
		$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
		$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
	$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $staffid = $this->input->post('staffid');
						$markid = $this->input->post('markid');
						$sat = $this->input->post('sat');
						$subcode=$this->input->post('subcode');
						$regulation=$this->input->post('regulation');
						$status = $this->input->post('status');
						$cycle=$this->input->post('cycle');
					$res = $this->AM->lock_unlock_sat($regulation,$markid,$subcode,$sat,$cycle,$staffid,$status);
					echo json_encode($res);
				}
		}
		public function lock_unlock_assignment_update(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		  $this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
			$this->form_validation->set_rules('markid','Markid','trim|required|xss_clean');
				$this->form_validation->set_rules('ass','Assignment','trim|required|xss_clean');
			$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
			$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
		$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
				if ($this->form_validation->run() == FALSE) {
					echo validation_errors();
				} else
				{
		          $staffid = $this->input->post('staffid');
							$markid = $this->input->post('markid');
							$ass = $this->input->post('ass');
							$subcode=$this->input->post('subcode');
							$regulation=$this->input->post('regulation');
							$status = $this->input->post('status');
							$cycle=$this->input->post('cycle');
						$res = $this->AM->lock_unlock_assignment($regulation,$markid,$subcode,$ass,$cycle,$staffid,$status);
						echo json_encode($res);
					}
			}
			public function lock_unlock_esemlab_update(){
					$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			  $this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
				$this->form_validation->set_rules('markid','Markid','trim|required|xss_clean');
				$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
				$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
			$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
					if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
			          $staffid = $this->input->post('staffid');
								$markid = $this->input->post('markid');
								$subcode=$this->input->post('subcode');
								$regulation=$this->input->post('regulation');
								$status = $this->input->post('status');
								$cycle=$this->input->post('cycle');
							$res = $this->AM->lock_unlock_esemlab($regulation,$markid,$subcode,$cycle,$staffid,$status);
							echo json_encode($res);
						}
				}
				public function lock_unlock_arrear_esemlab_update(){
						$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
					$this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
					$this->form_validation->set_rules('markid','Markid','trim|required|xss_clean');
					$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
					$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
				$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
						if ($this->form_validation->run() == FALSE) {
							echo validation_errors();
						} else
						{
									$staffid = $this->input->post('staffid');
									$markid = $this->input->post('markid');
									$subcode=$this->input->post('subcode');
									$regulation=$this->input->post('regulation');
									$status = $this->input->post('status');
									$cycle=$this->input->post('cycle');
								$res = $this->AM->lock_unlock_arrear_esemlab($regulation,$markid,$subcode,$cycle,$staffid,$status);
								echo json_encode($res);
							}
					}
				public function lock_unlock_project_lab_update(){
					$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
				  $this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
					$this->form_validation->set_rules('markid','Markid','trim|required|xss_clean');
					$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
					$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
				$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
						if ($this->form_validation->run() == FALSE) {
							echo validation_errors();
						} else
						{
				          $staffid = $this->input->post('staffid');
									$markid = $this->input->post('markid');
									$subcode=$this->input->post('subcode');
									$regulation=$this->input->post('regulation');
									$status = $this->input->post('status');
									$cycle=$this->input->post('cycle');
								$res = $this->AM->lock_unlock_project_lab($regulation,$markid,$subcode,$cycle,$staffid,$status);
								echo json_encode($res);
							}
					}
public function generate_mark_id(){
		$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
	{
			$cycle = $this->input->post('cycle');
	$res =$this->AM->generate_mark_id($cycle);
	echo json_encode($res);
}
}
public function upload_cat_marks_general(){
     if(isset($_FILES["file"]["name"])){
			 if(strpos($_FILES['file']['name'], '.csv')===false)
				{
					 $data['uploadstatus']=0;
				  $data['msg']='Sorry! Invalid File Format';
				}else if(strpos($_FILES['file']['name'], '.csv')!==false)
				{
					$filename = explode(".csv", $_FILES['file']['name']);
							$handle = fopen($_FILES['file']['tmp_name'], "r");
							fgetcsv($handle);
							while($data = fgetcsv($handle))
							{
                 $digital_id =$data[0];
								 $markid     =$data[1];
								 $staffid    =$data[2];
								 $cat        =$data[3];
								 $A1         =$data[4];
								 $A2         =$data[5];
								 $A3         =$data[6];
								 $A4         =$data[7];
								 $B5         =$data[8];
								 $B6         =$data[9];
								 $B7         =$data[10];
								 $C8A        =$data[11];
								 $C8B        =$data[12];
								 $C9A        =$data[13];
								 $C9B        =$data[14];
								 $C10A       =$data[15];
							   $C10B       =$data[16];
								 $C11A       =$data[17];
								 $C11B       =$data[18];
								 $gtotal     =$data[19];
								 $gtotalto100=$data[20];
								 $gtotalto15 =$data[21];
								 $att        =$data[22];
								 $attper     =$data[23];
								 $cycle      =$data[24];
								 $remarks    =$data[25];
										 if(!is_numeric($A1)){
											  $A1=NULL;
											}
											if(!is_numeric($A2)){
												 $A2=NULL;
											 }
											 if(!is_numeric($A3)){
												 $A3=NULL;
											 }
											 if(!is_numeric($A4)){
													$A4=NULL;
												}
												if(!is_numeric($B5)){
													 $B5=NULL;
												 }
												 if(!is_numeric($B6)){
													 $B6=NULL;
												 }
												 if(!is_numeric($B7)){
														$B7=NULL;
													}
													if(!is_numeric($C8A)){
														$C8A=NULL;
													}
													if(!is_numeric($C8B)){
														 $C8B=NULL;
													 }
													 if(!is_numeric($C9A)){
														 $C9A=NULL;
													 }
													 if(!is_numeric($C9B)){
															$C9B=NULL;
														}
														if(!is_numeric($C10A)){
															$C10A=NULL;
														}
														if(!is_numeric($C10B)){
															 $C10B=NULL;
														 }
														 if(!is_numeric($C11A)){
															 $C11A=NULL;
														 }
														 if(!is_numeric($C11B)){
																$C11B=NULL;
															}
															if($gtotal==''){
																	$gtotal=NULL;
														 }
															if(!is_numeric($gtotalto100)){
 															 $gtotalto100=NULL;
 														 }
 														 if(!is_numeric($gtotalto15)){
 																$gtotalto15=NULL;
 															}
															if(!is_numeric($att)){
															 $att=NULL;
														 }
														 if(!is_numeric($attper)){
																$attper=NULL;
															}
															if($cycle==''){
																$cycle=NULL;
															}else{
																$cycle=date('Y-m-d', strtotime($cycle));
															}
															if($remarks==''){
																$remarks=NULL;
															}
															if(is_numeric($gtotal)){
																	$gtotalto15=($gtotal / 50) * 15;
															}
															if($gtotal=='A' || $gtotal=='AB'){
																$A1=-1;
																$A2=-1;
																$A3=-1;
																$A4=-1;
																$B5=-1;
																$B6=-1;
																$B7=-1;
																$C8A=-1;
																$C8B=-1;
																$C9A=-1;
																$C9B=-1;
																$C10A=-1;
																$C10B=-1;
																$C11A=-1;
																$C11B=-1;
																$gtotalto100=-1;
																$gtotalto15=-1;
															}
															$this->AM->upload_cat_marks_general($digital_id,$markid,$staffid,$cat,$A1,$A2,$A3,$A4,$B5,$B6,$B7,$C8A,$C8B,$C9A,$C9B,$C10A,$C10B,$C11A,$C11B,$gtotal,$gtotalto100,$gtotalto15,$att,$attper,$cycle,$remarks);
							}
							 $data['uploadstatus']=1;
	            $data['msg']='CAT Marks Uploaded!';
				}
 }else{
	 $data['uploadstatus']=0;
	 $data['msg']='';
 }
 $data['cycle']=$this->session->userdata('cycle');
$data['cyclename']=$this->session->userdata('cyclename');
$this->load->view('admin/upload_cat_marks_general',$data);
}
public function upload_cat_marks_eg(){
     if(isset($_FILES["file"]["name"])){
			 if(strpos($_FILES['file']['name'], '.csv')===false)
				{
					 $data['uploadstatus']=0;
				  $data['msg']='Sorry! Invalid File Format';
				}else if(strpos($_FILES['file']['name'], '.csv')!==false)
				{
					$filename = explode(".csv", $_FILES['file']['name']);
							$handle = fopen($_FILES['file']['tmp_name'], "r");
							fgetcsv($handle);
							while($data = fgetcsv($handle))
							{
                 $digital_id =$data[0];
								 $markid     =$data[1];
								 $staffid    =$data[2];
								 $cat        =$data[3];
								 $A1         =$data[4];
								 $A2         =$data[5];
								 $A3         =$data[6];
								 $A4         =$data[7];
								 $B5         =$data[8];
								 $B6         =$data[9];
								 $gtotal     =$data[10];
								 $gtotalto100=$data[11];
								 $gtotalto15 =$data[12];
								 $att        =$data[13];
								 $attper     =$data[14];
								 $cycle      =$data[15];
								 $remarks    =$data[16];
										 if(!is_numeric($A1)){
											  $A1=NULL;
											}
											if(!is_numeric($A2)){
												 $A2=NULL;
											 }
											 if(!is_numeric($A3)){
												 $A3=NULL;
											 }
											 if(!is_numeric($A4)){
													$A4=NULL;
												}
												if(!is_numeric($B5)){
													 $B5=NULL;
												 }
												 if(!is_numeric($B6)){
													 $B6=NULL;
												 }
															if($gtotal==''){
																	$gtotal=NULL;
														 }
															if(!is_numeric($gtotalto100)){
 															 $gtotalto100=NULL;
 														 }
 														 if(!is_numeric($gtotalto15)){
 																$gtotalto15=NULL;
 															}
															if(!is_numeric($att)){
															 $att=NULL;
														 }
														 if(!is_numeric($attper)){
																$attper=NULL;
															}
															if($cycle==''){
																$cycle=NULL;
															}else{
																$cycle=date('Y-m-d', strtotime($cycle));
															}
															if($remarks==''){
																$remarks=NULL;
															}
															if(is_numeric($gtotal)){
																	$gtotalto15=($gtotal / 50) * 15;
															}
															if($gtotal=='A' || $gtotal=='AB'){
																$A1=-1;
																$A2=-1;
																$A3=-1;
																$A4=-1;
																$B5=-1;
																$B6=-1;
																$gtotalto100=-1;
																$gtotalto15=-1;
															}
															$this->AM->upload_cat_marks_eg($digital_id,$markid,$staffid,$cat,$A1,$A2,$A3,$A4,$B5,$B6,$gtotal,$gtotalto100,$gtotalto15,$att,$attper,$cycle,$remarks);
							}
							 $data['uploadstatus']=1;
	            $data['msg']='CAT Marks Uploaded!';
				}
 }else{
	 $data['uploadstatus']=0;
	 $data['msg']='';
 }
 $data['cycle']=$this->session->userdata('cycle');
$data['cyclename']=$this->session->userdata('cyclename');
$this->load->view('admin/upload_cat_marks_eg',$data);
}
public function overall_cat_report(){
	$this->load->view('admin/overall_cat_report');
}
public function internal_marks(){
//$this->set_progress();
	$this->load->view('admin/internal_marks');
}
public function get_cycle(){
	$res=$this->GM->get_cycle();
	echo $res;
}
public function get_regulation_sublink(){



	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
					$cycle=$this->session->userdata('cycle');
					$res=$this->GM->get_regulation_sublink($cycle);
			  	echo $res;
			} else
			{
						$cycle = $this->input->post('cycle');
							$res=$this->GM->get_regulation_sublink($cycle);
						echo $res;
			}

}
public function get_regulation(){
	$res=$this->GM->get_regulation();
	echo $res;
}
public function get_regulation2(){
	$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $degree = $this->input->post('degree');
						$res=$this->GM->get_regulation2($degree);
						echo $res;
			}
}
public function update_cycle(){
	$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	if ($this->form_validation->run() == false) {
			echo validation_errors();
	} else {
		$cycle = $this->input->post('cycle');
		$this->session->set_userdata('cycle',$cycle);
		$data=array('result'=>true);
		echo json_encode($data);
	}
}
public function get_degree(){
	$res=$this->GM->get_degree();
	echo $res;
}
public function get_degree2(){
	$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $regulation = $this->input->post('regulation');
							$res=$this->GM->get_degree2($regulation);
						echo $res;
			}
}
public function get_branch(){
	$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $degree = $this->input->post('degree');
						$res=$this->GM->get_branch($degree);
						echo $res;
			}
}
public function get_batch(){
	$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $degree = $this->input->post('degree');
						$res=$this->GM->get_batch($degree);
						echo $res;
			}
}
public function get_section(){
	$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $branch = $this->input->post('branch');
						$batch = $this->input->post('batch');
						$res=$this->GM->get_section($branch,$batch);
						echo $res;
			}
}
public function get_quota(){
	$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
						$branch = $this->input->post('branch');
						$batch = $this->input->post('batch');
						$section = $this->input->post('section');
						$res=$this->GM->get_quota($branch,$batch,$section);
						echo $res;
			}
}

public function get_cycle_by_batch(){
	$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
	$this->form_validation->set_rules('batch','Batch','trim|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					$regulation = $this->input->post('regulation');
					$degree = $this->input->post('degree');
					$batch=$this->input->post('batch');
					if($this->input->post('opt')==1){
					$res=$this->GM->get_cycle_by_batch($regulation,$degree,$batch,1);
					}else{
						$res=$this->GM->get_cycle_by_batch($regulation,$degree,$batch,null);
					}

					echo $res;
		}

}


public function get_sem(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $cycle = $this->input->post('cycle');
				     $batch = $this->input->post('batch');
	          $branch = $this->input->post('branch');
						$section = $this->input->post('section');
						$res=$this->GM->get_sem($cycle,$branch,$batch,$section);
						echo $res;
			}
}
public function get_subjects(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $cycle = $this->input->post('cycle');
				     $batch = $this->input->post('batch');
	          $branch = $this->input->post('branch');
						$section = $this->input->post('section');
						$sem = $this->input->post('sem');
						$res=$this->GM->get_subjects($cycle,$branch,$batch,$section,$sem);
						echo $res;
			}
}
public function get_regnos(){
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		//$this->form_validation->set_rules('subjects','Subjects','trim|required|xss_clean');
	$this->form_validation->set_rules('type','Type','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
		} else
		{
			$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
			$subjects=$this->input->post('subjects');
			$session=$this->input->post('session');
	  	$cycle=$this->input->post('cycle');
			$type=$this->input->post('type');
			$res=$this->AM->get_regnos($cycle,$examdate,$subjects,$session,$type);
			echo $res;
		}
}
public function get_overall_cat_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	           $branch  = $this->input->post('branch');
					   $section = $this->input->post('section');
						 $sem     = $this->input->post('sem');
						$res=$this->AM->get_overall_cat_report($cycle,$branch,$batch,$section,$sem);
						echo json_encode($res);
			}
}
public function get_internal_marks(){
	 //$this->session->set_userdata('progress', 0);
		$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			//$this->form_validation->set_rules('option','Option','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $regulation   = $this->input->post('regulation');
						 $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	           $branch  = $this->input->post('branch');
					   $section = $this->input->post('section');
						 $sem     = $this->input->post('sem');
						// $option  = $this->input->post('option');
						 $tab='progress_internal_marks';
						$this->AM->set_progress($branch,$batch,$section,$tab);
						$res=$this->AM->get_internal_marks($regulation,$cycle,$branch,$batch,$section,$sem);
						//	$res=$this->AM->get_internal_marks_old($cycle,$branch,$batch,$section,$sem,$option);
						echo json_encode($res);
						exit();
			}
}
public function dummyno(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
			$this->load->view('admin/dummyno');
		}
}
public function print_dummy_numbers(){
	$this->form_validation->set_rules('StartDate','StartDate','trim|required|xss_clean');
	$this->form_validation->set_rules('selected','selected','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
		} else
		{
		//	var_dump( $this->input->post());
			$subcode= explode(",",$this->input->post('selected'));
			$date=$this->input->post('StartDate');
		  $cycle=$this->input->post('cycle');
			$this->AM->print_dummy_numbers($date,$subcode,$cycle);
		}
}
public function get_dummy_subjects(){
	$this->form_validation->set_rules('date','date','trim|required|xss_clean');
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
		} else
		{
			$date=$this->input->post('date');
			$cycle=$this->input->post('cycle');
		//	echo	$cycle;
			$res=$this->AM->get_dummy_subjects($cycle,$date);
			echo $res;
		}
}
 public function dummyupload(){
	 $this->session->set_userdata('progress', 0);
	 if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	 echo $this->load->view('403', '', TRUE);
	 die();
	}else{
	 $this->load->view('admin/dummyupload');
 }
 }
public function upload_dummy_numbers(){
	$icount=$ucount=0;
	$this->session->set_userdata('progress', 0);
	if (isset($_FILES["file"]["name"])) {
			if (strpos($_FILES['file']['name'], '.csv')===false) {
					$result=false;
					$status=0;
					$msg='Please choose valid CSV file';
			} elseif (strpos($_FILES['file']['name'], '.csv')!==false) {
				  $total= fopen($_FILES['file']['tmp_name'], "r");
					$filename = explode(".csv", $_FILES['file']['name']);
					$handle = fopen($_FILES['file']['tmp_name'], "r");
					$noofcol=count(fgetcsv($handle));
					//$total=0;
					$fp = file($_FILES['file']['tmp_name']);
           $total=count($fp)-1;
						$i=1;
					  while($data = fgetcsv($handle,1000,",")){
						if(!isset($_SESSION))  {  session_start(); }

							$dummyno=trim($data[0]);
							$register_no=trim($data[1]);
							$subcode=trim($data[2]);
							$sem=trim($data[3]);
							$regulation=trim($data[4]);
							$date   =date("Y-m-d",strtotime(trim($data[5])));
							$session=trim($data[6]);
							$state=trim($data[7]);
							$cycle  =$this->session->userdata('cycle');
              $status=1;
							if(strlen($subcode) != 7 || strlen($dummyno) < 9 || strlen($date) != 10 || strlen($regulation) != 4 || strlen($session) !=2){

									echo json_encode(array('result'=>$result,'status'=>$status,'msg'=>'Incorrect Data in CSV file','icount'=>'','ucount'=>''));
									$this->db->set(array('progress'=>100,'msg'=>'100 % completed'));
									$this->db->update('progress_dummyno');
									exit();
							}
							if($state==1 || $state==2 || $state==3){
								$this->db->select("*");
								$this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'exam_date'=>$date,'session'=>$session,'cycle'=>$cycle));
								$query=$this->db->get('dummyno');
								if($query->num_rows() ==1){
								         	$row=$query->row();
													if($row->status !=$state){
														$txt='Status is mismatching for register No. '.$register_no;
														$status=0;
													//	break;
													}else {
														$this->db->select("*");
														$this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'semester'=>$sem));
														$query2=$this->db->get('student_course_registration');
														if($query2->num_rows() ==0){
																	$txt='Semester is mismatching for register No. '.$register_no;
																	$status=0;
																//	break;
												    	}
												}
							}else{
							//	print_r($this->db->last_query());
								$txt='Please first enter AB/SA/MP details for register No. '.$register_no;
								 $status=0;
							//	 break;
								}
							}else if($state==0){
								$this->db->select("*");
								$this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'semester'=>$sem));
								$query2=$this->db->get('student_course_registration');
								if($query2->num_rows() ==0){
											$txt='Semester is mismatching for register No. '.$register_no;
											$status=0;
										//	break;
									}
							}
							if($status==1){
								if(isset($dummyno) && isset($subcode) && isset($date)){
								$res=$this->AM->upload_dummy_numbers($dummyno,$register_no,$subcode,$sem,$regulation,$date,$session,$cycle,$state);
								if ($res['result']==true) {
									if ($res['status']==1) {
											$icount++;
									} elseif ($res['status']==2) {
											$ucount++;
									}
									$progress =round(($i/$total) * 100);
									$this->db->set(array('progress'=>$progress,'msg'=>$progress.' % completed'));
									$this->db->update('progress_dummyno');
								 $i++;
								 sleep(0);
							 session_write_close();
								}
								}
							}else{
								break;
							}
          }
						if($status==1){
					if($icount  >0 || $ucount >0){
							$status=1;
							$msg='Dummy Numbers Uploaded Successfully!';
					  	$result=true;
					}else{
						$result=false;
						$status=0;
						$msg='Sorry! File upload failed';
					}
				}else{
					$result=false;
					$msg=$txt;
				}
				}
				echo json_encode(array('result'=>$result,'status'=>$status,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount));
			}
		}
		public function assignment(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->load->view('admin/assignment');
		}
	}
		public function get_assignment(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		 	if ($this->form_validation->run() == FALSE) {
		 	echo validation_errors();
		 	} else
		 	{
		 		$cycle=$this->input->post('cycle');
		 	$res=$this->AM->get_assignment($cycle);
		 	  echo json_encode($res);
		 	}
		}
		public function assignment_update(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('ass','ass','trim|required|xss_clean');
		$this->form_validation->set_rules('status','status','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		$this->load->view('admin/assignment');
		} else
		{
		$program = $this->input->post('program');
		$ass = $this->input->post('ass');
		$status=$this->input->post('status');
		$cycle=$this->input->post('cycle');
			$res = $this->AM->assignment_update($program, $ass,$status,$cycle);
			echo json_encode($res);
		}
		}
	}
		public function sat(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->load->view('admin/sat');
		}
		}
		public function get_sat(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
 		 	if ($this->form_validation->run() == FALSE) {
 		 	echo validation_errors();
 		 	} else
 		 	{
 		 		$cycle=$this->input->post('cycle');
 		 	$res=$this->AM->get_sat($cycle);
 		 	  echo json_encode($res);
 		 	}
		}
		public function sat_update(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('status','status','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		$this->load->view('admin/sat');
		} else
		{
		$program = $this->input->post('program');
		$status=$this->input->post('status');
			$cycle=$this->input->post('cycle');
			$res = $this->AM->sat_update($program,$status,$cycle);
			echo json_encode($res);
		}
	}
		}
		public function esem_lab(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->load->view('admin/esem_lab');
		}
		}
		public function get_esem_lab(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
			} else
			{
				$cycle=$this->input->post('cycle');
			$res=$this->AM->get_esem_lab($cycle);
				echo json_encode($res);
			}
		}
		public function esem_lab_update(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('status','status','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		$this->load->view('admin/esem_lab');
		} else
		{
		$program = $this->input->post('program');
		$status=$this->input->post('status');
			$cycle=$this->input->post('cycle');
			$res = $this->AM->esem_lab_update($program,$status,$cycle);
			echo json_encode($res);
		}
		}
	}
		public function arrear_lab(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->load->view('admin/arrear_lab');
		}
	}
		public function get_arrear_lab(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
			} else
			{
				$cycle=$this->input->post('cycle');
			$res=$this->AM->get_arrear_lab($cycle);
				echo json_encode($res);
			}
		}
		public function arrear_lab_update(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('status','status','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		$this->load->view('admin/arrear_lab');
		} else
		{
		$program = $this->input->post('program');
		$status=$this->input->post('status');
			$cycle=$this->input->post('cycle');
			$res = $this->AM->arrear_lab_update($program,$status,$cycle);
			echo json_encode($res);
		}
		}

	}

		public function project_lab(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->load->view('admin/project_lab');
		}
		}
		public function get_project_lab(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
			} else
			{
				$cycle=$this->input->post('cycle');
			$res=$this->AM->get_project_lab($cycle);
				echo json_encode($res);
			}
		}
		public function project_lab_update(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('status','status','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		$this->load->view('admin/project_lab');
		} else
		{
		$program = $this->input->post('program');
		$status=$this->input->post('status');
			$cycle=$this->input->post('cycle');
			$res = $this->AM->project_lab_update($program,$status,$cycle);
			echo json_encode($res);
		}
		}
	}
		public function revaluation(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
			$this->load->view('admin/revaluation');
		}
		}
		public function get_revaluation(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
			} else
			{
				$cycle=$this->input->post('cycle');
			$res=$this->AM->get_revaluation($cycle);
				echo json_encode($res);
			}
		}
		public function revaluation_update(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
		$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
		$this->form_validation->set_rules('type','Type','trim|required|xss_clean');
		$this->form_validation->set_rules('status','status','trim|required|xss_clean');
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		$this->load->view('admin/revaluation');
		} else
		{
		$program = $this->input->post('program');
		$type = $this->input->post('type');
		$status=$this->input->post('status');
		$batch=$this->input->post('batch');
		$regulation = $this->input->post('regulation');
		$start = $this->input->post('start');
		$end=$this->input->post('end');
		$max=$this->input->post('max');
		$cycle=$this->input->post('cycle');
			$semester=implode(",",$this->input->post('semester'));
			$res = $this->AM->revaluation_update($regulation,$program,$batch,$semester,$type,$status,$start,$end,$max,$cycle);
			echo json_encode($res);
		}
		}
	}
		public function internal_marks_toserver()
{
    $staff_id = $this->session->userdata('username');
    $is_admin = $this->Auth_model->is_auth_user('admin');
    $is_specific_sadmin = ($this->Auth_model->is_auth_user('sadmin') && $staff_id == 20200517);
    
    if (!$is_admin && !$is_specific_sadmin) {
        echo $this->load->view('403', '', TRUE);
        die();
    }
    
    $this->load->view('admin/internal_marks_toserver');
}
		public function get_internal_marks_toserver(){
			$this->form_validation->set_rules('date','Date','trim|required|xss_clean');
			$this->form_validation->set_rules('option','Option','trim|required|xss_clean');
		//	$this->form_validation->set_rules('selected','Subjects','trim|required|xss_clean');
				if ($this->form_validation->run() == FALSE) {
		   	echo validation_errors();
				} else
				{
					//var_dump( $this->input->post());
					//$subcode= explode(',', $this->input->post('selected'));
					$date=$this->input->post('date');
					$option=$this->input->post('option');
					$cycle=$this->session->userdata('cycle');
						//  $this->session->set_userdata('progress',0);
							//$this->session->set_userdata('progress_msg','');
					//	$this->AM->set_progress($program=null,$batch=null,$section=null,$tab='progress_internal_toserver');
					//$res=$this->AM->internal_marks_toserver($date,$subcode,$cycle);
					if($option==1){

						$res=$this->AM->internal_marks_toserver($date,$cycle);
					}else{
						$res=$this->AM->evaluator_for_trs($date,$cycle);
					}

					echo json_encode($res);
					exit();
				}
	  }
		public function edit_student_marks(){
			if(!$this->Auth_model->is_auth_user('admin')) {

			echo $this->load->view('403', '', TRUE);
			die();
		}else{
				$this->load->view('admin/edit_student_marks');
			}
		}
		public function get_student_details(){
			$this->form_validation->set_rules('regno','RegNo','trim|required|xss_clean');
				if ($this->form_validation->run() == FALSE) {
		   	echo validation_errors();
				} else
				{
					$regno=$this->input->post('regno');
						$res=$this->GM->get_student_info($regno);
						echo json_encode($res);
				}
		}
		public function student_marks_info(){
			$this->form_validation->set_rules('regno','RegNo','trim|required|xss_clean');
				$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
				if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
				} else
				{
					$regno=$this->input->post('regno');
						$cycle=$this->input->post('cycle');
						$res=$this->AM->student_marks_info($regno,$cycle);
						echo json_encode($res);
				}
		}
		public function update_student_marks(){
			 $tab=$this->input->post('tab');
			 $markid = $this->AU->decode($this->input->post('markid'));
			 $staffid = $this->input->post('staffid');
			 $regno = $this->input->post('regno');
			  $cycle = $this->input->post('cycle');
		  	$emark = $this->input->post('emark');
				$nmark = $this->input->post('nmark');
			if($tab=='internal_marks_lab'){
				 $eatt = $this->input->post('eatt');
			  	$natt = $this->input->post('natt');
					$maxatt = $this->input->post('maxatt');
				  $returnArray = $this->AM->update_labinternal_marks($regno,$markid,$staffid, $nmark,$natt,$maxatt, $cycle);
				  echo json_encode($returnArray);
			}else	if($tab=='esemlab_marks'){
				$returnArray = $this->AM->update_labensem_marks($regno,$markid,$staffid,$nmark,$cycle);
 			 echo json_encode($returnArray);
		 }else	if($tab=='endsem_tcpc_lab_marks'){
			 $returnArray = $this->AM->update_endsemtcp_marks($regno,$markid,$staffid,$nmark,$cycle);
			echo json_encode($returnArray);
		}else	if($tab=='assignment_marks'){
			  $ass = $this->input->post('ass');
				$returnArray = $this->AM->update_assignment_marks($regno,$markid,$staffid,$nmark,$ass,$cycle);
 			 echo json_encode($returnArray);
		 }else	if($tab=='sat_marks'){
			 //$sat = $this->input->post('sat');
			//	$returnArray = $this->AM->update_sat_marks($regno,$markid,$staffid,$nmark,$sat,$cycle);
			$att = $this->input->post('att');
		$maxatt = $this->input->post('maxatt');
		 $sat = $this->input->post('sat');
		 $gtotal = $this->input->post('gtotal');
		 $gtotal15 = $this->input->post('gtotal15');
		 $gtotal100 = $this->input->post('gtotal100');
		 $attper = $this->input->post('attper');
//var_dump($this->input->post());
			 $returnArray = $this->AM->update_sat_marks($regno, $markid, $staffid, $sat, $gtotal, $gtotal100,$gtotal15, $att, $attper, $cycle);
			echo json_encode($returnArray);
		 }else if($tab=='internal_marks_r2025'){
			     $att = $this->input->post('att');
				 $maxatt = $this->input->post('maxatt');
					$cat = $this->input->post('cat');
					$a1  = $this->input->post('a1');
					$a2  = $this->input->post('a2');
					$a3  = $this->input->post('a3');


					$b4a  = $this->input->post('b4a');
					$b4b  = $this->input->post('b4b');
					$b5a  = $this->input->post('b5a');
					$b5b  = $this->input->post('b5b');


					$c6a = $this->input->post('c6a');
					$c6b = $this->input->post('c6b');

					$gtotal = $this->input->post('gtotal');
			  	    $gtotal15 = $this->input->post('gtotal15');
				    $gtotal100 = $this->input->post('gtotal100');
					$attper = $this->input->post('attper');
//var_dump($this->input->post());
					if (!is_numeric($a1)) {
					    $a1=null;
					}
					if (!is_numeric($a2)) {
					    $a2=null;
					}
					if (!is_numeric($a3)) {
					    $a3=null;
					}

					if (!is_numeric($b4a)) {
					    $b4a=null;
					}
					if (!is_numeric($b4b)) {
					    $b4b=null;
					}
					if (!is_numeric($b5a)) {
					    $b5a=null;
					}
					if (!is_numeric($b5b)) {
					    $b5b=null;
					}
					if (!is_numeric($c6a)) {
					    $c6a=null;
					}
					if (!is_numeric($c6b)) {
					    $c6b=null;
					}

						$returnArray = $this->AM->update_cat_marks_r2025($regno, $markid, $staffid, $cat, $a1, $a2, $a3,  $b4a, $b4b, $b5a, $b5b, $c6a, $c6b, $gtotal, $gtotal100, $gtotal15, $att, $attper, $cycle);
					 echo json_encode($returnArray);

		 }else if($tab=='internal_marks_r2021'){
			     $att = $this->input->post('att');
				 $maxatt = $this->input->post('maxatt');
					$cat = $this->input->post('cat');
					$a1  = $this->input->post('a1');
					$a2  = $this->input->post('a2');
					$a3  = $this->input->post('a3');
					$a4  = $this->input->post('a4');
					$b5  = $this->input->post('b5');
					$b6  = $this->input->post('b6');
					$b7  = $this->input->post('b7');
					$c8a = $this->input->post('c8a');
					$c8b = $this->input->post('c8b');
					$c9a = $this->input->post('c9a');
					$c9b = $this->input->post('c9b');
					$c10a = $this->input->post('c10a');
					$c10b = $this->input->post('c10b');
					$c11a = $this->input->post('c11a');
					$c11b = $this->input->post('c11b');
					$gtotal = $this->input->post('gtotal');
			  	$gtotal15 = $this->input->post('gtotal15');
				  $gtotal100 = $this->input->post('gtotal100');
					$attper = $this->input->post('attper');
//var_dump($this->input->post());
					if (!is_numeric($a1)) {
					    $a1=null;
					}
					if (!is_numeric($a2)) {
					    $a2=null;
					}
					if (!is_numeric($a3)) {
					    $a3=null;
					}
					if (!is_numeric($a4)) {
					    $a4=null;
					}
					if (!is_numeric($b5)) {
					    $b5=null;
					}
					if (!is_numeric($b6)) {
					    $b6=null;
					}
					if (!is_numeric($b7)) {
					    $b7=null;
					}
					if (!is_numeric($c8a)) {
					    $c8a=null;
					}
					if (!is_numeric($c8b)) {
					    $c8b=null;
					}
					if (!is_numeric($c9a)) {
					    $c9a=null;
					}
					if (!is_numeric($c9b)) {
					    $c9b=null;
					}
					if (!is_numeric($c10a)) {
					    $c10a=null;
					}
					if (!is_numeric($c10b)) {
					    $c10b=null;
					}
					if (!is_numeric($c11a)) {
					    $c11a=null;
					}
					if (!is_numeric($c11b)) {
					    $c11b=null;
					}
						$returnArray = $this->AM->update_cat_marks_r2021($regno, $markid, $staffid, $cat, $a1, $a2, $a3, $a4, $b5, $b6, $b7, $c8a, $c8b, $c9a, $c9b, $c10a, $c10b, $c11a, $c11b, $gtotal, $gtotal100, $gtotal15, $att, $attper, $cycle);
					 echo json_encode($returnArray);
		 }else if($tab=='internal_marks_general'){
			     $att = $this->input->post('att');
				 $maxatt = $this->input->post('maxatt');
					$cat = $this->input->post('cat');
					$gtotal = $this->input->post('gtotal');
			  	$gtotal15 = $this->input->post('gtotal15');
				  $gtotal100 = $this->input->post('gtotal100');
					$attper = $this->input->post('attper');
//var_dump($this->input->post());
						$returnArray = $this->AM->update_cat_marks_general($regno, $markid, $staffid, $cat, $gtotal, $gtotal100,$gtotal15, $att, $attper, $cycle);
					 echo json_encode($returnArray);
		 }else if($tab=='internal_marks_r2018'){
			     $att = $this->input->post('att');
				 $maxatt = $this->input->post('maxatt');
					$cat = $this->input->post('cat');
					$a1  = $this->input->post('a1');
					$a2  = $this->input->post('a2');
					$a3  = $this->input->post('a3');
					$a4  = $this->input->post('a4');
					$a5  = $this->input->post('a5');
					$a6  = $this->input->post('a6');
					$b7a  = $this->input->post('b7a');
					$b7b  = $this->input->post('b7b');
					$b8a = $this->input->post('b8a');
					$b8b = $this->input->post('b8b');
					$b9a = $this->input->post('b9a');
					$b9b = $this->input->post('b9b');
					$c10a = $this->input->post('c10a');
					$c10b = $this->input->post('c10b');
					$c11a = $this->input->post('c11a');
					$c11b = $this->input->post('c11b');
					$c12a = $this->input->post('c12a');
					$c12b = $this->input->post('c12b');
					$c13a = $this->input->post('c13a');
					$c13b = $this->input->post('c13b');
					$gtotal = $this->input->post('gtotal');
			  	$gtotal15 = $this->input->post('gtotal15');
				  $gtotal100 = $this->input->post('gtotal100');
					$attper = $this->input->post('attper');
//var_dump($this->input->post());
					if (!is_numeric($a1)) {
					    $a1=null;
					}
					if (!is_numeric($a2)) {
					    $a2=null;
					}
					if (!is_numeric($a3)) {
					    $a3=null;
					}
					if (!is_numeric($a4)) {
					    $a4=null;
					}
					if (!is_numeric($a5)) {
					    $a5=null;
					}
					if (!is_numeric($a6)) {
					    $a6=null;
					}
					if (!is_numeric($b7a)) {
					    $b7a=null;
					}
					if (!is_numeric($b7b)) {
							$b7b=null;
					}
					if (!is_numeric($b8a)) {
					    $b8a=null;
					}
					if (!is_numeric($b8b)) {
					    $b8b=null;
					}
					if (!is_numeric($b9a)) {
					    $b9a=null;
					}
					if (!is_numeric($b9b)) {
					    $b9b=null;
					}
					if (!is_numeric($c10a)) {
					    $c10a=null;
					}
					if (!is_numeric($c10b)) {
					    $c10b=null;
					}
					if (!is_numeric($c11a)) {
					    $c11a=null;
					}
					if (!is_numeric($c11b)) {
					    $c11b=null;
					}
					if (!is_numeric($c12a)) {
							$c12a=null;
					}
					if (!is_numeric($c12b)) {
							$c12b=null;
					}
					if (!is_numeric($c13a)) {
							$c13a=null;
					}
					if (!is_numeric($c13b)) {
							$c13b=null;
					}
						$returnArray = $this->AM->update_cat_marks_r2018($regno, $markid, $staffid, $cat, $a1, $a2, $a3, $a4, $a5, $a6, $b7a,$b7b, $b8a, $b8b, $b9a, $b9b, $c10a, $c10b, $c11a, $c11b, $c12a, $c12b,$c13a, $c13b,  $gtotal, $gtotal100, $gtotal15, $att, $attper, $cycle);
					 echo json_encode($returnArray);
		 }else if($tab=='internal_marks_eg'){
			 $att = $this->input->post('att');
		 $maxatt = $this->input->post('maxatt');
			$cat = $this->input->post('cat');
			$a1  = $this->input->post('a1');
			$a2  = $this->input->post('a2');
			$a3  = $this->input->post('a3');
			$a4  = $this->input->post('a4');
			$b5  = $this->input->post('b5');
			$b6  = $this->input->post('b6');
			$gtotal = $this->input->post('gtotal');
			$gtotal15 = $this->input->post('gtotal15');
			$gtotal100 = $this->input->post('gtotal100');
			$attper = $this->input->post('attper');
//var_dump($this->input->post());
			if (!is_numeric($a1)) {
					$a1=null;
			}
			if (!is_numeric($a2)) {
					$a2=null;
			}
			if (!is_numeric($a3)) {
					$a3=null;
			}
			if (!is_numeric($a4)) {
					$a4=null;
			}
			if (!is_numeric($b5)) {
					$b5=null;
			}
			if (!is_numeric($b6)) {
					$b6=null;
			}
				$returnArray = $this->AM->update_cat_marks_eg($regno, $markid, $staffid, $cat, $a1, $a2, $a3, $a4, $b5, $b6, $gtotal, $gtotal100, $gtotal15, $att, $attper, $cycle);
			 echo json_encode($returnArray);
		 }
		}
		public function quesition_wise_report(){
		  $this->load->view('admin/quesition_wise_report');
		}
		public function get_quesition_wise_marks_sat(){
					$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
					$this->form_validation->set_rules('branch', 'Branch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('sem', 'Sem', 'trim|required|xss_clean');
					$this->form_validation->set_rules('subject', 'Subject', 'trim|required|xss_clean');
					if ($this->form_validation->run() == false) {
							echo validation_errors();
					} else {
							$program = $this->input->post('branch');
							$section= $this->input->post('section');
							$subcode=$this->input->post('subject');
							$sem=$this->input->post('sem');
							$cycle=$this->input->post('cycle');
							$batch=$this->input->post('batch');
							$data['subjects'] = $this->GM->get_subject_info($subcode);
							$res=$this->AM->get_sublink_info($program,$batch,$sem,$section,$subcode,$cycle);
							$sat=1;
							$report=1;
							$result=$this->SM->get_studentlist_sat($program,$section, $res['markid'], $res['staffid'], $sat, $report);
						//	var_dump($this->input->post());
							$result['subtype']=$data['subjects']['subtype'];
							$result['regulation']=$res['regulation'];
							$result['staffid']=$res['staffid'];
		          echo json_encode($result);
					}
		}
		public function get_quesition_wise_marks_assignment(){
					$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
					$this->form_validation->set_rules('branch', 'Branch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('sem', 'Sem', 'trim|required|xss_clean');
					$this->form_validation->set_rules('subject', 'Subject', 'trim|required|xss_clean');
						$this->form_validation->set_rules('ass', 'Assignment', 'trim|required|xss_clean');
					if ($this->form_validation->run() == false) {
							echo validation_errors();
					} else {
							$program = $this->input->post('branch');
							$section= $this->input->post('section');
							$subcode=$this->input->post('subject');
							$sem=$this->input->post('sem');
							$cycle=$this->input->post('cycle');
							$batch=$this->input->post('batch');
							$ass=$this->input->post('ass');
							$data['subjects'] = $this->GM->get_subject_info($subcode);
							$res=$this->AM->get_sublink_info($program,$batch,$sem,$section,$subcode,$cycle);
							$report=1;
							$result=$this->SM->get_studentlist_assignment($program,$section,$subcode, $res['markid'], $res['staffid'], $ass, $report);

						//	var_dump($this->input->post());
							$result['subtype']=$data['subjects']['subtype'];
							$result['regulation']=$res['regulation'];
							$result['staffid']=$res['staffid'];
		          echo json_encode($result);
					}
		}
		public function get_marks_lab(){
					$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
					$this->form_validation->set_rules('branch', 'Branch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('sem', 'Sem', 'trim|required|xss_clean');
					$this->form_validation->set_rules('subject', 'Subject', 'trim|required|xss_clean');
					if ($this->form_validation->run() == false) {
							echo validation_errors();
					} else {
							$program = $this->input->post('branch');
							$section= $this->input->post('section');
							$subcode=$this->input->post('subject');
							$sem=$this->input->post('sem');
							$cycle=$this->input->post('cycle');
							$batch=$this->input->post('batch');
							$data['subjects'] = $this->GM->get_subject_info($subcode);
							$res=$this->AM->get_sublink_info($program,$batch,$sem,$section,$subcode,$cycle);
							$report=1;
							$result=$this->SM->get_studentlist_project_lab($program,$section, $res['markid'], $res['staffid'], $report);
						//	var_dump($this->input->post());
							$result['subtype']=$data['subjects']['subtype'];
							$result['regulation']=$res['regulation'];
							$result['staffid']=$res['staffid'];
							echo json_encode($result);
					}
		}
		public function get_marks_sat(){
					$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
					$this->form_validation->set_rules('branch', 'Branch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
					$this->form_validation->set_rules('sem', 'Sem', 'trim|required|xss_clean');
					$this->form_validation->set_rules('subject', 'Subject', 'trim|required|xss_clean');
					if ($this->form_validation->run() == false) {
							echo validation_errors();
					} else {
							$program = $this->input->post('branch');
							$section= $this->input->post('section');
							$subcode=$this->input->post('subject');
							$sem=$this->input->post('sem');
							$cycle=$this->input->post('cycle');
							$batch=$this->input->post('batch');
							$data['subjects'] = $this->GM->get_subject_info($subcode);
							$res=$this->AM->get_sublink_info($program,$batch,$sem,$section,$subcode,$cycle);
							$sat=1;
							$report=1;
							$result=$this->SM->get_studentlist_sat($program,$section, $res['markid'], $res['staffid'], $sat, $report);
						//	var_dump($this->input->post());
							$result['subtype']=$data['subjects']['subtype'];
							$result['regulation']=$res['regulation'];
							$result['staffid']=$res['staffid'];
							echo json_encode($result);
					}
		}
		public function get_quesition_wise_marks_cat(){
			$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
			$this->form_validation->set_rules('branch', 'Branch', 'trim|required|xss_clean');
			$this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
			$this->form_validation->set_rules('sem', 'Sem', 'trim|required|xss_clean');
			$this->form_validation->set_rules('subject', 'Subject', 'trim|required|xss_clean');
			$this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
					if ($this->form_validation->run() == false) {
							echo validation_errors();
					} else {
						$program = $this->input->post('branch');
						$section= $this->input->post('section');
						$subcode=$this->input->post('subject');
						$sem=$this->input->post('sem');
						$cycle=$this->input->post('cycle');
						$batch=$this->input->post('batch');
						$cat=$this->input->post('cat');
						$data['subjects'] = $this->GM->get_subject_info($subcode);
						if($sem==1){
							if(	$program==1001|| 	$program==1002 || 	$program==1003 ||	$program==3001|| 	$program==3002 || 	$program==3003 || 	$program==5001 || 	$program==5002){
								$res['markid']=000000;
								$res['regulation']=2021;
								$res['staffid']=11111111;
                $report=1;
										if (strtolower($data['subjects']['subtype']) =='theory') {
												if ($subcode=='UGE2177' || $subcode=='UGE3176') {
														$result = $this->SM->get_studentlist_EG_1st($program,$batch,$sem,$section,$subcode,$cycle,$cat);
												} else {
														$result = $this->SM->get_studentlist_R2021_1st($program,$batch,$sem,$section,$subcode,$cycle,$cat);
														//  var_dump($result);
												}
										} elseif (strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2'
										|| strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' ||  strtolower($data['subjects']['subtype'])=='lit5'
										||  strtolower($data['subjects']['subtype'])=='lit5'  ||  strtolower($data['subjects']['subtype'])=='lit6'  ||  strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8'  ||  strtolower($data['subjects']['subtype'])=='lit9'  ||  strtolower($data['subjects']['subtype'])=='lit10' ||  strtolower($data['subjects']['subtype'])=='tcpc') {
												$result = $this->SM->get_studentlist_single_mark_1st($program,$batch,$sem,$section,$subcode,$cycle, $cat);
										}
							}else{
								$res=$this->AM->get_sublink_info($program,$batch,$sem,$section,$subcode,$cycle);
					      $report=1;
								if (strtolower($data['subjects']['subtype']) =='theory') {
										if ($subcode=='UGE2177' || $subcode=='UGE3176') {
												$result = $this->SM->get_studentlist_EG($program,$section,$subcode,$res['markid'], $res['staffid'], $cat, $report);
										} else {
												$result = $this->SM->get_studentlist_R2021($program,$section,$subcode, $res['markid'], $res['staffid'], $cat, $report);

												//echo $program.' '.$section.' '.$subcode.' '.$res['markid'].' '.$res['staffid'].' '.$cat.' '.$report;
											 // echo 'rererer';
										}
								} elseif (strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2'
								|| strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' ||  strtolower($data['subjects']['subtype'])=='lit5'
								||  strtolower($data['subjects']['subtype'])=='lit5'  ||  strtolower($data['subjects']['subtype'])=='lit6'  ||  strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8'  ||  strtolower($data['subjects']['subtype'])=='lit9'  ||  strtolower($data['subjects']['subtype'])=='lit10' ||  strtolower($data['subjects']['subtype'])=='tcpc') {
										$result = $this->SM->get_studentlist_single_mark($program,$section,$subcode, $res['markid'], $res['staffid'], $cat, $report);
								}
							}
						}else{
						  $res=$this->AM->get_sublink_info($program,$batch,$sem,$section,$subcode,$cycle);

							            $report=1;
														if ($res['regulation']==2018) {
																if (strtolower($data['subjects']['subtype']) =='theory') {
																		if ($subcode=='UGE1177') {
																				$result = $this->SM->get_studentlist_EG($program,$section,$subcode, $res['markid'], $res['staffid'], $cat, $report);
																		} else {
																				$result = $this->SM->get_studentlist_R2018($program,$section,$subcode,$res['markid'], $res['staffid'], $cat, $report);
																			//	var_dump( $result);
																		}
																		//var_dump($this->input->post());
																} elseif (strtolower($data['subjects']['subtype']) =='lab' || strtolower($data['subjects']['subtype']) =='project' || strtolower($data['subjects']['subtype']) =='tcpc') {
																		$result = $this->SM->get_studentlist_single_mark($program,$section,$subcode, $res['markid'], $res['staffid'], $cat, $report);
																}
														} elseif ($res['regulation'] >=2021) {
																if (strtolower($data['subjects']['subtype']) =='theory') {
																		if ($subcode=='UGE2177' || $subcode=='UGE3176') {
																				$result = $this->SM->get_studentlist_EG($program,$section,$subcode,$res['markid'], $res['staffid'], $cat, $report);
																		} else {
																				$result = $this->SM->get_studentlist_R2021($program,$section,$subcode, $res['markid'], $res['staffid'], $cat, $report);
																				//  var_dump($result);
																		}
																} elseif (strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2'
																|| strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' ||  strtolower($data['subjects']['subtype'])=='lit5'
																||  strtolower($data['subjects']['subtype'])=='lit5'  ||  strtolower($data['subjects']['subtype'])=='lit6'  ||  strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8'  ||  strtolower($data['subjects']['subtype'])=='lit9'  ||  strtolower($data['subjects']['subtype'])=='lit10' || strtolower($data['subjects']['subtype'])=='tcpc') {
																		$result = $this->SM->get_studentlist_single_mark($program,$section,$subcode, $res['markid'], $res['staffid'], $cat, $report);
																}
														}
						}
							//echo  $markid.' '.$cat.' '.$regulation.' '.$report;
						// var_dump( $result);
							$result['subtype']=$data['subjects']['subtype'];
							$result['regulation']=$res['regulation'];
								$result['staffid']=$res['staffid'];
							echo json_encode($result);
					}
		}
public function answerbookdetails(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->form_validation->set_rules('examdate','examdate','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		  $this->load->view('admin/answerbookdetails');
		} else
		{
	    $date=$this->input->post('examdate');
			$session=$this->input->post('session');
			$this->AM->answerbookdetails($date,$session,$this->session->userdata('cycle'));
    }
	}
}
public function bundlestickers(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->form_validation->set_rules('examdate','examdate','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			$this->load->view('admin/bundlesticker');
		} else
		{
			$date=$this->input->post('examdate');
			$session=$this->input->post('session');
			$this->AM->bundlestickers($date,$session,$this->session->userdata('cycle'));
		}
	}
}
public function absent_reports(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
		$this->load->view('admin/absent_report');
	}
}
public function central_valuation_order_regular(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
		$this->load->view('admin/central_valuation_order_regular');
	}
}
public function central_valuation_order_arrear(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
		$this->load->view('admin/central_valuation_order_arrear');
	}
}
public function revaluation_order(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
		$this->load->view('admin/revaluation_order');
	}
}
public function revaluation_order_online(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
		$this->load->view('admin/revaluation_order_online');
	}
}
public function  central_valuation_regular_pdf(){
		$this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
	$this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
	$this->form_validation->set_rules('board', 'Board', 'trim|required|xss_clean');
	$this->form_validation->set_rules('selected', 'Semester', 'trim|required|xss_clean');
		$this->form_validation->set_rules('staffid', 'Chairman', 'trim|required|xss_clean');
			$this->form_validation->set_rules('startdate', 'Valuation Start Date', 'trim|required|xss_clean');
			$this->form_validation->set_rules('examstartdate', 'Exam Start Date', 'trim|required|xss_clean');
			$this->form_validation->set_rules('examenddate', 'Exam End Date', 'trim|required|xss_clean');
			//	$this->form_validation->set_rules('exam', 'Exam', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
				$startdate=date("d.m.Y",strtotime($this->input->post('startdate')));
				$degree=$this->input->post('degree');
				$board=$this->input->post('board');
				$sem=explode(",",$this->input->post('selected'));
		  	$chairman=$this->input->post('staffid');
				$regulation=$this->input->post('regulation');
				$examstartdate=date("Y-m-d",strtotime($this->input->post('examstartdate')));
				$examenddate=date("Y-m-d",strtotime($this->input->post('examenddate')));
			//	$exam=$this->input->post('exam');
			//	var_dump($sem);
			$this->AM->central_valuation_regular_pdf($regulation,$degree,$board,$sem,$chairman,$startdate,$examstartdate,$examenddate);
	 }
}

public function  central_valuation_arrear(){
		$this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
	$this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
	$this->form_validation->set_rules('board', 'Board', 'trim|required|xss_clean');
	$this->form_validation->set_rules('sem', 'Semester', 'trim|required|xss_clean');
		$this->form_validation->set_rules('chairman', 'Chairman', 'trim|required|xss_clean');
			$this->form_validation->set_rules('startdate', 'Valuation Start Date', 'trim|required|xss_clean');
			$this->form_validation->set_rules('examstartdate', 'Exam Start Date', 'trim|required|xss_clean');
			$this->form_validation->set_rules('examenddate', 'Exam End Date', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
				$startdate=date("d.m.Y",strtotime($this->input->post('startdate')));
				$degree=$this->input->post('degree');
				$board=$this->input->post('board');
				$sem=explode(",",$this->input->post('sem'));
		  	$chairman=$this->input->post('chairman');
				$regulation=$this->input->post('regulation');
				$examstartdate=date("Y-m-d",strtotime($this->input->post('examstartdate')));
				$examenddate=date("Y-m-d",strtotime($this->input->post('examenddate')));
				//var_dump($this->input->post());
			$res=$this->AM->central_valuation_arrear($regulation,$degree,$board,$sem,$chairman,$startdate,$examstartdate,$examenddate);
			echo json_encode($res);
	 }
}
public function  central_valuation_arrear_pdf(){
	$this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
$this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
$this->form_validation->set_rules('board', 'Board', 'trim|required|xss_clean');
$this->form_validation->set_rules('sem', 'Semester', 'trim|required|xss_clean');
	$this->form_validation->set_rules('chairman', 'Chairman', 'trim|required|xss_clean');
		$this->form_validation->set_rules('startdate', 'Valuation Start Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('examstartdate', 'Exam Start Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('examenddate', 'Exam End Date', 'trim|required|xss_clean');
				//$this->form_validation->set_rules('staffs[]', 'Staffids', 'trim|required|xss_clean');
			//	$this->form_validation->set_rules('subject[]', 'Subject', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$startdate=date("d.m.Y",strtotime($this->input->post('startdate')));
		$degree=$this->input->post('degree');
		$board=$this->input->post('board');
		$sem=explode(",",$this->input->post('sem'));
		$chairman=$this->input->post('chairman');
		$regulation=$this->input->post('regulation');
		$examstartdate=date("Y-m-d",strtotime($this->input->post('examstartdate')));
		$examenddate=date("Y-m-d",strtotime($this->input->post('examenddate')));
		$staffid=$this->input->post('staffs');
		$scripts=$this->input->post('scripts');
	//	$subject=$this->input->post('subject');
	//	var_dump($this->input->post('staffs'));
	$res=$this->AM->central_valuation_arrear_pdf($regulation,$degree,$board,$sem,$chairman,$startdate,$examstartdate,$examenddate,$staffid,$scripts);
	 }
}

// public function central_valuation_pdf($regulation,$degree,$board,$sem,$exam,$chairman,$startdate,$examstartdate,$examenddate){
// 	$this->AM->central_valuation_pdf($regulation,$degree,$board,$sem,$exam,$chairman,$startdate,$examstartdate,$examenddate);
// }
public function  revaluation_pdf(){
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		$this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
		$this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
		$this->form_validation->set_rules('board', 'Board', 'trim|required|xss_clean');
		$this->form_validation->set_rules('phase', 'Phase', 'trim|required|xss_clean');
		$this->form_validation->set_rules('staffid', 'Chairman', 'trim|required|xss_clean');
		$this->form_validation->set_rules('startdate', 'Valuation Start Date', 'trim|required|xss_clean');

	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		    $cycle=$this->input->post('cycle');
				$startdate=date("d.m.Y",strtotime($this->input->post('startdate')));
				$degree=$this->input->post('degree');
				$board=$this->input->post('board');
				$phase=$this->input->post('phase');
		  	$chairman=$this->input->post('staffid');
				$regulation=$this->input->post('regulation');
			$this->AM->revaluation_pdf($cycle,$regulation,$degree,$board,$phase,$chairman,$startdate);
	 }
}

public function  revaluation_online_pdf(){
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		$this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
		$this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
		$this->form_validation->set_rules('board', 'Board', 'trim|required|xss_clean');
		$this->form_validation->set_rules('phase', 'Phase', 'trim|required|xss_clean');

	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		    $cycle=$this->input->post('cycle');
				$degree=$this->input->post('degree');
				$board=$this->input->post('board');
				$phase=$this->input->post('phase');
				$regulation=$this->input->post('regulation');
			$this->AM->revaluation_online_pdf($cycle,$regulation,$degree,$board,$phase);
	 }
}
public function central_valuation_evaluator_details(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
$this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
		$this->form_validation->set_rules('examstartdate', 'Exam Start Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('examenddate', 'Exam End Date', 'trim|required|xss_clean');
if($this->form_validation->run()==FALSE){
		$this->load->view('admin/central_valuation_evaluator_details');
}else{
	$degree=$this->input->post('degree');
	$regulation=$this->input->post('regulation');
	$examstartdate=date("Y-m-d",strtotime($this->input->post('examstartdate')));
	$examenddate=date("Y-m-d",strtotime($this->input->post('examenddate')));
  $res=$this->AM->central_valuation_evaluator_details($regulation,$degree,$examstartdate,$examenddate);
	echo json_encode($res);
}
}
}

public function revaluation_evaluator_details(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	$this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
$this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
		$this->form_validation->set_rules('phase', 'Phase', 'trim|required|xss_clean');
if($this->form_validation->run()==FALSE){
		$this->load->view('admin/revaluation_evaluator_details');
}else{
	$cycle=$this->input->post('cycle');
	$degree=$this->input->post('degree');
	$regulation=$this->input->post('regulation');
	$phase=$this->input->post('phase');
  $res=$this->AM->revaluation_evaluator_details($cycle,$regulation,$degree,$phase);
	echo json_encode($res);
}
}
}

public function lab_marks(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/lab_marks');
}
}
public function endsem_tcpc_marks(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/endsem_tcpc_marks');
}
}
public function endsem_arrear_lab_marks_report(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/arrear_lab_project_tcpc_marks');
}
}
public function  tcpc_l50_marks(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/tcpc_l50_marks');

}
}
public function  get_sem_by_cycle(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
					 $degree   = $this->input->post('degree');
					 $res=$this->AM->get_sem_by_cycle($cycle,$degree);
					 echo $res;
    }
}
public function  get_sem_by_cycle_batch_regulation(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
			$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
					 $degree   = $this->input->post('degree');
					 $regulation   = $this->input->post('regulation');
					 $batch   = $this->input->post('batch');
					 $res=$this->AM->get_sem_by_cycle_batch_regulation($cycle,$degree,$regulation,$batch);
					 echo $res;
    }
	}

public function  get_lab_marks(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			$this->form_validation->set_rules('sem','Semester','trim|required|xss_clean');
				$this->form_validation->set_rules('tab','Option','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
					 $degree   = $this->input->post('degree');
					  $sem   = $this->input->post('sem');
						  $tab   = $this->input->post('tab');
					 $res=$this->AM->get_lab_marks($cycle,$degree,$sem,$tab);
					echo json_encode($res);
    }
}
public function get_arrear_lab_project_tcpc_marks(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			$this->form_validation->set_rules('sem','Semester','trim|required|xss_clean');
				$this->form_validation->set_rules('tab','Option','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
					 $degree   = $this->input->post('degree');
					  $sem   = $this->input->post('sem');
						  $tab   = $this->input->post('tab');
					 $res=$this->AM->get_arrear_lab_project_tcpc_marks($cycle,$degree,$sem,$tab);
					echo json_encode($res);
    }
}
public function  get_endsem_tcpc_marks(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			$this->form_validation->set_rules('sem','Semester','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
					 $degree   = $this->input->post('degree');
					  $sem   = $this->input->post('sem');
					 $res=$this->AM->get_endsem_tcpc_marks($cycle,$degree,$sem);
					echo json_encode($res);
    }
}
public function  get_tcpc_l50_marks(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			$this->form_validation->set_rules('sem[]','Semester','trim|required|xss_clean');
				$this->form_validation->set_rules('tab','Option','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
					 $degree   = $this->input->post('degree');
					  $sem   = $this->input->post('sem');
						  $tab   = $this->input->post('tab');
					 $res=$this->AM->tcpc_l50_marks($cycle,$degree,$sem,$tab);
					echo json_encode($res);
    }
}
public function edit_invigilation_details(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/edit_invigilation_details');
}
}
public function get_iv_rooms(){
		$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
		    	$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
					$cycle=$this->input->post('cycle');
					$session=$this->input->post('session');
				 	$res=$this->AM->get_iv_rooms($cycle,$examdate,$session);
			    echo $res;
	   }
}
 public function get_staff_iv(){
	 $res=$this->GM->get_staff_iv();
		echo $res;
 }
  public function get_staff_change_staff(){
	 $res=$this->GM->get_staff_change_staff();
		echo $res;
 }
  public function add_iv_details(){
		$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
 		$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
 		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
 		$this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
			$this->form_validation->set_rules('duty', 'Duty', 'trim|required|xss_clean');
 		if($this->form_validation->run()==FALSE){
 			echo validation_errors();
 		}else{
 		    	$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
 					$cycle=$this->input->post('cycle');
 					$session=$this->input->post('session');
					$roomid=$this->input->post('roomid');
					$staffid=$this->input->post('staffid');
					$duty=$this->input->post('duty');
				//	var_dump($this->input->post());
 				 	$res=$this->AM->add_iv_details($cycle,$examdate,$session,$roomid,$staffid,$duty);
 			    echo json_encode($res);
 	   }
 }
 public function get_iv_details(){
	 $this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	 $this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
	 $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	 if($this->form_validation->run()==FALSE){
		 echo validation_errors();
	 }else{
				 $examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
				 $cycle=$this->input->post('cycle');
				 $session=$this->input->post('session');
				 $res=$this->AM->get_iv_details($cycle,$examdate,$session);
				 echo json_encode($res);
		}
}
public function delete_iv_details(){
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
	$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	$this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
				$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
				$cycle=$this->input->post('cycle');
				$session=$this->input->post('session');
				$staffid=$this->input->post('staffid');
				$res=$this->AM->delete_iv_details($cycle,$examdate,$session,$staffid);
				echo json_encode($res);
	 }
}
 public function upload_invigilation_details_view(){
	 if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

 	echo $this->load->view('403', '', TRUE);
 	die();
 }else{
	$this->load->view('admin/upload_invigilation_details');
}
 }
public function upload_invigilation_details(){
 if (isset($_FILES["file"]["name"])) {
		 if (strpos($_FILES['file']['name'], '.csv')===false) {
				 $res=array('result'=>false,'msg'=>'Please choose valid CSV file');
		 } elseif (strpos($_FILES['file']['name'], '.csv')!==false) {
				 $filename = explode(".csv", $_FILES['file']['name']);
				 $handle = fopen($_FILES['file']['tmp_name'], "r");
				 $limit=0;
				 $noofcol=count(fgetcsv($handle));
					 while($data = fgetcsv($handle,1000,",")){
						 $examdate   =date("Y-m-d",strtotime(trim($data[0])));
						 $session=$data[1];
						 $staffid=$data[2];
						 $type=$data[3];
             $cycle  =$this->session->userdata('cycle');
						 if($type==1){
							 $ses=$examdate.$session;
							 if($this->session->userdata($ses)){
								 $limit=$limit-1;
							 }else{
								 $this->session->set_userdata($ses,$ses);
							 }
						 }
						 $roomid=$this->AM->get_iv_rooms_details($cycle,$examdate,$session,$limit);
				 // echo  $examdate.' '.$session.' '.$staffid.' '.$type.' '.$limit.' '.$roomid.'</br>';
						 if(isset($examdate) && isset($session) && isset($staffid) && isset($type)){
						 $res=$this->AM->upload_invigilation_details($examdate,$session, $cycle,$staffid,$type,$roomid);
						 $limit++;
						 }
					}
			 }
			 echo json_encode($res);
		 }
	 }
	 public function enter_absentess_details(){
		 if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	 	echo $this->load->view('403', '', TRUE);
	 	die();
	 }else{
		 $this->load->view('admin/enter_absentess_details');
	 }
	 }
	 public function save_ab_sa_mp_details(){
		 $this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
			$this->form_validation->set_rules('register_nos[]', 'Block', 'trim|required|xss_clean');
			$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
			$this->form_validation->set_rules('type', 'Type', 'trim|required|xss_clean');
		 if($this->form_validation->run()==FALSE){
			 echo validation_errors();
		 }else{
					 $examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
					 $session=$this->input->post('session');
					 $regnos=$this->input->post('register_nos');
					 $cycle=$this->input->post('cycle');
					  $type=$this->input->post('type');
					 if(empty($regnos)) {
			 				$regnos=array();
			   	}
					 $res=$this->AM->save_ab_sa_mp_details($cycle,$examdate,$session,$regnos,$type);
					echo json_encode($res);
			 }
	 }
	 public function get_ab_sa_mp_details(){
		 $this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
					$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
					$session=$this->input->post('session');
					$cycle=$this->input->post('cycle');
					$res=$this->AM->get_ab_sa_mp_details($cycle,$examdate,$session);
				 echo json_encode($res);
			}
	 }
	 public function delete_ab_sa_mp_details(){
		$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	 $this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		$this->form_validation->set_rules('register_no', 'Register No.', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('subject_code', 'Subject', 'trim|required|xss_clean');
	 if($this->form_validation->run()==FALSE){
		 echo validation_errors();
	 }else{
				 $examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
				 $session=$this->input->post('session');
				 $cycle=$this->input->post('cycle');
				 $register_no=$this->input->post('register_no');
				$subject_code=$this->input->post('subject_code');
				 $res=$this->AM->delete_ab_sa_mp_details($cycle,$examdate,$session,$register_no,$subject_code);
				echo json_encode($res);
		 }
	}
	public function add_staff(){
		$this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
	 $this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
		$this->form_validation->set_rules('desg', 'Designation', 'trim|required|xss_clean');
		$this->form_validation->set_rules('email', 'Email ID', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('dept', 'Department', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('gender', 'Gender', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('category', 'Category', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|xss_clean');
	 if($this->form_validation->run()==FALSE){
		 	$this->load->view('admin/add_staff');
	 }else{
				 $staffid=$this->input->post('staffid');
				 $name=$this->input->post('name');
				 $email=$this->input->post('email');
				 $desg=$this->input->post('desg');
				$dept=$this->input->post('dept');
				 $gender=$this->input->post('gender');
				$category=$this->input->post('category');
				$mobile=$this->input->post('mobile');
				 $res=$this->AM->add_staff($staffid,$name,$gender,$category,$email,$desg,$dept,$mobile);
				echo json_encode($res);
		 }
	}
	public function change_staff(){
		if(!$this->Auth_model->is_auth_user('admin')) {

		echo $this->load->view('403', '', TRUE);
		die();
	}else{
		$this->load->view('admin/change_staff');
	}
	}
	public function change_staff_update(){
    $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		$this->form_validation->set_rules('staffid_old', 'Staff ID', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('subject_code', 'Subject_code', 'trim|required|xss_clean');
		  $this->form_validation->set_rules('staffid_new', 'Department', 'trim|required|xss_clean');
			$this->form_validation->set_rules('markid', 'Mark ID', 'trim|required|xss_clean');
			 $this->form_validation->set_rules('subtype', 'Subject Type', 'trim|required|xss_clean');
			 $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
			 $this->form_validation->set_rules('program', 'Program', 'trim|required|xss_clean');
				$this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
        $this->form_validation->set_rules('sem', 'Sem', 'trim|required|xss_clean');
	 if($this->form_validation->run()==FALSE){
			echo validation_errors();
	 }else{
				 $staffid_new=$this->input->post('staffid_new');
				 $staffid_old=$this->input->post('staffid_old');
				 $subject_code=$this->input->post('subject_code');
				 $markid=$this->input->post('markid');
				 $cycle=$this->input->post('cycle');
				 $regulation=$this->input->post('regulation');
				$subtype=$this->input->post('subtype');
				$program=$this->input->post('program');
				$batch=$this->input->post('batch');
			 $section=$this->input->post('section');
			  $sem=$this->input->post('sem');
				$subtype2=$this->input->post('subtype2');
				 $res=$this->AM->change_staff($staffid_old,$staffid_new,$program,$batch,$section,$sem,$subject_code,$cycle,$markid,$subtype,$subtype2,$regulation);
				echo json_encode($res);
		 }
	}
	public function get_staff_details(){
			$this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
				$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
			if($this->form_validation->run()==FALSE){
	 			echo validation_errors();
	 	 }else{
			 $staffid=$this->input->post('staffid');
			  $cycle=$this->input->post('cycle');
			 $res=$this->AM->get_staff_details($staffid,$cycle);
				echo json_encode($res);
		 }
	}
	public function get_staff_info(){
			$this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
			if($this->form_validation->run()==FALSE){
				echo validation_errors();
		 }else{
			 $staffid=$this->input->post('staffid');
			 $res=$this->GM->get_staff_info($staffid);
			 if($res){
				 echo json_encode(array('result'=>true,'staffid'=>$res['staffid'],'staffname'=>$res['staffname'],'dept' => $res['dept'],'desg'=>$res['desg'],'email'=>$res['email'],'gender'=>$res['gender'],'category'=>$res['category'],'mobile'=>$res['mobile']));
			 }else{
				 echo json_encode(array('result'=>false));
			 }
		 }
	}
	public function get_lock_batchwise(){
		 //$this->session->set_userdata('progress',76);
		$res=$this->AM->get_lock_batchwise();
		  echo json_encode($res);
	}
	public function lock_batchwise(){
		if(!$this->Auth_model->is_auth_user('admin')) {

		echo $this->load->view('403', '', TRUE);
		die();
	}else{
		$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
	$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
	$this->form_validation->set_rules('status','status','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
	$this->load->view('admin/lock_batchwise');
	} else
	{
		$cycle=$this->session->userdata('cycle');
	$program = $this->input->post('program');
	$batch = $this->input->post('batch');
	$section=$this->input->post('section');
	$status=$this->input->post('status');
	$res = $this->AM->lock_batchwise($program,$batch,$section,$status,$cycle);
		echo json_encode($res);
	}
	}
}

			public function lock_semesterwise(){
				if(!$this->Auth_model->is_auth_user('admin')) {

				echo $this->load->view('403', '', TRUE);
				die();
			}else{
				$this->load->view('admin/lock_semesterwise');
			}
		}
			public function get_sem_lock(){
				$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
				$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
					 echo validation_errors();
			} else
			{
				$cycle= $this->input->post('cycle');
	   		$regulation = $this->input->post('regulation');
        $res=$this->AM->get_sem_lock($cycle,$regulation);
				echo $res;
		}
			}
			public function get_degree_lock(){
				$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
				$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
					$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
					 echo validation_errors();
			} else
			{
				$cycle= $this->input->post('cycle');
				$regulation = $this->input->post('regulation');
				$sem = $this->input->post('sem');
				$res=$this->AM->get_degree_lock($cycle,$regulation,$sem);
				echo $res;
		}
			}
			public function get_cat_lock(){
				$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
				$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
					$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
						$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
					 echo validation_errors();
			} else
			{
				$cycle= $this->input->post('cycle');
				$regulation = $this->input->post('regulation');
				$sem = $this->input->post('sem');
				$degree = $this->input->post('degree');
				$res=$this->AM->get_cat_lock($cycle,$regulation,$sem,$degree);
				echo $res;
		}
			}
			public function lock_cat_by_sem(){
				$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
				$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
					$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
						$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
						$this->form_validation->set_rules('cat','CAT','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
					 echo validation_errors();
			} else
			{
				$cycle= $this->input->post('cycle');
				$regulation = $this->input->post('regulation');
				$sem = $this->input->post('sem');
				$degree = $this->input->post('degree');
				$cat = $this->input->post('cat');
				$res=$this->AM->lock_cat_by_sem($cycle,$regulation,$sem,$degree,$cat);
				echo json_encode($res);
		}
			}

			public function nba(){
			      $this->load->view('admin/nba');
			}
			public function nba_data(){
				$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
					$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
						$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
						$this->form_validation->set_rules('option','Option','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
					 echo validation_errors();
			} else
			{

				$regulation = $this->input->post('regulation');
				$branch = $this->input->post('branch');
				$batch = $this->input->post('batch');
				$option = $this->input->post('option');
			$res=$this->RM->nba_data($regulation,$branch,$batch,$option);
			echo json_encode($res);
		}
		//	var_dump($res);
			}
		// public function nba_data($regulation,$branch,$batch,$option){
		// 	$this->AM->nba_data($regulation,$branch,$batch,$option);
		// }
		public function get_nba_data(){
			$this->form_validation->set_rules('tab','tab','trim|required|xss_clean');
				if ($this->form_validation->run() == FALSE) {
						 echo validation_errors();
				}else
			  {
				  	$tab=$this->input->post('tab');
						$res=$this->session->userdata($tab);
          // echo $this->session->userdata($tab);
						//var_dump($this->session->userdata($tab));
					//	print_r($this->session->all_userdata());
						echo $res;
				}
		}
		public function result_analysis(){
		      $this->load->view('admin/result_analysis');
		}


		public function get_batch2(){
			$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
					if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
			          $degree = $this->input->post('degree');
								$res=$this->GM->get_batch($degree);
								echo $res;
					}
		}
		public function get_batch3(){
			$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
			$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
					if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
						     $regulation = $this->input->post('regulation');
			          $degree = $this->input->post('degree');
								$res=$this->GM->get_batch2($regulation,$degree);
								echo $res;
					}
		}
		public function get_batch4(){
			$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
			$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
					if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
								 $regulation = $this->input->post('regulation');
								$degree = $this->input->post('degree');
								$res=$this->GM->get_batch3($regulation,$degree);
								echo $res;
					}
		}
    public function get_quota2(){
				$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
			$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
				$this->form_validation->set_rules('batch','Batch','trim|xss_clean');
					if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
								$regulation = $this->input->post('regulation');
								$degree = $this->input->post('degree');
								$batch=$this->input->post('batch');
								$res=$this->GM->get_quota2($regulation,$degree,$batch);
								echo $res;
					}
		}

		public function result_analysis_data_pdf($cycle,$regulation,$branch,$batch,$sem,$option,$voption,$subject){

			$staffid=$this->session->userdata('username');
			 $status=0;
			if($staffid==20200462){
					$status=1;
				}else{
					if($option==0){
 				     	 $where=array('cycle_date'=>$cycle,'phase >='=>2);
						}else{
								$where=array('cycle_date'=>$cycle,'phase >='=>3);
							}
							$this->db->select('cycle_date');
							$this->db->where($where);
							$msql=$this->db->get('cycle');
					 if($msql->num_rows() ==1){
						 $status=1;
						 }
					}
					if($status){
						   $this->RM->result_analysis_data($cycle,$regulation,$branch,$batch,$sem,$option,$voption,$subject);
					}else{
					  echo "<script>alert('Result Not Published');</script>";
					  }

		}

		public function result_analysis_data_excel(){
				$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
				$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
					$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
					$this->form_validation->set_rules('option','Option','trim|required|xss_clean');
					$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
					//$this->form_validation->set_rules('subject','Subject','trim|required|xss_clean');
					$this->form_validation->set_rules('voption','VOption','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
				 echo validation_errors();
		} else
		{
      $cycle = $this->input->post('cycle');
			$regulation = $this->input->post('regulation');
			$branch = $this->input->post('branch');
			$batch = $this->input->post('batch');
			$sem = $this->input->post('sem');
			$subject = $this->input->post('subject');
			$option = $this->input->post('option');
			$voption = $this->input->post('voption');
			$staffid=$this->session->userdata('username');
			 $status=0;
			 $staffid=$this->session->userdata('username');
				$status=0;
			 if($staffid==20200462){
					 $status=1;
				 }else{
					 if($option==0){
					 $where=array('cycle_date'=>$cycle,'phase >='=>2);
						 }else{
								 $where=array('cycle_date'=>$cycle,'phase >='=>3);
							 }
							 $this->db->select('cycle_date');
							 $this->db->where($where);
							 	$msql=$this->db->get('cycle');
						if($msql->num_rows() ==1){
							$status=1;
							}
					 }
					 if($status){
								$res=$this->RM->result_analysis_data($cycle,$regulation,$branch,$batch,$sem,$option,$voption,$subject);
					 }else{
						 $res=array('result'=>false,'tab'=>'');
						 }
		       echo json_encode($res);
	}
}

public function sublinkupload(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->session->set_userdata('progress', 0);
	$this->load->view('admin/sublinkupload');
}
}
public function upload_sublink_data(){
 $icount=$ucount=0;
 $this->session->set_userdata('progress', 0);
 if (isset($_FILES["file"]["name"])) {
		 if (strpos($_FILES['file']['name'], '.csv')===false) {
				 $result=false;
				 $status=0;
				 $msg='Please choose valid CSV file';
		 } elseif (strpos($_FILES['file']['name'], '.csv')!==false) {
				 $total= fopen($_FILES['file']['tmp_name'], "r");
				 $filename = explode(".csv", $_FILES['file']['name']);
				 $handle = fopen($_FILES['file']['tmp_name'], "r");
				 $noofcol=count(fgetcsv($handle));
				 //$total=0;
				 $fp = file($_FILES['file']['tmp_name']);
					$total=count($fp)-1;
					 $i=1;
					 while($data = fgetcsv($handle,1000,",")){
						 $program=trim($data[0]);
						 $batch=trim($data[1]);
						 $regulation=trim($data[2]);
						 $section=trim($data[3]);
						 $subject_code=trim($data[4]);
						 $staffid   =trim($data[5]);
						 $sem=trim($data[6]);
						 $subtype=trim($data[7]);
						 $coordinator=trim($data[8]);
						 $type=trim($data[9]);
						 $cycle  =date("Y-m-d",strtotime(trim($data[10])));
							 $res=$this->AM->upload_sublink_data($program,$batch,$regulation,$section,$subject_code,$staffid,$sem,$subtype,$coordinator,$type,$cycle);
							 if ($res['result']==true) {
								 if ($res['status']==1) {
										 $icount++;
								 } elseif ($res['status']==2) {
										 $ucount++;
								 }
								 $progress =round(($i/$total) * 100);
								 $this->session->set_userdata('progress', $progress);
								$i++;
							 }


				 }
				 if($icount  >0 || $ucount >0){
						 $msg='Sublink Data Uploaded Successfully!';
						 $result=true;
				 }else{
					 $result=false;
					 $msg='Sorry! File upload failed';
				 }

			 }
			 echo json_encode(array('result'=>$result,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount));
		 }
	 }
	 public function generate_markid(){
		 if(!$this->Auth_model->is_auth_user('admin')) {

	 	echo $this->load->view('403', '', TRUE);
	 	die();
	 }else{
		 $this->load->view('admin/markid');
	 }
	 }
	 public function custom_results(){
		 if(!$this->Auth_model->is_auth_user('admin')) {

	 	echo $this->load->view('403', '', TRUE);
	 	die();
	 }else{
		 $this->load->view('admin/custom_results');
	 }
	 }
	 public function custom_results_pdf(){
	  $this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('regno[]','Register Nos','trim|required|xss_clean');
		$this->form_validation->set_rules('sem[]','Semesters','trim|required|xss_clean');
		$this->form_validation->set_rules('result','Result','trim|required|xss_clean');
		$this->form_validation->set_rules('option','Option','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
				 echo validation_errors();
		} else
		{
		$cycle = $this->input->post('cycle');
		$degree = $this->input->post('degree');
		$batch = $this->input->post('batch');
		$regno = $this->input->post('regno');
		$sem = $this->input->post('sem');
		$option = $this->input->post('option');
		$result = $this->input->post('result');
		$res=$this->AM->custom_results_pdf($cycle,$degree,$batch,$regno,$sem,$result,$option);
		echo json_encode($res);
	 }
	}
	public function custom_results_send(){
	 $this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	 $this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
	 $this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
	 $this->form_validation->set_rules('regno[]','Register Nos','trim|required|xss_clean');
	 $this->form_validation->set_rules('sem[]','Semesters','trim|required|xss_clean');
	 $this->form_validation->set_rules('result','Result','trim|required|xss_clean');
	 if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
	 } else
	 {
	 $cycle = $this->input->post('cycle');
	 $degree = $this->input->post('degree');
	 $batch = $this->input->post('batch');
	 $regno = $this->input->post('regno');
	 $sem = $this->input->post('sem');
	 $result = $this->input->post('result');
	 $res=$this->AM->custom_results_send($cycle,$degree,$batch,$regno,$sem,$result);
	 echo json_encode($res);
	}
 }
 public function invigilator_claim(){
	 if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

 	echo $this->load->view('403', '', TRUE);
 	die();
 }else{
	 $this->load->view('admin/invigilator_claim');
 }
 }
 public function get_invigilator_claim(){
	 $this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	 $this->form_validation->set_rules('startdate','StartDate','trim|required|xss_clean');
	 $this->form_validation->set_rules('enddate','EndDate','trim|required|xss_clean');
	 if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
	 } else
	 {
	 $cycle = $this->input->post('cycle');
	 $start = $this->input->post('startdate');
	 $end = $this->input->post('enddate');
	 $res=$this->AM->get_invigilator_claim($cycle,$start,$end);
	 echo json_encode($res);
  }
  }
	public function delete_course_registration(){
		if(!$this->Auth_model->is_auth_user('admin')) {

		echo $this->load->view('403', '', TRUE);
		die();
	}else{
		$this->form_validation->set_rules('regno', 'Register No', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('sem', 'Semester', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
	 if($this->form_validation->run()==FALSE){
		 $this->load->view('admin/delete_course_registration');
	 }else{
		  $regno=$this->input->post('regno');
			$sem=$this->input->post('sem');
			$subcode=$this->input->post('subject');
			$res=$this->AM->delete_course_registration($regno,$subcode,$sem);
			echo json_encode($res);
	 }
 }
	}
	public function get_student_course_registration(){

		  $this->form_validation->set_rules('regno', 'Register No', 'trim|required|xss_clean');
		    $this->form_validation->set_rules('sem', 'Semester', 'trim|required|xss_clean');
		  if($this->form_validation->run()==FALSE){
		    echo validation_errors();
		  }else{
		     $regno=$this->input->post('regno');
		      $sem=$this->input->post('sem');
					$res=$this->AM->get_student_course_registration($regno,$sem);
					echo json_encode($res);

		}
	}
	public function delete_marks_entry(){
		if(!$this->Auth_model->is_auth_user('admin')) {

		echo $this->load->view('403', '', TRUE);
		die();
	}else{
		$this->load->view('admin/delete_marks_entry');
	}
	}
	public function del_marks_entry(){
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		$this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
		 $this->form_validation->set_rules('subject_code', 'Subject_code', 'trim|required|xss_clean');
			$this->form_validation->set_rules('markid', 'Mark ID', 'trim|required|xss_clean');
			 $this->form_validation->set_rules('subtype', 'Subject Type', 'trim|required|xss_clean');
			 $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
			  $this->form_validation->set_rules('option', 'Option', 'trim|required|xss_clean');
	 if($this->form_validation->run()==FALSE){
			echo validation_errors();
	 }else{
				 $staffid=$this->input->post('staffid');
				 $subject_code=$this->input->post('subject_code');
				 $markid=$this->input->post('markid');
				 $cycle=$this->input->post('cycle');
				 $regulation=$this->input->post('regulation');
				$subtype=$this->input->post('subtype');
				$option=$this->input->post('option');
				 $res=$this->AM->del_marks_entry($staffid,$subject_code,$cycle,$markid,$subtype,$regulation,$option);
				echo json_encode($res);
		 }
	}
	public function update_subcode(){
		$this->db->select('distinct(markid)');
		$this->db->where('cycle','2024-11-01');
		$query=$this->db->get('sublink');
		$n=0;
		foreach ($query->result() as $row) {
			$markid=$row->markid;
			$this->db->select('*');
			$this->db->where('markid',$markid);
			$query2=$this->db->get('sublink');
			foreach ($query2->result() as $row2) {
				$subject_code=$row2->subcode;
				$regulation=$row2->regulation;
				$subject=$this->GM->get_subject_info($subject_code);
				$type=$subject['subtype'];

				if($type=='theory' || $type=='ncc')
        {
						 if($subject_code=='UGE2177'){
							 $this->db->set('subject_code',$subject_code);
							 $this->db->where('markid',$markid);
							 $this->db->update('internal_marks_eg');

							 $this->db->set('subject_code',$subject_code);
							 $this->db->where('markid',$markid);
							 $this->db->update('attendance_eg');
						 }else{
							 $this->db->set('subject_code',$subject_code);
							 $this->db->where('markid',$markid);
							 $this->db->update('internal_marks_r2021');

							 $this->db->set('subject_code',$subject_code);
							 $this->db->where('markid',$markid);
							 $this->db->update('internal_marks_r2018');

							 $this->db->set('subject_code',$subject_code);
							 $this->db->where('markid',$markid);
							 $this->db->update('attendance_r2021');

							 $this->db->set('subject_code',$subject_code);
							 $this->db->where('markid',$markid);
							 $this->db->update('attendance_r2018');

						 }

						 $this->db->set('subject_code',$subject_code);
						 $this->db->where('markid',$markid);
						 $this->db->update('sat_marks');

						 $this->db->set('subject_code',$subject_code);
						 $this->db->where('markid',$markid);
						 $this->db->update('attendance_sat');

						 $this->db->set('subject_code',$subject_code);
						 $this->db->where('markid',$markid);
						 $this->db->update('assignment_marks');

						 $this->db->set('subject_code',$subject_code);
						 $this->db->where('markid',$markid);
						 $this->db->update('assignment_status');

				// code...
					}else if($type=='lab' || $type=='project'){

						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('internal_marks_lab');

						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('attendance_lab');

						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('esemlab_marks');

						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('esemlab_status');

						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('esem_arrearlab_marks');

						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('arrearlab_status');
					}else{
						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('internal_marks_general');

						$this->db->set('subject_code',$subject_code);
						$this->db->where('markid',$markid);
						$this->db->update('attendance_general');


					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('sat_marks');

					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('attendance_sat');

					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('assignment_marks');

					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('assignment_status');

					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('esem_arrearlab_marks');

					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('arrearlab_status');

					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('endsem_tcpc_lab_marks');

					$this->db->set('subject_code',$subject_code);
					$this->db->where('markid',$markid);
					$this->db->update('endsem_tcpc_lab_status');
					}
			// code...
		}
		$n++;
	}
	echo $n." rows updated";
}
public function faculty_details(){
	$this->load->view('admin/faculty_details');
}
public function get_faculties_details(){
	$this->form_validation->set_rules('key', 'Key Name', 'trim|required|xss_clean');
if($this->form_validation->run()==FALSE){
echo validation_errors();
}else{
	 $key=$this->input->post('key');
	 $res=$this->AM->get_faculties_details($key);
	echo json_encode($res);
}
}

public function consolidated_subject_list(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/consolidated_subject_list');
}
}
public function get_consolidated_subject_list(){
$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
if($this->form_validation->run()==FALSE){
    echo validation_errors();
}else{
   	$cycle=$this->input->post('cycle');
   	$res=$this->AM->consolidated_subject_list($cycle);
    echo json_encode($res);
}
}

public function move_course_registration(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/move_course_registration');
}
}
public function get_move_course_registration(){
    $this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
    $this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
		$cycle=$this->input->post('cycle');
		$regno=$this->input->post('regno');
    $batch=$this->input->post('batch');
    $degree=$this->input->post('degree');
  	if(empty($regno)) {
				$regno=array();
  	}
		$res=$this->AM->move_course_registration($cycle,$degree,$batch,$regno);
			echo json_encode($res);

		}
}
public function active_users(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
		$this->load->view('admin/active_users');
	}
}
public function get_active_users(){
	$res=$this->AM->get_active_users();
		echo json_encode($res);
}
public function delete_sublink(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->session->set_userdata('progress',0);
	$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		$this->load->view('admin/delete_sublink');
	}else{
	$cycle=$this->input->post('cycle');
	$res=$this->AM->delete_sublink($cycle);
		echo json_encode($res);
}
}
}
public function noupload_reupload_photo(){
	if(!$this->Auth_model->is_auth_user('admin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
  $this->load->view('admin/noupload_reupload_photo');
}
}
public function get_noupload_reupload_photo(){
    $this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
    $this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
		  $this->form_validation->set_rules('type', 'Type', 'trim|required|xss_clean');
			 $this->form_validation->set_rules('option', 'Option', 'trim|required|xss_clean');
					 $this->form_validation->set_rules('last_date', 'Last Date', 'trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
		$regno=$this->input->post('regno');
    $batch=$this->input->post('batch');
    $degree=$this->input->post('degree');
		$type=$this->input->post('type');
			$option=$this->input->post('option');
				$last_date=$this->input->post('last_date');
  	if(empty($regno)) {
				$regno=array();
				  // var_dump($this->input->post());
  	}
					$res=$this->AM->get_noupload_reupload_photo($degree,$batch,$type,$last_date,$regno,$option);


		echo json_encode($res);
		}
}
public function get_consolidated_subjects_students_list(){
               $this->form_validation->set_rules('tab','tab','trim|required|xss_clean');
				if ($this->form_validation->run() == FALSE) {
						 echo validation_errors();
				}else
			  {
				  	$tab=$this->input->post('tab');
				$res=$this->session->userdata($tab);
						echo $res;
				}
}


public function consolidated_result_analysis(){
	if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$this->load->view('admin/consolidated_result_analysis');
}
}
public function get_consolidated_result_analysis(){
$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
if($this->form_validation->run()==FALSE){
    echo validation_errors();
}else{
   	$cycle=$this->input->post('cycle');
   	$res=$this->RM->consolidated_result_analysis($cycle);
    echo json_encode($res);
}
}
// public function jk(){
// 	  $this->session->set_userdata('ko','03');
//
// 		echo  $this->session->userdata('ko');
// }


}
