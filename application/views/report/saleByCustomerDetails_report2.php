<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Sales Report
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
                            <form class="form-horizontal" action="<?php echo base_url('Report_sales/submitsaleByCustomerDetailsReport'); ?>" method="post">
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
                                                if(value === "All"){ // ok
                                                    from = "1900-01-01";
                                                    to = today_date;
                                                }
                                                if(value === "Today"){ // ok
                                                    from = today_date;
                                                    to = today_date;
                                                }
                                                if(value === "This Month"){
                                                    from = yyyy+'-'+mm+'-01';
//                                                    var last_day = new Date(yyyy, mm, 0).getDate();
//                                                    to = yyyy+'-'+mm +'-'+last_day;
                                                     var last_day = new Date(yyyy, mm, 0).getDate(); 
                                                    to = yyyy+'-'+(mm)+'-'+last_day;
//                                                    to = today_date;
                                                }
                                                if(value === "This Week"){
                                                    
//                                                    var d = new Date();
                                                    //alert(d);
                                                    //get no of the day of this week
                                                    var day = today.getDay();
//                                                    console.log('day= '+ day);
//                                                    alert(day);
//                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                                                    var diff = today.getDate() - day; 
//                                                    alert(today.getDate());
//                                                    console.log('diff= '+ diff);
//                                                    alert(diff);
                                                    //alert(d.setDate(diff));
                                                    var x = new Date(today.setDate(diff));
//                                                    alert(diff);
//                                                    alert(x);
//                                                    console.log(x);
//                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                    from = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                    to = today_date;
                                                }
                                                if(value === "Last Week"){
                                                    
                                                   var day = today.getDay();
                                                   var day2 = day + 7;
                                                   day += 1;
//                                                   console.log('day= '+ day);
//                                                   console.log('day2= '+ day2);
//                                                    alert(day);

                                                    var diff = today.getDate() - day;
                                                    var diff2 = today.getDate() - day2;
                                                    //alert(d.setDate(diff));
//                                                    console.log('today= '+ today);
//                                                    console.log( '');
//                                                    console.log('diff = '+ diff );
                                                    var x = new Date(today.setDate(diff));
//                                                    console.log('new Date(today.setDate(diff)) ' );
//                                                    console.log('today1= '+ today);
//                                                    console.log('new Date x '+x);
                                                    today = new Date();
                                                    var x2 = new Date(today.setDate(diff2));
//                                                    console.log( '');
//                                                    console.log('new Date(today.setDate(diff2)) ' );
//                                                    console.log('diff2= '+ diff2);
//                                                    console.log('today2= '+ today);
//                                                    console.log('new Date x2 '+x2);
//                                                    alert(diff);
//                                                    alert(x);
//                                                    console.log('-----------------------------------');
//                                                    console.log('today= '+ today);
//                                                    console.log(new Date(today.setDate(-8)));
//                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                    from = x2.getFullYear()+ '-' + (x2.getMonth() + 1) + '-' + x2.getDate();
                                                    to = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                }
                                                if(value === "Last Month"){
//                                                    alert(mm);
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
//                                                    var d1 = new Date();
                                                    var d2 = new Date( yyyy +'-04-01');
                                                    if(today.getTime() <= d2.getTime()){
                                                        from = (yyyy-1)+'-04-01';
                                                        to =  yyyy +'-03-31';
//                                                        console.log('today lt');
                                                    } else {
                                                        from = yyyy+'-04-01';
                                                        to = (yyyy+1)+'-03-31';
//                                                        console.log('today gt');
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
//                                                    from = (yyyy-1)+'-04-01';
//                                                    to = (yyyy)+'-03-31';
                                                }                                                
//                                                console.log(from);
//                                                console.log(to);
                                                $('#from').val(from);
                                                $('#to').val(to);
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
                                                    <option value="This Week" <?php if($dates == 'This Week' ) {echo 'selected';} ?> >This Week</option>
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
                                
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Customer:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9">
                                                <select name="customer"  id="customer" class="form-control required"  >
                                                    <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                                                    <?php if(!empty($customers)){
                                                        foreach($customers as $cus){ ?> 
                                                         <option value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer ) {echo 'selected'; }?>  > <?php  echo $cus->cusName; ?></option>
                                                    <?php } } ?> 
                                                </select> 
                                                <?php echo form_error('customer'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> Class: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <select name="class"  id="class" class="form-control required"  >
                                                    <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                                                    <option value="Unclassified" <?php if($class == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                                                    <?php if(!empty($classes) ){
                                                        foreach($classes as $cls){ ?> 
                                                         <option value="<?php  echo $cls->className; ?>"  <?php if($cls->className == $class ) {echo 'selected';} ?>  > <?php  echo $cls->className; ?></option>
                                                    <?php } }?> 
                                                </select> 
                                                <?php echo form_error('class'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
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
                                        <!--<button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>-->
                                        <button type="button" data-table="export_tbl" data-table-cols="15" data-table-export-name="Sales Report OLD" data-table-export-heading="Sales Report OLD From - <?php echo $from;?> : To - <?php echo $to;?> : Filters [Site : <?php echo $site_selected;?> , Class : <?php echo $class;?> ,Customer : <?php echo $customer;?> ]" value="create_report" name="create_report" class="excel-export btn bg-green btn-flat pull-right"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                        <!--<hr>-->
                        </div>                        
                    </div> 
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body" style="overflow-x: scroll;">
                                <table id="export_tbl" style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center" >Customer</th>
                                            <th style="text-align: center" >Type</th>
                                            <th style="text-align: center" >Date</th>
                                            <th style="text-align: center" >Number</th>
                                            <th style="text-align: center" >Class</th>
                                            <th style="text-align: center" >Site</th>
                                            <th style="text-align: center" >Item</th>
											<th style="text-align: center" >Rep</th>
                                            <th style="text-align: center" >Qty</th>
                                            <th style="text-align: center" >Sales.Pr</th>
                                            <th style="text-align: center" hidden  class="remove hidden" >Sales.Amt</th>
                                            <th style="text-align: center" >Dis.Rt</th>
                                            <th style="text-align: center" hidden  class="remove hidden" >Dis.Amt</th>

                                            <th style="text-align: center" >Cost. Rt</th>
                                            <th style="text-align: center" hidden  class="remove hidden" >Cost. Amt</th>
                                            <th style="text-align: center" >GP</th>
                                            <th style="text-align: center" >Amount</th>
                                            <th  class="remove hidden"  style="text-align: center" >Balance</th>
                                            <th style="text-align: center" class="remove" >Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;                                        
                                        
                                        $type = '';
                                        $total_amount = 0;
                                        $total_balance = 0;
                                        $total_qty = 0;
                                        $final_total_qty = 0;
                                        $gpsumval = 0;
                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {
                                                $i++;
                                                $type = $t_data->Customer;

                                                $spval = 0;
                                                $daval = 0;
                                                $costval = 0;
                                                $gpval = 0;

                                                
                                                if ($i == 1){  // Only For the First Row  
                                                    ?>
<!--                                                        <tr>-->
<!--                                                            <td><b>--><?php //echo $type; ?><!--</b></td>-->
<!--                                                            <td colspan="12"></td>-->
<!--                                                        </tr>-->
                                                    <?php
//                                                    continue;
                                                }// end of first row
                                                
                                                
                                                // for other rows
                                                IF($i>1){
                                                    $previousType = $table_data[($i - 2)]->Customer;
                                                }
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                                                if( ($i == 1)  || ($previousType == $type) ){
                                                    $total_balance += $t_data->ItemTotalAmount;
                                                    $total_qty += $t_data->Qty;


                                                    //gp calculation------------------------------------
                                                    if(empty($t_data->rate)){ $spval = 0;}else{$spval = (float)$t_data->rate*$t_data->Qty;}
                                                    if(empty($t_data->disamt)){ $daval = 0; }else{$daval = (float)$t_data->disamt;}
                                                    if(empty($t_data->average_cost)){ $costval = 0; }else{$costval = (float)$t_data->average_cost*$t_data->Qty;}

                                                    $gpval = $spval - $daval - $costval;
                                                    $gpsumval = $gpsumval + $gpval;
                                                        ?>
                                                    <tr>
                                                        <td><?php echo $type; ?>  </td>
                                                        <td> <?php echo $t_data->Type; ?></td>
                                                        <td> <?php echo $t_data->Date; ?></td>
                                                        <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                                        <td> <?php echo $t_data->Class; ?></td>
                                                        <td> <?php echo $t_data->Site; ?></td>
                                                        <td> <?php echo $t_data->Item; ?></td>
                                                        <td> <?php echo $t_data->Rep; ?></td>
                                                        <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                                        <td style="text-align: right"> <?php echo number_format($t_data->rate,2); ?></td>
                                                        <td style="text-align: right"  class="remove hidden" > <?php echo number_format($t_data->rate * $t_data->Qty,2); ?></td>
                                                        <td style="text-align: right"> <?php echo number_format($t_data->disamt/ $t_data->Qty,2); ?></td>
                                                        <td style="text-align: right"  class="remove hidden" > <?php echo number_format($t_data->disamt,2); ?></td>

                                                        <td style="text-align:right"> <?php echo number_format($t_data->average_cost,2); ?></td>
                                                        <td style="text-align:right"  class="remove hidden" > <?php echo number_format($t_data->average_cost* $t_data->Qty,2); ?></td>
                                                        <td style="text-align:right"> <?php echo number_format($t_data->rate-($t_data->disamt/ $t_data->Qty)-$t_data->average_cost,2); ?></td>

                                                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                                        <td class="remove hidden" style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                                        <td style="text-align: center" class="remove">
                                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="type" value="<?php echo $t_data->Type; ?>" >
                                                                <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id2; ?>" >-->
                                                                <input type="hidden" name="serialNo" value="<?php echo $t_data->SerialNo; ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                        <?php
                                                    if($t_data->type=="Credit Memo"){
                                                        $final_total_qty_new    -=   $t_data->Qty;
                                                        $final_total_amount_new    -=   $t_data->Qty*$t_data->rate;
                                                        $final_total_avg_new    -=   $t_data->Qty*$t_data->average_cost;
                                                        $final_total_discount_new    -=   $t_data->disamt;
                                                    }else{
                                                        $final_total_qty_new    +=   $t_data->Qty;
                                                        $final_total_amount_new    +=   $t_data->Qty*$t_data->rate;
                                                        $final_total_avg_new    +=   $t_data->Qty*$t_data->average_cost;
                                                        $final_total_discount_new    +=   $t_data->disamt;
                                                    }
                                                } 
                                                else { // if new type 
                                                    //gp calculation------------------------------------
                                                    if(empty($t_data->rate)){ $spval = 0;}else{$spval = (float)$t_data->rate*$t_data->Qty;}
                                                    if(empty($t_data->disamt)){ $daval = 0; }else{$daval = (float)$t_data->disamt;}
                                                    if(empty($t_data->average_cost)){ $costval = 0; }else{$costval = (float)$t_data->average_cost*$t_data->Qty;}

                                                    $gpval = $spval - $daval - $costval;
                                                    $gpsumval = $gpsumval + $gpval;
                                                ?>
<!--
                                                <?php
                                                    $total_amount += $total_balance;
                                                    $total_balance = 0;
                                                    $total_balance += $t_data->ItemTotalAmount;
                                                    
                                                    $final_total_qty += $total_qty;
                                                    $total_qty = 0;
                                                    $total_qty += $t_data->Qty;
                                                    ?>
<!--                                                        <tr>-->
<!--                                                            <td colspan="12"></td>-->
<!--                                                        </tr>-->
<!--                                                        <tr>-->
<!--                                                            <td><b>--><?php //echo $type; ?><!--</b></td>-->
<!--                                                            <td colspan="11"></td>-->
<!--                                                        </tr>-->
                                                    <?php
                                                    
                                                            ?>
                                                    <tr>
                                                        <td><?php echo $type; ?>  </td>
                                                        <td> <?php echo $t_data->Type; ?></td>
                                                        <td> <?php echo $t_data->Date; ?></td>
                                                        <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                                        <td> <?php echo $t_data->Class; ?></td>
                                                        <td> <?php echo $t_data->Site; ?></td>
                                                        <td> <?php echo $t_data->Item; ?></td>
                                                        <td> <?php echo $t_data->Rep; ?></td>
                                                        <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                                        <td style="text-align: right"> <?php echo number_format($t_data->rate,2); ?></td>
                                                        <td style="text-align: right"  class="remove hidden" > <?php echo number_format($t_data->rate * $t_data->Qty,2); ?></td>
                                                        <td style="text-align: right"> <?php echo number_format($t_data->disamt/ $t_data->Qty,2); ?></td>
                                                        <td style="text-align: right"  class="remove hidden" > <?php echo number_format($t_data->disamt,2); ?></td>

                                                        <td style="text-align:right"> <?php echo number_format($t_data->average_cost,2); ?></td>
                                                        <td style="text-align:right"  class="remove hidden" > <?php echo number_format($t_data->average_cost* $t_data->Qty,2); ?></td>
                                                        <td style="text-align:right"> <?php echo number_format($t_data->rate-($t_data->disamt/ $t_data->Qty)-$t_data->average_cost,2); ?></td>

                                                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                                        <td  class="remove hidden"  style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                                        <td style="text-align: center" class="remove">
                                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="type" value="<?php echo $t_data->Type; ?>" >
                                                                <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id2; ?>" >-->
                                                                <input type="hidden" name="serialNo" value="<?php echo $t_data->SerialNo; ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                            <?php
                                                    if($t_data->type=="Credit Memo"){
                                                        $final_total_qty_new    -=   $t_data->Qty;
                                                        $final_total_amount_new    -=   $t_data->Qty*$t_data->rate;
                                                        $final_total_avg_new    -=   $t_data->Qty*$t_data->average_cost;
                                                        $final_total_discount_new    -=   $t_data->disamt;
                                                    }else{
                                                        $final_total_qty_new    +=   $t_data->Qty;
                                                        $final_total_amount_new    +=   $t_data->Qty*$t_data->rate;
                                                        $final_total_avg_new    +=   $t_data->Qty*$t_data->average_cost;
                                                        $final_total_discount_new    +=   $t_data->disamt;
                                                    }

                                                        continue;
    //                                                    break;
                                                }
                                                
                                            ?>

                                            <?php


                                        } // end of for loop
                                            $total_amount += $total_balance;
                                            $final_total_qty += $total_qty;

                                          //  $final_total_qty_new    +=   $t_data->Qty;
                                        ?>
<!--                                                <tr>-->
<!--                                                    <td><b>--><?php //echo 'Total '. $type; ?><!--</b></td>-->
<!--                                                    <td style="text-align: center" colspan="7"></td>-->
<!--                                                    <td style="text-align: right"><b>--><?php //echo number_format($total_qty,'2','.',','); ?><!--</b></td>-->
<!--                                                    <td></td>-->
<!--													<td style="text-align: right"><b>--><?php //echo number_format($total_balance,'2','.',','); ?><!--</b></td>-->
<!--                                                    <td style="text-align: right"><b>--><?php //echo number_format($total_balance,'2','.',','); ?><!--</b></td>-->
<!--                                                </tr>-->
<!--                                                <tr>-->
<!--                                                    <td style="text-align: center" colspan="12"></td>-->
<!--                                                </tr>-->
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th style="text-align: right" ></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th style="text-align: right"> <?php echo $final_total_qty_new; ?></th>
                                                <th style="text-align: right"> </th>
                                                <th style="text-align: right"  class="remove hidden" > <?php echo number_format($final_total_amount_new,2); ?></th>
                                                <th style="text-align: right"> </th>
                                                <th style="text-align: right"  class="remove hidden" > <?php echo number_format($final_total_discount_new,2); ?></th>

                                                <th style="text-align:right"> </th>
                                                <th style="text-align:right"  class="remove hidden" > <?php echo number_format($final_total_avg_new,2); ?></th>
                                                <th style="text-align:right"> <?php echo number_format($final_total_amount_new-$final_total_discount_new-$final_total_avg_new,2); ?></th>

                                                <th style="text-align: right"> <?php //echo number_format($final_total_amount_new-$final_total_discount_new,'2','.',','); ?></th>
                                                <th  class="remove hidden"  style="text-align: right"><?php echo number_format($final_total_amount_new-$final_total_discount_new,'2','.',','); ?></th>
                                                <th style="text-align: center" class="remove">

                                                </th>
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
<?php
//print_r($this->companyInfo);
$this->companyInfo[0]->address = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo[0]->address)));
$this->companyInfo[0]->comName = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo[0]->comName)));
$this->companyInfo[0]->phone = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo[0]->phone)));
$this->companyInfo[0]->email = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo[0]->email)));
$this->companyInfo[0]->fax = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo[0]->fax)));
$this->companyInfo[0]->web = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo[0]->web)));

?>
<script>
    var comInfo    =   {
        "companyName":"<?php echo $this->companyInfo[0]->comName;?>",
        "mobile":"<?php echo $this->companyInfo[0]->phone;?>",
        "email":"<?php echo $this->companyInfo[0]->email;?>",
        "fax":"<?php echo $this->companyInfo[0]->fax;?>",
        "web":"<?php echo $this->companyInfo[0]->web;?>",
        "address":"<?php echo ($this->companyInfo[0]->address);?>"
    };

    var base_url    =   "<?php echo base_url();?>";

</script>

<script>

    var convertTableToExcelNew = (function () {
        var uri = 'data:application/vnd.ms-excel;base64,'
            , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
            , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
            , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
        return function (table, name, filename,cols) {
            if (!table.nodeType) table = document.getElementById(table)

            var comHeading  =   "<tr><td colspan='"+cols+"'>"+"<center><span style='color:#000;font-size: 17px;font-weight: bold'>"+comInfo["companyName"]+"</span><br/>" +
                "<span>Address : "+comInfo["address"]+" || Mobile : "+comInfo["mobile"]+" || Email : "+comInfo["email"]+"</span><br/>"+
                "<span style='color:#000;font-size: 17px;font-weight: bold'>"+name+"<br/>"+
                "</center></td></tr>";


            $("#newtbl2").html( comHeading);

            $("#newtbl2").append( table.innerHTML);

            var tblCol	=	"";
            if(cols>0){
                for(var f=0;f<=cols;f++){
                    tblCol	+=	'<col style="width:auto;" />';
                }
            }


            $("#newtbl2").append(tblCol);
            $("#newtbl2 .remove").remove();
            $("#newtbl2 .remove").remove();
            $("#newtbl2 td").css('border','thin solid #000');
            $("#newtbl2 th").css('border','thin solid #000');
            table   =   "newtbl2";
            if (!table.nodeType) table = document.getElementById(table)
            var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }

            document.getElementById("dlink").href = uri + base64(format(template, ctx));
            document.getElementById("dlink").download = filename;
            document.getElementById("dlink").click();

        }
    })()
</script>
<a id="dlink"  style="display:none;"></a>
<div id="newtbl2" hidden class="hidden"></div>