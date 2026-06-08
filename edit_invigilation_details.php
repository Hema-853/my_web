<!DOCTYPE html>
<html lang="en">
<head>
      <?php $this->load->view('header'); ?>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.css">
      <link href="<?php echo base_url('assets/css/slimselect.min.css')?>" rel="stylesheet">
    <style>
    input, optgroup, select, textarea {
       color:#000 !important;
     }
     .table td, .table th {
     padding: 0.15rem;
     vertical-align: top;
     border-top: 1px solid #e3e6f0;
     }
        a:hover{
     text-decoration: none;
    }
    .table {
        table-layout:fixed;
    }
    #slist td {
        padding: 0.5rem !important;
    }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    input[type=number] {
      -moz-appearance: textfield;
    }
    .disable{
    cursor: not-allowed;
    }
    .sorting, .sorting_asc, .sorting_desc {
        background : none;
    }
    .table-hover tbody tr:hover td, .table-hover tbody tr:hover th {
     background-color:#1cb394 !important;
     color:white !important;
   }
    .table-hover tbody tr:hover {
        color: #ffffff !important;
        font-weight: 700 !important;
    }
    /* .table-bordered td:nth-child(3){
       text-align: left !important;
    } */
    input[type="checkbox"] {
      width: 1.0rem;
      height: 1.0rem;
      accent-color: green;
    }
    #ifr{
       max-width: 2480px;
       width:100%;
     }
     #ifr td{
       width: auto;
       overflow: hidden;
       word-wrap: break-word;
     }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
      <img id="myim" src="<?php echo base_url().'assets/images/logo.png'?>" alt="AdminLTELogo" height="45" width="90">
  </div>
  <!-- Navbar -->
  <?php $this->load->view('topnavbar'); ?>
  <!-- /.navbar -->
  <!-- Main Sidebar Container -->
  <?php $this->load->view('aside'); ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Invigilation Details</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Invigilation Details</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
                    <form class="form-horizontal" id="seating">
                    <div class="row">
                    <div class="col-md-12">
                      <div class="card card-primary">
                        <div class="card-header">
                          <h3 class="card-title"> Menu</h3>
                        </div>
                        <div class="card-body">
                    <div class="row">
                      <!-- <label class="control-label col-md-1" for="startdate">Cycle</label> -->
                      <div class="col-md-1">
                           <select class="form-control input-sm" name="cycle" id="cycle">
                            <option value="null">Select Cycle</option>
                           </select>
                      </div>
                     <!-- <label class="control-label col-md-1" for="startdate">Exam Date</label> -->
                     <div class="col-md-1">
                         <input class="datepicker form-control" id="examdate" name="examdate" type="text"  autocomplete="off" placeholder="Exam Date">
                     </div>
                     <div class="col-md-1">
                       <select name="session" id="session" class="mdb-select md-form  form-control">
                          <option value=''>Session</option>
                          <option value="FN">FN</option>
                          <option value="AN">AN</option>
                          </select>
                     </div>
                      <label class="control-label col-md-1" for="staff">Staff</label>
                     <div class="col-md-2">
                       <select name="staff" id="staff" class="mdb-select md-form" multiple>
                        </select>
                       </div>
                       <!-- <label class="control-label col-md-1" for="duty">Staff</label> -->
                      <div class="col-md-2">
                        <select name="duty" id="duty" class="form-control">
                          <option value=''>Select Duty</option>
                          <option value="1">Cheif Superintendent</option>
                          <option value="2">College Representative</option>
                          <option value="3">Squad</option>
                          <option value="5">COE Office Duty</option>
                          <option value="4">Hall Superintendent</option>
                            <option value="6">COE Office Duty & Squad</option>
                         </select>
                        </div>
                       <label class="control-label col-md-1 block d-none" for="block">Block and Room</label>
                      <div class="col-md-2 block d-none">
                        <select name="block" id="block" class="form-control">
                         </select>
                        </div>
                         <input type="hidden" name="selected" id="selected">
                      <div class="col-md-1">
                        <button type="button" class="btn btn-danger iv" name="button">Submit</button>
                      </div>
                      </div>
                       </div>
                     <div class="row text-center text-danger">
                       <div class="col-md-12">
                         <?php echo validation_errors(); ?>
                       </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                    <table id="ivdetails" class="table table-bordered table-condensed table-hover d-none" style="width:100%;padding:8px;font-size:14px"></table>
                  </div>
                  </div>
               </div>
              </div><br><br>
            </form>
      </div><br>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
</div><!--wrapper -->
<?php $this->load->view('footer'); ?>
    <script src="<?php echo base_url(); ?>assets/js/slimselect.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
  <script>
    $(document).ready(function(){
      jQuery(function($) {
             $('.invigilation').addClass('active');
             $('.seating_invigilation').addClass('active');
           });
      $(function () {
    $('.datepicker').datepicker({
        format: 'dd-M-yyyy'
      });
  });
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
    $("#cycle").on('change', function(){
   reset(1);
    });
    $("#examdate").on('change', function(){
   reset(2);
    });
  $("#session").on('change', function(){
    reset(3);
    var examdate=$('#examdate').val();
    var session=$('#session').val();
    var cycle=$('#cycle').val();
    $.ajax({
      type:'POST',
        data:{"examdate":examdate,"session":session,"cycle":cycle},
      url:"<?php echo base_url().'Admin/get_iv_rooms'; ?>",
      dataType: 'html',
      success:function(data) {
        $("#block").html(data);
      }
     });
     $.ajax({
       type:'POST',
       url:"<?php echo base_url().'Admin/get_staff_iv'; ?>",
       dataType: 'html',
       success:function(data) {
         $("#staff").html(data);
       }
     });
     $.ajax({
       type:'POST',
       data:{"examdate":examdate,"session":session,"cycle":cycle},
       url:"<?php echo base_url().'Admin/get_iv_details'; ?>",
       dataType: 'json',
       success:function(data) {
         $('#ivdetails').removeClass('d-none');
         $('#ivdetails').html('');
          if(data.result==true)
          {
            $('#ivdetails').html(data.table);
          toastr.success(data.msg,{timeOut: 5000})
         }
       },
       error:function(data){
        toastr.error(data.message,{timeOut: 3000})
       },
     });
    });
      $("#duty").on('change', function(){
         var duty=$(this).val();
         if(duty==4){
          $('.block').removeClass('d-none');
         }else{
          $('.block').addClass('d-none');
         }
       });
  new SlimSelect({
    select: '#staff',
  placeholder : 'Select staff',
    onChange: (info) => {
    var sub = [];
    var tot=0;
    for(var i=0;i<info.length;i++){
      sub.push(info[i].value);
    }
    document.getElementById("selected").value =  sub;
    }
});
$(".iv").on('click',function(){
  var roomid=$('#block').val();
  var staff=$('#selected').val();
  var examdate=$('#examdate').val();
  var session=$('#session').val();
  var duty=$('#duty').val();
  var cycle=$('#cycle').val();
  if(staff ==''|| examdate=='' || session=='' || cycle==''  || duty==''){
  }else{
    var txt="Do you want to CONFIRM?";
    var btn="Yes, Confirm!";
  swal({
     title: "Are you sure?",
      text: txt,
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: btn,
      closeOnConfirm: true
      }, function(){
    $.ajax({
         type:'POST',
      data:{"roomid":roomid,"staffid":staff,"duty":duty,"examdate":examdate,"session":session,"cycle":cycle},
       url:'<?php echo base_url().'Admin/add_iv_details'; ?>',
       dataType:'json',
       success:function(data){
         $('#ivdetails').removeClass('d-none');
         $('#ivdetails').html('');
          if(data.result==true)
          {
            $('#ivdetails').html(data.table);
          toastr.success(data.msg,{timeOut: 5000})
         }
       },
       error:function(data){
        toastr.error(data.message,{timeOut: 3000})
       },
     complete: function() {
       swal.close();
     }
     });
});
}
});
$(document).on("click",".deliv",function(e) {
e.preventDefault();
var examdate=$('#examdate').val();
var session=$('#session').val();
var cycle=$('#cycle').val();
var staff=$(this).attr('data-staffid');
  if(staff ==''|| examdate=='' || session=='' || cycle==''){
  }else{
    var txt="Do you want to Delete?";
    var btn="Yes, Delete!";
  swal({
     title: "Are you sure?",
      text: txt,
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: btn,
      closeOnConfirm: true
      }, function(){
    $.ajax({
         type:'POST',
      data:{"staffid":staff,"examdate":examdate,"session":session,"cycle":cycle},
       url:'<?php echo base_url().'Admin/delete_iv_details'; ?>',
       dataType:'json',
       success:function(data){
         $('#ivdetails').removeClass('d-none');
         $('#ivdetails').html('');
          if(data.result==true)
          {
            $('#ivdetails').html(data.table);
          toastr.success(data.msg,{timeOut: 5000})
         }
       },
       error:function(data){
        toastr.error(data.message,{timeOut: 3000})
       },
     complete: function() {
       swal.close();
     }
     });
});
}
});
 function reset(code){
   switch(code)
   {
       case 1:$('#examdate').val('');$("#session").val($("#session option:first").val());$('#staff').html('');$('#duty').val($("#duty option:first").val());$('#block').html('');$('#ivdetails').addClass('d-none');break;
        case 2:$("#session").val($("#session option:first").val());$('#staff').html('');$('#duty').val($("#duty option:first").val());$('#block').html('');$('#ivdetails').addClass('d-none');break;
          case 3:$('#staff').html('');$('#duty').val($("#duty option:first").val());$('#block').html('');$('#ivdetails').addClass('d-none');break;
            case 4:$('#staff').html('');$('#duty').val($("#duty option:first").val());$('#ivdetails').addClass('d-none');break;
   }
 }
  });
  </script>
</body>
</html>
