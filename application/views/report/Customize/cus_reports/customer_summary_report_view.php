<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        margin-top: 4px;
    }

    .select2-container--default .select2-selection--single {
        border: 1px solid rgba(0, 0, 0, 0.2);
        border-radius: 0px;
        height: 34px;
        padding-top: 6px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: -2px
    }
</style>
<div class="content-wrapper">
    <section class="content-header">
        <div class="col-sm-4">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Customer Summary Report
            </h1>
        </div>
        <div class="col-sm-6 pull-right" style="text-align: right">
            <label for="view_report" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
            <button type="button" data-table="table_report" data-table-cols="5" data-table-export-name="Customer Summary As Of <?php echo $to; ?>" data-table-export-heading="Customer Summary As Of - <?php echo $to ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
            <button type="button" data-table="table_report" data-table-cols="5" data-table-export-name="Customer Summary As Of <?php echo $to ?>" data-table-export-heading="Customer Summary As Of - <?php echo $to ?>" value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            <label for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>
    </section>
    <div class="clearfix"></div>
    <section class="content">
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
                            <form class="form-horizontal" action="<?php echo base_url('Customer_reports_con/submitReport2'); ?>" method="post">
                                <div class="panel-body">
                                    <div class="col-sm-4 hide">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> From:</label>
                                            <div class="col-sm-8 ">
                                                <div class="input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $from; ?>" data-date-format="yyyy-mm-dd" name="from" id="from" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="">
                                            <label for="to" class="col-sm-4 control-label"> To:</label>
                                            <div class="col-sm-8 no-padding">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd" name="to" id="to" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="">
                                            <label for="selCustomer" class="col-sm-4 control-label ">Customer: </label>
                                            <div class="col-sm-8">
                                                <select name="selCustomer" id="selCustomer" class="form-control required selectize">
                                                    <option value="All">All</option>
                                                    <!-- <option value=""></option> -->
                                                    <?php if (!empty($customerList)) {
                                                        foreach ($customerList as $cus) { ?>
                                                            <option value="<?php echo $cus->customer; ?>" data-cat="<?php echo $cus->customer; ?>" <?php if ($cus->customer == $customers) {
                                                                                                                                                            echo 'selected';
                                                                                                                                                        } ?>> <?php echo $cus->customer; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                                <?php echo form_error('selCustomer'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-3 ">
                                        <div class="form-group">
                                            <label for="selbuyer" class="col-sm-3 control-label ">Rep:</label>
                                            <div class="col-sm-9">
                                                <select name="selbuyer" id="selbuyer" class="form-control selectize">
                                                    <option value="All" <?php // if($dates == 'All' )echo 'selected'; 
                                                                        ?>>All</option>
                                                    <!-- <option value=""></option> -->
                                                    <?php if (!empty($byer)) {
                                                        foreach ($byer as $row) { ?>
                                                            <option value="<?php echo $row->cusInitial; ?>" <?php if ($row->cusInitial == $buyers) {
                                                                                                                    echo 'selected';
                                                                                                                } ?>> <?php echo $row->cusName; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                                <?php echo form_error('selbuyer'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-3 pull-right hide">
                                        <div class="">
                                            <div class="col-sm-12 no-padding">
                                                <div class=" input-group">
                                                    <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-search"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                </div>
                                <div class="box-footer hide">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="button" onclick="tableToExcel('stockreport', 'stockreport', 'Customer Summary.xls');" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit" value="create_print" name="create_print" class="btn bg-red pull-right btn-flat"><i class="fa fa-print"></i> Print</button>
                                        <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="panel-body well">
                        <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
                            <div class="">
                                <table style="font-size: 10pt;background-color: #fff;width:100%;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                                    <thead>
                                        <tr>
                                            <!-- <th style="text-align: center" >Type</th> -->
                                            <th style="text-align: center">Name</th>
                                            <th style="text-align: center">Item</th>
                                            <th style="text-align: center">Rep</th>
                                            <th style="text-align: center">Qty</th>
                                            <th style="text-align: center">Rate</th>
                                            <th style="text-align: center">Amount</th>
                                            <th style="text-align: center">Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;

                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {

                                                $amount = $t_data->totalAmount;
                                                $balance += $amount;

                                                $i++;

                                        ?>
                                                <!--all rows data view row reject one data set // allowed another data set-->
                                                <tr>
                                                    <!-- <td  style="text-align: left" > <?php echo $t_data->Type; ?></td> -->
                                                    <td style="text-align: left"> <?php echo $t_data->cusName; ?></td>
                                                    <td style="text-align: left"> <?php echo $t_data->ItemName; ?></td>
                                                    <td style="text-align: left"> <?php echo $t_data->rep;  ?></td>
                                                    <td style="text-align: center"> <?php echo $t_data->totalQty; ?></td>
                                                    <td style="text-align: right"> <?php echo number_format($t_data->rate, '2', '.', ','); ?></td>
                                                    <td style="text-align: right"> <?php echo number_format($t_data->totalAmount, '2', '.', ','); ?></td>
                                                    <!-- <td style="text-align: right"> <?php //echo number_format($t_data->totalValue, '2', '.', ','); ?></td> -->
                                                    <td style="text-align: right"> <?php echo number_format($balance, '2', '.', ','); ?></td>
                                                </tr>
                                        <?php
                                            }
                                        }

                                        ?>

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
<a id="dlink" style="display:none;"></a>
<script>
    var tableToExcel = (function() {
        var uri = 'data:application/vnd.ms-excel;base64,',
            template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
            base64 = function(s) {
                return window.btoa(unescape(encodeURIComponent(s)))
            },
            format = function(s, c) {
                return s.replace(/{(\w+)}/g, function(m, p) {
                    return c[p];
                })
            }
        return function(table, name, filename) {
            if (!table.nodeType) table = document.getElementById(table)
            var ctx = {
                worksheet: name || 'Worksheet',
                table: table.innerHTML
            }

            document.getElementById("dlink").href = uri + base64(format(template, ctx));
            document.getElementById("dlink").download = filename;
            document.getElementById("dlink").click();

        }
    })()
</script>