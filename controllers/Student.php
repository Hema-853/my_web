<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Student extends CI_Controller
{
	public function __construct() {
		parent::__construct();
		$this->load->model('Auth_model');
		if($this->Auth_model->is_logged_in()) {
			if(!$this->Auth_model->is_auth_user('student')) {
				echo $this->load->view('404', '', TRUE);
				die();
			}
		} else {
			redirect('Home');
		}
		 $this->load->model('Auth_model','AU');
		 $this->load->model('General_model','GM');
		 $this->load->model('Student_model','SM');
		  $this->load->library('upload');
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
		   	$res=$this->SM->get_cycle($regno);
		  	echo $res;
		}
		}
	public function dashboard(){
		if($this->AU->is_logged_in()) {
	     if($this->AU->is_auth_user('student')){
						$res=$this->AU->isPasswordReset($this->session->userdata('username'));
						if ($res) {

						 redirect('Student/profile');
					} else {
							$this->load->view('Student/reset_password');
					}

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
				$this->load->view('student/profile',$data);

	}

public function get_session(){
	$regno=$this->session->userdata('username');
	$res=$this->SM->get_session($regno);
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
						$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section_I'], $session);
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
			$this->load->view('student/cat_marks');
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
				//	$result=$this->GM->get_cat_publish($program,$student['year_of_joining'],$student['section_I'], $this->session->userdata('cycle'),$cat);
						$result=$this->GM->get_cat_publish($program,$student['year_of_joining'],null,	$session,$cat);
			}else{
					$result=$this->GM->get_cat_publish($program,$student['year_of_joining'],$student['section'], 	$session,$cat);
			}


		if($result){
			$res=$this->SM->get_cat_marks($session,$regno,$cat);
		  	echo json_encode($res);
		}else{
			 	echo json_encode(array('result'=>false,'msg'=>'Disabled!'));
		}
		exit();
	}
}
public function final_internal_marks(){
		$this->load->view('student/final_internal_marks');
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
					$result=$this->GM->get_internal_marks_publish($program,$student['year_of_joining'],NULL, $session);
			}else{
					$result=$this->GM->get_internal_marks_publish($program,$student['year_of_joining'],$student['section'], $session);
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
			$this->load->view('student/endsem_results');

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
						//$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section_I'], $cycle);
						$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],NULL, $cycle);
				}else{
						$result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section'], $cycle);
				}
//echo $this->db->last_query();
//exit();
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
					} */
				  $res2=$this->SM->result_viewed($regno,$cycle,'student_regular_result_viewed');
                  $res=$this->SM->get_gpa($regno,$cycle);
                  echo json_encode($res);

			}else{
					echo json_encode(array('result'=>false,'msg'=>'Access Denied!','cgpa'=>'','cycle'=>''));
			}
			exit();
		}

}
public function academic_details(){
	$this->load->view('student/academic_details');
}
public function get_academic_report(){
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
				$this->db->select('max(a.semester) as sem');
				$this->db->from('student_course_registration a');
				$this->db->join('mapping b','a.registration_id=b.registration_id');
				$this->db->join('marks c','b.dummyno=b.dummyno');
				$this->db->where(array('a.register_no'=>$regno,'b.exam_registration_date <='=>$session));
				$query=$this->db->get();
				if($query->num_rows() >0){
					$sem=$query->row()->sem;
				}
	    	$esem=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section'], $session);

				$result=$this->GM->get_academic_report_publish($program,$student['year_of_joining'],$student['section'],$student['regulation']);


				if($esem){
					if($result){
				//	 $this->db->select("*");
				//	 $this->db->where(array('register_no'=>$regno,'cycle'=>$this->session->userdata('cycle'),'status'=>2));
					// $query2=$this->db->get('dummyno');
				//	 if($query2->num_rows()==0){

						 $res=$this->SM->get_academic_details($regno,$sem,$session);
							 echo json_encode($res);
				 //}else{
				//	 echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
				 //}

			 }else{
					 echo json_encode(array('result'=>false,'msg'=>'Disabled!'));
			 }

				}else{
					 echo json_encode(array('result'=>false,'msg'=>'Disabled!'));
				}


    }

}
public function revaluation_results(){
		$this->load->view('student/revaluation_results');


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
			if($query->num_rows() >0){
				$sem=$query->row()->sem;
			}
			if($sem==1){
					$result=$this->GM->get_reval_result_publish($program,$student['year_of_joining'], NULL,$cycle);
			}else{
					$result=$this->GM->get_reval_result_publish($program,$student['year_of_joining'],$student['section'],$cycle);
			}


		if($result){
			$res2=$this->SM->result_viewed($regno,$cycle,'student_revaluation_result_viewed');
			$res=$this->SM->revaluation_result($regno,$cycle);
				echo json_encode($res);
		}else{
				echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
		}
	}
}
public function hallticket(){
define('FPDF_FONTPATH',APPPATH .'plugins/font/');
 require(APPPATH .'plugins/fpdf.php');
 require(APPPATH .'plugins/mc_table.php');
 require(APPPATH .'plugins/rotate.php');
 require(APPPATH .'plugins/pdf_no_wm.php');
$regno=$this->session->userdata('username');
$cycle=$this->session->userdata('cycle');
$session = date("F Y", strtotime($cycle));
$ccode=3122;
$this->db->select("register_no,name, dob,program,year_of_joining,regulation");
$this->db->where(array('register_no'=>$regno,'status'=>'active'));
$sql=$this->db->get('student');
if($sql->num_rows() >0){
	$sqlrow=$sql->row();
	$batch                  =$sqlrow->year_of_joining;
	$regulation             =$sqlrow->regulation;
	$register_no            =$sqlrow->register_no ;
	$studname               =$sqlrow->name;
	$dob                    =strtotime($sqlrow->dob);
  $program                =$sqlrow->program;
	$branch=$this->GM->get_branch_info($program);
	$brname=$branch['programname'];
	$degree=$branch['degree'];
	$this->db->select("max(a.semester) as sem");
	$this->db->from('student_course_registration a');
	$this->db->join('mapping b','a.registration_id=b.registration_id');
	$this->db->where(array("a.register_no"=>$register_no,'b.exam_registration_date'=>$cycle));
	$query=$this->db->get();
	if($query->num_rows() >0){
		$row=$query->row();
		 $current_sem=$row->sem;
	 }
						 $pdf = new PDF('P', 'mm', array(210,297));
						 $pdf->SetTitle($register_no.' - '.'Hall Ticket:'.$session);
						 $pdf->AliasNbPages();
						 $new_page = TRUE;
						 $footer = FALSE;
						 if(file_exists('F:/photos/'.$register_no.'.jpg')){
							 $img ='F:/photos/'.$register_no.'.jpg';
						 }else if(file_exists('F:/photos/'.$register_no.'.jpeg')){
							 $img ='F:/photos/'.$register_no.'.jpeg';
						 }}else if(file_exists('F:/photos/'.$register_no.'.png')){
							 $img ='F:/photos/'.$register_no.'.png';
						 }
						 else{
							 $img =null;
						 }
						 $registered_subjects=0;
						 $this->db->select("distinct(a.subject_code),a.subject_name,a.type, b.semester,d.exam_date,d.session");
						$this->db->from('subject a');
						$this->db->join('student_course_registration b','a.subject_code=b.subject_code');
						$this->db->join('mapping c','b.registration_id=c.registration_id');
						$this->db->join('exam_timetable d','b.subject_code=d.subject_code');
						$this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date ' =>  $cycle));
						$this->db->order_by('d.exam_date asc, d.session desc');
						$query2=$this->db->get();
						if($query2->num_rows() >0){
               foreach ($query2->result() as $row2) {
													$registered_subjects++;
													$sem=$row2->semester;
													$subtype=strtolower($row2->type);
													$subname=$row2->subject_name;
													$subcode=$row2->subject_code;
													$exam_session=$row2->session;
													$ex=    $row2->exam_date;
													if($subcode=='UGE2177'){
													foreach($sessarray as $key => $value) {
														if($program==$key){
															$exam_session=$value;
														}
													}
													}
														if($ex=='' || $ex==NULL){
															 $exam_date='';
														}else{
															 $exam_date=date('d-m-Y',strtotime($row2->exam_date)).' '.'['.$exam_session.']'.'*';
														}
													 if($new_page){
													 $new_page = FALSE;
													 $footer = TRUE;
													 $pdf->AddPage();
												 $pdf->Image(base_url().'assets/images/ssn_logo3.png',6,6,17,17);
												 $pdf->SetY(6);
												 $pdf->SetFont('Arial','B',14);
												 $pdf->Cell(0,10,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110',0,0,'R');
												 $pdf->Ln(6);
												 //$pdf->SetX(45);
												 $pdf->SetFont('Arial','B',12);
												 $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
												 $pdf->Ln(6);
												 //$pdf->SetX(55);
												 $pdf->SetFont('Arial','B',12);
												 $pdf->Cell(0,10,'Office of the Controller of the Examinations',0,0,'C');
												 $pdf->Ln(8);
												 $pdf->SetFont('Arial','B',12);
												 $pdf->Cell(0,10,'HALL TICKET',0,0,'C');
												 $pdf->Cell(0,10,'',0,0,'C');
												 $pdf->Ln(8);
												 $pdf->Cell(0,2,'','B');
												 $pdf->Ln(5);
													 $pdf->SetFont('Arial','B',15);
													 $pdf->Cell(155,15,'End Semester Examinations: '.$session,1,0,'C');
													 $pdf->Ln(15);
													 $pdf->SetWidths(array(35,45,35,40));
													 // $pdf->align('L');
													 $pdf->SetAligns(array('L','L','C','C'));
													 $pdf->SetFont('Arial', '', 9);
													 $pdf->Row(array('Register No ',$regno, 'Semester : '.$current_sem, 'Regulation : '.$regulation));
													 $pdf->SetWidths(array(35,80,40));
													 //$pdf->align('L');
													 $pdf->SetAligns(array('L','L','C'));
													 $pdf->Row(array('Name ',$studname, 'DOB: '.date('d-m-Y',$dob)));
													 $pdf->SetWidths(array(35,120));
													 //$pdf->align('L');
													 $pdf->SetAligns(array('L','L'));
													 $pdf->Row(array('Degree / Branch',$degree.' '.$brname));
													 // $pdf->Cell(35, 6, 'College ','1','','L');
													 // $pdf->Cell(120, 6, 'SSN College Engineering','1','','L');
													 // $pdf->SetFont('Arial','',8);
													 // $pdf->Cell(35, 6, 'Signature of the Candidate ','1','','L');
													 if($img != null) {
														 $pdf->Image($img, 167, 38, 33, 39);
													 }
													 $pdf->Ln(5);
													 $pdf->SetFont('Arial','B',9);
													 $pdf->SetWidths(array(10, 23, 90, 27,40));
												 //	$pdf->align('C');
													 $pdf->SetAligns(array('C','C','C','C','C'));
													 $pdf->Row2(array('Sem', 'Course Code', 'Course Name', 'Date & Session','Signature of the Invigilator'));
													 $pdf->SetAligns(array('C','C','L','C','C'));
													 $pdf->SetFont('Arial','', 9);
												 }
												 if($subtype=='lab' || $subtype=='project'){
														 $pdf->Row(array($sem, $subcode, $subname, ' ' ,' '));
												 }else{
														 $pdf->Row(array($sem, $subcode, $subname, $exam_date,' '));
												 }
													if($pdf->GetY()>220){
													$new_page = TRUE;
													$footer = FALSE;
													$pdf->SetY($pdf->GetY()+3);
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->MultiCell(0,6,'* The dates and sessions specified are indicative only.Students are requested to verify with the timetable published by the office of the CoE.','','L');
													$pdf->SetY(-60);
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->MultiCell(0,6,'No of Subjects Registered:'.$registered_subjects,'','L');
													$pdf->SetY(-55);
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->Cell(63, 15, '','RLT',0,'C');
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->Cell(64, 15, '','RLT',0,'C');
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->Cell(63, 15, '','RLT',0,'C');
													$pdf->SetY(-45);
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->Cell(63, 6, 'Signature of the Candidate','RLB',0,'C');
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->Cell(64, 6, 'Signature of the Principal with Seal','RLB',0,'C');
													$pdf->SetFont('Arial','B', 9.5);
													$pdf->Cell(63, 6, 'Controller of Examinations','RLB',0,'L');
													$pdf->Image('F:/photos/SSN-COE-STAMP.jpg',183,243,14,14);
													$pdf->Image('F:/photos/COE_signature.jpg',140,245,28);
												$pdf->Ln(12);
												 $pdf->MultiCell(0,6,'Note: Verify your Name, Course Code , Course Name, Date & Session.','RLT','C');
												$pdf->SetFont('Arial','B', 10.5);
												$pdf->MultiCell(0,6,'Strictly follow the seat number of each course before entering the Examination Hall','RLB','C');
											 }
							 }
							 if($footer){
								 $pdf->SetY($pdf->GetY()+3);
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->MultiCell(0,6,'* The dates and sessions specified are indicative only.Students are requested to verify with the timetable published by the office of the CoE.','','L');
								 $pdf->SetY(-60);
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->MultiCell(0,6,'No of Subjects Registered: '.$registered_subjects,'','L');
								 $pdf->SetY(-55);
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->Cell(63, 15, '','RLT',0,'C');
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->Cell(64, 15, '','RLT',0,'C');
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->Cell(63, 15, '','RLT',0,'C');
								 $pdf->SetY(-45);
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->Cell(63, 6, 'Signature of the Candidate','RLB',0,'C');
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->Cell(64, 6, 'Signature of the Principal with Seal','RLB',0,'C');
								 $pdf->SetFont('Arial','B', 9.5);
								 $pdf->Cell(63, 6, 'Controller of Examinations','RLB',0,'L');
								 $pdf->Image('F:/photos/SSN-COE-STAMP.jpg',183,243,14,14);
								 $pdf->Image('F:/photos/COE_signature.jpg',140,245,28);
							 $pdf->Ln(12);
							 $pdf->MultiCell(0,6,'Note: Verify your Name, Course Code , Course Name, Date & Session.','RLT','C');
							 $pdf->SetFont('Arial','B', 10.5);
							 $pdf->MultiCell(0,6,'Strictly follow the seat number of each course before entering the Examination Hall','RLB','C');
							 }
            }
							$pdf->output($register_no.'.pdf','I');
}
public function upload_photo(){
	$res['exist']=$this->is_photo_exist($this->session->userdata('username'));
	$res['confirmed']=$this->SM->is_photo_confirmed($this->session->userdata('username'));
$this->load->view('student/upload_photo',$res);
}
public function is_photo_exist($username){
	$username=$this->session->userdata('username');
	if($this->session->userdata('program')==1001){
    $path='./uploads/photos/1001/';
  }else if($this->session->userdata('program')==1002){
    $path='./uploads/photos/1002/';
  }else if($this->session->userdata('program')==1003){
    $path='./uploads/photos/1003/';
  }else if($this->session->userdata('program')==3001){
    $path='./uploads/photos/3001/';
  }else if($this->session->userdata('program')==3002){
    $path='./uploads/photos/3002/';
  }else if($this->session->userdata('program')==3003){
    $path='./uploads/photos/3003/';
  }else if($this->session->userdata('program')==5001){
    $path='./uploads/photos/5001/';
  }else if($this->session->userdata('program')==5002){
      $path='./uploads/photos/5002/';
  }else if($this->session->userdata('program')==2001){
    $path='./uploads/photos/2001/';
  }else if($this->session->userdata('program')==2002){
    $path='./uploads/photos/2002/';
  }else if($this->session->userdata('program')==2003){
    $path='./uploads/photos/2003/';
  }else if($this->session->userdata('program')==4001){
    $path='./uploads/photos/4001/';
  }else if($this->session->userdata('program')==4002){
    $path='./uploads/photos/4002/';
  }else if($this->session->userdata('program')==4003){
    $path='./uploads/photos/4003/';
  }else if($this->session->userdata('program')==4004){
      $path='./uploads/photos/4004/';
  }else if($this->session->userdata('program')==4005){
    $path='./uploads/photos/4005/';
  }else if($this->session->userdata('program')==6001){
    $path='./uploads/photos/6001/';
  }else if($this->session->userdata('program')==6002){
    $path='./uploads/photos/6002/';
  }else if($this->session->userdata('program')==7001){
    $path='./uploads/photos/7001/';
  }else if($this->session->userdata('program')==8001){
    $path='./uploads/photos/8001/';
  }
  if(file_exists($path.$username.'.jpg')){
		 return array("status"=>1);
  }else if(file_exists($path.$username.'.jpeg')){
		 return array("status"=>1);
	}else if(file_exists($path.$username.'.png')){
			return array("status"=>1);
	}else{
		return array("status"=>0);
	}
}
public function photo_upload(){
            $val=$this->SM->is_photo_confirmed($this->session->userdata('username'));
	           if($val['status']==1){
							 redirect('student/upload_photo');
						 }else{
							 if($this->session->userdata('program')==1001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/1001/';
									$localpath='./uploads/photos/1001/';
							 }else if($this->session->userdata('program')==1002){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/1002/';
								 $localpath='./uploads/photos/1002/';
							 }else if($this->session->userdata('program')==1003){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/1003/';
								 $localpath='./uploads/photos/1003/';
							 }else if($this->session->userdata('program')==3001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/3001/';
								 $localpath='./uploads/photos/3001/';
							 }else if($this->session->userdata('program')==3002){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/3002/';
								 $localpath='./uploads/photos/3002/';
							 }else if($this->session->userdata('program')==3003){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/3003/';
								 $localpath='./uploads/photos/3003/';
							 }else if($this->session->userdata('program')==5001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/5001/';
								 $localpath='./uploads/photos/5001/';
							 }else if($this->session->userdata('program')==5002){
									 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/5002/';
									 $localpath='./uploads/photos/5002/';
							 }else if($this->session->userdata('program')==2001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/2001/';
								 $localpath='./uploads/photos/2001/';
							 }else if($this->session->userdata('program')==2002){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/2002/';
								 $localpath='./uploads/photos/2002/';
							 }else if($this->session->userdata('program')==2003){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/2003/';
								 $localpath='./uploads/photos/2003/';
							 }else if($this->session->userdata('program')==4001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/4001/';
								 $localpath='./uploads/photos/4001/';
							 }else if($this->session->userdata('program')==4002){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/4002/';
								 $localpath='./uploads/photos/4002/';
							 }else if($this->session->userdata('program')==4003){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/4003/';
								 $localpath='./uploads/photos/4003/';
							 }else if($this->session->userdata('program')==4004){
									 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/4004/';
									 $localpath='./uploads/photos/4004/';
							 }else if($this->session->userdata('program')==4005){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/4005/';
								 $localpath='./uploads/photos/4005/';
							 }else if($this->session->userdata('program')==6001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/6001/';
								 $localpath='./uploads/photos/6001/';
							 }else if($this->session->userdata('program')==6002){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/6002/';
								 $localpath='./uploads/photos/6002/';
							 }else if($this->session->userdata('program')==7001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/7001/';
								 $localpath='./uploads/photos/7001/';
							 }else if($this->session->userdata('program')==8001){
								 $path='//10.101.1.133/c/Apache24/htdocs/uploads/photos/8001/';
								 $localpath='./uploads/photos/8001/';
							 }
							 $temp = explode(".", $_FILES["photo"]["name"]);
						     $new_name = $this->session->userdata('username').'.'.end($temp);
							 $config['file_name']            = $new_name;
							 $config['upload_path']          = $localpath;
							 $config['remove_spaces']        = TRUE;
							 $config['allowed_types']        = 'jpeg|jpg|png';
							 $config['max_size']             = 2000;
							 $config['max_height']           = 3840;
							 $config['max_width']            = 2160;
							 $config['min_height']           = 531;
								$config['min_width']           = 413;
							 $config['overwrite']            = TRUE;
							 $this->upload->initialize($config);
								 $username=$this->session->userdata('username');
								if(end($temp)=='jpg'){
									if(file_exists($localpath.$username.'.jpeg')){
										unlink($path.$username.'.jpeg');
								 }
									if(file_exists($localpath.$username.'.png')){
											unlink($path.$username.'.png');
								 }
							 }else if(end($temp)=='jpeg'){
								 if(file_exists($localpath.$username.'.jpg')){
										unlink($path.$username.'.jpg');
								}
								 if(file_exists($localpath.$username.'.png')){
										unlink($path.$username.'.png');
								}
							}else if(end($temp)=='png'){
								if(file_exists($localpath.$username.'.jpg')){
									 unlink($path.$username.'.jpg');
							 }
								if(file_exists($localpath.$username.'.jpeg')){
										unlink($path.$username.'.jpeg');
							 }
							}

							  //  $this->photo_upload_orcl();
													if(!$this->upload->do_upload('photo'))
														{
													 //	var_dump($this->upload->display_errors());
																 $txt=substr($this->upload->display_errors(), 0, -4);
																 $txt=substr($this->upload->display_errors(), 3);
																$res['confirmed']=$this->SM->is_photo_confirmed($this->session->userdata('username'));
															 $res['message'] = array('message' => '<strong>'.$txt.'</strong>','class' => 'text-danger');
															 $res['exist']=$this->is_photo_exist($this->session->userdata('username'));
															$this->load->view('student/upload_photo',$res);
														}else{
																	 $this->SM->confirm_photo($username);
																				//$zdata = array('upload_data' => $this->upload->data());
																				$res['exist']=$this->is_photo_exist($this->session->userdata('username'));
																				$res['confirmed']=$this->SM->is_photo_confirmed($this->session->userdata('username'));
																			 $res['message']  = array('message' => '<strong>Your photo sucessfully uploaded!</strong>','class' => 'text-success ');
																			 $this->load->view('student/upload_photo' , $res);
														}
						 }
						 //var_dump($_FILES["photo"]);
}
public function update_confirm_photo(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$regno=$this->input->post('regno');
		$res=$this->SM->update_confirm_photo($regno);
		echo json_encode($res);
	}
}
public function exam_seatings(){
	$this->load->view('student/exam_seatings');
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
public function photo_upload_orcl()
        {
					$tnsname = '(DESCRIPTION = (ADDRESS = (PROTOCOL = TCP)(HOST = localhost)(PORT = 1521))
		 (CONNECT_DATA = (SERVER = DEDICATED) (SERVICE_NAME = orcl)))';
	$conn = oci_connect('KOVALAN', 'Kovalan1993', $tnsname);

				 $regno=2016187019;
				 $date=date("d-m-Y h:i:sa");
				 $photo=$_FILES["photo"]["tmp_name"];

				 if($_FILES["photo"]["name"] != "")
	      {


				 $query = oci_parse($conn, "SELECT PHOTO FROM PHOTO WHERE REGNO =$regno");
				 oci_execute($query);
				 $row = oci_fetch_array($query, OCI_ASSOC+OCI_RETURN_NULLS);

						 if($row)
						 {
									$sql = "UPDATE PHOTO SET PHOTO=:PHOTO,UPLOAD_DATE='$date' WHERE REGNO=$regno";

						 }
						 else{
								$sql = "INSERT INTO PHOTO(PHOTO,UPLOAD_DATE,REGNO)VALUES (:PHOTO,'$date','$regno')";
						 }


           	$sql = 'INSERT INTO PHOTO(PHOTO,UPLOAD_DATE,REGNO)'."VALUES (EMPTY_BLOB(),'$date','$regno')  RETURNING PHOTO INTO :PHOTO";
						//  $lob = oci_new_descriptor($conn, OCI_D_LOB);
            //  $s = oci_parse($conn, $sql);
						// oci_bind_by_name($s, ':PHOTO', $lob, -1, OCI_B_BLOB);
						// $myv = file_get_contents($_FILES['photo']['tmp_name']);
						// $lob->writeTemporary($myv, OCI_TEMP_BLOB);
						// oci_execute($s, OCI_NO_AUTO_COMMIT);
						// oci_commit($conn);
						// $lob->close();

						$lob = oci_new_descriptor($conn, OCI_D_LOB);
            $stmt = oci_parse($conn,$sql);
				   oci_bind_by_name($stmt, ':PHOTO', $lob, -1, OCI_B_BLOB);
					 		 if (oci_execute($stmt, OCI_NO_AUTO_COMMIT))
					 		 {
					  echo "<script>alert('Success');</script>";
					 		 } else
					 		 {
					 echo "<script>alert('Failed');</script>";
					 		 }
				   $lob->savefile($_FILES['photo']['tmp_name']);
				   oci_commit($conn);
				   $lob->free();




		// 		$lob = oci_new_descriptor($conn, OCI_D_LOB);
		// 		$s = oci_parse($conn, $sql);
		//
		//
		// 		oci_bind_by_name($s, ':PHOTO', $lob, -1, OCI_B_BLOB);
		//
		// 		$myv = file_get_contents($photo);
		//
		// 		$lob->writeTemporary($myv, OCI_TEMP_BLOB);
		//
		// 		$r = oci_execute($s, OCI_NO_AUTO_COMMIT);
		// 		 oci_commit($conn);
		// 		 $lob->close();
		//
		// 		 if ($r == 1)
		// 		 {
		//  echo "<script>alert('Success');</script>";
		// 		 } else
		// 		 {
		// echo "<script>alert('Failed');</script>";
		// 		 }
		 }

}
public function verify_gradesheet(){
	$this->load->view('student/verify_gradesheet');
}
public function update_confirm_gradesheet(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
		$regno=$this->input->post('regno');
		$res=$this->SM->update_confirm_gradesheet($regno);
		echo json_encode($res);
	}
}
public function is_gradesheet_confirmed(){
            $res=$this->SM->is_gradesheet_confirmed($this->session->userdata('username'));
            echo  json_encode($res);
}
// public function send_message(){
// 	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
// 	$this->form_validation->set_rules('msg','Message','trim|xss_clean|required');
// 	if($this->form_validation->run()==FALSE){
// 		echo validation_errors();
// 	}else{
// 		$regno=$this->input->post('regno');
// 		$msg=$this->input->post('msg');
// 		$res=$this->SM->send_message($regno,$msg);
// 		echo json_encode($res);
// 	}
// }
public function photocopy(){
	 $regno=$this->session->userdata('username');
	 $data=$this->GM->get_student_info($regno);
	$this->load->view('student/photocopy',$data);
}
public function upload_photocopy_receipt(){

		   $regno=$this->session->userdata('username');
			 $cycle=$this->input->post('cycle');
		    $afile=$this->input->post('afile');
				$mobile=$this->input->post('mobile');
				$sems=$this->session->userdata('fsem');
				$student=$this->GM->get_student_info($regno);
				$name=$student['name'];
				$program=$student['program'];
				$regulation=$student['regulation'];
				$batch=$student['year_of_joining'];

				if(strtolower(date("M", strtotime($cycle)))=='may') {
					$month='April / May' ;$mon2='AprilMay';
				}else if(strtolower(date("M", strtotime($cycle)))=='nov') {
					$month='November / December';$mon2='NovDec';
				}
				$year  = date("Y", strtotime($cycle));
				$session  = $month.' '.$year;
				$session3=$mon2.' '.$year;

				$path='C:/Photocopy/'.$session3.'/'.$program.'/'.$batch.'/Semester_'.$sems;
				$temp = explode(".", $_FILES["afile"]["name"]);
				 $size = $_FILES['afile']['size'];
				 $filename = $_FILES['afile']['name'];
				 $new_name = $regno.'.'.end($temp);

										 $config['file_name']            = $new_name;
										 $config['upload_path']          = $path;
										 $config['remove_spaces']        = TRUE;
										 $config['allowed_types']        = 'pdf|jpeg|jpg|png';
										 $config['max_size']             = 20000;
										 $config['max_height']           = 3840;
										 $config['max_width']            = 2480;
										 $config['min_height']           = 531;
											$config['min_width']           = 413;
										 $config['overwrite']            = TRUE;
										 $this->upload->initialize($config);
										if (!is_dir($path)) {
											mkdir($path, 0777, TRUE);
										 }
										 if(file_exists($path.'/'.$regno.'.pdf')){
											 unlink($path.'/'.$regno.'.pdf');
										}
										if(file_exists($path.'/'.$regno.'.jpg')){
											unlink($path.'/'.$regno.'.jpg');
									 }
									 if(file_exists($path.'/'.$regno.'.jpeg')){
										 unlink($path.'/'.$regno.'.jpeg');
									}
									if(file_exists($path.'/'.$regno.'.png')){
										 unlink($path.'/'.$regno.'.png');
									}
											 $fullpath=$path.'/'.$new_name;
										$this->upload->do_upload('afile');
										if($this->upload->do_upload('afile'))
								    {
											$isems=$this->session->userdata('isem');
								   	 $res=$this->SM->upload_photocopy_receipt($regno,$name,$mobile,$isems,$fullpath, $filename,$cycle);
									    echo json_encode($res);
								    }else{
												echo json_encode(array('result'=>false,'msg'=>$this->upload->display_errors()));
										}

}
public function get_photocopy_data(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('cycle','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
	 $regno=$this->input->post('regno');
	 $cycle=$this->input->post('cycle');

			 $student=$this->GM->get_student_info($regno);
			 $program=$student['program'];
			 $degree=$student['degree'];
				$batch=$student['year_of_joining'];
				 /*if($degree=='B.E.' || $degree=='B.Tech.'){
					 if($batch < 2021){
						//echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
						//return ;
					 	 $this->db->select("*");
					 	 $this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$cycle));
					 	 $query2=$this->db->get('dummyno');
					 	 if($query2->num_rows()==0){

					 }else{
					 	echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
					 }
					 }else if($batch == 2021){
						 $this->db->select('distinct(a.semester)');
						 $this->db->from('student_course_registration a');
						 $this->db->join('mapping b','a.registration_id=b.registration_id');
						 $this->db->where(array('a.semester <='=>6,'a.register_no'=>$regno,'b.exam_registration_date'=>$cycle));
						 $query=$this->db->get();
						 if($query->num_rows() >0){
							 //echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
						 }else{
							 echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
							 return ;
							//  $this->db->select("*");
							// $this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$cycle));
							// $query2=$this->db->get('dummyno');
							// if($query2->num_rows()==0){
							// 	$res=$this->SM->get_photocopy_data($regno,$cycle);
 							//  echo json_encode($res);
							// 	}else{
							// 		echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
							// 	}
						 }

					 }else if($batch  > 2021){
						// echo json_encode(array('result'=>false,'msg'=>'Access Denied!','cgpa'=>'','cycle'=>''));
					 }

				 }else if($degree=='M.E.' || $degree=='M.Tech.' || $degree=='M.B.A.' ){

						$this->db->select('distinct(a.semester)');
						$this->db->from('student_course_registration a');
						$this->db->join('mapping b','a.registration_id=b.registration_id');
						$this->db->where(array('a.semester <='=>2,'a.register_no'=>$regno,'b.exam_registration_date'=>$cycle));
						$query=$this->db->get();
						if($query->num_rows() >0){
							//echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
						}else{
							echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
							return ;
					// 		$this->db->select("*");
					// 	 $this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$cycle));
					// 	 $query2=$this->db->get('dummyno');
					// 	 if($query2->num_rows()==0){
					// 		 $res=$this->SM->get_photocopy_data($regno,$cycle);
					// 		 echo json_encode($res);
					// }else{
					// 	echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
					// }
						}


				 }else{

					// echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
				 } */
				 
				         $this->db->select("*");
					 	 $this->db->where(array('register_no'=>$regno,'status'=>2,'cycle'=>$cycle));
					 	 $query2=$this->db->get('dummyno');
					 	 if($query2->num_rows()==0){
                              $res=$this->SM->get_photocopy_data($regno,$cycle);
	                           echo json_encode($res);
						 }else{
							echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
						 }

	
 }
}
public function apply_photocopy(){

		//var_dump($this->input->post());
		$regno=$this->session->userdata('username');
		$cycle=$this->input->post('cycle');
		 $applied=$this->input->post('applied');
		 $subjects=$this->input->post('subjects');
		 $type=$this->input->post('type');
		 $isems=$this->session->userdata('isem');
		 $res=$this->SM->apply_photocopy($regno,$isems,$subjects,$applied,$type,$cycle);
		 echo json_encode($res);



}

public function photocopy_ack($register_no){
	if($this->session->userdata('username') !=$register_no) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	 $cycle= $this->session->userdata('cycle');
	$semester=$this->session->userdata('isem');
	$this->session->set_userdata('photocopy',1);
 $this->SM->photocopy_ack($register_no,$semester,$cycle);
}
}
public function revaluation (){
	 $regno=$this->session->userdata('username');
	 $data=$this->GM->get_student_info($regno);

	$this->load->view('student/revaluation',$data);
}
public function upload_revaluation_receipt(){

		   $regno=$this->session->userdata('username');
			 $cycle=$this->input->post('cycle');
		    $afile=$this->input->post('afile');
				$mobile=$this->input->post('mobile');
				$sems=$this->session->userdata('fsem');
				$student=$this->GM->get_student_info($regno);
				$name=$student['name'];
				$program=$student['program'];
				$regulation=$student['regulation'];
				$batch=$student['year_of_joining'];

				if(strtolower(date("M", strtotime($cycle)))=='may') {
					$month='April / May' ;$mon2='AprilMay';
				}else if(strtolower(date("M", strtotime($cycle)))=='nov') {
					$month='November / December';$mon2='NovDec';
				}
				$year  = date("Y", strtotime($cycle));
				$session  = $month.' '.$year;
				$session3=$mon2.' '.$year;

				$path='C:/Revaluation/'.$session3.'/'.$program.'/'.$batch.'/Semester_'.$sems;
				$temp = explode(".", $_FILES["afile"]["name"]);
				 $size = $_FILES['afile']['size'];
				 $filename = $_FILES['afile']['name'];
				 $new_name = $regno.'.'.end($temp);

										 $config['file_name']            = $new_name;
										 $config['upload_path']          = $path;
										 $config['remove_spaces']        = TRUE;
										 $config['allowed_types']        = 'pdf|jpeg|jpg|png';
										 $config['max_size']             = 20000;
										 $config['max_height']           = 3840;
										 $config['max_width']            = 2480;
										 $config['min_height']           = 531;
											$config['min_width']           = 413;
										 $config['overwrite']            = TRUE;
										 $this->upload->initialize($config);
										if (!is_dir($path)) {
											mkdir($path, 0777, TRUE);
										 }
												if(file_exists($path.'/'.$regno.'.pdf')){
													unlink($path.'/'.$regno.'.pdf');
											 }
											 if(file_exists($path.'/'.$regno.'.jpg')){
												 unlink($path.'/'.$regno.'.jpg');
											}
											if(file_exists($path.'/'.$regno.'.jpeg')){
												unlink($path.'/'.$regno.'.jpeg');
										 }
										 if(file_exists($path.'/'.$regno.'.png')){
												unlink($path.'/'.$regno.'.png');
										 }
											 $fullpath=$path.'/'.$new_name;
										$this->upload->do_upload('afile');
										if($this->upload->do_upload('afile'))
								    {
											$isems=$this->session->userdata('isem');
								   	 $res=$this->SM->upload_revaluation_receipt($regno,$name,$mobile,$isems,$fullpath, $filename,$cycle);
									    echo json_encode($res);
								    }else{
												echo json_encode(array('result'=>false,'msg'=>$this->upload->display_errors()));
										}

}
public function get_revaluation_data(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('cycle','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
	 $regno=$this->input->post('regno');
	 $cycle=$this->input->post('cycle');
	 $res=$this->SM->get_revaluation_data($regno,$cycle);
	 echo json_encode($res);
 }
}
public function apply_revaluation (){

		//var_dump($this->input->post());
		$regno=$this->session->userdata('username');
		$cycle=$this->input->post('cycle');
		 $applied=$this->input->post('applied');
		 $subjects=$this->input->post('subjects');
		 $type=$this->input->post('type');
		 $isems=$this->session->userdata('isem');
		 $res=$this->SM->apply_revaluation($regno,$isems,$subjects,$applied,$type,$cycle);
		 echo json_encode($res);



}

public function revaluation_ack($register_no){
	if($this->session->userdata('username') !=$register_no) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{
	$cycle= $this->session->userdata('cycle');
 $semester=$this->session->userdata('isem');
 $this->session->set_userdata('revaluation ',1);
$this->SM->revaluation_ack($register_no,$semester,$cycle);
}

}
public function download_photocopy(){
	$regno=$this->session->userdata('username');
	$data=$this->GM->get_student_info($regno);
 $this->load->view('student/download_photocopy',$data);
}
public function endsem_results_pdf($register_no,$cycle){
	    $register_no=$this->AU->decode($register_no);
        $cycle=$this->AU->decode($cycle);
	if($this->session->userdata('username') !=$register_no) {

	echo $this->load->view('403', '', TRUE);
	die();
}else{

	$this->SM->endsem_results_pdf($register_no,$cycle);
}

}
public function get_photocopy_download_data(){
	$this->form_validation->set_rules('regno','Register No','trim|xss_clean|required');
	$this->form_validation->set_rules('cycle','Cycle','trim|xss_clean|required');
	if($this->form_validation->run()==FALSE){
		echo validation_errors();
	}else{
	 $regno=$this->input->post('regno');
	 $cycle=$this->input->post('cycle');
	 $res=$this->SM-> get_photocopy_download_data($regno,$cycle);
	 echo json_encode($res);
 }
}
 public function photocopy_download($session,$register_no,$subcode){
       $register_no=$this->AU->decode($register_no);
        $session=$this->AU->decode($session);
		$subcode=$this->AU->decode($subcode);
	  if($this->session->userdata('username') !=$register_no) {

	   echo $this->load->view('403', '', TRUE);
	  die();
       }else{
		$file=$register_no.'-'.$subcode.'.pdf';
		$filepath= base_url().'Downloads/Photocopy/'.$session.'/'.$register_no.'-'.$subcode.'.pdf';
       header('Content-type: application/pdf');
       header('Content-Disposition: inline; filename="' . $file . '"'); // For viewing
      // header('Content-Length: ' . filesize($filepath));
       readfile($filepath);
       exit;
       }




    }
 public function ko (){
 //	var_dump($this->GM->get_honors_minors_data(3122211002027,'2025-05-01'));
 var_dump($this->GM->get_registered_credits_sem(3122211002027,'2025-05-01'));
 }
 public function registered_subjects() {
        $this->load->view('student/registered_subjects');
    }
	

public function get_registered_subjects() {
    $this->form_validation->set_rules('regno', 'Register No', 'trim|xss_clean|required');
    $this->form_validation->set_rules('session', 'Cycle', 'trim|xss_clean|required');
    
    if($this->form_validation->run() == FALSE) {
        echo json_encode(array('result' => false, 'msg' => validation_errors()));
    } else {
        $regno = $this->input->post('regno');
        $session = $this->input->post('session');
        
        $result = $this->SM->get_registered_subjects($regno, $session);
        echo json_encode($result);
    }
}
}
?>
