<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Parents extends CI_Controller
{
	public function __construct() {
		parent::__construct();
		$this->load->model('Auth_model');
		if($this->Auth_model->is_logged_in_parent()) {
			if(!$this->Auth_model->is_auth_user('parent')) {
				echo $this->load->view('404', '', TRUE);
				die();
			}
		} else {
			redirect('Home');
		}
		 $this->load->model('Auth_model','AU');
		 $this->load->model('General_model','GM');
		 $this->load->model('Student_model','SM');
		 $this->cycle = $this->GM->get_cycle();
    }
		public function index()
		{
				$this->dashboard();
		}
		public function get_cycle(){
			$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
			if($this->form_validation->run()==FALSE){
				echo validation_errors();
			}else{
				$regno=$this->input->post('regno');
		   	$res=$this->SM->get_semesters($regno);
		  	echo $res;
		}
		}
	public function dashboard(){
		if($this->AU->is_logged_in_parent()) {
	     if( $this->AU->is_auth_user('parent')){
					 redirect('Parents/profile');
			}else {
				echo $this->load->view('404', '', TRUE);
				die();
			}
		} else {
			//var_dump($this->session);
			redirect('Home');
		}
	}
	public function profile(){
		//var_dump($this->session);
		$username=$this->session->userdata('username');
		$res=$this->GM->get_student_info($username);
		if($res['digital_id']=='' || $res['digital_id']==NULL)
			$data['digital_id']='-';
		else
			$data['digital_id']=$res['digital_id'];
		$data['regno']=$res['register_no'];
		$data['name']=$res['name'];
		$data['dob']=date("d.m.Y",strtotime($res['dob']));
		$data['program']=$res['program'];
		$data['gender']=$res['gender'];
		$data['dept']=$res['dept'];
		$data['batch']=$res['year_of_joining'];
		$data['regulation']=$res['regulation'];
		$data['admission_mode']=$res['admission_mode'];
		 $data['section_I']=$res['section_I'];
		if($res['section']=='' || $res['section']==NULL)
		  $data['section']='-';
		else
		  $data['section']=$res['section'];
		$data['email']=$res['email'];
		if($res['aadhar']==0 || $res['aadhar']==NULL)
		   $data['aadhar']='-';
		else
		   $data['aadhar']=$res['aadhar'];
				$this->load->view('Parent/profile',$data);
	}

public function get_session(){
	$regno=$this->session->userdata('username');
	$res=$this->SM->get_session_parent($regno);
	echo $res;
}
// public function get_gpa(){
// 	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
// 	$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
// 	if($this->form_validation->run()==FALSE){
// 		echo validation_errors();
// 	}else{
// 		$regno=$this->input->post('regno');
// 		$session=$this->input->post('session');
// 		$res=$this->SM->get_gpa($regno,$session,1);
// 		echo json_encode($res);
// 	}
// }
public function get_gpa(){

		$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
		$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
			$regno=$this->input->post('regno');
			$session=$this->input->post('session');

			 if($this->session->userdata('cycle') != $session){
                 //$session='1970-05-01';
				}
			if(strlen($regno)==13){
			$program=substr($regno,6,-3);
			}else{
			$program=substr($regno,2,-3);
			}
				$student=$this->GM->get_student_info($regno);
				$this->db->select('max(semester) as sem');
				$this->db->where('register_no',$regno);
				$query=$this->db->get('student_course_registration');
				if($query->num_rows() >0){
					$sem=$query->row()->sem;
				}
				if($sem==1){
						$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],NULL, $session);
				}else{
						$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section'], $session);
				}


			if($result){
				$res=$this->SM->get_gpa($regno,$session);
					echo json_encode($res);
			}else{
					echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
			}
		}

}

public function cat_marks(){
			$this->load->view('Parent/cat_marks');
}
public function get_cat(){

	$this->form_validation->set_rules('cycle','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
 $regno=$this->session->userdata('username');
 $cycle=$this->input->post('cycle');
	$res=$this->SM->get_cat($regno,$cycle);
  echo $res;
}
}
public function get_cat_marks(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
	$this->form_validation->set_rules('cat','cat','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$regno=$this->input->post('regno');
		$session=$this->input->post('session');
		$cat=$this->input->post('cat');
		if(strlen($regno)==13){
		$program=substr($regno,6,-3);
		}else{
		$program=substr($regno,2,-3);
		}
		  $student=$this->GM->get_student_info($regno);
			$this->db->select('max(semester) as sem');
			$this->db->where('register_no',$regno);
			$query=$this->db->get('student_course_registration');
			if($query->num_rows() >0){
				$sem=$query->row()->sem;
			}
			if($sem==1){
					//$result=$this->GM->get_cat_publish($program,$student['year_of_joining'],$student['section_I'], $this->session->userdata('cycle'),$cat);
					$result=$this->GM->get_cat_publish($program,$student['year_of_joining'],NULL, $this->session->userdata('cycle'),$cat);
			}else{
					$result=$this->GM->get_cat_publish($program,$student['year_of_joining'],$student['section'], $this->session->userdata('cycle'),$cat);
			}


		if($result){
			$res=$this->SM->get_cat_marks($session,$regno,$cat);
		  	echo json_encode($res);
		}else{
			 	echo json_encode(array('result'=>false,'msg'=>'Disabled!'));
		}
	}
}
public function final_internal_marks(){
		$this->load->view('Parent/final_internal_marks');
}
public function get_final_internal_marks(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$regno=$this->input->post('regno');
		$session=$this->input->post('session');
		if(strlen($regno)==13){
		$program=substr($regno,6,-3);
		}else{
		$program=substr($regno,2,-3);
		}
			$student=$this->GM->get_student_info($regno);
			$this->db->select('max(semester) as sem');
			$this->db->where('register_no',$regno);
			$query=$this->db->get('student_course_registration');
			if($query->num_rows() >0){
				$sem=$query->row()->sem;
			}
			if($sem==1){
					$result=$this->GM->get_internal_marks_publish($program,$student['year_of_joining'],NULL, $this->session->userdata('cycle'));
			}else{
					$result=$this->GM->get_internal_marks_publish($program,$student['year_of_joining'],$student['section'], $this->session->userdata('cycle'));
			}


		if($result){
			$res=$this->SM->final_internal_marks($regno,$session);
				echo json_encode($res);
		}else{
				echo json_encode(array('result'=>false,'msg'=>'Disabled!'));
		}
	}
}
public function endsem_results(){
			$this->load->view('Parent/endsem_results');

}
public function get_esem_result(){

		$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
		$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{

				$regno=$this->input->post('regno');
				$cycle=$this->input->post('session');
				 if($this->session->userdata('cycle') != $cycle){
                 //$cycle='1970-05-01';
				}

					$student=$this->GM->get_student_info($regno);
					$program=$student['program'];
					$degree=$student['degree'];
					$this->db->select('max(semester) as sem');
					$this->db->where('register_no',$regno);
					$query=$this->db->get('student_course_registration');
					if($query->num_rows() >0){
						$sem=$query->row()->sem;
					}
					if($sem==1){
							$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section_I'], $cycle);
					}else{
							$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section'],$cycle);
					}


				if($result){
	        /* $batch=$student['year_of_joining'];
					  if($degree=='B.E.' || $degree=='B.Tech.'){
							if($batch < 2021){
								$this->db->select("*");
								$this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$cycle));
								$query2=$this->db->get('dummyno');
								if($query2->num_rows()==0){
							 $res=$this->SM->get_gpa($regno,	$cycle);
					 //	$res=$this->SM->get_esem_result($regno,$session);
							 echo json_encode($res);
						 }else{
							 echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
						 }
							}else if($batch == 2021){
								$this->db->select('distinct(a.semester)');
								$this->db->from('student_course_registration a');
								$this->db->join('mapping b','a.registration_id=b.registration_id');
								$this->db->where(array('a.semester <='=>6,'a.register_no'=>$regno,'b.exam_registration_date'=>$cycle));
								$query=$this->db->get();
							//	echo $this->db->last_query();
								if($query->num_rows() >0){
									echo json_encode(array('result'=>false,'msg'=>'Access Denied!','cgpa'=>'','cycle'=>''));
								}else{
									$this->db->select("*");
								 $this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$cycle));
								 $query2=$this->db->get('dummyno');
								 if($query2->num_rows()==0){
								$res=$this->SM->get_gpa($regno,	$cycle);
						//	$res=$this->SM->get_esem_result($regno,$session);
								echo json_encode($res);
							}else{
								echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
							}
								}

							}else if($batch  > 2021){
								echo json_encode(array('result'=>false,'msg'=>'Access Denied!','cgpa'=>'','cycle'=>''));
							}

						}else if($degree=='M.E.' || $degree=='M.Tech.' || $degree=='M.B.A.' ){

							 $this->db->select('distinct(a.semester)');
							 $this->db->from('student_course_registration a');
							 $this->db->join('mapping b','a.registration_id=b.registration_id');
							 $this->db->where(array('a.semester <='=>2,'a.register_no'=>$regno,'b.exam_registration_date'=>$cycle));
							 $query=$this->db->get();
							 if($query->num_rows() >0){
								 echo json_encode(array('result'=>false,'msg'=>'Access Denied!','cgpa'=>'','cycle'=>''));
							 }else{
								 $this->db->select("*");
								$this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$cycle));
								$query2=$this->db->get('dummyno');
								if($query2->num_rows()==0){
							 $res=$this->SM->get_gpa($regno,	$cycle);
					 //	$res=$this->SM->get_esem_result($regno,$session);
							 echo json_encode($res);
						 }else{
							 echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
						 }
							 }


						}else{

							echo json_encode(array('result'=>false,'msg'=>'Access Denied!','cgpa'=>'','cycle'=>''));
						}

                     */
					$res2=$this->SM->result_viewed($regno,$cycle,'parent_regular_result_viewed');
					 $res=$this->SM->get_gpa($regno,$cycle);
                  echo json_encode($res);

				}else{
						echo json_encode(array('result'=>false,'msg'=>'Access Denied!','cgpa'=>'','cycle'=>''));
				}
				exit();
		}

}
public function academic_details(){
	$this->load->view('Parent/academic_details');
}
public function get_academic_report(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$regno=$this->input->post('regno');
		$cycle=$this->input->post('session');
		if($this->session->userdata('cycle') != $cycle){
         //$cycle='1970-05-01';
		}

			if(strlen($regno)==13){
			$program=substr($regno,6,-3);
			}else{
			$program=substr($regno,2,-3);
			}
				$student=$this->GM->get_student_info($regno);
				$this->db->select('max(semester) as sem');
				$this->db->where(array('register_no'=>$regno,'registration_date'=>$cycle));
				$query=$this->db->get('student_course_registration');
				if($query->num_rows() >0){
					$sem=$query->row()->sem;
				}
	    	$esem=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section'], $cycle);

				$result=$this->GM->get_academic_report_publish($program,$student['year_of_joining'],$student['section'],$student['regulation']);


				if($esem){
					if($result){
					 //$this->db->select("*");
					// $this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$this->session->userdata('cycle')));
					// $query2=$this->db->get('dummyno');
				//	 if($query2->num_rows()==0){

						 $res=$this->SM->get_academic_details($regno,$sem,$cycle);
							 echo json_encode($res);
				 //}else{
					// echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
				// }

			 }else{
					 echo json_encode(array('result'=>false,'msg'=>'Disabled!'));
			 }

				}else{
					 echo json_encode(array('result'=>false,'msg'=>'Disabled!'));
				}


    }

}
public function revaluation_results(){
		$this->load->view('Parent/revaluation_results');


}
public function get_revaluation_result(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$regno=$this->input->post('regno');
		$cycle=$this->input->post('session');
		if(strlen($regno)==13){
		$program=substr($regno,6,-3);
		}else{
		$program=substr($regno,2,-3);
		}
			$student=$this->GM->get_student_info($regno);
			$this->db->select('max(a.semester) as sem');
			$this->db->from('student_course_registration a');
			$this->db->join('mapping b','a.registration_id=b.registration_id');
			$this->db->join('marks c','b.dummyno=b.dummyno');
			$this->db->where('a.register_no',$regno);
			$query=$this->db->get();
			//print_r($this->db->last_query());
			if($query->num_rows() >0){
				$sem=$query->row()->sem;
			}
			if($sem==1){
					$result=$this->GM->get_reval_result_publish($program,$student['year_of_joining'],NULL,$cycle);
			}else{
					$result=$this->GM->get_reval_result_publish($program,$student['year_of_joining'],$student['section'], $cycle);
			}


		if($result){
			$res2=$this->SM->result_viewed($regno,$cycle,'parent_revaluation_result_viewed');
			$res=$this->SM->revaluation_result($regno,$cycle);
				echo json_encode($res);
		}else{
				echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
		}
	}
}

public function exam_seatings(){
	$this->load->view('parent/exam_seatings');
}
public function get_exam_seatings(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('session','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$regno=$this->input->post('regno');
		$cycle=$this->input->post('session');
	 $res=$this->SM->get_exam_seatings($regno,$cycle);
	 echo json_encode($res);
 }
}
public function ko(){
  $overalRA=$this->GM-> get_registered_credits_sem(201002002,6);
echo $overalRA;
}
}
?>
