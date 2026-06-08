 <?php
class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('General_model', 'GM');
       $this->load->library('encrypt');
        $this->cycle = $this->get_cycle();
        $this->cyclename=date("F Y", strtotime($this->cycle));
    }

    public function get_cycle()
    {
        $this->db->select('cycle_date');
        $this->db->where('active', 1);
        $query = $this->db->get('cycle');
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->cycle_date;
        }
    }
    public function already_logged_in($username)
    {
        $data = array('username' => $username, 'status' => 0);
        $this->db->select('status');
        $this->db->where($data);
        $query = $this->db->get('login_log');
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function already_logged_in_parent($username)
    {
        $data = array('username' => $username, 'status' => 0);
        $this->db->select('status');
        $this->db->where($data);
        $query = $this->db->get('login_log_parent');
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function get_mac($username)
    {
        $mac_address = $this->config->item('mac_addr');
        $confMac = $mac_address[$username];
        ob_start();
        system('ifconfig -a');
        system('ping -c 4 '.$_SERVER ['REMOTE_ADDR']);
        system('arp -a');
        $arpcom=ob_get_contents();
        ob_clean();
        $mac = '';
        if (preg_match('/\? \('.$_SERVER ['REMOTE_ADDR'].'\) at (([a-z0-9]+\:)+[a-z0-9]+) /ui', $arpcom, $matches)) {
            $mac = $matches[1];
            $this->session->set_userdata('user_mac', $mac);
        }
        return $mac;
    }
    public function check_mac($username)
    {
        $mac = $this->get_mac($username);
        if ($mac != '' && $mac == $confMac) {
            return 1;
        } else {
            return 3;
        }
    }
    public function auth_staff($username, $password)
    {

      $this->db->select('b.email,b.password,b.salt,b.timestamp');
      $this->db->from('staff a');
      $this->db->join('staff_login b','a.staffid=b.username');
      $this->db->where(array('username'=>$username,'resigned'=>1));
      $query = $this->db->get();
        if ($query->num_rows() == 1) {
            $row = $query->row();
            $db_password = $row->password;
            $salt = $row->salt;
            $password = hash('sha512', $password.$salt);

            //echo $db_password.' '.$password;
            if ($db_password === $password) {
              $total_minutes=$year=$months=$days=$hours=$minutes=0;
              $datetime1=new DateTime($row->timestamp);
              $datetime2=new DateTime(date('d-m-Y h:i:s'));
              $interval = $datetime1->diff($datetime2);
              $year=$interval->format('%y');
              $months=$interval->format('%m');
              $days=$interval->format('%a');
              $hours=$interval->format('%h');
              $minutes=$interval->format('%i');

            //  echo $year.' '.$months.' '.$days.' '.$hours.' '.$minutes;
              $total_minutes=$days*24*60;
              $total_minutes=$total_minutes+$hours*60;
              $total_minutes=$total_minutes+$minutes;

              if($total_minutes > 525960){

                $udata=array('status'=>0);
                $this->db->set($udata);
                $this->db->where('username',$username);
                $this->db->update('staff_login');
              }

              $in=date('d-m-Y h:i:s');
              $idata=array('username'=>$username,'attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>$in,'msg'=>'Login in Successfull');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('login_attempts');
              if($query->num_rows() ==0){
                $this->db->insert('login_attempts',$idata);
              }else{
                $udata=array('attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'Login in Successfull');
                $this->db->set($udata);
                $this->db->where('username',$username);
                $this->db->update('login_attempts');
              }

              $idata=array('username'=>$username,'attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>$in,'msg'=>'Login in Successfull');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('otp_attempts');
              if($query->num_rows() ==0){
                $this->db->insert('otp_attempts',$idata);
              }else{
                $udata=array('attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'Login in Successfull');
                $this->db->set($udata);
                $this->db->where('username',$username);
                $this->db->update('otp_attempts');
              }
                $res=$this->generate_otp($username);
                if ($res) {
                    return array("result"=>true,'msg'=>"Authentication Succeeded!.Enter OTP to continue..");
                } else {
                    return array("result"=>false,'msg'=>"Failed to send OTP");
                }
            } else {
              $in=date('d-m-Y h:i:s');
              $idata=array('username'=>$username,'attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>$in,'msg'=>'2 attempts remaining');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('login_attempts');
              if($query->num_rows() ==0){
                $this->db->insert('login_attempts',$idata);
              }else{
                $total_minutes=$year=$months=$days=$hours=$minutes=$remaining=0;
                $this->db->select('*');
                $this->db->where('username',$username);
                $query=$this->db->get('login_attempts');
                $row=$query->row();
                $lock=$row->lock;
                $attempt=$row->attempts;
                $status=$row->status;
                $datetime1=new DateTime($row->in_time);
                $datetime2=new DateTime(date('d-m-Y h:i:s'));
                $interval = $datetime1->diff($datetime2);
                $year=$interval->format('%y');
                $months=$interval->format('%m');
                $days=$interval->format('%a');
                $hours=$interval->format('%h');
                $minutes=$interval->format('%i');

              //  echo $year.' '.$months.' '.$days.' '.$hours.' '.$minutes;
                $total_minutes=$days*24*60;
                $total_minutes=$total_minutes+$hours*60;
                $total_minutes=$total_minutes+$minutes;
                $remaining=15-$total_minutes;
                if($lock==1){

                   if($total_minutes >=15){
                       $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('login_attempts');
                   }else{

                     $udata=array('msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                     $this->db->set($udata);
                     $this->db->where('username',$username);
                     $this->db->update('login_attempts');
                   }
                }else{
                      $attempt=$attempt+1;
                     if($attempt==3){
                       $udata=array('attempts'=>$attempt,'status'=>0,'lock'=>1,'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('login_attempts');
                     }else{
                       if($attempt==1){
                         $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('login_attempts');
                       }else{
                         $rem=3-$attempt;
                         $udata=array('attempts'=>$attempt,'status'=>0,'msg'=>$rem.' attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('login_attempts');
                       }

                     }

                }
              }
                return array("result"=>false,'msg'=>"Invalid Username or Password");
            }
        } else {
            return array("result"=>false,'msg'=>"Invalid Username");
        }
    }
    public function auth_staff_otp($username, $password)
    {
        $this->session->unset_userdata('user_mac');
        $this->db->select('password,salt');
        $this->db->where('username', $username);
        $query = $this->db->get('staff_login');
        if ($query->num_rows() == 1) {
            $row = $query->row();
            $db_password = $row->password;
            $salt = $row->salt;
            $password = hash('sha512', $password . $salt);
            if ($db_password == $password) {
                if ($this->already_logged_in($username)) {
                    return array('status'=>2);
                 }
                $role = $this->get_staff_role($username);
                $user = $this->GM->get_staff_info($username);
                $result = array('username' => $username,
               'name'=>$user['staffname'],
               'dept'=>$user['dept'],
               'desg'=>$user['desg'],
              'role' =>$user['desg'],
              'logged_in' => true,
            'cycle' => $this->cycle,
            'cyclename' => $this->cyclename,
            'is_student'=>false,
            'is_parent'=>false,
            'is_admin'=>$role['is_admin'],
            'is_hod'=>$role['is_hod'],
            'is_sadmin'=>$role['is_sadmin'],
            'is_tadmin'=>$role['is_tadmin'],
            'is_clerk'=>$role['is_clerk'],
            'is_nonteaching'=>$role['is_nonteaching'],
            'is_staff'=>true);
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $browser = $this->getBrowser($user_agent);
                $os = $this->getOS($user_agent);
                $ip = $_SERVER['REMOTE_ADDR'];
                $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                $data = array('username' => $username,
                        'ipaddress' => $ip,
                        'browser' => $browser,
                        'os' => $os,
                        'itime' => date('d-m-Y h:i:s'),
                        'host' => $host,
                        'status' => 0);

                        if($role['is_admin']==true) {
                          $arole='Admin';
                          //$this->config->set_item('sess_expiration',0);
                        }else if($role['is_sadmin']==true){
                          $arole='SAdmin';
                        //  $this->config->set_item('sess_expiration',86400);
                        }else if($role['is_tadmin']==true){
                          $arole='TAdmin';
                        //  $this->config->set_item('sess_expiration',3600);
                        }else if($role['is_hod']==true){
                          $arole='HOD';
                        //  $this->config->set_item('sess_expiration',3600);
                        }else if($role['is_clerk']==true){
                          $arole='Clerk';
                        //  $this->config->set_item('sess_expiration',3600);
                      }else if($role['is_nonteaching']==true){
                           $arole=$user['desg'];
                      }else{
                          $arole='Faculty';
                        //  $this->config->set_item('sess_expiration',3600);
                        }

                        $this->db->where(array('username'=>$username));
                        $this->db->delete('active_users');
                        $active_data = array('username' => $username,
                            'name' => $user['staffname'],
                            'dept' => $user['dept'],
                            'role' => $arole,
                            'in_time' => date('d-m-Y h:i:sa'));

                $this->db->insert('active_users',  $active_data);
                $this->db->insert('login_log', $data);
                $this->db->select('id');
                $this->db->where($data);
                $query = $this->db->get('login_log');
                if ($query->num_rows() == 1) {
                    $row = $query->row();
                    $result['login_id'] = $row->id;
                    $this->session->set_userdata($result);
                    return array('status'=>1);
                } else {
                    return array('status'=>0);
                }
            } else {
                return array('status'=>0);
            }
        }else{
          return array('status'=>0);
        }
    }
    public function auth_student($username, $password)
    {
        $this->session->unset_userdata('user_mac');
        $this->db->select('b.password,b.salt');
        $this->db->from('student a');
        $this->db->join('student_login b','a.register_no=b.username');
        $this->db->where(array('b.username'=>$username,'a.status'=>'active'));
        $query = $this->db->get();
	//	echo $this->db->last_query();
		//exit();
        if ($query->num_rows() == 1) {
            $row = $query->row();
            $db_password = $row->password;
            $salt = $row->salt;
            $password = hash('sha512', $password . $salt);
            if ($db_password == $password) {

              $total_minutes=$year=$months=$days=$hours=$minutes=0;
              $datetime1=new DateTime($row->timestamp);
              $datetime2=new DateTime(date('d-m-Y h:i:s'));
              $interval = $datetime1->diff($datetime2);
              $year=$interval->format('%y');
              $months=$interval->format('%m');
              $days=$interval->format('%a');
              $hours=$interval->format('%h');
              $minutes=$interval->format('%i');

            //  echo $year.' '.$months.' '.$days.' '.$hours.' '.$minutes;
              $total_minutes=$days*24*60;
              $total_minutes=$total_minutes+$hours*60;
              $total_minutes=$total_minutes+$minutes;

             if($total_minutes > 525960){
                $udata=array('status'=>0);
                $this->db->set($udata);
                $this->db->where('username',$username);
                $this->db->update('student_login');
              }

              $in=date('d-m-Y h:i:s');
              $idata=array('username'=>$username,'attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>$in,'msg'=>'Login in Successfull');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('login_attempts');
              if($query->num_rows() ==0){
                $this->db->insert('login_attempts',$idata);
              }else{
                $udata=array('attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'Login in Successfull');
                $this->db->set($udata);
                $this->db->where('username',$username);
                $this->db->update('login_attempts');
              }
            if ($this->already_logged_in($username)) {
                    return 2;
              }
                $user = $this->GM->get_student_info($username);
                $result = array('username' => $username,
                            'name'=>$user['name'],
                'dept'=>$user['abbr'],
                'register_no'=>$user['register_no'],
                'email'=>$user['email'],
                'batch'=>$user['year_of_joining'],
                'regulation'=>$user['regulation'],
                'program'=>$user['program'],
                'gender'=>$user['gender'],
                'role'=>'student',
                'logged_in' => true,
                'cycle' => $this->cycle,
                'cyclename' => $this->cyclename,
               'is_student'=>true,
                'is_parent'=>false,
                'is_admin'=>false,
                'is_hod'=>false,
                'is_sadmin'=>false,
                'is_tadmin'=>false,
                'is_clerk'=>false,
                'is_nonteaching'=>false,
                'is_staff'=>false);
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $browser = $this->getBrowser($user_agent);
                $os = $this->getOS($user_agent);
                $ip = $_SERVER['REMOTE_ADDR'];
                $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                $data = array('username' => $username,
                            'ipaddress' => $ip,
                            'browser' => $browser,
                            'os' => $os,
                            'itime' => date('d-m-Y h:i:s'),
                            'host' => $host,
                            'status' => 0);
                            $this->db->where(array('username'=>$username,'role'=>'Student'));
                            $this->db->delete('active_users');
                            $active_data = array('username' => $username,
                                'name' => $user['name'],
                                'dept' => $user['abbr'],
                                'role' => 'Student',
                                'in_time' => date('d-m-Y h:i:sa'));

                $this->db->insert('active_users',  $active_data);
                $this->db->insert('login_log', $data);
                $this->db->select('*');
                $this->db->where($data);
                $query = $this->db->get('login_log');
                if ($query->num_rows() == 1) {
                    $row = $query->row();
                    $result['login_id'] = $row->id;
                    $this->session->set_userdata($result);
                    return 1;
                } else {
                    return 0;
                }
            } else {
              $in=date('d-m-Y h:i:s');
              $idata=array('username'=>$username,'attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>$in,'msg'=>'2 attempts remaining');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('login_attempts');
              if($query->num_rows() ==0){
                $this->db->insert('login_attempts',$idata);
              }else{
                $total_minutes=$year=$months=$days=$hours=$minutes=$remaining=0;
                $this->db->select('*');
                $this->db->where('username',$username);
                $query=$this->db->get('login_attempts');
                $row=$query->row();
                $lock=$row->lock;
                $attempt=$row->attempts;
                $status=$row->status;
                $datetime1=new DateTime($row->in_time);
                $datetime2=new DateTime(date('d-m-Y h:i:s'));
                $interval = $datetime1->diff($datetime2);
                $year=$interval->format('%y');
                $months=$interval->format('%m');
                $days=$interval->format('%a');
                $hours=$interval->format('%h');
                $minutes=$interval->format('%i');

              //  echo $year.' '.$months.' '.$days.' '.$hours.' '.$minutes;
                $total_minutes=$days*24*60;
                $total_minutes=$total_minutes+$hours*60;
                $total_minutes=$total_minutes+$minutes;
                $remaining=60-$total_minutes;
                if($lock==1){

                   if($total_minutes >=60){
                       $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('login_attempts');
                   }else{

                     $udata=array('msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                     $this->db->set($udata);
                     $this->db->where('username',$username);
                     $this->db->update('login_attempts');
                   }
                }else{
                      $attempt=$attempt+1;
                     if($attempt==3){
                       $udata=array('attempts'=>$attempt,'status'=>0,'lock'=>1,'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('login_attempts');
                     }else{
                       if($attempt==1){
                         $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('login_attempts');
                       }else{
                         $rem=3-$attempt;
                         $udata=array('attempts'=>$attempt,'status'=>0,'msg'=>$rem.' attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('login_attempts');
                       }

                     }

                }
              }

                return 0;
            }
        }else{
          $in=date('d-m-Y h:i:s');
          $idata=array('username'=>$username,'attempts'=>0,'status'=>0,'lock'=>1,'in_time'=>$in,'msg'=>'Invalid Username');
          $this->db->select('*');
          $this->db->where('username',$username);
          $query=$this->db->get('login_attempts');
          if($query->num_rows() ==0){
            $this->db->insert('login_attempts',$idata);
          }else{
            $this->db->set(array('attempts'=>0,'status'=>0,'lock'=>1,'in_time'=>$in,'msg'=>'Invalid Username'));
            $this->db->where('username',$username);
            $this->db->update('login_attempts');
          }
          return 0;


        }
    }
    public function auth_student_byparent($username,$dob,$captcha)
    {
        $this->session->unset_userdata('user_mac');
        $this->db->select('dob');
        $this->db->where(array('register_no'=> $username,'status'=>'active'));
        $query = $this->db->get('student');
        if ($query->num_rows() == 1) {
          $session_captcha_code=$this->session->userdata('captcha_code');
          //if($captcha==$session_captcha_code){
            $row = $query->row();
            $db_dob = $row->dob;
            if ($dob == $db_dob && $captcha==$session_captcha_code) {

              $total_minutes=$year=$months=$days=$hours=$minutes=0;
              $datetime1=new DateTime($row->timestamp);
              $datetime2=new DateTime(date('d-m-Y h:i:s'));
              $interval = $datetime1->diff($datetime2);
              $year=$interval->format('%y');
              $months=$interval->format('%m');
              $days=$interval->format('%a');
              $hours=$interval->format('%h');
              $minutes=$interval->format('%i');

            //  echo $year.' '.$months.' '.$days.' '.$hours.' '.$minutes;

              $in=date('d-m-Y h:i:s');
              $idata=array('username'=>$username,'attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>$in,'msg'=>'Login in Successfull');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('login_attempts_parent');
              if($query->num_rows() ==0){
                $this->db->insert('login_attempts_parent',$idata);
              }else{
                $udata=array('attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'Login in Successfull');
                $this->db->set($udata);
                $this->db->where('username',$username);
                $this->db->update('login_attempts_parent');
              }
            if ($this->already_logged_in_parent($username)) {
                    return 2;
              }
                $user = $this->GM->get_student_info($username);
                $result = array('username' => $username,
                            'name'=>$user['name'],
                'dept'=>$user['abbr'],
                'register_no'=>$user['register_no'],
                'email'=>$user['email'],
                'batch'=>$user['year_of_joining'],
                'regulation'=>$user['regulation'],
                'program'=>$user['program'],
                'gender'=>$user['gender'],
                'role'=>'parent',
                'logged_in' => true,
                'cycle' => $this->cycle,
                'cyclename' => $this->cyclename,
               'is_student'=>false,
                'is_parent'=>true,
                'is_admin'=>false,
                'is_hod'=>false,
                'is_sadmin'=>false,
                'is_tadmin'=>false,
                'is_clerk'=>false,
                'is_nonteaching'=>false,
                'is_staff'=>false);
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $browser = $this->getBrowser($user_agent);
                $os = $this->getOS($user_agent);
                $ip = $_SERVER['REMOTE_ADDR'];
                $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                $data = array('username' => $username,
                            'ipaddress' => $ip,
                            'browser' => $browser,
                            'os' => $os,
                            'itime' => date('d-m-Y h:i:s'),
                            'host' => $host,
                            'status' => 0);
                            $this->db->where(array('username'=>$username,'role'=>'Parent'));
                            $this->db->delete('active_users');
                            $active_data = array('username' => $username,
                                'name' => $user['name'],
                                'dept' => $user['abbr'],
                                'role' => 'Parent',
                                'in_time' => date('d-m-Y h:i:sa'));
                $this->db->insert('active_users',  $active_data);
                $this->db->insert('login_log_parent', $data);
                $this->db->select('*');
                $this->db->where($data);
                $query = $this->db->get('login_log_parent');
                if ($query->num_rows() == 1) {
                    $row = $query->row();
                    $result['login_id'] = $row->id;
                    $this->session->set_userdata($result);
                    return 1;
                } else {
                    return 0;
                }
            } else {
              $in=date('d-m-Y h:i:s');
              $idata=array('username'=>$username,'attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>$in,'msg'=>'2 attempts remaining');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('login_attempts_parent');
              if($query->num_rows() ==0){
                $this->db->insert('login_attempts_parent',$idata);
              }else{
                $total_minutes=$year=$months=$days=$hours=$minutes=$remaining=0;
                $this->db->select('*');
                $this->db->where('username',$username);
                $query=$this->db->get('login_attempts_parent');
                $row=$query->row();
                $lock=$row->lock;
                $attempt=$row->attempts;
                $status=$row->status;
                $datetime1=new DateTime($row->in_time);
                $datetime2=new DateTime(date('d-m-Y h:i:s'));
                $interval = $datetime1->diff($datetime2);
                $year=$interval->format('%y');
                $months=$interval->format('%m');
                $days=$interval->format('%a');
                $hours=$interval->format('%h');
                $minutes=$interval->format('%i');

              //  echo $year.' '.$months.' '.$days.' '.$hours.' '.$minutes;
                $total_minutes=$days*24*60;
                $total_minutes=$total_minutes+$hours*60;
                $total_minutes=$total_minutes+$minutes;
                $remaining=60-$total_minutes;
                if($lock==1){

                   if($total_minutes >=60){
                       $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('login_attempts_parent');
                   }else{

                     $udata=array('msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                     $this->db->set($udata);
                     $this->db->where('username',$username);
                     $this->db->update('login_attempts_parent');
                   }
                }else{
                      $attempt=$attempt+1;
                     if($attempt==3){
                       $udata=array('attempts'=>$attempt,'status'=>0,'lock'=>1,'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('login_attempts_parent');
                     }else{
                       if($attempt==1){
                         $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('login_attempts_parent');
                       }else{
                         $rem=3-$attempt;
                         $udata=array('attempts'=>$attempt,'status'=>0,'msg'=>$rem.' attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('login_attempts_parent');
                       }

                     }

                }
              }

                return 0;
            }
        }else{
          $in=date('d-m-Y h:i:s');
          $idata=array('username'=>$username,'attempts'=>0,'status'=>0,'lock'=>1,'in_time'=>$in,'msg'=>'Invalid Username');
          $this->db->select('*');
          $this->db->where('username',$username);
          $query=$this->db->get('login_attempts_parent');
          if($query->num_rows() ==0){
            $this->db->insert('login_attempts_parent',$idata);
          }else{
            $this->db->set(array('attempts'=>0,'status'=>0,'lock'=>1,'in_time'=>$in,'msg'=>'Invalid Username'));
            $this->db->where('username',$username);
            $this->db->update('login_attempts_parent');
          }
            return 0;
        }
    }
    public function generate_rand_code($username)
    {
        $random = substr(str_shuffle(str_repeat('0123456789', 1)), 0, 6);
        #invaliating previous random code
        $data = array('username' => $username);
        $this->db->set('flag', 0);
        $this->db->where($data);
        $this->db->update('forgot_pwd');
        $data = array(
            'username' => $username,
            'rand' => $random,
            'flag' => 1,
            'timestamp' => date('d-m-Y h:i:s'),
            'ipadd' => $_SERVER['REMOTE_ADDR'],
            'host' => gethostbyaddr($_SERVER['REMOTE_ADDR']) );
        $this->db->insert('forgot_pwd', $data);
        $message='<html>
                            <head>
                            <title>SSN - Forgot Password</title>
                            </head>
                            <body>
                            <p><b>SSN - Forget Password</b>.Use this code to recover your password</p><br>
                                <h3><font size=3 color=red>'.$random.'</font></h3>
                            <p>With Regards</p>
                            <p>COE & Team</p>
                            </body>
                            </html>';
        $subject='SSN  - Forgot Password';
        //PHPMailer new version configured , currenty working on linbray/PHPMailer_Lib start
        //$res=$this->GM->sendmail($username,$subject,$message);
        //return $res;
        //PHPMailer new version configured on linbray/PHPMailer_Lib end
        //Native code igniter mail working and configured on email library	 start
        $this->email->set_newline("\r\n");
        $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
        $this->email->to($username);// change it to yours
        $this->email->subject($subject);
        $this->email->set_mailtype('html');
        $this->email->message($message);
      /* if ($this->email->send()) {
             return true;
         } else {
           $config = array(
              'protocol' => 'smtp',
              'smtp_host' => 'ssl://smtp.googlemail.com',
              'smtp_port' => 465,
              'smtp_user' => 'catmarks5@ssn.edu.in',
              'smtp_pass' => 'guru@rayar',
              'mailtype'  => 'html',
              'charset'   => 'iso-8859-1'
          );
          $this->email->initialize($config);
          $this->email->set_newline("\r\n");
          $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
          $this->email->to($username);// change it to yours
          $this->email->subject($subject);
          $this->email->set_mailtype('html');
          $this->email->message($message);
          if($this->email->send()) {
             return TRUE;
           } else {

             $config = array(
                'protocol' => 'smtp',
                'smtp_host' => 'ssl://smtp.googlemail.com',
                'smtp_port' => 465,
                'smtp_user' => 'catmarks4@ssn.edu.in',
                'smtp_pass' => 'guru@rayar',
                'mailtype'  => 'html',
                'charset'   => 'iso-8859-1'
            );
            $this->email->initialize($config);
            $this->email->set_newline("\r\n");
            $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
            $this->email->to($username);// change it to yours
            $this->email->subject($subject);
            $this->email->set_mailtype('html');
            $this->email->message($message);
            if($this->email->send()) {
               return TRUE;
             } else {
                return FALSE;
             }
           }
         }*/
    return true;
      $this->email->clear(TRUE);
    }
    public function generate_otp($username)
    {
        $random = substr(str_shuffle(str_repeat('0123456789', 1)), 0, 6);
        #invaliating previous random code
        $data = array('username' => $username);
        $this->db->set('flag', 0);
        $this->db->where($data);
        $this->db->update('auth_otp');
        $this->db->select('email');
        $this->db->where('staffid', $username);
        $query=$this->db->get("staff");
        if ($query->num_rows() ==1) {
            $row=$query->row();
            $email=$row->email;
        }
        $data = array(
             'username' => $username,
             'rand' => $random,
             'flag' => 1,
             'timestamp' => date('d-m-Y h:i:s'),
             'ipadd' => $_SERVER['REMOTE_ADDR'],
             'host' => gethostbyaddr($_SERVER['REMOTE_ADDR']) );
        $this->db->insert('auth_otp', $data);
        $message='<html>
                             <head>
                             <title>SSN CoE portal login OTP</title>
                             </head>
                             <body>
                             <p><b>SSN- Authentication Code</b>.Use this code to login your account</p><br>
                                 <h3><font size=3 color=red>'.$random.'</font></h3>
                             <p>With Regards</p>
                             <p>COE & Team</p>
                             </body>
                             </html>';
        $subject='SSN CoE portal login OTP';
        $this->email->set_newline("\r\n");
        $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
        $this->email->to($email);// change it to yours
        $this->email->subject($subject);
        $this->email->set_mailtype('html');
        $this->email->message($message);
        /* if($this->email->send()) {
            return TRUE;
          } else {

            $config = array(
               'protocol' => 'smtp',
               'smtp_host' => 'ssl://smtp.gmail.com',
               'smtp_port' => 465,
               'smtp_user' => 'catmarks5@ssn.edu.in',
               'smtp_pass' => 'guru@rayar',
               'mailtype'  => 'html',
               'charset'   => 'iso-8859-1'
           );
           $this->email->initialize($config);
           $this->email->set_newline("\r\n");
           $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
           $this->email->to($email);// change it to yours
           $this->email->subject($subject);
           $this->email->set_mailtype('html');
           $this->email->message($message);
           if($this->email->send()) {
              return TRUE;
            } else {

              $config = array(
                 'protocol' => 'smtp',
                 'smtp_host' => 'ssl://smtp.googlemail.com',
                 'smtp_port' => 465,
                 'smtp_user' => 'catmarks5@ssn.edu.in',
                 'smtp_pass' => 'guru@rayar',
                 'mailtype'  => 'html',
                 'charset'   => 'iso-8859-1'
             );
             $this->email->initialize($config);
             $this->email->set_newline("\r\n");
             $this->email->from('catsupport@ssn.edu.in', 'SSN'); // change it to yours
             $this->email->to($email);// change it to yours
             $this->email->subject($subject);
             $this->email->set_mailtype('html');
             $this->email->message($message);
             if($this->email->send()) {
                return TRUE;
              } else {
              //  return FALSE;
              echo $this->email->print_debugger();
              }

            }
        }*/
        $this->email->clear(TRUE);
        return true;
    }
    public function valid_user_email($username)
    {
        $data = array('email' => $username);
        $this->db->select('*');
        $this->db->where($data);
        $query = $this->db->get('staff');
        if ($query->num_rows() > 0) {
           $row=$query->row();
           $this->session->set_userdata('temp_username',$row->staffid);
            return true;
        } else {
            $data = array('emailid' => $username);
            $this->db->select('*');
            $this->db->where($data);
            $sql = $this->db->get('student');
            if ($sql->num_rows() > 0) {
                $row=$sql->row();
                   $this->session->set_userdata('temp_username',$row->register_no);
                return true;
            } else {
                return false;
            }
        }
    }
    public function reset_password($username, $code, $pwd)
    {
        $data = array('username' => $username, 'rand' => $code);
        $this->db->select('rand, flag, timestamp');
        $this->db->where($data);
        $query = $this->db->get('forgot_pwd');
        if ($query->num_rows() > 0) {
            $row = $query->row();
            //Reset code is valid for only 1 hour

            $datetime1=new DateTime($row->timestamp);
            $datetime2=new DateTime(date('d-m-Y h:i:s'));
            $interval = $datetime1->diff($datetime2);
            $year=$interval->format('%y');
            $months=$interval->format('%m');
            $days=$interval->format('%a');
            $hours=$interval->format('%h');
            $minutes=$interval->format('%i');

            if ($row->flag == 1) {
                if ($hours > 2) {
                    $res=$this->generate_rand_code($username);
                    if ($res) {
                        return 'Your Reset code has expired.New Reset code(valid for 1 hour) has sent your Email(If not kindly check your SPAM folder).';
                          $this->session->set_flashdata('error', 'Your Reset code has expired.New Reset code(valid for 1 hour) has sent your Email(If not kindly check your SPAM folder).');
                    } else {
                        return 'Your Reset code has expired.Error in sending new reset code to your mail';
                        $this->session->set_flashdata('error', 'Your Reset code has expired.Error in sending new reset code to your mail');
                    }
                } else {
                    $random_salt = hash('sha512', uniqid(mt_rand(1, mt_getrandmax()), true));
                    $password = hash('sha512', $pwd.$random_salt);
                    $ip = $_SERVER['REMOTE_ADDR'];
                    $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                    //reseting password
                    $data = array('email' => $username);
                    $this->db->select('email');
                    $this->db->where($data);
                    $query = $this->db->get('staff');
                    if ($query->num_rows() > 0) {
                        $tab='staff_login';
                    } else {
                        $data = array('emailid' => $username);
                        $this->db->select('emailid');
                        $this->db->where($data);
                        $query = $this->db->get('student');
                        if ($query->num_rows() > 0) {
                            $tab='student_login';
                        }
                    }
                    $data = array('email' => $username);
                    $idata = array(
                            'password' => $password,
                            'salt' => $random_salt,
                            'timestamp' => date('d-m-Y h:i:s'),
                            'ipadd' => $ip,
                            'host' => $host );
                    $this->db->where($data);
                    $this->db->update($tab, $idata);
                    //invaliating random code
                    $data = array('username' => $username);
                    $this->db->set('flag', 0);
                    $this->db->where($data);
                    $this->db->update('forgot_pwd');
                    return 1;
                }
            } else {
                //echo 'kova';
                if ($row->flag != 1) {
                    return 'Reset code expired';
                } elseif ($row->rand != $code) {
                    return 'Reset code does not match';
                }
            }
        } else {
            return 'Invalid Reset code.';
        }
    }
    public function auth_otp($username, $otp)
    {

        $tp=$this->decode($otp);
        $data = array('username' => $username, 'rand' =>$tp);
        $this->db->select('rand, flag, timestamp');
        $this->db->where($data);
        $query = $this->db->get('auth_otp');
        if ($query->num_rows() > 0) {
          $total_minutes=$year=$months=$days=$hours=$minutes=0;
            $row = $query->row();
            $datetime1=new DateTime($row->timestamp);
            $datetime2=new DateTime(date('d-m-Y h:i:s'));
            $interval = $datetime1->diff($datetime2);
            $year=$interval->format('%y');
            $months=$interval->format('%m');
            $days=$interval->format('%a');
            $hours=$interval->format('%h');
            $minutes=$interval->format('%i');

            $total_minutes =$days*24*60;
            $total_minutes =$total_minutes+$hours*60;
            $total_minutes =$total_minutes+$minutes;

            if ($row->flag == 1) {
                if ($total_minutes > 15) {
                    $res=$this->generate_otp($username);
                      return array('result'=>false,'msg'=>'This OTP has expired.New OTP has sent to your mail');
                } else {
                    $data = array('username' => $username);
                    $this->db->set('flag', 0);
                    $this->db->where($data);
                    $this->db->update('auth_otp');

                      $in=date('d-m-Y h:i:s');
                      $idata=array('username'=>$username,'attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>$in,'msg'=>'Login in Successfull');
                      $this->db->select('*');
                      $this->db->where('username',$username);
                      $query=$this->db->get('otp_attempts');
                      if($query->num_rows() ==0){
                        $this->db->insert('otp_attempts',$idata);
                      }else{
                        $udata=array('attempts'=>0,'status'=>1,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'Login in Successfull');
                        $this->db->set($udata);
                        $this->db->where('username',$username);
                        $this->db->update('otp_attempts');
                      }
                    return array('result'=>true,'msg'=>'Login Success!');
                }
             } else {
                if ($row->flag != 1) {
                    return array('result'=>false,'msg'=>'OTP expired');
                } elseif ($row->rand != $otp) {
                    return array('result'=>false,'msg'=>'OTP  invalid');
                }
            }
        } else {

              $in=date('d-m-Y h:i:s');
              $idata=array('username'=>$username,'attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>$in,'msg'=>'2 attempts remaining');
              $this->db->select('*');
              $this->db->where('username',$username);
              $query=$this->db->get('otp_attempts');
              if($query->num_rows() ==0){
                $this->db->insert('otp_attempts',$idata);
              }else{
                $total_minutes=$year=$months=$days=$hours=$minutes=$remaining=0;
                $this->db->select('*');
                $this->db->where('username',$username);
                $query=$this->db->get('otp_attempts');
                $row=$query->row();
                $lock=$row->lock;
                $attempt=$row->attempts;
                $status=$row->status;
                $datetime1=new DateTime($row->in_time);
                $datetime2=new DateTime(date('d-m-Y h:i:s'));
                $interval = $datetime1->diff($datetime2);
                $year=$interval->format('%y');
                $months=$interval->format('%m');
                $days=$interval->format('%a');
                $hours=$interval->format('%h');
                $minutes=$interval->format('%i');

                $total_minutes=$days*24*60;
                $total_minutes=$total_minutes+$hours*60;
                $total_minutes=$total_minutes+$minutes;
                $remaining=15-$total_minutes;
                if($lock==1){

                   if($total_minutes >=15){
                       $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('otp_attempts');
                   }else{
                     $udata=array('msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                     $this->db->set($udata);
                     $this->db->where('username',$username);
                     $this->db->update('otp_attempts');
                   }
                }else{
                      $attempt=$attempt+1;
                     if($attempt==3){
                       $udata=array('attempts'=>$attempt,'status'=>0,'lock'=>1,'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('otp_attempts');

                       $udata=array('attempts'=>$attempt,'status'=>0,'lock'=>1,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                       $this->db->set($udata);
                       $this->db->where('username',$username);
                       $this->db->update('login_attempts');
                     }else{
                       if($attempt==1){
                         $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('otp_attempts');
                       }else{
                         $rem=3-$attempt;
                         $udata=array('attempts'=>$attempt,'status'=>0,'msg'=>$rem.' attempts remaining');
                         $this->db->set($udata);
                         $this->db->where('username',$username);
                         $this->db->update('otp_attempts');
                       }

                     }

                }
              }

            return array('result'=>false,'msg'=>'OTP  invalid');

        }

    }
    public function logout_all_machine($username, $user)
    {
        $data = array('username' => $username, 'status' => 0);
        $udata = array('status' => 2, 'otime' => date('d-m-Y h:i:s'));
        $this->db->set($udata);
        $this->db->where($data);
        $this->db->update('login_log');
        $this->session->set_userdata('logged_in', false);
        if($this->session->userdata('is_student')==true){
          $this->db->where(array('username'=>$username,'role'=>'Student'));
          $this->db->delete('active_users');
        }else{
          $this->db->where(array('username'=>$username));
          $this->db->delete('active_users');
        }
        return true;
    }
    public function logout_all_machine_parent($username)
    {
        $data = array('username' => $username, 'status' => 0);
        $udata = array('status' => 2, 'otime' => date('d-m-Y h:i:s'));
        $this->db->set($udata);
        $this->db->where($data);
        $this->db->update('login_log_parent');
        $this->session->set_userdata('logged_in', false);
        $this->db->where(array('username'=>$username,'role'=>'Parent'));
        $this->db->delete('active_users');

        return true;
    }

    public function check_login_status($username,$login_id){
      $data = array('username' => $username, 'status' => 0,'id'=>$login_id);
      $this->db->select('status');
      $this->db->where($data);
      $query=$this->db->get('login_log');
      if($query->num_rows()==1){
          $udata = array('in_time' => date('d-m-Y h:i:sa'));
          if($this->session->userdata('is_student')==true){
            $where=array('username'=>$username,'role'=>'Student');
          }else{
            $where=array('username'=>$username);
          }
          $this->db->set($udata);
          $this->db->where($where);
          $this->db->update('active_users');
        return array('status'=>true);
      }else{
        return array('status'=>false);
      }

    }

    public function check_login_status_parent($username,$login_id){
      $data = array('username' => $username, 'status' => 0,'id'=>$login_id);
      $this->db->select('status');
      $this->db->where($data);
      $query=$this->db->get('login_log_parent');
      if($query->num_rows()==1){
        $udata = array('in_time' => date('d-m-Y h:i:sa'));
        $this->db->set($udata);
        $this->db->where(array('username'=>$username,'role'=>'Parent'));
        $this->db->update('active_users');
        return array('status'=>true);
      }else{
        return array('status'=>false);
      }

    }
    //Start of ENCODE and DECODE
    public function encode($str)
    {
        $this->load->library('encrypt');
        $str = $this->encrypt->encode($str);
        $str = str_replace('/', '>', $str);
        return urlencode($str);
        return $str;
    }
    public function decode($str)
    {
        $this->load->library('encrypt');
        $str = urldecode($str);
        $str = str_replace('>', '/', $str);
        $str = str_replace(' ', '+', $str);
        ;
        return $this->encrypt->decode($str);
        return $str;
    }
    //End of ENCODE and DECODE
    public function getOS($user_agent)
    {
        $os_platform = "Unknown OS Platform";
        $os_array = array(
            '/windows nt 10/i'      =>  'Windows 10',
            '/windows nt 6.3/i'     =>  'Windows 8.1',
            '/windows nt 6.2/i'     =>  'Windows 8',
            '/windows nt 6.1/i'     =>  'Windows 7',
            '/windows nt 6.0/i'     =>  'Windows Vista',
            '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
            '/windows nt 5.1/i'     =>  'Windows XP',
            '/windows xp/i'         =>  'Windows XP',
            '/windows nt 5.0/i'     =>  'Windows 2000',
            '/windows me/i'         =>  'Windows ME',
            '/win98/i'              =>  'Windows 98',
            '/win95/i'              =>  'Windows 95',
            '/win16/i'              =>  'Windows 3.11',
            '/macintosh|mac os x/i' =>  'Mac OS X',
            '/mac_powerpc/i'        =>  'Mac OS 9',
            '/linux/i'              =>  'Linux',
            '/ubuntu/i'             =>  'Ubuntu',
            '/IPHONE/i'             =>  'IPHONE',
            '/ipod/i'               =>  'iPod',
            '/ipad/i'               =>  'iPad',
            '/android/i'            =>  'Android',
            '/blackberry/i'         =>  'BlackBerry',
            '/webos/i'              =>  'Mobile'
        );
        foreach ($os_array as $regex => $value) {
            if (preg_match($regex, $user_agent)) {
                $os_platform    =   $value;
            }
        }
        return $os_platform;
    }
    public function getBrowser($user_agent)
    {
        $browser = "Unknown Browser";
        $browser_array = array(
            '/msie/i'       =>  'Internet Explorer',
            '/firefox/i'    =>  'Firefox',
            '/safari/i'     =>  'Safari',
            '/chrome/i'     =>  'Chrome',
            '/edge/i'       =>  'Edge',
            '/opera/i'      =>  'Opera',
            '/netscape/i'   =>  'Netscape',
            '/maxthon/i'    =>  'Maxthon',
            '/konqueror/i'  =>  'Konqueror',
            '/mobile/i'     =>  'Handheld Browser'
        );
        foreach ($browser_array as $regex => $value) {
            if (preg_match($regex, $user_agent)) {
                $browser    =   $value;
            }
        }
        return $browser;
    }
    public function is_logged_in()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        $is_logged_in = $this->session->userdata('logged_in');
        if (isset($is_logged_in) && $is_logged_in ===true) {
            $data = array('id' => $this->session->userdata('login_id'), 'status' => 0);
            $this->db->where($data);
            $query = $this->db->get('login_log');
            if ($query->num_rows() == 1) {
                return true;
            } else {
                $this->session->set_userdata('logged_in', false);
                return false;
            }
        } else {
            return false;
        }
    }
    public function is_logged_in_parent()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        $is_logged_in = $this->session->userdata('logged_in');
        if (isset($is_logged_in) && $is_logged_in ==true) {
            $data = array('id' => $this->session->userdata('login_id'), 'status' => 0);
            $this->db->where($data);
            $query = $this->db->get('login_log_parent');
            if ($query->num_rows() == 1) {
                return true;
            } else {
                $this->session->set_userdata('logged_in', false);
                return false;
            }
        } else {
            return false;
        }
    }
    public function is_auth_user($type)
    {
        if ($type == 'student' && $this->session->userdata('is_student') == true) {
            return true;
        }elseif ($type == 'parent' && $this->session->userdata('is_parent') == true) {
            return true;
        } else {
            switch ($type) {
                case 'admin':
                case 'sadmin':
                case 'hod':
                case 'tadmin':
                case 'staff':
                case 'clerk':
                    if ($this->session->userdata('is_'.$type) == true && $this->session->userdata('is_staff') == true) {
                        return true;
                    } else {
                        return false;
                    }
                    // no break
                default: return false;
            }
        }
        return false;
    }
    public function get_staff_role($username)
    {
        $arr = array('is_admin' => false, 'is_hod'=>false,'is_sadmin' => false,'is_tadmin' => false,'is_clerk' => false,'is_nonteaching' => false);
        $data = array('username' => $username, 'status' => 1);
        $this->db->select('desg');
        $this->db->where($data);
        $query = $this->db->get('exceptional');
        if ($query->num_rows() > 0) {
            $record = $query->result();
            foreach ($record as $r) {
                switch ($r->desg) {
                case 'Admin': $arr['is_admin'] = true; break;
                case 'SAdmin': $arr['is_sadmin'] = true; break;
                case 'TAdmin': $arr['is_tadmin'] = true; break;
                case 'HOD': $arr['is_hod']      = true; break;
                case 'Clerk': $arr['is_clerk'] = true; break;
                case 'Non Teaching': $arr['is_nonteaching'] = true; break;

            }
            }
        }
        return $arr;
    }
    public function change_password($username, $old, $new)
    {
        $data = array('username' => $username);
        $this->db->select('password, salt');
        $this->db->where($data);
        if ($this->session->userdata('is_staff')==true) {
            $tab='staff_login';
        } elseif ($this->session->userdata('is_student')==true) {
            $tab='student_login';
        }
        $query = $this->db->get($tab);
        if ($query->num_rows() == 1) {
                  $row = $query->row();
                  $db_password = $row->password;
                  $salt = $row->salt;
                  $old_password = hash('sha512', $old.$salt);
            //  echo $db_password.'</br>'.$old_password ;
            if ($db_password === $old_password) {
                //echo 'old password is correct';
                $this->db->select('*');
                $this->db->where('username',$username);
                $this->db->order_by('id');
                $query2=$this->db->get('password_history');
                if($query2->num_rows() >=3){
                  $row2=$query2->row();
                  $this->db->where(array('username'=>$username,'id'=>$row2->id));
                  $this->db->delete('password_history');
                }
                 $ip = $_SERVER['REMOTE_ADDR'];
                $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
                $random_salt = hash('sha512', uniqid(mt_rand(1, mt_getrandmax()), true));
                $new_password = hash('sha512', $new.$random_salt);
                $udata = array('password' => $new_password, 'salt' => $random_salt,'status'=>1,'timestamp'=>date('d-m-Y h:i:s'),'ipadd'=>$ip,'host'=>$host);
                $data = array('username' => $username);
                $this->db->where($data);
                $this->db->update($tab, $udata);

                $idata = array('username'=>$username,'password' => $new_password,'salt' => $random_salt,'time'=>date('d-m-Y h:i:s'));
                $this->db->insert('password_history',$idata);
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function check_password_history($username,$pwd){

          $data = array('username' => $username);
          $this->db->select('*');
          $this->db->where($data);
          $query = $this->db->get('password_history');
          $exist=0;
          if ($query->num_rows() > 0) {
              foreach ($query->result() as $row) {
                $old_password = $row->password;
                $salt         = $row->salt;
                $new_password = hash('sha512', $pwd.$salt);
              //  echo $old_password.'  '.$new_password.' </br>';
                if ($new_password === $old_password) {
                     $exist=1;
                     break;
                }
              }
              return $exist;
          } else {
              return $exist;
          }
    }
    // public function password_reset($username, $old, $new)
    public function password_reset($username, $new)
    {
        $data = array('username' => $username);
        $this->db->select('password, salt');
        $this->db->where($data);
        if ($this->session->userdata('is_staff')==true) {
            $tab='staff_login';
        } elseif ($this->session->userdata('is_student')==true) {
            $tab='student_login';
        }
        $query = $this->db->get($tab);
        if ($query->num_rows() === 1) {
            // $row = $query->row();
            // $db_password = $row->password;
            // $salt = $row->salt;
            // $old_password = hash('sha512', $old.$salt);
            // //  echo $db_password.'</br>'.$old_password ;
            // if ($db_password === $old_password) {
                //echo 'old password is correct';
                $this->db->select('*');
                $this->db->where('username',$username);
                $this->db->order_by('id');
                $query2=$this->db->get('password_history');
                if($query2->num_rows() >=3){
                  $row2=$query2->row();
                  $this->db->where(array('username'=>$username,'id'=>$row2->id));
                  $this->db->delete('password_history');
                }

                $ip = $_SERVER['REMOTE_ADDR'];
               $host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
               $random_salt = hash('sha512', uniqid(mt_rand(1, mt_getrandmax()), true));
               $new_password = hash('sha512', $new.$random_salt);
               $udata = array('password' => $new_password, 'salt' => $random_salt,'status'=>1,'timestamp'=>date('d-m-Y h:i:s'),'ipadd'=>$ip,'host'=>$host);
               $data = array('username' => $username);
               $this->db->where($data);
               $this->db->update($tab, $udata);

               $idata = array('username'=>$username,'password' => $new_password,'salt' => $random_salt,'time'=>date('d-m-Y h:i:s'));
               $this->db->insert('password_history',$idata);
                return true;
            // } else {
            //     return false;
            // }
        } else {
            return false;
        }
    }
    public function isPasswordReset($username)
    {
        if ($this->session->userdata('is_staff')==true && $this->session->userdata('is_student')==false) {
            $tab='staff_login';
        } elseif ($this->session->userdata('is_staff')==false && $this->session->userdata('is_student')==true) {
            $tab='student_login';
        }
        $this->db->select('status');
        $this->db->where('username', $username);
        $query=$this->db->get($tab);
        if ($query->num_rows() >0) {
            $row=$query->row();
            $status=$row->status;
            if ($status ==1) {
                return true;
            } else {
                return false;
            }
        }
        return false;
    }
    public function logout($username)
    {
        $data = array('username' => $username, 'status' => 0);
        $udata = array('status' => 1, 'otime' => date('d-m-Y h:i:s'));
        $this->db->set($udata);
        $this->db->where($data);
        $this->db->update('login_log');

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
        return true;
    }
  /*  public function is_exist($staffid)
    {
        $data = array('staffid' => $staffid);
        $this->db->select('staffid');
        $this->db->where($data);
        $query = $this->db->get('user');
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function already_registered($staffid)
    {
        $data = array('empid' => $staffid);
        $this->db->select('empid');
        $this->db->where($data);
        $query = $this->db->get('user_personal');
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function get_registered_email($staffid)
    {
        $data = array('staffid' => $staffid, 'depcode !=' => 0);
        $this->db->select('email');
        $this->db->where($data);
        $query = $this->db->get('user');
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->email;
        } else {
            return false;
        }
    } */
    public function check_user_login($username,$type){
      $this->db->select('username');
      $this->db->where('username',$username);
      $query=$this->db->get('staff_login');;
      if($query->num_rows()==0){
        $this->db->select('username');
        $this->db->where('username',$username);
        $query=$this->db->get('student_login');
      }
      if($type=='student' || $type=='staff'){
         $tab='login_attempts';
      }else if($type=='parent'){
         $tab='login_attempts_parent';
      }
      if($query->num_rows() ==1){
        $this->db->select('*');
        $this->db->where(array('username'=>$username));
        $query2=$this->db->get($tab);
      // print_r($this->db->last_query());
        if($query2->num_rows() ==1){
          $row=$query2->row();
          $lock=$row->lock;
          if($lock==1){
          $datetime1=new DateTime($row->in_time);
          $datetime2=new DateTime(date('d-m-Y h:i:s'));
          $interval = $datetime1->diff($datetime2);
          $year=$interval->format('%y');
          $months=$interval->format('%m');
          $days=$interval->format('%a');
          $hours=$interval->format('%h');
          $minutes=$interval->format('%i');
          $total_minutes=$days*24*60;
          $total_minutes=$total_minutes+$hours*60;
          $total_minutes=$total_minutes+$minutes;
          if($type=='student' || $type=='parent'){

            if($total_minutes >=60){
              $udata=array('attempts'=>0,'status'=>0,'lock'=>0,'in_time'=>NULL,'msg'=>NULL);
              $this->db->set($udata);
              $this->db->where('username',$username);
              $this->db->update($tab);
                return array('result'=>false,'msg'=>'');
            }else{
              $remaining=60-$total_minutes;
              return array('result'=>true,'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
            }

          }else{
                 if($total_minutes >=15){
                   $udata=array('attempts'=>0,'status'=>0,'lock'=>0,'in_time'=>NULL,'msg'=>NULL);
                   $this->db->set($udata);
                   $this->db->where('username',$username);
                   $this->db->update($tab);
                     return array('result'=>false,'msg'=>'');
                 }else{
                   $remaining=15-$total_minutes;
                     return array('result'=>true,'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                 }

          }
        }else{
            if($row->attempts >0){
                return array('result'=>false,'msg'=>$row->msg);
            }else{
                return array('result'=>false,'msg'=>'');
            }

        }
        }else{
          return array('result'=>false,'msg'=>'');
        }
      }else{
        if($type=='staff'){
           return array('result'=>false,'msg'=>'Invalid Employee Code');
        }else if($type=='student' || $type=='parent'){
           return array('result'=>false,'msg'=>'Invalid Register Number');
        }

      }
    }

    public function check_user_otp($username){

        $this->db->select('*');
        $this->db->where(array('username'=>$username));
        $query2=$this->db->get('otp_attempts');
      // print_r($this->db->last_query());
        if($query2->num_rows() ==1){
          $row=$query2->row();
          $lock=$row->lock;
          if($lock==1){
          $datetime1=new DateTime($row->in_time);
          $datetime2=new DateTime(date('d-m-Y h:i:s'));
          $interval = $datetime1->diff($datetime2);
          $year=$interval->format('%y');
          $months=$interval->format('%m');
          $days=$interval->format('%a');
          $hours=$interval->format('%h');
          $minutes=$interval->format('%i');
          $total_minutes=$days*24*60;
          $total_minutes=$total_minutes+$hours*60;
          $total_minutes=$total_minutes+$minutes;

                 if($total_minutes >=15){
                   $udata=array('attempts'=>0,'status'=>0,'lock'=>0,'in_time'=>NULL,'msg'=>NULL);
                   $this->db->set($udata);
                   $this->db->where('username',$username);
                   $this->db->update('otp_attempts');
                     return array('result'=>false,'msg'=>'');
                 }else{
                   $remaining=15-$total_minutes;
                     return array('result'=>true,'msg'=>'Your account is locked.Please try after '.$remaining.' minutes.');
                 }


        }else{
            if($row->attempts >0){
                return array('result'=>false,'msg'=>$row->msg);
            }else{
                return array('result'=>false,'msg'=>'');
            }

        }
      } //else{
        //   $udata=array('attempts'=>1,'status'=>0,'lock'=>0,'in_time'=>date('d-m-Y h:i:s'),'msg'=>'2 attempts remaining');
        //   $this->db->set($udata);
        //   $this->db->where('username',$username);
        //   $this->db->update('otp_attempts');
        //   return array('result'=>false,'msg'=>'2 attempts remaining');
        // }

    }
}
