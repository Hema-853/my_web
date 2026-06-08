<?php
if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class COPO extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'AU');
        $this->load->model('COPO_model', 'CM');
        $this->load->model('General_model_second', 'GM');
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

    public function get_degree(){
	    $res=$this->GMS->get_degree();
	    echo $res;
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

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				$batch = $this->input->post('batch');
	          $branch = $this->input->post('branch');
						$res=$this->GMS->get_section($branch,$batch);
						echo $res;
			}
}

    public function get_sem(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $cycle = $this->input->post('cycle');
	                $branch = $this->input->post('branch');
					$batch = $this->input->post('batch');
                    $section = $this->input->post('section');
						$res=$this->GMS->get_sem($cycle, $branch, $batch, $section);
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


    public function get_staffdetails(){
     		$res=$this->CM->get_staffdetails();
			echo json_encode($res);
    }
    public function get_hod(){
     	    $dept = $this->input->post('dept');
            $res=$this->CM->get_hod($dept);
            echo $res;
    }

    public function get_cycle(){
    	$res=$this->GMS->get_cycle();
    	echo $res;
    }

    public function get_staffsubject(){
	    $this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
     			    if ($this->form_validation->run() == FALSE) {
				    echo validation_errors();
			    } else
			    {
	              $cycle = $this->input->post('cycle');
                  $desg = $this->input->post('desg');
              			    $res=$this->CM->get_staffsubject($cycle,$desg);
						    echo $res;
			    }
    }

    public function get_subjecttype(){
            $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
     		if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
              $subject = $this->input->post('subject');
              			$res=$this->CM->get_subjecttype($subject);
						echo json_encode($res);
			}
    }
    public function get_studentsem(){
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
     			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
              $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              			$res=$this->CM->get_studentsem($cycle,$subject);
						echo $res;
			}
}

public function get_regulation(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
     			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $res=$this->CM->get_regulation($cycle,$subject);
			  echo $res;
			}
}

public function get_studentbranch(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
     			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $desg = $this->input->post('desg');
              			$res=$this->CM->get_studentbranch($cycle,$subject,$desg);
						echo $res;
			}
}

public function get_endsem_markstatus(){
    $this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
    $this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
    $this->form_validation->set_rules('sem','sem','trim|required|xss_clean');

     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $branch = $this->input->post('branch');
              $batch = $this->input->post('batch');
              $sem = $this->input->post('sem');
              $section = $this->input->post('section');
              $regulation = $this->input->post('regulation');


              			$res=$this->CM->get_endsem_markstatus($cycle,$subject,$branch,$batch,$sem,$section,$regulation);
						echo $res;
			}
}
public function get_studentbatch(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');

     			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $branch = $this->input->post('branch');
              $desg = $this->input->post('desg');
              $sem = $this->input->post('sem');
              			$res=$this->CM->get_studentbatch($cycle,$subject,$branch,$sem,$desg);
						echo $res;
			}
}
public function get_courseoutcome(){
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
    $this->form_validation->set_rules('regulation','regulation','trim|required|xss_clean');

     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
              $subject = $this->input->post('subject');
              $branch = $this->input->post('branch');
              $regulation = $this->input->post('regulation');

                $res=$this->CM->get_courseoutcome($subject,$branch,$regulation);
			    //echo $res;
                echo json_encode($res);
			}
}
public function get_satstatus(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
    $this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
    $this->form_validation->set_rules('sem','sem','trim|required|xss_clean');

     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $branch = $this->input->post('branch');
              $batch = $this->input->post('batch');
              $sem = $this->input->post('sem');
              $section = $this->input->post('section');
              $regulation = $this->input->post('regulation');
              $desg = $this->input->post('desg');

                $res=$this->CM->get_satstatus($cycle,$subject,$branch,$batch,$sem,$section,$regulation,$desg);
			    echo $res;
			}
}
public function get_cat_co(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
    $this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
    $this->form_validation->set_rules('sem','sem','trim|required|xss_clean');

     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $branch = $this->input->post('branch');
			  $batch   = $this->input->post('batch');
              $sem = $this->input->post('sem');
              $regulation = $this->input->post('regulation');
              $section     = $this->input->post('section');

                $res=$this->CM->get_cat_co($cycle,$subject,$branch,$section,$batch,$sem,$regulation);
			   echo json_encode($res);

         //   echo $res;
			}
}


public function get_studentsection(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
    $this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
    $this->form_validation->set_rules('sem','sem','trim|required|xss_clean');


     			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $branch = $this->input->post('branch');
              $batch = $this->input->post('batch');
              $sem = $this->input->post('sem');
              $desg = $this->input->post('desg');
              			$res=$this->CM->get_studentsection($cycle,$subject,$branch,$batch,$sem,$desg);
						echo $res;
			}

}

public function fetch_co_chart_data()
 {
        $subject = $this->input->post('subject');
        $sem     = $this->input->post('sem');
        $branch  = $this->input->post('branch');
        $res = $this->CM->fetch_co_chart_data($subject,$branch,$sem);

        echo json_encode($res);
 }

 public function fetch_po_chart_data()
 {
        $subject = $this->input->post('subject');
        $sem     = $this->input->post('sem');
        $branch  = $this->input->post('branch');
        $res = $this->CM->fetch_po_chart_data($subject,$branch,$sem);

        echo json_encode($res);
 }

 public function fetch_esem_chart_data()
 {
        $subject = $this->input->post('subject');
        $sem     = $this->input->post('sem');
        $branch  = $this->input->post('branch');
        $res = $this->CM->fetch_esem_chart_data($subject,$branch,$sem);

        echo json_encode($res);
 }

  public function target_entry()
  {
      $this->load->view('staff/target_entry');
  }

    public function co_attainment()
    {
        $this->load->view('staff/co_attainment');
    }

    public function copo_save_experiment(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
                     $registerno = $this->input->post('registerno');
                     $experiment = $this->input->post('experiment');

					 $res=$this->CM->copo_save_experiment($cycle,$subject,$registerno,$experiment);
					 echo json_encode($res);
			}
}

public function get_experiments(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
    $this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
    $this->form_validation->set_rules('sem','sem','trim|required|xss_clean');

     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');

              $res=$this->CM->get_experiments($cycle,$subject);
			  echo json_encode($res);
			}
}

   public function copo_save_target(){
        $this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
        $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
        $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
                     $cycle = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
					 $sem     = $this->input->post('sem');
                     $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
                     $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');

   				    $res=$this->CM->copo_save_target($cycle,$subject,$branch,$batch,$sem,$section,$cattarget,$esetarget,$copotarget);
					echo json_encode($res);
			}
}

public function get_target(){
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
    $this->form_validation->set_rules('sem','sem','trim|required|xss_clean');

     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
              $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $batch = $this->input->post('batch');
              $sem = $this->input->post('sem');
              $branch  = $this->input->post('branch');
              $section     = $this->input->post('section');
                $res=$this->CM->get_target($cycle,$subject,$branch,$batch,$sem,$section);
			    echo json_encode($res);
			}
}

    public function copo_save_weighatge(){
        $expweightage=$internalco_array=$externalco_array=array();
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $co_array = $this->input->post('course_outcome');
                     $expcount = $this->input->post('exp_count');

                     for($i=1;$i<=$expcount;$i++)
                     {
                         $ic = 1;
                         foreach($co_array as $value)
                         {
                           // ${"exp$i"}['CO'.$ic]=$this->input->post('exp'.$i.'co'.$ic);
                            $expweightage[$i]['CO'.$ic]=$this->input->post('exp'.$i.'co'.$ic);
                            $ic++;
                         }
                     }

                     $in = 1;
                     foreach($co_array as $value)
                     {
                            $ass_1['CO'.$in]=$this->input->post('ass1weightco'.$in);
                            $ass_2['CO'.$in]=$this->input->post('ass2weightco'.$in);

                            $sat['CO'.$in]=$this->input->post('satweightco'.$in);

							$labint['CO'.$in]=$this->input->post('labweightco'.$in);

                            $cat_1_tcpc21['CO'.$in]=$this->input->post('cat121weightco'.$in);
                            $cat_2_tcpc21['CO'.$in]=$this->input->post('catIIweightco'.$in);

                            $course_exit_att['CO'.$in]=$this->input->post('courseexitco'.$in);

                            $in++;
                     }

                     $internalco_no = $this->input->post('internalco_no');
                     for($i=0;$i<=$internalco_no;$i++)
                     {
                         array_push($internalco_array,$this->input->post('internalselect'.$i));
                     }

                     $externalco_no = $this->input->post('externalco_no');
                     for($i=0;$i<=$externalco_no;$i++)
                     {
                         array_push($externalco_array,$this->input->post('externalselect'.$i));
                     }

					$res=$this->CM->copo_save_weighatge($cycle,$subject,$branch,$batch,$sem,$section,$co_array,$ass_1,$ass_2,$sat,$labint,$cat_1_tcpc21,$cat_2_tcpc21,$course_exit_att,$expweightage,$internalco_no,$internalco_array,$externalco_no,$externalco_array);
					echo json_encode($res);
			}
}

public function get_weightage(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
    $this->form_validation->set_rules('batch','batch','trim|required|xss_clean');
    $this->form_validation->set_rules('sem','sem','trim|required|xss_clean');

     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $branch = $this->input->post('branch');
              $batch = $this->input->post('batch');
              $sem = $this->input->post('sem');
              $section = $this->input->post('section');
              $co_array = $this->input->post('course_outcome');
              $expcount = $this->input->post('exp_count');

                $res=$this->CM->get_weightage($cycle,$subject,$branch,$batch,$sem,$section,$co_array,$expcount);
			    echo json_encode($res);
			}
}


    public function copo_cat_report(){
      //var_dump($this->input->post());
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');



			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
                     $sem     = $this->input->post('sem');
					 $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                     $sat_status  = $this->input->post('sat_status');
                	 $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');
                     $internalw = $this->input->post('internalw');
                     if($regulation >= 2021){
                             $sco1 = $this->input->post('satweightco1');
                             $sco2 = $this->input->post('satweightco2');
                             $sco3 = $this->input->post('satweightco3');
                             $sco4 = $this->input->post('satweightco4');
                             $sco5 = $this->input->post('satweightco5');
                             $sco6 = $this->input->post('satweightco6');
                             $sco7 = $this->input->post('satweightco7');
                             $sco8 = $this->input->post('satweightco8');

                             $c21co1  = $this->input->post('cat121weightco1');
                             $c21co2  = $this->input->post('cat121weightco2');
                             $c21co3  = $this->input->post('cat121weightco3');
                             $c21co4  = $this->input->post('cat121weightco4');
                             $c21co5  = $this->input->post('cat121weightco5');
                             $c21co6  = $this->input->post('cat121weightco6');
                             $c21co7  = $this->input->post('cat121weightco7');
                             $c21co8  = $this->input->post('cat121weightco8');

                             $c1co1 = $c1co2 = $c1co3 = $c1co4 = $c1co5 = 0;
                             $c2co1 = $c2co2 = $c2co3 = $c2co4 = $c2co5 = 0;
                             $c3co1 = $c3co2 = $c3co3 = $c3co4 = $c3co5 = 0;
                     }
                     $co_array = $this->input->post('course_outcome');


						$res=$this->CM->copo_cat_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$sat_status,$cattarget,$internalw,$sco1,$sco2,$sco3,$sco4,$sco5,$sco6,$sco7,$sco8,$c1co1,$c1co2,$c1co3,$c1co4,$c1co5,$c2co1,$c2co2,$c2co3,$c2co4,$c2co5,$c3co1,$c3co2,$c3co3,$c3co4,$c3co5,$c21co1,$c21co2,$c21co3,$c21co4,$c21co5,$c21co6,$c21co7,$c21co8,$co_array);
						echo json_encode($res);
			}
}

    public function copo_ese_assess_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                     $esetarget = $this->input->post('esetarget');
                     $externalw = $this->input->post('externalw');
                     $CA1= $CA2= $CA3= $CA4= $CA5=$CA6= $CA7= $CA8= $CA9= $CA10= $CB6= $CB7= $CB8= $CB9= $CB10= $CB11= $CB12= $CB13= $CB14= $CB15 = $CC11= $CC12= $CC13= $CC14= $CC15= $CC16= $CC17= $CC18= $CC19= $CC20= $CC21= $CC22= $CC23= $CC24= $CC25=0;
                     if($regulation >= 2021)
                     {
                             $CA1= $this->input->post('2021_A1');
                             $CA2= $this->input->post('2021_A2');
                             $CA3= $this->input->post('2021_A3');
                             $CA4= $this->input->post('2021_A4');
                             $CA5= $this->input->post('2021_A5');
                             $CB6= $this->input->post('2021_B6');
                             $CB7= $this->input->post('2021_B7');
                             $CB8= $this->input->post('2021_B8');
                             $CB9= $this->input->post('2021_B9');
                             $CB10= $this->input->post('2021_B10');
                             $CC11= $this->input->post('2021_C11');
                             $CC12= $this->input->post('2021_C12');
                             $CC13= $this->input->post('2021_C13');
                             $CC14= $this->input->post('2021_C14');
                             $CC15= $this->input->post('2021_C15');
                             $CC16= $this->input->post('2021_C16');
                             $CC17= $this->input->post('2021_C17');
                             $CC18= $this->input->post('2021_C18');
                             $CC19= $this->input->post('2021_C19');
                             $CC20= $this->input->post('2021_C20');
                     }

                     $co_array = $this->input->post('course_outcome');

                     //print_r($this->input->post());


						$res=$this->CM->copo_ese_assess_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$esetarget,$externalw,$CA1,$CA2,$CA3,$CA4,$CA5,$CA6,$CA7,$CA8,$CA9,$CA10,$CB6,$CB7,$CB8,$CB9,$CB10,$CB11,$CB12,$CB13,$CB14,$CB15 ,$CC11,$CC12,$CC13,$CC14,$CC15,$CC16,$CC17,$CC18,$CC19,$CC20,$CC21,$CC22,$CC23,$CC24,$CC25,$co_array);
						echo json_encode($res);
			}
}
public function copo_ese_grade_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                     $esetarget = $this->input->post('esetarget');
                     $externalw = $this->input->post('externalw');
                     $co_array = $this->input->post('course_outcome');


					$res=$this->CM->copo_ese_grade_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$esetarget,$externalw,$co_array);
					echo json_encode($res);
			}
}

public function copo_firstpage(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');



			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                     $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');
                     $co_array = $this->input->post('course_outcome');


						$res=$this->CM->copo_firstpage($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$esetarget,$cattarget,$copotarget,$co_array);
						echo json_encode($res);
			}
}
public function copo_labinternal_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                     $internalw = $this->input->post('internalw');
                     $expcount = $this->input->post('exp_count');
                     $co_array = $this->input->post('course_outcome');
                     $cattarget = $this->input->post('cattarget');

					 if($regulation >= 2021){
                             $lco1 = $this->input->post('labweightco1');
                             $lco2 = $this->input->post('labweightco2');
                             $lco3 = $this->input->post('labweightco3');
                             $lco4 = $this->input->post('labweightco4');
                             $lco5 = $this->input->post('labweightco5');
                             $lco6 = $this->input->post('labweightco6');
                             $lco7 = $this->input->post('labweightco7');
                             $lco8 = $this->input->post('labweightco8');
                     }

					 $res=$this->CM->copo_labinternal_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$internalw,$expcount,$co_array,$lco1,$lco2,$lco3,$lco4,$lco5,$lco6,$lco7,$lco8);
					 echo json_encode($res);
			}
}

public function copo_labexternal_report(){
       // var_dump($this->input->post());
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle    = $this->input->post('cycle');
                     $subject  = $this->input->post('subject');
				     $batch    = $this->input->post('batch');
	                 $branch   = $this->input->post('branch');
                     $section  = $this->input->post('section');
					 $sem      = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod      = $this->input->post('hod');
                     $regulation  = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype = $this->input->post('subjecttype');
                     $internalw   = $this->input->post('internalw');
                     $externalw   = $this->input->post('externalw');
                     $expcount    = $this->input->post('exp_count');
                     $co_array    = $this->input->post('course_outcome');
                     $cattarget   = $this->input->post('cattarget');
					 $res=$this->CM->copo_labexternal_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$internalw,$externalw,$expcount,$co_array,$cattarget);
					 echo json_encode($res);
			}
}

public function copo_assignment_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				            $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				            $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
				          	 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                	 $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');

                     $wco11 = $this->input->post('ass1weightco1');
                     $wco12 = $this->input->post('ass1weightco2');
                     $wco13 = $this->input->post('ass1weightco3');
                     $wco14 = $this->input->post('ass1weightco4');
                     $wco15 = $this->input->post('ass1weightco5');

                     $wco21 = $this->input->post('ass2weightco1');
                     $wco22 = $this->input->post('ass2weightco2');
                     $wco23 = $this->input->post('ass2weightco3');
                     $wco24 = $this->input->post('ass2weightco4');
                     $wco25 = $this->input->post('ass2weightco5');

                     $internalw = $this->input->post('internalw');

                     if($regulation >= 2021){
                        $wco16 = $this->input->post('ass1weightco6');
                        $wco17 = $this->input->post('ass1weightco7');
                        $wco18 = $this->input->post('ass1weightco8');

                        $wco26 = $this->input->post('ass2weightco6');
                        $wco27 = $this->input->post('ass2weightco6');
                        $wco28 = $this->input->post('ass2weightco6');
                     }
                     else{}

                      $co_array = $this->input->post('course_outcome');

						$res=$this->CM->copo_assignment_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$wco11,$wco12,$wco13,$wco14,$wco15,$wco16,$wco17,$wco18,$wco21,$wco22,$wco23,$wco24,$wco25,$wco26,$wco27,$wco28,$internalw,$co_array);
						echo json_encode($res);
			}
}

public function copo_ese_tcpclab_report(){

		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle    = $this->input->post('cycle');
                     $subject  = $this->input->post('subject');
				     $batch    = $this->input->post('batch');
	                 $branch   = $this->input->post('branch');
                     $section  = $this->input->post('section');
					 $sem      = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod      = $this->input->post('hod');
                     $regulation  = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype = $this->input->post('subjecttype');
                     $internalw   = $this->input->post('internalw');
                     $externalw   = $this->input->post('externalw');
                     $expcount    = $this->input->post('exp_count');
                     $co_array    = $this->input->post('course_outcome');
                     $cattarget   = $this->input->post('cattarget');
					 $res=$this->CM->copo_ese_tcpclab_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$internalw,$externalw,$expcount,$co_array,$cattarget);
					 echo json_encode($res);
			}
}

public function copo_catII_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                	 $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');

                     $cIIco1 = $this->input->post('catIIweightco1');
                     $cIIco2 = $this->input->post('catIIweightco2');
                     $cIIco3 = $this->input->post('catIIweightco3');
                     $cIIco4 = $this->input->post('catIIweightco4');
                     $cIIco5 = $this->input->post('catIIweightco5');
                     $cIIco6 = $this->input->post('catIIweightco6');
                     $cIIco7 = $this->input->post('catIIweightco7');
                     $cIIco8 = $this->input->post('catIIweightco8');

                     $co_array = $this->input->post('course_outcome');

                     $internalw = $this->input->post('internalw');

					$res=$this->CM->copo_catII_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$internalw,$co_array,$cIIco1,$cIIco2,$cIIco3,$cIIco4,$cIIco5,$cIIco6,$cIIco7,$cIIco8);
					echo json_encode($res);
			}
}


public function copo_catIV_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                	 $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');

                     $cIVco1 = $this->input->post('catIVweightco1');
                     $cIVco2 = $this->input->post('catIVweightco2');
                     $cIVco3 = $this->input->post('catIVweightco3');
                     $cIVco4 = $this->input->post('catIVweightco4');
                     $cIVco5 = $this->input->post('catIVweightco5');

                     $internalw = $this->input->post('internalw');

					$res=$this->CM->copo_catIV_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$cIVco1,$cIVco2,$cIVco3,$cIVco4,$cIVco5,$internalw);
					echo json_encode($res);
			}
}
public function copo_seminar_report(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');
        $this->form_validation->set_rules('internalw','internalw','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                	 $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');

                     $wco11 = $this->input->post('ass1weightco1');
                     $wco12 = $this->input->post('ass1weightco2');
                     $wco13 = $this->input->post('ass1weightco3');
                     $wco14 = $this->input->post('ass1weightco4');
                     $wco15 = $this->input->post('ass1weightco5');
                     $wco16 = $this->input->post('ass1weightco6');

                     $wco21 = $this->input->post('ass2weightco1');
                     $wco22 = $this->input->post('ass2weightco2');
                     $wco23 = $this->input->post('ass2weightco3');
                     $wco24 = $this->input->post('ass2weightco4');
                     $wco25 = $this->input->post('ass2weightco5');
                     $wco26 = $this->input->post('ass2weightco6');

                     $internalw = $this->input->post('internalw');



						$res=$this->CM->copo_seminar_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$wco11,$wco12,$wco13,$wco14,$wco15,$wco16,$wco21,$wco22,$wco23,$wco24,$wco25,$wco26,$internalw);
						echo json_encode($res);
			}
}

public function copo_att_report(){
        $labextarray=$internalco_array=$externalco_array=array();
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
        $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
	    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
	    $this->form_validation->set_rules('cattarget','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('esetarget','ESE','trim|required|xss_clean');
		$this->form_validation->set_rules('copotarget','COPO','trim|required|xss_clean');


			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				     $cycle   = $this->input->post('cycle');
                     $subject = $this->input->post('subject');
				     $batch   = $this->input->post('batch');
	                 $branch  = $this->input->post('branch');
                     $section     = $this->input->post('section');
					 $sem     = $this->input->post('sem');
                     $dept     = $this->input->post('dept');
                     $hod     = $this->input->post('hod');
                     $regulation   = $this->input->post('regulation');
                     $subjectname = $this->input->post('subjectname');
                     $subjecttype  = $this->input->post('subjecttype');
                	 $cattarget = $this->input->post('cattarget');
                     $esetarget = $this->input->post('esetarget');
                     $copotarget = $this->input->post('copotarget');
                     $internalw = $this->input->post('internalw');
                     $externalw = $this->input->post('externalw');
                     $co_array = $this->input->post('course_outcome');
                     $subcategory = $this->input->post('subcategory');

                     $internalco_no = $this->input->post('internalco_no');
                     for($i=0;$i<=$internalco_no;$i++)
                     {
                         array_push($internalco_array,$this->input->post('internalselect'.$i));
                     }

                     $externalco_no = $this->input->post('externalco_no');
                     for($i=0;$i<=$externalco_no;$i++)
                     {
                         array_push($externalco_array,$this->input->post('externalselect'.$i));
                     }

                     $CEco1 = $this->input->post('courseexitco1');
                     $CEco2 = $this->input->post('courseexitco2');
                     $CEco3 = $this->input->post('courseexitco3');
                     $CEco4 = $this->input->post('courseexitco4');
                     $CEco5 = $this->input->post('courseexitco5');
                     $CEco6 = $this->input->post('courseexitco6');
                     $CEco7 = $this->input->post('courseexitco7');
                     $CEco8 = $this->input->post('courseexitco8');


                     $in = 1;
                     foreach($co_array as $value)
                     {
                            $labextarray['CO'.$in]=$this->input->post('CO'.$in.'labext');
                            $labextweightarray['CO'.$in]=$this->input->post('CO'.$in.'labextweightage');
                            $in++;
                     }

                     //var_dump($internalco_no);
                     //var_dump($externalco_no);
                    // var_dump($internalco_array);
                    // var_dump($externalco_array);

                       //var_dump($this->input->post());
                    // var_dump($labextarray);

						$res=$this->CM->copo_att_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$internalw,$externalw,$co_array,$CEco1,$CEco2,$CEco3,$CEco4,$CEco5,$CEco6,$CEco7,$CEco8,$labextarray,$labextweightarray,$subcategory,$internalco_no,$externalco_no,$internalco_array,$externalco_array);
						echo json_encode($res);
			}
}
public function esem_lab_attaiment_calculation(){
    var_dump($this->input->post());
}


}
