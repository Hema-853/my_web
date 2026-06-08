<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>


  <?php $this->load->view('header'); ?>

    <style>
 /*   .table tbody tr td:nth-child(4) {
      text-align: left !important;
    } */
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
       width: 35px;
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
        color:#000000 !important;
        font-weight: 600 !important;
    }
    .cell-9,.cell-14,.cell-48 {
    color: #000000 !important;
}
    #slist td {
        padding: 0.5rem !important;
    }
    .input {
      color: #040000 !important;
      text-align: center;
      font-weight: 700;
      border:0.5px;
      cursor: pointer;
    }
    .KS {
    margin-left: -16px !important;
    vertical-align: middle;
    text-align-last:left;
    height: 25px;
    border-radius: 5px;
    -webkit-appearance: none;
     -moz-appearance: none;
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
     color: #ffffff !important;
    }
    .table-hover tbody tr:hover {
       color: #ffffff !important;
       /*font-weight: 600 !important;*/
    }
    /* .table-bordered td:nth-child(3){
       text-align: left !important;
    } */
    .table-bordered tbody td {
       border: 1px solid #d3d3d3 !important;
}

  table thead {
    position: -webkit-sticky !important;
    position: sticky !important;
    top: 0 !important;
    z-index: 1;
  }

  .courseregister {
   border: hidden;
   background-color:#f8f9fa !important;
   font-size:15px;
}
.checkmark {
  position: relative;
  height: 15px;
  width: 15px;
  top: 3px;
  left:3px;
}
.targetbutton {
    background-color: #36454F ;
   text-align:center;
   color: #ffffff;
   width:180px;
   margin:20px;

}
.swal_Custom > .sa-button-container > .cancel {
   background-color: #d9534f;
   border-color: #d9534f;
}
.swal_Custom > .sa-button-container > .cancel:hover {
   background-color: #d9534f;
   border-color: #d9534f;
}

.datepicker {
    z-index: 1000; /* Higher z-index to ensure it appears above other elements */
}

    </style>
   <!-- Select2 CSS -->
   <link href="<?= base_url() ?>assets/select2/dist/css/select2.min.css" rel="stylesheet" />

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

   <!-- jQuery library -->
   <script src="<?= base_url() ?>assets/jquery-3.3.1.min.js"></script>

   <!-- Select2 JS -->
   <script src="<?= base_url() ?>assets/select2/dist/js/select2.min.js"></script>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
   
   <script src="table2excel.js"></script>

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
<form action="" id="ext_mail_form" class="needs-validation form-horizontal" role="form">
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                             <div class="col-sm-6">
                                <h1 class="m-0">QP Sending Internal/External Faculty</h1>
                             </div><!-- /.col -->
                             <div class="col-sm-6">
                                 <ol class="breadcrumb float-sm-right">
                                  <li class="breadcrumb-item"><a href="<?php echo base_url().'COPO/dashboard'; ?>">Home</a></li>
                                  <li class="breadcrumb-item active">External staff finalising</li>
                                 </ol>
                             </div><!-- /.col -->
                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div><!-- /.content-header -->
                
                <!-- Main content -->
                <section name = "student" class="content">
                     <div class="container-fluid">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="card card-success">
                              <div class="card-header"></div>
                              <div class="card-body">
                                    
                                     <div class="row">
                                               
                                        <label class="control-label col-lg-1" for="cycle">Cycle</label>
                                        <div class="col-lg-3">
                                                <select class="form-control input-sm" name="cycle" id="cycle">
                                                </select>
                                        </div>

                                        <label class="control-label col-lg-1" for="degree">Degree</label>
                                        <div class="col-lg-3">
                                                <select class="form-control input-sm" name="degree" id="degree">
                                                </select>
                                        </div>

                                        <label class="control-label col-lg-1" for="branch">Branch</label>
                                        <div class="col-lg-3">
                                                <select class="form-control input-sm" name="branch" id="branch">
                                                </select>
                                        </div>
                                        <br><br>
                                        <label class="control-label col-lg-1" for="batch">Batch</label>
                                        <div class="col-lg-3">
                                                <select class="form-control input-sm" name="batch" id="batch">
                                                </select>
                                        </div>

                                        <label class="control-label col-lg-1" for="lastdate">Last Date</label>
                                        <div class="col-lg-3">
                                            <input class="form-control" type="text" id="lastdate" placeholder="Select last date">
                                        </div>

                                     </div>
                                  
                              </div>
                            </div>
                          </div>
                        </div>
                     </div>
                </section>

                      <div class="row">
                            <div align="center" name="coursediv" id="coursediv" class="col-sm-12 col-md-12 col-lg-12 col-xl-12" align>
                                        <table id="subjectdata" class="table table-bordered table-condensed table-hover" style="width:auto;"></table>
                                        
                                        <button type="submit" class="form-control input-sm targetbutton d-none" style="width:250px;" name="btnMail" id="btnMail">Send Mail</button> 

                            </div>
                        </div>  
                  
               
            </div><!-- /.content-wrapper -->
      </form>
    </div><!--wrapper -->
    
<?php $this->load->view('footer');?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript">

$(document).ready(function() 
{ 

      $("#lastdate").datepicker({
          format: "dd-mm-yyyy",
          autoclose: true,
          todayHighlight: true,
          startDate: 'today'
      }).on('show', function(e) {
                var $input = $(this);
                var offset = $input.offset();
                var height = $input.outerHeight();
                $('.datepicker').css({
                    top: offset.top + height,
                    left: offset.left
                });
      });

      $("#subject").select2();
      $.ajax({
            type: 'post',
            url: "<?php echo base_url().'Admin_second/get_cycle'; ?>",
            dataType: 'html',
            success: function(data){
                $('#cycle').html(data);
            },
            error: function(data) {
              console.log(data.responseText);
            }
      });

      $('#cycle').change(function(){
            var cycle  =$('#cycle').val();
            $.ajax ({ 
                type: 'post',
                url: "<?php echo base_url().'Admin_second/get_degree'; ?>",
                dataType: 'html',
                success: function(data){
                    $('#degree').html(data);
                },
                error: function(data) {
                  console.log(data.responseText);
                }     
            });     
      });

      $('#degree').change(function(){
            var degree  =$('#degree').val();
            $.ajax ({ 
                type: 'post',
                url: "<?php echo base_url().'Admin_second/get_branch'; ?>",
                data:{'degree':degree},
                dataType: 'html',
                success: function(data){
                    $('#branch').html(data);
                },
                error: function(data) {
                  console.log(data.responseText);
                }     
            });     
      });

      $('#branch').change(function(){
            var cycle  =$('#cycle').val();
            var degree  =$('#degree').val();
            var branch  =$(this).val();
            $.ajax ({ 
                type: 'post',
                url: "<?php echo base_url().'Admin_second/get_batch'; ?>",
                data:{'cycle':cycle,'degree' : degree,'branch' :branch},
                dataType: 'html',
                success: function(data){
                    $('#batch').html(data);
                },
                error: function(data) {
                  console.log(data.responseText);
                }     
            });     
      });

      $('#batch').change(function(){
            var cycle  =$('#cycle').val();

            $.ajax ({ 
                type: 'post',
                url: "<?php echo base_url().'Admin_second/get_sub_data'; ?>",
                data :$("#ext_mail_form").serialize(),
                dataType: 'json',
                success: function(data){
                    $('#subjectdata').html(data.table);
                    $('#subjects').html(data.subjects);

                    var subjectarray = data.subjects;
                    subjectarray.forEach(function(subject)
                    {                   
                        $.ajax ({ 
                                type: 'post',
                                url: "<?php echo base_url().'Admin_second/get_sub_faculty'; ?>",
                                data:{'cycle':cycle,'subject' : subject},
                                dataType: 'json',
                                success: function(data){
                                    $('#extstaff_'+subject).val(data.extstaff);  
                                    $('#extstaff_'+subject).attr('extid', data.extstaffid);

                                    document.getElementById('check['+subject+']').disabled = false;
                                     
                                    $('#btnMail').removeClass('d-none');  
                                },
                                error: function(data) {
                                  console.log(data.responseText);
                                }     
                        });
                    });
                },
                error: function(data) {
                  console.log(data.responseText);
                }     
            });     
      });

      /* $(document).on('change','.selextstaff',function()
      {    
            var cycle  =$('#cycle').val();
            var branch  =$('#branch').val();
            var lastdate  =$('#lastdate').val();
            var batch  =$('#batch').val();
            var regulation  =$('#regulation').val();
            var sem  =$('#sem').val();

            var subject=  $(this).attr('selsubject');
            var extstaff= $('option:selected',this).val();
            var intstaff=  $('#intstaff_'+subject).attr('intid');

            document.getElementById('check['+subject+']').disabled = false;

            $.ajax ({ 
                type: 'post',
                url: "<?php echo base_url().'Admin_second/set_session_qpmail'; ?>",
                data:{'cycle':cycle,'branch' :branch,'subject' : subject,'batch' :batch,'regulation' :regulation,'sem' :sem,'lastdate' :lastdate,'extstaffid':extstaff},
                success: function(data){ 
                    $.ajax ({ 
                            type: 'post',
                            url: "<?php echo base_url().'Admin_second/qporder_pdf'; ?>", 
                    });
                },
                error: function(data) {
                    console.log(data.responseText);
                }     
            });  
      }); */

      $(document).on('click','.extstaffcheck',function()
      {
            if ($(this).is(':checked')) {
                var cycle  =$('#cycle').val();
                var subject=  $(this).attr('checksubject');
                var extstaff=  $('#extstaff_'+subject).attr('extid');

                $.ajax ({ 
                        type: 'post',
                        url: "<?php echo base_url().'Admin_second/check_mail_history'; ?>",
                        data:{'cycle':cycle,'subject' : subject,'extstaffid':extstaff},
                        dataType: 'html',
                        success: function(data){
                            if($.trim(data) == 1)
                            {
                                document.getElementById('check['+subject+']').disabled = true;
                                swal('Warning','Mail already Sent','warning')
                            }else{
                                document.getElementById('check['+subject+']').disabled = false;
                            }
                        },
                        error: function(data) {
                            console.log(data.responseText);
                        }     
                });
            }
      }); 


      $('#btnMail').on('click',function (e){
          e.preventDefault(); 

          var cycle  =$('#cycle').val();
          var branch  =$('#branch').val();
          var lastdate  =$('#lastdate').val();
          var regulation  =$('#regulation').val();
          var batch  =$('#batch').val();
          var sem  =$('#sem').val();
   
          swal({
                title: "Warning",
                text: "!!! ACTION CANNOT BE RETRIEVED, <br><br>please make sure you have chosen the correct faculty details, Mail will be send when you click Proceed",
                html: true,
                customClass: 'swal_Custom',
                confirmButtonColor: '#007500',
                confirmButtonText: 'Proceed',
                cancelButtonColor: "#d9534f",
                cancelButtonText: 'Cancel',
                showCancelButton: true,
                closeOnConfirm: false,
                closeOnCancel: true
          },
          function(isConfirm){

                if (isConfirm){
                    
                    $('.extstaffcheck:checked').each(function() {
                            swal({
                               title: "Sending...",
                               text: "Please wait",
                               imageUrl: "https://www.boasnotas.com/img/loading2.gif"
                            });
                            var subject=  $(this).attr('checksubject');
                            var extstaff=  $('#extstaff_'+subject).attr('extid');
                            var intstaff=  $('#intstaff_'+subject).attr('intid');

                            $.ajax ({ 
                                type: 'post',
                                url: "<?php echo base_url().'Admin_second/qporder_pdf'; ?>",
                                data:{'cycle':cycle,'branch' :branch,'subject' : subject,'batch' :batch,'regulation' :regulation,'sem' :sem,'lastdate' :lastdate,'extstaffid':extstaff},
                                success: function(data){ 
                                        $.ajax ({ 
                                            type: 'post',
                                            url: "<?php echo base_url().'Admin_second/send_staff_mail'; ?>",  
                                            data:{'cycle':cycle,'branch' :branch,'subject' : subject,'regulation' :regulation,'lastdate' :lastdate,'extstaffid':extstaff,'intstaffid':intstaff},
                                            dataType: 'json',
                                            success: function(data){
                                                if(data.result == true) {
                                                    swal("Success","Mail Sent","success");
                                                }
                                                else{
                                                    swal("Error","Mail Not Sent for "+data.subnotsent,"error")
                                                }    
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
                    });
                }           
          });  
      });
});


</script>

</body>
</html>


