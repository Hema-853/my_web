<?php

class Admin_model_second extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Student_model', 'SM');
        $this->load->model('General_model_second', 'GMS');
        $this->load->model('Auth_model', 'AU');
    }
   



 /*public function attendance_report_coursewise($cycle, $branch, $batch, $section,$catvalue,$sem,$attn)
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
                    <td  class="cell-27" colspan=3>Subject Wise Details</td>
                    <td  class="cell-27" rowspan=2 style="width:5px;">Course Wise Percentage</td>
                    <td  style="display:none;" class="cell-27" rowspan=2>cycle</td>
                </tr>
                <tr>
                    <td  class="cell-27" >Subject Code</td>
                    <td  class="cell-27" style="width:100px;" >Number of Classes Conducted </td>
                    <td  class="cell-27" style="width:100px;">Number of Classes Attended</td>
                    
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
                        if(count($subj_nomark)>0)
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

                         $subcountl=count($newarrayl);
          
                        foreach($newarrayl as $rows) {
                                    if((round((($rows['attn']/$rows['total'])*100))) < $attn)
                                    {
                                            $table.='<tr>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$sno++.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->digital_id.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->register_no.'</td>';
                                            $table.='<td  class="text-left"  style="color:red;" ">'.$row->name.'</td>';   

                                    
                                           
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['subjname'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['total'].'</td>';  
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['attn'].'</td>';  
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round((($rows['attn']/$rows['total'])*100)).'</td>';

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
                                    if((round((($rows['attn']/$rows['total'])*100))) < $attn)
                                    {
                                            $table.='<tr>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$sno++.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->digital_id.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->register_no.'</td>';
                                            $table.='<td  class="text-left"  style="color:red;" ">'.$row->name.'</td>';   

                                    
                                           
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['subjname'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['total'].'</td>';  
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['attn'].'</td>';  
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round((($rows['attn']/$rows['total'])*100)).'</td>';

                                            $table.='<td  style="color:red;display:none;">'.$cycle.'</td></tr>';
                                          
                                    }      
                         }
                  }
            }

            
                       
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
    }*/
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
                    <td  class="cell-27" colspan=3>Subject Wise Details</td>
                    <td  class="cell-27" rowspan=2 style="width:5px;">Course Wise Percentage</td>
                    <td  style="display:none;" class="cell-27" rowspan=2>cycle</td>
                </tr>
                <tr>
                    <td  class="cell-27" >Subject Code</td>
                    <td  class="cell-27" style="width:100px;" >Number of Classes Conducted </td>
                    <td  class="cell-27" style="width:100px;">Number of Classes Attended</td>
                    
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
                                        $this->db->join("internal_marks_r2025 b", 'a.markid=b.markid and a.cycle=b.cycle');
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
                                                  $query5=$this->db->get('attendance_r2025');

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
                        if(count($subj_nomark)>0)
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

                         $subcountl=count($newarrayl);
          
                        foreach($newarrayl as $rows) {
                                    if((round((($rows['attn']/$rows['total'])*100))) < $attn)
                                    {
                                            $table.='<tr>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$sno++.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->digital_id.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->register_no.'</td>';
                                            $table.='<td  class="text-left"  style="color:red;" ">'.$row->name.'</td>';   

                                    
                                           
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['subjname'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['total'].'</td>';  
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['attn'].'</td>';  
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round((($rows['attn']/$rows['total'])*100)).'</td>';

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
                                        $this->db->join("internal_marks_r2025 b", 'a.markid=b.markid and a.cycle=b.cycle');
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
                                                  $query5=$this->db->get('attendance_r2025');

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
                                    if((round((($rows['attn']/$rows['total'])*100))) < $attn)
                                    {
                                            $table.='<tr>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$sno++.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->digital_id.'</td>';
                                            $table.='<td  class="text-center" style="color:red;" ">'.$row->register_no.'</td>';
                                            $table.='<td  class="text-left"  style="color:red;" ">'.$row->name.'</td>';   

                                    
                                           
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['subjname'].'</td>';
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['total'].'</td>';  
                                            $table.='<td  class="text-center"  style="color:red;">'.$rows['attn'].'</td>';  
                                            $table.='<td  class="text-center"  style="background-color: #d4f3e8; color:red;">'.round((($rows['attn']/$rows['total'])*100)).'</td>';

                                            $table.='<td  style="color:red;display:none;">'.$cycle.'</td></tr>';
                                          
                                    }      
                         }
                  }
            }

            
                       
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


     /* public function esem_mark_upload($register_no,$subcode,$internal,$grade,$ese,$cycle){

    $data=array('register_no'=>$register_no,'subcode'=>$subcode,'internal_mark'=>$internal,'grade'=>$grade,'ese_mark'=>$ese,'cycle'=>$cycle);

    $this->db->select("*");
    $this->db->where($data);
    $query=$this->db->get('esem_final_grade');
    if ($query->num_rows() >0) {
        return array('result'=>true,'status'=>2);
    } else {
        $this->db->insert('esem_final_grade', $data);
        return array('result'=>true,'status'=>1);
    }
} */



    public function esem_mark_upload($register_no,$subcode,$internal,$grade,$ese,$cycle)
    {

        $data=array('register_no'=>$register_no,'subcode'=>$subcode,'internal_mark'=>$internal,'grade'=>$grade,'ese_mark'=>$ese,'cycle'=>$cycle);

        $this->db->select("*");
        $this->db->where($data);
        $query=$this->db->get('esem_final_grade');
        if ($query->num_rows() >0) {
            return array('result'=>true,'status'=>2);
        } else {
            $this->db->insert('esem_final_grade', $data);
            return array('result'=>true,'status'=>1);
        }
    }
    public function esem_mark_assesment_upload($register_no,$subcode,$regulation,$A1,$A2,$A3,$A4,$A5,$A6,$A7,$A8,$A9,$A10,$B11A,$B11B,$B12A,$B12B,$B13A,$B13B,$B14A,$B14B,$B15A,$B15B,$C16A,$C16B,$C17A,$C17B,$C18A,$C18B,$C19A,$C19B,$C20A,$C20B,$C21A,$C21B,$C22A,$C22B,$C23A,$C23B,$C24A,$C24B,$C25A,$C25B,$gtotal,$B6A,$B6B,$B7A,$B7B,$B8A,$B8B,$B9A,$B9B,$B10A,$B10B,$C11A,$C11B,$C12A,$C12B,$C13A,$C13B,$C14A,$C14B,$C15A,$C15B,$cycle)
    { 
        if($A1 == '')$A1 = NULL;
        if($A2 == '')$A2 = NULL;
        if($A3 == '')$A3 = NULL;
        if($A4 == '')$A4 = NULL;
        if($A5 == '')$A5 = NULL;
        if($A6 == '')$A6 = NULL;
        if($A7 == '')$A7 = NULL;
        if($A8 == '')$A8 = NULL;
        if($A9 == '')$A9 = NULL;
        if($A10 == '')$A10 = NULL;
        if($B11A == '')$B11A = NULL;
        if($B11B == '')$B11B = NULL;
        if($B12A == '')$B12A = NULL;
        if($B12B == '')$B12B = NULL;
        if($B13A == '')$B13A = NULL;
        if($B13B == '')$B13B = NULL;
        if($B14A == '')$B14A = NULL;
        if($B14B == '')$B14B = NULL;
        if($B15A == '')$B15A = NULL;
        if($B15B == '')$B15B = NULL;
        if($C16A == '')$C16A = NULL;
        if($C16B == '')$C16B = NULL;
        if($C17A == '')$C17A = NULL;
        if($C17B == '')$C17B = NULL;
        if($C18A == '')$C18A = NULL;
        if($C18B == '')$C18B = NULL;
        if($C19A == '')$C19A = NULL;
        if($C19B == '')$C19B = NULL;
        if($C20A == '')$C20A = NULL;
        if($C20B == '')$C20B = NULL;
        if($C21A == '')$C21A = NULL;
        if($C21B == '')$C21B = NULL;
        if($C22A == '')$C22A = NULL;
        if($C22B == '')$C22B = NULL;
        if($C23A == '')$C23A = NULL;
        if($C23B == '')$C23B = NULL;
        if($C24A == '')$C24A = NULL;
        if($C24B == '')$C24B = NULL;
        if($C25A == '')$C25A = NULL;
        if($C25B == '')$C25B = NULL;
        if($gtotal == '')$gtotal = NULL;
        if($B6A == '')$B6A = NULL;
        if($B6B == '')$B6B = NULL;
        if($B7A == '')$B7A = NULL;
        if($B7B == '')$B7B = NULL;
        if($B8A == '')$B8A = NULL;
        if($B8B == '')$B8B = NULL;
        if($B9A == '')$B9A = NULL;
        if($B9B == '')$B9B = NULL;
        if($B10A == '')$B10A = NULL;
        if($B10B == '')$B10B = NULL;
        if($C11A == '')$C11A = NULL;
        if($C11B == '')$C11B = NULL;
        if($C12A == '')$C12A = NULL;
        if($C12B == '')$C12B = NULL;
        if($C13A == '')$C13A = NULL;
        if($C13B == '')$C13B = NULL;
        if($C14A == '')$C14A = NULL;
        if($C14B == '')$C14B = NULL;
        if($C15A == '')$C15A = NULL;
        if($C15B == '')$C15B = NULL;  

        if($regulation == 2018){
                $data=array('register_no'=>$register_no,'subcode'=>$subcode,'A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'A5'=>$A5,'A6'=>$A6,'A7'=>$A7,'A8'=>$A8,'A9'=>$A9,'A10'=>$A10,'B11A'=>$B11A,'B11B'=>$B11B,'B12A'=>$B12A,'B12B'=>$B12B,'B13A'=>$B13A,'B13B'=>$B13B,'B14A'=>$B14A,'B14B'=>$B14B,'B15A'=>$B15A,'B15B'=>$B15B,'C16A'=>$C16A,'C16B'=>$C16B,'C17A'=>$C17A,'C17B'=>$C17B,'C18A'=>$C18A,'C18B'=>$C18B,'C19A'=>$C19A,'C19B'=>$C19B,'C20A'=>$C20A,'C20B'=>$C20B,'C21A'=>$C21A,'C21B'=>$C21B,'C22A'=>$C22A,'C22B'=>$C22B,'C23A'=>$C23A,'C23B'=>$C23B,'C24A'=>$C24A,'C24B'=>$C24B,'C25A'=>$C25A,'C25B'=>$C25B,'gtotal'=>$gtotal,'cycle'=>$cycle);
           
                $this->db->select("*");
                $this->db->where($data);
                $query=$this->db->get('esem_marks_r2018');
                if ($query->num_rows() >0) {
                    return array('result'=>true,'status'=>2);
                } else {
                    $this->db->insert('esem_marks_r2018', $data);
                    return array('result'=>true,'status'=>1);
                }
        }else if($regulation >= 2021)
        {

                $data=array('register_no'=>$register_no,'subcode'=>$subcode,'A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'A5'=>$A5,'B6A'=>$B6A,'B6B'=>$B6B,'B7A'=>$B7A,'B7B'=>$B7B,'B8A'=>$B8A,'B8B'=>$B8B,'B9A'=>$B9A,'B9B'=>$B9B,'B10A'=>$B10A,'B10B'=>$B10B,'C11A'=>$C11A,'C11B'=>$C11B,'C12A'=>$C12A,'C12B'=>$C12B,'C13A'=>$C13A,'C13B'=>$C13B,'C14A'=>$C14A,'C14B'=>$C14B,'C15A'=>$C15A,'C15B'=>$C15B,'C16A'=>$C16A,'C16B'=>$C16B,'C17A'=>$C17A,'C17B'=>$C17B,'C18A'=>$C18A,'C18B'=>$C18B,'C19A'=>$C19A,'C19B'=>$C19B,'C20A'=>$C20A,'C20B'=>$C20B,'gtotal'=>$gtotal,'cycle'=>$cycle);
               // var_dump($data);
                $this->db->select("*");
                $this->db->where($data);
                $query=$this->db->get('esem_marks_r2021');
                if ($query->num_rows() >0) {
                    return array('result'=>true,'status'=>2);
                } else {
                    $this->db->insert('esem_marks_r2021', $data);
                    return array('result'=>true,'status'=>1);
                }
        }
}

/*public function co_po_upload($regulation,$program,$subcode,$co,$po1,$po2,$po3,$po4,$po5,$po6,$po7,$po8,$po9,$po10,$po11,$po12,$pso1,$pso2,$pso3,$description){

    $data=array('regulation'=>$regulation,'program'=>$program,'subcode'=>$subcode,'co'=>$co,'po1'=>$po1,'po2'=>$po2,'po3'=>$po3,'po4'=>$po4,'po5'=>$po5,'po6'=>$po6,'po7'=>$po7,'po8'=>$po8,'po9'=>$po9,'po10'=>$po10,'po11'=>$po11,'po12'=>$po12,'pso1'=>$pso1,'pso2'=>$pso2,'pso3'=>$pso3,'description'=>$description);

    $this->db->select("*");
    $this->db->where($data);
    $query=$this->db->get('copo');
    if ($query->num_rows() >0) {
        return array('result'=>true,'status'=>2);  
    } else {
        $this->db->insert('copo', $data);
        return array('result'=>true,'status'=>1);
    }
}  */

 //public function co_po_upload($regulation,$program,$subcode,$co,$description){
public function co_po_upload($regulation,$program,$subcode,$co,$po1,$po2,$po3,$po4,$po5,$po6,$po7,$po8,$po9,$po10,$po11,$po12,$pso1,$pso2,$pso3,$description){  // for new upload

    $data=array('regulation'=>$regulation,'program'=>$program,'subcode'=>$subcode,'co'=>$co);
    $idata=array('regulation'=>$regulation,'program'=>$program,'subcode'=>$subcode,'co'=>$co,'po1'=>$po1,'po2'=>$po2,'po3'=>$po3,'po4'=>$po4,'po5'=>$po5,'po6'=>$po6,'po7'=>$po7,'po8'=>$po8,'po9'=>$po9,'po10'=>$po10,'po11'=>$po11,'po12'=>$po12,'pso1'=>$pso1,'pso2'=>$pso2,'pso3'=>$pso3,'description'=>$description);
    $udata=array('po1'=>$po1,'po2'=>$po2,'po3'=>$po3,'po4'=>$po4,'po5'=>$po5,'po6'=>$po6,'po7'=>$po7,'po8'=>$po8,'po9'=>$po9,'po10'=>$po10,'po11'=>$po11,'po12'=>$po12,'pso1'=>$pso1,'pso2'=>$pso2,'pso3'=>$pso3,'description'=>$description);

    $this->db->select("*");
    $this->db->where($data);
    $query=$this->db->get('copo');
    /*if ($query->num_rows() >0) {
        $this->db->where($data);
        $this->db->update('copo', array('description' => $description));
        return array('result'=>true,'status'=>2);
    } else {
        
        return array('result'=>true,'status'=>1);
    }*/
    if($query->num_rows()<=0)
    {
        $this->db->insert('copo', $idata);
        return array('result'=>true,'status'=>1);
    }else{
        $this->db->set($udata);
        $this->db->where($data);
        $this->db->update('copo');
        return array('result'=>true,'status'=>2);
    }
} 

public function attendancelack_upload($register_no,$cycle){  // for new upload

    $data=array('register_no'=>$register_no,'cycle'=>$cycle);
    $this->db->select("*");
    $this->db->where($data);
    $query=$this->db->get('lack_of_attendance');
    if($query->num_rows()<=0)
    {
        $this->db->insert('lack_of_attendance', $data);
        return array('result'=>true,'status'=>1);
    }
} 

public function get_internal_lab_marks($cycle,$degree,$sem) {

     $table='';
     $sno=1;
     $ccode='3122';
     $table = '<table>
       <thead>
         <tr>
           <td  class="cell-29">S.No</td>
          <td  class="cell-29">Register No.</td>
          <td  class="cell-29">Subject Code</td>
          <td  class="cell-29">Semester</td>
          <td  class="cell-29">Marks(100)</td>
         </tr>
         </thead>';
     $table .= '<tbody>';

     if($degree=='UG'){
       if($sem==1){
         $programs=array(1000);
         }else{
           $programs=array(1001,1002,1003,3001,3002,3003,5001,5002);
           }

   	}else if($degree=='PG'){
        $programs=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
   	}else if($degree=='MBA'){
   	    $programs=array(8001);

   	}

      $this->db->select('b.markid,b.program,b.batch,b.section,b.regulation,b.sem,b.subcode,b.staffid');
      $this->db->from('subject a');
      $this->db->join('sublink b','a.subject_code=b.subcode');
      $this->db->where(array('b.sem'=>$sem,'b.cycle'=>$cycle));
      $this->db->where_in('a.type',array('lab','project'));
      $this->db->where_in('b.program',$programs);
      $this->db->order_by('b.batch asc,b.program asc,b.section asc');
      $sql1=$this->db->get();
      if($sql1->num_rows() >0){
      foreach ($sql1->result() as $row1) {
        $markid=$row1->markid;
        $subject_code =$row1->subcode;
        $batch=$row1->batch;
        $sbatch=substr($row1->batch, 2);
        $regulation=$row1->regulation;
        $section=$row1->section;
        $program=$row1->program;
        if ($regulation==2018) {
          if($row1->batch==2021){
            $tab1='student_course_registration b';
            $tab2='mapping c';
            $regno=$ccode.$sbatch.$program;

            if($section==NULL || $section==''){
              $data = array(
               'b.subject_code' =>''.$subject_code.'',
               'c.exam_registration_date'=>''.$cycle.''
             );
            }else{
              $data = array(
               'b.subject_code' =>''.$subject_code.'',
               'c.exam_registration_date'=>''.$cycle.'',
               'a.section'=>''.$section.''
           );
             }

          }else{
            $tab1='student_course_registration b';
            $tab2='mapping c';
            $regno=$sbatch.$program;

            if($section==NULL || $section==''){
              $data = array(
               'b.subject_code' =>''.$subject_code.'',
               'c.exam_registration_date'=>''.$cycle.''
             );
            }else{
              $data = array(
               'b.subject_code' =>''.$subject_code.'',
               'c.exam_registration_date'=>''.$cycle.'',
               'a.section'=>''.$section.''
           );
             }
          }

        }
        if ($regulation>=2021) {
            $tab1='student_course_registration_r2021 b';
            $tab2='mapping_r2021 c';
            if($program==1000 && $sem==1){
                $regno=$ccode.$sbatch;

                      $data = array(
                       'b.subject_code' =>''.$subject_code.'',
                       'c.exam_registration_date'=>''.$cycle.'',
                       'a.section_I'=>''.$section.'');

              }else{
                  $regno=$ccode.$sbatch.$program;

                      if($section==NULL || $section==''){
                        $data = array(
                         'b.subject_code' =>''.$subject_code.'',
                         'c.exam_registration_date'=>''.$cycle.''
                       );
                      }else{
                        $data = array(
                         'b.subject_code' =>''.$subject_code.'',
                         'c.exam_registration_date'=>''.$cycle.'',
                         'a.section'=>''.$section.''
                     );
                       }
                }

        }
        $this->db->select('distinct(a.register_no)');
        $this->db->from('student a');
        $this->db->join($tab1, 'a.register_no=b.register_no');
        $this->db->join($tab2, 'b.registration_id=c.registration_id');
        $this->db->where($data);
        $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
        $this->db->order_by('a.register_no');
        $query1=$this->db->get();
        if($query1->num_rows() >0){
          foreach ($query1->result() as $row1) {

               $register_no =$row1->register_no;

               $this->db->select('gtotalto100');
               $this->db->where(array('markid'=>$markid,'register_no'=>$register_no,'cycle'=>$cycle));
               $query2=$this->db->get('internal_marks_lab');
               if($query2->num_rows() >0){
                  $row2=$query2->row();
                   $mark=$row2->gtotalto100;
                 }else{
                   $mark='';
                 }

                 $table.='<tr>';
                  $table.='<td  class="text-center">'.$sno++.'</td>';
                 $table.='<td  class="text-center">'.$register_no.'</td>';
                 $table.='<td  class="text-center">'.$subject_code.'</td>';
                 $table.='<td  class="text-center">'.$sem.'</td>';
                 $table.='<td  class="text-center">'.round($mark,2).'</td>';
                 $table.='</tr>';
            }

       }

      }
       $table.='<tfoot><br><br>
       <tr>
       <button type="button" class="btn btn-success btn-block col-md-6"  id="exportreport">Export To Excel</button>
       </tr>
      </tfoot>';
       $table .= '</tbody></table>';
      return array('result'=>true,'table'=>$table);

      }else{
       $table .= '</tbody></table>';
      return array('result'=>false,'table'=>'');
      }

   }

   public function get_lock_unlock_copo($cycle)
    {
      $this->db->select('distinct(subcode),staffid,program,subcode,batch,sem,section,cycle,status');
      $this->db->where('cycle',$cycle);
      $sql=$this->db->get('copo_weightage');
      $table=array();
      $sno=1;
      $i=0;
      if($sql->num_rows() >0){
           foreach($sql->result() as $sqlrow){
             $j=0;

        //var_dump($query);


                $s=$sqlrow->status;
                if ($s==1) {
                    $status='Locked';
                    $btn='Unlock';
                    $class='btn-danger';
                    $val=0;
                    $icon='fa fa-lock';
                } else {
                    $status='Unlocked';
                    $btn='Lock';
                    $class='btn-success';
                    $val=1;
                    $icon='fa fa-unlock';
                }
                $branch=$this->GMS->get_branch_info($sqlrow->program);
                $staff=$this->GMS->get_staff_info($sqlrow->staffid);
                //  var_dump($staff);
                if($staff['staffname']=='' || $staff['staffname']==NULL){
                  $staffname='-';
                }else{
                  $staffname=$staff['staffname'];
                }
                if ($sqlrow->section=='') {
                    $sqlrow->section='-';
                }
                $table[$i][$j++] = $sno++;
                $table[$i][$j++] = $sqlrow->staffid;
                $table[$i][$j++] = $staffname;
                $table[$i][$j++] = $sqlrow->batch;
                $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                $table[$i][$j++] = $sqlrow->section;
                $table[$i][$j++] = $sqlrow->sem;
                $table[$i][$j++] = $sqlrow->subcode;
                $table[$i][$j++] = $sqlrow->status;
                $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
					  <button class="btn '.$class.' btn-flat action" data-program="'.$sqlrow->program.'" data-batch="'.$sqlrow->batch.'" data-sem="'.$sqlrow->sem.'" data-section="'.$sqlrow->section.'" data-staffid="'.$sqlrow->staffid.'"  data-subcode="'.$sqlrow->subcode.'"  data-status="'.$sqlrow->status.'"  data-udata="'.$val.'"   data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
					 </div>';

    }
      return array('result'=>true,'msg'=>'CO-PO Subjects List','cat'=>$table);

  }else {
      return array('result'=>false,'msg'=>'Empty Data','cat'=>'');
  }
}

    public function lock_unlock_copo($program,$subcode,$batch,$staffid,$sem,$section,$status,$cycle)
    {
		 if($status==1){
			 $msg='CO-PO locked';
		 }else{
			 $msg='CO-PO unlocked';
		 }
		 
		 if($section=='' || $section==NULL || $section=='-'){
			  $data=array('program'=>$program,'subcode'=>$subcode,'batch'=>$batch,'staffid'=>$staffid,'sem'=>$sem,'cycle'=>$cycle);
		 }else{
			 $data=array('program'=>$program,'subcode'=>$subcode,'batch'=>$batch,'staffid'=>$staffid,'sem'=>$sem,'section'=>$section,'cycle'=>$cycle); 
		 }
     
       

        $this->db->select('*');
        $this->db->where($data);
        $query=$this->db->get('copo_weightage');
        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update('copo_weightage');
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }
  
   public function get_lock_course_registration($cycle,$program)
    {
      $this->db->select('distinct(subject_code),staffid,batch,semester,section,status');
      $this->db->where('registration_date',$cycle);
      $this->db->where('program',$program);
      $sql=$this->db->get('course_registration_department');
      $table=array();
      $sno=1;
      $i=0;
      if($sql->num_rows() >0){
           foreach($sql->result() as $sqlrow){
             $j=0;

              $this->db->select('*');
              $this->db->where('registration_date',$cycle);
              $this->db->where('program',$program);
              $this->db->where('subject_code',$sqlrow->subject_code);
              $this->db->where('staffid',$sqlrow->staffid);
              $sql2=$this->db->get('course_registration_department');

        //var_dump($query);

                $s=$sqlrow->status;
                if ($s==1) {
                    $status='Locked';
                    $btn='Unlock';
                    $class='btn-danger';
                    $val=0;
                    $icon='fa fa-lock';
                } else {
                    $status='Unlocked';
                    $btn='Lock';
                    $class='btn-success';
                    $val=1;
                    $icon='fa fa-unlock';  
                }
                $branch=$this->GMS->get_branch_info($program);

                $staff=$this->GMS->get_staff_info($sqlrow->staffid);
                  //var_dump($staff);
                if($staff['staffname']=='' || $staff['staffname']==NULL){
                  $staffname='-';
                }else{
                  $staffname=$staff['staffname'];
                }
                if ($sqlrow->section=='') {
                    $section='-';
                }else{
                    $section=$sqlrow->section;
                }
                $table[$i][$j++] = $sno++;
                $table[$i][$j++] = $sqlrow->staffid;
                $table[$i][$j++] = $staffname;
                $table[$i][$j++] = $sqlrow->batch;
                $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                $table[$i][$j++] = $section;
                $table[$i][$j++] = $sqlrow->semester;
                $table[$i][$j++] = $sql2->num_rows();
                $table[$i][$j++] = $sqlrow->subject_code;
                $table[$i][$j++] = $sqlrow->status;
                $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
					  <button class="btn '.$class.' btn-flat action" data-program="'.$program.'" data-batch="'.$sqlrow->batch.'" data-sem="'.$sqlrow->semester.'" data-section="'.$sqlrow->section.'" data-staffid="'.$sqlrow->staffid.'"  data-subcode="'.$sqlrow->subject_code.'"  data-status="'.$sqlrow->status.'"  data-udata="'.$val.'"   data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
					 </div>';

    }
      return array('result'=>true,'msg'=>'Course Registration List','registrationdata'=>$table);

  }else {
      return array('result'=>false,'msg'=>'Empty Data','registrationdata'=>'');
  }
}

    public function lock_course_registration($program,$subcode,$batch,$staffid,$sem,$section,$status,$cycle)
    { 
		 if($status==1){
			 $msg='Course Registration locked';
		 }else{
			 $msg='Course Registration unlocked';
		 }
     
        $data=array('program'=>$program,'subject_code'=>$subcode,'batch'=>$batch,'staffid'=>$staffid,'semester'=>$sem,'section'=>$section,'registration_date'=>$cycle);

        $this->db->select('*');
        $this->db->where($data);
        $query=$this->db->get('course_registration_department');

        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update('course_registration_department');
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }

     public function get_course_registration($cycle,$degree,$sem,$regnocycle,$regno) {

     $table=$data='';
     $sno=1;
     $ccode='3122';
     $table = '<table>
       <thead>
         <tr>
           <td  class="cell-29">Digital ID</td>
          <td  class="cell-29">Register No.</td>
          <td  class="cell-29">Subject Code</td>
          <td  class="cell-29">Semester</td>
          <td  class="cell-29">Regulation</td>
          <td  class="cell-29">Flag</td>
          <td  class="cell-29">Registration Date</td>
          <td  class="cell-29">Staffid</td>
         </tr>
         </thead>';
     $table .= '<tbody>';
     if($regno)
     {
        $this->db->select('*');
        $this->db->from('course_registration_department');
        $this->db->where('registration_date',$regnocycle);
        $this->db->where('register_no',$regno);
        $this->db->order_by('register_no');
        $query=$this->db->get();
     }else{

        if($degree == 'UG'){
			if($sem==1){
				 $data = 'program in (1000)';
		    }else{
				 $data = 'program in (1001,1002,1003,3001,3002,3003,5001,5002)';
			}

        }
        else if($degree == 'PG'){
          $data = 'program in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,1111)';
		}else  if($degree == 'MBA'){
			$data = 'program in (8001)';

		}


        $this->db->select('*');
        $this->db->from('course_registration_department');
        $this->db->where('registration_date',$cycle);
        $this->db->where('semester',$sem);
        $this->db->where($data);
        $this->db->order_by('register_no');
        $query=$this->db->get();
     }

	 //print_r($this->db->last_query());

        if($query->num_rows() >0){
          foreach ($query->result() as $row) {
               $table.='<tr>';
               $table.='<td  class="text-center">'.$row->digital_id.'</td>';
               $table.='<td  class="text-center">'.$row->register_no.'</td>';
               $table.='<td  class="text-center">'.$row->subject_code.'</td>';
               $table.='<td  class="text-center">'.$row->semester.'</td>';
               $table.='<td  class="text-center">'.$row->regulation.'</td>';
               $table.='<td  class="text-center">'.$row->flag.'</td>';
               $table.='<td  class="text-center">'.$row->registration_date.'</td>';
               $table.='<td  class="text-center">'.$row->staffid.'</td>';
               $table.='</tr>';
          }




       $table .= '</tbody></table>';
      return $table;

      }else{
       $table .= '</tbody></table>';
      return $table;
      }

   }

      public function get_sublink($cycle,$degree,$sem,$regnocycle,$regno) {

     $table='';
     $sno=1;
     $ccode='3122';
     $table = '<table>
       <thead>
         <tr>
           <td  class="cell-29">Program</td>
           <td  class="cell-29">Batch</td>
          <td  class="cell-29">Regulation</td>
          <td  class="cell-29">Section</td>
          <td  class="cell-29">Subject Code</td>
          <td  class="cell-29">Staffid</td>
          <td  class="cell-29">Semester</td>
          <td  class="cell-29">Subtype</td>
          <td  class="cell-29">Coordinator</td>
		  <td  class="cell-29">Regular/Arrear</td>
          <td  class="cell-29">Cycle</td>
         </tr>
         </thead>';
     $table .= '<tbody>';

     if($regno)
     {
        $this->db->select('*');
        $this->db->from('course_registration_department');
        $this->db->where('registration_date',$regnocycle);
        $this->db->where('register_no',$regno);
        $this->db->order_by('register_no');
        $query=$this->db->get();
     }else{

       if($degree == 'UG'){
			if($sem==1){
				 $data = 'program in (1000)';
		    }else{
				 $data = 'program in (1001,1002,1003,3001,3002,3003,5001,5002)';
			}
         
        }			
        else if($degree == 'PG'){
          $data = 'program in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,1111)';
		}else  if($degree == 'MBA'){
			$data = 'program in (8001)';
			
		}			

        $this->db->select('distinct(program)');
        $this->db->from('course_registration_department');
        $this->db->where('registration_date',$cycle);
        $this->db->where('semester',$sem);
        $this->db->where($data);
        $this->db->order_by('program asc');
        $query=$this->db->get();
     }
        if($query->num_rows() >0){
          foreach ($query->result() as $row) {
			  
			  
			   $program=$row->program;
			     $this->db->select('distinct(regulation)');
				$this->db->from('course_registration_department');
				$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program));
				$this->db->order_by('regulation asc');
				$query2=$this->db->get();
				 if($query2->num_rows() >0){
					  foreach ($query2->result() as $row2) {
						  
						  $regulation=$row2->regulation;
						  
						 
						                $this->db->select('distinct(batch)');
										$this->db->from('course_registration_department');
										$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation));
										$this->db->order_by('batch asc');
										$query3=$this->db->get();
										 if($query3->num_rows() >0){
								          foreach ($query3->result() as $row3) {
											  $batch=$row3->batch;
											    $this->db->select('distinct(section)');
												$this->db->from('course_registration_department');
												$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch));
												$this->db->order_by('section asc');
												$query4=$this->db->get();
												 if($query4->num_rows() >0){
													  foreach ($query4->result() as $row4) {
														  $section=$row4->section;
														  if($section !='' && $section !=NULL){
															  $this->db->select('distinct(subject_code)');
															$this->db->from('course_registration_department');
															$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'section'=>$section));
															$this->db->order_by('subject_code asc');
															$query5=$this->db->get();
															 if($query5->num_rows() >0){
																  foreach ($query5->result() as $row5) {
																	  $subject_code=$row5->subject_code;
																	  
																	    $this->db->select('distinct(staffid)');
																		$this->db->from('course_registration_department');
																		$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'section'=>$section,'subject_code'=>$subject_code));
																		$this->db->order_by('staffid asc');
																		$query6=$this->db->get();
																		 if($query6->num_rows() >0){
																			  foreach ($query6->result() as $row6) {
																				  $staffid=$row6->staffid;
																				        $this->db->select('distinct(subtype)');
																				       $this->db->from('course_registration_department');
																						$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'section'=>$section,'subject_code'=>$subject_code,'staffid'=>$staffid));
																						$query7=$this->db->get();
																						 if($query7->num_rows() >0){
																							  foreach ($query7->result() as $row7) {
																								  $subtype=$row7->subtype;
																								    $table.='<tr>';
																					   $table.='<td  class="text-center">'.$program .'</td>';
																					   $table.='<td  class="text-center">'.$batch.'</td>';
																					   $table.='<td  class="text-center">'.$regulation.'</td>';
																					   $table.='<td  class="text-center">'.$section.'</td>';
																					   $table.='<td  class="text-center">'.$subject_code.'</td>';
																					   $table.='<td  class="text-center">'.$staffid.'</td>';
																					   $table.='<td  class="text-center">'.$sem.'</td>';
																					   $table.='<td  class="text-center">'.$subtype.'</td>';
																					   $table.='<td  class="text-center">0</td>';
																					   $table.='<td  class="text-center">1</td>';
																					   $table.='<td  class="text-center">'.$cycle.'</td>';
																					   $table.='</tr>';
																								  
																							  }
																						 }
																				   
																				  
																			  }
																		 }
																  }
															 }
														  }else{
															   $this->db->select('distinct(subject_code)');
															$this->db->from('course_registration_department');
															$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch));
															$this->db->order_by('subject_code asc');
															$query5=$this->db->get();
															 if($query5->num_rows() >0){
																  foreach ($query5->result() as $row5) {
																	  $subject_code=$row5->subject_code;
																	  
																	    $this->db->select('distinct(staffid)');
																		$this->db->from('course_registration_department');
																		$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'subject_code'=>$subject_code));
																		$this->db->order_by('staffid asc');
																		$query6=$this->db->get();
																		 if($query6->num_rows() >0){
																			  foreach ($query6->result() as $row6) {
																				  $staffid=$row6->staffid;
																				        $this->db->select('distinct(subtype)');
																				       $this->db->from('course_registration_department');
																						$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'subject_code'=>$subject_code,'staffid'=>$staffid));
																						$query7=$this->db->get();
																						 if($query7->num_rows() >0){
																							  foreach ($query7->result() as $row7) {
																								  $subtype=$row7->subtype;
																								    $table.='<tr>';
																					   $table.='<td  class="text-center">'.$program .'</td>';
																					   $table.='<td  class="text-center">'.$batch.'</td>';
																					   $table.='<td  class="text-center">'.$regulation.'</td>';
																					   $table.='<td  class="text-center">'.$section.'</td>';
																					   $table.='<td  class="text-center">'.$subject_code.'</td>';
																					   $table.='<td  class="text-center">'.$staffid.'</td>';
																					   $table.='<td  class="text-center">'.$sem.'</td>';
																					   $table.='<td  class="text-center">'.$subtype.'</td>';
																					   $table.='<td  class="text-center">0</td>';
																					   $table.='<td  class="text-center">1</td>';
																					   $table.='<td  class="text-center">'.$cycle.'</td>';
																					   $table.='</tr>';
																								  
																							  }
																						 }
																				   
																				  
																			  }
																		 }
																  }
															 }
															  
														  }
														   
														  
													  }
												 }else{
													 
													 
															  $this->db->select('distinct(subject_code)');
															$this->db->from('course_registration_department');
															$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch));
															$this->db->order_by('subject_code asc');
															$query5=$this->db->get();
															 if($query5->num_rows() >0){
																  foreach ($query5->result() as $row5) {
																	  $subject_code=$row5->subject_code;
																	  
																	    $this->db->select('distinct(staffid)');
																		$this->db->from('course_registration_department');
																		$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'subject_code'=>$subject_code));
																		$this->db->order_by('staffid asc');
																		$query6=$this->db->get();
																		 if($query6->num_rows() >0){
																			  foreach ($query6->result() as $row6) {
																				  $staffid=$row6->staffid;
																				        $this->db->select('distinct(subtype)');
																				       $this->db->from('course_registration_department');
																						$this->db->where(array('registration_date'=>$cycle,'semester'=>$sem,'program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'subject_code'=>$subject_code,'staffid'=>$staffid));
																						$query7=$this->db->get();
																						 if($query7->num_rows() >0){
																							  foreach ($query7->result() as $row7) {
																								  $subtype=$row7->subtype;
																								    $table.='<tr>';
																					   $table.='<td  class="text-center">'.$program .'</td>';
																					   $table.='<td  class="text-center">'.$batch.'</td>';
																					   $table.='<td  class="text-center">'.$regulation.'</td>';
																					   $table.='<td  class="text-center">'.$section.'</td>';
																					   $table.='<td  class="text-center">'.$subject_code.'</td>';
																					   $table.='<td  class="text-center">'.$staffid.'</td>';
																					   $table.='<td  class="text-center">'.$sem.'</td>';
																					   $table.='<td  class="text-center">'.$subtype.'</td>';
																					   $table.='<td  class="text-center">0</td>';
																					    $table.='<td  class="text-center">1</td>';
																					   $table.='<td  class="text-center">'.$cycle.'</td>';
																					   $table.='</tr>';
																								  
																							  }
																						 }
																				   
																				  
																			  }
																		 }
																  }
															 }
												 }
											  
										  }
										 }
										
										      
						  
						   	  
						  
					  }
				 }
              
          }
        

      
       
       $table .= '</tbody></table>';
      return $table;

      }else{
       $table .= '</tbody></table>';
      return $table;
      }

   }

   public function pass_percentage_graph($degree) 
   {
         $table=$msg='';

         $filename = $degree.' Pass Percentage (Department-wise).csv';
         $filepath = 'C:\xampp\htdocs\internal\uploads\graph-tables\\'.$filename;

         if (file_exists($filepath)){
             $result=true;
             $fcsv = fopen($filepath, 'r');

             $row = fgetcsv( $fcsv );

             $table.= '<table class="d-none"><thead><tr>';
             for ( $i=0; $i < 4; $i++ )
             { 
                  $table.= '<td>'.$row[$i] .'</td>';
             }
             $table.= '</tr></thead><tbody>';  
        
             while (($row = fgetcsv($fcsv)) !== false) 
             { 
                $table.= '<tr>';
                for($i=0;$i<4;$i++)
                {  
                    if($i==0)
                    {
                        if($row[$i] == 'Total') $table.= '<td data-value="Total">'.$row[$i] .'</td>';
                        else {
                            $this->db->select('degree,program_name,abbr');
                            $this->db->where('program_id',$row[$i]);
                            $query=$this->db->get('program');

                            $rowabbr=$query->row();
                            $abbr=$rowabbr->abbr;

                            $table.= '<td data-value="'.$abbr.'">'.$row[$i] .'</td>';
                        }
                    }
                    else
                    { 
                        $table.= '<td>'.$row[$i] .'</td>';
                    }
                }
                $table.= '</tr>';
             }
         
             $table .= '</tbody></table>';
         }
         else 
         {
             $result=false;
             $msg='No such file or directory';
         }
         
         return array('table'=>$table,'result'=>$result,'msg'=>$msg);
   }
   
   public function commoncourse_grade_graph($degree) 
   {
         $table=$msg='';

         $filename = $degree.' Common Subject Grade Wise.csv';
         $filepath = 'C:\xampp\htdocs\internal\uploads\graph-tables\\'.$filename;

         if (file_exists($filepath)){
            $result=true;
            $fcsv = fopen($filepath, 'r');

            $rowheader = fgetcsv( $fcsv );
            $noofcol=count($rowheader);

            $table.= '<table class="d-none"><thead><tr>';
            for ( $i=0; $i < $noofcol; $i++ )
            { 
                $table.= '<td>'.$rowheader[$i] .'</td>';
            }
            $table.= '</tr></thead><tbody>';  

            while ( ( $row = fgetcsv( $fcsv ) ) !== false )
            {
            $table.= '<tr>';
            for($i=0;$i<$noofcol;$i++)
            {
                $table.= '<td>'.$row[$i] .'</td>';
            }
            $table.= '</tr>';

            }
            $table .= '</tbody></table>';
             
         }
         else 
         {
             $result=false;
             $msg='No such file or directory';
         }
         return array('table'=>$table,'result'=>$result,'msg'=>$msg);
   }

   public function intext_average_graph($degree) 
   {
         $tableArray = array();
         $msg=$abbr='';

         $filename = $degree.' Internal-External Average (Subject-wise).csv';
         $filepath = 'C:\xampp\htdocs\internal\uploads\graph-tables\\'.$filename;

         if (file_exists($filepath)){
             $result=true;

             $fcsv = fopen($filepath, 'r');

             while (($row = fgetcsv($fcsv)) !== false) $firstColumnValues[] = $row[0];
             $programArray = array_unique($firstColumnValues);
             fclose($fcsv);

             foreach($programArray as $program)
             {  
                 if(is_numeric($program))
                 {
                     $this->db->select('degree,program_name,abbr');
                     $this->db->where('program_id',$program);
                     $query=$this->db->get('program');
                     $rowabbr=$query->row();
                     if(isset($rowabbr->abbr))$abbr=$rowabbr->abbr;
                        
                     $table='';
                     $table.= '<table class="d-none" id="table'.$program.'" border="1px solid black">';
                     $fcsv = fopen($filepath, 'r');
                     while ( ( $row = fgetcsv( $fcsv ) ) !== false )
                     {
                        if($row[0] == $program)
                        {
                            $table.= '<tr>';
                            for($i=1;$i<4;$i++)
                            {
                                $table.= '<td>'.$row[$i] .'</td>';
                            }
                            $table.= '</tr>';
                        }
                     }
                     $table .= '</table>';
                     array_push($tableArray,array('program'=>$program,'dep'=>$abbr,'table'=>$table));
                 }
             } 
             
         }
         else 
         {
             $result=false;
             $msg='No such file or directory';
         }
         
         return array('table'=>$tableArray,'result'=>$result,'msg'=>$msg);
   }

   public function subjectwise_perc_graph($degree) 
   {    
         $tableArray = array();
         $msg=$abbr='';

         $filename = $degree.' Pass Percentage (Subject-wise).csv';
         $filepath = 'C:\xampp\htdocs\internal\uploads\graph-tables\\'.$filename;
         
         if (file_exists($filepath)){
             $result=true;

             $fcsv = fopen($filepath, 'r');

             while (($row = fgetcsv($fcsv)) !== false) $firstColumnValues[] = $row[0];
             $programArray = array_unique($firstColumnValues);
             fclose($fcsv);

             foreach($programArray as $program)
             {  
                 if(is_numeric($program))
                 {
                     $this->db->select('degree,program_name,abbr');
                     $this->db->where('program_id',$program);
                     $query=$this->db->get('program');
                     $rowabbr=$query->row();
                     if(isset($rowabbr->abbr))$abbr=$rowabbr->abbr;

                     $table = $tr1 = $tr2 = '';                
                     $table.= '<table class="d-none" id="table'.$program.'" border="1px solid black">';
                     $fcsv = fopen($filepath, 'r');
                     while ( ( $row = fgetcsv( $fcsv ) ) !== false )
                     {                     
                        if($row[0] == $program)
                        {
                            $tr1.= '<td>'.$row[1] .'</td>';
                            $tr2.= '<td>'.$row[2] .'</td>';
                        }  
                     }
                     $table.= '<tr>'.$tr1.'</tr>';
                     $table.= '<tr>'.$tr2.'</tr>';
                     $table .= '</table>';

                     array_push($tableArray,array('program'=>$program,'dep'=>$abbr,'table'=>$table));
                 }
             } 
             
         }
         else 
         {
             $result=false;
             $msg='No such file or directory';
         }
         
         return array('table'=>$tableArray,'result'=>$result,'msg'=>$msg);
   } 
   
   public function subjectwise_grade_graph($degree) 
   {    
         $tableArray = array();
         $msg=$msg2=$abbr='';

         $filename = $degree.' Subject-wise Grade Distribution.csv';
         $filepath = 'C:\xampp\htdocs\internal\uploads\graph-tables\\'.$filename;

         if (file_exists($filepath)){
            $result=true;
            
            if($degree=='UG')
            {
                $fcsv = fopen($filepath, 'r');
                while (($row = fgetcsv($fcsv)) !== false) $firstColumnValues[] = $row[0];
                $programArray = array_unique($firstColumnValues);
                fclose($fcsv);

                foreach($programArray as $program)
                {  
                    if(is_numeric($program))
                    {

                            $this->db->select('degree,program_name,abbr');
                            $this->db->where('program_id',$program);
                            $query=$this->db->get('program');
                            $rowabbr=$query->row();
                            if(isset($rowabbr->abbr))$abbr=$rowabbr->abbr;

                            $table = $tr1 = $tr2 = '';                
                            $table.= '<table class="d-none" id="table'.$program.'" border="1px solid black">';

                            for($i=1;$i<9;$i++)
                            {                                    
                            $table.= '<tr>';
                            $fcsv = fopen($filepath, 'r');
                            while ( ( $row = fgetcsv( $fcsv ) ) !== false )
                            {
                                if($row[0] == $program)
                                {  
                                    $table.= '<td>'.$row[$i] .'</td>';
                                } 
                            }
                            $table.= '</tr>';
                            }
                            $table .= '</table>';

                            array_push($tableArray,array('program'=>$program,'dep'=>$abbr,'table'=>$table));
                    }
                }
                return array('table'=>$tableArray,'result'=>$result,'msg'=>$msg,'degree'=>$degree);
            }else if($degree=='PG')
            { 
                 $fcsv = fopen($filepath, 'r');
                 $rowheader = fgetcsv( $fcsv );
                 $noofcol=count($rowheader);
                 $table = '';
                 $table.= '<table class="d-none" id="pggrade_graphtable" name="pggrade_graphtable" border="1px solid black"><thead><tr>';
                 for ( $i=0; $i < $noofcol; $i++ )
                 { 
                      $table.= '<td>'.$rowheader[$i] .'</td>';
                 }
                 $table.= '</tr></thead><tbody>';  
 
                 while (($row = fgetcsv($fcsv)) !== false) 
                 { 
                    $table.= '<tr>';
                    for($i=0;$i<$noofcol;$i++)
                    {  
                        $table.= '<td>'.$row[$i] .'</td>';
                    }
                    $table.= '</tr>';
                 }
        
                 $table .= '</tbody></table>';
                
                 return array('table'=>$table,'result'=>$result,'msg'=>$msg,'degree'=>$degree);
            }
            else if($degree=='MBA')
            {
                 $fcsv = fopen($filepath, 'r');
                 $subjectArray = $subjectTypeArray = $subjectNameArray =  $subjectRegArray = $table2Array =  $lab_pr_subarray = $studCountArray =  array();
                 $rowheader = fgetcsv( $fcsv );
                 $noofcol=count($rowheader);
                 $table =   $table3 = '';
    
                 $table.= '<table class="d-none" id="pggrade_graphtable" name="pggrade_graphtable" border="1px solid black"><thead><tr>';
                 for ( $i=0; $i < $noofcol; $i++ )
                 { 
                      $table.= '<td>'.$rowheader[$i] .'</td>';
                      if($i==0){} 
                      else { 
                            $this->db->select('subject_name,type');
                            $this->db->where('subject_code',$rowheader[$i]);
                            $query=$this->db->get('subject');
                            $rowsub=$query->row();                          

                            $subjectArray[] = $rowheader[$i];
                            $subjectTypeArray[$rowheader[$i]] = $rowsub->type;
                            $subjectNameArray[$rowheader[$i]] = $rowsub->subject_name;
                      }
                 }
                 $table.= '</tr></thead><tbody>';  
 
                 while (($row = fgetcsv($fcsv)) !== false) 
                 { 
                    $table.= '<tr>';
                    for($i=0;$i<$noofcol;$i++)
                    {  
                        if(substr($row[0],26,1) == '+') $annot = substr($row[0],25,2);
                        else $annot  = substr($row[0],25,1);
                        $table.= '<td data-info="'.$annot.'">'.$row[$i] .'</td>';
                        
                        if($row[0] == 'Total') $subjectRegArray[$rowheader[$i]] = $row[$i];
                        else $studCountArray[$rowheader[$i]][$annot] = $row[$i];
                    }
                    $table.= '</tr>';
                 }
                 $table .= '</tbody></table>';

                 $filepath2 = 'C:\xampp\htdocs\internal\uploads\graph-tables\Grade Range.csv';
                 $fcsv2 = fopen($filepath2, 'r');

                 while (($row2 = fgetcsv($fcsv2)) !== false) $firstColumnValues[] = $row2[0];
                 $subArray = array_unique($firstColumnValues);
                 fclose($fcsv2);

                 if (file_exists($filepath2)){
                     $result=true;

                     foreach($subArray as $sub)
                     {  
                        if($sub != 'Subjects')
                        {
                            if($subjectTypeArray[$sub] == 'lab' || $subjectTypeArray[$sub] == 'project' || $subjectRegArray[$sub] <= 30) {$lab_pr_subarray[] = $sub;}
                            else { 
                                $table2 = '';
                                $table2.= '<table id="table'.$sub.'" border="1px solid black">';
                                $table2.= '<tr><td>Grade</td><td>Min</td><td>Max</td></tr>';

                                $fcsv2 = fopen($filepath2, 'r');
                                while ( ( $row2 = fgetcsv( $fcsv2 ) ) !== false )
                                {
                                    $table2.= '<tr>';
                                    for($i=1;$i<4;$i++)
                                    { 
                                        if($row2[0] == $sub)
                                        {   
                                                $table2.= '<td>'.$row2[$i] .'</td>';
                                        } 
                                    }
                                    $table2.= '</tr>';
                                }
                                $table2 .= '</table>'.'<br><br>';
                                $table2Array[$sub] = $table2;
                            }

                        }
                     }

                     if(count($lab_pr_subarray) > 0)
                     {
                            
                            $studArray = array();
                            $table3.= '<table id="tablelabproject" border="1px solid black">';
                            $table3.= '<tr><td rowspan=2>Grade</td><td rowspan=2>Min</td><td rowspan=2>Max</td><td colspan='.count($lab_pr_subarray).'>No. of Students</td></tr>';
                            $table3.= '<tr>';

                            foreach($lab_pr_subarray as $subjectlab)
                            {
                                $table3.= '<td>'.$subjectlab .'</td>';
                            }
                            $table3.= '</tr>';

                            $table3.= '<tr>';
                            $fcsv2 = fopen($filepath2, 'r');
                            while ( ( $row2 = fgetcsv( $fcsv2 ) ) !== false )
                            {
                                if ($row2[0] == $subjectlab)
                                {
                                    for($i=1;$i<4;$i++)
                                    {  
                                            $table3.= '<td>'.$row2[$i] .'</td>';    
                                    } 

                                    foreach($lab_pr_subarray as $subjectlab)
                                    {
                                            $table3.= '<td>'.$studCountArray[$subjectlab][$row2[1]].'</td>';
                                    }
                                }
                                 $table3.= '</tr>';
                            }

                            $table3 .= '</table>'.'<br><br>';
                     }
                 }
                 else 
                 {
                     $result=false;
                     $msg2='No file or directory for Grade Range';
                 }

                 return array('table'=>$table,'tablegrade'=>$table2Array,'tablelab'=>$table3,'subject'=>$subjectArray,'subjectname'=>$subjectNameArray,'subjectregistered'=>$subjectRegArray,'subjecttype'=>$subjectTypeArray,'result'=>$result,'msg'=>$msg,'degree'=>$degree);
            }
         }
         else 
         {
             $result=false;
             $msg='No such file or directory';
             return array('table'=>'','result'=>$result,'msg'=>$msg,'degree'=>$degree);
         }
   }

   public function get_student_course_registration_dept($regno,$sem){
      $sno=1;
      $table = '<table>
        <thead>
          <tr>
            <td  class="cell-29">S.No</td>
            <td  class="cell-29">Register No.</td>
            <td  class="cell-29">Name</td>
            <td  class="cell-29">Semester</td>
           <td  class="cell-29">Subject Code</td>
           <td  class="cell-29">Subject Name</td>
           <td  class="cell-29">Action</td>
          </tr>
          </thead>';
      $table .= '<tbody>';
      $this->db->select('a.subject_code,a.subject_name');
      $this->db->from('subject a');
      $this->db->join('course_registration_department b','a.subject_code=b.subject_code');
      $this->db->where(array('b.register_no'=>$regno,'b.semester'=>$sem));
      $query=$this->db->get();
      if($query->num_rows() >0){
        foreach ($query->result() as $row) {

              $this->db->select('name');
              $this->db->from('student');
              $this->db->where('register_no',$regno);
              $queryst=$this->db->get();
              $res = $queryst->row();

              $table .='<tr>';
              $table .='<td style="text-align:center">'.$sno.'</td>';
              $table .='<td style="text-align:center">'.$regno.'</td>';
              $table .='<td style="text-align:center">'.$res->name.'</td>';
              $table .='<td style="text-align:center">'.$sem.'</td>';
              $table .='<td style="text-align:center">'.$row->subject_code.'</td>';
              $table .='<td style="text-align:left">'.$row->subject_name.'</td>';
              $table.='<td style="text-align:center"><button class="btn btn-md btn-danger delcourse" data-regno ="'.$regno.'" data-sem ="'.$sem.'" data-subcode="'.$row->subject_code.'" data-toggle="tooltip" data-placement="left" title="Delete">'.'<strong>Delete</strong></button></td>';
              $table .='</tr>';
              $sno++;
        }
        $table .= '</tbody> </table>';
        return array('result'=>true,'msg'=>'Data Found!','table'=>$table);
      }else{
           return array('result'=>false,'msg'=>'No Data Found!','table'=>'');
      }
   }

   public function delete_course_registration_department($regno,$subcode,$sem){
        $checkdata = array('register_no'=>$regno,'subject_code'=>$subcode,'semester'=>$sem);
        $this->db->select('*');
        $this->db->where($checkdata);
        $sql=$this->db->get('course_registration_department');
        if($sql->num_rows() > 0 )
        {
            $this->db->select('registration_id');
            $this->db->where($checkdata);
            $sql2=$this->db->get('student_course_registration');
            if($sql2->num_rows() >0){
                return array('result'=>false,'msg'=>'Registratio ID exist for '.$subcode.',Registration Cannot be Deleted!');
            }else{
                 $this->db->delete('course_registration_department', $checkdata);
                 return array('result'=>true,'msg'=>'Course Registration Deleted!');
            }
        }
   }

   public function qporder_pdf($cycle,$subject,$branch,$batch,$sem,$regulation,$extstaffid,$lastdate)
   {       
        ob_start();
        ob_flush();
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
        require(APPPATH .'plugins/fpdf.php');
        require(APPPATH .'plugins/mc_table.php');
        require(APPPATH .'plugins/rotate.php');
        require(APPPATH .'plugins/code128.php');
        require(APPPATH .'plugins/pdf_no_wm_qpmail.php');

        $sno=1;  
        $academic_sem= $sem_type=$degree='';

        if($sem == 1) { $academic_sem = 'I'; $sem_type = 'Odd';}
        else if($sem == 2) { $academic_sem = 'II'; $sem_type = 'Even';}
        else if($sem == 3) { $academic_sem = 'III'; $sem_type = 'Odd';}
        else if($sem == 4) { $academic_sem = 'IV';$sem_type = 'Even'; }
        else if($sem == 5) { $academic_sem = 'V'; $sem_type = 'Odd'; }
        else if($sem == 6) { $academic_sem = 'VI';$sem_type = 'Even'; }
        else if($sem == 7) { $academic_sem = 'VII'; $sem_type = 'Odd'; }
        else if($sem == 8) { $academic_sem = 'VIII';$sem_type = 'Even'; }
        else if($sem == 9) { $academic_sem = 'IX';  $sem_type = 'Odd';}
        else if($sem == 10){ $academic_sem = 'X';$sem_type = 'Even'; }

        if(substr($cycle,5,2) == '05') { $academic_cycle = 'April / May '.substr($cycle,0,4);  }
        else if(substr($cycle,5,2) == '11') { $academic_cycle = 'Nov / Dec '.substr($cycle,0,4);  }

        $currentDate = new DateTime();
        $currentDate->modify('+2 days');
        $replyDate = $currentDate->format('d-m-Y');

        $sub = $this->GMS->get_subject_info($subject);
        $branch = $this->GMS->get_branch_info($branch);

        if($branch['degree'] == 'B.E. / B.Tech.' || $branch['degree'] == 'B.E.' || $branch['degree'] == 'B.Tech.')  { $degree = 'B.E. / B.Tech.'; }
        else if($branch['degree'] == 'M.B.A.') { $degree = 'MBA'; }
        else { $degree = 'M.E. / M.Tech.'; }

        $pdf = new PDF('P', 'mm', array(210,297));
        $pdf->SetTitle('Question Paper Setting - Order-14');
        $pdf->AliasNbPages();
        $new_page = TRUE;

        $this->db->select('*');
        $this->db->where('staffid', $extstaffid);
        $query=$this->db->get("subject_experts");
        if ($query->num_rows() == 1 ) 
        {
                    $row=$query->row();
                    if($new_page)
                    {
                            $new_page = FALSE;
                            $pdf->AddPage();
                            $pdf->Image(base_url().'assets/images/new.jpg',7,10,25,15);
                            $pdf->SetY(6);
                            $pdf->SetFont('times','B',12);
                            $pdf->Cell(0,10,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110',0,0,'C');
                            $pdf->Ln(6);
                            //$pdf->SetX(45);
                            $pdf->SetFont('times','',10);
                            $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                            $pdf->Ln(6);

                            $pdf->SetFont('times','B',13);
                            $pdf->Cell(0,10,'Office of the Controller of Examinations',0,0,'C');
                            $pdf->Cell(0,10,'',0,0,'C');
                            $pdf->Ln(10);

                            $pdf->SetFont('times','B',11);
                            $pdf->Cell(0,10,'Dr. S. Narasimman',0,0,'L');
                            $pdf->SetFont('times','',11);
                            $pdf->Cell(-37,10,'Office: ',0,0,'R');
                            $pdf->SetFont('times','B',10);
                            $pdf->Cell(22,10,'044-27469700;',0,0,'R');
                            $pdf->SetFont('times','',10);
                            $pdf->Cell(10,10,'Extn: ',0,0,'R');
                            $pdf->SetFont('times','B',10);
                            $pdf->Cell(0,10,'415',0,0,'R');
                            $pdf->Cell(0,10,'',0,0,'C');
                            $pdf->Ln(5);

                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,10,'Controller of Examinations',0,0,'L');
                            $pdf->Cell(-35,10,'Email id:',0,0,'R');
                            $pdf->SetFont('times','B',11);
                            $pdf->Cell(0,10,' estssncoe@ssn.edu.in',0,0,'R');
                            $pdf->Line(10, 42, 200, 42);
                            $pdf->Ln(13);

                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,10,'Lr. No: SSN/COE/ESE/'.$degree.'/R'.$regulation.'/2023-2024/'.$sem_type.'/'.$academic_sem.'/14',0,0,'L');
                            $pdf->Cell(0,10,'Date: '. date('d/m/Y'),0,0,'R');
                            $pdf->Ln(15);

                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,5,'To,',0,1,'L');
                            $pdf->Cell(0,5,$row->name.' , '.$row->designation.' ,',0,1,'L');
                            $pdf->Cell(0,5,$row->department.' ,',0,1,'L');
                            $pdf->Cell(0,5,$row->institution.' ,',0,1,'L');
                            $pdf->Cell(0,5,$row->address.' ,',0,1,'L');
                            $pdf->Ln(5);

                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,10,'Dear Sir / Madam, ',0,0,'L');
                            $pdf->Ln(10);
                            $pdf->Cell(0,10,'Sub: End Semester Theory Examinations – 2023-24 '.$sem_type.' Semester - Appointment of Question Paper Setters –Reg.',0,0,'L');
                            $pdf->Ln(10);
                            $pdf->MultiCell(0,5,'            I am, by direction, to inform that you have been appointed as question paper setter for the End Semester Theory Examinations to be held in '.$academic_cycle.', under autonomous stream of our Institution, for the subject mentioned below. We request you to set the question paper as per the given format. Details of the question paper:');
                            $pdf->Ln(5);   

                            $pdf->SetX(12);
                            $pdf->SetWidths(array(20,160));
                            $pdf->SetAligns(array('C'));
                            $pdf->SetFont('times', 'B', 10);
                            $pdf->Row(array('Degree ',$degree));

                            $pdf->SetX(12);
                            $pdf->SetWidths(array(20,160));
                            $pdf->SetAligns(array('C'));
                            $pdf->SetFont('times', 'B', 11);
                            $pdf->Row(array('Course ',$branch['programname']));

                            $pdf->SetX(12);
                            $pdf->SetWidths(array(45,45,45,45));
                            $pdf->SetAligns(array('C','C','C','C'));
                            $pdf->SetFont('times', '', 10);
                            $pdf->Row(array('Duration: 3 Hours','Max. Marks: 100','Regulations: R'.$regulation.'','Semester: '.$academic_sem ));

                            $pdf->Ln(5);

                            $pdf->SetX(12);
                            $pdf->SetWidths(array(30,80,30,40));
                            $pdf->SetAligns(array('C','C','C','C'));
                            $pdf->SetFont('times', '', 10);
                            $pdf->Row_qpmail(array('Subject Code','Subject Name','No. of question paper to be set','Last date for the receipt of Question Paper' ));

                            $pdf->SetX(12);
                            $pdf->SetWidths(array(30,80,30,40));
                            $pdf->SetAligns(array('C','C','C','C'));
                            $pdf->SetFont('times', 'B', 10);
                            $pdf->Row(array($subject,$sub['subname'],'ONE',$lastdate));

                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,10,'Please mail your acceptance on or before '.$replyDate.' by mail to estssncoe@ssn.edu.in.',0,0,'L');
                            $pdf->Ln(8);
                            $pdf->Cell(0,10,'A copy of the syllabus and question paper template are enclosed for your reference',0,0,'L');
                            $pdf->Ln(8);
                            $pdf->Cell(0,10,'If any one of your relatives is appearing for the above examinations, you are requested to kindly decline the offer.',0,0,'L');
                            $pdf->Ln(8);
                            $pdf->Cell(0,10,'Mail the soft copy (in MS Word format) of the question paper on or before '.$lastdate.' to estssncoe@ssn.edu.in. ',0,0,'L');
                            $pdf->Ln(8);
                            $pdf->Cell(0,10,'The remuneration for Setting question paper (soft copy): Rs. 2000.',0,0,'L');
                            $pdf->Ln(10);
                            $pdf->SetFont('times','BI',11);
                            $pdf->Cell(0,10,'We request you to fill in the Google form in the Link provided in the mail apart from sending the claim form.',0,0,'L');
                            $pdf->Ln(5);
                            $pdf->SetFont('times','BIU',11);
                            $pdf->SetTextColor(0,0,255);
                            $pdf->Cell(0,10,'https://forms.gle/itbxpBSphrv47pN6A',0,0,'L');
                            $pdf->Ln(10);

                            $pdf->SetTextColor(0,0,0);
                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,10,'With kind regards, ',0,0,'C');
                            $pdf->Ln(8);
                            
                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,10,'Yours faithfully,',0,0,'R');  
                            $pdf->Ln(8);

                            $pdf->Image(base_url().'assets/images/COE_signature.JPG',168,250,35,8);
                            $pdf->Ln(4);

                            $pdf->SetFont('times','',11);
                            $pdf->Cell(0,10,'Dr. S. Narasimman',0,0,'R');
                            $pdf->Ln(5);

                            $pdf->SetFont('times','',9);
                            $pdf->Cell(0,10,'Encl. ',0,0,'L');
                            $pdf->Ln(5);
                            $pdf->SetFont('times','',9);
                            $pdf->Cell(0,10,'(1) Syllabus (2) Guidelines for Question paper setters (3) Question paper format (4) Checklist and (5) Claim form',0,0,'L');

                    }
        }


        ob_end_clean();
        //$pdf->Output('I','Question Paper Setting - Order-14.pdf');
         
        $filename = $subject.' Question Paper Setting - Order-14.pdf';
        $destfilePath = 'C:\xampp\htdocs\internal\uploads\to_external_staff\\'.$filename;

        $pdf->Output('F',$destfilePath);
   
        ob_end_flush();

   }

   
   public function send_staff_mail($cycle,$subject,$branch,$regulation,$extstaffid,$intstaffid,$lastdate)
   { 
        $deg=$subnotsent=$result='';

        $subinfo=$this->GMS->get_subject_info($subject);
        $subname = $subinfo['subname'];
        $branch = $this->GMS->get_branch_info($branch);

        if(substr($cycle,5,2) == '05') { $academic_cycle = 'April / May '.substr($cycle,0,4);  }
        else if(substr($cycle,5,2) == '11') { $academic_cycle = 'Nov / Dec '.substr($cycle,0,4);  }

        if($branch['degree'] == 'B.E. / B.Tech.' || $branch['degree'] == 'B.E.' || $branch['degree'] == 'B.Tech.')  { $deg = 'UG'; }
        else if($branch['degree'] == 'M.B.A.') { $deg = 'MBA'; }
        else { $deg = 'PG'; }

        $this->db->select('email');
        $this->db->where('staffid', $extstaffid);
        $query=$this->db->get("subject_experts");

        if ($query->num_rows() == 1 ) {
            $row=$query->row();
            $email=$row->email;

            $this->db->select('email');
            $this->db->where('staffid', $intstaffid);
            $query2=$this->db->get("subject_experts");
            $row2=$query2->row();
            $email2=$row2->email;
            
            $message='<html>
                                 <body>
                                 <p>Dear Professor,</p>
                                 <p>Greetings,</p>
                                 <p>I am, by direction, to inform you that you have been appointed as question paper setter for the R'.$regulation.' - End Semester Theory Examinations to be held in '.$academic_cycle.', under the Autonomous stream of our Institution, for the subject mentioned below.</p>
                                 <p>Subject Code and Name: '.$subject.' - '.$subname.'</p>
                                 <p>No.of Question Papers : 01</p>
                                 <p>The appointment order for question paper setting, syllabus, question paper format, guidelines, checklist and claim form are enclosed.</p>
                                 <p>We request you to set the question paper as per the attached format.</p>
                                 <p>The question paper setting details have to be kept STRICTLY CONFIDENTIAL.</p>
                                 <p>We eagerly look forward to your kind cooperation for the smooth and successful conduct of the examinations.</p>
                                 <p>Last date for sending the question paper is '.$lastdate.'.</p>
                                 <p>We request you to fill in the Google form provided apart from sending the claim form for the quick process of the claim.<br>
                                 Google Form Link(Claim Details): https://forms.gle/itbxpBSphrv47pN6A<br></p>
                                 <p>With Regards<br>
                                 Dr. S. Narasimman<br>
                                 Controller of Examinations<br>
                                 Mobile No: 9444111911</p>
                                 </body>
                                 </html>';

            $subjecttag = 'SSN College of Engineering (Autonomous) - R'.$regulation.' - End Semester Theory Examinations - '.$academic_cycle.' - '.$subject.' - Question Paper Setting - reg.';
           
            $config = array(
                'protocol'  => 'smtp',
                'smtp_host' => 'ssl://smtp.googlemail.com',
                'smtp_port' => 465,
                'smtp_user' => 'manjimavm@ssn.edu.in',
                'smtp_pass' => 'manjimavm@001',
                'mailtype'  => 'html',
                'charset'   => 'UTF-8',
                'wordwrap'  => TRUE
            );

            $this->email->initialize($config);

            $this->email->set_newline("\r\n");
            $this->email->from('manjimavm@ssn.edu.in'); 
            $this->email->to($email);
            $this->email->cc($email2);
            $this->email->subject($subjecttag); 
            $this->email->message($message);

            $filename1 = $subject.'.pdf';
            $file_path1 = 'C:\xampp\htdocs\internal\uploads\to_external_staff\\'.$filename1;

            $file_path2 = 'C:\xampp\htdocs\internal\uploads\to_external_staff\Guidelines for setting Question Papers.docx';

            $filename3 = 'SSN R'.$regulation.' ESTE Claim form.docx';
            $file_path3 = 'C:\xampp\htdocs\internal\uploads\to_external_staff\\'.$filename3;

            $filename4 = 'End Semester Question Paper Format-R'.$regulation.' - '.$deg.'.docx';
            $file_path4 = 'C:\xampp\htdocs\internal\uploads\to_external_staff\\'.$filename4;

            $filename5 = 'Question Paper Setting - check list - R'.$regulation.' - '.$deg.'.docx';
            $file_path5 = 'C:\xampp\htdocs\internal\uploads\to_external_staff\\'.$filename5;

            $filename6 =  $subject.' Question Paper Setting - Order-14.pdf';
            $file_path6 = 'C:\xampp\htdocs\internal\uploads\to_external_staff\\'.$filename6;

            $this->email->attach($file_path1);
            $this->email->attach($file_path2);
            $this->email->attach($file_path3);
            $this->email->attach($file_path4);
            $this->email->attach($file_path5);
            $this->email->attach($file_path6);
            if($this->email->send()) {
               $result = true;
          
               $this->db->set('status',1);
               $this->db->where('staffid', $extstaffid);
               $this->db->update('subject_experts');
            } else {
                 echo $this->email->print_debugger();
               $result=false; 
               $subnotsent=$subject;
            }  
        }
        return array('result'=>$result,'subnotsent'=>$subnotsent);
   }

   public function get_sub_data($cycle,$branch,$batch)
   { 
        $data = array('cycle'=>$cycle,'program'=>$branch,'batch'=>$batch);
        $this->db->select('*');
        $this->db->where($data);
        $query=$this->db->get('sublink');

        if ($query->num_rows() > 0 ) {
           $sno=1;
           $table = '<table>
                      <thead class="cthead">                         
                         <tr>
                             <td  class="cell-29" >S.No</td>
                             <td  class="cell-29" >Semester</td>
                             <td  class="d-none noExl" >Regulation</td>
                             <td  class="cell-29" >Subject Code</td>
                             <td  class="cell-29" >Internal Examiner</td>
                             <td  class="cell-29" >External Examiner</td>
                             <td  class="cell-29" >Select</td>
                         </tr>
                      </thead>';
           $table .= '<tbody>';

           $subArray = array();

           foreach ($query->result() as $row) 
           {
                $intstaff=$int_name='';
                $data2 = array('cycle'=>$cycle,'program'=>$branch,'batch'=>$batch,'sem'=>$row->sem,'subcode'=>$row->subcode,'coordinator'=>'1');
                $this->db->select('*');
                $this->db->where($data2);
                $query2=$this->db->get('sublink');
                $row2 = $query2->row();
                if ($query2->num_rows() > 0 ) 
                {
                    $intstaff = $row2->staffid;

                    $staffinfo=$this->GMS->get_staff_info($intstaff);
                    $int_name = $staffinfo['staffname'];
                }

                $subArray[] = $row->subcode; 

                $table.='<td  class="text-center">'.$sno++.'</td>';
                $table.='<td> <input type="text" class="text-center courseregister" id="sem" name="sem"  value="'.$row->sem.'" readonly></td>';
                $table.='<td class="d-none noExl"> <input type="text" class="text-center courseregister" id="regulation" name="regulation"  value="'.$row->regulation.'" readonly></td>';
                $table.='<td> <input type="text" class="text-center courseregister" id="subject" name="subject" value="'.$row->subcode.'" readonly></td>';
                $table.='<td> <input type="text" class="text-center courseregister" id="intstaff_'.$row->subcode.'" name="intstaff_'.$row->subcode.'" value="'.$int_name.'" intid="'.$intstaff.'" readonly></td>';
                $table.='<td> <input type="text" class="text-center courseregister" id="extstaff_'.$row->subcode.'" name="extstaff_'.$row->subcode.'" readonly></td>';
                $table.='<td  class="text-center noExl"><input type="checkbox" name="check['.$row->subcode.']" id="check['.$row->subcode.']" class="checkmark extstaffcheck" checksubject="'.$row->subcode.'"></td>';
                $table.='</tr>'; 
           }
        }
        return array('table'=>$table,'subjects'=>$subArray);
   }

   public function check_mail_history($cycle,$subject,$extstaffid)
   { 
        $this->db->select('status');
        $this->db->where('staffid', $extstaffid);
        $queryext=$this->db->get("subject_experts");
        if ($queryext->num_rows() == 1 ) 
        {
            $rowext = $queryext->row();
            $extstaffstatus = $rowext->status;
        }

        return $extstaffstatus;
   }
  
//Hema code start
   
  /*public function get_activities() {
        return $this->db->get('activities')->result_array();
    }


    public function insert_activity($data) {
        return $this->db->insert('activities', $data);
    }

    public function get_next_activity_id() {
    $query = $this->db->query("SHOW TABLE STATUS LIKE 'activities'");
    return $query->row()->Auto_increment;
}


   
   
   
    
  
    
    public function check_activity_exists($activity_name) {
        $this->db->where('activity_name', $activity_name);
        $query = $this->db->get('activities');
        return $query->num_rows() > 0;
    }

    public function update_activity_as_removed($activity_name) {
        $this->db->where('activity_name', $activity_name);
        return $this->db->update('activities', [
            'activity_name' => 'Removed',
            'activity_abbr' => NULL,  
            'helptext' => NULL       
        ]);
    }


    

 public function get_activity($faculty_id, $month_year, $activity_id) {
    $this->db->select('activity_name, details, document'); 
    $this->db->where('staffid', $faculty_id);
    $this->db->where('unique_id', $activity_id);
    $this->db->where("DATE_FORMAT(date, '%Y-%m') =", $month_year);
    $query = $this->db->get('activity');

    if ($query->num_rows() > 0) {
        return $query->row_array();
    } else {
        return false; 
    }
}


    public function mark_activity_as_removed($faculty_id, $month_year, $activity_id) {
    $data = [
        'activity_name' => 'Removed',
        'details' => 'Removed',
        'document' => NULL
    ];

    $this->db->where('staffid', $faculty_id);
    $this->db->where('unique_id', $activity_id);
    $this->db->where("DATE_FORMAT(date, '%Y-%m') =", $month_year);

    return $this->db->update('activity', $data);
}*/
/*public function get_arrear_subjects_by_type($type)
{
    $this->db->distinct();
    $this->db->select('sub.subject_code, sub.subject_name');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno', 'inner');
    $this->db->join('student s', 'scr.register_no = s.register_no', 'inner');
    $this->db->join('subject sub', 'scr.subject_code = sub.subject_code', 'inner');
    
   
    if ($type == 'Lab' || $type == 'Project') {
        $this->db->where('sub.type', $type);
    } elseif ($type == 'TCPC') {
        $this->db->where_in('sub.type', ['lit1', 'lit2', 'lit3', 'lit4', 'lit5', 'lit6', 'lit7', 'lit8']);
    }

    
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where_in('TRIM(UPPER(m.grade))', ['RA', 'AB']);
    $this->db->where_in('TRIM(UPPER(m.result))', ['FAIL', 'AB']);

    $query = $this->db->get();

    return $query->result();
}


public function get_faculty_data() {
    $query = $this->db->select('staffid, staffname')
                      ->from('staff')
                      ->order_by('staffname', 'ASC')
                      ->get();
    return $query->result_array();
}
public function get_arrear_list($subject_code)
{
   
    $this->db->select('MAX(b.exam_registration_date) as max_date');
    $this->db->from('student_course_registration a');
    $this->db->join('mapping b', 'a.registration_id = b.registration_id');
    $this->db->join('marks c', 'b.dummyno = c.dummyno');
    $this->db->where('a.subject_code', $subject_code);
    $query = $this->db->get();
    $result = $query->row_array();

    $max_date = $result['max_date'];

    
    $this->db->distinct();  
    $this->db->select('
        s.register_no, 
        s.name as name,
        s.digital_id, 
        TRIM(UPPER(m.grade)) as grade, 
        TRIM(UPPER(m.result)) as result, 
        mp.exam_registration_date as cycle, 
        sub.subject_name,
        p.program_name as department_name
    ');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno', 'inner');
    $this->db->join('student s', 'scr.register_no = s.register_no', 'inner');
    $this->db->join('subject sub', 'scr.subject_code = sub.subject_code', 'inner');
    $this->db->join('program p', 's.program = p.program_id', 'left'); 

    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('mp.exam_registration_date', $max_date);
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where_in('TRIM(UPPER(m.grade))', ['RA', 'AB', 'W', 'SA']);
    $this->db->where_in('TRIM(UPPER(m.result))', ['FAIL', 'AB', 'W', 'SA']);

    $query = $this->db->get();

    if (!$query) {
        return [];
    }

    return $query->result_array();
}

 public function get_student($reg_no)
    {
        return $this->db->get_where('student', ['register_no' => $reg_no])->row();
    }
public function get_registered_subject_semester($reg_no, $subject_code, $table)
{
    $this->db->select('semester');
    $this->db->from($table);
    $this->db->where('register_no', $reg_no);
    $this->db->where('subject_code', $subject_code);
    $this->db->order_by('registration_date', 'DESC');
    $this->db->limit(1);
    $query = $this->db->get();

    $row = $query->row();
    return $row ? $row->semester : null;
}

    
	public function get_cycle_for_student_subject($reg_no, $subject_code)
{
    $this->db->select('mp.exam_registration_date');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->where('scr.register_no', $reg_no);
    $this->db->where('scr.subject_code', $subject_code);
    $this->db->order_by('mp.exam_registration_date', 'DESC');
    $this->db->limit(1);

    $query = $this->db->get();
    $row = $query->row();

    return $row ? $row->exam_registration_date : null;
}
public function get_assigned_staff_for_student($reg_no, $subject_code)
{
    
    $this->db->select('s.staffid, st.staffname');
    $this->db->from('student_course_registration s');
    $this->db->join('staff st', 's.staffid = st.staffid', 'left');
    $this->db->where('s.register_no', $reg_no);
    $this->db->where('s.subject_code', $subject_code);
    $this->db->where('s.staffid IS NOT NULL', null, false);
    
    $query = $this->db->get();
    return $query->num_rows() > 0 ? $query->row() : null;
}
*/
public function get_arrear_subjects_by_type($type, $cycle)
{
    $this->db->distinct();
    $this->db->select('sub.subject_code, sub.subject_name');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno', 'inner');
    $this->db->join('student s', 'scr.register_no = s.register_no', 'inner');
    $this->db->join('subject sub', 'scr.subject_code = sub.subject_code', 'inner');

    // Filter by subject type
    if ($type == 'Lab' || $type == 'Project') {
        $this->db->where('sub.type', $type);
    } elseif ($type == 'TCPC') {
        $this->db->where_in('sub.type', ['lit1', 'lit2', 'lit3', 'lit4', 'lit5', 'lit6', 'lit7', 'lit8']);
    }

    // Cycle filter
    if (!empty($cycle)) {
       // $this->db->where('mp.exam_registration_date', $cycle);
       $this->db->where('mp.exam_registration_date <', $cycle);

    }

    // Only subjects with arrear students
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where_in('TRIM(UPPER(m.grade))', ['RA', 'AB', 'W', 'SA']);
    $this->db->where_in('TRIM(UPPER(m.result))', ['FAIL', 'AB', 'W', 'SA']);

    // Group by subject so each subject appears once
    $this->db->group_by(['sub.subject_code', 'sub.subject_name']);

    $query = $this->db->get();
    return $query->result();
}

public function get_faculty_data() {
    $query = $this->db->select('staffid, staffname')
                      ->from('staff')
                      ->order_by('staffname', 'ASC')
                      ->get();
    return $query->result_array();
}
/*public function get_arrear_list($subject_code)
{
   
    $this->db->select('MAX(b.exam_registration_date) as max_date');
    $this->db->from('student_course_registration a');
    $this->db->join('mapping b', 'a.registration_id = b.registration_id');
    $this->db->join('marks c', 'b.dummyno = c.dummyno');
    $this->db->where('a.subject_code', $subject_code);
    $query = $this->db->get();
    $result = $query->row_array();

    $max_date = $result['max_date'];

    
    $this->db->distinct();  
    $this->db->select('
        s.register_no, 
        s.name as name,
        s.digital_id, 
        TRIM(UPPER(m.grade)) as grade, 
        TRIM(UPPER(m.result)) as result, 
        mp.exam_registration_date as cycle, 
        sub.subject_name,
        p.program_name as department_name
    ');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno', 'inner');
    $this->db->join('student s', 'scr.register_no = s.register_no', 'inner');
    $this->db->join('subject sub', 'scr.subject_code = sub.subject_code', 'inner');
    $this->db->join('program p', 's.program = p.program_id', 'left'); 

    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('mp.exam_registration_date', $max_date);
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where_in('TRIM(UPPER(m.grade))', ['RA', 'AB', 'W', 'SA']);
    $this->db->where_in('TRIM(UPPER(m.result))', ['FAIL', 'AB', 'W', 'SA']);

    $query = $this->db->get();

    if (!$query) {
        return [];
    }

    return $query->result_array();
}*/
/*public function get_arrear_list($subject_code, $cycle = null)
{
    $this->db->select('
        s.register_no, 
        s.name AS name,
        p.program_name AS department_name,
        sub.subject_code,
        sub.subject_name,
        mp.exam_registration_date AS cycle
    ');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno', 'inner');
    $this->db->join('student s', 'scr.register_no = s.register_no', 'inner');
    $this->db->join('subject sub', 'scr.subject_code = sub.subject_code', 'inner');
    $this->db->join('program p', 's.program = p.program_id', 'left');

    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where_in('TRIM(UPPER(m.grade))', ['RA', 'AB', 'W', 'SA']);
    $this->db->where_in('TRIM(UPPER(m.result))', ['FAIL', 'AB', 'W', 'SA']);

    // 🔹 Show arrears only for the selected cycle
    if (!empty($cycle)) {
        $this->db->where('mp.exam_registration_date', $cycle);
    } else {
        // fallback: use the most recent cycle for that subject
        $this->db->where('mp.exam_registration_date = (
            SELECT MAX(mp2.exam_registration_date)
            FROM mapping mp2
            JOIN student_course_registration scr2 ON mp2.registration_id = scr2.registration_id
            WHERE scr2.subject_code = scr.subject_code
        )', NULL, FALSE);
    }

    // 🔹 Group to avoid duplicates
    $this->db->group_by([
        's.register_no',
        's.name',
        'p.program_name',
        'sub.subject_code',
        'sub.subject_name',
        'mp.exam_registration_date'
    ]);

    $this->db->order_by('s.register_no', 'ASC');

    $query = $this->db->get();

    return $query->result_array();
}*/
/*public function get_arrear_list($subject_code, $cycle = null)
{
    //  Step 1: Get the previous cycle date
    $prev_cycle_row = $this->db->select('cycle_date')
    ->from('cycle')
    ->where('cycle_date <', $cycle)
    ->order_by('cycle_date', 'DESC')
    ->limit(1)
    ->get()
    ->row();

if ($prev_cycle_row) {
    $prev_cycle = $prev_cycle_row->cycle_date;
}

    // If no previous cycle found, fallback to current cycle
    $effective_cycle = $prev_cycle ?: $cycle;

    //  Step 2: Fetch arrear students for the previous cycle
    $this->db->select('
        s.register_no, 
        s.name AS name,
        p.program_name AS department_name,
        sub.subject_code,
        sub.subject_name,
        mp.exam_registration_date AS cycle
    ');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno', 'inner');
    $this->db->join('student s', 'scr.register_no = s.register_no', 'inner');
    $this->db->join('subject sub', 'scr.subject_code = sub.subject_code', 'inner');
    $this->db->join('program p', 's.program = p.program_id', 'left');

    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where_in('TRIM(UPPER(m.grade))', ['RA', 'AB', 'W', 'SA']);
    $this->db->where_in('TRIM(UPPER(m.result))', ['FAIL', 'AB', 'W', 'SA']);

    //  Use previous cycle (or fallback)
    if (!empty($effective_cycle)) {
        $this->db->where('mp.exam_registration_date', $effective_cycle);
    }

    // Avoid duplicates
    $this->db->group_by([
        's.register_no',
        's.name',
        'p.program_name',
        'sub.subject_code',
        'sub.subject_name',
        'mp.exam_registration_date'
    ]);

    $this->db->order_by('s.register_no', 'ASC');

    $query = $this->db->get();
    return $query->result_array();
}*/
public function get_arrear_list($subject_code, $cycle = null)
{
    // STEP 1: Detect the latest exam cycle (PASS or FAIL), not just FAIL
    $this->db->select('mp.exam_registration_date');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno');
    $this->db->join('student s', 'scr.register_no = s.register_no');

    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('TRIM(LOWER(s.status))', 'active');

    if ($cycle) {
        $this->db->where('mp.exam_registration_date <=', $cycle);
    }

    $this->db->order_by('mp.exam_registration_date', 'DESC');
    $this->db->limit(1);

    $latest_cycle = $this->db->get()->row();
    $effective_cycle = $latest_cycle ? $latest_cycle->exam_registration_date : $cycle;


    // STEP 2: Get all students' LAST ATTEMPT in that cycle
    $this->db->select('
        s.register_no,
        s.name,
        p.program_name AS department_name,
        sub.subject_code,
        sub.subject_name,
        mp.exam_registration_date AS cycle,
        TRIM(UPPER(m.result)) AS result
    ');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno');
    $this->db->join('student s', 'scr.register_no = s.register_no');
    $this->db->join('subject sub', 'scr.subject_code = sub.subject_code');
    $this->db->join('program p', 's.program = p.program_id', 'left');

    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where('mp.exam_registration_date', $effective_cycle);

    $this->db->group_by([
        's.register_no',
        's.name',
        'p.program_name',
        'sub.subject_code',
        'sub.subject_name',
        'mp.exam_registration_date',
        'm.result'
    ]);

    $this->db->order_by('s.register_no', 'ASC');

    $query = $this->db->get();
    $list = $query->result_array();


    // STEP 3: Remove students who passed in this latest cycle
    $arrear_students = [];

    foreach ($list as $row) {

        if ($row['result'] === "PASS") {
            // DON'T ADD → passed already, not arrear
            continue;
        }

        // FAIL / AB / W / SA → add to arrears
        $arrear_students[] = $row;
    }

    return $arrear_students;
}



 public function get_student($reg_no)
    {
        return $this->db->get_where('student', ['register_no' => $reg_no])->row();
    }
public function get_registered_subject_semester($reg_no, $subject_code, $table)
{
    $this->db->select('semester');
    $this->db->from($table);
    $this->db->where('register_no', $reg_no);
    $this->db->where('subject_code', $subject_code);
    $this->db->order_by('registration_date', 'DESC');
    $this->db->limit(1);
    $query = $this->db->get();

    $row = $query->row();
    return $row ? $row->semester : null;
}

    
	public function get_cycle_for_student_subject($reg_no, $subject_code)
{
    $this->db->select('mp.exam_registration_date');
    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->where('scr.register_no', $reg_no);
    $this->db->where('scr.subject_code', $subject_code);
    $this->db->order_by('mp.exam_registration_date', 'DESC');
    $this->db->limit(1);

    $query = $this->db->get();
    $row = $query->row();

    return $row ? $row->exam_registration_date : null;
}
/*public function get_assigned_staff_for_student($reg_no, $subject_code)
{
    
    $this->db->select('s.staffid, st.staffname');
    $this->db->from('student_course_registration s');
    $this->db->join('staff st', 's.staffid = st.staffid', 'left');
    $this->db->where('s.register_no', $reg_no);
    $this->db->where('s.subject_code', $subject_code);
    $this->db->where('s.staffid IS NOT NULL', null, false);
    
    $query = $this->db->get();
    return $query->num_rows() > 0 ? $query->row() : null;
}*/
/*public function get_assigned_staff_for_student($reg_no, $subject_code, $cycle)
{
    $this->db->select('sublink.staffid, st.staffname');
    $this->db->from('sublink');
    $this->db->join('staff st', 'st.staffid = sublink.staffid', 'left');
    $this->db->where([
        'sublink.subcode' => $subject_code,
        'sublink.cycle'   => $cycle
    ]);
    $this->db->limit(1);
    return $this->db->get()->row();
}*/
public function get_assigned_staff_for_student($reg_no, $subject_code, $cycle)
{
    // 1️⃣ First try student_course_registration (specific to student)
    $this->db->select('scr.staffid, st.staffname');
    $this->db->from('student_course_registration scr');
    $this->db->join('staff st', 'st.staffid = scr.staffid', 'left');
    $this->db->where([
        'scr.register_no' => $reg_no,
        'scr.subject_code' => $subject_code
    ]);
    $this->db->order_by('scr.registration_date', 'DESC');
    $this->db->limit(1);
    $result = $this->db->get()->row();

    if ($result) return $result;

    // 2️⃣ If not found there, check sublink (for the same subject & cycle)
    $this->db->select('sublink.staffid, st.staffname');
    $this->db->from('sublink');
    $this->db->join('staff st', 'st.staffid = sublink.staffid', 'left');
    $this->db->where([
        'sublink.subcode' => $subject_code,
        'sublink.cycle'   => $cycle
    ]);
    $this->db->limit(1);
    return $this->db->get()->row();
}



/*public function get_lab_internal_claim_table($cycle, $option_type, $program_type, $startdate = null, $enddate = null)
{
    $this->db->select('*')->from('lab_claim');

    if (!empty($cycle)) {
        $this->db->where('cycle', $cycle);
    }

    if (!empty($startdate) && !empty($enddate)) {
        $this->db->where("DATE(exam_date) BETWEEN '$startdate' AND '$enddate'");
    }

    $ug_programs = ['1001','1002','1003','3001','3002','3003','5001','5002'];
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];

    if ($program_type === 'UG') {
        $this->db->where_in('program', $ug_programs);
    } elseif ($program_type === 'PG') {
        $this->db->where_in('program', $pg_programs);
    }

    $this->db->order_by('semester ASC, subject_code ASC, program ASC');
    $result = $this->db->get()->result();

    $cycle_display = '';
    if (!empty($cycle)) {
        $month = date('F', strtotime($cycle));
        $year = date('Y', strtotime($cycle));

        if ($month == 'November' || $month == 'December') {
            $cycle_display = 'November / December ' . $year;
        } elseif ($month == 'April' || $month == 'May') {
            $cycle_display = 'April / May ' . $year;
        } else {
            $cycle_display = $month . ' ' . $year;
        }
    }

    $output = '
    <div style="text-align: center; font-family: Arial, sans-serif; margin-bottom: 20px;">
        <h2 style="margin: 0;">Sri Sivasubramaniyan Nadar College of Engineering, KALAVAKKAM - 603 110</h2>
        <p style="margin: 5px 0;"><em>(An Autonomous Institution, Affiliated to Anna University, Chennai)</em></p>
        <p style="margin: 5px 0; font-weight: bold;">END SEMESTER EXAMINATIONS - ' . $cycle_display . '</p>
        <p style="margin: 5px 0; font-weight: bold;">PRACTICAL EXAMINATIONS - ALL SEM UG, PG & MBA</p>
        <p style="margin: 5px 0; font-weight: bold;">INTERNAL EXAMINER, SKILLED ASST. & LAB ASST. CLAIM </p>
    </div>';

    $output .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Sl No</th>
            <th>Date</th>
            <th>Program</th>
            <th>Semester</th>
            <th>Subject Code</th>
            <th style="width: 80px;">No.of Candidates Registered</th>
            <th style="width: 80px;">No.of Candidates Examined</th>
            <th>Name of the Faculty/Staff</th>
            <th>EMP. Code</th>
            <th>Internal/Skilled Assistant/Lab Assistant</th>
            <th>Total</th>
            <th>Total Lab Amount</th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody>';

    if (!empty($result)) {
        $i = 1;
        $total_staff_amount = 0;
        $grand_total_amount = 0;

        foreach ($result as $row) {
            $common_data = [
                'date' => date('d-m-Y', strtotime($row->exam_date)),
                'subject_code' => $row->subject_code,
                'total_strength' => $row->total_strength,
                'examined' => $row->examined,
                'cycle' => $row->cycle,
                'program' => $row->program,
                'semester' => $row->semester,
                'total_amount' => $row->total_amount
            ];

            $grand_total_amount += $row->total_amount;

            $this->db->select('markid');
            $this->db->from('sublink');
            $this->db->where([
                'program' => $row->program,
                'batch' => $row->batch,
                'regulation' => $row->regulation,
                'section' => $row->section,
                'subcode' => $row->subject_code,
                'staffid' => $row->internal_examiner,
                'cycle' => $row->cycle
            ]);
            $markid_data = $this->db->get()->row();

            $mark_count = 0;
            $total_students = $row->examined;

            if ($markid_data) {
                $markid = $markid_data->markid;
                $mark_tables = ['esemlab_marks', 'endsem_tcpc_lab_marks', 'esem_arrearlab_marks'];

                foreach ($mark_tables as $tbl) {
                    $this->db->from($tbl);
                    $this->db->where('markid', $markid);
                    $this->db->where('staffid', $row->internal_examiner);
                    $this->db->group_start();
                    $this->db->where('marks IS NOT NULL', null, false);
                    $this->db->where('marks != ""');
                    $this->db->group_end();
                    $mark_count += $this->db->count_all_results();
                }

                $remarks = ($mark_count == $total_students)
                    ? 'Completed'
                    : 'Incomplete (' . ($total_students - $mark_count) . ' students)';
            } else {
                $remarks = 'Mark ID not found';
            }

            $staffs = [
                ['role' => 'Internal', 'empcode' => $row->internal_examiner, 'amount' => $row->internal_examiner_amount],
                ['role' => 'Skilled Assistant', 'empcode' => $row->skilled_assistant, 'amount' => $row->skilled_assistant_amount],
                ['role' => 'Lab Assistant', 'empcode' => $row->lab_assistant, 'amount' => $row->lab_assistant_amount],
            ];

            foreach ($staffs as $staff) {
                $staff_info = $this->get_staff_info($staff['empcode']);
                if (!$staff_info) continue;

                $output .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . $common_data['date'] . '</td>
                    <td>' . $common_data['program'] . '</td>
                    <td>' . $common_data['semester'] . '</td>
                    <td>' . $common_data['subject_code'] . '</td>
                    <td>' . $common_data['total_strength'] . '</td>
                    <td>' . $common_data['examined'] . '</td>
                    <td>' . $staff_info['name'] . '</td>
                    <td>' . $staff_info['staffid'] . '</td>
                    <td>' . $staff['role'] . '</td>
                    <td>' . number_format($staff['amount'], 0, '', '') . '</td>
                    <td>' . $common_data['total_amount'] . '</td>
                    <td>' . $remarks . '</td>
                </tr>';

                $total_staff_amount += $staff['amount'];
            }
        }

        // Grand Total Row
        $output .= '<tr>
            <td colspan="10" style="text-align:right; font-weight:bold;">Grand Total</td>
            <td style="font-weight:bold;">' . number_format($total_staff_amount, 0, '', '') . '</td>
            <td style="font-weight:bold;">' . number_format($grand_total_amount, 0, '', '') . '</td>
            <td></td>
        </tr>';
    } else {
        $output .= '<tr><td colspan="13">No data available.</td></tr>';
    }

    $output .= '</tbody></table>';
    return $output;
}




public function get_staff_info($empcode) {
    $query = $this->db->get_where('staff', ['staffid' => $empcode]);
    if ($query->num_rows() > 0) {
        $row = $query->row();
        return ['name' => $row->staffname, 'staffid' => $row->staffid];
    } else {
        return ['name' => 'Unknown', 'staffid' => $empcode];
    }
}

public function get_project_internal_claim_table($cycle, $option_type, $startdate = null, $enddate = null, $program_type = null)
{
    $this->db->select('*')->from('project_claim');

    if (!empty($cycle)) {
        $this->db->where('cycle', $cycle);
    }

    if (!empty($startdate) && !empty($enddate)) {
        $this->db->where("DATE(exam_date) BETWEEN '$startdate' AND '$enddate'");
    }

    $ug_programs = ['1001','1002','1003','3001','3002','3003','5001','5002'];
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];

    if ($program_type === 'UG') {
        $this->db->where_in('program', $ug_programs);
    } elseif ($program_type === 'PG') {
        $this->db->where_in('program', $pg_programs);
    }

    $this->db->order_by('exam_date', 'ASC');
    $result = $this->db->get()->result();

    $month = !empty($cycle) ? date('F', strtotime($cycle)) : '';
    $year = !empty($cycle) ? date('Y', strtotime($cycle)) : '';
    $cycle_display = ($month == 'November' || $month == 'December') ? "November / December $year" :
                     (($month == 'April' || $month == 'May') ? "April / May $year" : "$month $year");

    $output = '';

 if ($program_type === 'PG') {
    $output .= '
    <div style="text-align: center; font-family: Arial, sans-serif; margin-bottom: 20px;">
        <h2 style="margin: 0;">SSN COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</h2>
        <p style="margin: 5px 0;"><em>(An Autonomous Institution, Affiliated to Anna University, Chennai)</em></p>
        <p style="margin: 5px 0; font-weight: bold;">END SEMESTER EXAMINATIONS , ' . strtoupper($cycle_display) . '</p>
        <p style="margin: 5px 0; font-weight: bold;">PRACTICAL EXAMINATIONS - PG (M.E./M.TECH. & M.B.A) IV SEM PROJECT WORK CLAIM  </p>
    </div>';

    $output .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Sl. No</th>
            <th>Date</th>
            <th>Subject Code</th>
            <th>No. of Candidates Registered</th>
            <th>No. of Candidates Examined</th>
            <th>Name of the Internal Examiner/Supervisor</th>
            <th>Employee Code</th>
            <th>Internal Examiner</th>
            <th>Supervisor</th>
            <th>Total (Rs.)</th>
        </tr>
    </thead>
    <tbody>';

    $i = 1;
    $grand_internal_total = 0;
    $grand_supervisor_total = 0;

    if (!empty($result)) {
        foreach ($result as $row) {
            $internal_info = $this->get_staff_info($row->internal_examiner);
            $total_internal = $row->internal_examiner_amount;
            $total_supervisor = $row->supervisor_amount;

            $grand_internal_total += $total_internal;
            $grand_supervisor_total += $total_supervisor;

            // Internal Examiner row
            $output .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . date('d.m.Y', strtotime($row->exam_date)) . '</td>
                <td>' . $row->subject_code . '</td>
                <td>' . $row->total_strength . '</td>
                <td>' . $row->examined . '</td>
                <td>' . $internal_info['name'] . '</td>
                <td>' . $internal_info['staffid'] . '</td>
                <td>' . $total_internal . '</td>
                <td></td>
                <td>' . $total_internal . '</td>
            </tr>';

            // Supervisor(s)
            $supervisors = explode(',', $row->supervisor);
            $counts = explode(',', $row->supervisor_examiner_student_count);
            $total_students = array_sum($counts);

            foreach ($supervisors as $index => $supervisor_id) {
                $supervisor_id = trim($supervisor_id);
                $student_count = isset($counts[$index]) ? (int)$counts[$index] : 0;

                $amount = ($total_students > 0) ? round(($row->supervisor_amount / $total_students) * $student_count, 2) : 0;

                $staff_info = $this->get_staff_info($supervisor_id);

                $output .= '<tr>
                    <td>' . $i++ . '</td>
                    <td></td>
                    <td></td>
                    <td>' . $student_count . '</td>
                    <td>' . $student_count . '</td>
                    <td>' . $staff_info['name'] . '</td>
                    <td>' . $staff_info['staffid'] . '</td>
                    <td></td>
                    <td>' . $amount . '</td>
                    <td>' . $amount . '</td>
                </tr>';
            }
        }

        // Grand Total Row
        $output .= '<tr style="font-weight:bold; background-color:#f0f0f0;">
            <td colspan="7" align="right">Total</td>
            <td>' . number_format($grand_internal_total) . '</td>
            <td>' . number_format($grand_supervisor_total) . '</td>
            <td>' . number_format($grand_internal_total + $grand_supervisor_total) . '</td>
        </tr>';

    } else {
        $output .= '<tr><td colspan="10">No data available.</td></tr>';
    }

    $output .= '</tbody></table>';
}

 else {
        // UG Table
        $output .= '
        <div style="text-align: center; font-family: Arial, sans-serif; margin-bottom: 20px;">
            <h2 style="margin: 0;">Sri Sivasubramaniyan Nadar College of Engineering, KALAVAKKAM - 603 110</h2>
            <p style="margin: 5px 0;"><em>(An Autonomous Institution, Affiliated to Anna University, Chennai)</em></p>
            <p style="margin: 5px 0; font-weight: bold;">END SEMESTER EXAMINATIONS - ' . $cycle_display . '</p>
            <p style="margin: 5px 0; font-weight: bold;">PRACTICAL EXAMINATIONS - UG/PG PROJECT WORK CLAIM </p>
        </div>';

        $output .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sl No</th>
                <th>Date</th>
                <th>Subject Code</th>
                <th>No.of Candidates Registered</th>
                <th>No.of Candidates Examined</th>
                <th>Name of the Internal Examiner/Supervisor</th>
                <th>EMP Code</th>
                <th>Internal Examiner Amount (Rs.)</th>
                <th>Supervisor Amount (Rs.)</th>
                <th>Total Amount (Rs.)</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>';

        $i = 1;
        $total_internal_examiner = 0;
        $total_supervisor = 0;
        $total_total_amount = 0;

        if (!empty($result)) {
            foreach ($result as $row) {
                $date = date('d-m-Y', strtotime($row->exam_date));
                $total = $row->internal_examiner_amount + $row->supervisor_amount;

                // Check mark entries
                $this->db->select('markid')->from('sublink')->where([
                    'batch' => $row->batch,
                    'regulation' => $row->regulation,
                    'section' => $row->section,
                    'subcode' => $row->subject_code,
                    'staffid' => $row->internal_examiner,
                    'cycle' => $row->cycle
                ]);
                $markids = $this->db->get()->result();

                $total_mark_entries = 0;
                $mark_tables = ['esemlab_marks', 'endsem_tcpc_lab_marks', 'esem_arrearlab_marks'];
                foreach ($markids as $markid_row) {
                    foreach ($mark_tables as $tbl) {
                        $this->db->from($tbl);
                        $this->db->where('markid', $markid_row->markid);
                        $this->db->where('staffid', $row->internal_examiner);
                        $this->db->group_start();
                        $this->db->where('marks IS NOT NULL', null, false);
                        $this->db->where("TRIM(marks) !=", "");
                        $this->db->group_end();
                        $total_mark_entries += $this->db->count_all_results();
                        $this->db->reset_query();
                    }
                }

                $remarks = ($total_mark_entries == $row->examined) ? 'Completed' : 'Incomplete';

                $staffs = [
                    [
                        'role' => 'Internal Examiner',
                        'empcode' => $row->internal_examiner,
                        'amount' => $row->internal_examiner_amount
                    ],
                    [
                        'role' => 'Supervisor',
                        'empcode' => $row->supervisor,
                        'amount' => $row->supervisor_amount
                    ]
                ];

                foreach ($staffs as $staff) {
                    $staff_info = $this->get_staff_info($staff['empcode']);

                    if ($staff['role'] === 'Internal Examiner') {
                        $output .= '<tr>
                            <td>' . $i++ . '</td>
                            <td>' . $date . '</td>
                            <td>' . $row->subject_code . '</td>
                            <td>' . $row->total_strength . '</td>
                            <td>' . $row->examined . '</td>
                            <td>' . $staff_info['name'] . '</td>
                            <td>' . $staff_info['staffid'] . '</td>
                            <td>' . $staff['amount'] . '</td>';
                    } else {
                        $output .= '<td>' . $staff['amount'] . '</td>
                            <td>' . ($row->internal_examiner_amount + $row->supervisor_amount) . '</td>
                            <td>' . $remarks . '</td>
                        </tr>';
                    }
                }

                $total_internal_examiner += $row->internal_examiner_amount;
                $total_supervisor += $row->supervisor_amount;
                $total_total_amount += $total;
            }

            $output .= '<tr style="font-weight: bold; background-color: #f0f0f0;">
                <td colspan="7" style="text-align: right;">Total</td>
                <td>' . $total_internal_examiner . '</td>
                <td>' . $total_supervisor . '</td>
                <td>' . $total_total_amount . '</td>
                <td></td>
            </tr>';
        } else {
            $output .= '<tr><td colspan="11">No data available.</td></tr>';
        }

        $output .= '</tbody></table>';
    }

    return $output;
}


public function get_project_external_claim_table($cycle, $option_type, $startdate = null, $enddate = null,$program_type = null) {
    $this->db->select('p.*, s.subject_name');
    $this->db->from('project_claim p');
    $this->db->join('subject s', 's.subject_code = p.subject_code', 'left');

    if (!empty($cycle)) {
        $this->db->where('p.cycle', $cycle);
    }
	if (!empty($startdate) && !empty($enddate)) {
    $this->db->where("DATE(p.exam_date) BETWEEN '$startdate' AND '$enddate'");
}
 $ug_programs = ['1001','1002','1003','3001','3002','3003','5001','5002'];
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];

    if ($program_type === 'UG') {
        $this->db->where_in('program', $ug_programs);
    } elseif ($program_type === 'PG') {
        $this->db->where_in('program', $pg_programs);
    }

    $this->db->order_by('p.exam_date', 'ASC'); 
    $result = $this->db->get()->result();

    $cycle_display = '';
    if (!empty($cycle)) {
        $month = date('F', strtotime($cycle));
        $year = date('Y', strtotime($cycle));
        if ($month == 'November' || $month == 'December') {
            $cycle_display = 'November / December ' . $year;
        } elseif ($month == 'April' || $month == 'May') {
            $cycle_display = 'April / May ' . $year;
        } else {
            $cycle_display = $month . ' ' . $year;
        }
    }

    $output = '
        <div style="text-align:center; font-family:Arial, sans-serif; margin-bottom: 10px;">
            <h3 style="margin: 0;">Sri Sivasubramaniyan Nadar College of Engineering, KALAVAKKAM - 603 110</h3>
            <p style="margin: 2px 0;">(An Autonomous Institution, Affiliated to Anna University, Chennai)</p>
            <p style="margin: 2px 0; font-weight: bold;">Remuneration to the External Examiners - ' . $cycle_display . '</p>
            <p style="margin: 2px 0; font-weight: bold;">All Semester UG/PG Project Work Viva Claim - Payment Details - External Examiners </p>
        </div>';

    $output .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th rowspan="2" style="width:4%;">Sl No</th>
            <th rowspan="2" style="width:9%;">Date of Exam</th>
            <th rowspan="2" style="width:10%;">Subject Code</th>
            <th rowspan="2" style="width:18%;">Subject Name</th> 
            <th rowspan="2" style="width:10%;">No. of Students / Batches Examined</th> 
            <th rowspan="2" style="width:14%;">Name of the External Examiner</th>
            <th colspan="5" style="width:32%; text-align:center;">Account Details</th>
            <th rowspan="2" style="width:9%;">Amount (Rs.)</th> 
        </tr>
        <tr>
            <th style="width:8%;">PAN No</th>
            <th style="width:6%;">Account No</th>

            <th style="width:8%;">Name of the Bank</th>
            <th style="width:6%;">Branch</th>
            <th style="width:6%;">IFSC Code</th>
        </tr>
    </thead>
    <tbody>';

    $total_amount = 0;
    if (!empty($result)) {
        $i = 1;
        foreach ($result as $row) {
            $examined_batches = $row->examined . ' / ' . $row->no_of_batch;
            $amount = (float)$row->external_examiner_amount_total;
            $total_amount += $amount;

            $output .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . date('d-m-Y', strtotime($row->exam_date)) . '</td>
                <td>' . $row->subject_code . '</td>
                <td>' . $row->subject_name . '</td>
                <td>' . $examined_batches . '</td>
                <td>' . $row->name . '</td>
				<td>' . $row->pan . '</td>
                <td>' . $row->acno . '</td>
                <td>' . $row->bank . '</td>
                <td>' . $row->branch . '</td>
                <td>' . $row->ifsc . '</td>
                <td>' . number_format($amount, 0, '', '') . '</td>

            </tr>';
        }

      
        $output .= '<tr>
    <td colspan="11" style="text-align:right; font-weight:bold;">Total</td>
    <td style="font-weight:bold;">' . number_format($total_amount, 0, '', '') . '</td>
</tr>';

    } else {
        $output .= '<tr><td colspan="11">No data available.</td></tr>';
    }

    $output .= '</tbody></table>';
    return $output;
}

public function get_project_external_claim_table_pg($cycle, $option_type, $startdate = null, $enddate = null) {
    $this->db->select('*');
    $this->db->from('project_claim');

    
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];
    $this->db->where_in('program', $pg_programs);

    if (!empty($cycle)) {
        $this->db->where('cycle', $cycle);
    }

    if (!empty($startdate) && !empty($enddate)) {
        $this->db->where("exam_date BETWEEN '$startdate' AND '$enddate'");
    }

    $this->db->order_by('exam_date', 'ASC');
    $result = $this->db->get()->result();

    
    $cycle_display = '';
    if (!empty($cycle)) {
        $month = date('F', strtotime($cycle));
        $year = date('Y', strtotime($cycle));
        if ($month == 'November' || $month == 'December') {
            $cycle_display = 'November / December ' . $year;
        } elseif ($month == 'April' || $month == 'May') {
            $cycle_display = 'April / May ' . $year;
        } else {
            $cycle_display = $month . ' ' . $year;
        }
    }

  
    $output = '
    <div style="text-align:center; font-family:Arial, sans-serif; margin-bottom: 10px;">
        <h3 style="margin: 0;">Sri Sivasubramaniyan Nadar College of Engineering, Kalavakkam - 603 110</h3>
        <p style="margin: 2px 0;">(An Autonomous Institution, Affiliated to Anna University, Chennai)</p>
        <p style="margin: 2px 0;">End Semester Theory Examinations - <strong>' . $cycle_display . '</strong></p>
        <p style="margin: 2px 0; font-weight: bold;">Payment Details - PG IV Sem Project Work Claim</p>
    </div>';

    $output .= '
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th rowspan="2">Sl.No</th>
                <th rowspan="2">Date</th>
                <th rowspan="2">Subject Code</th>
                <th rowspan="2">Name of the Examiner</th>
                <th colspan="5" style="text-align:center;">Account Detail</th> 
                <th rowspan="2">No. of Students</th>
                <th rowspan="2">Viva-voce / Supervisor</th>
                <th rowspan="2">Evaluation of Thesis</th>
                <th rowspan="2">Allowance</th>
                <th rowspan="2">Total (Rs.)</th>
            </tr>
            <tr>
                <th>PAN</th>
                <th>Account No</th>
                <th>Bank</th>
                <th>Branch</th>
                <th>IFSC</th>
            </tr>
        </thead>
        <tbody>';

    $total_all = 0;
    if (!empty($result)) {
        $i = 1;
        foreach ($result as $row) {
            $viva = (float)$row->external_examiner_viva_voce_amount ?? 0;
            $thesis = (float)$row->external_examiner_thesis_amount ?? 0;
            $allowance = (float)$row->external_examiner_allowance_amount ?? 0;
            $total = $viva + $thesis + $allowance;

            $total_all += $total;

            $output .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . date('d-m-Y', strtotime($row->exam_date)) . '</td>
                <td>' . $row->subject_code . '</td>
                <td>' . $row->name . '</td>
                <td>' . $row->pan . '</td>
                <td>' . $row->acno . '</td>
                <td>' . $row->bank . '</td>
                <td>' . $row->branch . '</td>
                <td>' . $row->ifsc . '</td>
                <td>' . $row->examined . '</td>
                <td>' . number_format($viva) . '</td>
                <td>' . number_format($thesis) . '</td>
                <td>' . number_format($allowance) . '</td>
                <td>' . number_format($total) . '</td>
            </tr>';
        }

        $output .= '<tr>
            <td colspan="13" style="text-align:right; font-weight:bold;">Total</td>
            <td style="font-weight:bold;">' . number_format($total_all) . '</td>
        </tr>';

    } else {
        $output .= '<tr><td colspan="14">No records found.</td></tr>';
    }

    $output .= '</tbody></table>';
    return $output;
}*/
public function get_lab_internal_claim_table($cycle, $option_type, $program_type, $startdate = null, $enddate = null)
{
    $this->db->select('*')->from('lab_claim');

    if (!empty($cycle)) {
        $this->db->where('cycle', $cycle);
    }

    if (!empty($startdate) && !empty($enddate)) {
        $this->db->where("DATE(exam_date) BETWEEN '$startdate' AND '$enddate'");
    }

    $ug_programs = ['1001','1002','1003','3001','3002','3003','5001','5002','1000'];
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];

    if ($program_type === 'UG') {
        $this->db->where_in('program', $ug_programs);
    } elseif ($program_type === 'PG') {
        $this->db->where_in('program', $pg_programs);
    }

    $this->db->order_by('semester ASC, subject_code ASC, program ASC');
    $result = $this->db->get()->result();

    $cycle_display = '';
    if (!empty($cycle)) {
        $month = date('F', strtotime($cycle));
        $year = date('Y', strtotime($cycle));

        if ($month == 'November' || $month == 'December') {
            $cycle_display = 'November / December ' . $year;
        } elseif ($month == 'April' || $month == 'May') {
            $cycle_display = 'April / May ' . $year;
        } else {
            $cycle_display = $month . ' ' . $year;
        }
    }

    $output = '
    <div style="text-align:center;font-family:Arial;margin-bottom:20px;">
        <h2>Sri Sivasubramaniyan Nadar College of Engineering, KALAVAKKAM - 603 110</h2>
        <p><em>(An Autonomous Institution, Affiliated to Anna University, Chennai)</em></p>
        <p><b>END SEMESTER EXAMINATIONS - '.$cycle_display.'</b></p>
        <p><b>PRACTICAL EXAMINATIONS - ALL SEM UG, PG & MBA</b></p>
        <p><b>INTERNAL EXAMINER, SKILLED ASST. & LAB ASST. CLAIM</b></p>
    </div>';

    $output .= '
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sl No</th>
                <th>Date</th>
                <th>Program</th>
                <th>Semester</th>
                <th>Subject Code</th>
                <th>Batch</th>
                <th>Mark ID</th>
                <th>No.of Candidates Registered</th>
                <th>No.of Candidates Examined</th>
                <th>No.of Candidates Absent</th>
                <th>Name of the Faculty/Staff</th>
                <th>EMP. Code</th>
                <th>Role</th>
                <th>Amount</th>
                <th>Total Lab Amount</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>';

    if (!empty($result)) {
        $i = 1;
        $total_staff_amount = 0;
        $grand_total_amount = 0;

        foreach ($result as $row) {

            /** COMMON FIELDS **/
            $absent_count = $row->total_strength - $row->examined;

            $grand_total_amount += $row->total_amount;

            /** FETCH MARKID + BATCH **/
            $this->db->select('markid, batch');
            $this->db->from('sublink');
            $this->db->where([
                'program' => $row->program,
                'batch' => $row->batch,
                'regulation' => $row->regulation,
                'section' => $row->section,
                'subcode' => $row->subject_code,
                'staffid' => $row->internal_examiner,
                'cycle' => $row->cycle
            ]);
            $markid_data = $this->db->get()->row();

            $markid = $markid_data->markid ?? '';
            $batch = $markid_data->batch ?? '';

            /** MARK COUNT LOGIC **/
            $mark_count = 0;
            $total_students = $row->examined;

            if ($markid_data) {
                $mark_tables = ['esemlab_marks', 'endsem_tcpc_lab_marks', 'esem_arrearlab_marks'];

                foreach ($mark_tables as $tbl) {
                    $this->db->from($tbl);
                    $this->db->where('markid', $markid);
                    $this->db->where('staffid', $row->internal_examiner);
                    $this->db->group_start();
                    $this->db->where('marks IS NOT NULL', null, false);
                    $this->db->where('marks != ""');
                    $this->db->group_end();
                    $mark_count += $this->db->count_all_results();
                }

                // Marks logic
                if ($mark_count == 0) {
                    $remarks = 'Completed';
                } elseif ($mark_count == $total_students) {
                    $remarks = 'Completed';
                } else {
                    $remarks = 'Incomplete (' . ($total_students - $mark_count) . ' students)';
                }

            } else {
                $remarks = 'Completed';
            }

            $staffs = [
                ['role' => 'Internal', 'empcode' => $row->internal_examiner, 'amount' => $row->internal_examiner_amount],
                ['role' => 'Skilled Assistant', 'empcode' => $row->skilled_assistant, 'amount' => $row->skilled_assistant_amount],
                ['role' => 'Lab Assistant', 'empcode' => $row->lab_assistant, 'amount' => $row->lab_assistant_amount],
            ];

            foreach ($staffs as $staff) {
                $staff_info = $this->get_staff_info($staff['empcode']);
                if (!$staff_info) continue;

                $output .= '
                <tr>
                    <td>'.$i++.'</td>
                    <td>'.date('d-m-Y', strtotime($row->exam_date)).'</td>
                    <td>'.$row->program.'</td>
                    <td>'.$row->semester.'</td>
                    <td>'.$row->subject_code.'</td>
                    <td>'.$batch.'</td>
                    <td>'.$markid.'</td>
                    <td>'.$row->total_strength.'</td>
                    <td>'.$row->examined.'</td>
                    <td>'.$absent_count.'</td>
                    <td>'.$staff_info['name'].'</td>
                    <td>'.$staff_info['staffid'].'</td>
                    <td>'.$staff['role'].'</td>
                    <td>'.number_format($staff['amount'], 0, '', '').'</td>
                    <td>'.$row->total_amount.'</td>
                    <td>'.$remarks.'</td>
                </tr>';

                $total_staff_amount += $staff['amount'];
            }
        }

       
    } else {
        $output .= '<tr><td colspan="16">No data available.</td></tr>';
    }

    $output .= '</tbody></table>';
    return $output;
}



public function get_staff_info($empcode) {
    $query = $this->db->get_where('staff', ['staffid' => $empcode]);
    if ($query->num_rows() > 0) {
        $row = $query->row();
        return ['name' => $row->staffname, 'staffid' => $row->staffid];
    } else {
        return ['name' => 'Unknown', 'staffid' => $empcode];
    }
}

public function get_project_internal_claim_table($cycle, $option_type, $startdate = null, $enddate = null, $program_type = null)
{
    $this->db->select('*')->from('project_claim');

    if (!empty($cycle)) {
        $this->db->where('cycle', $cycle);
    }

    if (!empty($startdate) && !empty($enddate)) {
        $this->db->where("DATE(exam_date) BETWEEN '$startdate' AND '$enddate'");
    }

    $ug_programs = ['1001','1002','1003','3001','3002','3003','5001','5002'];
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];

    if ($program_type === 'UG') {
        $this->db->where_in('program', $ug_programs);
    } elseif ($program_type === 'PG') {
        $this->db->where_in('program', $pg_programs);
    }

    $this->db->order_by('exam_date', 'ASC');
    $result = $this->db->get()->result();

    $month = !empty($cycle) ? date('F', strtotime($cycle)) : '';
    $year = !empty($cycle) ? date('Y', strtotime($cycle)) : '';
    $cycle_display = ($month == 'November' || $month == 'December') ? "November / December $year" :
                     (($month == 'April' || $month == 'May') ? "April / May $year" : "$month $year");

    $output = '';

    // ======================================================================
    //                            PG TABLE
    // ======================================================================
    if ($program_type === 'PG') {

        $output .= '
        <div style="text-align: center; font-family: Arial; margin-bottom: 20px;">
            <h2 style="margin:0;">SSN COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</h2>
            <p><em>(An Autonomous Institution, Affiliated to Anna University)</em></p>
            <p style="font-weight:bold;">END SEMESTER EXAMINATIONS , ' . strtoupper($cycle_display) . '</p>
            <p style="font-weight:bold;">PRACTICAL EXAMINATIONS - PG PROJECT WORK CLAIM</p>
        </div>';

        $output .= '
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sl. No</th>
                <th>Date</th>
                <th>Subject Code</th>
                <th>Mark ID</th>
                <th>Batch</th>
                <th>No. Registered</th>
                <th>No. Examined</th>
                <th>No. Absent</th>
                <th>Name</th>
                <th>Employee Code</th>
                <th>Internal Examiner</th>
                <th>Supervisor</th>
                <th>Total (Rs.)</th>
            </tr>
        </thead>
        <tbody>';

        $i = 1;
        $grand_internal_total = 0;
        $grand_supervisor_total = 0;

        if (!empty($result)) {
            foreach ($result as $row) {

                // ----- markid lookup -----
                $this->db->select('markid');
                $this->db->from('sublink');
                $this->db->where([
                    'batch' => $row->batch,
                    'regulation' => $row->regulation,
                    'section' => $row->section,
                    'subcode' => $row->subject_code,
                    'staffid' => $row->internal_examiner,
                    'cycle' => $row->cycle
                ]);
                $mark_row = $this->db->get()->row();
                $markid = $mark_row->markid ?? '';

                $absent = $row->total_strength - $row->examined;

                $internal_info = $this->get_staff_info($row->internal_examiner);
                $total_internal = $row->internal_examiner_amount;
                $total_supervisor = $row->supervisor_amount;

                $grand_internal_total += $total_internal;
                $grand_supervisor_total += $total_supervisor;

                // INTERNAL EXAMINER ROW
                $output .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . date('d.m.Y', strtotime($row->exam_date)) . '</td>
                    <td>' . $row->subject_code . '</td>
                    <td>' . $markid . '</td>
                    <td>' . $row->batch . '</td>
                    <td>' . $row->total_strength . '</td>
                    <td>' . $row->examined . '</td>
                    <td>' . $absent . '</td>
                    <td>' . $internal_info['name'] . '</td>
                    <td>' . $internal_info['staffid'] . '</td>
                    <td>' . $total_internal . '</td>
                    <td></td>
                    <td>' . $total_internal . '</td>
                </tr>';

                // SUPERVISORS
                $supervisors = explode(',', $row->supervisor);
                $counts = explode(',', $row->supervisor_examiner_student_count);
                $total_students = array_sum($counts);

                foreach ($supervisors as $index => $supervisor_id) {
                    $supervisor_id = trim($supervisor_id);
                    $student_count = (int)($counts[$index] ?? 0);

                    $amount = ($total_students > 0)
                        ? round(($row->supervisor_amount / $total_students) * $student_count, 2)
                        : 0;

                    $staff_info = $this->get_staff_info($supervisor_id);

                    $output .= '<tr>
                        <td>' . $i++ . '</td>
                        <td></td>
                        <td></td>
                        <td>' . $markid . '</td>
                        <td>' . $row->batch . '</td>
                        <td>' . $student_count . '</td>
                        <td>' . $student_count . '</td>
                        <td>' . (0) . '</td>
                        <td>' . $staff_info['name'] . '</td>
                        <td>' . $staff_info['staffid'] . '</td>
                        <td></td>
                        <td>' . $amount . '</td>
                        <td>' . $amount . '</td>
                    </tr>';
                }
            }

            $output .= '<tr style="font-weight:bold; background:#f0f0f0;">
                <td colspan="10" align="right">Total</td>
                <td>' . number_format($grand_internal_total) . '</td>
                <td>' . number_format($grand_supervisor_total) . '</td>
                <td>' . number_format($grand_internal_total + $grand_supervisor_total) . '</td>
            </tr>';

        } else {
            $output .= '<tr><td colspan="13">No data available.</td></tr>';
        }

        $output .= '</tbody></table>';
    }

    // ======================================================================
    //                             UG TABLE
    // ======================================================================
    else {

        $output .= '
        <div style="text-align: center; font-family: Arial; margin-bottom: 20px;">
            <h2 style="margin:0;">Sri Sivasubramaniyan Nadar College of Engineering</h2>
            <p><em>(An Autonomous Institution, Affiliated to Anna University)</em></p>
            <p style="font-weight:bold;">END SEMESTER EXAMINATIONS - ' . $cycle_display . '</p>
            <p style="font-weight:bold;">PRACTICAL EXAMINATIONS - UG/PG PROJECT WORK CLAIM</p>
        </div>';

        $output .= '
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sl No</th>
                <th>Date</th>
                <th>Subject Code</th>
                <th>Mark ID</th>
                <th>Batch</th>
                <th>No. Registered</th>
                <th>No. Examined</th>
                <th>No. Absent</th>
                <th>Name of Examiner</th>
                <th>EMP Code</th>
                <th>Internal Examiner (Rs.)</th>
                <th>Supervisor (Rs.)</th>
                <th>Total (Rs.)</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>';

        $i = 1;
        $total_internal_examiner = 0;
        $total_supervisor = 0;
        $total_total_amount = 0;

        if (!empty($result)) {

            foreach ($result as $row) {

                // ----- markid lookup -----
                $this->db->select('markid');
                $this->db->from('sublink');
                $this->db->where([
                    'batch' => $row->batch,
                    'regulation' => $row->regulation,
                    'section' => $row->section,
                    'subcode' => $row->subject_code,
                    'staffid' => $row->internal_examiner,
                    'cycle' => $row->cycle
                ]);
                $mark_row = $this->db->get()->row();
                $markid = $mark_row->markid ?? '';

                $absent = $row->total_strength - $row->examined;
                $date = date('d-m-Y', strtotime($row->exam_date));
                $total = $row->internal_examiner_amount + $row->supervisor_amount;

                // mark completion check
                $this->db->select('markid')->from('sublink')->where([
                    'batch' => $row->batch,
                    'regulation' => $row->regulation,
                    'section' => $row->section,
                    'subcode' => $row->subject_code,
                    'staffid' => $row->internal_examiner,
                    'cycle' => $row->cycle
                ]);
                $markids = $this->db->get()->result();

                $total_mark_entries = 0;
                $mark_tables = ['esemlab_marks','endsem_tcpc_lab_marks','esem_arrearlab_marks'];
                foreach ($markids as $m) {
                    foreach ($mark_tables as $tbl) {
                        $this->db->from($tbl);
                        $this->db->where('markid', $m->markid);
                        $this->db->where('staffid', $row->internal_examiner);
                        $this->db->group_start();
                        $this->db->where('marks IS NOT NULL', null, false);
                        $this->db->where("TRIM(marks) !=", "");
                        $this->db->group_end();
                        $total_mark_entries += $this->db->count_all_results();
                        $this->db->reset_query();
                    }
                }

                $remarks = ($total_mark_entries == $row->examined) ? 'Completed' : 'Incomplete';

                // INTERNAL EXAMINER
                $staff_info = $this->get_staff_info($row->internal_examiner);

                $output .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . $date . '</td>
                    <td>' . $row->subject_code . '</td>
                    <td>' . $markid . '</td>
                    <td>' . $row->batch . '</td>
                    <td>' . $row->total_strength . '</td>
                    <td>' . $row->examined . '</td>
                    <td>' . $absent . '</td>
                    <td>' . $staff_info['name'] . '</td>
                    <td>' . $staff_info['staffid'] . '</td>
                    <td>' . $row->internal_examiner_amount . '</td>';

                // SUPERVISOR
                $staff_info2 = $this->get_staff_info($row->supervisor);

                $output .= '
                    <td>' . $row->supervisor_amount . '</td>
                    <td>' . $total . '</td>
                    <td>' . $remarks . '</td>
                </tr>';

                $total_internal_examiner += $row->internal_examiner_amount;
                $total_supervisor += $row->supervisor_amount;
                $total_total_amount += $total;
            }

            $output .= '<tr style="font-weight:bold; background:#f0f0f0;">
                <td colspan="10" align="right">Total</td>
                <td>' . $total_internal_examiner . '</td>
                <td>' . $total_supervisor . '</td>
                <td>' . $total_total_amount . '</td>
                <td></td>
            </tr>';
        }
        else {
            $output .= '<tr><td colspan="14">No data available.</td></tr>';
        }

        $output .= '</tbody></table>';
    }

    return $output;
}


public function get_project_external_claim_table($cycle, $option_type, $startdate = null, $enddate = null,$program_type = null) {
    $this->db->select('p.*, s.subject_name');
    $this->db->from('project_claim p');
    $this->db->join('subject s', 's.subject_code = p.subject_code', 'left');

    if (!empty($cycle)) {
        $this->db->where('p.cycle', $cycle);
    }
	if (!empty($startdate) && !empty($enddate)) {
    $this->db->where("DATE(p.exam_date) BETWEEN '$startdate' AND '$enddate'");
}
 $ug_programs = ['1001','1002','1003','3001','3002','3003','5001','5002'];
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];

    if ($program_type === 'UG') {
        $this->db->where_in('program', $ug_programs);
    } elseif ($program_type === 'PG') {
        $this->db->where_in('program', $pg_programs);
    }

    $this->db->order_by('p.exam_date', 'ASC'); 
    $result = $this->db->get()->result();

    $cycle_display = '';
    if (!empty($cycle)) {
        $month = date('F', strtotime($cycle));
        $year = date('Y', strtotime($cycle));
        if ($month == 'November' || $month == 'December') {
            $cycle_display = 'November / December ' . $year;
        } elseif ($month == 'April' || $month == 'May') {
            $cycle_display = 'April / May ' . $year;
        } else {
            $cycle_display = $month . ' ' . $year;
        }
    }

    $output = '
        <div style="text-align:center; font-family:Arial, sans-serif; margin-bottom: 10px;">
            <h3 style="margin: 0;">Sri Sivasubramaniyan Nadar College of Engineering, KALAVAKKAM - 603 110</h3>
            <p style="margin: 2px 0;">(An Autonomous Institution, Affiliated to Anna University, Chennai)</p>
            <p style="margin: 2px 0; font-weight: bold;">Remuneration to the External Examiners - ' . $cycle_display . '</p>
            <p style="margin: 2px 0; font-weight: bold;">All Semester UG/PG Project Work Viva Claim - Payment Details - External Examiners </p>
        </div>';

    $output .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th rowspan="2" style="width:4%;">Sl No</th>
            <th rowspan="2" style="width:9%;">Date of Exam</th>
            <th rowspan="2" style="width:10%;">Subject Code</th>
            <th rowspan="2" style="width:18%;">Subject Name</th> 
            <th rowspan="2" style="width:10%;">No. of Students / Batches Examined</th> 
            <th rowspan="2" style="width:14%;">Name of the External Examiner</th>
            <th colspan="5" style="width:32%; text-align:center;">Account Details</th>
            <th rowspan="2" style="width:9%;">Amount (Rs.)</th> 
        </tr>
        <tr>
            <th style="width:8%;">PAN No</th>
            <th style="width:6%;">Account No</th>

            <th style="width:8%;">Name of the Bank</th>
            <th style="width:6%;">Branch</th>
            <th style="width:6%;">IFSC Code</th>
        </tr>
    </thead>
    <tbody>';

    $total_amount = 0;
    if (!empty($result)) {
        $i = 1;
        foreach ($result as $row) {
            $examined_batches = $row->examined . ' / ' . $row->no_of_batch;
            $amount = (float)$row->external_examiner_amount_total;
            $total_amount += $amount;

            $output .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . date('d-m-Y', strtotime($row->exam_date)) . '</td>
                <td>' . $row->subject_code . '</td>
                <td>' . $row->subject_name . '</td>
                <td>' . $examined_batches . '</td>
                <td>' . $row->name . '</td>
				<td>' . $row->pan . '</td>
                <td>' . $row->acno . '</td>
                <td>' . $row->bank . '</td>
                <td>' . $row->branch . '</td>
                <td>' . $row->ifsc . '</td>
                <td>' . number_format($amount, 0, '', '') . '</td>

            </tr>';
        }

      
        $output .= '<tr>
    <td colspan="11" style="text-align:right; font-weight:bold;">Total</td>
    <td style="font-weight:bold;">' . number_format($total_amount, 0, '', '') . '</td>
</tr>';

    } else {
        $output .= '<tr><td colspan="11">No data available.</td></tr>';
    }

    $output .= '</tbody></table>';
    return $output;
}

public function get_project_external_claim_table_pg($cycle, $option_type, $startdate = null, $enddate = null) {
    $this->db->select('*');
    $this->db->from('project_claim');

    
    $pg_programs = ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'];
    $this->db->where_in('program', $pg_programs);

    if (!empty($cycle)) {
        $this->db->where('cycle', $cycle);
    }

    if (!empty($startdate) && !empty($enddate)) {
        $this->db->where("exam_date BETWEEN '$startdate' AND '$enddate'");
    }

    $this->db->order_by('exam_date', 'ASC');
    $result = $this->db->get()->result();

    
    $cycle_display = '';
    if (!empty($cycle)) {
        $month = date('F', strtotime($cycle));
        $year = date('Y', strtotime($cycle));
        if ($month == 'November' || $month == 'December') {
            $cycle_display = 'November / December ' . $year;
        } elseif ($month == 'April' || $month == 'May') {
            $cycle_display = 'April / May ' . $year;
        } else {
            $cycle_display = $month . ' ' . $year;
        }
    }

  
    $output = '
    <div style="text-align:center; font-family:Arial, sans-serif; margin-bottom: 10px;">
        <h3 style="margin: 0;">Sri Sivasubramaniyan Nadar College of Engineering, Kalavakkam - 603 110</h3>
        <p style="margin: 2px 0;">(An Autonomous Institution, Affiliated to Anna University, Chennai)</p>
        <p style="margin: 2px 0;">End Semester Theory Examinations - <strong>' . $cycle_display . '</strong></p>
        <p style="margin: 2px 0; font-weight: bold;">Payment Details - PG IV Sem Project Work Claim</p>
    </div>';

    $output .= '
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th rowspan="2">Sl.No</th>
                <th rowspan="2">Date</th>
                <th rowspan="2">Subject Code</th>
                <th rowspan="2">Name of the Examiner</th>
                <th colspan="5" style="text-align:center;">Account Detail</th> 
                <th rowspan="2">No. of Students</th>
                <th rowspan="2">Viva-voce / Supervisor</th>
                <th rowspan="2">Evaluation of Thesis</th>
                <th rowspan="2">Allowance</th>
                <th rowspan="2">Total (Rs.)</th>
            </tr>
            <tr>
                <th>PAN</th>
                <th>Account No</th>
                <th>Bank</th>
                <th>Branch</th>
                <th>IFSC</th>
            </tr>
        </thead>
        <tbody>';

    $total_all = 0;
    if (!empty($result)) {
        $i = 1;
        foreach ($result as $row) {
            $viva = (float)$row->external_examiner_viva_voce_amount ?? 0;
            $thesis = (float)$row->external_examiner_thesis_amount ?? 0;
            $allowance = (float)$row->external_examiner_allowance_amount ?? 0;
            $total = $viva + $thesis + $allowance;

            $total_all += $total;

            $output .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . date('d-m-Y', strtotime($row->exam_date)) . '</td>
                <td>' . $row->subject_code . '</td>
                <td>' . $row->name . '</td>
                <td>' . $row->pan . '</td>
                <td>' . $row->acno . '</td>
                <td>' . $row->bank . '</td>
                <td>' . $row->branch . '</td>
                <td>' . $row->ifsc . '</td>
                <td>' . $row->examined . '</td>
                <td>' . number_format($viva) . '</td>
                <td>' . number_format($thesis) . '</td>
                <td>' . number_format($allowance) . '</td>
                <td>' . number_format($total) . '</td>
            </tr>';
        }

        $output .= '<tr>
            <td colspan="13" style="text-align:right; font-weight:bold;">Total</td>
            <td style="font-weight:bold;">' . number_format($total_all) . '</td>
        </tr>';

    } else {
        $output .= '<tr><td colspan="14">No records found.</td></tr>';
    }

    $output .= '</tbody></table>';
    return $output;
}
public function get_subjects_html_by_cycle($cycle) {

    $this->db->select('
    se.subject_code,
    "external" AS examiner_type,
    s.subject_name,
    se.name,
    se.institution,
    se.designation,
    se.department,
    se.address,
    se.mobile,
    se.email,
    se.type AS staff_type
');
$this->db->from('subject_experts se');
$this->db->join('subject s', 's.subject_code = se.subject_code', 'left');
$this->db->join('qpdetails qpd', 'qpd.subject_code = se.subject_code AND qpd.cycle = se.cycle AND TRIM(qpd.external) = TRIM(se.name)', 'inner');

$this->db->where('se.cycle', $cycle);
$this->db->where('TRIM(se.name) !=', '');
$this->db->where('qpd.cycle', $cycle);

$this->db->order_by('se.subject_code, se.name');

$results = $this->db->get()->result_array();

   
    $html = '';
    if (!empty($results)) {
        $count = 1;
        foreach ($results as $row) {
            $html .= '<tr>';
            $html .= '<td>' . $count++ . '</td>'; 
            $html .= '<td>' . $row['subject_code'] . '</td>';
            $html .= '<td>' . ucfirst($row['examiner_type']) . '</td>';
           $html .= '<td><input type="hidden" name="original_name" value="' . htmlspecialchars($row['name']) . '"><input type="text" name="name" class="form-control" value="' . htmlspecialchars($row['name']) . '"></td>';

            $html .= '<td><input type="text" name="institution" class="form-control" value="' . htmlspecialchars($row['institution']) . '"></td>';
            $html .= '<td><input type="text" name="designation" class="form-control" value="' . htmlspecialchars($row['designation']) . '"></td>';
            $html .= '<td><input type="text" name="department" class="form-control" value="' . htmlspecialchars($row['department']) . '"></td>';
            $html .= '<td><input type="text" name="address" class="form-control" value="' . htmlspecialchars($row['address']) . '"></td>';
            $html .= '<td><input type="text" name="mobile" class="form-control" value="' . htmlspecialchars($row['mobile']) . '"></td>';
            $html .= '<td><input type="email" name="email" class="form-control" value="' . htmlspecialchars($row['email']) . '"></td>';

            $html .= '<td>
  <button class="btn btn-sm btn-success save-btn" 
    data-subject="' . $row['subject_code'] . '" 
    data-cycle="' . $cycle . '">Save</button>
</td>';

            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="12">No data found for this cycle.</td></tr>';
    }

    return $html;
}
//======================appraisal form===========================
public function get_subject_details($subject_code)
{
    $subject_code = strtoupper(trim($subject_code)); 
    $this->db->select('subject_code, subject_name, type');
    $this->db->from('subject');
    $this->db->where('subject_code', $subject_code);

    $query = $this->db->get();
    return $query->row_array(); 
}
public function get_odd_sem_teaching_load($year, $username)
{
    $escaped_username = $this->db->escape($username);

    if (!preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        return []; 
    }

    $start_year = $matches[1];
    $end_year = $matches[2];
    $start_date = "{$start_year}-07-01";
    $end_date = "{$end_year}-06-30";

    $escaped_year = $this->db->escape($year);
    $escaped_semtype = $this->db->escape('odd');

    $sql = "
        -- Regular sublink workload
        SELECT 
            s.subcode AS subject_code,
            s.section,
            s.program,
            p.dept,
            s.sem,
            NULL AS total_hours,
            subj.type,
            s.staffid AS created_by
        FROM sublink s
        LEFT JOIN program p ON p.program_id = s.program
        LEFT JOIN subject subj ON subj.subject_code = s.subcode
        WHERE s.staffid = {$escaped_username}
            AND s.program NOT IN (1111, 2222)
            AND s.cycle BETWEEN '{$start_date}' AND '{$end_date}'
            AND s.sem IN (1, 3, 5, 7)
            AND subj.type != 'ncc'

        UNION ALL

        -- Additional lab workload
        SELECT 
            alw.subject_code,
            alw.section,
            alw.program,
            p.dept,
            NULL AS sem,
            alw.total_hours,
            subj.type,
            alw.created_by
        FROM additional_lab_workload alw
        LEFT JOIN program p ON p.program_id = alw.program
        LEFT JOIN subject subj ON subj.subject_code = alw.subject_code
        WHERE 
            (alw.staffid = {$escaped_username} OR alw.created_by = {$escaped_username})
            AND alw.academic_year = {$escaped_year}
            AND alw.semester_type = {$escaped_semtype}
            AND alw.program NOT IN (1111, 2222)
            AND subj.type != 'ncc'
    ";

    $query = $this->db->query($sql);
    return $query->result_array();
}




public function get_even_sem_teaching_load($year, $username)
{
    $escaped_username = $this->db->escape($username);

    if (!preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        return []; // Invalid format
    }

    $start_year = $matches[1];
    $end_year = $matches[2];
    $start_date = "{$start_year}-07-01";
    $end_date = "{$end_year}-06-30";

    $escaped_year = $this->db->escape($year);
    $escaped_semtype = $this->db->escape('even');

    $sql = "
        -- Regular sublink workload (even semesters)
        SELECT 
            s.subcode AS subcode,
            s.section,
            s.program,
            p.dept,
            s.sem,
            NULL AS total_hours,
            subj.type,
            s.staffid AS created_by
        FROM sublink s
        LEFT JOIN program p ON p.program_id = s.program
        LEFT JOIN subject subj ON subj.subject_code = s.subcode
        WHERE s.staffid = {$escaped_username}
            AND s.program NOT IN (1111, 2222)
            AND s.cycle BETWEEN '{$start_date}' AND '{$end_date}'
            AND s.sem IN (2, 4, 6, 8)
            AND subj.type != 'ncc'

        UNION ALL

        -- Additional lab workload (even semesters)
        SELECT 
            alw.subject_code AS subcode,
            alw.section,
            alw.program,
            p.dept,
            NULL AS sem,
            alw.total_hours,
            subj.type,
            alw.created_by
        FROM additional_lab_workload alw
        LEFT JOIN program p ON p.program_id = alw.program
        LEFT JOIN subject subj ON subj.subject_code = alw.subject_code
        WHERE 
            (alw.staffid = {$escaped_username} OR alw.created_by = {$escaped_username})
            AND alw.academic_year = {$escaped_year}
            AND alw.semester_type = {$escaped_semtype}
            AND alw.program NOT IN (1111, 2222)
            AND subj.type != 'ncc'
    ";

    $query = $this->db->query($sql);
    return $query->result_array();
}
public function get_coe_entry_dates_theory($staffid, $code, $year)
{
    $tables = ['internal_marks_eg', 'internal_marks_general', 'internal_marks_r2021'];
    $coe_dates = ['1' => '', '2' => '', '3' => ''];

    // Define cycle range
    if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        $start_date = $matches[1] . '-07-01';
        $end_date = $matches[2] . '-06-30';
    } else {
        $start_date = date('Y') . '-07-01';
        $end_date = (date('Y') + 1) . '-06-30';
    }

    // Try to get markid from additional_lab_workload first
    $this->db->select('markid');
    $this->db->from('additional_lab_workload');
    $this->db->where('subject_code', $code);
    $this->db->where('academic_year', $year);
    $this->db->limit(1);
    $markid_result = $this->db->get()->row();

    $markid = $markid_result->markid ?? null;

    foreach ($tables as $table) {
        $this->db->select('cat, MIN(modified_time) as entry_date');
        $this->db->from($table);

        if ($markid) {
            $this->db->where('markid', $markid);
        } else {
            $this->db->where('staffid', $staffid);
            $this->db->where('subject_code', $code);
        }

        $this->db->where('cycle >=', $start_date);
        $this->db->where('cycle <=', $end_date);
        $this->db->group_by('cat');

        $query = $this->db->get();

        foreach ($query->result() as $row) {
            $cat = (string)$row->cat;
            if (in_array($cat, ['1', '2', '3']) && empty($coe_dates[$cat])) {
                $coe_dates[$cat] = date('d-m-Y', strtotime($row->entry_date));
            }
        }
    }

    return $coe_dates;
}

public function get_coe_entry_dates_lab($staffid, $code, $year)
{
    if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        $start_date = $matches[1] . '-07-01';
        $end_date   = $matches[2] . '-06-30';
    } else {
        $start_date = date('Y') . '-07-01';
        $end_date   = (date('Y') + 1) . '-06-30';
    }

    // Try to get markid from additional_lab_workload first
    $this->db->select('markid');
    $this->db->from('additional_lab_workload');
    $this->db->where('subject_code', $code);
    $this->db->where('academic_year', $year);
    $this->db->limit(1);
    $markid_row = $this->db->get()->row();
    $markid = $markid_row->markid ?? null;

    $this->db->select_min('modified_time', 'min_time');
    $this->db->select_max('modified_time', 'max_time');
    $this->db->from('internal_marks_lab');

    if ($markid) {
        $this->db->where('markid', $markid);
    } else {
        $this->db->where('staffid', $staffid);
        $this->db->where('subject_code', $code);
    }

    $this->db->where('cycle >=', $start_date);
    $this->db->where('cycle <=', $end_date);

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        $row = $query->row();
        return [
            'first_entry' => !empty($row->min_time) ? date('d-m-Y', strtotime($row->min_time)) : '',
            'last_entry'  => !empty($row->max_time) ? date('d-m-Y', strtotime($row->max_time)) : '',
        ];
    }

    return ['first_entry' => '', 'last_entry' => ''];
}


public function get_semester_teaching_load_html($year, $username, $semester_type)
{
    $escaped_username = $this->db->escape($username);
    $escaped_year = $this->db->escape($year);
    $escaped_semtype = $this->db->escape($semester_type);

    // ----------------------
    // SUBLINK QUERY (with program join)
    // ----------------------
    $sql = "
        SELECT 
            sublink.subcode AS subject_code,
            sublink.section,
            sublink.program AS program_id,
            program.dept,
            sublink.sem,
            sublink.staffid,
            sublink.cycle,
            NULL AS total_hours,
            'sublink' AS source
        FROM sublink
        LEFT JOIN program ON program.program_id = sublink.program
        WHERE sublink.staffid = {$escaped_username}
          AND sublink.program NOT IN (1111, 2222)
          AND (sublink.type IS NULL OR sublink.type <> 0) 
    ";

    if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        $start_date = "{$matches[1]}-07-01";
        $end_date = "{$matches[2]}-06-30";
        $sql .= " AND sublink.cycle BETWEEN '{$start_date}' AND '{$end_date}'";
    }

    if ($semester_type === 'odd') {
        $sql .= " AND sublink.sem IN (1, 3, 5, 7)";
    } elseif ($semester_type === 'even') {
        $sql .= " AND sublink.sem IN (2, 4, 6, 8)";
    }

    // ----------------------
    // ALW QUERY (no program join)
    // ----------------------
    $sql .= "
        UNION ALL
        SELECT 
            alw.subject_code,
            alw.section,
            alw.program AS program_id,
            NULL AS dept,
            NULL AS sem,
            alw.created_by AS staffid,
            NULL AS cycle,
            alw.total_hours,
            'alw' AS source
        FROM additional_lab_workload AS alw
        WHERE alw.created_by = {$escaped_username}
          AND alw.academic_year = {$escaped_year}
          AND alw.semester_type = {$escaped_semtype}
          AND alw.program NOT IN (1111, 2222)
    ";

    $query = $this->db->query($sql);
    $result = $query->result_array();

    if (empty($result)) {
        return '<h5>No Teaching Load Found</h5>';
    }

    // Group subjects by subject code
    $grouped_subjects = [];
    foreach ($result as $row) {
        $subjectCode = $row['subject_code'];
        
        if (!isset($grouped_subjects[$subjectCode])) {
            $subject_details = $this->get_subject_details($subjectCode);
            $grouped_subjects[$subjectCode] = [
                'subject_code' => $subjectCode,
                'title' => $subject_details['subject_name'] ?? 'N/A',
                'type' => strtolower($subject_details['type'] ?? 'theory'),
                'contact_periods' => $subject_details['contact_periods'] ?? '',
                'staffid' => $row['staffid'],
                'sections' => [],
                'entries' => [],
                'total_attendance' => 0
            ];
        }
        
        // Create section display string
        $dept = $row['dept'] ?? '';
        $section = $row['section'] ?? '';
        $program = $row['program_id'] ?? '';
        $source = $row['source'];
        
        $section_display = '';
        if ($source === 'sublink') {
            if (!empty($dept) || !empty($section)) {
                if (!empty($dept)) {
                    $section_display .= $dept;
                }
                if (!empty($section)) {
                    if (!empty($dept)) {
                        $section_display .= '-';
                    }
                    $section_display .= $section;
                }
            }
        } else {
            if (!empty($program) || !empty($section)) {
                if (!empty($program)) {
                    $section_display .= $program;
                }
                if (!empty($section)) {
                    if (!empty($program)) {
                        $section_display .= '-';
                    }
                    $section_display .= $section;
                }
            }
        }
        
        if (!empty($section_display)) {
            $grouped_subjects[$subjectCode]['sections'][$section_display] = $section_display;
        }
        
        // Store entry for attendance calculation
        $grouped_subjects[$subjectCode]['entries'][] = $row;
    }

    // === A1 Teaching Load
    $html = '<h5 class="font-weight-bold mt-4 mb-2" style="background-color: #f5f0e1; color: #333333; padding: 10px;">A1 - Teaching Load</h5>';
    $html .= '<table class="table table-bordered mt-3" style="width:100%;">';
    $html .= '<thead><tr>
        <th style="background-color: #e0f7fa;">Subject</th>
        <th style="background-color: #f1e0f7;">Code</th>
        <th style="background-color: #f7f0e0;">Title</th>
        <th style="background-color: #e0f7e0;">Total No. of Hours Taken</th>
        <th style="background-color: #e0e0f7;">Contact Periods per Week</th>
    </tr></thead><tbody>';

    $subjectCount = 1;
    $practicalCount = 1;
    $theorySubjects = [];
    $practicalSubjects = [];

    foreach ($grouped_subjects as $subjectCode => $group) {
        $title = $group['title'];
        $subject_type = $group['type'];
        
        // Create subject code display with all sections
        $subjectDisplay = $subjectCode;
        if (!empty($group['sections'])) {
            $unique_sections = array_values($group['sections']);
            sort($unique_sections);
            $subjectDisplay .= " (" . implode(', ', $unique_sections) . ")";
        }
        
        // Calculate total attendance (use first non-zero value)
        $total_attendance = 0;
        
        foreach ($group['entries'] as $row) {
            // --- determine academic-year window ---
            $start_date = null;
            $end_date   = null;
            if (preg_match('/^(\d{4})-(\d{4})$/', $year, $m)) {
                $start_date = "{$m[1]}-07-01";
                $end_date   = "{$m[2]}-06-30";
            }

            // --- get the correct markid for THIS row ---
            $this->db->reset_query();
            $this->db->select('markid');
            $this->db->from('sublink');
            $this->db->where('subcode', $subjectCode);
            $this->db->where('staffid', $row['staffid']);
            if (!empty($row['section']))    $this->db->where('section', $row['section']);
            if (!empty($row['program_id'])) $this->db->where('program', $row['program_id']);
            if (!empty($row['sem']))        $this->db->where('sem', $row['sem']);
            if ($start_date && $end_date)   $this->db->where("cycle BETWEEN '{$start_date}' AND '{$end_date}'", null, false);
            
            $this->db->group_start();
            $this->db->where('type !=', 0);
            $this->db->or_where('type IS NULL', null, false);
            $this->db->group_end();

            $this->db->order_by('id', 'DESC');
            $this->db->limit(1);
            $markid_result = $this->db->get()->row_array();
            $markid = $markid_result['markid'] ?? null;

            $attendance = 0.0;

            if ($markid) {
                // --- try LAB first ---
                $this->db->reset_query();
                $this->db->select_sum('att')
                         ->from('attendance_lab')
                         ->where('markid', $markid)
                         ->where('subject_code', $subjectCode)
                         ->where('staffid', $row['staffid']);
                $att_lab_row = $this->db->get()->row();
                $att_lab_sum = (float)($att_lab_row->att ?? 0);

                if ($att_lab_sum > 0) {
                    $attendance = $att_lab_sum;
                } else {
                    // --- then pick the ONE theory table that actually has data ---
                    $theory_tables = ['attendance_r2021', 'attendance_general', 'attendance_eg'];
                    foreach ($theory_tables as $t) {
                        $this->db->reset_query();
                        $this->db->select_sum('att')
                                 ->from($t)
                                 ->where('markid', $markid)
                                 ->where('subject_code', $subjectCode)
                                 ->where('staffid', $row['staffid']);
                        $att_row = $this->db->get()->row();
                        $sum = (float)($att_row->att ?? 0);
                        if ($sum > 0) {
                            $attendance = $sum;
                            break;
                        }
                    }
                }
            } elseif ($row['source'] === 'alw' && !empty($row['total_hours'])) {
                $attendance = (float)$row['total_hours'];
            }
            
            if ($attendance > 0) {
                $total_attendance = $attendance;
                break;
            }
        }

        // Determine label based on type
        if (in_array($subject_type, ['lab', 'project'])) {
            $label = "Practical " . $practicalCount++;
            $practicalSubjects[] = [
                'code' => $subjectCode,
                'display' => $subjectDisplay,
                'staffid' => $group['staffid']
            ];
        } else {
            $label = "Subject " . $subjectCount++;
            $theorySubjects[] = [
                'code' => $subjectCode,
                'display' => $subjectDisplay,
                'staffid' => $group['staffid']
            ];
        }

        $html .= "<tr>
            <td>$label</td>
            <td>$subjectDisplay</td>
            <td>" . htmlspecialchars($title) . "</td>
            <td>$total_attendance</td>
            <td>" . ($group['contact_periods'] ?? '') . "</td>
        </tr>";
    }
    $html .= '</tbody></table>';

    // === A2 - Internal Assessment
    $html .= '<h5 class="font-weight-bold mt-4 mb-2">A2 - Maintenance Of Records</h5>';
    $html .= '<h6>For Theory:</h6>';
    $html .= '<table class="table table-bordered" style="width:100%;">';
    $html .= '<thead><tr>
        <th rowspan="2" style="background-color:#ffe0e0;">Subject</th>
        <th rowspan="2" style="background-color:#e0f7fa;">Logbook Updated?</th>
        <th rowspan="2" style="background-color:#e0ffe0;">Course Coverage?</th>
        <th rowspan="2" style="background-color:#fff0b3;">Test Marks Entry</th>
        <th colspan="3" style="background-color:#f0e0ff;">COE Web Portal Entry Dates</th>
    </tr><tr>
        <th style="background-color:#f0e0ff;">First</th>
        <th style="background-color:#f0e0ff;">Second</th>
        <th style="background-color:#f0e0ff;">Third</th>
    </tr></thead><tbody>';

    foreach ($theorySubjects as $subject) {
        $codeDisplay = $subject['display'];
        $code = $subject['code'];
        $staffid = $subject['staffid'];

        $coeDates = $this->get_coe_entry_dates_theory($staffid, $code, $year);
        $html .= "<tr>
            <td>$codeDisplay</td>
            <td></td>
            <td></td>
            <td></td>
            <td>" . ($coeDates['1'] ?? 'N/A') . "</td>
            <td>" . ($coeDates['2'] ?? 'N/A') . "</td>
            <td>" . ($coeDates['3'] ?? 'N/A') . "</td>
        </tr>";
    }
    $html .= '</tbody></table>';

    $html .= '<h6 class="mt-4">For Lab Courses / Project work Phase I or II:</h6>';
    $html .= '<table class="table table-bordered" style="width:100%;">';
    $html .= '<thead><tr>
        <th style="background-color:#ffe0e0;">Subject</th>
        <th style="background-color:#e0f7fa;">Logbook Updated?</th>
        <th style="background-color:#e0ffe0;">Observation/Record</th>
        <th style="background-color:#fff0b3;">Model Test</th>
        <th style="background-color:#f0e0ff;">COE Portal Entry</th>
    </tr></thead><tbody>';

    foreach ($practicalSubjects as $subject) {
        $codeDisplay = $subject['display'];
        $code = $subject['code'];
        $staffid = $subject['staffid'];

        $entryDates = $this->get_coe_entry_dates_lab($staffid, $code, $year);
        $coeFirstEntry = $entryDates['first_entry'] ?? 'N/A';
        $html .= "<tr>
            <td>$codeDisplay</td>
            <td></td>
            <td></td>
            <td></td>
            <td>$coeFirstEntry</td>
        </tr>";
    }
    $html .= '</tbody></table>';
    
    // === A3 e-learning
    $html .= '<h5 class="font-weight-bold mt-4 mb-2">A3 - E-Learning Content Development</h5>';
    $html .= '<table class="table table-bordered" style="width:100%;">';
    $html .= '<thead><tr>
        <th style="background-color:#ffe0e0;">Details</th>
        <th style="background-color:#e0f7fa;">Max. Marks</th>
        <th style="background-color:#e0ffe0;">Description</th>
    </tr></thead><tbody>';

    $a3_items = [
        "1. Quality of the Content" => 10,
        "2. Topic-wise summary" => 5,
        "3. Self assessment" => 5
    ];

    foreach ($a3_items as $item => $marks) {
        $html .= "<tr>
            <td>$item</td>
            <td>$marks</td>
            <td></td>
        </tr>";
    }

$html .= '</tbody></table>';
// Existing A3 section here ...

// ===== A4 Section =====
$html .= '<h5 class="font-weight-bold mt-4 mb-2">UG A4 – UG / PG Project Guidance / Internally funded project</h5>';
$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#f0f0f0;">S.No</th>
    <th style="background-color:#ffe0e0;">Title</th>
    <th style="background-color:#e0f7fa;">Type</th>
    <th style="background-color:#e0ffe0;">Outcome</th>
    <th style="background-color:#fff8dc;">Year</th>
</tr></thead><tbody>';

// Fetch A4 data from DB
$this->db->where('staff_id', $username);
$this->db->where('year', $year);
$this->db->where('semester_type', $semester_type);
$query = $this->db->get('a4_project_guidance');

if ($query->num_rows() > 0) {
    $count = 1;
    foreach ($query->result_array() as $row) {
        $html .= '<tr>
            <td>' . $count++ . '</td>
            <td>' . htmlspecialchars($row['title']) . '</td>
            <td>' . htmlspecialchars($row['type']) . '</td>
            <td>' . htmlspecialchars($row['outcome']) . '</td>
            <td>' . htmlspecialchars($row['year']) . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="5" class="text-center">No records found</td></tr>';
}

$html .= '</tbody></table>';
// ===== A5 - Weak Students & Special Classes =====
$html .= '<h5 class="font-weight-bold mt-4 mb-2">A5 - Weak Students & Special Classes</h5>';
$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#ffe0e0;">Subject Code</th>
    <th style="background-color:#e0f7fa;">No. of Weak Students</th>
    <th style="background-color:#e0ffe0;">No. of Hours</th>
</tr></thead><tbody>';

// Get all A5 records from DB
$this->db->where('staff_id', $username);
$this->db->where('year', $year);
$this->db->where('semester_type', $semester_type);
$a5_records = $this->db->get('a5_weak_students')->result_array();

// Create a lookup array that includes the category (which contains section info)
$a5_lookup = [];
foreach ($a5_records as $row) {
    // Use subject_code as key, but store the full record
    $a5_lookup[$row['subject_code']] = $row;
}

// Use the grouped subjects from the earlier code
// We need to access the grouped subjects that were created in A1
// If $grouped_subjects is not available, we need to create it

// Check if we have grouped subjects from A1
if (isset($grouped_subjects) && !empty($grouped_subjects)) {
    foreach ($grouped_subjects as $code => $group) {
        // Create display with all sections
        $codeDisplay = $code;
        if (!empty($group['sections'])) {
            $unique_sections = array_values($group['sections']);
            sort($unique_sections);
            $codeDisplay .= " (" . implode(', ', $unique_sections) . ")";
        }
        
        // Check if this subject exists in A5 records
        $num_students = '';
        $num_hours = '';
        
        if (isset($a5_lookup[$code])) {
            $num_students = $a5_lookup[$code]['num_students'] ?? '';
            $num_hours = $a5_lookup[$code]['num_hours'] ?? '';
        } else {
            // Also check if any A5 record has this code with category that matches
            foreach ($a5_records as $record) {
                if ($record['subject_code'] == $code) {
                    $num_students = $record['num_students'] ?? '';
                    $num_hours = $record['num_hours'] ?? '';
                    break;
                }
            }
        }

        $html .= '<tr>
            <td>' . htmlspecialchars($codeDisplay) . '</td>
            <td>' . htmlspecialchars($num_students) . '</td>
            <td>' . htmlspecialchars($num_hours) . '</td>
        </tr>';
    }
} else {
    // Fallback: If grouped subjects not available, create them from theory and practical subjects
    $allSubjects = array_merge($theorySubjects, $practicalSubjects);
    
    // Group by subject code
    $temp_grouped = [];
    foreach ($allSubjects as $subject) {
        $code = $subject['code'];
        if (!isset($temp_grouped[$code])) {
            $temp_grouped[$code] = [
                'code' => $code,
                'sections' => [],
                'dept' => $subject['dept'] ?? '',
                'section' => $subject['section'] ?? ''
            ];
        }
        
        // Create section display
        $dept = $subject['dept'] ?? '';
        $section = $subject['section'] ?? '';
        $section_display = '';
        if (!empty($dept) || !empty($section)) {
            if (!empty($dept)) {
                $section_display .= $dept;
            }
            if (!empty($section)) {
                if (!empty($dept)) {
                    $section_display .= '-';
                }
                $section_display .= $section;
            }
        }
        if (!empty($section_display)) {
            $temp_grouped[$code]['sections'][$section_display] = $section_display;
        }
    }
    
    foreach ($temp_grouped as $code => $group) {
        $codeDisplay = $code;
        if (!empty($group['sections'])) {
            $unique_sections = array_values($group['sections']);
            sort($unique_sections);
            $codeDisplay .= " (" . implode(', ', $unique_sections) . ")";
        }
        
        $num_students = isset($a5_lookup[$code]['num_students']) ? $a5_lookup[$code]['num_students'] : '';
        $num_hours = isset($a5_lookup[$code]['num_hours']) ? $a5_lookup[$code]['num_hours'] : '';

        $html .= '<tr>
            <td>' . htmlspecialchars($codeDisplay) . '</td>
            <td>' . htmlspecialchars($num_students) . '</td>
            <td>' . htmlspecialchars($num_hours) . '</td>
        </tr>';
    }
}

if (empty($a5_records) && (!isset($grouped_subjects) || empty($grouped_subjects)) && empty($temp_grouped)) {
    $html .= '<tr><td colspan="3" class="text-center">No subjects found</td></tr>';
}

$html .= '</tbody></table>';
// ===== A6 - Results in University Exams (Only Theory Subjects) =====
$html .= '<h5 class="font-weight-bold mt-4 mb-2">A6 - Results in University Exams (Only Theory Subjects)</h5>';
$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#f0f0f0;">S.No</th>
    <th style="background-color:#ffe0e0;">Code</th>
    <th style="background-color:#e0f7fa;">Title</th>
    <th style="background-color:#e0ffe0;">Pass %</th>
</tr></thead><tbody>';

// Get theory subjects for the given year/semester/staff
$theorySubjects = $this->getSubjectsByYearSemester($year, $semester_type, $username);

if (!empty($theorySubjects)) {
    // Group subjects by subject code
    $grouped_subjects = [];
    
    foreach ($theorySubjects as $subject) {
        $code = $subject['subcode'];
        $title = $subject['title'] ?? 'N/A';
        $dept = $subject['dept'] ?? '';
        $section = $subject['section'] ?? '';
        
        if (!isset($grouped_subjects[$code])) {
            $grouped_subjects[$code] = [
                'code' => $code,
                'title' => $title,
                'sections' => [],
                'percentages' => []
            ];
        }
        
        // Create section display string
        $section_display = '';
        if (!empty($dept) || !empty($section)) {
            if (!empty($dept)) {
                $section_display .= $dept;
            }
            if (!empty($section)) {
                if (!empty($dept)) {
                    $section_display .= '-';
                }
                $section_display .= $section;
            }
        }
        
        if (!empty($section_display)) {
            $grouped_subjects[$code]['sections'][$section_display] = $section_display;
        }
        
        // Fetch pass percentage data for this specific subject
        // Note: We need to pass section and program if available
        $passData = $this->get_pass_percentage_data($code, $username, $year, $semester_type);
        $percentage = is_array($passData) && isset($passData['percentage']) 
            ? $passData['percentage'] 
            : 0;
        
        $grouped_subjects[$code]['percentages'][] = $percentage;
    }
    
    $sno = 1;
    foreach ($grouped_subjects as $code => $group) {
        // Create code display with all sections
        $codeDisplay = $code;
        if (!empty($group['sections'])) {
            $unique_sections = array_values($group['sections']);
            sort($unique_sections);
            $codeDisplay .= " (" . implode(', ', $unique_sections) . ")";
        }
        
        // Calculate average percentage across all sections
        $percentages = $group['percentages'];
        $avg_percentage = !empty($percentages) ? round(array_sum($percentages) / count($percentages), 2) : 0;
        $passPercentage = $avg_percentage > 0 ? $avg_percentage . '%' : 'N/A';
        
        $html .= '<tr>
            <td>' . $sno++ . '</td>
            <td>' . htmlspecialchars($codeDisplay) . '</td>
            <td>' . htmlspecialchars($group['title']) . '</td>
            <td>' . htmlspecialchars($passPercentage) . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="4" class="text-center">No theory subjects found</td></tr>';
}



$html .= '</tbody></table>';
// ===== A7 - Winning in International / National Competitions =====
$html .= '<h5 class="font-weight-bold mt-4 mb-2">A7 - Winning in International / National Competitions</h5>';
$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#f0f0f0;">ID</th>
    <th style="background-color:#ffe0e0;">Level</th>
    <th style="background-color:#e0f7fa;">Competition</th>
    <th style="background-color:#e0ffe0;">Status</th>
    <th style="background-color:#fff3e0;">Created At</th>
</tr></thead><tbody>';

// Fetch competitions data
// Fetch competitions data
$this->db->select('level, competition_name, status, created_at');
$this->db->from('a7_competitions');
$this->db->where('staff_id', $username);
$this->db->where('year', $year);
$this->db->where('semester_type', $semester_type);
$this->db->order_by('created_at', 'DESC');
$a7_data = $this->db->get()->result_array();

if (!empty($a7_data)) {
    $serial_no = 1;
    foreach ($a7_data as $row) {
        $html .= '<tr>
            <td>' . $serial_no++ . '</td>
            <td>' . htmlspecialchars($row['level']) . '</td>
            <td>' . htmlspecialchars($row['competition_name']) . '</td>
            <td>' . htmlspecialchars($row['status']) . '</td>
            <td>' . htmlspecialchars(date('d-m-Y', strtotime($row['created_at']))) . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="5" class="text-center">No competition records found</td></tr>';
}

$html .= '</tbody></table>';



    return $html;
}
public function getSubjectsByYearSemester($year, $semesterType, $username) {
    $yearParts = explode('-', $year);
    $startDate = $yearParts[0] . '-07-01';
    $endDate = $yearParts[1] . '-06-30';

    // --- Query 1: From sublink ---
    $this->db->select('sublink.subcode, sublink.section, subject.subject_name as title, program.dept');
    $this->db->from('sublink');
    $this->db->join('subject', 'sublink.subcode = subject.subject_code', 'left');
    $this->db->join('program', 'sublink.program = program.program_id', 'left');
    $this->db->where('sublink.staffid', $username);
    $this->db->where('sublink.cycle >=', $startDate);
    $this->db->where('sublink.cycle <=', $endDate);
    $this->db->where_not_in('subject.type', ['lab', 'project', 'ncc']); // NCC excluded
$this->db->where_not_in('sublink.program', ['1111', '2222']);

    if ($semesterType == 'odd') {
        $this->db->where_in('sublink.sem', [1, 3, 5, 7]);
    } else {
        $this->db->where_in('sublink.sem', [2, 4, 6, 8]);
    }

    $sublinkData = $this->db->get()->result_array();

    // --- Query 2: From additional_lab_workload ---
    $this->db->reset_query();
    $this->db->select('alw.subject_code as subcode, alw.section, subject.subject_name as title, program.dept');
    $this->db->from('additional_lab_workload alw');
    $this->db->join('subject', 'alw.subject_code = subject.subject_code', 'left');
    $this->db->join('program', 'alw.program = program.program_id', 'left');
    $this->db->where('alw.created_by', $username);
    $this->db->where('alw.academic_year', $year);
    $this->db->where('alw.semester_type', $semesterType);
    $this->db->where_not_in('subject.type', ['lab', 'project', 'ncc']); // NCC excluded
$this->db->where_not_in('alw.program', ['1111', '2222']);

    $additionalData = $this->db->get()->result_array();

    // --- Merge and remove duplicates ---
    $merged = array_merge($sublinkData, $additionalData);
    $unique = [];
    foreach ($merged as $row) {
        $key = $row['subcode'] . '|' . $row['title'] . '|' . $row['section'] . '|' . $row['dept'];
        $unique[$key] = $row;
    }

    return array_values($unique);
}


public function get_pass_percentage_data($code, $username, $year, $semesterType)
{
    $subject_code = strtoupper(trim($code));
    $markids = [];

    // Setup academic year range
    $yearParts = explode('-', $year);
    $startDate = $yearParts[0] . '-07-01';
    $endDate = $yearParts[1] . '-06-30';

    // 1. Get markids from sublink
    $this->db->reset_query();
    $this->db->select('markid');
    $this->db->from('sublink');
    $this->db->where('subcode', $subject_code);
    $this->db->where('staffid', $username);
    $this->db->where('cycle >=', $startDate);
    $this->db->where('cycle <=', $endDate);
    $sublink_markids = array_column($this->db->get()->result_array(), 'markid');

    // 2. Get markids from additional_lab_workload
    $this->db->reset_query();
    $this->db->select('markid');
    $this->db->from('additional_lab_workload');
    $this->db->where('subject_code', $subject_code);
    $this->db->where('created_by', $username);
    $this->db->where('academic_year', $year);
    $this->db->where('semester_type', $semesterType);
    $additional_markids = array_column($this->db->get()->result_array(), 'markid');

    $markids = array_unique(array_merge($sublink_markids, $additional_markids));
    if (empty($markids)) return 0;

    // 3. Get all register numbers from internal tables
    $register_nos = [];
    $internal_tables = ['internal_marks_eg', 'internal_marks_general', 'internal_marks_r2021'];
    foreach ($internal_tables as $table) {
        if (!$this->db->table_exists($table)) continue;

        $this->db->reset_query();
        $this->db->distinct();
        $this->db->select('register_no');
        $this->db->from($table);
        $this->db->where('subject_code', $subject_code);
        $this->db->where_in('markid', $markids);
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            if (isset($row['register_no'])) {
                $register_nos[$row['register_no']] = true;
            }
        }
    }
    $register_nos = array_keys($register_nos);
    if (empty($register_nos)) return 0;

   
    $this->db->reset_query();
    $this->db->select('register_no');
    $this->db->from('student');
    $this->db->where('status', 'active');
    $this->db->where_in('register_no', $register_nos);
    $active_register_nos = array_column($this->db->get()->result_array(), 'register_no');
    if (empty($active_register_nos)) return 0;

   
    $registration_ids = [];
    $registration_tables = ['student_course_registration', 'student_course_registration_r2021'];
    foreach ($registration_tables as $table) {
        if (!$this->db->table_exists($table)) continue;

        $this->db->reset_query();
        $this->db->select('registration_id');
        $this->db->from($table);
        $this->db->where('subject_code', $subject_code);
        $this->db->where_in('register_no', $active_register_nos);
        $this->db->where('registration_date >=', $startDate);
        $this->db->where('registration_date <=', $endDate);
        $rows = $this->db->get()->result_array();
        foreach ($rows as $row) {
            if (isset($row['registration_id'])) {
                $registration_ids[$row['registration_id']] = true;
            }
        }
    }
    $registration_ids = array_keys($registration_ids);
    if (empty($registration_ids)) return 0;

    // 6. Define grading logic
    $valid_grades = ['o', 'a+', 'a', 'b+', 'b', 'c'];
    $appeared_ids = $passed_ids = $absent_ids = $failed_ids = [];

    $mapping_sets = [
        ['map_table' => 'mapping', 'reg_table' => 'student_course_registration'],
        ['map_table' => 'mapping_r2021', 'reg_table' => 'student_course_registration_r2021']
    ];

    foreach ($mapping_sets as $set) {
        if (!$this->db->table_exists($set['map_table'])) continue;

        $this->db->reset_query();
        $this->db->select('reg.registration_id, LOWER(TRIM(m.result)) as result, LOWER(TRIM(m.grade)) as grade');
        $this->db->from('marks AS m');
        $this->db->join("{$set['map_table']} AS map", 'map.dummyno = m.dummyno');
        $this->db->join("{$set['reg_table']} AS reg", 'reg.registration_id = map.registration_id');
        $this->db->where('reg.subject_code', $subject_code);
        $this->db->where_in('reg.registration_id', $registration_ids);
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            if (!isset($row['registration_id'])) continue;

            $regid = $row['registration_id'];
            $result = $row['result'];
            $grade = $row['grade'];

            if (in_array($result, ['absent', 'ab'], true)) {
                $absent_ids[$regid] = true;
            } else {
                $appeared_ids[$regid] = true;
                if (in_array($grade, $valid_grades, true)) {
                    $passed_ids[$regid] = true;
                } else {
                    $failed_ids[$regid] = true;
                }
            }
        }
    }

    $total = count($registration_ids);
    $appeared = count($appeared_ids);
    $passed = count($passed_ids);
    $absent = count($absent_ids);
    $failed = count($failed_ids);
    $percentage = ($appeared > 0) ? round(($passed / $appeared) * 100, 2) : 0;

    return [
        'total' => $total,
        'appeared' => $appeared,
        'passed' => $passed,
        'failed' => $failed,
        'absent' => $absent,
        'percentage' => $percentage,
    ];
}

public function get_research_guidance_html($staff_id, $year)
{
    $html = '';

    // Fetch research guidance data
    $this->db->select('rg.register_no, s.name as scholar_name, rg.title, rg.month, rg.year, rg.mode, rg.status');
    $this->db->from('research_guidance rg');
    $this->db->join('student s', 's.register_no = rg.register_no', 'left');
    $this->db->where('rg.staffid', $staff_id);
   // $this->db->where('rg.year', $year); // filter by year
    $guidance_data = $this->db->get()->result_array();

    $html .= '<h5 class="font-weight-bold mt-4 mb-2 text-left">B1 - Research Guidance (M.S. / Ph.D)</h5>';
    $html .= '<table class="table table-bordered" style="width:100%;">
                <thead>
                    <tr>
                        <th style="background-color:#d1ecf1; color:#0c5460;">Scholar</th>
                        <th style="background-color:#d4edda; color:#155724;">Title of Research</th>
                        <th style="background-color:#fff3cd; color:#856404;">Since When (Month & Year)</th>
                        <th style="background-color:#f8d7da; color:#721c24;">Full/Part Time</th>
                        <th style="background-color:#cce5ff; color:#004085;">Status Update</th>
                    </tr>
                </thead>
                <tbody>';

    if (!empty($guidance_data)) {
        foreach ($guidance_data as $row) {
            $html .= '<tr>
                        <td>' . htmlspecialchars($row['register_no'] ?? '') . ' - ' . htmlspecialchars($row['scholar_name'] ?? '') . '</td>
                        <td>' . htmlspecialchars(ucwords(strtolower($row['title'] ?? ''))) . '</td>
                        <td>' . htmlspecialchars($row['month'] ?? '') . ' - ' . htmlspecialchars($row['year'] ?? '') . '</td>
                        <td>' . htmlspecialchars($row['mode'] ?? '') . '</td>
                        <td>' . htmlspecialchars($row['status'] ?? '') . '</td>
                      </tr>';
        }
    } else {
        $html .= '<tr>
                    <td colspan="5" class="text-center"
                        style="cursor:pointer; color:#721c24; font-weight:500;"
                        onclick="window.open(\'https://coe.ssn.edu.in/Staff/research_guidance\', \'_blank\')">
                        No Research Guidance Data Found. Click here to fill the details.
                    </td>
                  </tr>';
    }

    $html .= '</tbody></table>';
$html .= '<h5 class="font-weight-bold mt-4 text-start">List of Your Research Publications</h5>';

$html .= '<p style="font-style:italic; font-weight:500; text-align:left;">
    List research output and identify classification (e.g., Patent / Intl. Journal / National Journal / Intl Conf)<br>
    Only include published papers (attach 1st page proof)
</p>';

// Year filtering
if (!empty($year)) {
    $year = (int)$year;
    $startDate = $year . '-07';
    $endDate = ($year + 1) . '-07';
}

// Fetch selected preferences
$this->db->select('article_id, selection');
$this->db->from('article_preferences');
$this->db->where('staff_id', $staff_id);
if (!empty($year)) {
    $this->db->where('year', $year);
}
$selectedPrefs = $this->db->get()->result_array();

// Lookup array
$selectedMap = [];
foreach ($selectedPrefs as $pref) {
    $selectedMap[$pref['article_id']] = $pref['selection']; // selection is B2 or B3
}

// Get articles
$this->db->select("
    a.article_id, a.title, a.article_type, a.journal_type, a.indexed, a.quartiles AS quartile,
    a.published_in, a.journal, a.volumeno, a.issueno, a.pageno_from, a.pageno_to,
    auth.pname, auth.type, auth.institution, auth.author_order, auth.employee_code
");

$this->db->from('research_publications_articles a');
$this->db->join('research_publications_authors auth', 'a.article_id = auth.article_id');

if (!empty($startDate) && !empty($endDate)) {
    $this->db->where('a.published_in >=', $startDate);
    $this->db->where('a.published_in <=', $endDate);
}
$this->db->order_by('a.article_id, auth.author_order');
$allResults = $this->db->get()->result_array();

// Organize
$articles = [];
foreach ($allResults as $row) {
    $aid = $row['article_id'];
    if (!isset($articles[$aid])) {
        $articles[$aid] = [
            'article_id' => $aid,
            'title' => $row['title'],
            'article_type' => $row['article_type'],
            'journal_type' => $row['journal_type'],
            'indexed' => $row['indexed'],
            'quartile' => $row['quartile'],
            'published_in' => $row['published_in'],
            'journal' => $row['journal'],
			'volumeno' => $row['volumeno'],
			'issueno' => $row['issueno'],
			'pageno_from' => $row['pageno_from'],
			'pageno_to' => $row['pageno_to'],
            'authors' => [],
            'has_username' => false
        ];
    }

    $articles[$aid]['authors'][] = $row['pname'];

    if ($row['employee_code'] == $staff_id) {
        $articles[$aid]['has_username'] = true;
    }
}

// Render table
$html .= '<table class="table table-bordered mt-3">';
$html .= '<thead>
<tr>
  <th style="background-color: #ffe6e6;">SI. No</th>
  <th style="background-color: #e6f7ff;">Article ID</th>
  <th style="background-color: #f9f2ec;">Title</th>
  <th style="background-color: #e8f5e9;">Authors</th>
  <th style="background-color: #fff0f5;">Published In</th>
  <th style="background-color: #fef9e7;">Type</th>
  <th style="background-color: #f3e5f5;">Indexed</th>
  <th style="background-color: #e0f7fa;">Quartile</th>
  <th style="background-color: #fbe9e7;">Choose</th>
</tr>
</thead><tbody>';

$count = 1;
foreach ($articles as $a) {
    if (!$a['has_username']) continue;

    $articleId = $a['article_id'];
    $selectedType = isset($selectedMap[$articleId]) ? $selectedMap[$articleId] : null;

    // Determine button classes
    $btnB2Class = ($selectedType === 'B2') ? 'btn-success' : 'btn-danger';
    $btnB3Class = ($selectedType === 'B3') ? 'btn-success' : 'btn-danger';

    // Build publication info conditionally
    $publicationInfoParts = [];

    if (!empty($a['journal'])) {
        $publicationInfoParts[] = $a['journal'];
    }
    if (!empty($a['published_in'])) {
        $publicationInfoParts[] = 'Published in: ' . $a['published_in'];
    }
    if (!empty($a['volumeno'])) {
        $volumePart = $a['volumeno'];
        if (!empty($a['issueno'])) {
            $volumePart .= '(' . $a['issueno'] . ')';
        }
        $publicationInfoParts[] = 'Vol: ' . $volumePart;
    }
    if (!empty($a['pageno_from']) && !empty($a['pageno_to'])) {
        $publicationInfoParts[] = 'Pages: ' . $a['pageno_from'] . '-' . $a['pageno_to'];
    }

    $publicationInfo = htmlspecialchars(implode(', ', $publicationInfoParts));

    // Build HTML
    $html .= '<tr>';
   $html .= '<td>' . $count++ . '</td>';
$html .= '<td>' . htmlspecialchars($articleId ?? '') . '</td>';
$html .= '<td>' . htmlspecialchars($a['title'] ?? '') . '</td>';
$html .= '<td>' . htmlspecialchars(implode(', ', $a['authors'] ?? [])) . '</td>';
$html .= '<td>' . $publicationInfo . '</td>';
$typeDisplay = trim(($a['journal_type'] ?? '') . ' ' . ($a['article_type'] ?? ''));
$html .= '<td>' . htmlspecialchars($typeDisplay) . '</td>';

$html .= '<td>' . htmlspecialchars($a['indexed'] ?? '') . '</td>';
$html .= '<td>' . strtoupper(htmlspecialchars($a['quartile'] ?? '')) . '</td>';
    $html .= '<td>
        <button class="btn ' . $btnB2Class . ' btn-sm btnB2" data-id="' . $articleId . '" data-type="B2">B2</button>
        <button class="btn ' . $btnB3Class . ' btn-sm btnB3" data-id="' . $articleId . '" data-type="B3">B3</button>
    </td>';
    $html .= '</tr>';
}

// If no articles matched (count not incremented), show fallback row
if ($count === 1) {
    $html .= '<tr><td colspan="9" class="text-center">No research articles found for this year.</td></tr>';
}


$html .= '</tbody></table>';
$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B2(a) - Patents</h5>';

// Set year range if $year is provided
if (!empty($year)) {
    $year = (int)$year;
    $startDate = $year . '-07-01';
    $endDate   = ($year + 1) . '-06-30';
}

$this->db->select("
    patent.patent_id,
    patent.patent_title,
    patent.patent_type,
    patent.application_no,
    patent.date_of_publication,
    patent.grant_no,
    patent.date_of_grant,
    COALESCE(GROUP_CONCAT(DISTINCT patent_authors.name ORDER BY patent_authors.id SEPARATOR ', '), '') AS authors
");
$this->db->from('patent');

// LEFT JOIN authors but do NOT filter here
$this->db->join('patent_authors', 'patent.patent_id = patent_authors.patent_id', 'left');

// Filter patents by creator OR any co-author
$this->db->group_start();
$this->db->where('patent.staffid', $staff_id);
$this->db->or_where("EXISTS (
    SELECT 1 
    FROM patent_authors pa 
    WHERE pa.patent_id = patent.patent_id 
      AND pa.empcode = '{$staff_id}'
)");
$this->db->group_end();

// Optional year filter
if (!empty($year)) {
    $this->db->where('patent.created_at >=', $startDate);
    $this->db->where('patent.created_at <=', $endDate);
}

$this->db->group_by('patent.patent_id');
$this->db->order_by('patent.created_at', 'DESC');

$patentData = $this->db->get()->result_array();

// Generate HTML table
if (empty($patentData)) {

    $html .= '<table class="table table-bordered">
                <tr>
                    <td colspan="6" class="text-center">No Patent Data Found.</td>
                </tr>
              </table>';

} else {

    $html .= '<table class="table table-bordered" style="width:100%;">';
    $html .= '<thead>
                <tr>
                    <th>SI. No</th>
                    <th>Patent ID</th>
                    <th>Title</th>
                    <th>Authors</th>
                    <th>Date</th>
                    <th>Type</th>
                </tr>
              </thead><tbody>';

    $count = 1;

    foreach ($patentData as $pt) {

        if (!empty($pt['grant_no'])) {
            $date = $pt['date_of_grant'];
            $typeDisplay = "Granted";
        } else {
            $date = $pt['date_of_publication'];
            $typeDisplay = "Application";
        }

        $html .= '<tr>';
        $html .= '<td>' . $count++ . '</td>';
        $html .= '<td>' . htmlspecialchars($pt['patent_id']) . '</td>';
        $html .= '<td>' . htmlspecialchars($pt['patent_title']) . '</td>';
        $html .= '<td>' . htmlspecialchars($pt['authors']) . '</td>';
        $html .= '<td>' . htmlspecialchars($date) . '</td>';
        $html .= '<td>' . htmlspecialchars($typeDisplay) . '</td>';
        $html .= '</tr>';
    }

    $html .= '</tbody></table>';
}

$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B2(b) - Research Output</h5>';
$html .= '<p style="font-style:italic; font-weight:500; text-align:left;">
    List research output and identify nature of classification<br>
    Classification as Patent / Intl. Journal Paper / National Journal Paper / Intl Conf paper etc.<br>
    (Please mention only published papers. Do not include accepted papers)<br>
    Please attach the 1st page of the published paper as proof.
</p>';

// Get year range
if (!empty($year)) {
    $year = (int)$year;
    $startDate = $year . '-07';
    $endDate = ($year + 1) . '-07';
}

// Step 1: Get only B2-marked article IDs
$this->db->select('article_id');
$this->db->from('article_preferences');
$this->db->where('selection', 'B2');
$this->db->where('staff_id', $staff_id);
if (!empty($year)) {
    $this->db->where('year', $year);
}
$b2_articles = $this->db->get()->result_array();
$b2_article_ids = array_column($b2_articles, 'article_id');

if (empty($b2_article_ids)) {
    $html .= '<table class="table table-bordered"><tr><td colspan="7" class="text-center">No Research Output Data Found.</td></tr></table>';
} else {
   $this->db->select("
    a.article_id, a.title, a.article_type, a.journal_type, a.indexed, a.quartiles AS quartile,
    a.published_in, a.journal, a.volumeno, a.issueno, a.pageno_from, a.pageno_to,
    GROUP_CONCAT(auth.pname ORDER BY auth.author_order SEPARATOR ', ') AS authors
");

    $this->db->from('research_publications_articles a');
    $this->db->join('research_publications_authors auth', 'a.article_id = auth.article_id');
    $this->db->where_in('a.article_id', $b2_article_ids);
    $this->db->group_by('a.article_id');
    $this->db->order_by('a.article_id');
    $selectedArticles = $this->db->get()->result_array();

    $html .= '<table class="table table-bordered" style="width:100%;">';
   $html .= '<thead>
<tr>
  <th style="background-color: #ffe6e6;">SI. No</th>
  <th style="background-color: #e6f7ff;">Article ID</th>
  <th style="background-color: #f9f2ec;">Title</th>
  <th style="background-color: #e8f5e9;">Authors</th>
  <th style="background-color: #fff0f5;">Published In</th>
  <th style="background-color: #fef9e7;">Type</th>
  <th style="background-color: #f3e5f5;">Indexed</th>
  <th style="background-color: #e0f7fa;">Quartile</th>
</tr>
</thead><tbody>';


    foreach ($selectedArticles as $article) {
    // Build 'Published In' content safely
    $publicationInfoParts = [];

    if (!empty($article['journal'])) {
        $publicationInfoParts[] = $article['journal'];
    }
    if (!empty($article['published_in'])) {
        $publicationInfoParts[] = 'Published in: ' . $article['published_in'];
    }
    if (!empty($article['volumeno'])) {
        $volume = $article['volumeno'];
        if (!empty($article['issueno'])) {
            $volume .= '(' . $article['issueno'] . ')';
        }
        $publicationInfoParts[] = 'Vol: ' . $volume;
    }
    if (!empty($article['pageno_from']) && !empty($article['pageno_to'])) {
        $publicationInfoParts[] = 'Pages: ' . $article['pageno_from'] . '-' . $article['pageno_to'];
    }

    $publishedIn = htmlspecialchars(implode(', ', $publicationInfoParts));

    // Output the row
    $html .= '<tr>';
    $html .= '<td>' . $count++ . '</td>';
$html .= '<td>' . htmlspecialchars($article['article_id'] ?? '') . '</td>';
$html .= '<td>' . htmlspecialchars($article['title'] ?? '') . '</td>';
$html .= '<td>' . htmlspecialchars($article['authors'] ?? '') . '</td>';
$html .= '<td>' . htmlspecialchars($publishedIn ?? '') . '</td>';
$typeDisplay = trim(($article['journal_type'] ?? '') . ' ' . ($article['article_type'] ?? ''));
$html .= '<td>' . htmlspecialchars($typeDisplay) . '</td>';
$html .= '<td>' . htmlspecialchars($article['indexed'] ?? '') . '</td>';
$html .= '<td>' . strtoupper(htmlspecialchars(trim((string)($article['quartile'] ?? '')))) . '</td>';
$html .= '</tr>';

}


    $html .= '</tbody></table>';
}
$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B3 - Motivating Students to Do Research</h5>';

// Step 1: Get only B3-selected article IDs for this user
$this->db->select('article_id');
$this->db->from('article_preferences');
$this->db->where('selection', 'B3');
$this->db->where('staff_id', $staff_id);
if (!empty($year)) {
    $this->db->where('year', $year);
}
$b3_articles = $this->db->get()->result_array();
$b3_article_ids = array_column($b3_articles, 'article_id');

if (empty($b3_article_ids)) {
    $html .= '<table class="table table-bordered"><tr><td colspan="7" class="text-center">No Student Research Projects Found.</td></tr></table>';
} else {
    $this->db->select("
    a.article_id, a.title, a.article_type, a.journal_type, a.indexed, a.quartiles AS quartile,
    a.published_in, a.journal, a.volumeno, a.issueno, a.pageno_from, a.pageno_to,
    GROUP_CONCAT(auth.pname ORDER BY auth.author_order SEPARATOR ', ') AS authors
");

    $this->db->from('research_publications_articles a');
    $this->db->join('research_publications_authors auth', 'a.article_id = auth.article_id');
    $this->db->where_in('a.article_id', $b3_article_ids);
    $this->db->group_by('a.article_id');
    $this->db->order_by('a.article_id');
    $selectedArticles = $this->db->get()->result_array();

    $html .= '<table class="table table-bordered" style="width:100%;">';
    $html .= '<thead>
<tr>
  <th>SI. No</th>
  <th>Article ID</th>
  <th>Title</th>
  <th>Authors</th>
  <th>Published In</th>
  <th>Type</th>
  <th>Indexed</th>
  <th>Quartile</th>
 
</tr>
</thead><tbody>';

    $teamNo = 1;
foreach ($selectedArticles as $article) {
    // Build 'Published In' content conditionally
    $publicationInfoParts = [];

    if (!empty($article['journal'])) {
        $publicationInfoParts[] = $article['journal'];
    }
    if (!empty($article['published_in'])) {
        $publicationInfoParts[] = 'Published in: ' . $article['published_in'];
    }
    if (!empty($article['volumeno'])) {
        $volume = $article['volumeno'];
        if (!empty($article['issueno'])) {
            $volume .= '(' . $article['issueno'] . ')';
        }
        $publicationInfoParts[] = 'Vol: ' . $volume;
    }
    if (!empty($article['pageno_from']) && !empty($article['pageno_to'])) {
        $publicationInfoParts[] = 'Pages: ' . $article['pageno_from'] . '-' . $article['pageno_to'];
    }

    $publishedIn = htmlspecialchars(implode(', ', $publicationInfoParts));

    // Render HTML row
    $html .= '<tr>';
    $html .= '<td>' . $teamNo++ . '</td>';
    $html .= '<td>' . htmlspecialchars($article['article_id']) . '</td>';
    $html .= '<td>' . htmlspecialchars($article['title']) . '</td>';
    $html .= '<td><p>' . htmlspecialchars($article['authors']) . '</p></td>';
    $html .= '<td>' . $publishedIn . '</td>';
   $typeDisplay = trim(($article['journal_type'] ?? '') . ' ' . ($article['article_type'] ?? ''));
$html .= '<td>' . htmlspecialchars($typeDisplay) . '</td>';
    $html .= '<td>' . htmlspecialchars($article['indexed']) . '</td>';
    $html .= '<td>' . strtoupper(htmlspecialchars(trim((string)($article['quartile'] ?? '')))) . '</td>';
    $html .= '</tr>';
}

    $html .= '</tbody></table>';
}
$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B4 - Conferences Organized / MMTTP Attended</h5>';

$html .= '<p style="font-style:italic; font-weight:500; text-align:left;">
            List the events organized or MMTTP attended.<br>
            Classify as International Conf / National Conf / FDP / STTP / Workshop etc / Malaviya Mission Teacher Training Program attended.
          </p>';

$this->db->select('event, from_date, to_date, organizer, classification');
$this->db->from('conference_organized');
$this->db->where('staffid', $staff_id);
if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_date = "{$matches[1]}-07-01";
    $end_date = "{$matches[2]}-06-30";
    $this->db->where("from_date >=", $start_date);
    $this->db->where("from_date<=", $end_date);
}

$this->db->order_by('from_date', 'ASC');

$queryB4 = $this->db->get();

$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#d1ecf1; color:#0c5460; text-align:left; font-weight:600;">Event Name</th>
    <th style="background-color:#cfe2ff; color:#084298; text-align:left; font-weight:600;">Date of Event</th>
    <th style="background-color:#d4edda; color:#155724; text-align:left; font-weight:600;">Organizer / Role</th>
    <th style="background-color:#fff3cd; color:#856404; text-align:left; font-weight:600;">Classification</th>
</tr></thead><tbody>';

if ($queryB4->num_rows() > 0) {
    foreach ($queryB4->result_array() as $row) {
         $event = htmlspecialchars(ucfirst(mb_strtolower($row['event'] ?? '', 'UTF-8')));
        $from = $row['from_date'] ? date('d-m-Y', strtotime($row['from_date'])) : '';
        $to = $row['to_date'] ? date('d-m-Y', strtotime($row['to_date'])) : '';
        $dateRange = ($from && $to && $from !== $to) ? "$from to $to" : $from;
        $organizer = htmlspecialchars($row['organizer']);
        $class = htmlspecialchars($row['classification']);

        $html .= '<tr>';
        $html .= '<td style="text-align:left;">' . $event . '</td>';
        $html .= '<td style="text-align:left;">' . $dateRange . '</td>';
        $html .= '<td style="text-align:left;">' . $organizer . '</td>';
        $html .= '<td style="text-align:left;">' . $class . '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr>
        <td colspan="4" class="text-center"
            style="cursor:pointer; color:#721c24; font-weight:500;"
            onclick="window.open(\'https://coe.ssn.edu.in/Staff/conference_organized\', \'_blank\')">
            No Conference / MMTTP Data Found. Click here to fill the details.
        </td>
    </tr>';
}


$html .= '</tbody></table>';


// Try with year filter first
$this->db->select('*')
         ->from('citations_hindex')
         ->where('staffid', $staff_id);

if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_date = "{$matches[1]}-07-01";
    $end_date = "{$matches[2]}-06-30";
    $this->db->where("time >=", $start_date)
             ->where("time <=", $end_date);
}

$this->db->order_by('time', 'DESC')
         ->limit(1);

$queryB5 = $this->db->get();

// If no match for year, get latest row without filter
if ($queryB5->num_rows() === 0) {
    $this->db->select('*')
             ->from('citations_hindex')
             ->where('staffid', $staff_id)
             ->order_by('time', 'DESC')
             ->limit(1);
    $queryB5 = $this->db->get();
}
$html .= '<h5 class="font-weight-bold mt-4 mb-2 text-left">
            B5 - Citations and h-index
          </h5>';

$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#d1ecf1; color:#0c5460; text-align:left; font-weight:600;">Metric</th>
    <th style="background-color:#d1ecf1; color:#0c5460; text-align:left; font-weight:600;">Google Scholar</th>
    <th style="background-color:#cfe2ff; color:#084298; text-align:left; font-weight:600;">Scopus</th>
    <th style="background-color:#d4edda; color:#155724; text-align:left; font-weight:600;">Marks</th>
</tr></thead><tbody>';

if ($queryB5->num_rows() > 0) {
    $row = $queryB5->row_array();

    $html .= '<tr>
                <td>Total No. of citations</td>
                <td>' . htmlspecialchars($row['gtotal_citations'] ?? '0') . '</td>
                <td>' . htmlspecialchars($row['stotal_citations'] ?? '0') . '</td>
                <td></td>
              </tr>';
    
    $html .= '<tr>
                <td>h-index</td>
                <td>' . htmlspecialchars($row['ghindex'] ?? '0') . '</td>
                <td>' . htmlspecialchars($row['shindex'] ?? '0') . '</td>
                <td></td>
              </tr>';

    $html .= '<tr>
                <td>Citations in the current Year</td>
                <td>' . htmlspecialchars($row['gcurrent_citation'] ?? '0') . '</td>
                <td>' . htmlspecialchars($row['scurrent_citation'] ?? '0') . '</td>
                <td></td>
              </tr>';
} else {
    $html .= '<tr><td colspan="4" style="text-align:center;">No data available.</td></tr>';
}

$html .= '</tbody></table>';

if ($queryB5->num_rows() === 0) {
    $html .= '<div style="margin-top:10px; text-align:center; cursor:pointer; color:#721c24; font-weight:500;"
                onclick="window.open(\'https://coe.ssn.edu.in/Staff/citations_hindex\', \'_blank\')">
                No Citation / h-index Data Found. Click here to fill the details.
              </div>';
}
 $staff_id = $this->input->get('staff_id');
$year = $this->input->get('year'); 

$academic_start = null;
$academic_end = null;

if (!empty($year) && preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $academic_start = "{$matches[1]}-07-01"; 
    $academic_end = "{$matches[2]}-06-30";   
}

$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B6 - Funded Projects</h5>';
$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#d1ecf1; color:#0c5460; text-align:center; font-weight:600;">Project Name</th>
    <th style="background-color:#cfe2ff; color:#084298; text-align:center; font-weight:600;">Funding Agency</th>
    <th style="background-color:#f8d7da; color:#721c24; text-align:center; font-weight:600;">Period</th>
    <th style="background-color:#d4edda; color:#155724; text-align:center; font-weight:600;">Amount in Rs.</th>
    <th style="background-color:#fff3cd; color:#856404; text-align:center; font-weight:600;">PI / Co-PI</th>
    <th style="background-color:#e2e3e5; color:#383d41; text-align:center; font-weight:600;">Status</th>
</tr></thead><tbody>';

// Build query
$this->db->select("fp.project_name, fp.funding_agency, fp.funded_from, fp.funded_to, 
                   fp.amount_rs, fp.current_status, 
                   fpf.role AS faculty_roles");
$this->db->from('funded_projects fp');
$this->db->join('funded_project_faculty fpf', 'fp.project_id = fpf.project_id'); // Use project_id to join
$this->db->where('fpf.staff_id', $staff_id); // Filter based on user

// Filter projects active during academic year
if ($academic_start && $academic_end) {
    $this->db->group_start();
        $this->db->where('fp.funded_from <=', $academic_end);
        $this->db->group_start();
            $this->db->where('fp.funded_to >=', $academic_start);
            $this->db->or_where('fp.funded_to IS NULL', null, false); 
        $this->db->group_end();
    $this->db->group_end();
}

$queryB6 = $this->db->get();

if ($queryB6->num_rows() > 0) {
    foreach ($queryB6->result_array() as $row) {
        $period = '';
        if (!empty($row['funded_from']) && !empty($row['funded_to'])) {
            $period = date('Y', strtotime($row['funded_from'])) . ' - ' . date('Y', strtotime($row['funded_to']));
        } elseif (!empty($row['funded_from'])) {
            $period = date('Y', strtotime($row['funded_from'])) . ' - Present';
        }

        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['project_name'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['funding_agency'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars($period ?? '') . '</td>';
        $html .= '<td>' . (!is_null($row['amount_rs']) ? number_format((float)$row['amount_rs']) : '0') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['faculty_roles'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['current_status'] ?? '') . '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/funded_project\', \'_blank\')"
                 style="cursor:pointer;">
                 <td colspan="6" style="text-align:center; color:#721c24; font-weight:500;">
                     No Funded Projects Data Found. Click here to fill the details.
                 </td>
              </tr>';
}

$html .= '</tbody></table>';
$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B7 - Consultancy / Testing / Training (Earning Revenue)</h5>';
 $staff_id = $this->input->get('staff_id');
$year = $this->input->get('year'); 

$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#d1ecf1; color:#0c5460; text-align:center; font-weight:600;">Title of Consultancy Project</th>
    <th style="background-color:#cfe2ff; color:#084298; text-align:center; font-weight:600;">Funding Agency</th>
    <th style="background-color:#f8d7da; color:#721c24; text-align:center; font-weight:600;">Period</th>
    <th style="background-color:#d4edda; color:#155724; text-align:center; font-weight:600;">Amount in Rs.</th>
    <th style="background-color:#fff3cd; color:#856404; text-align:center; font-weight:600;">Names of Faculty Involved</th>
</tr></thead><tbody>';

$this->db->select('project_title, company, duration_from, duration_to, Total_sactioned_amount, used_ssn_faculty');
$this->db->from('consultancy_form_details');
$this->db->where('staffid', $staff_id);
if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        $start_year = $matches[1];
        $end_year = $matches[2];
        $start_date = "{$start_year}-07-01";
        $end_date = "{$end_year}-06-30";

       $this->db->where("(duration_from <= '{$end_date}' AND duration_to >= '{$start_date}')");

    }
$queryB7 = $this->db->get();

if ($queryB7->num_rows() > 0) {
    foreach ($queryB7->result_array() as $row) {
    $period = '';
    if (!empty($row['duration_from']) && !empty($row['duration_to'])) {
        $period = date('Y', strtotime($row['duration_from'])) . ' - ' . date('Y', strtotime($row['duration_to']));
    }

    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['project_title'] ?? '') . '</td>';
    $html .= '<td>' . htmlspecialchars($row['company'] ?? '') . '</td>';
    $html .= '<td>' . htmlspecialchars($period ?? '') . '</td>';
    $html .= '<td>' . (!empty($row['Total_sactioned_amount']) ? number_format($row['Total_sactioned_amount']) : '0') . '</td>';
    $html .= '<td>' . htmlspecialchars($row['used_ssn_faculty'] ?? '') . '</td>';
    $html .= '</tr>';
}

} else {
    $html .= '<tr onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/consultancy_form\', \'_blank\')"
                 style="cursor:pointer;">
                 <td colspan="5" style="text-align:center; color:#721c24; font-weight:500;">
                     No Consultancy / Testing / Training Data Found. Click here to fill the details.
                 </td>
              </tr>';
}


$html .= '</tbody></table>';



    return $html;
}



public function get_partc_content($staff_id, $year)
{
    $mentor = trim($staff_id);

    // Get Staff Name
    $staff_query = $this->db->query("
        SELECT staffname FROM staff WHERE TRIM(staffid) = ? LIMIT 1
    ", [$mentor]);
    $staff_row = $staff_query->row();
    $staffname = $staff_row->staffname ?? '[Staff Not Found]';

    // Academic Year Parsing
    $start_year = $end_year = null;
    if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        $start_year = $matches[1];
        $end_year = $matches[2];
    }
    $start_date = "$start_year-05-01";
    $end_date = "$end_year-06-30";

    $students_result = $this->db->query("
    SELECT DISTINCT register_no 
    FROM mentor 
    WHERE TRIM(staff_id) = ? AND year = ?
", [$mentor, $year])->result();


    $student_list = array_map(fn($row) => $row->register_no, $students_result);

    if (empty($student_list)) {
        return '<p>No students found for this mentor.</p>';
    }

    // Max semester per student within selected year
    $in_clause = implode(',', array_fill(0, count($student_list), '?'));
    $params = array_merge($student_list, [$start_date, $end_date]);
    $query = $this->db->query("
        SELECT register_no, MAX(semester) AS max_sem 
        FROM mentor_report 
        WHERE register_no IN ($in_clause)
          AND registration_date BETWEEN ? AND ?
        GROUP BY register_no
    ", $params);

    // Categorize semesters - FIXED FOR EVEN BEFORE-ODD SEMESTERS
    $semesters = [
        'odd_before' => [], 
        'odd_after'  => [],
        'even_after' => []
    ];

    foreach ($query->result() as $row) {
        $reg = $row->register_no;
        $max = (int)$row->max_sem;

        // For students with max_sem >= 2 (even semesters)
        if ($max >= 2 && $max % 2 == 0) {
            $semesters['odd_before'][] = ['register_no' => $reg, 'sem' => $max - 2];
        }
        // For students with max_sem >= 1 (odd semesters)
        if ($max >= 1 && $max % 2 == 1) {
            $semesters['odd_before'][] = ['register_no' => $reg, 'sem' => $max - 1];
        }

        // Always include latest odd semester for after-odd
        $odd_sem = ($max % 2 == 1) ? $max : $max - 1;
        if ($odd_sem > 0) {
            $semesters['odd_after'][] = ['register_no' => $reg, 'sem' => $odd_sem];
        }

        // Include latest even semester if exists
        if ($max % 2 == 0 && $max > 0) {
            $semesters['even_after'][] = ['register_no' => $reg, 'sem' => $max];
        }
    }

    function get_stats($db, $students, $date_from = null, $date_to = null) {
        if (empty($students)) return ['students_with_arrear' => 0, 'total_arrears' => 0, 'avg_cgpa' => '-'];

        $params = [];
        $placeholders = [];

        foreach ($students as $s) {
            $placeholders[] = '(?, ?)';
            $params[] = $s['register_no'];
            $params[] = $s['sem'];
        }

        $date_filter = '';
        if ($date_from && $date_to) {
            $params[] = $date_from;
            $params[] = $date_to;
            $date_filter = " AND registration_date BETWEEN ? AND ? ";
        } elseif ($date_from) {
            $params[] = $date_from;
            $date_filter = " AND registration_date <= ? ";
        } elseif ($date_to) {
            $params[] = $date_to;
            $date_filter = " AND registration_date >= ? ";
        }

        $in_clause = implode(',', $placeholders);

        $arrear_query = $db->query("
            SELECT 
                COUNT(DISTINCT register_no) AS students_with_arrear,
                SUM(arrears) AS total_arrears
            FROM mentor_report
            WHERE (register_no, semester) IN ($in_clause)
              AND arrears > 0
              $date_filter
        ", $params);
        $arrear = $arrear_query->row();

        $cgpa_query = $db->query("
            SELECT 
                AVG(cgpa) AS avg_cgpa
            FROM mentor_report
            WHERE (register_no, semester) IN ($in_clause)
              $date_filter
        ", $params);
        $cgpa = $cgpa_query->row();

        return [
            'students_with_arrear' => $arrear->students_with_arrear ?? 0,
            'total_arrears' => $arrear->total_arrears ?? 0,
            'avg_cgpa' => $cgpa->avg_cgpa ? round($cgpa->avg_cgpa, 3) : '-'
        ];
    }

    // Date ranges for filtering
    $stats = [];
    $stats['odd_before']  = get_stats($this->db, $semesters['odd_before'], null, "$start_year-04-30");
    $stats['odd_after']   = get_stats($this->db, $semesters['odd_after'], "$start_year-11-01", "$end_year-04-30");
    $stats['even_after']  = get_stats($this->db, $semesters['even_after'], "$end_year-05-01", null);
    $stats['even_before'] = $stats['odd_after']; // Shared with after-odd results

    // Score A Calculation
    $num_students = count($student_list);
    $scoreA = min($num_students, 16);
    $mentor_display = htmlspecialchars($mentor . ' - ' . $staffname);

$html = '
<div id="partCContent" style="margin-top:20px; padding:15px; border:1px solid #ccc; text-align:left;">
    <h4 style="margin-top:0; margin-bottom:10px; font-weight:bold;">C1 - Mentoring / Counseling</h4>

<h4 style="margin-top:10px; font-weight:bold;">List of Students Mentored in ' . htmlspecialchars($year) . '</h4>
    <table border="1" cellpadding="4" cellspacing="0" width="40%" style="border-collapse:collapse; margin-bottom:20px; font-size: 13px;">
        <tr style="background:#f2f2f2;">
            <th style="padding:4px;">S.No</th>
            <th style="padding:4px;">Register Number</th>
        </tr>';

$sno = 1;
foreach ($student_list as $reg_no) {
    $html .= '<tr><td>' . $sno++ . '</td><td>' . htmlspecialchars($reg_no) . '</td></tr>';
}

$html .= '</table>
    <p><strong>Impact assessment for Mentoring of ' . $mentor_display . '</strong></p>
    <p><strong>Number of students mentored (N): ' . $num_students . '</strong></p>
    <p><strong>Score A = ' . $scoreA . ' (max = 20)</strong></p>

    <h4 style="margin-top:20px; margin-bottom:10px; font-weight:bold;">Score B:</h4>

    <p><strong>1. Odd Sem ' . htmlspecialchars($year) . '</strong></p>
    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse:collapse; margin-bottom:10px;">
        <tr style="background:#f2f2f2;">
            <th>Description</th>
            <th>Before Odd Sem<br><small>MAY - ' . $start_year . '</small></th>
            <th>After Odd Sem Results<br><small>NOV - ' . $start_year . '</small></th>
            <th>Is there any improvement?</th>
        </tr>
        <tr>
            <td>Number of students with arrears</td>
            <td>' . $stats['odd_before']['students_with_arrear'] . '</td>
            <td>' . $stats['odd_after']['students_with_arrear'] . '</td>
            <td></td>
        </tr>
        <tr>
            <td>Total number of arrears</td>
            <td>' . $stats['odd_before']['total_arrears'] . '</td>
            <td>' . $stats['odd_after']['total_arrears'] . '</td>
            <td></td>
        </tr>
        <tr>
            <td>Average marks of mentoring batch</td>
            <td>' . $stats['odd_before']['avg_cgpa'] . '</td>
            <td>' . $stats['odd_after']['avg_cgpa'] . '</td>
            <td></td>
        </tr>
    </table>
    <p><strong>Score out of 2.5 :</strong> ________</p>

    <p><strong>2. Even Sem ' . htmlspecialchars($year) . '</strong></p>
    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse:collapse; margin-bottom:10px;">
        <tr style="background:#f2f2f2;">
            <th>Description</th>
            <th>Before Even Sem<br><small> NOV - ' . $start_year . ' </small></th>
            <th>After Even Sem Results<br><small>MAY - ' . $end_year . '</small></th>
            <th>Is there any improvement?</th>
        </tr>
        <tr>
            <td>Number of students with arrears</td>
            <td>' . $stats['even_before']['students_with_arrear'] . '</td>
            <td>' . $stats['even_after']['students_with_arrear'] . '</td>
            <td></td>
        </tr>
        <tr>
            <td>Total number of arrears</td>
            <td>' . $stats['even_before']['total_arrears'] . '</td>
            <td>' . $stats['even_after']['total_arrears'] . '</td>
            <td></td>
        </tr>
        <tr>
            <td>Average marks of mentoring batch</td>
            <td>' . $stats['even_before']['avg_cgpa'] . '</td>
            <td>' . $stats['even_after']['avg_cgpa'] . '</td>
            <td></td>
        </tr>
    </table>
    <p><strong>Score out of 2.5 :</strong> ________</p>

    <table border="1" cellpadding="8" cellspacing="0" width="60%" style="border-collapse:collapse; margin-top:15px; margin-bottom:20px;">
        <tr style="background:#f9f9f9;">
            <th>Component</th><th>Score</th><th>Max Score</th>
        </tr>
        <tr><td>Odd Sem</td><td>______</td><td>2.5</td></tr>
        <tr><td>Even Sem</td><td>______</td><td>2.5</td></tr>
        <tr><td><strong>Score B (Odd + Even)</strong></td><td><strong>______</strong></td><td><strong>5</strong></td></tr>
    </table>
</div>';

  
    // Get mentored students
    $students = $this->db->query("SELECT DISTINCT register_no FROM mentor WHERE TRIM(staff_id) = ?", [$mentor])->result();
    
    // Determine program categories
    $ug_programs = [1001, 1002, 1003, 3001, 3002, 3003, 5001, 5002];
    $pg_programs = [2001, 2002, 2003, 4001, 4002, 4003, 4004, 4005, 6001, 6002];
    $mba_programs = [8001];
    $barch_programs = [7001];
    
    $html .= '
    <h4>Mentored Students Semester-Wise Arrear & CGPA Summary</h4>
    <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse;">
        <tr style="background:#f2f2f2;">
            <th>S.No</th>
            <th>Register No.</th>
            <th>Name</th>';
            
    
    $max_sem_query = $this->db->query("
        SELECT MAX(sem_count) as max_sem 
        FROM (
            SELECT register_no, COUNT(DISTINCT semester) as sem_count
            FROM student_course_registration 
            WHERE register_no IN (
                SELECT DISTINCT register_no 
                FROM mentor 
                WHERE TRIM(staff_id) = ?
            )
            GROUP BY register_no
        ) as sem_counts
    ", [$mentor]);
    $max_sem_row = $max_sem_query->row();
    $max_sem = $max_sem_row->max_sem ?? 0;
	$first_reg = $students[0]->register_no ?? null;
$sem_dates = [];

if ($first_reg) {
    $date_rows = $this->db->query("
        SELECT semester, MIN(registration_date) AS reg_date
        FROM student_course_registration
        WHERE register_no = ?
        GROUP BY semester
        ORDER BY semester ASC
    ", [$first_reg])->result();

    foreach ($date_rows as $row) {
        $sem = (int)$row->semester;
        $sem_dates[$sem] = date('Y-m-d', strtotime($row->reg_date));
    }
}

    
   for ($i = 1; $i <= $max_sem; $i++) {
    $html .= '<td colspan="2" class="cell-blue">End of Semester ' . $i . '</td>';
}

    $html .= '</tr><tr><td colspan="3"></td>';

for ($i = 1; $i <= $max_sem; $i++) {
    $date_text = isset($sem_dates[$i]) ? '<small>' . $sem_dates[$i] . '</small>' : '';
    $html .= '<td class="cell-olive">No of Arrears<br>' . $date_text . '</td>';
    $html .= '<td class="cell-olive">CGPA</td>';
}

    
    $html .= '</tr>';
    
    // Initialize summary arrays
    $semester_summary = [];
    for ($i = 1; $i <= $max_sem; $i++) {
        $semester_summary[$i] = [
            'students_with_arrear' => 0,
            'total_arrears' => 0,
            'cgpa_sum' => 0,
            'cgpa_count' => 0
        ];
    }
    
    $sno = 1;
    foreach ($students as $s) {
        $regno = $s->register_no;
        
        // Get student details
        $student_info = $this->db->query("
            SELECT name, program, admission_mode, cum_cr_trans_readmit, 
                   cum_cr_trans_readmit_total, cgpa_nume_trans_readmit, regulation 
            FROM student 
            WHERE register_no = ?
        ", [$regno])->row();
        
        if (!$student_info) continue;
        
        $name = $student_info->name;
        $program = $student_info->program;
        $admission_mode = strtolower($student_info->admission_mode);
        $transfer_credits = $student_info->cum_cr_trans_readmit;
        $transfer_gradepoints = $student_info->cgpa_nume_trans_readmit;
        $regulation = $student_info->regulation;
        
        // Get program details
        $program_info = $this->db->query("
            SELECT degree, credits_reqd_regular, credits_reqd_lateral 
            FROM program 
            WHERE program_id = ? AND regulation = ?
        ", [$program, $regulation])->row();
        
        if ($program_info) {
            $degree = $program_info->degree;
            $credits_regular = $program_info->credits_reqd_regular;
            $credits_lateral = $program_info->credits_reqd_lateral;
        } else {
            $degree = 'UG';
            $credits_regular = 0;
            $credits_lateral = 0;
        }
        
        $html .= "<tr>
            <td>$sno</td>
            <td>$regno</td>
            <td>$name</td>";
        
        // Get distinct exam registration dates
        $exam_dates = $this->db->query("
            SELECT DISTINCT a.registration_date as regdate
            FROM student_course_registration a
            JOIN mapping b ON a.registration_id = b.registration_id
            JOIN marks c ON b.dummyno = c.dummyno
            WHERE a.register_no = ?
            ORDER BY a.registration_date ASC
        ", [$regno])->result();
        
        $j = 1;
        foreach ($exam_dates as $row) {
            $exam_registration_date = $row->regdate;
            $raCount = 0;
            $cgpa = 0;
            $credits_registered = 0;
            $credits_earned = 0;
            $gradepoints_earned = 0;
            
            // Check withheld status
            $wh = $this->GM->withheld($regno, $exam_registration_date);
            
            if ($wh['wh_status'] == 0) {
                // Get current semester
                $sem_query = $this->db->query("
                    SELECT MAX(a.semester) as sem
                    FROM student_course_registration a
                    JOIN mapping b ON a.registration_id = b.registration_id
                    WHERE a.register_no = ? AND b.exam_registration_date = ?
                ", [$regno, $exam_registration_date])->row();
                $sem = $sem_query->sem ?? 0;
                
                // Get registered credits
                $this->db->select("a.credits, b.flag");
                $this->db->from('subject a');
                $this->db->join('student_course_registration b', 'a.subject_code = b.subject_code');
                $this->db->where('b.register_no', $regno);
                $this->db->where('b.registration_date <=', $exam_registration_date);
                $this->db->where_not_in('a.type', ['online course', 'ncc', 'vac']);
                $credits_query = $this->db->get();
                
                if ($credits_query->num_rows() > 0) {
                    foreach ($credits_query->result() as $row2) {
                        $flag = $row2->flag;
                        if ($flag != 1 && $flag != 2) {
                            $credits_registered += $row2->credits;
                        }
                    }
                }
                
                // Get earned credits and gradepoints
                $this->db->select("a.subject_code, b.exam_registration_date, d.credits, (c.gradepoint * d.credits) as gradepoints_earned, c.grade, c.result, c.gradepoint, a.flag");
                $this->db->from('student_course_registration a');
                $this->db->join('mapping b', 'a.registration_id = b.registration_id');
                $this->db->join('marks c', 'b.dummyno = c.dummyno');
                $this->db->join('subject d', 'a.subject_code = d.subject_code');
                $this->db->where('a.register_no', $regno);
                $this->db->where('b.exam_registration_date <=', $exam_registration_date);
                $this->db->where_not_in('d.type', ['online course', 'ncc', 'vac']);
                $this->db->where_not_in('c.grade', ['RA', 'W', 'SA', 'AB']);
                $this->db->where('c.gradepoint >=', 5);
                $earned_query = $this->db->get();
                
                if ($earned_query->num_rows() > 0) {
                    foreach ($earned_query->result() as $row3) {
                        $flag = $row3->flag;
                        if ($flag != 1 && $flag != 2) {
                            $credits_earned += $row3->credits;
                            $gradepoints_earned += $row3->gradepoints_earned;
                        }
                    }
                }
                
                // Handle elective courses for specific programs/semesters
                $is_elective_sem = (
                    ($degree == 'UG' && ($sem == 7 || $sem == 8)) ||
                    ($degree == 'M.Tech. Integ.' && $sem == 10)
                );
                
                if ($is_elective_sem) {
                    $elect = $this->GM->get_elective_credits($regno, $exam_registration_date);
                    $credits_registered += $elect['credits_registered'];
                    $credits_earned += $elect['credits_earned'];
                    $gradepoints_earned += $elect['gradepoints_earned'];
                }
                
                // Calculate arrears
                $this->db->select("distinct(a.subject_code)");
                $this->db->from('student_course_registration a');
                $this->db->join('mapping b', 'a.registration_id = b.registration_id');
                $this->db->join('marks c', 'b.dummyno = c.dummyno');
                $this->db->join('subject d', 'a.subject_code = d.subject_code');
                $this->db->where('a.register_no', $regno);
                $this->db->where('b.exam_registration_date <=', $exam_registration_date);
                $this->db->where_in('c.grade', ['RA', 'W', 'SA', 'AB']);
                $this->db->where_not_in('d.type', ['online course', 'ncc']);
                $arrear_query = $this->db->get();
                
                if ($arrear_query->num_rows() > 0) {
                    foreach ($arrear_query->result() as $row11) {
                        $ra_sub = $row11->subject_code;
                        $passed_query = $this->db->query("
                            SELECT c.result
                            FROM student_course_registration a
                            JOIN mapping b ON a.registration_id = b.registration_id
                            JOIN marks c ON b.dummyno = c.dummyno
                            WHERE a.register_no = ?
                            AND b.exam_registration_date <= ?
                            AND a.subject_code = ?
                            AND c.result = 'pass'
                            AND c.gradepoint >= 5
                        ", [$regno, $exam_registration_date, $ra_sub]);
                        
                        if ($passed_query->num_rows() == 0) {
                            $raCount++;
                        }
                    }
                }
                
                // Calculate CGPA
                if ($admission_mode == 'regular' || $admission_mode == 'lateral') {
                    $total_credits_earned = $credits_earned;
                    $total_gradepoints_earned = $gradepoints_earned;
                } else {
                    $total_credits_earned = $credits_earned + $transfer_credits;
                    $total_gradepoints_earned = $gradepoints_earned + $transfer_gradepoints;
                }
                
                $credits_required = in_array($admission_mode, ['lateral', 'readmitted_lateral_lack', 'readmitted_lateral_break']) 
                    ? $credits_lateral 
                    : $credits_regular;
                
                // Final semester calculation
                $is_final_sem = (
                    ($degree == 'UG' && $sem == 8) ||
                    ($degree == 'M.Tech. Integ.' && $sem == 10) ||
                    ($degree == 'PG' && $sem == 4)
                );
                
                if ($is_final_sem) {
                    if ($credits_required <= $total_credits_earned) {
                        if ($admission_mode == 'regular' || $admission_mode == 'lateral') {
                            $cgpa = $credits_required > 0 ? round($total_gradepoints_earned / $credits_required, 3) : 0;
                        } else {
                            $cgpa = $total_credits_earned > 0 ? round($total_gradepoints_earned / $total_credits_earned, 3) : 0;
                        }
                    } else {
                        $cgpa = $total_credits_earned > 0 ? round($total_gradepoints_earned / $total_credits_earned, 3) : 0;
                    }
                } else {
                    // Non-final semester
                    $cgpa = $total_credits_earned > 0 ? round($gradepoints_earned / $total_credits_earned, 3) : 0;
                }
                
                // Update semester summary
                if ($raCount > 0) {
                    $semester_summary[$j]['students_with_arrear']++;
                    $semester_summary[$j]['total_arrears'] += $raCount;
                }
                $semester_summary[$j]['cgpa_sum'] += $cgpa;
                $semester_summary[$j]['cgpa_count']++;
				     $reg_date = isset($sem_dates[$j]) ? $sem_dates[$j] : null;

$data = array(
    'register_no' => $regno,
    'semester' => $j,
    'arrears' => $raCount,
    'cgpa' => $cgpa,
    'mentor' => $this->session->userdata('username'),
    'registration_date' => $reg_date
);

$udata = array(
    'arrears' => $raCount,
    'cgpa' => $cgpa,
    'mentor' => $this->session->userdata('username'),
    'registration_date' => $reg_date
);

                                               $sdata=array('register_no'=>$regno,'semester'=>$j);
                                               $this->db->select('*');
                                               $this->db->where($sdata);
                                            $sqlk= $this->db->get('mentor_report');
                                               if($sqlk->num_rows() >0){
                                               $this->db->set($udata);
                                                 $this->db->where($sdata);
                                               $this->db->update('mentor_report');
                                                }else{
                                                  $this->db->insert('mentor_report',$data);
                                              }
                
                $html .= "<td>$raCount</td>";
                $html .= "<td>$cgpa</td>";
            } else {
                // Withheld status
                $html .= "<td>-</td>";
                $html .= "<td>-</td>";
            }
            
            $j++;
        }
        
        // Fill empty cells if student has fewer semesters
        $remaining_sems = $max_sem - (count($exam_dates));
        for ($k = 0; $k < $remaining_sems; $k++) {
            $html .= "<td>-</td><td>-</td>";
        }
        
        $html .= "</tr>";
        $sno++;
    }
   // After looping student data rows, add 3 separate rows for summary:

// Row 1: No. of Student with Arrear
$html .= '<tr><td colspan="3"></td>';  
for ($i = 1; $i <= $max_sem; $i++) {
    $students_with_arrear = $semester_summary[$i]['students_with_arrear'];
    $html .= "<td colspan='2'>No. of Student with Arrear<br><strong>$students_with_arrear</strong></td>";
}
$html .= '</tr>';

// Row 2: No. of Arrear Subjects
$html .= '<tr><td colspan="3"></td>';
for ($i = 1; $i <= $max_sem; $i++) {
    $total_arrears = $semester_summary[$i]['total_arrears'];
    $html .= "<td colspan='2'>No. of Arrear Subjects<br><strong>$total_arrears</strong></td>";
}
$html .= '</tr>';

// Row 3: CGPA Average
$html .= '<tr><td colspan="3"></td>';
for ($i = 1; $i <= $max_sem; $i++) {
    $avg_cgpa = $semester_summary[$i]['cgpa_count'] > 0 
        ? round($semester_summary[$i]['cgpa_sum'] / $semester_summary[$i]['cgpa_count'], 3)
        : '-';
    $html .= "<td colspan='2'>CGPA Average<br><strong>$avg_cgpa</strong></td>";
}
$html .= '</tr>';



    // ---------------- C2 - Involvement in Departmental Activities ----------------
    $html .= '</tbody></table>';

// ---------------- C2 - Involvement in Departmental Activities ----------------
$this->db->select('activity, mode');
$this->db->from('c2_departmental_activities');
$this->db->where('staff_id', $staff_id);
$this->db->where('year', $year);
$this->db->order_by('id', 'ASC');
$query = $this->db->get();
$activities = $query->result_array();

$html .= '<h5 class="font-weight-bold mt-4 mb-2 text-left">C2 - Involvement in Departmental Activities</h5>';

    if (!empty($activities)) {
        $html .= '<table class="table table-bordered table-striped" style="width:100%;">';
        $html .= '<thead>
                    <tr>
                        <th style="background-color:#d1ecf1; color:#0c5460; font-weight:600;">S.No</th>
                        <th style="background-color:#d4edda; color:#155724; font-weight:600;">Activity</th>
                        <th style="background-color:#fff3cd; color:#856404; font-weight:600;">Mode</th>
                    </tr>
                  </thead><tbody>';

        $i = 1;
        foreach ($activities as $row) {
            $html .= '<tr>
                        <td>' . $i++ . '</td>
                        <td>' . htmlspecialchars($row['activity']) . '</td>
                        <td>' . htmlspecialchars($row['mode']) . '</td>
                      </tr>';
        }

        $html .= '</tbody></table>';
    } else {
        $html .= '<p class="text-center text-muted">No Departmental Activities found for this year.</p>';
    }
// ---------------- C3 - Involvement in Institution Building Activities ----------------
$this->db->select('activity, role');
$this->db->from('c3_institutional_activities');
$this->db->where('staff_id', $staff_id);
$this->db->where('year', $year);
$this->db->order_by('id', 'ASC');
$queryC3 = $this->db->get();
$institutional_activities = $queryC3->result_array();

$html .= '<h5 class="font-weight-bold mt-4 mb-2 text-left">C3 - Involvement in Institution Building Activities</h5>';

if (!empty($institutional_activities)) {
    $html .= '<table class="table table-bordered table-striped" style="width:100%;">';
    $html .= '<thead>
                <tr>
                    <th style="background-color:#d1ecf1; color:#0c5460; font-weight:600;">S.No</th>
                    <th style="background-color:#d4edda; color:#155724; font-weight:600;">Activity</th>
                    <th style="background-color:#fff3cd; color:#856404; font-weight:600;">Role</th>
                </tr>
              </thead><tbody>';

    $i = 1;
    foreach ($institutional_activities as $row) {
        $html .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . htmlspecialchars($row['activity']) . '</td>
                    <td>' . htmlspecialchars($row['role']) . '</td>
                  </tr>';
    }

    $html .= '</tbody></table>';
} else {
    $html .= '<p class="text-center text-muted">No Institution Building Activities found for this year.</p>';
}



    return $html;
}
public function get_feedback($staff_id, $year, $semester_type) {
    $this->db->select('subject_code, score');
    $this->db->from('d_student_feedback');
    $this->db->where('staff_id', $staff_id);
    $this->db->where('year', $year);
    $this->db->where('semester_type', $semester_type);
    $query = $this->db->get();

    return $query->result_array();
}
public function get_subject_details_with_sections($subject_code, $staff_id, $year, $semester_type) {
    $yearParts = explode('-', $year);
    $startDate = $yearParts[0] . '-07-01';
    $endDate = $yearParts[1] . '-06-30';
    
    $sections = [];
    
    // Get from sublink
    $this->db->select('program.dept, sublink.section');
    $this->db->from('sublink');
    $this->db->join('program', 'program.program_id = sublink.program', 'left');
    $this->db->where('sublink.subcode', $subject_code);
    $this->db->where('sublink.staffid', $staff_id);
    $this->db->where('sublink.cycle >=', $startDate);
    $this->db->where('sublink.cycle <=', $endDate);
    
    if ($semester_type == 'odd') {
        $this->db->where_in('sublink.sem', [1, 3, 5, 7]);
    } else {
        $this->db->where_in('sublink.sem', [2, 4, 6, 8]);
    }
    
    $sublink_results = $this->db->get()->result_array();
    
    foreach ($sublink_results as $row) {
        $dept = $row['dept'] ?? '';
        $section = $row['section'] ?? '';
        
        $section_display = '';
        if (!empty($dept) || !empty($section)) {
            if (!empty($dept)) {
                $section_display .= $dept;
            }
            if (!empty($section)) {
                if (!empty($dept)) {
                    $section_display .= '-';
                }
                $section_display .= $section;
            }
        }
        
        if (!empty($section_display)) {
            $sections[$section_display] = $section_display;
        }
    }
    
    // Get from additional_lab_workload
    $this->db->select('program.dept, alw.section');
    $this->db->from('additional_lab_workload alw');
    $this->db->join('program', 'program.program_id = alw.program', 'left');
    $this->db->where('alw.subject_code', $subject_code);
    $this->db->where('alw.created_by', $staff_id);
    $this->db->where('alw.academic_year', $year);
    $this->db->where('alw.semester_type', $semester_type);
    
    $alw_results = $this->db->get()->result_array();
    
    foreach ($alw_results as $row) {
        $dept = $row['dept'] ?? '';
        $section = $row['section'] ?? '';
        
        $section_display = '';
        if (!empty($dept) || !empty($section)) {
            if (!empty($dept)) {
                $section_display .= $dept;
            }
            if (!empty($section)) {
                if (!empty($dept)) {
                    $section_display .= '-';
                }
                $section_display .= $section;
            }
        }
        
        if (!empty($section_display)) {
            $sections[$section_display] = $section_display;
        }
    }
    
    return array_values($sections);
}


public function get_appraisal_report_table($year)
{
    // Department mapping
    $dept_map = [
        'Civil Engineering' => 'CIV',
        'Mechanical Engineering' => 'MEC',
        'Chemical Engineering' => 'CHE',
        'Electrical and Electronics Engineering' => 'EEE',
        'Electronics and Communication Engineering' => 'ECE',
        'Biomedical Engineering' => 'BME',
        'Computer Science and Engineering' => 'CSE',
        'Information Technology' => 'INF',
        'English' => 'ENG',
        'Physics' => 'PHY',
        'Chemistry' => 'CHY',
        'Mathematics' => 'MAT',
        'Master of Business Administration' => 'MBA',
        'SSN Research Centre' => 'RCC',
        'COE' => 'COE'
    ];

    // Step 1: Get staff who completed all 4 parts
    $this->db->select('staff_id');
    $this->db->from('download_form');
    $this->db->where('year', $year);
    $this->db->where_in('part', ['A','B','C','D']);
    $this->db->group_by('staff_id');
   $this->db->having('COUNT(DISTINCT part) = 4');
    $all_staff_query = $this->db->get();
    $all_staff_ids = array_column($all_staff_query->result_array(), 'staff_id');

    // Step 2: Get per-part counts excluding all-parts staff
    $this->db->select('df.part, s.dept, COUNT(*) as total');
    $this->db->from('download_form df');
    $this->db->join('staff s', 'df.staff_id = s.staffid');
    $this->db->where('df.year', $year);
    if (!empty($all_staff_ids)) {
        $this->db->where_not_in('df.staff_id', $all_staff_ids);
    }
    $this->db->group_by(['df.part','s.dept']);
    $query = $this->db->get();

    // Arrange data
    $data = [];
    $dept_totals = array_fill_keys(array_values($dept_map), 0);
    $grand_total = 0;

    foreach ($query->result() as $row) {
        $dept_code = $dept_map[$row->dept] ?? $row->dept;
        if (!isset($data[$row->part])) {
            $data[$row->part] = array_fill_keys(array_values($dept_map), 0);
        }
        $data[$row->part][$dept_code] = $row->total;
        $dept_totals[$dept_code] += $row->total;
        $grand_total += $row->total;
    }

    // Step 3: Build HTML table
    $html = '<table class="table table-bordered">
                <thead>
                    <tr><th>Part</th>';
    foreach ($dept_map as $short) $html .= "<th>{$short}</th>";
    $html .= '<th>Total</th></tr></thead><tbody>';

    // Row-wise per part
    foreach ($data as $part => $row_data) {
        $row_total = array_sum($row_data);
        $html .= "<tr><td>{$part}</td>";
        foreach ($dept_map as $short) {
            $count = $row_data[$short] ?? 0;
            $html .= $count > 0
                ? "<td><a href='#' class='count-link' data-part='{$part}' data-dept='{$short}' data-year='{$year}'>{$count}</a></td>"
                : "<td>0</td>";
        }
        $html .= $row_total > 0
            ? "<td><a href='#' class='count-link' data-part='{$part}' data-dept='ALL' data-year='{$year}'>{$row_total}</a></td>"
            : "<td>0</td>";
        $html .= "</tr>";
    }

    // ALL-parts row (only staff who completed all parts)
    $all_counts = array_fill_keys(array_values($dept_map), 0);
    if (!empty($all_staff_ids)) {
        $this->db->select('s.dept, COUNT(DISTINCT df.staff_id) as total');
        $this->db->from('download_form df');
        $this->db->join('staff s', 'df.staff_id = s.staffid');
        $this->db->where_in('df.staff_id', $all_staff_ids);
        $this->db->group_by('s.dept');
        $all_query = $this->db->get();
        foreach ($all_query->result() as $row) {
            $dept_code = $dept_map[$row->dept] ?? $row->dept;
            $all_counts[$dept_code] = $row->total;
        }
    }
    $all_total = array_sum($all_counts);

    $html .= "<tr class='font-weight-bold bg-light'><td>ALL</td>";
    foreach ($dept_map as $short) {
        $count = $all_counts[$short];
        $html .= $count > 0
            ? "<td><a href='#' class='count-link' data-part='ALL' data-dept='{$short}' data-year='{$year}'>{$count}</a></td>"
            : "<td>0</td>";
    }
    $html .= "<td><a href='#' class='count-link' data-part='ALL' data-dept='ALL' data-year='{$year}'>{$all_total}</a></td></tr>";

    // Footer totals
    // Footer totals
$html .= "<tr class='font-weight-bold bg-light'><td>Total</td>";
foreach ($dept_map as $short) {
    $count = 0;
    // Count all staff for this dept
    $this->db->select('COUNT(*) as total');
    $this->db->from('download_form df');
    $this->db->join('staff s', 'df.staff_id = s.staffid');
    $this->db->where('df.year', $year);
    $this->db->where('s.dept', array_search($short, $dept_map) ?: $short);
    $total_query = $this->db->get();
    $count = $total_query->row()->total ?? 0;

    $html .= "<td><a href='#' class='count-link' data-part='TOTAL' data-dept='{$short}' data-year='{$year}'>{$count}</a></td>";
}

// Grand total
$this->db->select('COUNT(*) as grand_total');
$this->db->from('download_form df');
$this->db->where('df.year', $year);
$grand_query = $this->db->get();
$grand_total = $grand_query->row()->grand_total ?? 0;
$html .= "<td><a href='#' class='count-link' data-part='TOTAL' data-dept='ALL' data-year='{$year}'>{$grand_total}</a></td></tr>";


    $html .= '</tbody></table>';

    return $html;
}
public function get_appraisal_staff_list($year, $part, $dept_code)
{
    $dept_map = [
        'Civil Engineering' => 'CIV',
        'Mechanical Engineering' => 'MEC',
        'Chemical Engineering' => 'CHE',
        'Electrical and Electronics Engineering' => 'EEE',
        'Electronics and Communication Engineering' => 'ECE',
        'Biomedical Engineering' => 'BME',
        'Computer Science and Engineering' => 'CSE',
        'Information Technology' => 'INF',
        'English' => 'ENG',
        'Physics' => 'PHY',
        'Chemistry' => 'CHY',
        'Mathematics' => 'MAT',
        'Master of Business Administration' => 'MBA',
        'SSN Research Centre' => 'RCC',
        'COE' => 'COE'
    ];

    // Step 1: Get staff who completed all 4 parts
    $this->db->select('staff_id, MAX(downloaded_at) as downloaded_at');
    $this->db->from('download_form');
    $this->db->where('year', $year);
    $this->db->where_in('part', ['A','B','C','D']);
    $this->db->group_by('staff_id');
    $this->db->having('COUNT(DISTINCT part) = 4');
    $all_staff_query = $this->db->get();
    $all_staff_ids = array_column($all_staff_query->result_array(), 'staff_id');
    $all_staff_downloaded = array_column($all_staff_query->result_array(), 'downloaded_at', 'staff_id');

    // Step 2: Get staff list
    if ($part === 'ALL') {
        // Case: Show only "ALL" row per staff
        if (!empty($all_staff_ids)) {
            $this->db->select('s.staffid as staff_id, s.staffname as staff_name, s.dept');
            $this->db->from('staff s');
            $this->db->where_in('s.staffid', $all_staff_ids);

            // Filter by department
            if ($dept_code !== 'ALL') {
                $dept_name = array_search($dept_code, $dept_map) ?: $dept_code;
                $this->db->where('s.dept', $dept_name);
            }

            $this->db->order_by('s.staffname');
            $query = $this->db->get();
        } else {
            $query = null;
        }
    } else {
        // Case: TOTAL or single Part
        $this->db->select('df.staff_id, s.staffname as staff_name, s.dept, df.part, df.downloaded_at');
        $this->db->from('download_form df');
        $this->db->join('staff s', 'df.staff_id = s.staffid');
        $this->db->where('df.year', $year);

        if ($part === 'TOTAL') {
            // all staff, no restrictions
        } else {
            // Only one part, exclude all-completed
            if (!empty($all_staff_ids)) {
                $this->db->where_not_in('df.staff_id', $all_staff_ids);
            }
            $this->db->where('df.part', $part);
        }

        if ($dept_code !== 'ALL') {
            $dept_name = array_search($dept_code, $dept_map) ?: $dept_code;
            $this->db->where('s.dept', $dept_name);
        }

        $this->db->order_by('s.staffname, df.part');
        $query = $this->db->get();
    }

    // Build table
    $html = '<table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Staff ID</th>
                        <th>Staff Name</th>
                        <th>Department</th>
                        <th>Part</th>
                        <th>Downloaded At</th>
                    </tr>
                </thead>
                <tbody>';

    $i = 1;
    if ($part === 'ALL' && $query) {
        foreach ($query->result() as $row) {
            $downloaded = $all_staff_downloaded[$row->staff_id] ?? '';
            $html .= "<tr>
                        <td>{$i}</td>
                        <td>{$row->staff_id}</td>
                        <td>{$row->staff_name}</td>
                        <td>{$row->dept}</td>
                        <td>ALL</td>
                        <td>{$downloaded}</td>
                      </tr>";
            $i++;
        }
    } elseif ($query) {
        foreach ($query->result() as $row) {
            $html .= "<tr>
                        <td>{$i}</td>
                        <td>{$row->staff_id}</td>
                        <td>{$row->staff_name}</td>
                        <td>{$row->dept}</td>
                        <td>{$row->part}</td>
                        <td>{$row->downloaded_at}</td>
                      </tr>";
            $i++;
        }
    }

    if ($i === 1) {
        $html .= '<tr><td colspan="6" class="text-center">No records found</td></tr>';
    }

    $html .= '</tbody></table>';

    return $html;
}
public function get_consultancy_report_table($from_date, $to_date)
{
    // Department mapping
    $dept_map = [
        'Civil Engineering' => 'CIV',
        'Mechanical Engineering' => 'MEC',
        'Chemical Engineering' => 'CHE',
        'Electrical and Electronics Engineering' => 'EEE',
        'Electronics and Communication Engineering' => 'ECE',
        'Biomedical Engineering' => 'BME',
        'Computer Science and Engineering' => 'CSE',
        'Information Technology' => 'INF',
        'English' => 'ENG',
        'Physics' => 'PHY',
        'Chemistry' => 'CHY',
        'Mathematics' => 'MAT',
        'Master of Business Administration' => 'MBA',
        'SSN Research Centre' => 'RCC',
        'COE' => 'COE'
    ];

    // Initialize counters
    $data = [];
    foreach ($dept_map as $short) {
        $data[$short] = [
            'project' => 0,
            'testing' => 0,
            'training' => 0,
            'total' => 0
        ];
    }

    // Step 1: Fetch counts grouped by dept + consultancy_type
    $this->db->select('s.dept, c.consultancy_type, COUNT(DISTINCT c.claim_id) as cnt');
    $this->db->from('consultancy_form_details c');
    $this->db->join('staff s', 'c.staffid = s.staffid');
    $this->db->where("c.duration_from >=", $from_date);
    $this->db->where("c.duration_from <=", $to_date);
    $this->db->group_by(['s.dept', 'c.consultancy_type']);
    $query = $this->db->get();

    foreach ($query->result() as $row) {
        $dept_code = $dept_map[$row->dept] ?? $row->dept;

        $type = isset($row->consultancy_type) ? strtolower($row->consultancy_type) : 'unknown';

        if ($type === 'project') {
            $data[$dept_code]['project'] = $row->cnt;
        } elseif ($type === 'testing') {
            $data[$dept_code]['testing'] = $row->cnt;
        } elseif ($type === 'training') {
            $data[$dept_code]['training'] = $row->cnt;
        }

        $data[$dept_code]['total'] += $row->cnt;
    }

    // Step 2: Calculate grand totals
    $grand = ['project'=>0,'testing'=>0,'training'=>0,'total'=>0];
    foreach ($data as $dept => $row) {
        $grand['project'] += $row['project'];
        $grand['testing'] += $row['testing'];
        $grand['training'] += $row['training'];
        $grand['total']   += $row['total'];
    }

    // Step 3: Build HTML table
    $html = '<table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Department</th>
                        <th>Project</th>
                        <th>Testing</th>
                        <th>Training</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>';

    foreach ($dept_map as $dept => $short) {
        $row = $data[$short];
        $html .= "<tr>
            <td class='text-start'>{$dept}</td>
            <td class='text-center'>".($row['project'] > 0 ? "<a href='#' class='count-link' data-type='project' data-dept='{$dept}' data-from='{$from_date}' data-to='{$to_date}'>{$row['project']}</a>" : "0")."</td>
            <td class='text-center'>".($row['testing'] > 0 ? "<a href='#' class='count-link' data-type='testing' data-dept='{$dept}' data-from='{$from_date}' data-to='{$to_date}'>{$row['testing']}</a>" : "0")."</td>
            <td class='text-center'>".($row['training'] > 0 ? "<a href='#' class='count-link' data-type='training' data-dept='{$dept}' data-from='{$from_date}' data-to='{$to_date}'>{$row['training']}</a>" : "0")."</td>
            <td class='text-center'>".($row['total'] > 0 ? "<a href='#' class='count-link' data-type='total' data-dept='{$dept}' data-from='{$from_date}' data-to='{$to_date}'>{$row['total']}</a>" : "0")."</td>
        </tr>";
    }

    // Last row = grand totals
    $html .= "<tr class='fw-bold bg-light'>
                <td>Total</td>
                <td>".($grand['project'] > 0 ? "<a href='#' class='count-link' data-type='project' data-dept='all' data-from='{$from_date}' data-to='{$to_date}'>{$grand['project']}</a>" : "0")."</td>
                <td>".($grand['testing'] > 0 ? "<a href='#' class='count-link' data-type='testing' data-dept='all' data-from='{$from_date}' data-to='{$to_date}'>{$grand['testing']}</a>" : "0")."</td>
                <td>".($grand['training'] > 0 ? "<a href='#' class='count-link' data-type='training' data-dept='all' data-from='{$from_date}' data-to='{$to_date}'>{$grand['training']}</a>" : "0")."</td>
                <td>".($grand['total'] > 0 ? "<a href='#' class='count-link' data-type='total' data-dept='all' data-from='{$from_date}' data-to='{$to_date}'>{$grand['total']}</a>" : "0")."</td>
              </tr>";

    $html .= '</tbody></table>';

    return $html;
}
public function get_consultancy_staff_details($dept, $type, $from_date, $to_date)
{
    // Fetch consultancy details
    $this->db->select('c.claim_id, c.project_title, c.duration_from, c.duration_to, 
                       c.Total_sactioned_amount, c.revenue_amount, c.payement_terms');
    $this->db->from('consultancy_form_details c');
    $this->db->join('staff s', 'c.staffid = s.staffid');
    $this->db->where("c.duration_from >=", $from_date);
    $this->db->where("c.duration_from <=", $to_date);

    if ($dept !== 'all') {
        $this->db->where("s.dept", $dept);
    }

    if ($type !== 'total') {
        $this->db->group_start();
        $this->db->where("LOWER(c.consultancy_type)", strtolower($type));
        $this->db->or_where("c.consultancy_type IS NULL");
        $this->db->group_end();
    }

    $query = $this->db->get();

    if ($query->num_rows() == 0) {
        return "<div class='alert alert-warning text-center'>No records found.</div>";
    }

    // Build HTML table
    $html = '<table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Si.No</th>
                        <th>Claim ID</th>
                        <th>Title</th>
                        <th>Duration</th>
                        <th>Total Sanctioned Amount (Rs.)</th>
                        <th>Revenue to College (Rs.)</th>
                        <th>Payment Terms</th>
                        <th>Internal Staff</th>
                    </tr>
                </thead>
                <tbody>';

    $i = 1;
    foreach ($query->result() as $row) {
    // Fetch internal staff for this claim_id
    $this->db->select('s.staffname');
    $this->db->from('consultancy_form_staffs cs');
    $this->db->join('staff s', 'cs.internal_staff_id = s.staffid');
    $this->db->where('cs.claim_id', $row->claim_id);
    $staff_query = $this->db->get();

    $internal_staff = "None";
    if ($staff_query->num_rows() > 0) {
        $names = array_column($staff_query->result_array(), 'staffname');
        $internal_staff = implode(", ", $names);
    }

    $duration = date('d M Y', strtotime($row->duration_from)) . " - " . date('d M Y', strtotime($row->duration_to));
    $total_sanctioned = $row->Total_sactioned_amount ?? 0;
    $revenue = $row->revenue_amount ?? 0;

    $html .= "<tr>
                <td>{$i}</td>
                <td>{$row->claim_id}</td>
                <td>{$row->project_title}</td>
                <td>{$duration}</td>
                <td class='text-end'>".number_format($total_sanctioned)."</td>
                <td class='text-end'>".number_format($revenue)."</td>
                <td>{$row->payement_terms}</td>
                <td>{$internal_staff}</td>
              </tr>";
    $i++;
}


    $html .= '</tbody></table>';

    return $html;
}

public function get_funded_project_report_table($from_date, $to_date)
{
    // Department mapping
    $dept_map = [
        'Civil Engineering' => 'CIV',
        'Mechanical Engineering' => 'MEC',
        'Chemical Engineering' => 'CHE',
        'Electrical and Electronics Engineering' => 'EEE',
        'Electronics and Communication Engineering' => 'ECE',
        'Biomedical Engineering' => 'BME',
        'Computer Science and Engineering' => 'CSE',
        'Information Technology' => 'INF',
        'English' => 'ENG',
        'Physics' => 'PHY',
        'Chemistry' => 'CHY',
        'Mathematics' => 'MAT',
        'Master of Business Administration' => 'MBA',
        'SSN Research Centre' => 'RCC',
        'COE' => 'COE'
    ];

    // Initialize counters
    $data = [];
    foreach ($dept_map as $short) {
        $data[$short] = ['project_count' => 0];
    }

    // Step 1: Fetch counts grouped by dept
    $this->db->select('s.dept, COUNT(DISTINCT fp.project_id) as cnt');
    $this->db->from('funded_projects fp');
    $this->db->join('funded_project_faculty fpf', 'fp.project_id = fpf.project_id');
    $this->db->join('staff s', 'fpf.staff_id = s.staffid');
    $this->db->where("fp.funded_from >=", $from_date);
    $this->db->where("fp.funded_from <=", $to_date);
    $this->db->group_by(['s.dept']);
    $query = $this->db->get();

    foreach ($query->result() as $row) {
        $dept_code = $dept_map[$row->dept] ?? $row->dept;
        $data[$dept_code]['project_count'] = $row->cnt;
    }

    // Step 2: Calculate total projects
    $grand_total = 0;
    foreach ($data as $row) {
        $grand_total += $row['project_count'];
    }

    // Step 3: Build HTML table
    $html = '<table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Department</th>
                        <th class="text-center">No. of Projects</th>
                    </tr>
                </thead>
                <tbody>';

    foreach ($dept_map as $dept => $short) {
        $row = $data[$short];
        $count = $row['project_count'];
        $link = $count > 0
            ? "<a href='#' class='count-link fw-bold' data-dept='{$dept}' data-from='{$from_date}' data-to='{$to_date}'>{$count}</a>"
            : "0";

        $html .= "<tr>
                    <td>{$dept}</td>
                    <td class='text-center'>{$link}</td>
                  </tr>";
    }

    // Total row
    $html .= "<tr class='fw-bold bg-light'>
                <td>Total</td>
                <td class='text-center'>".($grand_total > 0 ? "<a href='#' class='count-link' data-dept='all' data-from='{$from_date}' data-to='{$to_date}'>{$grand_total}</a>" : "0")."</td>
              </tr>";

    $html .= '</tbody></table>';

    return $html;
}
public function get_funded_project_faculty($dept, $from_date, $to_date)
{
    if (empty($from_date) || empty($to_date)) {
        return '<div class="alert alert-danger">Invalid or missing date range.</div>';
    }

    // Fetch all funded projects with their faculty details
    $this->db->select('
        fp.project_id,
        fp.project_name,
        fp.funding_agency,
        fp.funded_from,
        fp.funded_to,
        fp.amount_rs,
        fp.current_status,
        s.staffname,
        s.dept,
        fpf.role
    ');
    $this->db->from('funded_projects fp');
    $this->db->join('funded_project_faculty fpf', 'fp.project_id = fpf.project_id');
    $this->db->join('staff s', 'fpf.staff_id = s.staffid');

    if ($dept != 'all') {
        $this->db->where('s.dept', $dept);
    }

    $this->db->where('fp.funded_from >=', $from_date);
    $this->db->where('fp.funded_from <=', $to_date);
    $this->db->order_by('fp.project_name', 'ASC');

    $query = $this->db->get()->result();

    if (empty($query)) {
        return '<div class="alert alert-info">No funded projects found for the selected criteria.</div>';
    }

    // Group data by project_id
    $projects = [];
    foreach ($query as $row) {
        $pid = $row->project_id;
        if (!isset($projects[$pid])) {
            $projects[$pid] = [
                'project_id' => $row->project_id,
                'project_name' => $row->project_name,
                'funding_agency' => $row->funding_agency,
                'period' => date('M Y', strtotime($row->funded_from)) . ' - ' . date('M Y', strtotime($row->funded_to)),
                'amount' => $row->amount_rs,
                'status' => $row->current_status,
                'roles' => []
            ];
        }
        $projects[$pid]['roles'][] = "{$row->staffname} ({$row->role})";
    }

    // Build HTML
    $html = '<table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 60px;">S.No</th>
                        <th class="text-center" style="width: 120px;">Project ID</th>
                        <th>Project Name</th>
                        <th>Funding Agency</th>
                        <th>Period</th>
                        <th class="text-end">Amount (Rs.)</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>';

    $i = 1;
    foreach ($projects as $p) {
        $roles = implode('<br>', $p['roles']);
        $html .= "<tr>
            <td class='text-center'>{$i}</td>
            <td class='text-center'>{$p['project_id']}</td>
            <td>{$p['project_name']}</td>
            <td>{$p['funding_agency']}</td>
            <td>{$p['period']}</td>
            <td class='text-end'>".number_format($p['amount'])."</td>
            <td>{$roles}</td>
            <td>{$p['status']}</td>
        </tr>";
        $i++;
    }

    $html .= '</tbody></table>';
    return $html;
}
public function get_patent_claims($ptype, $fromMonth, $faculty, $toMonth = null)
{
    $this->db->select('p.patent_id, p.patent_title, p.patent_type, p.date_of_publication, p.date_of_grant, GROUP_CONCAT(a.name SEPARATOR ", ") as authors');
    $this->db->from('patent p');
    $this->db->join('patent_authors a', 'a.patent_id = p.patent_id', 'left');

    // Filter by faculty if selected
    if ($faculty) {
        $this->db->where('p.staffid', $faculty);
    }

    // Filter by patent type if not "All"
    if ($ptype == 'Application') {
    $this->db->group_start()
             ->where('p.patent_type', 'Application')
             ->or_where('p.is_combined', 1)
             ->group_end();
}
elseif ($ptype == 'Granted') {
    $this->db->group_start()
             ->where('p.patent_type', 'Granted')
             ->or_where('p.is_combined', 1)
             ->group_end();
}
elseif ($ptype == 'All') {
    // Both option → combined only
    $this->db->where('p.is_combined', 1);
}

    
    if ($fromMonth) {
        // From date (first day of the month)
        $fromDate = date('Y-m-01 00:00:00', strtotime($fromMonth));

        if ($toMonth) {
            // If To month selected → last day of that month
            $toDate = date('Y-m-t 23:59:59', strtotime($toMonth));
        } else {
            // If To not selected → same month only
            $toDate = date('Y-m-t 23:59:59', strtotime($fromMonth));
        }

        $this->db->where('p.created_at >=', $fromDate);
        $this->db->where('p.created_at <=', $toDate);
    }

    $this->db->group_by('p.patent_id');
    $this->db->order_by('CAST(SUBSTRING_INDEX(p.patent_id, "-", -1) AS UNSIGNED)', 'ASC', false);

    $query = $this->db->get();
    $results = $query->result_array();

    $staffid = $this->session->userdata('username'); // current logged-in staff

    // Table build (same as your code)
    $table = '<table class="table table-bordered table-striped">
                <thead>
                    <tr style="background-color:#007BFF; color:white;">
                        <th style="background-color:#007BFF; color:white;">SI No</th>
                        <th style="background-color:#17A2B8; color:white;">Patent ID</th>
                        <th style="background-color:#FFC107; color:white;">Details</th>
                        <th style="background-color:#28A745; color:white;">Action</th>
                    </tr>
                </thead>
                <tbody>';

    $sno = 1;
    foreach ($results as $patent) {
        $date = $patent['date_of_publication'] ?: $patent['date_of_grant'];
        $authors = $patent['authors'] ?: '-';

        $details = $authors . ', "' . $patent['patent_title'] . '", ' 
                   . $patent['patent_type'] . ', ' 
                   . $date;

        $isApproved = $this->db->where('patent_id', $patent['patent_id'])
                               ->where('staffid', $staffid)
                               ->get('patent_approval')
                               ->num_rows() > 0;

        if ($isApproved) {
            $approveBtn = '<div class="text-center">
                                <button class="btn btn-success btn-sm" disabled>Approved</button>
                           </div>';
        } else {
            $approveBtn = '<div class="text-center">
                                <button class="btn btn-success btn-sm approvePatentBtn" 
                                    data-id="'.$patent['patent_id'].'">Approve</button>
                           </div>';
        }

        $table .= '<tr>
                    <td style="background-color:#E9ECEF;">'.$sno++.'</td>
                    <td style="background-color:#D1ECF1;">'.$patent['patent_id'].'</td>
                    <td style="background-color:#FFF3CD;">'.$details.'</td>
                    <td style="background-color:#D4EDDA;">'.$approveBtn.'</td>
                   </tr>';
    }

    $table .= '</tbody></table>';

    return (count($results) > 0) ? $table : '<p>No records found.</p>';
}

 public function insert_batch_subjects($data){
        return $this->db->insert_batch('subject_curriculum', $data);
    }
	
	
	/*public function get_subject_experts_table($cycle)
{
    if (empty($cycle)) {
        return '<div class="alert alert-danger">Please select a cycle.</div>';
    }

    // ================= SELECT =================
    $this->db->select('
        s.cycle,
        s.subcode AS subject_code,
        sub.subject_name,
        sub.regulation,
        MAX(scr.semester) AS semester,

      
      GROUP_CONCAT(
    DISTINCT
    CASE
        WHEN LENGTH(scr.register_no) >= 13
        THEN SUBSTRING(scr.register_no, LENGTH(scr.register_no) - 6, 4)
        ELSE NULL
    END
    ORDER BY 1
) AS program_code,

        
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.staffid END), st.staffid) AS int_staffid,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.name END), st.staffname) AS int_name,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.designation END), st.desg) AS int_designation,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.department END), st.dept) AS int_department,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.institution END),
            "Sri Sivasubramaniya Nadar College of Engineering") AS int_institution,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.address END), "") AS int_address,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.mobile END), st.mobile) AS int_mobile,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.email END), st.email) AS int_email,

       
        MAX(CASE WHEN se.type = "external1" THEN se.name END) AS ext1_name,
        MAX(CASE WHEN se.type = "external1" THEN se.designation END) AS ext1_designation,
        MAX(CASE WHEN se.type = "external1" THEN se.department END) AS ext1_department,
        MAX(CASE WHEN se.type = "external1" THEN se.institution END) AS ext1_institution,
        MAX(CASE WHEN se.type = "external1" THEN se.address END) AS ext1_address,
        MAX(CASE WHEN se.type = "external1" THEN se.mobile END) AS ext1_mobile,
        MAX(CASE WHEN se.type = "external1" THEN se.email END) AS ext1_email,

      
        MAX(CASE WHEN se.type = "external2" THEN se.name END) AS ext2_name,
        MAX(CASE WHEN se.type = "external2" THEN se.designation END) AS ext2_designation,
        MAX(CASE WHEN se.type = "external2" THEN se.department END) AS ext2_department,
        MAX(CASE WHEN se.type = "external2" THEN se.institution END) AS ext2_institution,
        MAX(CASE WHEN se.type = "external2" THEN se.address END) AS ext2_address,
        MAX(CASE WHEN se.type = "external2" THEN se.mobile END) AS ext2_mobile,
        MAX(CASE WHEN se.type = "external2" THEN se.email END) AS ext2_email,

      
        MAX(CASE WHEN se.type = "external3" THEN se.name END) AS ext3_name,
        MAX(CASE WHEN se.type = "external3" THEN se.designation END) AS ext3_designation,
        MAX(CASE WHEN se.type = "external3" THEN se.department END) AS ext3_department,
        MAX(CASE WHEN se.type = "external3" THEN se.institution END) AS ext3_institution,
        MAX(CASE WHEN se.type = "external3" THEN se.address END) AS ext3_address,
        MAX(CASE WHEN se.type = "external3" THEN se.mobile END) AS ext3_mobile,
        MAX(CASE WHEN se.type = "external3" THEN se.email END) AS ext3_email
    ');

    // ================= JOINS =================
    $this->db->from('sublink s');
    $this->db->join('subject_experts se', 'se.subject_code = s.subcode AND se.cycle = s.cycle', 'left');
    $this->db->join('staff st', 'st.staffid = s.staffid', 'left');
    $this->db->join('subject sub', 'sub.subject_code = s.subcode', 'left');
    $this->db->join(
        'student_course_registration scr',
        'scr.subject_code = s.subcode AND scr.registration_date = s.cycle',
        'left'
    );

    $this->db->where('s.cycle', $cycle);
    $this->db->where('s.coordinator', 1);

    $this->db->group_by('s.subcode, s.cycle, sub.subject_name, sub.regulation');
    $this->db->order_by(
        'CASE WHEN MAX(se.subject_code) IS NULL THEN 0 ELSE 1 END',
        '',
        false
    );

    $this->db->order_by('s.subcode', 'ASC');

    $data = $this->db->get()->result();

    if (empty($data)) {
        return '<div class="alert alert-info">No records found</div>';
    }

    // ================= HTML =================
    $html = '<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
    <thead class="bg-dark text-white">
        <tr>
            <th rowspan="2">S.No</th>
            <th rowspan="2">Cycle</th>
            <th rowspan="2">Degree</th>
			<th rowspan="2">Program</th>
			
            <th rowspan="2">Subject Code</th>
            <th rowspan="2">Subject Name</th>
            <th rowspan="2">Semester</th>
            <th rowspan="2">Regulation</th>

            <th colspan="8" class="bg-success text-center">Internal</th>
            <th colspan="7" class="bg-warning text-center">External 1</th>
            <th colspan="7" class="bg-info text-center">External 2</th>
            <th colspan="7" class="bg-secondary text-center">External 3</th>
        </tr>
        <tr>
            <th>Staff ID</th><th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>

            <th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>

            <th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>

            <th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>
        </tr>
    </thead><tbody>';

    // ===== DEGREE MAP =====
    $be = ['1001','1002','3001','3002','3003','5001'];
    $btech = ['1003','5002'];
    $me = ['2001','2002','4001','4002','4003','4004','4005','6001'];
    $mtech = ['2003','6002'];

    $i = 1;
    foreach ($data as $row) {

        $degreeArr = [];
$programArr = [];

if (!empty($row->program_code)) {

    $programCodes = explode(',', $row->program_code);

    foreach ($programCodes as $code) {
        $code = trim($code);
        $programArr[] = $code;

        // UG
        if (in_array($code, $be)) {
            $degreeArr[] = 'B.E.';
        }
        if (in_array($code, $btech)) {
            $degreeArr[] = 'B.Tech.';
        }

        // PG
        if (in_array($code, $me)) {
            $degreeArr[] = 'M.E.';
        }
        if (in_array($code, $mtech)) {
            $degreeArr[] = 'M.Tech.';
        }

        // Others
        if ($code == '8001') {
            $degreeArr[] = 'MBA';
        }
        if ($code == '7001') {
            $degreeArr[] = 'M.Tech. CSE (5YI)';
        }
    }
}

$degree  = !empty($degreeArr)
    ? implode(' / ', array_unique($degreeArr))
    : '-';

$program = !empty($programArr)
    ? implode(', ', array_unique($programArr))
    : '-';
	
	$year  = date('Y', strtotime($row->cycle));
$month = date('m', strtotime($row->cycle));

$cycleMap = [
    '05' => 'April / May',
    '11' => 'November / December'
];

$cycleText = ($cycleMap[$month] ?? 'Unknown Cycle') . ' ' . $year;

        $html .= "<tr>
            <td>{$i}</td>
            <td><b>{$cycleText}</b></td>
            <td><b>{$degree}</b></td>
			 <td>{$row->program_code}</td>
            <td>{$row->subject_code}</td>
            <td>{$row->subject_name}</td>
            <td>{$row->semester}</td>
            <td>{$row->regulation}</td>

            <td>{$row->int_staffid}</td>
            <td>{$row->int_name}</td>
            <td>{$row->int_designation}</td>
            <td>{$row->int_department}</td>
            <td>{$row->int_institution}</td>
            <td>{$row->int_address}</td>
            <td>{$row->int_mobile}</td>
            <td>{$row->int_email}</td>

            <td>{$row->ext1_name}</td>
            <td>{$row->ext1_designation}</td>
            <td>{$row->ext1_department}</td>
            <td>{$row->ext1_institution}</td>
            <td>{$row->ext1_address}</td>
            <td>{$row->ext1_mobile}</td>
            <td>{$row->ext1_email}</td>

            <td>{$row->ext2_name}</td>
            <td>{$row->ext2_designation}</td>
            <td>{$row->ext2_department}</td>
            <td>{$row->ext2_institution}</td>
            <td>{$row->ext2_address}</td>
            <td>{$row->ext2_mobile}</td>
            <td>{$row->ext2_email}</td>

            <td>{$row->ext3_name}</td>
            <td>{$row->ext3_designation}</td>
            <td>{$row->ext3_department}</td>
            <td>{$row->ext3_institution}</td>
            <td>{$row->ext3_address}</td>
            <td>{$row->ext3_mobile}</td>
            <td>{$row->ext3_email}</td>
        </tr>";

        $i++;
    }

    $html .= '</tbody></table></div>
    <div class="mt-3 text-right">
        <button class="btn btn-success btn-sm" onclick="exportToExcel()">
            <i class="fas fa-file-excel"></i> Export to Excel
        </button>
    </div>';

    return $html;
}*/

// Get summary statistics showing filled vs unfilled subjects
/*public function get_experts_summary($cycle)
{
    // 1. Total Subjects (from sublink)
    $this->db->select('COUNT(DISTINCT subcode) AS total_subjects');
    $this->db->from('sublink');
    $this->db->where('cycle', $cycle);
    $this->db->where('coordinator', 1);
    $total_subjects = $this->db->get()->row()->total_subjects ?? 0;

    // 2. Filled Subjects (sublink + subject_experts)
    $this->db->select('COUNT(DISTINCT s.subcode) AS filled_subjects');
    $this->db->from('sublink s');
    $this->db->join(
        'subject_experts se',
        'se.subject_code = s.subcode AND se.cycle = s.cycle',
        'inner'
    );
    $this->db->where('s.cycle', $cycle);
    $this->db->where('s.coordinator', 1);
    $filled_subjects = $this->db->get()->row()->filled_subjects ?? 0;

    // 3. Not Filled Subjects
    $not_filled_subjects = $total_subjects - $filled_subjects;

    // 4. Expert Statistics
    $this->db->select('
        COUNT(DISTINCT staffid) AS total_experts,
        SUM(CASE WHEN type = "Internal" THEN 1 ELSE 0 END) AS internal_count,
        SUM(CASE WHEN type = "External" THEN 1 ELSE 0 END) AS external_count
    ');
    $this->db->from('subject_experts');
    $this->db->where('cycle', $cycle);
    $experts = $this->db->get()->row();

    // HTML Output
    $html = '
    <div class="row mb-3">

        <div class="col-md-3">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>'.$total_subjects.'</h3>
                    <p>Total Subjects</p>
                </div>
                <div class="icon"><i class="fas fa-book"></i></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>'.$filled_subjects.'</h3>
                    <p>Filled Subjects</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>'.$not_filled_subjects.'</h3>
                    <p>Not Filled Subjects</p>
                </div>
                <div class="icon"><i class="fas fa-exclamation-circle"></i></div>
            </div>
        </div>

        

    </div>';

    return $html;
}*/
// Get detailed list of unfilled subjects
/*public function get_unfilled_subjects_details($cycle)
{
    $this->db->select('s.subcode');
    $this->db->from('sublink s');
    $this->db->join(
        'subject_experts se',
        'se.subject_code = s.subcode AND se.cycle = s.cycle',
        'left'
    );
    $this->db->where('s.cycle', $cycle);
    $this->db->where('s.coordinator', 1);
    $this->db->where('se.subject_code IS NULL', null, false);

    return array_column($this->db->get()->result_array(), 'subcode');
}*/
public function get_subject_experts_table($cycle)
{
    if (empty($cycle)) {
        return '<div class="alert alert-danger">Please select a cycle.</div>';
    }

    // ================= SELECT =================
    $this->db->select('
        s.cycle,
        s.subcode AS subject_code,
        sub.subject_name,
        sub.regulation,
        MAX(scr.semester) AS semester,

        /* SAFE program code extraction */
      GROUP_CONCAT(
    DISTINCT
    CASE
        WHEN LENGTH(scr.register_no) >= 13
        THEN SUBSTRING(scr.register_no, LENGTH(scr.register_no) - 6, 4)
        ELSE NULL
    END
    ORDER BY 1
) AS program_code,

        /* INTERNAL */
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.staffid END), st.staffid) AS int_staffid,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.name END), st.staffname) AS int_name,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.designation END), st.desg) AS int_designation,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.department END), st.dept) AS int_department,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.institution END),
            "Sri Sivasubramaniya Nadar College of Engineering") AS int_institution,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.address END), "") AS int_address,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.mobile END), st.mobile) AS int_mobile,
        COALESCE(MAX(CASE WHEN se.type = "internal" THEN se.email END), st.email) AS int_email,

        /* EXTERNAL 1 */
        MAX(CASE WHEN se.type = "external1" THEN se.name END) AS ext1_name,
        MAX(CASE WHEN se.type = "external1" THEN se.designation END) AS ext1_designation,
        MAX(CASE WHEN se.type = "external1" THEN se.department END) AS ext1_department,
        MAX(CASE WHEN se.type = "external1" THEN se.institution END) AS ext1_institution,
        MAX(CASE WHEN se.type = "external1" THEN se.address END) AS ext1_address,
        MAX(CASE WHEN se.type = "external1" THEN se.mobile END) AS ext1_mobile,
        MAX(CASE WHEN se.type = "external1" THEN se.email END) AS ext1_email,

        /* EXTERNAL 2 */
        MAX(CASE WHEN se.type = "external2" THEN se.name END) AS ext2_name,
        MAX(CASE WHEN se.type = "external2" THEN se.designation END) AS ext2_designation,
        MAX(CASE WHEN se.type = "external2" THEN se.department END) AS ext2_department,
        MAX(CASE WHEN se.type = "external2" THEN se.institution END) AS ext2_institution,
        MAX(CASE WHEN se.type = "external2" THEN se.address END) AS ext2_address,
        MAX(CASE WHEN se.type = "external2" THEN se.mobile END) AS ext2_mobile,
        MAX(CASE WHEN se.type = "external2" THEN se.email END) AS ext2_email,

        /* EXTERNAL 3 */
        MAX(CASE WHEN se.type = "external3" THEN se.name END) AS ext3_name,
        MAX(CASE WHEN se.type = "external3" THEN se.designation END) AS ext3_designation,
        MAX(CASE WHEN se.type = "external3" THEN se.department END) AS ext3_department,
        MAX(CASE WHEN se.type = "external3" THEN se.institution END) AS ext3_institution,
        MAX(CASE WHEN se.type = "external3" THEN se.address END) AS ext3_address,
        MAX(CASE WHEN se.type = "external3" THEN se.mobile END) AS ext3_mobile,
        MAX(CASE WHEN se.type = "external3" THEN se.email END) AS ext3_email
    ');

    // ================= JOINS =================
    $this->db->from('sublink s');
    $this->db->join('subject_experts se', 'se.subject_code = s.subcode AND se.cycle = s.cycle', 'left');
    $this->db->join('staff st', 'st.staffid = s.staffid', 'left');
    $this->db->join('subject sub', 'sub.subject_code = s.subcode', 'left');
	$this->db->where_not_in('sub.type', ['lab', 'project', 'vac']);
    $this->db->join(
        'student_course_registration scr',
        'scr.subject_code = s.subcode AND scr.registration_date = s.cycle',
        'left'
    );
	$this->db->where('sub.subcat !=', 'tcpl50');

    $this->db->where('s.cycle', $cycle);
    $this->db->where('s.coordinator', 1);

    $this->db->group_by('s.subcode, s.cycle, sub.subject_name, sub.regulation');
    $this->db->order_by(
        'CASE WHEN MAX(se.subject_code) IS NULL THEN 0 ELSE 1 END',
        '',
        false
    );

    $this->db->order_by('s.subcode', 'ASC');

    $data = $this->db->get()->result();

    if (empty($data)) {
        return '<div class="alert alert-info">No records found</div>';
    }

    // ================= HTML =================
    $html = '<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
    <thead class="bg-dark text-white">
        <tr>
            <th rowspan="2">S.No</th>
            <th rowspan="2">Cycle</th>
            <th rowspan="2">Degree</th>
			<th rowspan="2">Program</th>
			
            <th rowspan="2">Subject Code</th>
            <th rowspan="2">Subject Name</th>
            <th rowspan="2">Semester</th>
            <th rowspan="2">Regulation</th>

            <th colspan="8" class="bg-success text-center">Internal</th>
            <th colspan="7" class="bg-warning text-center">External 1</th>
            <th colspan="7" class="bg-info text-center">External 2</th>
            <th colspan="7" class="bg-secondary text-center">External 3</th>
        </tr>
        <tr>
            <th>Staff ID</th><th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>

            <th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>

            <th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>

            <th>Name</th><th>Designation</th><th>Department</th>
            <th>Institution</th><th>Address</th><th>Mobile</th><th>Email</th>
        </tr>
    </thead><tbody>';

    // ===== DEGREE MAP =====
    $be = ['1001','1002','3001','3002','3003','5001'];
    $btech = ['1003','5002'];
    $me = ['2001','2002','4001','4002','4003','4004','4005','6001'];
    $mtech = ['2003','6002'];

    $i = 1;
    foreach ($data as $row) {

        $degreeArr = [];
$programArr = [];

if (!empty($row->program_code)) {

    $programCodes = explode(',', $row->program_code);

    foreach ($programCodes as $code) {
        $code = trim($code);
        $programArr[] = $code;

        // UG
        if (in_array($code, $be)) {
            $degreeArr[] = 'B.E.';
        }
        if (in_array($code, $btech)) {
            $degreeArr[] = 'B.Tech.';
        }

        // PG
        if (in_array($code, $me)) {
            $degreeArr[] = 'M.E.';
        }
        if (in_array($code, $mtech)) {
            $degreeArr[] = 'M.Tech.';
        }

        // Others
        if ($code == '8001') {
            $degreeArr[] = 'MBA';
        }
        if ($code == '7001') {
            $degreeArr[] = 'M.Tech. CSE (5YI)';
        }
    }
}

$degree  = !empty($degreeArr)
    ? implode(' / ', array_unique($degreeArr))
    : '-';

$program = !empty($programArr)
    ? implode(', ', array_unique($programArr))
    : '-';
	
	$year  = date('Y', strtotime($row->cycle));
$month = date('m', strtotime($row->cycle));

$cycleMap = [
    '05' => 'April / May',
    '11' => 'November / December'
];

$cycleText = ($cycleMap[$month] ?? 'Unknown Cycle') . ' ' . $year;

        $html .= "<tr>
            <td>{$i}</td>
            <td><b>{$cycleText}</b></td>
            <td><b>{$degree}</b></td>
			 <td>{$row->program_code}</td>
            <td>{$row->subject_code}</td>
            <td>{$row->subject_name}</td>
            <td>{$row->semester}</td>
            <td>{$row->regulation}</td>

            <td>{$row->int_staffid}</td>
            <td>{$row->int_name}</td>
            <td>{$row->int_designation}</td>
            <td>{$row->int_department}</td>
            <td>{$row->int_institution}</td>
            <td>{$row->int_address}</td>
            <td>{$row->int_mobile}</td>
            <td>{$row->int_email}</td>

            <td>{$row->ext1_name}</td>
            <td>{$row->ext1_designation}</td>
            <td>{$row->ext1_department}</td>
            <td>{$row->ext1_institution}</td>
            <td>{$row->ext1_address}</td>
            <td>{$row->ext1_mobile}</td>
            <td>{$row->ext1_email}</td>

            <td>{$row->ext2_name}</td>
            <td>{$row->ext2_designation}</td>
            <td>{$row->ext2_department}</td>
            <td>{$row->ext2_institution}</td>
            <td>{$row->ext2_address}</td>
            <td>{$row->ext2_mobile}</td>
            <td>{$row->ext2_email}</td>

            <td>{$row->ext3_name}</td>
            <td>{$row->ext3_designation}</td>
            <td>{$row->ext3_department}</td>
            <td>{$row->ext3_institution}</td>
            <td>{$row->ext3_address}</td>
            <td>{$row->ext3_mobile}</td>
            <td>{$row->ext3_email}</td>
        </tr>";

        $i++;
    }

    $html .= '</tbody></table></div>
    <div class="mt-3 text-right">
        <button class="btn btn-success btn-sm" onclick="exportToExcel()">
            <i class="fas fa-file-excel"></i> Export to Excel
        </button>
    </div>';

    return $html;
}
public function get_experts_summary($cycle)
{
    /* ================= TOTAL SUBJECTS ================= */
    $this->db->select('COUNT(DISTINCT s.subcode) AS total_subjects');
    $this->db->from('sublink s');
    $this->db->join('subject sub', 'sub.subject_code = s.subcode', 'left');

    $this->db->where('s.cycle', $cycle);
    $this->db->where('s.coordinator', 1);

    $this->db->where_not_in('sub.type', ['LAB', 'PROJECT', 'VAC']);
    $this->db->where('sub.subcat !=', 'TCPL50');

    $total_subjects = $this->db->get()->row()->total_subjects ?? 0;

    /* ================= FILLED SUBJECTS ================= */
    $this->db->select('COUNT(DISTINCT s.subcode) AS filled_subjects');
    $this->db->from('sublink s');
    $this->db->join(
        'subject_experts se',
        'se.subject_code = s.subcode AND se.cycle = s.cycle',
        'inner'
    );
    $this->db->join('subject sub', 'sub.subject_code = s.subcode', 'left');

    $this->db->where('s.cycle', $cycle);
    $this->db->where('s.coordinator', 1);

    
    $this->db->where_not_in('sub.type', ['lab', 'project', 'vac']);
    $this->db->where('sub.subcat !=', 'tcpl50');

    $filled_subjects = $this->db->get()->row()->filled_subjects ?? 0;

    /* ================= NOT FILLED ================= */
    $not_filled_subjects = $total_subjects - $filled_subjects;

    /* ================= HTML ================= */
    $html = '
    <div class="row mb-3">

        <div class="col-md-3">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>'.$total_subjects.'</h3>
                    <p>Total Subjects</p>
                </div>
                <div class="icon"><i class="fas fa-book"></i></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>'.$filled_subjects.'</h3>
                    <p>Filled Subjects</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>'.$not_filled_subjects.'</h3>
                    <p>Not Filled Subjects</p>
                </div>
                <div class="icon"><i class="fas fa-exclamation-circle"></i></div>
            </div>
        </div>

    </div>';

    return $html;
}
// Get detailed list of unfilled subjects
public function get_unfilled_subjects_details($cycle)
{
    $this->db->select('s.subcode');
    $this->db->from('sublink s');

    $this->db->join(
        'subject_experts se',
        'se.subject_code = s.subcode AND se.cycle = s.cycle',
        'left'
    );

    $this->db->join(
        'subject sub',
        'sub.subject_code = s.subcode',
        'left'
    );

    $this->db->where('s.cycle', $cycle);
    $this->db->where('s.coordinator', 1);

    
    $this->db->where('se.subject_code IS NULL', null, false);

    
    $this->db->where_not_in('sub.type', ['lab', 'project', 'vac']);
    $this->db->where('sub.subcat !=', 'tcpl50');

    return array_column($this->db->get()->result_array(), 'subcode');
}
public function get_photocopy_summary($cycle) {
    // --------------------------------------------------------------
    // 1. Summary statistics (unchanged)
    // --------------------------------------------------------------
    $this->db->select('
        COUNT(*) as total_applications,
        COUNT(DISTINCT register_no) as total_students,
        COUNT(DISTINCT subject_code) as total_subjects,
        SUM(CASE WHEN result IS NOT NULL AND result != "" THEN 1 ELSE 0 END) as with_results,
        SUM(CASE WHEN result IS NULL OR result = "" THEN 1 ELSE 0 END) as without_results
    ');
    $this->db->from('photocopy_data');
    $this->db->where('cycle', $cycle);
    $summary = $this->db->get()->row();

    $total_applications = $summary->total_applications ?? 0;
    $total_students     = $summary->total_students ?? 0;
    $total_subjects     = $summary->total_subjects ?? 0;
    $with_results       = $summary->with_results ?? 0;
    $without_results    = $summary->without_results ?? 0;

    // --------------------------------------------------------------
    // 2. Prepare lab subject types (lit1 to lit10)
    // --------------------------------------------------------------
    $lab_subcats = [];
    for ($i = 1; $i <= 10; $i++) {
        $lab_subcats[] = 'lit' . $i;
    }

    // --------------------------------------------------------------
    // 3. Main query using raw SQL to properly join aggregated lab marks
    // --------------------------------------------------------------
    $sql = "
        SELECT 
            p.register_no,
            p.subject_code,
            p.semester,
            p.internals,
            p.total,               
            p.grandtotal,
            p.grade,
            p.result,
            p.faculty,
            p.dummyno,
            p.in_time,
            s.type AS subject_type,
            s.regulation,
            s.subcat AS subcat_type,    
            st.year_of_joining AS batch,
            COALESCE(lab.total_lab_marks, 0) AS lab_marks
        FROM photocopy_data p
        LEFT JOIN subject s ON p.subject_code = s.subject_code
        LEFT JOIN student st ON p.register_no = st.register_no
        LEFT JOIN (
            SELECT 
                register_no, 
                subject_code, 
                DATE(cycle) AS lab_cycle,
                SUM(marks) AS total_lab_marks
            FROM endsem_tcpc_lab_marks || esem_arrearlab_marks
            GROUP BY register_no, subject_code, DATE(cycle)
        ) lab ON p.register_no = lab.register_no 
              AND p.subject_code = lab.subject_code 
              AND DATE(p.cycle) = lab.lab_cycle
        WHERE p.cycle = ?
        ORDER BY p.register_no ASC
        LIMIT 100
    ";

    $recent = $this->db->query($sql, [$cycle])->result();

    // --------------------------------------------------------------
    // 4. Build HTML output (same as before but lab column logic updated)
    // --------------------------------------------------------------
    $html = '
    <div class="card card-success">
        <div class="card-header bg-success">
            <h3 class="card-title text-white">
                <i class="fas fa-copy"></i> Photocopy Data Summary - Cycle: ' . htmlspecialchars($cycle) . '
            </h3>
            <div class="card-tools">
                <span class="badge badge-light">Total: ' . number_format($total_applications) . ' records</span>
            </div>
        </div>
        <div class="card-body">';

    if($total_applications > 0) {
        $html .= '
            <div class="row">
                <div class="col-md-3"><div class="small-box bg-info"><div class="inner"><h3>' . number_format($total_applications) . '</h3><p>Total Applications</p></div><div class="icon"><i class="fas fa-file-alt"></i></div></div></div>
                <div class="col-md-3"><div class="small-box bg-success"><div class="inner"><h3>' . number_format($total_students) . '</h3><p>Unique Students</p></div><div class="icon"><i class="fas fa-users"></i></div></div></div>
                <div class="col-md-3"><div class="small-box bg-warning"><div class="inner"><h3>' . number_format($total_subjects) . '</h3><p>Unique Subjects</p></div><div class="icon"><i class="fas fa-book"></i></div></div></div>
                <div class="col-md-3"><div class="small-box bg-primary"><div class="inner"><h3>' . number_format($with_results) . '</h3><p>With Results</p></div><div class="icon"><i class="fas fa-check-circle"></i></div></div></div>
            </div>';
    } else {
        $html .= '<div class="alert alert-info">No photocopy data found for this cycle.</div>';
    }

    if(!empty($recent)) {
        $html .= '<hr><h5 class="text-success">Details</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-info text-white">
                    <tr>
                        <th>Register No.</th>
                        <th>Subject Code</th>
                        <th>Subject Type</th>
                        <th>Regulation</th>
                        <th>Batch</th>
                        <th>Dummy No</th>
                        <th>Semester</th>
                        <th>Internals</th>
                        <th>End Sem Theory</th>
                        <th>End Sem Lab</th>
                        <th>Grand Total</th>
                        <th>Grade</th>
                        <th>Result</th>
                        <th>Faculty</th>
                        <th>In Time</th>
                    </tr>
                </thead>
                <tbody>';
        
        foreach($recent as $row) {
            // Determine lab marks display:
            // Show only if subcat is in lit1..lit10 AND lab_marks > 0
			$display_subject_type = $row->subject_type; // default (e.g., 'theory')
    if (in_array($row->subject_type, $lab_subcats)) {
        // For lit1..lit10, show subcat (e.g., 'tcpt25') instead
        $display_subject_type = !empty($row->subcat_type) ? $row->subcat_type : $row->subject_type;
    }


            $lab_display = '-';
            if (in_array($row->subject_type, $lab_subcats) && $row->lab_marks > 0) {
                $lab_display = htmlspecialchars($row->lab_marks);
            }

            $html .= '<tr>
                <td>' . htmlspecialchars($row->register_no ?? '-') . '</td>
                <td>' . htmlspecialchars($row->subject_code ?? '-') . '</td>
                <td>' . htmlspecialchars($display_subject_type) . '   <!-- Changed here --> ' . '</td>
                <td>' . htmlspecialchars($row->regulation ?? '-') . '</td>
                <td>' . htmlspecialchars($row->batch ?? '-') . '</td>
                <td>' . htmlspecialchars($row->dummyno ?? '-') . '</td>
                <td>' . htmlspecialchars($row->semester ?? '-') . '</td>
                <td>' . htmlspecialchars($row->internals ?? '-') . '</td>
                <td>' . htmlspecialchars($row->total ?? '-') . '</td>
                <td>' . $lab_display . '</td>
                <td>' . htmlspecialchars($row->grandtotal ?? '-') . '</td>
                <td>' . htmlspecialchars($row->grade ?? '-') . '</td>
                <td>' . htmlspecialchars($row->result ?? '-') . '</td>
                <td>' . htmlspecialchars($row->faculty ?? '-') . '</td>
                <td>' . htmlspecialchars($row->in_time ?? '-') . '</td>
            </tr>';
        }
        
        $html .= '</tbody></table></div>';
    }

    $html .= '</div></div>';
    $html .= '<div class="mt-3 text-right">
                <button class="btn btn-sm btn-info" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export to Excel
                </button>
              </div>';
    
    return $html;
}

// Get Photocopy Details (from photocopy_details table)
public function get_photocopy_details($cycle) {
    // Get details with file information
    $this->db->select('
        id,
        register_no,
        name,
        mobile,
        no_of_subjects,
        subject_code,
        semester,
        filename,
        file,
        cycle,
		in_time
    ');
    $this->db->from('photocopy_details');
    $this->db->where('cycle', $cycle);
    $this->db->order_by('register_no', 'ASC');
    $query = $this->db->get()->result();

    $total_records = count($query);

    $html = '
    <div class="card card-info">
        <div class="card-header bg-info">
            <h3 class="card-title text-white">
                <i class="fas fa-copy"></i> Photocopy Details - Cycle: ' . htmlspecialchars($cycle) . '
            </h3>
            <div class="card-tools">
                <span class="badge badge-light">Total: ' . number_format($total_records) . ' records</span>
            </div>
        </div>
        <div class="card-body">';

    if(empty($query)) {
        $html .= '<div class="alert alert-info">No photocopy details found for cycle: ' . htmlspecialchars($cycle) . '</div>';
    } else {
        $html .= '<div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="bg-info text-white">
                        <tr>
                            <th>S.No</th>
                            <th>Register No</th>
                            <th>Student Name</th>
                            <th>Mobile</th>
                            <th>No of Subjects</th>
                            <th>Subject 1</th>
                            <th>Subject 2</th>
    <th>Subject 3</th>
    <th>Subject 4</th>
    <th>Subject 5</th>
                            <th>Semester</th>
							 <th>In Time</th>
                            
                           
                        </tr>
                    </thead>
                    <tbody>';
        
        $i = 1;
        foreach($query as $row) {
			$subjects = array_map('trim', explode(',', $row->subject_code ?? ''));

// Ensure exactly 5 columns
$subjects = array_pad($subjects, 5, '');
            
            
            
            $html .= '<tr>
    <td>' . $i++ . '</td>
    <td>' . htmlspecialchars($row->register_no ?? '-') . '</td>
    <td>' . htmlspecialchars($row->name ?? '-') . '</td>
    <td>' . htmlspecialchars($row->mobile ?? '-') . '</td>
    <td>' . htmlspecialchars($row->no_of_subjects ?? '-') . '</td>

    <td>' . htmlspecialchars($subjects[0]) . '</td>
    <td>' . htmlspecialchars($subjects[1]) . '</td>
    <td>' . htmlspecialchars($subjects[2]) . '</td>
    <td>' . htmlspecialchars($subjects[3]) . '</td>
    <td>' . htmlspecialchars($subjects[4]) . '</td>

    <td>' . htmlspecialchars($row->semester ?? '-') . '</td>
    <td>' . htmlspecialchars($row->in_time ?? '-') . '</td>
</tr>';
        }
        
        $html .= '</tbody></table></div>';
    }

    $html .= '</div></div>';
    
    // Add export buttons
    $html .= '<div class="mt-3 text-right">
               
                <button class="btn btn-sm btn-info" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export to Excel
                </button>
            </div>';
    
    return $html;
}

// REVALUATION FUNCTIONS

// Get Revaluation Summary Data (from revaluation_data table)
public function get_revaluation_summary($cycle) {
    // Get summary statistics
    $this->db->select('
        COUNT(*) as total_applications,
        COUNT(DISTINCT register_no) as total_students,
        COUNT(DISTINCT subject_code) as total_subjects,
        SUM(CASE WHEN in_time IS NOT NULL AND in_time != "" THEN 1 ELSE 0 END) as submitted_in_time
    ');
    $this->db->from('revaluation_data');
    $this->db->where('cycle', $cycle);
    $summary = $this->db->get()->row();

    // Check if summary exists and handle null values
    $total_applications = isset($summary->total_applications) ? $summary->total_applications : 0;
    $total_students = isset($summary->total_students) ? $summary->total_students : 0;
    $total_subjects = isset($summary->total_subjects) ? $summary->total_subjects : 0;
    $submitted_in_time = isset($summary->submitted_in_time) ? $summary->submitted_in_time : 0;

    // Get recent entries
    $this->db->select('register_no, subject_code, semester, in_time');
    $this->db->from('revaluation_data');
    $this->db->where('cycle', $cycle);
    $this->db->order_by('register_no', 'ASC');
    $this->db->limit(100);
    $recent = $this->db->get()->result();

    // Build HTML output
    $html = '
    <div class="card card-warning">
        <div class="card-header bg-warning">
            <h3 class="card-title text-white">
                <i class="fas fa-sync-alt"></i> Revaluation Data Summary - Cycle: ' . htmlspecialchars($cycle) . '
            </h3>
            <div class="card-tools">
                <span class="badge badge-light">Total: ' . number_format($total_applications) . ' records</span>
            </div>
        </div>
        <div class="card-body">';

    if($total_applications > 0) {
        $html .= '
            <!-- Summary Boxes -->
            <div class="row">
                <div class="col-md-4">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>' . number_format($total_applications) . '</h3>
                            <p>Total Applications</p>
                        </div>
                        <div class="icon"><i class="fas fa-file-alt"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>' . number_format($total_students) . '</h3>
                            <p>Unique Students</p>
                        </div>
                        <div class="icon"><i class="fas fa-users"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>' . number_format($submitted_in_time) . '</h3>
                            <p>Submitted In Time</p>
                        </div>
                        <div class="icon"><i class="fas fa-clock"></i></div>
                    </div>
                </div>
            </div>';
    } else {
        $html .= '<div class="alert alert-info">No revaluation data found for this cycle.</div>';
    }

    // Add recent entries table
    if(!empty($recent)) {
        $html .= '<hr><h5 class="text-warning">Recent Entries (Last 100)</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-warning text-white">
                    <tr>
                        <th>Register No</th>
                        <th>Subject Code</th>
                        <th>Semester</th>
                        <th>In Time</th>
                    </tr>
                </thead>
                <tbody>';
        
        foreach($recent as $row) {
            $in_time = (!empty($row->in_time)) ? date('d-m-Y H:i', strtotime($row->in_time)) : '-';
            
            $html .= '<tr>
                <td>' . htmlspecialchars($row->register_no ?? '-') . '</td>
                <td>' . htmlspecialchars($row->subject_code ?? '-') . '</td>
                <td>' . htmlspecialchars($row->semester ?? '-') . '</td>
                <td>' . $in_time . '</td>
            </tr>';
        }
        
        $html .= '</tbody></table></div>';
    }

    $html .= '</div></div>';
    
    // Add export buttons
    $html .= '<div class="mt-3 text-right">
                
                <button class="btn btn-sm btn-info" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export to Excel
                </button>
            </div>';
    
    return $html;
}

// Get Revaluation Details (from revaluation_details table)
public function get_revaluation_details($cycle) {
    // Get details with file information
    $this->db->select('
        id,
        register_no,
        name,
        mobile,
        no_of_subjects,
        subject_code,
        semester,
        filename,
        file,
        cycle,
		in_time
    ');
    $this->db->from('revaluation_details');
    $this->db->where('cycle', $cycle);
    $this->db->order_by('register_no', 'ASC');
    $query = $this->db->get()->result();

    $total_records = count($query);

    $html = '
    <div class="card card-warning">
        <div class="card-header bg-warning">
            <h3 class="card-title text-white">
                <i class="fas fa-sync-alt"></i> Revaluation Details - Cycle: ' . htmlspecialchars($cycle) . '
            </h3>
            <div class="card-tools">
                <span class="badge badge-light">Total: ' . number_format($total_records) . ' records</span>
            </div>
        </div>
        <div class="card-body">';

    if(empty($query)) {
        $html .= '<div class="alert alert-info">No revaluation details found for cycle: ' . htmlspecialchars($cycle) . '</div>';
    } else {
        $html .= '<div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="bg-warning text-white">
                        <tr>
                            <th>S.No</th>
                            <th>Register No</th>
                            <th>Student Name</th>
                            <th>Mobile</th>
                            <th>No of Subjects</th>
                            <th>Subject 1</th>
    <th>Subject 2</th>
    <th>Subject 3</th>
    <th>Subject 4</th>
    <th>Subject 5</th>
                            <th>Semester</th>
							<th>IN Time</th>
							
                            
                           
                        </tr>
                    </thead>
                    <tbody>';
        
        $i = 1;
        foreach($query as $row) {
			$subjects = array_map('trim', explode(',', $row->subject_code ?? ''));

// Ensure exactly 5 columns
$subjects = array_pad($subjects, 5, '');
            

            
            $html .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . htmlspecialchars($row->register_no ?? '-') . '</td>
                <td>' . htmlspecialchars($row->name ?? '-') . '</td>
                <td>' . htmlspecialchars($row->mobile ?? '-') . '</td>
                <td>' . htmlspecialchars($row->no_of_subjects ?? '-') . '</td>
                 <td>' . htmlspecialchars($subjects[0]) . '</td>
    <td>' . htmlspecialchars($subjects[1]) . '</td>
    <td>' . htmlspecialchars($subjects[2]) . '</td>
    <td>' . htmlspecialchars($subjects[3]) . '</td>
    <td>' . htmlspecialchars($subjects[4]) . '</td>

                <td>' . htmlspecialchars($row->semester ?? '-') . '</td>
				<td>' . htmlspecialchars($row->in_time ?? '-') . '</td>
               
              
               
            </tr>';
        }
        
        $html .= '</tbody></table></div>';
    }

    $html .= '</div></div>';
    
    // Add export buttons
    $html .= '<div class="mt-3 text-right">
                
                <button class="btn btn-sm btn-info" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export to Excel
                </button>
            </div>';
    
    return $html;
}
public function get_online_course_student_marks($degree, $branch, $batch, $register_no = null, $subject_code = null)
{
    $this->db->select("
        a.register_no,
        a.name,
        b.subject_code,
        s.subject_name,
        b.semester,
        b.registration_date AS cycle,
        MAX(mk.grandtotal) AS marks,
        MAX(mk.grade) AS grade
    ");

    $this->db->from('student a');
    $this->db->join('program p', 'a.program = p.program_id');
    $this->db->join('student_course_registration b', 'a.register_no = b.register_no');
    $this->db->join('subject s', 'b.subject_code = s.subject_code', 'left');
    $this->db->join('mapping mapp', 'b.registration_id = mapp.registration_id', 'left');
    $this->db->join('marks mk', 'mapp.dummyno = mk.dummyno', 'left');

    // Filters
    $this->db->where('a.status <>', 'discontinued');
    $this->db->where('a.year_of_joining', $batch);
    $this->db->where('p.degree', $degree);
    $this->db->where('a.program', $branch);
    $this->db->where('s.type', 'online course');

    // Optional filters
    if (!empty($register_no)) {
        $this->db->where('a.register_no', $register_no);
    }

    if (!empty($subject_code)) {
        $this->db->where('b.subject_code', $subject_code);
    }

    $this->db->group_by([
        'a.register_no',
        'a.name',
        'b.subject_code',
        's.subject_name',
        'b.semester',
        'b.registration_date'
    ]);

    $this->db->order_by('a.register_no');
    $this->db->order_by('b.semester');
    $this->db->order_by('b.subject_code');

    return $this->db->get();
}

  

    // Get all cycles
    public function get_all_cycles() {
        $this->db->distinct();
        $this->db->select('cycle');
        $this->db->from('result_regular');
        $this->db->order_by('cycle', 'DESC');
        return $this->db->get()->result();
    }

    // Get results by cycle
    public function get_results_by_cycle($cycle) {
        $this->db->where('cycle', $cycle);
        return $this->db->get('result_regular')->result_array();
    }

    // Update lock status
    public function update_lock_status($id, $value) {
        $data = array(
            'pdf' => $value,
            'status' => $value
        );
        
        $this->db->where('id', $id);
        return $this->db->update('result_regular', $data);
    }
// Update all lock status for a cycle
public function update_all_lock_status($cycle, $value) {
    $data = array(
        'pdf' => $value,
        'status' => $value
    );
    
    $this->db->where('cycle', $cycle);
    return $this->db->update('result_regular', $data);
}
// Get results by cycle with filters
public function get_results_by_cycle_with_filters($cycle, $regulation = '', $batch = '') {
    $this->db->where('cycle', $cycle);
    
    if (!empty($regulation)) {
        $this->db->where('regulation', $regulation);
    }
    
    if (!empty($batch)) {
        $this->db->where('batch', $batch);
    }
    
    return $this->db->get('result_regular')->result_array();
}
// Update all lock status with filters
public function update_all_lock_status_with_filters($cycle, $value, $regulation = '', $batch = '') {
    $data = array(
        'pdf' => $value,
        'status' => $value
    );
    
    $this->db->where('cycle', $cycle);
    
    if (!empty($regulation)) {
        $this->db->where('regulation', $regulation);
    }
    
    if (!empty($batch)) {
        $this->db->where('batch', $batch);
    }
    
    return $this->db->update('result_regular', $data);
}
// Get batches by cycle and regulation
public function get_batches_by_cycle_and_regulation($cycle, $regulation) {
    $this->db->distinct();
    $this->db->select('batch');
    $this->db->from('result_regular');
    $this->db->where('cycle', $cycle);
    $this->db->where('regulation', $regulation);
    $this->db->where('batch IS NOT NULL');
    $this->db->where('batch !=', '');
    $this->db->order_by('batch', 'DESC');
    $query = $this->db->get();
    return $query->result();
}
// Get revaluation results by cycle with filters
public function get_revaluation_results_by_cycle_with_filters($cycle, $regulation = '', $batch = '') {
    $this->db->where('cycle', $cycle);
    
    if (!empty($regulation)) {
        $this->db->where('regulation', $regulation);
    }
    
    if (!empty($batch)) {
        $this->db->where('batch', $batch);
    }
    
    return $this->db->get('result_revaluation')->result_array();
}

// Update revaluation lock status
public function update_revaluation_lock_status($id, $value) {
    $data = array(
        'pdf' => $value,
        'status' => $value
    );
    
    $this->db->where('id', $id);
    return $this->db->update('result_revaluation', $data);
}

// Update all revaluation lock status with filters
public function update_all_revaluation_lock_status_with_filters($cycle, $value, $regulation = '', $batch = '') {
    $data = array(
        'pdf' => $value,
        'status' => $value
    );
    
    $this->db->where('cycle', $cycle);
    
    if (!empty($regulation)) {
        $this->db->where('regulation', $regulation);
    }
    
    if (!empty($batch)) {
        $this->db->where('batch', $batch);
    }
    
    return $this->db->update('result_revaluation', $data);
}

    

    

public function get_assigned_subjects($cycle, $degree, $branch, $subcode = null) {

    $this->db->select('
        sublink.program,
        sublink.batch,
        sublink.regulation,
        sublink.section,
        sublink.subcode,
        sublink.sem,
        sublink.staffid,
        sublink.coordinator,
        subject.subject_name,

        (
          SELECT COUNT(*) 
          FROM sublink s2 
          WHERE s2.subcode = sublink.subcode 
          AND s2.coordinator = 1
          AND s2.cycle = sublink.cycle
        ) as has_coordinator
    ');

    $this->db->from('sublink');
    $this->db->join('subject', 'sublink.subcode = subject.subject_code', 'left');

    if(!empty($cycle)) {
        $date = date('Y-m-01', strtotime($cycle));
        $this->db->where('sublink.cycle', $date);
    }

    if(!empty($branch)) {
        $this->db->where('sublink.program', $branch);
    }

    if(!empty($subcode)) {
        $this->db->where('sublink.subcode', $subcode);
    }

    $this->db->where_not_in('subject.subcat', ['tcpl50']);
    $this->db->where_not_in('subject.type', ['lab','project','vac','ncc']);

    
    $this->db->order_by('sublink.sem', 'ASC');

    return $this->db->get()->result_array();
}

public function get_patent_report_table($from_date, $to_date)
{
    // 1. Get distinct patent types
    $this->db->distinct();
    $this->db->select('patent_type');
    $this->db->from('patent');
    $this->db->where('date_of_publication >=', $from_date);
    $this->db->where('date_of_publication <=', $to_date);
    $types_query = $this->db->get();
    
    $patent_types = [];
    foreach ($types_query->result() as $row) {
        if (!empty($row->patent_type)) {
            $patent_types[] = $row->patent_type;
        }
    }
    if (empty($patent_types)) {
        $patent_types = ['total'];
    } else {
        $patent_types[] = 'total';
    }

    // 2. Get departments from staff that appear in patent_authors (via empcode)
    $this->db->distinct();
    $this->db->select('s.dept');
    $this->db->from('patent_authors pa');
    $this->db->join('patent p', 'pa.patent_id = p.patent_id', 'inner');  // Fixed join
    $this->db->join('staff s', 'pa.empcode = s.staffid', 'inner');
    $this->db->where('p.date_of_publication >=', $from_date);
    $this->db->where('p.date_of_publication <=', $to_date);
    $this->db->where('pa.empcode IS NOT NULL');
    $this->db->where('pa.empcode !=', '');
    $this->db->group_by('s.dept');
    $dept_query = $this->db->get();
    
    $departments = [];
    foreach ($dept_query->result() as $row) {
        if (!empty($row->dept)) {
            $departments[] = $row->dept;
        }
    }
    sort($departments);
    
    if (empty($departments)) {
        return '<div class="alert alert-warning">No faculty authors found for the selected date range.</div>';
    }

    // 3. Initialize counts
    $counts = [];
    foreach ($departments as $dept) {
        $counts[$dept] = [];
        foreach ($patent_types as $type) {
            $counts[$dept][$type] = 0;
        }
    }

    // 4. Fetch actual counts
    $this->db->select('s.dept, p.patent_type, COUNT(DISTINCT p.patent_id) as cnt');
    $this->db->from('patent p');
    $this->db->join('patent_authors pa', 'p.patent_id = pa.patent_id', 'inner');  // Fixed
    $this->db->join('staff s', 'pa.empcode = s.staffid', 'inner');
    $this->db->where('p.date_of_publication >=', $from_date);
    $this->db->where('p.date_of_publication <=', $to_date);
    $this->db->where('pa.empcode IS NOT NULL');
    $this->db->where('pa.empcode !=', '');
    $this->db->group_by(['s.dept', 'p.patent_type']);
    $query = $this->db->get();

    foreach ($query->result() as $row) {
        $dept = $row->dept;
        $type = $row->patent_type;
        if (isset($counts[$dept][$type])) {
            $counts[$dept][$type] = $row->cnt;
        }
        if (isset($counts[$dept]['total'])) {
            $counts[$dept]['total'] += $row->cnt;
        }
    }

    // 5. Grand totals
    $grand = [];
    foreach ($patent_types as $type) {
        $grand[$type] = 0;
    }
    foreach ($counts as $dept => $row) {
        foreach ($patent_types as $type) {
            $grand[$type] += $row[$type];
        }
    }

    // 6. Build HTML table (same as before)
    $html = '<table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr><th>Department</th>';
    foreach ($patent_types as $type) {
        $html .= '<th>' . ucfirst($type) . '</th>';
    }
    $html .= '</thead><tbody>';

    foreach ($departments as $dept) {
        $html .= '<tr>';
        $html .= '<td class="text-start">' . htmlspecialchars($dept) . '</td>';
        foreach ($patent_types as $type) {
            $cnt = $counts[$dept][$type] ?? 0;
            if ($cnt > 0) {
                $html .= '<td class="text-center"><a href="#" class="patent-count-link" 
                           data-dept="' . htmlspecialchars($dept) . '" 
                           data-type="' . ($type == 'total' ? 'total' : $type) . '"
                           data-from="' . $from_date . '" 
                           data-to="' . $to_date . '">' . $cnt . '</a></td>';
            } else {
                $html .= '<td class="text-center">0</td>';
            }
        }
        $html .= '</tr>';
    }

    $html .= '<tr class="fw-bold bg-light"><td class="text-start">GRAND TOTAL</td>';
    foreach ($patent_types as $type) {
        $cnt = $grand[$type];
        if ($cnt > 0) {
            $html .= '<td class="text-center"><a href="#" class="patent-count-link" 
                       data-dept="all" 
                       data-type="' . ($type == 'total' ? 'total' : $type) . '"
                       data-from="' . $from_date . '" 
                       data-to="' . $to_date . '">' . $cnt . '</a></td>';
        } else {
            $html .= '<td class="text-center">0</td>';
        }
    }
    $html .= '</tr></tbody></table>';

    return $html;
}
public function get_patent_details_list($dept, $patent_type, $from_date, $to_date)
{
    $this->db->select('p.*, GROUP_CONCAT(DISTINCT s.staffname ORDER BY s.staffname SEPARATOR ", ") as inventors');
    $this->db->from('patent p');
    $this->db->join('patent_authors pa', 'p.patent_id = pa.patent_id', 'inner');
    $this->db->join('staff s', 'pa.empcode = s.staffid', 'inner');
    $this->db->where('p.date_of_publication >=', $from_date);
    $this->db->where('p.date_of_publication <=', $to_date);
    $this->db->where('pa.empcode IS NOT NULL');
    $this->db->where('pa.empcode !=', '');

    if ($dept !== 'all') {
        $this->db->where('s.dept', $dept);
    }
    if ($patent_type !== 'total') {
        $this->db->where('p.patent_type', $patent_type);
    }

    $this->db->group_by('p.patent_id');
    $this->db->order_by('p.date_of_publication', 'DESC');
    $query = $this->db->get();

    if ($query->num_rows() == 0) {
        return '<div class="alert alert-warning text-center">No patents found.</div>';
    }

    $html = '<table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>SI No</th>
                        <th>Patent ID</th>
                        <th>Patent Title</th>
                        <th>Patent Type</th>
                        <th>Publication No.</th>
                        <th>Publication Date</th>
                        <th>Grant No.</th>
                        <th>Grant Date</th>
                        <th>Inventors (Faculty)</th>
                    </tr>
                </thead>
                <tbody>';
    $i = 1;
    foreach ($query->result() as $row) {
        // Handle NULL values safely
        $patent_id = $row->patent_id ?? '';
        $patent_title = $row->patent_title ?? '';
        $patent_type_val = $row->patent_type ?? '';
        $application_no = $row->application_no ?? '';
        $grant_no = $row->grant_no ?? '';
        $inventors = $row->inventors ?? '';

        $publication_date = !empty($row->date_of_publication) ? date('d-m-Y', strtotime($row->date_of_publication)) : '-';
        $grant_date = !empty($row->date_of_grant) ? date('d-m-Y', strtotime($row->date_of_grant)) : '-';

        $html .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . htmlspecialchars($patent_id) . '</td>
                    <td>' . htmlspecialchars($patent_title) . '</td>
                    <td>' . htmlspecialchars($patent_type_val) . '</td>
                    <td>' . htmlspecialchars($application_no) . '</td>
                    <td>' . $publication_date . '</td>
                    <td>' . htmlspecialchars($grant_no) . '</td>
                    <td>' . $grant_date . '</td>
                    <td>' . htmlspecialchars($inventors) . '</td>
                </tr>';
    }
    $html .= '</tbody></table>';
    return $html;
}



    // MODEL


public function check_register($reg_no, $cycle)
{
    $this->db->where('register_no', $reg_no);

    $this->db->where('cycle', $cycle);

    return $this->db->get('withheld');
}



public function insert_withheld($data)
{
    return $this->db->insert('withheld', $data);
}



public function get_withheld_students($cycle)
{
    $this->db->select('w.*, s.name');

    $this->db->from('withheld w');

    $this->db->join(
        'student s',
        's.register_no = w.register_no',
        'left'
    );

    $this->db->where('w.cycle', $cycle);

    return $this->db->get()->result();
}
public function get_previous_count($reg_no, $cycle)
{
    $this->db->where('register_no', $reg_no);

    $this->db->where('cycle !=', $cycle);

    return $this->db->count_all_results('withheld');
}
public function get_previous_cycles($reg_no, $cycle)
{
    $this->db->select('cycle');

    $this->db->where('register_no', $reg_no);

    $this->db->where('cycle !=', $cycle);

    $query = $this->db->get('withheld');

    return $query->result();
}


public function publish_result($id)
{
    $this->db->where('id', $id);

    return $this->db->update('withheld', [
        'status' => 1
    ]);
}

public function delete_withheld($id)
{
    $this->db->where('id', $id);
    return $this->db->delete('withheld');
}
 public function get_student_by_regno($regno)
    {
        return $this->db
                    ->where('register_no', $regno)
                    ->get('student')
                    ->row_array();
    }

    // Update student
    public function update_student($regno, $data)
    {
        $this->db->where('register_no', $regno);
        return $this->db->update('student', $data);
    }
//Hema code end 

}
