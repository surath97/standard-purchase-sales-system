<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            PO Vs GRN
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
                            <form class="form-horizontal" action="<?php echo base_url('Povsgrn'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-3">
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
<!--                                                    <option value="All" <?php if($dates == 'All' )echo 'selected'; ?> >All</option>-->
                                                    <option value="Today" <?php if($dates == 'Today' )echo 'selected'; ?> >Today</option>
                                                    <option value="This Week" <?php if($dates == 'This Week' )echo 'selected'; ?> >This Week</option>
                                                    <option value="This Month" <?php if($dates == 'This Month' )echo 'selected'; ?> >This Month</option>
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
                                <div class="box-body">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="vendor" class="col-sm-3 control-label ">Vendor:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9">
                                                <select name="vendor"  id="vendor" class="form-control required">
                                                    <option value="All" <?php if($vendorSe == 'All' )echo 'selected'; ?> >All</option>
                                                    <?php foreach ($vendors as $vendor){?>
                                                    <option value="<?php echo $vendor->venderName; ?>"<?php if($vendorSe == $vendor->venderName){echo'selected';}?>><?php echo $vendor->venderName; ?></option>
                                                    <?php }?>
                                                     
                                                </select>
                                                <?php echo form_error('vendor'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- /.box-body -->
                                
                                <div class="box-footer">
                                  
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-12 btn-toolbar col-sm-offset-6">
                                       <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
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
                                        <th style="text-align:center;" >PO ID</th>
                                         <th style="text-align:center;" >PO Date</th>
                                        <th style="text-align:center;" >Vendor</th>
                                       <th style="text-align:center;" >GRN No</th>
                                       <th style="text-align:center;" >GRN Date</th>
                                       <th style="text-align:center;" >Due Date</th>
                                        <th style="text-align:center;" >Item</th>
                                        <th style="text-align:center;" >PO Qty</th>
                                        <th style="text-align:center;" >GRN Qty</th>
                                        <th  style="text-align:center;" >Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = count($table_data);
                                    if (!empty($table_data)) {
                                    
                                        foreach ($table_data as $t_data) {
                                        ?>
										<tr>
                                            <td ><?php echo $t_data->poid; ?></td>
                                            <td><?php echo $t_data->date; ?></td>
                                            <td><?php echo $t_data->cusName; ?></td>
                                            <td><?php echo $t_data->serialNo; ?></td>
                                            <!--<td><?php echo $t_data->grnID; ?></td>-->
                                            <td><?php echo $t_data->grnDate; ?></td>
                                            <td><?php echo $t_data->grnduDate; ?></td>
                                            <td ><?php echo $t_data->item; ?></td>
                                            <td style="text-align:center;" ><?php echo $t_data->poqty; ?></td>
                                            <td  style="text-align:center;"   ><?php echo $t_data->grnqty;?></td>
                                            <td  style="text-align:center;" ><?php echo $t_data->poqty-$t_data->grnqty; ?></td>
                                        </tr>
										<?php }} ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<div id="printModal" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Print Cheque</h4>
      </div>
      <div class="modal-body">
          <iframe id="printpreview"  style="border: 0px none; width: 100%; height: 250px; overflow: hidden;"></iframe>
      </div>
      <div class="modal-footer">
          <center><button onclick="printTrue();" type="button" class="btn btn-info" data-dismiss="modal">Print This</button></center>
      </div>
    </div>

  </div>
</div>
<div id="learnMore" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Printing Instructions</h4>
      </div>
      <div class="modal-body">
          <p>Use <b>Chrome</b> Browser for proper alignments in printing cheque </p>
          <p>Set margin to none in chrome printing option</p>
          <p><b>Page Settings</b></p>
          <p>8.27 in x 11.69 in</p>
      </div>
      <div class="modal-footer">
          <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
</div>