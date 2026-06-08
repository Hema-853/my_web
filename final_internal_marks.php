<!DOCTYPE html>
<html>
  <head>
   <?php $this->load->view('header')?>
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
              <h1 class="m-0">Publish Final Internal Marks</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
                <li class="breadcrumb-item active">Publish Final Internal Marks</li>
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
                    <table id="result" class="table table-bordered table-condensed table-responsive table-hover pretty display" style="width:100%;padding:0px;font-size:14px">
                     <thead>
                       <tr>
                         <th class="col-md-2">S.No</th>
                           <th class="col-md-4">Branch</th>
                           <th class="col-md-1">Batch</th>
                           <th class="col-md-1">Section</th>
                            <th class="col-md-2">Regulation</th>
                            <th class="col-md-2">Publish</th>
                       </tr>
                     </thead>
                    </table>
                      </div>
                        </div>
                        <input type="hidden" name="branch" id="branch">
                        <input type="hidden" name="batch" id="batch">
                        <input type="hidden" name="section" id="section">
                          <input type="hidden" name="regulation" id="regulation">
                        <div class="row"  style="bottom: 0 !important;  position: -webkit-sticky !important;  position: sticky !important;">
                          <div class="col-md-12">
                          <div class="progress">
                            <div class="progress-bar" id="progressbar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%">
                            0%
                            </div>
                          </div>
                            <p id="progress-msg"></p>
                        </div>
                       </div>
                    </div><!-- /.container-fluid -->
                  </section>
                  <!-- /.content -->
                </div>
                <!-- /.content-wrapper -->
                </div><!--wrapper -->
               <?php $this->load->view('footer'); ?>
               <script type="text/javascript">

               var interval=null;
               $(document).ready(function() {
                 function setinterval(){

                     var interval =setInterval(function() {
                       var branch=$('#branch').val();
                       var batch  =$('#batch').val();
                       var section=$('#section').val();
                       if(branch=='' && batch==''){
                       }else{
                         $.ajax({
                             type:'POST',
                             data:{'program':branch,'batch':batch,'section':section,'tab':'progress_final_internal_marks'},
                           url:'<?php echo base_url().'admin/get_progress'; ?>',
                           dataType:'json',
                           async:true,
                           cache:false,
                           success:function(data){
                             var progress=data.progress;
                             var msg=data.msg;
                             $('#progressbar').css('width',progress+'%').attr('aria-valuenow', progress);
                             $('#progressbar').text(progress+'%');
                                $('#progress-msg').text(msg);
                                if(data.progress==100){
                                  clearInterval(interval);
                                  return;
                                }
                           }
                         });
                       }
                     }, 1000);

                 }

           jQuery(function($) {
                  $('.publish_marks').addClass('active');
                });
		  get_final_internal_marks();
					$(document).on('click','.action',function(e){
			  e.preventDefault(e);
			 var program=$(this).attr('data-program');
			 var batch=$(this).attr('data-batch');
       var section=$(this).attr('data-section');
       var regulation=$(this).attr('data-regulation');
			 var status=$(this).val();
       $("#branch").val(program);
       $("#batch").val(batch);
       $("#section").val(section);
       if(status==0){ var tt='Unpublish';}
       if(status==1){ var tt='Publish'}
				 var txt="Do you want to "+tt+"?";
				 var btn="Yes, "+tt+"!";
         setinterval();
			 swal({
					title: "Are you sure?",
					 text: txt,
					 type: "warning",
					 showCancelButton: true,
					 confirmButtonColor: "#DD6B55",
					 confirmButtonText: btn,
					 closeOnConfirm: true
				   }, function(){
			   $.ajax({
				      type:'POST',
					  url:'<?php echo base_url().'admin/publish_final_internal_marks'; ?>',
					  data: {'program':program,'batch':batch,'section':section,'regulation':regulation,'status':status},
					  dataType:'json',
					  success:function(data){
					     if(data.result==true)
					     {
						   get_final_internal_marks();
				       toastr.success(data.msg,{timeOut: 3000})
             }else{
               toastr.success(data.msg,{timeOut: 3000})
             }
					  },
					  error:function(data){
						 toastr.error(data.message,{timeOut: 3000})
					  },
					complete: function() {
					  swal.close();
					}
					});
		 });
		 });
				function    get_final_internal_marks(){
		        $.ajax({
				   type:'post',
				   url:"<?php echo base_url().'admin/get_final_internal_marks'; ?>",
				   dataType:'json',
				   success:function(data){
					   if(data.result==true)
					    {
								   var s = data.tab;
		                 var recordTable=$('#result').DataTable( {
												 stateSave: true,
                      "bDestroy": true,
											 data: s,
											  "responsive": true
										  } );
										 // toastr.success(data.msg, 'Success', {timeOut: 5000})
						}
                        else if(data.status==false){
							 toastr.error(data.message, 'Error', {timeOut: 2000})
				       }
				   },
					   error:function(error)
					   {
						    toastr.error(error.message, 'Error', {timeOut: 2000})
					   }
        });
		}
		   });
      </script>
  </body>
</html>
