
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
      .col-sm-2
      {
        width: 14.28571428571429%;
        padding: 0px 3px 0px 0px;
        *width: 14.28571428571429%;
      } 
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header" style="padding-top:10px;">
        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Customer Statement Detail
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-6 pull-right" style="text-align: right">
            <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
            <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="2" data-table-export-name="Customer Statement Detail As Of - <?php echo $to ?> <?php echo !empty($cus)? $cus:'' ?>" data-table-export-heading="Customer Statement Detail As Of - <?php echo $to ?> <?php echo !empty($cus)? '('.$cus.')':'' ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
            <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="2" data-table-export-name="Customer Statement Detail As Of - <?php echo $to ?> <?php echo !empty($cus)? $cus:'' ?>" data-table-export-heading="Customer Statement Detail As Of - <?php echo $to ?> <?php echo !empty($cus)? '('.$cus.')':'' ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>
    </section>

    <div class="clearfix"></div>

    <!-- Main content -->
    <section class="content" style="padding-top:10px;">

        <div class="sys-notifications">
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

        </div>

        <div class="panel panel-primary">

            <div class="">

                <div class="">

                    <div class="">

                        <div class="">

                            <form class="form-horizontal" action="<?php echo base_url('Report/submitCustomerStatement'); ?>" method="post">
                                
                                <div class="panel-body" style="padding:10px 15px 0 15px;">

                                    <script>

                                        $(document).ready(function() {
                                            $('#tbbl').DataTable( {
                                                "order": [[ 0, "desc" ]]
                                            } );
                                        } );

                                        function change_datePickers(){
                                            var value = $('#dates').val();

                                            var from, to;                                                
                                            var today = new Date();

                                            var dd = today.getDate();
                                            if(dd<10) dd= '0'+dd;
                                            
                                            var mm = today.getMonth()+1; //January is 0!
                                            var yyyy = today.getFullYear();
                                            
                                            today_date = yyyy+'-'+mm+'-'+dd;
                                                // alert(dd);
                                                // alert(yyyy+'-'+mm+'-'+dd);
                                            if(value == "All"){ // ok
                                                from = "<?php echo $this->superFrom;?>";
                                                to = today_date;
                                            }
                                            if(value == "Today"){ // ok
                                                from = today_date;
                                                to = today_date;
                                            }
                                            if(value == "This Month"){
                                                from = yyyy+'-'+mm+'-01';
                                                //     var last_day = new Date(yyyy, mm, 0).getDate();
                                                //     to = yyyy+'-'+mm +'-'+last_day;
                                                    var last_day = new Date(yyyy, mm, 0).getDate(); 
                                                to = yyyy+'-'+(mm)+'-'+last_day;
                                                //     to = today_date;
                                            }
                                            if(value == "This Week"){
                                                
                                                //     var d = new Date();
                                                //alert(d);
                                                //get no of the day of this week
                                                var day = today.getDay();
                                                //     console.log('day= '+ day);
                                                //     alert(day);
                                                //     var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                                                var diff = today.getDate() - day; 
                                                //     alert(today.getDate());
                                                //     console.log('diff= '+ diff);
                                                //     alert(diff);
                                                //alert(d.setDate(diff));
                                                var x = new Date(today.setDate(diff));
                                                //     alert(diff);
                                                //     alert(x);
                                                //     console.log(x);
                                                //     alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                from = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                to = today_date;
                                            }
                                            if(value == "Last Week"){
                                                
                                                var day = today.getDay();
                                                var day2 = day + 7;
                                                day += 1;
                                                //    console.log('day= '+ day);
                                                //    console.log('day2= '+ day2);
                                                //     alert(day);

                                                var diff = today.getDate() - day;
                                                var diff2 = today.getDate() - day2;
                                                //alert(d.setDate(diff));
                                                //     console.log('today= '+ today);
                                                //     console.log( '');
                                                //     console.log('diff = '+ diff );
                                                var x = new Date(today.setDate(diff));
                                                //     console.log('new Date(today.setDate(diff)) ' );
                                                //     console.log('today1= '+ today);
                                                //     console.log('new Date x '+x);
                                                today = new Date();
                                                var x2 = new Date(today.setDate(diff2));
                                                //     console.log( '');
                                                //     console.log('new Date(today.setDate(diff2)) ' );
                                                //     console.log('diff2= '+ diff2);
                                                //     console.log('today2= '+ today);
                                                //     console.log('new Date x2 '+x2);
                                                //     alert(diff);
                                                //     alert(x);
                                                //     console.log('-----------------------------------');
                                                //     console.log('today= '+ today);
                                                //     console.log(new Date(today.setDate(-8)));
                                                //     alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                from = x2.getFullYear()+ '-' + (x2.getMonth() + 1) + '-' + x2.getDate();
                                                to = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                            }
                                            if(value == "Last Month"){
                                                //     alert(mm);
                                                if(mm == 1){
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
                                            
                                            if(value == "This Financial Year"){
                                                //     var d1 = new Date();
                                                var d2 = new Date( yyyy +'-04-01');
                                                if(today.getTime() <= d2.getTime()){
                                                    from = (yyyy-1)+'-04-01';
                                                    to =  yyyy +'-03-31';
                                                //         console.log('today lt');
                                                } else {
                                                    from = yyyy+'-04-01';
                                                    to = (yyyy+1)+'-03-31';
                                                //         console.log('today gt');
                                                }
                                                
                                            }
                                            
                                            if(value == "Last Financial Year"){
                                                var d2 = new Date( yyyy +'-04-01');
                                                if(today.getTime() <= d2.getTime()){
                                                    from = (yyyy-2)+'-04-01';
                                                    to =  (yyyy-1) +'-03-31';
                                                } else {
                                                    from = (yyyy-1)+'-04-01';
                                                    to = (yyyy)+'-03-31';
                                                }
                                                //     from = (yyyy-1)+'-04-01';
                                                //     to = (yyyy)+'-03-31';
                                            }                                                
                                                // console.log(from);
                                                // console.log(to);
                                            $('#from').val(from);
                                            $('#to').val(to);
                                            $('#from').datepicker('setDate', $('#from').val());
                                                $('#to').datepicker('setDate', $('#to').val());
                                        }


                                    </script>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-12 control-label ">Dates</label>
                                            <div class="col-sm-12">
                                                <select name="dates"  id="dates" class="form-control required" onchange="change_datePickers();">
                                                    <option value="All" <?php if($dates == 'All' )echo 'selected'; ?> >All</option>
                                                    <option value="Today" <?php if($dates == 'Today' )echo 'selected'; ?> >Today</option>
                                                    <option value="This Week" <?php if($dates == 'This Week' )echo 'selected'; ?> >This Week</option>
                                                    <option value="This Month" <?php if($dates == 'This Month' )echo 'selected'; ?> >This Month</option>
                                                    <option value="Last Week" <?php if($dates == 'Last Week' )echo 'selected'; ?> >Last Week</option>
                                                    <option value="Last Month" <?php if($dates == 'Last Month' )echo 'selected'; ?> >Last Month</option>
                                                    <option value="This Financial Year" <?php if($dates == 'This Financial Year' )echo 'selected'; ?> >This Financial Year</option>
                                                    <option value="Last Financial Year" <?php if($dates == 'Last Financial Year' )echo 'selected'; ?> >Last Financial Year</option>
                                                    <option value="Custom" <?php if($dates == 'Custom' )echo 'selected'; ?> >Custom</option>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-12 control-label"> From
                                            </label>
                                            <div class="col-sm-12 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd" onkeyup="$('#dates option').eq(8).prop('selected', true);" name="from" id="from" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12 control-label"> To
                                            </label>
                                            <div class="col-sm-12">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd" onkeyup="$('#dates option').eq(8).prop('selected', true);" name="to" id="to" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-12 control-label ">Customer</label>
                                            <div class="col-sm-12">
                                                <select name="customer"  id="customer" class="form-control required"  >
                                                    <option value="All" >All</option>
                                                    <?php if(!empty($customers)){
                                                        foreach($customers as $cus){ ?> 
                                                        <option value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer )echo 'selected'; ?>  > <?php  echo $cus->cusName; ?></option>
                                                    <?php } } ?> 
                                                </select> 
                                                <?php echo form_error('customer'); ?>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12 control-label"> Statement Date</label>
                                            <div class="col-sm-12">
                                            <input type="text" class="form-control date-picker required" value="<?php echo date("Y-m-d"); ?>"data-date-format="yyyy-mm-dd" onkeyup="$('#dates option').eq(8).prop('selected', true);" name="statementdate" id="statementdate" placeholder="">
        
                                                <?php echo form_error('statementdate'); ?>
                                            </div>
                                        </div>
                                    </div>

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

                                <style>

                                    /*Checkboxes styles*/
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

                                </style>
                                
                                <div class="box-footer hide">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->

                            </form>

                        </div>

                    </div>
                    
                    <div class="clearfix"></div>
                                
                    <div id="customerlist" class="modal fade" role="dialog" >

                        <div class="modal-dialog" style="border:8px solid #222d32;">

                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header " style="background:#222d32;color:white;" >
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Customer List</h4>
                                </div>
                                <div class="modal-body" id="customerlist2" style="text-align: left;max-height: 300px;overflow:auto;">
                                    <?php $k=0;if(!empty($customers)){
                                    foreach($customers as $cus){ ?> 
                                    <input id="multic<?php echo $k;?>" name="multic<?php echo $k;?>"  type="checkbox" value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer )echo 'selected'; ?>  /> &nbsp;&nbsp;&nbsp;<?php  echo $cus->cusName; ?><br/> <br/> 
                                    <?php $k++; } } ?> 
                                    <input type="hidden" name="cuscount" id="cuscount" value="<?php echo $k; ?>" />
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
                                </div>
                            </div>

                        </div> 
                    
                    </div>

                    <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
                        <div class="">
                            <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                                
                                <thead>
                                    <tr>
                                        <th style="text-align: center" >Customer</th>
                                        <th style="text-align: center" >Type</th>
                                        <th style="text-align: center" >Date</th>
                                        <th style="text-align: center" >Number</th>
                                        <th style="text-align: center" >Class</th>
                                        <th style="text-align: center" >Site</th>
                                        <th style="text-align: center" >Amount</th>
                                        <th style="text-align: center" >Balance</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php

                                        function cmp($a, $b){
                                            return strcmp($a->cusName, $b->cusName);
                                        }

                                        $i = 0;                                        
                                        
                                        $type = '';
                                        $total_amount = 0;
                                        $total_balance = 0;
                                        $previousType = '';
                                        
                                        if (!empty($table_data)) {
                                            $k=1;
                                            $v=count($opening_balance);
                                            $v2=count($table_data);
                                            for($z=0;$z<=$v;$z++){
                                                $c=0;
                                                foreach($table_data as $row){
                                                    if($row->cusName==$opening_balance[$z]->cusName){
                                                        $c=1;
                                                    }
                                                }
                                                if($c==0){
                                                    $w=($v2+$k);
                                                    $table_data[$w]->cusName=  ucfirst($opening_balance[$z]->cusName);
                                                    $table_data[$w]->Amount=$opening_balance[$z]->Total;
                                                    $opening_balance[$z]->cusName="";
                                                    $k++;
                                                }
                                            }
                                            for($f=0;$f<count($table_data);$f++){
                                                $table_data[$f]->cusName=ucfirst($table_data[$f]->cusName);
                                            }
                                            
                                            usort($table_data, "cmp");

                                            foreach ($table_data as $t_data) {
                                                $i++;
                                                $type = $t_data->cusName;

                                                if($t_data->debit!=0){
                                                    $base_amount    =   $t_data->debit;
                                                }else{
                                                    $base_amount    =   $t_data->credit * -1;
                                                }
                                                if($type!=""){
                                                    if ($i == 1){  // Only For the First Row  
                                    ?>
                                                        <tr>
                                                            <td><b><?php echo $type; ?></b></td>
                                                            <td colspan="7"></td>
                                                        </tr>
                                    <?php
                                                        
                                                        $currentob=0;

                                                        foreach($opening_balance as $ob){
                                                            if(strtolower($type)==strtolower($ob->cusName)){
                                                                // $ob->cusName="";
                                                                $currentob=$ob->Total;
                                                            }
                                                        }

                                                        $total_balance+=$currentob;
                                                        echo ' <tr>
                                                                    <td>  </td>
                                                                    <td></td>
                                                                    <td>  </td>
                                                                    <td> </td>
                                                                    <td> </td>
                                                                    <td> </td>
                                                                    <td style="text-align: right"> </td>
                                                                    <td style="text-align: right"><b>'.number_format($currentob,'2','.',',').'</b></td>
                                                                </tr>';
//                                                      continue;
                                                    }// end of first row
                                                
                                                
                                                    // for other rows
                                                    IF($i>1){
                                                        $previousType = $table_data[($i - 2)]->cusName;
                                                    }

                                                    if( ($previousType == $type) || ($i == 1) ){

                                                        $total_balance +=$base_amount;
                                    ?>
                                                            <tr>
                                                                <td>  </td>
                                                                <td> <?php echo $t_data->type; ?></td>
                                                                <td> <?php echo $t_data->date; ?></td>
                                                                <td> <?php echo $t_data->serialNo; ?></td>
                                                                <td> <?php echo $t_data->class; ?></td>
                                                                <td> <?php echo $t_data->site; ?></td>
                                                                <td style="text-align: right"> <?php echo number_format($base_amount,'2','.',','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                                            </tr>
                                    <?php
                                                    }  else { // if new type 
                                                    
                                    ?>
                                    <?php               if($previousType!=""){
                                        
                                    ?>
                                                            <tr>
                                                                <td><b><?php echo 'Total '. $previousType; ?></b></td>
                                                                <td colspan="5"></td>
                                                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                                            </tr>
                                    <?php               
                                                        }
                                    ?>

                                    <?php
                                                        $total_amount += $total_balance;
                                                        $total_balance = 0;
                                                        $total_balance += $base_amount;
                                    ?>
                                                        <tr>
                                                            <td colspan="8"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b><?php echo $type; ?></b></td>
                                                            <td colspan="7"></td>
                                                        </tr>
                                    <?php
                                                        $currentob=0;
                                                        foreach($opening_balance as $ob){
                                                            if(strtolower($type)==strtolower($ob->cusName)){
                                                                $ob->cusName="";
                                                                $currentob=$ob->Total;
                                                                
                                                            }
                                                            
                                                        }
                                                        $total_balance+=$currentob;
                                                        echo ' <tr>
                                                                    <td>  </td>
                                                                    <td></td>
                                                                    <td>  </td>
                                                                    <td> </td>
                                                                    <td> </td>
                                                                    <td> </td>
                                                                    <td style="text-align: right"> </td>
                                                                    <td style="text-align: right"><b>'.number_format($currentob,'2','.',',').'</b></td>
                                                                </tr>';
                                    ?>

                                                            <tr>
                                                            <td>  </td>
                                                            <td> <?php echo $t_data->type; ?></td>
                                                            <td> <?php echo $t_data->date; ?></td>
                                                            <td> <?php echo $t_data->serialNo; ?></td>
                                                            <td> <?php echo $t_data->class; ?></td>
                                                            <td> <?php echo $t_data->site; ?></td>
                                                            <td style="text-align: right"> <?php echo number_format($base_amount,'2','.',','); ?></td>
                                                            <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                                        </tr>
                                    <?php                                                        
                                                        continue;
    //                                                    break;
                                                    }
                                                
                                    ?>

                                    <?php

                                                } 
                                            } // end of for loop 
                                            
                                            $total_amount += $total_balance;

                                    ?>
                                            <tr>
                                                <td><b><?php echo 'Total '. $type; ?></b></td>
                                                <td style="text-align: center" colspan="5"></td>
                                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                            </tr>
                                                
                                        <?php
                                            }
                                        ?>
                                                
                                        <?php
                                                
                                            // foreach($opening_balance as $ob){
                                            //     $currentob=0;
                                            //     if(!empty(strtolower($ob->cusName))){
                                            ////         $ob->cusName="";
                                            //         $currentob=$ob->Total;
                                            //          echo ' <tr>
                                            //             <td> <b>'.$ob->cusName.'</b>    </td>
                                            //             <td></td>
                                            //             <td>  </td>
                                            //             <td> </td>
                                            //             <td> </td>
                                            //             <td> </td>
                                            //             <td style="text-align: right"> </td>
                                            //             <td style="text-align: right"><b>'.number_format($currentob,'2','.',',').'</b></td>
                                            //         </tr>';
                                            //          $total_amount +=$currentob;
                                            //         
                                            //     }
                                            //     
                                            // }

                                        ?>
                                                 
                                            <tr>
                                                <td style="text-align: center" colspan="8"></td>
                                            </tr>
                                            <tr>
                                                <td styles="text-align: center"><b>Total </b></td>
                                                <td style="text-align: center" colspan="5"></td>
                                                <td style="text-align: right" ><b><u></u></b></td>
                                                <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                                            </tr>
                                     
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


