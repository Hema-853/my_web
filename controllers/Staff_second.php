<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

Class Staff_second extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'AU');
        $this->load->model('Staff_model_second', 'SMS');
        $this->load->model('General_model_second', 'GM');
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
              }
        } else {
            $this->load->view('Staff/reset_password');
        }
        //var_dump($this->session);
    }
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

   public function attendance_percentage(){
     $this->load->view('staff/attendance_percentage');
   }
   public function attendance_percentage_course(){
     $this->load->view('staff/attendance_percentage_course');
   }

   public function namelist(){
	    $this->load->view('staff/namelist');
   }

  
  
  public function  get_namelist(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
	$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
    $this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');

		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
					 $batch   = $this->input->post('batch');
					 $degree   = $this->input->post('degree');
					 $branch   = $this->input->post('branch');
					 $section   = $this->input->post('section');
					 
					 //$res=$this->SMS->get_namelist($cycle,$degree,$batch);
					 $res=$this->SMS->get_namelist($degree,$batch,$cycle,$branch,$section);
					echo json_encode($res);
    }
}

public function naac_form(){
	$this->load->view('staff/naac_form');
}
   public function  get_form2_3_data(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
//	$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
    $this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');

		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
				//	 $batch   = $this->input->post('batch');
					 $degree   = $this->input->post('degree');
					 $res=$this->SMS->get_form2_3_data($cycle,$degree);
					echo json_encode($res);
    }
}


public function naac_form_revaluation(){
	$this->load->view('staff/naac_form_revaluation');
}

public function  get_form_revaluation_data(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
//	$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
   $this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');

		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
				//	 $batch   = $this->input->post('batch');
					 $degree   = $this->input->post('degree');
					 $res=$this->SMS->get_form_revaluation_data($cycle,$degree);
					echo json_encode($res);
    }
}

public function naac_form_online(){
	$this->load->view('staff/naac_form_online');
}

public function  get_form_online_data(){
	$this->form_validation->set_rules('cycle','Cycle','trim|required|xss_clean');
//	$this->form_validation->set_rules('batch','Batch','trim|required|xss_clean');
 //  $this->form_validation->set_rules('degree','Degree','trim|required|xss_clean');

		if ($this->form_validation->run() == FALSE) {
			echo validation_errors();
		} else
		{
					 $cycle   = $this->input->post('cycle');
				//	 $batch   = $this->input->post('batch');
				//	 $degree   = $this->input->post('degree');
					 $res=$this->SMS->get_form_online_data($cycle);
					echo json_encode($res);
    }
}


public function faculty_details(){
	    $this->load->view('staff/faculty_details');
   }

      public function get_staffdata(){

		$staffname   = $this->input->post('staffname');
		$res=$this->SMS->get_staffdata($staffname);
		echo json_encode($res);

}
// Hema code start
public function activity(){
  $this->load->view('staff/activity');
}
  public function fetch_activities()
{
    $activities = $this->SMS->get_activities();
    echo json_encode($activities); 
}
public function upload_activity() {
    try {
        $staff_id = $this->session->userdata('username');
       $activity_name = $this->input->post('activity_type', true);
$activity_date = $this->input->post('activity_date', true);
$claim_id = $this->input->post('claim_id', true);
$project_id = $this->input->post('project_id', true);


        $details = $this->input->post('activity_description', true);
        $article_id = $this->input->post('article_id', true);
        $existing_unique_id = $this->input->post('unique_id', true);
        $document = null;

        if (empty($activity_name)) {
            throw new Exception('Activity type is required.');
        }

if ($activity_name === 'CON' && empty($claim_id)) {
    throw new Exception('Claim ID is required for Consultancy activities.');
}

if ($activity_name === 'IFF' && empty($project_id)) {
    throw new Exception('Project ID is required for Funded Project activities.');
}

        
        $full_activity_name = (strlen($activity_name) <= 4) 
            ? $this->SMS->get_full_activity_name($activity_name) 
            : $activity_name;

        
        $existing_data = $this->SMS->get_activity_by_name($existing_unique_id);
        if ($existing_data) {
            $unique_id = $existing_unique_id;
            $document = $existing_data['document'];
            $date = $existing_data['date']; 
        } else {
          
            $department_code = $this->SMS->get_department_code($staff_id);
            if (!$department_code) {
                throw new Exception('Department code not found.');
            }

            
            $current_year = date('Y');
            $current_month = date('n');
            $academic_year_start = ($current_month >= 7) ? $current_year : $current_year - 1;
            $academic_year_end = $academic_year_start + 1;
            $academic_year = sprintf("%d-%02d", $academic_year_start, $academic_year_end % 100);

            
            $activity_abbr = $activity_name; 
            $new_increment = $this->SMS->get_latest_increment($department_code, $academic_year, $activity_abbr) + 1;
            $unique_id = "{$department_code}/{$academic_year}/{$activity_abbr}/{$new_increment}";

            $date = date('Y-m-d'); 
        }

        
        if (!empty($_FILES['activity_file']['name'])) {
            $temp = explode(".", $_FILES['activity_file']['name']);
            $extension = strtolower(end($temp));

            if ($extension !== 'pdf') {
                throw new Exception('Only PDF files are allowed.');
            }

            $upload_path = FCPATH . 'uploads/activity_files/';
            $safe_unique_id = str_replace("/", "_", $unique_id);
            $new_name = "{$safe_unique_id}.pdf";

            
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            
            $config = [
                'file_name' => $new_name,
                'upload_path' => $upload_path,
                'allowed_types' => 'pdf',
                'overwrite' => true,
                'max_size' => 2048  
            ];

            $this->upload->initialize($config);
            if ($this->upload->do_upload('activity_file')) {
                $document = $new_name;
            } else {
                throw new Exception(strip_tags($this->upload->display_errors()));
            }
        }

       
        $requires_article_id = ['IJP', 'NJP', 'BCP', 'NCP', 'ICP'];
        if (in_array($activity_name, $requires_article_id) && empty($article_id)) {
            throw new Exception('Article ID is required for this activity type.');
        }

      
        if (!empty($article_id)) {
           $article_details = $this->SMS->get_article_details_with_authors($article_id);
         if ($article_details) {
          $first = $article_details[0]; 
    $authors = array_column($article_details, 'pname');
    $authors_str = implode(", ", array_filter($authors)); 
    
    $article_info = "{$authors_str} - Title: {$first['title']},Journal name: {$first['journal']}, Volume: {$first['volumeno']}, ISSN Print: {$first['issn_print']}, ISSN Online: {$first['issn_online']}, Impact Factor: {$first['impact_factor']}, DOI: {$first['doi']}, Pages: {$first['pageno_from']}-{$first['pageno_to']}.";
	
	if ($activity_name === 'IFF' && !empty($project_id)) {
    $project_details = $this->SMS->get_funded_project_details($project_id);
    
    if ($project_details) {
        $project_info = "Project Name: {$project_details['project_name']}, " .
                        "Funding Agency: {$project_details['funding_agency']}, " .
                        "From: {$project_details['funded_from']}, To: {$project_details['funded_to']}, " .
                        "Amount (Rs): {$project_details['amount_rs']}";
        $details = (!empty($details)) ? "{$details}\n\n{$project_info}" : $project_info;
    } else {
        throw new Exception('Invalid Project ID. No matching funded project found.');
    }
}


    $details = (!empty($details)) ? "{$details}\n\n{$article_info}" : $article_info;
} else {
    throw new Exception('Invalid Article ID. No matching record found.');
}

        }
		
		// ===  Project (IFF) Data Enrichment ===
if ($activity_name === 'IFF' && !empty($project_id)) {
    $project_details = $this->SMS->get_funded_project_details($project_id);
    
    if ($project_details) {
        $project_info = "Project Name: {$project_details['project_name']}, " .
                        "Funding Agency: {$project_details['funding_agency']}, " .
                        "From: {$project_details['funded_from']}, To: {$project_details['funded_to']}, " .
                        "Amount (Rs): {$project_details['amount_rs']}";
        $details = (!empty($details)) ? "{$details}\n\n{$project_info}" : $project_info;
    } else {
        throw new Exception('Invalid Project ID. No matching funded project found.');
    }
}

// === Consultancy (CON) Data Enrichment ===
if ($activity_name === 'CON' && !empty($claim_id)) {
    $claim_details = $this->SMS->get_claim_details_data($claim_id); 
    if ($claim_details) {
        $claim_info = "Project Title: " . ($claim_details['project_title'] ?? '-') . ", " .
                      "Company: " . ($claim_details['company'] ?? '-') . ", " .
                      "Duration: " . ($claim_details['duration_from'] ?? '-') . " to " . ($claim_details['duration_to'] ?? '-') . ", " .
                      "Total Sanctioned Amount: Rs. " . ($claim_details['total_sanctioned_amount'] ?? '-');

        $details = (!empty($details)) ? "{$details}\n\n{$claim_info}" : $claim_info;
    } else {
        throw new Exception('Invalid Claim ID. No matching consultancy record found.');
    }
}




        
        $data = [
    'details' => $details,
    'document' => $document,
    'date' => $date,
    'activity_date' => $activity_date,
    'articleid' => $article_id,
    'claim_id' => $claim_id,
    'project_id' => $project_id
];
        if ($existing_data) {
            $this->SMS->update_activity($unique_id, $data);
            $msg = "Activity updated successfully.";
        } else {
            $data['staffid'] = $staff_id;
            $data['unique_id'] = $unique_id;
            $data['activity_name'] = $full_activity_name;
            $this->SMS->save_activity($data);
            $msg = "Activity saved successfully.";
        }

        echo json_encode(['msg' => $msg, 'result' => true]);

    } catch (Exception $e) {
        echo json_encode(['msg' => 'Error: ' . $e->getMessage(), 'result' => false]);
    }
}




public function get_filtered_activities() {
    $staff_id = $this->session->userdata('username');
    $month_year = $this->input->post('month_year');
    $activity_name = $this->input->post('activity_name');

    if (empty($staff_id) || empty($month_year)) {
        echo json_encode(['result' => false, 'msg' => 'Invalid request. Please select a valid month and year.']);
        return;
    }

    $activities = $this->SMS->fetch_staff_activities($staff_id, $month_year, $activity_name);

    if (!empty($activities)) {
        echo json_encode(['result' => true, 'data' => $activities]);
    } else {
        echo json_encode(['result' => false, 'msg' => 'No activities found for the selected period.']);
    }
}

public function get_activity_list() {
    $activities = $this->SMS->fetch_all_activities(); 

    if (!empty($activities)) {
        echo json_encode(['result' => true, 'data' => $activities]);
    } else {
        echo json_encode(['result' => false, 'msg' => 'No activities found.']);
    }
}

public function get_activity_details_edit() {
    $activity_id = $this->input->post('activity_id'); 

    $activity = $this->SMS->get_activity_by_name($activity_id);

    if ($activity) {
        echo json_encode([
            'result' => true,
            'data' => [
                'activity_name' => $activity['activity_name'] ?? '',
                'details' => $activity['details'] ?? '',
                'activity_id' => $activity['unique_id'] ?? '', 
                'activity_type' => $activity['activity_type'] ?? '', 
                'document' => $activity['document'] ?? ''
            ]
        ]);
    } else {
        echo json_encode(['result' => false]);
    }
}
public function download_activities_pdf()
{
    require_once APPPATH . 'plugins/fpdf.php';

    
    if (ob_get_length()) {
        ob_end_clean();
    }
    ob_start();

    $staff_id = $this->session->userdata('username');
    $month_year = $this->input->get('month_year') ?? 'N/A';
    $activity_name = $this->input->get('activity_name') ?? '';

    if ($activity_name == 'All Activities') {
        $activity_name = ''; 
    }

    $formatted_display_month_year = ($month_year == 'N/A' || empty($month_year)) 
        ? "Not Available" 
        : date("F Y", strtotime($month_year . "-01"));

    
    $activities = $this->SMS->get_filtered_activities($month_year, $activity_name, $staff_id);

    if (empty($activities)) {
        exit('No activities found.');
    }

    $grouped_activities = [];
    foreach ($activities as $activity) {
        $grouped_activities[$activity->activity_activity_name][] = $activity;
    }

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Times', 'B', 12);

   
    $pdf->Cell(190, 10, "Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110", 0, 1, 'C');
    $pdf->SetFont('Times', '', 10);
    $pdf->Cell(190, 8, "(An Autonomous Institution, Affiliated to Anna University, Chennai)", 0, 1, 'C');
    $pdf->Ln(5);

    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(190, 10, "Activity Report for the Month of $formatted_display_month_year", 0, 1, 'C');
    $pdf->Ln(5);

   
$firstEntry = true;
if ($firstEntry) {
    $staff = reset($activities); 

    $pdf->SetFont('Times', 'B', 12);
    $pdf->Cell(40, 7, "Staff ID:", 0, 0, 'L');
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(60, 7, $staff->staffid ?? 'N/A', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', 12);
    $pdf->Cell(40, 7, "Staff Name:", 0, 0, 'L');
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(60, 7, $staff->staffname ?? 'N/A', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', 12);
    $pdf->Cell(40, 7, "Department:", 0, 0, 'L');
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(60, 7, $staff->department ?? 'N/A', 0, 1, 'L');

    $pdf->Ln(5); 
    $firstEntry = false;
}

    
    $activity_number = 1; 
    foreach ($grouped_activities as $activity_name => $activity_list) {
        
        $pdf->SetFont('Times', 'B', 12);
        $pdf->Cell(190, 7, "$activity_number. $activity_name", 0, 1, 'L');
        $pdf->Ln(3);
        $activity_number++;

       
        $pdf->SetFont('Times', '', 10);

        foreach ($activity_list as $activity) {
            $activity_details = html_entity_decode($activity->details ?? 'N/A', ENT_QUOTES, 'UTF-8');
            $activity_details = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $activity_details);

            
            $pdf->MultiCell(190, 7, ($activity->unique_id ?? 'N/A') . " " . $activity_details, 0, 'L');
            $pdf->Ln(3); 
        }

        $pdf->Ln(5);
    }

   
    $pdf->Output('D', "Activity_Report_" . str_replace(" ", "_", $formatted_display_month_year) . ".pdf");
    exit;
}



public function department_wise_activity() {
    $this->load->view('staff/department_wise_activity');
}


    public function get_staff_activity_report() {
        $department = $this->input->post('department', true);
        $month = $this->input->post('month', true);
        $year = $this->input->post('year', true);

        if (!$month || !$year) {
            echo json_encode(['result' => false, 'message' => 'Please provide valid filters.']);
            return;
        }

        $result = $this->SMS->get_staff_activity_report($department, $month, $year);

        if ($result === false) {
            echo json_encode(['result' => false, 'message' => 'Database error. Check logs.']);
        } elseif (!empty($result)) {
            echo json_encode(['result' => true, 'data' => $result]);
        } else {
            echo json_encode(['result' => false, 'message' => 'No data found for the selected filters.']);
        }
    }

    public function get_activity_details() {
        $activity_id = $this->input->post('activity_id', true);
        $department = $this->input->post('department', true);
        $month = $this->input->post('month', true);
        $year = $this->input->post('year', true);

        if (empty($activity_id) || empty($month) || empty($year)) {
            echo json_encode(['result' => false, 'message' => 'Invalid request parameters.']);
            return;
        }

        $data = $this->SMS->get_activity_details($activity_id, $department, $month, $year);

        if ($data) {
            echo json_encode(['result' => true, 'data' => $data]);
        } else {
            echo json_encode(['result' => false, 'message' => 'No details found for this activity.']);
        }
    }

  public function download_activity_pdf($month = null, $year = null, $department = null, $activity_id = null) {
    require_once APPPATH . 'plugins/fpdf.php'; 

    if (empty($month) || empty($year)) {
        show_error("Month and Year are required.", 400);
        return;
    }

    $department = !empty($department) ? urldecode($department) : 'All Departments';

    $activity_data = $this->SMS->get_activity_details($activity_id, $department, $month, $year);

    if (!$activity_data) {
        show_error("No details found for this activity report.", 404);
        return;
    }

    function decodeText($text) {
        return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $text);
    }

    $pdf = new FPDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    
    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(190, 6, decodeText("Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110"), 0, 1, 'C');
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(190, 5, decodeText("(An Autonomous Institution, Affiliated to Anna University, Chennai)"), 0, 1, 'C');
    $pdf->Ln(2); 

    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(190, 6, decodeText("Activity Details Report for " . date('F', strtotime("1-$month-$year")) . ", $year"), 0, 1, 'C'); 
    $pdf->Ln(3);

    $current_department = "";
    $current_activity = "";

    foreach ($activity_data as $activity) {
        if (isset($activity['dept']) && $activity['dept'] != $current_department) {
            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(190, 5, decodeText("Department of {$activity['dept']}"), 0, 1, 'C');
            $pdf->Ln(3);
            $current_department = $activity['dept'];
        }

        if ($activity['activity_name'] != $current_activity) {
            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(190, 5, decodeText("{$activity['id']}. {$activity['activity_name']}"), 0, 1, 'L');
            $pdf->Ln(2);
            $current_activity = $activity['activity_name'];
        }

        $pdf->SetFont('Times', '', 11);
        $pdf->MultiCell(190, 5, decodeText("{$activity['unique_id']}, {$activity['details']}"), 0, 'L');
        $pdf->Ln(2);
    }

    ob_clean(); 
    $pdf->Output('D', "Activity_Report_{$month}_{$year}.pdf");
    exit;
}



   public function get_all_activities() {
        $department = $this->input->post('department', true) ?: 'all';

        $result = $this->SMS->get_all_activities($department);

        if (!empty($result)) {
            echo json_encode(['result' => true, 'data' => $result]);
        } else {
            echo json_encode(['result' => false, 'message' => 'No activities found.']);
        }
    }
public function download_all_activities_pdf() {
    require_once APPPATH . 'plugins/fpdf.php';

    $department = $this->input->get('department') ?: 'all';
    $activities = $this->SMS->get_all_activities($department);

    

    
    $grouped_activities = [];
    foreach ($activities as $activity) {
        $month_year = ($activity['month'] ?? 'Unknown Month') . ' ' . ($activity['year'] ?? 'Unknown Year');
        $activity_name = $activity['activity_name'];
        $dept = $activity['department'];

        $grouped_activities[$month_year][$activity_name][$dept][] = $activity;
    }

    
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(190, 10, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110', 0, 1, 'C');
    $pdf->Cell(190, 10, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 1, 'C');
    $pdf->Cell(190, 10, 'Consolidated Activity Report', 0, 1, 'C');

    $pdf->Ln(5);

  
    foreach ($grouped_activities as $month_year => $activities_by_name) {
       
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(190, 10, mb_convert_encoding($month_year, 'ISO-8859-1', 'UTF-8'), 0, 1, 'L');
        $pdf->Ln(3);

        foreach ($activities_by_name as $activity_name => $departments) {
            
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Cell(190, 8, mb_convert_encoding($activity_name, 'ISO-8859-1', 'UTF-8'), 0, 1, 'L');
            $pdf->Ln(2);

            foreach ($departments as $department => $activity_list) {
                
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->Cell(190, 6, mb_convert_encoding("Department of $department", 'ISO-8859-1', 'UTF-8'), 0, 1, 'L');
                $pdf->Ln(2);

                foreach ($activity_list as $activity) {
                    $unique_id = $activity['unique_id'] ?? 'N/A';
                    $details = $activity['details'] ?? 'No details available';

                    $activity_text = "$unique_id , $details";
                    $pdf->SetFont('Arial', '', 10);
                    $pdf->MultiCell(0, 6, mb_convert_encoding($activity_text, 'ISO-8859-1', 'UTF-8'));
                    $pdf->Ln(2);
                }

                $pdf->Ln(3);
            }

            $pdf->Ln(5);
        }
    }

    $pdf->Output('D', 'All_Activities_Report.pdf');
}


    

   
    


public function get_monthwise_activities() {
    $department = $this->input->post('department', true) ?: 'all';
    $month = $this->input->post('month', true);
    $year = $this->input->post('year', true);

    if (empty($month) || empty($year)) {
        echo json_encode(['result' => false, 'message' => 'Month and year are required.']);
        return;
    }


    $result = $this->SMS->get_monthwise_activities($month, $year, $department);

    if (!empty($result)) {
        echo json_encode(['result' => true, 'data' => $result]);
    } else {
        echo json_encode(['result' => false, 'message' => 'No activities found for the selected filters.']);
    }
}
public function download_monthwise_activities_pdf() {
    require_once APPPATH . 'plugins/fpdf.php'; 

    ob_clean();
    ob_start();

    $month = $this->input->get('month');
    $year = $this->input->get('year');
    $department = $this->input->get('department', true) ?: 'All Departments';

    if (empty($month) || empty($year)) {
        echo "Month and year are required.";
        exit;
    }

   
    if (ctype_digit($month) && $month >= 1 && $month <= 12) {
        $monthFormatted = date('F', mktime(0, 0, 0, $month, 1, $year));
    } else {
        echo "Invalid month value.";
        exit;
    }

    $activities = $this->SMS->get_monthwise_activities($month, $year, $department);

    $groupedActivities = [];
    foreach ($activities as $activity) {
        $groupedActivities[$activity['department']][$activity['activity_name']][] = $activity;
    }

    $pdf = new FPDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Times', 'B', 14);

    
    $pdf->Cell(190, 10, mb_convert_encoding("Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110", "ISO-8859-1", "UTF-8"), 0, 1, 'C');
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(190, 5, mb_convert_encoding("(An Autonomous Institution, Affiliated to Anna University, Chennai)", "ISO-8859-1", "UTF-8"), 0, 1, 'C');
    $pdf->Ln(5);

    
    $pdf->SetFont('Times', 'B', 16);
    $pdf->Cell(190, 10, mb_convert_encoding("Monthly Activity Report for $monthFormatted, $year", "ISO-8859-1", "UTF-8"), 0, 1, 'C');
    $pdf->Ln(5);

    foreach ($groupedActivities as $deptName => $activities) {
        $pdf->SetFont('Times', 'B', 14);
        $pdf->Cell(190, 7, mb_convert_encoding("Department of " . ucwords(strtolower($deptName)), "ISO-8859-1", "UTF-8"), 0, 1, 'L');
        $pdf->Ln(3);

        foreach ($activities as $activityName => $activityDetails) {
            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(190, 7, mb_convert_encoding($activityName, "ISO-8859-1", "UTF-8"), 0, 1, 'L');
            $pdf->Ln(2);

            foreach ($activityDetails as $activity) {
                $pdf->SetFont('Times', '', 12);
                $activityText = $activity['unique_id'] . " " . $activity['details'];
                $cleanText = preg_replace('/[\x00-\x1F\x7F-\x9F]/u', '', $activityText);
                $encodedText = mb_convert_encoding($cleanText, "ISO-8859-1", "UTF-8");

                $pdf->MultiCell(190, 7, $encodedText, 0, 'L');
                $pdf->Ln(2);
            }
            $pdf->Ln(2);
        }
        $pdf->Ln(3);
    }

    $pdf->SetY(-15);
    $pdf->SetFont('Times', 'I', 10);
    $pdf->Cell(0, 10, mb_convert_encoding('Page ' . $pdf->PageNo() . ' of {nb}', "ISO-8859-1", "UTF-8"), 0, 0, 'C');

    $pdf->Output('D', "Monthly_Activity_Report_{$monthFormatted}_$year.pdf");

    ob_end_flush();
    exit;
}


 
public function overall_activity_report()
{
    $this->load->view('staff/overall_activity_report');
}

public function getActivityReport() {
    $monthYear = $this->input->post('month_year'); 

    if (!$monthYear || strpos($monthYear, '-') === false) {
        echo json_encode(['success' => false, 'message' => 'Invalid month/year format.']);
        return;
    }

    list($year, $month) = explode('-', $monthYear);

    if (!is_numeric($year) || !is_numeric($month)) {
        echo json_encode(['success' => false, 'message' => 'Invalid month or year.']);
        return;
    }



    

    $response = $this->SMS->get_activity_report($month, $year);
    echo json_encode($response);
}
public function downloadActivityReportPdf() {
    require_once APPPATH . 'plugins/fpdf.php'; 
    
    $monthYear = $this->input->get('month_year');

    if (!$monthYear || strpos($monthYear, '-') === false) {
        echo "Invalid month/year format.";
        return;
    }

    list($year, $month) = explode('-', $monthYear);

    $report = $this->SMS->get_activity_report($month, $year);

    $pdf = new FPDF();
    $pdf->AddPage('L', 'A4'); 
    $pdf->SetFont('Arial', 'B', 12);

   
    $pdf->Cell(0, 6, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110', 0, 1, 'C');
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 6, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 1, 'C');
    $pdf->Ln(3);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, "Overall Report for " . date('F Y', strtotime($monthYear . '-01')), 0, 1, 'C');
    $pdf->Ln(5);

    
    $numDepartments = count($report['departments']);
    $activityColWidth = 80; 
    $deptColWidth = floor((270 - $activityColWidth) / ($numDepartments + 1)); 

   
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(200, 200, 200);
    $pdf->Cell($activityColWidth, 10, 'Activity Name', 1, 0, 'C', true);

    foreach ($report['departments'] as $dept) {
        $pdf->Cell($deptColWidth, 10, $dept, 1, 0, 'C', true);
    }
    $pdf->Cell($deptColWidth, 10, 'Total', 1, 1, 'C', true);

    
    $pdf->SetFont('Arial', '', 10);
    foreach ($report['data'] as $activity => $counts) {
        $pdf->Cell($activityColWidth, 8, $activity, 1, 0);
        $activityTotal = 0;

        foreach ($report['departments'] as $dept) {
            $count = isset($counts[$dept]) ? $counts[$dept] : 0;
            $pdf->Cell($deptColWidth, 8, $count, 1, 0, 'C');
            $activityTotal += $count;
        }
        $pdf->Cell($deptColWidth, 8, $activityTotal, 1, 1, 'C');
    }

    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell($activityColWidth, 10, 'Total', 1, 0, 'C', true);

   
    $grandTotal = 0;
    $validTotals = array_slice($report['totals'], 0, $numDepartments);

    foreach ($validTotals as $total) {
        $pdf->Cell($deptColWidth, 10, $total, 1, 0, 'C', true);
        $grandTotal += $total;
    }

    
    $pdf->Cell($deptColWidth, 10, $grandTotal, 1, 1, 'C', true);

   
    $pdf->Output("D", "Activity_Report_$monthYear.pdf"); 
}


public function getActivityDetailsReport() {
    $activityKey = $this->input->post('activityName');
    $department = $this->input->post('department');
    $monthYear = $this->input->post('month_year');

    if (!$monthYear) {
        echo json_encode(['success' => false, 'message' => 'Invalid input parameters.']);
        return;
    }

    list($year, $month) = explode('-', $monthYear);

    
    $activityName = null;
    if (!empty($activityKey) && strpos($activityKey, '. ') !== false) {
        list($activityId, $activityName) = explode('. ', $activityKey, 2);
    }

    $details = $this->SMS->get_activity_details_with_articles_by_name($activityName, $department, $month, $year);

    echo json_encode([
        'success' => !empty($details),
        'data' => array_map(function($activity) {
            return [
                'id' => $activity['id'],  
                'activity_name' => $activity['activity_full_name'],  
                'department' => $activity['department'],  
                'unique_id' => $activity['unique_id'],  
                'staffname' => $activity['staffname'],  
                'details' => $activity['details'],  
                'article_details' => $activity['article_details'] ?? null,  
                'document' => $activity['document']  
            ];
        }, $details),
        'message' => $details ? '' : 'No details found.'
    ]);
}

public function downloadActivityDetailsReport() {
    require_once APPPATH . 'plugins/fpdf.php';

    if (ob_get_length()) {
        ob_end_clean();
    }
    header("Content-Encoding: None", true);

    $activityKey = $this->input->get('activityName');
    $department = $this->input->get('department');
    $monthYear = $this->input->get('month_year');

    if (empty($monthYear)) {
        die("Invalid input parameters.");
    }
    list($year, $month) = explode('-', $monthYear);
    $monthName = date('F', mktime(0, 0, 0, $month, 1));

    if (!empty($activityKey) && (strtolower($activityKey) === 'total' || strtolower($activityKey) === 'grand total')) {
        $activityKey = null;
    }
    if (!empty($department) && strtolower($department) === 'total') {
        $department = null;
    }

    if (!empty($activityKey) && strpos($activityKey, '. ') !== false) {
        list($activityId, $activityKey) = explode('. ', $activityKey, 2);
    }

   

    $details = $this->SMS->get_activity_details_with_articles_by_name($activityKey, $department, $month, $year);

   
    function decodeText($text) {
    return mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
}


    $pdf = new FPDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();

    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(0, 8, decodeText('Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110'), 0, 1, 'C');
    $pdf->SetFont('Times', 'I', 12);
    $pdf->Cell(0, 6, decodeText('(An Autonomous Institution, Affiliated to Anna University, Chennai)'), 0, 1, 'C');
    $pdf->Ln(3);

    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(0, 8, decodeText("Activity Report for $monthName $year"), 0, 1, 'C');
    $pdf->Ln(2);

    if (!empty($details)) {
        $currentDepartment = "";
        $currentActivity = "";

        foreach ($details as $item) {
            if ($currentDepartment !== $item['department']) {
                $currentDepartment = $item['department'];
                $pdf->SetFont('Times', 'B', 12);
                $pdf->Cell(0, 6, decodeText("Department of $currentDepartment"), 0, 1, 'C');
                $pdf->Ln(2);
                $currentActivity = "";
            }

            if ($currentActivity !== $item['activity_name']) {
                $currentActivity = $item['activity_name'];
                $pdf->SetFont('Times', 'B', 11);
                $pdf->Cell(0, 6, decodeText($currentActivity), 0, 1, 'L');
            }

            $pdf->SetFont('Times', '', 11);
            $pdf->MultiCell(0, 5, decodeText("{$item['unique_id']} ,{$item['details']}"), 0, 'L');
            $pdf->Ln(1);
        }
    } else {
        $pdf->Cell(0, 6, decodeText("No records found."), 0, 1, 'C');
    }

    header("Content-Disposition: attachment; filename=Activity_Details_Report_{$monthName}_{$year}.pdf");
    $pdf->Output("D", "Activity_Details_Report_{$monthName}_{$year}.pdf");
    exit;
}

public function consolidated_activity_report()
{
    $this->load->view('staff/consolidated_activity_report');
}

public function getConsolidatedActivityReport() {
        $fromMonthYear = $this->input->post('from_month_year');
        $toMonthYear = $this->input->post('to_month_year');

        if (!$fromMonthYear || !$toMonthYear || strpos($fromMonthYear, '-') === false || strpos($toMonthYear, '-') === false) {
            echo json_encode(['success' => false, 'message' => 'Invalid date format.']);
            return;
        }

        list($fromYear, $fromMonth) = explode('-', $fromMonthYear);
        list($toYear, $toMonth) = explode('-', $toMonthYear);

        if (!is_numeric($fromYear) || !is_numeric($fromMonth) || !is_numeric($toYear) || !is_numeric($toMonth)) {
            echo json_encode(['success' => false, 'message' => 'Invalid month or year.']);
            return;
        }

        $response = $this->SMS->get_consolidated_activity_report($fromMonth, $fromYear, $toMonth, $toYear);
        echo json_encode($response);
    }
	public function downloadConsolidatedActivityReportPdf() {
    require_once APPPATH . 'plugins/fpdf.php'; 
    
    $fromMonthYear = $this->input->get('from_month_year');
    $toMonthYear = $this->input->get('to_month_year');

    if (!$fromMonthYear || !$toMonthYear || strpos($fromMonthYear, '-') === false || strpos($toMonthYear, '-') === false) {
        echo "Invalid date format.";
        return;
    }

    list($fromYear, $fromMonth) = explode('-', $fromMonthYear);
    list($toYear, $toMonth) = explode('-', $toMonthYear);

    $report = $this->SMS->get_consolidated_activity_report($fromMonth, $fromYear, $toMonth, $toYear);

    $pdf = new FPDF();
    $pdf->AddPage('L', 'A4'); 
    $pdf->SetFont('Arial', 'B', 12);

    
    $pdf->Cell(0, 6, 'Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110', 0, 1, 'C');
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 6, '(An Autonomous Institution, Affiliated to Anna University, Chennai)', 0, 1, 'C');
    $pdf->Ln(3);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, "Consolidated Activity Report from " . date('F Y', strtotime($fromMonthYear . '-01')) . " to " . date('F Y', strtotime($toMonthYear . '-01')), 0, 1, 'C');
    $pdf->Ln(5);

    
    $activityColWidth = 80;
    $numDepartments = count($report['departments']);
    $deptColWidth = floor((270 - $activityColWidth) / ($numDepartments + 1)); 

    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(200, 200, 200);
    $pdf->Cell($activityColWidth, 10, 'Activity Name', 1, 0, 'C', true);
    foreach ($report['departments'] as $dept) {
        $pdf->Cell($deptColWidth, 10, $dept, 1, 0, 'C', true);
    }
    $pdf->Cell($deptColWidth, 10, 'Total', 1, 1, 'C', true);

   
    $pdf->SetFont('Arial', '', 10);
    foreach ($report['data'] as $activity => $counts) {
        $pdf->Cell($activityColWidth, 8, $activity, 1, 0);
        $activityTotal = 0;
        foreach ($report['departments'] as $dept) {
            $count = isset($counts[$dept]) ? $counts[$dept] : 0;
            $pdf->Cell($deptColWidth, 8, $count, 1, 0, 'C');
            $activityTotal += $count;
        }
        $pdf->Cell($deptColWidth, 8, $activityTotal, 1, 1, 'C');
    }

    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell($activityColWidth, 10, 'Total', 1, 0, 'C', true);
    $grandTotal = 0;
    foreach ($report['departments'] as $dept) {
        $deptTotal = $report['totals'][$dept] ?? 0;
        $pdf->Cell($deptColWidth, 10, $deptTotal, 1, 0, 'C', true);
        $grandTotal += $deptTotal;
    }
    $pdf->Cell($deptColWidth, 10, $grandTotal, 1, 1, 'C', true);

   
    $pdf->Output("D", "Consolidated_Activity_Report_{$fromMonthYear}_to_{$toMonthYear}.pdf"); 
}



 public function get_activity_details_report() {
    $activity = $this->input->post('activity') ?? '';
    $dept = $this->input->post('dept') ?? '';
    $fromMonthYear = $this->input->post('from_month_year');
    $toMonthYear = $this->input->post('to_month_year');

   

    if (empty($fromMonthYear) || empty($toMonthYear)) {
      
	  
        echo json_encode(['success' => false, 'message' => 'Invalid data received. Please check input fields.']);
        return;
    }

    list($fromYear, $fromMonth) = explode('-', $fromMonthYear);
    list($toYear, $toMonth) = explode('-', $toMonthYear);

    $response = $this->SMS->fetch_activity_details($activity, $dept, $fromMonth, $fromYear, $toMonth, $toYear);
    
   

    echo json_encode($response);
}
public function download_activity_details_pdf() {
    require_once APPPATH . 'plugins/fpdf.php';

    $activity  = $this->input->get('activity') ?? '';
    $dept      = $this->input->get('dept') ?? '';
    $type      = $this->input->get('type') ?? ''; 
    $fromMonth = $this->input->get('fromMonth');
    $fromYear  = $this->input->get('fromYear');
    $toMonth   = $this->input->get('toMonth');
    $toYear    = $this->input->get('toYear');

    if (empty($fromMonth) || empty($fromYear) || empty($toMonth) || empty($toYear)) {
        die("Error: Missing required parameters!");
    }

    $fromMonthName = DateTime::createFromFormat('!m', $fromMonth)->format('F'); 
    $toMonthName   = DateTime::createFromFormat('!m', $toMonth)->format('F');   

    $activities = $this->SMS->fetch_activity_details($activity, $dept, $fromMonth, $fromYear, $toMonth, $toYear, $type);
    
    if (empty($activities['data'])) {
        die("No records found for the selected criteria.");
    }

    $pdf = new FPDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    
    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(190, 7, "Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110", 0, 1, 'C');
    $pdf->SetFont('Times', 'I', 12);
    $pdf->Cell(190, 7, "(An Autonomous Institution, Affiliated to Anna University, Chennai)", 0, 1, 'C');
    $pdf->Ln(5);

    $pdf->SetFont('Times', 'B', 12);
    $pdf->Cell(190, 7, "Activity Report from $fromMonthName $fromYear to $toMonthName $toYear", 0, 1, 'C');
    $pdf->Ln(5);

    $groupedData = [];
    foreach ($activities['data'] as $record) {
        $activityName = !empty($record['activity_name']) ? $record['activity_name'] : 'Unknown Activity';
        $deptName     = !empty($record['department']) ? $record['department'] : 'Unknown Department'; 

        $groupedData[$activityName][$deptName][] = $record;
    }

   $groupedData = [];
foreach ($activities['data'] as $record) {
    $deptName     = !empty($record['department']) ? $record['department'] : 'Unknown Department'; 
    $activityName = !empty($record['activity_name']) ? $record['activity_name'] : 'Unknown Activity';
    $groupedData[$deptName][$activityName][] = $record;
}

foreach ($groupedData as $deptName => $activities) {
    
    $pdf->SetFont('Times', 'B', 12);
    $pdf->Cell(190, 7, "Department of " . mb_convert_encoding($deptName, 'ISO-8859-1', 'UTF-8'), 0, 1, 'C'); 
    $pdf->Ln(4); 

    foreach ($activities as $activityName => $records) {
        
        $pdf->SetFont('Times', 'B', 11);
        $pdf->Cell(190, 6, mb_convert_encoding($activityName, 'ISO-8859-1', 'UTF-8'), 0, 1, 'L');
        $pdf->Ln(2); 

        
        $pdf->SetFont('Times', '', 11);
        foreach ($records as $record) {
            $details = mb_convert_encoding($record['formatted_details'], 'ISO-8859-1', 'UTF-8');
            $pdf->MultiCell(190, 6, $details, 0, 'L');
            $pdf->Ln(1);
        }
        $pdf->Ln(3);
    }
    $pdf->Ln(5);
}


    
    ob_end_clean();
    $pdf->Output('D', "Activity_Report_{$fromMonthName}_{$fromYear}_to_{$toMonthName}_{$toYear}.pdf");
    exit;
}
public function get_activity_details_excel() {
    $activity = $this->input->get('activity');
    $from = $this->input->get('from_month_year');
    $to = $this->input->get('to_month_year');

    if (!$activity || !$from || !$to) {
        echo "Invalid input.";
        return;
    }

    $data = $this->SMS->get_activity_details_excel($activity, $from, $to);

    if (empty($data)) {
        echo "No data found for this activity.";
        return;
    }
	
try {
    $fromFormatted = DateTime::createFromFormat('Y-m', $from)->format('F-Y');
    $toFormatted = DateTime::createFromFormat('Y-m', $to)->format('F-Y');
} catch (Exception $e) {
    echo "Invalid date format.";
    return;
}


    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"{$activity}_Report.xls\"");
    header("Pragma: no-cache");
    header("Expires: 0");
	
	echo "<table border='0' style='font-weight: bold;'>
    <tr><td colspan='38' align='center' style='font-size:18px;'>Sri Sivasubramaniya Nadar College of Engineering, Kalavakkam 603110</td></tr>
    <tr><td colspan='38' align='center' style='font-size:14px;'>(An Autonomous Institution, Affiliated to Anna University, Chennai)</td></tr>
   <tr><td colspan='38' align='center' style='font-size:14px;'>Activity Report from {$fromFormatted} to {$toFormatted}</td></tr>
    <tr><td colspan='38'>&nbsp;</td></tr> <!-- Blank line for spacing -->
</table>";

    echo "<table border='1'>
        <tr>
            <th>S.No</th>
            <th>SSN Student / Faculty (Author 1)</th>
            <th>Employee Code (1) as per ERP</th>
            <th>Designation (1)</th>
            <th>Department (1)</th>
            <th>SSN Student / Faculty (Author 2)</th>
            <th>Employee Code (2) as per ERP</th>
            <th>Designation (2)</th>
            <th>Department (2)</th>
            <th>SSN Student / Faculty (Author 3)</th>
            <th>Employee ID (3) as per ERP</th>
            <th>Designation (3)</th>
            <th>Department (3)</th>
            <th>Co-Authors from Other institutions</th>
            <th>Institution</th>
            <th>Email ID of First Author from SSN</th>
            <th>Paper Title</th>
            <th>Journal Name</th>
            <th>ISSN/E-ISSN number</th>
            <th>Month of Publication</th>
            <th>Year of Publication</th>
            <th>Vol.No.</th>
            <th>Issue.No</th>
            <th>Page.No.From</th>
            <th>Page.No.To</th>
            <th>Thomson Reuters</th>
            <th>Scopus</th>
            <th>Impact Factor</th>
            <th>Clarivate</th>
            <th>Article ID</th>
			<th>Activity ID</th>
		    <th>National</th>
            <th>International</th>
            <th>Paid</th>
            <th>Unpaid</th>
            <th>DOI</th>
            <th>Q1/Q2/Q3/ Others</th>
            <th>Is it listed in UGC CARE</th>
        </tr>";

    $i = 1;
    foreach ($data as $item) {
        $a1 = $item['author1'] ?? [];
        $a2 = $item['author2'] ?? [];
        $a3 = $item['author3'] ?? [];

        echo "<tr>
            <td>{$i}</td>
            <td>" . ($a1['pname'] ?? '') . "</td>
            <td>" . ($a1['empcode'] ?? '') . "</td>
            <td>" . ($a1['designation'] ?? '') . "</td>
            <td>" . ($a1['department'] ?? '') . "</td>
            <td>" . ($a2['pname'] ?? '') . "</td>
            <td>" . ($a2['empcode'] ?? '') . "</td>
            <td>" . ($a2['designation'] ?? '') . "</td>
            <td>" . ($a2['department'] ?? '') . "</td>
            <td>" . ($a3['pname'] ?? '') . "</td>
            <td>" . ($a3['empcode'] ?? '') . "</td>
            <td>" . ($a3['designation'] ?? '') . "</td>
            <td>" . ($a3['department'] ?? '') . "</td>
            <td>{$item['coauthors_other']}</td>
            <td>{$item['coauthors_inst']}</td>
            <td>{$item['emailid']}</td>
			<td>{$item['paper_title']}</td>

            <td>{$item['journal_name']}</td>
            <td>{$item['issn']}</td>
            <td>{$item['month']}</td>
            <td>{$item['year']}</td>
            <td>{$item['volume']}</td>
            <td>{$item['issue']}</td>
            <td>{$item['page_from']}</td>
            <td>{$item['page_to']}</td>
            <td>{$item['thomson_reuters']}</td>
            <td>{$item['scopus']}</td>
            <td>{$item['impact_factor']}</td>
            <td>{$item['clarivate']}</td>
            <td>{$item['articleid']}</td>
			<td>{$item['activity_id']}</td>
			
            <td>{$item['national']}</td>
            <td>{$item['international']}</td>
            <td>{$item['paid']}</td>
            <td>{$item['unpaid']}</td>
            <td>{$item['doi']}</td>
            <td>{$item['quartile']}</td>
            <td>{$item['ugc_care']}</td>
        </tr>";
        $i++;
    }

    echo "</table>";
    exit;
}




public function subjectwise_arrear_list()
{
    $this->load->view('staff/subjectwise_arrear_list');
}
public function fetch_arrear_list()
{
    $subject_code = $this->input->post('subject_code');

    if (empty($subject_code)) {
        echo json_encode(['error' => 'Subject Code is required']);
        return;
    }

    $arrear_students = $this->SMS->get_arrear_list($subject_code);
    $subject_details = $this->SMS->get_subject_name($subject_code);

    if ($arrear_students === false) { 
        echo json_encode(['error' => 'Database query failed.']);
        return;
    }

    if (!empty($arrear_students)) {
        echo json_encode([
            'students' => $arrear_students,
            'subject_name' => $subject_details['subject_name'] ?? 'N/A'
        ]);
    } else {
        echo json_encode(['error' => 'No arrear students found.']);
    }
}
public function add_activity(){
        $this->load->view('staff/add_activity');
}


public function insert() {
    $data = [
        'activity_abbr' => $this->input->post('activity_abbr'),
        'activity_name' => $this->input->post('activity_name'),
        'helptext' => $this->input->post('helptext')
    ];

    if ($this->db->insert('activities', $data)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}


    public function get_next_activity_id() {
    $next_id = $this->SMS->get_next_activity_id();

    if ($next_id) {
        echo json_encode(['next_id' => $next_id]);
    } else {
        echo json_encode(['error' => 'Failed to fetch next ID']);
    }
}

    
   
   


    public function check_activity_exists() {
        $activity_name = $this->input->post('activity_name');

        $exists = $this->SMS->check_activity_exists($activity_name);
        echo json_encode(["exists" => $exists]);
    }

   public function update_activity_as_removed() {
   $activity_name = trim($this->input->post('activity_name'));


    if ($this->SMS->update_activity_as_removed($activity_name)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}

	


  


  
public function search_activity() {
    $faculty_id = $this->input->post('faculty_id');
    $month_year = $this->input->post('month_year');
    $department = $this->input->post('department');

    if (empty($month_year) || empty($department)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        return;
    }

    $result = $this->SMS->get_activity($faculty_id, $month_year, $department);

    if ($result) {
        foreach ($result as &$activity) {
            if (!empty($activity['document'])) {
                $document_path = FCPATH . 'uploads/activity_files/' . $activity['document'];
                if (!file_exists($document_path)) {
                    $activity['document'] = null;
                }
            }
        }

        echo json_encode(['status' => 'success', 'data' => $result]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No activities found!']);
    }
}
public function mark_activity_removed() {
    $activity_id = $this->input->post('activity_id');

    if (empty($activity_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid activity ID']);
        return;
    }

    $updated = $this->SMS->update_activity_as_removed_details($activity_id);

    if ($updated) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update activity']);
    }
}



public function get_faculty_list() {
    $searchTerm = $this->input->post('searchTerm');
    $result = $this->SMS->search_faculty($searchTerm);

    echo json_encode($result);
}
public function get_departments()
{
    $departments = $this->SMS->get_distinct_departments();

    echo json_encode($departments);
}

public function registerno_cat_report(){
	$this->load->view('staff/registerno_cat_report');
}
public function get_attendance_report()
{
    $cycle = $this->input->post('cycle');
    $reg_no = $this->input->post('reg_no');
    $category = $this->input->post('category');

   
    if (!$cycle || !$reg_no || !$category) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        return;
    }

   
    $data = $this->SMS->fetch_attendance_report($cycle, $reg_no, $category);

    echo json_encode(['status' => 'success', 'data' => $data]);
}

public function consultancy_form(){
	$this->load->view('staff/consultancy_form');
}
public function get_staff_details_session() {
    $staff_id = $this->session->userdata('username');

    $staff_details = $this->SMS->get_staff_details_session($staff_id);

    if ($staff_details) {
       echo json_encode([
    'status' => true,
    'designation' => $staff_details->desg,
'department' => $staff_details->dept,
'emailid' => $staff_details->email

]);

    } else {
        echo json_encode(['status' => false, 'message' => 'No data found']);
    }
}
public function save_extension()
{
    $claim_id       = $this->input->post('claim_id', true);
    $extension_from = $this->input->post('extension_from', true);
    $extension_to   = $this->input->post('extension_to', true);
    $amount         = $this->input->post('amount', true);

    $result = $this->SMS->save_extension($claim_id, $extension_from, $extension_to, $amount);

    echo json_encode($result);
}


/*public function submit_consultancy_project()
{
    try {
        $staff_id = $this->session->userdata('username');

        if (empty($staff_id)) {
            throw new Exception("Session expired. Please login again.");
        }

        $name = $this->input->post('name', true);
        $designation = $this->input->post('designation', true);
        $department = $this->input->post('department', true);
        $project_title = $this->input->post('project_title', true);
        $company = $this->input->post('company', true);
        $duration_from = $this->input->post('duration_from', true);
        $duration_to = $this->input->post('duration_to', true);
        $total_amount = $this->input->post('Total_sactioned_amount', true);
        $payment_terms_array = $this->input->post('payment_terms', true);
        $payement_terms = $payment_terms_array ? implode(', ', $payment_terms_array) : null;
        $used_ssn_faculty = $this->input->post('ssn_used', true) ?? null;
        $incentive_category = $this->input->post('incentive_category', true);
        $amount_claimed = $this->input->post('amount_claimed', true);
        $period_of_claim = $this->input->post('period_of_claim', true);
        $confirmation_received = $this->input->post('confirmation_received', true);
        $revenue_amount = $this->input->post('revenue_amount', true);

       
        $amount_received = $this->input->post('amount_received', true);
        $previous_claim = $this->input->post('previous_claim', true);
        $date_of_previous_claim = $this->input->post('date_of_previous_claim', true);
        $date = date('Y-m-d');

        $consultancy_type   = $this->input->post('consultancy_type', true);
$pi_id              = $this->input->post('pi_id', true);

$testing_facility   = $this->input->post('testing_facility', true);
$testing_location   = $this->input->post('testing_location', true);
$testing_incentive  = $this->input->post('testing_incentive', true);

$project_facility   = $this->input->post('project_facility', true);
$project_location   = $this->input->post('project_location', true);
$project_incentive  = $this->input->post('project_incentive', true);

$training_facility  = $this->input->post('training_facility', true);
$training_location  = $this->input->post('training_location', true);
$training_incentive = $this->input->post('training_incentive', true);

		
		$faculty_data = $this->input->post('faculty');

        
       $claim_id = $this->SMS->generate_claim_id($staff_id, $duration_from, $consultancy_type);



        
        $copy_invoice = $this->_upload_file_custom('copy_invoice', 'uploads/consultancy_claim/copy_invoice/', $claim_id);
        $payment_proof = $this->_upload_file_custom('payement_proof_invoice', 'uploads/consultancy_claim/payment_proof/', $claim_id);

      
        if (!empty($faculty_data) && is_array($faculty_data)) {
    foreach ($faculty_data as $faculty) {
    $this->SMS->save_consultancy_staff([
        'claim_id'          => $claim_id,

        // Who entered form (session user)
        'staffid'           => $staff_id,   

        // Internal faculty staff id
        'faculty_type'      => $faculty['type'] ?? null,
        'internal_staff_id' => $faculty['type'] === 'Internal' 
                                ? ($faculty['staff_id'] ?? null) 
                                : null,

        // External faculty details
        'name'              => $faculty['type'] === 'External' 
                                ? ($faculty['name'] ?? null) 
                                : null,
        'designation'       => $faculty['designation'] ?? null,
        'department'        => $faculty['department'] ?? null,
        'college_name'      => $faculty['college_name'] ?? null,
        'email'             => $faculty['email'] ?? null,

        // Training consultancy special case
        'hours'             => ($consultancy_type === 'Training') 
                                ? ($faculty['hours'] ?? null) 
                                : null,

        'date'              => $date
    ]);
}


}

        $this->SMS->save_consultancy_details([
    'staffid'               => $staff_id,
    'claim_id'              => $claim_id,
    'project_title'         => $project_title,
    'company'               => $company,
    'duration_from'         => $duration_from,
    'duration_to'           => $duration_to,
    'Total_sactioned_amount'=> $total_amount,
   ' revenue_amount'      => $revenue_amount,
    'payement_terms'        => $payement_terms,
    'used_ssn_faculty'      => $used_ssn_faculty,
    'incentive_category'    => $incentive_category,
    'period_of_claim'       => $period_of_claim,
    'confirmation_received' => $confirmation_received,
    'amount_received'       => $amount_received,
    'previous_claim'        => $previous_claim,
    'date_of_previous_claim'=> $date_of_previous_claim,
    'copy_invoice'          => $copy_invoice,
    'payement_proof_invoice'=> $payment_proof,
    'consultancy_type'      => $consultancy_type,
    'pi_id'                 => $pi_id,
    'testing_facility'      => $testing_facility,
    'testing_location'      => $testing_location,
    'testing_incentive'     => $testing_incentive,
    'project_facility'      => $project_facility,
    'project_location'      => $project_location,
    'project_incentive'     => $project_incentive,
    'training_facility'     => $training_facility,
    'training_location'     => $training_location,
    'training_incentive'    => $training_incentive,
    'date'                  => $date
]);


       echo json_encode([
    'result' => true,
    'msg' => 'Consultancy project submitted successfully.',
    'submission_id' => $claim_id 
]);

    } catch (Exception $e) {
        echo json_encode(['result' => false, 'msg' => 'Error: ' . $e->getMessage()]);
    }
}*/
public function submit_consultancy_project()
{
    try {
        $staff_id = $this->session->userdata('username');

        if (empty($staff_id)) {
            throw new Exception("Session expired. Please login again.");
        }

        $name = $this->input->post('name', true);
        $designation = $this->input->post('designation', true);
        $department = $this->input->post('department', true);
        $project_title = $this->input->post('project_title', true);
        $company = $this->input->post('company', true);
        $duration_from = $this->input->post('duration_from', true);
        $duration_to = $this->input->post('duration_to', true);
        $total_amount = $this->input->post('Total_sactioned_amount', true);
        $payment_terms_array = $this->input->post('payment_terms', true);
        $payement_terms = $payment_terms_array ? implode(', ', $payment_terms_array) : null;
        $used_ssn_faculty = $this->input->post('ssn_used', true) ?? null;
        $incentive_category = $this->input->post('incentive_category', true);
        $amount_claimed = $this->input->post('amount_claimed', true);
        $period_of_claim = $this->input->post('period_of_claim', true);
        $confirmation_received = $this->input->post('confirmation_received', true);
        $revenue_amount = $this->input->post('revenue_amount', true);

       
        $amount_received = $this->input->post('amount_received', true);
        $previous_claim = $this->input->post('previous_claim', true);
        $date_of_previous_claim = $this->input->post('date_of_previous_claim', true);
        $date = date('Y-m-d');

        $consultancy_type   = $this->input->post('consultancy_type', true);
$pi_id              = $this->input->post('pi_id', true);

$testing_facility   = $this->input->post('testing_facility', true);
$testing_location   = $this->input->post('testing_location', true);
$testing_incentive  = $this->input->post('testing_incentive', true);

$project_facility   = $this->input->post('project_facility', true);
$project_location   = $this->input->post('project_location', true);
$project_incentive  = $this->input->post('project_incentive', true);

$training_facility  = $this->input->post('training_facility', true);
$training_location  = $this->input->post('training_location', true);
$training_incentive = $this->input->post('training_incentive', true);

		
		$faculty_data = $this->input->post('faculty');

        
       $claim_id = $this->SMS->generate_claim_id($staff_id, $duration_from, $consultancy_type);



        
        $copy_invoice = $this->_upload_file_custom('copy_invoice', 'uploads/consultancy_claim/copy_invoice/', $claim_id);
        $payment_proof = $this->_upload_file_custom('payement_proof_invoice', 'uploads/consultancy_claim/payment_proof/', $claim_id);

      
        if (!empty($faculty_data) && is_array($faculty_data)) {
    foreach ($faculty_data as $faculty) {
    $this->SMS->save_consultancy_staff([
        'claim_id'          => $claim_id,

        // Who entered form (session user)
        'staffid'           => $staff_id,   

        // Internal faculty staff id
        'faculty_type'      => $faculty['type'] ?? null,
        'internal_staff_id' => $faculty['type'] === 'Internal' 
                                ? ($faculty['staff_id'] ?? null) 
                                : null,

        // External faculty details
        'name'              => $faculty['type'] === 'External' 
                                ? ($faculty['name'] ?? null) 
                                : null,
        'designation'       => $faculty['designation'] ?? null,
        'department'        => $faculty['department'] ?? null,
        'college_name'      => $faculty['college_name'] ?? null,
        'email'             => $faculty['email'] ?? null,

        // Training consultancy special case
        'hours'             => ($consultancy_type === 'Training') 
                                ? ($faculty['hours'] ?? null) 
                                : null,

        'date'              => $date
    ]);
}


}

        $this->SMS->save_consultancy_details([
    'staffid'               => $staff_id,
    'claim_id'              => $claim_id,
    'project_title'         => $project_title,
    'company'               => $company,
    'duration_from'         => $duration_from,
    'duration_to'           => $duration_to,
    'Total_sactioned_amount'=> $total_amount,
   ' revenue_amount'      => $revenue_amount,
    'payement_terms'        => $payement_terms,
    'used_ssn_faculty'      => $used_ssn_faculty,
    'incentive_category'    => $incentive_category,
    'period_of_claim'       => $period_of_claim,
    'confirmation_received' => $confirmation_received,
    'amount_received'       => $amount_received,
    'previous_claim'        => $previous_claim,
    'date_of_previous_claim'=> $date_of_previous_claim,
    'copy_invoice'          => $copy_invoice,
    'payement_proof_invoice'=> $payment_proof,
    'consultancy_type'      => $consultancy_type,
    'pi_id'                 => $pi_id,
    'testing_facility'      => $testing_facility,
    'testing_location'      => $testing_location,
    'testing_incentive'     => $testing_incentive,
    'project_facility'      => $project_facility,
    'project_location'      => $project_location,
    'project_incentive'     => $project_incentive,
    'training_facility'     => $training_facility,
    'training_location'     => $training_location,
    'training_incentive'    => $training_incentive,
    'date'                  => $date
]);


// Prepare activity details text
$details_text = 
    "{$name},  handled a consultancy project titled ".
    "\"{$project_title}\" for {$company}. ".
    "The project duration was from {$duration_from} to {$duration_to}. ".
    "The total sanctioned amount was Rs. {$total_amount}, ".
    "out of which Rs. {$amount_received} has been received. ".
    "The revenue generated by the college is Rs. {$revenue_amount}.";



$details_text = nl2br($details_text);

$dept_code = $this->SMS->get_department_code($staff_id);

$current_year   = date("Y");
$next_year      = date("Y", strtotime("+1 year"));
$academic_year  = $current_year . "-" . substr($next_year, -2);

$activity_short = "CON";

$increment = $this->SMS->get_latest_increments($dept_code, $academic_year, $activity_short) + 1;

$unique_id = "{$dept_code}/{$academic_year}/{$activity_short}/{$increment}";


$activity_data = [
    'staffid'       => $staff_id,
    'unique_id'     => $unique_id,
    'activity_name' => "Consultancy Details",
    'details'       => $details_text,
    'date'          => date('Y-m-d'),
    'claim_id'      => $claim_id  
];

$this->db->insert('activity', $activity_data);



       echo json_encode([
    'result' => true,
    'msg' => 'Consultancy project submitted successfully.',
    'submission_id' => $claim_id 
]);

    } catch (Exception $e) {
        echo json_encode(['result' => false, 'msg' => 'Error: ' . $e->getMessage()]);
    }
}
public function get_consultancy_by_id() {
    $claim_id = $this->input->post('claim_id');
    $query = $this->db->get_where('consultancy_form_details', ['claim_id' => $claim_id]);
    $row = $query->row_array();

    if ($row) {
        // Add incentive field depending on consultancy type
        switch (strtolower($row['consultancy_type'])) {
            case 'testing':
                $row['incentive'] = $row['testing_incentive'];
                break;
            case 'project':
                $row['incentive'] = $row['project_incentive'];
                break;
            case 'training':
                $row['incentive'] = $row['training_incentive'];
                break;
            default:
                $row['incentive'] = '';
        }
    }

    echo json_encode($row);
}

public function update_consultancy_project() {
    $claim_id = $this->input->post('claim_id');

    $data = [
        'project_title' => $this->input->post('project_title'),
        'duration_from' => $this->input->post('duration_from'),
        'duration_to' => $this->input->post('duration_to'),
        'Total_sactioned_amount' => $this->input->post('Total_sactioned_amount'),
        'revenue_amount' => $this->input->post('revenue_amount'),
    ];

    $this->db->where('claim_id', $claim_id);
    $result = $this->db->update('consultancy_form_details', $data);

    if ($result) {
        echo json_encode(['result' => true, 'msg' => 'Updated successfully']);
    } else {
        echo json_encode(['result' => false, 'msg' => 'Update failed']);
    }
}


public function _upload_file_custom($field_name, $upload_path, $identifier)
{
    if (!isset($_FILES[$field_name]['name']) || empty($_FILES[$field_name]['name'])) {
        return null;
    }

    $temp = explode(".", $_FILES[$field_name]['name']);
    $extension = strtolower(end($temp));
    if ($extension !== 'pdf') {
        throw new Exception("Only PDF files allowed for {$field_name}.");
    }

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $new_name = $identifier . '_' . $field_name . '.pdf';

    $config = [
        'file_name' => $new_name,
        'upload_path' => $upload_path,
        'allowed_types' => 'pdf',
        'overwrite' => true,
        'max_size' => 2048 
    ];

    $this->upload->initialize($config);

    if (!$this->upload->do_upload($field_name)) {
        throw new Exception(strip_tags($this->upload->display_errors()));
    }

    return $new_name;
}
public function get_staff() {
        $staffList = $this->SMS->get_all_stafflist();
        echo json_encode($staffList);
    }

public function fetch_consultancy_by_month() {
    $month_year = $this->input->post('month_year'); 
    $staffid = $this->session->userdata('username');

   
    echo $this->SMS->get_by_month($staffid, $month_year);
}


public function get_claim_details() {
    $claim_id = $this->input->post('claim_id');
   
    $data = $this->SMS->get_claim_details($claim_id);
    echo json_encode($data);
}
public function update_previous_claim()
{
    $claim_id = $this->input->post('claim_id', true);
    $previous_claim = $this->input->post('previous_claim', true);
    $previous_claim_date = $this->input->post('previous_claim_date', true);

    try {
        $proof_file = null;

        if (!empty($_FILES['previous_claim_proof']['name'])) {
            // Pass claim_id to the upload function
            $proof_file = $this->_upload_file('previous_claim_proof', 'uploads/consultancy_claim/previous_claim_proofs', $claim_id);
            if (!$proof_file) {
                throw new Exception('File upload failed. Please upload a valid PDF.');
            }
        }

        $this->SMS->save_previous_claim_data($claim_id, $previous_claim, $previous_claim_date, $proof_file);

        echo json_encode([
            'success' => true,
            'msg' => 'Previous claim updated successfully.',
            'claim_id' => $claim_id 
        ]);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'msg' => $e->getMessage()]);
    }
}



public function _upload_file($field_name, $upload_path, $claim_id = null)
{
    if (!isset($_FILES[$field_name]) || empty($_FILES[$field_name]['name'])) {
        return false;
    }

    $extension = strtolower(pathinfo($_FILES[$field_name]['name'], PATHINFO_EXTENSION));
    if ($extension !== 'pdf') {
        return false;
    }

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

 
    $clean_claim_id = preg_replace('/[^a-zA-Z0-9_]/', '_', $claim_id); 
    $new_name = ($clean_claim_id ?: uniqid()) . '_' . $field_name . '.pdf';

    $config = [
        'upload_path'   => $upload_path,
        'file_name'     => $new_name,
        'allowed_types' => 'pdf',
        'overwrite'     => true,
        'max_size'      => 2048
    ];

    $this->load->library('upload');
    $this->upload->initialize($config);

    if (!$this->upload->do_upload($field_name)) {
        return false;
    }

    return $new_name;
}

public function fetch_previous_claims()
{
    $claim_id = $this->input->post('claim_id');
    if (!$claim_id) {
        echo json_encode(['success' => false, 'msg' => 'Claim ID missing.']);
        return;
    }

    $this->db->where('claim_id', $claim_id);
    $this->db->order_by('date_of_previous_claim', 'DESC');
    $claims = $this->db->get('previous_consultancy_claim')->result_array();

    
    $project_title = !empty($claims) ? $claims[0]['project_title'] : 'N/A';

    echo json_encode([
        'success' => true,
        'claims' => $claims,
        'project_title' => $project_title
    ]);
}
/*public function generate_consultancy_pdf($id) {
    require_once(APPPATH . 'plugins/fpdf.php');
   

    $data = $this->SMS->get_consultancy_data_by_id($id);
    if (!$data) {
        die("Invalid ID or no data found.");
    }

    $pdf = new Fpdf();
    $pdf->AddPage();
    $pdf->Rect(5, 5, 200, 287);

    $pdf->Image(FCPATH . 'assets/images/ssn_logo3.png', 10, 10, 25); 
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 8, "SSN COLLEGE OF ENGINEERING, KALAVAKKAM-603110", 0, 1, 'C');
    $pdf->SetFont('Arial', 'I', 12);
    $pdf->Cell(0, 6, "(An Autonomous Institution, Affiliated to Anna University, Chennai)", 0, 1, 'C');
    $pdf->Ln(5);

    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(190, 7, 'Consultancy Project - Incentive Request', 0, 1, 'C');
    $pdf->Ln(7);

    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(50, 10, 'Employee Name', 1);
    $pdf->Cell(130, 10, $data['pname'], 1, 1);

    $pdf->Cell(50, 10, 'Employee ID', 1);
    $pdf->Cell(130, 10, $data['username'], 1, 1);

    $pdf->Cell(50, 10, 'Designation', 1);
    $pdf->Cell(130, 10, $data['designation'], 1, 1);

    $pdf->Cell(50, 10, 'Department', 1);
    $pdf->Cell(130, 10, $data['department'], 1, 1);

    $pdf->Cell(50, 10, 'Email ID', 1);
    $pdf->Cell(130, 10, $data['email'], 1, 1);

    $pdf->Ln(8);

    $pdf->SetFont('Arial', 'B', 12);
    $title = 'Consultancy Project Details';
    $pdf->Cell(0, 7, $title, 0, 1);
    $titleWidth = $pdf->GetStringWidth($title);
    $xStart = 10;
    $y = $pdf->GetY();
    $pdf->Line($xStart, $y, $xStart + $titleWidth, $y);
    $pdf->Ln(5);

    $pdf->SetFont('Arial', '', 11);
    $bulletIndent = 10;

    $pdf->SetX($bulletIndent);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "\x95 Project Title: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 6, $data['project_title']);
    $pdf->Ln(3);

    $pdf->SetX($bulletIndent);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "\x95 Company/Organisation: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, $data['company']);
    $pdf->Ln(8);

    $pdf->SetX($bulletIndent);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "\x95 Project Duration: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, 'From ' . $data['duration_from'] . ' to ' . $data['duration_to']);
    $pdf->Ln(8);

    $pdf->SetX($bulletIndent);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "\x95 Total Sanctioned Amount Excluding GST: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, 'Rs. ' . $data['Total_sactioned_amount']);
    $pdf->Ln(8);

    $payment_terms = json_decode($data['payement_terms'], true);
    if (!is_array($payment_terms)) {
        $payment_terms = explode(',', $data['payement_terms']);
    }

    $pdf->SetX($bulletIndent);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "\x95 Payment Terms: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 6, implode(', ', array_map('trim', $payment_terms)));
    $pdf->Ln(6);

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 7, '1. Is SSN Facility/Resource used for the project?', 0, 1);
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 6, $data['used_ssn_faculty'] ?? 'N/A');
    $pdf->Ln(4);

    if (strtolower(trim($data['used_ssn_faculty'] ?? '')) === 'yes'||'no') {
        $pdf->SetX($bulletIndent + 5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "\x95 Incentive Category: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['incentive_category'] ?? 'N/A');
        $pdf->Ln(6);

        $pdf->SetX($bulletIndent + 5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "\x95 Amount Claimed: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['amount_claimed'] ?? 'N/A');
        $pdf->Ln(6);

        $pdf->SetX($bulletIndent + 5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "\x95 Period of Claim: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['period_of_claim'] ?? 'N/A');
        $pdf->Ln(6);
    }

    $pdf->Ln(4);

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 7, '2. Is confirmation received from the accounts department for the amount?', 0, 1);
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 6, $data['confirmation_received'] ?? 'N/A');
    $pdf->Ln(4);

    $copyInvoice = basename($data['copy_invoice'] ?? '');
    $paymentProof = basename($data['payement_proof_invoice'] ?? '');

    if (strtolower($data['confirmation_received']) === 'yes') {
        $pdf->SetX($bulletIndent);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "\x95 Amount Received: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['amount_received'] ?? 'N/A');
        $pdf->Ln(6);
        $pdf->SetX($bulletIndent);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "\x95 Copy of Invoice Submitted: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $copyInvoice ? 'Yes' : 'No');
        $pdf->Ln(6);

        $pdf->SetX($bulletIndent);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "\x95 Payment Proof Provided: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $paymentProof ? 'Yes' : 'No');
        $pdf->Ln(6);
    }

    // Signature Block
    $pdf->SetY(-50);
    $pdf->Ln(10);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(63, 8, '_________________________', 0, 0, 'C');
    $pdf->Cell(63, 8, '_________________________', 0, 0, 'C');
    $pdf->Cell(63, 8, '_________________________', 0, 1, 'C');
    $pdf->Cell(63, 6, 'Signature of the Faculty', 0, 0, 'C');
    $pdf->Cell(63, 6, 'Signature of the HoD', 0, 0, 'C');
    $pdf->Cell(63, 6, 'Principal', 0, 1, 'C');

    // Second Page with Links
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Documents', 0, 1, 'C');
    $pdf->Ln(5);

    $pdf->SetFont('Arial', '', 11);
    $pdf->SetTextColor(0, 0, 255); 

    $baseUrl = base_url();
    if ($copyInvoice) {
        $pdf->Write(6, 'Click to download Copy of Invoice', $baseUrl . 'uploads/consultancy_claim/copy_invoice/' . $copyInvoice);
        $pdf->Ln(10);
    }

    if ($paymentProof) {
        $pdf->Write(6, 'Click to download Payment Proof', $baseUrl . 'uploads/consultancy_claim/payment_proof/' . $paymentProof);
        $pdf->Ln(10);
    }

    $pdf->SetTextColor(0, 0, 0); // Reset color

    ob_end_clean();
    $pdf->Output('I', 'Consultancy_' . $id . '.pdf');
    exit;
}*/


public function generate_previous_claim_pdf($id) {
    require_once(APPPATH . 'plugins/fpdf.php');
   

    $data = $this->SMS->get_consultancy_data_by_id($id);
    $previous_claims = $this->SMS->get_previous_claims($id);
    $staffs = $this->SMS->get_claim_staffs($id);

    if (!$data) die("Invalid ID or no data found.");

    function clean_filename($name) {
        return preg_replace('/[\x00-\x1F\x7F]/u', '', trim($name));
    }

    $copyInvoice = clean_filename($data['copy_invoice'] ?? '');
    $paymentProof = clean_filename($data['payement_proof_invoice'] ?? '');

 
$pdf = new FPDF();

    $pdf->AddPage();
    $pdf->Rect(5, 5, 200, 287);

    // Header
    $pdf->Image(FCPATH . 'assets/images/ssn_logo3.png', 10, 10, 25);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 8, "SSN COLLEGE OF ENGINEERING, KALAVAKKAM-603110", 0, 1, 'C');
    $pdf->SetFont('Arial', 'I', 12);
    $pdf->Cell(0, 6, "(An Autonomous Institution, Affiliated to Anna University, Chennai)", 0, 1, 'C');
    $pdf->Ln(5);
    // Heading with consultancy type (Consultancy – Type)
    $consultancyType = ucfirst(strtolower($data['consultancy_type'] ?? ''));
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(190, 7, 'Consultancy  ' . $consultancyType . ' - Incentive Request Form', 0, 1, 'C');
    $pdf->Ln(7);

    // Basic Info
    $pdf->SetFont('Arial', '', 11);
    $fields = [
        'Employee Name' => $data['pname'],
        'Employee ID' => $data['username'],
        'Designation' => $data['designation'],
        'Department' => $data['department'],
        'Email ID' => $data['email'],
    ];
    foreach ($fields as $label => $value) {
        $pdf->Cell(50, 10, $label, 1);
        $pdf->Cell(130, 10, $value, 1, 1);
    }
    $pdf->Ln(5);

    // Project Info
    // Section Heading: Consultancy – {Type} Details
$consultancyType = ucfirst(strtolower($data['consultancy_type'] ?? ''));
$sectionTitle = 'Consultancy - ' . $consultancyType . ' Details';

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 7, $sectionTitle, 0, 1);
$pdf->Line(10, $pdf->GetY(), 10 + $pdf->GetStringWidth($sectionTitle), $pdf->GetY());
$pdf->Ln(5);

$bullet = chr(149);
$pdf->SetFont('Arial', '', 11);

// Consultancy Type Title
$pdf->SetX(10); 
$pdf->SetFont('Arial', 'B', 11); 
$pdf->Write(6, "$bullet " . $consultancyType . " Title: ");
$pdf->SetFont('Arial', '', 11); 
$pdf->MultiCell(0, 6, $data['project_title']);
$pdf->Ln(3);

// Company
$pdf->SetX(10); 
$pdf->SetFont('Arial', 'B', 11); 
$pdf->Write(6, "$bullet " . $consultancyType . " Duration: ");
$pdf->SetFont('Arial', '', 11); 
$pdf->Write(6, 'From ' . $data['duration_from'] . ' to ' . $data['duration_to']); 
$pdf->Ln(8);
// Amount
$pdf->SetX(10); 
$pdf->SetFont('Arial', 'B', 11); 
$pdf->Write(6, "$bullet Total Sanctioned Amount Excluding TAX (GST,TDS,etc.,): ");
$pdf->SetFont('Arial', '', 11); 
$pdf->Write(6, 'Rs. ' . $data['Total_sactioned_amount']); 
//$pdf->SetX(10); 
//$pdf->SetFont('Arial', 'B', 11); 
//$pdf->Write(6, "$bullet Revenue generated by College: ");
//$pdf->SetFont('Arial', '', 11); 
//$pdf->Write(6, 'Rs. ' . $data['revenue_amount']); 
$pdf->Ln(8);
$pdf->SetX(10); 
$pdf->SetFont('Arial', 'B', 11); 
$pdf->Write(6, "$bullet Revenue generated to the College: ");
$pdf->SetFont('Arial', '', 11); 
$pdf->Write(6, 'Rs. ' . $data['revenue_amount']); 
$pdf->Ln(8);

$payment_terms = json_decode($data['payement_terms'], true);
if (!is_array($payment_terms)) $payment_terms = explode(',', $data['payement_terms']);
 $pdf->SetX(10); $pdf->SetFont('Arial', 'B', 11); $pdf->Write(6, "$bullet Payment Terms: ");
$pdf->SetFont('Arial', '', 11); $pdf->MultiCell(0, 6, implode(', ', array_map('trim', $payment_terms))); $pdf->Ln(6);
$consultancyType = strtolower(trim($data['consultancy_type'] ?? ''));


// Helper function to get ordinal suffix
function ordinalSuffix($numerator) {
    $n = intval($numerator);
    if ($n % 100 >= 11 && $n % 100 <= 13) {
        return 'th';
    }
    switch ($n % 10) {
        case 1: return 'th';
        case 2: return 'rd';
        case 3: return 'rd';
        default: return 'th';
    }
}

$consultancyType = strtolower(trim($data['consultancy_type'] ?? ''));

if ($consultancyType === 'testing') {
    // Question
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "Is the consultancy testing using SSN facility created by PI with external fund? ");

    if (!empty($data['pi_id'])) {
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, "Yes");
        $pdf->Ln(6);

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "- Name of PI: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['pi_id']);
        $pdf->Ln(6);

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "- Name of Facility: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['testing_facility'] ?? 'N/A');
        $pdf->Ln(6);
    } else {
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, "No");
        $pdf->Ln(5);
    }

    // --- Eligible Incentive ---
    $incentiveStr = $data['testing_incentive'] ?? 'N/A';
    $totalAmount = $data['revenue_amount'] ?? 0;

    $calcValue = 0;
    $suffix = '';
    if (!empty($totalAmount) && !empty($incentiveStr) && strpos($incentiveStr, '/') !== false) {
        list($num, $den) = explode('/', $incentiveStr);
        $calcValue = $totalAmount * ($num / $den);
        $suffix = ordinalSuffix($num);
    } elseif (!empty($totalAmount) && is_numeric($incentiveStr)) {
        $calcValue = $totalAmount * floatval($incentiveStr);
        $suffix = ordinalSuffix($incentiveStr);
    }

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "- Eligible Incentive: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, $incentiveStr . " " . $suffix . " of the received  amount (Rs. " . number_format($calcValue, 0) . ")");
    $pdf->Ln(6);

    // --- Staff-wise Distribution ---
    if (!empty($staffs)) {
        $staffCount = count($staffs);
        $share = ($staffCount > 0) ? $calcValue / $staffCount : 0;

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "Staff Shared by :");
        $pdf->Ln(6);

        foreach ($staffs as $st) {
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Write(6, "- " . ($st['internal_staff_id'] ?? 'N/A') . " - ");
            $pdf->SetFont('Arial', '', 11);
            $pdf->Write(6, "Rs. " . number_format($share, 0));
            $pdf->Ln(6);
        }
    }
}


elseif ($consultancyType === 'project') {
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "Is the college Facility Used? ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, !empty($data['project_facility']) ? 'Yes' : 'No');
    $pdf->Ln(6);

    if (!empty($data['project_facility'])) {
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "- Location: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['project_location'] ?? 'N/A');
        $pdf->Ln(6);
    }

    // --- Eligible Incentive ---
    $incentiveStr = $data['project_incentive'] ?? 'N/A';
    $totalAmount = $data['revenue_amount'] ?? 0;

    $calcValue = 0;
    $suffix = '';
    if (!empty($totalAmount) && !empty($incentiveStr) && strpos($incentiveStr, '/') !== false) {
        list($num, $den) = explode('/', $incentiveStr);
        $calcValue = $totalAmount * ($num / $den);
        $suffix = ordinalSuffix($num);
    } elseif (!empty($totalAmount) && is_numeric($incentiveStr)) {
        $calcValue = $totalAmount * floatval($incentiveStr);
        $suffix = ordinalSuffix($incentiveStr);
    }

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "- Eligible Incentive: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, $incentiveStr . " " . $suffix . " of the   received amount (Rs. " . number_format($calcValue, 0) . ")");
    $pdf->Ln(6);

    // --- Staff-wise Distribution ---
    if (!empty($staffs)) {
        $totalHours = array_sum(array_column($staffs, 'hours'));

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "Staff-wise Distribution:");
        $pdf->Ln(6);

        foreach ($staffs as $st) {
            $share = ($totalHours > 0) ? ($st['hours'] / $totalHours) * $calcValue : $calcValue / count($staffs);

            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Write(6, "- " . ($st['internal_staff_id'] ?? 'N/A') . " - ");
            $pdf->SetFont('Arial', '', 11);
            $pdf->Write(6, "Rs. " . number_format($share, 0));
            $pdf->Ln(6);
        }
    }

    $pdf->Ln(6);
}


elseif ($consultancyType === 'training') {
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "Is the SSN Facility/Infrastructure used? ");
    $isFacilityUsed = !empty($data['training_facility']);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, $isFacilityUsed ? 'Yes' : 'No');
    $pdf->Ln(6);

    if ($isFacilityUsed) {
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "- Location: ");
        $pdf->SetFont('Arial', '', 11);
        $pdf->Write(6, $data['training_location'] ?? 'N/A');
        $pdf->Ln(6);
    }

    // --- Eligible Incentive ---
    $incentiveStr = $data['training_incentive'] ?? 'N/A';
    $totalAmount = $data['revenue_amount'] ?? 0;

    $calcValue = 0;
    $suffix = '';
   if (!empty($totalAmount) && !empty($incentiveStr) && strpos($incentiveStr, '/') !== false) {
    list($num, $den) = explode('/', $incentiveStr);
    $num = floatval(trim($num));
    $den = floatval(trim($den));

    if ($den != 0) {
        $calcValue = $totalAmount * ($num / $den);
    } else {
        $calcValue = 0; // avoid division by zero
    }
    $suffix = ordinalSuffix($num);
} elseif (!empty($totalAmount) && is_numeric($incentiveStr)) {
    $calcValue = $totalAmount * floatval($incentiveStr);
    $suffix = ordinalSuffix($incentiveStr);
} else {
    $calcValue = 0;
    $suffix = '';
}

    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Write(6, "- Eligible Incentive: ");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Write(6, $incentiveStr . " " . $suffix . " of the received amount (Rs. " . number_format($calcValue, 0) . ")");
    $pdf->Ln(6);

    // --- Staff-wise Distribution ---
    if ($isFacilityUsed && !empty($staffs)) {
        $training_pool = $totalAmount * 0.5;

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Write(6, "Staff-wise Distribution:");
        $pdf->Ln(6);

        foreach ($staffs as $st) {
            $staff_hours = (float)($st['hours'] ?? 0);
            $rate = 0;

            if (stripos($incentiveStr, '/hr') !== false) {
                $rate = (float) filter_var($incentiveStr, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            }

            $share = $staff_hours * $rate;

            $total_allocation = 0;
            foreach ($staffs as $m) {
                $total_allocation += ((float)($m['hours'] ?? 0)) * $rate;
            }

            if ($total_allocation > $training_pool && $total_allocation > 0) {
                $share = ($share / $total_allocation) * $training_pool;
            }

            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Write(6, "- " . ($st['internal_staff_id'] ?? 'N/A') . " - ");
            $pdf->SetFont('Arial', '', 11);
            $pdf->Write(6, "Rs. " . number_format($share, 0));
            $pdf->Ln(6);
        }
    }

    $pdf->Ln(6);
}



    $pdf->SetFont('Arial', 'B', 11); $pdf->Cell(0, 7, '2. Is confirmation received from the accounts department for the amount?', 0, 1);
    $pdf->SetFont('Arial', '', 11); $pdf->MultiCell(0, 6, $data['confirmation_received'] ?? 'N/A'); $pdf->Ln(4);
    if (strtolower(trim($data['confirmation_received'] ?? '')) === 'yes') {
        $pdf->SetFont('Arial', 'B', 11); $pdf->Write(6, "$bullet Amount Received: ");
        $pdf->SetFont('Arial', '', 11); $pdf->Write(6, $data['amount_received'] ?? 'N/A'); $pdf->Ln(6);
        $pdf->SetFont('Arial', 'B', 11); $pdf->Write(6, "$bullet Copy of Invoice Submitted: ");
        $pdf->SetFont('Arial', '', 11); $pdf->Write(6, $copyInvoice ? 'Yes' : 'No'); $pdf->Ln(6);
        $pdf->SetFont('Arial', 'B', 11); $pdf->Write(6, "$bullet Payment Proof Provided: ");
        $pdf->SetFont('Arial', '', 11); $pdf->Write(6, $paymentProof ? 'Yes' : 'No'); $pdf->Ln(6);
    }

    // Previous Claims
    $pdf->Ln(5); $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 7, '3. Please mention the previous claim(s) details (if applicable):', 0, 1);
    $pdf->SetFont('Arial', '', 11);
    if (!empty($previous_claims)) {
        foreach ($previous_claims as $claim) {
            $pdf->Write(6, "$bullet Rs: " . ($claim['previous_claim'] ?? 'N/A')); $pdf->Ln(6);
            $pdf->Write(6, "  a. Date of Previous Claim: " . (isset($claim['date_of_previous_claim']) ? date('d-m-Y', strtotime($claim['date_of_previous_claim'])) : 'N/A')); $pdf->Ln(6);
            $pdf->Write(6, "  c. Proof: " . (!empty($claim['previous_claim_proof']) ? 'Yes' : 'No')); $pdf->Ln(6);
        }
    } else {
        $pdf->Write(6, "No previous claims found."); $pdf->Ln(6);
    }

    // Signatures
    $pdf->SetY(-40);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(63, 8, '_________________________', 0, 0, 'C');
    $pdf->Cell(63, 8, '_________________________', 0, 0, 'C');
    $pdf->Cell(63, 8, '_________________________', 0, 1, 'C');
    $pdf->Cell(63, 6, 'Signature of the Faculty', 0, 0, 'C');
    $pdf->Cell(63, 6, 'Signature of the HoD', 0, 0, 'C');
    $pdf->Cell(63, 6, 'Principal', 0, 1, 'C');

    // ---------- CLICKABLE LINK PAGE ----------
$hasSupportingDocs = !empty($copyInvoice) || !empty($paymentProof) || !empty($previous_claims);

if ($hasSupportingDocs) {
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Documents', 0, 1, 'C');
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'U', 12);
    $pdf->SetTextColor(0, 0, 255);

    if (!empty($copyInvoice)) {
        $link = base_url('uploads/consultancy_claim/copy_invoice/' . $copyInvoice);
        $pdf->Write(10, 'Click here to download the Copy of Invoice', $link);
        $pdf->Ln(10);
    }

    if (!empty($paymentProof)) {
        $link = base_url('uploads/consultancy_claim/payment_proof/' . $paymentProof);
        $pdf->Write(10, 'Click here to download the Payment Proof', $link);
        $pdf->Ln(10);
    }

    // Add previous claim proofs
    foreach ($previous_claims as $index => $claim) {
        if (!empty($claim['previous_claim_proof'])) {
            $link = base_url('uploads/consultancy_claim/previous_claim_proofs/' . $claim['previous_claim_proof']);
            $pdf->Write(10, 'Click here to download Previous Claim Proof ' . ($index + 1), $link);
            $pdf->Ln(10);
        }
    }
}


    // Output
    ob_end_clean();
    $pdf->Output('I', 'Consultancy_Previous_Claims_' . $id . '.pdf');
}



public function funded_project() {
    $this->load->view('staff/funded_project');
}


   
	public function get_all_staff() {
   
    $staffList = $this->SMS->get_all_staff();

    echo json_encode($staffList); 
}
/*public function submit_project() {
    $project_id       = $this->input->post('project_id');
    $project_type     = $this->input->post('project_type'); 
    $project_name     = $this->input->post('project_name');
    $funding_agency   = $this->input->post('funding_agency');
    $funded_from      = $this->input->post('funded_from');
    $funded_to        = $this->input->post('funded_to');
    $amount_rs        = $this->input->post('amount_rs');
    $current_status   = $this->input->post('current_status');
    $faculty_data     = $this->input->post('faculty'); 
    $username         = $this->session->userdata('username');

    if (empty($project_id)) {
        // INSERT MODE
        $project_id = $this->SMS->generate_project_id($username, $project_type, $funded_from);
        $project_data = [
            'project_id'      => $project_id,
            'project_name'    => $project_name,
            'funding_agency'  => $funding_agency,
            'funded_from'     => $funded_from,
            'funded_to'       => $funded_to,
            'amount_rs'       => $amount_rs,
            'current_status'  => $current_status,
            'staffid'         => $username,
            'date'            => date('Y-m-d H:i:s')
        ];
        $this->SMS->insert_project($project_data);
    } else {
        // UPDATE MODE
        $project_data = [
            'project_name'    => $project_name,
            'funding_agency'  => $funding_agency,
            'funded_from'     => $funded_from,
            'funded_to'       => $funded_to,
            'amount_rs'       => $amount_rs,
            'current_status'  => $current_status,
            'date'            => date('Y-m-d H:i:s')
        ];
        $this->db->where('project_id', $project_id)->update('funded_projects', $project_data);

        // Clear old faculty entries
        $this->db->where('project_id', $project_id)->delete('funded_project_faculty');
    }

    // Insert updated/new faculty entries
    if (!empty($faculty_data) && is_array($faculty_data)) {
        foreach ($faculty_data as $fac) {
            $type = $fac['type'] ?? 'Internal';
            $college = $fac['college'] ?? 'SSN';

            $fac_entry = [
                'project_id'     => $project_id,
                'faculty_type'   => $type,
                'role'           => $fac['role'] ?? '',
                'staff_id'       => $fac['staff_id'] ?? '',
                'college'        => $college,
                'college_name'   => ($college === 'Other') ? ($fac['college_name'] ?? '') : 'SSN'
            ];

            if ($type === 'Internal' && !empty($fac['staff_id'])) {
                $staff = $this->db->get_where('staff', ['staffid' => $fac['staff_id']])->row();
                if ($staff) {
                    $fac_entry['name']        = $staff->staffname;
                    $fac_entry['designation'] = $staff->designation;
                    $fac_entry['department']  = $staff->dept;
                    $fac_entry['email']       = $staff->email;
                }
            } else {
                $fac_entry['name']        = $fac['name'] ?? '';
                $fac_entry['designation'] = $fac['designation'] ?? '';
                $fac_entry['department']  = $fac['department'] ?? '';
                $fac_entry['email']       = $fac['email'] ?? '';
            }

            $this->SMS->insert_faculty($fac_entry);
        }
    }

    echo json_encode(['status' => 'success']);
}*/
public function submit_project() {
    $project_id       = $this->input->post('project_id');
    $project_type     = $this->input->post('project_type'); 
    $project_name     = $this->input->post('project_name');
    $funding_agency   = $this->input->post('funding_agency');
    $funded_from      = $this->input->post('funded_from');
    $funded_to        = $this->input->post('funded_to');
    $amount_rs        = $this->input->post('amount_rs');
    $current_status   = $this->input->post('current_status');
    $faculty_data     = $this->input->post('faculty'); 
    $username         = $this->session->userdata('username');

    if (empty($project_id)) {
        // INSERT MODE
        $project_id = $this->SMS->generate_project_id($username, $project_type, $funded_from);
        $project_data = [
            'project_id'      => $project_id,
            'project_name'    => $project_name,
            'funding_agency'  => $funding_agency,
            'funded_from'     => $funded_from,
            'funded_to'       => $funded_to,
            'amount_rs'       => $amount_rs,
            'current_status'  => $current_status,
            'staffid'         => $username,
            'date'            => date('Y-m-d H:i:s')
        ];
        $this->SMS->insert_project($project_data);
    } else {
        // UPDATE MODE
        $project_data = [
            'project_name'    => $project_name,
            'funding_agency'  => $funding_agency,
            'funded_from'     => $funded_from,
            'funded_to'       => $funded_to,
            'amount_rs'       => $amount_rs,
            'current_status'  => $current_status,
            'date'            => date('Y-m-d H:i:s')
        ];
        $this->db->where('project_id', $project_id)->update('funded_projects', $project_data);

        // Clear old faculty entries
        $this->db->where('project_id', $project_id)->delete('funded_project_faculty');
    }

    // Insert updated/new faculty entries
    if (!empty($faculty_data) && is_array($faculty_data)) {
        foreach ($faculty_data as $fac) {
            $type = $fac['type'] ?? 'Internal';
            $college = $fac['college'] ?? 'SSN';

            $fac_entry = [
                'project_id'     => $project_id,
                'faculty_type'   => $type,
                'role'           => $fac['role'] ?? '',
                'staff_id'       => $fac['staff_id'] ?? '',
                'college'        => $college,
                'college_name'   => ($college === 'Other') ? ($fac['college_name'] ?? '') : 'SSN'
            ];

            if ($type === 'Internal' && !empty($fac['staff_id'])) {
                $staff = $this->db->get_where('staff', ['staffid' => $fac['staff_id']])->row();
                if ($staff) {
                    $fac_entry['name']        = $staff->staffname;
                    $fac_entry['designation'] = $staff->designation;
                    $fac_entry['department']  = $staff->dept;
                    $fac_entry['email']       = $staff->email;
                }
            } else {
                $fac_entry['name']        = $fac['name'] ?? '';
                $fac_entry['designation'] = $fac['designation'] ?? '';
                $fac_entry['department']  = $fac['department'] ?? '';
                $fac_entry['email']       = $fac['email'] ?? '';
            }

            $this->SMS->insert_faculty($fac_entry);
        }
    }
	/* ======================================================
   ============= INSERT INTO ACTIVITY TABLE =============
   ====================================================== */

$dept_groups = [];

if (!empty($faculty_data) && is_array($faculty_data)) {
    foreach ($faculty_data as $f) {

        // Get correct faculty name
        if (($f['type'] ?? '') === 'Internal' && !empty($f['staff_id'])) {
            $staff = $this->db->get_where('staff', ['staffid' => $f['staff_id']])->row();
            $fname = $staff ? $staff->staffname : 'Unknown Faculty';
        } else {
            $fname = $f['name'] ?? 'Unknown Faculty';
        }

        // We no longer need department — put all in same group
        $dept_groups['ALL'][] = $fname;
    }
}


// 2. FOR EACH DEPARTMENT → ONE ACTIVITY ENTRY
foreach ($dept_groups as $dept_name => $faculty_list) {

    // Convert faculty list to readable sentence
    $faculty_sentence = implode(", ", $faculty_list);

   $details_text =
    "{$faculty_sentence} are involved in the funded project titled \"{$project_name}\" funded by {$funding_agency}. ".
    "The project duration is from {$funded_from} to {$funded_to}. ".
    "The sanctioned amount is Rs. {$amount_rs} and the current status is {$current_status}.";



    // 3. Generate activity unique ID
    $dept_code      = $this->SMS->get_department_code($username);
    $current_year   = date("Y");
    $next_year      = date("Y", strtotime("+1 year"));
    $academic_year  = $current_year . "-" . substr($next_year, -2);
    $activity_short = "IFF";     // Short code for funded projects

    $increment      = $this->SMS->get_latest_increments(
                        $dept_code, 
                        $academic_year, 
                        $activity_short
                      ) + 1;

    $unique_id = "{$dept_code}/{$academic_year}/{$activity_short}/{$increment}";

  
    $activity_data = [
        'staffid'       => $username,
        'unique_id'     => $unique_id,
        'activity_name' => "Internally Funded Projects - Faculty",
        'details'       => $details_text,
        'date'          => date('Y-m-d'),
        'project_id'    => $project_id
    ];

    $this->db->insert('activity', $activity_data);
}


    echo json_encode(['status' => 'success']);
}



    public function view_funded_projects()
{
    $monthYear = $this->input->post('month_year');
    $staffid = $this->session->userdata('username');

    if (empty($staffid)) {
        echo '<div class="alert alert-danger">Session expired. Please log in again.</div>';
        return;
    }

    $html = $this->SMS->fetch_staff_funded_projects($monthYear, $staffid);
    echo $html;
}
public function get_project_by_id() {
    $project_id = $this->input->post('project_id');

    $project = $this->db->get_where('funded_projects', ['project_id' => $project_id])->row_array();

    $faculty = $this->db->get_where('funded_project_faculty', ['project_id' => $project_id])->result_array();

    if ($project) {
        echo json_encode(['success' => true, 'project' => $project, 'faculty' => $faculty]);
    } else {
        echo json_encode(['success' => false]);
    }
}
public function save_extension_dates()
{
    $project_id = $this->input->post('project_id');
    $extension_from = $this->input->post('extension_from');
    $extension_to = $this->input->post('extension_to');

    if ($project_id && $extension_from && $extension_to) {
        $this->db->where('project_id', $project_id);
        $this->db->update('funded_projects', [
            'extension_from' => $extension_from,
            'extension_to' => $extension_to
        ]);
        echo 'success';
    } else {
        http_response_code(400);
        echo 'Invalid input';
    }
}




public function staff_appraisal_form(){
	$this->load->view('staff/staff_appraisal_form');
}
public function getappraisal_form() {
    $years = $this->SMS->get_cycle_years(); 
    $academic_years = [];

    foreach ($years as $row) {
        $start_year = date('Y', strtotime($row['cycle']));
        $end_year = $start_year + 1;
        $academic_years[] = $start_year . '-' . $end_year;
    }

    $unique_years = array_unique($academic_years);

    
    rsort($unique_years);

    echo json_encode($unique_years);
}
public function download_pdf()
{
    

    $year = $this->input->get('year');
    $username = $this->session->userdata('username');

    if (!$year || !$username) {
        show_error("Year and Username required");
        return;
    }


    $pdf = $this->SMS->generate_appraisal_pdf($year, $username);
    $pdf->Output("Appraisal_Form_{$username}_{$year}.pdf", 'I');
}




public function save_project_guidance()
{
    $json_data = $this->input->post('data');
    $staff_id = $this->session->userdata('username');

    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired. Please log in again.']);
        return;
    }

    if (empty($json_data)) {
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        return;
    }

    $data = json_decode($json_data, true);
    if (!is_array($data)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data format']);
        return;
    }

    foreach ($data as $entry) {
        $this->db->insert('a4_project_guidance', [
            'staff_id'      => $staff_id,
            'title'         => $entry['title'],
            'type'          => $entry['type'],
            'outcome'       => $entry['outcome'],
            'year'          => $entry['year'],
            'semester_type' => $entry['semester_type'], 
            'created_at'    => date('Y-m-d H:i:s')
        ]);
    }

    echo json_encode(['status' => 'success']);
}
public function delete_project_guidance()
{
    $id = $this->input->post('id');
    $staff_id = $this->session->userdata('username');

    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired']);
        return;
    }

    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'No ID provided']);
        return;
    }

    // Ensure the staff can only delete their own entries
    $this->db->where('id', $id);
    $this->db->where('staff_id', $staff_id);
    $deleted = $this->db->delete('a4_project_guidance');

    if ($deleted) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Could not delete entry']);
    }
}


public function save_a5_weak_students()
{
    $staff_id = $this->session->userdata('username');
    $json_data = $this->input->post('data');

    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired']);
        return;
    }

    if (empty($json_data)) {
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        return;
    }

    $subjects = json_decode($json_data, true);
    if (!is_array($subjects)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data format']);
        return;
    }

    foreach ($subjects as $subject) {
        // Extract category if present
        $subject_code_full = $subject['subject_code'];
        preg_match('/^(.*?)\s?\((.*?)\)$/', $subject_code_full, $matches);
        $subject_code = isset($matches[1]) ? trim($matches[1]) : $subject_code_full;
        $category = isset($matches[2]) ? trim($matches[2]) : (isset($subject['category']) ? $subject['category'] : 'Regular');

        // ✅ Now category is part of unique check
        $this->db->where([
            'staff_id' => $staff_id,
            'subject_code' => $subject_code,
            'year' => $subject['year'],
            'semester_type' => $subject['semester_type'],
            'category' => $category
        ]);
        $exists = $this->db->get('a5_weak_students')->row();

        $data = [
            'staff_id' => $staff_id,
            'subject_code' => $subject_code,
            'category' => $category,
            'year' => $subject['year'],
            'semester_type' => $subject['semester_type'],
            'num_students' => $subject['num_students'],
            'num_hours' => $subject['num_hours'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($exists) {
            $this->db->where('id', $exists->id);
            $this->db->update('a5_weak_students', $data);
        } else {
            $this->db->insert('a5_weak_students', $data);
        }
    }

    echo json_encode(['status' => 'success']);
}


public function get_subjects_by_cycle() {
    $cycle = $this->input->post('cycle');
    $staff_id = $this->session->userdata('username');
    $subjects = $this->SMS->getSubjectsByCycle($cycle, $staff_id);
    echo json_encode($subjects);
}
public function get_subject_codes() {
    $cycle = $this->input->post('cycle');
    $staff_id = $this->session->userdata('username');

    $result = $this->SMS->getSubjectsByCycle($cycle, $staff_id);
    echo json_encode($result);
}
public function save_student_feedback() {
    $year = $this->input->post('year');
    $semester_type = $this->input->post('semester_type');
    $raw_data = $this->input->post('data');
    $staff_id = $this->session->userdata('username');

    if (empty($raw_data)) {
        echo json_encode(['status' => false, 'message' => 'No data received.']);
        return;
    }

    $data = json_decode($raw_data, true);

    if (empty($data)) {
        echo json_encode(['status' => false, 'message' => 'Invalid or empty data.']);
        return;
    }

    $inserted = 0;
    $updated = 0;

    foreach ($data as $item) {
        $subject_code = $item['subject_code'];
        $markid = isset($item['markid']) ? $item['markid'] : null;
        $score = $item['score'];

        // Check if record already exists with same subject_code and markid
        $this->db->where([
            'staff_id' => $staff_id,
            'year' => $year,
            'semester_type' => $semester_type,
            'subject_code' => $subject_code
        ]);
        
        // Add markid to where clause if it exists
        if (!empty($markid)) {
            $this->db->where('markid', $markid);
        } else {
            $this->db->where('markid IS NULL');
        }
        
        $exists = $this->db->get('d_student_feedback')->row();

        if ($exists) {
            // Update existing record
            $this->db->where('id', $exists->id);
            $this->db->update('d_student_feedback', [
                'score' => $score,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $updated++;
        } else {
            // Insert new record
            $insert_data = [
                'staff_id' => $staff_id,
                'year' => $year,
                'semester_type' => $semester_type,
                'subject_code' => $subject_code,
                'score' => $score,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Add markid if it exists
            if (!empty($markid)) {
                $insert_data['markid'] = $markid;
            }
            
            $this->db->insert('d_student_feedback', $insert_data);
            $inserted++;
        }
    }

    echo json_encode([
        'status' => true, 
        'message' => "$inserted new records inserted, $updated records updated successfully."
    ]);
}


public function save_a7_competitions() {
    $data = json_decode($this->input->post('data'), true);
    $year = $this->input->post('year');
    $semester_type = $this->input->post('semester_type');
    $staff_id = $this->session->userdata('username');

    foreach($data as $entry){
        $this->db->insert('a7_competitions', [
            'year' => $year,
            'semester_type' => $semester_type,
            'level' => $entry['level'],
            'competition_name' => $entry['competition'],
            'status' => $entry['status'],
            'staff_id' => $staff_id
        ]);
    }

    echo json_encode(['status' => 1, 'message' => 'Data Saved']);
}
public function delete_a7_competition() {
    $id = $this->input->post('id');
    $staff_id = $this->session->userdata('username');

    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired']);
        return;
    }

    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'No ID provided']);
        return;
    }

    // Delete only if it belongs to the current staff
    $this->db->where('id', $id);
    $this->db->where('staff_id', $staff_id);
    $deleted = $this->db->delete('a7_competitions');

    if ($deleted) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Could not delete entry']);
    }
}



public function save_department_activity() {
    $staff_id = $this->session->userdata('username');
    $activity = $this->input->post('activity');
    $other_activity = $this->input->post('other_activity');
    $mode_string = $this->input->post('mode');

    if (empty($staff_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Staff ID is missing.']);
        return;
    }

    if (empty($activity)) {
        echo json_encode(['status' => 'error', 'message' => 'Activity is required.']);
        return;
    }

    $data = [
        'staff_id' => $staff_id,
        'activity' => $activity,
        'other_activity' => $other_activity,
        'mode' => $mode_string, 
        'created_at' => date('Y-m-d H:i:s')
    ];

    $this->db->insert('staff_dept_activities', $data);

    echo json_encode(['status' => 'success']);
}

public function save_c2_departmental_activities() {
    $jsonData = $this->input->post('data');
    $year = $this->input->post('year');

    // Check if data exists
    if (!$jsonData) {
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        return;
    }

    $data = json_decode($jsonData, true);

    if (!is_array($data)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
        return;
    }

    foreach ($data as $entry) {
        $this->db->insert('c2_departmental_activities', [
            'staff_id' => $this->session->userdata('username'),
            'activity' => $entry['activity'],
            'mode' => $entry['mode'],
            'created_at' => date('Y-m-d H:i:s'),
            'year' => $year
        ]);
    }

    echo json_encode(['status' => 'success']);
}
public function delete_c2_departmental_activity() {
    $id = $this->input->post('id');
    $staff_id = $this->session->userdata('username');

    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired']);
        return;
    }

    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'No ID provided']);
        return;
    }

    // Delete only if it belongs to the current staff
    $this->db->where('id', $id);
    $this->db->where('staff_id', $staff_id);
    $deleted = $this->db->delete('c2_departmental_activities');

    if ($deleted) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Could not delete activity']);
    }
}



public function save_c3_institutional_contribution(){
    $jsonData = $this->input->post('data');
	$year = $this->input->post('year');

    if(empty($jsonData)){
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        return;
    }

    $data = json_decode($jsonData, true);

    if(!is_array($data)){
        echo json_encode(['status' => 'error', 'message' => 'Invalid data format']);
        return;
    }

    foreach($data as $entry){
        $this->db->insert('c3_institutional_activities', [
            'staff_id' => $this->session->userdata('username'),
            'activity' => $entry['activity'],
            'role' => $entry['role'],
            'year' => $year
        ]);
    }

    echo json_encode(['status' => 'success']);
}
public function delete_c3_institutional_activity() {
    $id = $this->input->post('id');
    $staff_id = $this->session->userdata('username');

    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired']);
        return;
    }

    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'No ID provided']);
        return;
    }

    // Delete only if it belongs to the current staff
    $this->db->where('id', $id);
    $this->db->where('staff_id', $staff_id);
    $deleted = $this->db->delete('c3_institutional_activities');

    if ($deleted) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Could not delete activity']);
    }
}



  public function get_staff_details_session_data()
{
    $username = $this->session->userdata('username');

    $staff = $this->SMS->get_staff_details_by_username($username); 

    if ($staff) {
        echo json_encode([
            'status' => true,
            'staffid' => $staff->staffid,
            'staffname' => $staff->staffname,
            'designation' => $staff->desg,
            'department' => $staff->dept,
            'emailid' => $staff->email 

        ]);
    } else {
        echo json_encode(['status' => false]);
    }
}
 public function get_teaching_load_data()
{
    $year = $this->input->get('year');
    $semester_type = $this->input->get('semester_type');
    $username = $this->session->userdata('username');

    $html = $this->SMS->get_semester_teaching_load_html($year, $username, $semester_type);

    echo json_encode([
        'status' => !empty($html),
        'data' => $html
    ]);
}
public function get_a6_pass_percentage() {
    $year = $this->input->post('year');
    $semesterType = $this->input->post('semesterType');
    $staffid = $this->session->userdata('username'); 

    if (empty($year) || empty($semesterType) || empty($staffid)) {
        echo json_encode(['status' => false, 'message' => 'Year, Semester Type, and Staff ID are required']);
        return;
    }

    // Validate year format
    if (!preg_match('/^\d{4}-\d{4}$/', $year)) {
        echo json_encode(['status' => false, 'message' => 'Invalid year format']);
        return;
    }

    $subjects = $this->SMS->getSubjectsByYearSemester($year, $semesterType, $staffid);
    
    if (empty($subjects)) {
        echo json_encode(['status' => false, 'message' => 'No subjects found for this staff member']);
        return;
    }
    
    $result = [];

    foreach($subjects as $sub){
        // Skip if no subcode
        if (empty($sub['subcode'])) continue;
        
        $passData = $this->SMS->get_pass_percentage_data(
            $sub['subcode'],
            $staffid,
            $year,
            $semesterType,
            $sub['section'] ?? null,
            $sub['program'] ?? null
        );

        $result[] = [
            'subcode' => $sub['subcode'],
            'section' => $sub['section'] ?? '',
            'program' => $sub['program'] ?? '',
            'title' => $sub['title'] ?? 'No Title',
            'dept' => $sub['dept'] ?? '',
            'markid' => $sub['markid'] ?? null,
            'pass_percentage' => isset($passData['percentage']) ? $passData['percentage'] : 0
        ];
    }

    // Group by subject code AND markid
    $grouped_result = [];
    foreach ($result as $item) {
        $subcode = $item['subcode'];
        $markid = $item['markid'];
        
        // Create composite key
        $composite_key = $subcode;
        if (!empty($markid)) {
            $composite_key .= '_' . $markid;
        } else {
            $composite_key .= '_alw';
        }
        
        if (!isset($grouped_result[$composite_key])) {
            $grouped_result[$composite_key] = [
                'subcode' => $subcode,
                'markid' => $markid,
                'title' => $item['title'],
                'dept_sections' => [],
                'percentages' => []
            ];
        }
        
        // Create department-section string
        $dept_section = '';
        if (!empty($item['dept']) || !empty($item['section'])) {
            if (!empty($item['dept'])) {
                $dept_section .= $item['dept'];
            }
            if (!empty($item['section'])) {
                if (!empty($item['dept'])) {
                    $dept_section .= '-';
                }
                $dept_section .= $item['section'];
            }
        }
        
        if (!empty($dept_section)) {
            $grouped_result[$composite_key]['dept_sections'][] = $dept_section;
        }
        
        // Store percentage for this section
        if (!empty($dept_section)) {
            $grouped_result[$composite_key]['percentages'][$dept_section] = $item['pass_percentage'];
        }
    }
    
    // Calculate average percentage for each subject-markid combination
    $final_result = [];
    foreach ($grouped_result as $composite_key => $group) {
        $avg_percentage = 0;
        if (!empty($group['percentages'])) {
            $avg_percentage = round(array_sum($group['percentages']) / count($group['percentages']), 2);
        }
        
        $final_result[] = [
            'subcode' => $group['subcode'],
            'markid' => $group['markid'],
            'title' => $group['title'],
            'dept_sections' => array_unique($group['dept_sections']),
            'avg_percentage' => $avg_percentage,
            'percentages' => $group['percentages'],
            'composite_key' => $composite_key
        ];
    }
    
    // Sort by subject code and then by markid
    usort($final_result, function($a, $b) {
        // First compare by subject code
        $code_compare = strcmp($a['subcode'], $b['subcode']);
        if ($code_compare !== 0) {
            return $code_compare;
        }
        // If same subject code, sort by markid
        if ($a['markid'] && $b['markid']) {
            return strcmp($a['markid'], $b['markid']);
        }
        return 0;
    });

    echo json_encode(['status' => true, 'data' => $final_result]);
}

public function get_research_guidance() {
    $username = $this->session->userdata('username');
    $year = $this->input->get('year'); 

    echo $this->SMS->get_research_guidance_html($username, $year);
}
public function get_partc_content()
{
    $year = $this->input->post('year');
    $username = $this->session->userdata('username');

  
    $html = $this->SMS->get_partc_content($username, $year);

    echo json_encode(['status' => true, 'html' => $html]);
}
public function get_project_guidance_filtered()
{
    $year = $this->input->get('year');
    $semester_type = $this->input->get('semester_type'); // Get semester type from query param
    $staff_id = $this->session->userdata('username');

    if (!$staff_id) {
        echo json_encode(['status' => false, 'message' => 'Session expired']);
        return;
    }

    $this->db->where('staff_id', $staff_id);

    if (!empty($year)) {
        $this->db->where('year', $year);
    }

    if (!empty($semester_type)) {
        $this->db->where('semester_type', $semester_type);
    }

    $query = $this->db->get('a4_project_guidance');
    $result = $query->result_array();

    if (!empty($result)) {
        echo json_encode(['status' => true, 'data' => $result]);
    } else {
        echo json_encode(['status' => false, 'message' => 'No data found']);
    }
}

public function get_semester_subjects_by_year_and_type() {
    $year = $this->input->post('year');
    $semester_type = $this->input->post('semester_type');
    $staff_id = $this->session->userdata('username');

    // Validate inputs
    if (empty($year) || empty($semester_type) || empty($staff_id)) {
        echo json_encode(['status' => false, 'data' => [], 'message' => 'Invalid parameters']);
        return;
    }

    // Validate year format
    if (!preg_match('/^\d{4}-\d{4}$/', $year)) {
        echo json_encode(['status' => false, 'data' => [], 'message' => 'Invalid year format']);
        return;
    }

    $years = explode('-', $year);
    $start_date = $years[0] . '-07-01';
    $end_date = $years[1] . '-06-30';

    $excluded_programs = [1111, 2222];

    // --- First Query: sublink (include markid) ---
    $this->db->select('sublink.subcode AS subject_code, sublink.section, program.dept, sublink.markid');
    $this->db->from('sublink');
    $this->db->join('subject', 'subject.subject_code = sublink.subcode', 'left');
    $this->db->join('program', 'program.program_id = sublink.program', 'left');
    $this->db->where('sublink.staffid', $staff_id);
    $this->db->where('sublink.cycle >=', $start_date);
    $this->db->where('sublink.cycle <=', $end_date);
    $this->db->where_not_in('sublink.program', $excluded_programs);
    $this->db->where_not_in('subject.type', ['lab', 'project', 'Vac']);
    $this->db->where('sublink.type <>', 0); 

    if ($semester_type == 'odd') {
        $this->db->where_in('sublink.sem', [1, 3, 5, 7, 9]);
    } else {
        $this->db->where_in('sublink.sem', [2, 4, 6, 8, 10]);
    }

    $sublink_query = $this->db->get_compiled_select();

    // --- Second Query: additional_lab_workload (without markid field) ---
    $this->db->select('alw.subject_code, alw.section, program.dept');
    $this->db->from('additional_lab_workload alw');
    $this->db->join('subject', 'subject.subject_code = alw.subject_code', 'left');
    $this->db->join('program', 'program.program_id = alw.program', 'left');
    $this->db->where('alw.created_by', $staff_id);
    $this->db->where('alw.academic_year', $year);
    $this->db->where('alw.semester_type', $semester_type);
    $this->db->where_not_in('alw.program', $excluded_programs);
    $this->db->where_not_in('subject.type', ['lab', 'project', 'Vac']);
    $this->db->where('alw.type <>', 'TCPC_Lab');

    $additional_query = $this->db->get_compiled_select();

    // --- Merge the queries with different column counts ---
    // We need to handle the different column counts properly
    $sql = "
        SELECT subject_code, dept, section, markid FROM (
            {$sublink_query}
            UNION ALL
            SELECT subject_code, dept, section, NULL as markid FROM (
                {$additional_query}
            ) AS alw_subjects
        ) AS all_subjects
        WHERE subject_code IS NOT NULL AND subject_code != ''
        ORDER BY subject_code, dept, section
    ";
    
    $final_query = $this->db->query($sql);
    
    if (!$final_query) {
        echo json_encode(['status' => false, 'data' => [], 'message' => 'Database error']);
        return;
    }
    
    $result = $final_query->result_array();
    
    // Group subjects by subject_code AND markid
    $grouped_subjects = [];
    foreach ($result as $row) {
        $subject_code = $row['subject_code'];
        $markid = $row['markid'];
        
        // Create composite key - for sublink entries use markid, for ALW use subject_code + 'alw'
        if (!empty($markid)) {
            $composite_key = $subject_code . '_' . $markid;
        } else {
            $composite_key = $subject_code . '_alw';
        }
        
        if (!isset($grouped_subjects[$composite_key])) {
            $grouped_subjects[$composite_key] = [
                'subject_code' => $subject_code,
                'markid' => $markid,
                'dept_sections' => []
            ];
        }
        
        // Create department-section string
        $dept_section = '';
        if (!empty($row['dept']) || !empty($row['section'])) {
            if (!empty($row['dept'])) {
                $dept_section .= $row['dept'];
            }
            if (!empty($row['section'])) {
                if (!empty($row['dept'])) {
                    $dept_section .= '-';
                }
                $dept_section .= $row['section'];
            }
            if (!empty($dept_section)) {
                $grouped_subjects[$composite_key]['dept_sections'][] = $dept_section;
            }
        }
    }
    
    // Format the final data for output with display string
    $formatted_result = [];
    foreach ($grouped_subjects as $composite_key => $data) {
        $subject_code = $data['subject_code'];
        $markid = $data['markid'];
        
        $display_string = $subject_code;
        if (!empty($data['dept_sections'])) {
            $unique_sections = array_unique($data['dept_sections']);
            $display_string .= ' (' . implode(', ', $unique_sections) . ')';
        }
        
        $formatted_result[] = [
            'subject_code' => $subject_code,
            'markid' => $markid,
            'display_string' => $display_string,
            'dept_sections' => array_unique($data['dept_sections']),
            'composite_key' => $composite_key
        ];
    }
    
    // Sort by subject code and then by markid
    usort($formatted_result, function($a, $b) {
        // First compare by subject code
        $code_compare = strcmp($a['subject_code'], $b['subject_code']);
        if ($code_compare !== 0) {
            return $code_compare;
        }
        // If same subject code, sort by markid (if exists)
        if ($a['markid'] && $b['markid']) {
            return strcmp($a['markid'], $b['markid']);
        }
        return 0;
    });
    
    echo json_encode(['status' => !empty($formatted_result), 'data' => $formatted_result]);
}


public function get_a5_weak_students_filtered()
{
    $staff_id = $this->session->userdata('username');
    $year = $this->input->get('year');
    $semester_type = $this->input->get('semester_type');

    $this->db->where('staff_id', $staff_id);
    $this->db->where('year', $year);
    $this->db->where('semester_type', $semester_type);

    $query = $this->db->get('a5_weak_students');
    $result = $query->result_array();

    if (!empty($result)) {
        echo json_encode(['status' => true, 'data' => $result]);
    } else {
        echo json_encode(['status' => false, 'message' => 'No records found']);
    }
}



public function get_a7_competitions_filtered() {
    $year = $this->input->get('year');
    $semester_type = $this->input->get('semester_type');
    $staff_id = $this->session->userdata('username');

    $this->db->where('staff_id', $staff_id);

    if($year){
        $this->db->where('year', $year);
    }

    if($semester_type){
        $this->db->where('semester_type', $semester_type);
    }

    $query = $this->db->get('a7_competitions');

    if($query->num_rows() > 0){
        echo json_encode(['status' => true, 'data' => $query->result()]);
    } else {
        echo json_encode(['status' => false]);
    }
}



public function get_c2_departmental_activities() {
    $year = $this->input->get('year');
    $staff_id = $this->session->userdata('username');

    if (!$year) {
        echo json_encode([
            'status' => false,
            'data' => [],
            'message' => 'Year is required.'
        ]);
        return;
    }

    $this->db->where('staff_id', $staff_id);
    $this->db->where('year', $year);

    $query = $this->db->get('c2_departmental_activities');

    echo json_encode([
        'status' => $query->num_rows() > 0,
        'data' => $query->result_array()
    ]);
}

public function get_c3_institutional_activities() {
    $year = $this->input->get('year');
    $staff_id = $this->session->userdata('username');

    if (!$year || !$staff_id) {
        echo json_encode(['status' => false, 'data' => []]);
        return;
    }

    // Debug log
    log_message('debug', 'Fetching C3 for staff: ' . $staff_id . ', year: ' . $year);

    $this->db->where('staff_id', $staff_id);
    $this->db->where('year', $year);
    $query = $this->db->get('c3_institutional_activities');

    $result = $query->result_array();

    echo json_encode([
        'status' => count($result) > 0,
        'data' => $result
    ]);
}



public function get_previous_feedback_data() {
    $year = $this->input->post('year');
    $semester_type = $this->input->post('semester_type');
    $staff_id = $this->session->userdata('username');

    if (empty($year) || !preg_match('/^\d{4}-\d{4}$/', $year)) {
        echo json_encode(['status' => false, 'message' => 'Invalid year format']);
        return;
    }

    $this->db->select('subject_code, score, created_at');
    $this->db->from('d_student_feedback');
    $this->db->where('staff_id', $staff_id);
    $this->db->where('year', $year);
    $this->db->where('semester_type', $semester_type);
    $this->db->order_by('created_at', 'DESC');

    $result = $this->db->get()->result_array();

    echo json_encode(['status' => true, 'data' => $result]);
}
public function get_subject_details_with_staff() {
    $code = $this->input->get('code');
    $year = $this->input->get('year');
    $semesterType = $this->input->get('semester_type');

    $subject = $this->SMS->get_subject_by_code($code);

    if (!$subject) {
        echo json_encode(['status' => false]);
        return;
    }

    // Get matching staff list from `sublink` table
    $staffList = $this->SMS->get_staff_by_subject_code($code, $year, $semesterType);

    echo json_encode([
        'status' => true,
        'subject_name' => $subject->subject_name,
        'staff_list' => $staffList
    ]);
}
/*public function add_shared_workload() {
    $subjectCode = trim($this->input->post('subject_code'));
    $staffId = trim($this->input->post('staff_id'));  
    $totalHours = $this->input->post('total_hours');
    $type = $this->input->post('type');
    $year = $this->input->post('year');
    $semesterType = $this->input->post('semester_type');
    $section = trim($this->input->post('section')) ?? null;
    $program = trim($this->input->post('program')) ?? null;
    $createdBy = $this->session->userdata('username');

    if (!$subjectCode || !$staffId || !$totalHours || !$type || !$year || !$semesterType || !$createdBy) {
        echo json_encode(['status' => false, 'message' => 'Missing required fields']);
        return;
    }

$this->db->select('markid');
$this->db->from('sublink');
$this->db->where('subcode', $subjectCode);
$this->db->where('staffid', $staffId);


if (!empty($section)) {
    $this->db->where('section', $section);
}

$markidResult = $this->db->get()->row();


if (!$markidResult || !isset($markidResult->markid)) {
    echo json_encode([
        'status' => false,
        'message' => '❌ Matching markid not found in sublink. Cannot proceed.',
        'debug' => [
            'subjectCode' => $subjectCode,
            'staffId' => $staffId,
            'program' => $program,
            'section' => $section,
            'last_query' => $this->db->last_query()
        ]
    ]);
    return; 
}

$markid = $markidResult->markid;


    $data = [
        'subject_code' => $subjectCode,
        'staffid' => $staffId,
        'total_hours' => $totalHours,
        'type' => $type,
        'academic_year' => $year,
        'semester_type' => $semesterType,
        'section' => $section,
        'program' => $program,
        'markid' => $markid,  
        'created_by' => $createdBy,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $inserted = $this->db->insert('additional_lab_workload', $data);

    if ($inserted) {
        echo json_encode(['status' => true]);
    } else {
        echo json_encode(['status' => false, 'message' => 'DB insert failed']);
    }
}*/
public function add_shared_workload() {

    $subjectCode  = trim($this->input->post('subject_code'));
    $staffId      = trim($this->input->post('staff_id'));
    $totalHours   = $this->input->post('total_hours');
    $type         = $this->input->post('type');
    $year         = $this->input->post('year');
    $semesterType = $this->input->post('semester_type');
    $section      = trim($this->input->post('section')) ?: null;
    $program      = trim($this->input->post('program')) ?: null;
    $createdBy    = $this->session->userdata('username');

  
    if (!$subjectCode || !$totalHours || !$type || !$year || !$semesterType || !$createdBy) {
        echo json_encode(['status' => false, 'message' => 'Missing required fields']);
        return;
    }

    $markid = null;

    //  ONLY if NOT VAC → staff + sublink required
    if ($type !== 'Vac') {

        if (!$staffId) {
            echo json_encode(['status' => false, 'message' => 'Staff ID is required']);
            return;
        }

        $this->db->select('markid');
        $this->db->from('sublink');
        $this->db->where('subcode', $subjectCode);
        $this->db->where('staffid', $staffId);

        if (!empty($section)) {
            $this->db->where('section', $section);
        }

        $markidResult = $this->db->get()->row();

        if (!$markidResult || !isset($markidResult->markid)) {
            echo json_encode([
                'status' => false,
                'message' => '❌ Matching markid not found in sublink'
            ]);
            return;
        }

        $markid = $markidResult->markid;
    }

    
    $data = [
        'subject_code'  => $subjectCode,
        'staffid'       => ($type === 'Vac') ? null : $staffId,
        'total_hours'   => $totalHours,
        'type'          => $type,
        'academic_year' => $year,
        'semester_type' => $semesterType,
        'section'       => $section,
        'program'       => $program,
        'markid'        => $markid,
        'created_by'    => $createdBy,
        'created_at'    => date('Y-m-d H:i:s')
    ];

    if ($this->db->insert('additional_lab_workload', $data)) {
        echo json_encode(['status' => true]);
    } else {
        echo json_encode(['status' => false, 'message' => 'DB insert failed']);
    }
}

public function store_selected_students()
{
    $students = $this->input->post('students');
    $year = $this->input->post('year');
    $staff_id = $this->session->userdata('username'); // logged-in staff ID

    if (!$students || !$year || !$staff_id) {
        echo json_encode(['status' => false, 'msg' => 'Missing data']);
        return;
    }

    $conflicts = [];

    foreach ($students as $regno) {
        // Join with staff table to get staffname
        $this->db->select('mentor.*, staff.staffname');
        $this->db->from('mentor');
        $this->db->join('staff', 'staff.staffid = mentor.staff_id', 'left');
        $this->db->where('mentor.register_no', $regno);
        $this->db->where('mentor.year', $year);
        $existing = $this->db->get()->row();

        if ($existing && $existing->staff_id != $staff_id) {
            $conflicts[] = [
                'regno' => $regno,
                'staff_id' => $existing->staff_id,
                'staff_name' => $existing->staffname
            ];
        }
    }

    // If there are conflicts and user hasn’t confirmed overwrite
    if (!empty($conflicts) && !$this->input->post('force')) {
        echo json_encode([
            'status' => false,
            'conflicts' => $conflicts,
            'msg' => 'Some students are already assigned to another staff.'
        ]);
        return;
    }

    // Insert or update assignments
    foreach ($students as $regno) {
        $exists = $this->db->get_where('mentor', [
            'register_no' => $regno,
            'year' => $year
        ])->row();

        if ($exists) {
            $this->db->where('register_no', $regno)
                     ->where('year', $year)
                     ->update('mentor', [
                         'staff_id' => $staff_id,
                         'created_at' => date('Y-m-d H:i:s')
                     ]);
        } else {
            $this->db->insert('mentor', [
                'register_no' => $regno,
                'staff_id' => $staff_id,
                'year' => $year,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    echo json_encode(['status' => true, 'msg' => 'Mentor mappings saved successfully.']);
}

public function save_research_selection() {
    $username = $this->session->userdata('username'); 
 
    $data = [
        'staff_id'   => $username,
        'year'       => $this->input->post('year'),
        'article_id' => $this->input->post('article_id'),
        'selection'  => $this->input->post('type'),
        'created_at' => date('Y-m-d H:i:s')
    ];

    //
    $exists = $this->db->get_where('article_preferences', [
        'staff_id' => $username,
        'year' => $data['year'],
        'article_id' => $data['article_id']
    ])->row();

    if ($exists) {
        $this->db->where('id', $exists->id);
        $this->db->update('article_preferences', $data);
    } else {
        $this->db->insert('article_preferences', $data);
    }

    echo 'success';
}

//============================Part A download function====================
public function download_a_pdf() {
    $year = $this->input->get('year');
    $semesterType = $this->input->get('semester_type');
    $username = $this->session->userdata('username');

    if (!$year || !$semesterType || !$username) {
        show_error("Year, Semester Type, and Username are required");
        return;
    }

    // Load PDF with dynamic data
    $pdf = $this->SMS->generate_a_pdf($year, $semesterType, $username);

    $filename = "Part_A_{$year}_{$semesterType}.pdf";
    $pdf->Output($filename, 'I'); 
}

public function download_b_pdf() {
    $year = $this->input->get('year');
    $username = $this->session->userdata('username');

    if (!$year || !$username) {
        show_error("Year and Username are required");
        return;
    }

    // Generate the Part B PDF using your model
    $pdf = $this->SMS->generate_b_pdf($year, $username);

    // Output the PDF with a proper filename
    $filename = "Part_B_Research_Activities_{$year}.pdf";
    $pdf->Output($filename, 'I'); // 'I' for inline viewing; use 'D' for direct download
}
public function download_c3_pdf() {
    $year = $this->input->get('year'); // e.g., "2024-2025"


    $username = $this->session->userdata('username');

    if (!$year || !$username) {
        show_error("Year and Username are required");
        return;
    }

    
    $pdf = $this->SMS->generate_c_pdf($year, $username); // You must define this in your model

    $filename = "Part_C_{$year}.pdf";
    $pdf->Output($filename, 'I'); 
}

public function download_feedback_pdf() {
    $year = $this->input->get('year');
    $username = $this->session->userdata('username');
	

    if (!$year || !$username) {
        show_error("Year and Username are required");
        return;
    }

    // Generate the Part B PDF using your model
    $pdf = $this->SMS->generate_d_pdf($year, $username);

    // Output the PDF with a proper filename
    $filename = "Part_d_{$year}.pdf";
    $pdf->Output($filename, 'I'); // 'I' for inline viewing; use 'D' for direct download
}
public function download_part_e() {
        $year = $this->input->get('year');
        $username = $this->session->userdata('username');

        if (!$year || !$username) {
            show_error("Year and Username are required");
            return;
        }

        // Call your model method to generate the PDF
        $pdf = $this->SMS->generate_part_e($year, $username);

        if (!$pdf) {
            show_error("PDF generation failed.");
            return;
        }

        // Output the PDF inline (or force download with 'D')
        $filename = "Part_E_{$year}.pdf";
        $pdf->Output($filename, 'I'); // 'I' = inline view; 'D' = download
    }

public function delete_research_selection() {
    $articleId = $this->input->post('article_id');
    $year = $this->input->post('year');
    $username = $this->session->userdata('username');

    if ($articleId && $username) {
        $this->db->where('article_id', $articleId);
        $this->db->where('staff_id', $username);
        if (!empty($year)) {
            $this->db->where('year', (int)$year);
        }
        $this->db->delete('article_preferences');
        echo "success";
    } else {
        echo "error";
    }
}
public function log_download()
{
    $staffid = $this->session->userdata('username'); 
    $part    = $this->input->post('part');
    $year    = $this->input->post('year');

    if (!$staffid || !$part || !$year) {
        echo json_encode(['status' => 'error', 'msg' => 'Missing data']);
        return;
    }

    date_default_timezone_set('Asia/Kolkata');
    $timestamp = date('Y-m-d H:i:s');

    // Check if record exists
    $this->db->where([
        'staff_id' => $staffid,
        'part'     => $part,
        'year'     => $year
    ]);
    $query = $this->db->get('download_form');

    if ($query->num_rows() > 0) {
        // Already exists → just update timestamp
        $this->db->where([
            'staff_id' => $staffid,
            'part'     => $part,
            'year'     => $year
        ]);
        $this->db->update('download_form', [
            'downloaded_at' => $timestamp
        ]);
    } else {
        
        $this->db->insert('download_form', [
            'staff_id'      => $staffid,
            'part'          => $part,
            'year'          => $year,
            'downloaded_at' => $timestamp
        ]);
    }

    echo json_encode(['status' => 'success']);
}
public function patent() {
    $this->load->view('staff/patent');
}

   public function get_students() {
        $students = $this->SMS->get_students();
        echo json_encode($students);
    }
public function get_student_details($regno) {
    $student = $this->SMS->get_student_details($regno); // Make sure this points to your model
    if ($student) {
        echo json_encode(['status' => true, 'data' => $student]);
    } else {
        echo json_encode(['status' => false, 'message' => 'Student not found']);
    }
}
public function get_staffs_details($staffid) {
        $staff = $this->SMS->get_staffs_details($staffid);
        if ($staff) {
            echo json_encode(['status' => true, 'data' => $staff]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Staff not found']);
        }
    }

/*public function save_incentive_claim() {
    $staffid = $this->session->userdata('username');
    if (!$staffid) {
        echo json_encode(['status'=>false, 'msg'=>'Staff not logged in']);
        return;
    }

    $postData = $this->input->post();

    if (!empty($postData['patent_id'])) {
        // UPDATE existing patent
        $patent_id = $postData['patent_id'];

        $updateData = [
    'patent_title' => $postData['patent_title'],
    'patent_type' => 'Application',
    'application_no' => $postData['application_no'] ?? '',
    'date_of_publication' => $postData['date_of_publication'] ?? null,
    'author_count' => $postData['author_count'],
	'updated_at'          => date('Y-m-d H:i:s') 
];


        $this->db->where('patent_id', $patent_id);
        $this->db->update('patent', $updateData);

        // Delete old authors and reinsert updated ones
        $this->db->where('patent_id', $patent_id);
        $this->db->delete('patent_authors');

        if (!empty($postData['author']) && is_array($postData['author'])) {
            foreach ($postData['author'] as $author) {
                $author_data = [
                    'patent_id'   => $patent_id,
                    'type'        => $author['type'] ?? '',
                    'institution' => $author['institution'] ?? '',
                    'regno'       => $author['regno'] ?? '',
                    'empcode'     => $author['empcode'] ?? '',
                    'name'        => $author['name'] ?? '',
                    'degree'      => $author['degree'] ?? '',
                    'department'  => $author['department'] ?? '',
                    'email'       => $author['email'] ?? '',
                    //'mobile'      => $author['mobile'] ?? ''
                ];
                $this->db->insert('patent_authors', $author_data);
            }
        }

        echo json_encode(['status'=>true, 'msg'=>"Patent details updated successfully!"]);

    } else {
        // INSERT new patent
        $patent_id = $this->SMS->insert_claim($staffid, $postData);

        if ($patent_id) {
            if (!empty($postData['author']) && is_array($postData['author'])) {
                foreach ($postData['author'] as $author) {
                    $author_data = [
                        'patent_id'   => $patent_id,
                        'type'        => $author['type'] ?? '',
                        'institution' => $author['institution'] ?? '',
                        'regno'       => $author['regno'] ?? '',
                        'empcode'     => $author['empcode'] ?? '',
                        'name'        => $author['name'] ?? '',
                        'degree'      => $author['degree'] ?? '',
                        'department'  => $author['department'] ?? '',
                        'email'       => $author['email'] ?? '',
                        'mobile'      => $author['mobile'] ?? ''

                    ];
                    $this->db->insert('patent_authors', $author_data);
                }
            }
            echo json_encode(['status'=>true, 'msg'=>"Patent claim saved! ID: $patent_id"]);
        } else {
            echo json_encode(['status'=>false, 'msg'=>'Failed to save patent claim']);
        }
    }
}*/
/*public function save_incentive_claim() {
    $staffid = $this->session->userdata('username');
    
    if (!$staffid) {
        echo json_encode(['status'=>false, 'msg'=>'Staff not logged in']);
        return;
    }

    $postData = $this->input->post();

    // ================================
    // UPDATE existing patent
    // ================================
    if (!empty($postData['patent_id'])) {

        $patent_id = $postData['patent_id'];

        $updateData = [
            'patent_title'       => $postData['patent_title'],
            'patent_type'        => 'Application',
            'application_no'     => $postData['application_no'] ?? '',
            'date_of_publication'=> $postData['date_of_publication'] ?? null,
            'author_count'       => $postData['author_count'],
			'updated_at'          => date('Y-m-d H:i:s') 
        ];

        $this->db->where('patent_id', $patent_id);
        $this->db->update('patent', $updateData);

        // Insert NEW authors only
        if (!empty($postData['author']) && is_array($postData['author'])) {

            foreach ($postData['author'] as $author) {

                // Skip empty rows
                if (
                    empty($author['name']) &&
                    empty($author['empcode']) &&
                    empty($author['regno']) &&
                    empty($author['email'])
                ) {
                    continue;
                }

                $author_data = [
                    'patent_id'   => $patent_id,
                    'type'        => $author['type'] ?? '',
                    'institution' => $author['institution'] ?? '',
                    'regno'       => $author['regno'] ?? '',
                    'empcode'     => $author['empcode'] ?? '',
                    'name'        => $author['name'] ?? '',
                    'degree'      => $author['degree'] ?? '',
                    'department'  => $author['department'] ?? '',
                    'email'       => $author['email'] ?? ''
                ];

                $this->db->insert('patent_authors', $author_data);
            }
        }

        echo json_encode(['status'=>true, 'msg'=>"Patent details updated successfully!"]);
        return;
    }

    // ================================
    // INSERT new patent
    // ================================
    else {

        $patent_id = $this->SMS->insert_claim($staffid, $postData);

        if ($patent_id) {

            if (!empty($postData['author']) && is_array($postData['author'])) {
                foreach ($postData['author'] as $author) {

                    if (
                        empty($author['name']) &&
                        empty($author['empcode']) &&
                        empty($author['regno']) &&
                        empty($author['email'])
                    ) {
                        continue;
                    }

                    $author_data = [
                        'patent_id'   => $patent_id,
                        'type'        => $author['type'] ?? '',
                        'institution' => $author['institution'] ?? '',
                        'regno'       => $author['regno'] ?? '',
                        'empcode'     => $author['empcode'] ?? '',
                        'name'        => $author['name'] ?? '',
                        'degree'      => $author['degree'] ?? '',
                        'department'  => $author['department'] ?? '',
                        'email'       => $author['email'] ?? '',
                        'mobile'      => $author['mobile'] ?? ''
                    ];
                    $this->db->insert('patent_authors', $author_data);
                }
            }

            echo json_encode(['status'=>true, 'msg'=>"Patent claim saved! ID: $patent_id"]);
        }

        else {
            echo json_encode(['status'=>false, 'msg'=>'Failed to save patent claim']);
        }
    }
}*/
public function save_incentive_claim()
{
    $staffid = $this->session->userdata('username');

    if (!$staffid) {
        echo json_encode(['status'=>false,'msg'=>'Staff not logged in']);
        return;
    }

    $postData = $this->input->post();

    /* =====================================================
       =============== UPDATE EXISTING PATENT ===============
       ===================================================== */
    if (!empty($postData['patent_id'])) {

    $patent_id = $postData['patent_id'];

    // Count authors ONLY (no delete / insert)
    $author_count = 0;
    if (!empty($postData['author']) && is_array($postData['author'])) {
        foreach ($postData['author'] as $author) {
            if (
                empty($author['name']) &&
                empty($author['empcode']) &&
                empty($author['regno']) &&
                empty($author['email'])
            ) {
                continue;
            }
            $author_count++;
        }
    }

    // Update patent table
    $this->db->where('patent_id', $patent_id)
             ->update('patent', [
                 'patent_title' => $postData['patent_title'],
                 'author_count' => $author_count,
                 'updated_at'   => date('Y-m-d H:i:s')
             ]);

    // Update activity details
    $patent = $this->db->get_where('patent', ['patent_id' => $patent_id])->row();
    $authors = $this->db->select('name')
                        ->where('patent_id', $patent_id)
                        ->get('patent_authors')
                        ->result_array();

    $author_names = array_column($authors, 'name');
    $author_names_str = !empty($author_names) ? implode(', ', $author_names) : 'No authors';

    $display_date = !empty($patent->date_of_publication)
        ? $patent->date_of_publication
        : $patent->date_of_grant;

    $details = "Authors: {$author_names_str}, Title: {$postData['patent_title']}, Type: {$patent->patent_type}, Date: {$display_date}";

    $this->db->where('patent_id', $patent_id)
             ->update('activity', ['details' => $details]);

    echo json_encode(['status'=>true,'msg'=>'Patent title updated successfully']);
    return;
}


    /* =====================================================
       ================= INSERT NEW PATENT =================
       ===================================================== */

    if (empty($postData['patent_title']) || empty($postData['patent_type'])) {
        echo json_encode(['status'=>false,'msg'=>'Required fields missing']);
        return;
    }

    $patent_type = $postData['patent_type'];

    /* ================= BOTH TYPE ================= */
    if ($patent_type === 'Both') {
        if (empty($postData['date_of_publication']) || empty($postData['date_of_grant'])) {
            echo json_encode(['status'=>false,'msg'=>'Publication & Grant dates required']);
            return;
        }

        $this->db->trans_start();

        // Calculate author count
        $author_count = 0;
        if (!empty($postData['author']) && is_array($postData['author'])) {
            foreach ($postData['author'] as $author) {
                if (
                    empty($author['name']) &&
                    empty($author['empcode']) &&
                    empty($author['regno']) &&
                    empty($author['email'])
                ) {
                    continue;
                }
                $author_count++;
            }
        }

        // Generate patent IDs - SAME ID for both records (differentiated by type)
        $patent_id = $this->generate_patent_id($staffid, $postData['date_of_publication']);
        
        // For granted, we'll use the same ID but store as separate record
        // Or generate a slightly different ID if needed
        $granted_patent_id = $patent_id . '-G'; // Add suffix for granted

        $published_pdf = null;
        $granted_pdf   = null;

        if (!empty($_FILES['patent_pdf']['name'])) {
            $published_pdf = $this->upload_patent_pdf_by_id($patent_id);
            $granted_pdf = 'PATENT_'.$granted_patent_id.'.pdf';
            copy(
                FCPATH.'uploads/patent/'.$published_pdf,
                FCPATH.'uploads/patent/'.$granted_pdf
            );
        }

        // Collect author names for activity details
        $author_names = [];
        if (!empty($postData['author']) && is_array($postData['author'])) {
            foreach ($postData['author'] as $author) {
                if (!empty($author['name'])) {
                    $author_names[] = $author['name'];
                }
            }
        }
        $author_names_str = !empty($author_names) ? implode(', ', $author_names) : 'No authors';

        // 1. Insert Published Patent
        $published_data = [
            'patent_id'           => $patent_id,
            'staffid'             => $staffid,
            'patent_title'        => $postData['patent_title'],
            'patent_type'         => 'Application',
            'application_no'      => $postData['application_no'],
            'date_of_publication' => $postData['date_of_publication'],
            'author_count'        => $author_count,
            'patent_pdf'          => $published_pdf,
            'is_combined'         => 1,  // Mark as combined record (Both)
            'created_at'          => date('Y-m-d H:i:s')
        ];

        $this->db->insert('patent', $published_data);

        // Create detailed description for activity
        $published_details = "Authors: {$author_names_str}, Title: {$postData['patent_title']}, Type: Application, Date of Publication: {$postData['date_of_publication']}";

        $this->insert_activity_for_patent(
            $staffid,
            $patent_id,
            $published_details,
            $postData['date_of_publication'],
            $published_pdf
        );

        // 2. Insert Granted Patent
        $granted_data = [
            'patent_id'           => $granted_patent_id,
            'staffid'             => $staffid,
            'patent_title'        => $postData['patent_title'],
            'patent_type'         => 'Granted',
            'application_no'      => $postData['application_no'],
            'grant_no'            => $postData['grant_no'],
            'date_of_grant'       => $postData['date_of_grant'],
            'date_of_publication' => $postData['date_of_publication'],  // Store publication date also
            'author_count'        => $author_count,
            'patent_pdf'          => $granted_pdf,
            'is_combined'         => 1,  // Mark as combined record (Both)
            'created_at'          => date('Y-m-d H:i:s')
        ];

        $this->db->insert('patent', $granted_data);

        // Create detailed description for granted patent activity
        $granted_details = "Authors: {$author_names_str}, Title: {$postData['patent_title']}, Type: Granted, Date of Grant: {$postData['date_of_grant']}";

        $this->insert_activity_for_patent(
            $staffid,
            $granted_patent_id,
            $granted_details,
            $postData['date_of_grant'],
            $granted_pdf
        );

        // Insert authors for BOTH patents
        if (!empty($postData['author']) && is_array($postData['author'])) {
            foreach ($postData['author'] as $author) {
                if (
                    empty($author['name']) &&
                    empty($author['empcode']) &&
                    empty($author['regno']) &&
                    empty($author['email'])
                ) {
                    continue;
                }

                $author_data = [
                    'type'        => $author['type'] ?? '',
                    'institution' => $author['institution'] ?? '',
                    'regno'       => $author['regno'] ?? '',
                    'empcode'     => $author['empcode'] ?? '',
                    'name'        => $author['name'] ?? '',
                    'degree'      => $author['degree'] ?? '',
                    'department'  => $author['department'] ?? '',
                    'email'       => $author['email'] ?? '',
                    'mobile'      => $author['mobile'] ?? ''
                ];

                // Insert for Published patent
                $author_data['patent_id'] = $patent_id;
                $this->db->insert('patent_authors', $author_data);

                // Insert for Granted patent
                $author_data['patent_id'] = $granted_patent_id;
                $this->db->insert('patent_authors', $author_data);
            }
        }

        $this->db->trans_complete();

        echo json_encode(['status'=>true,'msg'=>'Published & Granted patents saved as combined records']);
        return;
    }

    /* ================= SINGLE TYPE ================= */
    $date = ($patent_type === 'Granted')
        ? $postData['date_of_grant']
        : $postData['date_of_publication'];

    $patent_id = $this->generate_patent_id($staffid, $date);

    // Calculate author count
    $author_count = 0;
    if (!empty($postData['author']) && is_array($postData['author'])) {
        foreach ($postData['author'] as $author) {
            if (
                empty($author['name']) &&
                empty($author['empcode']) &&
                empty($author['regno']) &&
                empty($author['email'])
            ) {
                continue;
            }
            $author_count++;
        }
    }

    $patent_pdf = null;
    if (!empty($_FILES['patent_pdf']['name'])) {
        $patent_pdf = $this->upload_patent_pdf_by_id($patent_id);
    }

    // Prepare patent data
    $patent_data = [
        'patent_id'           => $patent_id,
        'staffid'             => $staffid,
        'patent_title'        => $postData['patent_title'],
        'patent_type'         => $patent_type,
        'application_no'      => $postData['application_no'] ?? '',
        'author_count'        => $author_count,
        'patent_pdf'          => $patent_pdf,
        'is_combined'         => 0,  // Not a combined record (Single)
        'created_at'          => date('Y-m-d H:i:s')
    ];

    // Add type-specific fields
    if ($patent_type === 'Granted') {
        $patent_data['grant_no'] = $postData['grant_no'] ?? '';
        $patent_data['date_of_grant'] = $postData['date_of_grant'] ?? null;
        $patent_data['date_of_publication'] = $postData['date_of_publication'] ?? null;
    } else {
        $patent_data['date_of_publication'] = $postData['date_of_publication'] ?? null;
        $patent_data['date_of_grant'] = null;
        $patent_data['grant_no'] = '';
    }

    $this->db->insert('patent', $patent_data);

    // Collect author names for activity details
    $author_names = [];
    if (!empty($postData['author']) && is_array($postData['author'])) {
        foreach ($postData['author'] as $author) {
            if (!empty($author['name'])) {
                $author_names[] = $author['name'];
            }
        }
    }
    $author_names_str = !empty($author_names) ? implode(', ', $author_names) : 'No authors';
    
    // Determine date type for display
    $date_type = ($patent_type === 'Granted') ? 'Date of Grant' : 'Date of Publication';
    
    // Create detailed description for activity
    $details = "Authors: {$author_names_str}, Title: {$postData['patent_title']}, Type: {$patent_type}, {$date_type}: {$date}";

    $this->insert_activity_for_patent(
        $staffid,
        $patent_id,
        $details,
        $date,
        $patent_pdf
    );

    // Insert authors
    if (!empty($postData['author']) && is_array($postData['author'])) {
        foreach ($postData['author'] as $author) {
            if (
                empty($author['name']) &&
                empty($author['empcode']) &&
                empty($author['regno']) &&
                empty($author['email'])
            ) {
                continue;
            }

            $author_data = [
                'patent_id'   => $patent_id,
                'type'        => $author['type'] ?? '',
                'institution' => $author['institution'] ?? '',
                'regno'       => $author['regno'] ?? '',
                'empcode'     => $author['empcode'] ?? '',
                'name'        => $author['name'] ?? '',
                'degree'      => $author['degree'] ?? '',
                'department'  => $author['department'] ?? '',
                'email'       => $author['email'] ?? '',
                'mobile'      => $author['mobile'] ?? ''
            ];
            $this->db->insert('patent_authors', $author_data);
        }
    }

    echo json_encode(['status'=>true,'msg'=>'Patent saved successfully with authors']);
}
private function insert_activity_for_patent($staffid, $patent_id, $details, $date, $pdf = null)
{
    $staff = $this->db->get_where('staff', ['staffid'=>$staffid])->row();
    $department_code = $this->get_department_code_from_name($staff->dept);

    $year = date('Y', strtotime($date));
    $academic_year = $year.'-'.($year+1);

    $increment = $this->get_latest_increments($department_code, $academic_year, 'PTI') + 1;
    $unique_id = "{$department_code}/{$academic_year}/PTI/{$increment}";

    $this->db->insert('activity', [
        'staffid'       => $staffid,
        'unique_id'     => $unique_id,
        'activity_name' => 'Patent',
        'details'       => $details,  // This now contains detailed information
        'document'      => $pdf,
        'date'          => $date,
        'patent_id'     => $patent_id
    ]);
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


private function upload_patent_pdf_by_id($patent_id)
{
    if (empty($_FILES['patent_pdf']['name'])) {
        return null;
    }

    $upload_path = FCPATH . 'uploads/patent/';

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $config = [
        'file_name'     =>$patent_id,
        'upload_path'   => $upload_path,
        'allowed_types' => 'pdf',
        'overwrite'     => true,
        'max_size'      => 2048
    ];

    $this->upload->initialize($config);

    if (!$this->upload->do_upload('patent_pdf')) {
        echo json_encode([
            'status' => false,
            'msg'    => $this->upload->display_errors('', '')
        ]);
        exit;
    }

    return $this->upload->data('file_name');
}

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
        'SSN Research Centre' => 'RC',
		'COE'=>'COE'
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
public function filter_by_month_range()
{
    $staffid = $this->session->userdata('username'); 
    $fromMonth = $this->input->post('fromMonth');
    $toMonth = $this->input->post('toMonth');
    $show_combined = $this->input->post('show_combined') ?? 0;

    if(empty($fromMonth) || empty($toMonth)){
        echo json_encode(['result' => false, 'msg' => 'Both months are required']);
        return;
    }

    // Convert months to date range
    $fromDate = date('Y-m-01', strtotime($fromMonth));
    $toDate = date('Y-m-t', strtotime($toMonth));

    // Get patents data using the model function
    $result = $this->get_patents_by_month_range($fromDate, $toDate, $staffid, $show_combined);
    
    echo json_encode($result);
}

public function get_patents_by_month_range($fromDate, $toDate, $staffid, $show_combined = 0)
{
    // Build the query
    $this->db->select('p.*, GROUP_CONCAT(DISTINCT a.name SEPARATOR ", ") as authors');
    $this->db->from('patent p');
    $this->db->join('patent_authors a', 'a.patent_id = p.patent_id', 'left');
    
    // Date range filter
    $this->db->where('p.created_at >=', $fromDate);
    $this->db->where('p.created_at <=', $toDate . ' 23:59:59');
    
    // Staff filter
    $this->db->group_start();
    $this->db->where('p.staffid', $staffid);
    $this->db->or_where('a.empcode', $staffid);
    $this->db->or_where('a.regno', $staffid);
    $this->db->group_end();
    
    // Handle combined records
    if ($show_combined == 0) {
        $this->db->group_start();
        $this->db->where('p.is_combined', 0);
        $this->db->or_where('p.combined_with IS NULL', null, false);
        $this->db->group_end();
    }
    
    $this->db->group_by('p.id');
    
    // Order by patent ID
    $this->db->order_by('p.created_at', 'DESC');
    
    $query = $this->db->get();
    $results = $query->result_array();

    // Check approval status for each patent
    foreach ($results as &$patent) {
        // Check if approved
        $approval_check = $this->db->where('patent_id', $patent['patent_id'])
                                  ->get('patent_approval')
                                  ->num_rows();
        $patent['approved'] = $approval_check > 0 ? 1 : 0;
    }

    // Build table
    $table = '<div class="table-responsive">';
    $table .= '<table class="table table-bordered table-striped table-hover">';
    $table .= '<thead class="table-dark">
                <tr>
                    <th width="5%">SI No</th>
                    <th width="15%">Patent ID</th>
                    <th width="35%">Details</th>
                    <th width="15%">Status</th>
                    <th width="30%">Actions</th>
                </tr>
              </thead>
              <tbody>';

    if (empty($results)) {
        $table .= '<tr><td colspan="5" class="text-center">No records found for the selected period.</td></tr>';
    } else {
        $sno = 1;
        foreach ($results as $patent) {
            // Format dates
            $pub_date = !empty($patent['date_of_publication']) ? 
                        date('d-m-Y', strtotime($patent['date_of_publication'])) : '-';
            $grant_date = !empty($patent['date_of_grant']) ? 
                         date('d-m-Y', strtotime($patent['date_of_grant'])) : '-';
            
            // Get authors
            $authors = $patent['authors'] ?: '-';
            
            // Build details HTML
            $details = '<div class="patent-details">';
            $details .= '<p><strong>Title:</strong> ' . htmlspecialchars($patent['patent_title']) . '</p>';
            $details .= '<p><strong>Type:</strong> <span class="badge bg-' . 
                       ($patent['patent_type'] == 'Application' ? 'info' : 
                        ($patent['patent_type'] == 'Granted' ? 'warning' : 'success')) . 
                       '">' . $patent['patent_type'] . '</span></p>';
            
            if ($patent['patent_type'] == 'Application' || $patent['patent_type'] == 'Both') {
                $details .= '<p><strong>Application No:</strong> ' . htmlspecialchars($patent['application_no']) . '</p>';
                $details .= '<p><strong>Date of Publication:</strong> ' . $pub_date . '</p>';
            }
            
            if ($patent['patent_type'] == 'Granted' || $patent['patent_type'] == 'Both') {
                $details .= '<p><strong>Grant No:</strong> ' . (!empty($patent['grant_no']) ? htmlspecialchars($patent['grant_no']) : '-') . '</p>';
                $details .= '<p><strong>Date of Grant:</strong> ' . $grant_date . '</p>';
            }
            
            $details .= '<p><strong>Authors:</strong> ' . $authors . '</p>';
            
            // Check if this is part of combined record
            if (isset($patent['is_combined']) && $patent['is_combined'] == 1) {
                if (!empty($patent['combined_with'])) {
                    $details .= '<p><small class="text-info"><i class="fas fa-link"></i> Combined with: ' . $patent['combined_with'] . '</small></p>';
                } else {
                    $details .= '<p><small class="text-primary"><i class="fas fa-link"></i> Parent Combined Record</small></p>';
                }
            }
            
            $details .= '</div>';
            
            // Approval status
            $approved = $patent['approved'] == 1;
            $status_html = $approved ? 
                '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Approved</span>' :
                '<span class="badge bg-warning"><i class="fas fa-clock"></i> Pending</span>';
            
            // Action buttons
            $actions = '<div class="btn-group" role="group">';
            
            // Edit button (only for pending patents)
            if (!$approved) {
                $actions .= '<button class="btn btn-sm btn-warning editPatentBtn" 
                            data-id="' . $patent['patent_id'] . '" 
                            title="Edit Patent">
                            <i class="fas fa-edit"></i> Edit
                            </button> ';
            }
            
            // In your table generation code, add data-type attribute
$actions .= '<button class="btn btn-sm btn-info downloadPatentBtn" 
            data-id="' . $patent['patent_id'] . '" 
            data-type="' . strtolower($patent['patent_type']) . '"
            title="Download PDF">
            <i class="fas fa-download"></i> Download
            </button>';
            // Extension button for Application patents that are not part of combined
            if ($patent['patent_type'] == 'Application' && 
                (!isset($patent['is_combined']) || $patent['is_combined'] == 0) && 
                !$approved) {
                $actions .= ' <button class="btn btn-sm btn-success extendPatentBtn" 
                            data-id="' . $patent['patent_id'] . '"

                            data-patent_id="' . $patent['patent_id'] . '"
                            data-title="' . htmlspecialchars($patent['patent_title']) . '" 
                            title="Extend to Granted">
                            <i class="fas fa-external-link-alt"></i> Extend
                            </button>';
            }
            
            $actions .= '</div>';
            
            $table .= '<tr>';
            $table .= '<td class="text-center">' . $sno++ . '</td>';
            $table .= '<td><code>' . $patent['patent_id'] . '</code></td>';
            $table .= '<td>' . $details . '</td>';
            $table .= '<td class="text-center">' . $status_html . '</td>';
            $table .= '<td>' . $actions . '</td>';
            $table .= '</tr>';
        }
    }
    
    $table .= '</tbody></table></div>';
    
    return ['result' => !empty($results), 'table' => $table];
}
public function get_patent_details($patentId)
{
   
    $data = $this->SMS->get_patent_by_id($patentId);

    if($data) {
        echo json_encode(['status' => true, 'data' => $data]);
    } else {
        echo json_encode(['status' => false]);
    }
}
public function download_patent_pdf($patent_id, $type = 'both')
{
    // Get logged-in user's username
    $staffid = $this->session->userdata('username');
    // Call PDF generator
    $this->SMS->generate_patent_pdf($patent_id, $type, $staffid);
}

public function save_extension_date()
{
    // Enable debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    // Log incoming POST data
    error_log("=== SAVE EXTENSION DATE CALLED ===");
    error_log("POST Data: " . print_r($_POST, true));
    error_log("Input POST: " . print_r($this->input->post(), true));
    
    // Get POST data
    $patent_id = $this->input->post('patent_id');
    $grant_no = $this->input->post('grant_no');
    $date_of_grant = $this->input->post('date_of_grant');
    
    // Debug output
    error_log("Patent ID: " . $patent_id);
    error_log("Grant No: " . $grant_no);
    error_log("Date of Grant: " . $date_of_grant);
    
    if (empty($patent_id) || empty($grant_no) || empty($date_of_grant)) {
        $error_msg = 'All fields are required. Received: ';
        $error_msg .= 'patent_id=' . ($patent_id ?: 'empty') . ', ';
        $error_msg .= 'grant_no=' . ($grant_no ?: 'empty') . ', ';
        $error_msg .= 'date_of_grant=' . ($date_of_grant ?: 'empty');
        
        error_log("Validation failed: " . $error_msg);
        
        echo json_encode(['result' => false, 'msg' => $error_msg]);
        return;
    }
    
    // Check if patent exists
    $this->db->where('patent_id', $patent_id);
    $query = $this->db->get('patent');
    
    error_log("Patent query result: " . $query->num_rows() . " rows found");
    
    if ($query->num_rows() == 0) {
        error_log("Patent not found: " . $patent_id);
        echo json_encode(['result' => false, 'msg' => 'Patent not found: ' . $patent_id]);
        return;
    }
    
    $patent = $query->row_array();
    error_log("Current patent type: " . $patent['patent_type']);
    
    // When granting, KEEP the existing application fields
    $data = [
        'patent_type' => 'Granted',
        'grant_no' => $grant_no,
        'date_of_grant' => $date_of_grant,
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    error_log("Update data: " . print_r($data, true));
    
    $this->db->where('patent_id', $patent_id);
    $updated = $this->db->update('patent', $data);
    
    error_log("Update result: " . ($updated ? 'success' : 'failed'));
    
    if ($updated) {
        error_log("Patent updated successfully: " . $patent_id);
        echo json_encode(['result' => true, 'msg' => 'Patent updated as Granted']);
    } else {
        error_log("Database update failed for: " . $patent_id);
        echo json_encode(['result' => false, 'msg' => 'Database update failed']);
    }
    
    error_log("=== SAVE EXTENSION DATE COMPLETED ===");
}
public function check_approval_status($patent_id)
{
    // Check approval table
    $approved = $this->db
        ->where('patent_id', $patent_id)
        ->get('patent_approval')
        ->num_rows() > 0;

    // Get patent details
    $patent = $this->db
        ->select('patent_type, is_combined')
        ->where('patent_id', $patent_id)
        ->get('patent')
        ->row_array();

    echo json_encode([
        'approved'     => $approved,
        'patent_type'  => $patent ? strtolower($patent['patent_type']) : '',
        'is_combined'  => $patent ? (int)$patent['is_combined'] : 0
    ]);
}


    public function endsem_practical() {
        $this->load->view('staff/endsem_practical');
    }
	public function get_sem()
{
    $cycle      = $this->input->post('cycle');
    $branch     = $this->input->post('branch');
    $batch      = $this->input->post('batch');
    $regulation = $this->input->post('regulation');

    $sems = $this->SMS->get_semesters_from_sublink($cycle, $branch, $batch, $regulation);

    $option = '<option value="">Choose Semester</option>';

    if(!empty($sems)){
        foreach($sems as $row){
            $option .= '<option value="'.$row->sem.'">'.$row->sem.'</option>';
        }
    } else {
        $option .= '<option value="">No semesters found</option>';
    }

    echo $option;
}
   public function get_subjects()
{
    $this->form_validation->set_rules('cycle','Cycle','required');
    $this->form_validation->set_rules('branch','Branch','required');
    $this->form_validation->set_rules('batch','Batch','required');
    $this->form_validation->set_rules('sem','Sem','required');
    $this->form_validation->set_rules('regulation','Regulation','required');

    if ($this->form_validation->run() == FALSE) {
        echo validation_errors();
    } else {

        $cycle      = $this->input->post('cycle');
        $batch      = $this->input->post('batch');
        $branch     = $this->input->post('branch');
        $section    = $this->input->post('section');
        $sem        = $this->input->post('sem');
        $regulation = $this->input->post('regulation');
        $subject_type = $this->input->post('subject_type');

        if($subject_type == 'practical') {
            $res = $this->SMS->get_practical_subjects(
                $cycle, $branch, $batch, $section, $sem, $regulation
            );
        } else {
            $res = $this->GM->get_subjects(
                $cycle, $branch, $batch, $section, $sem
            );
        }

        echo $res;
    }
}

    public function get_practical_schedule_data() {
    $cycle = $this->input->post('cycle');
    $branch = $this->input->post('branch');
    $batch = $this->input->post('batch');
    $sem = $this->input->post('sem');
    $section = $this->input->post('section');
    $subject = $this->input->post('subject'); // This will be like "UCE2711_0" or "UCE2711_1"
    $exam_date = $this->input->post('exam_date');
    
    $data = $this->SMS->get_practical_schedule_details($cycle, $branch, $batch, $sem, $subject, $exam_date, $section);
    
    echo json_encode(['status' => 'success', 'data' => $data]);
}

public function get_student_batches()
{
    $cycle   = $this->input->post('cycle');
    $branch  = $this->input->post('branch');
    $batch   = $this->input->post('batch');
    $sem     = $this->input->post('sem');
    $subject = $this->input->post('subject');
    $num_batches = $this->input->post('num_batches');
    $section = $this->input->post('section');

    try {
        $data = $this->SMS->split_students_into_batches(
            $cycle, $branch, $batch, $sem, $subject, $num_batches, $section
        );

        echo json_encode([
            'status' => 'success',
            'data'   => $data
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
}
   /* public function get_student_batches() {
        $cycle = $this->input->post('cycle');
        $branch = $this->input->post('branch');
        $batch = $this->input->post('batch');
        $sem = $this->input->post('sem');
        $subject = $this->input->post('subject');
        $num_batches = $this->input->post('num_batches');
        $section = $this->input->post('section');

        $result = $this->SMS->split_students_into_batches($cycle, $branch, $batch, $sem, $subject, $num_batches, $section);
        
        echo json_encode(['status' => 'success', 'data' => $result]);
    }*/

    public function get_teaching_staff() {
        $staff = $this->SMS->get_teaching_staff();
        echo json_encode(['status' => 'success', 'data' => $staff]);
    }

/*public function save_practical_schedule()
{
    // Get the data
    $schedule_data_json = $this->input->post('schedule_data');
    
    if (!$schedule_data_json) {
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        return;
    }
    
    $schedule_data = json_decode($schedule_data_json, true);
    
    if (empty($schedule_data)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
        return;
    }

    // CHECK FOR EXISTING SCHEDULE
    $first_data = $schedule_data[0];
    $this->db->where('cycle', $first_data['cycle']);
    $this->db->where('branch', $first_data['branch']);
    $this->db->where('semester', $first_data['semester']);
    $this->db->where('subject', $first_data['subject']);
    $this->db->where('exam_date', $first_data['exam_date']);
    $existing = $this->db->get('practical_schedule')->row();
    
    if ($existing) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Schedule already exists for this subject on this date! (ID: ' . $existing->id . ')'
        ]);
        return;
    }

    $this->db->trans_start();
    $created_by = $this->session->userdata('username') ?? 'system';
    $student_count = 0;
    $saved_id = null;

    foreach ($schedule_data as $data) {
        
        // Set section
        $section = 'SINGLE';
        if (!empty($data['section']) && in_array($data['section'], ['A', 'B', 'C'])) {
            $section = $data['section'];
        }
        
        // Insert main schedule
        $insert_data = [
            'cycle' => $data['cycle'] ?? '',
            'degree' => $data['degree'] ?? '',
            'branch' => $data['branch'] ?? '',
            'semester' => $data['semester'] ?? '',
            'batch' => $data['batch'] ?? '',
            'section' => $section,
            'subject' => $data['subject'] ?? '',
            'exam_date' => $data['exam_date'] ?? '',
            'no_of_batches' => $data['no_of_batches'] ?? 1,
            'skilled_assistant' => $data['skilled_assistant'] ?? '',
            'internal_examiner' => $data['internal_examiner'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $created_by
        ];

        $this->db->insert('practical_schedule', $insert_data);
        $schedule_id = $this->db->insert_id();
        $saved_id = $schedule_id;

        // Insert students from batch_details
        if (isset($data['batch_details']['batches']) && is_array($data['batch_details']['batches'])) {
            foreach ($data['batch_details']['batches'] as $batch) {
                if (isset($batch['students']) && is_array($batch['students'])) {
                    foreach ($batch['students'] as $student) {
                        $student_data = [
                            'schedule_id' => $schedule_id,
                            'batch_no' => $batch['batch_no'] ?? 1,
                            'register_no' => $student['register_no'] ?? '',
                            'student_name' => $student['name'] ?? '',
                            'section' => $student['section'] ?? $section
                        ];
                        
                        $this->db->insert('practical_schedule_students', $student_data);
                        if ($this->db->affected_rows() > 0) {
                            $student_count++;
                        }
                    }
                }
            }
        }
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        $error = $this->db->error();
        echo json_encode([
            'status' => 'error', 
            'message' => 'Database error: ' . ($error['message'] ?? 'Unknown error')
        ]);
    } else {
        echo json_encode([
            'status' => 'success',
            'message' => "Schedule saved successfully with $student_count students",
            'schedule_id' => $saved_id
        ]);
    }
}*/
// Save practical schedule - FIXED VERSION
public function save_practical_schedule() {
    // Get the data
    $schedule_data_json = $this->input->post('schedule_data');
    
    if (!$schedule_data_json) {
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        return;
    }
    
    $schedule_data = json_decode($schedule_data_json, true);
    
    if (empty($schedule_data)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
        return;
    }

    // CHECK FOR EXISTING SCHEDULE
    $first_data = $schedule_data[0];
    $this->db->where('cycle', $first_data['cycle']);
    $this->db->where('branch', $first_data['branch']);
    $this->db->where('semester', $first_data['semester']);
    $this->db->where('subject', $first_data['subject']);
    $this->db->where('exam_date', $first_data['exam_date']);
    $existing = $this->db->get('practical_schedule')->row();
    
    if ($existing) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Schedule already exists for this subject on this date! (ID: ' . $existing->id . ')'
        ]);
        return;
    }

    $this->db->trans_start();
    $created_by = $this->session->userdata('username') ?? 'system';
    $student_count = 0;
    $saved_id = null;
    $inserted_students = []; // Track inserted students to prevent duplicates

    foreach ($schedule_data as $data) {
        
        // Set section
        $section = 'SINGLE';
        if (!empty($data['section']) && in_array($data['section'], ['A', 'B', 'C'])) {
            $section = $data['section'];
        }
        
        // Insert main schedule
        $insert_data = [
            'cycle' => $data['cycle'] ?? '',
            'degree' => $data['degree'] ?? '',
            'branch' => $data['branch'] ?? '',
            'semester' => $data['semester'] ?? '',
            'batch' => $data['batch'] ?? '',
            'section' => $section,
            'subject' => $data['subject'] ?? '',
            'exam_date' => $data['exam_date'] ?? '',
            'no_of_batches' => $data['no_of_batches'] ?? 1,
            'skilled_assistant' => $data['skilled_assistant'] ?? '',
            'internal_examiner' => $data['internal_examiner'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $created_by
        ];

        $this->db->insert('practical_schedule', $insert_data);
        $schedule_id = $this->db->insert_id();
        $saved_id = $schedule_id;

        // Insert students from batch_details - FIXED TO PREVENT DUPLICATES
        if (isset($data['batch_details']['batches']) && is_array($data['batch_details']['batches'])) {
            foreach ($data['batch_details']['batches'] as $batch) {
                if (isset($batch['students']) && is_array($batch['students'])) {
                    
                    // Use a unique key to prevent duplicates
                    $unique_students = [];
                    foreach ($batch['students'] as $student) {
                        $reg_no = $student['register_no'] ?? '';
                        if ($reg_no && !isset($unique_students[$reg_no])) {
                            $unique_students[$reg_no] = $student;
                        }
                    }
                    
                    // Insert only unique students
                    foreach ($unique_students as $reg_no => $student) {
                        // Check if already inserted in this batch
                        $student_key = $reg_no . '_' . $batch['batch_no'];
                        if (isset($inserted_students[$student_key])) {
                            continue; // Skip if already inserted
                        }
                        
                        $student_data = [
                            'schedule_id' => $schedule_id,
                            'batch_no' => $batch['batch_no'] ?? 1,
                            'register_no' => $reg_no,
                            'student_name' => $student['name'] ?? '',
                            'section' => $student['section'] ?? $section
                        ];
                        
                        $this->db->insert('practical_schedule_students', $student_data);
                        if ($this->db->affected_rows() > 0) {
                            $student_count++;
                            $inserted_students[$student_key] = true;
                        }
                    }
                }
            }
        }
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        $error = $this->db->error();
        echo json_encode([
            'status' => 'error', 
            'message' => 'Database error: ' . ($error['message'] ?? 'Unknown error')
        ]);
    } else {
        echo json_encode([
            'status' => 'success',
            'message' => "Schedule saved successfully with $student_count unique students",
            'schedule_id' => $saved_id
        ]);
    }
}
	/*public function get_student_batches() {
    $cycle = $this->input->post('cycle');
    $branch = $this->input->post('branch');
    $batch = $this->input->post('batch');
    $sem = $this->input->post('sem');
    $subject = $this->input->post('subject');
    $num_batches = $this->input->post('num_batches');
    $section = $this->input->post('section');

    // Get students
    $students = $this->SMS->get_students_for_practical($cycle, $branch, $batch, $sem, $subject, $section);
    
    $total_students = count($students);
    $batches = [];

    if ($total_students > 0 && $num_batches > 0) {
        // Split into batches
        $students_per_batch = ceil($total_students / $num_batches);
        
        for ($i = 0; $i < $num_batches; $i++) {
            $batch_students = array_slice($students, $i * $students_per_batch, $students_per_batch);
            
            $batches[] = [
                'batch_no' => $i + 1,
                'student_count' => count($batch_students),
                'students' => $batch_students
            ];
        }
    }

    $result = [
        'total_students' => $total_students,
        'num_batches' => (int)$num_batches,
        'batches' => $batches
    ];
    
    echo json_encode(['status' => 'success', 'data' => $result]);
}*/
  // Get saved student details after submit
    public function get_saved_student_details() {
        $cycle = $this->input->post('cycle');
        $branch = $this->input->post('branch');
        $batch = $this->input->post('batch');
        $sem = $this->input->post('sem');
        $subject = $this->input->post('subject');
        $section = $this->input->post('section');
        $exam_date = $this->input->post('exam_date');
        
        $students = $this->SMS->get_saved_student_details($cycle, $branch, $batch, $sem, $subject, $section, $exam_date);
        
        if ($students) {
            echo json_encode(['status' => 'success', 'data' => $students]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No students found']);
        }
    }
//Hema code end
}