<!DOCTYPE html>
<html>
  <head>
   <?php $this->load->view('header')?>
  </head>
<style>
      a:hover{
   text-decoration: none;
  }
  .table {
      table-layout:fixed;
      color:#000000 !important;
      font-weight: 400 !important;
  }
  .cell-9,.cell-14,.cell-48 {
  color: #000000 !important;
}

  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  input[type=number] {
    -moz-appearance: textfield;
  }


   .table-hover tbody tr:hover td, .table-hover tbody tr:hover th {
  /* background-color:#1cb394 !important;*/
   color: #000000 !important;
  }
  .table-hover tbody tr:hover {
     color: #ffffff !important;
     /*font-weight: 600 !important;*/
  }


  .table-bordered tbody td {
     border: 0.5px solid #000000 !important;
       padding: .10rem !important;

}

table thead {
position: -webkit-sticky !important;
position: sticky !important;
top: 0 !important;
font-size: 14px !important;
}
table {
table-layout: fixed  !important;
width: 100%  !important;
 border-collapse: collapse !important;
}

  </style>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('header'); ?>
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
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Active Users</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->

    <section class="content">
      <div class="container-fluid">

<?php if ($this->session->userdata('is_sadmin') !=true && $this->session->userdata('is_tadmin') !=true && $this->session->userdata('is_clerk') !=true ) { ?>
       <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Active Users</h3>
            </div>

              <div class="card-body">
                 <div class="row">
                   <div class="col-md-8 offset-md-2">
                <div class="table-responsive">
                  <table id="active_users" class="table table-bordered table-condensed table-hover table-responsive tab" style="width:100%;padding:0px;font-size:16px">
                   <thead>
                      <tr class="cell-blue">
                          <th class="col-md-1">S.No.</th>
                          <th class="col-md-2">Username</th>
                          <th class="col-md-2">Name</th>
                          <th class="col-md-2">Role</th>
                          <th class="col-md-3">Department</th>
                          <th class="col-md-2">Last Seen</th>
                     </tr>
                  </thead>
                  </table>
                </div>
                  </div>
                </div>

      </div>
      <!-- /.card-body -->
      </div>
      <!-- /.card -->
      </div> <!--col-md-6-->
      </div><!--row -->
        <?php } ?>

      </div><!-- /.container-fluid -->
    </section>

    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<!--wrapper close tag inside footer.php -->
<?php $this->load->view('footer'); ?>
    <script type="text/javascript">

    <?php if ($this->session->userdata('is_sadmin') !=true && $this->session->userdata('is_tadmin') !=true && $this->session->userdata('is_clerk') !=true ) { ?>
               get_active_users();

          var idleInterval = setInterval(get_active_users, 60000);




        var recordTable = $('#active_users').dataTable({
       "iDisplayLength": -1,
         "responsive": true,
         "stateSave": true,
          "bDestroy": true,
        "columns": [{className: "col-md-1"},{className: "col-md-2 text-left"},{className: "col-md-2 text-left"},{className: "col-md-2 text-left"}, {className: "col-md-3 text-left"},{className: "col-md-2 text-left"}]
      });

    function get_active_users() {
      $.ajax({
        url: "<?php echo base_url().'Admin/get_active_users'; ?>",
        type: "post",
        dataType: "json",
        success: function (data) {
          if(data.result == true) {
            var s = data.msg;
             recordTable.fnClearTable();
            for(var i = 0; i < s.length; i++) {
               recordTable.fnAddData([s[i][0], s[i][1], s[i][2], s[i][3], s[i][4], s[i][5]]);
            }
          }else{
            feedback(2, 'Warning', 'No Active Users Found!');
          }


        },
        error: function (data) {
          console.log(data.responseText);
          event.preventDefault();
        feedback(2, 'Warning', 'No Active Users Found!');
        }
      });
    }

    <?php } ?>

        </script>
</body>
</html>
