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
          <div class="col-sm-6"><h1 class="m-0">Student Course Registration Data</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Student Course Registration Data</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div id="allcontent">  
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card card-success">
                        <div class="card-header"><h3 class="card-title">Registration Report</h3></div>
                        <div id="alldatadiv" class="card-body">

                            <form id="download_course_data" method="post" enctype="multipart/form-data">
                                <div class="form-group">                 
                                    <div class="row">
                                        <label class="control-label " for="cycle">Cycle</label>
                                        <div class="col-md-3"><select class="form-control input-sm" name="cycle" id="cycle"></select></div>

                                        <label class="control-label" for="degree">Degree</label>
                                        <div class="col-md-3">
                                        <select class="form-control input-sm" name="degree" id="degree">
                                            <option>Choose Degree</option>
                                            <option value="UG">B.E/B.Tech</option>
                                            <option value="PG">M.E/M.Tech/PhD/M.Tech Intgr.</option>
                                            <option value="MBA">MBA</option>
                                        </select>
                                        </div> 

                                        <label class="control-label " for="sem">Semester</label>
                                        <div class="col-md-3"><select class="form-control input-sm" name="sem" id="sem"></select></div> 
                                    </div> <br>

                                    <div class="row">
                                        <div class="col-md-4">
                                                <button type="submit" class="btn btn-success btn-block" style="background-color:#6495ED;" id="download_course_registration" name="download_course_registration">Student Course Registration Download</button>
                                        </div>
                                        <div class="col-md-4">
                                                <button type="submit" class="btn btn-success btn-block" style="background-color:#5F9EA0;" id="download_sublink" name="download_sublink">Sublink Download</button>
                                        </div>                          
                                    </div><br><br>
                                </div>
                                  <table id="studentcourse" class="table table-bordered table-condensed table-hover d-none" style="width:auto;margin-left:200px;font-size:14px"></table><br>
                                <table id="sublink" class="table table-bordered table-condensed table-hover" style="width:auto;margin-left:200px;font-size:14px"></table>								
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br><br>

    <div id="regnocontent">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card card-success">
                        <div class="card-header"><h3 class="card-title">Register Number Wise Report</h3></div>
                            <div id="regnodiv" class="card-body d-none" >

                                <form id="regno_download_course_data" method="post" enctype="multipart/form-data">
                                    <div class="form-group">                 
                                        <div class="row">
                                            <label class="control-label " for="regnocycle">Cycle</label>
                                            <div class="col-md-3"><select class="form-control input-sm" name="regnocycle" id="regnocycle"></select></div>

                                            <label class="control-label" for="regno" style="padding-left:20px; padding-right:15px;">Register No.</label>
                                            <div class="row" style="float:right;">
                                                    <input class="form-control" name="regno" id="regno" style="width:250px;" placeholder="Enter Register Number">
                                                    <input class="form-control" name="stdname" id="stdname" style="width:300px;margin-left:10px;" placeholder="Student Name">
                                            </div>
                                        </div> <br>
                                
                                        <div class="row">
                                            <div class="col-md-4">
                                                    <button type="submit" class="btn btn-success btn-block" style="background-color:#6495ED;" id="regnodownload_course_registration" name="regnodownload_course_registration">Student Course Registration Download</button>
                                            </div>
                                            <div class="col-md-4">
                                                    <button type="submit" class="btn btn-success btn-block" style="background-color:#5F9EA0;" id="regnodownload_sublink" name="regnodownload_sublink">Sublink Download</button>
                                            </div>                          
                                        </div><br><br>
                                    </div>
									  <table id="studentcourse" class="table table-bordered table-condensed table-hover" style="width:auto;margin-left:200px;font-size:14px"></table><br>
                                    <table id="sublink" class="table table-bordered table-condensed table-hover d-none" style="width:auto;margin-left:200px;font-size:14px"></table>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
  </div>
<?php $this->load->view('footer'); ?>
  <script>
  $(document).ready(function(){

    $.ajax({
        type: 'post',
        url: "<?php echo base_url().'Admin_second/get_cycle'; ?>",
        dataType: 'html',
        success: function(data){
            $('#cycle').html(data);
            $('#regnocycle').html(data);
        },
        error: function(data) {
          console.log(data.responseText);
        }
    });

    $('#degree').change(function(){
        $('#sem').empty();
        $('#sem').append('<option>Choose Semester</option>');
        var cycle=$('#cycle').val();
        var month = cycle.substr(5,2);
        var degree = $(this).val();

        if(month == 11)
        { 
            if(degree == 'UG'){
                $('#sem').append('<option value="1">1</option><option value="3">3</option><option value="5">5</option><option value="7">7</option>');
            }
            else if(degree == 'PG') {
                $('#sem').append('<option value="1">1</option><option value="3">3</option><option value="5">5</option><option value="7">7</option><option value="9">9</option>');
            }
            else {
                $('#sem').append('<option value="1">1</option><option value="3">3</option>');

            }
        }else{
            if(degree == 'UG'){
                $('#sem').append('<option value="2">2</option><option value="4">4</option><option value="6">6</option><option value="8">8</option>');

            }
            else if(degree == 'PG') {
                $('#sem').append('<option value="2">2</option><option value="4">4</option><option value="6">6</option><option value="8">8</option><option value="10">10</option>');

            }
            else {
                $('#sem').append('<option value="2">2</option><option value="4">4</option>');
            }
        }
       
    });

    $('#sem').change(function(){
       if(sem)
       {
           window.swal({
                title: "Loading Data...",
                text: "Please wait",
                imageUrl: "https://www.boasnotas.com/img/loading2.gif",
                allowOutsideClick: false
           });
           $.ajax ({ 
                    type: 'post',
                    url: "<?php echo base_url().'Admin_second/get_course_registration'; ?>",
                    data :$("#download_course_data").serialize(),
                    dataType: 'html',
                    success: function(data){
                        $('#studentcourse').html(data);
                        $.ajax ({ 
                                type: 'post',
                                url: "<?php echo base_url().'Admin_second/get_sublink'; ?>",
                                data :$("#download_course_data").serialize(),
                                dataType: 'html',
                                success: function(data){
                                    $('#sublink').html(data);
                                    window.swal({
                                        title: "Success!",
                                        timer: 1000
                                    });
                                },
                                error: function(data) {
                                    console.log(data.responseText);
                                }     
                        }); 
                    },
                    error: function(data) {
                      console.log(data.responseText);
                    }     
           });

           
       }
    });

    $('#regnocontent').click(function() {
            $('#alldatadiv').addClass('d-none'); 
            $('#regnodiv').removeClass('d-none'); 
    });

    $('#allcontent').click(function() {
            $('#alldatadiv').removeClass('d-none'); 
            $('#regnodiv').addClass('d-none'); 
    });

    $('#regno').change(function(){
          
          var regno =$('#regno').val();
          $.ajax({
              type: 'post',
              url: "<?php echo base_url().'Clerk/get_stdname'; ?>",
              data:{'regno':regno},
              dataType: 'html',
              success: function(data){
                  if(data)$('#stdname').val(data);
              },
          });

          if(regno)
          {
                window.swal({
                    title: "Loading Data...",
                    text: "Please wait",
                    imageUrl: "https://www.boasnotas.com/img/loading2.gif",
                    allowOutsideClick: false
                });
                $.ajax ({ 
                        type: 'post',
                        url: "<?php echo base_url().'Admin_second/get_course_registration'; ?>",
                        data :$("#regno_download_course_data").serialize(),
                        dataType: 'html',
                        success: function(data){
                            $('#studentcourse').html(data);
                        },
                        error: function(data) {
                            console.log(data.responseText);
                        }     
                });

                $.ajax ({ 
                        type: 'post',
                        url: "<?php echo base_url().'Admin_second/get_sublink'; ?>",
                        data :$("#regno_download_course_data").serialize(),
                        dataType: 'html',
                        success: function(data){
                            $('#sublink').html(data);
                            window.swal({
                                title: "Success!",
                                timer: 1000
                            });
                        },
                        error: function(data) {
                            console.log(data.responseText);
                        }     
                }); 
          }
      });

    $(document).on('click','#download_course_registration',function(){
      
            var cycle =$('#cycle').val();
            var sem =$('#sem').val();
            var degree =$('#degree').val();
            $("#studentcourse").table2excel({
                   // exclude CSS class
                   exclude: ".noExl",
                   name: "Worksheet1",
                   filename: "Student_Course_Registration_"+cycle+" "+degree+" "+sem+" Sem.xls", //do not include extension
                   fileext: ".xls", // file extension
                   //preserveColors:true
             });
    });

    $(document).on('click','#download_sublink',function(){
      
            var cycle =$('#cycle').val();
            var sem =$('#sem').val();
            var degree =$('#degree').val();
            $("#sublink").table2excel({
                   //exclude CSS class
                   exclude: ".noExl",
                   name: "Worksheet1",
                   filename: "Sublink_"+cycle+" "+degree+" "+sem+" Sem.xls", //do not include extension
                   fileext: ".xls", // file extension
                   //preserveColors:true
             });
    });

    $(document).on('click','#regnodownload_course_registration',function(){
      
            var regno =$('#regno').val();
            var cycle =$('#cycle').val();
            var sem =$('#sem').val();
            var degree =$('#degree').val();
            $("#studentcourse").table2excel({
                   // exclude CSS class
                   exclude: ".noExl",
                   name: "Worksheet1",
                   filename: "Student_Course_Registration_"+regno+" "+cycle+"Sem.xls", //do not include extension
                   fileext: ".xls", // file extension
                   //preserveColors:true
             });
    });

    $(document).on('click','#regnodownload_sublink',function(){
      
            var regno =$('#regno').val();
            var cycle =$('#cycle').val();
            var sem =$('#sem').val();
            var degree =$('#degree').val();
            $("#sublink").table2excel({
                   //exclude CSS class
                   exclude: ".noExl",
                   name: "Worksheet1",
                   filename: "Sublink_"+regno+" "+cycle+".xls", //do not include extension
                   fileext: ".xls", // file extension
                   //preserveColors:true
             });
    });
  });
  </script>
</body>

</html>
