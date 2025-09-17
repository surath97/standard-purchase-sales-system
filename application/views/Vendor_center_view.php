<?php

/**
 * Created by PhpStorm.
 * User/Developer: Dinesh Lakmal
 * Date: 12/3/2016
 * Time: 11:11 AM
 */
?>
<!-- Content Wrapper. Contains page content -->
<style>
    .table-hover thead tr:hover th,
    .table-hover tbody tr:hover td {
        background-color: #C0C0C0;
    }
    div.dataTables_filter input{
        width: 202px !important;
        /*margin-left: -21px !important;*/
    }
    label {
        display: block;
        float: left;
        width: 100%;
    }
    #reportUl li a{
    padding-left:2px;
    }
   #my_data_table_cus_filter {
        float: left !important;
        margin-left:-140px !important;
    }
    .content {
        min-height: 250px;
        padding: 15px 15px 0.1px 15px;
        margin-right: auto;
        margin-left: auto;
        padding-left: 15px;
        padding-right: 15px;
        margin-bottom:auto;
    }

    div.dataTables_filter input {
        width: 202px !important;
        /*margin-left: -21px !important;*/
    }

    tbody {
        font-size: 14px;
    }
</style>
<script>
    window.onload = $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
</script>
<?php
$prev_page      =   "";
$current_con2    =   explode("/", str_replace(base_url(), "", $_SERVER['HTTP_REFERER']));
$current_con     =   $current_con2[0];
if ($current_con == "customer_controll") {
    $current_con    =   $current_con2[0] . "/" . $current_con2[1];
}
$list_array = array('Grn_control#invoice', 'Grn_returns_control#proforma_invoice', 'Issue_note_controll#cash_invoice', 'Bill_Controll#svat_invoice', 'Pay_bill_control#sales_return');

foreach ($list_array as $row) {
    $arr    =   explode("#", $row);

    if ($arr[0] == $current_con) {
        $prev_page  =   $arr[1];
    }
}

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) Removed-->

    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                    ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px;margin-bottom: 0;">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                    <?php $this->session->set_flashdata("success_msg", "");
                    }
                    ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px;margin-bottom: 0;">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    <?php $this->session->set_flashdata("error_msg", "");
                    } ?>
                </h5>
                <div class="col-sm-12 no-padding" style="">
                    <div class="col-sm-6 header-new-child no-padding">
                        <section class="content-header ">
                            <h1 class="" style="margin-top:-12px; position:absolute;">
                                <i class="fa fa-bars"></i> &nbsp;
                                Vendor Center
                            </h1>
                        </section>
                    </div>

                <div class="col-sm-6  header-new-child">
                    <span class="pull-right">
                    <div class="btn-group" role="group">

                        <a class="btn btn-success" href="<?php echo base_url('Vender_list_control/LoadVenderAddView'); ?>">New Vendor</a>
                        <!-- <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            New Vendor
                            <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="<?php //echo base_url('Vender_list_control/LoadVenderAddView');
                                            ?>">New</a></li>
                            <li><a href="<?php //echo base_url('Vender_list_control/loadInactiveVendorsView');
                                            ?>">Inactive List</a></li>
                        </ul> -->
                        <!--</div>-->
                    </div>
                    <div class="btn-group" role="group">
                        <!--<div class="col-sm-1 pull-right">-->
                        <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            New Transaction
                            <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo base_url('Grn_control/LoadAddNewGRNView'); ?>">GRN</a></li>
                            <li><a href="<?php echo base_url('Grn_returns_control/LoadAddNewAccountView'); ?>">GRN Returns</a></li>
                            <li><a href="<?php echo base_url('Bill_Controll/LoadAddBill_View'); ?>">Bill</a></li>
                            <li><a href="<?php echo base_url('Pay_bill_control/loadAddpayBill_view'); ?>">Pay Bill</a></li>
                        </ul>
                        <!--</div>-->
                    </div>
                    <div class="btn-group " role="group">
                                <label class="btn btn-success new-btn pull-right dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Vendor Reports <span class="caret"></span></label>

                                    <ul class="dropdown-menu dropdown-menu-right" id="reportUl">
                                            <?php if($this->viewper[0]->vendoragingsummary==1){?>
                                                <li><a  target="_blank" onclick="" href="<?php echo base_url('Vendor_reports/aging_summary'); ?>"><i class="fa fa-file-text-o "></i> AP Aging Summary</a></li>
                                            <?php } ?>
                                            <?php if($this->viewper[0]->vendoragingdetail==1){?>
                                                <li><a  target="_blank" onclick="" href="<?php echo base_url('Vendor_reports/aging_details'); ?>"><i class="fa fa-file-text-o "></i> AP Aging Details</a></li>
                                            <?php } ?>
                                            <?php if($this->viewper[0]->vendorbalancesummary==1){?>
                                                <li><a  target="_blank" onclick="" href="<?php echo base_url('Vendor_reports/venderBalanceSummary'); ?>"><i class="fa fa-file-text-o "></i> Vendor Balance Summary</a></li>
                                            <?php } ?>
                                            <?php if($this->viewper[0]->vendorbalancedetails==1){?>
                                                <li><a  target="_blank" onclick="" href="<?php echo base_url('Vendor_reports/venderBalanceDetails'); ?>"><i class="fa fa-file-text-o "></i> Vendor Balance Details</a></li>
                                            <?php } ?>
                                            <?php if($this->viewper[0]->unpaidbill==1){?>
                                                <li><a  target="_blank" onclick="" href="<?php echo base_url('Vendor_reports/unpaid_bills'); ?>"><i class="fa fa-file-text-o "></i> Unpaid Bills</a></li>
                                            <?php } ?>
                                            <?php if($this->viewper[0]->settlementofbills==1){?>
                                                <li><a  target="_blank" onclick="" href="<?php echo base_url('Report/SettlementOfBillsReport'); ?>"><i class="fa fa-file-text-o "></i> Settlement of Bills</a></li>
                                            <?php } ?>
                                            <?php if($this->viewper[0]->purchasesreport==1){?>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByVendorSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Vendor Summary</a></li>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByVendorDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Vendor Details</a></li>
                                            <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByItemSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Item Summary</a></li>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByItemDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Item Details</a></li>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByClassSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Class Summary</a></li>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByClassDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Class Details</a></li>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseBySiteSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Site Summary</a></li>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseBySiteDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Purchase by Site Details</a></li> -->
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/openPurchaseOrderReport'); ?>"><i class="fa fa-file-text-o "></i> Open Purchase Order Report</a></li>
                                            <li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/openPurchaseRequestReport'); ?>"><i class="fa fa-file-text-o "></i> Open Purchase Requests </a></li>
                                            <?php } ?>
                                    </ul>
                            </div>
                </div>
            </span>
        </div>
    </div>
            <div class="box-body well">
                <?PHP //print_r($list);
                ?>
                <div class="col-sm-12 animated zoomIn" style="padding: 0px;">
                    <!--                    <div class="">-->

                    <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                    <!--                    <pre>
                    <?PHP

                    //                    foreach ($table_data as $v_data){
                    //
                    //                    }
                    ?>
                    </pre>-->
                    <div class="col-sm-3" style="padding: 0 10px 0 0;">
                        <ul class="nav nav-tabs">
                            <li id="cus_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#Expenses">Vendor</a></li>
                            <li class="active" id="trans_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#items">Transactions</a></li>

                        </ul>
                        <div class="tab-content" style="border: 1px solid #e3dddd;">
                            <div id="Expenses" class="tab-pane fade in " style="overflow-y: scroll;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_table_cus" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <!--                                    <th style="text-align: center">Code</th>-->
                                            <th style="text-align: center" hidden>Vendor Name</th>
                                            <th style="text-align: center" hidden>Amount</th>
                                            <!--                                    <th style="text-align: center">Action </th>-->
                                            <th class="hide"></th>
                                            <th class="hide"></th>
                                            <th class="hide"></th>
                                            <th class="hide"></th>
                                            <th class="hide"></th>
                                            <th class="hide"></th>
                                            <th class="hide"></th>
                                            <th class="hide"></th>
                                            <th class="hide"></th>

                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 14px;">
                                        <?php
                                        if (!empty($list)) {
                                            $i = 0;
                                            //                                            echo count($list);
                                            foreach ($list as $list_item) {
                                                //                                                foreach ($table_data as $cus_balance) {
                                                if ($list_item->venderName != '') {
                                        ?>
                                                    <tr>
                                                        <!--                                            <td>-->
                                                        <?php //echo $list_item->cc;
                                                        ?>
                                                        <!--</td>-->
                                                        <td id="cus_name_td<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);"> <?php echo $list_item->venderName; ?>
                                                            <input type="hidden" name="cus_name<?PHP echo $i; ?>" id="cus_name<?PHP echo $i; ?>" value="<?php echo $list_item->venderName; ?>">
                                                        </td>
                                                        <td id="cus_amount<?PHP echo $i; ?>" style="text-align: right" onclick="show_detail(<?PHP echo $i; ?>);" hidden>
                                                            <?php
                                                            $ven_amount = 0;
                                                            //                                                    echo $list_item->cc;
                                                            foreach ($table_data as $v_balance) {
                                                                $ven_amount;

                                                                if ($v_balance->cusName == $list_item->venderName) {
                                                                    $ven_amount += $v_balance->Amount;
                                                                } else {
                                                                    continue;
                                                                }
                                                            }
                                                            echo number_format($ven_amount, 2, '.', ',');
                                                            ?>
                                                        </td>

                                                        <!--                                            <td class="text-blue text-right">-->
                                                        <!--                                                <a type="button" href="-->
                                                        <?php //echo base_url('Customer_list_control/selectUpdate').'/'.$list_item->cusnum;
                                                        ?>
                                                        <!--"><i class="fa fa-hand-o-up "></i></a>-->
                                                        <!---->
                                                        <!--                                            </td>-->
                                                        <td class="hide" id="cus_code<?PHP echo $i; ?>"> <?php echo $list_item->cc; ?></td>
                                                        <td class="hide" id="com_name<?PHP echo $i; ?>"> <?php echo $list_item->companyName; ?></td>
                                                        <td class="hide" id="cus_add<?PHP echo $i; ?>"> <?php echo $list_item->address; ?></td>
                                                        <td class="hide" id="con_person<?PHP echo $i; ?>"> <?php echo $list_item->contact; ?></td>
                                                        <td class="hide" id="cus_phone<?PHP echo $i; ?>"> <?php echo $list_item->phone; ?></td>
                                                        <td class="hide" id="cus_fax<?PHP echo $i; ?>"> <?php echo $list_item->fax; ?></td>
                                                        <td class="hide" id="cus_email<?PHP echo $i; ?>"> <?php echo $list_item->email; ?></td>

                                                        <td class="hide" id="cus_id<?PHP echo $i; ?>"> <?php echo $list_item->vendernum; ?></td>
                                                        <td class="hide" id="crdt_limit<?PHP echo $i; ?>"> <?php echo $list_item->creditLimit; ?></td>
                                                    </tr>
                                        <?php

                                                }
                                                //                                                }
                                                $i++;
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="items" class="tab-pane fade in active" style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <ul class="nav nav-pills nav-stacked">
                                    <!-- <li id=""><a data-toggle="tab" href="#job_order" onclick="show_tab('job_order');">Purchase Requisition</a></li> -->
                                    <!-- <li id=""><a data-toggle="tab" href="#estimate" onclick="show_tab('estimate');">Purchase Order</a></li> -->
                                    <li id="" class="active"><a data-toggle="tab" href="#invoice" onclick="show_tab('invoice');">GRN</a></li>
                                    <li id=""><a data-toggle="tab" href="#proforma_invoice" onclick="show_tab('proforma_invoice');">GRN Returns</a></li>
                                    <!-- <li id=""><a data-toggle="tab" href="#cash_invoice" onclick="show_tab('cash_invoice');">Service PO</a></li> -->
                                    <li id=""><a data-toggle="tab" href="#svat_invoice" onclick="show_tab('svat_invoice');">Bill</a></li>
                                    <li id=""><a data-toggle="tab" href="#sales_return" onclick="show_tab('sales_return');">Pay Bill</a></li>

                                    <!--                                    <li id=""><a data-toggle="tab" href="#dispatch_note" onclick="show_tab('dispatch_note');">Dispatch Note</a></li>-->
                                    <!--                                    <li class="active" id=""><a data-toggle="tab" href="#customerPay" onclick="show_tab('customerPay');">Customer Pay</a></li>-->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 pull-right" style=" padding: 0px; margin-bottom: -20px;">
                        <button type="button" class="btn btn-info pull-right" id="back" style="display: none;"><i class="fa fa-hand-o-left" aria-hidden="true"></i>&nbsp;Back</button>
                        <div class="panel" id="cus_panel" style="display: none;margin-left: -28px;">
                            <div class="panel-heading" style="">

                                <h3 class="col-sm-6" style="margin-top: 0;padding-left: 0px;">Vendor Information<small>&nbsp;&nbsp;&nbsp;&nbsp;<a id="edit_cus" class="btn btn-default" data-toggle="tooltip" title="" data-widget="chat-pane-toggle" data-original-title="Edit Vendor" onclick="goEdit();"> <i class="fa fa-pencil"></i></a></small></h3>
                                <div class="col-sm-2 pull-right ">



                                </div>
                                <hr class="col-sm-12" style="border: 1px solid #e3dddd; margin-top: 0px;">
                            </div>
                            <div class="panel panel-body">
                                <div class="row" style="margin-top: -26px;">
                                    <div class="col-sm-12">
                                        <div class="col-sm-6">

                                            <!--                                            <div class="col-sm-6">-->
                                            <!--                                                <span style="margin-left: 63px;">Code&nbsp;:</span><br>-->
                                            <!--                                                <span style="position: absolute;margin-left: -2px;">Company Name&nbsp;:</span><br><br>-->
                                            <!--                                                <span style="margin-left: 45px;">Address&nbsp;:<br>-->
                                            <!--                                            </div>-->
                                            <!--                                            <div class="col-sm-6">-->
                                            <!---->
                                            <!--                                                <span id="code"></span><br>-->
                                            <!--                                                <span id="com_name"></span><br><br>-->
                                            <!--                                                </span> <span id="addr"></span><br>-->
                                            <!--                                            </div>-->
                                            <table class="cont_info" style="width: 400px;">
                                                <tr>
                                                    <th style="width: 70px;vertical-align: top;">Code </th>
                                                    <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width: 350px;vertical-align: top;"> <span id="code"></span></td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 70px;vertical-align: top;">Company</th>
                                                    <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width: 350px;vertical-align: top;"> <span id="com_name"></span></td>
                                                </tr>

                                                <tr>
                                                    <th style="width: 70px;vertical-align: top;">Address </th>
                                                    <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width: 350px;vertical-align: top;"> <span id="addr"></span></td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 70px;">Balance</th>
                                                    <th style="width: 20px;">&nbsp; : &nbsp;</th>
                                                    <td style="width: 350px;"> <span class="bg-aqua-active" style="padding: 0 5px;" id="venbal_div"></span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-sm-6">
                                            <!--                                            <span>Contact Person&nbsp;:</span> <span id="con_person"></span><br>-->
                                            <!--                                            <span style="margin-left: 52px;">Phone&nbsp;:</span> <span id="phone"></span><br>-->
                                            <!--                                            <span style="margin-left: 70px;">Fax&nbsp;:</span> <span id="fax"></span><br>-->
                                            <!--                                            <span style="margin-left: 57px;">Email&nbsp;:</span> <span id="email"></span><br>-->
                                            <table class="cont_info" style="width: 370px;">
                                                <tr>
                                                    <th style="width: 100px;vertical-align: top;">Contact</th>
                                                    <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width: 320px;vertical-align: top;"> <span id="con_person"></span></td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 100px;vertical-align: top;">Phone</th>
                                                    <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width: 320px;vertical-align: top;"> <span id="phone"></span></td>
                                                </tr>
                                                <tr class="hide">
                                                    <th style="width: 100px;vertical-align: top;">Fax</th>
                                                    <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width: 320px;vertical-align: top;"> <span id="fax"></span></td>
                                                </tr>
                                                <tr>
                                                    <th style="width:100px;vertical-align: top;">Email</th>
                                                    <th style="width:20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width:320px;vertical-align: top"> <span id="email"></span></td>
                                                </tr>
                                                <tr>
                                                    <th style="width:100px;vertical-align: top;">Credit Limit</th>
                                                    <th style="width:20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                                    <td style="width:320px;vertical-align: top"> <span id="crdtlimit"></span></td>
                                                </tr>

                                            </table>
                                        </div>
                                        <input id="cus_no" class="hide">
                                        <input id="cus_name" class="hide">
                                        <br><br><br><br>
                                    </div>
                                    <!--                                    <div class="col-sm-4">-->
                                    <!--                                        <button type="button" class="btn btn-info" id="snapshot" style="margin-right: 16px;margin-top: 2px;"><i class="fa fa-eye" aria-hidden="true"></i>&nbsp; Snapshot</button>-->
                                    <!--                                    </div>-->

                                    <!--=================starting of customer information below tab panes==============-->
                                    <style>
                                        .nav-pills {
                                            border-top: 1px solid #337ab7;
                                        }

                                        .nav-pills li a:hover {
                                            background-color: #337ab7;
                                            color: #FFF;
                                        }

                                        .nav-pills2 {
                                            border-top: 1px solid #337ab7;
                                            border-bottom: 1px solid #337ab7;
                                        }
                                    </style>
                                    <ul style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; width: 100%; margin-top: 165px;clear:both;" class="nav nav-pills">
                                        <li><a data-toggle="tab" href="#Invoice1" id="in1" onclick="showIn();">GRN</a></li>
                                        <li><a data-toggle="tab" href="#ProformaInvoice1" id="pro_in1" onclick="showProIn();">GRN Returns</a></li>
                                        <li><a data-toggle="tab" href="#SVATInvoice1" id="svat1" onclick="showSVAT();">Bill</a></li>
                                        <li><a data-toggle="tab" href="#SalesReturn1" id="sale_re1" onclick="showSalere();">Pay Bill</a></li>
                                    </ul>
                                    <br>
                                    <div class="box-body tab-content">
                                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                                        <div id="PR1" class="col-sm-12 tab-pane fade in active  no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                                            <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                                <!--<table id="my_data_table7" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">-->

                                                <thead style="background-color: white;">
                                                    <tr>
                                                        <th style="text-align: center;width:100px">Number</th>
                                                        <th style="text-align: center;width:100px">Date</th>
                                                        <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                        <th style="text-align: center;width:100px">Amount</th>
                                                        <!--<th> Type</th>-->
                                                        <!--<th>Description</th>-->
                                                        <th style="text-align: center;width:100px">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="PR1_body">

                                                </tbody>
                                            </table>
                                        </div>

                                        <div id="Invoice1" class="col-sm-12 tab-pane fade in overflow-auto no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                                            <table id="my_data_table112" name="Invoice" class="table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;">
                                                    <tr>
                                                        <th style="text-align: center;width:100px">Number</th>
                                                        <th style="text-align: center;width:100px">Date</th>
                                                        <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                        <th style="text-align: center;width:100px">Amount</th>
                                                        <!--<th> Type</th>-->
                                                        <!--<th>Description</th>-->
                                                        <th style="text-align: center;width:100px">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="Invoice1_body">

                                                </tbody>
                                            </table>
                                        </div><!-- End Invoice Table-->
                                        <div id="Estimate1" class="col-sm-12 tab-pane fade in overflow-auto no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                                            <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;">
                                                    <tr>
                                                        <th style="text-align: center;width:100px">Number</th>
                                                        <th style="text-align: center;width:100px">Date</th>
                                                        <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                        <th style="text-align: center;;width:100px">Amount</th>
                                                        <!--<th> Type</th>-->
                                                        <!--<th>Description</th>-->
                                                        <th style="text-align: center;;width:100px">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="Estimate1_body">

                                                </tbody>
                                            </table>
                                        </div><!-- End Estimate Table-->
                                        <div id="ProformaInvoice1" class="col-sm-12 tab-pane fade in overflow-auto no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                                            <table id="my_data_table21" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;">
                                                    <tr>
                                                        <th style="text-align: center;width:100px">Number</th>
                                                        <th style="text-align: center;width:100px">Date</th>
                                                        <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                        <th style="text-align: center;width:100px">Amount</th>
                                                        <!--<th> Type</th>-->
                                                        <!--<th>Description</th>-->
                                                        <th style="text-align: center;width:100px">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="ProformaInvoice1_body">

                                                </tbody>
                                            </table>
                                        </div><!-- End Proforma Invoice Table-->
                                        <div id="CashInvoice1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                                            <table id="my_data_table3x1" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;">
                                                    <tr>
                                                        <th style="text-align: center;width:100px">Number</th>
                                                        <th style="text-align: center;width:100px">Date</th>
                                                        <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                        <th style="text-align: center;width:100px">Amount</th>
                                                        <!--<th> Type</th>-->
                                                        <!--<th>Description</th>-->
                                                        <th style="text-align: center;width:100px">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="CashInvoice1_body">

                                                </tbody>
                                            </table>
                                        </div><!-- End Cash Invoice Table-->
                                        <div id="SVATInvoice1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                                            <table id="my_data_table41" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;">
                                                    <tr>
                                                        <th style="text-align: center;width:100px">Number</th>
                                                        <th style="text-align: center;width:100px">Date</th>
                                                        <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                        <th style="text-align: center;width:100px">Amount</th>
                                                        <!--<th> Type</th>-->
                                                        <!--<th>Description</th>-->
                                                        <th style="text-align: center;width:100px">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="SVATInvoice1_body">

                                                </tbody>
                                            </table>
                                        </div><!-- End SVAT Invoice  Table-->
                                        <div id="SalesReturn1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                                            <table id="my_data_table51" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;">
                                                    <tr>
                                                        <th style="text-align: center;width:100px">Number</th>
                                                        <th style="text-align: center;width:100px">Date</th>
                                                        <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                        <th style="text-align: center;width:100px">Amount</th>
                                                        <!--<th> Type</th>-->
                                                        <!--<th>Description</th>-->
                                                        <th style="text-align: center;width:100px">Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="SalesReturn1_body">

                                                </tbody>
                                            </table>
                                        </div><!-- End Sales Return  Table-->
                                    </div><!-- End box-body tab-content  -->

                                    <!--ending of customer information below tab panes-->
                                </div>
                            </div>
                        </div>
                        <div class="panel" id="snapshot_panel" style="display: none;">
                            <div class="panel-heading" style="margin-top: -20px;">
                                <h3>Snapshot &nbsp; </h3>
                                <hr style="border: 1px solid #e3dddd; margin-top: 0px;">
                            </div>
                            <div class="panel panel-body" style="margin-top: -32px;">
                                <!--stating of the charts in snapshort panel-->
                                <form action="<?PHP echo base_url(); ?>Snapshot_con/viewsaleByCustomerDetailsReport" method="post">
                                    <div class="col-sm-4" style="padding: 0px;">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Vendor:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <!--                                            --><?PHP //echo $customer;
                                                                                                ?>
                                            <div class="col-sm-9">
                                                <select name="customer" id="customerName" class="form-control required">
                                                    <!--                                                        <option value="All"  >All</option>-->
                                                    <?PHP foreach ($list as $ven_name) { ?>
                                                        <option value="<?PHP echo $ven_name->venderName; ?>" <?PHP if ($ven_name->venderName == $customer1) {
                                                                                                                    echo 'selected';
                                                                                                                } ?>><?PHP echo $ven_name->venderName; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <br>
                                    </div>
                                </form>
                                <br><br><br>
                                <div class="col-md-6">
                                    <!-- BAR CHART -->
                                    <div class="box box-success">
                                        <div class="box-header with-border">
                                            <h3 class="box-title">Sales History</h3>
                                            <div class="box-tools pull-right">
                                                <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                                <!--                                            <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>-->
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <iframe src="<?PHP echo base_url('Customer_center_con/iframe_snap_sales'); ?>" style="border:none;width:106%;height:261px; margin-left: -3%;" name="newurl2" id="newurl2"></iframe>
                                        </div><!-- /.box-body -->
                                    </div><!-- /.box -->
                                </div><!-- /.col -->
                                <div class="col-md-6">
                                    <script>
                                        function change_datePickers() {
                                            var value = $('#dates').val();

                                            var from, to;
                                            var today = new Date();

                                            var dd = today.getDate();
                                            if (dd < 10) dd = '0' + dd;

                                            var mm = today.getMonth() + 1; //January is 0!
                                            var yyyy = today.getFullYear();

                                            today_date = yyyy + '-' + mm + '-' + dd;

                                            if (value === "All") { // ok
                                                from = "1900-01-01";
                                                to = today_date;
                                            }
                                            if (value === "Today") { // ok
                                                from = today_date;
                                                to = today_date;
                                            }
                                            if (value === "This Month") {
                                                from = yyyy + '-' + mm + '-01';

                                                var last_day = new Date(yyyy, mm, 0).getDate();
                                                to = yyyy + '-' + (mm) + '-' + last_day;
                                            }
                                            if (value === "This Week") {

                                                var day = today.getDay();

                                                var diff = today.getDate() - day;

                                                var x = new Date(today.setDate(diff));

                                                from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                to = today_date;
                                            }
                                            if (value === "Last Week") {

                                                var day = today.getDay();
                                                var day2 = day + 7;
                                                day += 1;

                                                var diff = today.getDate() - day;
                                                var diff2 = today.getDate() - day2;

                                                var x = new Date(today.setDate(diff));

                                                today = new Date();
                                                var x2 = new Date(today.setDate(diff2));
                                                from = x2.getFullYear() + '-' + (x2.getMonth() + 1) + '-' + x2.getDate();
                                                to = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                            }
                                            if (value === "Last Month") {
                                                //                                                    alert(mm);
                                                if (mm === 1) {
                                                    var temp_mm = 12;
                                                    var temp_yy = yyyy - 1;
                                                } else {
                                                    var temp_mm = mm - 1;
                                                    var temp_yy = yyyy;
                                                }
                                                from = temp_yy + '-' + temp_mm + '-01';
                                                var last_day = new Date(temp_yy, temp_mm, 0).getDate();
                                                to = temp_yy + '-' + temp_mm + '-' + last_day;
                                            }

                                            if (value === "This Financial Year") {
                                                //                                                    var d1 = new Date();
                                                var d2 = new Date(yyyy + '-04-01');
                                                if (today.getTime() <= d2.getTime()) {
                                                    from = (yyyy - 1) + '-04-01';
                                                    to = yyyy + '-03-31';
                                                    //                                                        console.log('today lt');
                                                } else {
                                                    from = yyyy + '-04-01';
                                                    to = (yyyy + 1) + '-03-31';
                                                    //                                                        console.log('today gt');
                                                }

                                            }

                                            if (value === "Last Financial Year") {
                                                var d2 = new Date(yyyy + '-04-01');
                                                if (today.getTime() <= d2.getTime()) {
                                                    from = (yyyy - 2) + '-04-01';
                                                    to = (yyyy - 1) + '-03-31';
                                                } else {
                                                    from = (yyyy - 1) + '-04-01';
                                                    to = (yyyy) + '-03-31';
                                                }
                                            }

                                            $('#from').val(from);
                                            $('#to').val(to);
                                        }
                                    </script>
                                    <!-- BAR CHART -->
                                    <form action="<?PHP echo base_url('Snapshot_con/viewsaleByItemDetailsReport'); ?>" method="post">
                                        <div class="box box-success">
                                            <div class="col-sm-4 hide">
                                                <div class="form-group">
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
                                            <div class="col-sm-4 hide">
                                                <div class="form-group">
                                                    <label for="to" class="col-sm-4 control-label"> To: &nbsp;
                                                        <!--<span style="color:red;" >*</span>-->
                                                    </label>
                                                    <div class="col-sm-8 ">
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
                                            <div class="box-header with-border">
                                                <h3 class="box-title">Best Selling Item</h3>
                                                <div class="box-tools pull-right">

                                                    <!--                                                        <div class="form-group">-->
                                                    <!--                                                            <label for="dates" class="col-sm-2 control-label ">Dates:-->
                                                    <!--                                                                <!--<span style="color:red;" >*</span>-->
                                                    <!--                                                            </label>-->
                                                    <!--                                                            <div class="col-sm-10">-->
                                                    <!--                                                                <select name="dates"  id="dates" class="form-control required" onchange="change_datePickers();">-->
                                                    <!--                                                                    <option value="All" --><?php //if($dates == 'All' ) {echo 'selected';}
                                                                                                                                                    ?>
                                                    <!-- >All</option>-->
                                                    <!--                                                                    <option value="Today" --><?php //if($dates == 'Today' ) {echo 'selected';}
                                                                                                                                                        ?>
                                                    <!-- >Today</option>-->
                                                    <!--                                                                    <option value="This Week" --><?php //if($dates == 'This Week' ) {echo 'selected';}
                                                                                                                                                            ?>
                                                    <!-- >This Week</option>-->
                                                    <!--                                                                    <option value="This Month" --><?php //if($dates == 'This Month' ) {echo 'selected';}
                                                                                                                                                            ?>
                                                    <!-- >This Month</option>-->
                                                    <!--                                                                    <option value="Last Week" --><?php //if($dates == 'Last Week' ) { echo 'selected'; }
                                                                                                                                                            ?>
                                                    <!-- >Last Week</option>-->
                                                    <!--                                                                    <option value="Last Month" --><?php //if($dates == 'Last Month' ) {echo 'selected'; }
                                                                                                                                                            ?>
                                                    <!-- >Last Month</option>-->
                                                    <!--                                                                    <option value="This Financial Year" --><?php //if($dates == 'This Financial Year' ) {echo 'selected';}
                                                                                                                                                                    ?>
                                                    <!-- >This Financial Year</option>-->
                                                    <!--                                                                    <option value="Last Financial Year" --><?php //if($dates == 'Last Financial Year' ) {echo 'selected';}
                                                                                                                                                                    ?>
                                                    <!-- >Last Financial Year</option>-->
                                                    <!--                                                                </select>-->
                                                    <!--                                                                --><?php //echo form_error('dates');
                                                                                                                            ?>
                                                    <!--                                                            </div>-->
                                                    <input type="text" name="customer2" id="customer2" value="<?PHP if (isset($customer1)) {
                                                                                                                    echo $customer1;
                                                                                                                } ?>" class="hide">
                                                    <!--                                                            <!--                                                <button type="submit" class="btn btn-success">View</button>-->
                                                    <!--                                                        </div>-->
                                                    <!--                                                <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>-->
                                                    <!--                                            <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>-->
                                                </div>

                                            </div>
                                            <div class="box-body">
                                                <iframe src="<?PHP echo base_url('Snapshot_con/iframe_snap_1'); ?>" style="border:none;width:105%;height:261px; margin-left: -2%" name="newurl" id="newurl"></iframe>
                                            </div><!-- /.box-body -->
                                        </div><!-- /.box -->
                                    </form>
                                </div>
                                <!--ending of the charts in snapshort panel-->

                            </div>
                        </div>

                        <div class="panel" id="trans_panel" style="height: 740px;">
                            <div class="panel panel-body tab-content">
                                <div class="row" style="margin-top: -26px;">
                                    <div id="job_order" class="col-sm-12 tab-pane fade in  overflow-auto active" style="display:none;overflow:auto">
                                        <br>
                                        <table id="my_data_table7x" name="customerPay" class="table table-bordered table-striped table-hover table-responsive ">
                                            <colgroup>
                                                <col width="10%" />
                                                <col width="9%" />
                                                <col width="16%" />
                                                <col width="10%" />
                                                <col width="8%" />
                                                <col width="10%" />
                                                <col width="9%" />
                                                <col width="14%" />
                                            </colgroup>
                                            <thead style="background-color: white;">
                                                <tr>
                                                    <th style="text-align: center">PR No</th>
                                                    <th style="text-align: center">Date</th>
                                                    <th style="text-align: center">Vendor</th>
                                                    <th style="text-align: center">Order By</th>
                                                    <!--             <th style="text-align: center">Save</th>-->
                                                    <th style="text-align: center">Loading</th>
                                                    <th style="text-align: center;">Amount</th>
                                                    <th style="text-align: center;">Status</th>
                                                    <!--<th> Type</th>-->
                                                    <!--<th>Description</th>-->
                                                    <th style="text-align: center;">Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($loadPr)) {
                                                    foreach ($loadPr as $list_pay) {
                                                ?>
                                                        <tr>
                                                            <td style="text-align: center;"> <?php echo $list_pay->serialNo; ?></td>
                                                            <td style="text-align: center;"><?php echo $list_pay->date ?></td>
                                                            <td style="text-align: left;"><?php echo $list_pay->cusName ?></td>
                                                            <td style="text-align: left;"><?php echo $list_pay->order_by; ?></td>
                                                            <!--        <td style="text-align: left;"><?php /*echo $list_pay->username; */ ?></td>-->
                                                            <?php if ($list_pay->load_status <> '') {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-info" style="font-size: 12px;">Loaded</span></td>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                                                            <?php
                                                            } ?>
                                                            <td style="text-align: right"><?php echo number_format($list_pay->totalAmount4, '2', '.', ','); ?></td>
                                                            <?php if ($list_pay->approvePr == 'T') {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-success" style="font-size: 12px;">Approved</span></td>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                                                            <?php
                                                            } ?>


                                                            <!--                                                    <td><?php // echo $list_pr->accountType
                                                                                                                        ?></td>-->
                                                            <!--<td><?php // echo $list_pr->Description
                                                                    ?></td>-->

                                                            <td class="text-blue text-center">
                                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url(); ?>Purches_requsisition_Control/selectUpdate/<?php echo $list_pay->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                                <?php if($this->printper[0]->purchasereq==1){ ?>
                                                                    <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url(); ?>Purches_requsisition_Control/printView/<?php echo $list_pay->id; ?>"><i class="fa fa-print "></i></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="invoice" class="col-sm-12 tab-pane fade in active" style="">
                                        <br>
                                        <table id="my_data_table1x" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                            <colgroup>
                                                <col width="10%" />
                                                <col width="9%" />
                                                <col width="16%" />
                                                <!--  <col width="10%"/>-->
                                                <col width="10%" />
                                                <col width="8%" />
                                                <col width="10%" />
                                                <col width="9%" />
                                                <col width="14%" />
                                            </colgroup>
                                            <thead style="background-color: white;">
                                                <tr>
                                                    <th style="text-align: center;">GRN No</th>
                                                    <th style="text-align: center;">Date</th>
                                                    <th style="text-align: center;">Vendor Name</th>
                                                    <th style="text-align: center;">Ref No</th>
                                                    <th style="text-align: center;">Total</th>
                                                    <th style="text-align: center;">Status</th>
                                                    <th style="text-align: center;">App By</th>
                                                    <th style="text-align: center;">Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($loadGrn)) {
                                                    foreach ($loadGrn as $list) {
                                                ?>
                                                        <tr>
                                                            <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                                                            <td style="text-align: center;"><?php echo $list->date ?></td>
                                                            <td style="text-align: left;"><?php echo $list->cusName ?></td>
                                                            <td style="text-align: left;"><?php echo $list->po_no ?></td>
                                                            <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                                                            echo number_format($amount, '2', '.', ',');  ?></td>
                                                            <?php if ($list->approveGrn == 'T') {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-info" style="font-size: 12px;">Approved</span></td>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                                                            <?php
                                                            } ?>
                                                            <td style="text-align: left;"><?php echo $list->appBy ?></td>
                                                            <td class="text-blue text-center">
                                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url(); ?>Grn_control/selectUpdate/<?php echo $list->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>

                                                                <?php if($this->printper[0]->grn==1){ ?>
                                                                    <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url(); ?>Grn_control/printView/<?php echo $list->id; ?>"><i class="fa fa-print "></i></a>
                                                                <?php } ?>

                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="estimate" class="col-sm-12 tab-pane fade in" style="display: none;">
                                        <br>
                                        <table id="my_data_table2x" name="Invoice" style="table-layout: fixed" class="table table-bordered table-striped table-hover table-responsive ">

                                            <colgroup>
                                                <col width="10%" />
                                                <col width="9%" />
                                                <col width="16%" />
                                                <!--  <col width="10%"/>-->
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="9%" />
                                                <col width="14%" />
                                            </colgroup>
                                            <thead style="background-color: white;">
                                                <tr>
                                                    <th style="text-align: center;">PO No</th>
                                                    <th style="text-align: center;">Date</th>
                                                    <th style="text-align: center;">Vendor </th>
                                                    <!--<th style="text-align: center;">Save </th>-->
                                                    <th style="text-align: center;">Loading </th>

                                                    <th style="text-align: center;">Amount</th>
                                                    <th style="text-align: center;">App Status</th>
                                                    <th style="text-align: center;">App By</th>

                                                    <th style="text-align: center;">Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($loadPurchaseOrder)) {
                                                    foreach ($loadPurchaseOrder as $list) {
                                                ?>
                                                        <tr>
                                                            <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                                                            <td style="text-align: center;"><?php echo $list->date; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->cusName; ?></td>
                                                            <!--                                                        <td style="text-align: left;"><?php /*echo $list->username; */ ?></td>
--> <?php if ($list->load_status <> '') {
    ?>
                                                                <td style="text-align: center;"><span class="label label-info" style="font-size: 12px;">Loaded</span></td>
                                                            <?php
                                                        } else {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                                                            <?php
                                                        } ?>
                                                            <!--                                                            <td>--><?php //echo $list->username;
                                                                                                                                    ?>
                                                            <!--</td>-->
                                                            <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                                                            echo number_format($amount, '2', '.', ',');  ?></td>
                                                            <?php if ($list->approvePo == 'T') {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-success" style="font-size: 12px;">Approved</span></td>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                                                            <?php
                                                            } ?>
                                                            <td style="text-align: left;"><?php echo $list->appBy; ?></td>
                                                            <!--                                                <td><?php // echo $list_pr->accountType
                                                                                                                    ?></td>
                                                    <td><?php // echo $list_pr->Description
                                                        ?></td>-->

                                                            <td class="text-blue text-center">
                                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url(); ?>Purchase_order_controll/selectUpdate/<?php echo $list->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                                <?php if($this->printper[0]->purchaseordervender==1){ ?>
                                                                    <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url(); ?>Purchase_order_controll/printView/<?php echo $list->id; ?>"><i class="fa fa-print "></i></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div><!-- End Invoice Table-->
                                    <div id="proforma_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                                        <br>
                                        <table id="my_data_table11x" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                                <tr>
                                                    <th style="text-align: center;">RTN No</th>
                                                    <th style="text-align: center;">Date</th>
                                                    <th style="text-align: center;">Vendor Name</th>
                                                    <th style="text-align: center;">Ref No</th>
                                                    <th style="text-align: center;">Total</th>

                                                    <th style="text-align: center;">Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($loadGrnReturn)) {
                                                    foreach ($loadGrnReturn as $list) {
                                                ?>
                                                        <tr>
                                                            <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                                                            <td style="text-align: center;"><?php echo $list->date; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->cusName; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->po_no; ?></td>

                                                            <!--                                                            <td>--><?php //echo $list->username;
                                                                                                                                    ?>
                                                            <!--</td>-->
                                                            <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                                                            <!--                                                    <td><?php // echo $list_pr->accountType
                                                                                                                        ?></td>-->
                                                            <!--<td><?php // echo $list_pr->Description
                                                                    ?></td>-->

                                                            <td class="text-blue text-center">
                                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url(); ?>Grn_returns_control/selectUpdate/<?php echo $list->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>

                                                                <?php if($this->printper[0]->grnreturn==1){ ?>
                                                                    <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url(); ?>Grn_returns_control/printView/<?php echo $list->id; ?>"><i class="fa fa-print "></i></a>
                                                                <?php } ?>

                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div><!-- End Estimate Table-->
                                    <div id="cash_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                                        <br>
                                        <table id="my_data_table2z" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <colgroup>
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="20%" />
                                                <col width="10%" />
                                                <col width="15%" />
                                                <col width="14%" />
                                            </colgroup>
                                            <thead style="background-color: white;">
                                                <tr>
                                                    <th style="text-align: center;">SPO No</th>
                                                    <th style="text-align: center;">Manual No</th>
                                                    <th style="text-align: center;">Date</th>
                                                    <th style="text-align: center;">Vendor Name</th>
                                                    <th style="text-align: center;">Loading</th>

                                                    <!--                                                    <th>user Name</th>-->
                                                    <th style="text-align: center;">Total</th>
                                                    <!--<th> Type</th>-->
                                                    <!--<th>Description</th>-->
                                                    <th style="text-align: center;">Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($loadSPO)) {
                                                    foreach ($loadSPO as $list) {
                                                ?>
                                                        <tr>
                                                            <td style="text-align: center;"> <?php echo $list->SerialNo; ?></td>
                                                            <td style="text-align: center;"> <?php echo $list->Bill_No2; ?></td>
                                                            <td style="text-align: center;"><?php echo $list->Date; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->Name_Vendor; ?></td>
                                                            <?php if ($list->load_status <> '') {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-info" style="font-size: 12px;">Loaded</span></td>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                                                            <?php
                                                            } ?>

                                                            <!--                                                            <td>--><?php //echo $list->username;
                                                                                                                                    ?>
                                                            <!--</td>-->
                                                            <td style="text-align: right"><?php $amount = (float) $list->Amount;
                                                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                                                            <!--                                                <td><?php // echo $list_pr->accountType
                                                                                                                    ?></td>
                                                    <td><?php // echo $list_pr->Description
                                                        ?></td>-->

                                                            <td class="text-blue text-center">
                                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url(); ?>Service_po_controll/selectUpdate/<?php echo $list->SerialNo; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                                <?php if($this->printper[0]->servicepo==1){ ?>
                                                                    <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url(); ?>Service_po_controll/printView/<?php echo $list->SerialNo; ?>"><i class="fa fa-print "></i></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div><!-- End Proforma Invoice Table-->
                                    <div id="svat_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                                        <br>
                                        <table id="my_data_table3x" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                            <colgroup>
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="20%" />
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="14%" />
                                            </colgroup>
                                            <thead style="background-color: white;">
                                                <tr>
                                                    <th style="text-align: center;">Bill No</th>
                                                    <th style="text-align: center;">Manual No</th>
                                                    <th style="text-align: center;">Date</th>
                                                    <th style="text-align: center;">Vendor Name</th>

                                                    <!--                                                    <th>user Name</th>-->
                                                    <th style="text-align: center;">Total</th>
                                                    <th style="text-align: center;">Status</th>
                                                    <th style="text-align: center;">App By</th>

                                                    <!--<th> Type</th>-->
                                                    <!--<th>Description</th>-->
                                                    <th style="text-align: center;">Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                if (!empty($loadBill)) {
                                                    foreach ($loadBill as $list) {
                                                        $se_no =  $list->SerialNo;
                                                ?>
                                                        <tr>
                                                            <td style="text-align: center;"> <?php echo $se_no; ?></td>
                                                            <td style="text-align: center;"><?php echo $list->Bill_No2; ?></td>
                                                            <td style="text-align: center;"><?php echo $list->Date; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->Name_Vendor; ?></td>
                                                            <td style="text-align: right"><?php $amount = (float) $list->Amount;
                                                                                            echo number_format($amount, '2', '.', ',');  ?></td>
                                                            <?php if ($list->approveBill == 'T') {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-info" style="font-size: 12px;">Approved</span></td>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                                                            <?php
                                                            } ?>
                                                            <td style="text-align: left;"><?php echo $list->appBy; ?></td>

                                                            <td class="text-blue text-center">
                                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url(); ?>Bill_Controll/selectUpdate/<?php echo $se_no; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                                <?php if($this->printper[0]->bill==1){ ?>
                                                                    <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url(); ?>Bill_Controll/printView/<?php echo $se_no; ?>"><i class="fa fa-print "></i></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div><!-- End Cash Invoice Table-->
                                    <div id="sales_return" class="col-sm-12 tab-pane fade in " style="display: none;">
                                        <br>
                                        <table id="my_data_table4x" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                            <colgroup>
                                                <col width="10%" />
                                                <col width="10%" />
                                                <col width="20%" />
                                                <col width="20%" />
                                                <col width="10%" />
                                                <col width="15%" />
                                                <col width="14%" />
                                            </colgroup>
                                            <thead style="background-color: white;">
                                                <tr>
                                                    <th style="text-align: center;">PayBill No</th>
                                                    <th style="text-align: center;">Date</th>
                                                    <th style="text-align: center;">Vendor Name</th>
                                                    <th style="text-align: center;">Cheque No</th>
                                                    <th style="text-align: center;">User</th>

                                                    <!--                                                    <th>user Name</th>-->
                                                    <th style="text-align: center;">Total</th>
                                                    <!--<th> Type</th>-->
                                                    <!--<th>Description</th>-->
                                                    <th style="text-align: center;">Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($loadpayBill)) {
                                                    foreach ($loadpayBill as $list) {
                                                ?>
                                                        <tr>
                                                            <td style="text-align: center;"> <?php echo $list->id; ?></td>
                                                            <td style="text-align: center;"><?php echo $list->date; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->vender; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->Cheque_No; ?></td>
                                                            <td style="text-align: left;"><?php echo $list->save_user; ?></td>

                                                            <!--                                                            <td>--><?php //echo $list->username;
                                                                                                                                    ?>
                                                            <!--</td>-->
                                                            <td style="text-align: right"><?php $amount = (float) $list->total_amt;
                                                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                                                            <!--                                                <td><?php // echo $list_pr->accountType
                                                                                                                    ?></td>
                                                    <td><?php // echo $list_pr->Description
                                                        ?></td>-->

                                                            <td class="text-blue text-center">
                                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url(); ?>Pay_bill_control/selectUpdate/<?php echo $list->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url(); ?>Pay_bill_control/printView/<?php echo $list->id; ?>"><i class="fa fa-print "></i></a>

                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div><!-- End SVAT Invoice  Table-->

                                </div>
                            </div>
                        </div>
                    </div>
                    <!--                    </div>-->
                </div>
                <script>
                    /*using below function it automatically detect wich tab should click after update*/
                    window.onload = function() {

                        var url = document.location.toString();
                        if (url.match('#')) {
                            $('.nav-tabs a[href=#' + url.split('#')[1] + ']').tab('show');
                            $('#trans_panel').attr('style', '');
                            $('#cus_panel').attr('style', 'display:none;');
                        }
                        <?php if (!empty($prev_page)) { ?>

                            $('a[href="#<?php echo $prev_page; ?>"]').tab('show');
                            $('a[href="#<?php echo $prev_page; ?>"]').trigger('click');
                            show_tab('<?php echo $prev_page; ?>');
                        <?php } ?>
                        //Change hash for page-reload
                        $('.nav-tabs a[href=#' + url.split('#')[1] + ']').on('shown', function(e) {
                            window.location.hash = e.target.hash;
                            $('#trans_panel').attr('style', '');
                            $('#cus_panel').attr('style', 'display:none;');
                        });
                    }
                    /*end of upper function*/

                    $('#trans_tab').click(function() {
                        $('#trans_panel').attr('style', '');
                        $('#cus_panel').attr('style', 'display:none;');

                        $('#snapshot_panel').attr('style', 'display:none;');
                        $('#back').attr('style', 'display:none;');

                    });
                    $('#cus_tab').click(function() {
                        $('#cus_panel').attr('style', '');
                        $('#trans_panel').attr('style', 'display:none;');
                    });
                    $(document).ready(function() {
                        $('#my_data_table7x').DataTable({
                            "order": [0, "desc"]
                        });
                        $('#my_data_table1x').dataTable({
                            "order": [0, "desc"],
                            "bDestroy": true
                        });
                        $('#my_data_table4x').dataTable({
                            "order": [0, "desc"],
                            "bDestroy": true
                        });

                        $('#my_data_table2x').dataTable({
                            "order": [0, "desc"],
                            "bDestroy": true
                        });
                        $('#my_data_table2z').dataTable({
                            "order": [0, "desc"],
                            "bDestroy": true
                        });
                        $('#my_data_table11x').dataTable({
                            "order": [0, "desc"],
                            "bDestroy": true
                        });
                        $('#my_data_table3x').dataTable({
                            "order": [0, "desc"],
                            "bDestroy": true
                        });
                    });
                    $(document).ready(function() {
                        //below code will hide pagination and other some parts from data table
                        //                        $('.dataTables_filterinput[type="search"]').css(
                        //                            {'width':'350px !important','display':'inline-block'}
                        //
                        //                        );
                        $('#my_data_table_cus_length').addClass('hide');
                        $('#my_data_table_cus_info').addClass('hide');
                        $('#my_data_table_cus_paginate').addClass('hide');
                        $('#my_data_table_cus_filter').attr('style', 'margin-left: -122px');
                        $('#my_data_table7x_filter').css('float', 'right');
                        $('#my_data_table1_filter').css('float', 'right');
                        $('#my_data_table11x_filter').css('float', 'right');
                        $('#my_data_table2_filter').css('float', 'right');
                        $('#my_data_table1x_filter').css('float', 'right');
                        $('#my_data_table2x_filter').css('float', 'right');
                        $('#my_data_table2z_filter').css('float', 'right');
                        $('#my_data_table_filter').css('float', 'right');
                        $('#my_data_table3x_filter').css('float', 'right');
                        $('#my_data_table4_filter').css('float', 'right');
                        $('#my_data_table5_filter').css('float', 'right');
                        $('#my_data_table6_filter').css('float', 'right');
                        //                        $('#form-control input-sm').attr('style','margin-left: -70px');

                    });

                    function show_detail(id) {

                        var cus_code_tbl = document.getElementById('cus_code' + id).innerHTML;
                        var cus_name_tbl = document.getElementById('cus_name' + id).value;
                        var com_name_tbl = document.getElementById('com_name' + id).innerHTML;
                        var cus_add_tbl = document.getElementById('cus_add' + id).innerHTML;
                        var con_person_tbl = document.getElementById('con_person' + id).innerHTML;
                        var cus_phone_tbl = document.getElementById('cus_phone' + id).innerHTML;
                        var cus_fax_tbl = document.getElementById('cus_fax' + id).innerHTML;
                        var cus_email_tbl = document.getElementById('cus_email' + id).innerHTML;
                        var cus_no_tbl = document.getElementById('cus_id' + id).innerHTML;
                        var credit_limit_tbl = document.getElementById('crdt_limit' + id).innerHTML;

                        get_vendor_data(cus_name_tbl);

                        document.getElementById('code').innerHTML = cus_code_tbl;
                        document.getElementById('com_name').innerHTML = com_name_tbl;
                        document.getElementById('addr').innerHTML = cus_add_tbl;
                        document.getElementById('con_person').innerHTML = con_person_tbl;
                        document.getElementById('phone').innerHTML = cus_phone_tbl;
                        document.getElementById('fax').innerHTML = cus_fax_tbl;
                        document.getElementById('email').innerHTML = cus_email_tbl;
                        document.getElementById('crdtlimit').innerHTML = credit_limit_tbl;

                        document.getElementById('cus_no').value = cus_no_tbl;
                        document.getElementById('cus_name').value = cus_name_tbl;
                        //                        showjob(cus_name_tbl);
                        showjb();
                        showEsti();
                        showProIn();
                        showIn();
                        showCashIn();
                        showSVAT();
                        showSalere();
                        document.getElementById('bal_venName').value = cus_name_tbl;

                    }

                    function get_vendor_data(nameVen) {


                        $("#venbal_div").html(".....Loading......");
                        $.ajax({
                            url: '<?php echo base_url('Vendor_center_con/get_vendor_data'); ?>',
                            type: 'POST',
                            data: {
                                name: nameVen
                            },
                            success: function(data) {

                                var json_data = JSON.parse(data);

                                $("#venbal_div").html(accounting.formatNumber(json_data['balance'], 2));
                            }
                        });
                    }

                    function goEdit() {
                        var cus_id = document.getElementById('cus_no').value;
                        cus_id = cus_id.replace(/\s/g, '');
                        //                        alert(cus_id);
                        if (cus_id > 0) {

                            $('#edit_cus').attr('href', '<?PHP echo base_url(); ?>Vender_list_control/selectUpdate/' + cus_id);
                        } else {

                            $('#edit_cus').attr('href', '<?PHP echo base_url(); ?>Vender_list_control/LoadVenderAddView');
                        }

                    }

                    function show_tab(tab) {

                        //                        $('.nav-pills a[href="#' + tab + '"]').tab('show');
                        //                        $('#'+tab)._toggleAttr('style');
                        if (tab == 'job_order') {

                            //                            alert('#'+tab);
                            $('#' + tab).attr('style', '');
                            $('#estimate').attr('style', 'display:none;');
                            $('#proforma_invoice').attr('style', 'display:none;');
                            $('#invoice').attr('style', 'display:none;');
                            $('#cash_invoice').attr('style', 'display:none;');
                            $('#svat_invoice').attr('style', 'display:none;');
                            $('#sales_return').attr('style', 'display:none;');
                            $('#budget_request').attr('style', 'display:none;');
                            //                            $('#dispatch_note').attr('style','display:none;');
                            //                            $('#customerPay').attr('style','display:none;');
                        } else if (tab == 'estimate') {

                            //                            alert(tab);
                            $('#' + tab).attr('style', '');
                            $('#job_order').attr('style', 'display:none;');
                            $('#proforma_invoice').attr('style', 'display:none;');
                            $('#invoice').attr('style', 'display:none;');
                            $('#cash_invoice').attr('style', 'display:none;');
                            $('#svat_invoice').attr('style', 'display:none;');
                            $('#sales_return').attr('style', 'display:none;');
                            $('#budget_request').attr('style', 'display:none;');
                            //                            $('#dispatch_note').attr('style','display:none;');
                            //                            $('#customerPay').attr('style','display:none;');
                        } else if (tab == 'proforma_invoice') {
                            $('#' + tab).attr('style', '');
                            $('#job_order').attr('style', 'display:none;');
                            $('#estimate').attr('style', 'display:none;');
                            $('#invoice').attr('style', 'display:none;');
                            $('#cash_invoice').attr('style', 'display:none;');
                            $('#svat_invoice').attr('style', 'display:none;');
                            $('#sales_return').attr('style', 'display:none;');
                            $('#budget_request').attr('style', 'display:none;');
                            //                            $('#dispatch_note').attr('style','display:none;');
                            //                            $('#customerPay').attr('style','display:none;');
                        } else if (tab == 'invoice') {
                            $('#' + tab).attr('style', '');
                            $('#job_order').attr('style', 'display:none;');
                            $('#estimate').attr('style', 'display:none;');
                            $('#proforma_invoice').attr('style', 'display:none;');
                            $('#cash_invoice').attr('style', 'display:none;');
                            $('#svat_invoice').attr('style', 'display:none;');
                            $('#sales_return').attr('style', 'display:none;');
                            $('#budget_request').attr('style', 'display:none;');
                            //                            $('#dispatch_note').attr('style','display:none;');
                            //                            $('#customerPay').attr('style','display:none;');
                        } else if (tab == 'cash_invoice') {
                            $('#' + tab).attr('style', '');
                            $('#job_order').attr('style', 'display:none;');
                            $('#estimate').attr('style', 'display:none;');
                            $('#proforma_invoice').attr('style', 'display:none;');
                            $('#invoice').attr('style', 'display:none;');
                            $('#svat_invoice').attr('style', 'display:none;');
                            $('#sales_return').attr('style', 'display:none;');
                            $('#budget_request').attr('style', 'display:none;');
                            //                            $('#dispatch_note').attr('style','display:none;');
                            //                            $('#customerPay').attr('style','display:none;');
                        } else if (tab == 'svat_invoice') {
                            $('#' + tab).attr('style', '');
                            $('#job_order').attr('style', 'display:none;');
                            $('#estimate').attr('style', 'display:none;');
                            $('#proforma_invoice').attr('style', 'display:none;');
                            $('#invoice').attr('style', 'display:none;');
                            $('#cash_invoice').attr('style', 'display:none;');
                            $('#sales_return').attr('style', 'display:none;');
                            $('#dispatch_note').attr('style', 'display:none;');
                            $('#customerPay').attr('style', 'display:none;');
                            $('#budget_request').attr('style', 'display:none;');
                        } else if (tab == 'sales_return') {
                            $('#' + tab).attr('style', '');
                            $('#job_order').attr('style', 'display:none;');
                            $('#estimate').attr('style', 'display:none;');
                            $('#proforma_invoice').attr('style', 'display:none;');
                            $('#invoice').attr('style', 'display:none;');
                            $('#cash_invoice').attr('style', 'display:none;');
                            $('#svat_invoice').attr('style', 'display:none;');
                            $('#budget_request').attr('style', 'display:none;');
                            //                            $('#dispatch_note').attr('style','display:none;');
                            //                            $('#customerPay').attr('style','display:none;');
                        } else if (tab == 'budget_request') {
                            $('#' + tab).attr('style', '');
                            $('#job_order').attr('style', 'display:none;');
                            $('#estimate').attr('style', 'display:none;');
                            $('#proforma_invoice').attr('style', 'display:none;');
                            $('#invoice').attr('style', 'display:none;');
                            $('#cash_invoice').attr('style', 'display:none;');
                            $('#svat_invoice').attr('style', 'display:none;');
                            $('#sales_return').attr('style', 'display:none;');
                            //                            $('#dispatch_note').attr('style','display:none;');
                            //                            $('#customerPay').attr('style','display:none;');
                        }

                    }
                    //get the customer specific details using ajax into clicked table

                    function showjb() {

                        var cus_name = document.getElementById('cus_name').value;
                        //                        cus_name =cus_name.replace(/\s/g, '');

                        //                        alert(cus_name);
                        $.ajax({
                            url: '<?php echo base_url('Vendor_center_con/loadAll_JobOrder'); ?>',
                            type: 'POST',
                            data: {
                                cus_name: cus_name
                            },
                            success: function(data) {
                                var str = '';
                                if (data != 'NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                            //                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Purches_requsisition_Control/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";
                                    }

                                    $('#PR1_body').empty();
                                    $('#PR1_body').html(str);
                                } else {

                                    str = "<tr></tr>";
                                    //                                    $('#JBOrder1_body').html(str);
                                    $('#PR1_body').empty();
                                }
                            }
                        });
                    };

                    function showIn() {

                        /*This is GRN table*/
                        var cus_name = document.getElementById('cus_name').value;
                        //                        cus_name =cus_name.replace(/\s/g, '');

                        //                        alert(cus_name);
                        $.ajax({
                            url: '<?php echo base_url('Vendor_center_con/loadAll_Incoice'); ?>',
                            type: 'POST',
                            data: {
                                cus_name: cus_name
                            },
                            success: function(data) {
                                //                                alert(data);
                                var str = '';

                                if (data != 'NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                            //                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Grn_control/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";
                                    }
                                    $('#Invoice1_body').empty();
                                    $('#Invoice1_body').html(str);
                                } else {

                                    str = "<tr></tr>";
                                    //                                    $('#JBOrder1_body').html(str);
                                    $('#Invoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showEsti() {

                        /*This is Purchase Order table*/
                        var cus_id = document.getElementById('cus_no').value;
                        cus_id = cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
                        //                        cus_name =cus_name.replace(/\s/g, '');

                        //                        alert(cus_name);
                        $.ajax({
                            url: '<?php echo base_url('Vendor_center_con/loadAll_Estimate'); ?>',
                            type: 'POST',
                            data: {
                                cus_name: cus_name
                            },
                            success: function(data) {
                                //                                alert(data);
                                var str = '';
                                if (data != 'NV') {

                                    if (data != 'NV') {
                                        var json_data = JSON.parse(data);

                                        for (var i = 0; i < json_data.length; i++) {
                                            str += "<tr>" +
                                                "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                                "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                                //                                            "<td>" + json_data[i].cusName + "</td>" +
                                                "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                                "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Purchase_order_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                                "</tr>";



                                        }
                                        $('#Estimate1_body').empty();
                                        $('#Estimate1_body').html(str);
                                    } else {

                                        str = "<tr></tr>";
                                        //                                    $('#JBOrder1_body').html(str);
                                        $('#Estimate1_body').empty();
                                    }
                                }
                            }
                        });
                    };

                    function showProIn() {

                        /*This is GRN Return table*/
                        var cus_id = document.getElementById('cus_no').value;
                        cus_id = cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
                        //                        cus_name =cus_name.replace(/\s/g, '');

                        //                        alert(cus_name);
                        $.ajax({
                            url: '<?php echo base_url('Vendor_center_con/loadAll_ProformaInvoice'); ?>',
                            type: 'POST',
                            data: {
                                cus_name: cus_name
                            },
                            success: function(data) {
                                //                                alert(data);
                                var str = '';
                                if (data != 'NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                            //                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Grn_returns_control/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#ProformaInvoice1_body').empty();
                                    $('#ProformaInvoice1_body').html(str);
                                } else {

                                    str = "<tr></tr>";
                                    //                                    $('#JBOrder1_body').html(str);
                                    $('#ProformaInvoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showCashIn() {

                        /*This is Issue Note table*/
                        var cus_id = document.getElementById('cus_no').value;
                        cus_id = cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
                        //                        cus_name =cus_name.replace(/\s/g, '');

                        //                        alert(cus_name);
                        $.ajax({
                            // url: '<?php //echo base_url('Vendor_center_con/loadAll_CashInvoice'); ?>',
                            url: '<?php echo base_url('Vendor_center_con/loadAll_ServicePO'); ?>',
                            type: 'POST',
                            data: {
                                cus_name: cus_name
                            },
                            success: function(data) {
                                // console.log(data);
                                var str = '';
                                if (data != 'NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        // str += "<tr>" +
                                        //     "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                        //     "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                        //     //                                            "<td>" + json_data[i].cusName + "</td>" +
                                        //     "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                        //     "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Issue_note_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                        //     "</tr>";

                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].SerialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].Date + "</td>" +
                                            //                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].Amount, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Service_po_controll/selectUpdate/" + json_data[i].ID + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#CashInvoice1_body').empty();
                                    $('#CashInvoice1_body').html(str);
                                } else {

                                    str = "<tr></tr>";
                                    //                                    $('#JBOrder1_body').html(str);
                                    $('#CashInvoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showSVAT() {
                        /*this is bill table*/

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id = cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
                        //                        cus_name =cus_name.replace(/\s/g, '');

                        //                        alert(cus_name);
                        $.ajax({
                            url: '<?php echo base_url('Vendor_center_con/loadAll_svatIncoice'); ?>',
                            type: 'POST',
                            data: {
                                cus_name: cus_name
                            },
                            success: function(data) {
                                //                                alert(data);
                                var str = '';
                                if (data != 'NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].SerialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].Date + "</td>" +
                                            //                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].Amount, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Bill_Controll/selectUpdate/" + json_data[i].SerialNo + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#SVATInvoice1_body').empty();
                                    $('#SVATInvoice1_body').html(str);
                                } else {

                                    str = "<tr></tr>";
                                    //                                    $('#JBOrder1_body').html(str);
                                    $('#SVATInvoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showSalere() {
                        /*This is Pay bill table*/

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id = cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
                        //                        cus_name =cus_name.replace(/\s/g, '');

                        //                        alert(cus_name);
                        $.ajax({
                            url: '<?php echo base_url('Vendor_center_con/loadAll_SalesReturn'); ?>',
                            type: 'POST',
                            data: {
                                cus_name: cus_name
                            },
                            success: function(data) {
                                //                                alert(data);
                                var str = '';
                                if (data != 'NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].id + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                            //                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].total_amt, 2, ',') + "</td>" +
                                            "<td style='text-align:center; class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Pay_bill_control/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";
                                    }
                                    $('#SalesReturn1_body').empty();
                                    $('#SalesReturn1_body').html(str);
                                } else {

                                    str = "<tr></tr>";
                                    //                                    $('#JBOrder1_body').html(str);
                                    $('#SalesReturn1_body').empty();
                                }
                            }
                        });
                    };



                    /*===================== starting of js code for snapshot charts=============*/

                    $('#snapshot').click(function() {
                        $('#cus_panel').attr('style', 'display:none;');
                        $('#snapshot_panel').attr('style', '');
                        $('#back').attr('style', 'margin-right: 16px !important;margin-top: 2px !important;');
                    });

                    $('#back').click(function() {
                        $('#cus_panel').attr('style', '');
                        $('#snapshot_panel').attr('style', 'display:none;');
                        $('#back').attr('style', 'display:none;');
                    });

                    $("#dates").change(function() {
                        var from_date = $("#from").val();
                        var to_date = $("#to").val();
                        var cus_name = $("#customer2").val();

                        document.getElementById("newurl").src = "<?PHP echo base_url(); ?>Snapshot_con/iframe_snap_1?from" + encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
                    });




                    $('#customerName').change(function() {

                        //        $("#customer2").val()=$('#customerName').val();
                        document.getElementById('customer2').value = $('#customerName').val();

                        var from_date = $("#from").val();
                        var to_date = $("#to").val();
                        var cus_name = $("#customer2").val();
                        //        alert(cus_name);

                        document.getElementById("newurl").src = "<?PHP echo base_url(); ?>Snapshot_con/iframe_snap_1?from" + encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
                        document.getElementById("newurl2").src = "<?PHP echo base_url(); ?>Customer_center_con/iframe_snap_sales?from" + encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
                    });

                    /*===================== ending of js code for snapshot charts=============*/
                </script>


            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->