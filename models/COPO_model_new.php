<?php
 defined('BASEPATH') or exit('No direct script access allowed');
class COPO_New_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model_second', 'GMS');
        $this->load->model('Auth_model', 'AU');
        $this->staffid = $this->session->userdata('username');
        $this->ccode=3122;
    }

    public function copo_cat_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$sat_status,$cattarget,$internalw,$sco1,$sco2,$sco3,$sco4,$sco5,$sco6,$sco7,$sco8,$c1co1,$c1co2,$c1co3,$c1co4,$c1co5,$c2co1,$c2co2,$c2co3,$c2co4,$c2co5,$c3co1,$c3co2,$c3co3,$c3co4,$c3co5,$c21co1,$c21co2,$c21co3,$c21co4,$c21co5,$c21co6,$c21co7,$c21co8,$co_array)
    {

        $colspan=0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $staffid=$this->session->userdata('subject_staffid');
        if($this->session->userdata('student_branch')==1000)
        {
            $colspan = 2;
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
      $data=$res['mark_data'];
      $tab1=$res['tab1'];
      $tab2=$res['tab2'];
      if ($res['result']==true) {
      $table='';

        if($subjecttype=='theory'){
          if($subject == 'UGE2177' || $subject == 'UGE3176')
          {
            $noofcat=2;
            if($sat_status==1){
                $noofcat=3; // 1 & 2 for cat1 & cat2 and  3 is sat
            }
            $sno=1;
          }else{

            $noofcat=2;

            $sno=1;
                  $table=$tr1=$tr2=$tr3='';
                $tr1.='<tr>
                      <td  class="cell-29" rowspan="3">Sl.No.</td>
                      <td  class="cell-29" rowspan="3">Register No</td>
                      <td  class="cell-29" colspan="2" >Student Name</td>';


                  $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and CAT-I Marks</td>
                      <td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and CAT-II Marks</td>';
                      $colspan=2 * count(($co_array) + 4; // 2 cats and plus 3 for  initial 3 cells (Sl.No.,Register No,Student Name)

                      if($sat_status==1){
                          $tr1.='<td  class="cell-29" colspan="'.count($co_array).'">Mapping of CO and SAT Marks</td>';
                          $colspan=$colspan + count(($co_array);
                      }

                    $tr1.='<td colspan="1"></td>'; //one column empty cell after SAT Marks
                    $tr1.='<td  class="cell-29"  colspan="'.count($co_array).'">Mapping of CO and CAT Marks</td>';
                    $tr1.='<td colspan="1"></td>'; //one column empty cell after Mapping of CO and CAT Marks
                    $tr1.='<td  class="cell-29"  rowspan=2 colspan="'.count($co_array).'">Mapping of CO and CAT-II Marks</td>';
                    $colspan=$colspan + 2 * count(($co_array) + 2 ;// 2 for two empty cell
                    $tr.='</tr>';
                    $tr2.='<tr>
                          <td  class="cell-29" colspan="2" >Assessment Test</td>';
                          $td1=$td2=$td3=$td4=$td5='';
                          foreach($co_array as $co)
                          {
                            $td1.= '<td  class="cell-51" >'.$co.'</td>';//CAT1
                            $td2.= '<td  class="cell-39" >'.$co.'</td>';//CAT2
                            $td3.= '<td  class="cell-45" >'.$co.'</td>';//SAT
                            $td4.= '<td  class="cell-51" >'.$co.'</td>';//Mapping of CAT marks
                            $td5.= '<td  class="cell-51" >'.$co.'</td>';//Attainment
                          }
                    $tr2.=$td1.$td2.$td3.$td4;

                    $tr3.='<tr>
                          <td  class="cell-29" colspan="2" >(Max marks)</td>';

                           $tdcat1=$tdcat2=$tdcat3='';
                          foreach($co_array as $covalue)
                          {
                            ${"total"$covalue}=0;
                            for ($cat=1;$cat <=$noofcat; $cat++)
                            {
                              $co=array();
                                ${"cat"$cat."total".$covalue}=0;


                            if ($query->num_rows() > 0) {
                                $count = $query->num_rows();

                                $data=array('subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle,'cat'=>$cat);


                                $this->db->select('*');
                                $this->db->where($data);
                                $query=$this->db->get('attendance_R2021');

                                if ($query->num_rows() > 0) {
                                    $row=$query->row();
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


                                    if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4'){
                                      if($value==$covalue){
                                        ${"cat"$cat."total".$covalue}=${"cat"$cat."total".$covalue}+2;
                                        $tr3.=  '<td  class="cell-29">'.${"cat"$cat."total".$covalue}.'</td>';
                                        ${"total"$covalue}=${"total"$covalue}+2;
                                        $tdcat1.=  '<td  class="cell-29">'.${"total"$covalue}.'</td>';

                                      }


                                  }else if($key == 'CB5' || $key == 'CB6' || $key == 'CB7'){
                                      if($value==$covalue){
                                        ${"cat"$cat."total".$covalue}=${"cat"$cat."total".$covalue}+6;
                                        $tr3.=  '<td  class="cell-29">'.${"cat"$cat."total".$covalue}.'</td>';
                                         ${"total"$covalue}=${"total"$covalue}+6;
                                         $tdcat1.=  '<td  class="cell-29">'.${"total"$covalue}.'</td>';
                                      }
                                   }else   if($key == 'C8A' || $key == 'C8B'|| $key == 'C9A'|| $key == 'C9B'|| $key == 'C10A'|| $key == 'C10B'|| $key == 'C11A'|| $key == 'C11B')
                                     if($value==$covalue){
                                       ${"cat"$cat."total".$covalue}=${"cat"$cat."total".$covalue}+12;
                                       $tr3.=  '<td  class="cell-29">'.${"cat"$cat."total".$covalue}.'</td>';
                                        ${"total"$covalue}=${"total"$covalue}+12;
                                        $tdcat1.=  '<td  class="cell-29">'.${"total"$covalue}.'</td>';
                                     }

                                  }

                                }


                            } // cat end
                          }
                    $tr3.=$tdcat1.$td5;



                    // $data['c.cat']=$cat;
                    // $rdata=$data;
                    // $query_marks=$this->mark_entry_info($program,$rdata,$regno,$tab1,'internal_marks_r2021 c',$res['sbatch']);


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

          $table .= '</tbody><table>';



            // foreach($co_array as $covalue)
            // {
            //     $c=strtolower($covalue);
            //       ${"cat1$c"}=${"cat2$c"}=${"sat$c"}=0;
            // }


          }

        }else if($subjecttype=='project' || $subjecttype=='lab'){

        }else{ // all tcpc courses

        }



} //$res['result']==true end
return array('result'=>true,'table'=>$table);
} //function end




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

        if($rowp->degree == 'M.E.' || $rowp->degree == 'M.Tech.'  || $rowp->degree == 'M.B.A.' ) { $this->session->set_userdata('student_branch',$branch); }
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
                 $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                 $data = array('subcode'=>$subject,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch,'section'=>$section);
            }

            $this->db->select('markid,staffid');
            $this->db->where($data);
            $query=$this->db->get('sublink');
            $res = $query->row();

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
         //var_dump($data_arr);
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
              {    if($sem==2)  $sec='section_II';
                    else $sec='section';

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

    //  $arg_list = func_get_args();
    //  var_dump($arg_list);
        $colspan=0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $query = $this->get_student($cycle,$subject,$branch,$batch,$sem,$section);
        $querysn = $this->get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section);
        $staffid=$this->session->userdata('subject_staffid');

        if($this->session->userdata('student_branch')==1000)
        {
            $colspan = 2;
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
        $rown = $queryn->row();
        $markid = $rown->markid;
			//echo $this->db->last_query();

        $table='';
        $attarray=array();

        if ($query->num_rows() > 0)
        {
                $sno=1;
                $catarr=array();

                $this->db->select('distinct(cat)');
                $this->db->where(array('cycle'=>$cycle));
                $query1=$this->db->get('internal_marks_r2021')->result();
                $this->db->select('distinct(cat)');
                $this->db->where(array('cycle'=>$cycle));
                $query2=$this->db->get('internal_marks_general')->result();
                $this->db->select('distinct(cat)');
                $this->db->where(array('cycle'=>$cycle));
                $query3=$this->db->get('internal_marks_eg')->result();

                $q11 = array_merge($query1, $query2);
                $query5 = array_merge($q11, $query3);
                foreach ($query5 as $row5) {
                    if(in_array($row5->cat,$catarr)){

                    }else{
                      array_push($catarr,$row5->cat);
                    }
                }

                $noofcat=count($catarr);
                if($noofcat>2){$noofcat=2;}
                $sno=1;
                $td=$t=$x='';

                $i=1;
                //print_r($co_array);
                foreach($co_array as $covalue)
                {
                    $c=strtolower($covalue);
                    ${"total1$c"}=${"total2$c"}=0;
                }



                if($subjecttype == 'theory')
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

                                        if($this->session->userdata('student_branch')==1000)
                                        {
                                          $data = array('markid' => $markid,'cat' => $cat,'cycle'=>$cycle);

                                        }else{
                                            $data = array('staffid'=>$staffid,'markid' => $markid,'cat' => $cat,'cycle'=>$cycle);
                                        }

                                        if($subject == 'UGE2177' || $subject == 'UGE3176')
                                        {
                                                $this->db->select('*');
                                                $this->db->where($data);
                                                $query5=$this->db->get('attendance_eg');

                                                foreach($query5->result() as $row)
                                                {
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
                                                $in=1;
                                                foreach($co_array  as $covalue)
                                                {
                                                    if($temp['CA1'] <= $temp['CA2'])
                                                    {
                                                        if($temp['CA1'] == $in){array_push(${"CO$in"},15);}
                                                    }else {
                                                        if($temp['CA2'] == $in){array_push(${"CO$in"},15);}
                                                    }

                                                    if($temp['CA3'] <= $temp['CA4'])
                                                    {
                                                        if($temp['CA3'] == $in){array_push(${"CO$in"},15);}
                                                    }else {
                                                        if($temp['CA4'] == $in){array_push(${"CO$in"},15);}
                                                    }

                                                    if($temp['CB5'] <= $temp['CB6'])
                                                    {
                                                        if($temp['CB5'] == $in){array_push(${"CO$in"},20);}
                                                    }else {
                                                        if($temp['CB6'] == $in){array_push(${"CO$in"},20);}
                                                    }
                                                    $in++;
                                                }

                                                if($cat==1)
                                                {
                                                    $in=1;
                                                    foreach($co_array as $covalue)
                                                    {
                                                        $td.='<td  class="cell-51" >'.array_sum(${"CO$in"}) .'</td>';
                                                        $in++;
                                                    }
                                                }else if($cat==2){
                                                    $in=1;
                                                    foreach($co_array as $covalue)
                                                    {
                                                        $td.='<td  class="cell-39" >'.array_sum(${"CO$in"}) .'</td>';
                                                        $in++;
                                                    }
                                                }else{

                                                }
                                        }
                                        else
                                        {
                                                $this->db->select('*');
                                                $this->db->where($data);
                                                $query5=$this->db->get('attendance_r2021');

                                                //print_r($this->db->last_query());
                                                foreach($query5->result() as $row)
                                                {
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
                                                                if($key == 'C8A' || $key == 'C8B'){$temp[8] = substr($value,2);}
                                                                if($key == 'C9A' || $key == 'C9B'){$temp[9] = substr($value,2);}
                                                                if($key == 'C10A' || $key == 'C10B'){$temp[10] = substr($value,2);}
                                                                if($key == 'C11A' || $key == 'C11B'){$temp[11] = substr($value,2);}
                                                             }
                                                         }
                                                    }else{
                                                         $in=1;
                                                         foreach($co_array  as $covalue)
                                                         {
                                                             if($value == $covalue)
                                                             {
                                                                if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4'){array_push(${"CO$in"},2);}
                                                                else if($key == 'CB5' || $key == 'CB6' || $key == 'CB7'){array_push(${"CO$in"},6);}
                                                             }
                                                             $in++;
                                                         }
                                                    }
                                                }
                                              //  var_dump($temp);
                                                $in=1;
                                                foreach($co_array  as $covalue)
                                                {
                                                    if($temp[8] >= $temp[9])
                                                    {
                                                        if($temp[8] == $in){array_push(${"CO$in"},12);}
                                                    }else {
                                                        if($temp[9] == $in){array_push(${"CO$in"},12);}
                                                    }
                                                    if($temp[10] >= $temp[11])
                                                    {
                                                        if($temp[10] == $in){array_push(${"CO$in"},12);}
                                                    }else {
                                                        if($temp[11] == $in){array_push(${"CO$in"},12);}
                                                    }
                                                    $in++;
                                                }

                                                if($cat==1)
                                                {
                                                     $in=1;
                                                     foreach($co_array as $covalue)
                                                    {
                                                        $c=strtolower($covalue);
                                                    //  var_dump( ${"CO$in"}).' '.$c.'</br>';
                                                        ${"total1$c"} = ${"total1$c"} +array_sum(${"CO$in"});
                                                        $td.='<td  class="cell-51" >'.array_sum(${"CO$in"}) .'</td>';
                                                        $in++;
                                                    }
                                                    //var_dump(${"total1co1"});
                                                }else if($cat==2){
                                                    $in2=1;
                                                    foreach($co_array as $covalue)
                                                    {
                                                        $c=strtolower($covalue);
                                                    //  var_dump( ${"CO$in2"}).' '.$c.'</br>';
                                                        ${"total2$c"}=${"total2$c"}+array_sum(${"CO$in2"});
                                                        $td.='<td  class="cell-39" >'.array_sum(${"CO$in2"}) .'</td>';
                                                        $in2++;
                                                    }
                                                }else{

                                                }
                                        }
                        }

                        if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                        {

                                $t.=       '<td  class="cell-51" colspan="'.count($co_array).'">Mapping of CO and CAT-I Marks</td>
                                            <td  class="cell-39" colspan="'.count($co_array).'">Mapping of CO and CAT-II Marks</td>
                                            <td  class="cell-45" colspan="'.count($co_array).'">Mapping of CO and SAT Marks</td>';

                                foreach($co_array as $value) $x.= '<td  class="cell-51" >'.$value.'</td>'; //cat1
                                foreach($co_array as $value) $x.= '<td  class="cell-39" >'.$value.'</td>'; //cat2
                                foreach($co_array as $value) $x.= '<td  class="cell-45" >'.$value.'</td>'; //sat

                                $in=1;
                                foreach($co_array as $value)  //sat total mark distribution
                                {
                                    if(${"sco$in"}>0){$td.='<td class="cell-45">'.((50*${"sco$in"})/100).'</td>';}else { $td.='<td class="cell-45">0</td>';}
                                    $in++;
                                }

                        }else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                        {
                                    $t.=       '<td  class="cell-51" colspan="'.count($co_array).'">Mapping of CO and CAT-I Marks</td>
                                                <td  class="cell-39" colspan="'.count($co_array).'">Mapping of CO and CAT-II Marks</td>
                                                <td  class="cell-45" colspan="'.count($co_array).'">Mapping of CO and SAT Marks</td>
                                                <td></td>
                                                <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Mapping of CO and CAT Marks</td>
                                                <td></td>
                                                <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Attainment</td>';

                                    foreach($co_array as $value) $x.= '<td  class="cell-51" >'.$value.'</td>';  //cat1
                                    foreach($co_array as $value) $x.= '<td  class="cell-39" >'.$value.'</td>';  //cat2
                                    foreach($co_array as $value) $x.= '<td  class="cell-45" >'.$value.'</td>'; //sat
                                    $x.= '<td></td>';

                                    $in=1;
                                    foreach($co_array as $value)  //sat total mark distribution
                                    {
                                        if(${"sco$in"}>0){$td.='<td class="cell-45">'.((50*${"sco$in"})/100).'</td>';}else { $td.='<td class="cell-45">0</td>';}
                                        $in++;
                                    }
                                    $td.= '<td></td>';
                                    foreach($co_array as $value) $td.= '<td  class="cell-5" >'.$value.'</td>';  //mapping of co and cat marks
                                    $td.= '<td></td>';
                                    foreach($co_array as $value) $td.= '<td  class="cell-5" >'.$value.'</td>'; //Attainment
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

                            <tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29" colspan="'.$colspan.'" >Student Name</td>
                                '.$t.'


                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">Assessment  Test</td>
                                '.$x.'

                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                                '.$td.'


                            </tr>
                            </thead>';
                        $table .= '<tbody>';
                }
                else if($subjecttype == 'lit1' || $subjecttype == 'lit2' || $subjecttype == 'lit3' || $subjecttype == 'lit4'  || $subjecttype == 'lit5' || $subjecttype == 'lit6' || $subjecttype == 'lit7' || $subjecttype == 'lit8' || $subjecttype == 'lit9')
                {
                            $ttt='';

                            foreach($co_array as $value){ $c=strtolower($value); if(${"c21$c"}>0){$td.='<td class="cell-51">'.((50*${"c21$c"})/100).'</td>';}else { $td.='<td class="cell-51"></td>';} }
                            foreach($co_array as $value){ $c=strtolower($value); if(${"s$c"}>0){$td.='<td class="cell-5">'.((50*${"s$c"})/100).'</td>';}else { $td.='<td class="cell-5"></td>';} }

                            if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                            {
                                $t.='<td></td>
                                <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Mapping of CO and CAT Marks</td>
                                <td></td>
                                <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Attainment</td>';

                                $x.= '<td></td>';
                                foreach($co_array as $value)  $x.= '<td  class="cell-51" >'.$value.'</td>'; //Mapping of CO and CAT Marks

                                $x.= '<td></td>';
                                foreach($co_array as $value) $x.= '<td  class="cell-51" >'.$value.'</td>'; //Attainment
                            }

                            foreach($co_array as $value)  $ttt.= '<td  class="cell-51" >'.$value.'</td>';  //cat1
                            foreach($co_array as $value) $ttt.= '<td  class="cell-45" >'.$value.'</td>';  //sat


                            $table = '<table>
                            <thead class="cthead">
                            <tr><td style="display: none;"  colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-51" colspan="'.count($co_array).'">Mapping of CO and CAT-I Marks</td>
                                <td  class="cell-45" colspan="'.count($co_array).'">Mapping of CO and SAT Marks</td>
                                '.$t.'
                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">Assessment  Test</td>
                                '.$ttt.'

                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                                '.$td.'
                                '.$x.'

                            </tr>
                            </thead>';
                            $table .= '<tbody>';
                }
                $i=1;
                foreach($co_array as $value) {${"qmark1$i"}=${"qmark2$i"}=${"qmark3$i"}=${"smark$i"}=array(); $i++;}

                $tdx = '';
                $s=0;

                if($subjecttype == 'lit1' || $subjecttype == 'lit2' || $subjecttype == 'lit3'  || $subjecttype == 'lit4' || $subjecttype == 'lit5' || $subjecttype == 'lit6'  || $subjecttype == 'lit7' || $subjecttype == 'lit8'  || $subjecttype == 'lit9')
                {
                        $smark=0;
                        foreach ($query->result() as $row)
                        {
                            $i=1;
                            foreach($co_array as $value) {${"s$i"}=${"n$i"}=${"c$i"}=0; $i++;}
                            $attarray=$qno=array();
                            $A1=$sum_mark_perc=0;

                            foreach($querysn->result() as $rowsn)
                            {

                                    $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);

                                    $mark='';

                                    $this->db->select('*');
                                    $this->db->where($data);
                                    $this->db->where('cat','1');
                                    $this->db->order_by('register_no');
                                    $sql=$this->db->get('internal_marks_general');
                                    if ($sql->num_rows() <= 0)
                                    {
                                        $this->db->select('*');
                                        $this->db->where($data);
                                        $this->db->where('cat','2');
                                        $this->db->order_by('register_no');
                                        $sql=$this->db->get('internal_marks_general');
                                    }

                                    if ($sql->num_rows() >0)
                                    {
                                        $table.='<tr>';
                                        $table.='<td  class="text-center">'.$sno++.'</td>';
                                        $table.='<td   class="text-center">'.$row->register_no.'</td>';
                                        $table.='<td   class="text-left">'.$row->name.'</td>';
                                         if($this->session->userdata('student_branch')==1000)
                                        {
                                          $table.='<td  class="text-left">'.$row->section_I.'</td>';
                                        }
                                        $mrow=$sql->row();
                                        substr($mrow->gtotal, -2)=='.0' ? $A1=substr($mrow->gtotal, 0, -2) : $A1=$mrow->gtotal;
                                        if($mrow->gtotal == 'AB')
                                        {
                                             $n1=$n2=$n3=$n4=$n5=$n6=$n7=$n8=0;
                                             $cell='background-color: #fdf4e2;';

                                             $i=1;
                                             foreach($co_array as $value) { $c=strtolower($value);  if(${"c21$c"}>0){ $table.='<td style="'.$cell.'">-</td>'; array_push(${"qmark1$i"},'ab'); } else { $table.='<td style="'.$cell.'"></td>';}   $i++; }
                                        }else {
                                            $i=1;
                                            foreach($co_array as $value) { $c=strtolower($value); if(${"c21$c"}>0)  { ${"n$i"}=($A1 * ${"c21$c"}/100); } array_push(${"qmark1$i"},${"n$i"}); $sum_mark_perc=$sum_mark_perc+${"n$i"}; $i++;  }

                                            if(trim($sum_mark_perc) <= trim($A1))
                                            {
                                                    $cell='background-color: #fdf4e2;';

                                                    $in=1;
                                                    foreach($co_array as $value)  {if(${"c21co$in"}>0){$table.='<td style="'.$cell.'">'.${"n$in"}.'</td>';}else { $table.='<td style="'.$cell.'"></td>';} $in++;}
                                            }
                                        }
                                    }



                                    $mark= 0;
                                    $this->db->select('*');
                                    $this->db->where($data);
                                    $this->db->where('sat','1');
                                    $this->db->order_by('register_no');
                                    $sql2=$this->db->get('sat_marks');
                                    if ($sql2->num_rows() <= 0)
                                    {
                                        $this->db->select('*');
                                        $this->db->where($data);
                                        $this->db->where('cat','4');
                                        $this->db->order_by('register_no');
                                        $sql2=$this->db->get('internal_marks_r2021');
                                    }


                                    if ($sql2->num_rows() >=1) {

                                        $mrow2=$sql2->row();
                                        $smark=$mrow2->gtotal;

                                        if($smark == 'AB' || $smark == 'NULL' || $smark == ''){
                                            $mark=0;
                                            $cell='background-color: #f7e7ce; color:red; font-weight:normal;';
                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                if(${"sco$in"}>0){ $table.='<td style="'.$cell.'">NA</td>'; array_push(${"smark$in"},'ab'); }else { $table.='<td style="'.$cell.'"></td>';}
                                                $in++;
                                            }
                                        }
                                        else{
                                            //$mark=$smark/2;
											$mark=$smark;

                                            $cell='background-color: #f7e7ce;font-weight:normal;';
                                            if((round($mark * ($sco1/2)/100)+round($mark * ($sco2/2)/100)+round($mark * ($sco3/2)/100)+round($mark * ($sco4/2)/100)+round($mark * ($sco5/2)/100)+round($mark * ($sco6/2)/100)+round($mark * ($sco7/2)/100)+round($mark * ($sco8/2)/100)) <= $mark) {
                                                    $in=1;
                                                    foreach($co_array as $value)
                                                    {
                                                        if(${"sco$in"}>0){$table.='<td style="'.$cell.'">'.round($mark * ${"sco$in"}/100).'</td>';  array_push(${"smark$in"},round($mark * ${"sco$in"}/100));}else { $table.='<td style="'.$cell.'"></td>';}
                                                        $in++;
                                                    }
                                            }
                                        }
                                    }
                            }

                            if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                            {
                                $i=1;
                                foreach($co_array as $value) {${"h$i"}=0; $i++;}

                                $i=1;
                                foreach($co_array as $value)
                                {
                                    ${"h$i"}=0;
                                    $c=strtolower($value);
                                    if(${"s$c"}>0 || ${"c21co$i"}>0)
                                    {
                                      if($mrow->gtotal == 'AB' && $smark == 'AB')${"h$i"}=0;
                                      else if($mrow->gtotal == 'AB') ${"h$i"}= (0 + round($mark * ${"s$c"}/100))/((50*${"s$c"}/100)+0);
                                      else if($smark == 'AB') ${"h$i"}= (${"n$i"} + 0)/(0+(50*${"c21co$i"}/100));
                                      else ${"h$i"}= (${"n$i"} + round($mark * ${"s$c"}/100))/((50*${"s$c"}/100)+(50*${"c21co$i"}/100));
                                    }

                                    if((round(${"h$i"},2)*100) >= 70){${"a$c"}=3;}else if((round(${"h$i"},2)*100) >= 58){${"a$c"}=2;}else if((round(${"h$i"},2)*100) >= 50){${"a$c"}=1;}else {${"a$c"}=0;}
                                    $i++;
                                }

                                if($sat_status==0)
                                {
                                    foreach($co_array as $value){$table.='<td style="background-color:#f7e7ce"></td>';}
                                    $table.='<td></td>';
                                    $in=1;
                                    foreach($co_array as $value){   $table.='<td style="background-color:#fdf4e2">'.round(${"h$in"},2).'</td>'; $in++;}
                                    $table.='<td></td>';
                                    foreach($co_array as $value){   $c=strtolower($value);    $table.='<td style="background-color:#F7FFF2">'.${"a$c"}.'</td>';  array_push($attarray,array('a'.$c => ${"a$c"}));  }
                                }
                                else{
                                    $table.='<td></td>';
                                    $in=1;
                                    foreach($co_array as $value){   $table.='<td style="background-color:#fdf4e2">'.round(${"h$in"},2).'</td>'; $in++;}
                                    $table.='<td></td>';
                                    foreach($co_array as $value){    $c=strtolower($value);     $table.='<td style="background-color:#F7FFF2">'.${"a$c"}.'</td>';  array_push($attarray,array('a'.$c => ${"a$c"})); }
                                }
                            }
                        }
                }
                else if($subjecttype == 'theory')
                {
                        foreach ($query->result() as $row)
                        {
                            $i=1;
                            foreach($co_array as $value) { ${"totalmarks$i"}=array(); $i++;}

                            $table.='<tr>';
                            $table.='<td  class="text-center">'.$sno++.'</td>';
                            $table.='<td  class="text-center">'.$row->register_no.'</td>';
                            $table.='<td  class="text-left">'.$row->name.'</td>';

                            if($this->session->userdata('student_branch')==1000)
                            {
                                $table.='<td  class="text-left">'.$row->section_I.'</td>';
                            }


                            for ($cat=1;$cat <=$noofcat; $cat++)
                            {
                                    $qno =$attarray=array();

                                    foreach ($querysn->result() as $rowsn)
                                    {
                                               $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cat' => $cat,'cycle'=>$cycle);

                                               if($subject == 'UGE2177' || $subject == 'UGE3176')
                                               {
                                                    $i=1;
                                                    foreach($co_array as $value) { ${"sum$i"}=0; $i++;}
                                                    $A1='';$A2='';$A3='';$A4='';$B5='';$B6='';

                                                    $this->db->select('*');
                                                    $this->db->join('student', 'student.register_no=internal_marks_eg.register_no');
                                                    $this->db->where($data);
                                                    $this->db->where('internal_marks_eg.register_no',$row->register_no);
                                                    $this->db->where('student.status <>','discontinued');
                                                    $this->db->order_by('student.register_no');
                                                    $sql=$this->db->get('internal_marks_eg');

                                                    if ($sql->num_rows() ==1) {
                                                        $mrow=$sql->row();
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

                                                        $data=array('markid'=>$rowsn->markid,'staffid'=>$rowsn->staffid,'cycle'=>$cycle,'cat'=>$cat);
                                                        $this->db->select('*');
                                                        $this->db->where($data);
                                                        $query2=$this->db->get('attendance_eg');

                                                        if($mrow->gtotal == 'AB')
                                                        {
                                                                $i=1;
                                                                foreach($co_array as $value) { ${"sum$i"}=0; $i++;}
                                                        }else {

                                                            if ($query2->num_rows() > 0)
                                                            {
                                                                $row2=$query2->row();

                                                                foreach($qno as $rowq)
                                                                {

                                                                            $c= $rowq['qnoc'];
                                                                            $m = $rowq['qvalue'];

                                                                            if($c=='CA1' || $c=='CA2' || $c=='CA3' || $c=='CA4' || $c=='CB5' || $c=='CB6')
                                                                            {
                                                                                $in=1;
                                                                                foreach($co_array  as $covalue) { if($row2->$c == $covalue){${"sum$in"}=${"sum$in"}+$m;}   $in++;}
                                                                            }
                                                                }
                                                            }
                                                        }

                                                        if ($cat==1) {
                                                            $cell='background-color: #fdf4e2;;';
                                                        } elseif ($cat==2) {
                                                            $cell='background-color:#e9eeff;;';
                                                        }

                                                        $in=1;
                                                        foreach($co_array as $value)
                                                        {
                                                            $table.='<td style="'.$cell.'" name = "CO1['.$cat.']['.$row->register_no.']" >'.round(${"sum$in"}).'</td>';
                                                            $in++;
                                                        }


                                                        if($mrow->gtotal == 'AB')
                                                        {
                                                           if ($cat==1)
                                                           {
                                                                array_push($totalmarks1,0);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark1$i"},'ab'); $i++;}
                                                           }
                                                           else if ($cat==2)
                                                           {
                                                                array_push($totalmarks2,0);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark2$i"},'ab'); $i++;}
                                                           } else {}
                                                        }else {
                                                            if ($cat==1) {
                                                                array_push($totalmarks1,$gtotal);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark1$i"},round(${"sum$i"})); $i++;}
                                                            }
                                                            else if ($cat==2)
                                                            {
                                                                array_push($totalmarks2,$gtotal);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark2$i"},round(${"sum$i"})); $i++;}
                                                            } else {}
                                                        }
                                                    }
                                               }else
                                               {
                                                    $i=1;
                                                    foreach($co_array as $value) { ${"sum$i"}=0; $i++;}
                                                    $A1='';$A2='';$A3='';$A4='';$B5='';$B6='';$B7='';$C8A='';$C8B='';$C9A='';$C9B='';$C10A='';$C10B='';$C11A='';$C11B='';

                                                    $this->db->select('*');
                                                    $this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
                                                    $this->db->where($data);
                                                    $this->db->where('internal_marks_r2021.register_no',$row->register_no);
                                                    $this->db->where('student.status <>','discontinued');
                                                    $this->db->order_by('internal_marks_r2021.register_no');
                                                    $sql=$this->db->get('internal_marks_r2021');
                                                   //echo $this->db->last_query();

                                                    if ($sql->num_rows() ==1) {
                                                        $mrow=$sql->row();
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


                                                        //$data=array('markid'=>$rowsn->markid,'staffid'=>$staffid,'cycle'=>$cycle,'cat'=>$cat);
                                                        $data=array('markid'=>$rowsn->markid,'cycle'=>$cycle,'cat'=>$cat);
                                                        $this->db->select('*');
                                                        $this->db->where($data);
                                                        $query2=$this->db->get('attendance_r2021');

                                                        // var_dump($this->db->last_query());
                                                        if($mrow->gtotal == 'AB')
                                                        {
                                                              $i=1;
                                                              foreach($co_array as $value) { ${"sum$i"}=0; $i++;}
                                                        }else {

                                                            if ($query2->num_rows() > 0)
                                                            {
                                                                $row2=$query2->row();

                                                                foreach($qno as $rowq)
                                                                {

                                                                            $c= $rowq['qnoc'];
                                                                            $m = $rowq['qvalue'];

                                                                            if($c=='CA1' || $c=='CA2' || $c=='CA3' || $c=='CA4' )
                                                                            {
                                                                                $in=1;
                                                                                foreach($co_array  as $covalue) { if($row2->$c == $covalue){${"sum$in"}=${"sum$in"}+$m;}   $in++;}
                                                                            }
                                                                            else if($c=='CB5' || $c=='CB6' || $c=='CB7'  )
                                                                            {
                                                                                 $in=1;
                                                                                 foreach($co_array  as $covalue) { if($row2->$c == $covalue){${"sum$in"}=${"sum$in"}+$m;}   $in++;}
                                                                            }
                                                                            else  if( $c=='C8A' || $c=='C8B' ||  $c=='C9A' || $c=='C9B' || $c=='C10A' || $c=='C10B' || $c=='C11A' || $c=='C11B' )
                                                                            {
                                                                                 $in=1;
                                                                                 foreach($co_array  as $covalue) { if($row2->$c == $covalue){${"sum$in"}=${"sum$in"}+$m;}   $in++;}
                                                                            }
                                                                }
                                                            }
                                                        }
                                                        // var_dump(${"sum$in"});
                                                        if ($cat==1) {
                                                            $cell='background-color: #fdf4e2;';
                                                        } elseif ($cat==2) {
                                                            $cell='background-color:#e9eeff;';
                                                        }

                                                        $in=1;
                                                        foreach($co_array as $value)
                                                        {
                                                          //var_dump(${"sum$in"});
                                                            $table.='<td style="'.$cell.'" name = "CO1['.$cat.']['.$row->register_no.']" >'.round(${"sum$in"}).'</td>';
                                                            $in++;
                                                        }

                                                        if($mrow->gtotal == 'AB')
                                                        {
                                                            if ($cat==1) {
                                                                array_push($totalmarks1,0);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark1$i"},'ab'); $i++;}
                                                            } else if ($cat==2) {
                                                                array_push($totalmarks2,0);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark2$i"},'ab'); $i++;}
                                                            } else {}
                                                        }else {
                                                            if ($cat==1) {
                                                                array_push($totalmarks1,$gtotal);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark1$i"},round(${"sum$i"})); $i++;}
                                                            } else if ($cat==2) {
                                                                array_push($totalmarks2,$gtotal);
                                                                $i=1;
                                                                foreach($co_array as $value) {  array_push(${"qmark2$i"},round(${"sum$i"})); $i++;}
                                                            } else {}
                                                        }
                                                    }
                                               }
                                    }
                            }

                            $trs=$totalmarks=$satarray=array();
                            if($sat_status==1)
                            {
                                  foreach($querysn->result() as $rowsn)
                                  {
                                        $i=1;
                                        foreach($co_array as $value) {${"totalarrays$i"}=array(); $i++;}

                                        $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);
                                        $mark= 0;
                                        $this->db->select('*');
                                        $this->db->where($data);
                                        $this->db->where('sat','1');
                                        $this->db->order_by('register_no');
                                        $sql=$this->db->get('sat_marks');
                                        if ($sql->num_rows() <= 0) {
                                            $this->db->select('*');
                                            $this->db->where($data);
                                            $this->db->where('cat','4');
                                            $this->db->order_by('register_no');
                                            $sql=$this->db->get('internal_marks_r2021');
                                        }

                                        if ($sql->num_rows() > 0) {

                                            $mrow=$sql->row();
                                            // substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;
                                            $smark=$mrow->gtotal;

                                            if($smark == 'AB' || $smark == 'NULL' || $smark == '')
                                            {
                                                $mark=0;
                                                $cell='background-color: #fdf4e2; color:red;';

                                                $in=1;
                                                foreach($co_array as $value){if(${"sco$in"}>0){$table.='<td style="'.$cell.'">NA</td>';}else { $table.='<td style="'.$cell.'">NA</td>';} $in++; }
                                            }
                                            else{
                                            //   $mark=$smark/2;
											                            $mark=$smark;

                                                $cell='background-color: #fdf4e2;';

                                                $in=1;
                                                foreach($co_array as $value)
                                                {
                                                  //echo $row->register_no.' '.$value.' '.(($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100)).' '.$mark.'</br>';
                                                    if((($mark * $sco1/100)+($mark * $sco2/100)+($mark * $sco3/100)+($mark * $sco4/100)+($mark * $sco5/100)+($mark * $sco6/100)+($mark * $sco7/100)+($mark * $sco8/100)) <= $mark)
                                                    {
                                                        if(${"sco$in"}>0){$table.='<td style="'.$cell.'">'.round($mark * ${"sco$in"}/100).'</td>';}else { $table.='<td style="'.$cell.'">0</td>';}
                                                    }
                                                    $in++;
                                                }
                                            }
                                            if($smark == 'AB')
                                            {
                                                $i=1;
                                                foreach($co_array as $value) {  array_push(${"smark$i"},'ab'); $i++;}
                                            }else
                                            {
                                                $i=1;
                                                foreach($co_array as $value)
                                                {
                                                    array_push(${"smark$i"},($mark * ${"sco$i"}/100));
                                                    $i++;
                                                }
                                            }
                                            array_push($satarray,array('sat'=>$mark));
                                        }else{
                                            $cell='background-color: #fdf4e2;';
                                            foreach($co_array as $value){$table.='<td style="'.$cell.'"></td>';}
                                        }
                                  }

                                  $i=1;
                                  foreach($co_array as $value) {  ${"totalarrays$i"} = array_merge(${"qmark1$i"},${"qmark2$i"},${"smark$i"}); $i++;}
                            }

                            if(count($satarray)>0)$totalmarks = array('cat1'=>$totalmarks1,'cat2'=>$totalmarks2,'sat'=>$satarray);
                            else$totalmarks = array('cat1'=>$totalmarks1,'cat2'=>$totalmarks2);

                            if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                            {
                                $i=1;
                                foreach($co_array as $value) { ${"h$i"}=0; $i++;}

                                $largevalue=   max($totalmarks);
                                $largekey = array_search($largevalue, $totalmarks);
                                unset($totalmarks[$largekey]);
                                $largevalue2=   max($totalmarks);
                                $largekey2 = array_search($largevalue2, $totalmarks);

                                /*if ($largekey == 'sat')
                                {
                                    if($largekey2 == 'cat1')
                                    {
                                            $i=1;
                                            foreach($co_array as $value) {
                                                 $c=strtolower($value);
                                                 if(${"total1$c"}>0 || ${"s$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else if($value=='ab') ${"h$i"}= (0+$value2)/(0+(50*${"s$c"}/100));
                                                            else if($value2=='ab') ${"h$i"}= ($value+0)/(${"total1$c"}+0);
                                                            else ${"h$i"}= ($value+$value2)/(${"total1$c"}+(50*${"s$c"}/100));
                                                        }
                                                    }
                                                 }
                                                 $i++;
                                            }

                                    }else if($largekey2 == 'cat2')
                                    {
                                         $i=1;
                                         foreach($co_array as $value) {
                                                $c=strtolower($value);
                                                if(${"s$c"}>0 || ${"total2$c"}>0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else if($value=='ab') ${"h$i"}= (0+$value2)/(0+${"total2$c"});
                                                            else if($value2=='ab') ${"h$i"}= ($value+0)/((50*${"s$c"}/100)+0);
                                                            else ${"h$i"}= ($value+$value2)/((50*${"s$c"}/100)+${"total2$c"});
                                                        }
                                                    }
                                                }
                                                $i++;
                                         }
                                    }
                                }else if ($largekey2 == 'sat')
                                {
                                    if($largekey == 'cat1')
                                    {
                                            $i=1;
                                            foreach($co_array as $value) {
                                                 $c=strtolower($value);
                                                 if(${"total1$c"}>0 || ${"s$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else if($value=='ab') ${"h$i"}= (0+$value2)/(0+(50*${"s$c"}/100));
                                                            else if($value2=='ab') ${"h$i"}= ($value+0)/(${"total1$c"}+0);
                                                            else ${"h$i"}= ($value+$value2)/(${"total1$c"}+(50*${"s$c"}/100));
                                                        }
                                                    }
                                                 }
                                                 $i++;
                                            }
                                    }else if($largekey == 'cat2')
                                    {
                                          $i=1;
                                          foreach($co_array as $value) {
                                                $c=strtolower($value);
                                                if(${"s$c"}>0 || ${"total2$c"}>0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else if($value=='ab') ${"h$i"}= (0+$value2)/(0+${"total2$c"});
                                                            else if($value2=='ab') ${"h$i"}= ($value+0)/((50*${"s$c"}/100)+0);
                                                            else ${"h$i"}= ($value+$value2)/((50*${"s$c"}/100)+${"total2$c"});
                                                        }
                                                    }
                                                }
                                                $i++;
                                          }
                                    }
                                }else{
                                          $i=1;
                                          foreach($co_array as $value) {
                                               $c=strtolower($value);
                                               if(${"total1$c"}>0 || ${"total2$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else if($value=='ab') ${"h$i"}= (0+$value2)/(0+${"total2$c"});
                                                            else if($value2=='ab') ${"h$i"}= ($value+0)/(${"total1$c"}+0);
                                                            else ${"h$i"}= ($value+$value2)/(${"total1$c"}+${"total2$c"});


                                                        }
                                                    }
                                              }
                                              $i++;
                                          }
                                }*/

								if ($largekey == 'sat')
                                {
                                    if($largekey2 == 'cat1')
                                    {
                                          $i=1;
                                          foreach($co_array as $value) {
                                               $c=strtolower($value);
                                               if(${"total1$c"}>0 && ${"s$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                             ${"h$i"}= ((float)$value+(float)$value2)/((float)${"total1$c"}+(float)${"s$c"});
                                                        }
                                                    }
                                               }else if(${"total1$c"}>0 && ${"s$c"}<=0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value/(float)${"total1$c"};
                                                        }
                                                    }
                                               }else if(${"total1$c"}<=0 && ${"s$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value2/(float)${"s$c"};
                                                        }
                                                    }
                                               }
                                               $i++;
                                          }

                                    }else if($largekey2 == 'cat2')
                                    {
                                        $i=1;
                                          foreach($co_array as $value) {
                                               $c=strtolower($value);
                                               if(${"s$c"}>0 && ${"total2$c"}>0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                             ${"h$i"}= ((float)$value+(float)$value2)/((float)${"s$c"}+(float)${"total2$c"});
                                                        }
                                                    }
                                               }else if(${"s$c"}>0 && ${"total2$c"}<=0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value/(float)${"s$c"};
                                                        }
                                                    }
                                               }else if(${"s$c"}<=0 && ${"total2$c"}>0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value2/(float)${"total2$c"};
                                                        }
                                                    }
                                               }
                                               $i++;
                                          }


                                    }
                                }else if ($largekey2 == 'sat')
                                {
                                    if($largekey == 'cat1')
                                    {
                                          $i=1;
                                          foreach($co_array as $value) {
                                               $c=strtolower($value);
                                               if(${"total1$c"}>0 && ${"s$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                             ${"h$i"}= ((float)$value+(float)$value2)/((float)${"total1$c"}+(float)${"s$c"});
                                                        }
                                                    }
                                               }else if(${"total1$c"}>0 && ${"s$c"}<=0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value/(float)${"total1$c"};
                                                        }
                                                    }
                                               }else if(${"total1$c"}<=0 && ${"s$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"smark$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value2/(float)${"s$c"};
                                                        }
                                                    }
                                               }
                                               $i++;
                                          }
                                    }else if($largekey == 'cat2')
                                    {
                                          $i=1;
                                          foreach($co_array as $value) {
                                               $c=strtolower($value);
                                               if(${"s$c"}>0 && ${"total2$c"}>0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                             ${"h$i"}= ((float)$value+(float)$value2)/((float)${"s$c"}+(float)${"total2$c"});
                                                        }
                                                    }
                                               }else if(${"s$c"}>0 && ${"total2$c"}<=0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value/(float)${"s$c"};
                                                        }
                                                    }
                                               }else if(${"s$c"}<=0 && ${"total2$c"}>0){
                                                    foreach (${"smark$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value2/(float)${"total2$c"};
                                                        }
                                                    }
                                               }
                                               $i++;
                                          }

                                    }
                                }else{
                                          $i=1;
                                          foreach($co_array as $value) {
                                               $c=strtolower($value);
                                               if(${"total1$c"}>0 && ${"total2$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                             ${"h$i"}= ((float)$value+(float)$value2)/((float)${"total1$c"}+(float)${"total2$c"});
                                                        }
                                                    }
                                               }else if(${"total1$c"}>0 && ${"total2$c"}<=0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value/(float)${"total1$c"};
                                                        }
                                                    }
                                               }else if(${"total1$c"}<=0 && ${"total2$c"}>0){
                                                    foreach (${"qmark1$i"} as $value){
                                                        foreach(${"qmark2$i"} as $value2){
                                                            if($value=='ab' && $value2=='ab') ${"h$i"}=0;
                                                            else ${"h$i"}= (float)$value2/(float)${"total2$c"};
                                                        }
                                                    }
                                               }
                                               $i++;
                                          }
                                }

                                $in=1;
                                foreach($co_array as $value)
                                {
                                    if((round(${"h$in"},2)*100) >= 70){${"aco$in"}=3;}else if((round(${"h$in"},2)*100) >= 58){${"aco$in"}=2;}else if((round(${"h$in"},2)*100) >= 50){${"aco$in"}=1;}else {${"aco$in"}=0;}
                                   // echo ${"h$in"};
                                    $in++;
                                }

                                if($sat_status==0)
                                {
                                    foreach($co_array as $value)$table.='<td style="background-color:#f7e7ce"></td>';
                                    $table.='<td></td>';

                                    $in=1;
                                    foreach($co_array as $value){   $table.='<td style="background-color:#fdf4e2">'.round(${"h$in"},2).'</td>'; $in++; }
                                    $table.='<td></td>';

                                    foreach($co_array as $value) {  $c=strtolower($value);   $table.='<td style="background-color:#F7FFF2">'.${"a$c"}.'</td>';  array_push($attarray,array('a'.$c => ${"a$c"}));   }
                                }else
                                {
                                    $table.='<td></td>';

                                    $in=1;
                                    foreach($co_array as $value){ $table.='<td style="background-color:#fdf4e2">'.round(${"h$in"},2).'</td>'; $in++;}

                                    $table.='<td></td>';
                                    foreach($co_array as $value) { $c=strtolower($value);   $table.='<td style="background-color:#F7FFF2">'.${"a$c"}.'</td>'; array_push($attarray,array('a'.$c => ${"a$c"}));  }
                                }
                            }

                        }
                }
                $table.='<tr colspan="18"><td></td></tr>';
                $td1=$td2=$td3=$td4=$td5=$td6=$td7=$td8='';
                $i=1;
                foreach($co_array as $value)
                {
                        ${"catcount$i"}=${"s$i"}=${"count$i"}=$catcount=0;
                        $i++;
                }

                if($subjecttype == 'lit1' || $subjecttype == 'lit2' || $subjecttype == 'lit3' || $subjecttype == 'lit4'  || $subjecttype == 'lit5' || $subjecttype == 'lit6' || $subjecttype == 'lit7' )
                {
                            $td1= $td2=$td3='';
                            $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
                            $m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=0;
                            $targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;
                            $catcount= 0;

                            $regno=$this->ccode.substr($batch, -2).$branch;

                            if($this->session->userdata('student_branch')==1000)
                            {
                                if($branch== $this->session->userdata('student_branch'))
                                {

                                        foreach($querysn->result() as $rowsn)
                                        {
                                            $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);

                                            $this->db->select('*');
                                            $this->db->join('student', 'student.register_no=internal_marks_general.register_no');
                                            $this->db->where($data);
                                            $this->db->where('cat','1');
                                            $this->db->where('student.status <>','discontinued');
                                            $this->db->where('gtotal <>','AB');
                                            $this->db->order_by('student.register_no');
                                            $sql=$this->db->get('internal_marks_general')->result();
                                            if(count($sql) <= 0)
                                            {
                                                $this->db->select('*');
                                                $this->db->join('student', 'student.register_no=internal_marks_general.register_no');
                                                $this->db->where($data);
                                                $this->db->where('cat','2');
                                                $this->db->where('student.status <>','discontinued');
                                                $this->db->where('gtotal <>','AB');
                                                $this->db->order_by('student.register_no');
                                                $sql=$this->db->get('internal_marks_general')->result();
                                            }
                                            $catcount=$catcount + count($sql);
                                        }
                                }else{
                                     foreach($querysn->result() as $rowsn)
                                        {
                                            $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);

                                            $this->db->select('*');
                                            $this->db->join('student', 'student.register_no=internal_marks_general.register_no');
                                            $this->db->where($data);
                                            $this->db->where('cat','1');
                                            $this->db->where('student.status <>','discontinued');
                                            $this->db->where('gtotal <>','AB');
                                            $this->db->where("internal_marks_general.register_no like '%".$regno."%'");
                                            $this->db->order_by('student.register_no');
                                            $sql=$this->db->get('internal_marks_general')->result();
                                            if(count($sql) <= 0)
                                            {
                                                $this->db->select('*');
                                                $this->db->join('student', 'student.register_no=internal_marks_general.register_no');
                                                $this->db->where($data);
                                                $this->db->where('cat','2');
                                                $this->db->where('student.status <>','discontinued');
                                                $this->db->where('gtotal <>','AB');
                                                $this->db->where("internal_marks_general.register_no like '%".$regno."%'");
                                                $this->db->order_by('student.register_no');
                                                $sql=$this->db->get('internal_marks_general')->result();
                                            }
                                            $catcount=$catcount + count($sql);
                                        }

                                }
                            }else {
                                if($section == null || $section == '')$data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle );
                                else{
                                    if($sem==2)$data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'student.section_II' => $section);
                                    else $data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'student.section' => $section);
                                }
                                $this->db->select('*');
                                $this->db->join('student', 'student.register_no=internal_marks_general.register_no');
                                $this->db->where($data);
                                $this->db->where('cat','1');
                                $this->db->where('student.status <>','discontinued');
                                $this->db->where('gtotal <>','AB');
                                $this->db->where("internal_marks_general.register_no like '%".$regno."%'");
                                $this->db->order_by('student.register_no');
                                $sql=$this->db->get('internal_marks_general')->result();
                                if(count($sql) <= 0)
                                {
                                            $this->db->select('*');
                                            $this->db->join('student', 'student.register_no=internal_marks_general.register_no');
                                            $this->db->where($data);
                                            $this->db->where('cat','2');
                                            $this->db->where('student.status <>','discontinued');
                                            $this->db->where('gtotal <>','AB');
                                            $this->db->where("internal_marks_general.register_no like '%".$regno."%'");
                                            $this->db->order_by('student.register_no');
                                            $sql=$this->db->get('internal_marks_general')->result();
                                }
                                $catcount=count($sql);
                            }


                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"c21co$in"}>0)${"catcount$in"}=$catcount;

                                ${"target$in"} = $cattarget * ((50*${"c21co$in"})/100) /100 ;

                                foreach(${"qmark1$in"} as $value) {
                                 if(is_numeric($value)) {   if($value>=${"target$in"}){${"m$in"}=${"m$in"}+1;}  }
                                }

                                if(${"catcount$in"}>0)${"targetp$in"} = ${"m$in"}*100/${"catcount$in"};

                                if(${"targetp$in"} > 79.99){${"att$in"} = 3;} else if(${"targetp$in"} > 69.99){${"att$in"}=2;} else if(${"targetp$in"} > 59.99){${"att$in"}=1;}

                                if(${"catcount$in"}>0){$td1.='<td>'.${"catcount$in"}.'</td>';$td2.='<td>'.$cattarget.'</td>';$td3.='<td>'.round(${"targetp$in"}).'</td>';$td4.='<td>'.${"att$in"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';$td4.='<td></td>';}

                                ${"count$in"} = ${"count$in"}+${"catcount$in"};

                                if(${"catcount$in"}<=0){}else{
                                ${"targetp$in"} = ${"m$in"}*100/${"catcount$in"};
                                if(${"targetp$in"} > 79.99){${"att$in"} = 3;} else if(${"targetp$in"} > 69.99){${"att$in"}=2;} else if(${"targetp$in"} > 59.99){${"att$in"}=1;}
                                    if(${"att$in"} !=0){
                                        ${"s$in"}=${"s$in"}+(${"catcount$in"}*${"att$in"});
                                    }
                                }
                                $in++;
                            }
                }else if($subjecttype == 'theory')
                {
                        for ($cat=1;$cat <=$noofcat; $cat++)
                        {
                                    $r=$co=$qno=$co1=$co2=$co3=$co4=$co5=$co6=$co7=$co8=$temp[]=array();
                                    $cattarget1 = $cattarget2 = $cattarget3 = $cattarget4 = $cattarget5 = $cattarget6 = $cattarget7 = $cattarget8 = $m1 = $m2 = $m3 = $m4 = $m5 = $m6 = $m7 = $m8 = 0;
                                    $catcount1=$catcount2=$catcount3=$catcount4=$catcount5=$catcount6=$catcount7=$catcount8=$catcount=0;
                                    $regno=$this->ccode.substr($batch, -2).$branch;
                                    if ($regulation >= 2021)
                                    {
                                        if($subject == 'UGE2177')
                                        {
                                                $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
												$targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;

												if($this->session->userdata('student_branch')==1000)
                                                {
                                                    foreach($querysn->result() as $rowsn)
                                                    {
                                                        $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle,'cat'=>$cat);
                                                        $this->db->select('*');
                                                        $this->db->join('student', 'student.register_no=internal_marks_eg.register_no');
                                                        $this->db->where($data);
                                                        $this->db->where('student.status <>','discontinued');
                                                        $this->db->where('gtotal <>','AB');
                                                        $this->db->order_by('student.register_no');
                                                        $sql=$this->db->get('internal_marks_eg')->result();
                                                        $catcount=$catcount + count($sql);
                                                    }

                                                }else {
                                                    if($section == null || $section == '')$data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'cat' => $cat);
                                                    else
                                                    {
                                                        if($sem==2)$data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'cat' => $cat,'student.section_II' => $section);
                                                        else $data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'cat' => $cat,'student.section' => $section);
                                                    }
                                                    $this->db->select('*');
                                                    $this->db->join('student', 'student.register_no=internal_marks_eg.register_no');
                                                    $this->db->where($data);
                                                    $this->db->where('student.status <>','discontinued');
                                                    $this->db->where('gtotal <>','AB');
                                                    $this->db->where("internal_marks_eg.register_no like '%".$regno."%'");
                                                    $this->db->order_by('student.register_no');
                                                    $sql=$this->db->get('internal_marks_eg')->result();
                                                    $catcount=count($sql);
                                                }


                                                $this->db->select('*');
                                                $this->db->where($data);
                                                $query5=$this->db->get('attendance_eg');

                                                foreach($query5->result() as $row)
                                                {
                                                    $co['CA1']=$row->CA1;
                                                    $co['CA2']=$row->CA2;
                                                    $co['CA3']=$row->CA3;
                                                    $co['CA4']=$row->CA4;
                                                    $co['CB5']=$row->CB5;
                                                    $co['CB6']=$row->CB6;
                                                }

                                                foreach($co as $key=>$value)
                                                {
                                                    $i=1;
													foreach($co_array as $covalue)
                                                    {
                                                        if($value == $covalue)
                                                        {
                                                            if($key == 'CA1' ){$temp['A1'] = substr($value,2);}
                                                            if($key == 'CA2' ){$temp['A2'] = substr($value,2);}
                                                            if($key == 'CA3' ){$temp['A3'] = substr($value,2);}
                                                            if($key == 'CA4' ){$temp['A4'] = substr($value,2);}
                                                            if($key == 'CB5' ){$temp['B5'] = substr($value,2);}
                                                            if($key == 'CB6' ){$temp['B6'] = substr($value,2);}
                                                            ${"catcount$i"}=$catcount; ${"cattarget$i"} = $cattarget;
                                                        }
														$i++;
                                                    }
                                                }

                                                $i=1;
                                                foreach($co_array  as $covalue)
                                                {
                                                    ${"count$i"}  =  ${"count$i"} + ${"catcount$i"};

                                                    if($temp['A1'] <= $temp['A2'])
                                                    {
                                                        if($temp['A1'] == $i){array_push(${"co$i"},15);}
                                                    }else {
                                                        if($temp['A2'] == $i){array_push(${"co$i"},15);}
                                                    }

                                                    if($temp['A3'] <= $temp['A4'])
                                                    {
                                                        if($temp['A3'] == $i){array_push(${"co$i"},15);}
                                                    }else {
                                                        if($temp['A4'] == $i){array_push(${"co$i"},15);}
                                                    }

                                                    if($temp['B5'] <= $temp['B6'])
                                                    {
                                                        if($temp['B5'] == $i){array_push(${"co$i"},20);}
                                                    }else {
                                                        if($temp['B6'] == $i){array_push(${"co$i"},20);}
                                                    }
                                                    $i++;
                                                }
                                        }
                                        else
                                        {
                                                $i=1;
                                                foreach($co_array as $value)
                                                {
	                                                 ${"att$i"}=${"targetp$i"}=0;
                                                     $i++;
                                                }

                                                if($this->session->userdata('student_branch')==1000)
                                                {
                                                    if($branch == $this->session->userdata('student_branch'))
                                                    {
                                                        foreach($querysn->result() as $rowsn)
                                                        {
                                                            $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle,'cat'=>$cat);

                                                            $this->db->select('*');
                                                            $this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
                                                            $this->db->where($data);
                                                            $this->db->where('student.status <>','discontinued');
                                                            $this->db->where('gtotal <>','AB');
                                                            $this->db->order_by('student.register_no');
                                                            $sql=$this->db->get('internal_marks_r2021')->result();

                                                            $catcount=$catcount + count($sql);
                                                        }
                                                    }else{
                                                        foreach($querysn->result() as $rowsn)
                                                        {
                                                            $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle,'cat'=>$cat);

                                                            $this->db->select('*');
                                                            $this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
                                                            $this->db->where($data);
                                                            $this->db->where('student.status <>','discontinued');
                                                            $this->db->where('gtotal <>','AB');
                                                            $this->db->where("internal_marks_r2021.register_no like '%".$regno."%'");
                                                            $this->db->order_by('student.register_no');
                                                            $sql=$this->db->get('internal_marks_r2021')->result();

                                                            $catcount=$catcount + count($sql);
                                                        }
                                                    }
                                                }else {
                                                    if($section == null || $section == '')$data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'cat' => $cat);
                                                    else
                                                    {
                                                        if($sem==2)$data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'cat' => $cat,'student.section_II' => $section);
                                                        else $data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'cat' => $cat,'student.section' => $section);
                                                    }
                                                    $this->db->select('*');
                                                    $this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
                                                    $this->db->where($data);
                                                    $this->db->where('student.status <>','discontinued');
                                                    $this->db->where('gtotal <>','AB');
                                                    $this->db->where("internal_marks_r2021.register_no like '%".$regno."%'");
                                                    $this->db->order_by('student.register_no');
                                                    $sql=$this->db->get('internal_marks_r2021')->result();

                                                    $catcount=count($sql);
                                                }


                                                //$adata = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'cat' => $cat);
                                                $adata = array('markid' => $markid,'cycle'=>$cycle,'cat' => $cat);
                                                $this->db->select('*');
                                                $this->db->where($adata);
                                                $query5=$this->db->get('attendance_r2021');

                                                foreach($query5->result() as $row)
                                                {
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
                                                         $i=1;
                                                         foreach($co_array  as $covalue)
                                                         {
                                                             if($value == $covalue)
                                                             {
                                                                if($key == 'C8A' || $key == 'C8B'){$temp[8] = substr($value,2);}
                                                                if($key == 'C9A' || $key == 'C9B'){$temp[9] = substr($value,2);}
                                                                if($key == 'C10A' || $key == 'C10B'){$temp[10] = substr($value,2);}
                                                                if($key == 'C11A' || $key == 'C11B'){$temp[11] = substr($value,2);}
                                                                ${"catcount$i"}=$catcount; ${"cattarget$i"} = $cattarget;
                                                             }
                                                             $i++;
                                                         }
                                                    }else{
                                                         $i=1;
                                                         foreach($co_array  as $covalue)
                                                         {
                                                             if($value == $covalue)
                                                             {
                                                                if($key == 'CA1' || $key == 'CA2' || $key == 'CA3' || $key == 'CA4'){array_push(${"co$i"},2);}
                                                                else if($key == 'CB5' || $key == 'CB6' || $key == 'CB7'){array_push(${"co$i"},6);}
                                                                ${"catcount$i"}=$catcount; ${"cattarget$i"} = $cattarget;
                                                             }
                                                             $i++;
                                                         }
                                                    }
                                                }

                                                $i=1;
                                                foreach($co_array  as $covalue)
                                                {
                                                    ${"count$i"}  =  ${"count$i"} + ${"catcount$i"};

                                                    $covalue=strtolower($covalue);
                                                    if($temp[8] >= $temp[9])
                                                    {
                                                        if($temp[8] == $i){array_push(${"co$i"},12);}
                                                    }else {
                                                        if($temp[9] == $i){array_push(${"co$i"},12);}
                                                    }
                                                    if($temp[10] >= $temp[11])
                                                    {
                                                        if($temp[10] == $i){array_push(${"co$i"},12);}
                                                    }else {
                                                        if($temp[11] == $i){array_push(${"co$i"},12);}
                                                    }
                                                    $i++;
                                                }
                                        }

                                        if($cat==1){
                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                ${"target$in"} = ${"cattarget$in"} * array_sum(${"co$in"}) /100 ;

                                                foreach(${"qmark1$in"} as $value) {
                                                    if(is_numeric($value)) { if($value>=${"target$in"}){${"m$in"}=${"m$in"}+1;}   }
                                                }


                                                if(${"catcount$in"}<=0){}else{
                                                ${"targetp$in"} = ${"m$in"}*100/${"catcount$in"};
                                                if(${"targetp$in"} > 79.99){${"att$in"} = 3;} else if(${"targetp$in"} > 69.99){${"att$in"}=2;} else if(${"targetp$in"} > 59.99){${"att$in"}=1;}
                                                    if(${"att$in"} !=0){
                                                        ${"s$in"}=${"s$in"}+(${"catcount$in"}*${"att$in"});
                                                    }
                                                }

                                                $td1.='<td>'.${"catcount$in"}.'</td>';
                                                $td2.='<td>'.${"cattarget$in"}.'</td>';
                                                $td3.='<td>'.round(${"targetp$in"}).'</td>';
                                                $td4.='<td>'.${"att$in"}.'</td>';

                                                $in++;
                                            }
                                        } else if($cat==2){
                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                ${"target$in"} = ${"cattarget$in"} * array_sum(${"co$in"}) /100 ;

                                                foreach(${"qmark2$in"} as $value) {
                                                    if(is_numeric($value)) { if($value>=${"target$in"}){${"m$in"}=${"m$in"}+1;}  }
                                                }

                                                if(${"catcount$in"}<=0){}else{
                                                ${"targetp$in"} = ${"m$in"}*100/${"catcount$in"};
                                                if(${"targetp$in"} > 79.99){${"att$in"} = 3;} else if(${"targetp$in"} > 69.99){${"att$in"}=2;} else if(${"targetp$in"} > 59.99){${"att$in"}=1;}
                                                    if(${"att$in"} !=0){
                                                        ${"s$in"}=${"s$in"}+(${"catcount$in"}*${"att$in"});
                                                    }
                                                }

                                                $td1.='<td>'.${"catcount$in"}.'</td>';
                                                $td2.='<td>'.${"cattarget$in"}.'</td>';
                                                $td3.='<td>'.round(${"targetp$in"}).'</td>';
                                                $td4.='<td>'.${"att$in"}.'</td>';
                                                $in++;
                                            }
                                        }else{}
                                    }
                        }
                }

                 if($sat_status == 1)
                {

                            $regno=$this->ccode.substr($batch, -2).$branch;
							$targetsp1=$targetsp2=$targetsp3=$targetsp4=$targetsp5=$targetsp6=$targetsp7=$targetsp8=0;
                            $i=1;
                            foreach($co_array as $value) {${"targt$i"}=${"atts$i"}=${"satcount$i"}=${"a$i"}=$satcount=0; $i++;}

                            if($this->session->userdata('student_branch')==1000)
                            {
                               if($branch ==  $this->session->userdata('student_branch'))
                               {
                                    foreach($querysn->result() as $rowsn)
                                    {
                                        $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);
                                        $this->db->select('*');
                                        $this->db->join('student', 'student.register_no=sat_marks.register_no');
                                        $this->db->where($data);
                                        $this->db->where('sat','1');
                                        $this->db->where('student.status <>','discontinued');
                                        $this->db->where('gtotal <>','AB');
                                        // $this->db->where("sat_msarks.register_no like '%".$regno."%'");
                                        $this->db->order_by('student.register_no');
                                        $sql=$this->db->get('sat_marks')->result();
                                        $satcount=$satcount + count($sql);
                                        if($satcount <= 0)
                                        {
                                            $this->db->select('*');
                                            $this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
                                            $this->db->where($data);
                                            $this->db->where('student.status <>','discontinued');
                                            $this->db->where('cat','4');
                                            $this->db->where('gtotal <>','AB');
                                            //$this->db->where("internal_marks_r2021.register_no like '%".$regno."%'");
                                            $this->db->order_by('student.register_no');
                                            $sql=$this->db->get('internal_marks_r2021')->result();
                                            $satcount=$satcount + count($sql);
                                        }
                                    }
                               }else{
                                    foreach($querysn->result() as $rowsn)
                                    {
                                        $data = array('staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);

                                        $this->db->select('*');
                                        $this->db->join('student', 'student.register_no=sat_marks.register_no');
                                        $this->db->where($data);
                                        $this->db->where('sat','1');
                                        $this->db->where('student.status <>','discontinued');
                                        $this->db->where('gtotal <>','AB');
                                        $this->db->where("sat_marks.register_no like '%".$regno."%'");
                                        $this->db->order_by('student.register_no');
                                        $sql=$this->db->get('sat_marks')->result();

                                        $satcount=$satcount + count($sql);
                                        if($satcount <= 0)
                                        {
                                            $this->db->select('*');
                                            $this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
                                            $this->db->where($data);
                                            $this->db->where('student.status <>','discontinued');
                                            $this->db->where('cat','4');
                                            $this->db->where('gtotal <>','AB');
                                            $this->db->where("internal_marks_r2021.register_no like '%".$regno."%'");
                                            $this->db->order_by('student.register_no');
                                            $sql=$this->db->get('internal_marks_r2021')->result();
                                            $satcount=$satcount + count($sql);
                                        }
                                    }

                               }

                            }else {
                                if($section == null || $section == '')$data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle);
                                else
                                {
                                    if($sem==2) $data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'student.section_II' => $section);
                                    else  $data = array('staffid'=>$staffid,'markid' => $markid,'cycle'=>$cycle,'student.section' => $section);
                                }
                                $this->db->select('*');
                                $this->db->join('student', 'student.register_no=sat_marks.register_no');
                                $this->db->where($data);
                                $this->db->where('student.status <>','discontinued');
                                $this->db->where('sat','1');
                                $this->db->where('gtotal <>','AB');
                                $this->db->where('gtotal <>',NULL);
                                $this->db->where("sat_marks.register_no like '%".$regno."%'");
                                $this->db->order_by('student.register_no');
                                $sql=$this->db->get('sat_marks')->result();
                                $satcount=count($sql);
                                if($satcount <= 0)
                                {
                                    $this->db->select('*');
                                    $this->db->join('student', 'student.register_no=internal_marks_r2021.register_no');
                                    $this->db->where($data);
                                    $this->db->where('student.status <>','discontinued');
                                    $this->db->where('cat','4');
                                    $this->db->where('gtotal <>','AB');
                                    $this->db->where('gtotal <>',NULL);
                                    $this->db->where("internal_marks_r2021.register_no like '%".$regno."%'");
                                    $this->db->order_by('student.register_no');
                                    $sql=$this->db->get('internal_marks_r2021')->result();
                                    $satcount=count($sql);
                                }

								//echo $this->db->last_query();

                            }

                            $in=1;
                            foreach($co_array as $value)
                            {
                                ${"targt$in"} = $cattarget * ((50 * ${"sco$in"} /100)/100) ;

                                $i=1;
                                foreach(${"smark$in"} as $value)
                                {
                                    if(is_numeric($value)) { if($value>=${"targt$in"})  {  ${"a$in"}=${"a$in"}+1; }  }
                                }

                                if(${"sco$in"}>0){
                                    ${"satcount$in"}=$satcount;
                                    if(${"satcount$in"} > 0)${"targetsp$in"} = ${"a$in"}*100/${"satcount$in"};

                                    //echo 'satcnt-'.${"satcount$in"}.'-'.${"targetsp$in"}.'-'.${"a$in"}.'<br>';
                                    if(${"targetsp$in"} > 79.99){${"atts$in"} = 3;} else if(${"targetsp$in"} > 69.99){${"atts$in"}=2;} else if(${"targetsp$in"} > 59.99){${"atts$in"}=1;}
                                    if(${"atts$in"} !=0){
                                        ${"s$in"}=${"s$in"}+(${"satcount$in"}*${"atts$in"});
                                    }
                                    $td1.='<td>'.${"satcount$in"}.'</td>';$td2.='<td>'.$cattarget.'</td>';$td3.='<td>'.round(${"targetsp$in"}).'</td>';$td4.='<td>'.${"atts$in"}.'</td>';
                                }else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';$td4.='<td></td>';}

                                ${"count$in"}=${"count$in"}+${"satcount$in"};

                                $in++;
                            }
                }

                if($this->session->userdata('student_branch')==1000) $colspan=4;
                else $colspan=3;

                if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                {
                        $in=1;
                        foreach($co_array as $value)
                        {
                            if(${"count$in"} !=0){
                                $td5.='<td>'.round((${"s$in"}/${"count$in"}),2).'</td>';
                                $this->session->set_userdata('C'.$in,round((${"s$in"}/${"count$in"}),2));
                                $this->session->set_userdata('internalw'.$in,$internalw);
                            }else{$td5.='<td></td>';$this->session->set_userdata('C'.$in,'0',2);$this->session->set_userdata('internalw'.$in,'0');}

                            $in++;
                        }

                        $table.='<tr>
                                    <td   class="cell-green" colspan="'.$colspan.'"> No. of Students Appeared</td>
                                    '.$td1.'
                                    </tr>
                                    <tr>
                                    <td  class="cell-green" colspan="'.$colspan.'">Target (%)</td>
                                    '.$td2.'
                                    </tr>
                                    <tr>
                                    <td  class="cell-green" colspan="'.$colspan.'"> % of students more than Target</td>
                                    '.$td3.'
                                    </tr>
                                    <tr>
                                    <td  class="cell-green" colspan="'.$colspan.'">Attainment</td>
                                    '.$td4.'
                                        </tr>';
                        $table.='<tr colspan="18"><td></td></tr>

                                <tr>
                                    <td  class="cell-blue" colspan="'.$colspan.'"> Final Attainment</td>
                                    '.$td5.'
                                </tr>';
                        $table.='</tr>';

                        $table.='</tr>';
                }
                else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                {
                    $td6='';
                    if($subjecttype == 'theory')
                    {
                      $in=1;
                      foreach($co_array as $value)
                      {
                          if(${"count$in"} !=0){
                              $td6.='<td>'.round((${"s$in"}/${"count$in"}),2).'</td>';
                              $this->session->set_userdata('C'.$in,round((${"s$in"}/${"count$in"}),2));
                              $this->session->set_userdata('internalw'.$in,$internalw);
                          }else{$td6.='<td></td>';$this->session->set_userdata('C'.$in,'0',2);$this->session->set_userdata('internalw'.$in,'0');}

                          $in++;
                      }
                  //var_dump($attarray);

                      //  $in=1;
                      /*  foreach($co_array as $value)
                        {
							 //var_dump($attarray);
                            if( array_sum(array_column($attarray,'aco'.$in))  > 0)
                          {


                              $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2).'</td>';
                              $this->session->set_userdata('C'.$in,round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2));
                              $this->session->set_userdata('internalw'.$in,$internalw);
                          }else{$td6.='<td></td>';$this->session->set_userdata('C'.$in,'0',2);$this->session->set_userdata('internalw'.$in,'0');}

                            $in++;
                        }*/


                          $ac=(count($co_array)*4) + 5;
                          $table.='<tr colspan="18"></tr>

                                <tr>
                                    <td  class="cell-blue" colspan="'.$ac.'"> Average Attainment</td>
                                    '.$td6.'
                                </tr>';
                          $table.='</tr>';
                    }else if($subjecttype == 'lit1' || $subjecttype == 'lit2' || $subjecttype == 'lit3'  || $subjecttype == 'lit4' || $subjecttype == 'lit5' || $subjecttype == 'lit6'  || $subjecttype == 'lit7')
                    {
                        $in=1;
                        foreach($co_array as $value)
                        {
                            if( array_sum(array_column($attarray,'aco'.$in))  > 0)
                          {
                              $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2).'</td>';
                              $this->session->set_userdata('C'.$in,round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2));
                              $this->session->set_userdata('internalw'.$in,$internalw);
                          }else{$td6.='<td></td>';$this->session->set_userdata('C'.$in,'0',2);$this->session->set_userdata('internalw'.$in,'0');}

                            $in++;
                        }

                        $ac=(count($co_array)*3) + 5;
                          $table.='<tr colspan="18"></tr>
                                    <td  class="cell-blue" colspan="'.$ac.'"> Average Attainment</td>
                                    '.$td6.'
                                </tr>';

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

                $table.='<tr> <td ></td></tr>'  ;

                $session=date('F Y', strtotime($cycle));
                $table.='<tfoot>
                    <tr>
                    <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportCASreport">Export CAT Assesment Report To Excel</button>
                    </td></tr>
                </tfoot>';
                $table.='</table>';
                return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
        }
    }

    //-------below function is to calculate internal assesment attainment for LAB subject
    public function copo_labinternal_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$internalw,$expcount,$co_array,$lco1,$lco2,$lco3,$lco4,$lco5,$lco6,$lco7,$lco8)
    {
        $colspan = 0;
        $branchinfo=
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

        $markidarray=array();
        $this->db->select('*');
        $this->db->from('sublink');
        $this->db->where($data);
        $this->db->order_by('markid');
        $queryn=$this->db->get();
        $rown = $queryn->row();
        $markid = $rown->markid;

        $table=$at=$ad=$t=$tl=$td='';

        if ($query->num_rows() > 0)
        {
                $sno=1;
                $catarr=array();
                $t1=$t2=$t3=$t4=$t5=$t6=$t7=$t8=0;

                $ind=1;
                foreach($co_array as $value)
                {
                    $t.=    '<td  class="cell-51" rowspan="2">CO'.$ind.'</td>';
                            $ind++;
                }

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
                        <tr><th style="font-size:25px;background-color: #B89E3E;" colspan="18">Attainment Calculation for Continous Assesment</th></tr>
                        <tr>
                            <td  class="cell-29" rowspan="3">Sl.No.</td>
                            <td  class="cell-29" rowspan="3">Register No</td>
                            <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                            <td  class="cell-45" colspan="'.count($co_array).'">Attainment Value</td>
                            '.$at.'
                            <!-- <td></td>
                            <td  class="cell-45" colspan="'.count($co_array).'">Attainment</td> -->

                        </tr>
                        <tr>
                            <td  class="cell-29" colspan="'.$colspan.'" >Assessment  Test</td>
                            '.$t.'
                        </tr>
                        <tr>
                            <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                            '.$td.'
                            '.$ad.'


                        </tr>
                        </thead>';
                $table .= '<tbody>';

                $tdx = '';
                $amark1  = $amark2  = $amark3  = $amark4  = $amark5  = $amark6  = $amark7  = $amark8  = $attarray = array();

                foreach ($query->result() as $row)
                {

                       $s1=$s2=$s3=$s4=$s5=$s6=$s7=$s8=0;
                       $n1=$n2=$n3=$n4=$n5=$n6=$n7=$n8=0;
                       $c1=$c2=$c3=$c4=$c5=$c6=$c7=$c8=0;

                       $table.='<tr>';
                       $table.='<td class="text-center">'.$sno++.'</td>';
                       $table.='<td class="text-center">'.$row->register_no.'</td>';
                       $table.='<td class="text-left">'.$row->name.'</td>';

                       if($this->session->userdata('student_branch')==1000)
                       {
                           $table.='<td  class="text-left">'.$row->section_I.'</td>';
                       }

                       $A1=0;
                       $qno =array();
                       $mark='';
                       foreach($querysn->result() as $rowsn)
                       {

                            $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);


                            $this->db->select('*');
                            $this->db->where($data);
                            $this->db->order_by('register_no');
                            $sql=$this->db->get('internal_marks_lab');

                            if ($sql->num_rows() ==1) {
                                $mrow=$sql->row();
                                substr($mrow->gtotalto100, -2)=='.0' ? $mark=substr($mrow->gtotalto100, 0, -2) : $mark=$mrow->gtotalto100;

                                $cell='background-color: #fdf4e2';

                                $in=1;
                                foreach($co_array as $value)
                                {
                                    if(${"lco$in"}>0){$table.='<td style="'.$cell.'">'.round($mark * ${"lco$in"}/100).'</td>';  }else { $table.='<td style="'.$cell.'"></td>';}
                                    $in++;
                                }
                            }
                       }

                       //$table.='<td></td>';

                           array_push($amark1,$mark);
                           array_push($amark2,$mark);
                           array_push($amark3,$mark);
                           array_push($amark4,$mark);
                           array_push($amark5,$mark);
                           array_push($amark6,$mark);
                           array_push($amark7,$mark);
                           array_push($amark8,$mark);

                           if($mark > 70){$aco1=3;}else if($mark > 58){$aco1=2;}else if($mark > 50){$aco1=1;} else {$aco1=0;}
                           if($mark > 70){$aco2=3;}else if($mark > 58){$aco2=2;}else if($mark > 50){$aco2=1;} else {$aco2=0;}
                           if($mark > 70){$aco3=3;}else if($mark > 58){$aco3=2;}else if($mark > 50){$aco3=1;} else {$aco3=0;}
                           if($mark > 70){$aco4=3;}else if($mark > 58){$aco4=2;}else if($mark > 50){$aco4=1;} else {$aco4=0;}
                           if($mark > 70){$aco5=3;}else if($mark > 58){$aco5=2;}else if($mark > 50){$aco5=1;} else {$aco5=0;}
                           if($mark > 70){$aco6=3;}else if($mark > 58){$aco6=2;}else if($mark > 50){$aco6=1;} else {$aco6=0;}
                           if($mark > 70){$aco7=3;}else if($mark > 58){$aco7=2;}else if($mark > 50){$aco7=1;} else {$aco7=0;}
                           if($mark > 70){$aco8=3;}else if($mark > 58){$aco8=2;}else if($mark > 50){$aco8=1;} else {$aco8=0;}



                       if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                       {
                        $table.='<td></td>';

                        $in=1;
                        foreach($co_array as $value)
                        {
                            $table.='<td style="background-color:#F7FFF2">'.round(${"aco$in"}).'</td>';
                            $in++;
                        }
                        array_push($attarray,array('aco1'=>$aco1,'aco2'=>$aco2,'aco3'=>$aco3,'aco4'=>$aco4,'aco5'=>$aco5,'aco6'=>$aco6,'aco7'=>$aco7,'aco8'=>$aco8));
                       }


                }
                $td1= $td2=$td3='';
                $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
                $m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=0;
                $targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;


                            $count1=count($amark1);
                            $count2=count($amark2);
                            $count3=count($amark3);
                            $count4=count($amark4);
                            $count5=count($amark5);
                            if($regulation >= 2021){
                                $count6=count($amark6);
                                $count7=count($amark7);
                                $count8=count($amark8);
                            }


                            foreach($amark1 as $value) {
                                if($value>=($cattarget/10)){$m1=$m1+1;}
                            }
                            foreach($amark2 as $value) {
                                if($value>=($cattarget/10)){$m2=$m2+1;}
                            }
                            foreach($amark3 as $value) {
                                if($value>=($cattarget/10)){$m3=$m3+1;}
                            }
                            foreach($amark4 as $value) {
                                if($value>=($cattarget/10)){$m4=$m4+1;}
                            }
                            foreach($amark5 as $value) {
                                if($value>=($cattarget/10)){$m5=$m5+1;}
                            }
                            if($regulation >= 2021){
                                foreach($amark6 as $value) {
                                    if($value>=($cattarget/10)){$m6=$m6+1;}
                                }
                                foreach($amark7 as $value) {
                                    if($value>=($cattarget/10)){$m7=$m7+1;}
                                }
                                foreach($amark8 as $value) {
                                    if($value>=($cattarget/10)){$m8=$m8+1;}
                                }
                            }

                            if($count1>0)$targetp1 = $m1*100/$count1;
                            if($count2>0)$targetp2 = $m2*100/$count2;
                            if($count3>0)$targetp3 = $m3*100/$count3;
                            if($count4>0)$targetp4 = $m4*100/$count4;
                            if($count5>0)$targetp5 = $m5*100/$count5;
                            if($regulation >= 2021){
                                if($count6>0)$targetp6 = $m6*100/$count6;
                                if($count7>0)$targetp6 = $m7*100/$count7;
                                if($count8>0)$targetp6 = $m8*100/$count8;
                            }

                            if($targetp1 > 79.99){$att1 = 3;} else if($targetp1 > 69.99){$att1=2;} else if($targetp1 > 59.99){$att1=1;}
                            if($targetp2 > 79.99){$att2 = 3;} else if($targetp2 > 69.99){$att2=2;} else if($targetp2 > 59.99){$att2=1;}
                            if($targetp3 > 79.99){$att3 = 3;} else if($targetp3 > 69.99){$att3=2;} else if($targetp3 > 59.99){$att3=1;}
                            if($targetp4 > 79.99){$att4 = 3;} else if($targetp4 > 69.99){$att4=2;} else if($targetp4 > 59.99){$att4=1;}
                            if($targetp5 > 79.99){$att5 = 3;} else if($targetp5 > 69.99){$att5=2;} else if($targetp5 > 59.99){$att5=1;}
                            if($regulation >= 2021){
                                if($targetp6 > 79.99){$att6 = 3;} else if($targetp6 > 69.99){$att6=2;} else if($targetp6 > 59.99){$att6=1;}
                                if($targetp7 > 79.99){$att7 = 3;} else if($targetp7 > 69.99){$att7=2;} else if($targetp7 > 59.99){$att7=1;}
                                if($targetp8 > 79.99){$att8 = 3;} else if($targetp8 > 69.99){$att8=2;} else if($targetp8 > 59.99){$att8=1;}
                            }


                            $in=1;
                            foreach($co_array as $value)
                            {
                                //$td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$in"}).'</td>';$td3.='<td>'.${"att$in"}.'</td>';
								if(${"lco$in"}>0){
                                    $td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$in"}).'</td>';$td3.='<td>'.${"att$in"}.'</td>';
                                }else{
                                    $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';
                                }

                                if(${"count$in"}>0){
                                    $this->session->set_userdata('LAB_i'.$in,${"att$in"});
                                    $this->session->set_userdata('labw'.$in,$internalw);
                                }else{$this->session->set_userdata('LAB_i'.$in,'0',2);$this->session->set_userdata('labw'.$in,'0');}

                                $in++;
                            }

                                if($regulation >= 2021 ) {
                                         if($this->session->userdata('student_branch')==1000)
                                         {
                                             $colspan=4;
                                         }else{
                                             $colspan=3;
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

                    $in=1;
                    foreach($co_array as $value)
                    {
                        if( array_sum(array_column($attarray,'aco'.$in))  > 0)
                        {
                            $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2).'</td>';
                            $this->session->set_userdata('LAB_i'.$in,round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2));
                            $this->session->set_userdata('labw'.$in,$internalw);
                        }else{$td6.='<td></td>';$this->session->set_userdata('LAB_i'.$in,'0',2);$this->session->set_userdata('labw'.$in,'0');}

                        $in++;
                    }



                       $colspan = $colspan +4;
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
                         <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportlabinternalreport">Export Internal Lab Report To Excel</button>
                         </td></tr>
                        </tfoot>';
                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
        }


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

        $markidarray=array();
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
        $tl='';
        $Exp='';

        $cnt=0;

        if ($query->num_rows() > 0)
        {
                $sno=1;
                $catarr=array();

                $sno=1;

                        $t1=$t2=$t3=$t4=$t5=$t6=$t7=$t8=0;

                        $COA1=$COA2=$COA3=$COA4=$COA5=$COA6=$CO7A=$CO7B=$CO8A=$CO8B=$CO9A=$CO9B=$CO10A=$CO10B=$CO11A=$CO11B=$CO12A=$CO12B=$CO13A=$CO13B='';
                        $COA1R=$COA2R=$COA3R=$COA4R=$COA5R=$COA6R=$CO7AR=$CO7BR=$CO8AR=$CO8BR=$CO9AR=$CO9BR=$CO10AR=$CO10BR=$CO11AR=$CO11BR=$CO12AR=$CO12BR=$CO13AR=$CO13BR='';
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
                                <td  class="cell-29" colspan="'.$colspan.'" >Assessment  Test</td>

                                  <td></td>

                            </tr>

                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                                '.$ad.'
                            </tr>
                            </thead>';
                        $table .= '<tbody>';





                $tdx = '';

                $amark1  = array();
                $amark2  = array();
                $amark3 = array();
                $amark4  = array();
                $amark5  = array();
                $amark6  = array();
                $amark7  = array();
                $amark8  = array();

                $attarray  = array();

                foreach ($query->result() as $row)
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

                    $table.='<tr>';
                    $table.='<td class="text-center">'.$sno++.'</td>';
                    $table.='<td  class="text-center">'.$row->register_no.'</td>';
                    $table.='<td  class="text-left">'.$row->name.'</td>';
                        if($this->session->userdata('student_branch')==1000)
                        {
                            $table.='<td  class="text-left">'.$row->section_I.'</td>';
                        }

                       $A1=0;
                       $qno =array();

                       foreach($querysn->result() as $rowsn)
                       {

                            $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);
                            //  var_dump($data);
                            $mark='';

                            $this->db->select('*');
                            $this->db->where($data);
                            $this->db->order_by('register_no');
                            $sql=$this->db->get('esemlab_marks');

                            if ($sql->num_rows() >=1) {
                                $mrow=$sql->row();
                                substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;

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

									$table.='<td style="display: none;" class="noExl" name="mark['.$row->register_no.']" id="mark['.$row->register_no.']"  value="'.$mrow->marks.'">'.$mrow->marks.'</td>';
								}else{
									if($mrow->marks == 'AB')
									{
										 $cell='background-color: #fdf4e2;';
										 $table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">AB</td>';
										 $i=1;
										 foreach($co_array as $value) { $c=strtolower($value);  $table.='<td style="'.$cell.'">-</td>'; array_push(${"emark$i"},'ab');    $i++; }
									}else {

										$cell='background-color: #fdf4e2';
										$table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">'.$mrow->experiment.'</td>';

										$dataexp = array('staffid'=>$rowsn->staffid,'subcode' => $subject,'program' => $branch,'sem'=> $sem,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
										$this->db->select('*');
										$this->db->where($dataexp);
										$sqlexpw=$this->db->get('copo_weightage');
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



                       $colspan = $colspan +4;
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
    /*public function copo_assignment_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$wco11,$wco12,$wco13,$wco14,$wco15,$wco16,$wco17,$wco18,$wco21,$wco22,$wco23,$wco24,$wco25,$wco26,$wco27,$wco28,$internalw,$co_array)
    {
        $colspan = 0;
        $staffid=$this->session->userdata('subject_staffid');
        $branchinfo=$this->GMS->get_branch_info($branch);
        $query = $this->get_student($cycle,$subject,$branch,$batch,$sem,$section);
        $querysn = $this->get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section);

        if($this->session->userdata('student_branch')==1000)
        {               $colspan = 2;
                        $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
        }else{
            if($section==null){
                        $data = array( 'subcode'=>$subject,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                        $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }
        }

        $markidarray=array();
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

        if ($query->num_rows() > 0)
        {
                $sno=1;
                $catarr=array();


                $this->db->select('distinct(assignment)');
                $this->db->where(array('cycle'=>$cycle,'markid'=>$markid));
                $query1=$this->db->get('assignment_marks')->result();
                $noofassg =count($query1);

                $sno=1;

                                $t1=0;
                                $t2=0;
                                $t3=0;
                                $t4=0;
                                $t5=0;
                                $t6=0;
                                $t7=0;
                                $t8=0;

                $COA1=$COA2=$COA3=$COA4=$COA5=$COA6=$CO7A=$CO7B=$CO8A=$CO8B=$CO9A=$CO9B=$CO10A=$CO10B=$CO11A=$CO11B=$CO12A=$CO12B=$CO13A=$CO13B='';
                $COA1R=$COA2R=$COA3R=$COA4R=$COA5R=$COA6R=$CO7AR=$CO7BR=$CO8AR=$CO8BR=$CO9AR=$CO9BR=$CO10AR=$CO10BR=$CO11AR=$CO11BR=$CO12AR=$CO12BR=$CO13AR=$CO13BR='';
                $td='';

                if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                {
                            $at.=       '<td></td>
                                        <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Indiviudal Attainment</td>';

                            $ad.=       '<td></td><td></td>';
                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $ad.=       '<td  class="cell-5" >CO'.$ind.'</td>';
                                        $ind++;
                            }
                }

                if($noofassg==1)
                {
                        if($regulation >= 2021)
                        {

                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"wco1$in"}>0){$td.='<td class="cell-51">'.((10*${"wco1$in"})/100).'</td>';}else { $td.='<td class="cell-51"></td>';}
                                $in++;
                            }

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-51" >CO'.$ind.'</td>';
                                        $ind++;
                            }

                            $t.= '<td></td>';

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-45" rowspan="2">CO'.$ind.'</td>';
                                        $ind++;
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
                            <tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-51" colspan="'.count($co_array).'">Assignment I</td>
                                <td></td>
                                <td  class="cell-45" colspan="'.count($co_array).'">Attainment</td>
                                '.$at.'
                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'" >Assessment  Test</td>
                                '.$t.'
                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                                '.$td.'
                                '.$ad.'


                            </tr>
                            </thead>';
                        $table .= '<tbody>';

                        }



                }else if($noofassg==2)
                {
                        if($regulation >= 2021)
                        {
                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"wco1$in"}>0){$td.='<td class="cell-51">'.((10*${"wco1$in"})/100).'</td>';}else { $td.='<td class="cell-51"></td>';}
                                $in++;
                            }
                            $in2=1;
                            foreach($co_array as $value)
                            {
                                if(${"wco2$in2"}>0){$td.='<td class="cell-39">'.((10*${"wco2$in2"})/100).'</td>';}else { $td.='<td class="cell-39"></td>';}
                                $in2++;
                            }

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-51" >CO'.$ind.'</td>';
                                        $ind++;
                            }

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-39" >CO'.$ind.'</td>';
                                        $ind++;
                            }

                            $t.= '<td></td>';

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-45" rowspan="2">CO'.$ind.'</td>';
                                        $ind++;
                            }


                            $table = '<table>
                            <thead class="cthead">
                            <tr><td style="display: none;" colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                <td class="cell-29" rowspan="3">Sl.No.</td>
                                <td class="cell-29" rowspan="3">Register No</td>
                                <td class="cell-29"  colspan="'.$colspan.'" >Student Name</td>
                                <td class="cell-51" colspan="'.count($co_array).'">Assignment I</td>
                                <td class="cell-39" colspan="'.count($co_array).'">Assignment II</td>
                                <td></td>
                                <td  class="cell-45" colspan="'.count($co_array).'">Attainment</td>
                                '.$at.'
                            </tr>
                            <tr>
                                <td class="cell-29" colspan="'.$colspan.'">Assessment Test</td>
                              '.$t.'


                            </tr>
                            <tr>
                                <td class="cell-29" colspan="'.$colspan.'">(Max marks)</td>

                                '.$td.'
                                '.$ad.'


                            </tr>
                            </thead>';
                        $table .= '<tbody>';
                        }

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

                $attarray  = array();

                foreach ($query->result() as $row)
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
                    $table.='<tr>';
                        $table.='<td class="text-center">'.$sno++.'</td>';
                        $table.='<td  class="text-center">'.$row->register_no.'</td>';
                        $table.='<td class="text-left">'.$row->name.'</td>';

                        if($this->session->userdata('student_branch')==1000)
                        {
                            $table.='<td  class="text-left">'.$row->section_I.'</td>';
                        }

                    for ($assg=1;$assg <=$noofassg; $assg++)
                    {
                       $A1=0;
                       $qno =array();



                       foreach($querysn->result() as $rowsn)
                       {

                            $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'assignment' => $assg,'cycle'=>$cycle);
                            //  var_dump($data);
                            $mark=0;

                            $this->db->select('*');
                            $this->db->where($data);
                            $this->db->order_by('register_no');
                            $sql=$this->db->get('assignment_marks');
                            $cell='background-color:#e9eeff';
                            if ($sql->num_rows() >0) {
                                $mrow=$sql->row();
                                if($mrow->marks)substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;

                                $A1=$mark*10/100;

                                if ($assg==1) {
                                    if(($A1 * $wco11/100)+($A1 * $wco12/100)+($A1 * $wco13/100)+($A1 * $wco14/100)+($A1 * $wco15/100)+($A1 * $wco16/100) <= $A1)
                                    {
                                        $in=1;
                                        foreach($co_array as $value)
                                        {
                                            if(${"wco1$in"}){$table.='<td style="'.$cell.'">'.round($A1 * ${"wco1$in"}/100).'</td>';${"c$in"}=${"c$in"}+1;${"s$in"} = ${"s$in"}+(($A1 * ${"wco1$in"}/100) / ((10*${"wco1$in"})/100)) ;}else {$table.='<td  style="'.$cell.'"></td>';}
                                            $in++;
                                        }
                                    }
                                }
                                else if ($assg==2) {
                                    if((($A1 * $wco21/100)+($A1 * $wco22/100)+($A1 * $wco23/100)+($A1 * $wco24/100)+($A1 * $wco25/100)+($A1 * $wco26/100)) <= $A1)
                                    {
                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                if(${"wco2$in"}){$table.='<td style="'.$cell.'">'.round($A1 * ${"wco2$in"}/100).'</td>';${"c$in"}=${"c$in"}+1;${"s$in"} = ${"s$in"}+(($A1 * ${"wco2$in"}/100) / ((10*${"wco2$in"})/100)) ;}else {$table.='<td  style="'.$cell.'"></td>';}
                                                $in++;
                                            }
                                    }
                                }
                            }
                       }
                    }
                    $table.='<td></td>';

                    if($c1>0)$n1=($s1/$c1*10);
                    if($c2>0)$n2=($s2/$c2*10);
                    if($c3>0)$n3=($s3/$c3*10);
                    if($c4>0)$n4=($s4/$c4*10);
                    if($c5>0)$n5=($s5/$c5*10);
                    if($c6>0)$n6=($s6/$c6*10);
                    if($c7>0)$n7=($s7/$c7*10);
                    if($c8>0)$n8=($s8/$c8*10);


                    $in=1;
                    foreach($co_array as $value)
                    {
                        if(${"s$in"}){$table.='<td style="background-color:#F7FFF2">'.round(${"n$in"}).'</td>';}else{$table.='<td style="background-color:#F7FFF2"></td>';}
                        $in++;
                    }

                    if($c1>0){if($n1)array_push($amark1,$n1);}
                    if($c2>0){if($n2)array_push($amark2,$n2);}
                    if($c3>0){if($n3)array_push($amark3,$n3);}
                    if($c4>0){if($n4)array_push($amark4,$n4);}
                    if($c5>0){if($n5)array_push($amark5,$n5);}
                    if($regulation >= 2021){
                        if($c6>0){if($n6)array_push($amark6,$n6);}
                        if($c7>0){if($n7)array_push($amark7,$n7);}
                        if($c8>0){if($n8)array_push($amark8,$n8);}
                    }



                    if(($n1*10) > 70){$aco1=3;}else if(($n1*10) > 58){$aco1=2;}else if(($n1*10) > 50){$aco1=1;} else {$aco1=0;}
                    if(($n2*10) > 70){$aco2=3;}else if(($n2*10) > 58){$aco2=2;}else if(($n2*10) > 50){$aco2=1;} else {$aco2=0;}
                    if(($n3*10) > 70){$aco3=3;}else if(($n3*10) > 58){$aco3=2;}else if(($n3*10) > 50){$aco3=1;} else {$aco3=0;}
                    if(($n4*10) > 70){$aco4=3;}else if(($n4*10) > 58){$aco4=2;}else if(($n4*10) > 50){$aco4=1;} else {$aco4=0;}
                    if(($n5*10) > 70){$aco5=3;}else if(($n5*10) > 58){$aco5=2;}else if(($n5*10) > 50){$aco5=1;} else {$aco5=0;}
                    if(($n6*10) > 70){$aco6=3;}else if(($n6*10) > 58){$aco6=2;}else if(($n6*10) > 50){$aco6=1;} else {$aco6=0;}
                    if(($n7*10) > 70){$aco7=3;}else if(($n7*10) > 58){$aco7=2;}else if(($n7*10) > 50){$aco7=1;} else {$aco7=0;}
                    if(($n8*10) > 70){$aco8=3;}else if(($n8*10) > 58){$aco8=2;}else if(($n8*10) > 50){$aco8=1;} else {$aco8=0;}



                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                    {
                        $table.='<td></td>';

                        $in=1;
                        foreach($co_array as $value)
                        {
                            if(${"s$in"}){$table.='<td style="background-color:#F7FFF2">'.round(${"aco$in"}).'</td>';}else{$table.='<td style="background-color:#F7FFF2"></td>';}
                            $in++;
                        }
                        array_push($attarray,array('aco1'=>$aco1,'aco2'=>$aco2,'aco3'=>$aco3,'aco4'=>$aco4,'aco5'=>$aco5,'aco6'=>$aco6,'aco7'=>$aco7,'aco8'=>$aco8));
                    }
                }

                $td1= $td2=$td3='';
                $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
                $m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=0;
                $targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;

                            $asscount1=count($amark1);
                            $asscount2=count($amark2);
                            $asscount3=count($amark3);
                            $asscount4=count($amark4);
                            $asscount5=count($amark5);
                            if($regulation >= 2021){
                                $asscount6=count($amark6);
                                $asscount7=count($amark7);
                                $asscount8=count($amark8);
                            }

                            foreach($amark1 as $value) {
                                if($value>=($cattarget/10)){$m1=$m1+1;}
                            }
                            foreach($amark2 as $value) {
                                if($value>=($cattarget/10)){$m2=$m2+1;}
                            }
                            foreach($amark3 as $value) {
                                if($value>=($cattarget/10)){$m3=$m3+1;}
                            }
                            foreach($amark4 as $value) {
                                if($value>=($cattarget/10)){$m4=$m4+1;}
                            }
                            foreach($amark5 as $value) {
                                if($value>=($cattarget/10)){$m5=$m5+1;}
                            }
                            if($regulation >= 2021){
                                foreach($amark6 as $value) {
                                    if($value>=($cattarget/10)){$m6=$m6+1;}
                                }
                                foreach($amark7 as $value) {
                                    if($value>=($cattarget/10)){$m7=$m7+1;}
                                }
                                foreach($amark8 as $value) {
                                    if($value>=($cattarget/10)){$m8=$m8+1;}
                                }
                            }

                            if($asscount1>0)$targetp1 = $m1*100/$asscount1;
                            if($asscount2>0)$targetp2 = $m2*100/$asscount2;
                            if($asscount3>0)$targetp3 = $m3*100/$asscount3;
                            if($asscount4>0)$targetp4 = $m4*100/$asscount4;
                            if($asscount5>0)$targetp5 = $m5*100/$asscount5;
                            if($regulation >= 2021){
                                if($asscount6>0)$targetp6 = $m6*100/$asscount6;
                                if($asscount7>0)$targetp7 = $m7*100/$asscount7;
                                if($asscount8>0)$targetp8 = $m8*100/$asscount8;
                            }

                            if($targetp1 > 79.99){$att1 = 3;} else if($targetp1 > 69.99){$att1=2;} else if($targetp1 > 59.99){$att1=1;}
                            if($targetp2 > 79.99){$att2 = 3;} else if($targetp2 > 69.99){$att2=2;} else if($targetp2 > 59.99){$att2=1;}
                            if($targetp3 > 79.99){$att3 = 3;} else if($targetp3 > 69.99){$att3=2;} else if($targetp3 > 59.99){$att3=1;}
                            if($targetp4 > 79.99){$att4 = 3;} else if($targetp4 > 69.99){$att4=2;} else if($targetp4 > 59.99){$att4=1;}
                            if($targetp5 > 79.99){$att5 = 3;} else if($targetp5 > 69.99){$att5=2;} else if($targetp5 > 59.99){$att5=1;}
                            if($regulation >= 2021){
                                if($targetp6 > 79.99){$att6 = 3;} else if($targetp6 > 69.99){$att6=2;} else if($targetp6 > 59.99){$att6=1;}
                                if($targetp7 > 79.99){$att7 = 3;} else if($targetp7 > 69.99){$att7=2;} else if($targetp7 > 59.99){$att7=1;}
                                if($targetp8 > 79.99){$att8 = 3;} else if($targetp8 > 69.99){$att8=2;} else if($targetp8 > 59.99){$att8=1;}
                            }


                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"asscount$in"}>0){$td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$in"}).'</td>';$td3.='<td>'.${"att$in"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}

                                if(${"asscount$in"}>0){
                                    $this->session->set_userdata('A'.$in,${"att$in"});
                                    $this->session->set_userdata('assw'.$in,$internalw);
                                }else{$this->session->set_userdata('A'.$in,'0',2);$this->session->set_userdata('assw'.$in,'0');}

                                $in++;
                            }

                            if($noofassg==2)
                            {
                                if($regulation >= 2021 ) {
                                         if($this->session->userdata('student_branch')==1000)
                                         {
                                             $colspan=count($co_array)+count($co_array)+5;
                                         }else{
                                             $colspan=count($co_array)+count($co_array)+4;
                                         }
                                }

                            }else if($noofassg==1)
                            {
                                if($regulation >= 2021 ) {
                                         if($this->session->userdata('student_branch')==1000)
                                         {
                                             $colspan=count($co_array)+5;
                                         }else{
                                             $colspan=count($co_array)+4;
                                         }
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

                    $in=1;
                    foreach($co_array as $value)
                    {
                        if( array_sum(array_column($attarray,'aco'.$in))  > 0)
                        {
                            $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2).'</td>';
                            $this->session->set_userdata('A'.$in,round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2));
                            $this->session->set_userdata('assw'.$in,$internalw);
                        }else{$td6.='<td></td>';$this->session->set_userdata('A'.$in,'0',2);$this->session->set_userdata('assw'.$in,'0');}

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
    echo $table;
	echo 'success';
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
                         <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportASSreport">Export Assignment Report To Excel</button>
                         </td></tr>
                        </tfoot>';
                        $table.='</table>';

                        return array('result'=>true,'table'=>$table);

        }else{
              return array('result'=>false,'table'=>'');
			  echo 'error';
        }
    }*/

	public function copo_assignment_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$wco11,$wco12,$wco13,$wco14,$wco15,$wco16,$wco17,$wco18,$wco21,$wco22,$wco23,$wco24,$wco25,$wco26,$wco27,$wco28,$internalw,$co_array)
    {
        $colspan = 0;
        $staffid=$this->session->userdata('subject_staffid');
        $branchinfo=$this->GMS->get_branch_info($branch);
        $query = $this->get_student($cycle,$subject,$branch,$batch,$sem,$section);
        $querysn = $this->get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section);

        if($this->session->userdata('student_branch')==1000)
        {               $colspan = 2;
                        $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
        }else{
            if($section==null){
                        $data = array( 'subcode'=>$subject,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                        $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }
        }

        $markidarray=array();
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

        if ($query->num_rows() > 0)
        {
                $sno=1;
                $catarr=array();


                $this->db->select('distinct(assignment)');
                $this->db->where(array('cycle'=>$cycle,'markid'=>$markid));
                $query1=$this->db->get('assignment_marks')->result();
                $noofassg =count($query1);

                $sno=1;

                                $t1=0;
                                $t2=0;
                                $t3=0;
                                $t4=0;
                                $t5=0;
                                $t6=0;
                                $t7=0;
                                $t8=0;

                $COA1=$COA2=$COA3=$COA4=$COA5=$COA6=$CO7A=$CO7B=$CO8A=$CO8B=$CO9A=$CO9B=$CO10A=$CO10B=$CO11A=$CO11B=$CO12A=$CO12B=$CO13A=$CO13B='';
                $COA1R=$COA2R=$COA3R=$COA4R=$COA5R=$COA6R=$CO7AR=$CO7BR=$CO8AR=$CO8BR=$CO9AR=$CO9BR=$CO10AR=$CO10BR=$CO11AR=$CO11BR=$CO12AR=$CO12BR=$CO13AR=$CO13BR='';
                $td='';

                if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                {
                            $at.=       '<td></td>
                                        <td  class="cell-51" rowspan="2" colspan="'.count($co_array).'">Indiviudal Attainment</td>';

                            $ad.=       '<td></td><td></td>';
                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $ad.=       '<td  class="cell-5" >CO'.$ind.'</td>';
                                        $ind++;
                            }
                }

                if($noofassg==1)
                {
                        if($regulation >= 2021)
                        {

                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"wco1$in"}>0){$td.='<td class="cell-51">'.((10*${"wco1$in"})/100).'</td>';}else { $td.='<td class="cell-51"></td>';}
                                $in++;
                            }

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-51" >CO'.$ind.'</td>';
                                        $ind++;
                            }

                            $t.= '<td></td>';

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-45" rowspan="2">CO'.$ind.'</td>';
                                        $ind++;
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
                            <tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-51" colspan="'.count($co_array).'">Assignment I</td>
                                <td></td>
                                <td  class="cell-45" colspan="'.count($co_array).'">Attainment</td>
                                '.$at.'
                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'" >Assessment  Test</td>
                                '.$t.'
                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                                '.$td.'
                                '.$ad.'


                            </tr>
                            </thead>';
                        $table .= '<tbody>';

                        }



                }else if($noofassg==2)
                {
                        if($regulation >= 2021)
                        {
                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"wco1$in"}>0){$td.='<td class="cell-51">'.((10*${"wco1$in"})/100).'</td>';}else { $td.='<td class="cell-51"></td>';}
                                $in++;
                            }
                            $in2=1;
                            foreach($co_array as $value)
                            {
                                if(${"wco2$in2"}>0){$td.='<td class="cell-39">'.((10*${"wco2$in2"})/100).'</td>';}else { $td.='<td class="cell-39"></td>';}
                                $in2++;
                            }

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-51" >CO'.$ind.'</td>';
                                        $ind++;
                            }

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-39" >CO'.$ind.'</td>';
                                        $ind++;
                            }

                            $t.= '<td></td>';

                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-45" rowspan="2">CO'.$ind.'</td>';
                                        $ind++;
                            }


                            $table = '<table>
                            <thead class="cthead">
                            <tr><td style="display: none;" colspan="18"><b> SRI SIVASUBRAMANIYA NADAR COLLEGE OF ENGINEERING, KALAVAKKAM - 603 110</b> </td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>An Autonomous Institution, Affiliated to Anna University, Chennai</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Department of '.$dept.'  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$sem.'th Semester '.$this->session->userdata('branch_name').'- '.$section.' Section  </b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>'.$subject.' '.$subjectname.'</b></td></tr>
                            <tr><td style="display: none;" colspan="18"> <b>Measurement of Attainment of Course Outcomes</b></td></tr>
                            <tr style="display: none;"><th colspan="18"></th></tr>
                            <tr>
                                    <td style="display: none;" colspan="3"><b>Batch : '.$this->session->userdata('batch_year').'</b></td>
                                    <td style="display: none;"  colspan="10"></td>
                                    <td style="display: none;" colspan="5"><b>Academic Year : '.$this->session->userdata('academic_year').'</b></td>
                            </tr>
                            <tr style="display: none;"><th  colspan="18"></th></tr>
                            <tr>
                                <td class="cell-29" rowspan="3">Sl.No.</td>
                                <td class="cell-29" rowspan="3">Register No</td>
                                <td class="cell-29"  colspan="'.$colspan.'" >Student Name</td>
                                <td class="cell-51" colspan="'.count($co_array).'">Assignment I</td>
                                <td class="cell-39" colspan="'.count($co_array).'">Assignment II</td>
                                <td></td>
                                <td  class="cell-45" colspan="'.count($co_array).'">Attainment</td>
                                '.$at.'
                            </tr>
                            <tr>
                                <td class="cell-29" colspan="'.$colspan.'">Assessment Test</td>
                              '.$t.'


                            </tr>
                            <tr>
                                <td class="cell-29" colspan="'.$colspan.'">(Max marks)</td>

                                '.$td.'
                                '.$ad.'


                            </tr>
                            </thead>';
                        $table .= '<tbody>';
                        }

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

                $attarray  = array();

                foreach ($query->result() as $row)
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
                    $table.='<tr>';
                        $table.='<td class="text-center">'.$sno++.'</td>';
                        $table.='<td  class="text-center">'.$row->register_no.'</td>';
                        $table.='<td class="text-left">'.$row->name.'</td>';

                        if($this->session->userdata('student_branch')==1000)
                        {
                            $table.='<td  class="text-left">'.$row->section_I.'</td>';
                        }

                    for ($assg=1;$assg <=$noofassg; $assg++)
                    {
                       $A1=0;
                       $qno =array();



                       foreach($querysn->result() as $rowsn)
                       {

                            $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'assignment' => $assg,'cycle'=>$cycle);
                            //  var_dump($data);
                            $mark='';

                            $this->db->select('*');
                            $this->db->where($data);
                            $this->db->order_by('register_no');
                            $sql=$this->db->get('assignment_marks');
                            $cell='background-color:#e9eeff';
                            if ($sql->num_rows() >0) {
                                $mrow=$sql->row();
                                substr($mrow->marks, -2)=='.0' ? $mark=substr($mrow->marks, 0, -2) : $mark=$mrow->marks;

                                $A1=$mark*10/100;

                                if ($assg==1) {
                                    if(($A1 * $wco11/100)+($A1 * $wco12/100)+($A1 * $wco13/100)+($A1 * $wco14/100)+($A1 * $wco15/100)+($A1 * $wco16/100) <= $A1)
                                    {
                                        $in=1;
                                        foreach($co_array as $value)
                                        {
                                            if(${"wco1$in"} > 0){$table.='<td style="'.$cell.'">'.round($A1 * ${"wco1$in"}/100).'</td>';${"c$in"}=${"c$in"}+1;${"s$in"} = ${"s$in"}+(($A1 * ${"wco1$in"}/100) / ((10*${"wco1$in"})/100)) ;}else {$table.='<td  style="'.$cell.'"></td>';}
                                            $in++;
                                        }
                                    }
                                }
                                else if ($assg==2) {
                                    if((($A1 * $wco21/100)+($A1 * $wco22/100)+($A1 * $wco23/100)+($A1 * $wco24/100)+($A1 * $wco25/100)+($A1 * $wco26/100)) <= $A1)
                                    {
                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                if(${"wco2$in"} > 0){$table.='<td style="'.$cell.'">'.round($A1 * ${"wco2$in"}/100).'</td>';${"c$in"}=${"c$in"}+1;${"s$in"} = ${"s$in"}+(($A1 * ${"wco2$in"}/100) / ((10*${"wco2$in"})/100)) ;}else {$table.='<td  style="'.$cell.'"></td>';}
                                                $in++;
                                            }
                                    }
                                }
                            }
                       }
                    }
                    $table.='<td></td>';

                    if($c1>0)$n1=($s1/$c1*10);
                    if($c2>0)$n2=($s2/$c2*10);
                    if($c3>0)$n3=($s3/$c3*10);
                    if($c4>0)$n4=($s4/$c4*10);
                    if($c5>0)$n5=($s5/$c5*10);
                    if($c6>0)$n6=($s6/$c6*10);
                    if($c7>0)$n7=($s7/$c7*10);
                    if($c8>0)$n8=($s8/$c8*10);


                    $in=1;
                    foreach($co_array as $value)
                    {
                        if(${"s$in"}){$table.='<td style="background-color:#F7FFF2">'.round(${"n$in"}).'</td>';}else{$table.='<td style="background-color:#F7FFF2"></td>';}
                        $in++;
                    }

                    if($c1>0){if($n1)array_push($amark1,$n1);}
                    if($c2>0){if($n2)array_push($amark2,$n2);}
                    if($c3>0){if($n3)array_push($amark3,$n3);}
                    if($c4>0){if($n4)array_push($amark4,$n4);}
                    if($c5>0){if($n5)array_push($amark5,$n5);}
                    if($regulation >= 2021){
                        if($c6>0){if($n6)array_push($amark6,$n6);}
                        if($c7>0){if($n7)array_push($amark7,$n7);}
                        if($c8>0){if($n8)array_push($amark8,$n8);}
                    }



                    if(($n1*10) > 70){$aco1=3;}else if(($n1*10) > 58){$aco1=2;}else if(($n1*10) > 50){$aco1=1;} else {$aco1=0;}
                    if(($n2*10) > 70){$aco2=3;}else if(($n2*10) > 58){$aco2=2;}else if(($n2*10) > 50){$aco2=1;} else {$aco2=0;}
                    if(($n3*10) > 70){$aco3=3;}else if(($n3*10) > 58){$aco3=2;}else if(($n3*10) > 50){$aco3=1;} else {$aco3=0;}
                    if(($n4*10) > 70){$aco4=3;}else if(($n4*10) > 58){$aco4=2;}else if(($n4*10) > 50){$aco4=1;} else {$aco4=0;}
                    if(($n5*10) > 70){$aco5=3;}else if(($n5*10) > 58){$aco5=2;}else if(($n5*10) > 50){$aco5=1;} else {$aco5=0;}
                    if(($n6*10) > 70){$aco6=3;}else if(($n6*10) > 58){$aco6=2;}else if(($n6*10) > 50){$aco6=1;} else {$aco6=0;}
                    if(($n7*10) > 70){$aco7=3;}else if(($n7*10) > 58){$aco7=2;}else if(($n7*10) > 50){$aco7=1;} else {$aco7=0;}
                    if(($n8*10) > 70){$aco8=3;}else if(($n8*10) > 58){$aco8=2;}else if(($n8*10) > 50){$aco8=1;} else {$aco8=0;}



                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                    {
                        $table.='<td></td>';

                        $in=1;
                        foreach($co_array as $value)
                        {
                            if(${"s$in"}){$table.='<td style="background-color:#F7FFF2">'.round(${"aco$in"}).'</td>';}else{$table.='<td style="background-color:#F7FFF2"></td>';}
                            $in++;
                        }
                        array_push($attarray,array('aco1'=>$aco1,'aco2'=>$aco2,'aco3'=>$aco3,'aco4'=>$aco4,'aco5'=>$aco5,'aco6'=>$aco6,'aco7'=>$aco7,'aco8'=>$aco8));
                    }
                }

                $td1= $td2=$td3='';
                $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
                $m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=0;
                $targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;

                            $asscount1=count($amark1);
                            $asscount2=count($amark2);
                            $asscount3=count($amark3);
                            $asscount4=count($amark4);
                            $asscount5=count($amark5);
                            if($regulation >= 2021){
                                $asscount6=count($amark6);
                                $asscount7=count($amark7);
                                $asscount8=count($amark8);
                            }

                            foreach($amark1 as $value) {
                                if($value>=($cattarget/10)){$m1=$m1+1;}
                            }
                            foreach($amark2 as $value) {
                                if($value>=($cattarget/10)){$m2=$m2+1;}
                            }
                            foreach($amark3 as $value) {
                                if($value>=($cattarget/10)){$m3=$m3+1;}
                            }
                            foreach($amark4 as $value) {
                                if($value>=($cattarget/10)){$m4=$m4+1;}
                            }
                            foreach($amark5 as $value) {
                                if($value>=($cattarget/10)){$m5=$m5+1;}
                            }
                            if($regulation >= 2021){
                                foreach($amark6 as $value) {
                                    if($value>=($cattarget/10)){$m6=$m6+1;}
                                }
                                foreach($amark7 as $value) {
                                    if($value>=($cattarget/10)){$m7=$m7+1;}
                                }
                                foreach($amark8 as $value) {
                                    if($value>=($cattarget/10)){$m8=$m8+1;}
                                }
                            }

                            if($asscount1>0)$targetp1 = $m1*100/$asscount1;
                            if($asscount2>0)$targetp2 = $m2*100/$asscount2;
                            if($asscount3>0)$targetp3 = $m3*100/$asscount3;
                            if($asscount4>0)$targetp4 = $m4*100/$asscount4;
                            if($asscount5>0)$targetp5 = $m5*100/$asscount5;
                            if($regulation >= 2021){
                                if($asscount6>0)$targetp6 = $m6*100/$asscount6;
                                if($asscount7>0)$targetp7 = $m7*100/$asscount7;
                                if($asscount8>0)$targetp8 = $m8*100/$asscount8;
                            }

                            if($targetp1 > 79.99){$att1 = 3;} else if($targetp1 > 69.99){$att1=2;} else if($targetp1 > 59.99){$att1=1;}
                            if($targetp2 > 79.99){$att2 = 3;} else if($targetp2 > 69.99){$att2=2;} else if($targetp2 > 59.99){$att2=1;}
                            if($targetp3 > 79.99){$att3 = 3;} else if($targetp3 > 69.99){$att3=2;} else if($targetp3 > 59.99){$att3=1;}
                            if($targetp4 > 79.99){$att4 = 3;} else if($targetp4 > 69.99){$att4=2;} else if($targetp4 > 59.99){$att4=1;}
                            if($targetp5 > 79.99){$att5 = 3;} else if($targetp5 > 69.99){$att5=2;} else if($targetp5 > 59.99){$att5=1;}
                            if($regulation >= 2021){
                                if($targetp6 > 79.99){$att6 = 3;} else if($targetp6 > 69.99){$att6=2;} else if($targetp6 > 59.99){$att6=1;}
                                if($targetp7 > 79.99){$att7 = 3;} else if($targetp7 > 69.99){$att7=2;} else if($targetp7 > 59.99){$att7=1;}
                                if($targetp8 > 79.99){$att8 = 3;} else if($targetp8 > 69.99){$att8=2;} else if($targetp8 > 59.99){$att8=1;}
                            }


                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"asscount$in"}>0){$td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$in"}).'</td>';$td3.='<td>'.${"att$in"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}

                                if(${"asscount$in"}>0){
                                    $this->session->set_userdata('A'.$in,${"att$in"});
                                    $this->session->set_userdata('assw'.$in,$internalw);
                                }else{$this->session->set_userdata('A'.$in,'0',2);$this->session->set_userdata('assw'.$in,'0');}

                                $in++;
                            }

                            if($noofassg==2)
                            {
                                if($regulation >= 2021 ) {
                                         if($this->session->userdata('student_branch')==1000)
                                         {
                                             $colspan=count($co_array)+count($co_array)+5;
                                         }else{
                                             $colspan=count($co_array)+count($co_array)+4;
                                         }
                                }

                            }else if($noofassg==1)
                            {
                                if($regulation >= 2021 ) {
                                         if($this->session->userdata('student_branch')==1000)
                                         {
                                             $colspan=count($co_array)+5;
                                         }else{
                                             $colspan=count($co_array)+4;
                                         }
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

                    $in=1;
                    foreach($co_array as $value)
                    {
                        if( array_sum(array_column($attarray,'aco'.$in))  > 0)
                        {
                            $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2).'</td>';
                            $this->session->set_userdata('A'.$in,round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2));
                            $this->session->set_userdata('assw'.$in,$internalw);
                        }else{$td6.='<td></td>';$this->session->set_userdata('A'.$in,'0',2);$this->session->set_userdata('assw'.$in,'0');}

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
                         <td colspan="5"><button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportASSreport">Export Assignment Report To Excel</button>
                         </td></tr>
                        </tfoot>';
                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
        }
    }

    //-------below function is to calculate extrenal attainment for TCPC LAB component
    public function copo_ese_tcpclab_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$internalw,$externalw,$expcount,$co_array,$cattarget)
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
        $cnt=0;
        $markidarray=array();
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
        $tl='';
        $Exp='';

        if ($query->num_rows() > 0)
        {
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

                        $COA1=$COA2=$COA3=$COA4=$COA5=$COA6=$CO7A=$CO7B=$CO8A=$CO8B=$CO9A=$CO9B=$CO10A=$CO10B=$CO11A=$CO11B=$CO12A=$CO12B=$CO13A=$CO13B='';
                        $COA1R=$COA2R=$COA3R=$COA4R=$COA5R=$COA6R=$CO7AR=$CO7BR=$CO8AR=$CO8BR=$CO9AR=$CO9BR=$CO10AR=$CO10BR=$CO11AR=$CO11BR=$CO12AR=$CO12BR=$CO13AR=$CO13BR='';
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
                            <tr><th style="font-size:25px;background-color: #B89E3E;" colspan="18">Attainment Calculation for End Semester Practical Exam</th></tr>
                            <tr><th style="color:red;font-size:25px;background-color: #FFFFFF;" colspan="18">"Please choose the experiment given to the student during the end semester exam"</td></tr>

                            <tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-29" rowspan="3">Experiment</td>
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

                $attarray  = array();

                foreach ($query->result() as $row)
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

                       foreach($querysn->result() as $rowsn)
                       {

                        $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle);
                        //  var_dump($data);
                        $mark='';

                        $this->db->select('*');
                        $this->db->where($data);
                        $this->db->order_by('register_no');
                        $sql=$this->db->get('endsem_tcpc_lab_marks');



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
									$table.='<td  class="text-left">'.$row->section_I.'</td>';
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
										 $cell='background-color: #fdf4e2;';
										 $table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">AB</td>';
										 $i=1;
										 foreach($co_array as $value) { $c=strtolower($value);  $table.='<td style="'.$cell.'">-</td>'; array_push(${"emark$i"},'ab');    $i++; }
									}else {

										$cell='background-color: #fdf4e2';
										$table.='<td  class="text-center" id="exp['.$row->register_no.']" name="exp['.$row->register_no.']">'.$mrow->experiment.'</td>';

										$dataexp = array('staffid'=>$rowsn->staffid,'subcode' => $subject,'program' => $branch,'sem'=> $sem,'category'=> 'experiment_'.$mrow->experiment,'cycle'=>$cycle);
										$this->db->select('*');
										$this->db->where($dataexp);
										$sqlexpw=$this->db->get('copo_weightage');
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
    public function copo_catII_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$cIIco1,$cIIco2,$cIIco3,$cIIco4,$cIIco5,$cIIco6,$cIIco7,$cIIco8,$internalw,$co_array)
    {
        $colspan = 0;
        $branchinfo=$this->GMS->get_branch_info($branch);
        $query = $this->get_student($cycle,$subject,$branch,$batch,$sem,$section);
        $querysn = $this->get_markids($cycle,$subject,$branch,$batch,$sem,$dept,$section);
        $staffid=$this->session->userdata('subject_staffid');

        if($this->session->userdata('student_branch')==1000)
        {
            $colspan=2;
                        $data = array('subcode'=>$subject,'section'=>'S01','cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
        }else{
            if($section==null){
                        $data = array( 'subcode'=>$subject,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch );
            }else{
                        $data = array('subcode'=>$subject,'section'=>$section,'staffid'=> $staffid,'cycle'=>$cycle,'sem'=>$sem,'batch'=>$batch);
            }
        }

        $markidarray=array();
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
        if ($query->num_rows() > 0)
        {
                $sno=1;
                $catarr=array();

                $sno=1;

                $COA1=$COA2=$COA3=$COA4=$COA5=$COA6=$CO7A=$CO7B=$CO8A=$CO8B=$CO9A=$CO9B=$CO10A=$CO10B=$CO11A=$CO11B=$CO12A=$CO12B=$CO13A=$CO13B='';
                $COA1R=$COA2R=$COA3R=$COA4R=$COA5R=$COA6R=$CO7AR=$CO7BR=$CO8AR=$CO8BR=$CO9AR=$CO9BR=$CO10AR=$CO10BR=$CO11AR=$CO11BR=$CO12AR=$CO12BR=$CO13AR=$CO13BR='';
                $td='';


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

                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"cIIco$in"}>0){$td.='<td class="cell-51">'.((50*${"cIIco$in"})/100).'</td>';}else { $td.='<td class="cell-51"></td>';}
                                $in++;
                            }


                            $ind=1;
                            foreach($co_array as $value)
                            {
                            $t.=       '<td  class="cell-51" >CO'.$ind.'</td>';
                                        $ind++;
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
                            <tr>
                                <td  class="cell-29" rowspan="3">Sl.No.</td>
                                <td  class="cell-29" rowspan="3">Register No</td>
                                <td  class="cell-29"  colspan="'.$colspan.'">Student Name</td>
                                <td  class="cell-51" colspan="'.count($co_array).'">Mapping of CO and CAT-II Marks</td>
                                '.$at.'
                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">Assessment  Test</td>
                                '.$t.'

                            </tr>
                            <tr>
                                <td  class="cell-29" colspan="'.$colspan.'">(Max marks)</td>
                                '.$td.'
                                '.$ad.'


                            </tr>
                            </thead>';
                        $table .= '<tbody>';






                $tdx = '';

                $amark1  = array();
                $amark2  = array();
                $amark3 = array();
                $amark4  = array();
                $amark5  = array();
                $amark6  = array();
                $amark7  = array();
                $amark8  = array();

                $attarray=array();

                foreach ($query->result() as $row)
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

                       foreach($querysn->result() as $rowsn)
                       {

                            $data = array('register_no' => $row->register_no,'staffid'=>$rowsn->staffid,'markid' => $rowsn->markid,'cycle'=>$cycle,'cat'=>'3');
                                    //  var_dump($data);
                                    $mark='';

                                    $this->db->select('*');
                                    $this->db->where($data);
                                    $this->db->order_by('register_no');
                                    $sql=$this->db->get('internal_marks_general');

                                    if ($sql->num_rows() >0)
                                    {
                                        $table.='<tr>';
                                        $table.='<td class="text-center">'.$sno++.'</td>';
                                        $table.='<td  class="text-center">'.$row->register_no.'</td>';
                                        $table.='<td  class="text-left">'.$row->name.'</td>';
                                        if($this->session->userdata('student_branch')==1000)
                                        {
                                           // $table.='<td  class="text-left">'.$row->section_I.'</td>';
                                           $table.='<td  class="text-left"></td>';
                                        }

                                        $mrow=$sql->row();
                                        substr($mrow->gtotal, -2)=='.0' ? $A1=substr($mrow->gtotal, 0, -2) : $A1=$mrow->gtotal;
                                        if($mrow->gtotal == 'AB')
                                        {
                                                $n1=$n2=$n3=$n4=$n5=$n6=$n7=$n8=0;
                                        }else {

                                            if(($A1 * $cIIco1/100)+($A1 * $cIIco2/100)+($A1 * $cIIco3/100)+($A1 * $cIIco4/100)+($A1 * $cIIco5/100)+($A1 * $cIIco6/100)+($A1 * $cIIco7/100)+($A1 * $cIIco8/100) <= $A1)
                                            {
                                                    $in=1;
                                                    foreach($co_array as $value)
                                                    {
                                                        if(${"cIIco$in"}>0)${"n$in"}=($A1 * ${"cIIco$in"}/100);
                                                        $in++;
                                                    }
                                            }
                                        }

                                        $cell='background-color: #fdf4e2';
                                        $in=1;
                                        foreach($co_array as $value)
                                        {
                                            if(${"cIIco$in"}>0){$table.='<td style="'.$cell.'">'.${"n$in"}.'</td>';}else { $table.='<td style="'.$cell.'"></td>';}
                                            $in++;
                                        }
                                    }
                       }

                               if($cIIco1>0){if($n1)array_push($amark1,$n1);}
                               if($cIIco2>0){if($n2)array_push($amark2,$n2);}
                               if($cIIco3>0){if($n3)array_push($amark3,$n3);}
                               if($cIIco4>0){if($n4)array_push($amark4,$n4);}
                               if($cIIco5>0){if($n5)array_push($amark5,$n5);}
                               if($cIIco6>0){if($n6)array_push($amark6,$n6);}
                               if($cIIco7>0){if($n7)array_push($amark7,$n7);}
                               if($cIIco8>0){if($n8)array_push($amark8,$n8);}

                    if($cIIco1>0) { if((($n1*100)/((50*$cIIco1)/100)) > 70){$aco1=3;}else if((($n1*100)/((50*$cIIco1)/100)) > 58){$aco1=2;}else if((($n1*100)/((50*$cIIco1)/100)) > 50){$aco1=1;} else {$aco1=0;} } else {$aco1=0;}
                    if($cIIco2>0) { if((($n2*100)/((50*$cIIco2)/100)) > 70){$aco2=3;}else if((($n2*100)/((50*$cIIco2)/100)) > 58){$aco2=2;}else if((($n2*100)/((50*$cIIco2)/100)) > 50){$aco2=1;} else {$aco2=0;} } else {$aco2=0;}
                    if($cIIco3>0) { if((($n3*100)/((50*$cIIco3)/100)) > 70){$aco3=3;}else if((($n3*100)/((50*$cIIco3)/100)) > 58){$aco3=2;}else if((($n3*100)/((50*$cIIco3)/100)) > 50){$aco3=1;} else {$aco3=0;} } else {$aco3=0;}
                    if($cIIco4>0) { if((($n4*100)/((50*$cIIco4)/100)) > 70){$aco4=3;}else if((($n4*100)/((50*$cIIco4)/100)) > 58){$aco4=2;}else if((($n4*100)/((50*$cIIco4)/100)) > 50){$aco4=1;} else {$aco4=0;} } else {$aco4=0;}
                    if($cIIco5>0) { if((($n5*100)/((50*$cIIco5)/100)) > 70){$aco5=3;}else if((($n5*100)/((50*$cIIco5)/100)) > 58){$aco5=2;}else if((($n5*100)/((50*$cIIco5)/100)) > 50){$aco5=1;} else {$aco5=0;} } else {$aco5=0;}
                    if($cIIco6>0) { if((($n6*100)/((50*$cIIco6)/100)) > 70){$aco6=3;}else if((($n6*100)/((50*$cIIco6)/100)) > 58){$aco6=2;}else if((($n6*100)/((50*$cIIco6)/100)) > 50){$aco6=1;} else {$aco6=0;} } else {$aco6=0;}
                    if($cIIco7>0) { if((($n7*100)/((50*$cIIco7)/100)) > 70){$aco7=3;}else if((($n7*100)/((50*$cIIco7)/100)) > 58){$aco7=2;}else if((($n7*100)/((50*$cIIco7)/100)) > 50){$aco7=1;} else {$aco7=0;} } else {$aco7=0;}
                    if($cIIco8>0) { if((($n8*100)/((50*$cIIco8)/100)) > 70){$aco8=3;}else if((($n8*100)/((50*$cIIco8)/100)) > 58){$aco8=2;}else if((($n8*100)/((50*$cIIco8)/100)) > 50){$aco8=1;} else {$aco8=0;} } else {$aco8=0;}

                    if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                    {
                        $table.='<td></td>';

                        $in=1;
                        foreach($co_array as $value)
                        {
                            if(${"cIIco$in"}>0){$table.='<td style="background-color:#F7FFF2">'.${"aco$in"}.'</td>';}else{$table.='<td style="background-color:#F7FFF2"></td>';}
                            $in++;
                        }

                        array_push($attarray,array('aco1'=>$aco1,'aco2'=>$aco2,'aco3'=>$aco3,'aco4'=>$aco4,'aco5'=>$aco5,'aco6'=>$aco6,'aco7'=>$aco7,'aco8'=>$aco8));
                    }

                }
                $td1= $td2=$td3='';
                $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
                $m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=0;
                $target1=$target2=$target3=$target4=$target5=$target6=$target7=$target8=0;
                $targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;
                $asscount1=$asscount2=$asscount3=$asscount4=$asscount5=$asscount6=$asscount7=$asscount8=0;

                            if($cIIco1>0)$asscount1=count($amark1);
                            if($cIIco2>0)$asscount2=count($amark2);
                            if($cIIco3>0)$asscount3=count($amark3);
                            if($cIIco4>0)$asscount4=count($amark4);
                            if($cIIco5>0)$asscount5=count($amark5);
                            if($cIIco6>0)$asscount6=count($amark6);
                            if($cIIco7>0)$asscount7=count($amark7);
                            if($cIIco8>0)$asscount8=count($amark8);


                            if($cIIco1>0)$target1 = $cattarget * ((50*$cIIco1)/100) /100 ;
                            if($cIIco2>0)$target2 = $cattarget * ((50*$cIIco2)/100) /100 ;
                            if($cIIco3>0)$target3 = $cattarget * ((50*$cIIco3)/100) /100 ;
                            if($cIIco4>0)$target4 = $cattarget * ((50*$cIIco4)/100) /100 ;
                            if($cIIco5>0)$target5 = $cattarget * ((50*$cIIco5)/100) /100 ;
                            if($cIIco6>0)$target6 = $cattarget * ((50*$cIIco6)/100) /100 ;
                            if($cIIco7>0)$target7 = $cattarget * ((50*$cIIco7)/100) /100 ;
                            if($cIIco8>0)$target8 = $cattarget * ((50*$cIIco8)/100) /100 ;

                            foreach($amark1 as $value) {
                                if($value>=$target1){$m1=$m1+1;}
                            }
                            foreach($amark2 as $value) {
                                if($value>=$target2){$m2=$m2+1;}
                            }
                            foreach($amark3 as $value) {
                                if($value>=$target3){$m3=$m3+1;}
                            }
                            foreach($amark4 as $value) {
                                if($value>=$target4){$m4=$m4+1;}
                            }
                            foreach($amark5 as $value) {
                                if($value>=$target5){$m5=$m5+1;}
                            }
                            if($regulation >= 2021){
                                foreach($amark6 as $value) {
                                    if($value>=$target6){$m6=$m6+1;}
                                }

                                foreach($amark7 as $value) {
                                    if($value>=$target7){$m7=$m7+1;}
                                }

                                foreach($amark8 as $value) {
                                    if($value>=$target8){$m8=$m8+1;}
                                }
                            }

                            if($asscount1>0)$targetp1 = $m1*100/$asscount1;
                            if($asscount2>0)$targetp2 = $m2*100/$asscount2;
                            if($asscount3>0)$targetp3 = $m3*100/$asscount3;
                            if($asscount4>0)$targetp4 = $m4*100/$asscount4;
                            if($asscount5>0)$targetp5 = $m5*100/$asscount5;
                            if($regulation >= 2021){
                                if($asscount6>0)$targetp6 = $m6*100/$asscount6;
                                if($asscount7>0)$targetp7 = $m7*100/$asscount7;
                                if($asscount8>0)$targetp8 = $m8*100/$asscount8;
                            }

                            if($targetp1 > 79.99){$att1 = 3;} else if($targetp1 > 69.99){$att1=2;} else if($targetp1 > 59.99){$att1=1;}
                            if($targetp2 > 79.99){$att2 = 3;} else if($targetp2 > 69.99){$att2=2;} else if($targetp2 > 59.99){$att2=1;}
                            if($targetp3 > 79.99){$att3 = 3;} else if($targetp3 > 69.99){$att3=2;} else if($targetp3 > 59.99){$att3=1;}
                            if($targetp4 > 79.99){$att4 = 3;} else if($targetp4 > 69.99){$att4=2;} else if($targetp4 > 59.99){$att4=1;}
                            if($targetp5 > 79.99){$att5 = 3;} else if($targetp5 > 69.99){$att5=2;} else if($targetp5 > 59.99){$att5=1;}
                            if($regulation >= 2021){
                                if($targetp6 > 79.99){$att6 = 3;} else if($targetp6 > 69.99){$att6=2;} else if($targetp6 > 59.99){$att6=1;}
                                if($targetp7 > 79.99){$att7 = 3;} else if($targetp7 > 69.99){$att7=2;} else if($targetp7 > 59.99){$att7=1;}
                                if($targetp8 > 79.99){$att8 = 3;} else if($targetp8 > 69.99){$att8=2;} else if($targetp8 > 59.99){$att8=1;}
                            }

                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"asscount$in"}>0){$td1.='<td>'.$cattarget.'</td>';$td2.='<td>'.round(${"targetp$in"}).'</td>';$td3.='<td>'.${"att$in"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}


                                if(${"asscount$in"}>0){
                                    $this->session->set_userdata('CAT2'.$in,${"att$in"});
                                    $this->session->set_userdata('catII'.$in,$internalw);
                                }else{$this->session->set_userdata('CAT2'.$in,'0',2);$this->session->set_userdata('catII'.$in,'0');}

                                $in++;
                            }


                            if($this->session->userdata('student_branch')==1000)
                            {
                                $colspan=4;
                            }else{
                                $colspan=3;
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

                    $in=1;
                    foreach($co_array as $value)
                    {
                        if( array_sum(array_column($attarray,'aco'.$in))  > 0)
                        {
                            $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2).'</td>';
                            $this->session->set_userdata('CAT2'.$in,round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2));
                            $this->session->set_userdata('catII'.$in,$internalw);
                        }else{$td6.='<td></td>';$this->session->set_userdata('CAT2'.$in,'0',2);$this->session->set_userdata('catII'.$in,'0');}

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
                         <button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportCATIIreport">Export CAT II Report To Excel</button>
                         </tr>
                        </tfoot>';
                        $table.='</table>';
                        return array('result'=>true,'table'=>$table);
        }else{
              return array('result'=>false,'table'=>'');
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

        $co1=$co2=$co3=$co4=$co5=$co6=$co7=$co8=array();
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

                $qmark1  = $qmark2  = $qmark3 = $qmark4  = $qmark5  = $qmark6   = $qmark7  = $qmark8  = array();

                foreach ($query->result() as $row)
                {       $qno = $attarray = array();

                            $sum1=$sum2=$sum3=$sum4=$sum5=$sum6=$sum7=$sum8=0;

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


                                        if($erow->gtotal == 'AB')
                                        {
                                                $sum1=$sum2=$sum3=$sum4=$sum5=$sum6=0;
                                        }else
                                        {
                                                foreach($qno as $rowq)
                                                {
                                                       $c= $rowq['qnoc'];
                                                       $m = $rowq['qvalue'];

                                                       foreach($co as $key=>$value)
                                                       {

                                                            if($key == $c)
                                                            {
                                                                if($value == 'CO1'){$sum1=$sum1+$m;}
                                                                else if($value == 'CO2'){$sum2=$sum2+$m;}
                                                                else if($value == 'CO3'){$sum3=$sum3+$m;}
                                                                else if($value == 'CO4'){$sum4=$sum4+$m;}
                                                                else if($value == 'CO5'){$sum5=$sum5+$m;}
                                                                else if($value == 'CO6'){$sum6=$sum6+$m;}
                                                                else if($value == 'CO7'){$sum7=$sum7+$m;}
                                                                else if($value == 'CO8'){$sum8=$sum8+$m;}
                                                            }
                                                       }
                                                }
                                        }
                                        $table.='<tr>';
                                        $table.='<td class="text-center">'.$sno++.'</td>';
                                        //$table.='<td  class="text-center">'.$row->register_no.'</td>';
                                        //$table.='<td  class="text-left">'.$row->name.'</td>';
                                        $table.='<td  class="text-center"></td>';
                                        $table.='<td  class="text-left"></td>';
                                        if($this->session->userdata('student_branch')==1000)
                                        {
                                            $table.='<td  class="text-left">'.$row->section_I.'</td>';
                                        }
                                        if($erow->A1 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->A1.'</td>';
                                        if($erow->A2 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->A2.'</td>';
                                        if($erow->A3 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->A3.'</td>';
                                        if($erow->A4 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->A4.'</td>';
                                        if($erow->A5 == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->A5.'</td>';
                                        if($erow->B6A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B6A.'</td>';
                                        if($erow->B6B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B6B.'</td>';
                                        if($erow->B7A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B7A.'</td>';
                                        if($erow->B7B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B7B.'</td>';
                                        if($erow->B8A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B8A.'</td>';
                                        if($erow->B8B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B8B.'</td>';
                                        if($erow->B9A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B9A.'</td>';
                                        if($erow->B9B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B9B.'</td>';
                                        if($erow->B10A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B10A.'</td>';
                                        if($erow->B10B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->B10B.'</td>';
                                        if($erow->C11A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C11A.'</td>';
                                        if($erow->C11B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C11B.'</td>';
                                        if($erow->C12A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C12A.'</td>';
                                        if($erow->C12B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C12B.'</td>';
                                        if($erow->C13A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C13A.'</td>';
                                        if($erow->C13B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C13B.'</td>';
                                        if($erow->C14A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C14A.'</td>';
                                        if($erow->C14B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C14B.'</td>';
                                        if($erow->C15A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C15A.'</td>';
                                        if($erow->C15B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C15B.'</td>';
                                        if($erow->C16A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C16A.'</td>';
                                        if($erow->C16B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C16B.'</td>';
                                        if($erow->C17A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C17A.'</td>';
                                        if($erow->C17B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C17B.'</td>';
                                        if($erow->C18A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C18A.'</td>';
                                        if($erow->C18B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C18B.'</td>';
                                        if($erow->C19A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C19A.'</td>';
                                        if($erow->C19B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C19B.'</td>';
                                        if($erow->C20A == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C20A.'</td>';
                                        if($erow->C20B == '')$table.='<td style="background-color: #fdf4e2;" class="text-left">-</td>';else $table.='<td style="background-color: #fdf4e2;" class="text-left">'.$erow->C20B.'</td>';

                                        if($branchinfo['degree'] == 'B.E.' || $branchinfo['degree'] == 'B.Tech.'  || $branchinfo['degree'] == 'B.E. / B.Tech.'  || $branchinfo['degree'] == 'M.Tech. Integ.')
                                        {
                                            if(array_sum($co1)>0)$sum1=$sum1 * 100 / array_sum($co1);
                                            if(array_sum($co2)>0)$sum2=$sum2 * 100 / array_sum($co2);
                                            if(array_sum($co3)>0)$sum3=$sum3 * 100 / array_sum($co3);
                                            if(array_sum($co4)>0)$sum4=$sum4 * 100 / array_sum($co4);
                                            if(array_sum($co5)>0)$sum5=$sum5 * 100 / array_sum($co5);
                                            if(array_sum($co6)>0)$sum6=$sum6 * 100 / array_sum($co6);
                                            if(array_sum($co7)>0)$sum7=$sum7 * 100 / array_sum($co7);
                                            if(array_sum($co8)>0)$sum8=$sum8 * 100 / array_sum($co8);

                                            $table.='<td></td>';

                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                    $table.='<td style="background-color: #fdf4e2;">'.round(${"sum$in"},2).'</td>';
                                                    $in++;
                                            }
                                        }
                                        else if($branchinfo['degree'] == 'M.E.' || $branchinfo['degree'] == 'M.Tech.'  || $branchinfo['degree'] == 'M.B.A.' )
                                        {
                                            $table.='<td></td>';

                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                $table.='<td style="background-color: #fdf4e2;">'.round(${"sum$in"}).'</td>';
                                                $in++;
                                            }

                                            if(array_sum($co1)>0) { if((($sum1*100)/array_sum($co1)) >= 70){$aco1=3;}else if((($sum1*100)/array_sum($co1)) >= 58){$aco1=2;}else if((($sum1*100)/array_sum($co1)) >= 50){$aco1=1;} else {$aco1=0;} } else {$aco1=0;}
                                            if(array_sum($co2)>0) { if((($sum2*100)/array_sum($co2)) >= 70){$aco2=3;}else if((($sum2*100)/array_sum($co2)) >= 58){$aco2=2;}else if((($sum2*100)/array_sum($co2)) >= 50){$aco2=1;} else {$aco2=0;} } else {$aco2=0;}
                                            if(array_sum($co3)>0) { if((($sum3*100)/array_sum($co3)) >= 70){$aco3=3;}else if((($sum3*100)/array_sum($co3)) >= 58){$aco3=2;}else if((($sum3*100)/array_sum($co3)) >= 50){$aco3=1;} else {$aco3=0;} } else {$aco3=0;}
                                            if(array_sum($co4)>0) { if((($sum4*100)/array_sum($co4)) >= 70){$aco4=3;}else if((($sum4*100)/array_sum($co4)) >= 58){$aco4=2;}else if((($sum4*100)/array_sum($co4)) >= 50){$aco4=1;} else {$aco4=0;} } else {$aco4=0;}
                                            if(array_sum($co5)>0) { if((($sum5*100)/array_sum($co5)) >= 70){$aco5=3;}else if((($sum5*100)/array_sum($co5)) >= 58){$aco5=2;}else if((($sum5*100)/array_sum($co5)) >= 50){$aco5=1;} else {$aco5=0;} } else {$aco5=0;}
                                            if(array_sum($co6)>0) { if((($sum6*100)/array_sum($co6)) >= 70){$aco6=3;}else if((($sum6*100)/array_sum($co6)) >= 58){$aco6=2;}else if((($sum6*100)/array_sum($co6)) >= 50){$aco6=1;} else {$aco6=0;} } else {$aco6=0;}
                                            if(array_sum($co7)>0) { if((($sum7*100)/array_sum($co7)) >= 70){$aco7=3;}else if((($sum7*100)/array_sum($co7)) >= 58){$aco7=2;}else if((($sum7*100)/array_sum($co7)) >= 50){$aco7=1;} else {$aco7=0;} } else {$aco7=0;}
                                            if(array_sum($co8)>0) { if((($sum8*100)/array_sum($co8)) >= 70){$aco8=3;}else if((($sum8*100)/array_sum($co8)) >= 58){$aco8=2;}else if((($sum8*100)/array_sum($co8)) >= 50){$aco8=1;} else {$aco8=0;} } else {$aco8=0;}

                                            $table.='<td></td>';

                                            $in=1;
                                            foreach($co_array as $value)
                                            {
                                                if(array_sum(${"co$in"})>0){$table.='<td style="background-color:#F7FFF2">'.${"aco$in"}.'</td>';}else{$table.='<td style="background-color:#F7FFF2"></td>';}
                                                $in++;
                                            }

                                            array_push($attarray,array('aco1'=>$aco1,'aco2'=>$aco2,'aco3'=>$aco3,'aco4'=>$aco4,'aco5'=>$aco5,'aco6'=>$aco6,'aco7'=>$aco7,'aco8'=>$aco8));

                                        }
                                        array_push($qmark1,round($sum1));
                                        array_push($qmark2,round($sum2));
                                        array_push($qmark3,round($sum3));
                                        array_push($qmark4,round($sum4));
                                        array_push($qmark5,round($sum5));
                                        array_push($qmark6,round($sum6));
                                        array_push($qmark7,round($sum7));
                                        array_push($qmark8,round($sum8));
                                    }
                            }

                }

                $td1= $td2=$td3='';
                $att1=$att2=$att3=$att4=$att5=$att6=$att7=$att8=0;
                $m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=0;
                $targetp1=$targetp2=$targetp3=$targetp4=$targetp5=$targetp6=$targetp7=$targetp8=0;

                            $esecount1=count($qmark1);
                            $esecount2=count($qmark2);
                            $esecount3=count($qmark3);
                            $esecount4=count($qmark4);
                            $esecount5=count($qmark5);
                            if($regulation>=2021){
                                $esecount6=count($qmark6);
                                $esecount7=count($qmark7);
                                $esecount8=count($qmark8);
                            }


                            foreach($qmark1 as $value) {
                                if($value>=$esetarget){$m1=$m1+1;}
                            }
                            foreach($qmark2 as $value) {
                                if($value>=$esetarget){$m2=$m2+1;}
                            }
                            foreach($qmark3 as $value) {
                                if($value>=$esetarget){$m3=$m3+1;}
                            }
                            foreach($qmark4 as $value) {
                                if($value>=$esetarget){$m4=$m4+1;}
                            }
                            foreach($qmark5 as $value) {
                                if($value>=$esetarget){$m5=$m5+1;}
                            }
                            if($regulation >= 2021){
                                foreach($qmark6 as $value) {
                                    if($value>=$esetarget){$m6=$m6+1;}
                                }
                                foreach($qmark7 as $value) {
                                    if($value>=$esetarget){$m7=$m7+1;}
                                }
                                foreach($qmark8 as $value) {
                                    if($value>=$esetarget){$m8=$m8+1;}
                                }
                            }

                            if($esecount1>0)$targetp1 = $m1*100/$esecount1;
                            if($esecount2>0)$targetp2 = $m2*100/$esecount2;
                            if($esecount3>0)$targetp3 = $m3*100/$esecount3;
                            if($esecount4>0)$targetp4 = $m4*100/$esecount4;
                            if($esecount5>0)$targetp5 = $m5*100/$esecount5;
                            if($regulation >= 2021){
                                if($esecount6>0)$targetp6 = $m6*100/$esecount6;
                                if($esecount7>0)$targetp7 = $m7*100/$esecount7;
                                if($esecount8>0)$targetp8 = $m8*100/$esecount8;
                            }

                            if($targetp1 > 79.99){$att1 = 3;} else if($targetp1 > 69.99){$att1=2;} else if($targetp1 > 59.99){$att1=1;}
                            if($targetp2 > 79.99){$att2 = 3;} else if($targetp2 > 69.99){$att2=2;} else if($targetp2 > 59.99){$att2=1;}
                            if($targetp3 > 79.99){$att3 = 3;} else if($targetp3 > 69.99){$att3=2;} else if($targetp3 > 59.99){$att3=1;}
                            if($targetp4 > 79.99){$att4 = 3;} else if($targetp4 > 69.99){$att4=2;} else if($targetp4 > 59.99){$att4=1;}
                            if($targetp5 > 79.99){$att5 = 3;} else if($targetp5 > 69.99){$att5=2;} else if($targetp5 > 59.99){$att5=1;}
                            if($regulation >= 2021){
                                if($targetp6 > 79.99){$att6 = 3;} else if($targetp6 > 69.99){$att6=2;} else if($targetp6 > 59.99){$att6=1;}
                                if($targetp7 > 79.99){$att7 = 3;} else if($targetp7 > 69.99){$att7=2;} else if($targetp7 > 59.99){$att7=1;}
                                if($targetp8 > 79.99){$att8 = 3;} else if($targetp8 > 69.99){$att8=2;} else if($targetp8 > 59.99){$att8=1;}
                            }

                            $in=1;
                            foreach($co_array as $value)
                            {
                                if(${"esecount$in"}>0){$td1.='<td>'.$esetarget.'</td>';$td2.='<td>'.round(${"targetp$in"}).'</td>';$td3.='<td>'.${"att$in"}.'</td>';}else { $td1.='<td></td>';$td2.='<td></td>';$td3.='<td></td>';}

                                if(${"esecount$in"}>0){
                                    $this->session->set_userdata('E'.$in,${"att$in"});
                                    $this->session->set_userdata('ew'.$in,$externalw);
                                }else{$this->session->set_userdata('E'.$in,'0',2);$this->session->set_userdata('ew'.$in,'0');}


                                $in++;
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
                  if($regulation >= 2021 ) {
                        if($this->session->userdata('student_branch')==1000)
                        {
                            $colspan=count($co_array)+41;
                        }else{
                            $colspan=count($co_array)+40;
                        }
                    }


                        $td6='';

                    $in=1;
                    foreach($co_array as $value)
                    {
                        if( array_sum(array_column($attarray,'aco'.$in))  > 0)
                        {
                            $td6.='<td>'.round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2).'</td>';
                            $this->session->set_userdata('E'.$in,round(array_sum(array_column($attarray,'aco'.$in))/count(array_column($attarray, 'aco'.$in)),2));
                            $this->session->set_userdata('ew'.$in,$externalw);
                        }else{$td6.='<td></td>';$this->session->set_userdata('E'.$in,'0',2);$this->session->set_userdata('ew'.$in,'0');}

                        $in++;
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
                       if($subjecttype == 'lab')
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
                                $this->session->set_userdata('E1','0',2);
                                $this->session->set_userdata('ew1','0');
                                $this->session->set_userdata('E2','0',2);
                                $this->session->set_userdata('ew2','0');
                                $this->session->set_userdata('E3','0',2);
                                $this->session->set_userdata('ew3','0');
                                $this->session->set_userdata('E4','0',2);
                                $this->session->set_userdata('ew4','0');
                                $this->session->set_userdata('E5','0',2);
                                $this->session->set_userdata('ew5','0');
                                $this->session->set_userdata('E6','0',2);
                                $this->session->set_userdata('ew6','0');
                                $this->session->set_userdata('E7','0',2);
                                $this->session->set_userdata('ew7','0');
                                $this->session->set_userdata('E8','0',2);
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
                                $this->session->set_userdata('E1','0',2);
                                $this->session->set_userdata('ew1','0');
                                $this->session->set_userdata('E2','0',2);
                                $this->session->set_userdata('ew2','0');
                                $this->session->set_userdata('E3','0',2);
                                $this->session->set_userdata('ew3','0');
                                $this->session->set_userdata('E4','0',2);
                                $this->session->set_userdata('ew4','0');
                                $this->session->set_userdata('E5','0',2);
                                $this->session->set_userdata('ew5','0');
                                $this->session->set_userdata('E6','0',2);
                                $this->session->set_userdata('ew6','0');
                                $this->session->set_userdata('E7','0',2);
                                $this->session->set_userdata('ew7','0');
                                $this->session->set_userdata('E8','0',2);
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


        public function copo_attainment_report($cycle,$subject,$branch,$batch,$sem,$dept,$hod,$regulation,$subjectname,$subjecttype,$section,$cattarget,$esetarget,$copotarget,$internalw,$externalw,$co_array,$CEco1,$CEco2,$CEco3,$CEco4,$CEco5,$CEco6,$CEco7,$CEco8,$labextarray,$labextweightarray,$subcategory,$internalco_no,$externalco_no,$internalco_array,$externalco_array)
    {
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

						//	 echo 'co:'.$value.' '.$this->session->userdata('internalw'.$x).' '.$this->session->userdata('assw'.$x).' '.$this->session->userdata('C'.$x). ' '.$this->session->userdata('A'.$x).'</br>';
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
									echo 'co:'.$value.' '.$this->session->userdata('internalw'.$x).' '.$this->session->userdata('assw'.$x).' '.$this->session->userdata('C'.$x). ' '.$this->session->userdata('A'.$x).'</br>';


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
                else if($subjecttype == 'lit1' || $subjecttype == 'lit2' || $subjecttype == 'lit3' || $subjecttype == 'lit4'  || $subjecttype == 'lit5' || $subjecttype == 'lit6' || $subjecttype == 'lit7' )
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
                        else ${"endsem_att$x"}=(($this->session->userdata('E'.$x)*$perc_t/100)+($labextarray["$value"]*$perc_l/100));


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
                            ${"c$p"} = (($this->session->userdata('C'.$p)*${"i$p"}/100) + ($this->session->userdata('CAT2'.$p)*${"ct$p"}/100) + (${"endsem_att$p"}*$this->session->userdata('ew'.$p)/100) + ($this->session->userdata('A'.$p)*${"a$p"}/100) + (5*${"CEco$p"}/100));
                            if(${"c$p"}-$copotarget>=0)${"x$p"}='Y';else ${"x$p"}='N';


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
                }else if($subjecttype == 'lab')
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
                                ${"aa$x"}=$labextweightarray["$value"];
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
                            /* echo 'internal-'.$this->session->userdata('LAB_i'.$p).'<br>';
                            //echo 'internalp-'.$this->session->userdata('labw'.$p);
                            echo 'internalp-'.${"i$p"}.'<br>';
                            echo 'external-'.$labextarray["$value"].'<br>';
                            //echo 'externalp-'.$labextweightarray["$value"];
                            echo 'externalp-'.${"a$p"}.'<br>';
                            echo 'course-'.${"CEco$p"}.'<br>';   */

                            ${"c$p"} = (($this->session->userdata('LAB_i'.$p)*${"i$p"}/100) + ($labextarray["$value"]*${"a$p"}/100) + (5*${"CEco$p"}/100));
                            if(number_format(${"c$p"}-$copotarget,2)>=0)${"x$p"}='Y';else ${"x$p"}='N';

                            $gap = number_format(${"c$p"} - $copotarget,2);

                            substr($gap, -3)=='.00' ? $gap=0 : $gap=$gap;


                            $t2.='<tr>
                                    <td  class="cell-29">CO'.$p.'</td>
                                    <td>'.round(${"c$p"},2).'</td>
                                    <td>'.$copotarget.'</td>
                                    <td>'. $gap.'</td>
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
