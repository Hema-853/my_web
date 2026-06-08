<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Admin_second extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('Auth_model');
		if($this->Auth_model->is_logged_in('staff')) {
		    if(!$this->Auth_model->is_auth_user('admin') && !$this->Auth_model->is_auth_user('sadmin')) {
				//print_r($this->session);
				echo $this->load->view('404', '', TRUE);
				die();
			}
		} else {
			redirect('login');
		}
		$this->load->model('Admin_model_second', 'AMS');
		$this->load->model('General_model_second', 'GMS');
		 $this->load->model('Staff_model_second', 'SMS');
	}

	public function lock_unlock_co_po(){
	$this->load->view('admin/lock_unlock_co_po');
} 


public function  get_lock_unlock_copo(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$res=$this->AMS->get_lock_unlock_copo($cycle);
		echo json_encode($res);
	}

}
public function lock_unlock_copo_update(){ 
		$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('section','Section','trim|required|xss_clean');
		$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					$program = $this->input->post('program');
					$subcode=$this->input->post('subcode');
					$batch=$this->input->post('batch');
					$staffid = $this->input->post('staffid');
					$sem = $this->input->post('sem');
					$section = $this->input->post('section');
					$status = $this->input->post('status');
					$cycle=$this->input->post('cycle');
					$res = $this->AMS->lock_unlock_copo($program,$subcode,$batch,$staffid,$sem,$section,$status,$cycle);

			//	var_dump($this->input->post());
				echo json_encode($res);
			}
	}


	public function internal_lab_marks(){
	$this->load->view('admin/internal_lab_marks');
}
	
public function  get_internal_lab_marks(){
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
					 $res=$this->AMS->get_internal_lab_marks($cycle,$degree,$sem);
					echo json_encode($res);
    }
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

		public function get_section_subject(){
	$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				$cycle = $this->input->post('cycle');
	          $branch = $this->input->post('branch');
			  $sem = $this->input->post('sem');
			  $subject = $this->input->post('subject');
						$cycle = $this->input->post('cycle');
						$res=$this->GMS->get_section_subject($branch,$cycle,$sem,$subject);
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
public function get_subject_esem()   // call to get subject list for end semester mark upload
{
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
	  		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
	                $branch = $this->input->post('branch');
						 $sem     = $this->input->post('sem');
						$res=$this->GMS->get_subject_esem($cycle,$branch,$sem);
						echo $res;
			}
}

public function get_subjectdetails()
{
	$this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				$cycle = $this->input->post('cycle');
	          $branch = $this->input->post('branch');
			  $sem = $this->input->post('sem');
			  $subject = $this->input->post('subject');
			  $section = $this->input->post('section');
						$cycle = $this->input->post('cycle');
						$res=$this->GMS->get_subjectdetails($branch,$cycle,$sem,$subject,$section);
						echo json_encode($res);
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
public function get_sem_subject(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');

			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $cycle = $this->input->post('cycle');
	                $branch = $this->input->post('branch');
					
						$res=$this->GMS->get_sem_subject($cycle,$branch);
						echo $res;
			}
}
public function get_regulation(){
	$res=$this->GMS->get_regulation();
	echo $res;
}

public function get_subject(){
			$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	  $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
	  		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
	          $branch = $this->input->post('branch');
						$sem     = $this->input->post('sem');
						$res=$this->GMS->get_subject($cycle,$branch,$sem);
						echo $res;
			}
}


public function get_dept(){
	$res=$this->GMS->get_dept();
	echo $res;
}


	   public function esem_mark(){
			 $this->load->view('admin/esem_mark_upload');
	   }
	   
	   public function lock_course_registration(){
	$this->load->view('admin/lock_course_registration');
}

public function  get_lock_course_registration(){
	$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
	$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
	if ($this->form_validation->run() == FALSE) {
		echo validation_errors();
	}else{
		$cycle=$this->input->post('cycle');
		$program = $this->input->post('program');
		$res=$this->AMS->get_lock_course_registration($cycle,$program);
		echo json_encode($res);
	}

}
public function lock_course_registration_update(){ 
		$this->form_validation->set_rules('program','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('subcode','Subject Code','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		//$this->form_validation->set_rules('section','Section','trim|required|xss_clean');
		$this->form_validation->set_rules('status','Status','trim|required|xss_clean');
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					$program = $this->input->post('program');
					$subcode=$this->input->post('subcode');
					$batch=$this->input->post('batch');
					$staffid = $this->input->post('staffid');
					$sem = $this->input->post('sem');
					$section = $this->input->post('section');
					$status = $this->input->post('status');
					$cycle=$this->input->post('cycle');
					$res = $this->AMS->lock_course_registration($program,$subcode,$batch,$staffid,$sem,$section,$status,$cycle);

			//	var_dump($this->input->post());
				echo json_encode($res);
			}
	}
	public function attendance_report_coursewise(){ 
	    $this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
		$this->form_validation->set_rules('branch','Program','trim|required|xss_clean');
		$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
		$this->form_validation->set_rules('cat','CAT','trim|required|xss_clean');
		$this->form_validation->set_rules('sem','Sem','trim|required|xss_clean');
		$this->form_validation->set_rules('attn','Attendance','trim|required|xss_clean');
		
		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{           $cycle=$this->input->post('cycle');
					$branch = $this->input->post('branch');
					$batch=$this->input->post('batch');
					$section = $this->input->post('section');
					$catvalue = $this->input->post('cat');
					$sem = $this->input->post('sem');
					$attn=$this->input->post('attn');
					$res = $this->AMS->attendance_report_coursewise($cycle, $branch, $batch, $section,$catvalue,$sem,$attn);

			//	var_dump($this->input->post());
				echo json_encode($res);
			}
	}


	public function course_data(){
			$this->load->view('admin/course_data');
	}

	public function get_course_registration(){
				$cycle = $this->input->post('cycle');
				$regnocycle = $this->input->post('regnocycle');
				$regno = $this->input->post('regno');
				$degree = $this->input->post('degree');
				$sem = $this->input->post('sem');
				$res=$this->AMS->get_course_registration($cycle,$degree,$sem,$regnocycle,$regno);
				echo $res;
	}

	public function get_sublink(){
			$cycle = $this->input->post('cycle');
			$degree = $this->input->post('degree');
			$sem = $this->input->post('sem');
			$regnocycle = $this->input->post('regnocycle');
			$regno = $this->input->post('regno');
			$res=$this->AMS->get_sublink($cycle,$degree,$sem,$regnocycle,$regno);
			echo $res;
	}
	 
	   public function esem_mark_upload(){

			$icount=$ucount=0;
			if (isset($_FILES["file"]["name"])) {
					if (strpos($_FILES['file']['name'], '.csv')===false) {
							$result=false;
							$status=0;
							$msg='Please choose valid CSV file';
					} else if(strpos($_FILES['file']['name'], '.csv')!==false) {
							$filename = explode(".csv", $_FILES['file']['name']);
							$handle = fopen($_FILES['file']['tmp_name'], "r");
							$noofcol=count(fgetcsv($handle));
							  while($data = fgetcsv($handle,1000,",")){

									$register_no=$data[0];
									$subcode=$data[1];
									$internal=$data[2];
									$grade=$data[3];
									$ese=$data[4];
									$cycle=$this->input->post('cycle');
									if(isset($register_no) && isset($subcode) && isset($internal) && isset($ese)&& isset($grade)&& isset($cycle) ){
									$res=$this->AMS->esem_mark_upload($register_no,$subcode,$internal,$grade,$ese,$cycle);
									if ($res['result']==true) {
										if ($res['status']==1) {
												$icount++;
										} elseif ($res['status']==2) {
												$ucount++;
										}
								  }
								  }

				  }

							if($icount  >0 || $ucount >0){
									$status=1;
									$msg='End Sem Marks Uploaded Successfully! '.$icount.' rows inserted.  '.$ucount.' rows updated';
					  			$result=true;
							}else{
								$result=false;
								$status=0;
								$msg='Sorry! File upload failed';
							}
						}
						echo json_encode(array('result'=>$result,'status'=>$status,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount));

					}

		}

		  public function esem_mark_assesment(){
			 $this->load->view('admin/esem_mark_assesment_upload');
	   }

	   public function esem_mark_assesment_upload()
	   {
			$icount=$ucount=0;
			
			if (isset($_FILES["file"]["name"])) 
			{
					if (strpos($_FILES['file']['name'], '.csv')===false) 
					{
							$result=false;
							$status=0;
							$msg='Please choose valid CSV file';
					} else if (strpos($_FILES['file']['name'], '.csv')!==false) 
					{
						    $A1=$A2=$A3=$A4=$A5=$A6=$A7=$A8=$A9=$A10=$B11A=$B11B=$B12A=$B12B=$B13A=$B13B=$B14A=$B14B=$B15A=$B15B=$B16A=$B16B=$B17A=$B17B=$B18A=$B18B=$B19A=$B19B=$C20A=$C20B=$C21A=$C21B=$C22A=$C22B=$C23A=$C23B=$C24A=$C24B=$C25A=$C25B=$gtotal=$B6A=$B6B=$B7A=$B7B=$B8A=$B8B=$B9A=$B9B=$B10A=$B10B=$C11A=$C11B=$C12A=$C12B=$C13A=$C13B=$C14A=$C14B=$C15A=$C15B=$C16A=$C16B=$C17A=$C17B=$C18A=$C18B=$C19A=$C19B="NULL";
							$filename = explode(".csv", $_FILES['file']['name']);
							$handle = fopen($_FILES['file']['tmp_name'], "r");
							$noofcol=count(fgetcsv($handle));
							
							while($data = fgetcsv($handle,1000,","))
							{		
									$regulation =$this->input->post('regulation');
							
									if($regulation == 2018)
									{
										$register_no=$data[0];
										$subcode=$data[1];
										$A1=$data[2];
										$A2=$data[3];
										$A3=$data[4];
										$A4=$data[5];
										$A5=$data[6];
										$A6=$data[7];
										$A7=$data[8];
										$A8=$data[9];
										$A9=$data[10];
										$A10=$data[11];
										$B11A=$data[12];
										$B11B=$data[13];
										$B12A=$data[14];
										$B12B=$data[15];
										$B13A=$data[16];
										$B13B=$data[17];
										$B14A=$data[18];
										$B14B=$data[19];
										$B15A=$data[20];
										$B15B=$data[21];
										$C16A=$data[22];
										$C16B=$data[23];
										$C17A=$data[24];
										$C17B=$data[25];
										$C18A=$data[26];
										$C18B=$data[27];
										$C19A=$data[28];
										$C19B=$data[29];
										$C20A=$data[30];
										$C20B=$data[31];
										$C21A=$data[32];
										$C21B=$data[33];
										$C22A=$data[34];
										$C22B=$data[35];
										$C23A=$data[36];
										$C23B=$data[37];
										$C24A=$data[38];
										$C24B=$data[39];
										$C25A=$data[40];
										$C25B=$data[41];
										$gtotal=$data[12];
										$cycle=$this->input->post('cycle');
										if(isset($register_no) && isset($cycle)  && isset($subcode))
										{
											$res=$this->AMS->esem_mark_assesment_upload($register_no,$subcode,$regulation,$A1,$A2,$A3,$A4,$A5,$A6,$A7,$A8,$A9,$A10,$B11A,$B11B,$B12A,$B12B,$B13A,$B13B,$B14A,$B14B,$B15A,$B15B,$C16A,$C16B,$C17A,$C17B,$C18A,$C18B,$C19A,$C19B,$C20A,$C20B,$C21A,$C21B,$C22A,$C22B,$C23A,$C23B,$C24A,$C24B,$C25A,$C25B,$gtotal,$B6A,$B6B,$B7A,$B7B,$B8A,$B8B,$B9A,$B9B,$B10A,$B10B,$C11A,$C11B,$C12A,$C12B,$C13A,$C13B,$C14A,$C14B,$C15A,$C15B,$cycle);
											if ($res['result']==true) 
											{ 
												if ($res['status']==1) 
												{
													$icount++;
												} else if ($res['status']==2) 
												{
														$ucount++;
												}
											}
										}
									}else if ($regulation >= 2021)
									{  							
										
									
										$register_no=$data[0];
										$subcode=$data[1];
										$A1=$data[2];
										$A2=$data[3];
										$A3=$data[4];
										$A4=$data[5];
										$A5=$data[6];
										$B6A=$data[7];
										$B6B=$data[8];
										$B7A=$data[9];
										$B7B=$data[10];
										$B8A=$data[11];
										$B8B=$data[12];
										$B9A=$data[13];
										$B9B=$data[14];
										$B10A=$data[15];
										$B10B=$data[16];
										$C11A=$data[17];
										$C11B=$data[18];
										$C12A=$data[19];
										$C12B=$data[20];
										$C13A=$data[21];
										$C13B=$data[22];
										$C14A=$data[23];
										$C14B=$data[24];
										$C15A=$data[25];
										$C15B=$data[26];
										$C16A=$data[27];
										$C16B=$data[28];
										$C17A=$data[29];
										$C17B=$data[30];
										$C18A=$data[31];
										$C18B=$data[32];
										$C19A=$data[33];
										$C19B=$data[34];
										$C20A=$data[35];
										$C20B=$data[36];
										$gtotal=$data[37];
										$cycle=$this->input->post('cycle');
										if(isset($register_no) && isset($cycle)  && isset($subcode) )
										{
											
										$res=$this->AMS->esem_mark_assesment_upload($register_no,$subcode,$regulation,$A1,$A2,$A3,$A4,$A5,$A6,$A7,$A8,$A9,$A10,$B11A,$B11B,$B12A,$B12B,$B13A,$B13B,$B14A,$B14B,$B15A,$B15B,$C16A,$C16B,$C17A,$C17B,$C18A,$C18B,$C19A,$C19B,$C20A,$C20B,$C21A,$C21B,$C22A,$C22B,$C23A,$C23B,$C24A,$C24B,$C25A,$C25B,$gtotal,$B6A,$B6B,$B7A,$B7B,$B8A,$B8B,$B9A,$B9B,$B10A,$B10B,$C11A,$C11B,$C12A,$C12B,$C13A,$C13B,$C14A,$C14B,$C15A,$C15B,$cycle);
											
											if ($res['result']==true) 
											{
												if ($res['status']==1) 
												{
													$icount++;
												} else if ($res['status']==2) 
												{
														$ucount++;
												}
											}
										}
									}	
							}
							
							if($icount  >0 || $ucount >0)
							{
								$status=1;
								$msg='End Sem Marks Uploaded Successfully! '.$icount.' rows inserted.  '.$ucount.' rows updated';
					  			$result=true;
							}else{
								$result=false;
								$status=0;
								$msg='Sorry! File upload failed';
							}
					}
					echo json_encode(array('result'=>$result,'status'=>$status,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount));
			}
	   }


	   public function lack_attendance(){
			 $this->load->view('admin/lack_attendance');
	  }

	  public function attendancelack_upload()
	  {
			$icount=0;
			if (isset($_FILES["file"]["name"])) {
					if (strpos($_FILES['file']['name'], '.csv')===false) {
							$result=false;
							$status=0;
							$msg='Please choose valid CSV file';
					} else if (strpos($_FILES['file']['name'], '.csv')!==false) {
							$filename = explode(".csv", $_FILES['file']['name']);
							$handle = fopen($_FILES['file']['tmp_name'], "r");
							$noofcol=count(fgetcsv($handle));
							while($data = fgetcsv($handle,1000,","))
							{
									$register_no=$data[0];
									$cycle=$data[1];
									if(isset($register_no) && isset($cycle) ){
									$res=$this->AMS->attendancelack_upload($register_no,$cycle);
									if ($res['result']==true) 
									{
										if ($res['status']==1) 
										{
												$icount++;
										} 
								    }
						    }
				    }

							if($icount  >0){
									$status=1;
									$msg='Lack of Attendance Student Data Uploaded Successfully!'.$icount.' rows inserted.  ';
					  			$result=true;
							}else{
								$result=false;
								$status=0;
								$msg='Sorry! File upload failed';
							}
				    }
						echo json_encode(array('result'=>$result,'status'=>$status,'msg'=>$msg,'icount'=>$icount));
					}
	  }  


	  public function co_po(){
			 $this->load->view('admin/co_po_upload');
	  }

	  public function co_po_upload()
	  {
			$icount=$ucount=0;
			if (isset($_FILES["file"]["name"])) {
					if (strpos($_FILES['file']['name'], '.csv')===false) {
							$result=false;
							$status=0;
							$msg='Please choose valid CSV file';
					} else if (strpos($_FILES['file']['name'], '.csv')!==false) {
							$filename = explode(".csv", $_FILES['file']['name']);
							$handle = fopen($_FILES['file']['tmp_name'], "r");
							$noofcol=count(fgetcsv($handle));
							while($data = fgetcsv($handle,1000,","))
							{
									$regulation=$data[0];
									$program=$data[1];
									$subcode=$data[2];
									$co=$data[3];
									$po1=$data[4];
									$po2=$data[5];
									$po3=$data[6];
									$po4=$data[7];
									$po5=$data[8];
									$po6=$data[9];
									$po7=$data[10];
									$po8=$data[11];
									$po9=$data[12];
									$po10=$data[13];
									$po11=$data[14];
									$po12=$data[15];
									$pso1=$data[16];
									$pso2=$data[17];
									$pso3=$data[18];
									$description=$data[19];
									if(isset($regulation) && isset($program) && isset($subcode) && isset($co)&& isset($po1)&& isset($po2)&& isset($po3)&& isset($po4)&& isset($po5)&& isset($po6)&& isset($po7)&& isset($po8)&& isset($po9)&& isset($po10)&& isset($po11)&& isset($po12)&& isset($pso1)&& isset($pso2)&& isset($pso3) ){
									$res=$this->AMS->co_po_upload($regulation,$program,$subcode,$co,$po1,$po2,$po3,$po4,$po5,$po6,$po7,$po8,$po9,$po10,$po11,$po12,$pso1,$pso2,$pso3,$description);
									if ($res['result']==true) 
									{
										if ($res['status']==1) 
										{
												$icount++;
										} elseif ($res['status']==2) {
												$ucount++;
										}
								    }
						    }
				    }

							if($icount  >0 || $ucount >0){
									$status=1;
									$msg='CO - PO Uploaded Successfully!'.$icount.' rows inserted.  '.$ucount.' rows updated';
					  			$result=true;
							}else{
								$result=false;
								$status=0;
								$msg='Sorry! File upload failed';
							}
				    }
						echo json_encode(array('result'=>$result,'status'=>$status,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount));
					}
	  }  

		/*  public function co_po_upload(){

			$icount=$ucount=0;
			if (isset($_FILES["file"]["name"])) {
					if (strpos($_FILES['file']['name'], '.csv')===false) {
							$result=false;
							$status=0;
							$msg='Please choose valid CSV file';
					} elseif (strpos($_FILES['file']['name'], '.csv')!==false) {
							$filename = explode(".csv", $_FILES['file']['name']);
							$handle = fopen($_FILES['file']['tmp_name'], "r");
							$noofcol=count(fgetcsv($handle));
							  while($data = fgetcsv($handle,1000,",")){

									$regulation=$data[0];
									$program=$data[1];
									$subcode=$data[2];
									$co=$data[3];
									$description=$data[4];
									
									if(isset($regulation) && isset($program) && isset($subcode) && isset($co)&& isset($description)){
									$res=$this->AMS->co_po_upload($regulation,$program,$subcode,$co,$description);
									if ($res['result']==true) {
										if ($res['status']==1) {
												$icount++;
										} elseif ($res['status']==2) {
												$ucount++;
										}
								  }
								  }

				  }

							if($icount  >0 || $ucount >0){
									$status=1;
									$msg='CO - PO Uploaded Successfully!';
					  			$result=true;
							}else{
								$result=false;
								$status=0;
								$msg='Sorry! File upload failed';
							}
						}
						echo json_encode(array('result'=>$result,'status'=>$status,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount));

					}
					 
		}  */

		public function graph_data_view(){
			$this->load->view('admin/graph_data_view');
		} 

		public function pass_percentage_graph(){
			$degree = $this->input->post('degree');
			$res=$this->AMS->pass_percentage_graph($degree);
			echo json_encode($res);
		}

		public function commoncourse_grade_graph(){
			$degree = $this->input->post('degree');
			$res=$this->AMS->commoncourse_grade_graph($degree);
			echo json_encode($res);
		}

		public function intext_average_graph(){
			$degree = $this->input->post('degree');
			$res=$this->AMS->intext_average_graph($degree);
			echo json_encode($res);
		}

		public function subjectwise_perc_graph(){
			$degree = $this->input->post('degree');
			$res=$this->AMS->subjectwise_perc_graph($degree);
			echo json_encode($res);
		}
		public function subjectwise_grade_graph(){
			$degree = $this->input->post('degree');
			$res=$this->AMS->subjectwise_grade_graph($degree);
			echo json_encode($res);
		}

		public function delete_course_registration_dept(){
			$this->load->view('admin/delete_course_registration_dept');
		}

		public function get_student_course_registration_dept(){
			  $this->form_validation->set_rules('regno', 'Register No', 'trim|required|xss_clean');
			  $this->form_validation->set_rules('sem', 'Semester', 'trim|required|xss_clean');
			  if($this->form_validation->run()==FALSE){
				echo validation_errors();
			  }else{
				 $regno=$this->input->post('regno');
				 $sem=$this->input->post('sem');
				 $res=$this->AMS->get_student_course_registration_dept($regno,$sem);
				 echo json_encode($res);
	          }
		}

		public function delete_course_registration_department(){
			$this->form_validation->set_rules('regno', 'Register No', 'trim|required|xss_clean');
			$this->form_validation->set_rules('sem', 'Semester', 'trim|required|xss_clean');
			$this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
			if($this->form_validation->run()==FALSE){}
			else{
			    $regno=$this->input->post('regno');
				$sem=$this->input->post('sem');
				$subcode=$this->input->post('subject');
				$res=$this->AMS->delete_course_registration_department($regno,$subcode,$sem);
				echo json_encode($res);
			}

		}

		public function externalmail(){
			$this->load->view('admin/externalmail');
		} 
		
		public function get_allsubject(){
			$cycle = $this->input->post('cycle');
			$res=$this->GMS->get_allsubject($cycle);
			echo $res;
		}

		public function get_sub_branch(){
	        $this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
            $this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
     	    if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
	          $cycle = $this->input->post('cycle');
              $subject = $this->input->post('subject');
              $res=$this->GMS->get_sub_branch($cycle,$subject);
			  echo $res;
			}
        }

		public function get_sub_batch(){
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
              			$res=$this->GMS->get_sub_batch($cycle,$subject,$branch);
						echo $res;
					}
		}

		public function get_sub_sem(){
			$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
			$this->form_validation->set_rules('subject','subject','trim|required|xss_clean');
			$this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
			$this->form_validation->set_rules('batch','batch','trim|required|xss_clean');

     				if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
						$cycle = $this->input->post('cycle');
						$subject = $this->input->post('subject');
						$branch = $this->input->post('branch');
						$batch = $this->input->post('batch');
              			$res=$this->GMS->get_sub_sem($cycle,$subject,$branch,$batch);
						echo $res;
					}
		}

		public function get_sub_section(){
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
              			$res=$this->GMS->get_sub_section($cycle,$subject,$branch,$batch,$sem);
						echo $res;
					}
		}

		public function get_sub_faculty(){
			$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
			$this->form_validation->set_rules('subject','subject','trim|required|xss_clean');

     				if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
						$cycle = $this->input->post('cycle');
						$subject = $this->input->post('subject');
              			$res=$this->GMS->get_sub_faculty($cycle,$subject);
						echo json_encode($res);
					}
		}

		public function qporder_pdf(){
			$extstaffid = $this->input->post('extstaffid');
			$cycle = $this->input->post('cycle');
			$subject = $this->input->post('subject');
			$sem = $this->input->post('sem');
			$branch = $this->input->post('branch');
			$batch = $this->input->post('batch');
			$regulation = $this->input->post('regulation');
			$lastdate = $this->input->post('lastdate');

			$res=$this->AMS->qporder_pdf($cycle,$subject,$branch,$batch,$sem,$regulation,$extstaffid,$lastdate);
		}

		public function check_mail_history(){
			$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');


     				if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
						$extstaffid = $this->input->post('extstaffid');
						$cycle = $this->input->post('cycle');
						$subject = $this->input->post('subject');
						
              			$res=$this->AMS->check_mail_history($cycle,$subject,$extstaffid);
						echo $res;
					}
		}

		public function send_staff_mail(){
			$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
			$this->form_validation->set_rules('regulation','regulation','trim|required|xss_clean');
			$this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
			$this->form_validation->set_rules('lastdate','lastdate','trim|required|xss_clean');


     				if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
						$extstaffid = $this->input->post('extstaffid');
						$intstaffid = $this->input->post('intstaffid');
						$cycle = $this->input->post('cycle');
						$subject = $this->input->post('subject');
						$branch = $this->input->post('branch');
						$regulation = $this->input->post('regulation');
						$lastdate = $this->input->post('lastdate');
              			$res=$this->AMS->send_staff_mail($cycle,$subject,$branch,$regulation,$extstaffid,$intstaffid,$lastdate);
						echo json_encode($res);
					}
		}

		public function get_sub_data(){
			$this->form_validation->set_rules('cycle','cycle','trim|required|xss_clean');
			$this->form_validation->set_rules('branch','branch','trim|required|xss_clean');
			$this->form_validation->set_rules('batch','batch','trim|required|xss_clean');


     				if ($this->form_validation->run() == FALSE) {
						echo validation_errors();
					} else
					{
						$cycle = $this->input->post('cycle');
						$branch = $this->input->post('branch');
						$batch = $this->input->post('batch');
              			$res=$this->AMS->get_sub_data($cycle,$branch,$batch);
						echo json_encode($res);
					}
		}
		
//Hema code start
/*public function add_activity(){
    if (!$this->Auth_model->is_auth_user('admin')) {
        echo $this->load->view('403', '', TRUE);
        die();
    } else {
        $this->load->view('admin/add_activity');
    }
}


public function insert() {
    $data = [
        'activity_abbr' => $this->input->post('activity_abbr'),
        'activity_name' => $this->input->post('activity_name'),
        'helptext' => $this->input->post('helptext')
    ];

    if ($this->db->insert('activities', $data)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}


    public function get_next_activity_id() {
    $next_id = $this->AMS->get_next_activity_id();

    if ($next_id) {
        echo json_encode(['next_id' => $next_id]);
    } else {
        echo json_encode(['error' => 'Failed to fetch next ID']);
    }
}

    
   
   


    public function check_activity_exists() {
        $activity_name = $this->input->post('activity_name');

        $exists = $this->AMS->check_activity_exists($activity_name);
        echo json_encode(["exists" => $exists]);
    }

    public function update_activity_as_removed() {
        $activity_name = $this->input->post('activity_name');

        if ($this->AMS->update_activity_as_removed($activity_name)) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }
    }
	


  


  
public function search_activity() {
    $faculty_id = $this->input->post('faculty_id');
    $month_year = $this->input->post('month_year');
    $activity_id = $this->input->post('activity_id_delete');

    if (empty($faculty_id) || empty($month_year) || empty($activity_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        return;
    }

    $result = $this->AMS->get_activity($faculty_id, $month_year, $activity_id);

    if ($result) {
        log_message('debug', 'Fetched Activity Data: ' . print_r($result, true));

       
        if (!empty($result['document'])) {
            $document_path = FCPATH . 'uploads/activity_files/' . $result['document'];
            if (!file_exists($document_path)) {
                $result['document'] = null;
            }
        }

        echo json_encode(['status' => 'success', 'data' => $result]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No activity found!']);
    }
}



    
    public function delete_activity() {
    $faculty_id = $this->input->post('faculty_id');
    $month_year = $this->input->post('month_year');
    $activity_id = $this->input->post('activity_id_delete');

    if (empty($faculty_id) || empty($month_year) || empty($activity_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        return;
    }

  
    $activity = $this->AMS->get_activity($faculty_id, $month_year, $activity_id);
    if ($activity && !empty($activity['document'])) {
        $document_path = FCPATH . 'uploads/activity_files/' . $activity['document'];
        if (file_exists($document_path)) {
            unlink($document_path); 
        }
    }

    $update_status = $this->AMS->mark_activity_as_removed($faculty_id, $month_year, $activity_id);

    if ($update_status) {
        echo json_encode(['status' => 'success', 'message' => 'Activity marked as Removed!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update activity.']);
    }
}*/
/*public function arrearlab_entry(){
	 $this->load->view('Admin/arrearlab_entry');
 }
public function get_subjects_by_type()
{
    $type = $this->input->post('type');
    $subjects = $this->AMS->get_arrear_subjects_by_type($type); 

    if (!empty($subjects)) {
        $options = '<option value="">Select Subject</option>';
        foreach ($subjects as $subject) {
            $options .= '<option value="'.$subject->subject_code.'">'.$subject->subject_code.' - '.$subject->subject_name.'</option>';
        }
    } else {
        $options = '<option value="">No subjects with arrears</option>';
    }
    echo $options;
}


public function get_faculty_list() {
   
    $faculty_list = $this->AMS->get_faculty_data(); 

    $output = '<option value="">Select Faculty</option>';
    foreach ($faculty_list as $faculty) {
        $output .= '<option value="'.$faculty['staffid'].'">'.$faculty['staffid'].' - '.$faculty['staffname'].'</option>';
    }
    echo $output;
}
public function get_arrear_students_by_subject() {
    $subject_code = $this->input->post('subject_code');
    $students = $this->AMS->get_arrear_list($subject_code);

    foreach ($students as &$student) {
    $reg_no = $student['register_no'];
    $assigned_staff = $this->AMS->get_assigned_staff_for_student($reg_no, $subject_code);

    if ($assigned_staff) {
        $student['assigned'] = true;
        $student['assigned_staff'] = $assigned_staff->staffid . ' - ' . $assigned_staff->staffname;
    } else {
        $student['assigned'] = false;
        $student['assigned_staff'] = '-';
    }
}

    echo json_encode($students);
}


 public function save_faculty_entry()
{
    $students = $this->input->post('students');
    $faculty_id = $this->input->post('faculty_id');
    $subject_code = $this->input->post('subject_code');
    $in_date = date('Y-m-d H:i:s');

    foreach ($students as $reg_no) {
        $student = $this->AMS->get_student($reg_no);

        if ($student) {
            $regulation = (int)$student->regulation;
           $table = 'student_course_registration';


            $semester = $this->AMS->get_registered_subject_semester($reg_no, $subject_code, $table);

            $cycle = $this->AMS->get_cycle_for_student_subject($reg_no, $subject_code);

          
            $this->db->where([
                'register_no' => $reg_no,
                'subject_code' => $subject_code
            ]);
            $exists = $this->db->get($table)->row();

            $data = [
                'digital_id'        => $student->digital_id,
                'register_no'       => $student->register_no,
                'subject_code'      => $subject_code,
                'semester'          => $semester,
                'registration_date' => $in_date,
                'staffid'           => $faculty_id
            ];

            if ($exists) {
               
                $this->db->where([
                    'register_no' => $reg_no,
                    'subject_code' => $subject_code
                ]);
                $this->db->update($table, ['staffid' => $faculty_id]);
            } else {
                
                $this->db->insert($table, $data);
            }
            
            $this->db->where([
                'subcode' => $subject_code,
                'staffid' => $faculty_id,
                'program' => $student->program,
                'batch' => $student->year_of_joining,
                'regulation' => $student->regulation,
                //'section' => $student->section,
				'section' => NULL,
                'sem' => $semester,
                'cycle' => $cycle
            ]);
            $sublink_exists = $this->db->get('sublink')->row();

            $sublink_data = [
                'program'      => $student->program,
                'batch'        => $student->year_of_joining,
                'regulation'   => $student->regulation,
                //'section'      => $student->section,
				'section' => NULL,
                'subcode'      => $subject_code,
                'staffid'      => $faculty_id,
                'sem'          => $semester,
                'subtype'      => 0,
                'coordinator'  => 0,
                'type'         => 0,
                'cycle'        => $cycle,
				'open_book'        => 0,
                'in_date'      => $in_date
            ];

            if ($sublink_exists) {
               
                $this->db->where([
                    'subcode' => $subject_code,
                    'program' => $student->program,
                    'batch' => $student->year_of_joining,
                    'regulation' => $student->regulation,
                    'section' => $student->section,
                    'sem' => $semester,
                    'cycle' => $cycle
                ]);
                $this->db->update('sublink', ['staffid' => $faculty_id]);
            } else {
                $this->db->insert('sublink', $sublink_data);
            }
        }
    }

    echo json_encode(['status' => 'success']);
}*/
public function arrearlab_entry(){
	 $this->load->view('Admin/arrearlab_entry');
 }
public function get_subjects_by_type()
{
    $type = $this->input->post('type');
    $cycle = $this->input->post('cycle'); // new line

    $subjects = $this->AMS->get_arrear_subjects_by_type($type, $cycle);

    if (!empty($subjects)) {
        $options = '<option value="">Select Subject</option>';
        foreach ($subjects as $subject) {
            $options .= '<option value="'.$subject->subject_code.'">'.$subject->subject_code.' - '.$subject->subject_name.'</option>';
        }
    } else {
        $options = '<option value="">No subjects with arrears</option>';
    }
    echo $options;
}


public function get_faculty_list() {
   
    $faculty_list = $this->AMS->get_faculty_data(); 

    $output = '<option value="">Select Faculty</option>';
    foreach ($faculty_list as $faculty) {
        $output .= '<option value="'.$faculty['staffid'].'">'.$faculty['staffid'].' - '.$faculty['staffname'].'</option>';
    }
    echo $output;
}
/*public function get_arrear_students_by_subject() {
    $subject_code = $this->input->post('subject_code');
    $students = $this->AMS->get_arrear_list($subject_code);

    foreach ($students as &$student) {
    $reg_no = $student['register_no'];
    $assigned_staff = $this->AMS->get_assigned_staff_for_student($reg_no, $subject_code);

    if ($assigned_staff) {
        $student['assigned'] = true;
        $student['assigned_staff'] = $assigned_staff->staffid . ' - ' . $assigned_staff->staffname;
    } else {
        $student['assigned'] = false;
        $student['assigned_staff'] = '-';
    }
}

    echo json_encode($students);
}*/


 /*public function save_faculty_entry()
{
    $students = $this->input->post('students');
    $faculty_id = $this->input->post('faculty_id');
    $subject_code = $this->input->post('subject_code');
    $in_date = date('Y-m-d H:i:s');

    foreach ($students as $reg_no) {
        $student = $this->AMS->get_student($reg_no);

        if ($student) {
            $regulation = (int)$student->regulation;
           $table = 'student_course_registration';


            $semester = $this->AMS->get_registered_subject_semester($reg_no, $subject_code, $table);

            $cycle = $this->AMS->get_cycle_for_student_subject($reg_no, $subject_code);

          
            $this->db->where([
                'register_no' => $reg_no,
                'subject_code' => $subject_code
            ]);
            $exists = $this->db->get($table)->row();

            $data = [
                'digital_id'        => $student->digital_id,
                'register_no'       => $student->register_no,
                'subject_code'      => $subject_code,
                'semester'          => $semester,
                'registration_date' => $in_date,
                'staffid'           => $faculty_id
            ];

            if ($exists) {
               
                $this->db->where([
                    'register_no' => $reg_no,
                    'subject_code' => $subject_code
                ]);
                $this->db->update($table, ['staffid' => $faculty_id]);
            } else {
                
                $this->db->insert($table, $data);
            }
            
            $this->db->where([
                'subcode' => $subject_code,
                'staffid' => $faculty_id,
                'program' => $student->program,
                'batch' => $student->year_of_joining,
                'regulation' => $student->regulation,
                //'section' => $student->section,
				'section' => NULL,
                'sem' => $semester,
                'cycle' => $cycle
            ]);
            $sublink_exists = $this->db->get('sublink')->row();

            $sublink_data = [
                'program'      => $student->program,
                'batch'        => $student->year_of_joining,
                'regulation'   => $student->regulation,
                //'section'      => $student->section,
				'section' => NULL,
                'subcode'      => $subject_code,
                'staffid'      => $faculty_id,
                'sem'          => $semester,
                'subtype'      => 0,
                'coordinator'  => 0,
                'type'         => 0,
                'cycle'        => $cycle,
                'in_date'      => $in_date
            ];

            if ($sublink_exists) {
               
                $this->db->where([
                    'subcode' => $subject_code,
                    'program' => $student->program,
                    'batch' => $student->year_of_joining,
                    'regulation' => $student->regulation,
                    'section' => $student->section,
                    'sem' => $semester,
                    'cycle' => $cycle
                ]);
                $this->db->update('sublink', ['staffid' => $faculty_id]);
            } else {
                $this->db->insert('sublink', $sublink_data);
            }
        }
    }

    echo json_encode(['status' => 'success']);
}*/
public function save_faculty_entry()
{
    $students     = $this->input->post('students');
    $faculty_id   = $this->input->post('faculty_id');
    $subject_code = $this->input->post('subject_code');
    $in_date      = date('Y-m-d H:i:s');

    foreach ($students as $reg_no)
    {
        $student = $this->AMS->get_student($reg_no);
        if (!$student) continue;

        // Common values
        $semester = $this->AMS->get_registered_subject_semester($reg_no, $subject_code, 'student_course_registration');
        $cycle    = $this->AMS->get_cycle_for_student_subject($reg_no, $subject_code);

        // ---- TABLE LIST (UPDATE BOTH ALWAYS) ----
        $tables = [
            'student_course_registration',
            'student_course_registration_r2021'
        ];

        foreach ($tables as $table)
        {
            // Is student already recorded?
            $this->db->where('register_no', $reg_no)
                     ->where('subject_code', $subject_code);

            $exists = $this->db->get($table)->row();

            $data = [
                'digital_id'        => $student->digital_id,
                'register_no'       => $student->register_no,
                'subject_code'      => $subject_code,
                'semester'          => $semester,
                'registration_date' => $in_date,
                'staffid'           => $faculty_id
            ];

            if ($exists) {
                $this->db->where('register_no', $reg_no)
                         ->where('subject_code', $subject_code)
                         ->update($table, ['staffid' => $faculty_id]);
            } else {
                $this->db->insert($table, $data);
            }
        }

        // ---- SUBLINK HANDLING (ONLY ONCE) ----
        $this->db->where([
            'subcode'    => $subject_code,
            'program'    => $student->program,
            'batch'      => $student->year_of_joining,
            'regulation' => $student->regulation,
            'section'    => NULL,
            'sem'        => $semester,
            'cycle'      => $cycle
        ]);

        $sublink_exists = $this->db->get('sublink')->row();

        $sublink_data = [
            'program'     => $student->program,
            'batch'       => $student->year_of_joining,
            'regulation'  => $student->regulation,
            'section'     => NULL,
            'subcode'     => $subject_code,
            'staffid'     => $faculty_id,
            'sem'         => $semester,
            'subtype'     => 0,
            'coordinator' => 0,
            'type'        => 0,
            'cycle'       => $cycle,
            'in_date'     => $in_date
        ];

        if ($sublink_exists) {
            $this->db->where([
                'subcode'    => $subject_code,
                'program'    => $student->program,
                'batch'      => $student->year_of_joining,
                'regulation' => $student->regulation,
                'section'    => NULL,
                'sem'        => $semester,
                'cycle'      => $cycle
            ])->update('sublink', ['staffid' => $faculty_id]);
        } else {
            $this->db->insert('sublink', $sublink_data);
        }

    } // end foreach student

    echo json_encode(['status' => 'success']);
}
public function get_arrear_students_by_subject() {
    $subject_code = $this->input->post('subject_code');
    $cycle = $this->input->post('cycle'); // added

    $students = $this->AMS->get_arrear_list($subject_code, $cycle);


    foreach ($students as &$student) {
        $reg_no = $student['register_no'];
        $assigned_staff = $this->AMS->get_assigned_staff_for_student($reg_no, $subject_code, $cycle);

        if ($assigned_staff) {
            $student['assigned'] = true;
            $student['assigned_staff'] = $assigned_staff->staffid . ' - ' . $assigned_staff->staffname;
        } else {
            $student['assigned'] = false;
            $student['assigned_staff'] = '-';
        }
    }

    echo json_encode($students);
}
public function change_faculty_assignment()
{
    $reg_no = $this->input->post('register_no');
    $subject_code = $this->input->post('subject_code');
    $faculty_id = $this->input->post('faculty_id');
    $cycle = $this->input->post('cycle');

    // Get student info
    $student = $this->AMS->get_student($reg_no);
    $semester = $this->AMS->get_registered_subject_semester($reg_no, $subject_code, 'student_course_registration');

    if ($student) {

        // ✅ 1. Update student_course_registration
        $this->db->where([
            'register_no' => $reg_no,
            'subject_code' => $subject_code
        ]);
        $this->db->update('student_course_registration', ['staffid' => $faculty_id]);

        // ✅ 2. Update sublink (with full identifying columns)
        $this->db->where([
            'subcode' => $subject_code,
            'program' => $student->program,
            'batch' => $student->year_of_joining,
            'regulation' => $student->regulation,
            'section' => NULL, // or $student->section if you’re using sections
            'sem' => $semester,
            'cycle' => $cycle
        ]);
        $exists = $this->db->get('sublink')->row();

        if ($exists) {
            // Update existing
            $this->db->where([
                'subcode' => $subject_code,
                'program' => $student->program,
                'batch' => $student->year_of_joining,
                'regulation' => $student->regulation,
                'section' => NULL,
                'sem' => $semester,
                'cycle' => $cycle
            ]);
            $this->db->update('sublink', ['staffid' => $faculty_id]);
        } else {
            // Insert new if not found
            $this->db->insert('sublink', [
                'program'      => $student->program,
                'batch'        => $student->year_of_joining,
                'regulation'   => $student->regulation,
                'section'      => NULL,
                'subcode'      => $subject_code,
                'staffid'      => $faculty_id,
                'sem'          => $semester,
                'subtype'      => 0,
                'coordinator'  => 0,
                'type'         => 0,
                'cycle'        => $cycle,
                'in_date'      => date('Y-m-d H:i:s')
            ]);
        }

        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Student not found']);
    }
}

public function lab_project_claim_report(){
	 $this->load->view('Admin/lab_project_claim_report');
 }
   public function get_lab_project_claim_report() {
    $cycle        = $this->input->post('cycle');
    $category     = $this->input->post('category');
    $option_type  = $this->input->post('option_type');
    $startdate    = $this->input->post('startdate');
    $enddate      = $this->input->post('enddate');
    $program_type = $this->input->post('program_type'); 

    $use_date_filter = (!empty($startdate) && !empty($enddate));

    if ($category === 'Lab') {
        if ($option_type === 'External') {
            $table_html = '<p>No data available for Lab External claim.</p>';
        } else {
            $table_html = $this->AMS->get_lab_internal_claim_table(
    $cycle,
    $option_type,
    $program_type, 
    $use_date_filter ? $startdate : null,
    $use_date_filter ? $enddate : null
);

        }

    } elseif ($category === 'Project') {
        if ($option_type === 'External') {
            if ($program_type === 'PG') {
                
                $table_html = $this->AMS->get_project_external_claim_table_pg(
                    $cycle, $option_type,
                    $use_date_filter ? $startdate : null,
                    $use_date_filter ? $enddate : null
                );
            } else {
                
                $table_html = $this->AMS->get_project_external_claim_table(
                    $cycle, $option_type,
                    $use_date_filter ? $startdate : null,
                    $use_date_filter ? $enddate : null,
                    $program_type
                );
            }

        } else {
            $table_html = $this->AMS->get_project_internal_claim_table(
                $cycle, $option_type,
                $use_date_filter ? $startdate : null,
                $use_date_filter ? $enddate : null,
                $program_type
            );
        }

    } else {
        $table_html = '<p>No data available for the selected category.</p>';
    }

    echo $table_html;
}
public function edit_external_examiner_details(){
	 $this->load->view('Admin/edit_external_examiner_details');
 }
 public function get_subject_table_by_cycle() {
    $cycle = $this->input->post('cycle');
    $html = $this->AMS->get_subjects_html_by_cycle($cycle);
    echo $html;
}

public function update_examiner_details() {
    $data = $this->input->post();

    $updateData = [
        'institution' => $data['institution'],
        'designation' => $data['designation'],
        'department' => $data['department'],
        'address' => $data['address'],
        'mobile' => $data['mobile'],
        'email' => $data['email']
    ];

    $this->db->where('TRIM(name)', trim($data['name']));
    $this->db->where('cycle', $data['cycle']);
    $this->db->update('subject_experts', $updateData);

    echo "success";
}


public function all_staffs_appraisal_form(){
	 $this->load->view('Admin/all_staffs_appraisal_form');
 }

public function get_teaching_load_data()
{
    $year = $this->input->get('year');
    $semester_type = $this->input->get('semester_type');
    $staff_id = $this->input->get('staff_id') ?: $this->session->userdata('username');

    $html = $this->AMS->get_semester_teaching_load_html($year, $staff_id, $semester_type);

    echo json_encode([
        'status' => !empty($html),
        'data' => $html
    ]);
}

public function get_staff_details() {
    $staff_id = $this->input->get('staff_id');

    if (!$staff_id) {
        echo json_encode(null);
        return;
    }

    $staff = $this->db->get_where('staff', ['staffid' => $staff_id])->row_array();

    if ($staff) {
        $data = [
            'name' => $staff['staffname'],
            'staffid' => $staff['staffid'],
            'designation' => $staff['desg'],
            'department' => $staff['dept'],
            'email' => $staff['email'],
            'mobile' => $staff['mobile']
        ];
        echo json_encode($data);
    } else {
        echo json_encode(null);
    }
}
public function get_research_guidance()
{
    $staff_id = $this->input->get('staff_id'); // from AJAX
    $year     = $this->input->get('year');

    if (empty($staff_id) || empty($year)) {
        echo "Missing Staff ID or Year";
        return;
    }

    
    $html = $this->AMS->get_research_guidance_html($staff_id, $year);

    echo $html; // send back to AJAX
}
public function get_partc_content()
{
    $staff_id = $this->input->post('staff_id');
    $year = $this->input->post('year');

    if (empty($staff_id) || empty($year)) {
        echo '<p class="text-danger text-center">Missing Staff ID or Year.</p>';
        return;
    }

 
    $html = $this->AMS->get_partc_content($staff_id, $year);

    echo $html;
}
public function d_student_feedback() {
    $year = $this->input->post('year');
    $semester_type = $this->input->post('semester_type');
    $staff_id = $this->input->post('staff_id');

    $data = $this->AMS->get_feedback($staff_id, $year, $semester_type);
    
    // Enhance the data with section information
    if (!empty($data)) {
        foreach ($data as &$item) {
            $sections = $this->AMS->get_subject_details_with_sections(
                $item['subject_code'], 
                $staff_id, 
                $year, 
                $semester_type
            );
            
            if (!empty($sections)) {
                sort($sections);
                $item['display_code'] = $item['subject_code'] . ' (' . implode(', ', $sections) . ')';
            } else {
                $item['display_code'] = $item['subject_code'];
            }
        }
    }

    if ($data) {
        echo json_encode(['status' => true, 'data' => $data]);
    } else {
        echo json_encode(['status' => false, 'data' => []]);
    }
}

public function overall_appraisal_report(){
	 $this->load->view('Admin/overall_appraisal_report');
 }
 public function get_appraisal_report()
{
    $year = $this->input->post('year');

    $table_html = $this->AMS->get_appraisal_report_table($year);

    echo $table_html; // direct HTML return
}

public function get_appraisal_staff_list()
{
    $year = $this->input->post('year');
    $part = $this->input->post('part');
    $dept = $this->input->post('dept');

    $table_html = $this->AMS->get_appraisal_staff_list($year, $part, $dept);

    echo $table_html;
}
public function overall_consultancy_report(){
	 $this->load->view('Admin/overall_consultancy_report');
 }
public function get_consultancy_report()
{
    $from = $this->input->post('from_month_year'); // format: YYYY-MM
    $to   = $this->input->post('to_month_year');   // format: YYYY-MM

    // Convert YYYY-MM to YYYY-MM-01 for SQL comparison
    $from_date = date("Y-m-01", strtotime($from));
    $to_date   = date("Y-m-t", strtotime($to)); // end of month

    $table_html = $this->AMS->get_consultancy_report_table($from_date, $to_date);

    echo $table_html;
}
public function get_consultancy_staff_list()
{
    $dept = $this->input->post('dept');
    $type = $this->input->post('type');
    $from_date = $this->input->post('from_date');
    $to_date   = $this->input->post('to_date');


    $staff_html = $this->AMS->get_consultancy_staff_details($dept, $type, $from_date, $to_date);

    echo $staff_html;
}
public function overall_funded_report(){
	 $this->load->view('Admin/overall_funded_report');
 }


public function get_funded_project_report() {
    $from = $this->input->post('from_month_year'); // format: YYYY-MM
    $to   = $this->input->post('to_month_year');   // format: YYYY-MM

    // Convert YYYY-MM to first & last date of month
    $from_date = date("Y-m-01", strtotime($from));
    $to_date   = date("Y-m-t", strtotime($to));

    $table_html = $this->AMS->get_funded_project_report_table($from_date, $to_date);

    echo $table_html;
}

public function get_funded_project_faculty() {
    $dept = $this->input->post('dept');
    $from_date = $this->input->post('from_date');
    $to_date = $this->input->post('to_date');

    $staff_html = $this->AMS->get_funded_project_faculty($dept, $from_date, $to_date);

    echo $staff_html;
}
public function patent_claim_approval(){
	 $this->load->view('Admin/patent_claim_approval');
 }
  public function fetch_patent_claims()
    {
        $ptype = $this->input->post('ptype');
        $faculty = $this->input->post('faculty');
        $fmonth = $this->input->post('fmonth');
	    $tmonth  = $this->input->post('tmonth');

        // Call model
         $table = $this->AMS->get_patent_claims($ptype, $fmonth, $faculty, $tmonth);
        echo $table; // return HTML table directly
    }
public function approve_patent()
{
    $patent_id = trim($this->input->post('patent_id'));
    $staffid = $this->session->userdata('username'); // logged-in staff

    // Optional: check if patent exists first
    $exists = $this->db->where('patent_id', $patent_id)
                       ->get('patent')
                       ->row();

    if(!$exists){
        echo json_encode(['status'=>'error','message'=>'Patent not found']);
        return;
    }

    // Check if this staff has already approved this patent
    $alreadyApproved = $this->db
                            ->where('patent_id', $patent_id)
                            ->where('staffid', $staffid)
                            ->get('patent_approval')
                            ->row();

    if($alreadyApproved){
        echo json_encode(['status'=>'error','message'=>'Patent already approved']);
        return;
    }

    // Insert approval
    $data = [
        'patent_id' => $patent_id,
        'staffid' => $staffid,
        'approved_date' => date('Y-m-d H:i:s')
    ];

    $insert = $this->db->insert('patent_approval', $data);

    if($insert){
        echo json_encode(['status'=>'success']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Database insert failed']);
    }
}
	public function upload_course_registration_subjects(){
	$this->load->view('admin/upload_course_registration_subjects');
}

    public function upload_course_registration_subjects_file(){

        if (!empty($_FILES['file']['name'])) {

            $file = $_FILES['file']['tmp_name'];
            $handle = fopen($file, "r");

           

            // Skip header row
            fgetcsv($handle);

            $insertData = [];

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

                $insertData[] = [
                    'degree'        => $data[0],
                    'program'       => $data[1],
                    'sem'           => $data[2],
                    'subject_code'  => $data[3],
                    'subject_name'  => $data[4],
                    'credits'       => $data[5],
                    'regulation'    => $data[6],
                    'subgroup'      => $data[7],
                    'honours'       => $data[8]
                ];
            }

            fclose($handle);

            if (!empty($insertData)) {
                $this->AMS->insert_batch_subjects($insertData);

                echo json_encode([
                    'result' => true,
                    'msg'    => 'CSV Uploaded Successfully'
                ]);
            } else {
                echo json_encode([
                    'result' => false,
                    'msg'    => 'CSV file empty'
                ]);
            }

        } else {
            echo json_encode([
                'result' => false,
                'msg'    => 'Please upload CSV file'
            ]);
        }
    }
	public function subjectexpert_details(){
	 $this->load->view('Admin/subjectexpert_details');
 }
    public function get_subject_experts() {
    $cycle = $this->input->post('cycle');
    
    if($cycle) {
        $summary = $this->AMS->get_experts_summary($cycle);
        $table = $this->AMS->get_subject_experts_table($cycle);
        
        // Combine summary and table
        $output = $summary . $table;
        
        // Return the combined HTML
        echo $output;
        
    } else {
        echo '<div class="alert alert-danger">Invalid cycle selected</div>';
    }
}
public function photocopy_data(){
	 $this->load->view('Admin/photocopy_data');
 }
 public function get_revaluation_photocopy_data() {
    $cycle = $this->input->post('cycle');
    $category = $this->input->post('category'); // 'photocopy' or 'revaluation'
    $data_type = $this->input->post('data_type'); // 'data' or 'details'
    
    if($cycle && $category && $data_type) {
        if($category == 'photocopy') {
            if($data_type == 'data') {
                // Return photocopy summary data
                echo $this->AMS->get_photocopy_summary($cycle);
            } else {
                // Return photocopy details
                echo $this->AMS->get_photocopy_details($cycle);
            }
        } else if($category == 'revaluation') {
            if($data_type == 'data') {
                // Return revaluation summary data
                echo $this->AMS->get_revaluation_summary($cycle);
            } else {
                // Return revaluation details
                echo $this->AMS->get_revaluation_details($cycle);
            }
        }
    } else {
        echo '<div class="alert alert-danger">Please select all options</div>';
    }
}
public function online_course(){
	 $this->load->view('Admin/online_course');
 }
public function get_online_course_table()
{
    $degree = $this->input->post('degree');
    $branch = $this->input->post('branch');
    $batch_raw = $this->input->post('batch');
    $register_no = $this->input->post('register_no');
    $subject_code = $this->input->post('subject_code');

    $batch = substr($batch_raw, 0, 4);

    if (!$degree || !$branch || !$batch) {
        echo '<div class="alert alert-warning">Please select Degree, Branch and Batch</div>';
        return;
    }

    $query = $this->AMS->get_online_course_student_marks($degree, $branch, $batch, $register_no, $subject_code);

    if ($query->num_rows() == 0) {
        echo '<div class="alert alert-danger">No data found</div>';
        return;
    }

    $html = '<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped">
    <thead class="bg-success text-white">
        <tr>
            <th>S.No</th>
            <th>Register No</th>
            <th>Name</th>
            <th>Subject Code</th>
            <th>Subject Name</th>
            <th>Semester</th>
            <th>Cycle of Registeration</th>
            <th>Marks</th>
            <th>Grade</th>
        </tr>
    </thead>
    <tbody>';

    $i = 1;
    foreach ($query->result() as $row) {
        $html .= '<tr>
            <td>'.$i++.'</td>
            <td>'.htmlspecialchars($row->register_no).'</td>
            <td>'.htmlspecialchars($row->name).'</td>
            <td>'.htmlspecialchars($row->subject_code).'</td>
            <td>'.htmlspecialchars($row->subject_name).'</td>
            <td>'.htmlspecialchars($row->semester).'</td>
            <td>'.htmlspecialchars($row->cycle ?? "-").'</td>
            <td>'.htmlspecialchars($row->marks ?? "NA").'</td>
            <td>'.htmlspecialchars($row->grade ?? "NA").'</td>
        </tr>';
    }

    $html .= '</tbody></table></div>';

   
    $html .= '
<div class="d-flex justify-content-between mt-3">
    <div>
        <span class="badge badge-info p-2">Total Records: '.($i-1).'</span>
    </div>
    <div>
        <button type="button" class="btn btn-success" onclick="exportToExcel()">
            <i class="fa fa-file-excel"></i> Download Excel
        </button>
    </div>
</div>';

    echo $html;
}
public function lock_results(){
	 $this->load->view('Admin/lock_results');
 }
 

    



    

   
    // Get data by cycle with filters
public function get_subject_table_by_cycles() {
    $cycle = $this->input->post('cycle');
    $regulation = $this->input->post('regulation');
    $batch = $this->input->post('batch');
    
    $results = $this->AMS->get_results_by_cycle_with_filters($cycle, $regulation, $batch);
    echo json_encode($results);
}
    // Lock/Unlock record
    public function lock_result() {
        $id = $this->input->post('id');
        $action = $this->input->post('action');
        
        $value = ($action == 'lock') ? 0 : 1;
        
        $result = $this->AMS->update_lock_status($id, $value);
        
        echo json_encode(['success' => $result]);
    }
	
// Get all batches
public function get_all_batches() {
    $this->db->distinct();
    $this->db->select('batch');
    $this->db->from('result_regular');
    $this->db->where('batch IS NOT NULL');
    $this->db->order_by('batch', 'DESC');
    $query = $this->db->get();
    
    $html = '';
    foreach($query->result() as $row) {
        $html .= '<option value="'.$row->batch.'">'.$row->batch.'</option>';
    }
    echo $html;
}
// Lock/Unlock all records with filters
public function lock_all_results() {
    $cycle = $this->input->post('cycle');
    $action = $this->input->post('action');
    $regulation = $this->input->post('regulation');
    $batch = $this->input->post('batch');
    
    if (!$cycle) {
        echo json_encode(['success' => false, 'message' => 'Cycle is required']);
        return;
    }
    
    $value = ($action == 'lock') ? 0 : 1;
    
    $result = $this->AMS->update_all_lock_status_with_filters($cycle, $value, $regulation, $batch);
    
    echo json_encode(['success' => $result]);
}
// Get batches based on selected cycle and regulation
public function get_batches_by_regulation() {
    $cycle = $this->input->post('cycle');
    $regulation = $this->input->post('regulation');
    
    $this->db->distinct();
    $this->db->select('batch');
    $this->db->from('result_regular');
    $this->db->where('cycle', $cycle);
    $this->db->where('regulation', $regulation);
    $this->db->where('batch IS NOT NULL');
    $this->db->where('batch !=', '');
    $this->db->order_by('batch', 'DESC');
    $query = $this->db->get();
    
    $html = '';
    foreach($query->result() as $row) {
        $html .= '<option value="'.$row->batch.'">'.$row->batch.'</option>';
    }
    echo $html;
}
// Get revaluation data by cycle with filters
public function get_revaluation_table_by_cycles() {
    $cycle = $this->input->post('cycle');
    $regulation = $this->input->post('regulation');
    $batch = $this->input->post('batch');
    
    $results = $this->AMS->get_revaluation_results_by_cycle_with_filters($cycle, $regulation, $batch);
    echo json_encode($results);
}

// Lock/Unlock revaluation record
public function lock_revaluation_result() {
    $id = $this->input->post('id');
    $action = $this->input->post('action');
    
    $value = ($action == 'lock') ? 0 : 1;
    
    $result = $this->AMS->update_revaluation_lock_status($id, $value);
    
    echo json_encode(['success' => $result]);
}

// Lock/Unlock all revaluation records with filters
public function lock_all_revaluation_results() {
    $cycle = $this->input->post('cycle');
    $action = $this->input->post('action');
    $regulation = $this->input->post('regulation');
    $batch = $this->input->post('batch');
    
    if (!$cycle) {
        echo json_encode(['success' => false, 'message' => 'Cycle is required']);
        return;
    }
    
    $value = ($action == 'lock') ? 0 : 1;
    
    $result = $this->AMS->update_all_revaluation_lock_status_with_filters($cycle, $value, $regulation, $batch);
    
    echo json_encode(['success' => $result]);
}
public function assighned_staff(){
	 $this->load->view('Admin/assighned_staff');
 }
 
public function get_subjects_by_staff() {

    $cycle   = $this->input->post('cycle');
    $degree  = $this->input->post('degree');
    $branch  = $this->input->post('branch');
    $subcode = $this->input->post('subcode');

    $data = $this->AMS->get_assigned_subjects($cycle, $degree, $branch, $subcode);

    if(empty($data)) {
        echo json_encode(['status' => 'error']);
    } else {
        echo json_encode(['status' => 'success', 'data' => $data]);
    }
}
public function update_coordinator() {

    $program    = $this->input->post('program');
    $batch      = $this->input->post('batch');
    $regulation = $this->input->post('regulation');
    $section    = $this->input->post('section');
    $subcode    = $this->input->post('subcode');
    $staffid    = $this->input->post('staffid');
    $sem        = $this->input->post('sem');
    $status     = $this->input->post('status');

    // 🔥 STEP 1: Reset all coordinators for that subject
    $this->db->where('subcode', $subcode);
    $this->db->update('sublink', ['coordinator' => 0]);

    // 🔥 STEP 2: Set selected row as coordinator
    if($status == 1){

        $this->db->where('program', $program);
        $this->db->where('batch', $batch);
        $this->db->where('regulation', $regulation);
        $this->db->where('subcode', $subcode);
        $this->db->where('staffid', $staffid);
        $this->db->where('sem', $sem);

        if($section == '' || $section == null){
            $this->db->where('section IS NULL', null, false);
        } else {
            $this->db->where('section', $section);
        }

        $this->db->update('sublink', ['coordinator' => 1]);
    }

    echo json_encode(['status'=>'success']);
}
   public function overall_patent_report(){
	 $this->load->view('Admin/overall_patent_report');
 }
// AJAX: Get the report table HTML
public function get_patent_report()
{
    $from_date = $this->input->post('from_date');
    $to_date   = $this->input->post('to_date');

    if (!$from_date || !$to_date) {
        echo "Please select valid dates.";
        return;
    }

    $table_html = $this->AMS->get_patent_report_table($from_date, $to_date);
    echo $table_html;
}

// AJAX: Get detailed list of patents for a specific department & type
public function get_patent_details()
{
    $dept        = $this->input->post('dept');
    $patent_type = $this->input->post('patent_type');
    $from_date   = $this->input->post('from_date');
    $to_date     = $this->input->post('to_date');

    $details_html = $this->AMS->get_patent_details_list($dept, $patent_type, $from_date, $to_date);
    echo $details_html;
}
    public function qpunused(){
	 $this->load->view('Admin/qpunused');
 } 
public function get_unused_papers() {
    if (!$this->input->is_ajax_request() || strtolower($_SERVER['REQUEST_METHOD']) !== 'post') {
        show_404();
    }

    $from_date = $this->input->post('from_date');
    $to_date   = $this->input->post('to_date');

    if (empty($from_date) || empty($to_date)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing date parameters']);
        return;
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid date format (use YYYY-MM-DD)']);
        return;
    }

   

    $sql = "SELECT d.subject_code, s.subject_name, s.regulation, MIN(d.exam_date) AS exam_date
            FROM (
                SELECT subject_code, exam_date
                FROM dummyno
                WHERE exam_date >= ? AND exam_date <= ?
                GROUP BY subject_code, exam_date
                HAVING COUNT(*) = SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END)
            ) d
            LEFT JOIN subject s ON d.subject_code = s.subject_code
            GROUP BY d.subject_code, s.subject_name, s.regulation
            ORDER BY d.exam_date ASC";

    $query = $this->db->query($sql, [$from_date, $to_date]);
    $results = $query->result_array();

    echo json_encode(['status' => 'success', 'data' => $results]);
}

public function withheld(){
	 $this->load->view('Admin/withheld');
 } 


public function save_withheld()
{
    $reg_no   = $this->input->post('reg_no');
    $cycle    = $this->input->post('cycle');
    $category = $this->input->post('category');

    $check = $this->AMS->check_register($reg_no, $cycle);

    if($check->num_rows() > 0)
    {
        echo json_encode([
            'status' => 0,
            'message' => 'Already Exists For This Cycle'
        ]);

        return;
    }

    $data = [

        'register_no' => $reg_no,

        'wh_category' => $category,

        'cycle' => $cycle,

        'status' => 0
    ];

    $insert = $this->AMS->insert_withheld($data);

    if($insert)
    {
        echo json_encode([
            'status' => 1,
            'message' => 'Entry Added Successfully'
        ]);
    }
    else
    {
        echo json_encode([
            'status' => 0,
            'message' => 'Insert Failed'
        ]);
    }
}



// CONTROLLER

public function get_withheld_students()
{
    $cycle = $this->input->post('cycle');

    $students = $this->AMS->get_withheld_students($cycle);

    $output = '';

    $output .= '

    <table class="table table-bordered">

        <tr>
            <th>S.No</th>
            <th>Register No</th>
			<th>Name</th>
            <th>WH Category</th>
            <th>No of Times(Cycle)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

    ';

    $i = 1;

    foreach($students as $row)
    {

        // CATEGORY

        if($row->wh_category == 2)
        {
            $category = 'Malpractice';
        }
        else
        {
            $category = 'Want Of Clarification';
        }


        // PREVIOUS CYCLES

        $previous_cycles = $this->AMS->get_previous_cycles(
            $row->register_no,
            $row->cycle
        );

        $count = count($previous_cycles);

        $cycle_list = [];

        foreach($previous_cycles as $c)
        {
            $cycle_list[] = $c->cycle;
        }

        if($count > 0)
        {
            $display_count = $count.' ('.implode(', ', $cycle_list).')';
        }
        else
        {
            $display_count = '0';
        }


        // STATUS

        if($row->status == 0)
        {
            $button = '

            <button class="btn btn-success btn-sm"
                onclick="publish_result('.$row->id.')">

                Publish

            </button>

            ';
        }
        else
        {
            $button = '

            <span class="badge badge-primary">

                Published

            </span>

            ';
        }


        // REMOVE BUTTON

        $remove_button = '

        <button class="btn btn-danger btn-sm"
            onclick="remove_withheld('.$row->id.')">

            Remove

        </button>

        ';


        // TABLE ROW

        $output .= '

        <tr>

            <td>'.$i++.'</td>

            <td>'.$row->register_no.'</td>
			<td>'.$row->name.'</td>

            <td>'.$category.'</td>

            <td>'.$display_count.'</td>

            <td>'.$button.'</td>

            <td>'.$remove_button.'</td>

        </tr>

        ';
    }

    $output .= '</table>';

    echo $output;
}
public function publish_result()
{
    $id = $this->input->post('id');

    $update = $this->AMS->publish_result($id);

    if($update)
    {
        echo json_encode([
            'status' => 1,
            'message' => 'Result Published Successfully'
        ]);
    }
    else
    {
        echo json_encode([
            'status' => 0,
            'message' => 'Update Failed'
        ]);
    }
}
public function remove_withheld()
{
    $id = $this->input->post('id');

    $this->db->where('id', $id);

    $delete = $this->db->delete('withheld');

    if($delete)
    {
        echo json_encode([
            'status' => 1
        ]);
    }
    else
    {
        echo json_encode([
            'status' => 0
        ]);
    }
}
public function student_details(){
	 $this->load->view('Admin/student_details');
 }
  public function get_student()
    {
        $regno = $this->input->post('regno');

        $student = $this->AMS->get_student_by_regno($regno);

        echo json_encode($student);
    }

    public function update_student()
{
    $regno = $this->input->post('regno');

    $data = $this->input->post();

    unset($data['regno']);

    $this->db->where('register_no', $regno);
    $result = $this->db->update('student', $data);

    echo json_encode([
        'success' => $result
    ]);
}

//Hema code 		
	










	
		
	}
