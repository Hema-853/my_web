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
            <h1 class="m-0">Add Staff <br>
            </p></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Add Staff</li>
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
                    <div class="offset-sm-3 col-sm-6">
                      <div class="card card-success">
                        <div class="card-header">
                          <h3 class="card-title"> Add Staff</h3>
                        </div>
                        <div class="card-body">
                            <form class="form-horizontal" id="add_faculty">
                          <div class="form-group">
                             <label class="control-label col-md-2" for="staffid">Staff ID:</label>
                             <div class="col-md-8">
                               <div class="input-group input-group-sm">
                               <input type="number" name="staffid" class="form-control" id="staffid" value=20200 placeholder="Staff ID" required>
                               <span class="input-group-append">
                               <button type="button" class="btn btn-info btn-flat"  id="search">Go!</button>
                               </span>
                               </div>
                             </div>
                           </div>
                           <div class="form-group">
                              <label class="control-label col-sm-4" for="name">Staff Name:</label>
                              <div class="col-sm-8">
                                <input type="text"  name="name" class="form-control" id="name" placeholder="Staff Name"  required>
                              </div>
                            </div>
                            <div class="form-group">
                               <label class="control-label col-sm-4" for="email">Email ID:</label>
                               <div class="col-sm-8">
                                 <input type="email"  name="email" class="form-control" id="email" placeholder="Email ID"  required>
                               </div>
                             </div>
                              <div class="form-group">
                               <label class="control-label col-sm-4" for="gender">Gender:</label>
                               <div class="col-sm-8">
                                 <select class="form-control" name="gender" id="gender"  required>
                                    <option value="">Select Gender</option>
                                    <option value="Female">Female</option>
                                     <option value="Male">Male</option>
                                      <option value="Transgender">Transgender</option>
                                      </select>
                               </div>
                             </div>
                              <div class="form-group">
                               <label class="control-label col-sm-4" for="category">Category:</label>
                               <div class="col-sm-8">
                                 <select class="form-control" name="category" id="category"  required>
                                    <option value="">Select Category</option>
                                    <option value="Teaching">Teaching</option>
                                     <option value="Non Teaching">Non Teaching</option>

                                      </select>
                               </div>
                             </div>
                             <div class="form-group">
                                <label class="control-label col-sm-4" for="desg">Designation:</label>
                                <div class="col-sm-8">
                                  <select class="form-control" name="desg" id="desg"  required>
                                    <option value="">Select Designation</option>
                                    <option value="Controller of Examinations">Controller of Examinations</option>
                                     <option value="Deputy Controller of Examinations">Deputy Controller of Examinations</option>
                                    <option value="Professor & HOD">Professor & HOD</option>
                                    <option value="Professor">Professor</option>
                                    <option value="Associate Professor Grade-II">Associate Professor Grade - II</option>
                                    <option value="Associate Professor Grade-I">Associate Professor Grade - I</option>
                                    <option value="Associate Professor">Associate Professor</option>
                                    <option value="Assistant Professor Grade-III">Assistant Professor Grade - III</option>
                                    <option value="Assistant Professor Grade-II">Assistant Professor Grade - II</option>
                                    <option value="Assistant Professor Grade-I">Assistant Professor Grade - I</option>
                                    <option value="Assistant Professor">Assistant Professor</option>
									<option value="Visiting Faculty">Visiting Faculty</option>
                                      <option value="Deputy Manager">Deputy Manager</option>
                                    <option value="Application Developer">Application Developer</option>
                                    <option value="Executive">Executive</option>
                                      <option value="Assistant Executive">Assistant Executive</option>
                                    <option value="Junior Executive">Junior Executive</option>
                                    <option value="Lab Assistant">Lab Assistant</option>
                                    <option value="Assistant Lab Assistant">Assistant Lab Assistant</option>
                                      <option value="Clerk">Clerk</option>
                                       <option value="Junior Application Developer">Junior Application Developer</option>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group">
                                 <label class="control-label col-sm-4" for="department">Department:</label>
                                 <div class="col-sm-8">
                                   <select class="form-control" name="department" id="department"  required>
                                     <option value="">Select Department</option>
                                     <option value="English">English</option>
                                     <option value="Mathematics">Mathematics</option>
                                     <option value="Chemistry">Chemistry</option>
                                     <option value="Physics">Physics</option>
                                     <option value="Civil Engineering">Civil Engineering</option>
                                     <option value="Mechanical Engineering">Mechanical Engineering</option>
                                     <option value="Electrical and Electronics Engineering">Electrical and Electronics Engineering</option>
                                     <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                                     <option value="Biomedical Engineering">Biomedical Engineering</option>
                                     <option value="Computer Science and Engineering">Computer Science and Engineering</option>
                                     <option value="Chemical Engineering">Chemical Engineering</option>
                                     <option value="Information Technology">Information Technology</option>
                                     <option value="Master of Business Administration">MBA</option>
                                     <option value="COE">Controller of Examinations</option>
                                      <option value="SSN - Admin">SSN - Admin</option>
                                      <option value="HCL - Admin">HCL - Admin</option>

                                   </select>
                                 </div>
                               </div>
                                <div class="form-group">
                               <label class="control-label col-sm-4" for="mobile">Mobile:</label>
                               <div class="col-sm-8">
                                 <input type="tel"  name="mobile" class="form-control" id="mobile" placeholder="Mobile No."  required>
                               </div>
                             </div>
                               <div class="form-group">
                                 <div class="offset-md-6 col-md-2">
                               <button type="button" class="btn btn-primary btn-lg float-right add">Submit</button>
                               </div>
                               </div>
                                 </form>
                       </div>
                  </div>
               </div>
              </div>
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
      $('#search').click(function(e){
        e.preventDefault(e);
        var staffid=$("#staffid").val();
        if(staffid==""){
             toastr.error('Enter Staff ID',{timeOut: 3000})
        }else{
          $.ajax({
             type:'POST',
             data:{'staffid':staffid},
             url:"<?php echo base_url().'Admin/get_staff_info'; ?>",
             dataType:'json',
             success:function(data){
           if(data.result==true){
             $('#name').val(data.staffname);
             $('#email').val(data.email);
             $("#desg").val(data.desg);
             $("#department").val(data.dept);
               $("#gender").val(data.gender);
             $("#category").val(data.category);
              $("#mobile").val(data.mobile);
           }else{
             toastr.error('Staff ID does not exist',{timeOut: 3000})
             $('#name').val('');
             $('#email').val('');
             $("#department").val($("#dept option:first").val());
              $("#desg").val($("#desg option:first").val());
                $("#gender").val($("#gender option:first").val());
              $("#category").val($("#category option:first").val());
               $('#mobile').val('');
           }
             },
             error:function(data){
               toastr.error(data.responseText,{timeOut: 3000})
             }
          });
        }
      });
      $('.add').click(function(e){
        e.preventDefault(e);
        var staffid=$("#staffid").val();
        var name=$("#name").val();
        var email=$("#email").val();
        var desg=$("#desg").val();
        var dept =$('#department').val();
        var gender=$("#gender").val();
        var category =$('#category').val();
         var mobile =$('#mobile').val();
        if(staffid=="" || name=="" || email=="" || desg=="" || dept==""  || gender=="" || category=="" || mobile==""){
             toastr.error('Enter all the fields',{timeOut: 3000})
        }else{
          $.ajax({
             type:'POST',
             data:{'staffid':staffid,'name':name,'email':email,'desg':desg,'dept':dept,'gender':gender,'category':category,'mobile':mobile},
             url:"<?php echo base_url().'Admin/add_staff'; ?>",
             dataType:'json',
             success:function(data){
                 if(data.result==true)
                {
                  setTimeout(function(){// wait for 5 secs(2)
                 location.reload(); // then reload the page.(3)
               }, 3000);
                toastr.success(data.msg,{timeOut: 3000})
               }
             },
             error:function(data){
               toastr.error(data.responseText,{timeOut: 3000})
             }
          });
        }
      });
      // jQuery(function($) {
      //        $('.seating').addClass('active');
      //
      //      });
  });
  </script>
</body>
</html>
