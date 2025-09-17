<?php
/* ***********************************
*
* DEVELOPED BY  :   MHP (2022/02/08)
*
*********************************** */
?>

<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow b{
        margin-top: 4px;
    }
    .select2-container--default .select2-selection--single{
        border: 1px solid rgba(0,0,0,0.2);
        height: 34px;
        border-radius : 4px;
        padding-top: 6px;
        padding-left: 1px;

    }
    span.select2.select2-container.select2-container--default {
        width: 100% !important;
    }

        .select2-container--default .select2-selection--single .select2-selection__arrow
    {
        top: -2px;
    }
    .form-group-sm .form-control, .form-group .form-control, .form-control {
        padding: 6px !important;
        border-radius: 4px !important;
        height: 34px;
    }
    @media (min-width: 992px) {
        .col-sm-2{
            width: 14.28571428571429%;
            padding: 0px 3px 0px 0px;
            *width: 14.28571428571429%;
        } 
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Content Header (Page header) MG -->
    <section class="content-header" style="padding-top:10px;">
        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Previous Year Comparison Report  <?php
                $siteorclass = $this->input->post("filter");
                if ($siteorclass == "Site") {echo "By Site";}if ($siteorclass == "Class") {echo "By Class";}
                ?>
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-6 pull-right no-padding" style="text-align: right">
            <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
            <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="3" data-table-export-name="Profit and Loss Report" data-table-export-heading="Profit and Loss Report || From - <?php echo $from; ?> To -  <?php echo $to ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
            <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="3" data-table-export-name="Profit and Loss Report" data-table-export-heading="Profit and Loss Report || From - <?php echo $from; ?> To -  <?php echo $to ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>
    </section>

    <section class="content-header hide">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Previous Year Comparison Report
            <?php
                $siteorclass = $this->input->post("filter");
                if ($siteorclass == "Site") {
                    echo "By Site";
                }
                if ($siteorclass == "Class") {
                    echo "By Class";
                }
            ?>
        </h1>
    </section>

    <div class="clearfix"></div>

    <!-- Main content -->
    <section class="content" style="padding-top:10px;">

        <div class="sys-notifications">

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

        </div>

        <!-- Default box -->
        <div class="panel panel-primary">

            <div class="">

                <!--***********************Start creating your amazing application!**********************-->
                <div class="">

                    <!-- form start -->
                    <div class="">
                        <div class="">
                            <form class="form-horizontal" action="<?php echo base_url('Previous_year_comparison_report'); ?>" method="post">
                                <div class="panel-body" style="padding:10px 15px 0 15px;">
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-12 ">Dates</label>
                                            <div class="col-sm-12">
                                                <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                                                <?php foreach ($this->date_range_types as $value): ?>
                                                    <option value="<?php echo $value ?>" <?php  $dates = empty($dates)? 'Today': $dates;  echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                                                <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-12"> From</label>
                                            <div class="col-sm-12">
                                                <div class="input-group">
                                                    <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                                    <!-- <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div> -->
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12"> To</label>
                                            <div class="col-sm-12">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                                    <!-- <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div> -->
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-3">
                                        <div class="">
                                        <div class="col-sm-12 no-padding">
                                            <div class=" input-group">
                                            <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                                            <div class="input-group-addon">
                                                <i class="fa fa-search"></i>
                                            </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div> -->
                                    <!-- Search bar -->
                                    <div class="col-sm-2 pull-right">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12"> Search</label>
                                            <div class="col-sm-12">
                                                <!-- <div class="input-group"> -->
                                                <input type="text"  data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                                                <!-- <div class="input-group-addon">
                                                    <i class="fa fa-search"></i>
                                                </div> -->
                                                <!-- </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-body hide">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12"> filter: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
                                                <select name="filter"  id="filter" class="form-control required" onchange="loadSite_class()" >
                                                <option value="Select"<?php
                                                if ($fillter_item == 'Select') {
                                                    echo 'selected';
                                                }
                                                ?>>--Select--</option>
                                                <option value="Site"<?php
                                                if ($fillter_item == 'Site') {
                                                    echo 'selected';
                                                }
                                                ?>>Site</option>
                                                <option value="Class"<?php
                                                if ($fillter_item == 'Class') {
                                                    echo 'selected';
                                                }
                                                ?>>Class</option>

                                                </select>
                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $(document).ready(function () {
                                            //                                            loadSite_class();
                                        });
                                        function loadSite_class() {
                                            var classSite = document.getElementById("filter").value;
                                            if (classSite != 'Select') {
                                            $.ajax({
                                                url: "<?php echo base_url("Report/loadSite_class"); ?>",
                                                type: 'POST',
                                                data: {
                                                "classSite": classSite,
                                                },
                                                success: function (data) {
                                                var json_value = JSON.parse(data);
                                                var str = "<option value=''>Select</option>";
                                                for (var i = 0; i < json_value.length; i++) {
                                                    str += "<option value='" + json_value[i].name + "'>" + json_value[i].name + "</option> ";
                                                }
                                                document.getElementById('site_class').innerHTML = str;
                                                }
                                            });
                                            }

                                        }

                                    </script>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-3 control-label"> Site/Class:&nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
                                                <select name="site_class"  id="site_class" class="form-control required" onchange=" " >
                                                    <option value="">Select</option>
                                                    <?php
                                                    foreach ($site_class_list as $list) {
                                                        ?>
                                                        <option  value="<?php echo $list->name; ?>"<?php
                                                        if ($selectedSite_class == $list->name) {
                                                        echo 'selected';
                                                        }
                                                        ?>><?php echo $list->name; ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                    <!--                                                    <option value="All">All</option>
                                                    <option value="Unclassified">Unclassified</option>
                                                    -->
                                                </select>
                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- /.box-body -->

                                <div class="box-footer hide">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" formtarget="_blank" name="submit" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit"  value="create_print" name="submit" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                                        <button type="submit" id="view_report" value="view_report" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->

                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                
                    <div class="clearfix"></div>

                <!-- <div class="panel-body well"> -->
                <div class="box-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
                    <div class="">
                        
                        <table id="table_report" style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered">
                            
                            <thead>
                                <tr>
                                    <th class="text-center" style="width:10%"><b>Account Code</b></th> 
                                    <th class="text-center" style="width:30%"><b>Account</b></th>
                                    <th class="text-center" style="width:20%"><b>Amount ( <?php echo $from.' - '.$to;?> )</b></th>
                                    <th class="text-center" style="width:20%"><b>Amount ( <?php echo $from_2.' - '.$to_2;?> )</b></th>
                                    <th class="text-center" style="width:20%"><b>Difference</b></th>
                                    <th class="text-blue text-center remove hidden" style="width:3%;"><b><i class="fa fa-hand-o-up "></i></b></th>
                                </tr>
                            </thead>
                            
                            <!-- FYI BACKUP (CURRENT YEAR DETAILS) -->
                            <tbody hidden>

                                <?php

                                    $space          =   "&nbsp;";
                                    $space2          =   "&nbsp;&nbsp;&nbsp;";
                                    $last_space          =   "";
                                    $gross_profit   =   0;
                                    $gross_profit2   =   0;
                                    $total_expense   =   0;
                                    $total_expense2   =   0;
                                    $last_type      =   "";
                                    $last_type_am   =   "FSADA";

                                    $net_income     =   0;

                                    $sub_show       =   array();
                                    $i              =   0;

                                    $k              =   0;

                                    foreach ($report as $row){
                                        $numofsub   =   explode(":",$row->subName2);
                                        $spaces     =   "";
                                        $spaces2     =   "";
                                        $last_space="";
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
                                                    }else{
                                                        $sub_show[$key]['total']=$row->other4;
                                                    }
                                                }
                                            }
                                        }
                                        if($row->accountType!=$last_type){
                                            if($last_type_am!="FSADA"){
                                                echo "<tr style='background-color:red;'><td></td><td><b>Total ".$last_type."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                            }
                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){
                                                echo "<tr style='background-color:yellow;'><td></td><td style='text-decoration:unset;'><b>"."Gross Profit</b></td>";
                                                echo "<td style='text-align: right; text-decoration:unset;'><b>".number_format($gross_profit,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                $gross_profit2=$gross_profit;
                                                $gross_profit="";
                                            }

                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND $total_expense!="" ){
                                                echo "<tr style='background-color:blue;'><td></td><td><b>"."Net Ordinary Income</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td></td></tr> ";

                                                $total_expense2=$total_expense;
                                                $total_expense="";
                                            }
                                            echo "<tr style='background-color:purple;'><td></td><td><b>".$row->accountType."</b></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td></td></tr>";
                                            $last_type      =   $row->accountType;
                                            $last_type_am   =   0;
                                        }

                                        foreach ($numofsub as $subs){
                                            if($subs!=$row->accountName){
                                                $last_space.=$space;
                                                if(!showdSub($subs,$sub_show)){
                                                    echo "<tr style='background-color:green;'><td></td><td><b>".$last_space.$subs."</b></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td></tr>";
                                                    $id_array = $k;
                                                    $k++;
                                                    $sub_show[$id_array]['name']=$subs;
                                                    $sub_show[$id_array]['showd']=0;
                                                    $sub_show[$id_array]['space']=$last_space;
                                                    $sub_show[$id_array]['total']=$row->other4;
                                                }
                                            }
                                        }
                                ?>

                                <?php
                                        if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                            if($row->accountType=="Income"){$gross_profit+= $row->other4;$net_income+= $row->other4;}
                                            if($row->accountType=="Cost of Goods Sold"){$gross_profit-= $row->other4;$net_income-= $row->other4;}
                                        }
                                        if($row->accountType=="Expense"){
                                            $total_expense+= $row->other4;
                                            $net_income-= $row->other4;
                                        }
                                        if($row->accountType=="Other Income"){
                                            $net_income+= $row->other4;
                                        }
                                        if($row->accountType=="Other Expense"){
                                            $net_income-= $row->other4;
                                        }
                                        $last_type_am+=$row->other4;
                                        if($row->subof!=null AND $row->subof!=""){
                                ?>

                                    <tr style='background-color:orange;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><b><?php echo $spaces.$row->accountName;?></b></td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td class="text-center">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                        }else{
                                ?>
                                    <tr style='background-color:gray;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><?php echo $spaces.$row->accountName;?></td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td class="text-center">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                                echo "<tr style='background-color:crimson;'><td></td><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total'],2)."</b></td>";
                                                echo "<td></td><td></td><td></td></tr>";
                                                $sub_show[$s]['showd'] = 1;

                                            }
                                            $pp++;
                                        }
                                    }
                                ?>
                                <?php
                                    if($last_type_am!="FSADA"){
                                        echo "<tr style='background-color:brown;'><td></td><td><b>Total ".$last_type."</b></td>";
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td></tr>";
                                        echo "<tr><td></td><td></td><td></td></tr> ";
                                    }
                                ?>
                                <?php
                                    echo "<tr style='background-color:black;'><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                    echo "<tr><td style='text-decoration:inherit;'><b>Total Profit / Loss</b></td>";
                                    echo "<td></td><td style='text-align: right; text-decoration:inherit;'><b>".number_format($net_income,2)."</b></td>";
                                    echo "<td></td>";
                                    echo "<td></td>";
                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                ?>
                            </tbody>
                            
                            <!-- FYI CURRENT YEAR DETAILS -->
                            <tbody hidden>

                                <?php

                                    $space          =   "&nbsp;";
                                    $space2          =   "&nbsp;&nbsp;&nbsp;";
                                    $last_space          =   "";
                                    $gross_profit   =   0;
                                    $gross_profit2   =   0;
                                    $total_expense   =   0;
                                    $total_expense2   =   0;
                                    $last_type      =   "";
                                    $last_type_am   =   "FSADA";

                                    $net_income     =   0;

                                    $sub_show       =   array();
                                    $i              =   0;

                                    $k              =   0;

                                    foreach ($report as $row){
                                        $numofsub   =   explode(":",$row->subName2);
                                        $spaces     =   "";
                                        $spaces2     =   "";
                                        $last_space="";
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
                                                    }else{
                                                        $sub_show[$key]['total']=$row->other4;
                                                    }
                                                }
                                            }
                                        }
                                        if($row->accountType!=$last_type){
                                            if($last_type_am!="FSADA"){
                                                echo "<tr style='background-color:red;'><td></td><td><b>Total ".$last_type."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                            }
                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){
                                                echo "<tr style='background-color:yellow;'><td></td><td style='text-decoration:unset;'><b>"."Gross Profit</b></td>";
                                                echo "<td style='text-align: right; text-decoration:unset;'><b>".number_format($gross_profit,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                $gross_profit2=$gross_profit;
                                                $gross_profit="";
                                            }

                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND $total_expense!="" ){
                                                echo "<tr style='background-color:blue;'><td></td><td><b>"."Net Ordinary Income</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td></td></tr> ";

                                                $total_expense2=$total_expense;
                                                $total_expense="";
                                            }
                                            echo "<tr style='background-color:purple;'><td></td><td><b>".$row->accountType."</b></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td></td></tr>";
                                            $last_type      =   $row->accountType;
                                            $last_type_am   =   0;
                                        }

                                        foreach ($numofsub as $subs){
                                            if($subs!=$row->accountName){
                                                $last_space.=$space;
                                                if(!showdSub($subs,$sub_show)){
                                                    echo "<tr style='background-color:green;'><td></td><td><b>".$last_space.$subs."</b></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td></tr>";
                                                    $id_array = $k;
                                                    $k++;
                                                    $sub_show[$id_array]['name']=$subs;
                                                    $sub_show[$id_array]['showd']=0;
                                                    $sub_show[$id_array]['space']=$last_space;
                                                    $sub_show[$id_array]['total']=$row->other4;
                                                }
                                            }
                                        }
                                ?>

                                <?php
                                        if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                            if($row->accountType=="Income"){$gross_profit+= $row->other4;$net_income+= $row->other4;}
                                            if($row->accountType=="Cost of Goods Sold"){$gross_profit-= $row->other4;$net_income-= $row->other4;}
                                        }
                                        if($row->accountType=="Expense"){
                                            $total_expense+= $row->other4;
                                            $net_income-= $row->other4;
                                        }
                                        if($row->accountType=="Other Income"){
                                            $net_income+= $row->other4;
                                        }
                                        if($row->accountType=="Other Expense"){
                                            $net_income-= $row->other4;
                                        }
                                        $last_type_am+=$row->other4;
                                        if($row->subof!=null AND $row->subof!=""){
                                ?>

                                    <tr style='background-color:orange;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><b><?php echo $spaces.$row->accountName;?></b></td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td class="text-center">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                        }else{
                                ?>
                                    <tr style='background-color:gray;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><?php echo $spaces.$row->accountName;?></td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td class="text-center">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                                echo "<tr style='background-color:crimson;'><td></td><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total'],2)."</b></td>";
                                                echo "<td></td><td></td><td></td></tr>";
                                                $sub_show[$s]['showd'] = 1;

                                            }
                                            $pp++;
                                        }
                                    }
                                ?>
                                <?php
                                    if($last_type_am!="FSADA"){
                                        echo "<tr style='background-color:brown;'><td></td><td><b>Total ".$last_type."</b></td>";
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td></tr>";
                                        echo "<tr><td></td><td></td><td></td></tr> ";
                                    }
                                ?>
                                <?php
                                    echo "<tr style='background-color:black;'><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                    echo "<tr><td style='text-decoration:inherit;'><b>Total Profit / Loss</b></td>";
                                    echo "<td></td><td style='text-align: right; text-decoration:inherit;'><b>".number_format($net_income,2)."</b></td>";
                                    echo "<td></td>";
                                    echo "<td></td>";
                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                ?>
                            </tbody>

                            <!-- FYI LAST YEAR DETAILS -->        
                            <tbody hidden>

                                <?php

                                    $space          =   "&nbsp;";
                                    $space2          =   "&nbsp;&nbsp;&nbsp;";
                                    $last_space          =   "";
                                    $gross_profit   =   0;
                                    $gross_profit2   =   0;
                                    $total_expense   =   0;
                                    $total_expense2   =   0;
                                    $last_type      =   "";
                                    $last_type_am   =   "FSADA";

                                    $net_income     =   0;

                                    $sub_show       =   array();
                                    $i              =   0;

                                    $k              =   0;

                                    foreach ($report2 as $row){

                                        $numofsub   =   explode(":",$row->subName2);
                                        $spaces     =   "";
                                        $spaces2     =   "";
                                        $last_space="";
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
                                                    }else{
                                                        $sub_show[$key]['total']=$row->other4;
                                                    }
                                                }
                                            }
                                        }
                                        if($row->accountType!=$last_type){
                                            if($last_type_am!="FSADA"){
                                                echo "<tr style='background-color:red;'><td></td><td><b>Total ".$last_type."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                            }
                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){
                                                echo "<tr style='background-color:yellow;'><td></td><td style='text-decoration:unset;'><b>"."Gross Profit</b></td>";
                                                echo "<td style='text-align: right; text-decoration:unset;'><b>".number_format($gross_profit,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                $gross_profit2=$gross_profit;
                                                $gross_profit="";
                                            }

                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND $total_expense!="" ){
                                                echo "<tr style='background-color:blue;'><td></td><td><b>"."Net Ordinary Income</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "<td></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td></td></tr> ";

                                                $total_expense2=$total_expense;
                                                $total_expense="";
                                            }
                                            echo "<tr style='background-color:purple;'><td></td><td><b>".$row->accountType."</b></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td></td></tr>";
                                            $last_type      =   $row->accountType;
                                            $last_type_am   =   0;
                                        }

                                        foreach ($numofsub as $subs){
                                            if($subs!=$row->accountName){
                                                $last_space.=$space;
                                                if(!showdSub($subs,$sub_show)){
                                                    echo "<tr style='background-color:green;'><td></td><td><b>".$last_space.$subs."</b></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td></tr>";
                                                    $id_array = $k;
                                                    $k++;
                                                    $sub_show[$id_array]['name']=$subs;
                                                    $sub_show[$id_array]['showd']=0;
                                                    $sub_show[$id_array]['space']=$last_space;
                                                    $sub_show[$id_array]['total']=$row->other4;
                                                }
                                            }
                                        }
                                ?>

                                <?php
                                        if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                            if($row->accountType=="Income"){$gross_profit+= $row->other4;$net_income+= $row->other4;}
                                            if($row->accountType=="Cost of Goods Sold"){$gross_profit-= $row->other4;$net_income-= $row->other4;}
                                        }
                                        if($row->accountType=="Expense"){
                                            $total_expense+= $row->other4;
                                            $net_income-= $row->other4;
                                        }
                                        if($row->accountType=="Other Income"){
                                            $net_income+= $row->other4;
                                        }
                                        if($row->accountType=="Other Expense"){
                                            $net_income-= $row->other4;
                                        }
                                        $last_type_am+=$row->other4;
                                        if($row->subof!=null AND $row->subof!=""){
                                ?>

                                    <tr style='background-color:orange;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><b><?php echo $spaces.$row->accountName;?></b></td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td class="text-center">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                        }else{
                                ?>
                                    <tr style='background-color:gray;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><?php echo $spaces.$row->accountName;?></td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td style='text-align: right;'><?php echo number_format(0,2);?></td>
                                        <td class="text-center">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                                echo "<tr style='background-color:crimson;'><td></td><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total'],2)."</b></td>";
                                                echo "<td></td><td></td><td></td></tr>";
                                                $sub_show[$s]['showd'] = 1;

                                            }
                                            $pp++;
                                        }
                                    }
                                ?>
                                <?php
                                    if($last_type_am!="FSADA"){
                                        echo "<tr style='background-color:brown;'><td></td><td><b>Total ".$last_type."</b></td>";
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td></tr>";
                                        echo "<tr><td></td><td></td><td></td></tr> ";
                                    }
                                ?>
                                <?php
                                    echo "<tr style='background-color:black;'><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                    echo "<tr><td style='text-decoration:inherit;'><b>Total Profit / Loss</b></td>";
                                    echo "<td></td><td style='text-align: right; text-decoration:inherit;'><b>".number_format($net_income,2)."</b></td>";
                                    echo "<td></td>";
                                    echo "<td></td>";
                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                ?>
                            </tbody>

                            <!-- CURRENT AND LAST YEAR DETAILS -->        
                            <tbody >

                                <?php

                                    $space          =   "&nbsp;";
                                    $space2          =   "&nbsp;&nbsp;&nbsp;";
                                    $last_space          =   "";
                                    $gross_profit   =   0;
                                    $gross_profit_2   =   0;
                                    $gross_profit2   =   0;
                                    $gross_profit2_2   =   0;
                                    $total_expense   =   0;
                                    $total_expense_2   =   0;
                                    $total_expense2   =   0;
                                    $last_type      =   "";
                                    $last_type_am   =   "FSADA";
                                    $last_type_am_2   =   "FSADA";

                                    $net_income     =   0;
                                    $net_income_2     =   0;

                                    $sub_show       =   array();
                                    $i              =   0;

                                    $k              =   0;


                                    // $data = print_r($report3, true);
                                    // echo '<pre>';
                                    // echo $data;
                                    // echo '</pre>';
                                    // exit();

                                    foreach ($report3 as $row){

                                        $numofsub   =   explode(":",$row->subName2);
                                        $spaces     =   "";
                                        $spaces2     =   "";
                                        $last_space="";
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
                                                        $sub_show[$key]['total_2']+=$row->other4_2;
                                                    }else{
                                                        $sub_show[$key]['total']=$row->other4;
                                                        $sub_show[$key]['total_2']=$row->other4_2;
                                                    }
                                                }
                                            }
                                        }
                                        if($row->accountType!=$last_type){
                                            if($last_type_am!="FSADA"){
                                                echo "<tr style='background-color:red0;'><td></td><td><b>Total ".$last_type."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am_2,2)."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am-$last_type_am_2,2)."</b></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td hidden></td></tr> ";
                                            }
                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){
                                                echo "<tr style='background-color:yellow0;'><td></td><td style='text-decoration:unset;'><b>"."Gross Profit</b></td>";
                                                echo "<td style='text-align: right; text-decoration:unset;'><b>".number_format($gross_profit,2)."</b></td>";
                                                echo "<td style='text-align: right; text-decoration:unset;'><b>".number_format($gross_profit_2,2)."</b></td>";
                                                echo "<td style='text-align: right; text-decoration:unset;'><b>".number_format($gross_profit-$gross_profit_2,2)."</b></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td hidden></td></tr> ";
                                                $gross_profit2=$gross_profit;
                                                $gross_profit2_2=$gross_profit_2;
                                                $gross_profit="";
                                                $gross_profit_2="";
                                            }

                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND $total_expense!="" ){
                                                echo "<tr style='background-color:blue0;'><td></td><td><b>"."Net Ordinary Income</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit2_2-$total_expense_2,2)."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format(($gross_profit2-$total_expense)-($gross_profit2_2-$total_expense_2),2)."</b></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td></td><td hidden></td></tr> ";

                                                $total_expense2=$total_expense;
                                                $total_expense="";
                                                $total_expense_2="";
                                            }
                                            echo "<tr style='background-color:purple0;'><td></td><td><b>".$row->accountType."</b></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "<td hidden></td></tr>";
                                            $last_type      =   $row->accountType;
                                            $last_type_am   =   0;
                                            $last_type_am_2   =   0;
                                        }

                                        foreach ($numofsub as $subs){
                                            if($subs!=$row->accountName){
                                                $last_space.=$space;
                                                if(!showdSub($subs,$sub_show)){
                                                    echo "<tr style='background-color:green0;'><td></td><td><b>".$last_space.$subs."</b></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td></td>";
                                                    echo "<td hidden></td></tr>";
                                                    $id_array = $k;
                                                    $k++;
                                                    $sub_show[$id_array]['name']=$subs;
                                                    $sub_show[$id_array]['showd']=0;
                                                    $sub_show[$id_array]['space']=$last_space;
                                                    $sub_show[$id_array]['total']=$row->other4;
                                                    $sub_show[$id_array]['total_2']=$row->other4_2;
                                                }
                                            }
                                        }
                                ?>

                                <?php
                                        if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                            if($row->accountType=="Income"){
                                                $gross_profit+= $row->other4;
                                                $gross_profit_2+= $row->other4_2;
                                                $net_income+= $row->other4;
                                                $net_income_2+= $row->other4_2;
                                            }
                                            if($row->accountType=="Cost of Goods Sold"){
                                                $gross_profit-= $row->other4;
                                                $gross_profit_2-= $row->other4_2;
                                                $net_income-= $row->other4;
                                                $net_income_2-= $row->other4_2;
                                            }
                                        }
                                        if($row->accountType=="Expense"){
                                            $total_expense+= $row->other4;
                                            $total_expense_2+= $row->other4_2;
                                            $net_income-= $row->other4;
                                            $net_income_2-= $row->other4_2;
                                        }
                                        if($row->accountType=="Other Income"){
                                            $net_income+= $row->other4;
                                            $net_income_2+= $row->other4_2;
                                        }
                                        if($row->accountType=="Other Expense"){
                                            $net_income-= $row->other4;
                                            $net_income_2-= $row->other4_2;
                                        }
                                        $last_type_am+=$row->other4;
                                        $last_type_am_2+=$row->other4_2;
                                        if($row->subof!=null AND $row->subof!=""){
                                ?>

                                    <tr style='background-color:orange0;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><b><?php echo $spaces.$row->accountName;?></b></td>
                                        <!-- <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td> -->
                                        <!-- <td style='text-align: right;'><?php echo number_format($row->other4_2,2);?></td> -->
                                        <td style='text-align: right;'>
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                                                <input name="view_report" value="view_report" type="hidden">
                                                <input name="dates" value="All" type="hidden">
                                                <input name="from" value="<?php echo $from;?>" type="hidden">
                                                <input name="to" value="<?php echo $to;?>" type="hidden">
                                                <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                                                <button type="submit" class="btn btn-link fa"><?php echo number_format($row->other4,2);?></button>
                                            </form>
                                        </td>
                                        <td style='text-align: right;'>
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                                                <input name="view_report" value="view_report" type="hidden">
                                                <input name="dates" value="All" type="hidden">
                                                <input name="from" value="<?php echo $from_2;?>" type="hidden">
                                                <input name="to" value="<?php echo $to_2;?>" type="hidden">
                                                <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                                                <button type="submit" class="btn btn-link fa"><?php echo number_format($row->other4_2,2);?></button>
                                            </form>
                                        </td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4 - $row->other4_2,2);?></td>
                                        <td class="text-center hidden">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                        }else{
                                ?>
                                    <tr style='background-color:gray0;'>
                                        <td><b><?php echo $row->acc_no;?></b></td>
                                        <td><?php echo $spaces.$row->accountName;?></td>
                                        <!-- <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td> -->
                                        <!-- td style='text-align: right;'><?php echo number_format($row->other4_2,2);?></td> -->
                                        <td style='text-align: right;'>
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                                                <input name="view_report" value="view_report" type="hidden">
                                                <input name="dates" value="All" type="hidden">
                                                <input name="from" value="<?php echo $from;?>" type="hidden">
                                                <input name="to" value="<?php echo $to;?>" type="hidden">
                                                <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                                                <button type="submit" class="btn btn-link"><?php echo number_format($row->other4,2);?></button>
                                            </form>
                                        </td>
                                        <td style='text-align: right;'>
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                                                <input name="view_report" value="view_report" type="hidden">
                                                <input name="dates" value="All" type="hidden">
                                                <input name="from" value="<?php echo $from_2;?>" type="hidden">
                                                <input name="to" value="<?php echo $to_2;?>" type="hidden">
                                                <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                                                <button type="submit" class="btn btn-link"><?php echo number_format($row->other4_2,2);?></button>
                                            </form>
                                        </td>
                                        <td style='text-align: right;'><?php echo number_format($row->other4 - $row->other4_2 ,2);?></td>
                                        <td class="text-center hidden">
                                            <form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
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
                                                echo "<tr style='background-color:crimson0;'><td></td><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total'],2)."</b></td>";
                                                echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total_2'],2)."</b></td><td style='text-align: right;'><b>".number_format($sub_show[$s]['total'] - $sub_show[$s]['total_2'],2)."</b></td><td hidden></td></tr>";
                                                $sub_show[$s]['showd'] = 1;

                                            }
                                            $pp++;
                                        }
                                    }
                                ?>
                                <?php
                                    if($last_type_am!="FSADA"){
                                        echo "<tr style='background-color:brown0;'><td></td><td><b>Total ".$last_type."</b></td>";
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am_2,2)."</b></td>";
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am-$last_type_am_2,2)."</b></td>";
                                        echo "<td></td></tr>";
                                        echo "<tr><td></td><td></td><td hidden></td></tr> ";
                                    }
                                ?>
                                <?php
                                    echo "<tr style='background-color:pink0;'><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                    echo "<tr><td style='text-decoration:inherit;'><b>Total Profit / Loss</b></td>";
                                    echo "<td></td><td style='text-align: right; text-decoration:inherit;'><b>".number_format($net_income,2)."</b></td>";
                                    echo "<td style='text-align: right; text-decoration:inherit;'><b>".number_format($net_income_2,2)."</b></td>";
                                    echo "<td style='text-align: right; text-decoration:inherit;'><b>".number_format($net_income-$net_income_2,2)."</b></td>";
                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td hidden></td></tr> ";
                                ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
            <?php ?>
            <!--*************************end of creating your amazing application!********************-->

        </div><!-- /.box-body -->

        <div class="apnel-footer">
        <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->

<script>
    $(document).ready(function() {
    $('#table_report tbody tr td:last-child').addClass('remove');
    } );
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
                }
            }
        }
        return "";
    }

?>
