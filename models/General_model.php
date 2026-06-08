<?php
defined('BASEPATH') or exit('No direct script access allowed');
class General_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }


    public function get_cat($program,$cycle)
    {
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('cat1,cat2,cat3,cat4');
        $this->db->where($data);
        $sql=$this->db->get('internal_assessment');
        if ($sql->num_rows()>0) {
            $row=$sql->row();
            $ass['cat1']=$row->cat1;
            $ass['cat2']=$row->cat2;
            $ass['cat3']=$row->cat3;
            $ass['cat4']=$row->cat4;
            return $ass;
        } else {
            return false;
        }
    }
    public function get_assignment($program, $cycle)
    {
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('ass1,ass2,ass3');
        $this->db->where($data);
        $sql=$this->db->get('assignment');
        if ($sql->num_rows()>0) {
            $row=$sql->row();
            $ass['ass1']=$row->ass1;
            $ass['ass2']=$row->ass2;
            $ass['ass3']=$row->ass3;
            return $ass;
        } else {
            return false;
        }
    }
    public function get_sat($program, $cycle)
    {
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('sat');
        $this->db->where($data);
        $sql=$this->db->get('sat');
        if ($sql->num_rows()>0) {
            $row=$sql->row();
            $sat['sat']=$row->sat;
            return $sat;
        } else {
            return false;
        }
    }
    public function get_esem_lab($program, $cycle)
    {
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('status');
        $this->db->where($data);
        $sql=$this->db->get('esemlab');
        if ($sql->num_rows()>0) {
            $row=$sql->row();
            $esem['esem']=$row->status;
            return $esem;
        } else {
            return false;
        }
    }
    public function get_arrear_lab($program, $cycle){
      $data=array('program'=>$program,'cycle'=>$cycle);
      $this->db->select('status');
      $this->db->where($data);
      $sql=$this->db->get('arrearlab');
      if ($sql->num_rows()>0) {
          $row=$sql->row();
          $esem['arrlab']=$row->status;
          return $esem;
      } else {
          return false;
      }
    }
    public function get_internal_lab($program, $cycle)
    {
        $data=array('program'=>$program,'cycle'=>$cycle);
        $this->db->select('status');
        $this->db->where($data);
        $sql=$this->db->get('internallab');
        if ($sql->num_rows()>0) {
            $row=$sql->row();
            $lab['lab']=$row->status;
            return $lab;
        } else {
            return false;
        }
    }
    public function get_cat_publish($program,$batch, $section,$cycle,$cat)
    {

        if($cat==1) $col='cat1';
        else if($cat==2) $col='cat2';
        else if($cat==3) $col='cat3';
        if($section==NULL || $section=='' || $section=='all'){
          $data=array('program'=>$program,'cycle'=>$cycle,'batch'=>$batch,$col=>1);
        }else{
          $data=array('program'=>$program,'cycle'=>$cycle,'batch'=>$batch,'section'=>$section,$col=>1);
        }

        $this->db->select('*');
        $this->db->where($data);
        $sql=$this->db->get('publish_cat_marks');
        //print_r($this->db->last_query());
        if ($sql->num_rows()>0) {
            return true;
        } else {
            return false;
        }
    }
    public function get_internal_marks_publish($program,$batch, $section,$cycle)
    {
        if($section==NULL || $section=='' || $section=='all'){
          $data=array('program'=>$program,'cycle'=>$cycle,'batch'=>$batch,'status'=>1);
        }else{
          $data=array('program'=>$program,'cycle'=>$cycle,'batch'=>$batch,'section'=>$section,'status'=>1);
        }

        $this->db->select('*');
        $this->db->where($data);
        $sql=$this->db->get('publish_internal_marks');
        if ($sql->num_rows()>0) {
            return true;
        } else {
            return false;
        }
    }
  public function  get_esem_result_publish($program,$batch, $section,$cycle){
    if($section==NULL || $section=='' || $section=='all'){
      $data=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle,'status'=>1);
    }else{
      $data=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle,'section'=>$section,'status'=>1);
    }

    $this->db->select('*');
    $this->db->where($data);
    $sql=$this->db->get('result_regular');
    if ($sql->num_rows()>0) {
        return true;
    } else {
        return false;
    }
    }
    public function  get_reval_result_publish($program,$batch, $section,$cycle){
      if($section==NULL || $section=='' || $section=='all'){
        $data=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle,'status'=>1);
      }else{
        $data=array('program'=>$program,'batch'=>$batch,'cycle'=>$cycle,'section'=>$section,'status'=>1);
      }

      $this->db->select('*');
      $this->db->where($data);
      $sql=$this->db->get('result_revaluation');
     //print_r($this->db->last_query());
      if ($sql->num_rows()>0) {
          return true;
      } else {
          return false;
      }
      }
    public function get_academic_report_publish($program,$batch, $section,$regulation)
    {
      if($section==NULL || $section=='' || $section=='all'){
        $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'status'=>1);
      }else{
        $data=array('program'=>$program,'batch'=>$batch,'regulation'=>$regulation,'section'=>$section,'status'=>1);
      }
        $this->db->select('status');
        $this->db->where($data);
        $sql=$this->db->get('academic_report');
        if ($sql->num_rows()>0) {
           return true;
        } else {
            return false;
        }
    }
    public function get_result_publish($program, $cycle)
    {
      $data=array('program'=>$program,'cycle'=>$cycle);
      $this->db->select('status');
      $this->db->where($data);
      $sql=$this->db->get('result_publish');
      if ($sql->num_rows()>0) {
          $row=$sql->row();
          $ass['status']=$row->status;
          return $ass;
      } else {
          return false;
      }
    }
    public function isExceptional($name)
    {
        $data = array('username' => $name,'status'=>1);
        $this->db->select('username');
        $this->db->where($data);
        $query = $this->db->get('exceptional');
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function get_branch_info($program,$regulation=NULL)
    {
       if($regulation==NULL){
         $data = array('program_id' => $program);
       }else{
         $data = array('program_id' => $program,'regulation'=>$regulation);
       }

        $this->db->select('program_name,degree,dept,abbr');
        $this->db->where($data);
        $query = $this->db->get('program');
       // echo $this->db->last_query();
       // exit();
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $branch['programname'] = $row->program_name;
            $branch['abbr'] = $row->abbr;
              $branch['dept'] = $row->dept;
            $branch['degree'] = $row->degree;

            switch($row->dept){

       case 'CIVIL':$deptname='Civil Engineering'.' - '.$row->degree.' '.$row->program_name;break;
       case 'MECH':$deptname='Mechanical Engineering'.' - '.$row->degree.' '.$row->program_name;break;
       case 'CHEM':$deptname='Chemical Engineering'.' - '.$row->degree.' '.$row->program_name;break;
       case 'EEE':$deptname='Electrical and Electronics Engineering'.' - '.$row->degree.' '.$row->program_name;break;
       case 'ECE':$deptname='Electronics and Communication Engineering'.' - '.$row->degree.' '.$row->program_name;break;
       case 'BME':$deptname='Biomedical Engineering'.' - '.$row->degree.' '.$row->program_name;break;
       case 'CSE':$deptname='Computer Science and Engineering'.' - '.$row->degree.' '.$row->program_name;break;
       case 'IT':$deptname='Information Technology'.' - '.$row->degree.' '.$row->program_name;break;
       case 'MGMT':$deptname='Master of Business Administration'.' - '.$row->degree.' '.$row->program_name;break;
       case 'PhD':$deptname='Doctorate of Philosophy'.' - '.$row->degree.' '.$row->program_name;break;
        default:
              $deptname=$row->degree.' '.$row->program_name;break;

     }
      $branch['department'] = $deptname;
        } else {
          $branch['programname'] = '';
          $branch['abbr'] = '';
            $branch['dept'] = '';
          $branch['degree'] = '';
          $branch['department'] ='';
        }
          return $branch;
    }
    public function get_subject_info($subcode)
    {
        $data = array('subject_code' => $subcode);
        $this->db->select('subject_code,subject_name,type,subcat, regulation,credits');
        $this->db->where($data);
        $query = $this->db->get('subject');
        if ($query->num_rows() === 1) {
            $row = $query->row();
            switch ($row->type) {
                case 'online course': $subtype = 'Online Course'; break;
                case 'theory': $subtype = 'Theory'; break;
                case 'tcpc': $subtype = 'TCP Course';/*Theory cum Lab*/ break;
                case 'lab': $subtype = 'Lab'; break;
                case 'project': $subtype = 'Project';break;
                case 'ncc': $subtype = 'NCC'; break;
                case 'lit1': $subtype = 'TCP Course'; break;
                case 'lit2': $subtype = 'TCP Course'; break;
                case 'lit3': $subtype = 'TCP Course'; break;
                case 'lit4': $subtype = 'TCP Course'; break;
                case 'lit5': $subtype = 'TCP Course'; break;
                case 'lit6': $subtype = 'TCP Course'; break;
                case 'lit7': $subtype = 'TCP Course'; break;
                case 'lit8': $subtype = 'TCP Course'; break;
                case 'lit9': $subtype = 'TCP Course'; break;
                default: $subtype =  $row->type;
            }
            $subjects = array('subcode' => $row->subject_code,'subname' => $row->subject_name,'regulation'=>$row->regulation,'subcat'=>strtolower($row->subcat ?? ''), 'credit' => $row->credits,  'type' => $subtype,'subtype'=>strtolower(trim($row->type) ?? ''));
            return $subjects;
        } else {
            return false;
        }
    }
    public function get_staff_info($username)
    {
        $this->db->select('*');
        $this->db->where('staffid', $username);
        $query = $this->db->get('staff');
        if ($query->num_rows() == 1) {
            $row = $query->row();
            $array = array('staffid'=>$row->staffid,'staffname'=>$row->staffname,'dept' => $row->dept,'gender'=>$row->gender,'category' => $row->category,'desg'=>$row->desg,'email'=>$row->email,'mobile'=>$row->mobile);
            return $array;
        } else {
            return array('staffid'=>'','staffname'=>'','dept' => '','desg'=>'','email'=>'','mobile'=>'','gender'=>'','category'=>'','mobile'=>'');
        }
    }
    public function get_student_info($username)
    {
        $this->db->select('digital_id,register_no,name,dob,program,year_of_joining,regulation,gender,admission_mode,section,section_I,section_II,emailid,pemailid,aadhar_no,quota,mobileno');
        $this->db->where('register_no', trim($username));
        $query = $this->db->get('student');
        if ($query->num_rows() == 1) {
            $row = $query->row();
            $branch=$this->get_branch_info($row->program);
            $array = array('digital_id'=>$row->digital_id,'register_no'=>$row->register_no,'name'=>$row->name,'dob' => $row->dob,'gender'=>$row->gender,'program'=>$row->program,'abbr'=>$branch['degree'].' '.$branch['abbr'],
            'department'=>$branch['dept'],'dept'=>$branch['degree'].' '.$branch['programname'],'kdept'=>$branch['programname'],'year_of_joining'=>$row->year_of_joining,'regulation'=>$row->regulation,'admission_mode'=>$row->admission_mode,
            'section'=>$row->section,'section_I'=>$row->section_I,'section_II'=>$row->section_II,'email'=>$row->emailid,'pemail'=>$row->pemailid,'aadhar'=>$row->aadhar_no,'degree'=>$branch['degree'],'quota'=>$row->quota,'mobileno'=>$row->mobileno);
            return $array;
        } else {
            return array('digital_id'=>'','register_no'=>'','name'=>'','dob' => '','gender'=>'','program'=>'','abbr'=>'',
            'department'=>'','dept'=>'','kdept'=>'','year_of_joining'=>'','regulation'=>'','admission_mode'=>'',
            'section'=>'','section_I'=>'','section_II'=>'','email'=>'','pemail'=>'','aadhar'=>'','degree'=>'','quota'=>'','mobileno'=>'');
        }
    }
    public function get_cycle()
    {
        $this->db->select("cycle_date,YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month',active");
        $this->db->order_by('cycle_date desc');
        $query=$this->db->get('cycle');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Cycle </option>';
            foreach ($query->result() as $row) {
                           if($this->session->userdata('cycle')==$row->cycle_date)
                             {
                              $option.= '<option value="'.$row->cycle_date.'" selected>'.$row->month.' - '.$row->year.'</option>';
                            }
                            else{
                            $option.= '<option value="'.$row->cycle_date.'">'.$row->month.' - '.$row->year.'</option>';
                           }
            }
        }
        return $option;
    }
    public function get_degree()
    {
        $this->db->select("distinct(degree)");
        $this->db->order_by('program_id asc');
        $this->db->order_by('degree desc');
        $query=$this->db->get('program');
        $option ='';

        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Degree </option>';
            foreach ($query->result() as $row) {
                $option.= '<option value="'.$row->degree.'">'.$row->degree.'</option>';
            }
        }
          $option.= '<option value="UG">B.E./B.Tech.(All)</option>';
          $option.= '<option value="PG">M.E./M.Tech./M.B.A./M.Tech. Integ.(All)</option>';
        return $option;
    }

    public function get_degree2($regulation)
    {

          $this->db->select("distinct(degree)");
          $this->db->where('regulation',$regulation);
          $this->db->order_by('program_id asc');
          $this->db->order_by('degree desc');
          $query=$this->db->get('program');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Degree </option>';
            foreach ($query->result() as $row) {
                $option.= '<option value="'.$row->degree.'">'.$row->degree.'</option>';
            }
        }
        return $option;
    }
    public function get_branch($degree)
    {
        $this->db->select("distinct(program_id),program_name");
        $this->db->where("degree", $degree);
        $this->db->order_by('program_id asc');
        $query=$this->db->get('program');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Branch </option>';
            foreach ($query->result() as $row) {
                $option.= '<option value="'.$row->program_id.'">'.$row->program_name.' ('.$row->program_id.')</option>';
            }
        }
        return $option;
    }
    public function get_batch($degree)
    {
        $this->db->select("distinct(year_of_joining)");
        $this->db->where('year_of_joining >=',2018);
        $this->db->order_by('year_of_joining desc');
        $query=$this->db->get('student');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Batch </option>';
            foreach ($query->result() as $row) {
                $this->db->select('duration_in_yrs');
                $this->db->where("degree", $degree);
                $query2=$this->db->get('program');
                $row2=$query2->row();
                $to=$row->year_of_joining + $row2->duration_in_yrs;
                $option.= '<option value="'.$row->year_of_joining.'">'.$row->year_of_joining.' - '.$to.'</option>';
            }
        }
        return $option;
    }
    public function get_batch2( $regulation,$degree)
    {
         if($degree=='UG'){
            $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
         }else if($degree=='PG'){
             $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
         }else if($degree=='MBA'){
             $program=array(8001);
         }else{
             $program=array(7001);
         }

        $this->db->select("distinct(year_of_joining)");
        $this->db->where('year_of_joining >',0);
        $this->db->where('regulation', $regulation);
        $this->db->where_in("program", $program);
        $this->db->order_by('year_of_joining desc');
        $query=$this->db->get('student');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Batch </option>';
          //  $option = '<option value="all">All</option>';
            foreach ($query->result() as $row) {
                $this->db->select('duration_in_yrs');
                $this->db->where_in("program_id", $program);
                $query2=$this->db->get('program');
                $row2=$query2->row();
                $to=$row->year_of_joining + $row2->duration_in_yrs;
                $option.= '<option value="'.$row->year_of_joining.'">'.$row->year_of_joining.' - '.$to.'</option>';
            }
        }
        echo $option;

    }

    public function get_batch3( $regulation,$degree)
    {
         if($degree=='B.E.' || $degree=='B.Tech.' || $degree=='B.E. / B.Tech.'){
            $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
         }else if($degree=='M.E.' || $degree=='M.Tech.'){
             $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
         }else if($degree=='M.B.A.'){
             $program=array(8001);
         }else{
             $program=array(7001);
         }

        $this->db->select("distinct(year_of_joining)");
        $this->db->where('year_of_joining >',0);
        $this->db->where('regulation', $regulation);
        $this->db->where_in("program", $program);
        $this->db->order_by('year_of_joining desc');
        $query=$this->db->get('student');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Batch </option>';
          //  $option = '<option value="all">All</option>';
            foreach ($query->result() as $row) {
                $this->db->select('duration_in_yrs');
                $this->db->where_in("program_id", $program);
                $query2=$this->db->get('program');
                $row2=$query2->row();
                $to=$row->year_of_joining + $row2->duration_in_yrs;
                $option.= '<option value="'.$row->year_of_joining.'">'.$row->year_of_joining.' - '.$to.'</option>';
            }
        }
        echo $option;

    }
    public function get_regulation_sublink($cycle)
    {
        $this->db->select("distinct(regulation)");
        $this->db->where("cycle", $cycle);
        $this->db->order_by('regulation desc');
        $query=$this->db->get('sublink');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Regulation </option>';
            foreach ($query->result() as $row) {
                $option.= '<option value="'.$row->regulation.'">'.$row->regulation.'</option>';
            }
        }
        return $option;
    }

    public function get_regulation()
    {
        $this->db->select("distinct(regulation)");
        $this->db->where('regulation >',0 );
        $this->db->order_by('regulation desc');
        $query=$this->db->get('student');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Regulation </option>';
            foreach ($query->result() as $row) {
                $option.= '<option value="'.$row->regulation.'">'.$row->regulation.'</option>';
            }
        }
        return $option;
    }
    public function get_regulation2($degree){
      if($degree=='UG'){
         $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
      }else if($degree=='PG'){
          $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
      }else if($degree=='MBA'){
          $program=array(8001);
      }else{
          $program=array(7001);
      }
      $this->db->select("distinct(regulation)");
      $this->db->where('regulation >',0 );
      $this->db->where_in('program',$program );
      $this->db->order_by('regulation desc');
      $query=$this->db->get('student');
      $option ='';
      if ($query->num_rows() >0) {
          $option = '<option value=""> Choose Regulation </option>';
          foreach ($query->result() as $row) {
              $option.= '<option value="'.$row->regulation.'">'.$row->regulation.'</option>';
          }
      }
      return $option;

    }
    // public function get_sem($cycle, $branch, $batch, $section)
    // {
    //     if ($branch==1000) {
    //         $data=array('program'=>$branch,'batch'=>$batch,'section'=>$section);
    //         $this->db->select("distinct(sem) as sem");
    //         $this->db->where($data);
    //         $this->db->order_by("sem");
    //         $query=$this->db->get('sublink');
    //     } else {
    //         $regno=substr($batch, -2).$branch;
    //         $this->db->select("distinct(semester) as sem");
    //         $this->db->where("register_no like '%".$regno."%'");
    //         $this->db->order_by("semester");
    //         $query=$this->db->get('student_course_registration');
    //     }
    //     $option='';
    //     $month=date("F", strtotime($cycle));
    //     if ($query->num_rows() >0) {
    //         $option.= '<option value="">Choose Semester</option>';
    //         foreach ($query->result() as $row) {
    //             if ($month=='May') {
    //                 if ($row->sem % 2 == 0) {
    //                     $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
    //                 }
    //             }
    //             if ($month=='November') {
    //                 if ($row->sem % 2 == 1) {
    //                     $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
    //                 }
    //             }
    //         }
    //     }
    //     return $option;
    // }
    public function get_sem($cycle, $branch, $batch, $section=NULL)
    {
        if ($branch==1000) {
          if($section==NULL){
              $data=array('program'=>$branch,'batch'=>$batch);
          }else{
              $data=array('program'=>$branch,'batch'=>$batch,'section'=>$section);
            }

            $this->db->select("distinct(sem) as sem");
            $this->db->where($data);
            $this->db->order_by("sem");
            $query=$this->db->get('sublink');
        } else {
            if($cycle && $batch)
            {
                    $regno=substr($batch, -2).$branch;
                    $this->db->select("distinct(semester) as sem");
                    $this->db->where("register_no like '%".$regno."%'");
                    $this->db->where("registration_date",$cycle);
                    $this->db->order_by("semester");
                    $query=$this->db->get('student_course_registration');
            }
            else{
                    $regno=substr($batch, -2).$branch;
                    $this->db->select("distinct(semester) as sem");
                    $this->db->where("register_no like '%".$regno."%'");
                    $this->db->order_by("semester");
                    $query=$this->db->get('student_course_registration');
            }
        }
        $option='';
        $month=date("F", strtotime($cycle));
        if ($query->num_rows() >0) {
            $option.= '<option value="">Choose Semester</option>';
            foreach ($query->result() as $row) {
                if ($month=='May') {
                    if ($row->sem % 2 == 0) {
                        $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
                    }
                }
                if ($month=='November') {
                    if ($row->sem % 2 == 1) {
                        $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
                    }
                }
            }
        }
        return $option;
    }
    public function get_sem_for_copy_seatings($cycle, $branch, $batch)
    {
        if ($branch==1000) {
            $data=array('program'=>$branch,'batch'=>$batch);
            $this->db->select("distinct(sem) as sem");
            $this->db->where($data);
            $this->db->order_by("sem");
            $query=$this->db->get('sublink');
        } else {
            if($cycle && $batch)
            {
                    $regno=substr($batch, -2).$branch;
                    $this->db->select("distinct(semester) as sem");
                    $this->db->where("register_no like '%".$regno."%'");
                    $this->db->where("registration_date",$cycle);
                    $this->db->order_by("semester");
                    $query=$this->db->get('student_course_registration');
            }
            else{
                    $regno=substr($batch, -2).$branch;
                    $this->db->select("distinct(semester) as sem");
                    $this->db->where("register_no like '%".$regno."%'");
                    $this->db->order_by("semester");
                    $query=$this->db->get('student_course_registration');
            }
        }
        $option='';
        $month=date("F", strtotime($cycle));
        if ($query->num_rows() >0) {
            $option.= '<option value="">Choose Semester</option>';
            foreach ($query->result() as $row) {
                if ($month=='May') {
                    if ($row->sem % 2 == 0) {
                        $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
                    }
                }
                if ($month=='November') {
                    if ($row->sem % 2 == 1) {
                        $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
                    }
                }
            }
        }
        return $option;
    }
    public function get_subjects($cycle,$branch,$batch,$section,$sem){
           if($sem==1){
            if($branch==1001|| $branch==1002 || $branch==1003 ||$branch==3001|| $branch==3002 || $branch==3003 || $branch==5001 || $branch==5002){
              $data=array('a.program'=>1000,'a.batch'=>$batch,'a.sem'=>$sem);
            }else{
              if($section==NULL || $section=='' || $section=='all'){
                $data=array('a.program'=>$branch,'a.batch'=>$batch,'a.sem'=>$sem);
              }else{
                $data=array('a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$section,'a.sem'=>$sem);
              }

            }
           }else{
             if($section==NULL || $section=='' || $section=='all'){
               $data=array('a.program'=>$branch,'a.batch'=>$batch,'a.sem'=>$sem);
             }else{
               $data=array('a.program'=>$branch,'a.batch'=>$batch,'a.section'=>$section,'a.sem'=>$sem);
             }
           }
          $this->db->select("distinct(a.subcode),b.subject_name");
          $this->db->from('sublink a');
          $this->db->join('subject b','a.subcode=b.subject_code');
          $this->db->where($data);
          $this->db->order_by("a.subcode");
          $query=$this->db->get();

          //echo $this->db->last_query();
      $option='';
      if ($query->num_rows() >0) {
          $option.= '<option value="">Choose Subject</option>';
          foreach ($query->result() as $row) {
                      $option.= '<option value="'.$row->subcode.'">'.$row->subcode.' - '.$row->subject_name.'</option>';
          }
      }
      return $option;
    }
    public function get_staff_subjects($staffid,$cycle){

      $data=array('a.staffid'=>$staffid,'a.coordinator'=>1,'a.cycle'=>$cycle);
     $this->db->select("distinct(a.subcode),b.subject_name,b.subcat");
     $this->db->from('sublink a');
     $this->db->join('subject b','a.subcode=b.subject_code');
      $this->db->where_not_in('b.type',array('online course','ncc','vac','project','lab'));
     $this->db->where($data);
     $this->db->order_by("a.subcode");
     $query=$this->db->get();
 $option='';
 if ($query->num_rows() >0) {
     $option.= '<option value="">Choose Subject</option>';
     foreach ($query->result() as $row) {
       $exist=0;
         if(strtolower($row->subcat)!='tcpl50'){
           // $this->db->select("*");
           // $this->db->where(array('staffid'=>$staffid,'subject_code'=>$row->subcode,'cycle'=>$cycle));
           // $query2=$this->db->get('subject_experts');
           // if($query2->num_rows() >0){
           //   $exist=1;
           // }

            $option.= '<option  value="'.$row->subcode.'">'.$row->subcode.' - '.$row->subject_name.'</option>';
         }

     }
 }
 return $option;
    }
    public function get_room_info($roomid){
      $this->db->select('*');
      $this->db->where('room_id',$roomid);
      $query=$this->db->get('blocks');
      if($query->num_rows() >0){
        $row=$query->row();
        $res['block_id']=$row->block_id;
        $res['block_name']=$row->block_name;
        $res['room_id']=$row->room_id;
        $res['room_name']=$row->room_name;
        $res['rows']=$row->rows;
        $res['columns']=$row->columns;
        $res['strength']=$row->strength;
         return $res;
      }else{
         return FALSE;
      }
    }
    public function get_staff_iv()
        {
            $this->db->select("staffid,staffname");
            $this->db->order_by('staffid asc');
            $this->db->where('resigned',1);
            $query=$this->db->get('staff');
            $option ='';
            if ($query->num_rows() >0) {
                $option = '<option value=""> Choose Staff </option>';
                foreach ($query->result() as $row) {
                    $option.= '<option id="'.$row->staffid.'" value="'.$row->staffid.'">'.$row->staffname.' ('.$row->staffid.')</option>';
                }
            }
            return $option;
        }
   public function get_staff_change_staff()
        {
            $this->db->select("staffid,staffname");
            $this->db->order_by('staffid asc');
            $query=$this->db->get('staff');
            $option ='';
            if ($query->num_rows() >0) {
                $option = '<option value=""> Choose Staff </option>';
                foreach ($query->result() as $row) {
                    $option.= '<option id="'.$row->staffid.'" value="'.$row->staffid.'">'.$row->staffname.' ('.$row->staffid.')</option>';
                }
            }
            return $option;
        }
        public function get_staff_handled($subcode)
            {
                $this->db->select("distinct(a.staffid),a.staffname,b.cycle");
                $this->db->from('staff a');
                $this->db->join('sublink b','a.staffid=b.staffid');
                $this->db->where('b.subcode',$subcode);
                $this->db->where('a.resigned',1);
                $this->db->order_by('b.cycle desc,a.staffid asc');
                $query=$this->db->get();
                $option ='';
                if ($query->num_rows() >0) {
                    $option = '<option value=""> Choose Staff </option>';
                    foreach ($query->result() as $row) {
                      $cycle=$row->cycle;
                      if(strtolower(date("M", strtotime($cycle)))=='may') $month='April / May';
                      if(strtolower(date("M", strtotime($cycle)))=='nov') $month='November / December';
                      $year  = date("Y", strtotime($cycle));
                      $session2  = $month.' '.$year;
                        $option.= '<option id="'.$row->staffid.'" value="'.$row->staffid.'">'.$row->staffname.' ('.$row->staffid.')<strong>['.$session2.']</strong></option>';
                    }
                }
                return $option;
            }
        public function get_staff_teaching()
            {
                $this->db->select("staffid,staffname");
                $this->db->order_by('staffid asc');
                $this->db->where("desg regexp 'professor|controller|principal|head|research'");
                $this->db->where('resigned',1);
                $query=$this->db->get('staff');
                $option ='';
                if ($query->num_rows() >0) {
                    $option = '<option value=""> Choose Staff </option>';
                    foreach ($query->result() as $row) {
                      $option.= '<option id="'.$row->staffid.'" value="'.$row->staffid.'">'.$row->staffname.' ('.$row->staffid.')</option>';

                    }
                }
                return $option;
            }
            public function get_staff_teaching_selected($staffid,$type)
                {
              //  $staffid  =explode(',', $staffid);
          //    var_dump($staffid);
                  $opt=array();
                   for($i=0; $i <=count($staffid)-1;$i++){
                       if($staffid[$i] == ''){
                           $opt[$i]='';

                       }else{

                         if($type[$i]=='student'){
                           $this->db->select("register_no,name");
                           $this->db->order_by('register_no asc');
                           $this->db->where('status','active');
                           $query=$this->db->get('student');
                           $option ='';
                           if ($query->num_rows() >0) {
                               $option = '<option value=""> Choose Student </option>';
                               foreach ($query->result() as $row) {
                                  if($staffid[$i]==$row->register_no){
                                      $option.= '<option id="'.$row->register_no.'" value="'.$row->register_no.'" selected>'.$row->name.' ('.$row->register_no.')</option>';
                                  }else{
                                     $option.= '<option id="'.$row->register_no.'" value="'.$row->register_no.'">'.$row->name.' ('.$row->register_no.')</option>';
                                  }

                               }
                           }
                         }else if($type[$i]=='faculty'){
                           $this->db->select("staffid,staffname");
                           $this->db->order_by('staffid asc');
                           $this->db->where("desg regexp 'professor|controller|principal|head'");
                            $this->db->where('resigned',1);
                           $query=$this->db->get('staff');
                           $option ='';
                           if ($query->num_rows() >0) {

                               $option = '<option value=""> Choose Staff </option>';
                               foreach ($query->result() as $row) {
                                 if($staffid[$i]==$row->staffid){
                                   $option.= '<option id="'.$row->staffid.'" value="'.$row->staffid.'" selected>'.$row->staffname.' ('.$row->staffid.')</option>';
                                 }else{
                                 $option.= '<option id="'.$row->staffid.'" value="'.$row->staffid.'">'.$row->staffname.' ('.$row->staffid.')</option>';
                                 }

                               }
                           }
                         }


                          $opt[$i]=$option;
                       }


                   }

                    return array('result'=>true,'msg'=>$opt);
                }

            public function  get_students(){
              $this->db->select("register_no,name");
              $this->db->where('status','active');
              $this->db->order_by('register_no asc');
              $query=$this->db->get('student');
              $option ='';
              if ($query->num_rows() >0) {
                  $option = '<option value=""> Choose Student </option>';
                  foreach ($query->result() as $row) {
                      $option.= '<option id="'.$row->register_no.'" value="'.$row->register_no.'">'.$row->name.' ('.$row->register_no.')</option>';
                  }
              }
              return $option;
            }

            public function get_students_phd(){
              $this->db->select("register_no,name");
              $this->db->where('status','active');
               $this->db->where_in('program',array(1111,2222));
               $this->db->order_by('register_no asc');
              $query=$this->db->get('student');
              $option ='';
              if ($query->num_rows() >0) {
                  $option = '<option value=""> Choose Student </option>';
                  foreach ($query->result() as $row) {
                      $option.= '<option id="'.$row->register_no.'" value="'.$row->register_no.'">'.$row->name.' ('.$row->register_no.')</option>';
                  }
              }
              return $option;
            }

            public function  get_students_batch_degree($program,$batch){
              $this->db->select("register_no,name");
              $this->db->order_by('register_no asc');
              $this->db->where('status','active');
              $this->db->where('year_of_joining',$batch);
              $this->db->where_in('program',$program);
              //$this->db->where_in('program',7001);
              $query=$this->db->get('student');
              $option ='';
              if ($query->num_rows() >0) {
                  $option = '<option value=""> Choose Student </option>';
                  foreach ($query->result() as $row) {
                      $option.= '<option id="'.$row->register_no.'" value="'.$row->register_no.'">'.$row->register_no.' ('.$row->name.')</option>';
                  }
              }
              return $option;
            }
            public function get_staff_nonteaching()
                {
                    $this->db->select("staffid,staffname,staffid");
                    $this->db->order_by('staffid asc');
                    $this->db->where("desg not like '%professor%'");
                    $this->db->where('resigned',1);
                    $query=$this->db->get('staff');
                  //  echo $this->db->last_query();
                    $option ='';
                    if ($query->num_rows() >0) {
                        $option = '<option value=""> Choose Lab Assistant </option>';
                        foreach ($query->result() as $row) {
                            $option.= '<option id="'.$row->staffid.'" value="'.$row->staffid.'">'.$row->staffname.' ('.$row->staffid.')</option>';
                        }
                    }
                    return $option;
                }
        public function get_section($branch, $batch)
      {
          if ($branch==1000) {
              $col='section_I';
              $data=array('year_of_joining'=>$batch);
          } else {
              $col='section';
              $data=array('program'=>$branch,'year_of_joining'=>$batch);
          }
          $this->db->select('distinct('.$col.') as section');
          $this->db->where($data);
          $this->db->where($col.' is not NULL');
          $this->db->order_by($col);
          $query=$this->db->get('student');
          $option ='';

          if ($query->num_rows() >0) {
              $option = '<option value=""> Choose Section </option>';
              foreach ($query->result() as $row) {
                  if ($row->section !='' || $row->section !=null) {
                      $option.= '<option value="'.$row->section.'">'.$row->section.'</option>';
                  }
              }

          }
            $option.= '<option value="all">All</option>';
          return $option;
      }
      public function  get_quota($branch,$batch,$section){

        $this->db->select('distinct(quota) as quota');
        if($section==NULL || $section=='' || $section=='all'){
          $this->db->where(array('program'=>$branch,'year_of_joining'=>$batch,'status'=>'active'));
        }else{
          $this->db->where(array('program'=>$branch,'year_of_joining'=>$batch,'section'=>$section,'status'=>'active'));
        }

        $this->db->where('quota is not NULL');
        $this->db->order_by('quota');
        $query=$this->db->get('student');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Quota </option>';
            $option = '<option value="all"> All </option>';
            foreach ($query->result() as $row) {
                if ($row->quota !='' || $row->quota !=null) {
                $option.= '<option value="'.trim($row->quota).'">'.trim($row->quota).'</option>';
              }

            }
        }
        return $option;
      }
      public function get_cycle_by_batch($regulation,$degree,$batch,$opt){

        if($degree=='UG'){
           $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
        }else if($degree=='PG'){
            $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
        }else if($degree=='MBA'){
            $program=array(8001);
        }else{
            $program=array(7001);
        }
        $this->db->select('distinct(b.registration_date) as regdate');
        $this->db->from('student_course_registration.b');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
        if($opt ==null){
         $this->db->join('marks d','d.dummyno=c.dummyno');
        }
        $this->db->join('student a','a.register_no=b.register_no');
        $this->db->where(array('a.regulation'=>$regulation,'a.status'=>'active'));
        $this->db->where_in('a.program',$program);
        $this->db->where_in('a.year_of_joining',$batch);
        $this->db->order_by('b.registration_date desc');
        $query=$this->db->get();
        $option ='';
        if ($query->num_rows() >0) {
          if($opt==null){
              $option = '<option value=""> Choose Cycle(Optional) </option>';
          }else{
              $option = '<option value=""> Choose Cycle</option>';
          }
            foreach ($query->result() as $row) {
                 $year=date("Y",strtotime($row->regdate));
                  $month=date("F",strtotime($row->regdate));
                $option.= '<option value="'.$row->regdate.'">'.$month. ' '.$year.'</option>';

            }
        }
        return $option;
      }

      public function get_quota2($regulation,$degree,$batch){

        if($degree=='UG'){
           $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
        }else if($degree=='PG'){
            $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
        }else if($degree=='MBA'){
            $program=array(8001);
        }else{
            $program=array(7001);
        }
        $this->db->select('distinct(quota)');
        $this->db->where(array('regulation'=>$regulation,'status'=>'active'));
        $this->db->where_in('program',$program);
        $this->db->where_in('year_of_joining',$batch);
        $this->db->where('quota is not NULL');
        $this->db->order_by('quota');
        $query=$this->db->get('student');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Quota </option>';
             $option = '<option value="all"> All </option>';
            foreach ($query->result() as $row) {
                if ($row->quota !='' || $row->quota !=null) {
                $option.= '<option value="'.trim($row->quota).'">'.trim($row->quota).'</option>';
              }

            }
        }
        return $option;
      }
      public function get_elective_credits($register_no,$exam_registration_date){
        $credits_registered =0;
        $credits_earned     =0;
        $gradepoints_earned =0;
        $this->db->select('distinct(subject_code)');
        $this->db->where('register_no',$register_no);
        $koq4=$this->db->get('electives');
       foreach ($koq4->result() as $krow4) {
           $substitute_registered=0;
           $omit_registered=0;
           $substitute_credits=0;
           $substitute_gradepoint=0;
           $omit_grade=0;
           $omit_gradepoint=0;
           $sub_results=$this->get_subject_info($krow4->subject_code);
               $omit_registered=$sub_results['credit'];

               $this->db->select('b.replacement');
               $this->db->from('subject a');
               $this->db->join('electives b','a.subject_code=b.subject_code');
               $this->db->where(array('b.register_no'=>$register_no,'b.subject_code'=>$krow4->subject_code));
               $koq5=$this->db->get();
               if($koq5->num_rows() >0){
                 foreach ($koq5->result() as $krow5) {
                     $sub_results2=$this->get_subject_info($krow5->replacement);
                     //var_dump( $sub_results2);
                     if($sub_results2){
                       $substitute_registered=$substitute_registered+$sub_results2['credit'];
                     }

                 }
                 if ($omit_registered <=$substitute_registered) {
                   $this->db->select("sum(a.credits)  as credits_earned, sum(e.gradepoint * a.credits) as gradepoints_earned");
                    $this->db->from('subject a');
                    $this->db->join('electives b','a.subject_code=b.replacement');
                   $this->db->join('student_course_registration c','a.subject_code=c.subject_code and b.register_no=c.register_no');
                   $this->db->join('mapping d','c.registration_id=d.registration_id');
                   $this->db->join('marks e','d.dummyno=e.dummyno');
                   $this->db->where(array('e.gradepoint >='=>5));
                   $this->db->where_not_in('e.grade',array('RA','SA','AB','W'));
                   $this->db->where(array('c.register_no' =>$register_no,'b.subject_code'=>$krow4->subject_code,'d.exam_registration_date <=' =>  $exam_registration_date));
                   $koq6=$this->db->get();
                   //echo $this->db->last_query().'</br></br>';
                        if($koq6->num_rows() >0){
                          $krow6=$koq6->row();
                         $substitute_credits=$krow6->credits_earned;
                         $substitute_gradepoint=$krow6->gradepoints_earned;
                         }

                     $credits_registered =$credits_registered  + $substitute_registered;
                     $credits_earned     =$credits_earned  + $substitute_credits;
                     $gradepoints_earned =$gradepoints_earned  + $substitute_gradepoint;

                 }
                 }

       }
       return array('credits_registered'=>$credits_registered,'credits_earned'=>$credits_earned,'gradepoints_earned'=>$gradepoints_earned);
      }


      public function get_honors_minors_data($register_no,$exam_registration_date){

        $Hcredits_registered =0;
        $no_of_online_credits_registered=0;
        $no_of_online_credits_earned=0;
        $Hcredits_earned     =0;
        $Hgradepoints_earned =0;
        $no_of_hons=0;
        $no_of_mins=0;
        $hons_subs=array();

        $this->db->select('a.credits,a.subject_code,b.flag,a.type');
        $this->db->from('subject a');
        $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
        $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date <=' =>  $exam_registration_date));
        $this->db->where_not_in('a.type',array('online course','online','ncc','vac'));
        $this->db->where_in('b.flag',array(1,2));
        $this->db->order_by('a.credits desc');
        $query=$this->db->get();
        //echo $this->db->last_query();
        if($query->num_rows() >0){
         foreach ($query->result() as $row) {
             $Hcredits_registered=$Hcredits_registered+$row->credits;
         }

        }


       if($Hcredits_registered < 18){
         $this->db->select('a.credits,a.subject_code,b.flag,a.type');
         $this->db->from('subject a');
         $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
         $this->db->join('mapping c','b.registration_id=c.registration_id');
         $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date <=' =>  $exam_registration_date));
         $this->db->where_in('a.type',array('online course','online','ncc','vac'));
         $this->db->where_in('b.flag',array(1,2));
         $this->db->order_by('a.credits desc,a.subject_code asc');
         $query2=$this->db->get();
         if($query2->num_rows() >0){
          foreach ($query2->result() as $row2) {

                if(($Hcredits_registered <= 19  && $Hcredits_registered >= 18) || ($no_of_online_credits_registered <= 7 && $no_of_online_credits_registered >= 6)){
                    break;
              }else{

                     $Hcredits_registered              =$Hcredits_registered+$row2->credits;
                     $no_of_online_credits_registered  =$no_of_online_credits_registered+$row2->credits;


              }
          }

         }

       }

       $this->db->select('a.subject_code,a.credits, d.gradepoint,b.flag');
       $this->db->from('subject a');
       $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
       $this->db->join('mapping c','b.registration_id=c.registration_id');
       $this->db->join('marks d','c.dummyno=d.dummyno');
       $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date <=' =>  $exam_registration_date));
       $this->db->where_not_in('a.type',array('online course','online','ncc','vac'));
       $this->db->where_not_in('d.grade', array('RA','W','SA','AB'));
       $this->db->where('d.gradepoint >=',5);
       $this->db->where_in('b.flag',array(1,2));
       $this->db->order_by('a.credits desc,a.subject_code asc');
       $query3=$this->db->get();
       if($query3->num_rows() >0){
        foreach ($query3->result() as $row3) {

          if($row3->flag ==1) $no_of_hons++;
          if($row3->flag ==2) $no_of_mins++;
          $Hgp                 =$row3->credits*$row3->gradepoint;
          $Hcredits_earned     =$Hcredits_earned+$row3->credits;
          $Hgradepoints_earned =$Hgradepoints_earned+$Hgp;
          $hons_subs[]          =$row3->subject_code;

        }
       }

      if($Hcredits_earned < 18){
        $this->db->select('a.subject_code,a.credits, d.gradepoint,b.flag');
        $this->db->from('subject a');
        $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
        $this->db->join('marks d','c.dummyno=d.dummyno');
        $this->db->where(array('b.register_no' =>$register_no,'c.exam_registration_date <=' =>  $exam_registration_date));
        $this->db->where_in('a.type',array('online course','online','ncc','vac'));
        $this->db->where_not_in('d.grade', array('RA','W','SA','AB'));
        $this->db->where('d.gradepoint >=',5);
        $this->db->where_in('b.flag',array(1,2));
        $this->db->order_by('a.credits desc,d.gradepoint desc,a.subject_code asc');
        $query4=$this->db->get();
      //  echo $this->db->last_query();
        if($query4->num_rows() >0){
         foreach ($query4->result() as $row4) {
               if(($Hcredits_earned <= 19 && $Hcredits_earned >= 18) ||   ($no_of_online_credits_earned <= 7 && $no_of_online_credits_earned >= 6)){
                   break;
             }else{

               if($row4->flag ==1) $no_of_hons++;
               if($row4->flag ==2) $no_of_mins++;
             $Hgp                             =$row4->credits*$row4->gradepoint;
             $Hcredits_earned                 =$Hcredits_earned+$row4->credits;
             $Hgradepoints_earned             =$Hgradepoints_earned+$Hgp;
             $hons_subs[]                     =$row4->subject_code;
             $no_of_online_credits_earned     =$no_of_online_credits_earned+$row4->credits;

             }
         }

        }

      }
       return array('Hcredits_registered'=>$Hcredits_registered,'no_of_online_credits_registered'=>$no_of_online_credits_registered,'Hcredits_earned'=>$Hcredits_earned,'Hgradepoints_earned'=>$Hgradepoints_earned,'no_of_online_credits_earned'=>$no_of_online_credits_earned,'honours_minors_subjects'=>$hons_subs,'no_of_hons'=>$no_of_hons,'no_of_mins'=>$no_of_mins);
      }



      public function get_CGPA($register_no,$semesters,$exam_registration_date){
        $credits_earned=$gradepoints_earned=0;
        $this->db->select("a.subject_code,b.exam_registration_date,d.credits, c.gradepoint , d.credits,c.grade,c.result,c.gradepoint,a.flag");
        $this->db->from('student_course_registration a');
        $this->db->join('mapping b','a.registration_id=b.registration_id');
        $this->db->join('marks c','b.dummyno=c.dummyno');
        $this->db->join('subject d','a.subject_code=d.subject_code');
        $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>  $exam_registration_date));
        if(is_array($semesters)){
            $this->db->where_in('a.semester', $semesters);
        }else{
            $this->db->where('a.semester <=', $semesters);
        }
        $this->db->where_not_in('c.grade', array('RA','W','SA','AB'));
        $this->db->where('c.gradepoint >=',5);
        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
        $query=$this->db->get();

        if($query->num_rows() >0){
           foreach($query->result() as $row) {
             $flag=$row->flag;
             if($flag !=1 && $flag !=2){
             //if($row->gradepoint >=5 &&$row->result=='PASS' || $row->result=='Pass' || $row->result=='pass'){
               $gp=$row->credits * $row->gradepoint;
               $credits_earned=$credits_earned+$row->credits;
               $gradepoints_earned=$gradepoints_earned+$gp;
               // }else{
               //      if($row->exam_registration_date=='2020-11-01'){
               //
               //        $this->db->select("d.credits, c.gradepoint , d.credits");
               //        $this->db->from('student_course_registration a');
               //        $this->db->join('mapping b','a.registration_id=b.registration_id');
               //        $this->db->join('marks c','b.dummyno=c.dummyno');
               //        $this->db->join('subject d','a.subject_code=d.subject_code');
               //        $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date=' =>'2021-05-01','a.subject_code'=>$row->subject_code));
               //        $this->db->where(array('c.gradepoint >='=>5));
               //        $this->db->where_not_in('c.grade',array('RA','SA','AB'));
               //        $query2=$this->db->get();
               //        if($query2->num_rows() >0){
               //          foreach ($query2->result() as $row2) {
               //            $gp=$row2->credits * $row2->gradepoint;
               //            $credits_earned=$credits_earned+$row2->credits;
               //            $gradepoints_earned=$gradepoints_earned+$gp;
               //            //  echo   $this->db->last_query().'</br>';
               //          }
               //
               //          }
               //        }
               //   }
               }
               }
           }

            return array('credits_earned'=>$credits_earned,'gradepoints_earned'=>$gradepoints_earned);
      }

      public function get_GPA($register_no,$semester,$exam_registration_date){
        $credits_earned=$gradepoints_earned=$gp=0;
        $this->db->select("a.subject_code,b.exam_registration_date,d.credits, (c.gradepoint * d.credits) as gradepoints_earned,c.grade,c.result,c.gradepoint,a.flag");
        $this->db->from('student_course_registration a');
        $this->db->join('mapping b','a.registration_id=b.registration_id');
        $this->db->join('marks c','b.dummyno=c.dummyno');
        $this->db->join('subject d','a.subject_code=d.subject_code');
        $this->db->where('a.semester', $semester);
        $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>  $exam_registration_date));
        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
        $query=$this->db->get();
        if($query->num_rows() >0){
           foreach($query->result() as $row) {
             $flag=$row->flag;
             if($flag !=1 && $flag !=2){
             if($row->gradepoint >=5 &&$row->result=='PASS' || $row->result=='Pass' || $row->result=='pass'){
               $credits_earned=$credits_earned+$row->credits;
               $gradepoints_earned=$gradepoints_earned+$row->gradepoints_earned;
               $gp=$gp+$row->gradepoint;
               }else{
                    if($row->exam_registration_date=='2020-11-01'){

                      $this->db->select("d.credits, (c.gradepoint * d.credits) as gradepoints_earned,c.gradepoint");
                      $this->db->from('student_course_registration a');
                      $this->db->join('mapping b','a.registration_id=b.registration_id');
                      $this->db->join('marks c','b.dummyno=c.dummyno');
                      $this->db->join('subject d','a.subject_code=d.subject_code');
                      $this->db->where(array('a.subject_code'=>$row->subject_code,'a.register_no' =>$register_no,'b.exam_registration_date=' =>'2021-05-01'));
                      $this->db->where(array('c.gradepoint >='=>5));
                      $this->db->where_not_in('c.grade',array('RA','SA','AB'));
                      $query2=$this->db->get();
                      if($query2->num_rows() >0){
                        foreach ($query2->result() as $row2) {
                          $credits_earned=$credits_earned+$row2->credits;
                          $gradepoints_earned=$gradepoints_earned+$row2->gradepoints_earned;
                            $gp=$gp+$row2->gradepoint;
                        }

                        }
                      }
                 }
               }
               }
           }
            return array('credits_earned'=>$credits_earned,'gradepoints_earned'=>$gradepoints_earned,'gp'=>$gp);
      }
      public function get_registered_credits($register_no,$semesters){
        $credits_registered=0;
        $this->db->select("a.credits,b.flag");
         $this->db->from('subject a');
         $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
         $this->db->where(array('b.register_no' =>$register_no));
         if(is_array($semesters)){
             $this->db->where_in('b.semester', $semesters);
         }else{
             $this->db->where('b.semester <=', $semesters);
         }
         $this->db->where_not_in('a.type',array('online course','ncc','vac'));
         $query=$this->db->get();
          if($query->num_rows() >0){
            foreach($query->result() as $row) {
            $flag=$row->flag;
            if($flag !=1 && $flag !=2){
            $credits_registered=$credits_registered+$row->credits;
            }
          }
        }
        return $credits_registered;
      }

      public function get_registered_credits_sem($register_no,$semesters){
        $credits_registered=0;
        $this->db->select("a.credits,b.flag");
         $this->db->from('subject a');
         $this->db->join('student_course_registration b','a.subject_code=b.subject_code');
         $this->db->where(array('b.register_no' =>$register_no));
         $this->db->where_in('b.semester', $semesters);
         $this->db->where_not_in('a.type',array('online course','ncc','vac'));
         $query=$this->db->get();
        // var_dump($this->db->last_query());
          if($query->num_rows() >0){
            foreach($query->result() as $row) {
            $flag=$row->flag;
            if($flag !=1 && $flag !=2){
            $credits_registered=$credits_registered+$row->credits;
            }
          }
        }
        return $credits_registered;
      }
      public function check_RA_count($register_no,$semesters,$exam_registration_date){
        $raCount=0;
        $this->db->select("distinct(a.subject_code),a.flag");
        $this->db->from('student_course_registration a');
        $this->db->join('mapping b','a.registration_id=b.registration_id');
        $this->db->join('marks c','b.dummyno=c.dummyno');
        $this->db->join('subject d','a.subject_code=d.subject_code');
        $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>  $exam_registration_date));
        $this->db->where_in('a.semester',$semesters);
        $this->db->where_in('c.grade',array('RA','SA','AB'));
        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
        $query=$this->db->get();
        $raCount=$query->num_rows();
        if($query->num_rows() >0){
           foreach ($query->result() as $row) {
             $flag=$row->flag;
             if($flag !=1 && $flag !=2){
            $ra_sub=$row->subject_code;
            $this->db->select("b.exam_registration_date");
            $this->db->from('student_course_registration a');
            $this->db->join('mapping b','a.registration_id=b.registration_id');
            $this->db->join('marks c','b.dummyno=c.dummyno');
            $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>$exam_registration_date,'a.subject_code'=>$ra_sub));
            $this->db->where(array('c.gradepoint >='=>5));
            $this->db->where_not_in('c.grade',array('RA','SA','AB'));
            $query2=$this->db->get();
            if($query2->num_rows() >0){
               $raCount= $raCount-1;
            }
           }
         }
        }
         return $raCount;
      }
      public function get_arrear_history($register_no,$semesters,$exam_registration_date){
        $raCount=0;
        $isRA=0;
        $overalRA=0;
        $CRA=0;
        $arrears=$current_arrears=$history=array();
        $this->db->select("distinct(a.subject_code),a.flag");
        $this->db->from('student_course_registration a');
        $this->db->join('mapping b','a.registration_id=b.registration_id');
        $this->db->join('marks c','b.dummyno=c.dummyno');
        $this->db->join('subject d','a.subject_code=d.subject_code');
        $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>$exam_registration_date));
        if(is_array($semesters)){
            $this->db->where_in('a.semester', $semesters);
        }else{
            $this->db->where('a.semester <=', $semesters);
        }
        $this->db->where_in('c.grade',array('RA','SA','AB'));
        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
        $query=$this->db->get();
        $raCount=$query->num_rows();
        $overalRA=$query->num_rows();
        //echo $this->db->last_query();
        if($query->num_rows() >0){
           foreach ($query->result() as $row) {
             $flag=$row->flag;
             if($flag !=1 && $flag !=2){
            $ra_sub=$row->subject_code;
            $this->db->select("b.exam_registration_date");
            $this->db->from('student_course_registration a');
            $this->db->join('mapping b','a.registration_id=b.registration_id');
            $this->db->join('marks c','b.dummyno=c.dummyno');
            $this->db->where(array('a.register_no' =>$register_no,'a.subject_code'=>$ra_sub,'b.exam_registration_date <=' =>$exam_registration_date));
            $this->db->where(array('c.gradepoint >='=>5));
            $this->db->where_not_in('c.grade',array('RA','SA','AB'));
            $query2=$this->db->get();
            if($query2->num_rows() >0){
                   $row2=$query2->row();
                   $edate=$row2->exam_registration_date;
                   if(strtolower(date("M", strtotime($edate)))=='may') {
                     $month='AM';
                   }else if(strtolower(date("M", strtotime($edate)))=='nov') {
                     $month='ND';
                   }
                       $year  = date("Y", strtotime($edate));
                       $passed_cycle=$month.''.substr($year,-2);
                if($edate=='2021-05-01'){
                  $this->db->select("b.exam_registration_date");
                  $this->db->from('student_course_registration a');
                  $this->db->join('mapping b','a.registration_id=b.registration_id');
                  $this->db->join('marks c','b.dummyno=c.dummyno');
                  $this->db->join('subject d','d.subject_code=a.subject_code');
                  $this->db->where_not_in('d.type',array('project','lab'));
                  $this->db->where(array('a.register_no' =>$register_no,'a.subject_code'=>$ra_sub,'b.exam_registration_date=' =>'2020-11-01'));
                  $this->db->where_in('c.grade',array('RA'));
                  $query3=$this->db->get();
                        if($query3->num_rows() >0){
                              $raCount= $raCount-1;
                              $CRA=$CRA+1;
                              //$isRA=0;
                        }else{
                          $isRA=1;
                         $raCount= $raCount-1;
                          $arrears[]=$ra_sub;
                          $history[]=$ra_sub.'('.$passed_cycle.')';
                          }
                 }else{
                    $isRA=1;
                   $raCount= $raCount-1;
                    $arrears[]=$ra_sub;
                    $history[]=$ra_sub.'('.$passed_cycle.')';
                    }

            }else{
              $isRA=1;
               $arrears[]=$ra_sub;
                 //$history[]=$ra_sub;
               $current_arrears[]=$ra_sub;
            }
          }
           }
        }
        $history_of_arrears=$overalRA-$CRA;
              if($raCount==0 && $overalRA==$CRA){
                $isRA=0;
                }
                return array('arrear_count'=>$raCount,'isRA'=>$isRA,'current_arrears'=>$current_arrears,'history'=>$history,'arrears'=>$arrears,'history_of_arrears'=>$history_of_arrears);
      }

      public function get_arrear_history_sem($register_no,$semesters,$exam_registration_date){
        $raCount=0;
        $isRA=0;
        $overalRA=0;
        $CRA=0;
        $arrears=array();
        $this->db->select("distinct(a.subject_code),a.flag");
        $this->db->from('student_course_registration a');
        $this->db->join('mapping b','a.registration_id=b.registration_id');
        $this->db->join('marks c','b.dummyno=c.dummyno');
        $this->db->join('subject d','a.subject_code=d.subject_code');
        $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date <=' =>$exam_registration_date));
        $this->db->where('a.semester <=',$semesters);
        $this->db->where_in('c.grade',array('RA','SA','AB'));
        $this->db->where_not_in('d.type',array('online course','ncc','vac'));
        $query=$this->db->get();
        $raCount=$query->num_rows();
        $overalRA=$query->num_rows();
        if($query->num_rows() >0){
           foreach ($query->result() as $row) {
             $flag=$row->flag;
             if($flag !=1 && $flag !=2){
            $ra_sub=$row->subject_code;
            $this->db->select("b.exam_registration_date");
            $this->db->from('student_course_registration a');
            $this->db->join('mapping b','a.registration_id=b.registration_id');
            $this->db->join('marks c','b.dummyno=c.dummyno');
            $this->db->where(array('a.register_no' =>$register_no,'a.subject_code'=>$ra_sub));
            $this->db->where(array('c.gradepoint >='=>5));
            $this->db->where_not_in('c.grade',array('RA','SA','AB'));
            $query2=$this->db->get();
            if($query2->num_rows() >0){
                   $row2=$query2->row();
                   $edate=$row2->exam_registration_date;
                if($edate=='2021-05-01'){
                  $this->db->select("b.exam_registration_date");
                  $this->db->from('student_course_registration a');
                  $this->db->join('mapping b','a.registration_id=b.registration_id');
                  $this->db->join('marks c','b.dummyno=c.dummyno');
                  $this->db->join('subject d','d.subject_code=a.subject_code');
                  $this->db->where_not_in('d.type',array('project','lab'));
                  $this->db->where(array('a.register_no' =>$register_no,'b.exam_registration_date=' =>'2020-11-01','a.subject_code'=>$ra_sub));
                  $this->db->where_in('c.grade',array('RA'));
                  $query3=$this->db->get();
                        if($query3->num_rows() >0){
                              $raCount= $raCount-1;
                              $CRA=$CRA+1;
                              //$isRA=0;
                        }else{
                          $isRA=1;
                         $raCount= $raCount-1;
                         $arrears[]=$ra_sub;
                          }
                 }else{
                    $isRA=1;
                   $raCount= $raCount-1;
                   $arrears[]=$ra_sub;
                    }

            }else{
              $isRA=1;
             $arrears[]=$ra_sub;
            }
          }
           }
        }
        $history_of_arrears=$overalRA-$CRA;
              if($raCount==0 && $overalRA==$CRA){
                $isRA=0;
                }
                return array('arrear_count'=>$raCount,'isRA'=>$isRA,'arrears'=>$arrears,'history_of_arrears'=>$history_of_arrears);
      }
      public function get_exam_registration_date($regno,$sem){
        $this->db->select('min(b.registration_date) as regdate');
        $this->db->from('student_course_registration b');
        $this->db->join('mapping c','b.registration_id=c.registration_id');
        $this->db->join('marks d','d.dummyno=c.dummyno');
       $this->db->where('b.register_no LIKE'.'"'.$regno.'0'.'%"');
        $this->db->where('b.semester',$sem);
       $query=$this->db->get();
       if($query->num_rows() >0){
         return $query->row()->regdate;

         }
      }
      public function calculate_internal($register_no,$subcode,$mtype, $val,$marks,$cycle){
        $catarr=array();
        $subject=$this->get_subject_info($subcode);
        $type=$subject['subtype'];
        $subcat=$subject['subcat'];
        $cat1=$cat2=$cat3=$cat4=$sat=$ass1=$ass2='';
        if($type=='theory' || $type=='ncc'){
          $this->db->select('*');
          $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle));
          $query=$this->db->get('final_internal_marks');
          if($query->num_rows() ==1){
             $row=$query->row();
             $cat1=$row->cat1;
             $cat2=$row->cat2;
              $sat=$row->sat;
              $ass1=$row->ass1;
              $ass2=$row->ass2;
              if($mtype=='cat'){
                  if($val==1)  $cat1=$marks;
                  if($val==2)  $cat2=$marks;
              }else if($mtype=='sat'){
                  $sat=$marks;

              }else if($mtype=='assignment'){
                if($val==1)  $ass1=$marks;
                if($val==2)  $ass2=$marks;
              }
              if($cat1==NULL || $cat1=='' || $cat1=='AB'){
                $cat1=0;
              }
              if($cat2==NULL || $cat2=='' || $cat2=='AB'){
                $cat2=0;
              }
              if($sat==NULL || $sat=='' || $sat=='AB'){
                $sat=0;
              }
              if($ass1==NULL || $ass1=='' || $ass1=='AB'){
                $ass1=0;
              }
              if($ass2==NULL || $ass2=='' || $ass2=='AB'){
                $ass2=0;
              }
                $catarr[]=$cat1;
                $catarr[]=$cat2;
                $catarr[]=$sat;
                rsort($catarr);
                return round($catarr[0]*0.3+$catarr[1]*0.3+$ass1*0.2+$ass2*0.2);
          }else{
            if($marks==NULL || $marks=='' || $marks=='AB'){
              $marks=0;
            }
            if($mtype=='cat' || $mtype=='sat'){
              return round($marks * 0.3);
            }else if($mtype=='assignment'){
              return round($marks*0.2);
            }

          }

        }else{
              $cat1=$cat2=$cat3=$sat=$ass1='';
            $this->db->select('*');
            $this->db->where(array('register_no'=>$register_no,'subject_code'=>$subcode,'cycle'=>$cycle));
            $query=$this->db->get('final_internal_marks');
            if($query->num_rows() ==1){
               $row=$query->row();
               $cat1=$row->cat1;
               $cat2=$row->cat2;
               $cat3=$row->cat3;
               $sat=$row->sat;
               $ass1=$row->ass1;
                if($mtype=='cat'){
                    if($val==1)  $cat1=$marks;
                    if($val==2)  $cat2=$marks;

                }else if($mtype=='sat'){
                    $sat=$marks;

                }else if($mtype=='assignment'){
                  if($val==1)  $ass1=$marks;
                }else if($mtype=='lab'){
                  $cat3=$marks;
                }
                if($cat1==NULL || $cat1=='' || $cat1=='AB'){
                  $cat1=0;
                }
                if($cat2==NULL || $cat2=='' || $cat2=='AB'){
                  $cat2=0;
                }
                if($cat3==NULL || $cat3=='' || $cat3=='AB'){
                  $cat3=0;
                }
                if($sat==NULL || $sat=='' || $sat=='AB'){
                  $sat=0;
                }
                if($ass1==NULL || $ass1=='' || $ass1=='AB'){
                  $ass1=0;
                }
                  $catarr[]=$cat1;
                  $catarr[]=$cat2;
                  $catarr[]=$sat;
                  rsort($catarr);
              //    echo $register_no.' '.$catarr[0].' '.$ass1.' '.$cat3.'</br>';
                  return round(($catarr[0]*0.6+$ass1*0.4)*0.4+$cat3*0.6);
            }else{
            //echo 'hjghk';
            if($marks==NULL || $marks=='' || $marks=='AB'){
              $marks=0;
            }
              if($mtype=='cat' || $mtype=='sat'){
                return round(($marks*0.6)*0.4);
              }else if($mtype=='assignment'){
                return round(($marks*0.4)*0.4);
              }else if($mtype=='lab'){
                return round($marks*0.6);
              }

            }
        }
      }

      public function calculate_attendance($register_no,$markid,$subcode,$mtype,$cat,$attendance,$cycle){
        $subject=$this->get_subject_info($subcode);
        $type=$subject['subtype'];
          $student=$this->GM->get_student_info($register_no);
          $regulation=$student['regulation'];
        if($type=='theory' || $type=='ncc'){
          if($subcode=='UGE2177' || $subcode=='UGE3176'){
            $tab='attendance_eg';
            $tab2='internal_marks_eg';
          }else{
            if($regulation==2018){
              $tab='attendance_r2018';
              $tab2='internal_marks_r2018';
            }else if($regulation >= 2021 && $regulation <= 2023){
              $tab='attendance_r2021';
              $tab2='internal_marks_r2021';
            }else if($regulation >= 2024){
                $tab='attendance_r2025';
              $tab2='internal_marks_r2025';
            }
          }
        }else if($type=='project' || $type=='lab'){
          $tab='attendance_lab';
          $tab2='internal_marks_lab';
        }else{
          $tab='attendance_general';
          $tab2='internal_marks_general';
        }
        $cat1=$cat2=$cat3=$cat4=$sat=$lab=$total_att=0;
          $this->db->select('sum(att) as att');
          $this->db->where(array('markid'=>$markid,'subject_code'=>$subcode,'cycle'=>$cycle));
          $query=$this->db->get($tab);
          if($query->num_rows() >0){
             $row=$query->row();
             $total_att=$row->att;
           }

           $this->db->select('sum(att) as att');
           $this->db->where(array('markid'=>$markid,'subject_code'=>$subcode,'cycle'=>$cycle));
           $query2=$this->db->get('attendance_sat');
           if($query2->num_rows() >0){
              $row2=$query2->row();
              $total_att=$total_att+$row2->att;
            }


             if($type=='project' || $type=='lab'){
               $this->db->select('attendance');
               $this->db->where(array('register_no'=>$register_no,'markid'=>$markid,'subject_code'=>$subcode,'cycle'=>$cycle));
               $query3=$this->db->get($tab2);
               if($query3->num_rows() >0){
                 $row3=$query3->row();
               $lab=$row3->attendance;
             }
             }else{
               $this->db->select('cat,attendance');
               $this->db->where(array('register_no'=>$register_no,'markid'=>$markid,'subject_code'=>$subcode,'cycle'=>$cycle));
               $query3=$this->db->get($tab2);
               if($query3->num_rows() >0){
               foreach ($query3->result() as $row3) {
                  if($row3->cat==1){
                     $cat1=$row3->attendance;
                  }else if($row3->cat==2){
                    $cat2=$row3->attendance;
                  }else if($row3->cat==3){
                       $cat3=$row3->attendance;
                  }else if($row3->cat==4){
                      $cat4=$row3->attendance;
                  }
               }
             }

            }

            $this->db->select('attendance');
            $this->db->where(array('register_no'=>$register_no,'markid'=>$markid,'subject_code'=>$subcode,'cycle'=>$cycle));
            $query4=$this->db->get('sat_marks');
            if($query4->num_rows() >0){
              foreach ($query4->result() as $row4) {
               $sat=$row4->attendance;
              }
             }

              if($mtype=='cat'){
                  if($cat==1)  $cat1=$attendance;
                  if($cat==2)  $cat2=$attendance;
                  if($cat==3)  $cat3=$attendance;
                  if($cat==4)  $cat4=$attendance;
              }else if($mtype=='sat'){
                  $sat=$attendance;
                  $cat4=0;
              }else{
                  $lab=$attendance;
                  $cat3=0;
              }

                $attendance_present=$cat1+$cat2+$cat3+$cat4+$sat+$lab;

                return round(($attendance_present/$total_att)*100);
          }
          public function withheld($register_no,$cycle){
            $wh_cat=$wh_cat2=$witheld_category='';
            $witheld_status=0;
             $this->db->select("*");
             $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle,'status'=>1));
             $query20=$this->db->get('withheld');
             if($query20->num_rows()==1){
               $row20=$query20->row();
              $witheld_status=0;
              }else{

                $this->db->select("*");
                $this->db->where(array('register_no'=>$register_no,'cycle'=>$cycle,'status'=>0));
                $query20=$this->db->get('withheld');
                if($query20->num_rows() >0){
                  $row20=$query20->row();
                 $witheld_category=$row20->wh_category;
                 $witheld_status=1;
                  switch($witheld_category){
                   case 2:$wh_cat='WH1';$wh_cat2='*WH1 - Malpractice';break;
                   case 3:$wh_cat='WH2';$wh_cat2='*WH2 - Want of Clarification';break;
                   }
              }

            }
            //print_r($this->db->last_query());

                return array('wh_status'=>$witheld_status,'wh_msg'=>$wh_cat2,'wh_cat'=>$wh_cat,'wh_code'=>$witheld_category);


          }
 public function cycle_name($cycle){
   if(strtolower(date("M", strtotime($cycle)))=='may') {
      $month='April / May' ;$mon2='AprilMay';
    }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
      $month='November / December';$mon2='NovDec';
    }
    $year  = date("Y", strtotime($cycle));
    $session  = $month.' '.$year;
    return $session;
 }
 public function check_claim_entry($staffid,$batch,$regulation,$subject,$program,$section,$semester,$cycle){

   //var_dump(func_get_args());

 //var_dump($where);
     $sub=$this->get_subject_info($subject);
     if($sub['subtype']=='project'){
       $tab='project_claim';
       if($section==null){
         $where=array('subject_code'=>$subject,'program'=>$program,'cycle'=>$cycle,'batch'=>$batch,'regulation'=>$regulation,'semester'=>$semester);
         }else{
           $where=array('subject_code'=>$subject,'program'=>$program,'cycle'=>$cycle,'batch'=>$batch,'regulation'=>$regulation,'semester'=>$semester,'section'=>$section);
         }
         $this->db->select('*');
         $this->db->where($where);
          $this->db->where('internal_examiner like "%'.$staffid.'%"');
         $sql=$this->db->get($tab);
     //}else if($sub['subtype']=='lab'){
      }else{
       $tab='lab_claim';
       if($section==null){
         $where=array('subject_code'=>$subject,'program'=>$program,'cycle'=>$cycle,'batch'=>$batch,'regulation'=>$regulation,'semester'=>$semester,'internal_examiner'=>$staffid);
         }else{
           $where=array('subject_code'=>$subject,'program'=>$program,'cycle'=>$cycle,'batch'=>$batch,'regulation'=>$regulation,'semester'=>$semester,'section'=>$section,'internal_examiner'=>$staffid);
         }
         $this->db->select('*');
         $this->db->where($where);
         $sql=$this->db->get($tab);
     }

     //echo $this->db->last_query();
     if($sql->num_rows() >0){
       return true;
     }else {
       return false;
     }

 }
}
