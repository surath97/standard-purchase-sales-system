<!-- Content Wrapper. Contains page content -->
<script>
var withpd=0;
function withPD(){
withpd=1;
document.getElementById("pd").checked=true;
document.getElementById("button1").className ="btn btn-success";
document.getElementById("button2").className ="btn btn-default";
}

function withPD2(){
withpd=0;
document.getElementById("pd").checked=false;
document.getElementById("button1").className ="btn btn-default";
document.getElementById("button2").className ="btn btn-danger";
}
</script>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Customer Balance Detail
			
			<?php if($this->input->post("pd")==1){echo "With PD Cheque";} ?>
			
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
                            <form class="form-horizontal" action="<?php echo base_url('Report/submitCustomerBalanceDetailsReport'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <script>
                                            $(document).ready(function() {
													<?php if($this->input->post("pd")==1){echo "withPD();";} ?>
    $('#tbbl').DataTable( {
        "order": [[ 0, "desc" ]]
    } );
} );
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
                                                if(value == "Last Week"){
                                                    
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
                                                if(value == "Last Month"){
//                                                    alert(mm);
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
                                                
                                                if(value == "Last Financial Year"){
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
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> From: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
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
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-4 control-label"> To: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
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
                                                         <option value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer )echo 'selected'; ?>  > <?php  echo $cus->cusName; ?></option>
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
                                                    <?php if(!empty($classes) ){
                                                        foreach($classes as $cls){ ?> 
                                                         <option value="<?php  echo $cls->className; ?>"  <?php if($cls->className == $class )echo 'selected'; ?>  > <?php  echo $cls->className; ?></option>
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
                                                    <?php if(!empty($sites) ){
                                                        foreach($sites as $site){ ?> 
                                                         <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected )echo 'selected'; ?>  > <?php  echo $site->siteName; ?></option>
                                                    <?php } }?> 
                                                </select>         
                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>                                
                                <!-- /.box-body -->
                                
                                
                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar ">
<label for="pd" style="font-size: 12px; float: left; margin-top: 7px; margin-left: 6px;">With PD Cheques</label>
    <button type="button" id="button1" onclick="withPD();" id="pd1" class="btn btn-default">YES</button>
    <button type="button" id="button2" onclick="withPD2();" id="pd2" class="btn btn-danger">NO</button>

<input type="checkbox" class="hidden" name="pd" value="1" id="pd"/>
									</div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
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
                                <table  style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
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
                                            <th style="text-align: center" >Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
function cmp($a, $b)
{
 if ($a->cusName == $b->cusName) {
        return strcmp($a->date, $b->date);

		
    }
    return strcmp($a->cusName, $b->cusName);
}
function cmp2($a, $b)
{

    return strcmp($a->date, $b->date);
}



//echo "<pre>";
//print_r($opening_balance);
//echo "</pre>";
                                  $i = 0;                                        
                                        
                                        $type = '';
                                        $total_amount = 0;
                                        $total_balance = 0;
                                        $previousType = '';
										
                                        
//                                        if (!empty($table_data)) {
                                            $k=1;
//                                            echo count($table_data);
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
//                                                 print_r($table_data[(count($table_data))]);
//                                                 echo "<br/>";
                                                $opening_balance[$z]->cusName="";
                                                $k++;
                                            }
                                            }
//                                            $k=0;

//                                            echo '<pre>';
//                                         print_r($table_data);
                                           for($f=0;$f<count($table_data);$f++){
                                                $table_data[$f]->cusName=ucfirst($table_data[$f]->cusName);
//                                                $k++;
                                            }
//                                             print_r($table_data);
//                                            sort($table_data);
//                                            aasort($table_data, 'cusName');
                                            
                                          usort($table_data, "cmp");
                                       
									
//                                            echo "<pre>";
//                                             print_r($table_data);
                                            foreach ($table_data as $t_data) {
                                                $i++;
                                                $type = $t_data->cusName;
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
//                                                            $ob->cusName="";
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
//                                                    continue;
                                                }// end of first row
                                                
                                                
                                                // for other rows
                                                IF($i>1){
                                                  $previousType = $table_data[($i - 2)]->cusName;
                                                }
//                                                echo '$previousType='.($i-1).' '.$previousType;
                                                if( ($previousType == $type) || ($i == 1) ){
                                                    $total_balance += $t_data->Amount;
                                                        ?>
                                                            <tr>
                                                                <td>  </td>
                                                                <td> <?php echo $t_data->Category; ?></td>
                                                                <td> <?php echo $t_data->date; ?></td>
                                                                <td> <?php echo $t_data->serialNo; ?></td>
                                                                <td> <?php echo $t_data->Class; ?></td>
                                                                <td> <?php echo $t_data->Site; ?></td>
                                                                <td style="text-align: right"> <?php echo number_format($t_data->Amount,'2','.',','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                                                <td style="text-align: right">
                                                                    <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                        <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                                        <input type="hidden" name="type" value="<?php echo $t_data->Category; ?>" >
                                                                        <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id; ?>" >-->
                                                                        <input type="hidden" name="serialNo" value="<?php echo $t_data->serialNo; ?>" >
                                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                } 
                                                else{ // if new type 
                                                    
                                                ?>
                                                            <?php  if($previousType!=""){?>
                                                    <tr>
                                                        <td><b><?php echo 'Total '. $previousType; ?></b></td>
                                                        <td colspan="5"></td>
                                                        <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                                    </tr>
                                                            <?php }?>
                                                <?php
                                                    $total_amount += $total_balance;
                                                    $total_balance = 0;
                                                    $total_balance += $t_data->Amount;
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
                                                    <?php
                                                    
                                                            ?>
                                                                <tr>
                                                                <td>  </td>
                                                                <td> <?php echo $t_data->Category; ?></td>
                                                                <td> <?php echo $t_data->date; ?></td>
                                                                <td> <?php echo $t_data->serialNo; ?></td>
                                                                <td> <?php echo $t_data->Class; ?></td>
                                                                <td> <?php echo $t_data->Site; ?></td>
                                                                <td style="text-align: right"> <?php echo number_format($t_data->Amount,'2','.',','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                                                <td style="text-align: right">
                                                                    <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                        <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                                        <input type="hidden" name="type" value="<?php echo $t_data->Category; ?>" >
                                                                        <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id; ?>" >-->
                                                                        <input type="hidden" name="serialNo" value="<?php echo $t_data->serialNo; ?>" >
                                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>
                                                                </td>
                                                                </tr>
                                                            <?php                                                        
                                                        continue;
    //                                                    break;
                                                }
                                                
                                                
                                                
                                            ?>

                                            <?php


                                        } } // end of for loop 
                                        
                                                    
                                                    
                                            $total_amount += $total_balance;
                                        ?>
                                                <tr>
                                                    <td><b><?php echo 'Total '. $type; ?></b></td>
                                                    <td style="text-align: center" colspan="5"></td>
                                                    <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                                </tr>
                                                
                                           <?php
                                        //}?>
                                                
                                                <?php
                                                
//                                                    foreach($opening_balance as $ob){
//                                                        $currentob=0;
//                                                        if(!empty(strtolower($ob->cusName))){
////                                                            $ob->cusName="";
//                                                            $currentob=$ob->Total;
//                                                             echo ' <tr>
//                                                                <td> <b>'.$ob->cusName.'</b>    </td>
//                                                                <td></td>
//                                                                <td>  </td>
//                                                                <td> </td>
//                                                                <td> </td>
//                                                                <td> </td>
//                                                                <td style="text-align: right"> </td>
//                                                                <td style="text-align: right"><b>'.number_format($currentob,'2','.',',').'</b></td>
//                                                            </tr>';
//                                                             $total_amount +=$currentob;
//                                                            
//                                                        }
//                                                        
//                                                    }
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