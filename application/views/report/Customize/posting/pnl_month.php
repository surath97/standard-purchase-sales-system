<style>

    .select2-container--default .select2-selection--single .select2-selection__arrow b{
        margin-top: 4px;
    }

    .select2-container--default .select2-selection--single
    {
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
        .col-sm-3
        {
        width: 17.5%;
        padding: 0px 3px 0px 0px;
        *width: 17.5%;
        } 
    }

    @media (min-width: 992px) {
        .col-sm-2
        {
        width: 14%;
        padding: 0px 3px 0px 0px;
        *width: 14%;
        } 
    }

    @media (min-width: 992px) {
        .col-sm-1
        {
        width: 8%;
        padding: 0px 3px 0px 0px;
        *width: 8%;
        } 
    }

    p {
        margin: 10px 0px;
    }   

</style>

<div class="content-wrapper">

    <section class="content-header">

        <div class="col-sm-5">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
              Customize  Profit and Loss Report By Month
                <!--<small>it all starts here</small>-->
            </h1>
        </div>

        <div class="col-sm-6 pull-right" style="text-align: right">
            <button onclick="$('#notificationModal_2').modal('show');"  class="btn btn-info "><i class="fa fa-list "></i> View Report</button>
            <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="example1" data-table-cols="15" data-table-export-name="Profit and Loss Report By Month" data-table-export-heading="Profit and Loss Report by Month <?php echo (!empty($from) ? '('.$from.')': '') ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple "><i class="fa fa-file-pdf-o"></i> Create PDF</button>
            <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="example1" data-table-cols="15" data-table-export-name="Profit and Loss Report By Month" data-table-export-heading="Profit and Loss Report by Month <?php echo (!empty($from) ? '('.$from.')': '') ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive "><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            
            <!-- <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="15" data-table-export-name="Profit and Loss Report By Month" data-table-export-heading="Profit and Loss Report by Month <?php echo (!empty($from) ? '('.$from.')': '') ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple "><i class="fa fa-file-pdf-o"></i> Create PDF</button> -->
            <!-- <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="15" data-table-export-name="Profit and Loss Report By Month" data-table-export-heading="Profit and Loss Report by Month <?php echo (!empty($from) ? '('.$from.')': '') ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive "><i class="fa fa-file-pdf-o"></i> Create Excel</button> -->
            <!-- <button type="button"  data-table-landspace="1" data-table="table_report" data-table-cols="15" data-table-export-name="Profit and Loss Report By Month" data-table-export-heading="Profit and Loss Report By Month"  value="create_excel" name="create_excel" class="excel-export btn bg-olive "><i class="fa fa-file-pdf-o"></i> Create Excel</button> -->
            <!-- <button type="button" data-table-landspace="1" data-table="example1" data-table-cols="15<?php //if(empty($monthToSelected)){echo '15';}else{$cols = ($monthToSelected - $monthFromSelected)*2+6; echo $cols;}?>" data-table-export-name="Profit and Loss Report By Month" data-table-export-heading="Profit and Loss Report by Month <?php echo (!empty($from) ? '('.$from.')': '') ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive "><i class="fa fa-file-pdf-o"></i> Create Excel</button> -->
            <label for="reset_form" class="btn btn-warning "><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>

    </section>

    <style>
        .pnltable tbody tr td:first-child{
            position: relative !important;
            background: rgb(255, 255, 255) none repeat scroll 0% 0% !important;
            min-width: 80px !important;
            left: -10px !important;
        }
    </style>

    <div class="clearfix"></div>

    <section class="content">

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

    
        <div class="panel panel-primary">

            <div class="">

                <div class="">

                    <div class="">

                        <form class="form-horizontal" action="<?php echo base_url('customize/Pnl_controller/pnl_by_month'); ?>" method="post">

                            <div class="panel-body" style="padding:10px 15px 0 15px;">

                                <div class="">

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

                                    <input type="hidden" name="show_given_date_data" id="show_given_date_data" value="F">
                                    <input type="hidden" name="last_posted_date" id="last_posted_date" value="<?php  echo $this->lastpostingDate[0]->date;?>">

                                    <div class="col-sm-2">
                                        <div class="">
                                            <label for="from" class=""> Year From: </label>
                                            <div class=" ">
                                                <!-- <div class=" input-group"> -->
                                                    <input type="text" class="form-control date-picker2 required" value="<?php echo $from; ?>"data-date-format="yyyy"  name="from" id="from" placeholder="">
                                                    <!-- <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div> -->
                                                <!-- </div> -->
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="">
                                            <label for="from" class=""> From: </label>
                                            <div class=" ">
                                                <select name="selFromMonth" id="selFromMonth" class="form-control">
                                                    <option value="4" <?php if(empty($monthFromSelected)){echo 'selected';}else if($monthFromSelected == '4'){echo 'selected';}?>>April</option>
                                                    <option value="5" <?php if($monthFromSelected == '5'){echo 'selected';}?>>May</option>
                                                    <option value="6" <?php if($monthFromSelected == '6'){echo 'selected';}?>>June</option>
                                                    <option value="7" <?php if($monthFromSelected == '7'){echo 'selected';}?>>July</option>
                                                    <option value="8" <?php if($monthFromSelected == '8'){echo 'selected';}?>>August</option>
                                                    <option value="9" <?php if($monthFromSelected == '9'){echo 'selected';}?>>September</option>
                                                    <option value="10" <?php if($monthFromSelected == '10'){echo 'selected';}?>>October</option>
                                                    <option value="11" <?php if($monthFromSelected == '11'){echo 'selected';}?>>November</option>
                                                    <option value="12" <?php if($monthFromSelected == '12'){echo 'selected';}?>>December</option>
                                                    <option value="1" <?php if($monthFromSelected == '1'){echo 'selected';}?>>January</option>
                                                    <option value="2" <?php if($monthFromSelected == '2'){echo 'selected';}?>>February</option>
                                                    <option value="3" <?php if($monthFromSelected == '3'){echo 'selected';}?>>March</option>
                                                    
                                                </select>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="">
                                            <label for="to" class=""> Year To: </label>
                                            <div class=" ">
                                                <!-- <div class=" input-group"> -->
                                                    <input type="text" class="form-control date-picker2 required" value="<?php echo $to; ?>"data-date-format="yyyy"  name="to" id="to" placeholder="">
                                                    <!-- <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div> -->
                                                <!-- </div> -->
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="">
                                            <label for="from" class=""> To: </label>
                                            <div class=" ">
                                            <select name="selToMonth" id="selToMonth" class="form-control">
                                                    <option value="4" <?php if($monthToSelected == '4'){echo 'selected';}?>>April</option>
                                                    <option value="5" <?php if($monthToSelected == '5'){echo 'selected';}?>>May</option>
                                                    <option value="6" <?php if($monthToSelected == '6'){echo 'selected';}?>>June</option>
                                                    <option value="7" <?php if($monthToSelected == '7'){echo 'selected';}?>>July</option>
                                                    <option value="8" <?php if($monthToSelected == '8'){echo 'selected';}?>>August</option>
                                                    <option value="9" <?php if($monthToSelected == '9'){echo 'selected';}?>>September</option>
                                                    <option value="10" <?php if($monthToSelected == '10'){echo 'selected';}?>>October</option>
                                                    <option value="11" <?php if($monthToSelected == '11'){echo 'selected';}?>>November</option>
                                                    <option value="12" <?php if($monthToSelected == '12'){echo 'selected';}?>>December</option>
                                                    <option value="1" <?php if($monthToSelected == '1'){echo 'selected';}?>>January</option>
                                                    <option value="2" <?php if($monthToSelected == '2'){echo 'selected';}?>>February</option>
                                                    <option value="3" <?php if(empty($monthToSelected)){echo 'selected';}else if($monthToSelected == '3'){echo 'selected';}?>>March</option>
                                                </select>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="box-footer hide">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit" value="view_report" name="submit"  id="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->

                            </div>
                            
                        </form>

                    </div>

                    <div class="clearfix"></div>

                    <div class="">

                        <div class="panel-body " style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">

                            <p style="color:red">* If can't see data scroll right</p>

                            <div class="">

                                <div id="div_pnl" style="" class="">

                                    <table id="example1" style="background: #FFF" class=" change_order_items table table-striped table-condensed- table-bordered">

                                        <thead>
                                            <tr style="background: #FFF">
                                                <th>Account No </th>
                                                <th>Account Name</th>
                                                <th>Apr</th>
                                                <th>May</th>
                                                <th>Jun</th>
                                                <th>Jul</th>
                                                <th>Aug</th>
                                                <th>Sep</th>
                                                <th>Oct</th>
                                                <th>Nov</th>
                                                <th>Dec</th>
                                                <th>Jan</th>
                                                <th>Feb</th>
                                                <th>Mar</th>
                                                <th>Total</th>
                                                <th></th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php

                                                // $space          =   "&nbsp;";
                                                // $space2          =   "&nbsp;&nbsp;&nbsp;";
                                                // $last_space          =   "";

                                                $space          =   "";
                                                $space2          =    "";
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
                                                $incomeTotAll=0;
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

                                                    echo '<input type="hidden" value="'.number_format($row->jan,2).'" id="monJan">';
                                                    echo '<input type="hidden" value="'.number_format($row->feb,2).'" id="monFeb">';
                                                    echo '<input type="hidden" value="'.number_format($row->mar,2).'" id="monMar">';
                                                    echo '<input type="hidden" value="'.number_format($row->apr,2).'" id="monApr">';
                                                    echo '<input type="hidden" value="'.number_format($row->may,2).'" id="monMay">';
                                                    echo '<input type="hidden" value="'.number_format($row->jun,2).'" id="monJun">';
                                                    echo '<input type="hidden" value="'.number_format($row->jul,2).'" id="monJul">';
                                                    echo '<input type="hidden" value="'.number_format($row->aug,2).'" id="monAug">';
                                                    echo '<input type="hidden" value="'.number_format($row->sep,2).'" id="monSep">';
                                                    echo '<input type="hidden" value="'.number_format($row->oct,2).'" id="monOct">';
                                                    echo '<input type="hidden" value="'.number_format($row->nov,2).'" id="monNov">';
                                                    echo '<input type="hidden" value="'.number_format($row->dec,2).'" id="monDec">';

                                                    foreach ($numofsub as $subs){
                                                            $last_space.=$space;
                                                            foreach($sub_show as $key=>$rowz){
                                                                if($sub_show[$key]['name']==$subs){
                                                                    if(isset($sub_show[$key]['total'])){
                                                                        $sub_show[$key]['total']+=$row->other4;

                                                                        $sub_show[$key]['total2'][0]   +=  $row->apr;  
                                                                        $sub_show[$key]['total2'][1]   +=  $row->may; 
                                                                        $sub_show[$key]['total2'][2]   +=  $row->jun; 
                                                                        $sub_show[$key]['total2'][3]   +=  $row->jul;
                                                                        $sub_show[$key]['total2'][4]   +=    $row->aug;
                                                                        $sub_show[$key]['total2'][5]   +=    $row->sep;
                                                                        $sub_show[$key]['total2'][6]   +=    $row->oct;
                                                                        $sub_show[$key]['total2'][7]   +=  $row->nov;
                                                                        $sub_show[$key]['total2'][8]   +=  $row->dec;
                                                                        $sub_show[$key]['total2'][9]   +=  $row->jan;
                                                                        $sub_show[$key]['total2'][10]  +=  $row->feb;
                                                                        $sub_show[$key]['total2'][11]  +=  $row->mar;

                                                                    }else{
                                                                        $sub_show[$key]['total']=$row->other4;

                                                                        $sub_show[$key]['total2'][0]   +=  $row->apr;  
                                                                        $sub_show[$key]['total2'][1]   +=  $row->may; 
                                                                        $sub_show[$key]['total2'][2]   +=  $row->jun; 
                                                                        $sub_show[$key]['total2'][3]   +=  $row->jul;
                                                                        $sub_show[$key]['total2'][4]   +=    $row->aug;
                                                                        $sub_show[$key]['total2'][5]   +=    $row->sep;
                                                                        $sub_show[$key]['total2'][6]   +=    $row->oct;
                                                                        $sub_show[$key]['total2'][7]   +=  $row->nov;
                                                                        $sub_show[$key]['total2'][8]   +=  $row->dec;
                                                                        $sub_show[$key]['total2'][9]   +=  $row->jan;
                                                                        $sub_show[$key]['total2'][10]  +=  $row->feb;
                                                                        $sub_show[$key]['total2'][11]  +=  $row->mar;
                                                                    
                                                                    }
                                                                }
                                                            }
                                                    }
                                                    if($row->accountType!=$last_type){
                                                        if($last_type_am!="FSADA"){
                                                            echo "<tr><td></td><td><b>Total ".$last_type."</b></td>";

                                                            echo "<td style='text-align: right;'> <b>"."<input type='hidden' name='grid_".$h."_1_".sha1($last_type)."' id='grid_".$h."_1_".sha1($last_type)."' value='".($last_type_am_month[0])."'/>".number_format($last_type_am_month[0],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_2_".sha1($last_type)."' id='grid_".$h."_2_".sha1($last_type)."' value='".($last_type_am_month[1])."'/>".number_format($last_type_am_month[1],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_3_".sha1($last_type)."' id='grid_".$h."_3_".sha1($last_type)."' value='".($last_type_am_month[2])."'/>".number_format($last_type_am_month[2],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_4_".sha1($last_type)."' id='grid_".$h."_4_".sha1($last_type)."' value='".($last_type_am_month[3])."'/>".number_format($last_type_am_month[3],2)."</b></td>";
                                                        
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_5_".sha1($last_type)."' id='grid_".$h."_5_".sha1($last_type)."' value='".($last_type_am_month[4])."'/>".number_format($last_type_am_month[4],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_6_".sha1($last_type)."' id='grid_".$h."_6_".sha1($last_type)."' value='".($last_type_am_month[5])."'/>".number_format($last_type_am_month[5],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_7_".sha1($last_type)."' id='grid_".$h."_7_".sha1($last_type)."' value='".($last_type_am_month[6])."'/>".number_format($last_type_am_month[6],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_8_".sha1($last_type)."' id='grid_".$h."_8_".sha1($last_type)."' value='".($last_type_am_month[7])."'/>".number_format($last_type_am_month[7],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_9_".sha1($last_type)."' id='grid_".$h."_9_".sha1($last_type)."' value='".($last_type_am_month[8])."'/>".number_format($last_type_am_month[8],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_10_".sha1($last_type)."' id='grid_".$h."_10_".sha1($last_type)."' value='".($last_type_am_month[9])."'/>".number_format($last_type_am_month[9],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_11_".sha1($last_type)."' id='grid_".$h."_11_".sha1($last_type)."' value='".($last_type_am_month[10])."'/>".number_format($last_type_am_month[10],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_12_".sha1($last_type)."' id='grid_".$h."_12_".sha1($last_type)."' value='".($last_type_am_month[11])."'/>".number_format($last_type_am_month[11],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_13_".sha1($last_type)."' id='grid_".$h."_13_".sha1($last_type)."' value='".($last_type_am)."'/>".number_format($last_type_am,2)."</b></td>";
                                                        
                                                            echo "<td></td></tr>";
                                                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";

                                                            
                                                            $h=1;
                                                        }
                                                        if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){
                                                            echo "<tr><td></td><td><b>"."Gross Profit</b></td>";
                                                            $last_type_new  =   "Gross Profilt";

                                                            echo "<td style='text-align: right;'> <b>"."<input type='hidden' name='grid_".$h."_1_".sha1($last_type_new)."' id='grid_".$h."_1_".sha1($last_type_new)."' value='".($gross_profit_month[0])."'/>".number_format($gross_profit_month[0],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_2_".sha1($last_type_new)."' id='grid_".$h."_2_".sha1($last_type_new)."' value='".($gross_profit_month[1])."'/>".number_format($gross_profit_month[1],2)."</b></td>";
                                                        
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_3_".sha1($last_type_new)."' id='grid_".$h."_3_".sha1($last_type_new)."' value='".($gross_profit_month[2])."'/>".number_format($gross_profit_month[2],2)."</b></td>";
                                                        
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_4_".sha1($last_type_new)."' id='grid_".$h."_4_".sha1($last_type_new)."' value='".($gross_profit_month[3])."'/>".number_format($gross_profit_month[3],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_5_".sha1($last_type_new)."' id='grid_".$h."_5_".sha1($last_type_new)."' value='".($gross_profit_month[4])."'/>".number_format($gross_profit_month[4],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_6_".sha1($last_type_new)."' id='grid_".$h."_6_".sha1($last_type_new)."' value='".($gross_profit_month[5])."'/>".number_format($gross_profit_month[5],2)."</b></td>";
                                                        
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_7_".sha1($last_type_new)."' id='grid_".$h."_7_".sha1($last_type_new)."' value='".($gross_profit_month[6])."'/>".number_format($gross_profit_month[6],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_8_".sha1($last_type_new)."' id='grid_".$h."_8_".sha1($last_type_new)."' value='".($gross_profit_month[7])."'/>".number_format($gross_profit_month[7],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_9_".sha1($last_type_new)."' id='grid_".$h."_9_".sha1($last_type_new)."' value='".($gross_profit_month[8])."'/>".number_format($gross_profit_month[8],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_10_".sha1($last_type_new)."' id='grid_".$h."_10_".sha1($last_type_new)."' value='".($gross_profit_month[9])."'/>".number_format($gross_profit_month[9],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_11_".sha1($last_type_new)."' id='grid_".$h."_11_".sha1($last_type_new)."' value='".($gross_profit_month[10])."'/>".number_format($gross_profit_month[10],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_12_".sha1($last_type_new)."' id='grid_".$h."_12_".sha1($last_type_new)."' value='".($gross_profit_month[11])."'/>".number_format($gross_profit_month[11],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_13_".sha1($last_type_new)."' id='grid_".$h."_13_".sha1($last_type_new)."' value='".($gross_profit)."'/>".number_format($gross_profit,2)."</b></td>";
                                                            

                                                            echo "<td></td></tr>";
                                                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                                        




                                                    /*
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','1','".$gross_profit_month[0]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','2','".$gross_profit_month[1]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','3','".$gross_profit_month[2]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','4','".$gross_profit_month[3]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','5','".$gross_profit_month[4]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','6','".$gross_profit_month[5]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','7','".$gross_profit_month[6]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','8','".$gross_profit_month[7]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','9','".$gross_profit_month[8]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','10','".$gross_profit_month[9]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','11','".$gross_profit_month[10]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','12','".$gross_profit_month[11]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','13','".$gross_profit."');";
                                                            */

                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','1','".$incomeTot[0]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','2','".$incomeTot[1]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','3','".$incomeTot[2]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','4','".$incomeTot[3]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','5','".$incomeTot[4]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','6','".$incomeTot[5]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','7','".$incomeTot[6]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','8','".$incomeTot[7]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','9','".$incomeTot[8]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','10','".$incomeTot[9]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','11','".$incomeTot[10]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','12','".$incomeTot[11]."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','13','".$incomeTot[12]."');";


                                                            $h=1;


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
                                                            echo "<tr><td></td><td><b>"."Net Ordinary Income</b></td>";

                                                            $last_type_new  =   "Net Ordinary Income";

                                                            echo "<td style='text-align: right;'> <b>"."<input type='hidden' name='grid_".$h."_1_".sha1($last_type_new)."' id='grid_".$h."_1_".sha1($last_type_new)."' value='".($gross_profit2_month[0]-$total_expense_month[0])."'/>".number_format($gross_profit2_month[0]-$total_expense_month[0],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_2_".sha1($last_type_new)."' id='grid_".$h."_2_".sha1($last_type_new)."' value='".($gross_profit2_month[1]-$total_expense_month[1])."'/>".number_format($gross_profit2_month[1]-$total_expense_month[1],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_3_".sha1($last_type_new)."' id='grid_".$h."_3_".sha1($last_type_new)."' value='".($gross_profit2_month[2]-$total_expense_month[2])."'/>".number_format($gross_profit2_month[2]-$total_expense_month[2],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_4_".sha1($last_type_new)."' id='grid_".$h."_4_".sha1($last_type_new)."' value='".($gross_profit2_month[3]-$total_expense_month[3])."'/>".number_format($gross_profit2_month[3]-$total_expense_month[3],2)."</b></td>";
                                                        
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_5_".sha1($last_type_new)."' id='grid_".$h."_5_".sha1($last_type_new)."' value='".($gross_profit2_month[4]-$total_expense_month[4])."'/>".number_format($gross_profit2_month[4]-$total_expense_month[4],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_6_".sha1($last_type_new)."' id='grid_".$h."_6_".sha1($last_type_new)."' value='".($gross_profit2_month[5]-$total_expense_month[5])."'/>".number_format($gross_profit2_month[5]-$total_expense_month[5],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_7_".sha1($last_type_new)."' id='grid_".$h."_7_".sha1($last_type_new)."' value='".($gross_profit2_month[6]-$total_expense_month[6])."'/>".number_format($gross_profit2_month[6]-$total_expense_month[6],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_8_".sha1($last_type_new)."' id='grid_".$h."_8_".sha1($last_type_new)."' value='".($gross_profit2_month[7]-$total_expense_month[7])."'/>".number_format($gross_profit2_month[7]-$total_expense_month[7],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_9_".sha1($last_type_new)."' id='grid_".$h."_9_".sha1($last_type_new)."' value='".($gross_profit2_month[8]-$total_expense_month[8])."'/>".number_format($gross_profit2_month[8]-$total_expense_month[8],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_10_".sha1($last_type_new)."' id='grid_".$h."_10_".sha1($last_type_new)."' value='".($gross_profit2_month[9]-$total_expense_month[9])."'/>".number_format($gross_profit2_month[9]-$total_expense_month[9],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_11_".sha1($last_type_new)."' id='grid_".$h."_11_".sha1($last_type_new)."' value='".($gross_profit2_month[10]-$total_expense_month[10])."'/>".number_format($gross_profit2_month[10]-$total_expense_month[10],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_12_".sha1($last_type_new)."' id='grid_".$h."_12_".sha1($last_type_new)."' value='".($gross_profit2_month[11]-$total_expense_month[11])."'/>".number_format($gross_profit2_month[11]-$total_expense_month[11],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_13_".sha1($last_type_new)."' id='grid_".$h."_13_".sha1($last_type_new)."' value='".($gross_profit2-$total_expense)."'/>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                                            

                                                            
                                                            echo "<td></td></tr>";
                                                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                                        

                                                            $h++;

                                                /*
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','1','".($gross_profit2_month[0]-$total_expense_month[0])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','2','".($gross_profit2_month[1]-$total_expense_month[1])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','3','".($gross_profit2_month[2]-$total_expense_month[2])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','4','".($gross_profit2_month[3]-$total_expense_month[3])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','5','".($gross_profit2_month[4]-$total_expense_month[4])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','6','".($gross_profit2_month[5]-$total_expense_month[5])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','7','".($gross_profit2_month[6]-$total_expense_month[6])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','8','".($gross_profit2_month[7]-$total_expense_month[7])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','9','".($gross_profit2_month[8]-$total_expense_month[8])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','10','".($gross_profit2_month[9]-$total_expense_month[9])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','11','".($gross_profit2_month[10]-$total_expense_month[10])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','12','".($gross_profit2_month[11]-$total_expense_month[11])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','13','".($gross_profit2-$total_expense)."');";
                                                            */

                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','1','".($incomeTot[0])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','2','".($incomeTot[1])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','3','".($incomeTot[2])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','4','".($incomeTot[3])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','5','".($incomeTot[4])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','6','".($incomeTot[5])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','7','".($incomeTot[6])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','8','".($incomeTot[7])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','9','".($incomeTot[8])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','10','".($incomeTot[9])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','11','".($incomeTot[10])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','12','".($incomeTot[11])."');";
                                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','13','".($incomeTot[12])."');";


                                                            $h=1;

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
                                                        echo "<tr><td></td><td><b>".$row->accountType."</b></td>";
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
                                                                echo "<tr><td></td><td><b>".$last_space.$subs."</b></td>";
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
                                                                

                                                                echo "<td></td></tr>";
                                                                $id_array = $k;
                                                                $k++;
                                                                $sub_show[$id_array]['name']=$subs;
                                                                $sub_show[$id_array]['showd']=0;
                                                                $sub_show[$id_array]['space']=$last_space;
                                                                $sub_show[$id_array]['total']=$row->other4;

                                                                $sub_show[$id_array]['total2']  =   array();

                                                                $sub_show[$id_array]['total2'][0]   =  $row->apr; 
                                                                $sub_show[$id_array]['total2'][1]   =  $row->may; 
                                                                $sub_show[$id_array]['total2'][2]   =   $row->jun; 
                                                                $sub_show[$id_array]['total2'][3]   =   $row->jul;
                                                                $sub_show[$id_array]['total2'][4]   =   $row->aug;
                                                                $sub_show[$id_array]['total2'][5]   =  $row->sep;
                                                                $sub_show[$id_array]['total2'][6]   =    $row->oct;
                                                                $sub_show[$id_array]['total2'][7]   =   $row->nov;
                                                                $sub_show[$id_array]['total2'][8]   =   $row->dec;
                                                                $sub_show[$id_array]['total2'][9]   =  $row->jan;
                                                                $sub_show[$id_array]['total2'][10]  =  $row->feb;
                                                                $sub_show[$id_array]['total2'][11]  =  $row->mar;
                                                            }
                                                        }
                                                    }
                                                    ?>

                                                    <?php
                                                    if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                                        if($row->accountType=="Income"){

                                                            $gross_profit+= $row->other4;

                                                            $gross_profit_month[0]   +=  $row->apr; 
                                                            $gross_profit_month[1]   +=  $row->may; 
                                                            $gross_profit_month[2]   +=  $row->jun; 
                                                            $gross_profit_month[3]   +=    $row->jul;
                                                            $gross_profit_month[4]   += $row->aug;  
                                                            $gross_profit_month[5]   +=    $row->sep;
                                                            $gross_profit_month[6]   +=   $row->oct;
                                                            $gross_profit_month[7]   +=   $row->nov;
                                                            $gross_profit_month[8]   +=  $row->dec;
                                                            $gross_profit_month[9]   +=  $row->jan;
                                                            $gross_profit_month[10]  +=  $row->feb;
                                                            $gross_profit_month[11]  +=  $row->mar;

                                                            $net_income+= $row->other4;

                                                            $net_income_month[0]   +=  $row->apr; 
                                                            $net_income_month[1]   +=  $row->may; 
                                                            $net_income_month[2]   +=  $row->jun;
                                                            $net_income_month[3]   +=   $row->jul; 
                                                            $net_income_month[4]   +=    $row->aug;
                                                            $net_income_month[5]   +=  $row->sep;  
                                                            $net_income_month[6]   +=  $row->oct;
                                                            $net_income_month[7]   +=  $row->nov;
                                                            $net_income_month[8]   +=  $row->dec;
                                                            $net_income_month[9]   +=   $row->jan;
                                                            $net_income_month[10]  +=  $row->feb;
                                                            $net_income_month[11]  +=   $row->mar;

                                                        }
                                                        if($row->accountType=="Cost of Goods Sold"){

                                                            $gross_profit-= $row->other4;

                                                            // COMMENTED - 2022/06/11 Ja000629 
                                                            // $gross_profit_month[0]   +=  $row->apr; 
                                                            // $gross_profit_month[1]   +=  $row->may; 
                                                            // $gross_profit_month[2]   +=  $row->jun; 
                                                            // $gross_profit_month[3]   +=    $row->jul;
                                                            // $gross_profit_month[4]   += $row->aug;  
                                                            // $gross_profit_month[5]   +=    $row->sep;
                                                            // $gross_profit_month[6]   +=   $row->oct;
                                                            // $gross_profit_month[7]   +=   $row->nov;
                                                            // $gross_profit_month[8]   +=  $row->dec;
                                                            // $gross_profit_month[9]   +=  $row->jan;
                                                            // $gross_profit_month[10]  +=  $row->feb;
                                                            // $gross_profit_month[11]  +=  $row->mar;

                                                            // ADDED - MHP 2022/06/11 Ja000629 
                                                            $gross_profit_month[0]   -=  $row->apr; 
                                                            $gross_profit_month[1]   -=  $row->may; 
                                                            $gross_profit_month[2]   -=  $row->jun; 
                                                            $gross_profit_month[3]   -=    $row->jul;
                                                            $gross_profit_month[4]   -= $row->aug;  
                                                            $gross_profit_month[5]   -=    $row->sep;
                                                            $gross_profit_month[6]   -=   $row->oct;
                                                            $gross_profit_month[7]   -=   $row->nov;
                                                            $gross_profit_month[8]   -=  $row->dec;
                                                            $gross_profit_month[9]   -=  $row->jan;
                                                            $gross_profit_month[10]  -=  $row->feb;
                                                            $gross_profit_month[11]  -=  $row->mar;


                                                            $net_income-= $row->other4;

                                                            // COMMENTED - 2022/06/11 Ja000629 
                                                            // $net_income_month[0]   +=  $row->apr; 
                                                            // $net_income_month[1]   +=  $row->may; 
                                                            // $net_income_month[2]   +=  $row->jun;
                                                            // $net_income_month[3]   +=   $row->jul; 
                                                            // $net_income_month[4]   +=    $row->aug;
                                                            // $net_income_month[5]   +=  $row->sep;  
                                                            // $net_income_month[6]   +=  $row->oct;
                                                            // $net_income_month[7]   +=  $row->nov;
                                                            // $net_income_month[8]   +=  $row->dec;
                                                            // $net_income_month[9]   +=   $row->jan;
                                                            // $net_income_month[10]  +=  $row->feb;
                                                            // $net_income_month[11]  +=   $row->mar;

                                                            // ADDED - 2022/06/11 Ja000629 
                                                            $net_income_month[0]   -=  $row->apr; 
                                                            $net_income_month[1]   -=  $row->may; 
                                                            $net_income_month[2]   -=  $row->jun;
                                                            $net_income_month[3]   -=   $row->jul; 
                                                            $net_income_month[4]   -=    $row->aug;
                                                            $net_income_month[5]   -=  $row->sep;  
                                                            $net_income_month[6]   -=  $row->oct;
                                                            $net_income_month[7]   -=  $row->nov;
                                                            $net_income_month[8]   -=  $row->dec;
                                                            $net_income_month[9]   -=   $row->jan;
                                                            $net_income_month[10]  -=  $row->feb;
                                                            $net_income_month[11]  -=   $row->mar;


                                                        }

                                                    }
                                                    if($row->accountType=="Expense"){
                                                        $total_expense_month[0]   +=   $row->apr; 
                                                        $total_expense_month[1]   +=   $row->may;
                                                        $total_expense_month[2]   +=    $row->jun; 
                                                        $total_expense_month[3]   +=   $row->jul;
                                                        $total_expense_month[4]   +=   $row->aug;
                                                        $total_expense_month[5]   +=  $row->sep;
                                                        $total_expense_month[6]   +=   $row->oct;
                                                        $total_expense_month[7]   +=   $row->nov;
                                                        $total_expense_month[8]   +=   $row->dec;
                                                        $total_expense_month[9]   +=  $row->jan; 
                                                        $total_expense_month[10]  +=   $row->feb;
                                                        $total_expense_month[11]  +=  $row->mar;

                                                        $total_expense+= $row->other4;

                                                        $net_income-= $row->other4;

                                                        $net_income_month[0]   -=  $row->apr; 
                                                        $net_income_month[1]   -=  $row->may; 
                                                        $net_income_month[2]   -=  $row->jun;
                                                        $net_income_month[3]   -=   $row->jul; 
                                                        $net_income_month[4]   -=    $row->aug;
                                                        $net_income_month[5]   -=  $row->sep;  
                                                        $net_income_month[6]   -=  $row->oct;
                                                        $net_income_month[7]   -=  $row->nov;
                                                        $net_income_month[8]   -=  $row->dec;
                                                        $net_income_month[9]   -=   $row->jan;
                                                        $net_income_month[10]  -=  $row->feb;
                                                        $net_income_month[11]  -=   $row->mar;

                                                    }
                                                    if($row->accountType=="Other Income"){
                                                        $net_income_month[0]   +=  $row->apr; 
                                                        $net_income_month[1]   +=  $row->may; 
                                                        $net_income_month[2]   +=  $row->jun;
                                                        $net_income_month[3]   +=   $row->jul; 
                                                        $net_income_month[4]   +=    $row->aug;
                                                        $net_income_month[5]   +=  $row->sep;  
                                                        $net_income_month[6]   +=  $row->oct;
                                                        $net_income_month[7]   +=  $row->nov;
                                                        $net_income_month[8]   +=  $row->dec;
                                                        $net_income_month[9]   +=   $row->jan;
                                                        $net_income_month[10]  +=  $row->feb;
                                                        $net_income_month[11]  +=   $row->mar;
                                                        $net_income+= $row->other4;
                                                    }
                                                    if($row->accountType=="Other Expense"){

                                                        $net_income_month[0]   -=  $row->apr; 
                                                            $net_income_month[1]   -=  $row->may; 
                                                            $net_income_month[2]   -=  $row->jun;
                                                            $net_income_month[3]   -=   $row->jul; 
                                                            $net_income_month[4]   -=    $row->aug;
                                                            $net_income_month[5]   -=  $row->sep;  
                                                            $net_income_month[6]   -=  $row->oct;
                                                            $net_income_month[7]   -=  $row->nov;
                                                            $net_income_month[8]   -=  $row->dec;
                                                            $net_income_month[9]   -=   $row->jan;
                                                            $net_income_month[10]  -=  $row->feb;
                                                            $net_income_month[11]  -=   $row->mar;

                                                        $net_income-= $row->other4;
                                                    }
                                                    $last_type_am+=$row->other4;


                                                    $last_type_am_month[0]   += $row->apr;  
                                                    $last_type_am_month[1]   += $row->may;   
                                                    $last_type_am_month[2]   += $row->jun; 
                                                    $last_type_am_month[3]   +=  $row->jul; 
                                                    $last_type_am_month[4]   +=   $row->aug;
                                                    $last_type_am_month[5]   +=  $row->sep; 
                                                    $last_type_am_month[6]   += $row->oct;  
                                                    $last_type_am_month[7]   +=   $row->nov;
                                                    $last_type_am_month[8]   +=   $row->dec;
                                                    $last_type_am_month[9]   +=   $row->jan;
                                                    $last_type_am_month[10]  +=  $row->feb;
                                                    $last_type_am_month[11]  +=   $row->mar;


                                                    if($row->subof!=null AND $row->subof!=""){
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $row->acc_no;?></td>
                                                            <td><b><?php echo $spaces.$row->accountName;?></b></td>

                                                            <td style='text-align: right;'><?php echo number_format($row->apr,2);?> <input type="hidden" name="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->apr);?>"/>  </td>
                                                        

                                                            <td style='text-align: right;'><?php echo number_format($row->may,2);?> <input type="hidden" name="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->may);?>"/></td>
                                                        

                                                            <td style='text-align: right;'><?php echo number_format($row->jun,2);?> <input type="hidden" name="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jun);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->jul,2);?> <input type="hidden" name="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jul);?>"/></td>
                                                        

                                                            <td style='text-align: right;'><?php echo number_format($row->aug,2);?> <input type="hidden" name="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->aug);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->sep,2);?> <input type="hidden" name="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->sep);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->oct,2);?> <input type="hidden" name="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->oct);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->nov,2);?> <input type="hidden" name="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->nov);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->dec,2);?> <input type="hidden" name="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->dec);?>"/></td>
                                                        

                                                            <td style='text-align: right;'><?php echo number_format($row->jan,2);?> <input type="hidden" name="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jan);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->feb,2);?> <input type="hidden" name="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->feb);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->mar,2);?> <input type="hidden" name="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->mar);?>"/></td>
                                                            

                                                            <td style='text-align: right;'><?php echo number_format($row->other4,2);?><input type="hidden" name="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->other4);?>"/></td>
                                                            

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
                                                        <td><?php echo $row->acc_no;?></td>
                                                        <td><?php echo $row->accountName;?></td>

                                                        <td style='text-align: right;'><?php echo number_format($row->apr,2);?> <input type="hidden" name="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_1";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->apr);?>"/>  </td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->may,2);?> <input type="hidden" name="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_2";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->may);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->jun,2);?> <input type="hidden" name="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_3";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jun);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->jul,2);?> <input type="hidden" name="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_4";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jul);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->aug,2);?> <input type="hidden" name="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_5";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->aug);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->sep,2);?> <input type="hidden" name="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_6";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->sep);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->oct,2);?> <input type="hidden" name="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_7";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->oct);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->nov,2);?> <input type="hidden" name="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_8";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->nov);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->dec,2);?> <input type="hidden" name="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_9";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->dec);?>"/></td>
                                                    

                                                        <td style='text-align: right;'><?php echo number_format($row->jan,2);?> <input type="hidden" name="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_10";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->jan);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->feb,2);?> <input type="hidden" name="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_11";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->feb);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->mar,2);?> <input type="hidden" name="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_12";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->mar);?>"/></td>
                                                        

                                                        <td style='text-align: right;'><?php echo number_format($row->other4,2);?><input type="hidden" name="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" id="grid_<?php echo $h."_13";?>_<?php echo sha1($row->accountType);?>" value="<?php echo ($row->other4);?>"/></td>
                                                        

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
                                                            $last_type_new  =   $last_type;
                                                            echo "<tr><td></td><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."</b></td>";

                                                            echo "<td style='text-align: right;'> <b>"."<input type='hidden' name='grid_".$h."_1_".sha1($last_type_new)."' id='grid_".$h."_1_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][0])."'/>".number_format($sub_show[$s]['total2'][0],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_2_".sha1($last_type_new)."' id='grid_".$h."_2_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][1])."'/>".number_format($sub_show[$s]['total2'][1],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_3_".sha1($last_type_new)."' id='grid_".$h."_3_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][2])."'/>".number_format($sub_show[$s]['total2'][2],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_4_".sha1($last_type_new)."' id='grid_".$h."_4_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][3])."'/>".number_format($sub_show[$s]['total2'][3],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_5_".sha1($last_type_new)."' id='grid_".$h."_5_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][4])."'/>".number_format($sub_show[$s]['total2'][4],2)."</b></td>";
                                                        
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_6_".sha1($last_type_new)."' id='grid_".$h."_6_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][5])."'/>".number_format($sub_show[$s]['total2'][5],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_7_".sha1($last_type_new)."' id='grid_".$h."_7_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][6])."'/>".number_format($sub_show[$s]['total2'][6],2)."</b></td>";
                                                        
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_8_".sha1($last_type_new)."' id='grid_".$h."_8_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][7])."'/>".number_format($sub_show[$s]['total2'][7],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_9_".sha1($last_type_new)."' id='grid_".$h."_9_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][8])."'/>".number_format($sub_show[$s]['total2'][8],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_10_".sha1($last_type_new)."' id='grid_".$h."_10_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][9])."'/>".number_format($sub_show[$s]['total2'][9],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_11_".sha1($last_type_new)."' id='grid_".$h."_11_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][10])."'/>".number_format($sub_show[$s]['total2'][10],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_12_".sha1($last_type_new)."' id='grid_".$h."_12_".sha1($last_type_new)."' value='".($sub_show[$s]['total2'][11])."'/>".number_format($sub_show[$s]['total2'][11],2)."</b></td>";
                                                            
                                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_13_".sha1($last_type_new)."' id='grid_".$h."_13_".sha1($last_type_new)."' value='".($sub_show[$s]['total'])."'/>".number_format($sub_show[$s]['total'],2)."</b></td>";
                                                            

                                                            
                                                            echo "<td></td></tr>";

                                                            $h++;

                                                            $sub_show[$s]['showd'] = 1;

                                                        }
                                                        $pp++;
                                                    }
                                                }
                                                ?>
                                                <?php
                                                if($last_type_am!="FSADA"){
                                                    echo "<tr><td></td><td><b>Total ".$last_type."</b></td>";

                                                    echo "<td style='text-align: right;'> <b>"."<input type='hidden' name='grid_".$h."_1_".sha1($last_type)."' id='grid_".$h."_1_".sha1($last_type)."' value='".($last_type_am_month[0])."'/>".number_format($last_type_am_month[0],2)."</b></td>";
                                                
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_2_".sha1($last_type)."' id='grid_".$h."_2_".sha1($last_type)."' value='".($last_type_am_month[1])."'/>".number_format($last_type_am_month[1],2)."</b></td>";
                                                
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_3_".sha1($last_type)."' id='grid_".$h."_3_".sha1($last_type)."' value='".($last_type_am_month[2])."'/>".number_format($last_type_am_month[2],2)."</b></td>";
                                                    
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_4_".sha1($last_type)."' id='grid_".$h."_4_".sha1($last_type)."' value='".($last_type_am_month[3])."'/>".number_format($last_type_am_month[3],2)."</b></td>";
                                                
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_5_".sha1($last_type)."' id='grid_".$h."_5_".sha1($last_type)."' value='".($last_type_am_month[4])."'/>".number_format($last_type_am_month[4],2)."</b></td>";
                                                    
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_6_".sha1($last_type)."' id='grid_".$h."_6_".sha1($last_type)."' value='".($last_type_am_month[5])."'/>".number_format($last_type_am_month[5],2)."</b></td>";
                                                    
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_7_".sha1($last_type)."' id='grid_".$h."_7_".sha1($last_type)."' value='".($last_type_am_month[6])."'/>".number_format($last_type_am_month[6],2)."</b></td>";
                                                
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_8_".sha1($last_type)."' id='grid_".$h."_8_".sha1($last_type)."' value='".($last_type_am_month[7])."'/>".number_format($last_type_am_month[7],2)."</b></td>";
                                                    
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_9_".sha1($last_type)."' id='grid_".$h."_9_".sha1($last_type)."' value='".($last_type_am_month[8])."'/>".number_format($last_type_am_month[8],2)."</b></td>";
                                                    
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_10_".sha1($last_type)."' id='grid_".$h."_10_".sha1($last_type)."' value='".($last_type_am_month[9])."'/>".number_format($last_type_am_month[9],2)."</b></td>";
                                                    
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_11_".sha1($last_type)."' id='grid_".$h."_11_".sha1($last_type)."' value='".($last_type_am_month[10])."'/>".number_format($last_type_am_month[10],2)."</b></td>";
                                                    
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_12_".sha1($last_type)."' id='grid_".$h."_12_".sha1($last_type)."' value='".($last_type_am_month[11])."'/>".number_format($last_type_am_month[11],2)."</b></td>";
                                                
                                                    echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_13_".sha1($last_type)."' id='grid_".$h."_13_".sha1($last_type)."' value='".($last_type_am)."'/>".number_format($last_type_am,2)."</b></td>";
                                                
                                                $h++;


                                                // if(strtolower($last_type)=="income"){
                                                //     $incomeTot[0]=$last_type_am_month[0];
                                                //     $incomeTot[1]=$last_type_am_month[1];
                                                //     $incomeTot[2]=$last_type_am_month[2];
                                                //     $incomeTot[3]=$last_type_am_month[3];
                                                //     $incomeTot[4]=$last_type_am_month[4];
                                                //     $incomeTot[5]=$last_type_am_month[5];
                                                //     $incomeTot[6]=$last_type_am_month[6];
                                                //     $incomeTot[7]=$last_type_am_month[7];
                                                //     $incomeTot[8]=$last_type_am_month[8];
                                                //     $incomeTot[9]=$last_type_am_month[9];
                                                //     $incomeTot[10]=$last_type_am_month[10];
                                                //     $incomeTot[11]=$last_type_am_month[11];
                                                //     $incomeTot[12]=$last_type_am;
                                                // }
                                                /*
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','1','".$last_type_am_month[0]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','2','".$last_type_am_month[1]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','3','".$last_type_am_month[2]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','4','".$last_type_am_month[3]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','5','".$last_type_am_month[4]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','6','".$last_type_am_month[5]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','7','".$last_type_am_month[6]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','8','".$last_type_am_month[7]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','9','".$last_type_am_month[8]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','10','".$last_type_am_month[9]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','11','".$last_type_am_month[10]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','12','".$last_type_am_month[11]."');";
                                                $scripts.="set_percentage('". sha1($last_type)."','".$h."','13','".$last_type_am."');";

                                                */
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','1','".$incomeTot[0]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','2','".$incomeTot[1]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','3','".$incomeTot[2]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','4','".$incomeTot[3]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','5','".$incomeTot[4]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','6','".$incomeTot[5]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','7','".$incomeTot[6]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','8','".$incomeTot[7]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','9','".$incomeTot[8]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','10','".$incomeTot[9]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','11','".$incomeTot[10]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','12','".$incomeTot[11]."');";
                                                // $scripts.="set_percentage('". sha1($last_type)."','".$h."','13','".$incomeTot[12]."');";
                                                $h=1;

                                                echo "<td></td></tr>";
                                                echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                            }
                                            ?>
                                            <?php
                                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";
                                                echo "<tr><td></td><td><b>Total Profit / Loss</b></td>";

                                            $last_type_new  =   "Total Profit / Loss";

                                            echo "<td style='text-align: right;'> <b>"."<input type='hidden' name='grid_".$h."_1_".sha1($last_type_new)."' id='grid_".$h."_1_".sha1($last_type_new)."' value='".($net_income_month[0])."'/>".number_format($net_income_month[0],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_2_".sha1($last_type_new)."' id='grid_".$h."_2_".sha1($last_type_new)."' value='".($net_income_month[1])."'/>".number_format($net_income_month[1],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_3_".sha1($last_type_new)."' id='grid_".$h."_3_".sha1($last_type_new)."' value='".($net_income_month[2])."'/>".number_format($net_income_month[2],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_4_".sha1($last_type_new)."' id='grid_".$h."_4_".sha1($last_type_new)."' value='".($net_income_month[3])."'/>".number_format($net_income_month[3],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_5_".sha1($last_type_new)."' id='grid_".$h."_5_".sha1($last_type_new)."' value='".($net_income_month[4])."'/>".number_format($net_income_month[4],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_6_".sha1($last_type_new)."' id='grid_".$h."_6_".sha1($last_type_new)."' value='".($net_income_month[5])."'/>".number_format($net_income_month[5],2)."</b></td>";
                                        
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_7_".sha1($last_type_new)."' id='grid_".$h."_7_".sha1($last_type_new)."' value='".($net_income_month[6])."'/>".number_format($net_income_month[6],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_8_".sha1($last_type_new)."' id='grid_".$h."_8_".sha1($last_type_new)."' value='".($net_income_month[7])."'/>".number_format($net_income_month[7],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_9_".sha1($last_type_new)."' id='grid_".$h."_9_".sha1($last_type_new)."' value='".($net_income_month[8])."'/>".number_format($net_income_month[8],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_10_".sha1($last_type_new)."' id='grid_".$h."_10_".sha1($last_type_new)."' value='".($net_income_month[9])."'/>".number_format($net_income_month[9],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_11_".sha1($last_type_new)."' id='grid_".$h."_11_".sha1($last_type_new)."' value='".($net_income_month[10])."'/>".number_format($net_income_month[10],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_12_".sha1($last_type_new)."' id='grid_".$h."_12_".sha1($last_type_new)."' value='".($net_income_month[11])."'/>".number_format($net_income_month[11],2)."</b></td>";
                                            
                                            echo "<td style='text-align: right;'><b>"."<input type='hidden' name='grid_".$h."_13_".sha1($last_type_new)."' id='grid_".$h."_13_".sha1($last_type_new)."' value='".($net_income)."'/>".number_format($net_income,2)."</b></td>";
                                            

                                            
                                            echo "<td></td></tr>";
                                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr> ";

                                            $h++;/*
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','1','".$net_income_month[0]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','2','".$net_income_month[1]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','3','".$net_income_month[2]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','4','".$net_income_month[3]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','5','".$net_income_month[4]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','6','".$net_income_month[5]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','7','".$net_income_month[6]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','8','".$net_income_month[7]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','9','".$net_income_month[8]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','10','".$net_income_month[9]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','11','".$net_income_month[10]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','12','".$net_income_month[11]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','13','".$net_income."');";
                                            */
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','1','".$incomeTot[0]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','2','".$incomeTot[1]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','3','".$incomeTot[2]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','4','".$incomeTot[3]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','5','".$incomeTot[4]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','6','".$incomeTot[5]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','7','".$incomeTot[6]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','8','".$incomeTot[7]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','9','".$incomeTot[8]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','10','".$incomeTot[9]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','11','".$incomeTot[10]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','12','".$incomeTot[11]."');";
                                            $scripts.="set_percentage('". sha1($last_type_new)."','".$h."','13','".$incomeTot[12]."');";

                                            $h=1;
                                            ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>
                            
                        </div>

                    </div>

                    <?php ?>

                </div><!-- /.box -->
            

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
    // $("#div_pnl").freezeTable({
    // 'columnNum': 2
    // });

    // $('table').columntoggle();

    var from = $('#selFromMonth').val();
     var to = $('#selToMonth').val();
     
     for(var x=2;x<14;x++){
         if(from > to){

         }else{
            if(x < from || x > to){ 
                var num = x*2; 
                console.log(x+' '+num); 
                $('#example1 th:nth-child('+num+')').hide();
                $("#example1 th:nth-child("+num+")").addClass('remove'); 
                $('#example1 th:nth-child('+(num+1)+')').hide(); 
                $("#example1 th:nth-child("+(num+1)+")").addClass('remove'); 
                $('#example1 td:nth-child('+num+')').hide(); 
                $("#example1 td:nth-child("+num+")").addClass('remove'); 
                $('#example1 td:nth-child('+(num+1)+')').hide(); 
                $("#example1 td:nth-child("+(num+1)+")").addClass('remove'); 
            } 
        }
    }

    // var jan = $('#monJan').val();
    // var feb = $('#monFeb').val();
    // var mar = $('#monMar').val();
    // var apr = $('#monApr').val();
    // var may = $('#monMay').val();
    // var jun = $('#monJun').val();
    // var jul = $('#monJul').val();
    // var aug = $('#monAug').val();
    // var sep = $('#monSep').val();
    // var oct = $('#monOct').val();
    // var nov = $('#monNov').val();
    // var dec = $('#monDec').val();

    
    // console.log(feb);
    // if (jan == '0.00') {
    //     // console.log('zero');
    //     $('#example1 th:nth-child('+3+')').hide();
    //     $("#example1 th:nth-child("+3+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(3+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(3+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+3+')').hide(); 
    //     $("#example1 td:nth-child("+3+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(3+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(3+1)+")").addClass('remove'); 
    // }
    //  if(feb == '0.00'){
    //     $('#example1 th:nth-child('+4+')').hide();
    //     $("#example1 th:nth-child("+4+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(4+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(4+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+4+')').hide(); 
    //     $("#example1 td:nth-child("+4+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(4+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(4+1)+")").addClass('remove'); 
    // }
    //  if(mar == '0.00'){
    //     $('#example1 th:nth-child('+5+')').hide();
    //     $("#example1 th:nth-child("+5+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(5+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(5+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+5+')').hide(); 
    //     $("#example1 td:nth-child("+5+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(5+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(5+1)+")").addClass('remove'); 
    // }
    //  if(apr == '0.00'){
    //     $('#example1 th:nth-child('+6+')').hide();
    //     $("#example1 th:nth-child("+6+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(6+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(6+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+6+')').hide(); 
    //     $("#example1 td:nth-child("+6+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(6+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(6+1)+")").addClass('remove'); 
    // }
    //  if(may == '0.00'){
    //     $('#example1 th:nth-child('+7+')').hide();
    //     $("#example1 th:nth-child("+7+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(7+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(7+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+7+')').hide(); 
    //     $("#example1 td:nth-child("+7+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(7+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(7+1)+")").addClass('remove'); 
    // }
    //  if(jun == '0.00'){
    //     $('#example1 th:nth-child('+8+')').hide();
    //     $("#example1 th:nth-child("+8+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(8+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(8+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+8+')').hide(); 
    //     $("#example1 td:nth-child("+8+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(8+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(8+1)+")").addClass('remove'); 
    // }
    //  if(jul == '0.00'){
    //     $('#example1 th:nth-child('+9+')').hide();
    //     $("#example1 th:nth-child("+9+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(9+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(9+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+9+')').hide(); 
    //     $("#example1 td:nth-child("+9+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(9+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(9+1)+")").addClass('remove'); 
    // }
    //  if(aug == '0.00'){
    //     $('#example1 th:nth-child('+10+')').hide();
    //     $("#example1 th:nth-child("+10+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(10+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(10+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+10+')').hide(); 
    //     $("#example1 td:nth-child("+10+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(10+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(10+1)+")").addClass('remove'); 
    // }
    //  if(sep == '0.00'){
    //     $('#example1 th:nth-child('+11+')').hide();
    //     $("#example1 th:nth-child("+11+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(11+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(11+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+11+')').hide(); 
    //     $("#example1 td:nth-child("+11+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(11+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(11+1)+")").addClass('remove'); 
    // }
    //  if(oct == '0.00'){
    //     $('#example1 th:nth-child('+12+')').hide();
    //     $("#example1 th:nth-child("+12+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(12+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(12+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+12+')').hide(); 
    //     $("#example1 td:nth-child("+12+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(12+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(12+1)+")").addClass('remove'); 
    // }
    //  if(nov == '0.00'){
    //     $('#example1 th:nth-child('+13+')').hide();
    //     $("#example1 th:nth-child("+13+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(13+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(13+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+13+')').hide(); 
    //     $("#example1 td:nth-child("+13+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(13+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(13+1)+")").addClass('remove'); 
    // }
    //  if(dec == '0.00'){
    //     $('#example1 th:nth-child('+14+')').hide();
    //     $("#example1 th:nth-child("+14+")").addClass('remove'); 
    //     $('#example1 th:nth-child('+(14+1)+')').hide(); 
    //     $("#example1 th:nth-child("+(14+1)+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+14+')').hide(); 
    //     $("#example1 td:nth-child("+14+")").addClass('remove'); 
    //     $('#example1 td:nth-child('+(14+1)+')').hide(); 
    //     $("#example1 td:nth-child("+(14+1)+")").addClass('remove'); 
    // }

});
</script>
<script>
    $(document).ready(function() {

        $("#example1 tr th:last-child").addClass('remove');
        $("#example1 tr td:last-child").addClass('remove');
        $(".tableFloatingHeader").addClass('remove');
  

        <?php echo $scripts;?>
} );

    function set_percentage(vall,h,zz,am) {
        for(var i = 1;i<=h;i++){

            var old_am  =   $("#grid_"+i+"_"+zz+"_"+vall).val();
            old_am      =   parseFloat(old_am);

            if(isNaN(old_am)){old_am=0;}

            var new_am  =   parseFloat(am);
            if(isNaN(old_am)){old_am=0;}
            if(new_am==0){new_am=1;}

            var perc    =   accounting.formatNumber((old_am/new_am)*100,2,"");

            $("#per_"+i+"_"+zz+"_"+vall).css("text-align","right");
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

<script src="<?php echo base_url('assets/js/jquery.stickytableheaders.js');?>"></script>

<script>
    $("table").stickyTableHeaders();
</script>

<div id="notificationModal_2" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Notification</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <p>Your last postion date is <?php   echo $this->lastpostingDate[0]->date;?>. Therefore your Report Generate to till <?php echo $this->lastpostingDate[0]->date;?>. Do you want consider after posting date transactions? </p>
            </div>
            <div class="modal-footer">
                <center>
                    <button onclick="$('#show_given_date_data').val('T');$('#submit').trigger('click');" data-dismiss="modal" class="btn btn-success">OK</button>
                    <button onclick="$('#show_given_date_data').val('F');$('#submit').trigger('click');" data-dismiss="modal" class="btn btn-danger">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>
