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
            <h1 class="m-0">End Sem Marks Upload</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">End Sem Marks Upload</li>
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
          <div class="col-md-8 offset-md-2">
            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title"></h3>
              </div>
              <div class="card-body">
                    <form id="uploadesem" method="post" enctype="multipart/form-data">
                      <div class="form-group">
                      <div class="row">
                           <label class="control-label " for="cycle">Choose Cycle</label>
                           <div class="col-md-10">
                                <select class="form-control input-sm" name="cycle" id="cycle">
                                </select>
                           </div>
                      </div><br>
                      <div class="row">
                          <div class="col-md-4">
                            <label class="control-label col-md-1" for="file"></label>
                           <input type="file" name="file" required="required" id='file' accept =".csv" />
                          </div>
                           <div class="col-md-4">
                            <button type="submit" class="btn btn-success btn-block" id="uploadcsv" name="upload">Upload</button>
                           </div>
                           <div class="col-md-4">
                            <a  class="btn btn-block btn-danger" href="<?php echo base_url().'assets/esemmark.csv'?>" target="_blank">Download template <i class="fa fa-file-excel-o"></i></a>
                           </div>
                    </div><br><br>
                    </div>
                </form>

             </div>
              </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
</div><!--wrapper -->
<?php $this->load->view('footer'); ?>
  <script>
 $(document).ready(function(){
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


  $('form#uploadesem').submit(function(e){
      var cycle = $('#cycle').val();
      if(cycle == 0)
      {
          alert("Please choose cycle to upload")
      }else {
         e.preventDefault();
         var formData = new FormData(this);
         $.ajax({
                type: 'post',
                url: "<?php  echo base_url().'Admin_second/esem_mark_upload' ?>",
                data: formData,
                dataType: "json",
                beforeSend: function() {
                  swal_feedback(3, 'Processing', 'Please wait');
                  swal.disableButtons();
                },
                success: function(data)
                {
                    if(data.result == true)
                    {
                            var status=data.status;
                            var i=data.icount;
                            var u=data.ucount;
                            swal_feedback(1, 'Success!', data.msg);
                            $('#uploadesem').trigger("reset");
                    }else{
                             swal_feedback(2, 'Error!', data.msg);
                    }
                },
                cache: false,
                contentType: false,
                processData: false,
                error: function(data) {
                    swal_feedback(2, 'Error!', data.msg);
                }
         });
      }
   });
  });
  </script>
</body>
</html>
