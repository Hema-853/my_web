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
              <h1 class="m-0">CAT Publish</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
                <li class="breadcrumb-item active">CAT Publish</li>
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
                    <table id="cat" class="table table-bordered table-condensed table-responsive table-hover pretty display" style="width:100%;padding:0px;font-size:14px">
                     <thead>
                       <tr>
                         <th class="col-md-1">S.NO</th>
                           <th class="col-md-4">BRANCH</th>
                           <th class="col-md-2">CAT1</th>
                           <th class="col-md-2">CAT2</th>
                          <th class="col-md-2">CAT3</th>
                       </tr>
                     </thead>
                    </table>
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
         $(document).ready(function(){
           jQuery(function($) {
                  $('.sdb').addClass('active');
                });
		 getinternals();
					$(document).on('click','.action',function(e){
			  e.preventDefault(e);
			 var program=$(this).attr('data-program');
			 var cat=$(this).attr('data-cat');
			 var status=$(this).val();
       if(status==0){ var tt='Unpublish';}
       if(status==1){ var tt='Publish'}
       if(status==2){ var tt='Disable'}
				 var txt="Do you want to "+tt+"?";
				 var btn="Yes, "+tt+"!";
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
					  url:'<?php echo base_url().'admin/cat_publish_update'; ?>',
					  data: {'program':program,'cat':cat,'status':status},
					  dataType:'json',
					  success:function(data){
					     if(data.result==true)
					     {
						  getinternals();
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
				function  getinternals(){
		        $.ajax({
				   type:'post',
				   url:"<?php echo base_url().'admin/get_cat_publish_details'; ?>",
				   dataType:'json',
				   success:function(data){
					   if(data.result==true)
					    {
								   var s = data.cat;
		                 var recordTable=$('#cat').DataTable( {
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
