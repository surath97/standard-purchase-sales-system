<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            void Summary Report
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
                            <form class="form-horizontal" action="<?php echo base_url('Customer_reports/void_invoice_view'); ?>" method="post">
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

                                                if(value == "Today"){ // ok
                                                    from = today_date;
                                                    to = today_date;
                                                }
                                                if(value == "This Month"){
                                                    from = yyyy+'-'+mm+'-01';
                                                    var last_day = new Date(yyyy, mm, 0).getDate();
                                                    to = yyyy+'-'+(mm)+'-'+last_day;
                                                }
                                                if(value == "This Week"){
                                                    var day = today.getDay();
                                                    var diff = today.getDate() - day;
                                                    var x = new Date(today.setDate(diff));
                                                    from = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                    to = today_date;
                                                }
                                                if(value == "Last Week"){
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
                                                if(value == "Last Month"){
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
                                                    } else {
                                                        from = yyyy+'-04-01';
                                                        to = (yyyy+1)+'-03-31';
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
                                    <div class="col-sm-4 ">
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
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-3 control-label"> To: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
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
                                                <label for="to" class="col-sm-4 control-label"> invoice: &nbsp;
                                                    <!--<span style="color:red;" >*</span>-->
                                                </label>
                                                <div class="col-sm-8 ">
                                                    <select name="invoice"  id="invoice" class="form-control required" style="width: 150px;margin-left: -19px;" >
                                                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                                                        <option value="Unclassified" <?php if($void_selected == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                                                        <option value="Unclassified" <?php if($void_invoice == 'invoice' )echo 'selected'; ?> >Invoice</option>
                                                        <option value="Unclassified" <?php if($void_cash == 'cashinvoice' )echo 'selected'; ?> >Cash Invoice</option>

                                                    </select>
                                                    <?php echo form_error('invoice'); ?>
                                                </div>
                                            </div>

                                            </div>
                                        <div class="col-sm-3"></div>
                                        <div class="col-sm-3"></div>
                                        </div>



<!--                                    <div class="col-sm-4 checkb">-->
<!--                                        <div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;">-->
<!--                                            <input id="box-3" type="checkbox" name="nopd" id="nopd" value="1" --><?php //if($nopd==1){echo "checked";}?><!-->
<!--                                            <label for="box-3" style="color: #666;">Without PD Cheques</label>-->
<!--                                        </div>-->
<!--                                    </div>-->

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


                                    <div class="col-sm-6 pull-right">

                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                 <button type="submit"  value="create_report" formtarget="_blank" name="submit" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                                                                <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
<!--                                        <button type="submit" value="excel" style="margin-left: 10px;" name="submit" class="btn btn-success pull-right btn-flat"><i class="fa fa-list "></i> Create Excel</button>-->
                                        <button type="submit" value="view" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div>


                            </form>
                            <!--<hr>-->
                        </div>
                </div></div>
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body">
                                <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <thead>

                                    <tr>
                                        <th style="text-align: center" >Invoice No</th>
                                        <th style="text-align: center" >Customer Name</th>
                                        <th style="text-align: center" >date</th>
<!--                                        <th style="text-align: center" >Action</th>-->
<!--                                        <th style="text-align: center" >31-60</th>-->
<!--                                        <th style="text-align: center" >61-90</th>-->
<!--                                        <th style="text-align: center" >>90</th>-->
<!--                                        <th style="text-align: center" >Total</th>-->
                                    </tr>
                                    </thead>
                                    <tbody>
<!--                                    --><?php //print_r($table_data);?>
                                    <?php
                                    if (!empty($table_data)) {
                                        $rowID = 0;
                                        foreach ($table_data as $list) {
                                            ?>
                                            <tr>
                                                <td style="text-align: center"> <?php echo $list->serialNo; ?></td>
                                                <td style="text-align: center"> <?php echo $list->cusName; ?></td>
                                                <td style="text-align: center"> <?php echo $list->date; ?></td>
<!--                                                <td style="text-align: right"> --><?php //echo htmlentities($list->username); ?><!--</td>-->
<!--                                                <td style="text-align: center"><input id="checkbox--><?php //echo $rowID ?><!--" name="checkbox--><?php //echo $rowID ?><!--" type="checkbox">&nbsp;&nbsp;</td>-->
<!--                                                <td style="text-align: center">-->
<!--                                                    <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                        <input type="hidden" name="type" value="--><?php //echo $t_data->Type; ?><!--" >-->
<!--                                                        <!--<input type="hidden" name="serialNo" value="--><?php //echo $t_data->id2; ?><!--" >-->
<!--                                                        <input type="hidden" name="serialNo" value="--><?php //echo $t_data->SerialNo; ?><!--" >-->
<!--                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                    </form>-->
<!--                                                </td>-->
                                                <td hidden="" ><input type="hidden" name="serial<?php echo $rowID ?>" value="<?php echo $list->serialNo; ?>" id="serial<?php echo $rowID ?>"> </td>

                                            </tr>
                                            <?php
                                            $rowID++;
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                                <input type="hidden" id="table_size" name="table_size" value="<?php echo count($table_data);?>" >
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