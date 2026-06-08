<?php
defined('BASEPATH') or exit('No direct script access allowed');
class General_model_second extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }



    public function get_branch_info($program)
    {
        $data = array('program_id' => $program);
        $this->db->select('program_name,degree,dept,abbr');
        $this->db->where($data);
        $query = $this->db->get('program');
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $branch['programname'] = $row->program_name;
            $branch['abbr'] = $row->abbr;
              $branch['dept'] = $row->dept;
            $branch['degree'] = $row->degree;
            return $branch;
        } else {
            return false;
        }
    }
    public function get_subject_info($subcode)
    {
        $data = array('subject_code' => $subcode);
        $this->db->select('subject_code,subject_name,type, credits');
        $this->db->where($data);
        $query = $this->db->get('subject');
        if ($query->num_rows() === 1) {
            $row = $query->row();
            switch ($row->type) {
                case 'online course': $subtype = 'Online Course'; break;
                case 'theory': $subtype = 'Theory'; break;
                case 'tcpc': $subtype = 'Theory Cum Practical Course';/*Theory cum Lab*/ break;
                case 'lab': $subtype = 'Lab'; break;
                case 'project': $subtype = 'Project';break;
                case 'ncc': $subtype = 'NCC'; break;
                default: $subtype =  $row->type;
            }
            $subjects = array('subcode' => $row->subject_code,'subname' => $row->subject_name, 'credit' => $row->credits,  'type' => $subtype,'subtype'=>trim($row->type));
            return $subjects;
        } else {
            return false;
        }
    }
    public function get_staff_info($username)
    {
        $this->db->select('staffid,staffname,email,dept,desg');
        $this->db->where('staffid', $username);
        $query = $this->db->get('staff');
        if ($query->num_rows() === 1) {
            $row = $query->row();
            $array = array('staffid'=>$row->staffid,'staffname'=>$row->staffname,'dept' => $row->dept,'desg'=>$row->desg,'email'=>$row->email);
            return $array;
        } else {
            return false;
        }
    }
    public function get_student_info($username)
    {
        $this->db->select('digital_id,register_no,name,dob,program,year_of_joining,regulation,gender,admission_mode,section,section_I,section_II,emailid,pemailid,aadhar_no');
        $this->db->where('register_no', trim($username));
        $query = $this->db->get('student');
        if ($query->num_rows() == 1) {
            $row = $query->row();
            $branch=$this->get_branch_info($row->program);
            $array = array('digital_id'=>$row->digital_id,'register_no'=>$row->register_no,'name'=>$row->name,'dob' => $row->dob,'gender'=>$row->gender,'program'=>$row->program,'abbr'=>$branch['degree'].' '.$branch['abbr'],
            'department'=>$branch['dept'],'dept'=>$branch['degree'].' '.$branch['programname'],'kdept'=>$branch['programname'],'year_of_joining'=>$row->year_of_joining,'regulation'=>$row->regulation,'admission_mode'=>$row->admission_mode,
            'section'=>$row->section,'section_I'=>$row->section_I,'section_II'=>$row->section_II,'email'=>$row->emailid,'pemail'=>$row->pemailid,'aadhar'=>$row->aadhar_no);
            return $array;
        } else {
            return array('digital_id'=>'','register_no'=>'','name'=>'','dob' => '','gender'=>'','program'=>'','abbr'=>'',
            'department'=>'','dept'=>'','kdept'=>'','year_of_joining'=>'','regulation'=>'','admission_mode'=>'',
            'section'=>'','section_I'=>'','section_II'=>'','email'=>'','pemail'=>'','aadhar'=>'');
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



         public function get_staff($dept)
    {
        $this->db->select("staffname,staffid");
        $this->db->where("dept", $dept);
        $this->db->order_by('staffid asc');
        $this->db->where("desg regexp 'professor|controller|principal|head|research|visiting faculty'");
        $this->db->where('resigned',1);
        $query=$this->db->get('staff');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Staff </option>';
            foreach ($query->result() as $row) {
                $option.= '<option id="'.$row->staffname.'" value="'.$row->staffid.'">'.$row->staffname.' ('.$row->staffid.')</option>';
            }
        }
        return $option;
    }
    public function get_batch($cycle,$degree,$branch)
    {

            if($branch==1000)
            {
                $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'");
                $this->db->where('cycle_date',$cycle);
                $queryc=$this->db->get('cycle');
                $rowc = $queryc->row();
                $year=$rowc->year;

                $this->db->select('duration_in_yrs');
                $this->db->where("degree", $degree);
                $this->db->where("program_id", $branch);
                $query2=$this->db->get('program');
                $row2=$query2->row();
                $to=$year + $row2->duration_in_yrs;
                $option = '<option value=""> Choose Batch </option>';
                $option.= '<option value="'.$year.'">'.$year.' - '.$to.'</option>';
            }else{
                $this->db->select("distinct(year_of_joining)");
                $this->db->order_by('year_of_joining desc');
                $this->db->where('year_of_joining >=',2018);
                $query=$this->db->get('student');
                $option ='';
                if ($query->num_rows() >0) {
                $option = '<option value=""> Choose Batch </option>';
                foreach ($query->result() as $row) {
                    $this->db->select('duration_in_yrs');
                    $this->db->where("degree", $degree);
                    $this->db->where("program_id", $branch);
                    $query2=$this->db->get('program');
                    $row2=$query2->row();
                    $to=$row->year_of_joining + $row2->duration_in_yrs;
                    $option.= '<option value="'.$row->year_of_joining.'">'.$row->year_of_joining.' - '.$to.'</option>';
                }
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
        //$this->db->where('section_I <>','NUL');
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
            if ($row->section !='' || $row->section !=null) {
                    $option.= '<option value="all">All</option>';
            }
        }
        return $option;
    }


    public function get_section_subject($branch,$cycle,$sem,$subject)
    {
            $program=$branch;
            if($sem==1){
              if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
                $branch=1000;
              }
            }

            $data=array('cycle'=>$cycle,'program'=>$branch,'sem'=>$sem,'subcode'=>$subject);
            $this->db->select("distinct(section) as section");
            $this->db->where($data);
            $this->db->order_by("section");
            $query=$this->db->get('sublink');
            $option ='';

            if ($query->num_rows() >0) {
                $option = '<option value=""> Choose Section </option>';
                foreach ($query->result() as $row) {
                    if ($row->section !='' || $row->section !=null) {
                        $option.= '<option value="'.$row->section.'">'.$row->section.'</option>';
                    }
                }
            }
            return $option;
    }

public function get_subjectdetails($branch,$cycle,$sem,$subject,$section)
{
    $program=$branch;
    if($sem==1){
      if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
        $branch=1000;
      }
    }

    if($section == '' || $section == 'NULL'){
        $data=array('cycle'=>$cycle,'program'=>$branch,'sem'=>$sem,'subcode'=>$subject);
    }else{
        $data=array('cycle'=>$cycle,'program'=>$branch,'sem'=>$sem,'subcode'=>$subject,'section'=>$section);
    }
    $this->db->select("*");
    $this->db->where($data);
    $query=$this->db->get('sublink');
    $row=$query->row();
    $markid=$row->markid;
    $staffid=$row->staffid;
    $regulation=$row->regulation;
    $res = array('markid' => $markid,'staffid' =>$staffid,'regulation' =>$regulation) ;
    return $res;
}


     public function get_regulation()
    {
        $this->db->select("distinct(regulation)");
        $this->db->where("regulation <> 0");
        $this->db->order_by('regulation desc');
        $query=$this->db->get('student');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Regulation </option>';
            foreach ($query->result() as $row) {

                              $option.= '<option value="'.$row->regulation.'">'.$row->regulation.'</option>';

            }
        }
        return $option;
    }

     public function get_subject($regulation,$branch,$sem,$subtype)
    {
      /*  if($subtype == 'OE'){
            $data=array('regulation'=>$regulation,'sem'=>$sem);
        }else{
            $data=array('regulation'=>$regulation,'program'=>$branch,'sem'=>$sem);
        }
       $this->db->select("distinct(subject_code)");
       $this->db->where($data);
        $this->db->like('Group',$subtype);
        $this->db->order_by('subject_code desc');
        $query=$this->db->get('subject_curriculum');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Subject </option>';
            foreach ($query->result() as $row) {

                              $option.= '<option value="'.$row->subject_code.'">'.$row->subject_code.'</option>';

            }
        }
        return $option;  */

        $group = '';

        if($subtype == 'OE'){
            $data=array('regulation'=>$regulation,'sem'=>$sem);
          //  $group = "subgroup like '%".$subtype."%'";
        }else if($subtype == 'PE'){
            $data=array('regulation'=>$regulation,'program'=>$branch,'sem'=>$sem);
           // $group = "subgroup like '%".$subtype."%'";
        }else if($subtype == 'HE'){
            $data=array('regulation'=>$regulation,'program'=>$branch,'sem'=>$sem);
           // $group = "subgroup like '%".$subtype."%'";
        }else if($subtype == 'ME'){
            $data=array('regulation'=>$regulation,'program'=>$branch,'sem'=>$sem);
          //  $group = "subgroup like '%".$subtype."%'";
        } else if($subtype == 'H'){
            $data=array('regulation'=>$regulation,'program'=>$branch);
           // $group = array('honours'=>'1');
        }else if($subtype == 'M'){
            $data=array('regulation'=>$regulation,'program <>'=>$branch);
            //$group = array('honours'=>'1');
        }else{
            $data=array('regulation'=>$regulation,'program'=>$branch,'sem'=>$sem);
          //  $group = "subgroup like '%".$subtype."%'";
        }
       $this->db->select("distinct(subject_code)");
       $this->db->where($data);
      // $this->db->where($group);
        $this->db->order_by('subject_code desc');
        $query=$this->db->get('subject_curriculum');
//   echo $this->db->last_query();
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Subject </option>';
            foreach ($query->result() as $row) {

                              //$option.= '<option value="'.$row->subject_code.'">'.$row->subject_code.'</option>';
							  $sub = $this->GMS->get_subject_info($row->subject_code);
							  $option.= '<option value="'.$row->subject_code.'">'.$row->subject_code.' - '.$sub['subname'].'</option>';

            }
        }
        return $option;

    }
   public function get_dept()
    {
        $this->db->select("distinct(dept)");
        $this->db->like('desg', 'PROFESSOR');
        $this->db->like('desg', 'PROFESSOR', 'after');
        $this->db->where('dept <>', 'Counselling Centre');
        $this->db->order_by('dept asc');
        $query=$this->db->get('staff');
        $option ='';
        if ($query->num_rows() >0) {

            $option = '<option value=""> Choose Department </option>';
            foreach ($query->result() as $row) {
                $option.= '<option value="'.$row->dept.'">'.$row->dept.'</option>';
            }
        }
        return $option;
    }

    public function get_sem($cycle, $branch, $batch, $section)
    {
        if ($branch==1000) {
            $data=array('program'=>$branch,'batch'=>$batch,'cycle'=>$cycle);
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

    public function get_subject_esem($cycle,$branch,$sem)
    {
      $program=$branch;
      if($sem==1){
        if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
          $branch=1000;
        }
      }
        $this->db->select("distinct(subcode)");
        $this->db->where('cycle',$cycle);
        $this->db->where('program',$branch);
        $this->db->where('sem',$sem);
        $this->db->order_by('subcode desc');
        $query=$this->db->get('sublink');

        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Subject </option>';
            foreach ($query->result() as $row) {

                              $option.= '<option value="'.$row->subcode.'">'.$row->subcode.'</option>';

            }
        }
        return $option;
    }

    public function get_sem_subject($cycle, $branch)
    {

            $data=array('cycle'=>$cycle,'program'=>$branch);
            $this->db->select("distinct(sem) as sem");
            $this->db->where($data);
            $this->db->order_by("sem");
            $query=$this->db->get('sublink');
			print_r($this->db->last_query());

        $option='';
        $month=date("F", strtotime($cycle));
        if ($query->num_rows() >0) {
            $option.= '<option value="">Choose Semester</option>';
            foreach ($query->result() as $row) {

                        $option.= '<option value="'.$row->sem.'">'.$row->sem.'</option>';

            }
        }
        return $option;
    }

	public function get_allsubject($cycle)
    {
        $this->db->select("distinct(subcode)");
        $this->db->where('cycle',$cycle);
        $this->db->order_by('subcode desc');
        $query=$this->db->get('sublink');
        $option ='';
        if ($query->num_rows() >0) {
            $option = '<option value=""> Choose Subject </option>';
            foreach ($query->result() as $row) {

                              $option.= '<option value="'.$row->subcode.'">'.$row->subcode.'</option>';

            }
        }
        return $option;
    }

	public function get_sub_faculty($cycle,$subject)
    {
        $extstaffname=$extstaffid='';
        $data = array('subject_code'=>$subject,'cycle'=>$cycle);
        $this->db->select('*');
        $this->db->where($data);
        $query=$this->db->get('qpdetails');
        if ($query->num_rows() == 1) {
            $res = $query->row();
            $extstaffname = $res->external;

            $data2 = array('subject_code'=>$subject,'cycle'=>$cycle,'type'=>$res->type);
            $this->db->select('*');
            $this->db->where($data2);
            $query2=$this->db->get('subject_experts');
            if ($query2->num_rows() == 1) {
                $res2 = $query2->row();
                $extstaffid = $res2->staffid;
            }
        }
        return array('extstaff'=>$extstaffname , 'extstaffid'=>$extstaffid);
    }


}
