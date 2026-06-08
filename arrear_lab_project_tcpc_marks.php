<!DOCTYPE html>
<html lang="en">
<head>
      <?php $this->load->view('header'); ?>
    <style>
    input, optgroup, select, textarea {
       color:#000 !important;
     }
     .table td, .table th {
     padding: 0.15rem;
     vertical-align: top;
     border-top: 1px solid #e3e6f0;
     }
     .KS {
       text-align-last: center;
       text-align: center;
       -ms-text-align-last:center;
       -moz-text-align-last:center;
       vertical-align: middle;
       border-radius: 5px;
       -webkit-appearance: none;
       -moz-appearance: none;
       cursor: pointer;
     }
     body{
     color:#000000 !important;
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
       width: 38px;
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
    }
    #slist td {
        padding: 0.5rem !important;
    }
    .table tbody tr td {
          color:#000000 ;
      }
    .input {
      color: #040000 !important;
      text-align: center;
      font-weight: 700;;
      border:0.5px;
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
     color:white !important;
   }
    .table-hover tbody tr:hover {
        color: #ffffff !important;
        font-weight: 700 !important;
    }
    /* .table-bordered td:nth-child(3){
       text-align: left !important;
    } */
      table thead {
        position: -webkit-sticky;
        position: sticky;
        top: 0;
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
            <h1 class="m-0">Arrear Lab/Project/TCPC Marks</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Arrear Lab/Project/TCPC Marks</li>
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
            <h3 class="card-title">Arrear Lab/Project/TCPC Marks</h3>
          </div>
          <div class="card-body">
                      <form action="" id="catreport" class="needs-validation form-inline" role="form">
                        <div class="col-md-12">
                          <div class="row">
                              <label class="control-label col-md-1" for="cycle">Cycle</label>
                                 <div class="col-md-2">
                                   <select class="form-control input-sm" name="cycle" id="cycle">
                                   </select>
                                 </div>
                              <label class="control-label col-md-1" for="degree">Degree</label>
                                 <div class="col-md-2">
                                   <select class="form-control input-sm" name="degree" id="degree">
                                     <option value="">Choose Degree</option>
                                     <option value="UG">B.E/B.Tech</option>
                                     <option value="PG">M.E/M.Tech</option>
                                     <option value="MBA">M.B.A</option>
                                   </select>
                                 </div>
                             <label class="control-label col-md-1" for="sem">Semester</label>
                                <div class="col-md-2">
                                  <select class="form-control input-sm" name="sem" id="sem">
                                  </select>
                                </div>
                                <label class="control-label col-md-1" for="option">Option</label>
                                   <div class="col-md-2">
                                     <select class="form-control input-sm" name="option" id="option">
                                       <option value="">Choose</option>
                                        <option value="internal_marks_lab">Lab Internal Marks</option>
                                       <option value="esem_arrearlab_marks">Endsem Lab Marks</option>
                                     </select>
                                   </div>
                          </div>
                        </div>
                   </form>
              </div><br><br>
              <div class="row">
              <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                <table id="tab" class="table table-bordered table-condensed table-hover d-none" style="width:100%;padding:8px;font-size:14px">
                </table>
              </div>
            </div>
       </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php $this->load->view('footer'); ?>
<script type="text/javascript">
$(document).ready(function() {
  jQuery(function($) {
         $('.arrearmarks').addClass('active');
       });
       jQuery(function($) {
       $('.internal_marks').addClass('active');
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
       $('#cycle').change(function(){
          reset(1);
         var cycle=$(this).val();
         $.ajax({
            type: 'post',
            url: '<?php echo base_url().'Staff/update_cycle'; ?>',
            data: {'cycle': cycle},
            dataType: "json",
            success: function(data){
            },
            error: function(data) {
            }
          });
       });
          $('#degree').change(function(){
            reset(2);
            var cycle=$('#cycle').val();
            var degree=$(this).val();
              $.ajax({
                type:'POST',
                url:'<?php echo base_url().'Admin/get_sem_by_cycle'; ?>',
                data:{'cycle':cycle,'degree':degree},
                dataType:'html',
                success:function(data){
                    $('#sem').html(data);
                },
                error:function(data){
                }
              });
          });
          $('#sem').change(function(){
            reset(3);
          });
          $('#option').change(function(){
            var cycle=$('#cycle').val();
            var degree=$('#degree').val();
            var sem=$('#sem').val();
            var tab=$(this).val();
              $.ajax({
                type:'POST',
                url:'<?php echo base_url().'Admin/get_arrear_lab_project_tcpc_marks'; ?>',
                data:{'cycle':cycle,'degree':degree,'sem':sem,'tab':tab},
                dataType:'json',
                success:function(data){
                  if(data.result==true){
                    toastr.success('Success',{timeOut: 3000})
                        $('#tab').removeClass('d-none');
                      $('#tab').html(data.table);
                  }else{
                      $('#tab').addClass('d-none');
                      $('#tab').html('');
                    toastr.error('No data available!',{timeOut: 3000})
                  }
                },
                error:function(data){
                }
              });
          });
    function reset(code){
           switch(code) {
           	case 1: $("#degree").val($("#degree option:first").val());$('#sem').html('');$("#option").val($("#option option:first").val());break;
            case 2: $('#sem').html('');$("#option").val($("#option option:first").val());break;
            case 3: $("#option").val($("#option option:first").val());break;
           }
         }
         $(document).on('click','#exportreport',function(){
           var cycle=$('#cycle').val();
           var degree=$('#degree').val();
           var sem=$('#sem').val();
           var tab=$('#option').val();
           if(tab=='esem_arrearlab_marks'){
             var txt=' Arrear End Semester Lab/Project/TCPC Marks ';
           }else{
             var txt=' Arrear Lab/Project Internal Marks ';
           }
           var session =  "<?php echo date("F Y",strtotime($this->session->userdata('cycle')))?>";
        $("#tab").table2excel({
        // exclude CSS class
        exclude: ".noExl",
        name: "Worksheet1",
        filename:degree+' Semester '+sem+txt+ session+ ".xls", //do not include extension
        fileext: ".xls" // file extension
        //preserveColors:true
        });
        });
});
  </script>
  </body>
</html>
