<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
  <?php $this->load->view('header'); ?>
    <style>
    .table tbody tr td:nth-child(4) {
        text-align: left !important;
    }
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
    z-index: 1;
  }
  /* Create a custom checkbox */
.checkmark {
  position: relative;
  height: 15px;
  width: 15px;
  top: 3px;
  left:3px;
  background-color: #eee;
}
.courseregister {
   border: hidden;
   background-color:#f8f9fa !important;
   font-weight: 600 !important;
}
    </style>
   <!-- Select2 CSS -->
   <link href="<?= base_url() ?>assets/select2/dist/css/select2.min.css" rel="stylesheet" />
   <!-- jQuery library -->
   <script src="<?= base_url() ?>assets/jquery-3.3.1.min.js"></script>
   <!-- Select2 JS -->
   <script src="<?= base_url() ?>assets/select2/dist/js/select2.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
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
<form action="" id="attendance" class="needs-validation form-horizontal" role="form">
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                             <div class="col-sm-6">
                                <h1 class="m-0">Shortage of Attendance</h1>
                             </div><!-- /.col -->
                             <div class="col-sm-6">
                                 <ol class="breadcrumb float-sm-right">
                                  <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
                                  <li class="breadcrumb-item active">Shortage of Attendance </li>
                                 </ol>
                             </div><!-- /.col -->
                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div><!-- /.content-header -->
                <!-- Main content -->
                <section name = "student" class="content">
                     <div class="container-fluid">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="card card-success">
                              <div class="card-header">
                                <h3 class="card-title">Student Details  Menu</h3>
                              </div>
                              <div class="card-body">
                                          <div class="row">
                                                 <label class="control-label col-lg-1" for="regl">Cycle</label>
                                                  <div class="col-lg-3">
                                                     <select class="form-control input-sm" name="cycle" id="cycle">
                                                     </select>
                                                </div>
                                                <label class="control-label col-lg-1" for="degree">Degree</label>
                                                <div class="col-lg-3">
                                                      <select class="form-control input-sm" name="degree" id="degree">
                                                      </select>
                                                </div>
                                                <label class="control-label col-lg-1" for="branch">Branch</label>
                                                <div class="col-lg-3">
                                                     <select class="form-control input-sm" name="branch" id="branch">
                                                     </select>
                                                </div>
                                          </div><br>
                                          <div class="row">
                                                <label class="control-label col-lg-1" for="Batch">Batch</label>
                                                <div class="col-lg-3">
                                                        <select class="form-control input-sm" name="batch" id="batch">
                                                        </select>
                                                </div>
                                                <label class="control-label col-lg-1" for="section">Section</label>
                                                <div class="col-lg-3">
                                                       <select class="form-control input-sm" name="section" id="section">
                                                       </select>
                                                 </div>
                                                 <label class="control-label col-lg-1" for="sem">Semester</label>
                                                 <div class="col-lg-3">
                                                        <select class="form-control input-sm" name="sem" id="sem">
                                                        </select>
                                                 </div>
                                          </div><br>
                                          <div class="row">
                                                <label class="control-label col-lg-1" for="cat">CAT</label>
                                                <div class="col-lg-3"  >
                                                    <select class="form-control input-sm" name="cat" id="cat">
                                                    <option>Choose CAT Level</option>
                                                    <option value="1">Cat - 1</option>
                                                    <option value="2">Cat - 2</option>
                                                    <option value="3">Cat - 3</option>
                                                    <option value="4">Cat - 4</option>
                                                    <option value="5">FINAL</option>
                                                    </select>
                                                </div>
                                                <label class="control-label col-lg-1" for="attn">Attendance</label>
                                                <div class="col-lg-3"  >
                                                    <select class="form-control input-sm" name="attn" id="attn">
                                                    <option>Choose the range</option>
                                                    <option value="75">Below 75%</option>
                                                    <option value="70">Below 70%</option>
                                                    <option value="65">Below 65%</option>
                                                    <option value="60">Below 60%</option>
                                                    <option value="50">Below 50%</option>
                                                    </select>
                                                </div>
                                          </div>
                                    </form>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <table id="attendance_table" class="table table-bordered table-condensed table-hover" style="width:auto;margin-left:200px;font-size:14px">
                                </table>
                            </div>
                        </div>
                     </div><!-- /.container-fluid -->
                </section><!-- /.content / student-->
        </div><!-- /.content-wrapper -->
      </form>
    </div><!--wrapper -->
<?php $this->load->view('footer'); ?>
<script type="text/javascript">
$(document).ready(function() {
 $("#subject").select2();
      var memory=window.performance.memory;
      $.ajax({
            type: 'post',
            url: "<?php echo base_url().'Admin/get_cycle'; ?>",
            dataType: 'html',
            success: function(data){
                $('#cycle').html(data);
            },
            error: function(data) {
              console.log(data.responseText);
            }
      });
      $('#cycle').change(function(){
          reset(1);
          $.ajax({
              type: 'post',
              url: "<?php echo base_url().'Admin/get_degree'; ?>",
              dataType: 'html',
              success: function(data){
                  $('#degree').html(data);
              },
              error: function(data) {
                console.log(data.responseText);
              }
          });
      });
      $("#degree").change(function(){
          reset(2);
          var degree=$(this).val();
          $.ajax({
                type: 'post',
                url: "<?php echo base_url().'Admin/get_branch'; ?>",
                data:{'degree':degree},
                dataType: 'html',
                success: function(data){
                    $('#branch').html(data);
                },
                error: function(data) {
                  console.log(data.responseText);
                }
          });
      });
      $("#branch").change(function(){
          reset(3);
          var degree=$('#degree').val();
          var regulation = $('#regl').val()
          $.ajax({
                type: 'post',
                url: "<?php echo base_url().'Admin/get_batch'; ?>",
                data:{'degree':degree,'regulation':regulation},
                dataType: 'html',
                success: function(data){
                    $('#batch').html(data);
                },
                error: function(data) {
                  console.log(data.responseText);
                }
          });
      });
      $('#batch').change(function(){
            reset(4);
            var cycle=$('#cycle').val();
            var branch=$('#branch').val();
            var batch  =$(this).val();
            $.ajax({
                type: 'post',
                url: "<?php echo base_url().'Admin/get_section'; ?>",
                data:{'branch':branch,'batch':batch},
                dataType: 'html',
                success: function(data){
                    $('#section').html(data);
                },
                error: function(data) {
                    console.log(data.responseText);
                }
            });
            $.ajax({
                type: 'post',
                url: "<?php echo base_url().'Admin/get_sem'; ?>",
                data:{'cycle':cycle,'branch':branch,'batch':batch},
                dataType: 'html',
                success: function(data){
                    $('#sem').html(data);
                },
                error: function(data) {
                    console.log(data.responseText);
                }
            });
      });
      $('#section').change(function(){
          reset(5);
          var cycle=$('#cycle').val();
          var branch=$('#branch').val();
          var batch  =$('#batch').val();
          var section=$('#section').val();
          $.ajax({
                type: 'post',
                url: "<?php echo base_url().'Admin/get_sem'; ?>",
                data:{'cycle':cycle,'branch':branch,'batch':batch,'section':section},
                dataType: 'html',
                success: function(data){
                    $('#sem').html(data);
                },
                error: function(data) {
                  console.log(data.responseText);
                }
          });
      });
      $('#sem').change(function(){
          $("#cat")[0].selectedIndex = 0;
          $("#attn")[0].selectedIndex = 0;
      });
      $('#cat').change(function(){
          $("#attn")[0].selectedIndex = 0;
      });
      $('#attn').change(function(){
          $.ajax({
                  type :'POST',
                  data :$("#attendance").serialize(),
                  url  : "<?php echo base_url().'Clerk/attendance_report';?>",
                  dataType:'json',
                  success:function(data){
                    if(data.result == true){
                      $('#attendance_table').html(data.table);
                    }else{
                      $('#attendance_table').html('');
                    }
                  },
                  error:function(data){
                    console.log(data.responseText);
                  }
          });
      });
      function reset(code){
          switch(code){
            case 1: $('#degree').html('');$('#branch').html('');$('#batch').html('');$('#section').html('');$('#sem').html('');$("#cat")[0].selectedIndex = 0;$("#attn")[0].selectedIndex = 0;
            case 2: $('#branch').html('');$('#batch').html('');$('#section').html('');$('#sem').html('');$("#cat")[0].selectedIndex = 0;$("#attn")[0].selectedIndex = 0;
            case 3: $('#batch').html('');$('#section').html('');$('#sem').html('');$("#cat")[0].selectedIndex = 0;$("#attn")[0].selectedIndex = 0;
            case 4: $('#section').html('');$('#sem').html('');$("#cat")[0].selectedIndex = 0;$("#attn")[0].selectedIndex = 0;
            case 5: $('#sem').html('');$("#cat")[0].selectedIndex = 0;$("#attn")[0].selectedIndex = 0;
          }
      }
    $(document).on('click','#exportreport',function(){
            var branch=$(this).attr('data-branch');
            var session=$(this).attr('data-session');
            var program=$('#branch').val();
            var batch  =$('#batch').val();
            var section=$('#section').val();
            var sem =$('#sem').val();
            $("#attendance_table").table2excel({
                   // exclude CSS class
                   //exclude: ".noExl",
                   name: "Worksheet1",
                   filename: "Shortage of Attendance -  "+branch+" " +"Batch :"+batch+ " Section :"+section+ " Sem:"+sem+ "-"+session+".xls", //do not include extension
                   fileext: ".xls", // file extension
                   //preserveColors:true
             });
    });
    $(document).on('click','#pdfreport',function(){
           /* $.ajax({
                              type :'POST',
                              data :$("#courseregister").serialize(),
                              url  : "<?php echo base_url().'Admin/courseregistration_pdf';?>",
                 	          dataType:'json',
                              success:function(data){
                              },
           }); */
           window.open('<?php echo base_url().'Admin/courseregistration_pdf';?>', '_blank');
    });
});
  </script>
</body>
</html>
