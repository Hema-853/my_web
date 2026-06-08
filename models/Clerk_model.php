    <?php
 defined('BASEPATH') or exit('No direct script access allowed');
class Clerk_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model_second', 'GMS');
        $this->load->model('Auth_model', 'AU');
        $this->staffid = $this->session->userdata('username');

    }

	 public function get_subject_phd($sem)
    {

       $this->db->select("distinct(subject_code)");
       $this->db->where('sem',$sem);
       $this->db->where('degree in ("M.B.A.","M.E.","M.TECH.")');
       $this->db->order_by('subject_code desc');
       $query=$this->db->get('subject_curriculum');
       $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Subject </option>';
            foreach ($query->result() as $row) {
                        $sub = $this->GMS->get_subject_info($row->subject_code);
                        $option.= '<option value="'.$row->subject_code.'">'.$row->subject_code.' - '.$sub['subname'].'</option>';
            }
        }
        return $option;
    }

     public function get_reg_phdsub($subject)
    {
        $this->db->select('max(regulation) as regulation');
        $this->db->from('subject_curriculum');
        $this->db->where('subject_code',$subject);
        $query = $this->db->get();
        $res = $query->row();
        $regulation = $res->regulation;
        return $regulation;
    }

	public function get_stdname($regno,$cycle)
    {
        $this->db->select('name');
        $this->db->from('student');
        $this->db->where('register_no',$regno);
        $query = $this->db->get();
        if($query->num_rows() ==1){

                $this->db->select('*');
                $this->db->from('attendance_lack');
                $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
                $att_lack=$this->db->get();
                if ($att_lack->num_rows() ==0){
                    $res = $query->row();
                        $name = $res->name;
                        return array('status'=>true,'name'=>$name,'msg'=>'');
                }else{
                  return array('status'=>false,'name'=>'','msg'=>'The given Register No. is Discontinued or Lack of Attendance!');
                }
        }else{
            return array('status'=>false,'name'=>'','msg'=>'Invalid Register No.!');
        }




    }

    public function phd_course_registration_details($cycle,$sem,$regulation,$subject,$staff,$regno)
    {

        $session = date("F Y", strtotime($cycle));
        $stafflogname = $this->session->userdata('name');
        $stafflogid = $this->session->userdata('username');
        $flag=0;

        $this->db->select('*');
        $this->db->from('student');
        $this->db->where('register_no',$regno);
        $this->db->where('status <>','discontinued');
        $this->db->order_by('digital_id');
        $query=$this->db->get();

        $table=$subname='';
        if ($query->num_rows() > 0) {

                $row=$query->row();
                $branch=$row->program;
                $batch=$row->year_of_joining;
                $name=$row->name;

                $this->db->select('program_name');
                $this->db->where('program_id',$branch);
                $pquery=$this->db->get('program');
                $presult=$pquery->row();
                $programname=$presult->program_name;

                if($subject)
				{
					$this->db->select('subject_name');
					$this->db->where('subject_code',$subject);
					$bquery=$this->db->get('subject_curriculum');
					$bresult=$bquery->row();
					$subname=$bresult->subject_name;
				}

                $sno=1;
                $td='';

                $table = '<table>
                      <thead class="cthead">
                         <tr><th style="display: none;"  colspan="7"><b> Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110</b> </th></tr>
                         <tr><th style="display: none;" colspan="6"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></th></tr>
                         <tr><th style="display: none;" colspan="6"> <b>Course Registration Report - '.$session.' </b></th></tr>
                         <tr style="display: none;"><th  colspan="6"></th></tr>
                         <tr>
                                <td style="display: none;" colspan="5"><b>Subject Code & Name : '.$subject.' - '.$subname.'</b></td>
                                <td style="display: none;"><b>Branch : ' .$programname.'</b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="2"><b>Batch : '.$batch.'</b></td>
                                <td style="display: none;"><b>Semester :'.$sem.'</b></td>
                                <td style="display: none;" colspan="2"><b>Section :</b></td>
                                <td style="display: none;"><b>Regulation :'.$regulation.'</b></td>
                         </tr>
                         <tr style="display: none;"><th  colspan="6"></th></tr>
                         <tr>
                             <td  class="cell-29" >S.No</td>
                             <td  class="cell-29" >Digital ID</td>
                             <td  class="cell-29" >Register No</td>
                             <td  class="cell-29" >Student Name</td>
                             <td  class="cell-29" >Subject Code</td>
                             <td  class="cell-29" >Faculty ID</td>
                             <td  class="cell-29" >Faculty Name</td>
                         </tr>
                      </thead>';
                $table .= '<tbody>';

                $sdata=array('register_no'=>$regno,'subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch);

                $this->db->select('*');
                $this->db->from('course_registration_department');
                $this->db->where($sdata);
                $this->db->order_by('register_no');
                $squery=$this->db->get();


                if ($squery->num_rows() <= 0) {
                        $i=0;

                        if($staff)
                        {
                            $this->db->select('staffname');
                            $this->db->from('staff');
                            $this->db->where('staffid',$staff);
                            $mquery=$this->db->get();
                            $result=$mquery->row();
                            $staffname=$result->staffname;
                        }else{
                            $staff = $staffname = '';
                        }
						$data=array('registration_date'=>$cycle,'register_no'=>$regno);

						$this->db->select('*');
						$this->db->from('course_registration_department');
						$this->db->where($data);
						$this->db->order_by('subject_code');
						$sqlquery=$this->db->get();
						if ($sqlquery->num_rows() > 0) {
							foreach ($sqlquery->result() as $phdrow)
							{
								$this->db->select('staffname');
								$this->db->from('staff');
								$this->db->where('staffid',$phdrow->staffid);
								$mquery=$this->db->get();
								$result=$mquery->row();
								$extstaff=$result->staffname;

								$table.='<tr><td  class="text-center">'.$sno++.'</td>';
								$table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid"  value="'.$phdrow->digital_id.'" disabled></td>';
								$table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$phdrow->register_no.'" disabled></td>';
								$table.='<td  class="text-left" disabled>'.$row->name.'</td>';
								$table.='<td  class="text-center" disabled>'.$phdrow->subject_code.'</td>';
								$table.='<td  class="text-center" disabled>'.$phdrow->staffid.'</td>';
								$table.='<td  class="text-left" disabled>'.$extstaff.'</td>';
								$table.='</tr>';
							}
						}

                        $table.='<tr id="'.$regno.'" name="'.$regno.'" class="noExl">';
                        $table.='<td  class="text-center">'.$sno++.'</td>';
                        $table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid"  value="'.$row->digital_id.'" readonly></td>';
                        $table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$regno.'" readonly></td>';
                        $table.='<td  class="text-left" readonly>'.$row->name.'</td>';
                        $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                        $table.='<td> <input type="text" class="text-center courseregister facid"  name="facultyid" id="facultyid"  value= "'.$staff.'" readonly></td>';
                        $table.='<td> <input type="text" class="text-left courseregister facname" name="facultyname" id="facultyname" value="'.$staffname.'" readonly></td>';
                        $table.='</tr>';
                        $i++;

                } else {
                    $i=0;
                    $flag = 1;
                    $srow = $squery->row();

                    $this->db->select('staffname');
                    $this->db->from('staff');
                    $this->db->where('staffid',$srow->staffid);
                    $mquery=$this->db->get();
                    $result=$mquery->row();
                    $fname=$result->staffname;

                    $this->db->select('name');
                    $this->db->from('student');
                    $this->db->where('register_no',$srow->register_no);
                    $pquery=$this->db->get();
                    $presult=$pquery->row();
                    $sname=$presult->name;


                    if($srow->status == 1)
                    {
						$data=array('registration_date'=>$cycle,'register_no'=>$srow->register_no);

						$this->db->select('*');
						$this->db->from('course_registration_department');
						$this->db->where($data);
						$this->db->order_by('subject_code');
						$sqlquery=$this->db->get();
						if ($sqlquery->num_rows() > 0) {
							foreach ($sqlquery->result() as $phdrow)
							{
								$this->db->select('staffname');
								$this->db->from('staff');
								$this->db->where('staffid',$phdrow->staffid);
								$mquery=$this->db->get();
								$result=$mquery->row();
								$staffname=$result->staffname;

								$this->db->select('name');
								$this->db->from('student');
								$this->db->where('register_no',$phdrow->register_no);
								$phdquery=$this->db->get();
								$phdresult=$phdquery->row();
								$stname=$phdresult->name;

								$table.='<td  class="text-center">'.$sno++.'</td>';
								$table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid"  value="'.$phdrow->digital_id.'" disabled></td>';
								$table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$phdrow->register_no.'" disabled></td>';
								$table.='<td  class="text-left" disabled>'.$stname.'</td>';
								$table.='<td  class="text-center" disabled>'.$phdrow->subject_code.'</td>';
								$table.='<td  class="text-center" disabled>'.$phdrow->staffid.'</td>';
								$table.='<td  class="text-left" disabled>'.$staffname.'</td>';
								$table.='</tr>';
							}
						}

                    }else{

                        if($staff==''){
                            $staff=$srow->staffid;
                            $staffname=$fname;
                        }
                        else{
                            $this->db->select('staffname');
                            $this->db->from('staff');
                            $this->db->where('staffid',$staff);
                            $mquery=$this->db->get();
                            $result=$mquery->row();
                            $staffname=$result->staffname;
                        }

                        $table.='<tr id="'.$regno.'" name="'.$regno.'" >';
                        $table.='<td  class="text-center">'.$sno++.'</td>';
                        $table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid" name="'.$row->digital_id.'" value="'.$row->digital_id.'" readonly></td>';
                        $table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$regno.'" readonly></td>';
                        $table.='<td  class="text-left">'.$name.'</td>';
                        $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                        $table.='<td> <input type="text" class="text-center courseregister facid" name="facultyid" id="facultyid" value= "'.$staff.'" readonly></td>';
                        $table.='<td> <input type="text" class="text-left courseregister facname" name="facultyname" id="facultyname" value="'.$staffname.'" readonly></td>';
                        $table.='</tr>';
                    }

                    $i++;

                }
                $tdatt='';
                $branchinfo=$this->GMS->get_branch_info($branch);
                $date = date('d-m-Y');

                    $table.=
                    '<tr style="display: none;"></tr>
                    <tr style="display: none;"></tr>
                    <tr style="display: none;">
                            <td colspan="3">Date: '.$date.'</td>
                            <td colspan="3">Done by:'.$stafflogname.'('.$stafflogid.')'.' </td>
                    </tr>
                    <br><br>
                    <tfoot>
                        <tr>
                            <button type="button" class="btn btn-success btn-block"  id="coursesubmit">Submit</button>
                            <button type="button" class="btn btn-success btn-block d-none" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport" name="exportreport">Export To Excel</button>
                            <button type="button" class="btn btn-success btn-block d-none" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="pdfreport" name="pdfreport">PDF Report</button>
                        </tr>
                    </tfoot>';

                    $table.='</table>';
                    return array('result'=>true,'table'=>$table, 'flag'=>$flag);
        }else{
            return array('result'=>false,'table'=>'', 'flag'=>$flag);
        }
    }
     public function save_phd_course_registration($cycle,$regulation,$sem,$subject,$registerno,$digid,$facid)
    {
                $this->db->select('*');
                $this->db->from('student');
                $this->db->where('register_no',$registerno);
                $this->db->where('status <>','discontinued');
                $this->db->order_by('digital_id');
                $query=$this->db->get();

                $row=$query->row();
                $branch=$row->program;
                $batch=$row->year_of_joining;

                if($sem==1)$section=$row->section_I;
                else if($sem==2)$section=$row->section_II;
                $section=$row->section;

                if($section=='')$section='';

                $data=array('registration_date'=>$cycle,'digital_id'=>$digid,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$registerno,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section);

                $this->db->select('*');
                $this->db->where($data);
                $query=$this->db->get('course_registration_department');

                if($query->num_rows()<=0)
                {
                    $data = array_merge($data, ['staffid'=>$facid,'status'=>'1','subtype'=>0,'flag'=>0]);
                    $this->db->insert('course_registration_department', $data);
                }
                else{
                    $data2=array('registration_date'=>$cycle,'digital_id'=>$digid,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$registerno,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section);
                    $udata=array('staffid'=>$facid,'status'=>'1');
                    $this->db->set($udata);
                    $this->db->where($data2);
                    $this->db->update('course_registration_department');
                }
                return array('result' => true);
    }

    public function phdcourseregistration_pdf($cycle,$sem,$subj,$reg,$regulation)
 {
        ob_start();
        ob_flush();
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
        require(APPPATH .'plugins/fpdf_course.php');
        require(APPPATH .'plugins/mc_table.php');
        require(APPPATH .'plugins/rotate.php');
        require(APPPATH .'plugins/code128.php');
        require(APPPATH .'plugins/pdf_no_wm_course.php');

        $staffid=$this->session->userdata('username');
        $cycle=$this->session->userdata('cycle');
        $session = date("M Y", strtotime($cycle));
        $ccode=3122;

        $_SESSION['staffn'] = $this->session->userdata('name');

        $staff = $this->GMS->get_staff_info($staffid);

        $this->db->select('*');
        $this->db->from('student');
        $this->db->where('register_no',$reg);
        $this->db->where('status <>','discontinued');
        $this->db->order_by('register_no');
        $query=$this->db->get();
        $row=$query->row();
        $branch=$row->program;
        $batch=$row->year_of_joining;
        $section=$row->section;

        $pdf = new PDF('P', 'mm', array(210,297));
        $pdf->SetTitle('Course Registration');
        $pdf->AliasNbPages();
        $new_page = TRUE;

        $status='';
        $count=0;

        if($section == 'all' || $section==null || $section==''){
            $data=array('subject_code'=>$subj,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch);
        }else{
            //$data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'section'=>$section);
            $data=array('subject_code'=>$subj,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);
        }
        $this->db->select('*');
        $this->db->from('course_registration_department');
        $this->db->where($data);
        $this->db->order_by('course_registration_department.register_no');
        $query=$this->db->get();

        if ($query->num_rows() > 0)
        {
               $count = $query->num_rows();
               $sno=1;


               $sub = $this->GMS->get_subject_info($subj);
               $branch = $this->GMS->get_branch_info($branch);

               foreach ($query->result() as $row)
               {
                    $register_no = $row->register_no;
                    $digital_id=$row->digital_id;
                    $subcode = $row->subject_code;
                    $sem=$row->semester;
                    $regdate=$row->registration_date;
                    $facid=$row->staffid;

                    $sdata = array('register_no'=>$register_no);
                    $this->db->select('name');
                    $this->db->where($sdata);
                    $squery=$this->db->get('student');
                    $srow = $squery->row();
                    $sname = $srow->name;

                    $fdata = array('staffid'=>$facid);
                    $this->db->select('staffname');
                    $this->db->where($fdata);
                    $fquery=$this->db->get('staff');
                    $frow = $fquery->row();
                    $fname = $frow->staffname;


                    if($new_page)
                    {
                            $new_page = FALSE;
                            $pdf->AddPage();
                            $pdf->Image(base_url().'assets/images/ssn_logo3.png',5,10,20,15);
                            $pdf->SetY(6);
                            $pdf->SetFont('Arial','B',14);
                            $pdf->Cell(0,10,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110',0,0,'R');
                            $pdf->Ln(6);
                            //$pdf->SetX(45);
                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                            $pdf->Ln(6);

                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'Course Registration - '.$session,0,0,'C');
                            $pdf->Cell(0,10,'',0,0,'C');
                            $pdf->Ln(15);

                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,145,15,15));
                            $pdf->SetAligns(array('L','L','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Subject', $subj.' - '.$sub['subname'],'Batch',$batch));


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,75,25,15,20,10,15,15));
                            $pdf->SetAligns(array('L','L','L','C','L','C','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Branch ',$branch['degree'].' '.$branch['programname'],'Regulation',$regulation,'Semester',$sem,'Section',$section));
                            $pdf->Ln(8);


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(12,20,30,55,20,58));
                            $pdf->SetAligns(array('C','C','C','L','C','L'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('S.NO.','Digital_id','Register No.', 'Student Name','Faculty ID','Faculty Name'));
                    }

                    $pdf->SetX(8);
                    $pdf->SetWidths(array(12,20,30,55,20,58));;
                    $pdf->SetAligns(array('C','C','C','L','C','L'));
                    $pdf->SetFont('Arial', '', 10);
                    $pdf->Row(array($sno++,$digital_id, $register_no, $sname,$facid,$fname));
                    if($sno %25==1){
                           $new_page = TRUE;
                    }
               }
        }
   ob_end_clean();
        $pdf->Output('I',$subj.'-'.$sem.'Sem'.$batch.'Batch'.'.pdf');

        ob_end_flush();

 }

	public function get_registration_sem($cycle,$batch)
    {
        $start_cycle=$batch.'-11-01';
        $this->db->select('count(*) as semester');
        $this->db->from('cycle');
        $this->db->where('cycle_date BETWEEN "'. $start_cycle .'" AND "'. $cycle .'"');
        $query = $this->db->get();
        $res = $query->row();
        $sem = $res->semester;
        return $sem;
    }

    public function get_sem_addtnl($regno)
    {
        $this->db->select('joining_semester');
        $this->db->from('student');
        $this->db->where('register_no',$regno);
        $query = $this->db->get();
        $res = $query->row();
        $joinsem = $res->joining_semester;

        $option ='';
        if ($query->num_rows() >0)
        {
            $option = '<option value=""> Choose Semester </option>';
            for($i=1;$i<$joinsem;$i++){
                 $option.= '<option value="'.$i.'">'.$i.'</option>';

            }
        }
        return $option;
    }

    public function get_regl_addtnl($regno)
    {
        $this->db->select('year_of_joining,regulation,joining_semester');
        $this->db->from('student');
        $this->db->where('register_no',$regno);
        $query = $this->db->get();
        $res = $query->row();
        $regulation = $res->regulation;
        $joining_semester = $res->joining_semester;
        $batch = $res->year_of_joining;
        $array =  array('regulation'=>$regulation,'joinsem'=>$joining_semester,'batch'=>$batch);
        return $array;
    }

    public function get_subject_addtnl($regulation,$sem)
    {

       $this->db->select("distinct(subject_code)");
       $this->db->where('regulation',$regulation);
       $this->db->where('sem',$sem);
        $this->db->order_by('subject_code desc');
        $query=$this->db->get('subject_curriculum');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Subject </option>';
            foreach ($query->result() as $row) {

                              $option.= '<option value="'.$row->subject_code.'">'.$row->subject_code.'</option>';

            }
        }
        return $option;
    }

	 public function allreg_course_registration_details($cycle,$branch,$batch,$section,$sem,$regulation,$subArray,$subtype,$subjcount)
    {
         $program=$branch;
        $session = date("F Y", strtotime($cycle));
        $stafflogname = $this->session->userdata('name');
        $stafflogid = $this->session->userdata('username');
        $flag=0;

        $ccode=3122;

        $msg = $subexst = '';
        $result = false;

        if ($batch >=2021) {
              if($sem==1)
              {
				  $branchinfo=$this->GMS->get_branch_info($branch);
                  if($branchinfo['degree']=='B.E.' || $branchinfo['degree']=='B.Tech.'){
				  $ksection='section_I';
				}else{
				   $ksection='section';
				 }
				      if($section == 'all' || $section==null || $section==''){
                        $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                     }else{
                        $data=array('year_of_joining'=>$batch,$ksection=>$section,'program'=>$branch,'regulation'=>$regulation);
                     }

                    $this->db->select('distinct(digital_id),register_no,name');
                    $this->db->from('student');
                    $this->db->where($data);
                    $this->db->where('status <>','discontinued');
                     if(($section == 'all' || $section==null || $section=='') && $ksection=='section'){
						   $this->db->order_by('register_no');
					  }else{
						   $this->db->order_by('digital_id');
					  }
                    $query=$this->db->get();
              }else
              {
                     $regno=$ccode.substr($batch, -2).$branch;
                     if($sem==2){
						  $branchinfo=$this->GMS->get_branch_info($branch);
						  if($branchinfo['degree']=='B.E.' || $branchinfo['degree']=='B.Tech.'){
						  $ksection='section_II';
						}else{
						   $ksection='section';
						 }
						}else{
						  $ksection='section';
						}

                     if($section == 'all' || $section==null || $section==''){
                        $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                     }else{
                        $data=array('year_of_joining'=>$batch,$ksection=>$section,'program'=>$branch,'regulation'=>$regulation);
                     }

                     $this->db->select('distinct(digital_id),register_no,name');
                     $this->db->from('student');
                     $this->db->where($data);
                     $this->db->where("register_no like '%".$regno."%'");
                     $this->db->where('status <>','discontinued');
                     $this->db->order_by('register_no');
                     $query=$this->db->get();
              }
        } else {
                    $regno=substr($batch, -2).$branch;
                    if($section == 'all' || $section==null || $section=='')
                    {
                       $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                    }else
                    {
                       $data=array('year_of_joining'=>$batch,'section'=>$section,'program'=>$branch,'regulation'=>$regulation);
                    }

                    $this->db->select('distinct(digital_id),register_no,name');
                    $this->db->from('student');
                    $this->db->where($data);
                    $this->db->where("register_no like '%".$regno."%'");
                    $this->db->where('status <>','discontinued');
                    $this->db->order_by('register_no');
                    $query=$this->db->get();
        }

        $table='';
        if ($query->num_rows() > 0) {

                $flag = 0;
                $sno=1;
                $td='';
                $exst_subarray = array();

                $table = '<table>
                      <thead class="cthead">
                         <tr>
                             <td  class="cell-29" >S.No</td>
                             <td  class="cell-29" >Digital ID</td>
                             <td  class="cell-29" >Register No</td>
                             <td  class="cell-29" >Student Name</td>
                         </tr>
                      </thead>';
                $table .= '<tbody>';

                $sdata=array('semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);
                foreach($subArray as $subject)
                {
                    if($subject){
                        $this->db->select('*');
                        $this->db->from('course_registration_department');
                        $this->db->where($sdata);
                        $this->db->where('subject_code',$subject);
                        $this->db->order_by('register_no');
                        $squery=$this->db->get();
                       // echo $this->db->last_query();
                        if ($squery->num_rows() > 0) {
                            $flag=1;
                            array_push($exst_subarray,$subject);
                        }
                    }
                }

                if ($flag == 0) {

                        $result = true;

                        foreach ($query->result() as $row)
                        {
                            $this->db->select('*');
                            $this->db->from('student');
                            $this->db->where('old_registerno',$row->register_no);
                            $this->db->order_by('register_no');
                            $queryst=$this->db->get();

                            if ($queryst->num_rows() <= 0)
                            {
                                $this->db->select('*');
                                $this->db->from('lack_of_attendance');
                                $this->db->where('register_no',$row->register_no);
                                $this->db->where('cycle <=',$cycle);
                                $querysl=$this->db->get();
                                if ($querysl->num_rows() <= 0)
                                {
                                    $table.='<td  class="text-center">'.$sno++.'</td>';
                                    $table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid"  value="'.$row->digital_id.'" readonly></td>';
                                    $table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$row->register_no.'" readonly></td>';
                                    $table.='<td  class="text-left" readonly>'.$row->name.'</td>';
                                    $table.='</tr>';
                                }
                            }
                        }
                } else {
                    foreach($exst_subarray as $exstsubject)
                    {
                        $subexst = $subexst.$exstsubject.' , ';
                    }

                    $msg = 'Aleady registered for '.substr($subexst,0,-2);
                }
                $table.='<tr><br><button type="button" class="btn btn-success btn-block"  id="allcoursesubmit">Submit</button></tr>';
                $table.='</table>';
        }
        return array('result'=>$result,'table'=>$table, 'msg'=>$msg);
    }

    public function save_allcourse($cycle,$branch,$batch,$section,$sem,$regulation,$subArray,$staffArray,$subtype,$subjcount)
    {
         $program=$branch;
        $ccode = 3122;
        $result = false;
        if ($batch >=2021) {
              if($sem==1)
              {

                    	 $branchinfo=$this->GMS->get_branch_info($branch);
                  if($branchinfo['degree']=='B.E.' || $branchinfo['degree']=='B.Tech.'){
				  $ksection='section_I';
				}else{
				   $ksection='section';
				 }
				      if($section == 'all' || $section==null || $section==''){
                        $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                     }else{
                        $data=array('year_of_joining'=>$batch,$ksection=>$section,'program'=>$branch,'regulation'=>$regulation);
                     }

                    $this->db->select('distinct(digital_id),register_no,name');
                    $this->db->from('student');
                    $this->db->where($data);
                    $this->db->where('status <>','discontinued');
					 if($branchinfo['degree']=='B.E.' || $branchinfo['degree']=='B.Tech.'){
						   $this->db->order_by('digital_id');
					  }else{
						   $this->db->order_by('register_no');
					  }
                    $query=$this->db->get();
              }else
              {
                     $regno=$ccode.substr($batch, -2).$branch;
					   if($sem==2){
						  $branchinfo=$this->GMS->get_branch_info($branch);
                  if($branchinfo['degree']=='B.E.' || $branchinfo['degree']=='B.Tech.'){
				  $ksection='section_II';
				}else{
				   $ksection='section';
				 }
						}else{
						  $ksection='section';
						}

                     if($section == 'all' || $section==null || $section==''){
                        $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                     }else{
                        $data=array('year_of_joining'=>$batch,$ksection=>$section,'program'=>$branch,'regulation'=>$regulation);
                     }


                     $this->db->select('distinct(digital_id),register_no,name');
                     $this->db->from('student');
                     $this->db->where($data);
                     $this->db->where("register_no like '%".$regno."%'");
                     $this->db->where('status <>','discontinued');
					 $this->db->order_by('register_no');
                     $query=$this->db->get();
              }
        } else {
                    $regno=substr($batch, -2).$branch;
                    if($section == 'all' || $section==null || $section=='')
                    {
                       $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                    }else
                    {
                       $data=array('year_of_joining'=>$batch,'section'=>$section,'program'=>$branch,'regulation'=>$regulation);
                    }

                    $this->db->select('distinct(digital_id),register_no,name');
                    $this->db->from('student');
                    $this->db->where($data);
                    $this->db->where("register_no like '%".$regno."%'");
                    $this->db->where('status <>','discontinued');
                    $this->db->order_by('register_no');
                    $query=$this->db->get();
        }

        if ($query->num_rows() > 0) {

                    foreach ($query->result() as $row)
                    {
                        $registerno=$row->register_no;
                        $digid=$row->digital_id;

                        foreach ($subArray as $subject)
                        {
                            if($subject)
                            {
                                if($section == 'all' || $section==null || $section=='')
                                {
                                    $data=array('registration_date'=>$cycle,'digital_id'=>$digid,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$registerno,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation);
                                }else{
                                    $data=array('registration_date'=>$cycle,'digital_id'=>$digid,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$registerno,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section);
                                }
                                $this->db->select('*');
                                $this->db->where($data);
                                $query=$this->db->get('course_registration_department');

                                if($query->num_rows()<=0)
                                {

                                          $this->db->select('*');
                                           $this->db->where(array('subject_code'=>$subject,'register_no'=>$registerno));
                                           $query2=$this->db->get('course_registration_department');
                                           if($query2->num_rows()  <=0)
                                           {
                                             $data = array_merge($data, ['staffid'=>$staffArray[$subject],'status'=>'1','subtype'=>0,'flag'=>0]);
                                             $this->db->insert('course_registration_department', $data);
                                           }

                                }
                                else{
                                    $data2=array('registration_date'=>$cycle,'digital_id'=>$digid,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$registerno,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section);
                                    $udata=array('staffid'=>$staffArray[$subject],'status'=>'1');
                                    $this->db->set($udata);
                                    $this->db->where($data2);
                                    $this->db->update('course_registration_department');
                                }
                                $result = true;
                            }
                        }
                    }
        }
        return array('result' => $result);
    }


    public function addtnl_course_registration_details($cycle,$sem,$regulation,$subject,$staff,$regno)
    {

        $session = date("F Y", strtotime($cycle));
        $stafflogname = $this->session->userdata('name');
        $stafflogid = $this->session->userdata('username');
        $flag=0;

        $this->db->select('*');
        $this->db->from('student');
        $this->db->where('register_no',$regno);
        $this->db->where('status <>','discontinued');
        $this->db->order_by('digital_id');
        $query=$this->db->get();

        $table='';
        if ($query->num_rows() > 0) {

                $row=$query->row();
                $branch=$row->program;
                $batch=$row->year_of_joining;
                /*if($sem==1) $section=$row->section_I;
                else if($sem==2) $section=$row->section_II;
                else if($sem>=3) $section=$row->section;*/
                $section=$row->section;
                $name=$row->name;

                $this->db->select('program_name');
                $this->db->where('program_id',$branch);
                $pquery=$this->db->get('program');
                $presult=$pquery->row();
                $programname=$presult->program_name;

                $this->db->select('subject_name');
                $this->db->where('subject_code',$subject);
                $bquery=$this->db->get('subject_curriculum');
                $bresult=$bquery->row();
                $subname=$bresult->subject_name;

                $sno=1;
                $td='';

                $table = '<table>
                      <thead class="cthead">
                         <tr><th style="display: none;"  colspan="7"><b> Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110</b> </th></tr>
                         <tr><th style="display: none;" colspan="6"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></th></tr>
                         <tr><th style="display: none;" colspan="6"> <b>Course Registration Report - '.$session.' </b></th></tr>
                         <tr style="display: none;"><th  colspan="6"></th></tr>
                         <tr>
                                <td style="display: none;" colspan="5"><b>Subject Code & Name : '.$subject.' - '.$subname.'</b></td>
                                <td style="display: none;"><b>Branch : ' .$programname.'</b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="2"><b>Batch : '.$batch.'</b></td>
                                <td style="display: none;"><b>Semester :'.$sem.'</b></td>
                                <td style="display: none;" colspan="2"><b>Section : '.$section.'</b></td>
                                <td style="display: none;"><b>Regulation :'.$regulation.'</b></td>
                         </tr>
                         <tr style="display: none;"><th  colspan="6"></th></tr>
                         <tr>
                             <td  class="cell-29" >S.No</td>
                             <td  class="cell-29" >Digital ID</td>
                             <td  class="cell-29" >Register No</td>
                             <td  class="cell-29" >Student Name</td>
                             <td  class="cell-29" >Subject Code</td>
                             <td  class="cell-29" >Faculty ID</td>
                             <td  class="cell-29" >Faculty Name</td>
                         </tr>
                      </thead>';
                $table .= '<tbody>';

                $sdata=array('register_no'=>$regno,'subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);

                $this->db->select('*');
                $this->db->from('course_registration_department');
                $this->db->where($sdata);
                $this->db->order_by('register_no');
                $squery=$this->db->get();


                if ($squery->num_rows() <= 0) {
                        $i=0;
                        $x=0;

                        $this->db->select('*');
                        $this->db->from('student');
                        $this->db->where('old_registerno',$regno);
                        $this->db->order_by('register_no');
                        $queryst=$this->db->get();

                        if ($queryst->num_rows() <= 0)
                        {
                            $this->db->select('*');
                            $this->db->from('lack_of_attendance');
                            $this->db->where('register_no',$regno);
                            $this->db->where('cycle <=',$cycle);
                            $querysl=$this->db->get();
                            if ($querysl->num_rows() <= 0)
                            {
                                if($staff)
                                {
                                    $this->db->select('staffname');
                                    $this->db->from('staff');
                                    $this->db->where('staffid',$staff);
                                    $mquery=$this->db->get();
                                    $result=$mquery->row();
                                    $staffname=$result->staffname;
                                }else{
                                    $staff = $staffname = '';
                                }

                                $table.='<tr id="'.$regno.'" name="'.$regno.'" class="noExl">';
                                $table.='<td  class="text-center">'.$sno++.'</td>';
                                $table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid"  value="'.$row->digital_id.'" readonly></td>';
                                $table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$regno.'" readonly></td>';
                                $table.='<td  class="text-left" readonly>'.$row->name.'</td>';
                                $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                $table.='<td> <input type="text" class="text-center courseregister facid"  name="facultyid" id="facultyid"  value= "'.$staff.'" readonly></td>';
                                $table.='<td> <input type="text" class="text-center courseregister facname" name="facultyname" id="facultyname" value="'.$staffname.'" readonly></td>';
                                $table.='</tr>';
                                $i++;
                            }
                        }

                } else {
                    $i=0;
                    $flag = 1;
                    $srow = $squery->row();

                    $this->db->select('*');
                    $this->db->from('student');
                    $this->db->where('old_registerno',$srow->register_no);
                    $this->db->order_by('register_no');
                    $queryst=$this->db->get();
                    if ($queryst->num_rows() <= 0)
                    {
                        $this->db->select('*');
                        $this->db->from('lack_of_attendance');
                        $this->db->where('register_no',$srow->register_no);
                        $this->db->where('cycle <=',$cycle);
                        $querysl=$this->db->get();
                        if ($querysl->num_rows() <= 0)
                        {
                                    $this->db->select('staffname');
                                    $this->db->from('staff');
                                    $this->db->where('staffid',$srow->staffid);
                                    $mquery=$this->db->get();
                                    $result=$mquery->row();
                                    $fname=$result->staffname;

                                    $this->db->select('name');
                                    $this->db->from('student');
                                    $this->db->where('register_no',$srow->register_no);
                                    $pquery=$this->db->get();
                                    $presult=$pquery->row();
                                    $sname=$presult->name;


                                                if($srow->status == 1)
                                                {
                                                    $table.='<tr id="'.$srow->register_no.'" name="'.$srow->register_no.'" >';
                                                    $table.='<td  class="text-center">'.$sno++.'</td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid" value="'.$srow->digital_id.'" readonly></td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$srow->register_no.'" readonly></td>';
                                                    $table.='<td  class="text-left">'.$sname.'</td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$srow->subject_code.'" readonly></td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister facid" name="facultyid" id="facultyid" value= "'.$srow->staffid.'" readonly></td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister facname" name="facultyname" id="facultyname" value="'.$fname.'" readonly></td>';
                                                    $table.='</tr>';
                                                }else{

                                                    if($staff==''){
                                                        $staff=$srow->staffid;
                                                        $staffname=$fname;
                                                    }
                                                    else{
                                                        $this->db->select('staffname');
                                                        $this->db->from('staff');
                                                        $this->db->where('staffid',$staff);
                                                        $mquery=$this->db->get();
                                                        $result=$mquery->row();
                                                        $staffname=$result->staffname;
                                                    }

                                                    $table.='<tr id="'.$regno.'" name="'.$regno.'" >';
                                                    $table.='<td  class="text-center">'.$sno++.'</td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid" name="'.$row->digital_id.'" value="'.$row->digital_id.'" readonly></td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$regno.'" readonly></td>';
                                                    $table.='<td  class="text-left">'.$name.'</td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister facid" name="facultyid" id="facultyid" value= "'.$staff.'" readonly></td>';
                                                    $table.='<td> <input type="text" class="text-center courseregister facname" name="facultyname" id="facultyname" value="'.$staffname.'" readonly></td>';
                                                    $table.='</tr>';
                                                }

                                                $i++;



                            }
                        }
                }
                $tdatt='';
                $branchinfo=$this->GMS->get_branch_info($branch);
                $date = date('d-m-Y');

                    $table.=
                    '<tr style="display: none;"></tr>
                    <tr style="display: none;"></tr>
                    <tr style="display: none;">
                            <td colspan="3">Date: '.$date.'</td>
                            <td colspan="3">Done by:'.$stafflogname.'('.$stafflogid.')'.' </td>
                    </tr>
                    <br><br>
                    <tfoot>
                        <tr>
                            <button type="button" class="btn btn-success btn-block"  id="coursesubmit">Submit</button>
                            <button type="button" class="btn btn-success btn-block d-none" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport" name="exportreport">Export To Excel</button>
                            <button type="button" class="btn btn-success btn-block d-none" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="pdfreport" name="pdfreport">PDF Report</button>
                        </tr>
                    </tfoot>';

                    $table.='</table>';
                    return array('result'=>true,'table'=>$table, 'flag'=>$flag);
        }else{
            return array('result'=>false,'table'=>'', 'flag'=>$flag);
        }
    }
     public function save_addtnl_course_registration($cycle,$regulation,$sem,$subject,$registerno,$digid,$facid)
    {
                $this->db->select('*');
                $this->db->from('student');
                $this->db->where('register_no',$registerno);
                $this->db->where('status <>','discontinued');
                $this->db->order_by('digital_id');
                $query=$this->db->get();

                $row=$query->row();
                $branch=$row->program;
                $batch=$row->year_of_joining;

				if($sem==1)$section=$row->section_I;
                else if($sem==2)$section=$row->section_II;
                $section=$row->section;

                if($section=='')$section='';

                $data=array('registration_date'=>$cycle,'digital_id'=>$digid,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$registerno,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section);

                $this->db->select('*');
                $this->db->where($data);
                $query=$this->db->get('course_registration_department');

                if($query->num_rows()<=0)
                {
                    $data = array_merge($data, ['staffid'=>$facid,'status'=>'1','subtype'=>0,'flag'=>0]);
                    $this->db->insert('course_registration_department', $data);
                }
                else{
                    $data2=array('registration_date'=>$cycle,'digital_id'=>$digid,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$registerno,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section);
                    $udata=array('staffid'=>$facid,'status'=>'1');
                    $this->db->set($udata);
                    $this->db->where($data2);
                    $this->db->update('course_registration_department');
                }
                return array('result' => true);
    }

    public function addtnlcourseregistration_pdf($cycle,$sem,$subj,$reg,$regulation)
 {
        ob_start();
        ob_flush();
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
        require(APPPATH .'plugins/fpdf_course.php');
        require(APPPATH .'plugins/mc_table.php');
        require(APPPATH .'plugins/rotate.php');
        require(APPPATH .'plugins/code128.php');
        require(APPPATH .'plugins/pdf_no_wm_course.php');

        $staffid=$this->session->userdata('username');
        $cycle=$this->session->userdata('cycle');
        $session = date("M Y", strtotime($cycle));
        $ccode=3122;

        $_SESSION['staffn'] = $this->session->userdata('name');

        $staff = $this->GMS->get_staff_info($staffid);

        $this->db->select('*');
        $this->db->from('student');
        $this->db->where('register_no',$reg);
        $this->db->where('status <>','discontinued');
        $this->db->order_by('register_no');
        $query=$this->db->get();
        $row=$query->row();
        $branch=$row->program;
        $batch=$row->year_of_joining;
        $section=$row->section;

        $pdf = new PDF('P', 'mm', array(210,297));
        $pdf->SetTitle('Course Registration');
        $pdf->AliasNbPages();
        $new_page = TRUE;

        $status='';
        $count=0;

        if($section == 'all' || $section==null || $section==''){
            $data=array('subject_code'=>$subj,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch);
        }else{
            //$data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'section'=>$section);
            $data=array('subject_code'=>$subj,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);
        }
        $this->db->select('*');
        $this->db->from('course_registration_department');
        $this->db->where($data);
        $this->db->order_by('course_registration_department.register_no');
        $query=$this->db->get();

        if ($query->num_rows() > 0)
        {
               $count = $query->num_rows();
               $sno=1;


               $sub = $this->GMS->get_subject_info($subj);
               $branch = $this->GMS->get_branch_info($branch);

               foreach ($query->result() as $row)
               {
                    $register_no = $row->register_no;
                    $digital_id=$row->digital_id;
                    $subcode = $row->subject_code;
                    $sem=$row->semester;
                    $regdate=$row->registration_date;
                    $facid=$row->staffid;

                    $sdata = array('register_no'=>$register_no);
                    $this->db->select('name');
                    $this->db->where($sdata);
                    $squery=$this->db->get('student');
                    $srow = $squery->row();
                    $sname = $srow->name;

                    $fdata = array('staffid'=>$facid);
                    $this->db->select('staffname');
                    $this->db->where($fdata);
                    $fquery=$this->db->get('staff');
                    $frow = $fquery->row();
                    $fname = $frow->staffname;


                    if($new_page)
                    {
                            $new_page = FALSE;
                            $pdf->AddPage();
                            $pdf->Image(base_url().'assets/images/ssn_logo3.png',5,10,20,15);
                            $pdf->SetY(6);
                            $pdf->SetFont('Arial','B',14);
                            $pdf->Cell(0,10,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110',0,0,'R');
                            $pdf->Ln(6);
                            //$pdf->SetX(45);
                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                            $pdf->Ln(6);

                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'Course Registration - '.$session,0,0,'C');
                            $pdf->Cell(0,10,'',0,0,'C');
                            $pdf->Ln(15);

                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,145,15,15));
                            $pdf->SetAligns(array('L','L','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Subject', $subj.' - '.$sub['subname'],'Batch',$batch));


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,75,25,15,20,10,15,15));
                            $pdf->SetAligns(array('L','L','L','C','L','C','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Branch ',$branch['degree'].' '.$branch['programname'],'Regulation',$regulation,'Semester',$sem,'Section',$section));
                            $pdf->Ln(8);


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(12,20,30,55,20,58));
                            $pdf->SetAligns(array('C','C','C','L','C','L'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('S.NO.','Digital_id','Register No.', 'Student Name','Faculty ID','Faculty Name'));
                    }

                    $pdf->SetX(8);
                    $pdf->SetWidths(array(12,20,30,55,20,58));;
                    $pdf->SetAligns(array('C','C','C','L','C','L'));
                    $pdf->SetFont('Arial', '', 10);
                    $pdf->Row(array($sno++,$digital_id, $register_no, $sname,$facid,$fname));
                    if($sno %25==1){
                           $new_page = TRUE;
                    }
               }
        }
   ob_end_clean();
        $pdf->Output('I',$subj.'-'.$sem.'Sem'.$batch.'Batch'.'.pdf');

        ob_end_flush();

 }


 public function dep_course_registration_details($cycle,$branch,$batch,$section,$sem)
    {

                $session = date("F Y", strtotime($cycle));

                $table='';
                $sno=1;
                $td='';

                $table = '<table>
                      <thead class="cthead">
                         <tr>
                             <td  class="cell-29" style="width:5px;">S.No</td>
                             <td  class="cell-29" style="width:100px;">Digital ID</td>
                             <td  class="cell-29" style="width:150px;">Register No</td>
                             <td  class="cell-29" style="width:200px;">Student Name</td>
                             <td  class="cell-29" style="width:500px;">Subject</td>
                             <td  class="cell-29" style="width:120px;">Subject Type</td>
                             <td  class="cell-29" style="width:100px;">Faculty ID</td>
                             <td  class="cell-29" style="width:200px;">Faculty Name</td>
                         </tr>
                      </thead>';
                $table .= '<tbody>';

				if($section==null || $section=='' || $section=='all'){
                    $sdata=array('semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch);
                }else{
                    $sdata=array('semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);
                }
               // $sdata=array('semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);

                $this->db->select('*');
                $this->db->from('course_registration_department');
                $this->db->where($sdata);
                $this->db->order_by('subject_code');
                $this->db->order_by('register_no');
                $squery=$this->db->get();
                //print_r($this->db->last_query());
                if ($squery->num_rows() > 0)
                {

                        foreach ($squery->result() as $srow)
                        {

                            $this->db->select('staffname');
                            $this->db->from('staff');
                            $this->db->where('staffid',$srow->staffid);
                            $mquery=$this->db->get();
                            $result=$mquery->row();
                            $fname=$result->staffname;

                            $this->db->select('name');
                            $this->db->from('student');
                            $this->db->where('register_no',$srow->register_no);
                            $pquery=$this->db->get();
                            $presult=$pquery->row();
                            $sname=$presult->name;

							if($srow->flag == 2) $stype = 'Minor';
                            else if($srow->flag == 1) $stype = 'Honours';
                            else $stype = 'Regular';

                            $sub = $this->GMS->get_subject_info($srow->subject_code);

                            $table.='<tr id="'.$srow->register_no.'" name="'.$srow->register_no.'" >';
                            $table.='<td  class="text-center">'.$sno++.'</td>';
                            $table.='<td> <input type="text" class="text-center courseregister" id="digid" name="digid" value="'.$srow->digital_id.'" readonly></td>';
                            $table.='<td> <input type="text" class="text-center courseregister" id="registerno" name="registerno" value="'.$srow->register_no.'" readonly></td>';
                            $table.='<td  class="text-left">'.$sname.'</td>';
                            $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$srow->subject_code.' - '.$sub['subname'].'" readonly></td>';
                            $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$stype.'" readonly></td>';
                            $table.='<td> <input type="text" class="text-center courseregister facid" name="facultyid" id="facultyid" value= "'.$srow->staffid.'" readonly></td>';
                            $table.='<td> <input type="text" class="text-center courseregister facname" name="facultyname" id="facultyname" value="'.$fname.'" readonly></td>';
                            $table.='</tr>';
                        }
                        $table.= '<tr><button type="button" class="btn btn-success btn-block" id="exportreport" name="exportreport">Export To Excel</button></tr>';

                        $date = date('d-m-Y');

                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
                }else{
                    return array('result'=>false,'table'=>'');
                }
    }

   public function course_registration_details($cycle, $branch, $batch, $section, $sem, $regulation, $subject, $staff,$subtype)
    {
          $program=$branch;
        $ccode=3122;
        $session = date("F Y", strtotime($cycle));
        $stafflogname = $this->session->userdata('name');
        $stafflogid = $this->session->userdata('username');
        $flag=0;
        $msg = '';

        if ($batch >=2021) {
              if($sem==1)
              {

				  $branchinfo=$this->GMS->get_branch_info($branch);
                    if($branchinfo['degree']== 'B.E. / B.Tech.')
                  {
				  $ksection='section_I';
				  }else{
				   $ksection='section';
				 }
				      if($section == 'all' || $section==null || $section==''){
                        $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                     }else{
                         if($branchinfo['degree']== 'B.E. / B.Tech.'){
                             $data=array('year_of_joining'=>$batch,$ksection=>$section,'regulation'=>$regulation);
                         }else{
                            $data=array('year_of_joining'=>$batch,$ksection=>$section,'program'=>$branch,'regulation'=>$regulation);
                         }

                     }
                    $this->db->select('distinct(digital_id),register_no,name');
                    $this->db->from('student');
                    $this->db->where($data);
                    $this->db->where('status <>','discontinued');
                    $this->db->order_by('register_no');
                    $query=$this->db->get();
					//print_r($this->db->last_query());
              }else
              {
                     $regno=$ccode.substr($batch, -2).$branch;

					 if($sem==2){
						   $branchinfo=$this->GMS->get_branch_info($branch);
                  if($branchinfo['degree']=='B.E.' || $branchinfo['degree']=='B.Tech.'){
				  $ksection='section_II';
				}else{
				   $ksection='section';
				 }
						}else{
						  $ksection='section';
						}

                     if($section == 'all' || $section==null || $section==''){
                        $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                     }else{
                        $data=array('year_of_joining'=>$batch,$ksection=>$section,'program'=>$branch,'regulation'=>$regulation);
                     }

                     $this->db->select('distinct(digital_id),register_no,name');
                     $this->db->from('student');
                     $this->db->where($data);
                     $this->db->where("register_no like '%".$regno."%'");
                     $this->db->where('status <>','discontinued');
                     $this->db->order_by('register_no');
                     $query=$this->db->get();
              }
        } else {
                    $regno=substr($batch, -2).$branch;
                    if($section == 'all' || $section==null || $section=='')
                    {
                       $data=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation);
                    }else
                    {
                       $data=array('year_of_joining'=>$batch,'section'=>$section,'program'=>$branch,'regulation'=>$regulation);
                    }

                    $this->db->select('distinct(digital_id),register_no,name');
                    $this->db->from('student');
                    $this->db->where($data);
                    $this->db->where("register_no like '%".$regno."%'");
                    $this->db->where('status <>','discontinued');
                    $this->db->order_by('register_no');
                    $query=$this->db->get();
        }

//echo $this->db->last_query();
        $table='';
        if ($query->num_rows() > 0) {

                $aresult=$query->row();
                $name=$aresult->name;
                $regno=$aresult->register_no;

                $this->db->select('subject_name,subgroup,honours');
                $this->db->where('subject_code',$subject);
                //$this->db->where('program',$branch);
                $this->db->where('regulation',$regulation);
                $bquery=$this->db->get('subject_curriculum');
                $bresult=$bquery->row();
                $subname=$bresult->subject_name;
                $subgroup=$bresult->subgroup;
                //echo $this->db->last_query();

                $this->db->select('program_name');
                $this->db->where('program_id',$branch);
                $pquery=$this->db->get('program');
                $presult=$pquery->row();
                $programname=$presult->program_name;
                 // echo $this->db->last_query();
                $sno=1;
                $td='';

                $table = '<table>
                      <thead class="cthead">
                         <tr><th style="display: none;"  colspan="7"><b> Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110</b> </th></tr>
                         <tr><th style="display: none;" colspan="6"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></th></tr>
                         <tr><th style="display: none;" colspan="6"> <b>Course Registration Report - '.$session.' </b></th></tr>
                         <tr style="display: none;"><th  colspan="6"></th></tr>
                         <tr>
                                <td style="display: none;" colspan="5"><b>Subject Code & Name : '.$subject.' - '.$subname.'</b></td>
                                <td style="display: none;"><b>Branch : ' .$programname.'</b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="2"><b>Batch : '.$batch.'</b></td>
                                <td style="display: none;"><b>Semester :'.$sem.'</b></td>
                                <td style="display: none;" colspan="2"><b>Section : '.$section.'</b></td>
                                <td style="display: none;"><b>Regulation :'.$regulation.'</b></td>
                         </tr>
                         <tr style="display: none;"><th  colspan="6"></th></tr>';

                $table .= '<tr>
                             <td  class="cell-29">S.No</td>
                             <td  class="cell-29">Digital ID</td>
                             <td  class="cell-29">Register No</td>
                             <td  class="cell-29">Student Name</td>
                             <td  class="cell-29">Subject Code</td>
                             <td  class="cell-29 noExl" >Select All :<input type="checkbox" name="checkall" id="checkall" class="checkmark"></td>
                             <td  class="cell-29">Faculty ID</td>
                             <td  class="cell-29">Faculty Name</td>
                         </tr>
                      </thead>';

                $table .= '<tbody>';

                if($section == 'all' || $section==null || $section==''){
                    $sdata=array('b.subject_code'=>$subject,'b.semester'=>$sem,'b.registration_date'=>$cycle,'b.program'=>$branch,'b.batch'=>$batch);
                }else{
                    //$sdata=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'section'=>$section);
                    $sdata=array('b.subject_code'=>$subject,'b.semester'=>$sem,'b.registration_date'=>$cycle,'b.program'=>$branch,'b.batch'=>$batch,'b.section'=>$section);
                }
                $this->db->select('distinct(b.register_no),c.digital_id,b.staffid,b.status,b.subject_code');
                $this->db->from('course_registration_department b');
                $this->db->join('student c', 'c.register_no=b.register_no');
                $this->db->where('c.status <>','discontinued');
                $this->db->where($sdata);
			    $this->db->group_by('b.register_no');
                $this->db->order_by('b.register_no');
                $squery=$this->db->get();
              // echo $this->db->last_query();

                // if($subgroup != 'REG')
                // {
                //     if($branch==8001){

                //              $squery2=0;
                //     }
                //     else
                //     {
                //         if($subtype == 'H')
                //         {
                //             if($section == 'all' || $section==null || $section==''){
                //                     //$sdata2=array('semester'=>$sem,'registration_date'=>$cycle,'a.regulation'=>$regulation,'honours'=>'1','b.program'=>$branch,'batch'=>$batch);
                //                     $sdata2=array('a.regulation'=>$regulation,'a.honours'=>'1','b.flag'=>'1','b.program'=>$branch,'b.batch'=>$batch);
                //             }else{
                //                     $sdata2=array('a.regulation'=>$regulation,'a.honours'=>'1','b.flag'=>'1','b.program'=>$branch,'b.batch'=>$batch,'b.section'=>$section);
                //             }
                //             $this->db->select('distinct(b.register_no),a.subject_code,c.digital_id,b.staffid,b.status');
                //             $this->db->from('subject_curriculum a');
                //             $this->db->join('course_registration_department b', 'a.subject_code=b.subject_code');
                //             $this->db->join('student c', 'c.register_no=b.register_no');
                //             $this->db->where('c.status <>','discontinued');
                //             $this->db->where($sdata2);
                //            $this->db->group_by('b.register_no');
                //             $this->db->order_by('b.register_no');
                //             $squery2=$this->db->get();

                //         }
                //         /* else if($subtype =='M')
                //         {
                //             $squery2=0;
                //             $data=array('a.regulation'=>$regulation,'b.program'=>$branch,'batch'=>$batch,'flag'=>'2');
                //             $this->db->select('distinct(a.subject_code)');
                //             $this->db->from('subject_curriculum a');
                //             $this->db->join('course_registration_department b', 'a.subject_code=b.subject_code');
                //             $this->db->where($data);
                //             $squeryn=$this->db->get();
                //             foreach ($squeryn->result() as $srown) {
                //                     $this->db->select('program');
                //                     $this->db->from('subject_curriculum');
                //                     $this->db->where('subject_code',$srown->subject_code);
                //                     $pquery=$this->db->get();
                //                     $prow=$pquery->row();
                //                     array_push($program_list,$prow->program);
                //             }
                //         }   */
                //         else{
                //             if($section == 'all' || $section==null || $section==''){
                //                 $sdata2=array('b.semester'=>$sem,'b.registration_date'=>$cycle,'a.regulation'=>$regulation,'a.subgroup'=>$subgroup,'b.program'=>$branch,'a.program'=>$branch,'b.batch'=>$batch);
                //             }else{
                //                     //$sdata2=array('semester'=>$sem,'registration_date'=>$cycle,'a.regulation'=>$regulation,'subgroup'=>$subgroup,'section'=>$section);
                //                     $sdata2=array('b.semester'=>$sem,'b.registration_date'=>$cycle,'a.regulation'=>$regulation,'a.subgroup'=>$subgroup,'b.program'=>$branch,'a.program'=>$branch,'b.batch'=>$batch,'b.section'=>$section);
                //             }
                //             $this->db->select('distinct(b.register_no),a.subject_code,c.digital_id,b.staffid,b.status');
                //             $this->db->from('subject_curriculum a');
                //             $this->db->join('course_registration_department b', 'a.subject_code=b.subject_code');
                //              $this->db->join('student c', 'c.register_no=b.register_no');
                //             $this->db->where('c.status <>','discontinued');
                //             $this->db->where($sdata2);
                //             $this->db->where_not_in('flag', 1);
                //             $this->db->order_by('b.register_no');
                //             $squery2=$this->db->get();
				// 			              //print_r($this->db->last_query()) ;
                //         }
                //     }
                // }else{
                //     $squery2=0;
                // }


                if ($squery->num_rows() <= 0) {
                      // echo $this->db->last_query();
                        $i=0;
                        $x=0;
                        // if($squery2)
                        // {
                        //     foreach ($squery2->result() as $srow2) {
                        //         $regno2[] = $srow2->register_no;
                        //         $dig2[] = $srow2->digital_id;
                        //         $status2[] = $srow2->status;
                        //         $sub2[] = $srow2->subject_code;
                        //     }
                        // }

                        foreach ($query->result() as $row)
                        {
                             $program_list = array();
                             $this->db->select('*');
                             $this->db->from('student');
                             $this->db->where('old_registerno',$row->register_no);
                             $queryst=$this->db->get();

                              $this->db->select('*');
                             $this->db->from('attendance_lack');
                             $this->db->where(array('register_no'=>$row->register_no,'cycle'=>$cycle));
                             $att_lack=$this->db->get();

                             if ($queryst->num_rows() == 0  &&  $att_lack->num_rows() ==0)
                             {
                                 $this->db->select('*');
                                 $this->db->from('lack_of_attendance');
                                 $this->db->where('register_no',$row->register_no);
                                 $this->db->where('cycle <=',$cycle);
                                 $querysl=$this->db->get();

								 //echo $this->db->last_query();
                                 if ($querysl->num_rows() <= 0)
                                 {
                                        //  if( $subtype =='M')
                                        //  {
                                        //     $data=array('a.regulation'=>$regulation,'b.program'=>$branch,'batch'=>$batch,'flag'=>'2');
                                        //     $this->db->select('distinct(a.subject_code)');
                                        //     $this->db->from('subject_curriculum a');
                                        //     $this->db->join('course_registration_department b', 'a.subject_code=b.subject_code');
                                        //     $this->db->join('student c', 'c.register_no=b.register_no');
                                        //     $this->db->where('c.status <>','discontinued');
                                        //     $this->db->where($data);
                                        //     $squeryn=$this->db->get();

                                        //     foreach ($squeryn->result() as $srown) {
                                        //             $this->db->select('program');
                                        //             $this->db->from('subject_curriculum');
                                        //             $this->db->where('subject_code',$srown->subject_code);
                                        //             $pquery=$this->db->get();
                                        //             $prow=$pquery->row();
                                        //             array_push($program_list,$prow->program);
                                        //     }

                                        //     $this->db->select('program');
                                        //     $this->db->from('subject_curriculum');
                                        //     $this->db->where('subject_code',$subject);
                                        //     $pquery2=$this->db->get();
                                        //     $prow2=$pquery2->row();
                                        //     $program2=$prow2->program;

                                        //     if(in_array($program2, $program_list))
                                        //     {
                                        //             if($section == 'all' || $section==null || $section==''){
                                        //                     $sdata2=array('a.regulation'=>$regulation,'a.honours'=>'1','b.flag'=>'2','a.program'=>$program2,'b.batch'=>$batch);
                                        //             }else{
                                        //                     $sdata2=array('a.regulation'=>$regulation,'a.honours'=>'1','b.flag'=>'2','a.program'=>$program2,'b.batch'=>$batch,'b.section'=>$section);
                                        //             }
                                        //             $this->db->select('distinct(b.register_no),a.subject_code,c.digital_id,b.staffid,b.status');
                                        //             $this->db->from('subject_curriculum a');
                                        //             $this->db->join('course_registration_department b', 'a.subject_code=b.subject_code');
                                        //              $this->db->join('student c', 'c.register_no=b.register_no');
                                        //              $this->db->where('c.status <>','discontinued');
                                        //             $this->db->where($sdata2);
                                        //             $this->db->group_by('b.register_no');
                                        //             $this->db->order_by('b.register_no');
                                        //             $squery2=$this->db->get();
                                        //             foreach ($squery2->result() as $srow2)
                                        //             {
                                        //                 if( $row->register_no == $srow2->register_no )
                                        //                 {
                                        //                     $table.='<tr id="'.$srow2->register_no.'" name="'.$srow2->register_no.'" class="noExl">';
                                        //                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$srow2->register_no.']" name="dig['.$srow2->register_no.']" value="'.$srow2->digital_id.'" readonly></td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$srow2->register_no.']" name="reg['.$srow2->register_no.']" value="'.$srow2->register_no.'" readonly></td>';
                                        //                     $table.='<td  class="text-left">'.$row->name.'</td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                        //                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$srow2->register_no.']" id="check['.$srow2->register_no.']" class="checkmark stdcheck"></td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$srow2->register_no.']" id="facid['.$srow2->register_no.']" readonly></td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$srow2->register_no.']" id="facname['.$srow2->register_no.']" readonly></td>';
                                        //                     $table.='</tr>';
                                        //                 }
                                        //             }
                                        //     }else{
                                        //         $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                        //         $table.='<td  class="text-center">'.$sno++.'</td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                        //         $table.='<td  class="text-left">'.$row->name.'</td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                        //         $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                        //         $table.='</tr>';
                                        //     }


                                        //     /* $this->db->select('program');
                                        //     $this->db->from('subject_curriculum');
                                        //     $this->db->where('subject_code',$subject);
                                        //     $pquery2=$this->db->get();
                                        //     $prow2=$pquery2->row();
                                        //     $program2=$prow2->program;

                                        //     foreach ($program_list as $program)
                                        //     {
                                        //         if($program == $program2)
                                        //         {
                                        //             if($section == 'all' || $section==null || $section==''){
                                        //                     $sdata2=array('a.regulation'=>$regulation,'honours'=>'1','flag'=>'2','a.program'=>$program2,'batch'=>$batch);
                                        //             }else{
                                        //                     $sdata2=array('a.regulation'=>$regulation,'honours'=>'1','flag'=>'2','a.program'=>$program2,'batch'=>$batch,'section'=>$section);
                                        //             }
                                        //             $this->db->select('distinct(b.register_no),a.subject_code,digital_id,staffid,status');
                                        //             $this->db->from('subject_curriculum a');
                                        //             $this->db->join('course_registration_department b', 'a.subject_code=b.subject_code');
                                        //             $this->db->where($sdata2);
                                        //             $this->db->group_by('b.register_no');
                                        //             $this->db->order_by('register_no');
                                        //             $squery2=$this->db->get();
                                        //             foreach ($squery2->result() as $srow2)
                                        //             {
                                        //                 if( $row->register_no == $srow2->register_no )
                                        //                 {    // echo $row->register_no.'-'.$program.'-'.$program2.'<br>';
                                        //                     $table.='<tr id="'.$srow2->register_no.'" name="'.$srow2->register_no.'" class="noExl">';
                                        //                     $table.='<td  class="text-center">aa'.$sno++.'</td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$srow2->register_no.']" name="dig['.$srow2->register_no.']" value="'.$srow2->digital_id.'" readonly></td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$srow2->register_no.']" name="reg['.$srow2->register_no.']" value="'.$srow2->register_no.'" readonly></td>';
                                        //                     $table.='<td  class="text-left">'.$row->name.'</td>';
                                        //                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$srow2->register_no.']" id="check['.$srow2->register_no.']" class="checkmark stdcheck"></td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$srow2->register_no.']" id="facid['.$srow2->register_no.']" readonly></td>';
                                        //                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$srow2->register_no.']" id="facname['.$srow2->register_no.']" readonly></td>';
                                        //                     $table.='</tr>';
                                        //                 }
                                        //             }
                                        //         }else
                                        //         {   //echo $row->register_no.'-'.$program.'-'.$program2.'----------<br>';
                                        //             $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                        //             $table.='<td  class="text-center">bb'.$sno++.'</td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                        //             $table.='<td  class="text-left">'.$row->name.'</td>';
                                        //             $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                        //             $table.='</tr>';
                                        //         }
                                        //     } */
                                        //  }else if($subtype == 'H')
                                        //  {
                                        //     if ($squery2->num_rows() <= 0) {
                                        //         $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                        //         $table.='<td  class="text-center">'.$sno++.'</td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                        //         $table.='<td  class="text-left">'.$row->name.'</td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                        //         $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                        //         $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                        //         $table.='</tr>';
                                        //         $i++;
                                        //     }else{
                                        //         if(isset($regno2[$i]))
                                        //         {
                                        //             $this->db->select('name');
                                        //             $this->db->from('student');
                                        //             $this->db->where('register_no',$regno2[$i]);
                                        //             $pquery=$this->db->get();
                                        //             $presult=$pquery->row();
                                        //             $sname2=$presult->name;

                                        //             $table.='<tr id="'.$regno2[$i].'" name="'.$regno2[$i].'" >';
                                        //             $table.='<td  class="text-center">'.$sno++.'</td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$regno2[$i].']" name="dig['.$regno2[$i].']" value="'.$dig2[$i].'" readonly></td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$regno2[$i].']" name="reg['.$regno2[$i].']" value="'.$regno2[$i].'" readonly></td>';
                                        //             $table.='<td  class="text-left">'.$sname2.'</td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                        //             $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$regno2[$i].']" id="check['.$regno2[$i].']" class="checkmark stdcheck"></td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$regno2[$i].']" id="facid['.$regno2[$i].']" readonly></td>';
                                        //             $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$regno2[$i].']" id="facname['.$regno2[$i].']" readonly></td>';
                                        //             $table.='</tr>';
                                        //             $i++;
                                        //         }
                                        //     }
                                        //  }else
                                         //{

                                             //if(isset($regno2[$i])) {


                                                       // if( $row->register_no == $regno2[$i] ) { $i++;
														   // echo  'r1-'.$row->register_no .' r2-'. $regno2[$i].' '.$status2[$i].'</br>';
														   //echo $this->db->last_query();
														//}
                                                       // else {

                                                           // if($status2[$i] == 1)
                                                           // {
                                                                // $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                                                // $table.='<td  class="text-center">'.$sno++.'</td>';
                                                                // $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                                                // $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                                                // $table.='<td  class="text-left">'.$row->name.'</td>';
                                                                // $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                                                // $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                                                // $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                                                // $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                                                // $table.='</tr>';

                                                          //  }else{
                                                                $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                                                $table.='<td  class="text-center">'.$sno++.'</td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                                                $table.='<td  class="text-left">'.$row->name.'</td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                                                $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                                                $table.='</tr>';

                                                            //}
                                                        //}
                                            //  }else{
                                            //      if($branch == 8001)
                                            //      {
                                            //             //$flag_mba_pe=$flag_mba_pe_sub = 0;

                                            //             $this->db->select('subgroup');
                                            //             $this->db->from('subject_curriculum');
                                            //             $this->db->where('subject_code', $subject);
                                            //             $query1 = $this->db->get();
                                            //             $row1=$query1->row();
                                            //             $current_group = $row1->subgroup;

                                            //             $this->db->select('sc.subgroup');
                                            //             $this->db->from('course_registration_department crd');
                                            //             $this->db->join('subject_curriculum sc', 'crd.subject_code = sc.subject_code');
                                            //              $this->db->join('student c', 'c.register_no=crd.register_no');
                                            //              $this->db->where('c.status <>','discontinued');
                                            //             $this->db->where('crd.register_no', $row->register_no);
                                            //             $this->db->where('crd.registration_date', $cycle);
                                            //             $this->db->where("sc.subgroup like 'P%'");
                                            //             $query = $this->db->get();
                                            //             $registered_groups = $query->result_array();

                                            //             $groupCounts = array_count_values(array_column($registered_groups, 'subgroup'));

                                            //             if (array_key_exists($current_group, $groupCounts))
                                            //             {
                                            //                 if ($groupCounts[$current_group] >= 3) {
                                            //                     //return "You cannot register for more than 3 subjects in the same group.";
                                            //                 }else{
                                            //                     $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                            //                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                            //                     $table.='<td  class="text-left">'.$row->name.'</td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                            //                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                            //                     $table.='</tr>';
                                            //                     $i++;
                                            //                 }
                                            //             } else {
                                            //                 if (count($groupCounts) >= 2) {
                                            //                     //return "You cannot register for subjects from more than 2 different groups.";
                                            //                 }else{
                                            //                     $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                            //                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                            //                     $table.='<td  class="text-left">'.$row->name.'</td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                            //                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                            //                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                            //                     $table.='</tr>';
                                            //                     $i++;
                                            //                 }
                                            //             }
                                            //      }else
                                            //      {
                                            //             $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                            //             $table.='<td  class="text-center">'.$sno++.'</td>';
                                            //             $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                            //             $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                            //             $table.='<td  class="text-left">'.$row->name.'</td>';
                                            //             $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                            //             $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                            //             $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                            //             $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                            //             $table.='</tr>';
                                            //             $i++;
                                            //      }
                                            //  }
                                         //}
                                 }
                             }
                        }
                } else {

                    $i=0;
                   // $regno=$sid=$dig = array();
                    $flag = 1;

                    // foreach ($squery->result() as $srow) {
                    //     $regno[] = $srow->register_no;
                    //     $sid[] = $srow->staffid;
                    //     $dig[] = $srow->digital_id;
                    //     $status[] = $srow->status;
                    //     $sub[] = $srow->subject_code;
                    // }
                  //  print_r($squery->result());
                    // if($squery2)
                    // {
                    //     foreach ($squery2->result() as $srow2) {
                    //         $regno2[] = $srow2->register_no;
                    //         $sid2[] = $srow2->staffid;
                    //         $dig2[] = $srow2->digital_id;
                    //         $sub2[] =  $srow2->subject_code;
                    //         $status2[] = $srow2->status;
                    //     }
                    //
                    //     print_r($squery2->result());
                    // }


                    foreach ($query->result() as $row) {

                        $this->db->select('*');
                        $this->db->from('student');
                        $this->db->where('old_registerno',$row->register_no);
                        $this->db->order_by('register_no');
                        $queryst=$this->db->get();
                        //echo $this->db->last_query();
                           $this->db->select('*');
                             $this->db->from('attendance_lack');
                             $this->db->where(array('register_no'=>$row->register_no,'cycle'=>$cycle));
                             $att_lack=$this->db->get();

                     if ($queryst->num_rows() == 0  &&  $att_lack->num_rows() ==0)

                        {
                            $this->db->select('*');
                            $this->db->from('lack_of_attendance');
                            $this->db->where('register_no',$row->register_no);
                            $this->db->where('cycle <=',$cycle);
                            $querysl=$this->db->get();

                            if ($querysl->num_rows() <= 0)
                            {
                                    // if($subgroup != 'REG')
                                    // {

                                    //             if($branch==8001)
                                    //             {
                                    //                     if(isset($regno[$i],$sid[$i],$dig[$i])) {

                                    //                             $this->db->select('staffname');
                                    //                             $this->db->from('staff');
                                    //                             $this->db->where('staffid',$sid[$i]);
                                    //                             $mquery=$this->db->get();
                                    //                             $result=$mquery->row();
                                    //                             $fname=$result->staffname;

                                    //                             $this->db->select('name');
                                    //                             $this->db->from('student');
                                    //                             $this->db->where('register_no',$regno[$i]);
                                    //                             $pquery=$this->db->get();
                                    //                             $presult=$pquery->row();
                                    //                             $sname=$presult->name;


                                    //                             if( $row->register_no == $regno[$i] ) {

                                    //                                 if($status[$i] == 1)
                                    //                                 {
                                    //                                     $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" >';
                                    //                                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$regno[$i].']" name="dig['.$regno[$i].']" value="'.$dig[$i].'" readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$regno[$i].']" name="reg['.$regno[$i].']" value="'.$regno[$i].'" readonly></td>';
                                    //                                     $table.='<td  class="text-left">'.$sname.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$sub[$i].'" readonly></td>';
                                    //                                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$regno[$i].']" id="check['.$regno[$i].']" class="checkmark stdcheck" checked onclick="return false" data-read="read" style="accent-color: #34495e;"></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$regno[$i].']" id="facid['.$regno[$i].']" value="'.$sid[$i].'"  readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$regno[$i].']" id="facname['.$regno[$i].']" value="'.$fname.'"   readonly></td>';
                                    //                                     $table.='</tr>';
                                    //                                 }else{
                                    //                                     $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" >';
                                    //                                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$regno[$i].']" name="dig['.$regno[$i].']" value="'.$dig[$i].'" readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$regno[$i].']" name="reg['.$regno[$i].']" value="'.$regno[$i].'" readonly></td>';
                                    //                                     $table.='<td  class="text-left">'.$sname.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$sub[$i].'" readonly></td>';
                                    //                                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$regno[$i].']" id="check['.$regno[$i].']" class="checkmark stdcheck" checked ></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$regno[$i].']" id="facid['.$regno[$i].']" value="'.$sid[$i].'"  readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$regno[$i].']" id="facname['.$regno[$i].']" value="'.$fname.'"   readonly></td>';
                                    //                                     $table.='</tr>';
                                    //                                 }

                                    //                                 $i++;
                                    //                             } else {
                                    //                                 $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'"  class="noExl">';
                                    //                                 $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                                 $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                    //                                 $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                    //                                 $table.='<td  class="text-left">'.$row->name.'</td>';
                                    //                                 $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                    //                                 $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                    //                                 $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                    //                                 $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                    //                                 $table.='</tr>';
                                    //                             }
                                    //                     }  else {
                                    //                                     $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'"  class="noExl">';
                                    //                                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                    //                                     $table.='<td  class="text-left">'.$row->name.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                    //                                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                    //                                     $table.='</tr>';
                                    //                     }
                                    //             }else
                                    //             {
                                    //                 if($subtype == 'H' || $subtype =='M')
                                    //                 {
                                    //                 //  echo $row->register_no .' '. $regno2[$i].' '.$sub2[$i].' '.$subject.'</br>';
                                    //                         if(isset($regno[$i]))
                                    //                         {
                                    //                             $this->db->select('staffname');
                                    //                             $this->db->from('staff');
                                    //                             $this->db->where('staffid',$sid[$i]);
                                    //                             $mquery=$this->db->get();
                                    //                             $result=$mquery->row();
                                    //                             $fname=$result->staffname;

                                    //                             $this->db->select('name');
                                    //                             $this->db->from('student');
                                    //                             $this->db->where('register_no',$regno[$i]);
                                    //                             $pquery=$this->db->get();
                                    //                             $presult=$pquery->row();
                                    //                             $sname=$presult->name;

                                    //                             if( $row->register_no == $regno[$i] )
                                    //                             {
                                    //                                 if($status[$i] == 1)
                                    //                                 {
                                    //                                     $table.='<tr id="'.$regno[$i].'" name="'.$regno[$i].'" >';
                                    //                                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$regno[$i].']" name="dig['.$regno[$i].']" value="'.$dig[$i].'" readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$regno[$i].']" name="reg['.$regno[$i].']" value="'.$regno[$i].'" readonly></td>';
                                    //                                     $table.='<td  class="text-left">'.$sname.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$sub[$i].'" readonly></td>';
                                    //                                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$regno[$i].']" id="check['.$regno[$i].']" class="checkmark stdcheck" checked onclick="return false" data-read="read" style="accent-color: #34495e;"></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$regno[$i].']" id="facid['.$regno[$i].']" value="'.$sid[$i].'"  readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$regno[$i].']" id="facname['.$regno[$i].']" value="'.$fname.'"   readonly></td>';
                                    //                                     $table.='</tr>';
                                    //                                     $i++;
                                    //                                 }else{
                                    //                                     $table.='<tr id="'.$regno[$i].'" name="'.$regno[$i].'" >';
                                    //                                     $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$regno[$i].']" name="dig['.$regno[$i].']" value="'.$dig[$i].'" readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$regno[$i].']" name="reg['.$regno[$i].']" value="'.$regno[$i].'" readonly></td>';
                                    //                                     $table.='<td  class="text-left">'.$sname.'</td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                    //                                     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$regno[$i].']" id="check['.$regno[$i].']" class="checkmark stdcheck" checked></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$regno[$i].']" id="facid['.$regno[$i].']" value="'.$sid[$i].'"  readonly></td>';
                                    //                                     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$regno[$i].']" id="facname['.$regno[$i].']" value="'.$fname.'"   readonly></td>';
                                    //                                     $table.='</tr>';
                                    //                                     $i++;
                                    //                                 }
                                    //                             }
                                    //                         }
                                    //                 }
                                    //                 else
                                    //                 {



                                    //                   $sdata=array('b.register_no'=>$row->register_no,'b.subject_code'=>$subject,'b.semester'=>$sem,'b.registration_date'=>$cycle);
                                    //                   $this->db->select('*');
                                    //                   $this->db->from('course_registration_department b');
                                    //                    $this->db->join('student c', 'c.register_no=b.register_no');
                                    //                    $this->db->where('c.status <>','discontinued');
                                    //                   $this->db->where($sdata);
                                    //                   $squery=$this->db->get();
									// 				 // echo $this->db->last_query().'</br>';
                                    //                   if($squery->num_rows()==1){
                                    //                     $srow=$squery->row();
                                    //                      $staff=$this->GM->get_staff_info($srow->staffid);
                                    //                      //$student=$this->GM->get_student_info($row->register_no);
                                    //                      if($srow->status == 1)
                                    //                      {
                                    //                          $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" >';
                                    //                          $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                    //                          $table.='<td  class="text-left">'.$row->name.'</td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                    //                          $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck" checked onclick="return false" data-read="read" style="accent-color: #34495e;"></td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" value="'.$srow->staffid.'"  readonly></td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" value="'.$staff['staffname'].'"   readonly></td>';
                                    //                          $table.='</tr>';

                                    //                      }else{
                                    //                          $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" >';
                                    //                          $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                    //                          $table.='<td  class="text-left">'.$row->name.'</td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                    //                          $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck" checked ></td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" value="'.$srow->staffid.'"  readonly></td>';
                                    //                          $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" value="'.$staff['staffname'].'"   readonly></td>';
                                    //                          $table.='</tr>';

                                    //                      }
                                    //                   }else{

                                    //                     $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                    //                       $table.='<td  class="text-center">'.$sno++.'</td>';
                                    //                       $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                    //                       $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                    //                       $table.='<td  class="text-left">'.$row->name.'</td>';
                                    //                       $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                    //                       $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                    //                       $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                    //                       $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                    //                       $table.='</tr>';

                                    //                   }

                                    //                 }
                                    //             }
                                    // }else
                                //    {

                                            // echo $this->db->last_query();
                                       // if(isset($regno[$i],$sid[$i],$dig[$i])) {
                                              //  echo $this->db->last_query().'</br>';





                                             $sdata=array('a.register_no'=>$row->register_no,'a.subject_code'=>$subject,'a.semester'=>$sem,'a.registration_date'=>$cycle);
                                            $this->db->select('a.digital_id,a.program,a.batch,a.regulation,a.section,a.register_no,a.subject_code,a.subtype,a.flag,a.semester,a.registration_date,a.staffid,a.status');
                                            $this->db->from('course_registration_department a');
                                            $this->db->join('student b', 'a.register_no=b.register_no');
                                            $this->db->where('b.status <>','discontinued');
                                            $this->db->where($sdata);
                                            $squery=$this->db->get();

                                            $this->db->select('name');
                                                $this->db->from('student');
                                                $this->db->where('register_no',$row->register_no);
                                                $pquery=$this->db->get();
                                                $presult=$pquery->row();
                                                $sname=$presult->name;
                                            //echo $this->db->last_query();
                                            if($squery->num_rows()==1){
                                               $srow=$squery->row();

                                                $this->db->select('staffname');
                                                $this->db->from('staff');
                                                $this->db->where('staffid',$srow->staffid);
                                                $mquery=$this->db->get();
                                                $result=$mquery->row();
                                                $fname=$result->staffname;

                                                 if($srow->status == 1)
                                                    {
                                                        $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" >';
                                                        $table.='<td  class="text-center">'.$sno++.'</td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$srow->register_no.']" name="dig['.$srow->register_no.']" value="'.$srow->digital_id.'" readonly></td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$srow->register_no.']" name="reg['.$srow->register_no.']" value="'.$srow->register_no.'" readonly></td>';
                                                        $table.='<td  class="text-left">'.$sname.'</td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$srow->subject_code.'" readonly></td>';
                                                        $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$srow->register_no.']" id="check['.$srow->register_no.']" class="checkmark stdcheck" checked onclick="return false" data-read="read" style="accent-color: #34495e;"></td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$srow->register_no.']" id="facid['.$srow->register_no.']" value="'.$srow->staffid.'"  readonly></td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$srow->register_no.']" id="facname['.$srow->register_no.']" value="'.$fname.'"   readonly></td>';
                                                        $table.='</tr>';
                                                    }else{
                                                        $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" >';
                                                        $table.='<td  class="text-center">'.$sno++.'</td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$srow->register_no.']" name="dig['.$srow->register_no.']" value="'.$srow->digital_id.'"></td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$srow->register_no.']" name="reg['.$srow->register_no.']" value="'.$srow->register_no.'"></td>';
                                                        $table.='<td  class="text-left">'.$sname.'</td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$srow->subject_code.'"></td>';
                                                        $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$srow->register_no.']" id="check['.$srow->register_no.']" class="checkmark stdcheck" checked onclick="return false" data-read="read" style="accent-color: #34495e;"></td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$srow->register_no.']" id="facid['.$srow->register_no.']" value="'.$srow->staffid.'"></td>';
                                                        $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$srow->register_no.']" id="facname['.$srow->register_no.']" value="'.$fname.'"></td>';
                                                        $table.='</tr>';
                                                    }
                                            }else{


                                                          $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'" class="noExl">';
                                                                $table.='<td  class="text-center">'.$sno++.'</td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                                                $table.='<td  class="text-left">'.$row->name.'</td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                                                $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                                                $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                                                $table.='</tr>';

                                            }


                                                   // echo $row->register_no .' '. $regno[$i].'</br>';
                                              //  if( $row->register_no == $regno[$i] ) {



                                                   // $i++;
                                                // } else {
                                                //     $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'"  class="noExl">';
                                                //     $table.='<td  class="text-center">'.$sno++.'</td>';
                                                //     $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                                //     $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                                //     $table.='<td  class="text-left">'.$row->name.'</td>';
                                                //     $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                                //     $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                                //     $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                                //     $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                                //     $table.='</tr>';
                                                // }
                                     //   }  else {
                                                        // $table.='<tr id="'.$row->register_no.'" name="'.$row->register_no.'"  class="noExl">';
                                                        // $table.='<td  class="text-center">'.$sno++.'</td>';
                                                        // $table.='<td> <input type="text" class="text-center courseregister" id="dig['.$row->register_no.']" name="dig['.$row->register_no.']" value="'.$row->digital_id.'" readonly></td>';
                                                        // $table.='<td> <input type="text" class="text-center courseregister" id="reg['.$row->register_no.']" name="reg['.$row->register_no.']" value="'.$row->register_no.'" readonly></td>';
                                                        // $table.='<td  class="text-left">'.$row->name.'</td>';
                                                        // $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$subject.'" readonly></td>';
                                                        // $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->register_no.']" id="check['.$row->register_no.']" class="checkmark stdcheck"></td>';
                                                        // $table.='<td> <input type="text" class="text-center courseregister facid" name="facid['.$row->register_no.']" id="facid['.$row->register_no.']" readonly></td>';
                                                        // $table.='<td> <input type="text" class="text-center courseregister facname" name="facname['.$row->register_no.']" id="facname['.$row->register_no.']" readonly></td>';
                                                        // $table.='</tr>';
                                       // }
                                   // }
                            }
                        }
                    }
                }
                $tdatt='';
                $branchinfo=$this->GMS->get_branch_info($branch);
                $date = date('d-m-Y');

                    $table.=
                    '<tr style="display: none;"></tr>
                    <tr style="display: none;"></tr>
                    <tr style="display: none;">
                            <td colspan="3">Date: '.$date.'</td>
                            <td colspan="3">Done by:'.$stafflogname.'('.$stafflogid.')'.' </td>
                    </tr>
                    <br><br>
                    <tfoot>
                        <tr>
                            <button type="button" class="btn btn-success btn-block"  id="coursesubmit">Submit</button>
                            <button type="button" class="btn btn-success btn-block d-none" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport" name="exportreport">Export To Excel</button>
                            <button type="button" class="btn btn-success btn-block d-none" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="pdfreport" name="pdfreport">PDF Report</button>
                        </tr>
                    </tfoot>';

                    $table.='</table>';
                    return array('result'=>true,'table'=>$table, 'flag'=>$flag);
        }else{
            return array('result'=>false,'table'=>'', 'flag'=>$flag);
        }
    }

    public function save_course_registration($cycle,$branch,$batch,$section,$regulation,$sem,$subject,$reg,$dig,$check,$facid,$staffdept,$subtype)
    {
                $i = $flag = $type= 0;
				$program_list = array();

                $this->db->select('program_name');
                $query = $this->db->get('program');
                foreach ($query->result() as $row) {
                    array_push($program_list,$row->program_name);
                }

             /*   if(array_search($staffdept, $program_list)){
                    $this->db->select('program_id');
                    $this->db->where('program_name',$staffdept);
                    $query2 = $this->db->get('program');
                    $res2 = $query2->row();
                    $staffdeptid = $res2->program_id  ;
                }else{
                     $staffdeptid = $branch;
                }

                if($subtype == 'H')
                {
                    if($staffdeptid == $branch) $flag = 1;
                }else if($subtype == 'M')
                {
                    if($staffdeptid != $branch) $flag = 2;
                }else if($subtype == 'OE')
                {
                    $type=1;
                }  */

				 if($subtype == 'H')
                {
                    $flag = 1;
                }else if($subtype == 'M')
                {
                    $flag = 2;
                }else if($subtype == 'OE')
                {
                    $type=1;
                    $flag=0;
                }else{
                    $flag=0;
                }

                foreach ($reg as $key => $val)
                {
                    if($section == 'all')
                    {
                        $this->db->select('section');
                        $this->db->from('student');
                        $this->db->where('register_no',$val);
                        $querys=$this->db->get();
                        $res = $querys->row();
                        $sec= $res ->section;
                    }else {
                        $sec = $section;
                    }


                    if(isset($reg[$val]))
                    {
                        if(isset($check[$val]))
                        {
                            if($check[$val]=='on')
                            {
                                    if($sec=='' || $sec==NULL){
                                         $data=array('registration_date'=>$cycle,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$val,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'subtype'=>$type,'flag'=>$flag);
                                    }else{

                                       $data=array('registration_date'=>$cycle,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$val,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$sec,'subtype'=>$type,'flag'=>$flag);

                                    }

                                           if (empty($data) || !isset($subject, $val)) {
                                            return ['result' => false, 'message' => 'Invalid input data'];
                                        }


                                            // Check if exact same data already exists
                                            $this->db->where($data);
                                            $existing = $this->db->get('course_registration_department');

                                            if ($existing->num_rows() <= 0) {
                                                // Merge additional status field
                                                $data['status'] = '1';

                                                // Check if this subject already registered for this register number
                                                $this->db->where([
                                                    'subject_code' => $subject,
                                                    'register_no'  => $val
                                                ]);
                                                $duplicate = $this->db->get('course_registration_department');
                                                // echo $this->db->last_query();
                                                if ($duplicate->num_rows() <= 0) {
                                                $this->db->insert('course_registration_department', $data);
                                                }
                                                // Insert new record

                                            }


									//if($val >=3122245001037 && $val <= 3122245001043){
										//echo $this->db->last_query().'</br>';
									//}
                            }
                        }else  {
                                $this->db->delete('course_registration_department', array('registration_date'=>$cycle,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$val,'program'=>$branch,'batch'=>$batch,'regulation'=>$regulation,'section'=>$sec));
                        }
                    }
                }

                foreach ($dig as $dkey => $dval) {
                        if (isset($dig[$dkey])) {
                                $data=array("register_no"=>$dkey);
                                $udata=array('digital_id'=>$dval);
                                $this->db->set($udata);
                                $this->db->where($data);
                                $this->db->update('course_registration_department');
                        }
                }

                foreach ($facid as $fkey => $fval) {
                        if (isset($facid[$fkey])) {
                                $fdata=array('registration_date'=>$cycle,'semester'=>$sem,'subject_code'=>$subject,'register_no'=>$fkey);
                                $fudata=array('staffid'=>$fval,'status'=>'1','flag'=>$flag);
                                $this->db->set($fudata);
                                $this->db->where($fdata);
                                $this->db->update('course_registration_department');
                        }
                }

                return array('result' => true);
    }

/* public function courseregistration_pdf($cycle,$branch,$subject,$batch,$sem,$reg,$dig,$regulation,$section)
 {
        ob_start();
        ob_flush();
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
        require(APPPATH .'plugins/fpdf_course.php');
        require(APPPATH .'plugins/mc_table.php');
        require(APPPATH .'plugins/rotate.php');
        require(APPPATH .'plugins/code128.php');
        require(APPPATH .'plugins/pdf_no_wm_course.php');

        $staffid=$this->session->userdata('username');
        $cycle=$this->session->userdata('cycle');
        $session = date("M Y", strtotime($cycle));
        $ccode=3122;

        $_SESSION['staffn'] = $this->session->userdata('name');

        $staff = $this->GMS->get_staff_info($staffid);


        $pdf = new PDF('P', 'mm', array(210,297));
        $pdf->SetTitle('Course Registration');
        $pdf->AliasNbPages();
        $new_page = TRUE;

        $status='';
        $count=0;

        if($section == 'all' || $section==null || $section==''){
            $data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch);
        }else{
            //$data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'section'=>$section);
            $data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);
        }
        $this->db->select('*');
        $this->db->from('course_registration_department');
        $this->db->where($data);
        $this->db->order_by('course_registration_department.register_no');
        $query=$this->db->get();

        if ($query->num_rows() > 0)
        {
               $count = $query->num_rows();
               $sno=1;


               $sub = $this->GMS->get_subject_info($subject);
               $branch = $this->GMS->get_branch_info($branch);

               foreach ($query->result() as $row)
               {
                    $register_no = $row->register_no;
                    $digital_id=$row->digital_id;
                    $subcode = $row->subject_code;
                    $sem=$row->semester;
                    $regdate=$row->registration_date;
                    $facid=$row->staffid;

                    $sdata = array('register_no'=>$register_no);
                    $this->db->select('name');
                    $this->db->where($sdata);
                    $squery=$this->db->get('student');
                    $srow = $squery->row();
                    $sname = $srow->name;

                    $fdata = array('staffid'=>$facid);
                    $this->db->select('staffname');
                    $this->db->where($fdata);
                    $fquery=$this->db->get('staff');
                    $frow = $fquery->row();
                    $fname = $frow->staffname;


                    if($new_page)
                    {
                            $new_page = FALSE;
                            $pdf->AddPage();
                            $pdf->Image(base_url().'assets/images/ssn_logo3.png',5,10,20,15);
                            $pdf->SetY(6);
                            $pdf->SetFont('Arial','B',14);
                            $pdf->Cell(0,10,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110',0,0,'R');
                            $pdf->Ln(6);
                            //$pdf->SetX(45);
                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                            $pdf->Ln(6);

                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'Course Registration - '.$session,0,0,'C');
                            $pdf->Cell(0,10,'',0,0,'C');
                            $pdf->Ln(15);

                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,145,15,15));
                            $pdf->SetAligns(array('L','L','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Subject', $subject.' - '.$sub['subname'],'Batch',$batch));


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,75,25,15,20,10,15,15));
                            $pdf->SetAligns(array('L','L','L','C','L','C','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Branch ',$branch['degree'].' '.$branch['programname'],'Regulation',$regulation,'Semester',$sem,'Section',$section));
                            $pdf->Ln(8);


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(12,20,30,55,20,58));
                            $pdf->SetAligns(array('C','C','C','L','C','L'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('S.NO.','Digital_id','Register No.', 'Student Name','Faculty ID','Faculty Name'));
                    }

                    $pdf->SetX(8);
                    $pdf->SetWidths(array(12,20,30,55,20,58));;
                    $pdf->SetAligns(array('C','C','C','L','C','L'));
                    $pdf->SetFont('Arial', '', 10);
                    $pdf->Row(array($sno++,$digital_id, $register_no, $sname,$facid,$fname));
                    if($sno %25==1){
                           $new_page = TRUE;
                    }
               }
        }
   ob_end_clean();
        $pdf->Output('I',$subject.'-'.$sem.'Sem'.$batch.'Batch'.'.pdf');

        ob_end_flush();

 }  */

 public function courseregistration_pdf($cycle,$branch,$subject,$batch,$sem,$reg,$dig,$regulation,$section)
 {
        ob_start();
        ob_flush();
		$this->db->cache_off();
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
        require(APPPATH .'plugins/fpdf_course.php');
        require(APPPATH .'plugins/mc_table.php');
        require(APPPATH .'plugins/rotate.php');
        require(APPPATH .'plugins/code128.php');
        require(APPPATH .'plugins/pdf_no_wm_course.php');

        $staffid=$this->session->userdata('username');
        $cycle=$this->session->userdata('cycle');
        $session = date("M Y", strtotime($cycle));
        $ccode=3122;

        $_SESSION['staffn'] = $this->session->userdata('name');

        $staff = $this->GMS->get_staff_info($staffid);


        $pdf = new PDF('P', 'mm', array(210,297));
        $pdf->SetTitle('Course Registration');
        $pdf->AliasNbPages();
        $new_page = TRUE;

        $status='';
        $count=0;

        if($section == 'all' || $section==null || $section==''){
            $data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch);
        }else{
            //$data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'section'=>$section);
            $data=array('subject_code'=>$subject,'semester'=>$sem,'registration_date'=>$cycle,'program'=>$branch,'batch'=>$batch,'section'=>$section);
        }
        $this->db->select('*');
        $this->db->from('course_registration_department');
        $this->db->where($data);
        $this->db->order_by('course_registration_department.register_no');
        $query=$this->db->get();

        if ($query->num_rows() > 0)
        {
               $count = $query->num_rows();
               $sno=1;


               $sub = $this->GMS->get_subject_info($subject);
               $branch = $this->GMS->get_branch_info($branch);

               foreach ($query->result() as $row)
               {
                    $register_no = $row->register_no;
                    $digital_id=$row->digital_id;
                    $subcode = $row->subject_code;
                    $sem=$row->semester;
                    $regdate=$row->registration_date;
                    $facid=$row->staffid;

                    $sdata = array('register_no'=>$register_no);
                    $this->db->select('name');
                    $this->db->where($sdata);
                    $squery=$this->db->get('student');
                    $srow = $squery->row();
                    $sname = $srow->name;

                    $fdata = array('staffid'=>$facid);
                    $this->db->select('staffname');
                    $this->db->where($fdata);
                    $fquery=$this->db->get('staff');
                    $frow = $fquery->row();
                    $fname = $frow->staffname;


                    if($new_page)
                    {
                            $new_page = FALSE;
                            $pdf->AddPage();
                            $pdf->Image(base_url().'assets/images/ssn_logo3.png',5,10,20,15);
                            $pdf->SetY(6);
                            $pdf->SetFont('Arial','B',14);
                            $pdf->Cell(0,10,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110',0,0,'R');
                            $pdf->Ln(6);
                            //$pdf->SetX(45);
                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                            $pdf->Ln(6);

                            $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(0,10,'Course Registration - '.$session,0,0,'C');
                            $pdf->Cell(0,10,'',0,0,'C');
                            $pdf->Ln(15);

                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,145,15,15));
                            $pdf->SetAligns(array('L','L','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Subject', $subject.' - '.$sub['subname'],'Batch',$batch));


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(20,75,25,15,20,10,15,15));
                            $pdf->SetAligns(array('L','L','L','C','L','C','L','C'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('Branch ',$branch['degree'].' '.$branch['programname'],'Regulation',$regulation,'Semester',$sem,'Section',$section));
                            $pdf->Ln(8);


                            $pdf->SetX(8);
                            $pdf->SetWidths(array(12,20,30,55,20,58));
                            $pdf->SetAligns(array('C','C','C','L','C','L'));
                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->Row(array('S.NO.','Digital_id','Register No.', 'Student Name','Faculty ID','Faculty Name'));
                    }

                    $pdf->SetX(8);
                    $pdf->SetWidths(array(12,20,30,55,20,58));;
                    $pdf->SetAligns(array('C','C','C','L','C','L'));
                    $pdf->SetFont('Arial', '', 10);
                    $pdf->Row(array($sno++,$digital_id, $register_no, $sname,$facid,$fname));
                    if($sno %25==1){
                           $new_page = TRUE;
                    }
               }
        }
   ob_end_clean();
        $pdf->Output('I',$subject.'-'.$sem.'Sem'.$batch.'Batch'.'.pdf');

        ob_end_flush();

 }



 /*public function attendance_report($cycle, $branch, $batch, $section,$catvalue,$sem,$attn)
 {

        $ccode=3122;
        if ($batch >=2021)
        {
              if($sem==1)
              {

                    if($section == 'all'){
                            $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                             $this->db->where('a.status <>','discontinued');
                            $this->db->where($data);
                            $this->db->order_by('a.digital_id');
                            $query=$this->db->get();

			                if($query->num_rows() ==0)
                            {
			                    $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                 $this->db->where('a.status <>','discontinued');
                                $this->db->where($data);
                                $this->db->order_by('a.register_no');
                                $query=$this->db->get();
			                }

                            $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
                            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('subject c', 'b.subject_code=c.subject_code');
                             $this->db->where('a.status <>','discontinued');
                            $this->db->where($data2);
                            $this->db->where_not_in('c.type', array('lab'));
                            $this->db->order_by('b.subject_code');
                            $query22=$this->db->get();

		                    if($query22->num_rows() ==0)
                            {
			                    $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
                                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                                $this->db->where('a.status <>','discontinued');
                                $this->db->where($data2);
                                $this->db->where_not_in('c.type', array('lab'));
                                $this->db->order_by('b.subject_code');
                                $query22=$this->db->get();
		                    }
                    }else
                    {
                            $data=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                            $this->db->where('a.status <>','discontinued');
                            $this->db->where($data);
                            $this->db->order_by('a.digital_id');
                            $query=$this->db->get();

			                if($query->num_rows() ==0)
                            {
			                    $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                $this->db->where('a.status <>','discontinued');
                                $this->db->where($data);
                                $this->db->order_by('a.register_no');
                                $query=$this->db->get();
			                }

                            $data2=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem);
                            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('subject c', 'b.subject_code=c.subject_code');
                            $this->db->where('a.status <>','discontinued');
                            $this->db->where($data2);
                            $this->db->where_not_in('c.type', array('lab'));
                            $this->db->order_by('b.subject_code');
                            $query22=$this->db->get();

		                    if($query22->num_rows() ==0)
                            {
			                    $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
                                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                                $this->db->where('a.status <>','discontinued');
                                $this->db->where($data2);
                                $this->db->where_not_in('c.type', array('lab'));
                                $this->db->order_by('b.subject_code');
                                $query22=$this->db->get();
		                    }
                    }
              }else
              {
                  if($section == 'all')
                  {
                     $regno=$ccode.substr($batch, -2).$branch;

                     $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);

                     $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data);
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->order_by('b.register_no');
                     $query=$this->db->get();

			         if($query->num_rows() ==0)
                     {
		                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->order_by('b.register_no');
                        $query=$this->db->get();
			         }

                     $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);

                     $this->db->select('distinct(b.subject_code) as subcode,c.type');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('subject c', 'b.subject_code=c.subject_code');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data2);
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->where_not_in('c.type', array('lab'));
                     $this->db->order_by('b.subject_code');
                     $query22=$this->db->get();
			         if($query22->num_rows() ==0)
                     {
			            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('subject c', 'b.subject_code=c.subject_code');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data2);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->where_not_in('c.type', array('lab'));
                        $this->db->order_by('b.subject_code');
                        $query22=$this->db->get();
			         }
                  }else {
                     $regno=$ccode.substr($batch, -2).$branch;
                     if($section==null){
                        $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                     }else{
                        $data=array('a.year_of_joining'=>$batch,'a.section'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                     }

                     $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data);
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->order_by('b.register_no');
                     $query=$this->db->get();

			         if($query->num_rows() ==0)
                     {
		                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->order_by('b.register_no');
                        $query=$this->db->get();
			         }

                     if($section==null){
                     $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                     }else{
                     $data2=array('a.year_of_joining'=>$batch,'a.section'=>$section, 'b.semester'=>$sem);
                     }

                     $this->db->select('distinct(b.subject_code) as subcode,c.type');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('subject c', 'b.subject_code=c.subject_code');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data2);
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->where_not_in('c.type', array('lab'));
                     $this->db->order_by('b.subject_code');
                     $query22=$this->db->get();
			         if($query22->num_rows() ==0)
                     {
			            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('subject c', 'b.subject_code=c.subject_code');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data2);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->where_not_in('c.type', array('lab'));
                        $this->db->order_by('b.subject_code');
                        $query22=$this->db->get();
			         }
                  }

              }
        } else
        {
            if($section == 'all'){
                $regno=substr($batch, -2).$branch;

                $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);

                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data);
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->order_by('b.register_no');
                $query=$this->db->get();


                $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);

                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data2);
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->where_not_in('c.type', array('lab'));
                $this->db->order_by('b.subject_code');
                $query22=$this->db->get();
            } else {
                $regno=substr($batch, -2).$branch;
                if($section==null){
                  $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                }else{
                  $data=array('a.year_of_joining'=>$batch,'a.section'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                }

                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data);
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->order_by('b.register_no');
                $query=$this->db->get();

                if($section==null){
                  $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                }else{
                  $data2=array('a.year_of_joining'=>$batch,'a.section'=>$section, 'b.semester'=>$sem);
                }

                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data2);
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->where_not_in('c.type', array('lab'));
                $this->db->order_by('b.subject_code');
                $query22=$this->db->get();
            }
        }

        $table='';
        if ($query->num_rows() > 0) {
            $sno=1;

            $subjects=array();
            $subject_count=$query22->num_rows();
            $colspan=$subject_count*2;
            if ($subject_count >0) {
                foreach ($query22->result() as $row22) {
                    $subjects[]=$row22->subcode;
                }
            }

            $td='';

            $table = '<table>
                <thead class="cthead">
                <tr>
                    <td  class="cell-27" >Sl.No.</td>
                    <td  class="cell-27" >Digital ID</td>
                    <td  class="cell-27" >Register No</td>
                    <td  class="cell-27" >Student Name</td>
                    <td  class="cell-27" >Number of Classes Conducted </td>
                    <td  class="cell-27" >Number of Classes Attended</td>
                    <td  class="cell-27" >Attendance Percentage</td>
                </tr>
                </thead>';
            $table .= '<tbody>';

            foreach ($query->result() as $row)
            {
                  if($catvalue==5)
                  {
                        $attended_hr=0;
                        $total_hours=0;

                        $attended_hr_l=0;
                        $total_hours_l=0;

                        $attendancesum = 0;

                        for ($cat=1;$cat<=$catvalue; $cat++)
                        {
                            for ($i=0; $i<$subject_count; $i++)
                            {
                                    if($section==null || $section==''){
                                        $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }else
                                    {
                                      $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }
                                    $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                    $this->db->from('sublink a');
                                    $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                    $this->db->where($cdata);
                                    $query4=$this->db->get();

                                    if ($query4->num_rows() == 0)
                                    {
                                        $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                        $this->db->from('sublink a');
                                        $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                                        $this->db->where($cdata);
                                        $query4=$this->db->get();

                                        if ($query4->num_rows() == 0)
                                        {
                                              $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                              $this->db->from('sublink a');
                                              $this->db->join("internal_marks_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                              $this->db->where($cdata);
                                              $query4=$this->db->get();

                                              if ($query4->num_rows() == 0)
                                              {
                                                    $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                                    $this->db->from('sublink a');
                                                    $this->db->join("internal_marks_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                                                    $this->db->where($cdata);
                                                    $query4=$this->db->get();
                                              }
                                        }
                                    }
                                    if ($query4->num_rows() > 0)
                                    {
                                            $row4=$query4->row();
                                            $attended_hr = $attended_hr + $row4->attendance;

                                            $this->db->select("att");
                                            $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                            $query5=$this->db->get('attendance_r2021');

                                            if ($query5->num_rows()==0)
                                            {
                                                  $this->db->select("att");
                                                  $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                  $query5=$this->db->get('attendance_general');

                                                  if ($query5->num_rows()==0)
                                                  {
                                                        $this->db->select("att");
                                                        $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                        $query5=$this->db->get('attendance_r2018');

                                                        if($query5->num_rows()==0)
                                                        {
                                                              $this->db->select("att");
                                                              $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                              $query5=$this->db->get('attendance_eg');
                                                        }
                                                  }
                                            }

                                            if ($query5->num_rows()>0)
                                            {
                                                $row5=$query5->row();
                                                $total_hours=$total_hours + $row5->att;
                                            }


                                    }
                            }
                        }
                        $total_hours_l = $total_hours;
                        $attended_hr_l = $attended_hr;

                        $attl = 0;
                        $attlt = 0;

                        if($section==null){
                          $datal=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                        }else{
                          $datal=array('a.year_of_joining'=>$batch,'a.section'=>$section, 'b.semester'=>$sem);
                        }

                        $this->db->select('distinct(b.subject_code) as subcode,c.type');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('subject c', 'b.subject_code=c.subject_code');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($datal);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->where('c.type', 'lab');
                        $this->db->order_by('b.subject_code');
                        $query2l=$this->db->get();

                        $subjectl=array();
                        $subject_countl=$query2l->num_rows();

                        if ($subject_countl >0) {
                            foreach ($query2l->result() as $row2l) {
                                $subjectl[]=$row2l->subcode;
                            }
                        }

                        for ($j=0; $j<$subject_countl; $j++)
                        {
                            if($section==null || $section==''){
                                $ldata=array('a.subcode'=>$subjectl[$j],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                            }else
                            {
                                $ldata=array('a.subcode'=>$subjectl[$j],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                            }
                            $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                            $this->db->from('sublink a');
                            $this->db->join("internal_marks_lab b", 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where($ldata);
                            $queryl=$this->db->get();
                            $rowl = $queryl->row();

						//	echo $this->db->last_query();

                            $this->db->select("att");
                            $this->db->where(array('markid'=>$rowl->markid,'staffid'=>$rowl->staffid,'cycle'=>$cycle));
                            $querylt=$this->db->get('attendance_lab');
                            $rowlt = $querylt->row();

							//echo $this->db->last_query();

                            $attl = $attl + $rowl->attendance;
                            $attlt = $attlt + $rowlt->att;
                        }

                        $attended_hr_l = $attended_hr_l + $attl;
                        $total_hours_l = $total_hours_l + $attlt;


                        if((round((($attended_hr_l/$total_hours_l)*100))) < $attn)
                        {
                                $table.='<tr>';
                                $table.='<td  class="text-center" style="color:red;">'.$sno++.'</td>';
                                $table.='<td  class="text-center" style="color:red;">'.$row->digital_id.'</td>';
                                $table.='<td  class="text-center" style="color:red;">'.$row->register_no.'</td>';
                                $table.='<td  class="text-left"  style="color:red;">'.$row->name.'</td>';
                                $table.='<td  style="color:red;">'.$total_hours_l.'</td>';
                                $table.='<td style="background-color: #f8f9fc; color:red;">'.$attended_hr_l.'</td>';
                                $table.='<td style="background-color: #d4f3e8; color:red;">'.round((($attended_hr_l/$total_hours_l)*100)).'</td>';
                                $table.='</tr>';
                        }
                  }
                  else
                  {
                         $attended_hr=0;
                         $total_hours=0;

                         for ($cat=1;$cat<=$catvalue; $cat++)
                         {
                            for ($i=0; $i<$subject_count; $i++)
                            {
                                    if($section==null || $section==''){
                                        $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }else
                                    {
                                      $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }
                                    $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                    $this->db->from('sublink a');
                                    $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                    $this->db->where($cdata);
                                    $query4=$this->db->get();

                                    if ($query4->num_rows() == 0)
                                    {
                                        $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                        $this->db->from('sublink a');
                                        $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                                        $this->db->where($cdata);
                                        $query4=$this->db->get();

                                        if ($query4->num_rows() == 0)
                                        {
                                              $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                              $this->db->from('sublink a');
                                              $this->db->join("internal_marks_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                              $this->db->where($cdata);
                                              $query4=$this->db->get();

                                              if ($query4->num_rows() == 0)
                                              {
                                                    $this->db->select("b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                                    $this->db->from('sublink a');
                                                    $this->db->join("internal_marks_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                                                    $this->db->where($cdata);
                                                    $query4=$this->db->get();
                                              }
                                        }
                                    }

                                    if ($query4->num_rows() > 0)
                                    {
                                            $row4=$query4->row();
                                            $attended_hr = $attended_hr + $row4->attendance;

                                            $this->db->select("att");
                                            $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                            $query5=$this->db->get('attendance_r2021');

                                            if ($query5->num_rows()==0)
                                            {
                                                  $this->db->select("att");
                                                  $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                  $query5=$this->db->get('attendance_general');

                                                  if ($query5->num_rows()==0)
                                                  {
                                                        $this->db->select("att");
                                                        $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                        $query5=$this->db->get('attendance_r2018');

                                                        if($query5->num_rows()==0)
                                                        {
                                                              $this->db->select("att");
                                                              $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                              $query5=$this->db->get('attendance_eg');
                                                        }
                                                  }
                                            }

                                            if ($query5->num_rows()>0)
                                            {
                                                $row5=$query5->row();
                                                $total_hours=$total_hours + $row5->att;
                                            }
                                    }
                            }


                         }
                         if((round((($attended_hr/$total_hours)*100))) < $attn)
                         {
                                    $table.='<tr>';
                                    $table.='<td  class="text-center" style="color:red;">'.$sno++.'</td>';
                                    $table.='<td  class="text-center" style="color:red;">'.$row->digital_id.'</td>';
                                    $table.='<td  class="text-center" style="color:red;">'.$row->register_no.'</td>';
                                    $table.='<td  class="text-left"  style="color:red;">'.$row->name.'</td>';
                                    $table.='<td  style="color:red;">'.$total_hours.'</td>';
                                    $table.='<td style="background-color: #f8f9fc; color:red;">'.$attended_hr.'</td>';
                                    $table.='<td style="background-color: #d4f3e8; color:red;">'.round((($attended_hr/$total_hours)*100)).'</td>';
                                    $table.='</tr>';
                         }
                  }
                  for($i=0;$i<$sno;$i++)
                  {
                        $progress =round(($i/$sno) * 100);
                        $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
                        sleep(0);
                        $this->db->update('progress_second');
                        session_write_close();
                  }
            }

            $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
            $this->db->update('progress_second');

            $branchinfo=$this->GMS->get_branch_info($branch);
            $session=date('F Y', strtotime($cycle));
            $table.='<br><br><tfoot>
                <tr>
                <button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport">Export To Excel</button>
                </tr>
            </tfoot>';
            $table.='</table>';
            return array('result'=>true,'table'=>$table);
        }else{
            return array('result'=>false,'table'=>'');
        }
 }*/
 /*public function attendance_report($cycle, $branch, $batch, $section, $catCount, $sem, $threshold)
{
    $regTable = ($batch >= 2021)
        ? 'student_course_registration_r2021'
        : 'student_course_registration';

    $this->db->distinct();
    $this->db->select("s.digital_id, s.register_no, s.name, s.regulation, s.year_of_joining, s.section, s.program");
    $this->db->from('student s')
        ->join("$regTable cr", 's.register_no = cr.register_no')
        ->where('s.status <>', 'discontinued')
        ->where([
            's.year_of_joining' => $batch,
            'cr.semester' => $sem,
            'cr.registration_date' => $cycle,
            's.program' => $branch
        ]);

    if ($section !== 'all' && $section !== null) {
        $this->db->where('s.section', $section);
    }

    $this->db->group_by('s.register_no');
    $this->db->order_by('s.register_no', 'ASC');
    $students = $this->db->get()->result();

    if (empty($students)) {
        return [
            'result' => false,
            'table' => '<p>No students found for these criteria.</p>'
        ];
    }

    $this->db->distinct();
    $this->db->select('cr.subject_code AS subcode, sub.type');
    $this->db->from("$regTable cr")
        ->join('subject sub', 'cr.subject_code = sub.subject_code')
        ->join('student s', 's.register_no = cr.register_no')
        ->where([
            's.year_of_joining' => $batch,
            'cr.semester' => $sem,
            's.program' => $branch
        ]);

    if ($section !== 'all' && $section !== null) {
        $this->db->where('s.section', $section);
    }

    $this->db->order_by('cr.subject_code');
    $subjects = $this->db->get()->result();

    $html = '<table class="table table-bordered">
        <thead>
            <tr>
                <th style="background-color:#FFCDD2;">Sl.No.</th>
                <th style="background-color:#F8BBD0;">Digital ID</th>
                <th style="background-color:#E1BEE7;">Register No</th>
                <th style="background-color:#D1C4E9;">Name</th>
                <th style="background-color:#BBDEFB;">TC</th>
                <th style="background-color:#BBDEFB;">TA</th>
                <th style="background-color:#C8E6C9;">TPC</th>
                <th style="background-color:#C8E6C9;">TPA</th>
                <th style="background-color:#FFF9C4;">LC</th>
                <th style="background-color:#FFF9C4;">LA</th>
                <th style="background-color:#FFECB3;">PC</th>
                <th style="background-color:#FFECB3;">PA</th>
                <th style="background-color:#B0BEC5;">TCC</th>
                <th style="background-color:#CFD8DC;">TCA</th>
                <th style="background-color:#F0F4C3;">Percentage of Attendance</th>
            </tr>
        </thead><tbody>';

    $get_att = function ($tbl, $conds) {
        $row = $this->db->select('att')->from($tbl)->where($conds)->get()->row();
        return $row->att ?? 0;
    };

    $sno = 1;
    foreach ($students as $st) {
        $buckets = [
            'theory' => ['hrs' => 0, 'att' => 0],
            'tutorial' => ['hrs' => 0, 'att' => 0],
            'lab' => ['hrs' => 0, 'att' => 0],
            'project' => ['hrs' => 0, 'att' => 0],
        ];

        foreach ($subjects as $sub) {
            $type = $sub->type;

            if (($type === 'lab' || $type === 'project') && $catCount == 5) {
                $mark = $this->db->select('b.markid, b.staffid, b.attendance')
                    ->from('sublink a')
                    ->join("internal_marks_lab b", 'a.markid = b.markid AND a.cycle = b.cycle')
                    ->where([
                        'a.subcode' => $sub->subcode,
                        'a.regulation' => $st->regulation,
                        'a.batch' => $st->year_of_joining,
                        'a.program' => $st->program,
                        'a.sem' => $sem,
                        'a.cycle' => $cycle,
                        'b.register_no' => $st->register_no
                    ])
                    ->get()
                    ->row();

                if ($mark) {
                    $hrs = $get_att("attendance_lab", [
                        'markid' => $mark->markid,
                        'staffid' => $mark->staffid,
                        'cycle' => $cycle
                    ]);
                    $buckets[$type]['hrs'] += $hrs;
                    $buckets[$type]['att'] += $mark->attendance;
                }
                continue;
            }

            $catList = range(1, $catCount);
            foreach ($catList as $cat) {
                $conds = [
                    'a.subcode' => $sub->subcode,
                    'a.regulation' => $st->regulation,
                    'a.batch' => $st->year_of_joining,
                    'a.program' => $st->program,
                    'a.sem' => $sem,
                    'a.cycle' => $cycle,
                    'b.register_no' => $st->register_no,
                    'b.cat' => $cat
                ];
                if ($section !== 'all' && $section !== null) {
                    $conds['a.section'] = $st->section;
                }

                $mark = null;
                foreach (['r2021', 'general', 'r2018', 'eg'] as $ver) {
                    $mark = $this->db->select('b.markid,b.staffid,b.attendance')
                        ->from('sublink a')
                        ->join("internal_marks_{$ver} b", 'a.markid=b.markid AND a.cycle=b.cycle')
                        ->where($conds)
                        ->get()
                        ->row();
                    if ($mark) break;
                }

                if (!$mark) continue;

                $tables = ['attendance_r2021', 'attendance_general', 'attendance_eg', 'attendance_r2018'];
                $hrs = 0;
                foreach ($tables as $tbl) {
                    $this->db->where([
                        'markid' => $mark->markid,
                        'staffid' => $mark->staffid,
                        'cat' => $cat,
                        'cycle' => $cycle,
                        'subject_code' => $sub->subcode
                    ]);
                    $row = $this->db->select('att')->from($tbl)->get()->row();
                    if ($row) {
                        $hrs = $row->att;
                        break;
                    }
                }

                $key = (in_array($type, ['theory', 'ncc', 'vac']))
                    ? 'theory'
                    : (preg_match('/^lit[1-8]$/', $type) ? 'tutorial' : null);

                if (!$key) continue;

                $buckets[$key]['hrs'] += $hrs;
                $buckets[$key]['att'] += $mark->attendance;
            }
        }

        $TCC = array_sum(array_column($buckets, 'hrs'));
        $TCA = array_sum(array_column($buckets, 'att'));
        $pct = $TCC > 0 ? round(($TCA / $TCC) * 100) : 0;

        if ($pct < $threshold) {
            $html .= "<tr>
                <td>{$sno}</td><td>{$st->digital_id}</td><td>{$st->register_no}</td><td>{$st->name}</td>
                <td>{$buckets['theory']['hrs']}</td><td>{$buckets['theory']['att']}</td>
                <td>{$buckets['tutorial']['hrs']}</td><td>{$buckets['tutorial']['att']}</td>
                <td>{$buckets['lab']['hrs']}</td><td>{$buckets['lab']['att']}</td>
                <td>{$buckets['project']['hrs']}</td><td>{$buckets['project']['att']}</td>
                <td>{$TCC}</td><td>{$TCA}</td><td>{$pct}</td>
            </tr>";
            $sno++;
        }
    }

    $html .= '<tfoot>
        <tr>
            <td colspan="15" style="text-align:center;">
                <strong>TC</strong> = Total Theory Classes Conducted ||
                <strong>TA</strong> = Total Theory Classes Attended ||
                <strong>TPC</strong> = Total TCPC Classes Conducted ||
                <strong>TPA</strong> = Total TCPC Classes Attended ||
                <strong>LC</strong> = Total Lab Classes Conducted ||
                <strong>LA</strong> = Total Lab Classes Attended ||
                <strong>PC</strong> = Total Project Work Classes Conducted ||
                <strong>PA</strong> = Total Project Work Classes Attended ||
                <strong>TCC</strong> = Total Number of Classes Conducted ||
                <strong>TCA</strong> = Total Number of Classes Attended
            </td>
        </tr>
    </tfoot></tbody></table>';

    return ['result' => true, 'table' => $html];
}*/
public function attendance_report($cycle, $branch, $batch, $section, $catCount, $sem, $threshold)
{
    $regTable = ($batch >= 2021)
        ? 'student_course_registration_r2021'
        : 'student_course_registration';

    $this->db->distinct();
    $this->db->select("s.digital_id, s.register_no, s.name, s.regulation, s.year_of_joining, s.section, s.program");
    $this->db->from('student s')
        ->join("$regTable cr", 's.register_no = cr.register_no')
        ->where('s.status <>', 'discontinued')
        ->where([
            's.year_of_joining' => $batch,
            'cr.semester' => $sem,
            'cr.registration_date' => $cycle,
            's.program' => $branch
        ]);

    if ($section !== 'all' && $section !== null) {
        $this->db->where('s.section', $section);
    }

    $this->db->group_by('s.register_no');
    $this->db->order_by('s.register_no', 'ASC');
    $students = $this->db->get()->result();

    if (empty($students)) {
        return [
            'result' => false,
            'table' => '<p>No students found for these criteria.</p>'
        ];
    }

    $this->db->distinct();
    $this->db->select('cr.subject_code AS subcode, sub.type');
    $this->db->from("$regTable cr")
        ->join('subject sub', 'cr.subject_code = sub.subject_code')
        ->join('student s', 's.register_no = cr.register_no')
        ->where([
            's.year_of_joining' => $batch,
            'cr.semester' => $sem,
            's.program' => $branch
        ]);

    if ($section !== 'all' && $section !== null) {
        $this->db->where('s.section', $section);
    }

    $this->db->order_by('cr.subject_code');
    $subjects = $this->db->get()->result();

    $html = '<table class="table table-bordered">
        <thead>
            <tr>
                <th style="background-color:#FFCDD2;">Sl.No.</th>
                <th style="background-color:#F8BBD0;">Digital ID</th>
                <th style="background-color:#E1BEE7;">Register No</th>
                <th style="background-color:#D1C4E9;">Name</th>
                <th style="background-color:#BBDEFB;">TC</th>
                <th style="background-color:#BBDEFB;">TA</th>
                <th style="background-color:#C8E6C9;">TPC</th>
                <th style="background-color:#C8E6C9;">TPA</th>
                <th style="background-color:#FFF9C4;">LC</th>
                <th style="background-color:#FFF9C4;">LA</th>
                <th style="background-color:#FFECB3;">PC</th>
                <th style="background-color:#FFECB3;">PA</th>
                <th style="background-color:#B0BEC5;">TCC</th>
                <th style="background-color:#CFD8DC;">TCA</th>
                <th style="background-color:#F0F4C3;">Percentage of Attendance</th>
            </tr>
        </thead><tbody>';

    $get_att = function ($tbl, $conds) {
        $row = $this->db->select('att')->from($tbl)->where($conds)->get()->row();
        return $row->att ?? 0;
    };

    $sno = 1;
    foreach ($students as $st) {
        $buckets = [
            'theory' => ['hrs' => 0, 'att' => 0],
            'tutorial' => ['hrs' => 0, 'att' => 0],
            'lab' => ['hrs' => 0, 'att' => 0],
            'project' => ['hrs' => 0, 'att' => 0],
        ];

        foreach ($subjects as $sub) {
            $type = $sub->type;

            if (($type === 'lab' || $type === 'project') && $catCount == 5) {
                $mark = $this->db->select('b.markid, b.staffid, b.attendance')
                    ->from('sublink a')
                    ->join("internal_marks_lab b", 'a.markid = b.markid AND a.cycle = b.cycle')
                    ->where([
                        'a.subcode' => $sub->subcode,
                        'a.regulation' => $st->regulation,
                        'a.batch' => $st->year_of_joining,
                        'a.program' => $st->program,
                        'a.sem' => $sem,
                        'a.cycle' => $cycle,
                        'b.register_no' => $st->register_no
                    ])
                    ->get()
                    ->row();

                if ($mark) {
                    $hrs = $get_att("attendance_lab", [
                        'markid' => $mark->markid,
                        'staffid' => $mark->staffid,
                        'cycle' => $cycle
                    ]);
                    $buckets[$type]['hrs'] += $hrs;
                    $buckets[$type]['att'] += $mark->attendance;
                }
                continue;
            }

            $catList = range(1, $catCount);
            foreach ($catList as $cat) {
                $conds = [
                    'a.subcode' => $sub->subcode,
                    'a.regulation' => $st->regulation,
                    'a.batch' => $st->year_of_joining,
                    'a.program' => $st->program,
                    'a.sem' => $sem,
                    'a.cycle' => $cycle,
                    'b.register_no' => $st->register_no,
                    'b.cat' => $cat
                ];
                if ($section !== 'all' && $section !== null) {
                    $conds['a.section'] = $st->section;
                }

                $mark = null;
                // Updated to include r2025 in the search order
                foreach (['r2025', 'r2021', 'general', 'r2018', 'eg'] as $ver) {
                    $mark = $this->db->select('b.markid,b.staffid,b.attendance')
                        ->from('sublink a')
                        ->join("internal_marks_{$ver} b", 'a.markid=b.markid AND a.cycle=b.cycle')
                        ->where($conds)
                        ->get()
                        ->row();
                    if ($mark) break;
                }

                if (!$mark) continue;

                // Updated to include attendance_r2025 in the search order
                $tables = ['attendance_r2025', 'attendance_r2021', 'attendance_general', 'attendance_eg', 'attendance_r2018'];
                $hrs = 0;
                foreach ($tables as $tbl) {
                    $this->db->where([
                        'markid' => $mark->markid,
                        'staffid' => $mark->staffid,
                        'cat' => $cat,
                        'cycle' => $cycle,
                        'subject_code' => $sub->subcode
                    ]);
                    $row = $this->db->select('att')->from($tbl)->get()->row();
                    if ($row) {
                        $hrs = $row->att;
                        break;
                    }
                }

                $key = (in_array($type, ['theory', 'ncc', 'vac']))
                    ? 'theory'
                    : (preg_match('/^lit[1-8]$/', $type) ? 'tutorial' : null);

                if (!$key) continue;

                $buckets[$key]['hrs'] += $hrs;
                $buckets[$key]['att'] += $mark->attendance;
            }
        }

        $TCC = array_sum(array_column($buckets, 'hrs'));
        $TCA = array_sum(array_column($buckets, 'att'));
        $pct = $TCC > 0 ? round(($TCA / $TCC) * 100) : 0;

        if ($pct < $threshold) {
            $html .= "<tr>
                <td>{$sno}</td><td>{$st->digital_id}</td><td>{$st->register_no}</td><td>{$st->name}</td>
                <td>{$buckets['theory']['hrs']}</td><td>{$buckets['theory']['att']}</td>
                <td>{$buckets['tutorial']['hrs']}</td><td>{$buckets['tutorial']['att']}</td>
                <td>{$buckets['lab']['hrs']}</td><td>{$buckets['lab']['att']}</td>
                <td>{$buckets['project']['hrs']}</td><td>{$buckets['project']['att']}</td>
                <td>{$TCC}</td><td>{$TCA}</td><td>{$pct}</td>
            </tr>";
            $sno++;
        }
    }

    $html .= '<tfoot>
        <tr>
            <td colspan="15" style="text-align:center;">
                <strong>TC</strong> = Total Theory Classes Conducted ||
                <strong>TA</strong> = Total Theory Classes Attended ||
                <strong>TPC</strong> = Total TCPC Classes Conducted ||
                <strong>TPA</strong> = Total TCPC Classes Attended ||
                <strong>LC</strong> = Total Lab Classes Conducted ||
                <strong>LA</strong> = Total Lab Classes Attended ||
                <strong>PC</strong> = Total Project Work Classes Conducted ||
                <strong>PA</strong> = Total Project Work Classes Attended ||
                <strong>TCC</strong> = Total Number of Classes Conducted ||
                <strong>TCA</strong> = Total Number of Classes Attended
            </td>
        </tr>
    </tfoot></tbody></table>';

    return ['result' => true, 'table' => $html];
}



public function attendance_report_coursewise($cycle, $branch, $batch, $section,$catvalue,$sem,$attn)
 {
        $ccode=3122;
        $msg = '';
        if ($batch >=2021)
        {
              if($sem==1)
              {

                    if($section == 'all')
                    {
                            $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                            $this->db->where('a.status <>','discontinued');
                            $this->db->where($data);
                            $this->db->order_by('a.digital_id');
                            $query=$this->db->get();

			                if($query->num_rows() ==0)
                            {
			                    $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                $this->db->where('a.status <>','discontinued');
                                $this->db->where($data);
                                $this->db->order_by('a.register_no');
                                $query=$this->db->get();
			                }

                            $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
                            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('subject c', 'b.subject_code=c.subject_code');
                            $this->db->where('a.status <>','discontinued');
                            $this->db->where($data2);
                            $this->db->where_not_in('c.type', array('lab'));
                            $this->db->order_by('b.subject_code');
                            $query22=$this->db->get();

		                    if($query22->num_rows() ==0)
                            {
			                    $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
                                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                                $this->db->where('a.status <>','discontinued');
                                $this->db->where($data2);
                                $this->db->where_not_in('c.type', array('lab'));
                                $this->db->order_by('b.subject_code');
                                $query22=$this->db->get();
		                    }
                    }else
                    {
                            $data=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                            $this->db->where('a.status <>','discontinued');
                            $this->db->where($data);
                            $this->db->order_by('a.digital_id');
                            $query=$this->db->get();

			                if($query->num_rows() ==0)
                            {
			                    $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                $this->db->where('a.status <>','discontinued');
                                $this->db->where($data);
                                $this->db->order_by('a.register_no');
                                $query=$this->db->get();
			                }

                            $data2=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem);
                            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('subject c', 'b.subject_code=c.subject_code');
                            $this->db->where('a.status <>','discontinued');
                            $this->db->where($data2);
                            $this->db->where_not_in('c.type', array('lab'));
                            $this->db->order_by('b.subject_code');
                            $query22=$this->db->get();

		                    if($query22->num_rows() ==0)
                            {
			                    $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
                                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                                $this->db->where('a.status <>','discontinued');
                                $this->db->where($data2);
                                $this->db->where_not_in('c.type', array('lab'));
                                $this->db->order_by('b.subject_code');
                                $query22=$this->db->get();
		                    }
                    }
              }else
              {
                  if($section == 'all')
                  {
                     $regno=$ccode.substr($batch, -2).$branch;

                     $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);

                     $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data);
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->order_by('b.register_no');
                     $query=$this->db->get();

			         if($query->num_rows() ==0)
                     {
		                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->order_by('b.register_no');
                        $query=$this->db->get();
			         }

                     $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);

                     $this->db->select('distinct(b.subject_code) as subcode,c.type');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('subject c', 'b.subject_code=c.subject_code');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data2);
                     $this->db->where_not_in('c.type', array('lab'));
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->order_by('b.subject_code');
                     $query22=$this->db->get();
			         if($query22->num_rows() ==0)
                     {
			            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('subject c', 'b.subject_code=c.subject_code');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data2);
                        $this->db->where_not_in('c.type', array('lab'));
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->order_by('b.subject_code');
                        $query22=$this->db->get();
			         }
                  }else {
                     $regno=$ccode.substr($batch, -2).$branch;
                     if($section==null){
                        $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                     }else{
                        $data=array('a.year_of_joining'=>$batch,'a.section'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                     }

                     $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data);
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->order_by('b.register_no');
                     $query=$this->db->get();

			         if($query->num_rows() ==0)
                     {
		                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->order_by('b.register_no');
                        $query=$this->db->get();
			         }

                     if($section==null){
                     $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                     }else{
                     $data2=array('a.year_of_joining'=>$batch,'a.section'=>$section, 'b.semester'=>$sem);
                     }

                     $this->db->select('distinct(b.subject_code) as subcode,c.type');
                     $this->db->from('student a');
                     $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                     $this->db->join('subject c', 'b.subject_code=c.subject_code');
                     $this->db->where('a.status <>','discontinued');
                     $this->db->where($data2);
                     $this->db->where_not_in('c.type', array('lab'));
                     $this->db->where("a.register_no like '%".$regno."%'");
                     $this->db->order_by('b.subject_code');
                     $query22=$this->db->get();
			         if($query22->num_rows() ==0)
                     {
			            $this->db->select('distinct(b.subject_code) as subcode,c.type');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('subject c', 'b.subject_code=c.subject_code');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($data2);
                        $this->db->where_not_in('c.type', array('lab'));
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->order_by('b.subject_code');
                        $query22=$this->db->get();
			         }
                  }
              }
        } else
        {
            if($section == 'all'){
                $regno=substr($batch, -2).$branch;

                $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);

                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data);
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->order_by('b.register_no');
                $query=$this->db->get();


                $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);

                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data2);
                $this->db->where_not_in('c.type', array('lab'));
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->order_by('b.subject_code');
                $query22=$this->db->get();
            } else {
                $regno=substr($batch, -2).$branch;
                if($section==null){
                  $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                }else{
                  $data=array('a.year_of_joining'=>$batch,'a.section'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                }

                $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data);
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->order_by('b.register_no');
                $query=$this->db->get();

                if($section==null){
                  $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                }else{
                  $data2=array('a.year_of_joining'=>$batch,'a.section'=>$section, 'b.semester'=>$sem);
                }

                $this->db->select('distinct(b.subject_code) as subcode,c.type');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('subject c', 'b.subject_code=c.subject_code');
                $this->db->where('a.status <>','discontinued');
                $this->db->where($data2);
                $this->db->where_not_in('c.type', array('lab'));
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->order_by('b.subject_code');
                $query22=$this->db->get();
            }
        }

        $table='';
        if ($query->num_rows() > 0)
        {
            $sno=1;

            if(!isset($_SESSION))   {
                session_start();
            }


            $subjects=array();
            $subject_count=$query22->num_rows();
            $colspan=$subject_count*2;
            if ($subject_count >0) {
                foreach ($query22->result() as $row22) {
                    $subjects[]=$row22->subcode;
                }
            }

            $td='';

            for ($i=0; $i<$subject_count; $i++) {
                $td.='<td class="cell-51">'.$subjects[$i].'</td>';
            }
            $table = '<table>
                <thead class="cthead">
                <tr>
                    <td  class="cell-27" rowspan=2>Sl.No.</td>
                    <td  class="cell-27" rowspan=2>Digital ID</td>
                    <td  class="cell-27" rowspan=2>Register No</td>
                    <td  class="cell-27" rowspan=2>Student Name</td>
                    <td  class="cell-27" colspan=5>Subject Wise Details</td>
                    <td  class="cell-27" colspan=2 style="width:5px;">Course Wise Percentage</td>
                    <td  style="display:none;" class="cell-27" rowspan=2>cycle</td>
                </tr>
                <tr>
                    <td  class="cell-27" >Subject Code</td>
                    <td  class="cell-27" >Credit</td>
                    <td  class="cell-27" style="width:100px;" >Number of Classes Required as per curriculum </td>
                    <td  class="cell-27" style="width:100px;" >Number of Classes Conducted </td>
                    <td  class="cell-27" style="width:100px;">Number of Classes Attended</td>
                    <td  class="cell-27" >As per existing</td>
                    <td  class="cell-27" >As per curriculum</td>

                </tr>
                </thead>';
            $table .= '<tbody>';

            foreach ($query->result() as $row)
            {
                  if($catvalue==5)
                  {
                        $attended_hr=0;
                        $total_hours=0;

                        $attended_hr_l=0;
                        $total_hours_l=0;

                        $attendancesum = 0;

                        $subarrayl = array();

                        for ($cat=1;$cat<=$catvalue; $cat++)
                        {
                            for ($i=0; $i<$subject_count; $i++)
                            {
                                    if($section==null || $section=='' || $section=='all'){
                                        $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }else
                                    {
                                      $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }
                                    $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                    $this->db->from('sublink a');
                                    $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                    $this->db->where($cdata);
                                    $query4=$this->db->get();

                                    if ($query4->num_rows() == 0)
                                    {
                                        $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                        $this->db->from('sublink a');
                                        $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                                        $this->db->where($cdata);
                                        $query4=$this->db->get();

                                        if ($query4->num_rows() == 0)
                                        {
                                              $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                              $this->db->from('sublink a');
                                              $this->db->join("internal_marks_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                              $this->db->where($cdata);
                                              $query4=$this->db->get();

                                              if ($query4->num_rows() == 0)
                                              {
                                                    $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                                    $this->db->from('sublink a');
                                                    $this->db->join("internal_marks_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                                                    $this->db->where($cdata);
                                                    $query4=$this->db->get();
                                              }
                                        }
                                    }
                                    if ($query4->num_rows() > 0)
                                    {
                                            $row4=$query4->row();
                                            $attended_hr = $attended_hr + $row4->attendance;

                                            $this->db->select("att");
                                            $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                            $query5=$this->db->get('attendance_r2021');

                                            if ($query5->num_rows()==0)
                                            {
                                                  $this->db->select("att");
                                                  $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                  $query5=$this->db->get('attendance_general');

                                                  if ($query5->num_rows()==0)
                                                  {
                                                        $this->db->select("att");
                                                        $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                        $query5=$this->db->get('attendance_r2018');

                                                        if($query5->num_rows()==0)
                                                        {
                                                              $this->db->select("att");
                                                              $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                              $query5=$this->db->get('attendance_eg');
                                                        }
                                                  }
                                            }

                                            if ($query5->num_rows()>0)
                                            {
                                                $row5=$query5->row();
                                                $total_hours=$total_hours + $row5->att;
                                            }

                                            $data = array('register_no' => $row->register_no, 'cat' => $cat,'subjname' => $row4->subcode, 'attn' => $row4->attendance, 'total' => $row5->att);
                                            array_push($subarrayl,$data);
                                    }
                            }
                        }

                        $total_hours_l = $total_hours;
                        $attended_hr_l = $attended_hr;

                        $attl = 0;
                        $attlt = 0;
                        $subj_nomark=array();

					    $regno=substr($batch, -2).$branch;
                        if($section==null || $section=='all'){
                          $datal=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                        }else{
                          $datal=array('a.year_of_joining'=>$batch,'a.section'=>$section, 'b.semester'=>$sem);
                        }

                        $this->db->select('distinct(b.subject_code) as subcode,c.type');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('subject c', 'b.subject_code=c.subject_code');
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where($datal);
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->where('c.type', 'lab');
                        $this->db->order_by('b.subject_code');
                        $query2l=$this->db->get();

                        $subjectl=array();
                        $subject_countl=$query2l->num_rows();

                        if ($subject_countl >0) {
                            foreach ($query2l->result() as $row2l) {
                                $subjectl[]=$row2l->subcode;
                            }
                        }

                        for ($j=0; $j<$subject_countl; $j++)
                        {
                            if($section==null || $section=='' || $section=='all'){
                                $ldata=array('a.subcode'=>$subjectl[$j],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                            }else
                            {
                                $ldata=array('a.subcode'=>$subjectl[$j],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                            }

                            $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                            $this->db->from('sublink a');
                            $this->db->join("internal_marks_lab b", 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where($ldata);
                            $queryl=$this->db->get();

                            if ($queryl->num_rows()==0)
                            {

                              array_push($subj_nomark,$subjectl[$j]);

                            } else{

                                    $rowl = $queryl->row();



                                    $this->db->select("att");
                                    $this->db->where(array('markid'=>$rowl->markid,'staffid'=>$rowl->staffid,'cycle'=>$cycle));
                                    $querylt=$this->db->get('attendance_lab');
                                    $rowlt = $querylt->row();

                                    $attl = $attl + $rowl->attendance;
                                    $attlt = $attlt + $rowlt->att;

                                    $data = array('subjname' => $rowl->subcode, 'attn' => $rowl->attendance, 'total' => $rowlt->att);
                                    array_push($subarrayl,$data);
                            }
                        }

                        if(count($subj_nomark) > 0)
                        {
                            $msg = 'Marks doesnot exist for ';
                            for($i=0;$i<count($subj_nomark);$i++)
                            {

                                $msg.=$subj_nomark[$i].',';
                            }
                        }

                        $attended_hr_l = $attended_hr_l + $attl;
                        $total_hours_l = $total_hours_l + $attlt;


                        $subnamel = array_unique($subarrayl,SORT_REGULAR);
                        $newarrayl = array();
                        foreach($subnamel as $ar)
                        {
                            foreach($ar as $k => $v)
                            {
                                if(array_key_exists($v, $newarrayl)){
                                    $newarrayl[$v]['attn'] = $newarrayl[$v]['attn'] + $ar['attn'];
                                     $newarrayl[$v]['total'] = $newarrayl[$v]['total'] + $ar['total'];
                                }
                                else if($k == 'subjname')
                                    $newarrayl[$v] = $ar;
                            }
                        }

                        foreach($newarrayl as $rows) {
                            $actual_class_required=0;
                                    if((round((($rows['attn']/$rows['total'])*100))) < $attn)
                                    {
                                            $this->db->select("type,credits");
                                            $this->db->where('subject_code',$rows['subjname']);
                                            $querycredit=$this->db->get('subject');
                                            $rowcr = $querycredit->row();
											//echo $this->db->last_query();

                                            /*if($rowcr->type == 'theory')
                                            {
                                                $class_required = $rowcr->credits * 15;
                                            }else if($rowcr->type == 'lab')
                                            {
                                                $class_required = $rowcr->credits * 30;
                                            }else if($rowcr->type == 'lit1' || $rowcr->type == 'lit2' || $rowcr->type == 'lit3' || $rowcr->type == 'lit4' || $rowcr->type == 'lit5'|| $rowcr->type == 'lit6' || $rowcr->type == 'lit7' ||$rowcr->type == 'tcpc')
                                            {
                                                $class_required = $rows['total'];
                                            }*/

											if($rowcr->type == 'theory')
                                            {
                                                $class_required = $rowcr->credits * 15;
                                            }else if($rowcr->type == 'lab')
                                            {
                                                $class_required = $rowcr->credits * 30;
                                            }else
											{
                                                $class_required = $rows['total'];
                                            }

                                            if($class_required < $rows['total'])
                                            {
                                                $actual_class_required = $class_required;
                                            }else{
                                                $actual_class_required = $rows['total'];
                                            }

                                            $table.='<tr>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$sno++.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->digital_id.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->register_no.'</td>';
                                            $table.='<td  class="text-left"  style="color:red;" ">'.$row->name.'</td>';


                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['subjname'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rowcr->credits.'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$class_required.'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['total'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['attn'].'</td>';
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round((($rows['attn']/$rows['total'])*100)).'</td>';
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round(($rows['attn']/$actual_class_required)*100).'</td>';

                                            $table.='<td  style="color:red;display:none;">'.$cycle.'</td></tr>';

                                    }
                         }
                  }
                  else
                  {
                         $subarray = array();
                         $subname = array();
                         $attarray=array();
                         $subattn = array();
                         $totarray = array();
                         $totattn = array();

                         $attended_hr=0;
                         $total_hours=0;

                         for ($cat=1;$cat<=$catvalue; $cat++)
                         {
                            for ($i=0; $i<$subject_count; $i++)
                            {
                                    if($section==null || $section==''  || $section=='all'){
                                        $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }else
                                    {
                                      $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                                    }
                                    $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                    $this->db->from('sublink a');
                                    $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                    $this->db->where($cdata);
                                    $query4=$this->db->get();

                                    if ($query4->num_rows() == 0)
                                    {
                                        $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                        $this->db->from('sublink a');
                                        $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                                        $this->db->where($cdata);
                                        $query4=$this->db->get();

                                        if ($query4->num_rows() == 0)
                                        {
                                              $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                              $this->db->from('sublink a');
                                              $this->db->join("internal_marks_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                              $this->db->where($cdata);
                                              $query4=$this->db->get();

                                              if ($query4->num_rows() == 0)
                                              {
                                                    $this->db->select("a.subcode,b.markid,b.staffid,b.gtotal,b.attper,b.attendance");
                                                    $this->db->from('sublink a');
                                                    $this->db->join("internal_marks_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                                                    $this->db->where($cdata);
                                                    $query4=$this->db->get();
                                              }
                                        }
                                    }

                                    if ($query4->num_rows() > 0)
                                    {
                                            $row4=$query4->row();
                                            $attended_hr = $attended_hr + $row4->attendance;

                                            $this->db->select("att");
                                            $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                            $query5=$this->db->get('attendance_r2021');

                                            if ($query5->num_rows()==0)
                                            {
                                                  $this->db->select("att");
                                                  $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                  $query5=$this->db->get('attendance_general');

                                                  if ($query5->num_rows()==0)
                                                  {
                                                        $this->db->select("att");
                                                        $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                        $query5=$this->db->get('attendance_r2018');

                                                        if($query5->num_rows()==0)
                                                        {
                                                              $this->db->select("att");
                                                              $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                                              $query5=$this->db->get('attendance_eg');
                                                        }
                                                  }
                                            }

                                            if ($query5->num_rows()>0)
                                            {
                                                $row5=$query5->row();
                                                $total_hours=$total_hours + $row5->att;
                                            }

                                            $data = array('subjname' => $row4->subcode, 'attn' => $row4->attendance, 'total' => $row5->att);
                                            array_push($subarray,$data);
                                    }
                            }
                         }

                         $subname = array_unique($subarray,SORT_REGULAR);
                         $newarray = array();
                         foreach($subname as $ar)
                         {
                            foreach($ar as $k => $v)
                            {
                                if(array_key_exists($v,$newarray)){
                                    $newarray[$v]['attn']  = $newarray[$v]['attn'] + $ar['attn'];
                                    $newarray[$v]['total'] = $newarray[$v]['total'] + $ar['total'];
                                }
                                else if($k == 'subjname')
                                    $newarray[$v] = $ar;
                            }
                         }
                         $subcount=count($newarray);

                         foreach($newarray as $rows) {
                                    $class_required =0;
                                    if((round((($rows['attn']/$rows['total'])*100))) < $attn)
                                    {
                                            $this->db->select("type,credits");
                                            $this->db->where('subject_code',$rows['subjname']);
                                            $querycredit=$this->db->get('subject');
                                            $rowcr = $querycredit->row();

                                            if($rowcr->type == 'theory')
                                            {
                                                $class_required = $rowcr->credits * 15;
                                            }else if($rowcr->type == 'lab')
                                            {
                                                $class_required = $rowcr->credits * 30;
                                            }else if($rowcr->type == 'lit1' || $rowcr->type == 'lit2' || $rowcr->type == 'lit3' ||$rowcr->type == 'lit4'||$rowcr->type == 'lit5' || $rowcr->type == 'lit6' || $rowcr->type == 'lit7' || $rowcr->type == 'tcpc')
                                            {
                                                $class_required = $rows['total'];
                                            }

                                            $table.='<tr>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$sno++.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->digital_id.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->register_no.'</td>';
                                            $table.='<td  class="text-left"   style="color:red;" ">'.$row->name.'</td>';

                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['subjname'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rowcr->credits.'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$class_required.'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['total'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['attn'].'</td>';
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round((($rows['attn']/$rows['total'])*100)).'</td>';
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round(($rows['attn']/$rows['total'])*100).'</td>';

                                            $table.='<td  style="color:red;display:none;">'.$cycle.'</td></tr>';
                                    }
                         }
                  }

                  for($i=0;$i<$sno;$i++)
                  {
                        $progress =round(($i/$sno) * 100);
                        $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
                        sleep(0);
                        $this->db->update('progress_second');
                        session_write_close();
                  }
            }
            $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
            $this->db->update('progress_second');


            $branchinfo=$this->GMS->get_branch_info($branch);
            $session=date('F Y', strtotime($cycle));
            $table.='<br><br><tfoot>
                <tr>
                <button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport">Export To Excel</button>
                </tr>
            </tfoot>';
            $table.='</table>';
            return array('result'=>true,'msg'=>$msg,'table'=>$table);
        }else{
            return array('result'=>false,'msg'=>$msg,'table'=>'');
        }
    }


}
