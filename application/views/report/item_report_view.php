<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            View Transfer Item Report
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

                <div class="box box-primary col-sm-12 animated zoomIn">
                    <div class="box-header with-border">

                    </div><!-- /.box-header -->
                    
               <div class="panel panel-primary">
                        <div class="panel-heading"><h4->Filter Panel</h4-></div>
                        <div class="panel-body">
                           <?php echo form_open('ReportItemTransfer'); ?>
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
                                                
                                                 $('#from').datepicker('setDate', $('#from').val());
                                                 $('#to').datepicker('setDate', $('#to').val());
                                            }
                                        </script>
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Dates:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9">
                                                <select name="dates" id="dates" class="form-control required" onchange="change_datePickers();">
                                                    <option value="All" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="All"){ echo "selected";}} ?>>All</option>
                                                    <option value="Today" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="Today"){ echo "selected";}} ?> >Today</option>
                                                    <option value="This Week" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="This Week"){ echo "selected";}} ?>>This Week</option>
                                                    <option value="This Month" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="This Month"){ echo "selected";}} ?>>This Month</option>
                                                    <option value="Last Week" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="Last Week"){ echo "selected";}} ?>>Last Week</option>
                                                    <option value="Last Month" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="Last Month"){ echo "selected";}} ?>>Last Month</option>
                                                    <option value="This Financial Year" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="This Financial Year"){ echo "selected";}} ?>>This Financial Year</option>
                                                    <option value="Last Financial Year" <?php if($this->input->post("dates")){ if($this->input->post("dates")=="Last Financial Year"){ echo "selected";}} ?>>Last Financial Year</option>
                                                </select>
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
                                                    <input class="form-control date-picker required" value="<?php if(isset($fromdate)){echo $fromdate;}else{echo '1900-01-02';} ?>" data-date-format="yyyy-mm-dd" name="from" id="from" placeholder="" type="text">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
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
                                                    <input class="form-control date-picker required" value="  <?php if(isset($todate)){echo $todate;}else{echo date("Y-m-d");} ?>" data-date-format="yyyy-mm-dd" name="to" id="to" placeholder="" type="text">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                                                                            </div>
                                        </div>
                                    </div>
                                </div>                                
                            
                                
                                
                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            <?php form_close(); ?>
                        <!--<hr>-->
                        </div>                        
                    </div>
                   
                    <div id="input_output" style="margin:10px;"><span style="float:left;margin-left:50px;padding-top: 21px;"><b>Input</b></span>
               <span style="float:right;margin-right:50px;padding-top: 21px;"><b>Output</b></span></div>
                    <div class="panel panel-body well">
                       
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                        <div class="col-sm-12"> 
                          
                            <table id="my_data_table" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">
                                                 

                                <thead style="background-color: white;">
                                  
                                    <tr>    
                                        
                                 <th>Serial No</th>
                                        
                                       <th>Transfer Date</th>
                                
                                <th>Item Name</th>
                                        
                                       <th>Description</th>
                                        <th>Unit</th>
                                         <th>Qty</th>
                                         <!--<th>Cost</th>-->
                                         <th>Amount</th>
                                          <!--<th>Site</th>-->
                                          
                                            <th>Item Name</th>
                                       <th>Description</th>
                                        <th>Unit</th>
                                         <th>Qty</th>
                                        <!--<th>Cost</th>-->
                                         <th>Amount</th>
                                          <!--<th>Site</th>-->
                                         
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($itemheaders)) {
                                        $alldata="";
                                          $allinputqty=0;
                                           $alloutputqty=0;
                                           $allinputamount=0;
                                           $alloutputamount=0;
                                           $from="";
                                            if($this->input->post("from")){
                                                $from=$this->input->post("from");
                                            }
                                            
                                         $to="";
                                            if($this->input->post("to")){
                                                $to=$this->input->post("to");
                                            }
                                            
                                          
                                           
                                        foreach ($itemheaders as $list_item) {
                                            $show   =   1;
                                           $itemdate    =   explode("-",$list_item->date);
                                           
                                           $itemyear    =   $itemdate[0];
                                           $itemmonth   =   $itemdate[1];
                                           $itemday     =   $itemdate[2];
                                           
                                            if($from!=""){
                                                $show   =   0;
                                                $fromm=explode("-",$from);
                                                $fromyear   =   $fromm[0];
                                                $frommonth  =   $fromm[1];
                                                $fromday    =   $fromm[2];
                                                
                                                if($fromyear<$itemyear ){
                                                    $show   =   1;
                                                }else if($fromyear==$itemyear AND $frommonth<$itemmonth){
                                                    $show   =   1;
                                                   
                                                }else if($fromyear==$itemyear AND $frommonth==$itemmonth AND $fromday=$itemday){
                                                    $show   =  1;
                                                }
                                               // echo $fromyear."<br/>".$itemyear;
                                                
                                            }
                                           
                                            if($to!="" AND $show==1){
                                                $show   =   0;
                                                $too=explode("-",$to);
                                                $toyear   =   $too[0];
                                                $tomonth  =   $too[1];
                                                $todaye    =   $too[2];
                                                
                                                if($toyear>$itemyear ){
                                                    $show   =   1;
                                                }else if($toyear==$itemyear AND $tomonth>$itemmonth){
                                                    $show   =   1;
                                                   
                                                }else if($toyear==$itemyear AND $tomonth==$itemmonth AND $todaye>=$itemday){
                                                    $show   =  1;
                                                }
                                               // echo $fromyear."<br/>".$itemyear;
                                                
                                            }
                                           if($show   == 1){
                                           $alldata.=' <tr>
                                                
                                                
                                               <td>'. $list_item->serialNo.'</td>
                                               <td>'. $list_item->date.'</td>
                                                 <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td style="display: none;"></td></tr>';
                                           } 
                                           ?>
                                          
                                                
                 
                                    <?php
                                           //variables for calculating total values
                                         if($show   == 1){
                                           $totalinputqty=0;
                                           $totaloutputqty=0;
                                           $totalinputamnt=0;
                                            $totaloutputamnt=0;
                                           
                                            //grabbing all input items belong to serial code of header item transfer
                                            $allinputs = $this->item_report_data->getAllTransferedItemsInput($list_item->serialNo);
                                            //grabbing all output items belong to serial code of header iteam transfer
                                            $alloutputs = $this->item_report_data->getAllTransferedItemsOutput($list_item->serialNo);
                                            
                                        //checking highest rows of both input and output
                                        if(count($alloutputs)>count($allinputs)){
                                            $totalrows  =   count($alloutputs);
                                        }else{
                                            $totalrows  =   count($allinputs);
                                        }
                                        
                                  
                                        //loop through all inputs and outputs
                                     for ($z=0;$z<$totalrows; $z++){
                                         $alldata.='<tr>';
                                         
                                         //if input row available for the loop value
                                         if(isset($allinputs[$z])){
                                                $alldata.='  <td></td>
                                               <td> </td>
                                               <td> '.$allinputs[$z]->item.'</td>
                                               <td>'. $allinputs[$z]->decr .'</td>
                                               <td> '.$allinputs[$z]->uni .'</td>
                                               <td style="text-align:right;">'.number_format($allinputs[$z]->qty) .'</td>
                                               <td style="text-align:right;"> '. number_format($allinputs[$z]->Amnt,2).'</td>';
                                                $totalinputqty+=(int)str_replace(",","",$allinputs[$z]->qty);
                                                $totalinputamnt=$totalinputamnt+(double)str_replace(",","",$allinputs[$z]->Amnt);
                                                
                                                $allinputamount+=(double)str_replace(",","",$allinputs[$z]->Amnt);
                                                $allinputqty+=(int)str_replace(",","",$allinputs[$z]->qty);
                                                //$totalinputamnt=  number_format($totalinputamnt,2);
                                                //echo (double)str_replace(",","",$allinputs[$z]->Amnt)+$totalinputamnt."<br/>";
                                            } else{ 
                                            //if not available setting empty fields to avoid error
                                                $alldata.='  <td></td>
                                               <td> </td>
                                                <td> </td>
                                               <td> </td>
                                                <td> </td>
                                                <td> </td>
                                                <td> </td>';
                                                
                                            }
                                         
                                         //if output value is available for row number
                                         if(isset($alloutputs[$z])){
                                                 $alldata.='
                                               <td> '.$alloutputs[$z]->item.'</td>
                                               <td>'. $alloutputs[$z]->decr .'</td>
                                               <td> '.$alloutputs[$z]->uni .'</td>
                                               <td style="text-align:right;">'.number_format($alloutputs[$z]->qty) .'</td>
                                               <td style="text-align:right;">'. number_format($alloutputs[$z]->Amnt,2).'</td>';
                                                  $totaloutputqty+=(int)str_replace(",","",$alloutputs[$z]->qty);
                                                   $totaloutputamnt=$totaloutputamnt+(double)str_replace(",","",$alloutputs[$z]->Amnt);
                                                   //$totaloutputamnt=number_format($totaloutputamnt);
                                                   
                                                   $alloutputamount+=(double)str_replace(",","",$alloutputs[$z]->Amnt);
                                                $alloutputqty+=(int)str_replace(",","",$alloutputs[$z]->qty);
                                         }else{ 
                                          //if not available      
                                                $alldata.='  <td></td>
                                               <td> </td>
                                                <td> </td>
                                               <td> </td>
                                                <td> </td>
                                                ';
                                                
                                            }
                                                 
                                                   $alldata.=' </tr>';

                                            }
                                                 $alldata.=' <tr> <td></td><td></td><td></td>  <td></td> <td ><b>Total:</b></td> <td style="text-align:right;"><b class="underline">'.$totalinputqty.'</b></td> <td style="text-align:right;"><b class="underline">'.number_format($totalinputamnt,2).'</b></td> <td></td> <td></td> <td></td> <td style="text-align:right;"><b class="underline">'.$totaloutputqty.'</b></td> <td style="text-align:right;"><b class="underline">'.number_format($totaloutputamnt,2).'</b></td> <td  style="display: none;"></td></tr>';

                                            ?>
                                               
                                      
                                            <?php
                                            
                                         }
                                            
                                        }
                                         $alldata.='<tr></tr> <tr> <td><b>All Total:</b></td><td></td><td></td>  <td></td> <td></td> <td style="text-align:right;"><b class="underline">'.$allinputqty.'</b></td> <td style="text-align:right;"><b class="underline">'.number_format($allinputamount,2).'</b></td> <td></td> <td></td> <td></td> <td style="text-align:right;"><b class="underline">'.$alloutputqty.'</b></td> <td style="text-align:right;"><b class="underline">'.number_format($alloutputamount,2).'</b></td> <td style="display: none;"></td></tr>';

                                        //output table rows
                                        echo $alldata; 
                                    }
                                    ?>
                                        
                                                     
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                        
                    
                <script>
                     $(document).ready(function(){
                        $("input, textarea, select").click(
                            function (){
//                                alert("hi");
//                               alert ($(this).siblings('.validation_errors').html());
                               $(this).siblings('.validation_errors').remove('');
                               $(this).parent().siblings('.validation_errors').remove('');
                            }
                        );                        
                    });
                    
                function load_this_area(this_element){
//                    var id_areaList = $(this_element).closest('tr').find("td:first").html();
                    var id_areaList = $(this_element).closest('tr').find(':nth-child(1)').html(); 
                    var name = $(this_element).closest('tr').find(':nth-child(2)').html();
                    var description = $(this_element).closest('tr').find(':nth-child(3)').html();
                    var status = $(this_element).closest('tr').find(':nth-child(4)').html();
//                    alert (id_areaList +' - '+ name+' - '+description +' - '+status );
                          
                    $('#id_areaList').val(id_areaList);      
                    $('#name').val(name);      
                    $('#description').val(description);      
                }
                
                </script>


                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->