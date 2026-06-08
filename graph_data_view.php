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


    .inline-element {
      display: inline-block; /* Arrange elements inline */
      vertical-align: top; /* Align top for both elements */
      margin-right: 10px; /* Optional: Add some space between elements */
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
            <h1 class="m-0">Graphical Representation</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url().'Staff/dashboard'; ?>">Home</a></li>
              <li class="breadcrumb-item active">Graphical Representation</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
    <br><br>
    <div class="row">
        <div class="card card-success" style="width:300px;margin-left:20px;" align='center'>
            <div class="card-header" style="padding:5px;"> Pass Percentage (Department-wise)</div>
            <div class="card-body">
                <input type="submit" class="btn btn-success pass_percentage" style="padding:0;padding-left:20px;padding-right:20px;" name="ug_pass_percentage" id="ug_pass_percentage" value="UG" />
                <input type="submit" class="btn btn-success pass_percentage" style="padding:0;padding-left:20px;padding-right:20px;" name="pg_pass_percentage" id="pg_pass_percentage" value="PG" />
                <input type="submit" class="btn btn-success pass_percentage" style="padding:0;padding-left:20px;padding-right:20px;" name="mba_pass_percentage" id="mba_pass_percentage" value="MBA" />
            </div>
        </div>
        <div class="card card-success" style="width:300px;margin-left:10px;" align='center'>
            <div class="card-header" style="padding:5px;">Pass Percentage (Subject-wise)</div>
            <div class="card-body">
                <input type="submit" class="btn btn-success subjectwise_percentage" style="padding:0;padding-left:20px;padding-right:20px;" name="ug_subjectwise_percentage" id="ug_subjectwise_percentage" value="UG" />
                <input type="submit" class="btn btn-success subjectwise_percentage" style="padding:0;padding-left:20px;padding-right:20px;" name="pg_subjectwise_percentage" id="pg_subjectwise_percentage" value="PG" />
                <input type="submit" class="btn btn-success subjectwise_percentage" style="padding:0;padding-left:20px;padding-right:20px;" name="mba_subjectwise_percentage" id="mba_subjectwise_percentage" value="MBA" />
            </div>
        </div>
        <div class="card card-success" style="width:300px;margin-left:10px;" align='center'>
            <div class="card-header" style="padding:5px;">Subject-wise Grade Distribution</div>
            <div class="card-body">
                <input type="submit" class="btn btn-success subjectwise_grade" style="padding:0;padding-left:20px;padding-right:20px;" name="ug_subjectwise_grade" id="ug_subjectwise_grade" value="UG" />
                <input type="submit" class="btn btn-success subjectwise_grade" style="padding:0;padding-left:20px;padding-right:20px;" name="pg_subjectwise_grade" id="pg_subjectwise_grade" value="PG" />
                <input type="submit" class="btn btn-success subjectwise_grade" style="padding:0;padding-left:20px;padding-right:20px;" name="mba_subjectwise_grade" id="mba_subjectwise_grade" value="MBA" />
            </div>
        </div>
        <div class="card card-success" style="width:300px;margin-left:10px;" align='center'>
            <div class="card-header" style="padding:5px;">Internal-External Average (Subject-wise)</div>
            <div class="card-body">
                <input type="submit" class="btn btn-success internalexternal_average" style="padding:0;padding-left:20px;padding-right:20px;" name="ug_internalexternal_average" id="ug_internalexternal_average" value="UG" />
                <input type="submit" class="btn btn-success internalexternal_average" style="padding:0;padding-left:20px;padding-right:20px;" name="pg_internalexternal_average" id="pg_internalexternal_average" value="PG" />
                <input type="submit" class="btn btn-success internalexternal_average" style="padding:0;padding-left:20px;padding-right:20px;" name="mba_internalexternal_average" id="mba_internalexternal_average" value="MBA" />
            </div>
        </div>
        <div class="card card-success" style="width:370px;margin-left:10px;" align='center'>
            <div class="card-header" style="padding:5px;">Common Course / Open Electives  Grade Distribution</div>
            <div class="card-body">
                <input type="submit" class="btn btn-success commoncourse_grade" style="padding:0;padding-left:20px;padding-right:20px;" name="ug_commoncourse_grade" id="ug_commoncourse_grade" value="UG" />
                <input type="submit" class="btn btn-success commoncourse_grade" style="padding:0;padding-left:20px;padding-right:20px;" name="pg_commoncourse_grade" id="pg_commoncourse_grade" value="PG" />
                <input type="submit" class="btn btn-success commoncourse_grade" style="padding:0;padding-left:20px;padding-right:20px;" name="mba_commoncourse_grade" id="mba_commoncourse_grade" value="MBA" />
            </div>
        </div>
    </div>

    <div align='center' id="linkdiv"></div>

      <div class="container-fluid">

        <div class="row">
          <div class="col-md-8 offset-md-2">
              <div class="card-body">
                    <form id="graphdatamenu" method="post" enctype="multipart/form-data">

                          <div id="passpercgraph" class="d-none" align='center'>
                                    <table border='1px solid black' name='passTable' id='passTable' class='d-none'></table>
                                    <div align='center'>
                                        <div id='graph_area' style='width:800px;height:600px;background:white;'>
                                            <div id='chart_title1' style='font-size: 18px; font-weight: bold; color: black;'>Pass Percentage (Department-wise)</div>
                                            <div id="pass_graph_area"></div>
                                        </div>
                                        <br><br>
                                        <input class="center-block btn btn-primary" value="Download Graph" type="button" id="passdownloadBtn">
                                    </div>
                           </div>

                           <div id="commoncoursegraph" class="d-none" align='center'>
                                    <table border='1px solid black' name='commTable' id='commTable' class="d-none"></table>
                                    <div align='center'>
                                        <div id='graph_area2' style='width:800px;height:600px;background:white;'>
                                            <div id='chart_title2' style='font-size: 18px; font-weight: bold; color: black;'>Common Course / Open Electives  Grade Distribution</div>
                                            <div id="common_graph_area"></div>
                                        </div>
                                        <br><br>
                                        <input class="center-block btn btn-primary" value="Download Graph" type="button" id="commondownloadBtn">
                                    </div>
                           </div>

                           <div id="subjectgradegraph" class="d-none" align='center'>
                           </div>

                           <div id="subjectpercgraph" class="d-none" align='center'>
                           </div>

                           <div id="intextavggraph" class="d-none" align='center'>
                           </div>
                    </form>
              </div>
          </div>
        </div>




      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
</div><!--wrapper -->
<?php $this->load->view('footer'); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dom-to-image/2.6.0/dom-to-image.min.js"></script>



  <script>

      function passperc_drawChart()  
      {
            var data = new google.visualization.DataTable();
            var table = document.getElementById('passTable');

            var firstColumnHeader = table.rows[0].cells[0].textContent || table.rows[0].cells[0].innerText;
            var lastColumnHeader = table.rows[0].cells[table.rows[0].cells.length - 1].textContent || table.rows[0].cells[table.rows[0].cells.length - 1].innerText;
            data.addColumn('string', firstColumnHeader);
            data.addColumn('number', lastColumnHeader);
            data.addColumn({type: 'string', role: 'annotation'});
 
            for (var i = 1; i < table.rows.length; i++) {
              var row = table.rows[i];
              var category = row.cells[0].getAttribute('data-value');
              var value = parseFloat(row.cells[row.cells.length - 1].textContent || row.cells[row.cells.length - 1].innerText);
              data.addRow([category, value, value.toString()]);
            }

            var options = {
                title: '',
                bar: { groupWidth: "70%" },
                legend: { position: 'none' },
                chartArea: {
                  top: 50,
                  bottom: 50,
                  left: 50,
                  right: 50,
                  backgroundColor: {
                    stroke: '#C0C0C0',
                    strokeWidth: 1
                  }
                },
                width:  800,
                height : 600,  
                vAxis: {
                        title: 'Pass %',
                        titleTextStyle: { italic: false },
                        ticks: [0, 20, 40, 60, 80, 100],
                        baselineColor: '#000',
                        gridlines: {color: 'none', count: 0},
                        viewWindow: {
                            max: 120 
                        }
                },
                annotations: {
                        alwaysOutside: true,
                        stem: {
                        color: "transparent",
                        },
                        textStyle: {
                            color: 'black',
                            fontSize: 12,
                            auraColor: 'none',
                        }, 
                },                  
            }; 

            var chart = new google.visualization.ColumnChart(document.getElementById("pass_graph_area"));
            chart.draw(data, google.charts.Bar.convertOptions(options));


            document.getElementById('passdownloadBtn').addEventListener('click', function() {
                domtoimage.toPng(document.getElementById('graph_area'))
                    .then(function (dataUrl) {
                        var link = document.createElement('a');
                        link.href = dataUrl;
                        link.download = 'Consolidated Pass %.png';
                        link.click();
                    })
                    .catch(function (error) {
                        console.error('Error capturing image:', error);
                    });
            });

      }

      function commoncourse_drawChart()  
      { 
            var data = new google.visualization.DataTable();
            var table = document.getElementById('commTable');

            data.addColumn('string', 'Subject');
            data.addColumn('number', 'O');
            data.addColumn('number', 'A+');
            data.addColumn('number', 'A');
            data.addColumn('number', 'B+');
            data.addColumn('number', 'B');
            data.addColumn('number', 'RA');
            
            var numCols = table.rows[0].cells.length;
            var numRows = table.rows.length;

            for (var col = 1; col < numCols; col++) 
            {
                var rowData = [];          
                for (var row = 0; row < numRows - 3; row++) 
                {
                    if(row == 0)  rowData.push(table.rows[row].cells[col].innerText.toString());
                    else  rowData.push(parseFloat(table.rows[row].cells[col].innerText));
                }               
                data.addRow(rowData);
            }

            var options = {
                title: '',
                bar: { groupWidth: "70%" }, 
                isStacked: true,
                legend: { position: 'top', maxLines: 3 },
                //hAxis: { title: 'Subjects'},  
                chartArea: {
                  backgroundColor: {
                    stroke: '#C0C0C0',
                    strokeWidth: 1
                  }
                },
                width:  800,
                height : 600,  
                vAxis: {
                        title: 'Number of Students',
                        ticks: [0, 20, 40, 60, 80, 100],
                        baselineColor: '#000',
                        viewWindow: {
                            max: 120 
                        }
                },                 
            }; 

            var chart = new google.visualization.ColumnChart(document.getElementById("common_graph_area"));
            chart.draw(data, google.charts.Bar.convertOptions(options));

            document.getElementById('commondownloadBtn').addEventListener('click', function() {
                domtoimage.toPng(document.getElementById('graph_area2'))
                    .then(function (dataUrl) {
                        var link = document.createElement('a');
                        link.href = dataUrl;
                        link.download = 'CommonCourse.png';
                        link.click();
                    })
                    .catch(function (error) {
                        console.error('Error capturing image:', error);
                    });
            });
      }

      function intextavg_drawChart(program)  
      {   
            var data = new google.visualization.DataTable();
            var table = document.getElementById('table'+program);

            data.addColumn('string', 'Subject');
            data.addColumn('number', 'Int');
            data.addColumn({type: 'string', role: 'annotation'});
            data.addColumn('number', 'Ext');
            data.addColumn({type: 'string', role: 'annotation'});

            for (var r = 0; r < table.rows.length; r++) {
              var rowData = [];
              for (var c = 0; c < table.rows[r].cells.length; c++) {

                  if(c == 0)  rowData.push(table.rows[r].cells[c].innerText.toString());
                  else {
                            rowData.push(parseFloat(table.rows[r].cells[c].innerText));
                            rowData.push(table.rows[r].cells[c].innerText.toString());
                  }
              }
              data.addRow(rowData);

            }
            
            var row = table.rows[0];
            var greatestValue = 0;
            for (var i = 1; i < row.cells.length; i++) {
              var value = parseFloat(row.cells[i].textContent);
              if (value > greatestValue) greatestValue = value;
            }

            var ticks = [];
            if(greatestValue >= 80) 
            {
                tickInterval = 20;
                var maxValue = Math.ceil(greatestValue / 10) / 2;
            }
            else if(greatestValue > 20 && greatestValue < 80)
            {
                tickInterval = 10;
                var maxValue = Math.ceil(greatestValue / 10);
            }
            else if(greatestValue <= 20 ) 
            {
                tickInterval = 2;
                var maxValue = (Math.ceil(greatestValue / 10)*10) / 2;
            }

            for (var i = 0; i <= maxValue; i++) {
                ticks.push( i * tickInterval);
            }

            var options = {
                title: '',
                bar: { groupWidth: "60%" },  
                chartArea: {
                      bottom:50,
                      top:30,
                      left:100,
                      right:100,
                      backgroundColor: {
                        stroke: '#C0C0C0',
                        strokeWidth: 1
                      }
                },
                width: 900,
                height : 600,
                vAxis: {
                        title: 'Marks',
                        titleTextStyle: { italic: false },
                        ticks : ticks,
                        baselineColor: '#C0C0C0', 
                        gridlines: {color: '#C0C0C0', count: ticks.length},
                },
                annotations: {
                        alwaysOutside: true,
                        stem: {
                        color: "transparent",
                        },
                        textStyle: {
                            color: 'black',
                            fontSize: 11,
                            auraColor: 'none',
                        }, 
                },                  
            }; 

            var chart = new google.visualization.ColumnChart(document.getElementById("intextgraph_area"+program));
            chart.draw(data, google.charts.Bar.convertOptions(options));


            document.getElementById('intextdownloadBtn'+program).addEventListener('click', function() {
                domtoimage.toPng(document.getElementById('avg_graph_area'+program))
                    .then(function (dataUrl) {
                        var link = document.createElement('a');
                        link.href = dataUrl;
                        link.download = 'IntExt_Avg.png';
                        link.click();
                    })
                    .catch(function (error) {
                        console.error('Error capturing image:', error);
                    });
            });
      }

      function subperc_drawChart(program)  
      {

                var data = new google.visualization.DataTable();
                var table = document.getElementById('table'+program);
                var numCols = table.rows[0].cells.length;
                var numRows = table.rows.length;

                data.addColumn('string', 'subject');
                data.addColumn('number', 'perc');
                data.addColumn({type: 'string', role: 'annotation'});

                for (var col = 0; col < numCols; col++) 
                {
                    var rowData = [];      
                    for (var row = 0; row < numRows; row++) 
                    {
                        if(row == 0)  rowData.push(table.rows[row].cells[col].innerText.toString());
                        else {
                            rowData.push(parseFloat(table.rows[row].cells[col].innerText));
                            rowData.push(table.rows[row].cells[col].innerText.toString());
                        }
                    }    
                    data.addRow(rowData);
                }

                var options = {
                    title: 'Course Wise Pass Percentage',
                    bar: { groupWidth: "70%" },
                    legend: { position: 'none' },
                    chartArea: {
                      bottom:50,
                      top:50,
                      left:100,
                      right:50,
                      backgroundColor: {
                        stroke: '#C0C0C0',
                        strokeWidth: 1
                      }
                    },
                    width: 700,
                    height : 500,
                    vAxis: {
                            title: 'Pass %',
                            ticks: [0, 20, 40, 60, 80, 100],
                            baselineColor: '#000',
                            viewWindow: {
                                max: 120 
                            }
                    },
                    annotations: {
                            alwaysOutside: true,
                            stem: {
                            color: "transparent",
                            },
                            textStyle: {
                                color: 'black',
                                fontSize: 11,
                                auraColor: 'none',
                            }, 
                    },                  
                }; 

                var chart = new google.visualization.ColumnChart(document.getElementById('subpercgraph_area'+program));
                chart.draw(data, google.charts.Bar.convertOptions(options));
               
                document.getElementById('subpercdownloadBtn'+program).addEventListener('click', function() {
                domtoimage.toPng(document.getElementById('subperc_graph_area'+program))
                    .then(function (dataUrl) {
                        var link = document.createElement('a');
                        link.href = dataUrl;
                        link.download = 'SubjectPassPerc.png';
                        link.click();
                    })
                    .catch(function (error) {
                        console.error('Error capturing image:', error);
                    });
                });
      }

      function department_drawChart(program)
      {                
            var data = new google.visualization.DataTable();
            var table = document.getElementById('table'+program);
     
            data.addColumn('string', 'Subject');
            data.addColumn('number', 'O');
            data.addColumn('number', 'A+');
            data.addColumn('number', 'A');
            data.addColumn('number', 'B+');
            data.addColumn('number', 'B');
            data.addColumn('number', 'C');
            
            var numCols = table.rows[0].cells.length;
            var numRows = table.rows.length;

            for (var col = 0; col < numCols; col++) 
            {
                var rowData = [];          
                for (var row = 0; row < numRows - 1; row++) 
                {  
                    if(row == 0)  rowData.push(table.rows[row].cells[col].innerText.toString());
                    else  rowData.push(parseFloat(table.rows[row].cells[col].innerText));
                }               
                data.addRow(rowData);
            }
            
            var row = table.rows[7];
            var greatestValue = 0;
            for (var i = 0; i < row.cells.length; i++) {
              var value = parseFloat(row.cells[i].textContent);
              if (value > greatestValue) greatestValue = value;
            }

            var ticks = [];

            if(greatestValue >= 100) 
            {
                tickInterval = 20;
                var maxValue = Math.ceil(greatestValue / 10) / 2;
            }
            else if(greatestValue > 20 && greatestValue < 100)
            {
                tickInterval = 10;
                var maxValue = Math.ceil(greatestValue / 10);
            }
            else if(greatestValue <= 20 ) 
            {
                tickInterval = 2;
                var maxValue = (Math.ceil(greatestValue / 10)*10) / 2;
            }
            for (var i = 0; i <= maxValue; i++) {
                ticks.push(i * tickInterval);
            }

            var options = {
                title: '',
                bar: { groupWidth: "70%" }, 
                isStacked: true,
                //legend: { position: 'top', maxLines: 3 },
                //hAxis: { title: 'Subjects'},  
                chartArea: {
                  bottom:50,
                  top:30,
                  left:100,
                  right:100,
                  backgroundColor: {
                    stroke: '#C0C0C0',
                    strokeWidth: 1
                  }
                },
                width: 700,
                height : 400,
                vAxis: {
                        title: 'Number of Students',
                        titleTextStyle: { italic: false },
                        ticks : ticks,
                        baselineColor: '#C0C0C0', 
                        gridlines: {color: '#C0C0C0', count: ticks.length}
                },                  
            }; 

            var chart = new google.visualization.ColumnChart(document.getElementById('subgradegraph_area'+program));
            chart.draw(data, google.charts.Bar.convertOptions(options));
           
            document.getElementById('subgradedownloadBtn'+program).addEventListener('click', function() {
            domtoimage.toPng(document.getElementById('subgrade_graph_area'+program))
                .then(function (dataUrl) {
                    var link = document.createElement('a');
                    link.href = dataUrl;
                    link.download = 'CourseWise.png';
                    link.click();
                })
                .catch(function (error) {
                    console.error('Error capturing image:', error);
                });
            });
            

      }

      function common_drawChart()  
      { 
            var data = new google.visualization.DataTable();
            var table = document.getElementById('pggrade_graphtable');
           
            data.addColumn('string', 'Subject');
            data.addColumn('number', 'O');
            data.addColumn('number', 'A+');
            data.addColumn('number', 'A');
            data.addColumn('number', 'B+');
            data.addColumn('number', 'B');
            data.addColumn('number', 'C');
            
            var numCols = table.rows[0].cells.length;
            var numRows = table.rows.length;

            for (var col = 1; col < numCols; col++) 
            {
                var rowData = [];          
                for (var row = 0; row < numRows - 4; row++) 
                {
                    if(row == 0)  rowData.push(table.rows[row].cells[col].innerText.toString());
                    else  rowData.push(parseFloat(table.rows[row].cells[col].innerText));
                }               
                data.addRow(rowData);
            }
   
            var row = table.rows[9];
            var greatestValue = 0;
            for (var i = 1; i < row.cells.length; i++) {
              var value = parseFloat(row.cells[i].textContent);
              if (value > greatestValue) greatestValue = value;
            }
            
            var ticks = [];
            if(greatestValue >= 100) 
            {
                tickInterval = 20;
                var maxValue = Math.ceil(greatestValue / 10) / 2;
            }
            else if(greatestValue > 20 && greatestValue < 100)
            {
                tickInterval = 10;
                var maxValue = Math.ceil(greatestValue / 10);
            }
            else if(greatestValue <= 20 ) 
            {
                tickInterval = 2;
                var maxValue = (Math.ceil(greatestValue / 10)*10) / 2;
            }

            for (var i = 0; i <= maxValue; i++) {
                ticks.push( i * tickInterval);
            }

            var options = {
                title: '',
                bar: { groupWidth: "50%" }, 
                isStacked: true,
                chartArea: {
                  top: 60,
                  bottom: 50,
                  left: 50,
                  right: 100,
                  backgroundColor: {
                    stroke: '#C0C0C0',
                    strokeWidth: 1
                  }
                },
                width:  900,
                height : 600,
                hAxis: {
                    title: 'Subjects',
                    titleTextStyle: { italic: false },
                }, 
                vAxis: {
                        title: 'Number of Students',
                        titleTextStyle: { italic: false },
                        ticks : ticks,
                        baselineColor: '#C0C0C0', 
                        gridlines: {color: '#C0C0C0', count: ticks.length}
                },   
            };   

            var chart = new google.visualization.ColumnChart(document.getElementById("pgsubgradegraph_area"));
            chart.draw(data, google.charts.Bar.convertOptions(options));

            document.getElementById('pgsubgradedownloadBtn').addEventListener('click', function() {
            domtoimage.toPng(document.getElementById('pgsubgrade_graph_area'))
                .then(function (dataUrl) {
                    var link = document.createElement('a');
                    link.href = dataUrl;
                    link.download = 'PG_Subjectwise Grade.png';
                    link.click();
                })
                .catch(function (error) {
                    console.error('Error capturing image:', error);
                });
            });

      }
      function subject_drawChart(subject)
      {
                
                var data = new google.visualization.DataTable();
                var table = document.getElementById('pggrade_graphtable');
                var numCols = table.rows[0].cells.length;
                var numRows = table.rows.length;

                data.addColumn('string', 'Grade');
                data.addColumn('number', subject);
                data.addColumn({type: 'string', role: 'annotation'});

                for (var col = 1; col < numCols; col++) 
                {
                    if(table.rows[0].cells[col].innerText == subject)
                    { 
                        for (var row = 1; row < numRows-4; row++) 
                        {           
                                    var rowData = [];                    
                                    rowData.push(table.rows[row].cells[col].getAttribute('data-info').toString());
                                    rowData.push(parseFloat(table.rows[row].cells[col].innerText));
                                    var annot = table.rows[row].cells[col].getAttribute('data-info')+' , '+table.rows[row].cells[col].innerText;
                                    rowData.push(annot.toString());
                                    data.addRow(rowData);
                        }
                    }     
                }

                var greatestValue = Math.max.apply(null, data.getDistinctValues(1));
                var ticks = [];

                if(greatestValue >= 100) 
                {
                    tickInterval = 20;
                    var maxValue = Math.ceil(greatestValue / 10) / 2;
                }
                else if(greatestValue > 20 && greatestValue < 100)
                {
                    tickInterval = 10;
                    var maxValue = Math.ceil(greatestValue / 10);
                }
                else if(greatestValue <= 20 ) 
                {
                    tickInterval = 2;
                    var maxValue = (Math.ceil(greatestValue / 10)*10) / 2;
                }
                for (var i = 0; i <= maxValue; i++) {
                    ticks.push(i * tickInterval);
                }

                var options = {
                    title: '',
                    curveType: 'function',
                    legend: { position: 'none' },
                    width: 600,
                    height: 400,
                    chartArea: {
                      bottom: 40,
                      top:50,
                      left:50,
                      right:50,
                      backgroundColor: {
                        stroke: '#C0C0C0',
                        strokeWidth: 1
                      }
                    },
                    annotations: {
                      stem: {
                        length: 40  
                      },
                    },
                    hAxis: {
                        title: 'Grades',
                        titleTextStyle: { italic: false },
                        minValue: 0
                    }, 
                    vAxis: {
                            title: 'Number of Students',
                            titleTextStyle: { italic: false },
                            ticks : ticks,
                            baselineColor: '#C0C0C0', 
                            gridlines: {color: 'none', count: 0},
                            minValue: 0,
                            viewWindow: {  min: 0 }
                    },                  
                }; 

                var chart = new google.visualization.LineChart(document.getElementById('graph'+subject));

                chart.draw(data, google.charts.Bar.convertOptions(options));  

                document.getElementById('downloadBtn'+subject).addEventListener('click', function() {
                domtoimage.toPng(document.getElementById('graph_area'+subject))
                    .then(function (dataUrl) {
                        var link = document.createElement('a');
                        link.href = dataUrl;
                        link.download = subject+'_PassPerc.png';
                        link.click();
                    })
                    .catch(function (error) {
                        console.error('Error capturing image:', error);
                    });
                });
      }

      function lab_project_drawChart(lab_pr_subarray)  
      { 
            var data = new google.visualization.DataTable();
            var table = document.getElementById('pggrade_graphtable');

            data.addColumn('string', 'Subject');
            data.addColumn('number', 'O');
            data.addColumn('number', 'A+');
            data.addColumn('number', 'A');
            data.addColumn('number', 'B+');
            data.addColumn('number', 'B');
            data.addColumn('number', 'C');
            
            var numCols = table.rows[0].cells.length;
            var numRows = table.rows.length;

            lab_pr_subarray.forEach((subject, index) => 
            { 
                for (var col = 1; col < numCols; col++) 
                {
                        var rowData = [];
                        if(table.rows[0].cells[col].innerText == subject)
                        {   
                            for (var row = 0; row < numRows - 4; row++) 
                            {   
                                if(row == 0)  rowData.push(table.rows[row].cells[col].innerText.toString());
                                else  rowData.push(parseFloat(table.rows[row].cells[col].innerText));
                            }               
                            data.addRow(rowData);
                        }
                }
            });

            var rows = table.rows;
            var greatestValue = 0;
            for (let i = 1; i < rows.length; i++) {
              var cells = rows[i].cells;
              var value = parseFloat(cells[1].textContent);
              if (value > greatestValue) greatestValue = value;
            }

            if(greatestValue >= 100) 
            {
                tickInterval = 20;
                var maxValue = Math.ceil(greatestValue / 10) / 2;
            }
            else if(greatestValue > 20 && greatestValue < 100)
            {
                tickInterval = 10;
                var maxValue = Math.ceil(greatestValue / 10);
            }
            else if(greatestValue <= 20 ) 
            {
                tickInterval = 2;
                var maxValue = (Math.ceil(greatestValue / 10)*10) / 2;
            }

            var ticks = [];
            for (var i = 0; i <= maxValue; i++) {
                ticks.push( i * tickInterval);
            }

            var options = {
                title: 'Lab-Project Subject Wise Grade Distribution',
                bar: { groupWidth: "20%" }, 
                isStacked: true,
                //legend: { position: 'top', maxLines: 3 },
                chartArea: {
                  bottom: 50,
                  top:100,
                  backgroundColor: {
                    stroke: '#C0C0C0',
                    strokeWidth: 1
                  }
                },
                width: 600,
                height : 400,
                vAxis: {
                        title: 'Number of Students',
                        titleTextStyle: { italic: false },
                        ticks : ticks,
                        baselineColor: '#C0C0C0', 
                        gridlines: {color: '#C0C0C0', count: ticks.length}
                },                
            }; 

            var chart = new google.visualization.ColumnChart(document.getElementById('lab_pr_graph'));
            chart.draw(data, google.charts.Bar.convertOptions(options));
            
            document.getElementById('labprdownloadBtn').addEventListener('click', function() {
            domtoimage.toPng(document.getElementById(lab_pr_graph_area))
                .then(function (dataUrl) {
                    var link = document.createElement('a');
                    link.href = dataUrl;
                    link.download = 'Lab_Project_PassPerc.png';
                    link.click();
                })
                .catch(function (error) {
                    console.error('Error capturing image:', error);
                });
            });
      }

      
$(document).ready(function() 
{  
      $('.pass_percentage').on('click',function (e){
          e.preventDefault();

          var degree = $(this).val();
          $('#passpercgraph').removeClass('d-none');$('#commoncoursegraph').addClass('d-none');$('#subjectgradegraph').addClass('d-none');$('#subjectpercgraph').addClass('d-none');$('#intextavggraph').addClass('d-none');
          $.ajax({
                type: 'post',
                url: "<?php  echo base_url().'Admin_second/pass_percentage_graph' ?>",
                data:{'degree':degree},
                dataType: "json",
                success: function(data){
                    if(data.result==true)
                    {
                        $('#passTable').html(data.table); 
                        google.charts.load('current', {'packages':['corechart', 'bar']});
                        google.charts.setOnLoadCallback(passperc_drawChart);
                    }else{
                        alert(data.msg)
                    }
                    
                }
          });
      }); 
  
      $('.subjectwise_percentage').on('click',function (e){
         e.preventDefault();

         var degree = $(this).val();
         $('#passpercgraph').addClass('d-none');$('#commoncoursegraph').addClass('d-none');$('#subjectgradegraph').addClass('d-none');$('#subjectpercgraph').removeClass('d-none');$('#intextavggraph').addClass('d-none');
           $.ajax({
                        type: 'post',
                        url: "<?php  echo base_url().'Admin_second/subjectwise_perc_graph' ?>",
                        data:{'degree':degree},
                        dataType: "json",
                        success: function(data){
                            if(data.result==true)
                            {
                                $('#subjectpercgraph').empty();
                                var table = data.table;
                                table.forEach(function(item) { 
                                    
                                    $('#subjectpercgraph').append(item.table);
                                    $('#subjectpercgraph').append('<div id="subperc_graph_area'+item.program+'" style="width:700px;height:500px;background:white;"><div id="chart_title4" style="font-size: 18px; font-weight: bold; color: black;">'+item.dep+' Course Wise Pass Percentage</div><div id="subpercgraph_area'+item.program+'"></div></div><br><input class="center-block btn btn-primary" value="Download Graph" type="button" id="subpercdownloadBtn'+item.program+'"><br><br><br>');

                                    google.charts.load('current', {'packages':['corechart', 'bar']});
                                    google.charts.setOnLoadCallback(drawChart);
                                    function drawChart()  
                                    {
                                        subperc_drawChart(item.program);  
                                    }
                                });
                            }else{
                                alert(data.msg)
                            }
                        }
             });  
      }); 

      $('.subjectwise_grade').on('click',function (e){
         e.preventDefault();

         var degree = $(this).val();
         $('#passpercgraph').addClass('d-none');$('#commoncoursegraph').addClass('d-none');$('#subjectgradegraph').removeClass('d-none');$('#subjectpercgraph').addClass('d-none');$('#intextavggraph').addClass('d-none');
         
         if(degree=='MBA')
         {             
              $.ajax({
                    type: 'post',
                    url: "<?php  echo base_url().'Admin_second/subjectwise_grade_graph' ?>",
                    data:{'degree':degree},
                    dataType: "json",
                    success: function(data){

                        if(data.result==true)
                        {  
                            var subjectarray = data.subject;
                            var subjecttypearray = data.subjecttype;
                            var subjectnamearray = data.subjectname;
                            var subjectregisteredarray = data.subjectregistered;
                            
                            var lab_pr_subarray = [];
                        
                            $('#subjectgradegraph').empty();
                            
                            $('#subjectgradegraph').append(data.table);
                            $('#subjectgradegraph').append('<div id="pgsubgrade_graph_area" style="width:900px;height:600px;background:white;"><div id="chart_title3" style="font-size: 18px; font-weight: bold; color: black;">Subject Wise Grade Distribution</div><div id="pgsubgradegraph_area"></div></div><br><input class="center-block btn btn-primary" value="Download Graph" type="button" id="pgsubgradedownloadBtn">');

                            google.charts.load('current', {'packages':['corechart', 'bar']});
                            google.charts.setOnLoadCallback(common_drawChart);

                            subjectarray.forEach(function(subject) 
                            { 
                                var subtype = subjecttypearray[subject];
                                var subreg = subjectregisteredarray[subject];

                                if(subtype == 'lab' || subtype == 'project' || subreg <= 30) {lab_pr_subarray.push(subject); }
                                else { 
                                    $('#subjectgradegraph').append('<br><br><div id="graph_area'+subject+'" style="width:900px;height:500px;background:white;"><div id="chart_title'+subject+'" style="font-size: 18px; font-weight: bold; color: black;">'+subject+' - '+ subjectnamearray[subject]+ '</div><div class="inline-element" id="graph'+subject+'"></div><div class="inline-element" >'+data.tablegrade[subject]+'</div></div><input class="center-block btn btn-primary" value="Download Graph" type="button" id="downloadBtn'+subject+'">');
                                    google.charts.load('current', {'packages':['corechart', 'bar']});
                                    google.charts.setOnLoadCallback(drawChart);  
                                    function drawChart()  
                                    { 
                                        subject_drawChart(subject);
                                    }
                                }
                            });
        
                            if(lab_pr_subarray.length > 0)
                            {
                                var heading = '';
                                lab_pr_subarray.forEach(function(labsubject) 
                                {  
                                     heading = heading + labsubject +' - '+ subjectnamearray[labsubject] + '<br>';
                                });

                                $('#subjectgradegraph').append('<br><br><div id="lab_pr_graph_area" style="width:900px;height:500px;background:white;"><div id="chart_title_lab" style="margin-top:50px; font-size: 18px; font-weight: bold; color: black;">'+heading+' </div><div style="width:800px; font-size: 15px; font-weight: bold; color: black;">Lab/Project & Number of Students registered  <=30  Grade Distribution</div><div class="inline-element" id="lab_pr_graph"></div><div class="inline-element">'+data.tablelab+'</div></div><input class="center-block btn btn-primary" value="Download Graph" type="button" id="labprdownloadBtn">');
                                google.charts.load('current', {'packages':['corechart', 'bar']});
                                google.charts.setOnLoadCallback(drawChart);  
                                function drawChart()  
                                { 
                                    lab_project_drawChart(lab_pr_subarray);
                                }
                                
                            }
                            
                        }else{
                            alert(data.msg)
                        }                          
                    }
               });                                      
         }
         else if(degree=='PG')
         {
             $.ajax({
                    type: 'post',
                    url: "<?php  echo base_url().'Admin_second/subjectwise_grade_graph' ?>",
                    data:{'degree':degree},
                    dataType: "json",
                    success: function(data){
                        if(data.result==true)
                        {  
                            $('#subjectgradegraph').empty();
                            $('#subjectgradegraph').append(data.table);
                            $('#subjectgradegraph').append('<div id="pgsubgrade_graph_area" style="width:900px;height:600px;background:white;"><div id="chart_title3" style="font-size: 18px; font-weight: bold; color: black;">PG Subject Wise Grade Distribution</div><div id="pgsubgradegraph_area"></div></div><br><br><input class="center-block btn btn-primary" value="Download Graph" type="button" id="pgsubgradedownloadBtn">');

                            google.charts.load('current', {'packages':['corechart', 'bar']});
                            google.charts.setOnLoadCallback(common_drawChart);
                            
                        }else{
                            alert(data.msg)
                        }                          
                    }
             });

         } 
         else if(degree=='UG')
         {
            $.ajax({
                    type: 'post',
                    url: "<?php  echo base_url().'Admin_second/subjectwise_grade_graph' ?>",
                    data:{'degree':degree},
                    dataType: "json",
                    success: function(data){
                        if(data.result==true)
                        {   
                            $('#subjectgradegraph').empty();
                            var table = data.table;
                            table.forEach(function(item) {   
                                var deg =  item.degree;
                                $('#subjectgradegraph').append(item.table);
                                $('#subjectgradegraph').append('<div id="subgrade_graph_area'+item.program+'" style="width:700px;height:400px;background:white;"><div id="chart_title3" style="font-size: 18px; font-weight: bold; color: black;">'+item.dep+' Subject Wise Grade Distribution</div><div id="subgradegraph_area'+item.program+'"></div></div><br><input class="center-block btn btn-primary" value="Download Graph" type="button" id="subgradedownloadBtn'+item.program+'"><br><br><br>');

                                google.charts.load('current', {'packages':['corechart', 'bar']});
                                google.charts.setOnLoadCallback(drawChart);
   
                                function drawChart()  
                                { 
                                    department_drawChart(item.program);
                                }
                            });
                        }else{
                            alert(data.msg)
                        }                          
                    }
            });

         }
      }); 

      $('.internalexternal_average').on('click',function (e){
         e.preventDefault();

         var degree = $(this).val();

         $('#passpercgraph').addClass('d-none');$('#commoncoursegraph').addClass('d-none');$('#subjectgradegraph').addClass('d-none');$('#subjectpercgraph').addClass('d-none');$('#intextavggraph').removeClass('d-none');
         $.ajax({
                    type: 'post',
                    url: "<?php  echo base_url().'Admin_second/intext_average_graph' ?>",
                    data:{'degree':degree},
                    dataType: "json",
                    success: function(data){
                        	if(data.result==true)
                            {
                               $('#intextavggraph').empty();
                               var table = data.table;
                               table.forEach(function(item) {   
                                    
                                    $('#intextavggraph').append(item.table);
                                    $('#intextavggraph').append('<div id="avg_graph_area'+item.program+'" style="width:900px;height:600px;background:white;"><div id="chart_title5" style="font-size: 18px; font-weight: bold; color: black;">'+item.dep+' Internal-External Average Subject-wise</div><div id="intextgraph_area'+item.program+'"></div></div><br><input class="center-block btn btn-primary" value="Download Graph" type="button" id="intextdownloadBtn'+item.program+'"><br><br><br>');

                                    google.charts.load('current', {'packages':['corechart', 'bar']});
                                    google.charts.setOnLoadCallback(drawChart);
                                    function drawChart()  
                                    {
                                        intextavg_drawChart(item.program);  
                                    }
                               });
                            }else{
                                alert(data.msg)
                            }
                        
                    }
         });    
      }); 

      $('.commoncourse_grade').on('click',function (e){
         e.preventDefault();

         var degree = $(this).val();
         $('#passpercgraph').addClass('d-none');$('#commoncoursegraph').removeClass('d-none');$('#subjectgradegraph').addClass('d-none');$('#subjectpercgraph').addClass('d-none');$('#intextavggraph').addClass('d-none');
         $.ajax({
                type: 'post',
                url: "<?php  echo base_url().'Admin_second/commoncourse_grade_graph' ?>",
                data:{'degree':degree},
                dataType: "json",
                success: function(data){
                    if(data.result==true)
                    {
                        $('#commTable').html(data.table); 
                        google.charts.load('current', {'packages':['corechart', 'bar']});
                        google.charts.setOnLoadCallback(commoncourse_drawChart);    
                    }else{
                        alert(data.msg)
                    }
                    
                }
         });     
      }); 
});  



  </script>
</body>

</html>
