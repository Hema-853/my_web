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
    .ss-main .ss-single-selected {
    border: 0px solid #ffffff;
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
            <h1 class="m-0">Change Staff <br>
            </p></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Change Staff</li>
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
                    <div class="offset-sm-1 col-sm-10">
                      <div class="card card-info">
                        <div class="card-header">
                          <h3 class="card-title"> Change Staff</h3>
                        </div>
                        <div class="card-body">
                            <form class="form-inline" id="change_faculty">
                            <div class="form-group">
                              <label class="control-label col-md-2" for="cycle">Choose Cycle</label>&nbsp;&nbsp;
                                   <select class="form-control input-sm" name="cycle" id="cycle">
                                   </select>
                            </div>&nbsp;&nbsp;
                          <div class="form-group">
                             <label class="control-label" for="staffid_old">Staff ID:</label>&nbsp;
                             <select name="staffid_new" class="form-control" id="staffid_old">
                              </select>
                               <div class="input-group input-group-sm">

                               <span class="input-group-append">
                               <button type="button" class="btn btn-info btn-flat"  id="search">Go!</button>
                               </span>
                               </div>
                           </div>&nbsp;&nbsp;
                            <div class="form-group disp d-none">
                               <label class="control-label" for="subject">Subject:</label>&nbsp;&nbsp;
                                 <select class="form-control" name="subject" id="subject"  required>
                                 </select>
                             </div><br> &nbsp;&nbsp;
                             <div class="form-group disp d-none">
                                <!-- <label class="control-label" for="staffid_new">New Staff ID:</label>&nbsp;&nbsp;&nbsp; -->
                                <select name="staffid_new" class="form-control" id="staffid_new">
                                 </select>
                              </div>&nbsp;&nbsp;
                              <input type="hidden" name="selected" id="selected">
                             <button type="button" class="btn btn-primary btn-sm float-right change disp d-none">Submit</button>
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
          $.ajax({
            type:'POST',
            url:"<?php echo base_url().'Admin/get_staff_change_staff'; ?>",
            dataType: 'html',
            success:function(data) {
              $("#staffid_new").html(data);
            }
          });
          new SlimSelect({
            select: '#staffid_new',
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

        $.ajax({
          type:'POST',
          url:"<?php echo base_url().'Admin/get_staff_change_staff'; ?>",
          dataType: 'html',
          success:function(data) {
            $("#staffid_old").html(data);
          }
        });
        new SlimSelect({
          select: '#staffid_old',
        placeholder : 'Select staff',
          onChange: (info) => {
          var sub = [];
          for(var i=0;i<info.length;i++){
            sub.push(info[i].value);
          }

          }
      });
      $('#search').click(function(e){
         $(".disp").addClass('d-none');
        e.preventDefault(e);
        var staffid=$("#staffid_old").val();
         var cycle=$("#cycle").val();
        if(staffid=="" || cycle==""){
             toastr.error('Enter all fields',{timeOut: 3000})
        }else{
          $.ajax({
             type:'POST',
             data:{'cycle':cycle,'staffid':staffid},
             url:"<?php echo base_url().'Admin/get_staff_details'; ?>",
             dataType:'json',
             success:function(data){
                if(data.result==true){
                  $(".disp").removeClass('d-none');
                 $('#subject').html(data.msg);
                toastr.success('Data found!',{timeOut: 3000})
                }else{
                    toastr.success(data.msg,{timeOut: 3000})
                }
             },
             error:function(data){
               toastr.error(data.responseText,{timeOut: 3000})
             }
          });
        }
      });
    $('.change').click(function(){
       var cycle=$('#cycle').val();
       var staffid_old=$("#staffid_old").val();
       var staffid_new=$("#staffid_new").val();
       var subcode=$('#subject').val();
       var program=$('#subject').find(':selected').attr('data-program');
       var batch=$('#subject').find(':selected').attr('data-batch');
       var sem=$('#subject').find(':selected').attr('data-sem');
       var markid=$('#subject').find(':selected').attr('data-markid');
       var subtype=$('#subject').find(':selected').attr('data-type');
        var subtype2=$('#subject').find(':selected').attr('data-subtype');
       var regulation=$('#subject').find(':selected').attr('data-regulation');
       var section=$('#subject').find(':selected').attr('data-section');
       $.ajax({
          type:'POST',
          url:"<?php echo base_url().'admin/change_staff_update' ?>",
          data:{'staffid_old':staffid_old,'staffid_new':staffid_new,'cycle':cycle,'markid':markid,'subject_code':subcode,'subtype':subtype,'subtype2':subtype2,'regulation':regulation,'program':program,'batch':batch,'section':section,'sem':sem},
          dataType:'json',
          success:function(data){
            if(data.result==true)
           {
             setTimeout(function(){// wait for 5 secs(2)
            location.reload(); // then reload the page.(3)
          }, 5000);
           toastr.success(data.msg,{timeOut: 3000})
          }
          },
          error:function(data){
             toastr.error(data.responseText,{timeOut: 3000})
          }
       });
    });
  });
  </script>
</body>
</html>
