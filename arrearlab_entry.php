<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('header'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.css">
    <link href="<?php echo base_url('assets/css/slimselect.min.css')?>" rel="stylesheet">
    <style>
        input, select, textarea { color:#000 !important; }
        .table td, .table th { padding: 0.15rem; vertical-align: top; border-top: 1px solid #e3e6f0; }
        .table-hover tbody tr:hover td, .table-hover tbody tr:hover th { background-color:#1cb394 !important; color:white !important; }
        .table-hover tbody tr:hover { font-weight: 700 !important; }

        
        #subject, #faculty {
            width: 200px;
            height: 35px;
            font-size: 16px;
        }
		.ss-main .ss-single-selected {
    color: #000 !important; 
}

    .form-group {
        margin-bottom: 15px;
    }
    #arrear_table_container {
        margin-top: 15px; 
    }
    .table {
        width: 100%;
    }
    #submit_container {
        margin-top: 20px; 
        text-align: center;
    }
	#submit_faculty {
    display: block;
    width: 150px; 
    margin: 10px auto;
}
/* Increase Select2 height */
.select2-container--default .select2-selection--single {
    height: 40px !important;
    padding: 5px 10px;
    font-size: 16px;
    line-height: 28px;
}

/* Vertically center the selected option text */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
}


.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 38px !important;
}




    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php $this->load->view('topnavbar'); ?>
    <?php $this->load->view('aside'); ?>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Arrear Lab Faculty Entry</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
                            <li class="breadcrumb-item active">Lab Faculty Entry</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
  <section class="content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card card-info">
          <div class="card-header">
            <h3 class="card-title">Entry</h3>
          </div>

          <div class="card-body">
            <form id="arrear_lab_entry">
              
              <!-- Choose Cycle -->
              <div class="form-group row mb-3">
                <label for="cycle" class="col-sm-3 col-form-label">Choose Cycle</label>
                <div class="col-sm-5">
                  <select class="form-control" name="cycle" id="cycle"></select>
                </div>
              </div>

              <!-- Type -->
              <div class="form-group row mb-3">
                <label for="type" class="col-sm-3 col-form-label">Type</label>
                <div class="col-sm-5">
                  <select class="form-control" name="type" id="type">
                    <option value="">Select</option>
                    <option value="Lab">Lab</option>
                    <option value="Project">Project</option>
                    <option value="TCPC">TCPC</option>
                  </select>
                </div>
              </div>

              <!-- Subject -->
              <div class="form-group row mb-3">
                <label for="subject" class="col-sm-3 col-form-label">Subject Code</label>
                <div class="col-sm-5">
                  <select class="form-control" name="subject" id="subject" required></select>
                </div>
              </div>

              <!-- Faculty -->
              <div class="form-group row mb-3">
                <label for="faculty" class="col-sm-3 col-form-label">Faculty</label>
                <div class="col-sm-5">
                  <select class="form-control" name="faculty" id="faculty"></select>
                </div>
              </div>

              <!-- Table & Submit -->
              <div id="arrear_table_container" class="table-responsive mb-4"></div>

              <div class="text-center">
                <button type="button" id="submit_faculty" class="btn btn-success px-4">Submit</button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

    </div>
</div>
<?php $this->load->view('footer'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slim-select@1.27.0/dist/slimselect.min.js"></script>


<script>
 
$(document).ready(function() {
  $('#subject').select2({ width: '250px', placeholder: 'Search Subject Code' });
$('#faculty').select2({ width: '250px', placeholder: 'Search Faculty' });
    $.ajax({
      type: 'post',
      url: "<?php echo base_url().'Staff/get_cycle'; ?>",
      dataType: 'html',
      success: function(data){
          $('#cycle').html(data);
      },
      error: function(data) {
        console.log(data.responseText);
      }
    });

     $('#type, #cycle').change(function() {
    var type = $('#type').val();
    var cycle = $('#cycle').val();

    if (type !== '' && cycle !== '') {
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Admin_second/get_subjects_by_type'); ?>",
        data: { type: type, cycle: cycle },
        success: function(response) {
          $('#subject').html(response);
          new SlimSelect({ select: '#subject', search: true });
        }
      });
    } else {
      $('#subject').html('<option value="">Select Subject</option>');
    }
  });

    $.ajax({
        type: "POST",
        url: "<?php echo base_url('Admin_second/get_faculty_list'); ?>",
        success: function(response) {
            $('#faculty').html(response);
            new SlimSelect({ select: '#faculty', search: true });
        }
    });
    $('#subject').change(function() {
        var subject_code = $(this).val();
        if (subject_code !== '') {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('Admin_second/get_arrear_students_by_subject'); ?>",
                data: { subject_code: subject_code, cycle: $('#cycle').val() },

                dataType: 'json',
                success: function(response) {
                    let tableHtml = '';
                    if (response.length > 0) {
                        tableHtml += `
                        <div class="table-responsive" style="margin-top: 15px;">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-dark">
                                   
    <tr>
        <th style="width: 5%; text-align: center;"><input type="checkbox" id="select_all"></th>
        <th style="width: 5%;">S.No</th>
        <th style="width: 10%;">Register No</th>
        <th style="width: 20%;">Student Name</th>
        <th style="width: 15%;">Department</th>
        <th style="width: 10%;">Subject Code</th>
        <th style="width: 25%;">Subject Name</th>
        <th style="width: 20%;">Faculty Name</th>
          <th style="width: 20%;">Change Faculty</th>
    </tr>
</thead>

                               
                                <tbody>`;

                        $.each(response, function(index, student) {
  const isAssigned = student.assigned;
  const disabledAttr = isAssigned ? 'disabled' : '';
  const facultyText = isAssigned ? student.assigned_staff : '-';
  const changeBtn = isAssigned ? 
    `<button class="btn btn-warning btn-sm change-faculty" data-reg="${student.register_no}" data-sub="${subject_code}">
       Change Faculty
     </button>` : '';

  tableHtml += `
    <tr>
      <td style="text-align:center;">
        <input type="checkbox" class="student_checkbox" value="${student.register_no}" ${disabledAttr}>
      </td>
      <td>${index + 1}</td>
      <td>${student.register_no}</td>
      <td>${student.name}</td>
      <td>${student.department_name || 'N/A'}</td>
      <td>${subject_code}</td>
      <td>${student.subject_name || 'Not Available'}</td>
      <td class="faculty_name_column">${facultyText}</td>
      <td>${changeBtn}</td>
    </tr>`;
});



                        tableHtml += `</tbody></table></div>`;
                    } else {
                        tableHtml = '<p class="text-danger">No arrear students found for this subject.</p>';
                    }

                    $('#arrear_table_container').html(tableHtml);
                    $('#arrear_table_container').after($('#submit_faculty').parent());

                    
                   $('#select_all').click(function() {
    $('.student_checkbox:not(:disabled)').prop('checked', this.checked).trigger('change');
});


                    
                   $('.student_checkbox').change(function() {
    if ($(this).is(":disabled")) return; // Skip assigned students

    let facultyName = $("#faculty option:selected").text();
    if ($(this).is(":checked")) {
        $(this).closest('tr').find('.faculty_name_column').text(facultyName);
    } else {
        $(this).closest('tr').find('.faculty_name_column').text('-');
    }
});


                    
                   $('#faculty').change(function() {
    let facultyName = $("#faculty option:selected").text();
    $('.student_checkbox:checked').each(function() {
        if ($(this).is(":disabled")) return;
        $(this).closest('tr').find('.faculty_name_column').text(facultyName);
    });
});

                },
                error: function(xhr) { console.log("Error fetching arrear list:", xhr.responseText); }
            });
        } else {
            $('#arrear_table_container').html('');
        }
    });

   
    $('#submit_faculty').click(function() {
  var selectedStudents = [];
  $('.student_checkbox:checked').each(function() {
    selectedStudents.push($(this).val());
  });

  var faculty_id = $('#faculty').val();
  var subject_code = $('#subject').val();
  var cycle = $('#cycle').val();

  if (selectedStudents.length === 0 || faculty_id === '') {
    feedback(2, 'Please select students and faculty.');
    return;
  }

  $.ajax({
    type: "POST",
    url: "<?php echo base_url('Admin_second/save_faculty_entry'); ?>",
    data: { 
      students: selectedStudents, 
      faculty_id: faculty_id, 
      subject_code: subject_code, 
      cycle: cycle 
    },
    success: function(response) {
      feedback(1, "Faculty assignment saved successfully!");
      $('#subject').trigger('change'); // reload table after success
    },
    error: function(xhr) {
      console.log("Error submitting faculty entry:", xhr.responseText);
    }
  });
});

    $(document).on('click', '.change-faculty', function(e) {
  e.preventDefault(); // Stop page refresh

  const $row = $(this).closest('tr');
  const regNo = $(this).data('reg');
  const subjectCode = $(this).data('sub');

  // Enable this student's checkbox (allow reassign)
  const $checkbox = $row.find('.student_checkbox');
  $checkbox.prop('disabled', false).prop('checked', true);

  // Highlight the row for clarity
  $row.addClass('table-warning');

  // Update faculty name column immediately
  const facultyName = $("#faculty option:selected").text();
  if (facultyName !== 'Select Faculty') {
    $row.find('.faculty_name_column').text(facultyName);
  } else {
    $row.find('.faculty_name_column').text('-');
  }

  // Disable the "Change Faculty" button to prevent multiple clicks
  $(this).prop('disabled', true).text('Ready to Submit');
});

    $(document).on('click', '.change-faculty', function(e) {
  e.preventDefault(); // 🛑 stop form submission or page reload

  const regNo = $(this).data('reg');
  const subjectCode = $(this).data('sub');
  const facultyId = $('#faculty').val();
  const facultyName = $("#faculty option:selected").text();
  const cycle = $('#cycle').val();

  if (facultyId === '') {
    feedback(2, 'Please select a new faculty before changing.');
    return;
  }

  Swal.fire({
    title: "Change Faculty?",
    text: "This student is already assigned for this cycle. Do you want to reassign?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, Change",
    cancelButtonText: "Cancel"
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('Admin_second/change_faculty_assignment'); ?>",
        data: {
          register_no: regNo,
          subject_code: subjectCode,
          faculty_id: facultyId,
          cycle: cycle
        },
      
         success: function(response) {
  feedback(1, "Faculty changed successfully!");

  // ✅ Update only this row visually, no full refresh
  const $row = $(`button.change-faculty[data-reg="${regNo}"][data-sub="${subjectCode}"]`).closest('tr');
  const newFacultyName = $("#faculty option:selected").text();

  // Update the faculty name in the table
  $row.find('.faculty_name_column').text(`${facultyId} - ${newFacultyName}`);

  // Disable checkbox again (already assigned)
  $row.find('.student_checkbox').prop('disabled', true).prop('checked', false);

  // Re-enable the Change button, update its label
  const $btn = $row.find('.change-faculty');
  $btn.prop('disabled', false).text('Change Faculty');

  // Remove highlight
  $row.removeClass('table-warning');
},

        
        error: function(xhr) {
          console.log("Error changing faculty:", xhr.responseText);
        }
      });
    }
  });
});


});


</script>
</body>
</html>
