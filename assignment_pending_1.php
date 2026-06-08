<!DOCTYPE html>
<html>
  <head>
    <?php $this->load->view('header')?>
   </head>
  </head>
  <style>
  .table tbody tr td:nth-child(4),.table tbody tr td:nth-child(5),.table tbody tr td:nth-child(10),table tbody tr td:nth-child(12){
      text-align: left !important;
  }
  table.dataTable thead tr {
  background-color: #2177c8;
  color: #fff;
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
              <h1 class="m-0">Assignment - I Pending Marks</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
                <li class="breadcrumb-item active">Assignment - I Pending Marks</li>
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
              <div class="row">
               <label class="control-label col-md-2" for="cycle">Choose Cycle</label>
               <div class="col-md-10">
                    <select class="form-control input-sm" name="cycle" id="cycle">
                    </select>
               </div>
             </div><br>
				   <table id="cat" class="table table-bordered table-condensed table-responsive table-hover pretty display" style="width:100%;padding:0px;font-size:14px">
				   </table>
                <!-- /.container-fluid -->
                </div>
			</div><br>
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
		<script>
    jQuery(function($) {
           $('.pendingmarks,.asspending').addClass('active');
         });
         $(document).ready(function(){
           function setinterval(){

               var interval =setInterval(function() {
                   $.ajax({
                       type:'POST',
                     url:'<?php echo base_url().'admin/get_progress_2'; ?>',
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

               }, 1000);

           }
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
                       get_pending_mark_entries(cycle);
                         $('#cycle').change(function(){
                           var cycle=$(this).val();
                           $.ajax({
                              type: 'post',
                              url: '<?php echo base_url().'Staff/update_cycle'; ?>',
                              data: {'cycle': cycle},
                              dataType: "json",
                              success: function(data){
                                if(data){
                                 get_pending_mark_entries(cycle);
                                }else{
                                    $('#cat').html('');
                                }
                              },
                              error: function(data) {
                              }
                            });
                         });
				function   get_pending_mark_entries(cycle){
          setinterval();
		        $.ajax({
				   type:'post',
				   url:"<?php echo base_url().'Admin/get_pending_assignment_entries'; ?>",
           data:{'ass':1,'cycle':cycle},
				   dataType:'json',
				   success:function(data){
					   if(data.result==true)
					    {
								   var s = data.ass;
		               var recordTable=$('#cat').DataTable( {
										 stateSave: true,
                      "bDestroy": true,
											 data: s,
											  "responsive": true,
											   columns: [
											   {  title: 'S.NO'},
                         {  title: 'MARKID'},
												{  title: 'STAFFID'},
											    {  title: 'NAME'},
												{  title: 'BRANCH'},
                                                {  title: 'REGULATION'},
												{  title: 'BATCH'},
												{ title: 'SECTION'},
												{ title: 'SEMESTER'},
												{ title: 'SUBJECT'},
												{ title: 'SUB TYPE'},
                        	{ title: 'REASON'}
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
