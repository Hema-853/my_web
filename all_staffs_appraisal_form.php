<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('header'); ?>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      color: #000 !important;
      background-color: #f8f9fa;
    }

    .form-section {
      padding: 30px 20px;
    }

    .card-title {
      font-size: 1.25rem;
      font-weight: 600;
    }

    select, .btn {
      border-radius: 5px;
    }

    .table td, .table th {
      padding: 0.4rem;
      vertical-align: middle;
    }

    select.form-control {
      text-align: center;
      font-weight: 600;
    }

    .btn-success {
      background-color: #28a745;
      border: none;
    }

    .btn-success:hover {
      background-color: #218838;
    }

    @media (max-width: 768px) {
      .form-inline .form-group {
        width: 100%;
        margin-bottom: 10px;
      }

      #oddSemesterBtn, #evenSemesterBtn {
        width: 100%;
        margin-bottom: 10px;
      }
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="<?php echo base_url().'assets/images/ssn_logo2.png'?>" alt="SSNLogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <?php $this->load->view('topnavbar'); ?>

  <!-- Sidebar -->
  <?php $this->load->view('aside'); ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Appraisal Form</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Appraisal Form</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <section class="content">
      <div class="container-fluid">

        <!-- Appraisal Year Selection -->
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h3 class="card-title">Select Year for Appraisal</h3>
          </div>
          <div class="card-body form-section">
            <form id="appraisalForm" class="form-inline justify-content-center">
              <div class="row w-100">
                <!-- Staff ID -->
                <div class="col-lg-4 col-md-6 mb-2">
                  <label class="control-label mr-2" for="reg_no">Staff ID</label>
                  <input type="text" class="form-control w-100" name="staff_id" id="staff_id" placeholder="Enter Staff ID">
                </div>

                <!-- Year -->
                <div class="col-lg-4 col-md-6 mb-2">
                  <label for="year" class="mr-2 font-weight-bold">Year</label>
                  <select class="form-control w-100" name="year" id="year" required>
                    <option selected disabled>Choose Year</option>
                  </select>
                </div>
<div class="col-lg-1 d-flex align-items-end">
  <button type="submit" class="btn btn-primary w-100">Submit</button>
</div>
</div>
</form>

<!-- Staff Details Card -->
<div class="card border-info mt-4 mx-auto" id="staffDetailsCard" style="display:none; max-width:600px;">
  <div class="card-header bg-info text-white text-center">
    <strong><i class="fas fa-user-tie me-2"></i>Staff Details</strong>
  </div>
  <div class="card-body p-0">
    <table class="table table-bordered m-0">
      <tr>
        <th style="width: 30%;">Employee Name</th>
        <td id="emp_name"></td>
      </tr>
      <tr>
        <th>Employee ID</th>
        <td id="emp_id"></td>
      </tr>
      <tr>
        <th>Designation</th>
        <td id="emp_designation"></td>
      </tr>
      <tr>
        <th>Department</th>
        <td id="emp_department"></td>
      </tr>
      <tr>
        <th>Email ID</th>
        <td id="emp_email"></td>
      </tr>
    </table>
  </div>
</div>

<!-- Part A Section -->
<div id="partASection" style="display:none;" class="mt-4">
  <h4 class="font-weight-bold mb-3 text-center">Part A: Teaching Related Activities</h4>

  <!-- Semester Buttons -->
  <div class="d-flex justify-content-center gap-3 mb-3">
    <button type="button" id="oddSemesterBtn" class="btn btn-primary">
      <i class="fas fa-book-open me-2"></i>Odd Semester
    </button>
    <button type="button" id="evenSemesterBtn" class="btn btn-primary">
      <i class="fas fa-book me-2"></i>Even Semester
    </button>
  </div>
</div>

<!-- Semester Data -->
<div id="appraisalResult" class="mt-4"></div>

<!-- Part B Section -->
<div id="partBSection" style="display:none;" class="text-center mt-4">
  <h4 class="font-weight-bold mb-3">Part B: Research Related Activities</h4>
  <button type="button" id="open" class="btn btn-primary">
    <i class="fas fa-folder-open me-2"></i>Open
  </button>
  <div id="researchGuidanceContent" class="mt-4"></div>
</div>
<div id="partCSection" class="text-center mt-4" style="display:none;">
  <h4 class="font-weight-bold mb-3">Part C: Activities relating to institution building</h4>
  <button type="button" id="openc" class="btn btn-primary">
    <i class="fas fa-edit me-2"></i>Open
  </button>

</div>
<div id="partDSection" class="text-center mt-4" style="display:none;">
    <h4 class="font-weight-bold mb-3">Part D: Student Feedback</h4>


    <button type="button" id="opend" class="btn btn-primary mt-2">
        <i class="fas fa-chart-bar me-2"></i>Open
    </button>

    <div id="semesterButtons" class="form-group col-md-5 mx-auto text-center mt-3" style="display:none;">
        <button type="button" id="odd" class="btn btn-outline-primary me-2">ODD Semester</button>
        <button type="button" id="even" class="btn btn-outline-success">EVEN Semester</button>
    </div>
<table id="feedbackTable" class="table" style="display:none;">
  <thead>
    <tr>
      <th>Subject Code</th>
      <th>Score</th>
    </tr>
  </thead>
  <tbody>
    <!-- Rows get appended here -->
  </tbody>
</table>

</div>
<input type="hidden" id="selectedYear" />



</div>
</section>
</div>

<!-- Footer -->
<?php $this->load->view('footer'); ?>

                

   
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

  // Load years dynamically
  $.ajax({
    url: '<?php echo base_url("Staff_second/getappraisal_form"); ?>',
    type: 'GET',
    dataType: 'json',
    success: function (data) {
      let yearSelect = $('#year');
      yearSelect.empty().append('<option selected disabled>Choose Year</option>');
      $.each(data, function (index, value) {
        yearSelect.append('<option value="' + value + '">' + value + '</option>');
      });
    },
    error: function(xhr) {
      console.log("AJAX Error:", xhr.responseText);
    }
  });

  // Submit form to get staff details
  // Submit form to get staff details
$('#appraisalForm').on('submit', function (e) {
    e.preventDefault();

    let staffId = $('#staff_id').val().trim();
    let year = $('#year').val();

    if (!staffId || !year) {
        alert('Please enter Staff ID and select Year.');
        return;
    }

    // ✅ Reset previous data
    $('#emp_name, #emp_id, #emp_designation, #emp_department, #emp_email').text('');
    $('#appraisalResult').empty();
    $('#researchGuidanceContent').empty();
    $('#feedbackTable tbody').empty();
    $('#semesterButtons').hide();
    $('#feedbackTable').hide();

    // Hide all sections initially
    $('#staffDetailsCard, #partASection, #partBSection, #partCSection, #partDSection').hide();

    $.ajax({
        url: '<?php echo base_url("Admin_second/get_staff_details"); ?>',
        type: 'GET',
        data: { staff_id: staffId },
        dataType: 'json',
        success: function (staff) {
            if (staff) {
                $('#emp_name').text(staff.name);
                $('#emp_id').text(staff.staffid);
                $('#emp_designation').text(staff.designation);
                $('#emp_department').text(staff.department);
                $('#emp_email').text(staff.email);

               
                $('#staffDetailsCard').show();
                $('#partASection').show();
                $('#partBSection').show();
                $('#partCSection').show();
                $('#partDSection').show();
            } else {
                alert('Staff details not found.');
            }
        },
        error: function (xhr) {
            console.log("Staff details fetch error:", xhr.responseText);
        }
    });
});


  // Semester button click
 $('#oddSemesterBtn, #evenSemesterBtn').on('click', function () {
    let semesterType = $(this).attr('id') === 'oddSemesterBtn' ? 'odd' : 'even';
    let staffId = $('#staff_id').val().trim();
    let year = $('#year').val();

    if (!staffId || !year) {
        alert("Please select Staff ID and Year first.");
        return;
    }

    $.ajax({
        url: '<?php echo base_url("Admin_second/get_teaching_load_data"); ?>',
        type: 'GET',
        data: { year: year, staff_id: staffId, semester_type: semesterType },
        dataType: 'json',
        success: function (res) {
            if (res.status) {
                $('#appraisalResult').html(res.data);
            } else {
                $('#appraisalResult').html('<p>No teaching load found.</p>');
            }
        },
        error: function(xhr) {
            console.log("Error fetching teaching load:", xhr.responseText);
        }
    });
});
$('#open').click(function () {
  var selectedYear = $('#year').val();
  var staffId = $('#staff_id').val();

  if (!staffId || !selectedYear) {
    Swal.fire({
      icon: 'warning',
      title: 'Required Fields',
      text: 'Please select Staff ID and Year first.',
      confirmButtonColor: '#ffc107'
    });
    return;
  }

  $.ajax({
    url: '<?php echo base_url("Admin_second/get_research_guidance"); ?>',
    type: 'GET',
    data: { year: selectedYear, staff_id: staffId },
    beforeSend: function () {
      Swal.fire({
        title: 'Processing',
        text: 'Loading research guidance...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
      });
    },
    success: function (response) {
      Swal.close();
      $('#researchGuidanceContent').html(response);
    },
    error: function (xhr) {
      Swal.close();
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Failed to load research guidance: ' + xhr.statusText,
        confirmButtonColor: '#d33'
      });
      console.error(xhr.responseText);
    }
  });
});
$('#openc').click(function () {
    let selectedYear = $('#year').val();
    let staffId = $('#staff_id').val().trim();

    if (!selectedYear) {
        Swal.fire({
            icon: 'warning',
            title: 'Year Required',
            text: 'Please select a year.',
            confirmButtonColor: '#ffc107'
        });
        return;
    }

    if (!staffId) {
        Swal.fire({
            icon: 'warning',
            title: 'Staff ID Required',
            text: 'Please enter a Staff ID first.',
            confirmButtonColor: '#ffc107'
        });
        return;
    }

    $.ajax({
        url: '<?= base_url("Admin_second/get_partc_content") ?>',
        type: 'POST',
        data: { 
            staff_id: staffId,
            year: selectedYear
        },
        beforeSend: function () {
            Swal.fire({
                title: 'Processing',
                text: 'Loading Part C content...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
        },
        success: function (response) {
            Swal.close();
            $('#partCSection').html(response).show(); // Show Part C content
        },
        error: function (xhr) {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load Part C: ' + xhr.statusText,
                confirmButtonColor: '#d33'
            });
            console.error(xhr.responseText);
        }
    });
});
$('#odd, #even').click(function() {
    let year = $('#selectedYear').val();
    let semester_type = $(this).attr('id') === 'odd' ? 'odd' : 'even';
    let staffId = $('#staff_id').val().trim();

    if (!staffId) {
        alert('Please enter Staff ID first.');
        return;
    }

    $('#selectedSemester').val(semester_type);

    // Change colors based on semester type
    if (semester_type === 'odd') {
        $('#feedbackCard, #previousFeedbackCard').css('background-color', '#f5f0e1');
        $('#feedbackTable thead th:first, #previousFeedbackTable thead th:first').css('background-color', '#ffe0e0');
        $('#feedbackTable thead th:last, #previousFeedbackTable thead th:last').css('background-color', '#e0f7fa');
    } else {
        $('#feedbackCard, #previousFeedbackCard').css('background-color', '#e1f5fe');
        $('#feedbackTable thead th:first, #previousFeedbackTable thead th:first').css('background-color', '#d0e6ff');
        $('#feedbackTable thead th:last, #previousFeedbackTable thead th:last').css('background-color', '#fff5d1');
    }

    // Fetch feedback data filtered by staff_id, year, semester_type
    $.ajax({
        url: '<?php echo base_url("Admin_second/d_student_feedback"); ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            year: year,
            semester_type: semester_type,
            staff_id: staffId
        },
        success: function(response) {
            let tbody = $('#feedbackTable tbody');
            tbody.empty();

            if (response.status && response.data.length > 0) {
                response.data.forEach(feedback => {
                    // Use display_code if available, otherwise use subject_code
                    let subjectDisplay = feedback.display_code || feedback.subject_code;
                    
                    tbody.append(`
                        <tr>
                            <td>${subjectDisplay}</td>
                            <td>
                                <input type="number" 
                                       name="score_${feedback.subject_code}" 
                                       value="${feedback.score}" 
                                       step="0.01" 
                                       min="0" 
                                       max="100" 
                                       required 
                                       class="form-control">
                            </td>
                        </tr>
                    `);
                });
                $('#feedbackCard').show();
                $('#feedbackTable').show();
            } else {
                $('#feedbackCard').hide();
                $('#feedbackTable').hide();
                alert('No feedback data found for selected year and semester');
            }
        },
        error: function() {
            alert('Error fetching feedback data');
        }
    });
});

// Keep the existing open button code
$('#opend').click(function() {
    let year = $('#year').val();
    if (!year) {
        alert('Please select year');
        return;
    }
    let staffId = $('#staff_id').val().trim();

    $('#selectedYear').val(year);
    $('#semesterButtons').show();
    $('#feedbackCard').hide();
    $('#feedbackTable').hide();   
});

});
</script>

</body>
</html>
