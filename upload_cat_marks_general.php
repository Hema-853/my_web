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
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Upload CAT  Marks (General Subjects Except Engineering Graphics)</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
          <li class="breadcrumb-item active">Upload CAT Marks</li>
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
            <h3 class="card-title">Upload View</h3>
          </div>
          <div class="card-body">
<form role="form"  method="post" action="<?php echo base_url().'admin/upload_cat_marks_general'; ?>" enctype="multipart/form-data">
                     <div class="col-md-12">
                    <div class="row">
                    <div class="offset-md-2 col-md-8">
                     <label class="control-label col-lg-2" for="subject">Choose Cycle</label>
                        <div class="col-lg-6">
                          <select class="form-control input-sm" name="cycle" id="cycle">
                            <option value="<?php echo $cycle;?>" selected> <?php echo $cyclename;?></option>
                          </select>
                        </div>
                     </div>
                   </div></br>
                   <div class="row">
                     <div class="offset-md-2 col-md-8">
                     <label class="control-label col-lg-2" for="file">Choose CSV File</label>
                        <div class="col-lg-6">
                         <input type="file" name="file" required="required" accept =".csv" onchange="return checkfile(this);"/>
                        </div>
                        </div>
                    </div></br>
                    <div class="row">
                    <div class="offset-md-4 col-md-2 ">
                    <button type="submit" class="btn btn-success btn-block"  id="catupload">Upload</button>
                  </div>
                </div>
              </br>
                <div class="row">
                  <?php if($uploadstatus == 1){ ?>
                <div class="offset-md-4 col-md-4">
                <span class="text-success"><?php  if (isset($msg)) { echo $msg; } ?></span>
               <?php } else { ?>
                  <span class="text-danger"><?php  if (isset($msg)) { echo $msg; } ?></span>
                 </div>
                 <?php } ?>
            </div>
            </div>
          </form>
        </div>
     </div>
      </div>
</div>
</div><!-- /.container-fluid -->
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php $this->load->view('footer'); ?>
<script type="text/javascript">
jQuery(function($) {
       $('.uploadmarks').addClass('active');
     });
</script>
</body>
</html>
