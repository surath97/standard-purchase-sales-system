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
        .col-sm-3
        {
        width: 17.5%;
        padding: 0px 3px 0px 0px;
        *width: 17.5%;
        } 
    }
    @media (min-width: 992px) {
        .col-sm-2
        {
        width: 14%;
        padding: 0px 3px 0px 0px;
        *width: 14%;
        } 
    }
    @media (min-width: 992px) {
        .col-sm-1
        {
        width: 8%;
        padding: 0px 3px 0px 0px;
        *width: 8%;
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
                Open PI 
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-md-6 pull-right no-padding" style="text-align: right">
            <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat" ><i class="fa fa-list"></i> View Report</label>
            <!-- not work -->
            <button type="button" style="border-radius: 4px;" 
                data-table-landspace="1" data-table="table_report" data-table-cols="11"
                data-table-export-name="Proforma Invoice Details From - <?php echo $from ?> To - <?php echo $to ?>"
                data-table-export-heading="Proforma Invoice Details<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
                value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> 
                Create PDF
            </button>
            <!-- create pdf end -->
            <button type="button" style="border-radius: 4px;"  onclick="tableToExcel('report_tbl', 'report_tbl', 'Open PI Report.xls')"
                data-table="table_report" data-table-cols="11"
                data-table-export-name="Proforma Invoice Details From - <?php echo $from ?> To - <?php echo $to ?>"
                data-table-export-heading="Proforma Invoice Details<br>From - <?php echo $from ?> To - <?php echo $to ?>
                <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
                value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            <label for="reset_form" class="btn btn-warning btn-flat" style="border-radius: 4px;"><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>
    </section>

    <div class="clearfix"></div>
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
                        <form class="form-horizontal" action="<?php echo base_url('Open_reports_con/open_pi_report'); ?>" method="post">
                            <div class="panel-body" style="padding:10px 15px 0 15px;">
                                <div class="col-sm-2">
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
                                        <label for="dates" class="col-sm-12 ">Dates</label>
                                        <div class="col-sm-12">
                                            <!-- <select name="dates"  id="dates" class="form-control required" onchange="change_datePickers();">
                                                <option value="All" <?php if($dates == 'All' )echo 'selected'; ?> >All</option>
                                                <option value="Today" <?php if($dates == 'Today' )echo 'selected'; ?> >Today</option>
                                                <option value="This Week" <?php if($dates == 'This Week' )echo 'selected'; ?> >This Week</option>
                                                <option value="This Month" <?php if($dates == 'This Month' )echo 'selected'; ?> >This Month</option>
                                                <option value="Last Week" <?php if($dates == 'Last Week' )echo 'selected'; ?> >Last Week</option>
                                                <option value="Last Month" <?php if($dates == 'Last Month' )echo 'selected'; ?> >Last Month</option>
                                                <option value="This Financial Year" <?php if($dates == 'This Financial Year' )echo 'selected'; ?> >This Financial Year</option>
                                                <option value="Last Financial Year" <?php if($dates == 'Last Financial Year' )echo 'selected'; ?> >Last Financial Year</option>
                                            </select> -->
                                            <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                                                <?php foreach ($this->date_range_types as $value): ?>
                                                <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'Today': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php echo form_error('dates'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-1">
                                    <div class="form-group">
                                        <label for="from" class="col-sm-12"> From</label>
                                        <div class="col-sm-12 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker erpDatePickerFrom required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                                <!-- <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div> -->
                                            </div>
                                            <?php echo form_error('from'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-1">
                                    <div class="form-group">
                                        <label for="to" class="col-sm-12"> To</label>
                                        <div class="col-sm-12 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker erpDatePickerTo required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                                <!-- <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div> -->
                                            </div>
                                            <?php echo form_error('to'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="from" class="col-sm-12"> Customer</label>
                                        <div class="col-sm-12 ">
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
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="from" class="col-sm-12"> Status</label>
                                        <div class="col-sm-12">
                                            <select class="form-control" name="status" id="vendorName">
                                                <option value="" <?php if($stat == 'All')echo 'selected'; ?>> All</option>
                                                <option value="open" <?php if($stat == 'open')echo 'selected'; ?>>Open</option>
                                                <option value="close"  <?php if($stat == 'close')echo 'selected'; ?>>Close</option>
                                            </select>
                                        </div>
                                        <?php echo form_error('from'); ?>  
                                    </div>
                                </div>
                                <!-- Search bar -->
                                <div class="col-sm-3 pull-right ">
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

                            <div class="box-footer hide">
                                <div class="col-sm-4 btn-toolbar "></div>
                                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                    <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                    <button type="button" id="create_excel" onclick="tableToExcel('report_tbl', 'report_tbl', 'Open PI Report.xls')"  value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                    <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> 
                <div class="clearfix"></div>
                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
                    <div class="">
                        <table id="report_tbl" style=" font-size: 10pt;background-color: #fff;" class=" change_order_items table table-striped table-condensed- table-bordered">
                            <thead>
                                <tr>
                                    <th style="text-align: center">PI Number</th>
                                    <th style="text-align: center">Date</th>
                                    <th style="text-align: center">Customer Name</th>
                                    <th style="text-align: center">Total Qty</th>
                                    <th style="text-align: center">Received Qty</th>
                                    <th style="text-align: center">Balance</th>
                                    <th style="text-align: center" ></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_qty = 0;
                                $total_amount = 0;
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
                                                <td  class="text-blue text-right"  style="text-align: center" ><form action="<?php echo base_url('Open_reports_con/open_pi_detail'); ?>" method="post" target="_blank">
                                                            <input type="hidden" name="view_report" value="view_report">
                                                            <input type="hidden" name="dates" value="All">
                                                            <input type="hidden" name="from" value="<?php echo $from; ?>">
                                                            <input type="hidden" name="to" value="<?php echo $to; ?>">
                                                            <input type="hidden" name="customerName" value="<?php echo $t_data->cusName; ?>">
                                                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                        </form></td>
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
        <div class="apnel-footer"></div>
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