<?php
if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'AU');
        //	$this->load->model('Register_model','RM');
    //	$this->load->model('Student_model','SM');
    }
    public function index()
    {
         $this->load->view('index');
    }
    public function encode(){
      $this->form_validation->set_rules('data', 'Data', 'trim|required|xss_clean');
      if ($this->form_validation->run() == false) {
          echo validation_errors();
      } else {
        $data = $this->input->post('data');
        $res=  $this->AU->encode($data);
        $arr=array('data'=>$res);
          echo json_encode($arr);
      }

    }
    public function decode($data){
        $res = $this->AU->decode($data);
        $arr=array('data'=>$res);
       return  $arr;

    }
    //Start of Login Module
    public function auth_staff()
    {
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('otp', 'OTP', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            echo validation_errors();
        } else {
            $name = $this->input->post('username');
            $password = $this->input->post('password');
            $otp = $this->input->post('otp');
            $result=$this->AU->auth_otp($name, $otp);
            if ($result['result']==true) {
                $res = $this->AU->auth_staff_otp($name, $password);
                if ($res['status'] == 2) {
                    $data = array('l_username' => $this->AU->encode($name), 'l_password' => $password, 'user' => 'staff');
                    $this->session->set_userdata($data);
                    $arr= array('result'=>false,'msg'=>'You have already logged in from different machine.','status'=>2);
                } elseif ($res['status'] == 1) {
                    $arr= array('result'=>true,'msg'=>'Login Success!','status'=>1);
                } else {
                    $arr= array('result'=>false,'msg'=>'Login Failed!','status'=>0);
                }
            } else {
                $arr= array('result'=>false,'msg'=>$result['msg'],'status'=>0);
            }
            echo json_encode($arr);
        }
    }
    public function staff()
    {
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            if ($this->session->userdata('logged_in')) {
                if( $this->session->userdata('is_clerk') ==true){
                  redirect("clerk/dashboard");
                }else{
                  redirect("staff/dashboard");
                }
            } else {
                $this->load->view('staff/login');
            }
        } else {
            $name = $this->input->post('username');
            $password = $this->input->post('password');
            $this->session->set_userdata('susername',$name);
            $res = $this->AU->auth_staff($name, $password);
            echo json_encode($res);
        }
    }
    public function check_database_staff()
    {
        $name = $this->input->post('username');
        $password = $this->input->post('password');
      //  $this->session->set_userdata('susername',$name);
        $res = $this->AU->auth_staff_otp($name, $password);
        if ($res == 0) {
            $this->form_validation->set_message('check_database_staff', 'Invalid Employee Code or Password');
            return false;
        } elseif ($res == 1) {
            return true;
        } else {
            $data = array('l_username' => $this->AU->encode($name), 'l_password' => $password, 'user' => 'staff');
            $this->session->set_userdata($data);
            redirect('login/logout_all');
          //  redirect('Login/logout_all_machine');
          //  $this->form_validation->set_message('check_database_staff', 'You have already logged in from different machine.');
           //return false;
        }
    }
    public function student()
    {
    //  var_dump($this->input->post());
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean|callback_check_database_student');
        if ($this->form_validation->run() == false) {
            if ($this->session->userdata('logged_in')) {
                redirect("Student/dashboard");
            }
            $this->load->view('student/login');
        } else {
            redirect('Student/dashboard');
        }
    }
    public function check_database_student()
    {
        $name = $this->input->post('username');
        $password = $this->input->post('password');
        $this->session->set_userdata('susername',$name);
        $res = $this->AU->auth_student($name, $password);
        if ($res == 0) {
            $this->form_validation->set_message('check_database_student', 'Invalid Register Number or Password');
            return false;
        } elseif ($res == 1) {
            return true;
        } else{
            $data = array('l_username' => $this->AU->encode($name), 'l_password' => $password, 'user' => 'student');
            $this->session->set_userdata($data);
            redirect('login/logout_all');
            // redirect('login/logout_all_machine');
            // $this->form_validation->set_message('check_database_student', 'You have already logged in from different machine.');
          //  return false;
        }
    }

    public function parent()
    {
    //  var_dump($this->input->post());
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', 'D.O.B', 'trim|required|xss_clean|callback_check_database_student_byparent');
        if ($this->form_validation->run() == false) {
            if ($this->session->userdata('logged_in')) {
                redirect("Parents/dashboard");
            }
            $this->load->view('parent/login');
        } else {
            redirect('Parents/dashboard');
        }
    }
    public function check_database_student_byparent()
    {
        $name = $this->input->post('username');
        $dob = $this->input->post('dob');
        $dobday = $this->input->post('dobday');
        $dobmonth = $this->input->post('dobmonth');
        $dobyear = $this->input->post('dobyear');
        $this->session->set_userdata('susername',$name);
        $this->session->set_userdata('sdobday',$dobday);
        $this->session->set_userdata('sdobmonth',$dobmonth);
        $this->session->set_userdata('sdobyear',$dobyear);
        $captcha = $this->input->post('captcha_code');
          $res = $this->AU->auth_student_byparent($name,$dob,$captcha);
          if ($res == 0) {
              $this->form_validation->set_message('check_database_student_byparent', 'Invalid Register Number or D.O.B or Captcha');
              return false;
          } elseif ($res == 1) {
              return true;
          } else{
              $data = array('l_username' => $this->AU->encode($name), 'l_password' => $dob,'l_captcha' => $captcha,'user' => 'parent');
              $this->session->set_userdata($data);
              redirect('login/logout_all_parent');
              // redirect('login/logout_all_machine');
              // $this->form_validation->set_message('check_database_student', 'You have already logged in from different machine.');
            //  return false;
          }


    }
    public function forgotpwd()
    {
        $data['error'] = null;
        $data['class'] ='text-danger';
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|callback_validate_user|valid_email');
        if ($this->form_validation->run() == false) {
            $data['table'] = null;
        } else {
            $data['table'] = 1;
            $username = $this->input->post('username');
            $this->form_validation->set_rules('code', 'Code', 'trim|required|xss_clean');
            $this->form_validation->set_rules('pwd', 'Password', 'trim|required|xss_clean');
            $this->form_validation->set_rules('cpwd', 'Confirm Password', 'trim|required|xss_clean|callback_validate_pwd');
            if ($this->form_validation->run() == false) {
                $this->AU->generate_rand_code($username);
            } else {
                $code = $this->input->post('code');
                $pwd = $this->input->post('pwd');
                $cpwd = $this->input->post('cpwd');
                $res = $this->AU->reset_password($username, $code, $pwd);
                if ($res == 1) {
                    $data['error'] = 'Password reset successful';
                    $data['class'] ='text-success';
                } else {
                    $data['error'] = $res;
                    $data['class'] ='text-danger';
                }
            }
        }
        $this->load->view('forgot_password', $data);
    }
    public function validate_pwd()
    {
        $pwd = $this->input->post('pwd');
        $cpwd = $this->input->post('cpwd');
        if ($pwd === $cpwd) {
            return true;
        } else {
            $this->form_validation->set_message('validate_pwd', 'Password and Confirm Password does not match');
            return false;
        }
    }
    public function validate_user()
    {
        $username = $this->input->post('username');
        if ($this->AU->valid_user_email($username)) {
            return true;
        } else {
            $this->form_validation->set_message('validate_user', 'If the provided Email ID is correct, Email will be sent');
            return false;
        }
    }
    public function logout_all_machine()
    {
        $this->load->view('logout_all');
    }
    public function logout_all()
    {
        $name = $this->session->userdata('l_username');
        $password = $this->session->userdata('l_password');
        $user = $this->session->userdata('user');
        if (isset($name) && isset($password)) {
            $data = array('l_username' => null, 'l_password' => null, 'user' => null);
            $this->session->set_userdata($data);
            $name = $this->AU->decode($name);
            $this->AU->logout_all_machine($name, $user);
            if ($user == 'staff') {
                $res=$this->AU->auth_staff_otp($name, $password);
                if ($res['status']==1) {
                    redirect('Staff/dashboard');
                } else {
                    redirect('Login/auth_staff');
                }
            } elseif ($user == 'student') {
                if ($this->AU->auth_student($name, $password) == 1) {
                    redirect('Student/dashboard');
                } else {
                    redirect('Login/student');
                }
            }
        } else {
            redirect('Home');
        }
    }
    public function logout_all_parent()
    {
        $name = $this->session->userdata('l_username');
        $password = $this->session->userdata('l_password');
        $captcha=$this->session->userdata('l_captcha');
        if (isset($name) && isset($password) && isset($captcha)) {
            $data = array('l_username' => null, 'l_password' => null,'l_captcha'=>null, 'user' => null);
            $this->session->set_userdata($data);
            $name = $this->AU->decode($name);
            $this->AU->logout_all_machine_parent($name);
                if ($this->AU->auth_student_byparent($name, $password,$captcha) == 1) {
                    redirect('Parents/dashboard');
                } else {
                    redirect('Login/parent');
                }

        } else {
            redirect('Home');
        }
    }
    public function logout()
    {
      header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
      header("Cache-Control: post-check=0, pre-check=0", false);
      header("Pragma: no-cache");
      header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
      header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        $this->session->sess_destroy();
        delete_cookie(1);
        if($this->session->userdata('is_student')==true){
          $this->db->where(array('username'=>$username,'role'=>'Student'));
          $this->db->delete('active_users');
        }else if($this->session->userdata('is_parent')==true){
          $this->db->where(array('username'=>$username,'role'=>'Parent'));
          $this->db->delete('active_users');
        }else{
          $this->db->where(array('username'=>$username));
          $this->db->delete('active_users');
        }
        $res=$this->AU->logout($this->session->userdata('username'));
        redirect('Home');
        // if ($res) {
        //     if ($this->session->userdata('role')=='student') {
        //         redirect('Login/student');
        //     } else {
        //         redirect('Login/staff');
        //     }
        // }
    }
    public function change_password()
    {
        $this->form_validation->set_rules('current', 'Current Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('newp', 'New Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('confirm', 'Confirm Password', 'trim|required|xss_clean|callback_check_update_password');
        if ($this->form_validation->run() == false) {
            $data['error']=validation_errors();
        } else {
			     $data['error']='Password Resetted successfully';
        }
            if ($this->session->userdata('is_staff')==true) {
                $this->load->view('staff/change_password',$data);
            } elseif ($this->session->userdata('is_student')==true) {
                $this->load->view('student/change_password',$data);
            }
    }
    public function reset_password()
    {
      //  $this->form_validation->set_rules('current', 'Current Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('newp', 'New Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('confirm', 'Confirm Password', 'trim|required|xss_clean|callback_check_reset_password');
        if ($this->session->userdata('is_staff')==true) {
          if ($this->form_validation->run() == false) {
              $this->load->view('staff/reset_password');
          } else {
              redirect('staff');
          }
        } elseif ($this->session->userdata('is_student')==true) {
          if ($this->form_validation->run() == false) {
              $this->load->view('student/reset_password');
          } else {
              redirect('Student');
          }
        }
    }
    public function check_reset_password()
    {
      //  $old = $this->input->post('current');
        $newp = $this->input->post('newp');
        $confirm = $this->input->post('confirm');
        if ($newp !== $confirm) {
            $this->form_validation->set_message('check_reset_password', 'New Password and Confirm Password does not match');
            return false;
        } else {
            // if ($this->AU->password_reset($this->session->userdata('username'), $old, $newp)) {
              if ($this->AU->password_reset($this->session->userdata('username'), $newp)) {
                $this->form_validation->set_message('check_reset_password', 'Password Resetted successfully');
                return true;
            }
             else {
            //     $this->form_validation->set_message('check_reset_password', 'Incorrect old password');
                return false;
            }
        }
    }
    public function check_update_password()
    {
        $old = $this->input->post('current');
        $newp = $this->input->post('newp');
        $confirm = $this->input->post('confirm');

        if ($newp !== $confirm) {
            $this->form_validation->set_message('check_update_password', 'New password and confirm password does not match');
            return false;
        } else {

                    if ($this->AU->change_password($this->session->userdata('username'), $old, $confirm)) {
                        $this->form_validation->set_message('check_update_password', 'Password updated successfully');
                        return true;
                    } else {
                        $this->form_validation->set_message('check_update_password', 'Incorrect old password');
                        return false;
                    }


        }
    }
    public function  check_password_history(){
      $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean');
      $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');
      if ($this->form_validation->run() != false) {
        $username=$this->input->post('username');
        $password=$this->input->post('password');
        $res=$this->AU->check_password_history($username , $password);
        if($res){
          $array=array('result'=>true,'msg'=>'This password is already used');
        }else{
            $array=array('result'=>false,'msg'=>'');
        }
        echo json_encode($array);
      }

    }


    public function check_login_status(){
      $username=$this->session->userdata('username');
      $login_id=$this->session->userdata('login_id');
      $res = $this->AU->check_login_status($username,$login_id);
      echo json_encode($res);
    }
    public function check_login_status_parent(){
      $username=$this->session->userdata('username');
      $login_id=$this->session->userdata('login_id');
      $res = $this->AU->check_login_status_parent($username,$login_id);
      echo json_encode($res);
    }
    public function email()
    {
        $message = '<html>
                            <head>
                            <title>LIBA - Forgot Password</title>
                            </head>
                            <body>
                            <p><b>LIBA - Forget Password</b>.Use this code to recover your password</p><br>
                                <h3>rashmika</h3>
                            <p>With Regards</p>
                            <p>>LIBA & Team</p>
                            </body>
                            </html>';
        $this->load->library('email');
        $this->email->set_newline("\r\n");
        $this->email->from('www.iop.liba.edu', 'LIBA'); // change it to yours
      $this->email->to('kovalankbtech@gmail.com');// change it to yours
      $this->email->subject('LIBA - Forgot Password');
        $this->email->message($message);
        if ($this->email->send()) {
            echo 'Email sent.';
        } else {
            show_error($this->email->print_debugger());
        }
    }
    public function check_user_login(){
    	$this->form_validation->set_rules('username','Username','trim|xss_clean|required');
      	$this->form_validation->set_rules('type','Type','trim|xss_clean|required');
    	if($this->form_validation->run()==FALSE){
    		echo validation_errors();
    	}else{
    		$username=$this->input->post('username');
        $type=$this->input->post('type');
    		$res=$this->AU->check_user_login($username,$type);
    		//var_dump($res);
    		echo json_encode($res);
    	}
    }
    public function check_user_otp(){
      $this->form_validation->set_rules('username','Username','trim|xss_clean|required');
      if($this->form_validation->run()==FALSE){
        echo validation_errors();
      }else{
        $username=$this->input->post('username');
        $res=$this->AU->check_user_otp($username);
        //var_dump($res);
        echo json_encode($res);
      }
    }
    public function emails()
    {
        require_once(APPPATH."third_party/vendor/swiftmailer/swiftmailer/lib/swift_required.php");
        //require_once 'APPPATH.third_party/vendor/autoload.php';
        $message = '<html>
                            <head>
                            <title>LIBA - Forgot Password</title>
                            </head>
                            <body>
                            <p><b>LIBA - Forget Password</b>.Use this code to recover your password</p><br>
                                <h3><strong>RASHMIKA MANDANA LOVE</strong></h3>
                            <p>With Regards</p>
                            <p>>LIBA & Team</p>
                            </body>
                            </html>';
        $subject='LIBA - Forgot Password';
        $usermail='kovalankbtech@gmail.com';
        //$res=$this->custom_email->sendMail($subject,$message, $usermail);
        $transport = (new Swift_SmtpTransport('smtp.gmail.com', 25))
       ->setUsername('itsmeviji00@gmail.com')
       ->setPassword('Vijikkovalan@10091993');
        // Create the Mailer using your created Transport
        $mailer = new Swift_Mailer($transport);
        // Create a message
        $message = (new Swift_Message('Wonderful Subject'))
          ->setFrom(['itsmeviji00@gmail.com' => 'LIBA'])
          ->setTo([$usermail])
          ->setBody($subject)
          ;
        // Send the message
        //$mailer->send($message);
        if ($mailer->send($message)) {
            echo 'Email sent.';
        } else {
            echo 'error';
        }
    }
    public function send()
    {
        // Load PHPMailer library
        $this->load->library('phpmailer_lib');
        // PHPMailer object
        $mail = $this->phpmailer_lib->load();
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host     = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'itsmeviji00@gmail.com';
        $mail->Password = 'Vijikkovalan@10091993';
        $mail->SMTPSecure = 'ssl';
        $mail->Port     = 465;
        $mail->setFrom('kovalan.annauniv@gmail.com', 'LIBA');
        $mail->addReplyTo('itsmeviji00@gmail.com', 'LIBA & Team');
        // Add a recipient
        $mail->addAddress('kovalankbtech@gmail.com');
        // Add cc or bcc
        //$mail->addCC('kovalank21@gmail.com');
        //$mail->addBCC('kovalankviji@gmail.com');
        // Email subject
        $mail->Subject = 'LIBA - Forgot Password';
        // Set email format to HTML
        $mail->isHTML(true);
        // Email body content
        // $mailContent = "<h1>Send HTML Email using SMTP in CodeIgniter</h1>
        // <p>This is a test email sending using SMTP mail server with PHPMailer.</p>";
        $message = '<html>
                            <head>
                            <title>LIBA - Forgot Password</title>
                            </head>
                            <body>
                            <p><b>LIBA - Forget Password</b>.Use this code to recover your password</p><br>
                                <h3><strong> Hai RASHMIKA MANDANA</strong></h3>
                            <p>With Regards</p>
                            <p>>LIBA & Team</p>
                            </body>
                            </html>';
        $mail->Body =$message;
        // Send email
        if (!$mail->send()) {
            echo 'Message could not be sent.';
            echo 'Mailer Error: ' . $mail->ErrorInfo;
        } else {
            echo 'Message has been sent kovalan';
        }
    }
    //
       public function student_login(){


      $this->db->select("*");
  //    $this->db->where('cycle_of_joining','2024-11-01');
      $this->db->where('year_of_joining',2024);
	   $this->db->where_in('program',array(1001,1002,1003,3001,3002,3003,5001,5002));
	   //$this->db->where('regulation',2024);
	  $this->db->where("register_no like '312224____8%'");
        $sql=$this->db->get('student');
      if($sql->num_rows() >0){
         $i=$u=0;
        foreach  ($sql->result() as $row) {
         $register_no=$row->register_no;
         $email=$row->emailid;
         $this->db->select("*");
         $this->db->where('username',$register_no);
         $sql2=$this->db->get('student_login');
         if($sql2->num_rows() ==0){
           $pwd = substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ', 1)), 0, 8);
           $p= hash('sha512', $pwd);

           $random_salt = hash('sha512', uniqid(mt_rand(1, mt_getrandmax()), true));
           $password = hash('sha512', $p.$random_salt);

           $data=array('username'=>$register_no,'email'=>$email,'password'=>$password,'salt'=>$random_salt,'timestamp'=>date('d-M-Y h:i:sa'),'ipadd'=>':::9','host'=>'Windows','status'=>0,'pwd'=>$pwd);
            $udata=array('password'=>$password,'salt'=>$random_salt,'timestamp'=>date('d-M-Y h:i:sa'),'ipadd'=>':::9','host'=>'Windows','status'=>0,'pwd'=>$pwd);
           $this->db->select('*');
           $this->db->where('username',$register_no);
           $query=$this->db->get('student_login');

           if($query->num_rows()==0){

             $this->db->insert('student_login',$data);
             $i++;
           }else{
             $this->db->set($udata);
             $this->db->where('username',$register_no);
             $this->db->update('student_login');
             $u++;
           }

         }

         echo $register_no.' '.$email.' '.'</br>';

        }
        if($i >0){
             echo "<script>alert($i Records Inserted)</script>";
        }
        if($u >0){
             echo "<script>alert($u Records Updated)</script>";
        }
      }
    }

    public function pwd_history()
    {

        $this->db->select('*');
        $query = $this->db->get('student_login');
        $i=$u=0;
        foreach ($query ->result() as $row) {
            $password = $row->password;
            $salt = $row->salt;
          //  $password = hash('sha512', $db_password.$salt);


                 $this->db->select('*');
                 $this->db->where('username',$row->username);
                 $query2 = $this->db->get('password_history');
                 if($query2->num_rows()==0){
                    $data=array('username'=>$row->username,'password'=>$password,'salt'=>$salt,'time'=>date('d-m-Y h:i:s'));
                   $this->db->insert('password_history',$data);
                   $i++;
                 }else{
                   $udata=array('password'=>$password,'salt'=>$salt,'time'=>date('d-m-Y h:i:s'));
                   $this->db->set($udata);
                   $this->db->where('username',$row->username);
                   $this->db->update('password_history');
                   $u++;
                 }
                // echo $row->username.' '.$password.' </br>';

                }
                if($i >0){
                     echo "<script>alert($i Records Inserted)</script>";
                }
                if($u >0){
                     echo "<script>alert($u Records Updated)</script>";
                }
              }

              /**
                   * FUNCTION TO GENERATE CAPTCHA CODE
                   * */
                  public function captcha($url=0){
                    //error_reporting(E_ALL);
                    //ini_set('display_errors', 1);
                      $font = APPPATH.'plugins/arial.ttf';
                      $str = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
                      $shuffled = str_shuffle($str);
                      $captcha_code = substr($shuffled,1,6);
                    //  echo $captcha_code;
                      $this->session->unset_userdata('captcha_code');
                      $this->session->set_userdata('captcha_code',$captcha_code);
                      $target_layer = @imagecreatetruecolor(150, 45) or die("Cannot Initialize new GD image stream");

                      //set background and allocate drawing colours
                      $background = imagecolorallocate($target_layer, 0x66, 0xCC, 0xCC);
                    //  $background = imagecolorallocate($target_layer, 0xC0,0xC0,0xC0);

                      imagefill($target_layer, 0, 0, $background);
                      $linecolor = imagecolorallocate($target_layer, 0x80,0x80,0x80);
                      $textcolor1 = imagecolorallocate($target_layer, 0x00, 0x00, 0x00);
                      $textcolor2 = imagecolorallocate($target_layer, 0xFF, 0xFF, 0xFF);

                      // draw random lines on canvas
                      for($i=0; $i < 8; $i++) {
                          imagesetthickness($target_layer, rand(10,18));
                          imageline($target_layer, rand(0,120), 0, rand(0,120), 30 , $linecolor);
                      }

                      $length = strlen($captcha_code);
                      $x = 15;
                      for ($i = 0; $i<$length; $i++ ){
                          $textcolor = ($i % 2) ? $textcolor1 : $textcolor2;
                          $char = substr($captcha_code,$i,1);
                        //  imagettftext($target_layer, 20, rand(-30,30), $x, rand(20, 42), $textcolor, $font, $char);// previous style
                          imagettftext($target_layer, 20, 0, $x, 30, $textcolor, $font, $char);
                          $x += 20;
                      }

                   ob_clean();//imporatant for display images in browser
                    header("Content-Type: image/jpeg");
                    imagejpeg($target_layer);
                    imagedestroy($target_layer);
                    ob_end_flush();

                  }

    public function sendmail(){
      $this->db->select("a.register_no,a.name,a.emailid,b.pwd");
      $this->db->from('student a');
      $this->db->join('student_login b','a.register_no=b.username');
     // $this->db->where_in('a.program',array(8001));
	 $this->db->where_in('a.program',array(1001,1002,1003,3001,3002,3003,5001,5002,7001));
	  $this->db->where("register_no like '312224____7%'");
	  // $this->db->where('a.year_of_joining',2025);
	//  $this->db->where_not_in('a.program',array(1111));
	//  $this->db->where('b.timestamp like "%08-Oct-2024%"');
     // $this->db->where('a.cycle_of_joining','2023-11-01');
     // $this->db->where('a.regulation',2025);
	  //$this->db->where('a.register_no ',3122237001002);
      $sql=$this->db->get();
      if($sql->num_rows() >0){
         foreach ($sql->result() as $row) {
        $register_no=$row->register_no;
        $name=strtoupper($row->name);
        $email=$row->emailid;
        $password=$row->pwd;
           $message='<html>
                              <head>
                              <title>SSN COE Photo Upload</title>
                              </head>
                              <body>
                              <p>Dear <b>'.$name.'</b>,</p><br>
                <p>Upload your photo by visting below link with given credentials</p>
                    <p><a href="https://coe.ssn.edu.in/Login/Student">Click here</a></p><br>
                <p><h3>Username: <strong>'.$register_no.'</strong></h3></p>
                <p><h3>Password: <strong>'.$password.'</strong></h3></p>
                              <p>With Regards</p>
                              <p>COE</p>
                              </body>
                              </html>';
         $subject='SSN COE - Photo Upload';
         $this->email->set_newline("\r\n");
         $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
         $this->email->to($email);// change it to yours
         $this->email->subject($subject);
         $this->email->set_mailtype('html');
         $this->email->message($message);
          $time=date("d-m-Y h:i:sa");
          echo 'Reg No: '.$register_no.'  Name: '.$name.'  email: '.$email.'  Password: '.$password.'</br>';
         if($this->email->send()) {
          $this->db->select("*");
          $this->db->where("register_no",$register_no);
          $query=$this->db->get('sendmails');
          if($query->num_rows() ==1){
            $this->db->set(array("status"=>1,"time"=>$time));
            $this->db->where("register_no",$register_no);
            $this->db->update('sendmails');
          }else{
            $this->db->insert("sendmails",array("register_no"=>$register_no,"status"=>1,"time"=>$time));
          }
          //echo "Mail has sent to ".$register_no."</br>";
          } else {
            $this->db->select("*");
            $this->db->where("register_no",$register_no);
            $query=$this->db->get('sendmails');
            if($query->num_rows() ==0){
                $this->db->insert("sendmails",array("register_no"=>$register_no,"status"=>0,"time"=>$time));
            }
           echo "Mail not sent to ".$register_no."</br>";
         }
       }
      }
    } 
    public function reupload(){
     /* $this->db->select("a.register_no,a.name,a.emailid");
      $this->db->from('student a');
      $this->db->join('upload_photos b','a.register_no=b.register_no');
      $this->db->where_in('a.program',array(1001,1002,1003,3001,3002,3003,5001,5002,7001));
      //$this->db->where(array('a.year_of_joining'=>2022,'a.status'=>'active','b.status'=>0,'a.register_no'=>3122221001006));
	  $this->db->where(array('a.year_of_joining'=>2024,'a.status'=>'active','b.status'=>0));
	  $this->db->where_in('a.register_no',array(3122241001017,
      $this->db->order_by('a.register_no');
      $sql=$this->db->get();*/
	     $this->db->select("register_no,name,emailid");
	  /*$this->db->where_in('register_no',array(
	  3122241001017,3122241001004,3122241001003,3122241002015,3122241002026,3122241002030,3122241002053,3122241002065,3122241002067,3122241002069,3122241002092,3122241002093,3122241002098,3122241002107,3122241002112,
	  3122241002118,3122241002100,3122241002126,3122241002045,3122241002034,3122241003047,3122241003032,3122241003056,3122241003044,3122241003039,3122241003010,3122241003011,3122241003041,3122241003035,3122241003002,
	  3122243001084,3122243001086,3122243001027,3122243001079,3122243001018,3122243001081,3122243001003,3122243001011,3122243001083,3122243001117,3122243001052,3122243001113,3122243001092,3122243001049,3122243001068,
	  3122243001057,3122243001074,3122243001050,3122243001097,3122243001080,3122243001121,3122243002125,3122243002076,3122243002119,3122243002023,3122243002098,3122243002049,3122243002028,3122243002055,3122243002038,
	  3122243002065,3122243002093,3122243002115,3122243002067,3122243002096,3122243002024,3122243002007,3122243002062,3122243002126,3122243002033,3122243002026,3122243002063,3122243003057,3122243003015,3122243003012,
	  3122243003023,3122243003005,3122243003014,3122243003020,3122243003056,3122243003028,3122243003051,3122243003053,3122243003036,3122243003011,3122243003007,3122243003002,3122243003001,3122243003058,3122243003050,
	  3122245001005,3122245001013,3122245001019,3122245001026,3122245001029,3122245001031,3122245001032,3122245001041,3122245001055,3122245001064,3122245001073,3122245001074,3122245001078,3122245001084,3122245001088,
	  3122245001105,3122245001106,3122245001107,3122245001113,3122245001121,3122245001125,3122245001134,3122245001135,3122245001146,3122245001148,3122245001149,3122245001155,3122245001158,3122245001184,3122245001185,
	  3122245001200,3122245002004,3122245002006,3122245002008,3122245002014,3122245002016,3122245002017,3122245002019,3122245002023,3122245002024,3122245002030,3122245002043,3122245002052,3122245002055,3122245002064,
	  3122245002065,3122245002067,3122245002068,3122245002071,3122245002077,3122245002089,3122245002094,3122245002096,3122245002099,3122245002108,3122245002115,3122245002116,3122245002118,3122245002120,3122245002125,
	  3122245002128,3122247001024,3122247001023,3122247001025,3122247001041,3122247001058,3122247001059,3122247001060,3122247001039,3122247001051,3122247001063,3122247001052));*/
	  
	  $this->db->where_in('register_no',array(
	  3122241001017,3122241001004,3122241001003,3122241002015,3122241002026,3122241002030,3122241002053,3122241002065,3122241002067,3122241002069,3122241002092,3122241002093,3122241002098,3122241002107,3122241002112,
	  3122241002118,3122241002100,3122241002126,3122241002045,3122241002034,3122241003047,3122241003032,3122241003056,3122241003044,3122241003039,3122241003010,3122241003011,3122241003041,3122241003035,3122241003002,
	  3122243001084,3122243001086,3122243001027,3122243001079,3122243001018,3122243001081,3122243001003,3122243001011,3122243001083,3122243001117,3122243001052,3122243001113,3122243001092,3122243001049,3122243001068,
	  3122243001057,3122243001074,3122243001050,3122243001097,3122243001080,3122243001121,3122243002125,3122243002076,3122243002119,3122243002023,3122243002098,3122243002049,3122243002028,3122243002055,3122243002038,
	  3122243002065,3122243002093,3122243002115,3122243002067,3122243002096,3122243002024,3122243002007,3122243002062,3122243002126,3122243002033,3122243002026,3122243002063,3122243003057,3122243003015,3122243003012,
	  3122243003023,3122243003005,3122243003014,3122243003020,3122243003056,3122243003028,3122243003051,3122243003053,3122243003036,3122243003011,3122243003007,3122243003002,3122243003001,3122243003058,3122243003050,
	  3122245001005,3122245001013,3122245001019,3122245001026,3122245001029,3122245001031,3122245001032,3122245001041,3122245001055,3122245001064,3122245001073,3122245001074,3122245001078,3122245001084,3122245001088,
	  3122245001105,3122245001106,3122245001107,3122245001113,3122245001121,3122245001125,3122245001134,3122245001135,3122245001146,3122245001148,3122245001149,3122245001155,3122245001158,3122245001184,3122245001185,
	  3122245001200,3122245002004,3122245002006,3122245002008,3122245002014,3122245002016,3122245002017,3122245002019,3122245002023,3122245002024,3122245002030,3122245002043,3122245002052,3122245002055,3122245002064,
	  3122245002065,3122245002067,3122245002068,3122245002071,3122245002077,3122245002089,3122245002094,3122245002096,3122245002099,3122245002108,3122245002115,3122245002116,3122245002118,3122245002120,3122245002125,
	  3122245002128,3122247001024,3122247001023,3122247001025,3122247001041,3122247001058,3122247001059,3122247001060,3122247001039,3122247001051,3122247001063,3122247001052));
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
                        <p>We request you to come to the CoE office along with your recent passport size photograph before December 6, 2024..(Clear Soft Copy). </p>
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
          echo 'Reg No: '.$register_no.'  Name: '.$name.'  email: '.$email.'</br>';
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
          echo "Mail has sent to ".$register_no."</br>";
          } else {
            $this->db->select("*");
            $this->db->where("register_no",$register_no);
            $query=$this->db->get('reuploads');
            if($query->num_rows() ==0){
                $this->db->insert("reuploads",array("register_no"=>$register_no,"status"=>0,"time"=>$time));
            }
           echo "Mail not sent to ".$register_no."</br>";
         } 
         $n++;
       }
       echo 'Total Rows: '.$n;
      }
    }
    public function noupload(){
      $this->db->select("register_no,name,emailid");
      $this->db->from('student');
      $this->db->where_in('program',array(1001,1002,1003,3001,3002,3003,5001,5002,7001));
      $this->db->where(array('year_of_joining'=>2024,'status'=>'active'));
	  $this->db->order_by('register_no');
      $sql=$this->db->get();
	  print_r($this->db->last_query());
	  $n=0;
      if($sql->num_rows() >0){
         foreach ($sql->result() as $row) {
        $register_no=$row->register_no;
        $name=strtoupper($row->name);
        $email=$row->emailid;
		$branch=substr($register_no,6,-3);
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
							  
                        <p>Final Warning.You have not uploaded the photograph in the <a href="https://coe.ssn.edu.in/Login/Student">coe.ssn.edu.in</a> portal. We request you to upload it as per the requirements on or before December 6, 2024.</p>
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
          echo $register_no.'</br>';
       /*  if($this->email->send()) {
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
         } */
				$n++;
				}
       }
 echo 'Total Rows: '.$n;
      }
    }

}
