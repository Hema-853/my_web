<?php
class Seating_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
      //  $this->load->model('Staff_model', 'SM');
        $this->load->model('General_model', 'GM');
        $this->load->model('Auth_model', 'AU');
        $this->load->library('email');
    }
    public function  get_exams($cycle,$session,$date,$type){
      //  public function  get_exams($cycle,$session,$date){
      $this->db->select('distinct(a.subject_code) as subcode,a.subject_name');
      $this->db->from('subject a');
      $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
      $this->db->where(array('b.exam_date'=>$date,'b.cycle'=>$cycle,'b.session'=>$session));
      $query=$this->db->get();
      $option='<option>Select Subject</option>';
      if($query->num_rows() >0){
        foreach($query->result() as $row){
        //
             $subject_code=$row->subcode;
             if($type=='regular'){
              $where=array('a.subject_code'=>$subject_code,'b.exam_registration_date'=>$cycle,'a.registration_date'=>$cycle,'c.program !='=>1111,'c.status'=>'active');
               }else if($type=='arrear'){
                   $where=array('a.subject_code'=>$subject_code,'b.exam_registration_date'=>$cycle,'a.registration_date <'=>$cycle,'c.status'=>'active');
               }else if($type=='all'){
                 $where=array('a.subject_code'=>$subject_code,'b.exam_registration_date'=>$cycle,'c.status'=>'active');
                 }else if($type=='extratime'){
                    $where=array('a.subject_code'=>$subject_code,'b.exam_registration_date'=>$cycle,'c.status'=>'active','c.extra_time'=>1);
                  }else if($type=='phd'){
                      $where=array('a.subject_code'=>$subject_code,'b.exam_registration_date'=>$cycle,'c.status'=>'active','c.program'=>1111);
                     }
                   $regnos=array();
               $this->db->select("distinct(a.register_no) as regno");
               $this->db->from('student_course_registration a');
               $this->db->join('mapping b','a.registration_id=b.registration_id');
               $this->db->join('student c','a.register_no=c.register_no');
            //  $this->db->where_in('c.program',array(3002,5001,5002,7001));
              //  $this->db->where_in('c.program',array(1001,1002,1003,3001,3003));
               $this->db->where($where);
               $sql=$this->db->get();
              if($sql->num_rows() >0){
                foreach ($sql->result() as $row2) {
                  $regnos[]=$row2->regno;
                }
                  $count=count($regnos);
                $this->db->select('a.register_no');
                $this->db->from('seatings a');
                $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id and a.exam_date=b.exam_date and a.session=b.session');
                //  $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
                $this->db->where(array('a.exam_date'=>$date,'a.session'=>$session,'a.subject_code'=>$subject_code,'b.status'=>1));
                $this->db->where_in('a.register_no',$regnos);
                $sql2=$this->db->get();
                if($sql2->num_rows() >0){
                  //$row2=$sql2->row();
                  $filled=$sql2->num_rows();
                //  echo $filled.' '.$count;
                  if($count==$filled){
                      $tot='Filled';
                      $count=0;
                      $option.= "<option  data-count='".$count."' value='".$row->subcode."' disabled>".$row->subcode." - ".$row->subject_name.'( '.$tot.' )'."</option>";
                  }else{
                    $tot=$count-$filled;
                    $option.= "<option  data-count='".$tot."' value='".$row->subcode."'>".$row->subcode." - ".$row->subject_name.'( '.$tot.' )'."</option>";
                    }
                }else{
                    $option.= "<option  data-count='".$count."' value='".$row->subcode."'>".$row->subcode." - ".$row->subject_name.'( '.$count.' )'."</option>";
                  }
              }
        }
        return $option;
      }
    }
public function get_exams_for_copy_seatings($cycle,$branch,$batch,$sem){
  if($sem==1){
    if(	$branch==1001|| 	$branch==1002 || 	$branch==1003 ||	$branch==3001|| 	$branch==3002 || 	$branch==3003 || 	$branch==5001 || 	$branch==5002){
      $data=array('b.program'=>1000,'b.batch'=>$batch,'b.sem'=>$sem,'b.cycle'=>$cycle);
      }else{
        $data=array('b.program'=>$branch,'b.batch'=>$batch,'b.sem'=>$sem,'b.cycle'=>$cycle);
        }
    }else{
      $data=array('b.program'=>$branch,'b.batch'=>$batch,'b.sem'=>$sem,'b.cycle'=>$cycle);
      $data2=array('d.program'=>$branch,'d.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle);
      }
$this->db->select('distinct(a.subject_code) as subcode,a.subject_name,b.regulation');
$this->db->from('subject a');
$this->db->join('sublink b','a.subject_code=b.subcode');
$this->db->where($data);
$this->db->where_in('a.type',array('theory','tcpc','lit1','lit2','lit3','lit4','lit5','lit6','lit7'));
$this->db->order_by('a.subject_code');
$query=$this->db->get();
if($query->num_rows() ==0){
  $this->db->select('distinct(a.subject_code) as subcode,a.subject_name,d.regulation');
  $this->db->from('subject a');
  $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
  $this->db->join('mapping c','b.registration_id=c.registration_id');
  $this->db->join('student d','d.register_no=b.register_no');
  $this->db->where($data2);
  $this->db->where_in('a.type',array('theory','tcpc','lit1','lit2','lit3','lit4','lit5','lit6','lit7'));
  $this->db->order_by('a.subject_code');
  $query=$this->db->get();
  }
$option='<option>Select Subject</option>';
if($query->num_rows() >0){
foreach($query->result() as $row){
//
     $subject_code=$row->subcode;
     $regulation=$row->regulation;
     $where=array('a.subject_code'=>$subject_code,'b.exam_registration_date'=>$cycle,'c.status'=>'active','c.year_of_joining'=>$batch,'c.program'=>$branch);
     $this->db->select("count(a.registration_id) as count");
     $this->db->from('student_course_registration a');
     $this->db->join('mapping b','a.registration_id=b.registration_id');
     $this->db->join('student c','a.register_no=c.register_no');
     $this->db->where($where);
     $sql=$this->db->get();
    if($sql->num_rows() >0){
        $count=$sql->row()->count;
         $ccode=3122;
         $sbatch=substr($batch,-2);
        if ($regulation==2018) {
          if($batch==2021){
            $regno=$ccode.$sbatch.$branch;
          }else{
            $regno=$sbatch.$branch;
          }
        }
        if ($regulation>=2021) {
            if($branch==1000 && $sem==1){
                $regno=$ccode.$sbatch;
              }else{
                  $regno=$ccode.$sbatch.$branch;
                }
        }
        $where=array('subject_code'=>$subject_code,'cycle'=>$cycle);
        $this->db->select("*");
        $this->db->where($where);
        $sql=$this->db->get('exam_timetable');
       if($sql->num_rows() >0){
         $sqlrow=$sql->row();
         $exam_date=$sqlrow->exam_date;
         $session=$sqlrow->session;
         $edate=date('d-m-Y',strtotime($sqlrow->exam_date)).' '.'['.$sqlrow->session.']';
         $data=array('a.subject_code'=>$subject_code,'b.status'=>1,'a.cycle'=>$cycle);
         $this->db->select('a.register_no');
         $this->db->from('seatings a');
         $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id and a.exam_date=b.exam_date and a.session=b.session');
         $this->db->where($data);
         $this->db->where("a.register_no like '%".$regno."%'");
         $sql2=$this->db->get();
         if($sql2->num_rows() >0){
           $filled=$sql2->num_rows();
         if($count==$filled){
             $option.= "<option  data-date='".$exam_date."' data-session='".$session."' value='".$row->subcode."' disabled>".$row->subcode." - ".$row->subject_name.'( '.$edate.' )'."</option>";
         }else{
           $option.= "<option data-date='".$exam_date."' data-session='".$session."'  value='". $subject_code."'>".$row->subcode." - ".$row->subject_name.'( '.$edate.' )'."</option>";
           }
       }else{
         $option.= "<option data-date='".$exam_date."' data-session='".$session."'  value='". $subject_code."'>".$row->subcode." - ".$row->subject_name.'( '.$edate.' )'."</option>";
         }
    }
}
}
return $option;
}
}
public function copy_seating($cycle,$degree,$branch,$batch,$sem,$subjects,$examdate,$session){
  if($sem==1){
    if(	$branch==1001|| 	$branch==1002 || 	$branch==1003 ||	$branch==3001|| 	$branch==3002 || 	$branch==3003 || 	$branch==5001 || 	$branch==5002){
      $data=array('b.program'=>1000,'b.batch'=>$batch,'b.sem'=>$sem,'b.cycle'=>$cycle,'a.exam_date'=>$examdate,'a.session'=>$session);
      }else{
        $data=array('b.program'=>$branch,'b.batch'=>$batch,'b.sem'=>$sem,'b.cycle'=>$cycle,'a.exam_date'=>$examdate,'a.session'=>$session);
        }
    }else{
      $data=array('b.program'=>$branch,'b.batch'=>$batch,'b.sem'=>$sem,'b.cycle'=>$cycle,'a.exam_date'=>$examdate,'a.session'=>$session);
        $data2=array('d.program'=>$branch,'d.year_of_joining'=>$batch,'b.semester'=>$sem,'c.exam_registration_date'=>$cycle,'a.exam_date'=>$examdate,'a.session'=>$session);
      }
$this->db->select('distinct(a.subject_code) as subcode,a.session,b.regulation');
$this->db->from('exam_timetable a');
$this->db->join('sublink b','a.subject_code=b.subcode');
$this->db->where($data);
$this->db->order_by('a.subject_code');
$query=$this->db->get();
if($query->num_rows() ==0){
  $this->db->select('distinct(a.subject_code) as subcode,a.session,d.regulation');
  $this->db->from('exam_timetable a');
  $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
  $this->db->join('mapping c','b.registration_id=c.registration_id');
  $this->db->join('student d','d.register_no=b.register_no');
  $this->db->where($data2);
  $this->db->order_by('a.subject_code');
  $query=$this->db->get();
  }
if($query->num_rows() ==1){
     $row=$query->row();
     $subject_code=$row->subcode;
     $regulation=$row->regulation;
     $ccode=3122;
     $sbatch=substr($batch,-2);
    if ($regulation==2018) {
      if($batch==2021){
        $regno=$ccode.$sbatch.$branch;
      }else{
        $regno=$sbatch.$branch;
      }
      }else if($regulation >=2021){
      $regno=$ccode.$sbatch.$branch;
        }
     $this->db->select('*');
     $this->db->where("register_no like '%".$regno."%'");
     $this->db->where(array('subject_code'=>$subject_code,'exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
     $query2=$this->db->get('seatings');
     if($query2->num_rows() >0){
  //echo 'gfhggfhgf'.' '.$query->num_rows();
         foreach($subjects as $sub){
           $this->db->select('exam_date,session');
           $this->db->where(array('subject_code'=>$sub,'cycle'=>$cycle));
           $query3=$this->db->get('exam_timetable');
           if($query3->num_rows() >0){
             $row3=$query3->row();
             $edate=$row3->exam_date;
             $esession=$row3->session;
             foreach ($query2->result() as $row2) {
               $this->db->select('a.register_no');
               $this->db->from('student_course_registration a');
               $this->db->join('mapping b','a.registration_id=b.registration_id');
               $this->db->where(array('a.register_no'=>$row2->register_no,'a.subject_code'=>$sub,'b.exam_registration_date'=>$cycle));
               $regcheck=$this->db->get();
               if($regcheck->num_rows()==1){
                 $register_no=$row2->register_no;
                 $block_id=$row2->block_id;
                 $room_id=$row2->room_id;
                 $seatno=$row2->seat_no;
                 $row=$row2->row;
                 $col=$row2->col;
                 $sdata=array('register_no'=>$register_no,'subject_code'=>$sub,'exam_date'=>$edate,'session'=>$esession,'cycle'=>$cycle);
                 $idata=array('register_no'=>$register_no,'subject_code'=>$sub,'block_id'=>$block_id,'room_id'=>$room_id,'seat_no'=>$seatno,'row'=>$row,'col'=>$col,'exam_date'=>$edate,'session'=>$esession,'cycle'=>$cycle,'time'=>date("Y-m-d h:i:sa"));
                 $this->db->select('*');
                 $this->db->where($sdata);
                 $query4=$this->db->get('seatings');
                 if($query4->num_rows() ==0){
                   $this->db->insert('seatings',$idata);
                   }
                 }
             }
           }
       }
       }else{
         return array('result'=>false,'msg'=>'Seatings not found for given date');
         }
       $this->db->select('distinct(a.room_id),a.block_id');
       $this->db->from('seatings a');
       $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id and a.exam_date=b.exam_date and a.session=b.session');
       $this->db->where("a.register_no like '%".$regno."%'");
       $this->db->where(array('a.subject_code'=>$subject_code,'a.exam_date'=>$examdate,'a.session'=>$session,'a.cycle'=>$cycle,'b.status'=>1));
       $query5=$this->db->get('seatings');
       if($query5->num_rows() >0){
    //echo 'gfhggfhgf'.' '.$query->num_rows();
           foreach($subjects as $sub){
             $this->db->select('exam_date,session');
             $this->db->where(array('subject_code'=>$sub,'cycle'=>$cycle));
             $query6=$this->db->get('exam_timetable');
             if($query6->num_rows() >0){
               $row6=$query6->row();
               $edate=$row6->exam_date;
               $esession=$row6->session;
                foreach ($query5->result() as $row5) {
                  $block_id=$row5->block_id;
                  $room_id=$row5->room_id;
                  $sdata=array('block_id'=>$block_id,'room_id'=>$room_id,'exam_date'=>$edate,'session'=>$esession,'cycle'=>$cycle,'status'=>1);
                  $this->db->select('*');
                  $this->db->where($sdata);
                  $query4=$this->db->get('room_filled');
                  if($query4->num_rows() ==0){
                    $this->db->insert('room_filled',$sdata);
                    }
                  }
             }
       }
      }else{
        return array('result'=>false,'msg'=>'Rooms not allotted for given date');
        }
    return array('result'=>true,'msg'=>'Seatings copied successfully!');
  }else{
    return array('result'=>false,'msg'=>'No Examination found for the given date');
    }
}
      public function get_blocks(){
          $this->db->select('distinct(block_id),block_name');
          $query=$this->db->get('blocks');
          $option="<option value=''>Select Block</option>";
          if($query->num_rows() >0){
          foreach($query->result() as $row){
            $option.= "<option   value='".$row->block_id."'>".$row->block_name."</option>";
            }
            return $option;
            }

      }

      public function get_blocks_for_reports($cycle,$examdate,$session){

          $this->db->select('distinct(a.block_id),a.block_name');
          $this->db->from('blocks a');
          $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
          $this->db->where(array('b.cycle'=>$cycle,'b.exam_date'=>$examdate,'b.session'=>$session));
          $this->db->order_by('a.block_id');
          $query=$this->db->get();
          $option="<option value=''>Select Block</option>";
          if($query->num_rows() >0){
          foreach($query->result() as $row){
            $option.= "<option   value='".$row->block_id."'>".$row->block_name."</option>";
            }
            return $option;
          }

        }
      public function get_blocks_custom(){
        $this->db->select('distinct(block_id),block_name');
        $query=$this->db->get('blocks');
        $option="<option value=''>Select Block</option>";
        $option.="<option value='0'>All</option>";
        if($query->num_rows() >0){
        foreach($query->result() as $row){
          $option.= "<option   value='".$row->block_id."'>".$row->block_name."</option>";
          }
          return $option;
          }
      }
      public function get_block_rooms($cycle,$examdate,$session,$block){
        $this->db->select('a.room_id,a.room_name');
        $this->db->from('blocks a');
        $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
        $this->db->where(array('b.cycle'=>$cycle,'b.exam_date'=>$examdate,'b.session'=>$session,'a.block_id'=>$block));
        $this->db->order_by('a.room_id');
        $query=$this->db->get();
        $option="<option value=''>Select Room</option>";
        if($query->num_rows() >0){
          $option.="<option value='0'>All</option>";
        foreach($query->result() as $row){
          $option.= "<option   value='".$row->room_id."'>".$row->room_name."</option>";
          }
          }
            return $option;
        }
    public function  get_rooms($block_id,$examdate,$session){
      // $this->db->select('a.room_id,a.room_name,a.block_id,a.block_name,a.rows,a.columns,a.strength');
      // $this->db->from("blocks a");
      // $this->db->join("room_filled b","a.block_id=b.block_id and a.room_id=b.room_id");
      // $this->db->where(array('a.block_id'=>$block_id,'b.status'=>0));
      // $query=$this->db->get();
        $this->db->select('distinct(block_id),block_name');
        $this->db->where_in('block_id',$block_id);
        $this->db->order_by('block_id');
        $query=$this->db->get('blocks');
          $result='';
           $i=0;
        foreach($query->result() as $row){
            $result.= '<div class="col-lg-12 col-6"><hr><h3 style="text-align:center"><strong>'. $row->block_name.'</strong></h3><hr/></span></div>';
          $this->db->select('distinct(block_id),block_name,room_id,room_name,rows,columns,strength');
          $this->db->where('block_id',$row->block_id);
          $this->db->order_by('room_id');
          $query2=$this->db->get('blocks');
                   foreach($query2->result() as $row2){
                     $status=0;
                     $this->db->select('*');
                     $this->db->where(array('block_id'=>$row2->block_id,'room_id'=>$row2->room_id,'exam_date'=>$examdate,'session'=>$session));
                     $sql=$this->db->get('room_filled');
                     if($sql->num_rows() >0){
                          $r=$sql->row();
                        if($r->status==0){
                           $status=1;
                           }
                     }else{
                         $status=1;
                       }
                       if($status==1){
                         switch ($i%7) {
                           case 0: $color = 'danger'; break;
                           case 1: $color = 'success'; break;
                           case 2: $color = 'primary'; break;
                           case 3: $color = 'dark'; break;
                           case 4: $color = 'warning'; break;
                           case 5: $color = 'info'; break;
                           case 6: $color = 'secondary';break;
                         }
                         $id=$row2->block_id.$row2->room_id;
                         if($row2->strength==26){
                           $strength='
                           <div class="form-check-inline">
                       <label class="form-check-label" for="'.$id.'a'.'">
                         <input type="checkbox" class="form-check-input room" id="'.$id.'a'.'" data-roomid="'.$row2->room_id.'"  name="room['.$row2->block_id.']['.$row2->room_id.']" value="25">25
                       </label>
                     </div>
                     <div class="form-check-inline">
                       <label class="form-check-label" for="'.$id.'b'.'">
                         <input type="checkbox" class="form-check-input room" id="'.$id.'b'.'"  data-roomid="'.$row2->room_id.'"  name="room['.$row2->block_id.']['.$row2->room_id.']" value="26">26
                       </label>
                     </div>';
                           }else{
                             $strength='<div class="form-check-inline">
                         <label class="form-check-label" for="'.$id.'">
                           <input type="checkbox" class="form-check-input room" id="'.$id.'" data-roomid="'.$row2->room_id.'"  name="room['.$row2->block_id.']['.$row2->room_id.']" value="25">25
                         </label>
                       </div>';
                             }
                       $result .= '<div class="col-lg-3 col-6">';
                       $result .= '<div class="small-box bg-'.$color.'">';
                       $result .= '<div class="inner"><h3>'.$row2->strength.'</h3><p><b>'.$row2->room_name.'</b></p>'.$strength.' </div>';
                       // $result .= '<div class="icon"><i class="ion ion-person-add"></i></div>';
                       // $result .=  '<a href="'.base_url().'staff/'.$url.$sub[$i]['id'].'/'.$branch.'" class="small-box-footer">Click here <i class="fas fa-arrow-circle-right"></i></a>';
                       $result .= '</div></div>';
                       $i++;
                         }
                     }
          }
          return $result;
      }
      public function  get_allotted_rooms($cycle,$examdate,$session){
        $this->db->select('distinct(block_id),block_name');
        $this->db->order_by('block_id');
        $query=$this->db->get('blocks');
          $result='';
          $kres='';
           $i=0;
           $ocount=0;
		   $this->db->select('count(room_id) as overall_room_count');
                               $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle));
                               $query3=$this->db->get('room_filled');
                              
			
		   
		 
           $overall_room_count = 0;
           if ($query3->num_rows() > 0) {
           $row3 = $query3->row();
           $overall_room_count = $row3->overall_room_count;
             }
        foreach($query->result() as $row){
           $bcount=0;
           $result2='';
          $this->db->select('a.room_id,a.room_name,a.rows,a.columns,a.strength');
          $this->db->from('blocks a');
          $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
          $this->db->where(array('a.block_id'=>$row->block_id,'b.exam_date'=>$examdate,'b.session'=>$session,'b.cycle'=>$cycle,'b.status'=>1));
          $this->db->order_by('room_id');
          $query2=$this->db->get();
		  
              if($query2->num_rows() > 0){
              foreach($query2->result() as $row2){
                     $status=0;
                       $filled=0;
                       $text='';
                               $this->db->select('count(register_no) as count');
                               $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'room_id'=>$row2->room_id));
                               $query4=$this->db->get('seatings');
                               if($query4->num_rows() >0){
                                 $row4=$query4->row();
                                 $filled=$row4->count;
                                 $ocount= $ocount + $filled;
                                 $bcount= $bcount + $filled;
								 //$overall_room_count= $bcount;
                                 }

                                 $this->db->select('*');
                                 $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'room_id'=>$row2->room_id));
                                 $query4=$this->db->get('seatings');
                                 $subcodes=array();
                                 foreach ($query4->result() as $row4) {
                                   $tc=0;
                                   $sub=$row4->subject_code;
                                    if (in_array($sub,$subcodes)) {
                                    } else {
                                      $this->db->select("count(register_no) as total");
                                        $this->db->where(array('block_id'=>$row->block_id,'room_id'=>$row2->room_id,'exam_date'=>$examdate,'session'=>$session,'subject_code'=>$sub));
                                        $sql4=$this->db->get('seatings');
                                         if($sql4->num_rows() >0){
                                           //$row2=$sql2->row();
                                             $tc=$sql4->row()->total;
                                           }
                                        $text.='('.$row4->subject_code.')'.' - '.$tc.', ';
                                      array_push($subcodes,$sub);
                                     }
                                  }

                             switch ($i%7) {
                               case 0: $color = 'danger'; break;
                               case 1: $color = 'success'; break;
                               case 2: $color = 'primary'; break;
                               case 3: $color = 'dark'; break;
                               case 4: $color = 'warning'; break;
                               case 5: $color = 'info'; break;
                               case 6: $color = 'secondary';break;
                             }
                                $id=$row->block_id.$row2->room_id;
                                if($row2->strength==26){
                                  if($filled==$row2->strength){
                                    $strength='
                                    <div class="form-check-inline">
                                <label class="form-check-label" for="'.$id.'a'.'">
                                  <input type="checkbox"  class="form-check-input room" id="'.$id.'a'.'" data-roomid="'.$row2->room_id.'"  name="room['.$row->block_id.']['.$row2->room_id.']" value="25" disabled>25
                                </label>
                              </div>
                              <div class="form-check-inline">
                                <label class="form-check-label" for="'.$id.'b'.'">
                                  <input type="checkbox" checked class="form-check-input room" id="'.$id.'b'.'"  data-roomid="'.$row2->room_id.'"  name="room['.$row->block_id.']['.$row2->room_id.']" value="26" disabled>26
                                </label>
                              </div>';
                                    }else{
                                      $strength='
                                      <div class="form-check-inline">
                                  <label class="form-check-label" for="'.$id.'a'.'">
                                    <input type="checkbox"  checked class="form-check-input room" id="'.$id.'a'.'" data-roomid="'.$row2->room_id.'"  name="room['.$row->block_id.']['.$row2->room_id.']" value="25" disabled>25
                                  </label>
                                </div>
                                <div class="form-check-inline">
                                  <label class="form-check-label" for="'.$id.'b'.'">
                                    <input type="checkbox" class="form-check-input room" id="'.$id.'b'.'"  data-roomid="'.$row2->room_id.'"  name="room['.$row->block_id.']['.$row2->room_id.']" value="26" disabled>26
                                  </label>
                                </div>';
                                      }
                                  }else{
                                    $strength='<div class="form-check-inline">
                                <label class="form-check-label" for="'.$id.'">
                                  <input type="checkbox"  checked class="form-check-input room" id="'.$id.'" data-roomid="'.$row2->room_id.'"  name="room['.$row->block_id.']['.$row2->room_id.']" value="25" disabled>25
                                </label>
                              </div>';
                                    }
                         $result2 .= '<div class="col-lg-3 col-6">';
                         $result2 .= '<div class="small-box bg-'.$color.'">';
                      //   $result .= '<div class="inner"><h3>'.$filled.'</h3><p><b>'.$row2->room_name.'</b></p>'.$strength.' </div>&nbsp;&nbsp;' .substr($text,0,-2);
                           $result2 .= '<div class="inner"><h3>'.$filled.'</h3><b>'.$row2->room_name.'</b></div>&nbsp;&nbsp;' .substr($text,0,-2);
                         $result2 .= '</div></div>';
                         $i++;
                       }
                       $result.= '<div class="col-lg-12 col-6"><hr><h3 style="text-align:center"><strong>'. $row->block_name.' ['.$bcount.']</strong></h3><hr/></div>';
                       $result.= $result2;
                    }


                  }
                  $kres.= '<div class="col-lg-12 col-6"><hr><h3 style="text-align:center"> <strong>Overall Count ('.date('d-m-Y',strtotime($examdate)).' - '.$session.') - '.$ocount.'('.$overall_room_count.')</strong></h3><hr/></div>';
                  $kres.= $result;

                  if($i >0){
                    return array('result'=>true,'msg'=>'Seatings Found!','tab'=>$kres);
                  }else{
                      return array('result'=>false,'msg'=>'Seatings Not Found!','tab'=>$kres);
                  }
        }
      public function arrange_seats($cycle,$examdate,$session,$subject,$block,$rooms,$roomid,$strength,$total,$exception,$type){
          //echo ' strength:'.$strength.' total:'.$total.'</br>';
          //var_dump($exception);
         $subcount=0;
         $student_strength=0;
         $total_filled=0;
         $remaining=0;
         $subjects=array();
         $regnoarray=array();
         $delarray=array();
         $room_filled=array();
         if(count($exception) >0){
           $temp_regnos=array();
           foreach ($exception as $regno) {
             foreach($subject as $sub){
               $this->db->select("a.register_no");
               $this->db->from('student_course_registration a');
               $this->db->join('mapping b','a.registration_id=b.registration_id');
               $this->db->join('student c','a.register_no=c.register_no');
               $this->db->where(array('a.subject_code'=>$sub,'b.exam_registration_date'=>$cycle,'a.register_no'=>$regno,'c.status'=>'active'));
               $this->db->order_by('a.register_no');
               $sql=$this->db->get();
               if($sql->num_rows() >0){
                  foreach ($sql->result() as  $row) {
                  $temp_regnos[]=$row->register_no;
                  $subjects[$row->register_no]['subject_code']=$sub;
                }
                break;
                }
               }
           }
             $student_strength=count($temp_regnos);
             $subcount=1;
               $regnoarray[0]['regnos']=$temp_regnos;
           //   var_dump($regnoarray[0]['regnos']);
           }else{
             foreach($subject as $sub){
             $register_nos= $narray=$narray1=$narray2=$temp_regno_regular=$temp_regno_arrear=$temp_regnos=array();
              if($type=='extratime'){
               $this->db->select("a.register_no");
               $this->db->from('student_course_registration a');
               $this->db->join('mapping b','a.registration_id=b.registration_id');
               $this->db->join('student c','a.register_no=c.register_no');
               $this->db->where(array('a.subject_code'=>$sub,'b.exam_registration_date'=>$cycle,'c.status'=>'active','c.extra_time'=>1));
               $this->db->order_by('a.register_no');
               $sql=$this->db->get();
               }else if($type=='regular'){
                 $this->db->select("a.register_no");
                 $this->db->from('student_course_registration a');
                 $this->db->join('mapping b','a.registration_id=b.registration_id');
                 $this->db->join('student c','a.register_no=c.register_no');
                 //$this->db->where_in('c.program',array(1001,1002,1003,3001,3003));
                 //$this->db->where_in('c.program',array(3002,5001,5002,7001));
                 $this->db->where(array('a.subject_code'=>$sub,'b.exam_registration_date'=>$cycle,'a.registration_date'=>$cycle,'c.status'=>'active'));
                 $this->db->where_not_in('c.program',array(1111));
                 $this->db->order_by('a.register_no');
                 $sql=$this->db->get();
                 }else if($type=='arrear'){
                   $this->db->select("a.register_no");
                   $this->db->from('student_course_registration a');
                   $this->db->join('mapping b','a.registration_id=b.registration_id');
                   $this->db->join('student c','a.register_no=c.register_no');
                   $this->db->where(array('a.subject_code'=>$sub,'b.exam_registration_date'=>$cycle,'a.registration_date <'=>$cycle,'c.status'=>'active'));
                   $this->db->order_by('a.register_no');
                   $sql=$this->db->get();
                 }else if($type=='all'){
                   $this->db->select("a.register_no");
                   $this->db->from('student_course_registration a');
                   $this->db->join('mapping b','a.registration_id=b.registration_id');
                   $this->db->join('student c','a.register_no=c.register_no');
                   $this->db->where(array('a.subject_code'=>$sub,'b.exam_registration_date'=>$cycle,'c.status'=>'active'));
                   $this->db->order_by('a.register_no');
                   $sql=$this->db->get();
                 }else if($type=='phd'){
                       $this->db->select("a.register_no");
                       $this->db->from('student_course_registration a');
                       $this->db->join('mapping b','a.registration_id=b.registration_id');
                       $this->db->join('student c','a.register_no=c.register_no');
                       $this->db->where(array('a.subject_code'=>$sub,'b.exam_registration_date'=>$cycle,'c.status'=>'active','c.program'=>1111));
                       $this->db->order_by('a.register_no');
                       $sql=$this->db->get();
                         }
             if($sql->num_rows() >0){
                foreach ($sql->result() as  $row) {
                $temp_regno_regular[]=$row->register_no;
              }
              }
              // if($sql->num_rows() >0){
              //    foreach ($sql->result() as  $row) {
              //    $temp_regno_arrear[]=$row->register_no;
              //  }
              //  }
               foreach ($temp_regno_regular as  $val) {
                 $temp_regnos[]=$val;
                 }
                 // foreach ($temp_regno_arrear as  $val) {
                 //   $temp_regnos[]=$val;
                 // }
               //  var_dump(  $temp_regnos);
             $this->db->select('a.register_no');
             $this->db->from('seatings a');
             $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id and a.exam_date=b.exam_date and a.session=b.session');
             $this->db->where(array('a.exam_date'=>$examdate,'a.session'=>$session,'a.subject_code'=>$sub,'b.status'=>1));
             $sql2=$this->db->get();
             if($sql2->num_rows() >0){
                 //  var_dump(  $temp_regnos);
                 foreach ($temp_regnos as  $val) {
                   $narray1[]=$val;
                   }
                   foreach ($sql2->result() as  $r) {
                     $narray2[]=$r->register_no;
                     }
                  $narray=array_diff($narray1,$narray2);
             // var_dump($narray);
                 foreach ($narray as  $value) {
                 $register_nos[]=$value;
                 $subjects[$value]['subject_code']=$sub;
                 }
                 $student_strength=$student_strength+count($narray);
                 $regnoarray[$subcount]['regnos']=$register_nos;
               }else{
                 foreach ($temp_regnos as  $val) {
                   $register_nos[]=$val;
                   $subjects[$val]['subject_code']=$sub;
                 }
                 $student_strength=$student_strength+count($temp_regnos);
                 $regnoarray[$subcount]['regnos']=$register_nos;
                  //var_dump($regnoarray[$subcount]['regnos']);
              }
         $subcount++;
       }
   }
         //var_dump($regnoarray);
          // var_dump($regnoarray[0]['regnos']);
 		  //var_dump($regnoarray[1]['regnos']);
         $sarray1=$sarray2=array();
         $max=$max1=$max2=$max3=0;
         //echo $student_strength.' jkyuki '.' '.$subcount;
         if($student_strength < 25){
           for($k=0;$k<$subcount;$k++)
             {
                 $temp=array();
                  $temp=$regnoarray[$k]['regnos'];
                  foreach ($temp as  $value) {
                  $sarray1[]=$value;
                  }
            }
         //    var_dump($sarray1);
          //  sort($sarray1);
            $regnoarray[0]['regnos']=array();
            $regnoarray[0]['regnos']=$sarray1;
            //var_dump($regnoarray[0]['regnos']);
         }else{
               if($subcount ==3){
                     $max1=count($regnoarray[0]['regnos']);
                     $max2=count($regnoarray[1]['regnos']);
                     $max3=count($regnoarray[2]['regnos']);
                     if($max1 > $max2 && $max1 > $max3){
                       $max=1;
                     }else if($max2 >$max1 && $max2 > $max3){
                         $max=2;
                     }else{
                       $max=3;
                       }
                       if($max==1){
                                   foreach ($regnoarray[0]['regnos'] as  $value) {
                                     $sarray1[]=$value;
                                   }
                                   foreach ($regnoarray[1]['regnos'] as  $value) {
                                     $sarray2[]=$value;
                                   }
                                   foreach ($regnoarray[2]['regnos'] as  $value) {
                                     $sarray2[]=$value;
                                   }
                         }else if($max==2){
                                   foreach ($regnoarray[1]['regnos'] as  $value) {
                                     $sarray1[]=$value;
                                   }
                                   foreach ($regnoarray[0]['regnos'] as  $value) {
                                     $sarray2[]=$value;
                                   }
                                   foreach ($regnoarray[2]['regnos'] as  $value) {
                                     $sarray2[]=$value;
                                   }
                           }else{
                                   foreach ($regnoarray[2]['regnos'] as  $value) {
                                     $sarray1[]=$value;
                                   }
                                   foreach ($regnoarray[0]['regnos'] as  $value) {
                                     $sarray2[]=$value;
                                   }
                                   foreach ($regnoarray[1]['regnos'] as  $value) {
                                     $sarray2[]=$value;
                                   }
                             }
                 $regnoarray[0]['regnos']=$sarray1;
                 $regnoarray[1]['regnos']=$sarray2;
             // } else if ($subcount >3 && $student_strength >=25){
                   } else if($subcount ==1 || $subcount >3 ) {
                      for($k=0;$k<$subcount;$k++)
                      {
                      $temp=array();
                       $temp=$regnoarray[$k]['regnos'];
                       foreach ($temp as  $value) {
                       $sarray1[]=$value;
                       }
                      }
               //  sort($sarray1);
                 $regnoarray[0]['regnos']=array();
                 $regnoarray[0]['regnos']=$sarray1;
                }
           }
             // var_dump($regnoarray);
         // var_dump($regnoarray[0]['regnos']);
               // var_dump($sarray1);
           // var_dump($regnoarray[0]['regnos']);
            //var_dump($regnoarray[1]['regnos']);
          $remaining_arr1=$remaining_arr2=0;
          $inarray=array();
          $temp=array();
          $seating=array();
          $x=0;$y=0;
          $table = '<table class="table table-condesned table-bordered table-responsive"  width="100%" id="slist">';
          $table .= '<tbody>';
         foreach ($rooms as $block => $rid) {
            foreach ($rid as $key =>$current) {
             // echo 'block:'.$block.'room:'.$key.'  total:'.$current.' total_strength:'.$subcount.'</br>';
         $room_info=$this->GM->get_room_info($key);
         $block_id=$room_info['block_id'];
         $block_name=$room_info['block_name'];
         $room_id=$room_info['room_id'];
         $room_name=$room_info['room_name'];
         $rows=$room_info['rows'];
         $columns=$room_info['columns'];
         $strength=$room_info['strength'];
         $sarray1=$sarray2=array();
         $array=$array1=$array2=$array3=$array4=$array5=array();
         $sno=1;$regnos=$snos=array();$filled=0;
         if($subcount>1 && $subcount <=3  && $student_strength >=25){
                 //var_dump($regnoarray[0]['regnos']);
             //  var_dump($regnoarray[1]['regnos']);
                foreach ($regnoarray[0]['regnos'] as  $value) {
                  $sarray1[]=$value;
                }
                foreach ($regnoarray[1]['regnos'] as  $value) {
                  $sarray2[]=$value;
                }
                if(count($sarray1) ==0 || count($sarray2) ==0){
                 // var_dump($sarray1);
                 // var_dump($sarray2);
                  $sarray1=$sarray2=array();
                  foreach ($regnoarray[0]['regnos'] as  $value) {
                    $sarray1[]=$value;
                  }
                  foreach ($regnoarray[1]['regnos'] as  $value) {
                    $sarray1[]=$value;
                  }
                  // if(count($array)!=0){
                  //   foreach ($array as  $value) {
                  //     $sarray1[]=$value;
                  //   }
                  //   $array=array();
                  //   }
                   $regnoarray[1]['regnos']=array();
                 }
                 //  var_dump($regnoarray[0]['regnos']);
                 // var_dump($regnoarray[1]['regnos']);
         for($i=0;$i<$columns;$i++){
           $temp=$sample=$prog=$prog2=array();
           $tempcount=$n=0;  $g=0;
          if(count($sarray1) !=0 && count($sarray2) !=0){
             if($i==0){
               $tslno=$rows;
               $temp=array_slice($sarray1,0,$rows);
                 //var_dump($temp);
               $tempcount=count($temp);
               if($strength==26){
                  $array1[0]['regno']='';
                  $array1[0]['sno']='';
                 }
               if($tempcount==$rows){
                   arsort($temp);
                 // foreach ($temp as $value) {
                 //
                 //    if(strlen($value)==13)
                 //    {
                 //     $branch=substr($value,6,-3);
                 //
                 //    }else{
                 //     $branch=substr($value,2,-3);
                 //    }
                 //     $prog2[$branch][$g]=$value;
                 //
                 //    if (in_array($branch,$prog)) {
                 //    } else {
                 //          array_push($prog,$branch);
                 //     }
                 //     $g++;
                 //   }
                 //   if(count($prog)==1){
                 //
                 //     arsort($temp);
                 //    }else{
                 //      if($prog[0] > $prog[1]){
                 //         ksort($prog2);
                 //     }
                 //
                 //      $temp=array();
                 //        foreach ($prog2 as $key =>$value) {
                 //          arsort($value);
                 //          foreach ($value as $k =>$val) {
                 //
                 //           $temp[]=$val;
                 //          }
                 //          }
                 //    }
                 $filled=$filled+count($temp);
                 $j=1;
                 foreach ($temp as  $value) {
                   $array1[$j]['regno']=$value;
                   $array1[$j]['sno']=$tslno;
                   $tslno=$tslno-1;
                   $sno++;
                   $j++;
                 }
                   $sample=array_diff($sarray1,$temp);
                   if(count($sample) >0){
                     $sarray1=array();
                     foreach ($sample as  $value) {
                       $sarray1[]=$value;
                     }
                   }else{
             				    $sarray1=array();
             				 }
               }else{
                 foreach ($sarray1 as  $value) {
                   $array[]=$value;
                     $filled=$filled+1;
                 }
                 $sarray1=array();
                 }
                 //var_dump($sarray1);
                 $regnoarray[0]['regnos']=$sarray1;
                   $remaining_arr1=count($sarray1);
                 if($remaining_arr1==0){
                   $a=$current - $filled;
                           arsort($array);
                           //echo $remaining_arr2.' '.$filled.' '.$a;
                              if($remaining_arr2 <= $a){
                                 if(count($array1) != $rows){
                                 //  echo $remaining_arr2.' '.$filled.' '.$a;
                                  if($remaining_arr2 <=$rows){
                                   // echo $remaining_arr2.' '.$filled.' '.$a.'jjj';
                                    if($strength==26){
                                       $j=0;
                                      }else{
                                        $j=1;
                                        }
                                  foreach ($sarray2 as  $value) {
                                    $array1[$j]['regno']=$value;
                                    $array1[$j]['sno']=$tslno;
                                    $tslno=$tslno-1;
                                    $j++;
                                    $filled=$filled+1;
                                  }
                                  $sarray2=array();
                                  $regnoarray[1]['regnos']=array();
                                  foreach ($array as  $value) {
                                    $array1[$j]['regno']=$value;
                                    $array1[$j]['sno']=$tslno;
                                   $tslno=$tslno-1;
                                    $j++;
                                    }
                                   // var_dump($array1);
                                   }else{
                                            foreach ($sarray2 as  $value) {
                                              $array[]=$value;
                                              $filled=$filled+1;
                                              }
                                              $sarray2=array();
                                              $regnoarray[1]['regnos']=array();
                                             foreach ($array as  $value) {
                                                $sarray1[]=$value;
                                             }
                                              $temp2=array_slice($sarray1,0,$rows);
                                               $filled=$filled+count($temp2);
                                               if($strength==26){
                                                  $array1[0]['regno']='';
                                                  $array1[0]['sno']='';
                                                 }
                                               $sample2=array_diff($sarray1,$temp2);
                                                 arsort($sample2);
                                               $sarray1=array();
                                               foreach ($sample2 as  $value) {
                                                 $sarray1[]=$value;
                                               }
                                               $regnoarray[0]['regnos']=$sarray1;
                                     }
                                     }else{
                                       foreach ($sarray2 as  $value) {
                                         $sarray1[]=$value;
                                         }
                                       $regnoarray[0]['regnos']=$sarray1;
                                       $sarray2=array();
                                       $regnoarray[1]['regnos']=array();
                                       }
                               }else{
                                  $t=$rows-count($array);
                                  for($m=1;$m<=$t;$m++){
                                    $array1[$m]['regno']='100'.$m;
                                    $array1[$m]['sno']='100'.$m;
                                    }
                                   $j=  $t+1;
                                 foreach ($array as  $value) {
                                   $array1[$j]['regno']=$value;
                                   $array1[$j]['sno']=$tslno;
                                   $tslno=$tslno-1;
                                    $j++;
                                   }
                                 }
                   }
                 // var_dump($sarray1);
                  //var_dump($sarray2);
               }else if($i==1){
                 $temp=array_slice($sarray2,0,$rows);
                 $tempcount=count($temp);
                 if($strength==26){
                   $array2[0]['regno']='';
                   $array2[0]['sno']='';
                   }
                 if($tempcount==$rows){
                   // foreach ($temp as $value) {
                   //
                   //    if(strlen($value)==13)
                   //    {
                   //     $branch=substr($value,6,-3);
                   //
                   //    }else{
                   //     $branch=substr($value,2,-3);
                   //    }
                   //     $prog2[$branch][$g]=$value;
                   //
                   //    if (in_array($branch,$prog)) {
                   //    } else {
                   //          array_push($prog,$branch);
                   //     }
                   //     $g++;
                   //   }
                   //   if(count($prog)==1){
                   //
                   //     arsort($temp);
                   //    }else{
                   //      if($prog[0] > $prog[1]){
                   //         ksort($prog2);
                   //     }
                   //
                   //      $temp=array();
                   //        foreach ($prog2 as $key =>$value) {
                   //          arsort($value);
                   //          foreach ($value as $k =>$val) {
                   //
                   //           $temp[]=$val;
                   //          }
                   //          }
                   //    }
                   $filled=$filled+count($temp);
                   $j=1;
                   foreach ($temp as  $value) {
                     $array2[$j]['regno']=$value;
                     $array2[$j]['sno']=$sno;
                     $sno++;
                     $j++;
                   }
                     $sample=array_diff($sarray2,$temp);
                     if(count($sample) >0){
                       $sarray2=array();
                       foreach ($sample as  $value) {
                         $sarray2[]=$value;
                       }
                     }else{
 								$sarray2=array();
 							 }
                   //  var_dump($sample);
                 }else{
                   foreach ($sarray2 as  $value) {
                   $array[]=$value;
                   $filled=$filled+1;
                   }
                   $sarray2=array();
                   }
                   $regnoarray[1]['regnos']=$sarray2;
                   $remaining_arr2=count($sarray2);
                   if($remaining_arr2==0){
                          $a=$current - $filled;
                               //  arsort($array);
                               //echo $remaining_arr1.' j'.$a.' h'.$filled;
                               if($remaining_arr1 <= $a){
                                    if(count($array2) != $rows){
                                       if($remaining_arr1 <=$rows){
                                         if($strength==26){
                                            $j=0;
                                           }else{
                                             $j=1;
                                             }
                                   foreach ($sarray1 as  $value) {
                                     $array2[$j]['regno']=$value;
                                     $array2[$j]['sno']=$sno++;
                                     $j++;
                                     $filled=$filled+1;
                                   }
                                   $sarray1=array();
                                   $regnoarray[0]['regnos']=array();
                                   foreach ($array as  $value) {
                                     $array2[$j]['regno']=$value;
                                     $array2[$j]['sno']=$sno;
                                     $sno=$sno+1;
                                     $j++;
                                     }
                                     }else{
                                         foreach ($sarray1 as  $value) {
                                           $array[]=$value;
                                           //$filled=$filled+1;
                                           }
                                           $sarray1=array();
                                           foreach ($array as  $value) {
                                              $sarray1[]=$value;
                                           }
                                           $temp2=array_slice($sarray1,0,$rows);
                                              $filled=$filled+count($temp2);
                                              if($strength==26){
                                                $array2[0]['regno']='';
                                                $array2[0]['sno']='';
                                                }
                                                $j=1;
                                                foreach ($temp2 as  $value) {
                                                  $array2[$j]['regno']=$value;
                                                  $array2[$j]['sno']=$sno;
                                                  $sno++;
                                                  $j++;
                                                }
                                            $sample2=array_diff($sarray1,$temp2);
                                              arsort($sample2);
                                            $sarray1=array();
                                            foreach ($sample2 as  $value) {
                                              $sarray1[]=$value;
                                            }
                                            $regnoarray[0]['regnos']=array();
                                            $regnoarray[0]['regnos']=$sarray1;
                                       }
                                       }
                                   // var_dump($array2);
                                }else{
                                  $sno=$sno+1;
                                   $t=$rows-count($array);
                                   for($m=1;$m<=$t;$m++){
                                     $array2[$m]['regno']='100'.$m;
                                     $array2[$m]['sno']='100'.$m;
                                     }
                                    $j=  $t+1;
                                  foreach ($array as  $value) {
                                    $array2[$j]['regno']=$value;
                                    $array2[$j]['sno']=$sno++;
                                     $j++;
                                    }
                                  }
                     }
                 }else if($i==2){
                 //  var_dump($sarray1);
                   //var_dump($sarray2);
                      $n=$sno+$rows-1;
                      if($current==26){
                         $temp=array_slice($sarray1,0,$rows+1);
                         $tempcount=count($temp)-1;
                         //var_dump($array1);
                       //  var_dump($array2);
                         //var_dump($temp);
                     }else{
                           $temp=array_slice($sarray1,0,$rows);
                           $tempcount=count($temp);
                       }
                        //var_dump($temp);
                     if($tempcount==$rows){
                       // foreach ($temp as $value) {
                       //
                       //    if(strlen($value)==13)
                       //    {
                       //     $branch=substr($value,6,-3);
                       //
                       //    }else{
                       //     $branch=substr($value,2,-3);
                       //    }
                       //     $prog2[$branch][$g]=$value;
                       //
                       //    if (in_array($branch,$prog)) {
                       //    } else {
                       //          array_push($prog,$branch);
                       //     }
                       //     $g++;
                       //   }
                       //   if(count($prog)==1){
                       //
                       //     arsort($temp);
                       //    }else{
                       //      if($prog[0] > $prog[1]){
                       //         ksort($prog2);
                       //     }
                       //
                       //      $temp=array();
                       //        foreach ($prog2 as $key =>$value) {
                       //          arsort($value);
                       //          foreach ($value as $k =>$val) {
                       //
                       //           $temp[]=$val;
                       //          }
                       //          }
                       //    }
                         $filled=$filled+count($temp);
                         if($strength==26){
                           if($current==26){
                             $array3[0]['regno']=$temp[0];
                             $array3[0]['sno']=$n+1;
                              unset($temp[0]);
                              unset($regnoarray[0]['regnos'][0]);
                              unset($sarray1[0]);
                              //$n=$n-1;
                             }else{
                               $array3[0]['regno']='';
                               $array3[0]['sno']='';
                               }
                           }
                            $j=1;
                       foreach ($temp as  $value) {
                         $array3[$j]['regno']=$value;
                         $array3[$j]['sno']=$n;
                         $n=$n-1;
                         $j++;
                       }
                         $sample=array_diff($sarray1,$temp);
                         //var_dump($sarray1);
                         //var_dump($temp);
                         if(count($sample) >0){
                           $sarray1=array();
                           foreach ($sample as  $value) {
                             $sarray1[]=$value;
                           }
                         }else{
 								$sarray1=array();
 							 }
                     }else{
                       foreach ($sarray1 as  $value) {
                       $array[]=$value;
                         $filled=$filled+1;
                       }
                       $sarray1=array();
                       }
                               //var_dump($sarray1);
                       $regnoarray[0]['regnos']=$sarray1;
                       $remaining_arr1=count($sarray1);
                     if($remaining_arr1==0){
                       $a=$current - $filled;
                     //  var_dump($array1);
                       //var_dump($array2);
                     //  var_dump($array3);
                       //var_dump($sarray1);
                       //var_dump($sarray2);
                       //var_dump($regnoarray[0]['regnos']);
                         //var_dump($regnoarray[1]['regnos']);
                             if($remaining_arr2 <= $a){
                               //echo $filled.' '.$remaining_arr2.' '.$a;
                                     if($current==26){
                                       $rows2=$rows+1;
                                       }else{
                                           $rows2=$rows;
                                         }
                                       if(count($array3) != $rows2){
                                       //  echo $filled.' '.$remaining_arr2.' '.$a.' '.count($array3).' '.$rows2;
                                     if($remaining_arr2 <=$rows2){
                                       //echo $filled.' '.$remaining_arr2.' '.$a;
                                       //var_dump($sarray2);
                                       if($strength==26){
                                          $j=0;
                                         }else{
                                           $j=1;
                                           }
                                 foreach ($sarray2 as  $value) {
                                   $array3[$j]['regno']=$value;
                                   $array3[$j]['sno']=$n;
                                   $n=$n-1;
                                   $j++;
                                   $filled=$filled+1;
                                 }
                                 $sarray2=array();
                                 $regnoarray[1]['regnos']=array();
                                 foreach ($array as  $value) {
                                   $array3[$j]['regno']=$value;
                                   $array3[$j]['sno']=$n;
                                   $n=$n-1;
                                   $j++;
                                   }
                                  }else{
                                    foreach ($sarray2 as  $value) {
                                      $array[]=$value;
                                     // $filled=$filled+1;
                                      }
                                      $sarray2=array();
                                      $regnoarray[1]['regnos']=array();
                                     foreach ($array as  $value) {
                                        $sarray1[]=$value;
                                     }
                                      if($current==26){
                                         $temp2=array_slice($sarray1,0,$rows+1);
                                     }else{
                                           $temp2=array_slice($sarray1,0,$rows);
                                       }
                                        //var_dump($temp2);
                                       $filled=$filled+count($temp2);
                                       if($strength==26){
                                         if($current==26){
                                           $array3[0]['regno']=$temp2[0];
                                           $array3[0]['sno']=$n+1;
                                            unset($temp2[0]);
                                            unset($regnoarray[0]['regnos'][0]);
                                            unset($sarray1[0]);
                                            //$n=$n-1;
                                           }else{
                                             $array3[0]['regno']='';
                                             $array3[0]['sno']='';
                                             }
                                         }
                                          $j=1;
                                         foreach ($temp2 as  $value) {
                                           $array3[$j]['regno']=$value;
                                           $array3[$j]['sno']=$n;
                                           $n=$n-1;
                                           $j++;
                                         }
                                       $sample2=array_diff($sarray1,$temp2);
                                       arsort($sample2);
                                       $sarray1=array();
                                       foreach ($sample2 as  $value) {
                                         $sarray1[]=$value;
                                       }
                                       $regnoarray[0]['regnos']=$sarray1;
                                     //  var_dump($regnoarray[0]['regnos']);
                                    }
                                 }else{
                                   foreach ($sarray2 as  $value) {
                                     $sarray1[]=$value;
                                     }
                                   $regnoarray[0]['regnos']=$sarray1;
                                   $sarray2=array();
                                   $regnoarray[1]['regnos']=array();
                                   }
                              }else{
                                $n=$sno+count($array)-1;
                                 $t=$rows-count($array);
                                 for($m=1;$m<=$t;$m++){
                                   $array3[$m]['regno']='100'.$m;
                                   $array3[$m]['sno']='100'.$m;
                                   }
                                  $j=  $t+1;
                                foreach ($array as  $value) {
                                  $array3[$j]['regno']=$value;
                                  $array3[$j]['sno']=$n;
                                  $n=$n-1;
                                   $j++;
                                  }
                                }
                       }
                       //  var_dump($sarray1);
                       //  var_dump($sarray2);
                   }else if($i==3){
                       $sno=$sno+$rows;
                       if($strength==26){
                          $temp=array_slice($sarray2,0,$rows+1);
                          $tempcount=count($temp)-1;
                         // $v = $temp[0];
                          //unset($temp[0]);
                       //  $temp[$rows+1] = $v;
                      }else{
                            $temp=array_slice($sarray2,0,$rows);
                            $tempcount=count($temp);
                        }
                       //echo $tempcount.'tytyt'.$rows;
                       //var_dump($temp);
                   //  if($strength==25){
                     //  var_dump($temp);
                       arsort($temp);
                    //}
                   //var_dump($temp);
                       // var_dump($temp);
                       if($tempcount==$rows){
                         // foreach ($temp as $value) {
                         //
                         //    if(strlen($value)==13)
                         //    {
                         //     $branch=substr($value,6,-3);
                         //
                         //    }else{
                         //     $branch=substr($value,2,-3);
                         //    }
                         //     $prog2[$branch][$g]=$value;
                         //
                         //    if (in_array($branch,$prog)) {
                         //    } else {
                         //          array_push($prog,$branch);
                         //     }
                         //     $g++;
                         //   }
                         //   if(count($prog)==1){
                         //
                         //     arsort($temp);
                         //    }else{
                         //      if($prog[0] > $prog[1]){
                         //         ksort($prog2);
                         //     }
                         //
                         //      $temp=array();
                         //        foreach ($prog2 as $key =>$value) {
                         //          arsort($value);
                         //          foreach ($value as $k =>$val) {
                         //
                         //           $temp[]=$val;
                         //          }
                         //          }
                         //    }
                           $filled=$filled+count($temp);
                         if($strength==26){
                           if($current==26){
                               $sno=$sno+1;
                             }
                             $array4[0]['regno']=$temp[$rows];
                             $array4[0]['sno']=$sno;
                            unset($temp[$rows]);
                            unset($regnoarray[1]['regnos'][$rows]);
                             unset($sarray2[$rows]);
                            $sno=$sno+1;
                            //var_dump($temp);
                         //   var_dump($regnoarray[1]['regnos']);
                           }
                             $j=1;
                         foreach ($temp as  $value) {
                           $array4[$j]['regno']=$value;
                           $array4[$j]['sno']=$sno;
                           $j++;
                           $sno++;
                         }
                           $sample=array_diff($sarray2,$temp);
                           if(count($sample) >0){
                             $sarray2=array();
                             foreach ($sample as  $value) {
                               $sarray2[]=$value;
                             }
                           }else{
 								$sarray2=array();
 							 }
                       }else{
                         foreach ($sarray2 as  $value) {
                           $array[]=$value;
                           $filled=$filled+1;
                         }
                         $sarray2=array();
                         }
                         $regnoarray[1]['regnos']=$sarray2;
                         $remaining_arr2=count($sarray2);
                         if($remaining_arr2==0){
                           //var_dump($array);
                           $a=$current - $filled;
                           arsort($array);
                                if($remaining_arr1 <= $a){
                                  if($strength==26){
                                    $rows2=$rows+1;
                                    }else{
                                        $rows2=$rows;
                                      }
                                 if(count($array4) != $rows2){
                                 if($remaining_arr1 <=$rows2){
                                  if($strength==26){
                                     $j=0;
                                    }else{
                                      $j=1;
                                      }
                                 //    var_dump($sarray1);
                                    foreach ($sarray1 as  $value) {
                                      $array4[$j]['regno']=$value;
                                      $array4[$j]['sno']=$sno++;
                                      $j++;
                                      $filled=$filled+1;
                                    }
                                   // var_dump( $array4);
                                    $sarray1=array();
                                    $regnoarray[0]['regnos']=array();
                                    foreach ($array as  $value) {
                                      $array4[$j]['regno']=$value;
                                      $array4[$j]['sno']=$sno;
                                      $sno=$sno+1;
                                      $j++;
                                      }
                                      //var_dump($array4);
                                      }else{
                                        foreach ($sarray1 as  $value) {
                                          $array[]=$value;
                                          //$filled=$filled+1;
                                          }
                                          $sarray1=array();
                                          foreach ($array as  $value) {
                                             $sarray1[]=$value;
                                          }
                                        if($strength==26){
                                             $temp2=array_slice($sarray1,0,$rows+1);
                                         }else{
                                               $temp2=array_slice($sarray1,0,$rows);
                                           }
                                           $filled=$filled+count($temp2);
                                           if($strength==26){
                                             if($current==26){
                                                 $sno=$sno+1;
                                               }
                                               $array4[0]['regno']=$temp2[$rows];
                                               $array4[0]['sno']=$sno;
                                              unset($temp2[$rows]);
                                              unset($regnoarray[0]['regnos'][$rows]);
                                               unset($sarray1[$rows]);
                                              $sno=$sno+1;
                                              //var_dump($temp);
                                           //   var_dump($regnoarray[1]['regnos']);
                                             }
                                               $j=1;
                                           foreach ($temp2 as  $value) {
                                             $array4[$j]['regno']=$value;
                                             $array4[$j]['sno']=$sno;
                                             $j++;
                                             $sno++;
                                           }
                                           $sample2=array_diff($sarray1,$temp2);
                                             arsort($sample2);
                                           $sarray1=array();
                                           foreach ($sample2 as  $value) {
                                             $sarray1[]=$value;
                                           }
                                           $regnoarray[0]['regnos']=array();
                                           $regnoarray[0]['regnos']=$sarray1;
                                        }
                                       }
                                 }else{
                                   $sno=$sno+1;
                                    $t=$rows-count($array);
                                    for($m=1;$m<=$t;$m++){
                                      $array4[$m]['regno']='100'.$m;
                                      $array4[$m]['sno']='100'.$m;
                                      }
                                     $j=  $t+1;
                                   foreach ($array as  $value) {
                                     $array4[$j]['regno']=$value;
                                     $array4[$j]['sno']=$sno++;
                                      $j++;
                                     }
                                   }
                           }
                         //  var_dump($sarray1);
                           //var_dump($sarray2);
                     }else if($i==4){
                        $n=$sno+$rows-1;
                            $temp=array_slice($sarray1,0,$rows);
                            arsort($temp);
                           $tempcount=count($temp);
                            if($tempcount==$rows){
                              // foreach ($temp as $value) {
                              //
                              //    if(strlen($value)==13)
                              //    {
                              //     $branch=substr($value,6,-3);
                              //
                              //    }else{
                              //     $branch=substr($value,2,-3);
                              //    }
                              //     $prog2[$branch][$g]=$value;
                              //
                              //    if (in_array($branch,$prog)) {
                              //    } else {
                              //          array_push($prog,$branch);
                              //     }
                              //     $g++;
                              //   }
                              //   if(count($prog)==1){
                              //
                              //     arsort($temp);
                              //    }else{
                              //      if($prog[0] > $prog[1]){
                              //         ksort($prog2);
                              //     }
                              //
                              //      $temp=array();
                              //        foreach ($prog2 as $key =>$value) {
                              //          arsort($value);
                              //          foreach ($value as $k =>$val) {
                              //
                              //           $temp[]=$val;
                              //          }
                              //          }
                              //    }
                                $filled=$filled+count($temp);
                               $j=1;
                              foreach ($temp as  $value) {
                                $array5[$j]['regno']=$value;
                                $array5[$j]['sno']=$n;
                                $j++;
                               $n=$n-1;
                              }
                                $sample=array_diff($sarray1,$temp);
                                if(count($sample) >0){
                                  $sarray1=array();
                                  foreach ($sample as  $value) {
                                    $sarray1[]=$value;
                                  }
                                }else{
 								$sarray1=array();
 							 }
                            }else{
                             // echo 'jjhjh';
                              foreach ($sarray1 as  $value) {
                                $array[]=$value;
                                $filled=$filled+1;
                              }
                              $sarray1=array();
                              }
                              $regnoarray[0]['regnos']=$sarray1;
                              $remaining_arr1=count($sarray1);
                            if($remaining_arr1==0){
                              $a=$current - $filled;
                               arsort($array);
                               //echo $filled.' '.$a.' '.$remaining_arr2;
                               if($remaining_arr2 <= $a){
                                 if(count($array5) != $rows){
                                 if($remaining_arr2 <=$rows){
                                   $j=1;
                                   foreach ($sarray2 as  $value) {
                                     $array5[$j]['regno']=$value;
                                     $array5[$j]['sno']=$n;
                                     $n=$n-1;
                                     $j++;
                                     $filled=$filled+1;
                                   }
                                   $sarray2=array();
                                   $regnoarray[1]['regnos']=array();
                                   foreach ($array as  $value) {
                                     $array5[$j]['regno']=$value;
                                     $array5[$j]['sno']=$n;
                                     $n=$n-1;
                                     $j++;
                                     }
                                   }else{
                                       foreach ($sarray2 as  $value) {
                                         $array[]=$value;
                                       //  $filled=$filled+1;
                                         }
                                         $sarray2=array();
                                         $regnoarray[1]['regnos']=array();
                                        foreach ($array as  $value) {
                                           $sarray1[]=$value;
                                        }
                                          $temp2=array_slice($sarray1,0,$rows);
                                          $filled=$filled+count($temp2);
                                          $j=1;
                                         foreach ($temp2 as  $value) {
                                           $array5[$j]['regno']=$value;
                                           $array5[$j]['sno']=$n;
                                           $j++;
                                          $n=$n-1;
                                         }
                                          $sample2=array_diff($sarray1,$temp2);
                                            arsort($sample2);
                                          $sarray1=array();
                                          foreach ($sample2 as  $value) {
                                            $sarray1[]=$value;
                                          }
                                          $regnoarray[0]['regnos']=$sarray1;
                                     }
                                     }else{
                                       foreach ($sarray2 as  $value) {
                                         $sarray1[]=$value;
                                         }
                                       $regnoarray[0]['regnos']=$sarray1;
                                       $sarray2=array();
                                       $regnoarray[1]['regnos']=array();
                                       }
                                     //var_dump($array5);
   //echo $remaining_arr1.' j'.$a.' h'.$filled.'   '.$current;
                                }else{
                                  $n=$sno+count($array)-1;
                                   $t=$rows-count($array);
                                   for($m=1;$m<=$t;$m++){
                                     $array5[$m]['regno']='100'.$m;
                                     $array5[$m]['sno']='100'.$m;
                                     }
                                    $j=  $t+1;
                                  foreach ($array as  $value) {
                                    $array5[$j]['regno']=$value;
                                    $array5[$j]['sno']=$n;
                                    $n=$n-1;
                                     $j++;
                                    }
                                  }
                              }
                               // var_dump($sarray1);
                               // var_dump($sarray2);
                       }
                        //var_dump($sarray1);
                        //var_dump($sarray2);
                   }else{
                    //var_dump($regnoarray[0]['regnos']);
                   // var_dump($regnoarray[1]['regnos']);
                 //  var_dump($array1);
                 // var_dump($array2);
                 //  var_dump($array3);
                 // var_dump($sarray2);
                        if($i==0){
                          $tslno=$rows;
                          $temp=array_slice($sarray1,0,$rows);
                          $tempcount=count($temp);
                          if($strength==26){
                             $array1[0]['regno']='';
                             $array1[0]['sno']='';
                            }
                          if($tempcount==$rows){
                             arsort($temp);
                             $filled=$filled+count($temp);
                            $j=1;
                            foreach ($temp as  $value) {
                              $array1[$j]['regno']=$value;
                              $array1[$j]['sno']=$tslno;
                              $tslno=$tslno-1;
                              $sno++;
                              $j++;
                            }
                              $sample=array_diff($sarray1,$temp);
                              if(count($sample) >0){
                                $sarray1=array();
                                foreach ($sample as  $value) {
                                  $sarray1[]=$value;
                                }
                              }else{
 								$sarray1=array();
 							 }
                          }else{
                            $j=$rows;
                            foreach ($sarray1 as  $value) {
                              $array1[$j]['regno']=$value;
                              $array1[$j]['sno']=$sno;
                           //   $array1[$j]['sno']=$tslno;
                             // $tslno=$tslno-1;
                              $sno++;
                              $j--;
                               $filled=$filled+1;
                            }
                            $sarray1=array();
                            }
                            $regnoarray[0]['regnos']=$sarray1;
                          }else if($i==1){
                            $temp=array_slice($sarray1,0,$rows);
                            $tempcount=count($temp);
                            if($strength==26){
                              $array2[0]['regno']='';
                              $array2[0]['sno']='';
                              }
                            if($tempcount==$rows){
                               $filled=$filled+count($temp);
                              $j=1;
                              foreach ($temp as  $value) {
                                $array2[$j]['regno']=$value;
                                $array2[$j]['sno']=$sno;
                                $sno++;
                                $j++;
                              }
                                $sample=array_diff($sarray1,$temp);
                                if(count($sample) >0){
                                  $sarray1=array();
                                  foreach ($sample as  $value) {
                                    $sarray1[]=$value;
                                  }
                                }else{
 								$sarray1=array();
 							 }
                            }else{
                              $j=1;
                              foreach ($sarray1 as  $value) {
                                $array2[$j]['regno']=$value;
                                $array2[$j]['sno']=$sno;
                                $j++;
                              $sno++;
                               $filled=$filled+1;
                              }
                              $sarray1=array();
                              }
                              $regnoarray[0]['regnos']=$sarray1;
                            }else if($i==2){
                                 $n=$sno+$rows-1;
                                 if($current==26){
                                    $temp=array_slice($sarray1,0,$rows+1);
                                    $tempcount=count($temp)-1;
                                }else{
                                      $temp=array_slice($sarray1,0,$rows);
                                      $tempcount=count($temp);
                                  }
                                if($tempcount==$rows){
                                      arsort($temp);
                                   $filled=$filled+count($temp);
                                  if($strength==26){
                                    if($current==26){
                                      $array3[0]['regno']=$temp[0];
                                      $array3[0]['sno']=$n+1;
                                       unset($temp[0]);
                                       unset($regnoarray[0]['regnos'][0]);
                                        unset($sarray1[0]);
                                       //$n=$n-1;
                                      }else{
                                        $array3[0]['regno']='';
                                        $array3[0]['sno']='';
                                        }
                                    }
                                       $j=1;
                                  foreach ($temp as  $value) {
                                    $array3[$j]['regno']=$value;
                                    $array3[$j]['sno']=$n;
                                    $n=$n-1;
                                    $j++;
                                  }
                                    $sample=array_diff($sarray1,$temp);
                                    if(count($sample) >0){
                                      $sarray1=array();
                                      foreach ($sample as  $value) {
                                        $sarray1[]=$value;
                                      }
                                    }else{
 								$sarray1=array();
 							 }
                                }else{
                                 // var_dump($sarray1);
                                    $n=$sno;
                                  $j=$rows;
                                  foreach ($sarray1 as  $value) {
                                    $array3[$j]['regno']=$value;
                                    $array3[$j]['sno']=$n;
                                    $n=$n+1;
                                    $j--;
                                     $filled=$filled+1;
                                  }
                                  $sarray1=array();
                                  }
                                  $regnoarray[0]['regnos']=$sarray1;
                                   // var_dump($sarray1);
                              }else if($i==3){
                                  $sno=$sno+$rows;
                                  if($strength==26){
                                     $temp=array_slice($sarray1,0,$rows+1);
                                     $tempcount=count($temp)-1;
                                 }else{
                                       $temp=array_slice($sarray1,0,$rows);
                                       $tempcount=count($temp);
                                   }
                                  //echo $tempcount.'tytyt'.$rows;
                                  //var_dump($temp);
                               // if($strength==25){
                                 // arsort($temp);
                               //   }
                                  if($tempcount==$rows){
                                     $filled=$filled+count($temp);
                                    if($strength==26){
                                      if($current==26){
                                          $sno=$sno+1;
                                        }
                                     $array4[0]['regno']=$temp[0];
                                     $array4[0]['sno']=$sno;
                                             //  echo $temp[0].'tytyt'.$regnoarray[0]['regnos'][0];
                                      unset($temp[0]);
                                      unset($regnoarray[0]['regnos'][0]);
                                      unset($sarray1[0]);
                                       $sno=$sno+1;
                                       //var_dump($temp);
                                     //var_dump($regnoarray[0]['regnos']);
                                      }
                                        $j=1;
                                    foreach ($temp as  $value) {
                                      $array4[$j]['regno']=$value;
                                      $array4[$j]['sno']=$sno;
                                      $j++;
                                      $sno++;
                                    }
                                      //var_dump($temp);
                                      //var_dump($sarray1);
                                      $sample=array_diff($sarray1,$temp);
                                      if(count($sample) >0){
                                        $sarray1=array();
                                        foreach ($sample as  $value) {
                                          $sarray1[]=$value;
                                        }
                                      }else{
 								        $sarray1=array();
 							          }
                                     //var_dump($sarray1);
                                  }else{
                                    $j=1;
                                    foreach ($sarray1 as  $value) {
                                      $array4[$j]['regno']=$value;
                                      $array4[$j]['sno']=$sno;
                                      $j++;
                                    $sno++;
                                     $filled=$filled+1;
                                    }
                                    $sarray1=array();
                                    }
                                    $regnoarray[0]['regnos']=$sarray1;
                                }else if($i==4){
                                   $n=$sno+$rows-1;
                                       $temp=array_slice($sarray1,0,$rows);
                                      $tempcount=count($temp);
                                       if($tempcount==$rows){
                                         arsort($temp);
                                          $filled=$filled+count($temp);
                                          $j=1;
                                         foreach ($temp as  $value) {
                                           $array5[$j]['regno']=$value;
                                           $array5[$j]['sno']=$n;
                                           $j++;
                                          $n=$n-1;
                                         }
                                           $sample=array_diff($sarray1,$temp);
                                           if(count($sample) >0){
                                             $sarray1=array();
                                             foreach ($sample as  $value) {
                                               $sarray1[]=$value;
                                             }
                                           }else{
 								             $sarray1=array();
 							                }
                                       }else{
                                         $j=$rows;
                                         $n=$sno;
                                         foreach ($sarray1 as  $value) {
                                           $array5[$j]['regno']=$value;
                                           $array5[$j]['sno']=$n;
                                           $j--;
                                             $n=$n-1;
                                              $filled=$filled+1;
                                         }
                                         $sarray1=array();
                                         }
                                         $regnoarray[0]['regnos']=$sarray1;
                                  }
                     }
               }
             //  var_dump($array1);
               //var_dump($array2);
              //var_dump($array3);
           //  var_dump($array4);
           }else {
                 foreach ($regnoarray[0]['regnos'] as  $value) {
                   $sarray1[]=$value;
                 }
                   //var_dump($regnoarray[0]['regnos']);
                 for($i=0;$i<$columns;$i++){
                   $temp=$sample=array();
                   $tempcount=$n=0;
                   ///var_dump($regnoarray[0]['regnos']);
                 //   var_dump($regnoarray[1]['regnos']);
                 //  var_dump($array1);
                 // var_dump($array2);
                 //  var_dump($array3);
                 // var_dump($sarray2);
                        if($i==0){
                          $tslno=$rows;
                          $temp=array_slice($sarray1,0,$rows);
                          $tempcount=count($temp);
                          if($strength==26){
                             $array1[0]['regno']='';
                             $array1[0]['sno']='';
                            }
                          if($tempcount==$rows){
 							//  echo  $tempcount.'tytty';
                             arsort($temp);
                             $filled=$filled+count($temp);
 							//echo  $tempcount.' '.$filled;
                            $j=1;
                            foreach ($temp as  $value) {
                              $array1[$j]['regno']=$value;
                              $array1[$j]['sno']=$tslno;
                              $tslno=$tslno-1;
                              $sno++;
                              $j++;
                            }
                              $sample=array_diff($sarray1,$temp);
 							 //var_dump($sample);
                              if(count($sample) >0){
                                $sarray1=array();
                                foreach ($sample as  $value) {
                                  $sarray1[]=$value;
                                }
                              }else{
 								$sarray1=array();
 							 }
                          }else{
                           // var_dump( $sarray1);
                            $j=$rows;
                            foreach ($sarray1 as  $value) {
                              $array1[$j]['regno']=$value;
                              $array1[$j]['sno']=$sno;
                             // $array1[$j]['sno']=$tslno; //previous
                             // $tslno=$tslno-1;
                              $sno++;
                              $j--;
                               $filled=$filled+1;
                            }
                            $sarray1=array();
                            }
                            $regnoarray[0]['regnos']=$sarray1;
                           // var_dump( $regnoarray[0]['regnos']);
                          }else if($i==1){
                         // var_dump( $sarray1);
                            $temp=array_slice($sarray1,0,$rows);
                            $tempcount=count($temp);
                            if($strength==26){
                              $array2[0]['regno']='';
                              $array2[0]['sno']='';
                              }
                            if($tempcount==$rows){
                               $filled=$filled+count($temp);
                              $j=1;
                              foreach ($temp as  $value) {
                                $array2[$j]['regno']=$value;
                                $array2[$j]['sno']=$sno;
                                $sno++;
                                $j++;
                              }
                                $sample=array_diff($sarray1,$temp);
                                if(count($sample) >0){
                                  $sarray1=array();
                                  foreach ($sample as  $value) {
                                    $sarray1[]=$value;
                                  }
                                }else{
 								$sarray1=array();
 							 }
                            }else{
                              $j=1;
                              foreach ($sarray1 as  $value) {
                                $array2[$j]['regno']=$value;
                                $array2[$j]['sno']=$sno;
                                $j++;
                              $sno++;
                               $filled=$filled+1;
                              }
                              $sarray1=array();
                              }
                              $regnoarray[0]['regnos']=$sarray1;
                            }else if($i==2){
                             //  var_dump( $sarray1);
                                 $n=$sno+$rows-1;
                                 if($current==26){
                                    $temp=array_slice($sarray1,0,$rows+1);
                                    $tempcount=count($temp)-1;
                                }else{
                                      $temp=array_slice($sarray1,0,$rows);
                                      $tempcount=count($temp);
                                  }
                                if($tempcount==$rows){
                                      arsort($temp);
                                   $filled=$filled+count($temp);
                                  if($strength==26){
                                    if($current==26){
                                      $array3[0]['regno']=$temp[0];
                                      $array3[0]['sno']=$n+1;
                                       unset($temp[0]);
                                       unset($regnoarray[0]['regnos'][0]);
                                        unset($sarray1[0]);
                                       //$n=$n-1;
                                      }else{
                                        $array3[0]['regno']='';
                                        $array3[0]['sno']='';
                                        }
                                    }
                                       $j=1;
                                  foreach ($temp as  $value) {
                                    $array3[$j]['regno']=$value;
                                    $array3[$j]['sno']=$n;
                                    $n=$n-1;
                                    $j++;
                                  }
                                    $sample=array_diff($sarray1,$temp);
                                    if(count($sample) >0){
                                      $sarray1=array();
                                      foreach ($sample as  $value) {
                                        $sarray1[]=$value;
                                      }
                                    }else{
 								$sarray1=array();
 							       }
                                }else{
                                 // var_dump($sarray1);
                                    $n=$sno;
                                  $j=$rows;
                                  foreach ($sarray1 as  $value) {
                                    $array3[$j]['regno']=$value;
                                    $array3[$j]['sno']=$n;
                                    $n=$n+1;
                                    $j--;
                                     $filled=$filled+1;
                                  }
                                  $sarray1=array();
                                  }
                                  $regnoarray[0]['regnos']=$sarray1;
                                   // var_dump($sarray1);
                              }else if($i==3){
                                  $sno=$sno+$rows;
                                  if($strength==26){
                                     $temp=array_slice($sarray1,0,$rows+1);
                                     $tempcount=count($temp)-1;
                                 }else{
                                       $temp=array_slice($sarray1,0,$rows);
                                       $tempcount=count($temp);
                                   }
                                  //echo $tempcount.'tytyt'.$rows;
                                  //var_dump($temp);
                               // if($strength==25){
                                 // arsort($temp);
                               //   }
                                  if($tempcount==$rows){
                                     $filled=$filled+count($temp);
                                    if($strength==26){
                                      if($current==26){
                                          $sno=$sno+1;
                                        }
                                     $array4[0]['regno']=$temp[0];
                                     $array4[0]['sno']=$sno;
                                             //  echo $temp[0].'tytyt'.$regnoarray[0]['regnos'][0];
                                      unset($temp[0]);
                                      unset($regnoarray[0]['regnos'][0]);
                                      unset($sarray1[0]);
                                       $sno=$sno+1;
                                       //var_dump($temp);
                                     //var_dump($regnoarray[0]['regnos']);
                                      }
                                        $j=1;
                                    foreach ($temp as  $value) {
                                      $array4[$j]['regno']=$value;
                                      $array4[$j]['sno']=$sno;
                                      $j++;
                                      $sno++;
                                    }
                                      //var_dump($temp);
                                      //var_dump($sarray1);
                                      $sample=array_diff($sarray1,$temp);
                                      if(count($sample) >0){
                                        $sarray1=array();
                                        foreach ($sample as  $value) {
                                          $sarray1[]=$value;
                                        }
                                      }else{
 								       $sarray1=array();
 							           }
                                     //var_dump($sarray1);
                                  }else{
                                    $j=1;
                                    foreach ($sarray1 as  $value) {
                                      $array4[$j]['regno']=$value;
                                      $array4[$j]['sno']=$sno;
                                      $j++;
                                    $sno++;
                                     $filled=$filled+1;
                                    }
                                    $sarray1=array();
                                    }
                                    $regnoarray[0]['regnos']=$sarray1;
                                }else if($i==4){
                                   $n=$sno+$rows-1;
                                       $temp=array_slice($sarray1,0,$rows);
                                      $tempcount=count($temp);
                                       if($tempcount==$rows){
                                         arsort($temp);
                                          $filled=$filled+count($temp);
                                          $j=1;
                                         foreach ($temp as  $value) {
                                           $array5[$j]['regno']=$value;
                                           $array5[$j]['sno']=$n;
                                           $j++;
                                          $n=$n-1;
                                         }
                                           $sample=array_diff($sarray1,$temp);
                                           if(count($sample) >0){
                                             $sarray1=array();
                                             foreach ($sample as  $value) {
                                               $sarray1[]=$value;
                                             }
                                           }else{
 								            $sarray1=array();
 							               }
                                       }else{
                                         $j=$rows;
                                         $n=$sno;
                                         foreach ($sarray1 as  $value) {
                                           $array5[$j]['regno']=$value;
                                           $array5[$j]['sno']=$n;
                                           $j--;
                                             $n=$n-1;
                                              $filled=$filled+1;
                                         }
                                         $sarray1=array();
                                         }
                                         $regnoarray[0]['regnos']=$sarray1;
                                  }
                          }
             }
           //var_dump($array1);
           //var_dump($array2);
           //var_dump($array3);
           //var_dump($array4);
           //var_dump($array5);
 if($strength==25){
   //echo count($array1).' '.count($array2).' '.count($array3).' '.count($array4).' '.count($array5).'</br>';
 // if(count($array1)==$rows && count($array2)==$rows && count($array3)==$rows && count($array4)==$rows && count($array5)==$rows){
   for($j=1;$j<=$rows;$j++){
               if(isset($array1[$j]['regno']) && isset($array1[$j]['sno'])){
                 $regnos[]=$array1[$j]['regno'];
                 $snos[]=$array1[$j]['sno'];
                 }else{
                   $regnos[]='200'.$j;
                   $snos[]='200'.$j;
                   }
               if(isset($array2[$j]['regno']) && isset($array2[$j]['sno'])){
                 $regnos[]=$array2[$j]['regno'];
                 $snos[]=$array2[$j]['sno'];
                 }else{
                   $regnos[]='300'.$j;
                   $snos[]='300'.$j;
                   }
               if(isset($array3[$j]['regno']) && isset($array3[$j]['sno'])){
                     $regnos[]=$array3[$j]['regno'];
                     $snos[]=$array3[$j]['sno'];
                     }else{
                       $regnos[]='400'.$j;
                       $snos[]='400'.$j;
                 }
               if(isset($array4[$j]['regno']) && isset($array4[$j]['sno'])){
                     $regnos[]=$array4[$j]['regno'];
                     $snos[]=$array4[$j]['sno'];
                     }else{
                       $regnos[]='500'.$j;
                       $snos[]='500'.$j;
                 }
                 if(isset($array5[$j]['regno']) && isset($array5[$j]['sno'])){
                       $regnos[]=$array5[$j]['regno'];
                       $snos[]=$array5[$j]['sno'];
                       }else{
                         $regnos[]='600'.$j;
                         $snos[]='600'.$j;
                   }
     }
 //var_dump($regnos);
 //var_dump($snos);
   }else if($strength==26){
   //  echo count($array1).' '.count($array2).' '.count($array3).' '.count($array4).' '.count($array5).'</br>';
       //if(count($array1)==$rows+1 && count($array2)==$rows+1 && count($array3)==$rows+1 && count($array4)==$rows+1 ){
         for($j=0;$j<=$rows;$j++){
           if(isset($array1[$j]['regno']) && isset($array1[$j]['sno'])){
             $regnos[]=$array1[$j]['regno'];
             $snos[]=$array1[$j]['sno'];
             }else{
               $regnos[]='200'.$j;
               $snos[]='200'.$j;
               }
           if(isset($array2[$j]['regno']) && isset($array2[$j]['sno'])){
             $regnos[]=$array2[$j]['regno'];
             $snos[]=$array2[$j]['sno'];
             }else{
               $regnos[]='300'.$j;
               $snos[]='300'.$j;
               }
           if(isset($array3[$j]['regno']) && isset($array3[$j]['sno'])){
                 $regnos[]=$array3[$j]['regno'];
                 $snos[]=$array3[$j]['sno'];
                 }else{
                   $regnos[]='400'.$j;
                   $snos[]='400'.$j;
             }
           if(isset($array4[$j]['regno']) && isset($array4[$j]['sno'])){
                 $regnos[]=$array4[$j]['regno'];
                 $snos[]=$array4[$j]['sno'];
                 }else{
                   $regnos[]='500'.$j;
                   $snos[]='500'.$j;
             }
           }
       // }
     }
  //var_dump($regnos);
 //var_dump($snos);
   if(count($sarray1) !=0 && count($sarray2) !=0){
   $temp_arr1=$temp_arr2=array();
   foreach ($regnoarray[0]['regnos'] as  $value) {
   $temp_arr1[]=$value;
   }
   foreach ($regnoarray[1]['regnos'] as  $value) {
   $temp_arr2[]=$value;
   }
   $regnoarray[0]['regnos']=$regnoarray[1]['regnos']=array();
   $regnoarray[0]['regnos']=$temp_arr2;
   $regnoarray[1]['regnos']=$temp_arr1;
 //  var_dump($sarray1);
 //  var_dump($sarray2);
   }
   $clm=$columns*2;
   $table.='<tr  style="text-align:center;color:white;background-color:#3498db;font-weight:bold;"  ><td colspan="'.$clm.'">'.$room_name.'</td></tr>';
    $table.='<tr  style="text-align:center;color:white;background-color:#00bc8c;font-weight:bold;" >';
   for($j=0;$j<$columns;$j++){
         $table.='<td>Seat No</td>';
          $table.='<td>Register No</td>';
     }
      $table.=  '</tr>';
            if($strength==25){
              for($i=0;$i<$rows;$i++){
                  $temp_regno=$temp_sno=$temp_array=$sample1=$sample2=array();
                $temp_regno=array_slice($regnos,0,$columns);
                $temp_sno=array_slice($snos,0,$columns);
                 $table.='<tr style="text-align:center">';
                   for($j=0;$j <$columns;$j++){
                     if(isset($temp_sno[$j]) && strlen($temp_sno[$j])!=4)
                     {
                      $slno=$temp_sno[$j];
                    }else{
                      $slno='';
                      }
                      if(isset($temp_regno[$j])&& strlen($temp_regno[$j])!=4)
                      {
                       $regno=$temp_regno[$j];
                     }else{
                       $regno='';
                       }
                       if($regno !=''){
                         $inarray[$x]['register_no']=$regno;
                         $inarray[$x]['subject_code']=$subjects[$regno]['subject_code'];
                         $inarray[$x]['block_id']=$block;
                         $inarray[$x]['room_id']=$key;
                         $inarray[$x]['seat_no']=$slno;
                         $inarray[$x]['row']=$i+1;
                         $inarray[$x]['col']=$j+1;
                         $inarray[$x]['exam_date']=$examdate;
                         $inarray[$x]['session']=$session;
                         $inarray[$x]['cycle']=$cycle;
                        $inarray[$x]['time']=date("d-m-Y h:i:sa");
                         $x++;
                         }
                     $table.='<td style="background-color:#fff0e8;font-weight:bold">'.$slno.'</td>';
                     if(isset($subjects[$regno]['subject_code']))
                     {
                       $table.='<td style="background-color:#e6fbf6;font-weight:bold">'.$regno.'<br>'.'('.$subjects[$regno]['subject_code'].')'.'</td>';
                     }else{
                       $table.='<td style="background-color:#e6fbf6;font-weight:bold">'.$regno.'</td>';
                       }
                   }
                $table.='</tr>';
                $sample1=array_diff($regnos,$temp_regno);
                $regnos=array();
                foreach ($sample1 as  $value) {
                  $regnos[]=$value;
                }
                $sample2=array_diff($snos,$temp_sno);
                $snos=array();
                foreach ($sample2 as  $value) {
                  $snos[]=$value;
                }
                }
            }else if($strength==26){
               //var_dump($snos);
                for($i=0;$i<=$rows;$i++){
                 //  var_dump($regnos);
                    $temp_regno=$temp_sno=$temp_array=$sample1=$sample2=array();
                      $temp_regno=array_slice($regnos,0,$columns);
                      $temp_sno=array_slice($snos,0,$columns);
                     // var_dump( $temp_regno);
                   $table.='<tr style="text-align:center">';
                     for($j=0;$j <$columns;$j++){
                       if(isset($temp_sno[$j]) && strlen($temp_sno[$j])!=4)
                       {
                        $slno=$temp_sno[$j];
                      }else{
                        $slno='';
                        }
                        if(isset($temp_regno[$j])&& strlen($temp_regno[$j])!=4)
                        {
                         $regno=$temp_regno[$j];
                       //  echo $regno.'</br>';
                       }else{
                         $regno='';
                         }
                         if($regno !=''){
                           $inarray[$x]['register_no']=$regno;
                           $inarray[$x]['subject_code']=$subjects[$regno]['subject_code'];
                           $inarray[$x]['block_id']=$block;
                           $inarray[$x]['room_id']=$key;
                           $inarray[$x]['seat_no']=$slno;
                           $inarray[$x]['row']=$i+1;
                           $inarray[$x]['col']=$j+1;
                           $inarray[$x]['exam_date']=$examdate;
                           $inarray[$x]['session']=$session;
                           $inarray[$x]['cycle']=$cycle;
                           $inarray[$x]['time']=date("d-m-Y h:i:sa");
                           $x++;
                           }
                       $table.='<td style="background-color:#fff0e8;font-weight:bold">'.$slno.'</td>';
                         if(isset($subjects[$regno]['subject_code']))
                         {
                         $table.='<td style="background-color:#e6fbf6;font-weight:bold">'.$regno.'<br>'.'('.$subjects[$regno]['subject_code'].')'.'</td>';
                         }else{
                         $table.='<td style="background-color:#e6fbf6;font-weight:bold">'.$regno.'</td>';
                         }
                     }
                  $table.='</tr>';
                  $sample1=array_diff($regnos,$temp_regno);
                  $regnos=array();
                  foreach ($sample1 as  $value) {
                    $regnos[]=$value;
                  }
                  $sample2=array_diff($snos,$temp_sno);
                  $snos=array();
                  foreach ($sample2 as  $value) {
                    $snos[]=$value;
                  }
                  }
            }
                $room_filled[$y]['block_id']=$block;
                $room_filled[$y]['room_id']=$key;
                $room_filled[$y]['exam_date']=$examdate;
                $room_filled[$y]['session']=$session;
                $room_filled[$y]['cycle']=$cycle;
                 $room_filled[$y]['status']=0;
                 $y++;
              $total_filled=$total_filled+$filled;
              $table.='<tr  style="text-align:center;color:white;background-color:#007bff;font-weight:bold;">';
           for($j=0;$j<$columns;$j++){
              switch($j){
                case 0: $r='ROW I';break;
                case 1: $r='ROW II';break;
                case 2: $r='ROW III';break;
                case 3: $r='ROW IV';break;
                case 4: $r='ROW V';break;
                }
                $table.='<td colspan=2> '.$r.'</td>';
             }
              $table.=  '</tr>';
           }
          }
          //  $table.='<tr>';
          //  $table.='<td  colspan="'.$clm.'"><button class="btn btn-success confirm">CONFIRM</button>';
          //  $table.='</td>';
          // $table.='</tr>';
          $table.='</tbody';
          $table.='</table>';
       //   var_dump($inarray);
       // $rarr=array();
       // $sdata=array('exam_date'=>$value['exam_date'],'session'=>$value['session'],'status'=>0);
       // $this->db->select('*');
       // $this->db->where($sdata);
       // $query=$this->db->get('room_filled');
       // if($query->num_rows()>0){
       //   $m=0;
       //   foreach ($query->result as $row ) {
       //      $rarr[$m]['block_id']=$row->block_id;
       //      $rarr[$m]['room_id']=$row->room_id;
       //      $m++;
       //   }
       // }
       $sdata=array('block_id'=>$block,'exam_date'=>$examdate,'session'=>$session,'status'=>0);
       $this->db->where($sdata);
       $this->db->delete('room_filled');
        $delarr=array();
       foreach ($room_filled as $key => $value) {
          $delarr[]=$value['room_id'];
       //  var_dump($value);
           $sdata=array('block_id'=>$value['block_id'],'room_id'=>$value['room_id'],'exam_date'=>$value['exam_date'],'session'=>$value['session']);
           $this->db->select('*');
           $this->db->where($sdata);
           $query=$this->db->get('room_filled');
           if($query->num_rows()==1){
           }else{
               $this->db->insert('room_filled',$value);
           }
       }
       $rarr=array();
       $this->db->select('*');
       $this->db->where(array('block_id'=>$block,'status'=>1));
       $query=$this->db->get('room_filled');
       if($query->num_rows() >0){
         foreach ($query->result() as $row ) {
           $rarr[]=$row->room_id;
           }
       }


          $sdata=array('block_id'=>$block,'exam_date'=>$examdate,'session'=>$session);
          $this->db->where($sdata);
          if(count($rarr) >0){
           $this->db->where_not_in('room_id',$rarr);
            }
          $this->db->delete('seatings');

          $remaining=$total-$total_filled;
          //var_dump($inarray);
          $this->session->unset_userdata('seatingsnos');
          $this->session->set_userdata('seatingsnos',$inarray);
        //  var_dump($this->session->userdata('seatingsnos'));
         return array("result"=>true,'remaining'=>$remaining,'filled'=>$total_filled,'rooms'=>$delarr,'msg'=>$table);
 }
public function confirm_rooms($cycle,$examdate,$session,$rooms){
//var_dump($inarray);
$inarray=$this->session->userdata('seatingsnos');
  foreach ($inarray as $key => $value) {
    $sdata=array('register_no'=>$value['register_no'],'subject_code'=>$value['subject_code'],'exam_date'=>$value['exam_date'],'session'=>$value['session']);
    $udata=array('block_id'=>$value['block_id'],'room_id'=>$value['room_id'],'seat_no'=>$value['seat_no'],'row'=>$value['row'],'col'=>$value['col'],'time'=>$value['time']);
    $this->db->select('*');
    $this->db->where($sdata);
    $query=$this->db->get('seatings');
    if($query->num_rows()==1){
        $this->db->set($udata);
        $this->db->where($sdata);
        $this->db->update('seatings');
    }else{
        $this->db->insert('seatings',$value);
    }
  }
    $data=array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
     $this->db->set('status',1);
     $this->db->where($data);
     $this->db->where_in('room_id',explode(",",$rooms));
     $this->db->update('room_filled');
     $this->db->trans_complete();
      if ($this->db->trans_status() == FALSE)
      {
          return array('result'=>false,'msg'=>'Failed to Confirm!');
      }else{
        return array('result'=>true,'msg'=>'Rooms Confirmed!');
        }
  }
  public function delete_rooms($cycle,$examdate,$session,$block,$room){
    if($block==0){
    $data=array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle);
    }else{
      if($room==0){
          $data=array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'block_id'=>$block);
     }else{
          $data=array('exam_date'=>$examdate,'session'=>$session,'cycle'=>$cycle,'block_id'=>$block,'room_id'=>$room);
       }
      }
     $this->db->where($data);
     $this->db->delete('room_filled');
     $this->db->where($data);
     $this->db->delete('seatings');
     $this->db->trans_complete();
      if ($this->db->trans_status() == TRUE)
      {
          return array('result'=>true,'msg'=>'Seatings deleted on date '.date("d.m.Y",strtotime($examdate)));
      }else{
        return array('result'=>false,'msg'=>'Failed to delete on date '.date("d.m.Y",strtotime($examdate)));
        }
    }
public function rooms_report($cycle,$examdate,$session,$block){
  $_SESSION['block_report']=FALSE;
  $_SESSION['room_report']=TRUE;
  $_SESSION['absent_report']=FALSE;
            ob_start();
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
         require(APPPATH .'plugins/fpdf.php');
         require(APPPATH .'plugins/mc_table.php');
         require(APPPATH .'plugins/rotate.php');
         require(APPPATH .'plugins/pdf_seating.php');
         $session2=date("M", strtotime($cycle));
         if(strtolower($session2)=='may') $month='April / May';
         if(strtolower($session2)=='nov') $month='November / December';
         $year  = date("Y", strtotime($cycle));
         $session2   = $month.' '.$year;
         if($session =='FN'){
           $ses='FORENOON';
           }else{
           $ses='AFTERNOON';
          }
            $block_name='';
        $pdf = new PDF('L', 'mm', array(297,210));
         $pdf->SetTitle('Rooms Report -'.date("d.m.Y", strtotime($examdate)).' ['.$session.']' );
      //  $pdf->SetMargins(6, 2, 6, 2);//(5, 2, 5, 2)
        $pdf->AliasNbPages();
         $this->db->select('a.block_id,a.block_name,a.room_id,a.room_name,a.columns,a.rows,a.strength');
         $this->db->from('blocks a');
         $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
         $this->db->where(array('b.block_id'=>$block,'b.exam_date'=>$examdate,'b.session'=>$session,'b.status'=>1));
         $this->db->order_by('b.room_id');
         $query=$this->db->get();
         if($query->num_rows() >0){
             foreach ($query->result() as $row) {
                 $text='';
               $regnos=$snos=array();
               $room_id=$row->room_id;
               $rows=$row->rows;
               $columns=$row->columns;
               $block_name=$row->block_name;
               $this->db->select("*");
               $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session));
               $this->db->order_by('row asc,col asc');
               $sql=$this->db->get('seatings');
               if($sql->num_rows() >0){
                     //from and to register no added at the bottom for each branch as well as each batch in particular room ..but now its unnesaary bcoz its in block report
                /*  $program=array();
                  $barray=array();
                  $batch='';
                  $text='';
                  $text2='';
                  $branch='';
                  $reg='';
                 foreach ($sql->result() as $row2) {
                   if(strlen($row2->register_no)==13)
                   {
                     $branch=substr($row2->register_no,6,-3);
                     $reg='3122__'.$branch.'%';
                  }else{
                     $branch=substr($row2->register_no,2,-3);
                     $reg='__'.$branch.'%';
                    }
                    if (in_array($branch,$program)) {
                    } else {
                      $tc=0;$b=0;
                      $k=0;
                      $arr=$newarr=array();
                  //    $this->db->select("count(register_no) as count,min(register_no) as min,max(register_no) as max");
                      $this->db->select("*");
                      $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session));
                      $this->db->where('register_no like "'.$reg.'"');
                      $sql2=$this->db->get('seatings');
                       if($sql2->num_rows() >0){
                          $temp_array=array();
                           $tc=$sql2->num_rows();
                           foreach ($sql2->result() as $val) {
                              if(strlen($val->register_no)==13)
                              {
                                $batch=substr($val->register_no,4,-7);
                              }else{
                                 $batch=substr($val->register_no,0,-7);
                              }
                              $temp_array[$batch][$b]=$val->register_no;
                              $b++;
                           }
                        }
                        foreach ($temp_array as $value =>$key) {
                          $arr2=array();
                            $j=0;
                            foreach ($key as $val) {
                              $arr2[$j]=$val;
                              $j++;
                              }
                              $arr[$value]=$arr2;
                        }
                        $j=0;
                        foreach ($arr as $key => $value) {
                          foreach ($value as $k => $val) {
                            if(strlen($val)==13)
                            {
                              $code=substr($val,10,-2);
                            }else{
                              $code=substr($val,6,-2);
                              }
                              if($code==1 || $code==0){
                                $newarr[$key][$j]=$val;
                              }else{
                                  $newarr[$code][$j]=$val;
                              }
                              $j++;
                          }
                             $k++;
                          }
                            $arr=array();
                            foreach ($newarr as $key => $value) {
                                $arr[$key]=$value;
                              }
                      //  $pdf->SetTitle( $arr[20][1]);
                          $br=$this->GM->get_branch_info($branch);
                        if($k==1){
                            foreach ($arr as $key => $value) {
                              $max=substr(max($value),-3);
                              $min=min($value);
                                if(count($value)==1){
                                     $text2.=$br['abbr'].'('.$row2->subject_code.')'.' : '.$min.' ('.$tc .')'.', ';
                                }else{
                                      $text2.=$br['abbr'].'('.$row2->subject_code.')'.' : '.$min.' to '.$max.' ('.$tc .')'.', ';
                                }
                          }
                          }else{
                            $text2.=$br['abbr'].'('.$row2->subject_code.')'.' : ';
                            foreach ($arr as $key => $value) {
                              $max=substr(max($value),-3);
                              $min=min($value);
                              if(count($value)==1){
                                 $text2.=$min.' and ';
                                }else{
                                  $text2.=$min.' to '.$max.' and ';
                                  }
                               //$pdf->SetTitle( max($value));
                            }
                           $text2=substr($text2,0,-4).' ('.$tc .')'.', ';
                            }
                        $text.=$br['abbr'].'('.$row2->subject_code.')'.' - '.$tc.', ';
                        array_push($program,$branch);
                    }
                  $regnos[$row2->row][$row2->col]= $row2->register_no;
                  $snos[$row2->row][$row2->col]= $row2->seat_no;
                 }
                 */
                 $subcodes=array();
                 foreach ($sql->result() as $row2) {
                   $tc=0;
                   $sub=$row2->subject_code;
                    if (in_array($sub,$subcodes)) {
                    } else {
                      $this->db->select("count(register_no) as total");
                        $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session,'subject_code'=>$sub));
                        $sql2=$this->db->get('seatings');
                         if($sql2->num_rows() >0){
                           //$row2=$sql2->row();
                             $tc=$sql2->row()->total;
                           }
                        $text.='('.$row2->subject_code.')'.' - '.$tc.', ';
                      array_push($subcodes,$sub);
                     }
                     $regnos[$row2->row][$row2->col]= $row2->register_no;
                     $snos[$row2->row][$row2->col]= $row2->seat_no;
                  }
                  $pdf->AddPage();
                 $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                //  $pdf->Rect(10,10,277,190);
                  $pdf->SetXY(15,10);
                  $pdf->SetFont('Arial', 'B', 18);
                  $pdf->Cell(0,0,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.',0,0,'C');
                  $pdf->Ln(3);
                  $pdf->SetFont('Arial','',16);
                  $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                  $pdf->Ln(10);
                  $pdf->SetFont('Arial','B',16);
                  $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                  $pdf->Ln(10);
                  $pdf->SetFont('Arial','B',16);
                  $pdf->Cell(0,10,'SEATING ARRANGEMENTS',0,0,'C');
                  $pdf->Ln(15);
                  $pdf->SetXY(15,45);
                  $pdf->SetFont('Arial','B',12);
                  $pdf->Cell(0,10,'Hall Name : '.$row->room_name,0,0,'L');
                  $pdf->SetXY(15,53);
                  $pdf->SetFont('Arial','B',12);
                  $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                  $pdf->SetXY(15,61);
                  $pdf->SetFont('Arial','B',12);
                  $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                  $pdf->Ln(10);
                  if($row->strength==25){
                    $pdf->SetX(10);
                    $pdf->SetFont('Arial','B',11);
                    $pdf->SetWidths(array(18,38,18,38,18,38,18,38,18,38));
                    $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C'));
                    $pdf->Row(array('Seat No.','Register No.','Seat No.','Register No.','Seat No.','Register No.','Seat No.','Register No.','Seat No.','Register No.'));
                    $count=0;
                    for($i=1;$i<=$rows;$i++){
                      $data=array();
                      for($j=1;$j<=$columns;$j++){
                          if(isset($snos[$i][$j])) {$sno=$snos[$i][$j]; }else{$sno='';}
                          $data[]=$sno;
                          if(isset($regnos[$i][$j])) {$reg=$regnos[$i][$j]; }else{$reg='';}
                          $data[]=$reg;
                          $count++;
                        }
                        $pdf->SetFont('Arial','',11);
                        $pdf->SetWidths(array(18,38,18,38,18,38,18,38,18,38));
                        $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C'));
                        $pdf->Row_Custom($data);
                      }
                      //$pdf->Ln(10);
                      $pdf->SetFont('Arial','B',12);
                      $pdf->SetWidths(array(56,56,56,56,56));
                      $pdf->SetAligns(array('C','C','C','C','C'));
                      $pdf->Row(array('Row I','Row II','Row III','Row IV','Row V'));

                      $pdf->SetFont('Arial','B',12);
                      $pdf->SetWidths(array(280));
                      $pdf->SetAligns(array('C'));
                      $pdf->Row(array('Room Entrance'));

                      $pdf->SetXY(10,165);
                      $pdf->SetFont('Arial','B',12);
                      $pdf->Cell(0,10,'Total No. of Candidates : '.$count.' '.substr($text,0,-2),0,0,'L');
                    //  $pdf->SetXY(10,173);
                    //  $pdf->SetFont('Arial','B',11);
                      //$pdf->SetWidths(array(240));
                      //$pdf->SetAligns(array('L'));
                      //$pdf->Row(array(substr($text2,0,-2)));
                      //$pdf->Cell(240,10,substr($text2,0,-2),0,0,'L');
                    }else{
                      $pdf->SetX(10);
                      $pdf->SetFont('Arial','B',11);
                      $pdf->SetWidths(array(18,51,18,51,18,51,18,51));
                      $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
                      $pdf->Row(array('Seat No.','Register No.','Seat No.','Register No.','Seat No.','Register No.','Seat No.','Register No.'));
                      $count=0;
                      for($i=1;$i<=$rows+1;$i++){
                        $data=array();
                        for($j=1;$j<=$columns;$j++){
                            if(isset($snos[$i][$j])) {$sno=$snos[$i][$j]; }else{$sno='';}
                            $data[]=$sno;
                            if(isset($regnos[$i][$j])) {$reg=$regnos[$i][$j]; $count++;}else{$reg='';}
                            $data[]=$reg;
                          }
                          $pdf->SetFont('Arial','',11);
                          $pdf->SetWidths(array(18,51,18,51,18,51,18,51));
                          $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
                          $pdf->Row_Custom2($data);
                        }
                        //$pdf->Ln(10);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->SetWidths(array(69,69,69,69));
                        $pdf->SetAligns(array('C','C','C','C'));
                        $pdf->Row(array('Row I','Row II','Row III','Row IV'));

                        $pdf->SetFont('Arial','B',12);
                        $pdf->SetWidths(array(276));
                        $pdf->SetAligns(array('C'));
                        $pdf->Row(array('Room Entrance'));

                        $pdf->SetXY(10,170);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->Cell(0,10,'Total No. of Candidates : '.$count.' '.substr($text,0,-2),0,0,'L');
                      //  $pdf->SetXY(10,176);
                      //  $pdf->SetFont('Arial','B',11);
                      //  $pdf->Cell(240,10,substr($text2,0,-2),0,0,'L');
                      //  $pdf->SetWidths(array(240));
                      //  $pdf->SetAligns(array('L'));
                      //  $pdf->Row(array(substr($text2,0,-2)));
                      }
                 }
             }
           }
          ob_end_clean();
              $pdf->Output('Room Wise Report - '.$block_name.' - '.date("d.m.Y", strtotime($examdate)).'['.$session.']' .'.pdf','I');
            ob_end_flush();
       //$pdf->Output('Details of Answer books '.' '.$session2.' ('.$examdate.')'.'.pdf','I');
  }
  public function block_report_old($cycle,$examdate,$session,$block){
         $_SESSION['block_report']=TRUE;
         $_SESSION['room_report']=FALSE;
          $_SESSION['absent_report']=FALSE;
           ob_start();
        define('FPDF_FONTPATH',APPPATH .'plugins/font/');
         require(APPPATH .'plugins/fpdf.php');
         require(APPPATH .'plugins/mc_table.php');
         require(APPPATH .'plugins/rotate.php');
         require(APPPATH .'plugins/pdf_seating.php');
         $session2=date("M", strtotime($cycle));
         if(strtolower($session2)=='may') $month='April / May';
         if(strtolower($session2)=='nov') $month='November / December';
         $year  = date("Y", strtotime($cycle));
         $session2   = $month.' '.$year;
         if($session =='FN'){
           $ses='FORENOON';
           }else{
           $ses='AFTERNOON';
          }
       $pdf = new PDF('P', 'mm', array(210,297));
        $pdf->SetTitle('Block Report - '.date("d.m.Y", strtotime($examdate)).' ['.$session.']' );
       $pdf->SetMargins(6, 2, 6, 2);//(5, 2, 5, 2)
       $pdf->AliasNbPages();
         $next=0;
        $new_page=true;
        $block_name='';
         $this->db->select('a.block_id,a.block_name,a.room_id,a.room_name,a.columns,a.rows,a.strength');
         $this->db->from('blocks a');
         $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
         $this->db->where(array('b.block_id'=>$block,'b.exam_date'=>$examdate,'b.session'=>$session,'b.status'=>1));
         $this->db->order_by('b.room_id');
         $query=$this->db->get();
         if($query->num_rows() >0){
             foreach ($query->result() as $row) {
               $regnos=$snos=array();
               $room_id=$row->room_id;
               $rows=$row->rows;
               $columns=$row->columns;
               $block_name=$row->block_name;
               $this->db->select("*");
               $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session));
               $this->db->order_by('row asc,col asc');
               $sql=$this->db->get('seatings');
               if($sql->num_rows() >0){
                  $total_count=$sql->num_rows();
                  $program=array();
                  $barray=array();
                  $batch='';
                  $branch='';
                  $reg='';
                  if($next==1){
                    if($pdf->GetY() >230){
                      $new_page=TRUE;
                      }
                    }else{
                      if($pdf->GetY() >260){
                        $new_page=TRUE;
                        }
                      }
                  if ($new_page) {
                     $new_page = false;
                     $pdf->AddPage();
                     $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                     $pdf->SetY(6);
                     $pdf->SetFont('Arial', 'B', 14);
                     $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                     $pdf->Ln(6);
                     //$pdf->SetX(45);
                     $pdf->SetFont('Arial', '', 11);
                     $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                     $pdf->Ln(6);
                     // $pdf->SetFont('Arial', 'B', 13);
                     // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                     $pdf->SetFont('Arial','B',12);
                     $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                     $pdf->Ln(8);
                     $pdf->SetFont('Arial','B',13);
                     $pdf->Cell(0,10,'OVERALL SEATING ARRANGEMENTS',0,0,'C');
                     $pdf->Ln(6);
                     $pdf->SetFont('Arial','B',12);
                     $pdf->Cell(0,10,'Block Name : '.$row->block_name,0,0,'C');
                     $pdf->Ln(10);
                      $pdf->SetX(10);
                     $pdf->SetFont('Arial','B',12);
                     $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                     $pdf->Ln(8);
                     $pdf->SetX(10);
                     $pdf->SetFont('Arial','B',12);
                     $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                     $pdf->Ln(10);
                      }
                     $pdf->SetX(10);
                     $pdf->SetFont('Arial','B',12);
                  //   $pdf->SetWidths(array(190));
                  //   $pdf->SetAligns(array('C'));
                    // $pdf->Row(array($row->room_name));
                       $pdf->SetFillColor(215, 234, 245);
                      $pdf->Cell(190,6,$row->room_name,1,1,'C',true);
                     $pdf->SetX(10);
                     $pdf->SetFont('Arial','B',12);
                     $pdf->SetWidths(array(80,25,45,40));
                     $pdf->SetAligns(array('C','C','C','C'));
                     $pdf->Row_Custom4(array('','Sub Total','Department','Regular/Arrear'));
                 foreach ($sql->result() as $row2) {
                   if(strlen($row2->register_no)==13)
                   {
                     $branch=substr($row2->register_no,6,-3);
                     $reg='3122__'.$branch.'%';
                  }else if(strlen($row2->register_no)==9){
                     $branch=substr($row2->register_no,2,-3);
                     $reg='__'.$branch.'%';
                    } else{
                      $branch=$row2->register_no;
                      $reg=$row2->register_no;
                      }
                    if (in_array($branch,$program)) {
                    } else {
                      $b=0;
                      $arr=$newarr=array();
                      if($branch==1111){
                        $this->db->select("a.register_no,a.year_of_joining,b.subject_code,b.block_id,b.room_id,b.row,b.col,b.seat_no");
                        $this->db->from('student a');
                        $this->db->join('seatings b','a.register_no=b.register_no');
                        $this->db->where(array('b.block_id'=>$block,'b.room_id'=>$room_id,'b.exam_date'=>$examdate,'b.session'=>$session,'a.register_no'=>$reg));
                        $sql2=$this->db->get();
                      }else{
                        $this->db->select("*");
                        $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session));
                        $this->db->where('register_no like "'.$reg.'"');
                        $sql2=$this->db->get('seatings');
                        }
                       if($sql2->num_rows() >0){
                          $temp_array=array();
                           foreach ($sql2->result() as $val) {
                              if(strlen($val->register_no)==13)
                              {
                                $batch=substr($val->register_no,4,-7);
                              }else if(strlen($val->register_no)==9){
                                 $batch=substr($val->register_no,0,-7);
                              }else{
                                $batch=$val->year_of_joining;
                                }
                              $temp_array[$batch][$b]=$val->register_no;
                              $b++;
                           }
                        }
                        foreach ($temp_array as $value =>$key) {
                          $arr2=array();
                            $j=0;
                            foreach ($key as $val) {
                              $arr2[$j]=$val;
                              $j++;
                              }
                              $arr[$value]=$arr2;
                        }
                          $br=$this->GM->get_branch_info($branch);
                                $j=0;
                            foreach ($arr as $key => $value) {
                              foreach ($value as $k => $val) {
                                if(strlen($val)==13)
                                {
                                  $code=substr($val,10,-2);
                                }else if(strlen($val)==9){
                                  $code=substr($val,6,-2);
                                 }else{
                                   $code=9;
                                   }
                                  if($code==1 || $code==0){
                                    $newarr[$key][$j]=$val;
                                  }else{
                                      $newarr[$code][$j]=$val;
                                  }
                                  $j++;
                              }
                              }
                              $arr=array();
                                foreach ($newarr as $key => $value) {
                                    $arr[$key]=$value;
                                  }
                               //var_dump($arr);
                              foreach ($arr as $key => $value) {
                              $next=0;
                              $max=max($value);
                              $min=min($value);
                              $this->db->select('count(a.registration_id) as count');
                              $this->db->from('student_course_registration a');
                              $this->db->join('mapping b','a.registration_id=b.registration_id');
                              $this->db->where(array('a.register_no'=>$min,'a.subject_code'=>$row2->subject_code));
                              $regcountminquery=$this->db->get();
                              $regcountmin=$regcountminquery->row()->count;
                              $this->db->select('count(a.registration_id) as count');
                              $this->db->from('student_course_registration a');
                              $this->db->join('mapping b','a.registration_id=b.registration_id');
                              $this->db->where(array('a.register_no'=>$min,'a.subject_code'=>$row2->subject_code));
                              $regcountmaxquery=$this->db->get();
                              $regcountmax=$regcountmaxquery->row()->count;
                              if($regcountmin==1 && $regcountmax==1){
                                $etype='Regular';
                                }else{
                                    $etype='Arrear';
                                  }
                             if(count($value)==1){
                                 $pdf->SetX(10);
                                 $pdf->SetFont('Arial','',11);
                                 $pdf->SetWidths(array(80,25,45,40));
                                 $pdf->SetAligns(array('C','C','C','C'));
                                 //$pdf->Row(array($min,count($value),$br['abbr'].'('.$row2->subject_code.')',$etype));
                 $pdf->Row(array($min,count($value),$br['abbr'],$etype));
                                //$pdf->Row(array($min,count($value),$br['abbr'].' ('.$etype.')'));
                              }else if(count($value)==2){
                                 $pdf->SetX(10);
                                 $pdf->SetFont('Arial','',11);
                                $pdf->SetWidths(array(80,25,45,40));
                                 $pdf->SetAligns(array('C','C','C','C'));
                                // $pdf->Row(array($min.' & '.$max,count($value),$br['abbr'].'('.$row2->subject_code.')',$etype));
                 $pdf->Row(array($min.' & '.$max,count($value),$br['abbr'],$etype));
                                  //$pdf->Row(array($min.' & '.$max,count($value),$br['abbr'].' ('.$etype.')'));
                               }else{
                                 $pdf->SetX(10);
                                 $pdf->SetFont('Arial','',11);
                                 $pdf->SetWidths(array(40,40,25,45,40));
                                 $pdf->SetAligns(array('C','C','C','C','C'));
                                 //$pdf->Row(array($min,$max,count($value),$br['abbr'].'('.$row2->subject_code.')',$etype));
                   $pdf->Row(array($min,$max,count($value),$br['abbr'],$etype));
                                // $pdf->Row(array($min,$max,count($value),$br['abbr'].' ('.$etype.')'));
                                }
                            }
                        array_push($program,$branch);
                    }
                 }
                 $pdf->SetX(10);
                  $pdf->SetFont('Arial','B',11);
                  $pdf->SetWidths(array(40,40,25,85));
                  $pdf->SetAligns(array('C','C','C','C'));
                  $pdf->Row_Custom3(array('','Total', $total_count,''));
                  $pdf->SetXY(10,$pdf->GetY() +7);
                   $pdf->Cell(0,10,'',0,0,'L');
                   $next=1;
                 }
             }
           }
         ob_end_clean();
              $pdf->Output('Block Wise Report - '.$block_name.' - '.date("d.m.Y", strtotime($examdate)).'['.$session.']' .'.pdf','I');
           ob_end_flush();
  }
  public function block_report($cycle,$examdate,$session,$block){
           $_SESSION['block_report']=TRUE;
           $_SESSION['room_report']=FALSE;
            $_SESSION['absent_report']=FALSE;
             ob_start();
          define('FPDF_FONTPATH',APPPATH .'plugins/font/');
           require(APPPATH .'plugins/fpdf.php');
           require(APPPATH .'plugins/mc_table.php');
           require(APPPATH .'plugins/rotate.php');
           require(APPPATH .'plugins/pdf_seating.php');
           $session2=date("M", strtotime($cycle));
           if(strtolower($session2)=='may') $month='April / May';
           if(strtolower($session2)=='nov') $month='November / December';
           $year  = date("Y", strtotime($cycle));
           $session2   = $month.' '.$year;
           if($session =='FN'){
             $ses='FORENOON';
             }else{
             $ses='AFTERNOON';
            }
         $pdf = new PDF('P', 'mm', array(210,297));
         $pdf->SetTitle('Block Report - '.date("d.m.Y", strtotime($examdate)).' ['.$session.']' );
        $pdf->SetMargins(6, 2, 6, 2);//(5, 2, 5, 2)
         $pdf->AliasNbPages();
          $new_page=TRUE;
          $block_name='';
           $this->db->select('a.block_id,a.block_name,a.room_id,a.room_name,a.columns,a.rows,a.strength');
           $this->db->from('blocks a');
           $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
           $this->db->where(array('b.block_id'=>$block,'b.exam_date'=>$examdate,'b.session'=>$session,'b.status'=>1));
           $this->db->order_by('b.room_id');
           $query=$this->db->get();
           if($query->num_rows() >0){
               foreach ($query->result() as $row) {
                 $regnos=$snos=array();
                 $room_id=$row->room_id;
                 $rows=$row->rows;
                 $columns=$row->columns;
                 $block_name=$row->block_name;
                 $this->db->select("*");
                 $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session));
                 $this->db->order_by('row asc,col asc');
                 $sql=$this->db->get('seatings');
                 if($sql->num_rows() >0){
                    $total_count=$sql->num_rows();
                    $program=array();
                    $barray=array();
                    $subjects=array();
                    $batch='';
                    $branch='';
                    $reg='';
                    if ($new_page) {
                       $new_page = false;
                       $pdf->AddPage();
                       $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                       $pdf->SetY(6);
                       $pdf->SetFont('Arial', 'B', 14);
                       $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                       $pdf->Ln(6);
                       //$pdf->SetX(45);
                       $pdf->SetFont('Arial', '', 11);
                       $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                       $pdf->Ln(6);
                       // $pdf->SetFont('Arial', 'B', 13);
                       // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                       $pdf->SetFont('Arial','B',12);
                       $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                       $pdf->Ln(8);
                       $pdf->SetFont('Arial','B',13);
                       $pdf->Cell(0,10,'OVERALL SEATING ARRANGEMENTS',0,0,'C');
                       $pdf->Ln(6);
                       $pdf->SetFont('Arial','B',12);
                       $pdf->Cell(0,10,'Block Name : '.$row->block_name,0,0,'C');
                       $pdf->Ln(10);
                        $pdf->SetX(10);
                       $pdf->SetFont('Arial','B',12);
                       $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                       $pdf->Ln(8);
                       $pdf->SetX(10);
                       $pdf->SetFont('Arial','B',12);
                       $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                       $pdf->Ln(10);
                        }
                        $pdf->SetX(10);
                        $pdf->SetFont('Arial','B',12);
                        // $pdf->SetFillColor(215, 234, 245);
                        // $pdf->Cell(190,6,$row->room_name,1,1,'C',true);//set color
                        $pdf->Cell(190,6,$row->room_name,1,1,'C');
                        $pdf->SetX(10);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->SetWidths(array(80,25,45,40));
                        $pdf->SetAligns(array('C','C','C','C'));
                        $pdf->Row_Custom4(array('','Sub Total','Department','Regular/Arrear'));
                       $rccount=0;
                   foreach ($sql->result() as $row2) {
                     if ($new_page) {
                        $new_page = false;
                        $pdf->AddPage();
                        $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                        $pdf->SetY(6);
                        $pdf->SetFont('Arial', 'B', 14);
                        $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                        $pdf->Ln(6);
                        //$pdf->SetX(45);
                        $pdf->SetFont('Arial', '', 11);
                        $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                        $pdf->Ln(6);
                        // $pdf->SetFont('Arial', 'B', 13);
                        // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                        $pdf->SetFont('Arial','B',12);
                        $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                        $pdf->Ln(8);
                        $pdf->SetFont('Arial','B',13);
                        $pdf->Cell(0,10,'OVERALL SEATING ARRANGEMENTS',0,0,'C');
                        $pdf->Ln(6);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->Cell(0,10,'Block Name : '.$row->block_name,0,0,'C');
                        $pdf->Ln(10);
                         $pdf->SetX(10);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                        $pdf->Ln(8);
                        $pdf->SetX(10);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                        $pdf->Ln(10);
                        $pdf->SetX(10);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->Cell(190,6,$row->room_name,1,1,'C');
                        $pdf->SetX(10);
                        $pdf->SetFont('Arial','B',12);
                        $pdf->SetWidths(array(80,25,45,40));
                        $pdf->SetAligns(array('C','C','C','C'));
                        $pdf->Row_Custom4(array('','Sub Total','Department','Regular/Arrear'));
                         }
                       $subject_code=$row2->subject_code;
                       if(strlen($row2->register_no)==13)
                       {
                         $branch=substr($row2->register_no,6,-3);// eg 3122211001001 it returns 1001 and remove 312221 from begining and 001 at the end
                         $batch=substr($row2->register_no,4,-7);// eg 3122211001001 it returns 21 and remove 3122 from begining and 1001001 at the end
                         $reg='3122'.$batch.$branch.'%';
                      }else if(strlen($row2->register_no)==9){
                         $branch=substr($row2->register_no,2,-3); // eg 201001001 it returns 201001
                          $batch=substr($row2->register_no,0,-7);// eg 201001001 it returns 20
                         $reg=$batch.$branch.'%';
                        } else{
                          $branch=$row2->register_no;
                          $reg=$row2->register_no;
                          }
                       if (in_array($subject_code.$batch.$branch,$subjects)) {
                       } else {
                         if (in_array($branch.$batch.$subject_code,$program)) {
                         } else {
                           if($branch==1111){
                             $this->db->select("a.register_no,a.year_of_joining,b.subject_code,b.block_id,b.room_id,b.row,b.col,b.seat_no");
                             $this->db->from('student a');
                             $this->db->join('seatings b','a.register_no=b.register_no');
                             $this->db->where(array('b.block_id'=>$block,'b.room_id'=>$room_id,'b.exam_date'=>$examdate,'b.session'=>$session,'a.register_no'=>$reg));
                             $sql2=$this->db->get();
                           }else{
                             $this->db->select("*");
                             $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'subject_code'=>$subject_code,'exam_date'=>$examdate,'session'=>$session));
                             $this->db->where('register_no like "'.$reg.'"');
                             $sql2=$this->db->get('seatings');
                             }
                              //var_dump($sql2);
                               $br=$this->GM->get_branch_info($branch);
                                  $arr=array();
                                  if($sql2->num_rows() >0){
                                         foreach ($sql2->result() as $val) {
                                            $arr[]=$val->register_no;
                                            }
                                    }
                                    sort($arr);
                                  //  var_dump($arr);
                                   $max=max($arr);
                                   $min=min($arr);
                                   $etype='Regular';
                                  foreach ($arr as $value) {
                                    $this->db->select('count(a.registration_id) as count');
                                    $this->db->from('student_course_registration a');
                                    $this->db->join('mapping b','a.registration_id=b.registration_id');
                                    $this->db->where(array('a.register_no'=>$value,'a.subject_code'=>$subject_code));
                                    $regcount=$this->db->get();
                                    $regcountres=$regcount->row()->count;
                                    if($regcountres >1){
                                      $etype='Arrear';
                                      break;
                                      }
                                  }
                                  $continuos_nos=TRUE;
								                    $except=array();
                                  for($i=$min;$i<=$max;$i++){
                                  if(in_array($i,$arr))
                                  {
                                  }else{
									                   $except[]=$i;
                    									  if(count($except) >2){
                    										 $continuos_nos=FALSE;
                                         break;
                    									  }
                                    }
                                  }
                                  if(count($arr)==1){
                                      $pdf->SetX(10);
                                      $pdf->SetFont('Arial','',11);
                                      $pdf->SetWidths(array(80,25,45,40));
                                      $pdf->SetAligns(array('C','C','C','C'));
                                       $pdf->Row(array($min,count($arr),$br['abbr'].'('.$subject_code.')',$etype));
                                   }else if(count($arr)==2){
                                      $pdf->SetX(10);
                                      $pdf->SetFont('Arial','',11);
                                      $pdf->SetWidths(array(80,25,45,40));
                                      $pdf->SetAligns(array('C','C','C','C'));
                                      $pdf->Row(array($min.' & '.$max,count($arr),$br['abbr'].'('.$subject_code.')',$etype));
                                    }else{
                                      if($continuos_nos==FALSE){
                                           $numbers='';
                                          foreach ($arr as $value) {
                                            $numbers.=$value.', ';
                                            }
                                            $pdf->SetX(10);
                                            $pdf->SetFont('Arial','',11);
                                            $pdf->SetWidths(array(80,25,45,40));
                                            $pdf->SetAligns(array('C','C','C','C'));
                                             $pdf->Row_Custom9(array(substr($numbers,0,-2),count($arr),$br['abbr'].'('.$subject_code.')',$etype));
                                        }else if($continuos_nos==TRUE){
											                    //   if(count($except) ==1){
                                          //
										                     	//  $pdf->SetX(10);
                                          // $pdf->SetFont('Arial','',11);
                                          // $pdf->SetWidths(array(40,40,25,45,40));
                                          // $pdf->SetAligns(array('C','C','C','C','C'));
                    										  // $pdf->Row(array($min,$max,count($arr),$br['abbr'].'('.$subject_code.')',$etype));
                    										  //  $pdf->SetX(10);
                    										  // $pdf->SetFont('Arial','',11);
                                          // $pdf->SetWidths(array(80,25,45,40));
                                          // $pdf->SetAligns(array('C','C','C','C'));
                    										  //   $pdf->Row(array('Exception: '.$except[0],'','',''));
                                          //
                    										  // }else if(count($except)==2){
                    											// //  $pdf->Row(array($min,$max.' except('.$except[0].' and '.$except[1].')',count($arr),$br['abbr'].'('.$subject_code.')',$etype));
                    											//  $pdf->SetX(10);
                                          //   $pdf->SetFont('Arial','',11);
                                          //   $pdf->SetWidths(array(40,40,25,45,40));
                                          //   $pdf->SetAligns(array('C','C','C','C','C'));
                    										  //   $pdf->Row(array($min,$max,count($arr),$br['abbr'].'('.$subject_code.')',$etype));
                    										  //   $pdf->SetX(10);
                    										  //  $pdf->SetFont('Arial','',10);
                                          //   $pdf->SetWidths(array(80,25,45,40));
                                          //   $pdf->SetAligns(array('L','C','C','C'));
                    										  //   $pdf->Row(array('Exceptions: '.$except[0].', '.$except[1],'','',''));
                    										  //}else{
                                          $pdf->SetX(10);
                                          $pdf->SetFont('Arial','',11);
                                          $pdf->SetWidths(array(40,40,25,45,40));
                                          $pdf->SetAligns(array('C','C','C','C','C'));
                                          $pdf->Row(array($min,$max,count($arr),$br['abbr'].'('.$subject_code.')',$etype));
										                       // }
                                          }
                                     }
                             array_push($program,$branch.$batch.$subject_code);
                         }
                             array_push($subjects,$subject_code.$batch.$branch);
                       }
                         $rccount++;
                         if($total_count==$rccount){
                              if($pdf->GetY() >230){
                                $new_page=TRUE;
                                 $rccount=0;
                                }
                          }else{
                                if($pdf->GetY() >230){
                                  $new_page=TRUE;
                                  }
                            }
                       }
                       $pdf->SetX(10);
                      $pdf->SetFont('Arial','B',11);
                      $pdf->SetWidths(array(80,25,85));
                      $pdf->SetAligns(array('C','C','C'));
                      $pdf->Row_Custom3(array('Total', $total_count,''));
                      $pdf->SetXY(10,$pdf->GetY() +5);
                       if($total_count==$rccount){
                            if($pdf->GetY() >230){
                              $new_page=TRUE;
                               $rccount=0;
                              }
                        }else{
                              if($pdf->GetY() >230){
                                $new_page=TRUE;
                                }else{
                                         $pdf->Ln(10);
                                          $pdf->SetX(10);
                                        }
                          }
                   }
               }
             }
           ob_end_clean();
                $pdf->Output('Block Wise Report - '.$block_name.' - '.date("d.m.Y", strtotime($examdate)).'['.$session.']' .'.pdf','I');
             ob_end_flush();
    }
    public function hall_wise_absentees_report_pdf($cycle,$examdate,$session,$block){
             $_SESSION['block_report']=FALSE;
             $_SESSION['room_report']=FALSE;
              $_SESSION['absent_report']=TRUE;
               ob_start();
            define('FPDF_FONTPATH',APPPATH .'plugins/font/');
             require(APPPATH .'plugins/fpdf.php');
             require(APPPATH .'plugins/mc_table.php');
             require(APPPATH .'plugins/rotate.php');
             require(APPPATH .'plugins/pdf_seating.php');
             $session2=date("M", strtotime($cycle));
             if(strtolower($session2)=='may') $month='April / May';
             if(strtolower($session2)=='nov') $month='November / December';
             $year  = date("Y", strtotime($cycle));
             $session2   = $month.' '.$year;
             if($session =='FN'){
               $ses='FORENOON';
               }else{
               $ses='AFTERNOON';
              }
           $pdf = new PDF('L', 'mm', array(297,210));
            $pdf->SetTitle('Absent Report - '.date("d.m.Y", strtotime($examdate)).' ['.$session.']' );
           $pdf->SetMargins(6, 2, 6, 2);//(5, 2, 5, 2)
           $pdf->AliasNbPages();
            $new_page=true;
            $block_name='';
             $this->db->select('a.block_id,a.block_name,a.room_id,a.room_name,a.columns,a.rows,a.strength');
             $this->db->from('blocks a');
             $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
             $this->db->where(array('b.block_id'=>$block,'b.exam_date'=>$examdate,'b.session'=>$session,'b.status'=>1));
             $this->db->order_by('b.room_id');
             $query=$this->db->get();
             if($query->num_rows() >0){
                 foreach ($query->result() as $row) {
                   $regnos=$snos=array();
                   $room_id=$row->room_id;
                   $rows=$row->rows;
                   $columns=$row->columns;
                   $block_name=$row->block_name;
                   $this->db->select("*");
                   $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session));
                   $this->db->order_by('row asc,col asc');
                   $sql=$this->db->get('seatings');
                   if($sql->num_rows() >0){
                      $total_count=$sql->num_rows();
                      $program=array();
                      $subjects=array();
                      $barray=array();
                      $batch='';
                      $branch='';
                      $reg='';
                      if ($new_page) {
                         $new_page = false;
                         $pdf->AddPage();
                         $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                        //  $pdf->Rect(10,10,277,190);
                          $pdf->SetXY(15,10);
                          $pdf->SetFont('Arial', 'B', 18);
                          $pdf->Cell(0,0,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.',0,0,'C');
                          $pdf->Ln(3);
                          $pdf->SetFont('Arial','',14);
                          $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                          $pdf->Ln(8);
                          $pdf->SetFont('Arial','B',13);
                          $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                          $pdf->Ln(6);
                          $pdf->SetFont('Arial','B',12);
                          $pdf->Cell(0,10,'PROFORMA 3 - HALL WISE ABSENTEES STATEMENT',0,0,'C');
                          $pdf->Ln(6);
                          $pdf->SetXY(10,35);
                          $pdf->SetFont('Arial','B',12);
                          $pdf->Cell(0,10,'Date of Examination: '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                          $pdf->Ln(5);
                          $pdf->SetXY(10,40);
                          $pdf->SetFont('Arial','B',12);
                          $pdf->Cell(0,10,'Session: '.$session,0,0,'L');
                          $pdf->SetFont('Arial','B',12);
                          $pdf->Cell(0,10,'Block Name: '.$row->block_name,0,0,'R');
                          $pdf->Ln(10);
                          $pdf->SetX(10);
                          $pdf->SetFont('Arial','B',12);
                          $pdf->SetWidths(array(70,26,144,40));
                          $pdf->SetAligns(array('C','C','C','C'));
                          $pdf->Row_Custom6(array('','Subject & Department','Register Numbers of Absentees','Signature of HS'));
                          }
                         $pdf->SetX(10);
                         $pdf->SetFont('Arial','B',12);
                          $pdf->Cell(280,6,$row->room_name,1,1,'C');
                     foreach ($sql->result() as $row2) {
                       if ($new_page) {
                          $new_page = false;
                          $pdf->AddPage();
                          $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                         //  $pdf->Rect(10,10,277,190);
                           $pdf->SetXY(15,10);
                           $pdf->SetFont('Arial', 'B', 18);
                           $pdf->Cell(0,0,'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.',0,0,'C');
                           $pdf->Ln(3);
                           $pdf->SetFont('Arial','',14);
                           $pdf->Cell(0,10,'(An Autonomous Institution, Affiliated to Anna University, Chennai)',0,0,'C');
                           $pdf->Ln(8);
                           $pdf->SetFont('Arial','B',13);
                           $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                           $pdf->Ln(6);
                           $pdf->SetFont('Arial','B',12);
                           $pdf->Cell(0,10,'PROFORMA 3 - HALL WISE ABSENTEES STATEMENT',0,0,'C');
                           $pdf->Ln(6);
                           $pdf->SetXY(10,35);
                           $pdf->SetFont('Arial','B',12);
                           $pdf->Cell(0,10,'Date of Examination: '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                           $pdf->Ln(5);
                           $pdf->SetXY(10,40);
                           $pdf->SetFont('Arial','B',12);
                           $pdf->Cell(0,10,'Session: '.$session,0,0,'L');
                           $pdf->SetFont('Arial','B',12);
                           $pdf->Cell(0,10,'Block Name: '.$row->block_name,0,0,'R');
                           $pdf->Ln(10);
                           $pdf->SetX(10);
                           $pdf->SetFont('Arial','B',12);
                           $pdf->SetWidths(array(70,26,144,40));
                           $pdf->SetAligns(array('C','C','C','C'));
                           $pdf->Row_Custom6(array('','Subject & Department','Register Numbers of Absentees','Signature of HS'));
                           $pdf->SetX(10);
                           $pdf->SetFont('Arial','B',12);
                            $pdf->Cell(280,6,$row->room_name,1,1,'C');
                           }
                       $subject_code=$row2->subject_code;
                       if(strlen($row2->register_no)==13)
                       {
                         $branch=substr($row2->register_no,6,-3);// eg 3122211001001 it returns 1001 and remove 312221 from begining and 001 at the end
                         $batch=substr($row2->register_no,4,-7);// eg 3122211001001 it returns 21 and remove 3122 from begining and 1001001 at the end
                         $reg='3122'.$batch.$branch.'%';
                      }else if(strlen($row2->register_no)==9){
                         $branch=substr($row2->register_no,2,-3); // eg 201001001 it returns 201001
                          $batch=substr($row2->register_no,0,-7);// eg 201001001 it returns 20
                         $reg=$batch.$branch.'%';
                        } else{
                          $branch=$row2->register_no;
                          $reg=$row2->register_no;
                          }
                          if (in_array($subject_code.$batch.$branch,$subjects)) {
                          } else {
                            if (in_array($branch.$batch.$subject_code,$program)) {
                            } else {
                              if($branch==1111){
                                $this->db->select("a.register_no,a.year_of_joining,b.subject_code,b.block_id,b.room_id,b.row,b.col,b.seat_no");
                                $this->db->from('student a');
                                $this->db->join('seatings b','a.register_no=b.register_no');
                                $this->db->where(array('b.block_id'=>$block,'b.room_id'=>$room_id,'b.exam_date'=>$examdate,'b.session'=>$session,'a.register_no'=>$reg));
                                $sql2=$this->db->get();
                              }else{
                                $this->db->select("*");
                                $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'subject_code'=>$subject_code,'exam_date'=>$examdate,'session'=>$session));
                                $this->db->where('register_no like "'.$reg.'"');
                                $sql2=$this->db->get('seatings');
                                }
                                 //var_dump($sql2);
                                  $br=$this->GM->get_branch_info($branch);
                                     $arr=array();
                                     if($sql2->num_rows() >0){
                                            foreach ($sql2->result() as $val) {
                                               $arr[]=$val->register_no;
                                               }
                                       }
                                       sort($arr);
                                     //  var_dump($arr);
                                      $max=max($arr);
                                      $min=min($arr);
                                     $continuos_nos=TRUE;
   								                    $except=array();
                                     for($i=$min;$i<=$max;$i++){
                                     if(in_array($i,$arr))
                                     {
                                     }else{
   									                   $except[]=$i;
                       									  if(count($except) >2){
                       										 $continuos_nos=FALSE;
                                            break;
                       									  }
                                       }
                                     }
                                     if(count($arr)==1){
                                          $pdf->SetX(10);
                                          $pdf->SetFont('Arial','',11);
                                           $pdf->SetWidths(array(70,26,144,40));
                                          $pdf->SetAligns(array('C','C','C','C'));
                                          $pdf->Row_custom7(array($min,$subject_code.'    '.$br['abbr'].' ('.count($arr).')',' ',' '));
                                      }else if(count($arr)==2){
                                          $pdf->SetX(10);
                                          $pdf->SetFont('Arial','',11);
                                          $pdf->SetWidths(array(70,26,144,40));
                                          $pdf->SetAligns(array('C','C','C','C'));
                                          $pdf->Row_custom7(array($min.' & '.$max,$subject_code.'    '.$br['abbr'].' ('.count($arr).')',' ',' '));
                                       }else{
                                         if($continuos_nos==FALSE){
                                              $numbers='';
                                             foreach ($arr as $value) {
                                               $numbers.=$value.', ';
                                               }
                                                $pdf->SetX(10);
                                                $pdf->SetFont('Arial','',11);
                                                 $pdf->SetWidths(array(70,26,144,40));
                                                $pdf->SetAligns(array('C','C','C','C'));
                                                $pdf->Row(array(substr($numbers,0,-2),$subject_code.'    '.$br['abbr'].' ('.count($arr).')',' ',' '));
                                           }else if($continuos_nos==TRUE){
                                             $pdf->SetX(10);
                                             $pdf->SetFont('Arial','',11);
                                             $pdf->SetWidths(array(35,35,26,144,40));
                                             $pdf->SetAligns(array('C','C','C','C','C'));
                                             if(count($arr) >14){
                                                 $pdf->Row_custom5(array($min,$max,$subject_code.'    '.$br['abbr'].' ('.count($arr).')',' ',' '));
                                             }else{
                                                $pdf->Row_custom8(array($min,$max,$subject_code.'    '.$br['abbr'].' ('.count($arr).')',' ',' '));
                                               }
                                             }
                                        }
                                        if($pdf->GetY() >=180){
                                          $new_page = true;
                                          }
                                array_push($program,$branch.$batch.$subject_code);
                            }
                                array_push($subjects,$subject_code.$batch.$branch);
                          }
                        if($pdf->GetY() >=160){
                          $new_page = true;
                          }
                     }
                     }
                 }
               }
             ob_end_clean();
                  $pdf->Output('Hall Wise Absentees Report - '.$block_name.' - '.date("d.m.Y", strtotime($examdate)).'.pdf','I');
               ob_end_flush();
      }

      public function quesition_paper_cover($cycle,$examdate,$session){
               $_SESSION['block_report']=FALSE;
               $_SESSION['room_report']=FALSE;
                $_SESSION['absent_report']=FALSE;
                 ob_start();
              define('FPDF_FONTPATH',APPPATH .'plugins/font/');
               require(APPPATH .'plugins/fpdf.php');
               require(APPPATH .'plugins/mc_table.php');
               require(APPPATH .'plugins/rotate.php');
               require(APPPATH .'plugins/pdf_seating.php');
               $session2=date("M", strtotime($cycle));
               if(strtolower($session2)=='may') $month='April / May';
               if(strtolower($session2)=='nov') $month='November / December';
               $year  = date("Y", strtotime($cycle));
               $session2   = $month.' '.$year;
               if($session =='FN'){
                 $ses='FORENOON';
                 }else{
                 $ses='AFTERNOON';
                }
            $pdf = new PDF('P', 'mm', array(210,297));
            $pdf->SetTitle('Quesition Paper Cover - '.date("d.m.Y", strtotime($examdate)).' ['.$session.']' );
            $pdf->SetMargins(6, 2, 6, 2);//(5, 2, 5, 2)
            $pdf->AliasNbPages();
             $new_page=TRUE;
              $block_name='';
              $qsubjects=array();
               $this->db->select('a.block_id,a.block_name,a.room_id,a.room_name,a.columns,a.rows,a.strength');
               $this->db->from('blocks a');
               $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id');
               $this->db->where(array('b.exam_date'=>$examdate,'b.session'=>$session,'b.status'=>1));
               $this->db->order_by('b.room_id');
               $query=$this->db->get();
               if($query->num_rows() >0){
                   foreach ($query->result() as $row) {
                     $block=$row->block_id;
                     $room_id=$row->room_id;
                     $rows=$row->rows;
                     $columns=$row->columns;
                     $block_name=$row->block_name;
                     $room_name=$row->room_name;
                     $this->db->select("*");
                     $this->db->where(array('block_id'=>$block,'room_id'=>$room_id,'exam_date'=>$examdate,'session'=>$session));
                     $this->db->order_by('row asc,col asc');
                     $sql=$this->db->get('seatings');
                     if($sql->num_rows() >0){
                        $total_count=$sql->num_rows();
                        $program=array();
                        $subjects=array();
                        $batch='';
                        $branch='';
                         $pdata=array();
                          $n=0;
                      /*   if ($new_page) {

                          } */

                            foreach ($sql->result() as $row2) {
                           $subject_code=$row2->subject_code;
                           $stud=$this->GM->get_student_info($row2->register_no);
                           $branch = $stud['program'];

                           if (in_array($subject_code.$branch,$subjects)) {
                           } else {
                             //if (in_array($branch.$subject_code,$program)) {
                            // } else {

                                 $this->db->select("a.register_no,a.year_of_joining,b.subject_code,b.block_id,b.room_id,b.row,b.col,b.seat_no");
                                 $this->db->from('student a');
                                 $this->db->join('seatings b','a.register_no=b.register_no');
                                 $this->db->where(array('b.block_id'=>$block,'b.room_id'=>$room_id,'b.exam_date'=>$examdate,'b.session'=>$session,'a.program'=>$branch));
                                 $sql2=$this->db->get();

                                   $br=$this->GM->get_branch_info($branch);
                                      $arr=array();
                                      if($sql2->num_rows() >0){
                                             foreach ($sql2->result() as $val) {
                                                $arr[]=$val->register_no;
                                                }
                                        }
                                       $regular_count=$arrear_count=0;
                                      foreach ($arr as $value) {
                                        $this->db->select('count(a.registration_id) as count');
                                        $this->db->from('student_course_registration a');
                                        $this->db->join('mapping b','a.registration_id=b.registration_id');
                                        $this->db->where(array('a.register_no'=>$value,'a.subject_code'=>$subject_code));
                                        $regcount=$this->db->get();
                                        $regcountres=$regcount->row()->count;
                                        if($regcountres >1){
                                           $arrear_count=$arrear_count+1;
                                         }else if($regcountres==1){
                                           $regular_count=$regular_count+1;
                                         }
                                      }


                                              //$pdf->SetX(10);
                                            //  $pdf->SetFont('Arial','',11);
                                              //$pdf->SetWidths(array(40,37.5,37.5,37.5,37.5));
                                              //$pdf->SetAligns(array('C','C','C','C','C'));
                                              if($regular_count >0 && $arrear_count >0){
                                              //  $pdf->Row(array($br['abbr'].'('.$branch.')',$subject_code,$regular_count,$subject_code,$arrear_count));
                                                $pdata[]=array($br['abbr'].'('.$branch.')',$subject_code,$regular_count,$subject_code,$arrear_count);
                                              }else if($regular_count >0 && $arrear_count ==0){
                                                // $pdf->Row(array($br['abbr'].'('.$branch.')',$subject_code,$regular_count,'',''));
                                                 $pdata[]=array($br['abbr'].'('.$branch.')',$subject_code,$regular_count,'','');
                                              }else if($regular_count ==0 && $arrear_count >0){
                                                $pdata[]=array($br['abbr'].'('.$branch.')','','',$subject_code,$arrear_count);
                                              //   $pdf->Row(array($br['abbr'].'('.$branch.')','','',$subject_code,$arrear_count));
                                              }
                                               $n++;

                                         //}
                                // array_push($program,$branch.$subject_code);
                             //}
                                 array_push($subjects,$subject_code.$branch);
                           }
                           $qsubjects[$room_id]['count']=$n;
                            $qsubjects[$room_id]['block']=strtoupper($row->block_name.' - '.$room_name);
                            $qsubjects[$room_id]['data']=$pdata;

                           }

                       }
                   }
                 }
                 array_multisort(array_column($qsubjects, 'count'), SORT_ASC, $qsubjects);

                 //var_dump($qsubjects);
                 $single=$double=$triple=array();
                 foreach($qsubjects as $room_id =>$key){
                 	 $student_count  =$key['count'];

                   if($student_count <=3){
                     $triple[$room_id]['block']=$key['block'];
                     $triple[$room_id]['data']=$key['data'];
                   }else if($student_count >3 && $student_count <=8){
                      $double[$room_id]['block']=$key['block'];
                      $double[$room_id]['data']=$key['data'];
                    }else if($student_count >8){
                      $single[$room_id]['block']=$key['block'];
                      $single[$room_id]['data']=$key['data'];
                    }

                  }
                    $no_rows=0;
                    $first=$second=$third=0;
                   foreach($triple as $room_id =>$key){
                             if($no_rows==3){
                              $new_page=true;
                               $no_rows=0;
                                 $first=$second=$third=0;
                              }else{

                              $new_block=true;
                             }
                      foreach ($key['data'] as $d ) {

                        if($second==3){
                          if(count($key['data']) >2){
                            $new_page=true;
                             $no_rows=0;
                             $first=$second=$third=0;
                          }
                        }
                                  if($new_page==true) {
                                          $new_page=false;
                                          $new_block=false;
                                          $pdf->AddPage();
                                          $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                                          $pdf->SetY(6);
                                          $pdf->SetFont('Arial', 'B', 14);
                                          $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                                          $pdf->Ln(6);
                                          //$pdf->SetX(45);
                                          $pdf->SetFont('Arial', '', 11);
                                          $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                                          $pdf->Ln(6);
                                          // $pdf->SetFont('Arial', 'B', 13);
                                          // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                                          $pdf->Ln(8);
                                          $pdf->SetFont('Arial','B',13);
                                          $pdf->Cell(0,10,strtoupper($key['block']),0,0,'C');
                                           $pdf->Ln(6);
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'QUESTION PAPER COVER',0,0,'C');

                                          $pdf->Ln(8);
                                           $pdf->SetX(10);
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                                          $pdf->Ln(6);
                                          $pdf->SetX(10);
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                                          $pdf->Ln(8);

                                          $pdf->SetX(10);
                                          $pdf->SetFont('Arial','B',11);
                                          $pdf->SetWidths(array(40,75,75));
                                          $pdf->SetAligns(array('C','C','C'));
                                          $pdf->Row_Custom10(array('BRANCH','',''));
                                      }

                                      if ($new_block==true) {
                                          $new_page=false;
                                          $new_block=false;
                                          if($no_rows==1){
                                              $pdf->SetXY(8,100);
                                            }else if($no_rows==2){
                                             $pdf->SetXY(8,190);
                                            }
                                          $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, $pdf->GetY()+12, 25, 18);

                                          $pdf->SetFont('Arial', 'B', 14);
                                          $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                                          $pdf->Ln(6);
                                          //$pdf->SetX(45);
                                          $pdf->SetFont('Arial', '', 11);
                                          $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                                          $pdf->Ln(6);
                                          // $pdf->SetFont('Arial', 'B', 13);
                                          // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                                          $pdf->Ln(8);
                                          $pdf->SetFont('Arial','B',13);
                                          $pdf->Cell(0,10,strtoupper($key['block']),0,0,'C');
                                           $pdf->Ln(6);
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'QUESTION PAPER COVER',0,0,'C');

                                          $pdf->Ln(8);
                                           $pdf->SetX(10);
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                                          $pdf->Ln(6);
                                          $pdf->SetX(10);
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                                          $pdf->Ln(8);

                                          $pdf->SetX(10);
                                          $pdf->SetFont('Arial','B',11);
                                          $pdf->SetWidths(array(40,75,75));
                                          $pdf->SetAligns(array('C','C','C'));
                                          $pdf->Row_Custom10(array('BRANCH','',''));
                                      }
                                      $pdf->SetXY(10,$pdf->GetY());
                                      $pdf->SetFont('Arial','',11);
                                      $pdf->SetWidths(array(40,37.5,37.5,37.5,37.5));
                                      $pdf->SetAligns(array('C','C','C','C','C'));
                                      $pdf->Row($d);

                       if($no_rows==0){
                         $first++;
                       }else if($no_rows==1){
                         $second++;
                       }else if($no_rows==2){
                         $third++;
                       }
                   }
                      $pdf->Line(0, $pdf->GetY()+7, 210, $pdf->GetY()+7);

                    $no_rows++;
                 }

                foreach($double as $room_id =>$key){
                          if($no_rows==2){
                           $new_page=true;
                            $no_rows=0;
                           }else{
                           $new_block=true;
                          }
                   foreach ($key['data'] as $d ) {
                               if($new_page==true) {
                                       $new_page=false;
                                       $new_block=false;
                                       $pdf->AddPage();
                                       $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                                       $pdf->SetY(6);
                                       $pdf->SetFont('Arial', 'B', 14);
                                       $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                                       $pdf->Ln(6);
                                       //$pdf->SetX(45);
                                       $pdf->SetFont('Arial', '', 11);
                                       $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                                       $pdf->Ln(6);
                                       // $pdf->SetFont('Arial', 'B', 13);
                                       // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                                       $pdf->Ln(8);
                                       $pdf->SetFont('Arial','B',13);
                                       $pdf->Cell(0,10,strtoupper($key['block']),0,0,'C');
                                        $pdf->Ln(6);
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'QUESTION PAPER COVER',0,0,'C');

                                       $pdf->Ln(8);
                                        $pdf->SetX(10);
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                                       $pdf->Ln(6);
                                       $pdf->SetX(10);
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                                       $pdf->Ln(8);

                                       $pdf->SetX(10);
                                       $pdf->SetFont('Arial','B',11);
                                       $pdf->SetWidths(array(40,75,75));
                                       $pdf->SetAligns(array('C','C','C'));
                                       $pdf->Row_Custom10(array('BRANCH','',''));
                                   }

                                   if ($new_block==true) {
                                       $new_page=false;
                                       $new_block=false;
                                       if($no_rows==1){
                                           $pdf->SetXY(8,140);
                                         }
                                       $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, $pdf->GetY()+12, 25, 18);

                                       $pdf->SetFont('Arial', 'B', 14);
                                       $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                                       $pdf->Ln(6);
                                       //$pdf->SetX(45);
                                       $pdf->SetFont('Arial', '', 11);
                                       $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                                       $pdf->Ln(6);
                                       // $pdf->SetFont('Arial', 'B', 13);
                                       // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                                       $pdf->Ln(8);
                                       $pdf->SetFont('Arial','B',13);
                                       $pdf->Cell(0,10,strtoupper($key['block']),0,0,'C');
                                        $pdf->Ln(6);
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'QUESTION PAPER COVER',0,0,'C');

                                       $pdf->Ln(8);
                                        $pdf->SetX(10);
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                                       $pdf->Ln(6);
                                       $pdf->SetX(10);
                                       $pdf->SetFont('Arial','B',12);
                                       $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                                       $pdf->Ln(8);

                                       $pdf->SetX(10);
                                       $pdf->SetFont('Arial','B',11);
                                       $pdf->SetWidths(array(40,75,75));
                                       $pdf->SetAligns(array('C','C','C'));
                                       $pdf->Row_Custom10(array('BRANCH','',''));
                                   }
                                   $pdf->SetXY(10,$pdf->GetY());
                                   $pdf->SetFont('Arial','',11);
                                   $pdf->SetWidths(array(40,37.5,37.5,37.5,37.5));
                                   $pdf->SetAligns(array('C','C','C','C','C'));
                                   $pdf->Row($d);

                }
                   $pdf->Line(0, $pdf->GetY()+7, 210, $pdf->GetY()+7);

                 $no_rows++;
              }

              foreach($single as $room_id =>$key){
                         $new_page=true;
                 foreach ($key['data'] as $d ) {
                             if($new_page==true) {
                                     $new_page=false;
                                     $pdf->AddPage();
                                     $pdf->Image(base_url().'assets/images/ssn_logo3.png', 8, 13, 25, 18);
                                     $pdf->SetY(6);
                                     $pdf->SetFont('Arial', 'B', 14);
                                     $pdf->Cell(0, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603 110.', 0, 0, 'C');
                                     $pdf->Ln(6);
                                     //$pdf->SetX(45);
                                     $pdf->SetFont('Arial', '', 11);
                                     $pdf->Cell(0, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 0, 'C');
                                     $pdf->Ln(6);
                                     // $pdf->SetFont('Arial', 'B', 13);
                                     // $pdf->Cell(0, 10, 'Office of the Controller of Examinations', 0, 0, 'C');
                                     $pdf->SetFont('Arial','B',12);
                                     $pdf->Cell(0,10,'END SEMESTER EXAMINATIONS, '.strtoupper($session2),0,0,'C');
                                     $pdf->Ln(8);
                                     $pdf->SetFont('Arial','B',13);
                                     $pdf->Cell(0,10,strtoupper($key['block']),0,0,'C');
                                      $pdf->Ln(6);
                                     $pdf->SetFont('Arial','B',12);
                                     $pdf->Cell(0,10,'QUESTION PAPER COVER',0,0,'C');

                                     $pdf->Ln(8);
                                      $pdf->SetX(10);
                                     $pdf->SetFont('Arial','B',12);
                                     $pdf->Cell(0,10,'Date of Examination : '.date("d.m.Y", strtotime($examdate)),0,0,'L');
                                     $pdf->Ln(6);
                                     $pdf->SetX(10);
                                     $pdf->SetFont('Arial','B',12);
                                     $pdf->Cell(0,10,'Session : '.$ses,0,0,'L');
                                     $pdf->Ln(8);

                                     $pdf->SetX(10);
                                     $pdf->SetFont('Arial','B',11);
                                     $pdf->SetWidths(array(40,75,75));
                                     $pdf->SetAligns(array('C','C','C'));
                                     $pdf->Row_Custom10(array('BRANCH','',''));
                                 }
                                 $pdf->SetXY(10,$pdf->GetY());
                                 $pdf->SetFont('Arial','',11);
                                 $pdf->SetWidths(array(40,37.5,37.5,37.5,37.5));
                                 $pdf->SetAligns(array('C','C','C','C','C'));
                                 $pdf->Row($d);

              }
                 $pdf->Line(0, $pdf->GetY()+7, 210, $pdf->GetY()+7);

            }

               ob_end_clean();
                $pdf->Output('Quesition Paper Cover - '.$block_name.' - '.date("d.m.Y", strtotime($examdate)).'['.$session.']' .'.pdf','I');
                ob_end_flush();
        }
    public function print_seating_numbers($noofpage){
      $_SESSION['daywise_abstract_statement']=FALSE;
     $_SESSION['consolidated_absentees_statement']=FALSE;
     $_SESSION['absentees_statement']=FALSE;
     $_SESSION['student_result']=FALSE;
     $_SESSION['student_reval_result']=FALSE;
     $_SESSION['despatch_answer_packets']=FALSE;
      $_SESSION['central_valuation']=FALSE;
      ob_start();
     define('FPDF_FONTPATH',APPPATH .'plugins/font/');
             require(APPPATH .'plugins/fpdf.php');
             require(APPPATH .'plugins/mc_table.php');
             require(APPPATH .'plugins/rotate.php');
             require(APPPATH .'plugins/pdf0.php');
            $pdf = new PDF('P', 'mm','A4');
             $pdf->SetTitle('Seating Numbers');
            $pdf->SetMargins(6, 2, 6, 2);//(5, 2, 5, 2)
          //  $pdf->AddPage();
                  //   $new_page = TRUE;
                          $sno=1;
                        for($k=0;$k<$noofpage;$k++){
                          //$pdf->SetMargins(6, 2, 6, 2);
                          $pdf->AddPage();
                          $i=18;
                          $j=20;
                       for($x=1;$x<=7;$x++){
                         //$pdf->SetXY(18,35);
                         // $pdf->SetFont('Arial','B',65);
                         // $pdf->SetWidths(array(60,60,60));
                         // $pdf->SetAligns(array('C','C','C'));
                         // $pdf->Row_custom($sno++,$sno++,$sno++);
                         if($sno==25){
                           $pdf->SetXY($i,$j);
                           $pdf->SetFont('Arial', 'B', 65);
                           $pdf->Cell(35, 6,$sno++, 0, 0,'C');
                           $sno=1;
                           $i=$i+70;
                           }else{
                             $pdf->SetXY($i,$j);
                             $pdf->SetFont('Arial', 'B', 65);
                             $pdf->Cell(35, 6,$sno++, 0, 0,'C');
                             }

                            if($sno==25){
                              $pdf->SetXY($i+70, $j);
                              $pdf->SetFont('Arial', 'B', 65);
                              $pdf->Cell(35, 6,$sno++, 0, 0,'C');
                               $sno=1;
                               $i=$i+135;
                              }else{
                                $pdf->SetXY($i+70, $j);
                                $pdf->SetFont('Arial', 'B', 65);
                                $pdf->Cell(35, 6,$sno++, 0, 0,'C');
                                }
                         if($sno==25){
                           $pdf->SetXY($i+135, $j);
                           $pdf->SetFont('Arial', 'B', 65);
                           $pdf->Cell(35, 6,$sno++, 0, 0,'C');
                           $sno=1;
                           $i=18;
                           }else{
                             $pdf->SetXY($i+135,$j);
                             $pdf->SetFont('Arial', 'B', 65);
                             $pdf->Cell(35, 6,$sno++, 0, 0,'C');
                             }
                             $j=$j+$x;
                             $i=18;
                             $j=$j+25;
                             // if($x==6){
                             //   $_SESSION['sno_1']= $sno++;
                             //   $_SESSION['sno_2']= $sno++;
                             //   $_SESSION['sno_3']= $sno++;
                             // }
                         }
                         }
   ob_end_clean();
      $pdf->Output('Room Numbers'.'.pdf','I');
       ob_end_flush();
      }
         public function absentees_statement_pdf($cycle,$examdate,$session){
           $_SESSION['absentees_statement']=TRUE;
           $_SESSION['daywise_abstract_statement']=FALSE;
           $_SESSION['consolidated_absentees_statement']=FALSE;
          $_SESSION['student_result']=FALSE;
             $_SESSION['student_reval_result']=FALSE;
          $_SESSION['despatch_answer_packets']=FALSE;
              $_SESSION['central_valuation']=FALSE;
           ob_start();
           define('FPDF_FONTPATH',APPPATH .'plugins/font/');
            require(APPPATH .'plugins/fpdf.php');
            require(APPPATH .'plugins/mc_table.php');
            require(APPPATH .'plugins/rotate.php');
            require(APPPATH .'plugins/pdf0.php');
           $pdf = new PDF('P', 'mm','A4');
           $date=date("Y-m-d", strtotime($examdate));
         if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
         if(strtolower(date("M", strtotime($cycle)))=='nov') $month='Nov / Dec';
         $year  = date("Y", strtotime($cycle));
         $session2  = $month.' '.$year;
         $examdate =date("d-m-Y", strtotime($examdate));
         $pdf->SetTitle('Absentees Statement '.' '.$session2.' ('.$examdate.'['.$session.'])');
         $pdf->SetMargins(6, 2, 6, 2);
          $pdf->AliasNbPages();
           $new_page = TRUE;
          $sno=1;
             $this->db->select('distinct(b.subject_code) as subcode');
             $this->db->from('subject a');
             $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
             $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
             $this->db->join('mapping d','c.registration_id=d.registration_id');
             $this->db->join('student e','c.register_no=e.register_no');
             $this->db->where(array('b.exam_date'=>date("Y-m-d", strtotime($examdate)),'b.cycle'=>$cycle,'b.session'=>$session,'d.exam_registration_date'=>$cycle,'e.status'=>'active'));
             $this->db->order_by('c.semester asc,e.program asc');
             $sql=$this->db->get();
              $overall_absentcount=$overall_sacount=$overall_total_present=0;
            if($sql->num_rows() >0){
              foreach ($sql->result() as $row1) {
                $subject_code =$row1->subcode;
			         	$ksub=$this->GM->get_subject_info($subject_code);
                $subname      =$ksub['subname'];
                $regulation   =$ksub['regulation'];
                $programs=array();
                $this->db->select('distinct(a.program)');
                $this->db->from('student a');
                $this->db->join('student_course_registration b','a.register_no=b.register_no');
                $this->db->join('mapping c','b.registration_id=c.registration_id');
                $this->db->where(array('c.exam_registration_date'=>$cycle,'b.subject_code'=>$subject_code,'a.status'=>'active'));
                $this->db->order_by('a.program');
                $sql2=$this->db->get();
                    if($sql2->num_rows() >0){
                  foreach($sql2->result() as $row2){
                    $programs[]=$row2->program;
                    }
                   }
                if(substr($subject_code,0,1)=='U'){
                   $degree='B.E / B.Tech';
                  }else{
                    $degree='M.E / M.Tech / M.B.A / PhD';
                    }
               foreach($programs as $program){
                 $this->db->select('distinct(b.semester)');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b','a.register_no=b.register_no');
                 $this->db->join('mapping c','b.registration_id=c.registration_id');
                 $this->db->join('exam_timetable d','b.subject_code=d.subject_code and c.exam_registration_date=d.cycle' );
                 $this->db->where(array('c.exam_registration_date'=>$cycle,'a.program'=>$program,'d.exam_date'=>date('Y-m-d',strtotime($date)),'d.session'=>$session,'d.subject_code'=>$subject_code,'a.status'=>'active'));
                 $this->db->order_by('a.register_no');
                 $kquery2=$this->db->get();
                foreach($kquery2->result() as $krow){
                  $sem=$krow->semester;
                 $student_present=0;
                 $absentcount=0;
                  $sacount=0;
                 $present=array();
                 $absentees='';
                 $sa='';
                     $branch=$this->GM->get_branch_info($program);
                     if($subject_code=='UGE2177' || $subject_code=='UGE3176'){
                          if($session=='FN'){
                            $ses='Forenoon (09.30 A.M. to 12.30 PM)';
                            $this->db->select('a.dummyno,a.status,a.register_no,a.subject_code,a.semester,a.regulation,a.exam_date,a.cycle,a.status');
                            $this->db->from('dummyno a');
                            $this->db->join('student b','a.register_no=b.register_no');
                            $this->db->where(array('a.exam_date'=>date('Y-m-d',strtotime($date)),'a.subject_code'=>$subject_code,'a.semester'=>$sem,'a.cycle'=>$cycle,'b.status'=>'active'));
                            $this->db->where_in('b.program',array(3001,3002,3003,5002));
							//$program=array(1001,1002,1003,3001,3002,3003,5001,5002);
                            $this->db->where('b.program',$program);
                             $this->db->where_in('a.status',array(1,3));
                            $this->db->order_by('a.dummyno');
                             $query = $this->db->get();
                            }else{
                             $ses='Afternoon (01.30 P.M. to 04.30 PM)';
                             $this->db->select('a.dummyno,a.status,a.register_no,a.subject_code,a.semester,a.regulation,a.exam_date,a.cycle,a.status');
                             $this->db->from('dummyno a');
                             $this->db->join('student b','a.register_no=b.register_no');
                             $this->db->where(array('a.exam_date'=>date('Y-m-d',strtotime($date)),'a.subject_code'=>$subject_code,'a.semester'=>$sem,'a.cycle'=>$cycle,'b.status'=>'active'));
                             $this->db->where_in('b.program',array(1001,1002,1003,5001));
                              $this->db->where('b.program',$program);
                              $this->db->where_in('a.status',array(1,3));
                             $this->db->order_by('a.dummyno');
                              $query = $this->db->get();
                            }
                            //$program=array(1001,1002,1003,3001,3002,3003,5001,5002);
                       }else{
                         $this->db->select('a.register_no,b.status');
                         $this->db->from('student a');
                         $this->db->join('dummyno b','a.register_no=b.register_no');
                         $this->db->where(array('b.exam_date'=>date('Y-m-d',strtotime($date)),'a.program'=>$program,'b.subject_code'=>$subject_code,'b.semester'=>$sem,'b.cycle'=>$cycle,'a.status'=>'active'));
                         $this->db->where_in('b.status',array(1,3));
                         $this->db->order_by('a.register_no');
                          $query = $this->db->get();
                         }
                           foreach($query->result() as $row3)
                             {
                                if($row3->status==1){
                                  $absentees.=$row3->register_no.'(AB), ';
                                 $absentcount=$absentcount+1;
                                 $overall_absentcount++;
                                  }else if($row3->status==3){
                                    $absentees.=$row3->register_no.'(SA), ';
                                   $sacount=$sacount+1;
                                   $overall_sacount++;
                                    }
                             }



                             $this->db->select('distinct(a.register_no),b.semester');
                             $this->db->from('student a');
                             $this->db->join('student_course_registration b','a.register_no=b.register_no');
                             $this->db->join('mapping c','b.registration_id=c.registration_id');
                             $this->db->join('exam_timetable d','b.subject_code=d.subject_code and c.exam_registration_date=d.cycle' );
                             $this->db->where(array('c.exam_registration_date'=>$cycle,'a.program'=>$program,'b.semester'=>$sem,'d.exam_date'=>date('Y-m-d',strtotime($date)),'d.session'=>$session,'d.subject_code'=>$subject_code,'a.status'=>'active'));
                             $this->db->order_by('a.register_no');
                             $query2=$this->db->get();
                             foreach($query2->result() as $row4)
                              {
                                $semester=$row4->semester;
                                 $present[]=$row4->register_no;
                                 $student_present=$student_present+1;
                                 $overall_total_present++;
                               }
                               $total_present=count($present)-$absentcount-$sacount;
                                 $absentees=substr($absentees,0,-2);
                                if($absentees=='') $absentees='-';
                              //  $sa=substr($sa,0,-2);
                              // if($sa=='') $sa='-';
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
                                        // $pdf->Cell(0, 10, 'End Semester Theory Examinations '.'('.$degree.')'.' - '.strtoupper($session2).' - [R - '.$regulation.']', 0, 0, 'C');
                                        $pdf->Cell(0, 10, 'End Semester Theory Examinations '.'('.$degree.')'.' - '.strtoupper($session2), 0, 0, 'C');
                                         $pdf->Ln(6);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Proforma 2 - Absentees Statement ', 0, 0, 'C');
                                         $pdf->Ln(10);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Date of Examination: '.$examdate, 0, 0, 'L');
                                         $pdf->Ln(6);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Session: '.$session, 0, 0, 'L');
                                          $pdf->Ln(8);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial','',10);
                                         $pdf->SetWidths(array(12,26,10,20,29,10,10,83));
                                         $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
                                         $pdf->Row_Header(array('S.No.','Course & Branch','Sem','Subject Code','No. of Students Present','AB','SA','Register Nos'));
                                       }
                                       $pdf->SetX(5);
                                       $pdf->SetFont('Arial','',10);
                                     $pdf->SetWidths(array(12,26,10,20,29,10,10,83));
                                       $pdf->SetAligns(array('C','L','C','C','C','C','C','L'));
                                       if($branch['degree']=='M.B.A.' || $branch['degree']=='PhD' || $branch['degree']=='M.Tech. Integ.'){
                                         $br=$branch['degree'];
                                       }else{
                                         $br=$branch['degree'].' '.$branch['abbr'];
                                       }
                                        $pdf->Row(array($sno++,$br,$semester,$subject_code,$total_present,$absentcount,$sacount,$absentees));
                                        if($pdf->GetY() >265){
                                          $pdf->SetX(5);
                                          $pdf->SetFont('Arial','B',10);
                                           $pdf->SetWidths(array(68,29,10,10,83));
                                          $pdf->SetAligns(array('C','C','C','C','L'));
                                            $pdf->Row(array('',$overall_total_present-$overall_absentcount-$overall_sacount,$overall_absentcount,$overall_sacount,''));
                                          $new_page=true;
                                          }

                                  }
                     }
          }
          $pdf->SetX(5);
          $pdf->SetFont('Arial','B',10);
          $pdf->SetWidths(array(68,29,10,10,83));
         $pdf->SetAligns(array('C','C','C','C','L'));
          $pdf->Row(array('',$overall_total_present-$overall_absentcount-$overall_sacount,$overall_absentcount,$overall_sacount,''));
              }
              ob_end_clean();
         $pdf->Output('Absentees Statement '.' '.$session2.' ('.$examdate.'['.$session.'])'.'.pdf','I');
          ob_end_flush();
         }
         public function consolidated_absentees_statement_pdf($cycle,$examdate,$session){
           $_SESSION['consolidated_absentees_statement']=TRUE;
           $_SESSION['daywise_abstract_statement']=FALSE;
           $_SESSION['absentees_statement']=FALSE;
            $_SESSION['student_result']=FALSE;
               $_SESSION['student_reval_result']=FALSE;
            $_SESSION['despatch_answer_packets']=FALSE;
                $_SESSION['central_valuation']=FALSE;
           ob_start();
           define('FPDF_FONTPATH',APPPATH .'plugins/font/');
            require(APPPATH .'plugins/fpdf.php');
            require(APPPATH .'plugins/mc_table.php');
            require(APPPATH .'plugins/rotate.php');
            require(APPPATH .'plugins/pdf0.php');
           $pdf = new PDF('P', 'mm','A4');
           $date=date("Y-m-d", strtotime($examdate));
         if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
         if(strtolower(date("M", strtotime($cycle)))=='nov') $month='Nov / Dec';
         $year  = date("Y", strtotime($cycle));
         $session2  = $month.' '.$year;
         $examdate =date("d-m-Y", strtotime($examdate));
         $pdf->SetTitle('Consolidated Absentees Statement '.' '.$session2.' ('.$examdate.'['.$session.'])');
         $pdf->SetMargins(6, 2, 6, 2);
          $pdf->AliasNbPages();
           $new_page = TRUE;
           $sno=1;
           $total_present=$total_sa=$total_absent=0;
             $this->db->select('distinct(b.subject_code) as subcode');
             $this->db->from('subject a');
             $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
             $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
             $this->db->join('mapping d','c.registration_id=d.registration_id');
             $this->db->join('student e','c.register_no=e.register_no');
             $this->db->where(array('b.exam_date'=>date("Y-m-d", strtotime($examdate)),'b.cycle'=>$cycle,'b.session'=>$session,'d.exam_registration_date'=>$cycle,'e.status'=>'active'));
                $this->db->order_by('c.semester,e.program');
            $sql= $this->db->get();
            if($sql->num_rows() >0){
              foreach ($sql->result() as $row1) {
                $subject_code =$row1->subcode;
              //  $subname      =$row1->subject_name;
                //$regulation   =$row1->regulation;
                $subject      =$this->GM->get_subject_info($subject_code);
               $subname      =$subject['subname'];
               $regulation   =$subject['regulation'];
                $programs=array();
                $this->db->select('distinct(a.program)');
                $this->db->from('student a');
                $this->db->join('student_course_registration b','a.register_no=b.register_no');
                $this->db->join('mapping c','b.registration_id=c.registration_id');
                $this->db->where(array('c.exam_registration_date'=>$cycle,'b.subject_code'=>$subject_code,'a.status'=>'active'));
                 $this->db->order_by('a.program');
                $sql2=$this->db->get();
                    if($sql2->num_rows() >0){
                  foreach($sql2->result() as $row2){
                    $programs[]=$row2->program;
                    }
                   }
                   if(substr($subject_code,0,1)=='U'){
                      $degree='B.E / B.Tech';
                     }else{
                       $degree='M.E / M.Tech / M.B.A / PhD';
                       }
               foreach($programs as $program){
                 $this->db->select('distinct(b.semester)');
                 $this->db->from('student a');
                 $this->db->join('student_course_registration b','a.register_no=b.register_no');
                 $this->db->join('mapping c','b.registration_id=c.registration_id');
                 $this->db->join('exam_timetable d','b.subject_code=d.subject_code and c.exam_registration_date=d.cycle' );
                 $this->db->where(array('c.exam_registration_date'=>$cycle,'a.program'=>$program,'d.exam_date'=>date('Y-m-d',strtotime($date)),'d.session'=>$session,'d.subject_code'=>$subject_code,'a.status'=>'active'));
                 $this->db->order_by('a.register_no');
                 $kquery2=$this->db->get();
                foreach($kquery2->result() as $krow){
                  $sem=$krow->semester;
                 $student_present=0;
                 $absentcount=0;
                $sacount=0;
                 $present=array();
                     $branch=$this->GM->get_branch_info($program);
                     if($subject_code=='UGE2177' || $subject_code=='UGE3176'){
                          if($session=='FN'){
                            $ses='Forenoon (10.00 A.M. to 01.00 PM)';
                            $this->db->select('a.dummyno,a.register_no,a.subject_code,a.semester,a.regulation,a.exam_date,a.cycle,a.status');
                            $this->db->from('dummyno a');
                            $this->db->join('student b','a.register_no=b.register_no');
                            $this->db->where(array('a.exam_date'=>date('Y-m-d',strtotime($date)),'a.subject_code'=>$subject_code,'a.semester'=>$sem,'a.cycle'=>$cycle,'b.status'=>'active'));
                            //$this->db->where_in('b.program',array(3002,5001,5002));
                          $this->db->where('b.program',$program);
                              $this->db->where_in('a.status',array(1,3));
                            $this->db->order_by('a.dummyno');
                             $query = $this->db->get();
                            }else{
                             $ses='Afternoon (02.00 P.M. to 05.00 PM)';
                             $this->db->select('a.dummyno,a.register_no,a.subject_code,a.semester,a.regulation,a.exam_date,a.cycle,a.status');
                             $this->db->from('dummyno a');
                             $this->db->join('student b','a.register_no=b.register_no');
                             $this->db->where(array('a.exam_date'=>date('Y-m-d',strtotime($date)),'a.subject_code'=>$subject_code,'a.semester'=>$sem,'a.cycle'=>$cycle,'b.status'=>'active'));
                             //$this->db->where_in('b.program',array(1001,1002,1003,3001,3003));
                            $this->db->where('b.program',$program);
                               $this->db->where_in('a.status',array(1,3));
                             $this->db->order_by('a.dummyno');
                              $query = $this->db->get();
                            }
                       }else{
                         $this->db->select('a.register_no,b.status');
                         $this->db->from('student a');
                         $this->db->join('dummyno b','a.register_no=b.register_no');
                         $this->db->where(array('b.exam_date'=>date('Y-m-d',strtotime($date)),'a.program'=>$program,'b.semester'=>$sem,'b.subject_code'=>$subject_code,'b.cycle'=>$cycle,'a.status'=>'active'));
                          $this->db->where_in('b.status',array(1,3));
                         $this->db->order_by('a.register_no');
                          $query = $this->db->get();
                         }
                           foreach($query->result() as $row3)
                             {
                                if($row3->status==1){
                                  $absentees.=$row3->register_no.'(AB), ';
                                 $absentcount=$absentcount+1;
                                 $total_absent=$total_absent+1;
                                  }else if($row3->status==3){
                                    $absentees.=$row3->register_no.'(SA), ';
                                   $sacount=$sacount+1;
                                   $total_sa=$total_sa+1;
                                    }
                             }
                             $this->db->select('distinct(a.register_no),b.semester');
                             $this->db->from('student a');
                             $this->db->join('student_course_registration b','a.register_no=b.register_no');
                             $this->db->join('mapping c','b.registration_id=c.registration_id');
                             $this->db->join('exam_timetable d','b.subject_code=d.subject_code and c.exam_registration_date=d.cycle' );
                             $this->db->where(array('c.exam_registration_date'=>$cycle,'a.program'=>$program,'b.semester'=>$sem,'d.exam_date'=>date('Y-m-d',strtotime($date)),'d.session'=>$session,'d.subject_code'=>$subject_code,'a.status'=>'active'));
                             $this->db->order_by('a.register_no');
                             $query2=$this->db->get();
                             foreach($query2->result() as $row4)
                              {
                                 $semester=$row4->semester;
                                 $present[]=$row4->register_no;
                                 $student_present=$student_present+1;
                                  $total_present=$total_present+1;
                               }
                               $total_present2=count($present)-$absentcount-$sacount;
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
                                        // $pdf->Cell(0, 10, 'End Semester Theory Examinations '.'('.$degree.')'.' - '.strtoupper($session2).' - [R - '.$regulation.']', 0, 0, 'C');
                                        $pdf->Cell(0, 10, 'End Semester Theory Examinations '.'('.$degree.')'.' - '.strtoupper($session2), 0, 0, 'C');
                                         $pdf->Ln(6);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Proforma 4 - Consolidated Absentees Statement ', 0, 0, 'C');
                                         $pdf->Ln(10);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Date of Examination: '.$examdate, 0, 0, 'L');
                                         $pdf->Ln(6);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Session: '.$session, 0, 0, 'L');
                                          $pdf->Ln(8);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial','',10);
                                         $pdf->SetWidths(array(12,10,20,83,29,10,10,26));
                                         $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
                                         $pdf->Row_Header2(array('S.No.','Sem','Subject Code','Subject Name','No. of Students Present','AB','SA','Course & Branch'));
                                       }
                                       if($branch['degree']=='M.B.A.' || $branch['degree']=='PhD' || $branch['degree']=='M.Tech. Integ.'){
                                         $br=$branch['degree'];
                                       }else{
                                         $br=$branch['degree'].' '.$branch['abbr'];
                                       }
                                       $pdf->SetX(5);
                                       $pdf->SetFont('Arial','',10);
                                     $pdf->SetWidths(array(12,10,20,83,29,10,10,26));
                                       $pdf->SetAligns(array('C','C','C','L','C','C','C','L'));
                                        $pdf->Row(array($sno++,$semester,$subject_code,  $subject['subname'],$total_present2,$absentcount,$sacount,$br));
                                        if($pdf->GetY() >275){
                                          $new_page=true;
                                          }
                                   }
                                 }
                         }
                         $pdf->SetX(5);
                         $pdf->SetFont('Arial','B',10);
                         $pdf->SetWidths(array(125,29,10,10,26));
                         $pdf->SetAligns(array('C','C','C','C','C'));
                         $pdf->Row(array('Total',$total_present-$total_absent-$total_sa,$total_absent,$total_sa,''));
              }
              ob_end_clean();
         $pdf->Output('Consolidated Absentees Statement '.' '.$session2.' ('.$examdate.'['.$session.'])'.'.pdf','I');
          ob_end_flush();
         }
        public function despatch_of_answer_paper_packets($cycle,$examdate,$session){
          $_SESSION['consolidated_absentees_statement']=FALSE;
          $_SESSION['daywise_abstract_statement']=FALSE;
          $_SESSION['absentees_statement']=FALSE;
           $_SESSION['student_result']=FALSE;
              $_SESSION['student_reval_result']=FALSE;
           $_SESSION['despatch_answer_packets']=TRUE;
               $_SESSION['central_valuation']=FALSE;
          ob_start();
          define('FPDF_FONTPATH',APPPATH .'plugins/font/');
           require(APPPATH .'plugins/fpdf.php');
           require(APPPATH .'plugins/mc_table.php');
           require(APPPATH .'plugins/rotate.php');
           require(APPPATH .'plugins/pdf0.php');
          $pdf = new PDF('P', 'mm','A4');
          $date=date("Y-m-d", strtotime($examdate));
        if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
        if(strtolower(date("M", strtotime($cycle)))=='nov') $month='Nov / Dec';
        $year  = date("Y", strtotime($cycle));
        $session2  = $month.' '.$year;
        $examdate =date("d-m-Y", strtotime($examdate));
        $pdf->SetTitle('Despatch of answer paper packets '.' '.$session2.' ('.$examdate.'['.$session.'])');
        $pdf->SetMargins(6, 2, 6, 2);
         $pdf->AliasNbPages();
          $new_page = TRUE;
          $sno=1;
          $total_present=$total_absent=$total_sa=0;
            $this->db->select('distinct(b.subject_code) as subcode');
            $this->db->from('subject a');
            $this->db->join('exam_timetable b','a.subject_code=b.subject_code');
            $this->db->join('student_course_registration c','b.subject_code=c.subject_code');
            $this->db->join('mapping d','c.registration_id=d.registration_id');
            $this->db->join('student e','c.register_no=e.register_no');
            $this->db->where(array('b.exam_date'=>date("Y-m-d", strtotime($examdate)),'b.cycle'=>$cycle,'b.session'=>$session,'d.exam_registration_date'=>$cycle,'e.status'=>'active'));
              $this->db->order_by('c.semester,e.program');
           $sql= $this->db->get();
           if($sql->num_rows() >0){
             $total_present=0;
             $total_absent=0;
             foreach ($sql->result() as $row1) {
               $student_present=0;
               $student_absent=0;
                $student_sa=0;
               $present_count=0;
               $subject_code =$row1->subcode;
               $subject      =$this->GM->get_subject_info($subject_code);
               $subname      =$subject['subname'];
               $regulation   =$subject['regulation'];
               $this->db->select('count(distinct(a.register_no)) as studcount');
               $this->db->from('student a');
               $this->db->join('student_course_registration b','a.register_no=b.register_no');
               $this->db->join('mapping c','b.registration_id=c.registration_id');
               $this->db->where(array('c.exam_registration_date'=>$cycle,'b.subject_code'=>$subject_code,'a.status'=>'active'));
               //$this->db->where_in('a.program',array(3002,5001,5002,7001));
               $this->db->order_by('a.program');
               $sql2=$this->db->get();
                   if($sql2->num_rows() >0){
                    $student_present=$sql2->row()->studcount;
                     $total_present= $total_present+$student_present;
                  }
                  if(substr($subject_code,0,1)=='U'){
                     $degree='B.E / B.Tech';
                    }else{
                      $degree='M.E / M.Tech / M.B.A / PhD';
                      }
                  //  $branch=$this->GM->get_branch_info($program);
                    if($subject_code=='UGE2177' || $subject_code=='UGE3176'){
                         if($session=='FN'){
                           $ses='Forenoon (10.00 A.M. to 01.00 PM)';
                           $this->db->select('a.dummyno,a.register_no,a.subject_code,a.semester,a.regulation,a.exam_date,a.cycle,a.status');
                           $this->db->from('dummyno a');
                           $this->db->join('student b','a.register_no=b.register_no');
                           $this->db->where(array('a.exam_date'=>date('Y-m-d',strtotime($date)),'a.session'=>$session,'a.subject_code'=>$subject_code,'a.cycle'=>$cycle,'b.status'=>'active'));
                           //$this->db->where_in('b.program',array(3002,5001,5002));
						   $this->db->where_in('b.program',array(1001,1002,1003,3001,3002,3003,5001,5004));
						   
                            $this->db->where_in('a.status',array(1,3));
                           $this->db->order_by('a.dummyno');
                            $query = $this->db->get();
                           }else{
                            $ses='Afternoon (02.00 P.M. to 05.00 PM)';
                            $this->db->select('a.dummyno,a.register_no,a.subject_code,a.semester,a.regulation,a.exam_date,a.cycle,a.status');
                            $this->db->from('dummyno a');
                            $this->db->join('student b','a.register_no=b.register_no');
                            $this->db->where(array('a.exam_date'=>date('Y-m-d',strtotime($date)),'a.session'=>$session,'a.subject_code'=>$subject_code,'a.cycle'=>$cycle,'b.status'=>'active'));
                            $this->db->where_in('b.program',array(1001,1002,1003,3001,3003));

                            $this->db->where_in('a.status',array(1,3));
                            $this->db->order_by('a.dummyno');
                             $query = $this->db->get();
                           }
                      }else{
                        $this->db->select('register_no,status');
                        $this->db->where(array('exam_date'=>date('Y-m-d',strtotime($date)),'session'=>$session,'subject_code'=>$subject_code,'cycle'=>$cycle));
                            $this->db->where_in('status',array(1,3));
                         $query = $this->db->get('dummyno');
                        }
                               if($query->num_rows() >0){
                                    foreach($query->result() as $row3)
                                      {
                                         if($row3->status==1){
                                          $total_absent=$total_absent+1;
                                           $student_absent= $student_absent+1;
                                           }else if($row3->status==3){
                                            $total_sa=$total_sa+1;
                                             $student_sa= $student_sa+1;
                                             }
                                      }
                                 }
                                 $present_count= $student_present-$student_absent-$student_sa;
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
                                        //$pdf->Cell(0, 10, 'End Semester Theory Examinations '.'('.$degree.')'.' - '.strtoupper($session2).' - [R - '.$regulation.']', 0, 0, 'C');
                                        $pdf->Cell(0, 10, 'End Semester Theory Examinations '.'('.$degree.')'.' - '.strtoupper($session2), 0, 0, 'C');
                                        $pdf->Ln(6);
                                        $pdf->SetFont('Arial', 'B', 12);
                                        $pdf->Cell(0, 10, 'Proforma 6 - Despatch of Answer Paper Packets ', 0, 0, 'C');
                                        $pdf->Ln(10);
                                        $pdf->SetX(10);
                                        $pdf->SetFont('Arial', 'B', 12);
                                        $pdf->Cell(0, 10, 'Date of Examination: '.$examdate, 0, 0, 'L');
                                        $pdf->Ln(6);
                                        $pdf->SetX(10);
                                        $pdf->SetFont('Arial', 'B', 12);
                                        $pdf->Cell(0, 10, 'Session: '.$session, 0, 0, 'L');
                                         $pdf->Ln(8);
                                        $pdf->SetX(10);
                                        $pdf->SetFont('Arial','B',10);
                                        $pdf->SetWidths(array(12,25,128,25));
                                        $pdf->SetAligns(array('C','C','C','C'));
                                        $pdf->Row(array('S.No.','Subject Code','Subject Name','No. of Scripts'));
                                      }
                                      $pdf->SetX(10);
                                      $pdf->SetFont('Arial','',10);
                                      $pdf->SetWidths(array(12,25,128,25));
                                      $pdf->SetAligns(array('C','C','L','C'));
                                       $pdf->Row(array($sno++,$subject_code,  $subject['subname'],$present_count));
                                       if($pdf->GetY() >245){
                                         $new_page=true;
                                         }
                        }
                        $pdf->SetX(10);
                        $pdf->SetFont('Arial','B',10);
                        $pdf->SetWidths(array(165,25));
                        $pdf->SetAligns(array('C','C'));
                        $pdf->Row(array('Grand Total',$total_present-$total_absent-$total_sa));
             }
             ob_end_clean();
        $pdf->Output('Despatch of answer paper packets '.' '.$session2.' ('.$examdate.'['.$session.'])'.'.pdf','I');
         ob_end_flush();
           }
         public function daywise_abstract_pdf($cycle,$examdate,$session){
            $_SESSION['daywise_abstract_statement']=TRUE;
           $_SESSION['consolidated_absentees_statement']=FALSE;
           $_SESSION['absentees_statement']=FALSE;
           $_SESSION['student_result']=FALSE;
              $_SESSION['student_reval_result']=FALSE;
           $_SESSION['despatch_answer_packets']=FALSE;
               $_SESSION['central_valuation']=FALSE;
           ob_start();
           define('FPDF_FONTPATH',APPPATH .'plugins/font/');
            require(APPPATH .'plugins/fpdf.php');
            require(APPPATH .'plugins/mc_table.php');
            require(APPPATH .'plugins/rotate.php');
            require(APPPATH .'plugins/pdf0.php');
           $pdf = new PDF('P', 'mm','A4');
           $date=date("Y-m-d", strtotime($examdate));
         if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
         if(strtolower(date("M", strtotime($cycle)))=='nov') $month='Nov / Dec';
         $year  = date("Y", strtotime($cycle));
         $session2  = $month.' '.$year;
         $examdate =date("Y-m-d", strtotime($examdate));
         $pdf->SetTitle('Daywise Abstract '.' '.$session2.' ('.$examdate.'['.$session.'])');
         $pdf->SetMargins(6, 2, 6, 2);
          $pdf->AliasNbPages();
           $new_page = TRUE;
                 $this->db->select('a.register_no');
                 $this->db->from('seatings a');
                 $this->db->join('room_filled b','a.block_id=b.block_id and a.room_id=b.room_id and a.exam_date=b.exam_date and a.session=b.session');
                 $this->db->where(array('a.exam_date'=>$examdate,'a.session'=>$session,'b.status'=>1));
                 $sql1=$this->db->get();
                 $student_strength=$sql1->num_rows();
                 $this->db->select('*');
                 $this->db->from('invigilator_details');
                 $this->db->where(array('exam_date'=>$examdate,'session'=>$session,'duty'=>4));
                 $this->db->order_by('staff_id asc');
                 $sql2=$this->db->get();
                 $no_of_IHS=$sql2->num_rows();
                 $this->db->select('*');
                 $this->db->from('invigilator_details');
                 $this->db->where(array('exam_date'=>$examdate,'session'=>$session));
                 $this->db->where_in('duty',array(1,2,3,5,6));
                 $this->db->order_by('duty asc,staff_id asc');
                 $sql3=$this->db->get();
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
                                         $pdf->Cell(0, 10, 'End Semester Theory Examinations '.strtoupper($session2), 0, 0, 'C');
                                         $pdf->Ln(6);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Proforma 5 - Daywise Abstract ', 0, 0, 'C');
                                         $pdf->Ln(10);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Date of Examination: '.date("d-m-Y", strtotime($examdate)), 0, 0, 'L');
                                         $pdf->Ln(6);
                                         $pdf->SetX(5);
                                         $pdf->SetFont('Arial', 'B', 12);
                                         $pdf->Cell(0, 10, 'Session: '.$session, 0, 0, 'L');
                                          $pdf->Ln(8);
                                          $pdf->SetX(5);
                                          $pdf->SetFont('Arial','B',12);
                                          $pdf->SetWidths(array(21,130,50));
                                          $pdf->SetAligns(array('C','C','C'));
                                          $pdf->Row(array('Session','No.of Candidates Registered','No.of IHS'));
                                          $pdf->SetX(5);
                                          $pdf->SetFont('Arial','',12);
                                          $pdf->Row(array($session,$student_strength,$no_of_IHS));
                                            $pdf->Ln(10);
                                          $pdf->SetX(5);
                                          $pdf->SetFont('Arial','B',10);
                                          $pdf->SetWidths(array(60,60,31,50));
                                          $pdf->SetAligns(array('C','C','C','C'));
                                          $pdf->Row(array('Name of the Duty','Name of the Faculty','Staff ID','Acquittance(Full Signature)'));
                                          $d=1;
                                          foreach ($sql3->result() as $row) {
                                            $staff=$this->GM->get_staff_info($row->staff_id);
                                             $duty=$row->duty;
                                              if($duty==4) $duty='Hall Superintendent';
                                              else if($duty==1) $duty='Cheif Superintendent';
                                              else if($duty==2) $duty='College Representative';
                                              else if($duty==3) $duty='Squad - '.$d;
                                              else if($duty==5) $duty='COE Office Duty';
                                              else if($duty==6) $duty='COE Office Duty & Squad';
                                              if($row->duty==3){
                                                 $d=$d+1;
                                                }
                                            $pdf->SetX(5);
                                            $pdf->SetFont('Arial','',10);
                                            $pdf->SetAligns(array('L','L','C','C'));
                                            $pdf->Row(array($duty,'Dr. '.$staff['staffname'],$row->staff_id,''));
                                          }
                                          $pdf->Ln(5);
                                          $pdf->SetX(5);
                                          $pdf->SetFont('Arial', 'B', 12);
                                          $pdf->Cell(0, 10, 'Hall Superintendent - Theory Examinations [Fill in the claim amount appropriate column]', 0, 0, 'C');
                                            $pdf->Ln(10);
                                            $pdf->SetX(5);
                                            $pdf->SetFont('Arial','B',10);
                                            $pdf->SetWidths(array(12,57,20,25,16,26,46));
                                            $pdf->SetAligns(array('C','C','C','C','C','C','C'));
                                            $pdf->Row(array('S.No','Name of the Hall Superintendent','Desig.','Emp.Code','Session','Remuneration','Signature'));
                                       }
                                        $sno=1;
                                        $total=0;
                                        $ptotal=0;
                                        $cf=0;
                                        foreach ($sql2->result() as $row2) {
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
                                             $pdf->Cell(0, 10, 'End Semester Theory Examinations '.strtoupper($session2), 0, 0, 'C');
                                             $pdf->Ln(6);
                                             $pdf->SetFont('Arial', 'B', 12);
                                             $pdf->Cell(0, 10, 'Proforma 5 - Daywise Abstract ', 0, 0, 'C');
                                             $pdf->Ln(10);
                                             $pdf->SetX(5);
                                             $pdf->SetFont('Arial', 'B', 12);
                                             $pdf->Cell(0, 10, 'Date of Examination: '.date("d-m-Y", strtotime($examdate)), 0, 0, 'L');
                                             $pdf->Ln(6);
                                             $pdf->SetX(5);
                                             $pdf->SetFont('Arial', 'B', 12);
                                             $pdf->Cell(0, 10, 'Session: '.$session, 0, 0, 'L');
                                              $pdf->Ln(8);
                                              // $pdf->SetX(5);
                                              // $pdf->SetFont('Arial','B',12);
                                              // $pdf->SetWidths(array(21,130,50));
                                              // $pdf->SetAligns(array('C','C','C'));
                                              // $pdf->Row(array('Session','No.of Candidates Registered','No.of IHS'));
                                              //
                                              // $pdf->SetX(5);
                                              // $pdf->SetFont('Arial','',12);
                                              // $pdf->Row(array($session,$student_strength,$no_of_IHS));
                                              //   $pdf->Ln(10);
                                              //
                                              //
                                              //
                                              // $pdf->SetX(5);
                                              // $pdf->SetFont('Arial','B',10);
                                              // $pdf->SetWidths(array(40,60,51,50));
                                              // $pdf->SetAligns(array('C','C','C','C'));
                                              // $pdf->Row(array('Name of the Duty','Name of the Faculty','Staff ID','Acquittance(Full Signature)'));
                                              // $d=1;
                                              // foreach ($sql3->result() as $row) {
                                              //   $staff=$this->GM->get_staff_info($row->staff_id);
                                              //    $duty=$row->duty;
                                              //
                                              //     if($duty==4) $duty='Hall Superintendent';
                                              //     else if($duty==1) $duty='Cheif Superintendent';
                                              //     else if($duty==2) $duty='College Representative';
                                              //     else if($duty==3) $duty='Squad - '.$d;
                                              //       else if($duty==5) $duty='COE office Duty';
                                              //
                                              //     if($row->duty==3){
                                              //        $d=$d+1;
                                              //       }
                                              //
                                              //   $pdf->SetX(5);
                                              //   $pdf->SetFont('Arial','',10);
                                              //   $pdf->SetAligns(array('C','L','C','C'));
                                              //   $pdf->Row(array($duty,'Dr. '.$staff['staffname'],$row->staff_id,''));
                                              //
                                              // }
                                              $pdf->Ln(5);
                                              $pdf->SetX(5);
                                              $pdf->SetFont('Arial', 'B', 12);
                                              $pdf->Cell(0, 10, 'Hall Superintendent - Theory Examinations [Fill in the claim amount appropriate column]', 0, 0, 'C');
                                                $pdf->Ln(10);
                                                $pdf->SetX(5);
                                                $pdf->SetFont('Arial','B',10);
                                                $pdf->SetWidths(array(12,57,20,25,16,26,46));
                                                $pdf->SetAligns(array('C','C','C','C','C','C','C'));
                                                $pdf->Row(array('S.No','Name of the Hall Superintendent','Desig.','Emp.Code','Session','Remuneration','Signature'));
                                           }
                                          $staff=$this->GM->get_staff_info($row2->staff_id);
                                          if($staff['desg']=='Associate Professor') $desg='ASP';
                                          elseif($staff['desg']=='Associate Professor Grade-I') $desg='ASP';
                                          elseif($staff['desg']=='Associate Professor Grade-II') $desg='ASP';
                                          elseif($staff['desg']=='Assistant Professor') $desg='AP';
                                          elseif($staff['desg']=='Assistant Professor Grade-I') $desg='AP';
                                          elseif($staff['desg']=='Assistant Professor Grade-II') $desg='AP';
                                          elseif($staff['desg']=='Assistant Professor Grade-III') $desg='AP';
                                          elseif($staff['desg']=='Professor') $desg='Prof.';
                                          elseif($staff['desg']=='Professor & Head') $desg='Prof.';
                                          elseif($staff['desg']=='Research Scientist') $desg='RS.';
                                          else $desg=$staff['desg'];
                                          if($cf==1){
                                            $pdf->SetX(5);
                                            $pdf->SetFont('Arial','B',10);
                                            $pdf->SetWidths(array(130,26,46));
                                            $pdf->SetAligns(array('C','C','C'));
                                            $pdf->Row(array('Total (B/F)',$total,''));
                                            $total=0;
                                            $cf=0;
                                            }
                                          $pdf->SetX(5);
                                          $pdf->SetFont('Arial','',10);
                                          $pdf->SetWidths(array(12,57,20,25,16,26,46));
                                          $pdf->SetAligns(array('C','L','L','C','C','C','C'));
                                          $pdf->Row(array($sno++,'Dr. '.$staff['staffname'],$desg,$row2->staff_id,$session,150,''));
                                          $total=$total+150;
                                          $ptotal=$ptotal+150;
                                          if($pdf->GetY() >260){
                                            $new_page=true;
                                            $pdf->SetX(5);
                                            $pdf->SetFont('Arial','B',10);
                                            $pdf->SetWidths(array(130,26,46));
                                            $pdf->SetAligns(array('C','C','C'));
                                            $pdf->Row(array('Total (C/F)',$total,''));
                                            $cf=1;
                                            }
                                          }
                                          $pdf->SetX(5);
                                          $pdf->SetFont('Arial','B',10);
                                          $pdf->SetWidths(array(130,26,46));
                                          $pdf->SetAligns(array('C','C','C'));
                                          $pdf->Row(array('Total',$ptotal,''));
              ob_end_clean();
         $pdf->Output('Daywise Abstract '.' '.$session2.' ('.$examdate.'['.$session.'])'.'.pdf','I');
          ob_end_flush();
         }
  }
  ?>
