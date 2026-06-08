<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('header'); ?>
      <link href="<?php echo base_url('assets/css/slimselect.min.css')?>" rel="stylesheet">
    <style>

     @media only screen and (max-width: 1300px) {
      .KS {
        width: 70%;
      }
      .input,#totatt {
      width: 70%;
      }
    }
    @media only screen and (min-width: 1301px) {
      .KS {
       width: 35px;
      }
      .input,#totatt {
          width: 100%;
      }
    }
        a:hover{
     text-decoration: none;
    }
    .table {
        table-layout:fixed;
        color:#000000 !important;
        font-weight: 600 !important;
    }
    .cell-9,.cell-14,.cell-48 {
    color: #000000 !important;
}
    #slist td {
        padding: 0.5rem !important;
    }
    .input {
      color: #040000 !important;
      text-align: center;
      font-weight: 700;;
      border:0.5px;
      cursor: pointer;
    }
    .KS {
    margin-left: -16px !important;
    vertical-align: middle;
    text-align-last:left;
    height: 25px;
    border-radius: 5px;
    -webkit-appearance: none;
     -moz-appearance: none;
      cursor: pointer;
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
     color: #ffffff !important;
    }
    .table-hover tbody tr:hover {
       color: #ffffff !important;
       /*font-weight: 600 !important;*/
    }
    /* .table-bordered td:nth-child(3){
       text-align: left !important;
    } */
    .table-bordered tbody td {
       border: 1px solid #d3d3d3 !important;
}
table thead {
  position: -webkit-sticky !important;
  position: sticky !important;
  top: 0 !important;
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
            <h1 class="m-0">Delete Course Registration <span style="color: red;font-size: 20px;"><i>- before generating registration id</i></span></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Delete Student Course Registration</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title">Delete Student Course Registration</h3>
              </div>
              <div class="card-body">
                      <form  id="mentorreport" class="needs-validation form-horizontal" role="form">
                     <div class="row">

                     <label class="control-label col-lg-1" for="degree">Degree</label>
                        <div class="col-lg-2">
                          <select class="form-control input-sm" name="degree" id="degree">
                            <option value="">Choose Degree</option>
                            <option value="UG">B.E./B.Tech.</option>
                            <option value="PG">M.E./M.Tech.</option>
                            <option value="MBA">M.B.A.</option>
                            <option value="INT">M.Tech. CSE(5 Years Integrated)</option>
                          </select>
                        </div>

                           <label class="control-label col-lg-1" for="Batch">Batch</label>
                              <div class="col-lg-2">
                                <select class="form-control input-sm" name="batch" id="batch">
                                </select>
                              </div>
                              <label class="control-label col-lg-1" for="regno">Register Nos.</label>
                                 <div class="col-lg-2">
                                   <select name="regno[]" id="regno">
                                   </select>
                                 </div>

                                 <label class="control-label col-lg-1" for="Semester">Semester</label>
                                    <div class="col-lg-1">
                                      <select class="form-control input-sm" name="semester" id="semester">
                                      <option value="">Choose Semester</option>
                                      <option value=1>1</option>
                                      <option value=2>2</option>
                                      <option value=3>3</option>
                                      <option value=4>4</option>
                                      <option value=5 class="ug d-none">5</option>
                                      <option value=6 class="ug d-none">6</option>
                                      <option value=7 class="ug d-none">7</option>
                                      <option value=8 class="ug d-none">8</option>
                                      <option value=9 class="int d-none">9</option>
                                      <option value=10 class="int d-none">10</option>
                                      </select>
                                    </div>
                                 <div class="col-lg-1">
                                   <button type="button" class="btn btn-success btn-sm btn-block float-right submit" name="button">Submit</button>
                                 </div>
                      </div>

                   </form>
                 </div>
                  </div>
              </div>
              </div><br>
              <div class="row">
              <div class="offset-md-3 col-md-6">
                <table id="mreport" class="table table-bordered table-condensed table-hover" style="width:auto;padding:0px;font-size:14px">
                </table>
              </div><br>

            </div>

     </div><!-- /.container-fluid -->
   </section>
   <!-- /.content -->
 </div>
 <!-- /.content-wrapper -->
 </div><!--wrapper -->
<?php $this->load->view('footer'); ?>
  <script src="<?php echo base_url(); ?>assets/js/slimselect.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {


  jQuery(function($) {
         $('.mentorlink').addClass('active');
       });


$("#degree").change(function(){
 // reset(1);
  var degree=$(this).val();

  $.ajax({
    type: 'post',
    url: "<?php echo base_url().'Staff/get_batch'; ?>",
    data:{'degree':degree},
    dataType: 'html',
    success: function(data){
        $('#batch').html(data);

        if(degree == 'UG') { $('.ug').removeClass('d-none'); }
        else if(degree == 'PG' || degree == 'MBA') { $('.ug').addClass('d-none');$('.int').addClass('d-none'); }
        else if(degree == 'INT') { $('.ug').removeClass('d-none');$('.int').removeClass('d-none'); }
    },
    error: function(data) {
      console.log(data.responseText);
    }
  });
});

new SlimSelect({
  select: '#regno',
placeholder : 'Register Numbers',
});

$('#batch').change(function(){
 // reset(2);
  var degree=$('#degree').val();
  var batch  =$(this).val();
  $.ajax({
    type: 'post',
    url: "<?php echo base_url().'Staff/get_students_batch_degree'; ?>",
    data:{'degree':degree,'batch':batch},
    dataType: 'html',
    success: function(data){
        $('#regno').html(data);
    },
    error: function(data) {
      console.log(data.responseText);
    }
  });
});
        new SlimSelect({
          select: '#regno',
        placeholder : 'Select Students',
          onChange: (info) => {
          var sub = [];
          var tot=0;
          for(var i=0;i<info.length;i++){
            sub.push(info[i].value);
          }
          }
      });


$('.submit').click(function(e){
  e.preventDefault();
  get_student_course_registration_dept();
});

function get_student_course_registration_dept(){
  var degree=$('#degree').val();
  var batch  =$('#batch').val();
  var regno  =$('#regno').val();
  var sem  =$('#semester').val();
  if(degree=='' || batch=='' || regno =='' || sem ==''){
      feedback(2, 'Error!', 'Select all input fields');
  }else{
  $.ajax({
        type: 'post',
        url: "<?php  echo base_url().'Admin_second/get_student_course_registration_dept'; ?>",
        data: {'regno':regno,'sem':sem},
        dataType: "json",
        success: function(data){
          if(data.result==true){
             $("#mreport").html(data.table);
          }else{
            feedback(2, 'Error!', data.msg);
            $("#mreport").html('');
          }
        },
        error: function(data) {
        }
      });
    }
}

$(document).on("click",".delcourse",function(e) {
      e.preventDefault();
      var regno=$(this).attr('data-regno');
      var subject=$(this).attr('data-subcode');
      var sem=$(this).attr('data-sem');

      if(regno ==''|| subject=='' || sem==''){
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
                     data:{"regno":regno,"subject":subject,"sem":sem},
                     url:'<?php echo base_url().'Admin_second/delete_course_registration_department'; ?>',
                     dataType:'json',
                     success:function(data){
                          $('#mreport').html('');
                          if(data.result==true)
                          {
                            swal({
                                title: "Deleted!",
                                text: data.msg,
                                type: "success",
                                timer: 1000
                            });
                            get_student_course_registration_dept();
                          }else{
                              swal({
                                title: "Error!",
                                text: data.msg,
                                type: "error"
                            });
                              get_student_course_registration_dept();
                          }
                     },
                });
          });
      }
});
function reset(code){
  switch(code){

    case 1: $('#batch').html('');$('#regno').empty('');$('#semester').html('');break;
    case 2: $('#regno').empty('');$('#semester').html('');break;
    case 2: $('#semester').html('');break;
  }
}

});
  </script>
</body>
</html>
