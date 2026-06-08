<?php
 defined('BASEPATH') or exit('No direct script access allowed');
class COPO_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model_second', 'GMS');
        $this->load->model('Auth_model', 'AU');
        $this->load->model('Staff_model', 'SM');
        $this->staffid = $this->session->userdata('username');
        $this->ccode=3122;
    }

	public function fetch_co_chart_data($subject,$branch,$sem)
    {
          $res=array();
          $this->db->select('distinct(category)');
          $this->db->where('subcode', $subject);
          $this->db->where('program', $branch);
          $this->db->where('sem', $sem);
          $this->db->where("category like '%CO%'");
          $this->db->order_by('cycle', 'ASC');
          $this->db->order_by('category', 'ASC');
          $query =  $this->db->get('copo_final_attainment');
          //echo $this->db->last_query();
          $heading = array();

          array_push($heading ,"CO") ;

          $i=0;

          foreach ($query->result() as $row)
          {
                  ${"bardata$i"} = array();
                  $this->db->select('*');
                  $this->db->where('subcode', $subject);
                  $this->db->where('program', $branch);
                  $this->db->where('sem', $sem);
                  $this->db->where('category', $row->category);
                  $this->db->order_by('cycle', 'ASC');
                  $this->db->order_by('category', 'ASC');
                  $query2 =  $this->db->get('copo_final_attainment');
                  //echo $this->db->last_query();

                  array_push(${"bardata$i"},$row->category);


                  foreach ($query2->result() as $row2)
                  {
                       if($row2->value <= 0) $ann = '';
                       else $ann = (float)$row2->value.' - '.date('M y', strtotime($row2->cycle));

                       array_push(${"bardata$i"},(float)$row2->value);
                       array_push(${"bardata$i"} ,$ann) ;

                       array_push($res,date('M y', strtotime($row2->cycle)));
                  }
                  $i++;
          }
          $res2 = array_unique($res);
          foreach($res2 as $value){ array_push($heading ,$value) ; array_push($heading ,"{role:'annotation'}") ;   }

          $result = array();
          array_push($result ,$heading) ;

          for($a=0;$a<$i;$a++) { array_push($result ,${"bardata$a"}) ;  }

          return $result;
    }

    public function fetch_po_chart_data($subject,$branch,$sem)
    {
          $res=array();
          $this->db->select('distinct(category)');
          $this->db->where('subcode', $subject);
          $this->db->where('program', $branch);
          $this->db->where('sem', $sem);
          $this->db->where("category like '%PO%'");
          $this->db->order_by('category', 'ASC');
          $this->db->order_by('cycle', 'ASC');
          $query =  $this->db->get('copo_final_attainment');
          // echo $this->db->last_query();
          $heading = array();

          array_push($heading ,"PO") ;

          $i=$x=1;

          foreach ($query->result() as $row)
          {
                  ${"bardata$i"} = array();
                  $this->db->select('*');
                  $this->db->where('subcode', $subject);
                  $this->db->where('program', $branch);
                  $this->db->where('sem', $sem);
                  $this->db->where('category', 'PO'.$i);
                  $this->db->order_by('category', 'ASC');
                  $this->db->order_by('cycle', 'ASC');
                  $query2 =  $this->db->get('copo_final_attainment');
                  //echo $this->db->last_query();

                  array_push(${"bardata$i"},'PO'.$i);


                  foreach ($query2->result() as $row2)
                  {
                       if($row2->value <= 0) $ann = '';
                       else $ann = (float)$row2->value.' - '.date('M y', strtotime($row2->cycle));

                       array_push(${"bardata$i"},(float)$row2->value);
                       array_push(${"bardata$i"} ,$ann) ;

                       array_push($res,date('M y', strtotime($row2->cycle)));
                  }
                  $i++;
          }
          $res2 = array_unique($res);
          foreach($res2 as $value){ array_push($heading ,$value) ; array_push($heading ,"{role:'annotation'}") ;   }

          $result = array();
          array_push($result ,$heading) ;

          for($a=1;$a<$i;$a++) { array_push($result ,${"bardata$a"}) ;  }

          return $result;
    }

    public function fetch_esem_chart_data($subject,$branch,$sem)
    {
          $res=array();
          $this->db->select('*');
          $this->db->where('subcode', $subject);
          $this->db->where('program', $branch);
          $this->db->where('sem', $sem);
          $this->db->where('category', 'Esem_targetp');
          $this->db->order_by('cycle', 'ASC');
          $this->db->order_by('category', 'ASC');
          $query =  $this->db->get('copo_final_attainment');
          $heading = array();
          $bardata = array();

          array_push($heading ,'Cycle') ;
          array_push($heading ,'Percentage') ;
          array_push($heading ,"{role:'annotation'}") ;

          $i=0;
          foreach ($query->result() as $row)
          {
                   ${"bardata$i"} = array();

                   array_push(${"bardata$i"} ,date('F Y', strtotime($row->cycle))) ;
                   array_push(${"bardata$i"} ,(float)$row->value) ;
                   array_push(${"bardata$i"} ,(float)$row->value.' - '.date('M y', strtotime($row->cycle))) ;
                   $i++;
          }

          $result = array();
          array_push($result ,$heading) ;
          for($a=0;$a<$i;$a++) {  array_push($result ,${"bardata$a"}) ;  }

          return $result;
    }

    public function copo_save_target($cycle,$subject,$branch,$batch,$sem,$section,$cattarget,$esetarget,$copotarget)  //function for hod's to save target values(target_entry.php)
    {
        $data_arr = array('session'=>$cycle,'subcode'=>$subject,'branch'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section);
        $data = array_merge($data_arr, ['cat_target' => $cattarget,'esem_target' => $esetarget,'attainment_target' => $copotarget]);

        $this->db->select('*');
        $this->db->where($data_arr);
        $query=$this->db->get('copo_target_values');
        if($query->num_rows()<=0)
        {
            $this->db->insert('copo_target_values', $data);
        }else{
            $udata=array('cat_target' => $cattarget,'esem_target' => $esetarget,'attainment_target' => $copotarget);
            $this->db->set($udata);
            $this->db->where($data_arr);
            $this->db->update('copo_target_values');
        }
    }

    public function get_staffdetails() //to get the department and designation of logged in staff
    {
        $data=array();
        $this->db->select('dept,desg');
        $this->db->from('staff');
        $this->db->where('staffid',$this->staffid);
        $query2 = $this->db->get();
        $res2 = $query2->row();

        if(stripos($res2->desg,"Head"))
        {
             $data = array_merge($data,['hod' => '1']);
             $desg=$res2->desg;

             $dept = $res2->dept;
        }else{
            $this->db->select('desg');
            $this->db->from('exceptional');
            $this->db->where('username ',$this->staffid);
            $query3 = $this->db->get();
            if ($query3->num_rows() >0)
            {
                $res3 = $query3->row();
                if($res3->desg=='Admin')
                {
                    $desg=$res2->desg.'Head';
                    $dept = $res2->dept;
					$data = array_merge($data,['hod' => '1']);
                }else{
                    $desg=$res2->desg;
                    $dept = $res2->dept;
                }
            }else{

                if($this->staffid == '20200291' || $this->staffid == '20200384')
                {
                    $data = array_merge($data,['hod' => '1']);
                }else
                 {
                     $desg=$res2->desg;
                    $dept = $res2->dept;
                 }
            }
        }
        $res = array_merge($data,['dept' => $dept, 'desg' =>$desg]) ;
        return $res;
    }

    public function get_hod($dept)  //to get the HOD name of logged in staff department
    {
        $this->db->select('desg');
        $this->db->from('exceptional');
        $this->db->where('username ',$this->staffid);
        $query3 = $this->db->get();
        if ($query3->num_rows() >0)
        {
            $res3 = $query3->row();
            if($res3->desg=='Admin')
            {
                $hod = 'nil';
            }else{
                $this->db->select('staffname');
                $this->db->where('dept',$dept);
                $this->db->where("desg like '%Head%'");
                $queryh=$this->db->get('staff');
                $rowh = $queryh->row();
                $hod = $rowh->staffname;
            }
        }else{
                $this->db->select('staffname');
                $this->db->where('dept',$dept);
                $this->db->where("desg like '%Head%'");
                $queryh=$this->db->get('staff');
                $rowh = $queryh->row();
                $hod = $rowh->staffname;
        }
        return $hod;
    }

    public function get_staffsubject($cycle,$desg)  //to get the subjects taken by the logged in staff in the specific cycle if it's hod, all subjects will be listed
    {
        if(stripos($desg,"Head"))
        {
            $this->db->select('distinct(subcode)');
            $this->db->from('sublink');
            $this->db->where('cycle',$cycle);
            $this->db->where('regulation <>','2018');
            $this->db->order_by('subcode desc');
            $query = $this->db->get();
            $res = $query->row();
        }
        else{
            $this->db->select('distinct(subcode),sem');
            $this->db->from('sublink');
            $this->db->where('cycle',$cycle);
            $this->db->where('staffid',$this->staffid);
            $this->db->order_by('subcode desc');
            $query = $this->db->get();
            $res = $query->row();
        }
      // print_r($this->db->last_query());
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Subject </option>';
            foreach ($query->result() as $row) {
                    $option.= '<option value="'.$row->subcode.'">'.$row->subcode.'</option>';
            }
        }
        return $option;
    }

	public function get_studentbranch($cycle,$subject,$desg)  //to get the branch of the students studying the specific subject in the given cycle- if staff is hod or 1st semester, all departments will be listed
    {
        $flag=0;
        $option = '<option value=""> Choose Branch </option>';
        if(stripos($desg,"Head"))
        {
            $data = array('subcode'=>$subject,'cycle'=>$cycle);
        }
        else{
            $data = array('subcode'=>$subject,'cycle'=>$cycle,'staffid'=> $this->staffid);
        }

        $this->db->select("distinct(program)");
        $this->db->where($data);
        $query=$this->db->get('sublink');
        $res = $query->row();
		//echo $this->db->last_query();
        if ($query->num_rows() > 1 ) {

            foreach ($query->result() as $row) {
                if($row->program == 1000)
                {
                    $flag=1;
                    $this->session->set_userdata('student_branch',$row->program);
                }

            $this->db->select("distinct(program_id),program_name");
            $this->db->from('program');
            if($flag == 1)
            {
                $this->db->where_in('degree',array('B.E.', 'B.Tech.', 'B.E. / B.Tech.'));
            }else{
                $this->db->where('program_id',$row->program);
            }
            $query2=$this->db->get();
           // echo $this->db->last_query();
            foreach ($query2->result() as $res2) {
                    $option.= '<option value="'.$res2->program_id.'">'.$res2->program_name.'</option>';
            }
            }
        }else{
            if($res->program == 1000)
            {
                    $this->session->set_userdata('student_branch',$res->program);
                    $this->db->select("distinct(program_id),program_name");
                    $this->db->where("degree","B.E.");
                    $this->db->or_where("degree","B.Tech.");
                    $this->db->or_where("degree","B.E. / B.Tech.");
                    $query2=$this->db->get('program');
                    foreach ($query2->result() as $res2) {
                        $option.= '<option value="'.$res2->program_id.'">'.$res2->program_name.'</option>';
                    }
            }else
            {
                if ($query->num_rows() >0) {
                    foreach ($query->result() as $row) {
                        $program=$row->program;
                        $this->db->select("program_id,program_name");
                        $this->db->where("program_id", $program);
                        $query2=$this->db->get('program');
                        $res2 = $query2->row();
                        $option.= '<option value="'.$res2->program_id.'">'.$res2->program_name.'</option>';
                    }
                }
            }

        }
        return $option;
    }

    public function get_subjecttype($subject) //to get subject name, type and subcategory of the specific subject
    {
        $this->db->select("subject_name,type,subcat");
        $this->db->where("subject_code", $subject);
        $query=$this->db->get('subject');
        $row=$query->row();
        $type=$row->type;
        $subject_name=$row->subject_name;
        $subcat=$row->subcat;
        $res = array('type' => $type, 'subject_name' =>$subject_name, 'subcat'=>$subcat) ;
        return $res;
    }

    public function get_studentsem($cycle,$subject)  //to get the semester of the subject in the specific cycle
    {
        $this->db->select('distinct(sem)');
        $this->db->from('sublink');
        $this->db->where('cycle',$cycle);
        $this->db->where("subcode", $subject);
        $query2 = $this->db->get();
        $res2 = $query2->row();
        $sem = $res2->sem;
        return $sem;
    }

    public function get_regulation($cycle,$subject) //to get the regulation
    {
        $this->db->select('distinct(regulation)');
        $this->db->from('sublink');
        $this->db->where('cycle',$cycle);
        $this->db->where('subcode', $subject);
        $query2 = $this->db->get();
        $res2 = $query2->row();
        $regulation = $res2->regulation;
        return $regulation;
    }

    public function get_studentbatch($cycle,$subject,$branch,$sem,$desg)  //to get the batches studying the subject from given cycle,branch and semester
    {
        $this->db->select('dept,degree');
        $this->db->from('program');
        $this->db->where('program_id',$branch);
        $queryp=$this->db->get();
        $rowp = $queryp->row();
        $this->session->set_userdata('branch_name',$rowp->dept);

        if($rowp->degree == 'M.E.' || $rowp->degree == 'M.Tech.'  || $rowp->degree == 'M.B.A.'  || $rowp->degree == 'M.Tech. Integ.') { $this->session->set_userdata('student_branch',$branch); }
        else{ if($sem > 1)$this->session->set_userdata('student_branch',$branch); }

        if(stripos($desg,"Head")) $data = array();
        else $data = array('staffid'=>$this->staffid );

        $this->db->select("distinct(batch)");
        $this->db->where("cycle", $cycle);
        $this->db->where("subcode", $subject);
        $this->db->where($data);
        $query=$this->db->get('sublink');

        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Batch </option>';
            foreach ($query->result() as $row) {
                        $option.= '<option value="'.$row->batch.'">'.$row->batch.'</option>';
            }
        }
        return $option;
    }

    public function get_courseoutcome($subject,$branch,$regulation)  //to get the number od CO's mapped for the specific subject in the regulation
    {
            if($branch == 1000)$branch=1001;
			      $this->db->select("distinct(co)");
            $this->db->where("program", $branch);
            $this->db->where("subcode", $subject);
            $this->db->where("regulation", $regulation);
            $query=$this->db->get('copo');
		//	print_r($this->db->last_query());
            $coarray = array();

            $x=1;
            foreach ($query->result() as $row) {

                if ($row->co == 'CO'.$x)array_push($coarray,$row->co);
                $x++;
            }

            $res = array('coarray' => $coarray) ;
            return $res;
    }

    public function get_studentsection($cycle,$subject,$branch,$batch,$sem,$desg)  //to get the section of particular branch studying the specific subject in given cycle,branch,batch,semester
    {
        if(stripos($desg,"Head"))
        {
            $data = array('subcode'=>$subject,'cycle'=>$cycle,'program' => $branch,'batch' => $batch,'sem' => $sem);
        }
        else{
            $data = array('subcode'=>$subject,'cycle'=>$cycle,'staffid'=> $this->staffid, 'program' => $branch,'batch' => $batch,'sem' => $sem);
        }
        $this->db->select("distinct(section)");
        $this->db->where($data);
        $query=$this->db->get('sublink');
        $res = $query->row();

        $option ='no_section';
        if ($query->num_rows() >0) {
            if ($res->section != '' || $res->section != NULL) {

                $option = '<option value=""> Choose Section </option>';
                foreach ($query->result() as $row) {

                            $option.= '<option value="'.$row->section.'">'.$row->section.'</option>';
                }
            }
        }
        return $option;
    }

    public function get_target($cycle,$subject,$branch,$batch,$sem,$section)  // to get the target values of cat,end semester and attainment for specific subject
    {
        $cattarget=$esetarget=$attainment='';
        $url= $_SERVER['HTTP_REFERER'];
        if(stripos($url,'target_entry'))
        {
            $data = array('subcode'=>$subject,'sem'=>$sem);
        }else if(stripos($url,'co_attainment'))
        {
             if($sem==1 && $branch!=1000)$data = array('session'=>$cycle,'subcode'=>$subject,'branch'=>$branch,'batch'=>$batch,'sem'=>$sem);
             else $data = array('session'=>$cycle,'subcode'=>$subject,'branch'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section);
        }
        $t='';
        $sno=1;
        $this->db->select("*");
        $this->db->where($data);
        $query=$this->db->get('copo_target_values');
		//echo $this->db->last_query();
        if($query->num_rows()>0)
        {
            foreach ($query->result() as $row) {
                $cattarget = $row->cat_target;
                $esetarget = $row->esem_target;
                $attainment = $row->attainment_target;

                if($row->branch == 1000)$d='program_name as dep';
                else $d='dept as dep';

                $this->db->select($d);
                $this->db->from('program');
                $this->db->where('program_id',$row->branch);
                $querypr=$this->db->get();
                $rowpr = $querypr->row();

                $t.='<tr><td bgcolor="#AEC6CF" style="color:black;">'.$sno++.'</td><td>'.$row->subcode.'</td><td>'.$rowpr->dep.'</td><td>'.$row->sem.'</td><td>'.$row->section.'</td><td>'.$row->batch.'</td><td>'.date('F, Y', strtotime($row->session)).'</td><td>'.$row->cat_target.'</td><td>'.$row->esem_target.'</td><td>'.$row->attainment_target.'</td></tr>';
            }
        }

        $table = '<table border="1">
                <tr bgcolor="#AEC6CF" style="color:black;"><td>Sl.No</td><td>Subject Code</td><td>Branch</td><td>Sem</td><td>Section</td><td>Batch</td><td>Session</td><td>CAT</td><td>End Sem</td><td>Attainment</td>
                '.$t.'</table><br><br>';
        $table.='<tfoot>
            <tr>
            <td colspan="10"><button type="button" class="btn btn-success noExl" id="download_target">Download</button>
            </td></tr>
        </tfoot>';
        $table.='</table>';

        return array('result'=>true,'table'=>$table,'cattarget' =>$cattarget,'esetarget' =>$esetarget,'copotarget' =>$attainment);
    }

    public function get_satstatus($cycle,$subject,$branch,$batch,$sem,$section,$regulation,$desg)  // to check whether SAT exist for specific subject on the given datas
    {
        $count_sat=0;
        $regno=$this->ccode.substr($batch, -2).$branch;
        if($sem==1)
        {
            if($section==null || $section==''){
                 $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'program'=>$branch,'batch'=>$batch );
            }else{
                 $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'program'=>$branch,'batch'=>$batch,'section'=>$section);
            }

            $this->db->select('markid,staffid');
            $this->db->where($data);
            $query=$this->db->get('sublink');
            $res = $query->row();

			//echo $this->db->last_query();

            /*$this->db->select('staffname');
            $this->db->where('staffid',$res->staffid);
            $queryst=$this->db->get('staff');
            $rowst = $queryst->row();

            $this->session->set_userdata('subject_staffname',$rowst->staffname);
            $this->session->set_userdata('subject_staffid',$res->staffid); */

			//if($branch==1000) $sid = $res->staffid;
            //else $sid = $this->staffid;

			if(stripos($desg,"Head")) $sid = $res->staffid;
            else{
				  if($branch==1000) $sid = $res->staffid;
                  else $sid = $this->staffid;
			}

			 $sid = $res->staffid;

            $this->db->select('staffname');
            $this->db->where('staffid',$sid);
            $queryst=$this->db->get('staff');
            $rowst = $queryst->row();

            $this->session->set_userdata('subject_staffname',$rowst->staffname);
            $this->session->set_userdata('subject_staffid',$sid);


            foreach ($query->result() as $row)
            {
                $this->db->select("count(*) as sat_count");
				$this->db->from('sat_marks');
                $this->db->join('student', 'student.register_no=sat_marks.register_no');
				$this->db->where('student.status <>','discontinued');
                $this->db->where("markid",$row->markid);
                $this->db->where("sat","1");
                $this->db->where("gtotal <>","AB");
                $this->db->where("gtotal <>",NULL);
                $query2 = $this->db->get();
                $res2 = $query2->row();
                if ($res2->sat_count <=0)
                {
                    $this->db->select("count(*) as sat_count");
					$this->db->from('internal_marks_r2021');
					$this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
					$this->db->where('student.status <>','discontinued');
                    $this->db->where("markid",$row->markid);
                    $this->db->where("cat","4");
                    $this->db->where("gtotal <>","AB");
                    $this->db->where("gtotal <>",NULL);
                    $query2 = $this->db->get();
                    $res2 = $query2->row();
                }
                $count_sat=$count_sat+$res2->sat_count;
            }
            if ($count_sat == 0)$sat_status=0;
            else $sat_status=1;
        }else
        {
            if(stripos($desg,"Head"))
            {
                if($section==null || $section==''){
                        $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'program'=> $branch );
                }else{
                        $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'program'=> $branch,'section'=> $section);
                }
            }else{
                if($section==null || $section==''){
                        $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'staffid'=> $this->staffid,'program'=> $branch );
                }else{
                        $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'staffid'=> $this->staffid,'program'=> $branch,'section'=> $section);
                }
            }

            $this->db->select('markid,staffid,subtype');
            $this->db->where($data);
            $query=$this->db->get('sublink');
            $res = $query->row();

            $this->db->select('staffname');
            $this->db->where('staffid',$res->staffid);
            $queryst=$this->db->get('staff');
            $rowst = $queryst->row();

            $this->session->set_userdata('subject_staffname',$rowst->staffname);
            $this->session->set_userdata('subject_staffid',$res->staffid);

            if($res->subtype == '1')
            {
                $this->db->select("*");
				$this->db->from('sat_marks');
                $this->db->join('student', 'student.register_no=sat_marks.register_no');
                $this->db->where("markid",$res->markid);
                $this->db->where("sat","1");
                $this->db->where("sat_marks.register_no like '%".$regno."%'");
                $this->db->where("gtotal <>","AB");
                $this->db->where("gtotal <>",NULL);
				$this->db->where('student.status <>','discontinued');
                $query2 = $this->db->get();
                if ($query2->num_rows() <= 0)
                {
                    $this->db->select("*");
					$this->db->from('internal_marks_r2021');
					$this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
					$this->db->where('student.status <>','discontinued');
                    $this->db->where("markid",$res->markid);
                    $this->db->where("cat","4");
                    $this->db->where("internal_marks_r2021.register_no like '%".$regno."%'");
                    $this->db->where("gtotal <>","AB");
                    $this->db->where("gtotal <>",NULL);
                    $query2 = $this->db->get();
                }

                foreach ($query2->result() as $res2)
                {
                     if($sem ==2)
                     {
                        $this->db->select("section_II");
                        $this->db->where("register_no",$res2->register_no);
                        $query3 = $this->db->get('student');
                        $res3 = $query3->row();
                        if ($res3->section_II == $section)
                        {
                            $count_sat=$count_sat + 1;
                        }
                     }else
                     {
                        $this->db->select("section");
                        $this->db->where("register_no",$res2->register_no);
                        $query3 = $this->db->get('student');
                        $res3 = $query3->row();
                        if ($res3->section == $section)
                        {
                            $count_sat=$count_sat + 1;
                        }
                     }
                }

                if ($count_sat == 0)$sat_status=0;
                else $sat_status=1;
            }else
            {
                $this->db->select("count(*) as sat_count");
				$this->db->from('sat_marks');
                $this->db->join('student', 'student.register_no=sat_marks.register_no');
				$this->db->where('student.status <>','discontinued');
                $this->db->where("markid",$res->markid);
                $this->db->where("sat","1");
                $this->db->where("sat_marks.register_no like '%".$regno."%'");
                $this->db->where("gtotal <>","AB");
                $this->db->where("gtotal <>",NULL);
                $query2 = $this->db->get();
                $res2 = $query2->row();
                if ($res2->sat_count <=0)
                {
                    $this->db->select("count(*) as sat_count");
					$this->db->from('internal_marks_r2021');
					$this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
					$this->db->where('student.status <>','discontinued');
                    $this->db->where("markid",$res->markid);
                    $this->db->where("cat","4");
                    $this->db->where("internal_marks_r2021.register_no like '%".$regno."%'");
                    $this->db->where("gtotal <>","AB");
                    $this->db->where("gtotal <>",NULL);
                    $query2 = $this->db->get();
                    $res2 = $query2->row();
                }

                 if ($res2->sat_count == 0)$sat_status=0;
                 else $sat_status=1;
            }
        }

        return $sat_status;
    }

    public function get_endsem_markstatus($cycle,$subject,$branch,$batch,$sem,$section,$regulation) //only executed for LAB, to check end semester marks have been uploaded for the subject
    {
            $count_esem=0;
            if($sem==1)
            {
                if($section==null || $section==''){
                     $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
                }else{
                     $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'section'=>$section);
                }
                $this->db->select("markid");
                $this->db->where($data);
                $query=$this->db->get('sublink');

                foreach ($query->result() as $row) {
                    $this->db->select("count(*) as esem_count");
                    $this->db->where("markid",$row->markid);
                    $query2 = $this->db->get("esemlab_marks");
                    $res2 = $query2->row();
                    if ($res2->esem_count <=0)
                    {
                        $this->db->select("count(*) as esem_count");
                        $this->db->where("cycle", $cycle);
                        $this->db->where("subcode", $subject);
                        $query2=$this->db->get('esem_marks_r2021');
                    }
                    $count_esem=$count_esem+$res2->esem_count;
                }
                if ($count_esem == 0)$esem_status=0;
                else $esem_status=1;
            }else{
                if($section==null || $section==''){
                     $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'staffid'=> $this->session->userdata('subject_staffid'),'program'=> $branch );
                }else{
                     $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'staffid'=> $this->session->userdata('subject_staffid'),'program'=> $branch,'section'=>$section);
                }
                $this->db->select("markid");
                $this->db->where($data);
                $query=$this->db->get('sublink');
                $res = $query->row();

                $this->db->select("count(*) as esem_count");
                $this->db->where("markid",$res->markid);
                $query2 = $this->db->get("esemlab_marks");
                $res2 = $query2->row();
                if ($res2->esem_count <=0)
                {
                    $this->db->select("count(*) as esem_count");
                    $this->db->where("cycle", $cycle);
                    $this->db->where("subcode", $subject);
                    $query2=$this->db->get('esem_marks_r2021');
                }
                if ($res2->esem_count == 0)$esem_status=0;
                else $esem_status=1;
            }
            return $esem_status;
    }

    public function get_weightage($cycle,$subject,$branch,$batch,$sem,$section,$co_array,$expcount)  // to get the weightages for assignment,cat,sat etc. if it's  already given
    {
        $res=array();
        $divinternal='';
        $divexternal='';
        $p=$s=1;
        $status=0;
        if($sem==1)
        {
            if($section==NULL || $section=='' || $section=='all') $data = array( 'cycle'=>$cycle,'subcode'=>$subject,'batch'=>$batch,'sem'=>$sem,'staffid'=>$this->session->userdata('subject_staffid'));
            else  $data = array( 'cycle'=>$cycle,'subcode'=>$subject,'batch'=>$batch,'sem'=>$sem,'section'=>$section ,'staffid'=>$this->session->userdata('subject_staffid'));

            $res = array_merge($res,['hod_staff' => '2']);
        } else {
            $data = array( 'cycle'=>$cycle,'subcode'=>$subject,'program'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section ,'staffid'=>$this->session->userdata('subject_staffid'));

          //  if($this->session->userdata('subject_staffid') == $this->staffid || $this->AU->is_auth_user('admin')==TRUE) $res = array_merge($res,['hod_staff' => '1']);
              if($this->session->userdata('subject_staffid') == $this->staffid) $res = array_merge($res,['hod_staff' => '1']);
            else $res = array_merge($res,['hod_staff' => '0']);
        }


        $this->db->select("*");
        $this->db->where($data);
        $query=$this->db->get('copo_weightage');
		//echo $this->db->last_query();
        if($query->num_rows()>0)
        {
            foreach ($query->result() as $row)
            {
                $status=$row->status;

                if (strpos($row->category, 'internalco') === 0)$res = array_merge($res,['internal_no' => substr($row->category, -1)]);
                if (strpos($row->category, 'externalco') === 0)$res = array_merge($res,['external_no' => substr($row->category, -1)]);

                foreach($co_array as $value){
                    if($row->category == 'assignment_1')$res = array_merge($res,['ass_1'.$value.'' => $row->$value]);
                    if($row->category == 'assignment_2')$res = array_merge($res,['ass_2'.$value.''=> $row->$value]);
                    if($row->category == 'sat') $res = array_merge($res,['sat'.$value.''=> $row->$value]);
				          	if($row->category == 'labint') $res = array_merge($res,['labint'.$value.''=> $row->$value]);
                    if($row->category == 'tcpc_cat1')$res = array_merge($res,['tcpc_cat1'.$value.''=> $row->$value]);
                    if($row->category == 'tcpc_catII')$res = array_merge($res,['tcpc_catII'.$value.''=> $row->$value]);
                    if($row->category == 'course_exit_survey')$res = array_merge($res,['course_exit_survey'.$value.''=> $row->$value]);
                    for($i=1;$i<=$expcount;$i++)
                    {
                        if($row->category == 'experiment_'.$i.'')$res = array_merge($res,['experiment_'.$i.$value.''=> $row->$value]);
                    }
                    if (strpos($row->category, 'internalco') === 0){$res = array_merge($res,['internal'.$value.'' => $row->$value]);}
                    if (strpos($row->category, 'externalco') === 0){$res = array_merge($res,['external'.$value.'' => $row->$value]);}

                    if (strpos($row->category, 'internalco') === 0){
                        if($row->$value == 1)
                        {
                          $divinternal.='<select id="internalselect'.$p.'" name="internalselect'.$p.'" class="co_selectclass form-control input-sm" style="width:100px;margin-left:15px;">';
                          foreach($co_array as $value2){
                              if($value2 == $value)$divinternal.='<option id="'.$value.'" name="'.$value.'" selected>'.$value.'</option>';
                              else $divinternal.='<option id="'.$value2.'" name="'.$value2.'">'.$value2.'</option>';
                          }
                          $divinternal.='</select></td>';
                          $p++;
                        }
                    }

                    if (strpos($row->category, 'externalco') === 0){
                        if($row->$value == 1)
                        {
                          $divexternal.='<select id="externalselect'.$s.'" name="externalselect'.$s.'" class="co_selectclass form-control input-sm" style="width:100px;margin-left:15px;">';
                          foreach($co_array as $value2){
                              if($value2 == $value)$divexternal.='<option id="'.$value.'" name="'.$value.'" selected>'.$value.'</option>';
                              else $divexternal.='<option id="'.$value2.'" name="'.$value2.'">'.$value2.'</option>';
                          }
                          $divexternal.='</select></td>';
                          $s++;
                        }
                    }
                }
            }
            $res = array_merge($res,['divinternal'=>$divinternal]);
            $res = array_merge($res,['divexternal'=>$divexternal]);
        }
		$res = array_merge($res,['status'=>$status]);

  //  var_dump($res);
        return $res;
    }

    public function copo_save_weighatge($cycle,$subject,$branch,$batch,$sem,$section,$co_array,$ass_1,$ass_2,$sat,$labint,$cat_1_tcpc21,$cat_2_tcpc21,$course_exit_att,$expweightage,$internalco_no,$internalco_array,$externalco_no,$externalco_array)  //to save the weightages
    {
        $data_arr = array('cycle'=>$cycle,'subcode'=>$subject,'program'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section ,'staffid'=>$this->session->userdata('subject_staffid'));
         var_dump($data_arr);
        if($internalco_no)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'internalco'.$internalco_no]);
            foreach($co_array as $value)
            {
                foreach($internalco_array as $value2)
                {
                   if($value == $value2)$data = array_merge($data, [$value=> '1']);
                }
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where("category like '%internalco%'");
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where("category like '%internalco%'");
                $this->db->update('copo_weightage');
            }
        }

        if($externalco_no)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'externalco'.$externalco_no]);
            foreach($co_array as $value)
            {
                foreach($externalco_array as $value2)
                {
                   if($value == $value2){$data = array_merge($data, [$value2=> '1']);}
                }
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where("category like '%externalco%'");
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where("category like '%externalco%'");
                $this->db->update('copo_weightage');
            }
        }

		if($labint)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'labint']);
            foreach($co_array as $value)
            {
               $data = array_merge($data, [$value=> $labint[$value]]);
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where('category','labint');
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where('category','labint');
                $this->db->update('copo_weightage');
            }
        }

        if($ass_1)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'assignment_1']);
            foreach($co_array as $value)
            {
               $data = array_merge($data, [$value=> $ass_1[$value]]);
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where('category','assignment_1');
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where('category','assignment_1');
                $this->db->update('copo_weightage');
            }
        }

        if($ass_2)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'assignment_2']);
            foreach($co_array as $value)
            {
               $data = array_merge($data, [$value=> $ass_2[$value]]);
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where('category','assignment_2');
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where('category','assignment_2');
                $this->db->update('copo_weightage');
            }
        }

        if($sat)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'sat']);
            foreach($co_array as $value)
            {
               $data = array_merge($data, [$value=> $sat[$value]]);
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where('category','sat');
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where('category','sat');
                $this->db->update('copo_weightage');
            }
        }

        if($cat_1_tcpc21)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'tcpc_cat1']);
            foreach($co_array as $value)
            {
               $data = array_merge($data, [$value=> $cat_1_tcpc21[$value]]);
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where('category','tcpc_cat1');
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where('category','tcpc_cat1');
                $this->db->update('copo_weightage');
            }
        }

        if($cat_2_tcpc21)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'tcpc_catII']);
            foreach($co_array as $value)
            {
               $data = array_merge($data, [$value=> $cat_2_tcpc21[$value]]);
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where('category','tcpc_catII');
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where('category','tcpc_catII');
                $this->db->update('copo_weightage');
            }
        }

        if($expweightage)
        {
           foreach($expweightage as $key => $value)
           {
               $data = array_merge($data_arr, ['status' => '1','category' => 'experiment_'.$key.'']);
               foreach($co_array as $value2)
               {
                    $data = array_merge($data, [$value2=> $value[$value2]]);
               }


               $this->db->select('*');
               $this->db->where($data_arr);
               $this->db->where('category','experiment_'.$key.'');
               $query=$this->db->get('copo_weightage');
               if($query->num_rows()<=0)
               {
                    $this->db->insert('copo_weightage', $data);
               }else{
                    $this->db->set($data);
                    $this->db->where($data_arr);
                    $this->db->where('category','experiment_'.$key.'');
                    $this->db->update('copo_weightage');
               }
           }
        }

        if($course_exit_att)
        {
            $data = array_merge($data_arr, ['status' => '1','category' => 'course_exit_survey']);
            foreach($co_array as $value)
            {
               $data = array_merge($data, [$value=> $course_exit_att[$value]]);
            }

            $this->db->select('*');
            $this->db->where($data_arr);
            $this->db->where('category','course_exit_survey');
            $query=$this->db->get('copo_weightage');
            if($query->num_rows()<=0)
            {
                $this->db->insert('copo_weightage', $data);
            }else{
                $this->db->set($data);
                $this->db->where($data_arr);
                $this->db->where('category','course_exit_survey');
                $this->db->update('copo_weightage');
            }
        }
    }

    public function get_cat_co($cycle,$subject,$branch,$section,$batch,$sem,$regulation)  // to get and display the questionwise CO's entered for all CAT
    {
        $table='';
        $t='';
        $catco =array();
        if($this->session->userdata('student_branch')==1000)
        {
            $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
        }else{
            if($section==null){
                        $data = array( 'subcode'=>$subject,'program'=>$branch,'staffid'=> $this->session->userdata('subject_staffid'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'regulation'=>$regulation );
            }else{
                        $data = array('subcode'=>$subject,'program'=>$branch,'staffid'=> $this->session->userdata('subject_staffid'),'cycle'=>$cycle,'sem'=>$sem,'regulation'=>$regulation,'batch'=>$batch,'section'=>$section);
            }
        }

        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($data);
        $this->db->order_by('markid');
        $queryn=$this->db->get();
		//echo $this->db->last_query();
        $rown = $queryn->row();
        $markid = $rown->markid;
        $staffid = $rown->staffid;

        $sdata = array('markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle);

        if($regulation >= 2021)
        {
             if($subject =='UGE2177' || $subject =='UGE3176')
             {
                           $this->db->select('*');
                        $this->db->from('attendance_eg');
                        $this->db->where($sdata);
                        $this->db->order_by('cat');
                        $querys=$this->db->get();

                    foreach ($querys->result() as $rows) {
                        $t.='<tr><td bgcolor="#AEC6CF" style="color:black;">'.$rows->cat.'</td><td>'.$rows->CA1.'</td><td>'.$rows->CA2.'</td><td>'.$rows->CA3.'</td><td>'.$rows->CA4.'</td><td>'.$rows->CB5.'</td><td>'.$rows->CB6.'</td></tr>';
                    }

                        $table = '<table border="1" style="width:100%">
                                  <tr bgcolor="#AEC6CF" style="color:black;"><td rowspan="2">CAT</td><td colspan="4"><b> PART A</b> </td><td colspan="2"><b> PART B</b> </td></tr>
                                  <tr bgcolor="#AEC6CF" style="color:black;"><td>1</td><td>2</td><td>3</td><td>4</td><td>5</td><td>6</td>
                                  '.$t.'</table><br><br>';
             }else
             {
                        $this->db->select('*');
                        $this->db->from('attendance_r2021');
                        $this->db->where($sdata);
                        $this->db->order_by('cat');
                        $querys=$this->db->get();

                        foreach ($querys->result() as $rows) {
                            $t.='<tr><td bgcolor="#AEC6CF" style="color:black;">'.$rows->cat.'</td><td>'.$rows->CA1.'</td><td>'.$rows->CA2.'</td><td>'.$rows->CA3.'</td><td>'.$rows->CA4.'</td><td>'.$rows->CB5.'</td><td>'.$rows->CB6.'</td><td>'.$rows->CB7.'</td><td>'.$rows->C8A.'</td><td>'.$rows->C8B.'</td><td>'.$rows->C9A.'</td><td>'.$rows->C9B.'</td><td>'.$rows->C10A.'</td><td>'.$rows->C10B.'</td><td>'.$rows->C11A.'</td><td>'.$rows->C11B.'</td></tr>';
                        }

                        $table = '<table border="1">
                                  <tr bgcolor="#AEC6CF" style="color:black;"><td rowspan="2">CAT</td><td colspan="4"><b> PART A</b> </td><td colspan="3"><b> PART B</b> </td><td colspan="8"><b> PART C</b> </td></tr>
                                  <tr bgcolor="#AEC6CF" style="color:black;"><td>1</td><td>2</td><td>3</td><td>4</td><td>5</td><td>6</td><td>7</td><td>8A</td><td>8B</td><td>9A</td><td>9B</td><td>10A</td><td>10B</td><td>11A</td><td>11B</td>
                                  '.$t.'</table><br><br>';
              }
        }
        return array('result'=>true,'table'=>$table);
    }

    public function get_experiments($cycle,$subject)  //to get the student wise experiments for external
    {
        $res = array();
        $data = array( 'cycle'=>$cycle,'subcode'=>$subject,'staffid'=>$this->session->userdata('subject_staffid'));
        $this->db->select("*");
        $this->db->where($data);
        $query=$this->db->get('copo_esem_experiment');
        if($query->num_rows()>0)
        {
            foreach ($query->result() as $row)
            {
               $res = array_merge($res,['exp['.$row->register_no.']' => $row->experiment]);
            }
        }
        return $res;
    }

    public function copo_save_experiment($cycle,$subject,$registerno,$experiment)  //to save experiments
    {
        $data_arr = array('cycle'=>$cycle,'subcode'=>$subject,'register_no'=>$registerno,'staffid'=>$this->session->userdata('subject_staffid'));
        $data = array_merge($data_arr, ['experiment' => $experiment]);

        $this->db->select('*');
        $this->db->where($data_arr);
        $query=$this->db->get('copo_esem_experiment');
        if($query->num_rows()<=0)
        {
            $this->db->insert('copo_esem_experiment', $data);
        }else{
            $udata=array('experiment' => $experiment);
            $this->db->set($udata);
            $this->db->where($data_arr);
            $this->db->update('copo_esem_experiment');

             $udata=array('experiment' =>substr($experiment, 3));
            $this->db->set($udata);
            $this->db->where(array('cycle'=>$cycle,'subject_code'=>$subject,'register_no'=>$registerno,'staffid'=>$this->session->userdata('subject_staffid')));
            $this->db->update('esemlab_marks');
        }
    }

    //---below is the function to display the first page of Attainment calculation with all the details
    public function copo_firstpage($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$esetarget,$cattarget,$copotarget,$co_array)
    {
            $t='';

            $this->db->select('duration_in_yrs'); //to get the end year of batch
            $this->db->from('program');
            $this->db->where('program_id',$branch);
            $queryp=$this->db->get();
            $rowp = $queryp->row();
            $to=$batch + $rowp->duration_in_yrs;
            $this->session->set_userdata('batch_year',"$batch - $to");

            $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'"); //to find the academic year from cycle
            $this->db->where('cycle_date',$cycle);
            $queryc=$this->db->get('cycle');
            $rowc = $queryc->row();
            if($rowc->month == 'May')
            {
                $y=$rowc->year - 1;
                 $this->session->set_userdata('academic_year',"$y - $rowc->year");
            }else if($rowc->month == 'November')
            {
                $y=$rowc->year + 1;
                $this->session->set_userdata('academic_year',"$rowc->year - $y");
            }

            $x=1; //index variable
            foreach ($co_array as $value)
            {
                if($this->session->userdata('student_branch')==1000){
                        $data=array('regulation'=>$regulation,'subcode'=>$subject,'co'=>$value);
                }else{
                        $data=array('regulation'=>$regulation,'program'=>$branch,'subcode'=>$subject,'co'=>$value);
                }

                $this->db->select('co,description');
                $this->db->from('copo');
                $this->db->where($data);
                $queryco=$this->db->get();
                foreach($queryco->result() as $rowco)
                {
                    if($rowco->co == 'CO'.$x)${"co_ds$x"}=$rowco->description;
                }
                if(${"co_ds$x"} != '' ) $t.= '  <tr><td colspan="2" >CO'.$x.'</td><td colspan="13" style="text-align: left;" >'.${"co_ds$x"}.'</td></tr>';
                else $t.= '  <tr><td colspan="2">CO'.$x.'</td><td colspan="13" style="text-align: left;"><input class="cinput"></td></tr><tr>';
                $x++;
            }

            $sno=1;
            $table = '<table>
                    <tr>
                        <td style="text-align: left;" colspan="2" rowspan="2">College</td>
                        <td style="text-align: left;" colspan="6">SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;" colspan="6">(An Autonomous Institution, Affiliated to Anna University, Chennai)</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;" colspan="2" >Department</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$dept.'</td>

                        <td colspan="3">Attainment Level</td>
                        <td></td>
                        <td colspan="3">Mapping Strength for Survey</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Semester</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$sem.'</td>

                        <td colspan="2">3</td>
                        <td  bgcolor="#ebf1de"> > 80%</td>
                        <td></td>
                        <td style="text-align: left;" colspan="2">Strongly Agree</td>
                        <td  bgcolor="#ebf1de">3</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Branch</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$this->session->userdata('branch_name').'</td>

                        <td colspan="2">2</td>
                        <td  bgcolor="#ebf1de">70% ~ 80%</td>
                        <td></td>
                        <td style="text-align: left;" colspan="2">Agree</td>
                        <td  bgcolor="#ebf1de"> 2</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Section</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6" >'.$section.'</td>

                        <td colspan="2">1</td>
                        <td  bgcolor="#ebf1de">60% ~ 70%</td>
                        <td></td>
                        <td style="text-align: left;" colspan="2">Satisfactory</td>
                        <td  bgcolor="#ebf1de">1</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Subject Code</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$subject.'</td>

                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Subject Name</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$subjectname.'</td>

                        <td style="text-align: center;" colspan="2">Target for CAT</td>
                        <td  bgcolor="#ebf1de">'.$cattarget.'</td>
                        <td></td>
                        <td colspan="3">Choice for Survey Questions</td>


                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Batch</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$batch.' - '.$to.'</td>

                        <td style="text-align: center;" colspan="2">Target for ESE</td>
                        <td  bgcolor="#ebf1de">'.$esetarget.'</td>
                        <td></td>
                        <td style="text-align: left;" colspan="2">Strongly Agree</td>
                        <td  bgcolor="#ebf1de">3</td>

                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Academic Year</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$this->session->userdata('academic_year').'</td>

                        <td style="text-align: left;padding-left:1;padding-right:0;" colspan="2">Target for CO-PO Attainment</td>
                        <td  bgcolor="#ebf1de">'.$copotarget.'</td>
                        <td></td>
                        <td style="text-align: left;" colspan="2">Agree</td>
                        <td  bgcolor="#ebf1de"> 2</td>

                    </tr>
                    <tr>
                        <td style="text-align: left;"  colspan="2" >Course Incharge</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$this->session->userdata('subject_staffname').'</td>
                        <td colspan="4"></td>
                        <td style="text-align: left;" colspan="2">Satisfactory</td>
                        <td  bgcolor="#ebf1de">1</td>

                    </tr>
                    <tr>
                        <td style="text-align: left;" rowspan="2"  colspan="2" >Approved By</td>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">'.$hod.'</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;" bgcolor="#ebf1de" colspan="6">HoD,'.$dept.'</td>
                    </tr>

                    <tr><td colspan="2" ></td></tr>
                    <tr>
                        <td bgcolor="#B8E3A8" colspan="2" >Course Outcomes</td>
                        <td colspan="13" bgcolor="#B8E3A8">CO Statement</td>
                    </tr>
                    '.$t.'';

            $table.='</tr>';
            $table.='<tr> <td ></td></tr>'  ;

            $branchinfo=$this->GMS->get_branch_info($branch);
            $session=date('F Y', strtotime($cycle));
            $table.='<tfoot>
                    <tr>
                    <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportFIRSTreport">Export First Page To Excel</button></td>
                    </tr>
                    </tfoot>';
            $table.='</table>';

            return array('result'=>true,'table'=>$table);
    }

    //-----below code is a common function for all the following functions to list the students
    public function get_student($cycle,$subject,$branch,$batch,$sem,$section)
    {
        $branchinfo=$this->GM->get_branch_info($branch);
        if ($batch >=2021)
        {
              if($sem==1)
              {
                    if($section==null){
                      $data=array('a.program'=>$branch,'a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                    }else{
						if($branch ==8001) $data=array('a.program'=>$branch,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                        else $data=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                    }
                    $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section_I');
                    $this->db->from('student a');
                    $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                    $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                    $this->db->where($data);
                    $this->db->where('a.status <>','discontinued');
                    $this->db->order_by('a.register_no');
                    $query=$this->db->get();
			        if($query->num_rows() ==0)
                    {
                        $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section_I');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where($data);
                        $this->db->where('a.status <>','discontinued');
                        $this->db->order_by('a.register_no');
                        $query=$this->db->get();
			        }
					//echo $this->db->last_query();
              }else
              {
                 if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'){
                     if($sem==2)  $sec='section_II';
                     else $sec='section';
                 }else{
                       $sec='section';
                 }




                    $regno=$this->ccode.substr($batch, -2).$branch;
                    if($section==null){
                      $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                    }else{
                      $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'a.'.$sec.''=>$section,'c.exam_registration_date'=>$cycle);
                    }
                    $this->db->select('distinct(a.register_no),a.name,a.regulation,a.emailid,a.year_of_joining,a.'.$sec.',b.semester');
                    $this->db->from('student a');
                    $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                    $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                    $this->db->where($data);
                    $this->db->where('a.status <>','discontinued');
                    $this->db->where("a.register_no like '%".$regno."%'");
                    $this->db->order_by('a.register_no');
                    $query=$this->db->get();
			        if($query->num_rows() ==0)
                    {
		                $this->db->select('distinct(a.register_no),a.name,a.regulation,a.emailid,a.year_of_joining,a.'.$sec.',b.semester');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where($data);
                        $this->db->where('a.status <>','discontinued');
                        $this->db->where("a.register_no like '%".$regno."%'");
                        $this->db->order_by('b.register_no');
                        $query=$this->db->get();
			        }
              }
        } else
        {
                $regno=substr($batch, -2).$branch;
                if($section==null){
                    $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                }else{
                    $data=array('a.year_of_joining'=>$batch,'a.section'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                }
                $this->db->select('distinct(a.register_no),a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                $this->db->where($data);
                $this->db->where('a.status <>','discontinued');
                $this->db->where("a.register_no like '%".$regno."%'");
                $this->db->order_by('b.register_no');
                $query=$this->db->get();
        }
//echo $this->db->last_query();
        return $query;
    }

    //------below code is a common function for all the following functions to find the markid's
    public function get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section)
    {
        if($section==null){
                    $datas = array( 'subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'program'=>$this->session->userdata('student_branch'),'batch'=>$batch );
        }else{
                    $datas = array('subcode'=>$subject,'section'=>$section,'cycle'=>$cycle,'sem'=>$sem,'program'=>$this->session->userdata('student_branch'),'batch'=>$batch);
        }
        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($datas);
        $this->db->order_by('markid');
        $querysn=$this->db->get();
        //print_r($this->db->last_query());
        return $querysn;
    }

    //-------below function is to calculate attainment based on CAT


    public function copo_cat_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$sat_status,$cattarget,$internalw,$sco1,$sco2,$sco3,$sco4,$sco5,$sco6,$sco7,$sco8,$c1co1,$c1co2,$c1co3,$c1co4,$c1co5,$c2co1,$c2co2,$c2co3,$c2co4,$c2co5,$c3co1,$c3co2,$c3co3,$c3co4,$c3co5,$c21co1,$c21co2,$c21co3,$c21co4,$c21co5,$c21co6,$c21co7,$c21co8,$co_array)
    {
      //  echo $branch;
        $colspan=0;

        $branchinfo=$this->GMS->get_branch_info($branch);
        $subinfo=$this->GMS->get_subject_info($subject);
        $staffid=$this->session->userdata('subject_staffid');
        if($this->session->userdata('student_branch')==1000)
        {

          //  $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
          if($section==NULL || $section=='' || $section=='all'){
               $data = array('subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }else{
              $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }


        }else{
            if($section==NULL || $section=='' || $section=='all'){
                        $data = array( 'subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                        $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }

        }
         //var_dump($data);
       $special=0;
       $res['result']=false;
        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($data);
        $this->db->order_by('markid');
        $queryn=$this->db->get();

        if($this->session->userdata('student_branch')==1000 && $this->session->userdata('student_branch') !=$branch){

                if($section==NULL || $section=='' || $section=='all'){
                     $data = array('b.subject_code'=>$subject,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }else{
                       $data = array('b.subject_code'=>$subject,'a.section'=>$section,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }

                        $this->db->select('distinct(a.register_no),a.name,a.regulation');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where($data);
                        $this->db->where('a.status <>','discontinued');
                        $this->db->order_by('a.register_no');
                        $query_student=$this->db->get();

                       $special=1;



        }
  //echo $this->db->last_query();
    // exit();

         if($special==0){
        $rown = $queryn->row();
        $markid = $rown->markid;
        $program=$branch;
        $res=$this->SM->get_sublink_info($program,$section, $markid, $staffid,$cycle);
        $regulation=$res['regulation'];
        $subcode=$res['subject_code'];
        $ssection=$res['section'];
        $ksection=$res['ksection'];
        $sem=$res['semester'];
        $batch=$res['batch'];
        $regno=$res['regno'];
        $cat_data=$res['mark_data'];
        $sat_data=$res['mark_data'];
        $tab1=$res['tab1'];
        $tab2=$res['tab2'];

        $query_student=$res['query'];
        }else{
            $res['result']==true;
            $subcode=$subject;
        }

       // var_dump($res);

      // var_dump($query_student);
      //exit();
      if ($res['result']==true || $query_student->num_rows() > 0) {
      $table='';
        if($subjecttype =='theory'){
          $noofcat=2;

          $sno=1;
                $table=$tr1=$tr2=$tr3='';
              $tr1.='<tr>
                    <td  class="cell-29" rowspan="3">Sl.No.</td>
                    <td  class="cell-29" rowspan="3">Register No</td>
                    <td  class="cell-29" colspan="2" >Student Name</td>';

                    $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and CAT-I Marks</td>';
                    $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and CAT-II Marks</td>';
                    $colspan=2 * count($co_array) + 4; // 2 cats and plus 3 for  initial 3 cells (Sl.No.,Register No,Student Name)

                    if($sat_status==1){
                        $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and SAT Marks</td>';
                        $colspan=$colspan + count($co_array);
                    }



                  if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                 {
                   $tr1.='<td colspan="1"></td>'; //one column empty cell after SAT Marks
                   $tr1.='<td  class="cell-29"  colspan="'.count($co_array).'">Mapping of CO and CAT Marks</td>';
                   $tr1.='<td colspan="1"></td>'; //one column empty cell after Mapping of CO and CAT Marks
                   $tr1.='<td  class="cell-29"  rowspan=2 colspan="'.count($co_array).'">Attainment</td>';
                   $colspan=$colspan + 2 * count($co_array) + 2 ;// 2 for two empty cell
                 }

                  $tr1.='</tr>';
                  $tr2.='<tr>
                        <td  class="cell-29" colspan="2" >Course Outcomes</td>';
                        $td1=$td2=$td3=$td4=$td5='';
                        foreach($co_array as $co)
                        {
                          $td1.= '<td  class="cell-51" >'.$co.'</td>';//CAT1
                          $td2.= '<td  class="cell-39" >'.$co.'</td>';//CAT2
                          $td3.= '<td  class="cell-45" >'.$co.'</td>';//SAT
                          if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                          {
                          $td4.= '<td  class="cell-51" >'.$co.'</td>';//Mapping of CAT marks
                          $td5.= '<td  class="cell-51" >'.$co.'</td>';//Attainment
                          }
                        }
                          if($sat_status==1){
                              $tr2.=$td1.$td2.$td3;
                          }else{
                              $tr2.=$td1.$td2;
                          }

                          if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                          {
                           $tr2.='<td  colspan="1" ></td>'.$td4;
                           }
                  $tr3.='<tr>
                        <td  class="cell-29" colspan="2" >(Max marks)</td>';

                foreach($co_array as $covalue)
                {
                    $c=strtolower($covalue);
                    ${"cat1$c"}=${"cat2$c"}=${"sat$c"}=0;
                    ${"total$c"}=0;
                }

          if($subject == 'UGE2177' || $subject == 'UGE3176')
          {

          for ($cat=1;$cat <=$noofcat; $cat++)
          {
              $i=1;
              foreach($co_array as $covalue)
              {
                  ${"CO$i"}=array();
                  $i++;
              }
               $co=$temp=array();
              if($special==1){
                   $data=array('subject_code'=>$subcode,'cycle'=>$cycle,'cat'=>$cat);
              }else{
                 $data=array('subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle,'cat'=>$cat);
              }


              $this->db->select('*');
              $this->db->where($data);
              $query=$this->db->get('attendance_eg');

              if ($query->num_rows() > 0) {
                  $row=$query->row();
                //  var_dump($row);
                $co['CA1']=$row->CA1;
                $co['CA2']=$row->CA2;
                $co['CA3']=$row->CA3;
                $co['CA4']=$row->CA4;
                $co['CB5']=$row->CB5;
                $co['CB6']=$row->CB6;


             }
              foreach($co as $key=>$value)
              {
                foreach($co_array  as $covalue)
                {
                    if($value == $covalue)
                    {
                       if($key == 'CA1' ){$temp['CA1'] = substr($value,2);}
                       if($key == 'CA2' ){$temp['CA2'] = substr($value,2);}
                       if($key == 'CA3' ){$temp['CA3'] = substr($value,2);}
                       if($key == 'CA4' ){$temp['CA4'] = substr($value,2);}
                       if($key == 'CB5' ){$temp['CB5'] = substr($value,2);}
                       if($key == 'CB6' ){$temp['CB6'] = substr($value,2);}
                    }
                }

              }
            //  var_dump($temp);
              $i=1;
              $qparray=array();
              foreach($co_array  as $covalue)
              {
                    $c=strtolower($covalue);
                  if($temp['CA1'] > $temp['CA2']  || $temp['CA1'] < $temp['CA2'])
                  {
                    return array('result'=>false,'table'=>'','msg'=>'Enter Same COPO for CA1,CA2');

                  }else {

                     if($temp['CA1'] == $i){
                       if (in_array("CA1,CA2", $qparray)) {
                       } else {
                           array_push(${"CO$i"}, 15);
                           array_push($qparray, "CA1,CA2");

                         }
                     }
                     if($temp['CA2'] == $i){
                       if (in_array("CA1,CA2", $qparray)) {
                       } else {
                           array_push(${"CO$i"}, 15);
                             array_push($qparray, "CA1,CA2");
                         }
                      }

                  }

                  if($temp['CA3'] > $temp['CA4']  || $temp['CA3'] < $temp['CA4'])
                  {
                    return array('result'=>false,'table'=>'','msg'=>'Enter Same COPO for CA3,CA4');

                  }else {

                     if($temp['CA3'] == $i){
                       if (in_array("CA3,CA4", $qparray)) {
                       } else {
                           array_push(${"CO$i"}, 15);
                           array_push($qparray, "CA3,CA4");

                         }
                     }
                     if($temp['CA4'] == $i){
                       if (in_array("CA3,CA4", $qparray)) {
                       } else {
                           array_push(${"CO$i"}, 15);
                             array_push($qparray, "CA3,CA4");
                         }
                      }

                  }
                  if($temp['CB5'] > $temp['CB6'] || $temp['CB6'] < $temp['CB5'])
                  {
                    return array('result'=>false,'table'=>'','msg'=>'Enter Same COPO for CB5,CB6');

                  }else {


                      if($temp['CB5'] == $i){
                        if (in_array("CB5,CB6", $qparray)) {
                        } else {
                            array_push(${"CO$i"}, 20);
                            array_push($qparray, "CB5,CB6");

                          }
                      }
                      if($temp['CB6'] == $i){
                        if (in_array("CB5,CB6", $qparray)) {
                        } else {
                            array_push(${"CO$i"}, 20);
                           array_push($qparray, "CB5,CB6");
                          }
                       }
                  }
                  $i++;
              }

              if($cat==1)
              {
                   $i=1;
                   foreach($co_array as $covalue)
                  {
                      $c=strtolower($covalue);
                      ${"cat1$c"} = ${"cat1$c"} +array_sum(${"CO$i"});
                     ${"total$c"}=${"total$c"}+array_sum(${"CO$i"});
                    //  $tdcat1.=  '<td  class="cell-29">'.${"cat1$c"}.'</td>';
                      $tr3.='<td  class="cell-51" >'.array_sum(${"CO$i"}) .'</td>';
                      $i++;
                  }
                  //var_dump(${"total1co1"});
              }else if($cat==2){
                  $i=1;
                  foreach($co_array as $covalue)
                  {
                      $c=strtolower($covalue);
                      ${"cat2$c"}=${"cat2$c"}+array_sum(${"CO$i"});
                      ${"total$c"}=${"total$c"}+array_sum(${"CO$i"});
                      //$tdcat1.=  '<td  class="cell-29">'.${"cat2$c"}.'</td>';
                      $tr3.='<td  class="cell-39" >'.array_sum(${"CO$i"}) .'</td>';
                      $i++;
                  }
              }else{

              }

          } // cat end

    //echo $cat1co1.' '.$cat1co2.'</br>';
          $i=1;
          if($sat_status==1){
          foreach($co_array as $covalue)  //sat total mark distribution
          {
            $c=strtolower($covalue);
              if(${"sco$i"}>0){  ${"total$c"}=${"total$c"}+((50*${"sco$i"})/100); $tr3.='<td class="cell-45">'.((50*${"sco$i"})/100).'</td>';}else { $tr3.='<td class="cell-45">0</td>';}
              $i++;
          }
         }

    $str='';
    $student_count=$query_student->num_rows();
    $i=1;
    foreach($co_array as $value) {
    $c=strtolower($covalue);
    ${"attainment_totalco$i"}=array();
    ${"attainment_cat1co$i"}=array();
    ${"attainment_cat2co$i"}=array();
    ${"attainment_satco$i"}=array();

    $i++;
    }
    $student_count_cat_1=$student_count_cat_2=$student_count_sat=0;

    foreach ($query_student->result() as $row)
    {
      $i=1;

      $str.='<tr>';
      $str.='<td  class="text-center">'.$sno++.'</td>';
      $str.='<td  class="text-center">'.$row->register_no.'</td>';
      $str.='<td  class="text-left" colspan="2">'.$row->name.'</td>';
      $sat_eligible=false;
      $i=1;
      foreach($co_array as $value) { ${"catcototal$i"}=array(); $i++;}

      for ($cat=1;$cat <=$noofcat; $cat++)
      {
                            if($special==1){
                               $stud_data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'cat' => $cat,'cycle'=>$cycle);
                            }else{
                               $stud_data = array('register_no' => $row->register_no,'markid' => $markid,'subject_code'=>$subcode,'cat' => $cat,'cycle'=>$cycle);
                            }


                           $this->db->select('*');
                           $this->db->where($stud_data);
                           $this->db->order_by('register_no');
                           $query_marks=$this->db->get('internal_marks_eg');

                           if($query_marks->num_rows() > 0)
                           {
                             $mrow=$query_marks->row();
                             //var_dump($mrow);
                             $qno =array();
                              $i=1;
                              foreach($co_array as $value) { ${"catco$i"}=0; $i++;}
                              $A1='';$A2='';$A3='';$A4='';$B5='';$B6='';

                              if($mrow->A1) substr($mrow->A1, -2)=='.0' ? $A1=substr($mrow->A1, 0, -2) : $A1=$mrow->A1;
                              if($mrow->A2) substr($mrow->A2, -2)=='.0' ? $A2=substr($mrow->A2, 0, -2) : $A2=$mrow->A2;
                              if($mrow->A3) substr($mrow->A3, -2)=='.0' ? $A3=substr($mrow->A3, 0, -2) : $A3=$mrow->A3;
                              if($mrow->A4) substr($mrow->A4, -2)=='.0' ? $A4=substr($mrow->A4, 0, -2) : $A4=$mrow->A4;
                              if($mrow->B5) substr($mrow->B5, -2)=='.0' ? $B5=substr($mrow->B5, 0, -2) : $B5=$mrow->B5;
                              if($mrow->B6) substr($mrow->B6, -2)=='.0' ? $B6=substr($mrow->B6, 0, -2) : $B6=$mrow->B6;
                              if($mrow->gtotal) substr($mrow->gtotal, -2)=='.0' ? $gtotal=substr($mrow->gtotal, 0, -2) : $gtotal=$mrow->gtotal;

                              if($A1=='' || $A1==NULL || $A1==0){} else array_push($qno,array('qnoc'=>'CA1','qvalue'=>$A1));
                              if($A2=='' || $A2==NULL || $A2==0){} else array_push($qno,array('qnoc'=>'CA2','qvalue'=>$A2));
                              if($A3=='' || $A3==NULL || $A3==0){} else array_push($qno,array('qnoc'=>'CA3','qvalue'=>$A3));
                              if($A4=='' || $A4==NULL || $A4==0){} else array_push($qno,array('qnoc'=>'CA4','qvalue'=>$A4));
                              if($B5=='' || $B5==NULL || $B5==0){} else array_push($qno,array('qnoc'=>'CB5','qvalue'=>$B5));
                              if($B6=='' || $B6==NULL || $B6==0){} else array_push($qno,array('qnoc'=>'CB6','qvalue'=>$B6));


                                 if($special==1){
                               $data = array('subject_code'=>$subcode,'cat' => $cat,'cycle'=>$cycle);
                            }else{
                               $data = array('markid' => $markid,'subject_code'=>$subcode,'cat' => $cat,'cycle'=>$cycle);
                            }

                                  $this->db->select('*');
                                  $this->db->where($data);
                                  $query_att=$this->db->get('attendance_eg');

                                  // var_dump($this->db->last_query());
                                  if($mrow->gtotal == 'AB')
                                  {
                                        $i=1;
                                        foreach($co_array as $value) { ${"catco$i"}=0; $i++;}
                                  }else {
                                       if ($cat==1) {
                                        $student_count_cat_1=$student_count_cat_1+1;
                                       } elseif ($cat==2) {
                                          $student_count_cat_2=$student_count_cat_2+1;
                                       }
                                      if ($query_att->num_rows() > 0)
                                      {
                                          $row_att=$query_att->row();
                                        //   var_dump($row2);
                                          foreach($qno as $rowq)
                                          {
                                                      $c= $rowq['qnoc'];
                                                      $m = $rowq['qvalue'];
                                                    $i=1;
                                                    foreach($co_array  as $covalue) {  if($row_att->$c == $covalue){${"catco$i"}=${"catco$i"}+$m;}   $i++;}

                                          }
                                      }
                                  }
                                  // var_dump(${"sum$i"});
                                  if ($cat==1) {
                                      $cell='background-color: #fdf4e2;';



                                  } elseif ($cat==2) {
                                      $cell='background-color:#e9eeff;';



                                  }

                                  $i=1;
                                  foreach($co_array as $value)
                                  {
                                      $c=strtolower($value);
                                      array_push(${"catcototal$i"},round(${"catco$i"}));

                                      $student_comark=round(${"catco$i"});

                                      if ($cat==1) {

                                         $co_target=round((($cattarget * ${"cat1$c"}) / 100) ,2);
                                        //   echo $cat.' '.$row->register_no.' '.$student_comark.' '.$co_target.' t:'.${"cat1$c"}.'</br>';
                                         if($student_comark > 0 && ${"catco$i"} > 0 && $student_comark >=$co_target){
                                           array_push(${"attainment_cat1co$i"},array($c=>$student_comark));
                                         }

                                      }else if($cat==2){
                                         $co_target=round((($cattarget * ${"cat2$c"}) / 100) ,2);
                                        if($student_comark > 0 && ${"catco$i"} > 0 && $student_comark >=$co_target){
                                          array_push(${"attainment_cat2co$i"},array($c=>$student_comark));
                                        }

                                      }


                                     $str.='<td style="'.$cell.'" name = "CO1['.$cat.']['.$row->register_no.']" >'.round(${"catco$i"}).'</td>';
                                      $i++;
                                  }

                                }else{ //epmpty row for regno

                                }


      } //cat end

    //    var_dump(${"attainment_cat1co1"});

       //var_dump(${"attainment_cat1co2"});


      $trs=$totalmarks=$satarray=array();
      if($sat_status==1)
      {

          if($special==1){
            $stud_data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'cat' => 4,'cycle'=>$cycle);
        }else{
            $stud_data = array('register_no' => $row->register_no,'markid' => $markid,'subject_code'=>$subcode,'cat' => 4,'cycle'=>$cycle);
        }


        $this->db->select('*');
        $this->db->where($stud_data);
        $this->db->order_by('register_no');
        $query_marks=$this->db->get('internal_marks_eg');
         $i=1;
         foreach($co_array as $value) {${"satco$i"}=array(); $i++;}

                 if($query_marks->num_rows() >0){
                      // substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;
                       $mrow=$query_marks->row();
                      $smark=$mrow->gtotal;

                      if($smark == 'AB' || $smark == 'NULL' || $smark == '')
                      {
                          $mark=0;
                          $cell='background-color: #fdf4e2; color:red;';

                          $i=1;
                          foreach($co_array as $value){if(${"sco$i"}>0){$str.='<td style="'.$cell.'">NA</td>';}else { $str.='<td style="'.$cell.'"></td>';} $i++; }
                      }
                      else{
                        $sat_eligible=true;

                        $student_count_sat=$student_count_sat+1;
                      //   $mark=$smark/2;
                            $mark=$smark;

                          $cell='background-color: #fdf4e2;';

                          $i=1;
                          foreach($co_array as $value)
                          {
                            $c=strtolower($covalue);
                            //echo $row->register_no.' '.$value.' '.(($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100)).' '.$mark.'</br>';
                             // if((($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100)))
                             // {
                                 array_push(${"catcototal$i"},round($mark * ${"sco$i"}/100));

                                 $student_comark=$mark;
                                 $co_target=round((($cattarget *  ${"sco$i"}) / 100) ,2);
                                 if($student_comark > 0 &&  ${"sco$i"} > 0 && $student_comark >=$co_target){
                                       array_push(${"attainment_satco$i"},array($c=>$student_comark));
                                 }

                                  if(${"sco$i"}>0){$str.='<td style="'.$cell.'">'.round($mark * ${"sco$i"}/100).'</td>';}else { $str.='<td style="'.$cell.'">0</td>';}
                              //}
                              $i++;
                          }
                      }

                  }else{
                      $cell='background-color: #fdf4e2;';
                      foreach($co_array as $value){$str.='<td style="'.$cell.'"></td>';}
                  }

      }

      }

       }else{ // all ug pg theory except eg

         for ($cat=1;$cat <=$noofcat; $cat++)
         {
             $i=1;
             foreach($co_array as $covalue)
             {
                 ${"CO$i"}=array();
                 $i++;
             }
              $co=$temp=array();

               if($special==1){
                $data=array('subject_code'=>$subcode,'staffid'=>$staffid,'cycle'=>$cycle,'cat'=>$cat);
               }else{
                 $data=array('subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle,'cat'=>$cat);
               }
             $this->db->select('*');
             $this->db->where($data);
             $query=$this->db->get('attendance_R2021');
             //echo $this->db->last_query();
            // exit();
             if ($query->num_rows() > 0) {
                 $row=$query->row();
               //  var_dump($row);
                 $co['CA1']=$row->CA1;
                 $co['CA2']=$row->CA2;
                 $co['CA3']=$row->CA3;
                 $co['CA4']=$row->CA4;
                 $co['CB5']=$row->CB5;
                 $co['CB6']=$row->CB6;
                 $co['CB7']=$row->CB7;
                 $co['C8A']=$row->C8A;
                 $co['C8B']=$row->C8B;
                 $co['C9A']=$row->C9A;
                 $co['C9B']=$row->C9B;
                 $co['C10A']=$row->C10A;
                 $co['C10B']=$row->C10B;
                 $co['C11A']=$row->C11A;
                 $co['C11B']=$row->C11B;


            }
             foreach($co as $key=>$value)
             {
                 if($key == 'C8A' || $key == 'C8B'|| $key == 'C9A'|| $key == 'C9B'|| $key == 'C10A'|| $key == 'C10B'|| $key == 'C11A'|| $key == 'C11B')
                 {
                      foreach($co_array  as $covalue)
                      {
                          if($value == $covalue)
                          {
                            if($key=='C8A') $temp['8A']=substr($value,2);
                            if($key=='C8B') $temp['8B']=substr($value,2);
                            if($key=='C9A') $temp['9A']=substr($value,2);
                            if($key=='C9B') $temp['9B']=substr($value,2);

                            if($key=='C10A') $temp['10A']=substr($value,2);
                            if($key=='C10B') $temp['10B']=substr($value,2);
                            if($key=='C11A') $temp['11A']=substr($value,2);
                            if($key=='C11B') $temp['11B']=substr($value,2);

                             if($key == 'C8A' || $key == 'C8B'){$temp[8] = substr($value,2);}
                             if($key == 'C9A' || $key == 'C9B'){$temp[9] = substr($value,2);}
                             if($key == 'C10A' || $key == 'C10B'){$temp[10] = substr($value,2);}
                             if($key == 'C11A' || $key == 'C11B'){$temp[11] = substr($value,2);}
                          }
                      }
                 }else{
                      $i=1;
                      foreach($co_array  as $covalue)
                      {
                          $c=strtolower($covalue);
                          if($value == $covalue)
                          {
                             if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4'){array_push(${"CO$i"},2); }
                             else if($key == 'CB5' || $key == 'CB6' || $key == 'CB7'){array_push(${"CO$i"},6); }
                          }
                          $i++;
                      }
                 }
             }


             if($temp['8A'] === $temp['8B'] && $temp['8A'] === $temp['9A'] && $temp['8A'] === $temp['9B']){

             }else{
                return array('result'=>false,'table'=>'','msg'=>'Enter Same COPO for C8A,C8B,C9A,C9B');
             }

             if($temp['10A'] === $temp['10B'] && $temp['10A'] === $temp['11A'] && $temp['10A'] ===$temp['11B']){

             }else{
                return array('result'=>false,'table'=>'','msg'=>'Enter Same COPO for C10A,C10B,C11A,C11B');
             }

           //  var_dump($temp);
             $i=1;
             $qparray=array();
             foreach($co_array  as $covalue)
             {
                   $c=strtolower($covalue);
                 if($temp[8] > $temp[9] || $temp[8] < $temp[9])
                 {
                   return array('result'=>false,'table'=>'','msg'=>'Enter Same COPO for C8A,C8B,C9A,C9B');

                 }else {

                    if($temp[8] == $i){
                      if (in_array('C8A,C8B,C9A,C9B', $qparray)) {
                      } else {
                          array_push(${"CO$i"}, 12);
                          array_push($qparray, 'C8A,C8B,C9A,C9B');

                        }
                    }
                    if($temp[9] == $i){
                      if (in_array('C8A,C8B,C9A,C9B', $qparray)) {
                      } else {
                          array_push(${"CO$i"}, 12);
                            array_push($qparray, 'C8A,C8B,C9A,C9B');
                        }
                     }

                 }
                 if($temp[10] > $temp[11] || $temp[10] < $temp[11])
                 {
                   return array('result'=>false,'table'=>'','msg'=>'Enter Same COPO for C10A,C10B,C11A,C11B');

                 }else {


                     if($temp[10] == $i){
                       if (in_array('C10A,C10B,C11A,C11B', $qparray)) {
                       } else {
                           array_push(${"CO$i"}, 12);
                           array_push($qparray, "C10A,C10B,C11A,C11B");

                         }
                     }
                     if($temp[11] == $i){
                       if (in_array("C10A,C10B,C11A,C11B", $qparray)) {
                       } else {
                           array_push(${"CO$i"}, 12);
                          array_push($qparray, 'C10A,C10B,C11A,C11B');
                         }
                      }
                 }
                 $i++;
             }

             if($cat==1)
             {
                  $i=1;
                  foreach($co_array as $covalue)
                 {
                     $c=strtolower($covalue);
                     ${"cat1$c"} = ${"cat1$c"} +array_sum(${"CO$i"});
                    ${"total$c"}=${"total$c"}+array_sum(${"CO$i"});
                   //  $tdcat1.=  '<td  class="cell-29">'.${"cat1$c"}.'</td>';
                     $tr3.='<td  class="cell-51" >'.array_sum(${"CO$i"}) .'</td>';
                     $i++;
                 }
                 //var_dump(${"total1co1"});
             }else if($cat==2){
                 $i=1;
                 foreach($co_array as $covalue)
                 {
                     $c=strtolower($covalue);
                     ${"cat2$c"}=${"cat2$c"}+array_sum(${"CO$i"});
                     ${"total$c"}=${"total$c"}+array_sum(${"CO$i"});
                     //$tdcat1.=  '<td  class="cell-29">'.${"cat2$c"}.'</td>';
                     $tr3.='<td  class="cell-39" >'.array_sum(${"CO$i"}) .'</td>';
                     $i++;
                 }
             }else{

             }

         } // cat end

         $i=1;
         foreach($co_array as $covalue)  //sat total mark distribution
         {
           $c=strtolower($covalue);
             if(${"sco$i"}>0){  ${"total$c"}=${"total$c"}+((50*${"sco$i"})/100); $tr3.='<td class="cell-45">'.((50*${"sco$i"})/100).'</td>';}else { $tr3.='<td class="cell-45">0</td>';}
             $i++;
         }
         if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
         {
         $tr3.='<td></td>';

         foreach($co_array as $covalue)  //sat total mark distribution
         {
           $c=strtolower($covalue);
          $tr3.='<td  class="cell-39" >'.${"total$c"} .'</td>';

         }

        $tr3.='<td></td>'.$td5;
         }
    $str='';
    $student_count=$query_student->num_rows();
    $i=1;

    foreach($co_array as $value) {
    $c=strtolower($value);
    ${"attainment_totalco$i"}=array();
    ${"attainment_cat1co$i"}=array();
    ${"attainment_cat2co$i"}=array();
    ${"attainment_satco$i"}=array();

    $i++;
    }

    $student_count_cat_1=$student_count_cat_2=$student_count_sat=0;
    foreach ($query_student->result() as $row)
    {
     $i=1;

     $str.='<tr>';
     $str.='<td  class="text-center">'.$sno++.'</td>';
     $str.='<td  class="text-center">'.$row->register_no.'</td>';
     $str.='<td  class="text-left" colspan="2">'.$row->name.'</td>';
     $sat_eligible=false;
     $i=1;
    foreach($co_array as $value) { ${"catcototal$i"}=array(); $i++;}

     for ($cat=1;$cat <=$noofcat; $cat++)
     {
                           if($special==1){
                          $stud_data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'cat' => $cat,'cycle'=>$cycle);
                           }else{
                             $stud_data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'markid' => $markid,'cat' => $cat,'cycle'=>$cycle);
                           }

                          $this->db->select('*');
                          $this->db->where($stud_data);
                          $this->db->order_by('register_no');
                          $query_marks=$this->db->get('internal_marks_r2021');

                          if($query_marks->num_rows() > 0)
                          {
                            $mrow=$query_marks->row();
                            //var_dump($mrow);
                            $qno =array();
                             $i=1;
                             foreach($co_array as $value) { ${"catco$i"}=0; $i++;}
                             $A1='';$A2='';$A3='';$A4='';$B5='';$B6='';$B7='';$C8A='';$C8B='';$C9A='';$C9B='';$C10A='';$C10B='';$C11A='';$C11B='';

                                 if($mrow->A1) substr($mrow->A1, -2)=='.0' ? $A1=substr($mrow->A1, 0, -2) : $A1=$mrow->A1;
                                 if($mrow->A2) substr($mrow->A2, -2)=='.0' ? $A2=substr($mrow->A2, 0, -2) : $A2=$mrow->A2;
                                 if($mrow->A3) substr($mrow->A3, -2)=='.0' ? $A3=substr($mrow->A3, 0, -2) : $A3=$mrow->A3;
                                 if($mrow->A4) substr($mrow->A4, -2)=='.0' ? $A4=substr($mrow->A4, 0, -2) : $A4=$mrow->A4;
                                 if($mrow->B5) substr($mrow->B5, -2)=='.0' ? $B5=substr($mrow->B5, 0, -2) : $B5=$mrow->B5;
                                 if($mrow->B6) substr($mrow->B6, -2)=='.0' ? $B6=substr($mrow->B6, 0, -2) : $B6=$mrow->B6;
                                 if($mrow->B7) substr($mrow->B7, -2)=='.0' ? $B7=substr($mrow->B7, 0, -2) : $B7=$mrow->B7;
                                 if($mrow->C8A) substr($mrow->C8A, -2)=='.0' ? $C8A=substr($mrow->C8A, 0, -2) : $C8A=$mrow->C8A;
                                 if($mrow->C8B) substr($mrow->C8B, -2)=='.0' ? $C8B=substr($mrow->C8B, 0, -2) : $C8B=$mrow->C8B;
                                 if($mrow->C9A) substr($mrow->C9A, -2)=='.0' ? $C9A=substr($mrow->C9A, 0, -2) : $C9A=$mrow->C9A;
                                 if($mrow->C9B) substr($mrow->C9B, -2)=='.0' ? $C9B=substr($mrow->C9B, 0, -2) : $C9B=$mrow->C9B;
                                 if($mrow->C10A) substr($mrow->C10A, -2)=='.0' ? $C10A=substr($mrow->C10A, 0, -2) : $C10A=$mrow->C10A;
                                 if($mrow->C10B) substr($mrow->C10B, -2)=='.0' ? $C10B=substr($mrow->C10B, 0, -2) : $C10B=$mrow->C10B;
                                 if($mrow->C11A) substr($mrow->C11A, -2)=='.0' ? $C11A=substr($mrow->C11A, 0, -2) : $C11A=$mrow->C11A;
                                 if($mrow->C11B) substr($mrow->C11B, -2)=='.0' ? $C11B=substr($mrow->C11B, 0, -2) : $C11B=$mrow->C11B;

                                 if($mrow->gtotal) substr($mrow->gtotal, -2)=='.0' ? $gtotal=substr($mrow->gtotal, 0, -2) : $gtotal=$mrow->gtotal;

                                 if($A1=='' || $A1==NULL || $A1==0){} else array_push($qno,array('qnoc'=>'CA1','qvalue'=>$A1));
                                 if($A2=='' || $A2==NULL || $A2==0){} else array_push($qno,array('qnoc'=>'CA2','qvalue'=>$A2));
                                 if($A3=='' || $A3==NULL || $A3==0){} else array_push($qno,array('qnoc'=>'CA3','qvalue'=>$A3));
                                 if($A4=='' || $A4==NULL || $A4==0){} else array_push($qno,array('qnoc'=>'CA4','qvalue'=>$A4));
                                 if($B5=='' || $B5==NULL || $B5==0){} else array_push($qno,array('qnoc'=>'CB5','qvalue'=>$B5));
                                 if($B6=='' || $B6==NULL || $B6==0){} else array_push($qno,array('qnoc'=>'CB6','qvalue'=>$B6));
                                 if($B7=='' || $B7==NULL || $B7==0){} else array_push($qno,array('qnoc'=>'CB7','qvalue'=>$B7));
                                 if($C8A=='' || $C8A==NULL || $C8A==0){} else array_push($qno,array('qnoc'=>'C8A','qvalue'=>$C8A));
                                 if($C8B=='' || $C8B==NULL || $C8B==0){} else array_push($qno,array('qnoc'=>'C8B','qvalue'=>$C8B));
                                 if($C9A=='' || $C9A==NULL || $C9A==0){} else array_push($qno,array('qnoc'=>'C9A','qvalue'=>$C9A));
                                 if($C9B=='' || $C9B==NULL || $C9B==0){} else array_push($qno,array('qnoc'=>'C9B','qvalue'=>$C9B));
                                 if($C10A=='' || $C10A==NULL || $C10A==0){} else array_push($qno,array('qnoc'=>'C10A','qvalue'=>$C10A));
                                 if($C10B=='' || $C10B==NULL || $C10B==0){} else array_push($qno,array('qnoc'=>'C10B','qvalue'=>$C10B));
                                 if($C11A=='' || $C11A==NULL || $C11A==0){} else array_push($qno,array('qnoc'=>'C11A','qvalue'=>$C11A));
                                 if($C11B=='' || $C11B==NULL || $C11B==0){} else array_push($qno,array('qnoc'=>'C11B','qvalue'=>$C11B));


                                   if($special==1){
                                 $data=array('subject_code'=>$subcode,'cycle'=>$cycle,'cat'=>$cat);
                                   }else{
                                      $data=array('markid'=>$markid,'subject_code'=>$subcode,'cycle'=>$cycle,'cat'=>$cat);
                                   }
                                 $this->db->select('*');
                                 $this->db->where($data);
                                 $query_att=$this->db->get('attendance_r2021');

                                 // var_dump($this->db->last_query());
                                 if($mrow->gtotal == 'AB')
                                 {
                                       $i=1;
                                       foreach($co_array as $value) { ${"catco$i"}=0; $i++;}
                                 }else {


                                   if ($cat==1) {
                                    $student_count_cat_1=$student_count_cat_1+1;
                                   } elseif ($cat==2) {
                                      $student_count_cat_2=$student_count_cat_2+1;
                                   }


                                     if ($query_att->num_rows() > 0)
                                     {
                                         $row_att=$query_att->row();
                                       //   var_dump($row2);
                                         foreach($qno as $rowq)
                                         {
                                                     $c= $rowq['qnoc'];
                                                     $m = $rowq['qvalue'];
                                                   $i=1;
                                                   foreach($co_array  as $covalue) {  if($row_att->$c == $covalue){${"catco$i"}=${"catco$i"}+$m;}   $i++;}

                                         }
                                     }
                                 }
                                 // var_dump(${"sum$i"});
                                 if ($cat==1) {
                                     $cell='background-color: #fdf4e2;';
                                 } elseif ($cat==2) {
                                     $cell='background-color:#e9eeff;';
                                 }

                                 $i=1;

                                 foreach($co_array as $value)
                                 {
                                     $c=strtolower($value);
                                     array_push(${"catcototal$i"},round(${"catco$i"}));

                                     $student_comark=round(${"catco$i"});

                                     if ($cat==1) {

                                        $co_target=round((($cattarget * ${"cat1$c"}) / 100) ,2);
                                       //   echo $cat.' '.$row->register_no.' '.$student_comark.' '.$co_target.' t:'.${"cat1$c"}.'</br>';
                                        if($student_comark > 0 && ${"catco$i"} > 0 && $student_comark >=$co_target){
                                          array_push(${"attainment_cat1co$i"},array($c=>$student_comark));
                                        }

                                     }else if($cat==2){
                                        $co_target=round((($cattarget * ${"cat2$c"}) / 100) ,2);
                                       if($student_comark > 0 && ${"catco$i"} > 0 && $student_comark >=$co_target){
                                         array_push(${"attainment_cat2co$i"},array($c=>$student_comark));
                                       }

                                     }

                                  //  if(${"catco$i"} >0){
                                    //  echo $row->register_no.' '.$c.' '.${"catco$i"}.'</br>';
                                        $str.='<td style="'.$cell.'" name = "CO1['.$cat.']['.$row->register_no.']" >'.round(${"catco$i"}).'</td>';
                                  //  }else{
                                    //    $str.='<td style="'.$cell.'" ></td>';
                                  //  }

                                     $i++;
                                 }

                               }else{ //epmpty row for regno

                               }



     } //cat end

     $trs=$totalmarks=$satarray=array();
     if($sat_status==1)
     {
         if($special==1){
            $stud_data = array('register_no' => $row->register_no,'subject_code' => $subcode,'cat' => 4,'cycle'=>$cycle);
         }else{
            $stud_data = array('register_no' => $row->register_no,'markid' => $markid,'subject_code' => $subcode,'cat' => 4,'cycle'=>$cycle);
         }


       $this->db->select('*');
       $this->db->where($stud_data);
       $this->db->order_by('register_no');
       $query_marks=$this->db->get('internal_marks_r2021');

      if($query_marks->num_rows() ==0){
        if($special==1){
           $stud_data = array('register_no' => $row->register_no,'subject_code' => $subcode,'sat' => 1, 'cycle'=>$cycle);
        }else{
            $stud_data = array('register_no' => $row->register_no,'markid' => $markid,'subject_code' => $subcode,'sat' => 1, 'cycle'=>$cycle);
        }


        $this->db->select('*');
        $this->db->where($stud_data);
        $this->db->order_by('register_no');
        $query_marks=$this->db->get('sat_marks');


      }     $i=1;
	  //if( $row->register_no==3122213001055){
		 // echo $this->db->last_query();
	 // }
            foreach($co_array as $value) {${"satco$i"}=array(); $i++;}

                if($query_marks->num_rows() >0){
                     // substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;
                      $mrow=$query_marks->row();
                     $smark=$mrow->gtotal;

                     if($smark == 'AB' || $smark == 'NULL' || $smark == '')
                     {
                         $mark=0;
                         $cell='background-color: #fdf4e2; color:red;';

                         $i=1;
                         foreach($co_array as $value){if(${"sco$i"}>0){$str.='<td style="'.$cell.'">NA</td>';}else { $str.='<td style="'.$cell.'">0</td>';} $i++; }
                     }
                     else{
                      $student_count_sat=$student_count_sat+1;
                       $sat_eligible=true;
                     //   $mark=$smark/2;
                           $mark=$smark;

                         $cell='background-color: #fdf4e2;';

                         $i=1;

                         foreach($co_array as $value)
                         {
                           $c=strtolower($value);
                           //echo $row->register_no.' '.$value.' '.(($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100)).' '.$mark.'</br>';

						     // $v=(float)(($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100));

						   //  if($v <= $mark)
                            // {
                            //   echo ${"catcototal$i"}.' '.round($mark * ${"sco$i"}/100).'</br>';
                                array_push(${"catcototal$i"},round($mark * ${"sco$i"}/100));



                                $student_comark=$mark;
                                $co_target=round((($cattarget *  ${"sco$i"}) / 100) ,2);
                              //  echo $row->register_no.' '.$c.' '.$student_comark.' '.${"sco$i"}.' '.$co_target.'</br>';
                                if($student_comark > 0 &&  ${"sco$i"} > 0 && $student_comark >=$co_target){
                                      array_push(${"attainment_satco$i"},array($c=>$student_comark));
                                }

                                 if(${"sco$i"}>0){$str.='<td style="'.$cell.'">'.round($mark * ${"sco$i"}/100).'</td>';}else { $str.='<td style="'.$cell.'">0</td>';}
                             //}else{
								// if(${"sco$i"}>0){$str.='<td style="'.$cell.'">v'.$v.'</td>';}else { $str.='<td style="'.$cell.'">n'.$mark.'</td>';}
							// }
                             $i++;
                         }
                     }

                 }else{
                     $cell='background-color: #fdf4e2;';
                     foreach($co_array as $value){$str.='<td style="'.$cell.'"></td>';}
                 }

     }


     if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
     {
       $str.='<td></td>';
        $i=1;
         $cell='background-color:#e9eeff;';
         $str2='';
       foreach($co_array as $covalue)
       {
       $c=strtolower($covalue);


        if($sat_eligible==true){
          $kn=${"total$c"};
            if(${"total$c"} >0){
             $x=round(array_sum(${"catcototal$i"})/${"total$c"},2);
            }else{
                $x=0;
            }

            $str.='<td style="'.$cell.'">'.$x.'</td>';
        }else{
          $div=${"cat1$c"} + ${"cat2$c"};
            $kn=  $div;
          if($div >0){
              $x=round(array_sum(${"catcototal$i"}) / $div,2);
              $str.='<td style="'.$cell.'">'.$x.'</td>';
          }else{
              $x=0;
              $str.='<td style="'.$cell.'"></td>';
          }

        }

        $y=($x) *100;
        if($y >= 70){${"catattainment$c"}=3;}else if($y >= 58){${"catattainment$c"}=2;}else if($y >= 50){${"catattainment$c"}=1;}else {${"catattainment$c"}=0;}
        if($kn >0){
            $str2.='<td style="background-color: #fdf4e2;">'.${"catattainment$c"}.'</td>';
        }else{
            $str2.='<td style="background-color: #fdf4e2;"></td>';
        }


          array_push(${"attainment_totalco$i"},${"catattainment$c"});
          $i++;
        }
        $str.='<td></td>'.$str2;

        $str.='<tr style="'.$cell.'"></tr>';

     }

     }

    }//theory except EG

        }else if($subjecttype=='project' || $subjecttype=='lab'){

        }else{ // all tcpc courses

               $sno=1;
                $table=$tr1=$tr2=$tr3='';
              $tr1.='<tr>
                    <td  class="cell-29" rowspan="3">Sl.No.</td>
                    <td  class="cell-29" rowspan="3">Register No</td>
                    <td  class="cell-29" colspan="2" >Student Name</td>';

                    $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and CAT-I Marks</td>';
                    $colspan=count($co_array) + 4; // 2 cats and plus 3 for  initial 3 cells (Sl.No.,Register No,Student Name)
                    if($sat_status==1){
                        $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and SAT Marks</td>';
                        $colspan=$colspan + count($co_array);
                    }


                  if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                 {
                   $tr1.='<td colspan="1"></td>'; //one column empty cell after SAT Marks
                   $tr1.='<td  class="cell-29"  colspan="'.count($co_array).'">Mapping of CO and CAT Marks</td>';
                   $tr1.='<td colspan="1"></td>'; //one column empty cell after Mapping of CO and CAT Marks
                   $tr1.='<td  class="cell-29"  rowspan=2 colspan="'.count($co_array).'">Attainment</td>';
                   $colspan=$colspan + 2 * count($co_array) + 2 ;// 2 for two empty cell
                 }

                  $tr1.='</tr>';
                  $tr2.='<tr>
                        <td  class="cell-29" colspan="2" >Assessment Test</td>';
                        $td1=$td2=$td3=$td4=$td5='';
                        foreach($co_array as $co)
                        {
                          $td1.= '<td  class="cell-51" >'.$co.'</td>';//CAT1
                          $td3.= '<td  class="cell-45" >'.$co.'</td>';//SAT
                          if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                          {
                          $td4.= '<td  class="cell-51" >'.$co.'</td>';//Mapping of CAT marks
                          $td5.= '<td  class="cell-51" >'.$co.'</td>';//Attainment
                          }
                        }
                          if($sat_status==1){
                              $tr2.=$td1.$td3;
                          }else{
                              $tr2.=$td1;
                          }

                          if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                          {
                           $tr2.='<td  colspan="1" ></td>'.$td4;
                           }
                            $tr3.='<tr>
                           <td  class="cell-29" colspan="2" >(Max marks)</td>';

                            foreach($co_array as $covalue)
                            {
                              $c=strtolower($covalue);
                              ${"cat1$c"}=${"cat2$c"}=${"sat$c"}=0;
                              ${"total$c"}=0;

                            }

                             $i=1;
                             foreach($co_array as $covalue)
                            {
                                $c=strtolower($covalue);
                                $kco=round(${"c21co$i"});
                                ${"cat1$c"} = $kco;
                               ${"total$c"}=${"total$c"}+$kco;
                                $tr3.='<td  class="cell-51" >'.$kco.'</td>';
                                $i++;
                            }
                                    //var_dump(${"total1co1"});

                            $i=1;
                            if($sat_status==1){
                            foreach($co_array as $covalue)  //sat total mark distribution
                            {
                              $c=strtolower($covalue);
                                if(${"sco$i"}>0){  ${"total$c"}=${"total$c"}+round(${"sco$i"}); $tr3.='<td class="cell-45">'.round(${"sco$i"}).'</td>';}else { $tr3.='<td class="cell-45"></td>';}
                                $i++;
                            }
                           }
                           if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                           {
                           $tr3.='<td></td>';

                           foreach($co_array as $covalue)  //sat total mark distribution
                           {
                             $c=strtolower($covalue);
                            $tr3.='<td  class="cell-39" >'.${"total$c"} .'</td>';

                           }

                          $tr3.='<td></td>'.$td5;
                           }

                   $str='';
                   $student_count=$query_student->num_rows();
                   $i=1;
                    foreach($co_array as $value) {
                      ${"attainment_totalco$i"}=array();
                      ${"attainment_cat1co$i"}=array();
                      ${"attainment_satco$i"}=array();
                      $i++;
                    }
                    $student_count_cat_1=$student_count_sat=0;

                    foreach ($query_student->result() as $row)
                    {
                        $i=1;

                        $str.='<tr>';
                        $str.='<td  class="text-center">'.$sno++.'</td>';
                        $str.='<td  class="text-center">'.$row->register_no.'</td>';
                        $str.='<td  class="text-left" colspan="2">'.$row->name.'</td>';
                        $sat_eligible=false;
                        $i=1;
                        $cototal=0;
                        foreach($co_array as $value) { ${"catcototal$i"}=array(); $i++;}

                                              $cat=1;
                                              if($special==1){
                                                   $data=array('register_no' => $row->register_no,'subject_code'=>$subcode,'cycle'=>$cycle,'cat'=>$cat);

                                              }else{
                                                  $data=array('register_no' => $row->register_no,'subject_code'=>$subcode,'markid'=>$markid,'cycle'=>$cycle,'cat'=>$cat);

                                              }
                                             $this->db->select('*');
                                              $this->db->where($data);
                                              $query_marks=$this->db->get('internal_marks_general');

                                              if($query_marks->num_rows()==0){
                                                   $cat=2;
                                                   if($special==1){
                                                    $data=array('register_no' => $row->register_no,'subject_code'=>$subcode,'cycle'=>$cycle,'cat'=>$cat);

                                              }else{
                                                   $data=array('register_no' => $row->register_no,'subject_code'=>$subcode,'markid'=>$markid,'cycle'=>$cycle,'cat'=>$cat);

                                              }
                                                   $this->db->select('*');
                                                $this->db->where($data);
                                                $query_marks=$this->db->get('internal_marks_general');

                                              }
                                          //  echo $this->db->last_query();


                                             if($query_marks->num_rows() > 0)
                                             {
                                               $mrow=$query_marks->row();
                                                   $cell='background-color: #fdf4e2;';
                                                     $i=1;
                                                    foreach($co_array as $value) { ${"catco$i"}=0;$i++;}

                                                    substr($mrow->gtotal, -2)=='.0' ? $mark=substr($mrow->gtotal, 0, -2) : $mark=$mrow->gtotal;
                                                    if($mrow->gtotal == 'AB')
                                                    {

                                                         foreach($co_array as $value) { $c=strtolower($value);  if(${"c21$c"}>0){ $str.='<td name = "CO1['.$cat.']['.$row->register_no.']" style="'.$cell.'">-</td>';  } else { $str.='<td style="'.$cell.'"></td>';}}
                                                    }else {
                                                        if(is_numeric($mark)){
                                                         $mark= $mark*2;
                                                        }else{
                                                            $mark=0;
                                                        }



                                                        $student_count_cat_1=$student_count_cat_1+1;
                                                          $i=1;
                                                        foreach($co_array as $value) {
                                                           $c=strtolower($value);
                                                            if(${"c21$c"}>0)  {

                                                              ${"catco$i"}=round($mark * ${"c21$c"}/100);
                                                              $cototal=$cototal+${"catco$i"};

                                                            }
                                                            $i++;

                                                          }

                                                      //  if(trim($cototal) <= trim($mark))
                                                        //{


                                                               $i=1;
                                                                foreach($co_array as $value)  {

                                                                  $c=strtolower($value);
                                                                  array_push(${"catcototal$i"},round(${"catco$i"}));
                                                                  $student_comark=round(${"catco$i"});

                                                                     $co_target=round((($cattarget * ${"cat1$c"}) / 100) ,2);
                                                                   //echo $cattarget.' '.$row->register_no.' '.$c.' '.$student_comark.' '.${"catco$i"}.' '.$co_target.'</br>';

                                                                     if($student_comark > 0 && ${"catco$i"} > 0 && $student_comark >=$co_target){
                                                                       array_push(${"attainment_cat1co$i"},array($c=>$student_comark));
                                                                     }


                                                                  if(${"c21$c"}>0){
                                                                    $str.='<td name = "CO1['.$cat.']['.$row->register_no.']" style="'.$cell.'">'.round(${"catco$i"}).'</td>';
                                                                }else {
                                                                  $str.='<td style="'.$cell.'"></td>';
                                                                }
                                                                  $i++;
                                                                }
                                                      //  }

                                                    }

                                                  }


                    //    var_dump(${"attainment_cat1co1"});

                         //var_dump(${"attainment_cat1co2"});


                       $cell='background-color:#e9eeff;';
                        if($sat_status==1)
                        {
                         if($special==1){
                               $stud_data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'sat' => 1,'cycle'=>$cycle);
                         }else{
                              $stud_data = array('register_no' => $row->register_no,'markid' => $markid,'subject_code'=>$subcode,'sat' => 1,'cycle'=>$cycle);
                         }


                          $this->db->select('*');
                          $this->db->where($stud_data);
                          $this->db->order_by('register_no');
                          $query_marks=$this->db->get('sat_marks');
                           $i=1;
                           foreach($co_array as $value) {${"satco$i"}=array(); $i++;}

                                   if($query_marks->num_rows() >0){
                                        // substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;
                                         $mrow=$query_marks->row();
                                        $smark=$mrow->gtotal;

                                        if($smark == 'AB' || $smark == 'NULL' || $smark == '')
                                        {
                                            $mark=0;


                                            $i=1;
                                            foreach($co_array as $value){if(${"sco$i"}>0){$str.='<td style="'.$cell.'">'.$smark.'</td>';}else { $str.='<td style="'.$cell.'"></td>';} $i++; }
                                        }
                                        else{
                                          $sat_eligible=true;

                                          $student_count_sat=$student_count_sat+1;
                                        //   $mark=$smark/2;
                                              $mark=$smark * 2;

                                            $i=1;
                                            foreach($co_array as $value)
                                            {
                                              $c=strtolower($value);
                                              //echo $row->register_no.' '.$value.' '.(($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100)).' '.$mark.'</br>';
                                               // if((($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100)) <= $mark)
                                               // {
                                                   array_push(${"catcototal$i"},round($mark * ${"sco$i"}/100));

                                                   $student_comark=$mark;
                                                   $co_target=round((($cattarget *  ${"sco$i"}) / 100) ,2);
                                                 //  echo $cattarget.' '.$row->register_no.' '.$c.' '.$student_comark.' '.${"sco$i"}.' '.$co_target.'</br>';

                                                   if($student_comark > 0 &&  ${"sco$i"} > 0 && $student_comark >=$co_target){
                                                         array_push(${"attainment_satco$i"},array($c=>$student_comark));
                                                   }

                                                    if(${"sco$i"}>0){$str.='<td style="'.$cell.'">'.round($mark * ${"sco$i"}/100).'</td>';}else { $str.='<td style="'.$cell.'"></td>';}
                                               // }
                                                $i++;
                                            }
                                        }

                                    }else{
                                        $cell='background-color: #fdf4e2;';
                                        foreach($co_array as $value){$str.='<td style="'.$cell.'"></td>';}
                                    }

                        }



                        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                        {
                          $str.='<td></td>';
                           $i=1;
                            $cell='background-color:#e9eeff;';
                            $str2='';
                          foreach($co_array as $covalue)
                          {
                            ${"catattainmentco$i"}='';
                            $x=$y=0;
                          $c=strtolower($covalue);
                           if(array_sum(${"catcototal$i"}) > 0 && ${"totalco$i"} > 0){
                              $x=round(array_sum(${"catcototal$i"}) / ${"totalco$i"},2);
                               $str.='<td style="'.$cell.'">'.$x.'</td>';

                             }else{
                                 $str.='<td style="'.$cell.'"></td>';
                             }


                           $y=($x) *100;
                           if($y >= 70){${"catattainmentco$i"}=3;}else if($y >= 58){${"catattainmentco$i"}=2;}else if($y >= 50){${"catattainmentco$i"}=1;}else {${"catattainmentco$i"}=0;}
                           if(${"totalco$i"} > 0){
                             $str2.='<td style="background-color: #fdf4e2;">'.${"catattainmentco$i"}.'</td>';
                           }else{
                             $str2.='<td style="background-color: #fdf4e2;"></td>';
                           }


                             array_push(${"attainment_totalco$i"},${"catattainmentco$i"});
                             $i++;
                           }
                           $str.='<td></td>'.$str2;

                           $str.='<tr style="'.$cell.'"></tr>';

                        } //$branchinfo['degree'] end



                      } //$query_student->result() end

        }// all tcpc courses end

        $table = '<table>
            <thead class="cthead">
            <tr><td style="display: none;"  colspan='.$colspan.'><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
            <tr><td style="display: none;" colspan='.$colspan.'> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
            <tr><td style="display: none;" colspan='.$colspan.'> <b>Department of '.$dept.'  </b></td></tr>
            <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
            <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$subject.' '.$subjectname.'</b></td></tr>
            <tr><td style="display: none;" colspan='.$colspan.'> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
            <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>
            <tr>
                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                    <td style="display: none;"  colspan="10"></td>
                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
            </tr>
            <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>';
             $table .=$tr1;
             $table .=$tr2;
             $table .=$tr3;

            $table .='</thead>';
        $table .= '<tbody>';
         $table .=$str;
        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
        {

          $str3='';
          $i=1;
          foreach($co_array as $covalue)
          {
            $coavg=0;
            $coavg=array_sum(${"attainment_totalco$i"});
            if($coavg >0){
              $str3.='<td>'.round($coavg/$student_count,2).'</td>';

              $this->session->set_userdata('C'.$i,round($coavg/$student_count,2));
              $this->session->set_userdata('internalw'.$i,$internalw);
            }else{
              $str3.='<td></td>';

              $this->session->set_userdata('C'.$i,0);
              $this->session->set_userdata('internalw'.$i,0);
            }

            $i++;

          }
          $cp=$colspan-count($co_array);
          $table .= '<tr><td class="cell-29" colspan='.$cp.'>Average Attainment</td>'.$str3.'</tr>';

        }else{ //degree all ug
          $i=1;
          foreach($co_array as $covalue)
          {
            ${"attainment_count_co$i"}=0;
            ${"attainment_sum_co$i"}=0;
            $i++;
          }
          $i=1;

           $cell='background-color: #fdf4e2;';
           $cat1cnt=$cat2cnt=$satcnt='';
           $cat1tg=$cat2tg=$sattg='';
           $cat1tgper=$cat2tgper=$sattgper='';
           $cat1att=$cat2att=$satatt='';
           //var_dump(${"attainment_cat1co3"});
         foreach($co_array as $covalue)
         {
               $c=strtolower($covalue);

                     //var_dump(${"attainment_cat1co$i"});
                     $n=count(array_column(${"attainment_cat1co$i"},$c));

                     //echo $c.' '.$n.'</br>';

                 $cell='background-color: #fdf4e2;';
                  if($n >0){
                      $attp=round($n * 100 / $student_count_cat_1,2);
                      $cat1tgper.='<td style="'.$cell.'">'.$attp.'</td>';
                      $cat1cnt.='<td style="'.$cell.'">'.$student_count_cat_1.'</td>';
                      $cat1tg.='<td style="'.$cell.'">'.$cattarget.'</td>';
                      if($attp >= 79.99){ $att=3;}else if($attp >= 69.99){ $att=2;}else if($attp >= 59.99){$att=1;}else { $att=0;}
                      $cat1att.='<td>'.$att.'</td>';

                       ${"attainment_sum_co$i"}=$student_count_cat_1 * $att;
                       ${"attainment_count_co$i"}=$student_count_cat_1;
                    //  if(${"count$in"} !=0){
                        //  $td5.='<td>'.round((${"s$in"}/${"count$in"}),2).'</td>';

                    //  $this->session->set_userdata('C'.$i,round((${"s$i"}/${"count$i"}),2));
                    //  $this->session->set_userdata('internalw'.$i,$iternalw);
                    //  $td5.='<td></td>';$this->session->set_userdata('C'.$i,'0',2);$this->session->set_userdata('internalw'.$i,'0');

                  }else{

                     $cat1tgper.='<td style="'.$cell.'"></td>';
                      $cat1cnt.='<td style="'.$cell.'"></td>';
                       $cat1tg.='<td style="'.$cell.'"></td>';
                        $cat1att.='<td></td>';
                  }

                      if($subjecttype=='theory'){
                        $cell='background-color:#e9eeff;';
                           $n=count(array_column(${"attainment_cat2co$i"},$c));


                        if($n >0){
                            $attp=round($n * 100 / $student_count_cat_2,2);
                            $cat2tgper.='<td style="'.$cell.'">'.$attp.'</td>';
                            $cat2cnt.='<td style="'.$cell.'">'.$student_count_cat_2.'</td>';
                            $cat2tg.='<td style="'.$cell.'">'.$cattarget.'</td>';
                            if($attp >= 79.99){ $att=3;}else if($attp >= 69.99){ $att=2;}else if($attp >= 59.99){$att=1;}else { $att=0;}
                            $cat2att.='<td>'.$att.'</td>';

                            ${"attainment_sum_co$i"}=${"attainment_sum_co$i"} + ($student_count_cat_2 * $att);
                            ${"attainment_count_co$i"}=${"attainment_count_co$i"} + $student_count_cat_2;
                        }else{

                            $cat2tgper.='<td style="'.$cell.'"></td>';
                            $cat2cnt.='<td style="'.$cell.'"></td>';
                            $cat2tg.='<td style="'.$cell.'"></td>';
                            $cat2att.='<td></td>';
                        }

                      }else{
                        $cell='background-color:#e9eeff;';
                      }


                   if($sat_status==1)
                   {
                     $cell='background-color: #fdf4e2;';
                     $n=count(array_column(${"attainment_satco$i"},$c));
                    //   var_dump(${"attainment_satco1"});
                      // var_dump(${"attainment_satco2"});
                       //var_dump(${"attainment_satco3"});
                  if($n >0){
					 // echo $n.' '.$student_count_sat.' </br>';
                       $attp=round($n * 100 / $student_count_sat,2);
                      $sattgper.='<td style="'.$cell.'">'.$attp.'</td>';
                       $satcnt.='<td style="'.$cell.'">'.$student_count_sat.'</td>';
                       $sattg.='<td style="'.$cell.'">'.$cattarget.'</td>';
                       if($attp >= 79.99){ $att=3;}else if($attp >= 69.99){ $att=2;}else if($attp >= 59.99){$att=1;}else { $att=0;}
                        $satatt.='<td>'.$att.'</td>';
                        ${"attainment_sum_co$i"}=${"attainment_sum_co$i"} + ($student_count_sat * $att);
                        ${"attainment_count_co$i"}=${"attainment_count_co$i"} + $student_count_sat;
                  }else{

                      $sattgper.='<td style="'.$cell.'"></td>';
                      $satcnt.='<td style="'.$cell.'"></td>';
                      $sattg.='<td style="'.$cell.'"></td>';
                       $satatt.='<td></td>';
                  }

                   }

            $i++;
          }
          $td5='';
          $i=1;
          foreach($co_array as $value)
          {
              if(${"attainment_count_co$i"} >0){
                  $td5.='<td>'.round(${"attainment_sum_co$i"} / ${"attainment_count_co$i"},2).'</td>';
                  $this->session->set_userdata('C'.$i,round(${"attainment_sum_co$i"} / ${"attainment_count_co$i"},2));
                  $this->session->set_userdata('internalw'.$i,$internalw);
              }else{
                $td5.='<td></td>';
                $this->session->set_userdata('C'.$i,0);
                $this->session->set_userdata('internalw'.$i,0);}

              $i++;
          }


          if($sat_status==1)
          {
            $catcnt=$cat1cnt.$cat2cnt.$satcnt;
            $cattg=$cat1tg.$cat2tg.$sattg;
            $cattgper=$cat1tgper.$cat2tgper.$sattgper;
            $catatt=$cat1att.$cat2att.$satatt;
          }else{
            $catcnt=$cat1cnt.$cat2cnt;
            $cattg=$cat1tg.$cat2tg;
            $cattgper=$cat1tgper.$cat2tgper;
            $catatt=$cat1att.$cat2att;
          }
                    $table.='<tr> <td   class="cell-green" colspan="4" style="text-align:right">No. of Students Appeared</td>'.$catcnt.'</tr>
                    <tr> <td   class="cell-green" colspan="4" style="text-align:right">Target</td>'.$cattg.'</tr>
                    <tr><td  class="cell-green" colspan="4" style="text-align:right"> % of students more than Target</td>'.$cattgper.'</tr>
                    <tr><td  class="cell-green" colspan="4" style="text-align:right">Attainment</td>'.$catatt.'</tr>';

                    $table.='<tr><td   colspan="'.$colspan.'" style="text-align:right"></td></tr>';

                    $table.='<tr><td  class="cell-green" colspan="'.$colspan - count($co_array).'" style="text-align:right">Final Attainment</td>'.$td5.'</tr>';


        }

          $table .= '</tbody>';
          $session=date('F Y', strtotime($cycle));
          $table.='<tfoot>
              <tr>
              <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportCASreport">Export CAT Assesment Report To Excel</button>
              </td></tr>
          </tfoot>';

          $table.='</table>';

    } //$res['result']==true end
    return array('result'=>true,'table'=>$table,'msg'=>'Successfully Processed!');
    } //function end


    //-------below function is to calculate internal assesment attainment for LAB subject

    public function copo_labinternal_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$internalw,$expcount,$co_array,$lco1,$lco2,$lco3,$lco4,$lco5,$lco6,$lco7,$lco8)
    {
      $colspan=0;
      $branchinfo=$this->GMS->get_branch_info($branch);
      $staffid=$this->session->userdata('subject_staffid');
      if($this->session->userdata('student_branch')==1000)
      {

          $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

      }else{
          if($section==NULL || $section=='' || $section=='all'){
                      $data = array( 'subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
          }else{
                      $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
          }
      }
       //var_dump($data);
      $this->db->select('*');
      $this->db->from('sublink');
      $this->db->where($data);
      $this->db->order_by('markid');
      $queryn=$this->db->get();
    //  echo $this->db->last_query();
      $rown = $queryn->row();
      $markid = $rown->markid;
       $program=$branch;
      $res=$this->SM->get_sublink_info($program,$section, $markid, $staffid,$cycle);
      //var_dump($res);
    $regulation=$res['regulation'];
    $subcode=$res['subject_code'];
    $ssection=$res['section'];
    $ksection=$res['ksection'];
    $sem=$res['semester'];
    $batch=$res['batch'];
    $regno=$res['regno'];
    $cat_data=$res['mark_data'];
    $sat_data=$res['mark_data'];
    $tab1=$res['tab1'];
    $tab2=$res['tab2'];
    $query_student=$res['query'];
    //echo $query_student;
    if ($res['result']==true) {
    $table='';


    $sno=1;
          $table=$tr1=$tr2=$tr3=$td='';
        $tr1.='<tr>
              <td  class="cell-29" rowspan="3">Sl.No.</td>
              <td  class="cell-29" rowspan="3">Register No</td>
              <td  class="cell-29" colspan="2" >Student Name</td>';

            $colspan= count($co_array) + 4; // 2 cats and plus 3 for  initial 3 cells (Sl.No.,Register No,Student Name)


            $tr1.='<td  class="cell-29"  colspan="'.count($co_array).'">Attainment Value</td>';
            if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
            {
              $colspan= $colspan + count($co_array)+1;
              $tr1.= '<td></td><td  class="cell-29" rowspan="2" colspan="'.count($co_array).'">Indiviudal Attainment</td>';
            }
              //  echo 'cp:'.$colspan;
            $tr1.='</tr>';

            $tr2.='<tr>
                  <td  class="cell-51" colspan="2" >Assessment Test</td>';
                  foreach($co_array as $co)
                  {
                    $tr2.= '<td  class="cell-51" >'.$co.'</td>';
                    $td.= '<td  class="cell-39" >'.$co.'</td>';
                  }
              if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
              {
                $tr2.= '<td></td>';
              }

            $tr2.='</tr>';

            $tr3.='<tr>
                  <td  class="cell-39" colspan="2" >(Max marks)</td>';

          $i=1;
          foreach($co_array as $covalue)
          {
              $c=strtolower($covalue);
              ${"total$c"}=0;

                  if(${"lco$i"}>0){$tr3.='<td class="cell-39">'. round(${"lco$i"}).'</td>';  }else { $tr3.='<td class="cell-39">0</td>';}
                  $i++;

          }
          if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
          {
            $tr3.= '<td></td>'.$td;
          }

         $tr3.='</tr>';
         $str='';
         $student_count=$query_student->num_rows();
         $attarray  = array();
           $i=1;
           foreach($co_array as $value)
           {
             ${"amark$i"}=array();
             $i++;
           }
         foreach ($query_student->result() as $row)
         {
           $i=1;
           $str.='<tr>';
           $str.='<td  class="text-center">'.$sno++.'</td>';
           $str.='<td  class="text-center">'.$row->register_no.'</td>';
           $str.='<td  class="text-left" colspan="2">'.$row->name.'</td>';

           $i=1;
           foreach($co_array as $value)
           {
               ${"attainment_sum_co$i"}=0;
               ${"aco$i"}=0;
               $i++;
           }

                                $stud_data = array(
                                    'register_no' => $row->register_no,
                                    'markid' => $markid,
                                      'staffid' => $staffid,
                                      'cycle'=>$cycle
                                );


                                 $this->db->select('*');
                                 $this->db->where($stud_data);
                                 $this->db->order_by('register_no');
                                 $sql=$this->db->get('internal_marks_lab');

                                 if ($sql->num_rows() ==1) {
                                     $mrow=$sql->row();
                                     substr($mrow->gtotalto100, -2)=='.0' ? $mark=substr($mrow->gtotalto100, 0, -2) : $mark=$mrow->gtotalto100;

                                     $cell='background-color: #fdf4e2';

                                     $i=1;
                                     foreach($co_array as $value)
                                     {

                                         if(${"lco$i"}>0){  ${"attainment_sum_co$i"}=round($mark * ${"lco$i"}/100);   $str.='<td style="'.$cell.'">'.${"attainment_sum_co$i"}.'</td>';  }else {   $str.='<td style="'.$cell.'"></td>';}
                                         $i++;
                                     }
                                 }

                                 $i=1;
                                 foreach($co_array as $value)
                                 {
                                  array_push(${"amark$i"},$mark);
                                 if($mark > 70){ ${"aco$i"}=3; }else if($mark > 58){ ${"aco$i"}=2;}else if($mark > 50){ ${"aco$i"}=1;}else{ ${"aco$i"}=0;}
                                 $i++;
                                 }



                         if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                         {
                            $str.='<td></td>';

                          $i=1;
                          foreach($co_array as $value)
                          {
                            if(${"lco$i"}>0){
                              $str.='<td style="background-color:#e9eeff;">'.round(${"aco$i"}).'</td>';
                              array_push($attarray,array('aco'.$i=>${"aco$i"}));
                             }else{
                                $str.='<td style="background-color:#e9eeff;"></td>';
                             }
                              $i++;
                          }
                        //  array_push($attarray,array('aco1'=>$aco1,'aco2'=>$aco2,'aco3'=>$aco3,'aco4'=>$aco4,'aco5'=>$aco5,'aco6'=>$aco6,'aco7'=>$aco7,'aco8'=>$aco8));
                         }else{
                           $str.='</tr>';
                        }

           }

           $td1= $td2=$td3='';

           $i=1;
           foreach($co_array as $value)
           {
             ${"count$i"}=count(${"amark$i"});
             ${"targetp$i"}=0;
             ${"att$i"}=0;
             ${"att_count$i"}=0;
               $i++;
           }
           $i=1;
           foreach($co_array as $value)
           {
             foreach(${"amark$i"} as $value) {
                 if($value>=($cattarget/10)){${"att_count$i"}=${"att_count$i"}+1;}
             }

               if(${"count$i"}>0) ${"targetp$i"} = ${"att_count$i"} * 100 / ${"count$i"};

               if( ${"targetp$i"} > 79.99){ ${"att$i"} = 3; } else if( ${"targetp$i"} > 69.99){ ${"att$i"}=2; } else if( ${"targetp$i"} > 59.99){${"att$i"}=1;}else{${"att$i"}=0;}

             $i++;
           }

           $i=1;
           foreach($co_array as $value)
           {
               if(${"lco$i"} > 0){$td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$i"}).'</td>';$td3.='<td>'.${"att$i"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}

               if(${"count$i"}>0){
                   $this->session->set_userdata('LAB_i'.$i,${"att$i"});
                   $this->session->set_userdata('labw'.$i,$internalw);
               }else{

                 $this->session->set_userdata('LAB_i'.$i,'0',2);
                 $this->session->set_userdata('labw'.$i,'0');
               }

               $i++;
           }


           $table = '<table>
               <thead class="cthead">
               <tr><td style="display: none;"  colspan='.$colspan.'><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>Department of '.$dept.'  </b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$subject.' '.$subjectname.'</b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
               <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>
               <tr>
                       <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                       <td style="display: none;"  colspan="10"></td>
                       <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
               </tr>
               <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>
               <tr><th style="font-size:25px;background-color: #B89E3E;" colspan='.$colspan.'>Attainment Calculation for Continous Assesment</th></tr>';
                $table .=$tr1;
                $table .=$tr2;
                $table .=$tr3;

               $table .='</thead>';
           $table .= '<tbody>';


         $table .=$str;

           $cp=$colspan-count($co_array);
         if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.'){

                 $table.='<tr> <td   class="cell-green" colspan="'.$cp.'">Target</td>'.$td1.'</tr>
                           <tr><td  class="cell-green" colspan="'.$cp.'"> % of students more than Target</td>'.$td2.'</tr>
                           <tr><td  class="cell-green" colspan="'.$cp.'">Attainment</td>'.$td3.'</tr>';

         }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
         {
           $td6='';
           // var_dump($attarray);
             $i=1;
             foreach($co_array as $value)
             {
                 if(array_sum(array_column($attarray,'aco'.$i))  > 0)
                 {
                     $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2).'</td>';
                     $this->session->set_userdata('LAB_i'.$i,round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2));
                     $this->session->set_userdata('labw'.$i,$internalw);
                 }else{
                   $td6.='<td></td>';$this->session->set_userdata('LAB_i'.$i,'0',2);
                   $this->session->set_userdata('labw'.$i,'0');
                 }

                 $i++;
             }

                $table.='<tr>
                             <td  class="cell-blue" colspan="'.$cp.'"> Average Attainment</td>
                             '.$td6.'
                         </tr>';
                 $table.='</tr>';
         }

         $c1=3;

         $c3=count($co_array);
          $c2=$colspan-$c1+$c3;

         $table.='<tr colspan="'.$colspan.'"><td></td></tr>
                          <td style="display: none;" colspan="'.$c1.'"><b>Prepared By : </b></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c3.'"><b>Approved By : </b></td>
                   </tr>
                   <tr>
                          <td style="display: none;" colspan="'.$c1.'"></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c3.'"></td>
                   </tr>

                  <tr>
                          <td style="display: none;" colspan="'.$c1.'"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c2.'"><b>'.$hod.'</b></td>
                   </tr>
                  <tr>
                          <td style="display: none;" colspan="'.$c1.'"><b>(Course Incharge)</b></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c3.'"><b>HoD,'.$dept.'</b></td>
                   </tr>';

        // var_dump($qno);
                  $table.='</tr>';
                  $table.='<tr> <td ></td></tr>'  ;

                  $branchinfo=$this->GMS->get_branch_info($branch);
                  $session=date('F Y', strtotime($cycle));
                  $table.='<tfoot>
                   <tr>
                   <td colspan="'.$colspan.'"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportlabinternalreport">Export Internal Lab Report To Excel</button>
                   </td></tr>
                  </tfoot>';

            $table .= '</tbody></table>';

         } //$res['result']==true end
         return array('result'=>true,'table'=>$table,'msg'=>'Successfully Processed!');
}

    //-------below function is to calculate external assesment attainment for LAB subject
    public function copo_labexternal_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$internalw,$externalw,$expcount,$co_array,$cattarget)
    {
        $colspan = 0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $query = $this->get_student($cycle,$subject,$branch,$batch,$sem,$section);
        $querysn = $this->get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section);
        $staffid=$this->session->userdata('subject_staffid');

        if($this->session->userdata('student_branch')==1000)
        {
              $colspan = 2;
              $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
        }else{
            if($section==null){
              $data = array('subcode'=>$subject,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
              $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }
        }


        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($data);
        $this->db->order_by('markid');
        $queryn=$this->db->get();
        $rown = $queryn->row();
        $markid = $rown->markid;

        $table='';
        $at='';
        $ad='';
        $t='';
        $Exp='';
        $str='';
        $cnt=0;

        if ($query->num_rows() > 0)
        {

                $sno=1;

						if($cycle < '2024-11-01')
						{
                            $Exp.='<option value="exp_op" selected>----</option>';
                            for($i=1;$i<=$expcount;$i++)
                            {
                              $Exp.='<option value="exp'.$i.'">EXP-'.$i.'</option>';
                            }
                            $Exp.='<option value="ab">AB</option>
                                  <option value="w">W</option>';
						}

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-51" rowspan="3">CO'.$ind.'</td>';
                                        $ind++;
                            }

                            /* foreach($co_array as $value)
                            {

                            $s=100/(count($co_array));
                            $td.=       '<td  class="cell-51" >'.$s.'</td>';
                            } */


                            if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                            {
                                        $at.=       '<td></td>
                                                    <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Indiviudal Attainment</td>';

                                        $ad.=       '<td></td>';
                                        $ind=1;
                                        foreach($co_array as $value)
                                        {
                                        $ad.=       '<td  class="cell-5" >CO'.$ind.'</td>';
                                         $ind++;
                                        }
                            }

                            $table = '<table>
                            <thead class="cthead">
                            <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr><th style="font-size:25px;background-color: #B89E3E;" colspan="18">Attainment Calculation for End Semester Practical Exam</th></tr>
                            <tr><th style="color:red;font-size:25px;background-color: #FFFFFF;" colspan="18">"Please choose the experiment given to the student during the end semester exam"</td></tr>

                            <tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-29" rowspan="3">Experiment</td>
                                '.$t.'
                                 '.$at.'
                                 <!--<td></td>
                              <td  class="cell-45" colspan="'.count($co_array).'">Attainment</td>   -->
                            </tr>

                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'" >Assessment Test</td>

                                  <td></td>

                            </tr>

                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                                '.$ad.'
                            </tr>
                            </thead>';
                        $table .= '<tbody>';

                $i=1;
                foreach($co_array as $value)
                {
                  ${"emark$i"}=array();
                  $i++;
                }

                $attarray=array();

                foreach ($query->result() as $row)
                {

                    $table.='<tr>';
                    $table.='<td class="text-center">'.$sno++.'</td>';
                    $table.='<td  class="text-center">'.$row->register_no.'</td>';
                    $table.='<td  class="text-left">'.$row->name.'</td>';
                        $i=1;
                        foreach($co_array as $value)
                        {
                            ${"aco$i"}=0;
                            $i++;
                        }
                        if($this->session->userdata('student_branch')==1000)
                        {
                            $table.='<td  class="text-left">'.$row->section_I.'</td>';
                        }

                       foreach($querysn->result() as $rowsn)
                       {

                            $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);
                            //  var_dump($data);
                            $mark='';

                            $this->db->select('*');
                            $this->db->where($data);
                            $this->db->order_by('register_no');
                            $sql=$this->db->get('esemlab_marks');

                            if ($sql->num_rows() ==1) {
                                $mrow=$sql->row();
                                substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;

								// if($cycle < '2024-11-01')
								// {

								// 	$cell='background-color: #fdf4e2';
								// 	$table.='<td class="noExl"><select class="form-control input-sm experiment" style="padding:0px;width:80px;" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">'.$Exp.'</select></td>';

								// 	$table.='<td style="display: none;" id="exp_selected['.$row->register_no.']" name="exp_selected['.$row->register_no.']"></td>';

								// 	$cell='background-color: #fdf4e2';

								// 	$in=1;
								// 	foreach($co_array as $value)
								// 	{

								// 		$table.='<td name="CO'.$in.'['.$row->register_no.']" id="CO'.$in.'['.$row->register_no.']" style="'.$cell.'"></td>';
								// 		$in++;
								// 	}

                                //      if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                //         {
                                //             $table.='<td></td>';

                                //         $i=1;
                                //         foreach($co_array as $value)
                                //         {

                                //             $table.='<td name="attCO'.$i.'['.$row->register_no.']" id="attCO'.$i.'['.$row->register_no.']" style="background-color:#F7FFF2"></td>';

                                //             $i++;
                                //         }



                                //         }else{
                                //         $table.='</tr>';
                                //         }
                                //        //

								// 	   if($mrow->marks == 'AB')
								// 	   {

								// 		 $i=1;
								// 		 foreach($co_array as $value) { $c=strtolower($value);  array_push(${"emark$i"},'ab');    $i++; }
								// 	  }else {

                                //         if($section=='' || $section==NULL || $section=='-'){
                                //            $dataexp = array('staffid'=>$rowsn->staffid,'subcode' => $subject,'program' => $branch,'sem'=> $sem,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
                                //         }else{
                                //            $dataexp = array('staffid'=>$rowsn->staffid,'subcode' => $subject,'program' => $branch,'sem'=> $sem,'section'=>$section,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
                                //         }

								// 		$this->db->select('*');
								// 		$this->db->where($dataexp);
								// 		$sqlexpw=$this->db->get('copo_weightage');
								// 		//if($subject=='UCY3186'){
								// 		//	echo $this->db->last_query().'</br>';
								// 		//}
								// 		if ($sqlexpw->num_rows() >0) {
								// 			$expw_row=$sqlexpw->row();
								// 			$in=1;
								// 			foreach($co_array as $value)
								// 			{

								// 				if($expw_row->$value > 0){ array_push(${"emark$in"},($mrow->marks * $expw_row->$value / 100 ));}

								// 				if($expw_row->$value > 0){ if($mark > 70){${"aco$in"}=3;}else if($mark > 58){${"aco$in"}=2;}else if($mark > 50){${"aco$in"}=1;} else {${"aco$in"}=0;} }
								// 				$in++;
								// 			}
								// 		}
								// 	}



								// 	  //

								// 	$table.='<td style="display: none;" class="noExl" name="mark['.$row->register_no.']" id="mark['.$row->register_no.']"  value="'.$mrow->marks.'">'.$mrow->marks.'</td>';
								// }else{
									if($mrow->marks == 'AB')
									{
										 $cell='background-color: #fdf4e2;';
										 $table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">AB</td>';
										 $i=1;
										 foreach($co_array as $value) { $c=strtolower($value);  $table.='<td style="'.$cell.'">-</td>'; array_push(${"emark$i"},'ab');    $i++; }
									}else {

										$cell='background-color: #fdf4e2';
										$table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">'.$mrow->experiment.'</td>';

                                        if($section=='' || $section==NULL || $section=='-'){
                                           $dataexp = array('staffid'=>$rowsn->staffid,'subcode' => $subject,'program' => $branch,'sem'=> $sem,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
                                        }else{
                                           $dataexp = array('staffid'=>$rowsn->staffid,'subcode' => $subject,'program' => $branch,'sem'=> $sem,'section'=>$section,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
                                        }

										$this->db->select('*');
										$this->db->where($dataexp);
										$sqlexpw=$this->db->get('copo_weightage');
										//if($subject=='UCE2511'){
											//echo $this->db->last_query().'</br>';
										//}
										if ($sqlexpw->num_rows() >0) {
											$expw_row=$sqlexpw->row();

										//var_dump($expw_row);

										       //echo $row->register_no.' '.$expw_row->$value.'</br>';

											$cell='background-color: #fdf4e2';
											$in=1;
											foreach($co_array as $value)
											{

												if($expw_row->$value > 0){ $table.='<td name="CO'.$in.'['.$row->register_no.']" id="CO'.$in.'['.$row->register_no.']" style="'.$cell.'"> '.($mrow->marks * $expw_row->$value / 100 ).'</td>';}else{$table.='<td name="CO'.$in.'['.$row->register_no.']" id="CO'.$in.'['.$row->register_no.']" style="'.$cell.'"></td>'; }
												if($expw_row->$value > 0){ array_push(${"emark$in"},($mrow->marks * $expw_row->$value / 100 ));}
												//if($subject=='UIT2311'){
													  // echo $row->register_no.' '.$expw_row->$value.' '.$mrow->marks * $expw_row->$value / 100 .'</br>';
												  //}

												if($expw_row->$value > 0){ if($mark > 70){${"aco$in"}=3;}else if($mark > 58){${"aco$in"}=2;}else if($mark > 50){${"aco$in"}=1;} else {${"aco$in"}=0;} }
												$in++;
											}
											$table.='<td style="display: none;" class="noExl" name="mark['.$row->register_no.']" id="mark['.$row->register_no.']"  value="'.$mrow->marks.'">'.$mrow->marks.'</td>';
										}
									}


                         if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                         {
                            $table.='<td></td>';

                          $i=1;
                          foreach($co_array as $value)
                          {
                             if($expw_row->$value > 0){
                              $table.='<td name="attCO'.$i.'['.$row->register_no.']" id="attCO'.$i.'['.$row->register_no.']" style="background-color:#F7FFF2">'.round(${"aco$i"}).'</td>';
                              array_push($attarray,array('aco'.$i=>${"aco$i"}));
                             }else{
                               $table.='<td name="attCO'.$i.'['.$row->register_no.']" id="attCO'.$i.'['.$row->register_no.']" style="background-color:#F7FFF2"></td>';
                             }
                              $i++;
                          }

                         }else{
                            $table.='</tr>';
                          }

								//}
                            }
                       }
	        $i=1;
           foreach($co_array as $value)
           {
             ${"count$i"}=count(${"emark$i"});
             ${"targetp$i"}=0;
             ${"att$i"}=0;
             ${"att_count$i"}=0;
               $i++;
           }
           $i=1;
		   //var_dump($emark1);
           foreach($co_array as $value)
           {
			    // if($subject=='UIT2311'){
				//   var_dump(${"emark$i"}).'</br>';
			 //  }
			   //echo 'co - '.$value.'<br> ';
             foreach(${"emark$i"} as $value) {

				 // echo 'm - '.$value.'<br> ';
                 if($value>=($cattarget/10)){${"att_count$i"}=${"att_count$i"}+1;}
             }



               if(${"count$i"}>0) ${"targetp$i"} = ${"att_count$i"} * 100 / ${"count$i"};

               if( ${"targetp$i"} > 79.99){ ${"att$i"} = 3; } else if( ${"targetp$i"} > 69.99){ ${"att$i"}=2; } else if( ${"targetp$i"} > 59.99){${"att$i"}=1;}else{${"att$i"}=0;}

				    // echo $cattarget.' a- '.${"att_count$i"}.' c- '.${"count$i"}.' t- '.${"targetp$i"}.' at- '.${"att$i"}.'</br>';
             $i++;
           }

		    $i=1;
           foreach($co_array as $value)
           {


               if(${"count$i"}>0){
                   $this->session->set_userdata('LAB_e'.$i,${"att$i"});
                   $this->session->set_userdata('labew'.$i,$externalw);
               }else{

                 $this->session->set_userdata('LAB_e'.$i,'0');
                 $this->session->set_userdata('labew'.$i,'0');
               }

               $i++;
           }


                     $table.='<td  class="d-none noExl" style="display: none;" id="totstrength" name="totstrength" value="'.$sno.'" hidden>'.$sno.'</td> ';


                }

                $td1= $td2=$td3='';
                            $in=1;
                            foreach($co_array as $value)
                            {

                                $td1.='<td>'.$cattarget.'</td>';$td2.='<td name="targetp'.$in.'" id="targetp'.$in.'">'.round(${"targetp$in"}).'</td>';$td3.='<td name="att'.$in.'" id="att'.$in.'">'.${"att$in"}.'</td>';
                                $in++;
                            }


                            if($regulation >= 2021 ) {
                                        if($this->session->userdata('student_branch')==1000)
                                        {
                                            $colspan=5;
                                        }else{
                                            $colspan=4;
                                        }
                            }



                if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                {
                        $table.='<tr> <td ></td></tr>'  ;
                        $table.='<tr>
                                      <td   class="cell-green" colspan="'.$colspan.'"> Target</td>
                                      '.$td1.'

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="'.$colspan.'"> % of students more than Target</td>
                                      '.$td2.'

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="'.$colspan.'">Attainment</td>
                                      '.$td3.'
                                  </tr>';

                            $table.='</tr>';
                }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                {
                   //var_dump($attarray);
                  $td6='';
                  $cnt = count($co_array)+1;

                     $i=1;
                        foreach($co_array as $value)
                        {
                            if(array_sum(array_column($attarray,'aco'.$i))  > 0)
                            {
                                $td6.='<td  name="att'.$i.'"  class="esemlab_attainment"  id="att'.$i.'">'.round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2).'</td>';
                                $this->session->set_userdata('LAB_e'.$i,round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2));
                                $this->session->set_userdata('labew'.$i,$internalw);
                            }else{
                            $td6.='<td  name="att'.$i.'" class="esemlab_attainment" id="att'.$i.'" ></td>';$this->session->set_userdata('LAB_e'.$i,'0',2);
                            $this->session->set_userdata('labew'.$i,'0');
                            }

                            $i++;
                        }

                       $colspan = $colspan +6;
                       $table.='<tr colspan="18"></tr>

                                <tr>
                                    <td  class="cell-blue" colspan="'.$colspan.'"> Average Attainment</td>
                                    '.$td6.'
                                </tr>';
                        $table.='</tr>';
                }

                $cnt =$cnt +  4+ count($co_array);
                $table.='<tr><td colspan="'.$cnt.'"><button type="button" class="btn btn-success" name="calc_attainment" id="calc_attainment">Calculate Attainment</button></td></tr>';


               $table.='<tr style="display: none;" colspan="18"><td></td></tr>
                                <td style="display: none;" colspan="3"><b>Prepared By : </b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>Approved By : </b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="3"></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"></td>
                         </tr>

                        <tr>
                                <td style="display: none;" colspan="3"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>'.$hod.'</b></td>
                         </tr>
                        <tr>
                                <td style="display: none;" colspan="3"><b>(Course Incharge)</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>HoD,'.$dept.'</b></td>
                         </tr>';

              // var_dump($qno);
                        $table.='</tr>';
                        //$table.='<tr> <td ></td></tr>'  ;

                        $branchinfo=$this->GMS->get_branch_info($branch);
                        $session=date('F Y', strtotime($cycle));
                        $table.='<tfoot>
                         <tr>
                         <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportlabexternalreport">Export External Lab Report To Excel</button>
                         </td></tr>
                        </tfoot>';
                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
        }
    }

        //-------below function is to calculate attainment based on assignment
        public function copo_assignment_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$wco11,$wco12,$wco13,$wco14,$wco15,$wco16,$wco17,$wco18,$wco21,$wco22,$wco23,$wco24,$wco25,$wco26,$wco27,$wco28,$internalw,$co_array)
          {
        $colspan=0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $subinfo=$this->GMS->get_subject_info($subject);
        $staffid=$this->session->userdata('subject_staffid');
        if($this->session->userdata('student_branch')==1000)
        {

          //  $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
          if($section==NULL || $section=='' || $section=='all'){
               $data = array('subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }else{
              $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }


        }else{
            if($section==NULL || $section=='' || $section=='all'){
                        $data = array( 'subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                        $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }

        }
         //var_dump($data);
       $special=0;
       $res['result']=false;
        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($data);
        $this->db->order_by('markid');
        $queryn=$this->db->get();

        if($this->session->userdata('student_branch')==1000 && $this->session->userdata('student_branch') !=$branch){

                if($section==NULL || $section=='' || $section=='all'){
                     $data = array('b.subject_code'=>$subject,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }else{
                       $data = array('b.subject_code'=>$subject,'a.section'=>$section,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }

                        $this->db->select('distinct(a.register_no),a.name,a.regulation');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where($data);
                        $this->db->where('a.status <>','discontinued');
                        $this->db->order_by('a.register_no');
                        $query_student=$this->db->get();

                       $special=1;



        }
  //echo $this->db->last_query();
    // exit();

         if($special==0){
        $rown = $queryn->row();
        $markid = $rown->markid;
        $program=$branch;
        $res=$this->SM->get_sublink_info($program,$section, $markid, $staffid,$cycle);
        $regulation=$res['regulation'];
        $subcode=$res['subject_code'];
        $ssection=$res['section'];
        $ksection=$res['ksection'];
        $sem=$res['semester'];
        $batch=$res['batch'];
        $regno=$res['regno'];
        $cat_data=$res['mark_data'];
        $sat_data=$res['mark_data'];
        $tab1=$res['tab1'];
        $tab2=$res['tab2'];

        $query_student=$res['query'];
        }else{
            $res['result']==true;
            $subcode=$subject;
        }

       // var_dump($res);

      // var_dump($query_student);
      //exit();
      if ($res['result']==true || $query_student->num_rows() > 0) {
            $table='';

              if($subjecttype =='theory'){
                $noofassg=2;
                $sno=1;
                     $tr1=$tr2=$tr3='';
                    $tr1.='<tr>
                          <td  class="cell-29" rowspan="3">Sl.No.</td>
                          <td  class="cell-29" rowspan="3">Register No</td>
                          <td  class="cell-29" colspan="1" >Student Name</td>';

                          $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Assignment 1</td>';
                          $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Assignment 2</td>';
                          $colspan=2 * count($co_array) + 3; // 2 cats and plus 3 for  initial 3 cells (Sl.No.,Register No,Student Name)


                          $tr1.='<td  class="cell-29"  colspan="'.count($co_array).'">Mapping of CO and Assignment Marks</td>';
                          $colspan=$colspan + count($co_array) + 1 ;

                          $tr1.='<td colspan="1"></td>';
                          $tr1.='<td  class="cell-29" rowspan=2 colspan="'.count($co_array).'">Attainment</td>';

                        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                       {

                         $tr1.='<td colspan="1"></td>'; //one column empty cell after Mapping of CO and CAT Marks
                         $tr1.='<td  class="cell-29"  rowspan=2 colspan="'.count($co_array).'"> Individual Attainment</td>';
                         $colspan=$colspan + count($co_array) + 1 ;// 2 for two empty cell
                       }

                        $tr1.='</tr>';
                        $tr2.='<tr>
                              <td  class="cell-29" colspan="1" >Course Outcome</td>';
                              $td1=$td2=$td3=$td4=$td5='';
                              foreach($co_array as $co)
                              {
                                $td1.= '<td  class="cell-51" >'.$co.'</td>';//ASS1
                                $td2.= '<td  class="cell-39" >'.$co.'</td>';//ASS2
                                $td3.= '<td  class="cell-45" >'.$co.'</td>';//Mapping of Assignment marks
                                 $td4.= '<td  class="cell-9" >'.$co.'</td>';//Attainment
                                if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                {
                                $td5.= '<td  class="cell-15" >'.$co.'</td>';// individual Attainment
                                }
                              }

                                $tr2.=$td1.$td2.$td3;

                            $tr2.='</tr>';
                               $tr3.='<tr>
                              <td  class="cell-29" colspan="1" >(Max marks)</td>';

                              $i=1;
                              foreach($co_array as $value)
                              {
                                  ${"totalco$i"}=0;
                                  $i++;
                              }

                              $i=1;
                              foreach($co_array as $value)
                              {
                                  if(${"wco1$i"}>0){${"totalco$i"} = ${"totalco$i"} + (10*${"wco1$i"})/100; $tr3.='<td class="cell-51">'.((10*${"wco1$i"})/100).'</td>';}else { $tr3.='<td class="cell-51"></td>';}
                                  $i++;
                              }
                              $i=1;
                              foreach($co_array as $value)
                              {
                                  if(${"wco2$i"}>0){${"totalco$i"} = ${"totalco$i"} + (10*${"wco2$i"})/100; $tr3.='<td class="cell-39">'.((10*${"wco2$i"})/100).'</td>';}else { $tr3.='<td class="cell-39"></td>';}
                                  $i++;
                              }


                               $i=1;
                              foreach($co_array as $value)
                              {
                                  if(${"totalco$i"} > 0){$tr3.='<td class="cell-45">'.${"totalco$i"}.'</td>';}else { $tr3.='<td class="cell-45"></td>';}
                                  $i++;
                              }
                               $tr3.= '<td></td>'.$td4;
                               if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                               {
                                 $tr3.= '<td></td>'.$td5;
                               }
                               //$tr3.= '<td></td>';

                             $tr3.='</tr>';


              }else{//all tcpc_cat1


                  $noofassg=1;
                  $sno=1;
                       $tr1=$tr2=$tr3='';
                      $tr1.='<tr>
                            <td  class="cell-29" rowspan="3">Sl.No.</td>
                            <td  class="cell-29" rowspan="3">Register No</td>
                            <td  class="cell-29" colspan="1" >Student Name</td>';

                            $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Assignment 1</td>';
                            $colspan=count($co_array) + 3; // 2 cats and plus 3 for  initial 3 cells (Sl.No.,Register No,Student Name)

                            $tr1.='<td  class="cell-29"  colspan="'.count($co_array).'">Mapping of CO and Assignment Marks</td>';
                            $colspan=$colspan + count($co_array) + 1 ;

                            $tr1.='<td colspan="1"></td>';
                            $tr1.='<td  class="cell-29" rowspan=2 colspan="'.count($co_array).'">Attainment</td>';

                          if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                         {

                           $tr1.='<td colspan="1"></td>'; //one column empty cell after Mapping of CO and CAT Marks
                           $tr1.='<td  class="cell-29"  rowspan=2 colspan="'.count($co_array).'"> Individual Attainment</td>';
                           $colspan=$colspan + count($co_array) + 1 ;// 2 for two empty cell
                         }

                          $tr1.='</tr>';
                          $tr2.='<tr>
                                <td  class="cell-29" colspan="1" >Course Outcome</td>';
                                $td1=$td2=$td3=$td4=$td5='';
                                foreach($co_array as $co)
                                {
                                  $td1.= '<td  class="cell-51" >'.$co.'</td>';//ASS1
                                  $td3.= '<td  class="cell-45" >'.$co.'</td>';//Mapping of Assignment marks
                                   $td4.= '<td  class="cell-9" >'.$co.'</td>';//Attainment
                                  if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                  {
                                  $td5.= '<td  class="cell-15" >'.$co.'</td>';// individual Attainment
                                  }
                                }

                                  $tr2.=$td1.$td2.$td3;

                              $tr2.='</tr>';
                                 $tr3.='<tr>
                                <td  class="cell-29" colspan="1" >(Max marks)</td>';

                                $i=1;
                                foreach($co_array as $value)
                                {
                                    ${"totalco$i"}=0;
                                    $i++;
                                }

                                $i=1;
                                foreach($co_array as $value)
                                {
                                    if(${"wco1$i"}>0){${"totalco$i"} = ${"totalco$i"} + (10*${"wco1$i"})/100; $tr3.='<td class="cell-51">'.((10*${"wco1$i"})/100).'</td>';}else { $tr3.='<td class="cell-51"></td>';}
                                    $i++;
                                }

                                 $i=1;
                                foreach($co_array as $value)
                                {
                                    if(${"totalco$i"} > 0){$tr3.='<td class="cell-45">'.${"totalco$i"}.'</td>';}else { $tr3.='<td class="cell-45"></td>';}
                                    $i++;
                                }
                                 $tr3.= '<td></td>'.$td4;
                                 if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                 {
                                   $tr3.= '<td></td>'.$td5;
                                 }

                               $tr3.='</tr>';


              }


              $str='';
              $student_count=$query_student->num_rows();
              $attarray  = array();
                $i=1;
                foreach($co_array as $value)
                {
                  ${"ass1co$i"}=array();
                  ${"ass2co$i"}=array();
                  ${"amark$i"}=array();


                  $i++;
                }
              foreach ($query_student->result() as $row)
              {
                $i=1;

                $str.='<tr>';
                $str.='<td  class="text-center">'.$sno++.'</td>';
                $str.='<td  class="text-center">'.$row->register_no.'</td>';
                $str.='<td  class="text-left">'.$row->name.'</td>';

                $i=1;
                foreach($co_array as $value)
                {
                    ${"assco$i"}=0;
                    ${"attainment_count_co$i"}=0;
                    ${"attainment_sum_co$i"}=0;
                    ${"attainment_mark_co$i"}=0;
                    ${"aco$i"}=0;
                    $i++;
                }
                for ($assg=1;$assg <=$noofassg; $assg++)
                {
                             $m1=$mark=0;

                             if($special==1){
                               $stud_data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'assignment' => $assg,'cycle'=>$cycle);
                            }else{
                               $stud_data = array('register_no' => $row->register_no,'markid' => $markid,'staffid' => $staffid,'subject_code'=>$subcode,'assignment' => $assg,'cycle'=>$cycle);
                            }


                                      $this->db->select('*');
                                      $this->db->where($stud_data);
                                      $this->db->order_by('register_no');
                                      $sql=$this->db->get('assignment_marks');
                                     // if($row->register_no==3122243002058){
                                       // echo $this->db->last_query();
                                    //  }

                                      if ($sql->num_rows() ==1) {
                                          $mrow=$sql->row();
                                          substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;

                                          $m1=$mark*10/100;



                                          if ($assg==1) {
                                            $cell='background-color: #fdf4e2';


                                                  $i=1;
                                                  foreach($co_array as $value)
                                                  {
                                                   // if(($m1 * $wco11/100)+($m1 * $wco12/100)+($m1 * $wco13/100)+($m1 * $wco14/100)+($m1 * $wco15/100)+($m1 * $wco16/100) +($m1 * $wco17/100)+($m1 * $wco18/100))
                                                   // {
                                                      //if($row->register_no==3122226001015){
                                                      //  echo $this->db->last_query();
                                                    // echo ($m1 * $wco11/100)+($m1 * $wco12/100)+($m1 * $wco13/100)+($m1 * $wco14/100)+($m1 * $wco15/100)+($m1 * $wco16/100) +($m1 * $wco17/100)+($m1 * $wco18/100).' '.$value.' '.${"wco1$i"}.' '.${"assco$i"};
                                                  //   }

                                                      if(${"wco1$i"} > 0){ ${"assco$i"}=${"assco$i"} +($m1 * ${"wco1$i"}/100);  ${"attainment_count_co$i"} =${"attainment_count_co$i"}+1;${"attainment_sum_co$i"}   =${"attainment_sum_co$i"}+(($m1 * ${"wco1$i"}/100) / ((10*${"wco1$i"})/100)) ; $str.='<td style="'.$cell.'">'.round($m1 * ${"wco1$i"}/100,2).'</td>';}else {$str.='<td  style="'.$cell.'"></td>';}
                                                        $i++;
                                                  //}
                                              }
                                          }
                                          else if ($assg==2) {
                                             // if(($m1 * $wco21/100)+($m1 * $wco22/100)+($m1 * $wco23/100)+($m1 * $wco24/100)+($m1 * $wco25/100)+($m1 * $wco26/100) +($m1 * $wco17/100)+($m1 * $wco18/100))
                                             // {
                                                      $i=1;
                                                      foreach($co_array as $value)
                                                      {
                                                          if(${"wco2$i"} > 0){${"assco$i"}=${"assco$i"} +($m1 * ${"wco2$i"}/100);${"attainment_count_co$i"}=${"attainment_count_co$i"}+1;${"attainment_sum_co$i"} =${"attainment_sum_co$i"}+(($m1 * ${"wco2$i"}/100) / ((10*${"wco2$i"})/100)) ; $str.='<td style="'.$cell.'">'.round($m1 * ${"wco2$i"}/100,2).'</td>';}else {$str.='<td  style="'.$cell.'"></td>';}

                                                          $i++;
                                                      }
                                             // }
                                          }
                                      }else{ //no marks exist
                                         $str.='<td  style="'.$cell.'">ko</td>';
                                      }

   } //noofasg loop end

   $i=1;
  foreach($co_array as $value)
  {

    if(${"assco$i"}>0){  $str.='<td style="'.$cell.'">'.${"assco$i"}.'</td>';} else { $str.='<td  style="'.$cell.'"></td>';};
    $i++;
  }
$str.='<td></td>';
    $i=1;
   foreach($co_array as $value)
   {
     if(${"attainment_count_co$i"}>0) ${"attainment_mark_co$i"}= round(${"attainment_sum_co$i"}/${"attainment_count_co$i"}*10,2);
     $i++;
   }

   $i=1;
   foreach($co_array as $value)
   {
       if(${"attainment_mark_co$i"} > 0){
         $str.='<td style="'.$cell.'">'.${"attainment_mark_co$i"}.'</td>';

         array_push(${"amark$i"},${"attainment_mark_co$i"});
                  //  $fg=${"attainment_mark_co$i"}*10;
                    // echo  $row->register_no.' '.$value.' '.$fg.'</br>';
        if((${"attainment_mark_co$i"}*10) > 70){ ${"aco$i"}=3; }else if((${"attainment_mark_co$i"}*10) > 58){ ${"aco$i"}=2;}else if((${"attainment_mark_co$i"}*10) > 50){ ${"aco$i"}=1;}

       }else {
         $str.='<td  style="'.$cell.'"></td>';
         }
       $i++;
   }


   if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
   {
      $str.='<td></td>';

    $i=1;
    foreach($co_array as $value)
    {
        if(${"attainment_count_co$i"}>0)  $str.='<td style="background-color:#e9eeff;">'.${"aco$i"}.'</td>'; else $str.='<td style="background-color:#e9eeff;"></td>';

          array_push($attarray,array('aco'.$i=>${"aco$i"}));
        $i++;
    }
    $str.='</tr>';
   }else{
     $str.='</tr>';
  }

  $td1= $td2=$td3='';

              $i=1;
              foreach($co_array as $value)
              {
                ${"asscount$i"}=count(${"amark$i"});
                ${"targetp$i"}=0;
                ${"att$i"}=0;
                ${"att_count$i"}=0;
                  $i++;
              }
              $i=1;
              foreach($co_array as $value)
              {
                foreach(${"amark$i"} as $value) {
                    if($value>=($cattarget/10)){${"att_count$i"}=${"att_count$i"}+1;}
                }

                  if(${"asscount$i"}>0) ${"targetp$i"} = ${"att_count$i"} * 100 / ${"asscount$i"};

                  if( ${"targetp$i"} > 79.99){ ${"att$i"} = 3; } else if( ${"targetp$i"} > 69.99){ ${"att$i"}=2; } else if( ${"targetp$i"} > 59.99){${"att$i"}=1;}

                $i++;
              }

                                          $i=1;
                                          foreach($co_array as $value)
                                          {
                                              if(${"asscount$i"}>0){$td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$i"}).'</td>';$td3.='<td>'.${"att$i"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}

                                              if(${"asscount$i"}>0){
                                                  $this->session->set_userdata('A'.$i,${"att$i"});
                                                  $this->session->set_userdata('assw'.$i,$internalw);
                                              }else{$this->session->set_userdata('A'.$i,'0',2);$this->session->set_userdata('assw'.$i,'0');}

                                              $i++;
                                          }



                            $table = '<table>
                                <thead class="cthead">
                                <tr><td style="display: none;"  colspan='.$colspan.'><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                                <tr><td style="display: none;" colspan='.$colspan.'> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                                <tr><td style="display: none;" colspan='.$colspan.'> <b>Department of '.$dept.'  </b></td></tr>
                                <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                                <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                                <tr><td style="display: none;" colspan='.$colspan.'> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                                <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>
                                <tr>
                                        <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                        <td style="display: none;"  colspan="10"></td>
                                        <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                                </tr>
                                <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>';
                                 $table .=$tr1;
                                 $table .=$tr2;
                                 $table .=$tr3;

                                $table .='</thead>';
                            $table .= '<tbody>';


              $table .=$str;

                $cp=$colspan;
              if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.'){

                      $table.='<tr> <td   class="cell-green" colspan="'.$cp.'">Target</td>'.$td1.'</tr>
                                <tr><td  class="cell-green" colspan="'.$cp.'"> % of students more than Target</td>'.$td2.'</tr>
                                <tr><td  class="cell-green" colspan="'.$cp.'">Attainment</td>'.$td3.'</tr>';

              }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
              {
                $td6='';

                  $i=1;
                  foreach($co_array as $value)
                  {
                      if(array_sum(array_column($attarray,'aco'.$i))  > 0)
                      {
                          $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2).'</td>';
                              $this->session->set_userdata('A'.$i,round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2));
                              $this->session->set_userdata('assw'.$i,$internalw);


                      }else{
                        $td6.='<td></td>';
                        $this->session->set_userdata('A'.$i,0);
                        $this->session->set_userdata('assw'.$i,0);
                      }

                      $i++;
                  }


                     $table.='<tr>
                                  <td  class="cell-blue" colspan="'.$cp.'"> Average Attainment</td>
                                  '.$td6.'
                              </tr>';
                      $table.='</tr>';
              }

              $c1=3;

              $c3=count($co_array);
               $c2=$colspan-$c1+$c3;

              $table.='<tr colspan="'.$colspan.'"><td></td></tr>
                               <td style="display: none;" colspan="'.$c1.'"><b>Prepared By : </b></td>
                               <td style="display: none;" colspan="'.$c2.'"></td>
                               <td style="display: none;" colspan="'.$c3.'"><b>Approved By : </b></td>
                        </tr>
                        <tr>
                               <td style="display: none;" colspan="'.$c1.'"></td>
                               <td style="display: none;" colspan="'.$c2.'"></td>
                               <td style="display: none;" colspan="'.$c3.'"></td>
                        </tr>

                       <tr>
                               <td style="display: none;" colspan="'.$c1.'"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                               <td style="display: none;" colspan="'.$c2.'"></td>
                               <td style="display: none;" colspan="'.$c2.'"><b>'.$hod.'</b></td>
                        </tr>
                       <tr>
                               <td style="display: none;" colspan="'.$c1.'"><b>(Course Incharge)</b></td>
                               <td style="display: none;" colspan="'.$c2.'"></td>
                               <td style="display: none;" colspan="'.$c3.'"><b>HoD,'.$dept.'</b></td>
                        </tr>';

             // var_dump($qno);
                       $table.='</tr>';
                       $table.='<tr> <td ></td></tr>'  ;

                       $branchinfo=$this->GMS->get_branch_info($branch);
                       $session=date('F Y', strtotime($cycle));
                       $table.='<tfoot>
                        <tr>
                        <td colspan="'.$colspan.'"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportASSreport">Export Assignment Report to Excel</button>
                        </td></tr>
                       </tfoot>';

                 $table .= '</tbody></table>';

              } //$res['result']==true end
              return array('result'=>true,'table'=>$table,'msg'=>'Successfully Processed!');

          }else{
            return array('result'=>false,'table'=>'','msg'=>'');
          }

          }


    //-------below function is to calculate extrenal attainment for TCPC LAB component
    public function copo_ese_tcpclab_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$internalw,$externalw,$expcount,$co_array,$cattarget)
    {
        $colspan=0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $subinfo=$this->GMS->get_subject_info($subject);
        $staffid=$this->session->userdata('subject_staffid');
        if($this->session->userdata('student_branch')==1000)
        {

          //  $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
          if($section==NULL || $section=='' || $section=='all'){
               $data = array('subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }else{
              $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }


        }else{
            if($section==NULL || $section=='' || $section=='all'){
                        $data = array( 'subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                        $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }

        }
         //var_dump($data);
       $special=0;
       $res['result']=false;
        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($data);
        $this->db->order_by('markid');
        $queryn=$this->db->get();

        if($this->session->userdata('student_branch')==1000 && $this->session->userdata('student_branch') !=$branch){

                if($section==NULL || $section=='' || $section=='all'){
                     $data = array('b.subject_code'=>$subject,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }else{
                       $data = array('b.subject_code'=>$subject,'a.section'=>$section,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }

                        $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section_I');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where($data);
                        $this->db->where('a.status <>','discontinued');
                        $this->db->order_by('a.register_no');
                        $query_student=$this->db->get();

                       $special=1;



        }
  //echo $this->db->last_query();
    // exit();

         if($special==0){
        $rown = $queryn->row();
        $markid = $rown->markid;
        $program=$branch;
        $res=$this->SM->get_sublink_info($program,$section, $markid, $staffid,$cycle);
        $regulation=$res['regulation'];
        $subcode=$res['subject_code'];
        $ssection=$res['section'];
        $ksection=$res['ksection'];
        $sem=$res['semester'];
        $batch=$res['batch'];
        $regno=$res['regno'];
        $cat_data=$res['mark_data'];
        $sat_data=$res['mark_data'];
        $tab1=$res['tab1'];
        $tab2=$res['tab2'];

        $query_student=$res['query'];
        }else{
            $res['result']==true;
            $subcode=$subject;
        }

       // var_dump($res);

      // var_dump($query_student);
      //exit();


        $table='';
        $at='';
        $ad='';
        $t='';
        $tl='';
        $Exp='';
         $cnt=0;

 if ($res['result']==true || $query_student->num_rows() > 0) {
                $sno=1;
                $catarr=array();

                $sno=1;

                            $t1=0;
                                $t2=0;
                                $t3=0;
                                $t4=0;
                                $t5=0;
                                $t6=0;
                                $t7=0;
                                $t8=0;



                        $td='';
						if($cycle < '2024-11-01')
						{

                            $Exp.='<option value="exp_op" selected>----</option>';
                            for($i=1;$i<=$expcount;$i++)
                            {
                              $Exp.='<option value="exp'.$i.'">EXP-'.$i.'</option>';
                            }
                            $Exp.='<option value="ab">AB</option>
                                  <option value="w">W</option>';
						}

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-51" rowspan="3">CO'.$ind.'</td>';
                                        $ind++;
                            }

                            /*foreach($co_array as $value)
                            {

                            $s=100/(count($co_array));
                            $td.=       '<td  class="cell-51" >'.$s.'</td>';
                            } */


                        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                        {
                                    $at.=       '<td></td>
                                                <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Indiviudal Attainment</td>';

                                    $ad.=       '<td></td>';
                                    $ind=1;
                                    foreach($co_array as $value)
                                    {
                                    $ad.=       '<td  class="cell-5" >CO'.$ind.'</td>';
                                                $ind++;
                                    }
                        }

                        if($regulation >= 2021)
                        {

                            $table = '<table>
                            <thead class="cthead">
                            <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr><th style="font-size:25px;background-color: #B89E3E;" colspan="18">Attainment Calculation for End Semester Practical Exam</th></tr>';
                            if($cycle < '2024-11-01')
                            {
                            $table .='<tr><th style="color:red;font-size:25px;background-color: #FFFFFF;" colspan="18">"Please choose the experiment given to the student during the end semester exam"</td></tr>';
                          }
                            $table .='<tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>';

                                if($this->session->userdata('student_branch')==1000)
								{
								   $table .='<td  class="cell-29" rowspan="3">Section</td>';
								}

                                 $table .='<td  class="cell-29" rowspan="3">Experiment</td>
                                '.$t.'
                                '.$at.'
                                <!-- <td></td>
                                <td  class="cell-45" colspan="'.count($co_array).'">Attainment</td>   -->
                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'" >Assessment  Test</td>

                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                            '.$ad.'



                            </tr>
                            </thead>';
                        $table .= '<tbody>';

                        }



                $tdx = '';

                $amark1  = array();
                $amark2  = array();
                $amark3 = array();
                $amark4  = array();
                $amark5  = array();
                $amark6  = array();
                $amark7  = array();
                $amark8  = array();
                $i=1;
                foreach($co_array as $value)
                {
                  ${"emark$i"}=array();
                  $i++;
                }

                $attarray  = array();

                 foreach ($query_student->result() as $row)

                {

                    $s1=0;
                    $s2=0;
                    $s3=0;
                    $s4=0;
                    $s5=0;
                    $s6=0;
                    $s7=0;
                    $s8=0;

                    $n1=$n2=$n3=$n4=$n5=$n6=$n7=$n8=0;
                    $c1=$c2=$c3=$c4=$c5=$c6=$c7=$c8=0;


                       $A1=0;
                       $qno =array();

                       if($special==1){
                               $data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
                            }else{
                               $data = array('register_no' => $row->register_no,'markid' => $markid,'staffid' => $staffid,'subject_code'=>$subcode,'cycle'=>$cycle);
                            }
                        //  var_dump($data);
                        $mark='';

                        $this->db->select('*');
                        $this->db->where($data);
                        $this->db->order_by('register_no');
                        $sql=$this->db->get('endsem_tcpc_lab_marks');
                       // if($subcode=='UCY3186'){
							//echo $this->db->last_query();
						//}
                            if ($sql->num_rows() > 0) {
                                $mrow=$sql->row();
                                if($mrow->marks !='' && $mrow->marks !=NULL){
                                    substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;
                                }

                                $table.='<tr>';
                                $table.='<td class="text-center">'.$sno++.'</td>';
                                $table.='<td  class="text-center">'.$row->register_no.'</td>';
                                $table.='<td  class="text-left">'.$row->name.'</td>';
								if($this->session->userdata('student_branch')==1000)
								{
                                   $table.='<td  class="text-center">'.$row->section_I.'</td>';
								}

								if($cycle < '2024-11-01')
								{

									$cell='background-color: #fdf4e2';

									$table.='<td class="noExl"><select class="form-control input-sm experiment" style="padding:0px;width:80px;" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">'.$Exp.'</select></td>';

									$table.='<td style="display: none;" id="exp_selected['.$row->register_no.']" name="exp_selected['.$row->register_no.']"></td>';

									$cell='background-color: #fdf4e2';

									$in=1;
									foreach($co_array as $value)
									{

										$table.='<td name="CO'.$in.'['.$row->register_no.']" id="CO'.$in.'['.$row->register_no.']" style="'.$cell.'"></td>';
										$in++;
									}

									$table.='<td style="display: none;" class="noExl" name="mark['.$row->register_no.']" id="mark['.$row->register_no.']"  value="'.$mark.'">'.$mrow->marks.'</td>';
								}else{


									if($mrow->marks == 'AB')
									{
                                       $this->copo_save_experiment($cycle,$subject,$row->register_no,'ab');
										 $cell='background-color: #fdf4e2;';
										 $table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">AB</td>';
										 $i=1;
										 foreach($co_array as $value) { $c=strtolower($value);  $table.='<td style="'.$cell.'">-</td>'; array_push(${"emark$i"},'ab');    $i++; }
									}else {
                                          $this->copo_save_experiment($cycle,$subject,$row->register_no,'exp'.$mrow->experiment);
										$cell='background-color: #fdf4e2';
										$table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">'.$mrow->experiment.'</td>';
                                        if($special==1){
                                             $dataexp = array('staffid'=>$staffid,'subcode' => $subject,'sem'=> $sem,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
										}else{
                                          $dataexp = array('staffid'=>$staffid,'subcode' => $subject,'program' => $branch,'sem'=> $sem,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
										}

										$this->db->select('*');
										$this->db->where($dataexp);
										$sqlexpw=$this->db->get('copo_weightage');
										//if($subcode=='UCY3186'){
							//echo $this->db->last_query();
						//}
										if ($sqlexpw->num_rows() >=1) {
											$expw_row=$sqlexpw->row();

											$cell='background-color: #fdf4e2';
											$in=1;
											foreach($co_array as $value)
											{

												$table.='<td name="CO'.$in.'['.$row->register_no.']" id="CO'.$in.'['.$row->register_no.']" style="'.$cell.'"> '.($mrow->marks * $expw_row->$value / 100 ).'</td>';

												array_push(${"emark$in"},($mrow->marks * $expw_row->$value / 100 ));

												if($expw_row->$value > 0){ if($mark > 70){${"aco$in"}=3;}else if($mark > 58){${"aco$in"}=2;}else if($mark > 50){${"aco$in"}=1;} else {${"aco$in"}=0;} }
												$in++;
											}
											$table.='<td style="display: none;" class="noExl" name="mark['.$row->register_no.']" id="mark['.$row->register_no.']"  value="'.$mrow->marks.'">'.$mrow->marks.'</td>';
										}
									}
								}
                            }


                       $table.='<td  class="d-none noExl" style="display: none;" id="totstrength" name="totstrength" value="'.$sno.'" hidden>'.$sno.'</td> ';


                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                    {
                        $table.='<td></td>';

                        $in=1;
                        foreach($co_array as $value)
                        {
                            $table.='<td name="attCO'.$in.'['.$row->register_no.']" id="attCO'.$in.'['.$row->register_no.']" style="background-color:#F7FFF2"></td>';
                            $in++;
                        }
                    }


                }

                $td1= $td2=$td3='';
                $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
                $m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=0;
                $targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;




                            $in=1;
                            foreach($co_array as $value)
                            {
                                $td1.='<td>'.$cattarget.'</td>';$td2.='<td name="targetp'.$in.'" id="targetp'.$in.'"></td>';$td3.='<td name="att'.$in.'" id="att'.$in.'"></td>';
                                $in++;
                            }

                                if($regulation >= 2021 ) {
                                         if($this->session->userdata('student_branch')==1000)
                                         {
                                             $colspan=5;
                                         }else{
                                             $colspan=4;
                                         }
                                }



                if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                {
                        $table.='<tr> <td ></td></tr>'  ;
                        $table.='<tr>
                                      <td   class="cell-green" colspan="'.$colspan.'"> Target</td>
                                      '.$td1.'

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="'.$colspan.'"> % of students more than Target</td>
                                      '.$td2.'

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="'.$colspan.'">Attainment</td>
                                      '.$td3.'
                                  </tr>';

                            $table.='</tr>';
                }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                {
                  $td6='';
                    $cnt = count($co_array)+1;
                    $in=1;
                    foreach($co_array as $value)
                    {
                        $td6.='<td name="att'.$in.'" id="att'.$in.'"></td>';
                        $in++;
                    }



                       $colspan = $colspan +6;
                       $table.='<tr colspan="18"><td></td></tr>

                                <tr>
                                    <td  class="cell-blue" colspan="'.$colspan.'"> Average Attainment</td>
                                    '.$td6.'
                                </tr>';
                        $table.='</tr>';
                }

                $cnt =$cnt +  4+ count($co_array);
                $table.='<tr><td colspan="'.$cnt.'"><button type="button" class="btn btn-success" name="calc_attainment" id="calc_attainment">Calculate Attainment</button></td></tr>';


               $table.='<tr style="display: none;" colspan="18"><td></td></tr>
                                <td style="display: none;" colspan="3"><b>Prepared By : </b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>Approved By : </b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="3"></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"></td>
                         </tr>

                        <tr>
                                <td style="display: none;" colspan="3"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>'.$hod.'</b></td>
                         </tr>
                        <tr>
                                <td style="display: none;" colspan="3"><b>(Course Incharge)</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>HoD,'.$dept.'</b></td>
                         </tr>';

              // var_dump($qno);
                        $table.='</tr>';
                        //$table.='<tr> <td ></td></tr>'  ;

                        $branchinfo=$this->GMS->get_branch_info($branch);
                        $session=date('F Y', strtotime($cycle));
                        $table.='<tfoot>
                         <tr>
                         <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportlabexternalreport">Export TCPC Lab Report To Excel</button>
                         </td></tr>
                        </tfoot>';
                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
        }


    }

    //-------below function is to calculate internal assesment attainment based on lab component for tcpc subject
    public function copo_catII_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$internalw,$co_array,$cIIco1,$cIIco2,$cIIco3,$cIIco4,$cIIco5,$cIIco6,$cIIco7,$cIIco8)
    {
        $colspan=0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $subinfo=$this->GMS->get_subject_info($subject);
        $staffid=$this->session->userdata('subject_staffid');
        if($this->session->userdata('student_branch')==1000)
        {

          //  $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
          if($section==NULL || $section=='' || $section=='all'){
               $data = array('subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }else{
              $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);

          }


        }else{
            if($section==NULL || $section=='' || $section=='all'){
                        $data = array( 'subcode'=>$subject,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                        $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $this->session->userdata('subject_staffid'),'program'=>$this->session->userdata('student_branch'),'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }

        }
         //var_dump($data);
       $special=0;
       $res['result']=false;
        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($data);
        $this->db->order_by('markid');
        $queryn=$this->db->get();

        if($this->session->userdata('student_branch')==1000 && $this->session->userdata('student_branch') !=$branch){

                if($section==NULL || $section=='' || $section=='all'){
                     $data = array('b.subject_code'=>$subject,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }else{
                       $data = array('b.subject_code'=>$subject,'a.section'=>$section,'a.program'=>$branch,'c.exam_registration_date'=>$cycle,'b.semester'=>$sem,'a.year_of_joining'=>$batch);
                }

                        $this->db->select('distinct(a.register_no),a.name,a.regulation');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where($data);
                        $this->db->where('a.status <>','discontinued');
                        $this->db->order_by('a.register_no');
                        $query_student=$this->db->get();

                       $special=1;



        }
  //echo $this->db->last_query();
    // exit();

         if($special==0){
        $rown = $queryn->row();
        $markid = $rown->markid;
        $program=$branch;
        $res=$this->SM->get_sublink_info($program,$section, $markid, $staffid,$cycle);
        $regulation=$res['regulation'];
        $subcode=$res['subject_code'];
        $ssection=$res['section'];
        $ksection=$res['ksection'];
        $sem=$res['semester'];
        $batch=$res['batch'];
        $regno=$res['regno'];
        $cat_data=$res['mark_data'];
        $sat_data=$res['mark_data'];
        $tab1=$res['tab1'];
        $tab2=$res['tab2'];

        $query_student=$res['query'];
        }else{
            $res['result']==true;
            $subcode=$subject;
        }

       // var_dump($res);

      // var_dump($query_student);
      //exit();
      if ($res['result']==true || $query_student->num_rows() > 0) {
    $table='';
    $sno=1;
          $table=$tr1=$tr2=$tr3=$td='';
        $tr1.='<tr>
              <td  class="cell-29" rowspan="3">Sl.No.</td>
              <td  class="cell-29" rowspan="3">Register No</td>
              <td  class="cell-29" colspan="2" >Student Name</td>';

            $colspan= count($co_array) + 4; // 2 cats and plus 3 for  initial 3 cells (Sl.No.,Register No,Student Name)


            $tr1.='<td  class="cell-29"  colspan="'.count($co_array).'">Mapping of CO and CAT-II Marks</td>';
            if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
            {
              $colspan= $colspan + count($co_array)+1;
              $tr1.= '<td></td><td  class="cell-29" rowspan="2" colspan="'.count($co_array).'">Indiviudal Attainment</td>';
            }
              //  echo 'cp:'.$colspan;
            $tr1.='</tr>';

            $tr2.='<tr>
                  <td  class="cell-51" colspan="2" >Course Outcome</td>';
                  foreach($co_array as $co)
                  {
                    $tr2.= '<td  class="cell-51" >'.$co.'</td>';
                    $td.= '<td  class="cell-39" >'.$co.'</td>';
                  }
              if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
              {
                $tr2.= '<td></td>';
              }

            $tr2.='</tr>';

            $tr3.='<tr>
                  <td  class="cell-39" colspan="2" >(Max marks)</td>';

          $i=1;
          foreach($co_array as $covalue)
          {
              $c=strtolower($covalue);
              ${"total$c"}=0;

                  if(${"cIIco$i"}>0){$tr3.='<td class="cell-39">'. round(${"cIIco$i"}).'</td>';  }else { $tr3.='<td class="cell-39">0</td>';}
                  $i++;

          }
          if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
          {
            $tr3.= '<td></td>'.$td;
          }

         $tr3.='</tr>';
         $str='';
         $student_count=$query_student->num_rows();
         $attarray  = array();
           $i=1;
           foreach($co_array as $value)
           {
             ${"amark$i"}=array();
             $i++;
           }
         foreach ($query_student->result() as $row)
         {
           $i=1;
           $str.='<tr>';
           $str.='<td  class="text-center">'.$sno++.'</td>';
           $str.='<td  class="text-center">'.$row->register_no.'</td>';
           $str.='<td  class="text-left" colspan="2">'.$row->name.'</td>';

           $i=1;
           foreach($co_array as $value)
           {
               ${"attainment_sum_co$i"}=0;
               ${"aco$i"}=0;
               $i++;
           }
                             if($special==1){
                               $stud_data = array('register_no' => $row->register_no,'subject_code'=>$subcode,'cat' =>3,'cycle'=>$cycle);
                            }else{
                               $stud_data = array('register_no' => $row->register_no,'markid' => $markid,'staffid' => $staffid,'subject_code'=>$subcode,'cat' => 3,'cycle'=>$cycle);
                            }

                                 $this->db->select('*');
                                 $this->db->where($stud_data);
                                 $this->db->order_by('register_no');
                                 $sql=$this->db->get('internal_marks_general');

                                 if ($sql->num_rows() ==1) {
                                     $mrow=$sql->row();
                                     substr($mrow->gtotal, -2)=='.0' ? $mark=substr($mrow->gtotal, 0, -2) : $mark=$mrow->gtotal;
                                     if($mrow->gtotal == 'AB')
                                     {
                                        $str.='<td style="'.$cell.'">'.$mrow->gtotal.'</td>';
                                     }else {
										 $mark=$mark*2;
                                      $cell='background-color: #fdf4e2';
                                      $i=1;
                                      foreach($co_array as $value)
                                      {

                                          if(${"cIIco$i"}>0){  ${"attainment_sum_co$i"}=round($mark * ${"cIIco$i"}/100,2);   $str.='<td style="'.$cell.'">'.${"attainment_sum_co$i"}.'</td>';  }else {   $str.='<td style="'.$cell.'"></td>';}

										   // if($row->register_no==3122243001001){
										  // echo $value.' a1-'.${"attainment_sum_co$i"}.' c1-'. ${"cIIco$i"}.'</br>';
									 // }
                                          $i++;
                                      }

                                     }


                                 }

                                 $i=1;
                                 foreach($co_array as $value)
                                 {
									  //if($row->register_no==3122243001001){
										 //  echo $value.' a22-'.${"attainment_sum_co$i"}.' c22-'. ${"cIIco$i"}.'</br>';
									 // }


                                  if(${"cIIco$i"} > 0 ) {
                                    array_push(${"amark$i"},$mark);

                                  if(((${"attainment_sum_co$i"}*100) / ((50* ${"cIIco$i"})/100)) > 70) {

                                  ${"aco$i"}=3;

                                  }else if(((${"attainment_sum_co$i"}*100) / ((50* ${"cIIco$i"})/100)) > 58){

                                    ${"aco$i"}=2;

                                  }else if(((${"attainment_sum_co$i"}*100) / ((50* ${"cIIco$i"})/100)) > 50){

                                    ${"aco$i"}=1;
                                  }


                                 }
								  $i++;
                                 }



                         if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                         {
                            $str.='<td></td>';

                          $i=1;
                          foreach($co_array as $value)
                          {
                            if(${"cIIco$i"}>0){
                              $str.='<td style="background-color:#e9eeff;">'.${"aco$i"}.'</td>';
                              array_push($attarray,array('aco'.$i=>${"aco$i"}));
                             }
                              $i++;
                          }
                      }else{
                           $str.='</tr>';
                        }

           }

           $td1= $td2=$td3='';

           $i=1;
           foreach($co_array as $value)
           {
             ${"count$i"}=count(${"amark$i"});
             ${"target$i"}=0;
             ${"targetp$i"}=0;
             ${"att$i"}=0;
             ${"att_count$i"}=0;
               $i++;
           }
           $i=1;
           foreach($co_array as $value)
           {

               if(${"cIIco$i"}>0) ${"target$i"} = $cattarget * ((50 * ${"cIIco$i"})/100) /100 ;

               foreach(${"amark$i"} as $value) {
                   if($value>= ${"target$i"}){
                   ${"att_count$i"}=${"att_count$i"}+1;
                   }
               }
             $i++;
           }
           $i=1;
           foreach($co_array as $value)
           {
              if(${"count$i"}>0) ${"targetp$i"} = ${"att_count$i"} *100 / ${"count$i"};

           if( ${"targetp$i"} > 79.99){ ${"att$i"} = 3; } else if( ${"targetp$i"} > 69.99){ ${"att$i"}=2; } else if( ${"targetp$i"} > 59.99){${"att$i"}=1;}
             $i++;
           }

           $i=1;
           foreach($co_array as $value)
           {
               if(${"count$i"} > 0){$td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$i"}).'</td>';$td3.='<td>'.${"att$i"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}

               if(${"count$i"}>0){
                   $this->session->set_userdata('CAT2'.$i,${"att$i"});
                   $this->session->set_userdata('catII'.$i,$internalw);

               }else{

                 $this->session->set_userdata('CAT2'.$i,0);
                 $this->session->set_userdata('catII'.$i,0);
               }

               $i++;
           }


           $table = '<table>
               <thead class="cthead">
               <tr><td style="display: none;"  colspan='.$colspan.'><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>Department of '.$dept.'  </b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>'.$subject.' '.$subjectname.'</b></td></tr>
               <tr><td style="display: none;" colspan='.$colspan.'> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
               <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>
               <tr>
                       <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                       <td style="display: none;"  colspan="10"></td>
                       <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
               </tr>
               <tr style="display: none;"><th  colspan='.$colspan.'></th></tr>
               <tr><th style="font-size:25px;background-color: #B89E3E;" colspan='.$colspan.'>Attainment Calculation for Continous Assesment</th></tr>';
                $table .=$tr1;
                $table .=$tr2;
                $table .=$tr3;

               $table .='</thead>';
           $table .= '<tbody>';


         $table .=$str;

           $cp=$colspan-count($co_array);
         if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.'){

                 $table.='<tr> <td   class="cell-green" colspan="'.$cp.'">Target</td>'.$td1.'</tr>
                           <tr><td  class="cell-green" colspan="'.$cp.'"> % of students more than Target</td>'.$td2.'</tr>
                           <tr><td  class="cell-green" colspan="'.$cp.'">Attainment</td>'.$td3.'</tr>';

         }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
         {
           $td6='';

             $i=1;
             foreach($co_array as $value)
             {
                 if(array_sum(array_column($attarray,'aco'.$i))  > 0)
                 {
                     $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2).'</td>';
                     $this->session->set_userdata('CAT2'.$i,round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2));
                     $this->session->set_userdata('catII'.$i,$internalw);
                 }else{
                   $td6.='<td></td>';$this->session->set_userdata('CAT'.$i,0);
                   $this->session->set_userdata('catII'.$i,0);
                 }

                 $i++;
             }

                $table.='<tr>
                             <td  class="cell-blue" colspan="'.$cp.'"> Average Attainment</td>
                             '.$td6.'
                         </tr>';
                 $table.='</tr>';
         }

         $c1=3;

         $c3=count($co_array);
          $c2=$colspan-$c1+$c3;

         $table.='<tr colspan="'.$colspan.'"><td></td></tr>
                          <td style="display: none;" colspan="'.$c1.'"><b>Prepared By : </b></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c3.'"><b>Approved By : </b></td>
                   </tr>
                   <tr>
                          <td style="display: none;" colspan="'.$c1.'"></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c3.'"></td>
                   </tr>

                  <tr>
                          <td style="display: none;" colspan="'.$c1.'"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c2.'"><b>'.$hod.'</b></td>
                   </tr>
                  <tr>
                          <td style="display: none;" colspan="'.$c1.'"><b>(Course Incharge)</b></td>
                          <td style="display: none;" colspan="'.$c2.'"></td>
                          <td style="display: none;" colspan="'.$c3.'"><b>HoD,'.$dept.'</b></td>
                   </tr>';

        // var_dump($qno);
                  $table.='</tr>';
                  $table.='<tr> <td ></td></tr>'  ;

                  $branchinfo=$this->GMS->get_branch_info($branch);
                  $session=date('F Y', strtotime($cycle));
                  $table.='<tfoot>
                   <tr>
                   <td colspan="'.$colspan.'"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportlabinternalreport">Export Internal Lab Report To Excel</button>
                   </td></tr>
                  </tfoot>';

            $table .= '</tbody></table>';
            return array('result'=>true,'table'=>$table,'msg'=>'Successfully Processed!');

         } //$res['result']==true end
         else{
               return array('result'=>false,'table'=>'','msg'=>'');
         }

    }

    //-------below function is to calculate attainment based on end semester marks
    public function copo_ese_assess_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$esetarget,$externalw,$CA1,$CA2,$CA3,$CA4,$CA5,$CA6,$CA7,$CA8,$CA9,$CA10,$CB6,$CB7,$CB8,$CB9,$CB10,$CB11,$CB12,$CB13,$CB14,$CB15 ,$CC11,$CC12,$CC13,$CC14,$CC15,$CC16,$CC17,$CC18,$CC19,$CC20,$CC21,$CC22,$CC23,$CC24,$CC25,$co_array)
    {
        $colspan = 0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $query = $this->get_student($cycle,$subject,$branch,$batch,$sem,$section);

        $querysn = $this->get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section);
        $staffid=$this->session->userdata('subject_staffid');

        if($this->session->userdata('student_branch')==1000)
        {
            $colspan = 2;
        }

        $targetcount=0;
        $totalcount=0;
        $targetp=0;
        $table='';
        $att=0;

        $at='';
        $ad='';

        $t1='';
        $t2='';

        $i=1;
       // foreach($co_array as $value)
        //{
        // ${"co$i"}=array();
        //  $i++;
       // }
	   $co1=$co2=$co3=$co4= $co5=$co6=$co7=$co8=array();
      //  var_dump($co_array);
        $co=array();

        if ($query->num_rows() > 0)
        {
             $sno=1;

            if($regulation>=2021)
            {
                    $co['CA1']=$CA1;
                    $co['CA2']=$CA2;
                    $co['CA3']=$CA3;
                    $co['CA4']=$CA4;
                    $co['CA5']=$CA5;
                    $co['CB6']=$CB6;
                    $co['CB7']=$CB7;
                    $co['CB8']=$CB8;
                    $co['CB9']=$CB9;
                    $co['CB10']=$CB10;
                    $co['CC11']=$CC11;
                    $co['CC12']=$CC12;
                    $co['CC13']=$CC13;
                    $co['CC14']=$CC14;
                    $co['CC15']=$CC15;
                    $co['CC16']=$CC16;
                    $co['CC17']=$CC17;
                    $co['CC18']=$CC18;
                    $co['CC19']=$CC19;
                    $co['CC20']=$CC20;
                 // var_dump($co);
                    foreach($co as $key=>$value)
                            {
                                if($key == 'CC11' || $key == 'CC12' || $key == 'CC13' || $key == 'CC14' || $key == 'CC15'|| $key == 'CC16'|| $key == 'CC17'|| $key == 'CC18'||  $key == 'CC19'|| $key == 'CC20')
                                {
                                    if($value == 'CO1')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }
                                    if($value == 'CO2')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }
                                    if($value == 'CO3')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }
                                    if($value == 'CO4')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }
                                    if($value == 'CO5')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }
                                    if($value == 'CO6')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }
                                     if($value == 'CO7')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }
                                     if($value == 'CO8')
                                    {
                                        if($key == 'CC11'){$temp[11] = substr($value,2);}
                                        if($key == 'CC12'){$temp[12] = substr($value,2);}
                                        if($key == 'CC13'){$temp[13] = substr($value,2);}
                                        if($key == 'CC14'){$temp[14] = substr($value,2);}
                                        if($key == 'CC15'){$temp[15] = substr($value,2);}
                                        if($key == 'CC16'){$temp[16] = substr($value,2);}
                                        if($key == 'CC17'){$temp[17] = substr($value,2);}
                                        if($key == 'CC18'){$temp[18] = substr($value,2);}
                                        if($key == 'CC19'){$temp[19] = substr($value,2);}
                                        if($key == 'CC20'){$temp[20] = substr($value,2);}
                                    }



                                }else{
                                    if($value == 'CO1'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co1,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co1,6);}
                                    }
                                    if($value == 'CO2'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co2,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co2,6);}
                                    }
                                    if($value == 'CO3'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co3,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co3,6);}
                                    }
                                    if($value == 'CO4'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co4,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co4,6);}
                                    }
                                    if($value == 'CO5'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co5,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co5,6);}
                                    }
                                    if($value == 'CO6'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co6,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co6,6);}
                                    }
                                    if($value == 'CO7'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co7,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co7,6);}
                                    }
                                    if($value == 'CO8'){
                                        if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4' || $key == 'CA5' ){array_push($co8,2);}
                                        else if($key == 'CB6' || $key == 'CB7' || $key == 'CB8' || $key == 'CB9' || $key == 'CB10'){array_push($co8,6);}
                                    }
                                }
                            }
                          //  var_dump($temp);

                            if($temp[11] <= $temp[12])
                            {
                                if($temp[11] == '1'){array_push($co1,12);}
                                else if($temp[11] == '2'){array_push($co2,12);}
                                else if($temp[11] == '3'){array_push($co3,12);}
                                else if($temp[11] == '4'){array_push($co4,12);}
                                else if($temp[11] == '5'){array_push($co5,12);}
                                else if($temp[11] == '6'){array_push($co6,12);}
                                else if($temp[11] == '7'){array_push($co7,12);}
                                else if($temp[11] == '8'){array_push($co8,12);}
                            }else {
                                if($temp[12] == '1'){array_push($co1,12);}
                                else if($temp[12] == '2'){array_push($co2,12);}
                                else if($temp[12] == '3'){array_push($co3,12);}
                                else if($temp[12] == '4'){array_push($co4,12);}
                                else if($temp[12] == '5'){array_push($co5,12);}
                                else if($temp[12] == '6'){array_push($co6,12);}
                                else if($temp[12] == '7'){array_push($co7,12);}
                                else if($temp[12] == '8'){array_push($co8,12);}
                            }


                            if($temp[13] <= $temp[14])
                            {
                                if($temp[13] == '1'){array_push($co1,12);}
                                else if($temp[13] == '2'){array_push($co2,12);}
                                else if($temp[13] == '3'){array_push($co3,12);}
                                else if($temp[13] == '4'){array_push($co4,12);}
                                else if($temp[13] == '5'){array_push($co5,12);}
                                else if($temp[13] == '6'){array_push($co6,12);}
                                else if($temp[13] == '7'){array_push($co7,12);}
                                else if($temp[13] == '8'){array_push($co8,12);}
                            }else {
                                if($temp[14] == '1'){array_push($co1,12);}
                                else if($temp[14] == '2'){array_push($co2,12);}
                                else if($temp[14] == '3'){array_push($co3,12);}
                                else if($temp[14] == '4'){array_push($co4,12);}
                                else if($temp[14] == '5'){array_push($co5,12);}
                                else if($temp[14] == '6'){array_push($co6,12);}
                                else if($temp[14] == '7'){array_push($co7,12);}
                                else if($temp[14] == '8'){array_push($co8,12);}
                            }

                            if($temp[15] <= $temp[16])
                            {
                                if($temp[15] == '1'){array_push($co1,12);}
                                else if($temp[15] == '2'){array_push($co2,12);}
                                else if($temp[15] == '3'){array_push($co3,12);}
                                else if($temp[15] == '4'){array_push($co4,12);}
                                else if($temp[15] == '5'){array_push($co5,12);}
                                else if($temp[15] == '6'){array_push($co6,12);}
                                else if($temp[15] == '7'){array_push($co7,12);}
                                else if($temp[15] == '8'){array_push($co8,12);}
                            }else {
                                if($temp[16] == '1'){array_push($co1,12);}
                                else if($temp[16] == '2'){array_push($co2,12);}
                                else if($temp[16] == '3'){array_push($co3,12);}
                                else if($temp[16] == '4'){array_push($co4,12);}
                                else if($temp[16] == '5'){array_push($co5,12);}
                                else if($temp[16] == '6'){array_push($co6,12);}
                                else if($temp[16] == '7'){array_push($co7,12);}
                                else if($temp[16] == '8'){array_push($co8,12);}
                            }

                            if($temp[17] <= $temp[18])
                            {
                                if($temp[17] == '1'){array_push($co1,12);}
                                else if($temp[17] == '2'){array_push($co2,12);}
                                else if($temp[17] == '3'){array_push($co3,12);}
                                else if($temp[17] == '4'){array_push($co4,12);}
                                else if($temp[17] == '5'){array_push($co5,12);}
                                else if($temp[17] == '6'){array_push($co6,12);}
                                else if($temp[17] == '7'){array_push($co7,12);}
                                else if($temp[17] == '8'){array_push($co8,12);}
                            }else {
                                if($temp[18] == '1'){array_push($co1,12);}
                                else if($temp[18] == '2'){array_push($co2,12);}
                                else if($temp[18] == '3'){array_push($co3,12);}
                                else if($temp[18] == '4'){array_push($co4,12);}
                                else if($temp[18] == '5'){array_push($co5,12);}
                                else if($temp[18] == '6'){array_push($co6,12);}
                                else if($temp[18] == '7'){array_push($co7,12);}
                                else if($temp[18] == '8'){array_push($co8,12);}
                            }
                            if($temp[19] <= $temp[20])
                            {
                                if($temp[19] == '1'){array_push($co1,12);}
                                else if($temp[19] == '2'){array_push($co2,12);}
                                else if($temp[19] == '3'){array_push($co3,12);}
                                else if($temp[19] == '4'){array_push($co4,12);}
                                else if($temp[19] == '5'){array_push($co5,12);}
                                else if($temp[19] == '6'){array_push($co6,12);}
                                else if($temp[19] == '7'){array_push($co7,12);}
                                else if($temp[19] == '8'){array_push($co8,12);}
                            }else {
                                if($temp[20] == '1'){array_push($co1,12);}
                                else if($temp[20] == '2'){array_push($co2,12);}
                                else if($temp[20] == '3'){array_push($co3,12);}
                                else if($temp[20] == '4'){array_push($co4,12);}
                                else if($temp[20] == '5'){array_push($co5,12);}
                                else if($temp[20] == '6'){array_push($co6,12);}
                                else if($temp[20] == '7'){array_push($co7,12);}
                                else if($temp[20] == '8'){array_push($co8,12);}
                            }

                            $xa='';
                            $ab='';

                        if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                        {
                            $a="Attainment Calculation";

                            $ad.=       '<td></td>';

                            $in=1;
                            foreach($co_array as $value)
                            {
                                 $ad.=       '<td  class="cell-29" >CO'.$in.'</td>';
                                 $in++;
                            }

                        }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                        {
                            $a="Mapping of CO and ESE Marks";

                            $at.=       '<td></td>
                                        <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'"> Attainment</td>';

                            $ad.=       '<td></td>';
                            $in=1;
                            foreach($co_array as $value)
                            {
                                 $ad.=       '<td  class="cell-29" >CO'.$in.'</td>';
                                 $in++;
                            }

                            $ab.=       '<td></td>';
                            $in=1;
                            foreach($co_array as $value)
                            {
                                 $ab.=       '<td  class="cell-51" >CO'.$in.'</td>';
                                 $in++;
                            }

                        }

                        $in=1;
                        foreach($co_array as $value)
                        {
                                $xa.=       '<td class="cell-29">'.array_sum(${"co$in"}).'</td>';
                                $in++;
                        }

                    $t1.='<tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29" rowspan="3" colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-29" colspan="5">PART A</td>
                                <td  class="cell-29" colspan="10">PART B</td>
                                <td  class="cell-29" colspan="20">PART C</td>
                                <td></td>
                                <td class="cell-29" colspan="'.count($co_array).'">'.$this->session->userdata('academic_year').'</td>
                                '.$at.'
                            </tr>
                            <tr rowspan="2">
                                <td  class="cell-29" rowspan="2">1</td>
                                <td  class="cell-29" rowspan="2">2</td>
                                <td  class="cell-29" rowspan="2">3</td>
                                <td  class="cell-29" rowspan="2">4</td>
                                <td  class="cell-29" rowspan="2">5</td>
                                <td  class="cell-29" colspan="2">6</td>
                                <td  class="cell-29" colspan="2">7</td>
                                <td  class="cell-29" colspan="2">8</td>
                                <td  class="cell-29" colspan="2">9</td>
                                <td  class="cell-29" colspan="2">10</td>
                                <td  class="cell-29" colspan="2">11</td>
                                <td  class="cell-29" colspan="2">12</td>
                                <td  class="cell-29" colspan="2">13</td>
                                <td  class="cell-29" colspan="2">14</td>
                                <td  class="cell-29" colspan="2">15</td>
                                <td  class="cell-29" colspan="2">16</td>
                                <td  class="cell-29" colspan="2">17</td>
                                <td  class="cell-29" colspan="2">18</td>
                                <td  class="cell-29" colspan="2">19</td>
                                <td  class="cell-29" colspan="2">20</td>
                                '.$ad.'
                            </tr>
                            <tr>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td  class="cell-29" >a</td>
                                <td  class="cell-29" >b</td>
                                <td></td>
                                '.$xa.'

                                '.$ab.'
                            </tr>';

            }

                    $table = '<table>
                        <thead class="cthead">
                        <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                        <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                        <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                        <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                        <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                        <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                        <tr style="display: none;"><th  colspan="18"></th></tr>
                        <tr>
                                <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                <td style="display: none;"  colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                        </tr>
                        <tr style="display: none;"><th  colspan="18"></th></tr>
                           '.$t1.'
                        </thead>';
                    $table .= '<tbody>';

                $i=1;
                foreach($co_array as $value)
                {
                  ${"qmark$i"}=array();
                  $i++;
                }
                foreach ($query->result() as $row)
                {       $qno = $attarray = array();

                            $i=1;
                            foreach($co_array as $value)
                            {
                              ${"sum$i"}=0;
                              $i++;
                            }

                           if($regulation>=2021)
                            {
                                    $A1=0;$A2=0;$A3=0;$A4=0;$A5=0;$B6A=0;$B6B=0;$B7A=0;$B7B=0;$B8A=0;$B8B=0;$B9A=0;$B9B=0;$B10A=0;$B10B=0;$C11A=0;$C11B=0;$C12A=0;$C12B=0;$C13A=0;$C13B=0;$C14A=0;$C14B=0;$C15A=0;$C15B=0;$C16A=0;$C16B=0;$C17A=0;$C17B=0;$C18A=0;$C18B=0;$C19A=0;$C19B=0;$C20A=0;$C20B=0;
                                    $data=array('register_no'=>$row->register_no,'subcode'=>$subject,'cycle'=>$cycle);
                                    $this->db->select('*');
                                    $this->db->where($data);
                                    $this->db->order_by('register_no');
                                    $sql=$this->db->get('esem_marks_r2021');


                                    if ($sql->num_rows() > 0)
                                    {
                                        $erow = $sql->row();
                                        if($erow->A1 !='')substr($erow->A1, -2)=='.0' ? $A1=substr($erow->A1, 0, -2) : $A1=$erow->A1;
                                        if($erow->A2 !='')substr($erow->A2, -2)=='.0' ? $A2=substr($erow->A2, 0, -2) : $A2=$erow->A2;
                                        if($erow->A3 !='')substr($erow->A3, -2)=='.0' ? $A3=substr($erow->A3, 0, -2) : $A3=$erow->A3;
                                        if($erow->A4 !='')substr($erow->A4, -2)=='.0' ? $A4=substr($erow->A4, 0, -2) : $A4=$erow->A4;
                                        if($erow->A5 !='')substr($erow->A5, -2)=='.0' ? $A5=substr($erow->A5, 0, -2) : $A5=$erow->A5;
                                        if($erow->B6A !='')substr($erow->B6A, -2)=='.0' ? $B6A=substr($erow->B6A, 0, -2) : $B6A=$erow->B6A;
                                        if($erow->B6B !='')substr($erow->B6B, -2)=='.0' ? $B6B=substr($erow->B6B, 0, -2) : $B6B=$erow->B6B;
                                        if($erow->B7A !='')substr($erow->B7A, -2)=='.0' ? $B7A=substr($erow->B7A, 0, -2) : $B7A=$erow->B7A;
                                        if($erow->B7B !='')substr($erow->B7B, -2)=='.0' ? $B7B=substr($erow->B7B, 0, -2) : $B7B=$erow->B7B;
                                        if($erow->B8A !='')substr($erow->B8A, -2)=='.0' ? $B8A=substr($erow->B8A, 0, -2) : $B8A=$erow->B8A;
                                        if($erow->B8B !='')substr($erow->B8B, -2)=='.0' ? $B8B=substr($erow->B8B, 0, -2) : $B8B=$erow->B8B;
                                        if($erow->B9A !='')substr($erow->B9A, -2)=='.0' ? $B9A=substr($erow->B9A, 0, -2) : $B9A=$erow->B9A;
                                        if($erow->B9B !='')substr($erow->B9B, -2)=='.0' ? $B9B=substr($erow->B9B, 0, -2) : $B9B=$erow->B9B;
                                        if($erow->B10A !='')substr($erow->B10A, -2)=='.0' ? $B10A=substr($erow->B10A, 0, -2) : $B10A=$erow->B10A;
                                        if($erow->B10B !='')substr($erow->B10B, -2)=='.0' ? $B10B=substr($erow->B10B, 0, -2) : $B10B=$erow->B10B;
                                        if($erow->C11A !='')substr($erow->C11A, -2)=='.0' ? $C11A=substr($erow->C11A, 0, -2) : $C11A=$erow->C11A;
                                        if($erow->C11B !='')substr($erow->C11B, -2)=='.0' ? $C11B=substr($erow->C11B, 0, -2) : $C11B=$erow->C11B;
                                        if($erow->C12A !='')substr($erow->C12A, -2)=='.0' ? $C12A=substr($erow->C12A, 0, -2) : $C12A=$erow->C12A;
                                        if($erow->C12B !='')substr($erow->C12B, -2)=='.0' ? $C12B=substr($erow->C12B, 0, -2) : $C12B=$erow->C12B;
                                        if($erow->C13A !='')substr($erow->C13A, -2)=='.0' ? $C13A=substr($erow->C13A, 0, -2) : $C13A=$erow->C13A;
                                        if($erow->C13B !='')substr($erow->C13B, -2)=='.0' ? $C13B=substr($erow->C13B, 0, -2) : $C13B=$erow->C13B;
                                        if($erow->C14A !='')substr($erow->C14A, -2)=='.0' ? $C14A=substr($erow->C14A, 0, -2) : $C14A=$erow->C14A;
                                        if($erow->C14B !='')substr($erow->C14B, -2)=='.0' ? $C14B=substr($erow->C14B, 0, -2) : $C14B=$erow->C14B;
                                        if($erow->C15A !='')substr($erow->C15A, -2)=='.0' ? $C15A=substr($erow->C15A, 0, -2) : $C15A=$erow->C15A;
                                        if($erow->C15B !='')substr($erow->C15B, -2)=='.0' ? $C15B=substr($erow->C15B, 0, -2) : $C15B=$erow->C15B;
                                        if($erow->C16A !='')substr($erow->C16A, -2)=='.0' ? $C16A=substr($erow->C16A, 0, -2) : $C16A=$erow->C16A;
                                        if($erow->C16B !='')substr($erow->C16B, -2)=='.0' ? $C16B=substr($erow->C16B, 0, -2) : $C16B=$erow->C16B;
                                        if($erow->C17A !='')substr($erow->C17A, -2)=='.0' ? $C17A=substr($erow->C17A, 0, -2) : $C17A=$erow->C17A;
                                        if($erow->C17B !='')substr($erow->C17B, -2)=='.0' ? $C17B=substr($erow->C17B, 0, -2) : $C17B=$erow->C17B;
                                        if($erow->C18A !='')substr($erow->C18A, -2)=='.0' ? $C18A=substr($erow->C18A, 0, -2) : $C18A=$erow->C18A;
                                        if($erow->C18B !='')substr($erow->C18B, -2)=='.0' ? $C18B=substr($erow->C18B, 0, -2) : $C18B=$erow->C18B;
                                        if($erow->C19A !='')substr($erow->C19A, -2)=='.0' ? $C19A=substr($erow->C19A, 0, -2) : $C19A=$erow->C19A;
                                        if($erow->C19B !='')substr($erow->C19B, -2)=='.0' ? $C19B=substr($erow->C19B, 0, -2) : $C19B=$erow->C19B;
                                        if($erow->C20A !='')substr($erow->C20A, -2)=='.0' ? $C20A=substr($erow->C20A, 0, -2) : $C20A=$erow->C20A;
                                        if($erow->C20B !='')substr($erow->C20B, -2)=='.0' ? $C20B=substr($erow->C20B, 0, -2) : $C20B=$erow->C20B;

                                        $C11 = $C11A+$C11B;
                                        $C12 = $C12A+$C12B;
                                        $C13 = $C13A+$C13B;
                                        $C14 = $C14A+$C14B;
                                        $C15 = $C15A+$C15B;
                                        $C16 = $C16A+$C16B;
                                        $C17 = $C17A+$C17B;
                                        $C18 = $C18A+$C18B;
                                        $C19 = $C19A+$C19B;
                                        $C20 = $C20A+$C20B;

                                        if($A1=='' || $A1==NULL || $A1==0){} else array_push($qno,array('qnoc'=>'CA1','qvalue'=>$A1));
                                        if($A2=='' || $A2==NULL || $A2==0){} else array_push($qno,array('qnoc'=>'CA2','qvalue'=>$A2));
                                        if($A3=='' || $A3==NULL || $A3==0){} else array_push($qno,array('qnoc'=>'CA3','qvalue'=>$A3));
                                        if($A4=='' || $A4==NULL || $A4==0){} else array_push($qno,array('qnoc'=>'CA4','qvalue'=>$A4));
                                        if($A5=='' || $A5==NULL || $A5==0){} else array_push($qno,array('qnoc'=>'CA5','qvalue'=>$A5));
                                        if($B6A=='' || $B6A==NULL || $B6A==0){} else array_push($qno,array('qnoc'=>'CB6','qvalue'=>$B6A));
                                        if($B6B=='' || $B6B==NULL || $B6B==0){} else array_push($qno,array('qnoc'=>'CB6','qvalue'=>$B6B));
                                        if($B7A=='' || $B7A==NULL || $B7A==0){} else array_push($qno,array('qnoc'=>'CB7','qvalue'=>$B7A));
                                        if($B7B=='' || $B7B==NULL || $B7B==0){} else array_push($qno,array('qnoc'=>'CB7','qvalue'=>$B7B));
                                        if($B8A==''  || $B8A==NULL || $B8A==0){} else array_push($qno,array('qnoc'=>'CB8','qvalue'=>$B8A));
                                        if($B8B=='' || $B8B==NULL || $B8B==0){} else array_push($qno,array('qnoc'=>'CB8','qvalue'=>$B8B));
                                        if($B9A=='' || $B9A==NULL || $B9A==0){} else array_push($qno,array('qnoc'=>'CB9','qvalue'=>$B9A));
                                        if($B9B=='' || $B9B==NULL || $B9B==0){} else array_push($qno,array('qnoc'=>'CB9','qvalue'=>$B9B));
                                        if($B10A=='' || $B10A==NULL || $B10A==0){} else array_push($qno,array('qnoc'=>'CB10','qvalue'=>$B10A));
                                        if($B10B=='' || $B10B==NULL || $B10B==0){} else array_push($qno,array('qnoc'=>'CB10','qvalue'=>$B10B));
                                        if($C11 > $C12){array_push($qno,array('qnoc'=>'CC11','qvalue'=>$C11));}else array_push($qno,array('qnoc'=>'CC12','qvalue'=>$C12));
                                        if($C13 > $C14){array_push($qno,array('qnoc'=>'CC13','qvalue'=>$C13));}else array_push($qno,array('qnoc'=>'CC14','qvalue'=>$C14));
                                        if($C15 > $C16){array_push($qno,array('qnoc'=>'CC15','qvalue'=>$C15));}else array_push($qno,array('qnoc'=>'CC16','qvalue'=>$C16));
                                        if($C17 > $C18){array_push($qno,array('qnoc'=>'CC17','qvalue'=>$C17));}else array_push($qno,array('qnoc'=>'CC18','qvalue'=>$C18));
                                        if($C19 > $C20){array_push($qno,array('qnoc'=>'CC19','qvalue'=>$C19));}else array_push($qno,array('qnoc'=>'CC20','qvalue'=>$C20));


                                        if($erow->gtotal != 'AB')
                                        {

                                                foreach($qno as $rowq)
                                                {
                                                       $c= $rowq['qnoc'];
                                                       $m = $rowq['qvalue'];

                                                       foreach($co as $key=>$value)
                                                       {

                                                            if($key == $c)
                                                            {
                                                              $i=1;
                                                              foreach($co_array as $covalue)
                                                              {
                                                                if($value == $covalue) {
                                                                  ${"sum$i"}=${"sum$i"}+$m;
                                                                }
                                                                $i++;
                                                              }

                                                            }
                                                       }
                                                }
                                        }
                                        $table.='<tr>';
                                        $table.='<td class="text-center">'.$sno++.'</td>';
                                        $table.='<td  class="text-center">'.$row->register_no.'</td>';
                                        $table.='<td  class="text-left">'.$row->name.'</td>';
                                      //  $table.='<td  class="text-center"></td>';
                                        //$table.='<td  class="text-left"></td>';
                                        if($this->session->userdata('student_branch')==1000)
                                        {
                                            $table.='<td  class="text-left">'.$row->section_I.'</td>';
                                        }



                                        if($erow->A1 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$A1.'</td>';
                                        if($erow->A2 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$A2.'</td>';
                                        if($erow->A3 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$A3.'</td>';
                                        if($erow->A4 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$A4.'</td>';
                                        if($erow->A5 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$A5.'</td>';
                                        if($erow->B6A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B6A.'</td>';
                                        if($erow->B6B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B6B.'</td>';
                                        if($erow->B7A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B7A.'</td>';
                                        if($erow->B7B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B7B.'</td>';
                                        if($erow->B8A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B8A.'</td>';
                                        if($erow->B8B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B8B.'</td>';
                                        if($erow->B9A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B9A.'</td>';
                                        if($erow->B9B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B9B.'</td>';
                                        if($erow->B10A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B10A.'</td>';
                                        if($erow->B10B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$B10B.'</td>';
                                        if($erow->C11A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C11A.'</td>';
                                        if($erow->C11B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C11B.'</td>';
                                        if($erow->C12A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C12A.'</td>';
                                        if($erow->C12B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C12B.'</td>';
                                        if($erow->C13A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C13A.'</td>';
                                        if($erow->C13B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C13B.'</td>';
                                        if($erow->C14A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C14A.'</td>';
                                        if($erow->C14B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C14B.'</td>';
                                        if($erow->C15A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C15A.'</td>';
                                        if($erow->C15B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C15B.'</td>';
                                        if($erow->C16A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C16A.'</td>';
                                        if($erow->C16B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C16B.'</td>';
                                        if($erow->C17A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C17A.'</td>';
                                        if($erow->C17B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C17B.'</td>';
                                        if($erow->C18A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C18A.'</td>';
                                        if($erow->C18B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C18B.'</td>';
                                        if($erow->C19A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C19A.'</td>';
                                        if($erow->C19B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C19B.'</td>';
                                        if($erow->C20A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C20A.'</td>';
                                        if($erow->C20B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$C20B.'</td>';

                                        if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                                        {

                                            $i=1;
                                            foreach($co_array as $value)
                                            {
                                              if(array_sum(${"co$i"}) >0) ${"sum$i"}=${"sum$i"} * 100 / array_sum(${"co$i"});
                                              $i++;
                                            }



                                            $table.='<td></td>';

                                            $i=1;
                                            foreach($co_array as $value)
                                            {
                                                    $table.='<td style="background-color: #fdf4e2;">'.round(${"sum$i"},2).'</td>';
                                                    $i++;
                                            }
                                        }
                                        else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                        {
                                            $table.='<td></td>';

                                            $i=1;
                                            foreach($co_array as $value)
                                            {
                                                $table.='<td style="background-color: #fdf4e2;">'.round(${"sum$i"}).'</td>';
                                                $i++;
                                            }

                                            $i=1;
                                            foreach($co_array as $value)
                                            {


                                                if(array_sum(${"co$i"})>0) { if(((${"sum$i"}*100)/array_sum(${"co$i"})) >= 70){${"aco$i"}=3;}else if(((${"sum$i"}*100)/array_sum(${"co$i"})) >= 58){${"aco$i"}=2;}else if(((${"sum$i"}*100)/array_sum(${"co$i"})) >= 50){${"aco$i"}=1;} else {${"aco$i"}=0;} } else {${"aco$i"}=0;}

                                              $i++;
                                            }


                                            $table.='<td></td>';

                                            $i=1;
                                            foreach($co_array as $value)
                                            {
                                                if(array_sum(${"co$i"})>0){$table.='<td style="background-color:#F7FFF2">'.${"aco$i"}.'</td>';}else{$table.='<td style="background-color:#F7FFF2"></td>';}
                                                   array_push($attarray,array('aco'.$i=>${"aco$i"}));

                                                $i++;
                                            }


                                        } // end of ($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.'

                                        $i=1;
                                        foreach($co_array as $value)
                                        {
                                          array_push(${"qmark$i"},round(${"sum$i"}));
                                            $i++;
                                        }


                                    }
                            }

                }

                $td1= $td2=$td3='';
                $i=1;
                foreach($co_array as $value)
                {
                  ${"esecount$i"}=count(${"qmark$i"});
                  ${"target$i"}=0;
                  ${"targetp$i"}=0;
                  ${"att$i"}=0;
                  ${"att_count$i"}=0;
                    $i++;
                }

                $i=1;
                foreach($co_array as $value)
                {

                    foreach(${"qmark$i"} as $value) {
                        if($value>= $esetarget){
                        ${"att_count$i"}=${"att_count$i"}+1;
                        }
                    }
                  $i++;
                }

                $i=1;
                foreach($co_array as $value)
                {
                   if(${"esecount$i"}>0) ${"targetp$i"} = ${"att_count$i"} *100 / ${"esecount$i"};

                if( ${"targetp$i"} > 79.99){ ${"att$i"} = 3; } else if( ${"targetp$i"} > 69.99){ ${"att$i"}=2; } else if( ${"targetp$i"} > 59.99){${"att$i"}=1;}
                  $i++;
                }


                            $i=1;
                            foreach($co_array as $value)
                            {
                                if(${"esecount$i"}>0){$td1.='<td>'.$esetarget.'</td>';$td2.='<td>'.round(${"targetp$i"}).'</td>';$td3.='<td>'.${"att$i"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}

                                if(${"esecount$i"}>0){
                                    $this->session->set_userdata('E'.$i,${"att$i"});
                                    $this->session->set_userdata('ew'.$i,$externalw);
                                }else{
                                  $this->session->set_userdata('E'.$i,0);
                                  $this->session->set_userdata('ew'.$i,0);
                                }

                                $i++;
                            }


                if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                {
                        if($regulation >= 2021 ) {
                            if($this->session->userdata('student_branch')==1000)
                            {
                                $colspan=count($co_array)+34;
                            }else{
                                $colspan=count($co_array)+33;
                            }
                        }


                        $table.='<tr> <td ></td></tr>'  ;
                        $table.='<tr>
                                      <td   class="cell-green" colspan="'.$colspan.'"> Target</td><td></td>
                                      '.$td1.'

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="'.$colspan.'"> % of students more than Target</td><td></td>
                                      '.$td2.'

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="'.$colspan.'">Attainment</td><td></td>
                                      '.$td3.'

                                  </tr>';


                            $table.='</tr>';
                }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                {
                  if($regulation >= 2021 ) {
                        if($this->session->userdata('student_branch')==1000)
                        {
                            $colspan=count($co_array)+41;
                        }else{
                            $colspan=count($co_array)+40;
                        }
                    }


                        $td6='';

                    $i=1;
                    foreach($co_array as $value)
                    {
                        if( array_sum(array_column($attarray,'aco'.$i))  > 0)
                        {
                            $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2).'</td>';
                            $this->session->set_userdata('E'.$i,round(array_sum(array_column($attarray,'aco'.$i))/count(array_column($attarray, 'aco'.$i)),2));
                            $this->session->set_userdata('ew'.$i,$externalw);
                        }else{
                          $td6.='<td></td>';
                          $this->session->set_userdata('E'.$i,0);
                          $this->session->set_userdata('ew'.$i,0);
                        }

                        $i++;
                    }




                       $table.='<tr colspan="18"><td></td></tr>

                                <tr>
                                    <td  class="cell-blue" colspan="'.$colspan.'"> Average Attainment</td>
                                    '.$td6.'
                                </tr>';
                        $table.='</tr>';
                }


                         $table.='<tr colspan="18"><td></td></tr>
                                <td style="display: none;" colspan="3"><b>Prepared By : </b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>Approved By : </b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="3"></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"></td>
                         </tr>

                        <tr>
                                <td style="display: none;" colspan="3"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>'.$hod.'</b></td>
                         </tr>
                        <tr>
                                <td style="display: none;" colspan="3"><b>(Course Incharge)</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>HoD,'.$dept.'</b></td>
                         </tr>';
              // var_dump($qno);
                        $table.='</tr>';
                        $table.='<tr> <td ></td></tr>'  ;

                        $branchinfo=$this->GMS->get_branch_info($branch);
                        $session=date('F Y', strtotime($cycle));
                        $table.='<tfoot>
                         <tr>
                         <button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportESEreport">Export ESEM Report To Excel</button>
                         </tr>
                        </tfoot>';
                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
        }

    }
    //-------below function is to calculate attainment based on end semester grade
    public function copo_ese_grade_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$esetarget,$externalw,$co_array)

    {
        $colspan = 0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $query = $this->get_student($cycle,$subject,$branch,$batch,$sem,$section);
        $querysn = $this->get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section);
        $staffid=$this->session->userdata('subject_staffid');

        if($this->session->userdata('student_branch')==1000)
        {
            $colspan=2;
        }
        $targetcount=0;
        $totalcount=0;
        $targetp=0;
        $table='';
        $att=0;

        $t='';
        $x='';
        $attarray=array();
        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
        {
             $t.= '<td></td>
                   <td  class="cell-29" >ESE Attainment</td>';
        }

        if ($query->num_rows() > 0)
        {

                            $sno=1;
                            $table = '<table>
                            <thead class="cthead">
                            <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                <td  class="cell-29" >Sl.No.</td>
                                <td  class="cell-29" >Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-29" >Internals<br> (Out of 100)</td>
                                <td  class="cell-29" >Lr. Gr.</td>
                                <td  class="cell-29" >Marks <br>(Out of 100)</td>
                                '.$t.'
                            </tr>

                            </thead>';
                       $table .= '<tbody>';

                foreach ($query->result() as $row)
                {
                       if($subjecttype == 'lab' || $subjecttype == 'project')
                       {
                            if($section==null){
                                        $datas = array( 'subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
                            }else{
                                        $datas = array('subcode'=>$subject,'section'=>$section,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
                            }
                            $this->db->select('*');
                            $this->db->from('sublink');
                            $this->db->where($datas);
                            $this->db->order_by('markid');
                            $querysn=$this->db->get();

                            foreach($querysn->result() as $rowsn)
                            {

                                $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);
                                $mark='';

                                $this->db->select('*');
                                $this->db->where($data);
                                $this->db->order_by('register_no');
                                $sql=$this->db->get('esemlab_marks');

                                if ($sql->num_rows() > 0)
                                {
                                    $erow = $sql->row();
                                    if($erow->register_no == $row->register_no)
                                    {

                                        $table.='<tr>';
                                        $table.='<td class="text-center">'.$sno++.'</td>';
                                        $table.='<td  class="text-center">'.$row->register_no.'</td>';
                                        $table.='<td  class="text-left">'.$row->name.'</td>';
                                        if($this->session->userdata('student_branch')==1000)
                                        {
                                            $table.='<td  class="text-left">'.$row->section_I.'</td>';
                                        }
                                        $table.='<td  class="text-left"></td>';
                                        $table.='<td  class="text-left"></td>';
                                        $table.='<td  class="text-left">'.$erow->marks.'</td>';


                                        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                        {
                                            if($erow->marks > 70){$aco=3;}else if($erow->marks > 58){$aco=2;}else if($erow->marks > 50){$aco=1;} else {$aco=0;}

                                            $table.='<td></td>';
                                            $table.='<td  class="text-left">'.$aco.'</td>';

                                            array_push($attarray,$aco);
                                        }

                                        $totalcount = $totalcount+1;
                                        if($erow->marks >= $esetarget)
                                        {
                                            $targetcount = $targetcount + 1;
                                        }
                                    }
                                }
                            }
                       }else{
                            $data=array('register_no'=>$row->register_no,'subcode'=>$subject,'cycle'=>$cycle);
                            $this->db->select('*');
                            $this->db->where($data);
                            $this->db->order_by('register_no');
                            $sql=$this->db->get('esem_final_grade');

                            if ($sql->num_rows() > 0)
                            {
                                $erow = $sql->row();
                                if($erow->register_no == $row->register_no)
                                {

                                    $table.='<tr>';
                                    $table.='<td class="text-center">'.$sno++.'</td>';
                                    $table.='<td  class="text-center">'.$row->register_no.'</td>';
                                    $table.='<td  class="text-left">'.$row->name.'</td>';
                                    if($this->session->userdata('student_branch')==1000)
                                    {
                                        $table.='<td  class="text-left">'.$row->section_I.'</td>';
                                    }
                                    $table.='<td  class="text-left">'.$erow->internal_mark.'</td>';
                                    $table.='<td  class="text-left">'.$erow->grade.'</td>';
                                    $table.='<td  class="text-left">'.$erow->ese_mark.'</td>';


                                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                    {
                                        if($erow->ese_mark > 70){$aco=3;}else if($erow->ese_mark > 58){$aco=2;}else if($erow->ese_mark > 50){$aco=1;} else {$aco=0;}

                                        $table.='<td></td>';
                                        $table.='<td  class="text-left">'.$aco.'</td>';

                                        array_push($attarray,$aco);
                                    }

                                    $totalcount = $totalcount+1;
                                    if($erow->ese_mark >= $esetarget)
                                    {
                                        $targetcount = $targetcount + 1;
                                    }
                                }
                            }else{
                              //  echo $row->register_no.'</br>';
                            }
                       }
                }

               /*if($totalcount > 0)
               {
                   if((round($targetcount * 100 / $totalcount)) > 79.99){$att = 3;}
                   else if((round($targetcount * 100 / $totalcount)) > 69.99){$att=2;}
                   else if((round($targetcount * 100 / $totalcount)) > 59.99){$att=1;}

                   $targetp = round($targetcount * 100 / $totalcount);
               }*/

			   if($totalcount > 0)
               {
                   if((round($targetcount * 100 / $totalcount)) > 79.99){$att = 3;}
                   else if((round($targetcount * 100 / $totalcount)) > 69.99){$att=2;}
                   else if((round($targetcount * 100 / $totalcount)) > 59.99){$att=1;}

                   $targetp = round($targetcount * 100 / $totalcount);

                   $data_arr = array('cycle'=>$cycle,'subcode'=>$subject,'program'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section ,'staffid'=>$this->session->userdata('subject_staffid'));
                   $data = array_merge($data_arr, ['category' => 'Esem_targetp' , 'value'=>$targetp]);

                   $this->db->select('*');
                   $this->db->where($data_arr);
                   $this->db->where('category','Esem_targetp');
                   $query=$this->db->get('copo_final_attainment');
                   if($query->num_rows()<=0)
                   {
                        $this->db->insert('copo_final_attainment', $data);
                   }else{
                        $this->db->set($data);
                        $this->db->where($data_arr);
                        $this->db->where('category','Esem_targetp');
                        $this->db->update('copo_final_attainment');
                   }
               }

               if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
               {
                        $table.='<tr> <td ></td></tr>'  ;
                        $table.='<tr>
                                      <td   class="cell-green" colspan="5"> Target for ESE</td>
                                      <td>'.$esetarget.'</td>

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="5"> % of students more than Target</td>
                                      <td>'.$targetp.'</td>

                                  </tr>
                                  <tr>
                                      <td  class="cell-green" colspan="5">Attainment</td>
                                    <td>'.$att.'</td>

                                  </tr>';


                            $table.='</tr>';

                            if($totalcount > 0) {
                                $this->session->set_userdata('E1',$att);
                                $this->session->set_userdata('ew1',$externalw);
                                $this->session->set_userdata('E2',$att);
                                $this->session->set_userdata('ew2',$externalw);
                                $this->session->set_userdata('E3',$att);
                                $this->session->set_userdata('ew3',$externalw);
                                $this->session->set_userdata('E4',$att);
                                $this->session->set_userdata('ew4',$externalw);
                                $this->session->set_userdata('E5',$att);
                                $this->session->set_userdata('ew5',$externalw);
                                if($regulation >= 2021){
                                    $this->session->set_userdata('E6',$att);
                                    $this->session->set_userdata('ew6',$externalw);
                                    $this->session->set_userdata('E7',$att);
                                    $this->session->set_userdata('ew7',$externalw);
                                    $this->session->set_userdata('E8',$att);
                                    $this->session->set_userdata('ew8',$externalw);
                                }
                            }else{
                                $this->session->set_userdata('E1','0');
                                $this->session->set_userdata('ew1','0');
                                $this->session->set_userdata('E2','0');
                                $this->session->set_userdata('ew2','0');
                                $this->session->set_userdata('E3','0');
                                $this->session->set_userdata('ew3','0');
                                $this->session->set_userdata('E4','0');
                                $this->session->set_userdata('ew4','0');
                                $this->session->set_userdata('E5','0');
                                $this->session->set_userdata('ew5','0');
                                $this->session->set_userdata('E6','0');
                                $this->session->set_userdata('ew6','0');
                                $this->session->set_userdata('E7','0');
                                $this->session->set_userdata('ew7','0');
                                $this->session->set_userdata('E8','0');
                                $this->session->set_userdata('ew8','0');
                            }

                 }  else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                {
                  $td6='';
                  if( array_sum($attarray)  > 0)  { $td6.='<td>'.round(array_sum($attarray)/count($attarray),2).'</td>'; }else{$td6.='<td></td>'; }

                        $table.='<tr>
                                    <td  class="cell-blue" colspan="7"> Average Attainment</td>
                                    '.$td6.'
                                </tr>';
                        $table.='</tr>';

                           if($totalcount > 0) {
                                $this->session->set_userdata('E1',round(array_sum($attarray)/count($attarray),2));
                                $this->session->set_userdata('ew1',$externalw);
                                $this->session->set_userdata('E2',round(array_sum($attarray)/count($attarray),2));
                                $this->session->set_userdata('ew2',$externalw);
                                $this->session->set_userdata('E3',round(array_sum($attarray)/count($attarray),2));
                                $this->session->set_userdata('ew3',$externalw);
                                $this->session->set_userdata('E4',round(array_sum($attarray)/count($attarray),2));
                                $this->session->set_userdata('ew4',$externalw);
                                $this->session->set_userdata('E5',round(array_sum($attarray)/count($attarray),2));
                                $this->session->set_userdata('ew5',$externalw);
                                if($regulation >= 2021){
                                    $this->session->set_userdata('E6',round(array_sum($attarray)/count($attarray),2));
                                    $this->session->set_userdata('ew6',$externalw);
                                    $this->session->set_userdata('E7',round(array_sum($attarray)/count($attarray),2));
                                    $this->session->set_userdata('ew7',$externalw);
                                    $this->session->set_userdata('E8',round(array_sum($attarray)/count($attarray),2));
                                    $this->session->set_userdata('ew8',$externalw);
                                }
                            }else{
                                $this->session->set_userdata('E1','0');
                                $this->session->set_userdata('ew1','0');
                                $this->session->set_userdata('E2','0');
                                $this->session->set_userdata('ew2','0');
                                $this->session->set_userdata('E3','0');
                                $this->session->set_userdata('ew3','0');
                                $this->session->set_userdata('E4','0');
                                $this->session->set_userdata('ew4','0');
                                $this->session->set_userdata('E5','0');
                                $this->session->set_userdata('ew5','0');
                                $this->session->set_userdata('E6','0');
                                $this->session->set_userdata('ew6','0');
                                $this->session->set_userdata('E7','0');
                                $this->session->set_userdata('ew7','0');
                                $this->session->set_userdata('E8','0');
                                $this->session->set_userdata('ew8','0');
                            }
                }



                         $table.='<tr colspan="18"><td></td></tr>
                                <td style="display: none;" colspan="3"><b>Prepared By : </b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>Approved By : </b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="3"></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"></td>
                         </tr>

                        <tr>
                                <td style="display: none;" colspan="3"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>'.$hod.'</b></td>
                         </tr>
                        <tr>
                                <td style="display: none;" colspan="3"><b>(Course Incharge)</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>HoD,'.$dept.'</b></td>
                         </tr>';
              // var_dump($qno);
                        $table.='</tr>';
                        $table.='<tr> <td ></td></tr>'  ;


                        $session=date('F Y', strtotime($cycle));
                        $table.='<tfoot>
                         <tr>
                         <button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportESEreport">Export ESEM Report To Excel</button>
                         </tr>
                        </tfoot>';
                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
        }
    }


        public function copo_att_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$internalw,$externalw,$co_array,$CEco1,$CEco2,$CEco3,$CEco4,$CEco5,$CEco6,$CEco7,$CEco8,$labextarray,$labextweightarray,$subcategory,$internalco_no,$externalco_no,$internalco_array,$externalco_array)
    {

      //var_dump(func_get_args());
	  //var_dump($labextarray);
        $branchinfo=$this->GMS->get_branch_info($branch);
        $this->db->select('duration_in_yrs');
        $this->db->from('program');
        $this->db->where('program_id',$branch);
        $queryp=$this->db->get();
        $rowp = $queryp->row();
        $to=$batch + $rowp->duration_in_yrs;
        $b="$batch - $to";

        $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'");
        $this->db->where('cycle_date',$cycle);
        $queryc=$this->db->get('cycle');
        $rowc = $queryc->row();
        if($rowc->month == 'May')
        {
            $y=$rowc->year - 1;
            $a ="$y - $rowc->year";
        }else if($rowc->month == 'November')
        {
            $y=$rowc->year + 1;
            $a ="$rowc->year - $y";
        }

      $t='';
      $tc='';
      $i1=$i2=$i3=$i4=$i5=$i6=$i7=$i8=0;

      $endsem_att1=$endsem_att2=$endsem_att3=$endsem_att4=$endsem_att5=$endsem_att6=$endsem_att7=$endsem_att8=0;

      $ct1=$ct2=$ct3=$ct4=$ct5=$ct6=$ct7=$ct8=0;
      $a1=$a2=$a3=$a4=$a5=$a6=$a7=$a8=0;

      $ia1=$ia2=$ia3=$ia4=$ia5=$ia6=$ia7=$ia8=0;
      $cta1=$cta2=$cta3=$cta4=$cta5=$cta6=$cta7=$cta8=0;
      $aa1=$aa2=$aa3=$aa4=$aa5=$aa6=$aa7=$aa8=0;

      $staffid=$this->session->userdata('subject_staffid');

                if($subjecttype == 'theory')
                {
					/* -----------WORKING CODE CHANGING FOR UPDATES
                     if($externalco_no <= 0)
                     {
                         $x=1;
                         foreach ($co_array as $value)
                         {
                                if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 21;
                                    ${"a$x"}=14;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = $this->session->userdata('A'.$x);
                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 35;
                                    ${"a$x"}=0;

                                    ${"ia$x"}  = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = '-';
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"a$x"} = 35;

                                    ${"ia$x"}  = '-';
                                    ${"aa$x"}  = $this->session->userdata('A'.$x);
                                }

                                $x++;
                         }
                     }

                     if($internalco_no > 0)
                     {
                             $x='';
                            foreach ($internalco_array as $value)
                            {
                                if($value!='')$x= substr($value, -1);
                                if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 53;
                                    ${"a$x"}=42;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = $this->session->userdata('A'.$x);
                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 95;
                                    ${"a$x"}=0;

                                    ${"ia$x"}  = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = '-';
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"a$x"} = 95;

                                    ${"ia$x"}  = '-';
                                    ${"aa$x"}  = $this->session->userdata('A'.$x);
                                }
                                $this->session->set_userdata('ew'.$x,'0');
                                $this->session->set_userdata('E'.$x,'0');
                            }
                     }

                     if($externalco_no > 0)
                     {          $x=0;
                                foreach ($externalco_array as $value)
                                {
                                    if($value)$x= substr($value, -1);
                                    $this->session->set_userdata('ew'.$x,'95');
                                }
                     } */


                         $x=1;
                         foreach ($co_array as $value)
                         {

							 //echo 'co:'.$value.' '.$this->session->userdata('internalw'.$x).' '.$this->session->userdata('assw'.$x).' '.$this->session->userdata('C'.$x). ' '.$this->session->userdata('A'.$x).'</br>';
                                if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 21;
                                    ${"a$x"}=14;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = $this->session->userdata('A'.$x);
									// echo 'co:'.$value.' '.$this->session->userdata('internalw'.$x).' '.$this->session->userdata('assw'.$x).' '.$this->session->userdata('C'.$x). ' '.$this->session->userdata('A'.$x).'</br>';

                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 35;
                                    ${"a$x"}=0;

                                    ${"ia$x"}  = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = '-';
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"a$x"} = 35;

                                    ${"ia$x"}  = '-';
                                    ${"aa$x"}  = $this->session->userdata('A'.$x);
								//	echo 'co:'.$value.' '.$this->session->userdata('internalw'.$x).' '.$this->session->userdata('assw'.$x).' '.$this->session->userdata('C'.$x). ' '.$this->session->userdata('A'.$x).'</br>';


                                }

                                $x++;
                         }


                     if($internalco_no > 0)
                     {
                            $x='';
                            foreach ($internalco_array as $value)
                            {
                                if($value!='')$x= substr($value, -1);
                                if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 53;
                                    ${"a$x"}=42;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = $this->session->userdata('A'.$x);
                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 95;
                                    ${"a$x"}=0;

                                    ${"ia$x"}  = $this->session->userdata('C'.$x);
                                    ${"aa$x"} = '-';
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"a$x"} = 95;

                                    ${"ia$x"}  = '-';
                                    ${"aa$x"}  = $this->session->userdata('A'.$x);
                                }
                                $this->session->set_userdata('ew'.$x,'0');
                                $this->session->set_userdata('E'.$x,'0');
                            }
                     }

                     if($externalco_no > 0)
                     {          $x=0;
                                foreach ($externalco_array as $value)
                                {
                                    if($value)$x= substr($value, -1);
                                    $this->session->set_userdata('ew'.$x,'95');
                                }
                     }

                     $table = '<table>
                            <tr><td style="display: none;" colspan="18"> <b>SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'-'.$section.' Section</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;" colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr><td colspan="8"></td></tr>
                            <tr>
                                <td  class="cell-29" rowspan="2">Course Outcomes</td>
                                <td  class="cell-45" colspan="2">Continous Assessment</td>
                                <td  class="cell-51"  colspan="2">Assignment</td>
                                <!-- <td  class="cell-45">Seminar</td>
                                <td  class="cell-51">Weightage</td> -->
                                <td  class="cell-45"  colspan="2">Course Exit Survey</td>
                                <td  class="cell-51"  colspan="2">End Semester Exam</td>
                                <td  class="cell-39" rowspan="2">Total Weightage</td>
                            </tr>
                            <tr>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>
                                <td class="cell-51">Weightage</td>
                                <td class="cell-51">Attainment</td>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>
                                <td class="cell-51">Weightage</td>
                                <td class="cell-51">Attainment</td>
                            </tr>';
                    $x=1;
                    foreach ($co_array as $value)
                    {
                         $t.='<tr>
                                <td class="cell-29">CO'.$x.'</td>
                                <td bgcolor="#ebf1de">'.${"i$x"} .'%</td>
                                <td>'.${"ia$x"} .'</td>
                                <td bgcolor="#ebf1de">'.${"a$x"} .'%</td>
                                <td>'.${"aa$x"} .'</td>
                                <!-- <td></td>
                                <td bgcolor="#ebf1de"></td> -->
                                <td bgcolor="#ebf1de">5%</td>
                                <td>'.${"CEco$x"} .'</td>
                                <td bgcolor="#ebf1de">'.$this->session->userdata('ew'.$x).'%</td>
                                <td>'.$this->session->userdata('E'.$x).'</td>
                                <td>'.(${"i$x"}+${"a$x"}+$this->session->userdata('ew'.$x)+5).'%</td>
                         </tr>';


                         $x++;
                    }


                        $table .= '<tbody>  '.$t.'';
                        $table.='</tr>';
                        $table.='<tr align ="left"><td colspan="10" align ="left"><u>GAP ANALYSIS:</u></td></tr>';


                        $table.='<tr>
                                <td class="cell-29"> Course Outcomes</td>
                                <td class="cell-green"> CO Attainment </td>
                                <td class="cell-green"> Target for CO-PO </td>
                                <td class="cell-green"> Gap  </td>
                                <td class="cell-green"> Whether CO Attained?   </td>
                                <td class="cell-green" colspan="5"> Gap Analysis  </td>';

                                $t2='';
                                $t3='';
                                $ovatt='';

                        $table.='</tr>';

                        $p=1;
                        $overall_c=0;

                        foreach ($co_array as $value)
                        {
                            ${"c$p"} = (($this->session->userdata('C'.$p)*${"i$p"}/100) + ($this->session->userdata('A'.$p)*${"a$p"}/100) + (5*${"CEco$p"}/100) + ($this->session->userdata('E'.$p)*$this->session->userdata('ew'.$p)/100));
                            if(${"c$p"}-$copotarget>0)${"x$p"}='Y';else ${"x$p"}='N';

                            $t2.='<tr>
                                    <td  class="cell-29">CO'.$p.'</td>
                                    <td>'.round(${"c$p"},2).'</td>
                                    <td>'.$copotarget.'</td>
                                    <td>'.round(${"c$p"}-$copotarget,2).'</td>
                                    <td>'.${"x$p"}.'</td>
                                    <td colspan ="5" bgcolor="#ebf1de"><input class="cinput" type="text" id="g6"></td>
                                   </tr>';
                            $overall_c = $overall_c + ${"c$p"};
                            $p++;
                        }

                        $ovatt.='<td>'.round($overall_c/count($co_array),2).'</td>';

                        $table .= '<tbody>  '.$t2.'
                        <tr>
                            <td class="cell-yellow"> Overall Attainment  </td>
                            '.$ovatt.'
                            <td class="blink" style="color:red;font-size:25px;" colspan="8">Description of Gap Analysis can be done after download.</td></tr>
                        <tr>';
                        $table.='</tr>';
                }
                else if($subjecttype == 'lit1' || $subjecttype == 'lit2' || $subjecttype == 'lit3' || $subjecttype == 'lit4'  || $subjecttype == 'lit5' || $subjecttype == 'lit6' || $subjecttype == 'lit7' || $subjecttype == 'lit8' || $subjecttype == 'lit9' || $subjecttype == 'lit10')
                {
					/* if($externalco_no <= 0)
                     {
                            $x=1;
                            foreach ($co_array as $value)
                            {
                                if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 20;
                                    ${"ct$x"}=20;
                                    ${"a$x"}=5;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 25;
                                    ${"ct$x"}=20;
                                    ${"a$x"}=0;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}='-';
                                }else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 40;
                                    ${"ct$x"}=0;
                                    ${"a$x"}=5;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= '-';
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"ct$x"}=20;
                                    ${"a$x"}=25;

                                    ${"ia$x"} = '-';
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 45;
                                    ${"ct$x"}=0;
                                    ${"a$x"}=0;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= '-';
                                    ${"aa$x"}='-';
                                }else if($this->session->userdata('internalw'.$x)== 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"ct$x"}=0;
                                    ${"a$x"}=45;

                                    ${"ia$x"} = '-';
                                    ${"cta$x"}= '-';
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"ct$x"}=45;
                                    ${"a$x"}=0;

                                    ${"ia$x"} = '-';
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}='-';
                                }
                                $x++;
                            }
                     } */

					$x=1;
					foreach ($co_array as $value)
					{
						if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) > 0)
						{
							${"i$x"} = 20;
							${"ct$x"}=20;
							${"a$x"}=5;

							${"ia$x"} = $this->session->userdata('C'.$x);
							${"cta$x"}= $this->session->userdata('CAT2'.$x);
							${"aa$x"}=$this->session->userdata('A'.$x);
						} else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) == 0)
						{
							${"i$x"} = 25;
							${"ct$x"}=20;
							${"a$x"}=0;

							${"ia$x"} = $this->session->userdata('C'.$x);
							${"cta$x"}= $this->session->userdata('CAT2'.$x);
							${"aa$x"}='-';
						}else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) > 0)
						{
							${"i$x"} = 40;
							${"ct$x"}=0;
							${"a$x"}=5;

							${"ia$x"} = $this->session->userdata('C'.$x);
							${"cta$x"}= '-';
							${"aa$x"}=$this->session->userdata('A'.$x);
						}else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) > 0)
						{
							${"i$x"} = 0;
							${"ct$x"}=20;
							${"a$x"}=25;

							${"ia$x"} = '-';
							${"cta$x"}= $this->session->userdata('CAT2'.$x);
							${"aa$x"}=$this->session->userdata('A'.$x);
						} else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) == 0)
						{
							${"i$x"} = 45;
							${"ct$x"}=0;
							${"a$x"}=0;

							${"ia$x"} = $this->session->userdata('C'.$x);
							${"cta$x"}= '-';
							${"aa$x"}='-';
						}else if($this->session->userdata('internalw'.$x)== 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) > 0)
						{
							${"i$x"} = 0;
							${"ct$x"}=0;
							${"a$x"}=45;

							${"ia$x"} = '-';
							${"cta$x"}= '-';
							${"aa$x"}=$this->session->userdata('A'.$x);
						}else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) == 0)
						{
							${"i$x"} = 0;
							${"ct$x"}=45;
							${"a$x"}=0;

							${"ia$x"} = '-';
							${"cta$x"}= $this->session->userdata('CAT2'.$x);
							${"aa$x"}='-';
						}
						$x++;
					}

                     if($internalco_no > 0)
                     {
                            $x='';
							foreach ($internalco_array as $value)
                            {
                                if($value)$x= substr($value, -1);

                                if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 40;
                                    ${"ct$x"}=40;
                                    ${"a$x"}=15;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 50;
                                    ${"ct$x"}=45;
                                    ${"a$x"}=0;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}='-';
                                }else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 80;
                                    ${"ct$x"}=0;
                                    ${"a$x"}=15;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= '-';
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"ct$x"}=45;
                                    ${"a$x"}=50;

                                    ${"ia$x"} = '-';
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                } else if($this->session->userdata('internalw'.$x) > 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 95;
                                    ${"ct$x"}=0;
                                    ${"a$x"}=0;

                                    ${"ia$x"} = $this->session->userdata('C'.$x);
                                    ${"cta$x"}= '-';
                                    ${"aa$x"}='-';
                                }else if($this->session->userdata('internalw'.$x)== 0 && $this->session->userdata('catII'.$x) == 0  && $this->session->userdata('assw'.$x) > 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"ct$x"}=0;
                                    ${"a$x"}=95;

                                    ${"ia$x"} = '-';
                                    ${"cta$x"}= '-';
                                    ${"aa$x"}=$this->session->userdata('A'.$x);
                                }else if($this->session->userdata('internalw'.$x) == 0 && $this->session->userdata('catII'.$x) > 0  && $this->session->userdata('assw'.$x) == 0)
                                {
                                    ${"i$x"} = 0;
                                    ${"ct$x"}=95;
                                    ${"a$x"}=0;

                                    ${"ia$x"} = '-';
                                    ${"cta$x"}= $this->session->userdata('CAT2'.$x);
                                    ${"aa$x"}='-';
                                }
                                $this->session->set_userdata('ew'.$x,'0');
                                $this->session->set_userdata('E'.$x,'0');
                            }
                     }

                     if($externalco_no > 0)
                     {
                                $x='';
								foreach ($externalco_array as $value)
                                {
                                    if($value)$x= substr($value, -1);
                                    $this->session->set_userdata('ew'.$x,'95');
                                }
                     }

                     $table = '<table>
                                                      <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr><td colspan="8"></td></tr>
                            <tr>
                                <td  class="cell-29" rowspan="2">Course Outcomes</td>
                                <td  class="cell-45" colspan="2">Continous Assessment</td>
                                <td  class="cell-51" colspan="2">CAT-II</td>
                                <td  class="cell-45" colspan="2">Assignment</td>
                                <!--<td  class="cell-45">Seminar</td>
                                <td  class="cell-51">Weightage</td>-->
                                <td  class="cell-51"  colspan="2">Course Exit Survey</td>
                                <td  class="cell-45" colspan="2">End Semester Exam</td>
                                <td  class="cell-39" rowspan="2">Total Weightage</td>
                            </tr>
                            <tr>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>
                                <td class="cell-51">Weightage</td>
                                <td class="cell-51">Attainment</td>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>
                                <td class="cell-51">Weightage</td>
                                <td class="cell-51">Attainment</td>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>

                            </tr>';

                            $perc_type = substr($subcategory, 3,1);
                            if($perc_type=='t')
                            {
                                $perc_t = substr($subcategory, -2);
                                $perc_l = 50-$perc_t;
                            }else if($perc_type == 'l')
                            {
                                $perc_l = substr($subcategory, -2);
                                $perc_t = 50-$perc_l;
                            }

                    $x=1;
                    foreach ($co_array as $value)
                    {
                        if($perc_t == 0) ${"endsem_att$x"}=$labextarray["$value"];
                        else if($perc_l == 0) ${"endsem_att$x"}=$this->session->userdata('E'.$x);
                        else {
                            if(is_numeric($this->session->userdata('E'.$x)) && is_numeric($perc_t) && is_numeric($labextarray["$value"]) && is_numeric($perc_l)){
                              ${"endsem_att$x"}=(($this->session->userdata('E'.$x)*$perc_t/100)+($labextarray["$value"]*$perc_l/100));
                            }else{
                              ${"endsem_att$x"}=0;
                            }
                        }

                          //echo $value.' '.$this->session->userdata('E'.$x) .' '.$perc_t.' '.$labextarray["$value"].' '.$perc_l.'</br>';


                        $tc.='  <tr>
                                <td  class="cell-29">CO'.$x.'</td>
                                <td bgcolor="#ebf1de">'.${"i$x"}.'%</td>
                                <td>'.${"ia$x"}.'</td>
                                <td bgcolor="#ebf1de">'.${"ct$x"}.'%</td>
                                <td>'.${"cta$x"}.'</td>
                                <td bgcolor="#ebf1de">'.${"a$x"}.'%</td>
                                <td>'.${"aa$x"}.'</td>
                                <!-- <td></td>
                                <td bgcolor="#ebf1de"></td> -->
                                <td bgcolor="#ebf1de">5%</td>
                                <td>'.${"CEco$x"}.'</td>
                                <td bgcolor="#ebf1de">'.$this->session->userdata('ew'.$x).'%</td>
                                <td>'.${"endsem_att$x"}.'</td>
                                <td>'.(${"i$x"}+${"ct$x"}+${"a$x"}+$this->session->userdata('ew'.$x)+5).'%</td>
                                </tr>';

                                $x++;

                    }


                        $table .= '<tbody>  '.$tc.'';
                        $table.='</tr>';
                        $table.='<tr align ="left"><td colspan="10" align ="left"><u>GAP ANALYSIS:</u></td></tr>';

                        $table.='<tr>
                                <td class="cell-29"> Course Outcomes</td>
                                <td class="cell-green"> CO Attainment </td>
                                <td class="cell-green"> Target for CO-PO </td>
                                <td class="cell-green"> Gap  </td>
                                <td class="cell-green"> Whether CO Attained?   </td>
                                <td class="cell-green" colspan="5"> Gap Analysis  </td>';



                                $t2='';
                                $t3='';
                                $ovatt='';

                        $table.='</tr>';

                        $p=1;
                        $overall_c=0;

                        foreach ($co_array as $value)
                        {
                          //  ${"c$p"} = (($this->session->userdata('C'.$p)*${"i$p"}/100) + ($labextarray["$value"]*$labextweightarray["$value"]/100) + ($this->session->userdata('A'.$p)*${"a$p"}/100) + (5*${"CEco$p"}/100) + ($this->session->userdata('E'.$p)*$this->session->userdata('ew'.$p)/100));
                           if(is_numeric(${"endsem_att$p"})){
                             ${"c$p"} = (($this->session->userdata('C'.$p)*${"i$p"}/100) + ($this->session->userdata('CAT2'.$p)*${"ct$p"}/100) + (${"endsem_att$p"}*$this->session->userdata('ew'.$p)/100) + ($this->session->userdata('A'.$p)*${"a$p"}/100) + (5*${"CEco$p"}/100));

                           }else{
                              ${"c$p"} =0;
                           }
                           if(is_numeric(${"c$p"})){
                               if(${"c$p"}-$copotarget>=0)${"x$p"}='Y';else ${"x$p"}='N';
                           }else{
                             ${"x$p"}=0;
                           }



                            $t2.='<tr>
                                    <td  class="cell-29">CO'.$p.'</td>
                                    <td>'.round(${"c$p"},2).'</td>
                                    <td>'.$copotarget.'</td>
                                    <td>'.round(${"c$p"}-$copotarget,2).'</td>
                                    <td>'.${"x$p"}.'</td>
                                    <td colspan ="5" bgcolor="#ebf1de"><input class="cinput" type="text" id="g6"></td>
                                   </tr>';
                            $overall_c = $overall_c + ${"c$p"};
                            $p++;
                        }

                        $ovatt.='<td>'.round($overall_c/count($co_array),2).'</td>';

                        $table .= '<tbody>  '.$t2.'
                        <tr>
                            <td class="cell-yellow"> Overall Attainment  </td>
                            '.$ovatt.'
                            <td class="blink" style="color:red;font-size:25px;" colspan="8">Description of Gap Analysis can be done after download.</td></tr>
                        <tr>';
                        $table.='</tr>';
                }else if($subjecttype == 'lab' || $subjecttype == 'project')
                {
                     $i1=$i2=$i3=$i4=$i5=$i6=$i7=$i8 = 55;
                     $a1=$a2=$a3=$a4=$a5=$a6=$a7=$a8 = 40;

                     $x='';
                     foreach ($co_array as $value)
                     {
                        if($value!='')$x= substr($value, -1);
                        ${"ia$x"} = $this->session->userdata('LAB_i'.$x);
                     }

                     if($internalco_no > 0)
                     {      $x='';
                            foreach ($internalco_array as $value)
                            {
                                if($value!='')$x= substr($value, -1);

                                ${"i$x"} = 95;
                                ${"a$x"}=0;

                                ${"ia$x"} = $this->session->userdata('LAB_i'.$x);
                                ${"aa$x"}='-';
                            }
                     }

                     if($externalco_no > 0)
                     {      $x='';
                            foreach ($externalco_array as $value)
                            {
                                if($value!='')$x= substr($value, -1);

                                ${"i$x"} = 0;
                                ${"a$x"}=95;

                                ${"ia$x"} = '-';
								${"aa$x"}= $this->session->userdata('LAB_e'.$x);
                               // ${"aa$x"}=$labextweightarray["$value"];
                            }
                     }


                     $table = '<table>
                                                      <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr><td colspan="8"></td></tr>
                            <tr>
                                <td  class="cell-29" rowspan="2">Course Outcomes</td>
                                <td  class="cell-45" colspan="2">Conduct of Expts</td>
                                <td  class="cell-51" colspan="2">Course Exit Survey</td>
                                <td  class="cell-45" colspan="2">Semester End Exam</td>
                                <td  class="cell-39" rowspan="2">Total Weightage</td>
                            </tr>

                            <tr>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>
                                <td class="cell-51">Weightage</td>
                                <td class="cell-51">Attainment</td>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>

                            </tr>';


                        $x=1;
                        foreach ($co_array as $value)
                        {
                            $tc.='  <tr>
                                    <td  class="cell-29">CO'.$x.'</td>
                                    <!-- <td bgcolor="#ebf1de">'.$this->session->userdata('labw'.$x).'%</td> -->
                                    <td bgcolor="#ebf1de">'.${"i$x"}.'%</td>
                                    <td>'.${"ia$x"}.'</td>
                                    <td>5%</td>
                                    <td>'.${"CEco$x"}.'</td>
                                    <td bgcolor="#ebf1de">'.${"a$x"}.'%</td>
                                    <td name="ext'.$x.'" id="ext'.$x.'"></td>
                                    <!--  <td>'.($this->session->userdata('labw'.$x)+$labextweightarray["$value"]+5).'%</td>  -->
                                    <td>'.(${"i$x"}+${"a$x"}+5).'%</td>
                                    </tr>';

                                    $x++;
                        }


                        $table .= '<tbody>  '.$tc.'';
                        $table.='</tr>';

                        $table.='<tr align ="left"><td colspan="10" align ="left"><u>GAP ANALYSIS:</u></td></tr>';

                                $table.='<tr>
                                <td class="cell-29"> Course Outcomes</td>
                                <td class="cell-green"> CO Attainment </td>
                                <td class="cell-green"> Target for CO-PO </td>
                                <td class="cell-green"> Gap  </td>
                                <td class="cell-green"> Whether CO Attained?   </td>
                                <td class="cell-green" colspan="5"> Gap Analysis  </td>';


                                $t2='';
                                $t3='';
                                $ovatt='';

                        $table.='</tr>';

                        $p=1;
                        $overall_c=0;

                        foreach ($co_array as $value)
                        {

							/*if($subject=='UIT2311'){

								   echo 'internal-'.$this->session->userdata('LAB_i'.$p).'<br>';
                            echo 'internalw-'.$this->session->userdata('labw'.$p).'<br>';
                            echo 'internalp- '.${"i$p"}.'<br>';
                          //  echo 'external-'.$labextarray["$value"].'<br>';
                          //  echo 'externalp-'.$labextweightarray["$value"];
						   echo 'external-'.$this->session->userdata('LAB_e'.$p).'<br>';
                            echo 'externalw-'.$this->session->userdata('labew'.$p).'<br>';
                            echo 'externalp-'.${"a$p"}.'<br>';
                            echo 'course-'.${"CEco$p"}.'<br>';

							}*/


                            ${"c$p"} = (($this->session->userdata('LAB_i'.$p)*${"i$p"}/100) + ($this->session->userdata('LAB_e'.$p)*${"a$p"}/100) + (5*${"CEco$p"}/100));
                            if(number_format(${"c$p"}-$copotarget,2)>=0)${"x$p"}='Y';else ${"x$p"}='N';

                            $gap = number_format(${"c$p"} - $copotarget,2);

                           // substr($gap, -3)=='.00' ? $gap=0 : $gap=$gap;


                            $t2.='<tr>
                                    <td  class="cell-29">CO'.$p.'</td>
                                    <td>'.round(${"c$p"},2).'</td>
                                    <td>'.$copotarget.'</td>
                                    <td>'. round($gap,2).'</td>
                                    <td>'.${"x$p"}.'</td>
                                    <td colspan ="5" bgcolor="#ebf1de"><input class="cinput" type="text" id="g6"></td>
                                   </tr>';
                            $overall_c = $overall_c + ${"c$p"};
                            $p++;
                        }

                        $ovatt.='<td>'.round($overall_c/count($co_array),2).'</td>';

                        $table .= '<tbody>  '.$t2.'
                        <tr>
                            <td class="cell-yellow"> Overall Attainment  </td>
                            '.$ovatt.'
                            <td class="blink" style="color:red;font-size:25px;" colspan="8">Description of Gap Analysis can be done after download.</td></tr>
                        <tr>';
                        $table.='</tr>';
                }
                /*else if($subjecttype == 'lab')
                {


                    $table = '<table>
                                                      <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr><td colspan="8"></td></tr>
                            <tr>
                                <td  class="cell-29" rowspan="2">Course Outcomes</td>
                                <td  class="cell-45" colspan="2">Conduct of Expts</td>
                                <td  class="cell-51" colspan="2">Semester End Exam</td>
                                <td  class="cell-39" rowspan="2">Total Weightage</td>
                            </tr>

                            <tr>
                                <td class="cell-45">Weightage</td>
                                <td class="cell-45">Attainment</td>
                                <td class="cell-51">Weightage</td>
                                <td class="cell-51">Attainment</td>

                            </tr>';


                        $x=1;
                        foreach ($co_array as $value)
                        {
                            $tc.='  <tr>
                                    <td  class="cell-29">CO'.$x.'</td>
                                    <td bgcolor="#ebf1de">'.$this->session->userdata('labw'.$x).'%</td>
                                    <td>'.$this->session->userdata('LAB_i'.$x).'</td>
                                    <td bgcolor="#ebf1de">'.$labextweightarray["$value"].'%</td>
                                    <td name="ext'.$x.'" id="ext'.$x.'"></td>
                                    <td>'.($this->session->userdata('labw'.$x)+$labextweightarray["$value"]).'%</td>
                                    </tr>';

                                    $x++;
                        }


                        $table .= '<tbody>  '.$tc.'';
                        $table.='</tr>';

                        $table.='<tr align ="left"><td colspan="10" align ="left"><u>GAP ANALYSIS:</u></td></tr>';

                                $table.='<tr>
                                <td class="cell-29"> Course Outcomes</td>
                                <td class="cell-green"> CO Attainment </td>
                                <td class="cell-green"> Target for CO-PO </td>
                                <td class="cell-green"> Gap  </td>
                                <td class="cell-green"> Whether CO Attained?   </td>
                                <td class="cell-green" colspan="5"> Gap Analysis  </td>';


                                $t2='';
                                $t3='';
                                $ovatt='';

                        $table.='</tr>';

                        $p=1;
                        $overall_c=0;

                        foreach ($co_array as $value)
                        {
                          echo 'internal-'.$this->session->userdata('LAB_i'.$p);
                            echo 'internalp-'.$this->session->userdata('labw'.$p);
                            echo 'external-'.$labextarray["$value"];
                            echo 'externalp-'.$labextweightarray["$value"];

                            ${"c$p"} = (($this->session->userdata('LAB_i'.$p)*$this->session->userdata('labw'.$p)/100) + ($labextarray["$value"]*$labextweightarray["$value"]/100));
                            if(${"c$p"}-$copotarget>0)${"x$p"}='Y';else ${"x$p"}='N';

                            $t2.='<tr>
                                    <td  class="cell-29">CO'.$p.'</td>
                                    <td>'.round(${"c$p"},2).'</td>
                                    <td>'.$copotarget.'</td>
                                    <td>'.round(${"c$p"}-$copotarget,2).'</td>
                                    <td>'.${"x$p"}.'</td>
                                    <td colspan ="5" bgcolor="#ebf1de"><input class="cinput" type="text" id="g6"></td>
                                   </tr>';
                            $overall_c = $overall_c + ${"c$p"};
                            $p++;
                        }

                        $ovatt.='<td>'.round($overall_c/count($co_array),2).'</td>';

                        $table .= '<tbody>  '.$t2.'
                        <tr>
                            <td class="cell-yellow"> Overall Attainment  </td>
                            '.$ovatt.'
                            <td class="blink" style="color:red;font-size:25px;" colspan="8">Description of Gap Analysis can be done after download.</td></tr>
                        <tr>';
                        $table.='</tr>';
                }  */




            $d1=$d2=$d3=$d4=$d5=$d6=$d7=$d8=$att=$at1=$at2=$at3=$at4=$at5=$at6=$at7=$at8=$at9=$at10=$at11=$at12=$ats1=$ats2=$ats3=$avstrength=$sumstrength='';

            $a1=$a2=$a3=$a4=$a5=$a6=$a7=$a8=$a9=$a10=$a11=$a12=$as1=$as2=$as3=0;
            $b1=$b2=$b3=$b4=$b5=$b6=$b7=$b8=$b9=$b10=$b11=$b12=$bs1=$bs2=$bs3=0;

            $data = array('regulation'=>$regulation,'program'=>$branch,'subcode'=>$subject);
            $this->db->select('IFNULL(ROUND(AVG(NULLIF(PO1,0)),2),"0.00") as avg1, IFNULL(ROUND(SUM(PO1),2),"0.00") as sum1,IFNULL(ROUND(AVG(NULLIF(PO2,0)),2),"0.00") as avg2,
			IFNULL(ROUND(SUM(PO2),2),"0.00") as sum2,IFNULL(ROUND(AVG(NULLIF(PO3,0)),2),"0.00") as avg3, IFNULL(ROUND(SUM(PO3),2),"0.00") as sum3,
			IFNULL(ROUND(AVG(NULLIF(PO4,0)),2),"0.00") as avg4, IFNULL(ROUND(SUM(PO4),2),"0.00") as sum4,IFNULL(ROUND(AVG(NULLIF(PO5,0)),2),"0.00") as avg5,
			IFNULL(ROUND(SUM(PO5),2),"0.00") as sum5,IFNULL(ROUND(AVG(NULLIF(PO6,0)),2),"0.00") as avg6, IFNULL(ROUND(SUM(PO6),2),"0.00") as sum6,
			IFNULL(ROUND(AVG(NULLIF(PO7,0)),2),"0.00") as avg7, IFNULL(ROUND(SUM(PO7),2),"0.00") as sum7,IFNULL(ROUND(AVG(NULLIF(PO8,0)),2),"0.00") as avg8,
			IFNULL(ROUND(SUM(PO8),2),"0.00") as sum8,IFNULL(ROUND(AVG(NULLIF(PO9,0)),2),"0.00") as avg9, IFNULL(ROUND(SUM(PO9),2),"0.00") as sum9,
			IFNULL(ROUND(AVG(NULLIF(PO10,0)),2),"0.00") as avg10, IFNULL(ROUND(SUM(PO10),2),"0.00") as sum10,IFNULL(ROUND(AVG(NULLIF(PO11,0)),2),"0.00") as avg11,
			IFNULL(ROUND(SUM(PO11),2),"0.00") as sum11,IFNULL(ROUND(AVG(NULLIF(PO12,0)),2),"0.00") as avg12, IFNULL(ROUND(SUM(PO12),2),"0.00") as sum12,
			IFNULL(ROUND(AVG(NULLIF(PSO1,0)),2),"0.00") as avgs1, IFNULL(ROUND(SUM(PSO1),2),"0.00") as sums1,IFNULL(ROUND(AVG(NULLIF(PSO2,0)),2),"0.00") as avgs2,
			IFNULL(ROUND(SUM(PSO2),2),"0.00") as sums2,IFNULL(ROUND(AVG(NULLIF(PSO3,0)),2),"0.00") as avgs3, IFNULL(ROUND(SUM(PSO3),2),"0.00") as sums3');
		   $this->db->where($data);
            $queryas=$this->db->get('copo');
            $rowas=$queryas->row();

            $this->db->select('*');
            $this->db->where($data);
            $queryc=$this->db->get('copo');
            foreach($queryc->result() as $rowc)
            {
                if($rowc->co == 'CO1')
                {
                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                    {
                        $d1.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>';
                    }else if($branchinfo['degree'] == 'M.B.A.' )
					{
						$d1.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>
                        <td>'.$rowc->po7.'</td>
                        <td>'.$rowc->po8.'</td>
                        <td>'.$rowc->po9.'</td>
                        <td>'.$rowc->po10.'</td>';
                    }else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                    {
                        $d1.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>
                        <td>'.$rowc->po7.'</td>
                        <td>'.$rowc->po8.'</td>
                        <td>'.$rowc->po9.'</td>
                        <td>'.$rowc->po10.'</td>
                        <td>'.$rowc->po11.'</td>
                        <td>'.$rowc->po12.'</td>
                        <td>'.$rowc->pso1.'</td>
                        <td>'.$rowc->pso2.'</td>
                        <td>'.$rowc->pso3.'</td>';
                    }
                    $a1 = $a1 + ($c1 * $rowc->po1);
                    $a2 = $a2 + ($c1 * $rowc->po2);
                    $a3 = $a3 + ($c1 * $rowc->po3);
                    $a4 = $a4 + ($c1 * $rowc->po4);
                    $a5 = $a5 + ($c1 * $rowc->po5);
                    $a6 = $a6 + ($c1 * $rowc->po6);
                    $a7 = $a7 + ($c1 * $rowc->po7);
                    $a8 = $a8 + ($c1 * $rowc->po8);
                    $a9 = $a9 + ($c1 * $rowc->po9);
                    $a10 = $a10 + ($c1 * $rowc->po10);
                    $a11 = $a11 + ($c1 * $rowc->po11);
                    $a12 = $a12 + ($c1 * $rowc->po12);
                    $as1 = $as1 + ($c1 * $rowc->pso1);
                    $as2 = $as2 + ($c1 * $rowc->pso2);
                    $as3 = $as3 + ($c1 * $rowc->pso3);
                }

                if($rowc->co == 'CO2')
                {
                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                    {
                        $d2.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>';
                    }else if($branchinfo['degree'] == 'M.B.A.' )
					{
						$d2.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>
                        <td>'.$rowc->po7.'</td>
                        <td>'.$rowc->po8.'</td>
                        <td>'.$rowc->po9.'</td>
                        <td>'.$rowc->po10.'</td>';
					}else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                    {
                        $d2.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>
                        <td>'.$rowc->po7.'</td>
                        <td>'.$rowc->po8.'</td>
                        <td>'.$rowc->po9.'</td>
                        <td>'.$rowc->po10.'</td>
                        <td>'.$rowc->po11.'</td>
                        <td>'.$rowc->po12.'</td>
                        <td>'.$rowc->pso1.'</td>
                        <td>'.$rowc->pso2.'</td>
                        <td>'.$rowc->pso3.'</td>';
                    }

                    $a1 = $a1 + ($c2 * $rowc->po1);
                    $a2 = $a2 + ($c2 * $rowc->po2);
                    $a3 = $a3 + ($c2 * $rowc->po3);
                    $a4 = $a4 + ($c2 * $rowc->po4);
                    $a5 = $a5 + ($c2 * $rowc->po5);
                    $a6 = $a6 + ($c2 * $rowc->po6);
                    $a7 = $a7 + ($c2 * $rowc->po7);
                    $a8 = $a8 + ($c2 * $rowc->po8);
                    $a9 = $a9 + ($c2 * $rowc->po9);
                    $a10 = $a10 + ($c2 * $rowc->po10);
                    $a11 = $a11 + ($c2 * $rowc->po11);
                    $a12 = $a12 + ($c2 * $rowc->po12);
                    $as1 = $as1 + ($c2 * $rowc->pso1);
                    $as2 = $as2 + ($c2 * $rowc->pso2);
                    $as3 = $as3 + ($c2 * $rowc->pso3);
                }

                if($rowc->co == 'CO3')
                {
                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                   {
                        $d3.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>';
                    }else if($branchinfo['degree'] == 'M.B.A.' )
					{
						$d3.='<td>'.$rowc->po1.'</td>
						<td>'.$rowc->po2.'</td>
						<td>'.$rowc->po3.'</td>
						<td>'.$rowc->po4.'</td>
						<td>'.$rowc->po5.'</td>
						<td>'.$rowc->po6.'</td>
						<td>'.$rowc->po7.'</td>
						<td>'.$rowc->po8.'</td>
						<td>'.$rowc->po9.'</td>
						<td>'.$rowc->po10.'</td>';
					}else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                    {
                        $d3.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>
                        <td>'.$rowc->po7.'</td>
                        <td>'.$rowc->po8.'</td>
                        <td>'.$rowc->po9.'</td>
                        <td>'.$rowc->po10.'</td>
                        <td>'.$rowc->po11.'</td>
                        <td>'.$rowc->po12.'</td>
                        <td>'.$rowc->pso1.'</td>
                        <td>'.$rowc->pso2.'</td>
                        <td>'.$rowc->pso3.'</td>';
                    }

                    $a1 = $a1 + ($c3 * $rowc->po1);
                    $a2 = $a2 + ($c3 * $rowc->po2);
                    $a3 = $a3 + ($c3 * $rowc->po3);
                    $a4 = $a4 + ($c3 * $rowc->po4);
                    $a5 = $a5 + ($c3 * $rowc->po5);
                    $a6 = $a6 + ($c3 * $rowc->po6);
                    $a7 = $a7 + ($c3 * $rowc->po7);
                    $a8 = $a8 + ($c3 * $rowc->po8);
                    $a9 = $a9 + ($c3 * $rowc->po9);
                    $a10 = $a10 + ($c3 * $rowc->po10);
                    $a11 = $a11 + ($c3 * $rowc->po11);
                    $a12 = $a12 + ($c3 * $rowc->po12);
                    $as1 = $as1 + ($c3 * $rowc->pso1);
                    $as2 = $as2 + ($c3 * $rowc->pso2);
                    $as3 = $as3 + ($c3 * $rowc->pso3);
                }

                if($rowc->co == 'CO4')
                {
                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                    {
                        $d4.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>';
                    }else if($branchinfo['degree'] == 'M.B.A.' )
					{
						 $d4.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>
                        <td>'.$rowc->po7.'</td>
                        <td>'.$rowc->po8.'</td>
                        <td>'.$rowc->po9.'</td>
                        <td>'.$rowc->po10.'</td>';
					}else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                    {
                        $d4.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>
                        <td>'.$rowc->po7.'</td>
                        <td>'.$rowc->po8.'</td>
                        <td>'.$rowc->po9.'</td>
                        <td>'.$rowc->po10.'</td>
                        <td>'.$rowc->po11.'</td>
                        <td>'.$rowc->po12.'</td>
                        <td>'.$rowc->pso1.'</td>
                        <td>'.$rowc->pso2.'</td>
                        <td>'.$rowc->pso3.'</td>';
                    }

                    $a1 = $a1 + ($c4 * $rowc->po1);
                    $a2 = $a2 + ($c4 * $rowc->po2);
                    $a3 = $a3 + ($c4 * $rowc->po3);
                    $a4 = $a4 + ($c4 * $rowc->po4);
                    $a5 = $a5 + ($c4 * $rowc->po5);
                    $a6 = $a6 + ($c4 * $rowc->po6);
                    $a7 = $a7 + ($c4 * $rowc->po7);
                    $a8 = $a8 + ($c4 * $rowc->po8);
                    $a9 = $a9 + ($c4 * $rowc->po9);
                    $a10 = $a10 + ($c4 * $rowc->po10);
                    $a11 = $a11 + ($c4 * $rowc->po11);
                    $a12 = $a12 + ($c4 * $rowc->po12);
                    $as1 = $as1 + ($c4 * $rowc->pso1);
                    $as2 = $as2 + ($c4 * $rowc->pso2);
                    $as3 = $as3 + ($c4 * $rowc->pso3);
                }

                if($rowc->co == 'CO5')
                {
                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                    {
                        $d5.='<td>'.$rowc->po1.'</td>
                        <td>'.$rowc->po2.'</td>
                        <td>'.$rowc->po3.'</td>
                        <td>'.$rowc->po4.'</td>
                        <td>'.$rowc->po5.'</td>
                        <td>'.$rowc->po6.'</td>';
                    }else if($branchinfo['degree'] == 'M.B.A.' )
					{
					    $d5.='<td>'.$rowc->po1.'</td>
						<td>'.$rowc->po2.'</td>
						<td>'.$rowc->po3.'</td>
						<td>'.$rowc->po4.'</td>
						<td>'.$rowc->po5.'</td>
						<td>'.$rowc->po6.'</td>
						<td>'.$rowc->po7.'</td>
						<td>'.$rowc->po8.'</td>
						<td>'.$rowc->po9.'</td>
						<td>'.$rowc->po10.'</td>';
					}else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                    {
						$d5.='<td>'.$rowc->po1.'</td>
						<td>'.$rowc->po2.'</td>
						<td>'.$rowc->po3.'</td>
						<td>'.$rowc->po4.'</td>
						<td>'.$rowc->po5.'</td>
						<td>'.$rowc->po6.'</td>
						<td>'.$rowc->po7.'</td>
						<td>'.$rowc->po8.'</td>
						<td>'.$rowc->po9.'</td>
						<td>'.$rowc->po10.'</td>
						<td>'.$rowc->po11.'</td>
						<td>'.$rowc->po12.'</td>
						<td>'.$rowc->pso1.'</td>
						<td>'.$rowc->pso2.'</td>
						<td>'.$rowc->pso3.'</td>';
                    }

                    $a1 = $a1 + ($c5 * $rowc->po1);
                    $a2 = $a2 + ($c5 * $rowc->po2);
                    $a3 = $a3 + ($c5 * $rowc->po3);
                    $a4 = $a4 + ($c5 * $rowc->po4);
                    $a5 = $a5 + ($c5 * $rowc->po5);
                    $a6 = $a6 + ($c5 * $rowc->po6);
                    $a7 = $a7 + ($c5 * $rowc->po7);
                    $a8 = $a8 + ($c5 * $rowc->po8);
                    $a9 = $a9 + ($c5 * $rowc->po9);
                    $a10 = $a10 + ($c5 * $rowc->po10);
                    $a11 = $a11 + ($c5 * $rowc->po11);
                    $a12 = $a12 + ($c5 * $rowc->po12);
                    $as1 = $as1 + ($c5 * $rowc->pso1);
                    $as2 = $as2 + ($c5 * $rowc->pso2);
                    $as3 = $as3 + ($c5 * $rowc->pso3);
                }

               // if($co6_status == 1)
              //  {
                    if($rowc->co == 'CO6')
                    {
                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                        {
                            $d6.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>';
                        }else if($branchinfo['degree'] == 'M.B.A.' )
                        {
                            $d6.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>
                            <td>'.$rowc->po7.'</td>
                            <td>'.$rowc->po8.'</td>
                            <td>'.$rowc->po9.'</td>
                            <td>'.$rowc->po10.'</td>';
                        }else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                        {
                            $d6.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>
                            <td>'.$rowc->po7.'</td>
                            <td>'.$rowc->po8.'</td>
                            <td>'.$rowc->po9.'</td>
                            <td>'.$rowc->po10.'</td>
                            <td>'.$rowc->po11.'</td>
                            <td>'.$rowc->po12.'</td>
                            <td>'.$rowc->pso1.'</td>
                            <td>'.$rowc->pso2.'</td>
                            <td>'.$rowc->pso3.'</td>';
                        }

                        $a1 = $a1 + ($c6 * $rowc->po1);
                        $a2 = $a2 + ($c6 * $rowc->po2);
                        $a3 = $a3 + ($c6 * $rowc->po3);
                        $a4 = $a4 + ($c6 * $rowc->po4);
                        $a5 = $a5 + ($c6 * $rowc->po5);
                        $a6 = $a6 + ($c6 * $rowc->po6);
                        $a7 = $a7 + ($c6 * $rowc->po7);
                        $a8 = $a8 + ($c6 * $rowc->po8);
                        $a9 = $a9 + ($c6 * $rowc->po9);
                        $a10 = $a10 + ($c6 * $rowc->po10);
                        $a11 = $a11 + ($c6 * $rowc->po11);
                        $a12 = $a12 + ($c6 * $rowc->po12);
                        $as1 = $as1 + ($c6 * $rowc->pso1);
                        $as2 = $as2 + ($c6 * $rowc->pso2);
                        $as3 = $as3 + ($c6 * $rowc->pso3);
                    }

                    if($rowc->co == 'CO7')
                    {
                        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                        {
                            $d7.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po7.'</td>';
                        }else if($branchinfo['degree'] == 'M.B.A.' )
                        {
                             $d7.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>
                            <td>'.$rowc->po7.'</td>
                            <td>'.$rowc->po8.'</td>
                            <td>'.$rowc->po9.'</td>
                            <td>'.$rowc->po10.'</td>';
                        }else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                        {
                            $d7.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>
                            <td>'.$rowc->po7.'</td>
                            <td>'.$rowc->po8.'</td>
                            <td>'.$rowc->po9.'</td>
                            <td>'.$rowc->po10.'</td>
                            <td>'.$rowc->po11.'</td>
                            <td>'.$rowc->po12.'</td>
                            <td>'.$rowc->pso1.'</td>
                            <td>'.$rowc->pso2.'</td>
                            <td>'.$rowc->pso3.'</td>';
                        }

                        $a1 = $a1 + ($c7 * $rowc->po1);
                        $a2 = $a2 + ($c7 * $rowc->po2);
                        $a3 = $a3 + ($c7 * $rowc->po3);
                        $a4 = $a4 + ($c7 * $rowc->po4);
                        $a5 = $a5 + ($c7 * $rowc->po5);
                        $a6 = $a6 + ($c7 * $rowc->po6);
                        $a7 = $a7 + ($c7 * $rowc->po7);
                        $a8 = $a8 + ($c7 * $rowc->po8);
                        $a9 = $a9 + ($c7 * $rowc->po9);
                        $a10 = $a10 + ($c7 * $rowc->po10);
                        $a11 = $a11 + ($c7 * $rowc->po11);
                        $a12 = $a12 + ($c7 * $rowc->po12);
                        $as1 = $as1 + ($c7 * $rowc->pso1);
                        $as2 = $as2 + ($c7 * $rowc->pso2);
                        $as3 = $as3 + ($c7 * $rowc->pso3);
                    }

                    if($rowc->co == 'CO8')
                    {
                        if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                        {
                            $d8.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>';
                        }else if($branchinfo['degree'] == 'M.B.A.' )
                        {
                            $d8.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>
                            <td>'.$rowc->po7.'</td>
                            <td>'.$rowc->po8.'</td>
                            <td>'.$rowc->po9.'</td>
                            <td>'.$rowc->po10.'</td>
                            <td>'.$rowc->po11.'</td>
                            <td>'.$rowc->po12.'</td>
                            <td>'.$rowc->pso1.'</td>
                            <td>'.$rowc->pso2.'</td>
                            <td>'.$rowc->pso3.'</td>';
                        }else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                        {
                            $d8.='<td>'.$rowc->po1.'</td>
                            <td>'.$rowc->po2.'</td>
                            <td>'.$rowc->po3.'</td>
                            <td>'.$rowc->po4.'</td>
                            <td>'.$rowc->po5.'</td>
                            <td>'.$rowc->po6.'</td>
                            <td>'.$rowc->po7.'</td>
                            <td>'.$rowc->po8.'</td>
                            <td>'.$rowc->po9.'</td>
                            <td>'.$rowc->po10.'</td>
                            <td>'.$rowc->po11.'</td>
                            <td>'.$rowc->po12.'</td>
                            <td>'.$rowc->pso1.'</td>
                            <td>'.$rowc->pso2.'</td>
                            <td>'.$rowc->pso3.'</td>';
                        }

                        $a1 = $a1 + ($c8 * $rowc->po1);
                        $a2 = $a2 + ($c8 * $rowc->po2);
                        $a3 = $a3 + ($c8 * $rowc->po3);
                        $a4 = $a4 + ($c8 * $rowc->po4);
                        $a5 = $a5 + ($c8 * $rowc->po5);
                        $a6 = $a6 + ($c8 * $rowc->po6);
                        $a7 = $a7 + ($c8 * $rowc->po7);
                        $a8 = $a8 + ($c8 * $rowc->po8);
                        $a9 = $a9 + ($c8 * $rowc->po9);
                        $a10 = $a10 + ($c8 * $rowc->po10);
                        $a11 = $a11 + ($c8 * $rowc->po11);
                        $a12 = $a12 + ($c8 * $rowc->po12);
                        $as1 = $as1 + ($c8 * $rowc->pso1);
                        $as2 = $as2 + ($c8 * $rowc->pso2);
                        $as3 = $as3 + ($c8 * $rowc->pso3);
                    }
              //  }
            }




                       if($this->session->userdata('student_branch')==1000 && $section != '')
                       {

                       }
                       else{

						      if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
							  {
								  $avstrength.='<td class="cell-yellow">'.round($rowas->avg1).'</td>
												<td class="cell-yellow">'.round($rowas->avg2).'</td>
												<td class="cell-yellow">'.round($rowas->avg3).'</td>
												<td class="cell-yellow">'.round($rowas->avg4).'</td>
												<td class="cell-yellow">'.round($rowas->avg5).'</td>
												<td class="cell-yellow">'.round($rowas->avg6).'</td>
												<td class="cell-yellow">'.round($rowas->avg7).'</td>
												<td class="cell-yellow">'.round($rowas->avg8).'</td>
												<td class="cell-yellow">'.round($rowas->avg9).'</td>
												<td class="cell-yellow">'.round($rowas->avg10).'</td>
												<td class="cell-yellow">'.round($rowas->avg11).'</td>
												<td class="cell-yellow">'.round($rowas->avg12).'</td>
												<td class="cell-yellow">'.round($rowas->avgs1).'</td>
												<td class="cell-yellow">'.round($rowas->avgs2).'</td>
												<td class="cell-yellow">'.round($rowas->avgs3).'</td>';

								  $sumstrength.='<td class="cell-yellow">'.round($rowas->sum1).'</td>
												<td class="cell-yellow">'.round($rowas->sum2).'</td>
												<td class="cell-yellow">'.round($rowas->sum3).'</td>
												<td class="cell-yellow">'.round($rowas->sum4).'</td>
												<td class="cell-yellow">'.round($rowas->sum5).'</td>
												<td class="cell-yellow">'.round($rowas->sum6).'</td>
												<td class="cell-yellow">'.round($rowas->sum7).'</td>
												<td class="cell-yellow">'.round($rowas->sum8).'</td>
												<td class="cell-yellow">'.round($rowas->sum9).'</td>
												<td class="cell-yellow">'.round($rowas->sum10).'</td>
												<td class="cell-yellow">'.round($rowas->sum11).'</td>
												<td class="cell-yellow">'.round($rowas->sum12).'</td>
												<td class="cell-yellow">'.round($rowas->sums1).'</td>
												<td class="cell-yellow">'.round($rowas->sums2).'</td>
												<td class="cell-yellow">'.round($rowas->sums3).'</td>';

									/*if($rowas->sum1 == 0){$at1.='<td class="cell-yellow"></td>';}else{$at1.='<td class="cell-yellow">'.round($a1/$rowas->sum1,2).'</td>';}
									if($rowas->sum2 == 0){$at2.='<td class="cell-yellow"></td>';}else{$at2.='<td class="cell-yellow">'.round($a2/$rowas->sum2,2).'</td>';}
									if($rowas->sum3 == 0){$at3.='<td class="cell-yellow"></td>';}else{$at3.='<td class="cell-yellow">'.round($a3/$rowas->sum3,2).'</td>';}
									if($rowas->sum4 == 0){$at4.='<td class="cell-yellow"></td>';}else{$at4.='<td class="cell-yellow">'.round($a4/$rowas->sum4,2).'</td>';}
									if($rowas->sum5 == 0){$at5.='<td class="cell-yellow"></td>';}else{$at5.='<td class="cell-yellow">'.round($a5/$rowas->sum5,2).'</td>';}
									if($rowas->sum6 == 0){$at6.='<td class="cell-yellow"></td>';}else{$at6.='<td class="cell-yellow">'.round($a6/$rowas->sum6,2).'</td>';}
									if($rowas->sum7 == 0){$at7.='<td class="cell-yellow"></td>';}else{$at7.='<td class="cell-yellow">'.round($a7/$rowas->sum7,2).'</td>';}
									if($rowas->sum8 == 0){$at8.='<td class="cell-yellow"></td>';}else{$at8.='<td class="cell-yellow">'.round($a8/$rowas->sum8,2).'</td>';}
									if($rowas->sum9 == 0){$at9.='<td class="cell-yellow"></td>';}else{$at9.='<td class="cell-yellow">'.round($a9/$rowas->sum9,2).'</td>';}
									if($rowas->sum10 == 0){$at10.='<td class="cell-yellow"></td>';}else{$at10.='<td class="cell-yellow">'.round($a10/$rowas->sum10,2).'</td>';}
									if($rowas->sum11 == 0){$at11.='<td class="cell-yellow"></td>';}else{$at11.='<td class="cell-yellow">'.round($a11/$rowas->sum11,2).'</td>';}
									if($rowas->sum12 == 0){$at12.='<td class="cell-yellow"></td>';}else{$at12.='<td class="cell-yellow">'.round($a12/$rowas->sum12,2).'</td>';}
									if($rowas->sums1 == 0){$ats1.='<td class="cell-yellow"></td>';}else{$ats1.='<td class="cell-yellow">'.round($as1/$rowas->sums1,2).'</td>';}
									if($rowas->sums2 == 0){$ats2.='<td class="cell-yellow"></td>';}else{$ats2.='<td class="cell-yellow">'.round($as2/$rowas->sums2,2).'</td>';}
									if($rowas->sums3 == 0){$ats3.='<td class="cell-yellow"></td>';}else{$ats3.='<td class="cell-yellow">'.round($as3/$rowas->sums3,2).'</td>';}*/

									if($rowas->sum1 == 0){$at1.='<td class="cell-yellow"></td>';}else{$at1.='<td class="cell-yellow">'.round($a1/$rowas->sum1,2).'</td>'; $b1 = round($a1/$rowas->sum1,2);}
									if($rowas->sum2 == 0){$at2.='<td class="cell-yellow"></td>';}else{$at2.='<td class="cell-yellow">'.round($a2/$rowas->sum2,2).'</td>'; $b2 = round($a2/$rowas->sum2,2);}
									if($rowas->sum3 == 0){$at3.='<td class="cell-yellow"></td>';}else{$at3.='<td class="cell-yellow">'.round($a3/$rowas->sum3,2).'</td>'; $b3 = round($a3/$rowas->sum3,2);}
									if($rowas->sum4 == 0){$at4.='<td class="cell-yellow"></td>';}else{$at4.='<td class="cell-yellow">'.round($a4/$rowas->sum4,2).'</td>'; $b4 = round($a4/$rowas->sum4,2);}
									if($rowas->sum5 == 0){$at5.='<td class="cell-yellow"></td>';}else{$at5.='<td class="cell-yellow">'.round($a5/$rowas->sum5,2).'</td>'; $b5 = round($a5/$rowas->sum5,2);}
									if($rowas->sum6 == 0){$at6.='<td class="cell-yellow"></td>';}else{$at6.='<td class="cell-yellow">'.round($a6/$rowas->sum6,2).'</td>'; $b6 = round($a6/$rowas->sum6,2);}
									if($rowas->sum7 == 0){$at7.='<td class="cell-yellow"></td>';}else{$at7.='<td class="cell-yellow">'.round($a7/$rowas->sum7,2).'</td>'; $b7 = round($a7/$rowas->sum7,2);}
									if($rowas->sum8 == 0){$at8.='<td class="cell-yellow"></td>';}else{$at8.='<td class="cell-yellow">'.round($a8/$rowas->sum8,2).'</td>'; $b8 = round($a8/$rowas->sum8,2);}
									if($rowas->sum9 == 0){$at9.='<td class="cell-yellow"></td>';}else{$at9.='<td class="cell-yellow">'.round($a9/$rowas->sum9,2).'</td>'; $b9 = round($a9/$rowas->sum9,2);}
									if($rowas->sum10 == 0){$at10.='<td class="cell-yellow"></td>';}else{$at10.='<td class="cell-yellow">'.round($a10/$rowas->sum10,2).'</td>'; $b10 = round($a10/$rowas->sum10,2);}
									if($rowas->sum11 == 0){$at11.='<td class="cell-yellow"></td>';}else{$at11.='<td class="cell-yellow">'.round($a11/$rowas->sum11,2).'</td>'; $b11 = round($a11/$rowas->sum11,2);}
									if($rowas->sum12 == 0){$at12.='<td class="cell-yellow"></td>';}else{$at12.='<td class="cell-yellow">'.round($a12/$rowas->sum12,2).'</td>'; $b12 = round($a12/$rowas->sum12,2);}
									if($rowas->sums1 == 0){$ats1.='<td class="cell-yellow"></td>';}else{$ats1.='<td class="cell-yellow">'.round($as1/$rowas->sums1,2).'</td>'; $bs1 = round($as1/$rowas->sums1,2);}
									if($rowas->sums2 == 0){$ats2.='<td class="cell-yellow"></td>';}else{$ats2.='<td class="cell-yellow">'.round($as2/$rowas->sums2,2).'</td>'; $bs2 = round($as2/$rowas->sums2,2);}
									if($rowas->sums3 == 0){$ats3.='<td class="cell-yellow"></td>';}else{$ats3.='<td class="cell-yellow">'.round($as3/$rowas->sums3,2).'</td>'; $bs3 = round($as3/$rowas->sums3,2);}


							  }else if($branchinfo['degree'] == 'M.B.A.')
							  {
								  $avstrength.='<td class="cell-yellow">'.round($rowas->avg1).'</td>
												<td class="cell-yellow">'.round($rowas->avg2).'</td>
												<td class="cell-yellow">'.round($rowas->avg3).'</td>
												<td class="cell-yellow">'.round($rowas->avg4).'</td>
												<td class="cell-yellow">'.round($rowas->avg5).'</td>
												<td class="cell-yellow">'.round($rowas->avg6).'</td>
												<td class="cell-yellow">'.round($rowas->avg7).'</td>
												<td class="cell-yellow">'.round($rowas->avg8).'</td>
												<td class="cell-yellow">'.round($rowas->avg9).'</td>
												<td class="cell-yellow">'.round($rowas->avg10).'</td>';

								  $sumstrength.='<td class="cell-yellow">'.round($rowas->sum1).'</td>
												<td class="cell-yellow">'.round($rowas->sum2).'</td>
												<td class="cell-yellow">'.round($rowas->sum3).'</td>
												<td class="cell-yellow">'.round($rowas->sum4).'</td>
												<td class="cell-yellow">'.round($rowas->sum5).'</td>
												<td class="cell-yellow">'.round($rowas->sum6).'</td>
												<td class="cell-yellow">'.round($rowas->sum7).'</td>
												<td class="cell-yellow">'.round($rowas->sum8).'</td>
												<td class="cell-yellow">'.round($rowas->sum9).'</td>
												<td class="cell-yellow">'.round($rowas->sum10).'</td>';

									/*if($rowas->sum1 == 0){$at1.='<td class="cell-yellow"></td>';}else{$at1.='<td class="cell-yellow">'.round($a1/$rowas->sum1,2).'</td>';}
									if($rowas->sum2 == 0){$at2.='<td class="cell-yellow"></td>';}else{$at2.='<td class="cell-yellow">'.round($a2/$rowas->sum2,2).'</td>';}
									if($rowas->sum3 == 0){$at3.='<td class="cell-yellow"></td>';}else{$at3.='<td class="cell-yellow">'.round($a3/$rowas->sum3,2).'</td>';}
									if($rowas->sum4 == 0){$at4.='<td class="cell-yellow"></td>';}else{$at4.='<td class="cell-yellow">'.round($a4/$rowas->sum4,2).'</td>';}
									if($rowas->sum5 == 0){$at5.='<td class="cell-yellow"></td>';}else{$at5.='<td class="cell-yellow">'.round($a5/$rowas->sum5,2).'</td>';}
									if($rowas->sum6 == 0){$at6.='<td class="cell-yellow"></td>';}else{$at6.='<td class="cell-yellow">'.round($a6/$rowas->sum6,2).'</td>';}
									if($rowas->sum7 == 0){$at7.='<td class="cell-yellow"></td>';}else{$at7.='<td class="cell-yellow">'.round($a7/$rowas->sum7,2).'</td>';}
									if($rowas->sum8 == 0){$at8.='<td class="cell-yellow"></td>';}else{$at8.='<td class="cell-yellow">'.round($a8/$rowas->sum8,2).'</td>';}
									if($rowas->sum9 == 0){$at9.='<td class="cell-yellow"></td>';}else{$at9.='<td class="cell-yellow">'.round($a9/$rowas->sum9,2).'</td>';}
									if($rowas->sum10 == 0){$at10.='<td class="cell-yellow"></td>';}else{$at10.='<td class="cell-yellow">'.round($a10/$rowas->sum10,2).'</td>';}*/

									if($rowas->sum1 == 0){$at1.='<td class="cell-yellow"></td>';}else{$at1.='<td class="cell-yellow">'.round($a1/$rowas->sum1,2).'</td>'; $b1 = round($a1/$rowas->sum1,2);}
									if($rowas->sum2 == 0){$at2.='<td class="cell-yellow"></td>';}else{$at2.='<td class="cell-yellow">'.round($a2/$rowas->sum2,2).'</td>'; $b2 = round($a2/$rowas->sum2,2);}
									if($rowas->sum3 == 0){$at3.='<td class="cell-yellow"></td>';}else{$at3.='<td class="cell-yellow">'.round($a3/$rowas->sum3,2).'</td>'; $b3 = round($a3/$rowas->sum3,2);}
									if($rowas->sum4 == 0){$at4.='<td class="cell-yellow"></td>';}else{$at4.='<td class="cell-yellow">'.round($a4/$rowas->sum4,2).'</td>'; $b4 = round($a4/$rowas->sum4,2);}
									if($rowas->sum5 == 0){$at5.='<td class="cell-yellow"></td>';}else{$at5.='<td class="cell-yellow">'.round($a5/$rowas->sum5,2).'</td>'; $b5 = round($a5/$rowas->sum5,2);}
									if($rowas->sum6 == 0){$at6.='<td class="cell-yellow"></td>';}else{$at6.='<td class="cell-yellow">'.round($a6/$rowas->sum6,2).'</td>'; $b6 = round($a6/$rowas->sum6,2);}
									if($rowas->sum7 == 0){$at7.='<td class="cell-yellow"></td>';}else{$at7.='<td class="cell-yellow">'.round($a7/$rowas->sum7,2).'</td>'; $b7 = round($a7/$rowas->sum7,2);}
									if($rowas->sum8 == 0){$at8.='<td class="cell-yellow"></td>';}else{$at8.='<td class="cell-yellow">'.round($a8/$rowas->sum8,2).'</td>'; $b8 = round($a8/$rowas->sum8,2);}
									if($rowas->sum9 == 0){$at9.='<td class="cell-yellow"></td>';}else{$at9.='<td class="cell-yellow">'.round($a9/$rowas->sum9,2).'</td>'; $b9 = round($a9/$rowas->sum9,2);}
									if($rowas->sum10 == 0){$at10.='<td class="cell-yellow"></td>';}else{$at10.='<td class="cell-yellow">'.round($a10/$rowas->sum10,2).'</td>'; $b10 = round($a10/$rowas->sum10,2);}


							  }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.' )
							  {
								  $avstrength.='<td class="cell-yellow">'.round($rowas->avg1).'</td>
												<td class="cell-yellow">'.round($rowas->avg2).'</td>
												<td class="cell-yellow">'.round($rowas->avg3).'</td>
												<td class="cell-yellow">'.round($rowas->avg4).'</td>
												<td class="cell-yellow">'.round($rowas->avg5).'</td>
												<td class="cell-yellow">'.round($rowas->avg6).'</td>';

								  $sumstrength.='<td class="cell-yellow">'.round($rowas->sum1).'</td>
												<td class="cell-yellow">'.round($rowas->sum2).'</td>
												<td class="cell-yellow">'.round($rowas->sum3).'</td>
												<td class="cell-yellow">'.round($rowas->sum4).'</td>
												<td class="cell-yellow">'.round($rowas->sum5).'</td>
												<td class="cell-yellow">'.round($rowas->sum6).'</td>';

									/*if($rowas->sum1 == 0){$at1.='<td class="cell-yellow"></td>';}else{$at1.='<td class="cell-yellow">'.round($a1/$rowas->sum1,2).'</td>';}
									if($rowas->sum2 == 0){$at2.='<td class="cell-yellow"></td>';}else{$at2.='<td class="cell-yellow">'.round($a2/$rowas->sum2,2).'</td>';}
									if($rowas->sum3 == 0){$at3.='<td class="cell-yellow"></td>';}else{$at3.='<td class="cell-yellow">'.round($a3/$rowas->sum3,2).'</td>';}
									if($rowas->sum4 == 0){$at4.='<td class="cell-yellow"></td>';}else{$at4.='<td class="cell-yellow">'.round($a4/$rowas->sum4,2).'</td>';}
									if($rowas->sum5 == 0){$at5.='<td class="cell-yellow"></td>';}else{$at5.='<td class="cell-yellow">'.round($a5/$rowas->sum5,2).'</td>';}
									if($rowas->sum6 == 0){$at6.='<td class="cell-yellow"></td>';}else{$at6.='<td class="cell-yellow">'.round($a6/$rowas->sum6,2).'</td>';}*/

									if($rowas->sum1 == 0){$at1.='<td class="cell-yellow"></td>';}else{$at1.='<td class="cell-yellow">'.round($a1/$rowas->sum1,2).'</td>'; $b1 = round($a1/$rowas->sum1,2);}
									if($rowas->sum2 == 0){$at2.='<td class="cell-yellow"></td>';}else{$at2.='<td class="cell-yellow">'.round($a2/$rowas->sum2,2).'</td>'; $b2 = round($a2/$rowas->sum2,2);}
									if($rowas->sum3 == 0){$at3.='<td class="cell-yellow"></td>';}else{$at3.='<td class="cell-yellow">'.round($a3/$rowas->sum3,2).'</td>'; $b3 = round($a3/$rowas->sum3,2);}
									if($rowas->sum4 == 0){$at4.='<td class="cell-yellow"></td>';}else{$at4.='<td class="cell-yellow">'.round($a4/$rowas->sum4,2).'</td>'; $b4 = round($a4/$rowas->sum4,2);}
									if($rowas->sum5 == 0){$at5.='<td class="cell-yellow"></td>';}else{$at5.='<td class="cell-yellow">'.round($a5/$rowas->sum5,2).'</td>'; $b5 = round($a5/$rowas->sum5,2);}
									if($rowas->sum6 == 0){$at6.='<td class="cell-yellow"></td>';}else{$at6.='<td class="cell-yellow">'.round($a6/$rowas->sum6,2).'</td>'; $b6 = round($a6/$rowas->sum6,2);}

							  }

                             $table.='<tr><td colspan="18"><u>CO-PO Attainment:</u></td></tr>';

                            if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.')
                            {
                                                    $table.='<tr >
                                      <td class="cell-29" rowspan="2"> Course Outcomes</td>
                                      <td class="cell-green" colspan="7"> Program Outcomes  </td>
                                        </tr>
                                        <tr><td class="cell-green" >CO Attainment</td>
                                              <td class="cell-green" > PO1</td>
                                              <td class="cell-green" > PO2</td>
                                              <td class="cell-green" > PO3</td>
                                              <td  class="cell-green"> PO4</td>
                                              <td class="cell-green" > PO5</td>
                                              <td  class="cell-green"> PO6</td>
                                        </tr>';
                            }else if($branchinfo['degree'] == 'M.B.A.')
                            {

                                                    $table.='<tr >
                                      <td class="cell-29" rowspan="2"> Course Outcomes</td>
                                      <td class="cell-green" colspan="11"> Program Outcomes  </td>
                                        </tr>
                                        <tr><td class="cell-green" >CO Attainment</td>
                                              <td class="cell-green" > PO1</td>
                                              <td class="cell-green" > PO2</td>
                                              <td class="cell-green" > PO3</td>
                                              <td  class="cell-green"> PO4</td>
                                              <td class="cell-green" > PO5</td>
                                              <td  class="cell-green"> PO6</td>
                                              <td class="cell-green" > PO7</td>
                                              <td  class="cell-green"> PO8</td>
                                              <td class="cell-green"> PO9</td>
                                              <td  class="cell-green"> PO10</td>
                                        </tr>';
                            }else if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                            {

                                                    $table.='<tr >
                                      <td class="cell-29" rowspan="2"> Course Outcomes</td>
                                      <td class="cell-green" colspan="13"> Program Outcomes  </td>
                                      <td   class="cell-45" colspan="3"> Program Specific Outcomes  </td>
                                        </tr>
                                        <tr><td class="cell-green" >CO Attainment</td>
                                              <td class="cell-green" > PO1</td>
                                              <td class="cell-green" > PO2</td>
                                              <td class="cell-green" > PO3</td>
                                              <td  class="cell-green"> PO4</td>
                                              <td class="cell-green" > PO5</td>
                                              <td  class="cell-green"> PO6</td>
                                              <td class="cell-green" > PO7</td>
                                              <td  class="cell-green"> PO8</td>
                                              <td class="cell-green"> PO9</td>
                                              <td  class="cell-green"> PO10</td>
                                              <td  class="cell-green"> PO11</td>
                                              <td class="cell-green" > PO12</td>
                                              <td class="cell-45" > PSO1</td>
                                              <td  class="cell-45"> PSO2</td>
                                              <td  class="cell-45"> PSO3</td>
                                        </tr>';
                            }
                            $x=1;
                            foreach ($co_array as $value)
                            {
                                $table.='  <tr>
                                        <td  class="cell-29">CO'.$x.'</td>
                                        <td>'.round(${"c$x"},2).'</td>
                                        '.${"d$x"}.'
                                        </tr>';

										$data_arr = array('cycle'=>$cycle,'subcode'=>$subject,'program'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section ,'staffid'=>$this->session->userdata('subject_staffid'));
                                        $data = array_merge($data_arr, ['category' => $value , 'value'=>round(${"c$x"},2)]);

                                        $this->db->select('*');
                                        $this->db->where($data_arr);
                                        $this->db->where('category',$value);
                                        $query=$this->db->get('copo_final_attainment');
                                        if($query->num_rows()<=0)
                                        {
                                            $this->db->insert('copo_final_attainment', $data);
                                        }else{
                                            $this->db->set($data);
                                            $this->db->where($data_arr);
                                            $this->db->where('category',$value);
                                            $this->db->update('copo_final_attainment');
                                        }

                                        $x++;
                            }


                                  $table.='<tr>
                                    <td colspan="2">Average of Strength</td>
                                     '.$avstrength.'
                                </tr>
                                <tr>
                                    <td colspan="2">Sum of Strength</td>
                                    '.$sumstrength.'
                                </tr>
                                <tr>
                                    <td colspan="2">CO-PO Attainment</td>
                                    '.$at1.''.$at2.''.$at3.''.$at4.''.$at5.''.$at6.''.$at7.''.$at8.''.$at9.''.$at10.''.$at11.''.$at12.''.$ats1.''.$ats2.''.$ats3.'

                                </tr>';

								for($x=1;$x<=12;$x++)
                                {
                                    $data_arr = array('cycle'=>$cycle,'subcode'=>$subject,'program'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section ,'staffid'=>$this->session->userdata('subject_staffid'));
                                    $data = array_merge($data_arr, ['category' => 'PO'.$x , 'value'=>${"b$x"}]);


                                    $this->db->select('*');
                                    $this->db->where($data_arr);
                                    $this->db->where('category','PO'.$x);
                                    $query=$this->db->get('copo_final_attainment');
                                    if($query->num_rows()<=0)
                                    {
                                        $this->db->insert('copo_final_attainment', $data);
                                    }else{
                                        $this->db->set($data);
                                        $this->db->where($data_arr);
                                        $this->db->where('category','PO'.$x);
                                        $this->db->update('copo_final_attainment');
                                    }
                                }

                                for($x=1;$x<=3;$x++)
                                {
                                    $data_arr = array('cycle'=>$cycle,'subcode'=>$subject,'program'=>$branch,'batch'=>$batch,'sem'=>$sem,'section'=>$section ,'staffid'=>$this->session->userdata('subject_staffid'));
                                    $data = array_merge($data_arr, ['category' => 'PSO'.$x , 'value'=>${"bs$x"}]);

                                    $this->db->select('*');
                                    $this->db->where($data_arr);
                                    $this->db->where('category','PSO'.$x);
                                    $query=$this->db->get('copo_final_attainment');
                                    if($query->num_rows()<=0)
                                    {
                                        $this->db->insert('copo_final_attainment', $data);
                                    }else{
                                        $this->db->set($data);
                                        $this->db->where($data_arr);
                                        $this->db->where('category','PSO'.$x);
                                        $this->db->update('copo_final_attainment');
                                    }
                                }

                       }


          $table.='</tr>';


                $table.= '</tbody>';

                $table.='<tr colspan="18"><td></td></tr>
                                <td style="display: none;" colspan="3"><b>Prepared By : </b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>Approved By : </b></td>
                         </tr>
                         <tr>
                                <td style="display: none;" colspan="3"></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"></td>
                         </tr>

                        <tr>
                                <td style="display: none;" colspan="3"><b>'.$this->session->userdata('subject_staffname').'</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>'.$hod.'</b></td>
                         </tr>
                        <tr>
                                <td style="display: none;" colspan="3"><b>(Course Incharge)</b></td>
                                <td style="display: none;" colspan="10"></td>
                                <td style="display: none;" colspan="5"><b>HoD,'.$dept.'</b></td>
                         </tr>';

                                        $table.='<tr><td colspan="17"></td></tr>';
                        $branchinfo=$this->GMS->get_branch_info($branch);
                        $session=date('F Y', strtotime($cycle));
                        $table.='<tfoot>
                         <tr>
                         <button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportATTreport">Export COPO Report To Excel</button>
                         </tr>
                        </tfoot>';
                        $table.='</table>';

                        return array('result'=>true,'table'=>$table);


    }

}
