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
            <h1 class="m-0">Central Valuation for Arrear Exams</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Central Valuation</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <?php
      $attributes = array('target' => '_blank', 'class' =>'form-horizontal');
      echo form_open( base_url().'admin/central_valuation_arrear_pdf', $attributes);?>
                    <div class="row">
                    <div class="col-md-12">
                      <div class="card card-success">
                        <div class="card-header">
                          <h3 class="card-title"> Menu</h3>
                        </div>
                        <div class="card-body">
                    <div class="row">
                      <label class="control-label col-md-1" for="regulation">Regulation</label>
                      <div class="col-md-2">
                        <select name="regulation" id="regulation" class="form-control">
                           </select>
                      </div>
                        <label class="control-label col-md-1" for="regulation">Degree</label>
                      <div class="col-md-2">
                        <select name="degree" id="degree" class="mdb-select md-form  form-control">
                           <option value=''>Degree</option>
                           <option value="UG">UG</option>
                           <option value="PG">PG</option>
                          <option value="MBA">MBA</option>
                           </select>
                      </div>
                      <label class="control-label col-md-1" for="board">Board</label>
                     <div class="col-md-2">
                       <select name="board" id="board" class="mdb-select md-form  form-control">
                          <option value=''>Choose Board</option>
                          <option value="english">English</option>
                          <option value="mathematics">Maths</option>
                          <option value="physics">Physics</option>
                          <option value="chemistry">Chemistry</option>
                          <option value="civil">Civil</option>
                          <option value="mech">Mechanical</option>
                          <option value="eee">EEE</option>
                          <option value="ece">ECE</option>
                          <option value="bme">BME</option>
                          <option value="cse">CSE</option>
                          <option value="chem">Chemical</option>
                          <option value="it">IT</option>
                          <option value="mba">MBA</option>
                          <option value="cse&it">CSE & IT(Python)</option>
                            <option value="general engineering">Genral Engineering(UGE1576)</option>
                          <option value="civil&mech">Civil & Mech(EG)</option>
                          <option value="research">Research(Tamil)</option>
                            <option value="management">Management</option>
                          </select>
                     </div>
                       <label class="control-label col-md-1" for="board">Semester</label>
                     <div class="col-md-2">
                       <select name="sem" id="sem" class="mdb-select md-form"  multiple>
                          <option value=''>Semesters</option>
                          <option value="1">1</option>
                          <option value="2">2</option>
                         <option value="3">3</option>
                         <option value="4">4</option>
                         <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                       <option value="8">8</option>
                       <option value="9">9</option>
                      <option value="10">10</option>
                          </select>
                     </div>
                  </div><br>
                         <div class="row">
                        <label class="control-label col-md-1" for="chairman">Chairman:</label>
                         <div class="col-md-2">
                        <select name="chairman" id="chairman" class="form-control">
                            <option value="20200065" selected>Narasimman S</option>
                         </select>
                       </div>

                     <label class="control-label col-md-1" for="startdate">Valuation Start Date</label>
                     <div class="col-md-1">
                         <input class="datepicker form-control" id="startdate" name="startdate" type="text" size="40" autocomplete="off">
                     </div>
                     <label class="control-label col-md-1" for="examstartdate">Exams From</label>
                     <div class="col-md-2">
                         <input class="datepicker form-control" id="examstartdate" name="examstartdate" type="text" size="40" autocomplete="off">
                     </div>
                     <label class="control-label col-md-1" for="estartdate">Exams To</label>
                     <div class="col-md-2">
                         <input class="datepicker form-control" id="examenddate" name="examenddate" type="text" size="40" autocomplete="off">
                     </div>
                      <div class="col-md-1">
                       <button  type="button" class="btn cell-green btn-sm btn-flat btn-block change">Submit</button>
                       </div>
                     </div>
                     <div class="row text-center text-danger">
                       <div class="col-md-12">
                         <?php echo validation_errors(); ?>
                       </div>
                     </div>

                  </div>

               </div>
              </div>
      </div><br>
      <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <table id="slist" class="table table-bordered table-condensed table-hover">

              </table>
              </div>
      </div>
      <input type="hidden" name="selected" id="selected">
       <button  type="submit" class="btn btn-primary float-right btn-sm btn-flat  submit d-none"  value="submit">Submit</button>

      <?php echo form_close(); ?>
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
             jQuery(function($) {
                    $('.valuation').addClass('active');
                  });
                  jQuery(function($) {
                         $('.exam_reports').addClass('active');
                       });
      $(function () {
    $('.datepicker').datepicker({
        format: 'dd-M-yyyy'
      });
  });
  $.ajax({
    type: 'post',
    url: "<?php echo base_url().'Admin/get_regulation_sublink'; ?>",
    dataType: 'html',
    success: function(data){
        $('#regulation').html(data);
    },
    error: function(data) {
      console.log(data.responseText);
    }
  });


new SlimSelect({
  select: '#sem',
placeholder : 'Select Semester',
  onChange: (info) => {
  var sub = [];
  for(var i=0;i<info.length;i++){
    sub.push(info[i].value);
  }
  document.getElementById("selected").value =  sub;
  }
});
$('.change').click(function(){
   var regulation=$("#regulation").val();
   var degree=$("#degree").val();
   var board=$("#board").val();
   var chairman=$("#chairman").val();
   var startdate=$("#startdate").val();
   var start=$("#examstartdate").val();
   var end=$("#examenddate").val();
      var sem=$("#selected").val();
      if(regulation=='' || degree=='' || board=='' || chairman=='' || startdate=='' || start=='' || end=='' || sem==''){
        feedback(2,"Error!",'Please select all inputs');
         $(".submit").addClass('d-none');
           $("#slist").html('');
      }else{
           $(".submit").addClass('d-none');
        $.ajax({
          type:'POST',
          url:"<?php echo base_url().'Admin/central_valuation_arrear' ?>",
          data:{'degree':degree,'regulation':regulation,'board':board,'sem':sem,'chairman':chairman,'startdate':startdate,'examstartdate':start,'examenddate':end},
          dataType: 'json',
          success:function(data) {
            if(data.result==true){
               feedback(1,"Success!",'Data Found');
              $("#slist").html(data.table);
               $(".submit").removeClass('d-none');
              //selectslim();
            }else{
                $("#slist").html('');
              feedback(2,"Error!",'No data Found');
              $(".submit").addClass('d-none');
            }

          },complete: function (data) {
           selectslim();
          }
        });
      }

});
function selectslim(){
  $('.faculty').each(function() {
      var k=this.id;
      var s=$(this).attr("data-id");
      var type=$(this).attr("data-type");
      id='#'+k;
    //  if(type==1){
        new SlimSelect({
          select: id,
        placeholder : 'Select Staff',
          onChange: (info) => {
          var sub = [];
          for(var i=0;i<info.length;i++){
            sub.push(info[i].value);
          }
            document.getElementById(s).value =  sub;
          }
      });
      //}

  });
}

$(document).on('change', '.faculty', function() {
    var k=this.id;
    var s=$(this).attr("data-id");
    var type=$(this).attr("data-type");
    var val=$(this).val();
    id='#'+k;
   if(type==0){
     new SlimSelect({
       select: id,
     placeholder : 'Select Staff'

   });

   var sub = [];
     sub.push(val);
      document.getElementById(s).value =  sub;
    }

});

// $(document).on('change', '.handle', function() {
//     var s=$(this).attr("data-id");
//     var val=$(this).val();
//     var sub = [];
//       sub.push(val);
//       document.getElementsByClassName(s).value =  sub;
//    });

  });
  </script>
</body>
</html>
