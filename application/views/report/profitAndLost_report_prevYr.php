<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) MG -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Profit and Loss Prev Year Comparision 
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
                    if (!empty($success_msg)) { ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                    <?php 
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                        <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php $this->session->set_flashdata("error_msg", "");
                    } ?>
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
                            <form class="form-horizontal" action="<?php echo base_url('Report_con_new/submitProfitAndLostReport'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <script>
                                            function change_datePickers(){
                                                var value = $('#dates').val();
//                                                alert(value);
                                                var from, to;                                                
                                                var today = new Date();

                                                var dd = today.getDate();
                                                if(dd<10) dd= '0'+dd;
                                                
                                                var mm = today.getMonth()+1; //January is 0!
                                                var yyyy = today.getFullYear();
                                                
                                                today_date = yyyy+'-'+mm+'-'+dd;
//                                                alert(dd);
//                                                alert(yyyy+'-'+mm+'-'+dd);
                                                if(value == "All"){ // ok
                                                    from = "1900-01-01";
                                                    to = today_date;
                                                }
                                                if(value == "Today"){ // ok
                                                    from = today_date;
                                                    to = today_date;
                                                }
                                                if(value == "This Month"){
                                                    from = yyyy+'-'+mm+'-01';
//                                                    var last_day = new Date(yyyy, mm, 0).getDate();
//                                                    to = yyyy+'-'+mm +'-'+last_day;
                                                     var last_day = new Date(yyyy, mm, 0).getDate(); 
                                                    to = yyyy+'-'+(mm)+'-'+last_day;
//                                                    to = today_date;
                                                }
                                                if(value == "This Week"){
                                                    
//                                                    var d = new Date();
                                                    //alert(d);
                                                    var day = today.getDay();
//                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                                                    var diff = today.getDate() - day; 
                                                    //alert(d.setDate(diff));
                                                    var x = new Date(today.setDate(diff));
//                                                    console.log(x);
                                                    //alert(x);
//                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                    from = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                    to = today_date;
                                                }
                                                if(value == "Last Week"){
                                                    var day = today.getDay();
//                                                    alert(day);
//                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                                                    var diff = today.getDate() - day + (day == 0 ? -12:-6)  ; 
                                                    var diff2 = today.getDate() - day + (day == 0 ? -6: 0)  ; 
//                                                    alert('diff '+(diff));
                                                    var x = new Date(today.setDate(diff));
                                                    var y = new Date(today.setDate(diff2 ));
//                                                    alert(x);
//                                                    alert(y);
//                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                    from = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                    to = y.getFullYear()+ '-' + (y.getMonth() + 1) + '-' + y.getDate();
                                                }
                                                if(value == "Last Month"){
                                                    from = yyyy+'-'+ (mm -1)+'-01';
                                                    var last_day = new Date(yyyy, mm-1, 0).getDate();
                                                    to = yyyy+'-'+(mm -1)+'-'+last_day;
                                                }
                                                if(value == "This Financial Year"){
                                                    from = yyyy+'-04-01';
                                                    to = (yyyy+1)+'-03-31';
                                                }
                                                if(value == "Last Financial Year"){
                                                    from = (yyyy-1)+'-04-01';
                                                    to = (yyyy)+'-03-31';
                                                }                                                
                                                console.log(from);
                                                console.log(to);
                                                $('#from').val(from);
                                                $('#to').val(to);
                                                 $('#from').datepicker('setDate', $('#from').val());
                                                 $('#to').datepicker('setDate', $('#to').val());
                                            }
                                        </script>
                                    <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Dates:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9">
                                                <select name="dates"  id="dates" class="form-control required" onchange="change_datePickers();">
                                                    <option value="This Month" <?php if($dates == 'This Month' )echo 'selected'; ?> >This Month</option>
                                                    <option value="All" <?php if($dates == 'All' )echo 'selected'; ?> >All</option>
                                                    <option value="Today" <?php if($dates == 'Today' )echo 'selected'; ?> >Today</option>
                                                    <option value="This Week" <?php if($dates == 'This Week' )echo 'selected'; ?> >This Week</option>
                                                    <option value="Last Week" <?php if($dates == 'Last Week' )echo 'selected'; ?> >Last Week</option>
                                                    <option value="Last Month" <?php if($dates == 'Last Month' )echo 'selected'; ?> >Last Month</option>
                                                    <option value="This Financial Year" <?php if($dates == 'This Financial Year' )echo 'selected'; ?> >This Financial Year</option>
                                                    <option value="Last Financial Year" <?php if($dates == 'Last Financial Year' )echo 'selected'; ?> >Last Financial Year</option>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> From: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-4 control-label"> To: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- /.box-body -->
                                
                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit"  value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <!--<button type="submit" value="create_report" disabled name="create_report" class="btn bg-purple hide pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>-->
                                        <!--<button type="submit" value="create_excel" disabled name="create_excel" class="btn bg-olive hide pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button> -->
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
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
											<th  style="text-align: center"><?php echo $from;?> - <?php echo $to;?> </th>
											<th  style="text-align: center"><?php echo $from2;?> - <?php echo $to2;?> </th>
											<th  style="text-align: center">Rs. Change </th>
											<th  style="text-align: center">% Change </th>
										</tr>	
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0; 
                                        $subNameLastAmount = 0;
                                        $subNameFirstAmount = 0;
										$subNameLastAmount2 = 0;
                                        $subNameFirstAmount2 = 0;
                                        $typeAmount = 0;
                                        $typeAmount2 = 0;
//                                        $reportTotal = 0;
                                        
                                        $total_income = 0;
                                        $total_cogs = 0;
                                        $total_expences = 0;
                                        $total_other_income = 0;
                                        $total_other_expences = 0;
                                        
                                        $netProfit = 0;
                                        $grossProfit = 0;
                                        $otheIncomeAmount = 0;
                                        $otheExpenceAmount = 0;
                                        
                                        $total_income2 = 0;
                                        $total_cogs2 = 0;
                                        $total_expences2 = 0;
                                        $total_other_income2 = 0;
                                        $total_other_expences2 = 0;
                                        
                                        $netProfit2 = 0;
                                        $grossProfit2 = 0;
                                        $otheIncomeAmount2 = 0;
                                        $otheExpenceAmount2 = 0;
                                        
                                        $type = '';
                                        $previousType = '';
                                        $SubNameFirst = '';
                                        $subNameLast = '';
                                        $count = count($table_data);

                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {
                                                $i++;
                                                $one_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                                $subNameLastAmount = $t_data->other1;
                                                $subNameLastAmount2 = $t_data->newother1;
                                                $type = $t_data->accounttype;
                                                $SubNameFirst = $t_data->Sub1;
                                                $subNameLast = $t_data->accountName;
                                                
                                                if ($type == "Income" || $type == "Other Income"){
                                                    // to get real Value Its Mines  Making Plus Value 
                                                    $subNameLastAmount = $subNameLastAmount * -1;
                                                    $subNameLastAmount2 = $subNameLastAmount2 * -1;
                                                }
                                                if ($i == 1){  // Only For the First Row  
                                                    ?>
                                                        <tr>
                                                            <td><b><?php echo $type; ?></b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    <?php
                                                }
                                                
                                                if($i > 1){
                                                $previousType = $table_data[($i - 2)]->accounttype;
                                                }
                                                if( ($previousType == $type) || ($i == 1) ){
                                                    if ($SubNameFirst == $subNameLast){ // if only it has subNameOne
                                                        ?>
                                                            <tr>
                                                                <!--<td> <?php // echo '$pT='.($i-2).' '.$previousType.' $T= '.$type. $one_tab.$subNameLast; ?></td>-->
                                                                <td> <?php echo $one_tab.$subNameLast; ?></td>
                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount2,'2','.',','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format(($subNameLastAmount-$subNameLastAmount2),'2','.',','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format((($subNameLastAmount-$subNameLastAmount2)/$subNameLastAmount2)*100,'2','.',','); ?>%</td>
                                                            </tr>
                                                        <?php
                                                    }
                                                    else{   //  if it has a second subname                                                    
                                                        
                                                            if($table_data[($i - 2)]->Sub1 != $SubNameFirst){ ?> 
                                                                <tr>
                                                                    <td><b><?php echo $one_tab.$SubNameFirst; ?></b></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                            <?php  } ?>
                                                            <tr>
                                                                <td> <?php echo $one_tab.$one_tab.$subNameLast; ?></td>
                                                                <td style="text-align: right" ><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
                                                                <td style="text-align: right" ><?php echo number_format($subNameLastAmount2,'2','.',','); ?></td>
                                                                <td style="text-align: right" ><?php echo number_format($subNameLastAmount-$subNameLastAmount2,'2','.',','); ?></td>
                                                                <td style="text-align: right" ><?php echo number_format((($subNameLastAmount-$subNameLastAmount2)/$subNameLastAmount2)*100,'2','.',','); ?>%</td>
                                                            </tr> 
                                                        <?php
                                                        $subNameFirstAmount  += $subNameLastAmount;
                                                        
                                                        if( ($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)){ ?> 
                                                                    <tr>
                                                                        <!--<td><b><?php // echo $table_data[($i + 1)]->Sub1.'  '.$SubNameFirst; ?></b></td>-->
                                                                        <td><b><?php echo $one_tab.'Total '.$SubNameFirst; ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount,'2','.',','); ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount2,'2','.',','); ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount-$subNameFirstAmount2,'2','.',','); ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format((($subNameFirstAmount-$subNameFirstAmount2)/$subNameFirstAmount2)*100,'2','.',','); ?>%</b></td>
                                                                    </tr>
                                                        <?php 
                                                            $subNameFirstAmount = 0;
                                                        }
                                                    }
                                                    $typeAmount += $subNameLastAmount;
                                                    $typeAmount2 += $subNameLastAmount2;
                                                } 
                                                else { // if new type 
                                                    
                                                ?>
                                                    <tr>
                                                        <td><b><?php echo 'Total '. $previousType; ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount2,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount-$typeAmount2,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format((($typeAmount-$typeAmount2)/$typeAmount2)*100,'2','.',','); ?>%</b></td>
                                                    </tr>
                                                <?php
                                                    
                                                
                                                    if($previousType == 'Income'){
                                                        $total_income2 = $typeAmount2;
                                                        $total_income = $typeAmount;
                                                    }
                                                    if($previousType == 'Cost of Goods Sold'){
                                                        $total_cogs2 = $typeAmount2;
                                                        $total_cogs = $typeAmount;
                                                    }
                                                    if($previousType == 'Expense' ){
                                                        
                                                        $total_expences2 = $typeAmount2;
                                                        $total_expences = $typeAmount;
                                                    }
                                                    if($previousType == 'Other Income'){
                                                        $total_other_income2 = $typeAmount2;
                                                        $total_other_income = $typeAmount;
                                                    }
//                                                    if($type == 'Other Expense'){
//                                                        $total_other_expences = $typeAmount;
//                                                    }
                                                    
                                                    $typeAmount2 = 0;
                                                    $typeAmount = 0;
                                                    
                                                    if (($previousType == "Cost of Goods Sold" && $type == "Expense") 
                                                            || ($previousType == "Income" && $type == "Expense") 
                                                            || ($previousType == "Income" && $type == "Other Income") 
                                                            || ($previousType == "Income" && $type == "Other Expense") 
                                                            || ($previousType == "Cost of Goods Sold" && $type == "Other Income") 
                                                            || ($previousType == "Cost of Goods Sold" && $type == "Other Expense")){
                                                         ?> 
                                                            <tr>
                                                                <td colspan="4"></td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><?php echo 'Gross Profit '; ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(($total_income-$total_cogs),'2','.',','); ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(($total_income2-$total_cogs2),'2','.',','); ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(($total_income-$total_cogs)-($total_income2-$total_cogs2),'2','.',','); ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(((($total_income-$total_cogs)-($total_income2-$total_cogs2))/($total_income2-$total_cogs2))*100,'2','.',','); ?>%</b></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="4"></td>
                                                            </tr>
                                                        <?php 
                                                    }
                                                    if (($previousType == "Expense" && $type == "Other Income") 
//                                                            || ($previousType == "Income" && $type == "Expense") 
                                                            || ($previousType == "Income" && $type == "Other Income") 
                                                            || ($previousType == "Income" && $type == "Other Expense") 
                                                            || ($previousType == "Cost of Goods Sold" && $type == "Other Income") 
                                                            || ($previousType == "Cost of Goods Sold" && $type == "Other Expense") 
                                                            || ($previousType == "Expense" && $type == "Other Expense")){
//                                                         ?> 
                                                            <tr>
                                                                <td colspan="3"></td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><?php echo 'Net Ordinary Income '; ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(($total_income - $total_cogs - $total_expences),'2','.',','); ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(($total_income2 - $total_cogs2 - $total_expences2),'2','.',','); ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(($total_income - $total_cogs - $total_expences)-($total_income2 - $total_cogs2 - $total_expences2),'2','.',','); ?></b></td>
                                                                <td style="text-align: right" ><b><?php echo number_format(((($total_income - $total_cogs - $total_expences)-($total_income2 - $total_cogs2 - $total_expences2))/($total_income2 - $total_cogs2 - $total_expences2))*100,'2','.',','); ?>%</b></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="4"></td>
                                                            </tr>
                                                        <?php 
                                                    }
                                                    
                                                    ?>
                                                        <tr> 
                                                            <td colspan="4"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b><?php echo $type; ?></b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    <?php
                                                    
                                                        if ($SubNameFirst == $subNameLast){ // if only it has subNameOne
                                                            ?>
                                                                <tr>
                                                                    <!--<td> <?php // echo '$pT='.($i-2).' '.$previousType.' $T= '.$type. $one_tab.$subNameLast; ?></td>-->
                                                                    <td> <?php echo $one_tab.$subNameLast; ?></td>
                                                                    <td style="text-align: right"><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
                                                                    <td style="text-align: right"><?php echo number_format($subNameLastAmount2,'2','.',','); ?></td>
                                                                    <td style="text-align: right"><?php echo number_format($subNameLastAmount-$subNameLastAmount2,'2','.',','); ?></td>
                                                                    <td style="text-align: right"><?php echo number_format((($subNameLastAmount-$subNameLastAmount2)/$subNameLastAmount2)*100,'2','.',','); ?>%</td>
                                                                </tr>
                                                            <?php
                                                        }
                                                        else{   //  if it has a second subname
                                                            if($table_data[($i - 2)]->Sub1 != $SubNameFirst){ ?> 
                                                                <tr>
                                                                    <td><b><?php echo $one_tab.$SubNameFirst; ?></b></td>
                                                                    <td></td>
                                                                </tr>
                                                            <?php  } ?>
                                                                <tr>
                                                                    <td> <?php echo $one_tab.$one_tab.$subNameLast; ?></td>
                                                                    <td style="text-align: right" ><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
                                                                    <td style="text-align: right" ><?php echo number_format($subNameLastAmount2,'2','.',','); ?></td>
                                                                    <td style="text-align: right" ><?php echo number_format($subNameLastAmount-$subNameLastAmount2,'2','.',','); ?></td>
                                                                    <td style="text-align: right" ><?php echo number_format((($subNameLastAmount-$subNameLastAmount2)/$subNameLastAmount2)*100,'2','.',','); ?>%</td>
                                                                </tr> 
                                                            <?php
                                                            $subNameFirstAmount2  += $subNameLastAmount2;
                                                            $subNameFirstAmount  += $subNameLastAmount;
                                                            
                                                            if( ($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)){ ?> 
                                                                    <tr>
                                                                        <td><b><?php echo $one_tab.'Total '.$SubNameFirst; ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount,'2','.',','); ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount2,'2','.',','); ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount-$subNameFirstAmount2,'2','.',','); ?></b></td>
                                                                        <td style="text-align: right" ><b><?php echo number_format((($subNameFirstAmount-$subNameFirstAmount2)/$subNameFirstAmount2)*100,'2','.',','); ?>%</b></td>
                                                                    </tr>
                                                            <?php 
                                                                $subNameFirstAmount2 = 0;
                                                                $subNameFirstAmount = 0;
                                                            }
                                                        }
                                                        $typeAmount2 += $subNameLastAmount2;
                                                        $typeAmount += $subNameLastAmount;
                                                        
                                                        continue;
    //                                                    break;
                                                }
                                                
                                            ?>

                                            <?php


                                        } // end of for loop 
                                        if ($type == 'Other Income') {
                                            $total_other_income2 = $typeAmount2;
                                            $total_other_income = $typeAmount;
                                        }
                                        if($type == 'Other Expense'){
                                            $total_other_expences2 = $typeAmount2;
                                            $total_other_expences = $typeAmount;
                                        }
                                        
                                        if($type == 'Expense'){
                                            $total_expences2 = $typeAmount2;
                                            $total_expences = $typeAmount;
                                        }
                                        if($type == 'Income'){
                                            $total_income2 = $typeAmount2;
                                            $total_income = $typeAmount;
                                        }
                                        if($type == 'Cost of Goods Sold'){
                                            $total_cogs2 = $typeAmount2;
                                            $total_cogs = $typeAmount;
                                        }
                                        
                                        
//                                        $total_other_expences = $typeAmount;
//                                        $net_income = $total_income - $total_cogs - $total_expences + $total_other_income - $total_other_expences ;
//                                        echo $total_income ."[total_income]". $total_cogs ."[total_cogs]".  $total_expences ."[total_expences]".  $total_other_income ."[total_other_income]".  $total_other_expences ."[total_other_expences]";
                                        $net_income = ($total_income - $total_cogs - $total_expences) + $total_other_income - $total_other_expences;
                                        $net_income2 = ($total_income2 - $total_cogs2 - $total_expences2) + $total_other_income2 - $total_other_expences2;
                                        ?>
                                                <tr>
                                                    <td><b><?php echo 'Total '. $type; ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($typeAmount,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($typeAmount2,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($typeAmount-$typeAmount2,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format((($typeAmount-$typeAmount2)/$typeAmount2)*100,'2','.',','); ?>%</b></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center" colspan="3"></td>
                                                </tr>
                                                <tr>
                                                    <td styles="text-align: center"><b>Total  Profit / Loss</b></td>
                                                    <td style="text-align: right" ><b><?php echo number_format($net_income,'2','.',','); ?></b></td>
                                                    <td style="text-align: right" ><b><?php echo number_format($net_income2,'2','.',','); ?></b></td>
                                                    <td style="text-align: right" ><b><?php echo number_format($net_income-$net_income2,'2','.',','); ?></b></td>
                                                    <td style="text-align: right" ><b><?php echo number_format((($net_income-$net_income2)/$net_income2)*100,'2','.',','); ?>%</b></td>
                                                    <!--<td style="text-align: right" ><b><?php // echo '-'. number_format($typeAmount,'2','.',','); ?></b></td>-->
                                                </tr>
                                        <?php
                                    } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php 
//                    echo $total_income .'$total_income<br>';
//                    echo $total_cogs .' $total_cogs<br>';
//                    echo $total_expences .' $total_expences<br>';
//                    echo $total_other_income .' $total_other_income<br>';
//                    echo $total_other_expences .' $total_other_expences<br>';
                    ?>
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