<!DOCTYPE html>
<html lang="en">
<head>
      <?php $this->load->view('header'); ?>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.css">
      <!-- <link href="<?php echo base_url('assets/css/slimselect.min.css')?>" rel="stylesheet"> -->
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
            <h1 class="m-0">Details of Answer Books</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Answer Books</li>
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
                          <h3 class="card-title"> Menu</h3>
                        </div>
                        <div class="card-body">
                      <?php
                    $attributes = array('id' => 'signup', 'class' =>'form-horizontal');
                    echo form_open( base_url().'admin/answerbookdetails', $attributes);?>
                    <div class="row">
                     <label class="control-label col-md-2" for="startdate">EXAM DATE</label>
                     <div class="col-md-3">
                         <input class="datepicker form-control" id="examdate" name="examdate" type="text"size="40" autocomplete="off" placeholder="Exam Date">
                     </div>
                     <div class="col-md-3">
                       <select name="session" id="session" class="mdb-select md-form  form-control">
                          <option value=''>Choose Session(Optional)</option>
                          <option value="FN">FN</option>
                          <option value="AN">AN</option>
                          </select>
                     </div>
                      <!-- <label class="control-label col-md-1" for="enddate">END DATE</label>
                      <div class="col-md-3">
                         <input class="datepicker form-control" id="enddate" name="EndDate" type="text" size="40" autocomplete="off" placeholder="Ending Date">
                      </div> -->
                        <!-- <label class="control-label col-md-2" for="subject">Subject Code</label>
                        <div class="col-md-3">
                          <select name="subject" id="subject" class="mdb-select md-form" multiple>
                             <option value="null">Choose Subject</option>
                             </select>
                        </div>
                        <input type="hidden" name="selected" id="selected"> -->
                      <div class="col-md-2">
                       <button  type="submit" class="btn cell-green btn-sm btn-flat btn-block"  value="submit">Submit</button>
                       </div>
                     </div>
                     <div class="row text-center text-danger">
                       <div class="col-md-12">
                         <?php echo validation_errors(); ?>
                       </div>
                    </div>
                  </div>
               </div>
                  <?php echo form_close(); ?>
              </div><br><br>
      </div><br>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
</div><!--wrapper -->
<?php $this->load->view('footer'); ?>
    <!-- <script src="<?php echo base_url(); ?>assets/js/slimselect.min.js"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
  <script>
           $(document).ready(function(){
             jQuery(function($) {
                    $('.exam_reports').addClass('active');
                  });
      $(function () {
    $('.datepicker').datepicker({
        format: 'dd-M-yyyy'
      });
  });
  // $("#startdate").on('change', function(){
  //         var date = $(this).val();
  //         if(date) {
  //           $.ajax({
  //             type:'POST',
  //             url:"<?php echo base_url().'Admin/get_dummy_subjects'; ?>",
  //             data:{'date':date},
  //             dataType: 'html',
  //             success:function(data) {
  //
  //               $("#subject").html(data);
  //             }
  //   });
  //       }
  //   });
//   new SlimSelect({
//     select: '#subject',
// 	placeholder : 'Select Subjects',
//
//     onChange: (info) => {
// 	var sub = [];
// 	  for(var i=0;i<info.length;i++){
// 		  sub.push(info[i].value);
// 	  }
// 	  document.getElementById("selected").value =  sub;
//     }
// });
  });
  </script>
</body>
</html>
