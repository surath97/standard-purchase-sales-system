<!-- Content Wrapper. Contains page content -->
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

<style>

    #data-table tbody tr td:first-child{
        position: relative !important;
        background: rgb(255, 255, 255) none repeat scroll 0% 0% !important;
        min-width: 80px !important;
        left: -10px !important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) JE -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Balance Sheet By Class
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

	<script>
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
				}
	</script>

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
                            <form class="form-horizontal" action="<?php echo base_url('Balance_sheet_site/balanceSheet_class'); ?>" method="post">
                                <div class="box-body">
								<div class="col-sm-4">
										<div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Dates:
                                            </label>
                                            <div class="col-sm-9">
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
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="date" class="col-sm-4 control-label"> Date: &nbsp;</label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $date; ?>"data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('date'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-3 control-label"> Class: &nbsp;</label>
                                            <div class="col-sm-9 ">

                                                <select class="form-control selectize" name="class" id="class" >
                                                    <option value="">All Class</option>
                                                    <?php

                                                    $class_selected  =   $this->input->post("class");
                                                    foreach($Allclass as $row){
                                                        if($class_selected==$row->className){
                                                            $slc    =   "selected";
                                                        }else{
                                                            $slc    =   "";
                                                        }
                                                        echo "<option value='".$row->className."' ".$slc.">".$row->className."</option>";
                                                    }
                                                    ?>
                                                </select>

                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                      <!--  <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div>
                                <!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body col-sm-12" style="overflow: auto" id="div_pnl">
                                <table id="data-table" style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <?php
                                            foreach($classList as $row){
                                                echo '<th><center>'.$row->className.'</center></th>';
                                            }
                                        ?>
                                        <th><center>Total</center></th>
                                        <th><center>Action</center></th>
                                    </tr>

                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
                                        $subNameLastAmount_sc  = array();
                                        $subNameFirstAmount_sc = array();
                                        $typeAmount_sc         = array();

                                        $subNameLastAmount  = 0;
                                        $subNameFirstAmount = 0;
                                        $typeAmount         = 0;
//                                        $reportTotal = 0;

                                        $total_other_current_assets_sc = array();
                                        $total_accounts_receviable_sc = array();
                                        $total_bank_sc = array();
                                        $total_accounts_payable_sc = array();
                                        $total_equity_sc = array();
                                        $total_other_current_liabality_sc = array();
                                        $total_assets_sc = array();
                                        $total_fixed_asset_sc = array();
                                        $total_other_asset_sc = array();
                                        $total_long_term_liabality_sc = array();

                                        $total_other_current_assets = 0;
                                        $total_accounts_receviable = 0;
                                        $total_bank = 0;
                                        $total_accounts_payable = 0;
                                        $total_equity = 0;
                                        $total_other_current_liabality = 0;
                                        $total_assets = 0;
                                        $total_fixed_asset = 0;
                                        $total_other_asset = 0;
                                        $total_long_term_liabality = 0;

                                        $type = '';
                                        $previousType = '';
                                        $SubNameFirst = '';
                                        $subNameLast = '';
                                        $count = count($table_data);
                                        $previousType = '';

                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {
                                                $hide_this          =   false;
                                                $one_tab            = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                                $subNameLastAmount  = $t_data->other1;

                                                foreach ($classLists as $st) {
                                                    $subNameLastAmount_sc[sha1($st->className)] = $t_data->{$st->className};
                                                }

                                                $type               = $t_data->accounttype;
                                                $SubNameFirst       = $t_data->Sub1;
                                                $subNameLast        = $t_data->accountName;

                                                $i++;

                                                if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability" || $type == "Long Term Liability") {
                                                    $subNameLastAmount = $subNameLastAmount * -1;

                                                    foreach ($classLists as $st) {
                                                        $subNameLastAmount_sc[sha1($st->className)] = $t_data->{$st->className}*-1;
                                                    }

                                                }


                                                if($subNameLast    ==  "Retained Earnings"){
                                                    $retaining_earnings +=  $subNameLastAmount;

                                                    foreach ($classLists as $st) {
                                                        $retaining_earnings_sc[sha1($st->className)] += $t_data->{$st->className}*-1;

                                                        $subNameLastAmount_sc[sha1($st->className)] = "";
                                                        $t_data->{$st->className}="";

                                                    }
                                                    $hide_this=true;
                                                    $subNameLastAmount="";
                                                }
                                                if($hide_this==false) {
                                                    if ($i == 1) {
                                                        ?>
                                                        <tr>
                                                            <td><b><?php echo $type; ?></b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <?php
                                                            foreach ($classLists as $st) {
                                                                echo "<td></td>";
                                                            }
                                                            ?>
                                                        </tr>
                                                        <?php
                                                    }
                                                }

                                                if ($i > 1) {
                                                    $previousType = $table_data[($i - 2)]->accounttype;
                                                }

                                                if (($previousType == $type) || ($i == 1)) {
                                                    if ($SubNameFirst == $subNameLast) {
                                                        if($hide_this==false){
                                                        ?>
                                                        <tr>
                                                            <td> <?php echo $one_tab . $subNameLast; ?></td>

                                                            <?php
                                                            foreach ($classLists as $st){
                                                                echo '<td style="text-align: right">'.number_format($subNameLastAmount_sc[sha1($st->className)],2).'</td>';
                                                            }
                                                            ?>

                                                            <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                            <td><form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                                                                    <input name="view_report" value="view_report" type="hidden">
                                                                    <input name="dates" value="All" type="hidden">
                                                                    <input name="from" value="<?php echo $from;?>" type="hidden">
                                                                    <input name="to" value="<?php echo $to;?>" type="hidden">
                                                                    <input name="filter" value="<?php echo $t_data->subName;?>" type="hidden">
                                                                    <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                                </form></td>
                                                        </tr>
                                                        <?php
                                                        }
                                                    } else {
                                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                            if($hide_this==false) {
                                                                ?>
                                                                <tr>
                                                                    <td><b><?php echo $one_tab . $SubNameFirst; ?></b>
                                                                    </td>
                                                                    <?php
                                                                    foreach ($classLists as $st) {
                                                                        echo "<td></td>";
                                                                    }
                                                                    ?>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <?php
                                                            }
                                                        } if($hide_this==false) { ?>
                                                            <tr>
                                                                <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                                <?php
                                                                foreach ($classLists as $st) {
                                                                    echo '<td style="text-align: right">' . number_format($subNameLastAmount_sc[sha1($st->className)], 2) . '</td>';
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                <td>
                                                                    <form action="<?php echo base_url(); ?>Transactionbyacc/submitLedgerReport"
                                                                          method="post" target="_blank">
                                                                        <input name="view_report" value="view_report"
                                                                               type="hidden">
                                                                        <input name="dates" value="All" type="hidden">
                                                                        <input name="from" value="<?php echo $from; ?>"
                                                                               type="hidden">
                                                                        <input name="to" value="<?php echo $to; ?>"
                                                                               type="hidden">
                                                                        <input name="filter"
                                                                               value="<?php echo $t_data->subName; ?>"
                                                                               type="hidden">
                                                                        <button type="submit"
                                                                                class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        $subNameFirstAmount += $subNameLastAmount;

                                                        foreach ($classLists as $st) {
                                                            if (isset($subNameFirstAmount_sc[sha1($st->className)])) {
                                                                $subNameFirstAmount_sc[sha1($st->className)] += $subNameLastAmount_sc[sha1($st->className)];
                                                            } else {
                                                                $subNameFirstAmount_sc[sha1($st->className)] = $subNameLastAmount_sc[sha1($st->className)];
                                                            }
                                                        }
                                                        echo $SubNameFirst."<br/>";
                                                        echo $table_data[($i - 2)]->Sub1."<br/>ss<br/>";

                                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                            if ($hide_this == false) {
                                                                ?>
                                                                <tr>
                                                                    <td>
                                                                        <b><?php echo $one_tab . 'Total ' . $SubNameFirst; ?></b>
                                                                    </td>
                                                                    <?php
                                                                    foreach ($classLists as $st) {
                                                                        echo '<td style="text-align: right"><b>' . number_format($subNameFirstAmount_sc[sha1($st->className)], 2) . '</b></td>';
                                                                    }
                                                                    ?>
                                                                    <td style="text-align: right">
                                                                        <b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b>
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                                <?php
                                                                $subNameFirstAmount = 0;
                                                            }
                                                        }
                                                    }
                                                    $typeAmount += $subNameLastAmount;


                                                    foreach ($classLists as $st) {
                                                        if (isset($typeAmount_sc[sha1($st->className)])) {
                                                            $typeAmount_sc[sha1($st->className)] += $subNameLastAmount_sc[sha1($st->className)];
                                                        } else {
                                                            $typeAmount_sc[sha1($st->className)] = $subNameLastAmount_sc[sha1($st->className)];
                                                        }
                                                    }

                                                } else {/*
                                                    if (($previousType == "Equity")) {
                                                        if ($hide_this == false) {
                                                            $typeAmount += $net_income + $retaining_earnings;

                                                            */?><!--
                                                            <tr>
                                                                <td><?php /*echo $one_tab . 'Net Income '; */?></td>
                                                                <td style="text-align: right"><?php /*echo number_format(($net_income), '2', '.', ','); */?></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td><?php /*echo $one_tab . 'Retained Earnings '; */?></td>
                                                                <td style="text-align: right"><?php /*echo number_format(($retaining_earnings), '2', '.', ','); */?></td>
                                                                <td></td>
                                                            </tr>
                                                            <?php
/*                                                        }

                                                        */?>


                                                        <tr>
                                                            <td><b><?php /*echo 'Total ' . $previousType; */?></b></td>
                                                            <?php
/*                                                            foreach ($classLists as $st) {
                                                                echo '<td style="text-align: right"><b>' . number_format($typeAmount_sc[sha1($st->className)], 2) . '</b></td>';
                                                            }
                                                            */?>
                                                            <td style="text-align: right">
                                                                <b><?php /*echo number_format($typeAmount, '2', '.', ','); */?></b>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        --><?php
/*                                                    }*/
                                                    if ($previousType == 'Fixed Asset') {
                                                        $total_fixed_asset = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                                $total_fixed_asset_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Other Current Asset') {
                                                        $total_other_current_assets = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_other_current_assets_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Other Asset') {
                                                        $total_other_asset = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_other_asset_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Account Receivable') {

                                                        $total_accounts_receviable = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_accounts_receviable_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Bank') {
                                                        $total_bank = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_bank_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Equity') {
                                                        $total_equity = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_equity_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Account Payable') {
                                                        $total_accounts_payable = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_accounts_payable_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Other Current Liability') {
                                                        $total_other_current_liabality = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_other_current_liabality_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }
                                                    if ($previousType == 'Long Term Liability') {
                                                        $total_long_term_liabality = $typeAmount;

                                                        foreach ($classLists as $st) {
                                                            $total_long_term_liabality_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                        }
                                                    }

                                                    foreach ($classLists as $st) {
                                                        $typeAmount_sc[sha1($st->className)] = 0;
                                                    }
                                                    $typeAmount = 0;

                                                    if (
                                                            ($previousType == "Fixed Asset" && $type == "Equity") || ($previousType == "Fixed Asset" && $type == "Account Payable") || ($previousType == "Fixed Asset" && $type == "Other Current Liability") || ($previousType == "Fixed Asset" && $type == "Long Term Liability") || ($previousType == "Other Current Asset" && $type == "Equity") || ($previousType == "Other Current Asset" && $type == "Account Payable") || ($previousType == "Other Current Asset" && $type == "Other Current Liability") || ($previousType == "Other Current Asset" && $type == "Long Term Liability") || ($previousType == "Account Receivable" && $type == "Equity") || ($previousType == "Account Receivable" && $type == "Account Payable") || ($previousType == "Account Receivable" && $type == "Other Current Liability") || ($previousType == "Account Receivable" && $type == "Long Term Liability") || ($previousType == "Bank" && $type == "Equity") || ($previousType == "Bank" && $type == "Account Payable") || ($previousType == "Bank" && $type == "Other Current Liability") || ($previousType == "Bank" && $type == "Long Term Liability") || ($count == $i && $type == "Fixed Asset") || ($count == $i && $type == "Other Current Asset") || ($count == $i && $type == "Account Receivable") || ($count == $i && $type == "Bank")
                                                    ) {
                                                        ?>

                                                        <tr>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>

                                                            <?php
                                                            foreach ($classLists as $st){
                                                                echo '<td></td>';
                                                            }
                                                            ?>
                                                        </tr>
                                                        <tr>
                                                            <?php $total_assets = $total_other_current_assets + $total_other_asset+ $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                                            <td><b><?php echo 'Total Assets '; ?></b></td>

                                                            <?php
                                                            foreach ($classLists as $st){
                                                                $total_assets_sc[sha1($st->className)] = $total_other_current_assets_sc[sha1($st->className)] + $total_other_asset_sc[sha1($st->className)] + $total_accounts_receviable_sc[sha1($st->className)] + $total_bank_sc[sha1($st->className)] + $total_fixed_asset_sc[sha1($st->className)];

                                                                echo '<td style="text-align: right" ><b><u>'.number_format($total_assets_sc[sha1($st->className)],2).'</u></b></td>';
                                                            }
                                                            ?>
                                                            <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>

                                                            <?php
                                                            foreach ($classLists as $st){
                                                                echo '<td></td>';
                                                            }
                                                            ?>
                                                        </tr>
                                                        <?php
                                                        if (($is_equity_exists !== "true")) {
                                                            $typeAmount = 0;
                                                            $typeAmount += $net_income + $retaining_earnings;
                                                            $total_equity = $typeAmount;


                                                            foreach ($classLists as $st) {
                                                                $typeAmount_sc[sha1($st->className)] = 0;
                                                                $typeAmount_sc[sha1($st->className)] = ($net_income_sc[sha1($st->className)]+$retaining_earnings_sc[sha1($st->className)]);
                                                                $total_equity_sc[sha1($st->className)]    =   $typeAmount_sc[sha1($st->className)];

                                                            }

                                                            //
                                                            ?>
                                                            <tr>
                                                                <td><b> Equity  </b></td>
                                                                <td></td>
                                                                <td></td>

                                                                <?php
                                                                foreach ($classLists as $st){
                                                                    echo '<td></td>';
                                                                }
                                                                ?>
                                                            </tr>
                                                            <tr>
                                                                <td><?php echo $one_tab . 'Net Income '; ?></td>

                                                                <?php
                                                                foreach ($classLists as $st){
                                                                    echo '<td style="text-align: right">'.number_format($net_income_sc[sha1($st->className)],2).'</td>';
                                                                }
                                                                ?>
                                                                <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td><?php echo $one_tab . 'Retained Earnings '; ?></td>

                                                                <?php
                                                                foreach ($classLists as $st){
                                                                    echo '<td style="text-align: right">'.number_format($retaining_earnings_sc[sha1($st->className)],2).'</td>';
                                                                }
                                                                ?>
                                                                <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                                                <td>
                                                                    <form action="<?php echo base_url(); ?>Transactionbyacc/submitLedgerReport"
                                                                          method="post" target="_blank">
                                                                        <input name="view_report" value="view_report"
                                                                               type="hidden">
                                                                        <input name="dates" value="All" type="hidden">
                                                                        <input name="from" value="<?php echo $from; ?>"
                                                                               type="hidden">
                                                                        <input name="to" value="<?php echo $to; ?>"
                                                                               type="hidden">
                                                                        <input name="filter"
                                                                               value="Retained Earnings"
                                                                               type="hidden">
                                                                        <button type="submit"
                                                                                class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><?php echo 'Total Equity'; ?></b></td>

                                                                <?php
                                                                foreach ($classLists as $st){
                                                                    echo '<td style="text-align: right" ><b>'.number_format($typeAmount_sc[sha1($st->className)],2).'</b></td>';
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                                <td></td>
                                                            </tr>
                                                            <?php
                                                            $typeAmount = 0;


                                                            foreach ($classLists as $st) {
                                                                $typeAmount_sc[sha1($st->className)] = 0;
                                                            }
                                                        }
                                                    }
                                                    if($hide_this==false) {
                                                        ?>
                                                        <tr>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>

                                                            <?php
                                                            foreach ($classLists as $st) {
                                                                echo '<td></td>';
                                                            }
                                                            ?>
                                                        </tr>
                                                        <tr>
                                                            <td><b><?php echo $type; ?></b></td>
                                                            <td></td>
                                                            <td></td>

                                                            <?php
                                                            foreach ($classLists as $st) {
                                                                echo '<td></td>';
                                                            }
                                                            ?>
                                                        </tr>
                                                        <?php
                                                    }
                                                    if ($SubNameFirst == $subNameLast) {
                                                        if($hide_this==false) {
                                                            ?>
                                                            <tr>
                                                                <td> <?php echo $one_tab . $subNameLast; ?></td>

                                                                <?php
                                                                foreach ($classLists as $st) {
                                                                    echo '<td style="text-align: right">' . number_format($subNameLastAmount_sc[sha1($st->className)], 2) . '</td>';
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                <td>
                                                                    <form action="<?php echo base_url(); ?>Transactionbyacc/submitLedgerReport"
                                                                          method="post" target="_blank">
                                                                        <input name="view_report" value="view_report"
                                                                               type="hidden">
                                                                        <input name="dates" value="All" type="hidden">
                                                                        <input name="from" value="<?php echo $from; ?>"
                                                                               type="hidden">
                                                                        <input name="to" value="<?php echo $to; ?>"
                                                                               type="hidden">
                                                                        <input name="filter"
                                                                               value="<?php echo $t_data->subName; ?>"
                                                                               type="hidden">
                                                                        <button type="submit"
                                                                                class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    } else {
                                                        echo $SubNameFirst."<br/>";
                                                        echo $table_data[($i - 2)]->Sub1."<br/>ss<br/>";

                                                        if($hide_this==false){

                                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                            ?>
                                                            <tr>
                                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                                <td></td>
                                                                <?php
                                                                foreach ($classLists as $st){
                                                                    echo '<td></td>';
                                                                }
                                                                ?>
                                                            </tr>
                                                        <?php }}if($hide_this==false) { ?>
                                                            <tr>
                                                                <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                                <?php
                                                                foreach ($classLists as $st) {
                                                                    echo '<td style="text-align: right">' . number_format($subNameLastAmount_sc[sha1($st->className)], 2) . '</td>';
                                                                }
                                                                ?>
                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                <td>
                                                                    <form action="<?php echo base_url(); ?>Transactionbyacc/submitLedgerReport"
                                                                          method="post" target="_blank">
                                                                        <input name="view_report" value="view_report"
                                                                               type="hidden">
                                                                        <input name="dates" value="All" type="hidden">
                                                                        <input name="from" value="<?php echo $from; ?>"
                                                                               type="hidden">
                                                                        <input name="to" value="<?php echo $to; ?>"
                                                                               type="hidden">
                                                                        <input name="filter"
                                                                               value="<?php echo $t_data->subName; ?>"
                                                                               type="hidden">
                                                                        <button type="submit"
                                                                                class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        $subNameFirstAmount += $subNameLastAmount;


                                                        foreach ($classLists as $st) {
                                                            if (isset($subNameFirstAmount_sc[sha1($st->className)])) {
                                                                $subNameFirstAmount_sc[sha1($st->className)] += $subNameLastAmount_sc[sha1($st->className)];
                                                            } else {
                                                                $subNameFirstAmount_sc[sha1($st->className)] = $subNameLastAmount_sc[sha1($st->className)];
                                                            }
                                                        }

                                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                            ?>
                                                            <tr>
                                                                <td><b><?php echo $one_tab . 'Total ' . $SubNameFirst; ?>4</b></td>
                                                                <?php
                                                                foreach ($classLists as $st){
                                                                    echo '<td style="text-align: right" ><b>'.number_format($subNameFirstAmount_sc[sha1($st->className)],2).'</b></td>';
                                                                }
                                                                ?>
                                                                <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                                                <td></td>
                                                            </tr>
                                                            <?php
                                                            $subNameFirstAmount = 0;
                                                        }
                                                    }
                                                    $typeAmount += $subNameLastAmount;


                                                    foreach ($classLists as $st) {
                                                        if (isset($typeAmount_sc[sha1($st->className)])) {
                                                            $typeAmount_sc[sha1($st->className)] += $subNameLastAmount_sc[sha1($st->className)];
                                                        } else {
                                                            $typeAmount_sc[sha1($st->className)] = $subNameLastAmount_sc[sha1($st->className)];
                                                        }
                                                    }


                                                    continue;
                                                }
                                                ?>

                                                <?php
                                            }

                                            if ($type == 'Other Current Asset') {
                                                $total_other_current_assets = $typeAmount;


                                                foreach ($classLists as $st) {
                                                    $total_other_current_assets_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                }
                                            }
                                            if ($previousType == 'Other Asset') {
                                                $total_other_asset = $typeAmount;

                                                foreach ($classLists as $st) {
                                                    $total_other_asset_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                }
                                            }
                                            if ($type == 'Account Receivable') {
                                                $total_accounts_receviable = $typeAmount;

                                                foreach ($classLists as $st) {
                                                    $total_accounts_receviable_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                }
                                            }
                                            if ($type == 'Bank') {
                                                $total_bank = $typeAmount;

                                                foreach ($classLists as $st) {
                                                    $total_bank_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                }
                                            }
                                            if ($type == 'Equity') {
                                                $total_equity = $typeAmount + $net_income + $retaining_earnings;

                                                //RETAINING ADD
                                                foreach ($classLists as $st) {
                                                    $total_equity_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)] + $net_income_sc[sha1($st->className)] + $retaining_earnings_sc[sha1($st->className)];
                                                }
                                            }
                                            if ($type == 'Account Payable') {

                                                $total_accounts_payable = $typeAmount;

                                                foreach ($classLists as $st) {
                                                    $total_accounts_payable_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                }
                                            }
                                            if ($type == 'Other Current Liability') {
                                                $total_other_current_liabality = $typeAmount;

                                                foreach ($classLists as $st) {
                                                    $total_other_current_liabality_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                }
                                            }
                                            if ($type == 'Long Term Liability') {
                                                $total_long_term_liabality = $typeAmount;

                                                foreach ($classLists as $st) {
                                                    $total_long_term_liabality_sc[sha1($st->className)] = $typeAmount_sc[sha1($st->className)];
                                                }
                                            }
                                        if($hide_this==false) {
                                            ?>


                                            <tr>
                                                <td><b><?php echo 'Total ' . $type; ?></b></td>

                                                <?php
                                                foreach ($classLists as $st) {
                                                    echo '<td style="text-align: right" ><b><u>' . number_format($typeAmount_sc[sha1($st->className)], 2) . '</u></b></td>';
                                                }
                                                ?>
                                                <td style="text-align: right">
                                                    <b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center"></td>
                                                <td style="text-align: center"></td>
                                                <td style="text-align: center"></td>

                                                <?php
                                                foreach ($classLists as $st) {
                                                    echo '<td></td>';
                                                }
                                                ?>
                                            </tr>

                                            <?php
                                        }
                                            if (
                                                    ($count == $i && $type == "Fixed Asset") || ($count == $i && $type == "Other Current Asset") || ($count == $i && $type == "Account Receivable") || ($count == $i && $type == "Bank")
                                            ) {
                                                ?>

                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>

                                                    <?php
                                                    foreach ($classLists as $st){
                                                        echo '<td></td>';
                                                    }
                                                    ?>
                                                </tr>
                                                <tr>
                                                    <?php $total_assets = $total_other_current_assets + $total_other_asset + $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                                    <td><b><?php echo 'Total Assests '; ?></b></td>

                                                    <?php
                                                    foreach ($classLists as $st){
                                                        $total_assets_sc[sha1($st->className)] = $total_other_current_assets_sc[sha1($st->className)] + $total_other_asset_sc[sha1($st->className)] + $total_accounts_receviable_sc[sha1($st->className)] + $total_bank_sc[sha1($st->className)] + $total_fixed_asset_sc[sha1($st->className)];
                                                        echo '<td style="text-align: right" ><b><u>'.number_format($total_assets_sc[sha1($st->className)],2).'</u></b></td>';
                                                    }
                                                    ?>
                                                    <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>

                                                    <?php
                                                    foreach ($classLists as $st){
                                                        echo '<td></td>';
                                                    }
                                                    ?>
                                                </tr>
                                                <?php
                                                if (($is_equity_exists == "true")) {
                                                    $typeAmount = 0;
                                                    $typeAmount += $net_income + $retaining_earnings;
                                                    $total_equity = $typeAmount;


                                                    foreach ($classLists as $st) {
                                                        $typeAmount_sc[sha1($st->className)] = 0;
                                                        $typeAmount_sc[sha1($st->className)] = ($net_income_sc[sha1($st->className)]+$retaining_earnings_sc[sha1($st->className)]);
                                                        $total_equity_sc[sha1($st->className)]    =   $typeAmount_sc[sha1($st->className)];

                                                    }

                                                    ?>
                                                    <tr>
                                                        <td><b> Equity  </b></td>
                                                        <td></td>
                                                        <td></td>

                                                        <?php
                                                        foreach ($classLists as $st){
                                                            echo '<td></td>';
                                                        }
                                                        ?>
                                                    </tr>
                                                    <tr>
                                                        <td><?php echo $one_tab . 'Net Income '; ?></td>

                                                        <?php
                                                        foreach ($classLists as $st){
                                                            echo '<td style="text-align: right">'.number_format($net_income_sc[sha1($st->className)],2).'</td>';
                                                        }
                                                        ?>

                                                        <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td><?php echo $one_tab . 'Retained Earnings '; ?></td>

                                                        <?php
                                                        foreach ($classLists as $st){
                                                            echo '<td style="text-align: right">'.number_format($retaining_earnings_sc[sha1($st->className)],2).'</td>';
                                                        }
                                                        ?>
                                                        <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b><?php echo 'Total Equity'; ?></b></td>

                                                        <?php
                                                        foreach ($classLists as $st){
                                                            echo '<td style="text-align: right">'.number_format($typeAmount_sc[sha1($st->className)],2).'</td>';
                                                        }
                                                        ?>
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                        <td></td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
                                            ?>
                                            <tr>
                                                <td styles="text-align: center"><b>Total Equity and Liabilities</b></td>

                                                <?php

                                                foreach ($classLists as $st){
                                                    $total_equivity_and_liability_sc[sha1($st->className)] = $total_equity_sc[sha1($st->className)] + $total_accounts_payable_sc[sha1($st->className)] + $total_other_current_liabality_sc[sha1($st->className)] + $total_long_term_liabality_sc[sha1($st->className)];
                                                    echo '<td style="text-align: right" ><b><u>'.number_format($total_equivity_and_liability_sc[sha1($st->className)],2).'</u></b></td>';
                                                }
                                                ?>
                                                <td style="text-align: right" ><b><u><?php echo number_format($total_equivity_and_liability, '2', '.', ','); ?></u></b></td>
                                                <td></td>
                                            </tr>
                                        <?php }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div><!-- /.box -->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
    $(document).ready(function() {
        $('#data-table').DataTable( {
            ordering: false,

            scrollCollapse: true,
            paging: false,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    title: 'Balance Sheet - Class Wise',

                },
                {
                    extend: 'pdfHtml5',
                    title: 'Balance Sheet - Class Wise',

                }

            ]
        } );
    } );


    var leftOffset = parseInt($("#data-table tbody tr td:first-child").css('left'))-10;
    /*    var topOffset = parseInt($(".pnltable headerTop").css('top'))-10;*/
    $('#div_pnl').scroll(function(){

        var ll = $(this).scrollLeft() + leftOffset;

        $('tr td:first-child').attr("style","left : "+ll+ "px !important");

        /*  var ll = $(this).scrollTop() + topOffset;

         $('tr td:first-child').attr("style","top : "+ll+ "px !important");*/
    });



</script>