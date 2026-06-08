<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit External Examiners</title>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

  <?php $this->load->view('header'); ?>

  <style>
      .targetbutton {
    background-color: #36454F;
    color: #ffffff;
    width: 200px;
    margin: 20px auto;
    display: block;
    text-align: center;
    padding: 10px;
    border: none;
    border-radius: 5px;
  }

 
  #subjects_table thead th {
    background-color: #007BFF; 
    color: white;
    text-align: center;
    vertical-align: middle;
  }

 
  #subjects_table tbody tr:nth-child(odd) {
    background-color: #f2f2f2;
  }

  #subjects_table tbody tr:nth-child(even) {
    background-color: #ffffff;
  }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

   
    <div class="preloader flex-column justify-content-center align-items-center">
      <img class="animation__shake" src="<?= base_url().'assets/images/ssn_logo2.png' ?>" alt="SSNLogo" height="60" width="60">
    </div>

  
    <?php $this->load->view('topnavbar'); ?>
    <?php $this->load->view('aside'); ?>

   
    <form action="" id="ext_mail_form" class="form-horizontal" role="form">
      <div class="content-wrapper">
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">Edit External Examiners Details</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="<?= base_url().'COPO/dashboard'; ?>">Home</a></li>
                  <li class="breadcrumb-item active">Edit External Examiners </li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Content -->
        <section class="content">
          <div class="container-fluid">
            <div class="card card-success">
              <div class="card-body">
               <div class="row align-items-center">
  <label class="control-label col-lg-1" for="cycle">Cycle</label>
  <div class="col-lg-4">
    <select class="form-control select2" name="cycle" id="cycle">
      <option value="">Select Cycle</option>
    </select>
  </div>
  <div class="col-lg-1 ms-1">
    <button type="submit" id="btnSubmit" class="targetbutton w-100">Search</button>
  </div>
</div>



              </div>
            </div>
<div id="subjects_table_wrapper" style="display: none;">
  <table id="subjects_table" class="table table-bordered">
    <thead>
      <tr>
        <th>SI.No</th>
        <th>Subject Code</th>
        <th>Staff Type</th>
        <th>Name</th>
        <th>Institution</th>
        <th>Designation</th>
        <th>Department</th>
        <th>Address</th>
        <th>Mobile</th>
        <th>Email</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>



            
          </div>
        </section>
      </div>
    </form>
  </div>

  <?php $this->load->view('footer'); ?>

  <script>
$(document).ready(function () {
  
  $.ajax({
    type: 'post',
    url: "<?= base_url().'Admin_second/get_cycle'; ?>",
    dataType: 'html',
    success: function (data) {
      $('#cycle').html(data);
    },
    error: function (data) {
      console.error("Cycle Load Error: ", data.responseText);
    }
  });

  
  function fetchSubjectsByCycle(cycle) {
  if (!cycle) {
    alert('Please select a cycle.');
    return;
  }

  $.ajax({
    type: 'post',
    url: "<?= base_url().'Admin_second/get_subject_table_by_cycle'; ?>",
    data: { cycle: cycle },
    success: function (response) {
      if ($.trim(response) !== '') {
        $('#subjects_table tbody').html(response);
        $('#subjects_table_wrapper').show(); 
       
      } else {
        $('#subjects_table_wrapper').hide(); 
        alert("No data found for selected cycle.");
      }
    },
    error: function (err) {
     
    }
  });
}


  
  $('#cycle').change(function () {
    var selectedCycle = $(this).val();
    fetchSubjectsByCycle(selectedCycle);
  });

  
  $('#ext_mail_form').submit(function (e) {
    e.preventDefault();
    var selectedCycle = $('#cycle').val();
    fetchSubjectsByCycle(selectedCycle);
  });
$(document).on('click', '.save-btn', function () {
  const row = $(this).closest('tr');
  const data = {
    name: row.find('input[name="name"]').val(),
    cycle: $(this).data('cycle'), 
    institution: row.find('input[name="institution"]').val(),
    designation: row.find('input[name="designation"]').val(),
    department: row.find('input[name="department"]').val(),
    address: row.find('input[name="address"]').val(),
    mobile: row.find('input[name="mobile"]').val(),
    email: row.find('input[name="email"]').val(),
  };

  $.ajax({
    url: "<?= base_url('Admin_second/update_examiner_details') ?>",
    type: "POST",
    data: data,
    success: function (response) {
      feedback(1,"Details updated successfully.");
    },
    error: function (xhr) {
      feedback(2,"Error updating details.");
    }
  });
});

});
  </script>
</body>
</html>
