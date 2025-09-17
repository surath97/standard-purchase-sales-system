<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) JE -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Balance Sheet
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
                            <form class="form-horizontal" action="<?php echo base_url('Report/submitBalanceSheetReport'); ?>" method="post">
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
                                    <div class="col-sm-12 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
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
                            <div class="box-body">
                                <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                    </tr>

                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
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
                                                $one_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                                $subNameLastAmount = $t_data->other1;
                                                $type = $t_data->accounttype;
                                                $SubNameFirst = $t_data->Sub1;
                                                $subNameLast = $t_data->accountName;

                                                 if($subNameLast=="Retaining Earnings"){
                                                    $retaining_earnings +=  $subNameLastAmount;
                                                    $subNameLastAmount="";
                                                }
                                                $i++;

                                                if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability" || $type == "Long Term Liability") {
                                                    $subNameLastAmount = $subNameLastAmount * -1;
                                                }

                                                if ($i == 1) {
                                                    ?>
                                                    <tr>
                                                        <td><b><?php echo $type; ?></b></td>
                                                        <td></td>
                                                    </tr>
                                                    <?php
                                                }

                                                if ($i > 1) {
                                                    $previousType = $table_data[($i - 2)]->accounttype;
                                                }

                                                if (($previousType == $type) || ($i == 1)) {
                                                    if ($SubNameFirst == $subNameLast) {
                                                        ?>
                                                        <tr>
                                                            <td> <?php echo $one_tab . $subNameLast; ?></td>
                                                            <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                        </tr>
                                                        <?php
                                                    } else {
                                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                            ?>
                                                            <tr>
                                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                                <td></td>
                                                            </tr>
                                                        <?php } ?>
                                                        <tr>
                                                            <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                            <td style="text-align: right" ><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                        </tr>
                                                        <?php
                                                        $subNameFirstAmount += $subNameLastAmount;

                                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                            ?>
                                                            <tr>
                                                                <td><b><?php echo $one_tab . 'Total ' . $SubNameFirst; ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                                            </tr>
                                                            <?php
                                                            $subNameFirstAmount = 0;
                                                        }
                                                    }
                                                    $typeAmount += $subNameLastAmount;
                                                } else {
                                                    if (($previousType == "Equity")) {
                                                        $typeAmount += $net_income + $retaining_earnings;
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $one_tab . 'Net Income '; ?></td>
                                                            <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $one_tab . 'Retaining Earnings '; ?></td>
                                                            <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>


                                                    <tr>
                                                        <td><b><?php echo 'Total ' . $previousType; ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                    </tr>
                                                    <?php
                                                    if ($previousType == 'Fixed Asset') {
                                                        $total_fixed_asset = $typeAmount;
                                                    }
                                                    if ($previousType == 'Other Current Asset') {
                                                        $total_other_current_assets = $typeAmount;
                                                    }
                                                    if ($previousType == 'Other Asset') {
                                                        $total_other_asset = $typeAmount;
                                                    }
                                                    if ($previousType == 'Account Receivable') {
                                                        $total_accounts_receviable = $typeAmount;
                                                    }
                                                    if ($previousType == 'Bank') {
                                                        $total_bank = $typeAmount;
                                                    }
                                                    if ($previousType == 'Equity') {
                                                        $total_equity = $typeAmount;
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
                                                    ) {
                                                        ?>

                                                        <tr>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                        <tr>
                                                            <?php $total_assets = $total_other_current_assets + $total_other_asset+ $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                                            <td><b><?php echo 'Total Assets '; ?></b></td>
                                                            <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                        <?php
                                                        if (($is_equity_exists !== "true")) {
                                                            $typeAmount = 0;
                                                            $typeAmount += $net_income + $retaining_earnings;
                                                            $total_equity = $typeAmount;
                                                            //
                                                            ?>
                                                            <tr>
                                                                <td><b> Equity  </b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td><?php echo $one_tab . 'Net Income '; ?></td>
                                                                <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><?php echo $one_tab . 'Retaining Earnings '; ?></td>
                                                                <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><?php echo 'Total Equity'; ?></b></td>
                                                                <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                            </tr>
                                                            <?php
                                                            $typeAmount = 0;
                                                        }
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td colspan="2"></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b><?php echo $type; ?></b></td>
                                                        <td></td>
                                                    </tr>
                                                    <?php
                                                    if ($SubNameFirst == $subNameLast) {
                                                        ?>
                                                        <tr>
                                                            <td> <?php echo $one_tab . $subNameLast; ?></td>
                                                            <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                        </tr>
                                                        <?php
                                                    } else {
                                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                            ?>
                                                            <tr>
                                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                                <td></td>
                                                            </tr>
                                                        <?php } ?>
                                                        <tr>
                                                            <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                            <td style="text-align: right" ><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                        </tr>
                                                        <?php
                                                        $subNameFirstAmount += $subNameLastAmount;

                                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                            ?>
                                                            <tr>
                                                                <td><b><?php echo $one_tab . 'Total ' . $SubNameFirst; ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                                            </tr>
                                                            <?php
                                                            $subNameFirstAmount = 0;
                                                        }
                                                    }
                                                    $typeAmount += $subNameLastAmount;

                                                    continue;
                                                }
                                                ?>

                                                <?php
                                            }

                                            if ($type == 'Other Current Asset') {
                                                $total_other_current_assets = $typeAmount;
                                            }
                                            if ($previousType == 'Other Asset') {
                                                $total_other_asset = $typeAmount;
                                            }
                                            if ($type == 'Account Receivable') {
                                                $total_accounts_receviable = $typeAmount;
                                            }
                                            if ($type == 'Bank') {
                                                $total_bank = $typeAmount;
                                            }
                                            if ($type == 'Equity') {
                                                $total_equity = $typeAmount + $net_income + $retaining_earnings;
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

                                            ?>


                                            <tr>
                                                <td><b><?php echo 'Total ' . $type; ?></b></td>
                                                <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center" colspan="2"></td>
                                            </tr>

                                            <?php
                                            if (
                                                    ($count == $i && $type == "Fixed Asset") || ($count == $i && $type == "Other Current Asset") || ($count == $i && $type == "Account Receivable") || ($count == $i && $type == "Bank")
                                            ) {
                                                ?>

                                                <tr>
                                                    <td colspan="2"></td>
                                                </tr>
                                                <tr>
                                                    <?php $total_assets = $total_other_current_assets + $total_other_asset + $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                                    <td><b><?php echo 'Total Assests '; ?></b></td>
                                                    <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"></td>
                                                </tr>
                                                <?php
                                                if (($is_equity_exists !== "true")) {
                                                    $typeAmount = 0;
                                                    $typeAmount += $net_income + $retaining_earnings;
                                                    $total_equity = $typeAmount;
                                                    ?>
                                                    <tr>
                                                        <td><b> Equity  </b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td><?php echo $one_tab . 'Net Income '; ?></td>
                                                        <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><?php echo $one_tab . 'Retaining Earnings '; ?></td>
                                                        <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b><?php echo 'Total Equity'; ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
                                            ?>
                                            <tr>
                                                <td styles="text-align: center"><b>Total Equity and Liabilities</b></td>
                                                <td style="text-align: right" ><b><u><?php echo number_format($total_equivity_and_liability, '2', '.', ','); ?></u></b></td>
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