<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Open Sales Order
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
                            <form class="form-horizontal" action="<?php echo base_url('Open_reports_con/open_job_report'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <script>
                                            function change_datePickers(){
                                                var value = $('#dates').val();
                                                var from, to;
                                                var today = new Date();
                                                var dd = today.getDate();
                                                if(dd<10) dd= '0'+dd;
                                                var mm = today.getMonth()+1;
                                                var yyyy = today.getFullYear();
                                                var today_date = yyyy+'-'+mm+'-'+dd;

                                                if(value == "All"){
                                                    from = "<?php echo $this->superFrom;?>";
                                                    to = today_date;
                                                }
                                                if(value == "Today"){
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
                                            <label for="dates" class="col-sm-3 control-label ">Dates:</label>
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
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> From: &nbsp;</label>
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
                                            <label for="to" class="col-sm-4 control-label"> To: &nbsp;</label>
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
                                      <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-3 control-label"> Customer: &nbsp;</label>
                                            <div class="col-sm-9 ">
                                                    <select class="form-control" name="customerName" id="customerName">
                                                        <option value=""  <?php if($cust == 'All')echo 'selected'; ?>> All</option>
                                                        <?php foreach($customerList as $ven){ ?>
                                                             <option value="<?php echo $ven->cusName ?>" <?php if($cust == $ven->cusName)echo 'selected'; ?>><?php echo $ven->cusName ?></option>
                                                        <?php } ?>
                                                    </select>
                                             </div>
                                                <?php echo form_error('from'); ?>
                                          
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> Status: &nbsp;</label>
                                            <div class="col-sm-8 ">
                                                    <select class="form-control" name="status" id="vendorName">
                                                        <option value="" <?php if($stat == 'All')echo 'selected'; ?>> All</option>
                                                        <option value="open" <?php if($stat == 'open')echo 'selected'; ?>>Open</option>
                                                        <option value="close"  <?php if($stat == 'close')echo 'selected'; ?>>Close</option>
                                                    </select>
                                             </div>
                                            <?php echo form_error('from'); ?>
                                          
                                        </div>
                                    </div>
                                </div>

                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="button" onclick="tableToExcel('report_tbl', 'report_tbl', 'Open Sales Order Report.xls')"  value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> 
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body">
                                <table id="report_tbl" style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                <thead>
                                    <tr>
                                        <th>SO Number</th>
                                        <th style="text-align: center">Date</th>
                                        <th>Customer Name</th>
                                        <th >Total Qty</th>
                                        <th style="text-align: right">Received Qty</th>
                                        <th style="text-align: right">Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <?php
                                        $total_qty = 0;
                                        $total_received_qty = 0;
                                        $total_balanced = 0;

                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {
                                                ?>
                                                    <tr>
                                                        <td> <?php echo $t_data->serialNo; ?></td>
                                                        <td style="text-align: center"><?php echo $t_data->date; ?></td>
                                                        <td><?php echo $t_data->cusName; ?></td>
                                                        <td style="text-align: right"><?php echo number_format($t_data->total_qty,'2','.',','); ?></td>
                                                        <td style="text-align: right"><?php echo number_format($t_data->transfered_qty,'2','.',','); ?></td>
                                                        <td style="text-align: right"><?php echo number_format($t_data->total_qty-$t_data->transfered_qty,'2','.',','); ?></td>
                                                    </tr>
                                                <?php
                                                $total_amount += $t_data->total_qty;
                                                $total_received_qty+=$t_data->transfered_qty;
                                                $total_balanced+=$t_data->total_qty-$t_data->transfered_qty;
                                            }
                                            ?>
                                                    <tr>
                                                        <td style="text-align: center" colspan="6"></td>
                                                    </tr>
                                                    <tr>
                                                        <td styles="text-align: center" colspan="3"><b>Total </b></td>
                                                        <td style="text-align: right" ><b><?php echo number_format($total_amount,'2','.',','); ?></b></td>
                                                        <td style="text-align: right" ><b><?php echo number_format($total_received_qty,'2','.',','); ?></b></td>
                                                        <td style="text-align: right" ><b><?php echo number_format($total_balanced,'2','.',','); ?></b></td>
                                                    </tr>
                                            <?php
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="apnel-footer"></div>
        </div>
    </section>
</div>

<a id="dlink"></a>
<script>
    window.onload=function () {
        $(".selectize").select2();
    }

    var tableToExcel = (function () {
        var uri = 'data:application/vnd.ms-excel;base64,'
            , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
            , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
            , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
        return function (table, name, filename) {
            if (!table.nodeType) table = document.getElementById(table)
            var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }

            document.getElementById("dlink").href = uri + base64(format(template, ctx));
            document.getElementById("dlink").download = filename;
            document.getElementById("dlink").click();

        }
    })()
</script>