<!-- Content Wrapper. Contains page content -->
<style>
	.checkb input[type="checkbox"] { display: none; }

	.checkb input[type="checkbox"] + label {
		display: block;
		position: relative;
		padding-left: 35px;
		margin-bottom: 20px;
		font: 14px/20px 'Open Sans', Arial, sans-serif;
		color: #ddd;
		cursor: pointer;
		-webkit-user-select: none;
		-moz-user-select: none;
		-ms-user-select: none;
	}

	.checkb input[type="checkbox"] + label:last-child { margin-bottom: 0; }

	.checkb input[type="checkbox"] + label:before {
		content: '';
		display: block;
		width: 20px;
		height: 20px;
		border: 1px solid #6cc0e5;
		position: absolute;
		left: 0;
		top: 0;
		opacity: .6;
		-webkit-transition: all .12s, border-color .08s;
		transition: all .12s, border-color .08s;
	}

	.checkb input[type="checkbox"]:checked + label:before {
		width: 10px;
		top: -5px;
		left: 5px;
		border-radius: 0;
		opacity: 1;
		border-top-color: transparent;
		border-left-color: transparent;
		-webkit-transform: rotate(45deg);
		transform: rotate(45deg);
	}

	.dt-button{
		display:none !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__arrow b{
		margin-top: 4px;
	}
	.select2-container--default .select2-selection--single
	{
		border: 1px solid rgba(0,0,0,0.2);
		border-radius: 4px;
		height: 34px;
		padding-top: 6px;
		padding-left: 1px;

	}
	span.select2.select2-container.select2-container--default {
		width: 100% !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__arrow{
		top: -2px
	}
	.form-group-sm .form-control, .form-group .form-control, .form-control {
		padding: 6px !important;
		border-radius: 4px !important;
		height: 34px;
	}
	@media (min-width: 992px) {
		.col-sm-2
		{
			width: 14.28571428571429%;
			padding: 0px 3px 0px 0px;
			*width: 14.28571428571429%;
		} 
	}	
    .btn{
        margin-left:3px !important;
    }
</style>

<div class="content-wrapper">
    <script>
    	 window.onload = function () {
            // $('#notificationModal').modal('show');
            // $('#notificationModal_2').modal('show');
        }
        function change_datePickers(){
            var value = $('#dates').val();
            var from, to;
            var today = new Date();

            var dd = today.getDate();
            if(dd<10) dd= '0'+dd;

            var mm = today.getMonth()+1;
            var yyyy = today.getFullYear();

            today_date = yyyy+'-'+mm+'-'+dd;
            if(value === "All"){
                from = "1900-01-01";
                to = today_date;
            }
            if(value === "Today"){
                from = today_date;
                to = today_date;
            }
            if(value === "This Month"){
                from = yyyy+'-'+mm+'-01';
                var last_day = new Date(yyyy, mm, 0).getDate();
                to = yyyy+'-'+(mm)+'-'+last_day;
            }
            if(value === "This Week"){
                var day = today.getDay();

                var diff = today.getDate() - day;

                var x = new Date(today.setDate(diff));

                from = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                to = today_date;
            }
            if(value === "Last Week"){

                var day = today.getDay();
                var day2 = day + 7;
                day += 1;

                var diff = today.getDate() - day;
                var diff2 = today.getDate() - day2;
                var x = new Date(today.setDate(diff));
                today = new Date();
                var x2 = new Date(today.setDate(diff2));
                from = x2.getFullYear()+ '-' + (x2.getMonth() + 1) + '-' + x2.getDate();
                to = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
            }
            if(value === "Last Month"){
                if(mm === 1){
                    var temp_mm = 12;
                    var temp_yy  = yyyy-1;
                } else {
                    var temp_mm = mm -1;
                    var temp_yy  = yyyy;
                }
                from = temp_yy+'-'+ temp_mm +'-01';
                var last_day = new Date(temp_yy, temp_mm, 0).getDate();
                to = temp_yy+'-'+ temp_mm +'-'+last_day;
            }

            if(value === "This Financial Year"){
                var d2 = new Date( yyyy +'-04-01');
                if(today.getTime() <= d2.getTime()){
                    from = (yyyy-1)+'-04-01';
                    to =  yyyy +'-03-31';
                } else {
                    from = yyyy+'-04-01';
                    to = (yyyy+1)+'-03-31';
                }

            }

            if(value === "Last Financial Year"){
                var d2 = new Date( yyyy +'-04-01');
                if(today.getTime() <= d2.getTime()){
                    from = (yyyy-2)+'-04-01';
                    to =  (yyyy-1) +'-03-31';
                } else {
                    from = (yyyy-1)+'-04-01';
                    to = (yyyy)+'-03-31';
                }

            }
            $('#date').val(to);

            $('#date').datepicker('setDate', $('#date').val());
//                                                 $('#to').datepicker('setDate', $('#to').val());
        }
    </script>
    <!-- Content Header (Page header) JE -->
    <form class="form-horizontal" action="<?php echo base_url('customize/BalanceSheet_con/submitBalanceSheetReport'); ?>" method="post">

    <section class="content-header" style="padding-top:10px;">

        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1" ><i class="fa  fa-list -alt fa-fw"></i>
                 Customize  Balance Sheet  <?php
                $siteorclass = $this->input->post("filter");
                if ($siteorclass == "Site") {
                    echo "By Site";
                }
                if ($siteorclass == "Class") {
                    echo "By Class";
                }
                ?>
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-md-6 pull-right no-padding" style="text-align: right">

            
            <button type="reset"  class="btn btn-warning pull-right "><i class="fa fa-arrow-circle-up"></i> Reset</button>
            
            <!-- <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right " ><i class="fa fa-print"></i> Print</button> -->
            <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="3"
                data-table-export-name="Customize Balance Sheet From  "
                data-table-export-heading="Customize Balance Sheet<br>"
                value="create_report" name="create_report" class="pdf-export btn bg-purple  pull-right"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
            <button type="button"  data-table="table_report" data-table-cols="3"
                data-table-export-name="Customize Balance Sheet From  "
                data-table-export-heading="Customize Balance Sheet<br>  "
                value="create_excel" name="create_excel" class="excel-export btn bg-olive  pull-right"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            <button type="submit" value="view_report" name="view_report" id="view_report" class="btn btn-info pull-right hidden "><i class="fa fa-list "></i> View Report</button>
            <button type="button" onclick="$('#notificationModal_2').modal('show');"  class="btn btn-info "><i class="fa fa-list "></i> View Report</button>    
        </div>

    </section>

    <div class="clearfix"></div>             

    <!-- Main content -->
    <section class="content" style="padding-top:10px;">

        <!-- Default box -->
        <div class="">
<!--            <div class="box-header with-border">-->
<!--                <h5 class=" box-title col-sm-11">-->
<!--                    --><?php
//                    $success_msg = $this->session->flashdata('success_msg');
//                    if (!empty($success_msg)) {
//                        ?>
<!--                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">-->
<!--                            <i class="fa fa-thumbs-o-up fa-fw"></i>-->
<!--                            --><?php //echo $this->session->flashdata('success_msg'); ?>
<!--                        </div>-->
<!--                        --><?php
//                        $this->session->set_flashdata("success_msg", "");
//                    }
//                    ?>
<!--                    --><?php
//                    $error_msg = $this->session->flashdata('error_msg');
//                    if (!empty($error_msg)) {
//                        ?>
<!--                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">-->
<!--                            <i class="fa fa-thumbs-o-down fa-fw"></i>-->
<!--                            --><?php //echo $this->session->flashdata('error_msg'); ?>
<!--                        </div>-->
<!--                        --><?php
//                        $this->session->set_flashdata("error_msg", "");
//                    }
//                    ?>

<!--                    <br>-->
<!--                </h5>-->
<!--                <div class="box-tools pull-right">-->
<!--                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="box-body well">-->
                <!--***********************Start creating your amazing application!**********************-->
                <div class="">
                    <div class="">
                        <!--<h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <div class="panel panel-primary">

                        <div class="panel-body" style="padding:10px 15px 0 15px;">
                                <!-- <form class="form-horizontal" action="--><?php //echo base_url('Report/submitBalanceSheetReport'); ?><!--" method="post">-->
                                <div class="">

                                <input type="hidden" name="show_given_date_data" id="show_given_date_data" value="F">
                                <input type="hidden" name="last_posted_date" id="last_posted_date" value="<?php  echo $this->lastpostingDate[0]->date;?>">

								<div class="col-sm-2">
										<div class="form-group">
                                            <label for="dates" class="col-sm-12 ">Dates:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-12">
                                            <select name="dates"  id="dates" class="form-control required" onchange="change_datePickers();">
                                                <option value="All" <?php if($dates == 'All' ) {echo 'selected';} ?> >All</option>
                                                <option value="Today" <?php if($dates == 'Today' ) {echo 'selected';} ?> >Today</option>
                                                <option value="This Month" <?php if($dates == 'This Month' ) {echo 'selected';} ?> >This Month</option>
                                                <option value="Last Week" <?php if($dates == 'Last Week' ) { echo 'selected'; }?> >Last Week</option>
                                                <option value="Last Month" <?php if($dates == 'Last Month' ) {echo 'selected'; }?> >Last Month</option>
                                                <option value="This Financial Year" <?php if($dates == 'This Financial Year' ) {echo 'selected';} ?> >This Financial Year</option>
                                                <option value="Last Financial Year" <?php if($dates == 'Last Financial Year' ) {echo 'selected';} ?> >Last Financial Year</option>
                                            </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
									</div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="date" class="col-sm-12"> Date: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-12">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required  " value="<?php echo $date; ?>"data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                                                    <div class="input-group-addon hidden">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('date'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 hide">
                                        <div class="form-group">
                                            <label for="date" class="col-sm-4 control-label"> Filter: &nbsp;
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <select class="form-control" name="filter" id="filter" onchange="loadSite_class()">
                                                        <option value="">All</option>
                                                        <option value="Site">Site</option>
                                                        <option value="Class">Class</option>
                                                    </select>
                                                    <?php echo form_error('date'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2 pull-right">
                                        <label for="to" class="col-sm-12" style="padding:0"> Search:&nbsp;</label>
                                        <input class="col-sm-12 form-control" type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for names..">
                                    </div>

                                    <!-- <hr/> -->

                                    <script>
                                        $(document).ready(function () {
                                            //   loadSite_class();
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
                                                        //alert(data);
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

                                    <div class="col-sm-4 hide">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-3 control-label"> Site/Class:&nbsp;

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
                                                        ?><?php echo $list->name; ?></option>
                                                                 <?php
                                                             }
                                                             ?>

                                                </select>
                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    <!-- </div>
                    <div class=""> -->
                        <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
                            
                            <div class="" style="">
                                <table id="table_report" style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered" id="tbl1">
                                    <thead>
 
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
//                                        $hasOtherIncome = false;
                                        $subNameLastAmount = 0;
                                        $subNameFirstAmount = 0;
                                        $typeAmount = 0;
//                                        $reportTotal = 0;

                                        $total_other_current_assets = 0;
                                        $total_accounts_receviable = 0;
                                        $total_bank = 0;
                                        $total_accounts_payable = 0;
                                        $total_equity = 0;
                                        $total_other_current_liabality = 0;
                                        $total_assets = 0;
                                        $total_fixed_asset = 0;
                                        $total_long_term_liabality = 0;
                                        //print_r($net_income_site);
//                                        $netProfit = 0;
//                                        $grossProfit = 0;
//                                        $otheIncomeAmount = 0;
//                                        $otheExpenceAmount = 0;

                                        $type = '';
                                        $previousType = '';
                                        $SubNameFirst = '';
                                        $subNameLast = '';
                                        $count = count($table_data);
                                        $previousType = '';
                                        foreach ($allsite as $site) {

                                            foreach ($table_data2 as $row) {

                                                if ($row->site == $site->siteName) {

                                                    if ($row->accounttype == "Account Payable" || $row->accounttype == "Equity" || $row->accounttype == "Other Current Liability" || $row->accounttype == "Long Term Liability") {
                                                        $row->other1 = $row->other1 * (-1);
                                                    }
                                                }
                                            }
                                            foreach ($net_income_site as $ni) {
                                                if ($ni->site == $site->siteName) {
                                                    $net_income2[$site->siteName] == 0;

                                                    if ($ni->other2 == '1') {
                                                        $net_income2[$site->siteName]+=$ni->other1 * (-1);
                                                    } else {
                                                        $net_income2[$site->siteName]-=$ni->other1;
                                                    }
                                                }
                                            }

                                            foreach ($retaining_earnings_site as $ni) {
                                                if ($ni->site == $site->siteName) {
                                                    $retaining_earnings2[$site->siteName] == 0;

                                                    if ($ni->other2 == '1') {
                                                        $retaining_earnings2[$site->siteName]+=$ni->other1 * (-1);
                                                    } else {
                                                        $retaining_earnings2[$site->siteName]-=$ni->other1;
                                                    }
                                                }
                                            }
                                        }

                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {
//                                                if ($t_data->accounttype != "Cost of Goods Sold" && $t_data->accounttype != "Expencse" ){
                                                $one_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                                $subNameLastAmount = $t_data->other1;
                                                $type = $t_data->accounttype;
                                                $number = $t_data->acc_no;
                                                $SubNameFirst = $t_data->Sub1;
                                                $subNameLast = $t_data->accountName;
                                                $subName = $t_data->subName;
                                                $account_num =$t_data->acc_no;

                                                if($subNameLast=="Retained Earnings"){

                                                    $retaining_earnings +=  $subNameLastAmount* (-1);
                                                    //$type   =   NULL;
                                                    $t_data->other1="";
                                                    $subNameLastAmount="";

                                                }


                                                $i++;

//                                                    echo $count .' - '.$i;
//                                                    exit('sdfsfsdfsfsdfsfdsfsdfsdfsdf');
//                                                    if ($type == "Cost of Goods Sold" || $type == "Expencse" ){
//                                                        continue;
//                                                    }

                                                if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability" || $type == "Long Term Liability") {
                                                    // to get real Value Its Mines  Making Plus Value
                                                    $subNameLastAmount = $subNameLastAmount * -1;
                                                }

                                                if ($i == 1) {  // Only For the First Row
                                                    ?>
                                                    <tr>
                                                        <td style="width: 88px;"><?php echo $account_num; ?></td>
                                                        <td><b><?php echo $type; ?></b></td>
                                                        <?php
                                                        foreach ($allsite as $site) {
                                                            $typeAmount2[$site->siteName] = 0;
                                                            echo '<td><b>' . htmlentities($site->siteName) . '</b></td>';
                                                        }
                                                        ?>
                                                        <td></td>
                                                        <td style="text-align: center"><b>Action</b></td>
                                                    </tr>
                                                    <?php
                                                }// end of first row
                                                // for other rows
                                                if ($i > 1) {
                                                    $previousType = $table_data[($i - 2)]->accounttype;
                                                }
                                                //                                                echo '$previousType='.($i-1).' '.$previousType;
                                                if (($previousType == $type) || ($i == 1)) {
                                                    if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                                                        if($subNameLastAmount<>0){
                                                        ?>
                                                        <tr>
                                                            <td style="width: 88px;"> <?php echo $account_num; ?></td>
                                                            <td> <?php echo $one_tab . $subNameLast; ?></td>


                                                            <?php
                                                            foreach ($allsite as $site) {
                                                                $valOutput = 0;
                                                                foreach ($table_data2 as $row) {

                                                                    if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                                        $valOutput = $row->other1;
                                                                    }
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                                <?php
                                                            }
                                                            ?>
                                                            <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                            <td class="text-blue text-center remove">
                                                                <form action="<?php if($show_given_date_data!="T"){ echo base_url('Transactionbyacc/submitLedgerReport_new'); }else{ echo base_url('Transactionbyacc/submitLedgerReport'); } ?>"
                                                                      method="post" target="_blank">
                                                                    <input type="hidden" name="view_report"
                                                                           value="view_report">
                                                                    <input type="hidden" name="dates" value="All">
                                                                    <input type="hidden" name="from" value="1900-01-01">
                                                                    <input type="hidden" name="to"
                                                                           value="<?php echo $date; ?>">
                                                                    <input type="hidden" name="filter"
                                                                           value="<?php echo $subName; ?>">
                                                                    <button type="submit"
                                                                            class="btn btn-link fa fa-hand-o-up"></button>
                                                                </form>
                                                            </td>
                                                        </tr>


                                                        <?php

                                                    }
                                                    } else {
                                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                            ?>
                                                            <tr>
                                                                <td style="width: 88px;"> </td>
                                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                                <td></td>
                                                                <td></td>
                                                            </tr>
                                                        <?php } if($subNameLastAmount<>0) { ?>
                                                            <tr>
                                                                <td style="width: 88px;"> <?php echo $account_num; ?></td>
                                                                <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                                <?php
                                                                foreach ($allsite as $site) {
                                                                    $valOutput = 0;
                                                                    foreach ($table_data2 as $row) {

                                                                        if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                                            $valOutput = $row->other1;
                                                                        }
                                                                    }
                                                                    ?>
                                                                    <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                                    <?php
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                <td class="text-blue text-center remove">
                                                                    <form action="<?php if($show_given_date_data!="T"){ echo base_url('Transactionbyacc/submitLedgerReport_new'); }else{ echo base_url('Transactionbyacc/submitLedgerReport'); } ?>"
                                                                          method="post" target="_blank">
                                                                        <input type="hidden" name="view_report"
                                                                               value="view_report">
                                                                        <input type="hidden" name="dates" value="All">
                                                                        <input type="hidden" name="from"
                                                                               value="1900-01-01">
                                                                        <input type="hidden" name="to"
                                                                               value="<?php echo $date; ?>">
                                                                        <!--<input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >-->
                                                                        <input type="hidden" name="filter"
                                                                               value="<?php echo $subName; ?>">
                                                                        <button type="submit"
                                                                                class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        $subNameFirstAmount += $subNameLastAmount;

                                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                            ?>
                                                            <tr>
                                                            <td style="width: 88px;"></td>
                                                                <td><b><?php echo $one_tab . 'Totals ' . $SubNameFirst; ?></b></td>

                                                                <?php
                                                                foreach ($allsite as $site) {
                                                                    $valOutput = 0;
                                                                    foreach ($table_data2 as $row) {

                                                                        if ($row->site == $site->siteName AND $row->Sub1 == $SubNameFirst) {
                                                                            $valOutput+=$row->other1;
                                                                            $typeAmount2[$site->siteName]+=$row->other1;
                                                                        }
                                                                    }
                                                                    ?>
                                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                                    <?php
                                                                }
                                                                ?>


                                                                <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                                                <td class="remove"></td>
                                                            </tr>
                                                            <?php
                                                            $subNameFirstAmount = 0;
                                                        }
                                                    }
                                                    $typeAmount += $subNameLastAmount;
                                                } else { // if new type
                                                    if (($previousType == "Equity")) {
                                                        $typeAmount += $net_income + $retaining_earnings;
                                                        ?>

                                                        <tr>
                                                        <td></td>
                                                            <td><?php echo $one_tab . 'Net Income  '; ?></td>

                                                            <?php
                                                            foreach ($allsite as $site) {
                                                                $valOutput = $net_income2[$site->siteName];
                                                                $typeAmount2[$site->siteName]+=$net_income2[$site->siteName];
                                                                ?>
                                                                <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                                <?php
                                                            }
                                                            ?>


                                                            <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                            <td class="remove"></td>


                                                        </tr>
                                                        <tr>
                                                        <td></td>
                                                            <td><?php echo $one_tab . 'Retained Earnings '; ?></td>
                                                            <?php
                                                            foreach ($allsite as $site) {
                                                                $valOutput = $retaining_earnings2[$site->siteName];
                                                                $typeAmount2[$site->siteName]+=$retaining_earnings2[$site->siteName];
                                                                ?>
                                                                <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                                <?php
                                                            }
                                                            ?>


                                                            <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>

                                                            <td class="text-blue text-center remove">
                                                                <form action="<?php if($show_given_date_data!="T"){ echo base_url('Transactionbyacc/submitLedgerReport_new'); }else{ echo base_url('Transactionbyacc/submitLedgerReport'); } ?>"
                                                                      method="post" target="_blank">
                                                                    <input type="hidden" name="view_report"
                                                                           value="view_report">
                                                                    <input type="hidden" name="dates" value="All">
                                                                    <input type="hidden" name="from"
                                                                           value="1900-01-01">
                                                                    <input type="hidden" name="to"
                                                                           value="<?php echo $date; ?>">
                                                                    <input type="hidden" name="filter"
                                                                           value="Retained Earnings">
                                                                    <button type="submit"
                                                                            class="btn btn-link fa fa-hand-o-up"></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>


                                                    <tr>
                                                    <td style="width: 88px;"> </td>
                                                        <td><b><?php echo 'Total ' . $previousType; ?></b></td>

                                                        <?php
                                                        foreach ($allsite as $site) {
                                                            $valOutput = 0;
                                                            foreach ($table_data2 as $row) {

                                                                if ($row->site == $site->siteName AND $row->accounttype == $previousType) {
                                                                    $valOutput+=$row->other1;
                                                                }
                                                            }
                                                            ?>
                                                            <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                            <?php
                                                            if ($previousType == 'Fixed Asset') {
                                                                $total_fixed_asset2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($previousType == 'Other Current Asset') {
                                                                $total_other_current_assets2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($previousType == 'Other Asset') {
                                                                $total_other_assets2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($previousType == 'Account Receivable') {
                                                                $total_accounts_receviable2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($previousType == 'Bank') {
                                                                $total_bank2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($previousType == 'Equity') {
                                                                $total_equity2[$site->siteName] = $valOutput;
//                                                            $total_equity = $typeAmount + $net_income + $retaining_earnings; // chnged on: 2016-04-23
                                                            }
                                                            if ($previousType == 'Account Payable') {
                                                                $total_accounts_payable2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($previousType == 'Other Current Liability') {
                                                                $total_other_current_liabality2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($previousType == 'Long Term Liability') {
                                                                $total_long_term_liabality2[$site->siteName] = $valOutput;
                                                            }
                                                            $typeAmount2[$site->siteName] = 0;
                                                        }
                                                        ?>

                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                        <td class="remove"></td>
                                                    </tr>
                                                    <?php
                                                    if ($previousType == 'Fixed Asset') {
                                                        $total_fixed_asset = $typeAmount;
                                                    }
                                                    if ($previousType == 'Other Current Asset') {
                                                        $total_other_current_assets = $typeAmount;
                                                    }

                                                    if ($previousType == 'Other Asset') {
                                                        $total_other_assets = $typeAmount;
                                                    }
                                                    if ($previousType == 'Account Receivable') {
                                                        $total_accounts_receviable = $typeAmount;
                                                    }
                                                    if ($previousType == 'Bank') {
                                                        $total_bank = $typeAmount;
                                                    }
                                                    if ($previousType == 'Equity') {
                                                        $total_equity = $typeAmount; // chnged on: 2016-04-23
//                                                            $total_equity = $typeAmount + $net_income + $retaining_earnings; // chnged on: 2016-04-23
                                                    }
                                                    if ($previousType == 'Account Payable') {
                                                        $total_accounts_payable = $typeAmount;
                                                    }
                                                    if ($previousType == 'Other Current Liability') {
                                                        $total_other_current_liabality = $typeAmount;
                                                    }
                                                    if ($previousType == 'Long Term Liability') {
                                                        $total_long_term_liabality = $typeAmount;
                                                    }

                                                    $typeAmount = 0;

                                                    if (
                                                            ($previousType == "Fixed Asset" && $type == "Equity") || ($previousType == "Fixed Asset" && $type == "Account Payable") || ($previousType == "Fixed Asset" && $type == "Other Current Liability") || ($previousType == "Fixed Asset" && $type == "Long Term Liability") || ($previousType == "Other Current Asset" && $type == "Equity") || ($previousType == "Other Current Asset" && $type == "Account Payable") || ($previousType == "Other Current Asset" && $type == "Other Current Liability") || ($previousType == "Other Current Asset" && $type == "Long Term Liability") || ($previousType == "Account Receivable" && $type == "Equity") || ($previousType == "Account Receivable" && $type == "Account Payable") || ($previousType == "Account Receivable" && $type == "Other Current Liability") || ($previousType == "Account Receivable" && $type == "Long Term Liability") || ($previousType == "Bank" && $type == "Equity") || ($previousType == "Bank" && $type == "Account Payable") || ($previousType == "Bank" && $type == "Other Current Liability") || ($previousType == "Bank" && $type == "Long Term Liability") || ($count == $i && $type == "Fixed Asset") || ($count == $i && $type == "Other Current Asset") || ($count == $i && $type == "Account Receivable") || ($count == $i && $type == "Bank")
//                                                                || ($count == $i )
//                                                                || ($previousType == "Bank" && $type == "Long Term Liability")
//                                                                || ($previousType == "Other Current Asset" && $type == "Account Payable")
//                                                                || ($previousType == "Account Receivable" && $type == "Account Payable")
//                                                                || ($previousType == "Bank" && $type == "Account Payable")
//                                                                || ($previousType == "Other Current Asset" && $type == "Other Current Liability")
//                                                                || ($previousType == "Account Receivable" && $type == "Other Current Liabilitye")
//                                                                || ($previousType == "Bank" && $type == "Other Current Liability")
                                                    ) {
//                                                            exit('sdfsf');
                                                        ?>

                                                        <tr>
                                                            <td colspan="3"></td>
                                                            <td class="remove"></td>
                                                        </tr>
                                                        <tr>
                                                        <td style="width: 88px;"></td>
                                                            <?php $total_assets = $total_other_current_assets + $total_other_assets + $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                                            <td><b><?php echo 'Total Assests '; ?></b></td>

                                                            <?php
                                                            foreach ($allsite as $site) {
                                                                $valOutput = 0;

                                                                $valOutput = $total_other_current_assets2[$site->siteName] + $total_other_assets2[$site->siteName] + $total_accounts_receviable2[$site->siteName] + $total_bank2[$site->siteName] + $total_fixed_asset2[$site->siteName];
                                                                ?>
                                                                <td style="text-align: right"><b><u><?php echo number_format($valOutput, '2', '.', ','); ?></u></b></td>
                                                                <?php
                                                            }
                                                            ?>

                                                            <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                                            <td class="remove"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3"></td>
                                                            <td class="remove"></td>
                                                        </tr>
                                                        <?php
                                                        //if not equity add it as a first name
                                                        if (($is_equity_exists !== "true")) {
                                                            $typeAmount = 0;
                                                            $typeAmount += $net_income + $retaining_earnings;
                                                            $total_equity = $typeAmount;
                                                            //
                                                            ?>
                                                            <tr>
                                                            <td style="width: 88px;"></td>
                                                                <td><b> Equity  </b></td>
                                                                <td></td>
                                                                <td class="remove"></td>
                                                            </tr>
                                                            <tr>
                                                            <td></td>
                                                                <td><?php echo $one_tab . 'Net Income '; ?></td>

                                                                <?php
                                                                foreach ($allsite as $site) {
                                                                    $typeAmount2[$site->siteName] = 0;

                                                                    $valOutput = $net_income2[$site->siteName];
                                                                    $typeAmount2[$site->siteName]+=$net_income2[$site->siteName];
                                                                    ?>
                                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                                    <?php
                                                                }
                                                                ?>

                                                                <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                                <td class="remove"></td>
                                                            </tr>
                                                            <tr>
                                                            <td></td>
                                                                <td><?php echo $one_tab . 'Retained Earnings '; ?></td>

                                                                <?php
                                                                foreach ($allsite as $site) {


                                                                    $valOutput = $retaining_earnings2[$site->siteName];
                                                                    $typeAmount2[$site->siteName]+=$retaining_earnings2[$site->siteName];
                                                                    ?>
                                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>

                                                                    <td class="text-blue text-center remove">
                                                                        <form action="<?php if($show_given_date_data!="T"){ echo base_url('Transactionbyacc/submitLedgerReport_new'); }else{ echo base_url('Transactionbyacc/submitLedgerReport'); } ?>"
                                                                              method="post" target="_blank">
                                                                            <input type="hidden" name="view_report"
                                                                                   value="view_report">
                                                                            <input type="hidden" name="dates" value="All">
                                                                            <input type="hidden" name="from"
                                                                                   value="1900-01-01">
                                                                            <input type="hidden" name="to"
                                                                                   value="<?php echo $date; ?>">
                                                                            <input type="hidden" name="filter"
                                                                                   value="Retained Earnings">
                                                                            <button type="submit"
                                                                                    class="btn btn-link fa fa-hand-o-up"></button>
                                                                        </form>
                                                                    </td>

                                                                    <?php
                                                                }
                                                                ?>
                                                                <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                                            </tr>
                                                            <tr>
                                                            <td style="width: 88px;"></td>
                                                                <td><b><?php echo 'Total Equity'; ?></b></td>

                                                                <?php
                                                                foreach ($allsite as $site) {


                                                                    $valOutput = $typeAmount2[$site->siteName];
                                                                    ?>
                                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                                    <?php
                                                                }
                                                                ?>

                                                                <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                                <td class="remove"></td>
                                                            </tr>
                                                            <?php
                                                            $typeAmount = 0;
                                                        }
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td colspan="3"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 88px;"> </td>
                                                        <td><b><?php echo $type; ?></b></td>
                                                        <td></td>
                                                        <td class="remove"></td>
                                                    </tr>
                                                    <?php
                                                    if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                                                        if($subNameLastAmount<>0) {
                                                        ?>
                                                        <tr>
                                                            <!--<td> <?php // echo '$pT='.($i-2).' '.$previousType.' $T= '.$type. $one_tab.$subNameLast;              ?></td>-->
                                                            <td style="width: 88px;"> <?php echo $account_num; ?></td>
                                                            <td> <?php echo $one_tab . $subNameLast; ?></td>

                                                            <?php
                                                            foreach ($allsite as $site) {
                                                                $valOutput = 0;
                                                                foreach ($table_data2 as $row) {

                                                                    if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                                        //	print_r($row);
                                                                        $valOutput+=$row->other1;
                                                                    }
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                                <?php
                                                            }
                                                            ?>

                                                            <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                            <td class="text-blue text-center remove">
                                                                <form action="<?php if($show_given_date_data!="T"){ echo base_url('Transactionbyacc/submitLedgerReport_new'); }else{ echo base_url('Transactionbyacc/submitLedgerReport'); } ?>" method="post" target="_blank">
                                                                    <input type="hidden" name="view_report" value="view_report" >
                                                                    <input type="hidden" name="dates" value="All" >
                                                                    <input type="hidden" name="from" value="1900-01-01" >
                                                                    <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                                    <input type="hidden" name="filter" value="<?php echo $subName; ?>" >
                                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }} else {   //  if it has a second subname
                                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {

                                                            ?>
                                                            <tr>
                                                                <td style="width: 88px;"><?php echo $account_num; ?></td>
                                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                                <td></td>
                                                                <td class="remove"></td>
                                                            </tr>
                                                        <?php } if($subNameLastAmount<>0) { ?>
                                                            <tr>
                                                            <td style="width: 88px;"> <?php echo $account_num; ?></td>
                                                                <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                                <?php
                                                                foreach ($allsite as $site) {
                                                                    $valOutput = 0;
                                                                    foreach ($table_data2 as $row) {

                                                                        if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                                            $valOutput = $row->other1;
                                                                            $typeAmount2[$site->siteName] += $row->other1;
                                                                        }
                                                                    }
                                                                    ?>
                                                                    <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                                    <?php
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                <td class="text-blue text-center remove">
                                                                    <form action="<?php if($show_given_date_data!="T"){ echo base_url('Transactionbyacc/submitLedgerReport_new'); }else{ echo base_url('Transactionbyacc/submitLedgerReport'); } ?>"
                                                                          method="post" target="_blank">
                                                                        <input type="hidden" name="view_report"
                                                                               value="view_report">
                                                                        <input type="hidden" name="dates" value="All">
                                                                        <input type="hidden" name="from"
                                                                               value="1900-01-01">
                                                                        <input type="hidden" name="to"
                                                                               value="<?php echo $date; ?>">
                                                                        <input type="hidden" name="filter"
                                                                               value="<?php echo $subName; ?>">
                                                                        <button type="submit"
                                                                                class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        $subNameFirstAmount += $subNameLastAmount;

                                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                            ?>
                                                            <tr>
                                                            <td style="width: 88px;"> <?php echo $account_num; ?></td>
                                                                <td><b><?php echo $one_tab . 'Totals ' . $SubNameFirst; ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                                                <td class="remove"></td>
                                                            </tr>
                                                            <?php
                                                            $subNameFirstAmount = 0;
                                                        }
                                                    }
                                                    $typeAmount += $subNameLastAmount;

                                                    continue;
                                                    //                                                    break;
                                                }
                                                ?>

                                                <?php
//                                            } // end of if
                                            } // end of for loop




                                            if ($type == 'Other Current Asset') {
                                                $total_other_current_assets = $typeAmount;
                                            }

                                            if ($previousType == 'Other Asset') {
                                                $total_other_assets = $typeAmount;
                                            }
                                            if ($type == 'Account Receivable') {
                                                $total_accounts_receviable = $typeAmount;
                                            }
                                            if ($type == 'Bank') {
                                                $total_bank = $typeAmount;
                                            }
                                            if ($type == 'Equity') {
                                                // $total_equity = $typeAmount; // changed 2016-04-23
                                                $total_equity = $typeAmount + $net_income + $retaining_earnings;
//                                                $total_equity = $typeAmount + $net_income + $retaining_earnings;
                                            }
                                            if ($type == 'Account Payable') {
                                                $total_accounts_payable = $typeAmount;
                                            }
                                            if ($type == 'Other Current Liability') {
                                                $total_other_current_liabality = $typeAmount;
                                            }
                                            if ($type == 'Long Term Liability') {
                                                $total_long_term_liabality = $typeAmount;
                                            }




//                                        $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
//                                        
                                            ?>


                                            <tr>
                                            <td></td>
                                                <td><b><?php echo 'Total ' . $type; ?></b></td>

                                                <?php
                                                //print_r($typeAmount2) ;
                                                foreach ($allsite as $site) {
                                                    $valOutput = 0;
                                                    foreach ($table_data2 as $row) {

                                                        if ($row->site == $site->siteName AND $row->accounttype == $type) {
                                                            $valOutput+=$row->other1;
                                                            $typeAmount2[$site->siteName] = 0;
                                                            $typeAmount2[$site->siteName]+=$row->other1;
                                                        }
                                                    }
                                                    ?>
                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                    <?php
                                                }
                                                ?>

                                                <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                <td class="remove"></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center" colspan="3"></td>
                                                <td class="remove"></td>
                                            </tr>

                                            <?php
                                            // if nor previous types beofre equity and this is final round
                                            if (
                                                    ($count == $i && $type == "Fixed Asset") || ($count == $i && $type == "Other Current Asset") || ($count == $i && $type == "Account Receivable") || ($count == $i && $type == "Bank")
                                            ) {
                                                ?>

                                                <tr>
                                                    <td colspan="3"></td>
                                                    <td class="remove"></td>
                                                </tr>
                                                <tr>

                                                    <?php
                                                    foreach ($allsite as $site) {

                                                        $valOutput = 0;
                                                        foreach ($table_data2 as $row) {
                                                            $typeAmount2[$site->siteName] = 0;
                                                            $valOutput = 0;
                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Asset') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_other_current_assets2[$site->siteName] = $valOutput;
                                                            }

                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Other Asset') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_other_assets2[$site->siteName] = $valOutput;
                                                            }

                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Account Receivable') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_accounts_receviable2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Bank') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_bank2[$site->siteName] = $valOutput;
                                                            }
                                                            if (($is_equity_exists !== "true")) {

                                                                $typeAmount2[$site->siteName]+=$net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                                                $total_equity2[$site->siteName] = $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                                            }
                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Equity') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_equity2[$site->siteName] = $valOutput + $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                                            }
                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Account Payable') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_accounts_payable2[$site->siteName] = $valOutput;
                                                            }
                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Liability') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_other_current_liabality2[$site->siteName] = $valOutput;
                                                            }

                                                            if ($row->site == $site->siteName AND $row->accounttype == 'Long Term Liability') {
                                                                $valOutput+=$row->other1;
                                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                                $total_long_term_liabality2[$site->siteName] = $valOutput;
                                                            }
                                                        }
                                                    }
                                                    ?>

                                                    <?php $total_assets = $total_other_current_assets + $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                                    <td></td>
                                                    <td><b><?php echo 'Total Assests '; ?></b></td>

                                                    <?php
                                                    //print_r($typeAmount2) ;
                                                    foreach ($allsite as $site) {
                                                        $valOutput = 0;

                                                        $valOutput = $total_other_current_assets2[$site->siteName] + $total_accounts_receviable2[$site->siteName] + $total_bank2[$site->siteName] + $total_fixed_asset2[$site->siteName];
                                                        ?>
                                                        <td style="text-align: right"><b><u><?php echo number_format($valOutput, '2', '.', ','); ?></u></b></td>
                                                        <?php
                                                    }
                                                    ?>

                                                    <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                                    <td class="remove"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3"></td>
                                                    <td class="remove"></td>
                                                </tr>
                                                <?php
                                                //if not equity add it as a first name   equity123
                                                if (($is_equity_exists !== "true")) {
                                                    $typeAmount = 0;
                                                    $typeAmount += $net_income + $retaining_earnings;
                                                    $total_equity = $typeAmount;
                                                    //
                                                    ?>
                                                    <tr>
                                                    <td></td>
                                                        <td><b> Equity  </b></td>
                                                        <td></td>
                                                        <td class="remove"></td>
                                                    </tr>
                                                    <tr>
                                                    <td></td>
                                                        <td><?php echo $one_tab . 'Net Income '; ?></td>
                                                        <?php
                                                        foreach ($allsite as $site) {
                                                            $typeAmount3[$site->siteName] = 0;
                                                            $valOutput = $net_income2[$site->siteName];
                                                            $typeAmount3[$site->siteName]+=$net_income2[$site->siteName];
                                                            ?>
                                                            <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                            <?php
                                                        }
                                                        ?>
                                                        <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                        <td class="remove"></td>
                                                    </tr>
                                                    <tr>
                                                    <td></td>
                                                        <td><?php echo $one_tab . 'Retained Earnings '; ?></td>

                                                        <?php
                                                        foreach ($allsite as $site) {

                                                            $valOutput = $retaining_earnings2[$site->siteName];
                                                            $typeAmount3[$site->siteName]+=$retaining_earnings2[$site->siteName];
                                                            ?>
                                                            <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>

                                                            <td class="text-blue text-center remove">
                                                                <form action="<?php if($show_given_date_data!="T"){ echo base_url('Transactionbyacc/submitLedgerReport_new'); }else{ echo base_url('Transactionbyacc/submitLedgerReport'); } ?>"
                                                                      method="post" target="_blank">
                                                                    <input type="hidden" name="view_report"
                                                                           value="view_report">
                                                                    <input type="hidden" name="dates" value="All">
                                                                    <input type="hidden" name="from"
                                                                           value="1900-01-01">
                                                                    <input type="hidden" name="to"
                                                                           value="<?php echo $date; ?>">
                                                                    <input type="hidden" name="filter"
                                                                           value="Retained Earnings">
                                                                    <button type="submit"
                                                                            class="btn btn-link fa fa-hand-o-up"></button>
                                                                </form>
                                                            </td>

                                                            <?php
                                                        }
                                                        ?>

                                                        <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                                        <td class="remove"></td>
                                                    </tr>
                                                    <tr>
                                                    <td></td>
                                                        <td><b><?php echo 'Total Equity'; ?></b></td>

                                                        <?php
                                                        foreach ($allsite as $site) {

                                                            $valOutput = $typeAmount3[$site->siteName];
                                                            ?>
                                                            <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                            <?php
                                                        }
                                                        ?>

                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                        <td class="remove"></td>
                                                    </tr>
                                                    <?php
//                                                               $typeAmount = 0;
                                                }
                                            }// end of new if
                                            $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
//                                        
                                            ?>

                                            <?php
                                            foreach ($allsite as $site) {

                                                $valOutput = 0;
                                                foreach ($table_data2 as $row) {
                                                    $typeAmount2[$site->siteName] = 0;
                                                    $valOutput = 0;
                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Asset') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_other_current_assets2[$site->siteName] = $valOutput;
                                                    }

                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Other Asset') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_other_assets2[$site->siteName] = $valOutput;
                                                    }

                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Account Receivable') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_accounts_receviable2[$site->siteName] = $valOutput;
                                                    }
                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Bank') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_bank2[$site->siteName] = $valOutput;
                                                    }
                                                    if (($is_equity_exists !== "true")) {

                                                        $typeAmount2[$site->siteName]+=$net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                                        $total_equity2[$site->siteName] = $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                                    }
                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Equity') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_equity2[$site->siteName] = $valOutput + $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                                    }
                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Account Payable') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_accounts_payable2[$site->siteName] = $valOutput;
                                                    }
                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Liability') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_other_current_liabality2[$site->siteName] = $valOutput;
                                                    }

                                                    if ($row->site == $site->siteName AND $row->accounttype == 'Long Term Liability') {
                                                        $valOutput+=$row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                        $total_long_term_liabality2[$site->siteName] = $valOutput;
                                                    }
                                                }
                                            }
                                            ?>

                                            <tr>
                                            <td></td>
                                                <td styles="text-align: center"><b>Total Equity and Liability</b></td>

                                                <?php
                                                foreach ($allsite as $site) {
                                                    $valOutput = 0;
                                                    $valOutput = $total_equity2[$site->siteName] + $total_accounts_payable2[$site->siteName] + $total_other_current_liabality2[$site->siteName] + $total_long_term_liabality2[$site->siteName];
                                                    ?>
                                                    <td style="text-align: right"><b><u><?php echo number_format($valOutput, '2', '.', ','); ?></u></b></td>
                                                    <?php
                                                }
                                                ?>


                                                <td style="text-align: right" ><b><u><?php echo number_format($total_equivity_and_liability, '2', '.', ','); ?></u></b></td>
                                                <td class="remove"></td>
                                            </tr>
                                        <?php }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div><!-- /.box -->
                <!-- /.box -->

                <!--*************************end of creating your amazing application!********************-->
            <!--</div>--> <!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
<!--</form>-->
</div> <!-- /.content-wrapper -->


<script>
    function myFunction() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("myInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("tbl1");
        tr = table.getElementsByTagName("tr");
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[0];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
</script>

<script>
    $(document).ready(function () {
      $('#table_report tbody tr td:last-child').addClass('remove');
      $('#table_report thead tr th:last-child').addClass('remove');
    });
    </script>

<div id="notificationModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Notification</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <p>Your last postion date is <?php   echo $this->lastpostingDate[0]->date;?>. Therefore your Report Generate to till <?php echo $this->lastpostingDate[0]->date;?>. If you need other remaining Transaction Please Post That Transaction First.</p>
            </div>
            <div class="modal-footer">
                <center>
                    <a href="<?php echo base_url("Posting_con/Posting_form"); ?>" class="btn btn-success">OK</a>
                    <a data-dismiss="modal" class="btn btn-primary">Cancel</a>
                </center>
            </div>
        </div>

    </div>
</div>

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
                    <button onclick="$('#show_given_date_data').val('T');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-success">OK</button>
                    <button onclick="$('#show_given_date_data').val('F');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-danger">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>