<link href="<?php echo base_url()?>/assets/plugins/select2/select2.min.css" rel="stylesheet" type="text/css" />
<script src="<?php echo base_url()?>/assets/plugins/select2/select2.full.min.js" type="text/javascript"></script>

<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow b{
        margin-top: 4px;

    }
    .select2-container--default .select2-selection--single
    {
        border: 1px solid rgba(0,0,0,0.2);
        border-radius: 0px;
        height: 34px;
        padding-top: 6px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{
        top: -2px
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Settlement Of Bills Report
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
                            <form class="form-horizontal" action="<?php echo base_url('Report/submitSettlementOfBillsReport'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <script>
                                            window.onload = change_datePickers;
                                            function change_datePickers(){
                                                var value = $('#dates').val();
                                                var from, to;
                                                var today = new Date();

                                                var dd = today.getDate();
                                                if(dd<10) dd= '0'+dd;

                                                var mm = today.getMonth()+1; //January is 0!

                                                var yyyy = today.getFullYear();
                                                today_date = yyyy+'-'+mm+'-'+dd;

                                                if(value === "All"){ // ok
//                                                    if(mm<10) mm= '0'+mm;
                                                    from = "<?php echo $this->superFrom;?>";
                                                    to = today_date;
                                                }
                                                if(value === "Today"){ // ok
                                                    if(mm<10) mm= '0'+mm;
                                                    today_date = yyyy+'-'+mm+'-'+dd;
                                                    from = today_date;
                                                    to = today_date;
                                                }
                                                if(value === "This Month"){
                                                    if(mm<10) mm= '0'+mm;
                                                    from = yyyy+'-'+mm+'-01';
                                                    var last_day = new Date(yyyy, mm, 0).getDate();
                                                    to = yyyy+'-'+(mm)+'-'+last_day;
                                                }
                                                if(value === "This Week"){
                                                    var day = today.getDay();
//                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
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

                                                if(value === "This Quarter" ){
                                                    if(mm === 1 || mm === 2 || mm === 3){
                                                        var temp_mm = '01';
                                                        var temp_yy  = yyyy;
                                                        var temp_mm_to = '03';
                                                        var temp_yy_to = yyyy;

                                                    } else if(mm === 4 || mm === 5 || mm === 6){
                                                        var temp_mm = '04';
                                                        var temp_yy  = yyyy;
                                                        var temp_mm_to = '06';
                                                        var temp_yy_to = yyyy;

                                                    } else if(mm === 7 || mm === 8 || mm === 9){
                                                        var temp_mm = '07';
                                                        var temp_yy  = yyyy;
                                                        var temp_mm_to = '09';
                                                        var temp_yy_to = yyyy;

                                                    }
                                                    else if(mm === 10 || mm === 11 || mm === 12) {
                                                        var temp_mm = '10';
                                                        var temp_yy  = yyyy;
                                                        var temp_mm_to = 12;
                                                        var temp_yy_to = yyyy;
                                                    }

                                                    var last_day_from = new Date(temp_yy, temp_mm, 0).getDate();
                                                    from = temp_yy+'-'+ temp_mm +'-01';
                                                    var last_day_to = new Date(temp_yy_to, temp_mm_to, 0).getDate();
                                                    to = temp_yy_to+'-'+ temp_mm_to +'-'+last_day_to;
                                                }

                                                if(value === "Last Quarter"){
                                                    if(mm === 1 || mm === 2 || mm === 3){
                                                        var temp_mm = '10';
                                                        var temp_yy  = yyyy-1;
                                                        var temp_mm_to = 12;
                                                        var temp_yy_to = yyyy-1;

                                                    } else if(mm === 4 || mm === 5 || mm === 6){
                                                        var temp_mm = '01';
                                                        var temp_yy  = yyyy;
                                                        var temp_mm_to = '03';
                                                        var temp_yy_to = yyyy;

                                                    } else if(mm === 7 || mm === 8 || mm === 9){
                                                        var temp_mm = '04';
                                                        var temp_yy  = yyyy;
                                                        var temp_mm_to = '06';
                                                        var temp_yy_to = yyyy;

                                                    }
                                                    else if(mm === 10 || mm === 11 || mm === 12) {
                                                        var temp_mm = '07';
                                                        var temp_yy  = yyyy;
                                                        var temp_mm_to = '09';
                                                        var temp_yy_to = yyyy;
                                                    }
                                                    var last_day_from = new Date(temp_yy, temp_mm, 0).getDate();
                                                    from = temp_yy+'-'+ temp_mm +'-01';
                                                    var last_day_to = new Date(temp_yy_to, temp_mm_to, 0).getDate();
                                                    to = temp_yy_to+'-'+ temp_mm_to +'-'+last_day_to;
                                                }

                                                if(value === "This Financial Year"){
//                                                    var d1 = new Date();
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
                                                    <option value="All" <?php if($dates == 'All' ) {echo 'selected';} ?> >All</option>
                                                    <option value="Today" <?php if($dates == 'Today' ) {echo 'selected';} ?> >Today</option>
                                                    <option value="This Month" <?php if($dates == 'This Month' ) {echo 'selected';} ?> >This Month</option>
                                                    <option value="Last Month" <?php if($dates == 'Last Month' ) {echo 'selected'; }?> >Last Month</option>
                                                    <option value="This Quarter" <?php if($dates == 'This Quarter' ) { echo 'selected'; }?> >This Quarter</option>
                                                    <option value="Last Quarter" <?php if($dates == 'Last Quarter' ) {echo 'selected';} ?> >Last Quarter</option>
                                                    <option value="This Financial Year" <?php if($dates == 'This Financial Year' ) {echo 'selected';} ?> >This Financial Year</option>
                                                    <option value="Last Financial Year" <?php if($dates == 'Last Financial Year' ) {echo 'selected';} ?> >Last Financial Year</option>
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

                                <div class="">
                                    <div class="col-sm-4 " style="">
                                        <label for="venName" class="col-sm-3 control-label ">Vendor:
                                            <!--<span style="color:red;" >*</span>-->
                                        </label>
                                        <div class="col-sm-9">
                                            <select name="vender"  id="vender" class="form-control selectize" style="width: 196px;">
                                                <option value="All" <?PHP if($venName=="All"){ echo 'selected';}?>>All</option>
                                                <?PHP foreach ($listVendor as $vendor_name){?>
                                                    <option value="<?PHP echo $vendor_name->venderName;?>" <?PHP if($venName==$vendor_name->venderName){ echo 'selected';}?>><?PHP echo $vendor_name->venderName;?></option>
                                                <?PHP }?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 hide">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-4 control-label"> Site: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <select name="site"  id="site" class="form-control required"  >
                                                    <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                                                    <option value="Unclassified" <?php if($site_selected == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                                                    <?php if(!empty($sites) ){
                                                        foreach($sites as $site){ ?>
                                                            <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected ) {echo 'selected';} ?>  > <?php  echo $site->siteName; ?></option>
                                                        <?php } }?>
                                                </select>
                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.box-body -->


                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat" onclick="setTimeout1();"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <!--                                        window.top.location.href='--><?PHP //echo base_url('Report_three/OutputScheduleReport');?><!--'-->
<!--                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat" onclick="setTimeout1();"><i class="fa fa-file-pdf-o"></i> Convert to CSV</button>-->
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
                                        <!--                                        <th style="text-align: center" >Tax Type</th>-->
                                        <th style="text-align: center" >GRN Date</th>
                                        <th style="text-align: center" >GRN Number</th>
                                        <th style="text-align: center" >Amount</th>
                                        <!--<th style="text-align: center" >Memo</th>-->
                                        <th style="text-align: center" >Chq Number</th>
                                        <th style="text-align: center" >Chq Date</th>
                                        <th style="text-align: center" >Chq Amount</th>
                                        <!--<th style="text-align: center" >Qty</th>-->
                                        <th style="text-align: center" >Ref No</th>
                                        <th style="text-align: center" >Amount</th>
                                        <th style="text-align: center" >Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $i = 0;

                                    $type = '';
                                    $previousType = '';
                                    //                                        $total_amount = 0;
                                    $total_balance = 0;
                                    $total_tax_amount = 0;
                                    $total_InPut_net_amount = 0;
                                    $total_InPut_tax_amount = 0;
                                    $total_OutPut_net_amount = 0;
                                    $total_OutPut_tax_amount = 0;
                                    $all_output_total=0;
                                     $today          =   date("Y-m-d");

                                    if (!empty($table_data)) {
                                        foreach ($table_data as $t_data) {
                                            $i++;
                                            $type = $t_data->TaxType;

                                            if ($i == 1){  // Only For the First Row

//                                                    continue;
                                            }// end of first row


                                            // for other rows
                                            IF($i>1){
                                                $previousType = $table_data[($i - 2)]->TaxType;
                                            }
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                                            if( ($i == 1)  || ($previousType == $type) ){
                                                $total_balance += $t_data->NetAmount;
                                                $total_tax_amount += $t_data->{'VAT Amount'};
//                                                    $total_qty += $t_data->Qty;
                                                ?>
                                                <tr>
                                                    <!--                                                    <td>  </td>-->
                                                    <td style="text-align: center;background-color: <?php if ($t_data->GRNDate > $today) {echo $this->highlightedColor;} ?>" > <?php echo $t_data->GRNDate; ?></td>
                                                    <td style="text-align: center;" > <?php echo $t_data->GRNNo; ?></td>
                                                    <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                                    <td style="text-align: right;"> <?php $all_input_total+=$t_data->GRNAmt; echo number_format($t_data->GRNAmt,2); ?></td>
                                                    <td style="text-align: center;"> <?php echo $t_data->chqNo; ?></td>
                                                    <td style="text-align: center;"> <?php echo $t_data->chqDate; ?></td>
                                                    <td style="text-align: right"> <?php $all_output_total+=$t_data->chqAmt; echo number_format($t_data->chqAmt,'2','.',','); ?></td>
                                                    <td style="text-align: center"> <?php echo $t_data->refNo; ?></td>
                                                    <td style="text-align: right;"> <?php echo number_format($t_data->disAmt,'2','.',','); ?></td>
                                                    <td class="text-blue text-right">
                                                        <?PHP if ($t_data->Type=='GRN'){?>

                                                            <a type="button" href="<?php echo base_url('Grn_control/selectUpdate') . '/' . $t_data->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }else if($t_data->Type=='General Journal'){?>

                                                            <a type="button" href="<?php echo base_url('journal_controll/selectUpdate').'/'.$t_data->No; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }else if($t_data->Type=='Sales Return'){?>

                                                            <a type="button" href="<?php echo base_url('customer_controll/Sales_return_controll/selectUpdate') . '/' . $t_data->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }else if($t_data->Type=='Cash Sales'){?>

                                                            <a type="button" href="<?php echo base_url('customer_controll/Cash_invoice_controll/selectUpdate') . '/' . $t_data->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }?>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                            else { // if new type


//                                                echo $previousType;
                                                if($previousType == 'InPut'){

//                                                    echo $previousType.'<br>';
                                                    $total_InPut_net_amount = $total_balance;
                                                    $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
                                                }
                                                else if($previousType == 'OutPut'){
//                                                    exit('opdfgfdgfggd');
                                                    $total_OutPut_net_amount = $total_balance;
                                                    $total_OutPut_tax_amount = $total_tax_amount;
//                                                    echo $previousType.'<br>';
//                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
                                                }

                                                $total_balance = 0;
                                                $total_tax_amount = 0;
                                                $total_balance += $t_data->NetAmount;
                                                $total_tax_amount += $t_data->{'VAT Amount'};
//                                                print_r($total_balance);



                                                ?>
                                                <tr>
                                                    <!--                                                    <td>  </td>-->
                                                    <td style="text-align: center;"> <?php echo $t_data->GRNDate; ?></td>
                                                    <td style="text-align: right" > <?php echo $t_data->GRNNo; ?></td>
                                                    <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                                    <td style="text-align: right;"> <?php $all_input_total+=$t_data->GRNAmt; echo number_format($t_data->GRNAmt,2); ?></td>
                                                    <td style="text-align: center;"> <?php echo $t_data->chqNo; ?></td>
                                                    <td style="text-align: center;"> <?php echo $t_data->chqDate; ?></td>
                                                    <td style="text-align: right"> <?php $all_output_total+=$t_data->chqAmt; echo number_format($t_data->chqAmt,'2','.',','); ?></td>
                                                    <td style="text-align: right"> <?php echo $t_data->refNo; ?></td>
                                                    <td style="text-align: right;"> <?php echo number_format($t_data->disAmt,'2','.',','); ?></td>
                                                    <td class="text-blue text-right">
                                                        <?PHP if ($t_data->Type=='GRN'){?>

                                                            <a type="button" href="<?php echo base_url('Grn_control/selectUpdate') . '/' . $t_data->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }else if($t_data->Type=='General Journal'){?>

                                                            <a type="button" href="<?php echo base_url('journal_controll/selectUpdate').'/'.$t_data->No; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }else if($t_data->Type=='Sales Return'){?>

                                                            <a type="button" href="<?php echo base_url('customer_controll/Sales_return_controll/selectUpdate') . '/' . $t_data->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }else if($t_data->Type=='Cash Sales'){?>

                                                            <a type="button" href="<?php echo base_url('customer_controll/Cash_invoice_controll/selectUpdate') . '/' . $t_data->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?PHP }?>

                                                    </td>
                                                </tr>
                                                <?php
                                                continue;
                                                //                                                    break;
                                            }

                                            ?>

                                            <?php


                                        } // end of for loop
                                        if($previousType == 'InPut'){

                                            $total_InPut_net_amount = $total_balance;
                                            $total_InPut_tax_amount = $total_tax_amount;
                                        }
                                        else if($previousType == 'OutPut'){

                                            $total_OutPut_net_amount = $total_balance;
                                            $total_OutPut_tax_amount = $total_tax_amount;

                                        }
                                        ?>

                                        <tr>
                                            <td style="text-align: center" colspan="9"></td>
                                        </tr>
                                        <tr>
                                            <td styles="text-align: center"><b>Total </b></td>
                                            <td></td>
                                            <td style="text-align: right" ><b><u><?php echo number_format( ($all_input_total),'2','.',','); ?></u></b></td>
                                            <td style="text-align: center" colspan="2"></td>
                                            <td style="text-align: right" ><b><u><?php echo number_format( $all_output_total,'2','.',','); ?></u></b></td>
                                        </tr>
                                        <?php
                                    } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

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

    $(document).ready(function () {
       $('.selectize').select2();
    });

    function setTimeout1() {

        setTimeout(function() {
            window.top.location.href="<?PHP echo base_url('Report_three/OutputScheduleReport');?>";
        }, 2000);
    }
</script>