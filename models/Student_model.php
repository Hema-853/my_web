<?php
Class Student_model extends CI_Model
{
    function __construct() {
        parent::__construct();
         $this->load->model('General_model', 'GM');
    }
    public function get_academic_details($register_no,$sem,$exam_registration_date){
      $rank=$this->get_rank($register_no,$sem,$exam_registration_date);

    //  echo $register_no.' '.$sem.' '.$exam_registration_date;
      ///var_dump($rank);
      $session=$this->GM->cycle_name($exam_registration_date);
      $this->db->select("program,year_of_joining as batch,admission_mode,cum_cr_trans_readmit,cum_cr_trans_readmit_total,cgpa_nume_trans_readmit,regulation");
      $this->db->where('register_no',$register_no);
      $sql=$this->db->get('student');
      if($sql->num_rows() >0){
      $sqlrow=$sql->row();
      $admission_mode         =strtolower($sqlrow->admission_mode);
      $transfer_credits       =$sqlrow->cum_cr_trans_readmit;
      $transfer_gradepoints   =$sqlrow->cgpa_nume_trans_readmit;
      $total_transfer_credits =$sqlrow->cum_cr_trans_readmit_total;
      $regulation             =$sqlrow->regulation;
      $program                =$sqlrow->program;
      $batch                  =$sqlrow->batch;
      }
      $this->db->select('degree,credits_reqd_regular,credits_reqd_lateral');
      $this->db->where(array('program_id'=>$program,'regulation'=>$regulation));
      $sql2=$this->db->get('program');
      if($sql2->num_rows() >0){
      $getrow=$sql2->row();
      $degree=$getrow->degree;
      if($program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
            if($batch == 2021){
          		$credits_regular=$getrow->credits_reqd_regular - 2;
            }else{
              $credits_regular=$getrow->credits_reqd_regular;
            }
            $credits_lateral=$getrow->credits_reqd_lateral;
          }else{
            $credits_regular=$getrow->credits_reqd_regular;
            $credits_lateral=$getrow->credits_reqd_lateral;
          }
      }
      $gpa_credits_earned=0;
      $gpa_credits_registered=0;
      $gpa_gradepoints_earned=0;
      $cgpa_credits_registered=0;
      $cgpa_credits_earned=0;
      $cgpa_gradepoints_earned=0;
      $total_credits_earned     =0;
      $total_gradepoints_earned =0;
      $Htotal_gradepoints_earned   = 0;
      $Hcredits_required           = 0;
      $Htotal_credits_earned       = 0;
      $Hgpa_gradepoints_earned    = 0;
      $Hgpa_credits_earned        =0;
      $Hgpa_credits_registered    = 0;
      $honours=$minors=0;
      $cgpa='-';
      $gpa='-';
      $racount=0;
      $history_of_arrears=0;
      $isRA=0;
      $additional_credits=0;
      $credits_remains=0;
      $rtotal_credits_earned=0;
      if (!isset($transfer_credits) || empty($transfer_credits)) {
          $transfer_credits =0;
      }
      if (!isset($total_transfer_credits) || empty($total_transfer_credits)) {
          $total_transfer_credits =0;
      }
      if (!isset($transfer_gradepoints) || empty($transfer_gradepoints)) {
          $transfer_gradepoints =0;
      }
     $gpa_credits_registered=$this->GM->get_registered_credits_sem($register_no,$sem);

     $cgpa_credits_registered=$this->GM->get_registered_credits($register_no,$sem);

     if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
     if($sem==8){

           $elect=$this->GM->get_elective_credits($register_no,$exam_registration_date);
           //var_dump($elect);
           $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
           $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
           $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];
           $gpa_credits_registered =$gpa_credits_registered  + $elect['credits_registered'];
           $gpa_credits_earned     =$gpa_credits_earned  + $elect['credits_earned'];
           $gpa_gradepoints_earned =$gpa_gradepoints_earned  + $elect['gradepoints_earned'];
      }
     }
     if($program==7001){
     if($sem==10){

         $elect=$this->GM->get_elective_credits($register_no,$exam_registration_date);
           $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
           $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
           $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];

           $gpa_credits_registered =$gpa_credits_registered  + $elect['credits_registered'];
           $gpa_credits_earned     =$gpa_credits_earned  + $elect['credits_earned'];
           $gpa_gradepoints_earned =$gpa_gradepoints_earned  + $elect['gradepoints_earned'];
      }
     }
             $overalRA=$this->GM->get_arrear_history($register_no,$sem,$exam_registration_date);
             $isRA=$overalRA['isRA'];
             $racount=$overalRA['arrear_count'];
             $history_of_arrears=$overalRA['history_of_arrears'];



             $getcgpa=$this->GM->get_CGPA($register_no,$sem,$exam_registration_date);

             $cgpa_credits_earned=$cgpa_credits_earned+$getcgpa['credits_earned'];
             $cgpa_gradepoints_earned=$cgpa_gradepoints_earned+$getcgpa['gradepoints_earned'];



             $getgpa=$this->GM->get_GPA($register_no,$sem,$exam_registration_date);

             $gpa_credits_earned=$gpa_credits_earned+$getgpa['credits_earned'];
             $gpa_gradepoints_earned=$gpa_gradepoints_earned+$getgpa['gradepoints_earned'];

              if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
              if($sem==8){

                  if ($admission_mode =='regular' || $admission_mode =='lateral') {
                      $total_credits_earned     =$cgpa_credits_earned ;
                      $total_gradepoints_earned =$cgpa_gradepoints_earned;
                  } else {

                      $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                      $total_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                      $total_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

                  }

                  if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                      $credits_required   =$credits_lateral;
                  } else {
                      $credits_required   =$credits_regular;
                  }

                  $hons=$this->GM->get_honors_minors_data($register_no,$exam_registration_date);

                 //  var_dump($hons);
                   $Hcredits_registered =$hons['Hcredits_registered'];
                   $no_of_online_credits_registered=$hons['no_of_online_credits_registered'];
                   $no_of_online_credits_earned=$hons['no_of_online_credits_earned'];
                   $Hcredits_earned     =$hons['Hcredits_earned'];
                   $Hgradepoints_earned =$hons['Hgradepoints_earned'];
                   $no_of_hons=$hons['no_of_hons'];
                   $no_of_mins=$hons['no_of_mins'];
                   $hons_subs=$hons['honours_minors_subjects'];

                  //  echo $credits_required.' '.$total_credits_earned.'</br>';
                   if ($credits_required<=$total_credits_earned) { //calculate cgpa upto particular semesters

                                 if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){

                                 if($isRA==0 && $no_of_hons >=6) {
                                   $honours=1;
                                 }else{
                                   $minors=1;
                                 }
                                   $Htotal_gradepoints_earned   = $total_gradepoints_earned + $Hgradepoints_earned;
                                   $Hcredits_required           = $credits_required + $Hcredits_registered;
                                   $Htotal_credits_earned       = $total_credits_earned + $Hcredits_earned;

                               }

                     if ($admission_mode=='regular' || $admission_mode=='lateral') {

                             $cgpa=round(($total_gradepoints_earned / $credits_required), 3);//this is valid to calculate cgpa at the end of 8th sem
                               if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                             $Hcgpa=round(($Htotal_gradepoints_earned / $Hcredits_required), 3);//WithHonours CGPA
                             }

                     }else{
                             $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                               if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                             $Hcgpa=round(($Htotal_gradepoints_earned / $Htotal_credits_earned), 3);//WithHonours CGPA
                             }


                     }

                   }else{
                       $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                         if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                       $Hcgpa=round(($Htotal_gradepoints_earned / $Htotal_credits_earned), 3);//WithHonours CGPA
                       }
                     }


                   if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 ) //calculate cgpa for  particular semesters
                   {
                       if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                         $Hgpa_gradepoints_earned    = $gpa_gradepoints_earned + $Hgradepoints_earned;
                         $Hgpa_credits_earned        = $gpa_credits_earned     + $Hcredits_earned;
                         $Hgpa_credits_registered    = $gpa_credits_registered + $Hcredits_earned;

                     }
                        //echo $gpa_credits_registered.' '. $gpa_credits_earned .' '. $gpa_gradepoints_earned.'</br>';

                        $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);
                          if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                            $Hgpa=round(($Hgpa_gradepoints_earned / $Hgpa_credits_registered),3);
                        }


                   }


               }else{
                           if ($admission_mode =='regular' || $admission_mode =='lateral') {
                           } else {
                               $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                               $cgpa_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                               $cgpa_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;
                           }

                             if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                             {
                                  $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

                            }

                          if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                          {
                               $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);


                          }

                 }
              }else if($program==7001){
                  if($sem==10){


                        if ($admission_mode =='regular' || $admission_mode =='lateral') {
                            $total_credits_earned     =$cgpa_credits_earned ;
                            $total_gradepoints_earned =$cgpa_gradepoints_earned;
                        } else {

                            $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                            $total_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                            $total_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

                        }

                        if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                            $credits_required   =$credits_lateral;
                        } else {
                            $credits_required   =$credits_regular;
                        }


                          if ($credits_required<=$total_credits_earned) {
                            if ($admission_mode=='regular' || $admission_mode=='lateral') {

                                    $cgpa=round(($total_gradepoints_earned / $credits_required), 3);//this is valid to calculate cgpa at the end of 8th sem

                            }else{
                                    $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);

                            }

                          }else{
                              $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                            }
                          if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                          {
                               $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);


                          }


                   }else{

                     if ($admission_mode =='regular' || $admission_mode =='lateral') {
                     } else {
                         $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                         $cgpa_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                         $cgpa_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;
                     }


                           if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                           {
                                $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

                          }
                        if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                        {
                             $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);


                        }

                }
              }else{ // All PG Courses
                if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                    $credits_required   =$credits_lateral;
                } else {
                    $credits_required   =$credits_regular;
                }
                if($sem==4){
                       $cgpa=round(($total_gradepoints_earned / $credits_required), 3);
                }else{

                  if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                  {
                       $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

                 }

                }
                if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                {
                     $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);


                }


                }
                if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                    $credits_required   =$credits_lateral;
                } else {
                    $credits_required   =$credits_regular;
                }

                if ($admission_mode =='regular' || $admission_mode =='lateral') {
                    $rtotal_credits_earned     =$cgpa_credits_earned ;
                } else {

                    $rtotal_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                }

                    $credits_remains=$credits_required - $rtotal_credits_earned;
                    if($credits_remains < 0) $credits_remains=0;
                     $this->db->select("distinct(b.exam_registration_date)");
                     $this->db->from('student_course_registration a');
                     $this->db->join('mapping b','a.registration_id=b.registration_id');
                     $this->db->where("register_no",$register_no);
                     $query10=$this->db->get();
                     $no_of_cycle=$query10->num_rows();

                if ($admission_mode=='regular' || $admission_mode=='readmitted_regular_break') {
                                             if($regulation==2018){
                                               if ($racount==0) {
                                                   if ($no_of_cycle <= 10) {
                                                       if ($cgpa >= 8.5) {
                                                           $class='FIRST CLASS WITH DISTINCTION';
                                                       } elseif ($cgpa >= 7.0 && $cgpa < 8.5) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } elseif ($no_of_cycle <= 12) {
                                                       if ($cgpa >= 7.0) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               } else {
                                                   if ($no_of_cycle <= 12) {
                                                       if ($cgpa >= 7.0) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               }
                                             }else if($regulation==2021){
                                               if ($racount==0) {
                                                   if ($no_of_cycle <= 10) {
                                                       if ($cgpa >=8.5) {
                                                           $class='FIRST CLASS WITH DISTINCTION';
                                                       } elseif ($cgpa >= 6.5 && $cgpa < 8.5) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               } else {
                                                   if ($no_of_cycle <= 10) {
                                                       if ($cgpa >= 6.5) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               }
                                             }

                                           } elseif ($admission_mode=='lateral' || $admission_mode=='readmitted_lateral_break') {
                                             if($regulation==2018){
                                               if ($racount==0) {
                                                   if ($no_of_cycle <= 8) {
                                                       if ($cgpa >= 8.5) {
                                                           $class='FIRST CLASS WITH DISTINCTION';
                                                       } elseif ($cgpa >=7.0 && $cgpa < 8.5) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } elseif ($no_of_cycle <= 10) {
                                                       if ($cgpa >= 7.0) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               } else {
                                                   if ($no_of_cycle <= 10) {
                                                       if ($cgpa >= 7.0) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               }
                                             }else if($regulation==2021){
                                               if ($racount==0) {
                                                   if ($no_of_cycle <= 8) {
                                                       if ($cgpa >= 8.5) {
                                                           $class='FIRST CLASS WITH DISTINCTION';
                                                       } elseif ($cgpa >= 6.5 && $cgpa < 8.5) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               } else {
                                                   if ($no_of_cycle <= 8) {
                                                       if ($cgpa >= 6.5) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               }
                                             }

                                           }else if ($admission_mode=='readmitted_regular_lack') {
                                             if($regulation==2018){
                                               if ($no_of_cycle <=12) {
                                                   if ($cgpa >= 7.0) {
                                                       $class='FIRST CLASS';
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               } else {
                                                   $class='SECOND CLASS';
                                               }
                                             }else if($regulation==2021){
                                               if ($no_of_cycle <= 10) {
                                                   if ($cgpa >= 6.5) {
                                                       $class='FIRST CLASS';
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                               } else {
                                                   $class='SECOND CLASS';
                                               }
                                             }


                                             }else if ($admission_mode=='readmitted_lateral_lack') {
                                               if($regulation==2018){
                                                       if ($no_of_cycle <= 10) {
                                                           if ($cgpa >= 7.0) {
                                                               $class='FIRST CLASS';
                                                           } else {
                                                               $class='SECOND CLASS';
                                                           }
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                 }else if($regulation==2021){
                                                   if ($no_of_cycle <= 8) {
                                                       if ($cgpa >= 6.5) {
                                                           $class='FIRST CLASS';
                                                       } else {
                                                           $class='SECOND CLASS';
                                                       }
                                                   } else {
                                                       $class='SECOND CLASS';
                                                   }
                                                 }

                                             }
//echo $register_no.' '.$sem.' '.$exam_registration_date;
                                             $this->db->select("distinct(a.subject_code),d.credits");
                                             $this->db->from('student_course_registration a');
                                             $this->db->join('mapping b','a.registration_id=b.registration_id');
                                             $this->db->join('marks c','b.dummyno=c.dummyno');
                                             $this->db->join('subject d','a.subject_code=d.subject_code');
                                             $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <='=>$exam_registration_date,'c.gradepoint >=' =>5));
                                             $this->db->where_not_in('c.grade',array('RA','W','SA','AB'));
                                             $this->db->where_in('d.type',array('online course','ncc','vac'));
                                             $query4=$this->db->get();
                                            // print_r($this->db->last_query());
                                             if($query4->num_rows() >0){
                                               foreach ($query4->result() as $row4) {
                                                 $a_subcode=$row4->subject_code;
                                                 $a_credits=$row4->credits;
                                                 $this->db->select('subject_code');
                                                 $this->db->where(array('register_no'=>$register_no,'replacement'=>$a_subcode));
                                                 $query5=$this->db->get('electives');
                                                 if($query5->num_rows() >0){
                                                 }else{
                                                     $additional_credits=$additional_credits + $a_credits;
                                                 }
                                               }
                                             }

    $table="";
    $table .='<tr  style="font-weight:600">';
    $table.='<td  style="text-align:left" class="col-sm-8">Credits Remaining to Complete Degree</td>';
    $table.='<td  class="col-sm-4">'.$credits_remains.'</td>';
    $table .='</tr>';
    $table .='<tr  style="font-weight:600">';
    $table.='<td  style="text-align:left" class="col-sm-8">Total Credits Earned</td>';
    $table.='<td  class="col-sm-4">'.$rtotal_credits_earned.'</td>';
    $table .='</tr>';
  	$table .='<tr  style="font-weight:600">';
  	$table.='<td  class="col-sm-8" style="text-align:left">Additional Credits Earned</td>';
    $table.='<td   class="col-sm-4">'.$additional_credits.'</td>';
  	$table .='</tr>';
  	$table .='<tr  style="font-weight:600">';
  	$table.='<td class="col-sm-8" style="text-align:left">History of Arrears</td>';
    $table.='<td class="col-sm-4">'.$history_of_arrears.'</td>';
  	$table .='</tr>';
  	$table .='<tr  style="font-weight:600">';
  	$table.='<td  style="text-align:left" class="col-sm-8">Standing Arrears</td>';
    $table.='<td  class="col-sm-4">'.$racount.'</td>';
  	$table .='</tr>';
    $table .='<tr  style="font-weight:600">';
    $table.='<td style="text-align:left" class="col-sm-8">CGPA</td>';
    $table.='<td class="col-sm-4">'.$cgpa.'</td>';
    $table .='<tr  style="font-weight:600">';
    $table.='<td  class="col-sm-8" style="text-align:left">Department Rank</td>';
    $table.='<td   class="col-sm-4">'.$rank.'</td>';
    $table .='</tr>';
    $table .='</tr>';
    if($degree=='B.E.' || $degree=='B.Tech.'){
      if($sem==8 && $racount==0){
        $table .='<tr  style="font-weight:600">';
        $table.='<td  style="text-align:left" class="col-sm-8">Classification</td>';
        $table.='<td  class="col-sm-4">'.$class.'</td>';
        $table .='</tr>';
      }
    }else if('M.Tech. Integ.'){
      if($sem==10 && $racount==0){
        $table .='<tr  style="font-weight:600">';
        $table.='<td  style="text-align:left" class="col-sm-8">Classification</td>';
        $table.='<td  class="col-sm-4">'.$class.'</td>';
        $table .='</tr>';
      }
    }else{
      if($sem==4 && $racount==0){
        $table .='<tr  style="font-weight:600">';
        $table.='<td  style="text-align:left" class="col-sm-8">Classification</td>';
        $table.='<td  class="col-sm-4">'.$class.'</td>';
        $table .='</tr>';
      }
    }
    return array('result'=>true,'msg'=>$table,'cgpa'=>$cgpa,'cycle'=>$session);
  	}


//public function get_gpa($regno,$session,$valuation){
public function get_gpa($register_no,$cycle){

     $session=$this->GM->cycle_name($cycle);
$this->db->select("program,year_of_joining as batch,admission_mode,cum_cr_trans_readmit,cum_cr_trans_readmit_total,cgpa_nume_trans_readmit,regulation");
$this->db->where('register_no',$register_no);
$sql=$this->db->get('student');
if($sql->num_rows() >0){
$sqlrow=$sql->row();
$admission_mode         =strtolower($sqlrow->admission_mode);
$transfer_credits       =$sqlrow->cum_cr_trans_readmit;
$transfer_gradepoints   =$sqlrow->cgpa_nume_trans_readmit;
$total_transfer_credits =$sqlrow->cum_cr_trans_readmit_total;
$regulation             =$sqlrow->regulation;
$program                =$sqlrow->program;
$batch                  =$sqlrow->batch;

}

$this->db->select('credits_reqd_regular,credits_reqd_lateral');
$this->db->where(array('program_id'=>$program,'regulation'=>$regulation));
$sql2=$this->db->get('program');
if($sql2->num_rows() >0){
$getrow=$sql2->row();
if($program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
      if($batch == 2021){
    		$credits_regular=$getrow->credits_reqd_regular - 2;
      }else{
        $credits_regular=$getrow->credits_reqd_regular;

      }
      $credits_lateral=$getrow->credits_reqd_lateral;

    }else{
      $credits_regular=$getrow->credits_reqd_regular;
      $credits_lateral=$getrow->credits_reqd_lateral;
    }
}


$this->db->select('max(b.semester) as sem');
$this->db->from('student_course_registration b');
$this->db->join('mapping c','b.registration_id=c.registration_id');
$this->db->join('marks d','d.dummyno=c.dummyno');
$this->db->where(array('b.register_no'=>$register_no,'c.exam_registration_date <='=>$cycle));
$query=$this->db->get();
if($query->num_rows() >0){
  $sem=$query->row()->sem;
}

      $gpa_credits_earned=0;
      $gpa_credits_registered=0;
      $gpa_gradepoints_earned=0;
      $cgpa_credits_registered=0;
      $cgpa_credits_earned=0;
      $cgpa_gradepoints_earned=0;
      $total_credits_earned     =0;
      $total_gradepoints_earned =0;
      $Htotal_gradepoints_earned   = 0;
      $Hcredits_required           = 0;
      $Htotal_credits_earned       = 0;
      $Hgpa_gradepoints_earned    = 0;
      $Hgpa_credits_earned        =0;
      $Hgpa_credits_registered    = 0;
      $honours=$minors=0;
      $Hcgpa='-';
      $Hgpa='-';
      $cgpa='-';
      $gpa='-';


      if (!isset($transfer_credits) || empty($transfer_credits)) {
          $transfer_credits =0;
      }
      if (!isset($total_transfer_credits) || empty($total_transfer_credits)) {
          $total_transfer_credits =0;
      }
      if (!isset($transfer_gradepoints) || empty($transfer_gradepoints)) {
          $transfer_gradepoints =0;
      }

     $gpa_credits_registered=$this->GM->get_registered_credits_sem($register_no,$sem);

     $cgpa_credits_registered=$this->GM->get_registered_credits($register_no,$sem);



       $checRA=$this->GM->get_arrear_history($register_no,$sem,$cycle);

     if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
     if($sem==8){

           $elect=$this->GM->get_elective_credits($register_no,$cycle);


           //var_dump($elect);
           $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
           $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
           $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];

           $gpa_credits_registered =$gpa_credits_registered  + $elect['credits_registered'];
           $gpa_credits_earned     =$gpa_credits_earned  + $elect['credits_earned'];
           $gpa_gradepoints_earned =$gpa_gradepoints_earned  + $elect['gradepoints_earned'];



      }
     }
     if($program==7001){
     if($sem==10){

         $elect=$this->GM->get_elective_credits($register_no,$cycle);
           $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
           $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
           $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];

           $gpa_credits_registered =$gpa_credits_registered  + $elect['credits_registered'];
           $gpa_credits_earned     =$gpa_credits_earned  + $elect['credits_earned'];
           $gpa_gradepoints_earned =$gpa_gradepoints_earned  + $elect['gradepoints_earned'];
      }
     }
	 if($program==8001){
     if($sem==4){

         $elect=$this->GM->get_elective_credits($register_no,$cycle);
           $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
           $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
           $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];

           $gpa_credits_registered =$gpa_credits_registered  + $elect['credits_registered'];
           $gpa_credits_earned     =$gpa_credits_earned  + $elect['credits_earned'];
           $gpa_gradepoints_earned =$gpa_gradepoints_earned  + $elect['gradepoints_earned'];
      }
     }
    //  echo $gpa_credits_earned.' '.$gpa_gradepoints_earned;
     $getcgpa=$this->GM->get_CGPA($register_no,$sem,$cycle);

     $cgpa_credits_earned=$cgpa_credits_earned+$getcgpa['credits_earned'];
     $cgpa_gradepoints_earned=$cgpa_gradepoints_earned+$getcgpa['gradepoints_earned'];





     $getgpa=$this->GM->get_GPA($register_no,$sem,$cycle);

    // var_dump($getgpa);

     $gpa_credits_earned=$gpa_credits_earned+$getgpa['credits_earned'];
     $gpa_gradepoints_earned=$gpa_gradepoints_earned+$getgpa['gradepoints_earned'];

      if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
      if($sem==8){

          if ($admission_mode =='regular' || $admission_mode =='lateral') {
              $total_credits_earned     =$cgpa_credits_earned ;
              $total_gradepoints_earned =$cgpa_gradepoints_earned;
          } else {

              $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
              $total_credits_earned     =$cgpa_credits_earned + $transfer_credits;
              $total_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

          }

          if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
              $credits_required   =$credits_lateral;
          } else {
              $credits_required   =$credits_regular;

          }

         $hons=$this->GM->get_honors_minors_data($register_no,$cycle);

        //  var_dump($hons);
          $Hcredits_registered =$hons['Hcredits_registered'];
          $no_of_online_credits_registered=$hons['no_of_online_credits_registered'];
          $no_of_online_credits_earned=$hons['no_of_online_credits_earned'];
          $Hcredits_earned     =$hons['Hcredits_earned'];
          $Hgradepoints_earned =$hons['Hgradepoints_earned'];
          $no_of_hons=$hons['no_of_hons'];
          $no_of_mins=$hons['no_of_mins'];
          $hons_subs=$hons['honours_minors_subjects'];

        //  echo $credits_earned.' '.$credits_registered.' '.$gradepoints_earned.'</br></br>';

                      //  echo $Hcredits_registered.' '. $Hcredits_earned.' '.$Hgradepoints_earned.'</br></br>';
                      //  exit();
            if ($credits_required<=$total_credits_earned) { //calculate cgpa upto particular semesters


                          if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                          if($checRA['isRA']==0 && $no_of_hons >=6) {
                            $honours=1;
                          }else{
                            $minors=1;
                          }
                            $Htotal_gradepoints_earned   = $total_gradepoints_earned + $Hgradepoints_earned;
                            $Hcredits_required           = $credits_required + $Hcredits_registered;
                            $Htotal_credits_earned       = $total_credits_earned + $Hcredits_earned;

                        }

              //if ($admission_mode=='regular' || $admission_mode=='lateral') {

                      $cgpa=round(($total_gradepoints_earned / $credits_required), 3);//this is valid to calculate cgpa at the end of 8th sem
                        if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                      $Hcgpa=round(($Htotal_gradepoints_earned / $Hcredits_required), 3);//WithHonours CGPA
                     }

             // }else{
                    //  $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                       // if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                     // $Hcgpa=round(($Htotal_gradepoints_earned / $Htotal_credits_earned), 3);//WithHonours CGPA
                     // }


             // }

            }else{
                $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                  if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                $Hcgpa=round(($Htotal_gradepoints_earned / $Htotal_credits_earned), 3);//WithHonours CGPA
                }
              }


            if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 ) //calculate cgpa for  particular semesters
            {
                if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                  $Hgpa_gradepoints_earned    = $gpa_gradepoints_earned + $Hgradepoints_earned;
                  $Hgpa_credits_earned        = $gpa_credits_earned     + $Hcredits_earned;
                  $Hgpa_credits_registered    = $gpa_credits_registered + $Hcredits_earned;

              }
                 //echo $gpa_credits_registered.' '. $gpa_credits_earned .' '. $gpa_gradepoints_earned.'</br>';

                 $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);
                   if($Hcredits_registered <= 19 && $Hcredits_registered >=18 && $Hcredits_earned <=19 && $Hcredits_earned >= 18){
                     $Hgpa=round(($Hgpa_gradepoints_earned / $Hgpa_credits_registered),3);
                 }


            }


       }else{

         if ($admission_mode =='regular' || $admission_mode =='lateral') {
         } else {
             $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
             $cgpa_credits_earned     =$cgpa_credits_earned + $transfer_credits;
             $cgpa_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;
         }

                     if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                     {
                        $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);
                    }

                  if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                  {
                       $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);


                  }

         }
      }else if($program==7001){
          if($sem==10){


                if ($admission_mode =='regular' || $admission_mode =='lateral') {
                    $total_credits_earned     =$cgpa_credits_earned ;
                    $total_gradepoints_earned =$cgpa_gradepoints_earned;
                } else {

                    $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                    $total_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                    $total_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

                }

                if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                    $credits_required   =$credits_lateral;
                } else {
                    $credits_required   =$credits_regular;
                }


                  if ($credits_required<=$total_credits_earned) {
                    if ($admission_mode=='regular' || $admission_mode=='lateral') {

                            $cgpa=round(($total_gradepoints_earned / $credits_required), 3);//this is valid to calculate cgpa at the end of 8th sem

                    }else{
                            $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);

                    }

                  }else{
                      $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                    }
                  if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                  {
                       $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);


                  }


           }else{

             if ($admission_mode =='regular' || $admission_mode =='lateral') {
             } else {
                 $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                 $cgpa_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                 $cgpa_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;
             }
                   if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                   {
                        $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

                  }
                if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                {
                     $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);


                }

        }
      }else{ // All PG Courses

                if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                {
                     $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

               }

              //echo  $gpa_credits_registered .' '. $gpa_credits_earned .' '.$gpa_gradepoints_earned ;
             if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
             {
                  $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);



             }


        }

        $this->session->set_userdata('gpa_'.$sem,$gpa);
        $this->session->set_userdata('credits_registered_'.$sem,$gpa_credits_registered);
        $this->session->set_userdata('credits_earned_'.$sem,$gpa_credits_earned);

   $sno=1;
   $table='';

   $wh=$this->GM->withheld($register_no,$cycle);
   $witheld_status=$wh['wh_status'];
   $wh_cat=$wh['wh_cat'];
   $wh_cat2=$wh['wh_msg'];

        $this->db->select("b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result");
        $this->db->from('subject  a');
        $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
           $this->db->join('marks d','c.dummyno=d.dummyno');
        $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date'=>  $cycle));
      //  $this->db->where($column. ' is not NULL');
        $this->db->order_by('b.semester desc,a.subject_code asc');
        $query13=$this->db->get();
       // print_r($this->db->last_query());
        //exit();
        if($query13->num_rows() >0){
          foreach($query13->result() as $row13){
          //  if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002 || $program==7001){

		      //   	if($row13->semester==1 ||  $row13->semester==2){ continue;}
		      //  }
			$semester     =$row13->semester;
            $subname      =$row13->subject_name;
            $subcode      =$row13->subject_code;
            $grade       =$row13->grade;
            $credits     =$row13->credits;
            $result      =$row13->result;
            if($regulation >=2021){
              if($grade=='RA'){
                $grade='U';
              }
            }

            if($witheld_status==1){
             $td='<td  data-label="Grade" style="font-weight:bold;">'.$wh_cat.'</td>';
            }else{
              $td='<td  data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
            }
            $table .='<tr>';
            $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
            $table .='<td data-label="Sem">'.$semester.'</td>';
            $table .='<td  data-label="Subcode">'.$subcode.'</td>';
            $table .='<td  data-label="Subname">'.$subname.'</td>';
            // $table .='<td>'.$credit.'</td>';
            $table .=$td;
            $table .='</tr>';

        }
      }
        if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
        if($sem==8){
          $this->db->select('distinct(b.replacement) as subcode');
          $this->db->from('student a');
          $this->db->join('electives b','a.register_no=b.register_no');
          $this->db->join('subject c','b.replacement=c.subject_code');
          $this->db->where(array('a.register_no'=>$register_no));
          $this->db->order_by('b.replacement');
          $query3=$this->db->get();
          if($query3->num_rows() >0){
            foreach ($query3->result() as $row17) {
                $replace_subcode=$row17->subcode;
                 $this->db->select("sum(a.credits)  as credits_earned, sum(d.gradepoint * a.credits) as gradepoints_earned,d.grade,b.semester,a.subject_code,a.subject_name,a.credits");
                 $this->db->from('subject a');
                 $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
                 $this->db->join('mapping c','b.registration_id=c.registration_id');
                 $this->db->join('marks d','c.dummyno=d.dummyno');
                 $this->db->where(array('b.register_no' =>$register_no,'b.subject_code'=>$replace_subcode,'c.exam_registration_date <='=>  $cycle,'d.gradepoint >=' =>5));
                 $this->db->where_not_in('d.grade',array('RA','W','SA','AB'));
                 $query18=$this->db->get();
                 if($query18->num_rows() >0){

                   $row18=$query18->row();
                   $elective_subname      =$row18->subject_name;
                   $elective_subcode      =$row18->subject_code;
                   $elective_grade        =$row18->grade;
                   $elective_credits      =$row18->credits;
                   if($regulation >=2021){
                     if($grade=='RA'){
                       $elective_grade='U';
                     }
                   }
                   if($witheld_status==1){
                    $td='<td  data-label="Grade" style="font-weight:bold;">'.$wh_cat.'</td>';
                   }else{
                     $td='<td  data-label="Grade" style="font-weight:bold;">'.$elective_grade.'</td>';
                   }
                   $table .='<tr>';
                   $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                   $table .='<td  data-label="Sem">8</td>';
                   $table .='<td  data-label="Subcode">'.$elective_subcode.'</td>';
                   $table .='<td  data-label="Subname" style="text-align:left">'.$elective_subname.'</td>';
                   // $table .='<td>'.$elective_credits .'</td>';
                   $table .=$td;
                   $table .='</tr>';
               }
             }
          }
          }
          }
          if($program==7001){
             if($sem==10){
               $this->db->select('distinct(b.replacement) as subcode');
               $this->db->from('student a');
               $this->db->join('electives b','a.register_no=b.register_no');
               $this->db->join('subject c','b.replacement=c.subject_code');
               $this->db->where(array('b.register_no'=>$register_no));
               $this->db->order_by('b.replacement');
               $query3=$this->db->get();
               if($query3->num_rows() >0){
                 foreach ($query3->result() as $row17) {
                     $replace_subcode=$row17->subcode;
                      $this->db->select("sum(a.credits)  as credits_earned, sum(d.gradepoint * a.credits) as gradepoints_earned,d.grade,b.semester,a.subject_code,a.subject_name,a.credits");
                      $this->db->from('subject a');
                      $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
                      $this->db->join('mapping c','b.registration_id=c.registration_id');
                      $this->db->join('marks d','c.dummyno=d.dummyno');
                      $this->db->where(array('b.subject_code'=>$replace_subcode,'b.register_no' =>$register_no,'c.exam_registration_date <='=>  $cycle,'d.gradepoint >=' =>5));
                      $this->db->where_not_in('d.grade',array('RA','W','SA','AB'));
                      $query18=$this->db->get();
                      if($query18->num_rows() >0){

                        $row18=$query18->row();
                        $elective_subname      =$row18->subject_name;
                        $elective_subcode      =$row18->subject_code;
                        $elective_grade        =$row18->grade;
                        $elective_credits      =$row18->credits;
                        if($regulation >=2021){
                          if($grade=='RA'){
                            $elective_grade='U';
                          }
                        }
                        if($witheld_status==1){
                         $td='<td  data-label="Grade" style="font-weight:bold;">'.$wh_cat.'</td>';
                        }else{
                          $td='<td  data-label="Grade" style="font-weight:bold;">'.$elective_grade.'</td>';
                        }
                        $table .='<tr>';
                        $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                        $table .='<td  data-label="Sem">10</td>';
                        $table .='<td  data-label="Subcode">'.$elective_subcode.'</td>';
                        $table .='<td  data-label="Subname" style="text-align:left">'.$elective_subname.'</td>';
                        // $table .='<td>'.$elective_credits .'</td>';
                         $table .=$td;
                        $table .='</tr>';
                    }
                  }
               }
               }
            }
			if($program==8001){
             if($sem==4){
               $this->db->select('distinct(b.replacement) as subcode');
               $this->db->from('student a');
               $this->db->join('electives b','a.register_no=b.register_no');
               $this->db->join('subject c','b.replacement=c.subject_code');
               $this->db->where(array('b.register_no'=>$register_no));
               $this->db->order_by('b.replacement');
               $query3=$this->db->get();
               if($query3->num_rows() >0){
                 foreach ($query3->result() as $row17) {
                     $replace_subcode=$row17->subcode;
                      $this->db->select("sum(a.credits)  as credits_earned, sum(d.gradepoint * a.credits) as gradepoints_earned,d.grade,b.semester,a.subject_code,a.subject_name,a.credits");
                      $this->db->from('subject a');
                      $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
                      $this->db->join('mapping c','b.registration_id=c.registration_id');
                      $this->db->join('marks d','c.dummyno=d.dummyno');
                      $this->db->where(array('b.subject_code'=>$replace_subcode,'b.register_no' =>$register_no,'c.exam_registration_date <='=>  $cycle,'d.gradepoint >=' =>5));
                      $this->db->where_not_in('d.grade',array('RA','W','SA','AB'));
                      $query18=$this->db->get();
                      if($query18->num_rows() >0){

                        $row18=$query18->row();
                        $elective_subname      =$row18->subject_name;
                        $elective_subcode      =$row18->subject_code;
                        $elective_grade        =$row18->grade;
                        $elective_credits      =$row18->credits;
                        if($regulation >=2021){
                          if($grade=='RA'){
                            $elective_grade='U';
                          }
                        }
                        if($witheld_status==1){
                         $td='<td  data-label="Grade" style="font-weight:bold;">'.$wh_cat.'</td>';
                        }else{
                          $td='<td  data-label="Grade" style="font-weight:bold;">'.$elective_grade.'</td>';
                        }
                        $table .='<tr>';
                        $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                        $table .='<td  data-label="Sem">4</td>';
                        $table .='<td  data-label="Subcode">'.$elective_subcode.'</td>';
                        $table .='<td  data-label="Subname" style="text-align:left">'.$elective_subname.'</td>';
                        // $table .='<td>'.$elective_credits .'</td>';
                         $table .=$td;
                        $table .='</tr>';
                    }
                  }
               }
               }
            }

              if($witheld_status==1){
                $table.='<tr  style="font-weight:1000;color:red;">';
                $table.='<td scope="row" colspan="5">'.$wh_cat2.'</td>';
                $table.='</tr>';
                $table.='<tr  style="font-weight:1000;">';
                $table.='<td scope="row" colspan="4">GPA </td>';
                $table.='<td  data-label="GPA"  colspan="1">-</td>';
                $table.='</tr>';
                $table.='<tr  style="font-weight:1000;">';
                $table.='<td  scope="row" colspan="4">CGPA</td>';
                $table.='<td   data-label="CGPA"  colspan="1">-</td>';
                $table.='</tr>';

              }else{

                if($honours==1){
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td scope="row" colspan="4">GPA with Honours Courses</td>';
                  $table.='<td  data-label="GPA"  colspan="1">'.$Hgpa.'</td>';
                  $table.='</tr>';
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td  scope="row" colspan="4">CGPA with Honours Courses</td>';
                  $table.='<td   data-label="CGPA"  colspan="1">'.$Hcgpa.'</td>';
                  $table.='</tr>';

                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td scope="row" colspan="4">GPA without Honours Courses</td>';
                  $table.='<td  data-label="GPA"  colspan="1">'.$gpa.'</td>';
                  $table.='</tr>';
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td  scope="row" colspan="4">CGPA without Honours Courses</td>';
                  $table.='<td   data-label="CGPA"  colspan="1">'.$cgpa.'</td>';
                  $table.='</tr>';
                }elseif($minors==1){
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td scope="row" colspan="4">GPA with Minors Courses</td>';
                  $table.='<td  data-label="GPA"  colspan="1">'.$Hgpa.'</td>';
                  $table.='</tr>';
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td  scope="row" colspan="4">CGPA with Minors Courses</td>';
                  $table.='<td   data-label="CGPA"  colspan="1">'.$Hcgpa.'</td>';
                  $table.='</tr>';

                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td scope="row" colspan="4">GPA without Minors Courses</td>';
                  $table.='<td  data-label="GPA"  colspan="1">'.$gpa.'</td>';
                  $table.='</tr>';
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td  scope="row" colspan="4">CGPA without Minors Courses</td>';
                  $table.='<td   data-label="CGPA"  colspan="1">'.$cgpa.'</td>';
                  $table.='</tr>';
                }else{
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td scope="row" colspan="4">GPA </td>';
                  $table.='<td  data-label="GPA"  colspan="1">'.$gpa.'</td>';
                  $table.='</tr>';
                  $table.='<tr  style="font-weight:1000;">';
                  $table.='<td  scope="row" colspan="4">CGPA</td>';
                  $table.='<td   data-label="CGPA"  colspan="1">'.$cgpa.'</td>';
                  $table.='</tr>';
                }
              }

               if(!$this->session->userdata('is_parent')){
              $table.='<tr scope="row" data-label="Download"  style="font-weight:600;border:0px !important">';

               $table.='<td colspan="5">  <a  href='.base_url('Student/endsem_results_pdf/'. $this->AU->encode($register_no).'/'. $this->AU->encode($cycle).'').' class="btn btn-block btn-sm btn-success" data-toggle="tooltip" data-placement="right" data-title="Download">Download Result</a>'.'</td>';

            $table.='</tr>';
             }

       return array('result'=>true,'msg'=>$table,'wh'=>$witheld_status,'cycle'=>$session);
       exit();
}
public function get_esem_result2($regno,$session){
        $data=array('register_no'=>$regno,'cycle'=>$session);
        $this->db->select('*');
        $this->db->where($data);
        $this->db->order_by('semester desc,subject_code asc');
        $query=$this->db->get('processed_grades');
        $gpa=$gpa='-';
      if($query->num_rows() >0){
        $krow=$query->row();
        $gpa=$krow->gpa;
        $cgpa=$krow->cgpa;
         $sno=1;
         $table='';
        foreach ($query->result() as $row) {
                $semester     =$row->semester;
                $subcode      =$row->subject_code;
                $credit       =$row->credits;
                $grade       =$row->grade;
                $subname     =$row->subject_name;
                $table .='<tr>';
                $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                $table .='<td data-label="Sem">'.$semester.'</td>';
                $table .='<td  data-label="Subcode">'.$subcode.'</td>';
                $table .='<td  data-label="Subname">'.$subname.'</td>';
                // $table .='<td>'.$credit.'</td>';
                $table .='<td  data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
                $table .='</tr>';

                 }
                 $table.='<tr  style="font-weight:1000;">';
                 $table.='<td scope="row" colspan="4">GPA </td>';
                 $table.='<td  data-label="GPA"  colspan="1">'.$gpa.'</td>';
                 $table.='</tr>';
                 $table.='<tr  style="font-weight:1000;">';
                 $table.='<td  scope="row" colspan="4">CGPA</td>';
                 $table.='<td   data-label="CGPA"  colspan="1">'.$cgpa.'</td>';
                 $table.='</tr>';
                 $table.='<tr scope="row" data-label="Download"  style="font-weight:600;border:0px !important">';
                 $table.='<td colspan="5">  <a  href='.base_url('Student/endsem_results_pdf/'.$this->AU->encode($regno).'/'.$this->AU->encode($session).'').'class="btn btn-block btn-sm btn-success" data-toggle="tooltip" data-placement="right" data-title="Download">Download Result</a>'.'</td>';
                 $table.='</tr>';

             return array('result'=>true,'msg'=>$table);
             }else{
               return array('result'=>false,'msg'=>'Result not found in this session');
             }

}
public function revaluation_result($regno,$cycle){

        $session=$this->GM->cycle_name($cycle);
      $data=array('a.register_no'=>$regno,'b.cycle'=>$cycle,'a.status'=>'active');

      $this->db->select('b.subject_code,b.semester,b.result');
      $this->db->from('student a');
      $this->db->join('revaluation_results b','a.register_no=b.register_no');
  //  $this->db->join('subject c','b.subject_code=c.subject_code');
      $this->db->where($data);
      $this->db->order_by('b.semester desc,b.subject_code asc');
      $query=$this->db->get();
    if($query->num_rows() >0){
       $sno=1;
       $table='';
      foreach ($query->result() as $row) {
              $semester     =$row->semester;
              $subcode      =$row->subject_code;
              $grade       =$row->result;
              $subject=$this->GM->get_subject_info($subcode);

              $table .='<tr>';
              $table .='<td scope="row" data-label="S.No. ">'.$sno++.'</td>';
              $table .='<td data-label="Sem ">'.$semester.'</td>';
              $table .='<td  data-label="Subcode ">'.$subcode.'</td>';
              $table .='<td  data-label="Subname ">'.$subject['subname'].'</td>';
              // $table .='<td>'.$credit.'</td>';
              $table .='<td  data-label="Grade " style="font-weight:bold;">'.$grade.'</td>';
              $table .='</tr>';
               }

           return array('result'=>true,'msg'=>$table);
           }else{
             return array('result'=>false,'msg'=>'Result not found in this session','cycle'=>$cycle);
           }

}
public function get_session($regno){
  $option='<option>Select Session</option>';
  $this->db->select('distinct(b.exam_registration_date)');
  $this->db->from('student_course_registration a');
  $this->db->join('mapping b','a.registration_id=b.registration_id');
  $this->db->where('register_no',$regno);
  $this->db->order_by('b.exam_registration_date desc');
  $query=$this->db->get();
  if($query->num_rows() >0){
    foreach ($query->result() as $row) {
      $option.='<option value='.$row->exam_registration_date.' style="font-weight:600">'.date("F Y",strtotime($row->exam_registration_date)).'</option>';
    }
  }
  return $option;
}

public function get_session_parent($regno){
  $option='<option>Select Sem</option>';
  $this->db->select('distinct(a.registration_date),semester');
  $this->db->from('student_course_registration a');
  $this->db->join('mapping b','a.registration_id=b.registration_id');
  $this->db->where('register_no',$regno);
  $this->db->order_by('b.exam_registration_date desc');
  $query=$this->db->get();
  if($query->num_rows() >0){
    foreach ($query->result() as $row) {
      $option.='<option value='.$row->registration_date.' style="font-weight:600">Sem '.$row->semester.' ('.date("F Y",strtotime($row->registration_date)).')'.'</option>';
    }
  }
  return $option;
}
public function get_rank($regno,$sem,$exam_registration_date){
  $this->db->select("program,year_of_joining as batch,admission_mode,cum_cr_trans_readmit,cum_cr_trans_readmit_total,cgpa_nume_trans_readmit,regulation");
  $this->db->where('register_no',$regno);
  $this->db->where_in('admission_mode',array('regular','Lateral','readmitted_regular_break','readmitted_lateral_break'));
  $sql=$this->db->get('student');
  if($sql->num_rows() >0){
  $sqlrow=$sql->row();
  $admission_mode         =strtolower($sqlrow->admission_mode);
  $transfer_credits       =$sqlrow->cum_cr_trans_readmit;
  $transfer_gradepoints   =$sqlrow->cgpa_nume_trans_readmit;
  $total_transfer_credits =$sqlrow->cum_cr_trans_readmit_total;
  $regulation             =$sqlrow->regulation;
  $program                =$sqlrow->program;
  $batch                  =$sqlrow->batch;
}else{
  return '-';
}

    $this->db->select('degree,credits_reqd_regular,credits_reqd_lateral');
    $this->db->where(array('program_id'=>$program,'regulation'=>$regulation));
    $sql2=$this->db->get('program');
    if($sql2->num_rows() >0){
    $getrow=$sql2->row();
    $degree=$getrow->degree;
    if($program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
          if($batch == 2021){
            $credits_regular=$getrow->credits_reqd_regular - 2;
          }else{
            $credits_regular=$getrow->credits_reqd_regular;

          }
          $credits_lateral=$getrow->credits_reqd_lateral;

        }else{
          $credits_regular=$getrow->credits_reqd_regular;
          $credits_lateral=$getrow->credits_reqd_lateral;
        }
    }

$cgparesult=array();
 $d=array();
$rankarr=array();
 $sumraCount=array();

  $this->db->select('distinct(a.register_no)');
  $this->db->from('student a');
  $this->db->join('student_course_registration b','a.register_no=b.register_no');
  $this->db->where(array('a.program'=>$program,'a.year_of_joining'=>$batch,'a.status'=>'active'));
  $this->db->where_in('admission_mode',array('regular','Lateral','readmitted_lateral_break','readmitted_lateral_break'));
  $query2=$this->db->get();
  if($query2->num_rows() >0){
    foreach($query2->result() as $row2){
         $sumgradepoints=0;
         $sumcredits=0;
         $notexist=FALSE;
         $register_no=$row2->register_no;
         $cgpa_credits_earned=0;
         $cgpa_credits_registered=0;
         $cgpa_gradepoints_earned=0;;
         $total_credits_earned=0;
         $total_gradepoints_earned=0;
         $raCount=0;
         $cgpa=0;


         $cgpa_credits_registered=$this->GM->get_registered_credits($register_no,$sem);

         if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
         if($sem==8){

               $elect=$this->GM->get_elective_credits($register_no,$exam_registration_date);
               //var_dump($elect);
               $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
               $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
               $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];
          }
         }
         if($program==7001){
         if($sem==10){

             $elect=$this->GM->get_elective_credits($register_no,$exam_registration_date);
               $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
               $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
               $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];

          }
         }
                 $overalRA=$this->GM->get_arrear_history($register_no,$sem,$exam_registration_date);
                 $isRA=$overalRA['isRA'];
                 $raCount=$overalRA['history_of_arrears'];

                 $getcgpa=$this->GM->get_CGPA($register_no,$sem,$exam_registration_date);

                 $cgpa_credits_earned=$cgpa_credits_earned+$getcgpa['credits_earned'];
                 $cgpa_gradepoints_earned=$cgpa_gradepoints_earned+$getcgpa['gradepoints_earned'];

                  if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
                  if($sem==8){

                      if ($admission_mode =='regular' || $admission_mode =='lateral') {
                          $total_credits_earned     =$cgpa_credits_earned ;
                          $total_gradepoints_earned =$cgpa_gradepoints_earned;
                      } else {

                          $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                          $total_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                          $total_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

                      }

                      if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                          $credits_required   =$credits_lateral;
                      } else {
                          $credits_required   =$credits_regular;
                      }


                        if ($credits_required<=$total_credits_earned) { //calculate cgpa upto particular semesters
                          if ($admission_mode=='regular' || $admission_mode=='lateral') {

                                  $cgpa=round(($total_gradepoints_earned / $credits_required), 3);//this is valid to calculate cgpa at the end of 8th sem

                          }else{
                                  $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);

                          }

                        }else{
                            $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                          }



                   }else{
                                 if ($admission_mode =='regular' || $admission_mode =='lateral') {

                                 } else {

                                     $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                                     $cgpa_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                                     $cgpa_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

                                 }


                                 if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                                 {
                                      $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

                                }

                     }
                  }else if($program==7001){
                      if($sem==10){


                            if ($admission_mode =='regular' || $admission_mode =='lateral') {
                                $total_credits_earned     =$cgpa_credits_earned ;
                                $total_gradepoints_earned =$cgpa_gradepoints_earned;
                            } else {

                                $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                                $total_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                                $total_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

                            }

                            if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                                $credits_required   =$credits_lateral;
                            } else {
                                $credits_required   =$credits_regular;
                            }


                              if ($credits_required<=$total_credits_earned) {
                                if ($admission_mode=='regular' || $admission_mode=='lateral') {

                                        $cgpa=round(($total_gradepoints_earned / $credits_required), 3);//this is valid to calculate cgpa at the end of 8th sem

                                }else{
                                        $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);

                                }

                              }else{
                                  $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                                }

                       }else{
                                 if ($admission_mode =='regular' || $admission_mode =='lateral') {

                                 } else {

                                     $cgpa_credits_registered =$cgpa_credits_registered + $transfer_credits ;
                                     $cgpa_credits_earned     =$cgpa_credits_earned + $transfer_credits;
                                     $cgpa_gradepoints_earned =$cgpa_gradepoints_earned+ $transfer_gradepoints;

                                 }
                               if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                               {
                                    $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

                              }


                    }
                  }else{ // All PG Courses
                    if ($admission_mode =='lateral' || $admission_mode=='readmitted_lateral_lack' || $admission_mode=='readmitted_lateral_break') {
                        $credits_required   =$credits_lateral;
                    } else {
                        $credits_required   =$credits_regular;
                    }
                    if($sem==4){
                           $cgpa=round(($total_gradepoints_earned / $credits_required), 3);
                    }else{

                      if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                      {
                           $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);

                     }

                    }

                    }

         $sumraCount[$register_no]=$raCount;
         if($sumraCount[$register_no] ==0){
            $cgparesult[$register_no]['cgpa']=$cgpa;
         }
    }
                          arsort($cgparesult);
                            $n=1;
                            foreach ($cgparesult as $key => $val) {
                              if(in_array($val['cgpa'],$d))
                              {
                                $rank--;
                                $n++;
                              }else{
                                array_push($d,$val['cgpa']);
                                $rank=$n;
                                $n++;
                              }
                               $rankarr[$key]['rank']=$rank++;
                            }
                            //var_dump($rankarr);
    if($sumraCount[$regno] ==0){
    return $rankarr[$regno]['rank'];
  }else{
    return '-';
  }
  }else{
    return '-';
  }
}
public function get_cat($regno,$cycle){
  $option='<option> Select CAT </option>';
  $this->db->select("year_of_joining,regulation");
  $this->db->where('register_no',$regno);
  $sql=$this->db->get('student');
  if($sql->num_rows() >0){
    $sqlrow=$sql->row();
    $regulation=$sqlrow->regulation;
  }
  $catarr=array();

                                if($regulation ==2018){
                                     $tab1='internal_marks_R2018';
                                     $tab2='internal_marks_general';
                                }else if($regulation >= 2021 && $regulation <= 2023){
                                         $tab1='internal_marks_R2021';
                                         $tab2='internal_marks_general';

                                }else if($regulation == 2024){
                                     if($cycle >= '2025-11-01'){
                                          $tab1='internal_marks_R2025';
                                         $tab2='internal_marks_general';
                                    }else{
                                            $tab1='internal_marks_R2021';
                                         $tab2='internal_marks_general';
                                    }
                                }else if($regulation == 2025){
                                       $tab1='internal_marks_R2025';
                                         $tab2='internal_marks_general';
                                }
  $this->db->select('distinct(cat)');
  $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
  $query1=$this->db->get($tab1)->result();
  $this->db->select('distinct(cat)');
  $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
  $query2=$this->db->get($tab2)->result();
  $this->db->select('distinct(cat)');
  $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
  $query3=$this->db->get('internal_marks_eg')->result();
  $q1 = array_merge($query1, $query2);
  $query=array_merge($q1, $query3);
  //var_dump($query);
    foreach ($query as $row) {
      if(in_array($row->cat,$catarr)){
      }else{
        array_push($catarr,$row->cat);
        if($regulation==2018){
          if($row->cat==1 || $row->cat==2 || $row->cat==3){
              $option.='<option value='.$row->cat.' style="font-weight:600">'.'CAT '.$row->cat.'</option>';
          }
        }else{
          if($row->cat==1 || $row->cat==2){
              $option.='<option value='.$row->cat.' style="font-weight:600">'.'CAT '.$row->cat.'</option>';
          }
        }

      }
  }
  return $option;
}
public function get_cat_marks($cycle,$regno,$cat){
    $session=$this->GM->cycle_name($cycle);
  $table='<table class="table table-condensed table-bordered table-responsive table-hover">
      <thead>
      <tr>
        <th class="col-sm-1">S.No.</th>
        <th class="col-sm-2">Course Code</th>
        <th class="col-sm-6">Course Name</th>
        <th class="col-sm-2">Marks(100)</th>
        <th class="col-sm-1">Att%</th>
      </tr>
    </thead>
     <tbody>';
     $sno=1;
     $this->db->select("distinct(a.subject_code),a.type");
    $this->db->from('subject a');
    $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
    $this->db->where(array('b.register_no' =>$regno,'b.registration_date' =>$cycle));
    $this->db->where_not_in('a.type',array('online course','ncc','vac'));
    $this->db->order_by('b.subject_code asc');
    $sql=$this->db->get();
  //print_r($this->db->last_query());
  $stud=$this->GM->get_student_info($regno);
  $regulation=$stud['regulation'];
     if($sql->num_rows() >0){
       foreach ($sql->result() as $r) {
        // echo $r->subject_code.'</br>';
          $type=$r->type;
          $subcode=$r->subject_code;
           if($type=='theory'){


             if($subcode=='UGE1177' || $subcode=='UGE2177' || $subcode=='UGE3176'){
               $tab1='internal_marks_eg c';
               $tab2='attendance_eg';
             }else{

                              if($regulation ==2018){
                                     $tab1='internal_marks_R2018 c';
                                      $tab2='attendance_r2018';
                                }else if($regulation >= 2021 && $regulation <= 2023){
                                      $tab1='internal_marks_R2021 c';
                                       $tab2='attendance_r2021';

                                }else if($regulation == 2024){
                                     if($cycle >= '2025-11-01'){
                                          $tab1='internal_marks_R2025 c';
                                       $tab2='attendance_r2025';
                                    }else{
                                           $tab1='internal_marks_R2021 c';
                                       $tab2='attendance_r2021';
                                    }
                                }else if($regulation == 2025){
                                       $tab1='internal_marks_R2025 c';
                                       $tab2='attendance_r2025';
                                }

             }
           }else{
             $tab1='internal_marks_general c';
             $tab2='attendance_general';
           }
          $this->db->select('a.markid,a.subcode,b.subject_name,c.gtotal,c.gtotalto100,c.attendance');
          $this->db->from('sublink a');
          $this->db->join('subject b','b.subject_code=a.subcode');
          $this->db->join($tab1,'c.markid=a.markid');
          $this->db->join('student_course_registration d','c.register_no=d.register_no');
          $this->db->where(array('b.subject_code'=>$subcode,'c.register_no'=>$regno,'c.cycle'=>$cycle,'c.cat'=>$cat));
          $query=$this->db->get();
          if($query->num_rows() >0){
            $row=$query->row();
                        $this->db->select('att');
                        $this->db->where(array('markid'=>$row->markid,'cycle'=>$cycle,'cat'=>$cat));
                        $query4=$this->db->get($tab2);
                        if($query4->num_rows() ==1){
                        $row4=$query4->row();
                        $att=round(($row->attendance /$row4->att) *100);
                        }

                        if(is_numeric($row->gtotal)){
                          $marks=round($row->gtotalto100);
                        }else{
                          $marks=$row->gtotal;
                        }
                        $table.='<tr>';
                        $table.='<td>'.$sno++.'</td>';
                        $table.='<td>'.$row->subcode.'</td>';
                        $table.='<td style="text-align:left;">'.$row->subject_name.'</td>';
                        $table.='<td>'.$marks.'</td>';
                        $table.='<td>'.$att.'</td>';
                        $table.='</tr>';
          }else{
              $subject=$this->GM->get_subject_info($subcode);
            $table.='<tr>';
            $table.='<td>'.$sno++.'</td>';
            $table.='<td>'.$subcode.'</td>';
            $table.='<td style="text-align:left;">'.$subject['subname'].'</td>';
            $table.='<td>-</td>';
            $table.='<td>-</td>';
            $table.='</tr>';
          }
       }
     }
   $table .='</tbody>';
   $table .='</table>';
   return array('result'=>true, 'msg'=>$table,'cycle'=>$session);
}
public function confirm_photo($regno){
  $this->db->select("*");
  $this->db->where("register_no",$regno);
  $query=$this->db->get('upload_photos');
 if($query->num_rows() ==1){
   $this->db->set(array('status'=>0,'time'=>date("d-m-Y h:i:sa")));
   $this->db->where(array('register_no'=>$regno));
   $this->db->update('upload_photos');
 }else{
   $this->db->insert('upload_photos',array("register_no"=>$regno,'status'=>0,'time'=>date("d-m-Y h:i:sa")));
 }
}
public function update_confirm_photo($regno){
//  echo $regno;
  $this->db->set(array('status'=>1,'time'=>date("d-m-Y h:i:sa")));
  $this->db->where(array('register_no'=>$regno));
  $this->db->update('upload_photos');
  return array('result'=>true, 'msg'=>"Photo Confirmed!");
}

public function update_confirm_gradesheet($regno){
//  echo $regno;
$this->db->select("*");
$this->db->where("register_no",$regno);
$query=$this->db->get('confirm_gradesheet');
if($query->num_rows() ==1){
 $this->db->set(array('status'=>1,'time'=>date("d-m-Y h:i:sa")));
 $this->db->where(array('register_no'=>$regno));
 $this->db->update('confirm_gradesheet');
}else{
 $this->db->insert('confirm_gradesheet',array("register_no"=>$regno,'status'=>1,'time'=>date("d-m-Y h:i:sa")));
}
  //return array('result'=>true, 'msg'=>"Photo Confirmed!");
}
public function is_gradesheet_confirmed($regno){
  $this->db->select('status');
  $this->db->where(array('register_no'=>$regno,'status'=>1));
  $query=$this->db->get('confirm_gradesheet');
  if($query->num_rows() ==1){
    return array("status"=>1);
  }else {
       return array("status"=>0);
  }
}
 public function is_photo_confirmed($regno){
   $this->db->select('status');
   $this->db->where(array('register_no'=>$regno,'status'=>1));
   $query=$this->db->get('upload_photos');
   if($query->num_rows() ==1){
     return array("status"=>1);
   }else {
        return array("status"=>0);
   }
 }
 public function get_exam_seatings($regno,$cycle){
  $session=$this->GM->cycle_name($cycle);

   $this->db->select('distinct(c.subject_code),c.exam_date,c.session,a.block_name,a.room_name,c.seat_no');
   $this->db->from('blocks a');
   $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
   $this->db->join('seatings c','b.block_id=c.block_id and b.room_id=c.room_id');
   $this->db->where(array('c.register_no'=>$regno,'c.cycle'=>$cycle,'b.status'=>1));
   $this->db->order_by('c.exam_date asc,c.session desc');
   $query=$this->db->get();
   $table='';
      $sno=1;
   if($query->num_rows() >0){
     foreach ($query->result() as $row) {
       $table.='<tr>';
        $table.='<td data-label="S.No.:">'.$sno++.'</td>';
        $subject=$this->GM->get_subject_info($row->subject_code);
       $table.='<td data-label="Subject:">'.$row->subject_code.' - '.$subject['subname'].'</td>';
        $table.='<td data-label="Date & Session:">'.date("d-m-Y",strtotime($row->exam_date)).' ['.$row->session.'] '.'</td>';
        $table.='<td data-label="Block Name:" style="text-align:left">'.$row->block_name.'</td>';
	    $table.='<td data-label="Room:" style="text-align:left">'.$row->room_name.'</td>';
	    $table.='<td data-label="Seat Number:" style="text-align:left">'.$row->seat_no.'</td>';
       $table.='</tr>';
     }
     $result=true;
   }else{

     $this->db->select('distinct(a.subject_code)');
     $this->db->from('student_course_registration a');
     $this->db->join('mapping b','a.registration_id=b.registration_id');
     $this->db->join('subject c','c.subject_code=a.subject_code');
     $this->db->where(array('a.register_no'=>$regno,'b.exam_registration_date'=>$cycle));
     $this->db->where_not_in('c.type', array('ncc','online course','vac','lab','project'));
     $query2=$this->db->get();
     //print_r($this->db->last_query());
     $table='';
        $sno=1;
        $tarray=array();
     if($query2->num_rows() >0){

        foreach ($query2->result() as $row2) {
           $subject=$this->GM->get_subject_info($row2->subject_code);
           if($subject['subcat'] !='tcpl50'){
             $this->db->select('*');
             $this->db->where(array('subject_code'=>$row2->subject_code,'cycle'=>$cycle));
             $sql=$this->db->get('exam_timetable');
             if($sql->num_rows() ==1){
               $srow=$sql->row();
               //$tmp = array('subcode'=>$row2->subject_code,"date"=>$srow->exam_date, "session"=>$srow->session);
               $tmp = array('subcode'=>$row2->subject_code,"date"=>'', "session"=>'');
                $tarray[]=$tmp;
             }

           }

        }
        if(count($tarray) >0){
          $sort = array();
          foreach($tarray as $k=>$v) {
              $sort['date'][$k] = $v['date'];
              $sort['session'][$k] = $v['session'];
              $sort['subcode'][$k] = $v['subcode'];
          }
  # sort by event_type desc and then title asc
        array_multisort($sort['date'], SORT_ASC, $sort['session'], SORT_DESC,$tarray);
         foreach ($tarray as $key =>$row2) {
           $subject=$this->GM->get_subject_info($row2['subcode']);
             $table.='<tr>';
           $table.='<td data-label="S.No.:">'.$sno++.'</td>';
           $table.='<td style="text-align:left" data-label="Subject:">'.$row2['subcode'].' - '.$subject['subname'].'</td>';
           if($row2['date']=='' || $row2['date']==NULL){
             $table.='<td data-label="Date & Session:">-</td>';
           }else{
             $table.='<td style="text-align:left" data-label="Date & Session:">'.date("d-m-Y",strtotime($row2['date'])).' ['.$row2['session'].'] '.'</td>';
           }
           $table.='<td data-label="Block Name:" style="text-align:left">-</td>';
           $table.='<td data-label="Room:" style="text-align:left">-</td>';
           $table.='<td data-label="Seat Number:" style="text-align:left">-</td>';
           $table.='</tr>';
         }
        $result=true;
        }else{
          $result=false;
        }

     }else{
       $result=false;
     }
   }
   return array('result'=> $result, 'msg'=>$table,'cycle'=>$session);
 }

 public function final_internal_marks($regno,$cycle)
 {
     $session=$this->GM->cycle_name($cycle);
     $this->db->select('register_no,name,digital_id,emailid,regulation');
     $this->db->from('student');
     $this->db->where('register_no',$regno);
     $this->db->order_by('register_no');
     $query=$this->db->get();
     if($query->num_rows() >0){

       foreach ($query->result() as $row) {
         $table=$message='';
           $sno=1;
         $register_no   =$row->register_no;
         $name          =$row->name;
         $digital_id    = $row->digital_id;
         $regulation    = $row->regulation;
         $email         =$row->emailid;
         $table='<table class="table table-condensed table-bordered table-responsive table-hover">';

                  if($regulation==2018){
                    $table .= '<thead><tr style="background: #ffebee;">';
                    $table .= '<th>S.No.</th>';
                    $table .= '<th>Course Code</th>';
                    $table .= '<th>Course Name</th>';
                    $table .= '<th>CAT 1</th>';
                    $table .= '<th>CAT 2</th>';
                    $table .= '<th>CAT 3</th>';
                    $table .= '<th>SAT</th>';
                    $table .= '<th>TCPC LAB</th>';
                    $table .= '<th>Assignment</th>';
                    $table .= '<th>Final Marks(100)</th>';
                    $table .= '<th>Attendance</th>';
                    $table .= '</tr> </thead><tbody>';
                  }else if($regulation>=2021){
                    $table .= '<thead><tr style="background: #ffebee;">';
                    $table .= '<th>S.No.</th>';
                    $table .= '<th>Course Code</th>';
                    $table .= '<th>Course Name</th>';
                    $table .= '<th>CAT 1</th>';
                    $table .= '<th>CAT 2</th>';
                    $table .= '<th>SAT</th>';
                    $table .= '<th>TCPC LAB</th>';
                    $table .= '<th>Assignment 1</th>';
                    $table .= '<th>Assignment 2</th>';
                    $table .= '<th>Final Marks(100)</th>';
                    $table .= '<th>Attendance</th>';
                    $table .= '</tr></thead><tbody>';
                  }
                                 $this->db->select('a.subject_code,a.subject_name,a.type');
                                 $this->db->from('subject a');
                                 $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
                                 $this->db->where(array('b.register_no'=>$register_no,'b.registration_date'=>$cycle));
                                 $this->db->order_by('a.subject_code');
                                $query2=  $this->db->get();
                               if($query2->num_rows() >0){
                                 foreach ($query2->result() as $row2) {
                                   $subject_code =$row2->subject_code;
                                   $subname=$row2->subject_name;
                                   $this->db->select('*');
                                   $this->db->where(array('register_no'=> $register_no ,'subject_code'=>$subject_code,'cycle'=>$cycle));
                                   $query3=$this->db->get('final_internal_marks');
                                   if($query3->num_rows() ==1){
                                      $row3=$query3->row();
                                      $cat1=$row3->cat1;
                                      $cat2=$row3->cat2;
                                      $cat3=$row3->cat3;
                                      $cat4=$row3->cat4;
                                      $sat=$row3->sat;
                                      $ass1=$row3->ass1;
                                      $ass2=$row3->ass2;
                                      is_numeric($row3->marks) ? $mark=round($row3->marks) :  $mark=NULL;
                                      is_numeric($row3->attendance) ? $attendance=round($row3->attendance) :  $attendance=NULL;
                                      if($regulation==2018){
                                        $table.='<tr>';
                                        $table.='<td  style="text-align:center">'.$sno++.'</td>';
                                        $table.='<td  style="text-align:center">'.$subject_code.'</td>';
                                        $table.='<td  style="text-align:left">'.$subname.'</td>';
                                        $table.='<td  style="text-align:center">'.$cat1.'</td>';
                                        $table.='<td  style="text-align:center">'.$cat2.'</td>';
                                        $table.='<td  style="text-align:center">'.$cat3.'</td>';
                                        $table.='<td  style="text-align:center">'.$sat.'</td>';
                                        $table.='<td  style="text-align:center">'.$cat4.'</td>';
                                        $table.='<td  style="text-align:center">'.$ass1.'</td>';
                                        $table.='<td  style="text-align:center">'.$mark.'</td>';
                                        $table.='<td  style="text-align:center">'.$attendance.'</td>';
                                        $table.='</tr>';
                                      }else if($regulation >=2018){
                                        $table.='<tr>';
                                        $table.='<td  style="text-align:center">'.$sno++.'</td>';
                                        $table.='<td  style="text-align:center">'.$subject_code.'</td>';
                                        $table.='<td  style="text-align:left">'.$subname.'</td>';
                                        $table.='<td  style="text-align:center">'.$cat1.'</td>';
                                        $table.='<td  style="text-align:center">'.$cat2.'</td>';
                                        $table.='<td  style="text-align:center">'.$sat.'</td>';
                                        $table.='<td  style="text-align:center">'.$cat3.'</td>';
                                        $table.='<td  style="text-align:center">'.$ass1.'</td>';
                                        $table.='<td  style="text-align:center">'.$ass2.'</td>';
                                        $table.='<td  style="text-align:center">'.$mark.'</td>';
                                        $table.='<td  style="text-align:center">'.$attendance.'</td>';
                                        $table.='</tr>';
                                      }
                                     }
                                 }
                               }

                  $table .= "</tbody></table></br>";
            }
           return array('result'=>true,'msg'=>$table,'cycle'=>$session);
         }
 }
 public function get_cycle($regno)
 {
     $this->db->select("distinct(b.exam_registration_date),YEAR(b.exam_registration_date) AS 'year', MONTHNAME(b.exam_registration_date) AS 'month'");
     $this->db->from('student_course_registration a');
     $this->db->join('mapping b','a.registration_id=b.registration_id');
     $this->db->where('a.register_no',$regno);
     $this->db->order_by('b.exam_registration_date desc');
     $query=$this->db->get();
     //print_r($this->db->last_query());
     $option ='';
     if ($query->num_rows() >0) {
         $option = '<option value=""> Choose Cycle </option>';
         foreach ($query->result() as $row) {

             $option.= '<option value="'.$row->exam_registration_date.'">'.$row->month.' - '.$row->year.'</option>';

         }
     }
     return $option;
 }
 public function get_semesters($regno)
 {
     $this->db->select("distinct(registration_date),YEAR(registration_date) AS 'year', MONTHNAME(registration_date) AS 'month',semester");
     $this->db->where('register_no',$regno);
     $this->db->order_by('registration_date desc');
     $query=$this->db->get('student_course_registration');
     $option ='';
     if ($query->num_rows() >0) {
         $option = '<option value=""> Choose Semester </option>';
         foreach ($query->result() as $row) {
             $option.= '<option value="'.$row->registration_date.'">Sem '.$row->semester.' ('.$row->month.' - '.$row->year.')'.'</option>';
         }
     }
     return $option;
 }
 public function send_message($regno,$msg){
   $time=date("d-m-Y h:i:sa");
   $data=array('register_no'=>$regno,'query'=>$msg,'time'=>$time);
   $this->db->insert('student_queries',$data);
   if($this->db->affected_rows() == 1) {
     return array('result'=>true,'msg'=>'Your query has sent successfully!');
   }else{
     return array('result'=>false,'msg'=>'Failed to Sent!');
   }
 }

 public function upload_photocopy_receipt($regno,$name,$mobile,$sem,$new_name, $filename,$cycle){
   $this->db->select('*');
   $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
   $query=$this->db->get('photocopy_details');
   if($query->num_rows()==1){
     $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
     $this->db->update('photocopy_details',array('filename'=>$new_name,'mobile'=>$mobile,'file'=>$filename,'status'=>0,'in_time'=>date("d-m-Y h:i:sa")));
   }else{
     $this->db->insert('photocopy_details',array('register_no'=>$regno,'name'=>$name,'mobile'=>$mobile,'semester'=>$sem,'filename'=>$new_name,'file'=>$filename,'status'=>0,'cycle'=>$cycle,'in_time'=>date("d-m-Y h:i:sa")));
   }

if($this->db->affected_rows() ==1){
   return array('result'=>true,'msg'=>'Photocopy Payment Receipt Uploaded Successfully');
 }else{
   return array('result'=>false,'msg'=>'Failed!');

 }
 }

 public function get_photocopy_data_old($register_no,$cycle){
   $current_date=date("d-m-Y");
   //$current_date='01-02-2024';
   if(strtolower(date("M", strtotime($cycle)))=='may') {
      $month='April / May' ;$mon2='AprilMay';
    }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
      $month='November / December';$mon2='NovDec';
    }
    $year  = date("Y", strtotime($cycle));
    $session=$month.' '.$year;
    $sno=1;
    $upload=false;
    $status=0;
    $student=$this->GM->get_student_info($register_no);
    $program=$student['program'];
    $regulation=$student['regulation'];
    $batch=$student['year_of_joining'];
    $table='';
       $amt=500;
       $total=0;
       $count=0;
       $limit=0;
         $ack=0;
      $old_registerno=null;
         $this->db->select('old_registerno');
         $this->db->where('register_no',$register_no);
         $sql2=$this->db->get('student');
         if($sql2->num_rows() ==1){
           $old_registerno=$sql2->row()->old_registerno;

         }
    $this->db->select('*');
    $this->db->where(array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle,'photocopy'=>1));
    //$this->db->where(array('photocopy_startdate >='=>$current_date,'photocopy_enddate <='=>$current_date));
    $query=$this->db->get('revaluation');
  //  print_r($this->db->last_query());
    if($query->num_rows() >0){
      $row=$query->row();
      $semester=$row->semester;
      $psem=$semester;
      $sems=explode(",",$semester);
      $ksems='';
      for($i=0;$i<count($sems);$i++){
        $ksems.=$sems[$i].'_';
      }

      $this->session->set_userdata('fsem',substr($ksems,0,-1));
      $this->session->set_userdata('isem',$semester);
      $photocopy_startdate=$row->photocopy_startdate;
      $photocopy_enddate=$row->photocopy_enddate;
      $limit=$row->photocopy_max;

      $this->db->select('*');
      $this->db->where(array('register_no'=>$register_no,'semester'=>$psem,'cycle'=>$cycle));
      $query2=$this->db->get('photocopy_details');
    //  print_r($this->db->last_query());
      if($query2->num_rows() >0){
        $file=$query2->row()->filename;
        $status=$query2->row()->status;
        if($file !='' && $file !=NULL){
          $upload=true;
        }
      }

      if($status==1){
        $disabled='disabled';
      }else{
        $disabled='';
      }
    //  echo 'dis '.$disabled;

      if($current_date >=$photocopy_startdate && $current_date <=$photocopy_enddate){

        $this->db->select("b.register_no,b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result,d.subcat");
        $this->db->from('subject a');
        $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
        $this->db->join('marks d','c.dummyno=d.dummyno');
        $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date'=>  $cycle));
        $this->db->where_in('b.semester',$sems);
        $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
        //  $this->db->where_not_in('a.subcat', array('tcpl50'));
        $this->db->where_not_in('d.grade',array('SA','AB','W'));
      //  $this->db->where($column. ' is not NULL');
        $this->db->order_by('b.semester desc,a.subject_code asc');
        $query13=$this->db->get()->result();
        //print_r($this->db->last_query());
        if($old_registerno !='' && $old_registerno !=NULL){
          $this->db->select("b.register_no,b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result,d.subcat");
          $this->db->from('subject a');
          $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
          $this->db->join('mapping c','b.registration_id=c.registration_id');
          $this->db->join('marks d','c.dummyno=d.dummyno');
          $this->db->where(array('b.register_no' =>$old_registerno,'c.exam_registration_date'=>  $cycle));
          $this->db->where_in('b.semester',$sems);
          $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
          $this->db->where_not_in('d.grade',array('SA','AB','W'));
        //  $this->db->where($column. ' is not NULL');
          $this->db->order_by('b.semester desc,a.subject_code asc');
          $query14=$this->db->get()->result();
          $query13=array_merge($query13,$query14);
        }
         //var_dump($query13);
      //print_r($this->db->last_query());
        if(count($query13) >0){
          foreach($query13 as $row13){
            $subcat       =$row13->subcat;
            if(strtolower($subcat) !='tcpl50'){
              $semester     =$row13->semester;
              $subname      =$row13->subject_name;
              $subcode      =$row13->subject_code;
              $grade       =$row13->grade;

              if($batch >=2021){
                if($grade=='RA'){
                  $grade='U';
                }
              }

              $credits     =$row13->credits;
              $result      =$row13->result;
              $mal=0;
              $this->db->select("*");
              $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle));
              $this->db->where('status',2);
              $sql=$this->db->get('dummyno');
              if($sql->num_rows() >0){
                $mal=1;
              }

                if($old_registerno !=null || $old_registerno !=''){
                  $this->db->select("*");
                  $this->db->where(array('register_no'=>$old_registerno,'subject_code'=>$subcode,'cycle'=>$cycle));
                  $this->db->where('photocopy_status',2);
                  $sql2=$this->db->get('dummyno');
                  if($sql2->num_rows() >0){
                    $mal=1;
                  }
                }

                if($mal==1){
                  $subname=$subname.' (<span style="font-weight:bold;">Not Eligible</span>)';
                  $disabled2='disabled';
                }else{
                    $disabled2='';
                }
              $table .='<tr>';
              $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
              $table .='<td data-label="Subject Code">'.$subcode.'</td>';
              $table .='<td   data-label="Subject Name">'.$subname.'</td>';
              $table .='<td  data-label="Semester">'.$semester.'</td>';
              $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
              $this->db->select('*');
              $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'semester'=>$semester,'cycle'=>$cycle));
              $query2=$this->db->get('photocopy_data');
              if($query2->num_rows()==1){
                  $total=$total+$amt;
                 $table .='<td data-label="Action"><input class="check form-control applied" type="checkbox"  name="applied['.$subcode.']" value="'.$grade.'"  data-toggle="tooltip" data-placement="left" title="Click to add" checked '.$disabled.' '.$disabled2.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
                  $count++;
              }else{
                if($mal==1){
                  $table .='<td  data-label="Action"><input class="check form-control applied" type="checkbox"  name="applied['.$subcode.']" value="'.$grade.'"  data-toggle="tooltip" data-placement="left" title="Click to add" '.$disabled.' '.$disabled2.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
                }else{
                    $table .='<td data-label="Action"><input class="check form-control applied" type="checkbox" name="applied['.$subcode.']"  value="'.$grade.'"  data-toggle="tooltip" data-placement="left" title="Click to add" '.$disabled.' '.$disabled2.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
                }

              }

              $table .='</tr>';

            }

        }
      }

       return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit);
      }else{
        //return array('result'=>false,'msg'=>'Sorry! Photocopy apply closed');
          $this->db->select('*');
          $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle));
          //$this->db->where_in('semester',array($semester));
           $this->db->order_by('semester desc,subject_code asc');
          $query3=$this->db->get('photocopy_data');
          if($query3->num_rows() >0){
            $this->db->select("b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result,d.subcat");
            $this->db->from('subject  a');
            $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
            $this->db->join('mapping c','b.registration_id=c.registration_id');
            $this->db->join('marks d','c.dummyno=d.dummyno');
            $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date'=>  $cycle));
            $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
            $this->db->where_not_in('d.grade',array('SA','AB','W'));
          //  $this->db->where($column. ' is not NULL');
            $this->db->order_by('b.semester desc,a.subject_code asc');
            $query13=$this->db->get()->result();
            if($old_registerno !='' && $old_registerno !=NULL){
              $this->db->select("b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result,d.subcat");
              $this->db->from('subject a');
              $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
              $this->db->join('mapping c','b.registration_id=c.registration_id');
              $this->db->join('marks d','c.dummyno=d.dummyno');
              $this->db->where(array('b.register_no' =>$old_registerno,'c.exam_registration_date'=>  $cycle));
              $this->db->where_in('b.semester',$sems);
              $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
              $this->db->where_not_in('d.grade',array('SA','AB','W'));
            //  $this->db->where($column. ' is not NULL');
              $this->db->order_by('b.semester desc,a.subject_code asc');
              $query14=$this->db->get()->result();
              $query13=array_merge($query13,$query14);
            }

          // print_r($this->db->last_query());
              if(count($query13) >0){
              foreach($query13 as $row13){
                $semester     =$row13->semester;
                $subname      =$row13->subject_name;
                $subcode      =$row13->subject_code;
                $grade        =$row13->grade;
                if($batch >=2021){
                  if($grade=='RA'){
                    $grade='U';
                  }
                }
                $credits      =$row13->credits;
                $result       =$row13->result;

                $this->db->select('*');
                $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$semester));
                $query2=$this->db->get('photocopy_data');
                if($query2->num_rows()==1){
                  $total=$total+$amt;
                  $table .='<tr>';
                  $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                  $table .='<td data-label="Subject Code">'.$subcode.'</td>';
                  $table .='<td   data-label="Subject Name">'.$subname.'</td>';
                  $table .='<td  data-label="Semester">'.$semester.'</td>';
                  $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';

                   $table .='<td data-label="Action" ><input class="check form-control" type="checkbox" checked disabled/></td>';
                     $table .='</tr>';
                       $count++;
                }


            }

               return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit);
          }
            }else{
                return array('result'=>false,'msg'=>'You did not applied for photocopy in this cycle');
            }

      }

    }else{
      $this->db->select('*');
      $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle));
      $query2=$this->db->get('photocopy_details');
      if($query2->num_rows() >0){
        $file=$query2->row()->filename;
        $status=$query2->row()->status;
        if($file !='' && $file !=NULL){
          $upload=true;
        }
      }
      $this->db->select('*');
      $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle));
      //$this->db->where_in('semester',array($semester));
       $this->db->order_by('semester desc,subject_code asc');
      $query3=$this->db->get('photocopy_data');
      if($query3->num_rows() >0){
        $this->db->select("b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result");
        $this->db->from('subject  a');
        $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
        $this->db->join('marks d','c.dummyno=d.dummyno');
        $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date'=>  $cycle));
        //$this->db->where_in('b.semester',$sems);
        $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
        $this->db->where_not_in('d.grade',array('SA','AB','W'));
      //  $this->db->where($column. ' is not NULL');
        $this->db->order_by('b.semester desc,a.subject_code asc');
        $query13=$this->db->get()->result();
        if($old_registerno !='' && $old_registerno !=NULL){
          $this->db->select("b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result");
          $this->db->from('subject a');
          $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
          $this->db->join('mapping c','b.registration_id=c.registration_id');
          $this->db->join('marks d','c.dummyno=d.dummyno');
          $this->db->where(array('b.register_no' =>$old_registerno,'c.exam_registration_date'=>  $cycle));
          //$this->db->where_in('b.semester',$sems);
          $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
          $this->db->where_not_in('d.grade',array('SA','AB','W'));
          $this->db->order_by('b.semester desc,a.subject_code asc');
          $query14=$this->db->get()->result();
          $query13=array_merge($query13,$query14);
        }

      // print_r($this->db->last_query());
          if(count($query13) >0){
          foreach($query13 as $row13){
            $semester     =$row13->semester;
            $subname      =$row13->subject_name;
            $subcode      =$row13->subject_code;
            $grade        =$row13->grade;
            if($batch >=2021){
              if($grade=='RA'){
                $grade='U';
              }
            }
            $credits      =$row13->credits;
            $result       =$row13->result;

            $this->db->select('*');
            $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$semester));
            $query2=$this->db->get('photocopy_data');
            if($query2->num_rows()==1){
                $total=$total+$amt;
              $table .='<tr>';
              $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
              $table .='<td data-label="Subject Code">'.$subcode.'</td>';
              $table .='<td   data-label="Subject Name">'.$subname.'</td>';
              $table .='<td  data-label="Semester">'.$semester.'</td>';
              $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
               $table .='<td data-label="Action" ><input class="check form-control" type="checkbox" checked disabled/></td>';
             $table .='</tr>';
               $count++;
            }


        }

        return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit);
      }
        }else{
            return array('result'=>false,'msg'=>'Photocopy closed');
        }

    }
//  }//malpractise else
  }
  public function get_photocopy_data($register_no,$cycle){
    $current_date=date("d-m-Y");
    //$current_date='01-02-2024';
    if(strtolower(date("M", strtotime($cycle)))=='may') {
       $month='April / May' ;$mon2='AprilMay';
     }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
       $month='November / December';$mon2='NovDec';
     }
     $year  = date("Y", strtotime($cycle));
     $session=$month.' '.$year;
     $sno=1;
     $upload=false;
     $status=0;
     $student=$this->GM->get_student_info($register_no);
     $program=$student['program'];
     $regulation=$student['regulation'];
     $batch=$student['year_of_joining'];
     $table='';
     $table2='';
        $amt=500;
        $total=0;
        $count=0;
        $limit=0;
          $ack=0;
       $old_registerno=null;
          $this->db->select('old_registerno');
          $this->db->where('register_no',$register_no);
          $sql2=$this->db->get('student');
          if($sql2->num_rows() ==1){
            $old_registerno=$sql2->row()->old_registerno;

          }
     $this->db->select('*');
     $this->db->where(array('regulation'=>$regulation,'program'=>$program,'batch'=>$batch,'cycle'=>$cycle,'photocopy'=>1));
     $query=$this->db->get('revaluation');
   //  print_r($this->db->last_query());
     if($query->num_rows() >0){
       $row=$query->row();
       $semester=$row->semester;
       $psem=$semester;
       $sems=explode(",",$semester);
       $ksems='';
       for($i=0;$i<count($sems);$i++){
         $ksems.=$sems[$i].'_';
       }

       $this->session->set_userdata('fsem',substr($ksems,0,-1));
       $this->session->set_userdata('isem',$semester);
       $photocopy_startdate=$row->photocopy_startdate;
       $photocopy_enddate=$row->photocopy_enddate;
       $limit=$row->photocopy_max;

       $this->db->select('*');
       $this->db->where(array('register_no'=>$register_no,'semester'=>$psem,'cycle'=>$cycle));
       $query2=$this->db->get('photocopy_details');
     //  print_r($this->db->last_query());
       if($query2->num_rows() >0){
         $file=$query2->row()->filename;
         $status=$query2->row()->status;
         if($file !='' && $file !=NULL){
           $upload=true;
         }
       }

       if($status==1){
         $disabled='disabled';
       }else{
         $disabled='';
       }
     //  echo 'dis '.$disabled;
     $wh=$this->GM->withheld($register_no,$cycle);
     if($wh['wh_status'] ==1){
         return array('result'=>false,'msg'=>$wh['wh_msg'],'withheld'=>true);
     }


       if($current_date >=$photocopy_startdate && $current_date <=$photocopy_enddate){

         $this->db->select("b.register_no,b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result,a.subcat");
         $this->db->from('subject a');
         $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
         $this->db->join('mapping c','b.registration_id=c.registration_id');
         $this->db->join('marks d','c.dummyno=d.dummyno');
         $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date'=>  $cycle));
         $this->db->where_in('b.semester',$sems);
         $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
         $this->db->where_not_in('d.grade',array('SA','AB','W'));
         $this->db->order_by('b.semester desc,a.subject_code asc');
         $query13=$this->db->get()->result();
         //print_r($this->db->last_query());
         if($old_registerno !='' && $old_registerno !=NULL){
           $this->db->select("b.register_no,b.semester,a.subject_code,a.subject_name,a.credits,c.exam_registration_date,d.grade,d.result,a.subcat");
           $this->db->from('subject a');
           $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
           $this->db->join('mapping c','b.registration_id=c.registration_id');
           $this->db->join('marks d','c.dummyno=d.dummyno');
           $this->db->where(array('b.register_no' =>$old_registerno,'c.exam_registration_date'=>  $cycle));
           $this->db->where_in('b.semester',$sems);
           $this->db->where_not_in('a.type', array('ncc','online course','vac','lab','project'));
           $this->db->where_not_in('d.grade',array('SA','AB','W'));
           $this->db->order_by('b.semester desc,a.subject_code asc');
           $query14=$this->db->get()->result();
           $query13=array_merge($query13,$query14);
         }
          //var_dump($query13);
       //print_r($this->db->last_query());
         if(count($query13) >0){
           foreach($query13 as $row13){
             $subcat       =$row13->subcat;
            

              if($subcat !='' || $subcat !=NULL) $subcat=strtolower($subcat);
            // if($subcat =='tcpl50' || $subcat =='tcpt15' || $subcat =='tcpt25' || $subcat =='tcpt35'){
					// Exclude tcpl50 for all students
					// Allow tcpt15/tcpt25/tcpt35 only for 2025 batch students

					if (
						$subcat == 'tcpl50' ||
						(
							in_array($subcat, ['tcpt15', 'tcpt25', 'tcpt35']) &&
							$batch != 2025
						)
					) {

					}else{
              //    if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002 || $program==7001){

						  //  if($row13->semester==1 ||  $row13->semester==2){
						  //  continue;
						  //  }
		          // }
               $semester     =$row13->semester;
               $subname      =$row13->subject_name;
               $subcode      =$row13->subject_code;
               $grade       =$row13->grade;

               if($batch >=2021){
                 if($grade=='RA'){
                   $grade='U';
                 }
               }

               $credits     =$row13->credits;
               $result      =$row13->result;
               $mal=0;
               $this->db->select("*");
               $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle));
               $this->db->where('status',2);
               $sql=$this->db->get('dummyno');
               if($sql->num_rows() >0){
                 $mal=1;
               }

                 if($old_registerno !=null || $old_registerno !=''){
                   $this->db->select("*");
                   $this->db->where(array('register_no'=>$old_registerno,'subject_code'=>$subcode,'cycle'=>$cycle));
                   $this->db->where('photocopy_status',2);
                   $sql2=$this->db->get('dummyno');
                   if($sql2->num_rows() >0){
                     $mal=1;
                   }
                 }

                 if($mal==1){
                   $subname=$subname.' (<span style="font-weight:bold;">Not Eligible</span>)';
                   $disabled2='disabled';
                 }else{
                     $disabled2='';
                 }

                 $table2 .='<tr>';
                 $table2 .='<td scope="row" data-label="S.No.">'.$sno.'</td>';
                 $table2 .='<td data-label="Subject Code">'.$subcode.'</td>';
                 $table2 .='<td   data-label="Subject Name">'.$subname.'</td>';
                 $table2 .='<td  data-label="Semester">'.$semester.'</td>';
                 $table2 .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
                 $table2 .='</tr>';

               $table .='<tr>';
               $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
               $table .='<td data-label="Subject Code">'.$subcode.'</td>';
               $table .='<td   data-label="Subject Name">'.$subname.'</td>';
               $table .='<td  data-label="Semester">'.$semester.'</td>';
               $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
               $this->db->select('*');
               $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'semester'=>$semester,'cycle'=>$cycle));
               $query2=$this->db->get('photocopy_data');
               if($query2->num_rows()==1){
                   $total=$total+$amt;
                  $table .='<td data-label="Action"><input class="check form-control applied" type="checkbox"  name="applied['.$subcode.']" value="'.$grade.'"  data-toggle="tooltip" data-placement="left" title="Click to add" checked '.$disabled.' '.$disabled2.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
                   $count++;
               }else{
                 if($mal==1){
                   $table .='<td  data-label="Action"><input class="check form-control applied" type="checkbox"  name="applied['.$subcode.']" value="'.$grade.'"  data-toggle="tooltip" data-placement="left" title="Click to add" '.$disabled.' '.$disabled2.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
                 }else{
                     $table .='<td data-label="Action"><input class="check form-control applied" type="checkbox" name="applied['.$subcode.']"  value="'.$grade.'"  data-toggle="tooltip" data-placement="left" title="Click to add" '.$disabled.' '.$disabled2.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
                 }

               }

               $table .='</tr>';

             }

         }
       }

        return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit,'withheld'=>false,'display'=>$table2);
       }else{
           $this->db->select('a.subject_code,a.semester,a.grade,a.result,b.credits,b.subject_name');
           $this->db->from('photocopy_data a');
           $this->db->join('subject b','a.subject_code=b.subject_code');
           $this->db->where(array('a.register_no'=>$register_no,'a.cycle'=>$cycle));
           //$this->db->where_in('semester',array($semester));
            $this->db->order_by('a.semester desc,a.subject_code asc');
           $query3=$this->db->get();
           if($query3->num_rows() >0){
               foreach($query3->result() as $row13){
                 $semester     =$row13->semester;
                 $subname      =$row13->subject_name;
                 $subcode      =$row13->subject_code;
                 $grade        =$row13->grade;
                 if($batch >=2021){
                   if($grade=='RA'){
                     $grade='U';
                   }
                 }
                 $credits      =$row13->credits;
                 $result       =$row13->result;
                 $total=$total+$amt;
                   $table .='<tr>';
                   $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                   $table .='<td data-label="Subject Code">'.$subcode.'</td>';
                   $table .='<td   data-label="Subject Name">'.$subname.'</td>';
                   $table .='<td  data-label="Semester">'.$semester.'</td>';
                   $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
                   $table .='<td data-label="Action" ><input class="check form-control" type="checkbox" checked disabled/></td>';
                   $table .='</tr>';
                        $count++;

             }

                return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit,'withheld'=>false);

             }else{
                 return array('result'=>false,'msg'=>'You did not applied for photocopy in this cycle');
             }

       }

     }else{
       $this->db->select('*');
       $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle));
       $query2=$this->db->get('photocopy_details');
       if($query2->num_rows() >0){
         $file=$query2->row()->filename;
         $status=$query2->row()->status;
         if($file !='' && $file !=NULL){
           $upload=true;
         }
       }

          $this->db->select('a.subject_code,a.semester,a.grade,a.result,b.credits,b.subject_name');
       $this->db->from('photocopy_data a');
       $this->db->join('subject b','a.subject_code=b.subject_code');
       $this->db->where(array('a.register_no'=>$register_no,'a.cycle'=>$cycle));
       //$this->db->where_in('semester',array($semester));
        $this->db->order_by('a.semester desc,a.subject_code asc');
       $query3=$this->db->get();
       if($query3->num_rows() >0){
           foreach($query3->result() as $row13){
             $semester     =$row13->semester;
             $subname      =$row13->subject_name;
             $subcode      =$row13->subject_code;
             $grade        =$row13->grade;
             if($batch >=2021){
               if($grade=='RA'){
                 $grade='U';
               }
             }
             $credits      =$row13->credits;
             $result       =$row13->result;
             $total=$total+$amt;
               $table .='<tr>';
               $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
               $table .='<td data-label="Subject Code">'.$subcode.'</td>';
               $table .='<td   data-label="Subject Name">'.$subname.'</td>';
               $table .='<td  data-label="Semester">'.$semester.'</td>';
               $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
                $table .='<td data-label="Action" ><input class="check form-control" type="checkbox" checked disabled/></td>';
                  $table .='</tr>';
                    $count++;

         }

            return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit);

         }else{
             return array('result'=>false,'msg'=>'Photocopy closed');
         }

     }
 //  }//malpractise else
   }

   public function get_photocopy_download_data($register_no,$cycle){

     $current_date=date("d-m-Y");
     //$current_date='01-02-2024';
     if(strtolower(date("M", strtotime($cycle)))=='may') {
        $month='AM' ;
      }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
        $month='ND';
      }
      $year  = date("Y", strtotime($cycle));
      $session=$month.$year;
      $sno=1;
      $student=$this->GM->get_student_info($register_no);
      $program=$student['program'];
      $regulation=$student['regulation'];
      $batch=$student['year_of_joining'];
      $table='';

      $this->db->select('*');
      $this->db->where(array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle,'photocopy_download'=>1));
      $query=$this->db->get('revaluation');
      if($query->num_rows() >0){
        $row=$query->row();
        $semester=$row->semester;
        $psem=$semester;
        $sems=explode(",",$semester);
        $ksems='';
        for($i=0;$i<count($sems);$i++){
          $ksems.=$sems[$i].'_';
        }

        $this->session->set_userdata('fsem',substr($ksems,0,-1));
        $this->session->set_userdata('isem',$semester);
        $photocopy_download_startdate=$row->photocopy_download_startdate;
        $photocopy_download_enddate=$row->photocopy_download_enddate;

        if($current_date >=$photocopy_download_startdate && $current_date <=$photocopy_download_enddate){
       $this->db->select('a.subject_code,a.semester,a.grade,a.result,b.credits,b.subject_name,b.subcat');
       $this->db->from('photocopy_data a');
       $this->db->join('subject b','a.subject_code=b.subject_code');
       $this->db->where(array('a.register_no'=>$register_no,'a.cycle'=>$cycle));
      $this->db->order_by('a.semester desc,a.subject_code asc');
       $query3=$this->db->get();
      // echo $this->db->last_query();
       if($query3->num_rows() >0){
           foreach($query3->result() as $row13){

             $subcat       =$row13->subcat;
             if($subcat !='' || $subcat !=NULL) $subcat=strtolower($subcat);
             if($subcat =='tcpl50' || $subcat =='tcpt15' || $subcat =='tcpt25' || $subcat =='tcpt35'){

             }else{
             $semester     =$row13->semester;
             $subname      =$row13->subject_name;
             $subcode      =$row13->subject_code;
             $grade        =$row13->grade;
             if($batch >=2021){
               if($grade=='RA'){
                 $grade='U';
               }
             }
             //$credits      =$row13->credits;
            // $result       =$row13->result;
                $table .='<tr>';
                $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                $table .='<td data-label="Subject Code">'.$subcode.'</td>';
                $table .='<td   data-label="Subject Name">'.$subname.'</td>';
                $table .='<td  data-label="Semester">'.$semester.'</td>';
                $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
                $table .='<td><a class="btn btn-danger btn-sm btn-block" href="'.base_url('Student/photocopy_download/'. $this->AU->encode($session).'/'. $this->AU->encode($register_no).'/'. $this->AU->encode($subcode)).'" target="_blank" data-toggle="tooltip" data-placement="left" title="Click to Download"/>Download</a></td>';
                $table .='</tr>';

              }

          }
          if($sno >1){
             return array('result'=>true,'msg'=>$table);
          }else{
              return array('result'=>false,'msg'=>'Photocopy Not Appllied!');
          }
        }


        }else{
            return array('result'=>false,'msg'=>'Photocopy download may be closed or not enabled');
        }

      }else{
          return array('result'=>false,'msg'=>'Photocopy download may be closed or not enabled');
      }

    }
  /*public function apply_photocopy($regno,$sem,$subjects,$applied,$type,$cycle){
      if(!empty($applied)){
    $subs='';
    $exist=0;
    //var_dump($subjects);
    $count=0;
    foreach($subjects as $subcode =>$value) {
           if(isset($applied[$subcode])) {
                $subs.=$subcode.',';
                $exist=1;

                $this->db->select("b.internals,b.dummyno,b.bundleno,c.total,c.grandtotal,c.grade,c.result,d.staffname as name");
                $this->db->from('student_course_registration a');
                $this->db->join('mapping b','b.registration_id=a.registration_id');
                $this->db->join('marks c','c.dummyno=b.dummyno');
                $this->db->join('staff d','c.evaluator=d.email');
                $this->db->where(array('a.register_no' =>$regno,'a.subject_code'=>$subcode,'b.exam_registration_date'=>$cycle));
                $sql=$this->db->get();
                print_r($this->db->last_query());
                if($sql->num_rows()==1){
                  $srow=$sql->row();
                  $internals =$srow->internals;
                  $dummyno   =$srow->dummyno;
                  $packetno  =$srow->bundleno;
                  $total     =$srow->total;
                  $gtotal    =$srow->grandtotal;
                  $result    =$srow->result;
                  $name      =$srow->name;
                }
                $this->db->select('*');
                $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
                $query=$this->db->get('photocopy_data');
                if($query->num_rows()==1){
                  $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
                  $this->db->update('photocopy_data',array('in_time'=>date("d-m-Y h:i:sa")));
                }else{
                  $this->db->insert('photocopy_data',array('register_no'=>$regno,'subject_code'=>$subcode,'grade'=>$applied[$subcode],'semester'=>$value,'internals'=>$internals,'dummyno'=>$dummyno,'packetno'=>$packetno,'total'=>$total,'grandtotal'=>$gtotal,'result'=>$result,'faculty'=>$name,'cycle'=>$cycle,'in_time'=>date("d-m-Y h:i:sa")));
                }
               $count++;
         }else{
           $this->db->select('*');
           $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
           $query=$this->db->get('photocopy_data');
           if($query->num_rows()==1){
           $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
            $this->db->delete('photocopy_data');

          }
         }
    }
//echo  $subs;
  if($type=='save'){
    $status=0;
  }else if($type=='confirm'){
    $status=1;
  }
    $this->db->select('*');
    $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
    $query=$this->db->get('photocopy_details');
    if($query->num_rows()==1){
      $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
      $this->db->update('photocopy_details',array('subject_code'=>substr($subs,0,-1),'no_of_subjects'=>$count,'status'=>$status,'in_time'=>date("d-m-Y h:i:sa")));
    } //else{
      //$this->db->insert('photocopy_details',array('register_no'=>$regno,'subject_code'=>substr($subs,0,-1),'semester'=>$sem,'status'=>$status,'cycle'=>$cycle,'in_time'=>date("d-m-Y h:i:sa")));
  //  }

  if($exist){
    return array('result'=>true,'msg'=>'Photocopy applied successfully');
  }else{
    return array('result'=>false,'msg'=>'Failed to apply photocopy!');

  }
}else{
    $semester=explode(",",$sem);
    $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
    $this->db->where_in('semester',$semester);
    $query=$this->db->delete('photocopy_data');

    $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
    $this->db->where('semester',$sem);
    $this->db->update('photocopy_details',array('subject_code'=>NULL));
//print_r($this->db->last_query());
    return array('result'=>true);
  }

}*/
public function apply_photocopy($regno,$sem,$subjects,$applied,$type,$cycle)
{
    if(!empty($applied)){

        $subs  = '';
        $exist = 0;
        $count = 0;

        foreach($subjects as $subcode => $value){

            if(isset($applied[$subcode])){

                $subs  .= $subcode.',';
                $exist  = 1;

                /* ---------- FETCH MARKS & STAFF ---------- */
                $this->db->select("b.internals,
                                   b.dummyno,
                                   b.bundleno,
                                   c.total,
                                   c.grandtotal,
                                   c.result,
                                   d.staffname,
                                   d.email");
                $this->db->from('student_course_registration a');
                $this->db->join('mapping b','b.registration_id=a.registration_id');
                $this->db->join('marks c','c.dummyno=b.dummyno');
                $this->db->join('staff d','c.evaluator=d.email');
                $this->db->where(array(
                    'a.register_no' => $regno,
                    'a.subject_code' => $subcode,
                    'b.exam_registration_date' => $cycle
                ));
                $sql = $this->db->get();

                /* ---------- IMPORTANT FIX ---------- */
                if($sql->num_rows() >= 1){

                    $rows      = $sql->result();
                    $firstRow  = $rows[0];   // marks are same, staff differs

                    $internals = $firstRow->internals;
                    $dummyno   = $firstRow->dummyno;
                    $packetno  = $firstRow->bundleno;
                    $total     = $firstRow->total;
                    $gtotal    = $firstRow->grandtotal;
                    $result    = $firstRow->result;

                    /* ---------- FACULTY LOGIC ---------- */
                    if($sql->num_rows() > 1){
                        // multiple names for same email
                        $faculty = $firstRow->email;
                    }else{
                        $faculty = $firstRow->staffname;
                    }

                    /* ---------- CHECK EXISTING PHOTOCOPY ---------- */
                    $this->db->where(array(
                        'register_no'=>$regno,
                        'subject_code'=>$subcode,
                        'cycle'=>$cycle,
                        'semester'=>$value
                    ));
                    $query = $this->db->get('photocopy_data');

                    if($query->num_rows() == 1){
                        $this->db->where(array(
                            'register_no'=>$regno,
                            'subject_code'=>$subcode,
                            'cycle'=>$cycle,
                            'semester'=>$value
                        ))->update('photocopy_data',array(
                            'in_time'=>date("d-m-Y h:i:sa")
                        ));
                    }else{
                        $this->db->insert('photocopy_data',array(
                            'register_no'=>$regno,
                            'subject_code'=>$subcode,
                            'grade'=>$applied[$subcode],
                            'semester'=>$value,
                            'internals'=>$internals,
                            'dummyno'=>$dummyno,
                            'packetno'=>$packetno,
                            'total'=>$total,
                            'grandtotal'=>$gtotal,
                            'result'=>$result,
                            'faculty'=>$faculty,
                            'cycle'=>$cycle,
                            'in_time'=>date("d-m-Y h:i:sa")
                        ));
                    }

                    $count++;
                }

            } else {

                $this->db->where(array(
                    'register_no'=>$regno,
                    'subject_code'=>$subcode,
                    'cycle'=>$cycle,
                    'semester'=>$value
                ))->delete('photocopy_data');
            }
        }

        $status = ($type == 'confirm') ? 1 : 0;

        $this->db->where(array(
            'register_no'=>$regno,
            'cycle'=>$cycle,
            'semester'=>$sem
        ))->update('photocopy_details',array(
            'subject_code'=>rtrim($subs,','),
            'no_of_subjects'=>$count,
            'status'=>$status,
            'in_time'=>date("d-m-Y h:i:sa")
        ));

        return array(
            'result'=>$exist,
            'msg'=>'Photocopy applied successfully'
        );

    } else {

        $this->db->where(array(
            'register_no'=>$regno,
            'cycle'=>$cycle
        ))->delete('photocopy_data');

        return array('result'=>true);
    }
}


public function  photocopy_ack($register_no,$semester,$cycle){
  define('FPDF_FONTPATH',APPPATH .'plugins/font/');
   require(APPPATH .'plugins/fpdf.php');
   require(APPPATH .'plugins/mc_table.php');
   require(APPPATH .'plugins/rotate.php');
   require(APPPATH .'plugins/pdf_no_wm.php');
  $session = date("F Y", strtotime($cycle));
   $semester=explode(",",$semester);
  if(strtolower(date("M", strtotime($cycle)))=='may') {
     $month='April / May' ;$mon2='AprilMay';
   }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
     $month='November / December';$mon2='NovDec';
   }
   $year  = date("Y", strtotime($cycle));
   $session2=$month.' '.$year;
  $ccode=3122;
  $this->db->select("register_no,name, dob,program,year_of_joining,regulation");
  $this->db->where(array('register_no'=>$register_no,'status'=>'active'));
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
  						 $pdf->SetTitle($register_no.' - '.'Photocopy Acknowledgement:'.$session2);
  						 $pdf->AliasNbPages();
  						 $new_page = TRUE;
  						 $footer = FALSE;
               $amt=500;
               $total=0;
               $count=0;
               $this->db->select('a.subject_code,a.subject_name,b.semester');
               $this->db->from('subject a');
               $this->db->join('photocopy_data b','a.subject_code=b.subject_code');
               $this->db->where(array('b.register_no'=>$register_no,'b.cycle'=>$cycle));
               $this->db->where_in('b.semester',$semester);
               $this->db->order_by('b.semester desc,b.subject_code asc');
  					  	$query2=$this->db->get();
              //  print_r($this->db->last_query());
                $count=$query2->num_rows();
                $total=$count*$amt;
  						if($query2->num_rows() >0){
                $sno=1;
                 foreach ($query2->result() as $row2) {

  													$sem=$row2->semester;
  													$subname=$row2->subject_name;
  													$subcode=$row2->subject_code;


  													 if($new_page){
  													 $new_page = FALSE;
  													 $footer = TRUE;
  													 $pdf->AddPage();
  												 $pdf->Image(base_url().'assets/images/ssn_logo3.png', 17, 16, 22, 14);
  												 $pdf->SetY(6);
  												 $pdf->SetFont('Times','B',14);
  												 $pdf->Cell(0,10,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110',0,0,'R');
  												 $pdf->Ln(6);
  												 //$pdf->SetX(45);
  												 $pdf->SetFont('Times','B',12);
  												 $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
  												 $pdf->Ln(6);
  												 //$pdf->SetX(55);
  												 $pdf->SetFont('Times','B',12);
  												 $pdf->Cell(0,10,'Office of the Controller of the Examinations',0,0,'C');
  												 $pdf->Ln(8);
  												 $pdf->SetFont('Times','B',12);
  												 $pdf->Cell(0,10,'APPLICATION FOR PHOTOCOPY OF ANSWER SCRIPT',0,0,'C');

  												 $pdf->Ln(6);
  												 $pdf->SetFont('Times','B',12);
  												 $pdf->Cell(0,10,'End Semester Examinations: '.$session2,0,0,'C');
  												 $pdf->Ln(5);
                           $pdf->Cell(0,10,'',0,0,'C');
                           $pdf->Ln(3);
                           $pdf->Cell(0,2,'','B');
                            $pdf->Ln(10);

                            $pdf->SetX(10);
                            $pdf->SetWidths(array(65,125));
  													 $pdf->SetAligns(array('L','L'));
  													 $pdf->SetFont('Times', '', 11);
  													 $pdf->Row(array('Name ',$studname));

  								           $pdf->SetWidths(array(65,125));
  													 $pdf->SetAligns(array('L','L'));
  													 $pdf->SetFont('Times', '', 11);
  													 $pdf->Row(array('Register No ',$register_no));

  												  $pdf->SetWidths(array(65,125));
  													 $pdf->SetAligns(array('L','L'));
                             $pdf->SetFont('Times', '', 11);
  													 $pdf->Row(array('Degree & Branch',$degree.' - '.$brname));

                            $pdf->SetWidths(array(65,125));
  													 $pdf->SetAligns(array('L','L'));
                             $pdf->SetFont('Times', '', 11);
  													 $pdf->Row(array('Semester',$current_sem));

                            $pdf->SetWidths(array(65,125));
  													 $pdf->SetAligns(array('L','L'));
                             $pdf->SetFont('Times', '', 11);
  													 $pdf->Row(array('Month & Year of Examination',$session2));


                          $pdf->SetWidths(array(65,125));
                            $pdf->SetAligns(array('L','L'));
                            $pdf->SetFont('Times', '', 11);
                            $pdf->Row(array('No.of Subjects Applied for Photocopy',$count));

                            $pdf->SetWidths(array(65,125));
                            $pdf->SetAligns(array('L','L'));
                            $pdf->SetFont('Times', '', 11);
                            $pdf->Row(array('Amount of Fee Paid',$total));

                            $pdf->Ln(5);
                            $pdf->SetFont('Times','B',11);
                            $pdf->Cell(0,10,'Subjects for which photocopy of answer scripts required',0,0,'L');

  													 $pdf->Ln(8);
  													 $pdf->SetFont('Times','B',11);
  													 $pdf->SetWidths(array(15, 20, 30,125));
  													 $pdf->SetAligns(array('C','C','C','C','C'));
  													 $pdf->Row(array('S.No.','Semester', 'Course Code', 'Course Name'));
  													 $pdf->SetAligns(array('C','C','C','L'));
  													 $pdf->SetFont('Times','', 11);

  												 }

  														 $pdf->Row(array($sno++,$sem,$subcode, $subname));
  							 }

  							 if($footer){
                  $pdf->SetY(-25);
                  $pdf->SetY(-25);
                  $pdf->SetFont('Times','B', 11);
                  $pdf->Cell(0, 0, 'Date: '.date('d-m-Y'),0,0,'L');

  								 $pdf->SetY(-25);
  								 $pdf->SetFont('Times','B',11);
  								 $pdf->Cell(0, 0, 'Signature of the Candidate',0,0,'C');

                   $pdf->Cell(0, 0, 'Controller of Examinations',0,0,'R');
                  $pdf->Image('F:/photos/SSN-COE-STAMP.jpg',183,255,14,14);
                  $pdf->Image('F:/photos/COE_signature.jpg',153,263,28);

  							 }
              }
  							$pdf->output($register_no.'.pdf','I');
}
}

 public function upload_revaluation_receipt($regno,$name,$mobile,$sem,$new_name, $filename,$cycle){
   $this->db->select('*');
   $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
   $query=$this->db->get('revaluation_details');
   if($query->num_rows()==1){
     $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
     $this->db->update('revaluation_details',array('filename'=>$new_name,'mobile'=>$mobile,'file'=>$filename,'status'=>0,'in_time'=>date("d-m-Y h:i:sa")));
   }else{
     $this->db->insert('revaluation_details',array('register_no'=>$regno,'name'=>$name,'mobile'=>$mobile,'semester'=>$sem,'filename'=>$new_name,'file'=>$filename,'status'=>0,'cycle'=>$cycle,'in_time'=>date("d-m-Y h:i:sa")));
   }

if($this->db->affected_rows() ==1){
   return array('result'=>true,'msg'=>'Revaluation Payment Receipt Uploaded Successfully');
 }else{
   return array('result'=>false,'msg'=>'Failed!');

 }
 }

 public function get_revaluation_data($register_no,$cycle){
   $current_date=date("d-m-Y");
   //$current_date='01-02-2024';
   if(strtolower(date("M", strtotime($cycle)))=='may') {
      $month='April / May' ;$mon2='AprilMay';
    }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
      $month='November / December';$mon2='NovDec';
    }
    $year  = date("Y", strtotime($cycle));
    $session=$month.' '.$year;
    $sno=1;
    $upload=false;
    $status=0;
    $student=$this->GM->get_student_info($register_no);
    $program=$student['program'];
    $regulation=$student['regulation'];
    $batch=$student['year_of_joining'];
    $table='';
    $table2='';
       $amt=700;
       $total=0;
       $count=0;
       $limit=0;

    $this->db->select('*');
    $this->db->where(array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle,'revaluation'=>1));
    $query=$this->db->get('revaluation');
  //  print_r($this->db->last_query());
    if($query->num_rows() >0){
      $row=$query->row();
      $semester=$row->semester;
      $psem=$semester;
      $sems=explode(",",$semester);
      $ksems='';
      for($i=0;$i<count($sems);$i++){
        $ksems.=$sems[$i].'_';
      }
      $this->session->set_userdata('fsem',substr($ksems,0,-1));
      $this->session->set_userdata('isem',$semester);
      $revaluation_startdate=$row->revaluation_startdate;
      $revaluation_enddate=$row->revaluation_enddate;
      $limit=$row->revaluation_max;

      $this->db->select('*');
      $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle,'semester'=>$psem));
      $query2=$this->db->get('revaluation_details');
    //  print_r($this->db->last_query());
      if($query2->num_rows() >0){
        $file=$query2->row()->filename;
        $status=$query2->row()->status;
        if($file !='' && $file !=NULL){
          $upload=true;
        }
      }
      if($status==1){
        $disabled='disabled';
      }else{
        $disabled='';
      }
    //  echo 'dis '.$disabled;
      if($current_date >=$revaluation_startdate && $current_date <=$revaluation_enddate){

        $this->db->select("b.semester,a.subject_code,a.subject_name,b.grade,a.subcat");
        $this->db->from('subject a');
        $this->db->join('photocopy_data b','a.subject_code=b.subject_code');
        $this->db->where(array('b.register_no' =>$register_no,'b.cycle'=>  $cycle));
        $this->db->where_in('b.semester',$sems);
        $this->db->order_by('b.semester desc,a.subject_code asc');
        $query13=$this->db->get()->result();
      //print_r($this->db->last_query());
        if(count($query13) >0){
          foreach($query13 as $row13){

            $semester     =$row13->semester;
            $subname      =$row13->subject_name;
            $subcode      =$row13->subject_code;
            $grade       =$row13->grade;

            $subcat       =$row13->subcat;
            if($subcat !='' || $subcat !=NULL) $subcat=strtolower($subcat);
            if($subcat =='tcpl50' || $subcat =='tcpt15' || $subcat =='tcpt25' || $subcat =='tcpt35'){
			   // if($subcat =='tcpl50' ){ //this line to be enabled for applying revaluation for tcpc courses other than tcpl50 course

            }else{
             $table2 .='<tr>';
             $table2 .='<td scope="row" data-label="S.No.">'.$sno.'</td>';
             $table2 .='<td data-label="Subject Code">'.$subcode.'</td>';
             $table2 .='<td   data-label="Subject Name">'.$subname.'</td>';
             $table2 .='<td  data-label="Semester">'.$semester.'</td>';
             $table2 .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
             $table2 .='</tr>';

              $table .='<tr>';
              $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
              $table .='<td data-label="Subject Code">'.$subcode.'</td>';
              $table .='<td   data-label="Subject Name">'.$subname.'</td>';
              $table .='<td  data-label="Semester">'.$semester.'</td>';
              $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
              $this->db->select('*');
              $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$semester));
              $query2=$this->db->get('revaluation_data');
              if($query2->num_rows()==1){
                  $total=$total+$amt;
                 $table .='<td data-label="Action"><input class="check form-control applied" type="checkbox"  name="applied['.$subcode.']"  data-toggle="tooltip" data-placement="left" title="Click to add" checked '.$disabled.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
                  $count++;
              }else{
                $table .='<td data-label="Action"><input class="check form-control applied" type="checkbox" name="applied['.$subcode.']"  data-toggle="tooltip" data-placement="left" title="Click to add" '.$disabled.'/><input class="subjects" type="hidden" name="subjects['.$subcode.']" value="'.$semester.'"/></td>';
              }

              $table .='</tr>';
            }


        }
      }
        if($sno >1){
          return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit,'display'=>$table2);

        }else{
            return array('result'=>false,'msg'=>'You are not eligible to apply for Revaluation in this cycle');
        }
        }else{
        //return array('result'=>false,'msg'=>'Sorry! revaluation apply closed');
          $this->db->select('*');
          $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle));
          //$this->db->where_in('semester',array($semester));
           $this->db->order_by('semester desc,subject_code asc');
          $query3=$this->db->get('revaluation_data');
          if($query3->num_rows() >0){
            $this->db->select("b.semester,a.subject_code,a.subject_name,b.grade");
            $this->db->from('subject a');
            $this->db->join('photocopy_data b','a.subject_code=b.subject_code');
            $this->db->where(array('b.register_no' =>$register_no,'b.cycle'=>  $cycle));
            $this->db->where_in('b.semester',$sems);
            $this->db->order_by('b.semester desc,a.subject_code asc');
            $query13=$this->db->get()->result();
          // print_r($this->db->last_query());
              if(count($query13) >0){
              foreach($query13 as $row13){
                $semester     =$row13->semester;
                $subname      =$row13->subject_name;
                $subcode      =$row13->subject_code;
                $grade        =$row13->grade;
                $this->db->select('*');
                $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$semester));
                $query2=$this->db->get('revaluation_data');
                if($query2->num_rows()==1){
                  $total=$total+$amt;
                  $table .='<tr>';
                  $table .='<td scope="row" data-label="S.No.">'.$sno++.'</td>';
                  $table .='<td data-label="Subject Code">'.$subcode.'</td>';
                  $table .='<td   data-label="Subject Name">'.$subname.'</td>';
                  $table .='<td  data-label="Semester">'.$semester.'</td>';
                  $table .='<td data-label="Grade" style="font-weight:bold;">'.$grade.'</td>';
                  $table .='<td sdata-label="Action"><input class="check form-control" type="checkbox" checked disabled/></td>';
                  $table .='</tr>';
                  $count++;
                }


            }

               return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit);
          }
            }else{
                return array('result'=>false,'msg'=>'You did not applied for revaluation in this cycle');
            }

      }

    }else{
      $this->db->select('*');
      $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle));
      $query2=$this->db->get('revaluation_details');
      if($query2->num_rows() >0){
        $file=$query2->row()->filename;
        $status=$query2->row()->status;
        if($file !='' && $file !=NULL){
          $upload=true;
        }
      }
      $this->db->select('*');
      $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle));
      //$this->db->where_in('semester',array($semester));
       $this->db->order_by('semester desc,subject_code asc');
      $query3=$this->db->get('revaluation_data');
      if($query3->num_rows() >0){
        $this->db->select("b.semester,a.subject_code,a.subject_name,b.grade,a.credits,b.result");
        $this->db->from('subject a');
        $this->db->join('photocopy_data b','a.subject_code=b.subject_code');
        $this->db->where(array('b.register_no' =>$register_no,'b.cycle'=>  $cycle));
       // $this->db->where_in('b.semester',$sems);
        $this->db->order_by('b.semester desc,a.subject_code asc');
        $query13=$this->db->get()->result();
      // print_r($this->db->last_query());
          if(count($query13) >0){
          foreach($query13 as $row13){
            $semester     =$row13->semester;
            $subname      =$row13->subject_name;
            $subcode      =$row13->subject_code;
            $grade        =$row13->grade;
            $credits      =$row13->credits;
            $result       =$row13->result;

            $this->db->select('*');
            $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$semester));
            $query2=$this->db->get('revaluation_data');
            if($query2->num_rows()==1){
                $total=$total+$amt;
              $table .='<tr>';
              $table .='<td>'.$sno++.'</td>';
              $table .='<td style="">'.$subcode.'</td>';
              $table .='<td  style="text-align:left;">'.$subname.'</td>';
              $table .='<td style="font-weight:bold;">'.$grade.'</td>';
                $table .='<td style="">'.$semester.'</td>';
               $table .='<td data-label="Action"><input class="check form-control" type="checkbox" checked disabled/></td>';
               $table .='</tr>';
               $count++;
            }


        }

        return array('result'=>true,'msg'=>$table,'count'=>$count,'total'=>$total,'amount'=>$amt,'upload'=>$upload,'status'=>$status,'limit'=>$limit);
      }
        }else{
            return array('result'=>false,'msg'=>'Revaluation closed');
        }

    }
  }

  public function apply_revaluation($regno,$sem,$subjects,$applied,$type,$cycle){
      if(!empty($applied)){
    $subs='';
    $exist=0;
    //var_dump($subjects);
    $count=0;
    foreach($subjects as $subcode =>$value) {
           if(isset($applied[$subcode])) {
                $subs.=$subcode.',';
                $exist=1;
                $this->db->select('*');
                $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
                $query=$this->db->get('revaluation_data');
                if($query->num_rows()==1){
                  $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
                  $this->db->update('revaluation_data',array('in_time'=>date("d-m-Y h:i:sa")));
                }else{
                  $this->db->insert('revaluation_data',array('register_no'=>$regno,'subject_code'=>$subcode,'semester'=>$value,'cycle'=>$cycle,'in_time'=>date("d-m-Y h:i:sa")));
                }
              $count++;
         }else{
           $this->db->select('*');
           $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
           $query=$this->db->get('revaluation_data');
           if($query->num_rows()==1){
           $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'cycle'=>$cycle,'semester'=>$value));
            $this->db->delete('revaluation_data');

          }
         }
    }
//echo  $subs;
  if($type=='save'){
    $status=0;
  }else if($type=='confirm'){
    $status=1;
  }
    $this->db->select('*');
    $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
    $query=$this->db->get('revaluation_details');
    if($query->num_rows()==1){
      $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle,'semester'=>$sem));
      $this->db->update('revaluation_details',array('subject_code'=>substr($subs,0,-1),'no_of_subjects'=>$count,'status'=>$status,'in_time'=>date("d-m-Y h:i:sa")));
    } //else{
      //$this->db->insert('revaluation_details',array('register_no'=>$regno,'subject_code'=>substr($subs,0,-1),'semester'=>$sem,'status'=>$status,'cycle'=>$cycle,'in_time'=>date("d-m-Y h:i:sa")));
  //  }

  if($this->db->affected_rows() > 0){
    return array('result'=>true,'msg'=>'Revaluation applied successfully');
  }else{
    return array('result'=>false,'msg'=>'Failed to apply Revaluation!');

  }
}else{
    $semester=explode(",",$sem);
    $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
    $this->db->where_in('semester',$semester);
    $query=$this->db->delete('revaluation_data');

    $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
    $this->db->where('semester',$sem);
    $this->db->update('revaluation_details',array('subject_code'=>NULL));
//print_r($this->db->last_query());
    return array('result'=>true);
  }

}
public function endsem_results_pdf($register_no, $cycle) {
    // ------------------------------
    // 1. Basic validation & student info
    // ------------------------------
    $student = $this->GM->get_student_info($register_no);
    if (!$student) {
        show_error('Student not found', 404);
    }

    $program = $student['program'];
    $degree  = $student['degree'];
    $regulation = $student['regulation'];

    // Max semester
    $this->db->select('MAX(semester) as sem');
    $this->db->where('register_no', $register_no);
    $query = $this->db->get('student_course_registration');
    $sem = ($query->num_rows() > 0) ? $query->row()->sem : null;

    // ------------------------------
    // 2. Check published results
    // ------------------------------
    if ($sem == 1) {
        $result = $this->GM->get_esem_result_publish($program, $student['year_of_joining'], NULL, $cycle);
    } else {
        $result = $this->GM->get_esem_result_publish($program, $student['year_of_joining'], $student['section'], $cycle);
    }

    if (!$result) {
        echo "<script>alert('Access Denied - Results not published')</script>";
        return;
    }

    // ------------------------------
    // 3. Session flags
    // ------------------------------
    $_SESSION['cycle'] = $cycle;
    $_SESSION['student_result'] = TRUE;
    $_SESSION['student_reval_result'] = FALSE;
    $_SESSION['absentees_statement'] = FALSE;
    $_SESSION['daywise_abstract_statement'] = FALSE;
    $_SESSION['consolidated_absentees_statement'] = FALSE;
    $_SESSION['despatch_answer_packets'] = FALSE;
    $_SESSION['central_valuation'] = FALSE;

    // ------------------------------
    // 4. PDF library setup
    // ------------------------------
    if (!defined('FPDF_FONTPATH')) {
        define('FPDF_FONTPATH', APPPATH . 'plugins/font/');
    }
    require(APPPATH . 'plugins/fpdf.php');
    require(APPPATH . 'plugins/mc_table.php');
    require(APPPATH . 'plugins/rotate.php');
    require(APPPATH . 'plugins/pdf0.php');

    $dateObj = new DateTime($cycle);
    $month = ($dateObj->format('M') == 'May') ? 'April / May' : 'November / December';
    $mon2  = ($dateObj->format('M') == 'May') ? 'AprilMay' : 'NovDec';
    $year  = $dateObj->format('Y');
    $session2 = $month . ' ' . $year;

    // ------------------------------
    // 5. Withheld status
    // ------------------------------
    $wh = $this->GM->withheld($register_no, $cycle);
    $witheld_status = $wh['wh_status'];
    $wh_cat = $wh['wh_cat'];

    // ------------------------------
    // 6. Main query – with distinct()
    // ------------------------------
    $this->db->distinct();
    $this->db->select('a.subject_code, a.subject_name, b.semester, d.grade');
    $this->db->from('subject a');
    $this->db->join('student_course_registration b', 'a.subject_code = b.subject_code');
    $this->db->join('mapping c', 'b.registration_id = c.registration_id');
    $this->db->join('marks d', 'c.dummyno = d.dummyno');
    $this->db->where([
        'b.register_no' => $register_no,
        'c.exam_registration_date' => $cycle
    ]);
    $this->db->order_by('b.semester DESC, a.subject_code ASC');
    $main_subjects = $this->db->get()->result();

    if (empty($main_subjects)) {
        echo "<script>alert('No results found for this student')</script>";
        return;
    }

    // ------------------------------
    // 7. Fetch elective replacements – FIXED distinct() usage
    // ------------------------------
    $electives_to_add = [];

    // Helper to get elective grade
    $getElectiveGrade = function($subcode) use ($register_no, $cycle, $regulation, $witheld_status, $wh_cat) {
        $this->db->select('d.grade, a.subject_name');
        $this->db->from('subject a');
        $this->db->join('student_course_registration b', 'a.subject_code = b.subject_code');
        $this->db->join('mapping c', 'b.registration_id = c.registration_id');
        $this->db->join('marks d', 'c.dummyno = d.dummyno');
        $this->db->where([
            'b.register_no' => $register_no,
            'b.subject_code' => $subcode,
            'c.exam_registration_date <=' => $cycle,
            'd.gradepoint >=' => 5
        ]);
        $this->db->where_not_in('d.grade', ['RA','W','SA','AB']);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            $row = $q->row();
            $grade = $row->grade;
            if ($regulation >= 2021 && $grade == 'RA') $grade = 'U';
            if ($witheld_status == 1) $grade = $wh_cat;
            return ['grade' => $grade, 'name' => $row->subject_name];
        }
        return null;
    };

    // Programs: 1001,1002,3001,3002,3003,5001,1003,5002 -> semester 8
    if (in_array($program, [1001,1002,3001,3002,3003,5001,1003,5002])) {
        $this->db->distinct();
        $this->db->select('b.replacement as subject_code');
        $this->db->from('electives b');
        $this->db->where('b.register_no', $register_no);
        $elective_codes = $this->db->get()->result();
        foreach ($elective_codes as $ec) {
            $data = $getElectiveGrade($ec->subject_code);
            if ($data) {
                $electives_to_add[] = [
                    'subject_code' => $ec->subject_code,
                    'subject_name' => $data['name'],
                    'grade' => $data['grade'],
                    'semester' => 8
                ];
            }
        }
    } elseif ($program == 7001) {
        // Semester 10
        $this->db->distinct();
        $this->db->select('b.replacement as subject_code');
        $this->db->from('electives b');
        $this->db->where('b.register_no', $register_no);
        $elective_codes = $this->db->get()->result();
        foreach ($elective_codes as $ec) {
            $data = $getElectiveGrade($ec->subject_code);
            if ($data) {
                $electives_to_add[] = [
                    'subject_code' => $ec->subject_code,
                    'subject_name' => $data['name'],
                    'grade' => $data['grade'],
                    'semester' => 10
                ];
            }
        }
    } elseif ($program == 8001) {
        // Semester 4
        $this->db->distinct();
        $this->db->select('b.replacement as subject_code');
        $this->db->from('electives b');
        $this->db->where('b.register_no', $register_no);
        $elective_codes = $this->db->get()->result();
        foreach ($elective_codes as $ec) {
            $data = $getElectiveGrade($ec->subject_code);
            if ($data) {
                $electives_to_add[] = [
                    'subject_code' => $ec->subject_code,
                    'subject_name' => $data['name'],
                    'grade' => $data['grade'],
                    'semester' => 4
                ];
            }
        }
    }

    // ------------------------------
    // 8. Merge main subjects + electives, avoid duplicates
    // ------------------------------
    // ------------------------------
// 8. Merge main subjects + electives, avoid duplicates
// ------------------------------
$all_subjects = [];
$processed_codes = [];

// Main subjects (already have correct keys: 'semester', 'code', 'name', 'grade')
foreach ($main_subjects as $subj) {
    $code = $subj->subject_code;
    if (in_array($code, $processed_codes)) continue;
    $processed_codes[] = $code;
    $grade = $subj->grade;
    if ($regulation >= 2021 && $grade == 'RA') $grade = 'U';
    if ($witheld_status == 1) $grade = $wh_cat;
    $all_subjects[] = [
        'semester' => $subj->semester,
        'code'     => $code,
        'name'     => $subj->subject_name,
        'grade'    => $grade
    ];
}

// Electives – unify keys to match main subjects
foreach ($electives_to_add as $elective) {
    $code = $elective['subject_code'];  // original key
    if (!in_array($code, $processed_codes)) {
        $all_subjects[] = [
            'semester' => $elective['semester'],
            'code'     => $code,
            'name'     => $elective['subject_name'],
            'grade'    => $elective['grade']
        ];
        $processed_codes[] = $code;
    }
}

// Sort safely: semester descending, then subject code ascending
usort($all_subjects, function($a, $b) {
    // Compare semester (descending)
    if ($a['semester'] != $b['semester']) {
        return $b['semester'] - $a['semester'];
    }
    // Compare subject codes (ascending), with null fallback
    $codeA = $a['code'] ?? '';
    $codeB = $b['code'] ?? '';
    return strcmp($codeA, $codeB);
});

    // ------------------------------
    // 9. Generate PDF
    // ------------------------------
    ob_start();
    $pdf = new PDF('P', 'mm', 'A4');
    $pdf->SetTitle($register_no . ' - Provisional Results of ' . $session2 . ' End Semester Examinations');
    $pdf->SetMargins(6, 2, 6, 2);
    $pdf->AliasNbPages();

    $new_page = TRUE;
    $sno = 1;

    foreach ($all_subjects as $item) {
        if ($new_page) {
            $new_page = FALSE;
            $pdf->AddPage();
            $pdf->Image(base_url().'assets/images/ssn_logo3.png', 17, 16, 22, 14);
            $pdf->SetY(6);
            $pdf->SetFont('Times', 'B', 16);
            $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
            $pdf->Ln(6);
            $pdf->SetFont('Times', '', 12);
            $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
            $pdf->Ln(8);
            $pdf->SetFont('Times', 'B', 15);
            $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
            $pdf->Ln(8);
            $pdf->SetFont('Times', 'B', 14);
            $pdf->Cell(0, 10, 'Provisional Results of '.$session2.' End Semester Examinations', 0, 0, 'C');
            $pdf->Ln(15);
            $pdf->SetX(10);
            $pdf->SetFont('Times', '', 11);
            $pdf->SetWidths(array(57,133));
            $pdf->SetAligns(array('L','L'));
            $pdf->Row(array('Degree & Branch', $student['dept']));
            $pdf->SetX(10);
            $pdf->Row(array('Register Number', $register_no));
            $pdf->SetX(10);
            $pdf->Row(array('Name', $student['name']));
            $pdf->Ln(3);
            $pdf->SetX(10);
            $pdf->SetFont('Times', 'B', 11);
            $pdf->SetWidths(array(12,20,25,110,23));
            $pdf->SetAligns(array('C','C','C','C','C'));
            $pdf->Row(array('S.No.','Semester','Subject Code','Subject Name','Grade'));
        }

        $pdf->SetX(10);
        $pdf->SetFont('Times', '', 11);
        $pdf->SetWidths(array(12,20,25,110,23));
        $pdf->SetAligns(array('C','C','C','L','C'));
        $pdf->Row(array($sno++, $item['semester'], $item['code'], $item['name'], $item['grade']));

        if ($pdf->GetY() > 220) {
            $new_page = TRUE;
        }
    }

    if (ob_get_length()) ob_end_clean();
    $pdf->Output($register_no . '.pdf', 'I');
}
public function result_viewed($regno,$cycle,$tab){
     $this->db->select('register_no,view_count');
     $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
     $query=$this->db->get($tab);
     if($query->num_rows() >0){
       $count=$query->row()->view_count;
       $udata=array('view_count'=>$count+1, 'modified_time'=>date("Y-m-d H:i:s"));
       $this->db->set($udata);
       $this->db->where(array('register_no'=>$regno,'cycle'=>$cycle));
       $this->db->update($tab);
     }else{
       $this->db->insert($tab,array('register_no'=>$regno,'cycle'=>$cycle,'view_count'=>1,'in_time'=>date("Y-m-d H:i:s"),'modified_time'=>date("Y-m-d H:i:s")));
     }

 }
public function get_registered_subjects($regno, $cycle) {

    $table = '<table class="table table-condensed table-bordered table-responsive table-hover" id="subjectTable">
        <thead>
            <tr>
                <th class="col-sm-1">S.No.</th>
                <th class="col-sm-2">Course Code</th>
                <th class="col-sm-4">Course Name</th>
                <th class="col-sm-1">Type</th>
                <th class="col-sm-1">Regular / Arrear</th>
                <th class="col-sm-1">Exam Fee (₹)</th>
            </thead>
        <tbody>';

    $sno = 1;
    $total_fees = 0;
    $processed_subjects = array();

    
    $this->db->select('program'); // change column if needed
    $this->db->from('student'); // change table if needed
    $this->db->where('register_no', $regno);
    $student = $this->db->get()->row();

    $program = $student->program ?? '';

    
    $fee_per_subject = $this->getFeePerSubject($program);

    
    $this->db->select('a.subject_code, a.subject_name, a.type');
    $this->db->from('subject a');
    $this->db->join('student_course_registration b', 'a.subject_code = b.subject_code');
    $this->db->where(array(
        'b.register_no' => $regno,
        'b.registration_date' => $cycle
    ));
    $this->db->order_by('b.subject_code', 'asc');
    $regular_query = $this->db->get();

    if($regular_query->num_rows() > 0) {
        foreach($regular_query->result() as $row) {
            $displayType = $this->getDisplayType($row->type);
            $total_fees += $fee_per_subject;
            $processed_subjects[] = $row->subject_code;

            $table .= '<tr>';
            $table .= '<td>' . $sno++ . '</td>';
            $table .= '<td>' . $row->subject_code . '</td>';
            $table .= '<td style="text-align:left;">' . $row->subject_name . '</td>';
            $table .= '<td>' . $displayType . '</td>';
            $table .= '<td>Regular</td>';
            $table .= '<td class="text-right">₹ ' . number_format($fee_per_subject) . '</td>';
            $table .= '</tr>';
        }
    }

    
    $this->db->select('c.subject_code, s.subject_name, s.type');
    $this->db->from('mapping m');
    $this->db->join('student_course_registration c', 'm.registration_id = c.registration_id');
    $this->db->join('subject s', 'c.subject_code = s.subject_code');
    $this->db->where('c.register_no', $regno);
    $this->db->where('m.exam_registration_date', $cycle);
    $this->db->group_by('c.subject_code');
    $this->db->order_by('c.subject_code', 'asc');
    $arrear_query = $this->db->get();

    $arrear_count = 0;

    if($arrear_query->num_rows() > 0) {
        foreach($arrear_query->result() as $arrear) {
            if(!in_array($arrear->subject_code, $processed_subjects)) {
                $displayType = $this->getDisplayType($arrear->type);
                $total_fees += $fee_per_subject;
                $arrear_count++;

                $table .= '<tr>';
                $table .= '<td>' . $sno++ . '</td>';
                $table .= '<td>' . $arrear->subject_code . '</td>';
                $table .= '<td style="text-align:left;">' . $arrear->subject_name . '</td>';
                $table .= '<td>' . $displayType . '</td>';
                $table .= '<td>Arrear</td>';
                $table .= '<td class="text-right">₹ ' . number_format($fee_per_subject) . '</td>';
                $table .= '</tr>';
            }
        }
    }

   
    if($sno > 1) {
        $regular_count = $regular_query->num_rows();

        $table .= '<tr style="background-color: #e9ecef; font-weight: bold;">';
        $table .= '<td colspan="5" class="text-right"><strong>Total Exam Fees</strong></td>';
        $table .= '<td class="text-right"><strong>₹ ' . number_format($total_fees) . '</strong></td>';
        $table .= '</tr>';

        
        $table .= '<tr style="background-color: #f8f9fa;">';
        $table .= '<td colspan="6" class="text-muted" style="font-size: 13px;">';
        $table .= '<i class="fas fa-info-circle"></i> ';
        $table .= 'Total Subjects: ' . ($sno-1) . ' | ';
        $table .= 'Regular: ' . $regular_count . ' | ';
        $table .= 'Arrear: ' . $arrear_count . ' | ';
        $table .= 'Fee per Subject: ₹ ' . number_format($fee_per_subject);
        $table .= '</td>';
        $table .= '</tr>';

    } else {
        $table .= '<tr><td colspan="6" class="text-center">No subjects registered for this cycle</td></tr>';
    }

    $table .= '</tbody></table>';

    return array('result' => true, 'msg' => $table);
}

private function getDisplayType($type) {
    if(preg_match('/^lit(\d+)$/i', $type)) {
        return 'TCPC';
    } else if(strtolower($type) == 'tcpc' || strtolower($type) == 'tcp') {
        return 'TCPC';
    } else if(strtolower($type) == 'theory') {
        return 'Theory';
    } else if(strtolower($type) == 'lab') {
        return 'Lab';
    } else if(strtolower($type) == 'vac') {
        return 'VAC';
    } else if(strtolower($type) == 'ncc') {
        return 'NCC';
    } else {
        return ucfirst($type);
    }
}
private function getFeePerSubject($program) {
    if (in_array($program, ['1000', '1001', '1002','1003','3001','3002','3003','5001','5002'])) {
        return 600; // UG
    } else if (in_array($program, ['2001','2002','2003','4001','4002','4003','4004','4005','6001','6002','7001','8001'])) {
        return 700; // PG
    }
    return 600; // default
}

}
