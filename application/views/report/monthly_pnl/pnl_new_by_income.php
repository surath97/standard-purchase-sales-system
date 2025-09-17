<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css"/>
    <script src="//code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.flash.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
    <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/vfs_fonts.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.print.min.js"></script>
    <!-- Content Header (Page header) MG -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Monthly Profit and Loss Report
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                        ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("success_msg", "");
                    }
                    ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) {
                        ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>
                    <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body well">
                <!--***********************Start creating your amazing application!**********************-->
                <div class="box box-primary col-sm-10">
                    <div class="box-header with-border">
                        <!--<h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <div class="panel panel-primary">
                        <div class="panel-heading"><h4->Filter Panel</h4-></div>
                        <div class="panel-body">
                            <form class="form-horizontal" action="<?php echo base_url('Monthly_pnl_report'); ?>" method="post">
                                <div class="box-body">
                                        <script>
                                  window.onload=function () {

                                      $("body").addClass('sidebar-collapse');

                                      $(".date-picker2").datepicker( {
                                          format: "yyyy",
                                          viewMode: "years",
                                          minViewMode: "years"
                                      });

                                  }
                                        </script>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> Year: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker2 required" value="<?php echo $from; ?>"data-date-format="yyyy"  name="from" id="from" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- /.box-body -->

                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit" value="view_report" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body" style="overflow: auto;min-height: 400px">

                                <p style="color:red">* If can't see data scroll right</p>
                                <table id="example1" class=" change_order_items table table-striped table-condensed- table-bordered">

    <thead>
        <tr>
            <td style="min-width:200px;"></td>

            <th>Jan</th>
            <th>%</th>
            <th>Feb</th>
            <th>%</th>
            <th>Mar</th>
            <th>%</th>
            <th>Apr</th>
            <th>%</th>
            <th>May</th>
            <th>%</th>
            <th>Jun</th>
            <th>%</th>
            <th>Jul</th>
            <th>%</th>
            <th>Aug</th>
            <th>%</th>
            <th>Sep</th>
            <th>%</th>
            <th>Oct</th>
            <th>%</th>
            <th>Nov</th>
            <th>%</th>
            <th>Dec</th>
            <th>%</th>

            <th>Total</th>
            <th>%</th>
            <td></td>
        </tr>
    </thead>

    <tbody>

    <?php

        $space          =   "&nbsp;";
        $space2          =   "&nbsp;&nbsp;&nbsp;";
        $last_space          =   "";

        $gross_profit   =   0;
        $gross_profit2   =   0;
        $total_expense   =   0;
        $total_expense2   =   0;


        $gross_profit_month   =   array();
        $gross_profit2_month   =   array();
        $total_expense_month   =   array();
        $total_expense2_month   =   array();
        $net_income_month   =   array();


        $last_type      =   "";
        $last_type_am   =   "FSADA";

        $last_type_am_month   =   array();

        $net_income     =   0;

        $sub_show       =   array();
        $i              =   0;

        $k              =   0;
        $scripts        =   "";
        $h              =   1;
        $incomeTot      =   array();
        $incomeTot[0]=0;
        $incomeTot[1]=0;
        $incomeTot[2]=0;
        $incomeTot[3]=0;
        $incomeTot[4]=0;
        $incomeTot[5]=0;
        $incomeTot[6]=0;
        $incomeTot[7]=0;
        $incomeTot[8]=0;
        $incomeTot[9]=0;
        $incomeTot[10]=0;
        $incomeTot[11]=0;
        foreach ($report as $row){
            $numofsub   =   explode(":",$row->subName2);
            $spaces     =   "";
            $spaces2     =   "";

            if($row->subof!=null AND $row->subof!="") {
                $id_array = $k;
                $k++;
                $sub_show[$id_array]['name'] = $row->accountName;
                $sub_show[$id_array]['showd'] = 0;
                $sub_show[$id_array]['space'] = $space;
            }
            if(count($numofsub)==1){
                $last_space="";
            }
            for($z=0;$z<count($numofsub);$z++){
                $spaces.=$space2;
            }
            for($z=0;$z<count($numofsub);$z++){
                $spaces2.=$space;
            }
            foreach ($numofsub as $subs){
                    $last_space.=$space;
                    foreach($sub_show as $key=>$rowz){
                        if($sub_show[$key]['name']==$subs){
                            if(isset($sub_show[$key]['total'])){
                                $sub_show[$key]['total']+=$row->other4;

                                $sub_show[$key]['total2'][0]   +=   $row->jan;
                                $sub_show[$key]['total2'][1]   +=   $row->feb;
                                $sub_show[$key]['total2'][2]   +=   $row->mar;
                                $sub_show[$key]['total2'][3]   +=   $row->apr;
                                $sub_show[$key]['total2'][4]   +=   $row->may;
                                $sub_show[$key]['total2'][5]   +=   $row->jun;
                                $sub_show[$key]['total2'][6]   +=   $row->jul;
                                $sub_show[$key]['total2'][7]   +=   $row->aug;
                                $sub_show[$key]['total2'][8]   +=   $row->sep;
                                $sub_show[$key]['total2'][9]   +=   $row->oct;
                                $sub_show[$key]['total2'][10]  +=  $row->nov;
                                $sub_show[$key]['total2'][11]  +=  $row->dec;

                            }else{
                                $sub_show[$key]['total']=$row->other4;


                                $sub_show[$key]['total2'][0]   =   $row->jan;
                                $sub_show[$key]['total2'][1]   =   $row->feb;
                                $sub_show[$key]['total2'][2]   =   $row->mar;
                                $sub_show[$key]['total2'][3]   =   $row->apr;
                                $sub_show[$key]['total2'][4]   =   $row->may;
                                $sub_show[$key]['total2'][5]   =   $row->jun;
                                $sub_show[$key]['total2'][6]   =   $row->jul;
                                $sub_show[$key]['total2'][7]   =   $row->aug;
                                $sub_show[$key]['total2'][8]   =   $row->sep;
                                $sub_show[$key]['total2'][9]   =   $row->oct;
                                $sub_show[$key]['total2'][10]  =  $row->nov;
                                $sub_show[$key]['total2'][11]  =  $row->dec;
                            }
                        }
                    }
            }
            if($row->accountType!=$last_type){
                if($last_type_am!="FSADA"){
                    echo "<tr><td><b>Total ".$last_type."</b></td>";

                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[0],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                    echo "<td></td><td></td></tr>";
                    echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";

                    if(strtolower($last_type)=="income"){
                        $incomeTot[0]=$last_type_am_month[0];
                        $incomeTot[1]=$last_type_am_month[1];
                        $incomeTot[2]=$last_type_am_month[2];
                        $incomeTot[3]=$last_type_am_month[3];
                        $incomeTot[4]=$last_type_am_month[4];
                        $incomeTot[5]=$last_type_am_month[5];
                        $incomeTot[6]=$last_type_am_month[6];
                        $incomeTot[7]=$last_type_am_month[7];
                        $incomeTot[8]=$last_type_am_month[8];
                        $incomeTot[9]=$last_type_am_month[9];
                        $incomeTot[10]=$last_type_am_month[10];
                        $incomeTot[11]=$last_type_am_month[11];
                        $incomeTot[12]=$last_type_am;
                    }
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','1','".$incomeTot[0]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','2','".$incomeTot[1]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','3','".$incomeTot[2]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','4','".$incomeTot[3]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','5','".$incomeTot[4]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','6','".$incomeTot[5]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','7','".$incomeTot[6]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','8','".$incomeTot[7]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','9','".$incomeTot[8]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','10','".$incomeTot[9]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','11','".$incomeTot[10]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','12','".$incomeTot[11]."');";
                    $scripts.="set_percentage('". sha1($last_type)."','".$h."','13','".$incomeTot[12]."');";
                    $h=1;
                }
                if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){
                    echo "<tr><td><b>"."Gross Profit</b></td>";

                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[0],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[1],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[2],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[3],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[4],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[5],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[6],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[7],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[8],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[9],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[10],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[11],2)."</b></td>";
                    echo "<td></td>";

                    echo "<td style='text-align: right;'><b>".number_format($gross_profit,2)."</b></td>";
                    echo "<td></td><td></td></tr>";
                    echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                    echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                    $gross_profit2=$gross_profit;


                    $gross_profit2_month[0]   =  $gross_profit_month[0];
                    $gross_profit2_month[1]   =  $gross_profit_month[1];
                    $gross_profit2_month[2]   =  $gross_profit_month[2];
                    $gross_profit2_month[3]   =  $gross_profit_month[3];
                    $gross_profit2_month[4]   =  $gross_profit_month[4];
                    $gross_profit2_month[5]   =  $gross_profit_month[5];
                    $gross_profit2_month[6]   =  $gross_profit_month[6];
                    $gross_profit2_month[7]   =  $gross_profit_month[7];
                    $gross_profit2_month[8]   =  $gross_profit_month[8];
                    $gross_profit2_month[9]   =  $gross_profit_month[9];
                    $gross_profit2_month[10]  =  $gross_profit_month[10];
                    $gross_profit2_month[11]  =  $gross_profit_month[11];

                    $gross_profit_month[0]   =  0;
                    $gross_profit_month[1]   =  0;
                    $gross_profit_month[2]   =  0;
                    $gross_profit_month[3]   =  0;
                    $gross_profit_month[4]   =  0;
                    $gross_profit_month[5]   =  0;
                    $gross_profit_month[6]   =  0;
                    $gross_profit_month[7]   =  0;
                    $gross_profit_month[8]   =  0;
                    $gross_profit_month[9]   =  0;
                    $gross_profit_month[10]  =  0;
                    $gross_profit_month[11]  =  0;
                    $gross_profit="";
                }

                if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND $total_expense!="" ){
                    echo "<tr><td><b>"."Net Ordinary Income</b></td>";

                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[0]-$total_expense_month[0],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[1]-$total_expense_month[1],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[2]-$total_expense_month[2],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[3]-$total_expense_month[3],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[4]-$total_expense_month[4],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[5]-$total_expense_month[5],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[6]-$total_expense_month[6],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[7]-$total_expense_month[7],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[8]-$total_expense_month[8],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[9]-$total_expense_month[9],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[10]-$total_expense_month[10],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[11]-$total_expense_month[11],2)."</b></td>";
                    echo "<td></td>";


                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                    echo "<td></td><td></td></tr>";
                    echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
                    echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";

                    $total_expense2=$total_expense;

                    $total_expense2_month[0]   =  $total_expense_month[0];
                    $total_expense2_month[1]   =  $total_expense_month[1];
                    $total_expense2_month[2]   =  $total_expense_month[2];
                    $total_expense2_month[3]   =  $total_expense_month[3];
                    $total_expense2_month[4]   =  $total_expense_month[4];
                    $total_expense2_month[5]   =  $total_expense_month[5];
                    $total_expense2_month[6]   =  $total_expense_month[6];
                    $total_expense2_month[7]   =  $total_expense_month[7];
                    $total_expense2_month[8]   =  $total_expense_month[8];
                    $total_expense2_month[9]   =  $total_expense_month[9];
                    $total_expense2_month[10]  =  $total_expense_month[10];
                    $total_expense2_month[11]  =  $total_expense_month[11];

                    $total_expense_month[0]   =  0;
                    $total_expense_month[1]   =  0;
                    $total_expense_month[2]   =  0;
                    $total_expense_month[3]   =  0;
                    $total_expense_month[4]   =  0;
                    $total_expense_month[5]   =  0;
                    $total_expense_month[6]   =  0;
                    $total_expense_month[7]   =  0;
                    $total_expense_month[8]   =  0;
                    $total_expense_month[9]   =  0;
                    $total_expense_month[10]  =  0;
                    $total_expense_month[11]  =  0;


                    $total_expense="";
                }
                echo "<tr><td><b>".$row->accountType."</b></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "<td></td>";

                echo "<td></td>";echo "<td></td>";
                echo "<td></td></tr>";
                $last_type      =   $row->accountType;
                $last_type_am   =   0;

                $last_type_am_month[0]   =  0;
                $last_type_am_month[1]   =  0;
                $last_type_am_month[2]   =  0;
                $last_type_am_month[3]   =  0;
                $last_type_am_month[4]   =  0;
                $last_type_am_month[5]   =  0;
                $last_type_am_month[6]   =  0;
                $last_type_am_month[7]   =  0;
                $last_type_am_month[8]   =  0;
                $last_type_am_month[9]   =  0;
                $last_type_am_month[10]  =  0;
                $last_type_am_month[11]  =  0;
            }

            foreach ($numofsub as $subs){
                if($subs!=$row->accountName){
                    $last_space.=$space;
                    if(!showdSub($subs,$sub_show)){
                        echo "<tr><td><b>".$last_space.$subs."</b></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td></td>";

                        echo "<td></td>";echo "<td></td>";
                        echo "<td></td></tr>";
                        $id_array = $k;
                        $k++;
                        $sub_show[$id_array]['name']=$subs;
                        $sub_show[$id_array]['showd']=0;
                        $sub_show[$id_array]['space']=$last_space;
                        $sub_show[$id_array]['total']=$row->other4;

                        $sub_show[$id_array]['total2']  =   array();

                        $sub_show[$id_array]['total2'][0]   =   $row->jan;
                        $sub_show[$id_array]['total2'][1]   =   $row->feb;
                        $sub_show[$id_array]['total2'][2]   =   $row->mar;
                        $sub_show[$id_array]['total2'][3]   =   $row->apr;
                        $sub_show[$id_array]['total2'][4]   =   $row->may;
                        $sub_show[$id_array]['total2'][5]   =   $row->jun;
                        $sub_show[$id_array]['total2'][6]   =   $row->jul;
                        $sub_show[$id_array]['total2'][7]   =   $row->aug;
                        $sub_show[$id_array]['total2'][8]   =   $row->sep;
                        $sub_show[$id_array]['total2'][9]   =   $row->oct;
                        $sub_show[$id_array]['total2'][10]  =  $row->nov;
                        $sub_show[$id_array]['total2'][11]  =  $row->dec;
                    }
                }
            }
            ?>

            <?php
            if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                if($row->accountType=="Income"){

                    $gross_profit+= $row->other4;

                    $gross_profit_month[0]   +=   $row->jan;
                    $gross_profit_month[1]   +=   $row->feb;
                    $gross_profit_month[2]   +=   $row->mar;
                    $gross_profit_month[3]   +=   $row->apr;
                    $gross_profit_month[4]   +=   $row->may;
                    $gross_profit_month[5]   +=   $row->jun;
                    $gross_profit_month[6]   +=   $row->jul;
                    $gross_profit_month[7]   +=   $row->aug;
                    $gross_profit_month[8]   +=   $row->sep;
                    $gross_profit_month[9]   +=   $row->oct;
                    $gross_profit_month[10]  +=  $row->nov;
                    $gross_profit_month[11]  +=  $row->dec;

                    $net_income+= $row->other4;

                    $net_income_month[0]   +=   $row->jan;
                    $net_income_month[1]   +=   $row->feb;
                    $net_income_month[2]   +=   $row->mar;
                    $net_income_month[3]   +=   $row->apr;
                    $net_income_month[4]   +=   $row->may;
                    $net_income_month[5]   +=   $row->jun;
                    $net_income_month[6]   +=   $row->jul;
                    $net_income_month[7]   +=   $row->aug;
                    $net_income_month[8]   +=   $row->sep;
                    $net_income_month[9]   +=   $row->oct;
                    $net_income_month[10]  +=  $row->nov;
                    $net_income_month[11]  +=  $row->dec;

                }
                if($row->accountType=="Cost of Goods Sold"){

                    $gross_profit-= $row->other4;

                    $gross_profit_month[0]   -=   $row->jan;
                    $gross_profit_month[1]   -=   $row->feb;
                    $gross_profit_month[2]   -=   $row->mar;
                    $gross_profit_month[3]   -=   $row->apr;
                    $gross_profit_month[4]   -=   $row->may;
                    $gross_profit_month[5]   -=   $row->jun;
                    $gross_profit_month[6]   -=   $row->jul;
                    $gross_profit_month[7]   -=   $row->aug;
                    $gross_profit_month[8]   -=   $row->sep;
                    $gross_profit_month[9]   -=   $row->oct;
                    $gross_profit_month[10]  -=  $row->nov;
                    $gross_profit_month[11]  -=  $row->dec;


                    $net_income-= $row->other4;

                    $net_income_month[0]   -=   $row->jan;
                    $net_income_month[1]   -=   $row->feb;
                    $net_income_month[2]   -=   $row->mar;
                    $net_income_month[3]   -=   $row->apr;
                    $net_income_month[4]   -=   $row->may;
                    $net_income_month[5]   -=   $row->jun;
                    $net_income_month[6]   -=   $row->jul;
                    $net_income_month[7]   -=   $row->aug;
                    $net_income_month[8]   -=   $row->sep;
                    $net_income_month[9]   -=   $row->oct;
                    $net_income_month[10]  -=  $row->nov;
                    $net_income_month[11]  -=  $row->dec;


                }

            }
            if($row->accountType=="Expense"){
                $total_expense_month[0]   +=   $row->jan;
                $total_expense_month[1]   +=   $row->feb;
                $total_expense_month[2]   +=   $row->mar;
                $total_expense_month[3]   +=   $row->apr;
                $total_expense_month[4]   +=   $row->may;
                $total_expense_month[5]   +=   $row->jun;
                $total_expense_month[6]   +=   $row->jul;
                $total_expense_month[7]   +=   $row->aug;
                $total_expense_month[8]   +=   $row->sep;
                $total_expense_month[9]   +=   $row->oct;
                $total_expense_month[10]  +=  $row->nov;
                $total_expense_month[11]  +=  $row->dec;

                $total_expense+= $row->other4;

                $net_income-= $row->other4;

                $net_income_month[0]   -=   $row->jan;
                $net_income_month[1]   -=   $row->feb;
                $net_income_month[2]   -=   $row->mar;
                $net_income_month[3]   -=   $row->apr;
                $net_income_month[4]   -=   $row->may;
                $net_income_month[5]   -=   $row->jun;
                $net_income_month[6]   -=   $row->jul;
                $net_income_month[7]   -=   $row->aug;
                $net_income_month[8]   -=   $row->sep;
                $net_income_month[9]   -=   $row->oct;
                $net_income_month[10]  -=  $row->nov;
                $net_income_month[11]  -=  $row->dec;

            }
            if($row->accountType=="Other Income"){
                $net_income_month[0]   +=   $row->jan;
                $net_income_month[1]   +=   $row->feb;
                $net_income_month[2]   +=   $row->mar;
                $net_income_month[3]   +=   $row->apr;
                $net_income_month[4]   +=   $row->may;
                $net_income_month[5]   +=   $row->jun;
                $net_income_month[6]   +=   $row->jul;
                $net_income_month[7]   +=   $row->aug;
                $net_income_month[8]   +=   $row->sep;
                $net_income_month[9]   +=   $row->oct;
                $net_income_month[10]  +=  $row->nov;
                $net_income_month[11]  +=  $row->dec;
                $net_income+= $row->other4;
            }
            if($row->accountType=="Other Expense"){

                $net_income_month[0]   -=   $row->jan;
                $net_income_month[1]   -=   $row->feb;
                $net_income_month[2]   -=   $row->mar;
                $net_income_month[3]   -=   $row->apr;
                $net_income_month[4]   -=   $row->may;
                $net_income_month[5]   -=   $row->jun;
                $net_income_month[6]   -=   $row->jul;
                $net_income_month[7]   -=   $row->aug;
                $net_income_month[8]   -=   $row->sep;
                $net_income_month[9]   -=   $row->oct;
                $net_income_month[10]  -=  $row->nov;
                $net_income_month[11]  -=  $row->dec;

                $net_income-= $row->other4;
            }
            $last_type_am+=$row->other4;


            $last_type_am_month[0]   +=   $row->jan;
            $last_type_am_month[1]   +=   $row->feb;
            $last_type_am_month[2]   +=   $row->mar;
            $last_type_am_month[3]   +=   $row->apr;
            $last_type_am_month[4]   +=   $row->may;
            $last_type_am_month[5]   +=   $row->jun;
            $last_type_am_month[6]   +=   $row->jul;
            $last_type_am_month[7]   +=   $row->aug;
            $last_type_am_month[8]   +=   $row->sep;
            $last_type_am_month[9]   +=   $row->oct;
            $last_type_am_month[10]  +=  $row->nov;
            $last_type_am_month[11]  +=  $row->dec;


            if($row->subof!=null AND $row->subof!=""){
                ?>
                <tr>
                    <td><b><?php echo $spaces.$row->accountName;?></b></td>

                    <td style='text-align: right;'><?php echo number_format($row->jan,2);?> <input type="hidden" name="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jan);?>"/>  </td>
                    <td style='text-align: right;' id="per_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->feb,2);?> <input type="hidden" name="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->feb);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->mar,2);?> <input type="hidden" name="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->mar);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->apr,2);?> <input type="hidden" name="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->apr);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->may,2);?> <input type="hidden" name="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->may);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->jun,2);?> <input type="hidden" name="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jun);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->jul,2);?> <input type="hidden" name="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jul);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->aug,2);?> <input type="hidden" name="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->aug);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->sep,2);?> <input type="hidden" name="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->sep);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->oct,2);?> <input type="hidden" name="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->oct);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->nov,2);?> <input type="hidden" name="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->nov);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td style='text-align: right;'><?php echo number_format($row->dec,2);?> <input type="hidden" name="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->dec);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>"></td>


                    <td style='text-align: right;'><?php echo number_format($row->other4,2);?> <input type="hidden" name="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->other4);?>"/></td>
                    <td style='text-align: right;' id="per_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>"></td>

                    <td><form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                            <input name="view_report" value="view_report" type="hidden">
                            <input name="dates" value="All" type="hidden">
                            <input name="from" value="<?php echo $from;?>" type="hidden">
                            <input name="to" value="<?php echo $to;?>" type="hidden">
                            <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                        </form></td>
                </tr>
                <?php
                $h++;
            }else{
        ?>
            <tr>
                <td><?php echo $spaces.$row->accountName;?></td>

                <td style='text-align: right;'><?php echo number_format($row->jan,2);?> <input type="hidden" name="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jan);?>"/>  </td>
                <td style='text-align: right;' id="per_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->feb,2);?> <input type="hidden" name="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->feb);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->mar,2);?> <input type="hidden" name="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->mar);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->apr,2);?> <input type="hidden" name="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->apr);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->may,2);?> <input type="hidden" name="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->may);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->jun,2);?> <input type="hidden" name="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jun);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->jul,2);?> <input type="hidden" name="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jul);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->aug,2);?> <input type="hidden" name="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->aug);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->sep,2);?> <input type="hidden" name="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->sep);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->oct,2);?> <input type="hidden" name="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->oct);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->nov,2);?> <input type="hidden" name="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->nov);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->dec,2);?> <input type="hidden" name="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->dec);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>"></td>

                <td style='text-align: right;'><?php echo number_format($row->other4,2);?> <input type="hidden" name="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->other4);?>"/></td>
                <td style='text-align: right;' id="per_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>"></td>

                <td><form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                        <input name="view_report" value="view_report" type="hidden">
                        <input name="dates" value="All" type="hidden">
                        <input name="from" value="<?php echo $from;?>" type="hidden">
                        <input name="to" value="<?php echo $to;?>" type="hidden">
                        <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                        <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                    </form>
                </td>
            </tr>
    <?php
                $h++;
        }
            $i++;
            $next_val   =   $report[$i]->subName2;
            $numofsub   =   explode(":",$next_val);
            $spaces     =   "";
            $spaces2     =   "";
            $last_space2="";
            $pp=0;

            for($s=(count($sub_show)-1);$s>-1;$s--){
                $zz=false;
                $last_space2.=$space;
                foreach ($numofsub as $subs){
                    if($sub_show[$s]['name']==$subs){
                        $zz=true;
                    }
                }
                if($zz==false AND $sub_show[$s]['showd']!=1){
                    echo "<tr><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."s</b></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][0],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][1],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][2],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][3],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][4],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][5],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][6],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][7],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][8],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][9],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][10],2)."</b></td>";
                    echo "<td></td>";
                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][11],2)."</b></td>";
                    echo "<td></td>";

                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total'],2)."</b></td>";
                    echo "<td></td><td></td></tr>";
                    $sub_show[$s]['showd'] = 1;

                }
                $pp++;
            }
        }
    ?>
    <?php
    if($last_type_am!="FSADA"){
        echo "<tr><td><b>Total ".$last_type."</b></td>";


        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[0],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10],2)."</b></td>";
        echo "<td></td>";
        echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11],2)."</b></td>";
        echo "<td></td>";


        if(strtolower($last_type)=="income"){
            $incomeTot[0]=$last_type_am_month[0];
            $incomeTot[1]=$last_type_am_month[1];
            $incomeTot[2]=$last_type_am_month[2];
            $incomeTot[3]=$last_type_am_month[3];
            $incomeTot[4]=$last_type_am_month[4];
            $incomeTot[5]=$last_type_am_month[5];
            $incomeTot[6]=$last_type_am_month[6];
            $incomeTot[7]=$last_type_am_month[7];
            $incomeTot[8]=$last_type_am_month[8];
            $incomeTot[9]=$last_type_am_month[9];
            $incomeTot[10]=$last_type_am_month[10];
            $incomeTot[11]=$last_type_am_month[11];
            $incomeTot[12]=$last_type_am;
        }
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','1','".$incomeTot[0]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','2','".$incomeTot[1]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','3','".$incomeTot[2]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','4','".$incomeTot[3]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','5','".$incomeTot[4]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','6','".$incomeTot[5]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','7','".$incomeTot[6]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','8','".$incomeTot[7]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','9','".$incomeTot[8]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','10','".$incomeTot[9]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','11','".$incomeTot[10]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','12','".$incomeTot[11]."');";
        $scripts.="set_percentage('". sha1($last_type)."','".$h."','13','".$incomeTot[12]."');";
        $h=1;

        echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
        echo "<td></td><td></td></tr>";
        echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
    }
    ?>
    <?php
        echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
        echo "<tr><td><b>Total Profit / Loss</b></td>";

    echo "<td style='text-align: right;'><b>".number_format($net_income_month[0],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[1],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[2],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[3],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[4],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[5],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[6],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[7],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[8],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[9],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[10],2)."</b></td>";
    echo "<td></td>";
    echo "<td style='text-align: right;'><b>".number_format($net_income_month[11],2)."</b></td>";
    echo "<td></td>";


    echo "<td style='text-align: right;'><b>".number_format($net_income,2)."</b></td>";
    echo "<td></td>";
        echo "<td></td></tr>";
        echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
    ?>
    </tbody>
</table>
                            </div>
                        </div>
                    </div>
                    <?php ?>
                </div><!-- /.box -->
                <!-- /.box -->

                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
    $(document).ready(function() {
        <?php echo $scripts;?>
    $('#example1').DataTable( {
           ordering: false,

        scrollCollapse: true,
         paging: false,
        dom: 'Bfrtip',
        buttons: [
               {
                extend: 'excelHtml5',
                title: 'QB Lanka (Pvt) Ltd- Profit and Loss Report'
            }
//            'print'

        ]
    } );
} );

    function set_percentage(vall,h,zz,am) {
        for(var i = 1;i<=h;i++){

            var old_am  =   $("#grid_"+i+"_"+zz+"_"+vall).val();

            old_am      =   parseFloat(old_am);

            if(isNaN(old_am)){old_am=0;}

            var new_am  =   parseFloat(am);
            if(isNaN(old_am)){old_am=0;}
            if(new_am==0){new_am=0;}

            var perc    =   accounting.formatNumber((old_am/new_am)*100,2,"");
            if(isNaN(perc)){perc='0.00';}
            $("#per_"+i+"_"+zz+"_"+vall).html(perc+"%");
        }
    }
</script>
<?php



function showdSub($name,$arr){
    foreach($arr as $p){
        if($p['name']==$name){
            return true;
        }
    }
    return false;
}

function updateSub($name,$arr,$cost){
    foreach($arr as $p){
        if($p['name']==$name){
            if(isset($p['total'])){
                $p['total']+=(float)str_replace(",","",$cost);
                $p['showd'] = 0;
            }else{
                $p['total'] = (float)str_replace(",","",$cost);
                $p['showd'] = 0;
            }
        }
    }
    return false;
}

function updateSub2($name,$arr){
    foreach($arr as $p){
        if($p['name']==$name){
            if(isset($p['total'])){

                $p['showd'] = 1;
            }else{

                $p['showd'] = 1;
            }
        }
    }
    return false;
}


function subShowd($name,$arr){

    foreach($arr as $p){
        if(isset($p['total'])){
            if($p['name']==$name AND $p['showd']==0  ){
                return $p['total'];
            }}
    }
    return "";
}

 function set_array($array,$value){

    $array[0]   +=   $value->jan;
    $array[1]   +=   $value->feb;
    $array[2]   +=   $value->mar;
    $array[3]   +=   $value->apr;
    $array[4]   +=   $value->may;
    $array[5]   +=   $value->jun;
    $array[6]   +=   $value->jul;
    $array[7]   +=   $value->aug;
    $array[8]   +=   $value->sep;
    $array[9]   +=   $value->oct;
    $array[10]  +=  $value->nov;
    $array[11]  +=  $value->dec;

}

function set_array3($array,$value){
    $array[0]   =   $value[0];
    $array[1]   =   $value[1];
    $array[2]   =   $value[2];
    $array[3]   =   $value[3];
    $array[4]   =   $value[4];
    $array[5]   =   $value[5];
    $array[6]   =   $value[6];
    $array[7]   =   $value[7];
    $array[8]   =   $value[8];
    $array[9]   =   $value[9];
    $array[10]   =  $value[10];
    $array[11]   =  $value[11];
}
function set_array4($array,$value){
    $array[0]   =   $value[0];
    $array[1]   =   $value[1];
    $array[2]   =   $value[2];
    $array[3]   =   $value[3];
    $array[4]   =   $value[4];
    $array[5]   =   $value[5];
    $array[6]   =   $value[6];
    $array[7]   =   $value[7];
    $array[8]   =   $value[8];
    $array[9]   =   $value[9];
    $array[10]   =  $value[10];
    $array[11]   =  $value[11];
}

function set_array2($array,$value){
    $array[0]   =   $value;
    $array[1]   =   $value;
    $array[2]   =   $value;
    $array[3]   =   $value;
    $array[4]   =   $value;
    $array[5]   =   $value;
    $array[6]   =   $value;
    $array[7]   =   $value;
    $array[8]   =   $value;
    $array[9]   =   $value;
    $array[10]   =  $value;
    $array[11]   =  $value;
}

?>