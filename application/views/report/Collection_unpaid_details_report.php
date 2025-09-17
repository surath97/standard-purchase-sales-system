<style>
    /*Checkboxes styles*/
    .checkb input[type="checkbox"] {
        display: none;
    }

    .checkb input[type="checkbox"]+label {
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

    .checkb input[type="checkbox"]+label:last-child {
        margin-bottom: 0;
    }

    .checkb input[type="checkbox"]+label:before {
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

    .checkb input[type="checkbox"]:checked+label:before {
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

    .dt-button {
        display: none !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b{
        margin-top: 4px;
    }
    .select2-container--default .select2-selection--single
    {
        border: 1px solid rgba(0,0,0,0.2);
        border-radius: 0px;
        height: 34px;
        padding-top: 6px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{
        top: -2px
    }
</style>
<div class="content-wrapper">
    <section class="content-header">
        <div class="col-md-6">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Collection Report
            </h1>
        </div>
        <div class="col-md-6 pull-right no-padding" style="text-align: right">
            <label for="view_report" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
            <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="10" data-table-export-name="Collection Report To - <?php echo $to ?> " data-table-export-heading="Collection Report To - <?php echo $to ?> " value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
            <button type="button" data-table="table_report" data-table-cols="10" data-table-export-name="Collection Report To - <?php echo $to ?> " data-table-export-heading="Collection Report To - <?php echo $to ?> " value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            <label for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>
    </section>
    <div class="clearfix"></div>
    <section class="content">

        <div class="panel panel-primary">
            <div class="">
                <div class="">
                    <div class="">
                        <div class="">
                            <form class="form-horizontal" action="<?php echo base_url('Customer_reports/collection_report'); ?>" method="post">
                                <div class="panel-body">
                                    <div class="col-sm-3 no-padding">
                                        <div class="">
                                            <label for="dates" class="col-sm-3 control-label">Dates:</label>
                                            <div class="col-sm-9 no-padding">
                                                <select name="dates" id="erp_date_range_category_select" class="form-control required">
                                                    <?php foreach ($this->date_range_types as $value) : ?>
                                                        <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected' : '') ?>><?php echo $value ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 hide">
                                        <div class="">
                                            <label for="from" class="col-sm-4 control-label"> From: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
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
                                            <label for="to" class="col-sm-3 control-label"> To:</label>
                                            <div class="col-sm-9">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd" name="to" id="to" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="type" class="col-md-5 control-label"> Type:</label>
                                            <div class="col-md-7 no-padding">
                                                <div class=" ">
                                                    <select name="type" class="form-control select2" style="width: 100%;">
                                                        <option value="">All</option>
                                                        <?php foreach ($cusType as $value) { ?>
                                                            <option <?php if ($type == $value->cus_type) { ?> selected="" <?php } ?>><?php echo $value->cus_type; ?></option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
                                                <?php echo form_error('type'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="sitename" class="col-md-3 control-label"> Site:</label>
                                            <div class="col-md-9 no-padding">
                                                <div class=" ">
                                                    <select name="sitename" class="form-control select2" style="width: 100%;">
                                                        <option value="">All</option>
                                                        <?php foreach ($sites as $value) { ?>
                                                            <option <?php if ($site_selected == $value->siteName) { ?> selected="" <?php } ?> value="<?php echo $value->siteName; ?>"><?php echo $value->siteName; ?></option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
                                                <?php echo form_error('sitename'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="classname" class="col-md-3 control-label"> Class:</label>
                                            <div class="col-md-9 no-padding">
                                                <div class=" ">
                                                    <select name="classname" class="form-control select2" style="width: 100%;">
                                                        <option value="">All</option>
                                                        <?php foreach ($classes as $value) { ?>
                                                            <option <?php if ($class == $value->className) { ?> selected="" <?php } ?> value="<?php echo $value->className; ?>"><?php echo $value->className; ?></option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
                                                <?php echo form_error('classname'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="customer" class="col-md-4 control-label"> Customer:</label>
                                            <div class="col-md-8 no-padding">
                                                <div class=" ">
                                                    <select name="customer" class="form-control select2" style="width: 100%;">
                                                        <option value="">All</option>
                                                        <?php foreach ($vendorList as $value) { ?>
                                                            <option <?php if ($cus == $value->cusName) { ?> selected="" <?php } ?> value="<?php echo $value->cusName; ?>"><?php echo $value->cusName; ?></option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
                                                <?php echo form_error('customer'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-3 checkb">
                                        <div class="" style="margin: 10px;color: #666;padding-left: 20px;">
                                            <input id="box-3" type="checkbox" name="nopd" id="nopd" value="1" <?php if ($nopd == 1) {
                                                                                                                    echo "checked";
                                                                                                                } ?>>
                                            <label for="box-3" style="color: #666;">Without PD</label>
                                        </div>
                                    </div>

                                    <div class="col-sm-3 pull-right noPadd">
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


                                    <div class="col-sm-6 pull-right hide">
                                        <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="button" onclick="$('.dt-button.buttons-pdf.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="button" id="" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit" id="view_report" value="view_report" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="panel-body well">
                        <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
                            <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                                <thead>
                                    <tr>
                                        <th style="text-align: center">Customer</th>
                                        <th style="text-align: center">Type</th>
                                        <th style="text-align: center">Date</th>
                                        <th style="text-align: center">Number</th>
                                        <th style="text-align: center">Due Date</th>
                                        <th style="text-align: center">Aging</th>
                                        <th style="text-align: center">Class</th>
                                        <th style="text-align: center">Site</th>
                                        <th style="text-align: center">Amount</th>
                                        <th style="text-align: center">Balance</th>
                                        <th style="text-align: center" class="remove">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $prev   =   "";
                                    $final_total    =   0;
                                    $sub_total      =   0;
                                    $i              =   0;
                                    $openingBal     =   0;
                                    $v              =   0;
                                    $v = 0;
                                    $prev   =   "";
                                    $prev   =   "";
                                    $today          =   date("Y-m-d");

                                    foreach ($table_data as $row) {
                                        $openingBal    =   0;
                                        if ($row->type == 'Invoice') {

                                            if ($row->debit != 0) {
                                                $base_amount    =   $row->debit;
                                            } else {
                                                $base_amount    =   $row->credit * -1;
                                            }
                                            if ((float)$base_amount != 0) {
                                                if ($row->cusName != $prev) {
                                                    if ($i != 0) {
                                    ?>
                                                        <tr>
                                                            <td style="text-align: left; text-decoration: unset;" colspan="8"><b>Total <?php echo $prev; ?></b></td>
                                                            <td style="text-align: right; text-decoration: unset;"><b><?php echo number_format($sub_total, 2); ?></b></td>
                                                            <td style="text-align: right; text-decoration: unset;"><b><?php echo number_format($sub_total, 2); ?></b></td>
                                                            <td style="text-align: center; text-decoration: unset;"></td>
                                                        </tr>
                                                    <?php
                                                        $sub_total = 0;
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td style="text-align: center" colspan="10"><b></b></td>
                                                        <td style="text-align: center"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: left;" colspan="10"><b><?php echo $row->cusName; ?></b></td>
                                                        <td style="text-align: center"></td>
                                                    </tr>
                                                    <?php
                                                    $prev = $row->cusName;
                                                    $sub_total          += $openingBal;
                                                    $final_total         += $openingBal;
                                                    ?>
                                                <?php
                                                }
                                                if (empty($row->due_date)) {
                                                    $due_date   =   $row->date;
                                                } else {
                                                    $due_date   =   $row->due_date;
                                                }
                                                $date1 = date_create($due_date);
                                                $date2 = date_create($to);
                                                $diff = date_diff($date1, $date2);
                                                $aging = $diff->format("%a");

                                                if ($due_date > $to) {
                                                    $aging = 0;
                                                }
                                                $sub_total          += $base_amount;
                                                $final_total         += $base_amount;
                                                if (!empty($row->type) && $aging>0) {
                                                ?>

                                                    <tr>
                                                        <td style="text-align: center"></td>
                                                        <td style="text-align: left"><?php echo $row->type; ?></td>
                                                        <td style="text-align: left;background-color: <?php if ($row->date > $today) {
                                                                                                            echo $this->highlightedColor;
                                                                                                        } ?>"><?php echo $row->date; ?></td>
                                                        <td style="text-align: left"><?php echo $row->serialNo; ?></td>
                                                        <td style="text-align: left"><?php echo $due_date; ?></td>
                                                        <td style="text-align: left"><?php echo $aging; ?></td>
                                                        <td style="text-align: left"><?php echo $row->class; ?></td>
                                                        <td style="text-align: left"><?php echo $row->site; ?></td>
                                                        <td style="text-align: right"><?php echo number_format($base_amount, 2); ?></td>
                                                        <td style="text-align: right"><?php echo number_format($sub_total, 2); ?></td>
                                                        <td style="text-align: center">

                                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report">
                                                                <input type="hidden" name="dates" value="All">
                                                                <input type="hidden" name="from" value="<?php echo $from; ?>">
                                                                <input type="hidden" name="to" value="<?php echo $to; ?>">
                                                                <input type="hidden" name="type" value="<?php echo $row->type; ?>">
                                                                <input type="hidden" name="serialNo" value="<?php echo $row->serialNo; ?>">
                                                                <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;
                                                                                                            ?>">
                                                                <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>

                                                        </td>
                                                    </tr>


                                    <?php
                                                }
                                                $i++;
                                            }
                                        }
                                    }
                                    ?>

                                    <tr>
                                        <td style="text-align: left; text-decoration: unset;" colspan="8"><b>Total <?php echo $prev; ?></b></td>
                                        <td style="text-align: right; text-decoration: unset;"><b><?php echo number_format($sub_total, 2); ?></b></td>
                                        <td style="text-align: right; text-decoration: unset;"><b><?php echo number_format($sub_total, 2); ?></b></td>
                                        <td style="text-align: center; text-decoration: unset;"></td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: left" colspan="10"><b></b></td>
                                        <td style="text-align: center"></td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: left; text-decoration:inherit;" colspan="8"><b> Total</b></td>
                                        <td style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($final_total, 2); ?></b></td>
                                        <td style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($final_total, 2); ?></b></td>
                                        <td style="text-align: center; text-decoration:inherit;"></td>
                                    </tr>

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
    $(document).ready(function() {
        $('#table_report tbody tr td:last-child').addClass('remove');
    });
</script>