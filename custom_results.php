<!DOCTYPE html>
<html>
  <head>
   <?php $this->load->view('header')?>
         <link href="<?php echo base_url('assets/css/slimselect.min.css')?>" rel="stylesheet">
  </head>
  <style>
  .table tbody tr td:nth-child(2) {
      text-align: left !important;
  }
        table.dataTable thead tr {
              background-color: #2177c8;
              color: #fff;
            }
        .wlenght{
            width:30%;
        }
        @media screen and (max-width: 1500px) and (min-width: 600px) {
        }
        @media screen and (max-width: 780px){
                    .wlenght{
            width:60%;
        }
        }
        @media screen and (min-width: 760x) and (max-width:1024) {
            .wlenght{
            width:80%;
            }
        }
        @media screen and (max-width: 500px)
        {
            .wlenght{
            width:100%;
            }
        }
        table.dataTable thead tr {
        background-color: #2177c8;
        color: #fff;
      }
      .disabled{
      	cursor:not-allowed;
      	pointer-events: none;
      }
.switch-toggle {
   float: left;
}
.switch-toggle input {
  position: absolute;
  opacity: 0;
}
.switch-toggle input + label {
  padding: 7px;
  float:left;
  color: #fff;
  cursor: pointer;
}
.switch-toggle input:checked + label {
  background: green;
}
.switch-toggle input:focus ~ span a, .switch-toggle input:focus + label {
    outline-width: 0px !important;
    outline-style: none !important;
    outline-color: Highlight;
}
.switch-light.switch-candy input ~ span span:first-child, .switch-light.switch-candy input:checked ~ span span:nth-child(2), .switch-candy input:checked + label {
    color: #ffffff;
    text-shadow: none;
}
.switch-toggle.switch-candy, .switch-light.switch-candy > span {
    background-color: #e74a3b;
  }
  input[type="checkbox"]{
  width: 20px; /*Desired width*/
  height: 20px; /*Desired height*/
  cursor: pointer;
}
  /* .onn,.offf{
        left: 66%;
  } */
  </style>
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
              <h1 class="m-0">Custom Student Results</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
                <li class="breadcrumb-item active">Custom Student Results</li>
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

                    <label class="control-label col-lg-1" for="cycle">Cycle</label>
                    <div class="col-lg-2">
                         <select class="form-control input-sm" name="cycle" id="cycle">
                         </select>
                    </div>
                    <label class="control-label col-lg-1" for="degree">Degree</label>
                       <div class="col-lg-2">
                         <select class="form-control input-sm" name="degree" id="degree">
                           <option value="">Choose Degree</option>
                           <option value="UG">B.E./B.Tech.</option>
                           <option value="PG">M.E./M.Tech.</option>
                           <option value="MBA">M.B.A.</option>
                           <option value="INT">M.Tech. CSE(5 Years Integrated)</option>
                         </select>
                       </div>

                          <label class="control-label col-lg-1" for="Batch">Batch</label>
                             <div class="col-lg-2">
                               <select class="form-control input-sm" name="batch" id="batch">
                               </select>
                             </div>

                             <label class="control-label col-lg-1" for="regno">Register Nos.</label>
                                <div class="col-lg-2">
                                  <select name="regno[]" id="regno" multiple>
                                  </select>
                                </div>

                      </div></br>
                        <div class="row">

                      <label class="control-label col-lg-1" for="sem">Semesters</label>
                    <div class="col-md-2">
                        <select  name="sem[]" id="sem" multiple>
                        </select>
                      </div>

                      <label class="control-label col-lg-1" for="sem">Result</label>
                    <div class="col-md-2">
                        <select  name="res" class="form-control" id="res">
                          <option value="">Select Result</option>
                          <option value="regular">Regular</option>
                            <option value="revaluation">Revaluation</option>
                        </select>
                      </div>

                      <label class="control-label col-lg-1" for="sem">Option</label>
                    <div class="col-md-2">
                        <select  name="option" class="form-control" id="option">
                          <option value="">Select Option</option>
                          <option value="regular">Regular</option>
                            <option value="revised">Revised</option>
                        </select>
                      </div>
                      <!-- <input type="hidden" name="sems" id="sems"> -->

                      <div class="col-lg-1">
                        <button type="button" class="btn btn-primary btn-sm btn-block float-right pdf" name="button">PDF</button>
                      </div>
                      <div class="col-lg-1">
                        <button type="button" class="btn btn-success btn-sm btn-block float-right publish" name="button">Send</button>
                      </div>
                </div>



                    </div><!-- /.container-fluid -->
                  </section>
                  <!-- /.content -->
                </div>
                <!-- /.content-wrapper -->
                </div><!--wrapper -->
               <?php $this->load->view('footer'); ?>
                 <script src="<?php echo base_url(); ?>assets/js/slimselect.min.js"></script>
               <script type="text/javascript">

               $(document).ready(function() {
                 jQuery(function($) {
                 $('.publish').addClass('active');
               });


                jQuery(function($) {
                       $('.sdb').addClass('active');
                     });

                     $.ajax({
                       type: 'post',
                       url: "<?php echo base_url().'Staff/get_cycle'; ?>",
                       dataType: 'html',
                       success: function(data){
                           $('#cycle').html(data);
                       },
                       error: function(data) {
                         console.log(data.responseText);
                       }
                     });
                     $("#cycle").change(function(){
                       reset(1);
                     });
                     $("#degree").change(function(){
                       reset(2);
                       var degree=$(this).val();
                       $.ajax({
                         type: 'post',
                         url: "<?php echo base_url().'Staff/get_batch'; ?>",
                         data:{'degree':degree},
                         dataType: 'html',
                         success: function(data){
                             $('#batch').html(data);
                         },
                         error: function(data) {
                           console.log(data.responseText);
                         }
                       });
                     });

                     new SlimSelect({
                       select: '#regno',
                     placeholder : 'Register Numbers',
                     });

                     $('#batch').change(function(){
                       reset(3);
                       var degree=$('#degree').val();
                       var batch  =$(this).val();
                       $.ajax({
                         type: 'post',
                         url: "<?php echo base_url().'Staff/get_students_batch_degree'; ?>",
                         data:{'degree':degree,'batch':batch},
                         dataType: 'html',
                         success: function(data){
                             $('#regno').html(data);
                         },
                         error: function(data) {
                           console.log(data.responseText);
                         }
                       });
                     });

 $('#regno').change(function(){
    reset(4);
   var cycle=$('#cycle').val();
   var degree=$('#degree').val();
   $.ajax({
     type: 'post',
     url: "<?php echo base_url().'Admin/get_sem_by_cycle'; ?>",
     data:{'degree':degree,'cycle':cycle},
     dataType: 'html',
     success: function(data){
         $('#sem').html(data);
     },
     error: function(data) {
       console.log(data.responseText);
     }
   });
 });

                             new SlimSelect({
                               select: '#regno',
                             placeholder : 'Select Students',
                               onChange: (info) => {
                               var sub = [];
                               for(var i=0;i<info.length;i++){
                                 sub.push(info[i].value);
                               }
                               }
                           });

                           new SlimSelect({
                             select: '#sem',
                           placeholder : 'Select Semesters',
                           });

                           new SlimSelect({
                             select: '#sem',
                           placeholder : 'Select Semesters',
                             onChange: (info) => {
                             var sub1 = [];
                             for(var i=0;i<info.length;i++){
                               sub1.push(info[i].value);
                             }
                             }
                         });


					$(document).on('click','.pdf',function(e){
			  e.preventDefault(e);
        var cycle=$('#cycle').val();
        var degree=$('#degree').val();
        var batch=$('#batch').val();
        var regno=$('#regno').val();
        var sem=$('#sem').val();
        var result=$('#res').val();
        var option=$('#option').val();

			   $.ajax({
				      type:'POST',
					  url:'<?php echo base_url().'admin/custom_results_pdf'; ?>',
					  data: {'cycle':cycle,'degree':degree,'batch':batch,'regno':regno,'sem':sem,'result':result,'option':option},
					  dataType:'json',
					  success:function(data){
				       toastr.success(data.msg,{timeOut: 3000})
					  },
					  error:function(data){
						 toastr.error(data.message,{timeOut: 3000})
					  }
					});
		 });

     $(document).on('click','.publish',function(e){
    e.preventDefault(e);
    var cycle=$('#cycle').val();
    var degree=$('#degree').val();
    var batch=$('#batch').val();
    var regno=$('#regno').val();
    var sem=$('#sem').val();
    var result=$('#res').val();
    var option=$('#option').val();

     $.ajax({
          type:'POST',
        url:'<?php echo base_url().'admin/custom_results_send'; ?>',
        data: {'cycle':cycle,'degree':degree,'batch':batch,'regno':regno,'sem':sem,'result':result,'option':option},
        dataType:'json',
        success:function(data){
           toastr.success(data.msg,{timeOut: 3000})
        },
        error:function(data){
         toastr.error(data.message,{timeOut: 3000})
        }
      });
 });


    function reset(code){
      switch(code){

        case 1: $('#degree').val($("#degree option:first").val());$('#batch').html('');$('#regno').empty('');$('#sem').empty('');break;
        case 2: $('#batch').html('');$('#regno').empty('');$('#sem').empty('');break;
        case 3: $('#regno').empty('');$('#sem').empty('');break;
        case 4: $('#sem').empty('');break;
      }
    }
		   });
      </script>
  </body>
</html>
