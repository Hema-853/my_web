<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('header'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php $this->load->view('topnavbar'); ?>
<?php $this->load->view('aside'); ?>

<div class="content-wrapper">

<section class="content">
<div class="container-fluid">

<div class="card card-success">
  <div class="card-header">
    <h3 class="card-title">Assigned Staff</h3>
  </div>

  <div class="card-body">

    <!-- FILTER -->
    <div class="row">

      <div class="col-md-3">
        <label>Cycle</label>
        <select id="cycle" class="form-control"></select>
      </div>

      <div class="col-md-3">
        <label>Degree</label>
        <select id="degree" class="form-control"></select>
      </div>

      <div class="col-md-3">
        <label>Branch</label>
        <select id="branch" class="form-control"></select>
      </div>

      <div class="col-md-3">
        <label>Subject (Optional)</label>
        <select id="subjectSelect" class="form-control">
          <option value="">-- All Subjects --</option>
        </select>
      </div>

    </div>

    <hr>

    <!-- TABLE -->
    <div id="tableContainer"></div>

  </div>
</div>

</div>
</section>

</div>
</div>

<?php $this->load->view('footer'); ?>

<script>
$(document).ready(function(){

  // Load cycle
  $.post("<?php echo base_url().'Admin/get_cycle'; ?>", function(data){
    $('#cycle').html(data);
  });

  // Load degree
  $.post("<?php echo base_url().'Admin/get_degree'; ?>", function(data){
    $('#degree').html(data);
  });

  // Degree → Branch
  $('#degree').change(function(){
    $.post("<?php echo base_url().'Admin/get_branch'; ?>",
      {degree: $(this).val()},
      function(data){
        $('#branch').html(data);
      }
    );
  });

  // Branch change → load all
  $('#branch').change(function(){
    loadData('');
  });

  // Subject optional filter
  $('#subjectSelect').change(function(){
    loadData($(this).val());
  });

  // 🔥 LOAD DATA
  function loadData(subcode=''){

    let cycle = $('#cycle').val();
    let degree = $('#degree').val();
    let branch = $('#branch').val();

    if(!cycle || !degree || !branch) return;

    $('#tableContainer').html('Loading...');

    $.post("<?php echo base_url().'Admin_second/get_subjects_by_staff'; ?>",{
      cycle: cycle,
      degree: degree,
      branch: branch,
      subcode: subcode
    }, function(res){

      let data = JSON.parse(res);

      if(data.status === 'error'){
        $('#tableContainer').html('<center>No Data</center>');
        return;
      }

      // Dropdown fill
      if($('#subjectSelect option').length <= 1){
        let opt = '<option value="">-- All Subjects --</option>';
        $.each(data.data, function(i,v){
          opt += `<option value="${v.subcode}">
                    ${v.subcode} - ${v.subject_name}
                  </option>`;
        });
        $('#subjectSelect').html(opt);
      }

      // TABLE
      let html = `
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>SI.NO</th>
            <th>PROGRAM</th>
            <th>BATCH</th>
            <th>REGULATION</th>
            <th>SECTION</th>
            <th>SUBCODE</th>
			<th>SUBJECT NAME</th>  
            <th>SEM</th>
            <th>STAFF ID</th>
            <th>COORDINATOR</th>
          </tr>
        </thead>
        <tbody>
      `;

    let coordinatorMap = {};

$.each(data.data, function(i,row){
  if(row.coordinator == 1){
    coordinatorMap[row.subcode] = true; // only mark existence
  }
});

$.each(data.data, function(i,row){

  let checked = row.coordinator == 1 ? 'checked' : '';

  let disabled = '';

  // 🔥 GLOBAL CONDITION
  if(row.has_coordinator > 0 && row.coordinator != 1){
    disabled = 'disabled';
  }

  html += `
  <tr>
    <td>${i+1}</td>
    <td>${row.program}</td>
    <td>${row.batch}</td>
    <td>${row.regulation}</td>
    <td>${row.section ?? ''}</td>
    <td>${row.subcode}</td>
    <td>${row.subject_name ?? ''}</td>
    <td>${row.sem}</td>
    <td>${row.staffid}</td>

    <td>
      <input type="checkbox" class="coord-toggle"
        data-subcode="${row.subcode}"
        data-program="${row.program}"
        data-batch="${row.batch}"
        data-regulation="${row.regulation}"
        data-section="${row.section ?? ''}"
        data-staffid="${row.staffid}"
        data-sem="${row.sem}"
        ${checked} ${disabled}>
    </td>
  </tr>`;
});

      html += '</tbody></table>';
      $('#tableContainer').html(html);

    });
  }

 $(document).on('change', '.coord-toggle', function(){

  let current = $(this);
  let subcode = current.data('subcode');
  let isChecked = current.is(':checked') ? 1 : 0;

  if(isChecked == 1){

    // 🔥 disable ALL other rows globally
    $('.coord-toggle').each(function(){
      if($(this).data('subcode') == subcode && this !== current[0]){
        $(this).prop('checked', false);
        $(this).prop('disabled', true);
      }
    });

  } else {

    // 🔥 enable all if unchecked
    $('.coord-toggle').each(function(){
      if($(this).data('subcode') == subcode){
        $(this).prop('disabled', false);
      }
    });
  }

  // 🔥 DB UPDATE
  $.post("<?php echo base_url().'Admin_second/update_coordinator'; ?>", {
    program: current.data('program'),
    batch: current.data('batch'),
    regulation: current.data('regulation'),
    section: current.data('section'),
    subcode: subcode,
    staffid: current.data('staffid'),
    sem: current.data('sem'),
    status: isChecked
  });

});// 🔥 Disable others if one coordinator already exists
$('.coord-toggle').each(function(){

  let subcode = $(this).data('subcode');

  if(coordinatorMap[subcode]){
    if(!$(this).is(':checked')){
      $(this).prop('disabled', true);
    }
  }

});


});
</script>

</body>
</html>