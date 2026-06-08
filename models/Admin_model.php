<?php
class Admin_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
      //  $this->load->model('Staff_model', 'SM');
        $this->load->model('General_model', 'GM');
        $this->load->model('Auth_model', 'AU');
        $this->load->library('email');
    }
    public function get_internal_assessment($cycle)
       {
           $this->db->select('distinct(program_id)');
           $query=$this->db->get('program');
           if ($query->num_rows() >0) {
               foreach ($query->result() as $row) {
                   $j=0;
                   $program=$row->program_id;
                   $data=array('program'=>$program,'cycle'=>$cycle);
                   $this->db->select('cat1,cat2,cat3,cat4');
                   $this->db->where($data);
                   $sql=$this->db->get('internal_assessment');
                   if ($sql->num_rows()>0) {
                   } else {
                       $data=array('program'=>$program,'cat1'=>0,'cat2'=>0,'cat3'=>0,'cat4'=>0,'cycle'=>$cycle);
                       $this->db->insert('internal_assessment', $data);
                   }
               }
           }
           $data=array('cycle'=>$cycle);
           $this->db->select('program,cat1,cat2,cat3,cat4');
           $this->db->where($data);
           $this->db->order_by('program asc');
           $sql=$this->db->get('internal_assessment');
           if ($sql->num_rows()>0) {
               $table=array();
               $i=0;
               $sno=1;
               foreach ($sql->result() as $row) {
                   $j=0;
                   $cat1=$row->cat1;
                   $cat2=$row->cat2;
                   $cat3=$row->cat3;
                   $cat4=$row->cat4;
                   if ($cat1==0) {
                     $div1='<label class="switch">
                             <input type="checkbox"   class="action" data-cat="cat1"  data-program="'.$row->program.'"  value="1" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   } elseif ($cat1==1) {
                     $div1='<label class="switch">
                             <input type="checkbox" checked   data-cat="cat1"  class="action"  data-program="'.$row->program.'"  value="0" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   }
                   if ($cat2==0) {
                     $div2='<label class="switch">
                             <input type="checkbox"   class="action" data-cat="cat2"  data-program="'.$row->program.'"  value="1" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   } elseif ($cat2==1) {
                     $div2='<label class="switch">
                             <input type="checkbox" checked  data-cat="cat2"  class="action"  data-program="'.$row->program.'"  value="0" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   }
                   if ($cat3==0) {
                     $div3='<label class="switch">
                             <input type="checkbox"   class="action" data-cat="cat3"  data-program="'.$row->program.'"  value="1" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   } elseif ($cat3==1) {
                     $div3='<label class="switch">
                             <input type="checkbox" checked   data-cat="cat3"  class="action"  data-program="'.$row->program.'"  value="0" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   }
                   if ($cat4==0) {
                     $div4='<label class="switch">
                             <input type="checkbox"   class="action" data-cat="cat4"  data-program="'.$row->program.'"  value="1" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   } elseif ($cat4==1) {
                     $div4='<label class="switch">
                             <input type="checkbox" checked   data-cat="cat4"  class="action"  data-program="'.$row->program.'"  value="0" >
                             <div class="slider round">
                              <span class="onn">ON</span>
                              <span class="offf">OFF</span>
                              <!--END-->
                             </div>
                            </label>';
                   }
                   $branch=$this->GM->get_branch_info($row->program);
                   $table[$i][$j++] =$sno++;
                   $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
                   $table[$i][$j++] =$div1;
                   $table[$i][$j++] =$div2;
                   $table[$i][$j++] =$div3;
                   $table[$i++][$j] =$div4;
               }
               return array('result'=>true,'msg'=>'Data Fetched','cat'=>$table);
           } else {
               return array('result'=>false,'msg'=>'Empty Data','cat'=>$table);
           }
       }
    public function get_regular_results_menu()
    {
         $cycle=$this->session->userdata('cycle');
      $this->db->select('distinct(a.year_of_joining),a.program,a.section,a.regulation');
     //$this->db->select('a.register_no,b.registration_id,b.subject_code');
        $this->db->from('student a');
        $this->db->join('student_course_registration b','a.register_no=b.register_no');
        $this->db->join('mapping c','c.registration_id=b.registration_id');
       $this->db->join('program d','a.program=d.program_id');
        $this->db->where_not_in('a.program',array(1111,2222));
        $this->db->where(array('c.exam_registration_date'=>$cycle));
        //$this->db->where_in('a.program',array(1001,1002,1003,3001,3002,3003,5001,5002));
        $this->db->order_by('d.degree asc,a.year_of_joining desc,a.regulation desc');
        $sql=$this->db->get();
        foreach ($sql->result() as $sqlrow) {
          $batch=$sqlrow->year_of_joining;
          $program=$sqlrow->program;
          $section=$sqlrow->section;
          $regulation=$sqlrow->regulation;
           if($section==NULL || $section=='' || $section=='all'){
             $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle);
             $idata=array('program'=>$program,'batch'=>$batch,'pdf'=>0,'regulation'=>$regulation,'status'=>0,'cycle'=>$cycle);
           }else{
             $data=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'cycle'=>$cycle);
             $idata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'pdf'=>0,'status'=>0,'cycle'=>$cycle);
           }
          $this->db->select('*');
          $this->db->where($data);
          $sql=$this->db->get('result_regular');
          if ($sql->num_rows()>0) {
          } else {
              $this->db->insert('result_regular', $idata);
          }
        }
        $data=array('cycle'=>$cycle);
        $this->db->select('*');
        $this->db->where($data);
        $this->db->order_by('program asc,batch desc,section asc');
        $sql=$this->db->get('result_regular');
        if ($sql->num_rows()>0) {
            $table=array();
            $i=0;
            $sno=1;
            foreach ($sql->result() as $row) {
                $j=0;
                $status=$row->status;
                $pdf=$row->pdf;
                if($pdf==0) {
                  $div1='<label class="switch">
                          <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'"  data-regulation="'.$row->regulation.'" data-type="pdf" value="1" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                } else{
                  $div1='<label class="switch">
                          <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'" data-type="pdf"  value="0" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                }
                if ($status==0) {
                  $div2='<label class="switch">
                          <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'" data-type="result" value="1" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                } else{
                  $div2='<label class="switch">
                          <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'" data-type="result" value="0" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                }
                $branch=$this->GM->get_branch_info($row->program);
                $table[$i][$j++] =$sno++;
                $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
                $table[$i][$j++] =$row->batch;
                $table[$i][$j++] =$row->section;
                $table[$i][$j++] =$row->regulation;
                $table[$i][$j++] =$div1;
                $table[$i++][$j] =$div2;
            }
            return array('result'=>true,'msg'=>'Data Fetched','tab'=>$table);
        } else {
            return array('result'=>false,'msg'=>'Empty Data','tab'=>$table);
        }
    }
    public function get_revaluation_results_menu()
    {
         $cycle=$this->session->userdata('cycle');
      $this->db->select('distinct(a.year_of_joining),a.program,a.section,a.regulation');
     //$this->db->select('a.register_no,b.registration_id,b.subject_code');
        $this->db->from('student a');
        $this->db->join('student_course_registration b','a.register_no=b.register_no');
        $this->db->join('mapping c','c.registration_id=b.registration_id');
       $this->db->join('program d','a.program=d.program_id');
        $this->db->where_not_in('a.program',array(1111,2222));
        $this->db->where(array('c.exam_registration_date'=>$cycle));
        //$this->db->where_in('a.program',array(1001,1002,1003,3001,3002,3003,5001,5002));
        $this->db->order_by('d.degree asc,a.year_of_joining desc,a.regulation desc');
        $sql=$this->db->get();
        foreach ($sql->result() as $sqlrow) {
          $batch=$sqlrow->year_of_joining;
          $program=$sqlrow->program;
          $section=$sqlrow->section;
          $regulation=$sqlrow->regulation;
           if($section==NULL || $section=='' || $section=='all'){
             $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle);
             $idata=array('program'=>$program,'batch'=>$batch,'pdf'=>0,'regulation'=>$regulation,'status'=>0,'cycle'=>$cycle);
           }else{
             $data=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'cycle'=>$cycle);
             $idata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'pdf'=>0,'status'=>0,'cycle'=>$cycle);
           }
          $this->db->select('*');
          $this->db->where($data);
          $sql=$this->db->get('result_revaluation');
          if ($sql->num_rows()>0) {
          } else {
              $this->db->insert('result_revaluation', $idata);
          }
        }
        $data=array('cycle'=>$cycle);
        $this->db->select('*');
        $this->db->where($data);
        $this->db->order_by('program asc,batch desc,section asc');
        $sql=$this->db->get('result_revaluation');
        if ($sql->num_rows()>0) {
            $table=array();
            $i=0;
            $sno=1;
            foreach ($sql->result() as $row) {
                $j=0;
                $status=$row->status;
                $pdf=$row->pdf;
                if($pdf==0) {
                  $div1='<label class="switch">
                          <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'"  data-type="pdf" value="1" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                } else{
                  $div1='<label class="switch">
                          <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'"  data-regulation="'.$row->regulation.'" data-type="pdf"  value="0" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                }
                if ($status==0) {
                  $div2='<label class="switch">
                          <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'" data-type="result" value="1" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                } else{
                  $div2='<label class="switch">
                          <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'"  data-regulation="'.$row->regulation.'" data-type="result"  value="0" >
                          <div class="slider round">
                          <span class="onn">No</span>
                          <span class="offf">Yes</span>
                           <!--END-->
                          </div>
                         </label>';
                }
                $branch=$this->GM->get_branch_info($row->program);
                $table[$i][$j++] =$sno++;
                $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
                $table[$i][$j++] =$row->batch;
                $table[$i][$j++] =$row->section;
                $table[$i][$j++] =$row->regulation;

                $table[$i][$j++] =$div1;
                $table[$i++][$j] =$div2;
            }
            return array('result'=>true,'msg'=>'Data Fetched','tab'=>$table);
        } else {
            return array('result'=>false,'msg'=>'Empty Data','tab'=>$table);
        }
    }
    public function get_final_internal_marks(){
      $cycle=$this->session->userdata('cycle');
   $this->db->select('distinct(a.year_of_joining),a.program,a.section,a.regulation');
  //$this->db->select('a.register_no,b.registration_id,b.subject_code');
     $this->db->from('student a');
     $this->db->join('student_course_registration b','a.register_no=b.register_no');
     $this->db->join('mapping c','c.registration_id=b.registration_id');
    $this->db->join('program d','a.program=d.program_id');
     $this->db->where_not_in('a.program',array(1111,2222));
     $this->db->where(array('c.exam_registration_date'=>$cycle));
     //$this->db->where_in('a.program',array(1001,1002,1003,3001,3002,3003,5001,5002));
     $this->db->order_by('d.degree asc,a.year_of_joining desc,a.regulation desc');
     $sql=$this->db->get();
     foreach ($sql->result() as $sqlrow) {
       $batch=$sqlrow->year_of_joining;
       $program=$sqlrow->program;
       $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
        if($section==NULL || $section=='' || $section=='all'){
          $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle);
          $idata=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'status'=>0,'cycle'=>$cycle);
        }else{
          $data=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'cycle'=>$cycle);
          $idata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'status'=>0,'cycle'=>$cycle);
        }
       $this->db->select('*');
       $this->db->where($data);
       $sql=$this->db->get('publish_internal_marks');
       if ($sql->num_rows()>0) {
       } else {
           $this->db->insert('publish_internal_marks', $idata);
       }
     }
     $data=array('cycle'=>$cycle);
     $this->db->select('*');
     $this->db->where($data);
     $this->db->order_by('program asc,batch desc,section asc');
     $sql=$this->db->get('publish_internal_marks');
     if ($sql->num_rows()>0) {
         $table=array();
         $i=0;
         $sno=1;
         foreach ($sql->result() as $row) {
             $j=0;
             $status=$row->status;
             if ($status==0) {
               $div='<label class="switch">
                       <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'"  value="1" >
                       <div class="slider round">
                       <span class="onn">No</span>
                       <span class="offf">Yes</span>
                        <!--END-->
                       </div>
                      </label>';
             } else{
               $div='<label class="switch">
                       <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'"   data-regulation="'.$row->regulation.'" value="0" >
                       <div class="slider round">
                       <span class="onn">No</span>
                       <span class="offf">Yes</span>
                        <!--END-->
                       </div>
                      </label>';
             }
             $branch=$this->GM->get_branch_info($row->program);
             $table[$i][$j++] =$sno++;
             $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
             $table[$i][$j++] =$row->batch;
             $table[$i][$j++] =$row->section;
             $table[$i][$j++] =$row->regulation;
             $table[$i++][$j] =$div;
         }
         return array('result'=>true,'msg'=>'Data Fetched','tab'=>$table);
     } else {
         return array('result'=>false,'msg'=>'Empty Data','tab'=>$table);
     }
    }
    public function get_academic_report(){

        $cycle=$this->session->userdata('cycle');
     $this->db->select('distinct(a.year_of_joining),a.program,a.section,a.regulation');
       $this->db->from('student a');
       $this->db->join('student_course_registration b','a.register_no=b.register_no');
       $this->db->join('mapping c','c.registration_id=b.registration_id');
      $this->db->join('program d','a.program=d.program_id');
       $this->db->where_not_in('a.program',array(1111,2222));
       $this->db->where(array('c.exam_registration_date'=>$cycle));
       $this->db->order_by('d.degree asc,a.year_of_joining desc,a.regulation desc');
       $sql=$this->db->get();
       foreach ($sql->result() as $sqlrow) {
         $batch=$sqlrow->year_of_joining;
         $program=$sqlrow->program;
         $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
          if($section==NULL || $section=='' || $section=='all'){
            $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation);
            $idata=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'status'=>0);
          }else{
            $data=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation);
            $idata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'status'=>0);
          }
         $this->db->select('*');
         $this->db->where($data);
         $sql=$this->db->get('academic_report');
         if ($sql->num_rows()>0) {
         } else {
             $this->db->insert('academic_report', $idata);
         }
       }

       $this->db->select('*');
       $this->db->order_by('program asc,batch desc,section asc');
       $sql=$this->db->get('academic_report');
       if ($sql->num_rows()>0) {
           $table=array();
           $i=0;
           $sno=1;
           foreach ($sql->result() as $row) {
               $j=0;
               $status=$row->status;
               if ($status==0) {
                 $div='<label class="switch">
                         <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'"  value="1" >
                         <div class="slider round">
                         <span class="onn">No</span>
                         <span class="offf">Yes</span>
                          <!--END-->
                         </div>
                        </label>';
               } else{
                 $div='<label class="switch">
                         <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'"  value="0" >
                         <div class="slider round">
                         <span class="onn">No</span>
                         <span class="offf">Yes</span>
                          <!--END-->
                         </div>
                        </label>';
               }
               $branch=$this->GM->get_branch_info($row->program,$row->regulation);
               $table[$i][$j++] =$sno++;
               $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
               $table[$i][$j++] =$row->batch;
               $table[$i][$j++] =$row->section;
               $table[$i][$j++] =$row->regulation;
               $table[$i++][$j] =$div;
           }
           return array('result'=>true,'msg'=>'Data Fetched','tab'=>$table);
       } else {
           return array('result'=>false,'msg'=>'Empty Data','tab'=>$table);
       }
    }
    public function get_cat_publish_details()
    {
           $cycle=$this->session->userdata('cycle');
           $this->db->select('distinct(a.year_of_joining),a.program,a.section,a.regulation');
       //$this->db->select('a.register_no,b.registration_id,b.subject_code');
          $this->db->from('student a');
          $this->db->join('student_course_registration b','a.register_no=b.register_no');
          $this->db->join('mapping c','c.registration_id=b.registration_id');
         $this->db->join('program d','a.program=d.program_id');
          $this->db->where_not_in('a.program',array(1111,2222));
          $this->db->where(array('c.exam_registration_date'=>$cycle));
          $this->db->where('a.year_of_joining >=',2018);
          //$this->db->where_in('a.program',array(1001,1002,1003,3001,3002,3003,5001,5002));
            $this->db->order_by('d.degree asc,a.year_of_joining desc,a.regulation desc');
          $sql=$this->db->get();
          foreach ($sql->result() as $sqlrow) {
            $batch=$sqlrow->year_of_joining;
            $program=$sqlrow->program;
            $section=$sqlrow->section;
            $regulation=$sqlrow->regulation;
             if($section==NULL || $section=='' || $section=='all'){
               $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle);
               $idata=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cat1'=>0,'cat1'=>0,'cat3'=>0,'cycle'=>$cycle);
             }else{
               $data=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'cycle'=>$cycle);
               $idata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation,'cat1'=>0,'cat1'=>0,'cat3'=>0,'cycle'=>$cycle);
             }
            $this->db->select('*');
            $this->db->where($data);
            $sql=$this->db->get('publish_cat_marks');
            if ($sql->num_rows()>0) {
            } else {
                $this->db->insert('publish_cat_marks', $idata);
            }
          }
          $data=array('cycle'=>$cycle);
          $this->db->select('*');
          $this->db->where($data);
          $this->db->order_by('program asc,batch desc,section asc');
          $sql=$this->db->get('publish_cat_marks');
          if ($sql->num_rows()>0) {
              $table=array();
              $i=0;
              $sno=1;
              foreach ($sql->result() as $row) {
                  $j=0;
                  $cat1=$row->cat1;
                  $cat2=$row->cat2;
                  $cat3=$row->cat3;
                  if ($cat1==0) {
                    $div1='<label class="switch">
                            <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'" data-cat="cat1" value="1" >
                            <div class="slider round">
                            <span class="onn">No</span>
                            <span class="offf">Yes</span>
                             <!--END-->
                            </div>
                           </label>';
                  } elseif ($cat1==1) {
                    $div1='<label class="switch">
                            <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'"  data-regulation="'.$row->regulation.'" data-cat="cat1" value="0" >
                            <div class="slider round">
                            <span class="onn">No</span>
                            <span class="offf">Yes</span>
                             <!--END-->
                            </div>
                           </label>';
                  }
                  if ($cat2==0) {
                    $div2='<label class="switch">
                            <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'" data-cat="cat2" value="1" >
                            <div class="slider round">
                            <span class="onn">No</span>
                            <span class="offf">Yes</span>
                             <!--END-->
                            </div>
                           </label>';
                  } elseif ($cat2==1) {
                    $div2='<label class="switch">
                            <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'" data-cat="cat2"  value="0" >
                            <div class="slider round">
                            <span class="onn">No</span>
                            <span class="offf">Yes</span>
                             <!--END-->
                            </div>
                           </label>';
                  }
                  if ($cat3==0) {
                    $div3='<label class="switch">
                            <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'"  data-cat="cat3" value="1" >
                            <div class="slider round">
                            <span class="onn">No</span>
                            <span class="offf">Yes</span>
                             <!--END-->
                            </div>
                           </label>';
                  } elseif ($cat3==1) {
                    $div3='<label class="switch">
                            <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'" data-regulation="'.$row->regulation.'"  data-cat="cat3"  value="0" >
                            <div class="slider round">
                            <span class="onn">No</span>
                            <span class="offf">Yes</span>
                             <!--END-->
                            </div>
                           </label>';
                  }
    $branch=$this->GM->get_branch_info($row->program,$row->regulation);
      if($branch){
      //  echo $row->program.' '.$regulation.'</br>';
      //  var_dump($branch);
        $table[$i][$j++] =$sno++;
        $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
        $table[$i][$j++] =$row->batch;
        $table[$i][$j++] =$row->section;
        $table[$i][$j++] =$row->regulation;
        $table[$i][$j++] =$div1;
        $table[$i][$j++] =$div2;
        $table[$i++][$j] =$div3;
      }

              }
              return array('result'=>true,'msg'=>'Data Fetched','tab'=>$table);
          } else {
              return array('result'=>false,'msg'=>'Empty Data','tab'=>$table);
          }
    }
    public function get_assignment($cycle)
{
    $this->db->select('distinct(program_id)');
    $query=$this->db->get('program');
    if ($query->num_rows() >0) {
        foreach ($query->result() as $row) {
            $j=0;
            $program=$row->program_id;
            $data=array('program'=>$program,'cycle'=>$cycle);
            $this->db->select('ass1,ass2,ass3');
            $this->db->where($data);
            $sql=$this->db->get('assignment');
            if ($sql->num_rows()>0) {
            } else {
                $data=array('program'=>$program,'ass1'=>0,'ass2'=>0,'ass3'=>0,'cycle'=>$cycle);
                $this->db->insert('assignment', $data);
            }
        }
    }
    $data=array('cycle'=>$cycle);
    $this->db->select('program,ass1,ass2,ass3');
    $this->db->where($data);
    $this->db->order_by('program asc');
    $sql=$this->db->get('assignment');
    if ($sql->num_rows()>0) {
        $table=array();
        $i=0;
        $sno=1;
        foreach ($sql->result() as $row) {
            $j=0;
            $ass1=$row->ass1;
            $ass2=$row->ass2;
            $ass3=$row->ass3;

            if ($ass1==0) {
              $div1='<label class="switch">
                      <input type="checkbox"   class="action" data-ass="ass1"  data-program="'.$row->program.'"  value="1" >
                      <div class="slider round">
                       <span class="onn">ON</span>
                       <span class="offf">OFF</span>
                       <!--END-->
                      </div>
                     </label>';
            } elseif ($ass1==1) {
              $div1='<label class="switch">
                      <input type="checkbox" checked   data-ass="ass1"  class="action"  data-program="'.$row->program.'"  value="0" >
                      <div class="slider round">
                       <span class="onn">ON</span>
                       <span class="offf">OFF</span>
                       <!--END-->
                      </div>
                     </label>';
            }
            if ($ass2==0) {
              $div2='<label class="switch">
                      <input type="checkbox"   class="action" data-ass="ass2"  data-program="'.$row->program.'"  value="1" >
                      <div class="slider round">
                       <span class="onn">ON</span>
                       <span class="offf">OFF</span>
                       <!--END-->
                      </div>
                     </label>';
            } elseif ($ass2==1) {
              $div2='<label class="switch">
                      <input type="checkbox" checked   data-ass="ass2"  class="action"  data-program="'.$row->program.'"  value="0" >
                      <div class="slider round">
                       <span class="onn">ON</span>
                       <span class="offf">OFF</span>
                       <!--END-->
                      </div>
                     </label>';
            }
            if ($ass3==0) {
              $div3='<label class="switch">
                      <input type="checkbox"   class="action" data-ass="ass3"  data-program="'.$row->program.'"  value="1" >
                      <div class="slider round">
                       <span class="onn">ON</span>
                       <span class="offf">OFF</span>
                       <!--END-->
                      </div>
                     </label>';
            } elseif ($ass3==1) {
              $div3='<label class="switch">
                      <input type="checkbox" checked   data-ass="ass3"  class="action"  data-program="'.$row->program.'"  value="0" >
                      <div class="slider round">
                       <span class="onn">ON</span>
                       <span class="offf">OFF</span>
                       <!--END-->
                      </div>
                     </label>';
            }
            $branch=$this->GM->get_branch_info($row->program);
            $table[$i][$j++] =$sno++;
            $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
            $table[$i][$j++] =$div1;
            $table[$i][$j++] =$div2;
            $table[$i++][$j] =$div3;
        }
        return array('result'=>true,'msg'=>'Data Fetched','ass'=>$table);
    } else {
        return array('result'=>false,'msg'=>'Empty Data','ass'=>$table);
    }
}
public function get_revaluation($cycle)
{
  $this->db->select('distinct(a.year_of_joining),a.program,a.section,a.regulation');
 $this->db->from('student a');
 $this->db->join('student_course_registration b','a.register_no=b.register_no');
 $this->db->join('mapping c','c.registration_id=b.registration_id');
$this->db->join('program d','a.program=d.program_id');
 $this->db->where_not_in('a.program',array(1111,2222));
 $this->db->where(array('c.exam_registration_date'=>$cycle));
 $this->db->where('a.year_of_joining >=',2018);
$this->db->order_by('d.degree asc,a.year_of_joining desc,a.regulation desc');
 $sql=$this->db->get();
 foreach ($sql->result() as $sqlrow) {
   $batch=$sqlrow->year_of_joining;
   $program=$sqlrow->program;
   $section=$sqlrow->section;
   $regulation=$sqlrow->regulation;
   $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'cycle'=>$cycle);
   $idata=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'photocopy'=>0,'photocopy_download'=>0,'revaluation'=>0,'cycle'=>$cycle);

   $this->db->select('*');
   $this->db->where($data);
   $sql=$this->db->get('revaluation');
   if ($sql->num_rows()>0) {
   } else {
       $this->db->insert('revaluation', $idata);
   }
 }
 $data=array('cycle'=>$cycle);
 $this->db->select('*');
 $this->db->where($data);
 $this->db->order_by('program asc,batch desc');
 $sql=$this->db->get('revaluation');
 if ($sql->num_rows()>0) {
     $table=array();
     $i=0;
     $sno=1;
     foreach ($sql->result() as $row) {
         $j=0;
         $photocopy                     =$row->photocopy;
         $revaluation                   =$row->revaluation;
         $photocopy_download            =$row->photocopy_download;
         $photocopy_startdate           =$row->photocopy_startdate;
         $photocopy_enddate             =$row->photocopy_enddate;
         $photocopy_download_startdate  =$row->photocopy_startdate;
         $photocopy_download_enddate    =$row->photocopy_enddate;
         $revaluation_startdate         =$row->revaluation_startdate;
         $revaluation_enddate           =$row->revaluation_enddate;
         $photocopy_max                 =$row->photocopy_max;
         $revaluation_max               =$row->revaluation_max;

         if ($photocopy==0) {
           $div1='<label class="switch">
                   <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-regulation="'.$row->regulation.'"  data-start="'.$photocopy_startdate.'" data-end="'.$photocopy_enddate.'" data-count="'.$photocopy_max.'" data-type="photocopy" value="1" >
                   <div class="slider round">
                   <span class="onn">Disable</span>
                   <span class="offf">Enable</span>
                    <!--END-->
                   </div>
                  </label>';
         } elseif ($photocopy==1) {
           $div1='<label class="switch">
                   <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'" data-regulation="'.$row->regulation.'"  data-start="'.$photocopy_startdate.'" data-end="'.$photocopy_enddate.'" data-count="'.$photocopy_max.'" data-type="photocopy" value="0" >
                   <div class="slider round">
                   <span class="onn">Disable</span>
                   <span class="offf">Enable</span>
                    <!--END-->
                   </div>
                  </label>';
         }
         if ($photocopy_download==0) {
           $div2='<label class="switch">
                   <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-regulation="'.$row->regulation.'"  data-start="'.$photocopy_download_startdate.'" data-end="'.$photocopy_download_enddate.'" data-type="photocopy_download" value="1" >
                   <div class="slider round">
                   <span class="onn">Disable</span>
                   <span class="offf">Enable</span>
                    <!--END-->
                   </div>
                  </label>';
         } elseif ($photocopy_download==1) {
           $div2='<label class="switch">
                   <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'" data-regulation="'.$row->regulation.'" data-start="'.$photocopy_download_startdate.'" data-end="'.$photocopy_download_enddate.'"  data-type="photocopy_download" value="0" >
                   <div class="slider round">
                   <span class="onn">Disable</span>
                   <span class="offf">Enable</span>
                    <!--END-->
                   </div>
                  </label>';
         }
         if ($revaluation==0) {
           $div3='<label class="switch">
                   <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-regulation="'.$row->regulation.'"  data-start="'.$revaluation_startdate.'" data-end="'.$revaluation_enddate.'" data-count="'.$revaluation_max.'" data-type="revaluation" value="1" >
                   <div class="slider round">
                   <span class="onn">Disable</span>
                   <span class="offf">Enable</span>
                    <!--END-->
                   </div>
                  </label>';
         } elseif ($revaluation==1) {
           $div3='<label class="switch">
                   <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-regulation="'.$row->regulation.'"  data-start="'.$revaluation_startdate.'" data-end="'.$revaluation_enddate.'" data-count="'.$revaluation_max.'" data-type="revaluation"  value="0" >
                   <div class="slider round">
                   <span class="onn">Disable</span>
                   <span class="offf">Enable</span>
                    <!--END-->
                   </div>
                  </label>';
         }

$branch=$this->GM->get_branch_info($row->program,$row->regulation);
if($branch){
//  echo $row->program.' '.$regulation.'</br>';
//  var_dump($branch);
$table[$i][$j++] =$sno++;
$table[$i][$j++] =$row->regulation;
$table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
$table[$i][$j++] =$row->batch;
$table[$i][$j++] =$div1;
$table[$i][$j++] =$div2;
$table[$i++][$j] =$div3;
}

     }
     return array('result'=>true,'msg'=>'Data Fetched','tab'=>$table);
 } else {
     return array('result'=>false,'msg'=>'Empty Data','tab'=>$table);
 }
}
public function get_sat($cycle)
{
$this->db->select('distinct(program_id)');
$query=$this->db->get('program');
if ($query->num_rows() >0) {
    foreach ($query->result() as $row) {
        $j=0;
        $program=$row->program_id;
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('sat');
        $this->db->where($data);
        $sql=$this->db->get('sat');
        if ($sql->num_rows()>0) {
        } else {
            $data=array('program'=>$program,'sat'=>0,'cycle'=>$cycle);
            $this->db->insert('sat', $data);
        }
    }
}
$data=array('cycle'=>$cycle);
$this->db->select('program,sat');
$this->db->where($data);
$this->db->order_by('program asc');
$sql=$this->db->get('sat');
if ($sql->num_rows()>0) {
    $table=array();
    $i=0;
    $sno=1;
    foreach ($sql->result() as $row) {
        $j=0;
        $sat=$row->sat;
        // if ($sat==0) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //  <input id="satd'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="0"  checked="checked" data-program="'.$row->program.'" data-sat="sat"/>
        //  <label for="satd'.$row->program.'">Disable</label>
        //  <input id="sata'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="1"  data-program="'.$row->program.'" data-sat="sat"/>
        //  <label for="sata'.$row->program.'">Active</label>
        //  <input id="satl'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="2"  data-program="'.$row->program.'" data-sat="sat" disabled/>
        //  <label for="satl'.$row->program.'" class="disabled">Lock</label>
        //  </div>';
        // } elseif ($sat==1) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //   <input  id="satd'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="0"  data-program="'.$row->program.'" data-sat="sat"/>
        //   <label  for="satd'.$row->program.'">Disable</label>
        //   <input id="sata'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="1" checked="checked"  data-program="'.$row->program.'" data-sat="sat"/>
        //   <label for="sata'.$row->program.'">Active</label>
        //   <input id="satl'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="2"  data-program="'.$row->program.'" data-sat="sat"/>
        //   <label for="satl'.$row->program.'">Lock</label>
        //   </div>';
        // } elseif ($sat==2) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //  <input  id="satd'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="0"  data-program="'.$row->program.'" data-sat="sat" disabled/>
        //  <label  for="satd'.$row->program.'" class="disabled">Disable</label>
        //  <input id="sata'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="1"  data-program="'.$row->program.'"data-sat="sat"/>
        //  <label for="sata'.$row->program.'">Active</label>
        //  <input id="satl'.$row->program.'" name="sat'.$row->program.'" class="action" type="radio"  value="2"  checked="checked"  data-program="'.$row->program.'" data-sat="sat"/>
        //  <label for="satl'.$row->program.'">Lock</label>
        //  </div>';
        // }
        if ($sat==0) {
          $div1='<label class="switch">
                  <input type="checkbox" id="sat'.$row->program.'" name="status'.$row->program.'"   class="action" data-sat="sat"  data-program="'.$row->program.'"  value="1" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        } elseif ($sat==1) {
          $div1='<label class="switch">
                  <input type="checkbox" checked id="sat'.$row->program.'" name="status'.$row->program.'"  data-sat="sat"  class="action"  data-program="'.$row->program.'"  value="0" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        }
        $branch=$this->GM->get_branch_info($row->program);
        $table[$i][$j++] =$sno++;
        $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
        $table[$i++][$j] =$div1;
    }
    return array('result'=>true,'msg'=>'Data Fetched','sat'=>$table);
} else {
    return array('result'=>false,'msg'=>'Empty Data','sat'=>'');
}
}
public function get_esem_lab($cycle)
{
$this->db->select('distinct(program_id)');
$query=$this->db->get('program');
if ($query->num_rows() >0) {
    foreach ($query->result() as $row) {
        $j=0;
        $program=$row->program_id;
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('status');
        $this->db->where($data);
        $sql=$this->db->get('esemlab');
        if ($sql->num_rows()>0) {
        } else {
            $data=array('program'=>$program,'status'=>0,'cycle'=>$cycle);
            $this->db->insert('esemlab', $data);
        }
    }
}
$data=array('cycle'=>$cycle);
$this->db->select('program,status');
$this->db->where($data);
$this->db->order_by('program asc');
$sql=$this->db->get('esemlab');
if ($sql->num_rows()>0) {
    $table=array();
    $i=0;
    $sno=1;
    foreach ($sql->result() as $row) {
        $j=0;
        $status=$row->status;
        // if ($status==0) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //  <input id="satd'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="0"  checked="checked" data-program="'.$row->program.'"/>
        //  <label for="satd'.$row->program.'">Disable</label>
        //  <input id="sata'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="1"  data-program="'.$row->program.'"/>
        //  <label for="sata'.$row->program.'">Active</label>
        //  <input id="satl'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="2"  data-program="'.$row->program.'" disabled/>
        //  <label for="satl'.$row->program.'" class="disabled">Lock</label>
        //  </div>';
        // } elseif ($status==1) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //   <input  id="satd'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="0"  data-program="'.$row->program.'"/>
        //   <label  for="satd'.$row->program.'">Disable</label>
        //   <input id="sata'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="1" checked="checked"  data-program="'.$row->program.'"/>
        //   <label for="sata'.$row->program.'">Active</label>
        //   <input id="satl'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="2"  data-program="'.$row->program.'"/>
        //   <label for="satl'.$row->program.'">Lock</label>
        //   </div>';
        // } elseif ($status==2) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //  <input  id="satd'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="0"  data-program="'.$row->program.'" disabled/>
        //  <label  for="satd'.$row->program.'" class="disabled">Disable</label>
        //  <input id="sata'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="1"  data-program="'.$row->program.'"data-status="sat"/>
        //  <label for="sata'.$row->program.'">Active</label>
        //  <input id="satl'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="2"  checked="checked"  data-program="'.$row->program.'"/>
        //  <label for="satl'.$row->program.'">Lock</label>
        //  </div>';
        // }
        if ($status==0) {
          $div1='<label class="switch">
                  <input type="checkbox" id="satd'.$row->program.'" name="status'.$row->program.'"   class="action"  data-program="'.$row->program.'"  value="1" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        } elseif ($status==1) {
          $div1='<label class="switch">
                  <input type="checkbox" checked id="satd'.$row->program.'" name="status'.$row->program.'"   class="action"  data-program="'.$row->program.'"  value="0" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        }
        $branch=$this->GM->get_branch_info($row->program);
        $table[$i][$j++] =$sno++;
        $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
        $table[$i++][$j] =$div1;
    }
    return array('result'=>true,'msg'=>'Data Fetched','lab'=>$table);
} else {
    return array('result'=>false,'msg'=>'Empty Data','lab'=>'');
}
}
public function get_arrear_lab($cycle)
{
$this->db->select('distinct(program_id)');
$query=$this->db->get('program');
if ($query->num_rows() >0) {
    foreach ($query->result() as $row) {
        $j=0;
        $program=$row->program_id;
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('status');
        $this->db->where($data);
        $sql=$this->db->get('arrearlab');
        if ($sql->num_rows()>0) {
        } else {
            $data=array('program'=>$program,'status'=>0,'cycle'=>$cycle);
            $this->db->insert('arrearlab', $data);
        }
    }
}
$data=array('cycle'=>$cycle);
$this->db->select('program,status');
$this->db->where($data);
$this->db->order_by('program asc');
$sql=$this->db->get('arrearlab');
if ($sql->num_rows()>0) {
    $table=array();
    $i=0;
    $sno=1;
    foreach ($sql->result() as $row) {
        $j=0;
        $status=$row->status;
        if ($status==0) {
          $div1='<label class="switch">
                  <input type="checkbox" id="satd'.$row->program.'" name="status'.$row->program.'"   class="action"  data-program="'.$row->program.'"  value="1" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        } elseif ($status==1) {
          $div1='<label class="switch">
                  <input type="checkbox" checked id="satd'.$row->program.'" name="status'.$row->program.'"   class="action"  data-program="'.$row->program.'"  value="0" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        }
        $branch=$this->GM->get_branch_info($row->program);
        $table[$i][$j++] =$sno++;
        $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
        $table[$i++][$j] =$div1;
    }
    return array('result'=>true,'msg'=>'Data Fetched','lab'=>$table);
} else {
    return array('result'=>false,'msg'=>'Empty Data','lab'=>'');
}
}
public function get_project_lab($cycle)
{
$this->db->select('distinct(program_id)');
$query=$this->db->get('program');
if ($query->num_rows() >0) {
    foreach ($query->result() as $row) {
        $j=0;
        $program=$row->program_id;
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('status');
        $this->db->where($data);
        $sql=$this->db->get('internallab');
        if ($sql->num_rows()>0) {
        } else {
            $data=array('program'=>$program,'status'=>0,'cycle'=>$cycle);
            $this->db->insert('internallab', $data);
        }
    }
}
$data=array('cycle'=>$cycle);
$this->db->select('program,status');
$this->db->where($data);
$this->db->order_by('program asc');
$sql=$this->db->get('internallab');
if ($sql->num_rows()>0) {
    $table=array();
    $i=0;
    $sno=1;
    foreach ($sql->result() as $row) {
        $j=0;
        $status=$row->status;
        // if ($status==0) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //  <input id="satd'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="0"  checked="checked" data-program="'.$row->program.'"/>
        //  <label for="satd'.$row->program.'">Disable</label>
        //  <input id="sata'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="1"  data-program="'.$row->program.'"/>
        //  <label for="sata'.$row->program.'">Active</label>
        //  <input id="satl'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="2"  data-program="'.$row->program.'" disabled/>
        //  <label for="satl'.$row->program.'" class="disabled">Lock</label>
        //  </div>';
        // } elseif ($status==1) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //   <input  id="satd'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="0"  data-program="'.$row->program.'"/>
        //   <label  for="satd'.$row->program.'">Disable</label>
        //   <input id="sata'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="1" checked="checked"  data-program="'.$row->program.'"/>
        //   <label for="sata'.$row->program.'">Active</label>
        //   <input id="satl'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="2"  data-program="'.$row->program.'"/>
        //   <label for="satl'.$row->program.'">Lock</label>
        //   </div>';
        // } elseif ($status==2) {
        //     $div1='<div class="switch-toggle switch-3 switch-candy">
        //  <input  id="satd'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="0"  data-program="'.$row->program.'" disabled/>
        //  <label  for="satd'.$row->program.'" class="disabled">Disable</label>
        //  <input id="sata'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="1"  data-program="'.$row->program.'"data-status="sat"/>
        //  <label for="sata'.$row->program.'">Active</label>
        //  <input id="satl'.$row->program.'" name="status'.$row->program.'" class="action" type="radio"  value="2"  checked="checked"  data-program="'.$row->program.'"/>
        //  <label for="satl'.$row->program.'">Lock</label>
        //  </div>';
        // }
        if ($status==0) {
          $div1='<label class="switch">
                  <input type="checkbox" id="satd'.$row->program.'" name="status'.$row->program.'"   class="action"  data-program="'.$row->program.'"  value="1" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        } elseif ($status==1) {
          $div1='<label class="switch">
                  <input type="checkbox" checked id="satd'.$row->program.'" name="status'.$row->program.'"   class="action"  data-program="'.$row->program.'"  value="0" >
                  <div class="slider round">
                   <span class="onn">ON</span>
                   <span class="offf">OFF</span>
                   <!--END-->
                  </div>
                 </label>';
        }
        $branch=$this->GM->get_branch_info($row->program);
        $table[$i][$j++] =$sno++;
        $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
        $table[$i++][$j] =$div1;
    }
    return array('result'=>true,'msg'=>'Data Fetched','lab'=>$table);
} else {
    return array('result'=>false,'msg'=>'Empty Data','lab'=>'');
}
}
	  public function internal_update($program, $cat, $status,$cycle)
    {
        $this->db->set($cat, $status);
        $this->db->where(array('program'=>$program,'cycle'=>$cycle));
        $this->db->update('internal_assessment');
        return array('result'=>true, 'msg'=>"CAT Status Updated!");
    }
   //  public function result_publish_update($program, $valuation,$status,$cycle)
   // {
   //     if ($valuation=='valuation1') {
   //         if ($status==0 || $status==1 || $status==2) {
   //             $data=array('valuation2'=>0,'valuation3'=>0);
   //         }
   //     }
   //     if ($valuation=='valuation2') {
   //         if ($status==0 || $status==1 || $status==2) {
   //             $data=array('valuation1'=>2,'valuation3'=>0);
   //         }
   //     }
   //     if ($valuation=='valuation3') {
   //         if ($status==0 || $status==1 || $status==2) {
   //             $data=array('valuation1'=>2,'valuation2'=>2);
   //         }
   //     }
   //     $this->db->set($data);
   //     $this->db->where(array('program'=>$program,'cycle'=>$cycle));
   //     $this->db->update('result_publish');
   //     $this->db->set($valuation, $status);
   //     $this->db->where(array('program'=>$program,'cycle'=>$cycle));
   //     $this->db->update('result_publish');
   //     return array('result'=>true, 'msg'=>"valuation Status Updated!");
   // }
   public function regular_results_pdf($program,$batch,$section,$sem,$status,$cycle,$option){
     if($status==0){
       if($section==NULL || $section=='' || $section=='all'){
         $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
       }else{
           $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
       }
       $this->db->set('pdf',0);
       $this->db->where($udata);
       $this->db->update('result_regular');
       return array('result'=>true,'msg'=>'PDF generation disabled !');
     }
     $_SESSION['student_result']=TRUE;
        $_SESSION['student_reval_result']=FALSE;
     $_SESSION['absentees_statement']=FALSE;
     $_SESSION['daywise_abstract_statement']=FALSE;
     $_SESSION['consolidated_absentees_statement']=FALSE;
     $_SESSION['despatch_answer_packets']=FALSE;
      $_SESSION['central_valuation']=FALSE;
     define('FPDF_FONTPATH',APPPATH .'plugins/font/');
     require(APPPATH .'plugins/fpdf.php');
     require(APPPATH .'plugins/mc_table.php');
     require(APPPATH .'plugins/rotate.php');
     require(APPPATH .'plugins/pdf0.php');
     //$pdf = new PDF('P', 'mm','A4');
    if(strtolower(date("M", strtotime($cycle)))=='may') {
      $month='April / May' ;$mon2='AprilMay';
    }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
      $month='November / December';$mon2='NovDec';
    }
    $year  = date("Y", strtotime($cycle));
    $session  = $month.' '.$year;
    $session2  = $month.' '.$year;
    $session3=$mon2.' '.$year;
    $sent=0;
      $regno='3122'.substr($batch,-2).$program;
     $this->db->select('max(b.semester) as sem');
     $this->db->from('student_course_registration b');
     $this->db->join('mapping c','b.registration_id=c.registration_id');
     $this->db->where(array('c.exam_registration_date'=>$cycle));
     $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
     $this->db->where('b.semester is NOT NULL');
     $query2=$this->db->get();
     if($query2->row()->sem ==NULL || $query2->row()->sem ==''){
      // echo 'dfdggfgdfgfg';
       $regno=substr($batch,-2).$program;
       $this->db->select('max(b.semester) as sem');
       $this->db->from('student_course_registration b');
       $this->db->join('mapping c','b.registration_id=c.registration_id');
       $this->db->where(array('c.exam_registration_date'=>$cycle));
       $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
      $this->db->where('b.semester is NOT NULL');
        $query2=$this->db->get();
     }
      $maxsem=$query2->row()->sem;
      if($maxsem==1){
        if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
      }else if($maxsem==2){
        if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
      }else{
        $ksection='a.section';
      }
      if($section==NULL || $section=='' || $section=='all'){
        $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
      }else{
        $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,$ksection=>$section,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
      }

     // switch($maxsem){
     //   case 1: $sem = 'I'; break;
     //   case 2: $sem = 'II'; break;
     //   case 3:$sem = 'III'; break;
     //   case 4: $sem = 'IV'; break;
     //   case 5: $sem = 'V'; break;
     //   case 6:$sem = 'VI';break;
     //   case 7: $sem = 'VII'; break;
     //   case 8:$sem = 'VIII';break;
     // }
            if($section==NULL || $section=='' || $section=='all'){
                $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/regular';
                  //$path='C:/SSN/results/';
            }else{
                 $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/regular';
            }
     $this->db->select('distinct(a.register_no)');
     $this->db->from('student a');
     $this->db->join('student_course_registration b','a.register_no=b.register_no');
     $this->db->join('mapping c','b.registration_id=c.registration_id');
     $this->db->where($data);
     $this->db->where_in('b.semester',$sem);
     $this->db->order_by('a.register_no asc,b.semester desc,b.subject_code asc');
     $query=$this->db->get();
     $studcount=$query->num_rows();
     if($query->num_rows() >0){
       $i=1;
      //  $students=array(3122225001702,3122211001003,3122211001031,3122211002103,3122211003009,3122211003034,3122213002026,3122215002054);
      // foreach ($students as $row) {
      foreach($query->result() as $row){
          // if(!isset($_SESSION))  { session_start();  }
         $register_no   =$row->register_no;
        // if($register_no==3122215002061 || $register_no==3122215002066 || $register_no==3122215002075 || $register_no==3122215002078 || $register_no==3122215002085 || $register_no==3122215002090 || $register_no==3122215002106 || $register_no==3122215002107 || $register_no==3122215002124 || $register_no==3122215002308 || $register_no==3122215002309){

//            if($register_no==3122213002041 ||
// $register_no==3122213002079 ||
// $register_no==3122213002125 ||
// $register_no==3122213002701 ||
// $register_no==3122213002050 ||
// $register_no==3122213002080 ||
// $register_no==3122213002086 ||
// $register_no==3122213002122 ||
// $register_no==3122213002125 ||
// $register_no==3122213002301 ||
// $register_no==3122213002302 ||
// $register_no==3122215002089 ||
// $register_no==3122215002001 ||
// $register_no==3122215002047 ||
// $register_no==3122215002090 ||
// $register_no==3122215002100 ||
// $register_no==3122211002005 ||
// $register_no==3122223001026 ||
// $register_no==3122211003032	){
//if($register_no==3122213001049 || $register_no==3122213001073 || $register_no==3122213001096 || $register_no==3122213001100 || $register_no==3122213001115 || $register_no==3122213001016 || $register_no==3122211003011 || $register_no==3122215001012){
         $student       =$this->GM->get_student_info($register_no);
         $name          =$student['name'];
         $regulation    =$student['regulation'];
         //$email         =$student['email'];
   //       $this->db->from('student a');
   // $this->db->join('student_course_registration b','a.register_no=b.register_no');
   // $this->db->join('mapping c','b.registration_id=c.registration_id');
   // $this->db->where(array('b.register_no'=>$register_no,'c.exam_registration_date'=>$cycle));
   // $this->db->where_in('b.semester',array(1,2,3,4,5));
   // $this->db->order_by('a.register_no asc,b.semester desc,b.subject_code asc');
   // $query4=$this->db->get();
   // if($query4->num_rows() ==0){
             $this->db->select('a.subject_code,a.subject_name,b.semester,d.grade');
             $this->db->from('subject a');
             $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
             $this->db->join('mapping c','b.registration_id=c.registration_id');
             $this->db->join('marks d','c.dummyno=d.dummyno');
             $this->db->where(array('b.register_no'=>$register_no,'c.exam_registration_date'=>$cycle));
             $this->db->where_in('b.semester',$sem);
             $this->db->where_not_in('a.type',array('online course','online','vac'));
             $this->db->order_by('b.semester desc,b.subject_code asc');
             $query3=$this->db->get();
            if($query3->num_rows() >0){
               ob_start();
              $pdf = new PDF('P', 'mm','A4');
              $pdf->SetMargins(6, 2, 6, 2);
              $pdf->AliasNbPages();
              $new_page=TRUE;
              $sno=1;
              foreach ($query3->result() as $row2) {
                          if($new_page) {
                          $new_page = false;
                          $pdf->AddPage();
                        //  $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 12, 22, 17);
                          $pdf->SetY(6);
                          $pdf->SetFont('Times', 'B', 15);
                          $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                          $pdf->Ln(6);
                          $pdf->SetFont('Times', '', 12);
                          $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                          $pdf->Ln(10);
                          $pdf->SetFont('Times', 'B', 14);
                          $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                          $pdf->Ln(8);
                          $pdf->SetFont('Times', 'B', 13);
                          $pdf->Cell(0, 10, 'Provisional Results of '.$session2.' End Semester Examinations', 0, 0, 'C');
                          $pdf->Ln(15);
                          $pdf->SetX(30);
                          $pdf->SetFont('Times', '', 11);
                          $pdf->SetWidths(array(50,100));
                          $pdf->SetAligns(array('L','L'));
                          $pdf->Row(array('Degree & Branch',$student['dept']));
                          // $pdf->SetX(30);
                          // $pdf->SetFont('Times', '', 11);
                          // $pdf->SetWidths(array(50,100));
                          // $pdf->SetAligns(array('L','L'));
                          // $pdf->Row(array('Semester',$sem));
                          $pdf->SetX(30);
                          $pdf->SetFont('Times', '', 11);
                          $pdf->SetWidths(array(50,100));
                          $pdf->SetAligns(array('L','L'));
                          $pdf->Row(array('Register Number',$register_no));
                          $pdf->SetX(30);
                          $pdf->SetFont('Times', '', 11);
                          $pdf->SetWidths(array(50,100));
                          $pdf->SetAligns(array('L','L'));
                          $pdf->Row(array('Name',$student['name']));
                          $pdf->Ln(10);
                          $pdf->SetX(10);
                          $pdf->SetFont('Times', 'B', 11);
                          $pdf->SetWidths(array(12,20,25,110,23));
                          $pdf->SetAligns(array('C','C','C','C','C'));
                          $pdf->Row(array('S.No.','Semester','Subject Code','Subject Name','Grade'));
                        }
                   $subject_code  =$row2->subject_code;
                   $subject_name  =$row2->subject_name;
                   $semester      =$row2->semester;
                   $grade         =$row2->grade;
                   if($regulation >=2021){
                     if($grade=='RA'){
                       $grade='U';
                     }
                   }
                     //if($semester <=6 || $subject_code=='UEC1702' || $subject_code=='UCE1041'){
                       $pdf->SetX(10);
                       $pdf->SetFont('Times', '', 11);
                      //$pdf->SetWidths(array(12,30,120,20));
                      $pdf->SetWidths(array(12,20,25,110,23));
                       $pdf->SetAligns(array('C','C','C','L','C'));
                       $pdf->Row(array($sno++, $semester,$subject_code,$subject_name,$grade));
                    // }



                   if($pdf->GetY() >225){
                     $new_page=TRUE;
                   }
              }
                           ob_end_clean();
                            if (!is_dir($path)) {
                              mkdir($path, 0777, TRUE);
                             }
                            $filename=$path.'/'.$register_no.'.pdf';
                             $pdf->Output($filename,'F');
                             if (ob_get_contents()) ob_end_clean();
             }
             $sent++;
          // } //custom rego end
      //  }//execpt sem loop ends
         }
         if($sent>0){
           if($section==NULL || $section=='' || $section=='all'){
             $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
           }else{
               $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
           }
           $this->db->set('pdf',1);
           $this->db->where($udata);
           $this->db->update('result_regular');
           return array('result'=>true,'msg'=>$sent.' PDFs generated successfully!');
         }else{
           return array('result'=>false,'msg'=>'Sorry!.Failed to generate PDFs');
         }
       }else{
         ob_end_clean();
         return array('result'=>false,'msg'=>'Sorry!.No Result found in this Session');
          if (ob_get_contents()) ob_end_clean();
       }
   }
   public function regular_results_publish($program,$batch,$section,$sem,$status,$cycle,$option){

     if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
     $this->db->select('max(year_of_joining) as batch');
     $this->db->where('program',$program);
     $mbatch=$this->db->get('student');
     $maxbatch=$mbatch->row()->batch;
     if($maxbatch==$batch){
         $sendmail='coeresults1@ssn.edu.in';
     }else if($maxbatch-1==$batch){
         $sendmail='coeresults2@ssn.edu.in';
     }else if($maxbatch-2==$batch){
         $sendmail='coeresults3@ssn.edu.in';
     }else {
         $sendmail='coeresults4@ssn.edu.in';
     }
     }else{
     $sendmail='coeresults5@ssn.edu.in';
    }
     if($status==0){
       if($section==NULL || $section=='' || $section=='all'){
         $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
       }else{
           $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
       }
       $this->db->set('status',0);
       $this->db->where($udata);
       $this->db->update('result_regular');
       return array('result'=>true,'msg'=>'Result Unpublished!');
     }
    if(strtolower(date("M", strtotime($cycle)))=='may') {
      $month='April / May' ;$mon2='AprilMay';
    }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
      $month='November / December';$mon2='NovDec';
    }
    $year  = date("Y", strtotime($cycle));
    $session  = $month.' '.$year;
    $session3=$mon2.' '.$year;
    $sent=0;
     // if($section==NULL || $section=='' || $section=='all'){
     //   $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,'c.exam_registration_date'=>$cycle,'a.status'=>'active','b.semester'=>1,'a.register_no'=>3122221001033);
     // }else{
     //   $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,$ksection=>$section,'c.exam_registration_date'=>$cycle,'a.status'=>'active','b.semester'=>1,'a.register_no'=>3122221001033);
     //
     // }
     $regno='3122'.substr($batch,-2).$program;
     $this->db->select('max(b.semester) as sem');
     $this->db->from('student_course_registration b');
     $this->db->join('mapping c','b.registration_id=c.registration_id');
     $this->db->where(array('c.exam_registration_date'=>$cycle));
     $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
     $this->db->where('b.semester is NOT NULL');
     $query2=$this->db->get();
     if($query2->row()->sem ==NULL || $query2->row()->sem ==''){
      // echo 'dfdggfgdfgfg';
       $regno=substr($batch,-2).$program;
       $this->db->select('max(b.semester) as sem');
       $this->db->from('student_course_registration b');
       $this->db->join('mapping c','b.registration_id=c.registration_id');
       $this->db->where(array('c.exam_registration_date'=>$cycle));
       $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
      $this->db->where('b.semester is NOT NULL');
        $query2=$this->db->get();
     }
      $maxsem=$query2->row()->sem;
     if($maxsem==1){
               if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
          $ksection='a.section';
        }else{
           $ksection='a.section_I';
         }
     }else if($maxsem==2){
       if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
     }else{
       $ksection='a.section';
     }
     if($section==NULL || $section=='' || $section=='all'){
       $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
     }else{
       $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,$ksection=>$section,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
     }
     if($option==1){
       $this->db->select('distinct(a.register_no)');
       $this->db->from('student a');
       $this->db->join('student_course_registration b','a.register_no=b.register_no');
       $this->db->join('mapping c','b.registration_id=c.registration_id');
       $this->db->where($data);
        $this->db->where_in('b.semester', $sem);
       $this->db->order_by('a.register_no asc,b.semester desc,b.subject_code asc');
       $query=$this->db->get();
     }else if($option==0){
       $this->db->select('distinct(a.register_no)');
       $this->db->from('student a');
       $this->db->join('student_course_registration b','a.register_no=b.register_no');
       $this->db->join('mapping c','b.registration_id=c.registration_id');
       $this->db->where($data);
      $this->db->where_in('b.semester', $sem);
      $this->db->limit(1);
       $this->db->order_by('a.register_no asc,b.semester desc,b.subject_code asc');
       $query=$this->db->get();
     }
    // var_dump($this->db->last_query());
     $studcount=$query->num_rows();
     if($query->num_rows() >0){
       $config = array(
          'protocol' => 'smtp',
          'smtp_host' => 'ssl://smtp.googlemail.com',
          'smtp_port' => 465,
          'smtp_user' => $sendmail,
          'smtp_pass' => 'guru@rayar',
          'mailtype'  => 'html',
          'charset'   => 'iso-8859-1'
      );
        $this->email->initialize($config);
        $i=1;
        if($section==NULL || $section=='' || $section=='all'){
            $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/regular/';
        }else{
             $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/regular/';
        }
      //  $regnos=array(201002006,201002043,201002304,193001110,203001098,203002105,203002802,205001306);
       foreach ($query->result() as $row) {
          if(!isset($_SESSION))  { session_start();  }
         $register_no   =$row->register_no;
		 // if(!in_array($register_no,$regnos)){
		 //  $this->db->select('distinct(a.register_no)');
     //   $this->db->from('student a');
     //   $this->db->join('student_course_registration b','a.register_no=b.register_no');
     //   $this->db->join('mapping c','b.registration_id=c.registration_id');
     //    $this->db->where(array('b.register_no'=>$register_no,'c.exam_registration_date'=>$cycle));
     //   $this->db->where_in('b.semester',array(1,2,3,4,5));
     //   $query4=$this->db->get();
		 // if($query4->num_rows()==0){

         $this->db->select("*");
         $this->db->where(array('register_no'=>$register_no,'status'=>2,'cycle'=>$cycle));
         $query2=$this->db->get('dummyno');
         if($query2->num_rows()==0){
           $message=$msgbody=$sbody=$pbody=$smail=$pmail='';
         $student       =$this->GM->get_student_info($register_no);
         $name          =$student['name'];
         $gender        =$student['gender'];
if(strtolower($gender)=='male'){
  $pbody='<p>Your Son <b>'.$name.'</b> '.$session.' End Semester Examination Result is attached here'.'</p>';
}else if(strtolower($gender)=='female'){
$pbody='<p>Your Daughter <b>'.$name.'</b> '.$session.' End Semester Examination Result is attached here'.'</p>';
}
$sbody='<p>Dear <b>'.$name.'</b>,</p>
          <p>Your '.$session.' End Semester Examination Result is attached here'.'</p>';

         if($option==1){
           $email         =$student['email'];
           $pemail        =$student['pemail'];
         }else if($option==0){
             $email='kovalank@ssn.edu.in';
             $pemail='kovalank@ssn.edu.in';
         }
                            $filename=$path.$register_no.'.pdf';
                             if(file_exists($filename)){
                                     $message='<html>
                                              <head>
                                              <title>'.$session.' End Semester Examination'.'</title>
                                              </head>
                                              <body>';

                                              $msgbody='<p>With Regards</p>
                                              <p>COE</p>
                                              </body>
                                              </html>';
                                              $smail=$message.$sbody.$msgbody;
                                              $pmail=$message.$pbody.$msgbody;
                         $subject=$session.' End Semester Examination Results';
                         $this->email->set_newline("\r\n");
                         $this->email->from('coeresults1@ssn.edu.in', 'COE'); // change it to yours
                         $this->email->to($email);// change it to yours
                         $this->email->subject($subject);
                         $this->email->set_mailtype('html');
                         $this->email->attach($filename);
                         $this->email->message($smail);
                          $time=date("d-m-Y h:i:sa");
                        // echo "<script>console.log('" .'Reg No: '.$register_no.'  Name: '.$name.'  email: '.$email.'</br>' . "');</script>";
                         //
                         if($this->email->send()) {
                          $this->db->select("*");
                          $this->db->where(array("register_no"=>$register_no,'result'=>1,'cycle'=>$cycle));
                          $query=$this->db->get('sent_results');
                          if($query->num_rows() ==1){
                            $this->db->set(array("status"=>1,"time"=>$time));
                            $this->db->where(array("register_no"=>$register_no,'result'=>1,'cycle'=>$cycle));
                            $this->db->update('sent_results');
                          }else{
                            $this->db->insert("sent_results",array("register_no"=>$register_no,'result'=>1,"status"=>1,'cycle'=>$cycle,"time"=>$time));
                          }
                           $sent++;
                          } else {
                            $this->db->select("*");
                            $this->db->where(array("register_no"=>$register_no,'result'=>1,'cycle'=>$cycle));
                            $query=$this->db->get('sent_results');
                            if($query->num_rows() ==0){
                                $this->db->insert("sent_results",array("register_no"=>$register_no,'result'=>1,"status"=>0,'cycle'=>$cycle,"time"=>$time));
                            }
                         }
                      if($pemail !='' && $pemail !=NULL){
                         $subject=$session.' End Semester Examination Results';
                         $this->email->set_newline("\r\n");
                         $this->email->from('coeresults1@ssn.edu.in', 'COE'); // change it to yours
                         $this->email->to($pemail);// change it to yours
                         $this->email->subject($subject);
                         $this->email->set_mailtype('html');
                         $this->email->attach($filename);
                         $this->email->message($pmail);
                          $this->email->send();
                       }
                          $this->email->clear(TRUE);
                          $progress =round(($i/$studcount) * 100);
                            $i++;
                            if($section==null || $section=='' || $section=='all'){
                                $data=array('program'=>$program,'batch'=>$batch);
                            }else{
                                  $data=array('program'=>$program,'batch'=>$batch,'section'=>$section);
                            }
                            $this->db->set(array('progress'=>$progress,'msg'=>$i.' out of '.$studcount.' mail has sent'));
                            $this->db->where($data);
                            $this->db->update('progress_regular_results');
                          sleep(0);
                        session_write_close();
                      }
                    }
     		    // }//except sem loop ends
     	       // }//malpractise loop end
                 }
            $this->db->set(array('progress'=>$progress,'msg'=>'Mail has sent!'));
            $this->db->where($data);
            $this->db->update('progress_regular_results');
         if($sent>0){
           if($section==NULL || $section=='' || $section=='all'){
             $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
           }else{
               $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
           }
           $this->db->set('status',1);
           $this->db->where($udata);
           $this->db->update('result_regular');
           return array('result'=>true,'msg'=>$sent.' Students results has sent successfully!');
         }else{
           return array('result'=>false,'msg'=>'Sorry!.Failed to send result');
         }
       }else{
         return array('result'=>false,'msg'=>'Sorry!.No Result found in this session');
       }
   }
      public function revaluation_results_pdf($program,$batch,$section,$sem,$status,$cycle,$option){
        if($status==0){
          if($section==NULL || $section=='' || $section=='all'){
            $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
          }else{
              $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
          }
          $this->db->set('pdf',0);
          $this->db->where($udata);
          $this->db->update('result_revaluation');
          return array('result'=>true,'msg'=>'PDF generation disabled !');
        }
        $_SESSION['student_result']=FALSE;
          $_SESSION['student_reval_result']=TRUE;
        $_SESSION['absentees_statement']=FALSE;
        $_SESSION['daywise_abstract_statement']=FALSE;
        $_SESSION['consolidated_absentees_statement']=FALSE;
        $_SESSION['despatch_answer_packets']=FALSE;
            $_SESSION['central_valuation']=FALSE;
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
        require(APPPATH .'plugins/fpdf.php');
        require(APPPATH .'plugins/mc_table.php');
        require(APPPATH .'plugins/rotate.php');
        require(APPPATH .'plugins/pdf0.php');
        //$pdf = new PDF('P', 'mm','A4');
       if(strtolower(date("M", strtotime($cycle)))=='may') {
         $month='April / May' ;$mon2='AprilMay';
       }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
         $month='November / December';$mon2='NovDec';
       }
       $year  = date("Y", strtotime($cycle));
       $session  = $month.' '.$year;
       $session2  = $month.' '.$year;
       $session3=$mon2.' '.$year;
       $sent=0;



        $regno='3122'.substr($batch,-2).$program;
      $this->db->select('max(b.semester) as sem');
      $this->db->from('student_course_registration b');
      $this->db->join('mapping c','b.registration_id=c.registration_id');
      $this->db->where(array('c.exam_registration_date'=>$cycle));
      $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
     $this->db->where('b.semester is NOT NULL');
      $query2=$this->db->get();
   if($query2->row()->sem ==NULL || $query2->row()->sem ==''){
        $regno=substr($batch,-2).$program;
        $this->db->select('max(b.semester) as sem');
        $this->db->from('student_course_registration b');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
        $this->db->where(array('c.exam_registration_date'=>$cycle));
        $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
       $this->db->where('b.semester is NOT NULL');
         $query2=$this->db->get();
      }
       $maxsem=$query2->row()->sem;
       if($maxsem==1){
         if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
       }else if($maxsem==2){
         if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
       }else{
         $ksection='a.section';
       }

   if($section==NULL || $section=='' || $section=='all'){
     $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,'b.cycle'=>$cycle,'a.status'=>'active');
   }else{
     $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,$ksection=>$section,'b.cycle'=>$cycle,'a.status'=>'active');
   }
   //    switch($maxsem){
   //      case 1: $sem = 'I'; break;
   //      case 2: $sem = 'II'; break;
   //      case 3:$sem = 'III'; break;
   //      case 4: $sem = 'IV'; break;
   //      case 5: $sem = 'V'; break;
   //      case 6:$sem = 'VI';break;
   //      case 7: $sem = 'VII'; break;
   //      case 8:$sem = 'VIII';break;
   //    }
      if($section==NULL || $section=='' || $section=='all'){
          $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/revaluation';
      }else{
           $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/revaluation';
      }
        $this->db->select('distinct(a.register_no)');
        $this->db->from('student a');
        $this->db->join('revaluation_results b','a.register_no=b.register_no');
        $this->db->where_in('b.semester', $sem);
        $this->db->where($data);
        $this->db->order_by('a.register_no asc,b.semester desc,b.subject_code asc');
        $query=$this->db->get();
        $studcount=$query->num_rows();
        if($query->num_rows() >0){
          $i=1;
          foreach ($query->result() as $row) {
              // if(!isset($_SESSION))  { session_start();  }
            $register_no   =$row->register_no;
            $student       =$this->GM->get_student_info($register_no);
            $name          =$student['name'];
            $regulation    =$student['regulation'];
            //$email         =$student['email'];
                $this->db->select('a.subject_code,a.subject_name,b.semester,b.result');
                $this->db->from('subject a');
                $this->db->join('revaluation_results b','a.subject_code=b.subject_code');
                $this->db->where(array('b.register_no'=>$register_no,'b.cycle'=>$cycle));
                $this->db->order_by('b.semester desc,b.subject_code asc');
                $query3=$this->db->get();
               if($query3->num_rows() >0){
                  ob_start();
                 $pdf = new PDF('P', 'mm','A4');
                 $pdf->SetMargins(6, 2, 6, 2);
                 $pdf->AliasNbPages();
                 $new_page=TRUE;
                 $sno=1;
                 foreach ($query3->result() as $row2) {
                             if($new_page) {
                             $new_page = false;
                             $pdf->AddPage();
                           //  $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 12, 22, 17);
                             $pdf->SetY(6);
                             $pdf->SetFont('Times', 'B', 15);
                             $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                             $pdf->Ln(6);
                             $pdf->SetFont('Times', '', 12);
                             $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                             $pdf->Ln(10);
                             $pdf->SetFont('Times', 'B', 14);
                             $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                             $pdf->Ln(8);
                             $pdf->SetFont('Times', 'B', 13);
                             $pdf->Cell(0, 10, 'Provisional Revaluation Result of '.$session2.' End Semester Examinations', 0, 0, 'C');
                              // $pdf->Cell(0, 10, 'Provisional Results of '.$session2.' End Semester Examinations(Revised)', 0, 0, 'C');
                             $pdf->Ln(15);
                             $pdf->SetX(30);
                             $pdf->SetFont('Times', '', 11);
                             $pdf->SetWidths(array(50,100));
                             $pdf->SetAligns(array('L','L'));
                             $pdf->Row(array('Degree & Branch',$student['dept']));
                             // $pdf->SetX(30);
                             // $pdf->SetFont('Times', '', 11);
                             // $pdf->SetWidths(array(50,100));
                             // $pdf->SetAligns(array('L','L'));
                             // $pdf->Row(array('Semester',$sem));
                             $pdf->SetX(30);
                             $pdf->SetFont('Times', '', 11);
                             $pdf->SetWidths(array(50,100));
                             $pdf->SetAligns(array('L','L'));
                             $pdf->Row(array('Register Number',$register_no));
                             $pdf->SetX(30);
                             $pdf->SetFont('Times', '', 11);
                             $pdf->SetWidths(array(50,100));
                             $pdf->SetAligns(array('L','L'));
                             $pdf->Row(array('Name',$student['name']));
                             $pdf->Ln(10);
                             $pdf->SetX(10);
                             $pdf->SetFont('Times', 'B', 11);
                             $pdf->SetWidths(array(12,20,25,118,15));
                             $pdf->SetAligns(array('C','C','C','C','C'));
                             $pdf->Row(array('S.No.','Semester','Subject Code','Subject Name','Grade'));
                           }
                      $subject_code  =$row2->subject_code;
                      $subject_name  =$row2->subject_name;
                      $semester      =$row2->semester;
                      $grade         =$row2->result;
                      if($regulation >=2021){
                        if($grade=='RA'){
                          $grade='U';
                        }
                      }
                      $pdf->SetX(10);
                      $pdf->SetFont('Times', '', 11);
                     $pdf->SetWidths(array(12,20,25,118,15));
                      $pdf->SetAligns(array('C','C','C','L','C'));
                      $pdf->Row(array($sno++,$semester,$subject_code,$subject_name,$grade));
                      if($pdf->GetY() >225){
                        $new_page=TRUE;
                      }
                 }
                                ob_end_clean();
                               if (!is_dir($path)) {
                                 mkdir($path, 0777, TRUE);
                                }
                               $filename=$path.'/'.$register_no.'.pdf';
                                $pdf->Output($filename,'F');
                                   if (ob_get_contents()) ob_end_clean();
                }
                if(file_exists($filename)){
                  //echo $filename.'</br>';
                $sent++;
                }
            }
            if($sent>0){
              if($section==NULL || $section=='' || $section=='all'){
                $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
              }else{
                  $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
              }
              $this->db->set('pdf',1);
              $this->db->where($udata);
              $this->db->update('result_revaluation');
              return array('result'=>true,'msg'=>$sent.' PDFs generated successfully!');
            }else{
              return array('result'=>false,'msg'=>'Sorry!.Failed to generate PDFs');
            }
          }else{
            ob_end_clean();
            return array('result'=>false,'msg'=>'Sorry!.No Result found in this Session');
             if (ob_get_contents()) ob_end_clean();
          }
      }
      public function revaluation_results_publish($program,$batch,$section,$sem,$status,$cycle,$option){
        if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
        $this->db->select('max(year_of_joining) as batch');
        $this->db->where('program',$program);
        $mbatch=$this->db->get('student');
        $maxbatch=$mbatch->row()->batch;
        if($maxbatch==$batch){
            $sendmail='coeresults1@ssn.edu.in';
        }else if($maxbatch-1==$batch){
            $sendmail='coeresults2@ssn.edu.in';
        }else if($maxbatch-2==$batch){
            $sendmail='coeresults3@ssn.edu.in';
        }else {
            $sendmail='coeresults4@ssn.edu.in';
        }
        }else{
        $sendmail='coeresults5@ssn.edu.in';
       }
        if($status==0){
          if($section==NULL || $section=='' || $section=='all'){
            $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
          }else{
              $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
          }
          $this->db->set('status',0);
          $this->db->where($udata);
          $this->db->update('result_revaluation');
          return array('result'=>true,'msg'=>'Result Unpublished!');
        }
       if(strtolower(date("M", strtotime($cycle)))=='may') {
         $month='April / May' ;$mon2='AprilMay';
       }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
         $month='November / December';$mon2='NovDec';
       }
       $year  = date("Y", strtotime($cycle));
       $session  = $month.' '.$year;
       $session3=$mon2.' '.$year;
       $sent=0;

               $regno='3122'.substr($batch,-2).$program;
             $this->db->select('max(b.semester) as sem');
             $this->db->from('student_course_registration b');
             $this->db->join('mapping c','b.registration_id=c.registration_id');
             $this->db->where(array('c.exam_registration_date'=>$cycle));
             $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
            $this->db->where('b.semester is NOT NULL');
             $query2=$this->db->get();
          if($query2->row()->sem ==NULL || $query2->row()->sem ==''){
               $regno=substr($batch,-2).$program;
               $this->db->select('max(b.semester) as sem');
               $this->db->from('student_course_registration b');
               $this->db->join('mapping c','b.registration_id=c.registration_id');
               $this->db->where(array('c.exam_registration_date'=>$cycle));
               $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
              $this->db->where('b.semester is NOT NULL');
                $query2=$this->db->get();
             }
              $maxsem=$query2->row()->sem;
              if($maxsem==1){
                if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
              }else if($maxsem==2){
                if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
              }else{
                $ksection='a.section';
              }
        if($section==NULL || $section=='' || $section=='all'){
          $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,'b.cycle'=>$cycle,'a.status'=>'active');
        }else{
          $data=array('a.program'=>$program,'a.year_of_joining'=>$batch,$ksection=>$section,'b.cycle'=>$cycle,'a.status'=>'active');
        }
        if($option==1){
          $this->db->select('distinct(a.register_no)');
          $this->db->from('student a');
          $this->db->join('revaluation_results b','a.register_no=b.register_no');
          $this->db->where($data);
           $this->db->where_in('b.semester', $sem);
          $this->db->order_by('a.register_no asc,b.semester desc,b.subject_code asc');
          $query=$this->db->get();
        }else if($option==0){
          $this->db->select('distinct(a.register_no)');
          $this->db->from('student a');
          $this->db->join('revaluation_results b','a.register_no=b.register_no');
          $this->db->where($data);
          $this->db->where_in('b.semester', $sem);
          $this->db->limit(1);
          $this->db->order_by('a.register_no asc,b.semester desc,b.subject_code asc');
          $query=$this->db->get();
        }
        $studcount=$query->num_rows();
        if($query->num_rows() >0){
          $config = array(
             'protocol' => 'smtp',
             'smtp_host' => 'ssl://smtp.googlemail.com',
             'smtp_port' => 465,
             'smtp_user' => $sendmail,
             'smtp_pass' => 'guru@rayar',
             'mailtype'  => 'html',
             'charset'   => 'iso-8859-1'
         );
           $this->email->initialize($config);
           if($section==NULL || $section=='' || $section=='all'){
               $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/revaluation/';
           }else{
                $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/revaluation/';
           }
           $i=1;
          foreach ($query->result() as $row) {
             if(!isset($_SESSION))  { session_start();  }
            $message=$msgbody=$sbody=$pbody=$smail=$pmail='';
            $register_no   =$row->register_no;
            $this->db->select("*");
            $this->db->where(array('register_no'=>$register_no,'status'=>2,'cycle'=>$cycle));
            $query2=$this->db->get('dummyno');
            if($query2->num_rows()==0){
          $student       =$this->GM->get_student_info($register_no);
          $name          =$student['name'];
          $gender        =$student['gender'];

 if(strtolower($gender)=='male'){
   $pbody='<p>Your Son <b>'.$name.'</b> '.$session.' Revaluation Result is attached here'.'</p>';
 }else if(strtolower($gender)=='female'){
 $pbody='<p>Your Daughter <b>'.$name.'</b> '.$session.' Revaluation Result is attached here'.'</p>';
 }
 $sbody='<p>Dear <b>'.$name.'</b>,</p>
           <p>Your '.$session.' Revaluation Result is attached here'.'</p>';

            if($option==1){
              $email         =$student['email'];
              $pemail        =$student['pemail'];
            }else if($option==0){
                $email='kovalank@ssn.edu.in';
                $pemail='kovalank@ssn.edu.in';
            }
        //
                               $filename=$path.$register_no.'.pdf';
                               if(file_exists($filename)){
                                 $message='<html>
                                                <head>
                                                <title>'.$session.' Revaluation Results'.'</title>
                                                </head>
                                                <body>';
                                                $msgbody='<p>With Regards</p>
                                                <p>COE</p>
                                                </body>
                                                </html>';
                                                $smail=$message.$sbody.$msgbody;
                                                $pmail=$message.$pbody.$msgbody;
                           $subject=$session.' Revaluation Results';
                           $this->email->set_newline("\r\n");
                           $this->email->from('coeresults1@ssn.edu.in', 'COE'); // change it to yours
                           $this->email->to($email);// change it to yours
                           $this->email->subject($subject);
                           $this->email->set_mailtype('html');
                           $this->email->attach($filename);
                           $this->email->message($smail);
                            $time=date("d-m-Y h:i:sa");
                           if($this->email->send()) {
                            $this->db->select("*");
                            $this->db->where(array("register_no"=>$register_no,'result'=>1,'cycle'=>$cycle));
                            $query=$this->db->get('sent_results_reval');
                            if($query->num_rows() ==1){
                              $this->db->set(array("status"=>1,"time"=>$time));
                              $this->db->where(array("register_no"=>$register_no,'result'=>1,'cycle'=>$cycle));
                              $this->db->update('sent_results_reval');
                            }else{
                              $this->db->insert("sent_results_reval",array("register_no"=>$register_no,'result'=>1,"status"=>1,'cycle'=>$cycle,"time"=>$time));
                            }
                             $sent++;
                            } else {
                              $this->db->select("*");
                              $this->db->where(array("register_no"=>$register_no,'result'=>1,'cycle'=>$cycle));
                              $query=$this->db->get('sent_results_reval');
                              if($query->num_rows() ==0){
                                  $this->db->insert("sent_results_reval",array("register_no"=>$register_no,'result'=>1,"status"=>0,'cycle'=>$cycle,"time"=>$time));
                              }
                           }
                             if($pemail !='' && $pemail !=NULL){
                               $subject=$session.' Revaluation Results';
                               $this->email->set_newline("\r\n");
                               $this->email->from('coeresults1@ssn.edu.in', 'COE'); // change it to yours
                               $this->email->to($pemail);// change it to yours
                               $this->email->subject($subject);
                               $this->email->set_mailtype('html');
                               $this->email->attach($filename);
                               $this->email->message($pmail);
                               $this->email->send();
                             }
                            $this->email->clear(TRUE);
                            $progress =round(($i/$studcount) * 100);
                              $i++;
                              if($section==null || $section=='' || $section=='all'){
                                  $data=array('program'=>$program,'batch'=>$batch);
                              }else{
                                    $data=array('program'=>$program,'batch'=>$batch,'section'=>$section);
                              }
                              $this->db->set(array('progress'=>$progress,'msg'=>$i.' out of '.$studcount.' mail has sent'));
                              $this->db->where($data);
                              $this->db->update('progress_revaluation_results');
                            sleep(0);
                          session_write_close();
                   }
                  }
               }
               $this->db->set(array('progress'=>$progress,'msg'=>'Mail has sent!'));
               $this->db->where($data);
               $this->db->update('progress_revaluation_results');
            if($sent>0){
              if($section==NULL || $section=='' || $section=='all'){
                $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
              }else{
                  $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
              }
              $this->db->set('status',1);
              $this->db->where($udata);
              $this->db->update('result_revaluation');
              return array('result'=>true,'msg'=>$sent.' Students results has sent successfully!');
            }else{
              return array('result'=>false,'msg'=>'Sorry!.Failed to send result');
            }
          }else{
            return array('result'=>false,'msg'=>'Sorry!.No Result found in this session');
          }
      }
   public function get_send_result_pdf($cycle,$register_no){
     ob_start();
     $_SESSION['student_result']=TRUE;
     $_SESSION['student_reval_result']=FALSE;
     $_SESSION['absentees_statement']=FALSE;
     $_SESSION['daywise_abstract_statement']=FALSE;
     $_SESSION['consolidated_absentees_statement']=FALSE;
     $_SESSION['despatch_answer_packets']=FALSE;
         $_SESSION['central_valuation']=FALSE;
     define('FPDF_FONTPATH',APPPATH .'plugins/font/');
     require(APPPATH .'plugins/fpdf.php');
     require(APPPATH .'plugins/mc_table.php');
     require(APPPATH .'plugins/rotate.php');
     require(APPPATH .'plugins/pdf0.php');
     $pdf = new PDF('P', 'mm','A4');
    if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May' ;$mon2='AprilMay';
    if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November / December';$mon2='NovDec';
    $year  = date("Y", strtotime($cycle));
    $session2  = $month.' '.$year;
    $session3=$mon2.' '.$year;
  //  $pdf->SetTitle($session2.' End Semester Results');
    $pdf->SetMargins(6, 2, 6, 2);
     $pdf->AliasNbPages();
     $student       =$this->GM->get_student_info($register_no);
   $this->db->select('max(b.semester) as sem');
   $this->db->from('student_course_registration b');
   $this->db->join('mapping c','b.registration_id=c.registration_id');
   $this->db->where(array('b.register_no'=>$register_no,'c.exam_registration_date'=>$cycle));
   $query=$this->db->get();
   if($query->num_rows() >0){
     $maxsem=$query->row()->sem;
   }
   switch($maxsem){
     case 1: $sem = 'I'; break;
     case 2: $sem = 'II'; break;
     case 3:$sem = 'III'; break;
     case 4: $sem = 'IV'; break;
     case 5: $sem = 'V'; break;
     case 6:$sem = 'VI';break;
     case 7: $sem = 'VII'; break;
     case 8:$sem = 'VIII';break;
   }
   $this->db->select('a.subject_code,a.subject_name,b.semester,d.grade');
   $this->db->from('subject a');
   $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
   $this->db->join('mapping c','b.registration_id=c.registration_id');
   $this->db->join('marks d','c.dummyno=d.dummyno');
   $this->db->where(array('b.register_no'=>$register_no,'c.exam_registration_date'=>$cycle));
   $this->db->where_not_in('a.type',array('online course','online','vac'));
   $this->db->order_by('b.semester desc,b.subject_code asc');
   $query2=$this->db->get();
  if($query2->num_rows() >0){
    $sno=1;
      $new_page=TRUE;
    foreach ($query2->result() as $row2) {
                if($new_page) {
                $new_page = false;
                $pdf->AddPage();
                $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 12, 22, 17);
                $pdf->SetY(6);
                $pdf->SetFont('Arial', 'B', 15);
                $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                $pdf->Ln(6);
                $pdf->SetFont('Arial', '', 12);
                $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                $pdf->Ln(10);
                $pdf->SetFont('Arial', 'B', 14);
                $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                $pdf->Ln(8);
                $pdf->SetFont('Arial', 'B', 13);
                $pdf->Cell(0, 10, 'Provisional Result of '.$session2.' End Semester Examinations', 0, 0, 'C');
                $pdf->Ln(15);
                $pdf->SetX(30);
                $pdf->SetFont('Arial', '', 11);
                $pdf->SetWidths(array(50,100));
                $pdf->SetAligns(array('L','C'));
                $pdf->Row(array('Degree & Branch',$student['dept']));
                $pdf->SetX(30);
                $pdf->SetFont('Arial', '', 11);
                $pdf->SetWidths(array(50,100));
                $pdf->SetAligns(array('L','C'));
                $pdf->Row(array('Semester',$sem));
                $pdf->SetX(30);
                $pdf->SetFont('Arial', '', 11);
                $pdf->SetWidths(array(50,100));
                $pdf->SetAligns(array('L','C'));
                $pdf->Row(array('Register Number',$register_no));
                $pdf->SetX(30);
                $pdf->SetFont('Arial', '', 11);
                $pdf->SetWidths(array(50,100));
                $pdf->SetAligns(array('L','C'));
                $pdf->Row(array('Name',$student['name']));
                $pdf->Ln(10);
                $pdf->SetX(8);
                $pdf->SetFont('Arial', 'B', 11);
                $pdf->SetWidths(array(12,30,132,20));
                $pdf->SetAligns(array('C','C','C','C'));
                $pdf->Row(array('S.No.','Subject Code','Subject Name','Grade'));
              }
         $subject_code  =$row2->subject_code;
         $subject_name  =$row2->subject_name;
         $semester      =$row2->semester;
         $grade         =$row2->grade;
         $pdf->SetX(8);
         $pdf->SetFont('Arial', '', 11);
         $pdf->SetWidths(array(12,30,132,20));
         $pdf->SetAligns(array('C','C','L','C'));
         $pdf->Row(array($sno++,$subject_code,$subject_name,$grade));
         if($pdf->GetY() >235){
           $new_page=TRUE;
         }
    }
   }
        ob_end_clean();
        $path='C:/wamp64/www/internal/results/'.$session3.'/'.'regular/'.'sem '.$maxsem;
        if (!is_dir($path)) {
          mkdir($path, 0777, TRUE);
         }
   $filename=$path.'/'.$register_no.'.pdf';
    $pdf->Output($filename,'F');
      return $filename;
    ob_end_flush();
   }
   public function publish_cat_marks($regulation,$program,$batch,$section, $cat,$status)
   {
        if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
        $this->db->select('max(year_of_joining) as batch');
        $this->db->where('program',$program);
        $mbatch=$this->db->get('student');
        $maxbatch=$mbatch->row()->batch;
        if($maxbatch==$batch){
            $sendmail='catmarks1@ssn.edu.in';
        }else if($maxbatch-1==$batch){
            $sendmail='catmarks2@ssn.edu.in';
        }else if($maxbatch-2==$batch){
            $sendmail='catmarks3@ssn.edu.in';
        }else if($maxbatch-3==$batch){
            $sendmail='catmarks4@ssn.edu.in';
        }
        }else{
        $sendmail='catmarks5@ssn.edu.in';
       }
        $cycle=$this->session->userdata('cycle');
        if($cat=='cat1'){
          $c='Continuos Assessment Test 1';
            $cat2=1;
        }else if($cat=='cat2'){
            $c='Continuos Assessment Test 2';
            $cat2=2;
        }else if($cat=='cat3'){
          $c='Continuos Assessment Test 3';
            $cat2=3;
        }
       if($status==0){
         if($section==NULL || $section=='' || $section=='all'){
           $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
         }else{
             $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
         }
         $this->db->set($cat,0);
         $this->db->where($udata);
         $this->db->update('publish_cat_marks');
         return array('result'=>true,'msg'=>$c.' disabled!');
       }
      if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May' ;$mon2='AprilMay';
      if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November / December';$mon2='NovDec';
      $year  = date("Y", strtotime($cycle));
      $session  = $month.' '.$year;
      $session3=$mon2.' '.$year;
      $sent=0;

              $regno='3122'.substr($batch,-2).$program;
            $this->db->select('max(b.semester) as sem');
            $this->db->from('student_course_registration b');
            $this->db->join('mapping c','b.registration_id=c.registration_id');
            $this->db->where(array('c.exam_registration_date'=>$cycle));
            $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
           $this->db->where('b.semester is NOT NULL');
            $query2=$this->db->get();
         if($query2->row()->sem ==NULL || $query2->row()->sem ==''){
              $regno=substr($batch,-2).$program;
              $this->db->select('max(b.semester) as sem');
              $this->db->from('student_course_registration b');
              $this->db->join('mapping c','b.registration_id=c.registration_id');
              $this->db->where(array('c.exam_registration_date'=>$cycle));
              $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
             $this->db->where('b.semester is NOT NULL');
               $query2=$this->db->get();
            }
             $maxsem=$query2->row()->sem;
             if($maxsem==1){
               if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
                 $ksection='section';
                }else{
                   $ksection='section_I';
         }
             }else if($maxsem==2){
               if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
         $ksection='section';
       }else{
          $ksection='section_II';
        }
             }else{
               $ksection='section';
             }
       if($section==NULL || $section=='' || $section=='all'){
         $data=array('program'=>$program,'year_of_joining'=>$batch,'status'=>'active');
       }else{
         $data=array('program'=>$program,'year_of_joining'=>$batch,$ksection=>$section,'status'=>'active');
       }
       $regno='3122'.substr($batch,-2).$program;
       $this->db->select('max(b.semester) as sem');
       $this->db->from('student_course_registration b');
       $this->db->join('mapping c','b.registration_id=c.registration_id');
       $this->db->where(array('c.exam_registration_date'=>$cycle));
       $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
       $this->db->where('b.semester is NOT NULL');
       $sql=$this->db->get();
         $maxsem=$sql->row()->sem;
      if($maxsem=='' || $maxsem==NULL){
         $regno=substr($batch,-2).$program;
         $this->db->select('max(b.semester) as sem');
         $this->db->from('student_course_registration b');
         $this->db->join('mapping c','b.registration_id=c.registration_id');
         $this->db->where(array('c.exam_registration_date'=>$cycle));
         $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
         $this->db->where('b.semester is NOT NULL');
         $sql=$this->db->get();
         $maxsem=$sql->row()->sem;
       }
       switch($maxsem){
         case 1: $sem = 'I'; break;
         case 2: $sem = 'II'; break;
         case 3:$sem = 'III'; break;
         case 4: $sem = 'IV'; break;
         case 5: $sem = 'V'; break;
         case 6:$sem = 'VI';break;
         case 7: $sem = 'VII'; break;
         case 8:$sem = 'VIII';break;
       }
       $branch=$this->GM->get_branch_info($program,$regulation);
       $this->db->select('register_no,name,gender,digital_id,emailid,pemailid');
       $this->db->from('student');
       $this->db->where($data);
       $this->db->order_by('register_no');
      //$this->db->limit(1);
       $query=$this->db->get();
       $studcount=$query->num_rows();
       if($query->num_rows() >0){
         $config = array(
            'protocol' => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_port' => 465,
            'smtp_user' => $sendmail,
            'smtp_pass' => 'guru@rayar',
            'mailtype'  => 'html',
            'charset'   => 'iso-8859-1'
        );
          $this->email->initialize($config);
          $i=1;
        // $_SESSION['progress'] = array();
         foreach ($query->result() as $row) {
           if(!isset($_SESSION))  { session_start();  }
           $table=$message=$msgbody=$sbody=$pbody=$smail=$pmail='';
             $sno=1;
             $progress=0;
           $register_no   =$row->register_no;
           $name          =$row->name;
           $digital_id    = $row->digital_id;
            $email         =$row->emailid;
            $pemail        =$row->pemailid;
            $gender        =$row->gender;
        //  $email='kovalank@ssn.edu.in';
          //  $pemail='kovalank@ssn.edu.in';
        if(strtolower($gender)=='male'){
          $pbody='<p>Your Son <b>'.$name.'</b> '.$c.' Marks Statement '.' - '.$session.' is attached here'.'</p>';
        }else if(strtolower($gender)=='female'){
          $pbody='<p>Your Daughter <b>'.$name.'</b> '.$c.' Marks Statement '.' - '.$session.' is attached here'.'</p>';
        }
        $sbody='<p>Dear <b>'.$name.'</b>,</p>
                  <p>Your '.$c.' Marks Statement '.' - '.$session.' is attached here'.'</p>';

                   $message='<html>
                           <head>
                           <title>'.$c.' Marks Statement '.' - '.$session.'</title>
                           </head>
                           <body>';
                    $msgbody= '<table border="1" style="border-collapse:collapse;" cellspacing="0" cellpadding="5"> ';
                    $msgbody .= '<tr style="border-left-style:hidden;border-right-style:hidden;border-top-style:hidden;"><td colspan="5" style="text-align:center;" cellpadding="1">
                                  <p><h2><strong>Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110</strong></h2></p>
                                  <p><h4><strong>(An Autonomous Institution, Affiliated to Anna University, Chennai)</h4></p>
                                  <p><h3><strong>Office of the Controller of Examinations</strong></h3</p></br>
                                  <p><h3><strong>'.$c.' Marks Statement '.' - '.$session.'</strong></h3>
                                  </td></tr>';
                    $msgbody .= '<tr><td style="background: #eee;" colspan="2" style="text-align:left">Register Number</td><td colspan="3" style="text-align:left">'.$register_no.'</td></tr>';
                    $msgbody .= '<tr><td style="background: #eee;"colspan="2" style="text-align:left">Name</td><td colspan="3" style="text-align:left">'.$name.'</td></tr>';
                    $msgbody .= '<tr><td style="background: #eee;"colspan="2" style="text-align:left">Digital ID</td><td colspan="3" style="text-align:left">'.$digital_id.'</td></tr>';
                    $msgbody .= '<tr><td  style="background: #eee;"colspan="2" style="text-align:left">Degree & Branch</td><td colspan="3" style="text-align:left">'.$branch['degree'].' '.$branch['programname'].'</td></tr>';
                    $msgbody .= '<tr><td style="background: #eee;" colspan="2" style="text-align:left">Semester</td><td colspan="3" style="text-align:left">'.$sem.'</td></tr>';
                  //  $message .= '<tr><td colspan="5"style="border-left-style:none;border-right-style:none;"></td></tr>';
                    $msgbody .= '<tr style="background: #ffebee;">';
                    $msgbody .= '<th>S.No.</th>';
                    $msgbody .= '<th>Course Code</th>';
                    $msgbody .= '<th>Course Name</th>';
                    $msgbody .= '<th>Marks(100)</th>';
                    $msgbody .= '<th>Attendance %</th>';
                    $msgbody .= '</tr>';
                    if($section==NULL || $section=='' || $section=='all'){
                      $fdata=array('b.program'=>$program,'b.batch'=>$batch,'b.cycle'=>$cycle);
                    }else{
                        $fdata=array('b.program'=>$program,'b.batch'=>$batch,'b.section'=>$section,'b.cycle'=>$cycle);
                    }
                    $this->db->select('b.markid,b.program,b.batch,b.section,b.regulation,b.sem,b.subcode,b.subtype,b.staffid,a.subject_name,a.type');
                    $this->db->from('subject a');
                    $this->db->join('sublink b','a.subject_code=b.subcode');
                    $this->db->where($fdata);
                    $this->db->where_not_in('a.type',array('lab','project'));
                    $this->db->order_by('b.subcode');
                    $sql1=$this->db->get();
                    if($sql1->num_rows() >0){
                    foreach ($sql1->result() as $row1) {
                      $markid=$row1->markid;
                      $subject_code =$row1->subcode;
                      $batch=$row1->batch;
                      $regulation=$row1->regulation;
                      $section=$row1->section;
                      $program=$row1->program;
                      $subname=$row1->subject_name;
                      $staffid=$row1->staffid;
                      $subtype=$row1->type;
                      $mark='';
                      $attendance='';
                                 if($row1->subtype==1){
                                   $this->db->select('register_no');
                                   $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subject_code,'registration_date'=>$cycle,'staffid'=>$staffid));
                                    $query4=  $this->db->get('student_course_registration');
                                 }else{
                                   $this->db->select('register_no');
                                   $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subject_code,'registration_date'=>$cycle));
                                    $query4=  $this->db->get('student_course_registration');
                                 }
                                 if($query4->num_rows() >0){
                                 if($regulation==2018){
                                  if(strtolower($subtype)=='theory' || strtolower($subtype)=='ncc'){
                                    $this->db->select('gtotal,attper');
                                    $this->db->where(array('markid'=>$markid,'cat'=>$cat2,'register_no'=>$register_no,'cycle'=>$cycle));
                                    $query2=$this->db->get('internal_marks_r2018');
                                  }else{
                                    $this->db->select('gtotal,attper');
                                    $this->db->where(array('markid'=>$markid,'cat'=>$cat2,'register_no'=>$register_no,'cycle'=>$cycle));
                                    $query2=$this->db->get('internal_marks_general');
                                    if($query2->num_rows() ==0){
                                      $this->db->select('gtotal,attper');
                                      $this->db->where(array('markid'=>$markid,'cat'=>4,'register_no'=>$register_no,'cycle'=>$cycle));
                                      $query2=$this->db->get('internal_marks_general');
                                    }
                                  }
                                 }else if($regulation >=2021){
                                   if(strtolower($subtype)=='theory' || strtolower($subtype)=='ncc'){
                                     if($subject_code=='UGE2177' || $subject_code=='UGE3176'){

                                       $this->db->select('gtotal,attper');
                                       $this->db->where(array('markid'=>$markid,'cat'=>$cat2,'register_no'=>$register_no,'cycle'=>$cycle));
                                      $query2= $this->db->get('internal_marks_eg');
                                     }else{


                                                  $this->db->select('gtotal,attper');
                                                $this->db->where(array('markid'=>$markid,'cat'=>$cat2,'register_no'=>$register_no,'cycle'=>$cycle));

                                              if ($regulation >= 2021 && $regulation <= 2023) {
                                              $query2=$this->db->get('internal_marks_r2021');
                                                }else if($regulation >= 2024){
                                                if($cycle >= '2025-11-01'){
                                                    $query2=$this->db->get('internal_marks_r2025');
                                                }else{
                                              $query2=$this->db->get('internal_marks_r2021');
                                                }

                                              }else if($regulation >= 2025){
                                                $query2=$this->db->get('internal_marks_r2025');
                                              }
                                     }
                                   }else{
                                     $this->db->select('gtotal,attper');
                                     $this->db->where(array('markid'=>$markid,'cat'=>$cat2,'register_no'=>$register_no,'cycle'=>$cycle));
                                     $query2=$this->db->get('internal_marks_general');
                                      if($query2->num_rows() ==0){
                                        $this->db->select('gtotal,attper');
                                        $this->db->where(array('markid'=>$markid,'cat'=>3,'register_no'=>$register_no,'cycle'=>$cycle));
                                        $query2=$this->db->get('internal_marks_general');
                                      }
                                   }
                                 }
                             if($query2->num_rows() ==1){
                                $row2=$query2->row();
                                if(is_numeric($row2->gtotal)){
                                   $mark=$row2->gtotal *2;
                                }else{
                                   $mark=$row2->gtotal;
                                }
                                 $attendance=$row2->attper;
                               }
                               $table.='<tr>';
                               $table.='<td  style="text-align:center">'.$sno++.'</td>';
                               $table.='<td  style="text-align:center">'.$subject_code.'</td>';
                               $table.='<td  style="text-align:left">'.$subname.'</td>';
                               $table.='<td  style="text-align:center">'.$mark.'</td>';
                                $table.='<td  style="text-align:center">'.$attendance.'</td>';
                               $table.='</tr>';
                             }
                    }
                 }
                    $msgbody .= $table;
                    $msgbody .= "</table></br>";
                    $msgbody.='<p>For any corrections, contact the respective faculty handling the class.</p>';

                    $smail=$message.$sbody.$msgbody;
                    $smail.='<p>With Regards</p><p>COE</p></body></html>';

                    $pmail=$message.$pbody.$msgbody;
                    $pmail.='<p>With Regards</p><p>COE</p></body></html>';

                           $subject=$c.' Marks Statement '.' - '.$session;
                           $this->email->set_newline("\r\n");
                           $this->email->from($sendmail, 'Exam Cell'); // change it to yours
                           $this->email->to($email);// change it to yours
                           $this->email->reply_to('examcell@ssn.edu.in', 'Exam Cell');//reply mail
                           $this->email->subject($subject);
                           $this->email->set_mailtype('html');
                           $this->email->message($smail);
                           $time=date("d-m-Y h:i:sa");
                         if($this->email->send()) {
                           $this->db->select("*");
                           $this->db->where(array("register_no"=>$register_no,'cat'=>$cat2,'cycle'=>$cycle));
                           $query=$this->db->get('cat_marks_sent');
                           if($query->num_rows() ==1){
                             $this->db->set(array('status'=>1,"time"=>$time));
                             $this->db->where(array("register_no"=>$register_no,'cat'=>$cat2,'cycle'=>$cycle));
                             $this->db->update('cat_marks_sent');
                           }else{
                             $this->db->insert("cat_marks_sent",array("register_no"=>$register_no,'cat'=>$cat2,'status'=>1,'cycle'=>$cycle,"time"=>$time));
                           }
                            $sent++;
                           } else {
                             $this->db->select("*");
                             $this->db->where(array("register_no"=>$register_no,'cat'=>$cat2,'cycle'=>$cycle));
                             $query=$this->db->get('cat_marks_sent');
                             if($query->num_rows() ==0){
                                 $this->db->insert("cat_marks_sent",array("register_no"=>$register_no,'cat'=>$cat2,"status"=>0,'cycle'=>$cycle,"time"=>$time));
                             }
                          }

                           if($pemail !='' && $pemail !=NULL){
                             $this->email->set_newline("\r\n");
                             $this->email->from($sendmail, 'Exam Cell'); // change it to yours
                             $this->email->to($pemail);// change it to yours
                             $this->email->reply_to('examcell@ssn.edu.in', 'Exam Cell');//reply mail
                             $this->email->subject($subject);
                             $this->email->set_mailtype('html');
                             $this->email->message($pmail);
                             $this->email->send();
                           }
                           $this->email->clear(TRUE);
                           $progress =round(($i/$studcount) * 100);
                             $i++;
                             if($section==null || $section=='' || $section=='all'){
                                 $data=array('program'=>$program,'batch'=>$batch);
                             }else{
                                   $data=array('program'=>$program,'batch'=>$batch,'section'=>$section);
                             }
                             $this->db->set(array('progress'=>$progress,'msg'=>$i.' out of '.$studcount.' mail has sent'));
                             $this->db->where($data);
                             $this->db->update('progress_cat_marks');
                           sleep(0);
                         session_write_close();
              }
              $this->db->set(array('progress'=>$progress,'msg'=>'Mail has sent!'));
              $this->db->where($data);
              $this->db->update('progress_cat_marks');
           if($sent>0){
             if($section==NULL ||$section==''){
               $sdata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
             }else{
                $sdata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
             }
               $this->db->set($cat,$status);
               $this->db->where($sdata);
               $this->db->update('publish_cat_marks');
             return array('result'=>true,'msg'=>$sent.' '.$c.' marks has sent successfully!');
           }else{
             return array('result'=>false,'msg'=>'Sorry!.Failed to send '.'students '.$c.' marks');
           }
         }else{
           return array('result'=>false,'msg'=>'Sorry!.No Result found in this session');
         }
   }
   public function publish_final_internal_marks($regulation,$program,$batch,$section,$status)
   {
     if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
     $this->db->select('max(year_of_joining) as batch');
     $this->db->where('program',$program);
     $mbatch=$this->db->get('student');
       $maxbatch=$mbatch->row()->batch;
     if($maxbatch==$batch){
         $sendmail='catmarks1@ssn.edu.in';
     }else if($maxbatch-1==$batch){
         $sendmail='catmarks2@ssn.edu.in';
     }else if($maxbatch-2==$batch){
         $sendmail='catmarks3@ssn.edu.in';
     }else if($maxbatch-3==$batch){
         $sendmail='catmarks4@ssn.edu.in';
     }
     }else{
     $sendmail='catmarks5@ssn.edu.in';
    }
        $cycle=$this->session->userdata('cycle');
       if($status==0){
         if($section==NULL || $section=='' || $section=='all'){
           $udata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
         }else{
             $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
         }
         $this->db->set('status',0);
         $this->db->where($udata);
         $this->db->update('publish_internal_marks');
         return array('result'=>true,'msg'=>'Final internal marks  publish disabled!');
       }
      if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May' ;$mon2='AprilMay';
      if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November / December';$mon2='NovDec';
      $year  = date("Y", strtotime($cycle));
      $session  = $month.' '.$year;
      $session3=$mon2.' '.$year;
      $sent=0;
      $regno='3122'.substr($batch,-2).$program;
    $this->db->select('max(b.semester) as sem');
    $this->db->from('student_course_registration b');
    $this->db->join('mapping c','b.registration_id=c.registration_id');
    $this->db->where(array('c.exam_registration_date'=>$cycle));
    $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
   $this->db->where('b.semester is NOT NULL');
    $query2=$this->db->get();
 if($query2->row()->sem ==NULL || $query2->row()->sem ==''){
      $regno=substr($batch,-2).$program;
      $this->db->select('max(b.semester) as sem');
      $this->db->from('student_course_registration b');
      $this->db->join('mapping c','b.registration_id=c.registration_id');
      $this->db->where(array('c.exam_registration_date'=>$cycle));
      $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
     $this->db->where('b.semester is NOT NULL');
       $query2=$this->db->get();
    }
     $maxsem=$query2->row()->sem;
     if($maxsem==1){
    if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='section';
}else{
$ksection='section_I';
}
  }else if($maxsem==2){
    if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='section';
}else{
$ksection='section_II';
}
  }else{
    $ksection='section';
  }
       if($section==NULL || $section=='' || $section=='all'){
         $data=array('program'=>$program,'year_of_joining'=>$batch,'status'=>'active');
       }else{
         $data=array('program'=>$program,'year_of_joining'=>$batch,$ksection=>$section,'status'=>'active');
       }
       $regno='3122'.substr($batch,-2).$program;
       $this->db->select('max(b.semester) as sem');
       $this->db->from('student_course_registration b');
       $this->db->join('mapping c','b.registration_id=c.registration_id');
       $this->db->where(array('c.exam_registration_date'=>$cycle));
       $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
       $this->db->where('b.semester is NOT NULL');
       $sql=$this->db->get();
         $maxsem=$sql->row()->sem;
      if($maxsem=='' || $maxsem==NULL){
         $regno=substr($batch,-2).$program;
         $this->db->select('max(b.semester) as sem');
         $this->db->from('student_course_registration b');
         $this->db->join('mapping c','b.registration_id=c.registration_id');
         $this->db->where(array('c.exam_registration_date'=>$cycle));
         $this->db->where('b.register_no LIKE'.'"'.$regno.'%"');
         $this->db->where('b.semester is NOT NULL');
         $sql=$this->db->get();
         $maxsem=$sql->row()->sem;
       }
       switch($maxsem){
         case 1: $sem = 'I'; break;
         case 2: $sem = 'II'; break;
         case 3:$sem = 'III'; break;
         case 4: $sem = 'IV'; break;
         case 5: $sem = 'V'; break;
         case 6:$sem = 'VI';break;
         case 7: $sem = 'VII'; break;
         case 8:$sem = 'VIII';break;
         default:$sem=$sql->row()->sem;
       }
       $branch=$this->GM->get_branch_info($program,$regulation);
       $this->db->select('register_no,name,digital_id,emailid,regulation,gender,pemailid');
       $this->db->from('student');
       $this->db->where($data);
       $this->db->order_by('register_no');
    //  $this->db->limit(1);
       $query=$this->db->get();
       $studcount=$query->num_rows();
       if($query->num_rows() >0){
         $config = array(
            'protocol' => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_port' => 465,
            'smtp_user' => $sendmail,
            'smtp_pass' => 'guru@rayar',
            'mailtype'  => 'html',
            'charset'   => 'iso-8859-1'
        );
          $this->email->initialize($config);
          $i=1;
         foreach ($query->result() as $row) {
                if(!isset($_SESSION))  { session_start();  }
            $table=$message=$msgbody=$sbody=$pbody=$smail=$pmail='';
             $sno=1;
             $progress=0;
           $register_no   =$row->register_no;
           $name          =$row->name;
           $digital_id    = $row->digital_id;
           $regulation    = $row->regulation;
           $email         =$row->emailid;
           $pemail        =$row->pemailid;
           $gender        =$row->gender;
      //  $email='kovalank@ssn.edu.in';
      //$pemail='kovalank@ssn.edu.in';
    if(strtolower($gender)=='male'){
      $pbody='<p>Your Son <b>'.$name.'</b> '.' Final Internal Marks Report - '.$session.' is attached here'.'</p>';
    }else if(strtolower($gender)=='female'){
    $pbody='<p>Your Daughter <b>'.$name.'</b> '.' Final Internal Marks Report - '.$session.' is attached here'.'</p>';
    }
    $sbody='<p>Dear <b>'.$name.'</b>,</p>
              <p>Your Final Internal Marks Report - '.$session.' is attached here'.'</p>';



      //  $email='kovalank@ssn.edu.in';
            $message='<html>
                           <head>
                           <title>Final Internal Marks Statement - '.$session.'</title>
                           </head>
                           <body>';
                    $msgbody = '<table border="1" style="border-collapse:collapse;" cellspacing="0" cellpadding="11"> ';
                    $msgbody .= '<tr style="border-left-style:hidden;border-right-style:hidden;border-top-style:hidden;"><td colspan="11" style="text-align:center;" cellpadding="1">
                                  <p><h2><strong>Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110</strong></h2></p>
                                  <p><h4><strong>(An Autonomous Institution, Affiliated to Anna University, Chennai)</h4></p>
                                  <p><h3><strong>Office of the Controller of Examinations</strong></h3</p></br>
                                  <p><h3><strong>'.'Final Internal Marks Statement - '.$session.'</strong></h3>
                                  </td></tr>';
                                  $msgbody .= '<tr><td style="background: #eee;" colspan="2" style="text-align:left">Register Number</td><td colspan="9" style="text-align:left">'.$register_no.'</td></tr>';
                                  $msgbody .= '<tr><td style="background: #eee;"colspan="2" style="text-align:left">Name</td><td colspan="9" style="text-align:left">'.$name.'</td></tr>';
                                  $msgbody .= '<tr><td style="background: #eee;"colspan="2" style="text-align:left">Digital ID</td><td colspan="9" style="text-align:left">'.$digital_id.'</td></tr>';
                                  $msgbody .= '<tr><td  style="background: #eee;"colspan="2" style="text-align:left">Degree & Branch</td><td colspan="9" style="text-align:left">'.$branch['degree'].' '.$branch['programname'].'</td></tr>';
                                  $msgbody .= '<tr><td style="background: #eee;" colspan="2" style="text-align:left">Semester</td><td colspan="9" style="text-align:left">'.$sem.'</td></tr>';
                                  //$message .= '<tr><td colspan="8"style="border-left-style:none;border-right-style:none;"></td></tr>';
                    if($regulation==2018){
                      $msgbody .= '<tr style="background: #ffebee;">';
                      $msgbody .= '<th>S.No.</th>';
                      $msgbody .= '<th>Course Code</th>';
                      $msgbody .= '<th>Course Name</th>';
                      $msgbody .= '<th>CAT 1</th>';
                      $msgbody .= '<th>CAT 2</th>';
                      $msgbody .= '<th>CAT 3</th>';
                      $msgbody .= '<th>SAT</th>';
                      $msgbody .= '<th>TCPC LAB</th>';
                      $msgbody .= '<th>Assignment</th>';
                      $msgbody .= '<th>Final Marks(100)</th>';
                      $msgbody .= '<th>Attendance</th>';
                      $msgbody .= '</tr>';
                    }else if($regulation>=2021){
                      $msgbody .= '<tr style="background: #ffebee;">';
                      $msgbody .= '<th>S.No.</th>';
                      $msgbody .= '<th>Course Code</th>';
                      $msgbody .= '<th>Course Name</th>';
                      $msgbody .= '<th>CAT 1</th>';
                      $msgbody .= '<th>CAT 2</th>';
                      $msgbody .= '<th>SAT</th>';
                      $msgbody .= '<th>TCPC LAB</th>';
                      $msgbody .= '<th>Assignment 1</th>';
                      $msgbody .= '<th>Assignment 2</th>';
                      $msgbody .= '<th>Final Marks(100)</th>';
                      $msgbody .= '<th>Attendance</th>';
                      $msgbody .= '</tr>';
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
                                        $mark=round($row3->marks);
                                        $attendance=round($row3->attendance);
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
                    $msgbody .= $table;
                    $msgbody .= "</table></br>";
                    $msgbody.='<p>For any corrections, contact the respective faculty handling the class.</p>';

                    $smail=$message.$sbody.$msgbody;
                    $smail.='<p>With Regards</p><p>COE</p></body></html>';

                    $pmail=$message.$pbody.$msgbody;
                    $pmail.='<p>With Regards</p><p>COE</p></body></html>';

                           $subject='Final Internal Marks Statement - '.$session;
                           $this->email->set_newline("\r\n");
                           $this->email->from($sendmail, 'Exam Cell'); // change it to yours
                           $this->email->to($email);// change it to yours
                           $this->email->reply_to('examcell@ssn.edu.in', 'Exam Cell');//reply mail
                           $this->email->subject($subject);
                           $this->email->set_mailtype('html');
                           $this->email->message($smail);
                           $time=date("d-m-Y h:i:sa");
                         if($this->email->send()) {
                           $this->db->select("*");
                           $this->db->where(array("register_no"=>$register_no,'cycle'=>$cycle));
                           $query=$this->db->get('final_internals_sent');
                           if($query->num_rows() ==1){
                             $this->db->set(array('status'=>1,"time"=>$time));
                             $this->db->where(array("register_no"=>$register_no,'cycle'=>$cycle));
                             $this->db->update('final_internals_sent');
                           }else{
                             $this->db->insert("final_internals_sent",array("register_no"=>$register_no,'status'=>1,'cycle'=>$cycle,"time"=>$time));
                           }
                            $sent++;
                           } else {
                             $this->db->select("*");
                             $this->db->where(array("register_no"=>$register_no,'cycle'=>$cycle));
                             $query=$this->db->get('final_internals_sent');
                             if($query->num_rows() ==0){
                                 $this->db->insert("final_internals_sent",array("register_no"=>$register_no,"status"=>0,'cycle'=>$cycle,"time"=>$time));
                             }
                          }
                          if($pemail !='' && $pemail !=NULL){
                            $this->email->set_newline("\r\n");
                            $this->email->from($sendmail, 'Exam Cell'); // change it to yours
                            $this->email->to($pemail);// change it to yours
                            $this->email->reply_to('examcell@ssn.edu.in', 'Exam Cell');//reply mail
                            $this->email->subject($subject);
                            $this->email->set_mailtype('html');
                            $this->email->message($pmail);
                            $this->email->send();
                          }
                           $this->email->clear(TRUE);
                           $progress =round(($i/$studcount) * 100);
                           $i++;
                           if($section==null || $section=='' || $section=='all'){
                               $data=array('program'=>$program,'batch'=>$batch);
                           }else{
                                 $data=array('program'=>$program,'batch'=>$batch,'section'=>$section);
                           }
                           $this->db->set(array('progress'=>$progress,'msg'=>$i.' out of '.$studcount.' mail has sent'));
                           $this->db->where($data);
                           $this->db->update('progress_final_internal_marks');
                         sleep(0);
                       session_write_close();
              }
              $this->db->set(array('progress'=>$progress,'msg'=>'Mail has sent!'));
              $this->db->where($data);
              $this->db->update('progress_final_internal_marks');
           if($sent>0){
             if($section==NULL ||$section==''){
               $sdata=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
             }else{
                $sdata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
             }
               $this->db->set('status',$status);
               $this->db->where($sdata);
               $this->db->update('publish_internal_marks');
             return array('result'=>true,'msg'=>$sent.' provisional internal marks has sent successfully!');
           }else{
             return array('result'=>false,'msg'=>'Sorry!.Failed to send '.'students  provisional internal marks','progress'=>$this->session->userdata('progress'));
           }
         }else{
           return array('result'=>false,'msg'=>'Sorry!.No Result found in this session');
         }
   }
   public function academic_report($program,$batch,$section,$regulation,$status) {

       if($section==NULL || $section=='' || $section=='all'){
         $udata=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation);
       }else{
           $udata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'regulation'=>$regulation);
       }
       if($status==0){
         $msg='Academic Report Disabled!';
         $status=false;
       }else{
         $msg='Academic Report Enabled!';
          $status=true;

       }
       $this->db->set('status',$status);
       $this->db->where($udata);
       $this->db->update('academic_report');
       return array('result'=>$status,'msg'=>$msg);
      }

   public function assignment_update($program, $ass, $status,$cycle)
   {
       $this->db->set($ass, $status);
       $this->db->where(array('program'=>$program,'cycle'=>$cycle));
       $this->db->update('assignment');
       return array('result'=>true, 'msg'=>"Assignment Status Updated!");
   }
   public function sat_update($program, $status,$cycle)
   {
       $this->db->set('sat',$status);
       $this->db->where(array('program'=>$program,'cycle'=>$cycle));
       $this->db->update('sat');
       return array('result'=>true, 'msg'=>"SAT Status Updated!");
   }
   public function esem_lab_update($program, $status,$cycle)
   {
       $this->db->set('status',$status);
       $this->db->where(array('program'=>$program,'cycle'=>$cycle));
       $this->db->update('esemlab');
       return array('result'=>true, 'msg'=>"End Sem Project/Lab Status Updated!");
   }
   public function arrear_lab_update($program, $status,$cycle)
   {
       $this->db->set('status',$status);
       $this->db->where(array('program'=>$program,'cycle'=>$cycle));
       $this->db->update('arrearlab');
       return array('result'=>true, 'msg'=>"Arrear End Sem Project/Lab/TCPC Status Updated!");
   }
   public function project_lab_update($program, $status,$cycle)
   {
       $this->db->set('status',$status);
       $this->db->where(array('program'=>$program,'cycle'=>$cycle));
       $this->db->update('internallab');
       return array('result'=>true, 'msg'=>"Project/Lab Status Updated!");
   }
   public function revaluation_update($regulation,$program,$batch,$semester,$type,$status,$start,$end,$max,$cycle){
     if($status==0){
       $msg=ucfirst($type).' Disabled!';
     }else{
       $msg=ucfirst($type).' Enabled!';
     }

       if($type=='photocopy'){
         if($status==0){
           $udata=array('photocopy'=>$status);
         }else{
           $udata=array('semester'=>$semester,'photocopy_startdate'=>date('d-m-Y',strtotime($start)),'photocopy_enddate'=>date('d-m-Y',strtotime($end)),'photocopy_max'=>$max,'photocopy'=>$status);
         }
         $this->db->set($udata);
         $this->db->where(array('program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'cycle'=>$cycle));
         $this->db->update('revaluation');
       }else if($type=='photocopy_download'){
         if($status==0){
           $udata=array('photocopy_download'=>$status);
         }else{
           $udata=array('semester'=>$semester,'photocopy_download_startdate'=>date('d-m-Y',strtotime($start)),'photocopy_download_enddate'=>date('d-m-Y',strtotime($end)),'photocopy_download'=>$status);
         }
         $this->db->set($udata);
         $this->db->where(array('program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'cycle'=>$cycle));
         $this->db->update('revaluation');
       }else{
         if($status==0){
           $udata=array('revaluation'=>$status);
         }else{
           $udata=array('semester'=>$semester,'revaluation_startdate'=>date('d-m-Y',strtotime($start)),'revaluation_enddate'=>date('d-m-Y',strtotime($end)),'revaluation_max'=>$max,'revaluation'=>$status);
         }
         $this->db->set($udata);
         $this->db->where(array('program'=>$program,'regulation'=>$regulation,'batch'=>$batch,'cycle'=>$cycle));
         $this->db->update('revaluation');
       }
//print_r($this->db->last_query());
     return array('result'=>true, 'msg'=>$msg);
   }
//     public function get_lock_unlock_cat($cycle)
//     {
//       $this->db->select('markid,program,batch,section,regulation,sem,subcode,staffid');
//       $this->db->where('cycle',$cycle);
//       $sql=$this->db->get('sublink');
//       $table=array();
//       $sno=1;
//       $i=0;
//       $cat1=$cat2=$cat3=$cat4=FALSE;
//       if($sql->num_rows() >0){
//            foreach($sql->result() as $sqlrow){
//              $j=0;
//              $markid=$sqlrow->markid;
//              $program=$sqlrow->program;
//              $batch=substr($sqlrow->batch, 2);
//              $section=$sqlrow->section;
//              $regulation=$sqlrow->regulation;
//              $sem=$sqlrow->sem;
//              $subcode=$sqlrow->subcode;
//              $staffid=$sqlrow->staffid;
//              $catres=$this->GM->get_cat($program,$cycle);
//
//              // //echo $program.' '.$cycle.'</br>';
//              //
//              // //var_dump($catres);
//              //
//              // if ($cat==1 && $catres['cat1']==1 ) {
//              //     $res['ass']=1;
//              // } elseif ($cat==2 && $catres['cat2']==1 ) {
//              //     $res['ass']=2;
//              // }elseif ($cat==3 && $catres['cat3']==1 ) {
//              //     $res['ass']=3;
//              // } elseif($cat==4 && $catres['cat4']==1 ) {
//              //     $res['ass']=4;
//              // }
//         $this->db->select('status');
//         $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat1']));
//         $query=$this->db->get('attendance_r2021');
//         if($query->num_rows() ==0){
//           $this->db->select('status');
//           $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat1']));
//           $query=$this->db->get('attendance_general');
//           if($query->num_rows() ==0){
//             $this->db->select('status');
//             $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat1']));
//             $query=$this->db->get('attendance_r2018');
//             if($query->num_rows() ==0){
//               $this->db->select('status');
//               $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat1']));
//               $query=$this->db->get('attendance_eg');
//             }
//           }
//         }
//
//         $this->db->select('status');
//         $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat2']));
//         $query2=$this->db->get('attendance_r2021');
//         if($query2->num_rows() ==0){
//           $this->db->select('status');
//           $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat2']));
//           $query2=$this->db->get('attendance_general');
//           if($query2->num_rows() ==0){
//             $this->db->select('status');
//             $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat2']));
//             $query2=$this->db->get('attendance_r2018');
//             if($query2->num_rows() ==0){
//               $this->db->select('status');
//               $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat2']));
//               $query2=$this->db->get('attendance_eg');
//             }
//           }
//         }
//         $this->db->select('status');
//         $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat3']));
//         $query3=$this->db->get('attendance_r2021');
//         if($query3->num_rows() ==0){
//           $this->db->select('status');
//           $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat3']));
//           $query3=$this->db->get('attendance_general');
//           if($query3->num_rows() ==0){
//             $this->db->select('status');
//             $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat3']));
//             $query3=$this->db->get('attendance_r2018');
//             if($query3->num_rows() ==0){
//               $this->db->select('status');
//               $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat3']));
//               $query3=$this->db->get('attendance_eg');
//             }
//           }
//         }
//
//         $this->db->select('status');
//         $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat4']));
//         $query4=$this->db->get('attendance_r2021');
//         if($query4->num_rows() ==0){
//           $this->db->select('status');
//           $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat4']));
//           $query4=$this->db->get('attendance_general');
//           if($query4->num_rows() ==0){
//             $this->db->select('status');
//             $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat4']));
//             $query4=$this->db->get('attendance_r2018');
//             if($query4->num_rows() ==0){
//               $this->db->select('status');
//               $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$catres['cat4']));
//               $query7=$this->db->get('attendance_eg');
//             }
//           }
//         }
//         if ($query->num_rows() >0) {
//          $cat1=TRUE;
//         }
//         if ($query2->num_rows() >0) {
//          $cat2=TRUE;
//         }
//         if ($query3->num_rows() >0) {
//          $cat3=TRUE;
//         }
//         if ($query4->num_rows() >0) {
//          $cat4=TRUE;
//         }
//         //var_dump($query);
//
//                 $branch=$this->GM->get_branch_info($program,$regulation);
//                 $subject=$this->GM->get_subject_info($subcode);
//                 $staff=$this->GM->get_staff_info($staffid);
//                 //  var_dump($staff);
//                 if($staff['staffname']=='' || $staff['staffname']==NULL){
//                   $staffname='-';
//                 }else{
//                   $staffname=$staff['staffname'];
//                 }
//                 if ($section=='') {
//                     $section='-';
//                 }
//                 $table[$i][$j++] = $sno++;
//                   $table[$i][$j++] =$markid;
//                 $table[$i][$j++] = $staffid;
//                 $table[$i][$j++] = $staffname;
//                 $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
//                 $table[$i][$j++] = $regulation;
//                 $table[$i][$j++] = $sqlrow->batch;
//                 $table[$i][$j++] = $section;
//                 $table[$i][$j++] = $sem;
//                 $table[$i][$j++] = $subcode.'-'.$subject['subname'];
//                 if ($query->num_rows() >0) {
//                     $row=$query->row();
//                         $s=$row->status;
//                         if ($s==1) {
//                             $status='Locked';
//                             $btn='Unlock';
//                             $class='btn-danger';
//                             $val=0;
//                             $icon='fa fa-lock';
//                         } else {
//                             $status='Unlocked';
//                             $btn='Lock';
//                             $class='btn-success';
//                             $val=1;
//                             $icon='fa fa-unlock';
//                         }
//                 $table[$i][$j++] = $status;
//                 $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
// 					  <button class="btn '.$class.' btn-flat action" data-markid="'.$markid.'"  data-staffid="'.$staffid.'" data-regulation="'.'R'.$regulation.'"  data-subcode="'.$subcode.'"  data-status="'.$status.'"  data-udata="'.$val.'"  data-cat="'.$res['ass'].'"  data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
// 					 </div>';
//         }
//     }
//       return array('result'=>true,'msg'=>'CAT Subjects List','cat'=>$table);
//   }else {
//       return array('result'=>false,'msg'=>'Empty Data','cat'=>'');
//   }
// }
public function get_lock_unlock_cat($cycle,$cat)
{
  $this->db->select('markid,program,batch,section,regulation,sem,subcode,staffid');
  $this->db->where('cycle',$cycle);
  $sql=$this->db->get('sublink');
  $table=array();
  $sno=1;
  $i=0;
  if($sql->num_rows() >0){
       foreach($sql->result() as $sqlrow){
         $j=0;
         $markid=$sqlrow->markid;
         $program=$sqlrow->program;
         $batch=substr($sqlrow->batch, 2);
         $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
         $sem=$sqlrow->sem;
         $subcode=$sqlrow->subcode;
         $staffid=$sqlrow->staffid;
         $catres=$this->GM->get_cat($program,$cycle);

         //echo $program.' '.$cycle.'</br>';

         //var_dump($catres);

         if ($cat==1 && $catres['cat1']==1 ) {
             $res['ass']=1;
         } elseif ($cat==2 && $catres['cat2']==1 ) {
             $res['ass']=2;
         }elseif ($cat==3 && $catres['cat3']==1 ) {
             $res['ass']=3;
         } elseif($cat==4 && $catres['cat4']==1 ) {
             $res['ass']=4;
         }else{
           $res['ass']=$cat;
         }
    $this->db->select('status');
    $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$res['ass']));
    $query=$this->db->get('attendance_r2025');
    if($query->num_rows() ==0){
    $this->db->select('status');
    $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$res['ass']));
    $query=$this->db->get('attendance_r2021');
    if($query->num_rows() ==0){
      $this->db->select('status');
      $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$res['ass']));
      $query=$this->db->get('attendance_general');
      if($query->num_rows() ==0){
        $this->db->select('status');
        $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$res['ass']));
        $query=$this->db->get('attendance_r2018');
        if($query->num_rows() ==0){
          $this->db->select('status');
          $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'cat'=>$res['ass']));
          $query=$this->db->get('attendance_eg');
        }
      }
    }
    }
    //var_dump($query);
    if ($query->num_rows() >0) {
        $row=$query->row();
            $s=$row->status;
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
            $branch=$this->GM->get_branch_info($program,$regulation);
            $subject=$this->GM->get_subject_info($subcode);
            $staff=$this->GM->get_staff_info($staffid);
            //  var_dump($staff);
            if($staff['staffname']=='' || $staff['staffname']==NULL){
              $staffname='-';
            }else{
              $staffname=$staff['staffname'];
            }
            if ($section=='') {
                $section='-';
            }
            $table[$i][$j++] = $sno++;
              $table[$i][$j++] =$markid;
            $table[$i][$j++] = $staffid;
            $table[$i][$j++] = $staffname;
            $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
            $table[$i][$j++] = $regulation;
            $table[$i][$j++] = $sqlrow->batch;
            $table[$i][$j++] = $section;
            $table[$i][$j++] = $sem;
            $table[$i][$j++] = $subcode.'-'.$subject['subname'];
            $table[$i][$j++] = $status;
            $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
        <button class="btn '.$class.' btn-flat action" data-markid="'.$markid.'"  data-staffid="'.$staffid.'" data-regulation="'.'R'.$regulation.'"  data-subcode="'.$subcode.'"  data-status="'.$status.'"  data-udata="'.$val.'"  data-cat="'.$res['ass'].'"  data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
       </div>';
    }
}
  return array('result'=>true,'msg'=>'CAT Subjects List','cat'=>$table);
}else {
  return array('result'=>false,'msg'=>'Empty Data','cat'=>'');
}
}
public function get_lock_unlock_sat($cycle)
{
  $this->db->select('markid,program,batch,section,regulation,sem,subcode,staffid');
  $this->db->where('cycle',$cycle);
  $sql=$this->db->get('sublink');
  $table=array();
  $sno=1;
  $i=0;
  if($sql->num_rows() >0){
       foreach($sql->result() as $sqlrow){
         $j=0;
         $markid=$sqlrow->markid;
         $program=$sqlrow->program;
         $batch=substr($sqlrow->batch, 2);
         $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
         $sem=$sqlrow->sem;
         $subcode=$sqlrow->subcode;
         $staffid=$sqlrow->staffid;
         $sat=$this->GM->get_sat($program, $cycle);
         if($sat){
          $res['sat']=$sat['sat'];
         }else{
           $res['sat']=1;
         }

    $this->db->select('status');
    $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'sat'=>$res['sat']));
    $query=$this->db->get('attendance_sat');
    //var_dump($query);
    if ($query->num_rows() >0) {
        $row=$query->row();
            $s=$row->status;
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
            $branch=$this->GM->get_branch_info($program,$regulation);
            $subject=$this->GM->get_subject_info($subcode);
            $staff=$this->GM->get_staff_info($staffid);
            //  var_dump($staff);
            if ($section=='') {
                $section='-';
            }
            $table[$i][$j++] = $sno++;
              $table[$i][$j++] =$markid;
            $table[$i][$j++] = $staffid;
            $table[$i][$j++] = $staff['staffname'];
            $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
            $table[$i][$j++] = $regulation;
            $table[$i][$j++] = $sqlrow->batch;
            $table[$i][$j++] = $section;
            $table[$i][$j++] = $sem;
            $table[$i][$j++] = $subcode.'-'.$subject['subname'];
            $table[$i][$j++] = $status;
            $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
        <button class="btn '.$class.' btn-flat action" data-markid="'.$markid.'"  data-staffid="'.$staffid.'" data-regulation="'.'R'.$regulation.'"  data-subcode="'.$subcode.'"  data-status="'.$status.'"  data-udata="'.$val.'"  data-sat="'.$res['sat'].'"  data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
       </div>';
    }
}
  return array('result'=>true,'msg'=>'SAT Subjects List','sat'=>$table);
}else {
  return array('result'=>false,'msg'=>'Empty Data','sat'=>'');
}
}
public function get_lock_unlock_assignment($cycle,$ass)
{
  $this->db->select('markid,program,batch,section,regulation,sem,subcode,staffid');
  $this->db->where('cycle',$cycle);
  $sql=$this->db->get('sublink');
  $table=array();
  $sno=1;
  $i=0;
  if($sql->num_rows() >0){
       foreach($sql->result() as $sqlrow){
         $j=0;
         $markid=$sqlrow->markid;
         $program=$sqlrow->program;
         $batch=substr($sqlrow->batch, 2);
         $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
         $sem=$sqlrow->sem;
         $subcode=$sqlrow->subcode;
         $staffid=$sqlrow->staffid;
    $this->db->select('status');
    $this->db->where(array('cycle'=>$cycle,'markid'=>$markid,'assignment'=>$ass));
    $query=$this->db->get('assignment_status');
    //var_dump($query);
    if ($query->num_rows() >0) {
        $row=$query->row();
            $s=$row->status;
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
            $branch=$this->GM->get_branch_info($program,$regulation);
            $subject=$this->GM->get_subject_info($subcode);
            $staff=$this->GM->get_staff_info($staffid);
            //  var_dump($staff);
            if ($section=='') {
                $section='-';
            }
            $table[$i][$j++] = $sno++;
            $table[$i][$j++] =$markid;
            $table[$i][$j++] = $staffid;
            $table[$i][$j++] = $staff['staffname'];
            $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
            $table[$i][$j++] = $regulation;
            $table[$i][$j++] = $sqlrow->batch;
            $table[$i][$j++] = $section;
            $table[$i][$j++] = $sem;
            $table[$i][$j++] = $subcode.'-'.$subject['subname'];
            $table[$i][$j++] = $status;
            $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
        <button class="btn '.$class.' btn-flat action" data-markid="'.$markid.'"  data-staffid="'.$staffid.'" data-regulation="'.'R'.$regulation.'"  data-subcode="'.$subcode.'"  data-status="'.$status.'"  data-udata="'.$val.'"  data-ass="'.$ass.'"  data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
       </div>';
    }
}
  return array('result'=>true,'msg'=>'Assignment Subjects List','ass'=>$table);
}else {
  return array('result'=>false,'msg'=>'Empty Data','ass'=>'');
}
}
public function get_lock_unlock_esemlab($cycle)
{
  $this->db->select('markid,program,batch,section,regulation,sem,subcode,staffid');
  $this->db->where('cycle',$cycle);
  $sql=$this->db->get('sublink');
  $table=array();
  $sno=1;
  $i=0;
  if($sql->num_rows() >0){
       foreach($sql->result() as $sqlrow){
         $j=0;
         $markid=$sqlrow->markid;
         $program=$sqlrow->program;
         $batch=substr($sqlrow->batch, 2);
         $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
         $sem=$sqlrow->sem;
         $subcode=$sqlrow->subcode;
         $staffid=$sqlrow->staffid;

    $this->db->select('status');
    $this->db->where(array('cycle'=>$cycle,'markid'=>$markid));
    $query=$this->db->get('esemlab_status');
    //var_dump($query);
    if ($query->num_rows() >0) {
        $row=$query->row();
            $s=$row->status;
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
            $branch=$this->GM->get_branch_info($program,$regulation);
            $subject=$this->GM->get_subject_info($subcode);
            $staff=$this->GM->get_staff_info($staffid);
            //  var_dump($staff);
            if ($section=='') {
                $section='-';
            }
            $table[$i][$j++] = $sno++;
              $table[$i][$j++] =$markid;
            $table[$i][$j++] = $staffid;
            $table[$i][$j++] = $staff['staffname'];
            $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
            $table[$i][$j++] = $regulation;
            $table[$i][$j++] = $sqlrow->batch;
            $table[$i][$j++] = $section;
            $table[$i][$j++] = $sem;
            $table[$i][$j++] = $subcode.'-'.$subject['subname'];
            $table[$i][$j++] = $status;
            $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
        <button class="btn '.$class.' btn-flat action" data-markid="'.$markid.'"  data-staffid="'.$staffid.'" data-regulation="'.'R'.$regulation.'"  data-subcode="'.$subcode.'"  data-status="'.$status.'"  data-udata="'.$val.'"   data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
       </div>';
    }
}
  return array('result'=>true,'msg'=>'End Sem Projects/Lab Subjects List','esem'=>$table);
}else {
  return array('result'=>false,'msg'=>'Empty Data','esem'=>'');
}
}
public function get_lock_unlock_arrear_esemlab($cycle)
{
  $this->db->select('markid,program,batch,section,regulation,sem,subcode,staffid');
  $this->db->where('cycle',$cycle);
  $sql=$this->db->get('sublink');
  $table=array();
  $sno=1;
  $i=0;
  if($sql->num_rows() >0){
       foreach($sql->result() as $sqlrow){
         $j=0;
         $markid=$sqlrow->markid;
         $program=$sqlrow->program;
         $batch=substr($sqlrow->batch, 2);
         $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
         $sem=$sqlrow->sem;
         $subcode=$sqlrow->subcode;
         $staffid=$sqlrow->staffid;

    $this->db->select('status');
    $this->db->where(array('cycle'=>$cycle,'markid'=>$markid));
    $query=$this->db->get('arrearlab_status');
    //var_dump($query);
    if ($query->num_rows() >0) {
        $row=$query->row();
            $s=$row->status;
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
            $branch=$this->GM->get_branch_info($program,$regulation);
            $subject=$this->GM->get_subject_info($subcode);
            $staff=$this->GM->get_staff_info($staffid);
            //  var_dump($staff);
            if ($section=='') {
                $section='-';
            }
            $table[$i][$j++] = $sno++;
            $table[$i][$j++] = $markid;
            $table[$i][$j++] = $staffid;
            $table[$i][$j++] = $staff['staffname'];
            $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
            $table[$i][$j++] = $regulation;
            $table[$i][$j++] = $sqlrow->batch;
            $table[$i][$j++] = $section;
            $table[$i][$j++] = $sem;
            $table[$i][$j++] = $subcode.'-'.$subject['subname'];
            $table[$i][$j++] = $status;
            $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
        <button class="btn '.$class.' btn-flat action" data-markid="'.$markid.'"  data-staffid="'.$staffid.'" data-regulation="'.'R'.$regulation.'"  data-subcode="'.$subcode.'"  data-status="'.$status.'"  data-udata="'.$val.'"   data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
       </div>';
    }
}
  return array('result'=>true,'msg'=>'End Sem Arrear Projects/Lab Subjects List','esem'=>$table);
}else {
  return array('result'=>false,'msg'=>'Empty Data','esem'=>'');
}
}
public function get_lock_unlock_project_lab_internals($cycle){
  $this->db->select('markid,program,batch,section,regulation,sem,subcode,staffid');
  $this->db->where('cycle',$cycle);
  $sql=$this->db->get('sublink');
  $table=array();
  $sno=1;
  $i=0;
  if($sql->num_rows() >0){
       foreach($sql->result() as $sqlrow){
         $j=0;
         $markid=$sqlrow->markid;
         $program=$sqlrow->program;
         $batch=substr($sqlrow->batch, 2);
         $section=$sqlrow->section;
         $regulation=$sqlrow->regulation;
         $sem=$sqlrow->sem;
         $subcode=$sqlrow->subcode;
         $staffid=$sqlrow->staffid;

    $this->db->select('status');
    $this->db->where(array('cycle'=>$cycle,'markid'=>$markid));
    $query=$this->db->get('attendance_lab');
    //var_dump($query);
    if ($query->num_rows() >0) {
        $row=$query->row();
            $s=$row->status;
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
            $branch=$this->GM->get_branch_info($program,$regulation);
            $subject=$this->GM->get_subject_info($subcode);
            $staff=$this->GM->get_staff_info($staffid);
            //  var_dump($staff);
            if ($section=='') {
                $section='-';
            }
            $table[$i][$j++] = $sno++;
            $table[$i][$j++] =$markid;
            $table[$i][$j++] = $staffid;
            $table[$i][$j++] = $staff['staffname'];
            $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
            $table[$i][$j++] = $regulation;
            $table[$i][$j++] = $sqlrow->batch;
            $table[$i][$j++] = $section;
            $table[$i][$j++] = $sem;
            $table[$i][$j++] = $subcode.'-'.$subject['subname'];
            $table[$i][$j++] = $status;
            $table[$i++][$j] ='<div class="btn-group" data-toggle="buttons">
        <button class="btn '.$class.' btn-flat action" data-markid="'.$markid.'"  data-staffid="'.$staffid.'" data-regulation="'.'R'.$regulation.'"  data-subcode="'.$subcode.'"  data-status="'.$status.'"  data-udata="'.$val.'"   data-toggle="tooltip" data-placement="left" title="'.$btn.'"><i class="'.$icon.'"></i></button>
       </div>';
    }
}
  return array('result'=>true,'msg'=>'Projects/Lab Internals Subjects List','lab'=>$table);
}else {
  return array('result'=>false,'msg'=>'Empty Data','lab'=>'');
}
}
public function get_pending_cat_entries($cycle, $cat) {
    $this->db->select('distinct(regulation) as regulation');
    $this->db->where('cycle', $cycle);
    $this->db->order_by('regulation desc');
    $q = $this->db->get('sublink');

    if ($q->num_rows() > 0) {
        $ccode = 3122;
        $table = array();
        $sno = 1;
        $i = 0;

        // UPDATED: define all regulations using the 2021 schema
        $new_regulations = [2021, 2023, 2024, 2025];

        foreach ($q->result() as $r) {
            $total = 0;
            if ($r->regulation == 2018) {
                if ($cat == 1 || $cat == 2 || $cat == 3) {
                    $type = array('theory', 'tcpc');
                } else if ($cat == 4) {
                    $type = array('tcpc');
                }
            // UPDATED: new regulation logic grouped
            } else if (in_array($r->regulation, $new_regulations)) {
                if ($cat == 1) {
                    $type = array('theory', 'lit1','lit2','lit3','lit4','lit5','lit6','lit7','lit8','lit9','lit10');
                } else if ($cat == 2) {
                    $type = array('theory','tcpc','lit1','lit2','lit3','lit4','lit5','lit6','lit7','lit8','lit9','lit10');
                } else {
                    $type = array('lit1','lit2','lit3','lit4','lit5','lit6','lit7','lit8','lit9','lit10');
                }
            }

            $this->db->select('a.subcode,a.sem,a.staffid,a.markid,a.program,a.batch,a.regulation,a.section,a.subtype,b.type,a.type as stype');
            $this->db->from('sublink a');
            $this->db->join('subject b','a.subcode=b.subject_code');
            $this->db->where(array('a.cycle'=>$cycle,'a.regulation'=>$r->regulation));
            $this->db->where_in('b.type',$type);
            $this->db->order_by('a.program');
            $sql = $this->db->get();
            $total = $sql->num_rows();
            //var_dump($total);
            $k = 1;
            if ($sql->num_rows() > 0) {
                foreach ($sql->result() as $sqlrow) {
                    if ($sqlrow->stype == NULL || $sqlrow->stype == 1) {
                        $j = 0;
                        $markid = $sqlrow->markid;
                        $program = $sqlrow->program;
                        $batch = substr($sqlrow->batch, 2);
                        $section = $sqlrow->section;
                        $regulation = $sqlrow->regulation;
                        $sem = $sqlrow->sem;
                        $subcode = $sqlrow->subcode;
                        $staffid = $sqlrow->staffid;
                        $subtype = $sqlrow->subtype;
                        $mark_entry_count = 0;
                        $studentcount = 0;

                        $subject = $this->GM->get_subject_info($subcode);
                        if ($cat == 1) {
                            if ($subject['subcat'] == 'tcpl50') continue;
                        }
                        if ($cat == 2) {
                            if ($subject['subcat'] != 'tcpl50' || $subject['subtype'] != 'theory') continue;
                        }

                        if ($sem == 1) {
                            if ($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001) {
                                $ksection = 'a.section';
                            } else {
                                $ksection = 'a.section_I';
                            }
                        } else if ($sem == 2) {
                            if ($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001) {
                                $ksection = 'a.section';
                            } else {
                                $ksection = 'a.section_II';
                            }
                        } else {
                            $ksection = 'a.section';
                        }

                        if ($subtype == 1) {
                            if ($section == NULL || $section == '' || $section == 'all') {
                                $data = array(
                                    'b.subject_code' => $subcode,
                                    'b.staffid'=>$staffid,
                                    'c.exam_registration_date'=>$cycle,
                                    'a.status'=>'active'
                                );
                            } else {
                                $data = array(
                                    'b.subject_code'=>$subcode,
                                    'b.staffid'=>$staffid,
                                    'c.exam_registration_date'=>$cycle,
                                    'a.status'=>'active',
                                    $ksection=>$section
                                );
                            }
                        } else {
                            if ($section == NULL || $section == '' || $section == 'all') {
                                $data = array(
                                    'b.subject_code'=>$subcode,
                                    'c.exam_registration_date'=>$cycle,
                                    'a.status'=>'active'
                                );
                            } else {
                                $data = array(
                                    'b.subject_code'=>$subcode,
                                    'c.exam_registration_date'=>$cycle,
                                    'a.status'=>'active',
                                    $ksection=>$section
                                );
                            }
                        }

                        if ($regulation == 2018) {
                            if ($sqlrow->batch == 2021) {
                                $tab1='student_course_registration b';
                                $tab2='mapping c';
                                $regno=$ccode.$batch.$program;
                            } else {
                                $tab1='student_course_registration b';
                                $tab2='mapping c';
                                $regno=$batch.$program;
                            }
                        }

                        // UPDATED: handle 2021, 2023, 2024, 2025
                        if ($regulation >= 2021) {
                            if (in_array($regulation, $new_regulations)) {
                                $tab1='student_course_registration_r2021 b';
                                $tab2='mapping_r2021 c';
                            } else {
                                $tab1='student_course_registration b';
                                $tab2='mapping c';
                            }

                            if ($program==1000 && $sem==1) {
                                $regno=$ccode.$batch;
                            } else {
                                $regno=$ccode.$batch.$program;
                            }
                        }

                        $this->db->select('distinct(a.register_no),a.digital_id,a.name');
                        $this->db->from('student a');
                        $this->db->join($tab1, 'a.register_no=b.register_no');
                        $this->db->join($tab2, 'b.registration_id=c.registration_id');
                        $this->db->where($data);
                        if ($program == 1111) {
                            $this->db->where('a.program',1111);
                        } else {
                            $this->db->where('a.register_no LIKE' . '"' . $regno . '%"');
                        }
                        $this->db->order_by('a.register_no');
                        $query = $this->db->get();

                        if ($query->num_rows()==0) {
                            $this->db->select('distinct(a.register_no),a.digital_id,a.name');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                            $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                            $this->db->where($data);
                            if($program==1111){
                                $this->db->where('a.program',1111);
                            } else {
                                $this->db->where('a.register_no LIKE' . '"' . $regno . '%"');
                            }
                            $this->db->order_by('a.register_no');
                            $query = $this->db->get();
                            if ($query->num_rows()==0) {
                                $data = array(
                                    'b.subject_code'=>$subcode,
                                    'c.exam_registration_date'=>$cycle,
                                    'a.section_I'=>$section
                                );
                                $regno=$ccode.$batch;
                                $this->db->select('distinct(a.register_no),a.digital_id,a.name');
                                $this->db->from('student a');
                                $this->db->join($tab1, 'a.register_no=b.register_no');
                                $this->db->join($tab2, 'b.registration_id=c.registration_id');
                                $this->db->where($data);
                                $this->db->where('a.register_no LIKE' . '"' . $regno . '%"');
                                $this->db->order_by('a.name');
                                $query = $this->db->get();
                            }
                        }

                        $studentcount=$query->num_rows();

                        if ($regulation==2018) {
                            if($sqlrow->batch==2021){
                                $regno=$ccode.$batch.$program;
                            }else{
                                $regno=$batch.$program;
                            }
                        }

                        // UPDATED: Internal marks table selection
                        if ($regulation >= 2021) {
                            if (in_array($regulation, $new_regulations)) {
                                $table1='internal_marks_R2021 a';
                                $table2='student_course_registration_r2021 b';
                            } else {
                                $table1='internal_marks_R2018 a';
                                $table2='student_course_registration b';
                            }
                        }

                        if($subcode=='UGE2177' || $subcode=='UGE3176'){
                            $table1='internal_marks_eg a';
                            $table2='student_course_registration_r2021 b';
                        } else if($sqlrow->type=='tcpc' || str_starts_with($sqlrow->type, 'lit')) {
                            $table1='internal_marks_general a';
                            $table2=in_array($regulation, $new_regulations)
                                ? 'student_course_registration_r2021 b'
                                : 'student_course_registration b';
                        }

                        // --------------------------
                        // Remaining logic (unchanged)
                        // --------------------------

                        if ($sem==1) {
                            $ksection = ($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001)
                                ? 'c.section' : 'c.section_I';
                        } else if ($sem==2) {
                            $ksection = ($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001)
                                ? 'c.section' : 'c.section_II';
                        } else {
                            $ksection='c.section';
                        }

                        if($subtype==1){
                            if ($section==NULL || $section=='' || $section=='all') {
                                $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.cat'=>$cat,'b.staffid'=>$staffid,'c.status'=>'active');
                            } else {
                                $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.cat'=>$cat,'b.staffid'=>$staffid,$ksection=>$section,'c.status'=>'active');
                            }
                            $this->db->select('distinct(a.register_no),a.markid,a.gtotal as marks');
                            $this->db->from($table1);
                            $this->db->join($table2,'a.register_no=b.register_no and a.staffid=b.staffid');
                            $this->db->join('student c','b.register_no=c.register_no');
                            $this->db->where($idata);
                            if($program==1111){
                                $this->db->where('c.program',1111);
                            } else {
                                $this->db->where('c.register_no LIKE' . '"' . $regno . '%"');
                            }
                            $query2=$this->db->get();
                            if($query2->num_rows() ==0){
                                $this->db->select('distinct(a.register_no),a.markid,a.gtotal as marks');
                                $this->db->from($table1);
                                $this->db->join('student_course_registration b','a.register_no=b.register_no and a.staffid=b.staffid');
                                $this->db->join('student c','b.register_no=c.register_no');
                                $this->db->where($idata);
                                if($program==1111){
                                    $this->db->where('c.program',1111);
                                } else {
                                    $this->db->where('c.register_no LIKE' . '"' . $regno . '%"');
                                }
                                $query2=$this->db->get();
                            }
                        } else {
                            if ($section==NULL || $section=='' || $section=='all') {
                                $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.cat'=>$cat,'c.status'=>'active');
                            } else {
                                $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.cat'=>$cat,$ksection=>$section,'c.status'=>'active');
                            }
                            $this->db->select('distinct(a.register_no),a.markid,a.gtotal as marks');
                            $this->db->from($table1);
                            $this->db->join($table2,'a.register_no=b.register_no');
                            $this->db->join('student c','b.register_no=c.register_no');
                            $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
                            $this->db->where($idata);
                            if($program==1111){
                                $this->db->where('c.program',1111);
                            } else {
                                $this->db->where('c.register_no LIKE' . '"' . $regno . '%"');
                            }
                            $query2=$this->db->get();
                            if($query2->num_rows() ==0){
                                $this->db->select('distinct(a.register_no),a.markid,a.gtotal as marks');
                                $this->db->from($table1);
                                $this->db->join('student_course_registration b','a.register_no=b.register_no');
                                $this->db->join('student c','b.register_no=c.register_no');
                                $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
                                $this->db->where($idata);
                                if($program==1111){
                                    $this->db->where('c.program',1111);
                                } else {
                                    $this->db->where('c.register_no LIKE' . '"' . $regno . '%"');
                                }
                                $query2=$this->db->get();
                            }
                        }
                        // var_dump($idata);
                        $earray='';
                        if($query2->num_rows() >0){
                            $nomark=array();
                            $yesmark=array();
                            foreach ($query2->result() as $row2) {
                                if($row2->marks=='AB' || is_numeric($row2->marks)){
                                    $yesmark[]=$row2->register_no;
                                } else {
                                    $nomark[]=$row2->register_no;
                                    $earray .=$row2->register_no.',';
                                }
                            }
                            if(count($yesmark) !=$studentcount ){
                                if(count($nomark) >3){
                                    $earray="Multiple empty mark entries exits.";
                                } else {
                                    if(count($nomark)==0){
                                        $earray="Total student strength is $studentcount  but ".count($yesmark)." entries only exist in DB";
                                    } else {
                                        $earray=rtrim($earray ?? '',",");
                                    }
                                }
                                $branch=$this->GM->get_branch_info($program,$regulation);
                                $subject=$this->GM->get_subject_info($subcode);
                                $staff=$this->GM->get_staff_info($staffid);
                                $staffname = ($staff['staffname'] ?? '') ?: '';
                                if ($section=='') $section='-';
                                $table[$i][$j++] = $sno++;
                                $table[$i][$j++] = $markid;
                                $table[$i][$j++] = $staffid;
                                $table[$i][$j++] = $staffname;
                                $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                                $table[$i][$j++] = $regulation;
                                $table[$i][$j++] = $sqlrow->batch;
                                $table[$i][$j++] = $section;
                                $table[$i][$j++] = $sem;
                                $table[$i][$j++] = $subcode.'-'.$subject['subname'];
                                $table[$i][$j++] = ucwords($subject['subtype']);
                                $table[$i][$j++] = strtoupper($subject['subcat']);
                                $table[$i++][$j] =$earray;
                            }
                        } else {
                            $branch=$this->GM->get_branch_info($program,$regulation);
                            $subject=$this->GM->get_subject_info($subcode);
                            $staff=$this->GM->get_staff_info($staffid);
                            $staffname = ($staff['staffname'] ?? '') ?: '';
                            if ($section=='') $section='-';
                            $table[$i][$j++] = $sno++;
                            $table[$i][$j++] = $markid;
                            $table[$i][$j++] = $staffid;
                            $table[$i][$j++] = $staffname;
                            $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                            $table[$i][$j++] = $regulation;
                            $table[$i][$j++] = $sqlrow->batch;
                            $table[$i][$j++] = $section;
                            $table[$i][$j++] = $sem;
                            $table[$i][$j++] = $subcode.'-'.$subject['subname'];
                            $table[$i][$j++] = ucwords($subject['subtype']);
                            $table[$i][$j++] = strtoupper($subject['subcat']);
                            $table[$i++][$j] = 'Mark not entered';
                        }
                    }
                }
            }
        }
        return array('result'=>true,'msg'=>'Pending Subjects List','cat'=>$table);
    } else {
        return array('result'=>false,'msg'=>'Empty Data','cat'=>'');
    }
}
public function get_pending_sat_entries($cycle){
  $type=array('theory','tcpc','lit1','lit2','lit3','lit4','lit5','lit6','lit7','lit8','lit9','lit10');
        $this->db->select('a.subcode,a.sem,a.staffid, a.markid, a.program,a.batch,a.regulation,a.section,a.subtype,a.type as stype');
        $this->db->from('sublink a');
        $this->db->join('subject b','a.subcode=b.subject_code');
        $this->db->where('cycle',$cycle);
        $this->db->where_in('b.type',$type);
        $this->db->order_by('program');
        $sql = $this->db->get();
        $k=1;
        $total=$sql->num_rows();
 if($sql->num_rows() >0){
     $ccode=3122;
     $table=array();
     $sno=1;
     $i=0;
    foreach($sql->result() as $sqlrow){
         if($sqlrow->stype ==NULL || $sqlrow->stype==1){
     $j=0;
   $markid=$sqlrow->markid;
   $program=$sqlrow->program;
   $batch=substr($sqlrow->batch, 2);
   $section=$sqlrow->section;
   $regulation=$sqlrow->regulation;
   $sem=$sqlrow->sem;
   $subcode=$sqlrow->subcode;
   $staffid=$sqlrow->staffid;
   $subtype=$sqlrow->subtype;
   $mark_entry_count=0;
   $studentcount=0;
   if($sem==1){
     if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
   }else if($sem==2){
     if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
   }else{
     $ksection='a.section';
   }
if($subtype==1){
if ($section==NULL || $section=='' || $section=='all') {
 $data = array(
    'b.subject_code' =>''.$subcode.'',
    'b.staffid'=>$staffid,
    'c.exam_registration_date'=>''.$cycle.'',
    'a.status'=>'active'
);
} else {
 $data = array(
          'b.subject_code' =>''.$subcode.'',
          'b.staffid'=>$staffid,
          'c.exam_registration_date'=>''.$cycle.'',
           'a.status'=>'active',
          $ksection=>''.$section.''
      );
}
}else{
if ($section==NULL || $section=='' || $section=='all') {
 $data = array(
    'b.subject_code' =>''.$subcode.'',
    'c.exam_registration_date'=>''.$cycle.'',
     'a.status'=>'active'
);
} else {
 $data = array(
          'b.subject_code' =>''.$subcode.'',
          'c.exam_registration_date'=>''.$cycle.'',
           'a.status'=>'active',
          $ksection=>''.$section.''
      );
}
}
    if ($regulation==2018) {
      if($sqlrow->batch==2021){
        $tab1='student_course_registration b';
        $tab2='mapping c';
        $regno=$ccode.$batch.$program;
      }else{
        $tab1='student_course_registration b';
        $tab2='mapping c';
        $regno=$batch.$program;
      }
    }
    if ($regulation>=2021) {
        $tab1='student_course_registration_r2021 b';
        $tab2='mapping_r2021 c';
        if($program==1000 && $sem==1){
            $regno=$ccode.$batch;
          }else{
              $regno=$ccode.$batch.$program;
            }
    }
    $this->db->select('distinct(a.register_no),a.digital_id,a.name');
    $this->db->from('student a');
    $this->db->join($tab1, 'a.register_no=b.register_no');
    $this->db->join($tab2, 'b.registration_id=c.registration_id');
    $this->db->where($data);
    if($program==1111){
      $this->db->where('a.program',1111);
    }else{
       $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
    }
    $this->db->order_by('a.register_no');
    $query = $this->db->get();
    if ($query->num_rows()==0) {

      $this->db->select('distinct(a.register_no),a.digital_id,a.name');
      $this->db->from('student a');
      $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
      $this->db->join('mapping c', 'b.registration_id=c.registration_id');
      $this->db->where($data);
      if($program==1111){
        $this->db->where('a.program',1111);
      }else{
         $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
      }
      $this->db->order_by('a.register_no');
      $query = $this->db->get();
      if ($query->num_rows()==0) {
        $data = array(
         'b.subject_code' =>''.$subcode.'',
         'c.exam_registration_date'=>''.$cycle.'',
         'a.section_I'=>''.$section.''
     );
       $regno=$ccode.$batch;
        $this->db->select('distinct(a.register_no),a.digital_id,a.name');
        $this->db->from('student a');
        $this->db->join($tab1, 'a.register_no=b.register_no');
        $this->db->join($tab2, 'b.registration_id=c.registration_id');
        $this->db->where($data);
        $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
        $this->db->order_by('a.name');
        $query = $this->db->get();
      }
    }
   $studentcount=$query->num_rows();
//	echo $staffid.' '.$studentcount.' '.'</br>';
    if ($regulation==2018) {
      $table2='student_course_registration b';
    }
    if ($regulation>=2021) {
        $table2='student_course_registration_r2021 b';
    }
    if($sem==1){
      if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
    $ksection='c.section';
    }else{
    $ksection='c.section_I';
    }
    }else if($sem==2){
      if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
    $ksection='c.section';
    }else{
    $ksection='c.section_II';
    }
    }else{
      $ksection='c.section';
    }
   if($subtype==1){
       if ($section==NULL || $section=='' || $section=='all') {
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'b.staffid'=>$staffid,'c.status'=>'active');
       }else{
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'b.staffid'=>$staffid,$ksection=>$section,'c.status'=>'active');
       }
       $this->db->select('a.register_no,a.markid,a.gtotal as marks');
       $this->db->from('sat_marks a');
       $this->db->join($table2,'a.register_no=b.register_no and a.staffid=b.staffid');
       $this->db->join('student c','b.register_no=c.register_no');
       $this->db->where($idata);
       if($program==1111){
         $this->db->where('c.program',1111);
       }else{
          $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
       }
       $query2=$this->db->get();
       if($query2->num_rows() ==0){
         $this->db->select('a.register_no,a.markid,a.gtotal as marks');
         $this->db->from('sat_marks a');
         $this->db->join('student_course_registration b','a.register_no=b.register_no');
         $this->db->join('student c','b.register_no=c.register_no');
         $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
         $this->db->where($idata);
         if($program==1111){
           $this->db->where('c.program',1111);
         }else{
            $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
         }
         $query2=$this->db->get();
       }
   }else{
       if ($section==NULL || $section=='' || $section=='all') {
          $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'c.status'=>'active');
       }else{
          $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,$ksection=>$section,'c.status'=>'active');
       }
       $this->db->select('a.register_no,a.markid,a.gtotal as marks');
       $this->db->from('sat_marks a');
       $this->db->join($table2,'a.register_no=b.register_no');
       $this->db->join('student c','b.register_no=c.register_no');
       $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
       $this->db->where($idata);
       if($program==1111){
         $this->db->where('c.program',1111);
       }else{
          $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
       }
       $query2=$this->db->get();
       if($query2->num_rows() ==0){
         $this->db->select('a.register_no,a.markid,a.gtotal as marks');
         $this->db->from('sat_marks a');
         $this->db->join('student_course_registration b','a.register_no=b.register_no');
         $this->db->join('student c','b.register_no=c.register_no');
         $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
         $this->db->where($idata);
         if($program==1111){
           $this->db->where('c.program',1111);
         }else{
            $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
         }
         $query2=$this->db->get();
       }
   }
   $earray='';
   if($query2->num_rows() >0){
     $nomark=array();
     $yesmark=array();
    foreach ($query2->result() as $row2) {
      if($row2->marks=='AB' || is_numeric($row2->marks)){
         $yesmark[]=$row2->register_no;
      }else{
        $nomark[]=$row2->register_no;
        $earray .=$row2->register_no.',';

      }
    }
    if(count($yesmark) !=$studentcount ){
      if(count($nomark) >3){
         $earray="Multiple empty marks exits.";
      }
      //  echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
                //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
                  $branch=$this->GM->get_branch_info($program,$regulation);
                  $subject=$this->GM->get_subject_info($subcode);
                  $staff=$this->GM->get_staff_info($staffid);
          //echo $staffid.' '.$staff['staffname'].'</br>';
                  if($staff['staffname']=='' || $staff['staffname'] == null){
                    $staffname='';
                  }else{
                  $staffname=$staff['staffname'];
                  }
                  if ($section=='') {
                      $section='-';
                  }
                  $table[$i][$j++] = $sno++;
                  $table[$i][$j++] = $markid;
                  $table[$i][$j++] = $staffid;
                  $table[$i][$j++] = $staffname;
                  $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                  $table[$i][$j++] = $regulation;
                  $table[$i][$j++] = $sqlrow->batch;
                  $table[$i][$j++] = $section;
                  $table[$i][$j++] = $sem;
                  $table[$i][$j++] = $subcode.'-'.$subject['subname'];
                  $table[$i][$j++] = ucwords($subject['subtype']);
                  $table[$i++][$j] = rtrim($earray ?? '',",");
    }
   }else{
 //  echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
       //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
         $branch=$this->GM->get_branch_info($program,$regulation);
         $subject=$this->GM->get_subject_info($subcode);
         $staff=$this->GM->get_staff_info($staffid);
 //echo $staffid.' '.$staff['staffname'].'</br>';
         if($staff['staffname']=='' || $staff['staffname'] == null){
           $staffname='';
         }else{
         $staffname=$staff['staffname'];
         }
         if ($section=='') {
             $section='-';
         }
         $table[$i][$j++] = $sno++;
         $table[$i][$j++] = $markid;
         $table[$i][$j++] = $staffid;
         $table[$i][$j++] = $staffname;
         $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
         $table[$i][$j++] = $regulation;
         $table[$i][$j++] = $sqlrow->batch;
         $table[$i][$j++] = $section;
         $table[$i][$j++] = $sem;
         $table[$i][$j++] = $subcode.'-'.$subject['subname'];
         $table[$i][$j++] = ucwords($subject['subtype']);
         $table[$i++][$j] = 'Mark not entered';
   }
   $progress =round(($k/$total) * 100);
   $this->db->set(array('progress'=>$progress,'msg'=>$k.' out of '.$total.' process completed'));
   $this->db->update('progress');
   $k++;
  sleep(0);
session_write_close();
}
 }
 return array('result'=>true,'msg'=>'Pending SAT List','sat'=>$table);
 }
 else {
     return array('result'=>false,'msg'=>'Empty Data','sat'=>'');
 }
}
public function get_pending_internal_lab_project_entries($cycle){
  $type=array('project','lab');
        $this->db->select('a.subcode,a.sem,a.staffid, a.markid, a.program,a.batch,a.regulation,a.section,a.subtype,a.type as stype');
        $this->db->from('sublink a');
        $this->db->join('subject b','a.subcode=b.subject_code');
        $this->db->where('cycle',$cycle);
        $this->db->where_in('b.type',$type);
        $this->db->order_by('program');
        $sql = $this->db->get();
        $k=1;
        $total=$sql->num_rows();
 if($sql->num_rows() >0){
     $ccode=3122;
     $table=array();
     $sno=1;
     $i=0;
    foreach($sql->result() as $sqlrow){
         if($sqlrow->stype ==NULL || $sqlrow->stype==1){
     $j=0;
   $markid=$sqlrow->markid;
   $program=$sqlrow->program;
   $batch=substr($sqlrow->batch, 2);
   $section=$sqlrow->section;
   $regulation=$sqlrow->regulation;
   $sem=$sqlrow->sem;
   $subcode=$sqlrow->subcode;
   $staffid=$sqlrow->staffid;
   $subtype=$sqlrow->subtype;
   $mark_entry_count=0;
   $studentcount=0;

   if($sem==1){
     if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
   }else if($sem==2){
     if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
   }else{
     $ksection='a.section';
   }
if($subtype==1){
if ($section==NULL || $section=='' || $section=='all') {
 $data = array(
    'b.subject_code' =>''.$subcode.'',
    'b.staffid'=>$staffid,
    'c.exam_registration_date'=>''.$cycle.'',
    'a.status'=>'active'
);
} else {
 $data = array(
          'b.subject_code' =>''.$subcode.'',
          'b.staffid'=>$staffid,
          'c.exam_registration_date'=>''.$cycle.'',
           'a.status'=>'active',
          $ksection=>''.$section.''
      );
}
}else{
if ($section==NULL || $section=='' || $section=='all') {
 $data = array(
    'b.subject_code' =>''.$subcode.'',
    'c.exam_registration_date'=>''.$cycle.'',
     'a.status'=>'active'
);
} else {
 $data = array(
          'b.subject_code' =>''.$subcode.'',
          'c.exam_registration_date'=>''.$cycle.'',
           'a.status'=>'active',
          $ksection=>''.$section.''
      );
}
}
    if ($regulation==2018) {
      if($sqlrow->batch==2021){
        $tab1='student_course_registration b';
        $tab2='mapping c';
        $regno=$ccode.$batch.$program;
      }else{
        $tab1='student_course_registration b';
        $tab2='mapping c';
        $regno=$batch.$program;
      }
    }
    if ($regulation>=2021) {
        $tab1='student_course_registration_r2021 b';
        $tab2='mapping_r2021 c';
        if($program==1000 && $sem==1){
            $regno=$ccode.$batch;
          }else{
              $regno=$ccode.$batch.$program;
            }
    }
    $this->db->select('distinct(a.register_no),a.digital_id,a.name');
    $this->db->from('student a');
    $this->db->join($tab1, 'a.register_no=b.register_no');
    $this->db->join($tab2, 'b.registration_id=c.registration_id');
    $this->db->where($data);
    $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
    $this->db->order_by('a.register_no');
    $query = $this->db->get();
    if ($query->num_rows()==0) {
        $data = array(
         'b.subject_code' =>''.$subcode.'',
         'c.exam_registration_date'=>''.$cycle.'',
         'a.section_I'=>''.$section.''
     );
        $regno=$ccode.$batch;
        $this->db->select('distinct(a.register_no),a.digital_id,a.name');
        $this->db->from('student a');
        $this->db->join($tab1, 'a.register_no=b.register_no');
        $this->db->join($tab2, 'b.registration_id=c.registration_id');
        $this->db->where($data);
        $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
        $this->db->order_by('a.name');
        $query = $this->db->get();
    }
   $studentcount=$query->num_rows();
//	echo $staffid.' '.$studentcount.' '.'</br>';
if ($regulation==2018) {
    $table1='student_course_registration b';
}
if ($regulation>=2021) {
    $table1='student_course_registration_r2021 b';
}
if($sem==1){
  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='c.section';
}else{
$ksection='c.section_I';
}
}else if($sem==2){
  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='c.section';
}else{
$ksection='c.section_II';
}
}else{
  $ksection='c.section';
}
   if($subtype==1){
       if ($section==NULL || $section=='' || $section=='all') {
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'b.staffid'=>$staffid,'c.status'=>'active');
       }else{
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'b.staffid'=>$staffid,$ksection=>$section,'c.status'=>'active');
       }
       $this->db->select('a.register_no,a.markid,a.gtotal as marks');
       $this->db->from('internal_marks_lab a');
       $this->db->join($table1,'a.register_no=b.register_no and a.staffid=b.staffid');
       $this->db->join('student c','b.register_no=c.register_no');
       $this->db->where($idata);
       $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
       $query2=$this->db->get();
   }else{
       if ($section==NULL || $section=='' || $section=='all') {
          $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'c.status'=>'active');
       }else{
          $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,$ksection=>$section,'c.status'=>'active');
       }
       $this->db->select('a.register_no,a.markid,a.gtotal as marks');
       $this->db->from('internal_marks_lab a');
       $this->db->join($table1,'a.register_no=b.register_no');
       $this->db->join('student c','b.register_no=c.register_no');
       $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
       $this->db->where($idata);
       $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
       $query2=$this->db->get();
   }

   $earray='';
   if($query2->num_rows() >0){
     $nomark=array();
     $yesmark=array();
    foreach ($query2->result() as $row2) {
      if(is_numeric($row2->marks)){
         $yesmark[]=$row2->register_no;
      }else{
        $nomark[]=$row2->register_no;
        $earray .=$row2->register_no.',';

      }
    }
    if(count($yesmark) !=$studentcount ){
      if(count($nomark) >3){
         $earray="Multiple empty marks exits.";
      }
      //  echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
                //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
                  $branch=$this->GM->get_branch_info($program,$regulation);
                  $subject=$this->GM->get_subject_info($subcode);
                  $staff=$this->GM->get_staff_info($staffid);
          //echo $staffid.' '.$staff['staffname'].'</br>';
                  if($staff['staffname']=='' || $staff['staffname'] == null){
                    $staffname='';
                  }else{
                  $staffname=$staff['staffname'];
                  }
                  if ($section=='') {
                      $section='-';
                  }
                  $table[$i][$j++] = $sno++;
                  $table[$i][$j++] = $markid;
                  $table[$i][$j++] = $staffid;
                  $table[$i][$j++] = $staffname;
                  $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                  $table[$i][$j++] = $regulation;
                  $table[$i][$j++] = $sqlrow->batch;
                  $table[$i][$j++] = $section;
                  $table[$i][$j++] = $sem;
                  $table[$i][$j++] = $subcode.'-'.$subject['subname'];
                  $table[$i][$j++] = ucwords($subject['subtype']);
                  $table[$i++][$j] = rtrim($earray ?? '',",");
    }
   }else{
//  echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
       //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
         $branch=$this->GM->get_branch_info($program,$regulation);
         $subject=$this->GM->get_subject_info($subcode);
         $staff=$this->GM->get_staff_info($staffid);
 //echo $staffid.' '.$staff['staffname'].'</br>';
         if($staff['staffname']=='' || $staff['staffname'] == null){
           $staffname='';
         }else{
         $staffname=$staff['staffname'];
         }
         if ($section=='') {
             $section='-';
         }
         $table[$i][$j++] = $sno++;
         $table[$i][$j++] = $markid;
         $table[$i][$j++] = $staffid;
         $table[$i][$j++] = $staffname;
         $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
         $table[$i][$j++] = $regulation;
         $table[$i][$j++] = $sqlrow->batch;
         $table[$i][$j++] = $section;
         $table[$i][$j++] = $sem;
         $table[$i][$j++] = $subcode.'-'.$subject['subname'];
         $table[$i][$j++] = ucwords($subject['subtype']);
         $table[$i++][$j] = 'Mark not entered';
   }
   $progress =round(($k/$total) * 100);
   $this->db->set(array('progress'=>$progress,'msg'=>$k.' out of '.$total.' process completed'));
   $this->db->update('progress');
   $k++;
  sleep(0);
session_write_close();
}
 }
 return array('result'=>true,'msg'=>'Pending Internal Lab/Project List','lab'=>$table);
 }
 else {
     return array('result'=>false,'msg'=>'Empty Data','lab'=>'');
 }
}
public function get_pending_endsem_lab_project_entries($cycle){
  $type=array('project','lab');
        $this->db->select('a.subcode,a.sem,a.staffid, a.markid, a.program,a.batch,a.regulation,a.section,a.subtype');
        $this->db->from('sublink a');
        $this->db->join('subject b','a.subcode=b.subject_code');
        $this->db->where('cycle',$cycle);
        $this->db->where_in('b.type',$type);
        $this->db->order_by('program');
        $sql = $this->db->get();
        $k=1;
        $total=$sql->num_rows();
 if($sql->num_rows() >0){
     $ccode=3122;
     $table=array();
     $sno=1;
     $i=0;
    foreach($sql->result() as $sqlrow){
     $j=0;
   $markid=$sqlrow->markid;
   $program=$sqlrow->program;
   $batch=substr($sqlrow->batch, 2);
   $section=$sqlrow->section;
   $regulation=$sqlrow->regulation;
   $sem=$sqlrow->sem;
   $subcode=$sqlrow->subcode;
   $staffid=$sqlrow->staffid;
   $subtype=$sqlrow->subtype;
   $mark_entry_count=0;
   $studentcount=0;
   if($sem==1){
     if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
   }else if($sem==2){
     if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
   }else{
     $ksection='a.section';
   }
if($subtype==1){
if ($section==NULL || $section=='' || $section=='all') {
 $data = array(
    'b.subject_code' =>''.$subcode.'',
    'b.staffid'=>$staffid,
    'c.exam_registration_date'=>''.$cycle.'',
    'a.status'=>'active'
);
} else {
 $data = array(
          'b.subject_code' =>''.$subcode.'',
          'b.staffid'=>$staffid,
          'c.exam_registration_date'=>''.$cycle.'',
           'a.status'=>'active',
          $ksection=>''.$section.''
      );
}
}else{
if ($section==NULL || $section=='' || $section=='all') {
 $data = array(
    'b.subject_code' =>''.$subcode.'',
    'c.exam_registration_date'=>''.$cycle.'',
     'a.status'=>'active'
);
} else {
 $data = array(
          'b.subject_code' =>''.$subcode.'',
          'c.exam_registration_date'=>''.$cycle.'',
           'a.status'=>'active',
          $ksection=>''.$section.''
      );
}
}
    if ($regulation==2018) {
      if($sqlrow->batch==2021){
        $tab1='student_course_registration b';
        $tab2='mapping c';
        $regno=$ccode.$batch.$program;
      }else{
        $tab1='student_course_registration b';
        $tab2='mapping c';
        $regno=$batch.$program;
      }
    }
    if ($regulation>=2021) {
        $tab1='student_course_registration_r2021 b';
        $tab2='mapping_r2021 c';
        if($program==1000 && $sem==1){
            $regno=$ccode.$batch;
          }else{
              $regno=$ccode.$batch.$program;
            }
    }
    $this->db->select('distinct(a.register_no),a.digital_id,a.name');
    $this->db->from('student a');
    $this->db->join($tab1, 'a.register_no=b.register_no');
    $this->db->join($tab2, 'b.registration_id=c.registration_id');
    $this->db->where($data);
    $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
    $this->db->order_by('a.register_no');
    $query = $this->db->get();
    if ($query->num_rows()==0) {

      $this->db->select('distinct(a.register_no),a.digital_id,a.name');
      $this->db->from('student a');
      $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
      $this->db->join('mapping c', 'b.registration_id=c.registration_id');
      $this->db->where($data);
      $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
      $this->db->order_by('a.register_no');
      $query = $this->db->get();
      if ($query->num_rows()==0) {
        $data = array(
         'b.subject_code' =>''.$subcode.'',
         'c.exam_registration_date'=>''.$cycle.'',
         'a.section_I'=>''.$section.''
     );
        $regno=$ccode.$batch;
        $this->db->select('distinct(a.register_no),a.digital_id,a.name');
        $this->db->from('student a');
        $this->db->join($tab1, 'a.register_no=b.register_no');
        $this->db->join($tab2, 'b.registration_id=c.registration_id');
        $this->db->where($data);
        $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
        $this->db->order_by('a.name');
        $query = $this->db->get();
      }
    }
    //echo $this->db->last_query().'</br></br>';
   $studentcount=$query->num_rows();
//	echo $staffid.' '.$studentcount.' '.'</br>';
if ($regulation==2018) {
    $table1='student_course_registration b';
}
if ($regulation>=2021) {
    $table1='student_course_registration_r2021 b';
}
if($sem==1){
  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='c.section';
}else{
$ksection='c.section_I';
}
}else if($sem==2){
  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='c.section';
}else{
$ksection='c.section_II';
}
}else{
  $ksection='c.section';
}
   if($subtype==1){
       if ($section==NULL || $section=='' || $section=='all') {
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'b.staffid'=>$staffid,'c.status'=>'active');
       }else{
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'b.staffid'=>$staffid,$ksection=>$section,'c.status'=>'active');
       }
       $this->db->select('a.register_no,a.markid,a.marks');
       $this->db->from('esemlab_marks a');
       $this->db->join($table1,'a.register_no=b.register_no and a.staffid=b.staffid');
       $this->db->join('student c','b.register_no=c.register_no');
       $this->db->where($idata);
       $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
       $query2=$this->db->get();

       if($query2->num_rows() ==0){
         $this->db->select('a.register_no,a.markid,a.marks');
         $this->db->from('esem_arrearlab_marks a');
         $this->db->join('student_course_registration b','a.register_no=b.register_no and a.staffid=b.staffid');
         $this->db->join('student c','b.register_no=c.register_no');
         $this->db->where($idata);
         $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
         $query2=$this->db->get();
       }
   }else{
       if ($section==NULL || $section=='' || $section=='all') {
          $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'c.status'=>'active');
       }else{
          $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,$ksection=>$section,'c.status'=>'active');
       }
       $this->db->select('a.register_no,a.markid,a.marks');
       $this->db->from('esemlab_marks a');
       $this->db->join($table1,'a.register_no=b.register_no');
       $this->db->join('student c','b.register_no=c.register_no');
       $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
       $this->db->where($idata);
       $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
       $query2=$this->db->get();
       if($query2->num_rows() ==0){
         $this->db->select('a.register_no,a.markid,a.marks');
         $this->db->from('esem_arrearlab_marks a');
         $this->db->join('student_course_registration b','a.register_no=b.register_no');
         $this->db->join('student c','b.register_no=c.register_no');
         $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
         $this->db->where($idata);
         $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
         $query2=$this->db->get();
       }
   }
   $earray='';
   if($query2->num_rows() >0){
     $nomark=array();
     $yesmark=array();
    foreach ($query2->result() as $row2) {
      if($row2->marks =='AB' || is_numeric($row2->marks)){
         $yesmark[]=$row2->register_no;
        // $earray.=$row2->marks.',';
      }else{
        $nomark[]=$row2->register_no;
        $earray .=$row2->register_no.',';

      }
    }
    if(count($yesmark) !=$studentcount ){
      if(count($nomark) >3){
         $earray="Multiple empty marks exits.";
      }
      //  echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
                //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
                  $branch=$this->GM->get_branch_info($program,$regulation);
                  $subject=$this->GM->get_subject_info($subcode);
                  $staff=$this->GM->get_staff_info($staffid);
          //echo $staffid.' '.$staff['staffname'].'</br>';
                  if($staff['staffname']=='' || $staff['staffname'] == null){
                    $staffname='';
                  }else{
                  $staffname=$staff['staffname'];
                  }
                  if ($section=='') {
                      $section='-';
                  }
                  $table[$i][$j++] = $sno++;
                  $table[$i][$j++] = $markid;
                  $table[$i][$j++] = $staffid;
                  $table[$i][$j++] = $staffname;
                  $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                  $table[$i][$j++] = $regulation;
                  $table[$i][$j++] = $sqlrow->batch;
                  $table[$i][$j++] = $section;
                  $table[$i][$j++] = $sem;
                  $table[$i][$j++] = $subcode.'-'.$subject['subname'];
                  $table[$i][$j++] = ucwords($subject['subtype']);
                  $table[$i++][$j] = rtrim($earray ?? '',",");
    }
   }else{
 //  echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
       //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
         $branch=$this->GM->get_branch_info($program,$regulation);
         $subject=$this->GM->get_subject_info($subcode);
         $staff=$this->GM->get_staff_info($staffid);
 //echo $staffid.' '.$staff['staffname'].'</br>';
         if($staff['staffname']=='' || $staff['staffname'] == null){
           $staffname='';
         }else{
         $staffname=$staff['staffname'];
         }
         if ($section=='') {
             $section='-';
         }
         $table[$i][$j++] = $sno++;
         $table[$i][$j++] = $markid;
         $table[$i][$j++] = $staffid;
         $table[$i][$j++] = $staffname;
         $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
         $table[$i][$j++] = $regulation;
         $table[$i][$j++] = $sqlrow->batch;
         $table[$i][$j++] = $section;
         $table[$i][$j++] = $sem;
         $table[$i][$j++] = $subcode.'-'.$subject['subname'];
         $table[$i][$j++] = ucwords($subject['subtype']);
         $table[$i++][$j] = 'Mark not entered';
   }
   $progress =round(($k/$total) * 100);
   $this->db->set(array('progress'=>$progress,'msg'=>$k.' out of '.$total.' process completed'));
   $this->db->update('progress');
   $k++;
  sleep(0);
session_write_close();
 }
 return array('result'=>true,'msg'=>'Pending Endsem Lab/Project List','esem'=>$table);
 }
 else {
     return array('result'=>false,'msg'=>'Empty Data','esem'=>'');
 }
}
public function get_pending_assignment_entries($cycle,$ass){
         if($ass==1){
            $type=array('theory','tcpc','lit1','lit2','lit3','lit4','lit5','lit6','lit7','lit8','lit9','lit10');
         }else{
            $type=array('theory');
         }
         $this->db->select('a.subcode,a.sem,a.staffid, a.markid, a.program,a.batch,a.regulation,a.section,a.subtype,a.type as stype');
         $this->db->from('sublink a');
         $this->db->join('subject b','a.subcode=b.subject_code');
         $this->db->where('cycle',$cycle);
         $this->db->where_in('b.type',$type);
         $this->db->order_by('program');
         $sql = $this->db->get();
         $k=1;
         $total=$sql->num_rows();

  if($sql->num_rows() >0){
      $ccode=3122;
      $table=array();
      $sno=1;
      $i=0;
     foreach($sql->result() as $sqlrow){
          if($sqlrow->stype ==NULL || $sqlrow->stype==1){
      $j=0;
    $markid=$sqlrow->markid;
    $program=$sqlrow->program;
    $batch=substr($sqlrow->batch, 2);
    $section=$sqlrow->section;
    $regulation=$sqlrow->regulation;
    $sem=$sqlrow->sem;
    $subcode=$sqlrow->subcode;
    $staffid=$sqlrow->staffid;
    $subtype=$sqlrow->subtype;
    $mark_entry_count=0;
    $studentcount=0;
    if($sem==1){
      if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
    }else if($sem==2){
      if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
    }else{
      $ksection='a.section';
    }
if($subtype==1){
if ($section==NULL || $section=='' || $section=='all') {
  $data = array(
     'b.subject_code' =>''.$subcode.'',
     'b.staffid'=>$staffid,
     'c.exam_registration_date'=>''.$cycle.'',
     'a.status'=>'active'
 );
} else {
  $data = array(
           'b.subject_code' =>''.$subcode.'',
           'b.staffid'=>$staffid,
           'c.exam_registration_date'=>''.$cycle.'',
            'a.status'=>'active',
           $ksection=>''.$section.''
       );
}
}else{
if ($section==NULL || $section=='' || $section=='all') {
  $data = array(
     'b.subject_code' =>''.$subcode.'',
     'c.exam_registration_date'=>''.$cycle.'',
      'a.status'=>'active'
 );
} else {
  $data = array(
           'b.subject_code' =>''.$subcode.'',
           'c.exam_registration_date'=>''.$cycle.'',
            'a.status'=>'active',
           $ksection=>''.$section.''
       );
}
}
     if ($regulation==2018) {
       if($sqlrow->batch==2021){
         $tab1='student_course_registration b';
         $tab2='mapping c';
         $regno=$ccode.$batch.$program;
       }else{
         $tab1='student_course_registration b';
         $tab2='mapping c';
         $regno=$batch.$program;
       }
     }
     if ($regulation>=2021) {
         $tab1='student_course_registration_r2021 b';
         $tab2='mapping_r2021 c';
         if($program==1000 && $sem==1){
             $regno=$ccode.$batch;
           }else{
               $regno=$ccode.$batch.$program;
             }
     }
     $this->db->select('distinct(a.register_no),a.digital_id,a.name');
     $this->db->from('student a');
     $this->db->join($tab1, 'a.register_no=b.register_no');
     $this->db->join($tab2, 'b.registration_id=c.registration_id');
     $this->db->where($data);
     if($program==1111){
       $this->db->where('a.program',1111);
     }else{
        $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
     }
     $this->db->order_by('a.register_no');
     $query = $this->db->get();
     if ($query->num_rows()==0) {
       $this->db->select('distinct(a.register_no),a.digital_id,a.name');
       $this->db->from('student a');
       $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
       $this->db->join('mapping c', 'b.registration_id=c.registration_id');
       $this->db->where($data);
       if($program==1111){
         $this->db->where('a.program',1111);
       }else{
          $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
       }
       $this->db->order_by('a.register_no');
       $query = $this->db->get();
       if ($query->num_rows()==0) {

         $data = array(
          'b.subject_code' =>''.$subcode.'',
          'c.exam_registration_date'=>''.$cycle.'',
          'a.section_I'=>''.$section.''
      );
         $regno=$ccode.$batch;
         $this->db->select('distinct(a.register_no),a.digital_id,a.name');
         $this->db->from('student a');
         $this->db->join($tab1, 'a.register_no=b.register_no');
         $this->db->join($tab2, 'b.registration_id=c.registration_id');
         $this->db->where($data);
         $this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
         $this->db->order_by('a.name');
         $query = $this->db->get();
       }
     }
    $studentcount=$query->num_rows();
//	echo $staffid.' '.$studentcount.' '.'</br>';
if ($regulation==2018) {
       $table1='student_course_registration b';
}
if ($regulation>=2021) {
    $table1='student_course_registration_r2021 b';
}
if($sem==1){
  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='c.section';
}else{
$ksection='c.section_I';
}
}else if($sem==2){
  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
$ksection='c.section';
}else{
$ksection='c.section_II';
}
}else{
  $ksection='c.section';
}
    if($subtype==1){
        if ($section==NULL || $section=='' || $section=='all') {
            $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.assignment'=>$ass,'b.staffid'=>$staffid,'c.status'=>'active');
        }else{
            $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.assignment'=>$ass,'b.staffid'=>$staffid,$ksection=>$section,'c.status'=>'active');
        }
        $this->db->select('a.register_no,a.markid,a.marks');
        $this->db->from('assignment_marks a');
        $this->db->join($table1,'a.register_no=b.register_no and a.staffid=b.staffid');
        $this->db->join('student c','b.register_no=c.register_no');
        $this->db->where($idata);
        if($program==1111){
          $this->db->where('c.program',1111);
        }else{
           $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
        }
        $query2=$this->db->get();
        if($query2->num_rows() ==0){
          $this->db->select('a.register_no,a.markid,a.marks');
          $this->db->from('assignment_marks a');
          $this->db->join('student_course_registration b','a.register_no=b.register_no and a.staffid=b.staffid');
          $this->db->join('student c','b.register_no=c.register_no');
          $this->db->where($idata);
          if($program==1111){
            $this->db->where('c.program',1111);
          }else{
             $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
          }
          $query2=$this->db->get();
        }
    }else{
        if ($section==NULL || $section=='' || $section=='all') {
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.assignment'=>$ass,'c.status'=>'active');
        }else{
           $idata=array('a.cycle'=>$cycle,'a.markid'=>$markid,'a.assignment'=>$ass,$ksection=>$section,'c.status'=>'active');
        }
        $this->db->select('a.register_no,a.markid,a.marks');
        $this->db->from('assignment_marks a');
        $this->db->join($table1,'a.register_no=b.register_no');
        $this->db->join('student c','b.register_no=c.register_no');
        $this->db->join('sublink d','d.markid=a.markid and d.subcode=b.subject_code');
        $this->db->where($idata);
        if($program==1111){
          $this->db->where('c.program',1111);
        }else{
           $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
        }
        $query2=$this->db->get();
        if($query2->num_rows() ==0){
          $this->db->select('a.register_no,a.markid,a.marks');
          $this->db->from('assignment_marks a');
          $this->db->join('student_course_registration b','a.register_no=b.register_no and a.staffid=b.staffid');
          $this->db->join('student c','b.register_no=c.register_no');
          $this->db->where($idata);
          if($program==1111){
            $this->db->where('c.program',1111);
          }else{
             $this->db->where('c.register_no LIKE'.'"'.$regno.'%"');
          }
          $query2=$this->db->get();
        }
    }
    $earray='';
    if($query2->num_rows() >0){
      $nomark=array();
      $yesmark=array();
     foreach ($query2->result() as $row2) {
       if(is_numeric($row2->marks)){
          $yesmark[]=$row2->register_no;
       }else{
         $nomark[]=$row2->register_no;
         $earray .=$row2->register_no.',';

       }
     }
     if(count($yesmark) !=$studentcount ){
       if(count($nomark) >3){
          $earray="Multiple empty marks exits.";
       }
         //echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
                 //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
	        if(count($nomark) >0)	{
                   $branch=$this->GM->get_branch_info($program,$regulation);
                   $subject=$this->GM->get_subject_info($subcode);
                   $staff=$this->GM->get_staff_info($staffid);
           //echo $staffid.' '.$staff['staffname'].'</br>';
                   if($staff['staffname']=='' || $staff['staffname'] == null){
                     $staffname='';
                   }else{
                   $staffname=$staff['staffname'];
                   }
                   if ($section=='') {
                       $section='-';
                   }
                   $table[$i][$j++] = $sno++;
                   $table[$i][$j++] = $markid;
                   $table[$i][$j++] = $staffid;
                   $table[$i][$j++] = $staffname;
                   $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
                   $table[$i][$j++] = $regulation;
                   $table[$i][$j++] = $sqlrow->batch;
                   $table[$i][$j++] = $section;
                   $table[$i][$j++] = $sem;
                   $table[$i][$j++] = $subcode.'-'.$subject['subname'];
                   $table[$i][$j++] = ucwords($subject['subtype']);
                   $table[$i++][$j] = rtrim($earray ?? '',",");

	 }
     }
    }else{
  //  echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
        //   echo $staffid.' '.$markid.' '.$program.' '.  $studentcount.' '.$mark_entry_count.' '.$cat.'<br>';
          $branch=$this->GM->get_branch_info($program,$regulation);
          $subject=$this->GM->get_subject_info($subcode);
          $staff=$this->GM->get_staff_info($staffid);
  //echo $staffid.' '.$staff['staffname'].'</br>';
          if($staff['staffname']=='' || $staff['staffname'] == null){
            $staffname='';
          }else{
          $staffname=$staff['staffname'];
          }
          if ($section=='') {
              $section='-';
          }
          $table[$i][$j++] = $sno++;
          $table[$i][$j++] = $markid;
          $table[$i][$j++] = $staffid;
          $table[$i][$j++] = $staffname;
          $table[$i][$j++] = $branch['degree'].' '.$branch['programname'];
          $table[$i][$j++] = $regulation;
          $table[$i][$j++] = $sqlrow->batch;
          $table[$i][$j++] = $section;
          $table[$i][$j++] = $sem;
          $table[$i][$j++] = $subcode.'-'.$subject['subname'];
          $table[$i][$j++] = ucwords($subject['subtype']);
          $table[$i++][$j] = 'Mark not entered';
    }
    $progress =round(($k/$total) * 100);
    $this->db->set(array('progress'=>$progress,'msg'=>$k.' out of '.$total.' process completed'));
    $this->db->update('progress');
    $k++;
   sleep(0);
 session_write_close();
}
  }
  return array('result'=>true,'msg'=>'Pending Assignment List','ass'=>$table);
  }
  else {
      return array('result'=>false,'msg'=>'Empty Data','ass'=>'');
  }
}
    public function lock_unlock_cat($regulation, $markid, $subcode, $cat, $cycle, $staffid, $status)
    {
		 if($status==1){
			 $msg='Internal marks locked';
		 }else{
			 $msg='Internal marks unlocked';
		 }
      $subject=$this->GM->get_subject_info($subcode);
      $subtype=$subject['subtype'];
      if ($subtype=='project' || $subtype=='lab' || $subtype=='lit1' || $subtype=='lit2' || $subtype=='lit3' || $subtype=='lit4' || $subtype=='lit5' || $subtype=='lit6' || $subtype=='lit7' || $subtype=='lit8' || $subtype=='lit9' || $subtype=='lit10' || $subtype=='tcpc') {
          $table='attendance_general';
      } else {
          if ($subcode=='UGE1177' || $subcode=='UGE2177' || $subcode=='UGE3176') {
              $table='attendance_eg';
          } else {

                 if ($regulation==2018) {
                      $table='attendance_R2018';
                } elseif ($regulation >= 2021 && $regulation <= 2023) {
                   $table='attendance_R2021';
                }else if($regulation >= 2024){
                     if($cycle >= '2025-11-01'){
                       $table='attendance_R2025';
                    }else{
                        $table='attendance_R2021';
                    }

                }else if($regulation >= 2025){
                    $table='attendance_R2025';
                }

          }
      }
        $data=array('markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);
        $this->db->select('markid');
        $this->db->where($data);
        $query=$this->db->get($table);
        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update($table);
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }
    public function lock_unlock_assignment($regulation, $markid, $subcode,$ass, $cycle, $staffid, $status)
    {
     if($status==1){
       $msg='Assignment marks locked';
     }else{
       $msg='Assignment marks unlocked';
     }
        $data=array('markid'=>$markid,'staffid'=>$staffid,'assignment'=>$ass,'cycle'=>$cycle);
        $this->db->select('markid');
        $this->db->where($data);
      //  var_dump($data);
        $query=$this->db->get('assignment_status');
        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update('assignment_status');
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }
    public function lock_unlock_sat($regulation, $markid, $subcode,$sat, $cycle, $staffid, $status)
    {
     if($status==1){
       $msg='SAT marks locked';
     }else{
       $msg='SAT marks unlocked';
     }
        $data=array('markid'=>$markid,'staffid'=>$staffid,'sat'=>$sat,'cycle'=>$cycle);
        $this->db->select('markid');
        $this->db->where($data);
        $query=$this->db->get('attendance_sat');
        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update('attendance_sat');
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }
    public function lock_unlock_esemlab($regulation, $markid, $subcode, $cycle, $staffid, $status)
    {
     if($status==1){
       $msg='Endsem Project/Lab marks locked';
     }else{
       $msg='Endsem Project/Lab marks unlocked';
     }
        $data=array('markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle);
        $this->db->select('markid');
        $this->db->where($data);
        $query=$this->db->get('esemlab_status');
        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update('esemlab_status');
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }
    public function lock_unlock_project_lab($regulation, $markid, $subcode, $cycle, $staffid, $status)
    {
     if($status==1){
       $msg='Project/Lab Internal marks locked';
     }else{
       $msg='Project/Lab Internal marks unlocked';
     }
        $data=array('markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle);
        $this->db->select('markid');
        $this->db->where($data);
        $query=$this->db->get('attendance_lab');
        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update('attendance_lab');
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }

    public function lock_unlock_arrear_esemlab($regulation, $markid, $subcode, $cycle, $staffid, $status)
    {
     if($status==1){
       $msg='Arrear Project/Lab Internal marks locked';
     }else{
       $msg='Arrear Project/Lab Internal marks unlocked';
     }
        $data=array('markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle);
        $this->db->select('markid');
        $this->db->where($data);
        $query=$this->db->get('arrearlab_status');
        if ($query->num_rows()>0) {
            $this->db->set('status', $status);
            $this->db->where($data);
            $this->db->update('arrearlab_status');
            return array('result'=>true, 'msg'=>$msg);
        } else {
            return array('result'=>false, 'msg'=>'Failed!');
        }
    }
    // public function generate_mark_id($cycle)//old mark id generation
    // {
    //     $arr=array();
    //     $this->db->select('id,program,batch,regulation,section,subcode,sem,cycle');
    //     $this->db->where('cycle', $cycle);
    //     $this->db->order_by('id');
    //     $query=$this->db->get('sublink');
    //     if ($query->num_rows() >0) {
    //         $result = $query->result();
    //         $count = 0;
    //         $start =100001;
    //         foreach ($result as $row) {
    //             $program =$row->program;
    //             $batch=$row->batch;
    //             $regulation=$row->regulation;
    //             //$row->section=='' ? $section='NULL' : $section=$row->section;
    //             if ($row->section=='' || $row->section==null) {
    //                 $section='N';
    //             } else {
    //                 $section=$row->section;
    //             }
    //             $subcode=$row->subcode;
    //             $sem=$row->sem;
    //             $string=$program.'|'.$batch.'|'.$regulation.'|'.$section.'|'.$subcode.'|'.$staffid.'|'.$sem.'|'.$cycle;
    //             $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'section'=>$row->section,'subcode'=>$subcode,'staffid'=>$staffid,'sem'=>$sem,'cycle'=>$cycle);//previously used
    //
    //             if (in_array($string, $arr)) {
    //             } else {
    //                 array_push($arr, $string);
    //                 $this->db->set('markid', $start);
    //                 $this->db->where($data);
    //                 $this->db->update('sublink');
    //                 $start++;
    //             }
    //         }
    //         //    print_r($arr);
    //         return array('result'=>true, 'msg'=>'Mark IDs generated');
    //     } else {
    //         return array('result'=>false, 'msg'=>'Failed To Generate Mark IDs');
    //     }
    // }
    public function generate_mark_id($cycle)//new markid generation.same id for different programmes
    {
        $arr=array();
        $this->db->select('*');
       $this->db->where('cycle', $cycle);
       $this->db->where('markid is NULL');
        $this->db->order_by('id');
        $query=$this->db->get('sublink');
        if ($query->num_rows() >0) {
            $result = $query->result();
            $count = 0;
            $this->db->select('max(markid) as max');
            $maxres=$this->db->get('sublink');
            if($maxres->num_rows() >0){
              $maxrow=$maxres->row();
              $start =$maxrow->max;
              $start=$start+1;
            }
            foreach ($result as $row) {
                $program =$row->program;
                $batch=$row->batch;
                $regulation=$row->regulation;
                $staffid=$row->staffid;
                $subtype=$row->subtype;
                //$row->section=='' ? $section='NULL' : $section=$row->section;
                if ($row->section=='' || $row->section==null) {
                    $section='N';
                } else {
                    $section=$row->section;
                }
                $subcode=$row->subcode;
                $sem=$row->sem;
                if ($subtype==0) {
                    $string=$program.'|'.$batch.'|'.$regulation.'|'.$section.'|'.$subcode.'|'.$sem.'|'.$cycle.'|'.$staffid;
                    $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'section'=>$row->section,'subcode'=>$subcode,'staffid'=>$staffid,'sem'=>$sem,'cycle'=>$cycle);//previously used
                } elseif ($subtype==1) {
                    $string=$subcode.'|'.$staffid.'|'.$cycle;
                    $data=array('subcode'=>$subcode,'staffid'=>$staffid,'cycle'=>$cycle);
                }
                //$string=$program.$batch.$regulation.$section.$subcode.$sem;
                //echo $string.'  '.$start."</br>";
                if (in_array($string, $arr)) {
                } else {
                    array_push($arr, $string);
                    $this->db->set('markid', $start);
                    $this->db->where($data);
                    $this->db->update('sublink');
                    $start++;
                }
            }
            //    print_r($arr);
            return array('result'=>true, 'msg'=>'Mark IDs generated');
        } else {
            return array('result'=>false, 'msg'=>'Failed To Generate Mark IDs');
        }
    }
    public function upload_cat_marks_general($digital_id, $markid, $staffid, $cat, $A1, $A2, $A3, $A4, $B5, $B6, $B7, $C8A, $C8B, $C9A, $C9B, $C10A, $C10B, $C11A, $C11B, $gtotal, $gtotalto100, $gtotalto15, $att, $attper, $cycle, $remarks)
    {
        $data=array('register_no'=>$digital_id,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);
        $idata=array('register_no'=>$digital_id,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'B5'=>$B5,'B6'=>$B6,'B7'=>$B7,'C8A'=>$C8A,'C8B'=>$C8B,
'C9A'=>$C9A,'C9B'=>$C9B,'C10A'=>$C10A,'C10B'=>$C10B,'C11A'=>$C11A,'C11B'=>$C11B,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$att,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>$remarks);
        $udata=array('A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'B5'=>$B5,'B6'=>$B6,'B7'=>$B7,'C8A'=>$C8A,'C8B'=>$C8B,
'C9A'=>$C9A,'C9B'=>$C9B,'C10A'=>$C10A,'C10B'=>$C10B,'C11A'=>$C11A,'C11B'=>$C11B,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$att,'attper'=>$attper,'remarks'=>$remarks,'modified_time'=>date("Y-m-d h:i:sa"));
        $this->db->select("register_no,markid,staffid,cat,cycle");
        $this->db->where($data);
        $query=$this->db->get('internal_marks_R2021');
        if ($query->num_rows() >0) {
            $this->db->set($udata);
            $this->db->where($data);
            $this->db->update('internal_marks_R2021');
        } else {
            $this->db->insert('internal_marks_R2021', $idata);
        }
    }
    public function upload_cat_marks_eg($digital_id, $markid, $staffid, $cat, $A1, $A2, $A3, $A4, $B5, $B6, $gtotal, $gtotalto100, $gtotalto15, $att, $attper, $cycle, $remarks)
    {
        $data=array('register_no'=>$digital_id,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);
        $idata=array('register_no'=>$digital_id,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'B5'=>$B5,'B6'=>$B6,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$att,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>$remarks);
        $udata=array('A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'B5'=>$B5,'B6'=>$B6,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$att,'attper'=>$attper,'remarks'=>$remarks,'modified_time'=>date("Y-m-d h:i:sa"));
        $this->db->select("register_no,markid,staffid,cat,cycle");
        $this->db->where($data);
        $query=$this->db->get('internal_marks_eg');
        if ($query->num_rows() >0) {
            $this->db->set($udata);
            $this->db->where($data);
            $this->db->update('internal_marks_eg');
        } else {
            $this->db->insert('internal_marks_eg', $idata);
        }
    }
    public function get_overall_cat_report($cycle, $branch, $batch, $section, $sem)
    {
      $program=$branch;
      if($sem==1){
        if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
          $ksection='a.section';
         }else{
            $ksection='a.section_I';
          }
      }else if($sem==2){
        if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
      }else{
        $ksection='a.section';
      }
        $ccode=3122;
        if ($batch >=2021) {
             $getbranch=$this->GM->get_branch_info($branch);
             if($getbranch['degree']=='M.E.' || $getbranch['degree']=='M.Tech.' || $getbranch['degree']=='M.B.A'){
               $regno=$ccode.substr($batch, -2).$branch;
                 if($section==NULL || $section=='' || $section=='all'){
                $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
              }else{
                $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
              }
              $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
              $this->db->from('student a');
              $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
              $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
              $this->db->where($data);
              $this->db->where("a.register_no like '%".$regno."%'");
              $this->db->order_by('b.register_no');
              $query=$this->db->get();
             if($query->num_rows() ==0){
             $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
              $this->db->from('student a');
              $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
              $this->db->join('mapping c', 'b.registration_id=c.registration_id');
              $this->db->where($data);
              $this->db->where("a.register_no like '%".$regno."%'");
              $this->db->order_by('b.register_no');
              $query=$this->db->get();
             }
                    if($section==NULL || $section=='' || $section=='all'){
                     $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                   }else{
                     $data2=array('a.year_of_joining'=>$batch,$ksection=>$section, 'b.semester'=>$sem);
                   }
                  $this->db->select('distinct(b.subject_code) as subcode,c.type');
                  $this->db->from('student a');
                  $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                  $this->db->join('subject c', 'b.subject_code=c.subject_code');
                  $this->db->where($data2);
                  $this->db->where("a.register_no like '%".$regno."%'");
                  $this->db->where_not_in('c.type', array('lab','project'));
                  $this->db->order_by('b.subject_code');
                  $query22=$this->db->get();
                  if($query22->num_rows() ==0){
                 $this->db->select('distinct(b.subject_code) as subcode,c.type');
                  $this->db->from('student a');
                  $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                  $this->db->join('subject c', 'b.subject_code=c.subject_code');
                  $this->db->where($data2);
                  $this->db->where("a.register_no like '%".$regno."%'");
                  $this->db->where_not_in('c.type', array('lab','project'));
                  $this->db->order_by('b.subject_code');
                  $query22=$this->db->get();
            }
//Get LAB
            $this->db->select('distinct(b.subject_code) as subcode,c.type');
            $this->db->from('student a');
            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
            $this->db->join('subject c', 'b.subject_code=c.subject_code');
            $this->db->where($data2);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->where_in('c.type', array('lab','project'));
            $this->db->order_by('b.subject_code');
            $query44=$this->db->get();
            if($query44->num_rows() ==0){
           $this->db->select('distinct(b.subject_code) as subcode,c.type');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('subject c', 'b.subject_code=c.subject_code');
            $this->db->where($data2);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->where_in('c.type', array('lab','project'));
            $this->db->order_by('b.subject_code');
            $query44=$this->db->get();
      }
          }else{
              if($sem==1 && $branch==1000){
                $regno=$ccode.substr($batch, -2);
                if($section==NULL || $section=='' || $section=='all'){
                 $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
               }else{
                 $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
               }
               $data=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
               $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
               $this->db->from('student a');
               $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
               $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
               $this->db->where($data);
               $this->db->order_by('a.digital_id');
               $query=$this->db->get();
            if($query->num_rows() ==0){
              $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
               $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
               $this->db->from('student a');
               $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
               $this->db->join('mapping c', 'b.registration_id=c.registration_id');
               $this->db->where($data);
               $this->db->order_by('a.register_no');
               $query=$this->db->get();
            }
               $data2=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem);
               $this->db->select('distinct(b.subject_code) as subcode,c.type');
               $this->db->from('student a');
               $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
               $this->db->join('subject c', 'b.subject_code=c.subject_code');
               $this->db->where($data2);
               $this->db->where_not_in('c.type', array('lab','project'));
               $this->db->order_by('b.subject_code');
              $query22=$this->db->get();
            //  echo $this->db->last_query();
         if($query22->num_rows() ==0){
            $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
               $this->db->select('distinct(b.subject_code) as subcode,c.type');
               $this->db->from('student a');
               $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
               $this->db->join('subject c', 'b.subject_code=c.subject_code');
               $this->db->where($data2);
               $this->db->where_not_in('c.type', array('lab','project'));
               $this->db->order_by('b.subject_code');
              $query22=$this->db->get();
          }
           $data2=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem);
           $this->db->select('distinct(b.subject_code) as subcode,c.type');
           $this->db->from('student a');
           $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
           $this->db->join('subject c', 'b.subject_code=c.subject_code');
           $this->db->where($data2);
           $this->db->where_in('c.type', array('lab','project'));
           $this->db->order_by('b.subject_code');
          $query44=$this->db->get();
          // echo $this->db->last_query();
      if($query44->num_rows() ==0){
         $data2=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem);
           $this->db->select('distinct(b.subject_code) as subcode,c.type');
           $this->db->from('student a');
           $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
           $this->db->join('subject c', 'b.subject_code=c.subject_code');
           $this->db->where($data2);
           $this->db->where_in('c.type',array('lab','project'));
           $this->db->order_by('b.subject_code');
          $query44=$this->db->get();
       }
       //echo $this->db->last_query();
        }else{
                $regno=$ccode.substr($batch, -2).$branch;
                if($section==NULL || $section=='' || $section=='all'){
                 $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
               }else{
                 $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
               }
                 $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                 $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                 $this->db->where($data);
                 $this->db->where("a.register_no like '%".$regno."%'");
                 $this->db->order_by('b.register_no');
                 $query=$this->db->get();
               if($query->num_rows() ==0){
               $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                 $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                 $this->db->where($data);
                 $this->db->where("a.register_no like '%".$regno."%'");
                 $this->db->order_by('b.register_no');
                 $query=$this->db->get();
               }
                  if($section==NULL || $section=='' || $section=='all'){
                    $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
                  }else{
                    $data2=array('a.year_of_joining'=>$batch,$ksection=>$section, 'b.semester'=>$sem);
                  }
                 $this->db->select('distinct(b.subject_code) as subcode,c.type');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                 $this->db->join('subject c', 'b.subject_code=c.subject_code');
                 $this->db->where($data2);
                 $this->db->where("a.register_no like '%".$regno."%'");
                 $this->db->where_not_in('c.type', array('lab','project'));
                 $this->db->order_by('b.subject_code');
                 $query22=$this->db->get();
               if($query22->num_rows() ==0){
               $this->db->select('distinct(b.subject_code) as subcode,c.type');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                 $this->db->join('subject c', 'b.subject_code=c.subject_code');
                 $this->db->where($data2);
                 $this->db->where("a.register_no like '%".$regno."%'");
                 $this->db->where_not_in('c.type', array('lab','project'));
                 $this->db->order_by('b.subject_code');
                 $query22=$this->db->get();
               }
               $this->db->select('distinct(b.subject_code) as subcode,c.type');
               $this->db->from('student a');
               $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
               $this->db->join('subject c', 'b.subject_code=c.subject_code');
               $this->db->where($data2);
               $this->db->where("a.register_no like '%".$regno."%'");
               $this->db->where_in('c.type', array('lab','project'));
               $this->db->order_by('b.subject_code');
               $query44=$this->db->get();
               if($query44->num_rows() ==0){
               $this->db->select('distinct(b.subject_code) as subcode,c.type');
               $this->db->from('student a');
               $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
               $this->db->join('subject c', 'b.subject_code=c.subject_code');
               $this->db->where($data2);
               $this->db->where("a.register_no like '%".$regno."%'");
               $this->db->where_in('c.type', array('lab','project'));
               $this->db->order_by('b.subject_code');
               $query44=$this->db->get();
               }
              }
       }
        } else {
            $regno=substr($batch, -2).$branch;
            if($section==NULL || $section=='' || $section=='all'){
              $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
            }else{
              $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
            }
            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('mapping c', 'b.registration_id=c.registration_id');
            $this->db->where($data);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->order_by('b.register_no');
            $query=$this->db->get();
            if($section==NULL || $section=='' || $section=='all'){
              $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
            }else{
              $data2=array('a.year_of_joining'=>$batch,$ksection=>$section, 'b.semester'=>$sem);
            }
            $this->db->select('distinct(b.subject_code) as subcode,c.type');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('subject c', 'b.subject_code=c.subject_code');
            $this->db->where($data2);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->where_not_in('c.type', array('lab','project'));
            $this->db->order_by('b.subject_code');
            $query22=$this->db->get();
            //echo $this->db->last_query();
            $this->db->select('distinct(b.subject_code) as subcode,c.type');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('subject c', 'b.subject_code=c.subject_code');
            $this->db->where($data2);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->where_in('c.type', array('lab','project'));
            $this->db->order_by('b.subject_code');
            $query44=$this->db->get();
        }
          $table='';

        if ($query->num_rows() > 0) {
            $sno=1;
            $subjects=array();
            $labs=array();
            $subject_count=$query22->num_rows();
            $lab_count=$query44->num_rows();
            $colspan=$subject_count*2;
            $colspan2=$lab_count*2;
            $colspan3=$subject_count*3+$lab_count*3;
            if ($subject_count >0) {
                foreach ($query22->result() as $row22) {
                    $subjects[]=$row22->subcode;
                }
            }
            if ($lab_count >0) {
                foreach ($query44->result() as $row44) {
                    $labs[]=$row44->subcode;
                }
            }
          //  var_dump($subjects);
            $catarr=array();
             $attarray=array();
             $sarray=array();
             if($sem==1 && $branch==1000){
               $this->db->select('distinct(b.cat)');
               $this->db->from('student a');
               $this->db->join('internal_marks_r2021 b','a.register_no=b.register_no');
               $this->db->where(array('b.cycle'=>$cycle));
               $this->db->where("a.section_I like 'S%'");
               $this->db->where("a.register_no like '%".$regno."%'");
               $query1=$this->db->get()->result();
               $this->db->select('distinct(b.cat)');
               $this->db->from('student a');
               $this->db->join('internal_marks_general b','a.register_no=b.register_no');
               $this->db->where(array('b.cycle'=>$cycle));
               $this->db->where("a.section_I like 'S%'");
               $this->db->where("a.register_no like '%".$regno."%'");
               $query2=$this->db->get()->result();
               $this->db->select('distinct(b.cat)');
               $this->db->from('student a');
               $this->db->join('internal_marks_eg b','a.register_no=b.register_no');
               $this->db->where(array('b.cycle'=>$cycle));
               $this->db->where("a.section_I like 'S%'");
               $this->db->where("a.register_no like '%".$regno."%'");
               $query3=$this->db->get()->result();
               $this->db->select('distinct(b.cat)');
               $this->db->from('student a');
               $this->db->join('internal_marks_r2018 b','a.register_no=b.register_no');
               $this->db->where(array('b.cycle'=>$cycle));
               $this->db->where("a.section_I like 'S%'");
               $this->db->where("a.register_no like '%".$regno."%'");
               $query4=$this->db->get()->result();

               $this->db->select('distinct(b.cat)');
               $this->db->from('student a');
               $this->db->join('internal_marks_r2025 b','a.register_no=b.register_no');
               $this->db->where(array('b.cycle'=>$cycle));
               $this->db->where("a.section_I like 'S%'");
               $this->db->where("a.register_no like '%".$regno."%'");
               $query5=$this->db->get()->result();
             }else{
               $this->db->select('distinct(cat)');
               $this->db->where(array('cycle'=>$cycle));
               $this->db->where("register_no like '%".$regno."%'");
               $query1=$this->db->get('internal_marks_r2021')->result();
               $this->db->select('distinct(cat)');
               $this->db->where(array('cycle'=>$cycle));
               $this->db->where("register_no like '%".$regno."%'");
               $query2=$this->db->get('internal_marks_general')->result();
               $this->db->select('distinct(cat)');
               $this->db->where(array('cycle'=>$cycle));
               $this->db->where("register_no like '%".$regno."%'");
               $query3=$this->db->get('internal_marks_eg')->result();
               $this->db->select('distinct(cat)');
               $this->db->where(array('cycle'=>$cycle));
               $this->db->where("register_no like '%".$regno."%'");
               $query4=$this->db->get('internal_marks_r2018')->result();

                 $this->db->select('distinct(cat)');
               $this->db->where(array('cycle'=>$cycle));
               $this->db->where("register_no like '%".$regno."%'");
               $query5=$this->db->get('internal_marks_r2025')->result();
             }
            $q1 = array_merge($query1, $query2);
            $q2=array_merge($q1, $query3);
            $q3=array_merge($q2, $query4);
            $query6=array_merge($q3,$query5);
              foreach ($query6 as $row6) {
                if(in_array($row6->cat,$catarr)){
                }else{
                  array_push($catarr,$row6->cat);
                }
            }
            $noofcat=count($catarr);
            if($noofcat==0){
      				$noofcat=1;
      			}
            $td='';
            $td1='';
          // echo 'cat:'.$noofcat.' '.'sub:'.$subject_count.' colspan'.$colspan3;
            if ($noofcat ==1) {
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-51">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-purple">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td style="background-color:#007bff;color:#ffffff" rowspan="2">'.$labs[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-tomato">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                  $td.='<td colspan="3" class="cell-38">'.$subjects[$i].'</td>';
                  $td1.='<td class="cell-25">Total Hrs</td>';
                  $td1.='<td class="cell-21">Att. Hrs</td>';
                  $td1.='<td class="cell-36">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td colspan="3" class="cell-38">'.$labs[$i].'</td>';
                    $td1.='<td class="cell-25">Total Hrs</td>';
                    $td1.='<td class="cell-21">Att. Hrs</td>';
                    $td1.='<td class="cell-36">Att%</td>';
                }
                $table = '<table>
                  <thead class="cthead">
                    <tr>
                     <td  class="cell-29" rowspan="3">S.No</td>
                     <td  class="cell-29" rowspan="3">Digital ID</td>
                     <td  class="cell-29" rowspan="3">Register No</td>
                     <td  class="cell-29" rowspan="3">Student Name</td>
                     <td  class="cell-29" rowspan="3">Email ID</td>
                     <td  class="cell-39" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT1</td>
                     <td  class="cell-45" rowspan="3">Over All Att CAT 1</td>
                     <td  style="background-color:#00bc8c;color:#ffffff" colspan="'.$colspan2.'">LAB MARKS AND ATTENDANCE COURSEWISE</td>
                      <td  class="cell-23" rowspan="3">Over All Att LAB</td>
                    <td  style="background-color:#dc3545;color:#ffffff" colspan="'.$colspan3.'">COURSEWISE ATTENDANCE</td>
                       <td  class="cell-olive" rowspan="3">Over All Att</td>
                    </tr>
                    <tr>'.$td.'</tr>
                    <tr>'.$td1.'</tr>
                    </thead>';
                $table .= '<tbody>';
            } elseif ($noofcat==2) {
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-51">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-purple">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-blue">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-yellow">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td style="background-color:#007bff;color:#ffffff" rowspan="2">'.$labs[$i].'</td>';
                    $td.='<td class="cell-tomato" rowspan="2">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                  $td.='<td colspan="3" class="cell-38">'.$subjects[$i].'</td>';
                  $td1.='<td class="cell-25">Total Hrs</td>';
                  $td1.='<td class="cell-21">Att. Hrs</td>';
                  $td1.='<td class="cell-36">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td colspan="3" class="cell-38">'.$labs[$i].'</td>';
                    $td1.='<td class="cell-25">Total Hrs</td>';
                    $td1.='<td class="cell-21">Att. Hrs</td>';
                    $td1.='<td class="cell-36">Att%</td>';
                }
                $table = '<table>
                  <thead class="cthead">
                    <tr>
                    <td  class="cell-29" rowspan="3">S.No</td>
                    <td  class="cell-29" rowspan="3">Digital ID</td>
                    <td  class="cell-29" rowspan="3">Register No</td>
                    <td  class="cell-29" rowspan="3">Student Name</td>
                    <td  class="cell-29" rowspan="3">Email ID</td>
                    <td  class="cell-39" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT1</td>
                    <td  class="cell-45" rowspan="3">Over All Att CAT 1</td>
                    <td  class="cell-6" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT2</td>
                    <td  class="cell-12" rowspan="3">Over All Att CAT 2</td>
                    <td  style="background-color:#00bc8c;color:#ffffff" colspan="'.$colspan2.'">LAB MARKS AND ATTENDANCE COURSEWISE</td>
                    <td  class="cell-23" rowspan="3">Over All Att LAB</td>
                <td  style="background-color:#dc3545;color:#ffffff" colspan="'.$colspan3.'">COURSEWISE ATTENDANCE</td>
                      <td  class="cell-olive" rowspan="3">Over All Att</td>
                    </tr>
                    <tr>'.$td.'</tr>
                    <tr>'.$td1.'</tr>
                    </thead>';
                $table .= '<tbody>';
            } elseif ($noofcat==3) {
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-51">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-purple">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-blue">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-yellow">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-5">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-fuchsia">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td style="background-color:#007bff;color:#ffffff" rowspan="2">'.$labs[$i].'</td>';
                    $td.='<td class="cell-tomato" rowspan="2">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                  $td.='<td colspan="3" class="cell-38">'.$subjects[$i].'</td>';
                  $td1.='<td class="cell-25">Total Hrs</td>';
                  $td1.='<td class="cell-21">Att. Hrs</td>';
                  $td1.='<td class="cell-36">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td colspan="3" class="cell-38">'.$labs[$i].'</td>';
                    $td1.='<td class="cell-25">Total Hrs</td>';
                    $td1.='<td class="cell-21">Att. Hrs</td>';
                    $td1.='<td class="cell-36">Att%</td>';
                }
                $table = '<table>
                  <thead class="cthead">
                    <tr>
                    <td  class="cell-29" rowspan="3">S.No</td>
                    <td  class="cell-29" rowspan="3">Digital ID</td>
                    <td  class="cell-29" rowspan="3">Register No</td>
                    <td  class="cell-29" rowspan="3">Student Name</td>
                    <td  class="cell-29" rowspan="3">Email ID</td>
                    <td  class="cell-39" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT1</td>
                    <td  class="cell-45" rowspan="3">Over All Att CAT 1</td>
                    <td  class="cell-6" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT2</td>
                    <td  class="cell-12" rowspan="3">Over All Att CAT 2</td>
                    <td  class="cell-25" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT3</td>
                    <td  class="cell-27" rowspan="3">Over All Att CAT 3</td>
                    <td  style="background-color:#00bc8c;color:#ffffff" colspan="'.$colspan2.'">LAB MARKS AND ATTENDANCE COURSEWISE</td>
                    <td  class="cell-23" rowspan="3">Over All Att LAB</td>
                    <td  style="background-color:#dc3545;color:#ffffff" colspan="'.$colspan3.'">COURSEWISE ATTENDANCE</td>
                    <td  class="cell-olive" rowspan="3">Over All Att</td>
                    </tr>
                    <tr>'.$td.'</tr>
                    <tr>'.$td1.'</tr>
                    </thead>';
                $table .= '<tbody>';
            }elseif ($noofcat==4) {
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-51">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-purple">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-blue">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-yellow">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-5">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-fuchsia">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td rowspan="2" class="cell-15">'.$subjects[$i].'</td>';
                    $td.='<td rowspan="2" class="cell-orange">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td style="background-color:#007bff;color:#ffffff" rowspan="2">'.$labs[$i].'</td>';
                    $td.='<td class="cell-tomato" rowspan="2">Att%</td>';
                }
                for ($i=0; $i<$subject_count; $i++) {
                  $td.='<td colspan="3" class="cell-38">'.$subjects[$i].'</td>';
                  $td1.='<td class="cell-25">Total Hrs</td>';
                  $td1.='<td class="cell-21">Att. Hrs</td>';
                  $td1.='<td class="cell-36">Att%</td>';
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $td.='<td colspan="3" class="cell-38">'.$labs[$i].'</td>';
                    $td1.='<td class="cell-25">Total Hrs</td>';
                    $td1.='<td class="cell-21">Att. Hrs</td>';
                    $td1.='<td class="cell-36">Att%</td>';
                }
                $table = '<table>
                  <thead class="cthead">
                    <tr>
                    <td  class="cell-29" rowspan="3">S.No</td>
                    <td  class="cell-29" rowspan="3">Digital ID</td>
                    <td  class="cell-29" rowspan="3">Register No</td>
                    <td  class="cell-29" rowspan="3">Student Name</td>
                    <td  class="cell-29" rowspan="3">Email ID</td>
                    <td  class="cell-39" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT1</td>
                    <td  class="cell-45" rowspan="3">Over All Att CAT 1</td>
                    <td  class="cell-6" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT2</td>
                    <td  class="cell-12" rowspan="3">Over All Att CAT 2</td>
                    <td  class="cell-25" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT3</td>
                    <td  class="cell-27" rowspan="3">Over All Att CAT 3</td>
                    <td  class="cell-28" colspan="'.$colspan.'">CONSOLIDATED MARKS AND ATTENDANCE-COURSEWISE-CAT4/SAT</td>
                    <td  class="cell-24" rowspan="3">Over All Att CAT 4</td>
                    <td  style="background-color:#00bc8c;color:#ffffff" colspan="'.$colspan2.'">LAB MARKS AND ATTENDANCE COURSEWISE</td>
                    <td  class="cell-23" rowspan="3">Over All Att LAB</td>
                   <td  style="background-color:#dc3545;color:#ffffff" colspan="'.$colspan3.'">COURSEWISE ATTENDANCE</td>
                    <td  class="cell-olive" rowspan="3">Over All Att</td>
                    </tr>
                    <tr>'.$td.'</tr>
                    <tr>'.$td1.'</tr>
                    </thead>';
                $table .= '<tbody>';
            }
             for ($cat=1;$cat <=$noofcat; $cat++) {
              for ($i=0; $i<$subject_count; $i++) {
                 ${"cat".$cat.$subjects[$i]."marks"}=${"cat".$cat.$subjects[$i]."AB"}=${"cat".$cat.$subjects[$i]."passed"}=${"cat".$cat.$subjects[$i]."failed"}=array();
              }
             }

            foreach ($query->result() as $row) {
                $table.='<tr>';
                $table.='<td class="text-center">'.$sno++.'</td>';
                $table.='<td  class="text-center">'.$row->digital_id.'</td>';
                $table.='<td  class="text-center">'.$row->register_no.'</td>';
                $table.='<td  class="text-left">'.$row->name.'</td>';
                $table.='<td  class="text-left">'.$row->emailid.'</td>';
                $regulation=$row->regulation;
                $total_att_hours=0;
                $total_hours_present=0;
                $attendance_perentage2=0;
                $total_hours2=0;
                $sub_hrs=array();
                $lab_hrs=array();
                for ($cat=1;$cat <=$noofcat; $cat++) {
                    $attendance_perentage=0;
                    $total_hours=0;
                    if ($cat==1) {
                        $cell='background-color: #fdf4e2';
                    } elseif ($cat==2) {
                        $cell='background-color:#e9eeff';
                    } elseif ($cat==3) {
                        $cell='background-color:#ffeae9';
                    } elseif ($cat==4) {
                        $cell='background-color:#cae6e9';
                    }

                    for ($i=0; $i<$subject_count; $i++) {

                        if($section==null || $section=='' || $section=='all'){
                            $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                              $cdata2=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                        }else{
                          $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>$cat,'a.cycle'=>$cycle);
                          $cdata2=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                        }
                        $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attendance,b.attper");
                        $this->db->from('sublink a');
                        $this->db->join("internal_marks_r2025 b", 'a.markid=b.markid and a.cycle=b.cycle');
                        $this->db->where($cdata);
                        $query4=$this->db->get();
                        if ($query4->num_rows() == 0) {
                        $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attendance,b.attper");
                        $this->db->from('sublink a');
                        $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                        $this->db->where($cdata);

                        $query4=$this->db->get();
                          if ($query4->num_rows() == 0) {
                            $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attendance,b.attper");
                            $this->db->from('sublink a');
                            $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where($cdata);
                            $query4=$this->db->get();
                              if ($query4->num_rows() == 0) {
                                if($cat==4){
                                  $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attendance,b.attper");
                                  $this->db->from('sublink a');
                                  $this->db->join("sat_marks b", 'a.markid=b.markid and a.cycle=b.cycle');
                                  $this->db->where($cdata2);
                                  $query4=$this->db->get();
                                }

                            if ($query4->num_rows() == 0) {
                              $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attendance,b.attper");
                              $this->db->from('sublink a');
                              $this->db->join("internal_marks_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                              $this->db->where($cdata);
                              $query4=$this->db->get();
                              if ($query4->num_rows() == 0) {
                                $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attendance,b.attper");
                                $this->db->from('sublink a');
                                $this->db->join("internal_marks_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                                $this->db->where($cdata);
                                $query4=$this->db->get();
                              }
                            }
                          }
                          }
                        }
                          //
						   $sub_detail=  $this->GM->get_subject_info($subjects[$i]);
                        if ($query4->num_rows() > 0) {
                            $row4=$query4->row();
                            if(is_numeric($row4->gtotal)){

                               if ($regulation >= 2021 && $regulation <= 2023) {
                                      $gtotal=$row4->gtotal*2;
                                    }else if($regulation >= 2024){
                                        if($cycle >= '2025-11-01'){
										// need to check this cat condition as it is not working fine for cat 1										
											if($sub_detail['type']=='theory'){ 
												$gtotal=round($row4->gtotal*2.5);
											}else{
												$gtotal=round($row4->gtotal*2);
												 
											}
                                        }else{
                                          $gtotal=$row4->gtotal*2;
                                        }

                                    }else if($regulation >= 2025){
                                            if($sub_detail['type']=='theory'){ 
												$gtotal=round($row4->gtotal*2.5);
											}else{
												$gtotal=round($row4->gtotal*2);
												 
											}
                                    }
                                 ${"cat".$cat.$subjects[$i]."marks"}[]=$gtotal;
                                 if ($gtotal >= 50) {
                                        ${"cat".$cat.$subjects[$i]."passed"}[]=$gtotal;

                                 } else {
                                       ${"cat".$cat.$subjects[$i]."failed"}[]=$gtotal;

                                 }
                            }else{
                              $gtotal=$row4->gtotal;
                               ${"cat".$cat.$subjects[$i]."AB"}[]=$gtotal;
                            }
                            if(is_numeric($row4->attper)){
                              $att=$row4->attper;
                            }else{
                              $att='';
                            }
                            $table.='<td style="'.$cell.'">'.$gtotal.'</td>';
                            $table.='<td style="background-color: #f8f9fc">'.$att.'</td>';
                             $this->db->select("att");
                            $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                            $query5=$this->db->get('attendance_r2025');
                            if ($query5->num_rows()==0) {
                            $this->db->select("att");
                            $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                            $query5=$this->db->get('attendance_r2021');
                            if ($query5->num_rows()==0) {
                              $this->db->select("att");
                              $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                              $query5=$this->db->get('attendance_general');
                              if ($query5->num_rows()==0) {
                                if($cat==4){
                                  $this->db->select("att");
                                  $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cycle'=>$cycle));
                                  $query5=$this->db->get('attendance_sat');
                                }
                                if ($query5->num_rows()==0) {
                                $this->db->select("att");
                                $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                $query5=$this->db->get('attendance_r2018');
                                if($query5->num_rows()==0){
                                  $this->db->select("att");
                                  $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cat'=>$cat,'cycle'=>$cycle));
                                  $query5=$this->db->get('attendance_eg');
                                }
                              }
                            }
                            }
                        }
                            if ($query5->num_rows()>0) {
                                $row5=$query5->row();
                                $total_hours=$total_hours + $row5->att;
                                $total_att_hours=$total_att_hours +$row5->att;
                                $sub_hrs[$subjects[$i]][$cat]['total']=$row5->att;
                            }
                            $attendance_perentage=$attendance_perentage + $row4->attendance;
                            $total_hours_present=$total_hours_present + $row4->attendance;
                            $sub_hrs[$subjects[$i]][$cat]['attended']= $row4->attendance;
                        } else {
                            $sub_hrs[$subjects[$i]][$cat]['attended']='';
                            $sub_hrs[$subjects[$i]][$cat]['total']='';

                            $this->db->select('register_no');
                            $this->db->where(array('subject_code'=>$subjects[$i],'register_no'=>$row->register_no,'registration_date'=>$cycle));
                            $query22ko1=$this->db->get('student_course_registration');
							//print_r($this->db->last_query());
                            if($query22ko1->num_rows() >0){
                              $table.='<td style="'.$cell.'"></td>';
                              $table.='<td style="background-color: #f8f9fc"></td>';
                            }else{
                              $table.='<td style="'.$cell.'">NA</td>';
                              $table.='<td style="background-color: #f8f9fc">NA</td>';
                            }

                        }
                    }
                    if($total_hours >0){
                      $table.='<td style="background-color: #d4f3e8">'.round((($attendance_perentage/$total_hours)*100)).'</td>';
                    }else{
                      $table.='<td style="background-color: #d4f3e8">-</td>';
                    }
                }
                for ($i=0; $i<$lab_count; $i++) {
                    if($section==null || $section=='' || $section=='all'){
                        $cdata=array('a.subcode'=>$labs[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                    }else{
                      $cdata=array('a.subcode'=>$labs[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                    }
                    $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attendance,b.attper");
                    $this->db->from('sublink a');
                    $this->db->join("internal_marks_lab b", 'a.markid=b.markid and a.cycle=b.cycle');
                    $this->db->where($cdata);
                    $query4=$this->db->get();
                    if ($query4->num_rows() > 0) {
                        $row4=$query4->row();
                        if(is_numeric($row4->gtotal)){
                          $gtotal=$row4->gtotal*2;
                        }else{
                          $gtotal=$row4->gtotal;
                        }
                        if(is_numeric($row4->attper)){
                          $att=$row4->attper;
                        }else{
                          $att='';
                        }
                        $table.='<td style="background-color: #fffaea">'.$gtotal.'</td>';
                        $table.='<td style="background-color: #f8f9fc">'.$att.'</td>';
                        $this->db->select("att");
                        $this->db->where(array('markid'=>$row4->markid,'staffid'=>$row4->staffid,'cycle'=>$cycle));
                        $query5=$this->db->get('attendance_lab');
                        if ($query5->num_rows()>0) {
                            $row5=$query5->row();
                            $total_hours2=$total_hours2 + $row5->att;
                            $total_att_hours=$total_att_hours +$row5->att;
                            $lab_hrs[$labs[$i]]['total']=$row5->att;
                        }
                        $attendance_perentage2=$attendance_perentage2 +$row4->attendance;
                        $total_hours_present=$total_hours_present + $row4->attendance;
                        $lab_hrs[$labs[$i]]['attended']=$row4->attendance;
                    } else {
                       $lab_hrs[$labs[$i]]['total']='';
                       $lab_hrs[$labs[$i]]['attended']='';
                        $this->db->select('register_no');
                        $this->db->where(array('subject_code'=>$labs[$i],'register_no'=>$row->register_no,'registration_date'=>$cycle));
                        $query22ko2=$this->db->get('student_course_registration');
						//  print_r($this->db->last_query());
                        if($query22ko2->num_rows() >0){
                          $table.='<td style="'.$cell.'"></td>';
                          $table.='<td style="background-color: #f8f9fc"></td>';
                        }else{
                          $table.='<td style="'.$cell.'">NA</td>';
                          $table.='<td style="background-color: #f8f9fc">NA</td>';
                        }
                    }
                  }
                  if($total_hours2 >0){
                    $table.='<td style="background-color: #d4f3e8">'.round((($attendance_perentage2/$total_hours2)*100)).'</td>';
                  }else{
                    /*$this->db->select('register_no');
                    $this->db->where(array('subject_code'=>$subjects[$i],'register_no'=>$row->register_no,'registration_date'=>$cycle));
                    $query22ko3=$this->db->get('student_course_registration');
                    if($query22ko3->num_rows() >0){
                    $table.='<td style="background-color: #d4f3e8"></td>';
                    }else{
                    $table.='<td style="background-color: #d4f3e8">NA</td>';
                    }*/
					$table.='<td style="background-color: #d4f3e8">-</td>';

                  }
                 //var_dump($sub_hrs);
              //   var_dump($lab_hrs);
                      for ($i=0; $i<$subject_count; $i++) {
                         $tmp_total=$tmp_attendend=$tmp_per=0;
                        for ($cat=1;$cat <=$noofcat; $cat++) {
                          if (array_key_exists('total',$sub_hrs[$subjects[$i]][$cat]))
                          {
                            if(is_numeric($sub_hrs[$subjects[$i]][$cat]['total'])){
                              $tmp_total=$tmp_total+$sub_hrs[$subjects[$i]][$cat]['total'];
                            }
                          }
                            if (array_key_exists('attended',$sub_hrs[$subjects[$i]][$cat])){
                              if(is_numeric($sub_hrs[$subjects[$i]][$cat]['attended'])){
                                  $tmp_attendend=$tmp_attendend+$sub_hrs[$subjects[$i]][$cat]['attended'];
                              }
                            }

                          }
                          if($tmp_total >0 && $tmp_attendend >0){
                              $tmp_per=round((($tmp_attendend/$tmp_total)*100));
                             $table.='<td style="background-color: #fdf4e2">'.$tmp_total.'</td>';
                             $table.='<td style="background-color: #e9eeff">'.$tmp_attendend.'</td>';
                             $table.='<td style="background-color: #ffeae9">'.$tmp_per.'</td>';
                          }else{


                             $this->db->select('register_no');
                             $this->db->where(array('subject_code'=>$subjects[$i],'register_no'=>$row->register_no,'registration_date'=>$cycle));
                             $query22ko4=$this->db->get('student_course_registration');
                             if($query22ko4->num_rows() >0){
                               $table.='<td style="background-color: #fdf4e2"></td>';
                               $table.='<td style="background-color: #e9eeff"></td>';
                                $table.='<td style="background-color: #ffeae9"></td>';
                             }else{
                               $table.='<td style="background-color: #fdf4e2">NA</td>';
                               $table.='<td style="background-color: #e9eeff">NA</td>';
                                $table.='<td style="background-color: #ffeae9">NA</td>';
                             }
                          }
                    }
                    for ($i=0; $i<$lab_count; $i++) {
                       $tmp_total=$tmp_attendend=$tmp_per=0;
                       if(is_numeric($lab_hrs[$labs[$i]]['total'])){
                         $tmp_total=$tmp_total+$lab_hrs[$labs[$i]]['total'];
                       }
                       if(is_numeric($lab_hrs[$labs[$i]]['attended'])){
                           $tmp_attendend=$tmp_attendend+$lab_hrs[$labs[$i]]['attended'];
                       }
                       if($tmp_total >0 && $tmp_attendend >0){
                          $tmp_per=round((($tmp_attendend/$tmp_total)*100));
                          $table.='<td style="background-color: #fdf4e2">'.$tmp_total.'</td>';
                          $table.='<td style="background-color: #e9eeff">'.$tmp_attendend.'</td>';
                           $table.='<td style="background-color: #ffeae9">'.$tmp_per.'</td>';
                       }else{
                         $this->db->select('register_no');
                         $this->db->where(array('subject_code'=>$labs[$i],'register_no'=>$row->register_no,'registration_date'=>$cycle));
                         $query22ko5=$this->db->get('student_course_registration');
                         if($query22ko5->num_rows() >0){
                           $table.='<td style="background-color: #fdf4e2"></td>';
                           $table.='<td style="background-color: #e9eeff"></td>';
                            $table.='<td style="background-color: #ffeae9"></td>';
                         }else{
                           $table.='<td style="background-color: #fdf4e2">NA</td>';
                           $table.='<td style="background-color: #e9eeff">NA</td>';
                            $table.='<td style="background-color: #ffeae9">NA</td>';
                         }
                       }
                    }
                if($total_hours_present >0){
                  $table.='<td style="background-color: #a4f3e8">'.round((($total_hours_present/$total_att_hours)*100)).'</td>';
                }else{

                 /* $this->db->select('register_no');
                  $this->db->where(array('subject_code'=>$subjects[$i],'register_no'=>$row->register_no,'registration_date'=>$cycle));
                  $query22ko6=$this->db->get('student_course_registration');
                  if($query22ko6->num_rows() >0){
                  $table.='<td style="background-color:#a4f3e8"></td>';
                  }else{
                    $table.='<td style="background-color: #a4f3e8">NA</td>';
                  }*/
				   $table.='<td style="background-color:#a4f3e8">-</td>';
                }
                $table.='</tr>';
            }
            $tdatt='';
            $total_hours_taken=0;
            for ($cat=1;$cat <=$noofcat; $cat++) {
                $total_hours=0;
                if ($cat==1) {
                    $cell1='cell-51';
                    $cell2='cell-purple';
                    $cell3='cell-45';
                } elseif ($cat==2) {
                    $cell1='cell-blue';
                    $cell2='cell-yellow';
                    $cell3='cell-12';
                } elseif ($cat==3) {
                    $cell1='cell-5';
                    $cell2='cell-fuchsia';
                    $cell3='cell-27';
                } elseif ($cat==4) {
                    $cell1='cell-15';
                    $cell2='cell-orange';
                    $cell3='cell-20';
                }
                for ($i=0; $i<$subject_count; $i++) {
                  if($section==NULL || $section=='' || $section=='all'){
                    $mdata=array('a.program'=>$branch,'a.batch'=>$batch,'b.cat'=>$cat,'a.subcode'=>$subjects[$i],'a.sem'=>$sem,'a.cycle'=>$cycle);
                  }else{
                    $mdata=array('a.program'=>$branch,'a.batch'=>$batch,'b.cat'=>$cat,'a.subcode'=>$subjects[$i],'a.section'=>$section,'a.sem'=>$sem,'a.cycle'=>$cycle);
                  }
                    $tdatt.='<td class="'.$cell1.'">'.$subjects[$i].'</td>';
                    /*$this->db->select("b.markid,a.subcode,b.staffid");
                    $this->db->from('sublink a');
                    $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                    $this->db->where($mdata);
                    $query6=$this->db->get();
                    if($query6->num_rows()==0){
                      $this->db->select("b.markid,a.subcode,b.staffid");
                      $this->db->from('sublink a');
                      $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                      $this->db->where($mdata);
                      $query6=$this->db->get();
                        if($query6->num_rows()==0){
                          $this->db->select("b.markid,a.subcode,b.staffid");
                          $this->db->from('sublink a');
                          $this->db->join("internal_marks_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                          $this->db->where($mdata);
                          $query6=$this->db->get();
                          if($query6->num_rows()==0){
                            $this->db->select("b.markid,a.subcode,b.staffid");
                            $this->db->from('sublink a');
                            $this->db->join("internal_marks_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where($mdata);
                            $query6=$this->db->get();
                          }
                        }
                    } */
                   $this->db->select("a.markid,a.subcode,a.staffid,b.att");
                    $this->db->from('sublink a');
                    $this->db->join("attendance_r2025 b", 'a.markid=b.markid and a.cycle=b.cycle');
                    $this->db->where($mdata);
                    $query6=$this->db->get();
                    if ($query6->num_rows() == 0) {
                    $this->db->select("a.markid,a.subcode,a.staffid,b.att");
                    $this->db->from('sublink a');
                    $this->db->join("attendance_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                    $this->db->where($mdata);
                    $query6=$this->db->get();
                    if ($query6->num_rows() == 0) {
                      $this->db->select("a.markid,a.subcode,a.staffid,b.att");
                      $this->db->from('sublink a');
                      $this->db->join("attendance_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                      $this->db->where($mdata);
                      $query6=$this->db->get();
                      if ($query6->num_rows() == 0) {
                        $this->db->select("a.markid,a.subcode,a.staffid,b.att");
                        $this->db->from('sublink a');
                        $this->db->join("attendance_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                        $this->db->where($mdata);
                        $query6=$this->db->get();
                          if ($query6->num_rows() == 0) {
                            $this->db->select("a.markid,a.subcode,a.staffid,b.att");
                            $this->db->from('sublink a');
                            $this->db->join("attendance_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where($mdata);
                            $query6=$this->db->get();
                          }
                      }
                    }
                }
                      if($query6->num_rows() >0){
                      foreach ($query6->result() as $row6){
                            //  if (in_array($row6->subcode, $sarray)) {
                            //  } else {
                          //      echo $row7->staffid.' '.$row6->subcode.'</br>';
                                //array_push($sarray, $row6->subcode);
                                $total_hours=$total_hours + $row6->att;
                                $total_hours_taken=$total_hours_taken+ $row6->att;
                                $tdatt.='<td class="'.$cell2.'">'. $row6->att.'</td>';
                                 $attarray[$row6->staffid][$cat]=$row6->att;
                                //}
                              //  echo $row7->staffid.' '.$row6->subcode.'</br>';
                            //  var_dump($sarray);
                      }
                    }else {
                        $tdatt.='<td class="'.$cell2.'"></td>';
                    }
                    }
                    $tdatt.='<td class="'.$cell3.'">'.$total_hours.'</td>';
                }
                 $total_hours2=0;
                for ($i=0; $i<$lab_count; $i++) {
                  if($section==NULL || $section=='' || $section=='all'){
                    $mdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.subcode'=>$labs[$i],'a.sem'=>$sem,'a.cycle'=>$cycle);
                  }else{
                    $mdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.subcode'=>$labs[$i],'a.section'=>$section,'a.sem'=>$sem,'a.cycle'=>$cycle);
                  }
                    $tdatt.='<td style="background-color:#007bff;color:#ffffff">'.$labs[$i].'</td>';
                    $this->db->select("a.markid,a.subcode,a.staffid,b.att");
                    $this->db->from('sublink a');
                    $this->db->join("attendance_lab b", 'a.markid=b.markid and a.cycle=b.cycle');
                    $this->db->where($mdata);
                    $query6=$this->db->get();
                      if($query6->num_rows() >0){
                      foreach ($query6->result() as $row6){
                                $total_hours2=$total_hours2 + $row6->att;
                                $total_hours_taken=$total_hours_taken+ $row6->att;
                                $tdatt.='<td class="cell-tomato">'. $row6->att.'</td>';
                                 $attarray[$row6->staffid][3]=$row6->att;
                      }
                    }else {
                        $tdatt.='<td class="cell-tomato"></td>';
                    }
                    }
                   $tdatt.='<td class="cell-black">'.$total_hours2.'</td>';
                     $tdatt.='<td colspan="'.$colspan3.'"></td>';
                   $tdatt.='<td class="cell-light-blue">'.$total_hours_taken.'</td>';
                $table.='<tr>
          <td colspan="'.$noofcat*$colspan.'">
          </td>
        </tr>';
        $span=$noofcat*$colspan + $lab_count*$colspan2;
                $table.='<tr><td colspan="5">TOTAL NO. OF CLASSES TAKEN</td>'.$tdatt.'</tr>';
                 $tdatt2=$tdatt3=$tdatt4=$tdatt5=$tdatt6=$tdatt7=$tdatt8='';
                    for ($cat=1;$cat <=$noofcat; $cat++) {
                        for ($i=0; $i<$subject_count; $i++) {
                           //var_dump(${"cat".$cat.$subjects[$i]."marks"});
                           $spassed=count(${"cat".$cat.$subjects[$i]."passed"});
                           $sfailed=count(${"cat".$cat.$subjects[$i]."failed"});
                           $sabsent=count(${"cat".$cat.$subjects[$i]."AB"});
                           if(count(${"cat".$cat.$subjects[$i]."marks"})==0){
                           $smin=0;
                           $smax=0;
                            $spass=0;
                            $savg=0;
                           }else{
                            $smin=min(${"cat".$cat.$subjects[$i]."marks"});
                            $smax=max(${"cat".$cat.$subjects[$i]."marks"});
                            $spass=round(((count(${"cat".$cat.$subjects[$i]."passed"})/count(${"cat".$cat.$subjects[$i]."marks"}))*100),2);
                            $savg=round(((array_sum(${"cat".$cat.$subjects[$i]."marks"})/count(${"cat".$cat.$subjects[$i]."marks"}))),2);

                           }


                          $tdatt2.='<td class="">'. $spassed.'</td><td class=""></td>';
                          $tdatt3.='<td class="">'. $sfailed.'</td><td class=""></td>';
                          $tdatt4.='<td class="">'. $sabsent.'</td><td class=""></td>';
                          $tdatt5.='<td class="">'. $smin.'</td><td class=""></td>';
                          $tdatt6.='<td class="">'. $smax.'</td><td class=""></td>';
                          $tdatt7.='<td class="">'. $spass.'</td><td class=""></td>';
                          $tdatt8.='<td class="">'. $savg.'</td><td class=""></td>';
                        }
                  }
                 $table.='<tr><td colspan="5">NUMBER OF STUDENTS PASSED'.$tdatt2.'</tr>';
                 $table.='<tr><td colspan="5">NUMBER OF STUDENTS FAILED'.$tdatt3.'</tr>';
                 $table.='<tr><td colspan="5">NUMBER OF ABSENTEES'.$tdatt4.'</tr>';
                 $table.='<tr><td colspan="5">MINIMUM MARK'.$tdatt5.'</tr>';
                 $table.='<tr><td colspan="5">MAXIMUM MARK'.$tdatt6.'</tr>';
                 $table.='<tr><td colspan="5">PASS PERCENTAGE'.$tdatt7.'</tr>';
                 $table.='<tr><td colspan="5">CLASS AVERAGE MARK'.$tdatt8.'</tr>';

                $table.='<tr>
          <td colspan="'.$span.'">
          </td>
        </tr>';
                $table.='<tr colspan="8" class="cell-green">
          <td colspan="2"> Subject Code  </td>
          <td colspan="3"> Subject Name  </td>
          <td colspan="1"> Subject Type </td>
            <td colspan="1"> Subtype </td>
          <td colspan="1"> Credits  </td>
          <td colspan="2"> Staff Name  </td>';
          for ($cat=1;$cat <=$noofcat; $cat++) {
             $table.='<td colspan="2">Attendance Hrs Taken - CAT '.$cat.'</td>';
          }
          $table.='</tr>';
    //echo $subject_count.'fdfdfsd';
                for ($i=0; $i<$subject_count; $i++) {
                    $sub_detail=  $this->GM->get_subject_info($subjects[$i]);
                    if($section==NULL || $section=='' || $section=='all'){
                      $rdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.sem'=>$sem,'a.cycle'=>$cycle,'a.subcode'=>$subjects[$i]);
                    }else{
                      $rdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$section,'a.sem'=>$sem,'a.cycle'=>$cycle,'a.subcode'=>$subjects[$i]);
                    }
                    $this->db->select('a.subcode,a.staffid,b.staffname');
                    $this->db->from('sublink a');
                    $this->db->join('staff b', 'a.staffid=b.staffid');
                    $this->db->where($rdata);
                    $query8=$this->db->get();
                    if ($query8->num_rows() >0) {
                      foreach ($query8->result() as $row8) {
                        $table.='<tr>';
                        $table.='<td colspan="2">'.$subjects[$i].'</td>';
                        $table.='<td colspan="3" style="text-align:left">'.ucwords($sub_detail['subname']).'</td>';
                        $table.='<td colspan="1">'.ucwords($sub_detail['type']).'</td>';
                        $table.='<td colspan="1">'.$sub_detail['subcat'].'</td>';
                        $table.='<td colspan="1">'.$sub_detail['credit'].'</td>';
                        $table.='<td colspan="2" style="text-align:left">'.ucwords($row8->staffname).'</td>';
                        // var_dump($attarray);
                          for ($cat=1;$cat <=$noofcat; $cat++) {
                          //  var_dump($attarray);
                                // if (in_array($row8->subcode, $sarray)) {
                                //  echo $cat.' '.$row8->staffid.' '.$subjects[$i].'</br>';
                                //  echo $row8->subcode.' '.$row8->staffid.'</br>';
                                if(isset($attarray[$row8->staffid][$cat])){
                                   $table.='<td colspan="2" style="text-align:left">'.$attarray[$row8->staffid][$cat].'</td>';
                                }else{
                                   $table.='<td colspan="2" style="text-align:left"></td>';
                                }
                            // }else{
                              //  $table.='<td colspan="2" style="text-align:left"></td>';
                             //}
                          }
                        $table.='</tr>';
                      }
                    }
                }
                for ($i=0; $i<$lab_count; $i++) {
                    $sub_detail=  $this->GM->get_subject_info($labs[$i]);
                    if($section==NULL || $section=='' || $section=='all'){
                      $rdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.sem'=>$sem,'a.cycle'=>$cycle,'a.subcode'=>$labs[$i]);
                    }else{
                      $rdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$section,'a.sem'=>$sem,'a.cycle'=>$cycle,'a.subcode'=>$labs[$i]);
                    }
                    $this->db->select('a.subcode,a.staffid,b.staffname');
                    $this->db->from('sublink a');
                    $this->db->join('staff b', 'a.staffid=b.staffid');
                    $this->db->where($rdata);
                    $query8=$this->db->get();
                    if ($query8->num_rows() >0) {
                      foreach ($query8->result() as $row8) {
                        $table.='<tr>';
                        $table.='<td colspan="2">'.$labs[$i].'</td>';
                        $table.='<td colspan="3" style="text-align:left">'.ucwords($sub_detail['subname']).'</td>';
                        $table.='<td colspan="1">'.ucwords($sub_detail['type']).'</td>';
                        $table.='<td colspan="1">'.$sub_detail['subcat'].'</td>';
                        $table.='<td colspan="1">'.$sub_detail['credit'].'</td>';
                        $table.='<td colspan="2" style="text-align:left">'.ucwords($row8->staffname).'</td>';
                                  $table.='<td colspan="2" style="text-align:left"></td>';
                                  $table.='<td colspan="2" style="text-align:left"></td>';
                                if(isset($attarray[$row8->staffid][3])){
                                   $table.='<td colspan="2" style="text-align:left">'.$attarray[$row8->staffid][3].'</td>';
                                }else{
                                   $table.='<td colspan="2" style="text-align:left"></td>';
                                }
                                 $table.='<td colspan="2" style="text-align:left"></td>';
                        $table.='</tr>';
                      }
                    }
                }
                $table.= '</tbody>';
                $table.='<tr>
          <td colspan="'.$noofcat*$colspan.'">
          </td>
        </tr>';
                $branchinfo=$this->GM->get_branch_info($branch);
                $session=date('F Y', strtotime($cycle));
                $table.='<tfoot>
                 <tr>
                 <button type="button" class="btn btn-success btn-block" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport">Export To Excel</button>
                 </tr>
                </tfoot>';
                $table.='</table>';
                return array('result'=>true,'table'=>$table);
            }else{
              return array('result'=>false,'table'=>'');
            }
    }
    public function get_internal_marks_old($cycle, $branch, $batch, $section, $sem,$option)
    {
      if($sem==1){
        if($branch == 8001 || $branch == 6001 || $branch == 6002 || $branch == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_I';
 }
      }else if($sem==2){
        if($branch == 8001 || $branch == 6001 || $branch == 6002 || $branch == 7001){
  $ksection='a.section';
}else{
   $ksection='a.section_II';
 }
      }else{
        $ksection='a.section';
      }
        $ccode=3122;
        if ($batch >=2021) {
                          if($sem==1 && $branch==1000){
                            $data=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                            $this->db->where($data);
                            $this->db->order_by('a.digital_id');
                            $query=$this->db->get();
                      if($query->num_rows() ==0){
                      $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section,b.semester');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                            $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                            $this->db->where($data);
                            $this->db->order_by('a.register_no');
                            $query=$this->db->get();
                      }
                            $data2=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.semester'=>$sem);
                            $this->db->select('distinct(b.subject_code) as subcode');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                            $this->db->join('subject c', 'b.subject_code=c.subject_code');
                            $this->db->where($data2);
                            $this->db->where_not_in('c.type', array('ncc','online course','vac'));
                            $this->db->order_by('b.subject_code');
                           $query2=$this->db->get();
                       if($query2->num_rows() ==0){
                          $data2=array('a.year_of_joining'=>$batch,'b.semester'=>$sem);
                            $this->db->select('distinct(b.subject_code) as subcode');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                            $this->db->join('subject c', 'b.subject_code=c.subject_code');
                            $this->db->where($data2);
                            $this->db->where_not_in('c.type', array('ncc','online course','vac'));
                            $this->db->order_by('b.subject_code');
                           $query2=$this->db->get();
                       }
          }else{
             $regno=$ccode.substr($batch, -2).$branch;
             if($section==NULL || $section=='' || $section=='all'){
              $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
            }else{
              $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
            }
            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
            $this->db->from('student a');
            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
            $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
            $this->db->where($data);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->order_by('b.register_no');
            $query=$this->db->get();
      if($query->num_rows() ==0){
        $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('mapping c', 'b.registration_id=c.registration_id');
            $this->db->where($data);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->order_by('b.register_no');
            $query=$this->db->get();
      }
             if($section==NULL || $section=='' || $section=='all'){
               $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
             }else{
               $data2=array('a.year_of_joining'=>$batch,$ksection=>$section, 'b.semester'=>$sem);
             }
            $this->db->select('distinct(b.subject_code) as subcode');
            $this->db->from('student a');
            $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
            $this->db->join('subject c', 'b.subject_code=c.subject_code');
            $this->db->where($data2);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->where_not_in('c.type', array('ncc','online course','vac'));
            $this->db->order_by('b.subject_code');
            $query2=$this->db->get();
      if($query2->num_rows() ==0){
      $this->db->select('distinct(b.subject_code) as subcode');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('subject c', 'b.subject_code=c.subject_code');
            $this->db->where($data2);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->where_not_in('c.type', array('ncc','online course','vac'));
            $this->db->order_by('b.subject_code');
            $query2=$this->db->get();
      }
          }
        } else {
            $regno=substr($batch, -2).$branch;
            if($section==NULL || $section=='' || $section=='all'){
              $data=array('a.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
            }else{
              $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
            }
            $this->db->select('distinct(a.digital_id),a.register_no,a.name,a.regulation,a.emailid,a.year_of_joining,a.section,b.semester');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('mapping c', 'b.registration_id=c.registration_id');
            $this->db->where($data);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->order_by('b.register_no');
            $query=$this->db->get();
            if($section==NULL || $section=='' || $section=='all'){
              $data2=array('a.year_of_joining'=>$batch, 'b.semester'=>$sem);
            }else{
              $data2=array('a.year_of_joining'=>$batch,$ksection=>$section, 'b.semester'=>$sem);
            }
            $this->db->select('distinct(b.subject_code) as subcode');
            $this->db->from('student a');
            $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
            $this->db->join('subject c', 'b.subject_code=c.subject_code');
            $this->db->where($data2);
            $this->db->where("a.register_no like '%".$regno."%'");
            $this->db->where_not_in('c.type', array('ncc','online course','vac'));
            $this->db->order_by('b.subject_code');
            $query2=$this->db->get();
        }
          $table='';
        if ($query->num_rows() > 0) {
            $sno=1;
            $subjects=array();
            $subtype=array();
            $subject_count=$query2->num_rows();
            $colspan=$subject_count;
            if ($subject_count >0) {
                foreach ($query2->result() as $row2) {
                    $subjects[]=$row2->subcode;
                    $sub=$this->GM->get_subject_info($row2->subcode);
                    $subtype[]=strtolower($sub['subtype']);
                }
            }
            $td='';
            //  echo 'cat:'.$noofcat.' '.'sub:'.$subject_count;
                for ($i=0; $i<$subject_count; $i++) {
                    $td.='<td class="cell-51">'.$subjects[$i].'</td>';
                }
                $table = '<table>
                  <thead>
                    <tr>
                     <td  class="cell-29" rowspan="2">S.No</td>
                     <td  class="cell-29" rowspan="2">Digital ID</td>
                     <td  class="cell-29" rowspan="2">Register No</td>
                     <td  class="cell-29" rowspan="2">Student Name</td>
                     <td  class="cell-29" rowspan="2">Email ID</td>
                     <td  class="cell-39" colspan="'.$colspan.'">FINAL INTERNAL MARKS</td>
                    </tr>
                    <tr>'.$td.'</tr>
                    </thead>';
                $table .= '<tbody>';
             $studcount=$query->num_rows();
             $no=1;
            foreach ($query->result() as $row) {
             if(!isset($_SESSION))   {
                   session_start();
              }
                $table.='<tr>';
                $table.='<td class="text-center">'.$sno++.'</td>';
                $table.='<td  class="text-center">'.$row->digital_id.'</td>';
                $table.='<td  class="text-center">'.$row->register_no.'</td>';
                $table.='<td  class="text-left">'.$row->name.'</td>';
                $table.='<td  class="text-left">'.$row->emailid.'</td>';
                $regulation=$row->regulation;
                        $cell='background-color:#e9eeff';
                    for ($i=0; $i<$subject_count; $i++) {
                      $attendance_present=0;
                      $total_hours=0;
                       $catarr= $catarr2=array();
                       $assarr=array();
                       $satarr=$satarr2=array();
                       $labarr=$labarr2=array();
                       $assignment=0;
                       $cat=0;
                       $internal=0;
                        $tcpc_1=$tcpc_2=0;
                        $ucat1=$ucat2=$ucat3=$ucat4=$usat=$uass1=$uass2='';
                        $subko=$this->GM->get_subject_info($subjects[$i]);
                        if($section==null || $section=='' || $section=='all'){
                          if($row->regulation ==2018){
                            $tabko='sat_marks b';
                            $tabatt='attendance_sat';
                            $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                          }else if($row->regulation >=2021){
                            if($subko['subtype']=='theory' || $subko['subtype']=='ncc'){
                              if($subjects[$i]=='UGE2177' || $subjects[$i]=='UGE3176'){
                                  $tabko='internal_marks_eg b';
                                    $tabatt='attendance_eg';
                              }else{


                                      if ($regulation >= 2021 && $regulation <= 2023) {
                                        $tabko='internal_marks_r2021 b';
                                      $tabatt='attendance_r2021';
                                    }else if($regulation >= 2024){
                                        if($cycle >= '2025-11-01'){
                                            $tabko='internal_marks_r2025 b';
                                      $tabatt='attendance_r2025';
                                        }else{
                                            $tabko='internal_marks_r2021 b';
                                      $tabatt='attendance_r2021';
                                        }

                                    }else if($regulation >= 2025){
                                          $tabko='internal_marks_r2025 b';
                                      $tabatt='attendance_r2025';
                                    }

                              }
                              $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>4,'a.cycle'=>$cycle);
                            }else{
                                $tabko='sat_marks b';
                                $tabatt='attendance_sat';
                                $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                            }
                          }
                          $mdata= array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                                 if ($batch >=2021) {
                            $cdata2=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.cat'=>3,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                          }else{
                            $cdata2=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.cat'=>4,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                          }
                        }else{
                          if($row->regulation ==2018){
                            $tabko='sat_marks b';
                              $tabatt='attendance_sat';
                            $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                          }else if($row->regulation >=2021){
                            if($subko['subtype']=='theory' || $subko['subtype']=='ncc'){
                              if($subjects[$i]=='UGE2177' || $subjects[$i]=='UGE3176'){
                                  $tabko='internal_marks_eg b';
                                    $tabatt='attendance_eg';
                              }else{

                                     if ($regulation >= 2021 && $regulation <= 2023) {
                                        $tabko='internal_marks_r2021 b';
                                      $tabatt='attendance_r2021';
                                    }else if($regulation >= 2024){
                                        if($cycle >= '2025-11-01'){
                                            $tabko='internal_marks_r2025 b';
                                      $tabatt='attendance_r2025';
                                        }else{
                                            $tabko='internal_marks_r2021 b';
                                      $tabatt='attendance_r2021';
                                        }

                                    }else if($regulation >= 2025){
                                          $tabko='internal_marks_r2025 b';
                                      $tabatt='attendance_r2025';
                                    }


                              }
                              $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'b.cat'=>4,'a.cycle'=>$cycle);
                            }else{
                                $tabko='sat_marks b';
                                  $tabatt='attendance_sat';
                                $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                            }
                          }
                          $mdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                           if ($batch >=2021) {
                          $cdata2=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.cat'=>3,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                        }else{
                          $cdata2=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.cat'=>4,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                        }
                      }
                        $this->db->select("b.markid,b.staffid,b.gtotal as sat, b.attendance, b.attendance");
                        $this->db->from('sublink a');
                        $this->db->join($tabko, 'a.markid=b.markid and a.cycle=b.cycle');
                        $this->db->where($cdata);
                        $query5=$this->db->get();
                        if ($query5->num_rows() ==0) {
                              if($subko['subtype'] !='lab' && $subko['subtype'] !='project'){
                               if($section==null || $section=='' || $section=='all'){
                                 $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                               }else{
                                 $cdata=array('a.subcode'=>$subjects[$i],'a.regulation'=>$row->regulation,'a.batch'=>$row->year_of_joining,'a.program'=>$branch,'a.section'=>$row->section,'a.sem'=>$row->semester,'b.register_no'=>$row->register_no,'a.cycle'=>$cycle);
                               }
                              }
                               $this->db->select("b.markid,b.staffid,b.gtotal as sat, b.attendance, b.attendance");
                               $this->db->from('sublink a');
                               $this->db->join('sat_marks b', 'a.markid=b.markid and a.cycle=b.cycle');
                               $this->db->where($cdata);
                               $query5=$this->db->get();
                          }

                          if ($query5->num_rows() >0) {
                            $row5=$query5->row();
                            if(is_numeric($row5->sat)){
                              $catarr[]=$row5->sat *2;
                              $satarr2[]=$row5->sat *2;
                            }else{
                              $catarr[]=0;
                              $satarr2[]=$row5->sat;
                            }
                            $satarr[]=$row5->sat;

                            $attendance_present=$attendance_present + $row5->attendance;

                            $this->db->select('att');
                              if($row->regulation ==2018){
                            $this->db->where('markid',$row5->markid);
                           }else if($row->regulation >=2021){
                              $this->db->where(array('markid'=>$row5->markid,'cat'=>4));
                           }
                            $sqlatt=$this->db->get($tabatt);

                            if($sqlatt->num_rows() >0){
                              $total_hours=$total_hours+$sqlatt->row()->att;
                            }

                        }
                        //print_r($this->db->last_query());
                      //  echo  $tabatt.' gff';
                     if ($batch >=2021) {
                       $this->db->select("b.markid,b.staffid,b.marks as assignment");
                       $this->db->from('sublink a');
                       $this->db->join("assignment_marks b", 'a.markid=b.markid and a.cycle=b.cycle');
                       $this->db->where($mdata);
                       $this->db->order_by('b.assignment');
                       $query6=$this->db->get();
                      }else{
                        $this->db->select("b.markid,b.staffid,b.marks as assignment");
                        $this->db->from('sublink a');
                        $this->db->join("assignment_marks b", 'a.markid=b.markid and a.cycle=b.cycle');
                        $this->db->where($mdata);
                        $this->db->where_in('b.assignment',1);
                        $this->db->order_by('b.assignment');
                        $query6=$this->db->get();
                      }
                      if ($query6->num_rows() > 0) {
                        foreach ($query6->result() as $row6) {
                            $assignment=$assignment + $row6->assignment;
                            $assarr[]=$row6->assignment;
                        }
                      }
                        if($subtype[$i]=='theory'){
                          if($subjects[$i]=='UGE1177' || $subjects[$i]=='UGE2177' || $subjects[$i]=='UGE3176'){
                            $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.attper,b.cat");
                            $this->db->from('sublink a');
                            $this->db->join("internal_marks_eg b", 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where($mdata);
                            $this->db->order_by('b.cat');
                            $query4=$this->db->get();
                              $tabatt='attendance_eg';
                          }else{
                          if($row->regulation >=2021 && $row->year_of_joining >=2021){
                            if($branch==1001 || $branch==1002 || $branch==1003 || $branch==3001 || $branch==3002 || $branch==3003 || $branch==5001 || $branch==5002){
                              $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.cat");
                              $this->db->from('sublink a');
                              $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
							               $this->db->where_in('b.cat',array(1,2));
                              $this->db->where($mdata);
                              $this->db->order_by('b.cat');
                              $query4=$this->db->get();
                                $tabatt='attendance_r2021';
                            }else{
                              $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.cat");
                              $this->db->from('sublink a');
                              $this->db->join("internal_marks_r2018 b", 'a.markid=b.markid and a.cycle=b.cycle');
                              $this->db->where($mdata);
                               $this->db->order_by('b.cat');
                              $query4=$this->db->get();
                                $tabatt='attendance_r2018';
                                  if ($query4->num_rows() == 0) {
                                    $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.cat");
                                    $this->db->from('sublink a');
                                    $this->db->join("internal_marks_r2021 b", 'a.markid=b.markid and a.cycle=b.cycle');
                                   $this->db->where_in('b.cat',array(1,2));
                                    $this->db->where($mdata);
                                    $this->db->order_by('b.cat');
                                    $query4=$this->db->get();
                                      $tabatt='attendance_r2021';
                                  }
                            }
                          }else{
                            if(substr($subjects[$i],3,-3)==2){
                                $itab="internal_marks_r2021 b";
                                $tabatt='attendance_r2021';
                            }else{
                              $itab="internal_marks_r2018 b";
                              $tabatt='attendance_r2018';
                            }
                            $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.cat");
                            $this->db->from('sublink a');
                            $this->db->join($itab, 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where_in('b.cat',array(1,2,3));
                            $this->db->where($mdata);
                              $this->db->order_by('b.cat');
                            $query4=$this->db->get();
                          }
                        }
                    //  print_r($this->db->last_query());
                        if ($query4->num_rows() > 0) {
                          foreach ($query4->result() as $row4) {
                            if(is_numeric($row4->gtotal)){
                              $catarr[]=$row4->gtotal*2;
                              $catarr2[]=$row4->gtotal*2;
                            }else{
                              $catarr[]=0;
                                $catarr2[]=$row4->gtotal;
                            }
                              $attendance_present=$attendance_present + $row4->attendance;

                              $this->db->select('att');
                              $this->db->where(array('markid'=>$row4->markid,'cat'=>$row4->cat));
                              $sqlatt=$this->db->get($tabatt);
                              if($sqlatt->num_rows() >0){

                                $total_hours=$total_hours+$sqlatt->row()->att;
                              }
 //print_r($this->db->last_query());
                          }
                        ///  print_r($this->db->last_query());
						  //var_dump($catarr);
                         rsort($catarr);
                         if(count($catarr) >=2){
                            $cat =($catarr[0] + $catarr[1]) /2;
                         }
                         if ($batch >=2021) {
                         $assignment =$assignment/2;
                         $internal= $cat * 0.6 +  $assignment *0.4;
						// echo $query4->num_rows().' '.$row->register_no.' '.$subjects[$i].' '.count($catarr).' '.count($assarr).' '.count($satarr).'</br>';
                        // if($query4->num_rows() > 0 && count($catarr) ==3 && count($assarr) ==2 && count($satarr)==1) {
                           if($query4->num_rows() > 0 && count($catarr) >=2 && count($assarr) ==2 ) {
                          $table.='<td style="'.$cell.'">'.round($internal).'</td>';
                        }else{
                           $table.='<td style="'.$cell.'">-</td>';
                        }
                      }else{
                      //  $assignment =$assignment;
                        $internal= $cat * 0.3 +  $assignment *0.1;
                          if($query4->num_rows() > 0 && count($catarr) >=2 && count($assarr) ==1 ) {
                         $table.='<td style="'.$cell.'">'.round($internal/0.4).'</td>';
                       }else{
                          $table.='<td style="'.$cell.'">-</td>';
                       }
                       $internal=round($internal/0.4);
                      }
                        }else{
                           $table.='<td style="'.$cell.'">NA</td>';
                        }
                        }else if($subtype[$i]=='lab' || $subtype[$i]=='project'){
                          $this->db->select("b.markid,b.staffid,b.gtotal  as internal, b.attendance");
                          $this->db->from('sublink a');
                          $this->db->join("internal_marks_lab b", 'a.markid=b.markid and a.cycle=b.cycle');
                          $this->db->where($cdata);
                          $query4=$this->db->get();
                          if ($query4->num_rows() > 0) {
                                $row4=$query4->row();
								//echo $row4->markid.' '.$row4->internal.'</br>';
                                $internal= $row4->internal *2;
                                 $table.='<td style="'.$cell.'">'.round($internal).'</td>';
                                   $attendance_present=$attendance_present + $row4->attendance;
                                   $this->db->select('att');
                                   $this->db->where(array('markid'=>$row4->markid));
                                   $sqlatt=$this->db->get('attendance_lab');
                                   if($sqlatt->num_rows() >0){
                                     $total_hours=$total_hours+$sqlatt->row()->att;
                                   }
                          }else{
                             $table.='<td style="'.$cell.'">-</td>';
                          }

                        }else{
                          if ($batch >=2021) {
                              $tcpcarrcount=array(1,2);
                          }else{
                            $tcpcarrcount=array(1,2,3);
                          }
                          $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.cat");
                          $this->db->from('sublink a');
                          $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                          $this->db->where($cdata);
						              $this->db->where_in('b.cat',$tcpcarrcount);
                          $query4=$this->db->get();
                          if ($query4->num_rows() > 0) {
                            foreach ($query4->result() as $row4) {
                              if(is_numeric($row4->gtotal)){
                                $catarr[]=$row4->gtotal*2;
                                $catarr2[]=$row4->gtotal*2;
                              }else{
                                $catarr[]=0;
                                $catarr2[]=$row4->gtotal;
                              }

                                $attendance_present=$attendance_present + $row4->attendance;

                                $this->db->select('att');
                                $this->db->where(array('markid'=>$row4->markid,'cat'=>$row4->cat));
                                $sqlatt=$this->db->get('attendance_general');
                                if($sqlatt->num_rows() >0){
                                  $total_hours=$total_hours+$sqlatt->row()->att;
                                }
                            }
                            rsort($catarr);
						  // var_dump($catarr);
                          if ($batch >=2021) {
                            $cat =$catarr[0];
                            $tcpc_1= $cat * 0.6 +  $assignment *0.4;
                            $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.cat");
                            $this->db->from('sublink a');
                            $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                            $this->db->where($cdata2);
                            $query7=$this->db->get();
                            if ($query7->num_rows() > 0) {
                                 $row7=$query7->row();
                                 if(is_numeric($row7->gtotal)){
                                   $tcpc_2=$row7->gtotal*2;
                                    $labarr2[]=$row7->gtotal*2;
                                 }
                                 $labarr[]=$row7->gtotal;
                                 $labarr2[]=$row7->gtotal;
                                   $attendance_present=$attendance_present + $row7->attendance;
                                   $this->db->select('att');
                                   $this->db->where(array('markid'=>$row7->markid,'cat'=>$row7->cat));
                                   $sqlatt=$this->db->get('attendance_general');
                                   if($sqlatt->num_rows() >0){
                                     $total_hours=$total_hours+$sqlatt->row()->att;
                                   }
                            }
                            $internal=$tcpc_1 *0.4 + $tcpc_2 *0.6;
                     //  echo $query4->num_rows().' '.$row->register_no.' '.$subjects[$i].' '.count($catarr).' '.count($assarr).' '.count($labarr).' tc1 '.$tcpc_1.' tc2 '.$tcpc_2.'</br>';
                           if($query4->num_rows() > 0 && count($catarr) >=1 && count($assarr) ==1 && count($labarr)==1) {
                           // if($query4->num_rows() > 0 && count($catarr) >=1 && count($assarr) ==1 && count($satarr) ==1 && count($labarr)==1) {//this is correct way
                             $table.='<td style="'.$cell.'">'.round($internal).'</td>';
                           }else{
                              $table.='<td style="'.$cell.'">-</td>';
                           }
                          }else{
                                    if(count($catarr) >=2){
                                        $cat =($catarr[0] + $catarr[1]) /2;
                                    }
                                    $tcpc_1= $cat * 0.15 +  $assignment *0.1;
                                    $this->db->select("b.markid,b.staffid,b.gtotal, b.attendance,b.cat");
                                    $this->db->from('sublink a');
                                    $this->db->join("internal_marks_general b", 'a.markid=b.markid and a.cycle=b.cycle');
                                    $this->db->where($cdata2);
                                    $query7=$this->db->get();
                                    if ($query7->num_rows() > 0) {
                                         $row7=$query7->row();
                                         if(is_numeric($row7->gtotal)){
                                           $tcpc_2=$row7->gtotal*2;
                                           $labarr2[]=$row7->gtotal*2;
                                         }
                                         $labarr[]=$row7->gtotal;
                                         $labarr2[]=$row7->gtotal;
                                           $attendance_present=$attendance_present + $row7->attendance;

                                           $this->db->select('att');
                                           $this->db->where(array('markid'=>$row7->markid,'cat'=>$row7->cat));
                                           $sqlatt=$this->db->get('attendance_general');
                                           if($sqlatt->num_rows() >0){
                                             $total_hours=$total_hours+$sqlatt->row()->att;
                                           }
                                    }
                                    $internal=$tcpc_1  + $tcpc_2 *0.15;
                             //  echo $query4->num_rows().' '.$row->register_no.' '.$subjects[$i].' '.count($catarr).' '.count($assarr).' '.count($labarr).' tc1 '.$tcpc_1.' tc2 '.$tcpc_2.'</br>';
                                   if($query4->num_rows() > 0 && count($catarr) >=2 && count($assarr) ==1 && count($labarr)==1) {
                                   // if($query4->num_rows() > 0 && count($catarr) >=1 && count($assarr) ==1 && count($satarr) ==1 && count($labarr)==1) {//this is correct way
                                     $table.='<td style="'.$cell.'">'.round($internal/0.4).'</td>';
                                   }else{
                                      $table.='<td style="'.$cell.'">-</td>';
                                   }
                                   $internal=round($internal/0.4);
                          }
                          }else{
                               $table.='<td style="'.$cell.'">NA</td>';
						            }
                        }
                        if($option==1){
                       if($query4->num_rows() > 0){
                          if(isset($catarr2[0])) $ucat1=$catarr2[0];
                          if(isset($catarr2[1])) $ucat2=$catarr2[1];
                          if(isset($catarr2[2])) $ucat3=$catarr2[2];
                          if(isset($labarr2[0])) $ucat4=round((int)$labarr2[0]);
                          if(isset($satarr2[0])){
                            if(is_numeric($satarr2[0])){
                                  $usat=$satarr2[0];
                            }
                          }
                          if(isset($assarr[0])) $uass1=round($assarr[0]);
                          if(isset($assarr[1])) $uass2=round($assarr[1]);
                           if($row->regulation ==2018){
                             $intdata=array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i],'cat1'=>$ucat1,'cat2'=>$ucat2,'cat3'=>$ucat3,'cat4'=>$ucat4,'sat'=>$usat,'ass1'=>$uass1,'ass2'=>$uass2,'marks'=>round($internal),'attendance'=>round(($attendance_present/$total_hours)*100),'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
                             $intudata=array('cat1'=>$ucat1,'cat2'=>$ucat2,'cat3'=>$ucat3,'cat4'=>$ucat4,'sat'=>$usat,'ass1'=>$uass1,'ass2'=>$uass2,'marks'=>round($internal),'attendance'=>round(($attendance_present/$total_hours)*100),'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
                           }else if($row->regulation >=2021){
                             $intdata=array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i],'cat1'=>$ucat1,'cat2'=>$ucat2,'cat3'=>$ucat4,'cat4'=>null,'sat'=>$usat,'ass1'=>$uass1,'ass2'=>$uass2,'marks'=>round($internal),'attendance'=>round(($attendance_present/$total_hours)*100),'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
                             $intudata=array('cat1'=>$ucat1,'cat2'=>$ucat2,'cat3'=>$ucat4,'cat4'=>null,'sat'=>$usat,'ass1'=>$uass1,'ass2'=>$uass2,'marks'=>round($internal),'attendance'=>round(($attendance_present/$total_hours)*100),'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
                           }

                              $this->db->select('marks');
                          $this->db->where(array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i],'cycle'=>$cycle));
                          $sqlint=$this->db->get('final_internal_marks');
                          if($sqlint->num_rows() > 0){
                            $this->db->set($intudata);
                            $this->db->where(array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i],'cycle'=>$cycle));
                            $this->db->update('final_internal_marks');
                          }else{
                         $this->db->insert('final_internal_marks',$intdata);
                          }
                        }
                      }
                    }//subject iteration loop ends
                $table.='</tr>';
                $progress =round(($no/$studcount) * 100);
                if($section==null || $section=='' || $section=='all'){
                    $data=array('program'=>$branch,'batch'=>$batch);
                }else{
                      $data=array('program'=>$branch,'batch'=>$batch,'section'=>$section);
                }
                $this->db->set(array('progress'=>$progress,'msg'=>'Internal marks calculation is processing...'));
                $this->db->where($data);
                $this->db->update('progress_internal_marks');
              //  flush();
              //$this->session->set_userdata('progress',rand(1,100));
              //  $this->session->set_userdata('progress', $progress);
                //  echo $row->register_no.' p:'.  $this->session->userdata($progress).' '.$progress.'<br>';
               $no++;
               sleep(0);
              session_write_close();
          }
          $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
          $this->db->where($data);
          $this->db->update('progress_internal_marks');
              $table.= '</tbody><tr></tr>';
                $branchinfo=$this->GM->get_branch_info($branch);
                $session=date('F Y', strtotime($cycle));
                $table.='<tfoot>
                 <tr>
                 <button type="button" class="btn btn-success btn-block col-md-6" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport">Export To Excel</button>
                 </tr>
                </tfoot>';
                $table.='</table>';
                return array('result'=>true,'table'=>$table);
            }else{
              return array('result'=>false,'table'=>'');
            }
    }

    public function get_internal_marks_04_11_2024($regulation,$cycle, $branch, $batch, $section, $sem,$option)
   {
     if($sem==1){
       if($branch == 8001 || $branch == 6001 || $branch == 6002 || $branch == 7001){
         $ksection='a.section';
       }else{
          $ksection='a.section_I';
        }
     }else if($sem==2){
           if($branch == 8001 || $branch == 6001 || $branch == 6002 || $branch == 7001){
           $ksection='a.section';
         }else{
            $ksection='a.section_II';
          }
     }else{
       $ksection='a.section';
     }
       $ccode=3122;
       if ($batch >=2021) {
                         if($sem==1 && $branch==1000){
                           $data=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'a.regulation'=>$regulation,'a.status'=>'active','b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                           $this->db->select('distinct(a.register_no),a.digital_id,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section');
                           $this->db->from('student a');
                           $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                           $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                           $this->db->where($data);
                           $this->db->order_by('a.name');
                           $query=$this->db->get();

                           $data2=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'a.regulation'=>$regulation,'b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                           $this->db->select('distinct(b.subject_code) as subcode');
                           $this->db->from('student a');
                           $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                           $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                           $this->db->join('subject d', 'b.subject_code=d.subject_code');
                           $this->db->where($data2);
                           $this->db->where_not_in('d.type', array('ncc','online course','vac'));
                           $this->db->order_by('b.subject_code');
                          $query2=$this->db->get();
                     }else{
                        $regno=$ccode.substr($batch, -2).$branch;
                        if($section==NULL || $section=='' || $section=='all'){
                         $data=array('a.year_of_joining'=>$batch,'a.regulation'=>$regulation,'a.status'=>'active','b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                       }else{
                         $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'a.regulation'=>$regulation,'a.status'=>'active','b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                       }
                       $this->db->select('distinct(a.register_no),a.digital_id,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section');
                       $this->db->from('student a');
                       $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                       $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                       $this->db->where($data);
                       $this->db->where("a.register_no like '%".$regno."%'");
                       $this->db->order_by('a.register_no');
                       $query=$this->db->get();

                        if($section==NULL || $section=='' || $section=='all'){
                          $data2=array('a.year_of_joining'=>$batch, 'a.regulation'=>$regulation,'b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                        }else{
                          $data2=array('a.year_of_joining'=>$batch,$ksection=>$section,'a.regulation'=>$regulation,'b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                        }
                       $this->db->select('distinct(b.subject_code) as subcode');
                       $this->db->from('student a');
                       $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                       $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                       $this->db->join('subject d', 'b.subject_code=d.subject_code');
                       $this->db->where($data2);
                       $this->db->where("a.register_no like '%".$regno."%'");
                       $this->db->where_not_in('d.type', array('ncc','online course','vac'));
                       $this->db->order_by('b.subject_code');
                       $query2=$this->db->get();
                           if($query2->num_rows() ==0){
                                $this->db->select('distinct(b.subject_code) as subcode');
                                 $this->db->from('student a');
                                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                 $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                 $this->db->join('subject d', 'b.subject_code=d.subject_code');
                                 $this->db->where($data2);
                                 $this->db->where("a.register_no like '%".$regno."%'");
                                 $this->db->where_not_in('d.type', array('ncc','online course','vac'));
                                 $this->db->order_by('b.subject_code');
                                 $query2=$this->db->get();
                           }
                     }
       } else {
           $regno=substr($batch, -2).$branch;
           if($section==NULL || $section=='' || $section=='all'){
            $data=array('a.year_of_joining'=>$batch,'a.regulation'=>$regulation,'a.status'=>'active','b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
          }else{
            $data=array('a.year_of_joining'=>$batch,$ksection=>$section,'a.regulation'=>$regulation,'a.status'=>'active','b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
          }
           $this->db->select('distinct(a.register_no),a.digital_id,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section');
          $this->db->from('student a');
          $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
          $this->db->join('mapping c', 'b.registration_id=c.registration_id');
          $this->db->where($data);
          $this->db->where("a.register_no like '%".$regno."%'");
          $this->db->order_by('a.register_no');
          $query=$this->db->get();

           if($section==NULL || $section=='' || $section=='all'){
             $data2=array('a.year_of_joining'=>$batch, 'a.regulation'=>$regulation,'b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
           }else{
             $data2=array('a.year_of_joining'=>$batch,$ksection=>$section, 'a.regulation'=>$regulation,'b.semester'=>$sem,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
           }
           $this->db->select('distinct(b.subject_code) as subcode');
           $this->db->from('student a');
           $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
           $this->db->join('mapping c', 'b.registration_id=c.registration_id');
           $this->db->join('subject d', 'b.subject_code=d.subject_code');
           $this->db->where($data2);
           $this->db->where("a.register_no like '%".$regno."%'");
           $this->db->where_not_in('d.type', array('ncc','online course','vac'));
           $this->db->order_by('b.subject_code');
           $query2=$this->db->get();
       }
         $table='';
       if ($query->num_rows() > 0) {
           $sno=1;
           $subjects=array();
           $subject_count=$query2->num_rows();
           $colspan=$subject_count;
           if ($subject_count >0) {
               foreach ($query2->result() as $row2) {
                   $subjects[]=$row2->subcode;
               }
           }
           $td='';
           //  echo 'cat:'.$noofcat.' '.'sub:'.$subject_count;
               for ($i=0; $i<$subject_count; $i++) {
                   $td.='<td class="cell-51">'.$subjects[$i].'</td>';
               }
               $table = '<table>
                 <thead>
                   <tr>
                    <td  class="cell-29" rowspan="2">S.No</td>
                    <td  class="cell-29" rowspan="2">Digital ID</td>
                    <td  class="cell-29" rowspan="2">Register No</td>
                    <td  class="cell-29" rowspan="2">Student Name</td>
                    <td  class="cell-29" rowspan="2">Email ID</td>
                    <td  class="cell-39" colspan="'.$colspan.'">FINAL INTERNAL MARKS</td>
                   </tr>
                   <tr>'.$td.'</tr>
                   </thead>';
               $table .= '<tbody>';
            $studcount=$query->num_rows();
            $no=1;

              foreach ($query->result() as $row) {
               if(!isset($_SESSION))   {
                     session_start();
                }
                  $table.='<tr>';
                  $table.='<td class="text-center">'.$sno++.'</td>';
                  $table.='<td  class="text-center">'.$row->digital_id.'</td>';
                  $table.='<td  class="text-center">'.$row->register_no.'</td>';
                  $table.='<td  class="text-left">'.$row->name.'</td>';
                  $table.='<td  class="text-left">'.$row->emailid.'</td>';
                  $cell='background-color:#e9eeff';
                      for ($i=0; $i<$subject_count; $i++) {
                          $internal=$cat=$assignment=0;
                          $total_hours=$attendance_present=0;
                         $cat1=$cat2=$cat3=$tcpclab=$sat=$ass1=$ass2=$marks=0;
                          $subject=$this->GM->get_subject_info($subjects[$i]);
                          $this->db->select("*");
                          $this->db->where(array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i]));
                          $query3=$this->db->get('final_internal_marks');
                          if($query3->num_rows()  ==1) {

                            $row3=$query3->row();
                            $student=$this->GM->get_student_info($row->register_no);
                            if($sem==1 && $branch==1000){
                             $where=array('b.program'=>$branch,'b.batch'=>$batch,'b.section'=>$section,'a.subject_code'=>$subjects[$i],'a.cycle'=>$cycle);
                            }else{
                              if($student['section'] =='' || $student['section'] ==null){
                                 $where=array('b.program'=>$student['program'],'b.batch'=>$student['year_of_joining'],'a.subject_code'=>$subjects[$i],'a.cycle'=>$cycle);
                              }else{
                                 $where=array('b.program'=>$student['program'],'b.batch'=>$student['year_of_joining'],'b.section'=>$student['section'],'a.subject_code'=>$subjects[$i],'a.cycle'=>$cycle);

                              }
                            }

                            $this->db->select('distinct(b.markid)');
                            $this->db->from('final_internal_marks a');
                            $this->db->join('sublink b','a.subject_code=b.subcode and a.cycle=b.cycle');
                            $this->db->where($where);
                            $msql=$this->db->get();
                           // var_dump($msql);
                         //   print_r($this->db->last_query());
                            if($msql->num_rows() >0){
                              $mrow=$msql->row();
                              $markid=$mrow->markid;
                            }
                            if (strtolower($subject['type'])=='lab' || strtolower($subject['type'])=='project'){

                              $this->db->select('attendance');
                              $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                              $asqlatt=$this->db->get('internal_marks_lab');
                              if($asqlatt->num_rows() >0){
                                $arow=$asqlatt->row();
                                $attendance_present=$attendance_present + $arow->attendance;
                              }


                              $this->db->select('att as attendance');
                              $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                              $tsqlatt=$this->db->get('attendance_lab');
                              if($tsqlatt->num_rows() >0){
                                $trow=$tsqlatt->row();
                                $total_hours=$total_hours+ $trow->attendance;
                              }

                                 substr($row3->marks ?? '', -2)=='.0' ? $marks=substr($row3->marks ?? '', 0, -2) : $marks=$row3->marks;

                                   if($marks !=NULL && $marks !='' ) {
                                  $table.='<td style="'.$cell.'">'.$marks.'</td>';
                                }else{
                                   $table.='<td style="'.$cell.'">'.strtolower($subject['type']).'</td>';
                                }
                            }else{
                              $cat1=$row3->cat1;
                              $cat2=$row3->cat2;
                              $sat=$row3->sat;
                              $ass1=$row3->ass1;
                              $error='';
                              if($regulation >=2021){
                                $tcpclab=$row3->cat3;
                                $ass2=$row3->ass2;
                                if(strtolower($subject['type'])=='theory' || strtolower($subject['type'])=='ncc'){
                                  if($subjects[$i]=='UGE2177' || $subjects[$i]=='UGE3176'){
                                     $this->db->select('sum(attendance) as attendance');
                                    $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                    $asqlatt=$this->db->get('internal_marks_eg');
                                    if($asqlatt->num_rows() >0){
                                      $arow=$asqlatt->row();
                                      $attendance_present=$attendance_present + $arow->attendance;
                                    }


                                    $this->db->select('sum(att) as attendance');
                                    $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                    $tsqlatt=$this->db->get('attendance_eg');
                                    if($tsqlatt->num_rows() >0){
                                      $trow=$tsqlatt->row();
                                      $total_hours=$total_hours+ $trow->attendance;
                                    }

                                  }else{
                                    $this->db->select('sum(attendance) as attendance');
                                   $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                   $asqlatt=$this->db->get('internal_marks_r2021');

                                                      if ($regulation >= 2021 && $regulation <= 2023) {
                                                         $asqlatt=$this->db->get('internal_marks_r2021');
                                                         $ttab='attendance_r2021';
                                                      }else if($regulation >= 2024){
                                                          if($cycle >= '2025-11-01'){
                                                             $asqlatt=$this->db->get('internal_marks_r2025');
                                                             $ttab='attendance_r2025';
                                                          }else{
                                                             $asqlatt=$this->db->get('internal_marks_r2021');
                                                             $ttab='attendance_r2021';

                                                          }

                                                      }else if($regulation >= 2025){
                                                           $asqlatt=$this->db->get('internal_marks_r2025');
                                                            $ttab='attendance_r2025';
                                                      }

                                   if($asqlatt->num_rows() >0){
                                     $arow=$asqlatt->row();
                                     $attendance_present=$attendance_present + $arow->attendance;
                                   }


                                   $this->db->select('sum(att) as attendance');
                                   $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                   $tsqlatt=$this->db->get($ttab);
                                   if($tsqlatt->num_rows() >0){
                                     $trow=$tsqlatt->row();
                                     $total_hours=$total_hours+ $trow->attendance;
                                   }

                                  }


                                  $catarr=$assarr=array();
                                  if($cat1 !=NULL && $cat1 !=''){
                                    if(is_numeric($cat1)){
                                      $catarr[]=$cat1;
                                    }else{
                                      $catarr[]=0;
                                    }
                                  }else{
                                    $error.='CAT 1'.', ';
                                 //   break;
                                  }
                                  if($cat2 !=NULL && $cat2 !=''){
                                    if(is_numeric($cat2)){
                                      $catarr[]=$cat2;
                                    }else{
                                      $catarr[]=0;
                                    }
                                  }else{
                                   $error.='CAT 2'.', ';
                                    // break;
                                  }
                                  if($sat !=NULL && $sat !=''){
                                    if(is_numeric($sat)){
                                      $catarr[]=$sat;
                                    }else{
                                      $catarr[]=0;
                                    }
                                  }

                                  if($ass1 !=NULL && $ass1 !=''){
                                    if(is_numeric($ass1)){
                                      $assarr[]=$ass1;
                                    }else{
                                      $assarr[]=0;
                                    }
                                  }else{
                                    $error.='ASMT 1'.', ';
                                   // break;
                                  }
                                  if($ass2 !=NULL && $ass2 !=''){
                                    if(is_numeric($ass2)){
                                      $assarr[]=$ass2;
                                    }else{
                                      $assarr[]=0;
                                    }
                                  }else{
                                    $error.='ASMT 2'.', ';
                                   //  break;
                                  }
                                  rsort($catarr);
                                  if(count($catarr) >=2){
                                     $cat =($catarr[0] + $catarr[1]) /2;
                                  }

                                  if(count($assarr) ==2){
                                     $assignment =($assarr[0] + $assarr[1]) /2;
                                  }
                                    $internal= $cat * 0.6 +  $assignment *0.4;

                                          if(count($catarr) >=2 && count($assarr) ==2 ) {
                                         $table.='<td style="'.$cell.'">'.round($internal).'</td>';
                                       }else{
                                          $table.='<td style="'.$cell.'">'.substr($error,0,-2).'</td>';
                                       }


                                }else{ //all tcpc catory


                                  $this->db->select('sum(attendance) as attendance');
                                 $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                 $asqlatt=$this->db->get('internal_marks_general');
                                 if($asqlatt->num_rows() >0){
                                   $arow=$asqlatt->row();
                                   $attendance_present=$attendance_present + $arow->attendance;
                                 }
                                 $this->db->select('attendance');
                                $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                $asqlatt=$this->db->get('sat_marks');
                                if($asqlatt->num_rows() >0){
                                  $arow=$asqlatt->row();
                                  $attendance_present=$attendance_present + $arow->attendance;
                                }


                                 $this->db->select('sum(att) as attendance');
                                 $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                 $tsqlatt=$this->db->get('attendance_general');
                                 if($tsqlatt->num_rows() >0){
                                   $trow=$tsqlatt->row();
                                   $total_hours=$total_hours+ $trow->attendance;
                                 }
                                 $this->db->select('att as attendance');
                                 $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                 $tsqlatt=$this->db->get('attendance_sat');
                                 if($tsqlatt->num_rows() >0){
                                   $trow=$tsqlatt->row();
                                   $total_hours=$total_hours+ $trow->attendance;
                                 }

                                     $tcpc_1=$tcpc_2=0;
                                    $catarr=$assarr=array();
                                    if($cat1 !=NULL && $cat1 !=''){
                                      if(is_numeric($cat1)){
                                        $catarr[]=$cat1;
                                      }else{
                                        $catarr[]=0;
                                      }
                                    }else{
                                      $error.='CAT'.', ';
                                    }
                                    if($cat2 !=NULL && $cat2 !=''){
                                      if(is_numeric($cat2)){
                                        $catarr[]=$cat2;
                                      }else{
                                        $catarr[]=0;
                                      }
                                    }

                                    if($sat !=NULL && $sat !=''){
                                      if(is_numeric($sat)){
                                        $catarr[]=$sat;
                                      }else{
                                        $catarr[]=0;
                                      }
                                    }

                                    if($ass1 !=NULL && $ass1 !=''){
                                      if(is_numeric($ass1)){
                                        $assarr[]=$ass1;
                                      }else{
                                        $assarr[]=0;
                                      }
                                    }else{
                                      $error.='ASMT'.', ';
                                     // break;
                                    }
                                    if($tcpclab !=NULL && $tcpclab !=''){
                                      if(is_numeric($tcpclab)){
                                        $tcpc_2=$tcpclab;
                                      }else{
                                        $tcpc_2=0;
                                      }

                                    }else{
                                      $error.='TCPC Lab'.', ';
                                   //   break;
                                    }


                                    rsort($catarr);
                                    if(count($catarr) >=1){
                                       $cat =$catarr[0];
                                    }

                                    if(count($assarr) >=1){
                                       $assignment =$assarr[0];
                                    }

                                    $tcpc_1= $cat * 0.6 +  $assignment *0.4;
                                     $internal=$tcpc_1 *0.4 + $tcpc_2 *0.6;

                                         if(count($catarr) >=1 && count($assarr) >=1 && $tcpc_2 >=0 ) {
                                           $table.='<td style="'.$cell.'">'.round($internal).'</td>';
                                         }else{
                                            $table.='<td style="'.$cell.'">'.substr($error,0,-2).'</td>';
                                         }

                                }
                              }else if($regulation ==2018){

                                  $tcpclab=$row3->cat4;
                                  $cat3=$row3->cat3;
                                  if(strtolower($subject['type'])=='theory'){
                                    if($subjects[$i]=='UGE1177'){
                                       $this->db->select('sum(attendance)  as attendance');
                                      $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                      $asqlatt=$this->db->get('internal_marks_eg');
                                      if($asqlatt->num_rows() >0){
                                        $arow=$asqlatt->row();
                                        $attendance_present=$attendance_present + $arow->attendance;
                                      }

                                      $this->db->select('attendance');
                                     $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                     $asqlatt=$this->db->get('sat_marks');
                                     if($asqlatt->num_rows() >0){
                                       $arow=$asqlatt->row();
                                       $attendance_present=$attendance_present + $arow->attendance;
                                     }

                                      $this->db->select('sum(att) as attendance');
                                      $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                      $tsqlatt=$this->db->get('attendance_eg');
                                      if($tsqlatt->num_rows() >0){
                                        $trow=$tsqlatt->row();
                                        $total_hours=$total_hours+ $trow->attendance;
                                      }
                                      $this->db->select('att as attendance');
                                      $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                      $tsqlatt=$this->db->get('attendance_sat');
                                      if($tsqlatt->num_rows() >0){
                                        $trow=$tsqlatt->row();
                                        $total_hours=$total_hours+ $trow->attendance;
                                      }

                                    }else{
                                      $this->db->select('sum(attendance) as attendance');
                                     $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                     $asqlatt=$this->db->get('internal_marks_r2018');
                                     if($asqlatt->num_rows() >0){
                                       $arow=$asqlatt->row();
                                       $attendance_present=$attendance_present + $arow->attendance;
                                     }

                                     $this->db->select('attendance');
                                    $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                    $asqlatt=$this->db->get('sat_marks');
                                    if($asqlatt->num_rows() >0){
                                      $arow=$asqlatt->row();
                                      $attendance_present=$attendance_present + $arow->attendance;
                                    }


                                     $this->db->select('sum(att) as attendance');
                                     $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                     $tsqlatt=$this->db->get('attendance_r2018');
                                     if($tsqlatt->num_rows() >0){
                                       $trow=$tsqlatt->row();
                                       $total_hours=$total_hours+ $trow->attendance;
                                     }

                                     $this->db->select('att as attendance');
                                     $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                     $tsqlatt=$this->db->get('attendance_sat');
                                     if($tsqlatt->num_rows() >0){
                                       $trow=$tsqlatt->row();
                                       $total_hours=$total_hours+ $trow->attendance;
                                     }

                                    }
                                    $catarr=$assarr=array();
                                    if($cat1 !=NULL && $cat1 !=''){
                                      if(is_numeric($cat1)){
                                        $catarr[]=$cat1;
                                      }else{
                                        $catarr[]=0;
                                      }
                                    }else{
                                      $error.='CAT 1'.', ';
                                    }
                                    if($cat2 !=NULL && $cat2 !=''){
                                      if(is_numeric($cat2)){
                                        $catarr[]=$cat2;
                                      }else{
                                        $catarr[]=0;
                                      }
                                    }else{
                                      $error.='CAT 2'.', ';
                                    }
                                    if($cat3 !=NULL && $cat3 !=''){
                                      if(is_numeric($cat3)){
                                        $catarr[]=$cat3;
                                      }else{
                                        $catarr[]=0;
                                      }
                                    }else{
                                      $error.='CAT 3'.', ';
                                    }
                                    if($sat !=NULL && $sat !=''){
                                      if(is_numeric($sat)){
                                        $catarr[]=$sat;
                                      }else{
                                        $catarr[]=0;
                                      }
                                    }

                                    if($ass1 !=NULL && $ass1 !=''){
                                      if(is_numeric($ass1)){
                                        $assarr[]=$ass1;
                                      }else{
                                        $assarr[]=0;
                                      }
                                    }else{
                                      $error.='ASMT'.', ';
                                     // break;
                                    }

                                    rsort($catarr);
                                    if(count($catarr) >=2){
                                       $cat =($catarr[0] + $catarr[1]) /2;
                                    }

                                    if(count($assarr) ==1){
                                       $assignment =$assarr[0];
                                    }
                                            $internal= $cat * 0.3 +  $assignment *0.1;
                                                 if(count($catarr) >=2 && count($assarr) ==1 ) {
                                                $table.='<td style="'.$cell.'">'.round($internal/0.4).'</td>';
                                              }else{
                                                 $table.='<td style="'.$cell.'">'.substr($error,0,-2).'</td>';
                                              }
                                              $internal=round($internal/0.4);


                                  }else{ //all tcpc catory

                                    $this->db->select('sum(attendance)  as attendance');
                                   $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                   $asqlatt=$this->db->get('internal_marks_general');
                                   if($asqlatt->num_rows() >0){
                                     $arow=$asqlatt->row();
                                     $attendance_present=$attendance_present + $arow->attendance;
                                   }
                                   $this->db->select('attendance');
                                  $this->db->where(array('markid'=>$markid,'register_no'=>$row->register_no,'cycle'=>$cycle));
                                  $asqlatt=$this->db->get('sat_marks');
                                  if($asqlatt->num_rows() >0){
                                    $arow=$asqlatt->row();
                                    $attendance_present=$attendance_present + $arow->attendance;
                                  }


                                   $this->db->select('sum(att) as attendance');
                                   $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                   $tsqlatt=$this->db->get('attendance_general');
                                   if($tsqlatt->num_rows() >0){
                                     $trow=$tsqlatt->row();
                                     $total_hours=$total_hours+ $trow->attendance;
                                   }
                                   $this->db->select('att as attendance');
                                   $this->db->where(array('markid'=>$markid,'cycle'=>$cycle));
                                   $tsqlatt=$this->db->get('attendance_sat');
                                   if($tsqlatt->num_rows() >0){
                                     $trow=$tsqlatt->row();
                                     $total_hours=$total_hours+ $trow->attendance;
                                   }

                                       $tcpc_1=$tcpc_2=0;
                                      $catarr=$assarr=array();
                                      if($cat1 !=NULL && $cat1 !=''){
                                        if(is_numeric($cat1)){
                                          $catarr[]=$cat1;
                                        }else{
                                          $catarr[]=0;
                                        }
                                      }else{
                                        $error.='CAT 1'.', ';
                                      }
                                      if($cat2 !=NULL && $cat2 !=''){
                                        if(is_numeric($cat2)){
                                          $catarr[]=$cat2;
                                        }else{
                                          $catarr[]=0;
                                        }
                                      }else{
                                        $error.='CAT 2'.', ';
                                      }

                                      if($cat3 !=NULL && $cat3 !=''){
                                        if(is_numeric($cat3)){
                                          $catarr[]=$cat3;
                                        }else{
                                          $catarr[]=0;
                                        }
                                      }else{
                                        $error.='CAT 3'.', ';
                                      }

                                      if($sat !=NULL && $sat !=''){
                                        if(is_numeric($sat)){
                                          $catarr[]=$sat;
                                        }else{
                                          $catarr[]=0;
                                        }
                                      }

                                      if($ass1 !=NULL && $ass1 !=''){
                                        if(is_numeric($ass1)){
                                          $assarr[]=$ass1;
                                        }else{
                                          $assarr[]=0;
                                        }
                                      }else{
                                        $error.='ASSMT'.', ';
                                       // break;
                                      }
                                      if($tcpclab !=NULL && $tcpclab !=''){
                                        if(is_numeric($tcpclab)){
                                          $tcpc_2=$tcpclab;
                                        }else{
                                          $tcpc_2=0;
                                        }

                                      }else{
                                        $error.='TCPC Lab'.', ';
                                     //   break;
                                      }


                                      rsort($catarr);
                                      if(count($catarr) >=2){
                                         $cat =($catarr[0] + $catarr[1]) /2;
                                      }

                                      if(count($assarr) >=1){
                                         $assignment =$assarr[0];
                                      }

                                      $tcpc_1= $cat * 0.15 +  $assignment *0.1;
                                       $internal=$tcpc_1 + $tcpc_2 *0.15;


                                                 if(count($catarr) >=2 && count($assarr) ==1  && $tcpc_2 >=0 ) {
                                                   $table.='<td style="'.$cell.'">'.round($internal/0.4).'</td>';
                                                 }else{
                                                    $table.='<td style="'.$cell.'">'.substr($error,0,-2).'</td>';
                                                 }
                                                              $internal=round($internal/0.4);

                              }
                            }
                          }
                          }else{
                             $this->db->select("*");
                             $this->db->where(array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i]));
                             $query4=$this->db->get('student_course_registration');
                             if($query4->num_rows() ==1){
                                 $table.='<td style="'.$cell.'">-</td>';
                             }else{
                                 $table.='<td style="'.$cell.'">NA</td>';
                             }


                          }
                        if (strtolower($subject['type']) =='lab' || strtolower($subject['type']) =='project'){
                          if($option==1){
                         if($query3->num_rows() > 0){
                           if($total_hours >0){
                             $satt=round(($attendance_present/$total_hours)*100);
                           }else{
                             $satt=0;
                           }
                               $intudata=array('attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
                               $this->db->set($intudata);
                               $this->db->where(array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i],'cycle'=>$cycle));
                               $this->db->update('final_internal_marks');

                            }
                        }
                        }else{
                          if($option==1){
                         if($query3->num_rows() > 0){
                           if($total_hours >0){
                             $satt=round(($attendance_present/$total_hours)*100);
                           }else{
                             $satt=0;
                           }
                               $intudata=array('marks'=>round($internal),'attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
                               $this->db->set($intudata);
                               $this->db->where(array('register_no'=>$row->register_no,'subject_code'=>$subjects[$i],'cycle'=>$cycle));
                               $this->db->update('final_internal_marks');

                            }
                        }
                        }
                      }//subject iteration loop ends
                  $table.='</tr>';
                  $progress =round(($no/$studcount) * 100);
                  if($section==null || $section=='' || $section=='all'){
                      $data=array('program'=>$branch,'batch'=>$batch);
                  }else{
                        $data=array('program'=>$branch,'batch'=>$batch,'section'=>$section);
                  }
                  $this->db->set(array('progress'=>$progress,'msg'=>'Internal marks calculation is processing...'));
                  $this->db->where($data);
                  $this->db->update('progress_internal_marks');
                 $no++;
                 sleep(0);
                session_write_close();
            }


         $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
         $this->db->where($data);
         $this->db->update('progress_internal_marks');
         $table.='<tr colspan="9"></tr>';
         $table.='<tr colspan="9" class="cell-green">
         <td colspan="1"> Subject Code  </td>
         <td colspan="3"> Subject Name  </td>
         <td colspan="1"> Subject Type </td>
         <td colspan="1"> Subject Category </td>
         <td colspan="1"> Credits  </td>
         <td colspan="2"> Staff Name  </td>';
         $table.='</tr>';
     //echo $subject_count.'fdfdfsd';
               for ($i=0; $i<$subject_count; $i++) {
                   $sub_detail=  $this->GM->get_subject_info($subjects[$i]);
                   if($section==NULL || $section=='' || $section=='all'){
                     $rdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.sem'=>$sem,'a.cycle'=>$cycle,'a.subcode'=>$subjects[$i]);
                   }else{
                     $rdata=array('a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$section,'a.sem'=>$sem,'a.cycle'=>$cycle,'a.subcode'=>$subjects[$i]);
                   }
                   $this->db->select('a.subcode,a.staffid,b.staffname');
                   $this->db->from('sublink a');
                   $this->db->join('staff b', 'a.staffid=b.staffid');
                   $this->db->where($rdata);
                   $query8=$this->db->get();
                   if ($query8->num_rows() >0) {
                     foreach ($query8->result() as $row8) {
                       $table.='<tr>';
                       $table.='<td colspan="1">'.$subjects[$i].'</td>';
                       $table.='<td colspan="3" style="text-align:left">'.ucwords($sub_detail['subname']).'</td>';
                       $table.='<td colspan="1">'.ucwords($sub_detail['type']).'</td>';
                       $table.='<td colspan="1">'.$sub_detail['subcat'].'</td>';
                       $table.='<td colspan="1">'.$sub_detail['credit'].'</td>';
                       $table.='<td colspan="2" style="text-align:left">'.ucwords($row8->staffname).'</td>';
                       $table.='</tr>';
                     }
                   }
               }
             $table.= '</tbody><tr></tr>';
               $branchinfo=$this->GM->get_branch_info($branch);
               $session=date('F Y', strtotime($cycle));
               $table.='<tfoot>
                <tr>
                <button type="button" class="btn btn-success btn-block col-md-6" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport">Export To Excel</button>
                </tr>
               </tfoot>';
               $table.='</table>';
               return array('result'=>true,'table'=>$table);
           }else{
             return array('result'=>false,'table'=>'');
           }
   }
   public function get_internal_marks($regulation,$cycle, $branch, $batch, $section, $sem)
  {
    if($sem==1){
      if($branch == 8001 || $branch == 6001 || $branch == 6002 || $branch == 7001){
        $ksection='a.section';
      }else{
         $ksection='a.section_I';
       }
    }else if($sem==2){
          if($branch == 8001 || $branch == 6001 || $branch == 6002 || $branch == 7001){
          $ksection='a.section';
        }else{
           $ksection='a.section_II';
         }
    }else{
      $ksection='a.section';
    }
      $ccode=3122;
      if ($batch >=2021) {
                        if($sem==1 && $branch==1000){
                          $data=array('a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.section_I'=>$section,'a.status'=>'active');
                          $this->db->select('distinct(a.register_no),a.digital_id,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section');
                          $this->db->from('student a');
                          $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                          $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                          $this->db->where($data);
                          $this->db->order_by('a.name');
                          $query=$this->db->get();

                          $data2=array('a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.section_I'=>$section,'a.status'=>'active');
                          $this->db->select('distinct(b.subject_code) as subcode');
                          $this->db->from('student a');
                          $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                          $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                          $this->db->join('subject d', 'b.subject_code=d.subject_code');
                          $this->db->where($data2);
                          $this->db->where_not_in('d.type', array('ncc','online course','vac'));
                          $this->db->order_by('b.subject_code');
                         $query2=$this->db->get();
                    }else{
                       $regno=$ccode.substr($batch, -2).$branch;
                       if($section==NULL || $section=='' || $section=='all'){
                        $data=array('a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
                      }else{
                        $data=array($ksection=>$section,'a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
                      }
                      $this->db->select('distinct(a.register_no),a.digital_id,a.name,a.regulation,a.year_of_joining,a.emailid,a.section');
                      $this->db->from('student a');
                      $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                      $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                      $this->db->where($data);
                      $this->db->where("a.register_no like '%".$regno."%'");
                      $this->db->order_by('a.register_no');
                      $query=$this->db->get();

                    //  print_r($this->db->last_query());

                       if($section==NULL || $section=='' || $section=='all'){
                         $data2=array('a.regulation'=>$regulation,'a.year_of_joining'=>$batch, 'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                       }else{
                         $data2=array($ksection=>$section,'a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
                       }

                      // var_dump($data2);
                      // $this->db->select('distinct(b.subject_code) as subcode');
                      // $this->db->from('student a');
                      // $this->db->join('student_course_registration_r2021 b', 'a.register_no=b.register_no');
                      // $this->db->join('mapping_r2021 c', 'b.registration_id=c.registration_id');
                      // $this->db->join('subject d', 'b.subject_code=d.subject_code');
                      // $this->db->where($data2);
                      // $this->db->where("a.register_no like '%".$regno."%'");
                      // $this->db->where_not_in('d.type', array('ncc','online course','vac'));
                      // $this->db->order_by('b.subject_code');
                      // $query2=$this->db->get();
                          // if($query2->num_rows() ==0){
                               $this->db->select('distinct(b.subject_code) as subcode');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                $this->db->join('subject d', 'b.subject_code=d.subject_code');
                                $this->db->where($data2);
                                $this->db->where("a.register_no like '%".$regno."%'");
                                $this->db->where_not_in('d.type', array('ncc','online course','vac'));
                                $this->db->order_by('b.subject_code');
                                $query2=$this->db->get();
                          // }
                           //print_r($this->db->last_query());
                    }
      } else {
          $regno=substr($batch, -2).$branch;
          if($section==NULL || $section=='' || $section=='all'){
           $data=array('a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
         }else{
           $data=array($ksection=>$section,'a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.status'=>'active');
         }
          $this->db->select('distinct(a.register_no),a.digital_id,a.name,a.regulation,a.year_of_joining,a.emailid,a.section_I as section');
         $this->db->from('student a');
         $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
         $this->db->join('mapping c', 'b.registration_id=c.registration_id');
         $this->db->where($data);
         $this->db->where("a.register_no like '%".$regno."%'");
         $this->db->order_by('a.register_no');
         $query=$this->db->get();

          if($section==NULL || $section=='' || $section=='all'){
            $data2=array('a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
          }else{
            $data2=array($ksection=>$section, 'a.regulation'=>$regulation,'a.year_of_joining'=>$batch,'b.registration_date'=>$cycle,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
          }
          $this->db->select('distinct(b.subject_code) as subcode');
          $this->db->from('student a');
          $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
          $this->db->join('mapping c', 'b.registration_id=c.registration_id');
          $this->db->join('subject d', 'b.subject_code=d.subject_code');
          $this->db->where($data2);
          $this->db->where("a.register_no like '%".$regno."%'");
          $this->db->where_not_in('d.type', array('ncc','online course','vac'));
          $this->db->order_by('b.subject_code');
          $query2=$this->db->get();
      }
        $table='';
      if ($query->num_rows() > 0) {
          $sno=1;
          $subjects=array();
          $subject_count=$query2->num_rows();
          $colspan=$subject_count;
          if ($subject_count >0) {
              foreach ($query2->result() as $row2) {
                  $subjects[]=$row2->subcode;
              }
          }
          $td='';
          //echo 'sub:'.$subject_count;
              for ($i=0; $i<$subject_count; $i++) {
                  $td.='<td class="cell-51">'.$subjects[$i].'</td>';
              }
              $table = '<table>
                <thead>
                  <tr>
                   <td  class="cell-29" rowspan="2">S.No</td>
                   <td  class="cell-29" rowspan="2">Digital ID</td>
                   <td  class="cell-29" rowspan="2">Register No</td>
                   <td  class="cell-29" rowspan="2">Student Name</td>
                   <td  class="cell-29" rowspan="2">Email ID</td>
                   <td  class="cell-39" colspan="'.$colspan.'">FINAL INTERNAL MARKS</td>
                  </tr>
                  <tr>'.$td.'</tr>
                  </thead>';
              $table .= '<tbody>';
           $studcount=$query->num_rows();
           $no=1;

             foreach ($query->result() as $row) {
            // if(!isset($_SESSION))   {
                  // session_start();
            //  }
                 $table.='<tr>';
                 $table.='<td class="text-center">'.$sno++.'</td>';
                 $table.='<td  class="text-center">'.$row->digital_id.'</td>';
                 $table.='<td  class="text-center">'.$row->register_no.'</td>';
                 $table.='<td  class="text-left">'.$row->name.'</td>';
                 $table.='<td  class="text-left">'.$row->emailid.'</td>';
                 $cell='background-color:#e9eeff';
                     for ($i=0; $i<$subject_count; $i++) {
                         $subject=$this->GM->get_subject_info($subjects[$i]);
                         $subtype=strtolower($subject['subtype']);
                         $subcat=strtolower($subject['subcat']);
                        $error='';

                            $this->db->select("*");
                            $this->db->where(array('subject_code'=>$subjects[$i],'register_no'=>$row->register_no));
                            $query4=$this->db->get('student_course_registration');
                            if($query4->num_rows() ==1){

                              $this->db->select("*");
                              $this->db->where(array('subject_code'=>$subjects[$i],'cycle'=>$cycle,'register_no'=>$row->register_no,));
                              $query3=$this->db->get('final_internal_marks');
                              if($query3->num_rows()  ==1) {

                                   $row3 =$query3->row();
                                    $cat1 =$row3->cat1;
                                    $cat2 =$row3->cat2;
                                    $cat3 =$row3->cat3;
                                    $cat4 =$row3->cat4;
                                    $sat  =$row3->sat;
                                    $ass1 =$row3->ass1;
                                    $ass2 =$row3->ass2;
                                    is_numeric($row3->marks) ? $mark=round($row3->marks) :  $mark=NULL;
                                    if($subtype=='theory' || $subtype=='ncc'){
                                      if($cat1==NULL || $cat1=='') $error.='CAT 1'.', ';
                                      if($cat2==NULL || $cat2=='') $error.='CAT 2'.', ';
                                      if($ass1==NULL || $ass1=='') $error.='ASSMT 1'.', ';
                                      if($ass2==NULL || $ass2=='') $error.='ASSMT 2'.', ';

                                    }else   if ($subtype=='lit1' || $subtype=='lit2' || $subtype=='lit3' || $subtype=='lit4' || $subtype=='lit5' || $subtype=='lit6' || $subtype=='lit7' || $subtype=='lit8' || $subtype=='lit9' || $subtype=='lit10' || $subtype=='tcpc') {
                                         if($subcat=='tcpl50'){
                                            if($cat2==NULL || $cat2=='') $error.='CAT 2'.', ';
                                         }else{
                                            if($cat1==NULL || $cat1=='') $error.='CAT 1'.', ';
                                         }


                                      if($ass1==NULL || $ass1=='') $error.='ASSMT 1'.', ';
                                     if($cat3==NULL || $cat3=='') $error.='TCP Lab'.', ';

                                    }else{
                                      if($mark >=0){

                                      }else{
                                         $error.='LAB INT.'.', ';
                                      }
                                    }

                                 //  is_numeric($row3->attendance) ? $attendance=round($row3->attendance) :  $attendance=NULL;
                                     if($error==''){
                                           $table.='<td style="'.$cell.'">'.$mark.'</td>';
                                     }else{
                                         $table.='<td style="'.$cell.'">'.$mark.' - '.substr($error,0,-2).'</td>';
                                     }


                              }else{
                                if($subtype=='theory' || $subtype=='ncc'){
                                   $error='CAT 1,CAT 2, ASMNT 1,ASMNT 2';


                                }else   if ($subtype=='lit1' || $subtype=='lit2' || $subtype=='lit3' || $subtype=='lit4' || $subtype=='lit5' || $subtype=='lit6' || $subtype=='lit7' || $subtype=='lit8' || $subtype=='lit9' || $subtype=='lit10' || $subtype=='tcpc') {
                                     if($subcat=='tcpl50'){
                                         $error='CAT 2, ASMNT 1,TCP LAB';
                                     }else{
                                        $error='CAT 1, ASMNT 1,TCP LAB';
                                     }

                                }else{
                                   $error='LAB INT';
                                }

                                  $table.='<td style="'.$cell.'">'.$error.'</td>';

                              }



                            }else{
                                $table.='<td style="'.$cell.'">NA</td>';
                            }




                     }//subject iteration loop ends
                 $table.='</tr>';
                 $progress =round(($no/$studcount) * 100);
                 if($section==null || $section=='' || $section=='all'){
                     $data=array('program'=>$branch,'batch'=>$batch);
                 }else{
                       $data=array('program'=>$branch,'batch'=>$batch,'section'=>$section);
                 }
                // $this->db->set(array('progress'=>$progress,'msg'=>'Internal marks calculation is processing...'));
                // $this->db->where($data);
                // $this->db->update('progress_internal_marks');
                $no++;
              //  sleep(0);
              // session_write_close();
           }


      //  $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
        //$this->db->where($data);
      //  $this->db->update('progress_internal_marks');
        $table.='<tr colspan="9"></tr>';
        $table.='<tr colspan="9" class="cell-green">
        <td colspan="1"> Subject Code  </td>
        <td colspan="3"> Subject Name  </td>
        <td colspan="1"> Subject Type </td>
        <td colspan="1"> Subject Category </td>
        <td colspan="1"> Credits  </td>
        <td colspan="2"> Staff Name  </td>';
        $table.='</tr>';
    //echo $subject_count.'fdfdfsd';
              for ($i=0; $i<$subject_count; $i++) {
                  $sub_detail=  $this->GM->get_subject_info($subjects[$i]);
                  if($section==NULL || $section=='' || $section=='all'){
                    $rdata=array('a.cycle'=>$cycle,'a.subcode'=>$subjects[$i],'a.batch'=>$batch,'a.program'=>$branch,'a.sem'=>$sem);
                  }else{
                      $rdata=array('a.cycle'=>$cycle,'a.subcode'=>$subjects[$i],'a.batch'=>$batch,'a.section'=>$section,'a.program'=>$branch,'a.sem'=>$sem);

                  }
                  $this->db->select('a.subcode,a.staffid,b.staffname');
                  $this->db->from('sublink a');
                  $this->db->join('staff b', 'a.staffid=b.staffid');
                  $this->db->where($rdata);
                  $query8=$this->db->get();
                  if ($query8->num_rows() >0) {
                    foreach ($query8->result() as $row8) {
                      $table.='<tr>';
                      $table.='<td colspan="1">'.$subjects[$i].'</td>';
                      $table.='<td colspan="3" style="text-align:left">'.ucwords($sub_detail['subname']).'</td>';
                      $table.='<td colspan="1">'.ucwords($sub_detail['type']).'</td>';
                      $table.='<td colspan="1">'.$sub_detail['subcat'].'</td>';
                      $table.='<td colspan="1">'.$sub_detail['credit'].'</td>';
                      $table.='<td colspan="2" style="text-align:left">'.ucwords($row8->staffname).'</td>';
                      $table.='</tr>';
                    }
                  }
              }
            $table.= '</tbody><tr></tr>';
              $branchinfo=$this->GM->get_branch_info($branch);
              $session=date('F Y', strtotime($cycle));
              $table.='<tfoot>
               <tr>
               <button type="button" class="btn btn-success btn-block col-md-6" data-branch="'.$branchinfo['degree'].' '.$branchinfo['programname'].'"  data-session="'.$session.'" id="exportreport">Export To Excel</button>
               </tr>
              </tfoot>';
              $table.='</table>';

             return array('result'=>true,'table'=>$table);
          }else{
            return array('result'=>false,'table'=>'');
          }
  }
    public function print_dummy_numbers_old($date,$subcode,$cycle){
       ob_start();
      define('FPDF_FONTPATH',APPPATH .'plugins/font/');
              require(APPPATH .'plugins/fpdf.php');
              require(APPPATH .'plugins/mc_table.php');
              require(APPPATH .'plugins/rotate.php');
              require(APPPATH .'plugins/pdf_dummyno.php');
             $edate=date("d.m.Y",strtotime($date));
             $pdf = new PDF('P', 'mm','A4');
              $pdf->SetTitle('Dummynos - '. $edate);
             $pdf->SetMargins(6, 2, 6, 2);//(5, 2, 5, 2)
        //     $pdf->AliasNbPages();
             $new_page = TRUE;
             $_SESSION['dummyno']='';
             $_SESSION['pageno']='';
            $_SESSION['ncount']='';
      //foreach ($subcode as $sub) {
        // code...
               $this->db->select('register_no,dummyno,subject_code');
               $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'cycle'=>$cycle));
               $this->db->where_in('status',array(0,2));
               $this->db->where_in('subject_code',$subcode);
              //  $this->db->order_by('register_no');
                $query = $this->db->get('dummyno');
                 $tcount=$query->num_rows();
                 $_SESSION['tcount']=$tcount;
                      if($query->num_rows() >0) {
                          $i=13;
                          $j=8;
                          $p=0;
                          $k=0;
                        foreach($query->result() as $row)
                          {
                      //      $_SESSION['dummyno']='';
                            $k=$k+1;
                           $_SESSION['ncount']=$k;
                            if($pdf->GetY() >255)//255 is for 13 rows
                            {
                              $_SESSION['dummyno']=$row->dummyno;
                                $_SESSION['subject_code']=$row->subject_code;
                                $_SESSION['register_no']=$row->register_no;
                              if($tcount-$k==0){
                                $new_page=FALSE;
                              }else{
                                  $new_page=TRUE;
                              }
                               $_SESSION['new_page']=$new_page;
                            }
                           if($new_page)
                           {
                                 $i=13;
                                 $j=8;
                                 $p=0;
                                 $new_page  = FALSE;
                                 $pdf->SetMargins(6, 2, 6, 2);
                                 $pdf->AddPage();
                           }
                             if($_SESSION['dummyno'] != $row->dummyno){
                             $pdf->SetXY($i,$j-3);
                             $pdf->SetFont('Arial', 'B', 14);
                             $pdf->Cell(35, 6,$row->register_no, 0, 0,'C');
                              $pdf->SetXY($i,$j+2);
                             $pdf->SetFont('Arial', 'B', 12);
                             $pdf->Cell(35, 6,$row->subject_code.'-'.$row->dummyno, 0, 0,'C');
                             $pdf->SetXY($i+48, $j);
                             $pdf->SetFont('Arial', 'B', 23);
                             $pdf->Cell(35, 6,$row->dummyno, 0, 0,'C');
                             $pdf->SetXY($i+98, $j);
                             $pdf->SetFont('Arial', 'B', 23);
                             $pdf->Cell(35, 6,$row->dummyno, 0, 0,'C');
                             $pdf->SetXY($i+148, $j);
                             $pdf->SetFont('Arial', 'B', 23);
                             $pdf->Cell(35, 6,$row->dummyno, 0, 0,'C');
                             $p++;
                             $_SESSION['pageno']=$p;
      //                echo "ko -  ".$j."</br>";
                      $i=13;
                      $j=$j+21.2;
                   }
             }
         }
      //}
    ob_end_clean();
       $pdf->Output('Dummynos -'.' '.$edate.'.pdf','I');
        ob_end_flush();
    }

    public  function print_dummy_numbers($date,$subcode,$cycle){
     ob_start();
     define('FPDF_FONTPATH',APPPATH .'plugins/font/');
             require(APPPATH .'plugins/fpdf.php');
             require(APPPATH .'plugins/mc_table.php');
             require(APPPATH .'plugins/rotate.php');
             require(APPPATH .'plugins/pdf_dummyno.php');
             $edate=date("d.m.Y",strtotime($date));
             $pdf = new PDF('P', 'mm','A4');
             $pdf->SetTitle('Dummynos - '. $edate);
            //  $pdf->SetMargins(12, 20, 12, 20);
             $new_page = TRUE;
               $this->db->select('register_no,dummyno,subject_code');
               $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'cycle'=>$cycle));
               $this->db->where_in('status',array(0,2));
               $this->db->where_in('subject_code',$subcode);
                $query = $this->db->get('dummyno');
            //   print_r($this->db->last_query());
                      if($query->num_rows() >0) {
                          $i=13;
                          $j=20;
                          $n=1;
                        foreach($query->result() as $row)
                          {

                           if($new_page)
                           {
                                 $i=13;
                                 $j=20;
                                 $n=1;
                                 $new_page  = FALSE;
                                 $pdf->SetMargins(13, 20, 13, 20);
                                 $pdf->AddPage();
                           }
                            $a=13;
                           if( $n % 3 == 1 ){
                             $x=0;
                           }else if( $n % 3 == 2 ){
                             $x=67;
                           }else if( $n % 3 == 0 ){
                             $x=133;
                           }
                           if($n > 18){
                             $pdf->SetXY($i+$x,$j);
                             $pdf->Code128($i+$x,$j,$row->dummyno,50,12);

                             $pdf->SetFont('Times', '', 17);
                             $pdf->SetXY($i+$x,$j+$a);
                             $pdf->Cell(50, 6,$row->dummyno, 0, 0,'C');

                             $pdf->SetFont('Times', '', 17);
                             $pdf->SetXY($i+$x,$j+$a+6);
                             $pdf->Cell(50, 6,$row->register_no, 0, 0,'C');

                             // $pdf->SetFont('Times', '', 19);
                             // $pdf->SetXY($i+$x,$j+$a+10);
                             // $pdf->Cell(48, 6,$row->subject_code, 0, 0,'C');
                           }else{
                             $pdf->SetXY($i+$x,$j);
                             $pdf->Code128($i+$x,$j,$row->dummyno,50,12);

                             $pdf->SetFont('Times', '', 17);
                             $pdf->SetXY($i+$x,$j+$a);
                             $pdf->Cell(50, 6,$row->dummyno, 0, 0,'C');

                             $pdf->SetFont('Times', '', 17);
                             $pdf->SetXY($i+$x,$j+$a+6);
                             $pdf->Cell(50, 6,$row->register_no, 0, 0,'C');

                             $pdf->SetFont('Times', '', 17);
                             $pdf->SetXY($i+$x,$j+$a+12);
                             $pdf->Cell(48, 6,$row->subject_code, 0, 0,'C');
                           }
                             if($n % 3 == 0) {
                               $i=12;
                               $j=$pdf->GetY()+13;
                             }

                         $_SESSION['barid']=$n;
                         $_SESSION['subject_code_'.$n]=$row->subject_code;
                          $n=$n+1;
                        if($n>21){
                            $new_page=TRUE;
                          }

             }
         }
    ob_end_clean();
      $pdf->Output('Dummynos -'.' '.$edate.'.pdf','I');
       ob_end_flush();
    }

    public function get_dummy_subjects($cycle,$date){
      $this->db->select('distinct(a.subject_code),a.subject_name');
      $this->db->from('subject a');
      $this->db->join('dummyno b','a.subject_code=b.subject_code');
      $this->db->where(array('b.exam_date'=>date('Y-m-d',strtotime($date)),'b.cycle'=>$cycle));
      $query=$this->db->get();
    $option='<option>Select Subject</option>';
      if($query->num_rows() >0){
        foreach($query->result() as $row){
          $option.= "<option value='".$row->subject_code."'>".$row->subject_code." - ".$row->subject_name."</option>";
        }
        return $option;
      }
    }
    public function upload_dummy_numbers($dummyno,$register_no,$subcode,$sem,$regulation,$date,$session,$cycle,$status){
    $data=array('register_no'=>$register_no,'dummyno'=>$dummyno,'subject_code'=>$subcode,'semester'=>$sem,'regulation'=>$regulation,'exam_date'=>$date,'session'=>$session,'cycle'=>$cycle,'status'=>$status);
    $udata=array('dummyno'=>$dummyno,'semester'=>$sem,'regulation'=>$regulation,'exam_date'=>$date,'session'=>$session,'status'=>$status);
    $this->db->select("*");
    $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle));
    $query=$this->db->get('dummyno');
    if ($query->num_rows() >0) {
         $this->db->set($udata);
         $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle));
         $this->db->update('dummyno');
        return array('result'=>true,'status'=>2);
    } else {
        $this->db->insert('dummyno', $data);
        return array('result'=>true,'status'=>1);
    }
}
public function internal_marks_toserver($date,$cycle){
//session_start();
  $table='';
  //var_dump($subcode);
  $sno=1;
  $table = '<table>
    <thead>
      <tr>
        <td  class="cell-29">S.No</td>
       <td  class="cell-29">Dummyno</td>
       <td  class="cell-29">Internals</td>
       <td  class="cell-29">Bundleno</td>
       <td  class="cell-29">Registerno</td>
       <td  class="cell-29">Subjectcode</td>
       <td  class="cell-29">Semester</td>
       <td  class="cell-29">Regulation</td>
       <td  class="cell-29">Status</td>
        <td  class="cell-29">Date</td>
      </tr>
      </thead>';
  $table .= '<tbody>';
//  foreach ($subcode as $sub) {
$this->db->select('distinct(b.subject_code) as subcode');
$this->db->from('subject a');
$this->db->join('exam_timetable b','a.subject_code=b.subject_code');
$this->db->where(array('b.cycle'=>$cycle,'b.exam_date'=>date('Y-m-d',strtotime($date))));
//$this->db->where('b.subject_code not like "PB%"');
$sql= $this->db->get();
$noofp=$sql->num_rows();
if($sql->num_rows() >0){
   $j=0;
 foreach ($sql->result() as $row1) {
   $subject_code =$row1->subcode;
   $dummynumbers=array();
   $details=array();
   $absent=array();
   $SA=array();
//   $is_regular=array();
   $this->db->select('a.register_no,b.registration_id');
   $this->db->from('student a');
   $this->db->join('student_course_registration b','a.register_no=b.register_no');
   $this->db->join('mapping c','b.registration_id=c.registration_id');
   $this->db->where(array('a.status'=>'active','b.subject_code'=>$subject_code,'c.exam_registration_date'=>$cycle));
   $this->db->order_by('a.register_no');
   $query1=$this->db->get();
   //echo $this->db->last_query();
   $studcount=$query1->num_rows();
   $i=1;
   $phd=1;
   if($query1->num_rows() >0){
     foreach ($query1->result() as $row1) {
           $ra=0;
          $register_no =$row1->register_no;
          $registration_id=$row1->registration_id;
        //  echo $register_no.' '.$subject_code.'</br>';
         $stud=$this->GM->get_student_info($register_no);
       $this->db->select('dummyno,semester,regulation,status');
        $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'cycle'=>$cycle,'subject_code'=> $subject_code,'register_no'=>$register_no));
        //  $this->db->where_in('status',array(0,2));
        $query2=$this->db->get('dummyno');
        if($query2->num_rows() >0){

             $row2=$query2->row();
              $dummyno=$row2->dummyno;
                $data=array('subject_code'=> $subject_code,'cycle'=>$cycle,'register_no'=>$register_no);
                $this->db->select('*');
                $this->db->where($data);
                $query3 = $this->db->get('final_internal_marks');
               if($query3->num_rows() >0) {
                    $row3=$query3->row();
                    $internal=round($row3->marks);
                    $ra=1;
                }else{
                  $this->db->select('internals');
                  $this->db->where('registration_id',$registration_id);
				   $this->db->where('internals is NOT NULL');
                  $query3=$this->db->get('mapping');
                  if($query3->num_rows() >0){
                    $introw=$query3->row();
                    $internal=$introw->internals;
                    $ra=2;
                  }
                }
                if($ra){
                //  if($row2->status==0 || $row2->status==2){
                  //  $is_regular[]=$register_no;
                //  }

                 $dummynumbers[]=$dummyno;
                 $details[$dummyno]['register_no']=$register_no;
                 $details[$dummyno]['internal']=$internal;
                 $details[$dummyno]['semester']=$row2->semester;
                 $details[$dummyno]['regulation']=$row2->regulation;
                 $details[$dummyno]['status']=$row2->status;
                 $details[$dummyno]['is_arrear']=$ra;
                }
                   $query3->free_result();
                 $query2->free_result();
          }else{
			  continue;
          /*  if($stud['program'] ==1111 || $stud['program'] == 2222){
              $this->db->select('internals');
              $this->db->where('registration_id',$registration_id);
              $int=$this->db->get('mapping');
              if($int->num_rows() >0){
                $introw=$int->row();
                $internal=$introw->internals;
              }
              if($internal >=0){
                $dummynumbers[]=$phd;
                $details[$phd]['register_no']=$register_no;
                $details[$phd]['internal']=$internal;
                $details[$phd]['semester']='';
                $details[$phd]['regulation']='';
                $details[$phd]['status']=1;
                $details[$phd]['is_arrear']=2;
                $phd++;
                $i++;

              }

            }*/
         }


        }

       $j++;
  }else{
	  continue;
  }
    $query1->free_result();

//var_dump($details);
              sort($dummynumbers);
              $n=0;
              $packetno=0;
             if(count($dummynumbers) >0){
               foreach ($dummynumbers as $val) {
                 if($details[$val]['status']==0) $status='Present';
                 if($details[$val]['status']==1) $status='Absent';
                 if($details[$val]['status']==2) $status='Malpractice';
                 if($details[$val]['status']==3) $status='SA';
                  if($details[$val]['status']==0 || $details[$val]['status']==2 ){
                    if($n % 25 ==0){
                      $packetno=$packetno+1;
                    }
                    if($details[$val]['is_arrear']==1){
                      $table.='<tr>';
                       $table.='<td  class="text-center">'.$sno++.'</td>';
                      $table.='<td  class="text-center">'.$val.'</td>';
                      $table.='<td  class="text-center">'.$details[$val]['internal'].'</td>';
                      $table.='<td  class="text-left">'.$packetno.'</td>';
                      $table.='<td  class="text-left">'.$details[$val]['register_no'].'</td>';
                      $table.='<td  class="text-left">'.$subject_code.'</td>';
                      $table.='<td  class="text-left">'.$details[$val]['semester'].'</td>';
                      $table.='<td  class="text-left">'.$details[$val]['regulation'].'</td>';
                      $table.='<td  class="text-left">'.$status.'</td>';
                      $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                      $table.='</tr>';
                    }else if( $details[$val]['is_arrear']==2){
                      $table.='<tr class="cell-yellow">';
                      $table.='<td  class="text-center">'.$sno++.'</td>';
                     $table.='<td  class="text-center">'.$val.'</td>';
                     $table.='<td  class="text-center">'.$details[$val]['internal'].'</td>';
                     $table.='<td  class="text-left">'.$packetno.'</td>';
                     $table.='<td  class="text-left">'.$details[$val]['register_no'].'</td>';
                     $table.='<td  class="text-left">'.$subject_code.'</td>';
                     $table.='<td  class="text-left">'.$details[$val]['semester'].'</td>';
                     $table.='<td  class="text-left">'.$details[$val]['regulation'].'</td>';
                     $table.='<td  class="text-left">'.$status.'</td>';
                       $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                      $table.='</tr>';
                    }
                    $n++;
                  }else if($details[$val]['status']==1){
                    $absent[]=$val;
                  }else if($details[$val]['status']==3){
                     $SA[]=$val;
                  }
               }
             }else{
               return array('result'=>false,'msg'=>'Internal Marks or Dummy No not found for the Subject Code '.$subject_code,'table'=>'');
               exit();
             }
                 $abstudcount=count($absent);
                 if($abstudcount >0){
                   foreach ($absent as $val) {
                     if($details[$val]['is_arrear']==0){
                       $table.='<tr class="cell-light-blue">';
                        $table.='<td  class="text-center">'.$sno++.'</td>';
                       $table.='<td  class="text-center">'.$val.'</td>';
                       $table.='<td  class="text-center">'.$details[$val]['internal'].'</td>';
                       $table.='<td  class="text-left"></td>';
                       $table.='<td  class="text-left">'.$details[$val]['register_no'].'</td>';
                       $table.='<td  class="text-left">'.$subject_code.'</td>';
                       $table.='<td  class="text-left">'.$details[$val]['semester'].'</td>';
                       $table.='<td  class="text-left">'.$details[$val]['regulation'].'</td>';
                       $table.='<td  class="text-left">Absent</td>';
                       $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                       $table.='</tr>';
                     }else{
                       $table.='<tr class="cell-tomato">';
                       $table.='<td  class="text-center">'.$sno++.'</td>';
                      $table.='<td  class="text-center">'.$val.'</td>';
                      $table.='<td  class="text-center">'.$details[$val]['internal'].'</td>';
                      $table.='<td  class="text-left"></td>';
                      $table.='<td  class="text-left">'.$details[$val]['register_no'].'</td>';
                      $table.='<td  class="text-left">'.$subject_code.'</td>';
                      $table.='<td  class="text-left">'.$details[$val]['semester'].'</td>';
                      $table.='<td  class="text-left">'.$details[$val]['regulation'].'</td>';
                      $table.='<td  class="text-left">Absent</td>';
                      $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                       $table.='</tr>';
                     }
                   }
                 }
                 $sastudcount=count($SA);
                 if($sastudcount){
                   foreach ($SA as $val) {
                     if($details[$val]['is_arrear']==0){
                       $table.='<tr class="cell-info">';
                        $table.='<td  class="text-center">'.$sno++.'</td>';
                       $table.='<td  class="text-center">'.$val.'</td>';
                       $table.='<td  class="text-center">'.$details[$val]['internal'].'</td>';
                       $table.='<td  class="text-left"></td>';
                       $table.='<td  class="text-left">'.$details[$val]['register_no'].'</td>';
                       $table.='<td  class="text-left">'.$subject_code.'</td>';
                       $table.='<td  class="text-left">'.$details[$val]['semester'].'</td>';
                       $table.='<td  class="text-left">'.$details[$val]['regulation'].'</td>';
                       $table.='<td  class="text-left">SA</td>';
                      $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                       $table.='</tr>';
                     }else{
                       $table.='<tr class="cell-49">';
                       $table.='<td  class="text-center">'.$sno++.'</td>';
                      $table.='<td  class="text-center">'.$val.'</td>';
                      $table.='<td  class="text-center">'.$details[$val]['internal'].'</td>';
                      $table.='<td  class="text-left"></td>';
                      $table.='<td  class="text-left">'.$details[$val]['register_no'].'</td>';
                      $table.='<td  class="text-left">'.$subject_code.'</td>';
                      $table.='<td  class="text-left">'.$details[$val]['semester'].'</td>';
                      $table.='<td  class="text-left">'.$details[$val]['regulation'].'</td>';
                      $table.='<td  class="text-left">SA</td>';
                      $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                       $table.='</tr>';
                     }
                   }
                 }

}
$table.='<tfoot>
 <tr>
 <button type="button" class="btn btn-success btn-block col-md-6"   data-session="'.date("d-m-Y",strtotime($date)).'" id="exportreport">Export To Excel</button>
 </tr>
</tfoot>';
 $table .= '</tbody></table>';

return array('result'=>true,'msg'=>'Data Found!','table'=>$table);
exit();
}else{
 $table .= '</tbody></table>';
return array('result'=>false,'msg'=>'No exam found on this date!','table'=>'');
exit();
}
//session_write_close();
}
/*public function evaluator_for_trs($date,$cycle){
//session_start();
  $table='';
  if(strtolower(date("M", strtotime($cycle)))=='may') $month='May';
  if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November';
  $year  = date("Y", strtotime($cycle));
  $session  = $month.' '.$year;
  $sno=1;
  $table = '<table>
    <thead>
      <tr>
        <td  class="cell-29">S.No</td>
       <td  class="cell-29">Regulation</td>
       <td  class="cell-29">Semester</td>
       <td  class="cell-29">Exam Date</td>
       <td  class="cell-29">Subject Code</td>
        <td  class="cell-29">Subject Name</td>
       <td  class="cell-29">Faculty ID</td>
       <td  class="cell-29">Faculty Name</td>
       <td  class="cell-29">Faculty Email ID</td>
       <td  class="cell-29">No.of Scripts</td>
       <td  class="cell-29">Scripts Splitup</td>
        <td  class="cell-29">Total Scripts</td>
        <td  class="cell-29">Cycle</td>
         <td  class="cell-29">Chairman ID</td>
        <td  class="cell-29">Chairman</td>
      </tr>
      </thead>';
  $table .= '<tbody>';

$this->db->select('distinct(b.subject_code) as subcode');
$this->db->from('subject a');
$this->db->join('exam_timetable b','a.subject_code=b.subject_code');
$this->db->where(array('b.cycle'=>$cycle,'b.exam_date'=>date('Y-m-d',strtotime($date))));
$sql= $this->db->get();

if($sql->num_rows() >0){
   $sno=1;
 foreach ($sql->result() as $row1) {
   $subject_code =$row1->subcode;
   $subject=$this->GM->get_subject_info($subject_code);

   $where=array('b.subject_code'=>$subject_code,'b.registration_date <'=>$cycle,'c.exam_registration_date'=>$cycle);
   $this->db->select('distinct(a.register_no) as regno');
   $this->db->from('student a');
   $this->db->join('student_course_registration b','a.register_no=b.register_no');
   $this->db->join('mapping c','b.registration_id=c.registration_id');
   $this->db->join('dummyno d','a.register_no=d.register_no and d.subject_code=b.subject_code');
   $this->db->where($where);
   $this->db->where(array('d.subject_code'=>$subject_code,'d.cycle'=>$cycle,'d.exam_date'=>date('Y-m-d',strtotime($date))));
   $this->db->where_in('d.status',array(0,2));
   $sql1=$this->db->get();
   //echo $this->db->last_query().'</br>';
   $arrear_count=$sql1->num_rows();

   $this->db->select('*');
   $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle,'exam_date'=>date('Y-m-d',strtotime($date))));
   $this->db->where_in('status',array(0,2));
   $this->db->order_by('dummyno');
   $query1 = $this->db->get('dummyno');
   $studcount=$query1->num_rows();
   $remain=0;
   $total=0;
   if($query1->num_rows() >0){
     $this->db->select('distinct(staffid)');
     $this->db->from('sublink');
     $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle));
     $this->db->order_by('staffid');
     $sql2= $this->db->get();
     $staffcount=$sql2->num_rows();
     if($sql2->num_rows() >0){

       if($arrear_count >0 && $staffcount >0){
         $ra_avg=ceil($arrear_count/$staffcount);
       }else{
          $ra_avg=0;
       }

       $this->db->select('*');
       $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
       $query2 = $this->db->get('chairman_valuation');
       if($query2->num_rows() >0){
         $chairman=$query2->row()->staff_name;
          $chairman_id=$query2->row()->staff_id;
       }else{
         $chairman='';
       }
        $n=1;
       foreach ($sql2->result() as $row2) {
         $staffid =$row2->staffid;
          $staff=$this->GM->get_staff_info($staffid);
             $script_count=0;
             $regular_count=0;
            $this->db->select('*');
            $this->db->from('sublink');
            $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle,'staffid'=>$staffid));
            $this->db->order_by('program');
            $sql3= $this->db->get();

               foreach ($sql3->result() as $row3 ) {
                 $program  =$row3->program;
                 $batch    =$row3->batch;
                 $section  =$row3->section;
                 $sem      =$row3->sem;
                 $subtype  =$row3->subtype;
                $regulation=$row3->regulation;
                 if($sem==1 && $program==1000){
                      if($subtype==1){
                        $where=array('b.staffid'=>$staffid,'a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);

                      }else{
                        $where=array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);

                      }
                 }else{
                   if($section =='' || $section ==null){
                     if($subtype==1){
                       $where=array('b.staffid'=>$staffid,'a.program'=>$program,'a.year_of_joining'=>$batch,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);

                     }else{
                       $where=array('a.program'=>$program,'a.year_of_joining'=>$batch,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);

                     }

                   }else{
                     if($subtype==1){
                       $where=array('b.staffid'=>$staffid,'a.program'=>$program,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);

                     }else{
                       $where=array('a.program'=>$program,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);

                     }


                   }
                 }
                 $this->db->select('distinct(a.register_no) as regno');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b','a.register_no=b.register_no');
                 $this->db->join('mapping c','b.registration_id=c.registration_id');
                 $this->db->join('dummyno d','a.register_no=d.register_no and d.subject_code=b.subject_code');
                 $this->db->where($where);
                 $this->db->where(array('d.subject_code'=>$subject_code,'d.cycle'=>$cycle,'d.exam_date'=>date('Y-m-d',strtotime($date))));
                 $this->db->where_in('d.status',array(0,2));
                 $sql4=$this->db->get();

                 $script_count=$script_count+$sql4->num_rows();
                 $regular_count=$script_count;

               }

               if($staffcount >1){
                 if( $arrear_count > $total && $ra_avg > 0){
                    $scripts=$script_count+$ra_avg;

                 }else{
                     $scripts=$script_count+$remain;
                 }
               }else{
                 $scripts=$script_count+$ra_avg;
               }


       if($scripts >0 && ($regular_count >0 || $ra_avg >0))
       {
        $table.='<tr>';
        $table.='<td  class="text-center">'.$sno++.'</td>';
        $table.='<td  class="text-center">'.$regulation.'</td>';
        $table.='<td  class="text-center">'.$sem.'</td>';
        $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
        $table.='<td  class="text-center">'.$subject_code.'</td>';
        $table.='<td  class="text-left">'.$subject['subname'].'</td>';
        $table.='<td  class="text-center">'. $staffid.'</td>';
        $table.='<td  class="text-left">'. $staff['staffname'].'</td>';
        $table.='<td  class="text-left">'. $staff['email'].'</td>';
        $table.='<td  class="text-center">'.$scripts.'</td>';
        $table.='<td  class="text-center">'.'Regular - '.$regular_count.', Arrear - '.$ra_avg.'</td>';
        $table.='<td  class="text-center">'.$studcount.'</td>';
        $table.='<td  class="text-left">'.$session.'</td>';
        $table.='<td  class="text-left">'.$chairman_id.'</td>';
        $table.='<td  class="text-left">'.$chairman.'</td>';
        $table.='</tr>';
      }
           $total=$total+$ra_avg;
        if($total <= $arrear_count){
            $remain= $arrear_count - $total;
            $c=$total+$ra_avg;
            if($c >= $arrear_count){
              $ra_avg=$remain;
            }
        }else{
          $remain=0;
          $ra_avg=0;
        }


         $n++;

       }
     }else{

         $this->db->select('max(semester) as sem');
         $this->db->where(array('subject_code'=>$subject_code));
         $sql3= $this->db->get('student_course_registration');
         $sem=$sql3->row()->sem;
          if($sql3->num_rows() >0){
             $sem=$sql3->row()->sem;
          }else{
            $sem='';
          }
       $this->db->select('max(cycle) as cycle');
       $this->db->from('sublink');
       $this->db->where(array('cycle < '=>$cycle));
       $mcycle= $this->db->get();
        if($mcycle->num_rows() >0){
           $year=$mcycle->row()->cycle;
        }

		//echo $subject_code.' '.$this->db->last_query().'</br>';
       $this->db->select('distinct(staffid)');
       $this->db->from('sublink');
       $this->db->where(array('subcode'=>$subject_code,'cycle'=>$year));
       $this->db->order_by('staffid');
       $sql2= $this->db->get();
       $staffcount=$sql2->num_rows();

       if($sql2->num_rows() >0){

         if($arrear_count >0 && $staffcount >0){
           $ra_avg=ceil($arrear_count/$staffcount);
         }else{
            $ra_avg=0;
         }

          $n=1;
         foreach ($sql2->result() as $row2) {
           $staffid =$row2->staffid;
            $staff=$this->GM->get_staff_info($staffid);
             $script_count=0;
                 if($staffcount >1){
                   if( $arrear_count > $total && $ra_avg > 0){
                      $scripts=$script_count+$ra_avg;

                   }else{
                       $scripts=$script_count+$remain;
                   }
                 }else{
                   $scripts=$script_count+$ra_avg;
                 }

                 if($scripts >0 && $ra_avg >0)
                 {
          $table.='<tr>';
          $table.='<td  class="text-center">'.$sno++.'</td>';
          $table.='<td  class="text-center">'.$regulation.'</td>';
          $table.='<td  class="text-center">'.$sem.'</td>';
          $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
          $table.='<td  class="text-center">'.$subject_code.'</td>';
          $table.='<td  class="text-left">'.$subject['subname'].'</td>';
          $table.='<td  class="text-center">'. $staffid.'</td>';
          $table.='<td  class="text-left">'. $staff['staffname'].'</td>';
          $table.='<td  class="text-left">'. $staff['email'].'</td>';
          $table.='<td  class="text-center">'.$scripts.'</td>';
          $table.='<td  class="text-center">'.'Arrear - '.$ra_avg.'</td>';
          $table.='<td  class="text-center">'.$studcount.'</td>';
          $table.='<td  class="text-left">'.$session.'</td>';
          $table.='<td  class="text-left"></td>';
          $table.='<td  class="text-left"></td>';
          $table.='</tr>';
        }
             $total=$total+$ra_avg;
          if($total <= $arrear_count){
              $remain= $arrear_count - $total;
              $c=$total+$ra_avg;
              if($c >= $arrear_count){
                $ra_avg=$remain;
              }
          }else{
            $remain=0;
            $ra_avg=0;
          }


           $n++;

         }

      }

    }

     //   $this->db->select('max(semester) as sem');
     //   $this->db->where(array('subject_code'=>$subject_code));
     //   $sql3= $this->db->get('student_course_registration');
     //   $sem=$sql3->row()->sem;
     //    if($sql3->num_rows() >0){
     //       $sem=$sql3->row()->sem;
     //    }else{
     //      $sem='';
     //    }
     //
     //   $this->db->select('staffid,internal');
     //   $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
     //   $sql4= $this->db->get('qpdetails');
     //  // print_r($this->db->last_query());
     //   if($sql4->num_rows() >0){
     //     $srow=$sql4->row();
     //      $sname= $srow->internal;
     //      $sid= $srow->staffid;
     //   }else{
     //     $sname='';
     //     $sid='';
     //   }
     //  $table.='<tr style="background-color: antiquewhite !important">';
     //  $table.='<td  class="text-center">'.$sno++.'</td>';
     //  $table.='<td  class="text-center">'.$subject['regulation'].'</td>';
     //  $table.='<td  class="text-center">'.$sem.'</td>';
     //  $table.='<td  class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
     //  $table.='<td  class="text-center">'.$subject_code.'</td>';
     //  $table.='<td  class="text-left">'.$subject['subname'].'</td>';
     //  $table.='<td  class="text-left">'.$sid.'</td>';
     //  $table.='<td  class="text-left">'.$sname.'</td>';
     //  $table.='<td  class="text-left"></td>';
     //  $table.='<td  class="text-center">'.$studcount.'</td>';
     //  $table.='<td  class="text-center"> Arrear - '.$arrear_count.'</td>';
     //  $table.='<td  class="text-center">'.$studcount.'</td>';
     //  $table.='<td  class="text-left">'.$session.'</td>';
     //  $table.='<td  class="text-left"></td>';
     //  $table.='<td  class="text-left"></td>';
     //  $table.='</tr>';
     // }
  }

}

$table.='<tfoot>
 <tr><td colspan="11"></td>
 <td colspan="2">
 <button type="button" class="btn btn-success btn-block"   data-session="'.date("d-m-Y",strtotime($date)).'" id="exportreporttrs">Export To Excel</button>
 </td>
 </tr></tfoot>';
 $table .= '</tbody></table>';
return array('result'=>true,'msg'=>'Data Found!','table'=>$table);
}else{
 $table .= '</tbody></table>';
return array('result'=>false,'msg'=>'No exam found on this date!','table'=>'');
}
}*/
/*public function evaluator_for_trs($date,$cycle){
    //session_start();
    $table = '';
    $regulation = ''; // Initialize regulation variable
    
    if(strtolower(date("M", strtotime($cycle))) == 'may') $month = 'May';
    if(strtolower(date("M", strtotime($cycle))) == 'nov') $month = 'November';
    $year  = date("Y", strtotime($cycle));
    $session  = $month.' '.$year;
    $sno = 1;
    
    $table = '<table>
        <thead>
            <tr>
                <td class="cell-29">S.No</td>
                <td class="cell-29">Regulation</td>
                <td class="cell-29">Semester</td>
                <td class="cell-29">Exam Date</td>
                <td class="cell-29">Subject Code</td>
                <td class="cell-29">Subject Name</td>
                <td class="cell-29">Faculty ID</td>
                <td class="cell-29">Faculty Name</td>
                <td class="cell-29">Faculty Email ID</td>
                <td class="cell-29">No.of Scripts</td>
                <td class="cell-29">Scripts Splitup</td>
                <td class="cell-29">Total Scripts</td>
                <td class="cell-29">Cycle</td>
                <td class="cell-29">Chairman ID</td>
                <td class="cell-29">Chairman</td>
            </tr>
        </thead>';
    $table .= '<tbody>';

    $this->db->select('distinct(b.subject_code) as subcode');
    $this->db->from('subject a');
    $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
    $this->db->where(array('b.cycle'=>$cycle,'b.exam_date'=>date('Y-m-d',strtotime($date))));
    $sql = $this->db->get();

    if($sql->num_rows() > 0){
        $sno = 1;
        foreach ($sql->result() as $row1) {
            $subject_code = $row1->subcode;
            $subject = $this->GM->get_subject_info($subject_code);

            // Get regulation from subject or other source first
            $regulation = $this->get_regulation_from_subject($subject_code); // You may need to implement this
            
            $where = array('b.subject_code'=>$subject_code,'b.registration_date <'=>$cycle,'c.exam_registration_date'=>$cycle);
            $this->db->select('distinct(a.register_no) as regno');
            $this->db->from('student a');
            $this->db->join('student_course_registration b','a.register_no=b.register_no');
            $this->db->join('mapping c','b.registration_id=c.registration_id');
            $this->db->join('dummyno d','a.register_no=d.register_no and d.subject_code=b.subject_code');
            $this->db->where($where);
            $this->db->where(array('d.subject_code'=>$subject_code,'d.cycle'=>$cycle,'d.exam_date'=>date('Y-m-d',strtotime($date))));
            $this->db->where_in('d.status',array(0,2));
            $sql1 = $this->db->get();
            $arrear_count = $sql1->num_rows();

            $this->db->select('*');
            $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle,'exam_date'=>date('Y-m-d',strtotime($date))));
            $this->db->where_in('status',array(0,2));
            $this->db->order_by('dummyno');
            $query1 = $this->db->get('dummyno');
            $studcount = $query1->num_rows();
            $remain = 0;
            $total = 0;
            
            if($query1->num_rows() > 0){
                $this->db->select('distinct(staffid)');
                $this->db->from('sublink');
                $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle));
                $this->db->order_by('staffid');
                $sql2 = $this->db->get();
                $staffcount = $sql2->num_rows();
                
                if($sql2->num_rows() > 0){
                    if($arrear_count > 0 && $staffcount > 0){
                        $ra_avg = ceil($arrear_count/$staffcount);
                    } else {
                        $ra_avg = 0;
                    }

                    $this->db->select('*');
                    $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                    $query2 = $this->db->get('chairman_valuation');
                    if($query2->num_rows() > 0){
                        $chairman = $query2->row()->staff_name;
                        $chairman_id = $query2->row()->staff_id;
                    } else {
                        $chairman = '';
                        $chairman_id = '';
                    }
                    
                    $n = 1;
                    foreach ($sql2->result() as $row2) {
                        $staffid = $row2->staffid;
                        $staff = $this->GM->get_staff_info($staffid);
                        $script_count = 0;
                        $regular_count = 0;
                        
                        $this->db->select('*');
                        $this->db->from('sublink');
                        $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle,'staffid'=>$staffid));
                        $this->db->order_by('program');
                        $sql3 = $this->db->get();

                        foreach ($sql3->result() as $row3) {
                            $program = $row3->program;
                            $batch = $row3->batch;
                            $section = $row3->section;
                            $sem = $row3->sem;
                            $subtype = $row3->subtype;
                            $regulation = $row3->regulation; // Regulation defined here
                            
                            if($sem == 1 && $program == 1000){
                                if($subtype == 1){
                                    $where = array('b.staffid'=>$staffid,'a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                } else {
                                    $where = array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                }
                            } else {
                                if($section == '' || $section == null){
                                    if($subtype == 1){
                                        $where = array('b.staffid'=>$staffid,'a.program'=>$program,'a.year_of_joining'=>$batch,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    } else {
                                        $where = array('a.program'=>$program,'a.year_of_joining'=>$batch,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    }
                                } else {
                                    if($subtype == 1){
                                        $where = array('b.staffid'=>$staffid,'a.program'=>$program,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    } else {
                                        $where = array('a.program'=>$program,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    }
                                }
                            }
                            
                            $this->db->select('distinct(a.register_no) as regno');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration b','a.register_no=b.register_no');
                            $this->db->join('mapping c','b.registration_id=c.registration_id');
                            $this->db->join('dummyno d','a.register_no=d.register_no and d.subject_code=b.subject_code');
                            $this->db->where($where);
                            $this->db->where(array('d.subject_code'=>$subject_code,'d.cycle'=>$cycle,'d.exam_date'=>date('Y-m-d',strtotime($date))));
                            $this->db->where_in('d.status',array(0,2));
                            $sql4 = $this->db->get();

                            $script_count = $script_count + $sql4->num_rows();
                            $regular_count = $script_count;
                        }

                        if($staffcount > 1){
                            if($arrear_count > $total && $ra_avg > 0){
                                $scripts = $script_count + $ra_avg;
                            } else {
                                $scripts = $script_count + $remain;
                            }
                        } else {
                            $scripts = $script_count + $ra_avg;
                        }

                        if($scripts > 0 && ($regular_count > 0 || $ra_avg > 0)){
                            $table .= '<tr>';
                            $table .= '<td class="text-center">'.$sno++.'</td>';
                            $table .= '<td class="text-center">'.$regulation.'</td>';
                            $table .= '<td class="text-center">'.$sem.'</td>';
                            $table .= '<td class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                            $table .= '<td class="text-center">'.$subject_code.'</td>';
                            $table .= '<td class="text-left">'.$subject['subname'].'</td>';
                            $table .= '<td class="text-center">'.$staffid.'</td>';
                            $table .= '<td class="text-left">'.$staff['staffname'].'</td>';
                            $table .= '<td class="text-left">'.$staff['email'].'</td>';
                            $table .= '<td class="text-center">'.$scripts.'</td>';
                            $table .= '<td class="text-center">Regular - '.$regular_count.', Arrear - '.$ra_avg.'</td>';
                            $table .= '<td class="text-center">'.$studcount.'</td>';
                            $table .= '<td class="text-left">'.$session.'</td>';
                            $table .= '<td class="text-left">'.$chairman_id.'</td>';
                            $table .= '<td class="text-left">'.$chairman.'</td>';
                            $table .= '</tr>';
                        }
                        
                        $total = $total + $ra_avg;
                        if($total <= $arrear_count){
                            $remain = $arrear_count - $total;
                            $c = $total + $ra_avg;
                            if($c >= $arrear_count){
                                $ra_avg = $remain;
                            }
                        } else {
                            $remain = 0;
                            $ra_avg = 0;
                        }
                        $n++;
                    }
                } else {
                    // FIX: Get regulation from previous sublink records
                    $this->db->select('max(semester) as sem');
                    $this->db->where(array('subject_code'=>$subject_code));
                    $sql3 = $this->db->get('student_course_registration');
                    if($sql3->num_rows() > 0){
                        $sem = $sql3->row()->sem;
                    } else {
                        $sem = '';
                    }
                    
                    $this->db->select('max(cycle) as cycle');
                    $this->db->from('sublink');
                    $this->db->where(array('cycle < '=>$cycle));
                    $mcycle = $this->db->get();
                    if($mcycle->num_rows() > 0){
                        $year = $mcycle->row()->cycle;
                    }

                    $this->db->select('distinct(staffid), regulation'); // ADDED regulation here
                    $this->db->from('sublink');
                    $this->db->where(array('subcode'=>$subject_code,'cycle'=>$year));
                    $this->db->order_by('staffid');
                    $sql2 = $this->db->get();
                    
                    if($sql2->num_rows() == 0){
                        $this->db->select('distinct(staffid), regulation'); // ADDED regulation here
                        $this->db->from('sublink');
                        $this->db->where(array('subcode'=>$subject_code,'cycle <'=>$year));
                        $this->db->order_by('staffid');
                        $sql2 = $this->db->get();
                    }
                    
                    $staffcount = $sql2->num_rows();
                    if($sql2->num_rows() > 0){
                        if($arrear_count > 0 && $staffcount > 0){
                            $ra_avg = ceil($arrear_count/$staffcount);
                        } else {
                            $ra_avg = 0;
                        }

                        $n = 1;
                        foreach ($sql2->result() as $row2) {
                            $staffid = $row2->staffid;
                            $regulation = $row2->regulation; // GET regulation from the result
                            $staff = $this->GM->get_staff_info($staffid);
                            $script_count = 0;
                            
                            if($staffcount > 1){
                                if($arrear_count > $total && $ra_avg > 0){
                                    $scripts = $script_count + $ra_avg;
                                } else {
                                    $scripts = $script_count + $remain;
                                }
                            } else {
                                $scripts = $script_count + $ra_avg;
                            }

                            if($scripts > 0 && $ra_avg > 0){
                                $table .= '<tr>';
                                $table .= '<td class="text-center">'.$sno++.'</td>';
                                $table .= '<td class="text-center">'.$regulation.'</td>'; // Now regulation is properly set
                                $table .= '<td class="text-center">'.$sem.'</td>';
                                $table .= '<td class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                                $table .= '<td class="text-center">'.$subject_code.'</td>';
                                $table .= '<td class="text-left">'.$subject['subname'].'</td>';
                                $table .= '<td class="text-center">'.$staffid.'</td>';
                                $table .= '<td class="text-left">'.$staff['staffname'].'</td>';
                                $table .= '<td class="text-left">'.$staff['email'].'</td>';
                                $table .= '<td class="text-center">'.$scripts.'</td>';
                                $table .= '<td class="text-center">Arrear - '.$ra_avg.'</td>';
                                $table .= '<td class="text-center">'.$studcount.'</td>';
                                $table .= '<td class="text-left">'.$session.'</td>';
                                $table .= '<td class="text-left"></td>';
                                $table .= '<td class="text-left"></td>';
                                $table .= '</tr>';
                            }
                            
                            $total = $total + $ra_avg;
                            if($total <= $arrear_count){
                                $remain = $arrear_count - $total;
                                $c = $total + $ra_avg;
                                if($c >= $arrear_count){
                                    $ra_avg = $remain;
                                }
                            } else {
                                $remain = 0;
                                $ra_avg = 0;
                            }
                            $n++;
                        }
                    }
                }
            }
        }

        $table .= '<tfoot>
            <tr><td colspan="11"></td>
            <td colspan="2">
            <button type="button" class="btn btn-success btn-block" data-session="'.date("d-m-Y",strtotime($date)).'" id="exportreporttrs">Export To Excel</button>
            </td>
            </tr></tfoot>';
        $table .= '</tbody></table>';
        
        return array('result'=>true,'msg'=>'Data Found!','table'=>$table);
    } else {
        $table .= '</tbody></table>';
        return array('result'=>false,'msg'=>'No exam found on this date!','table'=>'');
    }
}*/
public function evaluator_for_trs($date,$cycle){
    //session_start();
    $table = '';
    $regulation = ''; // Initialize regulation variable
    
    if(strtolower(date("M", strtotime($cycle))) == 'may') $month = 'May';
    if(strtolower(date("M", strtotime($cycle))) == 'nov') $month = 'November';
    $year  = date("Y", strtotime($cycle));
    $session  = $month.' '.$year;
    $sno = 1;
    
    $table = '<table>
        <thead>
            <tr>
                <td class="cell-29">S.No</td>
                <td class="cell-29">Regulation</td>
                <td class="cell-29">Semester</td>
                <td class="cell-29">Exam Date</td>
                <td class="cell-29">Subject Code</td>
                <td class="cell-29">Subject Name</td>
                <td class="cell-29">Faculty ID</td>
                <td class="cell-29">Faculty Name</td>
                <td class="cell-29">Faculty Email ID</td>
                <td class="cell-29">No.of Scripts</td>
                <td class="cell-29">Scripts Splitup</td>
                <td class="cell-29">Total Scripts</td>
                <td class="cell-29">Cycle</td>
                <td class="cell-29">Chairman ID</td>
                <td class="cell-29">Chairman</td>
            </tr>
        </thead>';
    $table .= '<tbody>';

    $this->db->select('distinct(b.subject_code) as subcode');
    $this->db->from('subject a');
    $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
    $this->db->where(array('b.cycle'=>$cycle,'b.exam_date'=>date('Y-m-d',strtotime($date))));
    $sql = $this->db->get();

    if($sql->num_rows() > 0){
        $sno = 1;
        foreach ($sql->result() as $row1) {
            $subject_code = $row1->subcode;
            $subject = $this->GM->get_subject_info($subject_code);

            // Get regulation from subject or other source first
            $regulation = $this->get_regulation_from_subject($subject_code);
            
            $where = array('b.subject_code'=>$subject_code,'b.registration_date <'=>$cycle,'c.exam_registration_date'=>$cycle);
            $this->db->select('distinct(a.register_no) as regno');
            $this->db->from('student a');
            $this->db->join('student_course_registration b','a.register_no=b.register_no');
            $this->db->join('mapping c','b.registration_id=c.registration_id');
            $this->db->join('dummyno d','a.register_no=d.register_no and d.subject_code=b.subject_code');
            $this->db->where($where);
            $this->db->where(array('d.subject_code'=>$subject_code,'d.cycle'=>$cycle,'d.exam_date'=>date('Y-m-d',strtotime($date))));
            $this->db->where_in('d.status',array(0,2));
            $sql1 = $this->db->get();
            $arrear_count = $sql1->num_rows();

            $this->db->select('*');
            $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle,'exam_date'=>date('Y-m-d',strtotime($date))));
            $this->db->where_in('status',array(0,2));
            $this->db->order_by('dummyno');
            $query1 = $this->db->get('dummyno');
            $studcount = $query1->num_rows();
            $remain = 0;
            $total = 0;
            
            if($query1->num_rows() > 0){
                $this->db->select('distinct(staffid)');
                $this->db->from('sublink');
                $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle));
                $this->db->order_by('staffid');
                $sql2 = $this->db->get();
                $staffcount = $sql2->num_rows();
                
                // CASE 1: Staff are assigned in current cycle sublink
                if($sql2->num_rows() > 0){
                    if($arrear_count > 0 && $staffcount > 0){
                        $ra_avg = ceil($arrear_count/$staffcount);
                    } else {
                        $ra_avg = 0;
                    }

                    $this->db->select('*');
                    $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                    $query2 = $this->db->get('chairman_valuation');
                    if($query2->num_rows() > 0){
                        $chairman = $query2->row()->staff_name;
                        $chairman_id = $query2->row()->staff_id;
                    } else {
                        $chairman = '';
                        $chairman_id = '';
                    }
                    
                    $n = 1;
                    foreach ($sql2->result() as $row2) {
                        $staffid = $row2->staffid;
                        $staff = $this->GM->get_staff_info($staffid);
                        $script_count = 0;
                        $regular_count = 0;
                        
                        $this->db->select('*');
                        $this->db->from('sublink');
                        $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle,'staffid'=>$staffid));
                        $this->db->order_by('program');
                        $sql3 = $this->db->get();

                        foreach ($sql3->result() as $row3) {
                            $program = $row3->program;
                            $batch = $row3->batch;
                            $section = $row3->section;
                            $sem = $row3->sem;
                            $subtype = $row3->subtype;
                            $regulation = $row3->regulation;
                            
                            if($sem == 1 && $program == 1000){
                                if($subtype == 1){
                                    $where = array('b.staffid'=>$staffid,'a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                } else {
                                    $where = array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                }
                            } else {
                                if($section == '' || $section == null){
                                    if($subtype == 1){
                                        $where = array('b.staffid'=>$staffid,'a.program'=>$program,'a.year_of_joining'=>$batch,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    } else {
                                        $where = array('a.program'=>$program,'a.year_of_joining'=>$batch,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    }
                                } else {
                                    if($subtype == 1){
                                        $where = array('b.staffid'=>$staffid,'a.program'=>$program,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    } else {
                                        $where = array('a.program'=>$program,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.subject_code'=>$subject_code,'b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle);
                                    }
                                }
                            }
                            
                            $this->db->select('distinct(a.register_no) as regno');
                            $this->db->from('student a');
                            $this->db->join('student_course_registration b','a.register_no=b.register_no');
                            $this->db->join('mapping c','b.registration_id=c.registration_id');
                            $this->db->join('dummyno d','a.register_no=d.register_no and d.subject_code=b.subject_code');
                            $this->db->where($where);
                            $this->db->where(array('d.subject_code'=>$subject_code,'d.cycle'=>$cycle,'d.exam_date'=>date('Y-m-d',strtotime($date))));
                            $this->db->where_in('d.status',array(0,2));
                            $sql4 = $this->db->get();

                            $script_count = $script_count + $sql4->num_rows();
                            $regular_count = $script_count;
                        }

                        if($staffcount > 1){
                            if($arrear_count > $total && $ra_avg > 0){
                                $scripts = $script_count + $ra_avg;
                            } else {
                                $scripts = $script_count + $remain;
                            }
                        } else {
                            $scripts = $script_count + $ra_avg;
                        }

                        if($scripts > 0 && ($regular_count > 0 || $ra_avg > 0)){
                            $table .= '<tr>';
                            $table .= '<td class="text-center">'.$sno++.'</td>';
                            $table .= '<td class="text-center">'.$regulation.'</td>';
                            $table .= '<td class="text-center">'.$sem.'</td>';
                            $table .= '<td class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                            $table .= '<td class="text-center">'.$subject_code.'</td>';
                            $table .= '<td class="text-left">'.$subject['subname'].'</td>';
                            $table .= '<td class="text-center">'.$staffid.'</td>';
                            $table .= '<td class="text-left">'.$staff['staffname'].'</td>';
                            $table .= '<td class="text-left">'.$staff['email'].'</td>';
                            $table .= '<td class="text-center">'.$scripts.'</td>';
                            $table .= '<td class="text-center">Regular - '.$regular_count.', Arrear - '.$ra_avg.'</td>';
                            $table .= '<td class="text-center">'.$studcount.'</td>';
                            $table .= '<td class="text-left">'.$session.'</td>';
                            $table .= '<td class="text-left">'.$chairman_id.'</td>';
                            $table .= '<td class="text-left">'.$chairman.'</td>';
                            $table .= '</tr>';
                        }
                        
                        $total = $total + $ra_avg;
                        if($total <= $arrear_count){
                            $remain = $arrear_count - $total;
                            $c = $total + $ra_avg;
                            if($c >= $arrear_count){
                                $ra_avg = $remain;
                            }
                        } else {
                            $remain = 0;
                            $ra_avg = 0;
                        }
                        $n++;
                    }
                } 
    // CASE 2: No staff assigned in current cycle - show subject data
else {
    $this->db->select('max(semester) as sem');
    $this->db->where(array('subject_code'=>$subject_code));
    $sql3 = $this->db->get('student_course_registration');
    if($sql3->num_rows() > 0){
        $sem = $sql3->row()->sem;
    } else {
        $sem = '';
    }
    
    // Get previous cycle staff or any available staff for this subject
    $this->db->select('max(cycle) as cycle');
    $this->db->from('sublink');
    $this->db->where(array('subcode'=>$subject_code,'cycle < '=>$cycle));
    $mcycle = $this->db->get();
    
    $previous_staff_count = 0;
    if($mcycle->num_rows() > 0){
        $prev_cycle = $mcycle->row()->cycle;
        
        $this->db->select('distinct(staffid), regulation');
        $this->db->from('sublink');
        $this->db->where(array('subcode'=>$subject_code,'cycle'=>$prev_cycle));
        $this->db->order_by('staffid');
        $prev_staff = $this->db->get();
        $previous_staff_count = $prev_staff->num_rows();
        
        if($previous_staff_count > 0){
            // Use previous cycle staff with proper arrear distribution
            $staffcount = $previous_staff_count;
            
            // Calculate arrear distribution properly
            if($arrear_count > 0 && $staffcount > 0){
                $ra_avg = ceil($arrear_count/$staffcount);
            } else {
                $ra_avg = 0;
            }

            $total_distributed = 0;
            $n = 1;
            
            foreach ($prev_staff->result() as $prev_row) {
                $staffid = $prev_row->staffid;
                $regulation = $prev_row->regulation;
                $staff = $this->GM->get_staff_info($staffid);
                
                // For the last staff, assign remaining arrears
                if($n == $staffcount) {
                    $scripts = $arrear_count - $total_distributed;
                } else {
                    $scripts = $ra_avg;
                }
                
                // Ensure we don't assign more than available
                if($scripts > 0 && $total_distributed < $arrear_count) {
                    $table .= '<tr>';
                    $table .= '<td class="text-center">'.$sno++.'</td>';
                    $table .= '<td class="text-center">'.$regulation.'</td>';
                    $table .= '<td class="text-center">'.$sem.'</td>';
                    $table .= '<td class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
                    $table .= '<td class="text-center">'.$subject_code.'</td>';
                    $table .= '<td class="text-left">'.$subject['subname'].'</td>';
                    $table .= '<td class="text-center">'.$staffid.'</td>';
                    $table .= '<td class="text-left">'.$staff['staffname'].'</td>';
                    $table .= '<td class="text-left">'.$staff['email'].'</td>';
                    $table .= '<td class="text-center">'.$scripts.'</td>';
                    $table .= '<td class="text-center">Arrear - '.$scripts.'</td>';
                    $table .= '<td class="text-center">'.$studcount.'</td>';
                    $table .= '<td class="text-left">'.$session.'</td>';
                    $table .= '<td class="text-left"></td>';
                    $table .= '<td class="text-left"></td>';
                    $table .= '</tr>';
                    
                    $total_distributed += $scripts;
                }
                $n++;
            }
        }
    }
    
    // If no staff found in any cycle, show subject with empty staff columns
    if($previous_staff_count == 0){
        $scripts = $studcount;
        
        $table .= '<tr>';
        $table .= '<td class="text-center">'.$sno++.'</td>';
        $table .= '<td class="text-center">'.$regulation.'</td>';
        $table .= '<td class="text-center">'.$sem.'</td>';
        $table .= '<td class="text-center">'.date('d-m-Y',strtotime($date)).'</td>';
        $table .= '<td class="text-center">'.$subject_code.'</td>';
        $table .= '<td class="text-left">'.$subject['subname'].'</td>';
        $table .= '<td class="text-center"> </td>';
        $table .= '<td class="text-left"> </td>';
        $table .= '<td class="text-left"> </td>';
        $table .= '<td class="text-center">'.$scripts.'</td>';
        $table .= '<td class="text-center">Total - '.$studcount.'</td>';
        $table .= '<td class="text-center">'.$studcount.'</td>';
        $table .= '<td class="text-left">'.$session.'</td>';
        $table .= '<td class="text-left"></td>';
        $table .= '<td class="text-left"></td>';
        $table .= '</tr>';
    }
}
            }
        }

        $table .= '<tfoot>
            <tr><td colspan="11"></td>
            <td colspan="2">
            <button type="button" class="btn btn-success btn-block" data-session="'.date("d-m-Y",strtotime($date)).'" id="exportreporttrs">Export To Excel</button>
            </td>
            </tr></tfoot>';
        $table .= '</tbody></table>';
        
        return array('result'=>true,'msg'=>'Data Found!','table'=>$table);
    } else {
        $table .= '</tbody></table>';
        return array('result'=>false,'msg'=>'No exam found on this date!','table'=>'');
    }
}

Public function get_regulation_from_subject($subject_code) {
    $this->db->select('regulation');
    $this->db->from('subject');
    $this->db->where('subject_code', $subject_code);
    $query = $this->db->get();
    
    if($query->num_rows() > 0) {
        return $query->row()->regulation;
    }
    
    return ''; // Return empty string if not found
}


public function student_marks_info($regno,$cycle){
    //$data = array('register_no' => $regno,'cycle' =>$cycle);
     $this->db->select('a.subject_code,a.subject_name,a.type,b.semester,c.year_of_joining,c.program,c.section,c.section_I,c.regulation');
     $this->db->from('subject a');
     $this->db->join('student_course_registration_r2021 b','a.subject_code=b.subject_code');
     $this->db->join('student c','c.register_no=b.register_no');
     $this->db->where(array('b.register_no' => $regno,'b.registration_date' =>$cycle));
     $this->db->order_by('a.subject_code');
     $query1 = $this->db->get('');
     if($query1->num_rows() == 0){
       $this->db->select('a.subject_code,a.subject_name,a.type,b.semester,c.year_of_joining,c.program,c.section,c.section_I,c.regulation');
       $this->db->from('subject a');
       $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
       $this->db->join('student c','c.register_no=b.register_no');
       $this->db->where(array('b.register_no' => $regno,'b.registration_date' =>$cycle));
      //  $this->db->where_not_in('a.type',array('lab','project','ncc','online','vac','theory'));
        //$this->db->where('a.subject_code','UCE1702');
       $this->db->order_by('a.subject_code');
       $query1 = $this->db->get('');
     }
     $student=$this->GM->get_student_info($regno);
     //print_r($this->db->last_query());
     if($query1->num_rows() > 0){
        $table = array();
        $i = 0;
         foreach ($query1->result() as $row1) {
              $j = 0;
              if($row1->semester==1 ){
                if( $row1->program ==1001 ||  $row1->program ==1002 ||  $row1->program ==1003 ||  $row1->program ==3001 ||  $row1->program ==3002||  $row1->program ==3003 ||  $row1->program ==5001 ||  $row1->program ==5002){
                  $data = array('program' => 1000,'batch'=>$student['year_of_joining'],'subcode' => $row1->subject_code,'section'=>$row1->section_I,'cycle' => $cycle);
                }else{
                  if($row1->section=='' || $row1->section==NULL){
                     $data = array('program' => $row1->program,'batch'=>$student['year_of_joining'],'subcode' => $row1->subject_code,'cycle' => $cycle);
                  }else{
                    $data = array('program' => $row1->program,'batch'=>$student['year_of_joining'],'subcode' => $row1->subject_code,'section'=>$row1->section,'cycle' => $cycle);
                  }

                }
              }else{
                if($row1->section=='' || $row1->section==NULL){
                   $data = array('program' => $row1->program,'batch'=>$student['year_of_joining'],'subcode' => $row1->subject_code,'cycle' => $cycle);
                }else{
                  $data = array('program' => $row1->program,'batch'=>$student['year_of_joining'],'subcode' => $row1->subject_code,'section'=>$row1->section,'cycle' => $cycle);
                }
              }
              //var_dump($data);
              $this->db->select('*');
              $this->db->where($data);
              $query2 = $this->db->get('sublink');
			
              if($query2->num_rows() > 0){
                $row2=$query2->row();
                if($row2->subtype==1){
                  $this->db->select('a.markid,a.subcode,a.staffid,a.regulation,a.program,a.section,a.batch,a.sem,a.cycle');
                  $this->db->from('sublink a');
                  $this->db->join('student_course_registration b','a.subcode=b.subject_code and b.staffid=a.staffid');
                  $this->db->where($data);
                  $this->db->where('b.register_no',$regno);
                  $query21 = $this->db->get();
                    if($query21->num_rows() == 0){
                      $this->db->select('a.markid,a.subcode,a.staffid,a.regulation,a.program,a.section,a.batch,a.sem,a.cycle');
                      $this->db->from('sublink a');
                      $this->db->join('student_course_registration_r2021 b','a.subcode=b.subject_code and b.staffid=a.staffid');
                      $this->db->where($data);
                      $this->db->where('b.register_no',$regno);
                      $query21 = $this->db->get();
                    }
                    $row2=$query21->row();
					 // echo $this->db->last_query().';</br></br>';
                  //var_dump($row2);
                }
                if($row2->markid !='' && $row2->markid !=NULL){
                $data2=array('markid'=>$row2->markid,'register_no'=>$regno,'cycle'=>$cycle);
                $data22=array('markid'=>$row2->markid,'staffid'=>$row2->staffid,'cycle'=>$cycle);
                if($row1->subject_code=='UGE2177' || $row1->subject_code=='UGE3176'){
                    $ctab='internal_marks_eg';
                      $atab='attendance_eg';
                    $mod='_eg';
                }else{
                  if(strtolower($row1->type)=='theory' || strtolower($row1->type)=='ncc'){


                     if ($row2->regulation==2018) {
                       $ctab='internal_marks_r2018';
                          $atab='attendance_r2018';
                          $mod='_r2018';
                } elseif ($row2->regulation >= 2021 && $row2->regulation <= 2023) {
                    $ctab='internal_marks_r2021';
                        $atab='attendance_r2021';
                        $mod='_r2021';
                }else if($row2->regulation >= 2024){
                     if($cycle >= '2025-11-01'){
                        $ctab='internal_marks_r2025';
                        $atab='attendance_r2025';
                        $mod='_r2025';
                    }else{
                        $ctab='internal_marks_r2021';
                        $atab='attendance_r2021';
                        $mod='_r2021';
                    }

                }else if($row2->regulation >= 2025){
                    $ctab='internal_marks_r2025';
                        $atab='attendance_r2025';
                        $mod='_r2025';
                }
                  }else if (strtolower($row1->type)=='tcpc' || strtolower($row1->type)=='lit1' || strtolower($row1->type)=='lit2' || strtolower($row1->type)=='lit3' || strtolower($row1->type)=='lit4' || strtolower($row1->type)=='lit5' || strtolower($row1->type)=='lit6' || strtolower($row1->type)=='lit7' || strtolower($row1->type)=='lit8' || strtolower($row1->type)=='lit9' || strtolower($row1->type)=='lit10'){
                    $ctab='internal_marks_general';
                      $atab='attendance_general';
                      $mod='_general';
                  }else{
                    $ctab='internal_marks_lab';
                  }
                }
                $table[$i][$j++] = $i+1;
                $table[$i][$j++] = '<strong>'.$row2->staffid.'</strong';
                $table[$i][$j++] = '<strong>'.$row2->subcode.'</strong>';
                $table[$i][$j++] = '<strong>'.$row1->subject_name.'</strong>';
                if($ctab=='internal_marks_lab'){
                    $data2=array('a.markid'=>$row2->markid,'a.register_no'=>$regno,'a.cycle'=>$cycle);
                  $this->db->select('a.staffid,a.gtotalto100,a.attendance,b.att');
                  $this->db->from('internal_marks_lab a');
                  $this->db->join('attendance_lab b','a.markid=b.markid and a.cycle=b.cycle and a.staffid=b.staffid');
                  $this->db->where($data2);
                  $query6=$this->db->get();
                  if($query6->num_rows() > 0){
                    $row6=$query6->row();
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '<button class="btn btn-md  cell-maroon INTLAB"   data-target="#intmarkslabModal" data-staffid="'.$row6->staffid.'" data-regno="'.$regno.'" data-mark="'.round($row6->gtotalto100).'" data-maxatt="'.$row6->att.'" data-att="'.$row6->attendance.'"  data-markid="'.$this->AU->encode($row2->markid).'" data-tab="internal_marks_lab"   data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.round($row6->gtotalto100).'</strong></button>';
                  }else{
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $this->db->select('att');
                    $this->db->where(array('markid'=>$row2->markid,'staffid'=>$row2->staffid,'cycle'=>$cycle));
                    $query6=$this->db->get('attendance_lab');
                    if($query6->num_rows() > 0){
                      $table[$i][$j++] = '<button class="btn btn-md  cell-maroon INTLAB"   data-target="#intmarkslabModal" data-staffid="'.$row2->staffid.'" data-regno="'.$regno.'" data-mark="" data-maxatt="'.$row6->att.'" data-att=""  data-markid="'.$this->AU->encode($row2->markid).'" data-tab="internal_marks_lab"   data-toggle="tooltip" data-placement="left" title="Change">'.'<strong></strong></button>';
                    }else{
                      $table[$i][$j++] ='';
                    }
                  }
                  $data2=array('markid'=>$row2->markid,'register_no'=>$regno,'cycle'=>$cycle);
                  $this->db->select('staffid,marks');
                  $this->db->where($data2);
                  $query7=$this->db->get('esemlab_marks');
                  if($query7->num_rows() > 0){
                    $row7=$query7->row();
                    $table[$i++][$j] = '<button class="btn btn-md  cell-black ESEMLAB"   data-target="#ESEMLABModal"  data-staffid="'.$row7->staffid.'" data-regno="'.$regno.'" data-tab="esemlab_marks" data-mark= "'.$row7->marks.'" data-markid="'.$this->AU->encode($row2->markid).'"  data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row7->marks.'</strong></button>';
                  }else{
                    $table[$i++][$j] = '';
                  }
                }else{
                    if($row2->regulation ==2018){
                      $in_cat=array(1,2,3,4);
                    }elseif($row2->regulation >=2021){
                        $in_cat=array(1,2,3);
                    }
                  $catarr=$catarr2=array();
                  $this->db->select('*');
                  $this->db->where($data2);
                  $this->db->where_in('cat',$in_cat);
				          $this->db->order_by('cat');
                  $query3=$this->db->get($ctab);
                  $catcount=0;
                  if($query3->num_rows() > 0){
                      $catcount=$query3->num_rows();
                       foreach ($query3->result() as $row3) {
                         $catarr[]=$row3->cat;
                      switch ($row3->cat) {
                        case 1: $color = 'cell-fuchsia'; break;
                        case 2: $color = 'cell-green';break;
                        case 3: $color = 'cell-blue'; break;
                        case 4: $color = 'cell-red';break;
                      }
                        $cat='btn btn-md'.' CAT'.$row3->cat.' '.$color;
                        $col='CAT'.$row3->cat;
                      $catmodal='#CAT'.$mod.'Modal';
                      $data=array('markid'=>$row3->markid,'staffid'=>$row3->staffid,'cycle'=>$row3->cycle,'cat'=>$row3->cat);
                      $this->db->select('*');
                      $this->db->where($data);
                      $attquery=$this->db->get($atab);
                      if ($attquery->num_rows() > 0) {
                          $attrow=$attquery->row();
                       }
                       if($mod=='_r2025'){
                         $A1='';
                         $A2='';
                         $A3='';
                         $B4A='';
                         $B4B='';
                         $B5A='';
                         $B5B='';
                         $C6A='';
                         $C6B='';


                         substr($row3->A1 ?? '', -2)=='.0' ? $A1=substr($row3->A1 ?? '', 0, -2) : $A1=$row3->A1;
                         substr($row3->A2 ?? '', -2)=='.0' ? $A2=substr($row3->A2 ?? '', 0, -2) : $A2=$row3->A2;
                         substr($row3->A3 ?? '', -2)=='.0' ? $A3=substr($row3->A3 ?? '', 0, -2) : $A3=$row3->A3;
                         substr($row3->B4A ?? '', -2)=='.0' ? $B4A=substr($row3->B4A ?? '', 0, -2) : $B4A=$row3->B4A;
                          substr($row3->B4B ?? '', -2)=='.0' ? $B4B=substr($row3->B4B ?? '', 0, -2) : $B4B=$row3->B4B;
                          substr($row3->B5A ?? '', -2)=='.0' ? $B5A=substr($row3->B5A ?? '', 0, -2) : $B5A=$row3->B5A;
                          substr($row3->B5B ?? '', -2)=='.0' ? $B5B=substr($row3->B5B ?? '', 0, -2) : $B5B=$row3->B5B;
                         substr($row3->C6A ?? '', -2)=='.0' ? $C6A=substr($row3->C6A ?? '', 0, -2) : $C6A=$row3->C6A;
                         substr($row3->C6B ?? '', -2)=='.0' ? $C6B=substr($row3->C6B ?? '', 0, -2) : $C6B=$row3->C6B;
                        $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'" data-A1="'.$A1.'"  data-A2="'.$A2.'"  data-A3="'.$A3.'" data-B4A="'.$B4A.'" data-B4B="'.$B4B.'"  data-B5A="'.$B5A.'" data-B5B="'.$B5B.'"  data-C6A="'.$C6A.'" data-C6B="'.$C6B.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'" data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';

                      }elseif($mod=='_r2021'){
                         $A1='';
                         $A2='';
                         $A3='';
                         $A4='';
                         $B5='';
                         $B6='';
                         $B7='';
                         $C8A='';
                         $C8B='';
                         $C9A='';
                         $C9B='';
                         $C10A='';
                         $C10B='';
                         $C11A='';
                         $C11B='';
                         substr($row3->A1 ?? '', -2)=='.0' ? $A1=substr($row3->A1 ?? '', 0, -2) : $A1=$row3->A1;
                         substr($row3->A2 ?? '', -2)=='.0' ? $A2=substr($row3->A2 ?? '', 0, -2) : $A2=$row3->A2;
                         substr($row3->A3 ?? '', -2)=='.0' ? $A3=substr($row3->A3 ?? '', 0, -2) : $A3=$row3->A3;
                         substr($row3->A4 ?? '', -2)=='.0' ? $A4=substr($row3->A4 ?? '', 0, -2) : $A4=$row3->A4;
                         substr($row3->B5 ?? '', -2)=='.0' ? $B5=substr($row3->B5 ?? '', 0, -2) : $B5=$row3->B5;
                         substr($row3->B6 ?? '', -2)=='.0' ? $B6=substr($row3->B6 ?? '', 0, -2) : $B6=$row3->B6;
                         substr($row3->B7 ?? '', -2)=='.0' ? $B7=substr($row3->B7 ?? '', 0, -2) : $B7=$row3->B7;
                         substr($row3->C8A ?? '', -2)=='.0' ? $C8A=substr($row3->C8A ?? '', 0, -2) : $C8A=$row3->C8A;
                         substr($row3->C8B ?? '', -2)=='.0' ? $C8B=substr($row3->C8B ?? '', 0, -2) : $C8B=$row3->C8B;
                         substr($row3->C9A ?? '', -2)=='.0' ? $C9A=substr($row3->C9A ?? '', 0, -2) : $C9A=$row3->C9A;
                         substr($row3->C9B ?? '', -2)=='.0' ? $C9B=substr($row3->C9B ?? '', 0, -2) : $C9B=$row3->C9B;
                         substr($row3->C10A ?? '', -2)=='.0' ? $C10A=substr($row3->C10A ?? '', 0, -2) : $C10A=$row3->C10A;
                         substr($row3->C10B ?? '', -2)=='.0' ? $C10B=substr($row3->C10B ?? '', 0, -2) : $C10B=$row3->C10B;
                         substr($row3->C11A ?? '', -2)=='.0' ? $C11A=substr($row3->C11A ?? '', 0, -2) : $C11A=$row3->C11A;
                         substr($row3->C11B ?? '', -2)=='.0' ? $C11B=substr($row3->C11B ?? '', 0, -2) : $C11B=$row3->C11B;
                        $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'" data-A1="'.$A1.'"  data-A2="'.$A2.'"  data-A3="'.$A3.'" data-A4="'.$A4.'"  data-B5="'.$B5.'" data-B6="'.$B6.'"  data-B7="'.$B7.'"  data-C8A="'.$C8A.'" data-C8B="'.$C8B.'"  data-C9A="'.$C9A.'"  data-C9B="'.$C9B.'" data-C10A="'.$C10A.'" data-C10B="'.$C10B.'"  data-C11A="'.$C11A.'" data-C11B="'.$C11B.'" data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'" data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                      }else if($mod=='_r2018'){
                        $A1='';
                        $A2='';
                        $A3='';
                        $A4='';
                        $A5='';
                        $A6='';
                        $B7A='';
                        $B7B='';
                        $B8A='';
                        $B8B='';
                        $B9A='';
                        $B9B='';
                        $C10A='';
                        $C10B='';
                        $C11A='';
                        $C11B='';
                        $C12A='';
                        $C12B='';
                        $C13A='';
                        $C13B='';
                        substr($row3->A1 ?? '', -2)=='.0' ? $A1=substr($row3->A1 ?? '', 0, -2) : $A1=$row3->A1;
                        substr($row3->A2 ?? '', -2)=='.0' ? $A2=substr($row3->A2 ?? '', 0, -2) : $A2=$row3->A2;
                        substr($row3->A3 ?? '', -2)=='.0' ? $A3=substr($row3->A3 ?? '', 0, -2) : $A3=$row3->A3;
                        substr($row3->A4 ?? '', -2)=='.0' ? $A4=substr($row3->A4 ?? '', 0, -2) : $A4=$row3->A4;
                        substr($row3->A5 ?? '', -2)=='.0' ? $A5=substr($row3->A5 ?? '', 0, -2) : $A5=$row3->A5;
                        substr($row3->A6 ?? '', -2)=='.0' ? $A6=substr($row3->A6 ?? '', 0, -2) : $A6=$row3->A6;
                        substr($row3->B7A ?? '', -2)=='.0' ? $B7A=substr($row3->B7A ?? '', 0, -2) : $B7A=$row3->B7A;
                        substr($row3->B7B ?? '', -2)=='.0' ? $B7B=substr($row3->B7B ?? '', 0, -2) : $B7B=$row3->B7B;
                        substr($row3->B8A ?? '', -2)=='.0' ? $B8A=substr($row3->B8A ?? '', 0, -2) : $B8A=$row3->B8A;
                        substr($row3->B8B ?? '', -2)=='.0' ? $B8B=substr($row3->B8B ?? '', 0, -2) : $B8B=$row3->B8B;
                        substr($row3->B9A ?? '', -2)=='.0' ? $B9A=substr($row3->B9A ?? '', 0, -2) : $B9A=$row3->B9A;
                        substr($row3->B9B ?? '', -2)=='.0' ? $B9B=substr($row3->B9B ?? '', 0, -2) : $B9B=$row3->B9B;
                        substr($row3->C10A ?? '', -2)=='.0' ? $C10A=substr($row3->C10A ?? '', 0, -2) : $C10A=$row3->C10A;
                        substr($row3->C10B ?? '', -2)=='.0' ? $C10B=substr($row3->C10B ?? '', 0, -2) : $C10B=$row3->C10B;
                        substr($row3->C11A ?? '', -2)=='.0' ? $C11A=substr($row3->C11A ?? '', 0, -2) : $C11A=$row3->C11A;
                        substr($row3->C11B ?? '', -2)=='.0' ? $C11B=substr($row3->C11B ?? '', 0, -2) : $C11B=$row3->C11B;
                        substr($row3->C12A ?? '', -2)=='.0' ? $C12A=substr($row3->C12A ?? '', 0, -2) : $C12A=$row3->C12A;
                        substr($row3->C12B ?? '', -2)=='.0' ? $C12B=substr($row3->C12B ?? '', 0, -2) : $C12B=$row3->C12B;
                        substr($row3->C13A ?? '', -2)=='.0' ? $C13A=substr($row3->C13A ?? '', 0, -2) : $C13A=$row3->C13A;
                        substr($row3->C13B ?? '', -2)=='.0' ? $C13B=substr($row3->C13B ?? '', 0, -2) : $C13B=$row3->C13B;
                        $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'" data-A1="'.$A1.'"  data-A2="'.$A2.'"  data-A3="'.$A3.'" data-A4="'.$A4.'"  data-A5="'.$A5.'" data-A6="'.$A6.'" data-B7A="'.$B7A.'" data-B7B="'.$B7B.'"  data-B8A="'.$B8A.'"  data-B8B="'.$B8B.'" data-B9A="'.$B9A.'"  data-B9B="'.$B9B.'"  data-C10A="'.$C10A.'"  data-C10B="'.$C10B.'" data-C11A="'.$C11A.'" data-C11B="'.$C11B.'" data-C12A="'.$C12A.'"  data-C12B="'.$C12B.'" data-C13A="'.$C13A.'" data-C13B="'.$C13B.'" data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'" data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                      }else if($mod=='_general'){
                        if($row3->cat==4){
                          if(in_array(1 ,$catarr) && in_array(2 ,$catarr) && in_array(3 ,$catarr))
                            {
                                $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'"  data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                            }else{

                              if(!in_array(1 ,$catarr2)){
                                  $table[$i][$j++] = '';
                                  $catarr2[]=1;
                              }
                              if(!in_array(2 ,$catarr2)){
                                  $table[$i][$j++] = '';
                                  $catarr2[]=2;
                              }
                              if(!in_array(3 ,$catarr2)){
                                  $table[$i][$j++] = '';
                                  $catarr2[]=3;
                              }
                              $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'"  data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                            }
                              $catarr2[]=$row3->cat;
                        }else if($row3->cat==3){
                          if(in_array(1 ,$catarr) && in_array(2 ,$catarr))
                            {
                                $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'"  data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                            }else{


                              if(!in_array(1 ,$catarr2)){
                                  $table[$i][$j++] = '';
                                  $catarr2[]=1;
                              }
                              if(!in_array(2 ,$catarr2)){
                                  $table[$i][$j++] = '';
                                  $catarr2[]=2;
                              }

                           if($row2->regulation >=2021){
                            $table[$i][$j++] = '';
                           }
                              $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'"  data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';

                            }
                              $catarr2[]=$row3->cat;

                        }else if($row3->cat==2){
                          if(in_array(1 ,$catarr))
                            {
                                $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'"  data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';

                            }else{
                              if(!in_array(1 ,$catarr2)){
                                  $table[$i][$j++] = '';
                                  $catarr2[]=1;
                              }
                                $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'"  data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                            }
                              $catarr2[]=$row3->cat;

                        }else if($row3->cat==1){
                            $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'"  data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                            $catarr2[]=$row3->cat;
                        }
                      }else{
                        $A1='';
                        $A2='';
                        $A3='';
                        $A4='';
                        $B5='';
                        $B6='';
                        substr($row3->A1 ?? '', -2)=='.0' ? $A1=substr($row3->A1 ?? '', 0, -2) : $A1=$row3->A1;
                        substr($row3->A2 ?? '', -2)=='.0' ? $A2=substr($row3->A2 ?? '', 0, -2) : $A2=$row3->A2;
                        substr($row3->A3 ?? '', -2)=='.0' ? $A3=substr($row3->A3 ?? '', 0, -2) : $A3=$row3->A3;
                        substr($row3->A4 ?? '', -2)=='.0' ? $A4=substr($row3->A4 ?? '', 0, -2) : $A4=$row3->A4;
                        substr($row3->B5 ?? '', -2)=='.0' ? $B5=substr($row3->B5 ?? '', 0, -2) : $B5=$row3->B5;
                        substr($row3->B6 ?? '', -2)=='.0' ? $B6=substr($row3->B6 ?? '', 0, -2) : $B6=$row3->B6;
                        $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'" data-A1="'.$A1.'"  data-A2="'.$A2.'"  data-A3="'.$A3.'" data-A4="'.$A4.'"  data-B5="'.$B5.'" data-B6="'.$B6.'"  data-target="'.$catmodal.'" data-staffid="'.$row3->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row3->cat.'" data-mark="'.$row3->gtotal.'" data-maxatt="'.$attrow->att.'" data-att="'.$row3->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row3->gtotal.'</strong></button>';
                      }
                   }
                  }else{
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                    $table[$i][$j++] = '';
                  }
                 if($mod !='_general'){
                    if($catcount==1){
                        $table[$i][$j++] = '';
                        $table[$i][$j++] = '';
                        $table[$i][$j++] = '';
                    }else if($catcount==2){
                        $table[$i][$j++] = '';
                        $table[$i][$j++] = '';
                    }else if($catcount==3){
                      $table[$i][$j++] = '';
                    }
                  }
                  if($mod =='_general'){
                    $kcatcount=count($catarr2);
                     if($kcatcount==1){
                         $table[$i][$j++] = '';
                         $table[$i][$j++] = '';
                         $table[$i][$j++] = '';
                    }
                     else if($kcatcount==2){
                       if(in_array(1 ,$catarr2) && in_array(2 ,$catarr2))
                       {
                         $table[$i][$j++] = '';
                         $table[$i][$j++] = '';
                       }
                     }else if($catcount==3){
                       if(in_array(1 ,$catarr2) && in_array(2 ,$catarr2) && in_array(3 ,$catarr2))
                       {
                         if($row2->regulation <2021){
                            $table[$i][$j++] = '';
                         }

                       }

                     }
                   }



                  // if($catcount==1){
                  //   if(in_array(1 ,$catarr)){
                  //     $table[$i][$j++] = '';
                  //     $table[$i][$j++] = '';
                  //     $table[$i][$j++] = '';
                  //   }else{
                  //     $table[$i][$j++] = '';
                  //     $table[$i][$j++] = '';
                  //   }
                  //
                  // }else if($catcount==2){
                  //   if(in_array(1 ,$catarr ) && in_array(2 ,$catarr ))
                  //     {
                  //         $table[$i][$j++] = '';
                  //         $table[$i][$j++] = '';
                  //    }else if(in_array(1 ,$catarr )){
                  //     $table[$i][$j++] = '';
                  //     $table[$i][$j++] = '';
                  //   }else if(in_array(2 ,$catarr )){
                  //       $table[$i][$j++] = '';
                  //   }
                  // } else if($catcount==3){
                  //   $table[$i][$j++] = '';
                  // }
                  $this->db->select('*');
                  $this->db->where($data2);
                  $query4=$this->db->get('assignment_marks');
                    $asscount=0;
                  if($query4->num_rows() > 0){
                    foreach ($query4->result() as $row4) {
                      switch ($row4->assignment) {
                        case 1: $color3 = 'cell-orange';break;
                        case 2: $color3 = 'cell-4';break;
                      }
                        $asscount++;
                        $ass='btn btn-md'.' ASS'.$row4->assignment.' '.$color3;
                        $col='ASS'.$row4->assignment;
                        $modal='#ASS'.$row4->assignment.'Modal';
                        $table[$i][$j++] = '<button   class="'.$ass.'" data-target="#ASSModal" data-staffid="'.$row4->staffid.'"  data-regno="'.$regno.'" data-assignment="'.$row4->assignment.'"  data-mark="'.round((int)$row4->marks).'"   data-markid="'.$this->AU->encode($row2->markid).'" data-tab="assignment_marks"  data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.round((int)$row4->marks).'</strong></button>';
                    }
                  }else{
                    $table[$i][$j++] = '';
                     $table[$i][$j++] = '';
                  }
                   if($asscount==1){
                     //echo 'fdgdgfgd'.$asscount;
                        $table[$i][$j++] = '';

                   }
                   $this->db->select('*');
                   $this->db->where($data22);
                   $attquery2=$this->db->get('attendance_sat');
                   if ($attquery2->num_rows() > 0) {
                       $attrow2=$attquery2->row();
                       $ksatatt=$attrow2->att;
                    }else{
                      $ksatatt='';
                    }
                  $this->db->select('*');
                  $this->db->where($data2);
                  $query5=$this->db->get('sat_marks');
                  if($query5->num_rows() > 0){
                    $row5=$query5->row();
                    // if(is_numeric($row5->gtotal)){
                    //   $marks=$row5->gtotal*2;
                    // }else{
                      $marks=$row5->gtotal;
                  //  }
                    $table[$i][$j++] = '<button class="btn btn-md cell-navy SAT"   data-target="#SATModal" data-maxatt="'.$ksatatt.'" data-att="'.$row5->attendance.'"  data-staffid="'.$row5->staffid.'" data-regno="'.$regno.'" data-sat="'.$row5->sat.'" data-markid="'.$this->AU->encode($row2->markid).'" data-mark="'.$marks.'"  data-tab="sat_marks"  data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$marks.'</strong></button>';
                  }else{
                    if($row2->regulation >=2021){
                      if($row1->subject_code=='UGE2177' || $row1->subject_code=='UGE3176'){
                          $ctab='internal_marks_eg';
                            $atab='attendance_eg';
                          $mod='_eg';
                      }else{
                        if(strtolower($row1->type)=='theory' || strtolower($row1->type)=='ncc'){
                              $ctab='internal_marks_r2021';
                              $atab='attendance_r2021';
                              $mod='_r2021';
                      }
                    }
                      $this->db->select('*');
                      $this->db->where($data2);
                      $this->db->where_in('cat',4);
                      $query6=$this->db->get($ctab);
                      if($query6->num_rows() > 0){
                           foreach ($query6->result() as $row6) {
                             $cat='btn btn-md'.' CAT'.$row6->cat.' '.'cell-navy';
                             $col='CAT'.$row6->cat;
                           $catmodal='#CAT'.$mod.'Modal';
                          $data=array('markid'=>$row6->markid,'staffid'=>$row6->staffid,'cycle'=>$row6->cycle,'cat'=>$row6->cat);
                          $this->db->select('*');
                          $this->db->where($data);
                          $attquery=$this->db->get($atab);
                          if ($attquery->num_rows() > 0) {
                              $attrow=$attquery->row();
                           }
                          if($mod=='_r2021'){
                             $A1='';
                             $A2='';
                             $A3='';
                             $A4='';
                             $B5='';
                             $B6='';
                             $B7='';
                             $C8A='';
                             $C8B='';
                             $C9A='';
                             $C9B='';
                             $C10A='';
                             $C10B='';
                             $C11A='';
                             $C11B='';
                             substr($row6->A1 ?? '', -2)=='.0' ? $A1=substr($row6->A1 ?? '', 0, -2) : $A1=$row6->A1;
                             substr($row6->A2 ?? '', -2)=='.0' ? $A2=substr($row6->A2 ?? '', 0, -2) : $A2=$row6->A2;
                             substr($row6->A3 ?? '', -2)=='.0' ? $A3=substr($row6->A3 ?? '', 0, -2) : $A3=$row6->A3;
                             substr($row6->A4 ?? '', -2)=='.0' ? $A4=substr($row6->A4 ?? '', 0, -2) : $A4=$row6->A4;
                             substr($row6->B5 ?? '', -2)=='.0' ? $B5=substr($row6->B5 ?? '', 0, -2) : $B5=$row6->B5;
                             substr($row6->B6 ?? '', -2)=='.0' ? $B6=substr($row6->B6 ?? '', 0, -2) : $B6=$row6->B6;
                             substr($row6->B7 ?? '', -2)=='.0' ? $B7=substr($row6->B7 ?? '', 0, -2) : $B7=$row6->B7;
                             substr($row6->C8A ?? '', -2)=='.0' ? $C8A=substr($row6->C8A ?? '', 0, -2) : $C8A=$row6->C8A;
                             substr($row6->C8B ?? '', -2)=='.0' ? $C8B=substr($row6->C8B ?? '', 0, -2) : $C8B=$row6->C8B;
                             substr($row6->C9A ?? '', -2)=='.0' ? $C9A=substr($row6->C9A ?? '', 0, -2) : $C9A=$row6->C9A;
                             substr($row6->C9B ?? '', -2)=='.0' ? $C9B=substr($row6->C9B ?? '', 0, -2) : $C9B=$row6->C9B;
                             substr($row6->C10A ?? '', -2)=='.0' ? $C10A=substr($row6->C10A ?? '', 0, -2) : $C10A=$row6->C10A;
                             substr($row6->C10B ?? '', -2)=='.0' ? $C10B=substr($row6->C10B ?? '', 0, -2) : $C10B=$row6->C10B;
                             substr($row6->C11A ?? '', -2)=='.0' ? $C11A=substr($row6->C11A ?? '', 0, -2) : $C11A=$row6->C11A;
                             substr($row6->C11B ?? '', -2)=='.0' ? $C11B=substr($row6->C11B ?? '', 0, -2) : $C11B=$row6->C11B;
                             $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'" data-A1="'.$A1.'"  data-A2="'.$A2.'"  data-A3="'.$A3.'" data-A4="'.$A4.'"  data-B5="'.$B5.'" data-B6="'.$B6.'"  data-B7="'.$B7.'"  data-C8A="'.$C8A.'" data-C8B="'.$C8B.'"  data-C9A="'.$C9A.'"  data-C9B="'.$C9B.'" data-C10A="'.$C10A.'" data-C10B="'.$C10B.'"  data-C11A="'.$C11A.'" data-C11B="'.$C11B.'" data-target="'.$catmodal.'" data-staffid="'.$row6->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row6->cat.'" data-mark="'.$row6->gtotal.'" data-maxatt="'.$attrow->att.'" data-att="'.$row6->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row6->gtotal.'</strong></button>';
                          }else if($mod=='_eg'){
                            $A1='';
                            $A2='';
                            $A3='';
                            $A4='';
                            $B5='';
                            $B6='';
                            substr($row6->A1 ?? '', -2)=='.0' ? $A1=substr($row6->A1 ?? '', 0, -2) : $A1=$row6->A1;
                            substr($row6->A2 ?? '', -2)=='.0' ? $A2=substr($row6->A2 ?? '', 0, -2) : $A2=$row6->A2;
                            substr($row6->A3 ?? '', -2)=='.0' ? $A3=substr($row6->A3 ?? '', 0, -2) : $A3=$row6->A3;
                            substr($row6->A4 ?? '', -2)=='.0' ? $A4=substr($row6->A4 ?? '', 0, -2) : $A4=$row6->A4;
                            substr($row6->B5 ?? '', -2)=='.0' ? $B5=substr($row6->B5 ?? '', 0, -2) : $B5=$row6->B5;
                            substr($row6->B6 ?? '', -2)=='.0' ? $B6=substr($row6->B6 ?? '', 0, -2) : $B6=$row6->B6;
                            $table[$i][$j++] = '<button   class="'.$cat.'" data-mod="'.$mod.'" data-A1="'.$A1.'"  data-A2="'.$A2.'"  data-A3="'.$A3.'" data-A4="'.$A4.'"  data-B5="'.$B5.'" data-B6="'.$B6.'"  data-target="'.$catmodal.'" data-staffid="'.$row6->staffid.'"  data-regno="'.$regno.'" data-cat="'.$row6->cat.'" data-mark="'.$row6->gtotal.'" data-maxatt="'.$attrow->att.'" data-att="'.$row6->attendance.'" data-regulation="'.$row2->regulation.'" data-markid="'.$this->AU->encode($row2->markid).'" data-tab="'.$ctab.'" data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row6->gtotal.'</strong></button>';
                          }
                      }
                    }else{
                      $table[$i][$j++] = '';
                    }
                    }else{
                        $table[$i][$j++] = '';
                    }
                  }
                  $table[$i][$j++] = '';
                  if($row2->regulation >=2021){
                       if($mod =='_general'){
                         $data2=array('markid'=>$row2->markid,'register_no'=>$regno,'cycle'=>$cycle);
                         $this->db->select('staffid,marks');
                         $this->db->where($data2);
                         $query7=$this->db->get('endsem_tcpc_lab_marks');
                         if($query7->num_rows() > 0){
                           $row7=$query7->row();
                           $table[$i++][$j] = '<button class="btn btn-md  cell-black ESEMTCPC"   data-target="#ESEMTCPCModal"  data-staffid="'.$row7->staffid.'" data-regno="'.$regno.'" data-tab="endsem_tcpc_lab_marks" data-mark= "'.$row7->marks.'" data-markid="'.$this->AU->encode($row2->markid).'"  data-toggle="tooltip" data-placement="left" title="Change">'.'<strong>'.$row7->marks.'</strong></button>';
                         }else{
                           $table[$i++][$j] = '';
                         }
                       }else{
                           $table[$i++][$j] = '';
                       }
                  }else{
                    $table[$i++][$j] = '';
                  }

                }
              }
            }
              }
                  return array('result' => true, 'msg' => $table);
         }
         return array('result' => false, 'msg' => '');
     }
     public function update_labinternal_marks($regno,$markid,$staffid, $nmark,$natt,$maxatt, $cycle){
             if ($nmark=='' || $nmark==null) {
                 $nmark=null;
                 $gtotalto50=null;
                 $gtotalto100=null;
                 $gtotalto15=null;
             }else{
               if($nmark !='AB'){
                 $gtotalto50=$nmark /100 * 50;
                 $gtotalto100=$nmark;
                 $gtotalto15=$nmark /100 * 15;
               }else{
                 $gtotalto50='AB';
                 $gtotalto100=-1;
                 $gtotalto15=-1;
               }
               }
               $this->db->select('distinct(subcode)');
               $this->db->where('markid',$markid);
               $ksql=$this->db->get('sublink');
               if($ksql->num_rows() >0){
                 $subcode=$ksql->row()->subcode;
               }
               $register_no=$regno;
               $gtotal=$gtotalto50;
               if($gtotal != 'AB'){
                 $gtotal=$gtotalto100;
               }
               $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'lab',1,$natt,$cycle);
               $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
              $idata=array('register_no'=>$register_no,'subject_code'=>$subcode,'marks'=>$gtotal,'attendance'=>$satt,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
              $udata=array('marks'=>$gtotal,'attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
              $this->db->select('marks');
              $this->db->where($data);
              $query=$this->db->get('final_internal_marks');
              if ($query->num_rows() >0) {
                  $this->db->set($udata);
                  $this->db->where($data);
                  $this->db->update('final_internal_marks');
              } else {
                  $this->db->insert('final_internal_marks', $idata);
              }
               $data=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle);
               $idata=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle,'gtotal'=>$gtotalto50,'gtotalto15'=>$gtotalto15,'gtotalto100'=>$gtotalto100,'attendance'=>$natt,'attper'=>$satt);
               $udata=array('gtotal'=>$gtotalto50,'gtotalto15'=>$gtotalto15,'gtotalto100'=>$gtotalto100,'attendance'=>$natt,'attper'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
               $this->db->select('gtotal');
               $this->db->where($data);
               $query=$this->db->get('internal_marks_lab');
               if ($query->num_rows()>0) {
                   $this->db->set($udata);
                   $this->db->where($data);
                   $this->db->update('internal_marks_lab');
               } else {
                   $this->db->insert('internal_marks_lab', $idata);
               }
              return array('result' => TRUE, 'msg' =>'Lab / Project Marks and Attendance Updated Successfully!');
     }
     public function update_labensem_marks($regno,$markid,$staffid,$nmark,$cycle){
            if ($nmark=='' || $nmark==null) {
             $nmark=null;
            }

            $this->db->select('distinct(subcode)');
            $this->db->where('markid',$markid);
            $ksql=$this->db->get('sublink');
            if($ksql->num_rows() >0){
              $subcode=$ksql->row()->subcode;
            }
           //   $register_no=$regno;
           //  $gtotal=$nmark;
           //  $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
           // $idata=array('register_no'=>$register_no,'subject_code'=>$subcode,'marks'=>$gtotal,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
           // $udata=array('marks'=>$gtotal,'modified_time'=>date("Y-m-d h:i:sa"));
           // $this->db->select('marks');
           // $this->db->where($data);
           // $query=$this->db->get('final_internal_marks');
           // if ($query->num_rows() >0) {
           //     $this->db->set($udata);
           //     $this->db->where($data);
           //     $this->db->update('final_internal_marks');
           // } else {
           //     $this->db->insert('final_internal_marks', $idata);
           // }
               $data=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle);
               $idata=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle,'marks'=>$nmark);
               $udata=array('marks'=>$nmark,'modified_time'=>date("Y-m-d h:i:sa"));
               $this->db->select('marks');
               $this->db->where($data);
               $query=$this->db->get('esemlab_marks');
               if ($query->num_rows()>0) {
                   $this->db->set($udata);
                   $this->db->where($data);
                   $this->db->update('esemlab_marks');
               } else {
                   $this->db->insert('esemlab_marks', $idata);
               }
              return array('result' => TRUE, 'msg' =>'End Sem Lab /Project Marks Updated Successfully!');
     }

     public function update_endsemtcp_marks($regno,$markid,$staffid,$nmark,$cycle){
            if ($nmark=='' || $nmark==null) {
             $nmark=null;
            }
            $this->db->select('distinct(subcode)');
            $this->db->where('markid',$markid);
            $ksql=$this->db->get('sublink');
            if($ksql->num_rows() >0){
              $subcode=$ksql->row()->subcode;
            }
               $data=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle);
               $idata=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'cycle'=>$cycle,'marks'=>$nmark);
               $udata=array('marks'=>$nmark,'modified_time'=>date("Y-m-d h:i:sa"));
               $this->db->select('marks');
               $this->db->where($data);
               $query=$this->db->get('endsem_tcpc_lab_marks');
               if ($query->num_rows()>0) {
                   $this->db->set($udata);
                   $this->db->where($data);
                   $this->db->update('endsem_tcpc_lab_marks');
               } else {
                   $this->db->insert('endsem_tcpc_lab_marks', $idata);
               }
              return array('result' => TRUE, 'msg' =>'End sem TCP lab mark updated successfully!');
     }
     public function update_assignment_marks($regno,$markid,$staffid,$nmark,$ass,$cycle){
       if ($nmark=='' || $nmark==null) {
        $nmark=null;
       }
       if($ass==1) $tab='ass1';
       else if($ass==2) $tab='ass2';
       $this->db->select('distinct(subcode)');
       $this->db->where('markid',$markid);
       $ksql=$this->db->get('sublink');
       if($ksql->num_rows() >0){
         $subcode=$ksql->row()->subcode;
       }
       $register_no=$regno;
       $gtotal=$marks=$nmark;
       $intmarks=$this->GM->calculate_internal($register_no,$subcode, 'assignment',$ass,$marks,$cycle);
       $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
      $idata=array('register_no'=>$register_no,'subject_code'=>$subcode,$tab=>$gtotal,'marks'=>$intmarks,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
      $udata=array($tab=>$gtotal,'marks'=>$intmarks,'modified_time'=>date("Y-m-d h:i:sa"));
      $this->db->select($tab);
      $this->db->where($data);
      $query=$this->db->get('final_internal_marks');
      if ($query->num_rows() >0) {
          $this->db->set($udata);
          $this->db->where($data);
          $this->db->update('final_internal_marks');
      } else {
          $this->db->insert('final_internal_marks', $idata);
      }
       $data=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'assignment'=>$ass,'cycle'=>$cycle);
       $idata=array("register_no"=>$regno,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'assignment'=>$ass,'cycle'=>$cycle,'marks'=>$nmark);
       $udata=array('marks'=>$nmark,'modified_time'=>date("Y-m-d h:i:sa"));
       $this->db->select('marks');
       $this->db->where($data);
       $query=$this->db->get('assignment_marks');
       if ($query->num_rows()>0) {
           $this->db->set($udata);
           $this->db->where($data);
           $this->db->update('assignment_marks');
       } else {
           $this->db->insert('assignment_marks', $idata);
       }
      return array('result' => TRUE, 'msg' =>'Assignment Marks Updated Successfully!');
     }
public function update_sat_marks($register_no, $markid, $staffid, $sat, $gtotal, $gtotalto100,$gtotalto15, $attendance, $attper, $cycle){

     $this->db->select('distinct(subcode)');
     $this->db->where('markid',$markid);
     $ksql=$this->db->get('sublink');
     if($ksql->num_rows() >0){
       $subcode=$ksql->row()->subcode;
     }

     $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'sat'=>$sat,'cycle'=>$cycle);
     $idata=array('register_no'=>$register_no,'subject_code'=>$subcode,'markid'=>$markid,'staffid'=>$staffid,'sat'=>$sat,'gtotal'=>$gtotal,'gtotalto15'=>$gtotalto15,'gtotalto100'=>$gtotalto100,'attendance'=>$attendance,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>null);
     $udata=array('gtotal'=>$gtotal,'gtotalto15'=>$gtotalto15,'gtotalto100'=>$gtotalto100,'attendance'=>$attendance,'attper'=>$attper,'remarks'=>null,'modified_time'=>date("Y-m-d h:i:sa"));
     $this->db->select("register_no,markid,staffid,sat,cycle");
     $this->db->where($data);
     $query=$this->db->get('sat_marks');
     if ($query->num_rows() >0) {
         $this->db->set($udata);
         $this->db->where($data);
         $this->db->update('sat_marks');
     } else {
         $this->db->insert('sat_marks', $idata);
     }

     if($gtotal != 'AB'){
       $gtotal=$gtotalto100;
     }

       $intmarks=$this->GM->calculate_internal($register_no,$subcode, 'sat',1,$gtotal,$cycle);
         $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'sat',1,$attendance,$cycle);
     $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
    $idata=array('register_no'=>$register_no,'subject_code'=>$subcode,'sat'=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
    $udata=array('sat'=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
    $this->db->select('sat');
    $this->db->where($data);
    $query=$this->db->get('final_internal_marks');
    if ($query->num_rows() >0) {
        $this->db->set($udata);
        $this->db->where($data);
        $this->db->update('final_internal_marks');
    } else {
        $this->db->insert('final_internal_marks', $idata);
    }
      return array('result' => TRUE, 'msg' =>'SAT Marks Updated Successfully!');
    }
    public function update_cat_marks_r2025($register_no, $markid, $staffid, $cat, $a1, $a2, $a3,  $b4a, $b4b, $b5a, $b5b, $c6a, $c6b, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle){
         $data=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);

         $idata=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'a1'=>$a1,'a2'=>$a2,'a3'=>$a3,'b4a'=>$b4a,'b4b'=>$b4b,'b5a'=>$b5a,'b5b'=>$b5b,'c6a'=>$c6a,'c6b'=>$c6b,
      'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>null);

         $udata=array('a1'=>$a1,'a2'=>$a2,'a3'=>$a3,'b4a'=>$b4a,'b4b'=>$b4b,'b5a'=>$b5a,'b5b'=>$b5b,'c6a'=>$c6a,'c6b'=>$c6b,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'remarks'=>null,'modified_time'=>date("Y-m-d h:i:sa"));
         $this->db->select("register_no,markid,staffid,cat,cycle");
         $this->db->where($data);
         $query=$this->db->get('internal_marks_r2025');
         //var_dump($data);
         if ($query->num_rows() >0) {
             $this->db->set($udata);
             $this->db->where($data);
             $this->db->update('internal_marks_r2025');
         } else {
             $this->db->insert('internal_marks_r2025', $idata);
         }
         if($cat==1) $tab='cat1';
         else if($cat==2) $tab='cat2';
         elseif($cat==3) $tab='cat3';
         else $tab='sat';
         $this->db->select('distinct(subcode)');
         $this->db->where('markid',$markid);
         $ksql=$this->db->get('sublink');
         if($ksql->num_rows() >0){
           $subcode=$ksql->row()->subcode;
         }
         if($gtotal != 'AB'){
           $gtotal=$gtotalto100;
         }
         if($cat==4){
           $intmarks=$this->GM->calculate_internal($register_no,$subcode,'sat',1,$gtotal,$cycle);
           $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'sat',1,$attendance,$cycle);
           }else{
               $intmarks=$this->GM->calculate_internal($register_no,$subcode, 'cat',$cat,$gtotal,$cycle);
                $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'cat',$cat,$attendance,$cycle);
             }

         $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
        $idata=array('register_no'=>$register_no,'subject_code'=>$subcode, $tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
        $udata=array($tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
        $this->db->select($tab);
        $this->db->where($data);
        $query=$this->db->get('final_internal_marks');
        if ($query->num_rows() >0) {
            $this->db->set($udata);
            $this->db->where($data);
            $this->db->update('final_internal_marks');
        } else {
            $this->db->insert('final_internal_marks', $idata);
        }
           return array('result' => TRUE, 'msg' =>'CAT '.$cat. ' Marks Updated Successfully!');
    }
     public function update_cat_marks_r2021($register_no, $markid, $staffid, $cat, $a1, $a2, $a3, $a4, $b5, $b6, $b7, $c8a, $c8b, $c9a, $c9b, $c10a, $c10b, $c11a, $c11b, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle)
     {
         $data=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);
         $idata=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'a1'=>$a1,'a2'=>$a2,'a3'=>$a3,'a4'=>$a4,'b5'=>$b5,'b6'=>$b6,'b7'=>$b7,'c8a'=>$c8a,'c8B'=>$c8b,
      'c9a'=>$c9a,'c9b'=>$c9b,'c10a'=>$c10a,'c10b'=>$c10b,'c11a'=>$c11a,'c11b'=>$c11b,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>null);
         $udata=array('a1'=>$a1,'a2'=>$a2,'a3'=>$a3,'a4'=>$a4,'b5'=>$b5,'b6'=>$b6,'b7'=>$b7,'c8a'=>$c8a,'c8b'=>$c8b,
      'c9a'=>$c9a,'c9b'=>$c9b,'c10a'=>$c10a,'c10b'=>$c10b,'c11a'=>$c11a,'c11b'=>$c11b,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'remarks'=>null,'modified_time'=>date("Y-m-d h:i:sa"));
         $this->db->select("register_no,markid,staffid,cat,cycle");
         $this->db->where($data);
         $query=$this->db->get('internal_marks_r2021');
         //var_dump($data);
         if ($query->num_rows() >0) {
             $this->db->set($udata);
             $this->db->where($data);
             $this->db->update('internal_marks_r2021');
         } else {
             $this->db->insert('internal_marks_r2021', $idata);
         }
         if($cat==1) $tab='cat1';
         else if($cat==2) $tab='cat2';
         elseif($cat==3) $tab='cat3';
         else $tab='sat';
         $this->db->select('distinct(subcode)');
         $this->db->where('markid',$markid);
         $ksql=$this->db->get('sublink');
         if($ksql->num_rows() >0){
           $subcode=$ksql->row()->subcode;
         }
         if($gtotal != 'AB'){
           $gtotal=$gtotalto100;
         }
         if($cat==4){
           $intmarks=$this->GM->calculate_internal($register_no,$subcode,'sat',1,$gtotal,$cycle);
           $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'sat',1,$attendance,$cycle);
           }else{
               $intmarks=$this->GM->calculate_internal($register_no,$subcode, 'cat',$cat,$gtotal,$cycle);
                $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'cat',$cat,$attendance,$cycle);
             }

         $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
        $idata=array('register_no'=>$register_no,'subject_code'=>$subcode, $tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
        $udata=array($tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
        $this->db->select($tab);
        $this->db->where($data);
        $query=$this->db->get('final_internal_marks');
        if ($query->num_rows() >0) {
            $this->db->set($udata);
            $this->db->where($data);
            $this->db->update('final_internal_marks');
        } else {
            $this->db->insert('final_internal_marks', $idata);
        }
           return array('result' => TRUE, 'msg' =>'CAT '.$cat. ' Marks Updated Successfully!');
     }
     public function update_cat_marks_general($register_no, $markid, $staffid, $cat, $gtotal, $gtotalto100,$gtotalto15, $attendance, $attper, $cycle)
     {
                   $data=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);
                   $idata=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'gtotal'=>$gtotal,'gtotalto15'=>$gtotalto15,'gtotalto100'=>$gtotalto100,'attendance'=>$attendance,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>null);
                   $udata=array('gtotal'=>$gtotal,'gtotalto15'=>$gtotalto15,'gtotalto100'=>$gtotalto100,'attendance'=>$attendance,'attper'=>$attper,'remarks'=>null,'modified_time'=>date("Y-m-d h:i:sa"));
                   $this->db->select("register_no,markid,staffid,cat,cycle");
                   $this->db->where($data);
                   $query=$this->db->get('internal_marks_general');
                   if ($query->num_rows() >0) {
                       $this->db->set($udata);
                       $this->db->where($data);
                       $this->db->update('internal_marks_general');
                   } else {
                       $this->db->insert('internal_marks_general', $idata);
                   }
                   if($cat==1) $tab='cat1';
                   else if($cat==2) $tab='cat2';
                   elseif($cat==3) $tab='cat3';
                   else $tab='sat';
                   $this->db->select('distinct(subcode)');
                   $this->db->where('markid',$markid);
                   $ksql=$this->db->get('sublink');
                   if($ksql->num_rows() >0){
                     $subcode=$ksql->row()->subcode;
                   }
                   if($gtotal != 'AB'){
                     $gtotal=$gtotalto100;
                   }
                   if($cat==3){
                     $intmarks=$this->GM->calculate_internal($register_no,$subcode,'lab',1,$gtotal,$cycle);
                     $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'lab',1,$attendance,$cycle);
                   }else if($cat==1 || $cat==2){
                         $intmarks=$this->GM->calculate_internal($register_no,$subcode, 'cat',$cat,$gtotal,$cycle);
                          $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'cat',$cat,$attendance,$cycle);
                       }
                   $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
                  $idata=array('register_no'=>$register_no,'subject_code'=>$subcode, $tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
                  $udata=array($tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
                  $this->db->select($tab);
                  $this->db->where($data);
                  $query=$this->db->get('final_internal_marks');
                  if ($query->num_rows() >0) {
                      $this->db->set($udata);
                      $this->db->where($data);
                      $this->db->update('final_internal_marks');
                  } else {
                      $this->db->insert('final_internal_marks', $idata);
                  }
                    return array('result' => TRUE, 'msg' =>'CAT '.$cat. ' Marks Updated Successfully!');
       }
       public function update_cat_marks_r2018($register_no, $markid, $staffid, $cat, $A1, $A2, $A3, $A4, $A5, $A6, $B7A, $B7B, $B8A, $B8B, $B9A, $B9B, $C10A, $C10B, $C11A, $C11B, $C12A, $C12B, $C13A, $C13B, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle)
       {
           $data=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);
           $idata=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'A5'=>$A5,'A6'=>$A6,'B7A'=>$B7A,'B7B'=>$B7B,'B8A'=>$B8A,'B8B'=>$B8B,
        'B9A'=>$B9A,'B9B'=>$B9B,'C10A'=>$C10A,'C10B'=>$C10B,'C11A'=>$C11A,'C11B'=>$C11B,'C12A'=>$C12A,'C12B'=>$C12B,'C13A'=>$C13A,'C13B'=>$C13B,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>null);
           $udata=array('A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'A5'=>$A5,'A6'=>$A6,'B7A'=>$B7A,'B7B'=>$B7B,'B8A'=>$B8A,'B8B'=>$B8B,
        'B9A'=>$B9A,'B9B'=>$B9B,'C10A'=>$C10A,'C10B'=>$C10B,'C11A'=>$C11A,'C11B'=>$C11B,'C12A'=>$C12A,'C12B'=>$C12B,'C13A'=>$C13A,'C13B'=>$C13B,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'remarks'=>null,'modified_time'=>date("Y-m-d h:i:sa"));
           $this->db->select("register_no,markid,staffid,cat,cycle");
           $this->db->where($data);
           $query=$this->db->get('internal_marks_r2018');
           if ($query->num_rows() >0) {
               $this->db->set($udata);
               $this->db->where($data);
               $this->db->update('internal_marks_r2018');
           } else {
               $this->db->insert('internal_marks_R2018', $idata);
           }
           if($cat==1) $tab='cat1';
           else if($cat==2) $tab='cat2';
           elseif($cat==3) $tab='cat3';
           else $tab='sat';
           $this->db->select('distinct(subcode)');
           $this->db->where('markid',$markid);
           $ksql=$this->db->get('sublink');
           if($ksql->num_rows() >0){
             $subcode=$ksql->row()->subcode;
           }
           if($gtotal != 'AB'){
             $gtotal=$gtotalto100;
           }
           $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
          $idata=array('register_no'=>$register_no,'subject_code'=>$subcode, $tab=>$gtotal,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
          $udata=array($tab=>$gtotal,'modified_time'=>date("Y-m-d h:i:sa"));
          $this->db->select($tab);
          $this->db->where($data);
          $query=$this->db->get('final_internal_marks');
          if ($query->num_rows() >0) {
              $this->db->set($udata);
              $this->db->where($data);
              $this->db->update('final_internal_marks');
          } else {
              $this->db->insert('final_internal_marks', $idata);
          }
             return array('result' => TRUE, 'msg' =>'CAT '.$cat. ' Marks Updated Successfully!');
       }
       public function update_cat_marks_eg($register_no, $markid, $staffid, $cat, $A1, $A2, $A3, $A4, $B5, $B6, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle)
       {
             $data=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'cycle'=>$cycle);
             $idata=array('register_no'=>$register_no,'markid'=>$markid,'staffid'=>$staffid,'cat'=>$cat,'A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'B5'=>$B5,'B6'=>$B6,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'cycle'=>$cycle,'remarks'=>null);
             $udata=array('A1'=>$A1,'A2'=>$A2,'A3'=>$A3,'A4'=>$A4,'B5'=>$B5,'B6'=>$B6,'gtotal'=>$gtotal,'gtotalto100'=>$gtotalto100,'gtotalto15'=>$gtotalto15,'attendance'=>$attendance,'attper'=>$attper,'remarks'=>null,'modified_time'=>date("Y-m-d h:i:sa"));
             $this->db->select("register_no,markid,staffid,cat,cycle");
             $this->db->where($data);
             $query=$this->db->get('internal_marks_eg');
             if ($query->num_rows() >0) {
                 $this->db->set($udata);
                 $this->db->where($data);
                 $this->db->update('internal_marks_eg');
             } else {
                 $this->db->insert('internal_marks_eg', $idata);
             }
             if($cat==1) $tab='cat1';
             else if($cat==2) $tab='cat2';
             elseif($cat==3) $tab='cat3';
             else $tab='sat';
             $this->db->select('distinct(subcode)');
             $this->db->where('markid',$markid);
             $ksql=$this->db->get('sublink');
             if($ksql->num_rows() >0){
               $subcode=$ksql->row()->subcode;
             }
             if($gtotal != 'AB'){
               $gtotal=$gtotalto100;
             }
             if($cat==4){
               $intmarks=$this->GM->calculate_internal($register_no,$subcode,'sat',1,$gtotal,$cycle);
               $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'sat',1,$attendance,$cycle);
               }else{
                   $intmarks=$this->GM->calculate_internal($register_no,$subcode, 'cat',$cat,$gtotal,$cycle);
                    $satt=$this->GM->calculate_attendance($register_no,$markid,$subcode,'cat',$cat,$attendance,$cycle);
                 }
             $data=array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle);
            $idata=array('register_no'=>$register_no,'subject_code'=>$subcode, $tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'cycle'=>$cycle,'modified_time'=>date("Y-m-d h:i:sa"));
            $udata=array($tab=>$gtotal,'marks'=>$intmarks,'attendance'=>$satt,'modified_time'=>date("Y-m-d h:i:sa"));
            $this->db->select($tab);
            $this->db->where($data);
            $query=$this->db->get('final_internal_marks');
            if ($query->num_rows() >0) {
                $this->db->set($udata);
                $this->db->where($data);
                $this->db->update('final_internal_marks');
            } else {
                $this->db->insert('final_internal_marks', $idata);
            }
              return array('result' => TRUE, 'msg' =>'CAT '.$cat. ' Marks Updated Successfully!');
           }
           public function get_sublink_info($program,$batch,$sem,$section,$subcode,$cycle){
            if($section==NULL || $section=='' || $section=='all'){
                $data = array('program'=>$program,'batch' => $batch,'sem'=>$sem,'subcode'=>$subcode,'cycle'=>$cycle);
            }else{
              $data = array('program'=>$program,'batch' => $batch,'sem'=>$sem,'section'=>$section,'subcode'=>$subcode,'cycle'=>$cycle);
            }
             $this->db->select('*');
             $this->db->where($data);
             $query = $this->db->get('sublink');
             if ($query->num_rows() > 0) {
                 $row = $query->row();
                  $res['markid']   = $row->markid;
                 $res['program']   = $row->program;
                 $res['batch']     = $row->batch;
                 $res['regulation']= $row->regulation;
                 $res['section']   = $row->section;
                 $res['subcode']   = $row->subcode;
                 $res['cycle']     =$row->cycle;
                 $res['cyclename'] = date('M Y', strtotime($row->cycle));
                 $res['subcode']   = $row->subcode;
                 $res['staffid']   = $row->staffid;
                 $res['sem']       = $row->sem;
                 $res['type']       = $row->type;
                 $res['num_of_staffs']  = $query->num_rows();
                 if ($row->section==''|| $row->section==null) {
                     $res['section']='';
                 }
             }
             return $res;
             }

public function answerbookdetails($date,$session,$cycle){
           ob_start();
           define('FPDF_FONTPATH',APPPATH .'plugins/font/');
            require(APPPATH .'plugins/fpdf.php');
            require(APPPATH .'plugins/mc_table.php');
            require(APPPATH .'plugins/rotate.php');
            require(APPPATH .'plugins/pdf_qpdetails.php');
           $pdf = new PDF('P', 'mm','A4');
           $date=date("Y-m-d", strtotime($date));
         if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
         if(strtolower(date("M", strtotime($cycle)))=='nov') $month='Nov / Dec';
         $year  = date("Y", strtotime($cycle));
         $session2  = $month.' '.$year;
         $examdate =date("d-m-Y", strtotime($date));
         $pdf->SetTitle('Details of Answer books '.' '.$session2.' ('.$examdate.')');
         $pdf->SetMargins(6, 2, 6, 2);
          $pdf->AliasNbPages();
             $this->db->select('distinct(b.subject_code) as subcode,b.session,a.subject_name,a.regulation');
             $this->db->from('subject a');
             $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
             $this->db->where(array('b.exam_date'=>$date,'b.cycle'=>$cycle));
            $sql= $this->db->get();
            if($sql->num_rows() >0){
              foreach ($sql->result() as $row1) {
                 $new_page = TRUE;
                 $footer = false;
                $subject_code =$row1->subcode;
                $subname      =$row1->subject_name;
                $regulation   =$row1->regulation;
                if($row1->session=='AN'){
                   $ses='Afternoon (02.00 P.M. to 05.00 PM)';
                }else{
                   $ses='Forenoon (10.00 A.M. to 01.00 PM)';
                }
                $register_count=0;
                $student_present=0;
                $malpractice=0;
                $absentcount=0;
                $register=array();
                $present=array();
                $absent=array();
                $dummynos=array();
                $absentdummy='';
                $absentees='';
                $sas='';
                $sadummy='';
                $mpdummy='';
                $mpregnos='';
                $sacount=0;
                $this->db->select('distinct(a.register_no) as regno');
                $this->db->from('student a');
                $this->db->join('student_course_registration b','a.register_no=b.register_no');
                $this->db->join('mapping c','b.registration_id=c.registration_id');
                $this->db->where(array('c.exam_registration_date'=>$cycle,'b.subject_code'=>$subject_code,'a.status'=>'active'));
                $sql2=$this->db->get();
                // if($sql2->num_rows() ==0){
                //   $this->db->select('distinct(a.register_no) as regno');
                //   $this->db->from('student a');
                //   $this->db->join('student_course_registration_r2021 b','a.register_no=b.register_no');
                //   $this->db->join('mapping_r2021 c','b.registration_id=c.registration_id');
                //   $this->db->where(array('c.exam_registration_date'=>$cycle,'b.subject_code'=>$subject_code,'a.status'=>'active'));
                //   $sql2=$this->db->get();
                    if($sql2->num_rows() >0){
                  foreach($sql2->result() as $row2){
                    $register_count=$register_count+1;
                    $register[]=$row2->regno;
                    }
                   }
                  //}
     // $batch=substr($row5->year_of_joining,-2);
                if(substr($subject_code,0,1)=='U'){
                   $degree='UG';
                  }else{
                    $degree='PG';
                    }
                 if($session==NULL || $session==''){
                   $this->db->select('*');
                   $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'subject_code'=>$subject_code,'cycle'=>$cycle));
                 //  $this->db->where_in('status',array(0,2));
                   $this->db->order_by('dummyno');
                   $query = $this->db->get('dummyno');
                   }else{
                     if($subject_code=='UGE2177' || $subject_code=='UGE3176'){
                          if($session=='FN'){
                            $ses='Forenoon (10.00 A.M. to 01.00 PM)';
                            $this->db->select('*');
                            $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'session'=>$session,'subject_code'=>$subject_code,'cycle'=>$cycle));
                          //  $this->db->where_in('status',array(0,2));
                            $this->db->order_by('dummyno');
                             $query = $this->db->get('dummyno');
                            }else{
                             $ses='Afternoon (02.00 P.M. to 05.00 PM)';
                             $this->db->select('*');
                             $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'session'=>'FN','subject_code'=>$subject_code,'cycle'=>$cycle));
                            // $this->db->where_in('status',array(0,2));
                             $this->db->order_by('dummyno');
                              $query = $this->db->get('dummyno');
                              if($query->num_rows() >0) {
                               $fncount=$query->num_rows();
                                 }
                                 $this->db->select('*');
                                 $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'session'=>$session,'subject_code'=>$subject_code,'cycle'=>$cycle));
                                 //$this->db->where_in('status',array(0,2));
                                 $this->db->order_by('dummyno');
                                 $query = $this->db->get('dummyno');
                            }
                       }else{
                         $this->db->select('*');
                         $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'subject_code'=>$subject_code,'cycle'=>$cycle));
                        // $this->db->where_in('status',array(0,2));
                         $this->db->order_by('dummyno');
                          $query = $this->db->get('dummyno');
                         }
                     }
                       if($query->num_rows() >0) {
                         foreach($query->result() as $row3)
                           {
                             if($row3->status==1){
                               $absentees.=$row3->register_no.', ';
                               $absentdummy.=$row3->dummyno.', ';
                             }else if($row3->status ==3){
                               $sacount=$sacount+1;
                               $sas.=$row3->register_no.', ';
                               $sadummy.=$row3->dummyno.', ';
                               }else{
                                 if($row3->status==2){
                                   $mpregnos.=$row3->register_no.', ';
                                   $mpdummy.=$row3->dummyno.', ';
                                   $malpractice=$malpractice+1;
                                   }
                                   $present[]=$row3->register_no;
                                   $dummynos[]=$row3->dummyno;
                                   $student_present=$student_present+1;
                                 }
                          }
                          $absentees=substr($absentees,0,-2);
                          $absentdummy=substr($absentdummy,0,-2);
                          $sas=substr($sas,0,-2);
                          $sadummy=substr($sasdummy,0,-2);
                          $mpregnos=substr($mpregnos,0,-2);
                          $mpdummy=substr($mpdummy,0,-2);
                          if($absentees=='') $absentees='-';
                          if($absentdummy=='') $absentdummy='-';
                          if($sas=='') $sas='-';
                          if($sadummy=='') $sadummy='-';
                          if($mpregnos=='') $mpregnos='-';
                          if($mpdummy=='') $mpdummy='-';
                        //  if($fncount >0){
                        //    }else{
                          //    }
                              if($fncount >0){
                                $noofbundle=ceil(count($dummynos)+$fncount/100);
                                $noofpackets=ceil(count($dummynos)+$fncount/25);
                              }else{
                                $noofbundle=ceil(count($dummynos)/100);
                                $noofpackets=ceil(count($dummynos)/25);
                              }
                           $absentcount=$register_count - $student_present -$sacount;
                              $bundlno=$pcktno=1;
                              $count=$dcount=0;$tempdummynos=array();
                              $firstval=$currentval=$set=$k=$n=0;
                              if(count($dummynos) >0){
                                $np=0;
                                  foreach($dummynos as $val){
                                    if($count==0){
                                      $firstval=substr($val,0,4);
                                      }
                                      $currentval=substr($val,0,4);
                                      if($currentval !=$firstval){
                                        $set=1;
                                        $firstval=$currentval;
                                        $pdf->SetX(5);
                                        $pdf->SetFont('Arial','',12);
                                        $pdf->SetWidths(array(30,30,50,10,50,30));
                                        $pdf->SetAligns(array('C','C','C','C','C','C'));
                                        $pdf->Row(array($bundlno,$pcktno,min($tempdummynos),'To',max($tempdummynos),$dcount));
                                       $tempdummynos=array();
                                        $dcount=0;
                                        $k=1;
                                        } //else{
                                    if ($new_page) {
                                       $new_page = false;
                                       $footer = true;
                                       $pdf->AddPage();
                                       $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 20);
                                       $pdf->SetY(6);
                                       $pdf->SetFont('Arial', 'B', 14);
                                       $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                                       $pdf->Ln(6);
                                       //$pdf->SetX(45);
                                       $pdf->SetFont('Arial', '', 11);
                                       $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                                       $pdf->Ln(6);
                                       // $pdf->SetFont('Arial', 'B', 12);
                                       // $pdf->Cell(0, 10, 'Rajiv Gandhi Salai (OMR),', 0, 0, 'C');
                                       // $pdf->Ln(8);
                                       $pdf->SetFont('Arial', 'B', 13);
                                       $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                                       $pdf->Ln(8);
                                       //$pdf->SetX(55);
                                       $pdf->SetFont('Arial', 'B', 12);
                                       $pdf->Cell(0, 10, 'End Semester Theory Examinations '.'('.$degree.')'.' - '.strtoupper($session2).' - [ R - '.$regulation.' ]', 0, 0, 'C');
                                       $pdf->Ln(7);
                                       $pdf->SetFont('Arial', 'B', 12);
                                       $pdf->Cell(0, 10, 'Details of Answer Books - Central Valuation ', 0, 0, 'C');
                                       $pdf->Ln(8);
                                       $pdf->SetX(5);
                                       $pdf->Line(5, 43, 205, 43);
                                       $pdf->Ln(5);
                                       $pdf->SetX(5);
                                      $pdf->SetFont('Arial','',12);
                                      $pdf->SetWidths(array(80,120));
                                      $pdf->SetAligns(array('L','C'));
                                      $pdf->Row(array('Programme:',$degree));
                                      $pdf->SetX(5);
                                     $pdf->SetFont('Arial','',12);
                                     $pdf->SetWidths(array(80,120));
                                     $pdf->SetAligns(array('L','C'));
                                     $pdf->Row(array('Subject Code and Name:',$subject_code.' - '.$subname));
                                       $pdf->SetX(5);
                                       $pdf->SetFont('Arial','',12);
                                        $pdf->SetWidths(array(80,120));
                                       $pdf->SetAligns(array('L','C'));
                                       $pdf->Row(array('Date and Session of the Examination:',$examdate.', '.date("l", strtotime($date))));
                                        $pdf->SetX(5);
                                       $pdf->SetFont('Arial','',12);
                                        $pdf->SetWidths(array(80,120));
                                       $pdf->SetAligns(array('L','C'));
                                       $pdf->Row(array('Total No.of Students Registered:', $register_count));
                                       $pdf->SetX(5);
                                      $pdf->SetFont('Arial','',12);
                                       $pdf->SetWidths(array(80,120));
                                      $pdf->SetAligns(array('L','C'));
                                      $pdf->Row(array('No.of Students Present:', $student_present));
                                       $pdf->SetX(5);
                                       $pdf->SetFont('Arial','',12);
                                        $pdf->SetWidths(array(80,120));
                                       $pdf->SetAligns(array('L','C'));
                                       $pdf->Row(array('No.of Students Absent :',$absentcount));
                                       $pdf->SetX(5);
                                       $pdf->SetFont('Arial','',12);
                                        $pdf->SetWidths(array(80,120));
                                       $pdf->SetAligns(array('L','C'));
                                       $pdf->Row(array('No.of Students SA :',$sacount));
                                       $pdf->SetX(5);
                                      $pdf->SetFont('Arial','',12);
                                       $pdf->SetWidths(array(80,120));
                                      $pdf->SetAligns(array('L','C'));
                                      $pdf->Row(array('No.of Malpractice Cases Registered:', $malpractice));
                                      $pdf->SetX(5);
                                     $pdf->SetFont('Arial','',12);
                                      $pdf->SetWidths(array(80,120));
                                     $pdf->SetAligns(array('L','C'));
                                     $pdf->Row(array('Register No.of Absentees:',$absentees));
                                     $pdf->SetX(5);
                                    $pdf->SetFont('Arial','',12);
                                     $pdf->SetWidths(array(80,120));
                                    $pdf->SetAligns(array('L','C'));
                                    $pdf->Row(array('Register No.of SA:',$sas));
                                     $pdf->SetX(5);
                                    $pdf->SetFont('Arial','',12);
                                    $pdf->SetWidths(array(80,50,20,50));
                                    $pdf->SetAligns(array('L','C','C','C'));
                                    $pdf->Row(array('Dummy Nos.Allotted:',min($dummynos),'To',max($dummynos)));
                                    $pdf->SetX(5);
                                   $pdf->SetFont('Arial','',12);
                                   $pdf->SetWidths(array(50,50,50,50));
                                   $pdf->SetAligns(array('L','C','C','C'));
                                   $pdf->Row(array('No.of Bundles:',$noofbundle,'No.of Packets',$noofpackets));
                                   $pdf->Ln(5);
                                   $pdf->SetX(5);
                                  $pdf->SetFont('Arial','',12);
                                  $pdf->SetWidths(array(30,30,110,30));
                                  $pdf->SetAligns(array('C','C','C','C'));
                                  $pdf->Row_header(array('Bundleno','Packet No',' ','No.of Answer Books'));
                                  }
                                  if($k==1){
                                    $n++;
                                    }
                                      $count++;
                                      $dcount++;
                                      $tempdummynos[]=$val;
                                      if($count%25==0){
                                        if($np==1){
                                           $pdf->Ln(5);
                                           $np=0;
                                          }
                                       $pdf->SetX(5);
                                       $pdf->SetFont('Arial','',12);
                                       $pdf->SetWidths(array(30,30,50,10,50,30));
                                       $pdf->SetAligns(array('C','C','C','C','C','C'));
                                       $pdf->Row(array($bundlno,$pcktno,min($tempdummynos),'To',max($tempdummynos),$dcount));
                                       if($pdf->GetY() >260){
                                        //  $pdf->Ln(5);
                                        $np=1;
                                      $pdf->SetX(5);
                                      $pdf->AddPage();
                                      //   $pdf->SetFont('Arial','',12);
                                      //    $pdf->SetWidths(array(80,120));
                                      //   $pdf->SetAligns(array('L','C'));
                                      //   $pdf->Row(array('No.of Student Absent:',$absentcount));
                                      //   $pdf->SetX(5);
                                      //  $pdf->SetFont('Arial','',12);
                                      //   $pdf->SetWidths(array(80,120));
                                      //  $pdf->SetAligns(array('L','C'));
                                      //  $pdf->Row(array('Register No.of Absentees:',$absentees));
                                      //  $pdf->SetX(5);
                                      // $pdf->SetFont('Arial','',12);
                                      //  $pdf->SetWidths(array(80,120));
                                      // $pdf->SetAligns(array('L','C'));
                                      // $pdf->Row(array('Dummy Nos.of Absentees:',$absentdummy));
                                        // $new_page=true;
                                         }
                                         if($subject_code=='UGE2177' || $subject_code=='UGE3176' && $fncount >0){
                                          $fncount2= ceil($fncount/25);
                                          if($fncount2%25==0){
                                            $pcktno=$fncount2;
                                            }else{
                                              $pcktno=$fncount2-1;
                                            }
                                           $pcktno++;
                                         }else{
                                           $pcktno++;
                                           }
                                        $tempdummynos=array();
                                        $dcount=0;
                                        }
                                        if($subject_code=='UGE2177' || $subject_code=='UGE3176' && $fncount >0){
                                          $fncount3= ceil($fncount/100);
                                          if($fncount%100==0){
                                            $bundlno=$fncount3+ceil($count/100);
                                            }else{
                                              $bundlno=$fncount3-1+ceil($count/100);
                                            }
                                          }else{
                                             $bundlno=ceil($count/100);
                                            }
                                    }
                                    if($dcount >0){
                                      $pdf->SetX(5);
                                      $pdf->SetFont('Arial','',12);
                                      $pdf->SetWidths(array(30,30,50,10,50,30));
                                      $pdf->SetAligns(array('C','C','C','C','C','C'));
                                      $pdf->Row(array($bundlno,$pcktno,min($tempdummynos),'To',max($tempdummynos),$dcount));
                                      }
                                }
                    if($footer==true){
                      $pdf->Ln(5);
                      $pdf->SetX(5);
                     $pdf->SetFont('Arial','',12);
                      $pdf->SetWidths(array(80,120));
                     $pdf->SetAligns(array('L','C'));
                     $pdf->Row(array('No.of Student Absent:',$absentcount));
                     $pdf->SetX(5);
                    $pdf->SetFont('Arial','',12);
                     $pdf->SetWidths(array(80,120));
                    $pdf->SetAligns(array('L','C'));
                    $pdf->Row(array('Register No.of Absentees:',$absentees));
                    $pdf->SetX(5);
                    $pdf->SetFont('Arial','',12);
                    $pdf->SetWidths(array(80,120));
                    $pdf->SetAligns(array('L','C'));
                    $pdf->Row(array('Dummy Nos.of Absentees:',$absentdummy));
                      }
          }
              }
              }
              ob_end_clean();
         $pdf->Output('Details of Answer books '.' '.$session2.' ('.$examdate.')'.'.pdf','I');
          ob_end_flush();
  }
  public function bundlestickers($date,$session,$cycle){
             ob_start();
             define('FPDF_FONTPATH',APPPATH .'plugins/font/');
              require(APPPATH .'plugins/fpdf.php');
              require(APPPATH .'plugins/mc_table.php');
              require(APPPATH .'plugins/rotate.php');
              require(APPPATH .'plugins/pdf_bundleno.php');
           $pdf = new PDF('L', 'mm','A4');
           $date=date("Y-m-d", strtotime($date));
           if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
           if(strtolower(date("M", strtotime($cycle)))=='nov') $month='Nov. / Dec.';
           $year  = date("Y", strtotime($cycle));
           $session2  = $month.' '.$year;
           $examdate =date("d-m-Y", strtotime($date));
           $pdf->SetTitle('Bundle Sticker '.' '.$session2.' ('.$examdate.')');
           $pdf->SetMargins(10, 10, 10, 10);
           $new_page = TRUE;
           $current=0;
               $this->db->select('distinct(b.subject_code) as subcode,b.session,a.subject_name,a.regulation');
               $this->db->from('subject a');
               $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
               $this->db->where(array('b.exam_date'=>$date,'b.cycle'=>$cycle));
              $sql= $this->db->get();
              if($sql->num_rows() >0){
                foreach ($sql->result() as $row1) {
                  $new_page = TRUE;
                  $subject_code =$row1->subcode;
                  $subname      =$row1->subject_name;
                  $regulation   =$row1->regulation;
                  if($row1->session=='AN'){
                     $ses='Afternoon (02.00 P.M. to 05.00 PM)';
                  }else{
                     $ses='Forenoon (10.00 A.M. to 01.00 PM)';
                  }
                  $dummynos=array();
                  $tempdummynos=array();
                  $noofbundle   =0;
                  $noofpackets  =0;
                  $bundlno=$pcktno=1;
                  $count=$dummynocount=$i=0;
                  $fncount=0;
                  $k=0;$n=0;$m=0;
                  $set=0;
                  $firstval=$currentval=0;
                  if(substr($subject_code,0,1)=='U'){
                     $degree='B.E./B.Tech.';
                    }else{
                         if(substr($subject_code,0,2)=='PB')
                        {
                            $degree='M.B.A.';
                        }else{
                           $degree='M.E./M.Tech.';
                        }
                    }
                    if($session==NULL || $session==''){
                      $this->db->select('*');
                      $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'subject_code'=>$subject_code,'cycle'=>$cycle));
                      $this->db->where_in('status',array(0,2));
                      $this->db->order_by('dummyno');
                      $query = $this->db->get('dummyno');
                      }else{
                        if($subject_code=='UGE2177' || $subject_code=='UGE3176'){
                             if($session=='FN'){
                               $ses='Forenoon (10.00 A.M. to 01.00 PM)';
                               $this->db->select('*');
                               $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'session'=>$session,'subject_code'=>$subject_code,'cycle'=>$cycle));
                               $this->db->where_in('status',array(0,2));
                               $this->db->order_by('dummyno');
                                $query = $this->db->get('dummyno');
                               }else{
                                $ses='Afternoon (02.00 P.M. to 05.00 PM)';
                                $this->db->select('*');
                                $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'session'=>'FN','subject_code'=>$subject_code,'cycle'=>$cycle));
                                $this->db->where_in('status',array(0,2));
                                $this->db->order_by('dummyno');
                                 $query = $this->db->get('dummyno');
                                 if($query->num_rows() >0) {
                                  $fncount=$query->num_rows();
                                    }
                                    $this->db->select('*');
                                    $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'session'=>$session,'subject_code'=>$subject_code,'cycle'=>$cycle));
                                    $this->db->where_in('status',array(0,2));
                                    $this->db->order_by('dummyno');
                                    $query = $this->db->get('dummyno');
                               }
                          }else{
                            $this->db->select('*');
                            $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'subject_code'=>$subject_code,'cycle'=>$cycle));
                            $this->db->where_in('status',array(0,2));
                            $this->db->order_by('dummyno');
                             $query = $this->db->get('dummyno');
                            }
                        }
                         if($query->num_rows() >0) {
                          $student_present=$query->num_rows();
                           foreach($query->result() as $row3)
                             {
                                   $dummynos[]=$row3->dummyno;
                            }
                           if($fncount >0){
                             $noofbundle=ceil(count($dummynos)+$fncount/100);
                             $noofpackets=ceil(count($dummynos)+$fncount/25);
                             $_SESSION['noofpackets']=$noofpackets;
                             }else{
                               $noofbundle=ceil(count($dummynos)/100);
                               $noofpackets=ceil(count($dummynos)/25);
                               $_SESSION['noofpackets']=$noofpackets;
                               }
                                if(count($dummynos) >0){
                                    foreach($dummynos as $val){
                                      if($count==0){
                                        $firstval=substr($val,0,4);
                                        }
                                        $currentval=substr($val,0,4);
                                      if ($new_page) {
                                         if($current==3){
                                            $pdf->AddPage();
                                            $new_page = false;
                                          }else{
                                            if($current==0 && $i==0){
                                              $pdf->AddPage();
                                              $new_page = false;
                                              }
                                            }
                                         }
                                         if($currentval !=$firstval){
                                           $firstval=$currentval;
                                           $set=1;
                                           $min=min($tempdummynos);
                                           $max=max($tempdummynos);
                                           $tempdummynos=array();
                                           $k=1;
                                           $m=$dummynocount;
                                           } //else{
                                                         if($k==1){
                                                           $n++;
                                                           }
                                                         $count++;
                                                         $dummynocount++;
                                                         $_SESSION['dummynocount']=$dummynocount;
                                                          $tempdummynos[]=$val;
                                                        if($count%25==0){
                                                         $i++;
                                                         $pdf->SetX(10);
                                                         $pdf->SetFont('Arial','B',18);
                                                         $pdf->SetWidths(array(217,40,20));
                                                         $pdf->SetAligns(array('C','C','C'));
                                                         $pdf->Row_1(array('End Semester Theory Examinations, '.$session2.' ('.$examdate.' '.$row1->session.'), '.date("l", strtotime($date)),'Bundle No.',$bundlno.' / '.$noofbundle));
                                                         $pdf->SetX(10);
                                                         $pdf->SetFont('Arial','B',14);
                                                        $pdf->SetWidths(array(45,172,60));
                                                         $pdf->SetAligns(array('C','C','C'));
                                                         $pdf->Row_2(array('Degree','Subject Code & Subject Name','Number of Answer Books in the Packet'));
                                                         $pdf->SetX(10);
                                                         $pdf->SetFont('Arial','B',20);
                                                        $pdf->SetWidths(array(45,172,60));
                                                         $pdf->SetAligns(array('C','C','C'));
                                                         $pdf->Row_3(array($degree,$subject_code.' - '.$subname,''));
                                                         $pdf->SetX(10);
                                                         if($set==1){
                                                            $set=0;
                                                           if($n>1){
                                                             $pdf->SetFont('Arial','',17.5);
                                                             $pdf->SetWidths(array(277));
                                                            $pdf->SetAligns(array('L'));
                                                              $pdf->Row(array('Dummy Number: From '.$min.'  To  '.$max.'('.$m.') and'.' From '.min($tempdummynos).'  To  '.max($tempdummynos).'('.$n.')'));
                                                             }else{
                                                               $pdf->SetFont('Arial','',20);
                                                               $pdf->SetWidths(array(277));
                                                              $pdf->SetAligns(array('C'));
                                                                 $pdf->Row(array('Dummy Number: From '.$min.'  To  '.$max.'('.$m.') and'.' '.min($tempdummynos).'('.$n.')'));
                                                            }
                                                        }else{
                                                          $pdf->SetFont('Arial','',20);
                                                          $pdf->SetWidths(array(277));
                                                         $pdf->SetAligns(array('C'));
                                                             $pdf->Row(array('Dummy Number: From '.min($tempdummynos).'  To  '.max($tempdummynos)));
                                                         }
                                                         if($i==3){
                                                           $new_page=true;
                                                           $i=0;
                                                           }
                                                           if($subject_code=='UGE2177' || $subject_code=='UGE3176' && $fncount >0){
                                                            $fncount2= ceil($fncount/25);
                                                            if($fncount2%25==0){
                                                              $pcktno=$fncount2;
                                                              }else{
                                                                $pcktno=$fncount2-1;
                                                              }
                                                             $pcktno++;
                                                           }else{
                                                             $pcktno++;
                                                             }
                                                          $tempdummynos=array();
                                                          $dummynocount=0;
                                                          $pdf->Ln(5);
                                                          }
                                            // }
                                           if($subject_code=='UGE2177' || $subject_code=='UGE3176' && $fncount >0){
                                             $fncount3= ceil($fncount/100);
                                             if($fncount%100==0){
                                               $bundlno=$fncount3+ceil($count/100);
                                               }else{
                                                 $bundlno=$fncount3-1+ceil($count/100);
                                               }
                                             }else{
                                                $bundlno=ceil($count/100);
                                               }
                                          $_SESSION['pcktno']=$pcktno;
                                          $_SESSION['bundlno']=$bundlno;
                                      }
                                      if($dummynocount >0){
                                        if($i==0){
                                          $current=1;
                                          }else {
                                            $current=$i;
                                          }
                                        $pdf->SetX(10);
                                        $pdf->SetFont('Arial','B',18);
                                        $pdf->SetWidths(array(217,40,20));
                                        $pdf->SetAligns(array('C','C','C'));
                                        $pdf->Row_1(array('End Semester Theory Examinations, '.$session2.' ('.$examdate.' '.$row1->session.'), '.date("l", strtotime($date)),'Bundle No.',$bundlno.' / '.$noofbundle));
                                        $pdf->SetX(10);
                                        $pdf->SetFont('Arial','B',14);
                                        $pdf->SetWidths(array(45,172,60));
                                        $pdf->SetAligns(array('C','C','C'));
                                        $pdf->Row_2(array('Degree','Subject Code & Subject Name','Number of Answer Books in the Packet'));
                                        $pdf->SetX(10);
                                        $pdf->SetFont('Arial','B',20);
                                        $pdf->SetWidths(array(45,172,60));
                                        $pdf->SetAligns(array('C','C','C'));
                                        $pdf->Row_3(array($degree,$subject_code.' - '.$subname,''));
                                        $pdf->SetX(10);
                                        if($set==1){
                                           $set=0;
                                          if($n>1){
                                            $pdf->SetFont('Arial','',17.5);
                                            $pdf->SetWidths(array(277));
                                           $pdf->SetAligns(array('L'));
                                            $pdf->Row(array('Dummy Number: From '.$min.'  To  '.$max.'('.$m.') and'.' From '.min($tempdummynos).'  To  '.max($tempdummynos).'('.$n.')'));
                                            }else{
                                              $pdf->SetFont('Arial','',20);
                                              $pdf->SetWidths(array(277));
                                             $pdf->SetAligns(array('C'));
                                               $pdf->Row(array('Dummy Number: From '.$min.'  To  '.$max.'('.$m.') and'.' '.min($tempdummynos).'('.$n.')'));
                                           }
                                       }else{
                                         $pdf->SetFont('Arial','',20);
                                         $pdf->SetWidths(array(277));
                                        $pdf->SetAligns(array('C'));
                                            $pdf->Row(array('Dummy Number: From '.min($tempdummynos).'  To  '.max($tempdummynos)));
                                        }
                                        $pdf->Ln(5);
                                        }
                                  }
                    }
                }
                }
                ob_end_clean();
                $pdf->Output('Bundle Sticker '.' '.$session2.' ('.$examdate.')'.'.pdf','I');
                ob_end_flush();
    }
         public function central_valuation_regular_pdf($regulation,$degree,$board,$sem,$chairman,$startdate,$examstartdate,$examenddate){
            $_SESSION['daywise_abstract_statement']=FALSE;
           $_SESSION['consolidated_absentees_statement']=FALSE;
           $_SESSION['absentees_statement']=FALSE;
           $_SESSION['student_result']=FALSE;
           $_SESSION['student_reval_result']=FALSE;
           $_SESSION['despatch_answer_packets']=FALSE;
            $_SESSION['central_valuation']=TRUE;
           ob_start();
           define('FPDF_FONTPATH',APPPATH .'plugins/font/');
            require(APPPATH .'plugins/fpdf.php');
            require(APPPATH .'plugins/mc_table.php');
            require(APPPATH .'plugins/rotate.php');
            require(APPPATH .'plugins/pdf0.php');
           $cycle=$this->session->userdata('cycle');
           $pdf = new PDF('P', 'mm','A4');
           $date=date("d.m.Y", strtotime($examstartdate)).' to '.date("d.m.Y", strtotime($examenddate));
         if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
         if(strtolower(date("M", strtotime($cycle)))=='nov') $month='Nov. / Dec.';
         $year  = date("Y", strtotime($cycle));
         $session2  = $month.' '.$year;
         $pdf->SetTitle('Central Valuation End Semester Theory Examinations [Regular] ('.$degree.'),'.' '.$session2);
         $pdf->SetMargins(6, 2, 6, 2);
          $pdf->AliasNbPages();
           $new_page = TRUE;
              if($degree=='UG'){
                switch($board){
                  case 'english':$subcode='UEN|UHS';$dept='English';break;
                  case 'mathematics':$subcode='UMA';$dept='Maths';break;
                  case 'physics':$subcode='UPH';$dept='Physics';break;
                  case 'chemistry':$subcode='UCY';$dept='Chemistry';break;
                  case 'civil':$subcode='UCE';$dept='Civil';break;
                  case 'mech':$subcode='UME';$dept='Mech';break;
                  case 'chem':$subcode='UCH';$dept='Chemical';break;
                  case 'eee':$subcode='UEE';$dept='EEE';break;
                  case 'ece':$subcode='UEC';$dept='ECE';break;
                  case 'bme':$subcode='UBM';$dept='BME';break;
                  case 'cse':$subcode='UCS';$dept='CSE';break;
                  case 'it':$subcode='UIT';$dept='IT';break;
                  case 'cse&it':$subcode='UGE2176';$dept='CSE and IT';break;
                  //case 'chem&it':$subcode='UGE1576';$dept='Chemical and IT';break;
                  case 'general engineering':$subcode='UGE1576';$dept='General Engineering';break;
                  case 'civil&mech':$subcode='UGE2177|UGE3176';$dept='Civil and Mech';break;
                  case 'research':$subcode='UGA|IGA';$dept='Research (Tamil)';break;
                  case 'management':$subcode='UBA';$dept='Management';break;
                  }
               $subquery="a.subject_code REGEXP '$subcode'";
               }else if($degree=='PG'){
                   switch($board){
                  case 'english':$subcode='IEN|IHS';$dept='English';break;
                 case 'mathematics':$subcode='PMA|IMA';$dept='Maths';break;
                 case 'mech':$subcode='PEY|PMF|PGE';$dept='Mechanical';break;
                 case 'chem':$subcode='PES|PGE';$dept='Chemical';break;
                 case 'eee':$subcode='PPE|PGE';$dept='EEE';break;
                 case 'ece':$subcode='PAE|PCN|PVL|PGE';$dept='ECE';break;
                 case 'bme':$subcode='PMD|PGE';$dept='BME';break;
                 case 'cse':$subcode='PCP|PGE|ICS|IBA';$dept='CSE';break;
                 case 'it' :$subcode='PIF|PGE|IGE';$dept='IT';break;
                 }
                  $subquery="a.subject_code REGEXP '$subcode'";
               }else if($degree=='MBA'){
                  $subquery='a.subject_code like "PBA%"';
                  $dept='MBA';
              }
           $this->db->select('distinct(a.subject_code)');
           $this->db->from('subject a');
           $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
            $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
           $this->db->where(array('b.cycle'=>$cycle,'a.regulation'=>$regulation));
            $this->db->where($subquery);
           $this->db->where('exam_date >=', $examstartdate);
           $this->db->where('exam_date <=', $examenddate);
           $this->db->where_in('c.semester',$sem);
           $this->db->where_not_in('a.type',array('lab','project','ncc','online','vac'));
           $this->db->order_by('a.subject_code');
           $sql1=$this->db->get();
           if($sql1->num_rows() >0){
             $chair=$this->GM->get_staff_info($chairman);
              $sno=1;
           foreach ($sql1->result() as $row1) {
             if ($new_page) {
                $new_page = false;
                $pdf->AddPage();
                $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 12, 22, 17);
                $pdf->SetY(6);
                $pdf->SetFont('Arial', 'B', 14);
                $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                $pdf->Ln(6);
                //$pdf->SetX(45);
                $pdf->SetFont('Arial', '', 11);
                $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                $pdf->Ln(6);
                // $pdf->SetFont('Arial', 'B', 12);
                // $pdf->Cell(0, 10, 'Rajiv Gandhi Salai (OMR),', 0, 0, 'C');
                // $pdf->Ln(8);
                $pdf->SetFont('Arial', 'B', 13);
                $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                $pdf->Ln(6);
                //$pdf->SetX(55);
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->Cell(0, 10, 'Central Valuation '.'-'.' End Semester Theory Examinations [Regular] ('.$degree.'),'.' '.$session2, 0, 0, 'C');
                $pdf->Ln(10);
                $pdf->SetX(165);
                $pdf->SetFont('Arial', '', 12);
                $pdf->Cell(0, 10, 'Date: '.date('d.m.Y'), 0, 0, '');
                $pdf->Ln(10);
                $pdf->SetX(10);
                 $pdf->SetFont('Arial', '', 9.5);
                  $pdf->Cell(0, 10, 'Sub: Appointment of Examiners '.'-'.' Central Valuation '.'-'.' '.$degree.' End Semester Theory Examinations [Regular], '.' '.$session2.' '.'-'.' Reg');
                $pdf->Ln(10);
                $pdf->SetX(10);
                $pdf->SetFont('Arial', '', 12);
                $pdf->Cell(0, 10, 'I am by direction pleased to appoint the following faculty as Examiners for Central Valuation of our');
                $pdf->Ln(7);
                $pdf->SetX(10);
                $pdf->SetFont('Arial', '', 12);
                $pdf->Cell(0, 10, 'End Semester Theory Examinations [Regular] ('.$degree.'),'.$session2.' as per the details given below. ');
                $pdf->Ln(15);
                $pdf->SetX(10);
                $pdf->SetFont('Arial','',12);
                $pdf->SetWidths(array(50,140));
                $pdf->SetAligns(array('L','L'));
                $pdf->Row(array('Board',strtoupper($board)));
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial','',12);
                 $pdf->SetWidths(array(50,140));
                 $pdf->SetAligns(array('L','L'));
                 $pdf->Row(array('Date',$startdate.' Onwards'));
                  $pdf->SetX(10);
                  $pdf->SetFont('Arial','',12);
                 $pdf->SetWidths(array(50,140));
                  $pdf->SetAligns(array('L','L'));
                  $pdf->Row(array('Place of Valuation','Valuation Centre, CoE Office (III Floor, Chemical Engineering Block)'));
                  $pdf->SetX(10);
                  $pdf->SetFont('Arial','',12);
                  $pdf->SetWidths(array(50,140));
                  $pdf->SetAligns(array('L','L'));
                  $pdf->Row(array('Name of the Chairperson','Dr. '.$chair['staffname'].' '.$chair['desg'].' / '.$chair['dept']));

                  $pdf->SetX(10);
                  $pdf->SetFont('Arial','',12);
                  $pdf->SetWidths(array(50,35,35,35,35));
                  $pdf->SetAligns(array('L','L','C','L','C'));
                  $pdf->Row(array('Examinations Held','From Date',date("d.m.Y", strtotime($examstartdate)),'To Date',date("d.m.Y", strtotime($examenddate))));
                  $pdf->Ln(5);
                $pdf->SetX(10);
                $pdf->SetFont('Arial','B',12);
                $pdf->SetWidths(array(13,118,60));
                $pdf->SetAligns(array('C','C','C'));
                $pdf->Row(array('S.No.','Subject Code and Name','Faculty'));
              }
                  $subject_code =$row1->subject_code;
                  $this->db->select('count(distinct(register_no)) as student_count');
                   $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                   $this->db->where_not_in('status',array(1,3));
                  $squery=$this->db->get('dummyno');
                  $squeryrow=$squery->row();
                  $studcount=$squeryrow->student_count;
                  $staffcount=ceil($studcount/50);
                  $subject=$this->GM->get_subject_info($subject_code);
                if($staffcount >0){
                  $this->db->select('distinct(staffid)');
                  $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle));
                  $this->db->order_by('staffid');
                  $query2=$this->db->get('sublink');
                  if($query2->num_rows() > 0){

                    foreach ($query2->result() as $row2) {
                      $st='';
                      $staffid=$row2->staffid;
                      $staff=$this->GM->get_staff_info($staffid);
                       $st=  'Dr. '.$staff['staffname'];
                       $pdf->SetX(10);
                       $pdf->SetFont('Arial','',11);
                         $pdf->SetWidths(array(13,118,60));
                       $pdf->SetAligns(array('C','L','L'));
                       $pdf->Row(array($sno++,$subject_code.' '.$subject['subname'],  $st));
                      }

                  }
                    }
                    if($pdf->GetY() >250){
                      $new_page=true;
                      }
             }
             $pdf->Ln(3);
             $pdf->SetX(10);
             $pdf->SetFont('Arial', '', 12);
             $pdf->Cell(0, 10, 'The Examiners are requested to report to the Camp Officer at 9.00 A.M. during the days of central');
             $pdf->Ln(7);
             $pdf->SetX(10);
             $pdf->SetFont('Arial', '', 12);
             $pdf->Cell(0, 10, 'valuation at the CoE Office. You are eligible for remuneration as per the norms. ');
             $pdf->Ln(8);
             $pdf->SetX(10);
             $pdf->SetFont('Arial', '', 12);
             $pdf->Cell(0, 10, 'I seek your kind cooperation for the successful completion of the Central Valuation. ');
          }
              ob_end_clean();
         $pdf->Output('Central Valuation End Semester Theory Examinations [Regular] ('.$degree.' - '.$dept.') '.$session2.'.pdf','I');
          ob_end_flush();
         }
         public function central_valuation_arrear($regulation,$degree,$board,$sem,$chairman,$startdate,$examstartdate,$examenddate){
          $cycle=$this->session->userdata('cycle');
        $table = '<table>
          <thead>
          <tr>
            <td  class="cell-29" width=10%>S.No</td>
           <td  class="cell-29" width=30%>Subject Code, Subject Name & No.of Scripts</td>
           <td  class="cell-29" width=30%>Handled Faculty</td>
            <td  class="cell-29" width=30%>Faculty</td>
          </tr>
            </thead>';
        $table .= '<tbody>';
             if($degree=='UG'){
               switch($board){
                 case 'english':$subcode='UEN|UHS';$dept='English';break;
                 case 'mathematics':$subcode='UMA';$dept='Maths';break;
                 case 'physics':$subcode='UPH';$dept='Physics';break;
                 case 'chemistry':$subcode='UCY';$dept='Chemistry';break;
                 case 'civil':$subcode='UCE';$dept='Civil';break;
                 case 'mech':$subcode='UME';$dept='Mech';break;
                 case 'chem':$subcode='UCH';$dept='Chemical';break;
                 case 'eee':$subcode='UEE';$dept='EEE';break;
                 case 'ece':$subcode='UEC';$dept='ECE';break;
                 case 'bme':$subcode='UBM';$dept='BME';break;
                 case 'cse':$subcode='UCS';$dept='CSE';break;
                 case 'it':$subcode='UIT';$dept='IT';break;
                 case 'cse&it':$subcode='UGE2176';$dept='CSE and IT';break;
                 //case 'chem&it':$subcode='UGE1576';$dept='Chemical and IT';break;
                 case 'general engineering':$subcode='UGE1576';$dept='General Engineering';break;
                 case 'civil&mech':$subcode='UGE2177|UGE3176';$dept='Civil and Mech';break;
                 case 'research':$subcode='UGA|IGA';$dept='Research (Tamil)';break;
                 case 'management':$subcode='UBA';$dept='Management';break;
                 }
              $subquery="a.subject_code REGEXP '$subcode'";
              }else if($degree=='PG'){
                  switch($board){
                 case 'english':$subcode='IEN|IHS';$dept='English';break;
                case 'mathematics':$subcode='PMA|IMA';$dept='Maths';break;
                case 'mech':$subcode='PEY|PMF|PGE';$dept='Mechanical';break;
                case 'chem':$subcode='PES|PGE';$dept='Chemical';break;
                case 'eee':$subcode='PPE|PGE';$dept='EEE';break;
                case 'ece':$subcode='PAE|PCN|PVL|PGE';$dept='ECE';break;
                case 'bme':$subcode='PMD|PGE';$dept='BME';break;
                case 'cse':$subcode='PCP|PGE|ICS|IBA';$dept='CSE';break;
                case 'it' :$subcode='PIF|PGE|IGE';$dept='IT';break;
                }
                 $subquery="a.subject_code REGEXP '$subcode'";
              }else if($degree=='MBA'){
                 $subquery='a.subject_code like "PBA%"';
                 $dept='MBA';
             }
          $this->db->select('distinct(a.subject_code)');
          $this->db->from('subject a');
          $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
           $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
          $this->db->where(array('b.cycle'=>$cycle,'a.regulation'=>$regulation));
           $this->db->where($subquery);
           $this->db->where('c.registration_date <', $cycle);
          $this->db->where('b.exam_date >=', $examstartdate);
          $this->db->where('b.exam_date <=', $examenddate);
          $this->db->where_in('c.semester',$sem);
          $this->db->where_not_in('a.type',array('lab','project','ncc','online','vac'));
          $this->db->order_by('a.subject_code');
          $sql1=$this->db->get();
        //  print_r($this->db->last_query());
          if($sql1->num_rows() >0){
            $chair=$this->GM->get_staff_info($chairman);
             $sno=1;
             $k=1;
             $n=0;
          foreach ($sql1->result() as $row1) {
                 $subject_code =$row1->subject_code;
                 $this->db->select('*');
                 $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle));
                 $query21=$this->db->get('sublink');
                 if($query21->num_rows() == 0){
                 $sel=$opt=$sub='';
                 $this->db->select('count(distinct(register_no)) as student_count');
                  $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                  $this->db->where_not_in('status',array(1,3));
                 $squery=$this->db->get('dummyno');
                 $squeryrow=$squery->row();
                 $studcount=$squeryrow->student_count;
                 $staffcount=ceil($studcount/50);
                 $subject=$this->GM->get_subject_info($subject_code);
               if($staffcount >0){
                      $sub=$subject_code.' - '.$subject['subname'].'<strong> ('.$studcount.')</strong>';
                      $opt2=$this->GM->get_staff_handled($subject_code);
                         $sel2='<select  data-id="staffs'.$k.'" class="form-control handle">'.$opt2.'</select>';
                   if($studcount <=25){
                    // $this->db->select('internal');
                    // $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                    // $query2=$this->db->get('qpdetails');
                    // if($query2->num_rows() ==1){
                    //   $row2=$query2->row();
                    //     $sel='<select name="staffid['.$subject_code.']"  id="staffid'.$k.'" data-id="staffs'.$k.'" data-type="0" class="form-control faculty"><option value='.$row2->internal.' selected>'.$row2->internal.'</option></select>';
                    //   $table.='<tr>';
                    //   $table.='<td style="text-align:center">'.$sno++.'</td>';
                    //   $table.='<td style="text-align:left"><input type="hidden"  id="subject'.$k.'"  name=subject['.$subject_code.']>'.$sub.'</td>';
                    //     $table.='<td style="text-align:left"><input type="hidden"  id="staffs'.$k.'"  name=staffs['.$subject_code.'] value="'.$row2->internal.'">'.$sel.'</td>';
                    //   $table.='</tr>';
                    //
                    //   }else{
						            $opt=$this->GM->get_staff_iv();
                        $sel='<select name="staffid['.$subject_code.']"  id="staffid'.$k.'" data-id="staffs'.$k.'" data-class="scripts'.$k.'" data-type="0" class="faculty scripts'.$k.'" multiple>'.$opt.'</select>';
                        $table.='<tr>';
                        $table.='<td style="text-align:center">'.$sno++.'</td>';
                        $table.='<td style="text-align:left"><input type="hidden"  id="subject'.$k.'"  name=subject['.$subject_code.']>'.$sub.'</td>';
                        $table.='<td style="text-align:left"><input type="hidden"  id="scripts'.$k.'"  name=scripts['.$subject_code.'] value="'.$studcount.'">'.$sel2.'</td>';
                        $table.='<td style="text-align:left"><input type="hidden"  id="staffs'.$k.'"  name=staffs['.$subject_code.']>'.$sel.'</td>';
                        $table.='</tr>';
					          //  }
                      }else{
                        $opt=$this->GM->get_staff_iv();
                        $sel='<select name="staffid['.$subject_code.']"  id="staffid'.$k.'" data-id="staffs'.$k.'" data-class="scripts'.$k.'" data-type="1" class="faculty scripts'.$k.'" multiple>'.$opt.'</select>';
                        $table.='<tr>';
                        $table.='<td style="text-align:center">'.$sno++.'</td>';
                        $table.='<td style="text-align:left"><input type="hidden"  id="subject'.$k.'"  name=subject['.$subject_code.']>'.$sub.'</td>';
                        $table.='<td style="text-align:left"><input type="hidden"  id="scripts'.$k.'"  name=scripts['.$subject_code.']   value="'.$studcount.'">'.$sel2.'</td>';
                        $table.='<td style="text-align:left"><input type="hidden"  id="staffs'.$k.'"  name=staffs['.$subject_code.']>'.$sel.'</td>';
                        $table.='</tr>';
                        }
                     $k++;
                   }
                   $n++;
              }
            }
            if($n >0){
              $table .= '</tbody></table>';
             return array('result'=>true,'table'=>$table);
              }else{
               $table .= '</tbody></table>';
              return array('result'=>false,'table'=>'');
              }

            }else{
              $table .= '</tbody></table>';
             return array('result'=>false,'table'=>'');
              }

          }
         public function central_valuation_arrear_pdf($regulation,$degree,$board,$sem,$chairman,$startdate,$examstartdate,$examenddate,$staffid,$scripts){
            $_SESSION['daywise_abstract_statement']=FALSE;
           $_SESSION['consolidated_absentees_statement']=FALSE;
           $_SESSION['absentees_statement']=FALSE;
           $_SESSION['student_result']=FALSE;
           $_SESSION['student_reval_result']=FALSE;
           $_SESSION['despatch_answer_packets']=FALSE;
            $_SESSION['central_valuation']=TRUE;
           ob_start();
           define('FPDF_FONTPATH',APPPATH .'plugins/font/');
            require(APPPATH .'plugins/fpdf.php');
            require(APPPATH .'plugins/mc_table.php');
            require(APPPATH .'plugins/rotate.php');
            require(APPPATH .'plugins/pdf0.php');
           $cycle=$this->session->userdata('cycle');
           $pdf = new PDF('P', 'mm','A4');
           $date=date("d.m.Y", strtotime($examstartdate)).' to '.date("d.m.Y", strtotime($examenddate));
         if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
         if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November / December';
         $year  = date("Y", strtotime($cycle));
         $session2  = $month.' '.$year;
         $pdf->SetTitle('Central Valuation End Semester Theory Examinations [Arrear] ('.$degree.'),'.' '.$session2);
         $pdf->SetMargins(6, 2, 6, 2);
          $pdf->AliasNbPages();
           $new_page = TRUE;
           if($degree=='UG'){
             switch($board){
               case 'english':$dept='English';break;
               case 'mathematics':$dept='Maths';break;
               case 'physics':$dept='Physics';break;
               case 'chemistry':$dept='Chemistry';break;
               case 'civil':$dept='Civil';break;
               case 'mech':$dept='Mech';break;
               case 'chem':$dept='Chemical';break;
               case 'eee':$dept='EEE';break;
               case 'ece':$dept='ECE';break;
               case 'bme':$dept='BME';break;
               case 'cse':$dept='CSE';break;
               case 'it':$dept='IT';break;
               case 'cse&it':$dept='CSE and IT';break;
               //case 'chem&it':$subcode='UGE1576';$dept='Chemical and IT';break;
               case 'general engineering':$dept='General Engineering';break;
               case 'civil&mech':$dept='Civil and Mech';break;
               case 'research':$dept='Research (Tamil)';break;
               case 'management':$dept='Management';break;
               }
            }else if($degree=='PG'){
                switch($board){
               case 'english':$dept='English';break;
              case 'mathematics':$dept='Maths';break;
              case 'mech':$dept='Mechanical';break;
              case 'chem':$dept='Chemical';break;
              case 'eee':$dept='EEE';break;
              case 'ece':$dept='ECE';break;
              case 'bme':$dept='BME';break;
              case 'cse':$dept='CSE';break;
              case 'it' :$dept='IT';break;
              }
            }else if($degree=='MBA'){
               $dept='MBA';
           }
             $chair=$this->GM->get_staff_info($chairman);
              $sno=1;
           foreach ($staffid as $sub=>$staffids) {
             if ($new_page) {
                $new_page = false;
                $pdf->AddPage();
                $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 12, 22, 17);
                $pdf->SetY(6);
                $pdf->SetFont('Arial', 'B', 14);
                $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                $pdf->Ln(6);
                //$pdf->SetX(45);
                $pdf->SetFont('Arial', '', 11);
                $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                $pdf->Ln(6);
                // $pdf->SetFont('Arial', 'B', 12);
                // $pdf->Cell(0, 10, 'Rajiv Gandhi Salai (OMR),', 0, 0, 'C');
                // $pdf->Ln(8);
                $pdf->SetFont('Arial', 'B', 13);
                $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                $pdf->Ln(6);
                //$pdf->SetX(55);
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->Cell(0, 10, 'Central Valuation '.'-'.' End Semester Theory Examinations [Arrear] ('.$degree.'),'.' '.$session2, 0, 0, 'C');
                $pdf->Ln(10);
                $pdf->SetX(165);
                $pdf->SetFont('Arial', '', 12);
                $pdf->Cell(0, 10, 'Date: '.date('d.m.Y'), 0, 0, '');
                $pdf->Ln(10);
                $pdf->SetX(10);
                 $pdf->SetFont('Arial', '', 9);
                  $pdf->Cell(0, 10, 'Sub: Appointment of Examiners '.'-'.' Central Valuation '.'-'.' '.$degree.' End Semester Theory Examinations [Arrear], '.' '.$session2.' '.'-'.' Reg');
                $pdf->Ln(10);
                $pdf->SetX(10);
                $pdf->SetFont('Arial', '', 12);
                $pdf->Cell(0, 10, 'I am by direction pleased to appoint the following faculty as Examiners for Central Valuation of our');
                $pdf->Ln(7);
                $pdf->SetX(10);
                $pdf->SetFont('Arial', '', 12);
                $pdf->Cell(0, 10, 'End Semester Examinations [Arrear] ('.$degree.'),'.$session2.' as per the details given below. ');
                $pdf->Ln(15);
                $pdf->SetX(10);
                $pdf->SetFont('Arial','',12);
                $pdf->SetWidths(array(50,140));
                $pdf->SetAligns(array('L','L'));
                $pdf->Row(array('Board',strtoupper($board)));
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial','',12);
                 $pdf->SetWidths(array(50,140));
                 $pdf->SetAligns(array('L','L'));
                 $pdf->Row(array('Date',$startdate.' Onwards'));
                  $pdf->SetX(10);
                  $pdf->SetFont('Arial','',12);
                 $pdf->SetWidths(array(50,140));
                  $pdf->SetAligns(array('L','L'));
                  $pdf->Row(array('Place of Valuation','Valuation Centre, CoE Office (III Floor, Chemical Engineering Block)'));
                  $pdf->SetX(10);
                  $pdf->SetFont('Arial','',12);
                  $pdf->SetWidths(array(50,140));
                  $pdf->SetAligns(array('L','L'));
                  $pdf->Row(array('Name of the Chairperson','Dr. '.$chair['staffname'].' '.$chair['desg'].' / '.$chair['dept']));

                  $pdf->SetX(10);
                  $pdf->SetFont('Arial','',12);
                  $pdf->SetWidths(array(50,35,35,35,35));
                  $pdf->SetAligns(array('L','L','C','L','C'));
                  $pdf->Row(array('Examinations Held','From Date',date("d.m.Y", strtotime($examstartdate)),'To Date',date("d.m.Y", strtotime($examenddate))));
                  $pdf->Ln(5);
                $pdf->SetX(10);
                $pdf->SetFont('Arial','B',12);
                $pdf->SetWidths(array(13,118,60));
                $pdf->SetAligns(array('C','C','C'));
                $pdf->Row(array('S.No.','Subject Code, Name & No.of Scripts','Faculty'));
              }
                  $subject_code =$sub;
                  $subject=$this->GM->get_subject_info($subject_code);
                  //var_dump($staffids);
                      $ksk=explode(",",$staffids);
                    //  var_dump($ksk);
                    $count=$scripts[$subject_code];
                      $st='';
                    foreach ($ksk as $sid) {
                      $staffid=$sid;
                      if(is_numeric($staffid)){
                        $staff=$this->GM->get_staff_info($staffid);
                         $st.=  'Dr. '.$staff['staffname'].', ';
                        }else{
                          $st.=$staffid.', ';
                          }
                      }
                      $pdf->SetX(10);
                      $pdf->SetFont('Arial','',11);
                        $pdf->SetWidths(array(13,118,60));
                      $pdf->SetAligns(array('C','L','L'));
                      $pdf->Row_Custom2(array($sno++,$subject_code.' '.$subject['subname'].' ('.$count.')',  substr($st,0,-2)));
                      //  echo $sid;
                    if($pdf->GetY() >250){
                      $new_page=true;
                      }
             }
             $pdf->Ln(3);
             $pdf->SetX(10);
             $pdf->SetFont('Arial', '', 12);
             $pdf->Cell(0, 10, 'The Examiners are requested to report to the Camp Officer at 9.00 A.M. during the days of central');
             $pdf->Ln(7);
             $pdf->SetX(10);
             $pdf->SetFont('Arial', '', 12);
             $pdf->Cell(0, 10, 'valuation at the CoE Office. You are eligible for remuneration as per the norms. ');
             $pdf->Ln(8);
             $pdf->SetX(10);
             $pdf->SetFont('Arial', '', 12);
             $pdf->Cell(0, 10, 'I seek your kind cooperation for the successful completion of the Central Valuation. ');

              ob_end_clean();
         $pdf->Output('Central Valuation End Semester Theory Examinations [Arrear] ('.$degree.' - '.$dept.') '.$session2.'.pdf','I');
          ob_end_flush();
         }


         public function revaluation_pdf($cycle,$regulation,$degree,$board,$phase,$chairman,$startdate){
           $_SESSION['daywise_abstract_statement']=FALSE;
          $_SESSION['consolidated_absentees_statement']=FALSE;
          $_SESSION['absentees_statement']=FALSE;
          $_SESSION['student_result']=FALSE;
          $_SESSION['student_reval_result']=FALSE;
          $_SESSION['despatch_answer_packets']=FALSE;
           $_SESSION['central_valuation']=TRUE;
          ob_start();
          define('FPDF_FONTPATH',APPPATH .'plugins/font/');
           require(APPPATH .'plugins/fpdf.php');
           require(APPPATH .'plugins/mc_table.php');
           require(APPPATH .'plugins/rotate.php');
           require(APPPATH .'plugins/pdf0.php');

          $pdf = new PDF('P', 'mm','A4');
          //$date=date("d.m.Y", strtotime($examstartdate)).' to '.date("d.m.Y", strtotime($examenddate));
        if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
        if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November / December';
        $year  = date("Y", strtotime($cycle));
        $session2  = $month.' '.$year;

        $pdf->SetMargins(6, 2, 6, 2);
         $pdf->AliasNbPages();
          $new_page = TRUE;
             if($degree=='UG'){
               switch($board){
                 case 'english':$subcode='UEN|UHS';$dept='English';break;
                 case 'mathematics':$subcode='UMA';$dept='Maths';break;
                 case 'physics':$subcode='UPH';$dept='Physics';break;
                 case 'chemistry':$subcode='UCY';$dept='Chemistry';break;
                 case 'civil':$subcode='UCE';$dept='Civil';break;
                 case 'mech':$subcode='UME';$dept='Mech';break;
                 case 'chem':$subcode='UCH';$dept='Chemical';break;
                 case 'eee':$subcode='UEE';$dept='EEE';break;
                 case 'ece':$subcode='UEC';$dept='ECE';break;
                 case 'bme':$subcode='UBM';$dept='BME';break;
                 case 'cse':$subcode='UCS';$dept='CSE';break;
                 case 'it':$subcode='UIT';$dept='IT';break;
                 case 'cse&it':$subcode='UGE2176';$dept='CSE and IT';break;
                 case 'civil&mech':$subcode='UGE2177|UGE3176';$dept='Civil and Mech';break;
                 case 'research':$subcode='UGA';$dept='Research (Tamil)';break;
                 case 'management':$subcode='UBA';$dept='Management';break;
                 }
              $subquery="a.subject_code REGEXP '$subcode'";
              }else if($degree=='PG'){
                  switch($board){
                 case 'english':$subcode='IEN|IHS';$dept='English';break;
                case 'mathematics':$subcode='PMA|IMA';$dept='Maths';break;
                case 'physics':$subcode='IPH';$dept='Physics';break;
                case 'chemistry':$subcode='ICY';$dept='Chemistry';break;
                case 'mech':$subcode='PEY|PMF|PGE';$dept='Mechanical';break;
                case 'chem':$subcode='PES|PGE';$dept='Chemical';break;
                case 'eee':$subcode='PPE|PGE';$dept='EEE';break;
                case 'ece':$subcode='PAE|PCN|PVL|PGE';$dept='ECE';break;
                case 'bme':$subcode='PMD|PGE';$dept='BME';break;
                case 'cse':$subcode='PCP|PGE|ICS|IBA';$dept='CSE';break;
                case 'it' :$subcode='PIF|PGE|IGE';$dept='IT';break;
                case 'research':$subcode='IGA';$dept='Research (Tamil)';break;
                }
                 $subquery="a.subject_code REGEXP '$subcode'";
              }else if($degree=='MBA'){
                 $subquery='a.subject_code like "PBA%"';
                 $dept='MBA';
             }
              $pdf->SetTitle($dept.' Phase - '.$phase.' Revaluation of End Semester Theory Examinations ('.$degree.'),'.' '.$session2);
          $this->db->select('distinct(a.subject_code)');
          $this->db->from('subject a');
          $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
           $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
          $this->db->where(array('b.cycle'=>$cycle,'a.regulation'=>$regulation));
           $this->db->where($subquery);
          $this->db->where_not_in('a.type',array('lab','project','ncc','online','vac'));
          $this->db->order_by('a.subject_code');
          $sql1=$this->db->get();
          if($sql1->num_rows() >0){
            $chair=$this->GM->get_staff_info($chairman);
             $sno=1;
          foreach ($sql1->result() as $row1) {
            if ($new_page) {
               $new_page = false;
               $pdf->AddPage();
               $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 12, 22, 17);
               $pdf->SetY(6);
               $pdf->SetFont('Arial', 'B', 14);
               $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
               $pdf->Ln(6);
               //$pdf->SetX(45);
               $pdf->SetFont('Arial', '', 11);
               $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
               $pdf->Ln(6);
               // $pdf->SetFont('Arial', 'B', 12);
               // $pdf->Cell(0, 10, 'Rajiv Gandhi Salai (OMR),', 0, 0, 'C');
               // $pdf->Ln(8);
               $pdf->SetFont('Arial', 'B', 13);
               $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
               $pdf->Ln(6);
               //$pdf->SetX(55);
               $pdf->SetFont('Arial', 'B', 12);
               $pdf->Cell(0, 10, 'Revaluation - '.'Phase - '.$phase.' - '.'End Semester Theory Examinations ('.$degree.'),'.' '.$session2, 0, 0, 'C');
               $pdf->Ln(10);
               $pdf->SetX(165);
               $pdf->SetFont('Arial', '', 12);
               $pdf->Cell(0, 10, 'Date: '.date('d.m.Y'), 0, 0, '');
               $pdf->Ln(10);
               $pdf->SetX(10);
                $pdf->SetFont('Arial', '', 9.5);
                 $pdf->Cell(0, 10, 'Sub: Appointment of Examiners '.'-'.' Revaluation '.'-'.' '.$degree.' End Semester Theory Examinations, '.' '.$session2.' '.'-'.' Reg');
               $pdf->Ln(10);
               $pdf->SetX(10);
               $pdf->SetFont('Arial', '', 12);
               $pdf->Cell(0, 10, 'I am by direction pleased to appoint the following faculty as Examiners for Revaluation of our');
               $pdf->Ln(7);
               $pdf->SetX(10);
               $pdf->SetFont('Arial', '', 12);
               $pdf->Cell(0, 10, 'End Semester Theory Examinations ('.$degree.'),'.$session2.' as per the details given below. ');
               $pdf->Ln(15);
               $pdf->SetX(10);
               $pdf->SetFont('Arial','',12);
               $pdf->SetWidths(array(50,140));
               $pdf->SetAligns(array('L','L'));
               $pdf->Row(array('Board',strtoupper($board)));
                $pdf->SetX(10);
                $pdf->SetFont('Arial','',12);
                $pdf->SetWidths(array(50,140));
                $pdf->SetAligns(array('L','L'));
                $pdf->Row(array('Date',$startdate.' Onwards'));
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial','',12);
                $pdf->SetWidths(array(50,140));
                 $pdf->SetAligns(array('L','L'));
                 $pdf->Row(array('Place of Valuation','Valuation Centre, CoE Office (III Floor, Chemical Engineering Block)'));
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial','',12);
                 $pdf->SetWidths(array(50,140));
                 $pdf->SetAligns(array('L','L'));
                 $pdf->Row(array('Name of the Chairperson','Dr. '.$chair['staffname'].' ('.$chairman.') '.$chair['desg'].' / '.$chair['dept']));


                 $pdf->Ln(5);
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial','B',12);
                 $pdf->SetWidths(array(13,98,50,30));
                 $pdf->SetAligns(array('C','C','C','C'));
                 $pdf->Row(array('S.No.','Subject Code and Name','Faculty Name','No. of Scripts'));
             }
                 $subject_code =$row1->subject_code;
                 $this->db->select('count(distinct(register_no)) as student_count');
                  $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                  $this->db->where_not_in('status',array(1,3));
                 $squery=$this->db->get('dummyno');
                 $squeryrow=$squery->row();
                 $studcount=$squeryrow->student_count;
                 $staffcount=ceil($studcount/50);
                 $subject=$this->GM->get_subject_info($subject_code);
               if($staffcount >0){
                 $this->db->select('distinct(staffid),no_of_scripts');
                 $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle,'phase'=>$phase));
                 $this->db->order_by('staffid');
                 $query2=$this->db->get('revaluation_order');
                 if($query2->num_rows() > 0){

                   foreach ($query2->result() as $row2) {
                     $st='';
                     $staffid=$row2->staffid;
                     $staff=$this->GM->get_staff_info($staffid);
                      $st=  'Dr. '.$staff['staffname'];
                    //  $st=  'Dr. '.$staff['staffname'].' ('.$staffid.')';
                      $pdf->SetX(10);
                      $pdf->SetFont('Arial','',10);
                        $pdf->SetWidths(array(13,98,50,30));
                      $pdf->SetAligns(array('C','L','L','C'));
                    //  $pdf->Row_reval_order(array($sno++,$subject_code.' '.$subject['subname'],  $st,$row2->no_of_scripts));
                      $pdf->Row_Custom2(array($sno++,$subject_code.' '.$subject['subname'],  $st,$row2->no_of_scripts));
                     }

                 }

                   }
                   if($pdf->GetY() >245){
                     $new_page=true;
                     }
            }
            $pdf->Ln(3);
            $pdf->SetX(10);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'The Examiners are requested to report to the Camp Officer at 9.00 A.M. during the days of');
            $pdf->Ln(7);
            $pdf->SetX(10);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'Revaluation at the CoE Office. You are eligible for remuneration as per the norms. ');
            $pdf->Ln(8);
            $pdf->SetX(10);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'I seek your kind cooperation for the successful completion of the Revaluation. ');
         }
             ob_end_clean();
        $pdf->Output($dept.' Phase - '.$phase.' Revaluation End Semester Theory Examinations ('.$degree.' - '.$dept.') '.$session2.'.pdf','I');
         ob_end_flush();
           }
           public function revaluation_online_pdf($cycle,$regulation,$degree,$board,$phase){
             $_SESSION['daywise_abstract_statement']=FALSE;
            $_SESSION['consolidated_absentees_statement']=FALSE;
            $_SESSION['absentees_statement']=FALSE;
            $_SESSION['student_result']=FALSE;
            $_SESSION['student_reval_result']=FALSE;
            $_SESSION['despatch_answer_packets']=FALSE;
             $_SESSION['central_valuation']=TRUE;
            ob_start();
            define('FPDF_FONTPATH',APPPATH .'plugins/font/');
             require(APPPATH .'plugins/fpdf.php');
             require(APPPATH .'plugins/mc_table.php');
             require(APPPATH .'plugins/rotate.php');
             require(APPPATH .'plugins/pdf0.php');

            $pdf = new PDF('P', 'mm','A4');
            //$date=date("d.m.Y", strtotime($examstartdate)).' to '.date("d.m.Y", strtotime($examenddate));
          if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
          if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November / December';
          $year  = date("Y", strtotime($cycle));
          $session2  = $month.' '.$year;

          $pdf->SetMargins(6, 2, 6, 2);
           $pdf->AliasNbPages();
            $new_page = TRUE;
               if($degree=='UG'){
                 switch($board){
                   case 'english':$subcode='UEN|UHS';$dept='English';break;
                   case 'mathematics':$subcode='UMA';$dept='Maths';break;
                   case 'physics':$subcode='UPH';$dept='Physics';break;
                   case 'chemistry':$subcode='UCY';$dept='Chemistry';break;
                   case 'civil':$subcode='UCE';$dept='Civil';break;
                   case 'mech':$subcode='UME';$dept='Mech';break;
                   case 'chem':$subcode='UCH';$dept='Chemical';break;
                   case 'eee':$subcode='UEE';$dept='EEE';break;
                   case 'ece':$subcode='UEC';$dept='ECE';break;
                   case 'bme':$subcode='UBM';$dept='BME';break;
                   case 'cse':$subcode='UCS';$dept='CSE';break;
                   case 'it':$subcode='UIT';$dept='IT';break;
                   case 'cse&it':$subcode='UGE2176';$dept='CSE and IT';break;
                   case 'civil&mech':$subcode='UGE2177|UGE3176';$dept='Civil and Mech';break;
                   case 'research':$subcode='UGA';$dept='Research (Tamil)';break;
                   case 'management':$subcode='UBA';$dept='Management';break;
                   }
                $subquery="a.subject_code REGEXP '$subcode'";
                }else if($degree=='PG'){
                    switch($board){
                   case 'english':$subcode='IEN|IHS';$dept='English';break;
                  case 'mathematics':$subcode='PMA|IMA';$dept='Maths';break;
                  case 'physics':$subcode='IPH';$dept='Physics';break;
                  case 'chemistry':$subcode='ICY';$dept='Chemistry';break;
                  case 'mech':$subcode='PEY|PMF|PGE';$dept='Mechanical';break;
                  case 'chem':$subcode='PES|PGE';$dept='Chemical';break;
                  case 'eee':$subcode='PPE|PGE';$dept='EEE';break;
                  case 'ece':$subcode='PAE|PCN|PVL|PGE';$dept='ECE';break;
                  case 'bme':$subcode='PMD|PGE';$dept='BME';break;
                  case 'cse':$subcode='PCP|PGE|ICS|IBA';$dept='CSE';break;
                  case 'it' :$subcode='PIF|PGE|IGE';$dept='IT';break;
                  case 'research':$subcode='IGA';$dept='Research (Tamil)';break;
                  }
                   $subquery="a.subject_code REGEXP '$subcode'";
                }else if($degree=='MBA'){
                   $subquery='a.subject_code like "PBA%"';
                   $dept='MBA';
               }
                $pdf->SetTitle($dept.' Phase - '.$phase.' Revaluation of End Semester Theory Examinations ('.$degree.'),'.' '.$session2);
            $this->db->select('distinct(a.subject_code)');
            $this->db->from('subject a');
            $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
             $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
            $this->db->where(array('b.cycle'=>$cycle,'a.regulation'=>$regulation));
             $this->db->where($subquery);
            $this->db->where_not_in('a.type',array('lab','project','ncc','online','vac'));
            $this->db->order_by('a.subject_code');
            $sql1=$this->db->get();
            if($sql1->num_rows() >0){
              $chair=$this->GM->get_staff_info($chairman);
               $sno=1;
            foreach ($sql1->result() as $row1) {
              if ($new_page) {
                 $new_page = false;
                 $pdf->AddPage();
                 $pdf->Image(base_url().'assets/images/ssn_logo3.png', 17, 14, 22, 14);
                 $pdf->SetY(6);
                 $pdf->SetFont('Arial', 'B', 14);
                 $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                 $pdf->Ln(6);
                 //$pdf->SetX(45);
                 $pdf->SetFont('Arial', '', 11);
                 $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                 $pdf->Ln(6);
                 // $pdf->SetFont('Arial', 'B', 12);
                 // $pdf->Cell(0, 10, 'Rajiv Gandhi Salai (OMR),', 0, 0, 'C');
                 // $pdf->Ln(8);
                 $pdf->SetFont('Arial', 'B', 13);
                 $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                 $pdf->Ln(6);
                 //$pdf->SetX(55);
                 $pdf->SetFont('Arial', 'B', 12);
                 $pdf->Cell(0, 10, 'Revaluation '.'Phase '.$phase.' - '.'End Semester Theory Examinations ('.$degree.'),'.' '.$session2, 0, 0, 'C');
                 $pdf->Ln(10);
                 $pdf->SetX(165);
                 $pdf->SetFont('Arial', '', 12);
                 $pdf->Cell(0, 10, 'Date: '.date('d.m.Y'), 0, 0, '');
                 $pdf->Ln(10);
                 $pdf->SetX(10);
                  $pdf->SetFont('Arial', '', 9.5);
                   $pdf->Cell(0, 10, 'Sub: Appointment of Examiners '.'-'.' Revaluation '.'-'.' '.$degree.' End Semester Theory Examinations, '.' '.$session2.' '.'-'.' Reg');
                 $pdf->Ln(10);
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial', '', 12);
                 $pdf->Cell(0, 10, 'I am by direction pleased to appoint the following faculty as Examiners for Revaluation of our');
                 $pdf->Ln(7);
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial', '', 12);
                 $pdf->Cell(0, 10, 'End Semester Theory Examinations ('.$degree.'),'.$session2.' as per the details given below. ');
                 $pdf->Ln(15);
                 $pdf->SetX(10);
                 $pdf->SetFont('Arial','',12);
                 $pdf->SetWidths(array(50,140));
                 $pdf->SetAligns(array('L','L'));
                 $pdf->Row(array('Board',strtoupper($board)));

                   $pdf->SetX(10);
                   $pdf->SetFont('Arial','',12);
                  $pdf->SetWidths(array(50,140));
                   $pdf->SetAligns(array('L','L'));
                   $pdf->Row(array('Mode of Valuation','Online'));

                   $pdf->Ln(5);
                   $pdf->SetX(10);
                   $pdf->SetFont('Arial','B',12);
                   $pdf->SetWidths(array(13,98,50,30));
                   $pdf->SetAligns(array('C','C','C','C'));
                   $pdf->Row(array('S.No.','Subject Code and Name','Faculty Name','No. of Scripts'));
               }
                   $subject_code =$row1->subject_code;
                   $this->db->select('count(distinct(register_no)) as student_count');
                    $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                    $this->db->where_not_in('status',array(1,3));
                   $squery=$this->db->get('dummyno');
                   $squeryrow=$squery->row();
                   $studcount=$squeryrow->student_count;
                   $staffcount=ceil($studcount/50);
                   $subject=$this->GM->get_subject_info($subject_code);
                 if($staffcount >0){
                   $this->db->select('distinct(staffid),no_of_scripts');
                   $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle,'phase'=>$phase));
                   $this->db->order_by('staffid');
                   $query2=$this->db->get('revaluation_order');
                   if($query2->num_rows() > 0){

                     foreach ($query2->result() as $row2) {
                       $st='';
                       $staffid=$row2->staffid;
                       $staff=$this->GM->get_staff_info($staffid);
                        $st=  'Dr. '.$staff['staffname'];
                      //  $st=  'Dr. '.$staff['staffname'].' ('.$staffid.')';
                        $pdf->SetX(10);
                        $pdf->SetFont('Arial','',10);
                          $pdf->SetWidths(array(13,98,50,30));
                        $pdf->SetAligns(array('C','L','L','C'));
                      //  $pdf->Row_reval_order(array($sno++,$subject_code.' '.$subject['subname'],  $st,$row2->no_of_scripts));
                        $pdf->Row_Custom2(array($sno++,$subject_code.' '.$subject['subname'],  $st,$row2->no_of_scripts));
                       }

                   }

                     }
                     if($pdf->GetY() >245){
                       $new_page=true;
                       }
              }
              $pdf->Ln(3);
              $pdf->SetX(10);
              $pdf->SetFont('Arial', 'B', 12);
              $pdf->Cell(0, 10, 'You will be receiving seperate mail with the instructions and credentials for online valuation.');
              $pdf->Ln(7);
              $pdf->SetX(10);
              $pdf->SetFont('Arial', '', 12);
              $pdf->Cell(0, 10, 'You are eligible for remuneration as per the norms. ');
              $pdf->Ln(8);
              $pdf->SetX(10);
              $pdf->SetFont('Arial', '', 12);
              $pdf->Cell(0, 10, 'I seek your kind cooperation for the successful completion of the Revaluation. ');
           }
               ob_end_clean();
          $pdf->Output($dept.' Phase - '.$phase.' Revaluation End Semester Theory Examinations ('.$degree.' - '.$dept.') '.$session2.'.pdf','I');
           ob_end_flush();
             }
         public function central_valuation_evaluator_details($regulation,$degree,$examstartdate,$examenddate){
           $cycle=$this->session->userdata('cycle');
           //$cycle='2024-11-01';
            $table='';
              if($degree=='UG'){
               $subquery="a.subject_code like 'U%'";
               }else if($degree=='PG'){
                  $subquery="a.subject_code like 'P%' or a.subject_code  like 'I%' and a.subject_code not like 'PB%'";
               }else if($degree=='MBA'){
                  $subquery='a.subject_code like "PB%"';
              }
           $this->db->select('distinct(a.subject_code)');
           $this->db->from('subject a');
           $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
            $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
           $this->db->where(array('b.cycle'=>$cycle,'a.regulation'=>$regulation));
            $this->db->where($subquery);
           $this->db->where('exam_date >=', $examstartdate);
           $this->db->where('exam_date <=', $examenddate);
           $this->db->where_not_in('a.type',array('lab','project','ncc','online','vac'));
           $this->db->order_by('a.subject_code');
           $sql1=$this->db->get();
           if($sql1->num_rows() >0){
              $sno=1;
           foreach ($sql1->result() as $row1) {
                  $subject_code =$row1->subject_code;
                  $this->db->select('count(distinct(register_no)) as student_count');
                   $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                   $this->db->where_not_in('status',array(1,3));
                  $squery=$this->db->get('dummyno');
                  $squeryrow=$squery->row();
                  $studcount=$squeryrow->student_count;
                  $staffcount=ceil($studcount/50);
                  $subject=$this->GM->get_subject_info($subject_code);
                    if($staffcount >0){
                  $this->db->select('distinct(staffid)');
                  $this->db->where(array('subcode'=>$subject_code,'cycle'=>$cycle));
                  $this->db->order_by('staffid');
                  $query2=$this->db->get('sublink');
                  if($query2->num_rows() > 0){
                    $st='';
                    foreach ($query2->result() as $row2) {
                      $staffid=$row2->staffid;
                      $staff=$this->GM->get_staff_info($staffid);
                      if($staff) $email=$staff['email'];
                      else $email='';
                      $table.='<tr>';
                      $table.='<td>'.$email.'</td>';
                      $table.='<td>'.$subject_code.'</td>';
                      $table.='<td>'.$cycle.'</td>';
                      $table.='</tr>';
                      }
                  }else{
                          $this->db->select('distinct(staffid)');
                          $this->db->where(array('subcode'=>$subject_code,'cycle <'=>$cycle));
                          $this->db->order_by('cycle');
                          $query2=$this->db->get('sublink');
                          if($query2->num_rows() > 0){
                            $st='';
                            $i=0;
                            foreach ($query2->result() as $row2) {
                              $staffid=$row2->staffid;
                              $staff=$this->GM->get_staff_info($staffid);
                              if($staff) $email=$staff['email'];
                              else $email='';
                              $table.='<tr>';
                              $table.='<td>'.$email.'</td>';
                              $table.='<td>'.$subject_code.'</td>';
                              $table.='<td>'.$cycle.'</td>';
                              $table.='</tr>';
                               $i++;
                               if($i==$staffcount){
                                 break;
                                 }
                              }
                            }
                      }
                    }
             }
             return array('result'=>true,'tab'=>$table,'msg'=>'Data found');
          }else{
            return array('result'=>false,'tab'=>'','msg'=>'Data not found');
            }
           }

           public function revaluation_evaluator_details($cycle,$regulation,$degree,$phase){

                $table='';
                  if($degree=='UG'){
                   $subquery="a.subject_code like 'U%'";
                   }else if($degree=='PG'){
                      $subquery="a.subject_code like 'P%' or a.subject_code  like 'I%' and a.subject_code not like 'PB%'";
                   }else if($degree=='MBA'){
                      $subquery='a.subject_code like "PB%"';
                  }
               $this->db->select('distinct(a.subject_code)');
               $this->db->from('subject a');
               $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
                $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
               $this->db->where(array('b.cycle'=>$cycle,'a.regulation'=>$regulation));
                $this->db->where($subquery);
               $this->db->where_not_in('a.type',array('lab','project','ncc','online','vac'));
               $this->db->order_by('a.subject_code');
               $sql1=$this->db->get();
               if($sql1->num_rows() >0){
                  $sno=1;
               foreach ($sql1->result() as $row1) {
                      $subject_code =$row1->subject_code;
                      $this->db->select('count(distinct(register_no)) as student_count');
                       $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                       $this->db->where_not_in('status',array(1,3));
                      $squery=$this->db->get('dummyno');
                      $squeryrow=$squery->row();
                      $studcount=$squeryrow->student_count;
                      $staffcount=ceil($studcount/50);
                      $subject=$this->GM->get_subject_info($subject_code);
                        if($staffcount >0){
                      $this->db->select('distinct(staffid)');
                      $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle,'phase'=>$phase));
                      $this->db->order_by('staffid');
                      $query2=$this->db->get('revaluation_order');
                      if($query2->num_rows() > 0){
                        $st='';
                        foreach ($query2->result() as $row2) {
                          $staffid=$row2->staffid;
                          $staff=$this->GM->get_staff_info($staffid);
                          if($staff) $email=$staff['email'];
                          else $email='';
                          $table.='<tr>';
                          $table.='<td>'.$email.'</td>';
                          $table.='<td>'.$subject_code.'</td>';
                          $table.='<td>'.$cycle.'</td>';
                          $table.='</tr>';
                          }
                      }
                        }
                 }
                 return array('result'=>true,'tab'=>$table,'msg'=>'Data found');
              }else{
                return array('result'=>false,'tab'=>'','msg'=>'Data not found');
                }
             }
 public function get_sem_by_cycle($cycle,$degree){
	if($degree=='UG'){
    $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
	}else if($degree=='PG'){
     $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001);
	}else if($degree=='MBA'){
	    $program=array(8001);
	}else if($degree=='INT'){
    $program=array(7001);
  }else if($degree=='PHD'){
      $program=array(1111);
    }
  $this->db->select ('distinct(b.semester) as sem');
  $this->db->from('student a');
  $this->db->join('student_course_registration b','a.register_no=b.register_no');
  $this->db->join('mapping c','b.registration_id=c.registration_id');
  $this->db->where('c.exam_registration_date',$cycle);
  $this->db->where_in('a.program',$program);
  $this->db->order_by('b.semester');
  $query=$this->db->get();
  $option='';
  if($query->num_rows() >0){
        $option.= '<option value="">Choose Semester</option>';
     foreach ($query->result() as $row) {
      $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
     }
    }
    return $option;
}

public function get_sem_by_cycle_batch_regulation($cycle,$degree,$regulation,$batch){
 if($degree=='UG'){
   $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
 }else if($degree=='PG'){
    $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001);
 }else if($degree=='MBA'){
     $program=array(8001);
 }else if($degree=='INT'){
   $program=array(7001);
 }else if($degree=='PHD'){
     $program=array(1111);
   }
 $this->db->select ('distinct(b.semester) as sem');
 $this->db->from('student a');
 $this->db->join('student_course_registration b','a.register_no=b.register_no');
 $this->db->join('mapping c','b.registration_id=c.registration_id');
 $this->db->where(array('b.registration_date'=>$cycle,'a.regulation'=>$regulation,'a.year_of_joining'=>$batch));
 $this->db->where_in('a.program',$program);
 $this->db->order_by('b.semester');
 $query=$this->db->get();
 //echo $this->db->last_query();
 $option='';
 if($query->num_rows() >0){
       $option.= '<option value="">Choose Semester</option>';
    foreach ($query->result() as $row) {
     $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
    }
   }
   return $option;
}
public function get_lab_marks($cycle,$degree,$sem,$tab) {
       $table='';
       $sno=1;
       $ccode='3122';
       $table = '<table>
         <thead>
           <tr>
             <td  class="cell-29">S.No</td>
            <td  class="cell-29">DummyNo.</td>
            <td  class="cell-29">Marks(100)</td>
            <td  class="cell-29">Packet No.</td>
            <td  class="cell-29">Register No.</td>
            <td  class="cell-29">Subject Code</td>
            <td  class="cell-29">Semester</td>
            <td  class="cell-29">Regulation</td>

           </tr>
           </thead>';
       $table .= '<tbody>';
       if($degree=='UG'){
        // if($sem==1){
        //   $programs=array(1000);
           //}else{
             $programs=array(1001,1002,3001,3002,3003,5001,1003,5002);
          //   }
       }else if($degree=='PG'){
          $programs=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
       }else if($degree=='MBA'){
           $programs=array(8001);
       }else if ($degree == 'INT'){
                  $programs=array(7001);
                }
	   



          $data = array(
            'b.semester'=>$sem,
           'c.exam_registration_date'=>''.$cycle.'',
           'a.status'=>'active'
          );
          $this->db->select('distinct(b.subject_code)');
          $this->db->from('student a');
          $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
          $this->db->join('subject d','b.subject_code=d.subject_code');
          $this->db->join('mapping c', 'b.registration_id=c.registration_id');
          $this->db->where($data);
         $this->db->where_in('d.type',array('lab','project'));
          $this->db->where_in('a.program',$programs);
          $this->db->order_by('a.program asc,b.subject_code asc');
          $query1=$this->db->get();
          if($query1->num_rows() >0){
            foreach ($query1->result() as $row1) {
                 $subject_code =$row1->subject_code;

                 $data2 = array(
                   'b.semester'=>$sem,
                  'b.subject_code' =>''.$subject_code.'',
                  'b.registration_date'=>''.$cycle.'',
                  'c.exam_registration_date'=>''.$cycle.'',
                  'a.status'=>'active'
                 );

                 $this->db->select('distinct(a.register_no)');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                 $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                 $this->db->where($data2);
                 $this->db->order_by('a.register_no');
                 $query2=$this->db->get();
                 if($query2->num_rows() >0){
                   foreach ($query2->result() as $row2) {

                         $register_no =$row2->register_no;
                         $sdetails=$this->GM->get_student_info($register_no);

                         if($sem==1 && $degree=='UG'){
                            $data2=array('program'=>1000,'subcode'=>$subject_code,'section'=>$sdetails['section_I'],'batch'=>$sdetails['year_of_joining'],'sem'=>$sem,'cycle'=>$cycle);
                            }else{
                             if($sdetails['section']=='' || $sdetails['section']==NULL){
                                 $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'sem'=>$sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                               }else{
                                   $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'section'=>$sdetails['section'],'sem'=>$sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                                 }
                              }

                         $this->db->select('*');
                         $this->db->where($data2);
                         $query3=$this->db->get('sublink');
                         if($query3->num_rows() >0){
                         foreach ($query3->result() as $row3) {
                           $markid=$row3->markid;

                               $this->db->select('*');
                               $this->db->where(array('markid'=>$markid,'register_no'=>$register_no,'cycle'=>$cycle));
                               $query4=$this->db->get($tab);
                               if($query4->num_rows() >0){
                                  $row4=$query4->row();
                                  if($tab=='esemlab_marks'){
                                    $mark=$row4->marks;
                                    }else{
                                      if($row4->gtotalto100 !=NULL){
                                          $mark=round($row4->gtotalto100);
                                        }else{
                                          $mark=$row4->gtotalto100;
                                          }

                                      }

                                 }else{
                                  // $mark='';
                                  $this->db->select('*');
                                  $this->db->where(array('markid'=>$markid,'register_no'=>$register_no,'cycle'=>$cycle));
                                  $query5=$this->db->get('esem_arrearlab_marks');
                                  if($query5->num_rows() >0){
                                     $row5=$query5->row();
                                     $mark=$row5->marks;
                                    }else{
                                      $mark='';
                                      }
                                 }

                             $table.='<tr>';
                              $table.='<td  class="text-center">'.$sno++.'</td>';
                              $table.='<td  class="text-center"></td>';
                              $table.='<td  class="text-center">'.$mark.'</td>';
                              $table.='<td  class="text-center">1</td>';
                              $table.='<td  class="text-center">'.$register_no.'</td>';
                              $table.='<td  class="text-center">'.$subject_code.'</td>';
                              $table.='<td  class="text-center">'.$sem.'</td>';
                              $table.='<td  class="text-center">'.$sdetails['regulation'].'</td>';

                             $table.='</tr>';
                          }
                      }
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
     /*public function get_arrear_lab_project_tcpc_marks($cycle,$degree,$sem,$tab){

              $table='';
              $sno=1;
              $ccode='3122';
              $table = '<table>
                <thead>
                <tr>
                  <td  class="cell-29">S.No</td>
                 <td  class="cell-29">DummyNo.</td>
                 <td  class="cell-29">Marks(100)</td>
                 <td  class="cell-29">Packet No.</td>
                 <td  class="cell-29">Register No.</td>
                 <td  class="cell-29">Subject Code</td>
                 <td  class="cell-29">Semester</td>
                 <td  class="cell-29">Regulation</td>

                </tr>
                  </thead>';
              $table .= '<tbody>';
              if($degree=='UG'){
               // if($sem==1){
               //   $programs=array(1000);
                  //}else{
                    $programs=array(1001,1002,3001,3002,3003,5001,1003,5002);
                 //   }
              }else if($degree=='PG'){
                 $programs=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001);
              }else if($degree=='MBA'){
                  $programs=array(8001);
              }



                 $data = array(
                   'b.semester'=>$sem,
                  'c.exam_registration_date'=>''.$cycle.'',
                   'b.registration_date <'=>''.$cycle.'',
                  'a.status'=>'active'
                 );
                 $this->db->select('distinct(b.subject_code)');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                 $this->db->join('subject d','b.subject_code=d.subject_code');
                 $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                 $this->db->where($data);
                $this->db->where_not_in('d.type',array('theory','vac','online course','ncc'));
                 $this->db->where_in('a.program',$programs);
                 $this->db->order_by('a.program asc,b.subject_code asc');
                 $query1=$this->db->get();


                 if($query1->num_rows() >0){
                   foreach ($query1->result() as $row1) {
                      $subject_code =$row1->subject_code;
                       $subject=$this->GM->get_subject_info($subject_code);
                         if($subject['subtype']=='lab' || $subject['subtype']=='project'){
                        $data2 = array(
                          'b.semester'=>$sem,
                         'b.subject_code' =>''.$subject_code.'',
                         'b.registration_date <'=>''.$cycle.'',
                          'c.exam_registration_date'=>''.$cycle.'',
                         'a.status'=>'active'
                        );

                        $this->db->select('distinct(a.register_no),b.registration_id');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where($data2);
                        $this->db->order_by('a.register_no');
                        $query2=$this->db->get();
                         //print_r($this->db->last_query());
                        if($query2->num_rows() >0){
                          foreach ($query2->result() as $row2) {

                                $register_no =$row2->register_no;
                                 $registration_id=$row2->registration_id;
                                $sdetails=$this->GM->get_student_info($register_no);

                              //  if($sem==1 && $degree=='UG'){
                                //   $data2=array('program'=>1000,'subcode'=>$subject_code,'section'=>$sdetails['section_I'],'batch'=>$sdetails['year_of_joining'],'sem'=>$sem,'cycle'=>$cycle);
                                   //}else{
                                  //  if($sdetails['section']=='' || $sdetails['section']==NULL){
                                        $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'sem'=>$sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle,'type'=>0);
                                    //  }else{
                                        //  $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'section'=>$sdetails['section'],'sem'=>$sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                                      //  }
                                     //}
                                     $this->db->select('count(b.registration_id) as reg');
                                     $this->db->from('student_course_registration a');
                                     $this->db->join('mapping b', 'a.registration_id=b.registration_id');
                                     $this->db->where(array('a.subject_code'=>$subject_code,'a.register_no'=>$register_no));
                                     $query7=$this->db->get();
                                     if($query7->num_rows() >0){
                                       $regcount=$query7->row()->reg;
                                       }
                                     // if($register_no==3122223002702 ){
                                     //   if($subject_code=='UGE2197'){
                                     //         echo $register_no.'  '.$subject_code.'  '.$regcount.'</br>';
                                     //     }
                                     //
                                     //   }

                                     $this->db->select('distinct(b.register_no)');
                                     $this->db->from('student_course_registration b');
                                     $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                     $this->db->join('marks d', 'd.dummyno=c.dummyno');
                                     $this->db->where(array('b.subject_code'=>$subject_code,'b.register_no'=>$register_no));
                                     $this->db->where_in('d.grade',array('RA','SA','AB','W'));
                                     $query5=$this->db->get();
                                     if($query5->num_rows() >0 || $regcount >1){

                                       $this->db->select('distinct(b.register_no)');
                                       $this->db->from('student_course_registration b');
                                       $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                       $this->db->join('marks d', 'd.dummyno=c.dummyno');
                                       $this->db->where(array('b.subject_code'=>$subject_code,'b.register_no'=>$register_no));
                                       $this->db->where('d.grade','pass');
                                       $query6=$this->db->get();
                                       if($query6->num_rows() ==0 || $regcount >1){
                                 $tab2='';
                                $this->db->select('*');
                                $this->db->where($data2);
                                //$this->db->where("section is null or ''");
                                $query3=$this->db->get('sublink');
                                if($query3->num_rows() >0){
                                foreach ($query3->result() as $row3) {
                                  $markid=$row3->markid;
                                      $this->db->select('*');
                                      $this->db->where(array('markid'=>$markid,'register_no'=>$register_no,'cycle'=>$cycle));
                                      $query4=$this->db->get($tab);
                                       if($query4->num_rows() ==0){
                                         if($tab=='internal_marks_lab'){
                                           $this->db->select('*');
                                           $this->db->where(array('subject_code'=>$subject_code,'register_no'=>$register_no));
                                           $query4=$this->db->get('final_internal_marks');
                                            $tab2='final_internal_marks';
                                           }
                                         }

                                      if($query4->num_rows() >0){
                                         $row4=$query4->row();
                                         if($tab=='esem_arrearlab_marks' || $tab2=='final_internal_marks'){
                                           if(is_numeric($row4->marks)){
                                              $mark=round($row4->marks);
                                             }else{
                                               $mark=$row4->marks;
                                               }


                                           }else{
                                           $mark=round($row4->gtotalto100);
                                             }

                                        }else{
                                          $this->db->select('internals');
                      											   $this->db->where('registration_id',$registration_id);
                      											  $this->db->where('internals is NOT NULL');
                      											  $query3=$this->db->get('mapping');
                      												//if($register_no==3122211001033){
                      											 //echo $this->db->last_query();
                      											//}
                      											  if($query3->num_rows() >0){
                      												$introw=$query3->row();
                      												$mark=$introw->internals;
                      											  }else{
                      												$mark='';
                      											  }
                                        }
                                 }
                                 $table.='<tr>';
                                  $table.='<td  class="text-center">'.$sno++.'</td>';
                                  $table.='<td  class="text-center"></td>';
                                  $table.='<td  class="text-center">'.$mark.'</td>';
                                  $table.='<td  class="text-center">1</td>';
                                  $table.='<td  class="text-center">'.$register_no.'</td>';
                                  $table.='<td  class="text-center">'.$subject_code.'</td>';
                                  $table.='<td  class="text-center">'.$sem.'</td>';
                                  $table.='<td  class="text-center">'.$sdetails['regulation'].'</td>';

                                 $table.='</tr>';
                             }
                             }
                             }
                       }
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
       }*/
	    public function get_arrear_lab_project_tcpc_marks($cycle,$degree,$sem,$tab){

    $table='';
    $sno=1;
    $ccode='3122';
    $table = '<table class="table table-bordered">
        <thead>
            <tr>
                <td class="cell-29">S.No</td>
                <td class="cell-29">DummyNo.</td>
                <td class="cell-29">Marks(100)</td>
                <td class="cell-29">Packet No.</td>
                <td class="cell-29">Register No.</td>
                <td class="cell-29">Subject Code</td>
                <td class="cell-29">Semester</td>
                <td class="cell-29">Regulation</td>
            </tr>
        </thead>';
    $table .= '<tbody>';
    if($degree=='UG'){
        $programs=array(1001,1002,3001,3002,3003,5001,1003,5002);
    }else if($degree=='PG'){
        $programs=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001);
    }else if($degree=='MBA'){
        $programs=array(8001);
    }

    $data = array(
        'b.semester'=>$sem,
        'c.exam_registration_date'=>''.$cycle.'',
        'b.registration_date <'=>''.$cycle.'',
        'a.status'=>'active'
    );
    $this->db->select('distinct(b.subject_code)');
    $this->db->from('student a');
    $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
    $this->db->join('subject d','b.subject_code=d.subject_code');
    $this->db->join('mapping c', 'b.registration_id=c.registration_id');
    $this->db->where($data);
    $this->db->where_not_in('d.type',array('theory','vac','online course','ncc'));
    $this->db->where_in('a.program',$programs);
    $this->db->order_by('a.program asc,b.subject_code asc');
    $query1=$this->db->get();

    if($query1->num_rows() >0){
        foreach ($query1->result() as $row1) {
            $subject_code =$row1->subject_code;
            $subject=$this->GM->get_subject_info($subject_code);
            if($subject['subtype']=='lab' || $subject['subtype']=='project'){
                $data2 = array(
                    'b.semester'=>$sem,
                    'b.subject_code' =>''.$subject_code.'',
                    'b.registration_date <'=>''.$cycle.'',
                    'c.exam_registration_date'=>''.$cycle.'',
                    'a.status'=>'active'
                );

                $this->db->select('distinct(a.register_no),b.registration_id');
                $this->db->from('student a');
                $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                $this->db->where($data2);
                $this->db->order_by('a.register_no');
                $query2=$this->db->get();

                if($query2->num_rows() >0){
                    foreach ($query2->result() as $row2) {
                        $register_no =$row2->register_no;
                        $registration_id=$row2->registration_id;
                        $sdetails=$this->GM->get_student_info($register_no);

                        $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'sem'=>$sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle,'type'=>0);

                        $this->db->select('count(b.registration_id) as reg');
                        $this->db->from('student_course_registration a');
                        $this->db->join('mapping b', 'a.registration_id=b.registration_id');
                        $this->db->where(array('a.subject_code'=>$subject_code,'a.register_no'=>$register_no));
                        $query7=$this->db->get();
                        if($query7->num_rows() >0){
                            $regcount=$query7->row()->reg;
                        }

                        $this->db->select('distinct(b.register_no)');
                        $this->db->from('student_course_registration b');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->join('marks d', 'd.dummyno=c.dummyno');
                        $this->db->where(array('b.subject_code'=>$subject_code,'b.register_no'=>$register_no));
                        $this->db->where_in('d.grade',array('RA','SA','AB','W'));
                        $query5=$this->db->get();
                        if($query5->num_rows() >0 || $regcount >1){
                            $this->db->select('distinct(b.register_no)');
                            $this->db->from('student_course_registration b');
                            $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                            $this->db->join('marks d', 'd.dummyno=c.dummyno');
                            $this->db->where(array('b.subject_code'=>$subject_code,'b.register_no'=>$register_no));
                            $this->db->where('d.grade','pass');
                            $query6=$this->db->get();
                            if($query6->num_rows() ==0 || $regcount >1){
                                $tab2='';
                                $this->db->select('*');
                                $this->db->where($data2);
                                $query3=$this->db->get('sublink');
                                if($query3->num_rows() >0){
                                    foreach ($query3->result() as $row3) {
                                        $markid=$row3->markid;
                                        $this->db->select('*');
                                        $this->db->where(array('markid'=>$markid,'register_no'=>$register_no,'cycle'=>$cycle));
                                        $query4=$this->db->get($tab);
                                        if($query4->num_rows() ==0){
                                            if($tab=='internal_marks_lab'){
                                                $this->db->select('*');
                                                $this->db->where(array('subject_code'=>$subject_code,'register_no'=>$register_no));
                                                $query4=$this->db->get('final_internal_marks');
                                                $tab2='final_internal_marks';
                                            }
                                        }
                                        if($query4->num_rows() >0){
                                            $row4=$query4->row();
                                            if($tab=='esem_arrearlab_marks' || $tab2=='final_internal_marks'){
                                                if(is_numeric($row4->marks)){
                                                    $mark=round($row4->marks);
                                                }else{
                                                    $mark=$row4->marks;
                                                }
                                            }else{
                                                $mark=round($row4->gtotalto100);
                                            }
                                        }else{
                                            // FIX: For esem_arrearlab_marks, do NOT fallback to mapping.internals
                                            if ($tab == 'esem_arrearlab_marks') {
                                                $mark = '';
                                            } else {
                                                $this->db->select('internals');
                                                $this->db->where('registration_id',$registration_id);
                                                $this->db->where('internals is NOT NULL');
                                                $query3=$this->db->get('mapping');
                                                if($query3->num_rows() >0){
                                                    $introw=$query3->row();
                                                    $mark=$introw->internals;
                                                }else{
                                                    $mark='';
                                                }
                                            }
                                        }
                                        $table.='<tr>';
                                        $table.='<td class="text-center">'.$sno++.'</td>';
                                        $table.='<td class="text-center"></td>';
                                        $table.='<td class="text-center">'.$mark.'</td>';
                                        $table.='<td class="text-center">1</td>';
                                        $table.='<td class="text-center">'.$register_no.'</td>';
                                        $table.='<td class="text-center">'.$subject_code.'</td>';
                                        $table.='<td class="text-center">'.$sem.'</td>';
                                        $table.='<td class="text-center">'.$sdetails['regulation'].'</td>';
                                        $table.='</tr>';
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        $table.='<tfoot><br><br>
            <tr>
                <button type="button" class="btn btn-success btn-block col-md-6" id="exportreport">Export To Excel</button>
            </tr>
        </tfoot>';
        $table .= '</tbody></table>';
        return array('result'=>true,'table'=>$table);
    } else {
        $table .= '</tbody></table>';
        return array('result'=>false,'table'=>'');
    }
}
       public function get_endsem_tcpc_marks($cycle,$degree,$sem) {
             $table='';
             $sno=1;
             $ccode='3122';
             $arr=array();
             $table = '<table>
               <thead>
                 <tr>
                   <td  class="cell-29">S.No</td>
                 <td  class="cell-29">Dummy Number</td>
                  <td  class="cell-29">Register No.</td>
                  <td  class="cell-29">Subject Code</td>
                  <td  class="cell-29">Marks(100)</td>
                    <td  class="cell-29">Semester</td>
                 </tr>
                 </thead>';
             $table .= '<tbody>';
             if($degree=='UG'){
               if($sem==1){
                   $programs=array(1000,1001,1002,1003,3001,3002,3003,5001,5002);
                 }else{
                   $programs=array(1001,1002,1003,3001,3002,3003,5001,5002);
                   }
            }else if($degree=='PG'){
                $programs=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001);
            }else if($degree=='MBA'){
                $programs=array(8001);
            }else if($degree=='PHD'){
                $programs=array(1111);
              }
              $this->db->select('b.markid,b.program,b.batch,b.section,b.regulation,b.sem,b.subcode,b.type,b.staffid,b.subtype');
              $this->db->from('subject a');
              $this->db->join('sublink b','a.subject_code=b.subcode');
              $this->db->where(array('b.sem'=>$sem,'b.cycle'=>$cycle));
              $this->db->where_in('a.type',array('tcpc','lit1','lit2','lit3','lit4','lit5','lit6','lit7','lit8','lit9','lit10'));
              $this->db->where_in('b.program',$programs);
              $this->db->order_by('b.batch asc,b.program asc,b.section asc');
              $sql1=$this->db->get();
              //print_r($this->db->last_query());
              if($sql1->num_rows() >0){
                  $str='';
              foreach ($sql1->result() as $row1) {
                $markid=$row1->markid;
                $subject_code =$row1->subcode;
                $batch=$row1->batch;
                $sem=$row1->sem;
                $sbatch=substr($row1->batch, 2);
                $regulation=$row1->regulation;
                $section=$row1->section;
                $program=$row1->program;
                $staffid=$row1->staffid;
                $type=$row1->type;
      		  $subtype=$row1->subtype;
                if($sem==1){
                  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
        $ksection='a.section';
      }else{
         $ksection='a.section_I';
       }
                }else if($sem==2){
                  if($program == 8001 || $program == 6001 || $program == 6002 || $program == 7001){
        $ksection='a.section';
      }else{
         $ksection='a.section_II';
       }
                }else{
                  $ksection='a.section';
                }
                if ($regulation==2018) { // uncomment this contains to geting both arrear and regular tcpc marks (same batch regular and additional course issuse solved)
                  if($row1->batch==2021){
                    $tab1='student_course_registration b';
                    $tab2='mapping c';
                    $regno=$ccode.$sbatch.$program;
                    if($section==null || $section=='' || $section=='all'){
                      if($type==0){

      					 $data = array(
                         'b.subject_code' =>''.$subject_code.'',
                          'b.registration_date <' =>''.$cycle.'',
                         'c.exam_registration_date'=>''.$cycle.'',
      				            'b.staffid' =>$staffid,
								'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                         'a.status'=>'active'
                       );

                        }else{
      					   if($subtype==1){
      						    $data = array(
                           'b.subject_code' =>''.$subject_code.'',
                           'b.registration_date ' =>''.$cycle.'',
                           'c.exam_registration_date'=>''.$cycle.'',
                				   'b.staffid' =>$staffid,
								   'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                				    'a.status'=>'active'
                );
      					   }else{
      						   $data = array(
                           'b.subject_code' =>''.$subject_code.'',
                           'b.registration_date ' =>''.$cycle.'',
                           'c.exam_registration_date'=>''.$cycle.'',
						   'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                           'a.status'=>'active'
                         );
      					   }

                          }

                    }else{
                      if($type==0){

      				    $data = array(
                       'b.subject_code' =>''.$subject_code.'',
                       'b.registration_date <' =>''.$cycle.'',
                       'c.exam_registration_date'=>''.$cycle.'',
      				   'b.staffid' =>$staffid,
                       $ksection=>''.$section.'',
					   'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                       'a.status'=>'active'
                   );


                   }else{

      						 $data = array(
                      'b.subject_code' =>''.$subject_code.'',
                      'b.registration_date ' =>''.$cycle.'',
                      'c.exam_registration_date'=>''.$cycle.'',
                      $ksection=>''.$section.'',
					  'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                      'a.status'=>'active'
                     );


                     }
                     }
                  }else{
                    $tab1='student_course_registration b';
                    $tab2='mapping c';
                    $regno=$sbatch.$program;
                    if($section==null || $section=='' || $section=='all'){
                      if($type==0){

      				 if($subtype==1){
      						  $data = array(
                         'b.subject_code' =>''.$subject_code.'',
                          'b.registration_date <' =>''.$cycle.'',
                         'c.exam_registration_date'=>''.$cycle.'',
      				            'b.staffid' =>$staffid,
								'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                         'a.status'=>'active'
                       );
      					 }else{
      						  $data = array(
                         'b.subject_code' =>''.$subject_code.'',
                          'b.registration_date <' =>''.$cycle.'',
                         'c.exam_registration_date'=>''.$cycle.'',
						 'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                         'a.status'=>'active'
                       );
      					 }
                        }else{

      				   if($subtype==1){
      						  $data = array(
                           'b.subject_code' =>''.$subject_code.'',
                           'b.registration_date ' =>''.$cycle.'',
                           'c.exam_registration_date'=>''.$cycle.'',
      					           'b.staffid' =>$staffid,
								   'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                           'a.status'=>'active'
                         );
      					 }else{
      						 $data = array(
                           'b.subject_code' =>''.$subject_code.'',
                           'b.registration_date ' =>''.$cycle.'',
                           'c.exam_registration_date'=>''.$cycle.'',
						   'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                           'a.status'=>'active'
                         );
      					 }
                          }
                    }else{
                      if($type==0){


      					 $data = array(
                       'b.subject_code' =>''.$subject_code.'',
                       'b.registration_date <' =>''.$cycle.'',
                       'c.exam_registration_date'=>''.$cycle.'',
      				          'b.staffid' =>$staffid,
                       $ksection=>''.$section.'',
					   'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                       'a.status'=>'active'
                   );

                   }else{

      			   if($subtype==1){
      						  $data = array(
                      'b.subject_code' =>''.$subject_code.'',
                      'b.registration_date ' =>''.$cycle.'',
                      'c.exam_registration_date'=>''.$cycle.'',
      			        	'b.staffid' =>$staffid,
                      $ksection=>''.$section.'',
					  'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                      'a.status'=>'active'
                     );
      					 }else{
      						 $data = array(
                      'b.subject_code' =>''.$subject_code.'',
                      'b.registration_date ' =>''.$cycle.'',
                      'c.exam_registration_date'=>''.$cycle.'',
                      $ksection=>''.$section.'',
					  'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                      'a.status'=>'active'
                     );
      					 }
                     }
                     }
                  }
                } else  if ($regulation>=2021) {
                    $tab1='student_course_registration_r2021 b';
                    $tab2='mapping_r2021 c';
                    if($program==1000 && $sem==1){
                        $regno=$ccode.$sbatch;

      						   if($subtype==1){
      						   $data = array(
                                 'b.subject_code' =>''.$subject_code.'',
                                 'b.registration_date ' =>''.$cycle.'',
                                 'c.exam_registration_date'=>''.$cycle.'',
      						               'b.staffid' =>$staffid,
                                 'a.section_I'=>''.$section.'',
								 'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                                 'a.status'=>'active');
      					 }else{
      						   $data = array(
                                 'b.subject_code' =>''.$subject_code.'',
                                 'b.registration_date ' =>''.$cycle.'',
                                 'c.exam_registration_date'=>''.$cycle.'',
                                 'a.section_I'=>''.$section.'',
								 'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                                 'a.status'=>'active');
      					 }


                      }else{
                          $regno=$ccode.$sbatch.$program;
                              if($section==null || $section=='' || $section=='all'){
                                if($type==0){


      						  $data = array(
                                   'b.subject_code' =>''.$subject_code.'',
                                    'b.registration_date <' =>''.$cycle.'',
                                   'c.exam_registration_date'=>''.$cycle.'',
      							    'b.staffid' =>$staffid,
									'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                                   'a.status'=>'active'
                                 );

                                  }else{


      							  if($subtype==1){
      						 $data = array(
                                     'b.subject_code' =>''.$subject_code.'',
                                     'b.registration_date ' =>''.$cycle.'',
                                     'c.exam_registration_date'=>''.$cycle.'',
      							     'b.staffid' =>$staffid,
									 'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                                     'a.status'=>'active'

                                   );
      					 }else{
      						 $data = array(
                                     'b.subject_code' =>''.$subject_code.'',
                                     'b.registration_date ' =>''.$cycle.'',
                                     'c.exam_registration_date'=>''.$cycle.'',
									 'a.program' =>$program,
									'a.year_of_joining'=>$batch,
                                     'a.status'=>'active'

                                   );
      					                    }
                                    }
                              }else{
                                if($type==0){


      						 $data = array(
                                 'b.subject_code' =>''.$subject_code.'',
                                 'b.registration_date <' =>''.$cycle.'',
                                 'c.exam_registration_date'=>''.$cycle.'',
      						     'b.staffid' =>$staffid,
								 'a.program' =>$program,
								 'a.year_of_joining'=>$batch,
                                 $ksection=>''.$section.'',
                                 'a.status'=>'active'

                             );

                             }else{

      						 if($subtype==1){
      						  $data = array(
                                'b.subject_code' =>''.$subject_code.'',
                                'b.registration_date ' =>''.$cycle.'',
                                'c.exam_registration_date'=>''.$cycle.'',
      						    'b.staffid' =>$staffid,
                                $ksection=>''.$section.'',
								'a.program' =>$program,
							   'a.year_of_joining'=>$batch,
                                'a.status'=>'active'
                               );
      					 }else{
      						  $data = array(
                                'b.subject_code' =>''.$subject_code.'',
                                'b.registration_date ' =>''.$cycle.'',
                                'c.exam_registration_date'=>''.$cycle.'',
                                $ksection=>''.$section.'',
								'a.program' =>$program,
								'a.year_of_joining'=>$batch,
                                'a.status'=>'active'
                               );
      					 }
                               }
                               }
                        }
                }

                if ($regulation==2018) { // delete or comments this code after this cycle completes.it has  issue in getting issue arrear and regula tcpc for same batch ra and additionla course
                   if($row1->batch==2021){
                     $tab1='student_course_registration b';
                     $tab2='mapping c';
                     //$regno=$ccode.$sbatch.$program;
                     if($section==null || $section=='' || $section=='all'){
                           $data = array(
                             'a.program'=>$program,
                             'a.year_of_joining'=>$batch,
                            'b.subject_code' =>''.$subject_code.'',
                            'c.exam_registration_date'=>''.$cycle.'',
                            'a.status'=>'active'
                          );


                     }else{

                      $data = array(
                        'a.program'=>$program,
                        'a.year_of_joining'=>$batch,
                       'b.subject_code' =>''.$subject_code.'',
                       'c.exam_registration_date'=>''.$cycle.'',
                       $ksection=>''.$section.'',
                       'a.status'=>'active'
                      );

                      }
                   }else{
                     $tab1='student_course_registration b';
                     $tab2='mapping c';
                     //$regno=$sbatch.$program;
                     if($section==null || $section=='' || $section=='all'){

                           $data = array(
                             'a.program'=>$program,
                             'a.year_of_joining'=>$batch,
                            'b.subject_code' =>''.$subject_code.'',
                            'c.exam_registration_date'=>''.$cycle.'',
                            'a.status'=>'active'
                          );

                     }else{
                      $data = array(
                        'a.program'=>$program,
                        'a.year_of_joining'=>$batch,
                       'b.subject_code' =>''.$subject_code.'',
                       'c.exam_registration_date'=>''.$cycle.'',
                       $ksection=>''.$section.'',
                       'a.status'=>'active'
                      );
                      }
                   }
                 } else  if ($regulation>=2021) {
                     $tab1='student_course_registration_r2021 b';
                     $tab2='mapping_r2021 c';
                     if($program==1000 && $sem==1){
                      //   $regno=$ccode.$sbatch;


                                 $data = array(
                                   'a.year_of_joining'=>$batch,
                                  'b.subject_code' =>''.$subject_code.'',
                                  'c.exam_registration_date'=>''.$cycle.'',
                                  'a.section_I'=>''.$section.'',
                                  'a.status'=>'active');


                       }else{
                           $regno=$ccode.$sbatch.$program;
                               if($section==null || $section=='' || $section=='all'){

                                     $data = array(
                                       'a.program'=>$program,
                                       'a.year_of_joining'=>$batch,
                                      'b.subject_code' =>''.$subject_code.'',
                                      'c.exam_registration_date'=>''.$cycle.'',
                                      'a.status'=>'active'
                                    );

                               }else{

                                $data = array(
                                  'a.program'=>$program,
                                  'a.year_of_joining'=>$batch,
                                 'b.subject_code' =>''.$subject_code.'',
                                 'c.exam_registration_date'=>''.$cycle.'',
                                 $ksection=>''.$section.'',
                                 'a.status'=>'active'
                                );

                                }
                         }
                 } // // delete or comments this code after this cycle completes.it has  issue in getting issue arrear and regula tcpc for same batch ra and additionla course

                      $this->db->select('distinct(a.register_no)');
                      $this->db->from('student a');
                      $this->db->join($tab1, 'a.register_no=b.register_no');
                      $this->db->join($tab2, 'b.registration_id=c.registration_id');
                      $this->db->where($data);
                      //$this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
                      $this->db->order_by('a.register_no');
                      $query1=$this->db->get();
                      if($query1->num_rows()==0){
                          $tab1='student_course_registration b';
                          $tab2='mapping c';
                          $this->db->select('distinct(a.register_no)');
                          $this->db->from('student a');
                          $this->db->join($tab1, 'a.register_no=b.register_no');
                          $this->db->join($tab2, 'b.registration_id=c.registration_id');
                          $this->db->where($data);
                          //$this->db->where('a.register_no LIKE'.'"'.$regno.'%"');
                          $this->db->order_by('a.register_no');
                          $query1=$this->db->get();
                        }


      //echo $this->db->last_query().'<br><br>';
                    if($query1->num_rows() >0){
                      // if($batch==2021 && $program==1001 and $subject_code=='UHS2376'){

                        // }
                  foreach ($query1->result() as $row1) {
                       $register_no =$row1->register_no;
                       $this->db->select('a.dummyno,a.status,b.marks');
                       $this->db->from('dummyno a');
                       $this->db->join('endsem_tcpc_lab_marks b','a.register_no=b.register_no and a.cycle=b.cycle');
                       $this->db->where(array('a.subject_code'=>$subject_code,'b.markid'=>$markid,'b.register_no'=>$register_no,'b.cycle'=>$cycle,'b.staffid'=>$staffid));
                       $query2=$this->db->get();

      				// if($register_no==3122221003031) echo $this->db->last_query();
                       if($query2->num_rows() ==0){
                         $this->db->select('a.dummyno,a.status,b.marks');
                         $this->db->from('dummyno a');
                         $this->db->join('esem_arrearlab_marks b','a.register_no=b.register_no and a.cycle=b.cycle');
                         $this->db->where(array('a.subject_code'=>$subject_code,'b.markid'=>$markid,'b.register_no'=>$register_no,'b.cycle'=>$cycle,'b.staffid'=>$staffid));
                         $query2=$this->db->get();

                         }
                         //if($batch==2021 && $program==1001 and $subject_code=='UHS2376'){
                        //   echo $this->db->last_query().'</br></br>';
                        //   }
						 //echo $this->db->last_query().'</br></br>';
                         if($query2->num_rows() >0){
                           $row2=$query2->row();
                            $dummyno=$row2->dummyno;
                            $mark=$row2->marks;
                            $status=$row2->status;
                          //  if($status !=1){
                              $table.='<tr>';
                               $table.='<td  class="text-center">'.$sno++.'</td>';
                              $table.='<td  class="text-center">'.$dummyno.'</td>';
                               $table.='<td  class="text-center">'.$register_no.'</td>';
                              $table.='<td  class="text-center">'.$subject_code.'</td>';
                              $table.='<td  class="text-center">'.$mark.'</td>';
                                $table.='<td  class="text-center">'.$sem.'</td>';
                              $table.='</tr>';
                            //  }
                           }else{
                              if(!in_array($subject_code,$arr)){
                                 array_push($arr,$subject_code);
      						  // echo $register_no.' '.$subject_code.' '.$mark.'</br>';
							   //echo $this->db->last_query().'</br></br>';
                                   $str.=$subject_code.', ';
                                }
                             }
                    }
               }
              }
               $table.='<tfoot><br><br>
               <tr>
               <button type="button" class="btn btn-success btn-block col-md-6"  id="exportreport">Export To Excel</button>
               </tr>
              </tfoot>';
               $table .= '</tbody></table>';
                 if($str==''){
                   $msg='Processed Successfully!';
                   }else{
                     $msg='Processed partially and examinations are not conducted for the subjects '.substr($str,0,-2);
                     }
              return array('result'=>true,'msg'=>$msg,'table'=>$table);
              }else{
               $table .= '</tbody></table>';
              return array('result'=>false,'msg'=>'','table'=>'');
              }
           }
     public function tcpc_l50_marks($cycle,$degree,$sem,$tab){

              $table='';
              $sno=1;
              $ccode='3122';

               if($tab=='final_internal_marks'){
                 $table = '<table>
                   <thead>
                     <tr>
                       <td  class="cell-29">S.No</td>
                      <td  class="cell-29">DummyNo.</td>
                      <td  class="cell-29">Marks(100)</td>
                      <td  class="cell-29">Packet No.</td>
                      <td  class="cell-29">Register No.</td>
                      <td  class="cell-29">Subject Code</td>
                      <td  class="cell-29">Semester</td>
                      <td  class="cell-29">Regulation</td>

                     </tr>
                     </thead>';
                 }else{
                   $table = '<table>
                     <thead>
                       <tr>
                         <td  class="cell-29">S.No</td>
                        <td  class="cell-29">DummyNo.</td>
                        <td  class="cell-29">Register No.</td>
                        <td  class="cell-29">Subject Code</td>
                        <td  class="cell-29">Marks(100)</td>
                        <td  class="cell-29">Regulation</td>

                       </tr>
                       </thead>';
                   }

              $table .= '<tbody>';
              if($degree=='UG'){
               // if($sem==1){
               //   $programs=array(1000);
                  //}else{
                    $programs=array(1001,1002,3001,3002,3003,5001,1003,5002);
                 //   }
              }else if($degree=='PG'){
                 $programs=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
              }else if($degree=='MBA'){
                  $programs=array(8001);
              }else{
                  $programs=array(7001);
                }



                 $data = array(
                  'c.exam_registration_date'=>''.$cycle.'',
                  'a.status'=>'active'
                 );
                 $this->db->select('distinct(b.subject_code),semester as sem');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                 $this->db->join('subject d','b.subject_code=d.subject_code');
                 $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                 $this->db->where($data);
                 $this->db->where_in('d.subcat',array('tcpl50'));
                  $this->db->where_in('b.semester',$sem);
                 $this->db->where_in('a.program',$programs);
                 $this->db->order_by('a.program asc,b.subject_code asc');
                 $query1=$this->db->get();

                 if($query1->num_rows() >0){
                   foreach ($query1->result() as $row1) {
                        $subject_code =$row1->subject_code;

                        $data2 = array(
                         'b.subject_code' =>''.$subject_code.'',
                         'b.registration_date'=>''.$cycle.'',
                         'c.exam_registration_date'=>''.$cycle.'',
                         'a.status'=>'active'
                        );

                        $this->db->select('distinct(a.register_no)');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where_in('b.semester',$sem);
                        $this->db->where($data2);
                        $this->db->order_by('a.register_no');
                        $query2=$this->db->get();
                        //print_r($this->db->last_query());
                        if($query2->num_rows() >0){
                          foreach ($query2->result() as $row2) {

                                $register_no =$row2->register_no;
                                $sdetails=$this->GM->get_student_info($register_no);

                                if($row1->sem==1 && $degree=='UG'){
                                   $data2=array('program'=>1000,'subcode'=>$subject_code,'section'=>$sdetails['section_I'],'batch'=>$sdetails['year_of_joining'],'sem'=>$row1->sem,'cycle'=>$cycle);

                                   }else{
                                    if($sdetails['section']=='' || $sdetails['section']==NULL){
                                        $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'sem'=>$row1->sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                                      }else{
                                          $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'section'=>$sdetails['section'],'sem'=>$row1->sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                                        }
                                     }

                                $this->db->select('*');
                                $this->db->where($data2);
                                $query3=$this->db->get('sublink');
                                   if($query3->num_rows() ==0){
                                     if($row1->sem==1 && $degree=='UG'){
                                       if($sdetails['section']=='' || $sdetails['section']==NULL){
                                           $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'sem'=>$row1->sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                                         }else{
                                             $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'section'=>$sdetails['section'],'sem'=>$row1->sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                                           }
                                           $this->db->select('*');
                                           $this->db->where($data2);
                                           $query3=$this->db->get('sublink');
                                           if($query3->num_rows() ==0){
                                             $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'sem'=>$row1->sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);
                                             $this->db->select('*');
                                             $this->db->where($data2);
                                             $query3=$this->db->get('sublink');
                                             }
                                        }
                                     }
                                if($query3->num_rows() >0){
                                foreach ($query3->result() as $row3) {
                                  $markid=$row3->markid;

                                      $this->db->select('*');
                                      if($tab=='final_internal_marks'){
                                          $this->db->where(array('subject_code'=>$subject_code,'register_no'=>$register_no,'cycle'=>$cycle));
                                        }else{
                                            $this->db->where(array('markid'=>$markid,'register_no'=>$register_no,'cycle'=>$cycle));
                                          }

                                      $query4=$this->db->get($tab);

                                      if($query4->num_rows() >0){
                                         $row4=$query4->row();
                                         if(is_numeric($row4->marks)){
                                           $mark=round($row4->marks);
                                           }else{
                                             $mark=$row4->marks;
                                             }

                                             if($tab=='final_internal_marks'){
                                               $table.='<tr>';
                                                $table.='<td  class="text-center">'.$sno++.'</td>';
                                                $table.='<td  class="text-center"></td>';
                                                $table.='<td  class="text-center">'.$mark.'</td>';
                                                $table.='<td  class="text-center">1</td>';
                                                $table.='<td  class="text-center">'.$register_no.'</td>';
                                                $table.='<td  class="text-center">'.$subject_code.'</td>';
                                                $table.='<td  class="text-center">'.$row1->sem.'</td>';
                                                $table.='<td  class="text-center">'.$sdetails['regulation'].'</td>';

                                               $table.='</tr>';
                                               }else{
                                                 $table.='<tr>';
                                                  $table.='<td  class="text-center">'.$sno++.'</td>';
                                                  $table.='<td  class="text-center"></td>';
                                                  $table.='<td  class="text-center">'.$register_no.'</td>';
                                                  $table.='<td  class="text-center">'.$subject_code.'</td>';
                                                  $table.='<td  class="text-center">'.$mark.'</td>';
                                                  $table.='<td  class="text-center">'.$sdetails['regulation'].'</td>';
                                                 $table.='</tr>';

                                                 }


                                        }

                                 }
                             }
                       }
               }else{

                         $data2 = array(
                         'b.subject_code' =>''.$subject_code.'',
                         'c.exam_registration_date'=>''.$cycle.'',
                         'a.status'=>'active'
                        );

                        $this->db->select('distinct(a.register_no)');
                        $this->db->from('student a');
                        $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                        $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                        $this->db->where_in('b.semester',$sem);
                        $this->db->where($data2);
                        $this->db->order_by('a.register_no');
                        $query2=$this->db->get();

						 foreach ($query2->result() as $row2) {

                                $register_no =$row2->register_no;
                                $sdetails=$this->GM->get_student_info($register_no);

                                if($row1->sem==1 && $degree=='UG'){
                                   $data2=array('program'=>1000,'subcode'=>$subject_code,'section'=>$sdetails['section_I'],'batch'=>$sdetails['year_of_joining'],'sem'=>$row1->sem,'cycle'=>$cycle);
                                   }else{
                                        $data2=array('program'=>$sdetails['program'],'subcode'=>$subject_code,'sem'=>$row1->sem,'batch'=>$sdetails['year_of_joining'],'cycle'=>$cycle);

                                     }

                                $this->db->select('*');
                                $this->db->where($data2);
                                $query3=$this->db->get('sublink');

                                if($query3->num_rows() >0){
                                foreach ($query3->result() as $row3) {
                                  $markid=$row3->markid;


                                      if($tab=='final_internal_marks'){
										                       $this->db->select('*');
                                          $this->db->where(array('subject_code'=>$subject_code,'register_no'=>$register_no));
										                       $query5=$this->db->get($tab);
                                        }else{
										                      	 $this->db->select('*');
                                            $this->db->where(array('markid'=>$markid,'register_no'=>$register_no,'cycle'=>$cycle));
											                       $query5=$this->db->get('esem_arrearlab_marks');
                                          }



                                         if($query5->num_rows() >0){
                                            $row5=$query5->row();
                          											if(is_numeric($row5->marks)){
                          												$mark=round($row5->marks);
                          											}else{
                          												$mark=$row5->marks;
                          											}

                                           }else{
                                             $mark='';
                                             }

                                             if($tab=='final_internal_marks'){
                                               $table.='<tr>';
                                                $table.='<td  class="text-center">'.$sno++.'</td>';
                                                $table.='<td  class="text-center"></td>';
                                                $table.='<td  class="text-center">'.$mark.'</td>';
                                                $table.='<td  class="text-center">1</td>';
                                                $table.='<td  class="text-center">'.$register_no.'</td>';
                                                $table.='<td  class="text-center">'.$subject_code.'</td>';
                                                $table.='<td  class="text-center">'.$row1->sem.'</td>';
                                                $table.='<td  class="text-center">'.$sdetails['regulation'].'</td>';

                                               $table.='</tr>';
                                               }else{
                                                 $table.='<tr>';
                                                  $table.='<td  class="text-center">'.$sno++.'</td>';
                                                  $table.='<td  class="text-center"></td>';
                                                  $table.='<td  class="text-center">'.$register_no.'</td>';
                                                  $table.='<td  class="text-center">'.$subject_code.'</td>';
                                                  $table.='<td  class="text-center">'.$mark.'</td>';
                                                  $table.='<td  class="text-center">'.$sdetails['regulation'].'</td>';
                                                 $table.='</tr>';

                                                 }



                                 }
                             }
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
     public function get_iv_rooms($cycle,$examdate,$session){
        $this->db->select('a.block_id,a.block_name,a.room_id,a.room_name,a.columns,a.rows,a.strength');
        $this->db->from('blocks a');
        $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
        $this->db->where(array('b.exam_date'=>$examdate,'b.session'=>$session,'b.status'=>1));
        $this->db->order_by('b.room_id');
        $query=$this->db->get();
          $option.= '<option value="">Block & Room</option>';
        if($query->num_rows() >0){
            foreach ($query->result() as $row) {
              $room_id=$row->room_id;
              $block_name=$row->block_name;
              $room_name=$row->room_name;
                  $option.= '<option value="'.$room_id.'">'.$block_name.' - '. $room_name.'</option>';
              }
              }
              return $option;
       }
      public function get_iv_rooms_details($cycle,$examdate,$session,$limit){
        $this->db->select('a.block_id,a.block_name,a.room_id,a.room_name,a.columns,a.rows,a.strength');
        $this->db->from('blocks a');
        $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
        $this->db->where(array('b.exam_date'=>$examdate,'b.session'=>$session,'b.status'=>1));
        $this->db->order_by('b.room_id');
        $this->db->limit(1,$limit);
        $query=$this->db->get();
        if($query->num_rows() >0){
            return $query->row()->room_id;
        }
        }
    public function add_iv_details($cycle,$examdate,$session,$roomid,$staffid,$duty){
       if($duty==4) $msg='Hall Superintendent';
       else if($duty==1) $msg='Cheif Superintendent';
       else if($duty==2) $msg='College Representative';
       else if($duty==3) $msg='Squad';
       else if($duty==5)  $msg='CoE Office Duty';
       else if($duty==6)  $msg='CoE Office Duty & Squad';
      if($duty==4){
          $data=array('room_id'=>$roomid,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
          $idata=array('room_id'=>$roomid,'staff_id'=>$staffid,'duty'=>$duty,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
          $sdata=array('staff_id'=>$staffid,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
          $this->db->where($sdata);
          $this->db->delete('invigilator_details');
          $this->db->select ('*');
          $this->db->where($data);
          $query=$this->db->get('invigilator_details');
          if($query->num_rows() ==1){
             if($roomid==12 || $roomid==77|| $roomid==87){
              if($query->num_rows() <2){
                $this->db->insert('invigilator_details',$idata);
                  $msg=$msg.' Details Added!';
              }
            }else{
              $this->db->set('staff_id',$staffid);
              $this->db->where($data);
              $this->db->update('invigilator_details');
              $msg=$msg.' Details Updated!';
              }
            }else{
              $this->db->insert('invigilator_details',$idata);
                $msg=$msg.' Details Added!';
              }
      }else{
          $data=array('staff_id'=>$staffid,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
          $idata=array('staff_id'=>$staffid,'duty'=>$duty,'exam_date'=>$examdate,'room_id'=>NULL,'session'=>$session,'cycle'=>$cycle);
          $this->db->select ('*');
          $this->db->where($data);
          $query=$this->db->get('invigilator_details');
          if($query->num_rows() ==1){
            $this->db->set(array('duty'=>$duty,'room_id'=>NULL));
            $this->db->where($data);
            $this->db->update('invigilator_details');
            $msg=$msg.' Details Updated!';
            }else{
              $this->db->insert('invigilator_details',$idata);
                $msg=$msg.' Details Added!';
              }
       }
       $table = '<table>
         <thead>
           <tr>
             <td  class="cell-29">S.No</td>
           <td  class="cell-29">Exam date</td>
            <td  class="cell-29">Session</td>
            <td  class="cell-29">Staff</td>
            <td  class="cell-29">Duty</td>
            <td  class="cell-29">Room</td>
            <td  class="cell-29">Action</td>
           </tr>
           </thead>';
       $table .= '<tbody>';
       $sno=1;
       $this->db->select("*");
       $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
       $sql=$this->db->get('invigilator_details');
       if($sql->num_rows() >0){
           foreach($sql->result() as $row){
              $staff=$this->GM->get_staff_info($row->staff_id);
              $date=date('d-m-Y',strtotime($row->exam_date));
              $session=$row->session;
              $duty=$row->duty;
              if($duty==4) $duty='Hall Superintendent';
              else if($duty==1) $duty='Cheif Superintendent';
              else if($duty==2) $duty='College Representative';
              else if($duty==3) $duty='Squad';
              else if($duty==5) $duty='CoE Office Duty';
              else if($duty==6) $duty='CoE Office Duty & Squad';
              $table .='<tr>';
                $table .='<td style="text-align:center">'.$sno.'</td>';
                $table .='<td style="text-align:center">'.$date.'</td>';
                $table .='<td style="text-align:center">'.$session.'</td>';
                $table .='<td style="text-align:left">'.$staff['staffname'].'('.$staff['staffid'].')</td>';
                $table .='<td style="text-align:center">'.$duty.'</td>';
                if($row->duty==4){
                  $room=$this->GM->get_room_info($row->room_id);
                  $table .='<td style="text-align:left">'.$room['block_name'].' - '.$room['room_name'].'</td>';
                  }else{
                    $table .='<td style="text-align:center">-</td>';
                    }
                $table.='<td style="text-align:center"><button class="btn btn-md btn-danger deliv" data-staffid="'.$row->staff_id.'" data-examdate="'.$examdate.'" data-session="'.$session.'" data-cycle="'.$cycle.'"   data-toggle="tooltip" data-placement="left" title="Delete">'.'<strong>Delete</strong></button></td>';
                $table .='</tr>';
                $sno++;
             }
         }
          $table .= '</tbody> </table>';
          return array('result'=>true,'msg'=>$msg,'table'=>$table);
   }
public function get_iv_details($cycle,$examdate,$session){
  $table = '<table>
    <thead>
      <tr>
        <td  class="cell-29">S.No</td>
      <td  class="cell-29">Exam date</td>
       <td  class="cell-29">Session</td>
       <td  class="cell-29">Staff</td>
       <td  class="cell-29">Duty</td>
       <td  class="cell-29">Room</td>
       <td  class="cell-29">Action</td>
      </tr>
      </thead>';
  $table .= '<tbody>';
  $sno=1;
  $this->db->select("*");
  $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
  $sql=$this->db->get('invigilator_details');
  if($sql->num_rows() >0){
      foreach($sql->result() as $row){
         $staff=$this->GM->get_staff_info($row->staff_id);
         $date=date('d-m-Y',strtotime($row->exam_date));
         $session=$row->session;
         $duty=$row->duty;
         if($duty==4) $duty='Hall Superintendent';
         else if($duty==1) $duty='Cheif Superintendent';
         else if($duty==2) $duty='College Representative';
         else if($duty==3) $duty='Squad';
         else if($duty==5) $duty='CoE Office Duty';
         else if($duty==6) $duty='CoE Office Duty & Squad';
         $table .='<tr>';
           $table .='<td style="text-align:center">'.$sno.'</td>';
           $table .='<td style="text-align:center">'.$date.'</td>';
           $table .='<td style="text-align:center">'.$session.'</td>';
           $table .='<td style="text-align:left">'.$staff['staffname'].'('.$staff['staffid'].')</td>';
           $table .='<td style="text-align:center">'.$duty.'</td>';
           if($row->duty==4){
             $room=$this->GM->get_room_info($row->room_id);
             $table .='<td style="text-align:left">'.$room['block_name'].' - '.$room['room_name'].'</td>';
             }else{
               $table .='<td style="text-align:center">-</td>';
               }
           $table.='<td style="text-align:center"><button class="btn btn-md btn-danger deliv" data-staffid="'.$row->staff_id.'" data-examdate="'.$examdate.'" data-session="'.$session.'" data-cycle="'.$cycle.'"   data-toggle="tooltip" data-placement="left" title="Delete">'.'<strong>Delete</strong></button></td>';
           $table .='</tr>';
           $sno++;
        }
        $table .= '</tbody> </table>';
        return array('result'=>true,'msg'=>'Data fetched','table'=>$table);
    }
  }
  public function delete_iv_details($cycle,$examdate,$session,$staffid){
    $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'staff_id'=>$staffid));
    $sql=$this->db->delete('invigilator_details');
    $table = '<table>
      <thead>
        <tr>
          <td  class="cell-29">S.No</td>
        <td  class="cell-29">Exam date</td>
         <td  class="cell-29">Session</td>
         <td  class="cell-29">Staff</td>
         <td  class="cell-29">Duty</td>
         <td  class="cell-29">Room</td>
         <td  class="cell-29">Action</td>
        </tr>
        </thead>';
    $table .= '<tbody>';
    $sno=1;
    $this->db->select("*");
    $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
    $sql=$this->db->get('invigilator_details');
    if($sql->num_rows() >0){
        foreach($sql->result() as $row){
           $staff=$this->GM->get_staff_info($row->staff_id);
           $date=date('d-m-Y',strtotime($row->exam_date));
           $session=$row->session;
           $duty=$row->duty;
           if($duty==4) $duty='Hall Superintendent';
           else if($duty==1) $duty='Cheif Superintendent';
           else if($duty==2) $duty='College Representative';
           else if($duty==3) $duty='Squad';
           else if($duty==5) $duty='CoE Office Duty';
           else if($duty==6) $duty='CoE Office Duty & Squad';
           $table .='<tr>';
             $table .='<td style="text-align:center">'.$sno.'</td>';
             $table .='<td style="text-align:center">'.$date.'</td>';
             $table .='<td style="text-align:center">'.$session.'</td>';
             $table .='<td style="text-align:left">'.$staff['staffname'].'('.$staff['staffid'].')</td>';
             $table .='<td style="text-align:center">'.$duty.'</td>';
             if($row->duty==4){
               $room=$this->GM->get_room_info($row->room_id);
               $table .='<td style="text-align:left">'.$room['block_name'].' - '.$room['room_name'].'</td>';
               }else{
                 $table .='<td style="text-align:center">-</td>';
                 }
             $table.='<td style="text-align:center"><button class="btn btn-md btn-danger deliv" data-staffid="'.$row->staff_id.'" data-examdate="'.$examdate.'" data-session="'.$session.'" data-cycle="'.$cycle.'"   data-toggle="tooltip" data-placement="left" title="Delete">'.'<strong>Delete</strong></button></td>';
             $table .='</tr>';
             $sno++;
          }
          $table .= '</tbody> </table>';
          return array('result'=>true,'msg'=>'Data deleted!','table'=>$table);
      }
    }
   public function upload_invigilation_details($examdate,$session, $cycle,$staffid,$type,$roomid){
     $data=array('room_id'=>$roomid,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
     $idata=array('room_id'=>$roomid,'staff_id'=>$staffid,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
     $this->db->select ('*');
     $this->db->where($data);
     $query=$this->db->get('invigilator_details');
     $rows=$query->num_rows();
     if($rows==1){
       if($type==1){
        $this->db->insert('invigilator_details',$idata);
         }else{
           // $this->db->set('staff_id',$staffid);
           // $this->db->where($data);
           // $this->db->update('invigilator_details');
           }
       }else if($rows==0){
         $this->db->insert('invigilator_details',$idata);
         }
            return array('result'=>true,'msg'=>'Invigilator Details Uploaded!');
     }
public function save_ab_sa_mp_details($cycle,$examdate,$session,$regnos,$type){
  $i=0;$j=0;
//  var_dump($regnos);
  if(count($regnos) >0){
     foreach ($regnos as $register_no) {
       $student=$this->GM->get_student_info($register_no);
       $this->db->select("*");
       $this->db->where(array('register_no'=>$register_no,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
       $query=$this->db->get('seatings');
       if($query->num_rows() >0){
          $subject_code=$query->row()->subject_code;
          $this->db->select('semester');
          $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subject_code));
          $query2=$this->db->get('student_course_registration');
          if($query2->num_rows()==1){
            $semester=$query2->row()->semester;
            }
            if($type=='AB'){
              $data=array('register_no'=>$register_no,'subject_code'=>$subject_code,'semester'=>$semester,'regulation'=>$student['regulation'],'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'status'=>1);
              }else if($type=='SA'){
                $data=array('register_no'=>$register_no,'subject_code'=>$subject_code,'semester'=>$semester,'regulation'=>$student['regulation'],'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'status'=>3);
            }else{
              $data=array('register_no'=>$register_no,'subject_code'=>$subject_code,'semester'=>$semester,'regulation'=>$student['regulation'],'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'status'=>2);
              }
            $this->db->select("*");
            $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subject_code,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
            $query3=$this->db->get('dummyno');
            if($query3->num_rows() ==1){
              $j++;
              }else{
                $this->db->insert('dummyno',$data);
                $i++;
                }
         }
    }
}
$table = '<table>
  <thead>
    <tr>
      <td  class="cell-29">S.No</td>
    <td  class="cell-29">Exam date</td>
     <td  class="cell-29">Session</td>
     <td  class="cell-29">Register No.</td>
     <td  class="cell-29">Name</td>
     <td  class="cell-29">Subject Code</td>
      <td  class="cell-29">AB / SA / MP</td>
     <td  class="cell-29">Action</td>
    </tr>
    </thead>';
$table .= '<tbody>';
$sno=1;
$this->db->select("*");
$this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
  $this->db->where_in('status',array(1,2,3));
$sql=$this->db->get('dummyno');
if($sql->num_rows() >0){
    foreach($sql->result() as $row){
       $student=$this->GM->get_student_info($row->register_no);
       $date=date('d-m-Y',strtotime($row->exam_date));
       $session=$row->session;
       if($row->status==1){
          $type='AB';
         }else if($row->status==2){
           $type='MP';
        }else if($row->status==3){
            $type='SA';
         }
       $table .='<tr>';
         $table .='<td style="text-align:center">'.$sno.'</td>';
         $table .='<td style="text-align:center">'.$date.'</td>';
         $table .='<td style="text-align:center">'.$session.'</td>';
         $table .='<td style="text-align:center">'.$row->register_no.'</td>';
         $table .='<td style="text-align:left">'.$student['name'].'</td>';
         $table .='<td style="text-align:center">'.$row->subject_code.'</td>';
        $table .='<td style="text-align:center">'.$type.'</td>';
         $table.='<td style="text-align:center"><button class="btn btn-md btn-danger delab" data-regno="'.$row->register_no.'" data-subcode="'.$row->subject_code.'" data-examdate="'.$examdate.'" data-session="'.$session.'" data-cycle="'.$cycle.'"   data-toggle="tooltip" data-placement="left" title="Delete">'.'<strong>Delete</strong></button></td>';
         $table .='</tr>';
         $sno++;
      }
      $table .= '</tbody> </table>';
  }
if($i >0 || $j >0){
  if($type=='AB'){
    return array('result'=>true,'msg'=>$i.' Absentess Details Updated!','table'=>$table);
    }else if($type=='SA'){
      return array('result'=>true,'msg'=>$i.' SA Details Updated!','table'=>$table);
      }else{
          return array('result'=>true,'msg'=>$i.' Malpractice Details Updated!','table'=>$table);
        }
  }else{
    if($type=='AB'){
        return array('result'=>false,'msg'=>'Failed to Update Absentess Details.','table'=>'');
      }else   if($type=='AB'){
          return array('result'=>false,'msg'=>'Failed to Update SA Details.','table'=>'');
        }else{
            return array('result'=>false,'msg'=>'Failed to Update Malpractice Details.','table'=>'');
          }
    }
}
public function get_ab_sa_mp_details($cycle,$examdate,$session){
  $table = '<table>
    <thead>
      <tr>
        <td  class="cell-29">S.No</td>
      <td  class="cell-29">Exam date</td>
       <td  class="cell-29">Session</td>
       <td  class="cell-29">Register No.</td>
       <td  class="cell-29">Name</td>
       <td  class="cell-29">Subject Code</td>
        <td  class="cell-29">AB / SA / MP</td>
       <td  class="cell-29">Action</td>
      </tr>
      </thead>';
  $table .= '<tbody>';
  $sno=1;
  $this->db->select("*");
  $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
  $this->db->where_in('status',array(1,2,3));
  $sql=$this->db->get('dummyno');
  if($sql->num_rows() >0){
      foreach($sql->result() as $row){
         $student=$this->GM->get_student_info($row->register_no);
         $date=date('d-m-Y',strtotime($row->exam_date));
         $session=$row->session;
         if($row->status==1){
            $type='AB';
           }else if($row->status==2){
             $type='MP';
          }else if($row->status==3){
              $type='SA';
           }
         $table .='<tr>';
           $table .='<td style="text-align:center">'.$sno.'</td>';
           $table .='<td style="text-align:center">'.$date.'</td>';
           $table .='<td style="text-align:center">'.$session.'</td>';
           $table .='<td style="text-align:center">'.$row->register_no.'</td>';
           $table .='<td style="text-align:left">'.$student['name'].'</td>';
           $table .='<td style="text-align:center">'.$row->subject_code.'</td>';
          $table .='<td style="text-align:center">'.$type.'</td>';
           $table.='<td style="text-align:center"><button class="btn btn-md btn-danger delab" data-regno="'.$row->register_no.'"  data-subcode="'.$row->subject_code.'" data-examdate="'.$examdate.'" data-session="'.$session.'" data-cycle="'.$cycle.'"   data-toggle="tooltip" data-placement="left" title="Delete">'.'<strong>Delete</strong></button></td>';
           $table .='</tr>';
           $sno++;
        }
        $table .= '</tbody> </table>';
          return array('result'=>true,'msg'=>'Data Exist!','table'=>$table);
    }
  }
  public function delete_ab_sa_mp_details($cycle,$examdate,$session,$regno,$subject_code){
    $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'register_no'=>$regno,'subject_code'=>$subject_code));
    $sql=$this->db->delete('dummyno');
    $table = '<table>
      <thead>
        <tr>
          <td  class="cell-29">S.No</td>
        <td  class="cell-29">Exam date</td>
         <td  class="cell-29">Session</td>
         <td  class="cell-29">Register No.</td>
         <td  class="cell-29">Name</td>
         <td  class="cell-29">Subject Code</td>
          <td  class="cell-29">AB / SA / MP</td>
         <td  class="cell-29">Action</td>
        </tr>
        </thead>';
    $table .= '<tbody>';
    $sno=1;
    $this->db->select("*");
    $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
      $this->db->where_in('status',array(1,2,3));
    $sql=$this->db->get('dummyno');
    if($sql->num_rows() >0){
        foreach($sql->result() as $row){
           $student=$this->GM->get_student_info($row->register_no);
           $date=date('d-m-Y',strtotime($row->exam_date));
           $session=$row->session;
           if($row->status==1){
              $type='AB';
             }else if($row->status==2){
               $type='MP';
            }else if($row->status==3){
                $type='SA';
             }
           $table .='<tr>';
             $table .='<td style="text-align:center">'.$sno.'</td>';
             $table .='<td style="text-align:center">'.$date.'</td>';
             $table .='<td style="text-align:center">'.$session.'</td>';
             $table .='<td style="text-align:center">'.$row->register_no.'</td>';
             $table .='<td style="text-align:left">'.$student['name'].'</td>';
             $table .='<td style="text-align:center">'.$row->subject_code.'</td>';
            $table .='<td style="text-align:center">'.$type.'</td>';
             $table.='<td style="text-align:center"><button class="btn btn-md btn-danger delab" data-regno="'.$row->register_no.'" data-subcode="'.$row->subject_code.'" data-examdate="'.$examdate.'" data-session="'.$session.'" data-cycle="'.$cycle.'"   data-toggle="tooltip" data-placement="left" title="Delete">'.'<strong>Delete</strong></button></td>';
             $table .='</tr>';
             $sno++;
          }
          $table .= '</tbody> </table>';
      }
      return array('result'=>true,'msg'=>'Data deleted!','table'=>$table);
    }
public function add_staff($staffid,$name,$gender,$category,$email,$desg,$dept,$mobile){
  $idata=array("staffid"=>$staffid,'staffname'=>$name,'gender'=>$gender,'category'=>$category,'dept'=>$dept,'desg'=>$desg,'email'=>$email,'mobile'=>$mobile);
  $this->db->select('*');
  $this->db->where('staffid',$staffid);
  $query=$this->db->get('staff');
  if($query->num_rows() ==1){
       $this->db->set(array('staffname'=>$name,'dept'=>$dept,'desg'=>$desg,'email'=>$email,'gender'=>$gender,'category'=>$category,'mobile'=>$mobile));
      $this->db->where('staffid',$staffid);
      $this->db->update('staff');
      $this->db->set(array('email'=>$email));
     $this->db->where('username',$staffid);
     $this->db->update('staff_login');
      return array('result'=>true,'msg'=>'Staff Details Updated');
    }else{
      $user_agent = $_SERVER['HTTP_USER_AGENT'];
      $os = $this->AU->getOS($user_agent);
      $ip = $_SERVER['REMOTE_ADDR'];
      $sdata=array('username'=>$staffid,'email'=>$email,'password'=>'e640ca64a69ba227e89c0537854c9e5138053c1d615a83ff8958eab0b92474d088cbc54194d7365448f5d21f6f6e943058316d942e366fa4647691ea5b508d01','salt'=>'eee86a7b885175826cf0fc1c7adb175c574c1b368feda056e188b47041109c7eb151de27787b92c3a31685f772a467a2f171077106f6d1ea71f8bc4e0400f2b4','timestamp'=>date("d-M-Y h:i:sa"),'ipadd'=>$ip,'host'=>$os,'status'=>0);
      $this->db->insert('staff',$idata);
      $this->db->insert('staff_login',$sdata);
        return array('result'=>true,'msg'=>'Staff details added  successfully.default password is 123456');
      }
  }
  public function get_staff_details($staffid,$cycle){
    $this->db->select('a.subcode,b.subject_name, a.markid,a.sem, a.program,a.batch,a.regulation,a.section,a.subtype,b.type');
    $this->db->from('sublink a');
    $this->db->join('subject b','a.subcode=b.subject_code');
    $this->db->where(array("a.staffid"=>$staffid,'a.cycle'=>$cycle));
    $this->db->order_by('a.subcode asc,a.program asc');
    $query = $this->db->get();
  if ($query->num_rows() > 0) {
      $option = '<option value=""> Select Subject </option>';
      foreach ($query->result() as $row) {
          $res=$this->GM->get_branch_info($row->program,$row->regulation);
              if($row->section=='' || $row->section==NULL){
                  $detail=$row->subcode.' - '.$row->subject_name.'  '.'[Batch: '.$row->batch.' '.$res['abbr'].']';
              }else{
                  $detail=$row->subcode.' - '.$row->subject_name.'  '.'[Batch: '.$row->batch.' '.$res['abbr'].' : '.$row->section.']';
              }
                  $option.= '<option data-markid="'.$row->markid.'" data-type="'.strtolower($row->type).'" data-subtype="'.strtolower($row->subtype).'"  data-program="'.$row->program.'"  data-sem="'.$row->sem.'"   data-regulation="'.$row->regulation.'"    data-section="'.$row->section.'" data-batch="'.$row->batch.'" value="'.$row->subcode.'">'.$detail.'</option>';
      }
      return array('result'=>true,'msg'=>$option);
      }else{
        return array('result'=>false,'msg'=>'No data found!');
        }
}
public function change_staff($staffid_old,$staffid_new,$program,$batch,$section,$sem,$subject_code,$cycle,$markid,$subtype,$subtype2,$regulation){
  $this->db->set('staffid',$staffid_new);
  $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
  $this->db->update('sublink');

  // if($subtype2==1){
  $this->db->select('distinct(register_no)');
    $this->db->where(array('markid'=>$markid));
    $sql=$this->db->get('internal_marks_r2025');
    if($sql->num_rows() ==0){
    $this->db->select('distinct(register_no)');
    $this->db->where(array('markid'=>$markid));
    $sql=$this->db->get('internal_marks_r2021');
    if($sql->num_rows() ==0){
      $this->db->select('distinct(register_no)');
      $this->db->where(array('markid'=>$markid));
      $sql=$this->db->get('internal_marks_general');
      if($sql->num_rows() ==0){
        $this->db->select('distinct(register_no)');
        $this->db->where(array('markid'=>$markid));
        $sql=$this->db->get('internal_marks_eg');
        if($sql->num_rows() ==0){
          $this->db->select('distinct(register_no)');
          $this->db->where(array('markid'=>$markid));
          $sql=$this->db->get('internal_marks_r2018');
            if($sql->num_rows() ==0){
              if($section=='' || $section==null ||$section=='all'){

                 $wh=array('b.subject_code'=>$subject_code,'a.year_of_joining'=>$batch,'b.semester'=>$sem,'b.staffid'=>$staffid_old);
                }else{
                   $wh=array('b.subject_code'=>$subject_code,'a.year_of_joining'=>$batch,'b.semester'=>$sem,'b.staffid'=>$staffid_old,'a.section'=>$section);
                  }
              $this->db->select('a.register_no');
              $this->db->from('student a');
              $this->db->join('student_course_registration b','a.register_no=b.register_no');
              $this->db->where($wh);
              $sql=$this->db->get();
              }
          }
        }
      }
    }

  foreach ($sql->result() as $row) {
    $this->db->select('*');
    $this->db->where(array('register_no' => $row->register_no,'subject_code'=>$subject_code,'semester'=>$sem));
    $sql2=$this->db->get('student_course_registration');
    if($sql2->num_rows() ==1){
      $this->db->set('staffid',$staffid_new);
      $this->db->where(array('register_no' => $row->register_no,'semester'=>$sem,'subject_code'=>$subject_code));
      $this->db->update('student_course_registration');
      $this->db->set('staffid',$staffid_new);
      $this->db->where(array('register_no' => $row->register_no,'semester'=>$sem,'subject_code'=>$subject_code));
      $this->db->update('student_course_registration_r2021');

      }else{
        $this->db->set('staffid',$staffid_new);
      $this->db->where(array('register_no' => $row->register_no,'semester'=>$sem,'subject_code'=>$subject_code));
      $this->db->update('student_course_registration');
      $this->db->set('staffid',$staffid_new);
      $this->db->where(array('register_no' => $row->register_no,'semester'=>$sem,'subject_code'=>$subject_code));
      $this->db->update('student_course_registration_r2021');
      }

  }
//  echo $this->db->last_query();
//}
   if(strtolower($subtype)=='lab' || strtolower($subtype)=='project')
  {
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('attendance_lab');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('internal_marks_lab');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('esemlab_status');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('esemlab_marks');

    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('endsem_tcpc_lab_status');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('esem_arrearlab_marks');

    //$this->db->set('staffid',$staffid_new);
    //$this->db->where(array('staffid'=>$staffid_old,'subject_code'=>$subject_code,'program'=>$program,'batch'=>$batch,'semester'=>$sem,'regulation'=>$regulation,'section'=>$section,'cycle'=>$cycle));
    //$this->db->update('project_claim');
  }else if(strtolower($subtype)=='tcpc' || strtolower($subtype)=='lit1' || strtolower($subtype)=='lit2' || strtolower($subtype)=='lit3' || strtolower($subtype)=='lit4' || strtolower($subtype)=='lit5' || strtolower($subtype)=='lit6' || strtolower($subtype)=='lit7' || strtolower($subtype)=='lit8' || strtolower($subtype)=='lit9' || strtolower($subtype)=='lit10'){
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('attendance_general');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('internal_marks_general');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('assignment_status');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('assignment_marks');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('attendance_sat');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('sat_marks');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('endsem_tcpc_lab_status');

    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('endsem_tcpc_lab_marks');
    $this->db->set('staffid',$staffid_new);
    $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
    $this->db->update('esem_arrearlab_marks');
  }else{
    if($regulation==2018){
          $this->db->set('staffid',$staffid_new);
          $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
          $this->db->update('attendance_r2018');
          $this->db->set('staffid',$staffid_new);
          $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
          $this->db->update('internal_marks_r2018');
          $this->db->set('staffid',$staffid_new);
          $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
          $this->db->update('assignment_status');
          $this->db->set('staffid',$staffid_new);
          $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
          $this->db->update('assignment_marks');
          $this->db->set('staffid',$staffid_new);
          $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
          $this->db->update('attendance_sat');
          $this->db->set('staffid',$staffid_new);
          $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
          $this->db->update('sat_marks');
      }else if($regulation>=2021){
           if($subject_code=='UGE2177' || $subject_code=='UGE3176'){
             $this->db->set('staffid',$staffid_new);
             $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
             $this->db->update('attendance_eg');
             $this->db->set('staffid',$staffid_new);
             $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
             $this->db->update('internal_marks_eg');
             $this->db->set('staffid',$staffid_new);
             $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
             $this->db->update('assignment_status');
             $this->db->set('staffid',$staffid_new);
             $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
             $this->db->update('assignment_marks');
             $this->db->set('staffid',$staffid_new);
             $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
             $this->db->update('attendance_sat');
             $this->db->set('staffid',$staffid_new);
             $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
             $this->db->update('sat_marks');
             }else{
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('attendance_r2025');
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('internal_marks_r2025');
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('attendance_r2021');
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('internal_marks_r2021');
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('assignment_status');
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('assignment_marks');
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('attendance_sat');
               $this->db->set('staffid',$staffid_new);
               $this->db->where(array('staffid'=>$staffid_old,'markid'=>$markid,'cycle'=>$cycle));
               $this->db->update('sat_marks');
               }
    }
    }
      return array('result'=>true,'msg'=>'Staff Changed from '.$staffid_old.' to '.$staffid_new.' for the subject code :'.$subject_code);
}
public function get_progress($program,$batch,$section,$tab){
  if($program==null && $batch ==null && $section==null){
    $this->db->select('*');
    $query=$this->db->get($tab);
  }else{
  if($section==NULL || $section=='' || $section=='all'){
    $this->db->select('*');
    $this->db->where(array('program'=>$program,'batch'=>$batch));
    $query=$this->db->get($tab);
  }else{
    if($section=='all'){
      $this->db->select('*');
      $this->db->where(array('program'=>$program,'batch'=>$batch));
      $query=$this->db->get($tab);
      }else{
        $this->db->select('*');
        $this->db->where(array('program'=>$program,'batch'=>$batch,'section'=>$section));
        $query=$this->db->get($tab);
        }

  }
  }
  if($query->num_rows() ==1){
    $row=$query->row();
    $progress=$row->progress;
    $msg=$row->msg;
    return array('progress'=>$progress,'msg'=>$msg);
  }else{
      return array('progress'=>'','msg'=>'');
    }
  }

  public function get_progress_2(){
      $this->db->select('*');
      $query=$this->db->get('progress');
    if($query->num_rows() ==1){
      $row=$query->row();
      $progress=$row->progress;
      $msg=$row->msg;
      return array('progress'=>$progress,'msg'=>$msg);
       }
    }
  public function set_progress($program, $batch,$section,$tab){
   if($program==null && $batch ==null && $section==null){
    $this->db->set(array('progress'=>0,'msg'=>''));
     $this->db->update($tab);
   }else{
    if($section==null || $section=='' || $section=='all'){
      $this->db->select('*');
      $this->db->where(array('program'=>$program,'batch'=>$batch));
      $query=$this->db->get($tab);
      if($query->num_rows() ==0){
        $this->db->insert($tab,array('program'=>$program,'batch'=>$batch,'progress'=>0,'msg'=>''));
      }else{
        $this->db->set(array('progress'=>0,'msg'=>''));
        $this->db->where(array('program'=>$program,'batch'=>$batch));
        $this->db->update($tab);
      }
    }else{
      $this->db->select('*');
      $this->db->where(array('program'=>$program,'batch'=>$batch,'section'=>$section));
      $query=$this->db->get($tab);
      if($query->num_rows() ==0){
        $this->db->insert($tab,array('program'=>$program,'batch'=>$batch,'section'=>$section,'progress'=>0,'msg'=>''));
      }else{
        $this->db->set(array('progress'=>0,'msg'=>''));
        $this->db->where(array('program'=>$program,'batch'=>$batch,'section'=>$section));
        $this->db->update($tab);
      }
    }
  }
  }
  public function get_lock_batchwise(){
    $cycle=$this->session->userdata('cycle');
 $this->db->select('distinct(a.year_of_joining),a.program,a.section');
//$this->db->select('a.register_no,b.registration_id,b.subject_code');
   $this->db->from('student a');
   $this->db->join('student_course_registration b','a.register_no=b.register_no');
   $this->db->join('mapping c','c.registration_id=b.registration_id');
  $this->db->join('program d','a.program=d.program_id');
   $this->db->where_not_in('a.program',array(1111,2222));
   $this->db->where(array('c.exam_registration_date'=>$cycle));
   //$this->db->where_in('a.program',array(1001,1002,1003,3001,3002,3003,5001,5002));
   $this->db->order_by('d.degree asc,program asc,a.year_of_joining desc');
   $sql=$this->db->get();
   foreach ($sql->result() as $sqlrow) {
     $batch=$sqlrow->year_of_joining;
     $program=$sqlrow->program;
     $section=$sqlrow->section;
      if($section==NULL || $section=='' || $section=='all'){
        $data=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
        $idata=array('program'=>$program,'batch'=>$batch,'status'=>0,'cycle'=>$cycle);
      }else{
        $data=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
        $idata=array('program'=>$program,'batch'=>$batch,'section'=>$section,'status'=>0,'cycle'=>$cycle);
      }
     $this->db->select('*');
     $this->db->where($data);
     $sql=$this->db->get('lock_batchwise');
     if ($sql->num_rows()>0) {
     } else {
         $this->db->insert('lock_batchwise', $idata);
     }
   }
   $data=array('cycle'=>$cycle);
   $this->db->select('*');
   $this->db->where($data);
   $this->db->order_by('program asc,batch desc,section asc');
   $sql=$this->db->get('lock_batchwise');
   if ($sql->num_rows()>0) {
       $table=array();
       $i=0;
       $sno=1;
       foreach ($sql->result() as $row) {
           $j=0;
           $status=$row->status;
           if ($status==0) {
             $div='<label class="switch">
                     <input type="checkbox"   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'"  value="1" >
                     <div class="slider round">
                     <span class="onn">No</span>
                     <span class="offf">Yes</span>
                      <!--END-->
                     </div>
                    </label>';
           } else{
             $div='<label class="switch">
                     <input type="checkbox" checked   class="action"  data-program="'.$row->program.'" data-batch="'.$row->batch.'"  data-section="'.$row->section.'"  value="0" >
                     <div class="slider round">
                     <span class="onn">No</span>
                     <span class="offf">Yes</span>
                      <!--END-->
                     </div>
                    </label>';
           }
           $branch=$this->GM->get_branch_info($row->program);
           $table[$i][$j++] =$sno++;
           $table[$i][$j++] =$branch['degree'].' '.$branch['programname'];
           $table[$i][$j++] =$row->batch;
           $table[$i][$j++] =$row->section;
           $table[$i++][$j] =$div;
       }
       return array('result'=>true,'msg'=>'Data Fetched','tab'=>$table);
   } else {
       return array('result'=>false,'msg'=>'Empty Data','tab'=>$table);
   }
  }
  public function lock_batchwise($program,$batch,$section,$status)
  {
     $cycle=$this->session->userdata('cycle');
    if($section=='' || $section==null){
      $data=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle);
   }else{
      $data=array('program'=>$program,'batch'=>$batch,'section'=>$section,'cycle'=>$cycle);
    }
    $this->db->select('distinct(markid),subcode,regulation');
    $this->db->where($data);
    $sql=$this->db->get('sublink');
    if($sql->num_rows() >0){
         foreach($sql->result() as $sqlrow){
           $markid=$sqlrow->markid;
           $subcode=$sqlrow->subcode;
          /// $regulation=$sqlrow->regulation;
           $subject=$this->GM->get_subject_info($subcode);
           if($subject['subtype']=='theory' || $subject['subtype']=='ncc'){
             $this->db->set('status',$status);
             $this->db->where('markid',$markid);
             $this->db->update('attendance_R2021');
             $this->db->set('status',$status);
             $this->db->where('markid',$markid);
             $this->db->update('attendance_R2018');
             $this->db->set('status',$status);
             $this->db->where('markid',$markid);
             $this->db->update('attendance_sat');
             $this->db->set('status',$status);
             $this->db->where('markid',$markid);
             $this->db->update('assignment_status');
             $this->db->set('status',$status);
             $this->db->where('markid',$markid);
             $this->db->update('attendance_general');
             }else if($subject['subtype']=='lab' || $subject['subtype']=='project'){
               $this->db->set('status',$status);
               $this->db->where('markid',$markid);
               $this->db->update('attendance_lab');
             }else{
               $this->db->set('status',$status);
               $this->db->where('markid',$markid);
               $this->db->update('assignment_status');
               $this->db->set('status',$status);
               $this->db->where('markid',$markid);
               $this->db->update('attendance_general');
               $this->db->set('status',$status);
               $this->db->where('markid',$markid);
               $this->db->update('attendance_sat');
             }
       }
        $this->db->set('status',$status);
        $this->db->where($data);
        $this->db->update('lock_batchwise');
          if($status==0){
              return array('result'=>true,'msg'=>'All subjects unlocked!');
         }else{
             return array('result'=>true,'msg'=>'All subjects locked!');
           }
}
}
public function get_regnos($cycle,$examdate,$subjects,$session,$type){
  if($type=='regular'){
       $where=array('b.registration_date'=>$cycle,'c.exam_registration_date'=>$cycle,'d.exam_date'=>$examdate,'d.session'=>$session,'a.program !='=>1111, 'a.status'=>'active');
    }else if($type=='arrear'){
      $where=array('b.registration_date <'=>$cycle,'c.exam_registration_date'=>$cycle,'d.exam_date'=>$examdate,'d.session'=>$session,'a.status'=>'active');
    }else if($type=='all' || $type=='AB' || $type=='SA' || $type=='MP'){
      $where=array('c.exam_registration_date'=>$cycle,'d.exam_date'=>$examdate,'d.session'=>$session,'a.status'=>'active');
    }else if($type=='extratime'){
      $where=array('c.exam_registration_date'=>$cycle,'d.exam_date'=>$examdate,'d.session'=>$session,'a.status'=>'active','a.extra_time'=>1);
    }else if($type=='phd'){
        $where=array('c.exam_registration_date'=>$cycle,'d.exam_date'=>$examdate,'d.session'=>$session,'a.status'=>'active','a.program'=>1111);
      }
  $this->db->select('distinct(a.register_no)');
  $this->db->from('student a');
  $this->db->join('student_course_registration b','a.register_no=b.register_no');
  $this->db->join('mapping c','b.registration_id=c.registration_id');
  $this->db->join('exam_timetable d','b.subject_code=d.subject_code and c.exam_registration_date=d.cycle' );
  $this->db->where($where);
  //$this->db->where_in('a.program',array(3001,3002,3003,5002));
  //$this->db->where_in('a.program',array(1001,1002,1003,3001,3003));
  $this->db->where_in('b.subject_code',$subjects);
  $this->db->order_by('a.register_no');
  $query=$this->db->get();

  //echo $this->db->last_query();
  $option='';
  if($query->num_rows() >0){
  foreach($query->result() as $row){
    $option.= "<option value='".$row->register_no."'>".$row->register_no."</option>";
    }
    return $option;
    }
}

  public function get_sem_lock($cycle,$regulation){
    $this->db->select('distinct(sem)');
    $this->db->where(array('cycle'=>$cycle,'regulation'=>$regulation));
    $this->db->order_by('sem asc');
    $query=$this->db->get('sublink');
    $option ='';
    if($query->num_rows() >0){
        $option = '<option value=""> Choose Semester </option>';
      foreach ($query->result() as $row) {
        $sem=$row->sem;
        $option.= '<option value="'.$sem.'">'.$sem.'</option>';

      }
      return $option;
    }
    }

    public function get_degree_lock($cycle,$regulation,$sem){
      $this->db->select('distinct(program)');
      $this->db->where(array('cycle'=>$cycle,'regulation'=>$regulation,'sem'=>$sem));
      $query=$this->db->get('sublink');
      $ug=$pg=$mba=0;
        $option ='';
      if($query->num_rows() >0){
          $option = '<option value=""> Choose Degree </option>';
        foreach ($query->result() as $row) {
          $program=$row->program;

          if($program==2001 || $program==2002 || $program==2003 || $program==4001 || $program==4002 || $program==4003 ||  $program==4004 ||  $program==4005 ||  $program==6001 || $program==6002 || $program==7001){
            $pg=1;
            }else if($program==8001){
              $mba=1;
            }else if($program==1000 || $program==1001 || $program==1002 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==1003 || $program==5002){
                $ug=1;
            }

        }
        if($ug==1){
            $option .= '<option value="UG">B.E./B.Tech.</option>';
          }
          if($pg==1){
              $option .= '<option value="PG">M.E./M.Tech.</option>';
            }
            if($mba==1){
                $option .= '<option value="MBA">M.B.A</option>';
              }

              return $option;
      }
      }

      public function get_cat_lock($cycle,$regulation,$sem,$degree){
        if($degree=='UG'){
          $program=array(1000,1001,1002,1003,3001,3002,3003,5001,5002);
      	}else if($degree=='PG'){
           $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
      	}else if($degree=='MBA'){
      	    $program=array(8001);
      	}

         $catarr=array();
           $this->db->select('distinct(b.cat)');
           $this->db->from('student a');
           $this->db->join('internal_marks_r2021 b','a.register_no=b.register_no');
           $this->db->join('sublink c','c.markid=b.markid');
           $this->db->where(array('b.cycle'=>$cycle,'c.sem'=>$sem,'a.regulation'=>$regulation));
           $this->db->where_in("c.program",$program);
           $query1=$this->db->get()->result();
           $this->db->select('distinct(b.cat)');
           $this->db->from('student a');
           $this->db->join('internal_marks_general b','a.register_no=b.register_no');
           $this->db->join('sublink c','c.markid=b.markid');
           $this->db->where(array('b.cycle'=>$cycle,'c.sem'=>$sem,'a.regulation'=>$regulation));
           $this->db->where_in("c.program",$program);
           $query2=$this->db->get()->result();
           $this->db->select('distinct(b.cat)');
           $this->db->from('student a');
           $this->db->join('internal_marks_eg b','a.register_no=b.register_no');
           $this->db->join('sublink c','c.markid=b.markid');
           $this->db->where(array('b.cycle'=>$cycle,'c.sem'=>$sem,'a.regulation'=>$regulation));
           $this->db->where_in("c.program",$program);
           $query3=$this->db->get()->result();
           $this->db->select('distinct(b.cat)');
           $this->db->from('student a');
           $this->db->join('internal_marks_r2018 b','a.register_no=b.register_no');
           $this->db->join('sublink c','c.markid=b.markid');
           $this->db->where(array('b.cycle'=>$cycle,'c.sem'=>$sem,'a.regulation'=>$regulation));
           $this->db->where_in("c.program",$program);
           $query4=$this->db->get()->result();

        $q1 = array_merge($query1, $query2);
        $q2=array_merge($q1, $query3);
        $query5=array_merge($q2,$query4);
          foreach ($query5 as $row5) {
            if(in_array($row5->cat,$catarr)){
            }else{
              array_push($catarr,$row5->cat);
            }
        }
        sort($catarr);
        $option='';

            $option.= '<option value="">Choose CAT</option>';
           foreach ($catarr as $c) {
            $option.= '<option value="'.$c.'">'.$c.'</option>';
           }
          return $option;
        }

        public function lock_cat_by_sem($cycle,$regulation,$sem,$degree,$cat){

          if($degree=='UG'){
            $program=array(1000,1001,1002,1003,3001,3002,3003,5001,5002);
          }else if($degree=='PG'){
             $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
          }else if($degree=='MBA'){
              $program=array(8001);
          }
            $this->db->select('distinct(markid)');
            $this->db->where(array('cycle'=>$cycle,'sem'=>$sem,'regulation'=>$regulation));
            $this->db->where_in('program',$program);
            $sql=$this->db->get('sublink');
            $status=0;
            if($sql->num_rows() >0){
                 foreach($sql->result() as $sqlrow){
                   $markid=$sqlrow->markid;
                     $this->db->set('status',1);
                     $this->db->where(array('markid'=>$markid,'cat'=>$cat));
                     $this->db->update('attendance_R2021');
                     $this->db->set('status',1);
                     $this->db->where(array('markid'=>$markid,'cat'=>$cat));
                     $this->db->update('attendance_R2018');
                     $this->db->set('status',1);
                     $this->db->where(array('markid'=>$markid,'sat'=>$cat));
                     $this->db->update('attendance_sat');
                     $this->db->set('status',1);
                     $this->db->where(array('markid'=>$markid,'cat'=>$cat));
                     $this->db->update('attendance_general');
                     $status=1;
               }
                  if($status==0){
                      return array('result'=>false,'msg'=>'Sorry! CAT '.$cat.' for '.$degree.' is not locked');
                 }else{
                     return array('result'=>true,'msg'=>'CAT '.$cat.' for '.$degree.' is locked successfully');
                   }
           }
          }

                 public function upload_sublink_data($program,$batch,$regulation,$section,$subject_code,$staffid,$sem,$subtype,$coordinator,$type,$cycle){

                   if($section==''){
                     $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'subcode'=>$subject_code,'staffid'=>$staffid,'sem'=>$sem,'subtype'=>$subtype,'coordinator'=>$coordinator,'type'=>$type,'cycle'=>$cycle);
                     $udata=array('staffid'=>$staffid,'sem'=>$sem,'subtype'=>$subtype,'coordinator'=>$coordinator,'type'=>$type,'in_date'=>date("Y-m-d h:i:sa"));
                     $where=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'subcode'=>$subject_code,'cycle'=>$cycle);
                   }else{
                     $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section,'subcode'=>$subject_code,'staffid'=>$staffid,'sem'=>$sem,'subtype'=>$subtype,'coordinator'=>$coordinator,'type'=>$type,'cycle'=>$cycle);
                     $udata=array('staffid'=>$staffid,'sem'=>$sem,'subtype'=>$subtype,'coordinator'=>$coordinator,'type'=>$type,'in_date'=>date("Y-m-d h:i:sa"));
                     $where=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section,'subcode'=>$subject_code,'cycle'=>$cycle);
                     }
                   $this->db->select("*");
                   $this->db->where($where);
                   $query=$this->db->get('sublink');
                //   if ($query->num_rows() >0) {
                    //    $this->db->set($udata);
                    //    $this->db->where($where);
                    //    $this->db->update('sublink');
                    //   return array('result'=>true,'status'=>2);
                  // } else {
                       $this->db->insert('sublink', $data);
                       return array('result'=>true,'status'=>1);
                  // }
                   }

                   public function custom_results_pdf($cycle,$degree,$batch,$regno,$sem,$result,$option){

                       if($result=='regular'){
                         $_SESSION['student_result']=TRUE;
                         $_SESSION['student_reval_result']=FALSE;
                       }else{
                         $_SESSION['student_result']=FALSE;
                         $_SESSION['student_reval_result']=TRUE;
                         }

                       $_SESSION['absentees_statement']=FALSE;
                       $_SESSION['daywise_abstract_statement']=FALSE;
                       $_SESSION['consolidated_absentees_statement']=FALSE;
                       $_SESSION['despatch_answer_packets']=FALSE;
                        $_SESSION['central_valuation']=FALSE;
                       define('FPDF_FONTPATH',APPPATH .'plugins/font/');
                       require(APPPATH .'plugins/fpdf.php');
                       require(APPPATH .'plugins/mc_table.php');
                       require(APPPATH .'plugins/rotate.php');
                       require(APPPATH .'plugins/pdf0.php');
                      if(strtolower(date("M", strtotime($cycle)))=='may') {
                        $month='April / May' ;$mon2='AprilMay';
                      }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
                        $month='November / December';$mon2='NovDec';
                      }
                      $year  = date("Y", strtotime($cycle));
                      $session  = $month.' '.$year;
                      $session2  = $month.' '.$year;
                      $session3=$mon2.' '.$year;
                      $sent=0;
                      foreach ($regno as $register_no) {
                        $student=$this->GM->get_student_info($register_no);
                        $section=$student['section'];
                        $program=$student['program'];
                        $name          =$student['name'];
                        $regulation    =$student['regulation'];
                                if($result=='regular'){
                                           if($section==NULL || $section=='' || $section=='all'){
                                               $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/regular';
                                           }else{
                                                $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/regular';
                                           }

                                            $this->db->select('a.subject_code,a.subject_name,b.semester,d.grade');
                                            $this->db->from('subject a');
                                            $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
                                            $this->db->join('mapping c','b.registration_id=c.registration_id');
                                            $this->db->join('marks d','c.dummyno=d.dummyno');
                                            $this->db->where(array('b.register_no'=>$register_no,'c.exam_registration_date'=>$cycle));
                                            $this->db->where_in('b.semester',$sem);
                                            $this->db->where_not_in('a.type',array('online course','online','vac'));
                                            $this->db->order_by('b.semester desc,b.subject_code asc');
                                            $query3=$this->db->get();
                                            //print_r($this->db->last_query());
                                            if($option=='regular'){
                                              $title='Provisional Results of '.$session2.' End Semester Examinations';
                                              }else{
                                                $title= 'Provisional Results of '.$session2.' End Semester Examinations (Revised)';
                                                }

                                    }else if($result=='revaluation'){
                                              if($section==NULL || $section=='' || $section=='all'){
                                                  $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/revaluation';
                                              }else{
                                                   $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/revaluation';
                                              }


                                                $this->db->select('a.subject_code,a.subject_name,b.semester,b.result as grade');
                                                $this->db->from('subject a');
                                                $this->db->join('revaluation_results b','a.subject_code=b.subject_code');
                                                $this->db->where(array('b.register_no'=>$register_no,'b.cycle'=>$cycle));
                                                $this->db->where_in('b.semester',$sem);
                                                $this->db->order_by('b.semester desc,b.subject_code asc');
                                                $query3=$this->db->get();
                                              //  print_r($this->db->last_query());
                                                if($option=='regular'){
                                                  $title='Provisional Revaluation Results of '.$session2.' End Semester Examinations';
                                                  }else{
                                                    $title= 'Provisional Revaluation Results of '.$session2.' End Semester Examinations (Revised)';
                                                    }
                                    }

                                   if($query3->num_rows() >0){
                                      ob_start();
                                     $pdf = new PDF('P', 'mm','A4');
                                     $pdf->SetMargins(6, 2, 6, 2);
                                     $pdf->AliasNbPages();
                                     $new_page=TRUE;
                                     $sno=1;
                                     foreach ($query3->result() as $row2) {
                                                 if($new_page) {
                                                 $new_page = false;
                                                 $pdf->AddPage();
                                               //  $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 12, 22, 17);
                                                 $pdf->SetY(6);
                                                 $pdf->SetFont('Times', 'B', 15);
                                                 $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                                                 $pdf->Ln(6);
                                                 $pdf->SetFont('Times', '', 12);
                                                 $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                                                 $pdf->Ln(10);
                                                 $pdf->SetFont('Times', 'B', 14);
                                                 $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                                                 $pdf->Ln(8);
                                                 $pdf->SetFont('Times', 'B', 13);
                                                 $pdf->Cell(0, 10, $title, 0, 0, 'C');
                                                 $pdf->Ln(15);
                                                 $pdf->SetX(30);
                                                 $pdf->SetFont('Times', '', 11);
                                                 $pdf->SetWidths(array(50,100));
                                                 $pdf->SetAligns(array('L','L'));
                                                 $pdf->Row(array('Degree & Branch',$student['dept']));
                                                 // $pdf->SetX(30);
                                                 // $pdf->SetFont('Times', '', 11);
                                                 // $pdf->SetWidths(array(50,100));
                                                 // $pdf->SetAligns(array('L','L'));
                                                 // $pdf->Row(array('Semester',$sem));
                                                 $pdf->SetX(30);
                                                 $pdf->SetFont('Times', '', 11);
                                                 $pdf->SetWidths(array(50,100));
                                                 $pdf->SetAligns(array('L','L'));
                                                 $pdf->Row(array('Register Number',$register_no));
                                                 $pdf->SetX(30);
                                                 $pdf->SetFont('Times', '', 11);
                                                 $pdf->SetWidths(array(50,100));
                                                 $pdf->SetAligns(array('L','L'));
                                                 $pdf->Row(array('Name',$student['name']));
                                                 $pdf->Ln(10);
                                                 $pdf->SetX(10);
                                                 $pdf->SetFont('Times', 'B', 11);
                                                 $pdf->SetWidths(array(12,20,25,110,23));
                                                 $pdf->SetAligns(array('C','C','C','C','C'));
                                                 $pdf->Row(array('S.No.','Semester','Subject Code','Subject Name','Grade'));
                                               }
                                          $subject_code  =$row2->subject_code;
                                          $subject_name  =$row2->subject_name;
                                          $semester      =$row2->semester;
                                          $grade         =$row2->grade;
                                          if($regulation >=2021){
                                            if($grade=='RA'){
                                              $grade='U';
                                            }
                                          }
                                              $pdf->SetX(10);
                                              $pdf->SetFont('Times', '', 11);
                                             $pdf->SetWidths(array(12,20,25,110,23));
                                              $pdf->SetAligns(array('C','C','C','L','C'));
                                              $pdf->Row(array($sno++, $semester,$subject_code,$subject_name,$grade));

                                          if($pdf->GetY() >225){
                                            $new_page=TRUE;
                                          }
                                     }
                                                  ob_end_clean();
                                                   if (!is_dir($path)) {
                                                     mkdir($path, 0777, TRUE);
                                                    }
                                                   $filename=$path.'/'.$register_no.'.pdf';
                                                    $pdf->Output($filename,'F');
                                                    if (ob_get_contents()) ob_end_clean();

                                                    if(file_exists($filename)){
                                                    $sent++;
                                                   }
                                    }


                             }
                             return array('result'=>true,'msg'=>$sent.' Results Generated!');

                     }
public function custom_results_send($cycle,$degree,$batch,$regno,$sem,$result){

    if($degree=='UG'){

    $this->db->select('max(year_of_joining) as batch');
    $this->db->where_in('program',array(1001,1002,1003,3001,3002,3003,5001,5002));
    $mbatch=$this->db->get('student');
    $maxbatch=$mbatch->row()->batch;
    if($maxbatch==$batch){
        $sendmail='coeresults1@ssn.edu.in';
    }else if($maxbatch-1==$batch){
        $sendmail='coeresults2@ssn.edu.in';
    }else if($maxbatch-2==$batch){
        $sendmail='coeresults3@ssn.edu.in';
    }else {
        $sendmail='coeresults4@ssn.edu.in';
    }
    }else{
    $sendmail='coeresults5@ssn.edu.in';
   }

   if(strtolower(date("M", strtotime($cycle)))=='may') {
     $month='April / May' ;$mon2='AprilMay';
   }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
     $month='November / December';$mon2='NovDec';
   }
   $year  = date("Y", strtotime($cycle));
   $session  = $month.' '.$year;
   $session3=$mon2.' '.$year;
   $sent=0;

      $config = array(
         'protocol' => 'smtp',
         'smtp_host' => 'ssl://smtp.googlemail.com',
         'smtp_port' => 465,
         'smtp_user' => $sendmail,
         'smtp_pass' => 'guru@rayar',
         'mailtype'  => 'html',
         'charset'   => 'iso-8859-1'
     );
       $this->email->initialize($config);
       $i=1;


 foreach ($regno as $register_no) {
        $message=$msgbody=$sbody=$pbody=$smail=$pmail='';
        $student       =$this->GM->get_student_info($register_no);
        $section       =$student['section'];
        $program       =$student['program'];
        $name          =$student['name'];
        $regulation    =$student['regulation'];
        $gender        =$student['gender'];
   if($result=='regular'){
        if(strtolower($gender)=='male'){
                $pbody='<p>Your Son <b>'.$name.'</b> '.$session.' End Semester Examination Result is attached here'.'</p>';
          }else if(strtolower($gender)=='female'){
              $pbody='<p>Your Daughter <b>'.$name.'</b> '.$session.' End Semester Examination Result is attached here'.'</p>';
          }
                   $sbody='<p>Dear <b>'.$name.'</b>,</p>
                   <p>Your '.$session.' End Semester Examination Result is attached here'.'</p>';
                   $sub=$session.' End Semester Examination';
     }else if($result=='revaluation'){
         if(strtolower($gender)=='male'){
               $pbody='<p>Your Son <b>'.$name.'</b> '.$session.' Revaluation Result is attached here'.'</p>';
         }else if(strtolower($gender)=='female'){
                $pbody='<p>Your Daughter <b>'.$name.'</b> '.$session.' Revaluation Result is attached here'.'</p>';
         }
                $sbody='<p>Dear <b>'.$name.'</b>,</p>
                   <p>Your '.$session.' Revaluation Result is attached here'.'</p>';
                   $sub=$session.' Revaluation Results';
 }
          $email         =$student['email'];
          $pemail        =$student['pemail'];
        //  $email='kovalank@ssn.edu.in';
          //$pemail='kovalankbtech@gmail.com';
          if($result=='regular'){
                     if($section==NULL || $section=='' || $section=='all'){
                         $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/regular/';
                     }else{
                          $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/regular/';
                     }


              }else if($result=='revaluation'){
                        if($section==NULL || $section=='' || $section=='all'){
                            $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/revaluation/';
                        }else{
                             $path='C:/SSN/results/'.$session3.'/'.$program.'/'.$batch.'/'.$section.'/revaluation/';
                        }
              }

                           $filename=$path.$register_no.'.pdf';
                            if(file_exists($filename)){
                                    $message='<html>
                                             <head>
                                             <title>'. $sub.'</title>
                                             </head>
                                             <body>';

                                             $msgbody='<p>With Regards</p>
                                             <p>COE</p>
                                             </body>
                                             </html>';
                                             $smail=$message.$sbody.$msgbody;
                                             $pmail=$message.$pbody.$msgbody;
                        $subject=$sub;
                        $this->email->set_newline("\r\n");
                        $this->email->from('coeresults1@ssn.edu.in', 'COE'); // change it to yours
                        $this->email->to($email);// change it to yours
                        $this->email->subject($subject);
                        $this->email->set_mailtype('html');
                        $this->email->attach($filename);
                        $this->email->message($smail);

                        if($this->email->send()) {
                          $sent++;
                         }
                     if($pemail !='' && $pemail !=NULL){
                        $subject=$sub;
                        $this->email->set_newline("\r\n");
                        $this->email->from('coeresults1@ssn.edu.in', 'COE'); // change it to yours
                        $this->email->to($pemail);// change it to yours
                        $this->email->subject($subject);
                        $this->email->set_mailtype('html');
                        $this->email->attach($filename);
                        $this->email->message($pmail);
                         $this->email->send();
                      }
                         $this->email->clear(TRUE);

                }

           }

        if($sent>0){
          return array('result'=>true,'msg'=>$sent.' Students results has sent successfully!');
        }else{
          return array('result'=>false,'msg'=>'Sorry!.No Result Found');
        }

  }
  public function get_invigilator_claim($cycle,$start,$end){
    $table='';
    //var_dump($subcode);
    $sno=1;
    $table = '<table>
      <thead>
        <tr>
          <td  class="cell-29">S.No</td>
		  <td  class="cell-29">Exam Date</td>
		  <td  class="cell-29">Staff Name</td>
		  <td  class="cell-29">Name of Duty</td>
		   <td  class="cell-29">Session</td>
         <td  class="cell-29">Staffid</td>
         <td  class="cell-29">Claim Amount</td>
        </tr>
        </thead>';
    $table .= '<tbody>';
    $this->db->select('a.staffid,a.staffname,b.exam_date,b.session,b.duty');
    $this->db->from('staff a');
    $this->db->join('invigilator_details b','a.staffid=b.staff_id');
    $this->db->where('b.exam_date >=', $start);
    $this->db->where('b.exam_date <=', $end);
    $this->db->where('b.cycle',$cycle);
    $this->db->order_by('b.exam_date asc, b.session desc ,b.duty asc');
    $query=$this->db->get();
    //print_r($this->db->last_query());
    if($query->num_rows() > 0){
        foreach ($query->result() as $row) {
          $role=$amount='';
           if($row->duty==1) {
             $role='Cheif Superintendent';$amount=250;
             }
           else if($row->duty==2) {
             $role='College Representative';$amount=250;
             }
            else if($row->duty==3) {
              $role='Squad';$amount=150;
              }
            else if($row->duty==4) {
              $role='Hall Superintendent';$amount=150;
              }
            else if($row->duty==5){
              $role='CoE Office Duty';$amount=150;
              }else if($row->duty==6){
                $role='CoE Office Duty & Squad';$amount=300;
                }
            $table.='<tr>';
            $table.='<td>'.$sno++.'</td>';
			$table.='<td style="text-align:center">'.date("d-m-Y", strtotime($row->exam_date)).'</td>';
			 $table.='<td style="text-align:left">'.$row->staffname.'</td>';
			 $table.='<td style="text-align:left">'.$role.'</td>';
			  $table.='<td style="text-align:center">'.$row->session.'</td>';
            $table.='<td style="text-align:center">'.$row->staffid.'</td>';
            $table.='<td style="text-align:center">'.$amount.'</td>';
            $table.='</tr>';

        }
        $start=date("d-m-Y", strtotime($start));
        $end=date("d-m-Y", strtotime($end));
        $table.='<br><tfoot>
         <tr>
          <td colspan="5" style="border-collapse:collapse"></td>
         <td colspan="2" style="border-collapse:collapse">
         <button type="button" class="btn btn-success btn-block float-right" data-start='.$start.' data-end='.$end.'  id="exportreport">Download</button>

         </td>
               </tr>
        </tfoot>';
         $table .= '</tbody></table>';
         return array('result'=>true,'msg'=>'Data Found','tab'=>$table);
      }else{
        return array('result'=>false,'msg'=>'No data Found');
        }

    }
    public function get_student_course_registration($regno,$sem){
      //var_dump($subcode);
      $sno=1;
      $table = '<table>
        <thead>
          <tr>
            <td  class="cell-29">S.No</td>
           <td  class="cell-29">Subject Code</td>
           <td  class="cell-29">Subject Name</td>
           <td  class="cell-29">Action</td>
          </tr>
          </thead>';
      $table .= '<tbody>';
      $this->db->select('a.subject_code,a.subject_name');
      $this->db->from('subject a');
      $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
      $this->db->where(array('b.register_no'=>$regno,'b.semester'=>$sem));
      $query=$this->db->get();
      if($query->num_rows() >0){
        foreach ($query->result() as $row) {

        $table .='<tr>';
          $table .='<td style="text-align:center">'.$sno.'</td>';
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
      public function delete_course_registration($regno,$subcode,$sem){

        $student=$this->GM->get_student_info($regno);
        $this->db->select('count(b.registration_id) as reg');
        $this->db->from('student_course_registration a');
        $this->db->join('mapping b', 'a.registration_id=b.registration_id');
        $this->db->where(array('a.subject_code'=>$subcode,'a.register_no'=>$regno));
        $query7=$this->db->get();
        if($query7->num_rows() >0){
          $regcount=$query7->row()->reg;
          }
        if($regcount==1){
          if($student['section']=='' || $student['section']==NULL){
            $this->db->select('distinct(b.register_no)');
            $this->db->from('student a');
            $this->db->join('student_course_registration b','a.register_no=b.register_no');
            $this->db->join('mapping c','b.registration_id=c.registration_id');
            $this->db->where(array('a.program'=>$student['program'],'a.year_of_joining'=>$student['year_of_joining'],'b.subject_code'=>$subcode,'c.exam_registration_date'=>$this->session->userdata('cycle')));
            $query8=$this->db->get();
            if($query8->num_rows() > 1){
              }else{
                $this->db->where(array('program'=>$student['program'],'batch'=>$student['year_of_joining'],'subcode'=>$subcode,'cycle'=>$this->session->userdata('cycle')));
                $this->db->delete('sublink');
                }
          }else{
            $this->db->select('distinct(b.register_no)');
            $this->db->from('student a');
            $this->db->join('student_course_registration b','a.register_no=b.register_no');
            $this->db->join('mapping c','b.registration_id=c.registration_id');
            $this->db->where(array('a.program'=>$student['program'],'a.year_of_joining'=>$student['year_of_joining'],'a.section'=>$student['section'],'b.subject_code'=>$subcode,'c.exam_registration_date'=>$this->session->userdata('cycle')));
            $query8=$this->db->get();
            if($query8->num_rows() > 1){
              }else{
                $this->db->where(array('program'=>$student['program'],'batch'=>$student['year_of_joining'],'section'=>$student['section'],'subcode'=>$subcode,'cycle'=>$this->session->userdata('cycle')));
                $this->db->delete('sublink');
                }
          }

        }else if($regcount >1){
          $this->db->select('distinct(b.register_no)');
          $this->db->from('student a');
          $this->db->join('student_course_registration b','a.register_no=b.register_no');
          $this->db->join('mapping c','b.registration_id=c.registration_id');
          $this->db->where(array('a.program'=>$student['program'],'a.year_of_joining'=>$student['year_of_joining'],'b.subject_code'=>$subcode,'c.exam_registration_date'=>$this->session->userdata('cycle')));
          $query8=$this->db->get();
          if($query8->num_rows() > 1){

            }else{
              $this->db->where(array('program'=>$student['program'],'batch'=>$student['year_of_joining'],'subcode'=>$subcode,'cycle'=>$this->session->userdata('cycle')));
              $this->db->delete('sublink');
              }
         }
         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('internal_marks_lab');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('esemlab_marks');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('esem_arrearlab_marks');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('internal_marks_general');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('sat_marks');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('internal_marks_r2021');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('internal_marks_eg');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('assignment_marks');

         $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
         $this->db->delete('endsem_tcpc_lab_marks');


        $this->db->where(array('subject_code'=>$subcode,'register_no'=>$regno));
        $this->db->delete('final_internal_marks');
        $this->db->select('registration_id');
        $this->db->where(array('register_no'=>$regno,'subject_code'=>$subcode,'semester'=>$sem));
        $sql=$this->db->get('student_course_registration');
        if($sql->num_rows() >0){
          $regid=$sql->row()->registration_id;
          $this->db->where('registration_id',$regid);
          $this->db->delete('mapping');
            $this->db->where('registration_id',$regid);
          $this->db->delete('mapping_r2021');

            $this->db->where('registration_id',$regid);
          $this->db->delete('student_course_registration');
            $this->db->where('registration_id',$regid);
          $this->db->delete('student_course_registration_r2021');
           return array('result'=>true,'msg'=>'Course Registration Deleted!');


          }else{
             return array('result'=>false,'msg'=>'Course Registration Not Deleted!');
            }
        }
        public function del_marks_entry($staffid,$subject_code,$cycle,$markid,$subtype,$regulation,$option){

           if(strtolower($subtype)=='lab' || strtolower($subtype)=='project')
          {
            if($option=='ilab'){
              $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
              $this->db->delete('attendance_lab');

              $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
              $this->db->delete('internal_marks_lab');
              }else if($option=='elab'){
                $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                $this->db->delete('esemlab_status');

                $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                $this->db->delete('esemlab_marks');

                $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                $this->db->delete('esem_arrearlab_marks');
                }

          }else if(strtolower($subtype)=='tcpc' || strtolower($subtype)=='lit1' || strtolower($subtype)=='lit2' || strtolower($subtype)=='lit3' || strtolower($subtype)=='lit4' || strtolower($subtype)=='lit5' || strtolower($subtype)=='lit6' || strtolower($subtype)=='lit7' || strtolower($subtype)=='lit8' || strtolower($subtype)=='lit9' || strtolower($subtype)=='lit10'){
              if($option=='CAT1'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_general');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_general');
              }else if($option=='CAT2'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_general');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_general');
                }else if($option=='CAT3'){
                  $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                  $this->db->delete('attendance_general');

                  $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                  $this->db->delete('internal_marks_general');
                  }else if($option=='SAT'){
                    $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_sat');


                    $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('sat_marks');

                    }else if($option=='ASS1'){
                      $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('assignment_status');


                      $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('assignment_marks');
                      }else if($option=='mtcpc'){
                         if($regulation==2018){
                           $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                           $this->db->delete('attendance_general');

                           $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                           $this->db->delete('internal_marks_general');
                           }else{
                             $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                             $this->db->delete('attendance_general');

                             $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                             $this->db->delete('internal_marks_general');
                             }
                        }else if($option=='etcpc'){
                          $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                          $this->db->delete('endsem_tcpc_lab_status');

                          $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                          $this->db->delete('endsem_tcpc_lab_marks');


                          $this->db->where(array('staffid'=>$staffid,'markid'=>$markid,'cycle'=>$cycle));
                          $this->db->delete('esem_arrearlab_marks');
                          }

          }else{

            if($subject_code=='UGE1177' || $subject_code=='UGE2177' || $subject_code=='UGE3176'){

              if($option=='CAT1'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_eg');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_eg');
              }else if($option=='CAT2'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_eg');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_eg');
                }else if($option=='CAT3'){
                  $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                  $this->db->delete('attendance_eg');

                  $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                  $this->db->delete('internal_marks_eg');
                  }else if($option=='SAT'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_eg');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_eg');
                    }else if($option=='ASS1'){
                      $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('assignment_status');


                      $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('assignment_marks');
                      }else if($option=='ASS1'){
                        $this->db->where(array('staffid'=>$staffid,'assignment'=>2,'markid'=>$markid,'cycle'=>$cycle));
                        $this->db->delete('assignment_status');


                        $this->db->where(array('staffid'=>$staffid,'assignment'=>2,'markid'=>$markid,'cycle'=>$cycle));
                        $this->db->delete('assignment_marks');
                        }

              }else{
                   if($regulation==2018){

              if($option=='CAT1'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_r2018');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_r2018');
              }else if($option=='CAT2'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_r2018');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_r2018');
                }else if($option=='CAT3'){
                  $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                  $this->db->delete('attendance_r2018');

                  $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                  $this->db->delete('internal_marks_r2018');
                  }else if($option=='SAT'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_r2018');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_r2018');
                    }else if($option=='ASS1'){
                      $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('assignment_status');


                      $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('assignment_marks');
                      }else if($option=='ASS1'){
                        $this->db->where(array('staffid'=>$staffid,'assignment'=>2,'markid'=>$markid,'cycle'=>$cycle));
                        $this->db->delete('assignment_status');


                        $this->db->where(array('staffid'=>$staffid,'assignment'=>2,'markid'=>$markid,'cycle'=>$cycle));
                        $this->db->delete('assignment_marks');
                        }
              }else if($regulation>=2021){

                if($option=='CAT1'){
                      $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('attendance_r2021');

                      $this->db->where(array('staffid'=>$staffid,'cat'=>1,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('internal_marks_r2021');
                }else if($option=='CAT2'){
                      $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('attendance_r2021');

                      $this->db->where(array('staffid'=>$staffid,'cat'=>2,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('internal_marks_r2021');
                  }else if($option=='CAT3'){
                    $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('attendance_r2021');

                    $this->db->where(array('staffid'=>$staffid,'cat'=>3,'markid'=>$markid,'cycle'=>$cycle));
                    $this->db->delete('internal_marks_r2021');
                    }else if($option=='SAT'){
                      $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('attendance_r2021');

                      $this->db->where(array('staffid'=>$staffid,'cat'=>4,'markid'=>$markid,'cycle'=>$cycle));
                      $this->db->delete('internal_marks_r2021');
                      }else if($option=='ASS1'){
                        $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                        $this->db->delete('assignment_status');


                        $this->db->where(array('staffid'=>$staffid,'assignment'=>1,'markid'=>$markid,'cycle'=>$cycle));
                        $this->db->delete('assignment_marks');
                        }else if($option=='ASS1'){
                          $this->db->where(array('staffid'=>$staffid,'assignment'=>2,'markid'=>$markid,'cycle'=>$cycle));
                          $this->db->delete('assignment_status');


                          $this->db->where(array('staffid'=>$staffid,'assignment'=>2,'markid'=>$markid,'cycle'=>$cycle));
                          $this->db->delete('assignment_marks');
                          }
                       }

            }
            }
              return array('result'=>true,'msg'=>'Marks entry deleted for the subject code :'.$subject_code);
          }
          public function get_faculties_details($key){
            $this->db->select('*');
             $this->db->where('staffname LIKE'.'"%'.$key.'%"');
			 $this->db->where('resigned', 1);
             $this->db->order_by('staffname');
             $query=$this->db->get('staff');
             if($query->num_rows()==0){
               $this->db->select('*');
                $this->db->where('staffid LIKE'.'"%'.$key.'%"');
				$this->db->where('resigned', 1);
                $this->db->order_by('staffid');
                $query=$this->db->get('staff');
               }
//print_r($this->db->last_query());
            $table=array();
            $i=0;
            $sno=1;
          //  echo 'row: '.$query->num_rows().'</br>';
            //var_dump($query->result());
            if($query->num_rows() >0){
               foreach ($query->result() as $row) {
                 $j=0;
                 $table[$i][$j++] =$sno++;
                 $table[$i][$j++] =$row->staffid;
                 $table[$i][$j++] =$row->staffname;
				    $table[$i][$j++] =$row->desg;
                 $table[$i][$j++] =$row->dept;
                 //$table[$i][$j++] =$row->desg;
				 $table[$i][$j++] =$row->category;
                 $table[$i++][$j] =$row->email;
               }
               return array('result'=>true,'msg'=>$table);
              } else {
               return array('result'=>false,'msg'=>$table);
           }
          }

          public function consolidated_subject_list_old($cycle){
            $session=date('F Y', strtotime($cycle));
            $table = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive"  cellspacing="0" cellpadding="16" border="1" width="100%" id="slist">';
            $table .= '<tbody>';
            $table .='<tr><td colspan="14">CONSOLIDATED LIST --  DATE-WISE -'.$session.'</td></tr>';

            $this->db->select('distinct(a.subject_code)');
            $this->db->from('subject a');
            $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
            $this->db->join('mapping c','b.registration_id=c.registration_id');
            ///$this->db->join('student d','b.register_no=d.register_no');
          //  $this->db->join('program e','e.program_id=d.program');
          //   $this->db->where('b.register_no LIKE'.'"312221%"');
            $this->db->where(array('c.exam_registration_date'=>$cycle));
            $this->db->where_not_in('a.type',array('online course','online','vac','lab','project','ncc'));
        //    $this->db->order_by('e.degree desc,d.program asc,b.semester desc,b.subject_code asc');
            $query=$this->db->get();

            //print_r($this->db->last_query());
            $tarray=$sort =array();
            if($query->num_rows() >0){
                  foreach ($query->result() as $row) {
                    $subject_code=$row->subject_code;
                    $subject=$this->GM->get_subject_info($subject_code);
                    if($subject['subcat'] !='tcpl50'){
                      $this->db->select('*');
                      $this->db->where(array('subject_code'=>$subject_code,'cycle'=>$cycle));
                      $sql=$this->db->get('exam_timetable');
                      $sdate='-';
                      if($sql->num_rows() ==1){
                        $srow=$sql->row();
                        $date=$srow->exam_date;
                        $session=$srow->session;
                      //  if($date !=NULL && $date!=''){

                          //}
                        $tmp = array("date"=>$srow->exam_date, "session"=>$srow->session,'subject_code'=>$subject_code);
                         $tarray[]=$tmp;
                      }

                    }
                  }
            //   var_dump($tarray);
                   if(count($tarray) >0){
                    foreach($tarray as $k=>$v) {
                        $sort['date'][$k] = $v['date'];
                        $sort['session'][$k] = $v['session'];
                        $sort['subject_code'][$k] = $v['subject_code'];
                    }
                  array_multisort($sort['date'], SORT_ASC, $sort['session'], SORT_DESC, $sort['subject_code'], SORT_DESC,$tarray);

                   foreach ($tarray as $key =>$row2) {
                     if($row2['date'] !=NULL && $row2['date'] !=''){
                       $table .='<tr>
                         <td style="text-align:left !important">Exam Date:</td>
                         <td style="text-align:center !important">'.date('d-m-Y',strtotime($row2['date'])).'</td>
                         <td style="text-align:center !important" colspan=10"></td>
                         <td style="text-align:left !important">Session:</td>
                         <td style="text-align:center !important">'.$row2['session'].'</td>
                         </tr>';
                         $table .='<tr>
                         <td style="text-align:center !important"  class="cell-29">Degree</td>
                         <td style="text-align:center !important" class="cell-29">Sem</td>
                         <td style="text-align:center !important" class="cell-29">Date</td>
                         <td style="text-align:center !important"  class="cell-29">Session</td>
                         <td style="text-align:center !important" class="cell-29">Type</td>
                         <td style="text-align:center !important"  class="cell-29">Branch</td>
                          <td style="text-align:center !important"  class="cell-29">Regulation</td>
                         <td style="text-align:center !important" class="cell-29">Subject Code</td>
                         <td style="text-align:center !important" class="cell-29">Subject Name</td>
                         <td style="text-align:center !important"  class="cell-29">Regular</td>
                         <td style="text-align:center !important" class="cell-29">Arrear</td>
                         <td style="text-align:center !important" class="cell-29">Total</td>
                         <td style="text-align:center !important" class="cell-29">Overall Total</td>
                           <td style="text-align:center !important" class="cell-29">No.of.Invigilator</td>
                         </tr>';

                               $tab2='';
                               $overall_count=$rowspan=$print= $nows=0;
                              $this->db->select('distinct(b.subject_code) as sub,b.registration_date');
                              $this->db->from('student a');
                              $this->db->join('student_course_registration b','a.register_no=b.register_no');
                              $this->db->join('exam_timetable c','c.subject_code=b.subject_code');
                              $this->db->join('program d','d.program_id=a.program');
                              $this->db->where(array('a.status'=>'active','c.exam_date'=>$row2['date'],'c.session'=>$row2['session']));
                              $this->db->order_by('c.session desc,b.registration_date desc,d.degree asc,a.program asc,b.semester asc,b.subject_code asc');
                              $query7=$this->db->get();
                              //$this->db->select('distinct(subject_code) as sub');
                              //$this->db->where(array('exam_date'=>$row2['date'],'session'=>$row2['session']));
                              //$query7=$this->db->get('exam_timetable');
                              if($query7->num_rows() >0){
                                    foreach ($query7->result() as $row7) {
                                         $subject=$this->GM->get_subject_info($row7->sub);
                                         if($subject){
                                          if($subject['subtype'] !='project' && $subject['subtype'] !='lab' && $subject['subtype'] !='online course' && $subject['subtype'] !='vac'&& $subject['subtype'] !='ncc'  && $subject['subtype'] !='online'){
                                                if($subject['subcat'] !='tcpl50'){
                                                   if($row2['date'] !=NULL && $row2['date'] !=''){
                                                       $this->db->select('distinct(a.program)');
                                                       $this->db->from('student a');
                                                       $this->db->join('student_course_registration b','a.register_no=b.register_no');
                                                       $this->db->join('mapping c','b.registration_id=c.registration_id');
                                                       $this->db->where(array('b.subject_code'=>$row7->sub,'c.exam_registration_date'=>$cycle));
                                                       $query3=$this->db->get();
                                                       if($query3->num_rows() >0){

                                                         foreach ($query3->result() as $row3) {

                                                           $total_count=$regular_count=$arrear_count=0;
                                                                $program=$row3->program;
                                                                  $branch=$this->GM->get_branch_info($program);
                                                                 $this->db->select('distinct(a.register_no)');
                                                                 $this->db->from('student a');
                                                                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                 $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                 $this->db->where(array('a.program'=>$program,'a.status'=>'active','b.registration_date <'=>$cycle,'b.subject_code'=>$row7->sub,'c.exam_registration_date'=>$cycle));
                                                                 $query4 = $this->db->get();
                                                                 $arrear_count=$query4->num_rows();

                                                                 $this->db->select('distinct(a.register_no)');
                                                                 $this->db->from('student a');
                                                                 $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                 $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                 $this->db->where(array('a.program'=>$program,'a.status'=>'active','b.registration_date'=>$cycle,'b.subject_code'=>$row7->sub,'c.exam_registration_date'=>$cycle));
                                                                 $query5 = $this->db->get();

                                                                 $regular_count=$query5->num_rows();
                                                                 $total_count=$regular_count+$arrear_count;
                                                                  $overall_count= $overall_count+ $total_count;
                                                                  if($regular_count ==0){
                                                                    $type='Arrear';
                                                                    $this->db->select('min(b.semester) as sem');
                                                                    $this->db->from('student a');
                                                                    $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                    $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                    $this->db->where(array('a.program'=>$program,'a.status'=>'active','a.admission_mode'=>'regular','b.subject_code'=>$row7->sub,'c.exam_registration_date'=>$cycle));
                                                                    $query6 = $this->db->get();
                                                                    $sem=$query6->row()->sem;
                                                                    }else{
                                                                      $type='Regular';
                                                                      $this->db->select('min(b.semester) as sem');
                                                                      $this->db->from('student a');
                                                                      $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                      $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                      $this->db->where(array('a.program'=>$program,'a.status'=>'active','a.admission_mode'=>'regular','b.registration_date'=>$cycle,'b.subject_code'=>$row7->sub,'c.exam_registration_date'=>$cycle));
                                                                      $query6 = $this->db->get();
                                                                      $sem=$query6->row()->sem;
                                                                      }

                                                                          if($print==0){
                                                                            $table .='<tr>
                                                                            <td style="text-align:center !important">'.$branch['degree'].'</td>
                                                                            <td style="text-align:center !important">'.$sem.'</td>
                                                                            <td style="text-align:center !important">'.date('d-m-Y',strtotime($row2['date'])).'</td>
                                                                            <td style="text-align:center !important">'.$row2['session'].'</td>
                                                                            <td style="text-align:center !important">'.$type.'</td>
                                                                            <td style="text-align:center !important">'.$branch['abbr'].'</td>
                                                                            <td style="text-align:center   !important">'.$subject['regulation'].'</td>
                                                                            <td style="text-align:center !important">'.$row7->sub.'</td>
                                                                            <td style="text-align:left   !important">'.$subject['subname'].'</td>
                                                                            <td style="text-align:center !important">'.$regular_count.'</td>
                                                                            <td style="text-align:center !important">'.$arrear_count.'</td>
                                                                            <td style="text-align:center !important">'.$total_count.'</td>';
                                                                            $print=1;
                                                                            }else{
                                                                              $tab2 .='<tr>
                                                                                <td style="text-align:center !important">'.$branch['degree'].'</td>
                                                                                <td style="text-align:center !important">'.$sem.'</td>
                                                                                <td style="text-align:center !important">'.date('d-m-Y',strtotime($row2['date'])).'</td>
                                                                                <td style="text-align:center !important">'.$row2['session'].'</td>
                                                                                <td style="text-align:center !important">'.$type.'</td>
                                                                                <td style="text-align:center !important">'.$branch['abbr'].'</td>
                                                                                <td style="text-align:center   !important">'.$subject['regulation'].'</td>
                                                                                <td style="text-align:center !important">'.$row7->sub.'</td>
                                                                                <td style="text-align:left   !important">'.$subject['subname'].'</td>
                                                                                <td style="text-align:center !important">'.$regular_count.'</td>
                                                                                <td style="text-align:center !important">'.$arrear_count.'</td>
                                                                                <td style="text-align:center !important">'.$total_count.'</td>
                                                                                </tr>';
                                                                              }

                                                                            $rowspan=$rowspan+1;

                                                               }

                                                   }
                                             }
                                           }

                                     }
                                 }
                            }

                                $table .='<td rowspan='.$rowspan.' style="text-align:center !important">'.$overall_count.'</td>
                                 <td rowspan='.$rowspan.' style="text-align:center !important">'.ceil($overall_count/25).'</td>
                                 </tr>';
                                   $table .=$tab2;

                       }

}
                          }
                          $table .='<tr><td colspan=12></td><td colspan=2> <button type="button" class="btn btn-success btn-block" data-session="'.$session.'" id="exportreport">Export To Excel</button></td></tr>';
                      $table .= '<tbody></table>';

                      return array('result'=>true,'msg'=>$table);
                     }else{
                         return array('result'=>false,'msg'=>'');
                       }
              }

            }

            public function consolidated_subject_list($cycle){
              $session=date('F Y', strtotime($cycle));
              $table = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive"  cellspacing="0" cellpadding="16" border="1" width="100%" id="slist">';
              $table .= '<tbody>';
              $table .='<tr><td colspan="15">CONSOLIDATED LIST --  DATE-WISE -'.$session.'</td></tr>';


              $this->db->select('distinct(exam_date),session');
              $this->db->where(array('cycle'=>$cycle));
              $this->db->where('exam_date is NOT NULL');
              $this->db->order_by('exam_date asc,session desc');
              $query=$this->db->get('exam_timetable');
              if($query->num_rows() >0){
                     foreach ($query->result() as $row) {
                         $table .='<tr>
                           <td style="text-align:left !important">Exam Date:</td>
                           <td style="text-align:center !important">'.date('d-m-Y',strtotime($row->exam_date)).'</td>
                           <td style="text-align:center !important" colspan=11"></td>
                           <td style="text-align:left !important">Session:</td>
                           <td style="text-align:center !important">'.$row->session.'</td>
                           </tr>';
                           $table .='<tr>
                           <td style="text-align:center !important"  class="cell-29">Degree</td>
                           <td style="text-align:center !important" class="cell-29">Sem</td>
                           <td style="text-align:center !important" class="cell-29">Date</td>
                           <td style="text-align:center !important"  class="cell-29">Session</td>
                           <td style="text-align:center !important" class="cell-29">Type</td>
                           <td style="text-align:center !important"  class="cell-29">Branch</td>
                            <td style="text-align:center !important"  class="cell-29">Regulation</td>
                           <td style="text-align:center !important" class="cell-29">Subject Code</td>
                           <td style="text-align:center !important" class="cell-29">Subject Name</td>
                           <td style="text-align:center !important"  class="cell-29">Regular</td>
                           <td style="text-align:center !important" class="cell-29">Arrear</td>
                            <td width="15%" style="text-align:center !important" class="cell-29">Extra Time</td>
                           <td style="text-align:center !important" class="cell-29">Total</td>
                           <td style="text-align:center !important" class="cell-29">Overall Total</td>
                             <td style="text-align:center !important" class="cell-29">No.of. Invigilator</td>

                           </tr>';

                                 $tab2='';
                                 $kid='d'.$row->exam_date.$row->session;
                                $ktable = '<table style="color:black" class="table table-condesned table-bordered dt-responsive table-responsive ttab"  cellspacing="0" cellpadding="16" border="1" width="100%" id="'.$kid.'">';
                                $ktable .= '<tbody>';
                                $ktable .='<tr>
                                          <td style="text-align:center !important">S.No.</td>
                                          <td style="text-align:center !important">Register No.</td>
                                           <td style="text-align:center !important">Name</td>
                                          <td style="text-align:center !important" >Subject Code</td>
                                           <td style="text-align:center !important" >Semester</td>
                                            <td style="text-align:center !important" >Regulation</td>
                                             <td style="text-align:center !important" >Exam Date</td>
                                              <td style="text-align:center !important" >Session</td>
                                          <td style="text-align:center !important">Arrear/Regular</td></tr>';


                                 $overall_count=$rowspan=$print= $nows=0;
                                 $oc=0;
                                 $ksno=1;
                                $this->db->select('distinct(b.subject_code) as sub');
                                $this->db->from('student a');
                                $this->db->join('student_course_registration b','a.register_no=b.register_no');
                                $this->db->join('exam_timetable c','c.subject_code=b.subject_code');
                                $this->db->join('program d','d.program_id=a.program');
                                $this->db->where(array('a.status'=>'active','c.exam_date'=>$row->exam_date,'c.session'=>$row->session,'c.cycle'=>$cycle));
                                $this->db->order_by('b.registration_date desc,d.degree asc,a.program asc,b.semester asc,b.subject_code asc');
                                $query9=$this->db->get();


                                //$this->db->select('distinct(subject_code) as sub');
                                //$this->db->where(array('exam_date'=>$row2['date'],'session'=>$row2['session']));
                                //$query7=$this->db->get('exam_timetable');


                                if($query9->num_rows() >0){
                                      foreach ($query9->result() as $row9) {
                                           $subject=$this->GM->get_subject_info($row9->sub);
                                           if($subject){
                                            if($subject['subtype'] !='project' && $subject['subtype'] !='lab' && $subject['subtype'] !='online course' && $subject['subtype'] !='vac'&& $subject['subtype'] !='ncc'  && $subject['subtype'] !='online'){
                                                  if($subject['subcat'] !='tcpl50'){
                                                         $this->db->select('distinct(a.program)');
                                                         $this->db->from('student a');
                                                         $this->db->join('student_course_registration b','a.register_no=b.register_no');
                                                         $this->db->join('mapping c','b.registration_id=c.registration_id');
                                                         $this->db->where(array('b.subject_code'=>$row9->sub,'c.exam_registration_date'=>$cycle));
                                                         $query3=$this->db->get();
                                                         if($query3->num_rows() >0){

                                                           foreach ($query3->result() as $row3) {

                                                             $total_count=$regular_count=$arrear_count=0;

                                                                  $program=$row3->program;
                                                                   $branch=$this->GM->get_branch_info($program);
                                                                               $this->db->select('distinct(b.semester)');
                                                                               $this->db->from('student a');
                                                                               $this->db->join('student_course_registration b','a.register_no=b.register_no');
                                                                               $this->db->join('mapping c','b.registration_id=c.registration_id');
                                                                               $this->db->where(array('a.program'=>$program,'b.subject_code'=>$row9->sub,'c.exam_registration_date'=>$cycle));
                                                                               $query8 = $this->db->get();
                                                                              if($query8->num_rows() > 0){

                                                                                foreach ($query8->result() as $row8) {
                                                                                    $sem=$row8->semester;


                                                                                      $this->db->select('distinct(a.register_no)');
                                                                                      $this->db->from('student a');
                                                                                      $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                                      $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                                      $this->db->where(array('a.program'=>$program,'a.status'=>'active','b.semester'=>$sem,'b.registration_date <'=>$cycle,'b.subject_code'=>$row9->sub,'c.exam_registration_date'=>$cycle));
                                                                                      $query4 = $this->db->get();
                                                                                      $arrear_count=$query4->num_rows();

                                                                                      $this->db->select('distinct(a.register_no)');
                                                                                      $this->db->from('student a');
                                                                                      $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                                      $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                                      $this->db->where(array('a.program'=>$program,'a.status'=>'active','b.semester'=>$sem,'b.registration_date'=>$cycle,'b.subject_code'=>$row9->sub,'c.exam_registration_date'=>$cycle));
                                                                                      $query5 = $this->db->get();
                                                                                      // if($row9->sub=='ICS1403'){
                                                                                        //echo $this->db->last_query();
                                                                                        // }

                                                                                        $enos='';
                                                                                        $etime=FALSE;
                                                                                      if($query5->num_rows() > 0){
                                                                                        foreach ($query5->result() as $row5) {

                                                                                            $regno=$row5->register_no;

                                                                                            $this->db->select('*');
                                                                                            $this->db->from('student');
                                                                                            $this->db->where(array('register_no'=>$regno));
                                                                                            $query6 = $this->db->get();
                                                                                            if($query6->num_rows() > 0){
                                                                                              $row6=$query6->row();
                                                                                              $extra_time=$row6->extra_time;
                                                                                                $admission_mode=$row6->admission_mode;
                                                                                                $name=$row6->name;
                                                                                                $regulation=$row6->regulation;
                                                                                                if($extra_time==1){
                                                                                                      $this->db->select('distinct(c.exam_registration_date)');
                                                                                                      $this->db->from('student_course_registration b');
                                                                                                      $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                                                      $this->db->where(array('b.register_no'=>$regno));
                                                                                                      $query7 = $this->db->get();
                                                                                                      $no_of_cycle=$query7->num_rows();

                                                                                                      if($branch['degree']=='M.E.' || $branch['degree']=='M.Tech.' || $branch['degree']=='M.B.A.' || $branch['degree']=='PhD')  {

                                                                                                          $max_duration=4;

                                                                                                      }else 	if($branch['degree']=='B.E.' || $branch['degree']=='B.Tech.')  {


                                                                                                            if ($admission_mode=='regular' || $admission_mode=='readmitted_regular_break' || $admission_mode=='readmitted_regular_lack') {
                                                                                                                  $max_duration=8;
                                                                                                            }  elseif ($admission_mode=='lateral' || $admission_mode=='readmitted_lateral_break' || $admission_mode=='readmitted_lateral_lack') {
                                                                                                                  $max_duration=8;
                                                                                                          }


                                                                                                      }else if($branch['degree']=='M.Tech. Integ.'){

                                                                                                        $max_duration=10;

                                                                                                      }
                                                                                                      //   if($row9->sub=='UCS2601'){
                                                                                                      //  echo $regno.' '.$no_of_cycle.' '.$max_duration.'</br>';
                                                                                                      // }
                                                                                                      if($no_of_cycle <=$max_duration){
                                                                                                        $etime=TRUE;
                                                                                                        $enos.=$regno.', ';
                                                                                                        }
                                                                                                      //  if($row9->sub=='ICS1403'){
                                                                                                      // echo $regno.' '.$no_of_cycle.' '.$max_duration.' '.$enos.'</br>';
                                                                                                      // }


                                                                                                  } ////

                                                                                              }

                                                                                                $ktable .='<tr>
                                                                                                  <td style="text-align:center !important">'.$ksno++.'</td>
                                                                                                  <td style="text-align:center !important">'.$regno.'</td>
                                                                                                    <td style="text-align:left !important">'.$name.'</td>
                                                                                                  <td style="text-align:center !important">'.$row9->sub.'</td>
                                                                                                  <td style="text-align:left !important">'.$sem.'</td>
                                                                                                  <td style="text-align:left !important">'.$regulation.'</td>
                                                                                                  <td style="text-align:left !important">'.date('d-m-Y',strtotime($row->exam_date)).'</td>
                                                                                                    <td style="text-align:left !important">'.$row->session.'</td>

                                                                                                  <td style="text-align:center !important">Regular</td></tr>';

                                                                                        }


                                                                                        }

                                                                                        if($query4->num_rows() > 0){
                                                                                                foreach ($query4->result() as $row4) {

                                                                                                    $regno=$row4->register_no;
                                                                                                    $this->db->select('*');
                                                                                                    $this->db->from('student');
                                                                                                    $this->db->where(array('register_no'=>$regno));
                                                                                                    $query6 = $this->db->get();
                                                                                                    if($query6->num_rows() > 0){
                                                                                                      $row6=$query6->row();
                                                                                                      $extra_time=$row6->extra_time;
                                                                                                        $admission_mode=$row6->admission_mode;
                                                                                                          $name=$row6->name;
                                                                                                          $regulation=$row6->regulation;

                                                                                                        $this->db->select('semester');
                                                                                                        $this->db->from('student_course_registration');
                                                                                                      $this->db->where(array('register_no'=>$regno,'subject_code'=>$row9->sub));

                                                                                                      $query8 = $this->db->get();
                                                                                                        if($query8->num_rows() > 0){
                                                                                                          $sem=$query8->row()->semester;
                                                                                                          } else {
                                                                                                            $sem='-';
                                                                                                            }
                                                                                                        if($extra_time==1){
                                                                                                              $this->db->select('distinct(c.exam_registration_date)');
                                                                                                              $this->db->from('student_course_registration b');
                                                                                                              $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                                                              $this->db->where(array('b.register_no'=>$regno));
                                                                                                              $query7 = $this->db->get();
                                                                                                              $no_of_cycle=$query7->num_rows();

                                                                                                              if($branch['degree']=='M.E.' || $branch['degree']=='M.Tech.' || $branch['degree']=='M.B.A.' || $branch['degree']=='PhD')  {

                                                                                                                  $max_duration=4;

                                                                                                              }else 	if($branch['degree']=='B.E.' || $branch['degree']=='B.Tech.')  {


                                                                                                                    if ($admission_mode=='regular' || $admission_mode=='readmitted_regular_break' || $admission_mode=='readmitted_regular_lack') {
                                                                                                                          $max_duration=8;
                                                                                                                    }  elseif ($admission_mode=='lateral' || $admission_mode=='readmitted_lateral_break' || $admission_mode=='readmitted_lateral_lack') {
                                                                                                                          $max_duration=8;
                                                                                                                  }


                                                                                                              }else if($branch['degree']=='M.Tech. Integ.'){

                                                                                                                $max_duration=10;

                                                                                                              }
                                                                                                              //   if($row9->sub=='UCS2601'){
                                                                                                              //  echo $regno.' '.$no_of_cycle.' '.$max_duration.'</br>';
                                                                                                              // }
                                                                                                              if($no_of_cycle <=$max_duration){
                                                                                                                $etime=TRUE;
                                                                                                                $enos.=$regno.', ';
                                                                                                                }
                                                                                                              //  if($row9->sub=='ICS1403'){
                                                                                                              // echo $regno.' '.$no_of_cycle.' '.$max_duration.' '.$enos.'</br>';
                                                                                                              // }


                                                                                                          } ////

                                                                                                      }

                                                                                                        $ktable .='<tr>
                                                                                                        <td style="text-align:center !important">'.$ksno++.'</td>
                                                                                                        <td style="text-align:center !important">'.$regno.'</td>
                                                                                                        <td style="text-align:left !important">'.$name.'</td>
                                                                                                        <td style="text-align:center !important">'.$row9->sub.'</td>
                                                                                                        <td style="text-align:left !important">'.$sem.'</td>
                                                                                                        <td style="text-align:left !important">'.$regulation.'</td>
                                                                                                        <td style="text-align:left !important">'.date('d-m-Y',strtotime($row->exam_date)).'</td>
                                                                                                        <td style="text-align:left !important">'.$row->session.'</td>

                                                                                                        <td style="text-align:center !important">Arrear</td></tr>';


                                                                                                }


                                                                                                }

                                                                                     $regular_count=$query5->num_rows();
                                                                                      $total_count=$regular_count+$arrear_count;
                                                                                        $overall_count= $overall_count+ $total_count;
                                                                                        if($regular_count ==0){
                                                                                          $type='Arrear';
                                                                                          // $this->db->select('min(b.semester) as sem');
                                                                                          // $this->db->from('student a');
                                                                                          // $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                                          // $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                                          // $this->db->where(array('a.program'=>$program,'a.status'=>'active','b.subject_code'=>$row9->sub,'c.exam_registration_date'=>$cycle));
                                                                                          // $query8 = $this->db->get();
                                                                                          // $sem=$query8->row()->sem;
                                                                                          }else{
                                                                                            $type='Regular';
                                                                                            // $this->db->select('min(b.semester) as sem');
                                                                                            // $this->db->from('student a');
                                                                                            // $this->db->join('student_course_registration b', 'a.register_no=b.register_no');
                                                                                            // $this->db->join('mapping c', 'b.registration_id=c.registration_id');
                                                                                            // $this->db->where(array('a.program'=>$program,'a.status'=>'active','b.registration_date'=>$cycle,'b.subject_code'=>$row9->sub,'c.exam_registration_date'=>$cycle));
                                                                                            // $query8 = $this->db->get();
                                                                                            // $sem=$query8->row()->sem;
                                                                                            }



                                                                                                if($print==0){
                                                                                                  $table .='<tr>
                                                                                                  <td style="text-align:center !important">'.$branch['degree'].'</td>
                                                                                                  <td style="text-align:center !important">'.$sem.'</td>
                                                                                                  <td style="text-align:center !important">'.date('d-m-Y',strtotime($row->exam_date)).'</td>
                                                                                                  <td style="text-align:center !important">'.$row->session.'</td>
                                                                                                  <td style="text-align:center !important">'.$type.'</td>
                                                                                                  <td style="text-align:center !important">'.$branch['abbr'].'</td>
                                                                                                  <td style="text-align:center   !important">'.$subject['regulation'].'</td>
                                                                                                  <td style="text-align:center !important">'.$row9->sub.'</td>
                                                                                                  <td style="text-align:left   !important">'.$subject['subname'].'</td>
                                                                                                  <td style="text-align:center !important">'.$regular_count.'</td>
                                                                                                  <td style="text-align:center !important">'.$arrear_count.'</td>';

                                                                                                  if($etime==TRUE){
                                                                                                    $oc=2;
                                                                                                        $table .='<td style="text-align:center !important">'.substr($enos,0,-2).'</td>';
                                                                                                    }else{
                                                                                                        $table .='<td style="text-align:center !important">-</td>';

                                                                                                  }

                                                                                                  $table .='<td style="text-align:center !important">'.$total_count.'</td>';

                                                                                                  $print=1;
                                                                                                  }else{
                                                                                                    $tab2 .='<tr>
                                                                                                      <td style="text-align:center !important">'.$branch['degree'].'</td>
                                                                                                      <td style="text-align:center !important">'.$sem.'</td>
                                                                                                      <td style="text-align:center !important">'.date('d-m-Y',strtotime($row->exam_date)).'</td>
                                                                                                      <td style="text-align:center !important">'.$row->session.'</td>
                                                                                                      <td style="text-align:center !important">'.$type.'</td>
                                                                                                      <td style="text-align:center !important">'.$branch['abbr'].'</td>
                                                                                                      <td style="text-align:center   !important">'.$subject['regulation'].'</td>
                                                                                                      <td style="text-align:center !important">'.$row9->sub.'</td>
                                                                                                      <td style="text-align:left   !important">'.$subject['subname'].'</td>
                                                                                                      <td style="text-align:center !important">'.$regular_count.'</td>
                                                                                                      <td style="text-align:center !important">'.$arrear_count.'</td>';

                                                                                                      if($etime==TRUE){
                                                                                                        $oc=2;
                                                                                                          $tab2 .='<td style="text-align:center !important">'.substr($enos,0,-2).'</td>';
                                                                                                        }else{
                                                                                                          $tab2 .='<td style="text-align:center !important">-</td>';

                                                                                                      }
                                                                                                      $tab2 .='<td style="text-align:center !important">'.$total_count.'</td></tr>';




                                                                                                    }

                                                                                                  $rowspan=$rowspan+1;

                                                                                } //semester loop

                                                                               }


                                                                 } //program loop

                                                     }

                                             }

                                       }
                                   }
                              }
                                $ktable .= '<tbody></table>';
                                $this->session->set_userdata($kid,$ktable);
                                  $table .='<td rowspan='.$rowspan.' style="text-align:center !important"><span style="cursor: pointer;color:blue" class="ccell" id="'.$kid.'" data-id="'.$kid.'" data-date="'.$row->exam_date.'" data-session="'.$row->session.'">'.$overall_count.'</span></td>
                                   <td rowspan='.$rowspan.' style="text-align:center !important">'.ceil($overall_count/25) + $oc.'</td>
                                   </tr>';
                                     $table .=$tab2;

                         }


                            }
                            $table .='<tr><td colspan=12></td><td colspan=2> <button type="button" class="btn btn-success btn-block" data-session="'.$session.'" id="exportreport">Export To Excel</button></td></tr>';
                        $table .= '<tbody></table>';

                        return array('result'=>true,'msg'=>$table);
                       }else{
                           return array('result'=>false,'msg'=>'');
                         }


              }
              public function  move_course_registration($cycle,$degree,$batch,$regno){
                if($degree=='UG'){
                   $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
                }else if($degree=='PG'){
                    $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
                }else if($degree=='MBA'){
                    $program=array(8001);
                }else if($degree=='INT'){
                    $program=array(7001);
                }else{
                   $program=array(1111);
                  }

                if(count($regno) >0){
                  $this->db->select("b.registration_id,b.digital_id,b.register_no,b.subject_code,b.semester,b.registration_date,b.staffid,b.flag,c.registration_id as regid,c.exam_registration_date");
                  $this->db->from('student a');
                  $this->db->join('student_course_registration b','a.register_no=b.register_no');
                  $this->db->join('mapping c','c.registration_id=b.registration_id');
                  $this->db->where_in('a.register_no',$regno);
                  $this->db->where_in('a.program',$program);
                  $this->db->where(array('c.exam_registration_date'=>$cycle,'a.year_of_joining'=>$batch));
                  $query=$this->db->get();
                }else{
                  $this->db->select("b.registration_id,b.digital_id,b.register_no,b.subject_code,b.semester,b.registration_date,b.staffid,b.flag,c.registration_id as regid,c.exam_registration_date");
                  $this->db->from('student a');
                  $this->db->join('student_course_registration b','a.register_no=b.register_no');
                  $this->db->join('mapping c','c.registration_id=b.registration_id');
                  $this->db->where_in('a.program',$program);
                      $this->db->where(array('c.exam_registration_date'=>$cycle,'a.year_of_joining'=>$batch));
                  $query=$this->db->get();
                }
                  $table = '<table>
                  <thead>
                    <tr>
                      <td  class="cell-blue">S.No</td>
                      <td   class="cell-blue">Registeration ID</td>
                      <td   class="cell-blue">Digital ID</td>
                      <td   class="cell-blue">Register No.</td>
                      <td   class="cell-blue">Subject Code</td>
                      <td   class="cell-blue">Semester</td>
                      <td   class="cell-blue">Registration Date</td>
                      <td   class="cell-blue">Staff ID</td>
                      <td   class="cell-blue">Flag</td>
                      </tr>
                      </thead>';
                   $table .='<tbody>';
                  $sno=1;
                  $n=0;
                  $cnt=0;
                  if($query->num_rows() >0){

                    foreach ($query->result() as $row) {
                          $idata=array('registration_id'=>$row->registration_id,'digital_id'=>$row->digital_id,'register_no'=>$row->register_no,'subject_code'=>$row->subject_code,'semester'=>$row->semester,'registration_date'=>$row->registration_date,'staffid'=>$row->staffid,'flag'=>$row->flag);
                          $udata=array('digital_id'=>$row->digital_id,'semester'=>$row->semester,'registration_date'=>$row->registration_date,'staffid'=>$row->staffid,'flag'=>$row->flag);
                          $this->db->select('*');
                          $this->db->where(array('register_no'=>$row->register_no,'subject_code'=>$row->subject_code));
                          $query2=$this->db->get('student_course_registration_r2021');
                          if($query2->num_rows() ==0){
                            //echo 'register_no : '.$row->register_no.' subject_code :'.$row->subject_code.'</br>';
                             $this->db->where(array('registration_id'=>$row->registration_id));
                             $query2=$this->db->delete('student_course_registration_r2021');
                             $this->db->insert('student_course_registration_r2021',$idata);
                                $idata=array('registration_id'=>$row->regid,'exam_registration_date'=>$row->exam_registration_date);
                                $this->db->select('*');
                                $this->db->where(array('registration_id'=>$row->regid,'exam_registration_date'=>$row->exam_registration_date));
                                $query3=$this->db->get('mapping_r2021');
                                if($query3->num_rows() ==0){
                                     $this->db->insert('mapping_r2021',$idata);
                                }

                                    $n++;
                            }else{
                              $this->db->set($udata);
                              $this->db->where(array('registration_id'=>$row->registration_id,'register_no'=>$row->register_no,'subject_code'=>$row->subject_code));
                              $this->db->update('student_course_registration_r2021');

                              $this->db->set('exam_registration_date',$row->exam_registration_date);
                              $this->db->where(array('registration_id'=>$row->regid));
                              $this->db->update('mapping_r2021');
                              }
                            $table .= '<tr>
                                <td style="text-center:center">'.$sno++.'</td>
                                <td style="text-center:center">'.$row->registration_id.'</td>
                                <td style="text-center:center">'.$row->digital_id.'</td>
                                <td style="text-center:center">'.$row->register_no.'</td>
                                <td style="text-center:center">'.$row->subject_code.'</td>
                                <td style="text-center:center">'.$row->semester.'</td>
                                <td style="text-center:center">'.$row->registration_date.'</td>
                                <td style="text-center:center">'.$row->staffid.'</td>
                                <td style="text-center:center">'.$row->flag.'</td>
                                </tr>';
                                $cnt++;
                    }
                   $table .='</tbody></table>';
                   if($n >0){
                     return array('result'=>true,'msg'=>$n.' Student Course Registrations moved to student_course_registration_r2021 and mapping_r2021','tab'=>$table);
                    }else{
                      return array('result'=>true,'msg'=>$cnt.' Student Course Registrations already moved to student_course_registration_r2021 and mapping_r2021','tab'=>$table);

                      }

                    }else{
                         $table .='</tbody></table>';
                         return array('result'=>false,'msg'=>'No data found','tab'=>'');

                      }
                  }
      public function get_active_users(){
        $table=array();
        $this->db->select('*');
        $query=$this->db->get('active_users');
      //  $this->output->delete_cache();
        //$this->output->delete_cache('/admin/get_active_users');
      // print_r($this->db->last_query());
      //  $this->output->cache(30);
        if($query->num_rows() >0){
          $sno=1;
          $i=0;
          foreach ($query->result() as $row) {
            $j=0;

            $datetime1=new DateTime($row->in_time);
            $datetime2=new DateTime(date('d-m-Y h:i:sa'));
            $interval = $datetime1->diff($datetime2);
            $year=$interval->format('%y');
            $months=$interval->format('%m');
            $days=$interval->format('%a');
            $hours=$interval->format('%h');
            $minutes=$interval->format('%i');

            $total_minutes=$days*24*60;
            $total_minutes=$total_minutes+$hours*60;
            $total_minutes=$total_minutes+$minutes;
            $role=$row->role;
             $username=$row->username;
            if($role=='Student' || $role=='Parent'){
                 $max_idle_time=5;
              }else if($role=='Admin' || $role=='SAdmin'){
                    $max_idle_time=1440;
                }else{
                     $max_idle_time=15;
                    }

          if($total_minutes <= $max_idle_time){

            $table[$i][$j++] = $sno++;
            $table[$i][$j++] =  $row->username;
            $table[$i][$j++] = $row->name;
            $table[$i][$j++] = $row->role;
            $table[$i][$j++] = $row->dept;
            $table[$i++][$j] =  date('h:i:sa', strtotime($row->in_time));
          }else{
            if($role=='Student'){
              $data = array('username' => $username, 'status' => 0);
              $udata = array('status' => 2, 'otime' => date('d-m-Y h:i:s'));
              $this->db->set($udata);
              $this->db->where($data);
              $this->db->update('login_log');
              $this->db->where(array('username'=>$username,'role'=>'Student'));
              $this->db->delete('active_users');
              }else if($role=='Parent'){
                $data = array('username' => $username, 'status' => 0);
                $udata = array('status' => 2, 'otime' => date('d-m-Y h:i:s'));
                $this->db->set($udata);
                $this->db->where($data);
                $this->db->update('login_log_parent');
                $this->db->where(array('username'=>$username,'role'=>'Parent'));
                $this->db->delete('active_users');
                }else{
                  $data = array('username' => $username, 'status' => 0);
                  $udata = array('status' => 2, 'otime' => date('d-m-Y h:i:s'));
                  $this->db->set($udata);
                  $this->db->where($data);
                  $this->db->update('login_log');
                  $this->db->where(array('username'=>$username));
                  $this->db->delete('active_users');
                    }
            }
          }
          return array('result'=>true,'msg'=>$table);
          }else{
            return array('result'=>false,'msg'=>'No Active Users Founds');
            }
        }
     public function delete_sublink($cycle){

        $this->db->select('distinct(markid) as id');
        $this->db->where('cycle',$cycle);
        $squery=$this->db->get('sublink');
        $n=0;
        foreach ($squery->result() as $srow) {
             $markid=$srow->id;
              $this->db->select('subcode,batch,program,section,sem');
              $this->db->where('markid',  $markid);
              $squery2=$this->db->get('sublink');
              foreach ($squery2->result() as $srow2) {
               $subcode=$srow2->subcode;
               $batch=$srow2->batch;
               $program=$srow2->program;
               $section=$srow2->section;
                //$semester=$srow2->sem;
               if($section==NULL || $section=='' || $section=='all'){
                 $this->db->select('distinct(a.register_no)');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b','a.register_no=b.register_no');
                 $this->db->join('mapping c','b.registration_id=c.registration_id');
                 $this->db->where(array('a.program'=>$program,'a.year_of_joining'=>$batch,'b.subject_code'=>$subcode,'c.exam_registration_date'=>$cycle));
                 $query1=$this->db->get();
                 if($query1->num_rows() > 0){
                   }else{
                     $this->db->where(array('program'=>$program,'batch'=>$batch,'subcode'=>$subcode,'cycle'=>$cycle));
                    //  echo $this->db->last_query().'</br></br>';
                    //  echo $subcode.' '.$program.' '.$batch.'</br>';
                      $this->db->delete('sublink');
                     $n++;
                     }
               }else{
                // echo $subcode.' '.$program.' '.$batch.' '.$section.'</br>';
                 $this->db->select('distinct(a.register_no)');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b','a.register_no=b.register_no');
                 $this->db->join('mapping c','b.registration_id=c.registration_id');
                 if($program==1000){
                    $this->db->where(array('a.year_of_joining'=>$batch,'a.section_I'=>$section,'b.subject_code'=>$subcode,'c.exam_registration_date'=>$cycle));
                 }else{
                   $this->db->where(array('a.program'=>$program,'a.year_of_joining'=>$batch,'a.section'=>$section,'b.subject_code'=>$subcode,'c.exam_registration_date'=>$cycle));
                  }

                  $query2=$this->db->get();
                //  var_dump($this->db->error());

                 if($query2->num_rows() >0){
                  }else{
                       //echo $subcode.' '.$program.' '.$batch.' '.$section.'</br>';
                        $this->db->where(array('program'=>$program,'batch'=>$batch,'section'=>$section,'subcode'=>$subcode,'cycle'=>$cycle));
                      // echo $this->db->last_query().'</br></br>';
                       // echo $subcode.' '.$program.' '.$batch.' '.$section.'</br>';
                        $this->db->delete('sublink');
                     $n++;
                    }
               }
               $this->db->reset_query();
              }

        }
        return array('result'=>true,'msg'=>$n.' '.'Unwanted Sublink Data Deleted!');
       }
       public function  get_noupload_reupload_photo($degree,$batch,$type,$last_date,$register_nos,$option){
         if($degree=='UG'){
            $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
         }else if($degree=='PG'){
             $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
         }else if($degree=='MBA'){
             $program=array(8001);
         }else{
             $program=array(7001);
         }
         $date=date('d-m-Y',strtotime($last_date));
         if($type==0){

                   $this->db->select("register_no,name,emailid,program");
                   $this->db->from('student');
                   $this->db->where_in('program',$program);
                   $this->db->where(array('year_of_joining'=>$batch,'status'=>'active'));
                  $this->db->order_by('register_no');
                   $sql=$this->db->get();
                  $n=0;
                   if($sql->num_rows() >0){
                      foreach ($sql->result() as $row) {
                     $register_no=$row->register_no;
                     $name=strtoupper($row->name);
                     $email=$row->emailid;
                     $branch=$row->program;
                   //$branch=substr($register_no,6,-3);
                   if($branch==1001){
                     $path='./uploads/photos/1001/';
                     $path2='./uploads/rejected/1001/';
                     }else if($branch==1002){
                     $path='./uploads/photos/1002/';
                     $path2='./uploads/rejected/1002/';
                     }else if($branch==1003){
                     $path='./uploads/photos/1003/';
                     $path2='./uploads/rejected/1003/';
                     }else if($branch==3001){
                     $path='./uploads/photos/3001/';
                     $path2='./uploads/rejected/3001/';
                     }else if($branch==3002){
                     $path='./uploads/photos/3002/';
                     $path2='./uploads/rejected/3002/';
                     }else if($branch==3003){
                     $path='./uploads/photos/3003/';
                     $path2='./uploads/rejected/3003/';
                     }else if($branch==5001){
                     $path='./uploads/photos/5001/';
                     $path2='./uploads/rejected/5001/';
                     }else if($branch==5002){
                       $path='./uploads/photos/5002/';
                       $path2='./uploads/rejected/5002/';
                     }else if($branch==7001){
                       $path='./uploads/photos/7001/';
                       $path2='./uploads/rejected/7001/';
                     }else if($branch==2001){
                     $path='./uploads/photos/2001/';
                     $path2='./uploads/rejected/2001/';
                     }else if($branch==2002){
                     $path='./uploads/photos/2002/';
                     $path2='./uploads/rejected/2002/';
                     }else if($branch==2003){
                     $path='./uploads/photos/2003/';
                     $path2='./uploads/rejected/2003/';
                     }else if($branch==4001){
                     $path='./uploads/photos/4001/';
                     $path2='./uploads/rejected/4001/';
                     }else if($branch==4002){
                     $path='./uploads/photos/4002/';
                     $path2='./uploads/rejected/4002/';
                     }else if($branch==4003){
                     $path='./uploads/photos/4003/';
                     $path2='./uploads/rejected/4003/';
                     }else if($branch==4004){
                     $path='./uploads/photos/4004/';
                     $path2='./uploads/rejected/4004/';
                     }else if($branch==4005){
                       $path='./uploads/photos/4005/';
                       $path2='./uploads/rejected/4005/';
                     }else if($branch==6001){
                       $path='./uploads/photos/6001/';
                       $path2='./uploads/rejected/6001/';
                     }
                     else if($branch==6002){
                       $path='./uploads/photos/6002/';
                       $path2='./uploads/rejected/6002/';
                     }
                     if(file_exists($path.$register_no.'.jpg')){
                      }else if(file_exists($path.$register_no.'.jpeg')){
                     }else if(file_exists($path.$register_no.'.png')){
                     }else if(file_exists($path2.$register_no.'.jpg')){
                      }else if(file_exists($path2.$register_no.'.jpeg')){
                     }else if(file_exists($path2.$register_no.'.png')){
                     }else{
                              $message='<html>
                                           <head>
                                           <title>Photo Upload - Exam Cell</title>
                                           </head>
                                           <body>
                                           <p>Dear <b>'.$name.'</b>,</p><br>

                                     <p>Final Warning.You have not uploaded the photograph in the <a href="https://coe.ssn.edu.in/Login/Student">coe.ssn.edu.in</a> portal. We request you to upload it as per the requirements on or before '.$date.'.</p>
                         <p>If we are not receiving the photograph as per the requirements or on time, you will be fined and the Hall ticket for the End Semester Examinations will be withheld. </p>
                         <p>Visit the Office of CoE, for any issues regarding the uploading of your photograph. </p></br>
                                           <p><b>With Regards</b></p>
                                           <p>COE</p>
                                           </body>
                                           </html>';
                      $subject='Photo Upload - Exam Cell';
                      $this->email->set_newline("\r\n");
                      $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
                      $this->email->to($email);// change it to yours
                      $this->email->subject($subject);
                      $this->email->set_mailtype('html');
                      $this->email->message($message);
                       $time=date("d-m-Y h:i:sa");
                      // echo 'Reg No: '.$register_no.'  Name: '.$name.'  email: '.$email.'  Branch: '.$branch.'</br>';
                      if($this->email->send()) {
                       $this->db->select("*");
                       $this->db->where("register_no",$register_no);
                       $query=$this->db->get('nouploads');
                       if($query->num_rows() ==1){
                         $this->db->set(array("status"=>1,"time"=>$time));
                         $this->db->where("register_no",$register_no);
                         $this->db->update('nouploads');
                       }else{
                         $this->db->insert("nouploads",array("register_no"=>$register_no,"status"=>1,"time"=>$time));
                       }
                       //echo "Mail has sent to ".$register_no."</br>";
                       } else {
                         $this->db->select("*");
                         $this->db->where("register_no",$register_no);
                         $query=$this->db->get('nouploads');
                         if($query->num_rows() ==0){
                             $this->db->insert("nouploads",array("register_no"=>$register_no,"status"=>0,"time"=>$time));
                         }
                        //echo "Mail not sent to ".$register_no."</br>";
                      }
                     $n++;
                     }
                    }
                  //echo 'Total Rows: '.$n;
                   }
                   return array('result'=>true,'msg'=>$n.' Mails has sent successfully');
                }else{ //reupload logic start


                        //   foreach ($register_nos as $regno) {

                            // }
                            if($option=='mail'){ //for sending mail
                              $this->db->select("register_no,name,emailid");
                             $this->db->where_in('register_no',$register_nos);
                               $this->db->order_by('register_no');
                               $sql=$this->db->get('student');
                               $n=0;
                               if($sql->num_rows() >0){
                                  foreach ($sql->result() as $row) {
                                 $register_no=$row->register_no;
                                 $name=strtoupper($row->name);
                                 $email=$row->emailid;
                             //<p>We have unlocked the photo uploading process and request you to again upload your photograph (not the one already uploaded) as per the requirements mentioned on the CoE site, on or before December 4, 2024. </p>-->
                                    $message='<html>
                                                       <head>
                                                       <title>Photo Reupload - Exam Cell</title>
                                                       </head>
                                                       <body>
                                                       <p>Dear <b>'.$name.'</b>,</p><br>
                                               <p>Your photograph uploaded in the <a href="https://coe.ssn.edu.in/Login/Student">coe.ssn.edu.in</a> portal is rejected due to one of the following reasons</p>
                                               <ol>
                                               <li>Blurred image</li>
                                               <li>Not properly cropped image</li>
                                               <li>Half sized image</li>
                                               <li>Selfie photograph</li>
                                               </ol>
                                                 <p>We request you to come to the CoE office along with your recent passport size photograph before '.$date.'.(Clear Soft Copy).</p>
                                     <p>If we are not receiving the photograph as per the requirements or on time, you will be fined and the Hall ticket for the End Semester Examinations will be withheld. </p>
                                     <p>Visit the Office of CoE, for any issues regarding the uploading of your photograph. </p></br>
                                                       <p><b>With Regards</b></p>
                                                       <p>COE</p>
                                                       </body>
                                                       </html>';
                                  $subject='Photo Reupload - Exam Cell';
                                  $this->email->set_newline("\r\n");
                                  $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
                             // $this->email->to('kovalankbtech@gmail.com');
                                  $this->email->to($email);// change it to yours
                                  $this->email->subject($subject);
                                  $this->email->set_mailtype('html');
                                  $this->email->message($message);
                                   $time=date("d-m-Y h:i:sa");
                                   //echo $message.' '.'Reg No: '.$register_no.'  Name: '.$name.'  email: '.$email.'</br>';
                                  if($this->email->send()) {
                                   $this->db->select("*");
                                   $this->db->where("register_no",$register_no);
                                   $query=$this->db->get('reuploads');
                                   if($query->num_rows() ==1){
                                     $this->db->set(array("status"=>1,"time"=>$time));
                                     $this->db->where("register_no",$register_no);
                                     $this->db->update('reuploads');
                                   }else{
                                     $this->db->insert("reuploads",array("register_no"=>$register_no,"status"=>1,"time"=>$time));
                                   }
                                 //  echo "Mail has sent to ".$register_no."</br>";
                                   } else {
                                     $this->db->select("*");
                                     $this->db->where("register_no",$register_no);
                                     $query=$this->db->get('reuploads');
                                     if($query->num_rows() ==0){
                                         $this->db->insert("reuploads",array("register_no"=>$register_no,"status"=>0,"time"=>$time));
                                     }
                                   // echo "Mail not sent to ".$register_no."</br>";
                                  }
                                  $n++;
                                }
                                //echo 'Total Rows: '.$n;
                               }
                                 return array('result'=>true,'msg'=>$n.' Mails has sent successfully');
                              }else if($option=='unlock'){ //for unlocking
                                 $this->db->set('status',0);
                                 $this->db->where_in('register_no',$register_nos);
                                 $this->db->update('upload_photos');
                                // print_r($this->db->last_query());
                                      return array('result'=>true,'msg'=>$this->db->affected_rows().' Photo Uploads Unlocked!');
                                }else if($option=='lock'){ //for locking
                                   $this->db->set('status',1);
                                   $this->db->where_in('register_no',$register_nos);
                                   $this->db->update('upload_photos');
                                  // print_r($this->db->last_query());
                                        return array('result'=>true,'msg'=>$this->db->affected_rows().' Photo Uploads locked!');
                                  }

                } //reupload logic end
       }


}
