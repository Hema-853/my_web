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
     body{
     color:#000000 !important;
     }

        a:hover{
     text-decoration: none;
    }
    .table {
        table-layout:fixed;
    }
    .table tbody tr td {
          color:#000000 ;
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
            <h1 class="m-0">Consolidated Subject List</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Consolidated Subject List</li>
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
                          <h3 class="card-title">Consolidated Subject List</h3>
                        </div>
                        <div class="card-body">
                      <form class="form-horizontal">
                    <div class="row">
                        <label class="control-label col-md-2" for="cycle">Cycle</label>
                        <div class="col-md-3">
                          <select name="subject" id="cycle" class="form-control">

                             </select>
                        </div>
                      <div class="col-md-2">
                       <button  type="submit" class="btn cell-green btn-sm btn-flat btn-block" id="submit" value="submit">Submit</button>
                       </div>
                     </div>
                     <div class="row text-center text-danger">
                       <div class="col-md-12">
                         <?php echo validation_errors(); ?>
                       </div>
                    </div>
                  </div><br>

                  <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                        <table id="slist" class="table table-bordered table-condensed table-hover">

                          </table>
                          </div>
                  </div>

               </div>
                  </form>
              </div><br><br>
      </div><br>
      <div class="modal fade" id="dmodal"  data-backdrop="static">
                <div class="modal-dialog modal-xl">
                  <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                      <h4 class="modal-title"><strong>Student List</h4>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                      <table class="table table-bordered table-condensed table-hover" id="slist2" style="width:100%;padding:3px;font-size:14px">
                      </table>
                    <!-- Modal footer -->
                    <div class="modal-footer">
                      <button type="button" class="btn btn-success btn-sm download">Download</button> <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Close</button>
                    </div>
                      </div>
                  </div>
                </div>
    </div><!-- /.container-fluid -->
    <input type="hidden" id="date" value="" />
    <input type="hidden" id="session" value="" />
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
             jQuery(function($) {
                    $('.exam_reports').addClass('active');
                  });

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
  $("#submit").on('click', function(e){
          var cycle = $('#cycle').val();
          e.preventDefault();
          if(cycle) {
            $.ajax({
              type:'POST',
              url:"<?php echo base_url().'Admin/get_consolidated_subject_list'; ?>",
              data:{'cycle':cycle},
              dataType: 'json',
              success:function(data) {
                if(data.result==true){
                    feedback(1,'Success!','Data fetched!');
                  $("#slist").html(data.msg);
                }else{
                  $("#slist").html('');
                  feedback(2,'Error!','Timetable Not Uploaded');
                }

              }
            });
        }
    });


    $(document).on('click','span',function(){
var tab=$(this).data("id");
var id=$(this).attr("id");
var date=$(this).data("date");
var session=$(this).data("session");
  $('#date').val(date);
  $('#session').val(session);
 const collection = document.getElementsByClassName("ccell");
 for (let i = 0; i < collection.length; i++) {
   collection[i].style.backgroundColor = "white";
 }

     document.getElementById(id).style.color = "red";
     document.getElementById(id).style.backgroundColor = "#bad9d0";
    // $('#sem').text(sem);

    $.ajax({
      type: 'post',
      url: "<?php echo base_url().'Admin/get_consolidated_subjects_students_list'; ?>",
      data:{'tab':tab},
      dataType: 'html',
      success: function(data){
          $('#slist2').html(data);
      },
      error: function(data) {
        console.log(data.responseText);
      }
    });
    $('#dmodal').modal('show');



});
    $(document).on('click','#exportreport',function(){
       var session=$(this).attr('data-session');
    $("#slist").table2excel({
    // exclude CSS class
    // exclude: ".noExl",
    name: "Worksheet1",
    filename: "Consolidated Subject List - "+session+".xls", //do not include extension
    fileext: ".xls", // file extension
    //preserveColors:true
    });
    });

     $(document).on('click','.download',function(){
        var session=$('#session').val();
       var date=$('#date').val();
    $("#slist2").table2excel({
    // exclude CSS class
    // exclude: ".noExl",
    name: "Worksheet1",
    filename: "Student List - "+date+" "+session+".xls", //do not include extension
    fileext: ".xls", // file extension
    //preserveColors:true
    });
    });
  });
  </script>
</body>
</html>
