<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Staff_Model_second extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model', 'GM');
        $this->load->model('Auth_model', 'AU');
        $this->staffid = $this->session->userdata('username');
    }

  public function get_staffdata($staffname)
{


     $table = '<table>
       <thead>
         <tr>
          <td  width="5%" class="cell-29">S.No</td>
          <td  class="cell-29">Staff ID</td>
          <td  class="cell-29">Name</td>
          <td  class="cell-29">Designation</td>
          <td  class="cell-29">Department</td>
         </tr>
         </thead>';
    $table .= '<tbody>';

    $this->db->select('*');
    $this->db->from('staff');
    $this->db->where("staffname like '%$staffname%'");
    $this->db->order_by('staffname asc');
    $sql=$this->db->get();

    if($sql->num_rows() >0)
    {
        $staffno = $sql->num_rows();
        $sno = 1;
        foreach ($sql->result() as $row)
        {
                $table.='<tr>
                <td  width="5%" class="text-center" >'.$sno++.'</td>
                <td  class="text-center">'.$row->staffid.'</td>
                <td  class="text-left">'.$row->staffname.'</td>
                <td  class="text-left">'.$row->desg.'</td>
                <td  class="text-left">'.$row->dept.'</td>
                <tr>';

                $progress =round(($sno/$staffno) * 100);
                $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
                $this->db->update('progress_second');
                sleep(0);
                session_write_close();
        }
    }

       $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
       $this->db->update('progress_second');

       $table.='<tfoot><br><br>
       <tr>
       <button type="button" class="btn btn-success btn-block col-md-12"  id="exportreport">Export To Excel</button>
       </tr>
        </tfoot>';

       $table .= '</tbody></table>';
       return array('result'=>true,'table'=>$table);
   }

     public function get_form2_3_data($cycle,$degree)
{

     $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'"); //to find the academic year from cycle
     $this->db->where('cycle_date',$cycle);
     $queryc=$this->db->get('cycle');
     $rowc = $queryc->row();
     $sno=1;

     if ($degree == 'UG')
     {
         $deg = 'program.program_id in (1001,1002,1003,3001,3002,3003,5001,5002)';
     }else{
         $deg = 'program.program_id in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,8001)';
     }

     $table = '<table>
       <thead>
         <tr>
           <td  colspan="8" class="cell-29">Number of students who appeared for the examinations conducted by the institution during the year  '.$rowc->month.'-'.$rowc->year.'</td>
         </tr>
         <tr>
          <td  width="5%" class="cell-29">S.No</td>
          <td  class="cell-29">Month and Year </td>
          <td  class="cell-29">Register Number </td>
          <td  class="cell-29">Name of students</td>
          <td  class="cell-29">Batch</td>
          <td  class="cell-29">Program</td>
          <td  class="cell-29">Sem</td>
          <td  class="cell-29">Date of appearing for examinations</td>
         </tr>
         </thead>';
    $table .= '<tbody>';

    $grade = array('W','SA','AB') ;
    $result = array('W','SA','AB');

    $this->db->select('distinct(student.register_no)');
    $this->db->from('student_course_registration');
    $this->db->join('student','student.register_no=student_course_registration.register_no');
    $this->db->join('program','program.program_id=student.program');
    $this->db->where('student.status <>','discontinued');
    $this->db->where('student_course_registration.registration_date',$cycle);
    $this->db->where($deg);
    $this->db->order_by('student.register_no asc');
    $this->db->order_by('student.year_of_joining asc');
    $this->db->order_by('program.program_id asc');
    $this->db->order_by('student.register_no asc');
    $sql=$this->db->get();
    if($sql->num_rows() == 0)
    {
        $this->db->select('distinct(student.register_no)');
        $this->db->from('student_course_registration_r2021');
        $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
        $this->db->join('program','program.program_id=student.program');
        $this->db->where('student.status <>','discontinued');
        $this->db->where('student_course_registration_r2021.registration_date',$cycle);
        $this->db->where($deg);
        $this->db->order_by('student.register_no asc');
        $this->db->order_by('student.year_of_joining asc');
        $this->db->order_by('program.program_id asc');
        $this->db->order_by('student.register_no asc');
        $sql=$this->db->get();
    }
    if($sql->num_rows() >0)
    {
        $stdno = $sql->num_rows();
        if(!isset($_SESSION))   {
                session_start();
        }
        foreach ($sql->result() as $row)
        {
            $exam_dates='';

            $this->db->select('*');
            $this->db->from('student_course_registration');
            $this->db->join('student','student.register_no=student_course_registration.register_no');
            $this->db->where('student_course_registration.register_no',$row->register_no);
            $this->db->where('registration_date',$cycle);
            $sql3=$this->db->get();
            if($sql3->num_rows() ==0)
            {
                $this->db->select('*');
                $this->db->from('student_course_registration_r2021');
                $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                $this->db->where('student_course_registration_r2021.register_no',$row->register_no);
                $this->db->where('registration_date',$cycle);
                $sql3=$this->db->get();
            }

            if($sql3->num_rows() >0)
            {
                $row3 = $sql3->row();
                $this->db->select("dept,degree,program_name");
                $this->db->where('program_id',$row3->program);
                $queryp=$this->db->get('program');
                $rowp = $queryp->row();

                if ($degree == 'PG') { $program_degree = $rowp->degree.' '.$rowp->program_name; }
                else {  $program_degree = $rowp->degree.' '.$rowp->dept;  }

                $table.='<tr>
                <td  width="5%" class="text-center" >'.$sno++.'</td>
                <td  class="text-center">'.$rowc->month.'-'.$rowc->year.'</td>
                <td  class="text-center">'.$row->register_no.'</td>
                <td  class="text-center">'.$row3->name.'</td>
                <td  class="text-center">'.$row3->year_of_joining.'</td>
                <td  class="text-center">'.$program_degree.'</td>
                </td><td  class="text-center">'.$row3->semester.'</td>';


                foreach ($sql3->result() as $row3) {

                    $this->db->select('*');
                    $this->db->from('mapping m');
                    $this->db->where('m.registration_id',$row3->registration_id);
                    $this->db->where('m.exam_registration_date',$cycle);
                    $this->db->order_by('m.registration_id asc');
                    $sql4=$this->db->get();
                    if($sql4->num_rows() ==0)
                    {
                        $this->db->select('*');
                        $this->db->from('mapping_r2021 m');
                        $this->db->where('m.registration_id',$row3->registration_id);
                        $this->db->where('m.exam_registration_date',$cycle);
                        $this->db->order_by('m.registration_id asc');
                        $sql4=$this->db->get();
                    }

                    if($sql4->num_rows() >0)
                    {
                        $row4 = $sql4->row();
                        $this->db->select('*');
                        $this->db->from('marks');
                        $this->db->where('dummyno',$row4->dummyno);
                        $this->db->where_not_in('grade',$grade);
                        $this->db->where_not_in('result',$result);
                        $sql5=$this->db->get();
                        if($sql5->num_rows() >0)
                        {
                            $this->db->select('exam_date');
                            $this->db->from('exam_timetable');
                            $this->db->where('cycle',$cycle);
                            $this->db->where('subject_code',$row3->subject_code);
                            $this->db->order_by('exam_date asc');
                            $sql6=$this->db->get();
                            if($sql6->num_rows() >0)
                            {
                                $row6 = $sql6->row();
                                if($row6->exam_date == NULL)
                                {
                                    $exam_dates.='';
                                }else{
                                    $exam_dates.=date("d-m-Y", strtotime($row6->exam_date)).' , ' ;
                                }
                            }
                        }
                    }
                }
            }

            $table.='</td><td  class="text-center">'.substr($exam_dates, 0,-2).'</td>';
            $table.='<tr>';

            $progress =round(($sno/$stdno) * 100);
            $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
            $this->db->update('progress_second');
            sleep(0);
            session_write_close();
        }
    }

       $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
       $this->db->update('progress_second');

       $table.='<tfoot><br><br>
       <tr>
       <button type="button" class="btn btn-success btn-block col-md-12"  id="exportreport">Export To Excel</button>
       </tr>
        </tfoot>';


       $table .= '</tbody></table>';
       return array('result'=>true,'table'=>$table);
   }



public function get_form_revaluation_data($cycle,$degree)
{

     $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'"); //to find the academic year from cycle
     $this->db->where('cycle_date',$cycle);
     $queryc=$this->db->get('cycle');
     $rowc = $queryc->row();
     $sno=1;
     if ($degree == 'UG')
     {
         $deg = 'p.program_id in (1001,1002,1003,3001,3002,3003,5001,5002)';
     }else{
         $deg = 'p.program_id in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,8001)';
     }

     $this->db->select('distinct(s.register_no)');
     $this->db->from('valuation2 v');
     $this->db->join('mapping m','m.dummyno=v.dummyno');
     $this->db->join('student_course_registration sc','m.registration_id=sc.registration_id');
     $this->db->join('student s','s.register_no=sc.register_no');
     $this->db->join('program p','p.program_id=s.program');
     $this->db->where('sc.registration_date',$cycle);
     $this->db->where($deg);
     $this->db->order_by('s.year_of_joining asc');
     $this->db->order_by('p.program_id asc');
     $this->db->order_by('s.register_no asc');
     $sql=$this->db->get();
     if($sql->num_rows() == 0)
     {
             $this->db->select('distinct(s.register_no),name,year_of_joining,sc.semester,s.program');
             $this->db->from('valuation2 v');
             $this->db->join('mapping_r2021 m','m.dummyno=v.dummyno');
             $this->db->join('student_course_registration_r2021 sc','m.registration_id=sc.registration_id');
             $this->db->join('student s','s.register_no=sc.register_no');
             $this->db->join('program p','p.program_id=s.program');
             $this->db->where('sc.registration_date',$cycle);
             $this->db->where($deg);
             $this->db->order_by('s.year_of_joining asc');
             $this->db->order_by('p.program_id asc');
             $this->db->order_by('s.register_no asc');
             $sql=$this->db->get();
     }
     if($sql->num_rows() >0)
     {
         $stdno = $sql->num_rows();
         $table = '<table>
           <thead>
             <tr>
               <td  colspan="8" class="cell-29">Number of students applied for the revaluation of the answer scripts for the examinations held in  '.$rowc->month.'-'.$rowc->year.' is  '.$stdno.'</td>
               </tr>
               <tr>
              <td  width="5%" class="cell-29">S.No</td>
              <td  class="cell-29">Register Number </td>
              <td  class="cell-29">Name of students</td>
              <td  class="cell-29">Batch</td>
              <td  class="cell-29">Program</td>
              <td  class="cell-29">Sem</td>
              <td  class="cell-29">Subject Code</td>
              <td  class="cell-29">Subject Count</td>
             </tr>
             </thead>';
        $table .= '<tbody>';

        if(!isset($_SESSION))   {
                session_start();
        }
        foreach ($sql->result() as $row)
        {
            $subject='';

            $this->db->select('*');
            $this->db->from('student_course_registration');
            $this->db->join('mapping','mapping.registration_id=student_course_registration.registration_id');
            $this->db->join('valuation2','valuation2.dummyno=mapping.dummyno');
            $this->db->join('student','student.register_no=student_course_registration.register_no');
            $this->db->where('student_course_registration.register_no',$row->register_no);
            $this->db->where('registration_date',$cycle);
            $sql2=$this->db->get();
            if($sql2->num_rows() ==0)
            {
                $this->db->select('*');
                $this->db->from('student_course_registration_r2021');
                $this->db->join('mapping','mapping.registration_id=student_course_registration_r2021.registration_id');
                $this->db->join('valuation2','valuation2.dummyno=mapping.dummyno');
                $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                $this->db->where('student_course_registration_r2021.register_no',$row->register_no);
                $this->db->where('registration_date',$cycle);
                $sql2=$this->db->get();
            }
            foreach ($sql2->result() as $row2)
            {
                $subject.=$row2->subject_code.',';
            }

            $row2 = $sql2->row();
            $this->db->select("program_name,dept,degree");
            $this->db->where('program_id',$row2->program);
            $queryp=$this->db->get('program');
            $rowp = $queryp->row();

            if ($degree == 'PG') { $program_degree = $rowp->degree.' '.$rowp->program_name; }
            else {  $program_degree = $rowp->degree.' '.$rowp->dept;  }

            $table.='<tr>
                    <td  width="5%" class="text-center" >'.$sno++.'</td>
                    <td  class="text-center">'.$row->register_no.'</td>
                    <td  class="text-center">'.$row2->name.'</td>
                    <td  class="text-center">'.$row2->year_of_joining.'</td>
                    <td  class="text-center">'.$program_degree.'</td>
                    </td><td  class="text-center">'.$row2->semester.'</td>
                    </td><td  class="text-center">'.substr($subject,0,-1).'</td>
                    </td><td  class="text-center">'.$sql2->num_rows().'</td>';


            $table.='<tr>';

            $progress =round(($sno/$stdno) * 100);
            $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
            $this->db->update('progress_second');
            sleep(0);
            session_write_close();
        }
    }

       $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
       $this->db->update('progress_second');

       $table.='<tfoot><br><br>
       <tr>
       <button type="button" class="btn btn-success btn-block col-md-12"  id="exportreport">Export To Excel</button>
       </tr>
        </tfoot>';


       $table .= '</tbody></table>';
       return array('result'=>true,'table'=>$table);
   }
public function get_namelist($degree,$batch,$cycle,$branch,$section)
{

     $sno=1;
     $table='';
     if ($degree == 'UG' || $degree == 'B.E. / B.Tech.')
     {
         $deg = 'p.program_id in (1001,1002,1003,3001,3002,3003,5001,5002)';
     }else if($degree=='PG'){
         $deg = 'p.program_id in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,8001)';
     }else{
		 if($section=='' || $section ==NULL || $section=='all'){
			  $deg = 'p.program_id in ('.$branch.')';
		 }else{
			  $deg = 'p.program_id in ('.$branch.') and s.section="'.$section.'"';
		 }
		
	 }


	 $this->db->select('max(year_of_joining) as batch');
	 $this->db->from('student');
	 $query=$this->db->get();
     $max_batch=$query->row()->batch;
	 
	 
	 
	 $this->db->select('max(b.semester) as sem');
	 $this->db->from('student a');
	 $this->db->join('student_course_registration b','a.register_no=b.register_no');
     $this->db->where('a.year_of_joining',$batch);
	 $this->db->where_in('a.program',$deg);
	 $query2=$this->db->get();
     $max_sem=$query2->row()->sem;

     // FIXED: correct select syntax to include mobileno
	 $this->db->select('distinct(s.register_no), s.mobileno');  // changed line
	 $this->db->from('student s');
	 $this->db->join('program p','p.program_id=s.program');
	 $this->db->where('s.year_of_joining',$batch);
	 $this->db->where('s.status <>','discontinued');
	 $this->db->where($deg);
	 $this->db->order_by('s.year_of_joining asc');
	 $this->db->order_by('p.program_id asc');
	 $this->db->order_by('s.register_no asc');
	 $sql=$this->db->get();
     if($sql->num_rows() >0)
     {
         $stdno = $sql->num_rows();
         $table = '<table>
           <thead>
             <tr>
               <!-- <td  colspan="11" class="cell-29">Number of students is  '.$stdno.'</td>-->
               <td  colspan="12" class="cell-29">Number of students is  '.$stdno.'</td>
               </tr>
               <tr>
              <td  width="5%" class="cell-29">S.No</td>
              <td  class="cell-29">Digital ID</td>
              <td  class="cell-29">UMIS Number</td>
              <td  class="cell-29">Register Number</td>
              <td  class="cell-29">Name</td>
              <td  class="cell-29">DOB</td>
              <td  class="cell-29">Gender</td>
              <td  class="cell-29">Program</td>
			  <td  class="cell-29">Section</td>
			  <td  class="cell-29">Mobile No</td>
              <td  class="cell-29">Email ID</td>
			   <td  class="cell-29">ABC ID</td>
             </tr>
             </thead>';
         $table .= '<tbody>';

          //  if(!isset($_SESSION)) {
                  //  session_start();
           // }
            foreach ($sql->result() as $result_row)
            {
         
					  if($degree == 'UG')
					{
						if($max_sem == 1){
                            // ADDED: include s.mobileno in select
							$this->db->select('s.name,s.gender,s.dob,s.program,s.digital_id,s.emailid,umis_no,s.section_I as section,s.abcid,s.mobileno');
						}else{
                            // ADDED: include s.mobileno in select
							$this->db->select('s.name,s.gender,s.dob,s.program,s.digital_id,s.emailid,umis_no,s.section as section,s.abcid,s.mobileno');
						}
						
					}else{
                        // ADDED: include s.mobileno in select
						$this->db->select('s.name,s.gender,s.dob,s.program,s.digital_id,s.emailid,umis_no,s.section as section,s.abcid,s.mobileno');
					}
				


                $this->db->from('student s');
                $this->db->join('program p','p.program_id=s.program');
                $this->db->where('s.register_no',$result_row->register_no);
                $this->db->order_by('s.register_no asc');
                $sql2=$this->db->get();
				//print_r($this->db-last_query());
                if($sql2->num_rows() > 0)$row = $sql2->row();

                $this->db->select("program_name,dept,degree");
                $this->db->where('program_id',$row->program);
                $queryp=$this->db->get('program');
                $rowp = $queryp->row();

                if ($degree == 'PG') { $program_degree = $rowp->degree.' '.$rowp->program_name; }
                else {  $program_degree = $rowp->degree.' '.$rowp->dept;  }

                 $this->db->select('*');
                $this->db->from('attendance_lack');
                $this->db->where(array('register_no'=>$result_row->register_no,'cycle'=>$cycle));
                $att_lack=$this->db->get();
				//echo $this->db->last_query().'</br>';
                if($att_lack->num_rows() ==0){
					
                $table.='<tr>
                        <td  width="5%" class="text-center" >'.$sno++.'</td>
                        <td  class="text-center">'.$row->digital_id.'</td>
                        <td  class="text-center">'.$row->umis_no.'</td>
                        <td  class="text-center">'.$result_row->register_no.'</td>
                        <td  class="text-left">'.$row->name.'</td>
                        <td  class="text-center">'.$row->dob.'</td>
                        <td  class="text-center">'.$row->gender.'</td>
                        <td  class="text-left">'.$program_degree.'</td>
						 <td  class="text-center">'.$row->section.'</td>
						  <td  class="text-center">'.$row->mobileno.'</td>   <!-- already present, now $row->mobileno has value -->
						 
                        <td  class="text-left">'.$row->emailid.'</td>
						<td  class="text-left">'.$row->abcid.'</td>';



                $table.='</tr>';
				
				}

               // $progress =round(($sno/$stdno) * 100);
               // $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
               // $this->db->update('progress_second');
               // sleep(0);
               // session_write_close();
            }
     }

     //  $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
       //$this->db->update('progress_second');

       $table.='<tfoot><br><br>
       <tr>
       <button type="button" class="btn btn-success btn-block col-md-12"  id="exportreport">Export To Excel</button>
       </tr>
        </tfoot>';


       $table .= '</tbody></table>';
       return array('result'=>true,'table'=>$table);
   }
  /* public function get_namelist($cycle,$degree,$batch)
{

     $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'"); //to find the academic year from cycle
     $this->db->where('cycle_date',$cycle);
     $queryc=$this->db->get('cycle');
     $rowc = $queryc->row();
     $sno=1;
     if ($degree == 'UG')
     {
         $deg = 'p.program_id in (1001,1002,1003,3001,3002,3003,5001,5002)';
     }else{
         $deg = 'p.program_id in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,8001)';
     }

     $this->db->select('distinct(s.register_no),name,sc.semester,s.program,s.digital_id,s.emailid');
     $this->db->from('student s');
     $this->db->join('student_course_registration sc','s.register_no=sc.register_no');
     $this->db->join('program p','p.program_id=s.program');
     $this->db->where('sc.registration_date',$cycle);
     $this->db->where('s.year_of_joining',$batch);
	 $this->db->where('s.status <>','discontinued');
     $this->db->where($deg);
     $this->db->order_by('s.year_of_joining asc');
     $this->db->order_by('p.program_id asc');
     $this->db->order_by('s.register_no asc');
     $sql=$this->db->get();
     if($sql->num_rows() == 0)
     {
             $this->db->select('distinct(s.register_no),name,sc.semester,s.program,s.digital_id,s.emailid');
             $this->db->from('student s');
             $this->db->join('student_course_registration_r2021 sc','s.register_no=sc.register_no');
             $this->db->join('program p','p.program_id=s.program');
             $this->db->where('sc.registration_date',$cycle);
             $this->db->where('s.year_of_joining',$batch);
			 $this->db->where('s.status <>','discontinued');
             $this->db->where($deg);
             $this->db->order_by('s.year_of_joining asc');
             $this->db->order_by('p.program_id asc');
             $this->db->order_by('s.register_no asc');
             $sql=$this->db->get();
     }
     if($sql->num_rows() >0)
     {
         $stdno = $sql->num_rows();
         $table = '<table>
           <thead>
             <tr>
               <td  colspan="9" class="cell-29">Number of students applied for the revaluation of the answer scripts for the examinations held in  '.$rowc->month.'-'.$rowc->year.' is  '.$stdno.'</td>
               </tr>
               <tr>
              <td  width="5%" class="cell-29">S.No</td>
              <td  class="cell-29">Digital ID</td>
              <td  class="cell-29">UMIS Number</td>
              <td  class="cell-29">Register Number</td>
              <td  class="cell-29">Name</td>
              <td  class="cell-29">Program</td>
              <td  class="cell-29">Semester</td>
              <td  class="cell-29">Section</td>
              <td  class="cell-29">Email ID</td>
             </tr>
             </thead>';
         $table .= '<tbody>';

            if(!isset($_SESSION)) {
                    session_start();
            }
            foreach ($sql->result() as $row)
            {
                $this->db->select("program_name,dept,degree");
                $this->db->where('program_id',$row->program);
                $queryp=$this->db->get('program');
                $rowp = $queryp->row();

                if ($degree == 'PG') { $program_degree = $rowp->degree.' '.$rowp->program_name; }
                else {  $program_degree = $rowp->degree.' '.$rowp->dept;  }

                if($row->semester == 1)
                {
                        $this->db->select('section_I as section');
                        $this->db->from('student');
                        $this->db->where('register_no',$row->register_no);
                        $sql2=$this->db->get();
                }else  if($row->semester == 2)
                {
                        $this->db->select('section_II as section');
                        $this->db->from('student');
                        $this->db->where('register_no',$row->register_no);
                        $sql2=$this->db->get();
                }else{
                        $this->db->select('section');
                        $this->db->from('student');
                        $this->db->where('register_no',$row->register_no);
                        $sql2=$this->db->get();
                }
                $row2 = $sql2->row();
                $table.='<tr>
                        <td  width="5%" class="text-center" >'.$sno++.'</td>
                        <td  class="text-center">'.$row->digital_id.'</td>
                        <td  class="text-center"></td>
                        <td  class="text-center">'.$row->register_no.'</td>
                        <td  class="text-center">'.$row->name.'</td>
                        <td  class="text-center">'.$program_degree.'</td>
                        </td><td  class="text-center">'.$row->semester.'</td>
                        </td><td  class="text-center">'.$row2->section.'</td>
                        </td><td  class="text-center">'.$row->emailid.'</td>';


                $table.='</tr>';

                $progress =round(($sno/$stdno) * 100);
                $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
                $this->db->update('progress_second');
                sleep(0);
                session_write_close();
            }
     }

       $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
       $this->db->update('progress_second');

       $table.='<tfoot><br><br>
       <tr>
       <button type="button" class="btn btn-success btn-block col-md-12"  id="exportreport">Export To Excel</button>
       </tr>
        </tfoot>';


       $table .= '</tbody></table>';
       return array('result'=>true,'table'=>$table);
   }  */

   public function get_form_online_data($cycle)
{

     $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'"); //to find the academic year from cycle
     $this->db->where('cycle_date',$cycle);
     $queryc=$this->db->get('cycle');
     $rowc = $queryc->row();

     $sno=$sno2=1;
     $std_tot_count=0;
     $civil_vac=$mech_vac=$chem_vac=$eee_vac=$ece_vac=$bme_vac=$cse_vac=$it_vac=$icse_vac=$ey_vac=$mf_vac=$evst_vac=$ped_vac=$ae_vac=$cs_vac=$vlsi_vac=$med_vac=$pcse_vac=$pit_vac=$mba_vac=0;
     $civil_online=$mech_online=$chem_online=$eee_online=$ece_online=$bme_online=$cse_online=$it_online=$icse_online=$ey_online=$mf_online=$evst_online=$ped_online=$ae_online=$cs_online=$vlsi_online=$med_online=$pcse_online=$pit_online=$mba_online=0;
 /*    if ($degree == 'UG')
     {
         $deg = 'p.program_id in (1001,1002,1003,3001,3002,3003,5001,5002)';
     }else{
         $deg = 'p.program_id in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,8001)';
     } */

     $this->db->select('distinct(subject_code),subject_name,type,credits');
     $this->db->from('subject');
     $this->db->where('type in ("vac","online course")');
     $sql=$this->db->get();
     if($sql->num_rows() >0)
     {
         $stdno = $sql->num_rows();
         $table = '<table>
           <thead>
             <tr>
               <td  colspan="27" class="cell-29">Number of students studied VAC and Online Courses in  '.$rowc->month.'-'.$rowc->year.'  </td>
               </tr>
               <tr>
              <td  class="cell-29">S.No</td>
              <td  class="cell-29">Subject Code</td>
              <td  class="cell-29">Subject Name</td>
              <td  class="cell-29">Subject Type</td>
              <td  class="cell-29">Credit</td>
              <td  class="cell-29">Batch</td>
              <td  class="cell-29">1001</td>
              <td  class="cell-29">1002</td>
              <td  class="cell-29">1003</td>
              <td  class="cell-29">3001</td>
              <td  class="cell-29">3002</td>
              <td  class="cell-29">3003</td>
              <td  class="cell-29">5001</td>
              <td  class="cell-29">5002</td>
              <td  class="cell-29">7001</td>
              <td  class="cell-29">2001</td>
              <td  class="cell-29">2002</td>
              <td  class="cell-29">2003</td>
              <td  class="cell-29">4001</td>
              <td  class="cell-29">4002</td>
              <td  class="cell-29">4003</td>
              <td  class="cell-29">4004</td>
              <td  class="cell-29">4005</td>
              <td  class="cell-29">6001</td>
              <td  class="cell-29">6002</td>
              <td  class="cell-29">8001</td>
              <td  class="cell-29">Total Number of Students</td>
             </tr>
             </thead>';
        $table .= '<tbody>';

        $table2 = '<table>
           <thead>
              <tr><td  colspan="27" class="cell-29">Results of  Value Added Courses and Online Courses -  '.$rowc->month.'-'.$rowc->year.'  </td></tr>
              <tr>
              <td  class="cell-29">S.No</td>
              <td  class="cell-29">Digital ID</td>
              <td  class="cell-29">Program</td>
              <td  class="cell-29">Register No.</td>
              <td  class="cell-29">Name</td>
              <td  class="cell-29">Subject Code</td>
              <td  class="cell-29">Subject Name</td>
              <td  class="cell-29">Credit</td>
              <td  class="cell-29">Type</td>
              <td  class="cell-29">Grade</td>
             </tr>
             </thead>';
        $table .= '<tbody>';

        if(!isset($_SESSION))   {
                session_start();
        }
        foreach ($sql->result() as $row)
        {

            $this->db->select('distinct(year_of_joining)');
            $this->db->from('student_course_registration');
            $this->db->join('student','student.register_no=student_course_registration.register_no');
            $this->db->where('subject_code',$row->subject_code);
            $this->db->where('registration_date',$cycle);
            $this->db->order_by('year_of_joining asc');
            $sql1=$this->db->get();
            if($sql1->num_rows() == 0)
            {
                $this->db->select('distinct(year_of_joining)');
                $this->db->from('student_course_registration_r2021');
                $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                $this->db->where('subject_code',$row->subject_code);
                $this->db->where('registration_date',$cycle);
                $this->db->order_by('year_of_joining asc');
                $sql1=$this->db->get();
            }
            if($sql1->num_rows() > 0)
            {
                $table.='<tr class="tbrow">
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$sno++.'</td>
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$row->subject_code.'</td>
                    <td  class="text-left"   rowspan="'.$sql1->num_rows().'" style="padding-left:10px;">'.$row->subject_name.'</td>
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$row->type.'</td>
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$row->credits.'</td>';

                foreach ($sql1->result() as $row1)
                {
                    $table.='<td  class="text-center">'.$row1->year_of_joining.'</td>';

                    $this->db->select('distinct(program)');
                    $this->db->from('student_course_registration');
                    $this->db->join('student','student.register_no=student_course_registration.register_no');
                    $this->db->where('subject_code',$row->subject_code);
                    $this->db->where('registration_date',$cycle);
                    $this->db->where('year_of_joining',$row1->year_of_joining);
                    $this->db->order_by('program asc');
                    $sql2=$this->db->get();
                    if($sql2->num_rows() == 0)
                    {
                        $this->db->select('distinct(program)');
                        $this->db->from('student_course_registration_r2021');
                        $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                        $this->db->where('subject_code',$row->subject_code);
                        $this->db->where('registration_date',$cycle);
                        $this->db->where('year_of_joining',$row1->year_of_joining);
                        $this->db->order_by('program asc');
                        $sql2=$this->db->get();
                    }

                    if($sql2->num_rows() > 0)
                    {
                        $civil=$mech=$chem=$eee=$ece=$bme=$cse=$it=$icse=$ey=$mf=$evst=$ped=$ae=$cs=$vlsi=$med=$pcse=$pit=$mba=$std_count=0;
                        foreach ($sql2->result() as $row2)
                        {
                            $this->db->select('*');
                            $this->db->from('student_course_registration');
                            $this->db->join('student','student.register_no=student_course_registration.register_no');
                            $this->db->join('mapping','mapping.registration_id=student_course_registration.registration_id');
                            $this->db->join('marks','marks.dummyno=mapping.dummyno');
                            $this->db->where('subject_code',$row->subject_code);
                            $this->db->where('year_of_joining',$row1->year_of_joining);
                            $this->db->where('registration_date',$cycle);
                            $this->db->where('student.program',$row2->program);
                            $sql3=$this->db->get();
                            if($sql3->num_rows() ==0)
                            {
                                $this->db->select('*');
                                $this->db->from('student_course_registration_r2021');
                                $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                                $this->db->join('mapping_r2021','mapping_r2021.registration_id=student_course_registration_r2021.registration_id');
                                $this->db->join('marks','marks.dummyno=mapping_r2021.dummyno');
                                $this->db->where('subject_code',$row->subject_code);
                                $this->db->where('year_of_joining',$row1->year_of_joining);
                                $this->db->where('registration_date',$cycle);
                                $this->db->where('student.program',$row2->program);
                                $sql3=$this->db->get();
                            }

                            foreach ($sql3->result() as $row3)
                            {
                                // echo $sno2++.'--'.$row3->digital_id.'--'.$row3->program.'--'.$row3->register_no.'--'.$row3->name.'--'.$row3->subject_code.'<br>';
                                $table2.='<tr class="tbrow">
                                        <td  class="text-center">'.$sno2++.'</td>
                                        <td  class="text-center">'.$row3->digital_id.'</td>
                                        <td  class="text-center">'.$row3->program.'</td>
                                        <td  class="text-center">'.$row3->register_no.'</td>
                                        <td  class="text-left">'.$row3->name.'</td>
                                        <td  class="text-center">'.$row->subject_code.'</td>
                                        <td  class="text-left" style="padding-left:10px;">'.$row->subject_name.'</td>
                                        <td  class="text-center">'.$row->credits.'</td>
                                        <td  class="text-center">'.$row->type.'</td>
                                        <td  class="text-center">'.$row3->grade.'</td></tr>';

                            }

                            //   $this->db->select("program_name,dept,degree");
                            //$this->db->where('program_id',$row2->program);
                            //$queryp=$this->db->get('program');
                            //$rowp = $queryp->row();

                            //if ($rowp->degree == 'M.E.' ||$rowp->degree == 'M.Tech.'  ||$rowp->degree == 'M.B.A.') { $program_degree = $rowp->degree.' '.$rowp->program_name; }
                            //else {  $program_degree = $rowp->degree.' '.$rowp->dept;  }
                            // echo $row2->program.'-'.$std_count.'<br>';

                            $std_count = $std_count+$sql3->num_rows();
                            $std_tot_count = $std_tot_count + $sql3->num_rows();

                            if($row2->program == 1001)
                            {
                                $civil=$sql3->num_rows();
                                if($row->type == 'vac')$civil_vac = $civil_vac + $civil;
                                else if($row->type == 'online course')$civil_online = $civil_online + $civil;
                            }
                            if($row2->program == 1002)
                            {
                                $mech=$sql3->num_rows();
                                if($row->type == 'vac')$mech_vac = $mech_vac + $mech;
                                else if($row->type == 'online course')$mech_online = $mech_online + $mech;
                            }
                            if($row2->program == 1003)
                            {
                                $chem=$sql3->num_rows();
                                if($row->type == 'vac')$chem_vac = $chem_vac + $chem;
                                else if($row->type == 'online course')$chem_online = $chem_online + $chem;
                            }
                            if($row2->program == 3001)
                            {
                                $eee=$sql3->num_rows();
                                if($row->type == 'vac')$eee_vac = $eee_vac + $eee;
                                else if($row->type == 'online course')$eee_online = $eee_online + $eee;
                            }
                            if($row2->program == 3002)
                            {
                                $ece=$sql3->num_rows();
                                if($row->type == 'vac')$ece_vac = $ece_vac + $ece;
                                else if($row->type == 'online course')$ece_online = $ece_online + $ece;
                            }
                            if($row2->program == 3003)
                            {
                                $bme=$sql3->num_rows();
                                if($row->type == 'vac')$bme_vac = $bme_vac + $bme;
                                else if($row->type == 'online course')$bme_online = $bme_online + $bme;
                            }
                            if($row2->program == 5001)
                            {
                                $cse=$sql3->num_rows();
                                if($row->type == 'vac')$cse_vac = $cse_vac + $cse;
                                else if($row->type == 'online course')$cse_online = $cse_online + $cse;
                            }
                            if($row2->program == 5002)
                            {
                                $it=$sql3->num_rows();
                                if($row->type == 'vac')$it_vac = $it_vac + $it;
                                else if($row->type == 'online course')$it_online = $it_online + $it;
                            }
                            if($row2->program == 7001)
                            {
                                $icse=$sql3->num_rows();
                                if($row->type == 'vac')$icse_vac = $icse_vac + $icse;
                                else if($row->type == 'online course')$icse_online = $icse_online + $icse;
                            }
                            if($row2->program == 2001)
                            {
                                $ey=$sql3->num_rows();
                                if($row->type == 'vac')$ey_vac = $ey_vac + $ey;
                                else if($row->type == 'online course')$ey_online = $ey_online + $ey;
                            }
                            if($row2->program == 2002)
                            {
                                $mf=$sql3->num_rows();
                                if($row->type == 'vac')$mf_vac = $mf_vac + $mf;
                                else if($row->type == 'online course')$mf_online = $mf_online + $mf;
                            }
                            if($row2->program == 2003)
                            {
                                $evst=$sql3->num_rows();
                                if($row->type == 'vac')$evst_vac = $evst_vac + $evst;
                                else if($row->type == 'online course')$evst_online = $evst_online + $evst;
                            }
                            if($row2->program == 4001)
                            {
                                $ped=$sql3->num_rows();
                                if($row->type == 'vac')$ped_vac = $ped_vac + $ped;
                                else if($row->type == 'online course')$ped_online = $ped_online + $ped;
                            }
                            if($row2->program == 4002)
                            {
                                $ae=$sql3->num_rows();
                                if($row->type == 'vac')$ae_vac = $ae_vac + $ae;
                                else if($row->type == 'online course')$ae_online = $ae_online + $ae;
                            }
                            if($row2->program == 4003)
                            {
                                $cs=$sql3->num_rows();
                                if($row->type == 'vac')$cs_vac = $cs_vac + $cs;
                                else if($row->type == 'online course')$cs_online = $cs_online + $cs;
                            }
                            if($row2->program == 4004)
                            {
                                $vlsi=$sql3->num_rows();
                                if($row->type == 'vac')$vlsi_vac = $vlsi_vac + $vlsi;
                                else if($row->type == 'online course')$vlsi_online = $vlsi_online + $vlsi;
                            }
                            if($row2->program == 4005)
                            {
                                $med=$sql3->num_rows();
                                if($row->type == 'vac')$med_vac = $med_vac + $med;
                                else if($row->type == 'online course')$med_online = $med_online + $med;
                            }
                            if($row2->program == 6001)
                            {
                                $pcse=$sql3->num_rows();
                                if($row->type == 'vac')$pcse_vac = $pcse_vac + $pcse;
                                else if($row->type == 'online course')$pcse_online = $pcse_online + $pcse;
                            }
                            if($row2->program == 6002)
                            {
                                $pit=$sql3->num_rows();
                                if($row->type == 'vac')$pit_vac = $pit_vac + $pit;
                                else if($row->type == 'online course')$pit_online = $pit_online + $pit;
                            }
                            if($row2->program == 8001)
                            {
                                $mba=$sql3->num_rows();
                                if($row->type == 'vac')$mba_vac = $mba_vac + $mba;
                                else if($row->type == 'online course')$mba_online = $mba_online + $mba;
                            }
                        }

                        $table.='<td  class="text-center">'.$civil.'</td>
                            <td  class="text-center">'.$mech.'</td>
                            <td  class="text-center">'.$chem.'</td>
                            <td  class="text-center">'.$eee.'</td>
                            <td  class="text-center">'.$ece.'</td>
                            <td  class="text-center">'.$bme.'</td>
                            <td  class="text-center">'.$cse.'</td>
                            <td  class="text-center">'.$it.'</td>
                            <td  class="text-center">'.$icse.'</td>
                            <td  class="text-center">'.$ey.'</td>
                            <td  class="text-center">'.$mf.'</td>
                            <td  class="text-center">'.$evst.'</td>
                            <td  class="text-center">'.$ped.'</td>
                            <td  class="text-center">'.$ae.'</td>
                            <td  class="text-center">'.$cs.'</td>
                            <td  class="text-center">'.$vlsi.'</td>
                            <td  class="text-center">'.$med.'</td>
                            <td  class="text-center">'.$pcse.'</td>
                            <td  class="text-center">'.$pit.'</td>
                            <td  class="text-center">'.$mba.'</td>
                            <td  class="text-center">'.$std_count.'</td>';
                    }
                    $table.='</tr>';
                }
            }
            //  print_r($this->db->last_query());


            $progress =round(($sno/$stdno) * 100);
            $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
            $this->db->update('progress_second');
            sleep(0);
            session_write_close();
        }

        $table.='<tr bgcolor="#e3e6f0"><td colspan="6" style="border: 1px solid white;">Number of Students(Value Added Courses)</td>
                    <td style="border: 1px solid white;">'.$civil_vac.'</td>
                    <td style="border: 1px solid white;">'.$mech_vac.'</td>
                    <td style="border: 1px solid white;">'.$chem_vac.'</td>
                    <td style="border: 1px solid white;">'.$eee_vac.'</td>
                    <td style="border: 1px solid white;">'.$ece_vac.'</td>
                    <td style="border: 1px solid white;">'.$bme_vac.'</td>
                    <td style="border: 1px solid white;">'.$cse_vac.'</td>
                    <td style="border: 1px solid white;">'.$it_vac.'</td>
                    <td style="border: 1px solid white;">'.$icse_vac.'</td>
                    <td style="border: 1px solid white;">'.$ey_vac.'</td>
                    <td style="border: 1px solid white;">'.$mf_vac.'</td>
                    <td style="border: 1px solid white;">'.$evst_vac.'</td>
                    <td style="border: 1px solid white;">'.$ped_vac.'</td>
                    <td style="border: 1px solid white;">'.$ae_vac.'</td>
                    <td style="border: 1px solid white;">'.$cs_vac.'</td>
                    <td style="border: 1px solid white;">'.$vlsi_vac.'</td>
                    <td style="border: 1px solid white;">'.$med_vac.'</td>
                    <td style="border: 1px solid white;">'.$pcse_vac.'</td>
                    <td style="border: 1px solid white;">'.$pit_vac.'</td>
                    <td style="border: 1px solid white;">'.$mba_vac.'</td>
                    <td style="border: 1px solid white;">'.$civil_vac+$mech_vac+$chem_vac+$eee_vac+$ece_vac+$bme_vac+$cse_vac+$it_vac+$icse_vac+$ey_vac+$mf_vac+$evst_vac+$ped_vac+$ae_vac+$cs_vac+$vlsi_vac+$med_vac+$pcse_vac+$pit_vac+$mba_vac.'</td></tr>
                 <tr bgcolor="#e3e6f0"><td colspan="6" style="border: 1px solid white;">Number of Students( NPTEL )</td>
                    <td style="border: 1px solid white;">'.$civil_online.'</td>
                    <td style="border: 1px solid white;">'.$mech_online.'</td>
                    <td style="border: 1px solid white;">'.$chem_online.'</td>
                    <td style="border: 1px solid white;">'.$eee_online.'</td>
                    <td style="border: 1px solid white;">'.$ece_online.'</td>
                    <td style="border: 1px solid white;">'.$bme_online.'</td>
                    <td style="border: 1px solid white;">'.$cse_online.'</td>
                    <td style="border: 1px solid white;">'.$it_online.'</td>
                    <td style="border: 1px solid white;">'.$icse_online.'</td>
                    <td style="border: 1px solid white;">'.$ey_online.'</td>
                    <td style="border: 1px solid white;">'.$mf_online.'</td>
                    <td style="border: 1px solid white;">'.$evst_online.'</td>
                    <td style="border: 1px solid white;">'.$ped_online.'</td>
                    <td style="border: 1px solid white;">'.$ae_online.'</td>
                    <td style="border: 1px solid white;">'.$cs_online.'</td>
                    <td style="border: 1px solid white;">'.$vlsi_online.'</td>
                    <td style="border: 1px solid white;">'.$med_online.'</td>
                    <td style="border: 1px solid white;">'.$pcse_online.'</td>
                    <td style="border: 1px solid white;">'.$pit_online.'</td>
                    <td style="border: 1px solid white;">'.$mba_online.'</td>
                    <td style="border: 1px solid white;">'.$civil_online+$mech_online+$chem_online+$eee_online+$ece_online+$bme_online+$cse_online+$it_online+$icse_online+$ey_online+$mf_online+$evst_online+$ped_online+$ae_online+$cs_online+$vlsi_online+$med_online+$pcse_online+$pit_online+$mba_online.'</td></tr>
                 <tr bgcolor="#e3e6f0"><td colspan="26" style="border: 1px solid white;">Total number of students </td><td style="border: 1px solid white;">'.$std_tot_count.'</td></tr>
                 <tr><td colspan="27" style="height:50px;" class="noExl"><button type="button" class="btn btn-success btn-block col-md-12"  id="exportreport">Export To Excel</button></td></tr>';

        $table.='<tr><td colspan="27" style="height:50px;"></td></tr>
                <tr><td colspan="2" bgcolor="#C0C0C0" style="font-weight:bold;">*Department Code</td><td colspan="3" bgcolor="#C0C0C0" style="font-weight:bold;">Department</td></tr>
                <tr><td colspan="2" class="text-center">1001</td><td colspan="3" class="text-left">B.E. Civil Engineering</td></tr>
                <tr><td colspan="2" class="text-center">1002</td><td colspan="3" class="text-left">B.E. Mechanical Engineering</td></tr>
                <tr><td colspan="2" class="text-center">1003</td><td colspan="3" class="text-left">B.Tech. Chemical Engineering</td></tr>
                <tr><td colspan="2" class="text-center">3001</td><td colspan="3" class="text-left">B.E. Electrical and Electronics Engineering</td></tr>
                <tr><td colspan="2" class="text-center">3002</td><td colspan="3" class="text-left">B.E. Electronics and Communication Engineering</td></tr>
                <tr><td colspan="2" class="text-center">3003</td><td colspan="3" class="text-left">B.E. Biomedical Engineering</td></tr>
                <tr><td colspan="2" class="text-center">5001</td><td colspan="3" class="text-left">B.E. Computer Science and Engineering</td></tr>
                <tr><td colspan="2" class="text-center">5002</td><td colspan="3" class="text-left">B.Tech. Information Technology</td></tr>
                <tr><td colspan="2" class="text-center">7001</td><td colspan="3" class="text-left">M.Tech.(CSE - 5 Years Integrated Course)</td></tr>
                <tr><td colspan="2" class="text-center">2001</td><td colspan="3" class="text-left">M.E. Energy Engineering</td></tr>
                <tr><td colspan="2" class="text-center">2002</td><td colspan="3" class="text-left">M.E. Manufacturing Engineering</td></tr>
                <tr><td colspan="2" class="text-center">2003</td><td colspan="3" class="text-left">M.Tech. Environmental Science and Technology</td></tr>
                <tr><td colspan="2" class="text-center">4001</td><td colspan="3" class="text-left">M.E. Power Electronics and Drives</td></tr>
                <tr><td colspan="2" class="text-center">4002</td><td colspan="3" class="text-left">M.E. Applied Electronics</td></tr>
                <tr><td colspan="2" class="text-center">4003</td><td colspan="3" class="text-left">M.E. Communication Systems</td></tr>
                <tr><td colspan="2" class="text-center">4004</td><td colspan="3" class="text-left">M.E. VLSI Design</td></tr>
                <tr><td colspan="2" class="text-center">4005</td><td colspan="3" class="text-left">M.E. Medical Electronics</td></tr>
                <tr><td colspan="2" class="text-center">6001</td><td colspan="3" class="text-left">M.E. Computer Science and Engineering</td></tr>
                <tr><td colspan="2" class="text-center">6002</td><td colspan="3" class="text-left">M.Tech. Information Technology</td></tr>
                <tr><td colspan="2" class="text-center">8001</td><td colspan="3" class="text-left">M.B.A. Master of Business Administration</td></tr>';
    }

        $table2.='<tr><td colspan="27" style="height:50px;" class="noExl"><button type="button" class="btn btn-success btn-block col-md-12"  id="exportdetailsreport">Export To Excel</button></td></tr>';


       $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
       $this->db->update('progress_second');

       if($sno > 1) $flag=1;
       else $flag=0;

       $table .= '</tbody></table>';
       return array('result'=>true,'table'=>$table,'table2'=>$table2,'flag'=>$flag);
   }

/*public function get_form_online_data($cycle)
{

     $this->db->select("YEAR(cycle_date) AS 'year', MONTHNAME(cycle_date) AS 'month'"); //to find the academic year from cycle
     $this->db->where('cycle_date',$cycle);
     $queryc=$this->db->get('cycle');
     $rowc = $queryc->row();
     $sno=1;
     $std_tot_count=0;
 //    if ($degree == 'UG')
    // {
    //     $deg = 'p.program_id in (1001,1002,1003,3001,3002,3003,5001,5002)';
    // }else{
     //    $deg = 'p.program_id in (2001,2002,2003,4001,4002,4003,4004,4005,6001,6002,7001,8001)';
   //  }

     $this->db->select('distinct(subject_code),subject_name,type,credits');
     $this->db->from('subject');
     $this->db->where('type in ("vac","online course")');
     $sql=$this->db->get();
     if($sql->num_rows() >0)
     {
         $stdno = $sql->num_rows();
         $table = '<table>
           <thead>
             <tr>
               <td  colspan="27" class="cell-29">Number of students studied VAC and Online Courses in  '.$rowc->month.'-'.$rowc->year.'  </td>
               </tr>
               <tr>
              <td  class="cell-29">S.No</td>
              <td  class="cell-29">Subject Code</td>
              <td  class="cell-29">Subject Name</td>
              <td  class="cell-29">Subject Type</td>
              <td  class="cell-29">Credit</td>
              <td  class="cell-29">Batch</td>
              <td  class="cell-29">1001</td>
              <td  class="cell-29">1002</td>
              <td  class="cell-29">1003</td>
              <td  class="cell-29">3001</td>
              <td  class="cell-29">3002</td>
              <td  class="cell-29">3003</td>
              <td  class="cell-29">5001</td>
              <td  class="cell-29">5002</td>
              <td  class="cell-29">7001</td>
              <td  class="cell-29">2001</td>
              <td  class="cell-29">2002</td>
              <td  class="cell-29">2003</td>
              <td  class="cell-29">4001</td>
              <td  class="cell-29">4002</td>
              <td  class="cell-29">4003</td>
              <td  class="cell-29">4004</td>
              <td  class="cell-29">4005</td>
              <td  class="cell-29">6001</td>
              <td  class="cell-29">6002</td>
              <td  class="cell-29">8001</td>
              <td  class="cell-29">Total Number of Students</td>
             </tr>
             </thead>';
        $table .= '<tbody>';

        if(!isset($_SESSION))   {
                session_start();
        }
        foreach ($sql->result() as $row)
        {
            $this->db->select('distinct(year_of_joining)');
            $this->db->from('student_course_registration');
            $this->db->join('student','student.register_no=student_course_registration.register_no');
            $this->db->where('subject_code',$row->subject_code);
            $this->db->where('registration_date',$cycle);
            $this->db->order_by('year_of_joining asc');
            $sql1=$this->db->get();
            if($sql1->num_rows() == 0)
            {
                $this->db->select('distinct(year_of_joining)');
                $this->db->from('student_course_registration_r2021');
                $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                $this->db->where('subject_code',$row->subject_code);
                $this->db->where('registration_date',$cycle);
                $this->db->order_by('year_of_joining asc');
                $sql1=$this->db->get();
            }
            if($sql1->num_rows() > 0)
            {
                $table.='<tr class="tbrow">
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$sno++.'</td>
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$row->subject_code.'</td>
                    <td  class="text-left"   rowspan="'.$sql1->num_rows().'" style="padding-left:10px;">'.$row->subject_name.'</td>
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$row->type.'</td>
                    <td  class="text-center" rowspan="'.$sql1->num_rows().'">'.$row->credits.'</td>';

                foreach ($sql1->result() as $row1)
                {
                    $table.='<td  class="text-center">'.$row1->year_of_joining.'</td>';

                    $this->db->select('distinct(program),subject_code,registration_date');
                    $this->db->from('student_course_registration');
                    $this->db->join('student','student.register_no=student_course_registration.register_no');
                    $this->db->where('subject_code',$row->subject_code);
                    $this->db->where('registration_date',$cycle);
                    $this->db->where('year_of_joining',$row1->year_of_joining);
                    $this->db->order_by('program asc');
                    $sql2=$this->db->get();
                    if($sql2->num_rows() == 0)
                    {
                        $this->db->select('distinct(program),subject_code,registration_date');
                        $this->db->from('student_course_registration_r2021');
                        $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                        $this->db->where('subject_code',$row->subject_code);
                        $this->db->where('registration_date',$cycle);
                        $this->db->where('year_of_joining',$row1->year_of_joining);
                        $this->db->order_by('program asc');
                        $sql2=$this->db->get();
                    }

                    if($sql2->num_rows() > 0)
                    {
                        $civil=$mech=$chem=$eee=$ece=$bme=$cse=$it=$icse=$ey=$mf=$evst=$ped=$ae=$cs=$vlsi=$med=$pcse=$pit=$mba=$std_count=0;
                        foreach ($sql2->result() as $row2)
                        {
                            $this->db->select('*');
                            $this->db->from('student_course_registration');
                            $this->db->join('student','student.register_no=student_course_registration.register_no');
                            $this->db->where('subject_code',$row2->subject_code);
                            $this->db->where('year_of_joining',$row1->year_of_joining);
                            $this->db->where('registration_date',$row2->registration_date);
                            $this->db->where('student.program',$row2->program);
                            $sql3=$this->db->get();
                            if($sql3->num_rows() ==0)
                            {
                                $this->db->select('*');
                                $this->db->from('student_course_registration_r2021');
                                $this->db->join('student','student.register_no=student_course_registration_r2021.register_no');
                                $this->db->where('subject_code',$row2->subject_code);
                                $this->db->where('year_of_joining',$row1->year_of_joining);
                                $this->db->where('registration_date',$row2->registration_date);
                                $this->db->where('student.program',$row2->program);
                                $sql3=$this->db->get();
                            }

                            //   $this->db->select("program_name,dept,degree");
                           // $this->db->where('program_id',$row2->program);
                            //$queryp=$this->db->get('program');
                           // $rowp = $queryp->row();

                           // if ($rowp->degree == 'M.E.' ||$rowp->degree == 'M.Tech.'  ||$rowp->degree == 'M.B.A.') { $program_degree = $rowp->degree.' '.$rowp->program_name; }
                           // else {  $program_degree = $rowp->degree.' '.$rowp->dept;  }
                            // echo $row2->program.'-'.$std_count.'<br>';

                            $std_count = $std_count+$sql3->num_rows();
                            $std_tot_count = $std_tot_count + $sql3->num_rows();

                            if($row2->program == 1001)$civil=$sql3->num_rows();
                            if($row2->program == 1002)$mech=$sql3->num_rows();
                            if($row2->program == 1003)$chem=$sql3->num_rows();
                            if($row2->program == 3001)$eee=$sql3->num_rows();
                            if($row2->program == 3002)$ece=$sql3->num_rows();
                            if($row2->program == 3003)$bme=$sql3->num_rows();
                            if($row2->program == 5001)$cse=$sql3->num_rows();
                            if($row2->program == 5002)$it=$sql3->num_rows();
                            if($row2->program == 7001)$icse=$sql3->num_rows();
                            if($row2->program == 2001)$ey=$sql3->num_rows();
                            if($row2->program == 2002)$mf=$sql3->num_rows();
                            if($row2->program == 2003)$evst=$sql3->num_rows();
                            if($row2->program == 4001)$ped=$sql3->num_rows();
                            if($row2->program == 4002)$ae=$sql3->num_rows();
                            if($row2->program == 4003)$cs=$sql3->num_rows();
                            if($row2->program == 4004)$vlsi=$sql3->num_rows();
                            if($row2->program == 4005)$med=$sql3->num_rows();
                            if($row2->program == 6001)$pcse=$sql3->num_rows();
                            if($row2->program == 6002)$pit=$sql3->num_rows();
                            if($row2->program == 8001)$mba=$sql3->num_rows();
                        }

                        $table.='<td  class="text-center">'.$civil.'</td>
                            <td  class="text-center">'.$mech.'</td>
                            <td  class="text-center">'.$chem.'</td>
                            <td  class="text-center">'.$eee.'</td>
                            <td  class="text-center">'.$ece.'</td>
                            <td  class="text-center">'.$bme.'</td>
                            <td  class="text-center">'.$cse.'</td>
                            <td  class="text-center">'.$it.'</td>
                            <td  class="text-center">'.$icse.'</td>
                            <td  class="text-center">'.$ey.'</td>
                            <td  class="text-center">'.$mf.'</td>
                            <td  class="text-center">'.$evst.'</td>
                            <td  class="text-center">'.$ped.'</td>
                            <td  class="text-center">'.$ae.'</td>
                            <td  class="text-center">'.$cs.'</td>
                            <td  class="text-center">'.$vlsi.'</td>
                            <td  class="text-center">'.$med.'</td>
                            <td  class="text-center">'.$pcse.'</td>
                            <td  class="text-center">'.$pit.'</td>
                            <td  class="text-center">'.$mba.'</td>
                            <td  class="text-center">'.$std_count.'</td>';
                    }
                    $table.='</tr>';
                }
            }
            //  print_r($this->db->last_query());


            $progress =round(($sno/$stdno) * 100);
            $this->db->set(array('progress'=>$progress,'msg'=>'Data Processing...'));
            $this->db->update('progress_second');
            sleep(0);
            session_write_close();
        }
        $table.='<tr><td colspan="26">Total number of students </td>
                <td>'.$std_tot_count.'</td></tr>';

        $table.='<tr><td colspan="27" style="height:50px;"></td></tr>
                <tr><td colspan="2" bgcolor="#C0C0C0" style="font-weight:bold;">*Department Code</td><td colspan="3" bgcolor="#C0C0C0" style="font-weight:bold;">Department</td></tr>
                <tr><td colspan="2" class="text-center">1001</td><td colspan="3" class="text-left">B.E. Civil Engineering</td></tr>
                <tr><td colspan="2" class="text-center">1002</td><td colspan="3" class="text-left">B.E. Mechanical Engineering</td></tr>
                <tr><td colspan="2" class="text-center">1003</td><td colspan="3" class="text-left">B.Tech. Chemical Engineering</td></tr>
                <tr><td colspan="2" class="text-center">3001</td><td colspan="3" class="text-left">B.E. Electrical and Electronics Engineering</td></tr>
                <tr><td colspan="2" class="text-center">3002</td><td colspan="3" class="text-left">B.E. Electronics and Communication Engineering</td></tr>
                <tr><td colspan="2" class="text-center">3003</td><td colspan="3" class="text-left">B.E. Biomedical Engineering</td></tr>
                <tr><td colspan="2" class="text-center">5001</td><td colspan="3" class="text-left">B.E. Computer Science and Engineering</td></tr>
                <tr><td colspan="2" class="text-center">5002</td><td colspan="3" class="text-left">B.Tech. Information Technology</td></tr>
                <tr><td colspan="2" class="text-center">7001</td><td colspan="3" class="text-left">M.E.CSE (5 Years Integrated)</td></tr>
                <tr><td colspan="2" class="text-center">2001</td><td colspan="3" class="text-left">M.E. Energy Engineering</td></tr>
                <tr><td colspan="2" class="text-center">2002</td><td colspan="3" class="text-left">M.E. Manufacturing Engineering</td></tr>
                <tr><td colspan="2" class="text-center">2003</td><td colspan="3" class="text-left">M.Tech. Environmental Science and Technology</td></tr>
                <tr><td colspan="2" class="text-center">4001</td><td colspan="3" class="text-left">M.E. Power Electronics and Drives</td></tr>
                <tr><td colspan="2" class="text-center">4002</td><td colspan="3" class="text-left">M.E. Applied Electronics</td></tr>
                <tr><td colspan="2" class="text-center">4003</td><td colspan="3" class="text-left">M.E. Communication Systems</td></tr>
                <tr><td colspan="2" class="text-center">4004</td><td colspan="3" class="text-left">M.E. VLSI Design</td></tr>
                <tr><td colspan="2" class="text-center">4005</td><td colspan="3" class="text-left">M.E. Medical Electronics</td></tr>
                <tr><td colspan="2" class="text-center">6001</td><td colspan="3" class="text-left">M.E. Computer Science and Engineering</td></tr>
                <tr><td colspan="2" class="text-center">6002</td><td colspan="3" class="text-left">M.Tech. Information Technology</td></tr>
                <tr><td colspan="2" class="text-center">8001</td><td colspan="3" class="text-left">M.B.A. Master of Business Administration</td></tr>';
    }

       $this->db->set(array('progress'=>100,'msg'=>'Process Completed!'));
       $this->db->update('progress_second');

       $table.='<tfoot><br><br>
       <tr>
       <button type="button" class="btn btn-success btn-block col-md-12"  id="exportreport">Export To Excel</button>
       </tr>
        </tfoot>';

       if($sno > 1) $flag=1;
       else $flag=0;

       $table .= '</tbody></table>';
       return array('result'=>true,'table'=>$table,'flag'=>$flag);
   } */

//Hema code startdate
public function activity_exists($unique_id) {
    return $this->db->where('unique_id', $unique_id)
                    ->count_all_results('activity') > 0;
}

public function get_activity_document($unique_id) {
    return $this->db->select('document')
                    ->where('unique_id', $unique_id)
                    ->get('activity')
                    ->row()->document ?? null;
}
public function get_department_code($staff_id) {
    $department_mapping = [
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

    $this->db->select('dept');
    $this->db->from('staff');
    $this->db->where('staffid', $staff_id);
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        $department = $query->row()->dept;
        return $department_mapping[$department] ?? null;
    }
    return null;
}


 public function get_latest_increment($department_code, $year, $activity_name) {
    
    $this->db->select('COUNT(*) as entry_count', false);
    $this->db->from('activity');
    $this->db->where('unique_id LIKE', "{$department_code}/{$year}/{$activity_name}/%");
    $query = $this->db->get();

    if ($query->num_rows() > 0 && $query->row()->entry_count == 0) {
        return 0; 
    }

    $this->db->select('MAX(CAST(SUBSTRING_INDEX(unique_id, "/", -1) AS UNSIGNED)) as max_increment', false);
    $this->db->from('activity');
    $this->db->where('unique_id LIKE', "{$department_code}/{$year}/{$activity_name}/%");
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        $result = $query->row();
        return is_numeric($result->max_increment) ? (int) $result->max_increment : 0;
    }
    return 0;
}

public function get_article_details_with_authors($article_id) {
    $this->db->select('a.article_id, b.pname, a.title, a.journal, a.volumeno, a.issn_print, a.issn_online, 
                       a.impact_factor, a.doi, a.pageno_from, a.pageno_to, a.quartiles, a.indexed');
    $this->db->from('research_publications_articles a');
    $this->db->join('research_publications_authors b', 'a.article_id = b.article_id', 'left');
    $this->db->where('a.article_id', $article_id); 

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->result_array(); 
    }
    return [];
}

public function get_funded_project_details($project_id) {
    return $this->db->get_where('funded_projects', ['project_id' => $project_id])->row_array();
}

public function get_claim_details_data($claim_id) {
    return $this->db->get_where('consultancy_form_details', ['claim_id' => $claim_id])->row_array();
}


public function get_full_activity_name($activity_abbr) {
    $this->db->select('activity_name');
    $this->db->from('activities');
    $this->db->where('activity_abbr', $activity_abbr);
    $query = $this->db->get();
    
    if ($query->num_rows() > 0) {
        return $query->row()->activity_name;
    } else {
        return null;
    }
}

public function save_activity($data) {
    return $this->db->insert('activity', $data);
}






   public function get_activities()
{
    $this->db->select('id,activity_abbr, activity_name,helptext'); 
    $this->db->from('activities');
    $query = $this->db->get();
    return $query->result_array();
}

 
public function fetch_staff_activities($staff_id, $month_year, $activity_name = "") {
    if (!preg_match('/^\d{4}-\d{2}$/', $month_year)) {
        return [];
    }

    $this->db->select("activity.id, activity.unique_id, 
        CONCAT(activities.id, '. ', activities.activity_name) AS activity_name, 
        activity.details, activity.document");
    $this->db->from('activity'); 
    $this->db->join('activities', 'activity.activity_name = activities.activity_name', 'left');
    $this->db->where('activity.staffid', $staff_id);
    
    
    $this->db->where("DATE_FORMAT(date, '%Y-%m') =", $month_year);

    if (!empty($activity_name)) {
        $this->db->where('activity.activity_name', $activity_name);
    }

    $query = $this->db->get();
    
    return $query->result();
}
/*public function fetch_staff_activities($staff_id, $month_year, $activity_name = "") {
    if (!preg_match('/^\d{4}-\d{2}$/', $month_year)) {
        return [];
    }

    $this->db->select("activity.id, activity.unique_id, 
        CONCAT(activities.id, '. ', activities.activity_name) AS activity_name, 
        activity.details, activity.document, activity.date,
        'activity_table' as source_table");
    $this->db->from('activity'); 
    $this->db->join('activities', 'activity.activity_name = activities.activity_name', 'left');
    
    // Corrected JOIN syntax
    $this->db->join('research_publications_authors rpa', 
                   'activity.articleid = rpa.article_id', 
                   'left');
    
    $this->db->group_start(); // Start grouping for OR conditions
    $this->db->where('activity.staffid', $staff_id);
    $this->db->or_where('rpa.employee_code', $staff_id);
    $this->db->group_end(); // End grouping
    
    $this->db->where("DATE_FORMAT(activity.date, '%Y-%m') =", $month_year);

    if (!empty($activity_name)) {
        $this->db->where('activity.activity_name', $activity_name);
    }

    $this->db->group_by('activity.articleid'); // Group to avoid duplicates

    $query = $this->db->get();
    
    return $query->result();
}*/






public function fetch_all_activities() {
    $this->db->distinct();
    $this->db->select('activity_name');
    $this->db->from('activities'); 
    $query = $this->db->get();

    return $query->result();
}


public function get_activity_by_name($existing_unique_id) {
    return $this->db->where('unique_id', $existing_unique_id)->get('activity')->row_array();
}

public function update_activity($unique_id, $data) {
    $this->db->where('unique_id', $unique_id);
    return $this->db->update('activity', $data);
}

  public function get_filtered_activities($month_year, $activity_name, $staff_id) 
{
    if (!preg_match('/^\d{4}-\d{2}$/', $month_year)) {
        return [];
    }

    if (empty($staff_id)) {
        return [];
    }

    $this->db->select('
        activities.id AS activities_id, 
        activities.activity_name AS activities_activity_name, 
        activity.activity_name AS activity_activity_name, 
        activity.unique_id, 
        activity.details, 
        staff.staffid,
        staff.staffname, 
        staff.dept AS department
    ');
    $this->db->from('activity');
    $this->db->join('staff', 'staff.staffid = activity.staffid', 'left');
    $this->db->join('activities', 'activities.activity_name = activity.activity_name', 'left'); 
    $this->db->where('activity.staffid', $staff_id);
    $this->db->where("DATE_FORMAT(activity.date, '%Y-%m') =", $month_year);

    if (!empty($activity_name) && $activity_name !== 'N/A') {
        $this->db->where('activity.activity_name', $activity_name);
    }

    $query = $this->db->get();

   
  
    foreach ($query->result() as $row) {
        if (!isset($row->activity_activity_name)) {
            error_log("Error: Missing activity_name in result!");
        }
    }

    return $query->result();
}





public function get_staff_activity_report($department, $month, $year)
{
    $this->db->distinct();
    $this->db->select('acts.id, a.activity_name'); 
    $this->db->from('activity a');
    $this->db->join('staff s', 's.staffid = a.staffid', 'inner');
    $this->db->join('activities acts', 'acts.activity_name = a.activity_name', 'inner'); 
    $this->db->where('MONTH(a.date)', $month);
    $this->db->where('YEAR(a.date)', $year);
	$this->db->where('a.activity_name !=', 'removed');

	

    if ($department !== 'all') {
        $this->db->where('s.dept', $department);
    }

    $this->db->order_by('acts.id', 'ASC'); 

    $query = $this->db->get();
    return $query->result_array();
}


public function get_all_activities($department = null) {
    $this->db->select("
        acts.id,
        a.activity_name,
        a.details,
        a.document,
        a.unique_id,
        s.staffname,
        s.dept AS department,
        DATE_FORMAT(a.date, '%M') AS month,
        DATE_FORMAT(a.date, '%Y') AS year,
        a.articleid,
        r.filename AS article_document,
        r.title,
        r.volumeno,
        r.issn_print,
        r.issn_online,
        r.impact_factor,
        r.doi,
        r.pageno_from,
        r.pageno_to
    ");
    $this->db->from('activity a');
    $this->db->join('activities acts', 'acts.activity_name = a.activity_name', 'inner'); 
    $this->db->join('staff s', 's.staffid = a.staffid', 'inner');
    $this->db->join('research_publications_articles r', 'r.article_id = a.articleid', 'left'); 
	$this->db->where('a.activity_name !=', 'removed');


    if ($department && $department !== 'all') {
        $this->db->where('s.dept', $department);
    }

    $this->db->order_by('acts.id', 'ASC'); 
    $query = $this->db->get();
    $activities = $query->result_array();

    foreach ($activities as &$activity) {
        $activity['document'] = !empty($activity['document']) ? base_url('uploads/activity_files/' . $activity['document']) : null;
        $activity['article_document'] = !empty($activity['article_document']) ? base_url('Research/' . $activity['article_document']) : null;

        if (!empty($activity['articleid'])) {
            $this->db->select('title, volumeno, issn_print, issn_online, impact_factor, doi, pageno_from, pageno_to, filename');
            $this->db->from('research_publications_articles');
            $this->db->where('article_id', $activity['articleid']);
            $article_query = $this->db->get();
            $activity['article_details'] = $article_query->row_array();
        } else {
            $activity['article_details'] = null;
        }

        $activity['activity_name'] = $activity['id'] . ' . ' . $activity['activity_name'];
    }

    return $activities;
}




public function get_monthwise_activities($month, $year, $department = 'all')
{
    $this->db->select('
        acts.id,
        a.activity_name,
        a.details,
        a.document,
        a.unique_id,
        a.articleid,
        s.staffname,
        s.dept AS department
    ');
    $this->db->from('activity a');
    $this->db->join('activities acts', 'acts.activity_name = a.activity_name', 'inner'); 
    $this->db->join('staff s', 's.staffid = a.staffid', 'inner');
    $this->db->where('MONTH(a.date)', $month);
    $this->db->where('YEAR(a.date)', $year);
	$this->db->where('a.activity_name !=', 'removed');


    if ($department !== 'all') {
        $this->db->where('s.dept', $department);
    }

    $this->db->order_by('acts.id', 'ASC'); 
    $query = $this->db->get();
    $activities = $query->result_array();

    foreach ($activities as &$activity) {
        if (!empty($activity['document'])) {
            $activity['document'] = base_url('uploads/activity_files/' . $activity['document']);
        }

        if (!empty($activity['articleid'])) {
            $this->db->select('title, volumeno, issn_print, issn_online, impact_factor, doi, pageno_from, pageno_to, filename');
            $this->db->from('research_publications_articles');
            $this->db->where('article_id', $activity['articleid']);
            $articleQuery = $this->db->get();
            $articleDetails = $articleQuery->row_array();

            if (!empty($articleDetails)) {
                $activity['article_details'] = $articleDetails;

                if (!empty($articleDetails['filename'])) {
                    $activity['document'] = base_url('Research/' . $articleDetails['filename']);
                }
            } else {
                $activity['article_details'] = null;
            }
        } else {
            $activity['article_details'] = null;
        }

       
        $activity['activity_name'] = $activity['id'] . '.   ' . $activity['activity_name'];
    }

    return $activities;
}




public function get_activity_details($activity_id, $department, $month, $year) {
    $this->db->select('acts.id, a.activity_name, a.details, a.document, a.articleid, a.unique_id, s.staffname, s.dept, a.date'); 
    $this->db->from('activity a');
    $this->db->join('activities acts', 'acts.activity_name = a.activity_name', 'inner'); 
    $this->db->join('staff s', 's.staffid = a.staffid', 'inner');  
    $this->db->where('acts.id', $activity_id); 

  $this->db->where('a.activity_name !=', 'removed');

    if (!empty($department) && $department !== 'all') {
        $this->db->where('s.dept', $department);
    }

    
    if (!empty($month) && !empty($year)) {
        $this->db->where('DATE_FORMAT(a.date, "%Y-%m") =', "$year-$month"); 
    }

    $query = $this->db->get();
    $activities = $query->result_array();

    foreach ($activities as &$activity) {
        if (!empty($activity['articleid'])) {
            $this->db->select('title, volumeno, issn_print, issn_online, impact_factor, doi, pageno_from, pageno_to, filename');
            $this->db->from('research_publications_articles');
            $this->db->where('article_id', $activity['articleid']);
            $articleQuery = $this->db->get();
            $articleDetails = $articleQuery->row_array();

            if (!empty($articleDetails)) {
                $activity['article_details'] = $articleDetails;
                
                if (!empty($articleDetails['filename'])) {
                    $activity['document'] = base_url('Research/' . $articleDetails['filename']);
                } else {
                    $activity['document'] = ''; 
                }
            } else {
                $activity['article_details'] = null;
            }
        } else {
            $activity['document'] = base_url('uploads/activity_files/' . $activity['document']);
            $activity['article_details'] = null;
        }
    }

    return !empty($activities) ? $activities : false;
}



   public function get_activity_report($month, $year) {
    try {
        $departmentsList = [
            'CIV', 'MEC', 'CHE', 'EEE', 'ECE', 'BME',
            'CSE', 'INF', 'ENG', 'PHY', 'CHY', 'MBA', 'MAT', 'RCC', 'COE'
        ];

        $departmentMapping = [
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

        $this->db->select("act.id as activity_id, act.activity_name, s.dept, COUNT(a.staffid) as department_count, rp.article_type, rp.journal_type");
        $this->db->from('activity a');
        $this->db->join('activities act', 'a.activity_name = act.activity_name', 'left'); 
        $this->db->join('staff s', 'a.staffid = s.staffid', 'left');
        $this->db->join('research_publications_articles rp', 'a.activity_name = rp.article_id', 'left');
        $this->db->where('YEAR(a.date)', (int)$year);
        $this->db->where('MONTH(a.date)', (int)$month);
        $this->db->where('a.activity_name !=', 'Removed'); 
        $this->db->group_by(['act.id', 'act.activity_name', 's.dept', 'rp.article_type', 'rp.journal_type']);
        $this->db->order_by('act.activity_name', 'ASC'); 

        $query = $this->db->get();

        if (!$query) {
            throw new Exception($this->db->error()['message']);
        }

        $data = $query->result_array();
        $result = [];
        $totals = array_fill_keys($departmentsList, 0);

        foreach ($data as $row) {
            $activityId = $row['activity_id']; 
            $activityName = $row['activity_name']; 
            $department = $row['dept'];
            $count = $row['department_count'];

            if (isset($departmentMapping[$department])) {
                $department = $departmentMapping[$department];
            }

            $activityKey = "{$activityId}. {$activityName}"; 

            if (!isset($result[$activityKey])) {
                $result[$activityKey] = array_fill_keys($departmentsList, 0);
            }

            $result[$activityKey][$department] = $count;
            $totals[$department] += $count;
        }

        $totals['All Departments'] = array_sum($totals);

        uksort($result, 'strnatcmp'); 

        return [
            'success' => true,
            'data' => $result,
            'departments' => $departmentsList,
            'totals' => $totals,
        ];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

public function get_activity_details_with_articles_by_name($activityName, $department, $month, $year) {
    $departmentMapping = [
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

    $this->db->select('acts.id, acts.activity_name, CONCAT(acts.id, ". ", acts.activity_name) AS activity_full_name, 
        a.details, a.document, a.articleid, s.staffname, s.dept AS department, a.unique_id');
    $this->db->from('activity a');
    $this->db->join('activities acts', 'acts.activity_name = a.activity_name', 'inner'); 
    $this->db->join('staff s', 's.staffid = a.staffid', 'inner');
    $this->db->where('a.activity_name !=', 'removed');
    $this->db->order_by('CAST(acts.id AS UNSIGNED)', 'ASC');
    $this->db->order_by('a.unique_id', 'ASC');

    if (!empty($department) && $department !== 'total') {
        $mappedDepartment = array_search($department, $departmentMapping) ?: $department;
        $this->db->where('s.dept', $mappedDepartment);
    }

    if (!empty($activityName) && $activityName !== 'total') {
        $this->db->where('a.activity_name', $activityName);
    }

    if (!empty($month) && !empty($year)) {
        $this->db->where('YEAR(a.date)', (int)$year);
        $this->db->where('MONTH(a.date)', (int)$month);
    }

    $query = $this->db->get();
    $activities = $query->result_array();

    foreach ($activities as &$activity) {
        if (!empty($activity['articleid'])) {
            $this->db->select('title, volumeno, issn_print, issn_online, impact_factor, doi, pageno_from, pageno_to, filename');
            $this->db->from('research_publications_articles');
            $this->db->where('article_id', $activity['articleid']);
            $articleQuery = $this->db->get();
            $articleDetails = $articleQuery->row_array() ?? null;

            if ($articleDetails) {
                $articleFilePath = FCPATH . 'Research/' . $articleDetails['filename'];
                if (!file_exists($articleFilePath)) {
                    $articleDetails['filename'] = 'default.pdf';
                }
            }

            $activity['article_details'] = $articleDetails;
        } else {
            $activity['article_details'] = null;
        }
    }

    return $activities;
}

public function get_consolidated_activity_report($fromMonth, $fromYear, $toMonth, $toYear)
{
    try {
        $departmentsList = [
            'CIV', 'MEC', 'CHE', 'EEE', 'ECE', 'BME',
            'CSE', 'INF', 'ENG', 'PHY', 'CHY', 'MBA', 'MAT', 'RCC', 'COE'
        ];

        $departmentMapping = [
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

       $this->db->select("act.id as activity_id, act.activity_name, s.dept, COUNT(a.staffid) as department_count");
       $this->db->from('activity a');
       $this->db->join('activities act', 'a.activity_name = act.activity_name', 'left');
       $this->db->join('staff s', 'a.staffid = s.staffid', 'left');
       $this->db->where("DATE_FORMAT(a.date, '%Y-%m') BETWEEN '{$fromYear}-{$fromMonth}' AND '{$toYear}-{$toMonth}'");
       $this->db->where('a.activity_name IS NOT NULL AND a.activity_name !=', 'removed');
       $this->db->where('a.details IS NOT NULL AND a.details !=', '');
       $this->db->group_by(['act.id', 'act.activity_name', 's.dept']);
       $this->db->order_by('act.activity_name', 'ASC');


        $query = $this->db->get();

        if (!$query) {
            throw new Exception($this->db->error()['message']);
        }

        $data = $query->result_array();
        $result = [];
        $totals = array_fill_keys($departmentsList, 0);

        foreach ($data as $row) {
            $activityId = $row['activity_id'];
            $activityName = $row['activity_name'];
            $department = $row['dept'];
            $count = $row['department_count'];

            if (isset($departmentMapping[$department])) {
                $department = $departmentMapping[$department];
            }

            $activityKey = "{$activityId}. {$activityName}";

            if (!isset($result[$activityKey])) {
                $result[$activityKey] = array_fill_keys($departmentsList, 0);
            }

            $result[$activityKey][$department] = $count;
            $totals[$department] += $count;
        }

        $totals['All Departments'] = array_sum($totals);

        uksort($result, 'strnatcmp');

        return [
            'success' => true,
            'data' => $result,
            'departments' => $departmentsList,
            'totals' => $totals,
        ];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}
public function fetch_activity_details($activity, $dept, $fromMonth, $fromYear, $toMonth, $toYear, $type = '') {
    $departmentMapping = [
        'CIV' => 'Civil Engineering', 'MEC' => 'Mechanical Engineering',
        'CHE' => 'Chemical Engineering', 'EEE' => 'Electrical and Electronics Engineering',
        'ECE' => 'Electronics and Communication Engineering', 'BME' => 'Biomedical Engineering',
        'CSE' => 'Computer Science and Engineering', 'INF' => 'Information Technology',
        'ENG' => 'English', 'PHY' => 'Physics', 'CHY' => 'Chemistry', 'MAT' => 'Mathematics',
        'MBA' => 'Master of Business Administration', 'RCC' => 'SSN Research Centre', 'COE' => 'COE'
    ];
    
    $deptFullName = $departmentMapping[$dept] ?? $dept;
    $activity_name = preg_replace('/^\d+\.\s*/', '', $activity);

    $this->db->select("a.unique_id, a.staffid, s.staffname AS staff_name, CONCAT(act.id, '.', a.activity_name) AS activity_name, 
        s.dept AS department, 
        CONCAT(a.unique_id, ' ', a.details) AS formatted_details, 
        DATE_FORMAT(a.date, '%M-%Y') AS date, a.document, a.articleid");
    $this->db->from('activity a');
    $this->db->join('staff s', 'a.staffid = s.staffid', 'left');
    $this->db->join('activities act', 'a.activity_name = act.activity_name', 'left');

    if ($type === "department_total") {
       if (!empty($dept)) {
    $this->db->where("s.dept", $deptFullName); 
}

    } else {
        if ($activity !== 'all' && !empty($activity_name)) {
            $this->db->where('act.activity_name', $activity_name);  
        }
    } 

    if (!empty($dept)) {
        $this->db->group_start();
        $this->db->where("s.dept", $deptFullName);
        $this->db->or_where("s.dept", $dept);
        $this->db->group_end();
    }
	$this->db->where('a.activity_name !=', 'removed');

$this->db->order_by('act.id', 'ASC');
$this->db->order_by('a.unique_id', 'ASC'); // ✅ Added for unique_id ordering
//$this->db->order_by('a.date', 'DESC');


    $this->db->where("DATE_FORMAT(a.date, '%Y-%m') >=", "{$fromYear}-{$fromMonth}");
    $this->db->where("DATE_FORMAT(a.date, '%Y-%m') <=", "{$toYear}-{$toMonth}");
    $this->db->order_by('a.date', 'DESC');
    $query = $this->db->get();
    $result = $query->result_array();

    foreach ($result as &$activity) {
        if (!empty($activity['articleid'])) {
            $this->db->select('title, volumeno, issn_print, issn_online, impact_factor, doi, pageno_from, pageno_to, article_id, filename');
            $this->db->from('research_publications_articles');
            $this->db->where('article_id', $activity['articleid']);
            $articleQuery = $this->db->get();
            
            if ($articleQuery->num_rows() > 0) {
                $activity['article_details'] = $articleQuery->row_array();
            }
        }
    }

    foreach ($result as &$activity) {
        $documentLinks = '';
        if (!empty($activity['document'])) {
            $documentPath = base_url('uploads/activity_files/') . $activity['document'];
            $documentLinks .= '<a href="' . $documentPath . '" target="_blank">'
                . '<img src="' . base_url('images/pdf.png') . '" alt="PDF" style="width: 40px; height: 40px;"></a> ';
        }

        if (!empty($activity['article_details']['filename'])) {
            $articlePath = base_url('Research/') . $activity['article_details']['filename'];
            $documentLinks .= '<a href="' . $articlePath . '" target="_blank">'
                . '<img src="' . base_url('images/pdf.png') . '" alt="PDF" style="width: 40px; height: 40px;"></a>';
        }
        $activity['document_links'] = $documentLinks;
    }

    if (!empty($result)) {
        return ['success' => true, 'data' => $result];
    } else {
        return ['success' => false, 'message' => 'No records found for the selected criteria.'];
    }
}

public function get_activity_details_excel($activity, $from, $to)
{
    $cleanActivityName = preg_replace('/^\d+\.\s*/', '', $activity);

    
    $this->db->select("a.staffid, a.articleid, a.date, a.document, a.unique_id");
    $this->db->from("activity a");
    $this->db->where("a.activity_name", $cleanActivityName);
    $this->db->where("DATE_FORMAT(a.date, '%Y-%m') >=", $from);
    $this->db->where("DATE_FORMAT(a.date, '%Y-%m') <=", $to);
    $this->db->where("a.activity_name !=", "removed");

    $activityResults = $this->db->get()->result_array();
    if (empty($activityResults)) return [];

    $finalData = [];

    foreach ($activityResults as $activity) {
        $articleId = $activity['articleid'];
        $staffid   = $activity['staffid'];

        
        $this->db->select("title, journal_type, issn_print, issn_online, month, year, volumeno, issueno, pageno_from, pageno_to, indexed, impact_factor, article_id, publishing_type, doi, quartiles");
        $this->db->from("research_publications_articles");
        $this->db->where("article_id", $articleId);
        $articleMeta = $this->db->get()->row_array();
        if (!$articleMeta) continue;

        
        $indexList = explode(',', strtolower($articleMeta['indexed']));
        $thomson = in_array('thomson reuters', $indexList) ? 'Yes' : '';
        $scopus  = in_array('scopus', $indexList) ? 'Yes' : '';
        $clarivate = in_array('clarivate', $indexList) ? 'Yes' : '';

        $ugc = (!empty($articleMeta['indexed']) || in_array('ugc', $indexList)) ? 'Yes' : '';

      
        $this->db->select("pname, type, author_order, institution, employee_code, designation, department, emailid,college");
        $this->db->from("research_publications_authors");
        $this->db->where("article_id", $articleId);
        $authors = $this->db->get()->result_array();

       
        $ssnAuthors = [1 => [], 2 => [], 3 => []];
        $externalCoauthors = [];

        foreach ($authors as $author) {
            $order = (int) filter_var($author['author_order'], FILTER_SANITIZE_NUMBER_INT);
            $institution = strtolower(trim($author['institution']));

           if ($institution === 'ssn') {
    if (count($ssnAuthors[1]) === 0) {
        $ssnAuthors[1] = [
            'pname'       => $author['pname'],
            'empcode'     => $author['employee_code'],
            'designation' => $author['designation'],
            'department'  => $author['department'],
            'emailid'     => $author['emailid']
        ];
    } elseif (count($ssnAuthors[2]) === 0) {
        $ssnAuthors[2] = [
            'pname'       => $author['pname'],
            'empcode'     => $author['employee_code'],
            'designation' => $author['designation'],
            'department'  => $author['department'],
            'emailid'     => $author['emailid']
        ];
    } elseif (count($ssnAuthors[3]) === 0) {
        $ssnAuthors[3] = [
            'pname'       => $author['pname'],
            'empcode'     => $author['employee_code'],
            'designation' => $author['designation'],
            'department'  => $author['department'],
            'emailid'     => $author['emailid']
        ];
    }
}
 else {
                $externalCoauthors[] = [
    'pname'  => $author['pname'],
    'college'=> $author['college'] 
];

            }
        }

        
        
        $finalData[] = [
    'author1' => $ssnAuthors[1],
    'author2' => $ssnAuthors[2],
    'author3' => $ssnAuthors[3],

    'coauthors_other' => implode(", ", array_column($externalCoauthors, 'pname')),

    'coauthors_inst' => implode(", ", array_unique(array_column($externalCoauthors, 'college'))), 

    'emailid'         => $ssnAuthors[1]['emailid'] ?? '',
    'paper_title'     => $articleMeta['title'],
    'journal_name'    => $articleMeta['journal_type'] ?? '',
    'issn'            => implode(' / ', array_filter([$articleMeta['issn_print'] ?? '', $articleMeta['issn_online'] ?? ''])),
    'month'           => $articleMeta['month'],
    'year'            => $articleMeta['year'],
    'volume'          => $articleMeta['volumeno'],
    'issue'           => $articleMeta['issueno'],
    'page_from'       => $articleMeta['pageno_from'],
    'page_to'         => $articleMeta['pageno_to'],
    'thomson_reuters' => $thomson,
    'scopus'          => $scopus,
    'impact_factor'   => $articleMeta['impact_factor'],
    'clarivate'       => $clarivate,
    'articleid'       => $articleMeta['article_id'],
    'activity_id'     => $activity['unique_id'],
    'national'        => stripos($articleMeta['journal_type'], 'national') !== false ? 'Yes' : '',
    'international'   => stripos($articleMeta['journal_type'], 'international') !== false ? 'Yes' : '',
    'paid'            => strtolower($articleMeta['publishing_type']) === 'paid' ? 'Yes' : '',
    'unpaid'          => strtolower($articleMeta['publishing_type']) === 'unpaid' ? 'Yes' : '',
    'doi'             => $articleMeta['doi'],
    'quartile'        => $articleMeta['quartiles'],
    'ugc_care'        => $ugc
];
    }

    return $finalData;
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
    
    $this->db->select('s.register_no, s.name, s.digital_id, s.emailid, TRIM(UPPER(m.grade)) as grade, TRIM(UPPER(m.result)) as result, mp.exam_registration_date as cycle');

    $this->db->from('student_course_registration scr');
    $this->db->join('mapping mp', 'scr.registration_id = mp.registration_id', 'inner');
    $this->db->join('marks m', 'mp.dummyno = m.dummyno', 'inner');
    $this->db->join('student s', 'scr.register_no = s.register_no', 'inner');
    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('mp.exam_registration_date', $max_date);
    $this->db->where('TRIM(LOWER(s.status))', 'active');
    $this->db->where_in('TRIM(UPPER(m.grade))', ['RA', 'AB','SA','W']);
    $this->db->where_in('TRIM(UPPER(m.result))', ['FAIL', 'AB','SA','W']);

    $query = $this->db->get();
	//echo $this->db->last_query();
	
    if (!$query) {
        log_message('error', 'Query Failed: ' . $this->db->last_query());
        return [];
		
    }

    return $query->result_array();
}
public function get_subject_name($subject_code)
{
    $this->db->select('subject_name');
    $this->db->from('subject'); 
    $this->db->where('subject_code', $subject_code);
    
    $query = $this->db->get();
    return $query->row_array(); 
}
 public function get_activities_name() {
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
    $this->db->where('LOWER(activity_name)', strtolower($activity_name));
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


    
  public function get_activity($faculty_id, $month_year, $department) {
    $this->db->select('activity.unique_id, activity.activity_name, activity.details, activity.document, staff.staffid');
    $this->db->from('activity');
    $this->db->join('staff', 'activity.staffid = staff.staffid');

    if (!empty($faculty_id)) {
        $this->db->where('activity.staffid', $faculty_id);
    }

    $this->db->where("DATE_FORMAT(activity.date, '%Y-%m') =", $month_year);
    $this->db->where('staff.dept', $department);

    $query = $this->db->get();
    return $query->result_array(); 
}

    
	
    public function search_faculty($searchTerm) {
        $this->db->select('staffid, staffname');
        $this->db->like('staffname', $searchTerm);
        $this->db->or_like('staffid', $searchTerm);
        $query = $this->db->get('staff');

        return $query->result_array();
    }

    
    public function get_distinct_departments() {
        $this->db->distinct();
        $this->db->select('dept');
        $this->db->where('dept IS NOT NULL');
        $query = $this->db->get('staff');

        $departments = [];
        foreach ($query->result() as $row) {
            $departments[] = $row->dept;
        }

        return $departments;
    }
public function update_activity_as_removed_details($activity_id) {
    $data = [
        'activity_name' => 'Removed',
        'details' => 'Removed',
        'document' => null
    ];

    $this->db->where('unique_id', $activity_id);
    $result = $this->db->update('activity', $data);

    if (!$result) {
        log_message('error', 'DB update failed for activityid: ' . $activity_id);
    }

    return $result;
}




/*public function fetch_attendance_report($cycle, $reg_no, $category)
{
	$this->db->distinct();
    $this->db->select('digital_id, register_no, name, regulation, year_of_joining, section, program');
    $this->db->from('student');
    $this->db->where('register_no', $reg_no);
    $student = $this->db->get()->row_array();

    if (!$student) {
        return ['table' => '', 'msg' => 'Student not found'];
    }

    $reg_table = ($student['regulation'] >= 2021) ? 'student_course_registration_r2021' : 'student_course_registration';
    $this->db->distinct();
$this->db->select('subject_code, semester');
    $this->db->from($reg_table);
    $this->db->where('register_no', $reg_no);
	$this->db->where('registration_date', $cycle);
    $subjects = $this->db->get()->result_array();

    if (empty($subjects)) {
        return ['table' => '', 'msg' => 'No subjects found'];
    }

    $subject_codes = array_column($subjects, 'subject_code');
    $this->db->select('sublink.subcode, sublink.staffid, sublink.markid');
    $this->db->from('sublink');
    $this->db->join('subject', 'subject.subject_code = sublink.subcode');
    $this->db->where('sublink.regulation', $student['regulation']);
    $this->db->where('sublink.batch', $student['year_of_joining']);
    $this->db->where('sublink.program', $student['program']);
    $this->db->where('sublink.cycle', $cycle);
    if (!empty($student['section'])) {
    $this->db->where('sublink.section', $student['section']);
    }
    $this->db->where_in('sublink.subcode', $subject_codes);
    $this->db->group_by('sublink.subcode');
    $filtered = $this->db->get()->result_array();

    

    if (empty($filtered)) {
        return ['table' => '', 'msg' => 'No matching subjects found in this cycle'];
    }

    // ------------------ OVERALL -------------------
    if ($category == 'overall') {
      
       
$total_conducted = 0;
$total_attended = 0;


foreach ($filtered as $row) {
    $subcode = $row['subcode'];
    $staffid = $row['staffid'];

    $conducted = 0;
    $attended = 0;

    
    $this->db->distinct();
    $this->db->select('type');
    $this->db->from('subject');
    $this->db->where('subject_code', $subcode);
    $sub_type_data = $this->db->get()->row_array();
    $subject_type = isset($sub_type_data['type']) ? strtoupper($sub_type_data['type']) : '';

   
    $lab_types = ['LAB', 'PROJECT', 'TCPC'];
    if (in_array($subject_type, $lab_types)) {
       
        $this->db->select_sum('att');
        $this->db->from('attendance_lab');
        $this->db->where([
            'subject_code' => $subcode,
            'staffid' => $staffid,
            'cycle' => $cycle,
        ]);
        $att_data = $this->db->get()->row_array();
        $conducted = isset($att_data['att']) ? (int)$att_data['att'] : 0;

       
        $this->db->select_sum('attendance');
        $this->db->from('internal_marks_lab');
        $this->db->where([
            'register_no' => $reg_no,
            'subject_code' => $subcode,
            'staffid' => $staffid,
            'cycle' => $cycle,
        ]);
        $marks_data = $this->db->get()->row_array();
        $attended = isset($marks_data['attendance']) ? (int)$marks_data['attendance'] : 0;
    } else {
       
        $att_tables = ['attendance_general', 'attendance_eg', 'attendance_r2021'];
        foreach ($att_tables as $table_name) {
            $this->db->distinct();
            $this->db->select_sum('att');
            $this->db->from($table_name);
            $this->db->where([
                'subject_code' => $subcode,
                'staffid' => $staffid,
                'cycle' => $cycle,
                'markid' => $row['markid']
            ]);
            $att_data = $this->db->get()->row_array();
            if ($att_data && isset($att_data['att']) && $att_data['att'] > 0) {
                $conducted = (int)$att_data['att'];
                break;
            }
        }

       
        $marks_tables = ['internal_marks_general', 'internal_marks_eg', 'internal_marks_r2021'];
        foreach ($marks_tables as $m_table) {
            $this->db->distinct();
            $this->db->select_sum('attendance');
            $this->db->from($m_table);
            $this->db->where([
                'register_no' => $reg_no,
                'subject_code' => $subcode,
                'staffid' => $staffid,
                'cycle' => $cycle,
                'markid' => $row['markid']
            ]);
            $marks_data = $this->db->get()->row_array();
            if ($marks_data && isset($marks_data['attendance'])) {
                $attended = (int)$marks_data['attendance'];
                break;
            }
        }
    }

   
    $total_conducted += $conducted;
    $total_attended += $attended;
}


if ($total_conducted == 0) {
    $attendance_percentage = '0';
} else {
    $attendance_percentage = round(($total_attended / $total_conducted) * 100);
}


$table = '<table class="table table-bordered">
    <thead class="cthead">
        <tr>
            <th>Sl.No.</th>
            <th>Digital ID</th>
            <th>Register No</th>
            <th>Student Name</th>
            <th>Number of Classes Conducted</th>
            <th>Number of Classes Attended</th>
            <th>Percentage of Attendance</th>
        </tr>
    </thead>
    <tbody>';

$table .= '<tr>
    <td>1</td>
    <td>' . $student['digital_id'] . '</td>
    <td>' . $student['register_no'] . '</td>
    <td>' . $student['name'] . '</td>
    <td>' . $total_conducted . '</td>
    <td>' . $total_attended . '</td>
    <td>' . $attendance_percentage . '%</td>
</tr>';

$table .= '</tbody></table>';


return ['table' => $table, 'msg' => ''];
	}

    // ------------------ COURSE-WISE -------------------
    $sl = 1;
$table = '<table>
    <thead class="cthead">
    <tr>
        <td>Sl.No.</td>
        <td>Digital ID</td>
        <td>Register No</td>
        <td>Student Name</td>
        <td>Subject Code</td>
        <td>Type</td>
		 <td>Semester</td>   
        <td>Number of Classes Conducted</td>
        <td>Number of Classes Attended</td>
        <td>Percentage of Attendance</td>
        
    </tr>
    </thead><tbody>';
	$subject_sem_map = [];
foreach ($subjects as $sub) {
    $subject_sem_map[$sub['subject_code']] = $sub['semester'];
}

foreach ($filtered as &$row) {
    $row['semester'] = isset($subject_sem_map[$row['subcode']]) ? $subject_sem_map[$row['subcode']] : 'N/A';
}
unset($row); 


foreach ($filtered as $row) {
    $subcode = $row['subcode'];
    $staffid = $row['staffid'];

    $conducted = 0;
    $attended = 0;
    $percentage = '0';
    $cat = 'NA';

     $this->db->distinct();
    $this->db->select('type');
    $this->db->from('subject');
    $this->db->where('subject_code', $subcode);
    $sub_data = $this->db->get()->row_array();

    $subject_type = '';
    if ($sub_data && isset($sub_data['type'])) {
        $subject_type = strtoupper($sub_data['type']);
        if (preg_match('/^lit[0-9]+$/', strtolower($sub_data['type']))) {
            $cat = 'TCPC';
        } else {
            $cat = $subject_type;
        }
    }

    $lab_types = ['LAB', 'PROJECT', 'TCPC'];
    if (in_array($subject_type, $lab_types)) {
         $this->db->distinct();
        $this->db->select('attendance');
        $this->db->from('internal_marks_lab');
        $this->db->where([
            'register_no' => $reg_no,
            'subject_code' => $subcode,
            'staffid' => $staffid,
            'cycle' => $cycle,
			 'markid' => $row['markid']
        ]);
        $lab_att = $this->db->get()->row_array();
        if ($lab_att && isset($lab_att['attendance'])) {
            $attended = (int)$lab_att['attendance'];
        }
         $this->db->distinct();
        $this->db->select('att');
        $this->db->from('attendance_lab');
        $this->db->where([
            'subject_code' => $subcode,
            'staffid' => $staffid,
            'cycle' => $cycle,
			 'markid' => $row['markid']
        ]);
        $lab_conducted = $this->db->get()->row_array();
        if ($lab_conducted && isset($lab_conducted['att'])) {
            $conducted = (int)$lab_conducted['att'];
        }
    } else {
        
          $att_tables = ['attendance_general', 'attendance_eg', 'attendance_r2021'];
    foreach ($att_tables as $table_name) {
		 $this->db->distinct();
        $this->db->select_sum('att');
        $this->db->from($table_name);
        $this->db->where([
            'subject_code' => $subcode,
            'staffid' => $staffid,
            'cycle' => $cycle,
			'markid' => $row['markid']
        ]);
        $att_data = $this->db->get()->row_array();
        if ($att_data && isset($att_data['att']) && $att_data['att'] > 0) {
            $conducted = (int)$att_data['att'];
            break;
        }
    }

   
    $marks_tables = ['internal_marks_general', 'internal_marks_eg', 'internal_marks_r2021'];
    foreach ($marks_tables as $m_table) {
		 $this->db->distinct();
           $this->db->select_sum('attendance');
        $this->db->from($m_table);
        $this->db->where([
            'register_no' => $reg_no,
            'subject_code' => $subcode,
            'staffid' => $staffid,
            'cycle' => $cycle,
			'markid'       => $row['markid']
        ]);
        $marks_data = $this->db->get()->row_array();
        if ($marks_data && isset($marks_data['attendance']) && $marks_data['attendance'] > 0) {
            $attended = (int)$marks_data['attendance'];
            break;
        }
    }
}

    if ($conducted == 0) {
    $percentage = '0';
} else {
    $percentage = round(($attended / $conducted) * 100);
}


    $table  .= '<tr>
    <td>' . $sl++ . '</td>
    <td>' . $student['digital_id'] . '</td>
    <td>' . $student['register_no'] . '</td>
    <td>' . $student['name'] . '</td>
    <td>' . $subcode . '</td>
    <td>' . $cat . '</td>
	<td>' . (isset($row['semester']) ? $row['semester'] : '-') . '</td>
    <td>' . $conducted . '</td>
    <td>' . $attended . '</td>
    <td>' . $percentage . '</td>
    
</tr>';
}
$table .= '</tbody></table>';

return ['table' => $table, 'msg' => ''];
}*/
public function fetch_attendance_report($cycle, $reg_no, $category)
{
    $this->db->distinct();
    $this->db->select('digital_id, register_no, name, regulation, year_of_joining, section, program');
    $this->db->from('student');
    $this->db->where('register_no', $reg_no);
    $student = $this->db->get()->row_array();

    if (!$student) {
        return ['table' => '', 'msg' => 'Student not found'];
    }

    $reg_table = ($student['regulation'] >= 2021) ? 'student_course_registration_r2021' : 'student_course_registration';
    $this->db->distinct();
    $this->db->select('subject_code, semester');
    $this->db->from($reg_table);
    $this->db->where('register_no', $reg_no);
    $this->db->where('registration_date', $cycle);
    $subjects = $this->db->get()->result_array();

    if (empty($subjects)) {
        return ['table' => '', 'msg' => 'No subjects found'];
    }

    $subject_codes = array_column($subjects, 'subject_code');
    $this->db->select('sublink.subcode, sublink.staffid, sublink.markid');
    $this->db->from('sublink');
    $this->db->join('subject', 'subject.subject_code = sublink.subcode');
    $this->db->where('sublink.regulation', $student['regulation']);
    $this->db->where('sublink.batch', $student['year_of_joining']);
    $this->db->where('sublink.program', $student['program']);
    $this->db->where('sublink.cycle', $cycle);
    if (!empty($student['section'])) {
        $this->db->where('sublink.section', $student['section']);
    }
    $this->db->where_in('sublink.subcode', $subject_codes);
    $this->db->group_by('sublink.subcode');
    $filtered = $this->db->get()->result_array();

    if (empty($filtered)) {
        return ['table' => '', 'msg' => 'No matching subjects found in this cycle'];
    }

    // ------------------ OVERALL -------------------
    if ($category == 'overall') {
        $total_conducted = 0;
        $total_attended = 0;

        foreach ($filtered as $row) {
            $subcode = $row['subcode'];
            $staffid = $row['staffid'];

            $conducted = 0;
            $attended = 0;

            $this->db->distinct();
            $this->db->select('type');
            $this->db->from('subject');
            $this->db->where('subject_code', $subcode);
            $sub_type_data = $this->db->get()->row_array();
            $subject_type = isset($sub_type_data['type']) ? strtoupper($sub_type_data['type']) : '';

            $lab_types = ['LAB', 'PROJECT', 'TCPC'];
            if (in_array($subject_type, $lab_types)) {
                // Lab attendance - conducted
                $this->db->select_sum('att');
                $this->db->from('attendance_lab');
                $this->db->where([
                    'subject_code' => $subcode,
                    'staffid' => $staffid,
                    'cycle' => $cycle,
                ]);
                $att_data = $this->db->get()->row_array();
                $conducted = isset($att_data['att']) ? (int)$att_data['att'] : 0;

                // Lab attendance - attended
                $this->db->select_sum('attendance');
                $this->db->from('internal_marks_lab');
                $this->db->where([
                    'register_no' => $reg_no,
                    'subject_code' => $subcode,
                    'staffid' => $staffid,
                    'cycle' => $cycle,
                ]);
                $marks_data = $this->db->get()->row_array();
                $attended = isset($marks_data['attendance']) ? (int)$marks_data['attendance'] : 0;
            } else {
                // Theory attendance - conducted
                $att_tables = ['attendance_general', 'attendance_eg', 'attendance_r2021', 'attendance_r2025'];
                foreach ($att_tables as $table_name) {
                    $this->db->distinct();
                    $this->db->select_sum('att');
                    $this->db->from($table_name);
                    $this->db->where([
                        'subject_code' => $subcode,
                        'staffid' => $staffid,
                        'cycle' => $cycle,
                        'markid' => $row['markid']
                    ]);
                    $att_data = $this->db->get()->row_array();
                    if ($att_data && isset($att_data['att']) && $att_data['att'] > 0) {
                        $conducted = (int)$att_data['att'];
                        break;
                    }
                }

                // Theory attendance - attended
                $marks_tables = ['internal_marks_general', 'internal_marks_eg', 'internal_marks_r2021', 'internal_marks_r2025'];
                foreach ($marks_tables as $m_table) {
                    $this->db->distinct();
                    $this->db->select_sum('attendance');
                    $this->db->from($m_table);
                    $this->db->where([
                        'register_no' => $reg_no,
                        'subject_code' => $subcode,
                        'staffid' => $staffid,
                        'cycle' => $cycle,
                        'markid' => $row['markid']
                    ]);
                    $marks_data = $this->db->get()->row_array();
                    if ($marks_data && isset($marks_data['attendance'])) {
                        $attended = (int)$marks_data['attendance'];
                        break;
                    }
                }
            }

            $total_conducted += $conducted;
            $total_attended += $attended;
        }

        if ($total_conducted == 0) {
            $attendance_percentage = '0';
        } else {
            $attendance_percentage = round(($total_attended / $total_conducted) * 100);
        }

        $table = '<table class="table table-bordered">
            <thead class="cthead">
                <tr>
                    <th>Sl.No.</th>
                    <th>Digital ID</th>
                    <th>Register No</th>
                    <th>Student Name</th>
                    <th>Number of Classes Conducted</th>
                    <th>Number of Classes Attended</th>
                    <th>Percentage of Attendance</th>
                </tr>
            </thead>
            <tbody>';

        $table .= '<tr>
            <td>1</td>
            <td>' . $student['digital_id'] . '</td>
            <td>' . $student['register_no'] . '</td>
            <td>' . $student['name'] . '</td>
            <td>' . $total_conducted . '</td>
            <td>' . $total_attended . '</td>
            <td>' . $attendance_percentage . '%</td>
        </tr>';

        $table .= '</tbody></table>';

        return ['table' => $table, 'msg' => ''];
    }

    // ------------------ COURSE-WISE -------------------
    $sl = 1;
    $table = '<table>
        <thead class="cthead">
        <tr>
            <td>Sl.No.</td>
            <td>Digital ID</td>
            <td>Register No</td>
            <td>Student Name</td>
            <td>Subject Code</td>
            <td>Type</td>
            <td>Semester</td>   
            <td>Number of Classes Conducted</td>
            <td>Number of Classes Attended</td>
            <td>Percentage of Attendance</td>
        </tr>
        </thead><tbody>';
    
    $subject_sem_map = [];
    foreach ($subjects as $sub) {
        $subject_sem_map[$sub['subject_code']] = $sub['semester'];
    }

    foreach ($filtered as &$row) {
        $row['semester'] = isset($subject_sem_map[$row['subcode']]) ? $subject_sem_map[$row['subcode']] : 'N/A';
    }
    unset($row);

    foreach ($filtered as $row) {
        $subcode = $row['subcode'];
        $staffid = $row['staffid'];

        $conducted = 0;
        $attended = 0;
        $percentage = '0';
        $cat = 'NA';

        $this->db->distinct();
        $this->db->select('type');
        $this->db->from('subject');
        $this->db->where('subject_code', $subcode);
        $sub_data = $this->db->get()->row_array();

        $subject_type = '';
        if ($sub_data && isset($sub_data['type'])) {
            $subject_type = strtoupper($sub_data['type']);
            if (preg_match('/^lit[0-9]+$/', strtolower($sub_data['type']))) {
                $cat = 'TCPC';
            } else {
                $cat = $subject_type;
            }
        }

        $lab_types = ['LAB', 'PROJECT', 'TCPC'];
        if (in_array($subject_type, $lab_types)) {
            $this->db->distinct();
            $this->db->select('attendance');
            $this->db->from('internal_marks_lab');
            $this->db->where([
                'register_no' => $reg_no,
                'subject_code' => $subcode,
                'staffid' => $staffid,
                'cycle' => $cycle,
                'markid' => $row['markid']
            ]);
            $lab_att = $this->db->get()->row_array();
            if ($lab_att && isset($lab_att['attendance'])) {
                $attended = (int)$lab_att['attendance'];
            }
            
            $this->db->distinct();
            $this->db->select('att');
            $this->db->from('attendance_lab');
            $this->db->where([
                'subject_code' => $subcode,
                'staffid' => $staffid,
                'cycle' => $cycle,
                'markid' => $row['markid']
            ]);
            $lab_conducted = $this->db->get()->row_array();
            if ($lab_conducted && isset($lab_conducted['att'])) {
                $conducted = (int)$lab_conducted['att'];
            }
        } else {
            // Theory attendance - conducted
            $att_tables = ['attendance_general', 'attendance_eg', 'attendance_r2021', 'attendance_r2025'];
            foreach ($att_tables as $table_name) {
                $this->db->distinct();
                $this->db->select_sum('att');
                $this->db->from($table_name);
                $this->db->where([
                    'subject_code' => $subcode,
                    'staffid' => $staffid,
                    'cycle' => $cycle,
                    'markid' => $row['markid']
                ]);
                $att_data = $this->db->get()->row_array();
                if ($att_data && isset($att_data['att']) && $att_data['att'] > 0) {
                    $conducted = (int)$att_data['att'];
                    break;
                }
            }

            // Theory attendance - attended
            $marks_tables = ['internal_marks_general', 'internal_marks_eg', 'internal_marks_r2021', 'internal_marks_r2025'];
            foreach ($marks_tables as $m_table) {
                $this->db->distinct();
                $this->db->select_sum('attendance');
                $this->db->from($m_table);
                $this->db->where([
                    'register_no' => $reg_no,
                    'subject_code' => $subcode,
                    'staffid' => $staffid,
                    'cycle' => $cycle,
                    'markid' => $row['markid']
                ]);
                $marks_data = $this->db->get()->row_array();
                if ($marks_data && isset($marks_data['attendance']) && $marks_data['attendance'] > 0) {
                    $attended = (int)$marks_data['attendance'];
                    break;
                }
            }
        }

        if ($conducted == 0) {
            $percentage = '0';
        } else {
            $percentage = round(($attended / $conducted) * 100);
        }

        $table .= '<tr>
            <td>' . $sl++ . '</td>
            <td>' . $student['digital_id'] . '</td>
            <td>' . $student['register_no'] . '</td>
            <td>' . $student['name'] . '</td>
            <td>' . $subcode . '</td>
            <td>' . $cat . '</td>
            <td>' . (isset($row['semester']) ? $row['semester'] : '-') . '</td>
            <td>' . $conducted . '</td>
            <td>' . $attended . '</td>
            <td>' . $percentage . '</td>
        </tr>';
    }
    $table .= '</tbody></table>';

    return ['table' => $table, 'msg' => ''];
}

  public function get_staff_details_session($staff_id) {
    $this->db->where('staffid', $staff_id);
    $query = $this->db->get('staff');
    return $query->row(); 
}

public function generate_claim_id($staffid, $duration_from, $consultancy_type)
{
    $staff = $this->db->get_where('staff', ['staffid' => $staffid])->row();

    if (!$staff) {
        throw new Exception("Staff not found.");
    }

    $department_name = $staff->dept;

    $map = [
        'Civil Engineering' => 'CE',
        'Mechanical Engineering' => 'ME',
        'Chemical Engineering' => 'CH',
        'Electrical and Electronics Engineering' => 'EE',
        'Electronics and Communication Engineering' => 'EC',
        'Biomedical Engineering' => 'BM',
        'Computer Science and Engineering' => 'CS',
        'Information Technology' => 'IT',
        'English' => 'EN',
        'Physics' => 'PH',
        'Chemistry' => 'CY',
        'Mathematics' => 'MA',
        'Master of Business Administration' => 'BA',
        'SACE-Director Office' => 'SE',
        'SSN Research Centre' => 'RC'
    ];

    $dcode = $map[$department_name] ?? 'XX';

    // academic year calculation
    $duration_date = new DateTime($duration_from);
    $year = (int)$duration_date->format('Y');
    $month = (int)$duration_date->format('n');

    $start_year = ($month >= 6) ? $year : $year - 1;
    $end_year = $start_year + 1;
    $academic_year = sprintf("%d-%02d", $start_year, $end_year % 100);

    // choose prefix based on consultancy type
    $prefix_map = [
        'Project'  => 'PW',
        'Testing'  => 'TE',
        'Training' => 'TR'
    ];

    $type_prefix = $prefix_map[$consultancy_type] ?? 'XX';

    $this->db->like('claim_id', "CON-$type_prefix-$dcode-$academic_year", 'after');
    $count = $this->db->count_all_results('consultancy_form_details');
    $increment = $count + 1;

    return "CON-$type_prefix-$dcode-$academic_year-$increment";
}


public function save_consultancy_staff($data)
{
    
    $this->db->insert('consultancy_form_staffs', $data);
}

public function save_consultancy_details($data)
{
    $this->db->insert('consultancy_form_details', $data);
}
public function get_by_month($staffid, $month_year) {
    // Step 1: Find all claim_ids where this staff is involved (main or internal)
    $this->db->select('DISTINCT(cfd.claim_id)');
    $this->db->from('consultancy_form_details cfd');
    $this->db->join('consultancy_form_staffs cfs', 'cfs.claim_id = cfd.claim_id');
    $this->db->group_start();
    $this->db->where('cfs.staffid', $staffid);
    $this->db->or_where('cfs.internal_staff_id', $staffid);
    $this->db->group_end();
    $this->db->like('cfd.date', $month_year, 'after');
    $query = $this->db->get();
    $claim_ids = array_column($query->result_array(), 'claim_id');

    if (empty($claim_ids)) {
        return '';
    }

    // Step 2: Fetch all projects + all staff under those claim_ids
    $this->db->select('cfd.*, cfs.staffid as main_staff, cfs.internal_staff_id, 
                       cfs.name, cfs.designation, cfs.department, cfs.faculty_type, cfs.hours');
    $this->db->from('consultancy_form_details cfd');
    $this->db->join('consultancy_form_staffs cfs', 'cfs.claim_id = cfd.claim_id');
    $this->db->where_in('cfd.claim_id', $claim_ids);
    $query = $this->db->get();
    $projects = $query->result_array();

    if (!empty($projects)) {
        $html = '
        <h5>Consultancy Records</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Consultancy ID</th>
                    <th>Project Title</th>
                    <th>Duration From</th>
                    <th>Duration To</th>
                    <th>Total Consultancy Amount</th>
                    <th>Incentive (Share)</th>
                    <th>Main Staff</th>
                    <th>Internal Collaborators</th>
                    <th>Add Previous Claim</th>
                    <th>Add Extension</th>
                    <th>Edit</th>

                    <th>Download</th>
                </tr>
            </thead>
            <tbody>';

        // Group by claim_id
        $projects_grouped = [];
        foreach ($projects as $row) {
            $projects_grouped[$row['claim_id']][] = $row;
        }

        foreach ($projects_grouped as $claim_id => $members) {
            foreach ($members as $project) {
                $num_staff = count($members);

                
                $share = 0;
                $share_display = '';
                $sanctioned = (float) ($project['revenue_amount'] ?? 0);
                $fractionStr = '';

                if (!empty($project['consultancy_type'])) {
                    switch (strtolower($project['consultancy_type'])) {
                        case 'testing':
                            $fractionStr = $project['testing_incentive'] ?? '';
                            break;
                        case 'project':
                            $fractionStr = $project['project_incentive'] ?? '';
                            break;
                        case 'training':
                            $fractionStr = $project['training_incentive'] ?? '';
                            break;
                    }
                }

                if (strtolower($project['consultancy_type']) === 'training') {
                    // 🔹 Rule: 50% of sanctioned = pool
                    $training_pool = $sanctioned * 0.5;
                    $rate = 0;

                    if (!empty($fractionStr) && stripos($fractionStr, '/hr') !== false) {
                        $rate = (float) filter_var($fractionStr, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                    }

                    // Staff’s base share = hours × rate
                    $staff_hours = (float) ($project['hours'] ?? 0);
                    $share = $staff_hours * $rate;

                    // Calculate total allocation (all staff)
                    $total_allocation = 0;
                    foreach ($members as $m) {
                        $total_allocation += ((float) ($m['hours'] ?? 0)) * $rate;
                    }

                    // If total allocation > pool, scale proportionally
                    if ($total_allocation > $training_pool && $total_allocation > 0) {
                        $share = ($share / $total_allocation) * $training_pool;
                    }

                    // Display format
                    $share_display = "{$staff_hours} hrs × {$rate}/hr = " . number_format($share, 0);
                } else {
                    // Existing logic for testing/project
                    if (!empty($fractionStr) && $sanctioned > 0) {
                        if (strpos($fractionStr, '/') !== false) {
                            // fraction like 2/3
                            list($num, $den) = explode('/', $fractionStr);
                            if ((float)$den != 0) {
                                $calculated_total = $sanctioned * ((float)$num / (float)$den);
                                $share = $num_staff > 0 ? ($calculated_total / $num_staff) : $calculated_total;
                            }
                        } elseif (stripos($fractionStr, 'hr') !== false) {
                            // case like "1500/hr"
                            $rate = (float) filter_var($fractionStr, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                            $staff_hours = (float) ($project['hours'] ?? 0);
                            $calculated_total = $rate * $staff_hours;
                            $share = $calculated_total;
                        } else {
                            // direct number (percentage or decimal)
                            $fraction = (float)$fractionStr;
                            $calculated_total = $sanctioned * $fraction;
                            $share = $num_staff > 0 ? ($calculated_total / $num_staff) : $calculated_total;
                        }
                    }

                    $share_display = number_format($share, 0);
                }

                // Separate staff into Main vs Internal
                $main_staff_html = '<ul>';
                $internal_html = '<ul>';
                foreach ($members as $m) {
                    if ($m['faculty_type'] === 'Internal' && $m['internal_staff_id'] != $m['staffid']) {
                        $internal_html .= '<li>' . htmlspecialchars($m['internal_staff_id']) . '</li>';
                    } else {
                        $main_staff_html .= '<li>' . htmlspecialchars($m['staffid']) . '</li>';
                    }
                }
                $main_staff_html .= '</ul>';
                $internal_html .= '</ul>';

                $html .= '
                    <tr>
                        <td>' . $project['claim_id'] . '</td>
                        <td>' . htmlspecialchars($project['project_title'] ?? '') . '</td>
                        <td>' . $project['duration_from'] . '</td>
                        <td>' . $project['duration_to'] . '</td>
                        <td>' . $project['Total_sactioned_amount'] . '</td>
                        <td>' . $share_display . '</td>
                        <td>' . $main_staff_html . '</td>
                        <td>' . $internal_html . '</td>
                        <td><button class="btn btn-sm btn-primary edit-btn" data-id="' . $project['claim_id'] . '">Add Previous Claim</button></td>
                        <td><button class="btn btn-sm btn-warning extension-btn" data-id="' . $project['claim_id'] . '">Add Extension</button></td>
                       <td>
   <button class="btn btn-sm btn-info edit-consultancy-btn" data-id="' . $project['claim_id'] . '">Edit</button>
</td>
                        <td><a href="' . base_url("Staff_second/generate_previous_claim_pdf/{$project['claim_id']}") . '" class="btn btn-sm btn-success" target="_blank">Download</a></td>
                    </tr>';
            }
        }

        $html .= '</tbody></table>';
        return $html;
    } else {
        return '';
    }
}


public function save_extension($claim_id, $extension_from, $extension_to, $amount)
{
    if (!$claim_id || !$extension_from || !$extension_to || $amount === null || $amount === '') {
        return ['success' => false, 'msg' => 'All fields are required.'];
    }

    $this->db->where('claim_id', $claim_id);
    $update = $this->db->update('consultancy_form_details', [
        'extension_from' => $extension_from,
        'extension_to'   => $extension_to,
        'amount'         => $amount   // 0 also will be saved
    ]);

    if ($update) {
        return ['success' => true, 'msg' => 'Extension saved successfully.'];
    }

    return ['success' => false, 'msg' => 'Failed to update extension.'];
}


public function get_claim_details($claim_id) {
    $this->db->where('claim_id', $claim_id);
    $query = $this->db->get('consultancy_form_details');
    return $query->row_array();
}

public function save_previous_claim_data($claim_id, $previous_claim, $previous_claim_date, $proof_file_name = null)
{
    if (!$claim_id || !$previous_claim || !$previous_claim_date) {
        return ['success' => false, 'msg' => 'All fields are required.'];
    }

    $detail = $this->get_claim_details($claim_id);
    if (!$detail) {
        return ['success' => false, 'msg' => "No consultancy record found for {$claim_id}"];
    }

    $project_title = is_array($detail) ? $detail['project_title'] : $detail->project_title;

    $payload = [
        'claim_id'               => $claim_id,
        'project_title'          => $project_title,
        'previous_claim'         => $previous_claim,
        'date_of_previous_claim' => $previous_claim_date,
        'previous_claim_proof'   => $proof_file_name,
        'date'                   => date('Y-m-d')
    ];

    $insert = $this->db->insert('previous_consultancy_claim', $payload);

    if (!$insert) {
        return ['success' => false, 'msg' => 'Database insert failed.'];
    }

    return ['success' => true, 'msg' => 'Previous claim saved successfully.'];
}
public function get_consultancy_data_by_id($claim_id)
{
   $this->db->select('c.*, s.staffname AS pname, s.desg AS designation, s.dept AS department, s.email AS email, s.staffid AS username');
$this->db->from('consultancy_form_details c');
$this->db->join('staff s', 'c.staffid = s.staffid', 'left');

    $this->db->where('c.claim_id', $claim_id);
    $query = $this->db->get();
    return $query->row_array();
}
public function get_previous_claims($claim_id)
{
    return $this->db->get_where('previous_consultancy_claim', ['claim_id' => $claim_id])->result_array();
}
public function get_claim_staffs($claim_id)
{
    return $this->db
        ->where('claim_id', $claim_id)
        ->order_by('internal_staff_id', 'ASC')
        ->get('consultancy_form_staffs')
        ->result_array();
}
public function get_all_stafflist() {
    $query = $this->db
                  ->select('staffid, staffname')
                   ->order_by('staffid', 'ASC')
				   ->where('category', 'teaching')
                   ->where('resigned !=', 0)

                  ->from('staff')
                  ->get();
    return $query->result_array();
}


 /*public function generate_project_id($staff_id, $staff_type) {
        $staff = $this->db->get_where('staff', ['staffid' => $staff_id])->row();

        if (!$staff) {
            throw new Exception("Staff not found.");
        }

        $department_name = $staff->dept;
        $map = [
            'Civil Engineering' => 'CE',
            'Mechanical Engineering' => 'ME',
            'Chemical Engineering' => 'CH',
            'Electrical and Electronics Engineering' => 'EE',
            'Electronics and Communication Engineering' => 'EC',
            'Biomedical Engineering' => 'BM',
            'Computer Science and Engineering' => 'CS',
            'Information Technology' => 'IT',
            'English' => 'EN',
            'Physics' => 'PH',
            'Chemistry' => 'CY',
            'Mathematics' => 'MA',
            'Master of Business Administration' => 'BA',
            'SACE-Director Office' => 'SE',
            'SSN Research Centre' => 'RC'
        ];

        $dcode = $map[$department_name] ?? 'XX';

        $current_year = date('Y');
        $current_month = date('n');
        $start_year = ($current_month >= 6) ? $current_year : $current_year - 1;
        $end_year = $start_year + 1;
        $academic_year = sprintf("%d-%02d", $start_year, $end_year % 100);

        $prefix = ($staff_type === 'Internal') ? 'IFP' : 'EFP';

        $this->db->like('project_id', "$prefix-$dcode-$academic_year", 'after');
        $count = $this->db->count_all_results('funded_projects');
        $increment = $count + 1;

        return "$prefix-$dcode-$academic_year-$increment";
    }*/

    
public function get_all_staff() {
    $query = $this->db
                  ->select('staffid, staffname')
                  ->order_by('staffid', 'ASC')
                  ->from('staff')
                  ->where('category', 'Teaching')
                  ->where('resigned', 1)
                  ->get();

    return $query->result_array();
}


public function insert_project($data) {
        $this->db->insert('funded_projects', $data);
    }

    public function insert_faculty($data) {
        $this->db->insert('funded_project_faculty', $data);
    }

  public function generate_project_id($staff_id, $staff_type, $funded_from)
 {
    // Always use logged-in user's department
    $staff = $this->db->get_where('staff', ['staffid' => $staff_id])->row();
    if (!$staff) throw new Exception("Staff not found.");

    $department_name = $staff->dept;

    $map = [
        'Civil Engineering' => 'CE',
        'Mechanical Engineering' => 'ME',
        'Chemical Engineering' => 'CH',
        'Electrical and Electronics Engineering' => 'EE',
        'Electronics and Communication Engineering' => 'EC',
        'Biomedical Engineering' => 'BM',
        'Computer Science and Engineering' => 'CS',
        'Information Technology' => 'IT',
        'English' => 'EN',
        'Physics' => 'PH',
        'Chemistry' => 'CY',
        'Mathematics' => 'MA',
        'Master of Business Administration' => 'BA',
        'SACE-Director Office' => 'SE',
        'SSN Research Centre' => 'RC'
    ];

    $dcode = $map[$department_name] ?? 'XX';

    $funded_from_date = new DateTime($funded_from);
$funded_year = (int) $funded_from_date->format('Y');
$funded_month = (int) $funded_from_date->format('n');

$start_year = ($funded_month >= 6) ? $funded_year : $funded_year - 1;
$end_year = $start_year + 1;
$academic_year = sprintf("%d-%02d", $start_year, $end_year % 100);

   

    $prefix = ($staff_type === 'Internal') ? 'IFP' : 'EFP';

    
    $this->db->like('project_id', "$prefix-$dcode-$academic_year", 'after');
    $count = $this->db->count_all_results('funded_projects');
    $increment = $count + 1;

    return "$prefix-$dcode-$academic_year-$increment";
}


public function fetch_staff_funded_projects($monthYear, $staffid)
{
    $this->db->select('project_id, project_name, funding_agency, funded_from, funded_to, amount_rs');
    $this->db->from('funded_projects');
    $this->db->where('staffid', $staffid);

    if (!empty($monthYear)) {
        $this->db->where('DATE_FORMAT(date, "%Y-%m") =', "'".$monthYear."'", FALSE);
    }

    $this->db->order_by('funded_from', 'DESC');

    $projects = $this->db->get()->result();

    if (empty($projects)) {
        return '<div class="alert alert-info">No funded projects found for you in the selected month.</div>';
    }

    $html = '<h5 class="font-weight-bold mb-3">Your Funded Projects</h5>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>S.No</th>
                <th>Project ID</th>
                <th>Project Name</th>
                <th>Funding Agency</th>
                <th>Funded Amount (₹)</th>
                <th>Funded From</th>
                <th>Funded To</th>
				<th>Action</th>
				<th>Add</th>

            </tr>
        </thead>
        <tbody>';

    $i = 1;
    foreach ($projects as $proj) {
        $funded_from = date('M Y', strtotime($proj->funded_from));
        $funded_to = date('M Y', strtotime($proj->funded_to));
        $amount = number_format($proj->amount_rs, 2);

        $html .= "<tr>";
        $html .= "<td>{$i}</td>";
        $html .= "<td>" . htmlspecialchars($proj->project_id) . "</td>";
        $html .= "<td>" . htmlspecialchars($proj->project_name) . "</td>";
        $html .= "<td>" . htmlspecialchars($proj->funding_agency) . "</td>";
        $html .= "<td>₹ {$amount}</td>";
        $html .= "<td>{$funded_from}</td>";
        $html .= "<td>{$funded_to}</td>";
		$html .= "<td>
    <button class='btn btn-warning btn-sm edit-btn' 
        data-id='{$proj->project_id}'>Edit</button>
</td>";
$html .= "<td>
    <button class='btn btn-success btn-sm add-extension-btn' 
        data-id='{$proj->project_id}'>Add</button>
</td>";


        $html .= "</tr>";

        $i++;
    }

    $html .= '</tbody></table>';

    return $html;
}
//======================Appraisal form================================

public function get_cycle_years() {
    return $this->db->select('cycle')->from('sublink')->get()->result_array();
}

/*public function generate_appraisal_pdf($year, $username) {
    require_once(APPPATH . 'plugins/fpdf.php');

    $teaching_data = $this->get_odd_sem_teaching_load($year, $username);
    $pdf = new FPDF();
    $pdf->AddPage();

    // College header with tighter spacing
    $pdf->Image(FCPATH . 'assets/images/ssn_logo3.png', 10, 8, 18); 
    $pdf->SetY(8); 
    $pdf->SetX(35); 
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(150, 6, "Sri Sivasubramaniya Nadar College of Engineering,Kalavakkam - 603110",0, 1, 'C');
    $pdf->SetX(35);
    $pdf->SetX(35);
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(150, 5, "(An Autonomous Institution, Affiliated to Anna University, Chennai)", 0, 1, 'C');

    // Form title with reduced spacing
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(0, 8, 'FACULTY EVALUATION FORM', 0, 1, 'C');
    

    // Staff information with compact layout
    $staff_details = $this->get_staff_details($username);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(40, 6, 'Name of the Staff:', 0, 0);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, $staff_details['staffname'] ?? '____________________', 0, 1);

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(40, 6, 'Designation:', 0, 0);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, $staff_details['desg'] ?? '____________________', 0, 1);

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(40, 6, 'Department:', 0, 0);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, $staff_details['dept'] ?? '____________________', 0, 1);

    // Descriptive paragraph with tighter line spacing
    $pdf->Ln(5);  // Reduced spacing
    $pdf->SetFont('Arial', '', 10);
    $text = "With the repetition of the student to knowledge becoming manifold, the assessment of a teacher needs to be served accordingly. Further the teacher has to be an institution builder as well. A teacher has to be a blue long time of transformation, research and education. The discipline have been into inevitable component of teaching. In traditional education, students of never develop also connections between the students and the students in their own schools or at a medical level taught. For these developed above, some are quantifiable and some are not. An effort is made in the following: postgraduate who have one can proceed to assess the performance of teachers.\n\nThe evaluation can be on four counts via:\n\nA. Teaching critical activities\nB. Education and coordination\nC. The Institution Building and\nD. Students feedback / spread them as HOD\n\nEach of the above can be evaluated for a maximum of 100 Credits and weighings can be assigned for each item for each of the categories at detailed below.";
    $pdf->MultiCell(0, 5, $text);  // Line height reduced to 5

    // Create compact evaluation table
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);

// Save starting X position
$startX = $pdf->GetX();

// First header row
$pdf->Cell(15, 8, 'Segment', 1, 0, 'C');
$pdf->Cell(50, 8, 'Description', 1, 0, 'C');
$pdf->Cell(20, 8, 'Max Credit', 1, 0, 'C');
$pdf->Cell(60, 8, 'Weightage for categories', 1, 1, 'C'); // Span all weightage columns

// Reset position for sub-header row
$pdf->SetX($startX);

// Sub-header row
$pdf->Cell(15, 8, '', 1, 0, 'C');
$pdf->Cell(50, 8, '', 1, 0, 'C');
$pdf->Cell(20, 8, '', 1, 0, 'C');
$pdf->Cell(15, 8, 'AP.', 1, 0, 'C');
$pdf->Cell(15, 8, 'A.Prof.', 1, 0, 'C');
$pdf->Cell(15, 8, 'A. Prof.', 1, 0, 'C');
$pdf->Cell(15, 8, 'HOD', 1, 1, 'C');

// Table data
$pdf->SetFont('Arial', '', 10);
$data = array(
    array('A', 'Teaching related activities', '100', '40', '50', '20', '10'),
    array('B', 'Research activities', '100', '40', '50', '20', '40'),
    array('C', 'Institution Building', '100', '10', '15', '20', '20'),
    array('D', 'Students\' Feedback', '100', '10', '10', '10', '10'),
    array('', 'Special duties as HOD', '', '', '', '', '20')
);

foreach($data as $row) {
    // Reset position for each row
    $pdf->SetX($startX);
    
    $pdf->Cell(15, 7, $row[0], 1, 0, 'C');
    $pdf->Cell(50, 7, $row[1], 1, 0);
    $pdf->Cell(20, 7, $row[2], 1, 0, 'C');
    $pdf->Cell(15, 7, $row[3], 1, 0, 'C');
    $pdf->Cell(15, 7, $row[4], 1, 0, 'C');
    $pdf->Cell(15, 7, $row[5], 1, 0, 'C');
    $pdf->Cell(15, 7, $row[6], 1, 1, 'C');
}
    // Footer notes with tighter spacing
    $pdf->Ln(5);  // Reduced spacing
    $pdf->SetFont('Arial', '', 9);  // Smaller font
    $notes = "While HOD and Principal/Director will be the key evaluators for all the categories, teacher will have to make a self assessment for parts of Segment A & B. Further, certain aspects of Segments A and B can be evaluated by external and/or also, particularly in fields of Research/Religory and Educational Technology. They can be from Institutes of Higher learning, such as TTTI / AU / NIT / IIT / IISc. Where necessary, the assessors can visit the college, and assess the laboratory or class, research work, publications etc. The credits indicated that we are discussing it in the relevant form and incorporated.\n\nThe strength of the chain is that of the weakest link. Just as a link, several departments go to constitute an institution. The normal functioning and development of the Department, to some extent the Institution also, hinges around the all round capabilities of the HOD. Hence HOD can be specifically assessed for certain aspect listed under category D.";
    $pdf->MultiCell(0, 4.5, $notes);  // Tighter line spacing

    
    
   /* $staff_details = $this->get_staff_details($username);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, "Staff Details", 0, 1, 'L');
    $pdf->SetFont('Arial', '', 11);


    $pdf->Cell(50, 8, "Staff ID", 1, 0, 'L');    
    $pdf->Cell(140, 8, $staff_details['staffid'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Name", 1, 0, 'L');       
    $pdf->Cell(140, 8, $staff_details['staffname'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Department", 1, 0, 'L'); 
    $pdf->Cell(140, 8, $staff_details['dept'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Designation", 1, 0, 'L');
    $pdf->Cell(140, 8, $staff_details['desg'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Email ID", 1, 0, 'L');   
    $pdf->Cell(140, 8, $staff_details['email'] ?? 'N/A', 1, 1, 'L');

    $pdf->Ln(8);*/
	







/*$pdf->AddPage();

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'SCORING SHEET',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,'Part A - Teaching related activities',0,1,'L');
$pdf->Ln(3);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'For Odd Semester',0,1,'L');
$pdf->Ln(3);

// Table headers
$pdf->SetFont('Arial','B',10);
$w_sl = 15;
$w_desc = 105;
$w_max = 30;
$w_actual = 30;
$lineHeight = 5;

$pdf->Cell($w_sl,8,'Sl. No.',1,0,'C');
$pdf->Cell($w_desc,8,'Description',1,0,'C');
$pdf->Cell($w_max,8,'Max Credit',1,0,'C');
$pdf->Cell($w_actual,8,'Actual',1,1,'C');

// Data
$pdf->SetFont('Arial','',10);

$slno = array('1','2','3','4','5','6','7');
$desc = array(
    'Teaching Load',
    'Maintenance of Records',
    'Technology enabled learning',
    'UG/PG Project Guidance',
    'Identifying weak students, 7.5 % quota students, SPURS student, counseling and conducting special Classes for them',
    'Results in University Exams.  Pass %',
    'Guiding students to win in International competitions'
);
$max_credit = array('10','20','15','15','10','15','15');

foreach($slno as $i => $num){
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Description MultiCell to get dynamic height
    $pdf->SetX($x + $w_sl); // Move to description cell position
    $pdf->MultiCell($w_desc, $lineHeight, $desc[$i], 1);

    $h = $pdf->GetY() - $y; // Height of current row based on MultiCell

    // Sl. No.
    $pdf->SetXY($x, $y);
    $pdf->Cell($w_sl, $h, $num, 1, 0, 'C');

    // Max Credit
    $pdf->SetXY($x + $w_sl + $w_desc, $y);
    $pdf->Cell($w_max, $h, $max_credit[$i], 1, 0, 'C');

    // Actual (empty cell)
    $pdf->Cell($w_actual, $h, '', 1, 1, 'C');
}

// Total row
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w_sl + $w_desc,8,'TOTAL',1,0,'R');
$pdf->Cell($w_max,8,'100',1,0,'C');
$pdf->Cell($w_actual,8,'',1,1,'C');

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'For Even Semester',0,1,'L');
$pdf->Ln(3);

// Table headers
$pdf->SetFont('Arial','B',10);
$w_sl = 15;
$w_desc = 105;
$w_max = 30;
$w_actual = 30;
$lineHeight = 5;

$pdf->Cell($w_sl,8,'Sl. No.',1,0,'C');
$pdf->Cell($w_desc,8,'Description',1,0,'C');
$pdf->Cell($w_max,8,'Max Credit',1,0,'C');
$pdf->Cell($w_actual,8,'Actual',1,1,'C');

// Data
$pdf->SetFont('Arial','',10);

$slno = array('1','2','3','4','5','6','7');
$desc = array(
    'Teaching Load',
    'Maintenance of Records',
    'Technology enabled learning',
    'UG/PG Project Guidance',
    'Identifying weak students, 7.5 % quota students, SPURS student, counseling and conducting special Classes for them',
    'Results in University Exams.  Pass %',
    'Guiding students to win in International competitions'
);
$max_credit = array('10','20','15','15','10','15','15');

foreach($slno as $i => $num){
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Description MultiCell
    $pdf->SetX($x + $w_sl);
    $pdf->MultiCell($w_desc, $lineHeight, $desc[$i], 1);

    $h = $pdf->GetY() - $y; // Row height

    // Sl. No.
    $pdf->SetXY($x, $y);
    $pdf->Cell($w_sl, $h, $num, 1, 0, 'C');

    // Max Credit
    $pdf->SetXY($x + $w_sl + $w_desc, $y);
    $pdf->Cell($w_max, $h, $max_credit[$i], 1, 0, 'C');

    // Actual (empty)
    $pdf->Cell($w_actual, $h, '', 1, 1, 'C');
}

// Total row
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w_sl + $w_desc,8,'TOTAL',1,0,'R');
$pdf->Cell($w_max,8,'100',1,0,'C');
$pdf->Cell($w_actual,8,'',1,1,'C');
$pdf->Ln(10); // Add some space


$rightX = 100; // Adjust this for desired right alignment

$pdf->Ln(5); // Small gap before the summary table
$pdf->SetFont('Arial','',10);

$w_label = 60;  // Width of the label column
$w_value = 25;  // Width of the value column
$h_row = 8;     // Row height

// First Row
$pdf->SetX($rightX);
$pdf->Cell($w_label, $h_row, 'Part A Score for Odd Semester', 1, 0, 'L');
$pdf->Cell($w_value, $h_row, '', 1, 1, 'C');

// Second Row
$pdf->SetX($rightX);
$pdf->Cell($w_label, $h_row, 'Part A Score for Even Semester', 1, 0, 'L');
$pdf->Cell($w_value, $h_row, '', 1, 1, 'C');

// Third Row
$pdf->SetX($rightX);
$pdf->Cell($w_label, $h_row, 'Average Score for Part A', 1, 0, 'L');
$pdf->Cell($w_value, $h_row, '', 1, 1, 'C');
$pdf->Ln(10); // Add space before new section

$pdf->AddPage(); // New page for Part B

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Part B - Involvement of faculty in research related activities',0,1,'L');

$pdf->SetFont('Arial','B',10);

// Column widths
$w1 = 15; // Sl. No.
$w2 = 120; // Description
$w3 = 25;  // Max Credit
$w4 = 25;  // Actual

// Table header
$pdf->Cell($w1,10,'Sl. No.',1,0,'C');
$pdf->Cell($w2,10,'Description',1,0,'C');
$pdf->Cell($w3,10,'Max Credit',1,0,'C');
$pdf->Cell($w4,10,'Actual',1,1,'C');

$pdf->SetFont('Arial','',10);

// Table data
$data = [
    [1, "Research Guidance for Ph.D. scholars", 10],
    [2, "Research output Patents / Publications / Conferences", 30],
    [3, "Motivating students to do research", 20],
    [4, "Conferences Organized", 10],
    [5, "Citation and h-index", 10],
    [6, "Funded Projects", 20],
    [7, "Consultancy / training / testing (earning revenue)", 10],
];

foreach($data as $row){
    $pdf->Cell($w1,8,$row[0],1,0,'C');
    $pdf->MultiCell($w2,8,$row[1],1,'L');
    $pdf->SetXY($pdf->GetX()+$w1+$w2,$pdf->GetY()-8);
    $pdf->Cell($w3,8,$row[2],1,0,'C');
    $pdf->Cell($w4,8,'',1,1,'C');
}

// Total Row
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w1+$w2,8,'TOTAL',1,0,'R');
$pdf->Cell($w3,8,'110',1,0,'C');
$pdf->Cell($w4,8,'',1,1,'C');


$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Part C - Activities relating to institution building',0,1,'L');

$pdf->SetFont('Arial','B',9);

// Column widths
$w1 = 15;   // Sl. No.
$w2 = 100;  // Activity
$w3 = 20;   // Max Cr.
$w4 = 20;   // Actual

// Table Header
$pdf->Cell($w1,8,'Sl. No.',1,0,'C');
$pdf->Cell($w2,8,'ACTIVITY',1,0,'C');
$pdf->Cell($w3,8,'Max. Cr.',1,0,'C');
$pdf->Cell($w4,8,'Actual',1,1,'C');

$pdf->SetFont('Arial','',9);

// ---- Row 1 ----
$activity1 = "Mentoring / Counseling (Not applicable for HoDs)\nMentoring / Motivating Factors (HoD)";
$x = $pdf->GetX();
$y = $pdf->GetY();

$pdf->SetXY($x + $w1, $y); // Move to Activity column
$pdf->MultiCell($w2, 5, $activity1, 1, 'L');
$h = $pdf->GetY() - $y; // Height of MultiCell

$pdf->SetXY($x, $y);
$pdf->Cell($w1, $h, '1', 1, 0, 'C');

$pdf->SetXY($x + $w1 + $w2, $y);
$pdf->Cell($w3, $h, '25', 1, 0, 'C');
$pdf->Cell($w4, $h, '', 1, 1, 'C');

// ---- Row 2 ----
$activity2 = "Involvement in Departmental Activities\n  1\n  2\n  3\n  4\n  5";
$x = $pdf->GetX();
$y = $pdf->GetY();

$pdf->SetXY($x + $w1, $y);
$pdf->MultiCell($w2, 5, $activity2, 1, 'L');
$h = $pdf->GetY() - $y;

$pdf->SetXY($x, $y);
$pdf->Cell($w1, $h, '2', 1, 0, 'C');

$pdf->SetXY($x + $w1 + $w2, $y);
$pdf->Cell($w3, $h, '35', 1, 0, 'C');
$pdf->Cell($w4, $h, '', 1, 1, 'C');

// ---- Row 3 ----
$activity3 = "Involvement in Institution Building Activity\n  1\n  2\n  3\n  4\n  5";
$x = $pdf->GetX();
$y = $pdf->GetY();

$pdf->SetXY($x + $w1, $y);
$pdf->MultiCell($w2, 5, $activity3, 1, 'L');
$h = $pdf->GetY() - $y;

$pdf->SetXY($x, $y);
$pdf->Cell($w1, $h, '3', 1, 0, 'C');

$pdf->SetXY($x + $w1 + $w2, $y);
$pdf->Cell($w3, $h, '40', 1, 0, 'C');
$pdf->Cell($w4, $h, '', 1, 1, 'C');

// ---- TOTAL ----
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w1 + $w2,8,'TOTAL',1,0,'R');
$pdf->Cell($w3,8,'100',1,0,'C');
$pdf->Cell($w4,8,'',1,1,'C');
$pdf->Ln(5); // Add space before Part D

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Part D - Student Evaluation Score',0,1,'L');

$pdf->SetFont('Arial','B',9);

// Column widths
$w1 = 120;  // Description
$w2 = 35;   // Empty column

// Table Header Row
$pdf->Cell($w1,8,'Average of Student Evaluation Score',1,0,'C');
$pdf->Cell($w2,8,'',1,1,'C');

$pdf->AddPage();

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'SUMMARY OF EVALUATION',0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','',10);

$name = $staff_details['staffname'] ?? 'N/A';
$desg = $staff_details['desg'] ?? 'N/A';
$dept = $staff_details['dept'] ?? 'N/A';

$pdf->Cell(50,8,'Name of the Faculty',0,0,'L');
$pdf->Cell(100,8,$name,0,1,'L');

$pdf->Cell(50,8,'Designation',0,0,'L');
$pdf->Cell(100,8,$desg,0,1,'L');

$pdf->Cell(50,8,'Department',0,0,'L');
$pdf->Cell(100,8,$dept,0,1,'L');

$pdf->Cell(50,8,'Period of Evaluation',0,0,'L');
$pdf->Cell(100,8,'',0,1,'L'); // Leave empty

$pdf->Ln(5);



// ===== Overall Score Calculation Table =====
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Overall Score Calculation',0,1,'C');
$pdf->Ln(3);

// Record starting position
$startX = $pdf->GetX();
$startY = $pdf->GetY();

// Column widths (unchanged)
$w_part = 10;
$w_details = 65;
$w_max = 15;
$w_credits = 20;
$w_weightage_ap = 15;
$w_weightage_assoc = 15;
$w_weightage_prof = 15;
$w_weightage_hod = 15;
$w_total = 15;
$weightage_total_width = $w_weightage_ap + $w_weightage_assoc + $w_weightage_prof + $w_weightage_hod;

// Header Row 1
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w_part, 10, 'Part', 1, 0, 'C');
$pdf->Cell($w_details, 10, 'Details', 1, 0, 'C');
$pdf->Cell($w_max, 10, 'Max.', 1, 0, 'C');
$pdf->Cell($w_credits, 10, 'Credits', 1, 0, 'C');
$pdf->Cell($weightage_total_width, 5, 'Weightage', 1, 0, 'C'); // Half-height cell
$pdf->Cell($w_total, 10, 'Total', 1, 1, 'C'); // Full-height cell

// Header Row 2 - Sub-columns
$pdf->SetXY($startX + $w_part + $w_details + $w_max + $w_credits, $startY + 5);
$pdf->Cell($w_weightage_ap, 5, 'AP', 1, 0, 'C');
$pdf->Cell($w_weightage_assoc, 5, 'A.Prof.', 1, 0, 'C');
$pdf->Cell($w_weightage_prof, 5, 'Prof.', 1, 0, 'C');
$pdf->Cell($w_weightage_hod, 5, 'HoD', 1, 0, 'C');

// Reset position for data rows
$pdf->SetY($startY + 10);

// Data Rows
$pdf->SetFont('Arial','',9);
$data = [
    ['A', 'Teaching related activities', 100, '', 0.4, 0.3, 0.2, 0.1],
    ['B', 'Research Activities', 100, '', 0.4, 0.45, 0.5, 0.4],
    ['C', 'Institution Building Activities', 100, '', 0.1, 0.15, 0.2, 0.2],
    ['D', 'Students Feed back', 100, '', 0.1, 0.1, 0.1, 0.1],
    ['E', 'Special duties as HOD', 100, '', '-', '-', '-', 0.2]
];

foreach($data as $row) {
    $pdf->Cell($w_part, 8, $row[0], 1, 0, 'C');
    $pdf->Cell($w_details, 8, $row[1], 1, 0, 'L');
    $pdf->Cell($w_max, 8, $row[2], 1, 0, 'C');
    $pdf->Cell($w_credits, 8, $row[3], 1, 0, 'C');
    $pdf->Cell($w_weightage_ap, 8, $row[4], 1, 0, 'C');
    $pdf->Cell($w_weightage_assoc, 8, $row[5], 1, 0, 'C');
    $pdf->Cell($w_weightage_prof, 8, $row[6], 1, 0, 'C');
    $pdf->Cell($w_weightage_hod, 8, $row[7], 1, 0, 'C');
    $pdf->Cell($w_total, 8, '', 1, 1, 'C');
}

// Total Row
$pdf->SetFont('Arial','B',9);
$total_width = $w_part + $w_details + $w_max + $w_credits + $weightage_total_width;
$pdf->Cell($total_width, 8, 'Total score for max 100 points', 1, 0, 'R');
$pdf->Cell($w_total, 8, '', 1, 1, 'C');

// ... (signatures code remains the same)
$pdf->Ln(20);

// Signatures
$pdf->SetFont('Arial','',10);
$pdf->Cell(60,8,'Signature of Faculty',0,0,'C');
$pdf->Cell(60,8,'Signature of HOD',0,0,'C');
$pdf->Cell(60,8,'Signature of Principal',0,1,'C');


//=============Assessment data sheet==========	
$pdf->AddPage();
$pdf->Ln(5);

$pdf->SetFont('Arial', 'BU', 13);
$pdf->Cell(0, 8, "Assessment Data Sheet", 0, 1, 'C'); 

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Part A. Teaching related activities for ODD Semester", 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A1 - Teaching Load", 0, 1, 'L');

// New Headers
$headers = ["Subject", "Code", "Title", "Total No. of Hours Taken", "Contact Periods per Week"];
$widths = [30, 30, 70, 30, 30]; 
$lineHeight = 5;
$maxLines = 3; // Increased to handle long titles
$cellHeight = $lineHeight * $maxLines;

// Header
$pdf->SetFont('Arial', 'B', 9);
for ($i = 0; $i < count($headers); $i++) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->Rect($x, $y, $widths[$i], $cellHeight);
    $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
    $pdf->SetXY($x + $widths[$i], $y);
}
$pdf->Ln($cellHeight);

$pdf->SetFont('Arial', '', 9);
$added = [];
$subjectCount = 1;
$practicalCount = 1;
$hasData = false;
$theorySubjects = [];
$practicalSubjects = [];


foreach ($teaching_data as $row) {
    $code = strtoupper(trim($row['subcode'] ?? ''));
    $section = strtoupper(trim($row['section'] ?? ''));
    $dept = strtoupper(trim($row['dept'] ?? ''));

    if ($code && !in_array($code, $added)) {
        $details = $this->get_subject_details($code);
        $subject_code = $details['subject_code'] ?? $code;
        $subject_name = $details['subject_name'] ?? '(Subject Not Found)';
        $contact_periods = $details['contact_periods'] ?? '';
        $type = strtolower($details['type'] ?? 'theory');

        // Compose title
        $subject_with_section = $subject_name;
        if ($dept || $section) {
            $subject_with_section .= " ({$dept}" . ($section ? " - {$section}" : "") . ")";
        }

        // Get attendance
        $this->db->select('markid');
        $this->db->from('sublink');
        $this->db->where('subcode', $code);
        $this->db->where('section', $row['section']);
        $this->db->where('program', $row['program']);
        $this->db->where('sem', $row['sem']);
        $this->db->where('staffid', $username);
        $markid_row = $this->db->get()->row_array();
        $markid = $markid_row['markid'] ?? null;

        $total_attendance = 0;
        if ($markid) {
            if ($type === 'lab' || $type === 'project') {
                $this->db->select_sum('att');
                $this->db->from('attendance_lab');
                $this->db->where('markid', $markid);
                $this->db->where('subject_code', $code);
                $this->db->where('staffid', $username);
                $att_lab = $this->db->get()->row();
                $total_attendance = $att_lab->att ?? 0;
            } else {
                $tables = ['attendance_eg', 'attendance_general', 'attendance_r2021'];
                foreach ($tables as $tbl) {
                    $this->db->select_sum('att');
                    $this->db->from($tbl);
                    $this->db->where('markid', $markid);
                    $this->db->where('subject_code', $code);
                    $this->db->where('staffid', $username);
                    $this->db->where_in('cat', [1, 2, 3, 4]);
                    $att = $this->db->get()->row();
                    if (!empty($att->att)) {
                        $total_attendance = $att->att;
                        break;
                    }
                }
            }
        }

        $label = ($type === 'lab' || $type === 'project') ? "Practical " . $practicalCount++ : "Subject " . $subjectCount++;
        $values = [$label, $subject_code, $subject_with_section, $total_attendance, $contact_periods];

        
        if ($type === 'lab' || $type === 'project') {
            $practicalSubjects[] = $subject_code;
        } else {
            $theorySubjects[] = $subject_code;
        }

        // Auto page break
        $maxLines = 0;
        for ($i = 0; $i < count($values); $i++) {
            $lineCount = ceil($pdf->GetStringWidth($values[$i]) / ($widths[$i] - 2)); // estimate lines
            if ($lineCount > $maxLines) $maxLines = $lineCount;
        }
        $rowHeight = $lineHeight * max(1, $maxLines);

        if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 10) {
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 9);
            for ($i = 0; $i < count($headers); $i++) {
                $x = $pdf->GetX();
                $y = $pdf->GetY();
                $pdf->Rect($x, $y, $widths[$i], $cellHeight);
                $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
                $pdf->SetXY($x + $widths[$i], $y);
            }
            $pdf->Ln($cellHeight);
            $pdf->SetFont('Arial', '', 9);
        }

        // Write A1 row
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        for ($i = 0; $i < count($values); $i++) {
            $pdf->SetXY($x, $y);
            $pdf->MultiCell($widths[$i], $lineHeight, $values[$i], 0, 'L');
            $pdf->Rect($x, $y, $widths[$i], $rowHeight);
            $x += $widths[$i];
        }
        $pdf->SetXY($pdf->GetX(), $y + $rowHeight);

        $added[] = $code;
        $hasData = true;
    }
}

if (!$hasData) {
    $pdf->Cell(array_sum($widths), 8, "No teaching data found", 1, 1, 'C');
}

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A2 Maintenance of Records", 0, 1, 'L');

// ------------------- Theory Table ------------------------
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Theory:", 0, 1, 'L');

$startX = $pdf->GetX();
$startY = $pdf->GetY();

$pdf->Cell(20, 16, "Subject", 1, 0, 'C');
$pdf->Cell(40, 16, "Logbook updated?", 1, 0, 'C');
$pdf->Cell(40, 16, "Course\ncoverage?", 1, 0, 'C');
$pdf->Cell(35, 16, "Test Marks\nEntry", 1, 0, 'C');
$pdf->Cell(56, 8, "COE Web Portal entry dates", 1, 1, 'C');

$pdf->SetXY($startX + 135, $startY + 8);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(18.75, 8, "First", 1, 0, 'C');
$pdf->Cell(18.75, 8, "Second", 1, 0, 'C');
$pdf->Cell(18.75, 8, "Third", 1, 0, 'C');

$pdf->SetXY($startX, $startY + 16);
$pdf->SetFont('Arial', '', 10);

foreach ($theorySubjects as $code) {
    $coeDates = $this->get_coe_entry_dates_theory($username, $code, $year);

    $pdf->Cell(20, 8, $code, 1);
    $pdf->Cell(40, 8, "", 1);
    $pdf->Cell(40, 8, "", 1);
    $pdf->Cell(35, 8, "", 1);
    $pdf->Cell(18.75, 8, $coeDates['1'] ?? 'N/A', 1);
    $pdf->Cell(18.75, 8, $coeDates['2'] ?? 'N/A', 1);
    $pdf->Cell(18.75, 8, $coeDates['3'] ?? 'N/A', 1);
    $pdf->Ln();
}


// ------------------- Practical Table ------------------------
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Lab Courses / Project work Phase I or II:", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(35, 8, "Subject", 1, 0, 'C');
$pdf->Cell(45, 8, "Logbook updated?", 1, 0, 'C');
$pdf->Cell(45, 8, "Observation/Record", 1, 0, 'C');
$pdf->Cell(25, 8, "Model Test", 1, 0, 'C');
$pdf->Cell(40, 8, "COE Web Portal entry", 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);
foreach ($practicalSubjects as $code) {
    $entryDates = $this->get_coe_entry_dates_lab($username, $code, $year);
    $coeFirstEntry = $entryDates['first_entry'] ?? '';
    
    $pdf->Cell(35, 8, $code, 1);
    $pdf->Cell(45, 8, "", 1); 
    $pdf->Cell(45, 8, "", 1); 
    $pdf->Cell(25, 8, "", 1); 
    $pdf->Cell(40, 8, !empty($coeFirstEntry) ? $coeFirstEntry : 'N/A', 1);
    $pdf->Ln();
}

   
// =======================================
// A3 – e-learning content development
// =======================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A3 - e-learning content development", 0, 1, 'L');


$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(100, 8, "Details", 1, 0, 'C');
$pdf->Cell(30, 8, "Max. Marks", 1, 0, 'C');
$pdf->Cell(60, 8, "Description", 1, 1, 'C');


$pdf->SetFont('Arial', '', 10);
$a3_items = [
    "1.Quality of the Content" => 10,
    "2.Topic-wise summary" => 5,
    "3.Self assessment" => 5
];

foreach ($a3_items as $item => $marks) {
    $pdf->Cell(100, 8, $item, 1);
    $pdf->Cell(30, 8, $marks, 1, 0, 'C');
    $pdf->Cell(60, 8, '', 1, 1);
}

// ================================
// A4 – Project Guidance
// ================================


$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A4 - UG / PG Project Guidance phase 1 / internally funded project (ODD Semester):", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 8, "SL No.", 1, 0, 'C');
$pdf->Cell(70, 8, "Title", 1, 0, 'C');
$pdf->Cell(40, 8, "PG/Internal", 1, 0, 'C');
$pdf->Cell(65, 8, "Outcome - conf / paper etc", 1, 1, 'C');

$oddSemesterData = $this->get_project_guidance_data($username, 'odd', $year);

$pdf->SetFont('Arial', '', 10);
$sl = 1;
if (!empty($oddSemesterData)) {
    foreach ($oddSemesterData as $row) {
        $pdf->Cell(15, 8, $sl++, 1);
        $pdf->Cell(70, 8, $row['title'] ?? '', 1);
        $pdf->Cell(40, 8, $row['type'] ?? '', 1);
        $pdf->Cell(65, 8, $row['outcome'] ?? '', 1, 1);
    }
} else {
    for ($i = 1; $i <= 4; $i++) {
        $pdf->Cell(15, 8, $i, 1);
        $pdf->Cell(70, 8, '', 1);
        $pdf->Cell(40, 8, '', 1);
        $pdf->Cell(65, 8, '', 1, 1);
    }
}




// ============== A5 – Student Support ==============

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A5 - Identifying weak students, counseling and conducting special classes for them after the tests", 0, 1, 'L');

// Get unique theory subject codes (max 2)
$subjectCodes = [];
foreach ($teaching_data as $row) {
    $code = strtoupper(trim($row['subcode'] ?? ''));
    $details = $this->get_subject_details($code);
    $type = strtolower($details['type'] ?? 'theory');

    if ($type === 'theory' && !in_array($code, $subjectCodes)) {
        $subjectCodes[] = $code;
    }

    if (count($subjectCodes) >= 2) {
        break;
    }
}

$subject1Code = $subjectCodes[0] ?? '';
$subject2Code = $subjectCodes[1] ?? '';

$sem1 = '';
$sem2 = '';

foreach ($teaching_data as $row) {
    if ($row['subcode'] === $subject1Code && $sem1 === '') {
        $sem1 = $row['sem'] ?? '';
    }
    if ($row['subcode'] === $subject2Code && $sem2 === '') {
        $sem2 = $row['sem'] ?? '';
    }
}

// === Fetch A5 Weak Students Data from DB ===
$data = [
    $subject1Code => ['num_students' => '-', 'num_hours' => '-'],
    $subject2Code => ['num_students' => '-', 'num_hours' => '-']
];

foreach ([$subject1Code, $subject2Code] as $code) {
    if (!$code) continue;

    $this->db->where('staff_id', $username);
   $this->db->where('year', $year);
$this->db->where('semester_type', 'odd');



    $this->db->where('subject_code', $code);
    $query = $this->db->get('a5_weak_students');
    $row = $query->row_array();

    if ($row) {
        $data[$code]['num_students'] = $row['num_students'];
        $data[$code]['num_hours'] = $row['num_hours'];
    }
}

// === Print Table ===
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(63.33, 8, '', 1, 0, 'C');
$pdf->Cell(63.33, 8, $subject1Code ?: '-', 1, 0, 'C');  
$pdf->Cell(63.33, 8, $subject2Code ?: '-', 1, 1, 'C');  

$pdf->SetFont('Arial', '', 10);

$pdf->Cell(63.33, 8, 'Semester', 1);
$pdf->Cell(63.33, 8, $sem1 ?: '-', 1);
$pdf->Cell(63.33, 8, $sem2 ?: '-', 1);
$pdf->Ln();

$pdf->Cell(63.33, 8, 'No. of Students', 1);
$pdf->Cell(63.33, 8, $data[$subject1Code]['num_students'], 1);
$pdf->Cell(63.33, 8, $data[$subject2Code]['num_students'], 1);
$pdf->Ln();

$pdf->Cell(63.33, 8, 'No. of hours of classes', 1);
$pdf->Cell(63.33, 8, $data[$subject1Code]['num_hours'], 1);
$pdf->Cell(63.33, 8, $data[$subject2Code]['num_hours'], 1);
$pdf->Ln();



// ================================
// A6 – Results in University Exams
// ================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A6- Results in University Exams.(only theory subjects) Pass %", 0, 1, 'L');


$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(40, 8, "", 1, 0, 'C'); 
$pdf->Cell(40, 8, "Code", 1, 0, 'C');
$pdf->Cell(70, 8, "Title", 1, 0, 'C');
$pdf->Cell(40, 8, "Pass %", 1, 1, 'C');


$pdf->SetFont('Arial', '', 10);
$subjectIndex = 1;

foreach ($theorySubjects as $code) {
    $details = $this->get_subject_details($code);
    $title = $details['subject_name'] ?? '(Title Not Found)';

    $pass_result = $this->get_pass_percentage($code, $username, $year);

    if (!$pass_result || $pass_result['total'] == 0) continue;

    $percentage = $pass_result['percentage'];
    $summary = "{$percentage}%";

    $pdf->Cell(40, 8, "Subject $subjectIndex", 1);
    $pdf->Cell(40, 8, $code, 1);
    $pdf->Cell(70, 8, $title, 1);
    $pdf->Cell(40, 8, $summary, 1);
    $pdf->Ln();

    $subjectIndex++;
}
// ================================
// A7 – Winning in International / National Competitions:
// ================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A7 - Winning in International / National Competitions:", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(40, 10, "Level", 1, 0, 'C');
$pdf->Cell(80, 10, "Name of the Competition", 1, 0, 'C');
$pdf->MultiCell(70, 5, "Present Status\n(Won / progressed to next level)", 1, 'C');

$pdf->SetFont('Arial', '', 10);

$levels = [
    'International' => 'International',
    'National / Regional' => 'National',
];

foreach ($levels as $displayName => $dbLevel) {
 $this->db->where('staff_id', $username);
    $this->db->where('year', $year);
    $this->db->where('semester_type', 'odd'); 
    $this->db->where('level', $dbLevel);

    $query = $this->db->get('a7_competitions');
    $rows = $query->result_array();
    }

    $this->db->where('level', $dbLevel);
    $query = $this->db->get('a7_competitions');
    $rows = $query->result_array();

    if (empty($rows)) {
        $pdf->Cell(40, 10, $displayName, 1, 0, 'C');
        $pdf->Cell(80, 10, '-', 1, 0, 'C');
        $pdf->Cell(70, 10, '-', 1, 1, 'C');
    } else {
        foreach ($rows as $row) {
            $x = $pdf->GetX();
            $y = $pdf->GetY();

            $lineHeight = 6;

            $competition = $row['competition_name'];
            $status = $row['status'];

            $pdf->MultiCell(40, $lineHeight, $displayName, 1, 'C');
            $h1 = $pdf->GetY() - $y;

            $pdf->SetXY($x + 40, $y);
            $pdf->MultiCell(80, $lineHeight, $competition, 1, 'L');
            $h2 = $pdf->GetY() - $y;

            $pdf->SetXY($x + 120, $y);
            $pdf->MultiCell(70, $lineHeight, $status, 1, 'L');
            $h3 = $pdf->GetY() - $y;

            $maxHeight = max($h1, $h2, $h3);

            if ($h1 < $maxHeight) {
                $pdf->SetXY($x, $y + $h1);
                $pdf->Cell(40, $maxHeight - $h1, '', 1);
            }
            if ($h2 < $maxHeight) {
                $pdf->SetXY($x + 40, $y + $h2);
                $pdf->Cell(80, $maxHeight - $h2, '', 1);
            }
            if ($h3 < $maxHeight) {
                $pdf->SetXY($x + 120, $y + $h3);
                $pdf->Cell(70, $maxHeight - $h3, '', 1);
            }

            $pdf->SetY($y + $maxHeight);
        }
    }



// ================================
//  EVEN Semester
// ================================
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Part A. Teaching related activities for EVEN Semester", 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A1 - Teaching Load", 0, 1, 'L');

$headers = ["Subject", "Code", "Title", "Total No. of Hours Taken", "Contact Periods per Week"];
$widths = [30, 30, 70, 30, 30];
$lineHeight = 5;
$cellHeight = $lineHeight * 3;

function drawTableHeader($pdf, $headers, $widths, $cellHeight, $lineHeight) {
    $pdf->SetFont('Arial', 'B', 9);
    for ($i = 0; $i < count($headers); $i++) {
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Rect($x, $y, $widths[$i], $cellHeight);
        $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
        $pdf->SetXY($x + $widths[$i], $y);
    }
    $pdf->Ln($cellHeight);
}

drawTableHeader($pdf, $headers, $widths, $cellHeight, $lineHeight);

$pdf->SetFont('Arial', '', 9);
$added_even = [];
$a1_subject_codes_even = []; 
$subjectCount = 1;
$practicalCount = 1;
$hasData = false;

$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 10;
$breakThreshold = $pageHeight - $bottomMargin;

$theory_subjects = [];
$practical_subjects = [];

$even_teaching_data = $this->get_even_sem_teaching_load($year, $username);

foreach ($even_teaching_data as $row) {
    $code = strtoupper(trim($row['subcode'] ?? ''));
    $section = strtoupper(trim($row['section'] ?? ''));
    $dept = strtoupper(trim($row['dept'] ?? ''));
    $program = $row['program'];

    $this->db->select('markid');
    $this->db->from('sublink');
    $this->db->where([
        'subcode' => $code,
        'section' => $row['section'],
        'program' => $row['program'],
        'sem' => $row['sem'],
        'staffid' => $username,
    ]);
    $markid_row = $this->db->get()->row_array();
    $markid = $markid_row['markid'] ?? null;

    if (!$markid) continue;

    $uniqueKey = $code . '_' . $section . '_' . $program . '_' . $markid;
    if (in_array($uniqueKey, $added_even)) continue;

    $details = $this->get_subject_details($code);
    $subject_code = $details['subject_code'] ?? $code;
    $subject_name = $details['subject_name'] ?? '(Subject Not Found)';
    $type = strtolower($details['type'] ?? 'theory');
    $contact_periods = $details['contact_periods'] ?? '';

   
    $a1_subject_codes_even[] = $subject_code;

    $subject_with_section = $subject_name;
    if ($dept || $section) {
        $subject_with_section .= " ({$dept}" . ($section ? " - {$section}" : "") . ")";
    }

    $total_attendance = 0;
    if (in_array($type, ['lab', 'project'])) {
        $this->db->select_sum('att');
        $this->db->from('attendance_lab');
        $this->db->where([
            'markid' => $markid,
            'subject_code' => $code,
            'staffid' => $username
        ]);
        $att = $this->db->get()->row();
        $total_attendance = $att->att ?? 0;
    } else {
        $tables = ['attendance_eg', 'attendance_general', 'attendance_r2021'];
        foreach ($tables as $tbl) {
            $this->db->select_sum('att');
            $this->db->from($tbl);
            $this->db->where([
                'markid' => $markid,
                'subject_code' => $code,
                'staffid' => $username
            ]);
            $this->db->where_in('cat', [1, 2, 3, 4]);
            $att = $this->db->get()->row();
            if (!empty($att->att)) {
                $total_attendance = $att->att;
                break;
            }
        }
    }

    $data = [$subject_code, $subject_with_section, $total_attendance, $contact_periods];

    if (in_array($type, ['lab', 'project'])) {
        $practical_subjects[] = $data;
    } else {
        $theory_subjects[] = $data;
    }

    $added_even[] = $uniqueKey;
}

// Write theory
foreach ($theory_subjects as $data) {
    $label = "Subject " . $subjectCount++;
    array_unshift($data, $label);
    $values = $data;

    $maxLines = 1;
    for ($i = 0; $i < count($values); $i++) {
        $lineCount = ceil($pdf->GetStringWidth($values[$i]) / ($widths[$i] - 2));
        if ($lineCount > $maxLines) $maxLines = $lineCount;
    }
    $rowHeight = $lineHeight * $maxLines;

    if ($pdf->GetY() + $rowHeight > $breakThreshold) {
        $pdf->AddPage();
        drawTableHeader($pdf, $headers, $widths, $cellHeight, $lineHeight);
        $pdf->SetFont('Arial', '', 9);
    }

    $x = $pdf->GetX();
    $y = $pdf->GetY();
    for ($i = 0; $i < count($values); $i++) {
        $pdf->SetXY($x, $y);
        $pdf->MultiCell($widths[$i], $lineHeight, $values[$i], 0, 'L');
        $pdf->Rect($x, $y, $widths[$i], $rowHeight);
        $x += $widths[$i];
    }
    $pdf->SetXY($pdf->GetX(), $y + $rowHeight);
    $hasData = true;
}

// Write practical
foreach ($practical_subjects as $data) {
    $label = "Practical " . $practicalCount++;
    array_unshift($data, $label);
    $values = $data;

    $maxLines = 1;
    for ($i = 0; $i < count($values); $i++) {
        $lineCount = ceil($pdf->GetStringWidth($values[$i]) / ($widths[$i] - 2));
        if ($lineCount > $maxLines) $maxLines = $lineCount;
    }
    $rowHeight = $lineHeight * $maxLines;

    if ($pdf->GetY() + $rowHeight > $breakThreshold) {
        $pdf->AddPage();
        drawTableHeader($pdf, $headers, $widths, $cellHeight, $lineHeight);
        $pdf->SetFont('Arial', '', 9);
    }

    $x = $pdf->GetX();
    $y = $pdf->GetY();
    for ($i = 0; $i < count($values); $i++) {
        $pdf->SetXY($x, $y);
        $pdf->MultiCell($widths[$i], $lineHeight, $values[$i], 0, 'L');
        $pdf->Rect($x, $y, $widths[$i], $rowHeight);
        $x += $widths[$i];
    }
    $pdf->SetXY($pdf->GetX(), $y + $rowHeight);
    $hasData = true;
}

if (!$hasData) {
    $pdf->Cell(array_sum($widths), 8, "No teaching data found", 1, 1, 'C');
}


// ======================= A2 ========================

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A2 Maintenance of Records - EVEN Semester", 0, 1, 'L');

// -------------------- Theory Section --------------------
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Theory:", 0, 1, 'L');

$startX_even = $pdf->GetX();
$startY_even = $pdf->GetY();

$pdf->Cell(20, 16, "Subject", 1, 0, 'C');
$pdf->Cell(40, 16, "Logbook updated?", 1, 0, 'C');
$pdf->Cell(40, 16, "Course\ncoverage?", 1, 0, 'C');
$pdf->Cell(35, 16, "Test Marks\nEntry", 1, 0, 'C');
$pdf->Cell(56, 8, "COE Web Portal entry dates", 1, 1, 'C');

$pdf->SetXY($startX_even + 135, $startY_even + 8);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(18.75, 8, "First", 1, 0, 'C');
$pdf->Cell(18.75, 8, "Second", 1, 0, 'C');
$pdf->Cell(18.75, 8, "Third", 1, 0, 'C');

$pdf->SetXY($startX_even, $startY_even + 16);
$pdf->SetFont('Arial', '', 10);

$even_theorySubjects = [];
$even_practicalSubjects = [];
$uniqueCodes = [];

foreach ($even_teaching_data as $row) {
    $code = strtoupper(trim($row['subcode'] ?? ''));
    if ($code && !in_array($code, $uniqueCodes)) {
        $details = $this->get_subject_details($code);
        $subject_code = $details['subject_code'] ?? $code;
        $type = strtolower($details['type'] ?? 'theory');

        if (in_array($subject_code, $a1_subject_codes_even)) {
            if ($type === 'lab' || $type === 'project') {
                $even_practicalSubjects[] = $subject_code;
            } else {
                $even_theorySubjects[] = $subject_code;
            }
            $uniqueCodes[] = $code; 
        }
    }
}


$even_theorySubjects = array_unique($even_theorySubjects);
$even_practicalSubjects = array_unique($even_practicalSubjects);


foreach ($even_theorySubjects as $code) {
    $coeDates = $this->get_coe_entry_dates_theory($username, $code, $year);

    $pdf->Cell(20, 8, $code, 1);
    $pdf->Cell(40, 8, "", 1);
    $pdf->Cell(40, 8, "", 1);
    $pdf->Cell(35, 8, "", 1);
    $pdf->Cell(18.75, 8, $coeDates['1'] ?: 'N/A', 1);
    $pdf->Cell(18.75, 8, $coeDates['2'] ?: 'N/A', 1);
    $pdf->Cell(18.75, 8, $coeDates['3'] ?: 'N/A', 1);
    $pdf->Ln();
}

// -------------------- Practical Section --------------------
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Lab Courses / Project work Phase I or II:", 0, 1, 'L');

$pdf->Cell(35, 8, "Subject", 1, 0, 'C');
$pdf->Cell(45, 8, "Logbook updated?", 1, 0, 'C');
$pdf->Cell(45, 8, "Observation/Record", 1, 0, 'C');
$pdf->Cell(25, 8, "Model Test", 1, 0, 'C');
$pdf->Cell(40, 8, "COE Web Portal entry", 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);

foreach ($even_practicalSubjects as $code) {
    $coeDates = $this->get_coe_entry_dates_lab($username, $code, $year);
    $coeEntryDate = $coeDates['first_entry'] ?? 'N/A'; 

    $pdf->Cell(35, 8, $code, 1);
    $pdf->Cell(45, 8, "", 1);
    $pdf->Cell(45, 8, "", 1);
    $pdf->Cell(25, 8, "", 1);
    $pdf->Cell(40, 8, $coeEntryDate, 1);  
    $pdf->Ln();
}


// ====================================
// A3 – e-learning content development
// ====================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A3 - e-learning content development", 0, 1, 'L');


$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(100, 8, "Details", 1, 0, 'C');
$pdf->Cell(30, 8, "Max. Marks", 1, 0, 'C');
$pdf->Cell(60, 8, "Description", 1, 1, 'C');


$pdf->SetFont('Arial', '', 10);
$a3_items = [
    "1.Quality of the Content" => 10,
    "2.Topic-wise summary" => 5,
    "3.Self assessment" => 5
];

foreach ($a3_items as $item => $marks) {
    $pdf->Cell(100, 8, $item, 1);
    $pdf->Cell(30, 8, $marks, 1, 0, 'C');
    $pdf->Cell(60, 8, '', 1, 1);
}

// Even Semester Section
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A4 - UG / PG Project Guidance phase 1 / internally funded project (EVEN Semester):", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 8, "SL No.", 1, 0, 'C');
$pdf->Cell(70, 8, "Title", 1, 0, 'C');
$pdf->Cell(40, 8, "PG/Internal", 1, 0, 'C');
$pdf->Cell(65, 8, "Outcome - conf / paper etc", 1, 1, 'C');

$evenSemesterData = $this->get_project_guidance_data($username, 'even', $year);

$pdf->SetFont('Arial', '', 10);
$sl = 1;
if (!empty($evenSemesterData)) {
    foreach ($evenSemesterData as $row) {
        $pdf->Cell(15, 8, $sl++, 1);
        $pdf->Cell(70, 8, $row['title'] ?? '', 1);
        $pdf->Cell(40, 8, $row['type'] ?? '', 1);
        $pdf->Cell(65, 8, $row['outcome'] ?? '', 1, 1);
    }
} else {
    for ($i = 1; $i <= 4; $i++) {
        $pdf->Cell(15, 8, $i, 1);
        $pdf->Cell(70, 8, '', 1);
        $pdf->Cell(40, 8, '', 1);
        $pdf->Cell(65, 8, '', 1, 1);
    }
}

// Description Footer
$pdf->Ln(5);
$pdf->SetFont('Arial', 'I', 10);
$pdf->MultiCell(0, 6, "Guiding UG / PG project : 3 marks / 4 marks per project respectively\nFor completed Internally Funded student project : 3 marks per project", 0, 'L');




// ============== A5 – Student Support (Even Semester Updated) ==============
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A5 - Identifying weak students, counseling and conducting special classes for them after the tests", 0, 1, 'L');

// Fetch Even Semester Teaching Data
$even_teaching_data = $this->get_even_sem_teaching_load($year, $username);

// Get unique theory subject codes (max 2)
$subjectCodes = [];
foreach ($even_teaching_data as $row) {
    $code = strtoupper(trim($row['subcode'] ?? ''));
    $details = $this->get_subject_details($code);
    $type = strtolower($details['type'] ?? 'theory');

    if ($type === 'theory' && !in_array($code, $subjectCodes)) {
        $subjectCodes[] = $code;
    }

    if (count($subjectCodes) >= 2) {
        break;
    }
}

$subject1Code = $subjectCodes[0] ?? '';
$subject2Code = $subjectCodes[1] ?? '';

$sem1 = '';
$sem2 = '';

foreach ($even_teaching_data as $row) {
    if ($row['subcode'] === $subject1Code && $sem1 === '') {
        $sem1 = $row['sem'] ?? '';
    }
    if ($row['subcode'] === $subject2Code && $sem2 === '') {
        $sem2 = $row['sem'] ?? '';
    }
}

// === Fetch A5 Weak Students Data from DB ===
$data = [
    $subject1Code => ['num_students' => '-', 'num_hours' => '-'],
    $subject2Code => ['num_students' => '-', 'num_hours' => '-']
];

foreach ([$subject1Code, $subject2Code] as $code) {
    if (!$code) continue;

    $this->db->where('staff_id', $username);
   $this->db->where('year', $year);
$this->db->where('semester_type', 'even');

    $this->db->where('subject_code', $code);
    $query = $this->db->get('a5_weak_students');
    $row = $query->row_array();

    if ($row) {
        $data[$code]['num_students'] = $row['num_students'];
        $data[$code]['num_hours'] = $row['num_hours'];
    }
}

// === Print Table ===
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(63.33, 8, '', 1, 0, 'C');
$pdf->Cell(63.33, 8, $subject1Code ?: '-', 1, 0, 'C');
$pdf->Cell(63.33, 8, $subject2Code ?: '-', 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);

$pdf->Cell(63.33, 8, 'Semester', 1);
$pdf->Cell(63.33, 8, $sem1 ?: '-', 1);
$pdf->Cell(63.33, 8, $sem2 ?: '-', 1);
$pdf->Ln();

$pdf->Cell(63.33, 8, 'No. of Students', 1);
$pdf->Cell(63.33, 8, $data[$subject1Code]['num_students'], 1);
$pdf->Cell(63.33, 8, $data[$subject2Code]['num_students'], 1);
$pdf->Ln();

$pdf->Cell(63.33, 8, 'No. of hours of classes', 1);
$pdf->Cell(63.33, 8, $data[$subject1Code]['num_hours'], 1);
$pdf->Cell(63.33, 8, $data[$subject2Code]['num_hours'], 1);
$pdf->Ln();


// ================================
// A6 – Results in University Exams
// ================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A6 - Results in University Exams (Only Theory Subjects) - Pass %", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(40, 8, "", 1, 0, 'C');
$pdf->Cell(40, 8, "Code", 1, 0, 'C');
$pdf->Cell(70, 8, "Title", 1, 0, 'C');
$pdf->Cell(40, 8, "Pass %", 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$evenCounter = 1;

foreach ($even_theorySubjects as $code) {
    $details = $this->get_subject_details($code);
    $subject_code = $details['subject_code'] ?? trim($code);
    $subject_title = $details['subject_name'] ?? '(Title Not Found)';

    try {
        $pass_data = $this->get_pass_percentage($subject_code, $username, $year);
        $total = $pass_data['total'] ?? 0;
        $passed = $pass_data['passed'] ?? 0;
        $percentage = $pass_data['percentage'] ?? 0;

       
        $pass_display = $total > 0 ? "{$percentage}%" : "N/A";
    } catch (Exception $e) {
        $pass_display = "Error";
    }

    $pdf->Cell(40, 8, "Subject $evenCounter", 1);
    $pdf->Cell(40, 8, $subject_code, 1);
    $pdf->Cell(70, 8, $subject_title, 1);
    $pdf->Cell(40, 8, $pass_display, 1);
    $pdf->Ln();

    $evenCounter++;
}
// ================================
// A7 – Winning in International / National Competitions:
// ================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A7 - Winning in International / National Competitions:", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(40, 10, "Level", 1, 0, 'C');
$pdf->Cell(80, 10, "Name of the Competition", 1, 0, 'C');
$pdf->MultiCell(70, 5, "Present Status\n(Won / progressed to next level)", 1, 'C');

$pdf->SetFont('Arial', '', 10);

$levels = [
    'International' => 'International',
    'National / Regional' => 'National',
];

foreach ($levels as $displayName => $dbLevel) {

     $this->db->where('staff_id', $username);
    $this->db->where('year', $year);
    $this->db->where('semester_type', 'even'); 
    $this->db->where('level', $dbLevel);

    $query = $this->db->get('a7_competitions');
    $rows = $query->result_array();
    
}


    $this->db->where('level', $dbLevel);
    $query = $this->db->get('a7_competitions');
    $rows = $query->result_array();

    if (empty($rows)) {
        // Show empty row if no data for this level
        $pdf->Cell(40, 10, $displayName, 1, 0, 'C');
        $pdf->Cell(80, 10, '-', 1, 0, 'C');
        $pdf->Cell(70, 10, '-', 1, 1, 'C');
    } else {
        foreach ($rows as $row) {
            $x = $pdf->GetX();
            $y = $pdf->GetY();

            $lineHeight = 6;

            $competition = $row['competition_name'];
            $status = $row['status'];

            // Level
            $pdf->MultiCell(40, $lineHeight, $displayName, 1, 'C');
            $h1 = $pdf->GetY() - $y;

            // Name of Competition
            $pdf->SetXY($x + 40, $y);
            $pdf->MultiCell(80, $lineHeight, $competition, 1, 'L');
            $h2 = $pdf->GetY() - $y;

            // Present Status
            $pdf->SetXY($x + 120, $y);
            $pdf->MultiCell(70, $lineHeight, $status, 1, 'L');
            $h3 = $pdf->GetY() - $y;

            $maxHeight = max($h1, $h2, $h3);

            if ($h1 < $maxHeight) {
                $pdf->SetXY($x, $y + $h1);
                $pdf->Cell(40, $maxHeight - $h1, '', 1);
            }
            if ($h2 < $maxHeight) {
                $pdf->SetXY($x + 40, $y + $h2);
                $pdf->Cell(80, $maxHeight - $h2, '', 1);
            }
            if ($h3 < $maxHeight) {
                $pdf->SetXY($x + 120, $y + $h3);
                $pdf->Cell(70, $maxHeight - $h3, '', 1);
            }

            $pdf->SetY($y + $maxHeight);
        }
    }




// ================================
// NEW PAGE for Part B: Research Activities
// ================================
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Part B. Involvement of faculty in research related activities", 0, 1, 'C');
$pdf->Ln(5);

// ================================
// B1 - Research Guidance (M.S./PhD)
// ================================
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B1 - Research Guidance (M.S. / PhD.)", 0, 1, 'L');


$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(30, 8, "Scholar", 1, 0, 'C');
$pdf->Cell(60, 8, "Project / Title of the Research", 1, 0, 'C');
$pdf->Cell(25, 8, "Since when", 1, 0, 'C');
$pdf->Cell(30, 8, "Full Time / Part Time", 1, 0, 'C');
$pdf->Cell(45, 8, "Status update", 1, 1, 'C');


$this->db->select('register_no, title, year, mode, status');
$this->db->from('research_guidance');
$this->db->where('staffid', $username);
$query = $this->db->get();

$pdf->SetFont('Arial', '', 9);

if ($query->num_rows() > 0) {
    foreach ($query->result() as $row) {
        $pdf->Cell(30, 8, $row->register_no, 1);
        $pdf->Cell(60, 8, $row->title, 1);
        $pdf->Cell(25, 8, $row->year, 1);
        $pdf->Cell(30, 8, $row->mode, 1);
        $pdf->Cell(45, 8, $row->status, 1, 1);
    }
} else {
    
    $pdf->Cell(190, 8, "No data found", 1, 1, 'C');
}


// ==========================
// B2 - Research Output
// ==========================
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B2 - Research Output", 0, 1, 'L');

$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 5,
    "List research output and identify nature of classification\n" .
    "Classification as Patent / Intl. Journal Paper / National Journal Paper / Intl Conf paper etc.\n" .
    "(Please mention only published papers. Do not include accepted papers)\n" .
    "Please attach the 1st page of the published paper as proof.",
    0, 'L');
$pdf->Ln(2);

// Table headers
$headers = [
    "Title of paper / patent",
    "Authors",
    "Journal / Conference name\n(Month & Year)",
    "Classification",
    "Index (Clarivate/TR/WoS/Scopus)",
    "Q1/Q2/Q3/Q4"
];
$widths = [50, 35, 45, 25, 35, 15];
$lineHeight = 5;
$maxLines = 3;
$cellHeight = $lineHeight * $maxLines;

$pdf->SetFont('Arial', 'B', 9);
for ($i = 0; $i < count($headers); $i++) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->Rect($x, $y, $widths[$i], $cellHeight);
    $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
    $pdf->SetXY($x + $widths[$i], $y);
}
$pdf->Ln($cellHeight);

// DB query and filtering logic
$this->db->select("
    a.article_id, a.title, a.article_type, a.indexed, a.quartiles AS quartile,
    a.month, a.year, a.journal_type,
    auth.pname, auth.type, auth.author_order
");
$this->db->from('research_publications_articles a');
$this->db->join('research_publications_authors auth', 'a.article_id = auth.article_id');
$this->db->where('a.year', $year);
$this->db->where('auth.employee_code', $username);
$this->db->order_by('a.article_id, auth.author_order');
$result = $this->db->get()->result_array();

// Group data
$grouped = [];
foreach ($result as $row) {
    $aid = $row['article_id'];
    if (!isset($grouped[$aid])) {
        $grouped[$aid] = [
            'article_id' => $aid,
            'title' => $row['title'],
            'article_type' => $row['article_type'],
            'indexed' => $row['indexed'],
            'quartile' => $row['quartile'],
            'month' => $row['month'],
            'year' => $row['year'],
            'journal_type' => $row['journal_type'],
            'authors' => [],
            'types' => []
        ];
    }
    $grouped[$aid]['authors'][$row['author_order']] = $row['pname'];
    $grouped[$aid]['types'][] = $row['type'];
}

// Write rows
$pdf->SetFont('Arial', '', 9);
$fixedRowHeight = 45;
$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 10;
$breakThreshold = $pageHeight - $bottomMargin;
$hasData = false;

foreach ($grouped as $article) {
    $uniqueTypes = array_unique($article['types']);
    if (!(count($uniqueTypes) === 1 && $uniqueTypes[0] === 'faculty')) {
        continue; // Only show faculty-only publications
    }

    $hasData = true;
    $authors = implode(', ', $article['authors']);
    $monthName = date('F', mktime(0, 0, 0, (int)$article['month'], 10));
    $journalInfo = $article['journal_type'] . ', ' . $monthName . ' ' . $article['year'];

    $values = [
        "{$article['title']} (ID: {$article['article_id']})",
        $authors,
        $journalInfo,
        ucfirst($article['article_type']),
        $article['indexed'],
        $quartile = strtoupper($article['quartile'] ?? '')
    ];

    if ($pdf->GetY() + $fixedRowHeight > $breakThreshold) {
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 9);
        for ($i = 0; $i < count($headers); $i++) {
            $x = $pdf->GetX();
            $y = $pdf->GetY();
            $pdf->Rect($x, $y, $widths[$i], $cellHeight);
            $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
            $pdf->SetXY($x + $widths[$i], $y);
        }
        $pdf->Ln($cellHeight);
        $pdf->SetFont('Arial', '', 9);
    }

    $startX = $pdf->GetX();
    $startY = $pdf->GetY();
    for ($i = 0; $i < count($values); $i++) {
        $pdf->SetXY($startX, $startY);
        $pdf->MultiCell($widths[$i], $lineHeight, $values[$i], 0, 'L');
        $pdf->Rect($startX, $startY, $widths[$i], $fixedRowHeight);
        $startX += $widths[$i];
    }
    $pdf->SetXY($pdf->GetX(), $startY + $fixedRowHeight);
}

// No data fallback
if (!$hasData) {
    $pdf->Cell(array_sum($widths), 10, 'No Research Output Data Found.', 1, 1, 'C');
}


// ==========================
// B3 - Motivating Students to Do Research
// ==========================
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B3 - Motivating students to do research", 0, 1, 'L');

// Table headers
$headersB3 = [
    "Team\nNo.",
    "Title of project done by\nstudents group UG / PG",
    "Research outcome as\nJournal / Conference Publication",
    "Listed in Clarivate Analytics / TR / WoS / Scopus index\nfor journals & Conference",
    "Whether it is\nQ1 / Q2 / Q3 / Q4"
];
$widthsB3 = [20, 55, 45, 50, 25];
$lineHeight = 5;
$maxLines = 3;
$cellHeight = $lineHeight * $maxLines;

// Draw table header
$pdf->SetFont('Arial', 'B', 9);
for ($i = 0; $i < count($headersB3); $i++) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->Rect($x, $y, $widthsB3[$i], $cellHeight);
    $pdf->MultiCell($widthsB3[$i], $lineHeight, $headersB3[$i], 0, 'C');
    $pdf->SetXY($x + $widthsB3[$i], $y);
}
$pdf->Ln($cellHeight);

// Use updated query logic (from HTML)
$this->db->distinct();
$this->db->select("
    a.article_id, 
    a.title, 
    a.article_type, 
    a.indexed, 
    a.quartiles AS quartile,
    a.journal_type, 
    a.month, 
    a.year,
    GROUP_CONCAT(auth.pname ORDER BY auth.author_order SEPARATOR ', ') AS authors
");
$this->db->from('research_publications_articles a');
$this->db->join('research_publications_authors auth', 'a.article_id = auth.article_id');
$this->db->where('a.year', $year);
$this->db->where('auth.employee_code', $username);
$this->db->where("EXISTS (
    SELECT 1 FROM research_publications_authors s 
    WHERE s.article_id = a.article_id 
      AND s.type = 'student' 
      AND (
          s.institution != 'other indian' 
          OR s.institution = 'Sri Sivasubramaniya Nadar College of Engineering'
      )
)", NULL, FALSE);
$this->db->group_by('a.article_id');
$this->db->order_by('a.year', 'DESC');

$queryB3 = $this->db->get();

$pdf->SetFont('Arial', '', 9);
$teamNo = 1;
$fixedRowHeight = 45;
$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 10;
$breakThreshold = $pageHeight - $bottomMargin;

if ($queryB3->num_rows() > 0) {
    foreach ($queryB3->result_array() as $row) {
        $values = [
            $teamNo++,
            ($row['title'] ?? '') . " (ID: " . $row['article_id'] . ")",
            ucfirst($row['article_type'] ?? ''),
            $row['indexed'] ?? '',
            strtoupper($row['quartile'] ?? '')
        ];

        // Page break check
        if ($pdf->GetY() + $fixedRowHeight > $breakThreshold) {
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 9);
            for ($i = 0; $i < count($headersB3); $i++) {
                $x = $pdf->GetX();
                $y = $pdf->GetY();
                $pdf->Rect($x, $y, $widthsB3[$i], $cellHeight);
                $pdf->MultiCell($widthsB3[$i], $lineHeight, $headersB3[$i], 0, 'C');
                $pdf->SetXY($x + $widthsB3[$i], $y);
            }
            $pdf->Ln($cellHeight);
            $pdf->SetFont('Arial', '', 9);
        }

        // Draw row
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();
        for ($i = 0; $i < count($values); $i++) {
            $pdf->SetXY($startX, $startY);
            $pdf->MultiCell($widthsB3[$i], $lineHeight, $values[$i], 0, 'L');
            $pdf->Rect($startX, $startY, $widthsB3[$i], $fixedRowHeight);
            $startX += $widthsB3[$i];
        }

        $pdf->SetXY($pdf->GetX(), $startY + $fixedRowHeight);
    }
} else {
    // No data row
    $pdf->Cell(array_sum($widthsB3), 10, 'No Student Research Projects Found.', 1, 1, 'C');
}

$pdf->Ln(10);


// ================================
// B4 - Conferences Organized/MMTTP attended
// ================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B4 - Conferences Organized / MMTTP attended:", 0, 1, 'L');

$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 5,
    "List the event organized. Classify as Intl Conf / Natl Conf / FDP / STTP / WS etc / Malaviya Mission Teacher Training Program attended",
    0, 'L');
$pdf->Ln(3);


$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(70, 8, "Event name", 1, 0, 'C');
$pdf->Cell(30, 8, "Date of event", 1, 0, 'C');
$pdf->Cell(50, 8, "Organizer / Member of Org Team", 1, 0, 'C');
$pdf->Cell(40, 8, "Classification", 1, 1, 'C');

// ================================
// Fetch data from DB
// ================================
$this->db->select('event, from_date, to_date, organizer, classification');
$this->db->from('conference_organized');
$this->db->where('staffid', $username);
$this->db->where('YEAR(from_date)', $year);
$this->db->order_by('from_date', 'ASC');

$queryB4 = $this->db->get();

$pdf->SetFont('Arial', '', 9);

if ($queryB4->num_rows() > 0) {
    foreach ($queryB4->result_array() as $row) {
        $event = $row['event'] ?? '';
        $from = $row['from_date'] ? date('d-m-Y', strtotime($row['from_date'])) : '';
        $to = $row['to_date'] ? date('d-m-Y', strtotime($row['to_date'])) : '';
        $dateRange = ($from && $to && $from !== $to) ? "$from to $to" : $from;
        $organizer = $row['organizer'] ?? '';
        $class = $row['classification'] ?? '';

        $pdf->Cell(70, 8, $event, 1, 0);
        $pdf->Cell(30, 8, $dateRange, 1, 0);
        $pdf->Cell(50, 8, $organizer, 1, 0);
        $pdf->Cell(40, 8, $class, 1, 1);
    }
} else {
    $pdf->Cell(190, 8, "No data found", 1, 1, 'C');
}


// ================================
// B5 - Citations and h-index
// ================================
/*$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B5 - Citations and h-index:", 0, 1, 'L');

// Table Header
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(80, 8, "Event name", 1, 0, 'C');
$pdf->Cell(55, 8, "Number", 1, 0, 'C');
$pdf->Cell(55, 8, "Marks", 1, 1, 'C');


$this->db->select('total_citations, hindex');
$this->db->from('citations_hindex');
$this->db->where('staffid', $username);
$this->db->where('YEAR(current_date)', $year);
$this->db->limit(1);
$queryB5 = $this->db->get();

$pdf->SetFont('Arial', '', 10);

if ($queryB5->num_rows() > 0) {
    $row = $queryB5->row_array();

    $metrics = [
        "Total No. of citations"         => $row['total_citations'] ?? '',
        "h-index"                        => $row['hindex'] ?? '',
        "Citations in the current Year" => $row['current_date'] ?? ''
    ];

    foreach ($metrics as $label => $value) {
        $pdf->Cell(80, 8, $label, 1, 0);     
        $pdf->Cell(55, 8, $value, 1, 0);     
        $pdf->Cell(55, 8, "", 1, 1);         
    }
} else {
    $pdf->Cell(190, 8, "No data found", 1, 1, 'C');
}*/



/*// ================================
// B6 - Funded Projects
// ================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B6 - Funded Projects", 0, 1, 'L');


$headersB6 = ["Project name", "Funding agency", "Period", "Amount in Rs.", "P1 / Co-PI", "Status"];
$widthsB6  = [55, 35, 25, 30, 25, 20];
$lineHeight = 5;
$cellHeight = 8;
$fixedRowHeight = 45; 


$pdf->SetFont('Arial', 'B', 8);
for ($i = 0; $i < count($headersB6); $i++) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->Rect($x, $y, $widthsB6[$i], $cellHeight);
    $pdf->MultiCell($widthsB6[$i], $lineHeight, $headersB6[$i], 0, 'C');
    $pdf->SetXY($x + $widthsB6[$i], $y);
}
$pdf->Ln($cellHeight);


$this->db->select('fp.project_name, fp.funding_agency, fp.funded_from, fp.funded_to, fp.amount_rs, fp.current_status, fpf.role');
$this->db->from('funded_projects fp');
$this->db->join('funded_project_faculty fpf', 'fp.project_id = fpf.project_id');
$this->db->where('fp.staffid', $username);
$this->db->where('YEAR(fp.date)', $year); 
$this->db->order_by('fp.funded_from', 'DESC');
$queryB6 = $this->db->get();


$pdf->SetFont('Arial', '', 9);


$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 10;
$breakThreshold = $pageHeight - $bottomMargin;

if ($queryB6->num_rows() > 0) {
    foreach ($queryB6->result_array() as $row) {
        
        $period = '';
        if (!empty($row['funded_from']) && !empty($row['funded_to'])) {
            $period = date('Y', strtotime($row['funded_from'])) . ' - ' . date('Y', strtotime($row['funded_to']));
        }

        $values = [
            $row['project_name'],
            $row['funding_agency'],
            $period,
            number_format($row['amount_rs']),
            $row['role'],
            $row['current_status']
        ];

        
        if ($pdf->GetY() + $fixedRowHeight > $breakThreshold) {
            $pdf->AddPage();

            
            $pdf->SetFont('Arial', 'B', 8);
            for ($i = 0; $i < count($headersB6); $i++) {
                $x = $pdf->GetX();
                $y = $pdf->GetY();
                $pdf->Rect($x, $y, $widthsB6[$i], $cellHeight);
                $pdf->MultiCell($widthsB6[$i], $lineHeight, $headersB6[$i], 0, 'C');
                $pdf->SetXY($x + $widthsB6[$i], $y);
            }
            $pdf->Ln($cellHeight);
            $pdf->SetFont('Arial', '', 9);
        }

        
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();

        for ($i = 0; $i < count($values); $i++) {
            $pdf->SetXY($startX, $startY);
            $pdf->MultiCell($widthsB6[$i], $lineHeight, $values[$i], 0, 'L');
            $pdf->Rect($startX, $startY, $widthsB6[$i], $fixedRowHeight);
            $startX += $widthsB6[$i];
        }

        $pdf->SetXY($pdf->GetX(), $startY + $fixedRowHeight);
    }
} else {
    $pdf->Cell(array_sum($widthsB6), 8, "No data found", 1, 1, 'C');
}




// ================================
//  - Consultancy / Testing / Training
// ================================
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B7 - Consultancy / Testing / Training (earning revenue)", 0, 1, 'L');


$headersB7 = [
    "Title of consultancy Project",
    "Funding agency",
    "Period",
    "Amount in Rs.",
    "Names of all faculty involved"
];
$widthsB7 = [60, 35, 25, 30, 40];
$lineHeight = 5;
$cellHeight = 8;
$fixedRowHeight = 40; 


$pdf->SetFont('Arial', 'B', 8);
for ($i = 0; $i < count($headersB7); $i++) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->Rect($x, $y, $widthsB7[$i], $cellHeight);
    $pdf->MultiCell($widthsB7[$i], $lineHeight, $headersB7[$i], 0, 'C');
    $pdf->SetXY($x + $widthsB7[$i], $y);
}
$pdf->Ln($cellHeight);


$this->db->select('project_title, company, duration_from, duration_to, Total_sactioned_amount, used_ssn_faculty');
$this->db->from('consultancy_form_details');
$this->db->where('staffid', $username);
$this->db->where('YEAR(date)', $year); 

$this->db->order_by('duration_from', 'DESC');
$queryB7 = $this->db->get();


$pdf->SetFont('Arial', '', 9);


$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 10;
$breakThreshold = $pageHeight - $bottomMargin;

if ($queryB7->num_rows() > 0) {
    foreach ($queryB7->result_array() as $row) {
        $period = '';
        if (!empty($row['duration_from']) && !empty($row['duration_to'])) {
            $period = date('Y', strtotime($row['duration_from'])) . ' - ' . date('Y', strtotime($row['duration_to']));
        }

        $values = [
            $row['project_title'],
            $row['company'],
            $period,
            number_format($row['Total_sactioned_amount']),
            $row['used_ssn_faculty']
        ];

       
        if ($pdf->GetY() + $fixedRowHeight > $breakThreshold) {
            $pdf->AddPage();

           
            $pdf->SetFont('Arial', 'B', 8);
            for ($i = 0; $i < count($headersB7); $i++) {
                $x = $pdf->GetX();
                $y = $pdf->GetY();
                $pdf->Rect($x, $y, $widthsB7[$i], $cellHeight);
                $pdf->MultiCell($widthsB7[$i], $lineHeight, $headersB7[$i], 0, 'C');
                $pdf->SetXY($x + $widthsB7[$i], $y);
            }
            $pdf->Ln($cellHeight);
            $pdf->SetFont('Arial', '', 9);
        }

        
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();

        for ($i = 0; $i < count($values); $i++) {
            $pdf->SetXY($startX, $startY);
            $pdf->MultiCell($widthsB7[$i], $lineHeight, $values[$i], 0, 'L');
            $pdf->Rect($startX, $startY, $widthsB7[$i], $fixedRowHeight);
            $startX += $widthsB7[$i];
        }

        $pdf->SetXY($pdf->GetX(), $startY + $fixedRowHeight);
    }
} else {
    $pdf->Cell(array_sum($widthsB7), 8, "No data found", 1, 1, 'C');
}


//============PART-C=====================

 // Query to get number of students mentored
    $query = $this->db->query("
        SELECT COUNT(DISTINCT mr.register_no) AS num_students_mentored
        FROM mentor_report mr
        JOIN student_course_registration scr 
          ON mr.register_no = scr.register_no AND mr.semester = scr.semester
        JOIN sublink s 
          ON scr.subject_code = s.subcode
        WHERE mr.mentor = ?
          AND YEAR(scr.registration_date) = ?
    ", [$username, $year]);

    $row = $query->row();
    $num_students = $row ? $row->num_students_mentored : 0;

    // ================================
    // Part C
    // ================================
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 8, "Part C. Activities relating to institution building", 0, 1, 'C');
    $pdf->Ln(8);

    // ================================
    // C1 - Mentoring / Counseling
    // ================================
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, "C1 Mentoring / Counseling", 0, 1, 'L');
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(60, 8, "No. of students mentored:", 0, 0);
    $pdf->Cell(50, 8, $num_students, 0, 1);
    $pdf->Ln(8);
// ================================
// C2 - Departmental Activities
// ================================
// Since $username is staff_id directly
$staff_id = $username;

// Fetch C2 departmental activities inline (no separate function)
$c2_query = $this->db->query("
    SELECT activity, mode
    FROM c2_departmental_activities
    WHERE staff_id = ? AND YEAR(created_at) = ?
", [$staff_id, $year]);

$c2_activities = $c2_query->result();

// ================================
// C2 - Departmental Activities
// ================================
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "C2 Involvement in Departmental Activities (Refer to Annexure 1)", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 8, "St. No.", 1, 0, 'C');
$pdf->Cell(100, 8, "Activity Description from Annexure 1", 1, 0, 'C');
$pdf->Cell(70, 8, "Whether done alone or with others", 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);

if (!empty($c2_activities)) {
    $i = 1;
    foreach ($c2_activities as $activity) {
        $pdf->Cell(15, 8, $i, 1, 0, 'C');
        $pdf->Cell(100, 8, $activity->activity, 1);
        $pdf->Cell(70, 8, $activity->mode, 1, 1);
        $i++;
    }

    // Fill empty rows if less than 5
    for (; $i <= 5; $i++) {
        $pdf->Cell(15, 8, $i, 1, 0, 'C');
        $pdf->Cell(100, 8, "", 1);
        $pdf->Cell(70, 8, "", 1, 1);
    }
} else {
    // No data found - show empty 5 rows
    for ($i = 1; $i <= 5; $i++) {
        $pdf->Cell(15, 8, $i, 1, 0, 'C');
        $pdf->Cell(100, 8, "", 1);
        $pdf->Cell(70, 8, "", 1, 1);
    }
}

$pdf->Ln(8);



$staff_id = $username;


$c3_query = $this->db->query("
    SELECT activity, role
    FROM c3_institutional_activities
    WHERE staff_id = ? AND year = ?
", [$staff_id, $year]);

$c3_activities = $c3_query->result();

// ================================
// C3 - Institution Building Activity
// ================================
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "C3 Involvement in Institution Building Activity (Refer to Annexure 1)", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 8, "St. No.", 1, 0, 'C');
$pdf->Cell(100, 8, "Activity Description from Annexure 1", 1, 0, 'C');
$pdf->Cell(70, 8, "Whether done alone or with others", 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);

if (!empty($c3_activities)) {
    $i = 1;
    foreach ($c3_activities as $activity) {
        $pdf->Cell(15, 8, $i, 1, 0, 'C');
        $pdf->Cell(100, 8, $activity->activity, 1);
        $pdf->Cell(70, 8, $activity->role, 1, 1);
        $i++;
    }

    // Fill empty rows if less than 5
    for (; $i <= 5; $i++) {
        $pdf->Cell(15, 8, $i, 1, 0, 'C');
        $pdf->Cell(100, 8, "", 1);
        $pdf->Cell(70, 8, "", 1, 1);
    }
} else {
    // No data - show empty 5 rows
    for ($i = 1; $i <= 5; $i++) {
        $pdf->Cell(15, 8, $i, 1, 0, 'C');
        $pdf->Cell(100, 8, "", 1);
        $pdf->Cell(70, 8, "", 1, 1);
    }
}

$pdf->Ln(8);
// ================================
// Part D - Student Feedback (Fixed)
// ================================
ob_start(); // Prevent premature output

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Part D. Student Feedback (Round off to two decimals)", 0, 1, 'C');
$pdf->Ln(5);

function renderStudentFeedback($pdf, $odd_data, $even_data) {
    $odd_avg = 0;
    $odd_count = 0;
    $odd_total = 0;

    if (!empty($odd_data)) {
        foreach ($odd_data as $feedback) {
            if (is_numeric($feedback->score) && $feedback->score >= 0 && $feedback->score <= 100) {
                $odd_total += $feedback->score;
                $odd_count++;
            }
        }
        $odd_avg = ($odd_count > 0) ? round($odd_total / $odd_count, 2) : 0;
    }

    $even_avg = 0;
    $even_count = 0;
    $even_total = 0;

    if (!empty($even_data)) {
        foreach ($even_data as $feedback) {
            if (is_numeric($feedback->score) && $feedback->score >= 0 && $feedback->score <= 100) {
                $even_total += $feedback->score;
                $even_count++;
            }
        }
        $even_avg = ($even_count > 0) ? round($even_total / $even_count, 2) : 0;
    }

    $grand_count = $odd_count + $even_count;
    $grand_total = $odd_total + $even_total;
    $grand_avg = ($grand_count > 0) ? round($grand_total / $grand_count, 2) : 0.00;

    // Table header
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(95, 8, 'Odd Semester', 1, 0, 'C');
    $pdf->Cell(95, 8, 'Even Semester', 1, 1, 'C');

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(47.5, 8, 'Score %', 1, 0, 'C');
    $pdf->Cell(47.5, 8, 'Subject', 1, 0, 'C');
    $pdf->Cell(47.5, 8, 'Score %', 1, 0, 'C');
    $pdf->Cell(47.5, 8, 'Subject', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);
    $shading = false;

    for ($i = 0; $i < 5; $i++) {
        $pdf->SetFillColor($shading ? 240 : 255, $shading ? 240 : 255, $shading ? 240 : 255);
        $shading = !$shading;

        $odd_score = '';
        $odd_subject = '';
        if (isset($odd_data[$i])) {
            $score = $odd_data[$i]->score;
            $odd_subject = $odd_data[$i]->subject_name;
            $odd_score = (is_numeric($score) && $score >= 0 && $score <= 100) ? round($score, 2) : 'INVALID';
        }

        $even_score = '';
        $even_subject = '';
        if (isset($even_data[$i])) {
            $score = $even_data[$i]->score;
            $even_subject = $even_data[$i]->subject_name;
            $even_score = (is_numeric($score) && $score >= 0 && $score <= 100) ? round($score, 2) : 'INVALID';
        }

        $pdf->Cell(47.5, 8, $odd_score, 1, 0, 'C', true);
        $pdf->Cell(47.5, 8, $odd_subject, 1, 0, 'C', true);
        $pdf->Cell(47.5, 8, $even_score, 1, 0, 'C', true);
        $pdf->Cell(47.5, 8, $even_subject, 1, 1, 'C', true);
    }

    // Averages
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(47.5, 8, 'Average', 1, 0, 'R');
    $pdf->Cell(47.5, 8, $odd_avg, 1, 0, 'C');
    $pdf->Cell(47.5, 8, 'Average', 1, 0, 'R');
    $pdf->Cell(47.5, 8, $even_avg, 1, 1, 'C');

    // Grand Average
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(190, 8, 'Grand Average (Odd + Even): ' . $grand_avg, 1, 1, 'C');
    $pdf->Ln(8);
}

// ================================
// Fetch Feedback Data from DB (Fixed)
// ================================
try {
    $academic_year = (int)$year;

    // Odd Semester Query
    $odd_query = $this->db->query(
        "SELECT s.subject_name, sf.score 
         FROM d_student_feedback sf
         JOIN subject s ON sf.subject_code = s.subject_code
         WHERE sf.staff_id = ?
           AND sf.year = ?
           AND sf.semester_type = 'odd'",
        [$staff_id, $academic_year]
    );
    $odd_feedback = $odd_query->result();

    // Even Semester Query
    $even_query = $this->db->query(
        "SELECT s.subject_name, sf.score 
         FROM d_student_feedback sf
         JOIN subject s ON sf.subject_code = s.subject_code
         WHERE sf.staff_id = ?
           AND sf.year = ?
           AND sf.semester_type = 'even'",
        [$staff_id, $academic_year]
    );
    $even_feedback = $even_query->result();
} catch (Exception $e) {
    log_message('error', 'Feedback query failed: ' . $e->getMessage());
    $odd_feedback = [];
    $even_feedback = [];
}

// ================================
// Render Feedback Table
// ================================
if (empty($odd_feedback) && empty($even_feedback)) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 10, 'No feedback data available for academic year ' . $year, 0, 1, 'C');
    $pdf->Ln(10);
} else {
    renderStudentFeedback($pdf, $odd_feedback, $even_feedback);
}

ob_end_clean();

//=====================
//  DECLARATION 
// ================================
$pdf->AddPage();

// DECLARATION Heading
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'DECLARATION', 0, 1, 'C');
$pdf->Ln(5);

// Declaration Text
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 8, "I hereby declare that all the furnished information is true to the best of my knowledge and belief.", 0, 'L');
$pdf->Ln(15);


$pdf->SetFont('Arial', '', 12);
$pdf->Cell(90, 8, 'Date:', 0, 0, 'L');
$pdf->Cell(0, 8, 'Signature of the HoD:', 0, 1, 'R');

$pdf->Ln(15);

return $pdf;
}*/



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
            AND s.sem IN (1, 3, 5, 7,9)
            AND (s.type IS NULL OR s.type <> 0) 
          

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
            (alw.created_by = {$escaped_username})
            AND alw.academic_year = {$escaped_year}
            AND alw.semester_type = {$escaped_semtype}
            AND alw.program NOT IN (1111, 2222)
        
    ";

    $query = $this->db->query($sql);
    return $query->result_array();
}




public function get_subject_details($subject_code)
{
    $subject_code = strtoupper(trim($subject_code)); 
    $this->db->select('subject_code, subject_name, type');
    $this->db->from('subject');
    $this->db->where('subject_code', $subject_code);

    $query = $this->db->get();
    return $query->row_array(); 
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
            s.staffid AS created_by,
            s.markid  -- Added markid to avoid the extra query
        FROM sublink s
        LEFT JOIN program p ON p.program_id = s.program
        LEFT JOIN subject subj ON subj.subject_code = s.subcode
        WHERE s.staffid = {$escaped_username}
            AND s.program NOT IN (1111, 2222)
            AND s.cycle BETWEEN '{$start_date}' AND '{$end_date}'
            AND s.sem IN (2, 4, 6, 8,10)
            AND (s.type IS NULL OR s.type <> 0) 
           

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
            alw.created_by,
            NULL AS markid
        FROM additional_lab_workload alw
        LEFT JOIN program p ON p.program_id = alw.program
        LEFT JOIN subject subj ON subj.subject_code = alw.subject_code
        WHERE 
            (alw.created_by = {$escaped_username})
            AND alw.academic_year = {$escaped_year}
            AND alw.semester_type = {$escaped_semtype}
            AND alw.program NOT IN (1111, 2222)
           
    ";

    $query = $this->db->query($sql);
    return $query->result_array();
}

public function get_staff_details($username)
{
    $this->db->select('staffid, staffname, dept, desg, email');
    $this->db->from('staff');
    $this->db->where('staffid', $username);
    $query = $this->db->get();
    
    if ($query->num_rows() > 0) {
        return $query->row_array();
    }
    
   
    return [
        'staffid' => '',
        'staffname' => '',
        'dept' => '',
        'desg' => '',
        'email' => ''
    ];
}

public function get_coe_entry_dates_theory($staffid, $code, $year)
{
    $tables = ['internal_marks_eg', 'internal_marks_general', 'internal_marks_r2021', 'internal_marks_r2025'];
    $coe_dates = ['1' => '', '2' => '', '3' => '','4' => ''];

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
            if (in_array($cat, ['1', '2', '3','4']) && empty($coe_dates[$cat])) {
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


 
/*public function get_pass_percentage($code, $username, $year)
{
    $subject_code = strtoupper(trim($code));

    if (!preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) return 0;

    $start_date = "{$matches[1]}-07-01";
    $end_date = "{$matches[2]}-06-30";

    // 1. Get mark IDs
    $this->db->reset_query();
    $this->db->select('markid');
    $this->db->from('sublink');
    $this->db->where('subcode', $subject_code);
    $this->db->where('staffid', $username);
    $this->db->where('cycle >=', $start_date);
    $this->db->where('cycle <=', $end_date);
    $markids = array_column($this->db->get()->result_array(), 'markid');
    if (empty($markids)) return 0;

    // 2. Get all register numbers from internal tables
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

    // 3. Filter only active students
    $this->db->reset_query();
    $this->db->select('register_no');
    $this->db->from('student');
    $this->db->where('status', 'active');
    $this->db->where_in('register_no', $register_nos);
    $rows = $this->db->get()->result_array();
    $active_register_nos = array_column($rows, 'register_no');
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
        $this->db->where('registration_date >=', $start_date);
        $this->db->where('registration_date <=', $end_date);
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            if (isset($row['registration_id'])) {
                $registration_ids[$row['registration_id']] = true;
            }
        }
    }
    $registration_ids = array_keys($registration_ids);
    if (empty($registration_ids)) return 0;

    // 5. Define grading and result sets
    $valid_grades = ['o', 'a+', 'a', 'b+', 'b', 'c'];
    $invalid_results = ['absent', 'ab', 'ra', 'f', '', null];

    $appeared_ids = [];
    $passed_ids = [];
    $absent_ids = [];
    $failed_ids = [];

    // 6. Fetch results from mapping tables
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
            if (!isset($row['registration_id']) || !isset($row['result']) || !isset($row['grade'])) {
                continue; // Skip if any expected field is missing
            }

            $regid = $row['registration_id'];

           
            if (isset($appeared_ids[$regid]) || isset($absent_ids[$regid])) {
                continue;
            }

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
}*/
public function get_project_guidance_data($username, $semester, $year)
{
    $this->db->where('staff_id', $username);

    if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        $start_year = $matches[1];
        $end_year = $matches[2];

        $start_date = "{$start_year}-07-01";
        $end_date = "{$end_year}-06-30";

        $this->db->where('year >=', $start_date);
        $this->db->where('year <=', $end_date);
    }

    
    $this->db->where('semester_type', strtolower($semester));

    $query = $this->db->get('a4_project_guidance');
    return $query->result_array();
}


public function getSubjectsByCycle($cycle, $staffid) {
    return $this->db->where('cycle', $cycle)
                    ->where('staffid', $staffid)
                    ->get('sublink')->result();
}
//===============new staff form=======
public function get_staff_details_by_username($username)
{
    return $this->db->where('staffid', $username) 
                    ->get('staff')
                    ->row();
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
            sublink.markid,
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
        $sql .= " AND sublink.sem IN (1, 3, 5, 7, 9)";
    } elseif ($semester_type === 'even') {
        $sql .= " AND sublink.sem IN (2, 4, 6, 8, 10)";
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
            NULL AS markid,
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

    // Group by subject code AND markid to show separate rows for different markids
    $groupedSubjects = [];
    
    foreach ($result as $row) {
        // Create a composite key using subject_code and markid (for sublink) or just subject_code for alw
        if ($row['source'] === 'sublink' && !empty($row['markid'])) {
            $compositeKey = $row['subject_code'] . '_' . $row['markid'];
        } else {
            // For ALW entries without markid, just use subject_code
            $compositeKey = $row['subject_code'] . '_alw_' . uniqid();
        }
        
        if (!isset($groupedSubjects[$compositeKey])) {
            $groupedSubjects[$compositeKey] = [
                'subject_code' => $row['subject_code'],
                'markid' => $row['markid'] ?? null,
                'entries' => [],
                'staffid' => $row['staffid'],
                'source' => $row['source'],
                'subject_details' => $this->get_subject_details($row['subject_code'])
            ];
        }
        
        $groupedSubjects[$compositeKey]['entries'][] = $row;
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

    foreach ($groupedSubjects as $compositeKey => $group) {
        $subject_details = $group['subject_details'];
        $subject_type = $subject_details ? strtolower($subject_details['type']) : 'theory';
        $title = $subject_details['subject_name'] ?? 'N/A';
        $subjectCode = $group['subject_code'];
        $markid = $group['markid'];
        
        // Collect all department-section combinations for this specific markid
        $departmentSections = [];
        foreach ($group['entries'] as $row) {
            $dept = $row['dept'] ?? '';
            $section = $row['section'] ?? '';
            $program = $row['program_id'] ?? '';
            $source = $row['source'];

            if ($source === 'sublink') {
                if (!empty($dept) || !empty($section)) {
                    $deptSection = '';
                    if (!empty($dept)) {
                        $deptSection .= $dept;
                    }
                    if (!empty($section)) {
                        if (!empty($dept)) {
                            $deptSection .= '-';
                        }
                        $deptSection .= $section;
                    }
                    if (!empty($deptSection)) {
                        $departmentSections[] = $deptSection;
                    }
                }
            } else {
                if (!empty($program) || !empty($section)) {
                    $progSection = '';
                    if (!empty($program)) {
                        $progSection .= $program;
                    }
                    if (!empty($section)) {
                        if (!empty($program)) {
                            $progSection .= '-';
                        }
                        $progSection .= $section;
                    }
                    if (!empty($progSection)) {
                        $departmentSections[] = $progSection;
                    }
                }
            }
        }

        // Create subject display with subject code and its department-sections for this markid
        $subjectDisplay = $subjectCode;
        if (!empty($departmentSections)) {
            $uniqueDeptSections = array_unique($departmentSections);
            $subjectDisplay .= " (" . implode(', ', $uniqueDeptSections) . ")";
        }

        // Calculate total attendance for this specific markid
        $total_attendance = 0;
        
        if (!empty($group['entries'])) {
            $start_date = null;
            $end_date = null;
            if (preg_match('/^(\d{4})-(\d{4})$/', $year, $m)) {
                $start_date = "{$m[1]}-07-01";
                $end_date = "{$m[2]}-06-30";
            }

            if ($group['source'] === 'sublink' && $markid) {
                // Try LAB first
                $this->db->reset_query();
                $this->db->select_sum('att')
                         ->from('attendance_lab')
                         ->where('markid', $markid)
                         ->where('subject_code', $subjectCode)
                         ->where('staffid', $group['staffid']);
                $att_lab_row = $this->db->get()->row();
                $att_lab_sum = (float)($att_lab_row->att ?? 0);

                if ($att_lab_sum > 0) {
                    $total_attendance = $att_lab_sum;
                } else {
                    $theory_tables = ['attendance_r2021', 'attendance_general', 'attendance_eg', 'attendance_r2025'];
                    foreach ($theory_tables as $t) {
                        $this->db->reset_query();
                        $this->db->select_sum('att')
                                 ->from($t)
                                 ->where('markid', $markid)
                                 ->where('subject_code', $subjectCode)
                                 ->where('staffid', $group['staffid']);
                        $att_row = $this->db->get()->row();
                        $sum = (float)($att_row->att ?? 0);
                        if ($sum > 0) {
                            $total_attendance = $sum;
                            break;
                        }
                    }
                }
            } elseif ($group['source'] === 'alw') {
                // Sum ALW hours for this group
                foreach ($group['entries'] as $entry) {
                    if (!empty($entry['total_hours'])) {
                        $total_attendance += (float)$entry['total_hours'];
                    }
                }
            }
        }

        // Store for A2 - use the composite key to track separate entries
        if (in_array($subject_type, ['lab', 'project'])) {
            $label = "Practical " . $practicalCount++;
            $practicalSubjects[] = [
                'code' => $subjectCode,
                'staffid' => $group['staffid'],
                'display' => $subjectDisplay,
                'markid' => $markid,
                'composite_key' => $compositeKey,
                'source' => $group['source']
            ];
        } else {
            $label = "Subject " . $subjectCount++;
            $theorySubjects[] = [
                'code' => $subjectCode,
                'staffid' => $group['staffid'],
                'display' => $subjectDisplay,
                'markid' => $markid,
                'composite_key' => $compositeKey,
                'source' => $group['source']
            ];
        }

        $html .= "<tr>
            <td>$label</td>
            <td>$subjectDisplay</td>
            <td>" . htmlspecialchars($title) . "</td>
            <td>$total_attendance</td>
            <td></td>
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
        // Pass markid to the function if needed, or use the existing function
        $coeDates = $this->get_coe_entry_dates_theory($subject['staffid'], $subject['code'], $year);
        $html .= "<tr><td>$codeDisplay</td><td></td><td></td><td></td>
            <td>" . ($coeDates['1'] ?? 'N/A') . "</td>
            <td>" . ($coeDates['2'] ?? 'N/A') . "</td>
            <td>" . ($coeDates['3'] ?? 'N/A') . "</td></tr>";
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
        // Pass markid to the function if needed, or use the existing function
        $entryDates = $this->get_coe_entry_dates_lab($subject['staffid'], $subject['code'], $year);
        $coeFirstEntry = $entryDates['first_entry'] ?? 'N/A';
        $html .= "<tr><td>$codeDisplay</td><td></td><td></td><td></td><td>$coeFirstEntry</td></tr>";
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

    return $html;
}
/*public function getSubjectsByYearSemester($year, $semesterType, $staffid) {
    $yearParts = explode('-', $year);
    $startDate = $yearParts[0] . '-07-01';
    $endDate   = $yearParts[1] . '-06-30';

    // --- Query 1: From sublink ---
    $this->db->select('sublink.subcode, sublink.section, subject.subject_name as title, program.dept');
    $this->db->from('sublink');
    $this->db->join('subject', 'sublink.subcode = subject.subject_code', 'left');
    $this->db->join('program', 'sublink.program = program.program_id', 'left');
    $this->db->where('sublink.staffid', $staffid);
    $this->db->where('sublink.cycle >=', $startDate);
    $this->db->where('sublink.cycle <=', $endDate);
    $this->db->where_not_in('subject.type', ['lab', 'project']); 
    $this->db->where_not_in('sublink.program', ['1111', '2222']);
    $this->db->where('sublink.type <>', 0);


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
    $this->db->where('alw.created_by', $staffid);
    $this->db->where('alw.academic_year', $year);
    $this->db->where('alw.semester_type', $semesterType);
    $this->db->where_not_in('subject.type', ['lab', 'project']); 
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
}*/


// --- Model: Fetch subjects per year, semester, staff, program+section ---
public function getSubjectsByYearSemester($year, $semesterType, $staffid) {
    $yearParts = explode('-', $year);
    $startDate = $yearParts[0] . '-07-01';
    $endDate   = $yearParts[1] . '-06-30';

    // --- First Query: sublink with markid ---
    $this->db->reset_query();
    $this->db->select('sublink.subcode, sublink.section, sublink.program, subject.subject_name as title, program.dept, sublink.markid');
    $this->db->from('sublink');
    $this->db->join('subject', 'sublink.subcode = subject.subject_code', 'left');
    $this->db->join('program', 'sublink.program = program.program_id', 'left');
    $this->db->where('sublink.staffid', $staffid);
    $this->db->where('sublink.cycle >=', $startDate);
    $this->db->where('sublink.cycle <=', $endDate);
    $this->db->where_not_in('subject.type', ['lab','project','Vac']);
    $this->db->where_not_in('sublink.program', ['1111','2222']);
    $this->db->where('sublink.type <>', 0);

    if($semesterType == 'odd') {
        $this->db->where_in('sublink.sem', [1,3,5,7,9]);
    } else {
        $this->db->where_in('sublink.sem', [2,4,6,8,10]);
    }
    $sublinkData = $this->db->get()->result_array();

    // --- Second Query: additional_lab_workload (without markid in SELECT) ---
    $this->db->reset_query();
    $this->db->select('alw.subject_code as subcode, alw.section, alw.program, subject.subject_name as title, program.dept');
    $this->db->from('additional_lab_workload alw');
    $this->db->join('subject','alw.subject_code = subject.subject_code','left');
    $this->db->join('program','alw.program = program.program_id','left');
    $this->db->where('alw.created_by', $staffid);
    $this->db->where('alw.academic_year', $year);
    $this->db->where('alw.semester_type', $semesterType);
    $this->db->where_not_in('subject.type', ['lab','project','Vac']);
    $this->db->where_not_in('alw.program', ['1111','2222']);
    $this->db->where('alw.type <>', 'TCPC_Lab');

    $additionalData = $this->db->get()->result_array();
    
    // Add NULL markid to additionalData in PHP instead of SQL
    foreach ($additionalData as &$row) {
        $row['markid'] = null;
    }

    // Merge unique by subcode+section+program+markid
    $merged = array_merge($sublinkData, $additionalData);
    $unique = [];
    foreach($merged as $row){
        $key = $row['subcode'] . '|' . ($row['section'] ?? '') . '|' . ($row['program'] ?? '') . '|' . ($row['markid'] ?? 'null');
        $unique[$key] = $row;
    }

    return array_values($unique);
}
// --- Model: Get pass percentage per subject+section+program ---
public function get_pass_percentage_data($code, $username, $year, $semesterType, $section = null, $program = null)
{
    $subject_code = strtoupper(trim($code));

    // Force 100% for UGEV301, UGEV302, NCC
    if(in_array($subject_code,['UGEV301','UGEV302'])){
        return ['total'=>1,'appeared'=>1,'passed'=>1,'failed'=>0,'absent'=>0,'percentage'=>100];
    }

    $this->db->reset_query();
    $this->db->select('type')->from('subject')->where('subject_code',$subject_code);
    $subject = $this->db->get()->row();
    if($subject && strtolower($subject->type)=='ncc'){
        return ['total'=>1,'appeared'=>1,'passed'=>1,'failed'=>0,'absent'=>0,'percentage'=>100];
    }

    $yearParts = explode('-', $year);
    $startDate = $yearParts[0].'-07-01';
    $endDate   = $yearParts[1].'-06-30';

    // --- Get markids from sublink & additional_lab_workload ---
    $markids = [];

    $tables = [
        ['table'=>'sublink','code'=>'subcode','staff'=>'staffid','year_filter'=>false],
        ['table'=>'additional_lab_workload','code'=>'subject_code','staff'=>'created_by','year_filter'=>true],
    ];

    foreach($tables as $t){
        $this->db->reset_query();
        $this->db->select('markid')->from($t['table']);
        $this->db->where($t['code'],$subject_code);
        $this->db->where($t['staff'],$username);
        if($t['year_filter']){
            $this->db->where('academic_year',$year);
            $this->db->where('semester_type',$semesterType);
        } else {
            $this->db->where('cycle >=',$startDate);
            $this->db->where('cycle <=',$endDate);
        }
        // Only apply section/program filters if columns exist
        if($section!==null && $this->db->field_exists('section', $t['table'])){
            $this->db->where('section',$section);
        }
        if($program!==null && $this->db->field_exists('program', $t['table'])){
            $this->db->where('program',$program);
        }
        $markids = array_merge($markids,array_column($this->db->get()->result_array(),'markid'));
    }

    $markids = array_unique($markids);
    if(empty($markids)) return 0;

    // --- Get all students from internal tables ---
    $internal_tables = ['internal_marks_eg','internal_marks_general','internal_marks_r2021','internal_marks_r2025'];
    $students = [];
    foreach($internal_tables as $tbl){
        if(!$this->db->table_exists($tbl)) continue;
        $this->db->reset_query();
        $this->db->select('register_no')->distinct()->from($tbl);
        $this->db->where('subject_code',$subject_code);
        $this->db->where_in('markid',$markids);
        foreach($this->db->get()->result_array() as $r){
            $students[$r['register_no']] = true;
        }
    }
    if(empty($students)) return 0;
    $register_nos = array_keys($students);

    // --- Filter only active students ---
    $this->db->reset_query();
    $this->db->select('register_no')->from('student')->where('status','active');
    if($section!==null){
        $this->db->group_start()
                 ->where('section',$section)
                 ->or_where('section_I',$section)
                 ->or_where('section_II',$section)
                 ->group_end();
    }
    $this->db->where_in('register_no',$register_nos);
    $active_registers = array_column($this->db->get()->result_array(),'register_no');
    if(empty($active_registers)) return 0;

    // --- Get registration_ids (no program filter, table doesn't have it) ---
    $registration_tables = ['student_course_registration','student_course_registration_r2021'];
    $registration_ids = [];
    foreach($registration_tables as $tbl){
        if(!$this->db->table_exists($tbl)) continue;
        $this->db->reset_query();
        $this->db->select('registration_id,register_no')->from($tbl);
        $this->db->where('subject_code',$subject_code);
        $this->db->where_in('register_no',$active_registers);
        $this->db->where('registration_date >=',$startDate);
        $this->db->where('registration_date <=',$endDate);
        foreach($this->db->get()->result_array() as $r){
            $registration_ids[$r['registration_id']] = $r['register_no'];
        }
    }

    if(empty($registration_ids)) return 0;

    // --- Grading logic ---
    $valid_grades = ['o','a+','a','b+','b','c'];
    $appeared=[];$passed=[];$failed=[];$absent=[];

    $mapping_sets = [
        ['map'=>'mapping','reg'=>'student_course_registration'],
        ['map'=>'mapping_r2021','reg'=>'student_course_registration_r2021']
    ];

    foreach($mapping_sets as $set){
        if(!$this->db->table_exists($set['map'])) continue;
        $this->db->reset_query();
        $this->db->select('reg.registration_id,LOWER(TRIM(m.grade)) as grade,LOWER(TRIM(m.result)) as result');
        $this->db->from('marks as m');
        $this->db->join($set['map'].' as map','map.dummyno=m.dummyno');
        $this->db->join($set['reg'].' as reg','reg.registration_id=map.registration_id');
        $this->db->where('reg.subject_code',$subject_code);
        $this->db->where_in('reg.registration_id',array_keys($registration_ids));
        foreach($this->db->get()->result_array() as $r){
            $rid = $r['registration_id'];
            if(in_array($r['result'],['absent','ab'])) $absent[$rid]=true;
            else {
                $appeared[$rid]=true;
                if(in_array($r['grade'],$valid_grades,true)) $passed[$rid]=true;
                else $failed[$rid]=true;
            }
        }
    }

    $total=count($registration_ids);
    $appeared_count=count($appeared);
    $passed_count=count($passed);
    $failed_count=count($failed);
    $absent_count=count($absent);
    $percentage = ($appeared_count>0)?round(($passed_count/$appeared_count)*100,2):0;

    return [
        'total'=>$total,
        'appeared'=>$appeared_count,
        'passed'=>$passed_count,
        'failed'=>$failed_count,
        'absent'=>$absent_count,
        'percentage'=>$percentage
    ];
}
public function get_research_guidance_html($username, $year) {
    $html = '';

    // ---------------------- B1: Research Guidance -----------------------
    $this->db->select('rg.register_no, s.name as scholar_name, rg.title, rg.month, rg.year, rg.mode, rg.status');
    $this->db->from('research_guidance rg');
    $this->db->join('student s', 's.register_no = rg.register_no', 'left');
    $this->db->where('rg.staffid', $username);

    // if (!empty($year)) {
    //     $this->db->where('rg.year', $year);
    // }

    $guidance_data = $this->db->get()->result_array();

    $html .= '<h5 class="font-weight-bold mt-4 mb-2 text-left">B1 - Research Guidance (M.S. / Ph.D)</h5>';

    $html .= '<table class="table table-bordered" style="width:100%;">';
    $html .= '<thead><tr>
                <th style="background-color:#d1ecf1; color:#0c5460; text-align:left; font-weight:600;">Scholar</th>
                <th style="background-color:#d4edda; color:#155724; text-align:left; font-weight:600;">Title of Research</th>
                <th style="background-color:#fff3cd; color:#856404; text-align:left; font-weight:600;">Since When (Month & Year)</th>
                <th style="background-color:#f8d7da; color:#721c24; text-align:left; font-weight:600;">Full/Part Time</th>
                <th style="background-color:#cce5ff; color:#004085; text-align:left; font-weight:600;">Status Update</th>
              </tr></thead><tbody>';

    if (!empty($guidance_data)) {
    foreach ($guidance_data as $row) {
        $html .= '<tr>';
        $html .= '<td style="text-align:left;">' 
            . htmlspecialchars($row['register_no'] ?? '') 
            . ' - ' 
            . htmlspecialchars($row['scholar_name'] ?? '') 
            . '</td>';

        $html .= '<td style="text-align:left;">' 
            . htmlspecialchars(ucfirst(mb_strtolower($row['title'] ?? '', 'UTF-8'))) 
          . '</td>';

        $html .= '<td style="text-align:left;">' 
            . htmlspecialchars($row['month'] ?? '') 
            . ' - ' 
            . htmlspecialchars($row['year'] ?? '') 
            . '</td>';

        $html .= '<td style="text-align:left;">' 
            . htmlspecialchars($row['mode'] ?? '') 
            . '</td>';

        $html .= '<td style="text-align:left;">' 
            . htmlspecialchars($row['status'] ?? '') 
            . '</td>';
            
        $html .= '</tr>';
    }

   
    $html .= '<tr>
        <td colspan="5" class="text-center" 
            style="cursor:pointer; color:#004085; font-weight:500;" 
            onclick="window.open(\'https://coe.ssn.edu.in/Staff/research_guidance\', \'_blank\')">
            ➕ Add  Research Guidance Data
        </td>
    </tr>';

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
   
// ---------------------- B: list of research Output -----------------------

$html .= '<h5 class="font-weight-bold mt-4 text-start">List of Your Research Publications</h5>';

$html .= '<p style="font-style:italic; font-weight:500; text-align:left;">
    List research output and identify classification (e.g., Patent / Intl. Journal / National Journal / Intl Conf)<br>
    Only include published papers (attach 1st page proof)
</p>';

// Year filtering
if (!empty($year)) {
    $year = (int)$year;
    $startDate = $year . '-07';
    $endDate = ($year + 1) . '-06';
}

// Fetch selected preferences
$this->db->select('article_id, selection');
$this->db->from('article_preferences');
$this->db->where('staff_id', $username);
if (!empty($year)) {
    $this->db->where('year', $year);
}
$selectedPrefs = $this->db->get()->result_array();

// Lookup array
$selectedMap = [];
foreach ($selectedPrefs as $pref) {
    $selectedMap[$pref['article_id']] = $pref['selection']; 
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

    if ($row['employee_code'] == $username) {
        $articles[$aid]['has_username'] = true;
    }
}

// Helper
function h($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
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
  <th style="background-color: #fce4ec;">Action</th>
</tr>
</thead><tbody>';

$count = 1;
foreach ($articles as $a) {
    if (!$a['has_username']) continue;

    $articleId = $a['article_id'];
    $selectedType = $selectedMap[$articleId] ?? null;

    // Classes
    $btnB2Class = ($selectedType === 'B2') ? 'btn-success' : 'btn-danger';
    $btnB3Class = ($selectedType === 'B3') ? 'btn-success' : 'btn-danger';

    // Publication Info
    $publicationInfoParts = [];
    if (!empty($a['journal'])) $publicationInfoParts[] = $a['journal'];
    if (!empty($a['published_in'])) $publicationInfoParts[] = 'Published in: ' . $a['published_in'];
    if (!empty($a['volumeno'])) {
        $volumePart = $a['volumeno'];
        if (!empty($a['issueno'])) $volumePart .= '(' . $a['issueno'] . ')';
        $publicationInfoParts[] = 'Vol: ' . $volumePart;
    }
    if (!empty($a['pageno_from']) && !empty($a['pageno_to'])) {
        $publicationInfoParts[] = 'Pages: ' . $a['pageno_from'] . '-' . $a['pageno_to'];
    }
    $publicationInfo = implode(', ', $publicationInfoParts);

    // Row
    $html .= '<tr>';
    $html .= '<td>' . h($count++) . '</td>';
    $html .= '<td>' . h($articleId) . '</td>';
    $html .= '<td>' . h(ucfirst(mb_strtolower($a['title'] ?? '', 'UTF-8'))) . '</td>';
    $html .= '<td>' . h(implode(', ', $a['authors'] ?? [])) . '</td>';
    $html .= '<td>' . h($publicationInfo) . '</td>';

    $typeDisplay = trim(($a['journal_type'] ?? '') . ' ' . ($a['article_type'] ?? ''));
    $html .= '<td>' . h($typeDisplay) . '</td>';

    $html .= '<td>' . h($a['indexed'] ?? '') . '</td>';
    $html .= '<td>' . strtoupper(h($a['quartile'] ?? '')) . '</td>';
    $html .= '<td>
        <button class="btn ' . $btnB2Class . ' btn-sm btnB2" data-id="' . h($articleId) . '" data-type="B2">B2</button>
        <button class="btn ' . $btnB3Class . ' btn-sm btnB3" data-id="' . h($articleId) . '" data-type="B3">B3</button>
    </td>';
    $html .= '<td>
        <button class="btn btn-danger btn-sm btnDeletePref" data-id="' . h($articleId) . '">Delete Preference</button>
    </td>';
    $html .= '</tr>';
}

if ($count === 1) {
    $html .= '<tr><td colspan="10" class="text-center">No research articles found for this year.</td></tr>';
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
$this->db->join('patent_authors', 'patent.patent_id = patent_authors.patent_id', 'left');

$this->db->group_start();
$this->db->where('patent.staffid', $username);
$this->db->or_where("EXISTS (
    SELECT 1 
    FROM patent_authors pa 
    WHERE pa.patent_id = patent.patent_id 
      AND pa.empcode = '{$username}'
)");
$this->db->group_end();

if (!empty($year)) {
    $this->db->where('patent.created_at >=', $startDate);
    $this->db->where('patent.created_at <=', $endDate);
}

$this->db->group_by('patent.patent_id');
$this->db->order_by('patent.created_at', 'DESC');

$patentData = $this->db->get()->result_array();

// Generate HTML table
$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead>
<tr>
  <th style="background-color: #ffe6e6;">SI. No</th>
  <th style="background-color: #e6f7ff;">Patent ID</th>
  <th style="background-color: #f9f2ec;">Title</th>
  <th style="background-color: #e8f5e9;">Authors</th>
  <th style="background-color: #fff0f5;">Date</th>
  <th style="background-color: #fef9e7;">Type</th>
</tr>
</thead><tbody>';

if (empty($patentData)) {

    $html .= '<tr>
        <td colspan="6" class="text-center" 
            style="cursor:pointer; color:#721c24; font-weight:500;" 
            onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/patent\', \'_blank\')">
            No Patent Data Found. Click here to fill the details.
        </td>
    </tr>';

} else {

    $count = 1;

    foreach ($patentData as $pt) {

        if (!empty($pt['grant_no'])) {
            $date = $pt['date_of_grant'];
            $typeDisplay = "Granted";
        } else {
            $date = $pt['date_of_publication'];
            $typeDisplay = "Published";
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

    // Add "Add Patent Data" row
    $html .= '<tr>
        <td colspan="6" class="text-center" 
            style="cursor:pointer; color:#004085; font-weight:500;" 
            onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/patent\', \'_blank\')">
            ➕ Add Patent Data
        </td>
    </tr>';
}

$html .= '</tbody></table>';



	
	//====================B2====================================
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
$this->db->where('staff_id', $username);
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
$count = 1;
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
$html .= '<td>' . htmlspecialchars(ucfirst(mb_strtolower($article['title'] ?? '', 'UTF-8'))) . '</td>';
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



// ---------------------- B3: Motivating Students to Do Research -----------------------
$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B3 - Motivating Students to Do Research</h5>';

// Step 1: Get only B3-selected article IDs for this user
$this->db->select('article_id');
$this->db->from('article_preferences');
$this->db->where('selection', 'B3');
$this->db->where('staff_id', $username);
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

        $publishedIn = h(implode(', ', $publicationInfoParts));

        // Render HTML row
        $html .= '<tr>';
        $html .= '<td>' . h($teamNo++) . '</td>';
        $html .= '<td>' . h($article['article_id']) . '</td>';
        $html .= '<td>' . h(ucfirst(mb_strtolower($article['title'] ?? '', 'UTF-8'))) . '</td>';
        $html .= '<td><p>' . h($article['authors']) . '</p></td>';
        $html .= '<td>' . $publishedIn . '</td>';

        $typeDisplay = trim(($article['journal_type'] ?? '') . ' ' . ($article['article_type'] ?? ''));
        $html .= '<td>' . h($typeDisplay) . '</td>';

        $html .= '<td>' . h($article['indexed']) . '</td>';
        $html .= '<td>' . strtoupper(h(trim((string)($article['quartile'] ?? '')))) . '</td>';
        $html .= '</tr>';
    }

    $html .= '</tbody></table>';
}



// ---------------------- B4: Conferences Organized / MMTTP Attended -----------------------
$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B4 - Conferences Organized / MMTTP Attended</h5>';

$html .= '<p style="font-style:italic; font-weight:500; text-align:left;">
            List the events organized or MMTTP attended.<br>
            Classify as International Conf / National Conf / FDP / STTP / Workshop etc / Malaviya Mission Teacher Training Program attended.
          </p>';

$this->db->select('event, from_date, to_date, organizer, classification');
$this->db->from('conference_organized');
$this->db->where('staffid', $username);

if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_date = "{$matches[1]}-07-01";
    $end_date = "{$matches[2]}-06-30";
    $this->db->where("from_date >=", $start_date);
    $this->db->where("from_date <=", $end_date);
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
        $organizer = htmlspecialchars($row['organizer'] ?? '');
        $class = htmlspecialchars($row['classification'] ?? '');

        $html .= '<tr>';
        $html .= '<td style="text-align:left;">' . $event . '</td>';
        $html .= '<td style="text-align:left;">' . $dateRange . '</td>';
        $html .= '<td style="text-align:left;">' . $organizer . '</td>';
        $html .= '<td style="text-align:left;">' . $class . '</td>';
        $html .= '</tr>';
    }

   
    $html .= '<tr>
        <td colspan="4" class="text-center"
            style="cursor:pointer; color:#004085; font-weight:500;"
            onclick="window.open(\'https://coe.ssn.edu.in/Staff/conference_organized\', \'_blank\')">
            ➕ Add Conference / MMTTP Data
        </td>
    </tr>';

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


// ---------------------- B5: Citations and h-index -----------------------
$username = $this->session->userdata('username');
$year = $this->input->get('year');

// Try with year filter first
$this->db->select('*')
         ->from('citations_hindex')
         ->where('staffid', $username);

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
             ->where('staffid', $username)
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

    
    $html .= '<tr>
                <td colspan="4" class="text-center"
                    style="cursor:pointer; color:#004085; font-weight:500;"
                    onclick="window.open(\'https://coe.ssn.edu.in/Staff/citations_hindex\', \'_blank\')">
                    ➕ Add Citation / h-index Data
                </td>
              </tr>';
} else {
   
    $html .= '<tr>
                <td colspan="4" class="text-center"
                    style="cursor:pointer; color:#721c24; font-weight:500;"
                    onclick="window.open(\'https://coe.ssn.edu.in/Staff/citations_hindex\', \'_blank\')">
                    No Citation / h-index Data Found. Click here to fill the details.
                </td>
              </tr>';
}

$html .= '</tbody></table>';


// ================================
// B6 - Funded Projects (HTML Output)
// ================================
$username = $this->session->userdata('username');
$year = $this->input->get('year'); 

$academic_start = null;
$academic_end = null;

if (!empty($year) && preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $academic_start = "{$matches[1]}-07-01"; 
    $academic_end   = "{$matches[2]}-06-30";   
}

$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B6 - Funded Projects</h5>';
$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#d1ecf1; color:#0c5460; text-align:center; font-weight:600;">Project Name</th>
    <th style="background-color:#cfe2ff; color:#084298; text-align:center; font-weight:600;">Funding Agency</th>
    <th style="background-color:#f8d7da; color:#721c24; text-align:center; font-weight:600;">Period</th>
    <th style="background-color:#d4edda; color:#155724; text-align:center; font-weight:600;">Amount in Rs.</th>
    <th style="background-color:#fff3cd; color:#856404; text-align:center; font-weight:600;">Role</th>
    <th style="background-color:#e2e3e5; color:#383d41; font-weight:600; text-align:center;">Status</th>
</tr></thead><tbody>';

// First get all project IDs where user is involved
$this->db->distinct();
$this->db->select('fp.project_id');
$this->db->from('funded_projects fp');
$this->db->join('funded_project_faculty fpf', 'fp.project_id = fpf.project_id', 'left');
$this->db->where('(fp.staffid = "'.$username.'" OR fpf.staff_id = "'.$username.'")', null, false);

if ($academic_start && $academic_end) {
    $this->db->group_start();
        $this->db->where('fp.funded_from <=', $academic_end);
        $this->db->group_start();
            $this->db->where('fp.funded_to >=', $academic_start);
            $this->db->or_where('fp.funded_to IS NULL', null, false); 
        $this->db->group_end();
    $this->db->group_end();
}

$projectIds = $this->db->get()->result_array();
$projectIds = array_column($projectIds, 'project_id');

if (!empty($projectIds)) {
    // Get project details
    $this->db->select('fp.project_id, fp.project_name, fp.funding_agency, 
                       fp.funded_from, fp.funded_to, fp.amount_rs, fp.current_status,
                       fp.staffid');
    $this->db->from('funded_projects fp');
    $this->db->where_in('fp.project_id', $projectIds);
    $projects = $this->db->get()->result_array();

    foreach ($projects as $project) {
        // Get roles for this specific project
        $this->db->select('role');
        $this->db->from('funded_project_faculty');
        $this->db->where('project_id', $project['project_id']);
        $this->db->where('staff_id', $username);
        $rolesQuery = $this->db->get();
        $roles = $rolesQuery->result_array();
        
        $allRoles = [];
        if (isset($project['staffid']) && $project['staffid'] === $username) {
           // $allRoles[] = 'PI';
        }
        foreach ($roles as $role) {
            if (!empty($role['role'])) {
                $allRoles[] = $role['role'];
            }
        }
        
        $allRoles = array_unique($allRoles);
        $roleText = implode(', ', $allRoles);
        
        // Format period
        $period = '';
        if (!empty($project['funded_from']) && !empty($project['funded_to'])) {
            $period = date('Y', strtotime($project['funded_from'])) . ' - ' . date('Y', strtotime($project['funded_to']));
        } elseif (!empty($project['funded_from'])) {
            $period = date('Y', strtotime($project['funded_from'])) . ' - Present';
        }

        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars(ucfirst(mb_strtolower($project['project_name'] ?? '', 'UTF-8'))) . '</td>';
        $html .= '<td>' . htmlspecialchars($project['funding_agency'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars($period ?? '') . '</td>';
        $html .= '<td>' . (!is_null($project['amount_rs']) ? number_format((float)$project['amount_rs']) : '0') . '</td>';
        $html .= '<td>' . htmlspecialchars($roleText) . '</td>';
        $html .= '<td>' . htmlspecialchars($project['current_status'] ?? '') . '</td>';
        $html .= '</tr>';
    }

    
    $html .= '<tr>
                <td colspan="6" class="text-center"
                    style="cursor:pointer; color:#004085; font-weight:500;"
                    onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/funded_project\', \'_blank\')">
                    ➕ Add Funded Projects Data
                </td>
              </tr>';
} else {
    
    $html .= '<tr>
                 <td colspan="6" class="text-center"
                     style="cursor:pointer; color:#721c24; font-weight:500;"
                     onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/funded_project\', \'_blank\')">
                     No Funded Projects Data Found. Click here to fill the details.
                 </td>
              </tr>';
}

$html .= '</tbody></table>';

// ================================
// B7 - Consultancy / Testing / Training (HTML Output)
// ================================
$html .= '<h5 class="font-weight-bold mt-5 mb-2 text-left">B7 - Consultancy / Testing / Training (Earning Revenue)</h5>';
$username = $this->session->userdata('username');
$year = $this->input->get('year'); 

$html .= '<table class="table table-bordered" style="width:100%;">';
$html .= '<thead><tr>
    <th style="background-color:#d1ecf1; color:#0c5460; text-align:center; font-weight:600;">Title of Consultancy Project</th>
    <th style="background-color:#cfe2ff; color:#084298; text-align:center; font-weight:600;">Funding Agency</th>
    <th style="background-color:#f8d7da; color:#721c24; text-align:center; font-weight:600;">Period</th>
    <th style="background-color:#d4edda; color:#155724; text-align:center; font-weight:600;">Amount in Rs.</th>
    <th style="background-color:#fff3cd; color:#856404; text-align:center; font-weight:600;">Names of Faculty Involved</th>
</tr></thead><tbody>';

// First, get all project IDs that the user is involved in
// Use this approach instead:
$this->db->distinct();
$this->db->select('d.claim_id');
$this->db->from('consultancy_form_details d');
$this->db->join('consultancy_form_staffs s', 'd.claim_id = s.claim_id', 'left');
$this->db->group_start();
$this->db->where('d.staffid', $username);
$this->db->or_where('s.internal_staff_id', $username);
$this->db->group_end();

if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_year = $matches[1];
    $end_year   = $matches[2];
    $start_date = "{$start_year}-07-01";
    $end_date   = "{$end_year}-06-30";

    $this->db->where("(d.duration_from <= '{$end_date}' AND d.duration_to >= '{$start_date}')");
}

$project_ids_query = $this->db->get();
$project_ids = [];
foreach ($project_ids_query->result_array() as $row) {
    $project_ids[] = $row['claim_id'];
}

// If there are projects, get details and all staff for each project
if (!empty($project_ids)) {
    // Get project details
    $this->db->select('claim_id, project_title, company, duration_from, duration_to, Total_sactioned_amount');
    $this->db->from('consultancy_form_details');
    $this->db->where_in('claim_id', $project_ids);
    $this->db->order_by('claim_id', 'ASC');
    $projects_query = $this->db->get();
    $projects = [];
    
    foreach ($projects_query->result_array() as $row) {
        $projects[$row['claim_id']] = [
            'project_title' => $row['project_title'],
            'company'       => $row['company'],
            'duration_from' => $row['duration_from'],
            'duration_to'   => $row['duration_to'],
            'amount'        => $row['Total_sactioned_amount'],
            'faculty'       => []
        ];
    }
    
    // Get all staff for these projects
    $this->db->select('claim_id, internal_staff_id');
    $this->db->from('consultancy_form_staffs');
    $this->db->where_in('claim_id', $project_ids);
    $staff_query = $this->db->get();
    
    foreach ($staff_query->result_array() as $row) {
        if (isset($projects[$row['claim_id']]) && !empty($row['internal_staff_id'])) {
            $projects[$row['claim_id']]['faculty'][] = $row['internal_staff_id'];
        }
    }
    
    // Render table rows
    foreach ($projects as $proj_id => $proj) {
        // format period
        $period = '';
        if (!empty($proj['duration_from']) && !empty($proj['duration_to'])) {
            $period = date('Y', strtotime($proj['duration_from'])) . ' - ' . date('Y', strtotime($proj['duration_to']));
        } elseif (!empty($proj['duration_from'])) {
            $period = date('Y', strtotime($proj['duration_from'])) . ' - Present';
        }

        // unique staff ids
        $faculty_names = implode(', ', array_unique($proj['faculty']));

        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars(ucfirst(mb_strtolower($proj['project_title'] ?? '', 'UTF-8'))) . '</td>';
        $html .= '<td>' . htmlspecialchars($proj['company'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars($period ?? '') . '</td>';
        $html .= '<td>' . (!is_null($proj['amount']) ? number_format((float)$proj['amount']) : '0') . '</td>';
        $html .= '<td>' . htmlspecialchars($faculty_names) . '</td>';
        $html .= '</tr>';
    }

    $html .= '<tr>
                <td colspan="5" class="text-center"
                    style="cursor:pointer; color:#004085; font-weight:500;"
                    onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/consultancy_form\', \'_blank\')">
                    ➕ Add Consultancy / Testing / Training Data
                </td>
              </tr>';
} else {
    $html .= '<tr>
                 <td colspan="5" class="text-center"
                     style="cursor:pointer; color:#721c24; font-weight:500;"
                     onclick="window.open(\'https://coe.ssn.edu.in/Staff_second/consultancy_form\', \'_blank\')">
                     No Consultancy / Testing / Training Data Found. Click here to fill the details.
                 </td>
              </tr>';
}

$html .= '</tbody></table>';

return $html;
}



public function get_partc_content($username, $year)
{
    $mentor = trim($username);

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
    SELECT DISTINCT 
        m.register_no, 
        s.digital_id, 
        s.name 
    FROM mentor m
    JOIN student s ON m.register_no = s.register_no
    WHERE TRIM(m.staff_id) = ? AND m.year = ?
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
    <table border="1" cellpadding="4" cellspacing="0" width="100%" style="border-collapse:collapse; margin-bottom:20px; font-size: 13px;">
        <tr style="background:#f2f2f2;">
             <th style="padding:4px; text-align:center;">S.No</th>
            <th style="padding:4px; text-align:center;">Register Number</th>
            <th style="padding:4px; text-align:center;">Digital ID</th>
            <th style="padding:4px; text-align:center;">Name</th>
        </tr>';

$sno = 1;
foreach ($students_result as $row) {
    $html .= '
        <tr>
            <td>' . $sno++ . '</td>
            <td>' . htmlspecialchars($row->register_no) . '</td>
            <td>' . htmlspecialchars($row->digital_id) . '</td>
            <td>' . htmlspecialchars($row->name) . '</td>
        </tr>';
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
        <th rowspan="2">S.No</th>
        <th rowspan="2">Register No.</th>
        <th rowspan="2">Name</th>';
        
// Get the maximum semester count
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

// Get semester dates for the first student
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

// Create semester headers
for ($i = 1; $i <= $max_sem; $i++) {
    $date_text = isset($sem_dates[$i]) ? '<br><small>' . $sem_dates[$i] . '</small>' : '';
    $html .= '<th colspan="2" class="cell-blue">End of Semester ' . $i . $date_text . '</th>';
}

$html .= '</tr><tr>';

// Create sub-headers for each semester (Arrears and CGPA)
for ($i = 1; $i <= $max_sem; $i++) {
    $html .= '<th class="cell-olive">No of Arrears</th>';
    $html .= '<th class="cell-olive">CGPA</th>';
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
    
    // Get distinct semesters for this student
    $student_sems = $this->db->query("
        SELECT DISTINCT semester
        FROM student_course_registration
        WHERE register_no = ?
        ORDER BY semester ASC
    ", [$regno])->result();
    
    // Create an array to store semester data
    $semester_data = array_fill(1, $max_sem, ['arrears' => '-', 'cgpa' => '-']);
    
    // Get exam registration dates for this student
    $exam_dates = $this->db->query("
        SELECT DISTINCT a.registration_date as regdate, a.semester
        FROM student_course_registration a
        JOIN mapping b ON a.registration_id = b.registration_id
        JOIN marks c ON b.dummyno = c.dummyno
        WHERE a.register_no = ?
        ORDER BY a.registration_date ASC
    ", [$regno])->result();
    
    foreach ($exam_dates as $row) {
        $exam_registration_date = $row->regdate;
        $semester = (int)$row->semester;
        $raCount = 0;
        $cgpa = 0;
        $credits_registered = 0;
        $credits_earned = 0;
        $gradepoints_earned = 0;
        
        // Check withheld status
        $wh = $this->GM->withheld($regno, $exam_registration_date);
        
        if ($wh['wh_status'] == 0) {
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
                ($degree == 'UG' && ($semester == 7 || $semester == 8)) ||
                ($degree == 'M.Tech. Integ.' && $semester == 10)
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
                ($degree == 'UG' && $semester == 8) ||
                ($degree == 'M.Tech. Integ.' && $semester == 10) ||
                ($degree == 'PG' && $semester == 4)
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
            
            // Update semester data
            $semester_data[$semester]['arrears'] = $raCount;
            $semester_data[$semester]['cgpa'] = $cgpa;
            
            // Update semester summary
            if ($raCount > 0) {
                $semester_summary[$semester]['students_with_arrear']++;
                $semester_summary[$semester]['total_arrears'] += $raCount;
            }
            $semester_summary[$semester]['cgpa_sum'] += $cgpa;
            $semester_summary[$semester]['cgpa_count']++;
            
            $reg_date = isset($sem_dates[$semester]) ? $sem_dates[$semester] : null;

            $data = array(
                'register_no' => $regno,
                'semester' => $semester,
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

            $sdata = array('register_no' => $regno, 'semester' => $semester);
            $this->db->select('*');
            $this->db->where($sdata);
            $sqlk = $this->db->get('mentor_report');
            if ($sqlk->num_rows() > 0) {
                $this->db->set($udata);
                $this->db->where($sdata);
                $this->db->update('mentor_report');
            } else {
                $this->db->insert('mentor_report', $data);
            }
        }
    }
    
    // Output semester data for this student
    for ($i = 1; $i <= $max_sem; $i++) {
        $html .= "<td>" . $semester_data[$i]['arrears'] . "</td>";
        $html .= "<td>" . $semester_data[$i]['cgpa'] . "</td>";
    }
    
    $html .= "</tr>";
    $sno++;
}

// Add summary rows
$html .= '<tr style="background:#f2f2f2;"><td colspan="3"><strong>No. of Student with Arrear</strong></td>';
for ($i = 1; $i <= $max_sem; $i++) {
    $students_with_arrear = $semester_summary[$i]['students_with_arrear'];
    $html .= "<td colspan='2'><strong>$students_with_arrear</strong></td>";
}
$html .= '</tr>';

$html .= '<tr style="background:#f2f2f2;"><td colspan="3"><strong>No. of Arrear Subjects</strong></td>';
for ($i = 1; $i <= $max_sem; $i++) {
    $total_arrears = $semester_summary[$i]['total_arrears'];
    $html .= "<td colspan='2'><strong>$total_arrears</strong></td>";
}
$html .= '</tr>';

$html .= '<tr style="background:#f2f2f2;"><td colspan="3"><strong>CGPA Average</strong></td>';
for ($i = 1; $i <= $max_sem; $i++) {
    $avg_cgpa = $semester_summary[$i]['cgpa_count'] > 0 
        ? round($semester_summary[$i]['cgpa_sum'] / $semester_summary[$i]['cgpa_count'], 3)
        : '-';
    $html .= "<td colspan='2'><strong>$avg_cgpa</strong></td>";
}
$html .= '</tr>';

$html .= '</table>';

return $html;
}



public function get_subject_by_code($code) {
    return $this->db->get_where('subject', ['subject_code' => $code])->row();
}
public function get_staff_by_subject_code($code, $year, $semesterType) {
	$this->db->distinct();

    $this->db->select('
        staff.staffid as staff_id,
        staff.staffname as staff_name,
        program.dept as dept,
        sublink.section
    ');
    $this->db->from('sublink');
    $this->db->join('staff', 'staff.staffid = sublink.staffid');
    $this->db->join('program', 'program.program_id = sublink.program'); 
    $this->db->where('sublink.subcode', $code);

    if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
        $start_date = "{$matches[1]}-07-01";
        $end_date = "{$matches[2]}-06-30";
        $this->db->where('sublink.cycle >=', $start_date);
        $this->db->where('sublink.cycle <=', $end_date);
    }

    if ($semesterType === 'odd') {
        $this->db->where_in('sublink.sem', [1, 3, 5, 7,9]);
    } elseif ($semesterType === 'even') {
        $this->db->where_in('sublink.sem', [2, 4, 6, 8,10]);
    }

    return $this->db->get()->result_array();
}


//==============Part A download function=======================
public function generate_a_pdf($year, $semesterType,$username) {
  require_once(APPPATH . 'plugins/fpdf.php');

    $teaching_data = $this->get_odd_sem_teaching_load($year, $username);
    $pdf = new FPDF();
	$pdf = new class extends FPDF {
    function Footer() {
        // Set timezone to India
        $originalTimezone = date_default_timezone_get();
        date_default_timezone_set('Asia/Kolkata');
        
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        
        // Add horizontal line (1px height, full width)
        $this->SetDrawColor(0); // Black line
        $this->Line($this->GetX(), $this->GetY(), $this->GetX() + 190, $this->GetY());
        
        // Move below the line
        $this->SetY($this->GetY() + 2);
        
        // Footer text in desired format
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(0); // Black text
        $this->Cell(
            0,
            6,
            'Generated on ' . date('j F Y') . ' at ' . date('H:i:s'),
            0,
            0,
            'C'
        );
        
        // Restore original timezone
        date_default_timezone_set($originalTimezone);
    }
};

    $pdf->AddPage();

    // College header with tighter spacing
    $pdf->Image(FCPATH . 'assets/images/ssn_logo3.png', 10, 8, 18); 
    $pdf->SetY(8); 
    $pdf->SetX(35); 
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(150, 6, "Sri Sivasubramaniya Nadar College of Engineering,Kalavakkam - 603110",0, 1, 'C');
    $pdf->SetX(35);
    $pdf->SetX(35);
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(150, 5, "(An Autonomous Institution, Affiliated to Anna University, Chennai)", 0, 1, 'C');

    // Form title with reduced spacing
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(0, 8, 'FACULTY EVALUATION FORM', 0, 1, 'C');
    

    // Staff information with compact layout
    $staff_details = $this->get_staff_details($username);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(40, 6, 'Name of the Staff:', 0, 0);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, $staff_details['staffname'] ?? '____________________', 0, 1);

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(40, 6, 'Designation:', 0, 0);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, $staff_details['desg'] ?? '____________________', 0, 1);

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(40, 6, 'Department:', 0, 0);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 6, $staff_details['dept'] ?? '____________________', 0, 1);

    // Descriptive paragraph with tighter line spacing
    $pdf->Ln(5);  // Reduced spacing
    $pdf->SetFont('Arial', '', 10);
    $text = "With the exposition of the student to knowledge becoming manifold, the assessment of a teacher needs to be revised accordingly. Further the teacher has to be an institution builder as well. A teacher has to be a life long learner. Experimentation, research and publication of the findings have become inevitable components of teaching. In professional education, making of newer devices also comes into play and the teacher has to be adept in all these things, to set a model to the taught. Of those described above, some are quantifiable and some are not. An effort is made in the following paragraphs as to how one can proceed to assess the performance of teachers.\n\nThe evaluation can be on four counts via:\n\nA. Teaching related activities\nB. Research and consultancy\nC. The Institution Building and\nD. Students feedback / special duties as HOD\n\nEach of the above can be evaluated for a maximum of 100 Credits and weightage can be assigned for each item for each of the categories at detailed below.";
    $pdf->MultiCell(0, 4.5, $text);  // Line height reduced to 5

    // Create compact evaluation table
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);

// Save starting X position
$startX = $pdf->GetX();


$pdf->Cell(15, 8, 'Segment', 1, 0, 'C');
$pdf->Cell(50, 8, 'Description', 1, 0, 'C');
$pdf->Cell(20, 8, 'Max Credit', 1, 0, 'C');
$pdf->Cell(80, 8, 'Weightage for categories', 1, 1, 'C'); 

// Reset position for sub-header row
$pdf->SetX($startX);

// Sub-header row
$pdf->Cell(15, 8, '', 1, 0, 'C');
$pdf->Cell(50, 8, '', 1, 0, 'C');
$pdf->Cell(20, 8, '', 1, 0, 'C');
$pdf->Cell(20, 8, 'AP.', 1, 0, 'C');
$pdf->Cell(20, 8, 'Asso. Prof.', 1, 0, 'C');
$pdf->Cell(20, 8, 'Prof.', 1, 0, 'C');
$pdf->Cell(20, 8, 'HOD', 1, 1, 'C');

// Table data
$pdf->SetFont('Arial', '', 10);
$data = array(
    array('A', 'Teaching related activities', '100', '40', '30', '20', '10'),
    array('B', 'Research activities', '100', '40', '45', '50', '40'),
    array('C', 'Institution Building', '100', '10', '15', '20', '20'),
    array('D', 'Students\' Feedback', '100', '10', '10', '10', '10'),
    array('E', 'Special duties as HOD', '', '', '', '', '20')
);

foreach($data as $row) {
    // Reset position for each row
    $pdf->SetX($startX);
    
    $pdf->Cell(15, 7, $row[0], 1, 0, 'C');
    $pdf->Cell(50, 7, $row[1], 1, 0);
    $pdf->Cell(20, 7, $row[2], 1, 0, 'C');
    $pdf->Cell(20, 7, $row[3], 1, 0, 'C');
    $pdf->Cell(20, 7, $row[4], 1, 0, 'C');
    $pdf->Cell(20, 7, $row[5], 1, 0, 'C');
    $pdf->Cell(20, 7, $row[6], 1, 1, 'C');
}
    // Footer notes with tighter spacing
    $pdf->Ln(5);  // Reduced spacing
    $pdf->SetFont('Arial', '', 10);  // Smaller font
    $notes = "While HOD and Principal/Director will be the key evaluators for all the categories, teacher will have to make a self assessment for parts of Segment A & B. Further, certain aspects of Segments A and B can be evaluated by external peers also, particularly in fields of Research, Pedagogy and Educational Technology. They can be from Institutes of Higher learning, such as TTTI / AU / NIT / IIT / IISc. Where necessary, the assessors can visit the college, and assess the laboratory or class, research work, publications etc. The credits indicated have been discussed in the relevant form and incorporated.\n\nThe strength of the chain is that of the weakest link. Just as a link, several departments go to constitute an institution. The normal functioning and development of the Department, to some extent the Institution also, hinges around the all round capabilities of the HOD. Hence HOD can be specifically assessed for certain aspect listed under category E.";
    $pdf->MultiCell(0, 4.5, $notes);  // Tighter line spacing

    
    
   /* $staff_details = $this->get_staff_details($username);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, "Staff Details", 0, 1, 'L');
    $pdf->SetFont('Arial', '', 11);


    $pdf->Cell(50, 8, "Staff ID", 1, 0, 'L');    
    $pdf->Cell(140, 8, $staff_details['staffid'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Name", 1, 0, 'L');       
    $pdf->Cell(140, 8, $staff_details['staffname'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Department", 1, 0, 'L'); 
    $pdf->Cell(140, 8, $staff_details['dept'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Designation", 1, 0, 'L');
    $pdf->Cell(140, 8, $staff_details['desg'] ?? 'N/A', 1, 1, 'L');

    $pdf->Cell(50, 8, "Email ID", 1, 0, 'L');   
    $pdf->Cell(140, 8, $staff_details['email'] ?? 'N/A', 1, 1, 'L');

    $pdf->Ln(8);*/
	







$pdf->AddPage();

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'SCORING SHEET',0,1,'C');
$pdf->Ln(2);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,'Part A - Teaching related activities',0,1,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'For Odd Semester',0,1,'C');
$pdf->Ln(3);

// Table headers
$pdf->SetFont('Arial','B',10);
$w_sl = 15;
$w_desc = 105;
$w_max = 30;
$w_actual = 30;
$lineHeight = 5;

$pdf->Cell($w_sl,8,'Sl. No.',1,0,'C');
$pdf->Cell($w_desc,8,'Description',1,0,'C');
$pdf->Cell($w_max,8,'Max Credit',1,0,'C');
$pdf->Cell($w_actual,8,'Actual',1,1,'C');

// Data
$pdf->SetFont('Arial','',10);

$slno = array('1','2','3','4','5','6','7');
$desc = array(
    'Teaching Load',
    'Maintenance of Records',
    'Technology enabled learning',
    'UG/PG Project Guidance, Internally Funded Student Projects',
    'Identifying weak students, 7.5 % quota students, SPURS student, counseling and conducting special Classes for them',
    'Results in University Exams  Pass %',
    'Guiding students to win in International competitions'
);
$max_credit = array('10','20','15','15','10','15','15');

foreach($slno as $i => $num){
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Description MultiCell to get dynamic height
    $pdf->SetX($x + $w_sl); // Move to description cell position
    $pdf->MultiCell($w_desc, $lineHeight, $desc[$i], 1);

    $h = $pdf->GetY() - $y; // Height of current row based on MultiCell

    // Sl. No.
    $pdf->SetXY($x, $y);
    $pdf->Cell($w_sl, $h, $num, 1, 0, 'C');

    // Max Credit
    $pdf->SetXY($x + $w_sl + $w_desc, $y);
    $pdf->Cell($w_max, $h, $max_credit[$i], 1, 0, 'C');

    // Actual (empty cell)
    $pdf->Cell($w_actual, $h, '', 1, 1, 'C');
}

// Total row
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w_sl + $w_desc,8,'TOTAL',1,0,'R');
$pdf->Cell($w_max,8,'100',1,0,'C');
$pdf->Cell($w_actual,8,'',1,1,'C');

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'For Even Semester',0,1,'C');
$pdf->Ln(3);

// Table headers
$pdf->SetFont('Arial','B',10);
$w_sl = 15;
$w_desc = 105;
$w_max = 30;
$w_actual = 30;
$lineHeight = 5;

$pdf->Cell($w_sl,8,'Sl. No.',1,0,'C');
$pdf->Cell($w_desc,8,'Description',1,0,'C');
$pdf->Cell($w_max,8,'Max Credit',1,0,'C');
$pdf->Cell($w_actual,8,'Actual',1,1,'C');

// Data
$pdf->SetFont('Arial','',10);

$slno = array('1','2','3','4','5','6','7');
$desc = array(
    'Teaching Load',
    'Maintenance of Records',
    'Technology enabled learning',
    'UG/PG Project Guidance, Internally Funded Student Projects',
    'Identifying weak students, 7.5 % quota students, SPURS student, counseling and conducting special Classes for them',
    'Results in University Exams.  Pass %',
    'Guiding students to win in International competitions'
);
$max_credit = array('10','20','15','15','10','15','15');

foreach($slno as $i => $num){
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Description MultiCell
    $pdf->SetX($x + $w_sl);
    $pdf->MultiCell($w_desc, $lineHeight, $desc[$i], 1);

    $h = $pdf->GetY() - $y; // Row height

    // Sl. No.
    $pdf->SetXY($x, $y);
    $pdf->Cell($w_sl, $h, $num, 1, 0, 'C');

    // Max Credit
    $pdf->SetXY($x + $w_sl + $w_desc, $y);
    $pdf->Cell($w_max, $h, $max_credit[$i], 1, 0, 'C');

    // Actual (empty)
    $pdf->Cell($w_actual, $h, '', 1, 1, 'C');
}

// Total row
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w_sl + $w_desc,8,'TOTAL',1,0,'R');
$pdf->Cell($w_max,8,'100',1,0,'C');
$pdf->Cell($w_actual,8,'',1,1,'C');
$pdf->Ln(10); // Add some space


$rightX = 100; // Adjust this for desired right alignment

$pdf->Ln(5); // Small gap before the summary table
$pdf->SetFont('Arial','',10);

$w_label = 60;  // Width of the label column
$w_value = 25;  // Width of the value column
$h_row = 8;     // Row height

// First Row
$pdf->SetX($rightX);
$pdf->Cell($w_label, $h_row, 'Part A Score for Odd Semester', 1, 0, 'L');
$pdf->Cell($w_value, $h_row, '', 1, 1, 'C');

// Second Row
$pdf->SetX($rightX);
$pdf->Cell($w_label, $h_row, 'Part A Score for Even Semester', 1, 0, 'L');
$pdf->Cell($w_value, $h_row, '', 1, 1, 'C');

// Third Row
$pdf->SetX($rightX);
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w_label, $h_row, 'Average Score for Part A', 1, 0, 'L');
$pdf->Cell($w_value, $h_row, '', 1, 1, 'C');
$pdf->Ln(10); // Add space before new section

$pdf->AddPage(); // New page for Part B

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Part B - Involvement of faculty in research related activities',0,1,'C');

$pdf->SetFont('Arial','B',10);

// Column widths
$w1 = 15; // Sl. No.
$w2 = 120; // Description
$w3 = 25;  // Max Credit
$w4 = 25;  // Actual

// Table header
$pdf->Cell($w1,10,'Sl. No.',1,0,'C');
$pdf->Cell($w2,10,'Description',1,0,'C');
$pdf->Cell($w3,10,'Max Credit',1,0,'C');
$pdf->Cell($w4,10,'Actual',1,1,'C');

$pdf->SetFont('Arial','',10);

// Table data
$data = [
    [1, "Research Guidance for Ph.D. scholars", 10],
    [2, "Research output Patents / Publications / Conferences", 30],
    [3, "Motivating students to do research", 20],
    [4, "Conferences Organized", 10],
    [5, "Citation and h-index", 10],
    [6, "Funded Projects", 20],
    [7, "Consultancy / training / testing (earning revenue)", 10],
];

foreach($data as $row){
    $pdf->Cell($w1,8,$row[0],1,0,'C');
    $pdf->MultiCell($w2,8,$row[1],1,'L');
    $pdf->SetXY($pdf->GetX()+$w1+$w2,$pdf->GetY()-8);
    $pdf->Cell($w3,8,$row[2],1,0,'C');
    $pdf->Cell($w4,8,'',1,1,'C');
}

// Total Row
$pdf->SetFont('Arial','B',10);
$pdf->Cell($w1+$w2,8,'TOTAL',1,0,'R');
$pdf->Cell($w3,8,'110',1,0,'C');
$pdf->Cell($w4,8,'',1,1,'C');

$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Part C - Activities relating to institution building',0,1,'C');

$pdf->SetFont('Arial','B',9);

// Column widths
$w1 = 15;   
$w2 = 120;  
$w3 = 25;   
$w4 = 25;   

// Table Header
$pdf->Cell($w1,8,'Sl. No.',1,0,'C');
$pdf->Cell($w2,8,'ACTIVITY',1,0,'C');
$pdf->Cell($w3,8,'Max. Cr.',1,0,'C');
$pdf->Cell($w4,8,'Actual',1,1,'C');

$pdf->SetFont('Arial','',10);

// ---- Row 1 ----
$activity1 = "Mentoring / Counseling (Not applicable for HoDs)\nMentoring / Motivating Factors (HoD)";
$x = $pdf->GetX();
$y = $pdf->GetY();

$pdf->SetXY($x + $w1, $y); // Move to Activity column
$pdf->MultiCell($w2, 5, $activity1, 1, 'L');
$h = $pdf->GetY() - $y; // Height of MultiCell

$pdf->SetXY($x, $y);
$pdf->Cell($w1, $h, '1', 1, 0, 'C');

$pdf->SetXY($x + $w1 + $w2, $y);
$pdf->Cell($w3, $h, '25', 1, 0, 'C');
$pdf->Cell($w4, $h, '', 1, 1, 'C');

// ---- Row 2 ----
$activity2 = "Involvement in Departmental Activities";
$x = $pdf->GetX();
$y = $pdf->GetY();

$pdf->SetXY($x + $w1, $y);
$pdf->MultiCell($w2, 10, $activity2, 1, 'L');
$h = $pdf->GetY() - $y;

$pdf->SetXY($x, $y);
$pdf->Cell($w1, $h, '2', 1, 0, 'C');

$pdf->SetXY($x + $w1 + $w2, $y);
$pdf->Cell($w3, $h, '35', 1, 0, 'C');
$pdf->Cell($w4, $h, '', 1, 1, 'C');

// ---- Row 3 ----
$activity3 = "Involvement in Institution Building Activity";
$x = $pdf->GetX();
$y = $pdf->GetY();

$pdf->SetXY($x + $w1, $y);
$pdf->MultiCell($w2, 10, $activity3, 1, 'L');
$h = $pdf->GetY() - $y;

$pdf->SetXY($x, $y);
$pdf->Cell($w1, $h, '3', 1, 0, 'C');

$pdf->SetXY($x + $w1 + $w2, $y);
$pdf->Cell($w3, $h, '40', 1, 0, 'C');
$pdf->Cell($w4, $h, '', 1, 1, 'C');

// ---- TOTAL ----
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w1 + $w2,8,'TOTAL',1,0,'R');
$pdf->Cell($w3,8,'100',1,0,'C');
$pdf->Cell($w4,8,'',1,1,'C');
$pdf->Ln(5); // Add space before Part D

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Part D - Student Evaluation Score',0,1,'C');

$pdf->SetFont('Arial','B',10);

// Column widths
$w1 = 135;  // Description
$w2 = 50;   // Empty column

// Table Header Row
$pdf->Cell($w1,8,'Average of Student Evaluation Score',1,0,'C');
$pdf->Cell($w2,8,'',1,1,'C');
$pdf->SetFont('Arial', 'B', 14);

$pdf->AddPage();
    // Title
    $pdf->Cell(0, 10, 'Part E - Additional Factors to be Considered for HODs', 0, 1, 'L');
    $pdf->Ln(5);

   
    $widths = [15, 120, 25, 25]; 

    // Table Header
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell($widths[0], 10, 'Sl. No.', 1, 0, 'C');
    $pdf->Cell($widths[1], 10, 'Description', 1, 0, 'C');
    $pdf->Cell($widths[2], 10, 'Max. Credit', 1, 0, 'C');
    $pdf->Cell($widths[3], 10, 'Actual', 1, 1, 'C');

    // Table Data
    $pdf->SetFont('Arial', '', 10);
    $descriptions = [
        'Monitoring all the Academic activities of the Faculty',
        'Preparation of Budget',
        'Promoting Research Activities in the Department',
        'Performance evaluation of the Faculty',
        'Monitoring UG/PG student Projects',
        'Helping students for higher education, up gradation of their skills, nurturing leadership and entrepreneurship, liaising with alumni etc.',
        'Developing industry-institute interaction, Generating Consultancy, Signing MoUs with Industry, Bringing in more companies for Placement, Initiating Faculty / Student internship in Industry etc.'
    ];
    $max_credits = [10, 5, 50, 5, 5, 20, 30];
    $total_credit = 0;

    for ($i = 0; $i < count($descriptions); $i++) {
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();

        // Description cell height (estimated using NbLines logic)
        $pdf->SetXY($startX + $widths[0], $startY);
        $descHeight = $pdf->GetStringWidth($descriptions[$i]) > $widths[1] ? 14 : 7; // basic estimation
        $descLines = ceil($pdf->GetStringWidth($descriptions[$i]) / ($widths[1] - 2));
        $descHeight = $descLines * 7;

        $rowHeight = max($descHeight, 7);

        // Sl. No.
        $pdf->SetXY($startX, $startY);
        $pdf->Cell($widths[0], $rowHeight, $i + 1, 1, 0, 'C');

        // Description
        $pdf->SetXY($startX + $widths[0], $startY);
        $pdf->MultiCell($widths[1], 7, $descriptions[$i], 1);

        // Max Credit
        $pdf->SetXY($startX + $widths[0] + $widths[1], $startY);
        $pdf->Cell($widths[2], $rowHeight, $max_credits[$i], 1, 0, 'C');

        // Actual (empty)
        $pdf->Cell($widths[3], $rowHeight, '', 1, 1, 'C');

        $total_credit += $max_credits[$i];
    }

    // Total row
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell($widths[0] + $widths[1], 10, 'TOTAL', 1, 0, 'C');
    $pdf->Cell($widths[2], 10, $total_credit, 1, 0, 'C');
    $pdf->Cell($widths[3], 10, '', 1, 1, 'C');

$pdf->AddPage();

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'SUMMARY OF EVALUATION',0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','',10);

$name = $staff_details['staffname'] ?? 'N/A';
$desg = $staff_details['desg'] ?? 'N/A';
$dept = $staff_details['dept'] ?? 'N/A';

$pdf->Cell(50,8,'Name of the Faculty',0,0,'L');
$pdf->Cell(100,8,$name,0,1,'L');

$pdf->Cell(50,8,'Designation',0,0,'L');
$pdf->Cell(100,8,$desg,0,1,'L');

$pdf->Cell(50,8,'Department',0,0,'L');
$pdf->Cell(100,8,$dept,0,1,'L');

$pdf->Cell(50,8,'Period of Evaluation',0,0,'L');
$pdf->Cell(100,8,'',0,1,'L'); // Leave empty

$pdf->Ln(5);



// ===== Overall Score Calculation Table =====
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Overall Score Calculation',0,1,'C');
$pdf->Ln(3);

// Record starting position
$startX = $pdf->GetX();
$startY = $pdf->GetY();

// Column widths (unchanged)
$w_part = 10;
$w_details = 50;
$w_max = 15;
$w_credits = 26;
$w_weightage_ap = 18;
$w_weightage_assoc = 20;
$w_weightage_prof = 18;
$w_weightage_hod = 18;
$w_total = 15;
$weightage_total_width = $w_weightage_ap + $w_weightage_assoc + $w_weightage_prof + $w_weightage_hod;

// Header Row 1
$pdf->SetFont('Arial','B',9);
$pdf->Cell($w_part, 10, 'Part', 1, 0, 'C');
$pdf->Cell($w_details, 10, 'Details', 1, 0, 'C');
$pdf->Cell($w_max, 10, 'Max.', 1, 0, 'C');
$pdf->Cell($w_credits, 10, 'Credits Earned', 1, 0, 'C');
$pdf->Cell($weightage_total_width, 5, 'Weightage', 1, 0, 'C'); // Half-height cell
$pdf->Cell($w_total, 10, 'Total', 1, 1, 'C'); // Full-height cell

// Header Row 2 - Sub-columns
$pdf->SetXY($startX + $w_part + $w_details + $w_max + $w_credits, $startY + 5);
$pdf->Cell($w_weightage_ap, 5, 'AP', 1, 0, 'C');
$pdf->Cell($w_weightage_assoc, 5, 'Asso. Prof.', 1, 0, 'C');
$pdf->Cell($w_weightage_prof, 5, 'Prof.', 1, 0, 'C');
$pdf->Cell($w_weightage_hod, 5, 'HoD', 1, 0, 'C');

// Reset position for data rows
$pdf->SetY($startY + 10);

// Data Rows
$pdf->SetFont('Arial','',9);
$data = [
    ['A', 'Teaching related activities', 100, '', 0.4, 0.3, 0.2, 0.1],
    ['B', 'Research Activities', 100, '', 0.4, 0.45, 0.5, 0.4],
    ['C', 'Institution Building Activities', 100, '', 0.1, 0.15, 0.2, 0.2],
    ['D', 'Students Feed back', 100, '', 0.1, 0.1, 0.1, 0.1],
    ['E', 'Special duties as HOD', 100, '', '-', '-', '-', 0.2]
];

foreach($data as $row) {
    $pdf->Cell($w_part, 8, $row[0], 1, 0, 'C');
    $pdf->Cell($w_details, 8, $row[1], 1, 0, 'L');
    $pdf->Cell($w_max, 8, $row[2], 1, 0, 'C');
    $pdf->Cell($w_credits, 8, $row[3], 1, 0, 'C');
    $pdf->Cell($w_weightage_ap, 8, $row[4], 1, 0, 'C');
    $pdf->Cell($w_weightage_assoc, 8, $row[5], 1, 0, 'C');
    $pdf->Cell($w_weightage_prof, 8, $row[6], 1, 0, 'C');
    $pdf->Cell($w_weightage_hod, 8, $row[7], 1, 0, 'C');
    $pdf->Cell($w_total, 8, '', 1, 1, 'C');
}

// Total Row
$pdf->SetFont('Arial','B',9);
$total_width = $w_part + $w_details + $w_max + $w_credits + $weightage_total_width;
$pdf->Cell($total_width, 8, 'Total score for max. 100 points', 1, 0, 'R');
$pdf->Cell($w_total, 8, '', 1, 1, 'C');

// ... (signatures code remains the same)
$pdf->Ln(20);


$pdf->SetFont('Arial','',10);
$pdf->Cell(60,8,'Signature of Faculty',0,0,'C');
$pdf->Cell(60,8,'Signature of HOD',0,0,'C');
$pdf->Cell(60,8,'Signature of Principal',0,1,'C');
$pdf->AddPage();
$pdf->Ln(5);

$pdf->SetFont('Arial', 'BU', 13);
$pdf->Cell(0, 8, "Assessment Data Sheet", 0, 1, 'C'); 

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Part A. Teaching related activities for ODD Semester", 0, 1, 'C');
$pdf->Ln(5);

// A1 - Teaching Load
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A1 - Teaching Load", 0, 1, 'L');

// Adjusted headers and widths with Score column
$headers = ["Subject", "Code", "Title", "Total No. of Hours Taken", "Contact Periods per Week", "Score"];
$widths = [20, 30, 65, 35, 30, 16];
$lineHeight = 5;
$cellHeight = 10;

$pdf->SetFont('Arial', 'B', 9);
for ($i = 0; $i < count($headers); $i++) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->Rect($x, $y, $widths[$i], $cellHeight);
    $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
    $pdf->SetXY($x + $widths[$i], $y);
}
$pdf->Ln($cellHeight);

$pdf->SetFont('Arial', '', 9);
$subjectCount = 1;
$practicalCount = 1;
$hasData = false;
$theorySubjects = [];
$practicalSubjects = [];

// Group teaching data by subject code AND markid
$grouped_subjects = [];
foreach ($teaching_data as $row) {
    $code = $row['subject_code'];
    if (empty($code)) continue;
    
    // Check if source key exists, default to 'sublink' if not
    $source = isset($row['source']) ? $row['source'] : 'sublink';
    
    // Get markid for this entry
    $markid = null;
    if ($source === 'sublink') {
        $this->db->select('markid');
        $this->db->from('sublink');
        $this->db->where('subcode', $code);
        $this->db->where('staffid', $row['staffid'] ?? $username);
        
        // Only add these conditions if they exist in the row
        if (!empty($row['section'])) {
            $this->db->where('section', $row['section']);
        }
        if (!empty($row['program'])) {
            $this->db->where('program', $row['program']);
        }
        if (!empty($row['sem'])) {
            $this->db->where('sem', $row['sem']);
        }
        
        // Add year filter
        if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
            $start_date = $matches[1] . '-07-01';
            $end_date = $matches[2] . '-06-30';
            $this->db->where("cycle BETWEEN '{$start_date}' AND '{$end_date}'");
        }
        
        $this->db->where('type !=', 0);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        $markid_result = $this->db->get()->row_array();
        $markid = $markid_result['markid'] ?? null;
    }
    
    // Create composite key
    $composite_key = $code;
    if (!empty($markid)) {
        $composite_key .= '_' . $markid;
    } else {
        $composite_key .= '_alw';
    }
    
    if (!isset($grouped_subjects[$composite_key])) {
        $grouped_subjects[$composite_key] = [
            'subject_code' => $code,
            'markid' => $markid,
            'entries' => [],
            'dept_sections' => [],
            'type' => strtolower($row['type'] ?? ''),
            'total_attendance' => 0,
            'staffid' => $row['staffid'] ?? $username
        ];
    }
    
    $dept = $row['dept'] ?? '';
    $section = $row['section'] ?? '';
    $program = $row['program'] ?? '';
    $sem = $row['sem'] ?? '';
    
    // Create department-section string
    $dept_section = '';
    if (!empty($dept) || !empty($section)) {
        if (!empty($dept)) {
            $dept_section .= $dept;
        }
        if (!empty($section)) {
            if (!empty($dept)) {
                $dept_section .= '-';
            }
            $dept_section .= $section;
        }
    }
    
    if (!empty($dept_section)) {
        $grouped_subjects[$composite_key]['dept_sections'][$dept_section] = $dept_section;
    }
    
    $grouped_subjects[$composite_key]['entries'][] = [
        'dept' => $dept,
        'section' => $section,
        'program' => $program,
        'sem' => $sem,
        'total_hours' => $row['total_hours'] ?? 0,
        'staffid' => $row['staffid'] ?? $username,
        'markid' => $markid
    ];
}
// Process each grouped subject
foreach ($grouped_subjects as $composite_key => $group) {
    $details = $this->get_subject_details($group['subject_code']);
    $subject_code = $details['subject_code'] ?? $group['subject_code'];
    $subject_name = $details['subject_name'] ?? '(Subject Not Found)';
    $contact_periods = $details['contact_periods'] ?? '';
    $type = strtolower($details['type'] ?? 'theory');

    // Create subject display with all department-sections for this markid
    $subject_with_section = $subject_code;
    if (!empty($group['dept_sections'])) {
        $unique_sections = array_values($group['dept_sections']);
        sort($unique_sections);
        $subject_with_section .= " (" . implode(', ', $unique_sections) . ")";
    }

    // Calculate total attendance for this markid group
    // Calculate total attendance for this markid group
$total_attendance = 0;
$attendance_calculated = false;

// Get unique markids for this group
$unique_markids = [];
foreach ($group['entries'] as $entry) {
    if (!empty($entry['markid']) && !in_array($entry['markid'], $unique_markids)) {
        $unique_markids[] = $entry['markid'];
    }
}

// If there are markids, calculate attendance per unique markid
if (!empty($unique_markids)) {
    foreach ($unique_markids as $markid) {
        $attendance = 0;
        
        if (in_array($type, ['lab', 'project'])) {
            $this->db->select_sum('att');
            $this->db->from('attendance_lab');
            $this->db->where('markid', $markid);
            $this->db->where('subject_code', $group['subject_code']);
            $this->db->where('staffid', $group['staffid']);
            $att_lab = $this->db->get()->row();
            $attendance = $att_lab->att ?? 0;
        } else {
            $theory_tables = ['attendance_eg', 'attendance_general', 'attendance_r2021', 'attendance_r2025'];
            foreach ($theory_tables as $tbl) {
                $this->db->select_sum('att');
                $this->db->from($tbl);
                $this->db->where('markid', $markid);
                $this->db->where('subject_code', $group['subject_code']);
                $this->db->where('staffid', $group['staffid']);
                $att = $this->db->get()->row();
                if (!empty($att->att)) {
                    $attendance = $att->att;
                    break;
                }
            }
        }
        
        // Add attendance for this markid (should be the same for all entries with same markid)
        if ($attendance > 0) {
            $total_attendance += $attendance;
            $attendance_calculated = true;
        }
    }
}

// If no attendance found with markids, check ALW entries
if (!$attendance_calculated) {
    foreach ($group['entries'] as $entry) {
        if (!empty($entry['total_hours'])) {
            $total_attendance = $entry['total_hours'];
            $attendance_calculated = true;
            break;
        }
    }
}

// If still no attendance, try to get from any entry directly
if (!$attendance_calculated) {
    // Try to get from the first entry using the original method
    $firstEntry = $group['entries'][0] ?? null;
    if ($firstEntry && !empty($firstEntry['markid'])) {
        // Try lab tables
        $this->db->select_sum('att');
        $this->db->from('attendance_lab');
        $this->db->where('markid', $firstEntry['markid']);
        $this->db->where('subject_code', $group['subject_code']);
        $this->db->where('staffid', $firstEntry['staffid']);
        $att_lab = $this->db->get()->row();
        $lab_att = $att_lab->att ?? 0;
        
        if ($lab_att > 0) {
            $total_attendance = $lab_att;
        } else {
            $theory_tables = ['attendance_eg', 'attendance_general', 'attendance_r2021', 'attendance_r2025'];
            foreach ($theory_tables as $tbl) {
                $this->db->select_sum('att');
                $this->db->from($tbl);
                $this->db->where('markid', $firstEntry['markid']);
                $this->db->where('subject_code', $group['subject_code']);
                $this->db->where('staffid', $firstEntry['staffid']);
                $att = $this->db->get()->row();
                if (!empty($att->att)) {
                    $total_attendance = $att->att;
                    break;
                }
            }
        }
    }
}

$display_attendance = $total_attendance > 0 ? $total_attendance : '';

    // Label based on type
    $label = in_array($type, ['lab', 'project']) ? "Practical " . $practicalCount++ : "Subject " . $subjectCount++;
    $values = [$label, $subject_with_section, $subject_name, $display_attendance, $contact_periods, ''];

    if (in_array($type, ['lab', 'project'])) {
        $practicalSubjects[] = [
            'code' => $subject_code,
            'display' => $subject_with_section,
            'markid' => $group['markid']
        ];
    } else {
        $theorySubjects[] = [
            'code' => $subject_code,
            'display' => $subject_with_section,
            'markid' => $group['markid']
        ];
    }

    // Auto page break
    $maxLines = 0;
    for ($i = 0; $i < count($values); $i++) {
        $lineCount = ceil($pdf->GetStringWidth($values[$i]) / ($widths[$i] - 2));
        $maxLines = max($maxLines, $lineCount);
    }
    $rowHeight = $lineHeight * max(1, $maxLines);

    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 10) {
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 9);
        for ($i = 0; $i < count($headers); $i++) {
            $x = $pdf->GetX();
            $y = $pdf->GetY();
            $pdf->Rect($x, $y, $widths[$i], $cellHeight);
            $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
            $pdf->SetXY($x + $widths[$i], $y);
        }
        $pdf->Ln($cellHeight);
        $pdf->SetFont('Arial', '', 9);
    }

    // Write row
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    for ($i = 0; $i < count($values); $i++) {
        $pdf->SetXY($x, $y);
        $pdf->MultiCell($widths[$i], $lineHeight, $values[$i], 0, 'L');
        $pdf->Rect($x, $y, $widths[$i], $rowHeight);
        $x += $widths[$i];
    }
    $pdf->SetXY($pdf->GetX(), $y + $rowHeight);
    $hasData = true;
}

if (!$hasData) {
    $pdf->Cell(array_sum($widths), 8, "No teaching data found", 1, 1, 'C');
}function pdfRowA2($pdf, $data, $widths, $rowHeight, $aligns = [])
{
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    foreach ($data as $i => $text) {
        $w = $widths[$i];
        $a = $aligns[$i] ?? 'C';

        // Draw border
        $pdf->Rect($x, $y, $w, $rowHeight);

        // Write text
        $pdf->MultiCell($w, 4, $text, 0, $a);

        // Move cursor right
        $x += $w;
        $pdf->SetXY($x, $y);
    }

    // Move to next row
    $pdf->SetXY($pdf->GetX() - array_sum($widths), $y + $rowHeight);
}

$subjectWidth   = 60;
$logbookWidth   = 20;
$courseWidth    = 20;
$testMarksWidth = 20;
$coeDateWidth   = 18;
$scoreWidth     = 15;

$widthsA2 = [
    $subjectWidth,
    $logbookWidth,
    $courseWidth,
    $testMarksWidth,
    $coeDateWidth,
    $coeDateWidth,
    $coeDateWidth,
    $scoreWidth
];

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A2 - Maintenance of Records", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Theory:", 0, 1, 'L');

$startX = $pdf->GetX();
$startY = $pdf->GetY();

$pdf->SetFont('Arial', 'B', 8);

// Row 1
$pdf->Cell($subjectWidth, 16, "Subject", 1, 0, 'C');

$pdf->SetFont('Arial', 'B', 7);
$pdf->MultiCell($logbookWidth, 5.3, "Logbook\nUpdated?\nYes/No", 1, 'C');
$pdf->SetXY($startX + $subjectWidth + $logbookWidth, $startY);

$pdf->MultiCell($courseWidth, 5.3, "Course\nCoverage?\nYes/No", 1, 'C');
$pdf->SetXY($startX + $subjectWidth + $logbookWidth + $courseWidth, $startY);

$pdf->MultiCell($testMarksWidth, 5.3, "Test Marks\nEntry?\nYes/No", 1, 'C');
$pdf->SetXY($startX + $subjectWidth + $logbookWidth + $courseWidth + $testMarksWidth, $startY);

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($coeDateWidth * 3, 8, "COE Portal Entry Dates", 1, 0, 'C');
$pdf->Cell($scoreWidth, 16, "Score", 1, 1, 'C');

// Row 2 (COE dates)
$pdf->SetXY(
    $startX + $subjectWidth + $logbookWidth + $courseWidth + $testMarksWidth,
    $startY + 8
);

$pdf->SetFont('Arial', 'B', 7);
$pdf->Cell($coeDateWidth, 8, "First", 1, 0, 'C');
$pdf->Cell($coeDateWidth, 8, "Second", 1, 0, 'C');
$pdf->Cell($coeDateWidth, 8, "Third", 1, 0, 'C');

$pdf->SetXY($startX, $startY + 16);
$pdf->SetFont('Arial', '', 8);

foreach ($theorySubjects as $subject) {
    $display = $subject['display']; // Subject + sections
    $code    = $subject['code'];
    $markid  = $subject['markid'] ?? null;

    // Get COE dates - you may need to modify this function to accept markid
    $coeDates = $this->get_coe_entry_dates_theory($username, $code, $year);

    // Calculate row height based on subject text
    $pdf->SetFont('Arial', '', 7);
    $lines = ceil($pdf->GetStringWidth($display) / ($subjectWidth - 4));
    $rowHeight = max(8, $lines * 4);
    $pdf->SetFont('Arial', '', 8);

    // Page break check
    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 15) {
        $pdf->AddPage();
        // Reprint header if needed (reuse header code)
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell($subjectWidth, 16, "Subject", 1, 0, 'C');
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->MultiCell($logbookWidth, 5.3, "Logbook\nUpdated?\nYes/No", 1, 'C');
        $pdf->SetXY($startX + $subjectWidth + $logbookWidth, $startY);
        $pdf->MultiCell($courseWidth, 5.3, "Course\nCoverage?\nYes/No", 1, 'C');
        $pdf->SetXY($startX + $subjectWidth + $logbookWidth + $courseWidth, $startY);
        $pdf->MultiCell($testMarksWidth, 5.3, "Test Marks\nEntry?\nYes/No", 1, 'C');
        $pdf->SetXY($startX + $subjectWidth + $logbookWidth + $courseWidth + $testMarksWidth, $startY);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell($coeDateWidth * 3, 8, "COE Portal Entry Dates", 1, 0, 'C');
        $pdf->Cell($scoreWidth, 16, "Score", 1, 1, 'C');
        $pdf->SetXY($startX + $subjectWidth + $logbookWidth + $courseWidth + $testMarksWidth, $startY + 8);
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Cell($coeDateWidth, 8, "First", 1, 0, 'C');
        $pdf->Cell($coeDateWidth, 8, "Second", 1, 0, 'C');
        $pdf->Cell($coeDateWidth, 8, "Third", 1, 0, 'C');
        $pdf->SetXY($startX, $startY + 16);
        $pdf->SetFont('Arial', '', 8);
    }

    // Render aligned row
    pdfRowA2(
        $pdf,
        [
            $display,
            '',
            '',
            '',
            $coeDates['1'] ?? 'N/A',
            $coeDates['2'] ?? 'N/A',
            $coeDates['3'] ?? 'N/A',
            ''
        ],
        $widthsA2,
        $rowHeight,
        ['L','C','C','C','C','C','C','C']
    );
}

//-----------------practical----------
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Lab Courses / Project work Phase I or II:", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);

// Define column widths
$w1 = 40; // Subject
$w2 = 35; // Logbook updated?
$w3 = 38; // Observation / Record Correction
$w4 = 20; // Model Test
$w5 = 42; // COE Web Portal entry
$w6 = 18; // Added for Score column

$colHeights = 15; // Set max height for all header cells

// Store header texts
$headers = [
    ['Subject', $w1],
    ["Logbook updated?\nYes/No", $w2],
    ["Observation / Record\nCorrection\nYes/No", $w3],
    ["Model\nTest", $w4],
    ["COE Web\nPortal Entry", $w5],
    ["Score", $w6],
];

// Header row — loop with proper alignment
$y = $pdf->GetY();
$x = $pdf->GetX();

foreach ($headers as $header) {
    list($text, $width) = $header;

    // Save current X, Y
    $x_current = $pdf->GetX();
    $y_current = $pdf->GetY();

    // Draw cell border
    $pdf->Rect($x_current, $y_current, $width, $colHeights);

    // Print multi-line manually centered
    $lines = explode("\n", $text);
    $lineHeight = $colHeights / count($lines);
    foreach ($lines as $i => $line) {
        $pdf->SetXY($x_current, $y_current + $i * $lineHeight);
        $pdf->Cell($width, $lineHeight, $line, 0, 0, 'C');
    }

    $pdf->SetXY($x_current + $width, $y_current);
}

$pdf->Ln($colHeights); 

// Data Rows
$pdf->SetFont('Arial', '', 10);
foreach ($practicalSubjects as $subject) {
    $display = $subject['display']; // Use the pre-formatted display with all sections
    $code = $subject['code'];
    $markid = $subject['markid'] ?? null;

    // Optional truncate if too long
    if (strlen($display) > 40) {
        $display = substr($display, 0, 37) . '...';
    }

    // Check if we need a page break
    if ($pdf->GetY() + 8 > $pdf->GetPageHeight() - 10) {
        $pdf->AddPage();
        // Reprint headers
        $y = $pdf->GetY();
        $x = $pdf->GetX();
        foreach ($headers as $header) {
            list($text, $width) = $header;
            $x_current = $pdf->GetX();
            $y_current = $pdf->GetY();
            $pdf->Rect($x_current, $y_current, $width, $colHeights);
            $lines = explode("\n", $text);
            $lineHeight = $colHeights / count($lines);
            foreach ($lines as $i => $line) {
                $pdf->SetXY($x_current, $y_current + $i * $lineHeight);
                $pdf->Cell($width, $lineHeight, $line, 0, 0, 'C');
            }
            $pdf->SetXY($x_current + $width, $y_current);
        }
        $pdf->Ln($colHeights);
        $pdf->SetFont('Arial', '', 10);
    }

    $entryDates = $this->get_coe_entry_dates_lab($username, $code, $year);

    $pdf->Cell($w1, 8, $display, 1);
    $pdf->Cell($w2, 8, "", 1);
    $pdf->Cell($w3, 8, "", 1);
    $pdf->Cell($w4, 8, "", 1);
    $pdf->Cell($w5, 8, $entryDates['first_entry'] ?? 'N/A', 1, 0, 'C');
    $pdf->Cell($w6, 8, "", 1);
    $pdf->Ln();
}

// === A3 – e-learning ===
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A3 - E-Learning Content Development", 0, 1, 'L');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(82, 8, "Details", 1, 0, 'C');
$pdf->Cell(25, 8, "Max. Marks", 1, 0, 'C');
$pdf->Cell(55, 8, "Description", 1, 0, 'C');
$pdf->Cell(30, 8, "Score", 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$a3_items = [
    "1. Quality of the Content" => 10,
    "2. Topic-wise summary" => 5,
    "3. Self assessment" => 5
];
foreach ($a3_items as $item => $marks) {
    $pdf->Cell(82, 8, $item, 1);
    $pdf->Cell(25, 8, $marks, 1, 0, 'C');
    $pdf->Cell(55, 8, '', 1, 0);
    $pdf->Cell(30, 8, '', 1, 1);
}
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A4 - UG / PG Project Guidance Phase I / Internally Funded Project", 0, 1, 'L');

$oddSemesterData = $this->get_project_guidance_data($username, 'odd', $year);

function printTableHeader($pdf) {
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(15, 8, "SI No.", 1, 0, 'C');
    $pdf->Cell(60, 8, "Title", 1, 0, 'C'); // Reduced from 70 to 60
    $pdf->Cell(35, 8, "UG/PG/Internal", 1, 0, 'C'); // Reduced from 40 to 35
    $pdf->Cell(55, 8, "Outcome - conf / paper etc", 1, 0, 'C'); // Reduced from 65 to 55
    $pdf->Cell(25, 8, "Score", 1, 1, 'C'); // Added Score column
    $pdf->SetFont('Arial', '', 10);
}

// function to split text into lines like MultiCell but without printing
function splitTextToLines($pdf, $text, $width) {
    $words = explode(' ', (string)$text);
    $lines = [];
    $currentLine = '';
    foreach ($words as $word) {
        $testLine = $currentLine ? $currentLine . ' ' . $word : $word;
        if ($pdf->GetStringWidth($testLine) > ($width - 2)) {
            $lines[] = $currentLine;
            $currentLine = $word;
        } else {
            $currentLine = $testLine;
        }
    }
    $lines[] = $currentLine;
    return $lines;
}

// ... existing code ...

printTableHeader($pdf);

$sl = 1;
if (!empty($oddSemesterData)) {
    foreach ($oddSemesterData as $row) {
        // Column data - Added empty score column
        $cols = [
            $sl,
           ucfirst(strtolower($row['title'] ?? '')),
            $row['type'] ?? '',
            $row['outcome'] ?? '',
            '' // Added empty score column
        ];
        $widths = [15, 60, 35, 55, 25]; // Added score width
        $aligns = ['C', 'L', 'C', 'L', 'C']; // Added center align for score

        // Split each column text into lines
        $colLines = [];
        $maxLines = 0;
        foreach ($cols as $i => $txt) {
            $lines = splitTextToLines($pdf, $txt, $widths[$i]);
            $colLines[$i] = $lines;
            $maxLines = max($maxLines, count($lines));
        }

        $rowHeight = $maxLines * 6;

        // Page break check
        if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 10) {
            $pdf->AddPage();
            printTableHeader($pdf);
        }

        // Print row with proper borders
        for ($line = 0; $line < $maxLines; $line++) {
            foreach ($cols as $i => $txt) {
                $border = 'LR'; // Default: Left + Right borders
                
                // First line of row: add TOP border
                if ($line === 0) $border = 'LRT';
                
                // Last line of row: add BOTTOM border
                if ($line === $maxLines - 1) $border = 'LRB';
                
                $pdf->Cell(
                    $widths[$i],
                    6,
                    $colLines[$i][$line] ?? '',
                    $border,
                    0,
                    $aligns[$i]
                );
            }
            $pdf->Ln();
        }

        $sl++;
    }
}
function pdfRow1($pdf, $data, $widths, $rowHeight, $aligns = [])
{
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    foreach ($data as $i => $text) {
        $w = $widths[$i];
        $a = $aligns[$i] ?? 'C';

        $pdf->Rect($x, $y, $w, $rowHeight);
        $pdf->MultiCell($w, 4, $text, 0, $a);

        $x += $w;
        $pdf->SetXY($x, $y);
    }

    $pdf->SetXY($pdf->GetX() - array_sum($widths), $y + $rowHeight);
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(
    0,
    8,
    "A5 - Identifying Weak Students, Counseling and Conducting Special Classes for them after the tests",
    0,
    1,
    'L'
);

$wSubject = 60;
$wStudents = 50;
$wHours = 40;
$wScore = 40;

$widthsA5 = [$wSubject, $wStudents, $wHours, $wScore];

// Print header
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($wSubject, 8, "Subject Code", 1, 0, 'C');
$pdf->Cell($wStudents, 8, "No. of Weak Students", 1, 0, 'C');
$pdf->Cell($wHours, 8, "No. of Hours", 1, 0, 'C');
$pdf->Cell($wScore, 8, "Score", 1, 1, 'C');

// Get data for both odd and even semesters? Or just the current one?
// Based on your code, it's filtering for 'odd' only - you might want to use $semester_type variable
$a5_data = $this->db->get_where('a5_weak_students', [
    'staff_id'      => $username,
    'year'          => $year,
    'semester_type' => 'odd'  // Use the passed semester_type instead of hardcoded 'odd'
])->result_array();

$pdf->SetFont('Arial', '', 9);

if (!empty($a5_data)) {
    $rowCount = 0;
    $totalRows = count($a5_data);
    
    foreach ($a5_data as $index => $row) {
        // Subject display
        $subject_display = $row['subject_code'];
        if (!empty($row['category'])) {
            $subject_display .= " (" . $row['category'] . ")";
        }

        // Calculate row height based on content
        $pdf->SetFont('Arial', '', 7);
        $lines = ceil($pdf->GetStringWidth($subject_display) / ($wSubject - 4));
        $rowHeight = max(8, $lines * 4);
        $pdf->SetFont('Arial', '', 9);

        // Check if we need a page break (considering footer space)
        $pageBreakPoint = $pdf->GetPageHeight() - 20; // Leave 20mm margin at bottom
        
        if ($pdf->GetY() + $rowHeight > $pageBreakPoint) {
            // Add new page
            $pdf->AddPage();
            
            // Reprint header on new page
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($wSubject, 8, "Subject Code", 1, 0, 'C');
            $pdf->Cell($wStudents, 8, "No. of Weak Students", 1, 0, 'C');
            $pdf->Cell($wHours, 8, "No. of Hours", 1, 0, 'C');
            $pdf->Cell($wScore, 8, "Score", 1, 1, 'C');
            $pdf->SetFont('Arial', '', 9);
            
            // Optional: Add a continuation note
            $pdf->SetFont('Arial', 'I', 8);
            $pdf->Cell(0, 4, "(Continued from previous page)", 0, 1, 'R');
            $pdf->SetFont('Arial', '', 9);
        }

        // Render row
        pdfRow1(
            $pdf,
            [
                $subject_display,
                $row['num_students'] ?? '0',
                $row['num_hours'] ?? '0',
                ''
            ],
            $widthsA5,
            $rowHeight,
            ['L', 'C', 'C', 'C']
        );
        
        $rowCount++;
    }
    
    // Optional: Add total row at the end if needed
    if ($rowCount > 0) {
        // Calculate totals
        $totalStudents = array_sum(array_column($a5_data, 'num_students'));
        $totalHours = array_sum(array_column($a5_data, 'num_hours'));
        
        // Check if we need a new page for total row
        if ($pdf->GetY() + 8 > $pageBreakPoint) {
            $pdf->AddPage();
            // Reprint header
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($wSubject, 8, "Subject Code", 1, 0, 'C');
            $pdf->Cell($wStudents, 8, "No. of Weak Students", 1, 0, 'C');
            $pdf->Cell($wHours, 8, "No. of Hours", 1, 0, 'C');
            $pdf->Cell($wScore, 8, "Score", 1, 1, 'C');
            $pdf->SetFont('Arial', '', 9);
        }
        
        // Add total row with bold font
        $pdf->SetFont('Arial', 'B', 9);
        pdfRow1(
            $pdf,
            [
                'TOTAL',
                $totalStudents,
                $totalHours,
                ''
            ],
            $widthsA5,
            8,
            ['L', 'C', 'C', 'C']
        );
        $pdf->SetFont('Arial', '', 9);
    }

} else {
    // No data found - single row
    pdfRow1(
        $pdf,
        ['No data found', '', '', ''],
        $widthsA5,
        8,
        ['C', 'C', 'C', 'C']
    );
}
$pdf->AddPage();
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A6- Results in University Exams (only theory subjects) Pass %", 0, 1, 'L');

/* ---------------- TABLE HEADER ---------------- */
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(20, 8, "S.No", 1, 0, 'C');
$pdf->Cell(52, 8, "Code", 1, 0, 'C'); 
$pdf->Cell(65, 8, "Title", 1, 0, 'C'); 
$pdf->Cell(35, 8, "Pass %", 1, 0, 'C');
$pdf->Cell(20, 8, "Score", 1, 1, 'C'); // Empty Score column header

/* ---------------- HELPER FUNCTION ---------------- */
function pdfRow($pdf, $data, $widths, $height, $aligns = [])
{
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    foreach ($data as $i => $text) {
        $w = $widths[$i];
        $a = $aligns[$i] ?? 'L';

        // Border
        $pdf->Rect($x, $y, $w, $height);

        // Text
        $pdf->MultiCell($w, 4, $text, 0, $a);

        // Move right
        $x += $w;
        $pdf->SetXY($x, $y);
    }

    // Next row
    $pdf->SetXY($pdf->GetX() - array_sum($widths), $y + $height);
}

/* ---------------- COLUMN WIDTHS ---------------- */
$widths = [20, 52, 65, 35, 20]; // All 5 columns including Score

/* ---------------- DATA PREPARATION ---------------- */
$pdf->SetFont('Arial', '', 9);
$subjectIndex = 1;

// Use the passed semester_type
$subjects = $this->getSubjectsByYearSemester($year, $semester_type='odd', $username);

// Group by subject code AND markid
$groupedSubjects = [];

foreach ($subjects as $subject) {
    $code = $subject['subcode'];
    $markid = isset($subject['markid']) ? $subject['markid'] : null;
    
    // Create composite key
    $composite_key = $code;
    if (!empty($markid)) {
        $composite_key .= '_' . $markid;
    } else {
        $composite_key .= '_alw';
    }

    if (!isset($groupedSubjects[$composite_key])) {
        $groupedSubjects[$composite_key] = [
            'code'        => $code,
            'markid'      => $markid,
            'title'       => $subject['title'] ?? '',
            'sections'    => [],
            'percentages' => []
        ];
    }

    $dept    = $subject['dept'] ?? '';
    $section = $subject['section'] ?? '';

    if ($dept || $section) {
        $dept_section = '';
        if (!empty($dept)) {
            $dept_section .= $dept;
        }
        if (!empty($section)) {
            if (!empty($dept)) {
                $dept_section .= '-';
            }
            $dept_section .= $section;
        }
        if (!empty($dept_section)) {
            $groupedSubjects[$composite_key]['sections'][] = $dept_section;
        }
    }

    $passData = $this->get_pass_percentage_data(
        $code,
        $username,
        $year,
        $semester_type='odd',
        $section,
        $subject['program'] ?? null
    );

    $percentage = (is_array($passData) && isset($passData['percentage'])) ? $passData['percentage'] : 0;
    
    // Only add non-zero percentages
    if ($percentage > 0) {
        $groupedSubjects[$composite_key]['percentages'][] = $percentage;
    }
}

/* ---------------- PRINT TABLE ROWS ---------------- */
if (empty($groupedSubjects)) {
    // No data found - with empty Score column
    pdfRow(
        $pdf,
        ['1', 'No data found', '', '', ''],
        $widths,
        8,
        ['C', 'L', 'L', 'C', 'C']
    );
} else {
    foreach ($groupedSubjects as $group) {
        $code_display = $group['code'];

        if (!empty($group['sections'])) {
            $sections = array_unique($group['sections']);
            sort($sections);
            $code_display .= " (" . implode(', ', $sections) . ")";
        }

        $title = $group['title'];

        // Calculate average percentage for this markid group
        $avg = 0;
        if (!empty($group['percentages'])) {
            $avg = round(array_sum($group['percentages']) / count($group['percentages']), 2);
        }

        $percentage_display = $avg > 0 ? $avg . '%' : 'N/A';

        /* ----- Calculate row height ----- */
        $pdf->SetFont('Arial', '', 7);
        $codeLines  = ceil($pdf->GetStringWidth($code_display) / ($widths[1] - 4));
        $titleLines = ceil($pdf->GetStringWidth($title) / ($widths[2] - 4));
        $rowHeight  = max(8, max($codeLines, $titleLines) * 4.5);
        $pdf->SetFont('Arial', '', 9);

        /* ----- Page break handling with margin ----- */
        $pageBreakPoint = $pdf->GetPageHeight() - 20; // Leave 20mm margin at bottom
        
        if ($pdf->GetY() + $rowHeight > $pageBreakPoint) {
            $pdf->AddPage();
            
            // Reprint header on new page
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(20, 8, "S.No", 1, 0, 'C');
            $pdf->Cell(50, 8, "Code", 1, 0, 'C');
            $pdf->Cell(65, 8, "Title", 1, 0, 'C');
            $pdf->Cell(35, 8, "Pass %", 1, 0, 'C');
            $pdf->Cell(20, 8, "Score", 1, 1, 'C');
            $pdf->SetFont('Arial', '', 9);
            
            // Optional: Add continuation note
            $pdf->SetFont('Arial', 'I', 8);
            $pdf->Cell(0, 4, "(Continued from previous page)", 0, 1, 'R');
            $pdf->SetFont('Arial', '', 9);
        }

        /* ----- Print row with empty Score column ----- */
        pdfRow(
            $pdf,
            [
                $subjectIndex++,
                $code_display,
                $title,
                $percentage_display,
                '' // Empty string for Score column
            ],
            $widths,
            $rowHeight,
            ['C', 'L', 'L', 'C', 'C']
        );
    }
}

// Add a line after A6 section
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A7 - Winning in International / National Competitions:", 0, 1, 'L');

// Table header
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(35, 10, "Level", 1, 0, 'C'); // Reduced from 40 to 35
$pdf->Cell(65, 10, "Name of the Competition", 1, 0, 'C'); // Reduced from 80 to 65
$pdf->Cell(60, 10, "Present Status (Won / progressed)", 1, 0, 'C'); // Reduced from 70 to 60
$pdf->Cell(30, 10, "Score", 1, 1, 'C'); // Added Score column

$pdf->SetFont('Arial', '', 10);

$levels = [
    'International' => 'International',
    'National / Regional' => 'National',
];

foreach ($levels as $displayName => $dbLevel) {
    $this->db->where('staff_id', $username);
    $this->db->where('year', $year);
    $this->db->where('semester_type', 'odd'); 
    $this->db->where('level', $dbLevel);

    $rows = $this->db->get('a7_competitions')->result_array();

    if (empty($rows)) {
        $pdf->Cell(35, 10, $displayName, 1, 0, 'C'); // Updated width
        $pdf->Cell(65, 10, '-', 1, 0, 'C'); // Updated width
        $pdf->Cell(60, 10, '-', 1, 0, 'C'); // Updated width
        $pdf->Cell(30, 10, '-', 1, 1, 'C'); // Added Score column
    } else {
      foreach ($rows as $row) {
    $lineHeight = 6;

    $competition = $row['competition_name'];
    $status = $row['status'];

    // --- Measure number of lines each column will need ---
    $nb1 = max(1, ceil($pdf->GetStringWidth($displayName) / 32)); // Updated width
    $nb2 = max(1, ceil($pdf->GetStringWidth($competition) / 60)); // Updated width
    $nb3 = max(1, ceil($pdf->GetStringWidth($status) / 55)); // Updated width

    $maxLines = max($nb1, $nb2, $nb3);
    $rowHeight = ($lineHeight * $maxLines) + 5; // add 2 units padding


    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 20) {
        $pdf->AddPage();

        // Re-add table header
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(35, 10, "Level", 1, 0, 'C');
        $pdf->Cell(65, 10, "Name of the Competition", 1, 0, 'C');
        $pdf->Cell(60, 10, "Present Status (Won / progressed)", 1, 0, 'C');
        $pdf->Cell(30, 10, "Score", 1, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
    }

    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // --- Draw cell borders manually ---
    $pdf->Rect($x, $y, 35, $rowHeight); // Updated width
    $pdf->Rect($x + 35, $y, 65, $rowHeight); // Updated width
    $pdf->Rect($x + 100, $y, 60, $rowHeight); // Updated width
    $pdf->Rect($x + 160, $y, 30, $rowHeight); // Added Score column

    // --- Print text inside ---
    // Level
    $pdf->SetXY($x, $y);
    $pdf->MultiCell(35, $lineHeight, $displayName, 0, 'C'); // Updated width

    // Competition
    $pdf->SetXY($x + 35, $y);
    $pdf->MultiCell(65, $lineHeight, $competition, 0, 'L'); // Updated width

    // Status
    $pdf->SetXY($x + 100, $y);
    $pdf->MultiCell(60, $lineHeight, $status, 0, 'L'); // Updated width

    // Score
    $pdf->SetXY($x + 160, $y);
    $pdf->MultiCell(30, $lineHeight, '', 0, 'C'); // Added Score column

    $pdf->SetY($y + $rowHeight);
}


    }
}


//==================== EVEN SEMESTER ====================
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Part A. Teaching related activities for EVEN Semester", 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A1 - Teaching Load", 0, 1, 'L');

$headers = ["No.", "Subject Code", "Title", "Total No. of Hours Taken", "Contact Periods per Week", "Score"];
$widths  = [20, 45, 55, 35, 30, 12];
$lineHeight = 4;
$cellHeight = 10;

function drawTableHeader($pdf, $headers, $widths, $cellHeight, $lineHeight) {
    $pdf->SetFont('Arial', 'B', 9);
    for ($i = 0; $i < count($headers); $i++) {
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Rect($x, $y, $widths[$i], $cellHeight);
        $pdf->MultiCell($widths[$i], $lineHeight, $headers[$i], 0, 'C');
        $pdf->SetXY($x + $widths[$i], $y);
    }
    $pdf->Ln($cellHeight);
}

drawTableHeader($pdf, $headers, $widths, $cellHeight, $lineHeight);

$pdf->SetFont('Arial', '', 9);
$subjectCount = 1;
$practicalCount = 1;
$hasData = false;
$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 10;
$breakThreshold = $pageHeight - $bottomMargin;

// Get teaching data (make sure this query includes markid)
$even_teaching_data = $this->get_even_sem_teaching_load($year, $username);

// Debug: Check what data we're getting
error_log("Teaching data count: " . count($even_teaching_data));

// Group subjects by subject code AND markid for A1 display
$grouped_a1_subjects = [];

foreach ($even_teaching_data as $row) {
    $code = strtoupper(trim($row['subcode'] ?? ''));
    $section = strtoupper(trim($row['section'] ?? ''));
    $dept = strtoupper(trim($row['dept'] ?? ''));
    $program = $row['program'] ?? '';
    $sem = $row['sem'] ?? null;
    $markid = $row['markid'] ?? null;
    
    error_log("Processing subject: $code, program: $program, sem: $sem, markid: $markid");

    // If markid wasn't included in the query, try to get it
    if (empty($markid) && !empty($sem)) {
        $this->db->select('markid');
        $this->db->from('sublink');
        $this->db->where([
            'subcode' => $code,
            'section' => $section,
            'program' => $program,
            'sem' => $sem,
            'staffid' => $username,
        ]);
        $markid_row = $this->db->get()->row_array();
        $markid = $markid_row['markid'] ?? null;
    }
    
    // Create composite key based on markid
    $composite_key = $code;
    if (!empty($markid)) {
        $composite_key .= '_' . $markid;
    }

    if (!isset($grouped_a1_subjects[$composite_key])) {
        $details = $this->get_subject_details($code);
        $subject_name = $details['subject_name'] ?? '(Subject Not Found)';
        $type = strtolower($details['type'] ?? 'theory');
        $contact_periods = $details['contact_periods'] ?? '';
        
        $grouped_a1_subjects[$composite_key] = [
            'code' => $code,
            'markid' => $markid,
            'title' => $subject_name,
            'type' => $type,
            'contact_periods' => $contact_periods,
            'sections' => [],
            'entries' => [],
            'total_attendance' => 0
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
        $grouped_a1_subjects[$composite_key]['sections'][$section_display] = $section_display;
    }
    
    // Store entry for later attendance calculation
    $grouped_a1_subjects[$composite_key]['entries'][] = [
        'markid' => $markid,
        'total_hours' => $row['total_hours'] ?? 0
    ];
}

// Calculate attendance for each grouped subject
foreach ($grouped_a1_subjects as &$group) {
    $total_attendance = 0;
    
    foreach ($group['entries'] as $entry) {
        $markid = $entry['markid'];
        $attendance = 0;
        
        if (!empty($entry['total_hours'])) {
            // Additional workload with manual hours
            $attendance = (float)$entry['total_hours'];
        } elseif ($markid) {
            if (in_array($group['type'], ['lab', 'project'])) {
                // For lab/project subjects
                $this->db->select_sum('att', 'total_attendance');
                $this->db->from('attendance_lab');
                $this->db->where([
                    'markid' => $markid,
                    'subject_code' => $group['code'],
                    'staffid' => $username
                ]);
                $att = $this->db->get()->row();
                $attendance = (float)($att->total_attendance ?? 0);
            } else {
                // For theory subjects
                $this->db->select_sum('att', 'total_attendance');
                $this->db->from('attendance_r2021');
                $this->db->where([
                    'markid' => $markid,
                    'subject_code' => $group['code'],
                    'staffid' => $username
                ]);
                $this->db->where_in('cat', [1, 2, 3, 4]);
                $att = $this->db->get()->row();
                $attendance = (float)($att->total_attendance ?? 0);

                // Fallback to other tables only if no data found
                if ($attendance == 0) {
                    $tables = ['attendance_general', 'attendance_eg', 'attendance_r2025'];
                    foreach ($tables as $tbl) {
                        $this->db->select_sum('att', 'total_attendance');
                        $this->db->from($tbl);
                        $this->db->where([
                            'markid' => $markid,
                            'subject_code' => $group['code'],
                            'staffid' => $username
                        ]);
                        $this->db->where_in('cat', [1, 2, 3, 4]);
                        $att = $this->db->get()->row();
                        if (!empty($att->total_attendance) && $att->total_attendance > 0) {
                            $attendance = (float)$att->total_attendance;
                            break;
                        }
                    }
                }
            }
        }
        
        $total_attendance += $attendance;
    }
    
    $group['total_attendance'] = $total_attendance;
}

$pdf->SetFont('Arial', '', 9);

foreach ($grouped_a1_subjects as $composite_key => $group) {

    // -------- Subject Code with Common Sections --------
    $sections = array_values($group['sections']);
    sort($sections);
    $codeDisplay = $group['code'];
    if (!empty($sections)) {
        $codeDisplay .= ' (' . implode(', ', $sections) . ')';
    }

    // -------- Label --------
    $label = in_array($group['type'], ['lab', 'project'])
        ? 'Practical ' . $practicalCount++
        : 'Subject ' . $subjectCount++;

    // -------- Total Hours --------
    $totalHours = $group['total_attendance'] > 0 ? $group['total_attendance'] : '';

    // -------- Calculate Row Height --------
    $pdf->SetFont('Arial', '', 7);
    $linesCode  = ceil($pdf->GetStringWidth($codeDisplay) / ($widths[1] - 4));
    $linesTitle = ceil($pdf->GetStringWidth($group['title']) / ($widths[2] - 4));
    $maxLines   = max(1, $linesCode, $linesTitle);
    $rowHeight  = $maxLines * $lineHeight;
    $pdf->SetFont('Arial', '', 9);

    // -------- Page Break --------
    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 10) {
        $pdf->AddPage();
        drawTableHeader($pdf, $headers, $widths, $cellHeight, $lineHeight);
        $pdf->SetFont('Arial', '', 9);
    }

    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // -------- No --------
    $pdf->Rect($x, $y, $widths[0], $rowHeight);
    $pdf->Cell($widths[0], $rowHeight, $label, 0, 0, 'C');

    // -------- Subject Code --------
    $pdf->Rect($x + $widths[0], $y, $widths[1], $rowHeight);
    $pdf->SetXY($x + $widths[0], $y);
    $pdf->SetFont('Arial', '', 7);
    $pdf->MultiCell($widths[1], $lineHeight, $codeDisplay, 0, 'L');

    // -------- Title --------
    $pdf->Rect($x + $widths[0] + $widths[1], $y, $widths[2], $rowHeight);
    $pdf->SetXY($x + $widths[0] + $widths[1], $y);
    $pdf->MultiCell($widths[2], $lineHeight, $group['title'], 0, 'L');

    $pdf->SetFont('Arial', '', 9);

    // -------- Hours --------
    $pdf->Rect($x + $widths[0] + $widths[1] + $widths[2], $y, $widths[3], $rowHeight);
    $pdf->SetXY($x + $widths[0] + $widths[1] + $widths[2], $y);
    $pdf->Cell($widths[3], $rowHeight, $totalHours, 0, 0, 'C');

    // -------- Contact Periods --------
    $pdf->Rect($x + $widths[0] + $widths[1] + $widths[2] + $widths[3], $y, $widths[4], $rowHeight);
    $pdf->Cell($widths[4], $rowHeight, $group['contact_periods'], 0, 0, 'C');

    // -------- Score (empty) --------
    $pdf->Rect($x + $widths[0] + $widths[1] + $widths[2] + $widths[3] + $widths[4], $y, $widths[5], $rowHeight);
    $pdf->Cell($widths[5], $rowHeight, '', 0, 0, 'C');

    // -------- Move to Next Row --------
    $pdf->SetXY($x, $y + $rowHeight);
}

// Create separate arrays for theory and practical
$grouped_theory = [];
$grouped_practical = [];

foreach ($grouped_a1_subjects as $composite_key => $group) {
    if (!in_array($group['type'], ['lab', 'project'])) {
        $grouped_theory[$composite_key] = $group;
    } else {
        $grouped_practical[$composite_key] = $group;
    }
}

// Continue with A2 section...
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A2 Maintenance of Records", 0, 1, 'L');

// -------------------- Theory Section --------------------
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Theory:", 0, 1, 'L');

// Starting positions
$startX_even = $pdf->GetX();
$startY_even = $pdf->GetY();

// Column widths - increased subject width for grouped codes
$w1 = 45;     // Subject (increased for grouped codes with multiple sections)
$w2 = 30;     // Logbook updated? 
$w3 = 30;     // Course coverage?
$w4 = 28;     // Test Marks Entry
$w5 = 48;     // COE Web Portal entry (total width for three subcolumns)
$w6 = 18;     // Score column
$w_sub = $w5 / 3; // Width of each sub-column under COE

$headerHeight = 16;

// Function to reprint theory header
function reprintTheoryHeader($pdf, $w1, $w2, $w3, $w4, $w5, $w6, $w_sub, $headerHeight) {
    $startX = $pdf->GetX();
    $startY = $pdf->GetY();
    
    $headers = [
        ['Subject', $w1],
        ["Logbook entry updated?\nYes/No", $w2],
        ["Course coverage?\nYes/No", $w3],
        ["Test Marks Entry", $w4],
    ];

    $pdf->SetFont('Arial', 'B', 8);
    foreach ($headers as [$text, $width]) {
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->Rect($x, $y, $width, $headerHeight);
        $lines = explode("\n", $text);
        $lineHeight = $headerHeight / count($lines);

        foreach ($lines as $i => $line) {
            $pdf->SetXY($x, $y + $i * $lineHeight);
            $pdf->Cell($width, $lineHeight, $line, 0, 0, 'C');
        }

        $pdf->SetXY($x + $width, $y); 
    }

    // Draw merged cell for "COE Web Portal entry dates"
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->Rect($x, $y, $w5, 8);
    $pdf->SetXY($x, $y);
    $pdf->Cell($w5, 8, "COE Web Portal entry dates", 0, 0, 'C');

    // Score column header (merged)
    $pdf->SetXY($x + $w5, $y);
    $pdf->Rect($x + $w5, $y, $w6, $headerHeight);
    $pdf->SetXY($x + $w5, $y + ($headerHeight/2) - 4);
    $pdf->Cell($w6, 8, "Score", 0, 0, 'C');

    // Sub-Headers: First, Second, Third
    $pdf->SetXY($x, $y + 8);
    $pdf->SetFont('Arial', 'B', 7);
    $pdf->Cell($w_sub, 8, "First", 1, 0, 'C');
    $pdf->Cell($w_sub, 8, "Second", 1, 0, 'C');
    $pdf->Cell($w_sub, 8, "Third", 1, 0, 'C');

    // Move below header section
    $pdf->SetXY($startX, $startY + $headerHeight);
    $pdf->SetFont('Arial', '', 8);
    
    return $pdf->GetY();
}

// Print initial theory header
reprintTheoryHeader($pdf, $w1, $w2, $w3, $w4, $w5, $w6, $w_sub, $headerHeight);

// ----------- ROWS FOR THEORY SUBJECTS -----------
foreach ($grouped_theory as $composite_key => $group) {
    // Build subject label with all sections
    $subjectLabel = $group['code'];
    if (!empty($group['sections'])) {
        $unique_sections = array_values($group['sections']);
        sort($unique_sections);
        $subjectLabel .= " (" . implode(', ', $unique_sections) . ")";
    }

    $coeDates = $this->get_coe_entry_dates_theory($username, $group['code'], $year);

    // Calculate required height based on text wrapping
    $pdf->SetFont('Arial', '', 7);
    $subjectLines = ceil($pdf->GetStringWidth($subjectLabel) / ($w1 - 4));
    $rowHeight = max(6, $subjectLines * 4);
    $pdf->SetFont('Arial', '', 8);
    
    // Check page break
    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 15) {
        $pdf->AddPage();
        reprintTheoryHeader($pdf, $w1, $w2, $w3, $w4, $w5, $w6, $w_sub, $headerHeight);
    }
    
    // Store current position
    $yStart = $pdf->GetY();
    $xStart = $pdf->GetX();
    
    // Subject cell with MultiCell for wrapping
    $pdf->SetFont('Arial', '', 7);
    $pdf->MultiCell($w1, 4, $subjectLabel, 1, 'L');
    $pdf->SetFont('Arial', '', 8);
    
    $actualRowHeight = $pdf->GetY() - $yStart;

    // Draw the rest of the row
    $pdf->SetXY($xStart + $w1, $yStart);
    $pdf->Cell($w2, $actualRowHeight, "", 1, 0, 'C');
    $pdf->Cell($w3, $actualRowHeight, "", 1, 0, 'C');
    $pdf->Cell($w4, $actualRowHeight, "", 1, 0, 'C');

    $pdf->SetFont('Arial', '', 7);
    $pdf->Cell($w_sub, $actualRowHeight, $coeDates['1'] ?? 'N/A', 1, 0, 'C');
    $pdf->Cell($w_sub, $actualRowHeight, $coeDates['2'] ?? 'N/A', 1, 0, 'C');
    $pdf->Cell($w_sub, $actualRowHeight, $coeDates['3'] ?? 'N/A', 1, 0, 'C');
    
    // Score column (empty)
    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell($w6, $actualRowHeight, "", 1, 1, 'C');
    
    $pdf->SetXY($xStart, $yStart + $actualRowHeight);
}

// -------------------- Practical Section --------------------
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, "For Lab Courses / Project work Phase I or II:", 0, 1, 'L');

// Adjusted column widths
$w1_p = 43; // Subject (increased for grouped codes)
$w2_p = 30; // Logbook updated?
$w3_p = 35; // Observation / Record Correction
$w4_p = 22; // Model Test
$w5_p = 34; // COE Web Portal entry
$w6_p = 18; // Score column
$headerHeight_p = 13;

// Function to reprint practical header
function reprintPracticalHeader($pdf, $w1_p, $w2_p, $w3_p, $w4_p, $w5_p, $w6_p, $headerHeight_p) {
    $startX = $pdf->GetX();
    $startY = $pdf->GetY();
    
    $headers_p = [
        ['Subject', $w1_p],
        ["Logbook updated?\nYes / No", $w2_p],
        ["Observation / Record\nCorrection\nYes/No", $w3_p],
        ["Model Test", $w4_p],
        ["COE Web Portal entry", $w5_p],
        ["Score", $w6_p],
    ];

    $pdf->SetFont('Arial', 'B', 8);
    foreach ($headers_p as [$text, $width]) {
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->Rect($x, $y, $width, $headerHeight_p);
        $lines = explode("\n", $text);
        $lineHeight = $headerHeight_p / count($lines);

        foreach ($lines as $i => $line) {
            $pdf->SetXY($x, $y + $i * $lineHeight);
            $pdf->Cell($width, $lineHeight, $line, 0, 0, 'C');
        }

        $pdf->SetXY($x + $width, $y);
    }
    
    $pdf->SetXY($startX, $startY + $headerHeight_p);
    $pdf->SetFont('Arial', '', 8);
    
    return $pdf->GetY();
}

// Print initial practical header
reprintPracticalHeader($pdf, $w1_p, $w2_p, $w3_p, $w4_p, $w5_p, $w6_p, $headerHeight_p);

// ----------- ROWS FOR PRACTICAL SUBJECTS -----------
foreach ($grouped_practical as $composite_key => $group) {
    // Build subject label with all sections
    $subjectLabel = $group['code'];
    if (!empty($group['sections'])) {
        $unique_sections = array_values($group['sections']);
        sort($unique_sections);
        $subjectLabel .= " (" . implode(', ', $unique_sections) . ")";
    }

    $entryDates = $this->get_coe_entry_dates_lab($username, $group['code'], $year);
    $coeEntryDate = $entryDates['first_entry'] ?? 'N/A';

    // Calculate required height based on text wrapping
    $pdf->SetFont('Arial', '', 7);
    $subjectLines = ceil($pdf->GetStringWidth($subjectLabel) / ($w1_p - 4));
    $rowHeight = max(8, $subjectLines * 4);
    $pdf->SetFont('Arial', '', 8);
    
    // Check page break
    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 15) {
        $pdf->AddPage();
        reprintPracticalHeader($pdf, $w1_p, $w2_p, $w3_p, $w4_p, $w5_p, $w6_p, $headerHeight_p);
    }
    
    // Store current position
    $yStart = $pdf->GetY();
    $xStart = $pdf->GetX();
    
    // Subject cell with MultiCell for wrapping
    $pdf->SetFont('Arial', '', 7);
    $pdf->MultiCell($w1_p, 4, $subjectLabel, 1, 'L');
    $pdf->SetFont('Arial', '', 9);
    
    $actualRowHeight = $pdf->GetY() - $yStart;
    
    // Draw the rest of the row
    $pdf->SetXY($xStart + $w1_p, $yStart);
    $pdf->Cell($w2_p, $actualRowHeight, "", 1, 0, 'C');
    $pdf->Cell($w3_p, $actualRowHeight, "", 1, 0, 'C');
    $pdf->Cell($w4_p, $actualRowHeight, "", 1, 0, 'C');
    
    $pdf->SetFont('Arial', '', 7);
    $pdf->Cell($w5_p, $actualRowHeight, $coeEntryDate, 1, 0, 'C');
    
    // Score column (empty)
    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell($w6_p, $actualRowHeight, "", 1, 1, 'C');
    
    $pdf->SetXY($xStart, $yStart + $actualRowHeight);
}
// ====================================
// A3 = e-learning content development
// ====================================
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A3 - E-Learning Content Development", 0, 1, 'L');


$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(80, 8, "Details", 1, 0, 'C'); // Reduced from 100 to 80
$pdf->Cell(25, 8, "Max. Marks", 1, 0, 'C'); // Reduced from 30 to 25
$pdf->Cell(50, 8, "Description", 1, 0, 'C'); // Reduced from 60 to 50
$pdf->Cell(35, 8, "Score", 1, 1, 'C'); // Added Score column


$pdf->SetFont('Arial', '', 10);
$a3_items = [
    "1.Quality of the Content" => 10,
    "2.Topic-wise summary" => 5,
    "3.Self assessment" => 5
];

foreach ($a3_items as $item => $marks) {
    $pdf->Cell(80, 8, $item, 1);
    $pdf->Cell(25, 8, $marks, 1, 0, 'C');
    $pdf->Cell(50, 8, '', 1, 0);
    $pdf->Cell(35, 8, '', 1, 1); // Added Score column data
}

// Function to print table header (reusable)

function printProjectGuidanceTable($pdf, $data, $sectionTitle) {
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, $sectionTitle, 0, 1, 'L');

    // Create helper function to calculate lines without accessing protected properties
    $calculateLines = function($text, $maxWidth) use ($pdf) {
        $text = trim((string)$text);
        if ($text === '') return 1;
        
        $lines = 1;
        $currentWidth = 0;
        $spaceWidth = $pdf->GetStringWidth(' ');
        $words = explode(' ', $text);
        
        foreach ($words as $word) {
            $wordWidth = $pdf->GetStringWidth($word);
            // Add space width if not first word in line
            $addWidth = $currentWidth > 0 ? $spaceWidth + $wordWidth : $wordWidth;
            
            if ($currentWidth + $addWidth <= $maxWidth) {
                $currentWidth += $addWidth;
            } else {
                $lines++;
                $currentWidth = $wordWidth;
            }
        }
        return $lines;
    };

    printTableHeader($pdf);

    $sl = 1;
    $bottom_margin = 25; // Increased margin for safety
    $line_height = 6;

    if (!empty($data)) {
        foreach ($data as $row) {
            // Calculate lines for each cell - updated widths
            $titleLines = $calculateLines($row['title'] ?? '', 60); // Reduced from 70 to 60
            $typeLines = $calculateLines($row['type'] ?? '', 35); // Reduced from 40 to 35
            $outcomeLines = $calculateLines($row['outcome'] ?? '', 55); // Reduced from 65 to 55
            $scoreLines = 1; // Score column typically has short text
            
            // Serial number always fits in 1 line
            $rowHeight = max(1, $titleLines, $typeLines, $outcomeLines) * $line_height;
            
            // Check page space
            $currentY = $pdf->GetY();
            if ($currentY + $rowHeight > ($pdf->GetPageHeight() - $bottom_margin)) {
                $pdf->AddPage();
                printTableHeader($pdf);
                $currentY = $pdf->GetY();
            }

            $startY = $currentY;
            $x = $pdf->GetX();

            // Draw cells with vertical centering
            // SL Column
            $pdf->Rect($x, $startY, 15, $rowHeight);
            $pdf->SetXY($x, $startY + ($rowHeight - $line_height)/2);
            $pdf->Cell(15, $line_height, $sl++, 0, 0, 'C');
            
            // Title Column
            $pdf->Rect($x+15, $startY, 60, $rowHeight); // Reduced from 70 to 60
            $pdf->SetXY($x+15, $startY);
            $pdf->MultiCell(60, $line_height, ucfirst(mb_strtolower($row['title'] ?? '', 'UTF-8')), 0, 'L'); // Updated width

            // Type Column
            $pdf->Rect($x+75, $startY, 35, $rowHeight); // Updated X position and width
            $pdf->SetXY($x+75, $startY + ($rowHeight - $line_height)/2);
            $pdf->Cell(35, $line_height, $row['type'] ?? '', 0, 0, 'C'); // Updated width

            // Outcome Column
            $pdf->Rect($x+110, $startY, 55, $rowHeight); // Updated X position and width
            $pdf->SetXY($x+110, $startY);
            $pdf->MultiCell(55, $line_height, $row['outcome'] ?? '', 0, 'L'); // Updated width

            // Score Column - Added
            $pdf->Rect($x+165, $startY, 25, $rowHeight); // Added Score column
            $pdf->SetXY($x+165, $startY + ($rowHeight - $line_height)/2);
            $pdf->Cell(25, $line_height, '', 0, 0, 'C'); // Empty score data
            
            $pdf->SetY($startY + $rowHeight);
        }
    }
}

$pdf->Ln(3);
$evenSemesterData = $this->get_project_guidance_data($username, 'even', $year);
printProjectGuidanceTable($pdf, $evenSemesterData, "A4 - UG / PG Project Guidance / Internally Funded Project");


// Description Footer
//$pdf->Ln(5);
//$pdf->SetFont('Arial', 'I', 10);
//$pdf->MultiCell(0, 6, "Guiding UG / PG project : 3 marks / 4 marks per project respectively\nFor completed Internally Funded student project : 3 marks per project", 0, 'L');
// === A5 – Identifying weak students ===
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A5 - Identifying Weak Students, Counseling and Conducting Special Classes for them after the tests", 0, 1, 'L');

// Table Headers - Increased Subject Code width for longer text with categories
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(60, 8, "Subject Code", 1, 0, 'C');
$pdf->Cell(50, 8, "No. of Weak Students", 1, 0, 'C');
$pdf->Cell(40, 8, "No. of Hours", 1, 0, 'C');
$pdf->Cell(40, 8, "Score", 1, 1, 'C');

// Fetch A5 Data for even semester
$a5_data = $this->db->get_where('a5_weak_students', [
    'staff_id' => $username,
    'year' => $year,
    'semester_type' => 'even'
])->result_array();

$pdf->SetFont('Arial', '', 9);

if (!empty($a5_data)) {
    foreach ($a5_data as $row) {
        // Format subject code with category (department-section)
        $subject_display = $row['subject_code'] ?? '';
        
        // Add category if it exists and is not empty
        if (!empty($row['category']) && trim($row['category']) !== '') {
            $subject_display .= " (" . $row['category'] . ")";
        }
        
        // Calculate required height based on text wrapping for subject code
        $pdf->SetFont('Arial', '', 7);
        $subjectLines = ceil($pdf->GetStringWidth($subject_display) / (60 - 4));
        $rowHeight = max(8, $subjectLines * 4);
        $pdf->SetFont('Arial', '', 9);
        
        // Check page break
        if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 10) {
            $pdf->AddPage();
            // Reprint headers
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(60, 8, "Subject Code", 1, 0, 'C');
            $pdf->Cell(50, 8, "No. of Weak Students", 1, 0, 'C');
            $pdf->Cell(40, 8, "No. of Hours", 1, 0, 'C');
            $pdf->Cell(40, 8, "Score", 1, 1, 'C');
            $pdf->SetFont('Arial', '', 9);
        }
        
        // Store current position
        $currentX = $pdf->GetX();
        $currentY = $pdf->GetY();
        
        // Subject Code cell with MultiCell for wrapping
        $pdf->SetFont('Arial', '', 7);
        $pdf->MultiCell(60, 4, $subject_display, 1, 'L');
        $pdf->SetFont('Arial', '', 9);
        
        // Get the actual height used by MultiCell
        $rowHeight = $pdf->GetY() - $currentY;
        
        // Move to next column
        $pdf->SetXY($currentX + 60, $currentY);
        
        // No. of Weak Students cell
        $pdf->Cell(50, $rowHeight, $row['num_students'] ?? '0', 1, 0, 'C');
        
        // No. of Hours cell
        $pdf->Cell(40, $rowHeight, $row['num_hours'] ?? '0', 1, 0, 'C');
        
        // Score cell (empty)
        $pdf->Cell(40, $rowHeight, '', 1, 1, 'C');
        
        // Move to next row
        $pdf->SetXY($currentX, $currentY + $rowHeight);
    }
} else {
    // No data found
    $pdf->Cell(60, 8, "No data found", 1);
    $pdf->Cell(50, 8, "", 1);
    $pdf->Cell(40, 8, "", 1);
    $pdf->Cell(40, 8, "", 1, 1);
}
$pdf->AddPage();
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12); // Increased from 11 to 12
$pdf->Cell(0, 8, "A6 - Results in University Exams (Only Theory Subjects) - Pass %", 0, 1, 'L');

/* ================= TABLE HEADER ================= */
$pdf->SetFont('Arial', 'B', 11); // Increased from 10 to 11
$pdf->Cell(20, 8, "S.No", 1, 0, 'C');
$pdf->Cell(40, 8, "Code", 1, 0, 'C');
$pdf->Cell(70, 8, "Title", 1, 0, 'C');
$pdf->Cell(30, 8, "Pass %", 1, 0, 'C');
$pdf->Cell(30, 8, "Score", 1, 1, 'C');

$pdf->SetFont('Arial', '', 10); // Increased from 9 to 10
$subjectIndex = 1;

/* ================= FETCH SUBJECTS ================= */
// Make sure to use the correct semester_type variable
$subjects = $this->getSubjectsByYearSemester($year, $semester_type='even', $username);

/* ================= GROUP SUBJECTS BY CODE AND MARKID ================= */
$grouped_subjects = [];

foreach ($subjects as $subject) {

    $code    = $subject['subcode'];
    $title   = $subject['title'] ?? '';
    $section = $subject['section'] ?? '';
    $dept    = $subject['dept'] ?? '';
    $program = $subject['program'] ?? null;
    $markid  = $subject['markid'] ?? null;
    
    // Create composite key based on markid
    $composite_key = $code;
    if (!empty($markid)) {
        $composite_key .= '_' . $markid;
    }

    if (!isset($grouped_subjects[$composite_key])) {
        $grouped_subjects[$composite_key] = [
            'code' => $code,
            'markid' => $markid,
            'title' => $title,
            'sections' => [],
            'percentages' => []
        ];
    }

    // Section display (CSE-A, MECH-B)
    $section_display = '';
    if ($dept !== '' || $section !== '') {
        $section_display = $dept;
        if (!empty($section)) {
            if (!empty($dept)) {
                $section_display .= '-';
            }
            $section_display .= $section;
        }
        if (!empty($section_display)) {
            $grouped_subjects[$composite_key]['sections'][$section_display] = $section_display;
        }
    }

    // Pass percentage
    $passData = $this->get_pass_percentage_data(
        $code,
        $username,
        $year,
        $semester_type='even', // Use the variable, not hardcoded 'even'
        $section,
        $program
    );

    $percentage = (is_array($passData) && isset($passData['percentage']))
        ? $passData['percentage']
        : 0;

    $grouped_subjects[$composite_key]['percentages'][] = $percentage;
}

/* ================= DISPLAY TABLE ================= */
foreach ($grouped_subjects as $group) {

    // Code display with sections
    $code_display = $group['code'];
    if (!empty($group['sections'])) {
        $sections = array_values($group['sections']);
        sort($sections);
        $code_display .= " (" . implode(', ', $sections) . ")";
    }

    // Average pass %
    $percentages = array_filter($group['percentages']); // Remove zero values
    $avg = !empty($percentages)
        ? round(array_sum($percentages) / count($percentages), 2)
        : 0;

    $percentage_display = $avg > 0 ? $avg . "%" : "N/A";

    /* -------- ROW HEIGHT CALCULATION (adjusted for larger font) -------- */
    $pdf->SetFont('Arial', '', 8); // Increased from 7 to 8 for calculation
    $codeLines  = ceil($pdf->GetStringWidth($code_display) / 38); // Adjusted divisor
    $titleLines = ceil($pdf->GetStringWidth($group['title']) / 68); // Adjusted divisor
    $lines = max($codeLines, $titleLines, 1);
    $rowHeight = max(10, $lines * 5); // Increased base height
    $pdf->SetFont('Arial', '', 10); // Back to data font

    /* -------- PAGE BREAK -------- */
    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 15) {
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 11); // Header font on new page
        $pdf->Cell(20, 8, "S.No", 1, 0, 'C');
        $pdf->Cell(40, 8, "Code", 1, 0, 'C');
        $pdf->Cell(70, 8, "Title", 1, 0, 'C');
        $pdf->Cell(30, 8, "Pass %", 1, 0, 'C');
        $pdf->Cell(30, 8, "Score", 1, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        
        // Optional: Add continuation note
        $pdf->SetFont('Arial', 'I', 9);
        $pdf->Cell(0, 4, "(Continued from previous page)", 0, 1, 'R');
        $pdf->SetFont('Arial', '', 10);
    }

    /* -------- DRAW ROW -------- */
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // S.No
    $pdf->Rect($x, $y, 20, $rowHeight);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(20, $rowHeight, $subjectIndex++, 0, 0, 'C');

    // Code
    $pdf->Rect($x + 20, $y, 40, $rowHeight);
    $pdf->SetXY($x + 20, $y);
    $pdf->SetFont('Arial', '', 8); // Slightly smaller for wrapped text
    $pdf->MultiCell(40, 5, $code_display, 0, 'L'); // Increased line height

    // Title
    $pdf->Rect($x + 60, $y, 70, $rowHeight);
    $pdf->SetXY($x + 60, $y);
    $pdf->MultiCell(70, 5, $group['title'], 0, 'L'); // Increased line height

    $pdf->SetFont('Arial', '', 10);

    // Pass %
    $pdf->Rect($x + 130, $y, 30, $rowHeight);
    $pdf->SetXY($x + 130, $y);
    $pdf->Cell(30, $rowHeight, $percentage_display, 0, 0, 'C');

    // Score (empty)
    $pdf->Rect($x + 160, $y, 30, $rowHeight);
    $pdf->Cell(30, $rowHeight, '', 0, 0, 'C');

    // Move cursor
    $pdf->SetXY($x, $y + $rowHeight);
}
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "A7 - Winning in International / National Competitions:", 0, 1, 'L');

// Table header
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(35, 10, "Level", 1, 0, 'C'); // Reduced from 40 to 35
$pdf->Cell(65, 10, "Name of the Competition", 1, 0, 'C'); // Reduced from 80 to 65
$pdf->Cell(60, 10, "Present Status (Won / progressed)", 1, 0, 'C'); // Reduced from 70 to 60
$pdf->Cell(30, 10, "Score", 1, 1, 'C'); // Added Score column

$pdf->SetFont('Arial', '', 10);

$levels = [
    'International' => 'International',
    'National / Regional' => 'National',
];

foreach ($levels as $displayName => $dbLevel) {
    $this->db->where('staff_id', $username);
    $this->db->where('year', $year);
    $this->db->where('semester_type', 'even'); 
    $this->db->where('level', $dbLevel);

    $rows = $this->db->get('a7_competitions')->result_array();

    if (empty($rows)) {
        $pdf->Cell(35, 10, $displayName, 1, 0, 'C'); // Updated width
        $pdf->Cell(65, 10, '-', 1, 0, 'C'); // Updated width
        $pdf->Cell(60, 10, '-', 1, 0, 'C'); // Updated width
        $pdf->Cell(30, 10, '-', 1, 1, 'C'); // Added Score column
    } else {
      foreach ($rows as $row) {
    $lineHeight = 6;

    $competition = $row['competition_name'];
    $status = $row['status'];

    // --- Measure number of lines each column will need ---
    $nb1 = max(1, ceil($pdf->GetStringWidth($displayName) / 32)); // Updated width
    $nb2 = max(1, ceil($pdf->GetStringWidth($competition) / 60)); // Updated width
    $nb3 = max(1, ceil($pdf->GetStringWidth($status) / 55)); // Updated width

    $maxLines = max($nb1, $nb2, $nb3);
    $rowHeight = ($lineHeight * $maxLines) + 5; // add 2 units padding


    if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 20) {
        $pdf->AddPage();

        // Re-add table header
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(35, 10, "Level", 1, 0, 'C');
        $pdf->Cell(65, 10, "Name of the Competition", 1, 0, 'C');
        $pdf->Cell(60, 10, "Present Status (Won / progressed)", 1, 0, 'C');
        $pdf->Cell(30, 10, "Score", 1, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
    }

    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // --- Draw cell borders manually ---
    $pdf->Rect($x, $y, 35, $rowHeight); // Updated width
    $pdf->Rect($x + 35, $y, 65, $rowHeight); // Updated width
    $pdf->Rect($x + 100, $y, 60, $rowHeight); // Updated width
    $pdf->Rect($x + 160, $y, 30, $rowHeight); // Added Score column

    // --- Print text inside ---
    // Level
    $pdf->SetXY($x, $y);
    $pdf->MultiCell(35, $lineHeight, $displayName, 0, 'C'); // Updated width

    // Competition
    $pdf->SetXY($x + 35, $y);
    $pdf->MultiCell(65, $lineHeight, $competition, 0, 'L'); // Updated width

    // Status
    $pdf->SetXY($x + 100, $y);
    $pdf->MultiCell(60, $lineHeight, $status, 0, 'L'); // Updated width

    // Score
    $pdf->SetXY($x + 160, $y);
    $pdf->MultiCell(30, $lineHeight, '', 0, 'C'); // Added Score column

    $pdf->SetY($y + $rowHeight);
}


    }
}

return $pdf;


   
}

public function generate_b_pdf($year, $username) {
    require_once(APPPATH . 'plugins/fpdf.php');

    // Create PDF with custom footer
    $pdf = new class extends FPDF {
        function Footer() {
            // Set timezone to India
            $originalTimezone = date_default_timezone_get();
            date_default_timezone_set('Asia/Kolkata');
            
            // Position at 1.5 cm from bottom
            $this->SetY(-15);
            
            // Add horizontal line (1px height, full width)
            $this->SetDrawColor(0); // Black line
            $this->Line($this->GetX(), $this->GetY(), $this->GetX() + 190, $this->GetY());
            
            // Move below the line
            $this->SetY($this->GetY() + 2);
            
            // Footer text in desired format
            $this->SetFont('Arial','I',8);
            $this->SetTextColor(0); // Black text
            $this->Cell(
                0,
                6,
                'Generated on ' . date('j F Y') . ' at ' . date('H:i:s'),
                0,
                0,
                'C'
            );
            
            // Restore original timezone
            date_default_timezone_set($originalTimezone);
        }
    };

    $pdf->AddPage();

   $pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Part B. Involvement of faculty in research related activities", 0, 1, 'C');
$pdf->Ln(5);

// Section Header
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B1 - Research Guidance (M.S. / PhD.)", 0, 1, 'L');

// Table Header - Added "Score" column as empty
$headers = ["Scholar", "Project / Title of the Research", "Since when", "FT / PT", "Status update", "Score"];
$widths = [25, 72, 20, 20, 35, 20]; // Adjusted widths to accommodate score column
$aligns = ['C', 'L', 'C', 'C', 'L', 'C'];
$lineHeight = 6;

// Fetch Data - No need to select score field since it's empty
$this->db->select('register_no, title, year, mode, status');
$this->db->from('research_guidance');
$this->db->where('staffid', $username);
$query = $this->db->get();

if ($query->num_rows() > 0) {
    $data = $query->result_array();
    
    // Draw table header
    $pdf->SetFont('Arial', 'B', 9);
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C');
    }
    $pdf->Ln();
    
    $pdf->SetFont('Arial', '', 9);
    
    foreach ($data as $row) {
        // Prepare row data - Score column will be empty
        $rowData = [
            $row['register_no'],
            ucwords(strtolower($row['title'])),  
            $row['year'],
            $row['mode'],
            $row['status'],
            "" // Empty score column
        ];
        
        // Check if we need a new page (leave at least 20mm for footer)
        if ($pdf->GetY() > 250 - $lineHeight * 3) {
            $pdf->AddPage();
            
            // Redraw table header on new page
            $pdf->SetFont('Arial', 'B', 9);
            foreach ($headers as $i => $header) {
                $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C');
            }
            $pdf->Ln();
            $pdf->SetFont('Arial', '', 9);
        }
        
        // Calculate the maximum number of lines needed for this row
        $maxLines = 1;
        $textLines = [];
        
        for ($i = 0; $i < count($rowData); $i++) {
            // Split text into lines based on cell width
            $text = $rowData[$i];
            $textWidth = $pdf->GetStringWidth($text);
            
            // Prevent division by zero - handle empty text
            if ($textWidth == 0) {
                $maxCharsPerLine = 10; // Default value for empty cells
            } else {
                $charWidth = $textWidth / max(1, strlen($text));
                $maxCharsPerLine = floor($widths[$i] / $charWidth);
            }
            
            if ($maxCharsPerLine <= 0) $maxCharsPerLine = 1;
            
            $wrappedText = wordwrap($text, $maxCharsPerLine, "\n", true);
            $lines = explode("\n", $wrappedText);
            $textLines[$i] = $lines;
            $maxLines = max($maxLines, count($lines));
        }
        
        $rowHeight = $lineHeight * $maxLines;
        
        // Issue a page break first if needed
        if ($pdf->GetY() + $rowHeight > 250) {
            $pdf->AddPage();
            
            // Redraw table header on new page
            $pdf->SetFont('Arial', 'B', 9);
            foreach ($headers as $i => $header) {
                $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C');
            }
            $pdf->Ln();
            $pdf->SetFont('Arial', '', 9);
        }
        
        // Draw each cell
        for ($i = 0; $i < count($rowData); $i++) {
            $x = $pdf->GetX();
            $y = $pdf->GetY();
            
            // Draw the border
            $pdf->Rect($x, $y, $widths[$i], $rowHeight);
            
            // Print the text with proper alignment
            $lines = $textLines[$i];
            for ($j = 0; $j < count($lines); $j++) {
                $pdf->SetXY($x, $y + ($j * $lineHeight));
                $pdf->Cell($widths[$i], $lineHeight, $lines[$j], 0, 0, $aligns[$i]);
            }
            
            // Move to next cell position
            $pdf->SetXY($x + $widths[$i], $y);
        }
        
        // Move to next line
        $pdf->SetXY($pdf->GetX() - array_sum($widths), $pdf->GetY() + $rowHeight);
    }
} else {
    // Draw table header even for no data
    $pdf->SetFont('Arial', 'B', 9);
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C');
    }
    $pdf->Ln();
    
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(array_sum($widths), 8, "No data found", 1, 1, 'C');
}

$pdf->AddPage();
// B2 - Research Output

/*$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B2 - Research Output", 0, 1, 'L');

$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 5,
    "List research output and identify nature of classification\n" .
    "Classification as Patent / Intl. Journal Paper / National Journal Paper / Intl Conf paper etc.\n" .
    "(Please mention only published papers. Do not include accepted papers)\n" .
    "Please attach the 1st page of the published paper as proof.",
    0, 'L');
$pdf->Ln(2);

// Fetch B2 articles
$this->db->select('article_id');
$this->db->from('article_preferences');
$this->db->where('selection', 'B2');
$this->db->where('staff_id', $username);
if (!empty($year)) {
    $this->db->where('year', $year);
}
$b2_articles = $this->db->get()->result_array();
$b2_article_ids = array_column($b2_articles, 'article_id');

if (empty($b2_article_ids)) {
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(0, 8, "No Research Output Data Found.", 1, 1, 'C');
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

    // Table Headers - Added "Score" column
    $headers = ["SI. No", "Article ID", "Title", "Authors", "Published In", "Type", "Indexed", "Quartile", "Score"];
    $widths  = [12, 18, 35, 30, 30, 20, 14, 12, 18]; // Adjusted widths to accommodate score column
    $aligns  = ['C', 'C', 'L', 'L', 'L', 'C', 'C', 'C', 'C'];
    $lineHeight = 5;

    // Function to print table headers
    function printTableHeaders($pdf, $headers, $widths) {
        $pdf->SetFont('Arial', 'B', 8);
        foreach ($headers as $i => $header) {
            $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C');
        }
        $pdf->Ln();
    }

    // Initial header print
    printTableHeaders($pdf, $headers, $widths);

    $pdf->SetFont('Arial', '', 8);
    $count = 1;
    $pageHeight = $pdf->GetPageHeight();
    $bottomMargin = 20;
    $threshold = $pageHeight - $bottomMargin;

    foreach ($selectedArticles as $article) {
        // Prepare row data - Added empty score column
        $publishedInfo = $article['journal'] . ', ' . $article['published_in'] . ', ' .
                         $article['volumeno'] . ' (' . $article['issueno'] . ') ' .
                         $article['pageno_from'] . '-' . $article['pageno_to'];

        $row = [
            $count++,
            $article['article_id'],
            ucwords(strtolower($article['title'])),
            $article['authors'],
            $publishedInfo,
            ucwords(trim(($article['journal_type'] ?? '') . ' ' . ($article['article_type'] ?? ''))),
            $article['indexed'],
            strtoupper(trim((string)($article['quartile'] ?? ''))),
            "" // Empty score column
        ];

        // Calculate max row height using temporary PDF
        $tempPdf = new FPDF();
        $tempPdf->AddPage();
        $tempPdf->SetFont('Arial', '', 8);
        $maxHeight = 0;
        
        foreach ($row as $i => $cellContent) {
            $tempPdf->setXY(0, 0);
            $y1 = $tempPdf->GetY();
            $tempPdf->MultiCell($widths[$i], $lineHeight, $cellContent ?? '', 0, $aligns[$i]);
            $y2 = $tempPdf->GetY();
            $cellHeight = $y2 - $y1;
            $maxHeight = max($maxHeight, $cellHeight);
        }

        // Page break check
        if ($pdf->GetY() + $maxHeight > $threshold) {
            $pdf->AddPage();
            printTableHeaders($pdf, $headers, $widths);
        }

        $x_start = $pdf->GetX();
        $y_start = $pdf->GetY();

        // Draw cell borders first
        $cumulativeWidth = 0;
        for ($i = 0; $i < count($headers); $i++) {
            $pdf->Rect($x_start + $cumulativeWidth, $y_start, $widths[$i], $maxHeight);
            $cumulativeWidth += $widths[$i];
        }

        // Output content (critical fix: reset Y position after each cell)
        $cumulativeWidth = 0;
        for ($i = 0; $i < count($row); $i++) {
            $pdf->SetXY($x_start + $cumulativeWidth, $y_start);
            $currentY = $pdf->GetY(); // Remember start position
            $pdf->MultiCell($widths[$i], $lineHeight, $row[$i] ?? '', 0, $aligns[$i]);
            $pdf->SetY($currentY); // Reset to row top
            $cumulativeWidth += $widths[$i];
        }

        // Move to next line position
        $pdf->SetY($y_start + $maxHeight);
    }
}
// ... [B2 table code] ...

// Start B3 section with page break check
$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 20;
$threshold = $pageHeight - $bottomMargin;
$requiredSpace = 25; // Space for B3 header + spacing

if ($pdf->GetY() + $requiredSpace > $threshold) {
    $pdf->AddPage();
}*/
// -------------------------------------------------------------
// B2 - Unified Table (Patents + Research Output)
// -------------------------------------------------------------

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B2 - Research Output", 0, 1, 'L');
$pdf->Ln(1);
$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 5,
    "List research output and identify nature of classification\n" .
    "Classification as Patent / Intl. Journal Paper / National Journal Paper / Intl Conf paper etc.\n" .
    "(Please mention only published papers. Do not include accepted papers)\n" .
    "Please attach the 1st page of the published paper as proof.",
    0, 'L');
$pdf->Ln(2);


// -------------------------------------------------------------
// 1. FETCH PATENTS
// -------------------------------------------------------------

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
$this->db->join('patent_authors', 'patent.patent_id = patent_authors.patent_id', 'left');
$this->db->group_start();
$this->db->where('patent.staffid', $username);
$this->db->or_where("EXISTS (SELECT 1 FROM patent_authors pa WHERE pa.patent_id = patent.patent_id AND pa.empcode = '{$username}')");
$this->db->group_end();
$this->db->group_by('patent.patent_id');
$this->db->order_by('patent.created_at', 'DESC');
$patentData = $this->db->get()->result_array();

// -------------------------------------------------------------
// 2. FETCH B2 ARTICLES
// -------------------------------------------------------------

$this->db->select('article_id');
$this->db->from('article_preferences');
$this->db->where('selection', 'B2');
$this->db->where('staff_id', $username);
if (!empty($year)) {
    $this->db->where('year', $year);
}
$b2_articles = $this->db->get()->result_array();
$b2_article_ids = array_column($b2_articles, 'article_id');

$selectedArticles = [];
if (!empty($b2_article_ids)) {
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
}

// -------------------------------------------------------------
// 3. BUILD UNIFIED MERGED TABLE
// -------------------------------------------------------------

$mergedRows = [];
$count = 1;

// ---------------- PATENTS ----------------
foreach ($patentData as $pt) {

    $date = !empty($pt['grant_no']) ? $pt['date_of_grant'] : $pt['date_of_publication'];
    $typeDisplay = !empty($pt['grant_no']) ? "Granted" : "Published";

    $mergedRows[] = [
        'si_no'    => $count++,
        'id'       => $pt['patent_id'],
        'title'    => $pt['patent_title'],
        'authors'  => $pt['authors'],
        'published'=> $date,
       'type' => "Patent - " . $typeDisplay,

        'indexed'  => "",
        'quartile' => "",
        'score'    => ""
    ];
}

// ---------------- ARTICLES ----------------
foreach ($selectedArticles as $a) {

    $publishedInfo =
        $a['journal'] . ', ' . $a['published_in'] . ', Vol ' .
        $a['volumeno'] . '(' . $a['issueno'] . '), ' .
        $a['pageno_from'] . '-' . $a['pageno_to'];

    $mergedRows[] = [
        'si_no'    => $count++,
        'id'       => $a['article_id'],
        'title'    => ucwords(strtolower($a['title'])),
        'authors'  => $a['authors'],
        'published'=> $publishedInfo,
        'type'     => ucwords(trim(($a['journal_type'] ?? '') . ' ' . ($a['article_type'] ?? ''))),
        'indexed'  => $a['indexed'],
        'quartile' => strtoupper(trim((string)($a['quartile'] ?? ''))),
        'score'    => ""
    ];
}

// -------------------------------------------------------------
// 4. PRINT UNIFIED TABLE
// -------------------------------------------------------------
// -------------------------------------------------------------
// TABLE HEADERS
// -------------------------------------------------------------

$headers = [
    "SI. No", "Article / Patent ID", "Title", "Authors",
    "Published In", "Type", "Indexed", "Quartile", "Score"
];

$widths = [10, 28, 38, 35, 32, 18, 12, 12, 12];
$aligns = ['C','C','L','L','L','C','C','C','C'];
$lineHeight = 5;

// PRINT TABLE HEADERS
function printUnifiedHeaders($pdf, $headers, $widths) {
    $pdf->SetFont('Arial', 'B', 8);
    foreach ($headers as $i => $h) {
        $pdf->Cell($widths[$i], 8, $h, 1, 0, 'C');
    }
    $pdf->Ln();
}

printUnifiedHeaders($pdf, $headers, $widths);
$pdf->SetFont('Arial', '', 8);

$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 15;     // Space from bottom
$threshold = $pageHeight - $bottomMargin;

// -------------------------------------------------------------
// PRINT MERGED ROWS WITH PERFECT PAGE BREAK HANDLING
// -------------------------------------------------------------

foreach ($mergedRows as $row) {

    $cols = array_values($row);

    // ----------------------------------
    // 1. Calculate height using temp PDF
    // ----------------------------------
    $temp = new FPDF();
    $temp->AddPage();
    $temp->SetFont('Arial', '', 8);

    $maxHeight = 0;

    foreach ($cols as $i => $text) {
        $temp->SetXY(0,0);
        $y1 = $temp->GetY();
        $temp->MultiCell($widths[$i], $lineHeight, $text, 0, $aligns[$i]);
        $y2 = $temp->GetY();
        $h = $y2 - $y1;

        if ($h > $maxHeight) $maxHeight = $h;
    }

    // ----------------------------------
    // 2. PAGE BREAK BEFORE DRAWING ROW
    // ----------------------------------
    if ($pdf->GetY() + $maxHeight > $threshold) {
        $pdf->AddPage();
        printUnifiedHeaders($pdf, $headers, $widths);
    }

    // ----------------------------------
    // 3. DRAW BORDER + CONTENT
    // ----------------------------------
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $currentX = $x;

    // Draw row border
    for ($i = 0; $i < count($cols); $i++) {
        $pdf->Rect($currentX, $y, $widths[$i], $maxHeight);
        $currentX += $widths[$i];
    }

    // Print content inside row
    $currentX = $x;
    foreach ($cols as $i => $text) {
        $pdf->SetXY($currentX, $y);
        $startY = $pdf->GetY();

        $pdf->MultiCell($widths[$i], $lineHeight, $text, 0, $aligns[$i]);

        // Reset Y to top of row so next cell aligns properly
        $pdf->SetY($startY);

        $currentX += $widths[$i];
    }

    // Move cursor to next row
    $pdf->SetY($y + $maxHeight);
}


// ... [B2 table code] ...

// Start B3 section with page break check
$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 20;
$threshold = $pageHeight - $bottomMargin;
$requiredSpace = 25; // Space for B3 header + spacing

if ($pdf->GetY() + $requiredSpace > $threshold) {
    $pdf->AddPage();
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B3 - Motivating Students to Do Research", 0, 1, 'L');
$pdf->Ln(2);

// Get B3 article IDs
$this->db->select('article_id');
$this->db->from('article_preferences');
$this->db->where('selection', 'B3');
$this->db->where('staff_id', $username);
if (!empty($year)) {
    $this->db->where('year', $year);
}
$b3_articles = $this->db->get()->result_array();
$b3_article_ids = array_column($b3_articles, 'article_id');

if (empty($b3_article_ids)) {
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(0, 8, "No Student Research Projects Found.", 1, 1, 'C');
} else {
    // Fetch article data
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

    // Table settings - Added "Score" column
    $headers = ["SI. No", "Article ID", "Title", "Authors", "Published In", "Type", "Indexed", "Quartile", "Score"];
    $widths  = [12, 18, 35, 30, 30, 20, 14, 12, 18]; // Adjusted widths to accommodate score column
    $aligns  = ['C', 'C', 'L', 'L', 'L', 'C', 'C', 'C', 'C'];
    $lineHeight = 5;
    $headerHeight = 8;
    
    // Create temporary PDF for height measurement
    $tempPDF = new FPDF();
    $tempPDF->AddPage();
    $tempPDF->SetFont('Arial', '', 8);

    // Print table headers (first page)
    $pdf->SetFont('Arial', 'B', 8);
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], $headerHeight, $header, 1, 0, 'C');
    }
    $pdf->Ln();
    $pdf->SetFont('Arial', '', 8);

    $count = 1;
    foreach ($selectedArticles as $article) {
        // Prepare row data - Added empty score column
        $publishedInfo = $article['journal'] . ', ' . $article['published_in'] . ', ' .
                         $article['volumeno'] . ' (' . $article['issueno'] . ') ' .
                         $article['pageno_from'] . '-' . $article['pageno_to'];

        $row = [
            (string)$count++,
            (string)$article['article_id'],
            (string)$article['title'],
            (string)$article['authors'],
            (string)($article['journal'] ?? '') . ', ' . (string)($article['published_in'] ?? '') . ', ' .
            (string)($article['volumeno'] ?? '') . ' (' . (string)($article['issueno'] ?? '') . ') ' .
            (string)($article['pageno_from'] ?? '') . '-' . (string)($article['pageno_to'] ?? ''),
            ucwords(trim((string)($article['journal_type'] ?? '') . ' ' . (string)($article['article_type'] ?? ''))),
            (string)($article['indexed'] ?? ''),
            strtoupper(trim((string)($article['quartile'] ?? ''))),
            "" // Empty score column
        ];

        // Measure row height using tempPDF
        $x_temp = 0;
        $y_temp = 0;
        $maxHeight = 0;
        $tempPDF->setXY($x_temp, $y_temp);
        for ($i = 0; $i < count($row); $i++) {
            $tempPDF->SetXY($x_temp, $y_temp);
            $y1 = $tempPDF->GetY();
            $tempPDF->MultiCell($widths[$i], $lineHeight, $row[$i], 0, $aligns[$i]);
            $y2 = $tempPDF->GetY();
            $cellHeight = $y2 - $y1;
            $maxHeight = max($maxHeight, $cellHeight);
            $x_temp += $widths[$i];
        }

        // Page break check (add 5mm buffer)
        if ($pdf->GetY() + $maxHeight > $threshold - 5) {
            $pdf->AddPage();
            // Reprint headers on new page
            $pdf->SetFont('Arial', 'B', 8);
            foreach ($headers as $i => $header) {
                $pdf->Cell($widths[$i], $headerHeight, $header, 1, 0, 'C');
            }
            $pdf->Ln();
            $pdf->SetFont('Arial', '', 8);
        }

        // Draw row
        $x_start = $pdf->GetX();
        $y_start = $pdf->GetY();
        $cumulativeWidth = 0;

        for ($i = 0; $i < count($row); $i++) {
            $x = $x_start + $cumulativeWidth;
            $y = $y_start;
            
            // Draw cell border
            $pdf->Rect($x, $y, $widths[$i], $maxHeight);
            
            // Output text
            $pdf->SetXY($x, $y);
            $pdf->MultiCell($widths[$i], $lineHeight, $row[$i], 0, $aligns[$i]);
            
            $cumulativeWidth += $widths[$i];
        }

        // Move to next line position
        $pdf->SetY($y_start + $maxHeight);
    }
}
// ===============================
// B4 - Conferences Organized / MMTTP
// ===============================
$pdf->AddPage();
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B4 - Conferences Organized / MMTTP Attended", 0, 1, 'L');

$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 5,
    "List the events organized or MMTTP attended.\n" .
    "Classify as International Conf / National Conf / FDP / STTP / Workshop etc / Malaviya Mission Teacher Training Program attended.",
    0, 'L');
$pdf->Ln(2);

// Fetch B4 data from DB
$this->db->select('event, from_date, to_date, organizer, classification');
$this->db->from('conference_organized');
$this->db->where('staffid', $username);

if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_date = "{$matches[1]}-07-01";
    $end_date = "{$matches[2]}-06-30";
    $this->db->where("from_date >=", $start_date);
    $this->db->where("from_date <=", $end_date);
}

$this->db->order_by('from_date', 'ASC');
$b4_records = $this->db->get()->result_array();

// Table headers - Added "Score" column
$headers = ["Event Name", "Date of Event", "Organizer / Role", "Classification", "Score"];
$widths = [60, 30, 45, 30, 18]; // Adjusted widths to accommodate score column
$aligns = ['L', 'L', 'L', 'L', 'C'];
$lineHeight = 5;

// Function to reprint headers
function printB4Headers($pdf, $headers, $widths) {
    $pdf->SetFont('Arial', 'B', 9);
    foreach ($headers as $i => $h) {
        $pdf->Cell($widths[$i], 7, $h, 1, 0, 'C');
    }
    $pdf->Ln();
    $pdf->SetFont('Arial', '', 9);
}

// Print header once
printB4Headers($pdf, $headers, $widths);

if (count($b4_records) === 0) {
    $pdf->Cell(array_sum($widths), 8, 'No Conference / MMTTP Data Found.', 1, 1, 'C');
} else {
    foreach ($b4_records as $row) {
        $event = mb_convert_case(mb_strtolower($row['event'] ?? '', 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        $organizer = (string)($row['organizer'] ?? '');
        $class = (string)($row['classification'] ?? '');

        $from = $row['from_date'] ? date('d-m-Y', strtotime($row['from_date'])) : '';
        $to   = $row['to_date'] ? date('d-m-Y', strtotime($row['to_date'])) : '';
        $dateRange = ($from && $to && $from != $to) ? "$from to $to" : $from;

        // Prepare row data - Added empty score column
        $data = [$event, $dateRange, $organizer, $class, ""]; // Empty score column

        // --- Step 1: Calculate row height manually ---
        $maxHeight = 0;
        foreach ($data as $i => $text) {
            // Approximate number of lines = ceil(string width / cell width)
            $strWidth = $pdf->GetStringWidth($text);
            $nb = max(1, ceil($strWidth / $widths[$i]));
            $h = $lineHeight * $nb;
            if ($h > $maxHeight) $maxHeight = $h;
        }

        // --- Step 2: Check if page break needed ---
        $usableHeight = $pdf->GetPageHeight() - 20; // bottom margin
        if ($pdf->GetY() + $maxHeight > $usableHeight) {
            $pdf->AddPage();
            printB4Headers($pdf, $headers, $widths);
        }

        // --- Step 3: Draw row ---
        $x_start = $pdf->GetX();
        $y_start = $pdf->GetY();

        foreach ($data as $i => $text) {
            $x = $x_start + array_sum(array_slice($widths, 0, $i));
            $y = $y_start;
            $pdf->Rect($x, $y, $widths[$i], $maxHeight);
            $pdf->SetXY($x, $y);
            $pdf->MultiCell($widths[$i], $lineHeight, (string)$text, 0, $aligns[$i]);
        }

        $pdf->SetY($y_start + $maxHeight);
    }
}
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B5 - Citations and h-index", 0, 1, 'L');
$pdf->Ln(2);

// Column Setup
$headers = ['Metric', 'Google Scholar', 'Scopus', 'Marks'];
$widths = [65, 40, 40, 30];
$aligns = ['L', 'C', 'C', 'C'];
$lineHeight = 7;

// Fetch from DB - Try with Year Filter First
$this->db->select('*');
$this->db->from('citations_hindex');
$this->db->where('staffid', $username);

if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_date = "{$matches[1]}-07-01";
    $end_date = "{$matches[2]}-06-30";
    $this->db->where('time >=', $start_date);
    $this->db->where('time <=', $end_date);
}

$this->db->order_by('time', 'DESC');
$this->db->limit(1);
$queryB5 = $this->db->get();

// If no data for the academic year, get latest regardless of date
if ($queryB5->num_rows() === 0) {
    $this->db->select('*');
    $this->db->from('citations_hindex');
    $this->db->where('staffid', $username);
    $this->db->order_by('time', 'DESC');
    $this->db->limit(1);
    $queryB5 = $this->db->get();
}

// Table Header
$pdf->SetFont('Arial', 'B', 9);
foreach ($headers as $i => $header) {
    $pdf->Cell($widths[$i], $lineHeight, $header, 1, 0, 'C');
}
$pdf->Ln();

// Table Data
$pdf->SetFont('Arial', '', 9);

if ($queryB5->num_rows() > 0) {
    $row = $queryB5->row_array();

    $dataRows = [
        ['Total No. of citations', $row['gtotal_citations'] ?? '0', $row['stotal_citations'] ?? '0', ''],
        ['h-index', $row['ghindex'] ?? '0', $row['shindex'] ?? '0', ''],
        ['Citations in the current Year', $row['gcurrent_citation'] ?? '0', $row['scurrent_citation'] ?? '0', ''],
    ];

    foreach ($dataRows as $rowData) {
        foreach ($rowData as $i => $cell) {
            $pdf->Cell($widths[$i], $lineHeight, $cell, 1, 0, $aligns[$i]);
        }
        $pdf->Ln();
    }

} else {
    $pdf->Cell(array_sum($widths), $lineHeight + 1, "No data available.", 1, 1, 'C');
}

// Set Section Title
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B6 - Funded Projects", 0, 1, 'L');
$pdf->Ln(3);

// Table Setup - Added "Score" column
$headers = ['Project Name', 'Funding Agency', 'Period', 'Amount in Rs.', 'PI / Co-PI', 'Status', 'Score'];
$widths = [55, 30, 20, 20, 20, 18, 18]; // Adjusted widths to accommodate score column
$aligns  = ['L', 'L', 'C', 'R', 'C', 'C', 'C'];
$lineHeight = 6;

// Table Header
$pdf->SetFont('Arial', 'B', 8);
foreach ($headers as $i => $header) {
    $pdf->Cell($widths[$i], $lineHeight, $header, 1, 0, 'C');
}
$pdf->Ln();

// Fetch Academic Year from input
$username = $this->session->userdata('username');
$year = $this->input->get('year'); 

$academic_start = null;
$academic_end = null;
if (!empty($year) && preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $academic_start = "{$matches[1]}-07-01";
    $academic_end = "{$matches[2]}-06-30";
}

// Build Query
$this->db->select("fp.project_name, fp.funding_agency, fp.funded_from, fp.funded_to, 
                   fp.amount_rs, fp.current_status,
                   CASE 
                        WHEN fpf.staff_id = '$username' THEN fpf.role
                        WHEN fp.staffid = '$username' THEN 'PI'
                        ELSE ''
                   END AS faculty_role");
$this->db->from('funded_projects fp');
$this->db->join('funded_project_faculty fpf', 'fp.project_id = fpf.project_id', 'left');
$this->db->group_start();
    $this->db->where('fpf.staff_id', $username);
    $this->db->or_where('fp.staffid', $username);
$this->db->group_end();

// Apply overlapping academic year filter
if ($academic_start && $academic_end) {
    $this->db->group_start();
        $this->db->where('fp.funded_from <=', $academic_end);
        $this->db->group_start();
            $this->db->where('fp.funded_to >=', $academic_start);
            $this->db->or_where('fp.funded_to IS NULL', null, false); 
        $this->db->group_end();
    $this->db->group_end();
}

$this->db->group_by('fp.project_id');
$queryB6 = $this->db->get();

// Page setup
$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 20; // Adjust as needed
$threshold = $pageHeight - $bottomMargin;
$currentY = $pdf->GetY();

// Table Rows
if ($queryB6->num_rows() > 0) {
    foreach ($queryB6->result_array() as $row) {
        $period = '';
        if (!empty($row['funded_from']) && !empty($row['funded_to'])) {
            $period = date('Y', strtotime($row['funded_from'])) . ' - ' . date('Y', strtotime($row['funded_to']));
        } elseif (!empty($row['funded_from'])) {
            $period = date('Y', strtotime($row['funded_from'])) . ' - Present';
        }

        // Prepare row data - Added empty score column
        $cells = [
            $row['project_name'],
            $row['funding_agency'],
            $period,
            number_format((float)$row['amount_rs']),
            $row['faculty_role'],
            $row['current_status'],
            "" // Empty score column
        ];

        $maxLines = 1;
        foreach ($cells as $i => $text) {
            $wrapWidth = $widths[$i] - 2;
            $lineCount = 0;
            foreach (explode("\n", $text) as $line) {
                $lineCount += max(1, ceil($pdf->GetStringWidth($line) / $wrapWidth));
            }
            $maxLines = max($maxLines, $lineCount);
        }
        $rowHeight = $lineHeight * $maxLines;

        // Page break check
        if ($pdf->GetY() + $rowHeight > $threshold) {
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 8);
            foreach ($headers as $i => $header) {
                $pdf->Cell($widths[$i], $lineHeight, $header, 1, 0, 'C');
            }
            $pdf->Ln();
        }

        $yStart = $pdf->GetY();
        foreach ($cells as $i => $text) {
            $x = $pdf->GetX();

            // Draw cell border
            $pdf->Rect($x, $yStart, $widths[$i], $rowHeight);

            // Output text
            $pdf->MultiCell($widths[$i], $lineHeight, $text, 0, $aligns[$i]);

            // Reset position for next column
            $pdf->SetXY($x + $widths[$i], $yStart);
        }

        // Move to next row
        $pdf->SetY($yStart + $rowHeight);
    }
}
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "B7 - Consultancy / Testing / Training (Earning Revenue)", 0, 1, 'L');
$pdf->Ln(3);

// Define column headers - Added "Score" column
$headers = ['Title of Consultancy Project', 'Funding Agency', 'Period', 'Amount in Rs.', 'Faculty Involved', 'Score'];
$widths  = [50, 35, 25, 25, 30, 15]; // Adjusted widths to accommodate score column
$aligns  = ['L', 'L', 'C', 'R', 'L', 'C'];
$lineHeight = 7;

// Fetch from DB - Get all projects where user is involved
$this->db->select('d.id, d.claim_id, d.staffid as main_staffid, d.project_title, d.company, 
                   d.duration_from, d.duration_to, d.Total_sactioned_amount');
$this->db->from('consultancy_form_details d');
$this->db->join('consultancy_form_staffs s', 'd.claim_id = s.claim_id', 'left');

// Project visible if user is main staff OR internal staff
$this->db->group_start();
$this->db->where('d.staffid', $username);
$this->db->or_where('s.internal_staff_id', $username);
$this->db->group_end();

if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_date = "{$matches[1]}-07-01";
    $end_date = "{$matches[2]}-06-30";
    $this->db->where("(d.duration_from <= '{$end_date}' AND d.duration_to >= '{$start_date}')");
}

$this->db->group_by('d.id'); // Group by project ID to avoid duplicates
$projects_query = $this->db->get();
$project_ids = [];

foreach ($projects_query->result_array() as $row) {
    $project_ids[] = $row['id'];
}

// Get all staff details for these projects
$staff_details = [];
if (!empty($project_ids)) {
    $this->db->select('cfs.claim_id, cfs.internal_staff_id, cfs.name as staff_name');
    $this->db->from('consultancy_form_staffs cfs');
    $this->db->join('consultancy_form_details cfd', 'cfs.claim_id = cfd.claim_id');
    $this->db->where_in('cfd.id', $project_ids);
    $this->db->order_by('cfs.internal_staff_id', 'ASC');
    $staff_query = $this->db->get();
    
    foreach ($staff_query->result_array() as $staff) {
        $staff_details[$staff['claim_id']][] = $staff['internal_staff_id'] . 
            (!empty($staff['staff_name']) ? " (" . $staff['staff_name'] . ")" : "");
    }
}

// Page setup
$pageHeight = $pdf->GetPageHeight();
$bottomMargin = 20;
$threshold = $pageHeight - $bottomMargin;
$requiredHeaderSpace = 15;

// Section header page break check
if ($pdf->GetY() + $requiredHeaderSpace > $threshold) {
    $pdf->AddPage();
}

// Print table headers
$pdf->SetFont('Arial', 'B', 9);
foreach ($headers as $i => $header) {
    $pdf->Cell($widths[$i], $lineHeight, $header, 1, 0, 'C');
}
$pdf->Ln();

// Content
$pdf->SetFont('Arial', '', 9);
if (!empty($project_ids)) {
    // Temp PDF for height measurement
    $tempPDF = new FPDF();
    $tempPDF->AddPage();
    $tempPDF->SetFont('Arial', '', 9);

    foreach ($projects_query->result_array() as $row) {
        // Period
        $period = '';
        if (!empty($row['duration_from']) && !empty($row['duration_to'])) {
            $period = date('Y', strtotime($row['duration_from'])) . ' - ' . date('Y', strtotime($row['duration_to']));
        } elseif (!empty($row['duration_from'])) {
            $period = date('Y', strtotime($row['duration_from'])) . ' - Present';
        }

        // Get all faculty members for this project
        $faculty_names = "Nil";
        if (isset($staff_details[$row['claim_id']])) {
            $faculty_names = implode(', ', $staff_details[$row['claim_id']]);
        }

        // Prepare row data - Added empty score column
        $cells = [
            $row['project_title'],
            $row['company'],
            $period,
            number_format((float)$row['Total_sactioned_amount']),
            $faculty_names,
            "" // Empty score column
        ];

        // Measure row height
        $maxHeight = 0;
        for ($i = 0; $i < count($cells); $i++) {
            $tempPDF->setXY(0, 0);
            $y1 = $tempPDF->GetY();
            $tempPDF->MultiCell($widths[$i], $lineHeight, $cells[$i], 0, $aligns[$i]);
            $y2 = $tempPDF->GetY();
            $cellHeight = $y2 - $y1;
            $maxHeight = max($maxHeight, $cellHeight);
        }
        $rowHeight = $maxHeight;

        // Page break check
        if ($pdf->GetY() + $rowHeight > $threshold - 5) {
            $pdf->AddPage();
            // Reprint headers
            $pdf->SetFont('Arial', 'B', 9);
            foreach ($headers as $i => $header) {
                $pdf->Cell($widths[$i], $lineHeight, $header, 1, 0, 'C');
            }
            $pdf->Ln();
            $pdf->SetFont('Arial', '', 9);
        }

        // Draw row
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();
        $cumulativeWidth = 0;

        // Borders
        for ($i = 0; $i < count($widths); $i++) {
            $pdf->Rect($startX + $cumulativeWidth, $startY, $widths[$i], $rowHeight);
            $cumulativeWidth += $widths[$i];
        }

        // Output content
        $cumulativeWidth = 0;
        for ($i = 0; $i < count($cells); $i++) {
            $pdf->SetXY($startX + $cumulativeWidth, $startY);
            $pdf->MultiCell($widths[$i], $lineHeight, $cells[$i], 0, $aligns[$i]);
            $cumulativeWidth += $widths[$i];
        }

        // Move to next row
        $pdf->SetXY($startX, $startY + $rowHeight);
    }
} else {
    // No records
    if ($pdf->GetY() + $lineHeight > $threshold) {
        $pdf->AddPage();
    }
    $pdf->Cell(array_sum($widths), $lineHeight, 'No Consultancy / Testing / Training Data Found.', 1, 1, 'C');
}

return $pdf;
}


public function generate_c_pdf($year, $username) {
require_once(APPPATH . 'plugins/fpdf.php');

$pdf = new FPDF();
$pdf = new class extends FPDF {
    function Footer() {
        // Set timezone to India
        $originalTimezone = date_default_timezone_get();
        date_default_timezone_set('Asia/Kolkata');
        
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        
        // Add horizontal line (1px height, full width)
        $this->SetDrawColor(0); // Black line
        $this->Line($this->GetX(), $this->GetY(), $this->GetX() + 190, $this->GetY());
        
        // Move below the line
        $this->SetY($this->GetY() + 2);
        
        // Footer text in desired format
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(0); // Black text
        $this->Cell(
            0,
            6,
            'Generated on ' . date('j F Y') . ' at ' . date('H:i:s'),
            0,
            0,
            'C'
        );
        
        // Restore original timezone
        date_default_timezone_set($originalTimezone);
    }
};

$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Annexure 3 - Impact of Mentoring UG/PG', 0, 1, 'C');
$pdf->Ln(10);

// Header row (only A & B now)
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(40, 10, 'Score A* (max 20)', 1, 0, 'C');  
$pdf->Cell(150, 10, 'Score B (max 5)', 1, 1, 'C');  // expanded width since C removed

$pdf->SetFont('Arial', '', 10);

$col1 = "Number of students allotted for a mentor: N";
$col2 = "Improvement in End semester performance (5 marks max)\n" .
        "-Improvement in any one parameter Score 1\n" .
        "-Improvement in two parameters Score 2\n" .
        "-Improvement in all parameters Score 2.5";

$lineHeight = 5;
$widthA = 40;
$widthB = 150; // new width since C removed

$startX = $pdf->GetX();
$startY = $pdf->GetY();

// Score A
$pdf->MultiCell($widthA, $lineHeight, $col1, 'LTR');
$yAfterA = $pdf->GetY();

// Score B
$pdf->SetXY($startX + $widthA, $startY);
$pdf->MultiCell($widthB, $lineHeight, $col2, 'LTR');
$yAfterB = $pdf->GetY();

$finalY = max($yAfterA, $yAfterB);

// Pad A
if ($yAfterA < $finalY) {
    $pdf->SetXY($startX, $yAfterA);
    $pdf->Cell($widthA, $finalY - $yAfterA, '', 'LR');
}

// Pad B
if ($yAfterB < $finalY) {
    $pdf->SetXY($startX + $widthA, $yAfterB);
    $pdf->Cell($widthB, $finalY - $yAfterB, '', 'LR');
}

// Bottom border
$pdf->SetXY($startX, $finalY);
$pdf->Cell($widthA + $widthB, 0, '', 'T');

// Move below
$pdf->SetY($finalY + 2);

// Footnote
$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 6,
    "* Maximum for Score A is fixed based on the average number of students allotted for a mentor"
);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);

$boxWidth = 190; 
$lineHeight = 8;

$x = $pdf->GetX();
$y = $pdf->GetY();

$boxHeight = $lineHeight * 3; // reduced since only A+B
$pdf->Rect($x, $y, $boxWidth, $boxHeight);

// Heading inside the box
$pdf->Cell($boxWidth, $lineHeight, 'Total Score Calculation:', 0, 1, 'L');

// Inside box contents
$pdf->SetFont('Arial', '', 11);
$pdf->Cell($boxWidth, $lineHeight, 'Score A: N (number of students allotted with a max of 20)', 0, 1);
$pdf->Cell($boxWidth, $lineHeight, '+ Score B', 0, 1);


$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

$mentor = trim($username);

// Get Staff Name
$staff_query = $this->db->query("SELECT staffname FROM staff WHERE TRIM(staffid) = ? LIMIT 1", [$mentor]);
$staffname = $staff_query->row()->staffname ?? '[Staff Not Found]';
$mentor_display = "$mentor - $staffname";

// Year Parsing
if (preg_match('/^(\d{4})-(\d{4})$/', $year, $matches)) {
    $start_year = $matches[1];
    $end_year = $matches[2];
} else {
    $start_year = $year;
    $end_year = $year + 1;
}

$start_date = "$start_year-05-01";
$end_date = "$end_year-06-30";

// Get mentored students
$students_result = $this->db->query("
    SELECT DISTINCT register_no 
    FROM mentor 
    WHERE TRIM(staff_id) = ? AND year = ?
", [$mentor, $year])->result();

$student_list = array_map(fn($row) => $row->register_no, $students_result);
$num_students = count($student_list);
$scoreA = min($num_students, 20);

// Initialize
$semesters = [
    'odd_before' => [],
    'odd_after'  => [],
    'even_after' => []
];

$max_sem_result = [];

if (!empty($student_list)) {
    // Max semester per student (safe)
    $in_clause = implode(',', array_fill(0, count($student_list), '?'));
    $params = array_merge($student_list, [$start_date, $end_date]);

    $max_sem_result = $this->db->query("
        SELECT register_no, MAX(semester) AS max_sem 
        FROM mentor_report 
        WHERE register_no IN ($in_clause)
          AND registration_date BETWEEN ? AND ?
        GROUP BY register_no
    ", $params);

    if ($max_sem_result->num_rows() > 0) {
        foreach ($max_sem_result->result() as $row) {
            $reg = $row->register_no;
            $max = (int)$row->max_sem;

            if ($max >= 2 && $max % 2 == 0) {
                $semesters['odd_before'][] = ['register_no' => $reg, 'sem' => $max - 2];
            }
            if ($max >= 1 && $max % 2 == 1) {
                $semesters['odd_before'][] = ['register_no' => $reg, 'sem' => $max - 1];
            }

            $odd_sem = ($max % 2 == 1) ? $max : $max - 1;
            if ($odd_sem > 0) {
                $semesters['odd_after'][] = ['register_no' => $reg, 'sem' => $odd_sem];
            }

            if ($max % 2 == 0 && $max > 0) {
                $semesters['even_after'][] = ['register_no' => $reg, 'sem' => $max];
            }
        }
    }
}

// get_stats function
function get_stats($db, $students, $date_from = null, $date_to = null) {
    if (empty($students) || !is_array($students)) {
        return ['students_with_arrear' => 0, 'total_arrears' => 0, 'avg_cgpa' => '-'];
    }

    $params = [];
    $placeholders = [];

    foreach ($students as $s) {
        if (!isset($s['register_no']) || !isset($s['sem'])) continue;
        $placeholders[] = '(?, ?)';
        $params[] = $s['register_no'];
        $params[] = $s['sem'];
    }

    if (empty($placeholders)) {
        return ['students_with_arrear' => 0, 'total_arrears' => 0, 'avg_cgpa' => '-'];
    }

    $date_filter = '';
    if ($date_from && $date_to) {
        $params[] = $date_from;
        $params[] = $date_to;
        $date_filter = " AND registration_date BETWEEN ? AND ? ";
    }

    $in_clause = implode(',', $placeholders);

    // Arrears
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

    // CGPA
    $cgpa_query = $db->query("
        SELECT AVG(cgpa) AS avg_cgpa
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

// Get stats
$stats = [];
$stats['odd_before']  = get_stats($this->db, $semesters['odd_before'], null, "$start_year-04-30");
$stats['odd_after']   = get_stats($this->db, $semesters['odd_after'], "$start_year-11-01", "$end_year-04-30");
$stats['even_after']  = get_stats($this->db, $semesters['even_after'], "$end_year-05-01", null);
$stats['even_before'] = $stats['odd_after']; 

// PDF Content
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, "C1 - Mentoring / Counseling", 0, 1, 'C');
$pdf->Ln(5);

// Student List
//$pdf->SetFont('Arial', 'B', 12);
//$pdf->Cell(0, 10, "List of Students Mentored in $year", 0, 1);

//if (!empty($student_list)) {
   // $pdf->SetFont('Arial', 'B', 11);
   // $pdf->Cell(20, 8, "S.No", 1);
   // $pdf->Cell(50, 8, "Register Number", 1);
   // $pdf->Ln();
    //$pdf->SetFont('Arial', '', 11);
   // $sno = 1;
    //foreach ($student_list as $reg) {
       // $pdf->Cell(20, 8, $sno++, 1);
        //$pdf->Cell(50, 8, $reg, 1);
       // $pdf->Ln();
    //}
//} else {
    //$pdf->SetFont('Arial', '', 11);
   // $pdf->Cell(0, 8, "No students mentored.", 0, 1);
//}

// Score A
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, "Impact Assessment for Mentoring of $mentor_display", 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 8, "Number of students mentored (N): $num_students", 0, 1);
$pdf->Cell(0, 8, "Score A = $scoreA (Max = 20)", 0, 1);

// Score B
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, "Score B", 0, 1);

// Function to write table
// Custom Score B Tables

function write_custom_score_b_table($pdf, $section_title, $before, $after) {
    $pdf->Ln(8);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, $section_title, 0, 1);

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(70, 8, 'Description', 1, 0, 'C');
    $pdf->Cell(35, 8, 'Before Sem', 1, 0, 'C');
    $pdf->Cell(35, 8, 'After Sem', 1, 0, 'C');
    $pdf->Cell(50, 8, 'Is there any improvement?', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);

    // Row 1
    $pdf->Cell(70, 8, 'Number of students with arrears', 1);
    $pdf->Cell(35, 8, $before['students_with_arrear'], 1);
    $pdf->Cell(35, 8, $after['students_with_arrear'], 1);
    $pdf->Cell(50, 8, '', 1);  // You can add logic to auto-detect improvement
    $pdf->Ln();

    // Row 2
    $pdf->Cell(70, 8, 'Total number of arrears', 1);
    $pdf->Cell(35, 8, $before['total_arrears'], 1);
    $pdf->Cell(35, 8, $after['total_arrears'], 1);
    $pdf->Cell(50, 8, '', 1);
    $pdf->Ln();

    // Row 3
    $pdf->Cell(70, 8, 'Average marks of mentoring batch', 1);
    $pdf->Cell(35, 8, $before['avg_cgpa'], 1);
    $pdf->Cell(35, 8, $after['avg_cgpa'], 1);
    $pdf->Cell(50, 8, '', 1);
    $pdf->Ln();

    // Score Row
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(70, 8, 'Score out of 2.5:', 1);
    $pdf->Cell(35, 8, '', 1);  // Leave blank for manual input
    $pdf->Cell(35, 8, '', 1);
    $pdf->Cell(50, 8, '', 1);
    $pdf->Ln();
}

// Add these lines where Score B section should appear

write_custom_score_b_table($pdf, "1. Odd Sem $year", $stats['odd_before'], $stats['odd_after']);
write_custom_score_b_table($pdf, "2. Even Sem $year", $stats['even_before'], $stats['even_after']);


// Score B Table
$pdf->Ln(8);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 8, 'Component', 1, 0, 'C');
$pdf->Cell(40, 8, 'Score', 1, 0, 'C');
$pdf->Cell(40, 8, 'Max Score', 1, 1, 'C');

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(60, 8, 'Odd Sem', 1);
$pdf->Cell(40, 8, '', 1);
$pdf->Cell(40, 8, '2.5', 1);
$pdf->Ln();

$pdf->Cell(60, 8, 'Even Sem', 1);
$pdf->Cell(40, 8, '', 1);
$pdf->Cell(40, 8, '2.5', 1);
$pdf->Ln();

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 8, 'Total Score B', 1);
$pdf->Cell(40, 8, '', 1);
$pdf->Cell(40, 8, '5', 1);

// Score C Table
//$pdf->Ln(12); // Add space before next table


//$pdf->SetFont('Arial', '', 11);
//$pdf->Cell(60, 8, 'Score C(out of 4 ', 1);
//$pdf->Cell(40, 8, '', 1);

$pdf->Ln(12); 

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(60, 8, 'Total Score (out of 25)', 1);
$pdf->Cell(40, 8, '', 1);  

$pdf->AddPage();

// Enable auto page breaks
$pdf->SetAutoPageBreak(true, 15);

// Function to reprint table headers - Updated with Score column
function printTableHeaders($pdf) {
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(15, 8, "Si. No.", 1, 0, 'C');
    $pdf->Cell(85, 8, "Activity Description from Annexure 1", 1, 0, 'C'); // Reduced width
    $pdf->Cell(60, 8, "Whether done alone or with others", 1, 0, 'C'); // Reduced width
    $pdf->Cell(30, 8, "Score", 1, 1, 'C'); // Added Score column
    $pdf->SetFont('Arial', '', 10);
}

// ================================
// C2 - Departmental Activities
// ================================
$staff_id = $username;

// Fetch C2 departmental activities inline (no separate function)
$c2_query = $this->db->query("
    SELECT activity, mode
    FROM c2_departmental_activities
    WHERE staff_id = ? AND year = ?
", [$staff_id, $year]);

$c2_activities = $c2_query->result();

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "C2 Involvement in Departmental Activities (Refer to Annexure 1)", 0, 1, 'L');

printTableHeaders($pdf);

$widths = [15, 85, 60, 30]; // [St. No., Activity, Mode, Score] - Updated widths
$lineHeight = 6;

if (!empty($c2_activities)) {
    $i = 1;
    foreach ($c2_activities as $activity) {
        // Check if we need a page break before adding a new row
        // Account for header height (8) and some margin
        if ($pdf->GetY() + $lineHeight + 10 > $pdf->GetPageHeight() - 15) {
            $pdf->AddPage();
            printTableHeaders($pdf);
        }
        
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $startX = $x;
        $startY = $y;

        $activityText = ucwords(strtolower($activity->activity));
        $modeText = $activity->mode;

        // Serial No
        $pdf->MultiCell($widths[0], $lineHeight, $i, 0, 'C');
        $newY1 = $pdf->GetY();

        // Activity column
        $pdf->SetXY($startX + $widths[0], $startY);
        $pdf->MultiCell($widths[1], $lineHeight, $activityText, 0, 'L');
        $newY2 = $pdf->GetY();

        // Mode column
        $pdf->SetXY($startX + $widths[0] + $widths[1], $startY);
        $pdf->MultiCell($widths[2], $lineHeight, $modeText, 0, 'L');
        $newY3 = $pdf->GetY();

        // Score column - Empty
        $pdf->SetXY($startX + $widths[0] + $widths[1] + $widths[2], $startY);
        $pdf->MultiCell($widths[3], $lineHeight, "", 0, 'C'); // Empty score
        $newY4 = $pdf->GetY();

        // Max row height
        $maxY = max($newY1, $newY2, $newY3, $newY4);
        $rowHeight = $maxY - $startY;

        // Draw borders
        $pdf->Rect($startX, $startY, $widths[0], $rowHeight);
        $pdf->Rect($startX + $widths[0], $startY, $widths[1], $rowHeight);
        $pdf->Rect($startX + $widths[0] + $widths[1], $startY, $widths[2], $rowHeight);
        $pdf->Rect($startX + $widths[0] + $widths[1] + $widths[2], $startY, $widths[3], $rowHeight);

        $pdf->SetY($maxY);
        $i++;
    }
} else {
    // Check if we need a page break before adding the "no activities" message
    if ($pdf->GetY() + 8 > $pdf->GetPageHeight() - 15) {
        $pdf->AddPage();
        printTableHeaders($pdf);
    }
    $pdf->Cell(array_sum($widths), 8, 'No Departmental Activities Found.', 1, 1, 'C');
}

$pdf->Ln(5);

// ================================
// C3 - Institution Building Activity
// ================================
$staff_id = $username;

$c3_query = $this->db->query("
    SELECT activity, role
    FROM c3_institutional_activities
    WHERE staff_id = ? AND year = ?
", [$staff_id, $year]);

$c3_activities = $c3_query->result();

// Check if we need a page break before starting the C3 section
// Account for section title (8), header (8), and some margin
if ($pdf->GetY() + 8 + 8 + 10 > $pdf->GetPageHeight() - 15) {
    $pdf->AddPage();
}

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "C3 Involvement in Institution Building Activity (Refer to Annexure 1)", 0, 1, 'L');

// Check if we need a page break before printing headers
if ($pdf->GetY() + 8 > $pdf->GetPageHeight() - 15) {
    $pdf->AddPage();
}
printTableHeaders($pdf);

if (!empty($c3_activities)) {
    $i = 1;
    foreach ($c3_activities as $activity) {
        // Check if we need a page break before adding a new row
        // Account for header height (8) and some margin
        if ($pdf->GetY() + $lineHeight + 10 > $pdf->GetPageHeight() - 15) {
            $pdf->AddPage();
            printTableHeaders($pdf);
        }
        
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $startX = $x;
        $startY = $y;

        $activityText = ucwords(strtolower($activity->activity));
        $roleText = $activity->role;

        // Serial No
        $pdf->MultiCell($widths[0], $lineHeight, $i, 0, 'C');
        $newY1 = $pdf->GetY();

        // Activity
        $pdf->SetXY($startX + $widths[0], $startY);
        $pdf->MultiCell($widths[1], $lineHeight, $activityText, 0, 'L');
        $newY2 = $pdf->GetY();

        // Role
        $pdf->SetXY($startX + $widths[0] + $widths[1], $startY);
        $pdf->MultiCell($widths[2], $lineHeight, $roleText, 0, 'L');
        $newY3 = $pdf->GetY();

        // Score column - Empty
        $pdf->SetXY($startX + $widths[0] + $widths[1] + $widths[2], $startY);
        $pdf->MultiCell($widths[3], $lineHeight, "", 0, 'C'); // Empty score
        $newY4 = $pdf->GetY();

        $maxY = max($newY1, $newY2, $newY3, $newY4);
        $rowHeight = $maxY - $startY;

        // Borders
        $pdf->Rect($startX, $startY, $widths[0], $rowHeight);
        $pdf->Rect($startX + $widths[0], $startY, $widths[1], $rowHeight);
        $pdf->Rect($startX + $widths[0] + $widths[1], $startY, $widths[2], $rowHeight);
        $pdf->Rect($startX + $widths[0] + $widths[1] + $widths[2], $startY, $widths[3], $rowHeight);

        $pdf->SetY($maxY);
        $i++;
    }
} else {
    // Check if we need a page break before adding the "no activities" message
    if ($pdf->GetY() + 8 > $pdf->GetPageHeight() - 15) {
        $pdf->AddPage();
        printTableHeaders($pdf);
    }
    $pdf->Cell(array_sum($widths), 8, 'No Institution Building Activities Found.', 1, 1, 'C');
}

return $pdf;
}
public function generate_d_pdf($year, $username)
{
    require_once(APPPATH . 'plugins/fpdf.php');

    $pdf = new class extends FPDF {
        function Footer() {
            $originalTimezone = date_default_timezone_get();
            date_default_timezone_set('Asia/Kolkata');

            $this->SetY(-15);
            $this->Line(10, $this->GetY(), 200, $this->GetY());

            $this->SetY($this->GetY() + 2);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,6,'Generated on '.date('j F Y').' at '.date('H:i:s'),0,0,'C');

            date_default_timezone_set($originalTimezone);
        }
    };

    $pdf->AddPage();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,8,"Part D. Student Feedback (Round off to two decimals)",0,1,'C');
    $pdf->Ln(5);

    /* ================= FETCH DATA ================= */
    $odd = $this->db->query(
        "SELECT subject_code, score FROM d_student_feedback
         WHERE staff_id=? AND year=? AND semester_type='odd'",
        [$username, $year]
    )->result_array();

    $even = $this->db->query(
        "SELECT subject_code, score FROM d_student_feedback
         WHERE staff_id=? AND year=? AND semester_type='even'",
        [$username, $year]
    )->result_array();

    /* ================= PREPARE DISPLAY ================= */
    $prepare = function($rows, $sem) use ($year, $username) {
        $out = [];
        foreach ($rows as $r) {
            $subjects = $this->getSubjectsByYearSemester($year, $sem, $username);
            $sections = [];

            foreach ($subjects as $s) {
                if ($s['subcode'] === $r['subject_code']) {
                    $dept = $s['dept'] ?? '';
                    $section = $s['section'] ?? '';
                    
                    $sec = '';
                    if (!empty($dept)) {
                        $sec .= $dept;
                    }
                    if (!empty($section)) {
                        if (!empty($dept)) {
                            $sec .= '-';
                        }
                        $sec .= $section;
                    }
                    
                    if ($sec !== '') {
                        $sections[$sec] = $sec;
                    }
                }
            }

            $display = $r['subject_code'];
            if (!empty($sections)) {
                $unique_sections = array_values($sections);
                sort($unique_sections);
                $display .= " (" . implode(', ', $unique_sections) . ")";
            }

            $out[] = [
                'subject' => $display,
                'score'   => round((float)$r['score'], 2)
            ];
        }
        return $out;
    };

    $oddData  = $prepare($odd,  'odd');
    $evenData = $prepare($even, 'even');

    if (!$oddData && !$evenData) {
        $pdf->SetFont('Arial','I',10);
        $pdf->Cell(0,10,"No feedback data available",0,1,'C');
        return $pdf;
    }

    /* ================= TABLE HEADER ================= */
    $pdf->SetFont('Arial','B',11);
    
    // Adjusted column widths - increased subject columns
    $col1 = 40; // Odd Subject (increased)
    $col2 = 30; // Odd Score
    $col3 = 40; // Even Subject (increased)
    $col4 = 30; // Even Score
    $col5 = 50; // Score column (increased)
    
    $pdf->Cell($col1 + $col2, 8, 'Odd Semester', 1, 0, 'C');
    $pdf->Cell($col3 + $col4, 8, 'Even Semester', 1, 0, 'C');
    $pdf->Cell($col5, 8, 'Score', 1, 1, 'C');

    $pdf->SetFont('Arial','B',10);
    $pdf->Cell($col1, 8, 'Subject', 1);
    $pdf->Cell($col2, 8, 'Score %', 1);
    $pdf->Cell($col3, 8, 'Subject', 1);
    $pdf->Cell($col4, 8, 'Score %', 1);
    $pdf->Cell($col5, 8, '', 1, 1);

    /* ================= TABLE BODY ================= */
    $rows = max(count($oddData), count($evenData));
    $pdf->SetFont('Arial','',8);

    for ($i = 0; $i < $rows; $i++) {

        $o = $oddData[$i]  ?? ['subject' => '', 'score' => ''];
        $e = $evenData[$i] ?? ['subject' => '', 'score' => ''];

        $pdf->SetFont('Arial','',7);
        $linesOdd = ceil($pdf->GetStringWidth($o['subject']) / ($col1 - 4));
        $linesEven = ceil($pdf->GetStringWidth($e['subject']) / ($col3 - 4));
        $lines = max($linesOdd, $linesEven, 1);
        $rowH = $lines * 4.5; // Slightly increased line height
        $pdf->SetFont('Arial','',8);

        // Page break check
        if ($pdf->GetY() + $rowH > $pdf->GetPageHeight() - 20) {
            $pdf->AddPage();
            
            // Reprint headers on new page
            $pdf->SetFont('Arial','B',11);
            $pdf->Cell($col1 + $col2, 8, 'Odd Semester', 1, 0, 'C');
            $pdf->Cell($col3 + $col4, 8, 'Even Semester', 1, 0, 'C');
            $pdf->Cell($col5, 8, 'Score', 1, 1, 'C');

            $pdf->SetFont('Arial','B',10);
            $pdf->Cell($col1, 8, 'Subject', 1);
            $pdf->Cell($col2, 8, 'Score %', 1);
            $pdf->Cell($col3, 8, 'Subject', 1);
            $pdf->Cell($col4, 8, 'Score %', 1);
            $pdf->Cell($col5, 8, '', 1, 1);
            
            $pdf->SetFont('Arial','',8);
        }

        $x = $pdf->GetX();
        $y = $pdf->GetY();

        // Odd Subject
        $pdf->Rect($x, $y, $col1, $rowH);
        $pdf->SetXY($x, $y);
        $pdf->SetFont('Arial','',7);
        $pdf->MultiCell($col1, 4, $o['subject'], 0, 'L');

        // Odd Score
        $pdf->Rect($x + $col1, $y, $col2, $rowH);
        $pdf->SetXY($x + $col1, $y);
        $pdf->SetFont('Arial','',8);
        $pdf->Cell($col2, $rowH, $o['score'], '', 0, 'C');

        // Even Subject
        $pdf->Rect($x + $col1 + $col2, $y, $col3, $rowH);
        $pdf->SetXY($x + $col1 + $col2, $y);
        $pdf->SetFont('Arial','',7);
        $pdf->MultiCell($col3, 4, $e['subject'], 0, 'L');

        // Even Score
        $pdf->Rect($x + $col1 + $col2 + $col3, $y, $col4, $rowH);
        $pdf->SetXY($x + $col1 + $col2 + $col3, $y);
        $pdf->SetFont('Arial','',8);
        $pdf->Cell($col4, $rowH, $e['score'], '', 0, 'C');

        // Empty column
        $pdf->Rect($x + $col1 + $col2 + $col3 + $col4, $y, $col5, $rowH);

        $pdf->SetXY($x, $y + $rowH);
    }

    /* ================= AVERAGES ================= */
    $oddAvg  = !empty($oddData) ? array_sum(array_column($oddData, 'score')) / count($oddData) : 0;
    $evenAvg = !empty($evenData) ? array_sum(array_column($evenData, 'score')) / count($evenData) : 0;
    $grand   = round(($oddAvg + $evenAvg) / 2, 2);

    $pdf->SetFont('Arial','B',10);
    
    // Check if we need a new page for averages
    if ($pdf->GetY() + 8 > $pdf->GetPageHeight() - 20) {
        $pdf->AddPage();
    }
    
    $pdf->Cell($col1, 8, 'Average', 1);
    $pdf->Cell($col2, 8, round($oddAvg, 2), 1, 0, 'C');
    $pdf->Cell($col3, 8, 'Average', 1);
    $pdf->Cell($col4, 8, round($evenAvg, 2), 1, 0, 'C');
    $pdf->Cell($col5, 8, '', 1, 1);

    $pdf->SetFont('Arial','B',12);
    $pdf->Cell($col1 + $col2 + $col3 + $col4 + $col5, 8, "Grand Average (Odd + Even): $grand", 1, 1, 'C');

    return $pdf;
}
public function generate_part_e($year, $username) {
    require_once(APPPATH . 'plugins/fpdf.php');
    $pdf = new FPDF();
	$pdf = new class extends FPDF {
    function Footer() {
        // Set timezone to India
        $originalTimezone = date_default_timezone_get();
        date_default_timezone_set('Asia/Kolkata');
        
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        
        // Add horizontal line (1px height, full width)
        $this->SetDrawColor(0); // Black line
        $this->Line($this->GetX(), $this->GetY(), $this->GetX() + 190, $this->GetY());
        
        // Move below the line
        $this->SetY($this->GetY() + 2);
        
        // Footer text in desired format
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(0); // Black text
        $this->Cell(
            0,
            6,
            'Generated on ' . date('j F Y') . ' at ' . date('H:i:s'),
            0,
            0,
            'C'
        );
        
        // Restore original timezone
        date_default_timezone_set($originalTimezone);
    }
};

    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);

    // Title
    $pdf->Cell(0, 10, 'Part E - Additional Factors to be Considered for HODs', 0, 1, 'L');
    $pdf->Ln(5);

   
    $widths = [15, 100, 25, 30]; 

    // Table Header
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell($widths[0], 10, 'Sl. No.', 1, 0, 'C');
    $pdf->Cell($widths[1], 10, 'Description', 1, 0, 'C');
    $pdf->Cell($widths[2], 10, 'Max. Credit', 1, 0, 'C');
    $pdf->Cell($widths[3], 10, 'Actual', 1, 1, 'C');

    // Table Data
    $pdf->SetFont('Arial', '', 10);
    $descriptions = [
        'Monitoring all the Academic activities of the Faculty',
        'Preparation of Budget',
        'Promoting Research Activities in the Department',
        'Performance evaluation of the Faculty',
        'Monitoring UG/PG student Projects',
        'Helping students for higher education, up gradation of their skills, nurturing leadership and entrepreneurship, liaising with alumni etc.',
        'Developing industry-institute interaction, Generating Consultancy, Signing MoUs with Industry, Bringing in more companies for Placement, Initiating Faculty / Student internship in Industry etc.'
    ];
    $max_credits = [10, 5, 50, 5, 5, 20, 30];
    $total_credit = 0;

    for ($i = 0; $i < count($descriptions); $i++) {
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();

        // Description cell height (estimated using NbLines logic)
        $pdf->SetXY($startX + $widths[0], $startY);
        $descHeight = $pdf->GetStringWidth($descriptions[$i]) > $widths[1] ? 14 : 7; // basic estimation
        $descLines = ceil($pdf->GetStringWidth($descriptions[$i]) / ($widths[1] - 2));
        $descHeight = $descLines * 7;

        $rowHeight = max($descHeight, 7);

        // Sl. No.
        $pdf->SetXY($startX, $startY);
        $pdf->Cell($widths[0], $rowHeight, $i + 1, 1, 0, 'C');

        // Description
        $pdf->SetXY($startX + $widths[0], $startY);
        $pdf->MultiCell($widths[1], 7, $descriptions[$i], 1);

        // Max Credit
        $pdf->SetXY($startX + $widths[0] + $widths[1], $startY);
        $pdf->Cell($widths[2], $rowHeight, $max_credits[$i], 1, 0, 'C');

        // Actual (empty)
        $pdf->Cell($widths[3], $rowHeight, '', 1, 1, 'C');

        $total_credit += $max_credits[$i];
    }

    // Total row
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell($widths[0] + $widths[1], 10, 'TOTAL', 1, 0, 'C');
    $pdf->Cell($widths[2], 10, $total_credit, 1, 0, 'C');
    $pdf->Cell($widths[3], 10, '', 1, 1, 'C');
	
	  // ===== Table 1: E1 - Detailed Factors =====
    $pdf->Cell(0, 10, 'E1 - Monitoring all the Academic activities of the Faculty', 0, 1, 'L');
    $pdf->Ln(2);

    // Table Header
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(15, 10, 'Sl. No.', 1, 0, 'C');
    $pdf->Cell(120, 10, 'Quantifying Factors to Consider', 1, 0, 'C');
    $pdf->Cell(25, 10, 'Max Marks', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Acquired Marks', 1, 1, 'C');

    // Table Body
    $pdf->SetFont('Arial', '', 10);
    $factors = [
        'Verifying LMS uploads',
        'Checking log books and reviewing attendance entries',
        'Verifying lesson plan and monitoring class proceedings',
        'Verifying CAT, END SEM QPs & Keys',
        'Verifying lab proceedings and record/notebook evaluations'
    ];
    $marks = ['2', '2', '2', '2', '2 / NA*'];

    for ($i = 0; $i < count($factors); $i++) {
        $pdf->Cell(15, 8, $i + 1, 1, 0, 'C');
        $pdf->Cell(120, 8, $factors[$i], 1);
        $pdf->Cell(25, 8, $marks[$i], 1, 0, 'C');
        $pdf->Cell(30, 8, '', 1, 1, 'C');
    }

    // Space before Parameters section
$pdf->Ln(2); // tighter spacing


// Parameters Heading
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 8, 'Parameters (5 x 2 = 10)', 0, 1, 'L');
$pdf->SetFont('Arial', '', 10);

// Parameters List (a - e)
$parameters = [
    'a. Verifying LMS uploads (Evaluation sheet to be attached)',
    'b. Checking log books and reviewing attendance entries (Proofs of continuous monitoring to be attached)',
    'c. Verifying lesson plan and monitoring class proceedings (Proofs of continuous monitoring to be attached)',
    'd. Verifying CAT QPs & Keys (Approval proofs to be attached)',
    'e. Verifying lab proceedings, record, observation / notebook evaluations (Approval proofs to be attached)',
];

// Render each line
foreach ($parameters as $line) {
    $pdf->MultiCell(0, 5, $line, 0, 'L');
}

// Final Note
$pdf->Ln(2);
$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 6, '* English & Math department E1 to be evaluated for 8 & prorated to 10 accordingly', 0, 'L');


// Heading for E2
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E2 - Preparation of Budget  - 10 / 5', 0, 1, 'L');
$pdf->Ln(2);

// Set fonts for table
$pdf->SetFont('Arial', 'B', 10);

// Define column widths
$col1 = 50; // Budgeted Amount
$col2 = 50; // Utilized Amount
$col3 = 60; // Utilization %
$col4 = 15; // Max Marks
$col5 = 15; // Acquired Marks

// First Row - Headers
$pdf->Cell($col1, 10, 'Budgeted Amount', 1, 0, 'C');
$pdf->Cell($col2, 10, 'Utilized Amount', 1, 0, 'C');
$pdf->Cell($col3, 10, 'Utilization Percentage', 1, 0, 'C');
$pdf->Cell($col4, 10, 'Max', 1, 0, 'C');
$pdf->Cell($col5, 10, 'Acq.', 1, 1, 'C');

// Data rows
$pdf->SetFont('Arial', '', 10);

// Row 1
$pdf->Cell($col1, 10, '', 1, 0, 'C');
$pdf->Cell($col2, 10, '', 1, 0, 'C');
$pdf->Cell($col3, 10, 'Percentage of utilization', 1, 0, 'L');
$pdf->Cell($col4, 10, '3', 1, 0, 'C');
$pdf->Cell($col5, 10, '', 1, 1, 'C');

// Row 2
$pdf->Cell($col1, 10, '', 1, 0, 'C');
$pdf->Cell($col2, 10, '', 1, 0, 'C');
$pdf->Cell($col3, 10, 'Percentage of items procured', 1, 0, 'L');
$pdf->Cell($col4, 10, '2', 1, 0, 'C');
$pdf->Cell($col5, 10, '', 1, 1, 'C');
// Add spacing
$pdf->Ln(3);

// Explanatory Notes
$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 6, 
    "a. Utilization - 3 marks\n" .
    "   Utilization percentage: 80 - 100% - 3\n" .
    "                           71 - 80% - 2\n" .
    "                           <= 70% - 1\n\n" .
    "b. Items procured/Events conducted - 2 marks\n" .
    "                          80 - 100% - 2\n" .
    "                          61 - 80% - 1\n" .
    "                          <= 60% - 0", 
0, 'L');
$pdf->Ln(8);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E3 - Promoting Research Activities in the Department - 50', 0, 1, 'L');
$pdf->Ln(2);

// Column widths
$w_slno = 15;
$w_desc = 105;
$w_max = 25;
$w_acq = 30;

// Header row
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($w_slno, 10, 'Sl. No', 1, 0, 'C');
$pdf->Cell($w_desc, 10, 'Quantifying factors to consider', 1, 0, 'C');
$pdf->Cell($w_max, 10, 'Max Marks', 1, 0, 'C');
$pdf->Cell($w_acq, 10, 'Acquired Marks', 1, 1, 'C');

// Row data
$descriptions = [
    'Number of Journal papers published',
    'Number of external research proposals sent',
    'Number of external research proposals obtained (ongoing)',
    'Number of papers (journal/conf) with student teams / IFP done (For S&H) / collaborative research',
    'Number of patents filed'
];

$max_marks = [10, 10, 10, 10, 10];

$pdf->SetFont('Arial', '', 10);

for ($i = 0; $i < count($descriptions); $i++) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Get description height first
    $pdf->SetXY($x + $w_slno, $y); // skip Sl.No column temporarily
    $pdf->MultiCell($w_desc, 6, $descriptions[$i], 0);
    $desc_height = $pdf->GetY() - $y;

    // Sl.No cell
    $pdf->SetXY($x, $y);
    $pdf->Cell($w_slno, $desc_height, $i + 1, 1, 0, 'C');

    // Description cell (already written)
    $pdf->SetXY($x + $w_slno, $y);
    $pdf->MultiCell($w_desc, 6, $descriptions[$i], 1);

    // Max Marks and Acquired Marks cells
    $pdf->SetXY($x + $w_slno + $w_desc, $y);
    $pdf->Cell($w_max, $desc_height, $max_marks[$i], 1, 0, 'C');
    $pdf->Cell($w_acq, $desc_height, '', 1, 1, 'C'); // Acquired Marks
}
// Spacing before new table
$pdf->Ln(10);

// Title
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E3.1 - No. of Journal Papers Published  - 10', 0, 1, 'L');

// Column widths
$w_sl = 15;
$w_criteria = 120;
$w_marks = 30;

// Header row
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($w_sl, 10, 'Sl. No.', 1, 0, 'C');
$pdf->Cell($w_criteria, 10, 'Ratio of No. of Faculty to Total No. of Papers Published in the Dept', 1, 0, 'C');
$pdf->Cell($w_marks, 10, 'Marks', 1, 1, 'C');

// Data rows
$pdf->SetFont('Arial', '', 10);
$ratios = [
    '>= 1:3',
    '1: 2.5',
    '1: 2',
    '1: 1',
    '1: < 1'
];

$marks = [10, 8, 6, 4, 2];

for ($i = 0; $i < count($ratios); $i++) {
    $pdf->Cell($w_sl, 10, $i + 1, 1, 0, 'C');
    $pdf->Cell($w_criteria, 10, $ratios[$i], 1, 0, 'C');
    $pdf->Cell($w_marks, 10, $marks[$i], 1, 1, 'C');
}


// Title
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E3.2 - No. of external research proposals sent - 10', 0, 1, 'L');

// Grading scale info
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 4.2, '[0.5F - 10,     (0.3 - 0.49)F -  8,     (0.1 - 0.29)F - 6]', 0, 'L');
// Section Spacing
$pdf->Ln(10);

// E3.3 Title
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E3.3 -  No. of external research proposals obtained (ongoing) - 10', 0, 1, 'L');

// Grading Info
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 4.2, '[0.5F - 10,     (0.3 - 0.49)F -  8,     (0.1 - 0.29)F - 6]', 0, 'L');

// Spacing
$pdf->Ln(8);

// E3.4 Engineering Department
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E3.4 - For Engg. Depts - Number of papers (journal/conf.) with student teams - 10', 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 4.2, '[0.5F - 10,     (0.3 - 0.49)F -  8,     (0.1 - 0.29)F - 6]', 0, 'L');

// Spacing
$pdf->Ln(5);

// E3.4 S&H
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'For S&H - No. of domain specific IFP done with first year / higher sem students - 10', 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 8, '[>=10%S - 10,     (5 - 9%)S - 6]', 0, 'L');
$pdf->MultiCell(0, 6, 'F - Total No. of Faculty, S - Total No. of Students', 0, 'L');

// Spacing
$pdf->Ln(8);

// E3.5 Patents
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E3.5 - No. of patents filed & granted - 10', 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 8, '6/3* -  10,     3/2* - 6          *60 intake and S&H department', 0, 'L');


$pdf->Ln(10);


$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E4 - Performance Evaluation of the Faculty - 5', 0, 1, 'L');

// Table Column Widths
$colWidths = [90, 30, 30]; 

// Table Header
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($colWidths[0], 10, 'Parameter', 1, 0, 'C');
$pdf->Cell($colWidths[1], 10, 'Maximum Marks', 1, 0, 'C');
$pdf->Cell($colWidths[2], 10, 'Acquired Marks', 1, 1, 'C');

// Table Row - Data
$pdf->SetFont('Arial', '', 10);
$pdf->Cell($colWidths[0], 10, 'Report submission data', 1, 0, 'L');
$pdf->Cell($colWidths[1], 10, '5', 1, 0, 'C');
$pdf->Cell($colWidths[2], 10, '', 1, 1, 'C'); // Empty cell for acquired marks

// Space before criteria
$pdf->Ln(3);

// Criteria note below table
$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 6, "Completed on time - 5 marks\n Delayed by one week - 1 mark", 0, 'L');
// Space before E5
$pdf->Ln(10);

// E5 Title
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'E5 - Monitoring UG / PG students Projects - 5', 0, 1, 'L');

// Table Column Widths
$colWidths = [90, 30, 30]; // Parameter, Max Marks, Acquired Marks

// Table Header
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($colWidths[0], 10, 'Quantifying Factors to Consider', 1, 0, 'C');
$pdf->Cell($colWidths[1], 10, 'Maximum Marks', 1, 0, 'C');
$pdf->Cell($colWidths[2], 10, 'Acquired Marks', 1, 1, 'C');

// Table Body Data
$pdf->SetFont('Arial', '', 10);

$e5_data = [
    ['Monitoring project reviews in the department', '2'],
    ['Scrutinizing STIRS approval', '2'],
    ['Ensuring completion of STIRS', '1']
];

foreach ($e5_data as $row) {
    $pdf->Cell($colWidths[0], 10, $row[0], 1, 0, 'L');
    $pdf->Cell($colWidths[1], 10, $row[1], 1, 0, 'C');
    $pdf->Cell($colWidths[2], 10, '', 1, 1, 'C'); // Acquired Marks empty
}
// Space before criteria
$pdf->Ln(4);
$pdf->SetFont('Arial', '', 10);

// Criteria for E5
$e5_criteria = "1. Monitoring project reviews - 2\n";
$e5_criteria .= "   3/year - 2, 2/year -  1\n";
$e5_criteria .= "2. Scrutinizing STIRS -  2 (Proof from Dean Research office)\n";
$e5_criteria .= "3. Ensuring completion of STIRS within the sanctioned duration - 1\n";
$e5_criteria .= "   All projects -  1, 80% - 0.5\n";
$e5_criteria .= "   (Completion report to be attached)";

// Use MultiCell to wrap text properly
$pdf->MultiCell(0, 4.2, $e5_criteria, 0, 'L');


// Add a new page for E6
$pdf->AddPage();


// E6 Title – Two-line wrapped heading
$pdf->SetFont('Arial', 'B', 12);
$pdf->MultiCell(0, 10, 
    "E6 - Helping students for higher education, upgradation of their skills, nurturing leadership and entrepreneurship,liaising with alumni etc. - 20", 
    0, 'L'
);

$pdf->Ln(5); 


$colWidths = [100, 30, 30]; 


$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($colWidths[0], 10, 'Quantifying Factors to Consider', 1, 0, 'C');
$pdf->Cell($colWidths[1], 10, 'Maximum Marks', 1, 0, 'C');
$pdf->Cell($colWidths[2], 10, 'Acquired Marks', 1, 1, 'C');


$pdf->SetFont('Arial', '', 10);

$e6_data = [
    ['Number of students gone abroad during the academic year under consideration', '5'],
    ['Skills upgradation', '5/10'],
    ['Nurturing Leadership/Entrepreneurship', '10'],
    ['Number of Alumni interactions', '10']
];

foreach ($e6_data as $row) {
    $x = $pdf->GetX();       
    $y = $pdf->GetY();       

    // MultiCell for long text in the first column
    $pdf->MultiCell($colWidths[0], 8, $row[0], 1, 'L');

    $cellHeight = $pdf->GetY() - $y;  // Height of the cell

   
    $pdf->SetXY($x + $colWidths[0], $y);
    $pdf->Cell($colWidths[1], $cellHeight, $row[1], 1, 0, 'C');
    $pdf->Cell($colWidths[2], $cellHeight, '', 1, 1, 'C');
}

$pdf->Ln(4);


$pdf->SetFont('Arial', '', 10);
$e6_note = "Sl.no. 1 & 2 can be considered for 10 marks for Maths, Physics & Chemistry department and prorated accordingly\n"
         . "Sl.no. 2 & 3 to be evaluated for English as 10 each\n"
         . "For Engineering department sl.no 3 is NA";

$pdf->MultiCell(0, 6, $e6_note, 0, 'L');

$pdf->Ln(6);


$pdf->SetFont('Arial', 'B', 12);
$pdf->MultiCell(0, 8, 'E6 - Helping students for higher education, upgrading their skills, nurturing leadership and entrepreneurship, liaising with alumni etc. - 20', 0, 'L');


$pdf->Ln(3);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 8, 'E6.1 - Number of students gone abroad during the academic year under consideration - 5', 0, 1, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 6, ">=20% - 5\n10 - 19% - 4\n5 - 9% -  3", 0, 'L');


$pdf->Ln(2);
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 6, 'E6.2 - Skills upgradation - National / International recognitions in Sports / Extracurricular / Academic performances (proofs to be evaluated by the Principal) - 5', 0, 'L');


$pdf->Ln(2);
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 6, 'E6.3 - Number of Alumni interactions (to be measured in terms of outcomes)- 10', 0, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 6,
    "a. Placements through alumni - 1\n" .
    "b. Mentoring in international competitions - 1\n" .
    "c. Assistance for higher studies / Guest lectures / IDP / Thesis / Value added courses -  1\n" .
    "d. Tribute contribution - % & no. of alumni\n" .
    "e. No. of alumni attended Tribute -", 0, 'L'
);
$pdf->AddPage();


$pdf->SetFont('Arial', 'B', 12);
$pdf->MultiCell(0, 8, 'E7 - Developing industry-institute interaction, Generating Consultancy, Signing MoUs with Industry, Bringing in more companies for Placement, Initiating Faculty / Student internship in Industry etc. - 30', 0, 'L');
$pdf->Ln(2);


$colWidths = [10, 100, 30, 30];
$lineHeight = 6;


$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($colWidths[0], 10, 'Sl.', 1, 0, 'C');
$pdf->Cell($colWidths[1], 10, 'Quantifying Factors to Consider', 1, 0, 'C');
$pdf->Cell($colWidths[2], 10, 'Maximum Marks', 1, 0, 'C');
$pdf->Cell($colWidths[3], 10, 'Acquired Marks', 1, 1, 'C');


$pdf->SetFont('Arial', '', 10);
$e7_data = [
    ['1', 'No. of Consultancy projects', '5'],
    ['2', 'No. of non-eligible students placed', '5'],
    ['3', 'No. of student teams undergoing projects/Internship in Industry/National/International institutes', '10'],
    ['4', 'No. of new companies brought in for Placement', '5'],
    ['5', "Industry involvement in curricular components, Industry sponsored labs/Industry involvement in Department development", '5']
];

foreach ($e7_data as $row) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();

 
    $pdf->SetXY($x + $colWidths[0], $y);
    $pdf->MultiCell($colWidths[1], $lineHeight, $row[1], 1, 'L');

    
    $multiHeight = $pdf->GetY() - $y;

   
    $pdf->SetXY($x, $y);
    $pdf->Cell($colWidths[0], $multiHeight, $row[0], 1, 0, 'C');

    
    $pdf->SetXY($x + $colWidths[0] + $colWidths[1], $y);
    $pdf->Cell($colWidths[2], $multiHeight, $row[2], 1, 0, 'C');

   
    $pdf->Cell($colWidths[3], $multiHeight, '', 1, 1, 'C');
}

$pdf->Ln(6);


$pdf->SetFont('Arial', 'B', 12);
$pdf->MultiCell(0, 8, 'E7 - Developing industry-institute interaction, Generating Consultancy, Signing MoUs with Industry, bringing in more companies for Placement, Initiating Faculty / Student internship in Industry etc. - 30 (S & H)', 0, 'L');
$pdf->Ln(2);


$colWidths = [10, 100, 30, 30];
$lineHeight = 6;


$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($colWidths[0], 10, 'Sl.', 1, 0, 'C');
$pdf->Cell($colWidths[1], 10, 'Quantifying Factors to Consider', 1, 0, 'C');
$pdf->Cell($colWidths[2], 10, 'Maximum Marks', 1, 0, 'C');
$pdf->Cell($colWidths[3], 10, 'Acquired Marks', 1, 1, 'C');


$pdf->SetFont('Arial', '', 10);
$e7_sh_data = [
    ['1', 'Generating Consultancy projects', '10'],
    ['2', 'Developing industry-institute interaction & Initiating Faculty Internship in Industry', '10'],
    ['3', 'Signing MoUs with Industry', '10']
];

foreach ($e7_sh_data as $row) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    
    $pdf->SetXY($x + $colWidths[0], $y);
    $pdf->MultiCell($colWidths[1], $lineHeight, $row[1], 1, 'L');

    
    $multiHeight = $pdf->GetY() - $y;


    $pdf->SetXY($x, $y);
    $pdf->Cell($colWidths[0], $multiHeight, $row[0], 1, 0, 'C');

    
    $pdf->SetXY($x + $colWidths[0] + $colWidths[1], $y);
    $pdf->Cell($colWidths[2], $multiHeight, $row[2], 1, 0, 'C');

    
    $pdf->Cell($colWidths[3], $multiHeight, '', 1, 1, 'C');
}

$pdf->Ln(3);


$pdf->SetFont('Arial', 'B', 11);
$pdf->MultiCell(0, 5, 'E7.1 - No. of (or Amount) Consultancy projects for the year - 6 (3+3)', 0, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 5, "Amount generated - 3 marks", 0, 'L');
$pdf->MultiCell(0, 5, "10% of faculty involved - 3 marks", 0, 'L');
$pdf->MultiCell(0, 5, "5 to 9% - 1 marks", 0, 'L');

$pdf->Ln(2);


$pdf->SetFont('Arial', 'B', 11);
$pdf->MultiCell(0, 5, 'E7.2 - Percentage of students completed within minimum duration - 4', 0, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 5, "> 80% of students graduated without backlogs in the stipulated period - 4", 0, 'L');
$pdf->MultiCell(0, 5, "> 90% of students graduated in the stipulated period - 2", 0, 'L');
$pdf->MultiCell(0, 5, "75 - 85% of students graduated without backlogs in the stipulated period - 2", 0, 'L');

$pdf->Ln(2);


$pdf->SetFont('Arial', 'B', 11);
$pdf->MultiCell(0, 5, 'E7.3 - No. of student teams undergoing projects/Internship in Industry / National / International institutes - 10', 0, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 5, ">= 20% of the total no. of students - 10", 0, 'L');
$pdf->MultiCell(0, 5, "10-19% - 8", 0, 'L');
$pdf->MultiCell(0, 5, "5-9% - 5", 0, 'L');

$pdf->Ln(2);


$pdf->SetFont('Arial', 'B', 11);
$pdf->MultiCell(0, 5, 'E7.4 - No. of core companies brought in for Placement - 5', 0, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 5, "2 marks / company (Max - 5)", 0, 'L');

$pdf->Ln(2);


$pdf->SetFont('Arial', 'B', 11);
$pdf->MultiCell(0, 5, 'E7.5 - Industry involvement in delivering the curriculum components, Industry sponsored labs/lab cubicles / no. of faculty gone for industry internship - 5', 0, 'L');
$pdf->AddPage();


$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'DECLARATION', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 8, "I hereby declare that all the furnished information is true to the best of my knowledge and belief.", 0, 'L');
$pdf->Ln(15);


$pdf->SetFont('Arial', '', 12);
$pdf->Cell(90, 8, 'Date:', 0, 0, 'L');
$pdf->Cell(0, 8, 'Signature of the HoD', 0, 1, 'R');

$pdf->Ln(15);


    return $pdf;
}

   public function insert_log($data) {
    // Check if a log already exists for staff + part + year
    $this->db->where('staff_id', $data['staff_id']);
    $this->db->where('part', $data['part']);
    $this->db->where('year', $data['year']);
    $query = $this->db->get('download_form');

    if ($query->num_rows() > 0) {
        // Update existing log (just timestamp)
        $this->db->where('staff_id', $data['staff_id']);
        $this->db->where('part', $data['part']);
        $this->db->where('year', $data['year']);
        return $this->db->update('download_form', ['downloaded_at' => $data['downloaded_at']]);
    } else {
        // Insert new record
        return $this->db->insert('download_form', $data);
    }
}
public function get_students() {
    return $this->db->select('student.register_no AS regno, student.name, program.program_name AS department, program.degree AS degree, student.emailid AS email, student.mobileno, student.status, "SSN" AS institution')
                    ->from('student')
                    ->join('program', 'program.id = student.program', 'left')
                    ->where('student.status', 'Active') // optional
                    ->order_by('student.register_no', 'ASC')
                    ->get()
                    ->result_array();
}

public function get_student_details($regno) {
    return $this->db->select('
            student.register_no AS regno,
            student.name,
            program.program_name AS department,
            program.degree AS degree,
            student.emailid AS email,
            student.mobileno,
            "Sri Sivasubramaniya Nadar College of Engineering" AS institution
        ')
        ->from('student')
        ->join('program', 'program.program_id = student.program', 'left')
        ->where('student.register_no', $regno)
        ->get()
        ->row_array();
}
public function get_staffs_details($staffid) {
    return $this->db->select('staffid, staffname, desg, dept, email, mobile')
                    ->from('staff')
                    ->where('staffid', $staffid)
                    ->get()
                    ->row_array();
}

public function insert_claim($staffid, $postData) {

    // Determine date for patent ID
  $date_for_id = $postData['date_of_publication'];


    $patent_id = $this->generate_patent_id($staffid, $date_for_id);

   $data = [
    'staffid' => $staffid,
    'patent_id' => $patent_id,
    'patent_title' => $postData['patent_title'],
    'patent_type' => 'Application',
    'application_no' => $postData['application_no'],
    'date_of_publication' => $postData['date_of_publication'],
    'author_count' => $postData['author_count'],
	 'created_at'         => date('Y-m-d H:i:s')
];


    if ($this->db->insert('patent', $data)) {
        return $patent_id; // return generated Patent ID
    } else {
        return false;
    }
}
public function update_claim($patent_id, $data) {
    $this->db->where('patent_id', $patent_id);
    return $this->db->update('patent', $data);
}



/*public function generate_patent_id($staffid, $date) {

    // Get staff details
    $staff = $this->db->get_where('staff', ['staffid' => $staffid])->row();
    if (!$staff) throw new Exception("Staff not found.");

    // Department code map
    $dept_map = [
        'Civil Engineering' => 'CE',
        'Mechanical Engineering' => 'ME',
        'Chemical Engineering' => 'CH',
        'Electrical and Electronics Engineering' => 'EE',
        'Electronics and Communication Engineering' => 'EC',
        'Biomedical Engineering' => 'BM',
        'Computer Science and Engineering' => 'CS',
        'Information Technology' => 'IT',
        'English' => 'EN',
        'Physics' => 'PH',
        'Chemistry' => 'CY',
        'Mathematics' => 'MA',
        'Master of Business Administration' => 'BA',
        'SACE-Director Office' => 'SE',
        'SSN Research Centre' => 'RC'
    ];

    $dcode = $dept_map[$staff->dept] ?? 'XX';

    // Academic year calculation (June to May)
    $duration_date = new DateTime($date);
    $year = (int)$duration_date->format('Y');
    $month = (int)$duration_date->format('n');

    $start_year = ($month >= 6) ? $year : $year - 1;
    $end_year = $start_year + 1;
    $academic_year = sprintf("%d-%02d", $start_year, $end_year % 100);

    // Prefix for all patents
    $prefix = 'PAT';

    // Count existing patents for this staff, dept, and academic year
    $this->db->like('patent_id', "$prefix-$dcode-$academic_year", 'after');
    $this->db->where('staffid', $staffid); // count only this staff
    $count = $this->db->count_all_results('patent');

    $increment = $count + 1;

    // Generate final Patent ID
    return "$prefix-$dcode-$academic_year-$increment"; // e.g., PAT-CS-2025-26-1
}*/
public function generate_patent_id($staffid, $date) {
    // Get staff details
    $staff = $this->db->get_where('staff', ['staffid' => $staffid])->row();
    if (!$staff) {
        // Fallback to session or default
        $staff = new stdClass();
        $staff->dept = $this->session->userdata('department') ?? 'General';
    }

    // Department code map
    $dept_map = [
        'Civil Engineering' => 'CE',
        'Mechanical Engineering' => 'ME',
        'Chemical Engineering' => 'CH',
        'Electrical and Electronics Engineering' => 'EE',
        'Electronics and Communication Engineering' => 'EC',
        'Biomedical Engineering' => 'BM',
        'Computer Science and Engineering' => 'CS',
        'Information Technology' => 'IT',
        'English' => 'EN',
        'Physics' => 'PH',
        'Chemistry' => 'CY',
        'Mathematics' => 'MA',
        'Master of Business Administration' => 'BA',
        'SACE-Director Office' => 'SE',
        'SSN Research Centre' => 'RC'
    ];

    $dcode = $dept_map[$staff->dept] ?? 'XX';

    // Academic year calculation (June to May)
    $duration_date = new DateTime($date);
    $year = (int)$duration_date->format('Y');
    $month = (int)$duration_date->format('n');

    $start_year = ($month >= 6) ? $year : $year - 1;
    $end_year = $start_year + 1;
    $academic_year = sprintf("%d-%02d", $start_year, $end_year % 100);

    // Prefix for all patents
    $prefix = 'PAT';

    // Count existing patents for this staff, dept, and academic year
    $this->db->like('patent_id', "$prefix-$dcode-$academic_year", 'after');
    $this->db->where('staffid', $staffid);
    $count = $this->db->count_all_results('patent');

    $increment = $count + 1;

    // Generate final Patent ID
    return "$prefix-$dcode-$academic_year-$increment";
}

public function get_patents_by_month_range() {
    $fromMonth = $this->input->post('fromMonth');
    $toMonth = $this->input->post('toMonth');
    $show_combined = $this->input->post('show_combined') ?? 0;
    
    $staffid = $this->session->userdata('username');
    
    $this->db->where('staffid', $staffid);
    
    // Filter by month range
    $this->db->where("DATE_FORMAT(created_at, '%Y-%m') >= ", $fromMonth);
    $this->db->where("DATE_FORMAT(created_at, '%Y-%m') <= ", $toMonth);
    
    // For combined patents, show only parent records or all based on flag
    if ($show_combined) {
        // Show all records including combined
        $this->db->order_by('created_at', 'DESC');
    } else {
        // Show only non-combined or parent combined records
        $this->db->group_start();
        $this->db->where('is_combined', 0);
        $this->db->or_where('combined_with IS NULL', null, false);
        $this->db->group_end();
        $this->db->order_by('created_at', 'DESC');
    }
    
    $query = $this->db->get('patent');
    $patents = $query->result_array();
    
    // Generate HTML table
    $html = '<table class="table table-bordered table-striped">';
    $html .= '<thead><tr>
                <th>Patent Title</th>
                <th>Type</th>
                <th>Application No</th>
                <th>Date of Publication</th>
                <th>Grant No</th>
                <th>Date of Grant</th>
                <th>Status</th>
                <th>Actions</th>
              </tr></thead><tbody>';
    
    foreach ($patents as $patent) {
        $status = $patent['approved'] == 1 ? 'Approved' : 'Pending';
        $statusClass = $patent['approved'] == 1 ? 'badge-success' : 'badge-warning';
        
        // Check if this is part of combined record
        $combined_info = '';
        if ($patent['is_combined'] == 1) {
            if ($patent['combined_with']) {
                $combined_info = '<br><small class="text-info">(Part of Combined Record)</small>';
            } else {
                $combined_info = '<br><small class="text-primary">(Parent Combined Record)</small>';
            }
        }
        
        $html .= '<tr>';
        $html .= '<td>' . $patent['patent_title'] . $combined_info . '</td>';
        $html .= '<td>' . $patent['patent_type'] . '</td>';
        $html .= '<td>' . $patent['application_no'] . '</td>';
        $html .= '<td>' . ($patent['date_of_publication'] ? date('d-m-Y', strtotime($patent['date_of_publication'])) : '-') . '</td>';
        $html .= '<td>' . ($patent['grant_no'] ? $patent['grant_no'] : '-') . '</td>';
        $html .= '<td>' . ($patent['date_of_grant'] ? date('d-m-Y', strtotime($patent['date_of_grant'])) : '-') . '</td>';
        $html .= '<td><span class="badge ' . $statusClass . '">' . $status . '</span></td>';
        $html .= '<td>';
        
        // Show edit option only for pending patents
        if ($patent['approved'] != 1) {
            $html .= '<button class="btn btn-sm btn-warning editPatentBtn" data-id="' . $patent['patent_id'] . '">Edit</button> ';
        }
        
        $html .= '<button class="btn btn-sm btn-info downloadPatentBtn" data-id="' . $patent['patent_id'] . '">Download</button>';
        
        // Show extend option for Application patents that are not part of combined
        if ($patent['patent_type'] == 'Application' && $patent['is_combined'] == 0 && $patent['approved'] != 1) {
            $html .= ' <button class="btn btn-sm btn-success extendPatentBtn" 
                      data-id="' . $patent['patent_id'] . '" 
                      data-title="' . htmlspecialchars($patent['patent_title']) . '">Extend to Granted</button>';
        }
        
        $html .= '</td>';
        $html .= '</tr>';
    }
    
    $html .= '</tbody></table>';
    
    echo json_encode(['result' => !empty($patents), 'table' => $html]);
}

public function get_patent_by_id($patentId)
{
    // Get patent details
    $this->db->select('*');
    $this->db->from('patent');
    $this->db->where('patent_id', $patentId);
    $patent = $this->db->get()->row_array();

    if(!$patent) return false;

    // Get authors
    $this->db->select('*');
    $this->db->from('patent_authors');
    $this->db->where('patent_id', $patentId);
    $authors = $this->db->get()->result_array();

    $patent['authors'] = $authors;

    return $patent;
}
/*public function generate_patent_pdf($patent_id)
{
    require_once APPPATH . 'plugins/fpdf.php';

    // Fetch patent data
    $patent = $this->db
        ->select('patent_id, patent_title, application_no, grant_no, date_of_publication, date_of_grant, staffid, author_count')
        ->from('patent')
        ->where('patent_id', $patent_id)
        ->get()
        ->row_array();

    if (!$patent) {
        show_error('Patent not found');
        return;
    }

    // Fetch department
    $staff = $this->db
        ->select('dept')
        ->from('staff')
        ->where('staffid', $patent['staffid'])
        ->get()
        ->row_array();
    $department = $staff ? $staff['dept'] : '-';

    // Fetch inventors
    $inventors = $this->db
        ->select('type, name, email, mobile')
        ->from('patent_authors')
        ->where('patent_id', $patent_id)
        ->get()
        ->result_array();

    $pdf = new FPDF();
    $pdf->AddPage('P','A4');

    // --- College Header ---
    $pdf->Image(FCPATH . 'assets/images/ssn_logo3.png', 5, 8, 20);
    $pdf->SetFont('Arial','B',13);
    $pdf->Cell(0,6,"Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603110",0,1,'C');
    $pdf->SetFont('Arial','I',10);
    $pdf->Cell(0,5,"(An Autonomous Institution, Affiliated to Anna University, Chennai)",0,1,'C');
    $pdf->Ln(5);

    // --- Main Heading ---
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,7,"Incentive Claim Form for the Published and Granted Patents",0,1,'C');
    $pdf->Ln(5);

    // --- Incentive Table ---
    $pdf->SetFont('Arial','',11);
    $cellHeight = 7;
    $rows = 2;
    $col1 = 50; // Incentive Policy
    $col2 = 35; // Label column (Published/Granted)
    $col3 = 35; // Amount
    $col4 = 35; // New column for Rs. 17,000
    $tableWidth = $col1 + $col2 + $col3 + $col4;
    $startX = ($pdf->GetPageWidth() - $tableWidth)/2;

    $pdf->SetXY($startX, $pdf->GetY());
    $pdf->Cell($col1, $cellHeight*$rows, 'Incentive Policy',1,0,'C');

    // First row
    $pdf->SetXY($startX + $col1, $pdf->GetY());
    $pdf->Cell($col2, $cellHeight, 'For Published',1,0,'C');
    $pdf->Cell($col3, $cellHeight, 'For Granted',1,0,'C');
    $pdf->Cell($col4, $cellHeight, 'Both',1,1,'C');

    // Second row
    $pdf->SetX($startX + $col1);
    $pdf->Cell($col2, $cellHeight, 'Rs.2000',1,0,'C');
    $pdf->Cell($col3, $cellHeight, 'Rs.15000',1,0,'C');
    $pdf->Cell($col4, $cellHeight, 'Rs.17000',1,1,'C');

    $pdf->Ln(2);
    $pdf->SetFont('Arial','',11);
    $pdf->SetX($startX + $tableWidth - 30);
    $pdf->Cell(50,6,'Date: ____________',0,1,'R');
    $pdf->Ln(5);

    // --- Parameters Table ---
    $pdf->SetFont('Arial','B',11);
    
    $col1 = 20;  // SI.No column
    $col2 = 60;  // Parameters column
    $col3 = 105; // Details column
    $tableWidth = $col1 + $col2 + $col3;
    $startX = ($pdf->GetPageWidth() - $tableWidth) / 2;
    $pdf->SetX($startX);

    // Header row
    $pdf->Cell($col1, 8, 'SI.No', 1, 0, 'C');
    $pdf->Cell($col2, 8, 'Parameters', 1, 0, 'C');
    $pdf->Cell($col3, 8, 'Details', 1, 1, 'C');

    $pdf->SetFont('Arial','',11);

    // Handle conditional display for Application/Grant info
$app_no  = !empty($patent['application_no']) ? $patent['application_no'] : 'Nill';
$grant_no = !empty($patent['grant_no']) ? $patent['grant_no'] : 'Nill';
$date_pub = !empty($patent['date_of_publication']) ? $patent['date_of_publication'] : 'Nill';
$date_grant = !empty($patent['date_of_grant']) ? $patent['date_of_grant'] : 'Nill';

$rows = [
    ['1', 'Title of the Application', $patent['patent_title']],
    ['2', 'Application No / Grant No', $app_no . ' / ' . $grant_no],
    ['3', 'Date of Publishing / Granted', $date_pub . ' / ' . $date_grant],
    ['4', 'Department', $department],
    ['5', 'Total No of Inventors', $patent['author_count']],
];

    foreach ($rows as $row) {
        $pdf->SetX($startX);
        $details = $row[2];
        
        // Calculate required height for multi-line content
        $textWidth = $pdf->GetStringWidth($details);
        $maxWidth = $col3 - 2; // Available width in details column
        
        if ($textWidth > $maxWidth) {
            // Calculate number of lines needed
            $lineHeight = 4;
            $numLines = ceil($textWidth / $maxWidth);
            $requiredHeight = max(8, $numLines * $lineHeight); // Minimum 8, adjust based on lines
            
            // Store current position
            $x = $pdf->GetX();
            $y = $pdf->GetY();
            
            // Draw SI.No cell with calculated height
            $pdf->Cell($col1, $requiredHeight, $row[0], 1, 0, 'C');
            
            // Draw Parameters cell with calculated height
            $pdf->Cell($col2, $requiredHeight, $row[1], 1, 0, 'L');
            
            // Draw Details cell with multi-line text
            $pdf->MultiCell($col3, $lineHeight, $details, 1, 'L');
            
            // Move to next row position
            $newY = $pdf->GetY();
            $pdf->SetY($y + $requiredHeight);
            
        } else {
            // Single line content
            $pdf->Cell($col1, 8, $row[0], 1, 0, 'C');
            $pdf->Cell($col2, 8, $row[1], 1, 0, 'L');
            $pdf->Cell($col3, 8, $details, 1, 1, 'L');
        }
    }

    // --- 6th row: Details of Inventors with nested table ---
    $pdf->SetX($startX);
    $outerRowX = $pdf->GetX();
    $outerRowY = $pdf->GetY();

    // Calculate height of nested table (header + inventors)
    $nestedRowHeight = 6;
    $nestedTableHeight = $nestedRowHeight * (count($inventors) + 1); // +1 for header

    // SI.No
    $pdf->Cell($col1, $nestedTableHeight + 8, '6', 1, 0, 'C'); // +8 for title row

    // Parameters + Details merged for title + nested table
    $mergedWidth = $col2 + $col3;
    $pdf->Cell($mergedWidth, 8, 'Details of the Inventors', 1, 1, 'C'); // Title row

    // Draw nested table inside merged cell
    $pdf->SetXY($outerRowX + $col1, $outerRowY + 8); // Start below title row

    // Nested table header
    $pdf->SetFont('Arial','B',10);

    $nestedCol2 = 70; // Name(Type)
    $nestedCol3 = 60; // Email
    $nestedCol4 = 35; // Mobile

    $pdf->Cell($nestedCol2, $nestedRowHeight, 'Name ', 1, 0, 'C');
    $pdf->Cell($nestedCol3, $nestedRowHeight, 'Email', 1, 0, 'C');
    $pdf->Cell($nestedCol4, $nestedRowHeight, 'Mobile', 1, 1, 'C');

    // Nested table data
    $pdf->SetFont('Arial','',10);
    foreach ($inventors as $inv) {
        $pdf->SetX($outerRowX + $col1);
        $pdf->Cell($nestedCol2, $nestedRowHeight, $inv['name'].' ('.$inv['type'].')', 1, 0, 'L');
        $pdf->Cell($nestedCol3, $nestedRowHeight, $inv['email'], 1, 0, 'L');
        $pdf->Cell($nestedCol4, $nestedRowHeight, $inv['mobile'], 1, 1, 'L');
    }

    // --- After inventors table ---
    $pdf->Ln(50);

    // Draw a centered horizontal line
    $pdf->SetFont('Arial','',11);
    $line = str_repeat('-', 50);
    $pdf->Cell(0, 6, $line, 0, 1, 'C');

    // Add "For IPR Office Work" below the line
    $pdf->Ln(2);
    $pdf->SetFont('Arial','B',11);
    $pdf->Cell(0, 7, 'For IPR Office Work', 0, 1, 'C');
    $pdf->Ln(8);
    $pdf->SetFont('Arial','',11);

    // Define column widths
    $col1 = 95;
    $col2 = 95;
    $tableWidth = $col1 + $col2;
    $startX = ($pdf->GetPageWidth() - $tableWidth) / 2;

    // First row: Eligible Amount
    $pdf->SetX($startX);
    $pdf->Cell($col1, 15, 'Eligible Amount : ', 1, 0, 'L');
    $pdf->Cell($col2, 15, '', 1, 1, 'L');

    // Second row: Verified By & Approved By
    $pdf->SetX($startX);
    $pdf->Cell($col1, 15, 'Verified By:', 1, 0, 'L');
    $pdf->Cell($col2, 15, 'Approved By ', 1, 1, 'C');
    $pdf->Ln(5);
    $pdf->SetFont('Arial','',11);
    $pdf->Cell(0, 7, 'Eligible Amount = Incentive amount / No of inventors', 0, 1, 'L');

    $pdf->Output('I','Patent_'.$patent['patent_id'].'.pdf');
}*/
public function generate_patent_pdf($patent_id, $type, $staffid)
{
    require_once APPPATH . 'plugins/fpdf.php';

    $patent = $this->db
        ->select('patent_id, patent_title, application_no, grant_no, date_of_publication, date_of_grant, staffid, author_count,is_combined,patent_type')
        ->from('patent')
        ->where('patent_id', $patent_id)
        ->group_start()
            ->where('staffid', $staffid)  // PI
            ->or_where("EXISTS (SELECT 1 FROM patent_authors pa WHERE pa.patent_id = patent.patent_id AND pa.empcode = '$staffid')") // Co-author
        ->group_end()
        ->get()
        ->row_array();

    if (!$patent) {
        show_error('Patent not found');
        return;
    }
	$patent_type = strtolower($patent['patent_type']);
$is_combined = (int)$patent['is_combined'];

if ($type === 'application') {
    // ✅ Always allowed
}

elseif ($type === 'granted') {

    // ❌ Not granted patent
    if ($patent_type !== 'granted') {
        show_error('Patent is not granted', 403);
        return;
    }

    // ❌ Combined → granted PDF not allowed
    if ($is_combined === 1) {
        show_error('Granted PDF not allowed for combined patent', 403);
        return;
    }
}

elseif ($type === 'both') {

    // ❌ Both allowed only for combined
    if ($is_combined !== 1) {
        show_error('Both PDF allowed only for combined patents', 403);
        return;
    }
}

else {
    show_error('Invalid PDF type', 400);
    return;
}


    // Fetch department
    $staff = $this->db
        ->select('dept')
        ->from('staff')
        ->where('staffid', $patent['staffid'])
        ->get()
        ->row_array();
    $department = $staff ? $staff['dept'] : '-';

    // Fetch inventors
    $inventors = $this->db
        ->select('empcode, type, name, email, mobile')
        ->from('patent_authors')
        ->where('patent_id', $patent_id)
        ->get()
        ->result_array();

    // Fetch approval details ONLY for granted
    $approval = $this->db
        ->where('patent_id', $patent_id)
        ->get('patent_approval')
        ->row_array();

    // Create PDF
    $pdf = new FPDF();
    $pdf->AddPage('P', 'A4');
	

    // --- College Header ---
    $pdf->Image(FCPATH . 'assets/images/ssn_logo3.png', 5, 8, 20);
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(0, 6, "Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam - 603110", 0, 1, 'C');
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 5, "(An Autonomous Institution, Affiliated to Anna University, Chennai)", 0, 1, 'C');
    $pdf->Ln(5);

    // --- Main Heading ---
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 7, "Incentive Claim Form for the Published and Granted Patents", 0, 1, 'C');
    $pdf->Ln(5);

    // --- Determine Patent Status ---
    // Check if patent is granted
    $is_granted = (!empty($patent['grant_no']) && !empty($patent['date_of_grant']));
    
    // ---------------- INCENTIVE & HEADING (FIXED) ----------------

if ($type === 'application') {

    // Application only
    $incentive = 2000;
    $heading   = 'For Published Patent: Rs.2000';

}
elseif ($type === 'granted') {

    if ($is_combined === 1) {
        // BOTH (Granted + Application)
        $incentive = 17000; // 2000 + 15000
        $heading   = 'For Published + Granted Patent: Rs.17000';
    } else {
        // Granted only
        $incentive = 15000;
        $heading   = 'For Granted Patent: Rs.15000';
    }

}
elseif ($type === 'both') {

    // BOTH always 17000
    $incentive = 17000;
    $heading   = 'Both Rs.17000';

}
else {
    show_error('Invalid incentive type', 400);
    return;
}

$per_head = $incentive / max(1, $patent['author_count']);


    // --- Incentive Table ---
    $pdf->SetFont('Arial', '', 11);
    $cellHeight = 7;

    $col1 = 60;
    $col2 = 60;
    $tableWidth = $col1 + $col2;
    $startX = ($pdf->GetPageWidth() - $tableWidth) / 2;

    // Header Row
    $pdf->SetX($startX);
    $pdf->Cell($col1, $cellHeight, 'Incentive Policy', 1, 0, 'C');
    $pdf->Cell($col2, $cellHeight, $heading, 1, 1, 'C');

    // Authors Count
    $pdf->SetX($startX);
    $pdf->Cell($col1, $cellHeight, 'Number of Authors', 1, 0, 'C');
    $pdf->Cell($col2, $cellHeight, $patent['author_count'], 1, 1, 'C');

    // Eligible per author
    $pdf->SetX($startX);
    $pdf->Cell($col1, $cellHeight, 'Incentive Eligible Per Author', 1, 0, 'C');
    $pdf->Cell($col2, $cellHeight, "Rs. " . number_format($per_head) . " (Staff ID: $staffid)", 1, 1, 'C');
// ---------------- APPROVAL DETAILS (Only if granted) ----------------
    if ($is_granted && !empty($approval)) {
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 7, '*Published claim Approved on : ' . $approval['approved_date'], 0, 1, 'L');
    }
    $pdf->Ln(8);
    $pdf->Ln(2);
    $pdf->SetX($startX + $tableWidth - 30);
    $pdf->Cell(50, 6, 'Date: ____________', 0, 1, 'R');
    $pdf->Ln(5);

    // --- Prepare Application / Grant values ---
    if (!empty($patent['application_no']) && !empty($patent['grant_no'])) {
        $app_grant = $patent['application_no'] . ' / ' . $patent['grant_no'];
    } elseif (!empty($patent['application_no'])) {
        $app_grant = $patent['application_no'] . ' / Nill';
    } elseif (!empty($patent['grant_no'])) {
        $app_grant = 'Nill / ' . $patent['grant_no'];
    } else {
        $app_grant = 'Nill';
    }

    if (!empty($patent['date_of_publication']) && !empty($patent['date_of_grant'])) {
        $date_pub_grant = $patent['date_of_publication'] . ' / ' . $patent['date_of_grant'];
    } elseif (!empty($patent['date_of_publication'])) {
        $date_pub_grant = $patent['date_of_publication'] . ' / Nill';
    } elseif (!empty($patent['date_of_grant'])) {
        $date_pub_grant = 'Nill / ' . $patent['date_of_grant'];
    } else {
        $date_pub_grant = 'Nill';
    }

    // --- Parameters Table ---
    $pdf->SetFont('Arial', 'B', 11);

    $col1 = 20;
    $col2 = 60;
    $col3 = 105;
    $tableWidth = $col1 + $col2 + $col3;
    $startX = ($pdf->GetPageWidth() - $tableWidth) / 2;
    $pdf->SetX($startX);

    $pdf->Cell($col1, 8, 'SI.No', 1, 0, 'C');
    $pdf->Cell($col2, 8, 'Parameters', 1, 0, 'C');
    $pdf->Cell($col3, 8, 'Details', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 11);

    $rows = [
        ['1', 'Title of the Application', $patent['patent_title']],
        ['2', 'Application No / Grant No', $app_grant],
        ['3', 'Date of Publishing / Granted', $date_pub_grant],
        ['4', 'Department', $department],
        ['5', 'Total No of Inventors', $patent['author_count']],
    ];

    foreach ($rows as $row) {
        $pdf->SetX($startX);
        $details = $row[2];
        
        $textWidth = $pdf->GetStringWidth($details);
        $maxWidth = $col3 - 2;
        
        if ($textWidth > $maxWidth) {
            $lineHeight = 4;
            $numLines = ceil($textWidth / $maxWidth);
            $requiredHeight = max(8, $numLines * $lineHeight);
            
            $x = $pdf->GetX();
            $y = $pdf->GetY();
            
            $pdf->Cell($col1, $requiredHeight, $row[0], 1, 0, 'C');
            $pdf->Cell($col2, $requiredHeight, $row[1], 1, 0, 'L');
            $pdf->MultiCell($col3, $lineHeight, $details, 1, 'L');
            
            $pdf->SetY($y + $requiredHeight);
        } else {
            $pdf->Cell($col1, 8, $row[0], 1, 0, 'C');
            $pdf->Cell($col2, 8, $row[1], 1, 0, 'L');
            $pdf->Cell($col3, 8, $details, 1, 1, 'L');
        }
    }

    // --- Inventors Table ---
    $pdf->SetX($startX);
    $outerRowX = $pdf->GetX();
    $outerRowY = $pdf->GetY();

    $nestedRowHeight = 6;
    $nestedTableHeight = $nestedRowHeight * (count($inventors) + 1);

    $pdf->Cell($col1, $nestedTableHeight + 8, '6', 1, 0, 'C');
    $mergedWidth = $col2 + $col3;
    $pdf->Cell($mergedWidth, 8, 'Details of the Inventors', 1, 1, 'C');

    $pdf->SetXY($outerRowX + $col1, $outerRowY + 8);

    $pdf->SetFont('Arial', 'B', 10);

    $nestedCol2 = 70;
    $nestedCol3 = 60;
    $nestedCol4 = 35;

    $pdf->Cell($nestedCol2, $nestedRowHeight, 'Name ', 1, 0, 'C');
    $pdf->Cell($nestedCol3, $nestedRowHeight, 'Email', 1, 0, 'C');
    $pdf->Cell($nestedCol4, $nestedRowHeight, 'Mobile', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);
    foreach ($inventors as $inv) {
        $pdf->SetX($outerRowX + $col1);
        $pdf->Cell($nestedCol2, $nestedRowHeight, $inv['name'] . ' (' . $inv['empcode'] . ')', 1, 0, 'L');
        $pdf->Cell($nestedCol3, $nestedRowHeight, $inv['email'], 1, 0, 'L');
        $pdf->Cell($nestedCol4, $nestedRowHeight, $inv['mobile'], 1, 1, 'L');
    }

    

    // --- IPR Office Section ---
    $pdf->Ln(50);

    $pdf->SetFont('Arial', '', 11);
    $line = str_repeat('-', 50);
    $pdf->Cell(0, 6, $line, 0, 1, 'C');

    $pdf->Ln(2);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 7, 'For IPR Office Work', 0, 1, 'C');
    $pdf->Ln(8);

    $pdf->SetFont('Arial', '', 11);

    $col1 = 95;
    $col2 = 95;
    $tableWidth = $col1 + $col2;
    $startX = ($pdf->GetPageWidth() - $tableWidth) / 2;

    $pdf->SetX($startX);
    $pdf->Cell($col1, 15, 'Eligible Amount : ', 1, 0, 'L');
    $pdf->Cell($col2, 15, '', 1, 1, 'L');

    $pdf->SetX($startX);
    $pdf->Cell($col1, 15, 'Verified By:', 1, 0, 'L');
    $pdf->Cell($col2, 15, 'Approved By ', 1, 1, 'C');

    // Output
    $pdf->Output('I', 'Patent_' . $patent['patent_id'] . '.pdf');
}
public function get_latest_increments($department_code, $academic_year, $activity_short = "PTI") {

    $this->db->select('COUNT(*) as entry_count');
    $this->db->from('activity');
    $this->db->where('unique_id LIKE', "{$department_code}/{$academic_year}/{$activity_short}/%");
    $query = $this->db->get();

    if ($query->num_rows() > 0 && $query->row()->entry_count == 0) {
        return 0;
    }

    $this->db->select('MAX(CAST(SUBSTRING_INDEX(unique_id, "/", -1) AS UNSIGNED)) as max_increment');
    $this->db->from('activity');
    $this->db->where('unique_id LIKE', "{$department_code}/{$academic_year}/{$activity_short}/%");
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        $result = $query->row();
        return is_numeric($result->max_increment) ? (int)$result->max_increment : 0;
    }

    return 0;
}
public function get_department_code_from_name($department) {
    $map = [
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

    return $map[$department] ?? null;
}
public function get_semesters_from_sublink($cycle, $branch, $batch, $regulation)
{
    $this->db->select('DISTINCT(a.sem)');
    $this->db->from('sublink a');

    // PROGRAM (include common)
    $this->db->group_start();
    $this->db->where('a.program', $branch);
    $this->db->or_where('a.program', 1000);
    $this->db->group_end();

   
    $this->db->where('a.regulation', $regulation);

   
    $this->db->group_start();

        // REGULAR → same batch
        $this->db->group_start();
        $this->db->where('a.type', 1);
        $this->db->where('a.batch', $batch);
        $this->db->group_end();

        // ARREAR → ANY batch
        $this->db->or_group_start();
        $this->db->where('a.type', 0);
        $this->db->group_end();

    $this->db->group_end();

    // EXACT cycle
    $this->db->where('a.cycle', $cycle);

    $this->db->order_by('a.sem', 'ASC');

    return $this->db->get()->result();
}

public function get_practical_subjects($cycle, $branch, $batch, $section, $sem, $regulation)
{

    $this->db->group_start();
    $this->db->where('a.program', $branch);
    $this->db->or_where('a.program', 1000);
    $this->db->group_end();

    
    $this->db->where('a.regulation', $regulation);

    
    $this->db->group_start();

        // REGULAR → same batch + same sem
        $this->db->group_start();
        $this->db->where('a.type', 1);
        $this->db->where('a.batch', $batch);
        $this->db->where('a.sem', $sem);
        $this->db->group_end();

        
        $this->db->or_group_start();
        $this->db->where('a.type', 0);
        $this->db->where('a.sem', $sem);
        $this->db->group_end();

    $this->db->group_end();

    // SECTION FILTER
    if (!empty($section) && $section != 'all') {
        $this->db->where('(a.section = "'.$section.'" OR a.section IS NULL)', NULL, FALSE);
    }

    // EXACT cycle
    $this->db->where('a.cycle', $cycle);

    // SELECT
    $this->db->select('a.subcode, b.subject_name, a.type as sublink_type');
    $this->db->from('sublink a');
    $this->db->join('subject b', 'a.subcode = b.subject_code');

    // PRACTICAL FILTER
    $this->db->where("(b.type IN ('lab','project','practical') 
        OR b.type LIKE 'li%' 
        OR b.type LIKE 'lit%')");

    $this->db->order_by('a.subcode ASC, a.type ASC');

    $query = $this->db->get();

    $option = '<option value="">Choose Practical Subject</option>';
    $seen = [];

    foreach ($query->result() as $row) {

        $key = $row->subcode . '_' . $row->sublink_type;
        if (isset($seen[$key])) continue;
        $seen[$key] = true;

        $type_label = ($row->sublink_type == 0) ? ' [Arrear]' : ' [Regular]';

        $option .= '<option value="'.$row->subcode.'_'.$row->sublink_type.'">'
            .$row->subcode.' - '.$row->subject_name.$type_label
            .'</option>';
    }

    return $option;
}
public function get_practical_schedule_details($cycle, $branch, $batch, $sem, $subject, $exam_date, $section = null)
{
    $branch_info = $this->GM->get_branch_info($branch);

    if (empty($section) || strtolower($section) == 'all') {
        $section = null;
    }

    // Parse subject
    $subject_parts = explode('_', $subject);
    $subject_code  = $subject_parts[0];
    $subject_type  = isset($subject_parts[1]) ? (int)$subject_parts[1] : 1;

    $subject_info = $this->GM->get_subject_info($subject_code);

    // ALL STAFF
    $all_staff = $this->db->select('staffid, staffname, desg, dept')
        ->from('staff')
        ->where('resigned', 1)
        ->order_by('staffname')
        ->get()->result_array();

    // 🔥 STAFF FROM SUBLINK (FILTER BY SUBJECT + CYCLE)
    $this->db->select('a.staffid, s.staffname, a.section, s.desg, s.dept');
    $this->db->from('sublink a');
    $this->db->join('staff s', 'a.staffid = s.staffid');

    $this->db->where('a.batch', $batch);
    $this->db->where('a.sem', $sem);
    $this->db->where('a.subcode', $subject_code);
	// 🔥 MAIN FIX (department filter)
$this->db->where('s.dept', $branch_info['programname']);
    $this->db->where('a.cycle', $cycle);
    $this->db->where('a.type', $subject_type);
    $this->db->where('s.resigned', 1);

    $teachers = $this->db->get()->result();

    // MAP STAFF BY SECTION
    $teachers_by_section = [];
    foreach ($teachers as $row) {
        $teachers_by_section[$row->section ?? 'single'] = [
            'id' => $row->staffid,
            'name' => $row->staffname,
            'section' => $row->section,
            'designation' => $row->desg,
            'department' => $row->dept
        ];
    }

    // SECTION CHECK
    $sec_count = $this->db->select('COUNT(DISTINCT section) as cnt')
        ->from('student')
        ->where('program', $branch)
        ->where('year_of_joining', $batch)
        ->where('status', 'active')
        ->get()->row()->cnt;

    $has_sections = ($sec_count > 1);

    $result = [];

    // ================= SINGLE SECTION =================
    if (!$has_sections) {

        $default_teacher = !empty($teachers_by_section)
            ? array_values($teachers_by_section)[0]
            : null;

        $student_count = 0;

        if ($default_teacher) {
            $student_count = $this->db
                ->select('COUNT(DISTINCT scr.register_no) as total')
                ->from('student_course_registration scr')
                ->join('student s', 's.register_no = scr.register_no')
                ->where('scr.subject_code', $subject_code)
                ->where('scr.semester', $sem)
                ->where('scr.registration_date', $cycle)

                // 🔥 MAIN FIX
                ->where('scr.staffid', $default_teacher['id'])

                ->where('s.status', 'active')
                ->get()->row()->total ?? 0;
        }

        $result[] = [
            'degree_name' => $branch_info['degree'] ?? '',
            'branch_name' => $branch_info['programname'] ?? '',
            'semester' => $sem,
            'section' => '',
            'section_display' => 'Single Section',
            'subject_code' => $subject_code,
            'subject_name' => $subject_info['subname'] ?? '',
            'student_count' => $student_count,
            'exam_date' => $exam_date,
            'batches' => 1,
            'default_internal_examiner' => $default_teacher,
            'all_staff' => $all_staff,
            'subject_type' => $subject_type,
            'type_label' => ($subject_type == 0) ? 'Arrear' : 'Regular'
        ];
    }

    // ================= MULTIPLE SECTION =================
    else {

        $sections = ($section === null)
            ? $this->db->distinct()->select('section')
                ->from('student')
                ->where('program', $branch)
                ->where('year_of_joining', $batch)
                ->where('status', 'active')
                ->order_by('section')
                ->get()->result()
            : [(object)['section' => $section]];

        foreach ($sections as $row) {

            $sec = $row->section;
            $teacher = $teachers_by_section[$sec] ?? null;

            $student_count = 0;

            if ($teacher) {
                $this->db->select('COUNT(DISTINCT scr.register_no) as total');
                $this->db->from('student_course_registration scr');
                $this->db->join('student s', 's.register_no = scr.register_no');

                $this->db->where('scr.subject_code', $subject_code);
                $this->db->where('scr.semester', $sem);
                $this->db->where('scr.registration_date', $cycle);

                // 🔥 MAIN FIX
                $this->db->where('scr.staffid', $teacher['id']);

                $this->db->where('s.status', 'active');
                $this->db->where('s.section', $sec);

                $student_count = $this->db->get()->row()->total ?? 0;
            }

            $result[] = [
                'degree_name' => $branch_info['degree'] ?? '',
                'branch_name' => $branch_info['programname'] ?? '',
                'semester' => $sem,
                'section' => $sec,
                'section_display' => 'Section ' . $sec,
                'subject_code' => $subject_code,
                'subject_name' => $subject_info['subname'] ?? '',
                'student_count' => $student_count,
                'exam_date' => $exam_date,
                'batches' => 1,
                'default_internal_examiner' => $teacher,
                'all_staff' => $all_staff,
                'subject_type' => $subject_type,
                'type_label' => ($subject_type == 0) ? 'Arrear' : 'Regular'
            ];
        }
    }

    return $result;
}



public function get_student_count_by_type($cycle, $branch, $batch, $sem, $subject_code, $type, $section = null)
{
    if ($type == 1) {
        // ✅ REGULAR
        $this->db->select('COUNT(DISTINCT scr.register_no) as total');
        $this->db->from('student_course_registration scr');
        $this->db->join('student s', 's.register_no = scr.register_no');

        $this->db->where('scr.registration_date', $cycle);
    } else {
        // ✅ ARREAR (🔥 IMPORTANT FIX)
        $this->db->select('COUNT(DISTINCT scr.register_no) as total');
        $this->db->from('mapping m');
        $this->db->join('student_course_registration scr', 'scr.registration_id = m.registration_id');
        $this->db->join('student s', 's.register_no = scr.register_no');

        $this->db->where('m.exam_registration_date', $cycle);
    }

    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('scr.semester', $sem);
    $this->db->where('s.program', $branch);
    $this->db->where('s.year_of_joining', $batch);
    $this->db->where('s.status', 'active');

    if (!empty($section)) {
        $this->db->where('s.section', $section);
    }

    return $this->db->get()->row()->total ?? 0;
}
/**
 * Debug function to check student counts
 */

   /* public function split_students_into_batches($cycle, $branch, $batch, $sem, $subject, $num_batches, $section = null)
{
    // Normalize section
    if (empty($section) || strtolower($section) == 'all' || $section == 'single') {
        $section = null;
    }
    
    // Parse subject to get code and type (format: "UCE2711_0" or "UCE2711_1")
    $subject_parts = explode('_', $subject);
    $subject_code = $subject_parts[0];
    $subject_type = isset($subject_parts[1]) ? (int)$subject_parts[1] : 1; // Default to regular
    
    // Get students based on subject type
    $this->db->select('scr.register_no, s.name, s.section');
    $this->db->from('student_course_registration scr');
    $this->db->join('student s', 'scr.register_no = s.register_no');
    $this->db->join('sublink sl', 'sl.subcode = scr.subject_code AND sl.program = s.program AND sl.sem = scr.semester');
    
    if ($subject_type == 0) {
        // ARREAR: registration_date != cycle AND sublink.type = 0
        $this->db->where('scr.registration_date !=', $cycle);
        $this->db->where('sl.type', 0);
    } else {
        // REGULAR: registration_date = cycle AND sublink.type = 1
        $this->db->where('scr.registration_date', $cycle);
        $this->db->where('sl.type', 1);
    }
    
    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('scr.semester', $sem);
    $this->db->where('s.program', $branch);
    $this->db->where('s.year_of_joining', $batch);
    $this->db->where('s.status', 'active');

    if ($section !== null) {
        $this->db->where('s.section', $section);
    }

    $this->db->order_by('s.section, s.register_no');
    $query = $this->db->get();

    $students = [];
    if ($query->num_rows() > 0) {
        foreach ($query->result() as $row) {
            $students[] = [
                'register_no' => $row->register_no,
                'name' => $row->name,
                'section' => $row->section ?: 'SINGLE'
            ];
        }
    }

    $total_students = count($students);
    $batches = [];

    if ($total_students > 0 && $num_batches > 0) {
        $base_size = floor($total_students / $num_batches);
        $remainder = $total_students % $num_batches;
        $start = 0;

        for ($i = 1; $i <= $num_batches; $i++) {
            $batch_size = $base_size + ($i <= $remainder ? 1 : 0);
            $batch_students = array_slice($students, $start, $batch_size);
            
            $batch_sections = [];
            $register_nos = [];
            
            foreach ($batch_students as $student) {
                if (!in_array($student['section'], $batch_sections)) {
                    $batch_sections[] = $student['section'];
                }
                $register_nos[] = $student['register_no'];
            }

            $batches[] = [
                'batch_no' => $i,
                'student_count' => count($batch_students),
                'students' => $batch_students,
                'sections' => implode(', ', $batch_sections),
                'register_nos' => $register_nos
            ];

            $start += $batch_size;
        }
    }

    return [
        'total_students' => $total_students,
        'num_batches' => (int)$num_batches,
        'batches' => $batches,
        'section_count' => count(array_unique(array_column($students, 'section'))),
        'section_details' => array_count_values(array_column($students, 'section')),
        'subject_type' => $subject_type,
        'type_label' => ($subject_type == 0) ? 'Arrear' : 'Regular'
    ];
}
    public function get_teaching_staff() {
        $this->db->select('staffid, staffname, desg, dept');
        $this->db->from('staff');
        $this->db->where('resigned', 1);
        
        // Filter teaching staff by designation
        $this->db->group_start();
        $this->db->like('desg', 'professor', 'both');
        $this->db->or_like('desg', 'assistant professor', 'both');
        $this->db->or_like('desg', 'associate professor', 'both');
        $this->db->or_like('desg', 'lecturer', 'both');
        $this->db->or_like('desg', 'faculty', 'both');
        $this->db->group_end();
        
        $this->db->order_by('staffname');
        $query = $this->db->get();
        
        $staff_list = [];
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $staff_list[] = [
                    'id' => $row->staffid,
                    'staffname' => $row->staffname,
                    'staffid' => $row->staffid,
                    'designation' => $row->desg,
                    'department' => $row->dept
                ];
            }
        }
        return $staff_list;
    }*/
public function split_students_into_batches($cycle, $branch, $batch, $sem, $subject, $num_batches, $section = null)
{
    $subject = trim($subject ?? '');
    if (empty($subject)) {
        return ['status' => 'success', 'data' => ['total_students' => 0, 'num_batches' => 0, 'batches' => []]];
    }

    $subject_parts = explode('_', $subject);
    $subject_code  = $subject_parts[0];
    $subject_type  = isset($subject_parts[1]) ? (int)$subject_parts[1] : 1;

    if (empty($section) || strtolower($section) == 'all' || $section == 'single') {
        $section = null;
    }

    // -----------------------------
    // Step 1: Get staff linked to this subject + branch
    // -----------------------------
   $branch_info = $this->GM->get_branch_info($branch);

$staff_list = $this->db->select('a.staffid, s.staffname, s.dept, s.desg')
    ->from('sublink a')
    ->join('staff s', 'a.staffid = s.staffid')
    ->where('a.subcode', $subject_code)
    ->where('s.dept', $branch_info['programname'])
    ->where('a.batch', $batch)
    ->where('a.sem', $sem)
    ->where('a.cycle', $cycle)
    ->where('s.resigned', 1)
    ->get()
    ->result_array();

if (empty($staff_list)) {
    return ['status' => 'success', 'data' => ['total_students' => 0, 'num_batches' => 0, 'batches' => []]];
}

$staff_ids = array_column($staff_list, 'staffid');

$this->db->select('s.register_no, s.section, s.program, scr.staffid')
    ->from('student_course_registration scr')
    ->join('student s', 's.register_no = scr.register_no')
    ->where_in('scr.staffid', $staff_ids)
    ->where('scr.subject_code', $subject_code)
    ->where('scr.semester', $sem)
    ->where('s.program', $branch)
    ->where('s.year_of_joining', $batch)
    ->where('s.status', 'active');

if ($section !== null) {
    $this->db->where('s.section', $section);
}

$students = $this->db->order_by('s.register_no', 'ASC')->get()->result_array();

    // -----------------------------
    // Step 2: Fetch students linked to these staff
    // -----------------------------
    if ($subject_type == 1) {
        $this->db->select('s.register_no, s.section, s.program, scr.staffid');
        $this->db->from('student_course_registration scr');
        $this->db->join('student s', 's.register_no = scr.register_no');
        $this->db->where('scr.registration_date', $cycle); // regular
    } else {
        $this->db->select('s.register_no, s.section, s.program, scr.staffid');
        $this->db->from('mapping m');
        $this->db->join('student_course_registration scr', 'scr.registration_id = m.registration_id');
        $this->db->join('student s', 's.register_no = scr.register_no');
        $this->db->where('m.exam_registration_date', $cycle); // arrear
    }

    $this->db->where_in('scr.staffid', $staff_ids);
    $this->db->where('scr.subject_code', $subject_code);
    $this->db->where('scr.semester', $sem);
    $this->db->where('s.program', $branch);
    $this->db->where('s.year_of_joining', $batch);
    $this->db->where('s.status', 'active');

    if ($section !== null) {
        $this->db->where('s.section', $section);
    }

    $students = $this->db->order_by('s.register_no', 'ASC')->get()->result_array();

    if (empty($students)) {
        return ['status' => 'success', 'data' => ['total_students' => 0, 'num_batches' => 0, 'batches' => []]];
    }

    // -----------------------------
    // Step 3: Split into batches
    // -----------------------------
    $total_students = count($students);
    $num_batches = max(1, (int)$num_batches);
    $base = floor($total_students / $num_batches);
    $extra = $total_students % $num_batches;

    $batches = [];
    $start = 0;

    foreach (range(1, $num_batches) as $i) {
        $size = $base + ($i <= $extra ? 1 : 0);
        $batch_students = array_slice($students, $start, $size);

        // attach staff info
        foreach ($batch_students as &$student) {
            $sid = $student['staffid'];
            $staff_info = array_filter($staff_list, fn($s) => $s['staffid'] == $sid);
            if (!empty($staff_info)) {
                $info = array_values($staff_info)[0];
                $student['staff_name'] = $info['staffname'];
                $student['staff_dept'] = $info['dept'];
                $student['staff_designation'] = $info['desg'];
            }
        }

        $batches[] = [
            'batch_no' => $i,
            'student_count' => count($batch_students),
            'students' => $batch_students
        ];

        $start += $size;
    }

    return ['status' => 'success', 'data' => [
        'total_students' => $total_students,
        'num_batches' => $num_batches,
        'batches' => $batches
    ]];
}
    public function get_batch_summary($schedule_id) {
        $this->db->select('batch_no, COUNT(*) as student_count, GROUP_CONCAT(DISTINCT section) as sections');
        $this->db->from('practical_schedule_students');
        $this->db->where('schedule_id', $schedule_id);
        $this->db->group_by('batch_no');
        $this->db->order_by('batch_no');
        $query = $this->db->get();
        
        return $query->result_array();
    }
	public function get_students_for_practical($cycle, $branch, $batch, $sem, $subject, $section = null)
{
    // Simple query to get students
    $this->db->select('s.register_no, s.name, s.section');
    $this->db->from('student s');
    $this->db->join('student_course_registration scr', 's.register_no = scr.register_no');
    $this->db->where('scr.subject_code', $subject);
    $this->db->where('scr.semester', $sem);
    $this->db->where('s.program', $branch);
    $this->db->where('s.year_of_joining', $batch);
    $this->db->where('s.status', 'active');
    
    if ($section && $section != 'all' && $section != 'single') {
        $this->db->where('s.section', $section);
    }
    
    $query = $this->db->get();
    return $query->result_array();
}
public function get_saved_student_details($cycle, $branch, $batch, $sem, $subject, $section, $exam_date) {
    $this->db->select('pss.*, ps.degree, ps.branch, ps.semester');
    $this->db->from('practical_schedule_students pss');
    $this->db->join('practical_schedule ps', 'pss.schedule_id = ps.id');
    $this->db->where('ps.cycle', $cycle);
    $this->db->where('ps.branch', $branch);
    $this->db->where('ps.batch', $batch);
    $this->db->where('ps.semester', $sem);
    $this->db->where('ps.subject', $subject);
    $this->db->where('ps.exam_date', $exam_date);
    
    if ($section && $section != 'single' && $section != '') {
        $this->db->where('ps.section', $section);
    }
    
    $this->db->order_by('pss.batch_no', 'ASC');
    $this->db->order_by('pss.register_no', 'ASC');
    
    $query = $this->db->get();
    return $query->result_array();
}
   public function get_teaching_staff() {
        $this->db->select('staffid, staffname, desg, dept');
        $this->db->from('staff');
        $this->db->where('resigned', 1);
        
        // Filter teaching staff by designation
        $this->db->group_start();
        $this->db->like('desg', 'professor', 'both');
        $this->db->or_like('desg', 'assistant professor', 'both');
        $this->db->or_like('desg', 'associate professor', 'both');
        $this->db->or_like('desg', 'lecturer', 'both');
        $this->db->or_like('desg', 'faculty', 'both');
        $this->db->group_end();
        
        $this->db->order_by('staffname');
        $query = $this->db->get();
        
        $staff_list = [];
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $staff_list[] = [
                    'id' => $row->staffid,
                    'staffname' => $row->staffname,
                    'staffid' => $row->staffid,
                    'designation' => $row->desg,
                    'department' => $row->dept
                ];
            }
        }
        return $staff_list;
    }




//Hema code end

















}








