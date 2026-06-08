<?php
class Result_Analysis_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Staff_model', 'SM');
        $this->load->model('General_model', 'GM');
    }
    /*public function result_analysis_data($cycle,$regulation,$branch,$batch,$sem,$option,$voption,$ksubjects){

      //if($status==1){
        ob_start();
       define('FPDF_FONTPATH',APPPATH .'plugins/font/');
       require(APPPATH .'plugins/fpdf.php');
       require(APPPATH .'plugins/mc_table.php');
       require(APPPATH .'plugins/rotate.php');
       require(APPPATH .'plugins/pdf_result.php');
       $table = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive"  cellspacing="0" cellpadding="16" border="1" width="100%" id="slist">';

        $session2=date("M", strtotime($cycle));
        if(strtolower($session2)=='may') $month='April / May';
        if(strtolower($session2)=='nov') $month='November / December';
        $year2  = date("Y", strtotime($cycle));
        $session2   = $month.' '.$year2;
        $br=$this->GM->get_branch_info($branch);
        $program=$branch;
       $pdf = new PDF('L','mm', array(297,594));
        $pdf->SetTitle($br['degree'].' '.$br['programname'].' Semester '.$sem.' Result Analysis Data -'.$session2);
        $pdf->SetMargins(6, 2, 6, 2);
         $pdf->AliasNbPages();

         $sectionarr=array();
         if($sem==1){
           if($program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
            $program2=$program;  $program=1000;
             }else{
               $program2=1000;
               }
           }
         if($program==1000 && $sem==1){
           if($program2==1000){
             $this->db->select('distinct(section_I) as section');
             $this->db->where(array('year_of_joining'=>$batch,'status'=>'active'));
              $this->db->where_in('program', array(1001,1002,1003,3001,3002,3003,5001,5002));
              $this->db->where('section_I is not null');
              $this->db->order_by('section_I');
             $sql=$this->db->get('student');
             }else{
               $this->db->select('distinct(section) as section');
               $this->db->where(array('year_of_joining'=>$batch,'status'=>'active'));
                $this->db->where_in('program', array($program2));
                $this->db->where('section is not null');
                $this->db->order_by('section');
               $sql=$this->db->get('student');
               }

         }else{
            $this->db->select('distinct(section)');
           $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'status'=>'active'));
            $this->db->where_in('section', array('A','B','C'));
           $sql=$this->db->get('student');
           }
     //   print_r($this->db->last_query());
        $section='';
        $var=0;
        if($sql->num_rows() >0){
          $num=0;

          $var=$sql->num_rows();
          foreach ($sql->result() as $srow) {
            if($srow->section !='' && $srow->section !=NULL){
              $sectionarr[]=$srow->section;
              $num++;
                    if($var-1==$num){
                    $section.= $srow->section.' & ';
                  }else{
                    $section.=$srow->section.' , ';
                  }
              }

          }
          $section=substr($section,0,-2);
          }else{
              $section='-';
            }
         if($var==1){
           $section='-';
           }


             $this->db->select('duration_in_yrs');
             $this->db->where("program_id", $program);
             $sql2=$this->db->get('program');
             $srow2=$sql2->row();
             $to=$batch + $srow2->duration_in_yrs;
             $sbatch=$batch.' - '.$to;


             $month=date("m",strtotime($cycle));
             $year=date("Y",strtotime($cycle));
             if(substr($month, 0, 1)==0){
               $month=substr(date("m",strtotime($cycle)),1);
             }
             if($month >=1 && $month <=6){
                 $year=$year-1;
                 $y=substr($year,-2);
                 $y=$y+1;
                 $mid=$year.'-'.$y;
             }else{
                 $y=substr($year,-2);
                 $y=$y+1;
                 $mid=$year.'-'.$y;
             }
             $academic_year=$mid;
             $s_core=$s_oe=0;
             if($option==0){
               $dbtab='valuation1 c';
               $valuation=' (BEFORE REVALUATION)';
               }else{
                 $dbtab='marks c';
                 $valuation=' (AFTER REVALUATION)';
                 }

            $subjects_core=$subjects_oe=$subjects_credit=$subject_details=array();

          if($voption==1){
              if($sem==1 && $program==1000){
              $this->db->select('distinct(a.subcode)');
              $this->db->from('sublink a');
              $this->db->join('subject b','a.subcode=b.subject_code');
              $this->db->where(array('a.batch'=>$batch,'a.cycle'=>$cycle,'a.sem'=>$sem,'a.program'=>1000,'a.subtype'=>0,'b.regulation'=>$regulation));
             if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                $this->db->where('b.subject_code',$ksubjects);
                }
              $this->db->where_not_in('b.type',array('online course','ncc','vac'));
              $this->db->order_by('a.subcode');
              $sql3=$this->db->get();
              }else{
                $this->db->select('distinct(a.subcode)');
                $this->db->from('sublink a');
                $this->db->join('subject b','a.subcode=b.subject_code');
                $this->db->where(array('a.batch'=>$batch,'a.program'=>$branch,'a.cycle'=>$cycle,'a.sem'=>$sem,'a.subtype'=>0,'b.regulation'=>$regulation));
               if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                  $this->db->where('b.subject_code',$ksubjects);
                  }
                $this->db->where_not_in('b.type',array('online course','ncc','vac'));
                $this->db->order_by('a.subcode');
                $sql3=$this->db->get();
                }
               //  echo $this->db->last_query();
             // exit();
             if($sql3->num_rows() >0){
                 foreach ($sql3->result() as $srow3) {
                   $staffname='';
                   $s_core++;
                   $subjects_core[]=$srow3->subcode;
                   $subs=$this->GM->get_subject_info($srow3->subcode);
                   $this->db->select('distinct(a.staffid)');
                   $this->db->from('staff a');
                   $this->db->join('sublink b','a.staffid=b.staffid');
                   if($sem==1 && $program==1000){
                     $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>1000,'cycle'=>$cycle));
                     }else{
                       $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>$branch,'cycle'=>$cycle));
                       }

                   $ksql1=$this->db->get();
                   if($ksql1->num_rows() > 0){
                     foreach ($ksql1->result() as $krow1) {
                       $sid=$krow1->staffid;
                       $sdetail=$this->GM->get_staff_info($sid);
                      $staffname.='Dr. '.$sdetail['staffname'].', ';
                     }
                     }
                     $subject_details[$srow3->subcode]['subname']=$subs['subname'];
                     $subject_details[$srow3->subcode]['faculties']=substr($staffname,0,-2);
                   $subjects_credit[$srow3->subcode]['credits']= $subs['credit'];
                 }
               }

               if($sem==1 && $program==1000){
               $this->db->select('distinct(a.subcode),d.credits');
               $this->db->from('sublink a');
               $this->db->join('student_course_registration b','a.subcode=b.subject_code');
               $this->db->join('student c','b.register_no=c.register_no');
               $this->db->join('subject d','d.subject_code=b.subject_code');
               $this->db->where(array('c.year_of_joining'=>$batch,'b.semester'=>$sem,'a.program'=>1000,'a.cycle'=>$cycle,'a.subtype'=>1,'d.regulation'=>$regulation));
              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                 $this->db->where('b.subject_code',$ksubjects);
                 }
               $this->db->order_by('a.subcode');
               $sql4=$this->db->get();
               }else{
                 $this->db->select('distinct(a.subcode),d.credits');
                 $this->db->from('sublink a');
                 $this->db->join('student_course_registration b','a.subcode=b.subject_code');
                 $this->db->join('student c','b.register_no=c.register_no');
                 $this->db->join('subject d','d.subject_code=b.subject_code');
                 $this->db->where(array('c.year_of_joining'=>$batch,'a.program'=>$program,'b.semester'=>$sem,'a.cycle'=>$cycle,'a.subtype'=>1,'d.regulation'=>$regulation));
                if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                   $this->db->where('b.subject_code',$ksubjects);
                   }
                  $this->db->group_by('d.subject_code');
                 $this->db->order_by('a.subcode');
                 $sql4=$this->db->get();
                 }

                 // echo $this->db->last_query();
              //exit();
               if($sql4->num_rows() >0){
                   foreach ($sql4->result() as $srow4 ){
                     $s_oe++;
                     $subjects_oe[]=$srow4->subcode;
                     $subjects_credit[$srow4->subcode]['credits']= $srow4->credits;
                   }
                 }


             // echo $this->db->last_query();
              //exit();


           }else{
             if($sem==1 && $program==1000){
               $this->db->select('distinct(a.subcode)');
               $this->db->from('sublink a');
               $this->db->join('subject b','a.subcode=b.subject_code');
               $this->db->where(array('a.batch'=>$batch,'a.cycle'=>$cycle,'a.sem'=>$sem,'a.program'=>1000,'b.regulation'=>$regulation));
              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                 $this->db->where('b.subject_code',$ksubjects);
                 }
               $this->db->where_not_in('b.type',array('online course','ncc','vac'));
               $this->db->order_by('a.subcode');
               $sql3=$this->db->get();
               //print_r($this->db->last_query());
               }else{
                 $this->db->select('distinct(a.subcode)');
                 $this->db->from('sublink a');
                 $this->db->join('subject b','a.subcode=b.subject_code');
                 $this->db->where(array('a.batch'=>$batch,'a.program'=>$branch,'a.cycle'=>$cycle,'a.sem'=>$sem,'b.regulation'=>$regulation));
                if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                   $this->db->where('b.subject_code',$ksubjects);
                }
                 $this->db->where_not_in('b.type',array('online course','ncc','vac'));
                 $this->db->order_by('a.subcode');
                 $sql3=$this->db->get();
                 }

             if($sql3->num_rows() >0){
                 foreach ($sql3->result() as $srow3) {
                   $staffname='';
                   $s_core++;
                   $subjects_core[]=$srow3->subcode;
                   $subs=$this->GM->get_subject_info($srow3->subcode);
                   $this->db->select('distinct(a.staffid)');
                   $this->db->from('staff a');
                   $this->db->join('sublink b','a.staffid=b.staffid');
                   if($sem==1 && $program==1000){
                       $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>1000,'cycle'=>$cycle));
                     }else{
                       $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>$branch,'cycle'=>$cycle));
                     }

                   $ksql1=$this->db->get();
                   if($ksql1->num_rows() > 0){
                     foreach ($ksql1->result() as $krow1) {
                       $sid=$krow1->staffid;
                       $sdetail=$this->GM->get_staff_info($sid);
                      $staffname.='Dr. '.$sdetail['staffname'].', ';
                     }
                     }
                     $subject_details[$srow3->subcode]['subname']=$subs['subname'];
                     $subject_details[$srow3->subcode]['faculties']=substr($staffname,0,-2);
                   $subjects_credit[$srow3->subcode]['credits']= $subs['credit'];
                 }
               }
             }
           //  var_dump($subjects_core);
          // var_dump( $subjects_oe);
             $rank=1;

         $students=$d=$stud_result=$subavg=$secarray=array();
            $sumraCount=array();
            $stotal=$spass=0;
                $regd=$appd=$passed=$ab=$failed=array();
                $gpa9=$gpa85=$gpa8=$gpa75=$gpa7=$gpa65=$gpa6=$gpa55=$gpa5=0;
                $ra0=$ra1=$ra2=$ra3=$ra4=$ra5=$ra6=$ra7=$ra8=$ra9=0;
                $OG=$APG=$AG=$BPG=$BG=$CG=$SA=$WD=array();
                if($program==1000 && $sem==1){
                  $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section_I as section');
                  $this->db->from('student a');
                  $this->db->join('student_course_registration b','a.register_no=b.register_no');
                  if($program2==1000){
                    $this->db->where(array('a.year_of_joining'=>$batch,'a.status'=>'active','b.registration_date'=>$cycle));
                   $this->db->where_in('a.program', array(1001,1002,1003,3001,3002,3003,5001,5002));
                    }else{
                      $regno='3122'.substr($batch,-2).$program2;
                     $this->db->where(array('a.year_of_joining'=>$batch,'a.status'=>'active','b.registration_date'=>$cycle));
                       $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
                      }

                  $this->db->order_by('a.section_I asc,a.register_no asc');
                  $query2=$this->db->get();
                  }else{

                    $this->db->select('distinct(a.register_no),a.name,a.regulation,a.year_of_joining,a.program,a.section');
                    $this->db->from('student a');
                    $this->db->join('student_course_registration b','a.register_no=b.register_no');
                    $this->db->where(array('a.year_of_joining'=>$batch,'a.program'=>$branch,'a.status'=>'active','b.registration_date'=>$cycle));
                   // $this->db->where_in('admission_mode',array('regular','Lateral'));
                 //  $this->db->where('a.register_no',3122223002001);
                    $query2=$this->db->get();
                    }
               //   print_r($this->db->last_query());

               if($query2->num_rows() >0){
                 foreach($query2->result() as $row2){

                     $register_no    =trim($row2->register_no);
                     $name           =trim($row2->name);
                     $studsection    =trim($row2->section ?? '');
                     $regulation     =$row2->regulation;
                     $max_oe         =0;
                     $this->db->select("*");
                     $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle,'status'=>2));
                     $dnosql=$this->db->get('dummyno');
                     if($dnosql->num_rows() >0){
                       $dbtab='marks c';
                       }
                       //$witheld=FALSE;
                      // $wh=$this->GM->withheld($register_no,$cycle);
                    //   if($wh['wh_status'] ==1){
                      //   $witheld=TRUE;
                      //   }
                      //  if($witheld ==FALSE){

                      $notexist=FALSE;
                      $credits_registered=0;
                      $credits_earned=0;
                      $gradepoints_earned=0;
                      $raCount=0;
                      $cgpa=0;
                      $stud_oe_subs=array();
                        $this->db->select('distinct(a.subcode)');
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code');
                        $this->db->join('student c','b.register_no=c.register_no');
                        $this->db->join('subject d','d.subject_code=b.subject_code');
                         if( $studsection !='' &&  $studsection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=> $studsection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));

                         }

                        $this->db->order_by('a.subcode');
                        $ksql4=$this->db->get();
                        if($ksql4->num_rows() >0){
                            foreach ($ksql4->result() as $ksrow4 ){
                              $stud_oe_subs[]=$ksrow4->subcode;
                            }
                          }

                      // echo $this->db->last_query();
                      // exit();
                      $credits_registered= $this->GM->get_registered_credits_sem($register_no,$sem);
                      //print_r($this->db->last_query());
                      $this->db->select("distinct(a.subject_code)");
                     $this->db->from('student_course_registration a');
                     $this->db->join('mapping b','a.registration_id=b.registration_id');
                     $this->db->join($dbtab,'b.dummyno=c.dummyno');
                     $this->db->join('subject d','a.subject_code=d.subject_code');
                     $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                     $this->db->where_in('c.grade',array('RA','SA','AB'));
                     $this->db->where_not_in('d.type',array('online course','ncc','vac','project','lab'));
                     $query4=$this->db->get();
                     $raCount=$query4->num_rows();

                     $this->db->select("distinct(a.subject_code)");
                    $this->db->from('student_course_registration a');
                    $this->db->join('mapping b','a.registration_id=b.registration_id');
                    $this->db->join('marks c','b.dummyno=c.dummyno');
                    $this->db->join('subject d','a.subject_code=d.subject_code');
                    $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                    $this->db->where_in('c.grade',array('RA','SA','AB'));
                    $this->db->where_in('d.type',array('project','lab'));
                    $query4=$this->db->get();
                    $raCount=$raCount+$query4->num_rows();


                    $this->db->select("distinct(a.subject_code)");
                   $this->db->from('student_course_registration a');
                   $this->db->join('mapping b','a.registration_id=b.registration_id');
                   $this->db->join('marks c','b.dummyno=c.dummyno');
                   $this->db->join('subject d','a.subject_code=d.subject_code');
                   $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                   $this->db->where_in('c.grade',array('RA','SA','AB'));
                   $this->db->where_in('d.subcat',array('tcpl50'));
                   $mquery4=$this->db->get();
                   $raCount=$raCount+$mquery4->num_rows();
                    $sumraCount[$register_no]=$raCount;


                       /*   if($voption==1){
                        $this->db->select("b.subject_code,c.dummyno");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                       // $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($studsection !='' &&  $studsection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=> $studsection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
                          //echo $this->db->last_query();
                         //exit();
                          }else{ //hide

                                $this->db->select("a.subject_code,b.dummyno");
                        $this->db->from('student_course_registration a');
                        $this->db->join('mapping b','a.registration_id=b.registration_id');
                      //  $this->db->join('marks c','b.dummyno=c.dummyno');
                        $this->db->join('subject d','a.subject_code=d.subject_code');
                        $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                        if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('d.subject_code',$ksubjects);
                           }
                        // $this->db->where_not_in('c.grade',array('W','SA','AB'));
                        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
                        $query6=$this->db->get();
                         // }

                      //  echo $this->db->last_query();
                        // exit();
                      // print_r($this->db->last_query());
                        if($query6->num_rows() >0){
                        foreach ($query6->result() as $row6) {
                         // if(in_array($row6->subject_code, $subjects_oe)) {
                            //$subject='OE/Hons./Minor';
                         // }else{
                            $subject=$row6->subject_code;
                            $dummyno=$row6->dummyno;
                           // }

                        $this->db->select("e.credits as credits_earned, (gradepoint * e.credits) as gradepoints_earned,gradepoint,grade,result,a.flag");
                        $this->db->from('student_course_registration a');
                        $this->db->join('mapping b','a.registration_id=b.registration_id');
                        if($option==0){
                          $this->db->join('marks d','b.dummyno=d.dummyno');
                        }else{
                             $this->db->join($dbtab,'b.dummyno=c.dummyno');
                        }

                        $this->db->join('subject e','a.subject_code=e.subject_code');
                        $this->db->where(array('b.dummyno' =>$dummyno));
                        $query61=$this->db->get();
                       // echo $this->db->last_query();exit();
                        if($query61->num_rows() >0){
                         $row61=$query61->row();
                          $regd[$subject][]=$register_no;

                          if(strtolower($row61->result=='pass') && $row61->gradepoint >=5){
                            //$mst.=$subject.',';
                             if($row61->grade=='O') $OG[$subject][]=$register_no;
                             if($row61->grade=='A+') $APG[$subject][]=$register_no;
                             if($row61->grade=='A') $AG[$subject][]=$register_no;
                             if($row61->grade=='B+') $BPG[$subject][]=$register_no;
                             if($row61->grade=='B') $BG[$subject][]=$register_no;
                             if($row61->grade=='C') $CG[$subject][]=$register_no;
                              $flag=$row61->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row61->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row61->gradepoints_earned;
                            }
                            $subavg[$subject][]=$row61->gradepoints_earned/$row61->credits_earned;
                            $passed[$subject][]=$register_no;
                             $appd[$subject][]=$register_no;
                            }else if(strtolower($row61->result=='fail')){
                              $failed[$subject][]=$register_no;
                               $appd[$subject][]=$register_no;

                              } elseif(strtolower($row61->result=='w')){
                                    $WD[$subject][]=$register_no;
                                }else if(strtolower($row61->result=='ab')){
                                    $regd[$subject][]=$register_no;
                                    $ab[$subject][]=$register_no;
                                }else if(strtolower($row61->result=='sa')){
                                    $SA[$subject][]=$register_no;
                                }

                          if(strtolower($row61->result)=='pass'){
                              $result='P';
                            }else if(strtolower($row61->result)=='fail'){
                              $result='F';
                              }else{
                                $result=$row61->result;
                                }

                          $stud_result[$register_no][$subject]['grade']=$row61->grade;
                          $stud_result[$register_no][$subject]['GP']=$row61->gradepoint;
                          $stud_result[$register_no][$subject]['GP_earned']=$row61->gradepoints_earned;
                          $stud_result[$register_no][$subject]['result']=$result;
                        }
                        }

                       // if($register_no==3122233001125){
                       //    echo $register_no.' '. $credits_earned.' '.$gradepoints_earned;
                       // }
                        }

                       // var_dump( $regd);


                       if($voption==1){
                         $s=1;
                        // $this->db->select("a.subject_code,d.credits as credits_earned, (c.gradepoint * d.credits) as gradepoints_earned,c.gradepoint,c.grade,c.result,a.flag");
                        // $this->db->from('student_course_registration a');
                        // $this->db->join('mapping b','a.registration_id=b.registration_id');
                        // $this->db->join('marks c','b.dummyno=c.dummyno');
                        // $this->db->join('subject d','a.subject_code=d.subject_code');
                        // $this->db->join('sublink e','d.subject_code=e.subcode and e.cycle=a.registration_date and a.semester=e.sem');
                        //  $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle,'a.registration_date'=>$cycle,'e.subtype'=>1,'e.program'=>$branch,'e.batch'=>$batch));
                        // if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                        //    $this->db->where('d.subject_code',$ksubjects);
                        // }
                        // $this->db->where_not_in('d.type',array('online course','ncc','vac','project','lab'));
                        // $this->db->group_by('a.register_no','d.subject_code');
                        // $query6=$this->db->get();


                        $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($studsection !='' && $studsection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$studsection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
						 if($query6->num_rows() ==0){

						 $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');

                         $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));
                          if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
						 }
                      //   echo $this->db->last_query();
                      // exit();
                        if($query6->num_rows() >0){
                        foreach ($query6->result() as $row6) {

                        $subject=$row6->subject_code;
                          //
                          if(strtolower($row6->result=='pass') && $row6->gradepoint >=5){

                            if($row6->grade=='O') $OG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A+') $APG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A') $AG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B+') $BPG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B') $BG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='C') $CG['OE/Hons./Minor-'.$s][]=$register_no;

                            //$credits_earned=$credits_earned+$row6->credits_earned;
                           // $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                             $flag=$row6->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row6->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                            }
                              $subavg['OE/Hons./Minor-'.$s][]=$row6->gradepoints_earned/$row6->credits_earned;
                            $passed['OE/Hons./Minor-'.$s][]=$register_no;
                             $appd['OE/Hons./Minor-'.$s][]=$register_no;
                             $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            }else if($row6->result=='AB'){
                           $regd['OE/Hons./Minor-'.$s][]=$register_no;
                          $ab['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result=='fail')){
                            $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            $failed['OE/Hons./Minor-'.$s][]=$register_no;
                            $appd['OE/Hons./Minor-'.$s][]=$register_no;
                            //var_dump($failed);
                           }else if(strtolower($row6->result=='w')){
                            $WD['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result=='sa')){
                            $SA['OE/Hons./Minor-'.$s][]=$register_no;
                         }
                              //if($register_no==3122233001125){
                              //    echo $register_no.' '.$subject.' '. $row6->credits_earned.' '.$row6->gradepoints_earned.'</br>';
                              // }
                               // if($register_no==195001001)
                               //    $pdf->SetTitle($register_no.' '.$subject.' '. $credits_earned.' '.$gradepoints_earned);
                          if(strtolower($row6->result)=='pass'){
                              $result='P';
                            }else if(strtolower($row6->result)=='fail'){
                              $result='F';
                              }else{
                                $result=$row6->result;
                                }

                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['grade']=$row6->grade;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP']=$row6->gradepoint;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP_earned']=$row6->gradepoints_earned;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['result']=$result;
                            $s++;
                        }
                        }

                 }

                         //if($register_no==3122223002001){
                          //  echo $register_no.' '. $credits_earned.' '.$gradepoints_earned;
                          //var_dump( $stud_result);
                      //  }
//

                                  if($credits_registered  >0 && $gradepoints_earned >0 )
                                  {
                                       $cgpa=round(($gradepoints_earned / $credits_registered),3);
                                         // if($register_no==3122233001125){
                                         //    echo $register_no.' '. $sumgradepoints.' '.$sumcredits;
                                         // }

                                  }else{
                                    //  echo $register_no.' '.$name.' '.$sumgradepoints.' '.$sumcredits.'</br>';
                                        $cgpa=0;
                                   }

                                   $students[$register_no]['cgpa']=$cgpa;
                                   $students[$register_no]['name']=$name;
                                   $students[$register_no]['section']=$studsection;
                                   $students[$register_no]['credits_earned']=$credits_earned;
                                   $students[$register_no]['gradepoints_earned']=$gradepoints_earned;
                                   $students[$register_no]['electives_hons_mins_subjects']=$stud_oe_subs;
                    //  }//withheld loop end

                 }

                 //var_dump($stud_result);
                // var_dump( $students);

                                       arsort($students);
                                         $n=1;
                                         $max_oe=0;
                                         foreach ($students as $key => $val) {
                                          if(count($val['electives_hons_mins_subjects']) > $max_oe){
                                                  $max_oe=count($val['electives_hons_mins_subjects']);
                                          }
                                          // $witheld=FALSE;
                                          // $wh=$this->GM->withheld($key,$cycle);
                                        //   if($wh['wh_status'] ==1){
                                          //   $witheld=TRUE;
                                            // }
                                        //    if($witheld ==FALSE){
                                           if(in_array($val['cgpa'],$d))
                                           {
                                             $rank--;
                                             $n++;
                                           }else{
                                             array_push($d,$val['cgpa']);
                                             $rank=$n;
                                             $n++;
                                           }
                                           $students[$key]['ra']=$sumraCount[$key];
                                           if($sumraCount[$key] ==0){
                                            $students[$key]['rank']=$rank++;
                                           // if(!$students[$key]['cgpa'])  $students[$key]['cgpa_no']='';
                                            $students[$key]['cgpa_no']=$students[$key]['cgpa'];
                                            $spass=$spass+1;
                                            $ra0=$ra0+1;
                                            if($students[$key]['cgpa'] > 9) {$gpa9=$gpa9+1;}
                                            if($students[$key]['cgpa'] > 8.5 && $students[$key]['cgpa'] <= 9) {$gpa85=$gpa85+1;}
                                            if($students[$key]['cgpa'] > 8  && $students[$key]['cgpa'] <= 8.5) {$gpa8=$gpa8+1;}
                                            if($students[$key]['cgpa'] > 7.5 && $students[$key]['cgpa'] <= 8) {$gpa75=$gpa75+1;}
                                            if($students[$key]['cgpa'] > 7 && $students[$key]['cgpa'] <= 7.5) {$gpa7=$gpa7+1;}
                                            if($students[$key]['cgpa'] > 6.5 && $students[$key]['cgpa'] <= 7) {$gpa65=$gpa65+1;}
                                            if($students[$key]['cgpa'] > 6 && $students[$key]['cgpa'] <= 6.5) {$gpa6=$gpa6+1;}
                                            if($students[$key]['cgpa'] > 5.5 && $students[$key]['cgpa'] <= 6) {$gpa55=$gpa55+1;}
                                            if($students[$key]['cgpa'] < 5.5) { $gpa5=$gpa5+1; }
                                         }else{

                                           $arrears=$sumraCount[$key];
                                          if($arrears==1) $ra1=$ra1+1;
                                          if($arrears==2) $ra2=$ra2+1;
                                          if($arrears==3) $ra3=$ra3+1;
                                          if($arrears==4) $ra4=$ra4+1;
                                          if($arrears==5) $ra5=$ra5+1;
                                          if($arrears==6) $ra6=$ra6+1;
                                          if($arrears==7) $ra7=$ra7+1;
                                          if($arrears==8) $ra8=$ra8+1;
                                          if($arrears==9) $ra9=$ra9+1;
                                           $students[$key]['rank']='-';
                                           $students[$key]['cgpa_no']='-';
                                         }

                                         if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                                                //if($s_oe >0){


                                                  //  if($stud_result[$key]['OE/Hons./Minor']['result'] !='AB'){
                                                    //  $stotal=$stotal+1;

                                                  //  }
                                               // }else{
												   if (array_key_exists($key, $stud_result)) {
                                                     if($stud_result[$key][$ksubjects]['result'] !='AB'){
                                                      $stotal=$stotal+1;
                                                     }
												   }
                                               // }
                                          }else{
                                               $stotal=$stotal+1;
                                          }

                                     //  echo $key.' '.$stud_result[$key][$ksubjects]['result'].'</br>';
                                    //   }//witheld loop
                                       }

                                     //  var_dump($stud_result);
                                       // var_dump( $students);
                                     //  echo $stotal;
                                     //  exit();
                                     $s=1;
                                    // echo 'e-'.$max_oe;
                                   //  exit();
                                     for($i=0;$i<$max_oe;$i++){
                                    //  $subjects_core[]='OE/Hons./Minor-'.$s;
                                      $subjects_credit['OE/Hons./Minor-'.$s]['credits']='3';
                                       $s++;
                                     }
                                       //if($s_oe >0){
                                      //   $subjects_core[]='OE/Hons./Minor';
                                         //$subjects_credit['OE/Hons./Minor']['credits']='3';
                                        // }

                                        //$_SESSION['core_subject_count']=count($subjects_core);
                                      //  $_SESSION['elective_subject_count']=count($subjects_oe);

                                        $_SESSION['core_subjects']=$subjects_core;
                                        $_SESSION['elective_subjects']=$subjects_oe;
                                        $_SESSION['subjects_credits']=$subjects_credit;
                                        $thead='
                                          <tr style="text-align:center !important">
                                          <td rowspan="3" class="cell-29">S.No.</td>
                                          <td rowspan="3" class="cell-29">Section</td>
                                          <td rowspan="3" width="10%"  class="cell-29">Register No.</td>
                                          <td rowspan="3" width="15%" class="cell-29">Name</td>';
                                        $header=array('S.No.','Register No.','Name');
                                         $np=array(10,30,70);
                                          $tr1='';
                                          $tr2='';
                                          $tr3='';
                                          $colspan=3;
                                           // var_dump($subjects_core);
                                    //  var_dump( $subjects_oe);
                                        $ns=array('C','C','C');
                                        if($voption==1){
                                           for($i=0;$i<count($subjects_core);$i++){
                                              $sub=$subjects_core[$i];
                                              array_push($np,28);
                                              array_push($ns,'C');
                                              array_push($header,"$sub");
                                           }
                                              $s=1;
                                            for($i=0;$i<$max_oe;$i++){
                                                array_push($np,28);
                                                array_push($ns,'C');
                                                array_push($header,"OE/Hons./Minor-".$s);
                                                $s++;
                                            }
                                        }else{
                                           for($i=0;$i<count($subjects_core);$i++){
                                           $sub=$subjects_core[$i];
                                           $tr1 .='<td colspan="4" class="cell-29">'.$sub.'</td>';
                                           $tr2 .='<td colspan="4" class="cell-52">'.$subjects_credit[$sub]['credits'].'</td>';
                                           $tr3 .='<td class="cell-39">Lt.Gr.</td><td class="cell-39">Gr.Pt.</td><td class="cell-39">GP. Ernd.</td><td class="cell-39">R</td>';
                                            $colspan=$colspan+4;
                                           }

                                        }

                                           $thead.=$tr1;
                                             if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){

                                                $thead.='<td rowspan="3" class="cell-29">Total Credits Earned</td>
                                                <td rowspan="3" class="cell-29">Total GP Earned</td>
                                                <td rowspan="3" class="cell-29">GPA</td>
                                                <td rowspan="3" class="cell-29">No of Arrears</td>
                                                <td rowspan="3" class="cell-29">GPA (No Arr.)</td>
                                                <td rowspan="3" class="cell-29">Rank</td>
                                                </tr>';
                                           }
                                           $thead.='<tr>'.$tr2.'</tr>';
                                           $thead.='<tr>'.$tr3.'</tr>';

                                             if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                                               $colspan=$colspan+6;
                                               array_push($header,'Total Credits Earned','Total GP Earned','GPA','No of Arrears','GPA (No Arr.)','Rank');
                                               array_push($np,15,15,15,15,15,15);
                                               array_push($ns,'C','C','C','C','C','C');
                                            }
                                        //  echo $np.'</br>';echo $ns.'</br>';echo $subs.'</br>';
                                          //var_dump($header);
                                          //var_dump($np);
                                         // var_dump($ns);
                         $new_page=TRUE;
                         $str3=$str4=array();
                         $str1=7;
                         $str2='C';
                           if($voption==1){
                                for($i=0;$i<count($subjects_core)*4;$i++){
                                    $str3[]=$str1;
                                    $str4[]=$str2;
                                }
                                  for($i=0;$i<$max_oe*4;$i++){
                                    $str3[]=$str1;
                                    $str4[]=$str2;
                                  }
                           }else{
                               for($i=0;$i<count($subjects_core)*4;$i++){
                                  $str3[]=$str1;
                                  $str4[]=$str2;
                                }
                           }

                          //$np2=$ns2=$header2=array();
                              if($voption==1){
                              $np2=array(10,30,70);
                              $np2=array_merge($np2,$str3);
                              array_push($np2,15,15,15,15,15,15);
                              $ns2=array('C','L','L');
                              $ns2=array_merge($ns2,$str4);
                              array_push($ns2,'C','C','C','C','C','C');
                              }
                        //  var_dump($np2);
                      //    var_dump($ns2);
                      $sno=1;

                      ksort($students);
                      //var_dump($students);
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.').'</td></tr>';
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.'(An Autonomous Institution, Affiliated to Anna University, Chennai)'.'</td></tr>';
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.'DEPARTMENT OF '.strtoupper($br['department']).'</td></tr>';
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation.'</td></tr>';

                      $kcolspan=$colspan-6;
                      $table.='<tr><td colspan="3" style="text-align:center">'.'SEMESTER: '.$sem.'</td></tr>';
                      $table.='<tr><td colspan="3" style="text-align:center">'.'SECTION: '.$section.'</td></tr>';
                      $table.='<tr><td colspan="3" style="text-align:center">'.'MONTH  & YEAR: '.strtoupper($session2).'</td></tr>';
                      $table.='<tr><td colspan="3" style="text-align:center">'.'BATCH: '.$sbatch.'</td></tr>';
                      $table.='<tr><td colspan='.$kcolspan.' style="text-align:center"></td><td colspan="6" style="text-align:center">'.'ACADEMIC YEAR: '.$academic_year.'</td></tr>';

                      $table.=$thead;
                      $table.='<tbody>';
                         foreach ($students as $key => $val) {
                           $witheld=FALSE;
                           $wh=$this->GM->withheld($key,$cycle);
                           if($wh['wh_status'] ==1){
                             $witheld=TRUE;
                             }
                           if ($new_page) {

                                      $new_page = false;
                                      $pdf->AddPage();
                                      $pdf->Image(base_url().'assets/images/ssn_logo3.png', 30,15, 25, 22);
                                       $pdf->SetY(15);
                                       $pdf->SetFont('Times', 'B', 14);
                                       $pdf->Cell(0,0,strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.'),0,0,'C');
                                       $pdf->SetY(16);
                                       $pdf->SetFont('Times','',12);
                                       $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                                       $pdf->Ln(7);
                                       $pdf->SetFont('Times','B',13);
                                       $pdf->Cell(0,10,'DEPARTMENT OF '.strtoupper($br['department']),0,0,'C');
                                       $pdf->Ln(7);
                                       $pdf->SetFont('Times','B',13);
                                       $pdf->Cell(0,10,'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation,0,0,'C');
                                     //  $pdf->Ln(5);
                                       $pdf->SetXY(20,40);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'SEMESTER: '.$sem,0,0,'L');

                                       $pdf->SetXY(20,45);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'SECTION: '.$section,0,0,'L');

                                       $pdf->SetXY(20,50);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'MONTH  & YEAR: '.strtoupper($session2),0,0,'L');

                                       $pdf->SetXY(340,40);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'BATCH: '.$sbatch,0,0);

                                      $pdf->SetXY(340,45);
                                      $pdf->SetFont('Times','B',10);
                                      $pdf->Cell(0,10,'ACADEMIC YEAR: '.$academic_year,0,0);
                                      $pdf->Ln(14);

                                      // if(count($subjects_core) >=11){
                                         $pdf->SetX(20);
                                     //  }else{
                                          // $pdf->SetX(20);
                                        // }

                                      $pdf->SetWidths($np);
                                      $pdf->SetAligns($ns);
                                      $pdf->SetFont('Times', 'B', 11);
                                      $pdf->Row_Header($header);
                           }



                               $table.='<tr>';
                              $table.='<td>'.$sno.'</td>';
                               $table.='<td style="text-align:center">'.$val['section'].'</td>';
                              $table.='<td style="text-align:center">'.$key.'</td>';
                              $table.='<td style="text-align:left">'.$val['name'].'</td>';
                              $row_res=array($sno++,$key,$val['name']);
                              $td='';
                                  for($i=0;$i<count($subjects_core);$i++){
                                        $pgrade=$pgp=$pgpe=$presult='';
                                        $ksub=$subjects_core[$i];

                                        if($witheld ==FALSE){

                                          $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$subjects_core[$i]));
                                        $iquery=$this->db->get('student_course_registration');
                                        if($iquery->num_rows()==0){
                                             $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$ksubjects));
                                        $iquery=$this->db->get('student_course_registration');
                                        }
                                       // print_r($this->db->last_query());
                                       // exit();
                                        if($iquery->num_rows() ==1){
                                          if (isset($stud_result[$key])){
                                            if(array_key_exists($ksub,$stud_result[$key]))
                                            {
                                              $pgrade= $stud_result[$key][$ksub]['grade'];
                                              $pgp= $stud_result[$key][$ksub]['GP'];
                                              $pgpe= $stud_result[$key][$ksub]['GP_earned'];
                                              $presult= $stud_result[$key][$ksub]['result'];
                                            }

                                            $td.='<td  style="text-align:center">'.$pgrade.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgp.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgpe.'</td>';
                                            $td.='<td  style="text-align:center">'.$presult.'</td>';
                                            array_push($row_res,$pgrade,$pgp,$pgpe,$presult);
                                          }else{

                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              array_push($row_res,'','','','');

                                          }


                                        }else{
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          array_push($row_res,'-','-','-','-');
                                        }

                                      }else{
                                        if($wh['wh_cat']=='WH1'){
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          array_push($row_res,'','','','');
                                        }else{
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          array_push($row_res,$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat']);

                                        }
                                      }
                                    }

                                    for($i=0;$i<count($subjects_oe);$i++){
                                        $pgrade=$pgp=$pgpe=$presult='';
                                        $ksub=$subjects_oe[$i];

                                        if($witheld ==FALSE){

                                          $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$subjects_oe[$i]));
                                        $iquery=$this->db->get('student_course_registration');
                                       // print_r($this->db->last_query());
                                       // exit();
                                        if($iquery->num_rows() ==1){
                                          if (isset($stud_result[$key])){
                                            if(array_key_exists($ksub,$stud_result[$key]))
                                            {
                                              $pgrade= $stud_result[$key][$ksub]['grade'];
                                              $pgp= $stud_result[$key][$ksub]['GP'];
                                              $pgpe= $stud_result[$key][$ksub]['GP_earned'];
                                              $presult= $stud_result[$key][$ksub]['result'];
                                            }

                                            $td.='<td  style="text-align:center">'.$pgrade.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgp.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgpe.'</td>';
                                            $td.='<td  style="text-align:center">'.$presult.'</td>';

                                          }else{

                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';


                                          }


                                        }else{
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';

                                        }

                                      }else{
                                        if($wh['wh_cat']=='WH1'){
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';

                                        }else{
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';


                                        }
                                      }
                                    }
                                    //var_dump($val['electives_hons_mins_subjects']);
                                    $oe=array();
                                    foreach($val['electives_hons_mins_subjects'] as $ksub){
                                      $oe[]= $ksub;
                                    }
                                    //if($key==3122223002002){
                                      //var_dump($subjects_core);
                                     // var_dump($val['electives_hons_mins_subjects']);
                                     // var_dump($oe);
                                     // exit();
                                   // }

                                        $s=1;
                                        for($i=0;$i<$max_oe;$i++){
                                          if(isset($oe[$i])) {
                                         $ksub=$oe[$i];
                                        $pgrade=$pgp=$pgpe=$presult='';
                                        if($witheld ==FALSE){

                                          $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$ksub));
                                        $iquery=$this->db->get('student_course_registration');
                                       // echo $key.' '.$this->db->last_query().'</br>';
                                     //  print_r($this->db->last_query());
                                    // exit();
                                        if($iquery->num_rows() ==1){
                                          if (isset($stud_result[$key])){
                                            if(array_key_exists('OE/Hons./Minor-'.$s,$stud_result[$key]))
                                            {
                                              $pgrade= $stud_result[$key]['OE/Hons./Minor-'.$s]['grade'];
                                              $pgp =$stud_result[$key]['OE/Hons./Minor-'.$s]['GP'];
                                              $pgpe= $stud_result[$key]['OE/Hons./Minor-'.$s]['GP_earned'];
                                              $presult= $stud_result[$key]['OE/Hons./Minor-'.$s]['result'];
                                                //var_dump($stud_result);
                                                array_push($row_res,$pgrade,$pgp,$pgpe,$presult);
                                            }

                                          }else{
                                              array_push($row_res,'','','','');
                                          }
                                        }else{
                                          array_push($row_res,'-','-','-','-');
                                        }

                                      }else{
                                        if($wh['wh_cat']=='WH1'){

                                          array_push($row_res,'','','','');
                                        }else{

                                          array_push($row_res,$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat']);

                                        }
                                      }
                                        }else{
                                           array_push($row_res,'-','-','-','-');
                                        }
                                        $s++;
                                        }


                                    if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                                      if($witheld ==FALSE){
                                           array_push($row_res,$val['credits_earned'],$val['gradepoints_earned'],$val['cgpa'],$val['ra'],$val['cgpa_no'] ?? null,$val['rank']);
                                      }else{
                                         if($wh['wh_cat'] == 'WH1'){
                                             array_push($row_res,'','','','','','');
                                         }else{
                                           array_push($row_res,$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat']);
                                         }
                                      }

                                  }  //else{
                                     //array_push($row_res);
                                   // }

                                 $table.=$td;
                                   if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){

                                       if($witheld ==FALSE){
                                       $table.='<td  style="text-align:center">'.$val['credits_earned'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['gradepoints_earned'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['cgpa'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['ra'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['cgpa_no'] ?? null.'</td>';
                                       $table.='<td  style="text-align:center">'.$val['rank'].'</td>';
                                       $table.='</tr>';
                                   }else{

                                     if($wh['wh_cat'] == 'WH1'){
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='</tr>';
                                     }else{
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                        $table.='</tr>';

                                     }

                                   }
                                 }

                                 if($voption==1){
                                  //if(count($subjects_core) >=11){
                                    $pdf->SetX(20);
                                 // }else{
                                     // $pdf->SetX(20);
                                   // }
                               $pdf->SetWidths($np2);
                               $pdf->SetAligns($ns2);
                               $pdf->SetFont('Times', '',11);
                             //  var_dump($row_res);
                               $pdf->Row_Small($row_res);
                                //$pdf->Row($row_res);
                               if($pdf->GetY() >265){
                                 $new_page=TRUE;
                               }
                                 }


                  }
                  if($voption==1){
                   $s=1;
                   //echo 'm-'.$max_oe;
                   //exit();
                  for($i=0;$i<$max_oe;$i++){
                     $subjects_core[]='OE/Hons./Minor-'.$s;
                     $s++;
                  }
                  }

                  $new_page=TRUE;
                  $sno=1;
                  $kcolspan=$colspan-10;
				  $ov=0;
				  if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                  $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan="18" style="text-align:center"></td><td colspan="7" style="text-align:center">'.'OVERALL PASS PERCENTAGE: '.$ov.'</td></tr>';
                 $table.='<tr> <td colspan="4"></td>';
                 $table.='<td>S.No</td><td>Sub. Code</td><td colspan="6">Name of the Subject</td><td colspan="6">Name of the Faculty</td><td>Regd</td><td>Appd</td><td>Pass</td><td>Absent</td><td>Fail</td><td>Pass %</td><td>Avg GPA</td>';
                   $table.='</tr>';

                  for($i=0;$i<count($subjects_core);$i++){
                             if ($new_page) {

                               $new_page = false;
                               $pdf->AddPage();
                               $pdf->Image(base_url().'assets/images/ssn_logo3.png', 30,15, 25, 22);
                                $pdf->SetY(15);
                                $pdf->SetFont('Times', 'B', 14);
                                $pdf->Cell(0,0,strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.'),0,0,'C');
                                $pdf->SetY(16);
                                $pdf->SetFont('Times','',12);
                                $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                                $pdf->Ln(7);
                                $pdf->SetFont('Times','B',13);
                                $pdf->Cell(0,10,'DEPARTMENT OF '.strtoupper($br['department']),0,0,'C');
                                $pdf->Ln(7);
                                $pdf->SetFont('Times','B',13);
                                $pdf->Cell(0,10,'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation,0,0,'C');
                              //  $pdf->Ln(5);


                                $pdf->SetXY(20,40);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'SEMESTER: '.$sem,0,0,'L');

                                $pdf->SetXY(20,45);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'SECTION: '.$section,0,0,'L');

                                $pdf->SetXY(20,50);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'MONTH  & YEAR: '.strtoupper($session2),0,0,'L');

                                $pdf->SetXY(340,40);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'BATCH: '.$sbatch,0,0);

                               $pdf->SetXY(340,45);
                               $pdf->SetFont('Times','B',10);
                               $pdf->Cell(0,10,'ACADEMIC YEAR: '.$academic_year,0,0);
                               $pdf->Ln(14);

								 $ov=0;
				                 if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                               $pdf->SetXY(340,50);
                               $pdf->SetFont('Times','B',10);
                               $pdf->Cell(0,10,'OVERALL PASS PERCENTAGE: '. $ov,0,0);
                               $pdf->Ln(10);

                              $pdf->SetX(20);
                              $pdf->SetWidths(array(15,35,150,180,20,20,20,20,20,20,25));
                              $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C'));
                              $pdf->SetFont('Times', 'B', 11);
                              $pdf->Row(array('S.No','Subject Code','Name of the Subject','Name of the Faculty','Regd','Appd','Pass','Absent','Fail','Pass %','Avg GPA'));

                              }
                        $ksub=$subjects_core[$i];

                        if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                          $ksubname=$ksub;
                            $kfac=$ksub;
                         }else{
                              $ksubname=$subject_details[$ksub]['subname'];
                          $kfac=$subject_details[$ksub]['faculties'];
                          }


                          //if(array_key_exists($ksub,$stud_result[$key]))
                         // {
                           $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                         if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);

                          if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                         if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                         if(array_key_exists($ksub,$failed))  $kfailed=count($failed[$ksub]);
                         if(array_key_exists($ksub,$ab)) $kab=count($ab[$ksub]);
                         if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                         if(array_key_exists($ksub,$subavg))  $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);

                          $pdf->SetX(20);
                          $pdf->SetWidths(array(15,35,150,180,20,20,20,20,20,20,25));
                          $pdf->SetAligns(array('C','C','L','L','C','C','C','C','C','C','C'));
                          $pdf->SetFont('Times', '', 11);
                          //$pdf->Row_Small2(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));
                          $pdf->Row(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));
                         $table.='<tr><td colspan="4"></td>';
                         $table.='<td>'.$sno++.'</td>';
                         $table.='<td style="text-align:center">'.$ksub.'</td>';
                         $table.='<td colspan="6" style="text-align:left">'.$ksubname.'</td>';
                         $table.='<td colspan="6" style="text-align:left">'.$kfac.'</td>';
                         $table.='<td style="text-align:center">'.$kreg.'</td>';
                         $table.='<td style="text-align:center">'.$kappd.'</td>';
                         $table.='<td style="text-align:center">'.$kpassed.'</td>';
                         $table.='<td style="text-align:center">'.$kab.'</td>';
                         $table.='<td style="text-align:center">'.$kfailed.'</td>';
                         $table.='<td style="text-align:center">'.$kpassper.'</td>';
                         $table.='<td style="text-align:center">'.$ksum.'</td>';
                         $table.='</tr>';
                           //}
                          if($pdf->GetY() >265){
                            $new_page=TRUE;
                          }

                    }
                       if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                    $pdf->Ln(5);

                   $pdf->SetX(120);
                   $pdf->SetWidths(array(130,50,50,50));
                   $pdf->SetAligns(array('L','C','C','C'));
                   $pdf->Row_Cus(array('No. of Candidates Appeared :'.$stotal,'','No.of Arrears','No.of Students'));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates Passed :'.$spass,'',0,$ra0));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 9.0 GPA : '.$gpa9,'',1,$ra1));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 8.5 GPA : '.$gpa85,'',2,$ra2));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 8 GPA : '.$gpa8,'',3,$ra3));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 7.5 GPA : '.$gpa75,'',4,$ra4));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 7 GPA : '.$gpa7,'',5,$ra5));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 6.5 GPA : '.$gpa65,'',6,$ra6));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 6 GPA : '.$gpa6,'',7,$ra7));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 5.5 GPA : '.$gpa55,'',8,$ra8));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 5 GPA : '.$gpa5,'',9,$ra9));

                   $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Appeared :'.$stotal.'</td><td colspan="6" style="text-align:center"></td><td colspan="2">No.of Arrears</td><td colspan="2">No.of Students</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Passed :'.$spass.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">0</td><td colspan="2" style="text-align:center">'.$ra0.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 9.0 GPA : '.$gpa9.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">1</td><td colspan="2" style="text-align:center">'.$ra1.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.5 GPA : '.$gpa85.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">2</td><td colspan="2" style="text-align:center">'.$ra2.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.0 GPA : '.$gpa8.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">3</td><td colspan="2" style="text-align:center">'.$ra3.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.5 GPA : '.$gpa75.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">4</td><td colspan="2" style="text-align:center">'.$ra4.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.0 GPA : '.$gpa7.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">5</td><td colspan="2" style="text-align:center">'.$ra5.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6.5 GPA : '.$gpa65.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">6</td><td colspan="2" style="text-align:center">'.$ra6.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6 GPA : '.$gpa6.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">7</td><td colspan="2" style="text-align:center">'.$ra7.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5.5 GPA : '.$gpa55.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">8</td><td colspan="2" style="text-align:center">'.$ra8.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5 GPA : '.$gpa5.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">9</td><td colspan="2" style="text-align:center">'.$ra9.'</td></tr>';
                   $table.='</tr>';
                 }

                   $pdf->Ln(5);
                   $pdf->SetX(120);
                  /* $pdf->SetWidths(array(25,15,15,15,15,15,15));
                   $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                   $pdf->Row_Small3(array('Subject Code','O','A+','A','B+','B','C'));
                   $kcolspan=$colspan-6;
                   $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                   $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">Subject Code</td><td  style="text-align:center">O</td><td  style="text-align:center">A+</td><td  style="text-align:center">A</td><td  style="text-align:center">B+</td><td  style="text-align:center">B</td><td  style="text-align:center">C</td></tr>';
               //    $table.='<tr><td colspan='.$kcolspan.' style="text-align:center"></td>';
                    /* for($i=0;$i<count($subjects_core);$i++){
                       $ssub=$subjects_core[$i];
                       $pdf->SetX(120);
                       $pdf->SetWidths(array(25,15,15,15,15,15,15));
                       $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                        array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                         array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                         array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                          array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                          array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
                           array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;
                       $pdf->Row_Small3(array($ssub,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG));
                       $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">'.$ssub.'</td><td  style="text-align:center">'.$ROG.'</td><td  style="text-align:center">'.$RAPG.'</td><td  style="text-align:center">'.$RAG.'</td><td  style="text-align:center">'.$RBPG.'</td><td  style="text-align:center">'.$RBG.'</td><td  style="text-align:center">'.$RCG.'</td></tr>';
                       }//hide
                     //  $table.='</tr>';


                      $table.='
                        <tr>
                         <td  colspan="21">Result Analyisis I - 16 Format for IQAC</td>
                          </tr>
                        <tr>
                         <td  rowspan="2">S.No.</td>
                         <td  rowspan="2">Subject Code</td>
                          <td  rowspan="2" colspan="6">Subject Name</td>
                          <td  colspan="10">Grade Distribution</td>
                          <td  rowspan="2">Total No. of Students</td>
                          <td  rowspan="2">Grade Point Average</td>
                          <td rowspan="2">Pass Average</td>
                        </tr>
                         <tr>
                        <td>O</td>
                        <td>A+</td>
                        <td>A</td>
                        <td>B+</td>
                        <td>B</td>
                        <td>C</td>
                        <td>RA</td>
                        <td>W</td>
                        <td>AB</td>
                        <td>SA</td>
                      </tr>';
                      $pdf->AddPage();
                       $pdf->Ln(15);
                      $sno=1;
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',15);
                      $pdf->Cell(0,0,'Result Analyisis I - 16 Format for IQAC',0,0,'L');
                      $pdf->Ln(5);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',11);
                      $pdf->SetWidths(array(15,35,150,150,50,50,40));
                      $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                     //  $pdf->Row(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));
                       $pdf->Row_Header2(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));

                      for($i=0;$i<count($subjects_core);$i++){

                       $ssub=$subjects_core[$i];
                     array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                     array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                     array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                     array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                     array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
                     array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;

                     array_key_exists($ssub,$WD) ? $RWD=count($WD[$ssub]) : $RWD=0;
                     array_key_exists($ssub,$SA) ? $RSA=count($SA[$ssub]) : $RSA=0;

                     $ksub=$subjects_core[$i];
                     if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                       $ksubname=$ksub;
                       $kfac=$ksub;
                     }else{
                       $ksubname=$subject_details[$ksub]['subname'];
                       $kfac=$subject_details[$ksub]['faculties'];
                       }
                       //var_dump($failed);
                       $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                      if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                       if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);
                       if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                       if(array_key_exists($ksub,$failed)) $kfailed=count($failed[$ksub]);
                       if(array_key_exists($ksub,$ab))  $kab=count($ab[$ksub]);
                       if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                       if(array_key_exists($ksub,$subavg)) $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);
                      if($pdf->GetY() >270){
                       $pdf->AddPage();
                      $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',11);
                      $pdf->SetWidths(array(15,35,150,150,50,50,40));
                      $pdf->SetAligns(array('L','C','C','C','L','L','C'));
                      $pdf->Row_Header2(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));
                      }
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',11);
                      $pdf->SetWidths(array(15,35,150,15,15,15,15,15,15,15,15,15,15,50,50,40));
                      $pdf->SetAligns(array('L','C','L','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));
                      //$pdf->Row(array($sno,$ksub,$ksubname,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG,$kfailed,$RWD,$kab,$RSA,$kreg,$ksum,$kpassper));
                      $pdf->Row_Small4(array($sno,$ksub,$ksubname,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG,$kfailed,$RWD,$kab,$RSA,$kreg,$ksum,$kpassper));

                       $table.='<td>'.$sno++.'</td>';
                       $table.='<td style="text-align:center">'.$ksub.'</td>';
                       $table.='<td  colspan="6" style="text-align:left">'.$ksubname.'</td>';
                       $table.='<td style="text-align:center">'.$ROG.'</td>';
                       $table.='<td style="text-align:center">'.$RAPG.'</td>';
                       $table.='<td style="text-align:center">'.$RAG.'</td>';
                       $table.='<td style="text-align:center">'.$RBPG.'</td>';
                       $table.='<td style="text-align:center">'.$RBG.'</td>';
                       $table.='<td style="text-align:center">'.$RCG.'</td>';
                       $table.='<td style="text-align:center">'.$kfailed.'</td>';
                       $table.='<td style="text-align:center">'.$RWD.'</td>';
                       $table.='<td style="text-align:center">'.$kab.'</td>';
                       $table.='<td style="text-align:center">'.$RSA.'</td>';
                       $table.='<td style="text-align:center">'.$kreg.'</td>';
                       $table.='<td style="text-align:center">'.$ksum.'</td>';
                       $table.='<td style="text-align:center">'.$kpassper.'</td>';
                       $table.='</tr>';
                           }

                      $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',13);
                      $pdf->SetWidths(array(160,20));
                      $pdf->SetAligns(array('L','C'));
                      $pdf->Row(array('No. of Students Passed in all Subjects',$spass));
                      $pdf->SetX(20);
					  $ov=0;
				      if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                      $pdf->Row(array('Overall Pass Percentage',$ov));

                      $table.='<tr><td colspan="21" style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan="8" style="text-align:center">No. of Students Passed in all Subjects</td><td style="text-align:center">'.$spass.'</td></tr>';
				   $ov=0;
				   if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                  $table.='<tr><td colspan="8" style="text-align:center">Overall Pass Percentage</td><td style="text-align:center">'.$ov.'</td></tr>';

                   $pdf->Ln(50);
                   $pdf->SetX(40);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'Faculty In-Charge (Result Analysis)',0,0);
                   $pdf->SetX(500);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'HoD',0,0);

                 $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                   $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="6" style="text-align:center">Faculty In-Charge (Result Analysis)</td><td colspan="15" style="text-align:center"></td><td colspan="6" style="text-align:center">HoD</td></tr>';

      }


      if(count($sectionarr) >0){
        foreach ($sectionarr as $ssection) {


           $this->db->select('distinct(a.subcode)');
           $this->db->from('sublink a');
           $this->db->join('subject b','a.subcode=b.subject_code');
           if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
              $this->db->where('b.subject_code',$ksubjects);
              }
           $this->db->where(array('a.batch'=>$batch,'a.program'=>$branch,'a.cycle'=>$cycle,'a.section'=>$ssection,'a.subtype'=>0,'b.regulation'=>$regulation));
           $this->db->where_not_in('b.type',array('online course','ncc','vac'));
           $this->db->order_by('a.subcode');
           $sql3=$this->db->get();
         // print_r($this->db->last_query());
           if($sql3->num_rows() >0){
               foreach ($sql3->result() as $srow3) {
                 $staffname='';
                 $subs=$this->GM->get_subject_info($srow3->subcode);
                 $this->db->select('distinct(a.staffid)');
                 $this->db->from('staff a');
                 $this->db->join('sublink b','a.staffid=b.staffid');
                 $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>$branch,'section'=>$ssection,'cycle'=>$cycle));
                 $ksql1=$this->db->get();
                 if($ksql1->num_rows() > 0){
                   foreach ($ksql1->result() as $krow1) {
                     $sid=$krow1->staffid;
                     $sdetail=$this->GM->get_staff_info($sid);
                    $staffname.='Dr. '.$sdetail['staffname'].', ';
                   }
                   }
                   $subject_details[$srow3->subcode]['subname']=$subs['subname'];
                   $subject_details[$srow3->subcode]['faculties']=substr($staffname,0,-2);
                 $subjects_credit[$srow3->subcode]['credits']= $subs['credit'];
               }
             }
              $stotal=$spass=0;
              $subavg=array();
             $regd=$appd=$passed=$ab=$failed=array();
             $gpa9=$gpa85=$gpa8=$gpa75=$gpa7=$gpa65=$gpa6=$gpa55=$gpa5=0;
             $ra0=$ra1=$ra2=$ra3=$ra4=$ra5=$ra6=$ra7=$ra8=$ra9=0;
              $OG=$APG=$AG=$BPG=$BG=$CG=$SA=$WD=array();

            if($program==1000 && $sem==1){
              $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section_I as section');
              $this->db->from('student a');
              $this->db->join('student_course_registration b','a.register_no=b.register_no');
              $this->db->where(array('a.year_of_joining'=>$batch,'a.section_I'=>$ssection,'a.status'=>'active','b.registration_date'=>$cycle));
              $this->db->where_in('a.program', array(1001,1002,1003,3001,3002,3003,5001,5002));
              $this->db->order_by('a.section_I asc,a.register_no asc');
              $query2=$this->db->get();
              }else{
                $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section');
                $this->db->from('student a');
                $this->db->join('student_course_registration b','a.register_no=b.register_no');
                $this->db->where(array('a.year_of_joining'=>$batch,'a.program'=>$branch,'a.section'=>$ssection,'a.status'=>'active','b.registration_date'=>$cycle));
               // $this->db->where_in('admission_mode',array('regular','Lateral'));
                $query2=$this->db->get();
                }
              //  print_r($this->db->last_query());
            if($query2->num_rows() >0){
              foreach($query2->result() as $row2){

                   $register_no    =trim($row2->register_no);
                   $name           =trim($row2->name);
                   $section        =trim($row2->section ?? '');
                   $regulation     =$row2->regulation;
                   $credits_earned=0;
                   $gradepoints_earned=0;
                   //$witheld=FALSE;
                   //$wh=$this->GM->withheld($register_no,$ecycle);
                  // if($wh['wh_status'] ==1){
                    // $witheld=TRUE;
                    // }
                  //  if($witheld ==FALSE){


                   if($voption==1){
                        $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($ssection !='' &&  $ssection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=> $ssection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();


                          }else{

                        $this->db->select("a.subject_code,d.credits as credits_earned, (c.gradepoint * d.credits) as gradepoints_earned,c.gradepoint,c.grade,c.result,d.type,d.subcat,a.flag");
                        $this->db->from('student_course_registration a');
                        $this->db->join('mapping b','a.registration_id=b.registration_id');
                        $this->db->join($dbtab,'b.dummyno=c.dummyno');
                        $this->db->join('subject d','a.subject_code=d.subject_code');
                        $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                        if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('d.subject_code',$ksubjects);
                           }
                        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
                        $query6=$this->db->get();
                          }


                     if($query6->num_rows() >0){

                     foreach ($query6->result() as $row6) {
                      // if(in_array($row6->subject_code, $subjects_oe)) {
                        // $subject='OE/Hons./Minor';
                      // }else{
                         $subject=$row6->subject_code;
                         //}
                       $regd[$subject][]=$register_no;
                       if(strtolower($row6->result=='pass') && $row6->gradepoint >=5){
                         if($row6->grade=='O') $OG[$subject][]=$register_no;
                         if($row6->grade=='A+') $APG[$subject][]=$register_no;
                         if($row6->grade=='A') $AG[$subject][]=$register_no;
                         if($row6->grade=='B+') $BPG[$subject][]=$register_no;
                         if($row6->grade=='B') $BG[$subject][]=$register_no;
                         if($row6->grade=='C') $CG[$subject][]=$register_no;
                          $flag=$row6->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row6->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                            }
                         $subavg[$subject][]=$row6->gradepoints_earned/$row6->credits_earned;
                         $passed[$subject][]=$register_no;
                          $appd[$subject][]=$register_no;
                         }else if(strtolower($row6->result=='fail')){
                           $failed[$subject][]=$register_no;
                            $appd[$subject][]=$register_no;
                          //  if($register_no==3122223002301){
                            //  var_dump($failed);
                            //}
                           }
                     }

                     }

                       if($voption==1){
                         $s=1;
                         $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($ssection !='' && $ssection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$ssection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                        $query6=$this->db->get();
                          if($query6->num_rows() ==0){

						 $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');

                         $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));
                          if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
						 }
                        if($query6->num_rows() >0){
                        foreach ($query6->result() as $row6) {

                        $subject=$row6->subject_code;
                          //
                          if(strtolower($row6->result=='pass') && $row6->gradepoint >=5){

                            if($row6->grade=='O') $OG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A+') $APG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A') $AG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B+') $BPG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B') $BG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='C') $CG['OE/Hons./Minor-'.$s][]=$register_no;

                             $flag=$row6->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row6->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                            }
                              $subavg['OE/Hons./Minor-'.$s][]=$row6->gradepoints_earned/$row6->credits_earned;
                            $passed['OE/Hons./Minor-'.$s][]=$register_no;
                             $appd['OE/Hons./Minor-'.$s][]=$register_no;
                             $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            }else if($row6->result=='AB'){
                           $regd['OE/Hons./Minor-'.$s][]=$register_no;
                          $ab['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result=='fail')){
                            $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            $failed['OE/Hons./Minor-'.$s][]=$register_no;
                            $appd['OE/Hons./Minor-'.$s][]=$register_no;
                            //var_dump($failed);
                           }else if(strtolower($row6->result=='w')){
                            $WD['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result=='sa')){
                            $SA['OE/Hons./Minor-'.$s][]=$register_no;
                         }
                              //if($register_no==3122233001125){
                              //    echo $register_no.' '.$subject.' '. $row6->credits_earned.' '.$row6->gradepoints_earned.'</br>';
                              // }
                               // if($register_no==195001001)
                               //    $pdf->SetTitle($register_no.' '.$subject.' '. $credits_earned.' '.$gradepoints_earned);
                          if(strtolower($row6->result)=='pass'){
                              $result='P';
                            }else if(strtolower($row6->result)=='fail'){
                              $result='F';
                              }else{
                                $result=$row6->result;
                                }

                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['grade']=$row6->grade;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP']=$row6->gradepoint;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP_earned']=$row6->gradepoints_earned;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['result']=$result;
                            $s++;
                        }
                        }

                 }

              //   }//withhelp loop
              }

                                      foreach ($students as $key => $val) {
                                        $witheld=FALSE;
                                        $wh=$this->GM->withheld($key,$cycle);
                                        if($wh['wh_status'] ==1){
                                          $witheld=TRUE;
                                          }
                                         if($witheld ==FALSE){
                                        if($val['section']==$ssection){
                                          $students[$key]['ra']=$sumraCount[$key];
                                          if($sumraCount[$key] ==0){
                                           $students[$key]['rank']=$rank++;
                                           $students[$key]['cgpa_no']=$students[$key]['cgpa'];
                                           $spass=$spass+1;
                                           $ra0=$ra0+1;
                                           if($students[$key]['cgpa'] > 9) { $gpa9=$gpa9+1; }
                                           if($students[$key]['cgpa'] > 8.5 && $students[$key]['cgpa'] <= 9) {$gpa85=$gpa85+1;}
                                           if($students[$key]['cgpa'] > 8  && $students[$key]['cgpa'] <= 8.5) {$gpa8=$gpa8+1;}
                                           if($students[$key]['cgpa'] > 7.5 && $students[$key]['cgpa'] <= 8) {$gpa75=$gpa75+1;}
                                           if($students[$key]['cgpa'] > 7 && $students[$key]['cgpa'] <= 7.5) {$gpa7=$gpa7+1;}
                                           if($students[$key]['cgpa'] > 6.5 && $students[$key]['cgpa'] <= 7) {$gpa65=$gpa65+1;}
                                           if($students[$key]['cgpa'] > 6 && $students[$key]['cgpa'] <= 6.5) {$gpa6=$gpa6+1;}
                                           if($students[$key]['cgpa'] > 5.5 && $students[$key]['cgpa'] <= 6) {$gpa55=$gpa55+1;}
                                           if($students[$key]['cgpa'] < 5.5) {$gpa5=$gpa5+1;}

                                          // var_dump($students[$key]['cgpa']);
                                        }else{

                                          $arrears=$sumraCount[$key];
                                         if($arrears==1) $ra1=$ra1+1;
                                         if($arrears==2) $ra2=$ra2+1;
                                         if($arrears==3) $ra3=$ra3+1;
                                         if($arrears==4) $ra4=$ra4+1;
                                         if($arrears==5) $ra5=$ra5+1;
                                         if($arrears==6) $ra6=$ra6+1;
                                         if($arrears==7) $ra7=$ra7+1;
                                         if($arrears==8) $ra8=$ra8+1;
                                         if($arrears==9) $ra9=$ra9+1;
                                          $students[$key]['rank']='-';
                                          $students[$register_no]['cgpa_no']='-';
                                        }
                                        $stotal=$stotal+1;
                                          }
                                      }//witheld end
                                    }


               $new_page=TRUE;
               $sno=1;
               $kcolspan=$colspan-3;
               $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
               $kcolspan=$colspan-6;
               $table.='<tr><td colspan="3" style="text-align:center">'.'SEMESTER: '.$sem.'</td></tr>';
               $table.='<tr><td colspan="3" style="text-align:center">'.'SECTION: '.$section.'</td></tr>';
               $table.='<tr><td colspan="3" style="text-align:center">'.'MONTH  & YEAR: '.strtoupper($session2).'</td></tr>';
               $table.='<tr><td colspan="3" style="text-align:center">'.'BATCH: '.$sbatch.'</td></tr>';
               $table.='<tr><td colspan='.$kcolspan.' style="text-align:center"></td><td colspan="6" style="text-align:center">'.'ACADEMIC YEAR: '.$academic_year.'</td></tr>';
               $table.='<tr><td colspan="18" style="text-align:center"></td><td colspan="7" style="text-align:center">'.'OVERALL PASS PERCENTAGE: '.round(($spass/$stotal)*100,2).'</td></tr>';
              $table.='<tr> <td colspan="4"></td>';
              $table.='<td>S.No</td><td>Sub. Code</td><td colspan="6">Name of the Subject</td><td colspan="6">Name of the Faculty</td><td>Regd</td><td>Appd</td><td>Pass</td><td>Absent</td><td>Fail</td><td>Pass %</td><td>Avg GPA</td>';
                $table.='</tr>';
                   //var_dump($subjects_core);
               for($i=0;$i<count($subjects_core);$i++){
                 if ($new_page) {

                   $new_page = false;
                   $pdf->AddPage();
                   $pdf->Image(base_url().'assets/images/ssn_logo3.png', 30,15, 25, 22);
                    $pdf->SetY(15);
                    $pdf->SetFont('Times', 'B', 14);
                    $pdf->Cell(0,0,strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.'),0,0,'C');
                    $pdf->SetY(16);
                    $pdf->SetFont('Times','',12);
                    $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                    $pdf->Ln(7);
                    $pdf->SetFont('Times','B',13);
                    $pdf->Cell(0,10,'DEPARTMENT OF '.strtoupper($br['department']),0,0,'C');
                    $pdf->Ln(7);
                    $pdf->SetFont('Times','B',13);
                    $pdf->Cell(0,10,'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation,0,0,'C');
                  //  $pdf->Ln(5);


                    $pdf->SetXY(20,40);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'SEMESTER: '.$sem,0,0,'L');

                    $pdf->SetXY(20,45);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'SECTION: '.$section,0,0,'L');

                    $pdf->SetXY(20,50);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'MONTH  & YEAR: '.strtoupper($session2),0,0,'L');

                    $pdf->SetXY(340,40);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'BATCH: '.$sbatch,0,0);

                   $pdf->SetXY(340,45);
                   $pdf->SetFont('Times','B',10);
                   $pdf->Cell(0,10,'ACADEMIC YEAR: '.$academic_year,0,0);
                   $pdf->Ln(14);

                   $pdf->SetXY(340,50);
                   $pdf->SetFont('Times','B',10);
                   $pdf->Cell(0,10,'OVERALL PASS PERCENTAGE: '.round(($spass/$stotal)*100,2),0,0);
                   $pdf->Ln(10);

                  $pdf->SetX(20);
                 $pdf->SetWidths(array(15,35,150,180,20,20,20,20,20,20,25));
                  $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C'));
                  $pdf->SetFont('Times', 'B', 11);
                  $pdf->Row(array('S.No','Sub. Code','Name of the Subject','Name of the Faculty','Regd','Appd','Pass','Absent','Fail','Pass %','Avg GPA'));


                 }

                     $ksub=$subjects_core[$i];
                   if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                       $ksubname=$ksub;
                       $kfac=$ksub;
                     }else{
                       $ksubname=$subject_details[$ksub]['subname'];
                       $kfac=$subject_details[$ksub]['faculties'];
                       }
                       //var_dump($failed);
                       $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                       if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);
                       if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                       if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                       if(array_key_exists($ksub,$failed)) $kfailed=count($failed[$ksub]);
                       if(array_key_exists($ksub,$ab))  $kab=count($ab[$ksub]);
                       if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                       if(array_key_exists($ksub,$subavg)) $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);


                          if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                          $ksubname=$ksub;
                            $kfac=$ksub;
                          }else{
                              $ksubname=$subject_details[$ksub]['subname'];
                          $kfac=$subject_details[$ksub]['faculties'];
                          }

                          $pdf->SetX(20);
                          $pdf->SetWidths(array(15,35,150,180,20,20,20,20,20,20,25));
                          $pdf->SetAligns(array('C','C','L','L','C','C','C','C','C','C','C'));
                          $pdf->SetFont('Times', '', 11);
                      // $pdf->Row_Small2(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));
                       $pdf->Row(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));

                       $table.='<tr><td colspan="4"></td>';
                       $table.='<td>'.$sno++.'</td>';
                       $table.='<td style="text-align:center">'.$ksub.'</td>';
                       $table.='<td colspan="6" style="text-align:left">'.$ksubname.'</td>';
                       $table.='<td colspan="6"style="text-align:left">'.$kfac.'</td>';
                       $table.='<td style="text-align:center">'.$kreg.'</td>';
                       $table.='<td style="text-align:center">'.$kappd.'</td>';
                       $table.='<td style="text-align:center">'.$kpassed.'</td>';
                       $table.='<td style="text-align:center">'.$kab.'</td>';
                       $table.='<td style="text-align:center">'.$kfailed.'</td>';
                       $table.='<td style="text-align:center">'.$kpassper.'</td>';
                       $table.='<td style="text-align:center">'.$ksum.'</td>';
                       $table.='</tr>';

                       if($pdf->GetY() >265){
                         $new_page=TRUE;
                       }

                 }
                 if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                  $pdf->Ln(5);

                   $pdf->SetX(120);
                   $pdf->SetWidths(array(130,50,50,50));
                   $pdf->SetAligns(array('L','C','C','C'));
                 $pdf->Row_Cus(array('No. of Candidates Appeared :'.$stotal,'','No.of Arrears','No.of Students'));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates Passed :'.$spass,'',0,$ra0));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 9.0 GPA : '.$gpa9,'',1,$ra1));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 8.5 GPA : '.$gpa85,'',2,$ra2));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 8 GPA : '.$gpa8,'',3,$ra3));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 7.5 GPA : '.$gpa75,'',4,$ra4));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 7 GPA : '.$gpa7,'',5,$ra5));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 6.5 GPA : '.$gpa65,'',6,$ra6));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 6 GPA : '.$gpa6,'',7,$ra7));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 5.5 GPA : '.$gpa55,'',8,$ra8));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 5 GPA : '.$gpa5,'',9,$ra9));

                 $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Appeared :'.$stotal.'</td><td colspan="6" style="text-align:center"></td><td colspan="2">No.of Arrears</td><td colspan="2">No.of Students</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Passed :'.$spass.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">0</td><td colspan="2" style="text-align:center">'.$ra0.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 9.0 GPA : '.$gpa9.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">1</td><td colspan="2" style="text-align:center">'.$ra1.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.5 GPA : '.$gpa85.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">2</td><td colspan="2" style="text-align:center">'.$ra2.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.0 GPA : '.$gpa8.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">3</td><td colspan="2" style="text-align:center">'.$ra3.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.5 GPA : '.$gpa75.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">4</td><td colspan="2" style="text-align:center">'.$ra4.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.0 GPA : '.$gpa7.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">5</td><td colspan="2" style="text-align:center">'.$ra5.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6.5 GPA : '.$gpa65.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">6</td><td colspan="2" style="text-align:center">'.$ra6.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6 GPA : '.$gpa6.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">7</td><td colspan="2" style="text-align:center">'.$ra7.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5.5 GPA : '.$gpa55.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">8</td><td colspan="2" style="text-align:center">'.$ra8.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5 GPA : '.$gpa5.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">9</td><td colspan="2" style="text-align:center">'.$ra9.'</td></tr>';
                 $table.='</tr>';
               }
                 $pdf->Ln(5);
                 $pdf->SetX(120);
                   /* $pdf->SetWidths(array(25,15,15,15,15,15,15));
                 $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                 $pdf->Row_Small3(array('Subject Code','O','A+','A','B+','B','C'));
                 $kcolspan=$colspan-6;
                $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">Subject Code</td><td  style="text-align:center">O</td><td  style="text-align:center">A+</td><td  style="text-align:center">A</td><td  style="text-align:center">B+</td><td  style="text-align:center">B</td><td  style="text-align:center">C</td></tr>';

                   for($i=0;$i<count($subjects_core);$i++){
                     $ssub=$subjects_core[$i];
                     $pdf->SetX(120);
                     $pdf->SetWidths(array(25,15,15,15,15,15,15));
                     $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                     array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                      array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                      array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                       array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                       array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
                        array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;
                    $pdf->Row_Small3(array($ssub,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG));
                     //$pdf->Row_Small3(array($ssub,count($OG[$ssub]),count($APG[$ssub]),count($AG[$ssub]),count($BPG[$ssub]),count($BG[$ssub]),count($CG[$ssub])));
                     $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">'.$ssub.'</td><td  style="text-align:center">'.$ROG.'</td><td  style="text-align:center">'.$RAPG.'</td><td  style="text-align:center">'.$RAG.'</td><td  style="text-align:center">'.$RBPG.'</td><td  style="text-align:center">'.$RBG.'</td><td  style="text-align:center">'.$RCG.'</td></tr>';


                     }//hide

                       $table.='
                        <tr>
                         <td  colspan="21"></td>
                          </tr>
                        <tr>
                         <td  rowspan="2">S.No.</td>
                         <td  rowspan="2">Subject Code</td>
                          <td  rowspan="2" colspan="6">Subject Name</td>
                          <td  colspan="10">Grade Distribution</td>
                          <td  rowspan="2">Total No. of Students</td>
                          <td  rowspan="2">Grade Point Average</td>
                          <td rowspan="2">Pass Average</td>
                        </tr>
                         <tr>
                        <td>O</td>
                        <td>A+</td>
                        <td>A</td>
                        <td>B+</td>
                        <td>B</td>
                        <td>C</td>
                        <td>RA</td>
                        <td>W</td>
                        <td>AB</td>
                        <td>SA</td>
                      </tr>';

                      $pdf->AddPage();
                      $pdf->Ln(15);
                      $sno=1;
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',15);
                      $pdf->Cell(0,0,'Result Analyisis I - 16 Format for IQAC',0,0,'L');
                      $pdf->Ln(5);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',11);
                      $pdf->SetWidths(array(15,35,150,150,50,50,40));
                      $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                     //  $pdf->Row(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));
                       $pdf->Row_Header2(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));

                      for($i=0;$i<count($subjects_core);$i++){

                       $ssub=$subjects_core[$i];
                     array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                     array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                     array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                     array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                     array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
                     array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;

                     array_key_exists($ssub,$WD) ? $RWD=count($WD[$ssub]) : $RWD=0;
                     array_key_exists($ssub,$SA) ? $RSA=count($SA[$ssub]) : $RSA=0;

                     $ksub=$subjects_core[$i];
                     if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                       $ksubname=$ksub;
                       $kfac=$ksub;
                     }else{
                       $ksubname=$subject_details[$ksub]['subname'];
                       $kfac=$subject_details[$ksub]['faculties'];
                      }
                       //var_dump($failed);
                       $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                        if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                       if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);
                       if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                       if(array_key_exists($ksub,$failed)) $kfailed=count($failed[$ksub]);
                       if(array_key_exists($ksub,$ab))  $kab=count($ab[$ksub]);
                       if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                       if(array_key_exists($ksub,$subavg)) $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);

                       if($pdf->GetY() >270){
                       $pdf->AddPage();
                      $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',11);
                      $pdf->SetWidths(array(15,35,150,150,50,50,40));
                      $pdf->SetAligns(array('L','C','C','C','L','L','C'));
                      $pdf->Row_Header2(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));
                      }
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',11);
                      $pdf->SetWidths(array(15,35,150,15,15,15,15,15,15,15,15,15,15,50,50,40));
                      $pdf->SetAligns(array('L','C','L','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));
                      //$pdf->Row(array($sno,$ksub,$ksubname,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG,$kfailed,$RWD,$kab,$RSA,$kreg,$ksum,$kpassper));
                      $pdf->Row_Small4(array($sno,$ksub,$ksubname,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG,$kfailed,$RWD,$kab,$RSA,$kreg,$ksum,$kpassper));

                       $table.='<td>'.$sno++.'</td>';
                       $table.='<td style="text-align:center">'.$ksub.'</td>';
                       $table.='<td colspan="6" style="text-align:left">'.$ksubname.'</td>';
                       $table.='<td style="text-align:center">'.$ROG.'</td>';
                       $table.='<td style="text-align:center">'.$RAPG.'</td>';
                       $table.='<td style="text-align:center">'.$RAG.'</td>';
                       $table.='<td style="text-align:center">'.$RBPG.'</td>';
                       $table.='<td style="text-align:center">'.$RBG.'</td>';
                       $table.='<td style="text-align:center">'.$RCG.'</td>';
                       $table.='<td style="text-align:center">'.$kfailed.'</td>';
                       $table.='<td style="text-align:center">'.$RWD.'</td>';
                       $table.='<td style="text-align:center">'.$kab.'</td>';
                       $table.='<td style="text-align:center">'.$RSA.'</td>';
                       $table.='<td style="text-align:center">'.$kreg.'</td>';
                       $table.='<td style="text-align:center">'.$ksum.'</td>';
                       $table.='<td style="text-align:center">'.$kpassper.'</td>';
                       $table.='</tr>';
                           }
                        $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',13);
                      $pdf->SetWidths(array(160,20));
                      $pdf->SetAligns(array('L','C'));
                      $pdf->Row(array('No. of Students Passed in all Subjects',$spass));
                      $pdf->SetX(20);
                      $pdf->Row(array('Overall Pass Percentage',round(($spass/$stotal)*100,2)));

                     $table.='<tr><td colspan="21" style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan="8" style="text-align:center">No. of Students Passed in all Subjects</td><td style="text-align:center">'.$spass.'</td></tr>';
                  $table.='<tr><td colspan="8" style="text-align:center">Overall Pass Percentage</td><td style="text-align:center">'.round(($spass/$stotal)*100,2).'</td></tr>';

                   //  $table.='</tr>';

                $pdf->Ln(50);
                   $pdf->SetX(40);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'Faculty In-Charge (Result Analysis)',0,0);
                   $pdf->SetX(500);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'HoD',0,0);

                 $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="6" style="text-align:center">Faculty In-Charge (Result Analysis)</td><td colspan="15" style="text-align:center"></td><td colspan="6" style="text-align:center">HoD</td></tr>';


   }
   }
   }
   $table.='<tfoot><tr><td  style="text-align:center"><button type="button" class="btn btn-primary btn-sm btn-flat float-right" id="exportreport">Download </button></td></tr></tfoot>';

     $table.='</tbody></table>';
   if($voption==0){
     return array('result'=>true,'tab'=>$table);
     }else{
       ob_end_clean();
      $pdf->Output($br['degree'].' '.$br['programname'].' Semester '.$sem.' Result Analysis Data -'.$session2.'.pdf','I');
       ob_end_flush();
       }
       // }else{
       //   echo '<script>alert("Result Not Published");</script>';
       //   }
      }*/
	 	public function result_analysis_data($cycle,$regulation,$branch,$batch,$sem,$option,$voption,$ksubjects){

      //if($status==1){
        ob_start();
       define('FPDF_FONTPATH',APPPATH .'plugins/font/');
       require(APPPATH .'plugins/fpdf.php');
       require(APPPATH .'plugins/mc_table.php');
       require(APPPATH .'plugins/rotate.php');
       require(APPPATH .'plugins/pdf_result.php');
       $table = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive"  cellspacing="0" cellpadding="16" border="1" width="100%" id="slist">';

        $session2=date("M", strtotime($cycle));
        if(strtolower($session2)=='may') $month='April / May';
        if(strtolower($session2)=='nov') $month='November / December';
        $year2  = date("Y", strtotime($cycle));
        $session2   = $month.' '.$year2;
        $br=$this->GM->get_branch_info($branch);
        $program=$branch;
       $pdf = new PDF('L','mm', array(297,594));
        $pdf->SetTitle($br['degree'].' '.$br['programname'].' Semester '.$sem.' Result Analysis Data -'.$session2);
        $pdf->SetMargins(6, 2, 6, 2);
         $pdf->AliasNbPages();

         $sectionarr=array();
         if($sem==1){
           if($program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
            $program2=$program;  $program=1000;
             }else{
               $program2=1000;
               }
           }
         if($program==1000 && $sem==1){
           if($program2==1000){
             $this->db->select('distinct(section_I) as section');
             $this->db->where(array('year_of_joining'=>$batch,'status'=>'active'));
              $this->db->where_in('program', array(1001,1002,1003,3001,3002,3003,5001,5002));
              $this->db->where('section_I is not null');
              $this->db->order_by('section_I');
             $sql=$this->db->get('student');
             }else{
               $this->db->select('distinct(section) as section');
               $this->db->where(array('year_of_joining'=>$batch,'status'=>'active'));
                $this->db->where_in('program', array($program2));
                $this->db->where('section is not null');
                $this->db->order_by('section');
               $sql=$this->db->get('student');
               }

         }else{
            $this->db->select('distinct(section)');
           $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'status'=>'active'));
            $this->db->where_in('section', array('A','B','C'));
           $sql=$this->db->get('student');
           }
     //   print_r($this->db->last_query());
        $section='';
        $var=0;
        if($sql->num_rows() >0){
          $num=0;

          $var=$sql->num_rows();
          foreach ($sql->result() as $srow) {
            if($srow->section !='' && $srow->section !=NULL){
              $sectionarr[]=$srow->section;
              $num++;
                    if($var-1==$num){
                    $section.= $srow->section.' & ';
                  }else{
                    $section.=$srow->section.' , ';
                  }
              }

          }
          $section=substr($section,0,-2);
          }else{
              $section='-';
            }
         if($var==1){
           $section='-';
           }


             $this->db->select('duration_in_yrs');
             $this->db->where("program_id", $program);
             $sql2=$this->db->get('program');
             $srow2=$sql2->row();
             $to=$batch + $srow2->duration_in_yrs;
             $sbatch=$batch.' - '.$to;


             $month=date("m",strtotime($cycle));
             $year=date("Y",strtotime($cycle));
             if(substr($month, 0, 1)==0){
               $month=substr(date("m",strtotime($cycle)),1);
             }
             if($month >=1 && $month <=6){
                 $year=$year-1;
                 $y=substr($year,-2);
                 $y=$y+1;
                 $mid=$year.'-'.$y;
             }else{
                 $y=substr($year,-2);
                 $y=$y+1;
                 $mid=$year.'-'.$y;
             }
             $academic_year=$mid;
             $s_core=$s_oe=0;
             if($option==0){
               $dbtab='valuation1 c';
               $valuation=' (BEFORE REVALUATION)';
               }else{
                 $dbtab='marks c';
                 $valuation=' (AFTER REVALUATION)';
                 }

            $subjects_core=$subjects_oe=$subjects_credit=$subject_details=array();

          if($voption==1){
              if($sem==1 && $program==1000){
              $this->db->select('distinct(a.subcode)');
              $this->db->from('sublink a');
              $this->db->join('subject b','a.subcode=b.subject_code');
              $this->db->where(array('a.batch'=>$batch,'a.cycle'=>$cycle,'a.sem'=>$sem,'a.program'=>1000,'a.subtype'=>0,'b.regulation'=>$regulation));
             if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                $this->db->where('b.subject_code',$ksubjects);
                }
              $this->db->where_not_in('b.type',array('online course','ncc','vac'));
              $this->db->order_by('a.subcode');
              $sql3=$this->db->get();
              }else{
                $this->db->select('distinct(a.subcode)');
                $this->db->from('sublink a');
                $this->db->join('subject b','a.subcode=b.subject_code');
                $this->db->where(array('a.batch'=>$batch,'a.program'=>$branch,'a.cycle'=>$cycle,'a.sem'=>$sem,'a.subtype'=>0,'b.regulation'=>$regulation));
               if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                  $this->db->where('b.subject_code',$ksubjects);
                  }
                $this->db->where_not_in('b.type',array('online course','ncc','vac'));
                $this->db->order_by('a.subcode');
                $sql3=$this->db->get();
                }
               //  echo $this->db->last_query();
             // exit();
             if($sql3->num_rows() >0){
                 foreach ($sql3->result() as $srow3) {
                   $staffname='';
                   $s_core++;
                   $subjects_core[]=$srow3->subcode;
                   $subs=$this->GM->get_subject_info($srow3->subcode);
                   $this->db->select('distinct(a.staffid)');
                   $this->db->from('staff a');
                   $this->db->join('sublink b','a.staffid=b.staffid');
                   if($sem==1 && $program==1000){
                     $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>1000,'cycle'=>$cycle));
                     }else{
                       $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>$branch,'cycle'=>$cycle));
                       }

                   $ksql1=$this->db->get();
                   if($ksql1->num_rows() > 0){
                     foreach ($ksql1->result() as $krow1) {
                       $sid=$krow1->staffid;
                       $sdetail=$this->GM->get_staff_info($sid);
                      $staffname.='Dr. '.$sdetail['staffname'].', ';
                     }
                     }
                     $subject_details[$srow3->subcode]['subname']=$subs['subname'];
                     $subject_details[$srow3->subcode]['faculties']=substr($staffname,0,-2);
                   $subjects_credit[$srow3->subcode]['credits']= $subs['credit'];
                 }
               }

               if($sem==1 && $program==1000){
               $this->db->select('distinct(a.subcode),d.credits');
               $this->db->from('sublink a');
               $this->db->join('student_course_registration b','a.subcode=b.subject_code');
               $this->db->join('student c','b.register_no=c.register_no');
               $this->db->join('subject d','d.subject_code=b.subject_code');
               $this->db->where(array('c.year_of_joining'=>$batch,'b.semester'=>$sem,'a.program'=>1000,'a.cycle'=>$cycle,'a.subtype'=>1,'d.regulation'=>$regulation));
              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                 $this->db->where('b.subject_code',$ksubjects);
                 }
               $this->db->order_by('a.subcode');
               $sql4=$this->db->get();
               }else{
                 $this->db->select('distinct(a.subcode),d.credits');
                 $this->db->from('sublink a');
                 $this->db->join('student_course_registration b','a.subcode=b.subject_code');
                 $this->db->join('student c','b.register_no=c.register_no');
                 $this->db->join('subject d','d.subject_code=b.subject_code');
                 $this->db->where(array('c.year_of_joining'=>$batch,'a.program'=>$program,'b.semester'=>$sem,'a.cycle'=>$cycle,'a.subtype'=>1,'d.regulation'=>$regulation));
                if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                   $this->db->where('b.subject_code',$ksubjects);
                   }
                  $this->db->group_by('d.subject_code');
                 $this->db->order_by('a.subcode');
                 $sql4=$this->db->get();
                 }

                 // echo $this->db->last_query();
              //exit();
               if($sql4->num_rows() >0){
                   foreach ($sql4->result() as $srow4 ){
                     $s_oe++;
                     $subjects_oe[]=$srow4->subcode;
                     $subjects_credit[$srow4->subcode]['credits']= $srow4->credits;
                   }
                 }


             // echo $this->db->last_query();
              //exit();


           }else{
             if($sem==1 && $program==1000){
               $this->db->select('distinct(a.subcode)');
               $this->db->from('sublink a');
               $this->db->join('subject b','a.subcode=b.subject_code');
               $this->db->where(array('a.batch'=>$batch,'a.cycle'=>$cycle,'a.sem'=>$sem,'a.program'=>1000,'b.regulation'=>$regulation));
              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                 $this->db->where('b.subject_code',$ksubjects);
                 }
               $this->db->where_not_in('b.type',array('online course','ncc','vac'));
               $this->db->order_by('a.subcode');
               $sql3=$this->db->get();
               //print_r($this->db->last_query());
               }else{
                 $this->db->select('distinct(a.subcode)');
                 $this->db->from('sublink a');
                 $this->db->join('subject b','a.subcode=b.subject_code');
                 $this->db->where(array('a.batch'=>$batch,'a.program'=>$branch,'a.cycle'=>$cycle,'a.sem'=>$sem,'b.regulation'=>$regulation));
                if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                   $this->db->where('b.subject_code',$ksubjects);
                }
                 $this->db->where_not_in('b.type',array('online course','ncc','vac'));
                 $this->db->order_by('a.subcode');
                 $sql3=$this->db->get();
                 }

             if($sql3->num_rows() >0){
                 foreach ($sql3->result() as $srow3) {
                   $staffname='';
                   $s_core++;
                   $subjects_core[]=$srow3->subcode;
                   $subs=$this->GM->get_subject_info($srow3->subcode);
                   $this->db->select('distinct(a.staffid)');
                   $this->db->from('staff a');
                   $this->db->join('sublink b','a.staffid=b.staffid');
                   if($sem==1 && $program==1000){
                       $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>1000,'cycle'=>$cycle));
                     }else{
                       $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>$branch,'cycle'=>$cycle));
                     }

                   $ksql1=$this->db->get();
                   if($ksql1->num_rows() > 0){
                     foreach ($ksql1->result() as $krow1) {
                       $sid=$krow1->staffid;
                       $sdetail=$this->GM->get_staff_info($sid);
                      $staffname.='Dr. '.$sdetail['staffname'].', ';
                     }
                     }
                     $subject_details[$srow3->subcode]['subname']=$subs['subname'];
                     $subject_details[$srow3->subcode]['faculties']=substr($staffname,0,-2);
                   $subjects_credit[$srow3->subcode]['credits']= $subs['credit'];
                 }
               }
             }
           //  var_dump($subjects_core);
          // var_dump( $subjects_oe);
             $rank=1;

         $students=$d=$stud_result=$subavg=$secarray=array();
            $sumraCount=array();
            $stotal=$spass=0;
                $regd=$appd=$passed=$ab=$failed=array();
                $gpa9=$gpa85=$gpa8=$gpa75=$gpa7=$gpa65=$gpa6=$gpa55=$gpa5=0;
                $ra0=$ra1=$ra2=$ra3=$ra4=$ra5=$ra6=$ra7=$ra8=$ra9=0;
                // *** FIX: Added $CPG to the grade arrays ***
                $SG = $OG = $APG = $AG = $BPG = $BG = $CPG = $CG = $SA = $WD = array();
                if($program==1000 && $sem==1){
                  $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section_I as section');
                  $this->db->from('student a');
                  $this->db->join('student_course_registration b','a.register_no=b.register_no');
                  if($program2==1000){
                    $this->db->where(array('a.year_of_joining'=>$batch,'a.status'=>'active','b.registration_date'=>$cycle));
                   $this->db->where_in('a.program', array(1000,1001,1002,1003,3001,3002,3003,5001,5002));
                    }else{
                      $regno='3122'.substr($batch,-2).$program2;
                     $this->db->where(array('a.year_of_joining'=>$batch,'a.status'=>'active','b.registration_date'=>$cycle));
                       $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
                      }

                  $this->db->order_by('a.section_I asc,a.register_no asc');
                  $query2=$this->db->get();
                  }else{

                    $this->db->select('distinct(a.register_no),a.name,a.regulation,a.year_of_joining,a.program,a.section');
                    $this->db->from('student a');
                    $this->db->join('student_course_registration b','a.register_no=b.register_no');
                    $this->db->where(array('a.year_of_joining'=>$batch,'a.program'=>$branch,'a.status'=>'active','b.registration_date'=>$cycle));
                   // $this->db->where_in('admission_mode',array('regular','Lateral'));
                 //  $this->db->where('a.register_no',3122223002001);
                    $query2=$this->db->get();
                    }
               //   print_r($this->db->last_query());

               if($query2->num_rows() >0){
                 foreach($query2->result() as $row2){

                     $register_no    =trim($row2->register_no);
                     $name           =trim($row2->name);
                     $studsection    =trim($row2->section ?? '');
                     $regulation     =$row2->regulation;
                     $max_oe         =0;
                     $this->db->select("*");
                     $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle,'status'=>2));
                     $dnosql=$this->db->get('dummyno');
                     if($dnosql->num_rows() >0){
                       $dbtab='marks c';
                       }
                       //$witheld=FALSE;
                      // $wh=$this->GM->withheld($register_no,$cycle);
                    //   if($wh['wh_status'] ==1){
                      //   $witheld=TRUE;
                      //   }
                      //  if($witheld ==FALSE){

                      $notexist=FALSE;
                      $credits_registered=0;
                      $credits_earned=0;
                      $gradepoints_earned=0;
                      $raCount=0;
                      $cgpa=0;
                      $stud_oe_subs=array();
                        $this->db->select('distinct(a.subcode)');
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code');
                        $this->db->join('student c','b.register_no=c.register_no');
                        $this->db->join('subject d','d.subject_code=b.subject_code');
                         if( $studsection !='' &&  $studsection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=> $studsection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));

                         }

                        $this->db->order_by('a.subcode');
                        $ksql4=$this->db->get();
                        if($ksql4->num_rows() >0){
                            foreach ($ksql4->result() as $ksrow4 ){
                              $stud_oe_subs[]=$ksrow4->subcode;
                            }
                          }

                      // echo $this->db->last_query();
                      // exit();
                      $credits_registered= $this->GM->get_registered_credits_sem($register_no,$sem);
                      //print_r($this->db->last_query());
                      $this->db->select("distinct(a.subject_code)");
                     $this->db->from('student_course_registration a');
                     $this->db->join('mapping b','a.registration_id=b.registration_id');
                     $this->db->join($dbtab,'b.dummyno=c.dummyno');
                     $this->db->join('subject d','a.subject_code=d.subject_code');
                     $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                     $this->db->where_in('c.grade',array('RA','SA','AB'));
                     $this->db->where_not_in('d.type',array('online course','ncc','vac','project','lab'));
                     $query4=$this->db->get();
                     $raCount=$query4->num_rows();

                     $this->db->select("distinct(a.subject_code)");
                    $this->db->from('student_course_registration a');
                    $this->db->join('mapping b','a.registration_id=b.registration_id');
                    $this->db->join('marks c','b.dummyno=c.dummyno');
                    $this->db->join('subject d','a.subject_code=d.subject_code');
                    $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                    $this->db->where_in('c.grade',array('RA','SA','AB'));
                    $this->db->where_in('d.type',array('project','lab'));
                    $query4=$this->db->get();
                    $raCount=$raCount+$query4->num_rows();


                    $this->db->select("distinct(a.subject_code)");
                   $this->db->from('student_course_registration a');
                   $this->db->join('mapping b','a.registration_id=b.registration_id');
                   $this->db->join('marks c','b.dummyno=c.dummyno');
                   $this->db->join('subject d','a.subject_code=d.subject_code');
                   $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                   $this->db->where_in('c.grade',array('RA','SA','AB'));
                   $this->db->where_in('d.subcat',array('tcpl50'));
                   $mquery4=$this->db->get();
                   $raCount=$raCount+$mquery4->num_rows();
                    $sumraCount[$register_no]=$raCount;


                       /*   if($voption==1){
                        $this->db->select("b.subject_code,c.dummyno");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                       // $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($studsection !='' &&  $studsection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=> $studsection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
                          //echo $this->db->last_query();
                         //exit();
                          }else{ */

                                $this->db->select("a.subject_code,b.dummyno");
                        $this->db->from('student_course_registration a');
                        $this->db->join('mapping b','a.registration_id=b.registration_id');
                      //  $this->db->join('marks c','b.dummyno=c.dummyno');
                        $this->db->join('subject d','a.subject_code=d.subject_code');
                        $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                        if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('d.subject_code',$ksubjects);
                           }
                        // $this->db->where_not_in('c.grade',array('W','SA','AB'));
                        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
                        $query6=$this->db->get();
                         // }

                      //  echo $this->db->last_query();
                        // exit();
                      // print_r($this->db->last_query());
                        if($query6->num_rows() >0){
                        foreach ($query6->result() as $row6) {
                         // if(in_array($row6->subject_code, $subjects_oe)) {
                            //$subject='OE/Hons./Minor';
                         // }else{
                            $subject=$row6->subject_code;
                            $dummyno=$row6->dummyno;
                           // }

                      
// First, get the subject details to check if it's tcpl50
$this->db->select('subcat');
$this->db->from('subject');
$this->db->where('subject_code', $subject);
$subcat_query = $this->db->get();
$is_tcpl50 = false;
if($subcat_query->num_rows() > 0) {
    $subcat_row = $subcat_query->row();
    if(isset($subcat_row->subcat) && $subcat_row->subcat == 'tcpl50') {
        $is_tcpl50 = true;
    }
}

// For BEFORE REVALUATION (option=0)
if($option == 0) {
    // Try valuation1 first for ALL subjects (including tcpl50)
    $this->db->select("e.credits as credits_earned, (c.gradepoint * e.credits) as gradepoints_earned, c.gradepoint, c.grade, c.result, a.flag");
    $this->db->from('student_course_registration a');
    $this->db->join('mapping b', 'a.registration_id = b.registration_id');
    $this->db->join('valuation1 c', 'b.dummyno = c.dummyno');
    $this->db->join('subject e', 'a.subject_code = e.subject_code');
    $this->db->where('b.dummyno', $dummyno);
    $query61 = $this->db->get();
    
    // If valuation1 has no data, try marks table as fallback
    if($query61->num_rows() == 0) {
        $this->db->select("e.credits as credits_earned, (c.gradepoint * e.credits) as gradepoints_earned, c.gradepoint, c.grade, c.result, a.flag");
        $this->db->from('student_course_registration a');
        $this->db->join('mapping b', 'a.registration_id = b.registration_id');
        $this->db->join('marks c', 'b.dummyno = c.dummyno');
        $this->db->join('subject e', 'a.subject_code = e.subject_code');
        $this->db->where('b.dummyno', $dummyno);
        $query61 = $this->db->get();
    }
} else {
    // For AFTER REVALUATION (option=1), use marks table
    $this->db->select("e.credits as credits_earned, (c.gradepoint * e.credits) as gradepoints_earned, c.gradepoint, c.grade, c.result, a.flag");
    $this->db->from('student_course_registration a');
    $this->db->join('mapping b', 'a.registration_id = b.registration_id');
    $this->db->join('marks c', 'b.dummyno = c.dummyno');
    $this->db->join('subject e', 'a.subject_code = e.subject_code');
    $this->db->where('b.dummyno', $dummyno);
    $query61 = $this->db->get();
}
                       // echo $this->db->last_query();exit();
                        if($query61->num_rows() >0){
                         $row61=$query61->row();
                          $regd[$subject][]=$register_no;

                          if(strtolower($row61->result)=='pass' && $row61->gradepoint >=5){
                            //$mst.=$subject.',';
                             if($row61->grade=='S') $SG[$subject][]=$register_no;
							 if($row61->grade=='O') $OG[$subject][]=$register_no;
                             if($row61->grade=='A+') $APG[$subject][]=$register_no;
                             if($row61->grade=='A') $AG[$subject][]=$register_no;
                             if($row61->grade=='B+') $BPG[$subject][]=$register_no;
                             if($row61->grade=='B') $BG[$subject][]=$register_no;
                             if($row61->grade=='C+') $CPG[$subject][]=$register_no;
                             if($row61->grade=='C') $CG[$subject][]=$register_no;
                              $flag=$row61->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row61->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row61->gradepoints_earned;
                            }
                            $subavg[$subject][]=$row61->gradepoints_earned/$row61->credits_earned;
                            $passed[$subject][]=$register_no;
                             $appd[$subject][]=$register_no;
                            }else if(strtolower($row61->result)=='fail'){
                              $failed[$subject][]=$register_no;
                               $appd[$subject][]=$register_no;

                              } elseif(strtolower($row61->result)=='w'){
                                    $WD[$subject][]=$register_no;
                                }else if(strtolower($row61->result)=='ab'){
                                    $regd[$subject][]=$register_no;
                                    $ab[$subject][]=$register_no;
                                    $appd[$subject][]=$register_no; // AB students are considered appeared
                                }else if(strtolower($row61->result)=='sa'){
                                    $SA[$subject][]=$register_no;
                                }

                          if(strtolower($row61->result)=='pass'){
                              $result='P';
                            }else if(strtolower($row61->result)=='fail'){
                              $result='F';
                              }else{
                                $result=$row61->result;
                                }

                          $stud_result[$register_no][$subject]['grade']=$row61->grade;
                          $stud_result[$register_no][$subject]['GP']=$row61->gradepoint;
                          $stud_result[$register_no][$subject]['GP_earned']=$row61->gradepoints_earned;
                          $stud_result[$register_no][$subject]['result']=$result;
                        }
                        }

                       // if($register_no==3122233001125){
                       //    echo $register_no.' '. $credits_earned.' '.$gradepoints_earned;
                       // }
                        }

                       // var_dump( $regd);


                       if($voption==1){
                         $s=1;
                        // $this->db->select("a.subject_code,d.credits as credits_earned, (c.gradepoint * d.credits) as gradepoints_earned,c.gradepoint,c.grade,c.result,a.flag");
                        // $this->db->from('student_course_registration a');
                        // $this->db->join('mapping b','a.registration_id=b.registration_id');
                        // $this->db->join('marks c','b.dummyno=c.dummyno');
                        // $this->db->join('subject d','a.subject_code=d.subject_code');
                        // $this->db->join('sublink e','d.subject_code=e.subcode and e.cycle=a.registration_date and a.semester=e.sem');
                        //  $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle,'a.registration_date'=>$cycle,'e.subtype'=>1,'e.program'=>$branch,'e.batch'=>$batch));
                        // if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                        //    $this->db->where('d.subject_code',$ksubjects);
                        // }
                        // $this->db->where_not_in('d.type',array('online course','ncc','vac','project','lab'));
                        // $this->db->group_by('a.register_no','d.subject_code');
                        // $query6=$this->db->get();


                        $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($studsection !='' && $studsection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$studsection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
						 if($query6->num_rows() ==0){

						 $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');

                         $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));
                          if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
						 }
                      //   echo $this->db->last_query();
                      // exit();
                        if($query6->num_rows() >0){
                        foreach ($query6->result() as $row6) {

                        $subject=$row6->subject_code;
                          //
                          if(strtolower($row6->result)=='pass' && $row6->gradepoint >=5){

                            if($row6->grade=='S') $SG['OE/Hons./Minor-'.$s][]=$register_no;
							if($row6->grade=='O') $OG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A+') $APG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A') $AG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B+') $BPG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B') $BG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='C+') $CPG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='C') $CG['OE/Hons./Minor-'.$s][]=$register_no;

                            //$credits_earned=$credits_earned+$row6->credits_earned;
                           // $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                             $flag=$row6->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row6->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                            }
                              $subavg['OE/Hons./Minor-'.$s][]=$row6->gradepoints_earned/$row6->credits_earned;
                            $passed['OE/Hons./Minor-'.$s][]=$register_no;
                             $appd['OE/Hons./Minor-'.$s][]=$register_no;
                             $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            }else if(strtolower($row6->result)=='ab'){
                           $regd['OE/Hons./Minor-'.$s][]=$register_no;
                          $ab['OE/Hons./Minor-'.$s][]=$register_no;
                          $appd['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result)=='fail'){
                            $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            $failed['OE/Hons./Minor-'.$s][]=$register_no;
                            $appd['OE/Hons./Minor-'.$s][]=$register_no;
                            //var_dump($failed);
                           }else if(strtolower($row6->result)=='w'){
                            $WD['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result)=='sa'){
                            $SA['OE/Hons./Minor-'.$s][]=$register_no;
                         }
                              //if($register_no==3122233001125){
                              //    echo $register_no.' '.$subject.' '. $row6->credits_earned.' '.$row6->gradepoints_earned.'</br>';
                              // }
                               // if($register_no==195001001)
                               //    $pdf->SetTitle($register_no.' '.$subject.' '. $credits_earned.' '.$gradepoints_earned);
                          if(strtolower($row6->result)=='pass'){
                              $result='P';
                            }else if(strtolower($row6->result)=='fail'){
                              $result='F';
                              }else{
                                $result=$row6->result;
                                }

                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['grade']=$row6->grade;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP']=$row6->gradepoint;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP_earned']=$row6->gradepoints_earned;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['result']=$result;
                            $s++;
                        }
                        }

                 }

                         //if($register_no==3122223002001){
                          //  echo $register_no.' '. $credits_earned.' '.$gradepoints_earned;
                          //var_dump( $stud_result);
                      //  }
//

                                  if($credits_registered  >0 && $gradepoints_earned >0 )
                                  {
                                       $cgpa=round(($gradepoints_earned / $credits_registered),3);
                                         // if($register_no==3122233001125){
                                         //    echo $register_no.' '. $sumgradepoints.' '.$sumcredits;
                                         // }

                                  }else{
                                    //  echo $register_no.' '.$name.' '.$sumgradepoints.' '.$sumcredits.'</br>';
                                        $cgpa=0;
                                   }

                                   $students[$register_no]['cgpa']=$cgpa;
                                   $students[$register_no]['name']=$name;
                                   $students[$register_no]['section']=$studsection;
                                   $students[$register_no]['credits_earned']=$credits_earned;
                                   $students[$register_no]['gradepoints_earned']=$gradepoints_earned;
                                   $students[$register_no]['electives_hons_mins_subjects']=$stud_oe_subs;
                    //  }//withheld loop end

                 }

                 //var_dump($stud_result);
                // var_dump( $students);

                                       arsort($students);
                                         $n=1;
                                         $max_oe=0;
                                         foreach ($students as $key => $val) {
                                          if(count($val['electives_hons_mins_subjects']) > $max_oe){
                                                  $max_oe=count($val['electives_hons_mins_subjects']);
                                          }
                                          // $witheld=FALSE;
                                          // $wh=$this->GM->withheld($key,$cycle);
                                        //   if($wh['wh_status'] ==1){
                                          //   $witheld=TRUE;
                                            // }
                                        //    if($witheld ==FALSE){
                                           if(in_array($val['cgpa'],$d))
                                           {
                                             $rank--;
                                             $n++;
                                           }else{
                                             array_push($d,$val['cgpa']);
                                             $rank=$n;
                                             $n++;
                                           }
                                           $students[$key]['ra']=$sumraCount[$key];
                                           if($sumraCount[$key] ==0){
                                            $students[$key]['rank']=$rank++;
                                           // if(!$students[$key]['cgpa'])  $students[$key]['cgpa_no']='';
                                            $students[$key]['cgpa_no']=$students[$key]['cgpa'];
                                            $spass=$spass+1;
                                            $ra0=$ra0+1;
                                            if($students[$key]['cgpa'] > 9) {$gpa9=$gpa9+1;}
                                            if($students[$key]['cgpa'] > 8.5 && $students[$key]['cgpa'] <= 9) {$gpa85=$gpa85+1;}
                                            if($students[$key]['cgpa'] > 8  && $students[$key]['cgpa'] <= 8.5) {$gpa8=$gpa8+1;}
                                            if($students[$key]['cgpa'] > 7.5 && $students[$key]['cgpa'] <= 8) {$gpa75=$gpa75+1;}
                                            if($students[$key]['cgpa'] > 7 && $students[$key]['cgpa'] <= 7.5) {$gpa7=$gpa7+1;}
                                            if($students[$key]['cgpa'] > 6.5 && $students[$key]['cgpa'] <= 7) {$gpa65=$gpa65+1;}
                                            if($students[$key]['cgpa'] > 6 && $students[$key]['cgpa'] <= 6.5) {$gpa6=$gpa6+1;}
                                            if($students[$key]['cgpa'] > 5.5 && $students[$key]['cgpa'] <= 6) {$gpa55=$gpa55+1;}
                                            if($students[$key]['cgpa'] < 5.5) { $gpa5=$gpa5+1; }
                                         }else{

                                           $arrears=$sumraCount[$key];
                                          if($arrears==1) $ra1=$ra1+1;
                                          if($arrears==2) $ra2=$ra2+1;
                                          if($arrears==3) $ra3=$ra3+1;
                                          if($arrears==4) $ra4=$ra4+1;
                                          if($arrears==5) $ra5=$ra5+1;
                                          if($arrears==6) $ra6=$ra6+1;
                                          if($arrears==7) $ra7=$ra7+1;
                                          if($arrears==8) $ra8=$ra8+1;
                                          if($arrears==9) $ra9=$ra9+1;
                                           $students[$key]['rank']='-';
                                           $students[$key]['cgpa_no']='-';
                                         }

                                         if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                                                //if($s_oe >0){


                                                  //  if($stud_result[$key]['OE/Hons./Minor']['result'] !='AB'){
                                                    //  $stotal=$stotal+1;

                                                  //  }
                                               // }else{
												   if (array_key_exists($key, $stud_result)) {
                                                     if($stud_result[$key][$ksubjects]['result'] !='AB'){
                                                      $stotal=$stotal+1;
                                                     }
												   }
                                               // }
                                          }else{
                                               $stotal=$stotal+1;
                                          }

                                     //  echo $key.' '.$stud_result[$key][$ksubjects]['result'].'</br>';
                                    //   }//witheld loop
                                       }

                                     //  var_dump($stud_result);
                                       // var_dump( $students);
                                     //  echo $stotal;
                                     //  exit();
                                     $s=1;
                                    // echo 'e-'.$max_oe;
                                   //  exit();
                                     for($i=0;$i<$max_oe;$i++){
                                    //  $subjects_core[]='OE/Hons./Minor-'.$s;
                                      $subjects_credit['OE/Hons./Minor-'.$s]['credits']='3';
                                       $s++;
                                     }
                                       //if($s_oe >0){
                                      //   $subjects_core[]='OE/Hons./Minor';
                                         //$subjects_credit['OE/Hons./Minor']['credits']='3';
                                        // }

                                        //$_SESSION['core_subject_count']=count($subjects_core);
                                      //  $_SESSION['elective_subject_count']=count($subjects_oe);

                                        $_SESSION['core_subjects']=$subjects_core;
                                        $_SESSION['elective_subjects']=$subjects_oe;
                                        $_SESSION['subjects_credits']=$subjects_credit;
                                        $thead='
                                          <tr style="text-align:center !important">
                                          <td rowspan="3" class="cell-29">S.No.</td>
                                          <td rowspan="3" class="cell-29">Section</td>
                                          <td rowspan="3" width="10%"  class="cell-29">Register No.</td>
                                          <td rowspan="3" width="15%" class="cell-29">Name</td>';
                                        $header=array('S.No.','Register No.','Name');
                                         $np=array(10,30,70);
                                          $tr1='';
                                          $tr2='';
                                          $tr3='';
                                          $colspan=3;
                                           // var_dump($subjects_core);
                                    //  var_dump( $subjects_oe);
                                        $ns=array('C','C','C');
                                        if($voption==1){
                                           for($i=0;$i<count($subjects_core);$i++){
                                              $sub=$subjects_core[$i];
                                              array_push($np,28);
                                              array_push($ns,'C');
                                              array_push($header,"$sub");
                                           }
                                              $s=1;
                                            for($i=0;$i<$max_oe;$i++){
                                                array_push($np,28);
                                                array_push($ns,'C');
                                                array_push($header,"OE/Hons./Minor-".$s);
                                                $s++;
                                            }
                                        }else{
                                           for($i=0;$i<count($subjects_core);$i++){
                                           $sub=$subjects_core[$i];
                                           $tr1 .='<td colspan="4" class="cell-29">'.$sub.'</td>';
                                           $tr2 .='<td colspan="4" class="cell-52">'.$subjects_credit[$sub]['credits'].'</td>';
                                           $tr3 .='<td class="cell-39">Lt.Gr.</td><td class="cell-39">Gr.Pt.</td><td class="cell-39">GP. Ernd.</td><td class="cell-39">R</td>';
                                            $colspan=$colspan+4;
                                           }

                                        }

                                           $thead.=$tr1;
                                             if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){

                                                $thead.='<td rowspan="3" class="cell-29">Total Credits Earned</td>
                                                <td rowspan="3" class="cell-29">Total GP Earned</td>
                                                <td rowspan="3" class="cell-29">GPA</td>
                                                <td rowspan="3" class="cell-29">No of Arrears</td>
                                                <td rowspan="3" class="cell-29">GPA (No Arr.)</td>
                                                <td rowspan="3" class="cell-29">Rank</td>
                                                </tr>';
                                           }
                                           $thead.='<tr>'.$tr2.'</tr>';
                                           $thead.='<tr>'.$tr3.'</tr>';

                                             if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                                               $colspan=$colspan+6;
                                               array_push($header,'Total Credits Earned','Total GP Earned','GPA','No of Arrears','GPA (No Arr.)','Rank');
                                               array_push($np,15,15,15,15,15,15);
                                               array_push($ns,'C','C','C','C','C','C');
                                            }
                                        //  echo $np.'</br>';echo $ns.'</br>';echo $subs.'</br>';
                                          //var_dump($header);
                                          //var_dump($np);
                                         // var_dump($ns);
                         $new_page=TRUE;
                         $str3=$str4=array();
                         $str1=7;
                         $str2='C';
                           if($voption==1){
                                for($i=0;$i<count($subjects_core)*4;$i++){
                                    $str3[]=$str1;
                                    $str4[]=$str2;
                                }
                                  for($i=0;$i<$max_oe*4;$i++){
                                    $str3[]=$str1;
                                    $str4[]=$str2;
                                  }
                           }else{
                               for($i=0;$i<count($subjects_core)*4;$i++){
                                  $str3[]=$str1;
                                  $str4[]=$str2;
                                }
                           }

                          //$np2=$ns2=$header2=array();
                              if($voption==1){
                              $np2=array(10,30,70);
                              $np2=array_merge($np2,$str3);
                              array_push($np2,15,15,15,15,15,15);
                              $ns2=array('C','L','L');
                              $ns2=array_merge($ns2,$str4);
                              array_push($ns2,'C','C','C','C','C','C');
                              }
                        //  var_dump($np2);
                      //    var_dump($ns2);
                      $sno=1;

                      ksort($students);
                      //var_dump($students);
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.').'</td></tr>';
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.'(An Autonomous Institution, Affiliated to Anna University, Chennai)'.'</td></tr>';
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.'DEPARTMENT OF '.strtoupper($br['department']).'</td></tr>';
                      $table.='<tr><td colspan='.$colspan.' style="text-align:center">'.'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation.'</td></tr>';

                      $kcolspan=$colspan-6;
                      $table.='<tr><td colspan="3" style="text-align:center">'.'SEMESTER: '.$sem.'</td></tr>';
                      $table.='<tr><td colspan="3" style="text-align:center">'.'SECTION: '.$section.'</td></tr>';
                      $table.='<tr><td colspan="3" style="text-align:center">'.'MONTH  & YEAR: '.strtoupper($session2).'</td></tr>';
                      $table.='<tr><td colspan="3" style="text-align:center">'.'BATCH: '.$sbatch.'</td></tr>';
                      $table.='<tr><td colspan='.$kcolspan.' style="text-align:center"></td><td colspan="6" style="text-align:center">'.'ACADEMIC YEAR: '.$academic_year.'</td></tr>';

                      $table.=$thead;
                      $table.='<tbody>';
                         foreach ($students as $key => $val) {
                           $witheld=FALSE;
                           $wh=$this->GM->withheld($key,$cycle);
                           if($wh['wh_status'] ==1){
                             $witheld=TRUE;
                             }
                           if ($new_page) {

                                      $new_page = false;
                                      $pdf->AddPage();
                                      $pdf->Image(base_url().'assets/images/ssn_logo3.png', 30,15, 25, 22);
                                       $pdf->SetY(15);
                                       $pdf->SetFont('Times', 'B', 14);
                                       $pdf->Cell(0,0,strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.'),0,0,'C');
                                       $pdf->SetY(16);
                                       $pdf->SetFont('Times','',12);
                                       $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                                       $pdf->Ln(7);
                                       $pdf->SetFont('Times','B',13);
                                       $pdf->Cell(0,10,'DEPARTMENT OF '.strtoupper($br['department']),0,0,'C');
                                       $pdf->Ln(7);
                                       $pdf->SetFont('Times','B',13);
                                       $pdf->Cell(0,10,'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation,0,0,'C');
                                     //  $pdf->Ln(5);
                                       $pdf->SetXY(20,40);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'SEMESTER: '.$sem,0,0,'L');

                                       $pdf->SetXY(20,45);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'SECTION: '.$section,0,0,'L');

                                       $pdf->SetXY(20,50);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'MONTH  & YEAR: '.strtoupper($session2),0,0,'L');

                                       $pdf->SetXY(340,40);
                                       $pdf->SetFont('Times','B',10);
                                       $pdf->Cell(0,10,'BATCH: '.$sbatch,0,0);

                                      $pdf->SetXY(340,45);
                                      $pdf->SetFont('Times','B',10);
                                      $pdf->Cell(0,10,'ACADEMIC YEAR: '.$academic_year,0,0);
                                      $pdf->Ln(14);

                                      // if(count($subjects_core) >=11){
                                         $pdf->SetX(20);
                                     //  }else{
                                          // $pdf->SetX(20);
                                        // }

                                      $pdf->SetWidths($np);
                                      $pdf->SetAligns($ns);
                                      $pdf->SetFont('Times', 'B', 11);
                                      $pdf->Row_Header($header);
                           }



                               $table.='<tr>';
                              $table.='<td>'.$sno.'</td>';
                               $table.='<td style="text-align:center">'.$val['section'].'</td>';
                              $table.='<td style="text-align:center">'.$key.'</td>';
                              $table.='<td style="text-align:left">'.$val['name'].'</td>';
                              $row_res=array($sno++,$key,$val['name']);
                              $td='';
                                  for($i=0;$i<count($subjects_core);$i++){
                                        $pgrade=$pgp=$pgpe=$presult='';
                                        $ksub=$subjects_core[$i];

                                        if($witheld ==FALSE){

                                          $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$subjects_core[$i]));
                                        $iquery=$this->db->get('student_course_registration');
                                        if($iquery->num_rows()==0){
                                             $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$ksubjects));
                                        $iquery=$this->db->get('student_course_registration');
                                        }
                                       // print_r($this->db->last_query());
                                       // exit();
                                        if($iquery->num_rows() ==1){
                                          if (isset($stud_result[$key])){
                                            if(array_key_exists($ksub,$stud_result[$key]))
                                            {
                                              $pgrade= $stud_result[$key][$ksub]['grade'];
                                              $pgp= $stud_result[$key][$ksub]['GP'];
                                              $pgpe= $stud_result[$key][$ksub]['GP_earned'];
                                              $presult= $stud_result[$key][$ksub]['result'];
                                            }

                                            $td.='<td  style="text-align:center">'.$pgrade.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgp.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgpe.'</td>';
                                            $td.='<td  style="text-align:center">'.$presult.'</td>';
                                            array_push($row_res,$pgrade,$pgp,$pgpe,$presult);
                                          }else{

                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              array_push($row_res,'','','','');

                                          }


                                        }else{
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          array_push($row_res,'-','-','-','-');
                                        }

                                      }else{
                                        if($wh['wh_cat']=='WH1'){
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          array_push($row_res,'','','','');
                                        }else{
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          array_push($row_res,$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat']);

                                        }
                                      }
                                    }

                                    for($i=0;$i<count($subjects_oe);$i++){
                                        $pgrade=$pgp=$pgpe=$presult='';
                                        $ksub=$subjects_oe[$i];

                                        if($witheld ==FALSE){

                                          $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$subjects_oe[$i]));
                                        $iquery=$this->db->get('student_course_registration');
                                       // print_r($this->db->last_query());
                                       // exit();
                                        if($iquery->num_rows() ==1){
                                          if (isset($stud_result[$key])){
                                            if(array_key_exists($ksub,$stud_result[$key]))
                                            {
                                              $pgrade= $stud_result[$key][$ksub]['grade'];
                                              $pgp= $stud_result[$key][$ksub]['GP'];
                                              $pgpe= $stud_result[$key][$ksub]['GP_earned'];
                                              $presult= $stud_result[$key][$ksub]['result'];
                                            }

                                            $td.='<td  style="text-align:center">'.$pgrade.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgp.'</td>';
                                            $td.='<td  style="text-align:center">'.$pgpe.'</td>';
                                            $td.='<td  style="text-align:center">'.$presult.'</td>';

                                          }else{

                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';
                                              $td.='<td  style="text-align:center"></td>';


                                          }


                                        }else{
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';
                                          $td.='<td  style="text-align:center">-</td>';

                                        }

                                      }else{
                                        if($wh['wh_cat']=='WH1'){
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';
                                          $td.='<td  style="text-align:center"></td>';

                                        }else{
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                          $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';


                                        }
                                      }
                                    }
                                    //var_dump($val['electives_hons_mins_subjects']);
                                    $oe=array();
                                    foreach($val['electives_hons_mins_subjects'] as $ksub){
                                      $oe[]= $ksub;
                                    }
                                    //if($key==3122223002002){
                                      //var_dump($subjects_core);
                                     // var_dump($val['electives_hons_mins_subjects']);
                                     // var_dump($oe);
                                     // exit();
                                   // }

                                        $s=1;
                                        for($i=0;$i<$max_oe;$i++){
                                          if(isset($oe[$i])) {
                                         $ksub=$oe[$i];
                                        $pgrade=$pgp=$pgpe=$presult='';
                                        if($witheld ==FALSE){

                                          $this->db->select('*');
                                        $this->db->where(array('register_no' =>$key,'subject_code'=>$ksub));
                                        $iquery=$this->db->get('student_course_registration');
                                       // echo $key.' '.$this->db->last_query().'</br>';
                                     //  print_r($this->db->last_query());
                                    // exit();
                                        if($iquery->num_rows() ==1){
                                          if (isset($stud_result[$key])){
                                            if(array_key_exists('OE/Hons./Minor-'.$s,$stud_result[$key]))
                                            {
                                              $pgrade= $stud_result[$key]['OE/Hons./Minor-'.$s]['grade'];
                                              $pgp =$stud_result[$key]['OE/Hons./Minor-'.$s]['GP'];
                                              $pgpe= $stud_result[$key]['OE/Hons./Minor-'.$s]['GP_earned'];
                                              $presult= $stud_result[$key]['OE/Hons./Minor-'.$s]['result'];
                                                //var_dump($stud_result);
                                                array_push($row_res,$pgrade,$pgp,$pgpe,$presult);
                                            }

                                          }else{
                                              array_push($row_res,'','','','');
                                          }
                                        }else{
                                          array_push($row_res,'-','-','-','-');
                                        }

                                      }else{
                                        if($wh['wh_cat']=='WH1'){

                                          array_push($row_res,'','','','');
                                        }else{

                                          array_push($row_res,$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat']);

                                        }
                                      }
                                        }else{
                                           array_push($row_res,'-','-','-','-');
                                        }
                                        $s++;
                                        }


                                    if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                                      if($witheld ==FALSE){
                                           array_push($row_res,$val['credits_earned'],$val['gradepoints_earned'],$val['cgpa'],$val['ra'],$val['cgpa_no'] ?? null,$val['rank']);
                                      }else{
                                         if($wh['wh_cat'] == 'WH1'){
                                             array_push($row_res,'','','','','','');
                                         }else{
                                           array_push($row_res,$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat'],$wh['wh_cat']);
                                         }
                                      }

                                  }  //else{
                                     //array_push($row_res);
                                   // }

                                 $table.=$td;
                                   if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){

                                       if($witheld ==FALSE){
                                       $table.='<td  style="text-align:center">'.$val['credits_earned'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['gradepoints_earned'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['cgpa'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['ra'].'</td>';
                                       $table.='<td  style="text-align:center">'.$val['cgpa_no'] ?? null.'</td>';
                                       $table.='<td  style="text-align:center">'.$val['rank'].'</td>';
                                       $table.='<tr>';
                                   }else{

                                     if($wh['wh_cat'] == 'WH1'){
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='<td  style="text-align:center"></td>';
                                       $table.='</tr>';
                                     }else{
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                       $td.='<td  style="text-align:center">'.$wh['wh_cat'].'</td>';
                                        $table.='</tr>';

                                     }

                                   }
                                 }

                                 if($voption==1){
                                  //if(count($subjects_core) >=11){
                                    $pdf->SetX(20);
                                 // }else{
                                     // $pdf->SetX(20);
                                   // }
                               $pdf->SetWidths($np2);
                               $pdf->SetAligns($ns2);
                               $pdf->SetFont('Times', '',11);
                             //  var_dump($row_res);
                               $pdf->Row_Small($row_res);
                                //$pdf->Row($row_res);
                               if($pdf->GetY() >265){
                                 $new_page=TRUE;
                               }
                                 }


                  }
                  if($voption==1){
                   $s=1;
                   //echo 'm-'.$max_oe;
                   //exit();
                  for($i=0;$i<$max_oe;$i++){
                     $subjects_core[]='OE/Hons./Minor-'.$s;
                     $s++;
                  }
                  }

                  $new_page=TRUE;
                  $sno=1;
                  $kcolspan=$colspan-10;
				  $ov=0;
				  if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                  $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan="18" style="text-align:center"></td><td colspan="7" style="text-align:center">'.'OVERALL PASS PERCENTAGE: '.$ov.'</td></tr>';
                 $table.='<tr> <td colspan="4"></td>';
                 $table.='<td>S.No</td><td>Sub. Code</td><td colspan="6">Name of the Subject</td><td colspan="6">Name of the Faculty</td><td>Regd</td><td>Appd</td><td>Pass</td><td>Absent</td><td>Fail</td><td>Pass %</td><td>Avg GPA</td>';
                   $table.='</tr>';

                  for($i=0;$i<count($subjects_core);$i++){
                             if ($new_page) {

                               $new_page = false;
                               $pdf->AddPage();
                               $pdf->Image(base_url().'assets/images/ssn_logo3.png', 30,15, 25, 22);
                                $pdf->SetY(15);
                                $pdf->SetFont('Times', 'B', 14);
                                $pdf->Cell(0,0,strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.'),0,0,'C');
                                $pdf->SetY(16);
                                $pdf->SetFont('Times','',12);
                                $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                                $pdf->Ln(7);
                                $pdf->SetFont('Times','B',13);
                                $pdf->Cell(0,10,'DEPARTMENT OF '.strtoupper($br['department']),0,0,'C');
                                $pdf->Ln(7);
                                $pdf->SetFont('Times','B',13);
                                $pdf->Cell(0,10,'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation,0,0,'C');
                              //  $pdf->Ln(5);


                                $pdf->SetXY(20,40);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'SEMESTER: '.$sem,0,0,'L');

                                $pdf->SetXY(20,45);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'SECTION: '.$section,0,0,'L');

                                $pdf->SetXY(20,50);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'MONTH  & YEAR: '.strtoupper($session2),0,0,'L');

                                $pdf->SetXY(340,40);
                                $pdf->SetFont('Times','B',10);
                                $pdf->Cell(0,10,'BATCH: '.$sbatch,0,0);

                               $pdf->SetXY(340,45);
                               $pdf->SetFont('Times','B',10);
                               $pdf->Cell(0,10,'ACADEMIC YEAR: '.$academic_year,0,0);
                               $pdf->Ln(14);

								 $ov=0;
				                 if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                               $pdf->SetXY(340,50);
                               $pdf->SetFont('Times','B',10);
                               $pdf->Cell(0,10,'OVERALL PASS PERCENTAGE: '. $ov,0,0);
                               $pdf->Ln(10);

                              $pdf->SetX(20);
                              $pdf->SetWidths(array(15,35,150,180,20,20,20,20,20,20,25));
                              $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C'));
                              $pdf->SetFont('Times', 'B', 11);
                              $pdf->Row(array('S.No','Subject Code','Name of the Subject','Name of the Faculty','Regd','Appd','Pass','Absent','Fail','Pass %','Avg GPA'));

                              }
                        $ksub=$subjects_core[$i];

                        if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                          $ksubname=$ksub;
                            $kfac=$ksub;
                         }else{
                              $ksubname=$subject_details[$ksub]['subname'];
                          $kfac=$subject_details[$ksub]['faculties'];
                          }


                          //if(array_key_exists($ksub,$stud_result[$key]))
                         // {
                           $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                         if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);

                          if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                         if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                         if(array_key_exists($ksub,$failed))  $kfailed=count($failed[$ksub]);
                         if(array_key_exists($ksub,$ab)) $kab=count($ab[$ksub]);
                         if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                         if(array_key_exists($ksub,$subavg))  $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);

                          $pdf->SetX(20);
                          $pdf->SetWidths(array(15,35,150,180,20,20,20,20,20,20,25));
                          $pdf->SetAligns(array('C','C','L','L','C','C','C','C','C','C','C'));
                          $pdf->SetFont('Times', '', 11);
                          //$pdf->Row_Small2(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));
                          $pdf->Row(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));
                         $table.='<tr><td colspan="4"></td>';
                         $table.='<td>'.$sno++.'</td>';
                         $table.='<td style="text-align:center">'.$ksub.'</td>';
                         $table.='<td colspan="6" style="text-align:left">'.$ksubname.'</td>';
                         $table.='<td colspan="6" style="text-align:left">'.$kfac.'</td>';
                         $table.='<td style="text-align:center">'.$kreg.'</td>';
                         $table.='<td style="text-align:center">'.$kappd.'</td>';
                         $table.='<td style="text-align:center">'.$kpassed.'</td>';
                         $table.='<td style="text-align:center">'.$kab.'</td>';
                         $table.='<td style="text-align:center">'.$kfailed.'</td>';
                         $table.='<td style="text-align:center">'.$kpassper.'</td>';
                         $table.='<td style="text-align:center">'.$ksum.'</td>';
                         $table.='</tr>';
                           //}
                          if($pdf->GetY() >265){
                            $new_page=TRUE;
                          }

                    }
                       if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                    $pdf->Ln(5);

                   $pdf->SetX(120);
                   $pdf->SetWidths(array(130,50,50,50));
                   $pdf->SetAligns(array('L','C','C','C'));
                   $pdf->Row_Cus(array('No. of Candidates Appeared :'.$stotal,'','No.of Arrears','No.of Students'));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates Passed :'.$spass,'',0,$ra0));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 9.0 GPA : '.$gpa9,'',1,$ra1));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 8.5 GPA : '.$gpa85,'',2,$ra2));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 8 GPA : '.$gpa8,'',3,$ra3));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 7.5 GPA : '.$gpa75,'',4,$ra4));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 7 GPA : '.$gpa7,'',5,$ra5));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 6.5 GPA : '.$gpa65,'',6,$ra6));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 6 GPA : '.$gpa6,'',7,$ra7));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 5.5 GPA : '.$gpa55,'',8,$ra8));
                   $pdf->SetX(120);
                   $pdf->Row_Cus(array('No. of Candidates scored more than 5 GPA : '.$gpa5,'',9,$ra9));

                   $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Appeared :'.$stotal.'</td><td colspan="6" style="text-align:center"></td><td colspan="2">No.of Arrears</td><td colspan="2">No.of Students</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Passed :'.$spass.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">0</td><td colspan="2" style="text-align:center">'.$ra0.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 9.0 GPA : '.$gpa9.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">1</td><td colspan="2" style="text-align:center">'.$ra1.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.5 GPA : '.$gpa85.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">2</td><td colspan="2" style="text-align:center">'.$ra2.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.0 GPA : '.$gpa8.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">3</td><td colspan="2" style="text-align:center">'.$ra3.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.5 GPA : '.$gpa75.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">4</td><td colspan="2" style="text-align:center">'.$ra4.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.0 GPA : '.$gpa7.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">5</td><td colspan="2" style="text-align:center">'.$ra5.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6.5 GPA : '.$gpa65.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">6</td><td colspan="2" style="text-align:center">'.$ra6.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6 GPA : '.$gpa6.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">7</td><td colspan="2" style="text-align:center">'.$ra7.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5.5 GPA : '.$gpa55.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">8</td><td colspan="2" style="text-align:center">'.$ra8.'</td></tr>';
                   $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5 GPA : '.$gpa5.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">9</td><td colspan="2" style="text-align:center">'.$ra9.'</td></tr>';
                   $table.='</table>';
                 }

                   $pdf->Ln(5);
                   $pdf->SetX(120);
                  /* $pdf->SetWidths(array(25,15,15,15,15,15,15));
                   $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                   $pdf->Row_Small3(array('Subject Code','O','A+','A','B+','B','C'));
                   $kcolspan=$colspan-6;
                   $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                   $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">Subject Code</td><td  style="text-align:center">O</td><td  style="text-align:center">A+</td><td  style="text-align:center">A</td><td  style="text-align:center">B+</td><td  style="text-align:center">B</td><td  style="text-align:center">C</td></tr>';
               //    $table.='<tr><td colspan='.$kcolspan.' style="text-align:center"></td>';
                    /* for($i=0;$i<count($subjects_core);$i++){
                       $ssub=$subjects_core[$i];
                       $pdf->SetX(120);
                       $pdf->SetWidths(array(25,15,15,15,15,15,15));
                       $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                        array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                         array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                         array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                          array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                          array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
                           array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;
                       $pdf->Row_Small3(array($ssub,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG));
                       $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">'.$ssub.'</td><td  style="text-align:center">'.$ROG.'</td><td  style="text-align:center">'.$RAPG.'</td><td  style="text-align:center">'.$RAG.'</td><td  style="text-align:center">'.$RBPG.'</td><td  style="text-align:center">'.$RBG.'</td><td  style="text-align:center">'.$RCG.'</td></tr>';
                       }*/
                     //  $table.='</table>';


                      $table.='
                        <tr>
                         <td  colspan="21">Result Analyisis I - 16 Format for IQAC</td>
                          </tr>
                        <tr>
                         <td  rowspan="2">S.No.</td>
                         <td  rowspan="2">Subject Code</td>
                          <td  rowspan="2" colspan="6">Subject Name</td>
                          <td  colspan="12">Grade Distribution</td>
                          <td  rowspan="2">Total No. of Students</td>
                          <td  rowspan="2">Grade Point Average</td>
                          <td rowspan="2">Pass Average</td>
                        </tr>
                         <tr>
                        <td>S</td>
						<td>O</td>
                        <td>A+</td>
                        <td>A</td>
                        <td>B+</td>
                        <td>B</td>
						<td>C+</td>
                        <td>C</td>
                        <td>RA</td>
                        <td>W</td>
                        <td>AB</td>
                        <td>SA</td>
                      </tr>';
                      $pdf->AddPage();
                       $pdf->Ln(15);
                      $sno=1;
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',15);
                      $pdf->Cell(0,0,'Result Analyisis I - 16 Format for IQAC',0,0,'L');
                      $pdf->Ln(5);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',11);
                      $pdf->SetWidths(array(15,35,150,150,50,50,40));
                      $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                     //  $pdf->Row(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));
                       $pdf->Row_Header2(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));

                      for($i=0;$i<count($subjects_core);$i++){

                       $ssub=$subjects_core[$i];
					    array_key_exists($ssub,$SG) ? $RSG=count($SG[$ssub]) : $RSG=0;
                     array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                     array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                     array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                     array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                     array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
                     array_key_exists($ssub,$CPG) ? $RCPG=count($CPG[$ssub]) : $RCPG=0;
                     array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;
                     array_key_exists($ssub,$WD) ? $RWD=count($WD[$ssub]) : $RWD=0;
                     array_key_exists($ssub,$SA) ? $RSA=count($SA[$ssub]) : $RSA=0;
                     array_key_exists($ssub,$ab) ? $RAB=count($ab[$ssub]) : $RAB=0; // FIXED: Added AB count

                     $ksub=$subjects_core[$i];
                     if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                       $ksubname=$ksub;
                       $kfac=$ksub;
                     }else{
                       $ksubname=$subject_details[$ksub]['subname'];
                       $kfac=$subject_details[$ksub]['faculties'];
                       }
                       //var_dump($failed);
                       $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                      if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                       if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);
                       if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                       if(array_key_exists($ksub,$failed)) $kfailed=count($failed[$ksub]);
                       if(array_key_exists($ksub,$ab))  $kab=count($ab[$ksub]);
                       if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                       if(array_key_exists($ksub,$subavg)) $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);
                      if($pdf->GetY() >270){
                       $pdf->AddPage();
                      $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',11);
                      $pdf->SetWidths(array(15,35,150,150,50,50,40));
                      $pdf->SetAligns(array('L','C','C','C','L','L','C'));
                      $pdf->Row_Header2(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));
                      }
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',11);
                      $pdf->SetWidths(array(15,35,150,15,15,15,15,15,15,15,15,15,50,50,40));
                      $pdf->SetAligns(array('L','C','L','C','C','C','C','C','C','C','C','C','C','C','C','C'));
                      //$pdf->Row(array($sno,$ksub,$ksubname,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG,$kfailed,$RWD,$kab,$RSA,$kreg,$ksum,$kpassper));
                      $pdf->Row_Small4(array($sno,$ksub,$ksubname,$RSG,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCPG,$RCG,$kfailed,$RWD,$RAB,$RSA,$kreg,$ksum,$kpassper)); // FIXED: Using $RAB instead of $kab

                       $table.='<td>'.$sno++.'</td>';
                       $table.='<td style="text-align:center">'.$ksub.'</td>';
                       $table.='<td  colspan="6" style="text-align:left">'.$ksubname.'</td>';
					    $table.='<td style="text-align:center">'.$RSG.'</td>';
                       $table.='<td style="text-align:center">'.$ROG.'</td>';
                       $table.='<td style="text-align:center">'.$RAPG.'</td>';
                       $table.='<td style="text-align:center">'.$RAG.'</td>';
                       $table.='<td style="text-align:center">'.$RBPG.'</td>';
                       $table.='<td style="text-align:center">'.$RBG.'</td>';
					   $table.='<td style="text-align:center">'.$RCPG.'</td>';
                       $table.='<td style="text-align:center">'.$RCG.'</td>';
                       $table.='<td style="text-align:center">'.$kfailed.'</td>';
                       $table.='<td style="text-align:center">'.$RWD.'</td>';
                       $table.='<td style="text-align:center">'.$RAB.'</td>'; // FIXED: Using $RAB for AB count
                       $table.='<td style="text-align:center">'.$RSA.'</td>';
                       $table.='<td style="text-align:center">'.$kreg.'</td>';
                       $table.='<td style="text-align:center">'.$ksum.'</td>';
                       $table.='<td style="text-align:center">'.$kpassper.'</td>';
                       $table.='</tr>';
                           }

                      $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',13);
                      $pdf->SetWidths(array(160,20));
                      $pdf->SetAligns(array('L','C'));
                      $pdf->Row(array('No. of Students Passed in all Subjects',$spass));
                      $pdf->SetX(20);
					  $ov=0;
				      if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                      $pdf->Row(array('Overall Pass Percentage',$ov));

                      $table.='<tr><td colspan="21" style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan="8" style="text-align:center">No. of Students Passed in all Subjects</td><td style="text-align:center">'.$spass.'</td></tr>';
				   $ov=0;
				   if($stotal >0) $ov=round(($spass/$stotal)*100,2);
                  $table.='<tr><td colspan="8" style="text-align:center">Overall Pass Percentage</td><td style="text-align:center">'.$ov.'</td></tr>';

                   $pdf->Ln(50);
                   $pdf->SetX(40);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'Faculty In-Charge (Result Analysis)',0,0);
                   $pdf->SetX(500);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'HoD',0,0);

                 $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                   $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="6" style="text-align:center">Faculty In-Charge (Result Analysis)</td><td colspan="15" style="text-align:center"></td><td colspan="6" style="text-align:center">HoD</td></tr>';

      }


      if(count($sectionarr) >0){
        foreach ($sectionarr as $ssection) {


           $this->db->select('distinct(a.subcode)');
           $this->db->from('sublink a');
           $this->db->join('subject b','a.subcode=b.subject_code');
           if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
              $this->db->where('b.subject_code',$ksubjects);
              }
           $this->db->where(array('a.batch'=>$batch,'a.program'=>$branch,'a.cycle'=>$cycle,'a.section'=>$ssection,'a.subtype'=>0,'b.regulation'=>$regulation));
           $this->db->where_not_in('b.type',array('online course','ncc','vac'));
           $this->db->order_by('a.subcode');
           $sql3=$this->db->get();
         // print_r($this->db->last_query());
           if($sql3->num_rows() >0){
               foreach ($sql3->result() as $srow3) {
                 $staffname='';
                 $subs=$this->GM->get_subject_info($srow3->subcode);
                 $this->db->select('distinct(a.staffid)');
                 $this->db->from('staff a');
                 $this->db->join('sublink b','a.staffid=b.staffid');
                 $this->db->where(array('b.subcode'=>$srow3->subcode,'b.program'=>$branch,'section'=>$ssection,'cycle'=>$cycle));
                 $ksql1=$this->db->get();
                 if($ksql1->num_rows() > 0){
                   foreach ($ksql1->result() as $krow1) {
                     $sid=$krow1->staffid;
                     $sdetail=$this->GM->get_staff_info($sid);
                    $staffname.='Dr. '.$sdetail['staffname'].', ';
                   }
                   }
                   $subject_details[$srow3->subcode]['subname']=$subs['subname'];
                   $subject_details[$srow3->subcode]['faculties']=substr($staffname,0,-2);
                 $subjects_credit[$srow3->subcode]['credits']= $subs['credit'];
               }
             }
              $stotal=$spass=0;
              $subavg=array();
             $regd=$appd=$passed=$ab=$failed=array();
             $gpa9=$gpa85=$gpa8=$gpa75=$gpa7=$gpa65=$gpa6=$gpa55=$gpa5=0;
             $ra0=$ra1=$ra2=$ra3=$ra4=$ra5=$ra6=$ra7=$ra8=$ra9=0;
              // *** FIX: Added $CPG to the grade arrays ***
              $SG = $OG = $APG = $AG = $BPG = $BG = $CPG = $CG = $SA = $WD = array();

            if($program==1000 && $sem==1){
              $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section_I as section');
              $this->db->from('student a');
              $this->db->join('student_course_registration b','a.register_no=b.register_no');
              $this->db->where(array('a.year_of_joining'=>$batch,'a.section_I'=>$ssection,'a.status'=>'active','b.registration_date'=>$cycle));
              $this->db->where_in('a.program', array(1001,1002,1003,3001,3002,3003,5001,5002));
              $this->db->order_by('a.section_I asc,a.register_no asc');
              $query2=$this->db->get();
              }else{
                $this->db->select('distinct(a.register_no),a.name,a.regulation,a.section');
                $this->db->from('student a');
                $this->db->join('student_course_registration b','a.register_no=b.register_no');
                $this->db->where(array('a.year_of_joining'=>$batch,'a.program'=>$branch,'a.section'=>$ssection,'a.status'=>'active','b.registration_date'=>$cycle));
               // $this->db->where_in('admission_mode',array('regular','Lateral'));
                $query2=$this->db->get();
                }
              //  print_r($this->db->last_query());
            if($query2->num_rows() >0){
              foreach($query2->result() as $row2){

                   $register_no    =trim($row2->register_no);
                   $name           =trim($row2->name);
                   $section        =trim($row2->section ?? '');
                   $regulation     =$row2->regulation;
                   $credits_earned=0;
                   $gradepoints_earned=0;
                   //$witheld=FALSE;
                   //$wh=$this->GM->withheld($register_no,$ecycle);
                  // if($wh['wh_status'] ==1){
                    // $witheld=TRUE;
                    // }
                  //  if($witheld ==FALSE){


                   if($voption==1){
                        $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($ssection !='' &&  $ssection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=> $ssection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>0,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();


                          }else{

                        $this->db->select("a.subject_code,d.credits as credits_earned, (c.gradepoint * d.credits) as gradepoints_earned,c.gradepoint,c.grade,c.result,d.type,d.subcat,a.flag");
                        $this->db->from('student_course_registration a');
                        $this->db->join('mapping b','a.registration_id=b.registration_id');
                        $this->db->join($dbtab,'b.dummyno=c.dummyno');
                        $this->db->join('subject d','a.subject_code=d.subject_code');
                        $this->db->where(array('a.register_no' =>$register_no,'a.semester' =>$sem,'b.exam_registration_date'=>$cycle));
                        if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('d.subject_code',$ksubjects);
                           }
                        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
                        $query6=$this->db->get();
                          }


                     if($query6->num_rows() >0){

                     foreach ($query6->result() as $row6) {
                      // if(in_array($row6->subject_code, $subjects_oe)) {
                        // $subject='OE/Hons./Minor';
                      // }else{
                         $subject=$row6->subject_code;
                         //}
                       $regd[$subject][]=$register_no;
                       if(strtolower($row6->result)=='pass' && $row6->gradepoint >=5){
						    if($row6->grade=='S') $SG[$subject][]=$register_no;
                         if($row6->grade=='O') $OG[$subject][]=$register_no;
                         if($row6->grade=='A+') $APG[$subject][]=$register_no;
                         if($row6->grade=='A') $AG[$subject][]=$register_no;
                         if($row6->grade=='B+') $BPG[$subject][]=$register_no;
                         if($row6->grade=='B') $BG[$subject][]=$register_no;
                         if($row6->grade=='C+') $CPG[$subject][]=$register_no;
                         if($row6->grade=='C') $CG[$subject][]=$register_no;
                          $flag=$row6->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row6->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                            }
                         $subavg[$subject][]=$row6->gradepoints_earned/$row6->credits_earned;
                         $passed[$subject][]=$register_no;
                          $appd[$subject][]=$register_no;
                         }else if(strtolower($row6->result)=='fail'){
                           $failed[$subject][]=$register_no;
                            $appd[$subject][]=$register_no;
                           }else if(strtolower($row6->result)=='ab'){
                               $regd[$subject][]=$register_no;
                               $ab[$subject][]=$register_no;
                               $appd[$subject][]=$register_no;
                           }
                     }

                     }

                       if($voption==1){
                         $s=1;
                         $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');
                         if($ssection !='' && $ssection !=NULL){
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$ssection));

                         }else{
                          $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));

                         }
                              if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                        $query6=$this->db->get();
                          if($query6->num_rows() ==0){

						 $this->db->select("b.subject_code,e.credits as credits_earned, (d.gradepoint * e.credits) as gradepoints_earned,d.gradepoint,d.grade,d.result,b.flag");
                        $this->db->from('sublink a');
                        $this->db->join('student_course_registration b','a.subcode=b.subject_code and a.sem=b.semester');
                        $this->db->join('mapping c','b.registration_id=c.registration_id and a.cycle=c.exam_registration_date');
                        $this->db->join('marks d','c.dummyno=d.dummyno');
                         $this->db->join('subject e','e.subject_code=b.subject_code and e.subject_code=a.subcode');

                         $this->db->where(array('b.register_no' =>$register_no,'b.semester' =>$sem,'b.registration_date'=>$cycle,'a.subtype'=>1,'a.program'=>$branch,'a.batch'=>$batch));
                          if($ksubjects !='' && $ksubjects !=NULL && $ksubjects !='-'){
                           $this->db->where('e.subject_code',$ksubjects);
                        }
                       $this->db->where_not_in('e.type',array('online course','ncc','vac'));
                        $this->db->group_by('b.subject_code');
                        $this->db->order_by('a.subcode');
                         $query6=$this->db->get();
						 }
                        if($query6->num_rows() >0){
                        foreach ($query6->result() as $row6) {

                        $subject=$row6->subject_code;
                          //
                          if(strtolower($row6->result)=='pass' && $row6->gradepoint >=5){
							  if($row6->grade=='S') $SG['OE/Hons./Minor-'.$s][]=$register_no;

                            if($row6->grade=='O') $OG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A+') $APG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='A') $AG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B+') $BPG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='B') $BG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='C+') $CPG['OE/Hons./Minor-'.$s][]=$register_no;
                            if($row6->grade=='C') $CG['OE/Hons./Minor-'.$s][]=$register_no;

                             $flag=$row6->flag;
                             if($flag !=1 && $flag !=2){
                                $credits_earned=$credits_earned+$row6->credits_earned;
                                $gradepoints_earned=$gradepoints_earned+$row6->gradepoints_earned;
                            }
                              $subavg['OE/Hons./Minor-'.$s][]=$row6->gradepoints_earned/$row6->credits_earned;
                            $passed['OE/Hons./Minor-'.$s][]=$register_no;
                             $appd['OE/Hons./Minor-'.$s][]=$register_no;
                             $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            }else if(strtolower($row6->result)=='ab'){
                           $regd['OE/Hons./Minor-'.$s][]=$register_no;
                          $ab['OE/Hons./Minor-'.$s][]=$register_no;
                          $appd['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result)=='fail'){
                            $regd['OE/Hons./Minor-'.$s][]=$register_no;
                            $failed['OE/Hons./Minor-'.$s][]=$register_no;
                            $appd['OE/Hons./Minor-'.$s][]=$register_no;
                            //var_dump($failed);
                           }else if(strtolower($row6->result)=='w'){
                            $WD['OE/Hons./Minor-'.$s][]=$register_no;
                         }else if(strtolower($row6->result)=='sa'){
                            $SA['OE/Hons./Minor-'.$s][]=$register_no;
                         }
                              //if($register_no==3122233001125){
                              //    echo $register_no.' '.$subject.' '. $row6->credits_earned.' '.$row6->gradepoints_earned.'</br>';
                              // }
                               // if($register_no==195001001)
                               //    $pdf->SetTitle($register_no.' '.$subject.' '. $credits_earned.' '.$gradepoints_earned);
                          if(strtolower($row6->result)=='pass'){
                              $result='P';
                            }else if(strtolower($row6->result)=='fail'){
                              $result='F';
                              }else{
                                $result=$row6->result;
                                }

                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['grade']=$row6->grade;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP']=$row6->gradepoint;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['GP_earned']=$row6->gradepoints_earned;
                          $stud_result[$register_no]['OE/Hons./Minor-'.$s]['result']=$result;
                            $s++;
                        }
                        }

                 }

              //   }//withhelp loop
              }

                                      foreach ($students as $key => $val) {
                                        $witheld=FALSE;
                                        $wh=$this->GM->withheld($key,$cycle);
                                        if($wh['wh_status'] ==1){
                                          $witheld=TRUE;
                                          }
                                         if($witheld ==FALSE){
                                        if($val['section']==$ssection){
                                          $students[$key]['ra']=$sumraCount[$key];
                                          if($sumraCount[$key] ==0){
                                           $students[$key]['rank']=$rank++;
                                           $students[$key]['cgpa_no']=$students[$key]['cgpa'];
                                           $spass=$spass+1;
                                           $ra0=$ra0+1;
                                           if($students[$key]['cgpa'] > 9) { $gpa9=$gpa9+1; }
                                           if($students[$key]['cgpa'] > 8.5 && $students[$key]['cgpa'] <= 9) {$gpa85=$gpa85+1;}
                                           if($students[$key]['cgpa'] > 8  && $students[$key]['cgpa'] <= 8.5) {$gpa8=$gpa8+1;}
                                           if($students[$key]['cgpa'] > 7.5 && $students[$key]['cgpa'] <= 8) {$gpa75=$gpa75+1;}
                                           if($students[$key]['cgpa'] > 7 && $students[$key]['cgpa'] <= 7.5) {$gpa7=$gpa7+1;}
                                           if($students[$key]['cgpa'] > 6.5 && $students[$key]['cgpa'] <= 7) {$gpa65=$gpa65+1;}
                                           if($students[$key]['cgpa'] > 6 && $students[$key]['cgpa'] <= 6.5) {$gpa6=$gpa6+1;}
                                           if($students[$key]['cgpa'] > 5.5 && $students[$key]['cgpa'] <= 6) {$gpa55=$gpa55+1;}
                                           if($students[$key]['cgpa'] < 5.5) {$gpa5=$gpa5+1;}

                                          // var_dump($students[$key]['cgpa']);
                                        }else{

                                          $arrears=$sumraCount[$key];
                                         if($arrears==1) $ra1=$ra1+1;
                                         if($arrears==2) $ra2=$ra2+1;
                                         if($arrears==3) $ra3=$ra3+1;
                                         if($arrears==4) $ra4=$ra4+1;
                                         if($arrears==5) $ra5=$ra5+1;
                                         if($arrears==6) $ra6=$ra6+1;
                                         if($arrears==7) $ra7=$ra7+1;
                                         if($arrears==8) $ra8=$ra8+1;
                                         if($arrears==9) $ra9=$ra9+1;
                                          $students[$key]['rank']='-';
                                          $students[$register_no]['cgpa_no']='-';
                                        }
                                        $stotal=$stotal+1;
                                          }
                                      }//witheld end
                                    }


               $new_page=TRUE;
               $sno=1;
               $kcolspan=$colspan-3;
               $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
               $kcolspan=$colspan-6;
               $table.='<tr><td colspan="3" style="text-align:center">'.'SEMESTER: '.$sem.'</td></tr>';
               $table.='<tr><td colspan="3" style="text-align:center">'.'SECTION: '.$section.'</td></tr>';
               $table.='<tr><td colspan="3" style="text-align:center">'.'MONTH  & YEAR: '.strtoupper($session2).'</td></tr>';
               $table.='<tr><td colspan="3" style="text-align:center">'.'BATCH: '.$sbatch.'</td></tr>';
               $table.='<tr><td colspan='.$kcolspan.' style="text-align:center"></td><td colspan="6" style="text-align:center">'.'ACADEMIC YEAR: '.$academic_year.'</td></tr>';
               $table.='<td><td colspan="18" style="text-align:center"></td><td colspan="7" style="text-align:center">'.'OVERALL PASS PERCENTAGE: '.round(($spass/$stotal)*100,2).'</td></tr>';
              $table.='<tr> <td colspan="4"></td>';
              $table.='<td>S.No</td><td>Sub. Code</td><td colspan="6">Name of the Subject</td><td colspan="6">Name of the Faculty</td><td>Regd</td><td>Appd</td><td>Pass</td><td>Absent</td><td>Fail</td><td>Pass %</td><td>Avg GPA</td>';
                $table.='</tr>';
                   //var_dump($subjects_core);
               for($i=0;$i<count($subjects_core);$i++){
                 if ($new_page) {

                   $new_page = false;
                   $pdf->AddPage();
                   $pdf->Image(base_url().'assets/images/ssn_logo3.png', 30,15, 25, 22);
                    $pdf->SetY(15);
                    $pdf->SetFont('Times', 'B', 14);
                    $pdf->Cell(0,0,strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.'),0,0,'C');
                    $pdf->SetY(16);
                    $pdf->SetFont('Times','',12);
                    $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                    $pdf->Ln(7);
                    $pdf->SetFont('Times','B',13);
                    $pdf->Cell(0,10,'DEPARTMENT OF '.strtoupper($br['department']),0,0,'C');
                    $pdf->Ln(7);
                    $pdf->SetFont('Times','B',13);
                    $pdf->Cell(0,10,'RESULT ANALYSIS FOR AUTONOMOUS, '.strtoupper($session2).$valuation,0,0,'C');
                  //  $pdf->Ln(5);


                    $pdf->SetXY(20,40);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'SEMESTER: '.$sem,0,0,'L');

                    $pdf->SetXY(20,45);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'SECTION: '.$section,0,0,'L');

                    $pdf->SetXY(20,50);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'MONTH  & YEAR: '.strtoupper($session2),0,0,'L');

                    $pdf->SetXY(340,40);
                    $pdf->SetFont('Times','B',10);
                    $pdf->Cell(0,10,'BATCH: '.$sbatch,0,0);

                   $pdf->SetXY(340,45);
                   $pdf->SetFont('Times','B',10);
                   $pdf->Cell(0,10,'ACADEMIC YEAR: '.$academic_year,0,0);
                   $pdf->Ln(14);

                   $pdf->SetXY(340,50);
                   $pdf->SetFont('Times','B',10);
                   $pdf->Cell(0,10,'OVERALL PASS PERCENTAGE: '.round(($spass/$stotal)*100,2),0,0);
                   $pdf->Ln(10);

                  $pdf->SetX(20);
                 $pdf->SetWidths(array(15,35,150,180,20,20,20,20,20,20,25));
                  $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C'));
                  $pdf->SetFont('Times', 'B', 11);
                  $pdf->Row(array('S.No','Sub. Code','Name of the Subject','Name of the Faculty','Regd','Appd','Pass','Absent','Fail','Pass %','Avg GPA'));


                 }

                     $ksub=$subjects_core[$i];
                   if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                       $ksubname=$ksub;
                       $kfac=$ksub;
                     }else{
                       $ksubname=$subject_details[$ksub]['subname'];
                       $kfac=$subject_details[$ksub]['faculties'];
                       }
                       //var_dump($failed);
                       $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                       if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);
                       if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                       if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                       if(array_key_exists($ksub,$failed)) $kfailed=count($failed[$ksub]);
                       if(array_key_exists($ksub,$ab))  $kab=count($ab[$ksub]);
                       if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                       if(array_key_exists($ksub,$subavg)) $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);


                          if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                          $ksubname=$ksub;
                            $kfac=$ksub;
                          }else{
                              $ksubname=$subject_details[$ksub]['subname'];
                          $kfac=$subject_details[$ksub]['faculties'];
                          }

                          $pdf->SetX(20);
                          $pdf->SetWidths(array(
    15,  // S.No.
    35,  // Subject Code
    150, // Subject Name
    // 12 grade columns (S, O, A+, A, B+, B, C+, C, RA, W, AB, SA)
    15, 15, 15, 15, 15, 15, 15, 15, 15, 15, 15, 15,
    22,  // Total No. of Students
    22,  // Grade Point Average
    22   // Pass Average
));
$pdf->SetAligns(array(
    'C', // S.No.
    'C', // Subject Code
    'L', // Subject Name
    // Grade columns all centered
    'C','C','C','C','C','C','C','C','C','C','C','C',
    'C', // Total Students
    'C', // GPA
    'C'  // Pass Average
));
                          $pdf->SetFont('Times', '', 11);
                      // $pdf->Row_Small2(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));
                       $pdf->Row(array($sno,$ksub,$ksubname,$kfac,$kreg,$kappd,$kpassed,$kab,$kfailed,$kpassper,$ksum));

                       $table.='<tr><td colspan="4"></td>';
                       $table.='<td>'.$sno++.'</td>';
                       $table.='<td style="text-align:center">'.$ksub.'</td>';
                       $table.='<td colspan="6" style="text-align:left">'.$ksubname.'</td>';
                       $table.='<td colspan="6"style="text-align:left">'.$kfac.'</td>';
                       $table.='<td style="text-align:center">'.$kreg.'</td>';
                       $table.='<td style="text-align:center">'.$kappd.'</td>';
                       $table.='<td style="text-align:center">'.$kpassed.'</td>';
                       $table.='<td style="text-align:center">'.$kab.'</td>';
                       $table.='<td style="text-align:center">'.$kfailed.'</td>';
                       $table.='<td style="text-align:center">'.$kpassper.'</td>';
                       $table.='<td style="text-align:center">'.$ksum.'</td>';
                       $table.='</tr>';

                       if($pdf->GetY() >265){
                         $new_page=TRUE;
                       }

                 }
                 if($ksubjects =='' || $ksubjects ==NULL || $ksubjects =='-'){
                  $pdf->Ln(5);

                   $pdf->SetX(120);
                   $pdf->SetWidths(array(130,50,50,50));
                   $pdf->SetAligns(array('L','C','C','C'));
                 $pdf->Row_Cus(array('No. of Candidates Appeared :'.$stotal,'','No.of Arrears','No.of Students'));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates Passed :'.$spass,'',0,$ra0));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 9.0 GPA : '.$gpa9,'',1,$ra1));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 8.5 GPA : '.$gpa85,'',2,$ra2));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 8 GPA : '.$gpa8,'',3,$ra3));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 7.5 GPA : '.$gpa75,'',4,$ra4));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 7 GPA : '.$gpa7,'',5,$ra5));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 6.5 GPA : '.$gpa65,'',6,$ra6));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 6 GPA : '.$gpa6,'',7,$ra7));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 5.5 GPA : '.$gpa55,'',8,$ra8));
                 $pdf->SetX(120);
                 $pdf->Row_Cus(array('No. of Candidates scored more than 5 GPA : '.$gpa5,'',9,$ra9));

                 $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Appeared :'.$stotal.'</td><td colspan="6" style="text-align:center"></td><td colspan="2">No.of Arrears</td><td colspan="2">No.of Students</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates Passed :'.$spass.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">0</td><td colspan="2" style="text-align:center">'.$ra0.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 9.0 GPA : '.$gpa9.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">1</td><td colspan="2" style="text-align:center">'.$ra1.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.5 GPA : '.$gpa85.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">2</td><td colspan="2" style="text-align:center">'.$ra2.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 8.0 GPA : '.$gpa8.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">3</td><td colspan="2" style="text-align:center">'.$ra3.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.5 GPA : '.$gpa75.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">4</td><td colspan="2" style="text-align:center">'.$ra4.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"></td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 7.0 GPA : '.$gpa7.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">5</td><td colspan="2" style="text-align:center">'.$ra5.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"><td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6.5 GPA : '.$gpa65.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">6</td><td colspan="2" style="text-align:center">'.$ra6.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"><td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 6 GPA : '.$gpa6.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">7</td><td colspan="2" style="text-align:center">'.$ra7.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"><td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5.5 GPA : '.$gpa55.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">8</td><td colspan="2" style="text-align:center">'.$ra8.'</td></tr>';
                 $table.='<tr><td colspan="4" style="text-align:center"><td><td style="text-align:left" colspan="8">'.'No. of Candidates scored more than 5 GPA : '.$gpa5.'</td><td colspan="6" style="text-align:center"></td><td colspan="2" style="text-align:center">9</td><td colspan="2" style="text-align:center">'.$ra9.'</td></tr>';
                 $table.='</table>';
               }
                 $pdf->Ln(5);
                 $pdf->SetX(120);
                   /* $pdf->SetWidths(array(25,15,15,15,15,15,15));
                 $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                 $pdf->Row_Small3(array('Subject Code','O','A+','A','B+','B','C'));
                 $kcolspan=$colspan-6;
                $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">Subject Code</td><td  style="text-align:center">O</td><td  style="text-align:center">A+</td><td  style="text-align:center">A</td><td  style="text-align:center">B+</td><td  style="text-align:center">B</td><td  style="text-align:center">C</td></tr>';

                   for($i=0;$i<count($subjects_core);$i++){
                     $ssub=$subjects_core[$i];
                     $pdf->SetX(120);
                     $pdf->SetWidths(array(25,15,15,15,15,15,15));
                     $pdf->SetAligns(array('L','C','C','C','C','C','C'));
                     array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                      array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                      array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                       array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                       array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
                        array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;
                    $pdf->Row_Small3(array($ssub,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG));
                     //$pdf->Row_Small3(array($ssub,count($OG[$ssub]),count($APG[$ssub]),count($AG[$ssub]),count($BPG[$ssub]),count($BG[$ssub]),count($CG[$ssub])));
                     $table.='<tr><td colspan="8" style="text-align:center"></td><td  style="text-align:center">'.$ssub.'</td><td  style="text-align:center">'.$ROG.'</td><td  style="text-align:center">'.$RAPG.'</td><td  style="text-align:center">'.$RAG.'</td><td  style="text-align:center">'.$RBPG.'</td><td  style="text-align:center">'.$RBG.'</td><td  style="text-align:center">'.$RCG.'</td></tr>';


                     }*/

            $table .= '
<tr>
    <td colspan="18"></td>
</tr>

<tr>
    <td rowspan="2">S.No.</td>
    <td rowspan="2">Subject Code</td>
    <td rowspan="2">Subject Name</td>

    <td colspan="12">Grade Distribution</td>

    <td rowspan="2">Total No. of Students</td>
    <td rowspan="2">Grade Point Average</td>
    <td rowspan="2">Pass Average</td>
</tr>

<tr>
    <td>S</td>
    <td>O</td>
    <td>A+</td>
    <td>A</td>
    <td>B+</td>
    <td>B</td>
    <td>C+</td>
    <td>C</td>
    <td>RA</td>
    <td>W</td>
    <td>AB</td>
    <td>SA</td>
</tr>';


$pdf->AddPage();
$pdf->Ln(15);

$pdf->SetX(10);
$pdf->SetFont('Times','B',15);
$pdf->Cell(0,10,'Result Analysis I - 16 Format for IQAC',0,1,'L');

$pdf->Ln(3);

$pdf->SetFont('Times','B',9);

/*
TOTAL COLUMNS = 18

1  S.No.
2  Subject Code
3  Subject Name
4-15 Grade Distribution (12 cols)
16 Total Students
17 GPA
18 Pass Average
*/

$pdf->SetWidths(array(
    12, // S.No.
    28, // Subject Code
    55, // Subject Name

    // Grade Distribution
    10, // S
    10, // O
    10, // A+
    10, // A
    10, // B+
    10, // B
    10, // C+
    10, // C
    10, // RA
    10, // W
    10, // AB
    10, // SA

    22, // Total Students
    22, // GPA
    22  // Pass Average
));

$pdf->SetAligns(array(
    'C', // S.No.
    'C', // Subject Code
    'L', // Subject Name

    // Grade Distribution
    'C','C','C','C','C','C',
    'C','C','C','C','C','C',

    'C', // Total Students
    'C', // GPA
    'C'  // Pass Average
));


$pdf->Row_Header2(array(
    'S.No.',
    'Subject Code',
    'Subject Name',

    'S',
    'O',
    'A+',
    'A',
    'B+',
    'B',
    'C+',
    'C',
    'RA',
    'W',
    'AB',
    'SA',

    'Total No. of Students',
    'Grade Point Average',
    'Pass Average'
));
                      for($i=0;$i<count($subjects_core);$i++){

                       $ssub=$subjects_core[$i];
					    array_key_exists($ssub,$SG) ? $RSG=count($OG[$ssub]) : $RSG=0;
                     array_key_exists($ssub,$OG) ? $ROG=count($OG[$ssub]) : $ROG=0;
                     array_key_exists($ssub,$APG) ? $RAPG=count($APG[$ssub]) : $RAPG=0;
                     array_key_exists($ssub,$AG) ? $RAG=count($AG[$ssub]) : $RAG=0;
                     array_key_exists($ssub,$BPG) ? $RBPG=count($BPG[$ssub]) : $RBPG=0;
                     array_key_exists($ssub,$BG) ? $RBG=count($BG[$ssub]) : $RBG=0;
					 array_key_exists($ssub,$CPG) ? $RCPG=count($CPG[$ssub]) : $RCPG=0;
                     array_key_exists($ssub,$CG) ? $RCG=count($CG[$ssub]) : $RCG=0;
                     array_key_exists($ssub,$WD) ? $RWD=count($WD[$ssub]) : $RWD=0;
                     array_key_exists($ssub,$SA) ? $RSA=count($SA[$ssub]) : $RSA=0;
                     array_key_exists($ssub,$ab) ? $RAB=count($ab[$ssub]) : $RAB=0; // FIXED: Added AB count

                     $ksub=$subjects_core[$i];
                     if($ksub =='OE/Hons./Minor-1' || $ksub =='OE/Hons./Minor-2' || $ksub =='OE/Hons./Minor-3' || $ksub =='OE/Hons./Minor-4'){
                       $ksubname=$ksub;
                       $kfac=$ksub;
                     }else{
                       $ksubname=$subject_details[$ksub]['subname'];
                       $kfac=$subject_details[$ksub]['faculties'];
                      }
                       //var_dump($failed);
                       $kreg=$kappd=$kpassed=$kfailed=$kab=$kpassper=$ksum=0;
                        if(array_key_exists($ksub,$appd)) $kappd=count($appd[$ksub]);
                       if(array_key_exists($ksub,$regd)) $kreg=count($regd[$ksub]);
                       if(array_key_exists($ksub,$passed))  $kpassed=count($passed[$ksub]);
                       if(array_key_exists($ksub,$failed)) $kfailed=count($failed[$ksub]);
                       if(array_key_exists($ksub,$ab))  $kab=count($ab[$ksub]);
                       if($kpassed >0) $kpassper=round(($kpassed/$kappd)*100,2);
                       if(array_key_exists($ksub,$subavg)) $ksum=round(array_sum($subavg[$ksub])/$kpassed,2);

                       if($pdf->GetY() >270){
                       $pdf->AddPage();
                      $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','B',11);
                      $pdf->SetWidths(array(15,35,150,150,50,50,40));
                      $pdf->SetAligns(array('L','C','C','C','L','L','C'));
                      $pdf->Row_Header2(array('S.No.','Subject Code','Subject Name','','Total No. of Students','Grade Point Average','Pass Average'));
                      }
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',11);
                      $pdf->SetWidths(array(
    15,  // S.No.
    35,  // Subject Code
    150, // Subject Name
    // 12 grade columns (S, O, A+, A, B+, B, C+, C, RA, W, AB, SA)
    15, 15, 15, 15, 15, 15, 15, 15, 15, 15, 15, 15,
    22,  // Total No. of Students
    22,  // Grade Point Average
    22   // Pass Average
));
$pdf->SetAligns(array(
    'C', // S.No.
    'C', // Subject Code
    'L', // Subject Name
    // Grade columns all centered
    'C','C','C','C','C','C','C','C','C','C','C','C',
    'C', // Total Students
    'C', // GPA
    'C'  // Pass Average
));
                      //$pdf->Row(array($sno,$ksub,$ksubname,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCG,$kfailed,$RWD,$kab,$RSA,$kreg,$ksum,$kpassper));
                      $pdf->Row_Small4(array($sno,$ksub,$ksubname,$RSG,$ROG,$RAPG,$RAG,$RBPG,$RBG,$RCPG,$RCG,$kfailed,$RWD,$RAB,$RSA,$kreg,$ksum,$kpassper)); // FIXED: Using $RAB instead of $kab

                       $table.='<td>'.$sno++.'</td>';
                       $table.='<td style="text-align:center">'.$ksub.'</td>';
                       $table.='<td colspan="6" style="text-align:left">'.$ksubname.'</td>';
					   $table.='<td style="text-align:center">'.$RSG.'</td>';
                       $table.='<td style="text-align:center">'.$ROG.'</td>';
                       $table.='<td style="text-align:center">'.$RAPG.'</td>';
                       $table.='<td style="text-align:center">'.$RAG.'</td>';
                       $table.='<td style="text-align:center">'.$RBPG.'</td>';
                       $table.='<td style="text-align:center">'.$RBG.'</td>';
					   $table.='<td style="text-align:center">'.$RCPG.'</td>';
                       $table.='<td style="text-align:center">'.$RCG.'</td>';
                       $table.='<td style="text-align:center">'.$kfailed.'</td>';
                       $table.='<td style="text-align:center">'.$RWD.'</td>';
                       $table.='<td style="text-align:center">'.$RAB.'</td>'; // FIXED: Using $RAB for AB count
                       $table.='<td style="text-align:center">'.$RSA.'</td>';
                       $table.='<td style="text-align:center">'.$kreg.'</td>';
                       $table.='<td style="text-align:center">'.$ksum.'</td>';
                       $table.='<td style="text-align:center">'.$kpassper.'</td>';
                       $table.='</tr>';
                           }
                        $pdf->Ln(15);
                      $pdf->SetX(20);
                      $pdf->SetFont('Times','',13);
                      $pdf->SetWidths(array(160,20));
                      $pdf->SetAligns(array('L','C'));
                      $pdf->Row(array('No. of Students Passed in all Subjects',$spass));
                      $pdf->SetX(20);
                      $pdf->Row(array('Overall Pass Percentage',round(($spass/$stotal)*100,2)));

                     $table.='<tr><td colspan="21" style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan="8" style="text-align:center">No. of Students Passed in all Subjects</td><td style="text-align:center">'.$spass.'</td></tr>';
                  $table.='<tr><td colspan="8" style="text-align:center">Overall Pass Percentage</td><td style="text-align:center">'.round(($spass/$stotal)*100,2).'</td></tr>';

                   //  $table.='</table>';

                $pdf->Ln(50);
                   $pdf->SetX(40);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'Faculty In-Charge (Result Analysis)',0,0);
                   $pdf->SetX(500);
                   $pdf->SetFont('Times','B',15);
                   $pdf->Cell(0,10,'HoD',0,0);

                 $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                  $table.='<tr><td colspan='.$colspan.' style="text-align:center"></td></tr>';
                 $table.='<tr><td colspan="6" style="text-align:center">Faculty In-Charge (Result Analysis)</td><td colspan="15" style="text-align:center"></td><td colspan="6" style="text-align:center">HoD</td></tr>';


   }
   }
   }
   $table.='<tfoot><tr><td  style="text-align:center"><button type="button" class="btn btn-primary btn-sm btn-flat float-right" id="exportreport">Download </button></td></tfoot>';

     $table.='</tbody></table>';
   if($voption==0){
     return array('result'=>true,'tab'=>$table);
     }else{
       ob_end_clean();
      $pdf->Output($br['degree'].' '.$br['programname'].' Semester '.$sem.' Result Analysis Data -'.$session2.'.pdf','I');
       ob_end_flush();
       }
       // }else{
       //   echo '<script>alert("Result Not Published");</script>';
       //   }
      }
      public function nba_data($regulation,$branch,$batch,$option){

      //echo $regulation.' '.$branch.' '.$batch.' '.$option;
                 $this->db->select('duration_in_yrs,degree,program_name,credits_reqd_regular,credits_reqd_lateral');
                 $this->db->where(array("program_id"=> $branch,'regulation'=>$regulation));
                 $sql=$this->db->get('program');
                 if($sql->num_rows()==0){
                   return array('result'=>false,'tab'=>'');
                   exit();
                   }

                 $srow=$sql->row();
                 $to=$batch + $srow->duration_in_yrs;
                 $year=$batch.' - '.$to;
                  $program=$branch;
                 if($program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
                   if($batch == 2021){
                     $credits_regular=$srow->credits_reqd_regular - 2;
                   }else{
                     $credits_regular=$srow->credits_reqd_regular;

                   }
                   $credits_lateral=$srow->credits_reqd_lateral;

                 }else{
                   $credits_regular=$srow->credits_reqd_regular;
                   $credits_lateral=$srow->credits_reqd_lateral;
                 }
                 $table='';
                 $sbatch=substr($batch,-2);
                   $students=$stud_result=array();
                    $sumraCount=array();

                     $ccode=3122;
                    if ($regulation==2018) {
                      if($batch==2021){

                        $regno=$ccode.$sbatch.$program;
                      }else{
                        $regno=$sbatch.$program;
                      }
                    } else if ($regulation>=2021) {

                      $regno=$ccode.$sbatch.$program;

                    }

                    $this->db->select('max(b.semester) as sem');
                    $this->db->from('student_course_registration b');
                    $this->db->join('mapping c','b.registration_id=c.registration_id');
                     $this->db->join('marks d','d.dummyno=c.dummyno');
                    $this->db->where('b.register_no LIKE'.'"'.$regno.'0'.'%"');
                     $query1=$this->db->get();
                     //print_r($this->db->last_query()).'</br>';
                    if($query1->num_rows() >0){
                      $maxsem=$query1->row()->sem;
                      }else{
                        return array('result'=>false,'msg'=>'');
                        exit();
                        }

                      if($maxsem ==9 || $maxsem ==10){
                        if($maxsem==10){
                          $years=5;
                           $sems=array(1,2,3,4,5,6,7,8,9,10);
                          }else{
                            $years=4;
                             $sems=array(1,2,3,4,5,6,7,8,9);
                            }


                     }else if($maxsem ==7 || $maxsem ==8){
                       if($maxsem==8){
                         $years=4;
                           $sems=array(1,2,3,4,5,6,7,8);
                         }else{
                           $years=3;
                             $sems=array(1,2,3,4,5,6,7);
                           }

                     }else if($maxsem ==5 || $maxsem ==6){
                       if($maxsem==6){
                         $years=3;
                           $sems=array(1,2,3,4,5,6);
                         }else{
                           $years=2;
                             $sems=array(1,2,3,4,5);
                           }

                     }else if($maxsem ==3 || $maxsem ==4){
                       if($maxsem==4){
                         $years=2;
                           $sems=array(1,2,3,4);
                         }else{
                           $years=1;
                             $sems=array(1,2,3);
                           }

                     }else if($maxsem ==1 || $maxsem==2){
                       if($maxsem==2){
                         $years=1;
                           $sems=array(1,2);
                         }else{
                           $years=0;
                           $sems=array(1);
                           }

                       }else{
                         $sems=array();
                           $years =0;
                         }


                       $table = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive"  cellspacing="0"  border="1" width="100%" id="slist">';
                    if($program==2001 || $program==2002 || $program==2003 || $program==4001 || $program==4002 || $program==4003 ||  $program==4004 ||  $program==4005 ||  $program==6001 || $program==6002 || $program==8001){

                      $sem_1=array(1,2);$sem_2=array(3,4);
                      if($option=='sem'){
                        $sw1=$sw2=$sw3=$sw4=array();
                        $swt1=$swt2=$swt3=$swt4=array();
                        $td='';
                        for($ko=1;$ko<=count($sems);$ko++){
                          $td.='<td  class="cell-29">Semester '.$ko.'</td>';
                          }
                          $table .='<thead>
                            <tr style="text-align:center !important">
                            <td  class="cell-29">Batch</td>'.$td.'
                            </tr>
                            </thead>';
                      }else{
                        $sw1=$sw2=array();
                        $swt1=$swt2=array();
                        $td='';
                        for($ko=1;$ko<=$years;$ko++){
                          $td.='<td  class="cell-29">Year '.$ko.'</td>';
                          }
                        $table.= '<thead>
                            <tr style="text-align:center !important">
                            <td  class="cell-29">Batch</td>'.$td.'
                            </tr>
                            </thead>';

                        }
                      }else if($program==7001){
                       //  $years=5;

                                   $sem_1=array(1,2);$sem_2=array(3,4);$sem_3=array(5,6);$sem_4=array(7,8);$sem_5=array(9,10);

                          if($option=='sem'){
                            $sw1=$sw2=$sw3=$sw4=$sw5=$sw6=$sw7=$sw8=$sw9=$sw10=array();
                            $swt1=$swt2=$swt3=$swt4=$swt5=$swt6=$swt7=$swt8=$swt9=$swt10=array();
                            $td='';
                            for($ko=1;$ko<=count($sems);$ko++){
                              $td.='<td  class="cell-29">Semester '.$ko.'</td>';
                              }
                              $table .='<thead>
                                <tr style="text-align:center !important">
                                <td  class="cell-29">Batch</td>'.$td.'
                                </tr>
                                </thead>';
                          }else{
                            $sw1=$sw2=$sw3=$sw4=$sw5=array();
                            $swt1=$swt2=$swt3=$swt4=$swt5=array();
                            $td='';
                            for($ko=1;$ko<=$years;$ko++){
                              $td.='<td  class="cell-29">Year '.$ko.'</td>';
                              }
                              $table.= '<thead>
                                <tr style="text-align:center !important">
                                <td  class="cell-29">Batch</td>'.$td.'
                                </tr>
                                </thead>';

                            }
                      }else if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
                       // $years=4;
                        $sem_1=array(1,2);$sem_2=array(3,4);$sem_3=array(5,6);$sem_4=array(7,8);

                        if($option=='sem'){
                          $sw1=$sw2=$sw3=$sw4=$sw5=$sw6=$sw7=$sw8=array();
                          $swt1=$swt2=$swt3=$swt4=$swt5=$swt6=$swt7=$swt8=array();
                          $td='';
                          for($ko=1;$ko<=count($sems);$ko++){
                            $td.='<td  class="cell-29">Semester '.$ko.'</td>';
                            }
                            $table .='<thead>
                              <tr style="text-align:center !important">
                              <td  class="cell-29">Batch</td>'.$td.'
                              </tr>
                              </thead>';
                        }else{
                          $sw1=$sw2=$sw3=$sw4=array();
                          $swt1=$swt2=$swt3=$swt4=array();
                          $td='';
                          for($ko=1;$ko<=$years;$ko++){
                            $td.='<td  class="cell-29">Year '.$ko.'</td>';
                            }
                            $table.= '<thead>
                              <tr style="text-align:center !important">
                              <td  class="cell-29">Batch</td>'.$td.'
                              </tr>
                              </thead>';

                          }
                      }
                       $table .= '<tbody>';
                       if(count($sems) >0){
                               if($option=='sem'){
                                     $n=count($sems);
                                     $tstr='Semester';
                                 }else{
                                   $tstr='Year';
                                 $n=$years;
                                   }
                                     $students=$exceptions=array();
                                     $j=0;
                                      $noofp=$n;
                            for($i=1;$i <=$n; $i++){
                            //if(!isset($_SESSION))  {  session_start(); }


                                    if($option=='sem'){
                                       $j=$i;
                                        $lsems=array($i);
                                      }else {
                                        if($i==1){
                                           $lsems=array(1,2);
                                           $j=2;
                                          }
                                        if($i==2){
                                          $lsems=array(3,4);
                                          $j=4;
                                          }
                                        if($i==3){
                                          $lsems=array(5,6);
                                          $j=6;
                                          }
                                        if($i==4){
                                          $lsems=array(7,8);
                                          $j=8;
                                          }
                                        if($i==5){
                                          $lsems=array(9,10);
                                          $j=10;
                                          }
                                        }
                                       //  ${"exceptions$i"} = array();
                                        ${"semwise$i"} = array();
                                 $this->db->select('max(b.registration_date) as regdate');
                                 $this->db->from('student_course_registration b');
                                 $this->db->join('mapping c','b.registration_id=c.registration_id');
                                 $this->db->join('marks d','d.dummyno=c.dummyno');
                                 $this->db->where('b.register_no LIKE'.'"'.$regno.'0'.'%"');
                                 $this->db->where_in('b.semester',$lsems);
                                $query2=$this->db->get();
                                 if($query2->num_rows() >0){
                                   $exam_registration_date=$query2->row()->regdate;
                                   }
                           //    print_r($this->db->last_query()).'</br>';
                               if($exam_registration_date !=NULL){
                                 $this->db->select('register_no,name,admission_mode,cum_cr_trans_readmit,cum_cr_trans_readmit_total,cgpa_nume_trans_readmit');
                                 $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                                 $query3=$this->db->get('student');
                                 $scount=$query3->num_rows();
                                 $scn=1;
                                 if($query3->num_rows() >0){
                                   foreach($query3->result() as $row3){

                                     $register_no    =$row3->register_no;
                                     $name           =$row3->name;
                                     $gpa_credits_earned=0;
                                     $gpa_credits_registered=0;
                                     $gpa_gradepoints_earned=0;
                                     $cgpa_credits_registered=0;
                                     $cgpa_credits_earned=0;
                                     $cgpa_gradepoints_earned=0;
                                     $total_credits_earned     =0;
                                     $total_gradepoints_earned =0;
                                     $admission_mode       =strtolower($row3->admission_mode);
                                     $transfer_credits     =$row3->cum_cr_trans_readmit;
                                     $total_transfer_credits =$row3->cum_cr_trans_readmit_total;
                                      $transfer_gradepoints =$row3->cgpa_nume_trans_readmit;
                                     $gpa=0;
                                     $cgpa=0;
                                     $raCount=0;
                                     $isRA=0;
                                     $ocna=0;
                                     if (!isset($transfer_credits) || empty($transfer_credits)) {
                                         $transfer_credits =0;
                                     }
                                     if (!isset($total_transfer_credits) || empty($total_transfer_credits)) {
                                         $total_transfer_credits =0;
                                     }
                                     if (!isset($transfer_gradepoints) || empty($transfer_gradepoints)) {
                                         $transfer_gradepoints =0;
                                     }

                                    $gpa_credits_registered=$this->GM->get_registered_credits($register_no,$lsems);

                                    $cgpa_credits_registered=$this->GM->get_registered_credits($register_no,$j);

                                     if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
                                     if($j==8){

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
                                     if($j==10){

                                         $elect=$this->GM->get_elective_credits($register_no,$exam_registration_date);
                                         $cgpa_credits_registered =$cgpa_credits_registered  + $elect['credits_registered'];
                                         $cgpa_credits_earned     =$cgpa_credits_earned  + $elect['credits_earned'];
                                         $cgpa_gradepoints_earned =$cgpa_gradepoints_earned  + $elect['gradepoints_earned'];

                                         $gpa_credits_registered =$gpa_credits_registered  + $elect['credits_registered'];
                                         $gpa_credits_earned     =$gpa_credits_earned  + $elect['credits_earned'];
                                         $gpa_gradepoints_earned =$gpa_gradepoints_earned  + $elect['gradepoints_earned'];
                                      }
                                     }


                                             $arrears=array();
                                             $overalRA=$this->GM->get_arrear_history($register_no,$j,$exam_registration_date);
                                             $isRA=$overalRA['isRA'];
                                             $raCount=$overalRA['arrear_count'];
                                             foreach ($overalRA['arrears'] as $ra) {
                                               $arrears[]=$ra;
                                             }


                                             $getgpa=$this->GM->get_CGPA($register_no,$lsems,$exam_registration_date);

                                             $gpa_credits_earned     =$gpa_credits_earned+$getgpa['credits_earned'];
                                             $gpa_gradepoints_earned =$gpa_gradepoints_earned+$getgpa['gradepoints_earned'];

                                             $getcgpa=$this->GM->get_CGPA($register_no,$j,$exam_registration_date);

                                             $cgpa_credits_earned      =$cgpa_credits_earned+$getcgpa['credits_earned'];
                                             $cgpa_gradepoints_earned  =$cgpa_gradepoints_earned+$getcgpa['gradepoints_earned'];

                                              if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
                                              if($j==8){

                                                  if ($admission_mode =='regular' || $admission_mode =='lateral') {
                                                      $total_credits_earned     =$cgpa_credits_earned ;
                                                      $total_gradepoints_earned =$cgpa_gradepoints_earned;
                                                  } else {

                                                      $cgpa_credits_registered   =$cgpa_credits_registered + $transfer_credits ;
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
                                                              if($credits_required >0){
                                                                  $cgpa=round(($total_gradepoints_earned / $credits_required), 3);//this is valid to calculate cgpa at the end of 8th sem
                                                                }
                                                      }else{
                                                        if($total_credits_earned >0){
                                                          $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                                                          }

                                                      }

                                                    }else{
                                                      if($total_credits_earned >0){
                                                        $cgpa=round(($total_gradepoints_earned / $total_credits_earned), 3);
                                                        }

                                                      }
                                                       $students[$i][$register_no]['cgpa']=$cgpa;


                                                    if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 ) //calculate cgpa for  particular semesters
                                                    {
                                                         $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);

                                                         $students[$i][$register_no]['name']=$name;
                                                         $students[$i][$register_no]['gpa']=$gpa;
                                                         $students[$i][$register_no]['isRA']=$isRA;

                                                         // if($option=='sem'){
                                                         //   if($raCount==0){
                                                         //        ${"semwise$i"}[]=$register_no;
                                                         //     }
                                                         // }else{
                                                           if($raCount==0){
                                                                ${"semwise$i"}[]=$register_no;

                                                             }

                                                       //  }

                                                    }else{
                                                    if(in_array($register_no,$exceptions)){
                                                      }else{
                                                        array_push($exceptions,$register_no);
                                                        }
                                                   }


                                               }else{


                                                             if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                                                             {
                                                                  $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);
                                                                    $students[$i][$register_no]['cgpa']=$cgpa;
                                                            }
                                                          if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                                                          {
                                                               $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);

                                                               $students[$i][$register_no]['name']=$name;
                                                               $students[$i][$register_no]['gpa']=$gpa;
                                                               $students[$i][$register_no]['isRA']=$isRA;

                                                               // if($option=='sem'){
                                                               //   if($raCount==0){
                                                               //        ${"semwise$i"}[]=$register_no;
                                                               //     }
                                                               // }else{
                                                                 if($raCount==0){
                                                                      ${"semwise$i"}[]=$register_no;

                                                                   }

                                                               //}

                                                          }else{
                                                          if(in_array($register_no,$exceptions)){
                                                            }else{
                                                              array_push($exceptions,$register_no);
                                                              }
                                                         }
                                                 }
                                              }else if($program==7001){
                                                  if($j==10){

                                                      if ($admission_mode =='regular' || $admission_mode =='lateral') {
                                                          $total_credits_earned     =$cgpa_credits_earned ;
                                                          $total_gradepoints_earned =$cgpa_gradepoints_earned;
                                                      } else {

                                                          $cgpa_credits_registered   =$cgpa_credits_registered + $transfer_credits ;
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
                                                           $students[$i][$register_no]['cgpa']=$cgpa;




                                                        if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 ) //calculate cgpa for  particular semesters
                                                        {
                                                             $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);

                                                             $students[$i][$register_no]['name']=$name;
                                                             $students[$i][$register_no]['gpa']=$gpa;
                                                             $students[$i][$register_no]['isRA']=$isRA;


                                                               if($raCount==0){
                                                                    ${"semwise$i"}[]=$register_no;

                                                                 }



                                                        }else{
                                                        if(in_array($register_no,$exceptions)){
                                                          }else{
                                                            array_push($exceptions,$register_no);
                                                            }
                                                       }


                                                   }else{

                                                                   if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                                                                   {
                                                                        $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);
                                                                          $students[$i][$register_no]['cgpa']=$cgpa;
                                                                  }
                                                                if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                                                                {
                                                                     $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);

                                                                     $students[$i][$register_no]['name']=$name;
                                                                     $students[$i][$register_no]['gpa']=$gpa;
                                                                     $students[$i][$register_no]['isRA']=$isRA;

                                                                       if($raCount==0){
                                                                            ${"semwise$i"}[]=$register_no;

                                                                         }

                                                                }else{
                                                                if(in_array($register_no,$exceptions)){
                                                                  }else{
                                                                    array_push($exceptions,$register_no);
                                                                    }
                                                               }
                                                     }
                                              }else{ // PG Courses




                                                              if($cgpa_credits_registered >0 && $cgpa_credits_earned >0  && $cgpa_gradepoints_earned >0 )
                                                              {
                                                                   $cgpa=round(($cgpa_gradepoints_earned / $cgpa_credits_earned),3);
                                                                     $students[$i][$register_no]['cgpa']=$cgpa;
                                                             }
                                                           if($gpa_credits_registered >0 && $gpa_credits_earned >0  && $gpa_gradepoints_earned >0 )
                                                           {
                                                                $gpa=round(($gpa_gradepoints_earned / $gpa_credits_registered),3);

                                                                $students[$i][$register_no]['name']=$name;
                                                                $students[$i][$register_no]['gpa']=$gpa;
                                                                $students[$i][$register_no]['isRA']=$isRA;

                                                                // if($option=='sem'){
                                                                //   if($raCount==0){
                                                                //        ${"semwise$i"}[]=$register_no;
                                                                //     }
                                                                // }else{
                                                                  if($raCount==0){
                                                                       ${"semwise$i"}[]=$register_no;

                                                                    }

                                                                //}

                                                           }else{
                                                           if(in_array($register_no,$exceptions)){
                                                             }else{
                                                               array_push($exceptions,$register_no);
                                                               }
                                                          }
                                                          }
                                                          // $progress =round(($scn/$scount) * 100);
                                                          // $this->db->set(array('progress'=>$progress,'msg'=>$tstr.' '.$i.' data processing( '.$scn.' out of '.$scount.' student completed)'));
                                                          // $this->db->update('progress_nba_data');
                                                          // $scn++;
                                                        //  sleep(0);
                                                           //session_write_close();


                                           }
                                           }
                                           }
                                          // $progress =round(($i/$noofp) * 100);
                                           //$this->db->set(array('progress'=>$progress,'msg'=>$i.' out of '.$noofp.' '.$tstr.' data processed'));
                                          // $this->db->update('progress_nba_data');
                                           //sleep(0);
                                           //session_write_close();
                                 }//end loop


                                 } //count sem end

                       if(count($sems) >=2){
                       $students1=$first_year=array();
                       $exam_registration_date=$this->GM->get_exam_registration_date($regno,2);
                        $ksems=array(1,2);
                        $ksems2=array(1,2);
                        if($exam_registration_date==NULL){
                           $ksems=array(1);
                           $ksems2=array(1);
                          $exam_registration_date=$this->GM->get_exam_registration_date($regno,1);
                          }
                          //echo $exam_registration_date.'</br>';
                      $mean_cgpa1=0;
                      $this->db->select('register_no,name');
                      $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                      $query32=$this->db->get('student');
                      if($query32->num_rows() >0){
                        foreach($query32->result() as $row32){

                          $register_no    =$row32->register_no;
                          $name           =$row32->name;

                          $credits_registered=0;
                          $gpa=0;
                         $credits_registered=$this->GM->get_registered_credits($register_no,$ksems);
                          $raCount=$this->GM->get_arrear_history($register_no,$ksems2,$exam_registration_date);
                           $getgpa=$this->GM->get_CGPA($register_no,$ksems,$exam_registration_date);
                           //echo $register_no.' '.$credits_registered.' '.$raCount.' '.$getcgpa['gradepoints_earned'].'</br>';
                                       if($credits_registered >0 && $getgpa['credits_earned'] >0  && $getgpa['gradepoints_earned'] >0 )
                                      {
                                              $gpa=round(($getgpa['gradepoints_earned'] / $credits_registered),3);

                                              if($raCount['arrear_count']==0){
                                                  $students1[$register_no]['gpa']=$gpa;
                                                  $first_year[]=$register_no;
                                                  $mean_cgpa1=$mean_cgpa1+$gpa;
                                               }

                                       }

                      }
                      }

                      }
                      // var_dump($students1);
                      //  var_dump($first_year);
                      //   var_dump($mean_cgpa1);

                       if(count($sems) >=4){
                        $students2=$second_year=array();
                       $exam_registration_date=$this->GM->get_exam_registration_date($regno,4);
                           $ksems=array(3,4);
                           $ksems2=array(1,2,3,4);
                         if($exam_registration_date==NULL){
                           $ksems=array(3);
                           $ksems2=array(1,2,3);
                          $exam_registration_date=$this->GM->get_exam_registration_date($regno,3);
                           }
                       $mean_cgpa2=0;
                       $this->db->select('register_no,name');
                       $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                       $query7=$this->db->get('student');
                       if($query7->num_rows() >0){
                         foreach($query7->result() as $row7){

                           $register_no    =$row7->register_no;
                           $name           =$row7->name;

                           $credits_registered=0;
                           $gpa=0;
                          $credits_registered=$this->GM->get_registered_credits($register_no,$ksems);
                           $raCount=$this->GM->get_arrear_history($register_no,$ksems2,$exam_registration_date);
                            $getgpa=$this->GM->get_CGPA($register_no,$ksems,$exam_registration_date);
                            //echo $register_no.' '.$credits_registered.' '.$raCount.' '.$getcgpa['gradepoints_earned'].'</br>';
                                        if($credits_registered >0 && $getgpa['credits_earned'] >0  && $getgpa['gradepoints_earned'] >0 )
                                       {
                                               $gpa=round(($getgpa['gradepoints_earned'] / $credits_registered),3);

                                               if($raCount['arrear_count']==0){
                                                   $students2[$register_no]['gpa']=$gpa;
                                                   $second_year[]=$register_no;
                                                   $mean_cgpa2=$mean_cgpa2+$gpa;

                                                   //echo $register_no.'   '.$gradepoints_earned.'   '.$credits_registered.'   '.$cgpa.'</br>';
                                                }

                                        }



                       }
                       }
                       }
                       if(count($sems) >=6){
                        $students3=$third_year=array();
                       $exam_registration_date=$this->GM->get_exam_registration_date($regno,6);
                           $ksems=array(5,6);
                           $ksems2=array(1,2,3,4,5,6);
                         if($exam_registration_date==NULL){
                           $ksems=array(5);
                           $ksems2=array(1,2,3,4,5);
                         $exam_registration_date=$this->GM->get_exam_registration_date($regno,5);
                           }
                       $mean_cgpa3=0;
                       $this->db->select('register_no,name');
                       $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                       $query42=$this->db->get('student');
                       if($query42->num_rows() >0){
                         foreach($query42->result() as $row42){

                           $register_no    =$row42->register_no;
                           $name           =$row42->name;

                           $credits_registered=0;
                           $gpa=0;
                          $credits_registered=$this->GM->get_registered_credits($register_no,$ksems);
                           $raCount=$this->GM->get_arrear_history($register_no,$ksems2,$exam_registration_date);
                            $getgpa=$this->GM->get_CGPA($register_no,$ksems,$exam_registration_date);
                            //echo $register_no.' '.$credits_registered.' '.$raCount.' '.$getcgpa['gradepoints_earned'].'</br>';
                                        if($credits_registered >0 && $getgpa['credits_earned'] >0  && $getgpa['gradepoints_earned'] >0 )
                                       {
                                               $gpa=round(($getgpa['gradepoints_earned'] / $credits_registered),3);

                                               if($raCount['arrear_count']==0){
                                                   $students3[$register_no]['gpa']=$gpa;
                                                   $third_year[]=$register_no;
                                                   $mean_cgpa3=$mean_cgpa3+$gpa;
                                                }

                                        }



                       }
                       }
                       }

                       if(count($sems) >=8){
                        $students4=$fourth_year=array();
                         $exam_registration_date=$this->GM->get_exam_registration_date($regno,8);
                           $ksems=array(7,8);
                           $ksems2=array(1,2,3,4,5,6,7,8);
                         if($exam_registration_date==NULL){
                           $ksems=array(7);
                           $ksems2=array(1,2,3,4,5,6,7);
                         $exam_registration_date=$this->GM->get_exam_registration_date($regno,7);
                           }
                       $mean_cgpa4=0;
                       $this->db->select('register_no,name,admission_mode,cum_cr_trans_readmit,cum_cr_trans_readmit_total,cgpa_nume_trans_readmit');
                       $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                       $query42=$this->db->get('student');
                       if($query42->num_rows() >0){
                         foreach($query42->result() as $row42){

                           $register_no    =$row42->register_no;
                           $name           =$row42->name;
                           $credits_registered=0;
                           $gpa=0;
                           $credits_earned =0;
                           $gradepoints_earned =0;
                           $credits_registered=$this->GM->get_registered_credits($register_no,$ksems);


                             if($program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
                             if($j==8){

                                   $elect=$this->GM->get_elective_credits($register_no,$exam_registration_date);
                                   $credits_registered =$credits_registered  + $elect['credits_registered'];
                                   $credits_earned     =$credits_earned  + $elect['credits_earned'];
                                   $gradepoints_earned =$gradepoints_earned  + $elect['gradepoints_earned'];
                              }
                             }

                           $raCount=$this->GM->get_arrear_history($register_no,$ksems2,$exam_registration_date);
                            $getgpa=$this->GM->get_CGPA($register_no,$ksems,$exam_registration_date);

                                               if($credits_registered >0 && $getgpa['credits_earned'] >0  && $getgpa['gradepoints_earned'] >0)
                                               {
                                                       $gpa=round(($getgpa['gradepoints_earned'] / $credits_registered),3);

                                                       if($raCount['arrear_count']==0){
                                                           $students4[$register_no]['gpa']=$gpa;
                                                           $fourth_year[]=$register_no;
                                                           $mean_cgpa4=$mean_cgpa4+$gpa;
                                                        }

                                                }

                       }
                       }
                       }

                       if(count($sems) >=10){
                        $students5=$fifth_year=array();

                           $exam_registration_date=$this->GM->get_exam_registration_date($regno,10);
                           $ksems=array(9,10);
                           $ksems2=array(1,2,3,4,5,6,7,8,9,10);
                         if($exam_registration_date==NULL){
                           $ksems=array(9);
                           $ksems2=array(1,2,3,4,5,6,7,8,9);
                          $exam_registration_date=$this->GM->get_exam_registration_date($regno,9);
                           }
                       $mean_cgpa5=0;
                       $this->db->select('register_no,name,admission_mode,cum_cr_trans_readmit,cum_cr_trans_readmit_total,cgpa_nume_trans_readmit');
                       $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                       $query42=$this->db->get('student');
                       if($query42->num_rows() >0){
                         foreach($query42->result() as $row42){

                           $register_no    =$row42->register_no;
                           $name           =$row42->name;
                           $credits_earned =0;
                           $gradepoints_earned =0;
                           $credits_registered=0;
                           $gpa=0;

                         $credits_registered=$this->GM->get_registered_credits($register_no,$ksems);
                           if($program==7001){
                           if($j==10){

                                 $elect=$this->GM->get_elective_credits($register_no,$exam_registration_date);
                                 $credits_registered =$credits_registered  + $elect['credits_registered'];
                                 $credits_earned     =$credits_earned  + $elect['credits_earned'];
                                 $gradepoints_earned =$gradepoints_earned  + $elect['gradepoints_earned'];
                            }
                           }
                               $raCount=$this->GM->get_arrear_history($register_no,$ksems2,$exam_registration_date);

                                $getgpa=$this->GM->get_CGPA($register_no,$ksems,$exam_registration_date);


                               if($credits_registered >0 && $getgpa['credits_earned'] >0  && $getgpa['gradepoints_earned'] >0)
                               {
                                       $gpa=round(($getgpa['gradepoints_earned'] / $credits_registered),3);

                                       if($raCount['arrear_count']==0){
                                           $students5[$register_no]['gpa']=$gpa;
                                           $fifth_year[]=$register_no;
                                           $mean_cgpa5=$mean_cgpa5+$gpa;
                                        }

                                }

                       }
                       }
                       }


                        if($option=='sem'){
                          // if(!isset($_SESSION))  { session_start();  }
                          $td='';
                          $td2='';
                          $tab1=$tab2='';
                           $n=count($sems);
                           if(count($sems) >0){
                           $colspan=$n+1;
                           $table.='<tr><td style="text-align:center" colspan="'.$colspan.'">Without Backlogs</td></tr>';
                           $table.='<td  style="text-align:left">'.$year.'</td>';
                           $td.='<tr><td  style="text-align:left">'.$year.'</td>';
                           $td2.='<tr><td  style="text-align:left">Total</td>';
                            $filled=0;
                           for($i=1;$i<=$n; $i++){
                             $ntab=$rtab=NULL;
                             $exam_registration_date=$this->GM->get_exam_registration_date($regno,$i);
                             if($exam_registration_date !=NULL){
                              $no_ra_cnt=$ra_cnt=0;
                             $this->db->select('register_no,name');
                             $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                             $query13=$this->db->get('student');
                             if($query13->num_rows() >0){
                               foreach($query13->result() as $row13){

                                 $register_no    =$row13->register_no;
                                 $raCount=0;
                                 $credits_registered=0;
                                  $sem=array($i);

                               //   var_dump($sem);
                                    $credits_registered=$this->GM->get_registered_credits($register_no,$sem);

                                   $this->db->select("distinct(a.subject_code)");
                                   $this->db->from('student_course_registration a');
                                   $this->db->join('mapping b','a.registration_id=b.registration_id');
                                   $this->db->join('marks c','b.dummyno=c.dummyno');
                                   $this->db->join('subject d','a.subject_code=d.subject_code');
                                   $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>  $exam_registration_date));
                                   $this->db->where_in('a.semester',$sem);
                                   $this->db->where_in('c.grade',array('RA','SA','AB'));
                                   $this->db->where_not_in('d.type',array('online course','ncc','vac'));
                                   $query14=$this->db->get();
                                   $raCount=$query14->num_rows();
                                   $traCount=$query14->num_rows();
                                   if($query14->num_rows() >0){
                                      foreach ($query14->result() as $row14) {
                                       $ra_sub=$row14->subject_code;
                                       $this->db->select("b.exam_registration_date");
                                       $this->db->from('student_course_registration a');
                                       $this->db->join('mapping b','a.registration_id=b.registration_id');
                                       $this->db->join('marks c','b.dummyno=c.dummyno');
                                       $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>$exam_registration_date,'a.subject_code'=>$ra_sub));
                                       $this->db->where(array('c.gradepoint >='=>5));
                                       $this->db->where_not_in('c.grade',array('RA','SA','AB'));
                                       $query15=$this->db->get();
                                       if($query15->num_rows() >0){
                                           $row15=$query15->row();
                                           $isRA=1;
                                           $raCount= $raCount-1;

                                      }else{
                                        if($exam_registration_date=='2020-11-01'){
                                          $this->db->select("b.exam_registration_date");
                                          $this->db->from('student_course_registration a');
                                          $this->db->join('mapping b','a.registration_id=b.registration_id');
                                          $this->db->join('marks c','b.dummyno=c.dummyno');
                                          $this->db->join('subject d','d.subject_code=a.subject_code');
                                          $this->db->where_not_in('d.type',array('project','lab'));
                                          $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date=' =>'2021-05-01','a.subject_code'=>$ra_sub));
                                          $this->db->where(array('c.gradepoint >='=>5));
                                          $this->db->where_not_in('c.grade',array('RA','SA','AB'));
                                          $query28=$this->db->get();
                                          if($query28->num_rows() >0){
                                                 $raCount= $raCount-1;

                                            }
                                         }

                                        }
                                       }

                                      }
                                        if($credits_registered > 0 && $raCount==0){
                                          // if($i==2){
                                          //   echo $register_no.' '.$credits_registered .' '. $raCount.'</br>';
                                          //   }
                                             ${"swt$i"}[]=$register_no;
                                          }else{
                                              ${"sw$i"}[]=$register_no;
                                              // if($i==5){
                                              //   echo $register_no.' '.$credits_registered .' '. $raCount.'</br>';
                                              //   }
                                            }
                               }

                               if($i ==9 || $i ==10){
                                 if($i==10){
                                    $nsems="Semesters (1, 2, 3, 4, 5, 6, 7, 8, 9, 10)";
                                    $nsems2="Semesters (9, 10)";
                                   }else{
                                      $nsems="Semesters (1, 2, 3, 4, 5, 6, 7, 8, 9)";
                                      $nsems2="(Semester - 9)";
                                     }


                               }else if($i ==7 || $i ==8){
                                if($i==8){
                                    $nsems="Semesters (1, 2, 3, 4, 5, 6, 7, 8)";
                                    $nsems2="Semesters (7, 8)";
                                  }else{
                                      $nsems="Semesters (1, 2, 3, 4, 5, 6, 7)";
                                      $nsems2="(Semester - 7)";
                                    }

                               }else if($i ==5 || $i ==6){
                                if($i==6){
                                    $nsems="Semesters (1, 2, 3, 4, 5, 6)";
                                    $nsems2="Semesters (5, 6)";
                                  }else{
                                      $nsems="Semesters (1, 2, 3, 4, 5)";
                                      $nsems2="(Semester - 5)";
                                    }

                               }else if($i ==3 || $i ==4){
                                if($i==4){
                                    $nsems="Semesters (1, 2, 3, 4)";
                                    $nsems2="Semesters (3, 4)";
                                  }else{
                                      $nsems="Semesters (1, 2, 3)";
                                      $nsems2="(Semester - 3)";
                                    }

                               }else if($i ==1 || $i==2){
                                if($i==2){
                                    $nsems="Semesters (1, 2)";
                                    $nsems2="Semesters (1, 2)";
                                  }else{
                                    $nsems="(Semester - 1)";
                                    $nsems2="(Semester - 1)";
                                    }
                               }

                               $ntab.='<table>';
                               $ntab.='<thead><tr>';
                               $ntab.='<td  width="15%" class="cell-29">S.No</td>';
                               $ntab.='<td  width="25%" class="cell-29">Register No.</td>';
                               $ntab.='<td  width="40%" class="cell-29">Student Name</td>';
                                 $ntab.='<td  width="20%" class="cell-29">GPA in Sem '.$i.'</td>';
                               $ntab.='<td  width="20%" class="cell-29">CGPA Upto Sem '.$i.' '.$nsems.'</td>';
                               $ntab.='</tr></thead>';
                               $rtab.='<table>';
                               $rtab.='<thead><tr>';
                               $rtab.='<td  width="15%" class="cell-29">S.No</td>';
                               $rtab.='<td  width="25%" class="cell-29">Register No.</td>';
                               $rtab.='<td  width="40%" class="cell-29">Student Name</td>';
                               $rtab.='<td  width="20%" class="cell-29">CGPA in Sem '.$i.'</td>';
                               $rtab.='<td  width="20%" class="cell-29">CGPA Upto Sem '.$i.' '.$nsems.'</td>';
                               $rtab.='</tr></thead>';
                               $ecount=count($exceptions);
                               $sno1=$sno2=1;
                                if($i>1){

                                  if($i==2){
                                    if($ecount >0){
                                        foreach ($exceptions as $kkey) {

                                           if (in_array($kkey, $swt2)) {
                                           } else {
                                               array_push($swt2, $kkey);
                                           }
                                     }
                                    }
                                        $res=array_intersect($swt1,$swt2);

                                   }else if($i==3){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt3)) {
                                            } else {
                                                array_push($swt3, $kkey);
                                            }
                                      }
                                     }
                                         $res=array_intersect($swt1,$swt2,$swt3);

                                   }else if($i==4){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt4)) {
                                            } else {
                                                array_push($swt4, $kkey);
                                            }
                                      }
                                     }
                                          $res=array_intersect($swt1,$swt2,$swt3,$swt4);
                                   }else if($i==5){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt5)) {
                                            } else {
                                                array_push($swt5, $kkey);
                                            }
                                      }
                                     }
                                          $res=array_intersect($swt1,$swt2,$swt3,$swt4,$swt5);
                                   }else if($i==6){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt6)) {
                                            } else {
                                                array_push($swt6, $kkey);
                                            }
                                      }
                                     }
                                         $res=array_intersect($swt1,$swt2,$swt3,$swt4,$swt5,$swt6);
                                   }else if($i==7){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt7)) {
                                            } else {
                                                array_push($swt7, $kkey);
                                            }
                                      }
                                     }
                                          $res=array_intersect($swt1,$swt2,$swt3,$swt4,$swt5,$swt6,$swt7);
                                   }else if($i==8){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt8)) {
                                            } else {
                                                array_push($swt8, $kkey);
                                            }
                                      }
                                     }
                                         $res=array_intersect($swt1,$swt2,$swt3,$swt4,$swt5,$swt6,$swt7,$swt8);
                                   }else if($i==9){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt9)) {
                                            } else {
                                                array_push($swt9, $kkey);
                                            }
                                      }
                                     }
                                          $res=array_intersect($swt1,$swt2,$swt3,$swt4,$swt5,$swt6,$swt7,$swt8,$swt9);
                                   }else if($i==10){
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt10)) {
                                            } else {
                                                array_push($swt10, $kkey);
                                            }
                                      }
                                     }
                                          $res=array_intersect($swt1,$swt2,$swt3,$swt4,$swt5,$swt6,$swt7,$swt8,$swt9,$swt10);

                                     }


                                     if($ecount > 0){
                                         $sarr1= array_intersect($exceptions,${"semwise$i"});
                                         $sarr2=array_diff($res,$exceptions);
                                           foreach ($sarr1 as $kregno) {
                                             if($students[$i][$kregno]['isRA']==0){
                                               array_push($sarr2,$kregno);
                                               }
                                           }
                                           $no_ra_cnt=count($sarr2);
                                           $nempty=0;
                                           if(count($sarr2) >0){
                                             foreach ($sarr2 as  $sregno) {
                                               $sname=$students[$i][$sregno]['name'];
                                               $scgpa=$students[$i][$sregno]['gpa'];
                                                 $kocgpa=$students[$i][$sregno]['cgpa'];
                                                 if($sname=='' || $scgpa=='' || $kocgpa==''){
                                                   $nempty++;
                                                   }else{
                                                       $witheld=FALSE;
                                                     $this->db->select("max(registration_date) as regdate");
                                                     $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                                     $gsem=$this->db->get('student_course_registration');
                                                     if($gsem->num_rows() >0){
                                                       $ecycle=$gsem->row()->regdate;
                                                     }

                                                      $wh=$this->GM->withheld($sregno,$ecycle);
                                                      if($wh['wh_status'] ==1){
                                                        $witheld=TRUE;
                                                       }
                                                     $ntab.='<tr>';
                                                     $ntab.='<td style="text-align:center;">'.$sno1++.'</td>';
                                                     $ntab.='<td style="text-align:left;">'.$sregno.'</td>';
                                                     $ntab.='<td style="text-align:left;">'.$sname.'</td>';

                                                       if($witheld ==FALSE){
                                                         $ntab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                                         $ntab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                                       }else{
                                                          if($wh['wh_cat'] =='WH1'){
                                                            $ntab.='<td style="text-align:center;"></td>';
                                                            $ntab.='<td style="text-align:center;"></td>';
                                                          }else{
                                                            $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                            $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                          }
                                                       }

                                                     $ntab.='</tr>';
                                                     }

                                             }
                                           }
                                         $no_ra_cnt=$no_ra_cnt-$nempty;
                                         $rempty=0;
                                         $ra_cnt=count(array_diff(${"semwise$i"} ,$sarr2));
                                         if($ra_cnt >0){
                                           $kra_cnt=array_diff(${"semwise$i"} ,$sarr2);
                                           foreach ($kra_cnt as  $sregno) {
                                             $sname=$students[$i][$sregno]['name'];
                                             $scgpa=$students[$i][$sregno]['gpa'];
                                             $kocgpa=$students[$i][$sregno]['cgpa'];
                                             if($sname=='' || $scgpa=='' || $kocgpa==''){
                                               $rempty++;
                                               }else{
                                                  $witheld=FALSE;
                                                 $this->db->select("max(registration_date) as regdate");
                                                 $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                                 $gsem=$this->db->get('student_course_registration');
                                                 if($gsem->num_rows() >0){
                                                   $ecycle=$gsem->row()->regdate;
                                                 }

                                                  $wh=$this->GM->withheld($sregno,$ecycle);
                                                  if($wh['wh_status'] ==1){
                                                    $witheld=TRUE;
                                                   }

                                              $rtab.='<tr>';
                                              $rtab.='<td style="text-align:center;">'.$sno2++.'</td>';
                                              $rtab.='<td style="text-align:left;">'.$sregno.'</td>';
                                              $rtab.='<td style="text-align:left;">'.$sname.'</td>';
                                              if($witheld ==FALSE){
                                              $rtab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                              $rtab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                              }else{
                                                if($wh['wh_cat'] =='WH1'){
                                                  $rtab.='<td style="text-align:center;"></td>';
                                                  $rtab.='<td style="text-align:center;"></td>';
                                                }else{
                                                  $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                  $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                }

                                              }
                                              $rtab.='</tr>';
                                              }
                                           }
                                         }
                                        $ra_cnt=$ra_cnt-$rempty;
                                     }else{
                                       $no_ra_cnt=count($res);
                                       $nempty=0;
                                       if(count($res) >0){
                                         foreach ($res as  $sregno) {
                                           $sname=$students[$i][$sregno]['name'];
                                           $scgpa=$students[$i][$sregno]['gpa'];
                                           $kocgpa=$students[$i][$sregno]['cgpa'];
                                           if($sname=='' || $scgpa=='' || $kocgpa==''){
                                             $nempty++;
                                             }else{
                                                  $witheld=FALSE;
                                               $this->db->select("max(registration_date) as regdate");
                                               $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                               $gsem=$this->db->get('student_course_registration');
                                               if($gsem->num_rows() >0){
                                                 $ecycle=$gsem->row()->regdate;
                                               }

                                                $wh=$this->GM->withheld($sregno,$ecycle);
                                                if($wh['wh_status'] ==1){
                                                  $witheld=TRUE;
                                                 }


                                            $ntab.='<tr>';
                                            $ntab.='<td style="text-align:center;">'.$sno1++.'</td>';
                                            $ntab.='<td style="text-align:left;">'.$sregno.'</td>';
                                            $ntab.='<td style="text-align:left;">'.$sname.'</td>';


                                            if($witheld ==FALSE){
                                              $ntab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                              $ntab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                            }else{
                                              if($wh['wh_cat'] =='WH1'){
                                                $ntab.='<td style="text-align:center;"></td>';
                                                $ntab.='<td style="text-align:center;"></td>';
                                              }else{
                                                $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                              }

                                            }
                                              $ntab.='</tr>';
                                            }
                                         }
                                       }
                                       $no_ra_cnt=$no_ra_cnt-$nempty;
                                       $ra_cnt=count(array_diff(${"semwise$i"} ,$res));
                                       $rempty=0;
                                       if($ra_cnt >0){
                                         $kra_cnt=array_diff(${"semwise$i"} ,$res);
                                         foreach ($kra_cnt as  $sregno) {
                                           $sname=$students[$i][$sregno]['name'];
                                           $scgpa=$students[$i][$sregno]['gpa'];
                                           $kocgpa=$students[$i][$sregno]['cgpa'];
                                           if($sname=='' || $scgpa=='' || $kocgpa==''){
                                             $rempty++;
                                             }else{
                                               $witheld=FALSE;
                                            $this->db->select("max(registration_date) as regdate");
                                            $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                            $gsem=$this->db->get('student_course_registration');
                                            if($gsem->num_rows() >0){
                                              $ecycle=$gsem->row()->regdate;
                                            }

                                             $wh=$this->GM->withheld($sregno,$ecycle);
                                             if($wh['wh_status'] ==1){
                                               $witheld=TRUE;
                                              }


                                            $rtab.='<tr>';
                                            $rtab.='<td style="text-align:center;">'.$sno2++.'</td>';
                                            $rtab.='<td style="text-align:left;">'.$sregno.'</td>';
                                            $rtab.='<td style="text-align:left;">'.$sname.'</td>';

                                            if($witheld ==FALSE){
                                              $rtab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                              $rtab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                            }else{
                                              if($wh['wh_cat'] =='WH1'){
                                                $rtab.='<td style="text-align:center;"></td>';
                                                $rtab.='<td style="text-align:center;"></td>';
                                              }else{
                                                $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                              }

                                            }

                                            $rtab.='</tr>';
                                            }
                                         }
                                       }
                                       $ra_cnt=$ra_cnt-$rempty;
                                       }
                                         $total=$no_ra_cnt+$ra_cnt;
                                   }else{
                                      $nempty=0;
                                    $no_ra_cnt=count(${"swt$i"});
                                    if($no_ra_cnt >0){
                                      foreach (${"swt$i"} as  $sregno) {
                                        $sname=$students[$i][$sregno]['name'] ?? '';
                                        $scgpa=$students[$i][$sregno]['gpa'] ?? '';
                                         $kocgpa=$students[$i][$sregno]['cgpa'] ?? '';
                                         if($sname=='' || $scgpa=='' || $kocgpa==''){
                                           $nempty++;
                                           }else{
                                             $witheld=FALSE;
                                           $this->db->select("max(registration_date) as regdate");
                                           $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                           $gsem=$this->db->get('student_course_registration');
                                           if($gsem->num_rows() >0){
                                             $ecycle=$gsem->row()->regdate;
                                           }

                                            $wh=$this->GM->withheld($sregno,$ecycle);
                                            if($wh['wh_status'] ==1){
                                              $witheld=TRUE;
                                             }
                                         $ntab.='<tr>';
                                         $ntab.='<td style="text-align:center;">'.$sno1++.'</td>';
                                         $ntab.='<td style="text-align:left;">'.$sregno.'</td>';
                                         $ntab.='<td style="text-align:left;">'.$sname.'</td>';
                                         if($witheld ==FALSE){
                                           $ntab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                           $ntab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                         }else{
                                           if($wh['wh_cat'] =='WH1'){
                                             $ntab.='<td style="text-align:center;"></td>';
                                             $ntab.='<td style="text-align:center;"></td>';
                                           }else{
                                             $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                             $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                           }

                                         }

                                         $ntab.='</tr>';
                                         }
                                      }
                                    }
                                     $no_ra_cnt=$no_ra_cnt-$nempty;
                                     $ra_cnt=0;
                                     $total=count(${"swt$i"});
                                     if($ecount >0){
                                         foreach ($exceptions as $kkey) {

                                            if (in_array($kkey, $swt1)) {
                                            } else {
                                                array_push($swt1, $kkey);
                                            }
                                      }
                                     }
                                      }
                                    $sesntab='sesntab'.$i;
                                    $sesrtab='sesrtab'.$i;
                                    $ntab.='</tbody></table>';
                                    $rtab.='</tbody></table>';

                                    //var_dump($ntab);
                                    //var_dump($rtab);

                                    $this->session->unset_userdata($sesntab);
                                    $this->session->unset_userdata($sesrtab);
                                    $this->session->set_userdata($sesntab,$ntab);
                                    $this->session->set_userdata($sesrtab,$rtab);


                                  //  echo $ntab.'</br>';

                                  //echo   $this->session->userdata($sesntab).'</br>';
                                    //var_dump($this->session);

                                    $kid1='nora'.$i;
                                    $kid2='wra'.$i;
                                    $kid3='cnora'.$i;
                                    $kid4='cwra'.$i;
                                    $kid5='cell1'.$i;
                                    $kid6='cell2'.$i;
                                    $cspan=$colspan-1;

                               $table.='<td  style="text-align:center" class="ccell1" id="'.$kid5.'"><span id="'.$kid3.'" style="color:blue;cursor:pointer" class="nora" data-sem="'.$i.'"  data-id="'.$kid1.'" data-cell="'.$kid5.'" data-tab="'.$sesntab.'">'.$no_ra_cnt.'</span></td>';
                               $td.='<td  style="text-align:center" class="ccell2" id="'.$kid6.'" ><span id="'.$kid4.'"  style="color:blue;cursor:pointer" class="wra"  data-sem="'.$i.'"   data-id="'.$kid2.'"  data-cell="'.$kid6.'" data-tab="'.$sesrtab.'">'.$ra_cnt.'</span></td>';
                               $td2.='<td  style="text-align:center">'.$total.'</td>';

                       }
                       }
                       //var_dump($swt1);
                             }

                             $table.='</tr>';
                             $table.='<tr><td style="text-align:center" colspan="'.$colspan.'">With Backlogs</td></tr>';
                             $table.='<tr>';
                             $table.=$td;
                             $table.='</tr>';
                             $table.='<tr><td style="text-align:center" colspan="'.$colspan.'">With Backlogs</td></tr>';
                             $table.=$td2;
                             $table.='</tr>';
                             $table.='<tr><td style="text-align:left" colspan="'.$colspan.'">Success Rate Without Backlogs: '.$no_ra_cnt.'</td>';
                            $table.='<tr><td style="text-align:left" colspan="'.$colspan.'">Success Rate With Backlogs: '.$ra_cnt.'</td>';
                            if(count($sems) >=2){
                             $table.='<tr><td style="text-align:center" colspan="3">Success Rate in First Year</td></tr>';
                             $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                             $table.='<tr>';
                             $table.='<td  style="text-align:center">'.$year.'</td>';
                             $table.='<td  style="text-align:center">'.count($students1).'</td>';
                             $table.='<td  style="text-align:center">'.round($mean_cgpa1/count($students1),3).'</td>';
                             $table.='</tr>';
                             }
                             if(count($sems) >=4){
                             $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Second Year</td></tr>';
                             $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                             $table.='<tr>';
                             $table.='<td  style="text-align:center">'.$year.'</td>';
                             $table.='<td  style="text-align:center">'.count($students2).'</td>';
                             $table.='<td  style="text-align:center">'.round($mean_cgpa2/count($students2),3).'</td>';
                             $table.='</tr>';
                             }
                             if(count($sems) >=6){
                             $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Third Year</td></tr>';
                             $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                             $table.='<tr>';
                             $table.='<td  style="text-align:center">'.$year.'</td>';
                             $table.='<td  style="text-align:center">'.count($students3).'</td>';
                             $table.='<td  style="text-align:center">'.round($mean_cgpa3/count($students3),3).'</td>';
                             $table.='</tr>';
                             }
                             if(count($sems) >=8){
                             $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Fourth Year</td></tr>';
                             $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                             $table.='<tr>';
                             $table.='<td  style="text-align:center">'.$year.'</td>';
                             $table.='<td  style="text-align:center">'.count($students4).'</td>';
                             $table.='<td  style="text-align:center">'.round($mean_cgpa4/count($students4),3).'</td>';
                             $table.='</tr>';
                             }
                             if(count($sems) >=10){
                             $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Fifth Year</td></tr>';
                             $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                             $table.='<tr>';
                             $table.='<td  style="text-align:center">'.$year.'</td>';
                             $table.='<td  style="text-align:center">'.count($students5).'</td>';
                             $table.='<td  style="text-align:center">'.round($mean_cgpa5/count($students5),3).'</td>';
                             $table.='</tr>';
                             }
                            }

                          }else{ //yearwise
                               $n=$years;
                               $cm=count($sems);
                               $td='';
                               $td2='';
                               $colspan=$n+1;
                               if(count($sems) >=2){
                               $table.='<tr><td style="text-align:center" colspan="'.$colspan.'">Without Backlogs</td>';
                               $table.='<tr>';
                               $table.='<td  style="text-align:center">'.$year.'</td>';
                               $td.='<tr>';
                               $td.='<td  style="text-align:center">'.$year.'</td>';
                               $td2.='<tr>';
                               $td2.='<td  style="text-align:center">Total</td>';
                               $j=1;
                               for($i=1;$i <=$n; $i++){
                                  if($i==1) $j=2;
                                  if($i==2) $j=4;
                                  if($i==3) $j=6;
                                  if($i==4) $j=8;
                                  if($i==5) $j=10;
                                  $ntab=$rtab='';
                               $no_ra_cnt=$ra_cnt=0;

                                 $exam_registration_date=$this->GM->get_exam_registration_date($regno,$j);

                             if($exam_registration_date !=NULL) {
                                 $no_ra_cnt=$ra_cnt=0;
                                 $this->db->select('register_no,name');
                                 $this->db->where(array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active'));
                                 $query23=$this->db->get('student');
                                 if($query23->num_rows() >0){
                                   foreach($query23->result() as $row23){



                                       $register_no    =$row23->register_no;
                                       $raCount=0;
                                       $credits_registered=0;
                                       $sem=${"sem_$i"};
                                       $isRA=0;

                                     //   var_dump($sem);

                                     $credits_registered=$this->GM->get_registered_credits($register_no,$sem);

                                     $overalRA=$this->GM->get_arrear_history($register_no,$j,$exam_registration_date);
                                     $isRA=$overalRA['isRA'];
                                     $raCount=$overalRA['arrear_count'];
                                       //  echo $register_no.' '.$raCount.' '.$isRA.' '.$corona.'</br>';
                                              if($credits_registered > 0 && $raCount==0 && $isRA==0){

                                                   ${"swt$i"}[]=$register_no;
                                                }else{
                                                    ${"sw$i"}[]=$register_no;
                                                  }

                                   }
                                   // if($i==3){
                                   //   var_dump($sw3);
                                   //   //var_dump($res);
                                   //   }

                                   if($i ==5){
                                     if($cm>=10){
                                        $nsems="Semesters (1, 2, 3, 4, 5, 6, 7, 8, 9, 10)";
                                        $nsems2="Semesters (9, 10)";
                                       }else{
                                          $nsems="Semesters (1, 2, 3, 4, 5, 6, 7, 8, 9)";
                                          $nsems2="(Semester - 9)";
                                         }


                                   }else if($i ==4){
                                    if($cm>=8){
                                        $nsems="Semesters (1, 2, 3, 4, 5, 6, 7, 8)";
                                        $nsems2="Semesters (7, 8)";
                                      }else{
                                          $nsems="Semesters (1, 2, 3, 4, 5, 6, 7)";
                                          $nsems2="(Semester - 7)";
                                        }

                                   }else if($i==3){
                                    if($cm>=6){
                                        $nsems="Semesters (1, 2, 3, 4, 5, 6)";
                                        $nsems2="Semesters (5, 6)";
                                      }else{
                                          $nsems="Semesters (1, 2, 3, 4, 5)";
                                          $nsems2="(Semester - 5)";
                                        }

                                   }else if($i ==2){
                                    if($cm>=4){
                                        $nsems="Semesters (1, 2, 3, 4)";
                                        $nsems2="Semesters (3, 4)";
                                      }else{
                                          $nsems="Semesters (1, 2, 3)";
                                          $nsems2="(Semester - 3)";
                                        }

                                   }else if($i ==1){
                                    if($cm >=2){
                                        $nsems="Semesters (1, 2)";
                                        $nsems2="Semesters (1, 2)";
                                      }else{
                                        $nsems="(Semester - 1)";
                                        $nsems2="(Semester - 1)";
                                        }
                                   }

                                   $ntab.='<table>';
                                   $ntab.='<thead><tr>';
                                   $ntab.='<td  width="15%" class="cell-29">S.No</td>';
                                   $ntab.='<td  width="25%" class="cell-29">Register No.</td>';
                                   $ntab.='<td  width="40%" class="cell-29">Student Name</td>';
                                   $ntab.='<td  width="20%" class="cell-29">CGPA in Year '.$i.' '.$nsems2.'</td>';
                                   $ntab.='<td  width="20%" class="cell-29">CGPA Upto Year '.$i.' '.$nsems.'</td>';
                                   $ntab.='</tr></thead>';
                                   $rtab.='<table>';
                                   $rtab.='<thead><tr>';
                                   $rtab.='<td  width="15%" class="cell-29">S.No</td>';
                                   $rtab.='<td  width="25%" class="cell-29">Register No.</td>';
                                   $rtab.='<td  width="40%" class="cell-29">Student Name</td>';
                                   $rtab.='<td  width="20%" class="cell-29">CGPA in Year '.$i.' '.$nsems2.'</td>';
                                   $rtab.='<td  width="20%" class="cell-29">CGPA Upto Year '.$i.' '.$nsems.'</td>';
                                   $rtab.='</tr></thead>';


                                   $ecount=count($exceptions);
                                   $sno1=$sno2=1;
                                      if($i>1){

                                      if($i==2){
                                        if($ecount >0){
                                            foreach ($exceptions as $kkey) {

                                               if (in_array($kkey, $swt2)) {
                                               } else {
                                                   array_push($swt2, $kkey);
                                               }
                                             }
                                           }
                                           $res=array_intersect($swt1,$swt2);

                                       }else if($i==3){
                                         if($ecount >0){
                                             foreach ($exceptions as $kkey) {

                                                if (in_array($kkey, $swt3)) {
                                                } else {
                                                    array_push($swt3, $kkey);
                                                }
                                              }
                                            }
                                             $res=array_intersect($swt1,$swt2,$swt3);


                                       }else if($i==4){
                                         if($ecount >0){
                                             foreach ($exceptions as $kkey) {

                                                if (in_array($kkey, $swt4)) {
                                                } else {
                                                    array_push($swt4, $kkey);
                                                }
                                              }
                                            }
                                              $res=array_intersect($swt1,$swt2,$swt3,$swt4);

                                       }else if($i==5){
                                         if($ecount >0){
                                             foreach ($exceptions as $kkey) {

                                                if (in_array($kkey, $swt5)) {
                                                } else {
                                                    array_push($swt5, $kkey);
                                                }
                                              }
                                            }
                                              $res=array_intersect($swt1,$swt2,$swt3,$swt4,$swt5);

                                       }



                                         if($ecount > 0){
                                             $sarr1= array_intersect($exceptions,${"semwise$i"});
                                             $sarr2=array_diff($res,$exceptions);
                                               foreach ($sarr1 as $kregno) {
                                                 if($students[$i][$kregno]['isRA']==0){
                                                   array_push($sarr2,$kregno);
                                                   }
                                               }
                                                $nempty=0;
                                               if(count($sarr2) >0){
                                                 foreach ($sarr2 as  $sregno) {
                                                   $sname=$students[$i][$sregno]['name'];
                                                   $scgpa=$students[$i][$sregno]['gpa'];
                                                   $kocgpa=$students[$i][$sregno]['cgpa'];
                                                   if($sname=='' || $scgpa=='' || $kocgpa==''){
                                                     $nempty++;
                                                     }else{
                                                       $witheld=FALSE;
                                                     $this->db->select("max(registration_date) as regdate");
                                                     $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                                     $gsem=$this->db->get('student_course_registration');
                                                     if($gsem->num_rows() >0){
                                                       $ecycle=$gsem->row()->regdate;
                                                     }

                                                      $wh=$this->GM->withheld($sregno,$ecycle);
                                                      if($wh['wh_status'] ==1){
                                                        $witheld=TRUE;
                                                       }
                                                    $ntab.='<tr>';
                                                    $ntab.='<td style="text-align:center;">'.$sno1++.'</td>';
                                                    $ntab.='<td style="text-align:left;">'.$sregno.'</td>';
                                                    $ntab.='<td style="text-align:left;">'.$sname.'</td>';

                                                    if($witheld ==FALSE){
                                                      $ntab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                                      $ntab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                                    }else{
                                                      if($wh['wh_cat'] =='WH1'){
                                                        $ntab.='<td style="text-align:center;"></td>';
                                                        $ntab.='<td style="text-align:center;"></td>';
                                                      }else{
                                                        $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                        $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                      }

                                                    }

                                                    $ntab.='</tr>';
                                                    }
                                                 }
                                               }
                                             $no_ra_cnt=count($sarr2)-$nempty;
                                             $rempty=0;
                                             $ra_cnt=count(array_diff(${"semwise$i"} ,$sarr2));
                                             if($ra_cnt >0){
                                               $kra_cnt=array_diff(${"semwise$i"} ,$sarr2);
                                               foreach ($kra_cnt as  $sregno) {
                                                 $sname=$students[$i][$sregno]['name'];
                                                 $scgpa=$students[$i][$sregno]['gpa'];
                                                 $kocgpa=$students[$i][$sregno]['cgpa'];
                                                 if($sname=='' || $scgpa=='' || $kocgpa==''){
                                                   $rempty++;
                                                   }else{
                                                     $witheld=FALSE;
                                                   $this->db->select("max(registration_date) as regdate");
                                                   $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                                   $gsem=$this->db->get('student_course_registration');
                                                   if($gsem->num_rows() >0){
                                                     $ecycle=$gsem->row()->regdate;
                                                   }

                                                    $wh=$this->GM->withheld($sregno,$ecycle);
                                                    if($wh['wh_status'] ==1){
                                                      $witheld=TRUE;
                                                     }
                                                  $rtab.='<tr>';
                                                  $rtab.='<td style="text-align:center;">'.$sno2++.'</td>';
                                                  $rtab.='<td style="text-align:left;">'.$sregno.'</td>';
                                                  $rtab.='<td style="text-align:left;">'.$sname.'</td>';

                                                  if($witheld ==FALSE){
                                                    $rtab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                                    $rtab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                                  }else{
                                                    if($wh['wh_cat'] =='WH1'){
                                                      $rtab.='<td style="text-align:center;"></td>';
                                                      $rtab.='<td style="text-align:center;"></td>';
                                                    }else{
                                                      $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                      $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                    }

                                                  }

                                                  $rtab.='</tr>';
                                                  }
                                               }
                                             }
                                              $ra_cnt=$ra_cnt-$rempty;
                                         }else{
                                           $nempty=0;
                                           if(count($res) >0){
                                             foreach ($res as  $sregno) {
                                               $sname=$students[$i][$sregno]['name'];
                                               $scgpa=$students[$i][$sregno]['gpa'];
                                               $kocgpa=$students[$i][$sregno]['cgpa'];
                                               if($sname=='' || $scgpa=='' || $kocgpa==''){
                                                 $nempty++;
                                                 }else{
                                                   $witheld=FALSE;
                                                 $this->db->select("max(registration_date) as regdate");
                                                 $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                                 $gsem=$this->db->get('student_course_registration');
                                                 if($gsem->num_rows() >0){
                                                   $ecycle=$gsem->row()->regdate;
                                                 }

                                                  $wh=$this->GM->withheld($sregno,$ecycle);
                                                  if($wh['wh_status'] ==1){
                                                    $witheld=TRUE;
                                                   }
                                                $ntab.='<tr>';
                                                $ntab.='<td style="text-align:center;">'.$sno1++.'</td>';
                                                $ntab.='<td style="text-align:left;">'.$sregno.'</td>';
                                                $ntab.='<td style="text-align:left;">'.$sname.'</td>';
                                                if($witheld ==FALSE){
                                                  $ntab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                                  $ntab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                                }else{
                                                  if($wh['wh_cat'] =='WH1'){
                                                    $ntab.='<td style="text-align:center;"></td>';
                                                    $ntab.='<td style="text-align:center;"></td>';
                                                  }else{
                                                    $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                    $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                  }

                                                }
                                                $ntab.='</tr>';
                                                }
                                             }
                                           }
                                           $no_ra_cnt=count($res)-$nempty;

                                           $rempty=0;
                                           if($ra_cnt >0){
                                             $kra_cnt=array_diff(${"semwise$i"} ,$res);
                                             foreach ($kra_cnt as  $sregno) {
                                               $sname=$students[$i][$sregno]['name'];
                                               $scgpa=$students[$i][$sregno]['gpa'];
                                               $kocgpa=$students[$i][$sregno]['cgpa'];
                                               if($sname=='' || $scgpa=='' || $kocgpa==''){
                                                 $rempty++;
                                                 }else{
                                                   $witheld=FALSE;
                                                 $this->db->select("max(registration_date) as regdate");
                                                 $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                                 $gsem=$this->db->get('student_course_registration');
                                                 if($gsem->num_rows() >0){
                                                   $ecycle=$gsem->row()->regdate;
                                                 }

                                                  $wh=$this->GM->withheld($sregno,$ecycle);
                                                  if($wh['wh_status'] ==1){
                                                    $witheld=TRUE;
                                                   }
                                                $rtab.='<tr>';
                                                $rtab.='<td style="text-align:center;">'.$sno2++.'</td>';
                                                $rtab.='<td style="text-align:left;">'.$sregno.'</td>';
                                                $rtab.='<td style="text-align:left;">'.$sname.'</td>';

                                                if($witheld ==FALSE){
                                                  $rtab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                                  $rtab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                                }else{
                                                  if($wh['wh_cat'] =='WH1'){
                                                    $rtab.='<td style="text-align:center;"></td>';
                                                    $rtab.='<td style="text-align:center;"></td>';
                                                  }else{
                                                    $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                    $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                  }

                                                }
                                                $rtab.='</tr>';
                                                }
                                             }
                                           }
                                           $ra_cnt=count(array_diff(${"semwise$i"} ,$res))-$rempty;
                                           }

                                             $total=$no_ra_cnt+$ra_cnt;
                                     }else{
                                       $nempty=0;
                                       $karr=array_diff(${"semwise$i"} ,${"swt$i"});
                                       $kcnt=count($karr);
                                       $no_ra_cnt=count(${"swt$i"});
                                       $ra_cnt=count($karr);
                                       if($no_ra_cnt >0){
                                         foreach (${"swt$i"} as  $sregno) {
                                            $sname=$students[$i][$sregno]['name'] ?? '';
                                            $scgpa=$students[$i][$sregno]['gpa'] ?? '';
                                            $kocgpa=$students[$i][$sregno]['cgpa'] ?? '';
                                            if($sname=='' || $scgpa=='' || $kocgpa==''){
                                              $nempty++;
                                              }else{
                                                $witheld=FALSE;
                                              $this->db->select("max(registration_date) as regdate");
                                              $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                              $gsem=$this->db->get('student_course_registration');
                                              if($gsem->num_rows() >0){
                                                $ecycle=$gsem->row()->regdate;
                                              }

                                               $wh=$this->GM->withheld($sregno,$ecycle);
                                               if($wh['wh_status'] ==1){
                                                 $witheld=TRUE;
                                                }
                                             $ntab.='<tr>';
                                             $ntab.='<td style="text-align:center;">'.$sno1++.'</td>';
                                             $ntab.='<td style="text-align:left;">'.$sregno.'</td>';
                                             $ntab.='<td style="text-align:left;">'.$sname.'</td>';
                                             if($witheld ==FALSE){
                                               $ntab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                               $ntab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                             }else{
                                               if($wh['wh_cat'] =='WH1'){
                                                 $ntab.='<td style="text-align:center;"></td>';
                                                 $ntab.='<td style="text-align:center;"></td>';
                                               }else{
                                                 $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                 $ntab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                               }

                                             }
                                            $ntab.='</tr>';
                                            }
                                         }
                                       }
                                       $no_ra_cnt=$no_ra_cnt-$nempty;
                                       $rempty=0;
                                       if($ra_cnt >0){
                                         foreach ($karr as  $sregno) {
                                           $sname=$students[$i][$sregno]['name'];
                                           $scgpa=$students[$i][$sregno]['gpa'];
                                           $kocgpa=$students[$i][$sregno]['cgpa'];
                                           if($sname=='' || $scgpa=='' || $kocgpa==''){
                                             $rempty++;
                                             }else{
                                               $witheld=FALSE;
                                             $this->db->select("max(registration_date) as regdate");
                                             $this->db->where(array('register_no'=>$sregno,'semester'=>$i));
                                             $gsem=$this->db->get('student_course_registration');
                                             if($gsem->num_rows() >0){
                                               $ecycle=$gsem->row()->regdate;
                                             }

                                              $wh=$this->GM->withheld($sregno,$ecycle);
                                              if($wh['wh_status'] ==1){
                                                $witheld=TRUE;
                                               }
                                            $rtab.='<tr>';
                                            $rtab.='<td style="text-align:center;">'.$sno2++.'</td>';
                                            $rtab.='<td style="text-align:left;">'.$sregno.'</td>';
                                            $rtab.='<td style="text-align:left;">'.$sname.'</td>';
                                            if($witheld ==FALSE){
                                              $rtab.='<td style="text-align:center;">'.$scgpa.'</td>';
                                              $rtab.='<td style="text-align:center;">'.$kocgpa.'</td>';
                                            }else{
                                              if($wh['wh_cat'] =='WH1'){
                                                $rtab.='<td style="text-align:center;"></td>';
                                                $rtab.='<td style="text-align:center;"></td>';
                                              }else{
                                                $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                                $rtab.='<td style="text-align:center;">'.$wh['wh_cat'].'</td>';
                                              }

                                            }

                                            $rtab.='</tr>';
                                            }
                                         }
                                       }
                                       $ra_cnt=$ra_cnt-$rempty;
                                       $total=$no_ra_cnt+$ra_cnt;
                                     //  $total=count(${"swt$i"}) + $kcnt -$nempty;
                                       if($ecount >0){
                                           foreach ($exceptions as $kkey) {

                                              if (in_array($kkey, $swt1)) {
                                              } else {
                                                  array_push($swt1, $kkey);
                                              }
                                        }
                                       }
                                        }


                                        $sesntab='sesntab'.$i;
                                        $sesrtab='sesrtab'.$i;
                                        $ntab.='</tbody></table>';
                                        $rtab.='</tbody></table>';
                                        $this->session->unset_userdata($sesntab);
                                        $this->session->unset_userdata($sesrtab);
                                        $this->session->set_userdata($sesntab,$ntab);
                                        $this->session->set_userdata($sesrtab,$rtab);
                                        $kid1='nora'.$i;
                                        $kid2='wra'.$i;
                                        $kid3='cnora'.$i;
                                        $kid4='cwra'.$i;
                                        $kid5='cell1'.$i;
                                        $kid6='cell2'.$i;
                                        $cspan=$colspan-1;

                                        $table.='<td  style="text-align:center" class="ccell1" id="'.$kid5.'"><span id="'.$kid3.'" style="color:blue;cursor:pointer" class="nora" data-sem="'.$i.'"  data-id="'.$kid1.'" data-cell="'.$kid5.'" data-tab="'.$sesntab.'">'.$no_ra_cnt.'</span></td>';
                                        $td.='<td  style="text-align:center" class="ccell2" id="'.$kid6.'" ><span id="'.$kid4.'"  style="color:blue;cursor:pointer" class="wra"  data-sem="'.$i.'"   data-id="'.$kid2.'"  data-cell="'.$kid6.'" data-tab="'.$sesrtab.'">'.$ra_cnt.'</span></td>';
                                        $td2.='<td  style="text-align:center">'.$total.'</td>';


                           }
                           }
                           //var_dump($swt1);
                                 }
                                 $table.='</tr>';
                                 $table.='<tr><td style="text-align:center" colspan="'.$colspan.'">With Backlogs</td>';
                                 $table.=$td;
                                 $table.='</tr>';
                                 $table.=$td2;
                                 $table.='</tr>';
                                 $table.='<tr><td style="text-align:left" colspan="'.$colspan.'">Success Rate Without Backlogs: '.$no_ra_cnt.'</td>';
                                $table.='<tr><td style="text-align:left" colspan="'.$colspan.'">Success Rate With Backlogs: '.$ra_cnt.'</td>';
                                 if(count($sems) >=2){
                                $table.='<tr><td style="text-align:center" colspan="3">Success Rate in First Year</td></tr>';
                                $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                                $table.='<tr>';
                                $table.='<td  style="text-align:center">'.$year.'</td>';
                                $table.='<td  style="text-align:center">'.count($students1).'</td>';
                                $table.='<td  style="text-align:center">'.round($mean_cgpa1/count($students1),3).'</td>';
                                $table.='</tr>';
                                }
                                 if(count($sems) >=4){
                                $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Second Year</td></tr>';
                                $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                                $table.='<tr>';
                                $table.='<td  style="text-align:center">'.$year.'</td>';
                                $table.='<td  style="text-align:center">'.count($students2).'</td>';
                                $table.='<td  style="text-align:center">'.round($mean_cgpa2/count($students2),3).'</td>';
                                $table.='</tr>';
                                }
                                if(count($sems) >=6){
                                $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Third Year</td></tr>';
                                $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                                $table.='<tr>';
                                $table.='<td  style="text-align:center">'.$year.'</td>';
                                $table.='<td  style="text-align:center">'.count($students3).'</td>';
                                $table.='<td  style="text-align:center">'.round($mean_cgpa3/count($students3),3).'</td>';
                                $table.='</tr>';
                                }
                                if(count($sems) >=8){
                                $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Fourth Year</td></tr>';
                                $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                                $table.='<tr>';
                                $table.='<td  style="text-align:center">'.$year.'</td>';
                                $table.='<td  style="text-align:center">'.count($students4).'</td>';
                                $table.='<td  style="text-align:center">'.round($mean_cgpa4/count($students4),3).'</td>';
                                $table.='</tr>';
                                }
                                if(count($sems) >=10){
                                $table.='<tr><td style="text-align:center" colspan="3">Success Rate in Fifth Year</td></tr>';
                                $table.='<tr><td  style="text-align:center">Batch</td><td  style="text-align:center">Total Count Without Backlogs</td><td  style="text-align:center">Mean CGPA</td></tr>';
                                $table.='<tr>';
                                $table.='<td  style="text-align:center">'.$year.'</td>';
                                $table.='<td  style="text-align:center">'.count($students5).'</td>';
                                $table.='<td  style="text-align:center">'.round($mean_cgpa5/count($students5),3).'</td>';
                                $table.='</tr>';
                                }
                                }
                                 //
                                 // foreach ($students2 as $key =>  $val) {
                                 // echo $key.'</br>';
                                 // }
                            }
                            $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
                            $this->db->update('progress_classwise_academic_standing');
                          $table.='</tbody>';
                          $table.='</table>';
                            //echo $sesntab.' '.$ntab.'</br>';
      //echo $colspan.'fdsf';
                         // echo $table;
                          return array('result'=>true,'msg'=>$table);

                    }

public function consolidated_result_analysis($cycle){
              $session=date('F Y', strtotime($cycle));
              $table = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive"  cellspacing="0" cellpadding="16" border="1" width="100%" id="slist">';
              $table .= '<tbody>';
              $table .='<tr><td colspan="23">Consolidated Result Analysis - Pass Percentage :'.$session.'</td></tr>';
              $table .='<tr>
                           <td style="text-align:center !important"  class="cell-29">S.No.</td>
                           <td style="text-align:center !important" class="cell-29">Subject Code</td>
                           <td colspan="4" style="text-align:center !important" class="cell-29">Subject Name</td>
                           <td colspan="4" style="text-align:center !important" class="cell-29">Branch</td>
                           <td style="text-align:center !important" class="cell-29">Batch</td>
                           <td style="text-align:center !important" class="cell-29">Section</td>
                           <td style="text-align:center !important" class="cell-29">Regulation</td>
                           <td  style="text-align:center !important"  class="cell-29">Staff ID</td>
                           <td colspan="2" style="text-align:center !important"  class="cell-29">Name of the Faculty</td>
                           <td style="text-align:center !important" class="cell-29">Registered</td>
                           <td style="text-align:center !important"  class="cell-29">Appeared</td>
                            <td style="text-align:center !important"  class="cell-29">Pass</td>
                           <td style="text-align:center !important" class="cell-29">Absent</td>
                           <td style="text-align:center !important" class="cell-29">Fail</td>
                           <td style="text-align:center !important"  class="cell-29">Pass %</td>
                           <td style="text-align:center !important" class="cell-29">Average GPA</td>
                           </tr>';

              $this->db->select('*');
              $this->db->where('cycle',$cycle);
              $this->db->order_by('staffid asc, program asc, subcode asc, sem asc');
              $sql=$this->db->get('sublink');
              $sno=1;
              if($sql->num_rows() >0){
                  foreach($sql->result() as $sqlrow){
                    $markid=$sqlrow->markid;
                    $program=$sqlrow->program;
                    $batch=$sqlrow->batch;
                    $regulation=$sqlrow->regulation;
                    $section=$sqlrow->section;
                    $subcode=$sqlrow->subcode;
                    $staffid=$sqlrow->staffid;
                    $sem=$sqlrow->sem;
                    $subtype=$sqlrow->subtype;
                    $type=$sqlrow->type;
                     $subject=$this->GM->get_subject_info($subcode);
                     $staff=$this->GM->get_staff_info($staffid);
                      $branch=$this->GM->get_branch_info($program);



                   $res=$this->SM->get_sublink_info($program,$section, $markid, $staffid,$cycle);


                  if ($res['result']==true) {

                          $query=$res['query'];
                          $registred=$appeared=$absent=$fail=$pass=0;$avggpa=array();
                            foreach ($query->result() as $row) {
                                 $register_no=$row->register_no;

                            $this->db->select('d.credits,c.result,c.grade,c.gradepoint');
                            $this->db->from('student_course_registration a');
                            $this->db->join('mapping b','a.registration_id=b.registration_id');
                            $this->db->join('marks c','c.dummyno=b.dummyno');
                             $this->db->join('subject d','a.subject_code=d.subject_code');
                            $this->db->where(array('a.register_no'=>$register_no,'a.subject_code'=>$subcode,'b.exam_registration_date'=>$cycle));
                            $query2=$this->db->get();
                            if($query2->num_rows() >0){
                                       foreach ($query2->result() as $row2) {

                                           if(strtolower($row2->result)=='pass'){
                                              $registred=$registred+1;
                                              $appeared=$appeared+1;
                                              $pass=$pass+1;
                                             // $gp=$row2->credits*$row2->gradepoint;
                                              $avggpa[]=$row2->gradepoint;
                                           }else if(strtolower($row2->result)=='fail'){
                                               $registred=$registred+1;
                                              $appeared=$appeared+1;
                                              $fail=$fail+1;
                                           }else if($row2->result=='AB'){
                                              $registred=$registred+1;
                                              $absent=$absent+1;
                                           }


                                       }


                            }

                     }



                  $table .='<tr>
                    <td style="text-align:center !important">'.$sno++.'</td>
                    <td style="text-align:center !important">'.$subcode.'</td>
                    <td colspan="4" style="text-align:left !important">'.$subject['subname'].'</td>
                    <td colspan="4" style="text-align:left !important">'.$branch['degree'].' '.$branch['programname'].'</td>
                    <td  style="text-align:center !important">'.$batch.'</td>
                    <td  style="text-align:center !important">'.$section.'</td>
                    <td  style="text-align:center !important">'.$regulation.'</td>
                    <td style="text-align:center !important">'.$staffid.'</td>
                    <td colspan="2" style="text-align:left !important">'.$staff['staffname'].'</td>
                    <td style="text-align:center !important">'.$registred.'</td>
                    <td style="text-align:center !important">'.$appeared.'</td>
                    <td style="text-align:center !important">'.$pass.'</td>
                    <td style="text-align:center !important">'.$absent.'</td>
                    <td style="text-align:center !important">'.$fail.'</td>';
                    if($pass > 0 && $appeared >0){
                         $table .='<td style="text-align:center !important">'.round(($pass/$appeared)*100,2).'</td>';
                    }else{
                         $table .='<td style="text-align:center !important">0</td>';
                    }
                    if($pass > 0 && $appeared >0){
                         $kavg=round(array_sum($avggpa)/$pass,2);
                         $table .='<td style="text-align:center   !important">'.$kavg.'</td></tr>';
                    }else{
                         $table .='<td style="text-align:center   !important">0</td></tr>';
                    }


                  }

              }

               $table .='<tr><td colspan=14></td><td colspan=2> <button type="button" class="btn btn-success btn-block" data-session="'.$session.'" id="exportreport">Export To Excel</button></td></tr>';
              $table .= '<tbody></table>';

                        return array('result'=>true,'msg'=>$table);
                       }else{
                           return array('result'=>false,'msg'=>'');
                         }

}



}
