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
            <h1 class="m-0">Delete Marks Entry <br>
            </p></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Delete Marks Entry</li>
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
                          <h3 class="card-title"> Delete Marks Entry</h3>
                        </div>
                        <div class="card-body">
                            <form class="form-horizontal" id="change_faculty">
                            <div class="row">
                              <label class="control-label col-md-1" for="cycle">Cycle</label>
                              <div class="col-md-2">
                                   <select class="form-control input-sm" name="cycle" id="cycle">
                                   </select>

                            </div>

                             <label class="control-label col-md-1" for="staffid">Staff ID:</label>
                             <div class="col-md-2">
                               <div class="input-group input-group-sm">
                               <input type="number" id="staffid"  value="20200" placeholder="Staff ID" class="form-control">
                               <span class="input-group-append">
                               <button type="button" class="btn btn-info btn-flat"  id="search">Go!</button>
                               </span>
                               </div>
                           </div>

                               <label class="control-label col-md-1 disp d-none" for="subject">Subject:</label>
                                  <div class="col-md-5 disp d-none">
                                 <select class="form-control" name="subject" id="subject"  required>
                                 </select>
                                 </div>
                            </div><br>
                              <div class="row">
                                <label class="control-label col-md-1 disp d-none" for="option">Option:</label>
                                   <div class="col-md-2 disp d-none">
                                  <select class="form-control" name="option" id="option"  required>
                                    <option value="">Choose Option</option>
                                      <option class="th tcpc d-none" value="CAT1">CAT 1</option>
                                      <option class="th tcpc d-none" value="CAT2">CAT 2</option>
                                      <option class="th d-none" value="CAT3">CAT 3</option>
                                      <option class="th tcpc d-none" value="SAT">SAT</option>
                                      <option class="th tcpc d-none" value="ASS1">ASSIGNMENT 1</option>
                                      <option class="th d-none" value="ASS2">ASSIGNMENT 1</option>
                                      <option class="tcpc d-none" value="mtcpc">TCPC Model Lab</option>
                                     <option  class="tcpc d-none" value="etcpc">Endsem TCPC  Lab</option>
                                      <option class="lab d-none" value="ilab">Lab/Project Internals</option>
                                      <option class="lab d-none" value="elab">End Sem Lab/Project</option>
                                  </select>
                                  </div>
                             <button type="button" class="btn btn-primary btn-sm float-right del disp d-none">Submit</button>
                              </div>
                             <input type="hidden" name="selected" id="selected">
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

      $('#search').click(function(e){
         $(".disp").addClass('d-none');
        e.preventDefault(e);
        var staffid=$("#staffid").val();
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

      $('#subject').change(function(e){
         var subtype=$('#subject').find(':selected').attr('data-type');
         if(subtype=='theory'){
            $('.tcpc').addClass('d-none');
            $('.lab').addClass('d-none');
           $('.th').removeClass('d-none');
         }else if(subtype=='project' || subtype=='lab'){
            $('.th').addClass('d-none');
            $('.tcpc').addClass('d-none');
            $('.lab').removeClass('d-none');
         }else{
           $('.th').addClass('d-none');
           $('.lab').addClass('d-none');
           $('.tcpc').removeClass('d-none');

         }
      });
    $('.del').click(function(){
       var cycle=$('#cycle').val();
       var staffid=$("#staffid").val();
       var subcode=$('#subject').val();
       var markid=$('#subject').find(':selected').attr('data-markid');
       var subtype=$('#subject').find(':selected').attr('data-type');
       var regulation=$('#subject').find(':selected').attr('data-regulation');
          var option=$('#option').val();
       $.ajax({
          type:'POST',
          url:"<?php echo base_url().'admin/del_marks_entry' ?>",
          data:{'staffid':staffid,'cycle':cycle,'markid':markid,'subject_code':subcode,'subtype':subtype,'regulation':regulation,'option':option},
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
