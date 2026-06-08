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
            <h1 class="m-0">Central Valuation Evaluator Details</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">>Central Valuation Evaluator Details</li>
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
                  <form class="form_horizontal">
                    <div class="row">
                      <label class="control-label col-md-1" for="regulation">Regulation</label>
                      <div class="col-md-2">
                        <select name="regulation" id="regulation" class="form-control">
                           </select>
                      </div>
                        <label class="control-label col-md-1" for="regulation">Degree</label>
                      <div class="col-md-1">
                        <select name="degree" id="degree" class="mdb-select md-form  form-control">
                           <option value=''>Degree</option>
                           <option value="UG">UG</option>
                           <option value="PG">PG</option>
                          <option value="MBA">MBA</option>
                           </select>
                      </div>
                     <label class="control-label col-md-1" for="examstartdate">Exams From</label>
                     <div class="col-md-2">
                         <input class="datepicker form-control" id="examstartdate" name="examstartdate" type="text" size="40" autocomplete="off" >
                     </div>
                     <label class="control-label col-md-1" for="examenddate">Exams To</label>
                     <div class="col-md-2">
                         <input class="datepicker form-control" id="examenddate" name="examenddate" type="text" size="40" autocomplete="off" >
                     </div>
                      <div class="col-md-1">
                       <button  type="button" class="btn cell-green btn-sm btn-flat btn-block change"  value="submit">Submit</button>
                       </div>
                     <div class="row text-center text-danger">
                       <div class="col-md-12">
                         <?php echo validation_errors(); ?>
                       </div>
                    </div>
                  </div>
               </div>
               <table  id="tab" class="table table-bordered table-condensed table-hover d-none" style="width:100%;padding:3px;font-size:14px">
                 <thead>
                  <tr>
                    <td>Email ID</td>
                    <td>Subject Code</td>
                    <td>Cycle</td>
                </>
                 </thead>
                 <tbody id="edetails">
                 </tbody>
               </table>
                    </form>
              </div><br><br>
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
$('.change').click(function(e){
  e.preventDefault();
   var degree=$("#degree").val();
   var regulation=$("#regulation").val();
   var start=$('#examstartdate').val();
   var end=$('#examenddate').val();
   $.ajax({
     method:'POST',
     data:{'degree':degree,'regulation':regulation,'examstartdate':start,'examenddate':end},
     url:"<?php echo base_url().'Admin/central_valuation_evaluator_details'; ?>",
     dataType:'JSON',
     success:function(data){
       if(data.result==true){
         $('#edetails').html(data.tab);
         toastr.success(data.msg,{timeOut: 3000})
           var html = document.querySelector('tab');
         export_table_to_csv(html, degree+ " Central Valuation Evaluator Details "+".csv",'tab');
       }else{
         toastr.error(data.msg,{timeOut: 3000})
       }
     },
     error:function(data){
         console.log(data.responseText);
     }
   });
});
function download_csv(csv, filename) {
var csvFile;
var downloadLink;
// CSV FILE
csvFile = new Blob([csv], {type: "text/csv"});
// Download link
downloadLink = document.createElement("a");
// File name
downloadLink.download = filename;
// We have to create a link to the file
downloadLink.href = window.URL.createObjectURL(csvFile);
// Make sure that the link is not displayed
downloadLink.style.display = "none";
// Add the link to your DOM
document.body.appendChild(downloadLink);
// Lanzamos
downloadLink.click();
}
function export_table_to_csv(html, filename, tab) {
var csv = [];
var rows = document.querySelectorAll("#"+tab+" tr");
for (var i = 0; i < rows.length; i++) {
var row = [], cols = rows[i].querySelectorAll("td, th");
for (var j = 0; j < cols.length; j++)
row.push(cols[j].innerText);
csv.push(row.join(","));
}
// Download CSV
download_csv(csv.join("\n"), filename);
}
  });
  </script>
</body>
</html>
