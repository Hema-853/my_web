<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
Class Seating extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('Auth_model');
		if($this->Auth_model->is_logged_in('staff')) {
		    if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin') && !$this->Auth_model->is_auth_user('tadmin') && !$this->Auth_model->is_auth_user('clerk')) {
				//print_r($this->session);
				echo $this->load->view('404', '', TRUE);
				die();
			}
		} else {
			redirect('login');
		}
		$this->load->model('Admin_model', 'AM');
		$this->load->model('Staff_model', 'SM');
		$this->load->model('General_model', 'GM');
    $this->load->model('Seating_model');
	}
public function seating(){
	$this->load->view('seating/seating');
}
public function copy_seating(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
	$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
	$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
	$this->form_validation->set_rules('sem','Semester','trim|required|xss_clean');
	$this->form_validation->set_rules('selected','Subjects','trim|required|xss_clean');
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
	$this->load->view('seating/copy_seating');
	}else{
	$cycle=$this->input->post('cycle');
	$degree=$this->input->post('degree');
	$branch=$this->input->post('branch');
	$batch=$this->input->post('batch');
	$sem=$this->input->post('sem');
	$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
	$session=$this->input->post('session');
	$subjects= explode(',', $this->input->post('selected'));
	if(empty($subjects)) {
			$subjects=array();;
				// var_dump($this->input->post());
	}
//   var_dump($this->input->post());
	$res=$this->Seating_model->copy_seating($cycle,$degree,$branch,$batch,$sem,$subjects,$examdate,$session);
	echo json_encode($res);
	}
}
public function get_exams(){
	$this->form_validation->set_rules('date','Date','trim|required|xss_clean');
	$this->form_validation->set_rules('session','Session','trim|required|xss_clean');
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	$this->form_validation->set_rules('type','Exam Type','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
		} else
		{
			$date=date("Y-m-d",strtotime($this->input->post('date')));
			$session=$this->input->post('session');
			$type=$this->input->post('type');
			$cycle=$this->input->post('cycle');
		//	echo	$cycle;
			$res=$this->Seating_model->get_exams($cycle,$session,$date,$type);
				//$res=$this->Seating_model->get_exams($cycle,$session,$date);
			echo $res;
		}
}
public function get_sem_for_copy_seatings(){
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
	$res=$this->GM->get_sem_for_copy_seatings($cycle,$branch,$batch);
	echo $res;
}
}
public function get_exams_for_copy_seatings(){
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
						$sem = $this->input->post('sem');
						$res=$this->Seating_model->get_exams_for_copy_seatings($cycle,$branch,$batch,$sem);
						echo $res;
			}
}
public function get_blocks(){
	$res=$this->Seating_model->get_blocks();
	echo $res;
}
public function get_blocks_for_reports(){
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
		} else
		{
			$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
			$session=$this->input->post('session');
			$cycle=$this->input->post('cycle');
			$res=$this->Seating_model->get_blocks_for_reports($cycle,$examdate,$session);
			echo $res;
		}
}

public function get_blocks_custom(){
			$res=$this->Seating_model->get_blocks_custom();
			echo $res;
}
public function get_rooms(){
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
	$this->form_validation->set_rules('block[]','Block IDs','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
		} else
		{
			$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
			$session=$this->input->post('session');
	  	$block_id=$this->input->post('block');
			$res=$this->Seating_model->get_rooms($block_id,$examdate,$session);
			echo $res;
		}
}
public function get_block_rooms(){
		$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
		$this->form_validation->set_rules('block', 'block', 'trim|required|xss_clean');
		$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
		    	$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
	      	$block=$this->input->post('block');
					$cycle=$this->input->post('cycle');
					$session=$this->input->post('session');
				 	$res=$this->Seating_model->get_block_rooms($cycle,$examdate,$session,$block);
			    echo $res;
	   }
}
public function arrange_seats(){
	  $this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
		$this->form_validation->set_rules('selected[]', 'Subjects', 'trim|required|xss_clean');
		$this->form_validation->set_rules('block[]', 'Block', 'trim|required|xss_clean');
		$this->form_validation->set_rules('room[]', 'Rooms', 'required|xss_clean');
		$this->form_validation->set_rules('strength', 'Strength', 'trim|required|xss_clean');
		$this->form_validation->set_rules('roomid', 'Room ID', 'trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('type','Type','trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
		$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
		$session=$this->input->post('session');
		$subject= explode(',', $this->input->post('selected'));
		$block=$this->input->post('block');
		$rooms=$this->input->post('room');
		$roomid=$this->input->post('roomid');
		$strength=$this->input->post('strength');
		$total=$this->input->post('tstrength');
		$total_strength=$this->input->post('total');
		$cycle=$this->input->post('cycle');
		$exception=$this->input->post('exception');
		$type=$this->input->post('type');
  	if(empty($exception)) {
				$exception=array();;
				  // var_dump($this->input->post());
  	}
  //   var_dump($this->input->post());
	//	echo 'strength:'.$strength.' total:'.$total.' total_strength:'.$total_strength.'</br>';
		$res=$this->Seating_model->arrange_seats($cycle,$examdate,$session,$subject,$block,$rooms,$roomid,$strength,$total,$exception,$type);
		echo json_encode($res);
		}
}
public function confirm_rooms(){
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
//	$this->form_validation->set_rules('block[]', 'Block', 'trim|required|xss_clean');
		$this->form_validation->set_rules('crooms', 'Rooms', 'trim|required|xss_clean');
			$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{

	    	$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
	    	$session=$this->input->post('session');
      //	$block=$this->input->post('block');
	      $rooms=$this->input->post('crooms');
				$cycle=$this->input->post('cycle');
			 	$res=$this->Seating_model->confirm_rooms($cycle,$examdate,$session,$rooms);
			 echo json_encode($res);
   }
}
public function disp_seating($tab){
	echo $tab;
}
public function view_allotted_rooms(){
	$this->load->view('seating/view_allotted_rooms');
}
public function delete_seating(){
	$this->load->view('seating/delete_seating');
}
public function get_allotted_rooms(){
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
			$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
				$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
				$session=$this->input->post('session');
				$cycle=$this->input->post('cycle');
				$res=$this->Seating_model->get_allotted_rooms($cycle,$examdate,$session);
			 echo json_encode($res);
	 }
}
public function delete_rooms(){
	$this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
	$this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
		$this->form_validation->set_rules('block', 'block', 'trim|required|xss_clean');
	//		$this->form_validation->set_rules('room', 'room', 'trim|required|xss_clean');
			$this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
	    	$examdate=date("Y-m-d",strtotime($this->input->post('examdate')));
      	$block=$this->input->post('block');
	      $room=$this->input->post('room');
				$cycle=$this->input->post('cycle');
				$session=$this->input->post('session');
			 	$res=$this->Seating_model->delete_rooms($cycle,$examdate,$session,$block,$room);
			 echo json_encode($res);
   }
}
public function rooms_report($cycle,$examdate,$session,$block){
				$this->Seating_model->rooms_report($cycle,date("Y-m-d",strtotime($examdate)),$session,$block);
}
public function block_report($cycle,$examdate,$session,$block){
				$this->Seating_model->block_report($cycle,date("Y-m-d",strtotime($examdate)),$session,$block);
}
public function  seating_reports(){
	$this->load->view('seating/seating_report');
}
public function seating_numbers(){
		$this->load->view('seating/seating_numbers');
}
public function print_seating_numbers(){
	$this->form_validation->set_rules('room','No of Room','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else{
					$rooms=$this->input->post('room');
					$nos=$rooms*25;
					$noofpage=ceil($nos/21);
				$this->Seating_model->print_seating_numbers($noofpage);
		}
}
public function hall_wise_absentees_report_pdf($cycle,$examdate,$session,$block){
	$this->Seating_model->hall_wise_absentees_report_pdf($cycle,date("Y-m-d",strtotime($examdate)),$session,$block);
}
// public function qp_opening_form_pdf($cycle,$examdate,$session,$block){
// 		$this->Seating_model->qp_opening_form_pdf($cycle,date("Y-m-d",strtotime($examdate)),$session,$block);
// }
public function absentees_statement_pdf($cycle,$examdate,$session){
		$this->Seating_model->absentees_statement_pdf($cycle,date("Y-m-d",strtotime($examdate)),$session);
}
public function consolidated_absentees_statement_pdf($cycle,$examdate,$session){
		$this->Seating_model->consolidated_absentees_statement_pdf($cycle,date("Y-m-d",strtotime($examdate)),$session);
}
public function daywise_abstract_pdf($cycle,$examdate,$session){
		$this->Seating_model->daywise_abstract_pdf($cycle,date("Y-m-d",strtotime($examdate)),$session);
}
public function despatch_of_answer_paper_packets($cycle,$examdate,$session){
		$this->Seating_model->despatch_of_answer_paper_packets($cycle,date("Y-m-d",strtotime($examdate)),$session);
}
public function quesition_paper_cover($cycle,$examdate,$session){
	$this->Seating_model->quesition_paper_cover($cycle,date("Y-m-d",strtotime($examdate)),$session);
}
}
?>
