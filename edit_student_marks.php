<!DOCTYPE html>
<html>
<head>
<?php $this->load->view('header'); ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
  <style media="screen">
  input[type=number] {
    -moz-appearance: textfield;
  }
  input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
.modal-xl {
    max-width: 100%;
    margin: 0;
    top: 0;
    bottom: 0;
    left: 0;
    right: 0;
    display: flex;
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
            <h1 class="m-0">Edit Student Marks</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Edit Marks</li>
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
         <!-- left column -->
         <div class="col-md-8 offset-md-2">
           <!-- general form elements -->
           <div class="card card-danger">
             <div class="card-header">
               <h3 class="card-title">Student Details</h3>
             </div>
             <div class="card-body">
               <div class="row">
                <label class="control-label col-md-2" for="cycle">Choose Cycle</label>
                <div class="col-md-10">
                     <select class="form-control input-sm" name="cycle" id="cycle">
                     </select>
                </div>
              </div><br>
                          <table class="table">
                          <tr>
                          <th>Register Number</th><td class="col-md-6">
                            <div class="input-group input-group-sm">
                            <input type="text" id="regno" placeholder="Register Number" class="form-control">
                            <span class="input-group-append">
                            <button type="button" class="btn btn-info btn-flat" id="search">Go!</button>
                            </span>
                            </div>
                            </td>
                            <th class="text-right">Name</th><td class="text-left col-md-6"> <div class="form-control" name="name" id="name" readonly></div></td>
                          </tr>
                          <tr>
                          <th class="text-left">Branch</th><td class="text-left col-md-7"><div class="form-control" name="branch" id="branch" readonly></div></td>
                          <th class="text-left">Section</th><td class="text-left col-md-5 "><div  class="form-control" name="section" id="section" readonly></div></td>
                          </tr>
                          <tr>
                          <th class="text-left">Regulation</th><td class="text-left col-md-7"><div class="form-control" name="regulation" id="regulation" readonly></div></td>
                          <th class="text-left">Batch</th><td class="text-left col-md-5"><div  class="form-control" name="batch" id="batch" readonly></div></td>
                          </tr>
                          </table>
</div>
<!-- /.card-body -->
</div>
<!-- /.card -->
</div> <!--col-md-6-->
</div><!--row -->
<!-- Small boxes (Stat box) -->
 <div class="row">
  <!-- left column -->
  <div class="col-md-12">
    <!-- general form elements -->
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Student Marks</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
        <div class="card-body">
<table id="session_marks" class="table table-bordered table-condensed table-hover tab">
<thead>
    <tr class="cell-blue">
	<th>S.No</th>
         <th>Staff ID</th>
	       <th>Subject Code</th>
        <th class="col-md-3">Subname</th>
        <th>CAT 1</th>
        <th>CAT 2</th>
        <th>CAT 3</th>
        <th>TCPC Model Lab</th>
        <th>ASMNT 1</th>
        <th>ASMNT 2</th>
        <th>SAT</th>
        <th>Lab Internal</th>
        <th>Lab/TCPC End sem Lab</th>
</tr>
</thead>
</table>
</div>
<!-- /.card-body -->
</div>
<!-- /.card -->
</div> <!--col-md-6-->
</div><!--row -->
<div class="modal fade" id="intmarkslabModal"  data-backdrop="static">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title"><strong>LAB / Project Internal</strong></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <!-- Modal body -->
        <div class="modal-body update-data">
          <table class="table table-bordered table-condensed table-hover" style="width:100%;padding:3px;font-size:14px">
            <thead>
                 <tr class="cell-29">
                    <td class="col-md-6">Marks</td>
                    <td  class="col-md-6">Attendance</td>
                 </tr>
            </thead>
            <tbody>
              <tr>
                <td  class="col-md-6"> <input type="number" step="0.5"  max="100" class="form-control"  oninput="validity.valid ? this.save = value : value = this.save;"  id="intlabmark" name="intlabmark"></td>
                <td  class="col-md-6"><input type="number" step="0.5" class="form-control"  oninput="validity.valid ? this.save = value : value = this.save;"  id="intlabatt" name="intlabatt"></td>
              </tr>
            </tbody>
          </table>
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
        </div>
          </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="ESEMLABModal"  data-backdrop="static">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title"><strong>End Sem LAB / Project</strong></h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <!-- Modal body -->
          <div class="modal-body update-data">
            <table class="table table-bordered table-condensed table-hover" style="width:100%;padding:3px;font-size:14px">
              <thead>
                   <tr class="cell-29">
                      <td class="col-md-12">Marks</td>
                   </tr>
              </thead>
              <tbody>
                <tr>
                  <td  class="col-md-12"> <input type="text" step="0.5"  min="0" max="100" class="form-control"  oninput="validity.valid ? this.save = value : value = this.save;"  id="endsemlabmark" name="endsemlabmark"></td>
                </tr>
              </tbody>
            </table>
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
          </div>
            </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="ESEMTCPCModal"  data-backdrop="static">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
              <h4 class="modal-title"><strong>Endsem TCP Lab</strong></h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body update-data">
              <table class="table table-bordered table-condensed table-hover" style="width:100%;padding:3px;font-size:14px">
                <thead>
                     <tr class="cell-29">
                        <td class="col-md-12">Marks</td>
                     </tr>
                </thead>
                <tbody>
                  <tr>
                    <td  class="col-md-12"> <input type="text" step="0.5"  min="0" max="100" class="form-control"  oninput="validity.valid ? this.save = value : value = this.save;"  id="endsemtcpcmark" name="endsemtcpcmark"></td>
                  </tr>
                </tbody>
              </table>
            <!-- Modal footer -->
            <div class="modal-footer">
              <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
            </div>
              </div>
          </div>
        </div>
      </div>
    <div class="modal fade" id="ASSModal"  data-backdrop="static">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
              <h4 class="modal-title"><strong>Assignment Marks <span id="assno"></span> </strong></h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body update-data">
              <table class="table table-bordered table-condensed table-hover" style="width:100%;padding:3px;font-size:14px">
                <thead>
                     <tr class="cell-29">
                        <td class="col-md-12">Marks</td>
                     </tr>
                </thead>
                <tbody>
                  <tr>
                    <td  class="col-md-12"> <input type="number" step="0.5"  min="0" max="100"  oninput="validity.valid ? this.save = value : value = this.save;" class="form-control"  id="assmark" name="assmark"></td>
                  </tr>
                </tbody>
              </table>
            <!-- Modal footer -->
            <div class="modal-footer">
              <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
            </div>
              </div>
          </div>
        </div>
      </div>
      <div class="modal fade" id="SATModal"  data-backdrop="static">
          <div class="modal-dialog modal-sm">
            <div class="modal-content">
              <!-- Modal Header -->
              <div class="modal-header">
                <h4 class="modal-title"><strong>SAT Marks <span id="assno"></span> </strong></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <!-- Modal body -->
              <div class="modal-body update-data">
                <!-- <table class="table table-bordered table-condensed table-hover" style="width:100%;padding:3px;font-size:14px">
                  <thead>
                       <tr class="cell-29">
                          <td class="col-md-12">Marks</td>
                       </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td  class="col-md-12"> <input type="number" step="0.5" min="0" max="100"  oninput="validity.valid ? this.save = value : value = this.save;" class="form-control"  id="satmark" name="satmark"></td>
                    </tr>
                  </tbody>
                </table> -->
                <table class="table table-bordered table-condensed table-hover" id="slistcat" style="width:100%;padding:3px;font-size:14px">
                  <thead>
                      <tr class="cell-29">
                        <td>Mark (50)</td>
                        <td>Attendance</td>
                      </tr>
                    </thead>
                  <tbody>
                    <tr>
                      <td> <input type="text"   class="form-control input gtotal"  id="gtotal"  style="width:55px" data-part="gtotal"  name="gtotal"></td>
                      <td> <input type="number"  step="0.5"  class="form-control input att"  id="att"  style="width:45px" data-part="att" name="att"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                          <input type="hidden"   class="form-control input gtotal15">
                          <input type="hidden"   class="form-control input gtotal100">
                          <input type="hidden"   class="form-control input attper">
                          <input type="hidden"   class="form-control input maxatt">
                    </tr>
                  </tbody>
                </table>
              <!-- Modal footer -->
              <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
              </div>
                </div>
            </div>
          </div>
        </div>
        <div class="modal fade" id="CAT_r2025Modal"  data-backdrop="static">
            <div class="modal-dialog modal-xl">
              <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                  <h4 class="modal-title"><strong>CAT  <span class="catno"></span>  Marks </strong></h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body update-data">
                  <table class="table table-bordered table-condensed table-hover" id="slistr2025" style="width:100%;padding:3px;font-size:14px">
                    <thead>
                        <tr class="cell-29">
                          <td colspan="3">PART A</td>
                          <td colspan="4">PART B</td>
                          <td colspan="2">PART C</td>
                          <td rowspan="2">Total</td>
                          <td rowspan="2">Att</td>
                        </tr>
                        <tr class="cell-green">
                          <td>1</td>
                          <td>2</td>
                          <td>3</td>
                          <td>B4A</td>
                          <td>B4B</td>
                          <td>B5A</td>
                          <td>B5B</td>
                          <td>C6A</td>
                          <td>C6B</td>

                        </tr>
                      </thead>
                    <tbody>
                      <tr>
                        <td> <input type="number" step="0.5"  min="-1" max="6" class="form-control input a1" data-part="PARTA" style="width:45px"  id="a1" name="a1"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="6" class="form-control input a2" data-part="PARTA"  style="width:45px" id="a2" name="a2"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5" min="-1" max="6" class="form-control input a3" data-part="PARTA"  style="width:45px" id="a3" name="a3"  oninput="validity.valid ? this.save = value : value = this.save;"></td>

                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input b4a" data-part="PARTBA" style="width:45px" id="b4a" name="b4a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input b4b" data-part="PARTBB" style="width:45px"  id="b4b" name="b4b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input b5a" data-part="PARTBA" style="width:45px" id="b5a" name="b5a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input b5b"  data-part="PARTBB" style="width:45px"  id="b5b" name="b5b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>

                        <td> <input type="number" step="0.5"   min="-1" max="10" class="form-control input c6a"  data-part="PARTCA" style="width:45px" id="c6a" name="c6a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"   min="-1" max="10" class="form-control input c6b"  data-part="PARTCB" style="width:45px" id="c6b" name="c6b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>

                        <td> <input type="text"   class="form-control input gtotal"  id="gtotal"  style="width:55px" data-part="gtotal"  name="gtotal"></td>
                        <td> <input type="number" step="0.5"  class="form-control input att"  id="att"  style="width:45px" data-part="att" name="att"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <input type="hidden"   class="form-control input gtotal15">
                            <input type="hidden"   class="form-control input gtotal100">
                            <input type="hidden"   class="form-control input attper">
                            <input type="hidden"   class="form-control input maxatt">
                      </tr>
                    </tbody>
                  </table>
                <!-- Modal footer -->
                <div class="modal-footer">
                  <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
                </div>
                  </div>
              </div>
            </div>
          </div>
        <div class="modal fade" id="CAT_r2021Modal"  data-backdrop="static">
            <div class="modal-dialog modal-xl">
              <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                  <h4 class="modal-title"><strong>CAT  <span class="catno"></span>  Marks </strong></h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body update-data">
                  <table class="table table-bordered table-condensed table-hover" id="slistr2021" style="width:100%;padding:3px;font-size:14px">
                    <thead>
                        <tr class="cell-29">
                          <td colspan="4">PART A</td>
                          <td colspan="3">PART B</td>
                          <td colspan="8">PART C</td>
                          <td rowspan="2">Total</td>
                          <td rowspan="2">Att</td>
                        </tr>
                        <tr class="cell-green">
                          <td>1</td>
                          <td>2</td>
                          <td>3</td>
                          <td>4</td>
                          <td>5</td>
                          <td>6</td>
                          <td>7</td>
                          <td>8A</td>
                          <td>8B</td>
                          <td>9A</td>
                          <td>9B</td>
                          <td>10A</td>
                          <td>10B</td>
                          <td>11A</td>
                          <td>11B</td>
                        </tr>
                      </thead>
                    <tbody>
                      <tr>
                        <td> <input type="number" step="0.5"  min="-1" max="2" class="form-control input a1" data-part="PARTA" style="width:45px"  id="a1" name="a1"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="2" class="form-control input a2" data-part="PARTA"  style="width:45px" id="a2" name="a2"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5" min="-1" max="2" class="form-control input a3" data-part="PARTA"  style="width:45px" id="a3" name="a3"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="2" class="form-control input a4" data-part="PARTA" style="width:45px" id="a4" name="a4"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="6" class="form-control input b5" data-part="PARTB" style="width:45px" id="b5" name="b5"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="6" class="form-control input b6" data-part="PARTB" style="width:45px"  id="b6" name="b6"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="6" class="form-control input b7" data-part="PARTB" style="width:45px" id="b7" name="b7"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input c8a"  data-part="PARTCA" style="width:45px"  id="c8a" name="c8a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"   min="-1" max="12" class="form-control input c8b"  data-part="PARTCA" style="width:45px" id="c8b" name="c8b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"   min="-1" max="12" class="form-control input c9a"  data-part="PARTCA" style="width:45px" id="c9a" name="c9a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input c9b"  data-part="PARTCA" style="width:45px" id="c9b" name="c9b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input c10a"   data-part="PARTCB" style="width:45px" id="c10a" name="c10a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input c10b" data-part="PARTCB" style="width:45px" id="c10b" name="c10b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"  min="-1" max="12" class="form-control input c11a" data-part="PARTCB" style="width:45px" id="c11a" name="c11a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="number" step="0.5"   min="-1" max="12" class="form-control input c11b" data-part="PARTCB"  style="width:45px" id="c11b" name="c11b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                        <td> <input type="text"   class="form-control input gtotal"  id="gtotal"  style="width:55px" data-part="gtotal"  name="gtotal"></td>
                        <td> <input type="number" step="0.5"  class="form-control input att"  id="att"  style="width:45px" data-part="att" name="att"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <input type="hidden"   class="form-control input gtotal15">
                            <input type="hidden"   class="form-control input gtotal100">
                            <input type="hidden"   class="form-control input attper">
                            <input type="hidden"   class="form-control input maxatt">
                      </tr>
                    </tbody>
                  </table>
                <!-- Modal footer -->
                <div class="modal-footer">
                  <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
                </div>
                  </div>
              </div>
            </div>
          </div>
          <div class="modal fade" id="CAT_generalModal"  data-backdrop="static">
              <div class="modal-dialog modal-sm">
                <div class="modal-content">
                  <!-- Modal Header -->
                  <div class="modal-header">
                    <h4 class="modal-title"><strong>CAT  <span class="catno"></span>  Marks </strong></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <!-- Modal body -->
                  <div class="modal-body update-data">
                    <table class="table table-bordered table-condensed table-hover" id="slistgeneral" style="width:100%;padding:3px;font-size:14px">
                      <thead>
                          <tr class="cell-29">
                            <td>Mark (50)</td>
                            <td>Attendance</td>
                          </tr>
                        </thead>
                      <tbody>
                        <tr>
                          <td> <input type="text"   class="form-control input gtotal"  id="gtotal"  style="width:55px" data-part="gtotal"  name="gtotal"></td>
                          <td> <input type="number"  step="0.5"  class="form-control input att"  id="att"  style="width:45px" data-part="att" name="att"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                              <input type="hidden"   class="form-control input gtotal15">
                              <input type="hidden"   class="form-control input gtotal100">
                              <input type="hidden"   class="form-control input attper">
                              <input type="hidden"   class="form-control input maxatt">
                        </tr>
                      </tbody>
                    </table>
                  <!-- Modal footer -->
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
                  </div>
                    </div>
                </div>
              </div>
            </div>
            <div class="modal fade" id="CAT_r2018Modal"  data-backdrop="static">
                <div class="modal-dialog modal-xl">
                  <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                      <h4 class="modal-title"><strong>CAT  <span class="catno"></span>  Marks </strong></h4>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body update-data">
                      <table class="table table-bordered table-condensed table-hover" id="slistr2018" style="width:100%;padding:3px;font-size:14px">
                        <thead>
                            <tr class="cell-29">
                              <td colspan="6">PART A</td>
                              <td colspan="6">PART B</td>
                              <td colspan="8">PART C</td>
                              <td rowspan="2">Total</td>
                              <td rowspan="2">Att</td>
                            </tr>
                            <tr class="cell-green">
                              <td>1</td>
                              <td>2</td>
                              <td>3</td>
                              <td>4</td>
                              <td>5</td>
                              <td>6</td>
                              <td>7A</td>
                              <td>7B</td>
                              <td>8A</td>
                              <td>8B</td>
                              <td>9A</td>
                              <td>9B</td>
                              <td>10A</td>
                              <td>10B</td>
                              <td>11A</td>
                              <td>11B</td>
                              <td>12A</td>
                              <td>12B</td>
                              <td>13A</td>
                              <td>13B</td>
                            </tr>
                          </thead>
                        <tbody>
                          <tr>
                            <td> <input type="number"  min="-1" max="2" step="0.5" class="form-control input a1" data-part="PARTA" style="width:45px"  id="a1" name="a1"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="2" step="0.5" class="form-control input a2" data-part="PARTA"  style="width:45px" id="a2" name="a2"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="2" step="0.5" class="form-control input a3" data-part="PARTA"  style="width:45px" id="a3" name="a3"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="2" step="0.5" class="form-control input a4" data-part="PARTA" style="width:45px" id="a4" name="a4"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="2" step="0.5" class="form-control input a5" data-part="PARTA"  style="width:45px" id="a5" name="a5"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="2" step="0.5" class="form-control input a6" data-part="PARTA" style="width:45px" id="a6" name="a6"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="6" step="0.5" class="form-control input b7a" data-part="PARTB" style="width:45px" id="b7a" name="b7a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="6" step="0.5"  class="form-control input b7b" data-part="PARTB" style="width:45px"  id="b7b" name="b7b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="6" step="0.5" class="form-control input b8a" data-part="PARTB" style="width:45px" id="b8a" name="b8a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="6"step="0.5"  class="form-control input b8b" data-part="PARTB" style="width:45px" id="b8b" name="b8b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="6" step="0.5" class="form-control input b9a"  data-part="PARTB" style="width:45px"  id="b9a" name="b9a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="6" step="0.5" class="form-control input b9b"  data-part="PARTB" style="width:45px" id="b9b" name="b9b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5"  class="form-control input c10a"  data-part="PARTC" style="width:45px" id="c10a" name="c10a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5" class="form-control input c10b"  data-part="PARTC" style="width:45px" id="c10b" name="c10b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5" class="form-control input c11a"   data-part="PARTC" style="width:45px" id="c11a" name="c11a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5" class="form-control input c11b" data-part="PARTC" style="width:45px" id="c11b" name="c11b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5" class="form-control input c12a" data-part="PARTC" style="width:45px" id="c12a" name="c12a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5" class="form-control input c12b" data-part="PARTC"  style="width:45px" id="c12b" name="c12b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5" class="form-control input c13a" data-part="PARTC" style="width:45px" id="c13a" name="c13a"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="number"  min="-1" max="10" step="0.5" class="form-control input c13b" data-part="PARTC"  style="width:45px" id="c13b" name="c13b"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                            <td> <input type="text"   class="form-control input gtotal"  id="gtotal"  style="width:55px" data-part="gtotal"  name="gtotal"></td>
                            <td> <input type="number" step="0.5"  class="form-control input att"  id="att"  style="width:45px" data-part="att" name="att"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                                <input type="hidden"   class="form-control input gtotal15">
                                <input type="hidden"   class="form-control input gtotal100">
                                <input type="hidden"   class="form-control input attper">
                                <input type="hidden"   class="form-control input maxatt">
                          </tr>
                        </tbody>
                      </table>
                    <!-- Modal footer -->
                    <div class="modal-footer">
                      <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
                    </div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="modal fade" id="CAT_egModal"  data-backdrop="static">
                  <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                      <!-- Modal Header -->
                      <div class="modal-header">
                        <h4 class="modal-title"><strong>CAT  <span class="catno"></span>  Marks </strong></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>
                      <!-- Modal body -->
                      <div class="modal-body update-data">
                        <table class="table table-bordered table-condensed table-hover" id="slisteg" style="width:100%;padding:3px;font-size:14px">
                          <thead>
                              <tr class="cell-29">
                                <td colspan="4">PART A</td>
                                <td colspan="2">PART B</td>
                                <td rowspan="2">Total</td>
                                <td rowspan="2">Att</td>
                              </tr>
                              <tr class="cell-green">
                                <td>1</td>
                                <td>2</td>
                                <td>3</td>
                                <td>4</td>
                                <td>5</td>
                                <td>6</td>
                              </tr>
                            </thead>
                          <tbody>
                            <tr>
                              <td> <input type="number" step="0.5"  min="-1" max="15" class="form-control input a1" data-part="PARTA" style="width:45px"  id="a1" name="a1"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                              <td> <input type="number" step="0.5"  min="-1" max="15" class="form-control input a2" data-part="PARTA"  style="width:45px" id="a2" name="a2"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                              <td> <input type="number" step="0.5" min="-1" max="15" class="form-control input a3" data-part="PARTA"  style="width:45px" id="a3" name="a3"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                              <td> <input type="number" step="0.5"  min="-1" max="15" class="form-control input a4" data-part="PARTA" style="width:45px" id="a4" name="a4"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                              <td> <input type="number" step="0.5"  min="-1" max="20" class="form-control input b5" data-part="PARTB" style="width:45px" id="b5" name="b5"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                              <td> <input type="number" step="0.5"  min="-1" max="20" class="form-control input b6" data-part="PARTB" style="width:45px"  id="b6" name="b6"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                              <td> <input type="text"   class="form-control input gtotal"  id="gtotal"  style="width:55px" data-part="gtotal"  name="gtotal"></td>
                              <td> <input type="number"  step="0.5" class="form-control input att"  id="att"  style="width:45px" data-part="att" name="att"  oninput="validity.valid ? this.save = value : value = this.save;"></td>
                                  <input type="hidden"   class="form-control input gtotal15">
                                  <input type="hidden"   class="form-control input gtotal100">
                                  <input type="hidden"   class="form-control input attper">
                                  <input type="hidden"   class="form-control input maxatt">
                            </tr>
                          </tbody>
                        </table>
                      <!-- Modal footer -->
                      <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-sm submit-data" data-dismiss="modal">Submit</button>
                      </div>
                        </div>
                    </div>
                  </div>
                </div>
            </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
          </div><!-- /.content-wrapper -->
        <?php $this->load->view('footer'); ?>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">
    $(document).ready(function(){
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
        var recordTable = $('#session_marks').dataTable({
        "columns": [null,null, null,{className: "text-left"},null,null ,  null, null, null, null, null, null,null]
      });
      $('#search').click(function() {
      var regno = $('#regno').val();
      var cycle=$('#cycle').val();
       recordTable.fnClearTable();
      if(regno != ''){
          get_student_details(regno);
      }
      if(regno != '' && cycle !=''){
          get_student_marks(regno,cycle);
      }else{
          reset(1);
          feedback(2, 'Warning', 'Please Choose Cycle');
      }
    });
    function get_student_marks(regno,cycle) {
      $.ajax({
        url: "<?php echo base_url().'admin/student_marks_info'; ?>",
        type: "post",
        data: {'regno' : regno,'cycle' : cycle},
        dataType: "json",
        success: function (data) {
          if(data.result == true) {
          	var s = data.msg;
          	 recordTable.fnClearTable();
          	for(var i = 0; i < s.length; i++) {
          		 recordTable.fnAddData([s[i][0], s[i][1], s[i][2], s[i][3], s[i][4], s[i][5], s[i][6], s[i][7], s[i][8], s[i][9], s[i][10],s[i][11], s[i][12]]);
          	} // End For
          }
          else
            feedback(2, 'Warning', 'Marks Not Found!');
        },
        error: function (data) {
          console.log(data.responseText);
          event.preventDefault();
        }
      });
    }
    function get_student_details(regno)
    {
      var cycle = $('#cycle').val();
            reset(1);
            if(regno == '')
            {
	          }
            else
            {
    		$.ajax({
                type:'POST',
    	        url: "<?php echo base_url().'admin/get_student_details'; ?>",
    	        data:{ 'regno':regno },
                dataType: "json",
                success:function(data){
                    if(data)	{
                          get_student_marks(regno,cycle);
    				            	$('#name').append(data.name);
                          $('#batch').append(data.year_of_joining);
                          $('#branch').append(data.dept);
                          $('#section').append(data.section);
                          $('#regulation').append(data.regulation);
                    }
                    else{
                        feedback(2, 'Warning', 'Invalid Register Number');
                    }
                },
                error:function(data){
                    console.log(data.responseText);
                }
    		});
        }
    }
       function reset(code)
       {
            switch(code)
            {
                case 1: $('#name').empty();$('#branch').empty();$('#section').empty();$('#batch').empty();$('#regulation').empty();
            }
       }
      $(document).on('click','.CAT1, .CAT2,.CAT3, .CAT4, .ASS1,.ASS2,.SAT,.INTLAB,.ESEMLAB,.ESEMTCPC', function(e){
        e.preventDefault(e);
        $('.a1').prop('readonly', false);
        $('.a2').prop('readonly', false);
        $('.a3').prop('readonly', false);
        $('.a4').prop('readonly', false);
        $('.a5').prop('readonly', false);
        $('.a6').prop('readonly', false);

        $('.b4a').prop('readonly', false);
        $('.b4b').prop('readonly', false);
        $('.b5a').prop('readonly', false);
        $('.b5b').prop('readonly', false);

        $('.c6a').prop('readonly', false);
        $('.c6b').prop('readonly', false);

        $('.b7a').prop('readonly', false);
        $('.b7b').prop('readonly', false);
        $('.b8a').prop('readonly', false);
        $('.b8b').prop('readonly', false);
        $('.b9a').prop('readonly', false);
        $('.b9b').prop('readonly', false);
        $('.b5').prop('readonly', false);
        $('.b6').prop('readonly', false);
        $('.b7').prop('readonly', false);
        $('.c8a').prop('readonly', false);
        $('.c8b').prop('readonly', false);
        $('.c9a').prop('readonly', false);
        $('.c9b').prop('readonly', false);
        $('.c10a').prop('readonly', false);
        $('.c10b').prop('readonly', false);
        $('.c11a').prop('readonly', false);
        $('.c11b').prop('readonly', false);
        $('.c12a').prop('readonly', false);
        $('.c12b').prop('readonly', false);
        $('.c13a').prop('readonly', false);
        $('.c13b').prop('readonly', false);
        var staffid  = $(this).data('staffid');
        var regno  = $(this).data('regno');
        var markid = $(this).data('markid');
        var tab = $(this).data('tab');
        var mark = $(this).data('mark');
        var modalname = $(this).data('target');
        if(tab=='internal_marks_lab'){
        var att = $(this).data('att');
        var maxatt = $(this).data('maxatt');
         $('.update-data').attr('data-markid',markid);
         $('.update-data').attr('data-regno',regno);
         $('.update-data').attr('data-staffid',staffid);
         $('.update-data').attr('data-tab',tab);
         $('.update-data').attr('data-mark',mark);
         $('.update-data').attr('data-att',att);
         $('.update-data').attr('data-maxatt',maxatt);
         $('.update-data').attr('data-target',modalname);
           $('#intlabmark').val(mark);
           $('#intlabatt').val(att);
           $("#intlabatt").attr({
            "max" : maxatt,        // substitute your own
           "min" : 0          // values (or variables) here
           });
         }else if(tab=='esemlab_marks'){
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('#endsemlabmark').val(mark);
         }else if(tab=='endsem_tcpc_lab_marks'){
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('#endsemtcpcmark').val(mark);
         }else if(tab=='assignment_marks'){
           var ass = $(this).data('assignment');
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('.update-data').attr('data-ass',ass);
           $('#assmark').val(mark);
            $('#assno').text(ass);
         }else if(tab=='sat_marks'){
           // var sat = $(this).data('sat');
           // $('.update-data').attr('data-markid',markid);
           // $('.update-data').attr('data-regno',regno);
           // $('.update-data').attr('data-staffid',staffid);
           // $('.update-data').attr('data-tab',tab);
           // $('.update-data').attr('data-mark',mark);
           // $('.update-data').attr('data-sat',sat);
           // $('#satmark').val(mark);
           var sat = $(this).data('sat');
           var maxatt = $(this).data('maxatt');
           var att = $(this).data('att');
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('.update-data').attr('data-att',att);
           $('.update-data').attr('data-maxatt',maxatt);
           $('.update-data').attr('data-sat',sat);
           $('.gtotal').val(mark);
           $('.att').val(att);
            $('.maxatt').val(maxatt);
            $(".att").attr({
             "max" : maxatt,        // substitute your own
            "min" : 0          // values (or variables) here
            });
         }else if(tab=='internal_marks_r2025'){
           var cat = $(this).data('cat');
           var a1  = $(this).data('a1');
           var a2  = $(this).data('a2');
           var a3 = $(this).data('a3');

           var b4a = $(this).data('b4a');
           var b4b = $(this).data('b4b');
           var b5a  = $(this).data('b5a');
           var b5b  = $(this).data('b5b');
           var c6a  = $(this).data('c6a');
           var c6b  = $(this).data('c6b');

           var maxatt = $(this).data('maxatt');
           var att = $(this).data('att');
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('.update-data').attr('data-att',att);
           $('.update-data').attr('data-maxatt',maxatt);
           $('.update-data').attr('data-cat',cat);
           $('.a1').val(a1);
           $('.a2').val(a2);
           $('.a3').val(a3);
            $('.b4a').val(b4a);
            $('.b4b').val(b4b);
            $('.b5a').val(b5a);
            $('.b5b').val(b5b);
            $('.c6a').val(c6a);
            $('.c6b').val(c6b);

           $('.gtotal').val(mark);
           $('.att').val(att);
            $('.catno').text(cat);
            $('.maxatt').val(maxatt);
            $(".att").attr({
             "max" : maxatt,        // substitute your own
            "min" : 0          // values (or variables) here
            });
         }else if(tab=='internal_marks_r2021'){
           var cat = $(this).data('cat');
           var a1  = $(this).data('a1');
           var a2  = $(this).data('a2');
           var a3 = $(this).data('a3');
           var a4 = $(this).data('a4');
           var b5 = $(this).data('b5');
           var b6 = $(this).data('b6');
           var b7  = $(this).data('b7');
           var c8a  = $(this).data('c8a');
           var c8b = $(this).data('c8b');
           var c9a = $(this).data('c9a');
           var c9b = $(this).data('c9b');
           var c10a = $(this).data('c10a');
           var c10b  = $(this).data('c10b');
           var c11a  = $(this).data('c11a');
           var c11b = $(this).data('c11b');
           var maxatt = $(this).data('maxatt');
           var att = $(this).data('att');
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('.update-data').attr('data-att',att);
           $('.update-data').attr('data-maxatt',maxatt);
           $('.update-data').attr('data-cat',cat);
           $('.a1').val(a1);
           $('.a2').val(a2);
           $('.a3').val(a3);
           $('.a4').val(a4);
           $('.b5').val(b5);
           $('.b6').val(b6);
           $('.b7').val(b7);
           $('.c8a').val(c8a);
           $('.c8b').val(c8b);
           $('.c9a').val(c9a);
           $('.c9b').val(c9b);
           $('.c10a').val(c10a);
           $('.c10b').val(c10b);
           $('.c11a').val(c11a);
           $('.c11b').val(c11b);
           $('.gtotal').val(mark);
           $('.att').val(att);
            $('.catno').text(cat);
            $('.maxatt').val(maxatt);
            $(".att").attr({
             "max" : maxatt,        // substitute your own
            "min" : 0          // values (or variables) here
            });
         }else if(tab=='internal_marks_general'){
           var cat = $(this).data('cat');
           var maxatt = $(this).data('maxatt');
           var att = $(this).data('att');
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('.update-data').attr('data-att',att);
           $('.update-data').attr('data-maxatt',maxatt);
           $('.update-data').attr('data-cat',cat);
           $('.gtotal').val(mark);
           $('.att').val(att);
            $('.catno').text(cat);
            $('.maxatt').val(maxatt);
            $(".att").attr({
             "max" : maxatt,        // substitute your own
            "min" : 0          // values (or variables) here
            });
         }else if(tab=='internal_marks_r2018'){
           var cat = $(this).data('cat');
           var a1  = $(this).data('a1');
           var a2  = $(this).data('a2');
           var a3 = $(this).data('a3');
           var a4 = $(this).data('a4');
           var a5 = $(this).data('a5');
           var a6 = $(this).data('a6');
           var b7a = $(this).data('b7a');
           var b7b = $(this).data('b7b');
           var b8a  = $(this).data('b8a');
           var b8b = $(this).data('b8b');
           var b9a = $(this).data('b9a');
           var b9b = $(this).data('b9b');
           var c10a = $(this).data('c10a');
           var c10b  = $(this).data('c10b');
           var c11a  = $(this).data('c11a');
           var c11b = $(this).data('c11b');
           var c12a = $(this).data('c12a');
           var c12b  = $(this).data('c12b');
           var c13a  = $(this).data('c13a');
           var c13b = $(this).data('c13b');
           var maxatt = $(this).data('maxatt');
           var att = $(this).data('att');
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('.update-data').attr('data-att',att);
           $('.update-data').attr('data-maxatt',maxatt);
           $('.update-data').attr('data-cat',cat);
           $('.a1').val(a1);
           $('.a2').val(a2);
           $('.a3').val(a3);
           $('.a4').val(a4);
           $('.a5').val(a5);
           $('.a6').val(a6);
           $('.b7a').val(b7a);
           $('.b7b').val(b7b);
           $('.b8a').val(b8a);
           $('.b8b').val(b8b);
           $('.b9a').val(b9a);
           $('.b9b').val(b9b);
           $('.c10a').val(c10a);
           $('.c10b').val(c10b);
           $('.c11a').val(c11a);
           $('.c11b').val(c11b);
           $('.c12a').val(c12a);
           $('.c12b').val(c12b);
           $('.c13a').val(c13a);
           $('.c13b').val(c13b);
           $('.gtotal').val(mark);
           $('.att').val(att);
            $('.catno').text(cat);
            $('.maxatt').val(maxatt);
            $(".att").attr({
             "max" : maxatt,        // substitute your own
            "min" : 0          // values (or variables) here
            });
         }else if(tab=='internal_marks_eg'){
           var cat = $(this).data('cat');
           var a1  = $(this).data('a1');
           var a2  = $(this).data('a2');
           var a3 = $(this).data('a3');
           var a4 = $(this).data('a4');
           var b5 = $(this).data('b5');
           var b6 = $(this).data('b6');
           var maxatt = $(this).data('maxatt');
           var att = $(this).data('att');
           $('.update-data').attr('data-markid',markid);
           $('.update-data').attr('data-regno',regno);
           $('.update-data').attr('data-staffid',staffid);
           $('.update-data').attr('data-tab',tab);
           $('.update-data').attr('data-mark',mark);
           $('.update-data').attr('data-att',att);
           $('.update-data').attr('data-maxatt',maxatt);
           $('.update-data').attr('data-cat',cat);
           $('.a1').val(a1);
           $('.a2').val(a2);
           $('.a3').val(a3);
           $('.a4').val(a4);
           $('.b5').val(b5);
           $('.b6').val(b6);
           $('.gtotal').val(mark);
           $('.att').val(att);
            $('.catno').text(cat);
            $('.maxatt').val(maxatt);
            $(".att").attr({
             "max" : maxatt,        // substitute your own
            "min" : 0          // values (or variables) here
            });
         }
          $(modalname).modal('show');
          });
          $("#endsemlabmark").keyup(function(){
                    var val=$(this).val();
              if((val <= 100 && val >= 0) || val =='AB' ||  val=='A' || val =='B'){
                if (val.match(/[^A-B0-9]/g)) {
                  $(this).val(val.replace(/[^A-B0-9]/g, ''));
              }
            }else{
                $(this).val('');
            }
          });
    $('.close').click(function(e){
        $(this).closest('.modal').find('input[type="text"]').val("");
        $(this).closest('.modal').find('.new-input').val("");
    });
    $('.submit-data').click(function(e){
       var classname = $(this).closest('.update-data');
       var cycle=$('#cycle').val();
       var markid = $(classname).attr('data-markid');
       var regno = $(classname).attr('data-regno');
       var tab = $(classname).attr('data-tab');
       var staffid = $(classname).attr('data-staffid');
            swal({
            title: "Are You Sure Want To Update?",
            text: "Yes,Update!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes, Proceed To Update!",
            closeOnConfirm: true
            },
            function(){
             if(tab=='internal_marks_lab'){
               var emark = $(classname).attr('data-mark');
               var eatt = $(classname).attr('data-att');
               var maxatt = $(classname).attr('data-maxatt');
               var mark = $(classname).find('#intlabmark').val();
               var att = $(classname).find('#intlabatt').val();
               var datas={
                   'staffid':staffid,
                   'emark' : emark,
                   'eatt' : eatt,
                   'nmark' : mark,
                   'natt' : att,
                  'maxatt' : maxatt,
                   'markid' : markid,
                   'cycle' : cycle,
                   'regno' : regno,
                   'tab' :tab
               }
             }else if(tab=='esemlab_marks' ){
                 var emark = $(classname).attr('data-mark');
                  var mark = $(classname).find('#endsemlabmark').val();
                  var datas={
                      'staffid':staffid,
                      'emark' : emark,
                      'nmark' : mark,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'tab' :tab
                  }
             }else if(tab=='endsem_tcpc_lab_marks' ){
                 var emark = $(classname).attr('data-mark');
                  var mark = $(classname).find('#endsemtcpcmark').val();
                  var datas={
                      'staffid':staffid,
                      'emark' : emark,
                      'nmark' : mark,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'tab' :tab
                  }
             }else if(tab=='assignment_marks' ){
                 var emark = $(classname).attr('data-mark');
                 var mark = $(classname).find('#assmark').val();
                 var ass = $(classname).attr('data-ass');
                  var datas={
                      'staffid':staffid,
                      'emark' : emark,
                      'nmark' : mark,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'ass'   :ass,
                      'tab' :tab
                  }
             }else if(tab=='sat_marks' ){
                 // var emark = $(classname).attr('data-mark');
                 // var mark = $(classname).find('#satmark').val();
                 // var sat = $(classname).attr('data-sat');
                 //  var datas={
                 //      'staffid':staffid,
                 //      'emark' : emark,
                 //      'nmark' : mark,
                 //      'markid' : markid,
                 //      'cycle' : cycle,
                 //      'regno' : regno,
                 //      'sat'   :sat,
                 //      'tab' :tab
                 //  }
                 var emark = $(classname).attr('data-mark');
                 var maxatt = $(classname).attr('data-maxatt');
                 var att = $(classname).find('.att').val();
                 var sat = $(classname).attr('data-sat');
                 var gtotal=  $(classname).find('.gtotal').val();
                 var gtotal15=  $(classname).find('.gtotal15').val();
                 var gtotal100=  $(classname).find('.gtotal100').val();
                 var att=  $(classname).find('.att').val();
                 var attper=  $(classname).find('.attper').val();
                  var datas={
                      'staffid':staffid,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'sat'   :sat,
                      'emark' : emark,
                      'nmark' : gtotal,
                      'maxatt' : maxatt,
                      'tab' :tab,
                      'gtotal':gtotal,
                      'gtotal15':gtotal15,
                      'gtotal100':gtotal100,
                      'att':att,
                      'attper':attper
                  }
             }else if(tab=='internal_marks_r2025' ){
                 var emark = $(classname).attr('data-mark');
                 var maxatt = $(classname).attr('data-maxatt');
                 var att = $(classname).find('.att').val();
                 var cat = $(classname).attr('data-cat');
                 var a1=   $(classname).find('.a1').val();
                 var a2=  $(classname).find('.a2').val();
                 var a3=  $(classname).find('.a3').val();
                  var b4a=  $(classname).find('.b4a').val();
                  var b4b=  $(classname).find('.b4b').val();
                  var b5a=  $(classname).find('.b5a').val();
                  var b5b=  $(classname).find('.b5b').val();
                  var c6a=  $(classname).find('.c6a').val();
                  var c6b=  $(classname).find('.c6b').val();

                 var gtotal=  $(classname).find('.gtotal').val();
                 var gtotal15=  $(classname).find('.gtotal15').val();
                 var gtotal100=  $(classname).find('.gtotal100').val();
                 var att=  $(classname).find('.att').val();
                 var attper=  $(classname).find('.attper').val();
                  var datas={
                      'staffid':staffid,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'cat'   :cat,
                      'emark' : emark,
                      'nmark' : gtotal,
                      'maxatt' : maxatt,
                      'tab' :tab,
                      'a1':a1,
                      'a2':a2,
                      'a3':a3,
                      'b4a':b4a,
                      'b4b':b4b,
                      'b5a':b5a,
                      'b5b':b5b,
                      'c6a':c6a,
                      'c6b':c6b,
                      'gtotal':gtotal,
                      'gtotal15':gtotal15,
                      'gtotal100':gtotal100,
                      'att':att,
                      'attper':attper
                  }
             }else if(tab=='internal_marks_r2021' ){
                 var emark = $(classname).attr('data-mark');
                 var maxatt = $(classname).attr('data-maxatt');
                 var att = $(classname).find('.att').val();
                 var cat = $(classname).attr('data-cat');
                 var a1=   $(classname).find('.a1').val();
                 var a2=  $(classname).find('.a2').val();
                 var a3=  $(classname).find('.a3').val();
                 var a4=  $(classname).find('.a4').val();
                 var b5=  $(classname).find('.b5').val();
                 var b6=  $(classname).find('.b6').val();
                 var b7=  $(classname).find('.b7').val();
                 var c8a=  $(classname).find('.c8a').val();
                 var c8b=  $(classname).find('.c8b').val();
                 var c9a=  $(classname).find('.c9a').val();
                 var c9b=  $(classname).find('.c9b').val();
                 var c10a=  $(classname).find('.c10a').val();
                 var c10b=  $(classname).find('.c10b').val();
                 var c11a=  $(classname).find('.c11a').val();
                 var c11b=  $(classname).find('.c11b').val();
                 var gtotal=  $(classname).find('.gtotal').val();
                 var gtotal15=  $(classname).find('.gtotal15').val();
                 var gtotal100=  $(classname).find('.gtotal100').val();
                 var att=  $(classname).find('.att').val();
                 var attper=  $(classname).find('.attper').val();
                  var datas={
                      'staffid':staffid,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'cat'   :cat,
                      'emark' : emark,
                      'nmark' : gtotal,
                      'maxatt' : maxatt,
                      'tab' :tab,
                      'a1':a1,
                      'a2':a2,
                      'a3':a3,
                      'a4':a4,
                      'b5':b5,
                      'b6':b6,
                      'b7':b7,
                      'c8a':c8a,
                      'c8b':c8b,
                      'c9a':c9a,
                      'c9b':c9b,
                      'c10a':c10a,
                      'c10b':c10b,
                      'c11a':c11a,
                      'c11b':c11b,
                      'gtotal':gtotal,
                      'gtotal15':gtotal15,
                      'gtotal100':gtotal100,
                      'att':att,
                      'attper':attper
                  }
             }else if(tab=='internal_marks_general' ){
                 var emark = $(classname).attr('data-mark');
                 var maxatt = $(classname).attr('data-maxatt');
                 var att = $(classname).find('.att').val();
                 var cat = $(classname).attr('data-cat');
                 var gtotal=  $(classname).find('.gtotal').val();
                 var gtotal15=  $(classname).find('.gtotal15').val();
                 var gtotal100=  $(classname).find('.gtotal100').val();
                 var att=  $(classname).find('.att').val();
                 var attper=  $(classname).find('.attper').val();
                  var datas={
                      'staffid':staffid,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'cat'   :cat,
                      'emark' : emark,
                      'nmark' : gtotal,
                      'maxatt' : maxatt,
                      'tab' :tab,
                      'gtotal':gtotal,
                      'gtotal15':gtotal15,
                      'gtotal100':gtotal100,
                      'att':att,
                      'attper':attper
                  }
             }else if(tab=='internal_marks_r2018' ){
                 var emark = $(classname).attr('data-mark');
                 var maxatt = $(classname).attr('data-maxatt');
                 var att = $(classname).find('.att').val();
                 var cat = $(classname).attr('data-cat');
                 var a1=   $(classname).find('.a1').val();
                 var a2=  $(classname).find('.a2').val();
                 var a3=  $(classname).find('.a3').val();
                 var a4=  $(classname).find('.a4').val();
                 var a5=  $(classname).find('.a5').val();
                 var a6=  $(classname).find('.a6').val();
                 var b7a=  $(classname).find('.b7a').val();
                 var b7b=  $(classname).find('.b7b').val();
                 var b8a=  $(classname).find('.b8a').val();
                 var b8b=  $(classname).find('.b8b').val();
                 var b9a=  $(classname).find('.b9a').val();
                 var b9b=  $(classname).find('.b9b').val();
                 var c10a=  $(classname).find('.c10a').val();
                 var c10b=  $(classname).find('.c10b').val();
                 var c11a=  $(classname).find('.c11a').val();
                 var c11b=  $(classname).find('.c11b').val();
                 var c12a=  $(classname).find('.c12a').val();
                 var c12b=  $(classname).find('.c12b').val();
                 var c13a=  $(classname).find('.c13a').val();
                 var c13b=  $(classname).find('.c13b').val();
                 var gtotal=  $(classname).find('.gtotal').val();
                 var gtotal15=  $(classname).find('.gtotal15').val();
                 var gtotal100=  $(classname).find('.gtotal100').val();
                 var att=  $(classname).find('.att').val();
                 var attper=  $(classname).find('.attper').val();
                  var datas={
                      'staffid':staffid,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'cat'   :cat,
                      'emark' : emark,
                      'nmark' : gtotal,
                      'maxatt' : maxatt,
                      'tab' :tab,
                      'a1':a1,
                      'a2':a2,
                      'a3':a3,
                      'a4':a4,
                      'a5':a5,
                      'a6':a6,
                      'b7a':b7a,
                      'b7b':b7b,
                      'b8a':b8a,
                      'b8b':b8b,
                      'b9a':b9a,
                      'b9b':b9b,
                      'c10a':c10a,
                      'c10b':c10b,
                      'c11a':c11a,
                      'c11b':c11b,
                      'c12a':c12a,
                      'c12b':c12b,
                      'c13a':c13a,
                      'c13b':c13b,
                      'gtotal':gtotal,
                      'gtotal15':gtotal15,
                      'gtotal100':gtotal100,
                      'att':att,
                      'attper':attper
                  }
             }else if(tab=='internal_marks_eg' ){
                 var emark = $(classname).attr('data-mark');
                 var maxatt = $(classname).attr('data-maxatt');
                 var att = $(classname).find('.att').val();
                 var cat = $(classname).attr('data-cat');
                 var a1=   $(classname).find('.a1').val();
                 var a2=  $(classname).find('.a2').val();
                 var a3=  $(classname).find('.a3').val();
                 var a4=  $(classname).find('.a4').val();
                 var b5=  $(classname).find('.b5').val();
                 var b6=  $(classname).find('.b6').val();
                 var gtotal=  $(classname).find('.gtotal').val();
                 var gtotal15=  $(classname).find('.gtotal15').val();
                 var gtotal100=  $(classname).find('.gtotal100').val();
                 var att=  $(classname).find('.att').val();
                 var attper=  $(classname).find('.attper').val();
                  var datas={
                      'staffid':staffid,
                      'markid' : markid,
                      'cycle' : cycle,
                      'regno' : regno,
                      'cat'   :cat,
                      'emark' : emark,
                      'nmark' : gtotal,
                      'maxatt' : maxatt,
                      'tab' :tab,
                      'a1':a1,
                      'a2':a2,
                      'a3':a3,
                      'a4':a4,
                      'b5':b5,
                      'b6':b6,
                      'gtotal':gtotal,
                      'gtotal15':gtotal15,
                      'gtotal100':gtotal100,
                      'att':att,
                      'attper':attper
                  }
             }
               $.ajax({
                 url : '<?php echo base_url('admin/update_student_marks'); ?>',
                   method : 'POST',
                   async : false,
                   dataType : 'JSON',
                   data : datas,
                 beforeSend: function() {
                   swal_feedback(3, 'Processing', 'Please wait');
                   swal.disableButtons();
                 },
                 success: function (data) {
                      if(data.result == true) {
                        if(cat==4){
                          if(tab=='internal_marks_eg' || tab=='internal_marks_r2021'){
                            feedback(1, 'Success', 'SAT marks updated successfully!');
                            get_student_marks(regno,cycle);
                          }else{
                            feedback(1, 'Success', data.msg);
                            get_student_marks(regno,cycle);
                          }
                        }else{
                          feedback(1, 'Success', data.msg);
                          get_student_marks(regno,cycle);
                        }
                      }else{
                          feedback(2, 'Error', data.msg);
                      }
                 },
                 error: function (data) {
                   console.log(data.responseText);
                   event.preventDefault();
                 },
                 complete: function() {
                   swal.close();
                 }
               });
          });
       });
       $('#slistr2025').on('keyup change', '.input', function(e) {
         e.preventDefault();
         var part=$(this).attr('data-part');
         var val=$(this).val();
         var id = $(this).attr('id');
        var totatt=$('.maxatt').val();
        $('.'+id).val(val);
        var att=$('.att').val();
        if(att ==''){
           $('.attper').val('');
        }else{
          var attendance=((att / totatt) * 100).toFixed(2);
          $('.attper').val(attendance);
        }
         var id2='';
         if(part=='PARTA'){
         $(this).css("border","0.5px solid black");
       }else if(part=='PARTBA' || part=='PARTBB'){
         var fstr=id.substring(0, id.length - 1);
          var lstr=id.slice(-1);
        if(lstr=='a'){
             var astr='b';
        }if(lstr=='b'){
           var astr='a';
        }
        var id2=fstr+astr;
       if( val >8){
              $("."+id2).prop('disabled', true);
             $(this).css("border","0.5px solid black");
             $("."+id2).val('');
       }else{
         var x= $("."+id2).val();
          if(val == 4 ){
              $("."+id2).attr("max",8);
            if( x > 8){
              $("."+id2).val('');
            }
          }else if(val == 8){
            $("."+id2).attr("max",4);
            if( x > 4){
            $("."+id2).val('');
            }
          }else if(val ==7){
              $("."+id2).attr("max",5);
            if( x > 5){
            $("."+id2).val('');
            }
          }else if(val ==5){
            $("."+id2).attr("max",7);
            if( x > 7){
                $("."+id2).val('');
            }
          }else if(val ==6){
            $("."+id2).attr("max",6);
            if( x > 6){
                $("."+id2).val('');
            }
          } else if( val > 0 && val < 4){
             $("."+id2).attr("max",8);
             if( x > 8){
                 $("."+id2).val('');
             }
          }else if (val > 4 && val < 7) {
          $("."+id2).attr("max",5);
            if( x > 5){
               $("."+id2).val('');
            }
          }else if(val==""){
                $("."+id2).attr("max",12);
          }

              $("."+id2).prop('disabled', false);
              $("."+id2).css("border","0.5px solid black");
            $(this).css("border","0.5px solid black");
       }
     }else if(part=='PARTCA' || part=='PARTCB'){
         var fstr=id.substring(0, id.length - 1);
          var lstr=id.slice(-1);
        if(lstr=='a'){
             var astr='b';
        }if(lstr=='b'){
           var astr='a';
        }
        var id2=fstr+astr;
       if( val >6){
              $("."+id2).prop('disabled', true);
             $(this).css("border","0.5px solid black");
             $("."+id2).val('');
       }else{
         var x= $("."+id2).val();
          if(val == 4 ){
              $("."+id2).attr("max",6);
            if( x > 6){
              $("."+id2).val('');
            }
          }else if(val == 6){
            $("."+id2).attr("max",4);
            if( x > 4){
            $("."+id2).val('');
            }
          }else if(val ==5){
            $("."+id2).attr("max",5);
            if( x > 5){
                $("."+id2).val('');
            }
          } else if( val > 0 && val < 5){
             $("."+id2).attr("max",6);
             if( x > 6){
                 $("."+id2).val('');
             }
          }else if (val > 4 && val < 6) {
          $("."+id2).attr("max",5);
            if( x > 5){
               $("."+id2).val('');
            }
          }else if(val==""){
                $("."+id2).attr("max",10);
          }
              $("."+id2).prop('disabled', false);
              $("."+id2).css("border","0.5px solid black");
            $(this).css("border","0.5px solid black");
       }
     }else if(part=='att'){
           var att=$('.att').val();
           var attendance=((att / totatt) * 100).toFixed(2);
           $('.attper').val(attendance);
           if(isNaN(att))  att= '';
               $(".att").css("border","0.5px solid black");
         }else if(part=='gtotal'){
           if (val.match(/[^a-bA-B]/g)) {
                 $(this).val(val.replace(/[^a-bA-B]/g, ''));
             }
               var total=$('.gtotal').val().toUpperCase();
              $('.gtotal').val(total);
              if(total=='A' ||   total=='AB'  ){
                var nval=-1;
                var A1=$('.a1').val(nval);
                var A2=$('.a2').val(nval);
                var A3=$('.a3').val(nval);

                var B4A=$('.b4a').val(nval);
                var B4B=$('.b4b').val(nval);
                 var B5A=$('.b5a').val(nval);
                var B5B=$('.b5b').val(nval);

                var C6A=$('.c6a').val(nval);
                var C6B=$('.c6b').val(nval);

               $('.gtotal').css("font-weight",700);
              $('.a1').prop('readonly', true);
              $('.a2').prop('readonly', true);
              $('.a3').prop('readonly', true);



              $('.b4a').prop('readonly', true);
              $('.b4b').prop('readonly', true);
              $('.b5a').prop('readonly', true);
              $('.b5b').prop('readonly', true);
              $('.c6a').prop('readonly', true);
              $('.c6b').prop('readonly', true);

            }else if( total>=0 && total <=40 ){
              var A1=$('.a1').val('');
              var A2=$('.a2').val('');
              var A3=$('.a3').val('');

              var B4A=$('.b4a').val('');
              var B4B=$('.b4b').val('');
              var B5A=$('.b5a').val('');
              var B5B=$('.b5b').val('');
              var C6A=$('.c6a').val('');
              var C6B=$('.c6b').val('');

              $('.a1').prop('readonly', true);
              $('.a2').prop('readonly', true);
              $('.a3').prop('readonly', true);
              $('.b4a').prop('readonly', true);
              $('.b4b').prop('readonly', true);
              $('.b5a').prop('readonly', true);
              $('.b5b').prop('readonly', true);
              $('.c6a').prop('readonly', true);
              $('.c6b').prop('readonly', true);
             ;
            }else{
               var A1=$('.a1').val('');
              var A2=$('.a2').val('');
              var A3=$('.a3').val('');

              var B4A=$('.b4a').val('');
              var B4B=$('.b4b').val('');
              var B5A=$('.b5a').val('');
              var B5B=$('.b5b').val('');
              var C6A=$('.c6a').val('');
              var C6B=$('.c6b').val('');

              $('.a1').prop('readonly', false);
              $('.a2').prop('readonly', false);
              $('.a3').prop('readonly', false);

              $('.b4a').prop('readonly', false);
              $('.b4b').prop('readonly', false);
              $('.b5a').prop('readonly', false);
              $('.b5b').prop('readonly', false);
              $('.c6a').prop('readonly', false);
              $('.c6b').prop('readonly', false);
             ;
            }
         }
         if(part=='PARTA' || part=='PARTBA' ||  part=='PARTBB' || part=='PARTCA' || part=='PARTCB'){
                   var total='';
                 var A1=parseFloat($('.a1').val());
                 var A2=parseFloat($('.a2').val());
                 var A3=parseFloat($('.a3').val());

                 var B4A=parseFloat($('.b4a').val());
                  var B4B=parseFloat($('.b4b').val());
                  var B5A=parseFloat($('.b5a').val());
                  var B5B=parseFloat($('.b5b').val());

                  var C6A=parseFloat($('.c6a').val());
                  var C6B=parseFloat($('.c6b').val());

                 if(isNaN(A1))  A1= '';
                 if(isNaN(A2))  A2= '';
                 if(isNaN(A3))  A3= '';

                 if(isNaN(B4A))  B4A= '';
                  if(isNaN(B4B))  B4B= '';
                  if(isNaN(B5A))  B5A= '';
                  if(isNaN(B5B))  B5B= '';

                  if(isNaN(C6A))  C6A= '';
                  if(isNaN(C6B))  C6B= '';

                 if(A1=='')  A1= 0;
                 if(A2=='')  A2= 0;
                 if(A3=='')  A3= 0;
                  if(B4A=='')  B4A= 0;
                   if(B4B=='')  B4B= 0;
                  if(B5A=='')  B5A= 0;
                   if(B5B=='')  B5B= 0;
                 if(C6A=='')  C6A= 0;
                 if(C6B=='')  C6B= 0;

                 var B4=B4A + B4B;
                 var B5=B5A + B5B;
                 var C6=C6A + C6B;



                 var tot=A1 + A2 + A3 +  B4 + B5 +  C6 ;
                 var gtot=(tot / 40) * 100;
                 var gtot15=((tot / 40) * 15).toFixed(2);
                    $('.gtotal15').val(gtot15);
                    $('.gtotal100').val(gtot);
                 total=tot;
                 if( $('.gtotal').val()=='AB' || $('.gtotal').val()=='A'){
                 }else{
                   $('.gtotal').val(total);
                  $('.gtotal').css("font-weight",700);
                 }
   }
       });
       $('#slistr2021').on('keyup change', '.input', function(e) {
         e.preventDefault();
         var part=$(this).attr('data-part');
         var val=$(this).val();
         var id = $(this).attr('id');
        var totatt=$('.maxatt').val();
        $('.'+id).val(val);
        var att=$('.att').val();
        if(att ==''){
           $('.attper').val('');
        }else{
          var attendance=((att / totatt) * 100).toFixed(2);
          $('.attper').val(attendance);
        }
         var id2='';
         if(part=='PARTA' || part=='PARTB'){
         $(this).css("border","0.5px solid black");
       }else if(part=='PARTCA' || part=='PARTCB'){
         var fstr=id.substring(0, id.length - 1);
          var lstr=id.slice(-1);
        if(lstr=='a'){
             var astr='b';
        }if(lstr=='b'){
           var astr='a';
        }
        var id2=fstr+astr;
       if( val >8){
              $("."+id2).prop('disabled', true);
             $(this).css("border","0.5px solid black");
             $("."+id2).val('');
       }else{
         var x= $("."+id2).val();
          if(val == 4 ){
              $("."+id2).attr("max",8);
            if( x > 8){
              $("."+id2).val('');
            }
          }else if(val == 8){
            $("."+id2).attr("max",4);
            if( x > 4){
            $("."+id2).val('');
            }
          }else if(val ==7){
              $("."+id2).attr("max",5);
            if( x > 5){
            $("."+id2).val('');
            }
          }else if(val ==5){
            $("."+id2).attr("max",7);
            if( x > 7){
                $("."+id2).val('');
            }
          } else if( val > 0 && val < 4){
             $("."+id2).attr("max",8);
             if( x > 8){
                 $("."+id2).val('');
             }
          }else if (val > 4 && val < 7) {
          $("."+id2).attr("max",5);
            if( x > 5){
               $("."+id2).val('');
            }
          }else if(val==""){
                $("."+id2).attr("max",12);
          }
              $("."+id2).prop('disabled', false);
              $("."+id2).css("border","0.5px solid black");
            $(this).css("border","0.5px solid black");
       }
     }else if(part=='att'){
           var att=$('.att').val();
           var attendance=((att / totatt) * 100).toFixed(2);
           $('.attper').val(attendance);
           if(isNaN(att))  att= '';
               $(".att").css("border","0.5px solid black");
         }else if(part=='gtotal'){
           if (val.match(/[^a-bA-B]/g)) {
                 $(this).val(val.replace(/[^a-bA-B]/g, ''));
             }
               var total=$('.gtotal').val().toUpperCase();
              $('.gtotal').val(total);
              if(total=='A' ||   total=='AB'  ){
                var nval=-1;
                var A1=$('.a1').val(nval);
                var A2=$('.a2').val(nval);
                var A3=$('.a3').val(nval);
                var A4=$('.a4').val(nval);
                var B5=$('.b5').val(nval);
                var B6=$('.b6').val(nval);
                var B7=$('.b7').val(nval);
                var C8A=$('.c8a').val(nval);
                var C8B=$('.c8b').val(nval);
                var C9A=$('.c9a').val(nval);
                var C9B=$('.c9b').val(nval);
                var C10A=$('.c10a').val(nval);
                var C10B=$('.c10b').val(nval);
                var C11A=$('.c11a').val(nval);
                var C11B=$('.c11b').val(nval);
               $('.gtotal').css("font-weight",700);
              $('.a1').prop('readonly', true);
              $('.a2').prop('readonly', true);
              $('.a3').prop('readonly', true);
              $('.a4').prop('readonly', true);
              $('.b5').prop('readonly', true);
              $('.b6').prop('readonly', true);
              $('.b7').prop('readonly', true);
              $('.c8a').prop('readonly', true);
              $('.c8b').prop('readonly', true);
              $('.c9a').prop('readonly', true);
              $('.c9b').prop('readonly', true);
              $('.c10a').prop('readonly', true);
              $('.c10b').prop('readonly', true);
              $('.c11a').prop('readonly', true);
              $('.c11b').prop('readonly', true);
            }else{
              var A1=$('.a1').val('');
              var A2=$('.a2').val('');
              var A3=$('.a3').val('');
              var A4=$('.a4').val('');
              var B5=$('.b5').val('');
              var B6=$('.b6').val('');
              var B7=$('.b7').val('');
              var C8A=$('.c8a').val('');
              var C8B=$('.c8b').val('');
              var C9A=$('.c9a').val('');
              var C9B=$('.c9b').val('');
              var C10A=$('.c10a').val('');
              var C10B=$('.c10b').val('');
              var C11A=$('.c11a').val('');
              var C11B=$('.c11b').val('');
              $('.a1').prop('readonly', false);
              $('.a2').prop('readonly', false);
              $('.a3').prop('readonly', false);
              $('.a4').prop('readonly', false);
              $('.b5').prop('readonly', false);
              $('.b6').prop('readonly', false);
              $('.b7').prop('readonly', false);
              $('.c8a').prop('readonly', false);
              $('.c8b').prop('readonly', false);
              $('.c9a').prop('readonly', false);
              $('.c9b').prop('readonly', false);
              $('.c10a').prop('readonly', false);
              $('.c10b').prop('readonly', false);
              $('.c11a').prop('readonly', false);
              $('.c11b').prop('readonly', false);
            }
         }
         if(part=='PARTA' || part=='PARTB' || part=='PARTCA' || part=='PARTCB'){
                   var total='';
                 var A1=parseFloat($('.a1').val());
                 var A2=parseFloat($('.a2').val());
                 var A3=parseFloat($('.a3').val());
                 var A4=parseFloat($('.a4').val());
                 var B5=parseFloat($('.b5').val());
                 var B6=parseFloat($('.b6').val());
                 var B7=parseFloat($('.b7').val());
                 var C8A=parseFloat($('.c8a').val());
                 var C8B=parseFloat($('.c8b').val());
                 var C9A=parseFloat($('.c9a').val());
                 var C9B=parseFloat($('.c9b').val());
                 var C10A=parseFloat($('.c10a').val());
                 var C10B=parseFloat($('.c10b').val());
                 var C11A=parseFloat($('.c11a').val());
                 var C11B=parseFloat($('.c11b').val());
                 if(isNaN(A1))  A1= '';
                 if(isNaN(A2))  A2= '';
                 if(isNaN(A3))  A3= '';
                 if(isNaN(A4))  A4= '';
                 if(isNaN(B5))  B5= '';
                 if(isNaN(B6))  B6= '';
                 if(isNaN(B7))  B7= '';
                 if(isNaN(C8A))  C8A= '';
                 if(isNaN(C8B))  C8B= '';
                 if(isNaN(C9A))  C9A= '';
                 if(isNaN(C9B))  C9B= '';
                 if(isNaN(C10A))  C10A= '';
                 if(isNaN(C10B))  C10B= '';
                 if(isNaN(C11A))  C11A= '';
                 if(isNaN(C11B))  C11B= '';
                 if(A1=='')  A1= 0;
                 if(A2=='')  A2= 0;
                 if(A3=='')  A3= 0;
                 if(A4=='')  A4= 0;
                 if(B5=='')  B5= 0;
                 if(B6=='')  B6= 0;
                 if(B7=='')  B7= 0;
                 if(C8A=='')  C8A= 0;
                 if(C8B=='')  C8B= 0;
                 if(C9A=='')  C9A= 0;
                 if(C9B=='')  C9B= 0;
                 if(C10A=='')  C10A= 0;
                 if(C10B=='')  C10B= 0;
                 if(C11A=='')  C11A= 0;
                 if(C11B=='')  C11B= 0;
                 var C8=C8A + C8B;
                 var C9=C9A + C9B;
                 var C10=C10A + C10B;
                 var C11=C11A + C11B;
                 var C1=0;
                 var C2=0;
                 if(C8 > C9){
                    C1= C8;
                 }else if(C8 < C9){
                    C1= C9;
                 }else {
                    C1=C8;
                 }
                 if(C10 > C11){
                    C2= C10;
                 }else if(C10 < C11){
                    C2= C11;
                 }else {
                    C2=C10;
                 }
                 var tot=A1 + A2 + A3 + A4 + B5 + B6 +  B7 + C1 + C2;
                 var gtot=(tot / 50) * 100;
                 var gtot15=((tot / 50) * 15).toFixed(2);
                    $('.gtotal15').val(gtot15);
                    $('.gtotal100').val(gtot);
                 total=tot;
                 if( $('.gtotal').val()=='AB' || $('.gtotal').val()=='A'){
                 }else{
                   $('.gtotal').val(total);
                  $('.gtotal').css("font-weight",700);
                 }
   }
       });
       $('#slistgeneral,#slistcat').on('keyup change', '.input', function(e) {
         e.preventDefault();
         var part=$(this).attr('data-part');
         var val=$(this).val();
        var totatt=$('.maxatt').val();
        var att=$('.att').val();
        if(att ==''){
           $('.attper').val('');
        }else{
          var attendance=((att / totatt) * 100).toFixed(2);
          $('.attper').val(attendance);
        }
          if(part=='att'){
           var att=$('.att').val();
           var attendance=((att / totatt) * 100).toFixed(2);
           $('.attper').val(attendance);
           if(isNaN(att))  att= '';
               $(".att").css("border","0.5px solid black");
         }else if(part=='gtotal'){
                 if((val <= 50 && val >= 0) || val =='AB' ||  val=='A' || val =='a' ||  val=='ab' || val=='Ab' || val=='aB'){
           // if (val.match(/[^a-bA-B0-9]/g)) {
           //       $(this).val(val.replace(/[^a-bA-B0-9]/g, ''));
           //   }
               var total=val.toUpperCase();
              if(total=='A' ||   total=='AB'  ){
               $('.gtotal').val('AB');
               $('.gtotal15').val('-1');
               $('.gtotal100').val('-1');
               $('.gtotal').css("font-weight",700);
            }else{
              var gtot=(total / 50) * 100;
              var gtot15=((total / 50) * 15).toFixed(2);
                 $('.gtotal15').val(gtot15);
                 $('.gtotal100').val(gtot);
                $('.gtotal').val(total);
                $('.gtotal').css("font-weight",700);
            }
         }else{
           feedback(2, 'Error', "Mark should be within range 0 to 50 or AB ");
            $(".gtotal").css("border","0.5px solid red");
            $('.gtotal').focus();
           $(".gtotal").val('');
         }
       }
       });
       $('#slistr2018').on('keyup change', '.input', function(e) {
         e.preventDefault();
         var part=$(this).attr('data-part');
         var val=$(this).val();
         var id = $(this).attr('id');
        $('.'+id).val(val);
        var totatt=$('.maxatt').val();
        var att=$('.att').val();
        if(att ==''){
           $('.attper').val('');
        }else{
          var attendance=((att / totatt) * 100).toFixed(2);
          $('.attper').val(attendance);
        }
         var id2='';
         if(part=='PARTA'){
         $(this).css("border","0.5px solid black");
       } else if(part=='PARTB'){
         var fstr=id.substring(0, id.length - 1);
          var lstr=id.slice(-1);
        if(lstr=='a'){
             var astr='b';
        }if(lstr=='b'){
           var astr='a';
        }
        var id2=fstr+astr;
        if( val >3){
               $(this).css("border","0.5px solid black");
               $("."+id2).prop('disabled', true);
               $("."+id2).val('');
        }else{
          $("."+id2).prop('disabled', false);
          $("."+id2).css("border","0.5px solid black");
         $(this).css("border","0.5px solid black");
        }
      } else if(part=='PARTC'){
         var fstr=id.substring(0, id.length - 1);
          var lstr=id.slice(-1);
        if(lstr=='a'){
             var astr='b';
        }if(lstr=='b'){
           var astr='a';
        }
        var id2=fstr+astr;
          $("."+id).css("border","0.5px solid gray");
          $("."+id2).css("border","0.5px solid gray");
       if( val >5){
             $("."+id2).prop('disabled', true);
             $(this).css("border","0.5px solid black");
             $("."+id2).val('');
       }else{
         $("."+id2).prop('disabled', false);
         $("."+id2).css("border","0.5px solid black");
         $(this).css("border","0.5px solid black");
       }
     }else if(part=='att'){
           var att=$('.att').val();
           var attendance=((att / totatt) * 100).toFixed(2);
           $('.attper').val(attendance);
           if(isNaN(att))  att= '';
               $(".att").css("border","0.5px solid black");
         }else if(part=='gtotal'){
           if (val.match(/[^a-bA-B]/g)) {
                 $(this).val(val.replace(/[^a-bA-B]/g, ''));
             }
               var total=$('.gtotal').val().toUpperCase();
              $('.gtotal').val(total);
              if(total=='A' ||   total=='AB'  ){
                var nval=-1;
                var A1=$('.a1').val(nval);
                var A2=$('.a2').val(nval);
                var A3=$('.a3').val(nval);
                var A4=$('.a4').val(nval);
                var A5=$('.a5').val(nval);
                var A6=$('.a6').val(nval);
                var B7A=$('.b7a').val(nval);
                var B7B=$('.b7b').val(nval);
                var B8A=$('.b8a').val(nval);
                var B8B=$('.b8b').val(nval);
                var B9A=$('.b9a').val(nval);
                var B9B=$('.b9b').val(nval);
                var C10A=$('.c10a').val(nval);
                var C10B=$('.c10b').val(nval);
                var C11A=$('.c11a').val(nval);
                var C11B=$('.c11b').val(nval);
                var C12A=$('.c12a').val(nval);
                var C12B=$('.c12b').val(nval);
                var C13A=$('.c13a').val(nval);
                var C13B=$('.c13b').val(nval);
               $('.gtotal').css("font-weight",700);
              $('.a1').prop('readonly', true);
              $('.a2').prop('readonly', true);
              $('.a3').prop('readonly', true);
              $('.a4').prop('readonly', true);
              $('.a5').prop('readonly', true);
              $('.a6').prop('readonly', true);
              $('.b7a').prop('readonly', true);
              $('.b7b').prop('readonly', true);
              $('.b8a').prop('readonly', true);
              $('.b8b').prop('readonly', true);
              $('.b9a').prop('readonly', true);
              $('.b9b').prop('readonly', true);
              $('.c10a').prop('readonly', true);
              $('.c10b').prop('readonly', true);
              $('.c11a').prop('readonly', true);
              $('.c11b').prop('readonly', true);
              $('.c12a').prop('readonly', true);
              $('.c12b').prop('readonly', true);
              $('.c13a').prop('readonly', true);
              $('.c13b').prop('readonly', true);
            }else{
              var A1=$('.a1').val('');
              var A2=$('.a2').val('');
              var A3=$('.a3').val('');
              var A4=$('.a4').val('');
              var A5=$('.a5').val('');
              var A6=$('.a6').val('');
              var B7A=$('.b7a').val('');
              var B7B=$('.b7b').val('');
              var B8A=$('.b8a').val('');
              var B8B=$('.b8b').val('');
              var B9A=$('.b9a').val('');
              var B9B=$('.b9b').val('');
              var C10A=$('.c10a').val('');
              var C10B=$('.c10b').val('');
              var C11A=$('.c11a').val('');
              var C11B=$('.c11b').val('');
              var C12A=$('.c12a').val('');
              var C12B=$('.c12b').val('');
              var C13A=$('.c13a').val('');
              var C13B=$('.c13b').val('');
              $('.a1').prop('readonly', false);
              $('.a2').prop('readonly', false);
              $('.a3').prop('readonly', false);
              $('.a4').prop('readonly', false);
              $('.a5').prop('readonly', false);
              $('.a6').prop('readonly', false);
              $('.b7a').prop('readonly', false);
              $('.b7b').prop('readonly', false);
              $('.b8a').prop('readonly', false);
              $('.b8b').prop('readonly', false);
              $('.b9a').prop('readonly', false);
              $('.b9b').prop('readonly', false);
              $('.c10a').prop('readonly', false);
              $('.c10b').prop('readonly', false);
              $('.c11a').prop('readonly', false);
              $('.c11b').prop('readonly', false);
              $('.c12a').prop('readonly', false);
              $('.c12b').prop('readonly', false);
              $('.c13a').prop('readonly', false);
              $('.c13b').prop('readonly', false);
            }
         }
         if(part=='PARTA' || part=='PARTB' || part=='PARTC'){
                   var total='';
                 var A1=parseFloat($('.a1').val());
                 var A2=parseFloat($('.a2').val());
                 var A3=parseFloat($('.a3').val());
                 var A4=parseFloat($('.a4').val());
                 var A5=parseFloat($('.a5').val());
                 var A6=parseFloat($('.a6').val());
                 var B7A=parseFloat($('.b7a').val());
                 var B7B=parseFloat($('.b7b').val());
                 var B8A=parseFloat($('.b8a').val());
                 var B8B=parseFloat($('.b8b').val());
                 var B9A=parseFloat($('.b9a').val());
                 var B9B=parseFloat($('.b9b').val());
                 var C10A=parseFloat($('.c10a').val());
                 var C10B=parseFloat($('.c10b').val());
                 var C11A=parseFloat($('.c11a').val());
                 var C11B=parseFloat($('.c11b').val());
                 var C12A=parseFloat($('.c12a').val());
                 var C12B=parseFloat($('.c12b').val());
                 var C13A=parseFloat($('.c13a').val());
                 var C13B=parseFloat($('.c13b').val());
                 if(isNaN(A1))  A1= '';
                 if(isNaN(A2))  A2= '';
                 if(isNaN(A3))  A3= '';
                 if(isNaN(A4))  A4= '';
                 if(isNaN(A5))  A5= '';
                 if(isNaN(A6))  A6= '';
                 if(isNaN(B7A))  B7A= '';
                 if(isNaN(B7B))  B7B= '';
                 if(isNaN(B8A))  B8A= '';
                 if(isNaN(B8B))  B8B= '';
                 if(isNaN(B9A))  B9A= '';
                 if(isNaN(B9B))  B9B= '';
                 if(isNaN(C10A))  C10A= '';
                 if(isNaN(C10B))  C10B= '';
                 if(isNaN(C11A))  C11A= '';
                 if(isNaN(C11B))  C11B= '';
                 if(isNaN(C12A))  C12A= '';
                 if(isNaN(C12B))  C12B= '';
                 if(isNaN(C13A))  C13A= '';
                 if(isNaN(C13B))  C13B= '';
                 if(A1=='')  A1= 0;
                 if(A2=='')  A2= 0;
                 if(A3=='')  A3= 0;
                 if(A4=='')  A4= 0;
                 if(A5=='')  A5= 0;
                 if(A6=='')  A6= 0;
                 if(B7A=='')  B7A= 0;
                 if(B7B=='')  B7B= 0;
                 if(B8A=='')  B8A= 0;
                 if(B8B=='')  B8B= 0;
                 if(B9A=='')  B9A= 0;
                 if(B9B=='')  B9B= 0;
                 if(C10A=='')  C10A= 0;
                 if(C10B=='')  C10B= 0;
                 if(C11A=='')  C11A= 0;
                 if(C11B=='')  C11B= 0;
                 if(C12A=='')  C12A= 0;
                 if(C12B=='')  C12B= 0;
                 if(C13A=='')  C13A= 0;
                 if(C13B=='')  C13B= 0;
                 var C10=C10A + C10B;
                 var C11=C11A + C11B;
                 var C12=C12A + C12B;
                 var C13=C13A + C13B;
                 var C1=0;
                 var C2=0;
                 if(C10 > C11){
                    C1= C10;
                 }else if(C10 < C11){
                    C1= C11;
                 }else {
                    C1=C10;
                 }
                 if(C12 > C13){
                    C2= C12;
                 }else if(C12 < C13){
                    C2= C13;
                 }else {
                    C2=C12;
                 }
                 var tot=A1 + A2 + A3 + A4 + A5 + A6 + B7A + B7B + B8A + B8B + B9A + B9B + C1 + C2;
                 var gtot=(tot / 50) * 100;
                 var gtot15=((tot / 50) * 15).toFixed(2);
                    $('.gtotal15').val(gtot15);
                    $('.gtotal100').val(gtot);
                 total=tot;
                 if( $('.gtotal').val()=='AB' || $('.gtotal').val()=='A'){
                 }else{
                   $('.gtotal').val(total);
                  $('.gtotal').css("font-weight",700);
                 }
   }
       });
       $('#slisteg').on('keyup change', '.input', function(e) {
         e.preventDefault();
         var part=$(this).attr('data-part');
         var val=$(this).val();
         var id = $(this).attr('id');
        var totatt=$('.maxatt').val();
        $('.'+id).val(val);
        var att=$('.att').val();
        if(att ==''){
           $('.attper').val('');
        }else{
          var attendance=((att / totatt) * 100).toFixed(2);
          $('.attper').val(attendance);
        }
         var id2='';
         if(part=='PARTA' || part=='PARTB'){
         $(this).css("border","0.5px solid black");
       }else if(part=='att'){
           var att=$('.att').val();
           var attendance=((att / totatt) * 100).toFixed(2);
           $('.attper').val(attendance);
           if(isNaN(att))  att= '';
               $(".att").css("border","0.5px solid black");
         }else if(part=='gtotal'){
           if (val.match(/[^a-bA-B]/g)) {
                 $(this).val(val.replace(/[^a-bA-B]/g, ''));
             }
               var total=$('.gtotal').val().toUpperCase();
              $('.gtotal').val(total);
              if(total=='A' ||   total=='AB'  ){
                var nval=-1;
                var A1=$('.a1').val(nval);
                var A2=$('.a2').val(nval);
                var A3=$('.a3').val(nval);
                var A4=$('.a4').val(nval);
                var B5=$('.b5').val(nval);
                var B6=$('.b6').val(nval);
               $('.gtotal').css("font-weight",700);
              $('.a1').prop('readonly', true);
              $('.a2').prop('readonly', true);
              $('.a3').prop('readonly', true);
              $('.a4').prop('readonly', true);
              $('.b5').prop('readonly', true);
              $('.b6').prop('readonly', true);
            }else{
              var A1=$('.a1').val('');
              var A2=$('.a2').val('');
              var A3=$('.a3').val('');
              var A4=$('.a4').val('');
              var B5=$('.b5').val('');
              var B6=$('.b6').val('');
              $('.a1').prop('readonly', false);
              $('.a2').prop('readonly', false);
              $('.a3').prop('readonly', false);
              $('.a4').prop('readonly', false);
              $('.b5').prop('readonly', false);
              $('.b6').prop('readonly', false);
            }
         }
         if(part=='PARTA' || part=='PARTB'){
                   var total='';
                 var A1=parseFloat($('.a1').val());
                 var A2=parseFloat($('.a2').val());
                 var A3=parseFloat($('.a3').val());
                 var A4=parseFloat($('.a4').val());
                 var B5=parseFloat($('.b5').val());
                 var B6=parseFloat($('.b6').val());
                 if(isNaN(A1))  A1= '';
                 if(isNaN(A2))  A2= '';
                 if(isNaN(A3))  A3= '';
                 if(isNaN(A4))  A4= '';
                 if(isNaN(B5))  B5= '';
                 if(isNaN(B6))  B6= '';
                 if(A1=='')  A1= 0;
                 if(A2=='')  A2= 0;
                 if(A3=='')  A3= 0;
                 if(A4=='')  A4= 0;
                 if(B5=='')  B5= 0;
                 if(B6=='')  B6= 0;
                 if(A1 > A2)  {
                   A1 = A1;
                 } else {
                   A1 = A2 ;
                 }
                 if(A3 > A4)  {
                   A2 = A3;
                 } else {
                   A2 = A4 ;
                 }
                 if(B5 > B6)  {
                   B = B5;
                 } else {
                   B = B6 ;
                 }
                 var tot=A1 + A2  + B;
                 var gtot=(tot / 50) * 100;
                 var gtot15=((tot / 50) * 15).toFixed(2);
                    $('.gtotal15').val(gtot15);
                    $('.gtotal100').val(gtot);
                 total=tot;
                 if( $('.gtotal').val()=='AB' || $('.gtotal').val()=='A'){
                 }else{
                   $('.gtotal').val(total);
                  $('.gtotal').css("font-weight",700);
                 }
   }
       });
});
    </script>
  </body>
</html>
