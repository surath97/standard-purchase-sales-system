<!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Dashboard
            <small>MIS ERP Solution</small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="<?php echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">        <!-- Info boxes -->


          <div class="row">
            <div class="col-md-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Monthly Recap Report</h3>
                  <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-8">
                      <p class="text-center">
                        <strong>Sales: <?php echo $finyear1; ?> to <?php echo $finyear2; ?></strong>
                      </p>
                      <div class="chart">
                        <!-- Sales Chart Canvas -->
                        <canvas id="areaChart" height="180"></canvas>

                      </div><!-- /.chart-responsive -->
                    </div><!-- /.col -->
                    <div class="col-md-4">
                       <form method="post"  action="<?php echo base_url('Home/submitForm'); ?>">
                           <div class="row">
                                <div class="col-sm-10">
                                    <div class="form-group-sm">
                                        <label for="#" class="control-label"><strong>Select Year</strong></label>
                                        <select name="year_md_txt"  id="privileges" class="form-control" onclick="craateUserJsObject.ShowPrivileges();">
                                            <option value="this">This Financial Year</option>
                                            <option value="last" <?php if($year_md_txt=="last"){echo "selected";}?>>Last Financial Year</option>
<!--                                            <option id="custom" value="custom">Custom Range</option>                                        -->
                                        </select>
                                    </div>

                                </div>
                            </div>

<!--                         <div class="resources" style=" display: none;">
                          <div class="row">
                            <div class="form-group-sm col-sm-10 ">
                             <label for="#" class="control-label">From&nbsp;  </label>
                              <div class="input-group">
                                 <input id="from-date" class="form-control date-picker required" type="text" name="from_md_txt" data-date-format="yyyy-mm-dd">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                              </div>
                            </div>
                          </div>

                         <div class="row">
                           <div class="form-group-sm col-sm-10 ">
                            <label for="#" class=" control-label">To&nbsp;  </label>
                              <div class="input-group">
                                <input id="to-date" class="form-control date-picker required" type="text" name="to_md_txt" data-date-format="yyyy-mm-dd" value="<?php
                                 if (!empty($to)) {
                                    echo $to;
                                    } else
                                    echo date('Y-m-d');
                                ?>" required>
                               <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                               </div>
                            </div>
                          </div>
                        </div>
                        </div>-->
                         <br>
                        <button type="submit" class="btn btn-info" name="view">View Monthly Recap Report</button>
                       </form>
                      <?php

                      $totRV=0;
                      $totCS=0;
                      $totPL=0;
                      $totPLM=0;
                      $totExp=0;
                      $totOI=0;
                      $totOE=0;

                      foreach($data1 as $row){
                          //($total_income - $total_cogs - $total_expences) + $total_other_income - $total_other_expences;


                          if(strtolower($row->accounttype)=="income"){ $totRV=($row->other1*-1); }

                          if(strtolower($row->accounttype)=="cost of goods sold"){ $totCS=($row->other1); }

                          if(strtolower($row->accounttype)=="expencse"){ $totExp=($row->other1); }
                          if(strtolower($row->accounttype)=="expense"){ $totExp=($row->other1); }

                          if(strtolower($row->accounttype)=="other income"){ $totOI=($row->other1*-1); }

                          if(strtolower($row->accounttype)=="other expense"){ $totOE=($row->other1); }
                          $totPL=(($totRV) - ($totCS)- ($totExp)) + ( $totOI) - ($totOE);

                      }

                      if ($totRV != 0) {
                        $totPLM = round((($totPL/$totRV)*100),2);

                      } else {
                        $totPLM = 0;
                      }
                      

                      ?><br/>
                      <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-primary pull-right"><?php echo $year;?></span>
                                <h5>Total Income</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins"><?php echo number_format($totRV,2); ?></h1>


<!--                                <div class="stat-percent font-bold text-navy">20% <i class="fa fa-level-up"></i></div>-->
                                <small></small>
                            </div>

                           <div class="ibox-title">

                                <h5>Total Cost</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins"><?php echo number_format($totCS,2); ?></h1>


                                <div class="stat-percent font-bold text-navy"><?php echo $totPLM; ?>% <i class="fa fa-level-up"></i></div>
                                <small></small>
                            </div>
                        </div>


                    </div><!-- /.col -->
                  </div><!-- /.row -->
                </div><!-- ./box-body -->
                <div class="box-footer">
                  <div class="row">
                    <div class="col-sm-3 col-xs-6">
                      <div class="description-block border-right">
<!--                        <span class="description-percentage text-green"><i class="fa fa-caret-up"></i> 17%</span>-->
                        <h5 class="description-header"><?php // $totRV = number_format(($data1[6]->other1*-1),2);
                        if($totRV>-1){ echo number_format($totRV,2); }else{echo "<font color='red'>".number_format($totRV,2)."</font>"; }

                        ?></h5>
                        <span class="description-text">TOTAL REVENUE</span>
                      </div><!-- /.description-block -->
                    </div><!-- /.col -->
                    <div class="col-sm-3 col-xs-6">
                      <div class="description-block border-right">
<!--                        <span class="description-percentage text-yellow"><i class="fa fa-caret-left"></i> 0%</span>-->

                        <h5 class="description-header"><?php // $totCS = number_format((($data1[3]->other1)),2);
                        if($totCS>-1){ echo number_format($totCS,2); }else{echo "<font color='red'>".number_format($totCS,2)."</font>"; }
                        ?></h5>
                        <span class="description-text">TOTAL COST</span>
                      </div><!-- /.description-block -->
                    </div><!-- /.col -->
                    <div class="col-sm-3 col-xs-6">
                      <div class="description-block border-right">
<!--                        <span class="description-percentage text-green"><i class="fa fa-caret-up"></i> 20%</span>-->
                        <h5 class="description-header"><?php // $totPL =  number_format((($data1[6]->other1*-1) - ($data1[3]->other1 )- ($data1[4]->other1)) + ( $data1[10]->other1*-1) - ($data1[9]->other1),2);
                        if($totPL>-1){ echo number_format($totPL,2); }else{echo "<font color='red'>".number_format($totPL,2)."</font>"; }

                        ?></h5>
                        <span class="description-text">TOTAL PROFIT / LOSS</span>
                      </div><!-- /.description-block -->
                    </div><!-- /.col -->
                    <div class="col-sm-3 col-xs-6">
                      <div class="description-block">
<!--                        <span class="description-percentage text-red"><i class="fa fa-caret-down"></i> 18%</span>-->
                        <h5 class="description-header"><?php // $totPLM = round((((($data1[6]->other1*-1) - ($data1[3]->other1 )- ($data1[4]->other1)) + ( $data1[10]->other1*-1) - ($data1[9]->other1))/($data1[6]->other1*-1)*100),2);
                        if($totPLM>-1){ echo $totPLM."%"; }else{echo "<font color='red'>".$totPLM."%</font>"; }


                        ?></h5>
                        <span class="description-text">TOTAL PROFIT / LOSS MARGIN</span>
                      </div><!-- /.description-block -->
                    </div>
                  </div><!-- /.row -->
                </div><!-- /.box-footer -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->

          <!-- Main row -->
          <div class="row">
            <!-- Left col -->
            <div class="col-md-8">
           <!-- BAR CHART -->
              <div class="box box-success">
                <div class="box-header with-border">
                  <h3 class="box-title">Income & Expenses</h3>
                  <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                  </div>
                </div>
                <div class="box-body">
                  <div class="chart">
                    <canvas id="barChart" height="128"></canvas>
                  </div>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->

            <div class="col-md-4">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Expenses</h3>
                  <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="chart-responsive">
                        <canvas id="pieChart" height="150"></canvas>
                      </div><!-- ./chart-responsive -->
                    </div><!-- /.col -->
<!--                    <div class="col-md-4">
                      <ul class="chart-legend clearfix">
                        <li><i class="fa fa-circle-o text-red"></i> Chrome</li>
                        <li><i class="fa fa-circle-o text-green"></i> IE</li>
                        <li><i class="fa fa-circle-o text-yellow"></i> FireFox</li>
                        <li><i class="fa fa-circle-o text-aqua"></i> Safari</li>
                        <li><i class="fa fa-circle-o text-light-blue"></i> Opera</li>
                        <li><i class="fa fa-circle-o text-gray"></i> Navigator</li>
                      </ul>
                    </div> /.col -->
                  </div><!-- /.row -->
                </div><!-- /.box-body -->
                <div class="box-footer no-padding">
                  <ul class="nav nav-pills nav-stacked">
                      <?php
                      $i=1;
                      foreach($data3 as $row){
                          $i++;

                              if($row->other1>-1){
                          echo '<li><a href="#">'.$row->accountName.' <span class="pull-right text-green"><i class="fa fa-angle-up"></i> '.$row->other1.'</span></a></li>';
                      }else{
                           echo '<li><a href="#">'.$row->accountName.' <span class="pull-right text-red"><i class="fa fa-angle-down"></i> '.$row->other1.'</span></a></li>';

                      }


                      }
                      ?>

                  </ul>
                </div><!-- /.footer -->
              </div><!-- /.box -->


            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->


    </div><!-- ./wrapper -->



   <script>

   var Privileges = jQuery('#privileges');
   var select = this.value;
    Privileges.change(function () {
    if ($(this).val() == 'custom') {
        $('.resources').show();
     }
    else $('.resources').hide();
    });

//     function range(){
//
//
//
//            var frm= document.getElementById("from-date").value;
//            var arr = frm.split("-");
//            var frmmonthNo = parseInt(arr[1],10);
//            var frmyearNo = parseInt(arr[0],10);
//
//
//            var to= document.getElementById("to-date").value;
//            var arr = to.split("-");
//            var tomonthNo = parseInt(arr[1],10);
//            var toyearNo = parseInt(arr[0],10);
//
//            var months = ["","January", "February", "March", "April", "May", "June", "July", "August", "September", "Octomber", " November", "December"];
//
//            toMonName = months[tomonthNo] ;
//            frmMonName = months[frmmonthNo];
//
//           // alert(toyearNo);
//
//
//    var monthNames = [ "January", "February", "March", "April", "May", "June",
//            "July", "August", "September", "October", "November", "December" ];
//
//    function diff(from, to) {
//        var arr = [];
//        var datFrom = new Date('1 ' + from);
//        var datTo = new Date('1 ' + to);
//        var fromYear =  datFrom.getFullYear();
//        var toYear =  datTo.getFullYear();
//        var diffYear = (12 * (toYear - fromYear)) + datTo.getMonth();
//
//        for (var i = datFrom.getMonth(); i <= diffYear; i++) {
//            arr.push(monthNames[i%12] + " " + Math.floor(fromYear+(i/12)));
//        }
//
//        return arr;
//     }
//
//
//       var monthList=(diff(frmMonName+''+frmyearNo, toMonName+''+toyearNo));
//
//         //--------------
//        //- AREA CHART -
//        //--------------
//
//        // Get context with jQuery - using jQuery's .get() method.
//        var areaChartCanvas = $("#areaChart").get(0).getContext("2d");
//        // This will get the first returned node in the jQuery collection.
//        var areaChart = new Chart(areaChartCanvas);
//
//        var areaChartData = {
//
//          labels: monthList,
//
//          datasets: [
//            {
//              label: "Electronics",
//              fillColor: "rgba(210, 214, 222, 1)",
//              strokeColor: "rgba(210, 214, 222, 1)",
//              pointColor: "rgba(210, 214, 222, 1)",
//              pointStrokeColor: "#c1c7d1",
//              pointHighlightFill: "#fff",
//              pointHighlightStroke: "rgba(220,220,220,1)",
//              data: [65, 59, 80, 81, 56,34,65,23,89,12,34,90]
//            },
//            {
//              label: "Digital Goods",
//              fillColor: "rgba(60,141,188,0.9)",
//              strokeColor: "rgba(60,141,188,0.8)",
//              pointColor: "#3b8bba",
//              pointStrokeColor: "rgba(60,141,188,1)",
//              pointHighlightFill: "#fff",
//              pointHighlightStroke: "rgba(60,141,188,1)",
//              data: [28, 48, 40, 19, 86,80, 81, 56,34,65,23,89]
//            }
//          ]
//        }
//
//        var areaChartOptions = {
//          //Boolean - If we should show the scale at all
//          showScale: true,
//          //Boolean - Whether grid lines are shown across the chart
//          scaleShowGridLines: false,
//          //String - Colour of the grid lines
//          scaleGridLineColor: "rgba(0,0,0,.05)",
//          //Number - Width of the grid lines
//          scaleGridLineWidth: 1,
//          //Boolean - Whether to show horizontal lines (except X axis)
//          scaleShowHorizontalLines: true,
//          //Boolean - Whether to show vertical lines (except Y axis)
//          scaleShowVerticalLines: true,
//          //Boolean - Whether the line is curved between points
//          bezierCurve: true,
//          //Number - Tension of the bezier curve between points
//          bezierCurveTension: 0.3,
//          //Boolean - Whether to show a dot for each point
//          pointDot: false,
//          //Number - Radius of each point dot in pixels
//          pointDotRadius: 4,
//          //Number - Pixel width of point dot stroke
//          pointDotStrokeWidth: 1,
//          //Number - amount extra to add to the radius to cater for hit detection outside the drawn point
//          pointHitDetectionRadius: 20,
//          //Boolean - Whether to show a stroke for datasets
//          datasetStroke: true,
//          //Number - Pixel width of dataset stroke
//          datasetStrokeWidth: 2,
//          //Boolean - Whether to fill the dataset with a color
//          datasetFill: true,
//          //String - A legend template
//          legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].lineColor%>\"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>",
//          //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
//          maintainAspectRatio: false,
//          //Boolean - whether to make the chart responsive to window resizing
//          responsive: true
//        };
//
//        //Create the line chart
//        areaChart.Line(areaChartData, areaChartOptions);
//
//
//        //-------------
//        //- PIE CHART -
//        //-------------
//        // Get context with jQuery - using jQuery's .get() method.
//        var pieChartCanvas = $("#pieChart").get(0).getContext("2d");
//        var pieChart = new Chart(pieChartCanvas);
//        var PieData = [
//          {
//            value: 700,
//            color: "#f56954",
//            highlight: "#f56954",
//            label: "Chrome"
//          },
//          {
//            value: 500,
//            color: "#00a65a",
//            highlight: "#00a65a",
//            label: "IE"
//          },
//          {
//            value: 400,
//            color: "#f39c12",
//            highlight: "#f39c12",
//            label: "FireFox"
//          },
//          {
//            value: 600,
//            color: "#00c0ef",
//            highlight: "#00c0ef",
//            label: "Safari"
//          },
//          {
//            value: 300,
//            color: "#3c8dbc",
//            highlight: "#3c8dbc",
//            label: "Opera"
//          },
//          {
//            value: 100,
//            color: "#d2d6de",
//            highlight: "#d2d6de",
//            label: "Navigator"
//          }
//        ];
//        var pieOptions = {
//          //Boolean - Whether we should show a stroke on each segment
//          segmentShowStroke: true,
//          //String - The colour of each segment stroke
//          segmentStrokeColor: "#fff",
//          //Number - The width of each segment stroke
//          segmentStrokeWidth: 2,
//          //Number - The percentage of the chart that we cut out of the middle
//          percentageInnerCutout: 50, // This is 0 for Pie charts
//          //Number - Amount of animation steps
//          animationSteps: 100,
//          //String - Animation easing effect
//          animationEasing: "easeOutBounce",
//          //Boolean - Whether we animate the rotation of the Doughnut
//          animateRotate: true,
//          //Boolean - Whether we animate scaling the Doughnut from the centre
//          animateScale: false,
//          //Boolean - whether to make the chart responsive to window resizing
//          responsive: true,
//          // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
//          maintainAspectRatio: false,
//          //String - A legend template
//          legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<segments.length; i++){%><li><span style=\"background-color:<%=segments[i].fillColor%>\"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>"
//        };
//        //Create pie or douhnut chart
//        // You can switch between pie and douhnut using the method below.
//        pieChart.Doughnut(PieData, pieOptions);
//
//        //-------------
//        //- BAR CHART -
//        //-------------
//        var barChartCanvas = $("#barChart").get(0).getContext("2d");
//        var barChart = new Chart(barChartCanvas);
//        var barChartData = areaChartData;
//        barChartData.datasets[1].fillColor = "#00a65a";
//        barChartData.datasets[1].strokeColor = "#00a65a";
//        barChartData.datasets[1].pointColor = "#00a65a";
//        var barChartOptions = {
//          //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
//          scaleBeginAtZero: true,
//          //Boolean - Whether grid lines are shown across the chart
//          scaleShowGridLines: true,
//          //String - Colour of the grid lines
//          scaleGridLineColor: "rgba(0,0,0,.05)",
//          //Number - Width of the grid lines
//          scaleGridLineWidth: 1,
//          //Boolean - Whether to show horizontal lines (except X axis)
//          scaleShowHorizontalLines: true,
//          //Boolean - Whether to show vertical lines (except Y axis)
//          scaleShowVerticalLines: true,
//          //Boolean - If there is a stroke on each bar
//          barShowStroke: true,
//          //Number - Pixel width of the bar stroke
//          barStrokeWidth: 2,
//          //Number - Spacing between each of the X value sets
//          barValueSpacing: 5,
//          //Number - Spacing between data sets within X values
//          barDatasetSpacing: 1,
//          //String - A legend template
//          legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].fillColor%>\"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>",
//          //Boolean - whether to make the chart responsive
//          responsive: true,
//          maintainAspectRatio: false
//        };
//
//        barChartOptions.datasetFill = false;
//        barChart.Bar(barChartData, barChartOptions);
//
//
//
//        }


$(function charts() {

/* ChartJS
* -------
* Here we will create a few charts using ChartJS
*/

//--------------
//- AREA CHART -
//--------------

// Get context with jQuery - using jQuery's .get() method.
var areaChartCanvas = $("#areaChart").get(0).getContext("2d");
// This will get the first returned node in the jQuery collection.
var areaChart = new Chart(areaChartCanvas);
    <?php

    $jan=0;
    $feb=0;
    $mar=0;
    $ap=0;
    $may=0;
    $jun=0;
    $july=0;
    $aug=0;
    $sep=0;
    $oct=0;
    $nov=0;
    $dec=0;

    foreach($data2 as $month){

        $currdate=explode("-",$month->date);

        if($currdate[1]=="01"){
         $jan+=$month->other1 *-1;
     }
     if($currdate[1]=="02"){
         $feb+=$month->other1 *-1;
     }
     if($currdate[1]=="03"){
         $mar+=$month->other1 *-1;
     }
     if($currdate[1]=="04"){
         $ap+=$month->other1 *-1;
     }
     if($currdate[1]=="05"){
         $may+=$month->other1 *-1;
     }
     if($currdate[1]=="06"){
         $jun+=$month->other1 *-1;
     }
     if($currdate[1]=="07"){
         $july+=$month->other1 *-1;
     }
     if($currdate[1]=="08"){
         $aug+=$month->other1 *-1;
     }
     if($currdate[1]=="09"){
         $sep+=$month->other1 *-1;
     }
     if($currdate[1]=="10"){
         $oct+=$month->other1 *-1;
     }
     if($currdate[1]=="11"){
         $nov+=$month->other1 *-1;
     }
     if($currdate[1]=="12"){
         $dec+=$month->other1 *-1;
     }
    }


    ?>
var areaChartData = {

 labels: ["Apr", "May", "Jun", "Jul","Aug","Sep","Oct","Nov","Dec","Jan", "Feb", "Mar", ],

 datasets: [
   {
     label: "Electronics",
     fillColor: "rgba(60,141,188,0.9)",
     strokeColor: "rgba(60,141,188,0.9)",
     pointColor: "rgba(60,141,188,0.9)",
     pointStrokeColor: "#c1c7d1",
     pointHighlightFill: "#fff",
     pointHighlightStroke: "rgba(220,220,220,1)",
     data: [<?php echo $ap;?>, <?php echo $may;?>, <?php echo $jun;?>, <?php echo $july;?>, <?php echo $aug;?>,<?php echo $sep;?>, <?php echo $oct;?>, <?php echo $nov;?>, <?php echo $dec;?>, <?php echo $jan;?>, <?php echo $feb;?>, <?php echo $mar;?>]
     }
//            ,
//            {
//              label: "Digital Goods",
//              fillColor: "rgba(60,141,188,0.9)",
//              strokeColor: "rgba(60,141,188,0.8)",
//              pointColor: "#3b8bba",
//              pointStrokeColor: "rgba(60,141,188,1)",
//              pointHighlightFill: "#fff",
//              pointHighlightStroke: "rgba(60,141,188,1)",
//              data: [2.8, 4.8, 4.0, 1.9, 8.6, 2.7, 9.0,3.4, 6.7, 1.2, 4.5, 5.5]
//            }
 ]
};

var areaChartOptions = {
 //Boolean - If we should show the scale at all
 showScale: true,
 //Boolean - Whether grid lines are shown across the chart
 scaleShowGridLines: false,
 //String - Colour of the grid lines
 scaleGridLineColor: "rgba(0,0,0,.05)",
 //Number - Width of the grid lines
 scaleGridLineWidth: 1,
 //Boolean - Whether to show horizontal lines (except X axis)
 scaleShowHorizontalLines: true,
 //Boolean - Whether to show vertical lines (except Y axis)
 scaleShowVerticalLines: true,
 //Boolean - Whether the line is curved between points
 bezierCurve: true,
 //Number - Tension of the bezier curve between points
 bezierCurveTension: 0.3,
 //Boolean - Whether to show a dot for each point
 pointDot: false,
 //Number - Radius of each point dot in pixels
 pointDotRadius: 4,
 //Number - Pixel width of point dot stroke
 pointDotStrokeWidth: 1,
 //Number - amount extra to add to the radius to cater for hit detection outside the drawn point
 pointHitDetectionRadius: 20,
 //Boolean - Whether to show a stroke for datasets
 datasetStroke: true,
 //Number - Pixel width of dataset stroke
 datasetStrokeWidth: 2,
 //Boolean - Whether to fill the dataset with a color
 datasetFill: true,
 //String - A legend template
 legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].lineColor%>\"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>",
 //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
 maintainAspectRatio: false,
 //Boolean - whether to make the chart responsive to window resizing
 responsive: true
};

//Create the line chart
areaChart.Line(areaChartData, areaChartOptions);



//-------------
//- PIE CHART -
//-------------
// Get context with jQuery - using jQuery's .get() method.
var pieChartCanvas = $("#pieChart").get(0).getContext("2d");
var pieChart = new Chart(pieChartCanvas);
<?php
function random_color() {
return random_color_part() . random_color_part() . random_color_part();
}
function random_color_part() {
return str_pad( dechex( mt_rand( 0, 255 ) ), 2, '0', STR_PAD_LEFT);
}


?>
var PieData = [

   <?php
   foreach($data3 as $exp){
       $randcolor=random_color();
       echo '{
   value: '.$exp->other1.',
   color: "#'.$randcolor.'",
   highlight: "#'.$randcolor.'",
   label: "'.$exp->accountName.'"
 },';


   }
   ?>

];
var pieOptions = {
 //Boolean - Whether we should show a stroke on each segment
 segmentShowStroke: true,
 //String - The colour of each segment stroke
 segmentStrokeColor: "#fff",
 //Number - The width of each segment stroke
 segmentStrokeWidth: 2,
 //Number - The percentage of the chart that we cut out of the middle
 percentageInnerCutout: 50, // This is 0 for Pie charts
 //Number - Amount of animation steps
 animationSteps: 100,
 //String - Animation easing effect
 animationEasing: "easeOutBounce",
 //Boolean - Whether we animate the rotation of the Doughnut
 animateRotate: true,
 //Boolean - Whether we animate scaling the Doughnut from the centre
 animateScale: false,
 //Boolean - whether to make the chart responsive to window resizing
 responsive: true,
 // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
 maintainAspectRatio: false,
 //String - A legend template
 legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<segments.length; i++){%><li><span style=\"background-color:<%=segments[i].fillColor%>\"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>"
};
//Create pie or douhnut chart
// You can switch between pie and douhnut using the method below.
pieChart.Doughnut(PieData, pieOptions);

//-------------
//- BAR CHART -
//-------------

var areaChartData2 = {

 labels: ["Apr", "May", "Jun", "Jul","Aug","Sep","Oct","Nov","Dec","Jan", "Feb", "Mar", ],

 datasets: [
   {
     label: "Income",
     fillColor: "rgba(60,141,188,0.9)",
     strokeColor: "rgba(60,141,188,0.9)",
     pointColor: "rgba(60,141,188,0.9)",
     pointStrokeColor: "#c1c7d1",
     pointHighlightFill: "#fff",
     pointHighlightStroke: "rgba(220,220,220,1)",
     data: [<?php echo str_replace("-","",$ap);?>, <?php echo str_replace("-","",$may);?>, <?php echo str_replace("-","",$jun);?>, <?php echo str_replace("-","",$july);?>, <?php echo str_replace("-","",$aug);?>,<?php echo str_replace("-","",$sep);?>, <?php echo str_replace("-","",$oct);?>, <?php echo str_replace("-","",$nov);?>, <?php echo str_replace("-","",$dec);?>, <?php echo str_replace("-","",$jan);?>, <?php echo str_replace("-","",$feb);?>, <?php echo str_replace("-","",$mar);?>]

     }

        <?php

    $jan=0;
    $feb=0;
    $mar=0;
    $ap=0;
    $may=0;
    $jun=0;
    $july=0;
    $aug=0;
    $sep=0;
    $oct=0;
    $nov=0;
    $dec=0;

    foreach($data4 as $month){

        $currdate=explode("-",$month->date);
       //  print_r($currdate);

       if($currdate[1]=="01"){
         $jan+=$month->other1;
     }
     if($currdate[1]=="02"){
         $feb+=$month->other1;
     }
     if($currdate[1]=="03"){
         $mar+=$month->other1;
     }
     if($currdate[1]=="04"){
         $ap+=$month->other1;
     }
     if($currdate[1]=="05"){
         $may+=$month->other1;
     }
     if($currdate[1]=="06"){
         $jun+=$month->other1;
     }
     if($currdate[1]=="07"){
         $july+=$month->other1;
     }
     if($currdate[1]=="08"){
         $aug+=$month->other1;
     }
     if($currdate[1]=="09"){
         $sep+=$month->other1;
     }
     if($currdate[1]=="10"){
         $oct+=$month->other1;
     }
     if($currdate[1]=="11"){
         $nov+=$month->other1;
     }
     if($currdate[1]=="12"){
         $dec+=$month->other1;
     }
    }


    ?>
   ,
   {

     label: "Expenses",
     fillColor: "rgba(60,141,188,0.9)",
     strokeColor: "rgba(60,141,188,0.8)",
     pointColor: "#3b8bba",
     pointStrokeColor: "rgba(60,141,188,1)",
     pointHighlightFill: "#fff",
     pointHighlightStroke: "rgba(60,141,188,1)",
                  data: [<?php echo $ap;?>, <?php echo $may;?>, <?php echo $jun;?>, <?php echo $july;?>, <?php echo $aug;?>,<?php echo $sep;?>, <?php echo $oct;?>, <?php echo $nov;?>, <?php echo $dec;?>, <?php echo $jan;?>, <?php echo $feb;?>, <?php echo $mar;?>]

   }
 ]
};

var barChartCanvas = $("#barChart").get(0).getContext("2d");
var barChart = new Chart(barChartCanvas);
var barChartData = areaChartData2;
barChartData.datasets[1].fillColor = "#00a65a";
barChartData.datasets[1].strokeColor = "#00a65a";
barChartData.datasets[1].pointColor = "#00a65a";
var barChartOptions = {
 //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
 scaleBeginAtZero: true,
 //Boolean - Whether grid lines are shown across the chart
 scaleShowGridLines: true,
 //String - Colour of the grid lines
 scaleGridLineColor: "rgba(0,0,0,.05)",
 //Number - Width of the grid lines
 scaleGridLineWidth: 1,
 //Boolean - Whether to show horizontal lines (except X axis)
 scaleShowHorizontalLines: true,
 //Boolean - Whether to show vertical lines (except Y axis)
 scaleShowVerticalLines: true,
 //Boolean - If there is a stroke on each bar
 barShowStroke: true,
 //Number - Pixel width of the bar stroke
 barStrokeWidth: 2,
 //Number - Spacing between each of the X value sets
 barValueSpacing: 5,
 //Number - Spacing between data sets within X values
 barDatasetSpacing: 1,
 //String - A legend template
 legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].fillColor%>\"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>",
 //Boolean - whether to make the chart responsive
 responsive: true,
 maintainAspectRatio: false
};

barChartOptions.datasetFill = false;
barChart.Bar(barChartData, barChartOptions);
});
    </script>
