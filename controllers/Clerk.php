<?php
if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class Clerk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'AU');
        $this->load->model('Clerk_model', 'CM');
        $this->load->model('General_model_second', 'GMS');
        if ($this->AU->is_logged_in('staff')) {
            if (!$this->AU->is_auth_user('staff')) {
                echo $this->load->view('404', '', true);
                die();
            }
        } else {
            redirect('login/auth');
        }
    }
    public function index()
    {
        $this->dashboard();
    }
    public function dashboard()
    {
        $data['active'] = 'dashboard';
        $data['active2'] = '';
        $res=$this->AU->isPasswordReset($this->session->userdata('username'));
        if ($res) {
            $this->load->view('staff/dashboard', $data);
        } else {
            $this->load->view('staff/reset_password');
        }
        //var_dump($this->session);
    }
	public function get_cycle(){
	$res=$this->GMS->get_cycle();
	echo $res;
}
public function get_degree(){
	$res=$this->GMS->get_degree();
	echo $res;
}

public function get_staff(){
	$this->form_validation->set_rules('dept','dept','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $dept = $this->input->post('dept');
						$res=$this->GMS->get_staff($dept);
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
						$res=$this->GMS->get_branch($degree);
						echo $res;
			}
}
public function get_batch(){
	$this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	           $cycle = $this->input->post('cycle');
	              $degree = $this->input->post('degree');
                  $branch = $this->input->post('branch');
						    $res=$this->GMS->get_batch($cycle,$degree,$branch);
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
						$res=$this->GMS->get_section($branch,$batch);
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
						$res=$this->GMS->get_sem($cycle,$branch,$batch,$section);
						echo $res;
			}
}
public function get_regulation(){
	$res=$this->GMS->get_regulation();
	echo $res;
}

public function get_subject(){
	$this->form_validation->set_rules('regulation','regulation','trim|required|xss_clean');
	$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
	$this->form_validation->set_rules('subtype','subtype','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $regulation = $this->input->post('regulation');
			  $branch = $this->input->post('branch');
			  $sem = $this->input->post('sem');
			  $subtype = $this->input->post('subtype');
						$res=$this->GMS->get_subject($regulation,$branch,$sem,$subtype);
						echo $res;
			}
}


public function get_dept(){
	$res=$this->GMS->get_dept();
	echo $res;
}

	public function get_progress()
{
	$this->db->select('*');
	$query=$this->db->get('progress_second');
	$row=$query->row();
	$progress=$row->progress;
	$msg=$row->msg;
	echo json_encode(array('progress'=>$progress,'msg'=>$msg));
}

public function set_progress(){

	$this->db->set(array('progress'=>0,'msg'=>''));
	$this->db->update('progress_second');
}




/*public function attendance_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('cat','Cat','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('attn','Attn','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
					 $section = $this->input->post('section');
					 $catvalue     = $this->input->post('cat');
					 $sem     = $this->input->post('sem');
					 $attn    = $this->input->post('attn');

					 $this->session->set_userdata('cycle',$cycle);
					 $this->session->set_userdata('branch',$branch);
					 $this->session->set_userdata('batch',$batch);
					 $this->session->set_userdata('section', $section);
					 $this->session->set_userdata('cat', $catvalue);
					 $this->session->set_userdata('sem', $sem);
					 $this->session->set_userdata('attn', $attn);

						$res=$this->CM->attendance_report($cycle,$branch,$batch,$section,$catvalue,$sem,$attn);
						echo json_encode($res);
			}
}*/
public function attendance_report(){ 
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean'); 
	$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
	 $this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
	  $this->form_validation->set_rules('cat','Cat','trim|required|xss_clean'); 
	  $this->form_validation->set_rules('sem','Sem','trim|required|xss_clean'); 
	  $this->form_validation->set_rules('attn','Attn','trim|required|xss_clean'); 
	  
	  if ($this->form_validation->run() == FALSE) {
		 echo validation_errors();
		 } else
		  {
			  $cycle = $this->input->post('cycle'); 
			  $batch = $this->input->post('batch'); 
			  $branch = $this->input->post('branch'); 
			  $section = $this->input->post('section');
			  $catvalue = $this->input->post('cat');
			  $sem = $this->input->post('sem'); 
			  $attn = $this->input->post('attn'); 
			  $this->session->set_userdata('cycle',$cycle);
			  $this->session->set_userdata('branch',$branch);
			  $this->session->set_userdata('batch',$batch); 
			  $this->session->set_userdata('section', $section); 
			  $this->session->set_userdata('cat', $catvalue); 
			  $this->session->set_userdata('sem', $sem); 
			  $this->session->set_userdata('attn', $attn);
			  $res = $this->CM->attendance_report($cycle, $branch, $batch, $section, $catvalue, $sem, $attn); 
			  echo json_encode($res); 
			  }
			  }


public function attendance_report_coursewise(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('cat','Cat','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('attn','Attn','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
					 $section = $this->input->post('section');
					 $catvalue     = $this->input->post('cat');
					 $sem     = $this->input->post('sem');
					 $attn    = $this->input->post('attn');

					 $this->session->set_userdata('cycle',$cycle);
					 $this->session->set_userdata('branch',$branch);
					 $this->session->set_userdata('batch',$batch);
					 $this->session->set_userdata('section', $section);
					 $this->session->set_userdata('cat', $catvalue);
					 $this->session->set_userdata('sem', $sem);
					 $this->session->set_userdata('attn', $attn);

						$res=$this->CM->attendance_report_coursewise($cycle,$branch,$batch,$section,$catvalue,$sem,$attn);
						echo json_encode($res);
			}
}

public function course_registration()
{
	$this->load->view('clerk/course_registration.php');
}

public function courseregistration_pdf()
{
			 $cycle   = $this->session->userdata('cycle');
			 $branch  = $this->session->userdata('branch');
			 $subject = $this->session->userdata('subject');
			 $batch   = $this->session->userdata('batch');
			 $sem     = $this->session->userdata('sem');
			 $reg     = $this->session->userdata('reg');
			 $dig     = $this->session->userdata('dig');
			 $regulation = $this->session->userdata('regulation');
			 $section    = $this->session->userdata('section');

		     //var_dump($this->session);
			 $res=$this->CM->courseregistration_pdf($cycle,$branch,$subject,$batch,$sem,$reg,$dig,$regulation,$section);

}

public function save_course_registration (){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('subject','Subject','trim|required|xss_clean');
		//$this->form_validation->set_rules('staff','Staff','trim|required|xss_clean');
		$this->form_validation->set_rules('reg[]','reg','trim|required|xss_clean');
		//$this->form_validation->set_rules('dig[]','dig','trim|required|xss_clean');
		$this->form_validation->set_rules('check[]','check','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
					 $sem     = $this->input->post('sem');
					 $subject = $this->input->post('subject');
					 $staffdept   = $this->input->post('dept');
					 $reg     = $this->input->post('reg');
					 $dig     = $this->input->post('dig');
					 $check   = $this->input->post('check');
					 $branch  = $this->input->post('branch');
					 $batch   = $this->input->post('batch');
					 $regulation = $this->input->post('regl');
					 $section = $this->input->post('section');
					 $facid   = $this->input->post('facid');
					 $subtype = $this->input->post('subtype');

						$res=$this->CM->save_course_registration($cycle,$branch,$batch,$section,$regulation,$sem,$subject,$reg,$dig,$check,$facid,$staffdept,$subtype);
						echo json_encode($res);
			}
}

public function course_registration_details(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('subject','Subject','trim|required|xss_clean');
		//$this->form_validation->set_rules('staff','Staff','trim|required|xss_clean');
		$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');

         // print_r($this->input->post());
		//$this->form_validation->set_rules('section','Section','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
					 $section = $this->input->post('section');
					 $sem     = $this->input->post('sem');
					 $subject = $this->input->post('subject');
					 $staff   = $this->input->post('staff');
					 $regulation = $this->input->post('regulation');
					 $reg     = $this->input->post('reg');
					 $dig     = $this->input->post('dig');
					 $subtype = $this->input->post('subtype');



					 $this->session->set_userdata('cycle',$cycle);
					 $this->session->set_userdata('branch',$branch);
					 $this->session->set_userdata('subject',$subject);
					 $this->session->set_userdata('batch',$batch);
					 $this->session->set_userdata('sem',$sem);
					 $this->session->set_userdata('reg', $reg);
					 $this->session->set_userdata('dig',$dig);
					 $this->session->set_userdata('regulation',$regulation);
					 $this->session->set_userdata('section', $section);
					 $this->session->set_userdata('subtype', $subtype);

						$res=$this->CM->course_registration_details($cycle,$branch,$batch,$section,$sem,$regulation,$subject,$staff,$subtype);
						echo json_encode($res);
			}
}

public function get_registration_sem(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $cycle = $this->input->post('cycle');
				    $batch = $this->input->post('batch');
					$res=$this->CM->get_registration_sem($cycle,$batch);
					echo $res;
			}
}

public function get_sem_addtnl(){
		$this->form_validation->set_rules('regno','Regno','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $regno = $this->input->post('regno');
					$res=$this->CM->get_sem_addtnl($regno);
					echo $res;
			}
}

public function get_regl_addtnl(){
		$this->form_validation->set_rules('regno','Regno','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $regno = $this->input->post('regno');
					$res=$this->CM->get_regl_addtnl($regno);
					echo json_encode($res);
			}
}

public function get_subject_addtnl(){
	$this->form_validation->set_rules('regulation','regulation','trim|required|xss_clean');
	$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $regulation = $this->input->post('regulation');
			  $sem = $this->input->post('sem');
						$res=$this->CM->get_subject_addtnl($regulation,$sem);
						echo $res;
			}
}

public function additional_course_registration()
{
	$this->load->view('clerk/additional_course_registration.php');
}

public function addtnl_course_registration_details(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('subjectsel','Subject','trim|required|xss_clean');
		//$this->form_validation->set_rules('staff','Staff','trim|required|xss_clean');
		$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
		$this->form_validation->set_rules('regno','Regno','trim|required|xss_clean');


		//$this->form_validation->set_rules('section','Section','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
					 $sem     = $this->input->post('sem');
					 $subject = $this->input->post('subjectsel');
					 $staff   = $this->input->post('staff');
					 $regulation = $this->input->post('regulation');
					 $regno     = $this->input->post('regno');

					 $this->session->set_userdata('cycle',$cycle);
					 $this->session->set_userdata('sem',$sem);
					 $this->session->set_userdata('subjectadd', $subject);
					 $this->session->set_userdata('regno', $regno);
					 $this->session->set_userdata('regulation',$regulation);

					 $res=$this->CM->addtnl_course_registration_details($cycle,$sem,$regulation,$subject,$staff,$regno);
					 echo json_encode($res);
			}
}
public function save_addtnl_course_registration (){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('subject','Subject','trim|required|xss_clean');
		$this->form_validation->set_rules('facultyid','Facid','trim|required|xss_clean');
		$this->form_validation->set_rules('registerno','Registerno','trim|required|xss_clean');
		$this->form_validation->set_rules('digid','DigID','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
					 $sem     = $this->input->post('sem');
					 $subject = $this->input->post('subject');
					 $registerno     = $this->input->post('registerno');
					 $digid     = $this->input->post('digid');
					 $regulation = $this->input->post('regulation');
					 $facid   = $this->input->post('facultyid');

						$res=$this->CM->save_addtnl_course_registration($cycle,$regulation,$sem,$subject,$registerno,$digid,$facid);
						echo json_encode($res);
			}
}

public function addtnlcourseregistration_pdf()
{
			 $cycle   = $this->session->userdata('cycle');
			 $sem     = $this->session->userdata('sem');
			 $subj     = $this->session->userdata('subjectadd');
			 $reg     = $this->session->userdata('regno');
			 $regulation = $this->session->userdata('regulation');

		     //var_dump($this->session);
			 $res=$this->CM->addtnlcourseregistration_pdf($cycle,$sem,$subj,$reg,$regulation);

}


public function consolidated_course_report()
{
	$this->load->view('clerk/consolidated_course_report.php');
}


public function dep_course_registration_details(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');


		//$this->form_validation->set_rules('section','Section','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
					 $section = $this->input->post('section');
					 $sem     = $this->input->post('sem');

					$res=$this->CM->dep_course_registration_details($cycle,$branch,$batch,$section,$sem);
					echo json_encode($res);
			}
}


public function allreg_course_registration_details(){

		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('subcount','Subcount','trim|required|xss_clean');


		//$this->form_validation->set_rules('section','Section','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $subArray=array();

				     $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
					 $section = $this->input->post('section');
					 $sem     = $this->input->post('sem');
					 $regulation = $this->input->post('regl');
					 $subtype = $this->input->post('subtype');
					 $subjcount = $this->input->post('subcount');

					 $subArray = array($this->input->post('subject0'),$this->input->post('subject1'),$this->input->post('subject2'));

					 $res=$this->CM->allreg_course_registration_details($cycle,$branch,$batch,$section,$sem,$regulation,$subArray,$subtype,$subjcount);
					 echo json_encode($res);
			}
}

public function save_allcourse (){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('subcount','Subcount','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $subArray=array();

				     $cycle   = $this->input->post('cycle');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
					 $section = $this->input->post('section');
					 $sem     = $this->input->post('sem');
					 $regulation = $this->input->post('regl');
					 $subtype = $this->input->post('subtype');
					 $subjcount = $this->input->post('subcount');

					 $subject0 = $this->input->post('subject0');
					 $subject1 = $this->input->post('subject1');
					 $subject2 = $this->input->post('subject2');

					 $staff0 = $this->input->post('staff0');
					 $staff1 = $this->input->post('staff1');
					 $staff2 = $this->input->post('staff2');


					 $subArray = array($subject0,$subject1,$subject2);
					 $staffArray = array($subject0=>$staff0,$subject1=>$staff1,$subject2=>$staff2);

				     $res=$this->CM->save_allcourse($cycle,$branch,$batch,$section,$sem,$regulation,$subArray,$staffArray,$subtype,$subjcount);
				     echo json_encode($res);
			}
}


public function phd_course_registration()
{
	$this->load->view('clerk/phd_course_registration.php');
}

public function get_subject_phd(){
	$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $regulation = $this->input->post('regulation');
			  $sem = $this->input->post('sem');
						$res=$this->CM->get_subject_phd($sem);
						echo $res;
			}
}

public function get_reg_phdsub(){
		$this->form_validation->set_rules('subject','Subject','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $subject = $this->input->post('subject');
					$res=$this->CM->get_reg_phdsub($subject);
					echo $res;
			}
}

public function reg_course_registration()
{
	$this->load->view('clerk/reg_course_registration.php');
}

public function get_stdname(){
	$this->form_validation->set_rules('regno','Regno','trim|required|xss_clean');
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	            $regno = $this->input->post('regno');
				$cycle = $this->input->post('cycle');
				$res=$this->CM->get_stdname($regno,$cycle);
				echo json_encode($res);
			}
}

public function phd_course_registration_details(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		//$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		//$this->form_validation->set_rules('subjectsel','Subject','trim|required|xss_clean');
		//$this->form_validation->set_rules('staff','Staff','trim|required|xss_clean');
		//$this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
		//$this->form_validation->set_rules('regno','Regno','trim|required|xss_clean');
		//$this->form_validation->set_rules('section','Section','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
					 $sem     = $this->input->post('sem');
					 $subject = $this->input->post('subjectsel');
					 $staff   = $this->input->post('staff');
					 $regulation = $this->input->post('regulation');
					 $regno     = $this->input->post('regno');

					 $this->session->set_userdata('cycle',$cycle);
					 $this->session->set_userdata('sem',$sem);
					 $this->session->set_userdata('subjectadd', $subject);
					 $this->session->set_userdata('regno', $regno);
					 $this->session->set_userdata('regulation',$regulation);

					 $res=$this->CM->phd_course_registration_details($cycle,$sem,$regulation,$subject,$staff,$regno);
					 echo json_encode($res);
			}
}

public function save_phd_course_registration (){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('subject','Subject','trim|required|xss_clean');
		$this->form_validation->set_rules('facultyid','Facid','trim|required|xss_clean');
		$this->form_validation->set_rules('registerno','Registerno','trim|required|xss_clean');
		$this->form_validation->set_rules('digid','DigID','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
					 $sem     = $this->input->post('sem');
					 $subject = $this->input->post('subject');
					 $registerno     = $this->input->post('registerno');
					 $digid     = $this->input->post('digid');
					 $regulation = $this->input->post('regulation');
					 $facid   = $this->input->post('facultyid');

						$res=$this->CM->save_phd_course_registration($cycle,$regulation,$sem,$subject,$registerno,$digid,$facid);
						echo json_encode($res);
			}
}

public function phdcourseregistration_pdf()
{
			 $cycle   = $this->session->userdata('cycle');
			 $sem     = $this->session->userdata('sem');
			 $subj     = $this->session->userdata('subjectadd');
			 $reg     = $this->session->userdata('regno');
			 $regulation = $this->session->userdata('regulation');

		     //var_dump($this->session);
			 $res=$this->CM->phdcourseregistration_pdf($cycle,$sem,$subj,$reg,$regulation);

}

}
