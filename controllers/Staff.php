<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
Class Staff extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'AU');
        $this->load->model('Staff_model', 'SM');
		 $this->load->model('Staff_model_second', 'SMS');
        $this->load->model('General_model', 'GM');
        $this->load->model('Consolidated_Quotawise_Perforamance_Model', 'CM');
        $this->load->library('upload');
        if ($this->AU->is_logged_in('staff')) {
            if (!$this->AU->is_auth_user('staff')) {
                echo $this->load->view('404', '', true);
                die();
            }
        } else {
            redirect('Login/staff');
        }
    }
    public function index()
    {
        $this->dashboard();
    }
    public function dashboard()
    {
        $data['active'] = 'dashboard';
        $data['active2'] = '';
        $res=$this->AU->isPasswordReset($this->session->userdata('username'));
        if ($res) {
        //  var_dump($this->session);
              if( $this->session->userdata('is_clerk') ==true){
                redirect("Clerk/dashboard");
              }else{
                $this->load->view('Staff/dashboard', $data);
                //$this->output->enable_profiler(TRUE);

              }
        } else {
            $this->load->view('Staff/reset_password');
        }
        //var_dump($this->session);
    }
  /*  public function dashboard()
    {
       try {
        $data['active'] = 'dashboard';
         $username = $this->session->userdata('username');
         if ($username !=1) {
             throw new Exception("Username not found in session.");
         }
          $res = $this->AU->isPasswordReset($username);
         if ($res) {

              if( $this->session->userdata('is_clerk') ==true){
                 redirect("Clerk/dashboard");
               }else{
                 $this->load->view('Staff/dashboard', $data);
        //         //$this->output->enable_profiler(TRUE);

             }
         } else {
          $this->load->view('Staff/reset_password');
         }


    }catch (Exception $e) {
        log_message('error', $e->getMessage());
        show_error('An error occurred while processing your request.', 500);
    }
    }*/
    public function get_cycle(){
    	$res=$this->GM->get_cycle();
    	echo $res;
    }
    public function update_cycle(){
      $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
        $cycle = $this->input->post('cycle');
        $this->session->set_userdata('cycle',$cycle);
        $data=array('result'=>true);
        echo json_encode($data);
      }
    }
    public function get_course_details($url = NULL)
    {
        $this->form_validation->set_rules('staffid', 'Staff ID', 'trim|xss_clean');
        $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid = $this->input->post('staffid');
            if ($staffid == null) {
                $staffid = $this->session->userdata('username');
            }
            $cycle = $this->input->post('cycle');
            if($this->input->post('assno')){
              $assno =$this->input->post('assno');
              $this->session->set_userdata('assignment',$assno);
            }
            if($this->input->post('catno')){
              $catno =$this->input->post('catno');
              $this->session->set_userdata('cat',$catno);
            }
            if($url==NULL){
                $res = $this->SM->get_course_details($staffid, $cycle);
            }else{
                $res = $this->SM->get_course_details($staffid, $cycle,$url);
            }
            echo json_encode($res);
        }
    }
    public function cat_entry_form($url = 0)
    {
      if ($url === 0) {

      } else {
          $markid = $this->AU->decode($url);
          if (!$this->SM->is_auth_markid($markid)) {
              echo $this->load->view('404', '', true);
              die();
          }
          //$last = $this->uri->total_segments();
          $program = $this->uri->segment(4);
          $cat=$this->uri->segment(5);
            $this->session->set_userdata('program',$program);
          if($this->uri->segment(5) ==TRUE){
              if (!is_numeric($this->uri->segment(5))) {
                $section =$this->uri->segment(5);
                $cat=$this->uri->segment(6);
                $this->session->set_userdata('section',$section);
              }else{
                $section =null;
                $cat=$this->uri->segment(5);
                $this->session->set_userdata('section',$section);
              }
          }
            $this->session->set_userdata('cat',$cat);
          //echo 'cat '.$cat;
          $staffid  =$this->session->userdata('username');
          //echo $program.' '.$section.' '. $markid.' '.$cat;

          $data['sdetail'] = $this->SM->markid_details($program,$section, $markid,$cat);
         //var_dump($data['sdetail']);
          // exit();
          $data['markid'] = $this->AU->encode($markid);
          $data['mid'] =$markid;
          $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
          $this->session->set_userdata('subject_code',$data['sdetail']['subcode']);
          $this->session->set_userdata('batch',$data['sdetail']['batch']);
          $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
          $sem=$data['sdetail']['sem'];
          $subtype=$data['sdetail']['subtype'];
          $subject_code=$data['sdetail']['subcode'];
          $openbook=$data['sdetail']['open_book'];//1- for open book exam (1st cat quesition wise 2 cat only out of 100,2 - public administration subjects where both theory subjects marks should be 100)
          $cycle=$data['sdetail']['cycle'];
          $attres=$this->SM->is_attendance_exist($data['sdetail']['regulation'], $staffid, $markid, $data['sdetail']['subcode'], $cat, $cycle);
          $mark=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $cycle,$cat,$markid,$program,$section,$subtype);

          //var_dump($attres);
          //var_dump($mark);
           //exit();
           $this->session->set_userdata('regulation',$data['sdetail']['regulation']);
            // if ($data['sdetail']['regulation'] == 2018) {
            //   $this->session->set_userdata('regulation',2018);
            // }else if ($data['sdetail']['regulation'] == 2021) {
            //   $this->session->set_userdata('regulation',2021);
            // }else if ($data['sdetail']['regulation'] == 2022) {
            //   $this->session->set_userdata('regulation',2022);
            // }else if ($data['sdetail']['regulation'] == 2023) {
            //   $this->session->set_userdata('regulation',2023);
            // }else if ($data['sdetail']['regulation'] == 2024) {
            //   $this->session->set_userdata('regulation',2024);
            // }else if ($data['sdetail']['regulation'] == 2025) {
            //   $this->session->set_userdata('regulation',2025);
            // }
          // echo $this->session->userdata('username').' '.$cat;
          // echo $markid;
            //   var_dump($data);
            $cycle=$this->session->userdata('cycle');
          if ($data['sdetail']['cat']==1) {
              if ($data['sdetail']['regulation'] == 2018) {
                  if ($data['sdetail']['ass']==1 || $data['sdetail']['ass']==2 || $data['sdetail']['ass']==3) {
                              if (strtolower($data['subjects']['subtype'])=='theory' || strtolower($data['subjects']['subtype'])=='ncc') {
                                  if ($data['sdetail']['subcode']=='UGE1177') {
                                      if($attres['result']==true && $mark ==1){
                                        $this->load->view('staff/cat_entry_form_eg_R2021', $data);
                                      }else{
                                        $this->upload_cat_marks_view();
                                      }
                                  } else {
                                    if($data['sdetail']['ass']==2 || $data['sdetail']['ass']==3){
                                      $kmark=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),1,$markid,$program,$section,$subtype);
                                      if($kmark==0){
                                           $url=$this->uri->uri_string();
                                           $url=substr_replace($url,'1',-1);
                                           redirect($url);
                                      }else{
                                        if(substr($data['sdetail']['subcode'],3,-3)==2){
                                              $this->load->view('staff/cat_entry_form_R2021', $data);
                                        }else{
                                          if($attres['result']==true && $mark ==1){
                                            $this->load->view('staff/cat_entry_form_R2018', $data);
                                          }else{
                                              $this->upload_cat_marks_view();
                                          }
                                        }
                                      }
                                    }else{
                                      if(substr($data['sdetail']['subcode'],3,-3)==2){
                                            $this->load->view('staff/cat_entry_form_R2021', $data);
                                      }else{
                                        if($attres['result']==true && $mark ==1){
                                          $this->load->view('staff/cat_entry_form_R2018', $data);
                                        }else{
                                            $this->upload_cat_marks_view();
                                        }
                                      }
                                    }



                                  }//additional courses included
                              }elseif (strtolower($data['subjects']['subtype'])=='tcpc' || strtolower($data['subjects']['subtype'])=='lit1' ||  strtolower($data['subjects']['subtype'])=='lit2' || strtolower($data['subjects']['subtype'])=='lit3' ||
                              strtolower($data['subjects']['subtype'])=='lit4' || strtolower($data['subjects']['subtype'])=='lit5' || strtolower($data['subjects']['subtype'])=='lit6' || strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10') {
                                  if($attres['result']==true && $mark ==1){
                                    $this->load->view('staff/cat_entry_form_single_mark', $data);
                                  }else{
                                    $this->upload_cat_marks_view();
                                  }
                            }
                  }else{
                       if (strtolower($data['subjects']['subtype'])=='tcpc' || strtolower($data['subjects']['subtype'])=='lit1' ||  strtolower($data['subjects']['subtype'])=='lit2' || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' || strtolower($data['subjects']['subtype'])=='lit5' || strtolower($data['subjects']['subtype'])=='lit6' || strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10') {
                            if($attres['result']==true && $mark ==1){
                              $this->load->view('staff/cat_entry_form_single_mark', $data);
                            }else{
                              $this->upload_cat_marks_view();
                            }
                          }else{
                            echo $this->load->view('notapplicable', '', true);
                            die();
                          }
                 }

                }else if ($data['sdetail']['regulation'] >= 2021) {
               // echo 'dgfdg';
              //  exit();
                  if ($data['sdetail']['ass']==1 || $data['sdetail']['ass']==2 || $data['sdetail']['ass']==4) {
                  if (strtolower($data['subjects']['subtype'])=='theory' || strtolower($data['subjects']['subtype'])=='ncc') {
                      if ($data['sdetail']['subcode']=='UGE2177' || $data['sdetail']['subcode']=='UGE3176') {
                        if($data['sdetail']['ass']==2){
                              $kmark=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),1,$markid,$program,$section,$subtype);
                              if($kmark==0){
                                $url=$this->uri->uri_string();
                                $url=substr_replace($url,'1',-1);
                                redirect($url);
                              }else{
                                if($attres['result']==true && $mark ==1){
                                    $this->load->view('staff/cat_entry_form_eg_R2021', $data);
                                }else{
                                  $this->upload_cat_marks_view();
                                }
                              }
                        }else{

                          if($attres['result']==true && $mark ==1){
                              $this->load->view('staff/cat_entry_form_eg_R2021', $data);
                          }else{
                            $this->upload_cat_marks_view();
                          }
                        }

                      } else {

                           $this->session->set_userdata('public_administration_course', FALSE);
                           $this->session->set_userdata('open_book_course', FALSE);
                            if($openbook==2){ //public administration subjects where both theory subjects marks should be 100
                            $this->session->set_userdata('public_administration_course', TRUE);
                                if($data['sdetail']['ass']==2){

                                      $kmark=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),1,$markid,$program,$section,$subtype);
                                      if($kmark==0){
                                          $url=$this->uri->uri_string();
                                          $url=substr_replace($url,'1',-1);
                                          redirect($url);
                                      }else{
                                        if($attres['result']==true && $mark ==1){
                                            $this->load->view('staff/cat_entry_form_open_book', $data);

                                        }else{
                                          $this->upload_cat_marks_view_for_open_book();
                                        }
                                      }
                                    }else{
                                      if($attres['result']==true && $mark ==1){
                                           $this->load->view('staff/cat_entry_form_open_book', $data);

                                        }else{
                                          $this->upload_cat_marks_view_for_open_book();
                                        }
                                    }
                         }else if($openbook==1){ //open book exam (cat I question wise  cat II only out of 100)

                              if($data['sdetail']['ass']==2){
                                $this->session->set_userdata('open_book_course', TRUE);

                          $kmark=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),1,$markid,$program,$section,$subtype);
                          if($kmark==0){
                               $url=$this->uri->uri_string();
                               $url=substr_replace($url,'1',-1);
                               redirect($url);
                          }else{
                            if($attres['result']==true && $mark ==1){
                                $this->load->view('staff/cat_entry_form_open_book', $data);

                            }else{
                              $this->upload_cat_marks_view_for_open_book();
                            }
                          }
                        }else{
                          if($attres['result']==true && $mark ==1){

                              if($data['sdetail']['regulation'] >= 2021 && $data['sdetail']['regulation'] <= 2023){
                                    $this->load->view('staff/cat_entry_form_R2021', $data);
                                } else if($data['sdetail']['regulation'] ==2024){
                                     if($cycle >= '2025-11-01'){
                                       $this->load->view('staff/cat_entry_form_R2025', $data);
                                     }else{
                                      $this->load->view('staff/cat_entry_form_R2021', $data);
                                     }
                                }else if($data['sdetail']['regulation'] == 2025){
                                   $this->load->view('staff/cat_entry_form_R2025', $data);
                                }
                          }else{
                            $this->upload_cat_marks_view();
                          }
                        }
                         }else{ //remaining all theory courses
                                if($data['sdetail']['ass']==2){
                          $kmark=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),1,$markid,$program,$section,$subtype);
                          if($kmark==0){
                               $url=$this->uri->uri_string();
                               $url=substr_replace($url,'1',-1);
                               redirect($url);
                          }else{
                            if($attres['result']==true && $mark ==1){
                                if($data['sdetail']['regulation'] >= 2021 && $data['sdetail']['regulation'] <= 2023){
                                    $this->load->view('staff/cat_entry_form_R2021', $data);
                                } else if($data['sdetail']['regulation'] ==2024){
                                     if($cycle >= '2025-11-01'){
                                       $this->load->view('staff/cat_entry_form_R2025', $data);
                                     }else{
                                      $this->load->view('staff/cat_entry_form_R2021', $data);
                                     }
                                }else if($data['sdetail']['regulation'] == 2025){
                                   $this->load->view('staff/cat_entry_form_R2025', $data);
                                }

                            }else{
                              $this->upload_cat_marks_view();
                            }
                          }
                        }else{
                          if($attres['result']==true && $mark ==1){

                              if($data['sdetail']['regulation'] >= 2021 && $data['sdetail']['regulation'] <= 2023){
                                    $this->load->view('staff/cat_entry_form_R2021', $data);
                                } else if($data['sdetail']['regulation'] ==2024){
                                     if($cycle >= '2025-11-01'){
                                       $this->load->view('staff/cat_entry_form_R2025', $data);
                                     }else{
                                      $this->load->view('staff/cat_entry_form_R2021', $data);
                                     }
                                }else if($data['sdetail']['regulation'] == 2025){
                                   $this->load->view('staff/cat_entry_form_R2025', $data);
                                }
                          }else{
                            $this->upload_cat_marks_view();
                          }
                        }
                         }


                        //end of additional courses

                      }
                  } elseif (strtolower($data['subjects']['subtype'])=='tcpc' || strtolower($data['subjects']['subtype'])=='lit1' ||  strtolower($data['subjects']['subtype'])=='lit2' || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' || strtolower($data['subjects']['subtype'])=='lit5' || strtolower($data['subjects']['subtype'])=='lit6' || strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10') {
                       if(strtolower($data['subjects']['subcat'])=='tcpl50'){
                         if($data['sdetail']['ass']==2){
                           if($attres['result']==true && $mark ==1){
                             $this->load->view('staff/cat_entry_form_single_mark', $data);
                           }else{
                             $this->upload_cat_marks_view();
                           }
                         }else{
                           echo $this->load->view('notapplicable', '', true);
                           die();
                         }
                       }else{
                         if($data['sdetail']['ass']==1){
                           if($attres['result']==true && $mark ==1){
                             $this->load->view('staff/cat_entry_form_single_mark', $data);
                           }else{
                             $this->upload_cat_marks_view();
                           }
                         }else{
                           echo $this->load->view('notapplicable', '', true);
                           die();
                         }
                       }
                  }
                }else{
                     if (strtolower($data['subjects']['subtype'])=='tcpc' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2' || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' || strtolower($data['subjects']['subtype'])=='lit5' || strtolower($data['subjects']['subtype'])=='lit6' || strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10') {
                  if($attres['result']==true && $mark ==1){
                    $this->load->view('staff/cat_entry_form_single_mark', $data);
                  }else{
                    $this->upload_cat_marks_view();
                  }
                }else{
                  echo $this->load->view('notapplicable', '', true);
                  die();
                }
              }
              }
          } else {
              echo $this->load->view('disabled', '', true);
              die();
          }
      }
    }
    public function assignment_entry_form($url = 0)
    {
      $data['active'] = 'staff';
      $data['active2'] = 'mark';
      if ($url === 0) {
      } else {
          $markid = $this->AU->decode($url);
          if (! $this->SM->is_auth_markid($markid)) {
              echo $this->load->view('404', '', true);
              die();
          }
        //  $last = $this->uri->total_segments();
          $program = $this->uri->segment(4);
          $assignment=$this->uri->segment(5);
          if($this->uri->segment(5) ==TRUE){
              if (!is_numeric($this->uri->segment(5))) {
                $section =$this->uri->segment(5);
                $assignment=$this->uri->segment(6);
              }else{
                $section =null;
                $assignment=$this->uri->segment(5);
              }
          }
        //  echo    $assignment.'ko';
          $staffid  =$this->session->userdata('username');
          $data['sdetail'] = $this->SM->markid_details($program,$section, $markid, $assignment);
          $data['markid'] = $this->AU->encode($markid);
          $data['mid'] =$markid;
          $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
          $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
        // echo $this->session->userdata('username');
          // echo $markid;
        // var_dump($data['sdetail']);
          if ($data['sdetail']['assno']==1) {
             if (strtolower($data['subjects']['subtype'])=='theory' || strtolower($data['subjects']['subtype'])=='ncc') {
                 $this->load->view('staff/assignment_entry_form', $data);
             }else if(strtolower($data['subjects']['subtype'])=='tcpc' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2' || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' || strtolower($data['subjects']['subtype'])=='lit5' || strtolower($data['subjects']['subtype'])=='lit6' || strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10'){
                if ($data['sdetail']['assignment']==1) {
                   $this->load->view('staff/assignment_entry_form', $data);
                }else{
                  echo $this->load->view('disabled', '', true);
                  die();
                }
             }else{
               echo $this->load->view('notapplicable', '', true);
               die();
             }
          } else {
              echo $this->load->view('disabled', '', true);
              die();
          }
      }
    }
  public function project_lab_entry_form($url = 0)
{
    $data['active'] = 'staff';
    $data['active2'] = 'mark';
    if ($url === 0) {
    } else {
        $markid = $this->AU->decode($url);
        if (! $this->SM->is_auth_markid($markid)) {
            echo $this->load->view('404', '', true);
            die();
        }
        //$last = $this->uri->total_segments();
        $program = $this->uri->segment(4);
        if($this->uri->segment(5) ==TRUE){
          $section =$this->uri->segment(5);
        }else{
          $section =null;
        }
        $staffid  =$this->session->userdata('username');
        $data['sdetail'] = $this->SM->markid_details($program,$section, $markid);
        $data['markid'] = $this->AU->encode($markid);
        $data['mid'] =$markid;
        $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
        $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
        $attres=$this->SM->is_attendance_exist($data['sdetail']['regulation'], $staffid, $markid, $data['sdetail']['subcode'], $data['sdetail']['lab'], $this->session->userdata('cycle'));
        $mark=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),$data['sdetail']['lab'],$markid,$program,$section);
        // echo $this->session->userdata('username');
        // echo $markid;
        if ($data['sdetail']['lab']==1) {
          //  if ($data['sdetail']['regulation'] == 2018) {
              // if(strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project'){
                  //  if($attres['result']==true && $mark ==1){
                      $this->load->view('staff/project_lab_marks_entry_form', $data);
                    //}else{
                      //$this->upload_project_lab_view();
                  //  }
              //  }
          //  }
        } else {
            echo $this->load->view('disabled', '', true);
            die();
        }
    }
}


public function sat_entry_form_old($url = 0)
{
$data['active'] = 'staff';
$data['active2'] = 'mark';
if ($url === 0) {
} else {
    $markid = $this->AU->decode($url);
    if (! $this->SM->is_auth_markid($markid)) {
        echo $this->load->view('404', '', true);
        die();
    }
    //$last = $this->uri->total_segments();
    $program = $this->uri->segment(4);
    if($this->uri->segment(5) ==TRUE){
      $section =$this->uri->segment(5);
    }else{
      $section =null;
    }
    $staffid  =$this->session->userdata('username');
    $data['sdetail'] = $this->SM->markid_details($program,$section, $markid);
    $data['markid'] = $this->AU->encode($markid);
    $data['mid'] =$markid;
    $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
    $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
  // echo $this->session->userdata('username');
    // echo $markid;
  //  var_dump($data['sdetail']);
    if ($data['sdetail']['sat']==1) {
       $this->load->view('staff/sat_entry_form', $data);
    } else {
      echo $this->load->view('disabled', '', true);
        die();
    }
}
}
public function sat_entry_form($url = 0)
{
$data['active'] = 'staff';
$data['active2'] = 'mark';
if ($url === 0) {
} else {
    $markid = $this->AU->decode($url);
    if (! $this->SM->is_auth_markid($markid)) {
        echo $this->load->view('404', '', true);
        die();
    }
    //$last = $this->uri->total_segments();
    $program = $this->uri->segment(4);
    if($this->uri->segment(5) ==TRUE){
      $section =$this->uri->segment(5);
    }else{
      $section =null;
    }
    $staffid  =$this->session->userdata('username');
    $this->session->set_userdata('cat',4);
    $data['sdetail'] = $this->SM->markid_details($program,$section, $markid,4);
//  var_dump($data['sdetail']);
    $data['markid'] = $this->AU->encode($markid);
    $data['mid'] =$markid;
    $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
    $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
    $sem=$data['sdetail']['sem'];
    $subject_code=$data['sdetail']['subcode'];
    $openbook=$data['sdetail']['open_book'];//1- for open book exam (1st cat quesition wise 2 cat only out of 100,2 - public administration subjects where both theory subjects marks should be 100)
    $cycle=$data['sdetail']['cycle'];
    $subtype=$data['sdetail']['subtype'];
    $attres1=$this->SM->is_attendance_exist($data['sdetail']['regulation'], $staffid, $markid, $data['sdetail']['subcode'], $data['sdetail']['ass'], $this->session->userdata('cycle'));
    $attres2=$this->SM->is_attendance_exist_sat($data['sdetail']['regulation'], $staffid, $markid, $data['sdetail']['subcode'], $data['sdetail']['sat'], $this->session->userdata('cycle'));
    $mark1=$this->SM->mark_exist($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),$data['sdetail']['ass'],$markid,$program,$section,$subtype);
    $mark2=$this->SM->mark_exist_sat($staffid,$data['sdetail']['regulation'], $this->session->userdata('cycle'),$data['sdetail']['sat'],$markid,$program,$section,$subtype);
//
  // echo $this->session->userdata('username');
    // echo $markid;
  if (strtolower($data['subjects']['subtype'])=='tcpc' || strtolower($data['subjects']['subtype'])=='lit1' ||  strtolower($data['subjects']['subtype'])=='lit2' || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' || strtolower($data['subjects']['subtype'])=='lit5' || strtolower($data['subjects']['subtype'])=='lit6' || strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10') {
    if ($data['sdetail']['sat']==1) {
      if($attres2['result']==true && $mark2 ==1){
         $this->load->view('staff/sat_entry_form', $data);
      }else{
        $this->upload_sat_marks_view();
      }
    } else {
      echo $this->load->view('disabled', '', true);
        die();
    }
  }else{
      if ($data['sdetail']['regulation'] == 2018) {
        if ($data['sdetail']['sat']==1) {
          if($attres2['result']==true && $mark2 ==1){
             $this->load->view('staff/sat_entry_form', $data);
          }else{
            $this->upload_sat_marks_view();
          }
        } else {
          echo $this->load->view('disabled', '', true);
            die();
        }
      }else if ($data['sdetail']['regulation'] >= 2021) {
        //  var_dump($data['sdetail']);
           if ($data['sdetail']['cat']==1) {
               if ($data['sdetail']['subcode']=='UGE2177' || $data['sdetail']['subcode']=='UGE3176') {
                 if($attres1['result']==true && $mark1 ==1){
                     $this->load->view('staff/cat_entry_form_eg_R2021', $data);
                 }else{
                   $this->upload_cat_marks_view();
                 }
               } else {
                 if($attres1['result']==true && $mark1 ==1){

                            if($data['sdetail']['regulation'] >= 2021 && $data['sdetail']['regulation'] <= 2023){
                                    $this->load->view('staff/cat_entry_form_R2021', $data);
                                } else if($data['sdetail']['regulation'] ==2024){
                                     if($cycle >= '2025-11-01'){
                                       $this->load->view('staff/cat_entry_form_R2025', $data);
                                     }else{
                                      $this->load->view('staff/cat_entry_form_R2021', $data);
                                     }
                                }else if($data['sdetail']['regulation'] == 2025){
                                   $this->load->view('staff/cat_entry_form_R2025', $data);
                                }
                     //$this->load->view('staff/cat_entry_form_R2021', $data);
                 }else{
                   $this->upload_cat_marks_view();
                 }
               }

        } else {
        echo $this->load->view('disabled', '', true);
          die();
      }
    }
  }
}
}
public function esem_lab_entry_form($url = 0)
{
if ($url === 0) {
} else {
    $markid = $this->AU->decode($url);
    if (! $this->SM->is_auth_markid($markid)) {
        echo $this->load->view('404', '', true);
        die();
    }
    //$last = $this->uri->total_segments();
    $program = $this->uri->segment(4);
    if($this->uri->segment(5) ==TRUE){
      $section =$this->uri->segment(5);
    }else{
      $section =null;
    }
    $staffid  =$this->session->userdata('username');
    $data['sdetail'] = $this->SM->markid_details($program,$section, $markid);
    $data['markid'] = $this->AU->encode($markid);
    $data['mid'] =$markid;
    $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
    $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
  // echo $this->session->userdata('username');
    // echo $markid;
    //var_dump($data['sdetail']);
    $sub=array('PAE2316','PBA2115','PBA2215','PCN2316','PCP1215','PCP2216','PES2216','PEY2316','PEY2316','PIF2216','PMF2316','PPE2216','PVL2316');
    if ($data['sdetail']['esemlab']==1) {
      if(strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project'){
        if(in_array($data['sdetail']['subcode'],$sub)){
            $this->load->view('staff/esem_lab_entry_form', $data);
        }else{
          $claim=$this->GM->check_claim_entry($data['sdetail']['staffid'],$data['sdetail']['batch'],$data['sdetail']['regulation'],$data['sdetail']['subcode'],$program,$section,$data['sdetail']['sem'],$data['sdetail']['cycle']);

          if($claim){
            $this->load->view('staff/esem_lab_entry_form', $data);
          }else{
            echo $this->load->view('notcompleted','',true);
            die();
          }
        }


      }else{
         //$this->load->view('staff/esem_lab_entry_form', $data);
       echo $this->load->view('notapplicable', '', true);
       die();
      }
    } else {
        echo $this->load->view('disabled', '', true);
        die();
    }
}
}

public function endsem_arrear_lab_entry_form($url = 0)
{
  $data['active'] = 'staff';
  $data['active2'] = 'mark';
  if ($url === 0) {
  } else {
      $markid = $this->AU->decode($url);
      if (! $this->SM->is_auth_markid($markid)) {
          echo $this->load->view('404', '', true);
          die();
      }
      //$last = $this->uri->total_segments();
      $program = $this->uri->segment(4);
      if($this->uri->segment(5) ==TRUE){
        $section =$this->uri->segment(5);
      }else{
        $section =null;
      }
      $staffid  =$this->session->userdata('username');
      $data['sdetail'] = $this->SM->markid_details($program,$section, $markid);
      $data['markid'] = $this->AU->encode($markid);
      $data['mid'] =$markid;
      $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
      $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
      // echo $this->session->userdata('username');
      // echo $markid;
      if ($data['sdetail']['arrlab']==1) {
          $claim=$this->GM->check_claim_entry($data['sdetail']['staffid'],$data['sdetail']['batch'],$data['sdetail']['regulation'],$data['sdetail']['subcode'],$program,$section,$data['sdetail']['sem'],$data['sdetail']['cycle']);

          if($claim){
            $this->load->view('staff/esem_arrear_lab_entry_form', $data);
          }else{
            echo $this->load->view('notcompleted','',true);
            die();
          }
      } else {
          echo $this->load->view('disabled', '', true);
          die();
      }
  }
}
public function endsem_tcpc_lab_entry_form($url = 0)
{
if ($url === 0) {
} else {
    $markid = $this->AU->decode($url);
    if (! $this->SM->is_auth_markid($markid)) {
        echo $this->load->view('404', '', true);
        die();
    }
    //$last = $this->uri->total_segments();
    $program = $this->uri->segment(4);
    if($this->uri->segment(5) ==TRUE){
      $section =$this->uri->segment(5);
    }else{
      $section =null;
    }
    $staffid  =$this->session->userdata('username');
    $data['sdetail'] = $this->SM->markid_details($program,$section, $markid);
    $data['markid'] = $this->AU->encode($markid);
    $data['mid'] =$markid;
    $data['subjects'] = $this->GM->get_subject_info($data['sdetail']['subcode']);
    $data['staff'] = $this->GM->get_staff_info($this->session->userdata('username'));
  // echo $this->session->userdata('username');
    // echo $markid;
  // var_dump($data['subjects']);
    if ($data['sdetail']['esemlab']==1) {
      if(strtolower($data['subjects']['subtype'])=='tcpc' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2' || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' || strtolower($data['subjects']['subtype'])=='lit5' || strtolower($data['subjects']['subtype'])=='lit6' || strtolower($data['subjects']['subtype'])=='lit7' || strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10'){
           if($data['subjects']['subcat']=='tcpt15' || $data['subjects']['subcat']=='tcpt25' || $data['subjects']['subcat']=='tcpt35' || $data['subjects']['subcat']=='tcpl50'){
                $claim=$this->GM->check_claim_entry($data['sdetail']['staffid'],$data['sdetail']['batch'],$data['sdetail']['regulation'],$data['sdetail']['subcode'],$program,$section,$data['sdetail']['sem'],$data['sdetail']['cycle']);
                if($claim){
                  $this->load->view('staff/endsem_tcpc_lab_entry_form.php', $data);

                }else{
                  echo $this->load->view('notcompleted','',true);
                  die();
                }
           }else{
             echo $this->load->view('notapplicable', '', true);
             die();
           }
      }else{
         //$this->load->view('staff/esem_lab_entry_form', $data);
       echo $this->load->view('notapplicable', '', true);
       die();
      }
    } else {
        echo $this->load->view('disabled', '', true);
        die();
    }
}
}
public function get_studentlist_assignment(){
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('assignment', 'Assignment', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $ass=$this->input->post('assignment');
          $subcode=$this->input->post('subcode');
          $report=$this->input->post('report');
          if ($report ==0) {
              $report=null;
          }
          $regulation=$this->input->post('regulation');
          $result=$this->SM->get_studentlist_assignment($program,$section,$subcode, $markid, $staffid, $ass, $report);
          echo json_encode($result);
      }
}
public function get_studentlist_sat(){
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('sat', 'SAT', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $sat=$this->input->post('sat');
          $subcode=$this->input->post('subcode');
          $report=$this->input->post('report');
          if ($report ==0) {
              $report=null;
          }
          $regulation=$this->input->post('regulation');
          $result=$this->SM->get_studentlist_sat($program,$section,$subcode, $markid, $staffid, $sat, $report);
          echo json_encode($result);
      }
}
public function get_studentlist_esem_lab(){
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $subcode=$this->input->post('subcode');
          $report=$this->input->post('report');
          if ($report ==0) {
              $report=null;
          }
          $this->session->set_userdata('markid',$markid);
          $this->session->set_userdata('program',$program);
          $this->session->set_userdata('section',$section);
          $regulation=$this->input->post('regulation');
          $result=$this->SM->get_studentlist_esem_lab($program,$section,$subcode, $markid, $staffid,$report);
          echo json_encode($result);
      }
}
public function get_studentlist_esem_arrear_lab_tcpc_project(){
  $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
  $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
  $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
  $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
  $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
  if ($this->form_validation->run() == false) {
      echo validation_errors();
  } else {
      $program = $this->input->post('program');
      $section= $this->input->post('section');
      $staffid=$this->session->userdata('username');
      $markid = $this->AU->decode($this->input->post('id'));
      $subcode=$this->input->post('subcode');
      $report=$this->input->post('report');
      if ($report ==0) {
          $report=null;
      }
      $this->session->set_userdata('markid',$markid);
      $this->session->set_userdata('program',$program);
      $this->session->set_userdata('section',$section);
      $regulation=$this->input->post('regulation');
      $result=$this->SM->get_studentlist_esem_arrear_lab_tcpc_project($program,$section,$subcode, $markid, $staffid,$report);
      echo json_encode($result);
  }
}
public function get_studentlist_esem_lab_arrear(){
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $subcode=$this->input->post('subcode');
          $report=$this->input->post('report');
          if ($report ==0) {
              $report=null;
          }
          $this->session->set_userdata('markid',$markid);
          $this->session->set_userdata('program',$program);
          $this->session->set_userdata('section',$section);
          $regulation=$this->input->post('regulation');
          $result=$this->SM->get_studentlist_esem_lab_arrear($program,$section,$subcode, $markid, $staffid,$report);
          echo json_encode($result);
      }
}
public function get_studentlist_endsem_tcpc_lab(){
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $subcode=$this->input->post('subcode');
          $report=$this->input->post('report');
          if ($report ==0) {
              $report=null;
          }
          $this->session->set_userdata('markid',$markid);
          $this->session->set_userdata('program',$program);
          $this->session->set_userdata('section',$section);
          $regulation=$this->input->post('regulation');
          $result=$this->SM->get_studentlist_endsem_tcpc_lab($program,$section,$subcode, $markid, $staffid,$report);
          echo json_encode($result);
      }
}
public function get_studentlist_project_lab(){
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $subcode=$this->input->post('subcode');
          $report=$this->input->post('report');
          if ($report ==0) {
              $report=null;
          }
          $this->session->set_userdata('markid',$markid);
          $this->session->set_userdata('program',$program);
          $this->session->set_userdata('section',$section);
          $regulation=$this->input->post('regulation');
          $result=$this->SM->get_studentlist_project_lab($program,$section,$subcode, $markid, $staffid,$report);
          echo json_encode($result);
      }
}
public function get_studentlist_esem_internal(){
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');
        $this->form_validation->set_rules('subtype', 'subtype', 'trim|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $subcode=$this->input->post('subcode');
          $subtype=$this->input->post('subtype');
          $this->session->set_userdata('markid',$markid);
          $this->session->set_userdata('program',$program);
          $this->session->set_userdata('section',$section);
          $regulation=$this->input->post('regulation');
          $result=$this->SM->get_studentlist_esem_internal($program,$section,$subcode, $markid, $staffid,$subtype);
          echo json_encode($result);
      }
}
  public function get_studentlist()
  {
      $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
      $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
      $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
      $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
      $this->form_validation->set_rules('report', 'report', 'trim|xss_clean');
      $this->form_validation->set_rules('program', 'program', 'trim|xss_clean');

     // var_dump($this->input->post());
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $program = $this->input->post('program');
          if(!is_numeric($program))  $program = $this->input->post('brcode');
          $section= $this->input->post('section');
          $staffid=$this->session->userdata('username');
          $markid = $this->AU->decode($this->input->post('id'));
          $cat=$this->input->post('cat');
          $subcode=$this->input->post('subcode');
           $semester=$this->input->post('semester');
          $report=$this->input->post('report');
          //$cycle=$this->input->post('cycle');
          $cycle=$this->session->userdata('cycle');
          if ($report ==0) {
              $report=null;
          }
          $data['subjects'] = $this->GM->get_subject_info($subcode);
          if($program==1111){
              $regulation=$data['subjects']['regulation'];
          }else{
              $regulation=$this->input->post('regulation');
          }

          if ($regulation == 2018) {
              if (strtolower($data['subjects']['subtype']) =='theory' ||strtolower($data['subjects']['subtype']) =='ncc') {
                  if ($subcode=='UGE1177') {
                      $result = $this->SM->get_studentlist_EG($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                  } else {
                            if(substr($subcode,3,-3)==2){
                                 $result = $this->SM->get_studentlist_R2021($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                            }else{
                                $result = $this->SM->get_studentlist_R2018($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                            }
                  }
              } elseif (strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2'
              || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' ||  strtolower($data['subjects']['subtype'])=='lit5'
              ||  strtolower($data['subjects']['subtype'])=='lit5'  ||  strtolower($data['subjects']['subtype'])=='lit6'  ||  strtolower($data['subjects']['subtype'])=='lit7' ||   strtolower($data['subjects']['subtype'])=='lit8' || strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10' || strtolower($data['subjects']['subtype'])=='tcpc') {
                  $result = $this->SM->get_studentlist_single_mark($program,$section, $subcode, $markid,  $staffid, $cat, $report);
              }
          } else if ($regulation >= 2021 &&  $regulation <=2023 ) {
              if (strtolower($data['subjects']['subtype']) =='theory'  ||strtolower($data['subjects']['subtype']) =='ncc') {
                  if ($subcode=='UGE2177' || $subcode=='UGE3176') {
                      $result = $this->SM->get_studentlist_EG($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                      //  var_dump($result);
                  } else {
                     $result = $this->SM->get_studentlist_R2021($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                    //echo  $markid.' '.$cat.' '.$regulation.' '.$report;
                  }
              } elseif (strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2'
              || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' ||  strtolower($data['subjects']['subtype'])=='lit5'
              ||  strtolower($data['subjects']['subtype'])=='lit5'  ||  strtolower($data['subjects']['subtype'])=='lit6'  ||  strtolower($data['subjects']['subtype'])=='lit7'  ||  strtolower($data['subjects']['subtype'])=='lit8'  ||  strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10' ||   strtolower($data['subjects']['subtype'])=='tcpc') {
                  $result = $this->SM->get_studentlist_single_mark($program,$section, $subcode, $markid,  $staffid, $cat, $report);
              }
          }else if ($regulation == 2024) {
              if (strtolower($data['subjects']['subtype']) =='theory'  ||strtolower($data['subjects']['subtype']) =='ncc') {
                  if ($subcode=='UGE2177' || $subcode=='UGE3176') {
                      $result = $this->SM->get_studentlist_EG($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                      //  var_dump($result);
                  } else {
                       //echo  'c-'.$cycle.' m-'.$markid.' '.$cat.' '.$regulation.' '.$report;
                     //  exit();
                     if($cycle >= '2025-11-01'){
                         if($this->session->userdata('open_book_course')==TRUE || $this->session->userdata('public_administration_course')==TRUE){

                            if($report==null){
                               $result = $this->SM->get_studentlist_single_mark($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                            }else{
                                $result = $this->SM->get_studentlist_R2025($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                            }


                        }else{
                           $result = $this->SM->get_studentlist_R2025($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                        }


                     }else{
                            // echo $cycle;
                         $result = $this->SM->get_studentlist_R20211($program,$section, $subcode, $markid,  $staffid, $cat, $report);//only for overall cat report
                     }

                    //echo  $markid.' '.$cat.' '.$regulation.' '.$report;
                  }
              } elseif (strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2'
              || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' ||  strtolower($data['subjects']['subtype'])=='lit5'
              ||  strtolower($data['subjects']['subtype'])=='lit5'  ||  strtolower($data['subjects']['subtype'])=='lit6'  ||  strtolower($data['subjects']['subtype'])=='lit7'  ||  strtolower($data['subjects']['subtype'])=='lit8'  ||  strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10' ||   strtolower($data['subjects']['subtype'])=='tcpc') {
                  $result = $this->SM->get_studentlist_single_mark($program,$section, $subcode, $markid,  $staffid, $cat, $report);
              }
          }else if ($regulation == 2025) {
              if (strtolower($data['subjects']['subtype']) =='theory'  ||strtolower($data['subjects']['subtype']) =='ncc') {
                  if ($subcode=='UGE2177' || $subcode=='UGE3176') {
                      $result = $this->SM->get_studentlist_EG($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                      //  var_dump($result);
                  } else {
                   if($this->session->userdata('open_book_course')==TRUE || $this->session->userdata('public_administration_course')==TRUE){
                            if($report==null){
                               $result = $this->SM->get_studentlist_single_mark($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                            }else{
                                $result = $this->SM->get_studentlist_R2025($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                            }

                        }else{
                           $result = $this->SM->get_studentlist_R2025($program,$section, $subcode, $markid,  $staffid, $cat, $report);
                        }
                    //echo  $markid.' '.$cat.' '.$regulation.' '.$report;
                  }
              } elseif (strtolower($data['subjects']['subtype'])=='lab'  || strtolower($data['subjects']['subtype'])=='project' || strtolower($data['subjects']['subtype'])=='lit1' || strtolower($data['subjects']['subtype'])=='lit2'
              || strtolower($data['subjects']['subtype'])=='lit3' || strtolower($data['subjects']['subtype'])=='lit4' ||  strtolower($data['subjects']['subtype'])=='lit5'
              ||  strtolower($data['subjects']['subtype'])=='lit5'  ||  strtolower($data['subjects']['subtype'])=='lit6'  ||  strtolower($data['subjects']['subtype'])=='lit7'  ||  strtolower($data['subjects']['subtype'])=='lit8'  ||  strtolower($data['subjects']['subtype'])=='lit9' || strtolower($data['subjects']['subtype'])=='lit10' ||   strtolower($data['subjects']['subtype'])=='tcpc') {
                  $result = $this->SM->get_studentlist_single_mark($program,$section, $subcode, $markid,  $staffid, $cat, $report);
              }
          }
          //echo  $markid.' '.$cat.' '.$regulation.' '.$report;
          // var_dump( $result);
          echo json_encode($result);
      }
  }

    public function save_internals_R2018()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('totatt', 'Total Attendance', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA1', 'KA1', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA2', 'KA2', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA3', 'KA3', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA4', 'KA4', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA5', 'KA5', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA6', 'KA6', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K7A', 'K7A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K7B', 'K7B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K8A', 'K8A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K8B', 'K8B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K9A', 'K9A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K9B', 'K9B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K10A', 'K10A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K10B', 'K10B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K11A', 'K11A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K11B', 'K11B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K12A', 'K12A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K12B', 'K12B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K13A', 'K13A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K13B', 'K13B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA1', 'CA1', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA2', 'CA2', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA3', 'CA3', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA4', 'CA4', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA5', 'CA5', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA6', 'CA6', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C7A', 'C7A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C7B', 'C7B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C8A', 'C8A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C8B', 'C8B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C9A', 'C9A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C9B', 'C9B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C10A', 'C10A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C10B', 'C10B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C11A', 'C11A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C11B', 'C11B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C12A', 'C12A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C12B', 'C12B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C13A', 'C13A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C13B', 'C13B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('PARTA12[]', 'PARTA12', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA22[]', 'PARTA22', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA32[]', 'PARTA32', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA42[]', 'PARTA42', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA52[]', 'PARTA52', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA62[]', 'PARTA62', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB7A2[]', 'PARTB7A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB7B2[]', 'PARTB7B2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB8A2[]', 'PARTB8A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB8B2[]', 'PARTB8B2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB9A2[]', 'PARTB9A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB9B2[]', 'PARTB9B2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC10A2[]', 'PARTC10A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC10B2[]', 'PARTC10B2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC11A2[]', 'PARTC11A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC11B2[]', 'PARTC11B', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC12A2[]', 'PARTC12A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC12B2[]', 'PARTC12B2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB13A2[]', 'PARTB13A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB13B2[]', 'PARTB13B2', 'trim|xss_clean');
        $this->form_validation->set_rules('gtotal2[]', 'gtotal2', 'trim|xss_clean');
        // $this->form_validation->set_rules('gtotalto152[]', 'gtotalto152', 'trim|xss_clean');
        // $this->form_validation->set_rules('gtotalto1002[]', 'gtotalto1002', 'trim|xss_clean');
        $this->form_validation->set_rules('att2[]', 'att2', 'trim|xss_clean');
        // $this->form_validation->set_rules('attp2[]', 'attp2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $cat = $this->input->post('cat');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $totatt =$this->input->post('totatt');
            $ka1    =$this->input->post('KA1');
            $ka2    =$this->input->post('KA2');
            $ka3    =$this->input->post('KA3');
            $ka4    =$this->input->post('KA4');
            $ka5    =$this->input->post('KA5');
            $ka6    =$this->input->post('KA6');
            $k7a    =$this->input->post('K7A');
            $k7b    =$this->input->post('K7B');
            $k8a    =$this->input->post('K8A');
            $k8b    =$this->input->post('K8B');
            $k9a    =$this->input->post('K9A');
            $k9b    =$this->input->post('K9B');
            $k10a    =$this->input->post('K10A');
            $k10b    =$this->input->post('K10B');
            $k11a    =$this->input->post('K11A');
            $k11b    =$this->input->post('K11B');
            $k12a    =$this->input->post('K12A');
            $k12b    =$this->input->post('K12B');
            $k13a    =$this->input->post('K13A');
            $k13b    =$this->input->post('K13B');
            $coa1    =$this->input->post('CA1');
            $coa2    =$this->input->post('CA2');
            $coa3    =$this->input->post('CA3');
            $coa4    =$this->input->post('CA4');
            $coa5    =$this->input->post('CA5');
            $coa6    =$this->input->post('CA6');
            $co7a    =$this->input->post('C7A');
            $co7b    =$this->input->post('C7B');
            $co8a    =$this->input->post('C8A');
            $co8b    =$this->input->post('C8B');
            $co9a    =$this->input->post('C9A');
            $co9b    =$this->input->post('C9B');
            $co10a    =$this->input->post('C10A');
            $co10b    =$this->input->post('C10B');
            $co11a    =$this->input->post('C11A');
            $co11b    =$this->input->post('C11B');
            $co12a    =$this->input->post('C12A');
            $co12b    =$this->input->post('C12B');
            $co13a    =$this->input->post('C13A');
            $co13b    =$this->input->post('C13B');
            $parta12 = $this->input->post('PARTA12');
            $parta22 = $this->input->post('PARTA22');
            $parta32 = $this->input->post('PARTA32');
            $parta42 = $this->input->post('PARTA42');
            $parta52 = $this->input->post('PARTA52');
            $parta62 = $this->input->post('PARTA62');
            $partb7a2 = $this->input->post('PARTB7A2');
            $partb7b2 = $this->input->post('PARTB7B2');
            $partb8a2 = $this->input->post('PARTB8A2');
            $partb8b2 = $this->input->post('PARTB8B2');
            $partb9a2 = $this->input->post('PARTB9A2');
            $partb9b2 = $this->input->post('PARTB9B2');
            $partc10a2 = $this->input->post('PARTC10A2');
            $partc10b2 = $this->input->post('PARTC10B2');
            $partc11a2 = $this->input->post('PARTC11A2');
            $partc11b2 = $this->input->post('PARTC11B2');
            $partc12a2 = $this->input->post('PARTC12A2');
            $partc12b2 = $this->input->post('PARTC12B2');
            $partc13a2 = $this->input->post('PARTC13A2');
            $partc13b2 = $this->input->post('PARTC13B2');
            $gtotal2 = $this->input->post('gtotal2');
            // $gtotalto152 = $this->input->post('gtotalto152');
            // $gtotalto1002 = $this->input->post('gtotalto1002');
            $att2 = $this->input->post('att2');
            // $attp2 = $this->input->post('attp2');
            //var_dump($this->input->post('PARTB7A'));
            //var_dump($this->input->post('PARTB7A2'));
            //	var_dump($this->input->post());
            $this->SM->save_attendance_R2018(
                $regulation,
                $markid,
                $staffid,
                $cat,
                $totatt,
                $ka1,
                $ka2,
                $ka3,
                $ka4,
                $ka5,
                $ka6,
                $k7a,
                $k7b,
                $k8a,
                $k8b,
                $k9a,
                $k9b,
                $k10a,
                $k10b,
                $k11a,
                $k11b,
                $k12a,
                $k12b,
                $k13a,
                $k13b,
                $coa1,
                $coa2,
                $coa3,
                $coa4,
                $coa5,
                $coa6,
                $co7a,
                $co7b,
                $co8a,
                $co8b,
                $co9a,
                $co9b,
                $co10a,
                $co10b,
                $co11a,
                $co11b,
                $co12a,
                $co12b,
                $co13a,
                $co13b
            );
            $res = $this->SM->save_internals_R2018(
                $regulation,
                $program,
                $subcode,
                $cat,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $parta12,
                $parta22,
                $parta32,
                $parta42,
                $parta52,
                $parta62,
                $partb7a2,
                $partb7b2,
                $partb8a2,
                $partb8b2,
                $partb9a2,
                $partb9b2,
                $partc10a2,
                $partc10b2,
                $partc11a2,
                $partc11b2,
                $partc12a2,
                $partc12b2,
                $partc13a2,
                $partc13b2,
                $gtotal2,
                $att2
            );
            echo json_encode($res);
        }
    }
    public function save_internals_R2021()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('totatt', 'Total Attendance', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA1', 'KA1', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA2', 'KA2', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA3', 'KA3', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA4', 'KA4', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KB5', 'KB5', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KB6', 'KB6', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KB7', 'KB7', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K8A', 'K8A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K8B', 'K8B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K9A', 'K9A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K9B', 'K9B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K10A', 'K10A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K10B', 'K10B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K11A', 'K11A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('K11B', 'K11B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA1', 'CA1', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA2', 'CA2', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA3', 'CA3', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA4', 'CA4', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CB5', 'CB5', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CB6', 'CB6', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CB7', 'CB7', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C8A', 'C8A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C8B', 'C8B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C9A', 'C9A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C9B', 'C9B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C10A', 'C10A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C10B', 'C10B', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C11A', 'C11A', 'trim|required|xss_clean');
        $this->form_validation->set_rules('C11B', 'C11B', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('PA1', 'PA1', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('PA2', 'PA2', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('PA3', 'PA3', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('PA4', 'PA4', 'trim|required|xss_clean');
        //
        // $this->form_validation->set_rules('PB5', 'PB5', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('PB6', 'PB6', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('PB7', 'PB7', 'trim|required|xss_clean');
        //
        // $this->form_validation->set_rules('P8A', 'P8A', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('P8B', 'P8B', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('P9A', 'P9A', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('P9B', 'P9B', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('P10A', 'P10A', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('P10B', 'P10B', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('P11A', 'P11A', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('P11B', 'P11B', 'trim|required|xss_clean');
        //$this->form_validation->set_rules('PARTA1[]', 'PARTA1', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA12[]', 'PARTA12', 'trim|xss_clean');
        //	$this->form_validation->set_rules('PARTA2[]', 'PARTA2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA22[]', 'PARTA22', 'trim|xss_clean');
        //$this->form_validation->set_rules('PARTA3[]', 'PARTA3', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA32[]', 'PARTA32', 'trim|xss_clean');
        //	$this->form_validation->set_rules('PARTA4[]', 'PARTA4', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA42[]', 'PARTA42', 'trim|xss_clean');
        //	$this->form_validation->set_rules('PARTB5[]', 'PARTB5', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB52[]', 'PARTB52', 'trim|xss_clean');
        //$this->form_validation->set_rules('PARTB6[]', 'PARTB6', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB62[]', 'PARTB62', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTB7[]', 'PARTB7', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB72[]', 'PARTB72', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTC8A[]', 'PARTB8A', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC8A2[]', 'PARTB8A2', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTC8B[]', 'PARTB8B', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC8B2[]', 'PARTB8B2', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTC9A[]', 'PARTB9A', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC9A2[]', 'PARTB9A2', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTC9B[]', 'PARTB9B', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC9B2[]', 'PARTB9B2', 'trim|xss_clean');
        //	$this->form_validation->set_rules('PARTC10A[]', 'PARTC10A', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC10A2[]', 'PARTC10A2', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTC10B[]', 'PARTC10B', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC10B2[]', 'PARTC10B2', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTC11A[]', 'PARTC11A', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC11A2[]', 'PARTC11A2', 'trim|xss_clean');
        // $this->form_validation->set_rules('PARTC11B[]', 'PARTC11B', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC11B2[]', 'PARTC11B', 'trim|xss_clean');
        //$this->form_validation->set_rules('gtotal[]', 'gtotal', 'trim|xss_clean');
        $this->form_validation->set_rules('gtotal2[]', 'gtotal2', 'trim|xss_clean');
        //	$this->form_validation->set_rules('gtotalto15[]', 'gtotalto15', 'trim|xss_clean');
      //  $this->form_validation->set_rules('gtotalto152[]', 'gtotalto152', 'trim|xss_clean');
        //	$this->form_validation->set_rules('gtotalto100[]', 'gtotalto100', 'trim|xss_clean');
      //  $this->form_validation->set_rules('gtotalto1002[]', 'gtotalto1002', 'trim|xss_clean');
        //	$this->form_validation->set_rules('att[]', 'att', 'trim|xss_clean');
        $this->form_validation->set_rules('att2[]', 'att2', 'trim|xss_clean');
        //	$this->form_validation->set_rules('attp]', 'attp', 'trim|xss_clean');
      //  $this->form_validation->set_rules('attp2[]', 'attp2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $cat = $this->input->post('cat');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $totatt =$this->input->post('totatt');
            $ka1    =$this->input->post('KA1');
            $ka2    =$this->input->post('KA2');
            $ka3    =$this->input->post('KA3');
            $ka4    =$this->input->post('KA4');
            $kb5    =$this->input->post('KB5');
            $kb6    =$this->input->post('KB6');
            $kb7    =$this->input->post('KB7');
            $k8a    =$this->input->post('K8A');
            $k8b    =$this->input->post('K8B');
            $k9a    =$this->input->post('K9A');
            $k9b    =$this->input->post('K9B');
            $k10a    =$this->input->post('K10A');
            $k10b    =$this->input->post('K10B');
            $k11a    =$this->input->post('K11A');
            $k11b    =$this->input->post('K11B');
            $coa1    =$this->input->post('CA1');
            $coa2    =$this->input->post('CA2');
            $coa3    =$this->input->post('CA3');
            $coa4    =$this->input->post('CA4');
            $cob5    =$this->input->post('CB5');
            $cob6    =$this->input->post('CB6');
            $cob7    =$this->input->post('CB7');
            $co8a    =$this->input->post('C8A');
            $co8b    =$this->input->post('C8B');
            $co9a    =$this->input->post('C9A');
            $co9b    =$this->input->post('C9B');
            $co10a    =$this->input->post('C10A');
            $co10b    =$this->input->post('C10B');
            $co11a    =$this->input->post('C11A');
            $co11b    =$this->input->post('C11B');
            $pia1    =$this->input->post('PA1');
            $pia2    =$this->input->post('PA2');
            $pia3    =$this->input->post('PA3');
            $pia4    =$this->input->post('PA4');
            $pib5    =$this->input->post('PB5');
            $pib6    =$this->input->post('PB6');
            $pib7    =$this->input->post('PB7');
            $pi8a    =$this->input->post('P8A');
            $pi8b    =$this->input->post('P8B');
            $pi9a    =$this->input->post('P9A');
            $pi9b    =$this->input->post('P9B');
            $pi10a    =$this->input->post('P10A');
            $pi10b    =$this->input->post('P10B');
            $pi11a    =$this->input->post('P11A');
            $pi11b    =$this->input->post('P11B');
            //	$parta1 = $this->input->post('PARTA1');
            $parta12 = $this->input->post('PARTA12');
            //	$parta2 = $this->input->post('PARTA2');
            $parta22 = $this->input->post('PARTA22');
            //	$parta3 = $this->input->post('PARTA3');
            $parta32 = $this->input->post('PARTA32');
            //	$parta4 = $this->input->post('PARTA4');
            $parta42 = $this->input->post('PARTA42');
            //	$partb5 = $this->input->post('PARTB5');
            $partb52 = $this->input->post('PARTB52');
            //	$partb6 = $this->input->post('PARTB6');
            $partb62 = $this->input->post('PARTB62');
            //	$partb7 = $this->input->post('PARTB7');
            $partb72 = $this->input->post('PARTB72');
            //	$partc8a = $this->input->post('PARTC8A');
            $partc8a2 = $this->input->post('PARTC8A2');
            //	$partc8b = $this->input->post('PARTC8B');
            $partc8b2 = $this->input->post('PARTC8B2');
            //	$partc9a = $this->input->post('PARTC9A');
            $partc9a2 = $this->input->post('PARTC9A2');
            //	$partc9b = $this->input->post('PARTC9B');
            $partc9b2 = $this->input->post('PARTC9B2');
            //$partc10a = $this->input->post('PARTC10A');
            $partc10a2 = $this->input->post('PARTC10A2');
            // $partc10b = $this->input->post('PARTC10B');
            $partc10b2 = $this->input->post('PARTC10B2');
            //  $partc11a = $this->input->post('PARTC11A');
            $partc11a2 = $this->input->post('PARTC11A2');
            // $partc11b = $this->input->post('PARTC11B');
            $partc11b2 = $this->input->post('PARTC11B2');
            //	$gtotal = $this->input->post('gtotal');
            $gtotal2 = $this->input->post('gtotal2');
            //	$gtotalto15 = $this->input->post('gtotalto15');
          //  $gtotalto152 = $this->input->post('gtotalto152');
            //		$gtotalto100 = $this->input->post('gtotalto100');
            //$gtotalto1002 = $this->input->post('gtotalto1002');
            //	$att = $this->input->post('att');
            $att2 = $this->input->post('att2');
            //	$attp = $this->input->post('attp');
          //  $attp2 = $this->input->post('attp2');
            //var_dump($this->input->post('PARTB7A'));
            //var_dump($this->input->post('PARTB7A2'));
            //	var_dump($this->input->post());
            $this->SM->save_attendance_R2021(
                $regulation,
                $subcode,
                $markid,
                $staffid,
                $cat,
                $totatt,
                $ka1,
                $ka2,
                $ka3,
                $ka4,
                $kb5,
                $kb6,
                $kb7,
                $k8a,
                $k8b,
                $k9a,
                $k9b,
                $k10a,
                $k10b,
                $k11a,
                $k11b,
                $coa1,
                $coa2,
                $coa3,
                $coa4,
                $cob5,
                $cob6,
                $cob7,
                $co8a,
                $co8b,
                $co9a,
                $co9b,
                $co10a,
                $co10b,
                $co11a,
                $co11b,
                $pia1,
                $pia2,
                $pia3,
                $pia4,
                $pib5,
                $pib6,
                $pib7,
                $pi8a,
                $pi8b,
                $pi9a,
                $pi9b,
                $pi10a,
                $pi10b,
                $pi11a,
                $pi11b
            );
            //
            //   $res = $this->SM->save_internals_R2021($regulation,$program,$subcode, $cat, $markid, $staffid,$num_of_staffs, $type, $semester,$cycle,$parta1,$parta12,$parta2,$parta22,$parta3,$parta32,$parta4,$parta42,$partb5,$partb52,$partb6,$partb62,
            // $partb7,$partb72,$partc8a,$partc8a2,$partc8b,$partc8b2,$partc9a,$partc9a2,$partc9b,$partc9b2,$partc10a,$partc10a2,$partc10b,$partc10b2,$partc11a,$partc11a2,$partc11b,$partc11b2,$gtotal,$gtotal2,$gtotalto15,$gtotalto152,$gtotalto100,$gtotalto1002,$att,$att2,$attp,$attp2);
            //    echo json_encode($res);
            $res = $this->SM->save_internals_R2021(
                $regulation,
                $program,
                $subcode,
                $cat,
                $totatt,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $parta12,
                $parta22,
                $parta32,
                $parta42,
                $partb52,
                $partb62,
                $partb72,
                $partc8a2,
                $partc8b2,
                $partc9a2,
                $partc9b2,
                $partc10a2,
                $partc10b2,
                $partc11a2,
                $partc11b2,
                $gtotal2,
                $att2
            );
            echo json_encode($res);
        }
    }
     public function save_internals_R2025()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('totatt', 'Total Attendance', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA1', 'KA1', 'trim|xss_clean');
        $this->form_validation->set_rules('KA2', 'KA2', 'trim|xss_clean');
        $this->form_validation->set_rules('KA3', 'KA3', 'trim|xss_clean');
        $this->form_validation->set_rules('KB4A', 'KB4A', 'trim|xss_clean');
        $this->form_validation->set_rules('KB4B', 'KB4B', 'trim|xss_clean');
        $this->form_validation->set_rules('KB5A', 'KB5A', 'trim|xss_clean');
        $this->form_validation->set_rules('KB5B', 'KB5B', 'trim|xss_clean');
        $this->form_validation->set_rules('KC6A', 'KC6A', 'trim|xss_clean');
        $this->form_validation->set_rules('KC6B', 'KC6B', 'trim|xss_clean');

        $this->form_validation->set_rules('PARTA12[]', 'PARTA12', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA22[]', 'PARTA22', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA32[]', 'PARTA32', 'trim|xss_clean');

        $this->form_validation->set_rules('PARTB4A2[]', 'PARTB4A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB4B2[]', 'PARTB4B2', 'trim|xss_clean');

        $this->form_validation->set_rules('PARTB5A2[]', 'PARTB5A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB5B2[]', 'PARTB5B2', 'trim|xss_clean');

        $this->form_validation->set_rules('PARTC6A2[]', 'PARTC6A2', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTC6B2[]', 'PARTC6B2', 'trim|xss_clean');

        $this->form_validation->set_rules('gtotal2[]', 'gtotal2', 'trim|xss_clean');
        $this->form_validation->set_rules('att2[]', 'att2', 'trim|xss_clean');

        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $cat = $this->input->post('cat');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $totatt =$this->input->post('totatt');


            $ka1    =$this->input->post('KA1');
            $ka2    =$this->input->post('KA2');
            $ka3    =$this->input->post('KA3');
            $kb4a    =$this->input->post('KB4A');
            $kb4b    =$this->input->post('KB4B');
            $kb5a    =$this->input->post('KB5A');
            $kb5b    =$this->input->post('KB5B');
            $kc6a    =$this->input->post('KC6A');
            $kc6b    =$this->input->post('KC6B');

            $ca1    =$this->input->post('CA1');
            $ca2    =$this->input->post('CA2');
            $ca3    =$this->input->post('CA3');
            $cb4a    =$this->input->post('CB4A');
            $cb4b    =$this->input->post('CB4B');
            $cb5a    =$this->input->post('CB5A');
            $cb5b    =$this->input->post('CB5B');
            $cc6a    =$this->input->post('CC6A');
            $cc6b    =$this->input->post('CC6B');

            $pa1    =$this->input->post('PA1');
            $pa2    =$this->input->post('PA2');
            $pa3    =$this->input->post('PA3');
            $pb4a    =$this->input->post('PB4A');
            $pb4b    =$this->input->post('PB4B');
            $pb5a   =$this->input->post('PB5A');
            $pb5b   =$this->input->post('PB5B');
            $pc6a   =$this->input->post('PC6A');
            $pc6b    =$this->input->post('PC6B');


            $parta12 = $this->input->post('PARTA12');
            $parta22 = $this->input->post('PARTA22');
            $parta32 = $this->input->post('PARTA32');

            $partb4a2 = $this->input->post('PARTB4A2');
            $partb4b2 = $this->input->post('PARTB4B2');

            $partb5a2 = $this->input->post('PARTB5A2');
            $partb5b2 = $this->input->post('PARTB5B2');

            $partc6a2 = $this->input->post('PARTC6A2');
            $partc6b2 = $this->input->post('PARTC6B2');

            $gtotal2 = $this->input->post('gtotal2');
            $att2 = $this->input->post('att2');

            $this->SM->save_attendance_R2025(
               $regulation,
              $subcode,
              $markid,
              $staffid,
              $cat,
              $totatt,
              $ka1,
              $ka2,
              $ka3,
              $kb4a,
              $kb4b,
              $kb5a,
              $kb5b,
              $kc6a,
              $kc6b,
              $ca1,
              $ca2,
              $ca3,
              $cb4a,
              $cb4b,
              $cb5a,
              $cb5b,
              $cc6a,
              $cc6b,
              $pa1,
              $pa2,
              $pa3,
              $pb4a,
              $pb4b,
              $pb5a,
              $pb5b,
              $pc6a,
              $pc6b
            );
               $res = $this->SM->save_internals_R2025(
                $regulation,
                $program,
                $subcode,
                $cat,
                $totatt,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $parta12,
                $parta22,
                $parta32,
                $partb4a2,
                $partb4b2,
                 $partb5a2,
                $partb5b2,
                $partc6a2,
                $partc6b2,
                $gtotal2,
                $att2
            );
            echo json_encode($res);
        }
    }
    public function save_internals_eg()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('totatt', 'Total Attendance', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA1', 'KA1', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA2', 'KA2', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA3', 'KA3', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KA4', 'KA4', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KB5', 'KB5', 'trim|required|xss_clean');
        $this->form_validation->set_rules('KB6', 'KB6', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA1', 'CA1', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA2', 'CA2', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA3', 'CA3', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CA4', 'CA4', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CB5', 'CB5', 'trim|required|xss_clean');
        $this->form_validation->set_rules('CB6', 'CB6', 'trim|required|xss_clean');
        $this->form_validation->set_rules('PARTA12[]', 'PARTA12', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA22[]', 'PARTA22', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA32[]', 'PARTA32', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTA42[]', 'PARTA42', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB52[]', 'PARTB52', 'trim|xss_clean');
        $this->form_validation->set_rules('PARTB62[]', 'PARTB62', 'trim|xss_clean');
        $this->form_validation->set_rules('gtotal2[]', 'gtotal2', 'trim|xss_clean');
        // $this->form_validation->set_rules('gtotalto152[]', 'gtotalto152', 'trim|xss_clean');
        // $this->form_validation->set_rules('gtotalto1002[]', 'gtotalto1002', 'trim|xss_clean');
        $this->form_validation->set_rules('att2[]', 'att2', 'trim|xss_clean');
      //  $this->form_validation->set_rules('attp2[]', 'attp2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $cat = $this->input->post('cat');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $totatt =$this->input->post('totatt');
            $ka1    =$this->input->post('KA1');
            $ka2    =$this->input->post('KA2');
            $ka3    =$this->input->post('KA3');
            $ka4    =$this->input->post('KA4');
            $kb5    =$this->input->post('KB5');
            $kb6    =$this->input->post('KB6');
            $coa1    =$this->input->post('CA1');
            $coa2    =$this->input->post('CA2');
            $coa3    =$this->input->post('CA3');
            $coa4    =$this->input->post('CA4');
            $cob5    =$this->input->post('CB5');
            $cob6    =$this->input->post('CB6');
            if ($regulation >= 2021) {
                $pia1    =$this->input->post('PA1');
                $pia2    =$this->input->post('PA2');
                $pia3    =$this->input->post('PA3');
                $pia4    =$this->input->post('PA4');
                $pib5    =$this->input->post('PB5');
                $pib6    =$this->input->post('PB6');
            } else {
                $pia1    =null;
                $pia2    =null;
                $pia3    =null;
                $pia4    =null;
                $pib5    =null;
                $pib6    =null;
            }
            $parta12 = $this->input->post('PARTA12');
            $parta22 = $this->input->post('PARTA22');
            $parta32 = $this->input->post('PARTA32');
            $parta42 = $this->input->post('PARTA42');
            $partb52 = $this->input->post('PARTB52');
            $partb62 = $this->input->post('PARTB62');
            $gtotal2 = $this->input->post('gtotal2');
            $gtotalto152 = $this->input->post('gtotalto152');
            $gtotalto1002 = $this->input->post('gtotalto1002');
            $att2 = $this->input->post('att2');
            $attp2 = $this->input->post('attp2');
            $this->SM->save_attendance_eg(
                $regulation,
                $subcode,
                $markid,
                $staffid,
                $cat,
                $totatt,
                $ka1,
                $ka2,
                $ka3,
                $ka4,
                $kb5,
                $kb6,
                $coa1,
                $coa2,
                $coa3,
                $coa4,
                $cob5,
                $cob6,
                $pia1,
                $pia2,
                $pia3,
                $pia4,
                $pib5,
                $pib6
            );
            $res = $this->SM->save_internals_eg(
                $regulation,
                $program,
                $subcode,
                $cat,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $parta12,
                $parta22,
                $parta32,
                $parta42,
                $partb52,
                $partb62,
                $gtotal2,
                $att2
            );
            echo json_encode($res);
        }
    }
    public function save_internals_general()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('totatt', 'Total Attendance', 'trim|required|xss_clean');
        $this->form_validation->set_rules('gtotal2[]', 'gtotal2', 'trim|xss_clean');
        // $this->form_validation->set_rules('gtotalto152[]', 'gtotalto152', 'trim|xss_clean');
        $this->form_validation->set_rules('att2[]', 'att2', 'trim|xss_clean');
        // $this->form_validation->set_rules('attp2[]', 'attp2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $cat = $this->input->post('cat');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $totatt =$this->input->post('totatt');
            $gtotal2 = $this->input->post('gtotal2');
            // $gtotalto152 = $this->input->post('gtotalto152');
            $att2 = $this->input->post('att2');
            // $attp2 = $this->input->post('attp2');
            $this->SM->save_attendance_general(
                $regulation,
                $subcode,
                $markid,
                $staffid,
                $cat,
                $totatt
            );
            $res = $this->SM->save_internals_general(
                $regulation,
                $program,
                $subcode,
                $cat,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $gtotal2,
                $att2
            );
            echo json_encode($res);
        }
    }
    public function save_internals_project_lab()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lab', 'lab', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('totatt', 'Total Attendance', 'trim|required|xss_clean');
        $this->form_validation->set_rules('gtotal2[]', 'gtotal2', 'trim|xss_clean');
        // $this->form_validation->set_rules('gtotalto152[]', 'gtotalto152', 'trim|xss_clean');
        $this->form_validation->set_rules('att2[]', 'att2', 'trim|xss_clean');
        // $this->form_validation->set_rules('attp2[]', 'attp2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $lab = $this->input->post('lab');
            $semester = $this->input->post('semester');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $totatt =$this->input->post('totatt');
            $gtotal2 = $this->input->post('gtotal2');
            $att2 = $this->input->post('att2');
            $this->SM->save_attendance_project_lab(
                $regulation,
                $subcode,
                $markid,
                $staffid,
                $totatt
            );
            $res = $this->SM->save_internals_project_lab(
                $regulation,
                $program,
                $subcode,
                $lab,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $gtotal2,
                $att2
            );
            echo json_encode($res);
        }
    }
    /*public function save_assignment_marks()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('assignment', 'Assignment', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('marks2[]', 'marks2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $ass = $this->input->post('assignment');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $marks2 = $this->input->post('marks2');
            $res = $this->SM->save_assignment_marks(
                $regulation,
                $program,
                $subcode,
                $ass,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $marks2
            );
            echo json_encode($res);
        }
    }*/
	public function save_assignment_marks()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('assignment', 'Assignment', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('marks2[]', 'marks2', 'trim|xss_clean');
        
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $ass = $this->input->post('assignment');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $marks2 = $this->input->post('marks2');
            
            // Create assignment_status record with status 0 when saving
            $this->create_assignment_status_record($staffid, $markid, $subcode, $ass, $cycle, 0);
            
            $res = $this->SM->save_assignment_marks(
                $regulation,
                $program,
                $subcode,
                $ass,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $marks2
            );
            echo json_encode($res);
        }
    }
    
    // Add this new function to create assignment_status record
    private function create_assignment_status_record($staffid, $markid, $subcode, $ass, $cycle, $status = 0)
    {
        $data = array(
            'staffid' => $staffid,
            'markid' => $markid,
            'subject_code' => $subcode,
            'assignment' => $ass,
            'status' => $status,
            'cycle' => $cycle
        );
        
        $where_condition = array(
            'markid' => $markid,
            'subject_code' => $subcode,
            'assignment' => $ass,
            'cycle' => $cycle
        );
        
        $this->db->select('*');
        $this->db->where($where_condition);
        $query = $this->db->get('assignment_status');
        
        if($query->num_rows() == 0) {
            $this->db->insert('assignment_status', $data);
        } else {
            // Only update status if it's not already locked (status != 1)
            $existing = $query->row();
            if ($existing->status != 1) {
                $this->db->set('status', $status);
                $this->db->set('staffid', $staffid);
                $this->db->where($where_condition);
                $this->db->update('assignment_status');
            }
        }
    }
    
    public function lock_assignment()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('assignment', 'Assignment', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $ass = $this->input->post('assignment');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $staffid = $this->session->userdata('username');
            
            $result = $this->SM->is_locked_assignment($staffid, $markid, $subcode, $ass, $cycle);
            
            if (!$result) {
                $res = $this->SM->lock_assignment($staffid, $markid, $subcode, $ass, $cycle);
                echo json_encode($res);
            } else {
                echo json_encode(array(
                    'result' => false,
                    'msg' => 'Assignment is already locked!'
                ));
            }
        }
    }
	
    public function save_sat_marks()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('sat', 'SAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('totatt', 'Total Attendance', 'trim|required|xss_clean');
        $this->form_validation->set_rules('gtotal2[]', 'gtotal2', 'trim|xss_clean');
        // $this->form_validation->set_rules('gtotalto152[]', 'gtotalto152', 'trim|xss_clean');
        $this->form_validation->set_rules('att2[]', 'att2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $sat = $this->input->post('sat');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $totatt =$this->input->post('totatt');
            $gtotal2 = $this->input->post('gtotal2');
            $att2 = $this->input->post('att2');
            $this->SM->save_attendance_sat(
                $regulation,
                $subcode,
                $markid,
                $staffid,
                $sat,
                $totatt
            );
            $res = $this->SM->save_sat_marks(
                $regulation,
                $program,
                $subcode,
                $sat,
                $markid,
                $staffid,
                $num_of_staffs,
                $type,
                $semester,
                $cycle,
                $gtotal2,
                $att2
            );
            echo json_encode($res);
        }
    }
    public function save_esem_lab_marks()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('marks2[]', 'marks2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $marks2 = $this->input->post('marks2');
		     	$expmt2 = $this->input->post('expmt2');

			$res =  $this->SM->save_esem_lab_marks($regulation,$program,$subcode,$markid,$staffid,$num_of_staffs,$type,$semester,$cycle,$marks2,$expmt2);

            echo json_encode($res);
        }
    }
    public function save_esem_arrear_lab_marks()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('marks2[]', 'marks2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $marks2 = $this->input->post('marks2');
			$expmt2 = $this->input->post('expmt2');

			$res =  $this->SM->save_esem_arrear_lab_marks($regulation,$program,$subcode,$markid,$staffid,$num_of_staffs,$type,$semester,$cycle,$marks2,$expmt2);

            echo json_encode($res);
        }
    }
    public function save_esem_tcpc_lab_marks()
    {
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('brcode', 'brcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('type', 'type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('semester', 'semester', 'trim|xss_clean');
        $this->form_validation->set_rules('num_of_staffs', 'NOS', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('marks2[]', 'marks2', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode = $this->input->post('subcode');
            $program = $this->input->post('brcode');
            $markid = $this->AU->decode($this->input->post('id'));
            $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
            $type = $this->input->post('type');
            $semester = $this->input->post('semester');
            $batch = $this->input->post('batch');
            $section = $this->input->post('section');
            $num_of_staffs= $this->input->post('num_of_staffs');
            $regulation=$this->input->post('regulation');
            $marks2 = $this->input->post('marks2');
			$expmt2 = $this->input->post('expmt2');

			$res =  $this->SM->save_esem_tcpc_lab_marks($regulation,$program,$subcode,$markid,$staffid,$num_of_staffs,$type,$semester,$cycle,$marks2,$expmt2);

            echo json_encode($res);
        }
    }
    public function lock_internals()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
         //$this->form_validation->set_rules('semester', 'Semester', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $cat = $this->input->post('cat');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $sem = $this->input->post('semester');
            $result=$this->SM->is_locked_internals($regulation, $markid, $subcode, $cat, $cycle);
            if (!$result) {
                $res = $this->SM->lock_internals($regulation, $markid, $subcode, $cat, $cycle);
                  echo json_encode($res);
            }
        }
    }
    public function is_locked_internals()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
         //$this->form_validation->set_rules('semester', 'Semester', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $cat = $this->input->post('cat');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
              $sem = $this->input->post('semester');
            $res=$this->SM->is_locked_internals($regulation, $markid, $subcode, $cat, $cycle);
            if ($res) {
                echo json_encode(array('result'=>true));
            } else {
                echo json_encode(array('result'=>false));
            }
        }
    }
    public function lock_project_lab_internals()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $result=$this->SM->is_locked_project_lab($regulation, $markid, $subcode,$cycle);
            if (!$result) {
                $res = $this->SM->lock_project_lab_internals($regulation, $markid, $subcode,$cycle);
                  echo json_encode($res);
            }
        }
    }
    public function is_locked_project_lab(){
          $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
          $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
          $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
          $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
          if ($this->form_validation->run() == false) {
              echo validation_errors();
          } else {
              $markid = $this->AU->decode($this->input->post('markid'));
              $subcode = $this->input->post('subcode');
              $cycle = $this->input->post('cycle');
              $regulation = $this->input->post('regulation');
              $staffid=$this->session->userdata('username');
              $res=$this->SM->is_locked_project_lab($staffid, $markid, $subcode,$cycle);
              if ($res) {
                  echo json_encode(array('result'=>true));
              } else {
                  echo json_encode(array('result'=>false));
              }
          }
    }
   /* public function lock_assignment()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('assignment', 'Assignment', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $ass = $this->input->post('assignment');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $staffid=$this->session->userdata('username');
            $result=$this->SM->is_locked_assignment($staffid,$markid, $subcode, $ass, $cycle);
          //  var_dump($result);
            if (!$result) {
                $res = $this->SM->lock_assignment($staffid,$markid, $subcode, $ass, $cycle);
                  echo json_encode($res);
            }
        }
    }*/
	
    public function is_locked_assignment()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('assignment', 'Assignment', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $ass = $this->input->post('assignment');
            $cycle = $this->input->post('cycle');
            $staffid=$this->session->userdata('username');
            $res=$this->SM->is_locked_assignment($staffid,$markid, $subcode, $ass, $cycle);
            if ($res) {
                echo json_encode(array('result'=>true));
            } else {
                echo json_encode(array('result'=>false));
            }
        }
    }
    public function lock_sat()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('sat', 'SAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $sat = $this->input->post('sat');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $staffid=$this->session->userdata('username');
            $result=$this->SM->is_locked_sat($regulation,$staffid,$markid, $subcode, $sat, $cycle);
            if (!$result) {
                $res = $this->SM->lock_sat($staffid,$markid, $subcode, $sat, $cycle);
                echo json_encode($res);
            }
        }
    }
    public function is_locked_sat()
    {
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('sat', 'SAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $regulation=$this->input->post('regulation');
            $sat = $this->input->post('sat');
            $cycle = $this->input->post('cycle');
            $staffid=$this->session->userdata('username');
            $res=$this->SM->is_locked_sat($regulation,$staffid,$markid, $subcode, $sat, $cycle);
            if ($res) {
                echo json_encode(array('result'=>true));
            } else {
                echo json_encode(array('result'=>false));
            }
        }
    }
      public function lock_esem_lab(){
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $staffid=$this->session->userdata('username');
            $result=$this->SM->is_locked_esem_lab($staffid,$markid, $subcode, $cycle);
            if (!$result) {
                $res = $this->SM->lock_esem_lab($staffid,$markid, $subcode,$cycle);
                echo json_encode($res);
            }
        }
      }

      public function lock_arrear_lab(){
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $staffid=$this->session->userdata('username');
            $result=$this->SM->is_locked_esem_arrear_lab($staffid,$markid, $subcode, $cycle);
            if (!$result) {
                $res = $this->SM->lock_arrear_lab($staffid,$markid, $subcode,$cycle);
                echo json_encode($res);
            }
        }
      }
      public function lock_esem_tcpc_lab(){
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $markid = $this->AU->decode($this->input->post('markid'));
            $subcode = $this->input->post('subcode');
            $cycle = $this->input->post('cycle');
            $regulation = $this->input->post('regulation');
            $staffid=$this->session->userdata('username');
            $result=$this->SM->is_locked_esem_tcpc_lab($staffid,$markid, $subcode, $cycle);
            if (!$result) {
                $res = $this->SM->lock_endsem_tcpc_lab($staffid,$markid, $subcode,$cycle);
                echo json_encode($res);
            }
        }
      }
      public function is_locked_esem_lab()
      {
          $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
          $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
          $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
          $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
          if ($this->form_validation->run() == false) {
              echo validation_errors();
          } else {
              $markid = $this->AU->decode($this->input->post('markid'));
              $subcode = $this->input->post('subcode');
              $cycle = $this->input->post('cycle');
              $staffid=$this->session->userdata('username');
              $res=$this->SM->is_locked_esem_lab($staffid,$markid, $subcode, $cycle);
              if ($res) {
                  echo json_encode(array('result'=>true));
              } else {
                  echo json_encode(array('result'=>false));
              }
          }
      }
      public function is_locked_endsem_tcpc_lab()
      {
          $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
          $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
          $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
          $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
          if ($this->form_validation->run() == false) {
              echo validation_errors();
          } else {
              $markid = $this->AU->decode($this->input->post('markid'));
              $subcode = $this->input->post('subcode');
              $cycle = $this->input->post('cycle');
              $staffid=$this->session->userdata('username');
              $res=$this->SM->is_locked_esem_tcpc_lab($staffid,$markid, $subcode, $cycle);
              if ($res) {
                  echo json_encode(array('result'=>true));
              } else {
                  echo json_encode(array('result'=>false));
              }
          }
      }
    public function cat_report()
    {
        //print_r($this->session);
        $this->load->view('staff/cat_report');
    }
    public function assignment_report()
    {
        //print_r($this->session);
        $this->load->view('staff/assignment_report');
    }
    public function sat_report()
    {
        //print_r($this->session);
        $this->load->view('staff/sat_report');
    }
    public function esem_lab_report()
    {
        //print_r($this->session);
        $this->load->view('staff/esem_lab_report');
    }
      public function endsem_arrear_lab_tcpc_project_report(){
        $this->load->view('staff/endsem_arrear_lab_tcpc_project_report');
      }
    public function tcpc_endsem_lab_report()
    {
        //print_r($this->session);
        $this->load->view('staff/tcpc_endsem_lab_report');
    }
    public function internal_project_lab_report(){
        $this->load->view('staff/internal_project_lab_report');
    }
    public function esem_internal_report(){
      $this->load->view('staff/esem_internal_report');
    }
    public function get_cat_subjects()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid = $this->input->post('staffid');
            $cycle = $this->input->post('cycle');
            $res=$this->SM->get_cat_subjects($staffid, $cycle);
            echo $res;
        }
    }
    public function get_assignment_subjects()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid = $this->input->post('staffid');
            $cycle = $this->input->post('cycle');
            $res=$this->SM->get_assignment_subjects($staffid, $cycle);
            echo $res;
        }
    }
    public function get_sat_subjects()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid = $this->input->post('staffid');
            $cycle = $this->input->post('cycle');
            $res=$this->SM->get_sat_subjects($staffid, $cycle);
            echo $res;
        }
    }
    public function get_esem_lab_subjects(){
      $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
      $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $staffid = $this->input->post('staffid');
          $cycle = $this->input->post('cycle');
          $res=$this->SM->get_esem_lab_subjects($staffid, $cycle);
          echo $res;
      }
    }
    public function get_esem_arrear_lab_tcpc_project_subjects(){
      $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
      $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $staffid = $this->input->post('staffid');
          $cycle = $this->input->post('cycle');
          $res=$this->SM->get_esem_arrear_lab_tcpc_project_subjects($staffid, $cycle);
          echo $res;
      }
    }
    public function  get_esem_tcpc_lab_subjects(){
      $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
      $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $staffid = $this->input->post('staffid');
          $cycle = $this->input->post('cycle');
          $res=$this->SM->get_esem_tcpc_lab_subjects($staffid, $cycle);
          echo $res;
      }
    }
    public function get_project_lab_subjects(){
      $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
      $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $staffid = $this->input->post('staffid');
          $cycle = $this->input->post('cycle');
          $res=$this->SM->get_project_lab_subjects($staffid, $cycle);
          echo $res;
      }
    }
    public function get_esem_subjects(){
      $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
      $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $staffid = $this->input->post('staffid');
          $cycle = $this->input->post('cycle');
          $res=$this->SM->get_esem_subjects($staffid, $cycle);
          echo $res;
      }
    }
    public function get_cat()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid = $this->input->post('staffid');
            $markid = $this->AU->decode($this->input->post('markid'));
            $cycle = $this->input->post('cycle');
            $subcode=$this->input->post('subcode');
            $res=$this->SM->get_cat($staffid, $markid, $cycle, $subcode);
            echo  json_encode($res);
        }
    }
    public function get_assignment()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid = $this->input->post('staffid');
            $markid = $this->AU->decode($this->input->post('markid'));
            $cycle = $this->input->post('cycle');
            $subcode=$this->input->post('subcode');
            $res=$this->SM->get_assignment($staffid, $markid, $cycle, $subcode);
            echo  json_encode($res);
        }
    }
    public function get_sat()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'cycle', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid = $this->input->post('staffid');
            $markid = $this->AU->decode($this->input->post('markid'));
            $cycle = $this->input->post('cycle');
            $subcode=$this->input->post('subcode');
            $res=$this->SM->get_sat($staffid, $markid, $cycle, $subcode);
            echo  json_encode($res);
        }
    }
    public function upload_cat_marks_view()
    {
        $this->load->view('staff/cat_marks_upload_view');
    }
    public function upload_sat_marks_view()
    {
        $this->load->view('staff/sat_marks_upload_view');
    }
    public function upload_project_lab_view()
    {
        $this->load->view('staff/project_lab_upload_view');
    }

    public function upload_cat_marks_view_for_open_book()
    {
        $this->load->view('staff/cat_marks_upload_view_for_open_book');
    }
    public function upload_project_lab_marks(){
      $icount=$ucount=$ecount=0;
      $res=array();
      $result='';
      $msg='';
      $uploadstatus='';
      $error='';
      $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
          $subcode    =$this->input->post('subject');
          $subtype    =$this->input->post('subtype');
          $staffid    =$this->session->userdata('username');
          $markid     =$this->AU->decode($this->input->post('markid'));
          $lab     =$this->input->post('lab');
          $program    =$this->input->post('program');
          $batch      =$this->input->post('batch');
          $regulation =$this->input->post('regulation');
          $noofstaff  =$this->input->post('num_of_staffs');
          $studentcount=$this->input->post('studentcount');
          $section    =$this->input->post('section');
          $cycle      =$this->session->userdata('cycle');
          $checkatt=$this->SM->is_attendance_exist($regulation, $staffid, $markid, $subcode, $lab, $cycle);
          if ($checkatt['result']==true) {
                $res=$this->SM->is_locked_internals($regulation, $markid, $subcode,$lab, $cycle);
                if(!$res){
              if (isset($_FILES["file"]["name"])) {
                  if (strpos($_FILES['file']['name'], '.csv')===false) {
                      $uploadstatus=0;
                      $result=false;
                      $msg='Please choose valid CSV file';
                  } elseif (strpos($_FILES['file']['name'], '.csv')!==false) {
                      $filename = explode(".csv", $_FILES['file']['name']);
                      $handle = fopen($_FILES['file']['tmp_name'], "r");
                      //fgetcsv($handle,1000,",");
                      $noofcol=count(fgetcsv($handle));
                      $result=$this->SM->is_attendance_exist($regulation, $staffid, $markid, $subcode,$lab , $cycle);
                      $total_att=$result['att'];
                      $markid     =$markid;
                      $staffid    =$staffid;
                      //$cat        =$lab;
                        if($noofcol ==6){// checking no of column in csv file
                        while($data = fgetcsv($handle,1000,",")){
                              $register_no=null;
                              $attendance=$attper=$gtotal=$gtotalto15=$gtotalto100=$res=null;
                              $register_no=str_replace("'", "", $data[2]);
                              $gtotal     =$data[4];
                              $attendance =$data[5];
                              if($gtotal >100)
                              {
                                $error='Total mark should be less than or equal to 100 in csv file to the register number :'.$register_no;
                                break;
                              }
                              if($total_att < $attendance)
                              {
                                  $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                  break;
                              }
                              if($gtotal !='' && $gtotal >= 0){
                                  $gtotalto15  =round(($gtotal / 100) * 15);
                                  $gtotalto50  =$gtotal / 100 * 50;
                             }
                              if ($attendance != '' && $attendance >=0 && $total_att >0) {
                                  $attper=round(($attendance / $total_att) * 100);
                              }
                              if ($gtotal=='') {
                                  $gtotal=null;
                                  $gtotalto15=null;
                                  $gtotalto50=null;
                              }
                              if (!is_numeric($attendance)) {
                                  $attendance=null;
                              }
                              if (!is_numeric($attper)) {
                                  $attper=null;
                              }
                              $cycle=date('Y-m-d', strtotime($cycle));
                              if ($gtotal == -1) {
                                  $gtotal=-1;
                                  $gtotalto15=-1;
                                  $gtotalto50='AB';
                              }
                              if($attendance ==NULL && $gtotal ==NULL){
                                  $ecount++;
                                }
                                //echo $register_no.' '.$gtotalto50.' '.$gtotal.' '.$gtotalto15.' '.$attendance.' '.$attper.'</br>';
                                if(isset($attendance) && isset($gtotal)){
                                $res=$this->SM->upload_project_lab_marks($register_no, $markid, $staffid,  $gtotalto50,$gtotal, $gtotalto15, $attendance, $attper, $cycle,$noofstaff);
                              if ($res['result']==true) {
                                  if ($res['status']==1) {
                                      $icount++;
                                  } elseif ($res['status']==2) {
                                      $ucount++;
                                  }
                              }
                            }
                          }
                          if($icount  >0 || $ucount >0){
                            if($studentcount ==$icount || $studentcount==$ucount){
                              $uploadstatus=1;
                              $msg='Project/Lab Internal Marks Uploaded Successfully';
                            }else{
                              $uploadstatus=2;
                              $msg='Project/Lab Internal Marks Partially Uploaded';
                            }
                            $result=true;
                          }else{
                            $result=false;
                            $uploadstatus=0;
                            $msg='Sorry! File upload failed';
                          }
                        }else{
                          $result=false;
                          $uploadstatus=0;
                          $msg='This is not valid CSV file format';
                        }
                 }
          }else {
          $result=false;
          $uploadstatus=0;
          $msg='Sorry! File not found';
          }
      }else{
      $result=false;
      $uploadstatus=0;
      $msg='Sorry! Uploaded Failed.Because CAT marks uploading  process already locked.';
      }// check locked status loop end
} else {
$result=false;
$uploadstatus=0;
$msg='Please enter absent details,total attendance first';
}// check attendance exist loop end
echo json_encode(array('result'=>$result,'uploadstatus'=>$uploadstatus,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount,'ecount'=>$ecount,'error'=>$error));
}// form validation loop end
}
    public function upload_cat_marks()
    {
        $icount=$ucount=$ecount=0;
        $res=array();
        $result='';
        $msg='';
        $uploadstatus='';
        $error='';
        // $res['uploadstatus']=0;
        // $res['msg']='';
        // $res['icount']=0;
        // $res['ucount']=0;
        $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
        //	$this->form_validation->set_rules('file', 'CSV File', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode    =$this->input->post('subject');
            $subtype    =$this->input->post('subtype');
            $staffid    =$this->session->userdata('username');
            $markid     =$this->AU->decode($this->input->post('markid'));
            $catexam     =$this->input->post('cat');
            $program    =$this->input->post('program');
            $batch      =$this->input->post('batch');
            $regulation =$this->input->post('regulation');
            $noofstaff  =$this->input->post('num_of_staffs');
            $studentcount=$this->input->post('studentcount');
            $section    =$this->input->post('section');
            $cycle      =$this->session->userdata('cycle');
            $sem        =$this->input->post('semester');
             if($this->session->userdata('open_book_course')==TRUE || $this->session->userdata('public_administration_course')==TRUE){
                      $subtype='lit1';

                }
            $checkatt=$this->SM->is_attendance_exist($regulation, $staffid, $markid, $subcode, $catexam, $cycle);
            if ($checkatt['result']==true) {
                  $res=$this->SM->is_locked_internals($regulation, $markid, $subcode, $catexam, $cycle);
                  if(!$res){
                if (isset($_FILES["file"]["name"])) {
                    if (strpos($_FILES['file']['name'], '.csv')===false) {
                        $uploadstatus=0;
                        $result=false;
                        $msg='Please choose valid CSV file';
                    } elseif (strpos($_FILES['file']['name'], '.csv')!==false) {
                        $filename = explode(".csv", $_FILES['file']['name']);
                        $handle = fopen($_FILES['file']['tmp_name'], "r");
                        //fgetcsv($handle,1000,",");
                        $noofcol=count(fgetcsv($handle));
                        $result=$this->SM->is_attendance_exist($regulation, $staffid, $markid, $subcode, $catexam, $cycle);
                        $total_att=$result['att'];
                        $markid     =$markid;
                        $staffid    =$staffid;
                        $cat        =$catexam;
                        if ($subtype=='lit1' || $subtype=='lit2' || $subtype=='lit3' || $subtype=='lit4' || $subtype=='lit5' || $subtype=='lit6' || $subtype=='lit7' || $subtype=='lit8' || $subtype=='lit9' || $subtype=='lit10' || $subtype=='tcpc') {
                          if($noofcol ==7){// checking no of column in csv file
                          while($data = fgetcsv($handle,1000,",")){
                                $register_no=null;
                                $attendance=$attper=$gtotal=$gtotalto15=$gtotalto100=$res=null;
                                $register_no=str_replace("'", "", trim($data[3]));
                                $gtotal     =trim($data[5]);
                                $attendance =trim($data[6]);
                                if($gtotal >100)
                                {
                                  $error='Total mark should be less than or equal to 100 in csv file to the register number :'.$register_no;
                                  break;
                                }
                                if($total_att < $attendance)
                                {
                                    $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                    break;
                                }
                                if($gtotal !='' && $gtotal >= 0){
                                    $gtotalto15  =round(($gtotal / 100) * 15);
                                    if($this->session->userdata('open_book_course')==TRUE || $this->session->userdata('public_administration_course')==TRUE){
                                         $gtotalto50  =$gtotal / 100 * 40;
                                    }else{
                                        $gtotalto50  =$gtotal / 100 * 50;
                                    }

                               }
                                if ($attendance != '' && $attendance >=0 && $total_att >0) {
                                    $attper=round(($attendance / $total_att) * 100);
                                }
                                if ($gtotal=='') {
                                    $gtotal=null;
                                    $gtotalto15=null;
                                    $gtotalto50=null;
                                }
                                if (!is_numeric($attendance)) {
                                    $attendance=null;
                                }
                                if (!is_numeric($attper)) {
                                    $attper=null;
                                }
                                $cycle=date('Y-m-d', strtotime($cycle));
                                if ($gtotal == -1) {
                                    $gtotal=-1;
                                    $gtotalto15=-1;
                                    $gtotalto50='AB';
                                }
                                if($attendance ==NULL && $gtotal ==NULL){
                                    $ecount++;
                                  }
                                  //echo $register_no.' '.$gtotalto50.' '.$gtotal.' '.$gtotalto15.' '.$attendance.' '.$attper.'</br>';
                                  if(isset($attendance) && isset($gtotal)){
                                  $res=$this->SM->upload_cat_marks_general($register_no, $subcode, $markid, $staffid, $cat, $gtotalto50,$gtotal, $gtotalto15, $attendance, $attper, $cycle,$noofstaff);
                                if ($res['result']==true) {
                                    if ($res['status']==1) {
                                        $icount++;
                                    } elseif ($res['status']==2) {
                                        $ucount++;
                                    }
                                }
                              }
                            }
                            if($icount  >0 || $ucount >0){
                              if($studentcount ==$icount || $studentcount==$ucount){
                                $uploadstatus=1;
                                $msg='CAT Marks Uploaded Successfully';
                              }else{
                                $uploadstatus=2;
                                $msg='CAT Marks Partially Uploaded';
                              }
                              $result=true;
                            }else{
                              $result=false;
                              $uploadstatus=0;
                              $msg='Sorry! File upload failed';
                            }
                          }else{
                            $result=false;
                            $uploadstatus=0;
                            $msg='This is not valid CSV file format';
                          }
                        } else {
                            if ($subcode=='UGE1177' ||$subcode=='UGE2177' || $subcode=='UGE3176') {
                              if($noofcol==12){
                              while($data = fgetcsv($handle,1000,",")){
                                    $register_no=null;
                                    $A1=$A2=$A3=$A4=$B5=$B6=null;
                                    $attendance=$attper=$gtotal=$gtotalto15=$gtotalto100=$res=null;
                                    $MA1=$MA2=$MA3=$MA4=$MB5=$MB6=$MB=0;
                                    $register_no=str_replace("'", "", trim($data[3]));
                                    $A1         =trim($data[5]);
                                    $A2         =trim($data[6]);
                                    $A3         =trim($data[7]);
                                    $A4         =trim($data[8]);
                                    $B5         =trim($data[9]);
                                    $B6         =trim($data[10]);
                                    $attendance =trim($data[11]);
                                    if($A1 >15)
                                    {
                                      $error='Q.No 1(in Part A) mark should be less than or equal to 15 in csv file to the register number :'.$register_no;
                                      break;
                                    }
                                    if($A2 >15)
                                    {
                                      $error='Q.No 2(in Part A) mark should be less than or equal to 15 in csv file to the register number :'.$register_no;
                                      break;
                                    }
                                    if($A3 >15)
                                    {
                                      $error='Q.No 3(in Part A) mark should be less than or equal to 15 in csv file to the register number :'.$register_no;
                                      break;
                                    }
                                    if($A4 >15)
                                    {
                                      $error='Q.No 4(in Part A) mark should be less than or equal to 15 in csv file to the register number :'.$register_no;
                                      break;
                                    }
                                    if($B5 >20)
                                    {
                                      $error='Q.No 1(in Part B) mark should be less than or equal to 15 in csv file to the register number :'.$register_no;
                                      break;
                                    }
                                    if($B6 >20)
                                    {
                                      $error='Q.No 2(in Part B) mark should be less than or equal to 15 in csv file to the register number :'.$register_no;
                                      break;
                                    }
                                    if ($total_att < $attendance)
                                    {
                                        $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                        break;
                                    }
                                    $A1=='' ? $MA1= 0 : $MA1=$A1;
                                    $A2=='' ? $MA2= 0 : $MA2=$A2;
                                    $A3=='' ? $MA3= 0 : $MA3=$A3;
                                    $A4=='' ? $MA4= 0 : $MA4=$A4;
                                    $B5=='' ? $MB5= 0 : $MB5=$B5;
                                    $B6=='' ? $MB6= 0 : $MB6=$B6;
                                    if ($MA1 > $MA2) {
                                        $MA1 = $MA1;
                                    } else {
                                        $MA1 = $MA2 ;
                                    }
                                    if ($MA3 > $MA4) {
                                        $MA2 = $MA3;
                                    } else {
                                        $MA2 = $MA4 ;
                                    }
                                    if ($MB5 > $MB6) {
                                        $MB = $MB5;
                                    } else {
                                        $MB = $MB6 ;
                                    }
                                    $gtotal      =$MA1 + $MA2  + $MB;
                                    $gtotalto100 =round(($gtotal / 50) * 100);
                                    $gtotalto15  =round(($gtotal / 50) * 15);
                                    if ($attendance != '' && $attendance >=0 && $total_att >0) {
                                        $attper=round(($attendance / $total_att) * 100);
                                    }
                                    if (!is_numeric($A1)) {
                                        $A1=null;
                                    }
                                    if (!is_numeric($A2)) {
                                        $A2=null;
                                    }
                                    if (!is_numeric($A3)) {
                                        $A3=null;
                                    }
                                    if (!is_numeric($A4)) {
                                        $A4=null;
                                    }
                                    if (!is_numeric($B5)) {
                                        $B5=null;
                                    }
                                    if (!is_numeric($B6)) {
                                        $B6=null;
                                    }
                                    if ($A1==''&& $A2=='' && $A3=='' && $A4=='' && $B5 =='' && $B6=='') {
                                        $gtotal=null;
                                        $gtotalto100=null;
                                        $gtotalto15=null;
                                    }
                                    if (!is_numeric($attendance)) {
                                        $attendance=null;
                                    }
                                    if (!is_numeric($attper)) {
                                        $attper=null;
                                    }
                                    $cycle=date('Y-m-d', strtotime($cycle));
                                    if ($A1==-1&& $A2==-1 && $A3==-1 && $A4==-1 && $B5 ==-1 && $B6==-1) {
                                        $gtotal='AB';
                                        $gtotalto100=-1;
                                        $gtotalto15=-1;
                                    }
                                    if($attendance ==NULL && $gtotal ==NULL){
                                        $ecount++;
                                      }
                                      if(isset($attendance) && isset($gtotal)){
                                      $res=$this->SM->upload_cat_marks_eg($register_no,$subcode, $markid, $staffid, $cat, $A1, $A2, $A3, $A4, $B5, $B6, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle,$noofstaff);
                                              if ($res['result']==true) {
                                        if ($res['status']==1) {
                                            $icount++;
                                        } elseif ($res['status']==2) {
                                            $ucount++;
                                        }
                                    }
                                  }
                                }
                                if($icount  >0 || $ucount >0){
                                  if($studentcount ==$icount || $studentcount==$ucount){
                                    $uploadstatus=1;
                                    $msg='CAT Marks Uploaded Successfully';
                                  }else{
                                    $uploadstatus=2;
                                    $msg='CAT Marks Partially Uploaded';
                                  }
                                  $result=true;
                                }else{
                                  $result=false;
                                  $uploadstatus=0;
                                  $msg='Sorry! File upload failed';
                                }
                              }else{
                                $result=false;
                                $uploadstatus=0;
                                $msg='This is not valid CSV file format';
                              }
                            } else {
                                if ($regulation==2018) {
                                  if($noofcol==26){
                                  while($data = fgetcsv($handle,1000,",")){
                                        $register_no='';
                                        $A1=$A2=$A3=$A4=$A5=$A6=$B7A=$B7B=$B8A=$B8B=$B9A=$B9B=$C10A=$C10B=$C11A=$C11B=$C12A=$C12B=$C13A=$C13B='';
                                        $attendance=$attper=$gtotal=$gtotalto15=$gtotalto100=$res=null;
                                        $MA1=$MA2=$MA3=$MA4=$MA5=$MA6=$MB7A=$MB7B=$MB8A=$MB8B=$MB9A=$MB9B=$MC10A=$MC10B=$MC11A=$MC11B=$MC12A=$MC12B=$MC13A=$MC13B='';
                                        $MB7=$MB8=$MB9=$MC10=$MC11=$MC12=$MC13=$MC1=$MC2=0;
                                        $register_no=str_replace("'", "", trim($data[3]));
                                        $A1         =trim($data[5]);
                                        $A2         =trim($data[6]);
                                        $A3         =trim($data[7]);
                                        $A4         =trim($data[8]);
                                        $A5         =trim($data[9]);
                                        $A6         =trim($data[10]);
                                        $B7A        =trim($data[11]);
                                        $B7B        =trim($data[12]);
                                        $B8A        =trim($data[13]);
                                        $B8B        =trim($data[14]);
                                        $B9A        =trim($data[15]);
                                        $B9B        =trim($data[16]);
                                        $C10A       =trim($data[17]);
                                        $C10B       =trim($data[18]);
                                        $C11A       =trim($data[19]);
                                        $C11B       =trim($data[20]);
                                        $C12A       =trim($data[21]);
                                        $C12B       =trim($data[22]);
                                        $C13A       =trim($data[23]);
                                        $C13B       =trim($data[24]);
                                        $attendance =trim($data[25]);
                                        if($A1 >2)
                                        {
                                          $error='Q.No 1(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A2 >2)
                                        {
                                          $error='Q.No 2(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A3 >2)
                                        {
                                          $error='Q.No 3(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A4 >2)
                                        {
                                          $error='Q.No 4(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }  if($A5 >2)
                                        {
                                            $error='Q.No 5(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                            break;
                                        }
                                        if($A6 >2)
                                        {
                                            $error='Q.No 6(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                            break;
                                        }
                                        if($B7A >6)
                                        {
                                          $error='Q.No 7A(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B7B >6)
                                        {
                                          $error='Q.No 7B(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B8A >6)
                                        {
                                          $error='Q.No 8A(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B8B >6)
                                        {
                                          $error='Q.No 8B(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B9A >6)
                                        {
                                          $error='Q.No 9A(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B9B >6)
                                        {
                                          $error='Q.No 9B(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C10A >10)
                                        {
                                          $error='Q.No 10A(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C10B >10)
                                        {
                                          $error='Q.No 10B(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C11A >10)
                                        {
                                          $error='Q.No 11A(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C11B >10)
                                        {
                                          $error='Q.No 11B(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C12A >10)
                                        {
                                          $error='Q.No 12A(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C12B >10)
                                        {
                                          $error='Q.No 12B(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C13A >10)
                                        {
                                          $error='Q.No 13A(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C13B >10)
                                        {
                                          $error='Q.No 13B(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($total_att < $attendance)
                                        {
                                            $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                            break;
                                        }
                                        if ($C10A=='') {
                                            $MC10A= 0;
                                        }
                                        if ($C10B=='') {
                                            $MC10B= 0;
                                        }
                                        if ($C11A=='') {
                                            $MC11A= 0;
                                        }
                                        if ($C11B=='') {
                                            $MC11B= 0;
                                        }
                                        if ($C12A=='') {
                                            $MC12A= 0;
                                        }
                                        if ($C12B=='') {
                                            $MC12B= 0;
                                        }
                                        if ($C13A=='') {
                                            $MC13A= 0;
                                        }
                                        if ($C13B=='') {
                                            $MC13B= 0;
                                        }
                                        $A1 =='' ? $MA1 = 0 : $MA1 = $A1;
                                        $A2 =='' ? $MA2 = 0 : $MA2 = $A2;
                                        $A3 =='' ? $MA3 = 0 : $MA3 = $A3;
                                        $A4 =='' ? $MA4 = 0 : $MA4 = $A4;
                                        $A5 =='' ? $MA5 = 0 : $MA5 = $A5;
                                        $A6 =='' ? $MA6 = 0 : $MA6 = $A6;
                                        $B7A=='' ? $MB7A= 0 : $MB7A=$B7A;
                                        $B7B=='' ? $MB7B= 0 : $MB7B=$B7B;
                                        $B8A=='' ? $MB8A= 0 : $MB8A=$B8A;
                                        $B8B=='' ? $MB8B= 0 : $MB8B=$B8B;
                                        $B9A=='' ? $MB9A= 0 : $MB9A=$B9A;
                                        $B9B=='' ? $MB9B= 0 : $MB9B=$B9B;
                                        $C10A =='' ? $MC10A = 0 : $MC10A = $C10A;
                                        $C10B =='' ? $MC10B = 0 : $MC10B = $C10B;
                                        $C11A =='' ? $MC11A = 0 : $MC11A = $C11A;
                                        $C11B =='' ? $MC11B = 0 : $MC11B = $C11B;
                                        $C12A =='' ? $MC12A = 0 : $MC12A = $C12A;
                                        $C12B =='' ? $MC12B = 0 : $MC12B = $C12B;
                                        $C13A =='' ? $MC13A = 0 : $MC13A = $C13A;
                                        $C13B =='' ? $MC13B = 0 : $MC13B = $C13B;
                                        $MC10=$MC10A + $MC10B;
                                        $MC11=$MC11A + $MC11B;
                                        $MC12=$MC12A + $MC12B;
                                        $MC13=$MC13A + $MC13B;
                                        $MB7 =$MB7A + $MB7B;
                                        $MB8 =$MB8A + $MB8B;
                                        $MB9 =$MB9A + $MB9B;
                                        if($MB7 >6){
                                          if($MB7A > $MB7B ){
                                            $MB7=$MB7A;
                                          }else if($MB7B > $MB7A){
                                            $MB7=$MB7B;
                                          }else {
                                            $MB7=$MB7A;
                                          }
                                        }
                                        if($MB8 >6){
                                        if($MB8A > $MB8B ){
                                          $MB8=$MB8A;
                                        }else if($MB8B > $MB8A){
                                          $MB8=$MB8B;
                                        }else {
                                          $MB8=$MB8A;
                                        }
                                      }
                                       if($MB9 >6){
                                         if($MB9A > $MB9B ){
                                           $MB9=$MB9A;
                                         }else if($MB9B > $MB9A){
                                           $MB9=$MB9B;
                                         }else {
                                           $MB9=$MB9A;
                                         }
                                       }
                                        if ($MC10 > $MC11) {
                                            $MC1= $MC10;
                                        } elseif ($MC10 < $MC11) {
                                            $MC1= $MC11;
                                        } else {
                                            $MC1=$MC10;
                                        }
                                        if ($MC12 > $MC13) {
                                            $MC2= $MC12;
                                        } elseif ($MC12 < $MC13) {
                                            $MC2= $MC13;
                                        } else {
                                            $MC2=$MC12;
                                        }
                                        //if($MA1 != -1  && $MA2 != -1  && $MA3 != -1  && $MA4 != -1  && $MA5 != -1  && $MA6 != -1  && $MB7  != -1  && $MB8 != -1  && $MB9  != -1  && $MC1 != -1  && $MC2 != -1){
                                          $gtotal= $MA1 + $MA2 + $MA3 + $MA4 + $MA5 + $MA6 + $MB7  + $MB8 + $MB9  + $MC1 + $MC2;
                                        //  echo $register_no.' '.$gtotal.' '.$MA1 .' '. $MA2 .' '. $MA3 .' '. $MA4 .' '. $MA5 .' '. $MA6 .' '. $MB7  .' '. $MB8 .' '. $MB9 .' '. $MC1 .' '. $MC2.'</br>';
                                      //  }
                                        $gtotalto100 =round(($gtotal / 50) * 100);
                                        $gtotalto15  =round(($gtotal / 50) * 15);
                                        if ($attendance != '' && $attendance >=0 && $total_att >0) {
                                            $attper=round(($attendance / $total_att) * 100);
                                        }
                                        if (!is_numeric($A1)) {
                                            $A1=null;
                                        }
                                        if (!is_numeric($A2)) {
                                            $A2=null;
                                        }
                                        if (!is_numeric($A3)) {
                                            $A3=null;
                                        }
                                        if (!is_numeric($A4)) {
                                            $A4=null;
                                        }
                                        if (!is_numeric($A5)) {
                                            $A5=null;
                                        }
                                        if (!is_numeric($A6)) {
                                            $A6=null;
                                        }
                                        if (!is_numeric($B7A)) {
                                            $B7A=null;
                                        }
                                        if (!is_numeric($B7B)) {
                                            $B7B=null;
                                        }
                                        if (!is_numeric($B8A)) {
                                            $B8A=null;
                                        }
                                        if (!is_numeric($B8B)) {
                                            $B8B=null;
                                        }
                                        if (!is_numeric($B9A)) {
                                            $B9A=null;
                                        }
                                        if (!is_numeric($B9B)) {
                                            $B9B=null;
                                        }
                                        if (!is_numeric($C10A)) {
                                            $C10A=null;
                                        }
                                        if (!is_numeric($C10B)) {
                                            $C10B=null;
                                        }
                                        if (!is_numeric($C11A)) {
                                            $C11A=null;
                                        }
                                        if (!is_numeric($C11B)) {
                                            $C11B=null;
                                        }
                                        if (!is_numeric($C12A)) {
                                            $C12A=null;
                                        }
                                        if (!is_numeric($C12B)) {
                                            $C12B=null;
                                        }
                                        if (!is_numeric($C13A)) {
                                            $C13A=null;
                                        }
                                        if (!is_numeric($C13B)) {
                                            $C13B=null;
                                        }
                                        if ($A1==''&& $A2=='' && $A3=='' && $A4=='' && $A5 =='' && $A6=='' && $B7A=='' && $B7B=='' && $B8A=='' && $B8B=='' && $B9A=='' && $B9B=='' && $C10A=='' && $C10B=='' && $C11A=='' && $C11B==''&& $C12A=='' && $C12B=='' && $C13A=='' && $C13B=='') {
                                            $gtotal=null;
                                            $gtotalto100=null;
                                            $gtotalto15=null;
                                        }
                                        if (!is_numeric($attendance)) {
                                            $attendance=null;
                                        }
                                        if (!is_numeric($attper)) {
                                            $attper=null;
                                        }
                                        $cycle=date('Y-m-d', strtotime($cycle));
                                        if ($A1==-1&& $A2==-1 && $A3==-1 && $A4==-1 && $A5 ==-1&& $A6==-1 && $B7A==-1 && $B7B==-1 && $B8A==-1 && $B8B==-1 && $B9A==-1 &&
                                                                         $B9B==-1 && $C10A==-1 && $C10B==-1 && $C11A==-1 && $C11B==-1&& $C12A==-1 && $C12B==-1 && $C13A==-1 && $C13B==-1) {
                                            $gtotal='AB';
                                            $gtotalto100=-1;
                                            $gtotalto15=-1;
                                        }
                                        if($attendance ==NULL && $gtotal ==NULL){
                                            $ecount++;
                                          }
                                         if(isset($attendance) && isset($gtotal)){
                                        $res=$this->SM->upload_cat_marks_r2018($register_no, $subcode,$markid, $staffid, $cat, $A1, $A2, $A3, $A4, $A5, $A6, $B7A, $B7B, $B8A, $B8B, $B9A, $B9B, $C10A, $C10B, $C11A, $C11B, $C12A, $C12B, $C13A, $C13B, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle,$noofstaff);
                                        if ($res['result']==true) {
                                            if ($res['status']==1) {
                                                $icount++;
                                            } elseif ($res['status']==2) {
                                                $ucount++;
                                            }
                                        }
                                      }
                                    }
                                    if($icount  >0 || $ucount >0){
                                      if($studentcount ==$icount || $studentcount==$ucount){
                                        $uploadstatus=1;
                                        $msg='CAT Marks Uploaded Successfully';
                                      }else{
                                        $uploadstatus=2;
                                        $msg='CAT Marks Partially Uploaded';
                                      }
                                      $result=true;
                                    }else{
                                      $result=false;
                                      $uploadstatus=0;
                                      $msg='Sorry! File upload failed';
                                    }
                                  }else{
                                    $result=false;
                                    $uploadstatus=0;
                                    $msg='This is not valid CSV file format';
                                  }
                                } elseif ($regulation >= 2021 && $regulation <= 2023) {
                                    //$sdata=array();
                                    // $j=0;
                                    // echo $noofcol;
                                    if($noofcol==21){
                                  while($data = fgetcsv($handle,1000,",")){
                                        $register_no='';
                                        $A1=$A2=$A3=$A4=$B5=$B6=$B7=$C8A=$C8B=$C9A=$C9B=$C10A=$C10B=$C11A=$C11B='';
                                        $attendance=$attper=$gtotal=$gtotalto15=$gtotalto100=$res=null;
                                        $MA1=$MA2=$MA3=$MA4=$MB5=$MB6=$MB7=$MC8A=$MC8B=$MC9A=$MC9B=$MC10A=$MC10B=$MC11A=$MC11B='';
                                        $MC8=$MC9=$MC10=$MC11=$MC1=$MC2=0;
                                        $register_no=str_replace("'", "", trim($data[3]));
                                        $A1         =trim($data[5]);
                                        $A2         =trim($data[6]);
                                        $A3         =trim($data[7]);
                                        $A4         =trim($data[8]);
                                        $B5         =trim($data[9]);
                                        $B6         =trim($data[10]);
                                        $B7         =trim($data[11]);
                                        $C8A        =trim($data[12]);
                                        $C8B        =trim($data[13]);
                                        $C9A        =trim($data[14]);
                                        $C9B        =trim($data[15]);
                                        $C10A       =trim($data[16]);
                                        $C10B       =trim($data[17]);
                                        $C11A       =trim($data[18]);
                                        $C11B       =trim($data[19]);
                                        $attendance =trim($data[20]);
                                        if($A1 >2)
                                        {
                                          $error='Q.No 1(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A2 >2)
                                        {
                                          $error='Q.No 2(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A3 >2)
                                        {
                                          $error='Q.No 3(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A4 >2)
                                        {
                                          $error='Q.No 4(in Part A) mark should be less than or equal to 2 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B5 >6)
                                        {
                                          $error='Q.No 5(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B6 >6)
                                        {
                                          $error='Q.No 6(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B7 >6)
                                        {
                                          $error='Q.No 7(in Part B) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C8A >12)
                                        {
                                          $error='Q.No 8A(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C8B >12)
                                        {
                                          $error='Q.No 8B(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C9A >12)
                                        {
                                          $error='Q.No 9A(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C9B >12)
                                        {
                                          $error='Q.No 9B(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C10A >12)
                                        {
                                          $error='Q.No 10A(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C10B >12)
                                        {
                                          $error='Q.No 10B(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C11A >12)
                                        {
                                          $error='Q.No 11A(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C11B >12)
                                        {
                                          $error='Q.No 11B(in Part C) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($total_att < $attendance)
                                        {
                                            $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                            break;
                                        }
                                        $A1 =='' ? $MA1 = 0 : $MA1 = $A1;
                                        $A2 =='' ? $MA2 = 0 : $MA2 = $A2;
                                        $A3 =='' ? $MA3 = 0 : $MA3 = $A3;
                                        $A4 =='' ? $MA4 = 0 : $MA4 = $A4;
                                        $B5 =='' ? $MB5 = 0 : $MB5 = $B5;
                                        $B6 =='' ? $MB6 = 0 : $MB6 = $B6;
                                        $B7 =='' ? $MB7 = 0 : $MB7 = $B7;
                                        $C8A =='' ? $MC8A  = 0 : $MC8A  = $C8A;
                                        $C8B =='' ? $MC8B  = 0 : $MC8B  = $C8B;
                                        $C9A =='' ? $MC9A  = 0 : $MC9A  = $C9A;
                                        $C9B =='' ? $MC9B  = 0 : $MC9B  = $C9B;
                                        $C10A =='' ? $MC10A = 0 : $MC10A = $C10A;
                                        $C10B =='' ? $MC10B = 0 : $MC10B = $C10B;
                                        $C11A =='' ? $MC11A = 0 : $MC11A = $C11A;
                                        $C11B =='' ? $MC11B = 0 : $MC11B = $C11B;
                                        $MC8=$MC8A + $MC8B;
                                        $MC9=$MC9A + $MC9B;
                                        $MC10=$MC10A + $MC10B;
                                        $MC11=$MC11A + $MC11B;


                                        if($MC8 >12)
                                        {
                                          $error='Sum of C8A and C8B is '.$MC8.' (in Part C) and it should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($MC9 >12)
                                        {
                                          $error='Sum of C9A and C9B is '.$MC9.' (in Part C) and it should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($MC10 >12)
                                        {
                                          $error='Sum of C10A and C10B is '.$MC10.' (in Part C) and it should be less than or equal to 12 in csv file to the register number :'.$register_no;

                                          break;
                                        }
                                        if($MC11 >12)
                                        {
                                          $error='Sum of C11A and C11B is '.$MC11.' (in Part C) and it should be less than or equal to 12 in csv file to the register number :'.$register_no;

                                          break;
                                        }
                                        if($total_att < $attendance)
                                        {
                                            $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                            break;
                                        }
                                        if ($MC8 > $MC9) {
                                            $MC1= $MC8;
                                        } elseif ($MC8 < $MC9) {
                                            $MC1= $MC9;
                                        } else {
                                            $MC1=$MC8;
                                        }
                                        if ($MC10 > $MC11) {
                                            $MC2= $MC10;
                                        } elseif ($MC10 < $MC11) {
                                            $MC2= $MC11;
                                        } else {
                                            $MC2=$MC10;
                                        }
                                        $gtotal      =$MA1 + $MA2 + $MA3 + $MA4 + $MB5 + $MB6 +  $MB7 + $MC1 + $MC2;
                                        $gtotalto100 =round(($gtotal / 50) * 100);
                                        $gtotalto15  =round(($gtotal / 50) * 15);
                                        if ($attendance != '' && $attendance >=0 && $total_att >0) {
                                            $attper=round(($attendance / $total_att) * 100);
                                        }
                                        if (!is_numeric($A1)) {
                                            $A1=null;
                                        }
                                        if (!is_numeric($A2)) {
                                            $A2=null;
                                        }
                                        if (!is_numeric($A3)) {
                                            $A3=null;
                                        }
                                        if (!is_numeric($A4)) {
                                            $A4=null;
                                        }
                                        if (!is_numeric($B5)) {
                                            $B5=null;
                                        }
                                        if (!is_numeric($B6)) {
                                            $B6=null;
                                        }
                                        if (!is_numeric($B7)) {
                                            $B7=null;
                                        }
                                        if (!is_numeric($C8A)) {
                                            $C8A=null;
                                        }
                                        if (!is_numeric($C8B)) {
                                            $C8B=null;
                                        }
                                        if (!is_numeric($C9A)) {
                                            $C9A=null;
                                        }
                                        if (!is_numeric($C9B)) {
                                            $C9B=null;
                                        }
                                        if (!is_numeric($C10A)) {
                                            $C10A=null;
                                        }
                                        if (!is_numeric($C10B)) {
                                            $C10B=null;
                                        }
                                        if (!is_numeric($C11A)) {
                                            $C11A=null;
                                        }
                                        if (!is_numeric($C11B)) {
                                            $C11B=null;
                                        }
                                        if ($A1==''&& $A2=='' && $A3=='' && $A4=='' && $B5 =='' && $B6=='' && $B7=='' && $C8A=='' && $C8B=='' && $C9A=='' && $C9B=='' && $C10A=='' && $C10B=='' && $C11A=='' && $C11B=='') {
                                            $gtotal=null;
                                            $gtotalto100=null;
                                            $gtotalto15=null;
                                        }
                                        if (!is_numeric($attendance)) {
                                            $attendance=null;
                                        }
                                        if (!is_numeric($attper)) {
                                            $attper=null;
                                        }
                                        $cycle=date('Y-m-d', strtotime($cycle));
                                        if ($A1 == -1 && $A2 == -1 && $A3 == -1 && $A4 == -1 && $B5 == -1 && $B6 == -1 && $B7 == -1 && $C8A == -1 && $C8B == -1 &&
                                                                                    $C9A == -1 && $C9B == -1 && $C10A == -1 && $C10B == -1 && $C11A == -1 && $C11B == -1) {
                                            $gtotal='AB';
                                            $gtotalto100=-1;
                                            $gtotalto15=-1;
                                        }
                                        if($attendance ==NULL && $gtotal ==NULL){
                                            $ecount++;
                                          }
                                        if(isset($attendance) && isset($gtotal)){
                                          //echo $register_no.' '.$gtotal.' '.$attendance.'</br>';
                                          $res=$this->SM->upload_cat_marks_r2021($register_no,$subcode, $markid, $staffid, $cat, $A1, $A2, $A3, $A4, $B5, $B6, $B7, $C8A, $C8B, $C9A, $C9B, $C10A, $C10B, $C11A, $C11B, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle,$noofstaff);
                                          if ($res['result']==true) {
                                              if ($res['status']==1) {
                                                  $icount++;
                                              } elseif ($res['status']==2) {
                                                  $ucount++;
                                              }
                                          }
                                        //  echo $register_no.' t-'.$gtotal.' a-'.$attendance.' i-'.$icount.' u-'.$ucount.'</br>';
                                        }
                                        //
                                                          // $sdata[$j]['register_no'] = $register_no
                                                        // $sdata[$j]['markid'] = $markid
                                                        // $sdata[$j]['staffid'] = $staffid;
                                                                        // $sdata[$j]['cat'] = $cat;
                                                                        //
                                                                        // $sdata[$j]['A1'] = $A1;
                                                        // $sdata[$j]['A2'] = $A2;
                                                        // $sdata[$j]['A3'] = $A3;
                                                        // $sdata[$j]['A4'] = $A4;
                                                                        //
                                                                        // $sdata[$j]['B5'] = $B5;
                                                        // $sdata[$j]['B6'] = $B6;
                                                        // $sdata[$j]['B7'] = $B7;
                                                                        //
                                                                        // $sdata[$j]['C8A'] = $C8A;
                                                                        // $sdata[$j]['C8B'] = $C8B;
                                                                        // $sdata[$j]['C9A'] = $C9A;
                                                                        // $sdata[$j]['C9B'] = $C9B;
                                                                        // $sdata[$j]['C10A'] = $C10A;
                                                                        // $sdata[$j]['C10B'] = $C10B;
                                                                        // $sdata[$j]['C11A'] = $C11A;
                                                                        // $sdata[$j]['C11B'] = $C11B;
                                                                        //
                                                                        // $sdata[$j]['gtotal'] = $gtotal;
                                                                        // $sdata[$j]['gtotalto100'] = $gtotalto100;
                                                                        // $sdata[$j]['gtotalto15'] = $gtotalto15;
                                                                        // $sdata[$j]['attendance'] = $attendance;
                                                                        // $sdata[$j]['attper'] = $attper;
                                                                      // $sdata[$j]['cycle'] = $cycle;
                                                                        // $sdata[$j]['remarks'] = NULL;
                                                                        // $sdata[$j]['modified_time'] =>date("Y-m-d h:i:sa");
                                                                        // $j++;
                                    }
                                    if($icount  >0 || $ucount >0){
                                      if($studentcount ==$icount || $studentcount==$ucount){
                                        $uploadstatus=1;
                                        $msg='CAT Marks Uploaded Successfully';
                                      }else{
                                        $uploadstatus=2;
                                        $msg='CAT Marks Partially Uploaded';
                                      }
                                      $result=true;
                                    }else{
                                      $result=false;
                                      $uploadstatus=0;
                                      $msg='Sorry! File upload failed';
                                    }
                                  }else{
                                    $result=false;
                                    $uploadstatus=0;
                                    $msg='This is not valid CSV file format';
                                  }
                                    // if(sizeof($sdata) > 0){
                                                     //
                           //    $this->db->insert_batch('internal_marks_R2021', $sdata);
                                                     // }
                                }else if($regulation >= 2024){
                                   //$sdata=array();
                                    // $j=0;
                                   // echo $noofcol;
                                    if($noofcol==15){
                                  while($data = fgetcsv($handle,1000,",")){
                                        $register_no='';
                                        $A1=$A2=$A3=$B4A=$B4B=$B5A=$B5B=$C6A=$C6B='';
                                        $attendance=$attper=$gtotal=$gtotalto15=$gtotalto100=$res=null;
                                        $MA1=$MA2=$MA3=$MB4A=$MB4B=$MB5A=$MB5B=$MC6A=$MC6B='';
                                        $MB4=$MB5=$MC6=0;
                                        $register_no=str_replace("'", "", trim($data[3]));
                                        $A1         =trim($data[5]);
                                        $A2         =trim($data[6]);
                                        $A3         =trim($data[7]);
                                        $B4A         =trim($data[8]);
                                        $B4B         =trim($data[9]);
                                        $B5A         =trim($data[10]);
                                        $B5B         =trim($data[11]);
                                        $C6A        =trim($data[12]);
                                        $C6B        =trim($data[13]);
                                        $attendance =trim($data[14]);
                                        if($A1 >6)
                                        {
                                          $error='Q.No 1(in Part A) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A2 >6)
                                        {
                                          $error='Q.No 2(in Part A) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($A3 >6)
                                        {
                                          $error='Q.No 3(in Part A) mark should be less than or equal to 6 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B4A >12)
                                        {
                                          $error='Q.No 4A(in Part B) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B4B >12)
                                        {
                                          $error='Q.No 4B(in Part B) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B5A >12)
                                        {
                                          $error='Q.No 5A(in Part B) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($B5B >12)
                                        {
                                          $error='Q.No 5B(in Part B) mark should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C6A >10)
                                        {
                                          $error='Q.No 6A(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($C6B >10)
                                        {
                                          $error='Q.No 6B(in Part C) mark should be less than or equal to 10 in csv file to the register number :'.$register_no;
                                          break;
                                        }

                                        if($total_att < $attendance)
                                        {
                                            $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                            break;
                                        }
                                        $A1 =='' ? $MA1 = 0 : $MA1 = $A1;
                                        $A2 =='' ? $MA2 = 0 : $MA2 = $A2;
                                        $A3 =='' ? $MA3 = 0 : $MA3 = $A3;
                                        $B4A =='' ? $MB4A = 0 : $MB4A = $B4A;
                                        $B4B =='' ? $MB4B = 0 : $MB4B = $B4B;
                                        $B5A =='' ? $MB5A = 0 : $MB5A = $B5A;
                                        $B5B =='' ? $MB5B = 0 : $MB5B = $B5B;
                                        $C6A =='' ? $MC6A  = 0 : $MC6A  = $C6A;
                                        $C6B =='' ? $MC6B  = 0 : $MC6B  = $C6B;

                                        $MB4=$MB4A + $MB4B;
                                        $MB5=$MB5A + $MB5B;
                                        $MC6=$MC6A + $MC6B;



                                        if($MB4 >12)
                                        {
                                          $error='Sum of C4A and C4B is '.$MB4.' (in Part B) and it should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($MB5 >12)
                                        {
                                          $error='Sum of C5A and C5B is '.$MB5.' (in Part B) and it should be less than or equal to 12 in csv file to the register number :'.$register_no;
                                          break;
                                        }
                                        if($MC6 >10)
                                        {
                                          $error='Sum of C6A and C6B is '.$MC6.' (in Part C) and it should be less than or equal to 10 in csv file to the register number :'.$register_no;

                                          break;
                                        }

                                        if($total_att < $attendance)
                                        {
                                            $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                            break;
                                        }

                                        if ($MB4 > $MB5) {
                                            $MB1= $MB4;
                                        } elseif ($MB4 < $MB5) {
                                            $MB1= $MB5;
                                        } else {
                                            $MB1=$MB4;
                                        }

                                        $gtotal      =$MA1 + $MA2 + $MA3 +  $MB1 + $MC6;
                                        $gtotalto100 =round(($gtotal / 40) * 100);
                                        $gtotalto15  =round(($gtotal / 40) * 15);
                                        if ($attendance != '' && $attendance >=0 && $total_att >0) {
                                            $attper=round(($attendance / $total_att) * 100);
                                        }
                                        if (!is_numeric($A1)) {
                                            $A1=null;
                                        }
                                        if (!is_numeric($A2)) {
                                            $A2=null;
                                        }
                                        if (!is_numeric($A3)) {
                                            $A3=null;
                                        }

                                        if (!is_numeric($B4A)) {
                                            $B4A=null;
                                        }
                                        if (!is_numeric($B4B)) {
                                            $B4B=null;
                                        }
                                        if (!is_numeric($B5A)) {
                                            $B5A=null;
                                        }
                                        if (!is_numeric($C6A)) {
                                            $C6A=null;
                                        }
                                        if (!is_numeric($C6B)) {
                                            $C6B=null;
                                        }

                                        if ($A1=='' && $A2=='' && $A3=='' && $B4A=='' && $B4B =='' && $B5A=='' && $B5B=='' && $C6A=='' && $C6B=='') {
                                            $gtotal=null;
                                            $gtotalto100=null;
                                            $gtotalto15=null;
                                        }
                                        if (!is_numeric($attendance)) {
                                            $attendance=null;
                                        }
                                        if (!is_numeric($attper)) {
                                            $attper=null;
                                        }
                                        $cycle=date('Y-m-d', strtotime($cycle));
                                        if ($A1 == -1 && $A2 == -1 && $A3 == -1  && $B4A == -1 && $B4B == -1 && $B5A == -1 && $B5B == -1 && $C6A == -1 && $C6B == -1) {
                                            $gtotal='AB';
                                            $gtotalto100=-1;
                                            $gtotalto15=-1;
                                        }
                                        if($attendance ==NULL && $gtotal ==NULL){
                                            $ecount++;
                                          }
                                        if(isset($attendance) && isset($gtotal)){
                                          //echo $register_no.' '.$gtotal.' '.$attendance.'</br>';
                                          $res=$this->SM->upload_cat_marks_r2025($register_no,$subcode, $markid, $staffid, $cat, $A1, $A2, $A3, $B4A, $B4B, $B5A, $B5B, $C6A, $C6B, $gtotal, $gtotalto100, $gtotalto15, $attendance, $attper, $cycle,$noofstaff);
                                          if ($res['result']==true) {
                                              if ($res['status']==1) {
                                                  $icount++;
                                              } elseif ($res['status']==2) {
                                                  $ucount++;
                                              }
                                          }
                                        //  echo $register_no.' t-'.$gtotal.' a-'.$attendance.' i-'.$icount.' u-'.$ucount.'</br>';
                                        }
                                        //
                                     }
                                    if($icount  >0 || $ucount >0){
                                      if($studentcount ==$icount || $studentcount==$ucount){
                                        $uploadstatus=1;
                                        $msg='CAT Marks Uploaded Successfully';
                                      }else{
                                        $uploadstatus=2;
                                        $msg='CAT Marks Partially Uploaded';
                                      }
                                      $result=true;
                                    }else{
                                      $result=false;
                                      $uploadstatus=0;
                                      $msg='Sorry! File upload failed';
                                    }
                                  }else{
                                    $result=false;
                                    $uploadstatus=0;
                                    $msg='This is not valid CSV file format';
                                  }

                                }
                            }//check regulation R2021 or R2018
                        }// check UGE2177 or UGE1177
                    }// check csv or not  loop end
                }// check file name exist  loop end
                 else {
                    $result=false;
                    $uploadstatus=0;
                    $msg='Sorry! File not found';
                }
              }else{
                $result=false;
                $uploadstatus=0;
                $msg='Sorry! Uploaded Failed.Because CAT marks uploading  process already locked.';
              }// check locked status loop end
            } else {
                $result=false;
                $uploadstatus=0;
                $msg='Please enter absent details,total attendance, knowldege level, course cutcome, performance indicator first';
            }// check attendance exist loop end
          //  $rrr=array('result'=>$result,'uploadstatus'=>$uploadstatus,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount,'ecount'=>$ecount,'error'=>$error);
          //  var_dump($rrr);
            echo json_encode(array('result'=>$result,'uploadstatus'=>$uploadstatus,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount,'ecount'=>$ecount,'error'=>$error));
        }// form validation loop end
    }
    public function upload_sat_marks()
    {
        $icount=$ucount=$ecount=0;
        $res=array();
        $result='';
        $msg='';
        $uploadstatus='';
        $error='';
        $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode    =$this->input->post('subject');
            $subtype    =$this->input->post('subtype');
            $staffid    =$this->session->userdata('username');
            $markid     =$this->AU->decode($this->input->post('markid'));
            $satexam     =$this->input->post('sat');
            $program    =$this->input->post('program');
            $batch      =$this->input->post('batch');
            $regulation =$this->input->post('regulation');
            $noofstaff  =$this->input->post('num_of_staffs');
            $studentcount=$this->input->post('studentcount');
            $section    =$this->input->post('section');
            $cycle      =$this->session->userdata('cycle');
            $checkatt=$this->SM->is_attendance_exist_sat($regulation, $staffid, $markid, $subcode, $satexam, $cycle);
            if ($checkatt['result']==true) {
                  $res=$this->SM->is_locked_sat($regulation,$staffid, $markid, $subcode, $satexam, $cycle);
                  if(!$res){
                if (isset($_FILES["file"]["name"])) {
                    if (strpos($_FILES['file']['name'], '.csv')===false) {
                        $uploadstatus=0;
                        $result=false;
                        $msg='Please choose valid CSV file';
                    } elseif (strpos($_FILES['file']['name'], '.csv')!==false) {
                        $filename = explode(".csv", $_FILES['file']['name']);
                        $handle = fopen($_FILES['file']['tmp_name'], "r");
                        //fgetcsv($handle,1000,",");
                        $noofcol=count(fgetcsv($handle));
                        $result=$this->SM->is_attendance_exist_sat($regulation, $staffid, $markid, $subcode, $satexam, $cycle);
                        $total_att=$result['att'];
                        $markid     =$markid;
                        $staffid    =$staffid;
                        $sat        =$satexam;
                          if($noofcol ==7){// checking no of column in csv file
                          while($data = fgetcsv($handle,1000,",")){
                                $register_no=null;
                                $attendance=$attper=$gtotal=$gtotalto15=$gtotalto100=$res=null;
                                $register_no=str_replace("'", "", trim($data[3]));
                                $gtotal     =trim($data[5]);
                                $attendance =trim($data[6]);
                                if($gtotal >100)
                                {
                                  $error='Total mark should be less than or equal to 100 in csv file to the register number :'.$register_no;
                                  break;
                                }
                                if($total_att < $attendance)
                                {
                                    $error='Attendance should be less than or equal to '.$total_att.' in csv file to the register number :'.$register_no;
                                    break;
                                }
                                if($gtotal !='' && $gtotal >= 0){
                                    $gtotalto15  =round(($gtotal / 100) * 15);
                                    $gtotalto50  =$gtotal / 100 * 50;
                               }
                                if ($attendance != '' && $attendance >=0 && $total_att >0) {
                                    $attper=round(($attendance / $total_att) * 100);
                                }
                                if ($gtotal=='') {
                                    $gtotal=null;
                                    $gtotalto15=null;
                                    $gtotalto50=null;
                                }
                                if (!is_numeric($attendance)) {
                                    $attendance=null;
                                }
                                if (!is_numeric($attper)) {
                                    $attper=null;
                                }
                                $cycle=date('Y-m-d', strtotime($cycle));
                                if ($gtotal == -1) {
                                    $gtotal=-1;
                                    $gtotalto15=-1;
                                    $gtotalto50='AB';
                                }
                                if($attendance ==NULL && $gtotal ==NULL){
                                    $ecount++;
                                  }
                                  //echo $register_no.' '.$gtotalto50.' '.$gtotal.' '.$gtotalto15.' '.$attendance.' '.$attper.'</br>';
                                  if(isset($attendance) && isset($gtotal)){
                                  $res=$this->SM->upload_sat_marks($regulation,$register_no,$subcode, $markid, $staffid, $sat, $gtotalto50,$gtotal, $gtotalto15, $attendance, $attper, $cycle,$noofstaff);
                                if ($res['result']==true) {
                                    if ($res['status']==1) {
                                        $icount++;
                                    } elseif ($res['status']==2) {
                                        $ucount++;
                                    }
                                }
                              }
                            }
                            if($icount  >0 || $ucount >0){
                              if($studentcount ==$icount || $studentcount==$ucount){
                                $uploadstatus=1;
                                $msg='CAT Marks Uploaded Successfully';
                              }else{
                                $uploadstatus=2;
                                $msg='CAT Marks Partially Uploaded';
                              }
                              $result=true;
                            }else{
                              $result=false;
                              $uploadstatus=0;
                              $msg='Sorry! File upload failed';
                            }
                          }else{
                            $result=false;
                            $uploadstatus=0;
                            $msg='This is not valid CSV file format';
                          }
                      }// check csv or not  loop end
                  }// check file name exist  loop end
                   else {
                      $result=false;
                      $uploadstatus=0;
                      $msg='Sorry! File not found';
                  }
                }else{
                  $result=false;
                  $uploadstatus=0;
                  $msg='Sorry! Uploaded Failed.Because SAT marks uploading  process already locked.';
                }// check locked status loop end
              } else {
                  $result=false;
                  $uploadstatus=0;
                  $msg='Please first enter absent details,total attendance';
              }// check attendance exist loop end
              //  $rrr=array('result'=>$result,'uploadstatus'=>$uploadstatus,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount,'ecount'=>$ecount,'error'=>$error);
              //  var_dump($rrr);
              echo json_encode(array('result'=>$result,'uploadstatus'=>$uploadstatus,'msg'=>$msg,'icount'=>$icount,'ucount'=>$ucount,'ecount'=>$ecount,'error'=>$error));
              }// form validation loop end
      }
    public function get_cat_upload_template_data()
    {
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cat', 'CAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('program', 'program', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid=$this->session->userdata('username');
            $markid = $this->AU->decode($this->input->post('id'));
            $cat=$this->input->post('cat');
            $program=$this->input->post('program');
            $section=$this->input->post('section');
            $cycle=$this->input->post('cycle');
    //  echo $markid;
            $result = $this->SM->get_cat_upload_template_data($program,$section, $markid, $staffid, $cat,$cycle);
            echo json_encode($result);
        }
    }
    public function get_sat_upload_template_data()
    {
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('sat', 'SAT', 'trim|required|xss_clean');
        $this->form_validation->set_rules('program', 'program', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid=$this->session->userdata('username');
            $markid = $this->AU->decode($this->input->post('id'));
            $sat=$this->input->post('sat');
            $program=$this->input->post('program');
            $section=$this->input->post('section');
            $cycle=$this->input->post('cycle');
          //  var_dump($this->input->post());
            $result = $this->SM->get_sat_upload_template_data($program,$section, $markid, $staffid, $sat,$cycle);
            echo json_encode($result);
        }
    }
    public function get_project_lab_upload_template_data()
    {
        $this->form_validation->set_rules('id', 'ID', 'trim|required|xss_clean');
        $this->form_validation->set_rules('program', 'program', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid=$this->session->userdata('username');
            $markid = $this->AU->decode($this->input->post('id'));
            $lab=$this->input->post('lab');
            $program=$this->input->post('program');
            $section=$this->input->post('section');
            $result = $this->SM->get_project_lab_upload_template_data($program,$section, $markid, $staffid);
            echo json_encode($result);
        }
    }
    public function upload_cat_attendance()
    {
        $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
          //var_dump($this->input->post());
            $subcode    =$this->input->post('subject');
            $staffid    =$this->session->userdata('username');
            $markid     =$this->AU->decode($this->input->post('markid'));
            $cat        =$this->input->post('cat');
            $program    =$this->input->post('program');
            $batch      =$this->input->post('batch');
            $regulation =$this->input->post('regulation');
            $num_of_staffs  =$this->input->post('num_of_staffs');
            $section    =$this->input->post('section');
            $subtype    =$this->input->post('subtype');
             $sem    =$this->input->post('semester');
            $cycle      =$this->session->userdata('cycle');
            if ($subtype=='lit1' || $subtype=='lit2' || $subtype=='lit3' || $subtype=='lit4' || $subtype=='lit5' || $subtype=='lit6' || $subtype=='lit7' || $subtype=='lit8' || $subtype=='lit9'  || $subtype=='lit10' || $subtype=='tcpc') {
                $totatt =$this->input->post('totatt_general');
                $res=$this->SM->save_attendance_general($regulation,$subcode, $markid, $staffid, $cat, $totatt);
            } else {
                if ($subcode=='UGE1177' || $subcode=='UGE2177' || $subcode=='UGE3176') {
                    $totatt =$this->input->post('totatt_eg');
                    $ka1    =$this->input->post('KA1');
                    $ka2    =$this->input->post('KA2');
                    $ka3    =$this->input->post('KA3');
                    $ka4    =$this->input->post('KA4');
                    $kb5    =$this->input->post('KB5');
                    $kb6    =$this->input->post('KB6');
                    $coa1    =$this->input->post('CA1');
                    $coa2    =$this->input->post('CA2');
                    $coa3    =$this->input->post('CA3');
                    $coa4    =$this->input->post('CA4');
                    $cob5    =$this->input->post('CB5');
                    $cob6    =$this->input->post('CB6');
                    if ($regulation >= 2021) {
                        $pia1    =$this->input->post('PA1');
                        $pia2    =$this->input->post('PA2');
                        $pia3    =$this->input->post('PA3');
                        $pia4    =$this->input->post('PA4');
                        $pib5    =$this->input->post('PB5');
                        $pib6    =$this->input->post('PB6');
                    } else {
                        $pia1    =null;
                        $pia2    =null;
                        $pia3    =null;
                        $pia4    =null;
                        $pib5    =null;
                        $pib6    =null;
                    }
                    $res=$this->SM->save_attendance_eg($regulation, $subcode,$markid, $staffid, $cat, $totatt, $ka1, $ka2, $ka3, $ka4, $kb5, $kb6, $coa1, $coa2, $coa3, $coa4, $cob5, $cob6, $pia1, $pia2, $pia3, $pia4, $pib5, $pib6);
                } else {
                    if ($regulation==2018) {
                        $totatt =$this->input->post('totatt_r2018');
                        $ka1    =$this->input->post('KA1');
                        $ka2    =$this->input->post('KA2');
                        $ka3    =$this->input->post('KA3');
                        $ka4    =$this->input->post('KA4');
                        $ka5    =$this->input->post('KA5');
                        $ka6    =$this->input->post('KA6');
                        $k7a    =$this->input->post('K7A');
                        $k7b    =$this->input->post('K7B');
                        $k8a    =$this->input->post('K8A');
                        $k8b    =$this->input->post('K8B');
                        $k9a    =$this->input->post('K9A');
                        $k9b    =$this->input->post('K9B');
                        $k10a    =$this->input->post('K10A');
                        $k10b    =$this->input->post('K10B');
                        $k11a    =$this->input->post('K11A');
                        $k11b    =$this->input->post('K11B');
                        $k12a    =$this->input->post('K12A');
                        $k12b    =$this->input->post('K12B');
                        $k13a    =$this->input->post('K13A');
                        $k13b    =$this->input->post('K13B');
                        $coa1    =$this->input->post('CA1');
                        $coa2    =$this->input->post('CA2');
                        $coa3    =$this->input->post('CA3');
                        $coa4    =$this->input->post('CA4');
                        $coa5    =$this->input->post('CA5');
                        $coa6    =$this->input->post('CA6');
                        $co7a    =$this->input->post('C7A');
                        $co7b    =$this->input->post('C7B');
                        $co8a    =$this->input->post('C8A');
                        $co8b    =$this->input->post('C8B');
                        $co9a    =$this->input->post('C9A');
                        $co9b    =$this->input->post('C9B');
                        $co10a    =$this->input->post('C10A');
                        $co10b    =$this->input->post('C10B');
                        $co11a    =$this->input->post('C11A');
                        $co11b    =$this->input->post('C11B');
                        $co12a    =$this->input->post('C12A');
                        $co12b    =$this->input->post('C12B');
                        $co13a    =$this->input->post('C13A');
                        $co13b    =$this->input->post('C13B');
                        $res=$this->SM->save_attendance_R2018(
                            $regulation,
                            $markid,
                            $staffid,
                            $cat,
                            $totatt,
                            $ka1,
                            $ka2,
                            $ka3,
                            $ka4,
                            $ka5,
                            $ka6,
                            $k7a,
                            $k7b,
                            $k8a,
                            $k8b,
                            $k9a,
                            $k9b,
                            $k10a,
                            $k10b,
                            $k11a,
                            $k11b,
                            $k12a,
                            $k12b,
                            $k13a,
                            $k13b,
                            $coa1,
                            $coa2,
                            $coa3,
                            $coa4,
                            $coa5,
                            $coa6,
                            $co7a,
                            $co7b,
                            $co8a,
                            $co8b,
                            $co9a,
                            $co9b,
                            $co10a,
                            $co10b,
                            $co11a,
                            $co11b,
                            $co12a,
                            $co12b,
                            $co13a,
                            $co13b
                        );
                    } elseif ($regulation >= 2021 && $regulation <= 2023) {
                        $totatt =$this->input->post('totatt_r2021');
                        $ka1    =$this->input->post('KA1');
                        $ka2    =$this->input->post('KA2');
                        $ka3    =$this->input->post('KA3');
                        $ka4    =$this->input->post('KA4');
                        $kb5    =$this->input->post('KB5');
                        $kb6    =$this->input->post('KB6');
                        $kb7    =$this->input->post('KB7');
                        $k8a    =$this->input->post('K8A');
                        $k8b    =$this->input->post('K8B');
                        $k9a    =$this->input->post('K9A');
                        $k9b    =$this->input->post('K9B');
                        $k10a    =$this->input->post('K10A');
                        $k10b    =$this->input->post('K10B');
                        $k11a    =$this->input->post('K11A');
                        $k11b    =$this->input->post('K11B');
                        $coa1    =$this->input->post('CA1');
                        $coa2    =$this->input->post('CA2');
                        $coa3    =$this->input->post('CA3');
                        $coa4    =$this->input->post('CA4');
                        $cob5    =$this->input->post('CB5');
                        $cob6    =$this->input->post('CB6');
                        $cob7    =$this->input->post('CB7');
                        $co8a    =$this->input->post('C8A');
                        $co8b    =$this->input->post('C8B');
                        $co9a    =$this->input->post('C9A');
                        $co9b    =$this->input->post('C9B');
                        $co10a    =$this->input->post('C10A');
                        $co10b    =$this->input->post('C10B');
                        $co11a    =$this->input->post('C11A');
                        $co11b    =$this->input->post('C11B');
                        $pia1    =$this->input->post('PA1');
                        $pia2    =$this->input->post('PA2');
                        $pia3    =$this->input->post('PA3');
                        $pia4    =$this->input->post('PA4');
                        $pib5    =$this->input->post('PB5');
                        $pib6    =$this->input->post('PB6');
                        $pib7    =$this->input->post('PB7');
                        $pi8a    =$this->input->post('P8A');
                        $pi8b    =$this->input->post('P8B');
                        $pi9a    =$this->input->post('P9A');
                        $pi9b    =$this->input->post('P9B');
                        $pi10a    =$this->input->post('P10A');
                        $pi10b    =$this->input->post('P10B');
                        $pi11a    =$this->input->post('P11A');
                        $pi11b    =$this->input->post('P11B');
                        $res=$this->SM->save_attendance_R2021(
                            $regulation,
                            $subcode,
                            $markid,
                            $staffid,
                            $cat,
                            $totatt,
                            $ka1,
                            $ka2,
                            $ka3,
                            $ka4,
                            $kb5,
                            $kb6,
                            $kb7,
                            $k8a,
                            $k8b,
                            $k9a,
                            $k9b,
                            $k10a,
                            $k10b,
                            $k11a,
                            $k11b,
                            $coa1,
                            $coa2,
                            $coa3,
                            $coa4,
                            $cob5,
                            $cob6,
                            $cob7,
                            $co8a,
                            $co8b,
                            $co9a,
                            $co9b,
                            $co10a,
                            $co10b,
                            $co11a,
                            $co11b,
                            $pia1,
                            $pia2,
                            $pia3,
                            $pia4,
                            $pib5,
                            $pib6,
                            $pib7,
                            $pi8a,
                            $pi8b,
                            $pi9a,
                            $pi9b,
                            $pi10a,
                            $pi10b,
                            $pi11a,
                            $pi11b
                        );
                    }else if($regulation==2024){
                      if($sem >=1){

                        $totatt =$this->input->post('totatt_r2025');
                        $ka1    =$this->input->post('KA1');
                        $ka2    =$this->input->post('KA2');
                        $ka3    =$this->input->post('KA3');
                        $kb4a    =$this->input->post('KB4A');
                        $kb4b    =$this->input->post('KB4B');
                        $kb5a    =$this->input->post('KB5A');
                        $kb5b    =$this->input->post('KB5B');
                        $kc6a    =$this->input->post('KC6A');
                        $kc6b    =$this->input->post('KC6B');

                        $ca1    =$this->input->post('CA1');
                        $ca2    =$this->input->post('CA2');
                        $ca3    =$this->input->post('CA3');
                        $cb4a    =$this->input->post('CB4A');
                        $cb4b    =$this->input->post('CB4B');
                        $cb5a    =$this->input->post('CB5A');
                        $cb5b    =$this->input->post('CB5B');
                        $cc6a    =$this->input->post('CC6A');
                        $cc6b    =$this->input->post('CC6B');

                        $pa1    =$this->input->post('PA1');
                        $pa2    =$this->input->post('PA2');
                        $pa3    =$this->input->post('PA3');
                        $pb4a    =$this->input->post('PB4A');
                        $pb4b    =$this->input->post('PB4B');
                        $pb5a   =$this->input->post('PB5A');
                        $pb5b   =$this->input->post('PB5B');
                        $pc6a   =$this->input->post('PC6A');
                        $pc6b    =$this->input->post('PC6B');

                        $res=$this->SM->save_attendance_R2025(
                            $regulation,
                            $subcode,
                            $markid,
                            $staffid,
                            $cat,
                            $totatt,
                            $ka1,
                            $ka2,
                            $ka3,
                            $kb4a,
                            $kb4b,
                            $kb5a,
                            $kb5b,
                            $kc6a,
                            $kc6b,
                            $ca1,
                            $ca2,
                            $ca3,
                            $cb4a,
                            $cb4b,
                            $cb5a,
                            $cb5b,
                            $cc6a,
                            $cc6b,
                            $pa1,
                            $pa2,
                            $pa3,
                            $pb4a,
                            $pb4b,
                            $pb5a,
                            $pb5b,
                            $pc6a,
                            $pc6b
                        );
                      }else{
                         $totatt =$this->input->post('totatt_r2021');
                        $ka1    =$this->input->post('KA1');
                        $ka2    =$this->input->post('KA2');
                        $ka3    =$this->input->post('KA3');
                        $ka4    =$this->input->post('KA4');
                        $kb5    =$this->input->post('KB5');
                        $kb6    =$this->input->post('KB6');
                        $kb7    =$this->input->post('KB7');
                        $k8a    =$this->input->post('K8A');
                        $k8b    =$this->input->post('K8B');
                        $k9a    =$this->input->post('K9A');
                        $k9b    =$this->input->post('K9B');
                        $k10a    =$this->input->post('K10A');
                        $k10b    =$this->input->post('K10B');
                        $k11a    =$this->input->post('K11A');
                        $k11b    =$this->input->post('K11B');
                        $coa1    =$this->input->post('CA1');
                        $coa2    =$this->input->post('CA2');
                        $coa3    =$this->input->post('CA3');
                        $coa4    =$this->input->post('CA4');
                        $cob5    =$this->input->post('CB5');
                        $cob6    =$this->input->post('CB6');
                        $cob7    =$this->input->post('CB7');
                        $co8a    =$this->input->post('C8A');
                        $co8b    =$this->input->post('C8B');
                        $co9a    =$this->input->post('C9A');
                        $co9b    =$this->input->post('C9B');
                        $co10a    =$this->input->post('C10A');
                        $co10b    =$this->input->post('C10B');
                        $co11a    =$this->input->post('C11A');
                        $co11b    =$this->input->post('C11B');
                        $pia1    =$this->input->post('PA1');
                        $pia2    =$this->input->post('PA2');
                        $pia3    =$this->input->post('PA3');
                        $pia4    =$this->input->post('PA4');
                        $pib5    =$this->input->post('PB5');
                        $pib6    =$this->input->post('PB6');
                        $pib7    =$this->input->post('PB7');
                        $pi8a    =$this->input->post('P8A');
                        $pi8b    =$this->input->post('P8B');
                        $pi9a    =$this->input->post('P9A');
                        $pi9b    =$this->input->post('P9B');
                        $pi10a    =$this->input->post('P10A');
                        $pi10b    =$this->input->post('P10B');
                        $pi11a    =$this->input->post('P11A');
                        $pi11b    =$this->input->post('P11B');
                        $res=$this->SM->save_attendance_R2021(
                            $regulation,
                            $subcode,
                            $markid,
                            $staffid,
                            $cat,
                            $totatt,
                            $ka1,
                            $ka2,
                            $ka3,
                            $ka4,
                            $kb5,
                            $kb6,
                            $kb7,
                            $k8a,
                            $k8b,
                            $k9a,
                            $k9b,
                            $k10a,
                            $k10b,
                            $k11a,
                            $k11b,
                            $coa1,
                            $coa2,
                            $coa3,
                            $coa4,
                            $cob5,
                            $cob6,
                            $cob7,
                            $co8a,
                            $co8b,
                            $co9a,
                            $co9b,
                            $co10a,
                            $co10b,
                            $co11a,
                            $co11b,
                            $pia1,
                            $pia2,
                            $pia3,
                            $pia4,
                            $pib5,
                            $pib6,
                            $pib7,
                            $pi8a,
                            $pi8b,
                            $pi9a,
                            $pi9b,
                            $pi10a,
                            $pi10b,
                            $pi11a,
                            $pi11b
                        );
                      }
                    }else if($regulation==2025){
                        $totatt =$this->input->post('totatt_r2025');
                        $ka1    =$this->input->post('KA1');
                        $ka2    =$this->input->post('KA2');
                        $ka3    =$this->input->post('KA3');
                        $kb4a    =$this->input->post('KB4A');
                        $kb4b    =$this->input->post('KB4B');
                        $kb5a    =$this->input->post('KB5A');
                        $kb5b    =$this->input->post('KB5B');
                        $kc6a    =$this->input->post('KC6A');
                        $kc6b    =$this->input->post('KC6B');

                        $ca1    =$this->input->post('CA1');
                        $ca2    =$this->input->post('CA2');
                        $ca3    =$this->input->post('CA3');
                        $cb4a    =$this->input->post('CB4A');
                        $cb4b    =$this->input->post('CB4B');
                        $cb5a    =$this->input->post('CB5A');
                        $cb5b    =$this->input->post('CB5B');
                        $cc6a    =$this->input->post('CC6A');
                        $cc6b    =$this->input->post('CC6B');

                        $pa1    =$this->input->post('PA1');
                        $pa2    =$this->input->post('PA2');
                        $pa3    =$this->input->post('PA3');
                        $pb4a    =$this->input->post('PB4A');
                        $pb4b    =$this->input->post('PB4B');
                        $pb5a   =$this->input->post('PB5A');
                        $pb5b   =$this->input->post('PB5B');
                        $pc6a   =$this->input->post('PC6A');
                        $pc6b    =$this->input->post('PC6B');

                        $res=$this->SM->save_attendance_R2025(
                            $regulation,
                            $subcode,
                            $markid,
                            $staffid,
                            $cat,
                            $totatt,
                            $ka1,
                            $ka2,
                            $ka3,
                            $kb4a,
                            $kb4b,
                            $kb5a,
                            $kb5b,
                            $kc6a,
                            $kc6b,
                            $ca1,
                            $ca2,
                            $ca3,
                            $cb4a,
                            $cb4b,
                            $cb5a,
                            $cb5b,
                            $cc6a,
                            $cc6b,
                            $pa1,
                            $pa2,
                            $pa3,
                            $pb4a,
                            $pb4b,
                            $pb5a,
                            $pb5b,
                            $pc6a,
                            $pc6b
                        );
                    }
                }
            }
            echo json_encode($res);
        }
    }
    public function upload_project_lab_attendance(){
      $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
        //var_dump($this->input->post());
          $subcode    =$this->input->post('subject');
          $staffid    =$this->session->userdata('username');
          $markid     =$this->AU->decode($this->input->post('markid'));
          $program    =$this->input->post('program');
          $batch      =$this->input->post('batch');
          $regulation =$this->input->post('regulation');
          $num_of_staffs  =$this->input->post('num_of_staffs');
          $section    =$this->input->post('section');
          $subtype    =$this->input->post('subtype');
          $cycle      =$this->session->userdata('cycle');
              $totatt =$this->input->post('totatt');
              $res=$this->SM->save_attendance_project_lab($regulation, $markid, $staffid,$totatt);
                echo json_encode($res);
    }
  }
  public function upload_sat_attendance(){
    $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
    if ($this->form_validation->run() == false) {
        echo validation_errors();
    } else {
    //  var_dump($this->input->post());
        $subcode    =$this->input->post('subject');
        $staffid    =$this->session->userdata('username');
        $markid     =$this->AU->decode($this->input->post('markid'));
        $program    =$this->input->post('program');
        $batch      =$this->input->post('batch');
        $regulation =$this->input->post('regulation');
        $num_of_staffs  =$this->input->post('num_of_staffs');
        $section    =$this->input->post('section');
        $subtype    =$this->input->post('subtype');
        $cycle      =$this->session->userdata('cycle');
        $sat      =$this->input->post('sat');
            $totatt =$this->input->post('totatt_general');
            $res=$this->SM->save_attendance_sat($regulation,$subcode, $markid, $staffid, $sat, $totatt);
              echo json_encode($res);
  }
}
    public function is_attendance_exist()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('cat', 'cat', 'trim|required|xss_clean');
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
         $this->form_validation->set_rules('semester', 'Semester', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid    = $this->input->post('staffid');
            $markid     = $this->AU->decode($this->input->post('markid'));
            $cycle      =$this->session->userdata('cycle');
            $subcode    =$this->input->post('subcode');
            $regulation =$this->input->post('regulation');
            $cat        =$this->input->post('cat');
            $sem        =$this->input->post('semester');
            $res        =$this->SM->is_attendance_exist($regulation, $staffid, $markid, $subcode, $cat, $cycle);
            echo  json_encode($res);
        }
    }
    public function is_attendance_exist_sat()
    {
        $this->form_validation->set_rules('staffid', 'staffid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('sat', 'sat', 'trim|required|xss_clean');
        $this->form_validation->set_rules('markid', 'markid', 'trim|required|xss_clean');
        $this->form_validation->set_rules('regulation', 'regulation', 'trim|required|xss_clean');
        $this->form_validation->set_rules('subcode', 'subcode', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $staffid    = $this->input->post('staffid');
            $markid     = $this->AU->decode($this->input->post('markid'));
            $cycle      =$this->session->userdata('cycle');
            $subcode    =$this->input->post('subcode');
            $regulation =$this->input->post('regulation');
            $sat        =$this->input->post('sat');
            $res        =$this->SM->is_attendance_exist_sat($regulation, $staffid, $markid, $subcode, $sat, $cycle);
            echo  json_encode($res);
        }
    }
    public function update_cat_absentees()
    {
        $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
        $this->form_validation->set_rules('absent2[]', 'Absent', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode    =$this->input->post('subject');
            $staffid    =$this->session->userdata('username');
            $markid     =$this->AU->decode($this->input->post('markid'));
            $cat     =$this->input->post('cat');
            $program    =$this->input->post('program');
            $batch      =$this->input->post('batch');
            $regulation =$this->input->post('regulation');
            $num_of_staffs  =$this->input->post('num_of_staffs');
            $section    =$this->input->post('section');
            $cycle      =$this->session->userdata('cycle');
            $subtype    =$this->input->post('subtype');
            $absent     = $this->input->post('absent');
            $absent2     = $this->input->post('absent2');
            $sem         = $this->input->post('semester');
          //  var_dump($this->input->post());
          //  echo $num_of_staffs.'dffd';
            $res=$this->SM->update_cat_absentees($subcode, $subtype, $regulation, $markid, $staffid, $cat, $cycle, $absent, $absent2, $num_of_staffs, $sem);
            echo json_encode($res);
        }
    }
    public function update_sat_absentees()
    {
        $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
        $this->form_validation->set_rules('absent2[]', 'Absent', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode    =$this->input->post('subject');
            $staffid    =$this->session->userdata('username');
            $markid     =$this->AU->decode($this->input->post('markid'));
            $sat        =$this->input->post('sat');
            $program    =$this->input->post('program');
            $batch      =$this->input->post('batch');
            $regulation =$this->input->post('regulation');
            $num_of_staffs  =$this->input->post('num_of_staffs');
            $section    =$this->input->post('section');
            $cycle      =$this->session->userdata('cycle');
            $subtype    =$this->input->post('subtype');
            $absent     = $this->input->post('absent');
            $absent2     = $this->input->post('absent2');
            //var_dump($this->input->post());
          //  echo $num_of_staffs.'dffd';
            $res=$this->SM->update_sat_absentees($subcode, $subtype, $regulation, $markid, $staffid, $sat, $cycle, $absent, $absent2, $num_of_staffs);
            echo json_encode($res);
        }
    }
      public function update_project_lab_absentees(){
        $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
        $this->form_validation->set_rules('absent2[]', 'Absent', 'trim|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $subcode    =$this->input->post('subject');
            $staffid    =$this->session->userdata('username');
            $markid     =$this->AU->decode($this->input->post('markid'));
            $lab     =$this->input->post('lab');
            $program    =$this->input->post('program');
            $batch      =$this->input->post('batch');
            $regulation =$this->input->post('regulation');
            $num_of_staffs  =$this->input->post('num_of_staffs');
            $section    =$this->input->post('section');
            $cycle      =$this->session->userdata('cycle');
            $subtype    =$this->input->post('subtype');
            $absent     = $this->input->post('absent');
            $absent2     = $this->input->post('absent2');
          //  echo $num_of_staffs.'dffd';
            $res=$this->SM->update_project_lab_absentees($subcode, $subtype, $regulation, $markid, $staffid, $cycle, $absent, $absent2, $num_of_staffs);
            echo json_encode($res);
        }
    }
    public function cat_1(){
    $this->load->view('staff/cat_one');
    }
    public function cat_2(){
    $this->load->view('staff/cat_two');
    }
    public function cat_3(){
    $this->load->view('staff/cat_three');
    }
    public function cat_4(){
    $this->load->view('staff/cat_four');
    }
    public function assignment_1(){
    $this->load->view('staff/assignment_1');
  }
  public function assignment_2(){
  $this->load->view('staff/assignment_2');
}
public function assignment_3(){
$this->load->view('staff/assignment_3');
}
  public function sat(){
  $this->load->view('staff/sat');
}
public function esem_lab_marks(){
$this->load->view('staff/esem_lab_marks');
}
public function internal_project_lab_marks(){
  $this->load->view('staff/project_lab_marks');
}
public function endsem_tcpc_lab_marks(){
  $this->load->view('staff/endsem_tcpc_lab_marks');
}
public function endsem_arrear_lab_marks(){
  $this->load->view('staff/endsem_arrear_lab_marks');
}
public function esemlab_pdf($markid,$program,$section=NULL){
  //$markid    =$this->session->userdata('markid');
//  $program    =$this->session->userdata('program');
  //$section   =$this->session->userdata('section');
  $markid = $this->AU->decode($markid);
  echo $this->SM->esemlab_pdf($markid,$program,$section);
}
public function endsem_arrear_lab_tcpc_project_pdf($markid,$program,$section=NULL){
///  $markid    =$this->session->userdata('markid');
  //$program    =$this->session->userdata('program');
  //$section   =$this->session->userdata('section');
    $markid = $this->AU->decode($markid);
  echo $this->SM->endsem_arrear_lab_tcpc_project_pdf($markid,$program,$section);
}
public function endsem_tcpc_lab_marks_pdf($markid,$program,$section=NULL){
  //$markid    =$this->session->userdata('markid');
  //$program    =$this->session->userdata('program');
  //$section   =$this->session->userdata('section');
  $markid = $this->AU->decode($markid);
  echo $this->SM->endsem_tcpc_lab_marks_pdf($markid,$program,$section);
}
public function project_lab_claim(){
    $this->load->view('staff/project_lab_claim');
}

public function get_staff_teaching(){
  $res=$this->GM->get_staff_teaching();
   echo $res;
}
public function get_staff_teaching_selected(){
  $this->form_validation->set_rules('staffid[]', 'Staffid', 'trim|xss_clean');
    $this->form_validation->set_rules('type[]', 'Type', 'trim|xss_clean');
  if ($this->form_validation->run() == false) {
      echo validation_errors();
  } else {
      $staffid=$this->input->post('staffid');
        $type=$this->input->post('type');
      //  if(!isset($_SESSION))  { session_start();  }
         $res=$this->GM->get_staff_teaching_selected($staffid,$type);

      echo json_encode($res);
      //sleep(0);
  //  session_write_close();
  }
}
public function get_students(){
  $res=$this->GM->get_students();
   echo $res;
}

public function get_staff_nonteaching(){
  $res=$this->GM->get_staff_nonteaching();
   echo $res;
}
public function get_project_lab_claim(){
  $this->form_validation->set_rules('subject_code', 'Subject Code', 'trim|xss_clean');
  $this->form_validation->set_rules('subtype', 'Type', 'trim|xss_clean');
  $this->form_validation->set_rules('cycle', 'Cycle', 'trim|xss_clean');
  $this->form_validation->set_rules('markid', 'MarkID', 'trim|xss_clean');
  $this->form_validation->set_rules('regulation', 'Regulation', 'trim|xss_clean');
  $this->form_validation->set_rules('program', 'Program', 'trim|xss_clean');
  $this->form_validation->set_rules('subname', 'Subject Name', 'trim|xss_clean');
  $this->form_validation->set_rules('branch', 'Branch', 'trim|xss_clean');
  $this->form_validation->set_rules('batch', 'Batch', 'trim|xss_clean');
  $this->form_validation->set_rules('sem', 'Semester', 'trim|xss_clean');
  if ($this->form_validation->run() == false) {
      echo validation_errors();
  } else {
      $subcode    =$this->input->post('subject_code');
      $subtype    =$this->input->post('subtype');
      $cycle      =$this->input->post('cycle');
      $markid     =$this->input->post('markid');
      $regulation =$this->input->post('regulation');
      $program    =$this->input->post('program');
      $subname    =$this->input->post('subname');
      $branch     =$this->input->post('branch');
      $batch     =$this->input->post('batch');
      $sem        =$this->input->post('sem');
      $section    =$this->input->post('section');
      $staffid    =$this->session->userdata('username');

         $res=$this->SM->get_project_lab_claim($staffid,$subcode,$subtype,$program,$batch,$section,$regulation,$sem,$branch,$cycle);

      echo json_encode($res);

  }
}
public function lab_claim_pdf($program,$regulation,$section,$subject,$sem,$internal,$external,$labasst,$examdate,$total,$current,$department,$cycle){
     $this->SM->lab_claim_pdf($program,$regulation,$section,$subject,$sem,$internal,$external,$labasst,$examdate,$total,$current,$department,$cycle);
}
 public function save_lab_claim_details(){
    $this->form_validation->set_rules('program', 'Program', 'trim|required|xss_clean');
    $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
    $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
    $this->form_validation->set_rules('sem', 'sem', 'trim|required|xss_clean');
    $this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
    $this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
    $this->form_validation->set_rules('count', 'Total Strength', 'trim|required|xss_clean');
    $this->form_validation->set_rules('department', 'Department', 'trim|required|xss_clean');
    $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
    $this->form_validation->set_rules('batch', 'Batch', 'trim|xss_clean');
    if ($this->form_validation->run() == false) {
        echo validation_errors();
    } else {
         $subtype=$this->input->post('subtype');
        $program=$this->input->post('program');
        $regulation=$this->input->post('regulation');
        $section=$this->input->post('section');
        $subject=$this->input->post('subject');

        $semester=$this->input->post('sem');
        $examdate=$this->input->post('examdate');
        $session=$this->input->post('session');
        $internal=$this->input->post('labinternal');
        $external=$this->input->post('labexternal');
        $labasst=$this->input->post('labassistant');
        $total=$this->input->post('count');
        $current=$this->input->post('labcount');
        $department=$this->input->post('department');
        $cycle=$this->input->post('cycle');
        $sbatch     =$this->input->post('batch');
        if($section==''){
          $section=null;
        }

         $res=$this->SM->save_lab_claim_details($program,$sbatch,$regulation,$section,$subject,$subtype,
         $semester,$examdate,$session,$internal,$external,$labasst,$total,$current,$department,$cycle);
         echo json_encode($res);

      }
 }
public function save_project_claim_details(){
  //var_dump($this->input->post());
   $this->form_validation->set_rules('cycle', 'Cycle', 'trim|required|xss_clean');
   $this->form_validation->set_rules('examdate', 'Exam Date', 'trim|required|xss_clean');
   $this->form_validation->set_rules('session', 'Session', 'trim|required|xss_clean');
   $this->form_validation->set_rules('department', 'Department', 'trim|required|xss_clean');
   $this->form_validation->set_rules('subject', 'Subject Code', 'trim|required|xss_clean');
   $this->form_validation->set_rules('program', 'Program', 'trim|required|xss_clean');
   $this->form_validation->set_rules('count', 'Total Strength', 'trim|required|xss_clean');
   $this->form_validation->set_rules('sem', 'sem', 'trim|required|xss_clean');
   $this->form_validation->set_rules('batch', 'Batch', 'trim|xss_clean');
   $this->form_validation->set_rules('regulation', 'Regulation', 'trim|required|xss_clean');
   if ($this->form_validation->run() == false) {
       echo validation_errors();
   } else {
       $cycle=$this->input->post('cycle');
       $examdate=$this->input->post('examdate');
       $ses=$this->input->post('session');
       $department=$this->input->post('department');
       $etype=$this->input->post('external_type');
       $subject=$this->input->post('subject');
       $subtype=$this->input->post('subtype');
       $program=$this->input->post('program');
       $section=$this->input->post('section');
       $total=$this->input->post('count');
       $semester=$this->input->post('sem');
       $regulation=$this->input->post('regulation');

       $internal=$this->input->post('projectinternal');
       $external=$this->input->post('projectexternal');
       $supervisor=$this->input->post('projectsupervisor');
       $current=$this->input->post('projectstudentcount');
       $batch=$this->input->post('projectbatchcount');
       $sbatch     =$this->input->post('batch');
       $project_internals1=$project_internals2='';
       $project_internals_students1=$project_internals_students2='';
       $project_supervisor1=$project_supervisor2='';
       $project_supervisor_students1=$project_supervisor_students2='';

      if(!empty($this->input->post('project_internal_examiners1')))  $project_internals1=$this->input->post('project_internal_examiners1');
      if(!empty($this->input->post('project_internal_examiners_student_count1')))  $project_internals_students1=$this->input->post('project_internal_examiners_student_count1');
      if(!empty($this->input->post('project_internal_examiners2')))  $project_internals2=$this->input->post('project_internal_examiners2');
      if(!empty($this->input->post('project_internal_examiners_student_count2')))  $project_internals_students2=$this->input->post('project_internal_examiners_student_count2');

      if(!empty($this->input->post('project_internal_examiners1')))  $project_supervisor1=$this->input->post('project_supervisors1');
      if(!empty($this->input->post('project_internal_examiners_student_count1')))  $project_supervisor_students1=$this->input->post('project_supervisors_student_count1');
      if(!empty($this->input->post('project_internal_examiners2')))  $project_supervisor2=$this->input->post('project_supervisors2');
      if(!empty($this->input->post('project_internal_examiners_student_count2')))  $project_supervisor_students2=$this->input->post('project_supervisors_student_count2');

       $name=$desg=$dept=$college=$acno=$mobile=$bank=$branch=$ifsc=$pan=$new_name1=$new_name2=NULL;
       if($section==''){
         $section=null;
       }
       $ext=0;

       if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
           if($etype==2){
             $ext=1;
           }
       }else{
         $ext=1;
       }
       if($ext==1){

         $name=$this->input->post('external_name');
         $desg=$this->input->post('external_desg');
         $dept=$this->input->post('external_dept');
         $college=$this->input->post('external_college');
         $acno=$this->input->post('external_acno');
          $mobile=$this->input->post('external_mobile');
         $bank=$this->input->post('external_bank');
         $branch=$this->input->post('external_branch');
         $ifsc=$this->input->post('external_ifsc');
         $pan=$this->input->post('external_panno');
         $panimage=$_FILES["panimage"]["name"];
         $passimage=$_FILES["passimage"]["name"];



         if(strtolower(date("M", strtotime($cycle)))=='may') {
           $month='April May' ;$mon2='AprilMay';
         }else if(strtolower(date("M", strtotime($cycle)))=='nov') {
           $month='November December';$mon2='NovDec';
         }
         $year  = date("Y", strtotime($cycle));
         $session  = $month.' '.$year;

          $path=FCPATH.'External/'.$session;;
         $temp1 = explode(".", $_FILES["panimage"]["name"]);
          $new_name1 = $name.' pan'.'.'.end($temp1);

          $temp2 = explode(".", $_FILES["passimage"]["name"]);
           $new_name2 = $name.' passbook'.'.'.end($temp2);
           $new_name1 = str_replace(' ', '_', $new_name1);
           $new_name2 = str_replace(' ', '_', $new_name2);

         $config['file_name']            = $new_name1;
         $config['upload_path']          = $path;
         $config['remove_spaces']        = TRUE;
         $config['allowed_types']        = 'jpeg|jpg|png|pdf';
         $config['max_size']             = 2000;
         $config['max_height']           = 3840;
         $config['max_width']            = 2480;
         $config['min_height']           = 531;
         $config['min_width']            = 413;
         $config['overwrite']            = TRUE;
         $this->upload->initialize($config);

        if (!is_dir($path)) {
          mkdir($path, 0777, TRUE);
         }


            if(file_exists($path.'/'.$name.'pan.jpeg')){
              unlink($path.'/'.$name.'pan.jpeg');
           }
           if(file_exists($path.'/'.$name.'pan.jpg')){
             unlink($path.'/'.$name.'pan.jpg');
          }
          if(file_exists($path.'/'.$name.'pan.png')){
            unlink($path.'/'.$name.'pan.png');
         }
         if(file_exists($path.'/'.$name.'pan.pdf')){
           unlink($path.'/'.$name.'pan.pdf');
        }
        $this->upload->do_upload('panimage');

        $config['file_name']            = $new_name2;
        $config['upload_path']          = $path;
        $config['remove_spaces']        = TRUE;
        $config['allowed_types']        = 'jpeg|jpg|png|pdf';
        $config['max_size']             = 2000;
        $config['max_height']           = 3840;
        $config['max_width']            = 2480;
        $config['min_height']           = 531;
         $config['min_width']           = 413;
        $config['overwrite']            = TRUE;
        $this->upload->initialize($config);
        if(file_exists($path.'/'.$name.'passbook.jpeg')){
          unlink($path.'/'.$name.'passbook.jpeg');
       }
       if(file_exists($path.'/'.$name.'passbook.jpg')){
         unlink($path.'/'.$name.'passbook.jpg');
      }
      if(file_exists($path.'/'.$name.'passbook.png')){
        unlink($path.'/'.$name.'passbook.png');
     }
     if(file_exists($path.'/'.$name.'passbook.pdf')){
       unlink($path.'/'.$name.'passbook.pdf');
    }
    $this->upload->do_upload('passimage');
       }

      // var_dump($this->input->post());

                $res=$this->SM->save_project_claim_details($program,$sbatch,$regulation,$section,$subject,$subtype,$semester,$total,$etype,$examdate,$ses,$department,$cycle,$internal,$external,
                $supervisor,$current,$batch,$name,$desg,$dept,$college,$acno,$mobile,$bank,$branch,$ifsc,$pan,$new_name1,$new_name2,
                $project_internals1,$project_internals_students1,$project_internals2,$project_internals_students2,
                $project_supervisor1,$project_supervisor_students1,$project_supervisor2,$project_supervisor_students2);

        echo json_encode($res);
        }


}
public function project_claim_pdf($program,$regulation,$section,$subject,$sem,$internal,$external,$examdate,$total,$current,$department,$cycle,$etype){
     $this->SM->project_claim_pdf($program,$regulation,$section,$subject,$sem,$internal,$external,$examdate,$total,$current,$department,$cycle,$etype);

}

public function research_journal(){
  $this->load->view('staff/research_journal');
}
public function research_conference(){
  $this->load->view('staff/research_conference');
}
public function research_book(){
  $this->load->view('staff/research_book');
}
/*public function save_research_publications(){
  //var_dump($this->input->post());
  $sarticle=$this->input->post('sarticle');
  $no_of_authors=$this->input->post('noofauth');
  $fname=$this->input->post('fname');
  $lname=$this->input->post('lname');
  $pname=$this->input->post('pname');
  $type=$this->input->post('type');
  $authorder=$this->input->post('authorder');
  $corres=$this->input->post('corres');
  $college=$this->input->post('college');
  $staffid=$this->input->post('staffid');
  $desg=$this->input->post('desg');
  $dept=$this->input->post('dept');
  $dept2=$this->input->post('dept2');
  $institution=$this->input->post('institution');
  $email=$this->input->post('email');
//var_dump($dept);
  $doi=$this->input->post('doi');
  $title=$this->input->post('title');
  $journal=$this->input->post('journal');
  $publisher=$this->input->post('publisher');

  if($sarticle=='journal'){
   $imf=$this->input->post('imf');
   $peer=$this->input->post('peer');
   $quartiles=$this->input->post('quartiles');
   $money=$this->input->post('money');
   $volumeno=$this->input->post('volumeno');
   $issueno=$this->input->post('issueno');
   $cfr=$this->input->post('acfr');
   $publish=implode(',', $this->input->post('publish'));
   $publish=substr($publish,0,-1);

  }else if($sarticle=='conference'){
    $imf=$this->input->post('imf');
    $peer=$this->input->post('peer');
    $quartiles=$this->input->post('quartiles');
    $money=$this->input->post('money');
    $volumeno=$this->input->post('volumeno');
    $issueno=$this->input->post('issueno');
    $place=$this->input->post('place');
    $in_person=$this->input->post('in_person');
    $in_author=$this->input->post('in_author');
    $fromdate=$this->input->post('fromdate');
    $todate=$this->input->post('todate');
    $publish=implode(',',$this->input->post('publish'));
    $publish=substr($publish,0,-1);

  }
  $journal_type=$this->input->post('journal_type');
  $month_publication=$this->input->post('month_publication');
  $pagenofrom=$this->input->post('pagenofrom');
  $pagenoto=$this->input->post('pagenoto');
  $issn_print=$this->input->post('issn_print');
  $issn_online=$this->input->post('issn_online');
  $weblink=$this->input->post('weblink');
  $plink=$this->input->post('plink');
  $afile=$this->input->post('afile');
  $update=$this->input->post('update');
  $article_id=$this->input->post('article_id');
  $mxid=$this->input->post('maxid');
// var_dump(sort($authorder));
// var_dump($staffid);
// var_dump($type);
// var_dump($college);
//print_r($this->input->post());

  $j=1;$sid='';
  for($i=1;$i<=$no_of_authors;$i++){

    if($college[$i]=='ssn'){
        if($type[$i]=='faculty'){
          if($authorder[$i]=='Author '.$j){

              $sid=$staffid[$i];
              break;
          }
        }else{
          if($authorder[$i]=='Author '.$j){
              $j++;
          }
        }
    }else{
      if($authorder[$i]=='Author '.$j){
          $j++;
      }
    }
//echo $no_of_authors.' '.$college[$i].' '.$type[$i].' '.$authorder[$i].' '.$sid.'</br>';
  }
        if($sid==''){
          echo json_encode(array('result'=>false,'msg'=>'Enter the order of authors as per the paper or select atleast one author from SSN Faculty'));

        }else{

          $sdetail=$this->GM->get_staff_info($sid);
          switch($sdetail['dept']){
            case 'Civil Engineering':$first='CE';break;
            case 'Mechanical Engineering':$first='ME';break;
            case 'Chemical Engineering':$first='CH';break;
            case 'Electrical and Electronics Engineering':$first='EE';break;
            case 'Electronics and Communication Engineering':$first='EC';break;
            case 'Biomedical Engineering':$subcode='UME';$first='BM';break;
            case 'Computer Science and Engineering':$first='CS';break;
            case 'Information Technology':$first='IT';break;
            case 'English':$first='EN';break;
            case 'Physics':$first='PH';break;
            case 'Chemistry':$first='CY';break;
            case 'Mathematics':$first='MA';break;
            case 'Master of Business Administration':$first='BA';break;
            case 'SACE-Director Office':$first='SE';break;
            case 'SSN Research Centre':$first='RC';break;
            default:$first=$sdetail['dept'];break;
          }


          if($article_id =='' && $mxid =='' && $update ==0){
            $month=date("m",strtotime($month_publication));
            $year=date("Y",strtotime($month_publication));
            if(substr($month, 0, 1)==0){
              $month=substr(date("m",strtotime($month_publication)),1);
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
            $str=$first.'-'.$mid;
            $last=$this->SM->get_max_articleid($str);
            $maxid=$last+1;
            $articleid=$str.'-'.$maxid;

          }else{
            $articleid=$article_id;
            $maxid=$mxid;
          }

                  $path=FCPATH.'Research';

                  $temp = explode(".", $_FILES["afile"]["name"]);
                   $new_name = $articleid.'.'.end($temp);
                   if(end($temp)=='pdf'){
                     if($sarticle=='journal'){
                       $article_type='Journal';
                       $res2=$this->SM->save_research_publications_journal($maxid,$articleid,$article_type,$title,$no_of_authors,$journal,$publisher,$imf,$journal_type,$month_publication,$peer,$quartiles,$money,$doi,$volumeno,
                       $issueno,$pagenofrom,$pagenoto,$issn_print,$issn_online,$weblink,$plink,$publish,$cfr,$new_name,$update);
                     }else if($sarticle=='conference'){
                       $article_type='Conference';
                       $res2=$this->SM->save_research_publications_conference($maxid,$articleid,$article_type,$title,$no_of_authors,$journal,$publisher,$in_author,$in_person,$place,$fromdate,$todate,$imf,$journal_type,$month_publication,$peer,$quartiles,$money,$doi,$volumeno,
                       $issueno,$pagenofrom,$pagenoto,$issn_print,$issn_online,$weblink,$plink,$publish,$new_name,$update);
                     }else{
                       $article_type='Book Chapter';
                       $res2=$this->SM->save_research_publications_book($maxid,$articleid,$article_type,$title,$no_of_authors,$journal,$publisher,$journal_type,$month_publication,$doi,$pagenofrom,$pagenoto,$issn_print,$issn_online,$weblink,$plink,$new_name,$update);
                     }

                    // echo "re-".$res2;

                //   if($res2){

                               $config['file_name']            = $new_name;
                               $config['upload_path']          = $path;
                               $config['remove_spaces']        = TRUE;
                               $config['allowed_types']        = 'pdf';
                               $config['max_size']             = 20000;
                               $config['max_height']           = 3840;
                               $config['max_width']            = 2480;
                               $config['min_height']           = 531;
                                $config['min_width']           = 413;
                               $config['overwrite']            = TRUE;
                               $this->upload->initialize($config);

                              if (!is_dir($path)) {
                                mkdir($path, 0777, TRUE);
                               }

                                  if(file_exists($path.'/'.$new_name)){
                                    unlink($path.'/'.$new_name);
                                 }
                              $this->upload->do_upload('afile');



                        $res=$this->SM->save_research_publications_authors($no_of_authors,$articleid,$fname,$lname,$pname,$type,$authorder,$corres,$college,$staffid,$desg,$dept,$dept2,$institution,$email);
                         // var_dump($res);
                         if($res2==0 || $res2==1){
                            echo json_encode($res);
                         }else if($res2==2){
                           echo json_encode(array('result'=>false,'msg'=>'DOI Already Exist'));
                         }

                //   }else{
                    // echo json_encode(array('result'=>false,'msg'=>'DOI Already Exist'));
                   //}
                   }else{
                      echo json_encode(array('result'=>false,'msg'=>'Upload PDF file only'));
                   }


        }
}*/
public function save_research_publications(){
    // Your existing post data collection remains the same
    $sarticle = $this->input->post('sarticle');
    $no_of_authors = $this->input->post('noofauth');
    $fname = $this->input->post('fname');
    $lname = $this->input->post('lname');
    $pname = $this->input->post('pname');
    $type = $this->input->post('type');
    $authorder = $this->input->post('authorder');
    $corres = $this->input->post('corres');
    $college = $this->input->post('college');
    $staffid = $this->input->post('staffid');
    $desg = $this->input->post('desg');
    $dept = $this->input->post('dept');
    $dept2 = $this->input->post('dept2');
    $institution = $this->input->post('institution');
    $email = $this->input->post('email');
    
    $doi = $this->input->post('doi');
    $title = $this->input->post('title');
    $journal = $this->input->post('journal');
    $publisher = $this->input->post('publisher');

    // Your existing conditional logic for journal/conference/book remains the same
    if($sarticle == 'journal'){
        $imf = $this->input->post('imf');
        $peer = $this->input->post('peer');
        $quartiles = $this->input->post('quartiles');
        $money = $this->input->post('money');
        $volumeno = $this->input->post('volumeno');
        $issueno = $this->input->post('issueno');
        $cfr = $this->input->post('acfr');
        $publish = implode(',', $this->input->post('publish'));
        $publish = substr($publish,0,-1);
    } else if($sarticle == 'conference'){
        $imf = $this->input->post('imf');
        $peer = $this->input->post('peer');
        $quartiles = $this->input->post('quartiles');
        $money = $this->input->post('money');
        $volumeno = $this->input->post('volumeno');
        $issueno = $this->input->post('issueno');
        $place = $this->input->post('place');
        $in_person = $this->input->post('in_person');
        $in_author = $this->input->post('in_author');
        $fromdate = $this->input->post('fromdate');
        $todate = $this->input->post('todate');
        $publish = implode(',',$this->input->post('publish'));
        $publish = substr($publish,0,-1);
    }
    
    $journal_type = $this->input->post('journal_type');
    $month_publication = $this->input->post('month_publication');
    $pagenofrom = $this->input->post('pagenofrom');
    $pagenoto = $this->input->post('pagenoto');
    $issn_print = $this->input->post('issn_print');
    $issn_online = $this->input->post('issn_online');
    $weblink = $this->input->post('weblink');
    $plink = $this->input->post('plink');
    $afile = $this->input->post('afile');
    $update = $this->input->post('update');
    $article_id = $this->input->post('article_id');
    $mxid = $this->input->post('maxid');

    // Modified logic to collect SSN faculty staff IDs grouped by department
    $department_staff_mapping = array(); // department_code => array of staff_ids
    $first_ssn_staff_id = '';
    
    for($i = 1; $i <= $no_of_authors; $i++){
        if($college[$i] == 'ssn' && $type[$i] == 'faculty' && !empty($staffid[$i])){
            // Get department code for this staff using the existing function
            $dept_code = $this->SMS->get_department_code($staffid[$i]);
            
            if($dept_code && !empty($dept_code)){
                if(!isset($department_staff_mapping[$dept_code])){
                    $department_staff_mapping[$dept_code] = array();
                }
                $department_staff_mapping[$dept_code][] = $staffid[$i];
            }
            
            // Keep the first SSN staff ID for article ID generation
            if(empty($first_ssn_staff_id)){
                $first_ssn_staff_id = $staffid[$i];
            }
        }
    }
    
    // Check if at least one SSN faculty exists
    if(empty($first_ssn_staff_id)){
        echo json_encode(array('result' => false, 'msg' => 'Enter the order of authors as per the paper or select atleast one author from SSN Faculty'));
        return;
    }

    // Use the first SSN staff ID for article ID generation (existing logic)
    // But use the SHORT codes for article ID (existing system)
    $sdetail = $this->GM->get_staff_info($first_ssn_staff_id);
    switch($sdetail['dept']){
        case 'Civil Engineering': $first = 'CE'; break;
        case 'Mechanical Engineering': $first = 'ME'; break;
        case 'Chemical Engineering': $first = 'CH'; break;
        case 'Electrical and Electronics Engineering': $first = 'EE'; break;
        case 'Electronics and Communication Engineering': $first = 'EC'; break;
        case 'Biomedical Engineering': $first = 'BM'; break;
        case 'Computer Science and Engineering': $first = 'CS'; break;
        case 'Information Technology': $first = 'IT'; break;
        case 'English': $first = 'EN'; break;
        case 'Physics': $first = 'PH'; break;
        case 'Chemistry': $first = 'CY'; break;
        case 'Mathematics': $first = 'MA'; break;
        case 'Master of Business Administration': $first = 'BA'; break;
        case 'SACE-Director Office': $first = 'SE'; break;
        case 'SSN Research Centre': $first = 'RC'; break;
        default: $first = $sdetail['dept']; break;
    }

    // Your existing article ID generation logic remains the same
    if($article_id == '' && $mxid == '' && $update == 0){
        $month = date("m", strtotime($month_publication));
        $year = date("Y", strtotime($month_publication));
        if(substr($month, 0, 1) == 0){
            $month = substr(date("m", strtotime($month_publication)), 1);
        }
        if($month >= 1 && $month <= 6){
            $year = $year - 1;
            $y = substr($year, -2);
            $y = $y + 1;
            $mid = $year . '-' . $y;
        } else {
            $y = substr($year, -2);
            $y = $y + 1;
            $mid = $year . '-' . $y;
        }
        $str = $first . '-' . $mid;
        $last = $this->SM->get_max_articleid($str);
        $maxid = $last + 1;
        $articleid = $str . '-' . $maxid;
    } else {
        $articleid = $article_id;
        $maxid = $mxid;
    }

    $path = FCPATH . 'Research';
    $temp = explode(".", $_FILES["afile"]["name"]);
    $new_name = $articleid . '.' . end($temp);
    
    if(end($temp) == 'pdf'){
        // Your existing save logic for different publication types
        if($sarticle == 'journal'){
            $article_type = 'Journal';
            $res2 = $this->SM->save_research_publications_journal($maxid, $articleid, $article_type, $title, $no_of_authors, $journal, $publisher, $imf, $journal_type, $month_publication, $peer, $quartiles, $money, $doi, $volumeno, $issueno, $pagenofrom, $pagenoto, $issn_print, $issn_online, $weblink, $plink, $publish, $cfr, $new_name, $update);
        } else if($sarticle == 'conference'){
            $article_type = 'Conference';
            $res2 = $this->SM->save_research_publications_conference($maxid, $articleid, $article_type, $title, $no_of_authors, $journal, $publisher, $in_author, $in_person, $place, $fromdate, $todate, $imf, $journal_type, $month_publication, $peer, $quartiles, $money, $doi, $volumeno, $issueno, $pagenofrom, $pagenoto, $issn_print, $issn_online, $weblink, $plink, $publish, $new_name, $update);
        } else {
            $article_type = 'Book Chapter';
            $res2 = $this->SM->save_research_publications_book($maxid, $articleid, $article_type, $title, $no_of_authors, $journal, $publisher, $journal_type, $month_publication, $doi, $pagenofrom, $pagenoto, $issn_print, $issn_online, $weblink, $plink, $new_name, $update);
        }

        $config['file_name'] = $new_name;
        $config['upload_path'] = $path;
        $config['remove_spaces'] = TRUE;
        $config['allowed_types'] = 'pdf';
        $config['max_size'] = 20000;
        $config['max_height'] = 3840;
        $config['max_width'] = 2480;
        $config['min_height'] = 531;
        $config['min_width'] = 413;
        $config['overwrite'] = TRUE;
        $this->upload->initialize($config);

        if (!is_dir($path)) {
            mkdir($path, 0777, TRUE);
        }

        if(file_exists($path . '/' . $new_name)){
            unlink($path . '/' . $new_name);
        }
        
        $upload_result = $this->upload->do_upload('afile');

        $res = $this->SM->save_research_publications_authors($no_of_authors, $articleid, $fname, $lname, $pname, $type, $authorder, $corres, $college, $staffid, $desg, $dept, $dept2, $institution, $email);
        
        if($res2 == 0 || $res2 == 1){
            // Automatically create activities - ONE per department
            $activity_results = $this->auto_create_publication_activities_by_department($articleid, $sarticle, $month_publication, $new_name, $department_staff_mapping);
            
            $success_count = count(array_filter($activity_results));
            $total_departments = count($department_staff_mapping);
            
            echo json_encode(array(
                'result' => true, 
                'msg' => 'Research publication saved successfully. Activities created for ' . $success_count . ' out of ' . $total_departments . ' departments.',
                'article_id' => $articleid,
                'activity_results' => $activity_results
            ));
        } else if($res2 == 2){
            echo json_encode(array('result' => false, 'msg' => 'DOI Already Exist'));
        }
    } else {
        echo json_encode(array('result' => false, 'msg' => 'Upload PDF file only'));
    }
}

// New function to create activities grouped by department
public function auto_create_publication_activities_by_department($article_id, $publication_type, $publication_date, $document_name = null, $department_staff_mapping = array()) {
    $results = array();
    
    foreach($department_staff_mapping as $department_code => $staff_ids) {
        try {
            // Use the FIRST staff ID from this department for the activity
            $representative_staff_id = $staff_ids[0];
            
            // Determine activity type based on publication type
            $activity_type = $this->map_publication_to_activity_type($publication_type);
            if (!$activity_type) {
                $results[$department_code] = false;
                continue;
            }

            // Get article details
            $article_details = $this->SMS->get_article_details_with_authors($article_id);
            if (!$article_details || empty($article_details)) {
                $results[$department_code] = false;
                continue;
            }

            $first_article = $article_details[0];
            
            // Format authors
            $authors = array_column($article_details, 'pname');
            $authors_str = implode(", ", array_filter($authors));
            
            // Build article info
            $article_info = "{$authors_str} - Title: {$first_article['title']}, Journal name: {$first_article['journal']}";
            
            if (!empty($first_article['volumeno'])) {
                $article_info .= ", Volume: {$first_article['volumeno']}";
            }
            if (!empty($first_article['issn_print'])) {
                $article_info .= ", ISSN Print: {$first_article['issn_print']}";
            }
            if (!empty($first_article['issn_online'])) {
                $article_info .= ", ISSN Online: {$first_article['issn_online']}";
            }
            if (!empty($first_article['impact_factor'])) {
                $article_info .= ", Impact Factor: {$first_article['impact_factor']}";
            }
            if (!empty($first_article['doi'])) {
                $article_info .= ", DOI: {$first_article['doi']}";
            }
            if (!empty($first_article['pageno_from']) && !empty($first_article['pageno_to'])) {
                $article_info .= ", Pages: {$first_article['pageno_from']}-{$first_article['pageno_to']}";
            }
            if (!empty($first_article['quartiles'])) {
                $article_info .= ", Quartile: {$first_article['quartiles']}";
            }

            $details = $article_info . ".";
            
            // Get full activity name
            $full_activity_name = $this->SMS->get_full_activity_name($activity_type);
            if (!$full_activity_name) {
                $full_activity_name = $activity_type;
            }

            // Generate unique ID based on department - USE EXISTING get_latest_increment FUNCTION
            $academic_year = $this->get_academic_year($publication_date);

            $activity_abbr = $activity_type;
            
            // Use the existing get_latest_increment function from SMS model
            $new_increment = $this->SMS->get_latest_increment($department_code, $academic_year, $activity_abbr) + 1;
            $unique_id = "{$department_code}/{$academic_year}/{$activity_abbr}/{$new_increment}";

            $date = date('Y-m-d');
            
            // Copy PDF file to activity files directory if exists
            $document = null;
            if ($document_name) {
                $source_path = FCPATH . 'Research/' . $document_name;
                $upload_path = FCPATH . 'uploads/activity_files/';
                $safe_unique_id = str_replace("/", "_", $unique_id);
                $new_document_name = "{$safe_unique_id}.pdf";
                
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }
                
                if (file_exists($source_path)) {
                    if (copy($source_path, $upload_path . $new_document_name)) {
                        $document = $new_document_name;
                    }
                }
            }

            // Prepare activity data - using the representative staff ID
            $activity_data = [
                'staffid' => $representative_staff_id,
                'unique_id' => $unique_id,
                'activity_name' => $full_activity_name,
                'details' => $details,
                'document' => $document,
                'date' => $date,
                'activity_date' => $publication_date,
                'articleid' => $article_id,
                'claim_id' => null,
                'project_id' => null
            ];

            // Save activity
            $results[$department_code] = $this->SMS->save_activity($activity_data);

        } catch (Exception $e) {
            log_message('error', "Auto create publication activity failed for department {$department_code}: " . $e->getMessage());
            $results[$department_code] = false;
        }
    }
    
    return $results;
}
private function get_academic_year($date)
{
    $month = date('m', strtotime($date));
    $year  = date('Y', strtotime($date));

    if ($month >= 6) {
        return $year . '-' . substr($year + 1, -2);
    } else {
        return ($year - 1) . '-' . substr($year, -2);
    }
}

// Helper function remains the same
public function map_publication_to_activity_type($publication_type) {
    $mapping = [
        'journal' => 'IJP',  // International Journal Paper
        'conference' => 'ICP', // International Conference Paper
        'book' => 'BCP'     // Book Chapter
    ];
    
    return isset($mapping[$publication_type]) ? $mapping[$publication_type] : null;
}
public function get_research_publications(){
  $this->form_validation->set_rules('staffid','Staff ID','trim|required|xss_clean');
      $this->form_validation->set_rules('year','Year','trim|required|xss_clean');
    $this->form_validation->set_rules('type','Type','trim|required|xss_clean');
  if ($this->form_validation->run() == false) {
        echo validation_errors();
     } else {
       $staffid=$this->input->post('staffid');
         $year=$this->input->post('year');
        $type=$this->input->post('type');
        $res=$this->SM->get_research_publications($staffid,$year,$type);
        echo $res;
     }
}

public function get_research_publications_year(){
  $this->form_validation->set_rules('staffid','Staff ID','trim|required|xss_clean');
    $this->form_validation->set_rules('type','Type','trim|required|xss_clean');
  if ($this->form_validation->run() == false) {
        echo validation_errors();
     } else {
       $staffid=$this->input->post('staffid');
        $type=$this->input->post('type');
        $res=$this->SM->get_research_publications_year($staffid,$type);
        echo $res;
     }
}
public function check_doi(){
  $this->form_validation->set_rules('doi','DOI','trim|required|xss_clean');
  if ($this->form_validation->run() == false) {
        echo validation_errors();
     } else {
       $doi=trim($this->input->post('doi'));
       $res=$this->SM->check_doi($doi);
       echo json_encode($res);
     }
}
public function get_staff_info(){
    $this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
    if($this->form_validation->run()==FALSE){
      echo validation_errors();
   }else{
     $staffid=$this->input->post('staffid');
     $res=$this->GM->get_staff_info($staffid);
     switch($res['dept']){

       case 'Civil Engineering':$first='CIVIL';break;
       case 'Mechanical Engineering':$first='MECH';break;
       case 'Chemical Engineering':$first='CHEM';break;
       case 'Electrical and Electronics Engineering':$first='EEE';break;
       case 'Electronics and Communication Engineering':$first='ECE';break;
       case 'Biomedical Engineering':$subcode='UME';$first='BME';break;
       case 'Computer Science and Engineering':$first='CSE';break;
       case 'Information Technology':$first='IT';break;
       case 'English':$first='English';break;
       case 'Physics':$first='Physics';break;
       case 'Chemistry':$first='Chemistry';break;
       case 'Mathematics':$first='Maths';break;
       case 'Master of Business Administration':$first='MGMT';break;
       case 'SACE-Director Office':$first='SE';break;
        case 'SSN Research Centre':$first='RC';break;
     }
     if($res){
       echo json_encode(array('result'=>true,'staffid'=>$res['staffid'],'staffname'=>$res['staffname'],'dept' => $res['dept'],'desg'=>$res['desg'],'email'=>$res['email']));
     }else{
       echo json_encode(array('result'=>false));
     }
   }
}
public function get_student_info(){
    $this->form_validation->set_rules('staffid', 'Staff ID', 'trim|required|xss_clean');
    if($this->form_validation->run()==FALSE){
      echo validation_errors();
   }else{
     $staffid=$this->input->post('staffid');
     $student=$this->GM->get_student_info($staffid);
     if($student['program']==1111){
        $designation='Research Scholar';

     }else if($student['program']==2001 || $student['program']==2002 || $student['program']==2003 || $student['program']==4001 || $student['program']==4002 || $student['program']==4003 || $student['program']==4004 || $student['program']==4005 || $student['program']==6001 || $student['program']==6002 || $student['program']==8001)
     {
        $designation='PG';
      }else{
          $designation='UG';
        }

     if($student){
       echo json_encode(array('result'=>true,'staffid'=>$student['register_no'],'staffname'=>$student['name'],'dept' => $student['kdept'],'desg'=>$designation,'email'=>$student['email']));
     }else{
       echo json_encode(array('result'=>false));
     }
   }
}


// public function get_branch(){
//   $this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
//   if($this->form_validation->run()==FALSE){
//     echo validation_errors();
//  }else{
//     $degree=$this->input->post('degree');
//    $res= $this->GM->get_staff_info($this->session->userdata('username'));
//    //var_dump($res);
//   if($degree=='UG'){
//     switch($res['dept']){
//
//       case 'Civil Engineering':$dept='1001';break;
//       case 'Mechanical Engineering':$dept='1002';break;
//       case 'Chemical Engineering':$dept='1003';break;
//       case 'Electrical and Electronics Engineering':$dept='3001';break;
//       case 'Electronics and Communication Engineering':$dept='3002';break;
//       case 'Biomedical Engineering':$dept='3003';break;
//       case 'Computer Science and Engineering':$dept='5001';break;
//       case 'Information Technology':$dept='5002';break;
//       default:$dept='';break;
//     }
//    }else if($degree=='PG'){
//      switch($res['dept']){
//
//        case 'Civil Engineering':$dept='2003';break;
//        case 'Mechanical Engineering':$dept='2001|2002';break;
//        case 'Chemical Engineering':$dept='1003';break;
//        case 'Electrical and Electronics Engineering':$dept='4001';break;
//        case 'Electronics and Communication Engineering':$dept='4002|4003|4004';break;
//        case 'Biomedical Engineering':$dept='4005';break;
//        case 'Computer Science and Engineering':$dept='6001|7001';break;
//        case 'Information Technology':$dept='6002';break;
//        case 'Master of Business Administration':$dept='8001';break;
//        case 'Master of Business Administration':$dept='8001';break;
//        default:$dept='';break;
//      }
//
//    }
//    if($dept==''){
//      echo json_encode(array('result'=>false,'msg'=>'No course found'));
//    }else{
//      $subquery="program_id REGEXP '$dept'";
//
//      $this->db->select('distinct(program_id),program_name');
//      $this->db->where($subquery);
//      $this->db->order_by('program_id asc');
//      $query=$this->db->get('program');
//      $option ='';
//      if($query->num_rows() >0){
//          $option = '<option value=""> Choose Branch </option>';
//          foreach ($query->result() as $row) {
//              $option.= '<option value="'.$row->program_id.'">'.$row->program_name.'</option>';
//          }
//        }
//        echo json_encode(array('result'=>true,'msg'=>$option));
//      }
//    }
//
// }

// public function get_batch(){
//   $this->form_validation->set_rules('branch', 'branch', 'trim|required|xss_clean');
//   if($this->form_validation->run()==FALSE){
//     echo validation_errors();
//  }else{
//    $program=$this->input->post('branch');
//     $option ='';
//     $this->db->select('max(year_of_joining) as batch');
//     $this->db->where('program',$program);
//     $mbatch=$this->db->get('student');
//     $maxbatch=$mbatch->row()->batch;
//     $option = '<option value=""> Choose Batch </option>';
//   if($program==1000 || $program==1001 || $program==1002 || $program==1003 || $program==3001 || $program==3002 || $program==3003 || $program==5001 || $program==5002){
//    for($i=0;$i <4;$i++){
//      $batch=$maxbatch-$i;
//      $to=$batch+4;
//      $option.= '<option value="'.$batch.'">'.$batch.' - '.$to.'</option>';
//    }
//
// }else if($program==7001){
//   for($i=0;$i <5;$i++){
//     $batch=$maxbatch-$i;
//     $to=$batch+5;
//     $option.= '<option value="'.$batch.'">'.$batch.' - '.$to.'</option>';
//   }
//
// }else{
//   for($i=0;$i <2;$i++){
//     $batch=$maxbatch-$i;
//     $to=$batch+2;
//     $option.= '<option value="'.$batch.'">'.$batch.' - '.$to.'</option>';
//   }
//
// }
// echo $option;
// }
//
// }

public function get_batch()
{
    $this->form_validation->set_rules('degree', 'degree', 'trim|required|xss_clean');
    if($this->form_validation->run()==FALSE){
      echo validation_errors();
   }else{
     $degree=$this->input->post('degree');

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
    $this->db->order_by('year_of_joining desc');
    $query=$this->db->get('student');
    $option ='';
    if ($query->num_rows() >0) {
        $option = '<option value=""> Choose Batch </option>';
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
}
public function  get_students_batch_degree(){
  $this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
  $this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
  if($this->form_validation->run()==FALSE){
    echo validation_errors();
 }else{
   $degree=$this->input->post('degree');
   $batch=$this->input->post('batch');

   if($degree=='UG'){
      $program=array(1001,1002,1003,3001,3002,3003,5001,5002);
   }else if($degree=='PG'){
       $program=array(2001,2002,2003,4001,4002,4003,4004,4005,6001,6002);
   }else if($degree=='MBA'){
       $program=array(8001);
   }else{
       $program=array(7001);
   }
 }
 $res=$this->GM->get_students_batch_degree($program,$batch);
 echo $res;
}

public function get_mentor_report(){
    $this->form_validation->set_rules('degree', 'Degree', 'trim|required|xss_clean');
    $this->form_validation->set_rules('batch', 'Batch', 'trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			echo validation_errors();
		}else{
		$regno=$this->input->post('regno');
    $batch=$this->input->post('batch');
    $degree=$this->input->post('degree');
  	if(empty($regno)) {
				$regno=array();
				  // var_dump($this->input->post());
  	}
		$res=$this->SM->get_mentor_report($degree,$batch,$regno);
		echo json_encode($res);
		}
}
public function mentee_academic_details(){
  $this->load->view('staff/mentee_academic_details');
}
public function get_student_sem(){
  $this->form_validation->set_rules('regno', 'Register No', 'trim|required|xss_clean');
  if($this->form_validation->run()==FALSE){
    echo validation_errors();
  }else{
  $regno=$this->input->post('regno');
  $res=$this->SM->get_student_sem($regno);
  echo $res;
}
}
public function mentor_report(){
  $this->load->view('staff/mentor_report');
}
public function get_mentee_academic_report(){
  $this->form_validation->set_rules('regno', 'Register No', 'trim|required|xss_clean');
    $this->form_validation->set_rules('sem', 'Semester', 'trim|required|xss_clean');
  if($this->form_validation->run()==FALSE){
    echo validation_errors();
  }else{
    $regno=$this->input->post('regno');
      $sem=$this->input->post('sem');
      $this->db->select('distinct(registration_date) as regdate');
      $this->db->where(array('register_no'=>$regno,'semester'=>$sem));
      $query=$this->db->get('student_course_registration');
      if($query->num_rows() >0){
        $session=$query->row()->regdate;
      }

    if(strlen($regno)==13){
    $program=substr($regno,6,-3);
    }else{
    $program=substr($regno,2,-3);
    }
    	$student=$this->GM->get_student_info($regno);
      $result=$this->GM->get_esem_result_publish($program,$student['year_of_joining'],$student['section'], $session);
    if($result){
      $res=$this->SM->get_mentee_academic_report($regno,$session);
        echo json_encode($res);
    }else{
        echo json_encode(array('result'=>false,'msg'=>'Access Denied!'));
    }

}
}
public function faculty_research_claim(){
  $this->load->view('staff/faculty_research_claim');
  }

  public function get_faculty_research_claim(){
 $this->form_validation->set_rules('StartDate','Start Month','trim|required|xss_clean');
  $this->form_validation->set_rules('option','Option','trim|required|xss_clean');
 if ($this->form_validation->run() == FALSE) {
      echo validation_errors();
 } else
 {

 $startdate = $this->input->post('StartDate');
 $enddate=$this->input->post('EndDate');
 $staffid=$this->session->userdata('username');
  $option=$this->input->post('option');
 $this->SM->get_faculty_research_claim($startdate,$enddate,$staffid,$option);
 }
  }

  public function research_claim_approval(){
	  $this->load->view('staff/research_claim_approval');
	  }

		public function get_research_claim_approval(){
		$this->form_validation->set_rules('article','Article','trim|required|xss_clean');
	  $this->form_validation->set_rules('fmonth','From','trim|required|xss_clean');
    // $this->form_validation->set_rules('tmonth','To','trim|required|xss_clean');
	  $this->form_validation->set_rules('staffid','Staff ID','trim|required|xss_clean');

	 if ($this->form_validation->run() == FALSE) {
      	echo validation_errors();
	 } else
	 {
	 $article= $this->input->post('article');
	 $fmonth = $this->input->post('fmonth');
   $tmonth = $this->input->post('tmonth');
	 $staffid=$this->input->post('staffid');
	 $res = $this->SM->get_research_claim_approval($article,$fmonth,$staffid,$tmonth);
		 echo json_encode($res);
	 }
		  }

      public function research_claim_approval_action(){
        $this->form_validation->set_rules('article_id','Article','trim|required|xss_clean');
        $this->form_validation->set_rules('status','Status','trim|required|xss_clean');
        $this->form_validation->set_rules('staffid','Staff ID','trim|required|xss_clean');

       if ($this->form_validation->run() == FALSE) {
            echo validation_errors();
       } else
       {
       $article= $this->input->post('article_id');
       $status = $this->input->post('status');
       $staffid=$this->input->post('staffid');
       $res = $this->SM->research_claim_approval_action($staffid,$article,$status);
         echo json_encode($res);
       }
      }
      public function research_publications(){
    	  $this->load->view('staff/research_publications');
    	  }

    		public function get_research_publications_report(){
    			$this->form_validation->set_rules('article','Article','trim|required|xss_clean');
    	 $this->form_validation->set_rules('dept','Department','trim|required|xss_clean');
    	 $this->form_validation->set_rules('startdate','Start Month','trim|required|xss_clean');
    	  $this->form_validation->set_rules('enddate','End Month','trim|required|xss_clean');
    		 $this->form_validation->set_rules('index','Index','trim|required|xss_clean');
    	 if ($this->form_validation->run() == FALSE) {
          	echo validation_errors();
    	 } else
    	 {
    		 $article= $this->input->post('article');
    	 $dept = $this->input->post('dept');
    	 $startdate = $this->input->post('startdate');
    	 $enddate=$this->input->post('enddate');
    	 $index=$this->input->post('index');
    	 $staffid=$this->input->post('staffid');

       $peer = $this->input->post('peer');
      $publish_type=$this->input->post('publish_type');
      $quartiles=$this->input->post('quartiles');
      $cfr=$this->input->post('cfr');
    	 $res = $this->SM->get_research_publications_report($article,$dept,$startdate,$enddate,$index,$staffid,$peer,$publish_type,$quartiles,$cfr);
    		 echo json_encode($res);
    	 }
    		  }
          public function get_research_publications_report_data(){
            $this->form_validation->set_rules('tab','tab','trim|required|xss_clean');
              if ($this->form_validation->run() == FALSE) {
                   echo validation_errors();
              }else
              {
                  $tab=$this->input->post('tab');
                  $res=$this->session->userdata($tab);
                  echo $res;
              }
          }

          public function department_research_report(){
            $this->load->view('staff/department_research_report');
            }

            public function get_department_research_report(){
              $this->form_validation->set_rules('article','Article','trim|required|xss_clean');
           $this->form_validation->set_rules('dept','Department','trim|required|xss_clean');
           $this->form_validation->set_rules('startdate','Start Month','trim|required|xss_clean');
            $this->form_validation->set_rules('enddate','End Month','trim|required|xss_clean');
             $this->form_validation->set_rules('index','Index','trim|required|xss_clean');
           if ($this->form_validation->run() == FALSE) {
                echo validation_errors();
           } else
           {
             $article= $this->input->post('article');
           $dept = $this->input->post('dept');
           $startdate = $this->input->post('startdate');
           $enddate=$this->input->post('enddate');
           $index=$this->input->post('index');
           $staffid=$this->input->post('staffid');
           $res = $this->SM->get_department_research_report($article,$dept,$startdate,$enddate,$index,$staffid);
             echo json_encode($res);
           }
              }

  public function get_faculty_research_publications_data(){
    $this->form_validation->set_rules('tab','tab','trim|required|xss_clean');
      if ($this->form_validation->run() == FALSE) {
           echo validation_errors();
      }else
      {
          $tab=$this->input->post('tab');
          $res=$this->session->userdata($tab);
          echo $res;
      }
  }

  public function class_wise_academic_standing(){
    $this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
      $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
        $this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');

  if ($this->form_validation->run() == FALSE) {
       $this->load->view('staff/academic_standings');

    ///  echo validation_errors();
  } else
  {
    $regulation = $this->input->post('regulation');
    $branch = $this->input->post('branch');
    $batch = $this->input->post('batch');
    $section = $this->input->post('section');
    $staffid=$this->session->userdata('username');
    $cycle=$this->session->userdata('cycle');
     $staffid=$this->session->userdata('username');


              $where=array('cycle_date'=>$cycle,'phase >='=>3);
             $this->db->select('cycle_date');
             $this->db->where($where);
            $msql=$this->db->get('cycle');
            if($msql->num_rows() !=1){
              $this->db->select('max(cycle_date) as cycle');
              $this->db->where(array('cycle_date <'=>$cycle));
              $msql2=$this->db->get('cycle');
              $cycle=$msql2->row()->cycle;

          }
//print_r($this->db->last_query());
            //echo $cycle;
	//$this->SM->set_progress($program=null,$batch=null,$section=null,$tab='progress_classwise_academic_standing');
          $res=$this->SM->class_wise_academic_standing($cycle,$regulation,$branch,$batch,$section);

         echo json_encode($res);
}
}



public function get_progress(){
		$program = $this->input->post('program');
		$batch   = $this->input->post('batch');
		$section   = $this->input->post('section');
		$tab = $this->input->post('tab');
	  $res= $this->SM->get_progress($program,$batch,$section,$tab);
	 	echo json_encode($res);
}
public function get_staff_subject_info(){
  $this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
    $this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
       echo validation_errors();
} else
{
  $staffid = $this->input->post('staffid');
  $cycle = $this->input->post('cycle');
//var_dump( $this->input->post());
  $res=$this->SM->get_staff_subject_info($staffid,$cycle);
  	echo json_encode($res);
}
}
// public function external_subject_experts(){
//     $this->load->view('staff/subject_experts');
// }
public function get_subjects(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
    	$this->form_validation->set_rules('staffid','Staffid','trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				echo validation_errors();
			} else
			{
				    $cycle = $this->input->post('cycle');
            $staffid = $this->input->post('staffid');
						$res=$this->GM->get_staff_subjects($staffid,$cycle);
						echo $res;
			}
}
public function get_external_subject_experts(){
  $this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
      $this->form_validation->set_rules('subject_code','Subject Code','trim|required|xss_clean');
    if ($this->form_validation->run() == FALSE) {
      echo validation_errors();
    } else
    {
          $cycle = $this->input->post('cycle');
            $subject = $this->input->post('subject_code');
          $res=$this->SM->get_external_subject_experts($subject,$cycle);
          echo json_encode($res);
    }
}
public function subject_experts(){
  $this->load->view('staff/subject_experts');
}
public function add_subject_experts(){
		$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
    $this->form_validation->set_rules('subject','Subject','trim|required|xss_clean');
    $this->form_validation->set_rules('salutation[]','salutation','trim|xss_clean');
    $this->form_validation->set_rules('fname[]','First Name','trim|xss_clean');
    $this->form_validation->set_rules('lname[]','Last Name','trim|xss_clean');
    $this->form_validation->set_rules('desg[]','Designation','trim|xss_clean');
    $this->form_validation->set_rules('desg2[]','Designation','trim|xss_clean');
    $this->form_validation->set_rules('dept[]','Department','trim|xss_clean');
    $this->form_validation->set_rules('dept2[]','Department','trim|xss_clean');
    $this->form_validation->set_rules('institution[]','Institution','trim|xss_clean');
    $this->form_validation->set_rules('address[]','Address','trim|xss_clean');
    $this->form_validation->set_rules('mobile[]','Mobile','trim|xss_clean');
      $this->form_validation->set_rules('email[]','Email','trim|xss_clean');
			if ($this->form_validation->run() == FALSE) {
				//
       echo validation_errors();
			} else
			{

				    $cycle = $this->input->post('cycle');
            $subject = $this->input->post('subject');
            $staffid = $this->session->userdata('username');
            $salutation=$this->input->post('salutation');
            $fname=$this->input->post('fname');
            $lname=$this->input->post('lname');
            $desg=$this->input->post('desg');
            $desg2=$this->input->post('desg2');
            $dept=$this->input->post('dept');
            $dept2=$this->input->post('dept2');
            $institution=$this->input->post('institution');
            $address=$this->input->post('address');
            $email=$this->input->post('email');
            $mobile=$this->input->post('mobile');
						$res=$this->SM->add_external_subject_experts($staffid,$subject,$salutation,$fname,$lname,$desg,$desg2,$dept,$dept2,$institution,$address,$email,$mobile,$cycle);
					 echo json_encode($res);

			}
}
public function approve_subject_experts(){
  $this->form_validation->set_rules('cycle','Cycle','trim|xss_clean');
  if ($this->form_validation->run() == FALSE) {
     $this->load->view('staff/subject_experts_approve');
  } else
  {
    $cycle = $this->input->post('cycle');
    $res=$this->SM->approve_subject_experts($cycle);
    echo json_encode($res);
  }

}

public function subject_experts_approve(){
  $this->form_validation->set_rules('cycle','Cycle','trim|xss_clean');
  //$this->form_validation->set_rules('internal','Internal','trim|xss_clean');
    //$this->form_validation->set_rules('external','External','trim|xss_clean');
  if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
  } else
  {
    $cycle = $this->input->post('cycle');
    $internal = $this->input->post('internal');
    $external = $this->input->post('external');
    $res=$this->SM->subject_experts_approve($internal,$external,$cycle);
    echo json_encode($res);
  }

}
public function subject_experts_pdf($staffid,$subject_code,$cycle){
  $this->SM->subject_experts_pdf($staffid,$subject_code,$cycle);
}
public function phd_subject_list(){
		$this->load->view('staff/phd_subject_list');
}
public function get_phd_subject_list($cycle){
	$this->SM->get_phd_subject_list($cycle);

}
public function academic_performance_quota_wise(){
  $this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
    $this->form_validation->set_rules('branch','Branch','trim|required|xss_clean');
      $this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
         $this->form_validation->set_rules('quota','Quota','trim|required|xss_clean');
if ($this->form_validation->run() == FALSE) {
     $this->load->view('staff/academic_performance_quota_wise');

  ///  echo validation_errors();
} else
{
  $regulation = $this->input->post('regulation');
  $branch = $this->input->post('branch');
  $batch = $this->input->post('batch');
  $section = $this->input->post('section');
  $quota = $this->input->post('quota');
  $staffid=$this->session->userdata('username');
  $cycle=$this->session->userdata('cycle');


            $where=array('cycle_date'=>$cycle,'phase >='=>3);
           $this->db->select('cycle_date');
           $this->db->where($where);
          $msql=$this->db->get('cycle');
          if($msql->num_rows() !=1){
            $this->db->select('max(cycle_date) as cycle');
            $this->db->where(array('cycle_date <'=>$cycle));
            $msql2=$this->db->get('cycle');
            $cycle=$msql2->row()->cycle;

        }
        $res=$this->CM->academic_performance_quota_wise($cycle,$regulation,$branch,$batch,$section,$quota);

       echo json_encode($res);
}
}
public function consolidated_academic_performance_quota_wise(){
  $this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
    $this->form_validation->set_rules('degree','degree','trim|required|xss_clean');
      //$this->form_validation->set_rules('batch[]','Batch','trim|xss_clean');
			    $this->form_validation->set_rules('batch','Batch','trim|xss_clean');
         $this->form_validation->set_rules('quota[]','Quota','trim|xss_clean');
if ($this->form_validation->run() == FALSE) {
     $this->load->view('staff/consolidated_academic_performance_quota_wise');

  ///  echo validation_errors();
} else
{
  $regulation = $this->input->post('regulation');
  $degree = $this->input->post('degree');
  $batch = $this->input->post('batch');
  $quota = $this->input->post('quota');
	$cycle=$this->input->post('cycle');
	if($cycle=='' || $cycle==NULL){
		$cycle=$this->session->userdata('cycle');
		$where=array('cycle_date'=>$cycle,'phase >='=>3);
	 $this->db->select('cycle_date');
	 $this->db->where($where);
	$msql=$this->db->get('cycle');
	if($msql->num_rows() !=1){
		$this->db->select('max(cycle_date) as cycle');
		$this->db->where(array('cycle_date <'=>$cycle));
		$msql2=$this->db->get('cycle');
		$cycle=$msql2->row()->cycle;

    }
	}

		//var_dump($this->input->post());
	// if(empty($batch)) {
	// 		$batch=array();
	// }
	if(empty($quota)) {
			$quota=array();
	}

        $res=$this->CM->consolidated_academic_performance_quota_wise($cycle,$regulation,$degree,$batch,$quota);
          	//print_r($this->session);
       echo json_encode($res);
}
}

public function get_gconsolidated_academic_performance_quota_wise_data(){
	$this->form_validation->set_rules('tab','tab','trim|required|xss_clean');
		if ($this->form_validation->run() == FALSE) {
				 echo validation_errors();
		}else
		{
				$tab=$this->input->post('tab');
				$res=$this->session->userdata($tab);

	     //	echo $res;
				if($this->session->userdata($tab)){
					echo json_encode(array('result'=>true,'msg'=>$res));
				}else{
					 echo json_encode(array('result'=>false,'msg'=>"No Data"));
				}

		}
}
public function erp_cat_marks(){
		$this->load->view('staff/erp_cat_marks');
}
public function erp_endsem_results(){
		$this->load->view('staff/erp_endsem_results');
}

public function get_erp_cat_marks(){
  $this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
  $this->form_validation->set_rules('degree','degree','trim|required|xss_clean');
	$this->form_validation->set_rules('batch','Batch','trim|xss_clean');
  $this->form_validation->set_rules('cycle','Cycle','trim|xss_clean');
  $this->form_validation->set_rules('sem','Semester','trim|xss_clean');
  $this->form_validation->set_rules('cat','Semester','trim|xss_clean');
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{
  $regulation = $this->input->post('regulation');
  $degree = $this->input->post('degree');
  $batch = $this->input->post('batch');
  $sem = $this->input->post('sem');
  $cat = $this->input->post('cat');
	$cycle=$this->input->post('cycle');
        $res=$this->SM->get_erp_cat_marks($cycle,$degree,$regulation,$batch,$sem,$cat);
          	//print_r($this->session);
       echo json_encode($res);
}
}
public function get_erp_endsem_results(){
  $this->form_validation->set_rules('regulation','Regulation','trim|required|xss_clean');
  $this->form_validation->set_rules('degree','degree','trim|required|xss_clean');
	$this->form_validation->set_rules('batch','Batch','trim|xss_clean');
  $this->form_validation->set_rules('cycle','Cycle','trim|xss_clean');
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{
  $regulation = $this->input->post('regulation');
  $degree = $this->input->post('degree');
  $batch = $this->input->post('batch');
	$cycle=$this->input->post('cycle');
        $res=$this->SM->get_erp_endsem_results($cycle,$degree,$regulation,$batch);
          	//print_r($this->session);
       echo json_encode($res);
}
}
public function research_guidance(){
$this->load->view('staff/research_guidance');
}
public function get_students_phd(){
  $res=$this->GM->get_students_phd();
   echo $res;
}
public function save_research_guidance(){
   $this->form_validation->set_rules('regno','Register No.','trim|required|xss_clean');
  $this->form_validation->set_rules('title','title','trim|required|xss_clean');
	$this->form_validation->set_rules('pmonth','Month','trim|xss_clean');
  $this->form_validation->set_rules('pyear','Year','trim|xss_clean');
  $this->form_validation->set_rules('mode','Mode','trim|xss_clean');
  $this->form_validation->set_rules('status','Status','trim|xss_clean');
  //var_dump($this->input->post());
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{

  $regno = $this->input->post('regno');
  $title = $this->input->post('title');
  $month = $this->input->post('pmonth');
	$year=$this->input->post('pyear');
   $mode = $this->input->post('mode');
	$status=$this->input->post('status');

                              $path=FCPATH.'Provisional Admission Letter';
                               $temp = explode(".", $_FILES["afile"]["name"]);
                               $new_name = $regno.'.'.end($temp);
                              $config['file_name']            = $new_name;
                               $config['upload_path']          = $path;
                               $config['remove_spaces']        = TRUE;
                               $config['allowed_types']        = 'pdf';
                               $config['max_size']             = 20000;
                               $config['max_height']           = 3840;
                               $config['max_width']            = 2480;
                               $config['min_height']           = 531;
                                $config['min_width']           = 413;
                               $config['overwrite']            = TRUE;
                               $this->upload->initialize($config);

                              if (!is_dir($path)) {
                                mkdir($path, 0777, TRUE);
                               }

                                  if(file_exists($path.'/'.$new_name)){
                                    unlink($path.'/'.$new_name);
                                 }
                              $this->upload->do_upload('afile');
   $res=$this->SM->save_research_guidance($regno,$title, $month, $year, $mode, $status, $new_name);
          	//print_r($this->session);
       echo json_encode($res);


}

}
public function get_research_guidance_details(){
    $res=$this->SM->get_research_guidance_details();
    echo $res;

}
public function delete_research_guidance(){
   $this->form_validation->set_rules('regno','Register No.','trim|required|xss_clean');
  //var_dump($this->input->post());
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{

  $regno = $this->input->post('regno');
   $res=$this->SM->delete_research_guidance($regno);
       echo json_encode($res);
}
}
public function conference_organized(){
$this->load->view('staff/conference_organized');
}
/*public function save_conference_organized(){
   $this->form_validation->set_rules('event','Event Name','trim|required|xss_clean');
  $this->form_validation->set_rules('organizer','Organizer','trim|required|xss_clean');
	$this->form_validation->set_rules('from','From Date','trim|xss_clean');
  $this->form_validation->set_rules('to','To Date','trim|xss_clean');
  $this->form_validation->set_rules('classification','Classification','trim|xss_clean');
  $this->form_validation->set_rules('type','Type','trim|required|xss_clean');
  //var_dump($this->input->post());
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{

  $event = $this->input->post('event');
  $organizer = $this->input->post('organizer');
  $from = $this->input->post('from');
	$to=$this->input->post('to');
   $classification = $this->input->post('classification');
   $id = $this->input->post('tid');
   $type = $this->input->post('type');
   if($id== '') $id=NULL;

   $res=$this->SM->save_conference_organized($event,$organizer,$from,$to,$classification,$type,$id);          	//print_r($this->session);
       echo json_encode($res);
}

}*/
public function save_conference_organized() {

    $this->form_validation->set_rules('event','Event Name','trim|required|xss_clean');
    $this->form_validation->set_rules('organizer','Organizer','trim|required|xss_clean');
    $this->form_validation->set_rules('from','From Date','trim|xss_clean');
    $this->form_validation->set_rules('to','To Date','trim|xss_clean');
    $this->form_validation->set_rules('classification','Classification','trim|xss_clean');
    $this->form_validation->set_rules('type','Type','trim|required|xss_clean');

    if ($this->form_validation->run() == FALSE) {
        echo validation_errors();
        return;
    }

    $event         = $this->input->post('event');
    $organizer     = $this->input->post('organizer');
    $from          = $this->input->post('from');
    $to            = $this->input->post('to');
    $classification= $this->input->post('classification');
    $type          = $this->input->post('type');
    $id            = $this->input->post('tid');
    if ($id == '') $id = NULL;

    // SAVE NORMAL CONFERENCE ENTRY
    $res = $this->SM->save_conference_organized($event,$organizer,$from,$to,$classification,$type,$id);

    // INSERT ACTIVITY
    $this->SM->insert_conference_activity($event,$organizer,$from,$to,$classification,$type);

    echo json_encode($res);
}
public function get_conference_organized_details(){
    $res=$this->SM->get_conference_organized_details();
    echo $res;

}
public function delete_conference_organized(){
   $this->form_validation->set_rules('id','ID','trim|required|xss_clean');
  //var_dump($this->input->post());
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{

  $id = $this->input->post('id');
   $res=$this->SM->delete_conference_organized($id);
       echo json_encode($res);
}
}
public function citations_hindex(){
$this->load->view('staff/citations_hindex');
}
public function save_citations_hindex(){
   $this->form_validation->set_rules('gtotal_citations','Google Total Citations','trim|required|xss_clean');
  $this->form_validation->set_rules('ghindex','Google hindex','trim|required|xss_clean');
	$this->form_validation->set_rules('gcurrent_citation','Google Current Citation','trim|xss_clean');
     $this->form_validation->set_rules('stotal_citations','Scopus Total Citations','trim|required|xss_clean');
  $this->form_validation->set_rules('shindex','Scopus hindex','trim|required|xss_clean');
	$this->form_validation->set_rules('scurrent_citation','Scopus Current Citation','trim|xss_clean');
  //var_dump($this->input->post());
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{

  $gtotal_citations = $this->input->post('gtotal_citations');
  $ghindex = $this->input->post('ghindex');
  $gcurrent_citation = $this->input->post('gcurrent_citation');

   $stotal_citations = $this->input->post('stotal_citations');
  $shindex = $this->input->post('shindex');
  $scurrent_citation = $this->input->post('scurrent_citation');
   $id = $this->input->post('tid');
   if($id== '') $id=NULL;

   $res=$this->SM->save_citations_hindex($gtotal_citations,$ghindex,$gcurrent_citation,$stotal_citations,$shindex,$scurrent_citation,$id);          	//print_r($this->session);
       echo json_encode($res);


}

}
public function get_citations_hindex_details(){
    $res=$this->SM->get_citations_hindex_details();
    echo $res;

}
public function delete_citations_hindex(){
   $this->form_validation->set_rules('id','ID','trim|required|xss_clean');
  //var_dump($this->input->post());
if ($this->form_validation->run() == FALSE) {
     echo validation_errors();
} else
{

  $id = $this->input->post('id');
   $res=$this->SM->delete_citations_hindex($id);
       echo json_encode($res);
}
}

public function ko(){



    $res=$this->GM->get_CGPA(3122225001703,5,'2024-11-01');

}



}





