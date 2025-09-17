<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Bank Balances Detail
            <!--<small>it all start1s here</small>-->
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
                            <form class="form-horizontal" action="<?php echo base_url('Report_controller/bank_balance_report'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-3">
                                        <script>
//                        window.onload = function () {
//                          change_datePickers();
//                        }

                        function change_datePickers() {
                            var value = $('#dates').val();
//                                                alert(value);
                            var from, to;
                            var today = new Date();

                            var dd = today.getDate();
                            if (dd < 10)
                                dd = '0' + dd;

                            var mm = today.getMonth() + 1; //January is 0!
                            var yyyy = today.getFullYear();

                            today_date = yyyy + '-' + mm + '-' + dd;
//                                                alert(dd);
//                                                alert(yyyy+'-'+mm+'-'+dd);
                            if (value == "All") { // ok
                                from = "1990-01-01";
                                to = today_date;
                            }
                            if (value == "Today") { // ok
                                from = today_date;
                                to = today_date;
                            }
                            if (value == "This Month") {
                                from = yyyy + '-' + mm + '-01';
//                                                    var last_day = new Date(yyyy, mm, 0).getDate();
//                                                    to = yyyy+'-'+mm +'-'+last_day;
                                var last_day = new Date(yyyy, mm, 0).getDate();
                                to = yyyy + '-' + (mm) + '-' + last_day;
//                                                    to = today_date;
                            }
                            if (value == "This Week") {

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
                                from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                to = today_date;
                            }
                            if (value == "Last Week") {
                                var day = today.getDay();
                               
//                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                                var diff = today.getDate() - day + (day == 0 ? -12 : -6);
                                var diff2 = today.getDate() - day + (day == 0 ? -6 : 0);
                                
                                var x = new Date(today.setDate(diff));
                                var y = new Date(today.setDate(diff2));
                               
//                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                to = y.getFullYear() + '-' + (y.getMonth() + 1) + '-' + y.getDate();
                            }
                            if (value == "Last Month") {
                                from = yyyy + '-' + (mm - 1) + '-01';
                                var last_day = new Date(yyyy, mm - 1, 0).getDate();
                                to = yyyy + '-' + (mm - 1) + '-' + last_day;
                            }
                            if (value == "This Financial Year") {
                                from = yyyy + '-04-01';
                                to = (yyyy + 1) + '-03-31';
                            }
                            if (value == "Last Financial Year") {
                                from = (yyyy - 1) + '-04-01';
                                to = (yyyy) + '-03-31';
                            }

                            $('#from').val(from);
                            $('#to').val(to);
                                 $("#from").datepicker("setDate",from)
                                         $("#to").datepicker("setDate",to)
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
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Bank:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9">
                                                <select name="bank"  id="customer" class="form-control selectize" onchange="" >
                                                    <option value="">All</option>
                                                    <?PHP foreach ($bankList as $row){?>
                                                    <option value="<?PHP echo $row->subName2; ?>" <?php if($bank == $row->subName2 )echo 'selected'; ?> ><?PHP echo $row->subName2; ?></option>

                                                    <?PHP } ?>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 pull-right">

                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                                        <button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div>


                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body">
                                <table id="example1" style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <colgroup>
                                        <col width="200px"/>
                                        <col width="100px"/>
                                        <col width="100px"/>
                                        <col width="100px"/>
                                        <col width="100px"/>
                                        <col width="400px"/>
                                        <col width="100px"/>
                                        <col width="100px"/>
                                        <col width="100px"/>
                                        <col width="100px"/>
                                        <col width="100px"/>
                                    </colgroup>
                                    <thead>

                                    <tr>

                                        <th style="text-align: center" >Type</th>
                                        <th style="text-align: center" >Serial No</th>
                                        <th style="text-align: center" >Date</th>
                                        <th style="text-align: center" >Cheque Date</th>
                                        <th style="text-align: center" >Cheque No</th>
                                        <th style="text-align: center" >Description</th>
                                        <th style="text-align: center" >Status</th>
                                        <th style="text-align: center" >Debit</th>
                                        <th style="text-align: center" >Credit</th>
                                        <th style="text-align: center" >Balance</th>
                                        <th style="text-align: center" ></th>
                                    </tr>

                                    </thead>
                                    <tbody>
                                    <?php
                                    $prev   =   "";
                                    $final_total_db    =   0;
                                    $final_total_cr    =   0;
                                    $final_total        =   0;
                                    $total_db   =   0;
                                    $total_cr   =   0;
                                    $balance    =   0;

                                    if(!empty($table_data)){
                                    foreach ($table_data as $row) {
                                        $realName   =   $row->subName2;
                                        $accountName=   explode(":",$realName);
                                        $accountName=   $accountName[0];
                                        $date       =   $row->date;
                                        $serialNo   =   $row->serialNo;
                                        $chqDate    =   $row->date;
                                        $chqNo      =   $row->chqno;
                                        $desc       =   $row->desc;
                                        $Debit      =   $row->Debit;
                                        $credit     =   $row->credit;
                                        $status     =   "";
                                        $opening_balance_db =   0;
                                        $opening_balance_cr =   0;

                                        if($prev!=$row->subName2){
                                            if(!empty($prev)){
                                                ?>
                                                <tr>

                                                    <th style="text-align: center" >Total <?php echo $prev;?></th>
                                                    <th style="text-align: center" ></th>
                                                    <th style="text-align: center" ></th>
                                                    <th style="text-align: center" ></th>
                                                    <th style="text-align: center" ></th>
                                                    <th style="text-align: center" ></th>
                                                    <th style="text-align: center" ></th>
                                                    <th style="text-align: right" ><?php echo number_format($total_db,2);?></th>
                                                    <th style="text-align: right" ><?php echo number_format($total_cr,2);?></th>
                                                    <th style="text-align: right" ><?php echo number_format($balance,2);?></th>
                                                    <th style="text-align: center" ></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="11"></th>
                                                </tr>

                                                <?php
                                                $total_cr   =   0;
                                                $total_db   =   0;
                                                $balance    =   0;
                                            }

                                            if($row->typ=="OB"){
                                                $opening_balance_db    +=   $row->Debit;
                                                $opening_balance_cr    +=   $row->credit;
                                            }else{

                                            }

                                            ?>

                                            <tr>

                                                <th style="text-align: center" ><?php echo $accountName;?></th>
                                                <th style="text-align: center" ></th>
                                                <th style="text-align: center" ></th>
                                                <th style="text-align: center" ></th>
                                                <th style="text-align: center" ></th>
                                                <th style="text-align: center" >Opening Balance</th>
                                                <th style="text-align: center" ></th>
                                                <th style="text-align: center" ></th>
                                                <th style="text-align: center" ></th>
                                                <th style="text-align: right" ><?php echo number_format($opening_balance_db-$opening_balance_cr,2);?></th>
                                                <th style="text-align: center" ></th>
                                            </tr>
                                    <?php
                                            $prev=$row->subName2;
                                        }

                                        $balance                +=    $row->Debit- $row->credit;
                                        $final_total            +=    $row->Debit- $row->credit;

                                        if($row->typ=="OB"){continue;}
                                        $total_db               +=  $row->Debit;
                                        $total_cr               +=  $row->credit;


                                        $final_total_db         +=  $row->Debit;
                                        $final_total_cr         +=  $row->credit;


                                        ?>

                                        <tr>

                                            <td style="text-align: center" ><?php //echo $accountName;?></td>
                                            <td style="text-align: center" ><?php echo $serialNo;?></td>
                                            <td style="text-align: center" ><?php echo $date;?></td>
                                            <td style="text-align: center" ><?php echo $chqDate;?></td>
                                            <td style="text-align: center" ><?php echo $chqNo;?></td>
                                            <td style="text-align: center" ><?php echo $desc;?></td>
                                            <td style="text-align: center" ><?php echo $status;?></td>
                                            <td style="text-align: right" ><?php echo number_format($Debit,2);?></td>
                                            <td style="text-align: right" ><?php echo number_format($credit,2);?></td>
                                            <td style="text-align: right" ><?php echo number_format($balance,2);?></td>
                                            <td style="text-align: center" >
                                                <form
                                                        action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                                                        method="post" target="_blank">
                                                    <input type="hidden" name="view_report" value="view_report">
                                                    <input type="hidden" name="dates" value="All">
                                                    <input type="hidden" name="from" value="<?php echo $from; ?>">
                                                    <input type="hidden" name="to" value="<?php echo $to; ?>">
                                                    <input type="hidden" name="type"
                                                           value="<?php echo $row->typ;?>">
                                                    <input type="hidden" name="serialNo"
                                                           value="<?php echo $row->serialNo;?>">
                                                    <input type="hidden" name="filter"
                                                           value="<?php // echo $t_data->accountSubName;
                                                           ?>">
                                                    <button type="submit"
                                                            class="btn btn-link fa fa-hand-o-up"></button>
                                                </form>
                                            </td>
                                        </tr>

                                    <?php
                                    }
                                    ?>
                                    <tr>

                                        <th style="text-align: center" >Total <?php echo $prev;?></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: right" ><?php echo number_format($total_db,2);?></th>
                                        <th style="text-align: right" ><?php echo number_format($total_cr,2);?></th>
                                        <th style="text-align: right" ><?php echo number_format($balance,2);?></th>
                                        <th style="text-align: center" ></th>
                                    </tr>

                                        <tr>
                                            <th colspan="11"></th>
                                        </tr>
                                    <tr>

                                        <th style="text-align: center" >Final Total </th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: center" ></th>
                                        <th style="text-align: right" ><?php echo number_format($final_total_db,2);?></th>
                                        <th style="text-align: right" ><?php echo number_format($final_total_cr,2);?></th>
                                        <th style="text-align: right" ><?php echo number_format($final_total,2);?></th>
                                        <th style="text-align: center" ></th>
                                    </tr>
                                    <?php } ?>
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

    window.onload = function () {
        $('.selectize').select2();
    }

    $(document).ready(function() {

} );
</script>