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
<div class="content-wrapper">
    <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Profit and Loss Report Summary
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-6 pull-right no-padding" style="text-align: right">
            <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
            <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="example1" data-table-cols="2" data-table-export-name="Profit and Loss Report By Summary" data-table-export-heading="Profit and Loss Report by Summary <?php echo (!empty($from) ? '('.$from.')': '') ?>-<?php echo (!empty($to) ? '('.$to.')': '') ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
            <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="example1" data-table-cols="2" data-table-export-name="Profit and Loss Report By Summary" data-table-export-heading="Profit and Loss Report by Summary <?php echo (!empty($from) ? '('.$from.')': '') ?>-<?php echo (!empty($to) ? '('.$to.')': '') ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
            <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>
    </section>
    <style>
        .pnltable tbody tr td:first-child{
            position: relative !important;
            background: rgb(255, 255, 255) none repeat scroll 0% 0% !important;
            min-width: 80px !important;
            left: -10px !important;
        }
    </style>
    <div class="clearfix"></div>
    <!-- Main content -->
    <section class="content" style="padding-top:10px;">
        <div class="sys-notifications">
            <?php
            $success_msg = $this->session->flashdata('success_msg');
            if (!empty($success_msg)) {
                ?>
                <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                    <i class="fa fa-thumbs-o-up fa-fw"></i>
                    <?php echo $this->session->flashdata('success_msg'); ?>
                </div>
                <?php
                $this->session->set_flashdata("success_msg", "");
            }
            ?>
            <?php
            $error_msg = $this->session->flashdata('error_msg');
            if (!empty($error_msg)) {
                ?>
                <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                    <i class="fa fa-thumbs-o-down fa-fw"></i>
                    <?php echo $this->session->flashdata('error_msg'); ?>
                </div>
                <?php
                $this->session->set_flashdata("error_msg", "");
            }
            ?>
        </div>
        <!-- Default box -->
        <div class="panel panel-primary">
            <div class="">
                <div class="">
                    <div class="">
                        <form class="form-horizontal" action="<?php echo base_url('Report/submitProfitAndLostReport_summary'); ?>" method="post">
                            <div class="panel-body" style="padding:10px 15px 0 15px;">
                                    <div class="col-sm-2">
                                        
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-12 ">Dates </label>
                                            <div class="col-sm-12">
                                                <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                                                    <?php foreach ($this->date_range_types as $value): ?>
                                                    <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-12"> From </label>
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
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12"> To </label>
                                            <div class="col-sm-12">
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
                                    <!-- Search bar -->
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

                                <div class="box-footer hide">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <!--<button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>-->
                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="clearfix"></div>
                        <!-- <div class="panel-body well"> -->
                        <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
                            <div class="">
                                <table id="example1" style=" font-size: 10pt;background: #FFF" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <thead>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td style="width:3%;"></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $i = 0;
                                    $subNameLastAmount = 0;
                                    $subNameFirstAmount = 0;
                                    $typeAmount = 0;
                                    //                                        $reportTotal = 0;

                                    $total_income = 0;
                                    $total_cogs = 0;
                                    $total_expences = 0;
                                    $total_other_income = 0;
                                    $total_other_expences = 0;

                                    $netProfit = 0;
                                    $grossProfit = 0;
                                    $otheIncomeAmount = 0;
                                    $otheExpenceAmount = 0;

                                    $type = '';
                                    $previousType = '';
                                    $SubNameFirst = '';
                                    $subNameLast = '';
                                    $count = count($table_data);

                                    if (!empty($table_data)) {
                                        foreach ($table_data as $t_data) {
                                            $i++;
                                            $one_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                            $subNameLastAmount = $t_data->other1;
                                            $type = $t_data->accounttype;
                                            $SubNameFirst = $t_data->Sub1;
                                            $subNameLast = $t_data->accountName;
//                                                $subName = $t_data->subName;
                                            $accounttype = $t_data->accounttype;

                                            if ($type == "Income" || $type == "Other Income") {
                                                // to get real Value Its Mines  Making Plus Value
                                                $subNameLastAmount = $subNameLastAmount * -1;
                                            }
                                            if ($i == 1) {  // Only For the First Row
                                                ?>
                                                <!--                                                        <tr>
                                                                                    <td><b><?php echo $type . 'df'; ?></b></td>
                                                                                    <td></td>
                                                                                </tr>-->
                                                <?php
                                                /*
                                                 */
                                            }// end of first row
                                            // for other rows
                                            if ($i > 1) {
                                                $previousType = $table_data[($i - 2)]->accounttype;
                                            }
                                            if (($previousType == $type) || ($i == 1)) {
                                                if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                                                    ?>
                                                    <!--                                                            <tr>
                                                                                                <td> <?php echo $one_tab . $subNameLast; ?></td>
                                                                                                <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                                            </tr>-->
                                                    <?php
                                                } else {   //  if it has a second subname
                                                    if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                        ?>
                                                        <!--                                                                <tr>
                                                                                                            <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                                                                            <td></td>
                                                                                                        </tr>-->
                                                    <?php } ?>
                                                    <!--                                                            <tr>
                                                                                                <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                                                                <td style="text-align: right" ><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                                            </tr> -->
                                                    <?php
                                                    $subNameFirstAmount += $subNameLastAmount;

                                                    if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                        ?>
                                                        <tr>

                                                            <!--<td><b><?php // echo $one_tab.'Total '.$SubNameFirst;   ?></b></td>-->
                                                            <td><b><?php echo $one_tab . '' . $SubNameFirst; ?></b></td>
                                                            <td style="text-align: right" ><u><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></u></td>
                                                            <td class="text-blue text-center">
                                                                <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                                    <input type="hidden" name="view_report" value="view_report" >
                                                                    <input type="hidden" name="dates" value="All" >
                                                                    <input type="hidden" name="from" value=<?php echo $from; ?>>
                                                                    <input type="hidden" name="to" value="<?php echo $to; ?>" >
                                                                    <input type="hidden" name="accounttype" value="<?php echo $previousType ?>" >
                                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        $subNameFirstAmount = 0;
                                                    }
                                                }
                                                $typeAmount += $subNameLastAmount;
                                            } else { // if new type
                                                ?>
                                                <tr>
                                                    <!--<td><b><?php // echo 'Total '. $previousType;  ?></b></td>-->
                                                    <td><b><?php echo $previousType; ?></b></td>
                                                    <td style="text-align: right"><u><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></u></td>
                                                    <td class="text-blue text-center">
                                                        <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                            <input type="hidden" name="view_report" value="view_report" >
                                                            <input type="hidden" name="dates" value="All" >
                                                            <input type="hidden" name="from" value=<?php echo $from; ?>>
                                                            <input type="hidden" name="to" value="<?php echo $to; ?>" >
                                                            <input type="hidden" name="accounttype" value="<?php echo $previousType; ?>" >
                                                            <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                <?php
                                                if ($previousType == 'Income') {
                                                    $total_income = $typeAmount;
                                                }
                                                if ($previousType == 'Cost of Goods Sold') {
                                                    $total_cogs = $typeAmount;
                                                }
                                                if ($previousType == 'Expense') {

                                                    $total_expences = $typeAmount;
                                                }
                                                if ($previousType == 'Other Income') {
                                                    $total_other_income = $typeAmount;
                                                }

                                                $typeAmount = 0;

                                                if (($previousType == "Cost of Goods Sold" && $type == "Expense") || ($previousType == "Income" && $type == "Expense") || ($previousType == "Income" && $type == "Other Income") || ($previousType == "Income" && $type == "Other Expense") || ($previousType == "Cost of Goods Sold" && $type == "Other Income") || ($previousType == "Cost of Goods Sold" && $type == "Other Expense")) {
                                                    ?>
                                                    <tr>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b><?php echo 'Gross Profit '; ?></b></td>
                                                        <td style="text-align: right" ><u><b><?php echo number_format(($total_income - $total_cogs), '2', '.', ','); ?></b></u></td>
                                                        <td ></td>
                                                    </tr>
                                                    <tr>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                    </tr>
                                                    <?php
                                                }
                                                if (($previousType == "Expense" && $type == "Other Income") || ($previousType == "Income" && $type == "Other Income") || ($previousType == "Income" && $type == "Other Expense") || ($previousType == "Cost of Goods Sold" && $type == "Other Income") || ($previousType == "Cost of Goods Sold" && $type == "Other Expense") || ($previousType == "Expense" && $type == "Other Expense")) {
//
                                                    ?>
                                                    <tr>
                                                       <td ></td>
                                                       <td ></td>
                                                       <td ></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b><?php echo 'Net Ordinary Income'; ?></b></td>
                                                        <td style="text-align: right" ><u><b><?php echo number_format(($total_income - $total_cogs - $total_expences), '2', '.', ','); ?></b></u></td>
                                                        <td class="text-blue text-center">
                                                            <!-- <form action="<?php //echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report" >
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value=<?php //echo $from; ?>>
                                                                <input type="hidden" name="to" value="<?php //echo $to; ?>" >
                                                                <input type="hidden" name="accounttype" value="<?php //echo $previousType; ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form> -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                      <td ></td>
                                                      <td ></td>
                                                      <td ></td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>
                                                <tr>
                                                   <td ></td>
                                                   <td ></td>
                                                   <td ></td>
                                                </tr>
                                                <!--                                                        <tr>
                                                        <td><b><?php echo $type; ?></b></td>
                                                        <td></td>
                                                    </tr>-->
                                                <?php
                                                if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                                                    ?>
                                                    <!--                                                                <tr>
                                                                        <td> <?php echo $one_tab . $subNameLast; ?></td>
                                                                        <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                    </tr>-->
                                                    <?php
                                                } else {   //  if it has a second subname
                                                    if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                        ?>
                                                        <!--                                                                <tr>
                                                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                                                <td></td>
                                                                            </tr>-->
                                                    <?php } ?>
                                                    <!--                                                                <tr>
                                                                        <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                                                        <td style="text-align: right" ><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                                    </tr> -->
                                                    <?php
                                                    $subNameFirstAmount += $subNameLastAmount;

                                                    if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                        ?>
                                                        <tr>
                                                            <!--<td><b><?php // echo $one_tab.'Total '.$SubNameFirst;   ?></b></td>-->
                                                            <td><b><?php echo $one_tab . '' . $SubNameFirst; ?></b></td>
                                                            <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                                        </tr>
                                                        <?php
                                                        $subNameFirstAmount = 0;
                                                    }
                                                }
                                                $typeAmount += $subNameLastAmount;
                                                continue;
                                            }
                                            ?>

                                            <?php
                                        } // end of for loop
                                        if ($type == 'Other Income') {
                                            $total_other_income = $typeAmount;
                                        }
                                        if ($type == 'Other Expense') {
                                            $total_other_expences = $typeAmount;
                                        }

                                        if ($type == 'Expense') {
                                            $total_expences = $typeAmount;
                                        }
                                        if ($type == 'Income') {
                                            $total_income = $typeAmount;
                                        }
                                        if ($type == 'Cost of Goods Sold') {
                                            $total_cogs = $typeAmount;
                                        }

                                        $net_income = ($total_income - $total_cogs - $total_expences) + $total_other_income - $total_other_expences;
                                        ?>
                                        <tr>
                                            <td><b><?php echo '' . $type; ?></b></td>
                                            <td style="text-align: right"><u><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></u></td>
                                            <td class="text-blue text-center">
                                                <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                    <input type="hidden" name="view_report" value="view_report" >
                                                    <input type="hidden" name="dates" value="All" >
                                                    <input type="hidden" name="from" value=<?php echo $from; ?>>
                                                    <input type="hidden" name="to" value="<?php echo $to; ?>" >
                                                    <!-- 2021-05-01 SSD <input type="hidden" name="accounttype" value="<?php //echo $previousType; ?>" > -->
                                                    <input type="hidden" name="accounttype" value="<?php echo $type; ?>" >
                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                </form>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                        </tr>
                                        <tr>
                                            <td styles="text-align: center"><b>Total  Profit / Loss</b></td>
                                            <td style="text-align: right" ><u><u><b><?php echo number_format($net_income, '2', '.', ','); ?></b></u><br></u></td>
                                        <td ></td>
                                        </tr>
                                    <?php }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php ?>
                </div>
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
    $(document).ready(function() {
        $("#example1 tr th:last-child").addClass('remove');
        $("#example1 tr td:last-child").addClass('remove');
    $('#example11').DataTable( {
           ordering: false,

        scrollCollapse: true,
         paging: false,
        dom: 'Bfrtip',
        buttons: [
                {
                extend: 'pdf',
                title: ' Profit and Loss Report Summary'
            },
                {
                extend: 'excelHtml5',
                title: ' Profit and Loss Report Summary'
            }, 'print'  
           

        ]
    } );
} );
</script>