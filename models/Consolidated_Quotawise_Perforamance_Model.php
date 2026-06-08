<?php
class Consolidated_Quotawise_Perforamance_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
      //  $this->load->model('Staff_model', 'SM');
        $this->load->model('General_model', 'GM');
        $this->load->model('Auth_model', 'AU');

    }
public function consolidated_academic_performance_quota_wise($cycle,$regulation,$degree,$batch,$quota){
  $table = array();
  $tab='<table class="table table-condensed table-bordered table-responsive table-hover">';
    $tab .= '<thead><tr class="cell-red">';
    $tab .= '<th>S.No.</th>';
    $tab .= '<th width="15%">Degree</th>';
   $tab .= '<th>Batch</th>';
    $tab .= '<th  width="20%">Quota</th>';
    $tab .= '<th>No. of Students Admitted</th>';
    $tab .= '<th>No. of Students with Arrear in 1 Subject with %</th>';
     $tab .= '<th>No. of Students with Arrear in 2 Subjects with %</th>';
    $tab .= '<th>No. of Students with Arrear in more than 2 Subjects with %</th>';
    $tab .= '<th>Total No. of Students with Arrear (%)</th>';
    $tab .= '</tr> </thead><tbody>';

    $tab2='<table class="table table-condensed table-bordered table-responsive table-hover">';
      $tab2 .= '<thead><tr class="cell-fuchsia">';
      $tab2 .= '<th>S.No.</th>';
      $tab2 .= '<th width="15%">Degree</th>';
     $tab2 .= '<th>Batch</th>';
      $tab2 .= '<th>No. of Students Admitted</th>';
      $tab2 .= '<th>No. of Students with Arrear in 1 Subject with %</th>';
       $tab2 .= '<th>No. of Students with Arrear in 2 Subjects with %</th>';
      $tab2 .= '<th>No. of Students with Arrear in more than 2 Subjects with %</th>';
      $tab2 .= '<th>Total No. of Students with Arrear (%)</th>';
      $tab2 .= '</tr> </thead><tbody>';
  //var_dump($quota);
  if($degree=='UG'){
     $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
     $deg='B.E. / B.Tech.';
  }else if($degree=='PG'){
      $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
      $deg='M.E. / M.Tech.';
  }else if($degree=='MBA'){
      $program=array(8001);
      $deg='M.B.A.';
  }else{
      $program=array(7001);
      $deg='M.Tech CSE(5 Years Integ.)';
  }

  $month=date("F",strtotime($cycle));
  $year=date("Y",strtotime($cycle));
  //$session=date("FY",strtotime($cycle));
  $session= strtoupper($month.' '. $year);


      if($quota[0]=='all'){
        $quota=array();
        $this->db->select('distinct(quota) as quota');
        $this->db->where('quota is not NULL');
        $this->db->where(array('year_of_joining'=>$batch,'status'=>'active'));
        $this->db->where_in('program',$program);
        $this->db->order_by('quota');
        $query=$this->db->get('student');
        if ($query->num_rows() >0) {
            foreach ($query->result() as $row) {
                if ($row->quota !='' || $row->quota !=null) {
                  $quota[]=trim($row->quota);
                  if($row->quota=='SWS_7.5' || $row->quota=='7.5'){
                     $seven_half=0;
                    $seven_half_1=0;
                     $seven_half_2=0;
                      $seven_half_3=0;

                      ${'"'.$degree.'_seven_half_admitted_array"'}=array();
                      ${'"'.$degree.'_seven_half_1_array"'}=array();
                      ${'"'.$degree.'_seven_half_2_array"'}=array();
                      ${'"'.$degree.'_seven_half_3_array"'}=array();
                     ${'"'.$degree.'_seven_half_tot_array"'}=array();

                     ${'"'.$degree.'_seven_half_admitted_array_sno"'}=1;
                     ${'"'.$degree.'_seven_half_1_array_sno"'}=1;
                     ${'"'.$degree.'_seven_half_2_array_sno"'}=1;
                     ${'"'.$degree.'_seven_half_3_array_sno"'}=1;
                    ${'"'.$degree.'_seven_half_tot_array_sno"'}=1;
                    }  else{
                            ${'"'.trim($row->quota).'"'}=0;
                           ${'"'.trim($row->quota).'_1"'}=0;
                             ${'"'.trim($row->quota).'_2"'}=0;
                               ${'"'.trim($row->quota).'_3"'}=0;

                               ${'"'.$degree.trim($row->quota).'_admitted_array"'}=array();
                              ${'"'.$degree.trim($row->quota).'_1_array"'}=array();
                               ${'"'.$degree.trim($row->quota).'_2_array"'}=array();
                              ${'"'.$degree.trim($row->quota).'_3_array"'}=array();
                               ${'"'.$degree.trim($row->quota).'_tot_array"'}=array();


                               ${'"'.$degree.trim($row->quota).'_admitted_array_sno"'}=1;
                              ${'"'.$degree.trim($row->quota).'_1_array_sno"'}=1;
                               ${'"'.$degree.trim($row->quota).'_2_array_sno"'}=1;
                              ${'"'.$degree.trim($row->quota).'_3_array_sno"'}=1;
                               ${'"'.$degree.trim($row->quota).'_tot_array_sno"'}=1;
                          }


               // echo ${'"'.$row->quota.'"'}.'</br>';
              }

            }
        }
        }else{
          foreach ($quota as $q) {
            if($q=='SWS_7.5' || $q=='7.5'){
              $seven_half=0;
              $seven_half_1=0;
               $seven_half_2=0;
                $seven_half_3=0;
                ${'"'.$degree.'_seven_half_admitted_array"'}=array();
                ${'"'.$degree.'_seven_half_1_array"'}=array();
                ${'"'.$degree.'_seven_half_2_array"'}=array();
                ${'"'.$degree.'_seven_half_3_array"'}=array();
               ${'"'.$degree.'_seven_half_tot_array"'}=array();

               ${'"'.$degree.'_seven_half_admitted_array_sno"'}=1;
               ${'"'.$degree.'_seven_half_1_array_sno"'}=1;
               ${'"'.$degree.'_seven_half_2_array_sno"'}=1;
               ${'"'.$degree.'_seven_half_3_array_sno"'}=1;
              ${'"'.$degree.'_seven_half_tot_array_sno"'}=1;
              } else{
                    ${'"'.trim($q).'"'}=0;
                     ${'"'.trim($q).'_1"'}=0;
                       ${'"'.trim($q).'_2"'}=0;
                         ${'"'.trim($q).'_3"'}=0;

                         ${'"'.$degree.trim($q).'_admitted_array"'}=array();
                        ${'"'.$degree.trim($q).'_1_array"'}=array();
                         ${'"'.$degree.trim($q).'_2_array"'}=array();
                        ${'"'.$degree.trim($q).'_3_array"'}=array();
                         ${'"'.$degree.trim($q).'_tot_array"'}=array();

                         ${'"'.$degree.trim($q).'_admitted_array_sno"'}=1;
                        ${'"'.$degree.trim($q).'_1_array_sno"'}=1;
                         ${'"'.$degree.trim($q).'_2_array_sno"'}=1;
                        ${'"'.$degree.trim($q).'_3_array_sno"'}=1;
                         ${'"'.$degree.trim($q).'_tot_array_sno"'}=1;

                    }
          }
          }
       $sno=1;

       $i=0;

       $pno=1;

         foreach ($program as $sprogram) {
             $program_one_ra=$program_two_ra=$program_three_ra=$program_admitted=$program_over_all_ra_students=0;
             $branch=$this->GM->get_branch_info($sprogram);
             if($branch['degree']=='M.B.A.' || $branch['degree']=='PhD' || $branch['degree']=='M.Tech. Integ.'){
               $br=$branch['degree'];
             }else{
               $br=$branch['degree'].' '.$branch['abbr'];
             }
             $tabid11=$tabid22=$tabid33=$tabid44=$tabid55=NULL;
             $tabname11=$tabname22=$tabname33=$tabname44=$tabname55=NULL;
               $tname1=  $branch['abbr'].' Batch: '.$batch.' Name List';
               $tname2=  $branch['abbr'].' Batch: '.$batch.' in One Arrear';
               $tname3=  $branch['abbr'].' Batch: '.$batch.' in Two Arrears';
               $tname4=  $branch['abbr'].' Batch: '.$batch.' in more than Two Arrears';
               $tname5=  $branch['abbr'].' Batch: '.$batch.' Total Arrear Students List';

               ${'"'.'admitted_'.$sprogram.'"'}=array();
               ${'"'.'one_'.$sprogram.'"'}=array();
               ${'"'.'two_'.$sprogram.'"'}=array();
               ${'"'.'three_'.$sprogram.'"'}=array();
               ${'"'.'tot_'.$sprogram.'"'}=array();

               ${'"'.'admitted_tab_'.$sprogram.'"'}  ='<table><thead><tr class="cell-green"><td colspan="3">'.$tname1.'</td></tr><tr><td  class="cell-blue col-md-2">S.No</td><td  class="cell-blue col-md-4">Register No.</td><td   class="cell-blue col-md-6">Name</td></tr></thead><tbody>';
               ${'"'.'one_tab_'.$sprogram.'"'}         ='<table><thead><tr class="cell-green"><td colspan="4">'.$tname2.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
               ${'"'.'two_tab_'.$sprogram.'"'}         ='<table><thead><tr class="cell-green"><td colspan="4">'.$tname3.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
               ${'"'.'three_tab_'.$sprogram.'"'}         ='<table><thead><tr class="cell-green"><td colspan="4">'.$tname4.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
               ${'"'.'tot_tab_'.$sprogram.'"'}        ='<table><thead><tr class="cell-green"><td colspan="4">'.$tname5.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';;



               ${'"'.'admitted_'.$sprogram.'_sno"'}=1;
               ${'"'.'one_'.$sprogram.'_sno"'}=1;
               ${'"'.'two_'.$sprogram.'_sno"'}=1;
               ${'"'.'three_'.$sprogram.'_sno"'}=1;
               ${'"'.'tot_'.$sprogram.'_sno"'}=1;
               $admitted=$one_arrear=$two_arrear=$three_arrear=0;

            foreach ($quota as $squota) {
               $tabid1=$tabid2=$tabid3=$tabid4=$tabid5=NULL;
               $tabname1=$tabname2=$tabname3=$tabname4=$tabname5=NULL;
                if($squota=='SWS_7.5' || $squota=='7.5'){
                  $ssquota="SWS_7_5";
                }else{
                  $ssquota=$squota;
                }
               $tname1=  $branch['abbr'].' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' Name List';
               $tname2=  $branch['abbr'].' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' in One Arrear';
               $tname3=  $branch['abbr'].' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' in Two Arrears';
               $tname4=  $branch['abbr'].' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' in more than Two Arrears';
               $tname5=  $branch['abbr'].' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' Total Arrear Students List';

             if($squota=='SWS_7.5' || $squota=='7.5'){
                 ${'"'.'seven_half'.$sprogram.'_admitted_sno"'}=1;
                 ${'"'.'seven_half'.$sprogram.'_1_sno"'}=1;
                 ${'"'.'seven_half'.$sprogram.'_2_sno"'}=1;
                 ${'"'.'seven_half'.$sprogram.'_3_sno"'}=1;
                 ${'"'.'seven_half'.$sprogram.'_tot_sno"'}=1;

                      ${'"'.'seven_half'.$sprogram.'_admitted"'}='';
                      ${'"'.'seven_half'.$sprogram.'_1"'}='';
                      ${'"'.'seven_half'.$sprogram.'_2"'}='';
                      ${'"'.'seven_half'.$sprogram.'_3"'}='';
                     ${'"'.'seven_half'.$sprogram.'_tot"'}='';

                     $id1='seven_half'.$sprogram.'_admitted';
                     $id2='seven_half'.$sprogram.'_1';
                     $id3='seven_half'.$sprogram.'_2';
                     $id4='seven_half'.$sprogram.'_3';
                     $id5='seven_half'.$sprogram.'_tot';



                     ${'"'.'seven_half'.$sprogram.'_admitted_tab"'}  ='<table id="'.$id1.'"><thead><tr class="cell-green"><td colspan="3">'.$tname1.'</td></tr><tr><td  class="cell-blue col-md-2">S.No</td><td  class="cell-blue col-md-4">Register No.</td><td   class="cell-blue col-md-6">Name</td></tr></thead><tbody>';
                     ${'"'.'seven_half'.$sprogram.'_1_tab"'}         ='<table id="'.$id2.'"><thead><tr class="cell-green"><td colspan="4">'.$tname2.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
                     ${'"'.'seven_half'.$sprogram.'_2_tab"'}         ='<table id="'.$id3.'"><thead><tr class="cell-green"><td colspan="4">'.$tname3.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
                     ${'"'.'seven_half'.$sprogram.'_3_tab"'}         ='<table id="'.$id4.'"><thead><tr class="cell-green"><td colspan="4">'.$tname4.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
                    ${'"'.'seven_half'.$sprogram.'_tot_tab"'}        ='<table id="'.$id5.'"><thead><tr class="cell-green"><td colspan="4">'.$tname5.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';;



               }else{
                 ${'"'.$squota.$sprogram.'_admitted_sno"'}=1;
                 ${'"'.$squota.$sprogram.'_1_sno"'}=1;
                 ${'"'.$squota.$sprogram.'_2_sno"'}=1;
                 ${'"'.$squota.$sprogram.'_3_sno"'}=1;
                 ${'"'.$squota.$sprogram.'_tot_sno"'}=1;

                       ${'"'.$squota.$sprogram.'_admitted"'}='';
                      ${'"'.$squota.$sprogram.'_1"'}='';
                       ${'"'.$squota.$sprogram.'_2"'}='';
                      ${'"'.$squota.$sprogram.'_3"'}='';
                       ${'"'.$squota.$sprogram.'_tot"'}='';


                       $id1=$squota.$sprogram.'_admitted';
                       $id2=$squota.$sprogram.'_1';
                       $id3=$squota.$sprogram.'_2';
                       $id4=$squota.$sprogram.'_3';
                       $id5=$squota.$sprogram.'_tot';



                       ${'"'.$squota.$sprogram.'_admitted_tab"'}  ='<table id="'.$id1.'"><thead><tr class="cell-green"><td colspan="3">'.$tname1.'</td></tr><tr><td  class="cell-blue col-md-2">S.No</td><td  class="cell-blue col-md-4">Register No.</td><td   class="cell-blue col-md-6">Name</td></tr></thead><tbody>';
                       ${'"'.$squota.$sprogram.'_1_tab"'}         ='<table id="'.$id2.'"><thead><tr class="cell-green"><td colspan="4">'.$tname2.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
                       ${'"'.$squota.$sprogram.'_2_tab"'}         ='<table id="'.$id3.'"><thead><tr class="cell-green"><td colspan="4">'.$tname3.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
                       ${'"'.$squota.$sprogram.'_3_tab"'}         ='<table id="'.$id4.'"><thead><tr class="cell-green"><td colspan="4">'.$tname4.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
                      ${'"'.$squota.$sprogram.'_tot_tab"'}        ='<table id="'.$id5.'"><thead><tr class="cell-green"><td colspan="4">'.$tname5.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';;

                 }

                  $j=0;
                   $one=$two=$three=array();
                   $studcount=0;


                  $this->db->select('max(b.semester) as sem');
                   $this->db->from('student a');
                  $this->db->join('student_course_registration b','a.register_no=b.register_no');
                  $this->db->join('mapping c','b.registration_id=c.registration_id');
                   $this->db->join('marks d','d.dummyno=c.dummyno');
                   $this->db->where(array('a.program'=>$sprogram,'a.year_of_joining'=>$batch,'a.regulation'=>$regulation,'a.status'=>'active','c.exam_registration_date <='=>$cycle));
                   $sql4=$this->db->get();

               if($sql4->num_rows() >0){
                 $sem=$sql4->row()->sem;

                  if($squota=='all'){
                      $where=array('year_of_joining'=>$batch,'program'=>$sprogram,'regulation'=>$regulation,'status'=>'active');
                    }else{
                        $where=array('year_of_joining'=>$batch,'program'=>$sprogram,'regulation'=>$regulation,'quota'=>$squota,'status'=>'active');
                      }

                    $this->db->select('*');
                    $this->db->where( $where);
                    $this->db->order_by('register_no');
                    $sql5=$this->db->get('student');

                   // $studcount=$sql5->num_rows();
                 // if($squota=='Management_General'){
                   //  echo $this->db->last_query().'</br>';
                   //  }
                    $pt=0;
                    if($sql5->num_rows() >0){
                   foreach($sql5->result() as $row5){

                      $register_no    =trim($row5->register_no);
                      $name           =trim($row5->name);
                      $stud_quota     =trim($row5->quota);
                      $old_regno      =$row5->old_registerno;
                      $this->db->select('*');
                      $this->db->where('old_registerno',$register_no);
                      $sql6=$this->db->get('student');
                       if($sql6->num_rows() ==0){

                       $studcount= $studcount +1;
                       $admitted= $admitted +1;
                       $program_admitted=$program_admitted+1;
                       //${'"'.$sprogram.'_admitted"'}=${'"'.$sprogram.'_admitted"'}+1;

                        $witheld=FALSE;
                        $wh=$this->GM->withheld($register_no,$cycle);
                        if($wh['wh_status'] ==1){
                          $witheld=TRUE;
                         }
                       if($squota=='SWS_7.5' || $squota=='7.5'){


                          ${'"'.$degree.'_seven_half_admitted_array"'}[${'"'.$degree.'_seven_half_admitted_array_sno"'}]['regno']=$register_no;
                          ${'"'.$degree.'_seven_half_admitted_array"'}[${'"'.$degree.'_seven_half_admitted_array_sno"'}++]['name']=$name;


                            ${'"'.'seven_half'.$sprogram.'_admitted"'}.='<tr>
                                                             <td style="text-align:center">'.${'"'.'seven_half'.$sprogram.'_admitted_sno"'}++.'</td>
                                                             <td style="text-align:center">'.$register_no.'</td>
                                                             <td style="text-align:left">'.$name.'</td>
                                                             </tr>';
                       }else{

                         ${'"'.$degree.$squota.'_admitted_array"'}[${'"'.$degree.$squota.'_admitted_array_sno"'}]['regno']=$register_no;
                         ${'"'.$degree.$squota.'_admitted_array"'}[${'"'.$degree.$squota.'_admitted_array_sno"'}++]['name']=$name;

                         ${'"'.$squota.$sprogram.'_admitted"'}.='<tr>
                                                          <td style="text-align:center">'.${'"'.$squota.$sprogram.'_admitted_sno"'}++.'</td>
                                                          <td style="text-align:center">'.$register_no.'</td>
                                                          <td style="text-align:left">'.$name.'</td>
                                                          </tr>';
                         }
                        /* ${'"'.'admitted_'.$sprogram.'"'}[$register_no]='<tr>
                                                          <td style="text-align:center">'.${'"'.'admitted_'.$sprogram.'_sno"'}++.'</td>
                                                          <td style="text-align:center">'.$register_no.'</td>
                                                          <td style="text-align:left">'.$name.'</td>
                                                          </tr>';*/


                        ${'"'.'admitted_'.$sprogram.'"'}[${'"'.'admitted_'.$sprogram.'_sno"'}]['regno']=$register_no;
                        ${'"'.'admitted_'.$sprogram.'"'}[${'"'.'admitted_'.$sprogram.'_sno"'}++]['name']=$name;



                       $stud_arrears='';
                       if($old_regno){
                          $res1=$this->GM->get_arrear_history($register_no,$sem,$cycle);
                         $res2=$this->GM->get_arrear_history($old_regno,$sem,$cycle);

                         $res = array_merge($res1, $res2);
                       }else{
                         $res=$this->GM->get_arrear_history($register_no,$sem,$cycle);
                       }



                               if($res['arrear_count'] >0){
                                 foreach ($res['current_arrears'] as $ra) {
                                  $stud_arrears.=$ra.', ';
                                 }
                                   $stud_arrears=substr($stud_arrears,0,-2);
                                   if($witheld==TRUE){
                                     if($wh['wh_cat']=='WH1'){
                                       $stud_arrears='';
                                     }else{
                                      $stud_arrears=$wh['wh_cat'];
                                     }

                                   }
                                 if($res['arrear_count'] ==1){
                                     $one[]=$register_no;
                                   if($squota=='SWS_7.5' || $squota=='7.5'){
                                     ${'"'.$degree.'_seven_half_1_array"'}[${'"'.$degree.'_seven_half_1_array_sno"'}]['regno']=$register_no;
                                     ${'"'.$degree.'_seven_half_1_array"'}[${'"'.$degree.'_seven_half_1_array_sno"'}]['name']=$name;
                                     ${'"'.$degree.'_seven_half_1_array"'}[${'"'.$degree.'_seven_half_1_array_sno"'}++]['ra']=$stud_arrears;
                                        ${'"'.'seven_half'.$sprogram.'_1"'}.='<tr>
                                                                         <td style="text-align:center">'.${'"'.'seven_half'.$sprogram.'_1_sno"'}++.'</td>
                                                                         <td style="text-align:center">'.$register_no.'</td>
                                                                         <td style="text-align:left">'.$name.'</td>
                                                                         <td style="text-align:left">'.$stud_arrears.'</td>
                                                                         </tr>';
                                   }else{


                                    ${'"'.$degree.$squota.'_1_array"'}[${'"'.$degree.$squota.'_1_array_sno"'}]['regno']=$register_no;
                                    ${'"'.$degree.$squota.'_1_array"'}[${'"'.$degree.$squota.'_1_array_sno"'}]['name']=$name;
                                    ${'"'.$degree.$squota.'_1_array"'}[${'"'.$degree.$squota.'_1_array_sno"'}++]['ra']=$stud_arrears;

                                     ${'"'.$squota.$sprogram.'_1"'}.='<tr>
                                                                      <td style="text-align:center">'.${'"'.$squota.$sprogram.'_1_sno"'}++.'</td>
                                                                      <td style="text-align:center">'.$register_no.'</td>
                                                                      <td style="text-align:left">'.$name.'</td>
                                                                      <td style="text-align:left">'.$stud_arrears.'</td>
                                                                      </tr>';
                                     }

                                  /*   ${'"'.'one_'.$sprogram.'"'}[$register_no]='<tr>
                                                                      <td style="text-align:center">'.${'"'.'one_'.$sprogram.'_sno"'}++.'</td>
                                                                      <td style="text-align:center">'.$register_no.'</td>
                                                                      <td style="text-align:left">'.$name.'</td>
                                                                      <td style="text-align:left">'.$stud_arrears.'</td>
                                                                      </tr>'; */
                                        ${'"'.'one_'.$sprogram.'"'}[${'"'.'one_'.$sprogram.'_sno"'}]['regno']=$register_no;
                                        ${'"'.'one_'.$sprogram.'"'}[${'"'.'one_'.$sprogram.'_sno"'}]['name']=$name;
                                        ${'"'.'one_'.$sprogram.'"'}[${'"'.'one_'.$sprogram.'_sno"'}++]['ra']=$stud_arrears;

                                   }else  if($res['arrear_count'] ==2){
                                      $two[]=$register_no;
                                      if($squota=='SWS_7.5' || $squota=='7.5'){
                                        ${'"'.$degree.'_seven_half_2_array"'}[${'"'.$degree.'_seven_half_2_array_sno"'}]['regno']=$register_no;
                                        ${'"'.$degree.'_seven_half_2_array"'}[${'"'.$degree.'_seven_half_2_array_sno"'}]['name']=$name;
                                        ${'"'.$degree.'_seven_half_2_array"'}[${'"'.$degree.'_seven_half_2_array_sno"'}++]['ra']=$stud_arrears;

                                        ${'"'.'seven_half'.$sprogram.'_2"'}.='<tr>
                                                                         <td style="text-align:center">'.${'"'.'seven_half'.$sprogram.'_2_sno"'}++.'</td>
                                                                         <td style="text-align:center">'.$register_no.'</td>
                                                                         <td style="text-align:left">'.$name.'</td>
                                                                         <td style="text-align:left">'.$stud_arrears.'</td>
                                                                         </tr>';
                                      }else{
                                        ${'"'.$degree.$squota.'_2_array"'}[${'"'.$degree.$squota.'_2_array_sno"'}]['regno']=$register_no;
                                        ${'"'.$degree.$squota.'_2_array"'}[${'"'.$degree.$squota.'_2_array_sno"'}]['name']=$name;
                                        ${'"'.$degree.$squota.'_2_array"'}[${'"'.$degree.$squota.'_2_array_sno"'}++]['ra']=$stud_arrears;

                                        ${'"'.$squota.$sprogram.'_2"'}.='<tr>
                                                                         <td style="text-align:center">'. ${'"'.$squota.$sprogram.'_2_sno"'}++.'</td>
                                                                         <td style="text-align:center">'.$register_no.'</td>
                                                                         <td style="text-align:left">'.$name.'</td>
                                                                         <td style="text-align:left">'.$stud_arrears.'</td>
                                                                         </tr>';
                                        }


                                      /*  ${'"'.'two_'.$sprogram.'"'}[$register_no]='<tr>
                                                                         <td style="text-align:center">'.${'"'.'two_'.$sprogram.'_sno"'}++.'</td>
                                                                         <td style="text-align:center">'.$register_no.'</td>
                                                                         <td style="text-align:left">'.$name.'</td>
                                                                         <td style="text-align:left">'.$stud_arrears.'</td>
                                                                         </tr>';*/
                                         ${'"'.'two_'.$sprogram.'"'}[${'"'.'two_'.$sprogram.'_sno"'}]['regno']=$register_no;
                                         ${'"'.'two_'.$sprogram.'"'}[${'"'.'two_'.$sprogram.'_sno"'}]['name']=$name;
                                         ${'"'.'two_'.$sprogram.'"'}[${'"'.'two_'.$sprogram.'_sno"'}++]['ra']=$stud_arrears;
                                     } else if($res['arrear_count'] >=3){
                                        $three[]=$register_no;
                                          if($squota=='SWS_7.5' || $squota=='7.5'){
                                            ${'"'.$degree.'_seven_half_3_array"'}[${'"'.$degree.'_seven_half_3_array_sno"'}]['regno']=$register_no;
                                            ${'"'.$degree.'_seven_half_3_array"'}[${'"'.$degree.'_seven_half_3_array_sno"'}]['name']=$name;
                                            ${'"'.$degree.'_seven_half_3_array"'}[${'"'.$degree.'_seven_half_3_array_sno"'}++]['ra']=$stud_arrears;

                                            ${'"'.'seven_half'.$sprogram.'_3"'}.='<tr>
                                                                             <td style="text-align:center">'.${'"'.'seven_half'.$sprogram.'_3_sno"'}++.'</td>
                                                                             <td style="text-align:center">'.$register_no.'</td>
                                                                             <td style="text-align:left">'.$name.'</td>
                                                                             <td style="text-align:left">'.$stud_arrears.'</td>
                                                                             </tr>';
                                          }else{
                                            ${'"'.$degree.$squota.'_3_array"'}[${'"'.$degree.$squota.'_3_array_sno"'}]['regno']=$register_no;
                                            ${'"'.$degree.$squota.'_3_array"'}[${'"'.$degree.$squota.'_3_array_sno"'}]['name']=$name;
                                            ${'"'.$degree.$squota.'_3_array"'}[${'"'.$degree.$squota.'_3_array_sno"'}++]['ra']=$stud_arrears;

                                            ${'"'.$squota.$sprogram.'_3"'}.='<tr>
                                                                             <td style="text-align:center">'. ${'"'.$squota.$sprogram.'_3_sno"'}++.'</td>
                                                                             <td style="text-align:center">'.$register_no.'</td>
                                                                             <td style="text-align:left">'.$name.'</td>
                                                                             <td style="text-align:left">'.$stud_arrears.'</td>
                                                                             </tr>';
                                            }



                                              /* ${'"'.'three_'.$sprogram.'"'}[$register_no]='<tr>
                                                                                <td style="text-align:center">'.${'"'.'three_'.$sprogram.'_sno"'}++.'</td>
                                                                                <td style="text-align:center">'.$register_no.'</td>
                                                                                <td style="text-align:left">'.$name.'</td>
                                                                                <td style="text-align:left">'.$stud_arrears.'</td>
                                                                                </tr>';*/
                                              ${'"'.'three_'.$sprogram.'"'}[${'"'.'three_'.$sprogram.'_sno"'}]['regno']=$register_no;
                                              ${'"'.'three_'.$sprogram.'"'}[${'"'.'three_'.$sprogram.'_sno"'}]['name']=$name;
                                              ${'"'.'three_'.$sprogram.'"'}[${'"'.'three_'.$sprogram.'_sno"'}++]['ra']=$stud_arrears;

                                       }

                                       if($squota=='SWS_7.5' || $squota=='7.5'){
                                           ${'"'.$degree.'_seven_half_tot_array"'}[${'"'.$degree.'_seven_half_tot_array_sno"'}]['regno']=$register_no;
                                             ${'"'.$degree.'_seven_half_tot_array"'}[${'"'.$degree.'_seven_half_tot_array_sno"'}]['name']=$name;
                                               ${'"'.$degree.'_seven_half_tot_array"'}[${'"'.$degree.'_seven_half_tot_array_sno"'}++]['ra']=$stud_arrears;
                                         ${'"'.'seven_half'.$sprogram.'_tot"'}.='<tr>
                                                                          <td style="text-align:center">'.${'"'.'seven_half'.$sprogram.'_tot_sno"'}++.'</td>
                                                                          <td style="text-align:center">'.$register_no.'</td>
                                                                          <td style="text-align:left">'.$name.'</td>
                                                                          <td style="text-align:left">'.$stud_arrears.'</td>
                                                                          </tr>';
                                       }else{
                                             ${'"'.$degree.$squota.'_tot_array"'}[${'"'.$degree.$squota.'_tot_array_sno"'}]['regno']=$register_no;
                                               ${'"'.$degree.$squota.'_tot_array"'}[${'"'.$degree.$squota.'_tot_array_sno"'}]['name']=$name;
                                                 ${'"'.$degree.$squota.'_tot_array"'}[${'"'.$degree.$squota.'_tot_array_sno"'}++]['ra']=$stud_arrears;
                                         ${'"'.$squota.$sprogram.'_tot"'}.='<tr>
                                                                          <td style="text-align:center">'. ${'"'.$squota.$sprogram.'_tot_sno"'}++.'</td>
                                                                          <td style="text-align:center">'.$register_no.'</td>
                                                                          <td style="text-align:left">'.$name.'</td>
                                                                          <td style="text-align:left">'.$stud_arrears.'</td>
                                                                          </tr>';
                                         }

                                      /*   ${'"'.'tot_'.$sprogram.'"'}[$register_no]='<tr>
                                                                          <td style="text-align:center">'.${'"'.'tot_'.$sprogram.'_sno"'}++.'</td>
                                                                          <td style="text-align:center">'.$register_no.'</td>
                                                                          <td style="text-align:left">'.$name.'</td>
                                                                          <td style="text-align:left">'.$stud_arrears.'</td>
                                                                          </tr>';*/
                                      ${'"'.'tot_'.$sprogram.'"'}[${'"'.'tot_'.$sprogram.'_sno"'}]['regno']=$register_no;
                                      ${'"'.'tot_'.$sprogram.'"'}[${'"'.'tot_'.$sprogram.'_sno"'}]['name']=$name;
                                      ${'"'.'tot_'.$sprogram.'"'}[${'"'.'tot_'.$sprogram.'_sno"'}++]['ra']=$stud_arrears;
                                 }


                          }
                      }

                      if($squota=='SWS_7.5' || $squota=='7.5'){

                        ${'"'.'seven_half'.$sprogram.'_admitted_tab"'}.=${'"'.'seven_half'.$sprogram.'_admitted"'}.'</tbody></table>';
                        $tabid1='seven_half'.$sprogram.'_admitted_tab';
                        $tabname1=${'"'.'seven_half'.$sprogram.'_admitted_tab"'};
                        $this->session->unset_userdata($tabid1);
                        $this->session->set_userdata($tabid1,$tabname1);

                        ${'"'.'seven_half'.$sprogram.'_1_tab"'}.=${'"'.'seven_half'.$sprogram.'_1"'}.'</tbody></table>';
                        $tabid2='seven_half'.$sprogram.'_1_tab';
                        $tabname2=${'"'.'seven_half'.$sprogram.'_1_tab"'};
                        $this->session->unset_userdata($tabid2);
                        $this->session->set_userdata($tabid2,$tabname2);

                        ${'"'.'seven_half'.$sprogram.'_2_tab"'}.=${'"'.'seven_half'.$sprogram.'_2"'}.'</tbody></table>';
                        $tabid3='seven_half'.$sprogram.'_2_tab';
                        $tabname3=${'"'.'seven_half'.$sprogram.'_2_tab"'};
                        $this->session->unset_userdata($tabid3);
                        $this->session->set_userdata($tabid3,$tabname3);


                        ${'"'.'seven_half'.$sprogram.'_3_tab"'}.=${'"'.'seven_half'.$sprogram.'_3"'}.'</tbody></table>';
                        $tabid4='seven_half'.$sprogram.'_3_tab';
                        $tabname4=${'"'.'seven_half'.$sprogram.'_3_tab"'};
                        $this->session->unset_userdata($tabid4);
                        $this->session->set_userdata($tabid4,$tabname4);



                        ${'"'.'seven_half'.$sprogram.'_tot_tab"'}.=${'"'.'seven_half'.$sprogram.'_tot"'}.'</tbody></table>';
                        $tabid5='seven_half'.$sprogram.'_tot_tab';
                        $tabname5=${'"'.'seven_half'.$sprogram.'_tot_tab"'};
                        $this->session->unset_userdata($tabid5);
                        $this->session->set_userdata($tabid5,$tabname5);

                      }else{

                        ${'"'.$squota.$sprogram.'_admitted_tab"'}.=${'"'.$squota.$sprogram.'_admitted"'}.'</tbody></table>';
                        $tabid1=$squota.$sprogram.'_admitted_tab';
                        $tabname1=${'"'.$squota.$sprogram.'_admitted_tab"'};
                        $this->session->unset_userdata($tabid1);
                         $this->session->set_userdata($tabid1,$tabname1);

                         ${'"'.$squota.$sprogram.'_1_tab"'}.=${'"'.$squota.$sprogram.'_1"'}.'</tbody></table>';
                         $tabid2=$squota.$sprogram.'_1_tab';
                         $tabname2=${'"'.$squota.$sprogram.'_1_tab"'};
                         $this->session->unset_userdata($tabid2);
                          $this->session->set_userdata($tabid2,$tabname2);

                          ${'"'.$squota.$sprogram.'_2_tab"'}.=${'"'.$squota.$sprogram.'_2"'}.'</tbody></table>';
                          $tabid3=$squota.$sprogram.'_2_tab';
                          $tabname3=${'"'.$squota.$sprogram.'_2_tab"'};
                          $this->session->unset_userdata($tabid3);
                           $this->session->set_userdata($tabid3,$tabname3);

                           ${'"'.$squota.$sprogram.'_3_tab"'}.=${'"'.$squota.$sprogram.'_3"'}.'</tbody></table>';
                           $tabid4=$squota.$sprogram.'_3_tab';
                           $tabname4=${'"'.$squota.$sprogram.'_3_tab"'};
                           $this->session->unset_userdata($tabid4);
                            $this->session->set_userdata($tabid4,$tabname4);


                        ${'"'.$squota.$sprogram.'_tot_tab"'}.=${'"'.$squota.$sprogram.'_tot"'}.'</tbody></table>';
                        $tabid5=$squota.$sprogram.'_tot_tab';
                        $tabname5=${'"'.$squota.$sprogram.'_tot_tab"'};
                        $this->session->unset_userdata($tabid5);
                         $this->session->set_userdata($tabid5,$tabname5);
                        }


                         $pt=count($one)+count($two)+count($three);

                         $program_one_ra=$program_one_ra+count($one);
                         $program_two_ra=$program_two_ra+count($two);
                         $program_three_ra=$program_three_ra+count($three);

                         $program_over_all_ra_students=$program_over_all_ra_students+$pt;
                         if($pt >0){
                           $percentage= '<span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list" style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid5.'">'.$pt.'</span>'.' ('.round(($pt/$studcount)*100).'%)';
                       }else{
                           $percentage=0;
                           }

                    }



             }

              if($studcount >0){
                $table[$i][$j++]=$sno++;
                 $table[$i][$j++]=$br;
                 $table[$i][$j++]=$batch;
                 $table[$i][$j++]=$squota;
                 $table[$i][$j++]='<span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid1.'">'.$studcount.'</span>';
            if(count($one) >0){
                 $table[$i][$j++]='<span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list" style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid2.'">'.count($one).'</span>'.' ('.round((count($one)/$studcount)*100,2).'%)';
               }else{
                 $table[$i][$j++]=count($one);
                 }
                 if(count($two) >0){
                   $table[$i][$j++]='<span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list" style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid3.'">'.count($two).'</span>'.' ('.round((count($two)/$studcount)*100,2).'%)';
                 }else{
                   $table[$i][$j++]=count($two);
                   }

               if(count($three) >0){
                   $table[$i][$j++]='<span  class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list" style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid4.'">'.count($three).'</span>'.' ('.round((count($three)/$studcount)*100,2).'%)';
                 }else{
                     $table[$i][$j++]=count($three);
                  }
                   $table[$i++][$j]=$percentage;
               }
             if($squota=='SWS_7.5' || $squota=='7.5'){
               $seven_half=$seven_half+$studcount;
               $seven_half_1=$seven_half_1+count($one);
               $seven_half_2=$seven_half_2+count($two);
               $seven_half_3=$seven_half_3+count($three);
               } else{
                     ${'"'.$squota.'"'}=${'"'.$squota.'"'}+$studcount;
                      ${'"'.$squota.'_1"'}=${'"'.$squota.'_1"'}+count($one);
                       ${'"'.$squota.'_2"'}=${'"'.$squota.'_2"'}+count($two);
                        ${'"'.$squota.'_3"'}=${'"'.$squota.'_3"'}+count($three);
                     }

         } //quota loop end

         //array_multisort(array_column(${'"'.'admitted_'.$sprogram.'"'}, "regno"),SORT_ASC,${'"'.'admitted_'.$sprogram.'"'});
         array_multisort(${'"'.'admitted_'.$sprogram.'"'},SORT_ASC,${'"'.'admitted_'.$sprogram.'"'});
         $mno=1;
         foreach (${'"'.'admitted_'.$sprogram.'"'} as $key => $value) {
          ${'"'.'admitted_tab_'.$sprogram.'"'}  .='<tr>
                                              <td style="text-align:center">'.$mno++.'</td>
                                              <td style="text-align:center">'.$value['regno'].'</td>
                                              <td style="text-align:left">'.$value['name'].'</td>
                                              </tr>';
         }
         ${'"'.'admitted_tab_'.$sprogram.'"'}  .= '</tbody></table>';
         $tabid11='admitted_tab_'.$sprogram;
         $tabname11=${'"'.'admitted_tab_'.$sprogram.'"'};
         $this->session->unset_userdata($tabid11);
          $this->session->set_userdata($tabid11,$tabname11);

           //array_multisort(array_column(${'"'.'one_'.$sprogram.'"'}, "regno"),SORT_ASC,${'"'.'one_'.$sprogram.'"'});
           array_multisort(${'"'.'one_'.$sprogram.'"'},SORT_ASC,${'"'.'one_'.$sprogram.'"'});
          $mno=1;
          foreach (${'"'.'one_'.$sprogram.'"'} as $key => $value) {
           ${'"'.'one_tab_'.$sprogram.'"'}  .='<tr>
                                               <td style="text-align:center">'.$mno++.'</td>
                                               <td style="text-align:center">'.$value['regno'].'</td>
                                               <td style="text-align:left">'.$value['name'].'</td>
                                               <td style="text-align:left">'.$value['ra'].'</td>
                                               </tr>';
          }
         ${'"'.'one_tab_'.$sprogram.'"'}       .='</tbody></table>';
         $tabid22='one_tab_'.$sprogram;
         $tabname22=${'"'.'one_tab_'.$sprogram.'"'};
         $this->session->unset_userdata($tabid22);
         $this->session->set_userdata($tabid22,$tabname22);

          //array_multisort(array_column(${'"'.'two_'.$sprogram.'"'}, "regno"),SORT_ASC,${'"'.'two_'.$sprogram.'"'});
          array_multisort(${'"'.'two_'.$sprogram.'"'},SORT_ASC,${'"'.'two_'.$sprogram.'"'});
         $mno=1;
         foreach (${'"'.'two_'.$sprogram.'"'} as $key => $value) {
          ${'"'.'two_tab_'.$sprogram.'"'}  .='<tr>
                                              <td style="text-align:center">'.$mno++.'</td>
                                              <td style="text-align:center">'.$value['regno'].'</td>
                                              <td style="text-align:left">'.$value['name'].'</td>
                                              <td style="text-align:left">'.$value['ra'].'</td>
                                              </tr>';
         }
         ${'"'.'two_tab_'.$sprogram.'"'}       .='</tbody></table>';
         $tabid33='two_tab_'.$sprogram;
         $tabname33=${'"'.'two_tab_'.$sprogram.'"'};
         $this->session->unset_userdata($tabid33);
         $this->session->set_userdata($tabid33,$tabname33);

           //array_multisort(array_column(${'"'.'three_'.$sprogram.'"'}, "regno"),SORT_ASC,${'"'.'three_'.$sprogram.'"'});
           array_multisort(${'"'.'three_'.$sprogram.'"'},SORT_ASC,${'"'.'three_'.$sprogram.'"'});
         $mno=1;
         foreach (${'"'.'three_'.$sprogram.'"'} as $key => $value) {
          ${'"'.'three_tab_'.$sprogram.'"'}  .='<tr>
                                              <td style="text-align:center">'.$mno++.'</td>
                                              <td style="text-align:center">'.$value['regno'].'</td>
                                              <td style="text-align:left">'.$value['name'].'</td>
                                              <td style="text-align:left">'.$value['ra'].'</td>
                                              </tr>';
         }
         ${'"'.'three_tab_'.$sprogram.'"'}     .='</tbody></table>';
         $tabid44='three_tab_'.$sprogram;
         $tabname44=${'"'.'three_tab_'.$sprogram.'"'};
         $this->session->unset_userdata($tabid44);
         $this->session->set_userdata($tabid44,$tabname44);
        //  array_multisort(array_column(${'"'.'tot_'.$sprogram.'"'}, "regno"),SORT_ASC,${'"'.'tot_'.$sprogram.'"'});
          array_multisort(${'"'.'tot_'.$sprogram.'"'},SORT_ASC,${'"'.'tot_'.$sprogram.'"'});
         $mno=1;
         foreach (${'"'.'tot_'.$sprogram.'"'} as $key => $value) {
          ${'"'.'tot_tab_'.$sprogram.'"'}  .='<tr>
                                              <td style="text-align:center">'.$mno++.'</td>
                                              <td style="text-align:center">'.$value['regno'].'</td>
                                              <td style="text-align:left">'.$value['name'].'</td>
                                              <td style="text-align:left">'.$value['ra'].'</td>
                                              </tr>';
         }
         ${'"'.'tot_tab_'.$sprogram.'"'}       .='</tbody></table>';
         $tabid55='tot_tab_'.$sprogram;
         $tabname55=${'"'.'tot_tab_'.$sprogram.'"'};
         $this->session->unset_userdata($tabid55);
         $this->session->set_userdata($tabid55,$tabname55);
         if($program_admitted >0){
           $program_over_all_ra_percentage=' ('.round(($program_over_all_ra_students)/$program_admitted *100).'%)';
         }else{
           $program_over_all_ra_percentage=0;
         }


         $tab2.='<tr>';
         $tab2.='<td  class="text-center">'.$pno++.'</td>';
         $tab2.='<td  class="text-center">'.$br.'</td>';
         $tab2.='<td  class="text-center">'.$batch.'</td>';
         $tab2.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid11.'">'.$program_admitted.'</span></td>';
         if($program_one_ra >0){
         $tab2.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid22.'">'.$program_one_ra.'</span>'.' ('.round(($program_one_ra)/$program_admitted *100,2).'%)'.'</td>';
         }else{
           $tab2.='<td  class="text-center">'.$program_one_ra.'</td>';

           }
           if($program_two_ra >0){
           $tab2.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid33.'">'.$program_two_ra.'</span>'.' ('.round(($program_two_ra)/$program_admitted *100,2).'%)'.'</td>';
           }else{
             $tab2.='<td  class="text-center">'.$program_two_ra.'</td>';

             }
             if($program_three_ra >0){
             $tab2.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid44.'">'.$program_three_ra.'</span>'.' ('.round(($program_three_ra)/$program_admitted *100,2).'%)'.'</td>';
             }else{
               $tab2.='<td  class="text-center">'.$program_three_ra.'</td>';

               }
               if($program_over_all_ra_students >0){
               $tab2.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid55.'">'.$program_over_all_ra_students.'</span>'.$program_over_all_ra_percentage.'</td>';
               }else{
                 $tab2.='<td  class="text-center">'.$program_over_all_ra_students.'</td>';

                 }


         $tab2.='</tr>';

       } //program loop end

   $n=1;
   $one_ra=$two_ra=$three_ra=$over_all_students=0;
   foreach ($quota as $squota) {
     $tabid1=$tabid2=$tabid3=$tabid4=$tabid5=NULL;
     $tabname1=$tabname2=$tabname3=$tabname4=$tabname5=NULL;
     $tot=$data1=$data2=$data3=0;

     if($squota=='SWS_7.5' || $squota=='7.5'){
       $ssquota='SWS_7_5';
       $tot=$seven_half;
       $data1=$seven_half_1;
       $data2=$seven_half_2;
       $data3=$seven_half_3;

       ${'"'.$degree.'_seven_half_admitted_sno"'}=1;
       ${'"'.$degree.'_seven_half_1_sno"'}=1;
       ${'"'.$degree.'_seven_half_2_sno"'}=1;
       ${'"'.$degree.'_seven_half_3_sno"'}=1;
       ${'"'.$degree.'_seven_half_tot_sno"'}=1;

       ${'"'.$degree.'_seven_half_admitted"'}='';
       ${'"'.$degree.'_seven_half_1"'}='';
       ${'"'.$degree.'_seven_half_2"'}='';
       ${'"'.$degree.'_seven_half_3"'}='';
       ${'"'.$degree.'_seven_half_tot"'}='';

       $id1=$degree.'seven_half_admitted';
       $id2=$degree.'seven_half_1';
       $id3=$degree.'seven_half_2';
       $id4=$degree.'seven_half_3';
       $id5=$degree.'seven_half_tot';



       $tname1=  $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' Name List';
       $tname2= $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' in One Arrear';
       $tname3=  $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' in Two Arrears';
       $tname4=  $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' in more than Two Arrears';
       $tname5=  $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $ssquota)).' Total Arrear Students List';


      ${'"'.$degree.'_seven_half_admitted_tab"'}  ='<table id="'.$id1.'"><thead><tr class="cell-green"><td colspan="3">'.$tname1.'</td></tr><tr><td  class="cell-blue col-md-2">S.No</td><td  class="cell-blue col-md-4">Register No.</td><td   class="cell-blue col-md-6">Name</td></tr></thead><tbody>';
      ${'"'.$degree.'_seven_half_1_tab"'}         ='<table id="'.$id2.'"><thead><tr class="cell-green"><td colspan="4">'.$tname2.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
      ${'"'.$degree.'_seven_half_2_tab"'}         ='<table id="'.$id3.'"><thead><tr class="cell-green"><td colspan="4">'.$tname3.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
      ${'"'.$degree.'_seven_half_3_tab"'}         ='<table id="'.$id4.'"><thead><tr class="cell-green"><td colspan="4">'.$tname4.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
     ${'"'.$degree.'_seven_half_tot_tab"'}        ='<table id="'.$id5.'"><thead><tr class="cell-green"><td colspan="4">'.$tname5.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';;

       } else{
             $tot=${'"'.$squota.'"'};
              $data1=${'"'.$squota.'_1"'};
               $data2=${'"'.$squota.'_2"'};
               $data3= ${'"'.$squota.'_3"'};

               ${'"'.$degree.$squota.'_admitted_sno"'}=1;
               ${'"'.$degree.$squota.'_1_sno"'}=1;
               ${'"'.$degree.$squota.'_2_sno"'}=1;
               ${'"'.$degree.$squota.'_3_sno"'}=1;
               ${'"'.$degree.$squota.'_tot_sno"'}=1;

               ${'"'.$degree.$squota.'_admitted"'}='';
              ${'"'.$degree.$squota.'_1"'}='';
               ${'"'.$degree.$squota.'_2"'}='';
              ${'"'.$degree.$squota.'_3"'}='';
               ${'"'.$degree.$squota.'_tot"'}='';

               $id1=$degree.$squota.'_admitted';
               $id2=$degree.$squota.'_1';
               $id3=$degree.$squota.'_2';
               $id4=$degree.$squota.'_3';
               $id5=$degree.$squota.'_tot';

               $tname1=   $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $squota)).' Name List';
               $tname2=   $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $squota)).' in One Arrear';
               $tname3=   $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $squota)).' in Two Arrears';
               $tname4=   $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $squota)).' in more than Two Arrears';
               $tname5=   $degree.' Batch: '.$batch.' '.ucwords(str_replace('_', ' ', $squota)).' Total Arrear Students List';

               ${'"'.$degree.$squota.'_admitted_tab"'}  ='<table id="'.$id1.'"><thead><tr class="cell-green"><td colspan="3">'.$tname1.'</td></tr><tr><td  class="cell-blue col-md-2">S.No</td><td  class="cell-blue col-md-4">Register No.</td><td   class="cell-blue col-md-6">Name</td></tr></thead><tbody>';
               ${'"'.$degree.$squota.'_1_tab"'}         ='<table id="'.$id2.'"><thead><tr class="cell-green"><td colspan="4">'.$tname2.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
               ${'"'.$degree.$squota.'_2_tab"'}         ='<table id="'.$id3.'"><thead><tr class="cell-green"><td colspan="4">'.$tname3.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
               ${'"'.$degree.$squota.'_3_tab"'}         ='<table id="'.$id4.'"><thead><tr class="cell-green"><td colspan="4">'.$tname4.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';
              ${'"'.$degree.$squota.'_tot_tab"'}        ='<table id="'.$id5.'"><thead><tr class="cell-green"><td colspan="4">'.$tname5.'</td></tr><tr><td  class="cell-blue col-md-1">S.No</td><td  class="cell-blue col-md-3">Register No.</td><td   class="cell-blue col-md-3">Name</td><td   class="cell-blue col-md-5">Subjects</td></tr></thead><tbody>';;

             }
             $total_ra=$data1+$data2+$data3;

               $one_ra=$one_ra+$data1;
               $two_ra=$two_ra+$data2;
               $three_ra=$three_ra+$data3;
               $over_all_students=$over_all_students+$tot;



               if($squota=='SWS_7.5' || $squota=='7.5'){
                 foreach (${'"'.$degree.'_seven_half_admitted_array"'} as $key => $value) {

                   ${'"'.$degree.'_seven_half_admitted"'}.='<tr>
                                                    <td style="text-align:center">'.${'"'.$degree.'_seven_half_admitted_sno"'}++.'</td>
                                                    <td style="text-align:center">'. $value['regno'].'</td>
                                                    <td style="text-align:left">'.$value['name'].'</td>
                                                    </tr>';
                 }

                 ${'"'.$degree.'_seven_half_admitted_tab"'}.=${'"'.$degree.'_seven_half_admitted"'}.'</tbody></table>';
                 $tabid1=$degree.'_seven_half_admitted_tab';
                 $tabname1=${'"'.$degree.'_seven_half_admitted_tab"'};
                 $this->session->unset_userdata($tabid1);
                 $this->session->set_userdata($tabid1,$tabname1);

                 foreach (${'"'.$degree.'_seven_half_1_array"'} as $key => $value) {
                   ${'"'.$degree.'_seven_half_1"'}.='<tr>
                                                    <td style="text-align:center">'.${'"'.$degree.'_seven_half_1_sno"'}++.'</td>
                                                    <td style="text-align:center">'. $value['regno'].'</td>
                                                    <td style="text-align:left">'.$value['name'].'</td>
                                                    <td style="text-align:left">'.$value['ra'].'</td>
                                                    </tr>';

                 }
                 ${'"'.$degree.'_seven_half_1_tab"'}.=${'"'.$degree.'_seven_half_1"'}.'</tbody></table>';
                 $tabid2=$degree.'_seven_half_1_tab';
                 $tabname2=${'"'.$degree.'_seven_half_1_tab"'};
                 $this->session->unset_userdata($tabid2);
                 $this->session->set_userdata($tabid2,$tabname2);

                 foreach (${'"'.$degree.'_seven_half_2_array"'} as $key => $value) {
                   ${'"'.$degree.'_seven_half_2"'}.='<tr>
                                                    <td style="text-align:center">'.${'"'.$degree.'_seven_half_2_sno"'}++.'</td>
                                                    <td style="text-align:center">'. $value['regno'].'</td>
                                                    <td style="text-align:left">'.$value['name'].'</td>
                                                    <td style="text-align:left">'.$value['ra'].'</td>
                                                    </tr>';

                 }
                 ${'"'.$degree.'_seven_half_2_tab"'}.=${'"'.$degree.'_seven_half_2"'}.'</tbody></table>';
                 $tabid3=$degree.'_seven_half_2_tab';
                 $tabname3=${'"'.$degree.'_seven_half_2_tab"'};
                 $this->session->unset_userdata($tabid3);
                 $this->session->set_userdata($tabid3,$tabname3);


                 foreach (${'"'.$degree.'_seven_half_3_array"'} as $key => $value) {
                   ${'"'.$degree.'_seven_half_3"'}.='<tr>
                                                    <td style="text-align:center">'.${'"'.$degree.'_seven_half_3_sno"'}++.'</td>
                                                    <td style="text-align:center">'. $value['regno'].'</td>
                                                    <td style="text-align:left">'.$value['name'].'</td>
                                                    <td style="text-align:left">'.$value['ra'].'</td>
                                                    </tr>';

                 }
                 ${'"'.$degree.'_seven_half_3_tab"'}.=${'"'.$degree.'_seven_half_3"'}.'</tbody></table>';
                 $tabid4=$degree.'_seven_half_3_tab';
                 $tabname4=${'"'.$degree.'_seven_half_3_tab"'};
                 $this->session->unset_userdata($tabid4);
                 $this->session->set_userdata($tabid4,$tabname4);


                 foreach (${'"'.$degree.'_seven_half_tot_array"'} as $key => $value) {
                   ${'"'.$degree.'_seven_half_tot"'}.='<tr>
                                                    <td style="text-align:center">'.${'"'.$degree.'_seven_half_tot_sno"'}++.'</td>
                                                    <td style="text-align:center">'. $value['regno'].'</td>
                                                    <td style="text-align:left">'.$value['name'].'</td>
                                                    <td style="text-align:left">'.$value['ra'].'</td>
                                                    </tr>';

                 }
                 ${'"'.$degree.'_seven_half_tot_tab"'}.=${'"'.$degree.'_seven_half_tot"'}.'</tbody></table>';
                 $tabid5=$degree.'_seven_half_tot_tab';
                 $tabname5=${'"'.$degree.'_seven_half_tot_tab"'};
                 $this->session->unset_userdata($tabid5);
                 $this->session->set_userdata($tabid5,$tabname5);

               }else{

                 foreach (${'"'.$degree.$squota.'_admitted_array"'} as $key => $value) {
                   ${'"'.$degree.$squota.'_admitted"'}.='<tr>
                                                    <td style="text-align:center">'.${'"'.$degree.$squota.'_admitted_sno"'}++.'</td>
                                                    <td style="text-align:center">'. $value['regno'].'</td>
                                                    <td style="text-align:left">'.$value['name'].'</td>
                                                    </tr>';
                 }

                 ${'"'.$degree.$squota.'_admitted_tab"'}.=${'"'.$degree.$squota.'_admitted"'}.'</tbody></table>';
                 $tabid1=$degree.$squota.'_admitted_tab';
                 $tabname1=${'"'.$degree.$squota.'_admitted_tab"'};
                 $this->session->unset_userdata($tabid1);
                  $this->session->set_userdata($tabid1,$tabname1);

                  foreach (${'"'.$degree.$squota.'_1_array"'} as $key => $value) {
                    ${'"'.$degree.$squota.'_1"'}.='<tr>
                                                     <td style="text-align:center">'.${'"'.$degree.$squota.'_1_sno"'}++.'</td>
                                                     <td style="text-align:center">'. $value['regno'].'</td>
                                                     <td style="text-align:left">'.$value['name'].'</td>
                                                     <td style="text-align:left">'.$value['ra'].'</td>
                                                     </tr>';
                  }

                  ${'"'.$degree.$squota.'_1_tab"'}.=${'"'.$degree.$squota.'_1"'}.'</tbody></table>';
                  $tabid2=$degree.$squota.'_1_tab';
                  $tabname2=${'"'.$degree.$squota.'_1_tab"'};
                  $this->session->unset_userdata($tabid2);
                   $this->session->set_userdata($tabid2,$tabname2);

                   foreach (${'"'.$degree.$squota.'_2_array"'} as $key => $value) {
                     ${'"'.$degree.$squota.'_2"'}.='<tr>
                                                      <td style="text-align:center">'.${'"'.$degree.$squota.'_2_sno"'}++.'</td>
                                                      <td style="text-align:center">'. $value['regno'].'</td>
                                                      <td style="text-align:left">'.$value['name'].'</td>
                                                      <td style="text-align:left">'.$value['ra'].'</td>
                                                      </tr>';
                   }

                   ${'"'.$degree.$squota.'_2_tab"'}.=${'"'.$degree.$squota.'_2"'}.'</tbody></table>';
                   $tabid3=$degree.$squota.'_2_tab';
                   $tabname3=${'"'.$degree.$squota.'_2_tab"'};
                   $this->session->unset_userdata($tabid3);
                    $this->session->set_userdata($tabid3,$tabname3);

                    foreach (${'"'.$degree.$squota.'_3_array"'} as $key => $value) {
                      ${'"'.$degree.$squota.'_3"'}.='<tr>
                                                       <td style="text-align:center">'.${'"'.$degree.$squota.'_3_sno"'}++.'</td>
                                                       <td style="text-align:center">'. $value['regno'].'</td>
                                                       <td style="text-align:left">'.$value['name'].'</td>
                                                       <td style="text-align:left">'.$value['ra'].'</td>
                                                       </tr>';
                    }

                    ${'"'.$degree.$squota.'_3_tab"'}.=${'"'.$degree.$squota.'_3"'}.'</tbody></table>';
                    $tabid4=$degree.$squota.'_3_tab';
                    $tabname4=${'"'.$degree.$squota.'_3_tab"'};
                    $this->session->unset_userdata($tabid4);
                     $this->session->set_userdata($tabid4,$tabname4);

                     foreach (${'"'.$degree.$squota.'_tot_array"'} as $key => $value) {
                       ${'"'.$degree.$squota.'_tot"'}.='<tr>
                                                        <td style="text-align:center">'.${'"'.$degree.$squota.'_tot_sno"'}++.'</td>
                                                        <td style="text-align:center">'. $value['regno'].'</td>
                                                        <td style="text-align:left">'.$value['name'].'</td>
                                                        <td style="text-align:left">'.$value['ra'].'</td>
                                                        </tr>';
                     }


                 ${'"'.$degree.$squota.'_tot_tab"'}.=${'"'.$degree.$squota.'_tot"'}.'</tbody></table>';
                 $tabid5=$degree.$squota.'_tot_tab';
                 $tabname5=${'"'.$degree.$squota.'_tot_tab"'};
                 $this->session->unset_userdata($tabid5);
                  $this->session->set_userdata($tabid5,$tabname5);
                 }


             if($tot >0){
             $tab.='<tr>';
             $tab.='<td  class="text-center">'.$n++.'</td>';
             $tab.='<td  class="text-center">'.$deg.'</td>';
             $tab.='<td  class="text-center">'.$batch.'</td>';
             $tab.='<td  class="text-left">'.$squota.'</td>';

               $tab.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid1.'">'.$tot.'</span></td>';


               if($data1 >0){
               $tab.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid2.'">'.$data1.'</span>'.' ('.round(($data1/$tot)*100,2).'%'.')'.'</td>';
               }else{
               $tab.='<td  class="text-center">'.$data1.'</td>';

                 }
                 if($data2 >0){
                 $tab.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid3.'">'.$data2.'</span>'.' ('.round(($data2/$tot)*100,2).'%'.')'.'</td>';
                 }else{
                 $tab.='<td  class="text-center">'.$data2.'</td>';

                   }

                   if($data3 >0){
                   $tab.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid4.'">'.$data3.'</span>'.' ('.round(($data3/$tot)*100,2).'%'.')'.'</td>';
                   }else{
                   $tab.='<td  class="text-center">'.$data3.'</td>';

                     }

                       if($total_ra >0){
                       $tab.='<td  class="text-center"><span class="action" data-toggle="tooltip" data-placement="left" title="Click here to view student list"  style="color:blue;cursor:pointer;font-size: large" data-tab="'.$tabid5.'">'.$total_ra.'</span>'.' ('.round($total_ra/$tot*100).'%)'.'</td>';
                       }else{
                       $tab.='<td  class="text-center">'.$total_ra.'</td>';

                         }


                 $tab.='</tr>';


                 if($squota=='SWS_7.5' || $squota=='7.5'){



                 }else{
                   ${'"'.$degree.$squota.'_admitted"'}.='<tr>
                                                    <td style="text-align:center">'.${'"'.$degree.$squota.'_admitted_sno"'}++.'</td>
                                                    <td style="text-align:center">'.$register_no.'</td>
                                                    <td style="text-align:left">'.$name.'</td>
                                                    </tr>';
                   }
             }




     }


     $over_all_ra_per=$one_ra+$two_ra+$three_ra.'('.round(($one_ra+$two_ra+$three_ra)/$over_all_students *100).'%)';
     $tab.='</tbody><tfoot>';
     $tab.='<tr class="cell-3">';
     $tab.='<td  class="text-right" style="font-weight:bold" colspan="4">Total</td>';
    $tab.='<td  class="text-center" style="font-weight:bold">'.$over_all_students.'</td>';
     $tab.='<td  class="text-center" style="font-weight:bold">'.$one_ra.'</td>';
     $tab.='<td  class="text-center" style="font-weight:bold">'.$two_ra.'</td>';
     $tab.='<td  class="text-center" style="font-weight:bold">'.$three_ra.'</td>';
     $tab.='<td  class="text-center" style="font-weight:bold">'.$over_all_ra_per.'</td>';
     $tab.='</tr></tfoot></table>';

     $tab2.='</tbody><tfoot>';
     $tab2.='<tr class="cell-3">';
     $tab2.='<td  class="text-right" style="font-weight:bold" colspan="3">Total</td>';
     $tab2.='<td  class="text-center" style="font-weight:bold">'.$over_all_students.'</td>';
     $tab2.='<td  class="text-center" style="font-weight:bold">'.$one_ra.'</td>';
     $tab2.='<td  class="text-center" style="font-weight:bold">'.$two_ra.'</td>';
     $tab2.='<td  class="text-center" style="font-weight:bold">'.$three_ra.'</td>';
     $tab2.='<td  class="text-center" style="font-weight:bold">'.$over_all_ra_per.'</td>';
     $tab2.='</tr></tfoot></table>';

     $j=0;
    $table[$i][$j++]=$sno++;
      $table[$i][$j++]='';
      $table[$i][$j++]='';
      $table[$i][$j++]='Total';
      $table[$i][$j++]=$over_all_students;
      $table[$i][$j++]=$one_ra;
      $table[$i][$j++]=$two_ra;
      $table[$i][$j++]=$three_ra;
      $table[$i++][$j]=$over_all_ra_per;

     $squota='';
     if(count($quota) <=3){
       foreach ($quota as $s) {
       $squota.=$s.', ';
       }
       $squota=substr($squota,0,-2);
     }else{
        $squota='';
     }


      return array('result'=>true,'msg'=>$table,'deg'=>$deg,'session'=>$session,'quota'=> $squota,'batch'=>$batch,'tab1'=>$tab,'tab2'=>$tab2);


  }
  public function academic_performance_quota_wise($cycle,$regulation,$branch,$batch,$section,$quota){
    $table = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive"  cellspacing="0"  border="1" width="100%" id="slist">';


     $br=$this->GM->get_branch_info($branch);
     $program=$branch;

     $this->db->select('duration_in_yrs,degree,program_name,credits_reqd_regular,credits_reqd_lateral');
     $this->db->where(array("program_id"=> $branch,'regulation'=>$regulation));
     $sql=$this->db->get('program');
     $srow=$sql->row();
     if($sql->num_rows()==0){
       return array('result'=>false,'tab'=>'');
       exit();
       }
    $program=$branch;
    $month=date("m",strtotime($cycle));
    $year=date("Y",strtotime($cycle));

           if($program==1000 || $program==1111){
               return array('result'=>false,'tab'=>'');
               exit();
            }else{

                  $sbatch=substr($batch, 2);
                  $ccode=3122;
                  if ($regulation>=2021) {

                    $regno=$ccode.$sbatch.$program;

                  } else {
                      if ($batch==2021) {
                          $regno=$ccode.$sbatch.$program;
                      } else {
                          $regno=$sbatch.$program;
                      }
                  }

                 if ($section==NULL || $section=='' || $section=='all') {

                   $this->db->select('max(b.semester) as sem');
                    $this->db->from('student a');
                   $this->db->join('student_course_registration b','a.register_no=b.register_no');
                   $this->db->join('mapping c','b.registration_id=c.registration_id');
                    $this->db->join('marks d','d.dummyno=c.dummyno');
                    $this->db->where(array('a.program'=>$program,'a.year_of_joining'=>$batch,'a.regulation'=>$regulation,'a.status'=>'active','c.exam_registration_date <='=>$cycle));
                    $query=$this->db->get();
                  } else {
                      if($section=='all'){
                        $this->db->select('max(b.semester) as sem');
                         $this->db->from('student a');
                        $this->db->join('student_course_registration b','a.register_no=b.register_no');
                        $this->db->join('mapping c','b.registration_id=c.registration_id');
                         $this->db->join('marks d','d.dummyno=c.dummyno');
                         $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
                          $this->db->where(array('a.status'=>'active','a.regulation'=>$regulation,'c.exam_registration_date <='=>$cycle));
                         $query=$this->db->get();
                     }else{
                        $this->db->select('max(b.semester) as sem');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b','a.register_no=b.register_no');
                        $this->db->join('mapping c','b.registration_id=c.registration_id');
                        $this->db->join('marks d','d.dummyno=c.dummyno');
                        $this->db->where(array('a.program'=>$program,'a.year_of_joining'=>$batch,'a.regulation'=>$regulation,'a.section'=>$section,'a.status'=>'active','c.exam_registration_date <='=>$cycle));
                        $query=$this->db->get();
                        }
                  }



                if($query->num_rows() >0){
                  $sem=$query->row()->sem;

               $thead='
                 <tr id="myhead" style="text-align:center !important">
                 <td   width="5%" class="cell-29">S.No.</td>
                   <td  width="10%"  class="cell-29">Register No.</td>
                 <td  width="15%" class="cell-29">Name</td>
                   <td  width="10%" class="cell-29">No. of Standing Arrears</td>
                   <td  width="25%" class="cell-29">Standing Arrear Subjects</td>
                   <td  width="10%" class="cell-29">No. of History of Arrears</td>
                   <td  width="35%" class="cell-29">Arrear Subjects (Cycle of Passing)</td></tr>';
                  }else{
                     return array('result'=>false,'tab'=>'');
                     exit();
                    }
                    $table.='<tr><td colspan="7" style="text-align:center">'.strtoupper('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.').'</td></tr>';
                    $table.='<tr><td colspan="7" style="text-align:center">'.'(An Autonomous Institution, Affiliated to Anna University, Chennai)'.'</td></tr>';
                    $table.='<tr><td colspan="7" style="text-align:center">'.'DEPARTMENT OF '.strtoupper($br['programname']).'</td></tr>';
                    $table.='<tr><td colspan="7" style="text-align:center">'.'ACADEMIC PERFORMANCE QUOTA WISE'.'</td></tr>';

                    $table.='<tr><td colspan="7" style="text-align:center">'.'SECTION: '.$section.'</td></tr>';
                    $table.='<tr><td colspan="7"  style="text-align:center">'.'BATCH: '.$batch.'</td></tr>';


                    $table.=$thead;
                    $table.='<tbody>';

                   if ($section==NULL || $section=='' || $section=='all') {
                     if($quota=='all'){
                       $where=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active');
                       }else{
                         $where=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'quota'=>$quota,'status'=>'active');
                         }
                     $this->db->select('*');
                     $this->db->where( $where);
                     $query4=$this->db->get('student');
                     } else {
                         if($section=='all'){
                           if($quota=='all'){
                             $where=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active');
                             }else{
                               $where=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'quota'=>$quota,'status'=>'active');
                               }
                           $this->db->select('*');
                           $this->db->where($where);
                           $query4=$this->db->get('student');
                           }else{
                             if($quota=='all'){
                               $where=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active','section'=>$section);
                               }else{
                               $where=array('year_of_joining'=>$batch,'program'=>$branch,'regulation'=>$regulation,'status'=>'active','section'=>$section,'quota'=>$quota);
                                 }
                             $this->db->select('*');
                             $this->db->where($where);
                             $query4=$this->db->get('student');
                      }
                  }

                   if($query4->num_rows()==0){
                     return array('result'=>false,'tab'=>'');
                     exit();
                     }
                     $studcount=$query4->num_rows();
                     $nos=1;
                     if($query4->num_rows() >0){
                        $noofp= $studcount;
                      $sno=1;
                    foreach($query4->result() as $row4){
                      // if(!isset($_SESSION))  {  session_start(); }
                       $register_no    =trim($row4->register_no);
                       $name           =trim($row4->name);
                       $old_regno      =$row4->old_registerno;
                       $this->db->select('*');
                       $this->db->where('old_registerno',$register_no);
                       $sql6=$this->db->get('student');
                        if($sql6->num_rows() ==0){

                       $table.='<tr>';
                       $table.='<td>'.$sno++.'</td>';
                      $table.='<td style="text-align:center" >'.$register_no.'</td>';
                      $table.='<td style="text-align:left" width="25%">'.$name.'</td>';

                      $witheld=FALSE;

                   $this->db->select("max(c.exam_registration_date) as regdate");
                   $this->db->from('student_course_registration b');
                   $this->db->join('mapping c','b.registration_id=c.registration_id');
                    $this->db->join('marks d','d.dummyno=c.dummyno');
                    $this->db->where(array('b.register_no'=>$register_no));
                    $gsem=$this->db->get();
                   if($gsem->num_rows() >0){
                     $ecycle=$gsem->row()->regdate;
                   }

                    $wh=$this->GM->withheld($register_no,$ecycle);
                    if($wh['wh_status'] ==1){
                      $witheld=TRUE;
                     }
                      if($witheld==FALSE) {
                      if($old_regno){
                         $res1=$this->GM->get_arrear_history($register_no,$sem,$cycle);
                        $res2=$this->GM->get_arrear_history($old_regno,$sem,$cycle);

                        $res = array_merge($res1, $res2);
                      }else{
                        $res=$this->GM->get_arrear_history($register_no,$sem,$cycle);
                      }

                           if($res['history_of_arrears'] >0){
                             $sub='';
                              $hsub='';
                             if($res['arrear_count'] >0){
                               foreach ($res['current_arrears'] as $ra) {
                                 $sub.=$ra.', ';
                               }
                               }

                               foreach ($res['history'] as $ra) {
                                 $hsub.=$ra.', ';
                               }
                             if($res['arrear_count'] >0){
                                   $table.='<td style="text-align:center">'.$res['arrear_count'].'</td>';
                                   $table.='<td style="text-align:center">'.substr($sub,0,-2).'</td>';
                               }else{
                                   $table.='<td style="text-align:center">-</td>';
                                    $table.='<td style="text-align:center">-</td>';
                                 }


                             $table.='<td style="text-align:center">'.$res['history_of_arrears'].'</td>';
                             $table.='<td style="text-align:center">'.substr($hsub,0,-2).'</td>';
                             }else{
                          $table.='<td style="text-align:center">Nil</td>';
                          $table.='<td style="text-align:center">Nil</td>';
                          $table.='<td style="text-align:center">Nil</td>';
                          $table.='<td style="text-align:center">Nil</td>';
                               }
                          $table.='</tr>';
                          // $progress =round(($nos/$studcount) * 100);
                          // $this->db->set(array('progress'=>$progress,'msg'=>$nos.' out of '.$noofp.' student completed'));
                          // $this->db->update('progress_academic_performance_quota_wise');
                          // $nos++;
                          // sleep(0);
                        //session_write_close();
                      }else{ //witheld loop
                          if($wh['wh_cat'] =='WH1'){
                            $table.='<td style="text-align:center"></td>';
                            $table.='<td style="text-align:center"></td>';
                            $table.='<td style="text-align:center"></td>';
                            $table.='<td style="text-align:center"></td>';
                              $table.='</tr>';
                          }else{

                            $table.='<td style="text-align:center">'.$wh['wh_cat'].'</td>';
                            $table.='<td style="text-align:center">'.$wh['wh_cat'].'</td>';
                            $table.='<td style="text-align:center">'.$wh['wh_cat'].'</td>';
                            $table.='<td style="text-align:center">'.$wh['wh_cat'].'</td>';
                              $table.='</tr>';
                          }

                      }
                      }
                       }

                      // $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
                      // $this->db->update('progress_academic_performance_quota_wise');

        $table.='<tfoot><tr><td  style="text-align:center"><button type="button" class="btn btn-primary btn-sm btn-flat float-right" id="exportreport">Download </button></td></tr></tfoot>';

          $table.='</tbody></table>';
    //   echo   $table;
          return array('result'=>true,'tab'=>$table);

                     }

  }
  }
}
