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
              <h1 class="m-0">Internal Assessment</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
                <li class="breadcrumb-item active">Internal Assessment</li>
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
            <div class="col-md-8 offset-md-2">
              <div class="row">
               <label class="control-label col-md-2" for="cycle">Choose Cycle</label>
               <div class="col-md-10">
                    <select class="form-control input-sm" name="cycle" id="cycle">
                    </select>
               </div>
             </div><br>
                    <table id="cat" class="table table-bordered table-condensed table-responsive table-hover pretty display" style="width:70%;padding:0px;font-size:14px">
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
		<script>
         $(document).ready(function(){
           jQuery(function($) {
                  $('.admincontroll').addClass('active');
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
                var cycle='<?php echo $this->session->userdata('cycle'); ?>';
               getinternals(cycle);
                 $('#cycle').change(function(){
                   var cycle=$(this).val();
                   $.ajax({
                      type: 'post',
                      url: '<?php echo base_url().'Staff/update_cycle'; ?>',
                      data: {'cycle': cycle},
                      dataType: "json",
                      success: function(data){
                        if(data){
                         getinternals(cycle);
                        }else{
                            $('#cat').html('');
                        }
                      },
                      error: function(data) {
                      }
                    });
                 });
					$(document).on('click','.action',function(e){
			  e.preventDefault(e);
			 var program=$(this).attr('data-program');
       var cycle=$('#cycle').val();
			 var cat=$(this).attr('data-cat');
			 var status=$(this).val();
			   $.ajax({
				      type:'POST',
					  url:'<?php echo base_url().'admin/internal_update'; ?>',
					  data: {'program':program,'cat':cat,'status':status,'cycle':cycle},
					  dataType:'json',
					  success:function(data){
					     if(data.result==true)
					     {
						  getinternals(cycle);
				       toastr.success(data.msg,{timeOut: 3000})
				      }
					  },
					  error:function(data){
						 toastr.error(data.message,{timeOut: 3000})
					  },
					});
		 });
				function  getinternals(cycle){
		        $.ajax({
				   type:'post',
           data:{'cycle':cycle},
				   url:"<?php echo base_url().'admin/get_internal_assessment'; ?>",
				   dataType:'json',
				   success:function(data){
					   if(data.result==true)
					    {
								   var s = data.cat;
		                 var recordTable=$('#cat').DataTable( {
                       stateSave: true,
                        "bDestroy": true,
                         data: s,
                          paging: false,
                          "responsive": true,
                           columns: [
                           {  title: 'S.NO'},
                          {  title: 'BRANCH'},
                            {  title: 'CAT 1'},
                          {  title: 'CAT 2'},
                        {  title: 'CAT 3'},
                          {  title: 'CAT 4'}
                           ]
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
