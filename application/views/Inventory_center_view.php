<?php
/**
 * Created by PhpStorm.
 * User: php 2
 * Date: 3/21/2017
 * Time: 9:44 AM
 */
?>
<!-- Content Wrapper. Contains page content -->
<style>
    .table-hover thead tr:hover th,
    .table-hover tbody tr:hover td {
        background-color: #C0C0C0;
    }

    label {
        display: block;
        float: left;
        width: 100%;
    }
    div.dataTables_filter input{
        width: 400px !important;
        /*margin-left: -21px !important;*/
    }

    tbody{
        font-size: 14px;
    }

    #reportUl li a{
        padding-left: 4px;
    }
    #my_data_tabless_filter {
        float: left !important;
        margin-left:-140px !important;
    }
    div.dataTables_filter input {
        width: 200px !important;
        /* margin-left: -21px !important; */
    }
    .content {
        min-height: 250px;
        padding: 15px 15px 0.2px 15px;
        margin-right: auto;
        margin-left: auto;
        padding-left: 15px;
        padding-right: 15px;
    }

</style>
<script>
    window.onload= $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
</script>


<?php
    $prev_page      =   "";
    $current_con2    =   explode("/", str_replace(base_url(), "", $_SERVER['HTTP_REFERER']));
    $current_con     =   $current_con2[0];

    // echo print_r($current_con2)."<br>";
    // echo print_r($current_con);
    // if ($current_con == "customer_controll") {
    // $current_con    =   $current_con2[0] . "/" . $current_con2[1];
    // }
    $list_array = array(
        'Item_receipt#itemRecript', 
        'Item_transfer_control#produc_order', 
        'item_transfer_control#produc_order', 
        'Stock_transfer_control#inv_trf', 
        'Stock_transfer_con#inv_trf', 
        'Inv_adjustment#stk_adjust', 
        'Issue_note_controll#issueNote', 
        // 'Serial_number_adjustment#issueNote', 
    );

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
                <h5 class=" box-title col-sm-12">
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
                    </h5>
                    <!-- <br> -->
                <div class="col-sm-12 no-padding" style="">
                <div class="col-sm-2 header-new-child no-padding">
                        <section class="content-header">
                            <h1 class="" style="margin-top:-12px; ">
                                <i class="fa fa-bars"></i> &nbsp;
                                Stock Center
                            </h1>
                        </section>
                    </div>
                    <div class="col-sm-4 header-new-child">
                        <div class="btn-group " role="group" style="width: 30%;display:none;">
                                <select name="iniori" id="iniori" class="form-control">
                                    <option value="New Item" id="NItem">Active Item</option>
                                    <option value="Inactive Item" id="InItem">Inactive Item</option>
    <!--                                <li><a href="#" id="NItem"></a></li>-->
    <!--                                <li><a href="#" id="InItem"></a></li>-->
                                </select>
                                <!--<div class="col-sm-1 pull-right">-->
    <!--                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 110px;">-->
    <!--                                Item-->
    <!--                                <span class="caret"></span>-->
    <!--                            </button>-->
    <!--                            <ul class="dropdown-menu">-->
    <!---->
    <!--                            </ul>-->
                                <!--</div>-->
                            </div>
                    </div>
                    
                    <div class="col-sm-6" style="">
                        <!--<a href="<?php // echo base_url('Customer_list_control/LoadCustomerView'); ?>" class="btn btn-success" style="width: 35%;"> New Customer</a>-->
            
                        <span class="pull-right">
                            <div class="btn-group " role="group" style="">
                                <!--<div class="col-sm-1 pull-right">-->
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    New Item
                                    <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li  class=""><a href="<?php echo base_url('Item_List_Controll/LoadItem_AddView'); ?>"> New</a></li>
                                </ul>
                                <!--</div>-->
                            </div>
                            <div class="btn-group " role="group" style="">
                                <!--<div class="col-sm-1 pull-right">-->
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">New Transaction<span class="caret"></span></button>
                                <ul class="dropdown-menu">
                                    <!-- <li  class="<?php if($this->viewper[0]->lcosting==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Item_receipt/LoadAddNewGRNView'); ?>"> Item Receipt</a></li> -->
                                    <!-- <li  class="<?php if($this->viewper[0]->itransfer==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Item_transfer_control'); ?>"> Production Order</a></li> -->
                                    <li  class="<?php if($this->viewper[0]->stocktransfer==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Stock_transfer_control'); ?>"> Inventory Transfer</a></li>
                                    <!-- <li  class="<?php if($this->viewper[0]->sadjust==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Inv_adjustment/createNew'); ?>"> Stock Adjustments</a></li> -->
                                    <li  class="<?php if($this->viewper[0]->sadjust==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Issue_note_controll/LoadAddNewAccountView'); ?>"> Issue Notes</a></li>
                                    <?php
                                        if($this->serialTracking){
                                    ?>
                                        <li  class="<?php if($this->viewper[0]->sadjust==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Serial_number_adjustment'); ?>">Serial Adjustment</a></li>
                                    <?php } ?>
                                </ul>
                                <!--</div>-->
                            </div>
                            <div class="btn-group " role="group" style="">
                                <!--<div class="col-sm-1 pull-right">-->
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Stock Reports
                                    <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right" id="reportUl">
                                    <?php if($this->viewper[0]->stockvaluationsummary==1){?>
                                    <li><a   href="<?php echo base_url('Reports_con_8'); ?>"><i class="fa fa-file-text-o "></i> Stock Valuation Summary</a></li> <!--By Lahiru Attanayaka-->
                                    <?php } ?>
                                    <?php if($this->viewper[0]->stockvaluationdetail==1){?>
                                    <li><a   href="<?php echo base_url('Reports_con_9'); ?>"><i class="fa fa-file-text-o "></i> Stock Valuation Details</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->stockvaluationdetailbysite==1){?>
                                    <li><a   href="<?php echo base_url('Reports_con_11'); ?>"><i class="fa fa-file-text-o "></i> Stock by Site Details</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->stockvaluationsummarybysite==1){?>
                                    <li><a   href="<?php echo base_url('Reports_con_10'); ?>"><i class="fa fa-file-text-o "></i> Stock by Site Summary</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->fastmovingitem==1){?>
                                    <li><a   href="<?php echo base_url('Stock_reports_con/fastMovementReport'); ?>"><i class="fa fa-file-text-o "></i> Fast Moving Items</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->slowmovingitem==1){?>
                                    <li><a   href="<?php echo base_url('Stock_reports_con/slowMovementReport'); ?>"><i class="fa fa-file-text-o "></i> Slow Moving Items</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->nonmovingitem==1){?>
                                    <li><a   href="<?php echo base_url('Stock_reports_con/nonMovementReport'); ?>"><i class="fa fa-file-text-o "></i> Non Moving Items</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->stockagingsummary==1){?>
                                    <li><a   href="<?php echo base_url('Stock_reports_con/stockAgingReportSummary'); ?>"><i class="fa fa-file-text-o "></i> Stock Aging Summary</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->stockagingdetail==1){?>
                                    <li><a   href="<?php echo base_url('Stock_reports_con/stockAgingReportDetails'); ?>"><i class="fa fa-file-text-o "></i> Stock Aging Details</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->stockagingdetail==1){?>
                                    <li><a   href="<?php echo base_url('Stock_reports_con/viewReoderReachedItems'); ?>"><i class="fa fa-file-text-o "></i> Re-Order Limit Reached</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->inventorytrackingreport==1){?>
                                    <li><a   href="<?php echo base_url('Serial_reports_con/Inventory_tracking_reports'); ?>"><i class="fa fa-file-text-o "></i> Inventory Tracking Report</a></li>
                                    <?php } ?>
                                    <?php if($this->viewper[0]->serialhistoryreport==1){?>
                                    <li><a   href="<?php echo base_url('Serial_reports_con/serial_num_history'); ?>"><i class="fa fa-file-text-o "></i> Serial Number History</a></li>
                                    <?php } ?>
                                    <li hidden><a   href="<?php echo base_url('Stock_reports_con/stockStatusReport'); ?>"><i class="fa fa-file-text-o "></i> Stock Status Report</a></li>
                                    <li hidden><a   href="<?php echo base_url('Stock_reports_con/stockMovementReport'); ?>"><i class="fa fa-file-text-o "></i> Stock Movement Report</a></li>
                                </ul>
                                <!--</div>-->
                            </div>
                        </span>
                    </div>
                </div>
                
                <div class="box-tools pull-right">
                </div>
                <div class="col-sm-3 pull-right hide" style="margin-top: -34px;">
                    <input type="text" id="ItemTypeShow" class="form-control pull-right" readonly>
                </div>
            </div>
            <div class="box-body well">
<!--                <pre>-->
<!--                    --><?PHP //print_r($itemInven);?>
<!--                </pre>-->

                <div class="col-sm-12 animated zoomIn" style="padding: 0px;">

                    <div class="col-sm-3" style="padding: 0 10px 0 0;" id="ActiveItemList">
                        <style>
                            .nav-pills{
                                border-top:1px solid #337ab7;
                            }
                            .nav-pills li a:hover{
                                background-color:#337ab7;
                                color:#FFF;
                            }
                            .nav-pills2{
                                border-top:1px solid #337ab7;
                                border-bottom:1px solid #337ab7;
                            }
                        </style>
                        <ul style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; width: 100%; margin-left: 0px;" class="nav nav-tabs" id="mytabs">
                            <li class="" id="cus_tab" style="text-align: center;width: 50%" onclick="document.getElementById('ItemTypes').value ='Inven'" ><a data-toggle="tab" href="#Expenses"><span>Items</span></a></li>
                            <li class="active" id="trans_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#items"><span>Transactions</span></a></li>
                            <!-- <li id="trans_tab" style="width: 24%;text-align: center;" onclick="document.getElementById('ItemTypes').value ='Serv'"><a data-toggle="tab" href="#items"><span>Service</span></a></li>
                            <li hidden id="esItem_tab" style="width: 24%;text-align: center;display: none;" onclick="document.getElementById('ItemTypes').value ='Asse'"><a data-toggle="tab" href="#itemsAI"><span>Assemble</span></a></li>
                            <li id="niItem_tab" style="width: 25%;text-align: center;" onclick="document.getElementById('ItemTypes').value ='NInven'"><a data-toggle="tab" href="#itemsNI"><span>Non-Inventory</span></a></li> -->

                        </ul>
                        <input id="ItemTypes" type="hidden" value="Inven">
                        <div class="tab-content" style="border: 1px solid #e3dddd;" >
                            <div id="Expenses" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_tabless" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                    <tr>
                                        <!--                                    <th style="text-align: center">Code</th>-->
                                        <th style="text-align: center" hidden>Item Name</th>
                                        <th style="text-align: center" hidden>Description</th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>

                                        <!--                                    <th style="text-align: center">Action </th>-->

                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php

                                    if (!empty($itemInven)) {
                                        $i=0;
//                                            echo count($list);
                                        foreach ($itemInven as $list_item) {
                                                // if ($list_item->typeStatus == 'InvenPart' ) {
                                            ?>
                                            <tr>
                                                <td id="cus_name_tdip<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->Item_Name; ?>
                                                    <input type="hidden" name="cus_nameip<?PHP echo $i; ?>" id="cus_nameip<?PHP echo $i; ?>" value="<?php echo $list_item->subName2/*$list_item->Item_Name*/; ?>">
                                                </td>
                                                <td class="hide" id="cus_amountip<?PHP echo $i; ?>" style="text-align: left;" onclick="show_detail(<?PHP echo $i; ?>);">
                                                    <?php
                                                    echo $list_item->Description;
                                                    ?>
                                                </td>
                                                <td class="hide"
                                                    id="cus_manuNoip<?PHP echo $i; ?>"> <?php echo $list_item->manuPatNo; ?></td>
                                                <td class="hide"
                                                    id="cus_typeip<?PHP echo $i; ?>"> <?php echo $list_item->itemType; ?></td>
                                                <td class="hide"
                                                    id="cus_onHandip<?PHP echo $i; ?>"> <?php echo $list_item->on_hand; ?></td>
                                                <td class="hide"
                                                    id="cus_itemip<?PHP echo $i; ?>"> <?php echo $list_item->Item; ?></td>
                                                <td class="hide"
                                                    id="cus_sPriceip<?PHP echo $i; ?>"> <?php echo $list_item->Sales_Price; ?></td>
                                                <td class="hide"
                                                    id="cus_costip<?PHP echo $i; ?>"> <?php echo $list_item->cost; ?></td>
                                                <td class="hide"
                                                    id="cus_subItemip<?PHP echo $i; ?>"> <?php echo $list_item->Subitem; ?></td>
                                                <td class="hide"
                                                    id="cus_unitip<?PHP echo $i; ?>"> <?php echo $list_item->unit; ?></td>
                                                <td class="hide"
                                                    id="cus_siteip<?PHP echo $i; ?>"> <?php echo $list_item->site; ?></td>
                                                <td class="hide"
                                                    id="cus_classip<?PHP echo $i; ?>"> <?php echo $list_item->class; ?></td>
                                                <td class="hide"
                                                    id="cus_vendorip<?PHP echo $i; ?>"> <?php echo $list_item->prefVendor; ?></td>
                                                <td class="hide"
                                                    id="cus_crDateip<?PHP echo $i; ?>"> <?php echo $list_item->itemCreateDate; ?></td>
                                                <td class="hide"
                                                    id="cus_qtypoip<?PHP echo $i; ?>"> <?php echo $list_item->poitemQty; ?></td>
                                                <td class="hide"
                                                    id="cus_qtypiip<?PHP echo $i; ?>"> <?php echo $list_item->pinvitemQty; ?></td>

                                                <td class="hide"
                                                    id="cus_img_tdip<?PHP echo $i; ?>"> <?php echo $list_item->image_url; ?>
                                                    <input type="hidden" name="cus_imgip<?PHP echo $i; ?>" id="cus_imgip<?PHP echo $i; ?>" value="<?php echo $list_item->image_url; ?>">
                                                </td>
                                                <td class="hide"
                                                         id="cus_COGSip<?PHP echo $i; ?>"> <?php echo $list_item->COGSAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_AAip<?PHP echo $i; ?>"> <?php echo $list_item->assetAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_IAip<?PHP echo $i; ?>"> <?php echo $list_item->incomeAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_RMNip<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMin; ?></td>
                                                <td class="hide"
                                                    id="cus_RMXip<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMax; ?></td>

                                                <td class="hide"
                                                    id="cus_idip<?PHP echo $i; ?>"> <?php echo $list_item->id; ?></td>
                                            </tr>
                                            <?php
                                            $i++;
                                                // }
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="items" class="tab-pane fade in active" style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <ul class="nav nav-pills nav-stacked">
                                    <!-- <li class=""><a data-toggle="tab" href="#itemRecript" onclick="show_tab('itemRecript');">Item Receipt</a></li> -->
                                    <!-- <li class=""><a data-toggle="tab" href="#produc_order" onclick="show_tab('produc_order');">Production Order</a></li> -->
                                    <li class=""><a data-toggle="tab" href="#inv_trf" onclick="show_tab('inv_trf');">Inventory Transfer</a></li>
                                    <!-- <li class=""><a data-toggle="tab" href="#stk_adjust" onclick="show_tab('stk_adjust');">Stock Adjusments</a></li> -->
                                    <li class="active"><a data-toggle="tab" href="#issueNote" onclick="show_tab('issueNote');">Issue Note</a></li>
                                </ul>
                            </div>
                            <div id="itemsNI" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_table_cus3" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                    <tr>
                                        <!--                                    <th style="text-align: center">Code</th>-->
                                        <th style="text-align: center">Item Name</th>
                                        <th style="text-align: center">Description</th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>

                                        <!--                                    <th style="text-align: center">Action </th>-->

                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php

                                    if (!empty($itemNInven)) {
                                        $i=0;
//                                            echo count($list);
                                        foreach ($itemNInven as $list_item) {
                                            if ($list_item->typeStatus == 'NInvenPart' ) {
                                            ?>
                                            <tr>
                                                <td id="cus_name_tdni3<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->Item_Name; ?>
                                                    <input type="hidden" name="cus_nameni3<?PHP echo $i; ?>" id="cus_nameni3<?PHP echo $i; ?>" value="<?php echo $list_item->subName2/*$list_item->Item_Name*/; ?>">
                                                </td>
                                                <td id="cus_amountni3<?PHP echo $i; ?>" style="text-align: left;" onclick="show_detail(<?PHP echo $i; ?>);">
                                                    <?php
                                                    echo $list_item->Description;
                                                    ?>
                                                </td>
                                                <td class="hide"
                                                    id="cus_manuNoni3<?PHP echo $i; ?>"> <?php echo $list_item->manuPatNo; ?></td>
                                                <td class="hide"
                                                    id="cus_typeni3<?PHP echo $i; ?>"> <?php echo $list_item->itemType; ?></td>
                                                <td class="hide"
                                                    id="cus_onHandni3<?PHP echo $i; ?>"> <?php echo $list_item->on_hand; ?></td>
                                                <td class="hide"
                                                    id="cus_itemni3<?PHP echo $i; ?>"> <?php echo $list_item->Item; ?></td>
                                                <td class="hide"
                                                    id="cus_sPriceni3<?PHP echo $i; ?>"> <?php echo $list_item->Sales_Price; ?></td>
                                                <td class="hide"
                                                    id="cus_costni3<?PHP echo $i; ?>"> <?php echo $list_item->cost; ?></td>
                                                <td class="hide"
                                                    id="cus_subItemni3<?PHP echo $i; ?>"> <?php echo $list_item->Subitem; ?></td>
                                                <td class="hide"
                                                    id="cus_unitni3<?PHP echo $i; ?>"> <?php echo $list_item->unit; ?></td>
                                                <td class="hide"
                                                    id="cus_siteni3<?PHP echo $i; ?>"> <?php echo $list_item->site; ?></td>
                                                <td class="hide"
                                                    id="cus_classni3<?PHP echo $i; ?>"> <?php echo $list_item->class; ?></td>

                                                <td class="hide"
                                                    id="cus_crDateni3<?PHP echo $i; ?>"> <?php echo $list_item->itemCreateDate; ?></td>
                                                <td class="hide"
                                                    id="cus_qtyponi3<?PHP echo $i; ?>"> <?php echo $list_item->poitemQty; ?></td>
                                                <td class="hide"
                                                    id="cus_qtypini3<?PHP echo $i; ?>"> <?php echo $list_item->pinvitemQty; ?></td>

                                                <td class="hide"
                                                    id="cus_vendorni3<?PHP echo $i; ?>"> <?php echo $list_item->prefVendor; ?></td>
                                                <td class="hide"
                                                    id="cus_img_tdni3<?PHP echo $i; ?>"> <?php echo $list_item->image_url; ?>
                                                    <input type="hidden" name="cus_imgni3<?PHP echo $i; ?>" id="cus_imgni3<?PHP echo $i; ?>" value="<?php echo $list_item->image_url; ?>">
                                                </td>
                                                <td class="hide"
                                                    id="cus_COGSni3<?PHP echo $i; ?>"> <?php echo $list_item->COGSAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_AAni3<?PHP echo $i; ?>"> <?php echo $list_item->assetAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_IAni3<?PHP echo $i; ?>"> <?php echo $list_item->incomeAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_RMNni3<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMin; ?></td>
                                                <td class="hide"
                                                    id="cus_RMXni3<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMax; ?></td>

                                                <td class="hide"
                                                    id="cus_idni3<?PHP echo $i; ?>"> <?php echo $list_item->id; ?></td>
                                            </tr>
                                            <?php
                                            $i++;
                                                }
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="itemsAI" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_table_cus4" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                    <tr>
                                        <!--                                    <th style="text-align: center">Code</th>-->
                                        <th style="text-align: center">Item Name</th>
                                        <th style="text-align: center">Description</th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>

                                        <!--                                    <th style="text-align: center">Action </th>-->

                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php

                                    if (!empty($itemAssemble)) {
                                        $i=0;
//                                            echo count($list);
                                        foreach ($itemAssemble as $list_item) {
                                            if ($list_item->typeStatus == 'Assem' ) {
                                            ?>
                                            <tr>
                                                <td id="cus_name_tdas4<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->Item_Name; ?>
                                                    <input type="hidden" name="cus_nameas4<?PHP echo $i; ?>" id="cus_nameas4<?PHP echo $i; ?>" value="<?php echo $list_item->subName2/*$list_item->Item_Name*/; ?>">
                                                </td>
                                                <td id="cus_amountas4<?PHP echo $i; ?>" style="text-align: left;" onclick="show_detail(<?PHP echo $i; ?>);">
                                                    <?php
                                                    echo $list_item->Description;
                                                    ?>
                                                </td>
                                                <td class="hide"
                                                    id="cus_manuNoas4<?PHP echo $i; ?>"> <?php echo $list_item->manuPatNo; ?></td>
                                                <td class="hide"
                                                    id="cus_typeas4<?PHP echo $i; ?>"> <?php echo $list_item->itemType; ?></td>
                                                <td class="hide"
                                                    id="cus_onHandas4<?PHP echo $i; ?>"> <?php echo $list_item->on_hand; ?></td>
                                                <td class="hide"
                                                    id="cus_itemas4<?PHP echo $i; ?>"> <?php echo $list_item->Item; ?></td>
                                                <td class="hide"
                                                    id="cus_sPriceas4<?PHP echo $i; ?>"> <?php echo $list_item->Sales_Price; ?></td>
                                                <td class="hide"
                                                    id="cus_costas4<?PHP echo $i; ?>"> <?php echo $list_item->cost; ?></td>
                                                <td class="hide"
                                                    id="cus_subItemas4<?PHP echo $i; ?>"> <?php echo $list_item->Subitem; ?></td>
                                                <td class="hide"
                                                    id="cus_unitas4<?PHP echo $i; ?>"> <?php echo $list_item->unit; ?></td>
                                                <td class="hide"
                                                    id="cus_siteas4<?PHP echo $i; ?>"> <?php echo $list_item->site; ?></td>
                                                <td class="hide"
                                                    id="cus_classas4<?PHP echo $i; ?>"> <?php echo $list_item->class; ?></td>

                                                <td class="hide"
                                                    id="cus_crDateas4<?PHP echo $i; ?>"> <?php echo $list_item->itemCreateDate; ?></td>
                                                <td class="hide"
                                                    id="cus_qtypoas4<?PHP echo $i; ?>"> <?php echo $list_item->poitemQty; ?></td>
                                                <td class="hide"
                                                    id="cus_qtypias4<?PHP echo $i; ?>"> <?php echo $list_item->pinvitemQty; ?></td>

                                                <td class="hide"
                                                    id="cus_vendoras4<?PHP echo $i; ?>"> <?php echo $list_item->prefVendor; ?></td>
                                                <td class="hide"
                                                    id="cus_img_tdas4<?PHP echo $i; ?>"> <?php echo $list_item->image_url; ?>
                                                    <input type="hidden" name="cus_imgas4<?PHP echo $i; ?>" id="cus_imgas4<?PHP echo $i; ?>" value="<?php echo $list_item->image_url; ?>">
                                                </td>
                                                <td class="hide"
                                                    id="cus_COGSas4<?PHP echo $i; ?>"> <?php echo $list_item->COGSAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_AAas4<?PHP echo $i; ?>"> <?php echo $list_item->assetAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_IAas4<?PHP echo $i; ?>"> <?php echo $list_item->incomeAccount; ?></td>
                                                <td class="hide"
                                                    id="cus_RMNas4<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMin; ?></td>
                                                <td class="hide"
                                                    id="cus_RMXas4<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMax; ?></td>

                                                <td class="hide"
                                                    id="cus_idas4<?PHP echo $i; ?>"> <?php echo $list_item->id; ?></td>
                                            </tr>
                                            <?php
                                            $i++;
                                                }
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        </div>
                    <div class="col-sm-5" style=" display:none; margin-left: -24px;" id="InactiveItemList">
                        <ul style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; width: 102%; margin-left: 0px;" class="nav nav-pills" >
                            <li class="active" id="cus_tab" style="width: 24%;text-align: center;" onclick="document.getElementById('ItemTypes').value ='Inven2'" ><a data-toggle="tab" href="#Expenses2"><span>Inventory</span></a></li>
                            <li id="trans_tab" style="width: 24%;text-align: center;" onclick="document.getElementById('ItemTypes').value ='Serv2'"><a data-toggle="tab" href="#items2"><span>Service</span></a></li>
                            <li id="esItem_tab" style="width: 24%;text-align: center;" onclick="document.getElementById('ItemTypes').value ='Asse2'"><a data-toggle="tab" href="#itemsAI2"><span>Assemble</span></a></li>
                            <li id="niItem_tab" style="width: 25%;text-align: center;" onclick="document.getElementById('ItemTypes').value ='NInven2'"><a data-toggle="tab" href="#itemsNI2"><span>Non-Inventory</span></a></li>

                        </ul>
                        <div class="tab-content" style="border: 1px solid #e3dddd;">
                            <div id="Expenses2" class="tab-pane fade in active" style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_table_cus5" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                    <tr>
                                        <!--                                    <th style="text-align: center">Code</th>-->
                                        <th style="text-align: center">Item Name</th>
                                        <th style="text-align: center">Description</th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>

                                        <!--                                    <th style="text-align: center">Action </th>-->

                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php

                                    if (!empty($itemInvenBlocked)) {
                                        $i=0;
//                                            echo count($list);
                                        foreach ($itemInvenBlocked as $list_item) {
                                            if ($list_item->typeStatus == 'InvenPart' ) {
                                                ?>
                                                <tr>
                                                    <td id="cus_name_td5ip<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->Item_Name; ?>
                                                        <input type="hidden" name="cus_name5ip<?PHP echo $i; ?>" id="cus_name5ip<?PHP echo $i; ?>" value="<?php echo $list_item->subName2/*$list_item->Item_Name*/; ?>">
                                                    </td>
                                                    <td id="cus_amount5ip<?PHP echo $i; ?>" style="text-align: left;" onclick="show_detail(<?PHP echo $i; ?>);">
                                                        <?php
                                                        echo $list_item->Description;
                                                        ?>
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_manuNo5ip<?PHP echo $i; ?>"> <?php echo $list_item->manuPatNo; ?></td>
                                                    <td class="hide"
                                                        id="cus_type5ip<?PHP echo $i; ?>"> <?php echo $list_item->itemType; ?></td>
                                                    <td class="hide"
                                                        id="cus_onHand5ip<?PHP echo $i; ?>"> <?php echo $list_item->on_hand; ?></td>
                                                    <td class="hide"
                                                        id="cus_item5ip<?PHP echo $i; ?>"> <?php echo $list_item->Item; ?></td>
                                                    <td class="hide"
                                                        id="cus_sPrice5ip<?PHP echo $i; ?>"> <?php echo $list_item->Sales_Price; ?></td>
                                                    <td class="hide"
                                                        id="cus_cost5ip<?PHP echo $i; ?>"> <?php echo $list_item->cost; ?></td>
                                                    <td class="hide"
                                                        id="cus_subItem5ip<?PHP echo $i; ?>"> <?php echo $list_item->Subitem; ?></td>
                                                    <td class="hide"
                                                        id="cus_unit5ip<?PHP echo $i; ?>"> <?php echo $list_item->unit; ?></td>
                                                    <td class="hide"
                                                        id="cus_site5ip<?PHP echo $i; ?>"> <?php echo $list_item->site; ?></td>
                                                    <td class="hide"
                                                        id="cus_class5ip<?PHP echo $i; ?>"> <?php echo $list_item->class; ?></td>
                                                    <td class="hide"
                                                        id="cus_vendor5ip<?PHP echo $i; ?>"> <?php echo $list_item->prefVendor; ?></td>
                                                    <td class="hide"
                                                        id="cus_crDate5ip<?PHP echo $i; ?>"> <?php echo $list_item->itemCreateDate; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypo5ip<?PHP echo $i; ?>"> <?php echo $list_item->poitemQty; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypi5ip<?PHP echo $i; ?>"> <?php echo $list_item->pinvitemQty; ?></td>

                                                    <td class="hide"
                                                        id="cus_img_td5ip<?PHP echo $i; ?>"> <?php echo $list_item->image_url; ?>
                                                        <input type="hidden" name="cus_img5ip<?PHP echo $i; ?>" id="cus_img5ip<?PHP echo $i; ?>" value="<?php echo $list_item->image_url; ?>">
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_COGS5ip<?PHP echo $i; ?>"> <?php echo $list_item->COGSAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_AA5ip<?PHP echo $i; ?>"> <?php echo $list_item->assetAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_IA5ip<?PHP echo $i; ?>"> <?php echo $list_item->incomeAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMN5ip<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMin; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMX5ip<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMax; ?></td>

                                                    <td class="hide"
                                                        id="cus_id5ip<?PHP echo $i; ?>"> <?php echo $list_item->id; ?></td>
                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="items2" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_table_cus6" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                    <tr>
                                        <!--                                    <th style="text-align: center">Code</th>-->
                                        <th style="text-align: center">Item Name</th>
                                        <th style="text-align: center">Description</th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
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
                                    <tbody>
                                    <?php

                                    if (!empty($itemInvenBlocked)) {
                                        $i=0;
//                                            echo count($list);
                                        foreach ($itemInvenBlocked as $list_item) {
                                            if ($list_item->typeStatus == 'Serv' ) {
                                                ?>
                                                <tr>
                                                    <td id="cus_name_td6is<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->Item_Name; ?>
                                                        <input type="hidden" name="cus_name6is<?PHP echo $i; ?>" id="cus_name6is<?PHP echo $i; ?>" value="<?php echo $list_item->subName2/*$list_item->Item_Name*/; ?>">
                                                    </td>
                                                    <td id="cus_amount6is<?PHP echo $i; ?>" style="text-align: left;" onclick="show_detail(<?PHP echo $i; ?>);">
                                                        <?php
                                                        echo $list_item->Description;
                                                        ?>
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_manuNo6is<?PHP echo $i; ?>"> <?php echo $list_item->manuPatNo; ?></td>
                                                    <td class="hide"
                                                        id="cus_type6is<?PHP echo $i; ?>"> <?php echo $list_item->itemType; ?></td>
                                                    <td class="hide"
                                                        id="cus_onHand6is<?PHP echo $i; ?>"> <?php echo $list_item->on_hand; ?></td>
                                                    <td class="hide"
                                                        id="cus_item6is<?PHP echo $i; ?>"> <?php echo $list_item->Item; ?></td>
                                                    <td class="hide"
                                                        id="cus_sPrice6is<?PHP echo $i; ?>"> <?php echo $list_item->Sales_Price; ?></td>
                                                    <td class="hide"
                                                        id="cus_cost6is<?PHP echo $i; ?>"> <?php echo $list_item->cost; ?></td>
                                                    <td class="hide"
                                                        id="cus_subItem6is<?PHP echo $i; ?>"> <?php echo $list_item->Subitem; ?></td>
                                                    <td class="hide"
                                                        id="cus_unit6is<?PHP echo $i; ?>"> <?php echo $list_item->unit; ?></td>
                                                    <td class="hide"
                                                        id="cus_site6is<?PHP echo $i; ?>"> <?php echo $list_item->site; ?></td>
                                                    <td class="hide"
                                                        id="cus_class6is<?PHP echo $i; ?>"> <?php echo $list_item->class; ?></td>
                                                    <td class="hide"
                                                        id="cus_vendor6is<?PHP echo $i; ?>"> <?php echo $list_item->prefVendor; ?></td>

                                                    <td class="hide"
                                                        id="cus_crDate6is<?PHP echo $i; ?>"> <?php echo $list_item->itemCreateDate; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypo6is<?PHP echo $i; ?>"> <?php echo $list_item->poitemQty; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypi6is<?PHP echo $i; ?>"> <?php echo $list_item->pinvitemQty; ?></td>

                                                    <td class="hide"
                                                        id="cus_img_td6is<?PHP echo $i; ?>"> <?php echo $list_item->image_url; ?>
                                                        <input type="hidden" name="cus_img6is<?PHP echo $i; ?>" id="cus_img6is<?PHP echo $i; ?>" value="<?php echo $list_item->image_url; ?>">
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_COGS6is<?PHP echo $i; ?>"> <?php echo $list_item->COGSAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_AA6is<?PHP echo $i; ?>"> <?php echo $list_item->assetAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_IA6is<?PHP echo $i; ?>"> <?php echo $list_item->incomeAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMN6is<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMin; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMX6is<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMax; ?></td>

                                                    <td class="hide"
                                                        id="cus_id6is<?PHP echo $i; ?>"> <?php echo $list_item->id; ?></td>
                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="itemsAI2" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_table_cus7" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                    <tr>
                                        <!--                                    <th style="text-align: center">Code</th>-->
                                        <th style="text-align: center">Item Name</th>
                                        <th style="text-align: center">Description</th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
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
                                    <tbody>
                                    <?php

                                    if (!empty($itemInvenBlocked)) {
                                        $i=0;
//                                            echo count($list);
                                        foreach ($itemInvenBlocked as $list_item) {
                                            if ($list_item->typeStatus == 'NInvenPart' ) {
                                                ?>
                                                <tr>
                                                    <td id="cus_name_td7ni<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->Item_Name; ?>
                                                        <input type="hidden" name="cus_name7ni<?PHP echo $i; ?>" id="cus_name7ni<?PHP echo $i; ?>" value="<?php echo $list_item->subName2/*$list_item->Item_Name*/; ?>">
                                                    </td>
                                                    <td id="cus_amount7ni<?PHP echo $i; ?>" style="text-align: left;" onclick="show_detail(<?PHP echo $i; ?>);">
                                                        <?php
                                                        echo $list_item->Description;
                                                        ?>
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_manuNo7ni<?PHP echo $i; ?>"> <?php echo $list_item->manuPatNo; ?></td>
                                                    <td class="hide"
                                                        id="cus_type7ni<?PHP echo $i; ?>"> <?php echo $list_item->itemType; ?></td>
                                                    <td class="hide"
                                                        id="cus_onHand7ni<?PHP echo $i; ?>"> <?php echo $list_item->on_hand; ?></td>
                                                    <td class="hide"
                                                        id="cus_item7ni<?PHP echo $i; ?>"> <?php echo $list_item->Item; ?></td>
                                                    <td class="hide"
                                                        id="cus_sPrice7ni<?PHP echo $i; ?>"> <?php echo $list_item->Sales_Price; ?></td>
                                                    <td class="hide"
                                                        id="cus_cost7ni<?PHP echo $i; ?>"> <?php echo $list_item->cost; ?></td>
                                                    <td class="hide"
                                                        id="cus_subItem7ni<?PHP echo $i; ?>"> <?php echo $list_item->Subitem; ?></td>
                                                    <td class="hide"
                                                        id="cus_unit7ni<?PHP echo $i; ?>"> <?php echo $list_item->unit; ?></td>
                                                    <td class="hide"
                                                        id="cus_site7ni<?PHP echo $i; ?>"> <?php echo $list_item->site; ?></td>
                                                    <td class="hide"
                                                        id="cus_class7ni<?PHP echo $i; ?>"> <?php echo $list_item->class; ?></td>

                                                    <td class="hide"
                                                        id="cus_crDate7ni<?PHP echo $i; ?>"> <?php echo $list_item->itemCreateDate; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypo7ni<?PHP echo $i; ?>"> <?php echo $list_item->poitemQty; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypi7ni<?PHP echo $i; ?>"> <?php echo $list_item->pinvitemQty; ?></td>

                                                    <td class="hide"
                                                        id="cus_vendor7ni<?PHP echo $i; ?>"> <?php echo $list_item->prefVendor; ?></td>
                                                    <td class="hide"
                                                        id="cus_img_td7ni<?PHP echo $i; ?>"> <?php echo $list_item->image_url; ?>
                                                        <input type="hidden" name="cus_img7ni<?PHP echo $i; ?>" id="cus_img7ni<?PHP echo $i; ?>" value="<?php echo $list_item->image_url; ?>">
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_COGS7ni<?PHP echo $i; ?>"> <?php echo $list_item->COGSAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_AA7ni<?PHP echo $i; ?>"> <?php echo $list_item->assetAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_IA7ni<?PHP echo $i; ?>"> <?php echo $list_item->incomeAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMN7ni<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMin; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMX7ni<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMax; ?></td>

                                                    <td class="hide"
                                                        id="cus_id7ni<?PHP echo $i; ?>"> <?php echo $list_item->id; ?></td>
                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="itemsNI2" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <br>
                                <table id="my_data_table_cus8" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                    <tr>
                                        <!--                                    <th style="text-align: center">Code</th>-->
                                        <th style="text-align: center">Item Name</th>
                                        <th style="text-align: center">Description</th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
                                        <th class="hide"></th>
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
                                    <tbody>
                                    <?php

                                    if (!empty($itemInvenBlocked)) {
                                        $i=0;
//                                            echo count($list);
                                        foreach ($itemInvenBlocked as $list_item) {
                                            if ($list_item->typeStatus == 'Assem' ) {
                                                ?>
                                                <tr>
                                                    <td id="cus_name_td8as<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->Item_Name; ?>
                                                        <input type="hidden" name="cus_name8as<?PHP echo $i; ?>" id="cus_name8as<?PHP echo $i; ?>" value="<?php echo $list_item->subName2/*$list_item->Item_Name*/; ?>">
                                                    </td>
                                                    <td id="cus_amount8as<?PHP echo $i; ?>" style="text-align: left;" onclick="show_detail(<?PHP echo $i; ?>);">
                                                        <?php
                                                        echo $list_item->Description;
                                                        ?>
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_manuNo8as<?PHP echo $i; ?>"> <?php echo $list_item->manuPatNo; ?></td>
                                                    <td class="hide"
                                                        id="cus_type8as<?PHP echo $i; ?>"> <?php echo $list_item->itemType; ?></td>
                                                    <td class="hide"
                                                        id="cus_onHand8as<?PHP echo $i; ?>"> <?php echo $list_item->on_hand; ?></td>
                                                    <td class="hide"
                                                        id="cus_item8as<?PHP echo $i; ?>"> <?php echo $list_item->Item; ?></td>
                                                    <td class="hide"
                                                        id="cus_sPrice8as<?PHP echo $i; ?>"> <?php echo $list_item->Sales_Price; ?></td>
                                                    <td class="hide"
                                                        id="cus_cost8as<?PHP echo $i; ?>"> <?php echo $list_item->cost; ?></td>
                                                    <td class="hide"
                                                        id="cus_subItem8as<?PHP echo $i; ?>"> <?php echo $list_item->Subitem; ?></td>
                                                    <td class="hide"
                                                        id="cus_unit8as<?PHP echo $i; ?>"> <?php echo $list_item->unit; ?></td>
                                                    <td class="hide"
                                                        id="cus_site8as<?PHP echo $i; ?>"> <?php echo $list_item->site; ?></td>
                                                    <td class="hide"
                                                        id="cus_class8as<?PHP echo $i; ?>"> <?php echo $list_item->class; ?></td>

                                                    <td class="hide"
                                                        id="cus_crDate8as<?PHP echo $i; ?>"> <?php echo $list_item->itemCreateDate; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypo8as<?PHP echo $i; ?>"> <?php echo $list_item->poitemQty; ?></td>
                                                    <td class="hide"
                                                        id="cus_qtypi8as<?PHP echo $i; ?>"> <?php echo $list_item->pinvitemQty; ?></td>

                                                    <td class="hide"
                                                        id="cus_vendor8as<?PHP echo $i; ?>"> <?php echo $list_item->prefVendor; ?></td>
                                                    <td class="hide"
                                                        id="cus_img_td8as<?PHP echo $i; ?>"> <?php echo $list_item->image_url; ?>
                                                        <input type="hidden" name="cus_img8as<?PHP echo $i; ?>" id="cus_img8as<?PHP echo $i; ?>" value="<?php echo $list_item->image_url; ?>">
                                                    </td>
                                                    <td class="hide"
                                                        id="cus_COGS8as<?PHP echo $i; ?>"> <?php echo $list_item->COGSAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_AA8as<?PHP echo $i; ?>"> <?php echo $list_item->assetAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_IA8as<?PHP echo $i; ?>"> <?php echo $list_item->incomeAccount; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMN8as<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMin; ?></td>
                                                    <td class="hide"
                                                        id="cus_RMX8as<?PHP echo $i; ?>"> <?php echo $list_item->reOrderMax; ?></td>

                                                    <td class="hide"
                                                        id="cus_id8as<?PHP echo $i; ?>"> <?php echo $list_item->id; ?></td>
                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <input id="ItemTypes" type="hidden">
                    </div>
                    <div class="col-sm-9 pull-right" style=" padding: 0px;margin-bottom: -20px;">
                        <button type="button" class="btn btn-info pull-right" id="back" style="display: none;"><i class="fa fa-hand-o-left" aria-hidden="true"></i>&nbsp;Back</button>
                        <div class="panel" id="cus_panel" style="margin-left: -28px;display: none;margin-bottom:auto !important; height: 740px;">
                            <div class="panel-heading" style="margin-top: -20px;">
                                <h3>Stock Information
                                    <small>&nbsp;&nbsp;&nbsp;&nbsp;
                                        <a  style="" id="edit_cus" class="btn btn-default" data-toggle="tooltip" title="" data-widget="chat-pane-toggle" data-original-title="Edit Item" onclick="goEdit();"> <i class="fa fa-pencil"></i></a>
                                        <a class="btn btn-default stock_cutomize_cols" title=""  data-tbl="#cont_info" data-form="STOCK_CENTER"> <i class="fa fa-cogs"></i></a>
                                        <!-- <a id="create_cus" class="btn btn-default pull-right" data-toggle="tooltip" title="" data-widget="chat-pane-toggle" data-original-title="Create New Item" onclick="goCreate();"> <i class="fa fa-plus"></i> Create Item</a> -->
                                    </small>
                                </h3>
                                <hr style="border: 1px solid #e3dddd; margin-top: 0px;">
                            </div>
                            <div class="panel panel-body">
                                <div class="row" style="margin-top: -26px;">
                                    <div class="col-sm-12" style="/*border: 1px solid #bce8f1;width: 669px;margin-left: 15px;*/padding-left: 0px;">
                                        <div class="col-sm-6">
<!--                                            <span>Contact Person&nbsp;:</span> <span id="con_person"></span><br>-->
<!--                                            <span style="margin-left: 52px;">Phone&nbsp;:</span> <span id="phone"></span><br>-->
<!--                                            <span style="margin-left: 70px;">Fax&nbsp;:</span> <span id="fax"></span><br>-->
<!--                                            <span style="margin-left: 57px;">Email&nbsp;:</span> <span id="email"></span><br>-->

                                        <?php
                                            $show_item_name   =   true;
                                            $show_mpn         =   true;
                                            $show_category    =   false;
                                            $show_description =   true;
                                            $show_unit        =   true;
                                            $show_class       =   true;
                                            $show_site        =   true;
                                            $show_mro         =   false;
                                            $show_cost        =   true;
                                            $show_price       =   true;

                                            // foreach($stockinfo_list_cols as $row){
                                            //     if($row->column_tbl_name=="ItemName"){$show_item_name=true;}
                                            //     if($row->column_tbl_name=="MPN"){$show_mpn=true;}
                                            //     if($row->column_tbl_name=="Category"){$show_category=true;}
                                            //     if($row->column_tbl_name=="Description"){$show_description=true;}
                                            //     if($row->column_tbl_name=="Unit"){$show_unit=true;}
                                            //     if($row->column_tbl_name=="Class"){$show_class=true;}
                                            //     if($row->column_tbl_name=="Site"){$show_site=true;}
                                            //     if($row->column_tbl_name=="MRO"){$show_mro=true;}
                                            //     if($row->column_tbl_name=="Cost"){$show_cost=true;}
                                            //     if($row->column_tbl_name=="Price"){$show_price=true;}
                                            // }
                                        ?>

                                            <table class="cont_info" style="width: 100%;" id="cont_info">
                                                <tbody style="font-size:14px">
                                                    <tr class="<?php if(!$show_item_name){echo 'hidden';}?>">
                                                        <th style="width: 130px;vertical-align: top;">Item name</th>
                                                        <th style="width: 20px;vertical-align: top;">:</th>
                                                        <td style="width: 320px;vertical-align: top;"> <span id="item_name"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_mpn){echo 'hidden';}?>">
                                                        <th style="width: 100px;vertical-align: top;">MPN</th>
                                                        <th style="width: 20px;vertical-align: top;">:</th>
                                                        <td style="width: 320px;vertical-align: top;"> <span id="Item_code"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_category){echo 'hidden';}?>">
                                                        <th style="width: 100px;vertical-align: top;">Category</th>
                                                        <th style="width: 20px;vertical-align: top;">:</th>
                                                        <td style="width: 320px;vertical-align: top;"> <span id="category"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_description){echo 'hidden';}?>">
                                                        <th style="width:100px;vertical-align: top;">Description</th>
                                                        <th style="width:20px;vertical-align: top;">:</th>
                                                        <td style="width:320px;vertical-align: top;"> <span id="des"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_unit){echo 'hidden';}?>">
                                                        <th style="width:100px;vertical-align: top;">Unit</th>
                                                        <th style="width:20px;vertical-align: top;">:</th>
                                                        <td style="width:320px;vertical-align: top;"> <span id="unit"></span></td>
                                                    </tr>
                                                </tbody>

                                            </table>
                                        </div>
                                        <div class="col-sm-6">
<!--                                            <span>Contact Person&nbsp;:</span> <span id="con_person"></span><br>-->
<!--                                            <span style="margin-left: 52px;">Phone&nbsp;:</span> <span id="phone"></span><br>-->
<!--                                            <span style="margin-left: 70px;">Fax&nbsp;:</span> <span id="fax"></span><br>-->
<!--                                            <span style="margin-left: 57px;">Email&nbsp;:</span> <span id="email"></span><br>-->
                                            <table class="cont_info" style="width: 100%;">
                                                <tbody style="font-size:14px">
                                                    <tr class="<?php if(!$show_class){echo 'hidden';}?>">
                                                        <th style="width: 100px;vertical-align: top;">Class</th>
                                                        <th style="width: 20px;vertical-align: top;">:</th>
                                                        <td style="width: 320px;vertical-align: top;"> <span id="class"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_site){echo 'hidden';}?>">
                                                        <th style="width: 100px;vertical-align: top;">Site</th>
                                                        <th style="width: 20px;vertical-align: top;">:</th>
                                                        <td style="width: 320px;vertical-align: top;"> <span id="site"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_mro){echo 'hidden';}?>">
                                                        <th style="width: 100px;vertical-align: top;">MRO</th>
                                                        <th style="width: 20px;vertical-align: top;">:</th>
                                                        <td style="width: 320px;vertical-align: top;"> <span id="Min"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_cost){echo 'hidden';}?>">
                                                        <th style="width:100px;vertical-align: top;">Cost</th>
                                                        <th style="width:20px;vertical-align: top;">:</th>
                                                        <td style="width:320px;vertical-align: top;"> <span id="cost"></span></td>
                                                    </tr>
                                                    <tr class="<?php if(!$show_price){echo 'hidden';}?>">
                                                        <th style="width:100px;vertical-align: top;">Price</th>
                                                        <th style="width:20px;vertical-align: top;">:</th>
                                                        <td style="width:320px;vertical-align: top;"> <span id="sPrice"></span></td>
                                                    </tr>
                                                </tbody>

                                            </table>
                                        </div>
                                        <div class="col-sm-2 hide">
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <img id="itemImg" alt="ItemImage" style="width: 100px;height: 100px;">
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-sm-3" hidden>
                                            <span style="">Item Name&nbsp;</span><br>
                                            <span style="">MRP No&nbsp;</span><br>
                                            <span style="">Description&nbsp;</span><br>
                                            <span style="">Sub Item Of&nbsp;</span><br><br>
                                            <span style="">On Hand&nbsp;</span><br><br>
                                            <span style="">Unit&nbsp;</span><br><br>
                                            <span style="">Site&nbsp;</span><br>
                                            <span style="">Class&nbsp;</span><br><br>
                                            <span style="">Cost&nbsp;</span><br>
                                            <span style="">Sale Price&nbsp;</span><br><br>
                                            <span style="">Preferred Vendor&nbsp;</span><br><br>
                                            <span style="">AVG&nbsp;</span><br><br>
                                            <span style="">Create Date&nbsp;</span><br>
                                            <span style="">Qty On PO&nbsp;</span><br>
                                            <span style="">Qty On PI&nbsp;</span><br><br>
                                            <span style="display: none;" id="accName">Account&nbsp;</span><br>

                                        </div>
                                        <div class="col-sm-9" hidden>
                                            <span style="" id="item_name"></span><br>
                                            <span style="" id="Item_code"></span><br>
                                            <span style="" id="des"></span><br>
                                            <span style="" id="subOf"></span><br><br>
                                            <span style="" id="OHand"></span><br><br>
                                            <span style="" id="unit"></span><br><br>
                                            <span style="" id="site"></span><br>
                                            <span style="" id="class"></span><br><br>
                                            <span style="" id="cost"></span><br>
                                            <span style="" id="sPrice"></span><br><br>
                                            <span style="" id="prefVendor"></span><br><br>
                                            <span style="" id="itemAVG"></span><br><br>
                                            <span style="" id="crDate"></span><br>
                                            <span style="" id="qtyOnPo"></span><br>
                                            <span style="" id="qtyOnPi"></span><br><br>
                                            <span style="display: none;" id="accVal"></span><br>

                                            
                                        </div>
                                        <input id="cus_no" class="hide">
                                        <input id="cus_name" class="hide">
                                    </div>
                                    <!-- <div class="col-sm-2 hide">
                                        <button type="button" class="btn btn-info" id="snapshot" style="margin-right: 15ipx;margin-top: 2px;"><i class="fa fa-eye" aria-hidden="true"></i>&nbsp; Snapshot</button>
                                    </div> -->

                    <!--=================starting of customer information below tab panes==============-->
                            <style>
                                    .nav-pills{
                                        border-top:1px solid #337ab7;
                                    }
                                    .nav-pills li a:hover{
                                        background-color:#337ab7;
                                        color:#FFF;
                                    }
                                    .nav-pills2{
                                        border-top:1px solid #337ab7;
                                        border-bottom:1px solid #337ab7;
                                    }
                                    </style>
                                    <ul style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; width: 100%; margin-left: -5px;margin-top: 140px;" class="nav nav-pills">
                                        <!-- <li ><a class="" data-toggle="tab" href="#PR1" id="jb1" onclick="show_item_receipt();">Item Receipt</a></li> -->
                                        <!--                            <li ><a data-toggle="tab" href="#JBTOrder">Job Ticket</a></li>-->
                                        <!-- <li ><a class="" data-toggle="tab" href="#Estimate1" id="est1" onclick="show_prd_order()">Production Order</a></li> -->
                                        <li ><a class="" data-toggle="tab" href="#ProformaInvoice1" id="pro_in1" onclick="show_inv_trf();">Inventry Transfer</a></li>
                                        <!-- <li ><a class="" data-toggle="tab" href="#Invoice1" id="in1" onclick="show_stock_adjustment();">Stock Adjusments</a></li> -->
                                        <li class="active"><a data-toggle="tab" href="#CashInvoice1" id="ca_in1" onclick="show_issueNote();">Issue Note</a></li>
                                        <!-- <li><a data-toggle="tab" href="#SVATInvoice1" id="svat1" onclick="showSVAT();">SVAT</a></li>
                                        <li><a data-toggle="tab" href="#SalesReturn1" id="sale_re1" onclick="showSalere();">Sales Return</a></li>
                                        <li><a data-toggle="tab" href="#SalesReturn2" id="sale_re2" onclick="showSalerev();">SVAT Return</a></li>
                                        <li><a data-toggle="tab" href="#DispatchNote1" id="disno1" onclick="showDis();">Dispatch Note</a></li>
                                        <li><a data-toggle="tab" href="#customerPay1" id="cus_pay1" onclick="showCusPay();">Customer Pay</a></li> -->

                                    </ul>
                                    <!--<hr>-->
                                    <br>
                                    <div class="box-body tab-content">
                                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                                        <div id="PR1" class="col-sm-12 tab-pane fade in active no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->joborder==1){ ?>
                                        <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                            <!--<table id="my_data_table7" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">-->

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center;width:150px">Number</th>
                                                <th style="text-align: center;width:100px">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->
                                                <th style="text-align: center">Memo</th>
                                                <th style="text-align: center;width:100px">Amount</th>
                                                <th style="text-align: center;width:200px">User</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;width:100px">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="JBOrder1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div>

                                        <div id="Invoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->invoice==1){ ?>
                                        <table id="my_data_table112" name="Invoice" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center;width:150px">Number</th>
                                                <th style="text-align: center;width:100px">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->
                                                <th style="text-align: center">Memo</th>
                                                <th style="text-align: center;width:100px">Amount</th>
                                                <th style="text-align: center;width:200px">User</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;width:100px">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="Invoice1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End Invoice Table-->
                                        <div id="Estimate1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->estimate==1){ ?>
                                        <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                            <th style="text-align: center;width:150px">Number</th>
                                                <th style="text-align: center;width:100px">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->
                                                <th style="text-align: center">Memo</th>
                                                <th style="text-align: center;width:100px">Amount</th>
                                                <th style="text-align: center;width:200px">User</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;width:100px">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="Estimate1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End Estimate Table-->
                                        <div id="ProformaInvoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->proformainvoice==1){ ?>
                                        <table id="my_data_table21" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center;width:150px">Number</th>
                                                <th style="text-align: center;width:100px">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->
                                                <th style="text-align: center">Memo</th>
                                                <th style="text-align: center;width:100px">Amount</th>
                                                <th style="text-align: center;width:200px">User</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;width:100px">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="ProformaInvoice1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End Proforma Invoice Table-->
                                        <div id="CashInvoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->cashinvoice==1){ ?>
                                        <table id="my_data_table31" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center;width:150px">Number</th>
                                                <th style="text-align: center;width:100px">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->
                                                <th style="text-align: center">Memo</th>
                                                <th style="text-align: center;width:100px">Amount</th>
                                                <th style="text-align: center;width:200px">User</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;width:100px">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="CashInvoice1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End Cash Invoice Table-->
                                        <div id="SVATInvoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->svatinvoice==1){ ?>
                                        <table id="my_data_table41" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center">SVAT No</th>
                                                <th style="text-align: center">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                <th style="text-align: center;">Amount</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="SVATInvoice1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End SVAT Invoice  Table-->
                                        <div id="SalesReturn1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->salesreturn==1){ ?>
                                        <table id="my_data_table51" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center">SRTN No</th>
                                                <th style="text-align: center">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                <th style="text-align: center;">Amount</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="SalesReturn1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End Sales Return  Table-->

                                        <!-- End SVAT Return  Table-->
                                        <div id="SalesReturn2" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->salesreturn==1){ ?>
                                        <table id="my_data_table52" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center">SVTR No</th>
                                                <th style="text-align: center">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                <th style="text-align: center;">Amount</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="SalesReturn2_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End Sales Return  Table-->
                                        <div id="DispatchNote1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->dispatchinvoice==1){ ?>
                                        <table id="my_data_table61" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center">DPN No</th>
                                                <th style="text-align: center">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                <th style="text-align: center;">Amount</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="DispatchNote1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div>
                                        <div id="customerPay1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; /*height: 400px;*/ margin-top: -20px;">
                                        <?php if($this->viewper[0]->cuspay==1){ ?>
                                        <table id="my_data_table61" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center">Serial No</th>
                                                <th style="text-align: center">Date</th>
                                                <!--                                                        <th style="text-align: center">Customer Name</th>-->

                                                <th style="text-align: center;">Amount</th>
                                                <!--<th> Type</th>-->
                                                <!--<th>Description</th>-->
                                                <th style="text-align: center;">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody id="customerPay1_body">

                                            </tbody>
                                        </table>
                                        <?php }else{echo $noper;} ?>
                                        </div><!-- End Dispatch Note  Table-->
                                    </div><!-- End box-body tab-content  -->

                                    <!--ending of customer information below tab panes-->


                                    <div id="ac_info" class="col-sm-12" style="margin-top: 45px;" hidden>
                                        <div class="panel panel-info">
                                            <div class="panel-heading">
                                                <span>Inventory Informations</span> <span style="margin-left: 31%;">Account Informations</span>
                                            </div>
                                            <div class="panel-body">
                                                <div class="col-sm-3">
                                                    On Hand <br>
                                                    ReOrder Point(Min) <br>
                                                    ReOrder Point(Max)
                                                </div>
                                                <div class="col-sm-3">
                                                    <span id="OH"></span><br>
                                                    <span id="Min"></span><br>
                                                    <span id="max"></span>
                                                </div>
                                                <div class="col-sm-3">
                                                    Asset Account<br>
                                                    COGS Account<br>
                                                    Income Account
                                                </div>
                                                <div class="col-sm-3">
                                                    <span id="AA"></span><br>
                                                    <span id="CA"></span><br>
                                                    <span id="IA"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br><br><br><br><br><br><br>
                                    <!--=================starting of customer information below tab panes==============-->
                                    <style>
                                        .nav-pills{
                                            border-top:1px solid #337ab7;
                                        }
                                        .nav-pills li a:hover{
                                            background-color:#337ab7;
                                            color:#FFF;
                                        }
                                        .nav-pills2{
                                            border-top:1px solid #337ab7;
                                            border-bottom:1px solid #337ab7;
                                        }
                                    </style>
<!--                                    <ul style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; width: 102%; margin-left: -5px;" class="nav nav-pills">-->
<!--                                        <li class="active"><a data-toggle="tab" href="#PR1" id="jb1" onclick="showjb();">Job Order</a></li>-->
<!--                                        <!--                            <li ><a data-toggle="tab" href="#JBTOrder">Job Ticket</a></li>-->
<!--                                        <li><a data-toggle="tab" href="#Estimate1" id="est1" onclick="showEsti()">Estimate</a></li>-->
<!--                                        <li><a data-toggle="tab" href="#ProformaInvoice1" id="pro_in1" onclick="showProIn();">Proforma Invoice</a></li>-->
<!--                                        <li ><a data-toggle="tab" href="#Invoice1" id="in1" onclick="showIn();">Invoice</a></li>-->
<!--                                        <li ><a data-toggle="tab" href="#CashInvoice1" id="ca_in1" onclick="showCashIn();">Cash Invoice</a></li>-->
<!--                                        <li><a data-toggle="tab" href="#SVATInvoice1" id="svat1" onclick="showSVAT();">SVAT</a></li>-->
<!--                                        <li><a data-toggle="tab" href="#SalesReturn1" id="sale_re1" onclick="showSalere();">Sales Return</a></li>-->
<!--                                        <li><a data-toggle="tab" href="#DispatchNote1" id="disno1" onclick="showDis();">Dispatch Note</a></li>-->
<!--                                        <li><a data-toggle="tab" href="#customerPay1" id="cus_pay1" onclick="showCusPay();">Customer Pay</a></li>-->
<!---->
<!--                                    </ul>-->
                                    <!--<hr>-->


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
                                <form action="<?PHP echo base_url();?>Snapshot_con/viewsaleByCustomerDetailsReport" method="post">
                                    <div class="col-sm-4" style="padding: 0px;">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Customer:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <!--                                            --><?PHP //echo $customer;?>
                                            <div class="col-sm-9">
                                                <select name="customer"  id="customerName" class="form-control required"  >
                                                    <!--                                                        <option value="All"  >All</option>-->
                                                    <?PHP foreach ($customers as $customer){?>
                                                        <option value="<?PHP echo $customer->cusName;?>" <?PHP if ($customer->cusName==$customer1){echo 'selected';}?> ><?PHP echo $customer->cusName;?></option>
                                                    <?php }?>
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
                                            <iframe src="<?PHP echo base_url('Customer_center_con/iframe_snap_sales');?>" style="border:none;width:106%;height:261px; margin-left: -3%;" name="newurl2" id="newurl2"></iframe>
                                        </div><!-- /.box-body -->
                                    </div><!-- /.box -->
                                </div><!-- /.col -->
                                <div class="col-md-6">
                                    <script>
                                        function change_datePickers(){
                                            var value = $('#dates').val();
                                            var from, to;
                                            var today = new Date();

                                            var dd = today.getDate();
                                            if(dd<10) dd= '0'+dd;

                                            var mm = today.getMonth()+1; //January is 0!
                                            var yyyy = today.getFullYear();

                                            today_date = yyyy+'-'+mm+'-'+dd;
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
                                                var last_day = new Date(yyyy, mm, 0).getDate();
                                                to = yyyy+'-'+(mm)+'-'+last_day;
                                            }
                                            if(value === "This Week"){
                                                var day = today.getDay();

                                                var diff = today.getDate() - day;
                                                var x = new Date(today.setDate(diff));
                                                from = x.getFullYear()+ '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                to = today_date;
                                            }
                                            if(value === "Last Week"){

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
                                            if(value === "Last Month"){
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
                                                var d2 = new Date( yyyy +'-04-01');
                                                if(today.getTime() <= d2.getTime()){
                                                    from = (yyyy-1)+'-04-01';
                                                    to =  yyyy +'-03-31';
                                                } else {
                                                    from = yyyy+'-04-01';
                                                    to = (yyyy+1)+'-03-31';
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
                                            }
                                            $('#from').val(from);
                                            $('#to').val(to);
                                        }
                                    </script>
                                    <!-- BAR CHART -->
                                    <form action="<?PHP echo base_url('Snapshot_con/viewsaleByItemDetailsReport');?>" method="post">
                                        <div class="box box-success">
                                            <div class="col-sm-4 hide">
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
                                            <div class="col-sm-4 hide">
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
                                            <div class="box-header with-border">
                                                <h3 class="box-title">Best Selling Item</h3>
                                                <div class="box-tools pull-right">

                                                    <input type="text" name="customer2" id="customer2" value="<?PHP if (isset($customer1)){ echo $customer1;}?>" class="hide">
                                                </div>

                                            </div>
                                            <div class="box-body">
                                                <iframe src="<?PHP echo base_url('Snapshot_con/iframe_snap_1');?>" style="border:none;width:105%;height:261px; margin-left: -2%" name="newurl" id="newurl"></iframe>
                                            </div><!-- /.box-body -->
                                        </div><!-- /.box -->
                                    </form>
                                </div>
                                <!--ending of the charts in snapshort panel-->

                            </div>
                        </div>

                        <!-- Trans Panal -->

                        <div class="panel" id="trans_panel" style="height: 740px;">
                            <div class="panel panel-body tab-content">
                                <div class="row" style="margin-top: -26px;">
                                <div id="itemRecript" class="col-sm-12 tab-pane fade in " style="display:none;">
                                    <br>
                                    <?php //if($this->viewper[0]->deposits==1){ ?>
                                    <table id="my_data_table4" name="journal" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                                    <colgroup>
                                        <col width="12%">
                                        <col width="10%">
                                        <col width="30%">
                                        <col width="20%">
                                        <col width="15%">
                                        <col width="13%">
                                    </colgroup>
                                    <thead style="background-color:white">
                                        <tr>
                                        <th class="text-center">Number</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Memo</th>
                                        <th class="text-center">Site</th>
                                        <th class="text-center">Class </th>
                                        <th class="text-center">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadGrn)) {
                                        foreach ($loadGrn as $list) {
                                            ?>
                                            <tr>
                                            <td style="text-align: left;"> <?php echo $list->item_reciept_serial; ?></td>
                                            <td> <?php echo $list->date; ?></td>
                                            <td> <?php echo $list->memo; ?></td>
                                            <td> <?php echo $list->footer_cmb; ?></td>
                                            <td style=""> <?php echo $list->class; ?></td>
                                            <td style="text-align: center;" class="text-blue text-right">
                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('Item_receipt/selectUpdate').'/'.$list->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Item_receipt/printView').'/'.$list->id; ?>"><i class="fa fa-print "></i></a>
                                            </td>
                                            </tr>
                                            <?php
                                        }
                                        }
                                        ?>
                                    </tbody>
                                    </table>
                                    <?php //}else{echo $noper;} ?>
                                </div>
                                <div id="produc_order" class="col-sm-12 tab-pane fade in active" style="display: none;">
                                    <br>
                                    <?php if($this->viewper[0]->itransfer==1){ ?>
                                    <table id="my_data_table3" name="journal" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                                    <colgroup>
                                        <col width="20%">
                                        <col width="20%">
                                        <col width="35%">
                                        <col width="35%">
                                        <!-- <col width="15%"> -->
                                        <col width="13%">
                                    </colgroup>
                                    <thead style="background-color:white">
                                        <tr>
                                            <th class="text-center">Number</th>
                                            <th class="text-center">Date</th>
                                            <!-- <th hidden class="text-center">Memo</th> -->
                                            <th class="text-center">Site Input</th>
                                            <th class="text-center">Site Output</th>
                                            <!-- <th hidden class="text-center">Class </th> -->
                                            <th class="text-center">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if (!empty($itemheaders)) {
                                                foreach ($itemheaders as $list) {
                                                    ?>
                                                    <tr>
                                                        <td style="text-align: left;"> <?php echo $list->serialNo; ?></td>
                                                        <td> <?php echo $list->date; ?></td>
                                                        <!-- <td hidden> <?php //echo $list->memo; ?></td> -->
                                                        <td> <?php echo $list->site_input; ?></td>
                                                        <td> <?php echo $list->site_output; ?></td>
                                                        <!-- <td hidden style="text-align: right;"> <?php //$list->class; ?></td> -->
                                                        <td style="text-align: center;" class="text-blue text-right">
                                                            <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('item_transfer_con/selectItemTransfer').'/'.$list->serialNo; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                            <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Item_transfer_control/printView').'/'.$list->serialNo; ?>"><i class="fa fa-print "></i></a> <!-- 2022/11/25 - MASC000056 -->
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    </table>
                                    <?php }else{echo $noper;} ?>
                                </div>
                                <div id="inv_trf" class="col-sm-12 tab-pane fade in" style="display: none;">
                                    <br>
                                    <?php if($this->viewper[0]->stocktransfer==1){ ?>
                                    <table id="my_data_table11" name="vender_list" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                                    <colgroup>
                                        <col width="12%">
                                        <col width="10%">
                                        <col width="30%">
                                        <col width="20%">
                                        <col width="15%">
                                        <col width="13%">
                                    </colgroup>
                                    <thead style="background-color: white;">
                                        <tr>
                                        <th class="text-center">Number</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Memo</th>
                                        <th class="text-center">Site</th>
                                        <th class="text-center">Class </th>
                                        <th class="text-center">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($stockheaders)) {
                                        foreach ($stockheaders as $list_item) {
                                            ?>
                                            <tr>
                                            <td style="text-align: left;"> <?php echo $list_item->refNumber;?></td>
                                            <td> <?php echo $list_item->outDate; ?></td>
                                            <td> <?php echo $list_item->memo; ?></td>
                                            <td> <?php echo $list_item->from; ?></td>
                                            <td> <?php echo $list_item->class; ?></td>
                                            <td style="text-align: center;" class="text-blue text-right">
                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('Stock_transfer_con/selectItem').'/'.$list_item->refNumber; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Stock_transfer_con/printView').'/'.$list_item->id; ?>"><i class="fa fa-print "></i></a>
                                            </td>
                                            </tr>
                                            <?php
                                        }
                                        }
                                        ?>
                                    </tbody>
                                    </table>
                                    <?php }else{echo $noper;} ?>
                                </div><!-- End inv_trf Table-->
                                <div id="stk_adjust" class="col-sm-12 tab-pane fade in " style="display: none;">
                                    <br>
                                    <?php //if($this->viewper[0]->deposits==1){ ?>
                                    <table id="my_data_table2" name="journal" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                                    <colgroup>
                                        <col width="12%">
                                        <col width="10%">
                                        <col width="30%">
                                        <col width="20%">
                                        <col width="15%">
                                        <col width="13%">
                                    </colgroup>
                                    <thead style="background-color:white">
                                        <tr>
                                        <th class="text-center">Number</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Memo</th>
                                        <th class="text-center">Site</th>
                                        <th class="text-center">Class </th>
                                        <th class="text-center">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($invAdjList)) {
                                        foreach ($invAdjList as $list) {
                                            ?>
                                            <tr>
                                            <td style="text-align: left;"> <?php echo $list->serialNo; ?></td>
                                            <td> <?php echo $list->date; ?></td>
                                            <td> <?php echo $list->memo; ?></td>
                                            <td> <?php echo $list->site; ?></td>
                                            <td style="text-align: right;"> <?php $list->class; ?></td>
                                            <td style="text-align: center;" class="text-blue text-right">
                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('Inv_adjustment/selectUpdate').'/'.$list->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="#"><i class="fa fa-print "></i></a>
                                            </td>
                                            </tr>
                                            <?php
                                        }
                                        }
                                        ?>
                                    </tbody>
                                    </table>
                                    <?php //}else{echo $noper;} ?>
                                </div><!-- End stk_adjust Table-->
                                <div id="issueNote" class="col-sm-12 tab-pane fade in active">
                                    <br>
                                    <?php if($this->viewper[0]->issuenote==1){ ?>
                                    <table id="my_data_table5" name="journal" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                                    <colgroup>
                                        <col width="12%">
                                        <col width="10%">
                                        <col width="30%">
                                        <col width="20%">
                                        <col width="15%">
                                        <col width="13%">
                                    </colgroup>
                                    <thead style="background-color:white">
                                        <tr>
                                        <th class="text-center">Number</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Memo</th>
                                        <th class="text-center">Site</th>
                                        <th class="text-center">Class </th>
                                        <th class="text-center">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadIssueNote)) {
                                        foreach ($loadIssueNote as $list) {
                                            ?>
                                            <tr>
                                            <td style="text-align: left;"> <?php echo $list->serialNo; ?></td>
                                            <td> <?php echo $list->date; ?></td>
                                            <td> <?php echo $list->memo; ?></td>
                                            <td> <?php echo $list->site; ?></td>
                                            <td style=""> <?php echo $list->class; ?></td>
                                            <td style="text-align: center;" class="text-blue text-right">
                                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('Issue_note_controll/selectUpdate/'.$list->id); ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Issue_note_controll/printView').'/'.$list->id; ?>"><i class="fa fa-print "></i></a>
                                            </td>
                                            </tr>
                                            <?php
                                        }
                                        }
                                        ?>
                                    </tbody>
                                    </table>
                                    <?php }else{echo $noper;} ?>
                                </div><!-- End issueNote Table-->
                                
                                </div>
                            </div>
                            </div>

                    </div>
                    <!--                    </div>-->
                </div>
                <script>

                    $('#trans_tab').click(function () {
                        $('#trans_panel').attr('style','height:740px;');
                        $('#cus_panel').attr('style','display:none;');

                        $('#snapshot_panel').attr('style','display:none;');
                        $('#back').attr('style','display:none;');
                    });

                    $('#cus_tab').click(function () {
                        $('#cus_panel').attr('style','height: 740px;');
                        $('#trans_panel').attr('style','display:none;');
                    });

                    // $('#trans_tab').click(function () {

                    //     $('#snapshot_panel').attr('style','display:none;');
                    //     $('#back').attr('style','display:none;');

                    // });
                    $('#InItem').click(function () {
                        $('#InactiveItemList').attr('style','margin-left: -24px;');
                        $('#ActiveItemList').attr('style','display:none;');
                        $('#ItemTypes').val('Inven2');
                        $('#ItemTypeShow').val('Inactive');

//                        $('#ActiveItemList').attr('class','tabs');
//                        $('#InactiveItemList').attr('class','tab-content');
                    });
                    $('#NItem').click(function () {
                        $('#ActiveItemList').attr('style','margin-left: -24px;');
                        $('#InactiveItemList').attr('style','display:none;');
                        $('#ItemTypes').val('Inven');
                        $('#ItemTypeShow').val('Active');

//                        $('#InactiveItemList').attr('class','tabs');
//                        $('#ActiveItemList').attr('class','tab-content');
                    });

                    $(document).ready(function(){

                        <?php if (!empty($prev_page)) { ?>
                            $('a[href="#<?php echo $prev_page; ?>"]').tab('show');
                            $('a[href="#<?php echo $prev_page; ?>"]').trigger('click');
                        <?php } ?>

                        var table = $('#my_data_tabless').DataTable({"paging":false});
                        init_customize_colum('#my_data_table','ITEMNAME');

                        $('#my_data_table7').DataTable();
                        $('#my_data_tabless_length').addClass('hide');
                        $('#my_data_tabless_info').addClass('hide');
                        //$('#my_data_tabless_paginate').addClass('hide');
                        $('#my_data_tabless_filter').attr('style','margin-left: -122px');

                        for(var i=2; i<=8; i++){
                            $('#my_data_tabless'+i+'_length').addClass('hide');
                            $('#my_data_tabless'+i+'_info').addClass('hide');
                            //$('#my_data_tabless'+i+'_paginate').addClass('hide');
                            $('#my_data_tabless'+i+'_filter').attr('style','margin-left: -230px');
                        }

                        $('#my_data_table7_filter').attr('style','margin-left: 90px');
                        $('#my_data_table1_filter').attr('style','margin-left: 90px');
                        $('#my_data_table11_filter').attr('style','margin-left: 90px');
                        $('#my_data_table2_filter').attr('style','margin-left: 90px');
                        $('#my_data_table_filter').attr('style','margin-left: 90px');
                        // $('#my_data_table3_filter').attr('style','margin-left: 90px');
                        // $('#my_data_table4_filter').attr('style','margin-left: 90px');
                        // $('#my_data_table5_filter').attr('style','margin-left: 90px');
                        $('#my_data_table2_filter').css('float','right');
                        $('#my_data_table11_filter').css('float','right');
                        $('#my_data_table3_filter').css('float','right');
                        $('#my_data_table4_filter').css('float','right');
                        $('#my_data_table5_filter').css('float','right');
                        $('#my_data_table6_filter').attr('style','margin-left: 90px');
//                        $('#form-control input-sm').attr('style','margin-left: -70px');

                    });

                    function show_detail(id) {
                        $("#edit_cus").css('visibility','');
                        var itemType = document.getElementById('ItemTypes').value;
                        var eleIdNo ='';
                        if(itemType =='Inven'){
                            eleIdNo ='ip';
                            $('#ac_info').attr('style','margin-top: 45px;');
                            $('#accName').attr('style','display:none;');
                            $('#accVal').attr('style','display:none;');
                        }
                        else if(itemType =='Serv'){
                            eleIdNo ='is2';
                            $('#ac_info').attr('style','display:none;');
                            $('#accName').attr('style','');
                            $('#accVal').attr('style','');
                        }
                        else if(itemType =='Asse'){
                            eleIdNo ='as4';
                            $('#ac_info').attr('style','margin-top: 45px;');
                            $('#accName').attr('style','display:none;');
                            $('#accVal').attr('style','display:none;');
                        }
                        else if(itemType =='NInven'){
                            eleIdNo ='ni3';
                            $('#ac_info').attr('style','display:none;');
                            $('#accName').attr('style','');
                            $('#accVal').attr('style','');
                        }
                        else if(itemType =='Inven2'){
                            eleIdNo ='5ip';
                            $('#ac_info').attr('style','margin-top: 45px;');
                            $('#accName').attr('style','display:none;');
                            $('#accVal').attr('style','display:none;');
                        }
                        else if(itemType =='Serv2'){
                            eleIdNo ='6is';
                            $('#ac_info').attr('style','display:none;');
                            $('#accName').attr('style','');
                            $('#accVal').attr('style','');
                        }
                        else if(itemType =='Asse2'){
                            eleIdNo ='7ni';
                            $('#ac_info').attr('style','margin-top: 45px;');
                            $('#accName').attr('style','display:none;');
                            $('#accVal').attr('style','display:none;');
                        }
                        else if(itemType =='NInven2'){
                            eleIdNo ='8as';
                            $('#ac_info').attr('style','display:none;');
                            $('#accName').attr('style','');
                            $('#accVal').attr('style','');
                        }
//                        alert('cus_manuNo'+eleIdNo+''+id);

                        var cus_code_tbl = document.getElementById('cus_manuNo'+eleIdNo+''+id).innerHTML;
                        var cus_name_tbl = document.getElementById('cus_name'+eleIdNo+''+id).value;
                        var com_name_tbl =document.getElementById('cus_onHand'+eleIdNo+''+id).innerHTML;
                        var cus_add_tbl =document.getElementById('cus_item'+eleIdNo+''+id).innerHTML;
                        var con_person_tbl =document.getElementById('cus_sPrice'+eleIdNo+''+id).innerHTML;
                        var cus_phone_tbl =document.getElementById('cus_cost'+eleIdNo+''+id).innerHTML;
                        var cus_fax_tbl =document.getElementById('cus_subItem'+eleIdNo+''+id).innerHTML;
                        var cus_email_tbl =document.getElementById('cus_unit'+eleIdNo+''+id).innerHTML;
                        var cus_no_tbl =document.getElementById('cus_id'+eleIdNo+''+id).innerHTML;
                        var cus_site =document.getElementById('cus_site'+eleIdNo+''+id).innerHTML;
                        var cus_class =document.getElementById('cus_class'+eleIdNo+''+id).innerHTML;
                        var cus_vendor =document.getElementById('cus_vendor'+eleIdNo+''+id).innerHTML;
                        var cus_img =document.getElementById('cus_img'+eleIdNo+''+id).value;
                        var itemDes =document.getElementById('cus_amount'+eleIdNo+''+id).innerHTML;
                        var cus_COGS =document.getElementById('cus_COGS'+eleIdNo+''+id).innerHTML;
                        var cus_AA =document.getElementById('cus_AA'+eleIdNo+''+id).innerHTML;
                        var cus_IA =document.getElementById('cus_IA'+eleIdNo+''+id).innerHTML;
                        var cus_RMN =document.getElementById('cus_RMN'+eleIdNo+''+id).innerHTML;
                        var cus_RMX =document.getElementById('cus_RMX'+eleIdNo+''+id).innerHTML;
                        var cus_crDate =document.getElementById('cus_crDate'+eleIdNo+''+id).innerHTML;
                        var cus_qtypo =document.getElementById('cus_qtypo'+eleIdNo+''+id).innerHTML;
                        var cus_qtypi =document.getElementById('cus_qtypi'+eleIdNo+''+id).innerHTML;
                        var cus_type =document.getElementById('cus_type'+eleIdNo+''+id).innerHTML;
                        


                        document.getElementById('item_name').innerHTML = "&nbsp;"+cus_name_tbl;
                        document.getElementById('Item_code').innerHTML = "&nbsp;"+cus_code_tbl;
                        document.getElementById('des').innerHTML = "&nbsp;"+itemDes;
                        document.getElementById('OHand').innerHTML = "&nbsp;"+com_name_tbl;
                        document.getElementById('subOf').innerHTML = "&nbsp;"+cus_fax_tbl;
                        document.getElementById('unit').innerHTML = "&nbsp;"+cus_email_tbl;
                        document.getElementById('site').innerHTML = "&nbsp;"+cus_site;
                        document.getElementById('class').innerHTML = "&nbsp;"+cus_class;
                        document.getElementById('cost').innerHTML = "&nbsp;"+accounting.formatNumber(cus_phone_tbl,2);
                        document.getElementById('sPrice').innerHTML = "&nbsp;"+accounting.formatNumber(con_person_tbl,2);
                        document.getElementById('prefVendor').innerHTML = "&nbsp;"+cus_vendor;
                        document.getElementById('itemImg').src = "<?PHP echo base_url();?>assets/img/item_images/"+cus_img;
                        document.getElementById('OH').innerHTML = "&nbsp;"+com_name_tbl;
                        document.getElementById('Min').innerHTML = "&nbsp;"+accounting.formatNumber(cus_RMN,2);
                        document.getElementById('max').innerHTML = "&nbsp;"+accounting.formatNumber(cus_RMX,2);
                        document.getElementById('AA').innerHTML = "&nbsp;"+cus_AA;
                        document.getElementById('CA').innerHTML = "&nbsp;"+cus_COGS;
                        document.getElementById('IA').innerHTML = "&nbsp;"+cus_IA;
                        document.getElementById('crDate').innerHTML = "&nbsp;"+cus_crDate;
                        document.getElementById('qtyOnPo').innerHTML = "&nbsp;"+accounting.formatNumber(cus_qtypo,2);
                        document.getElementById('qtyOnPi').innerHTML = "&nbsp;"+accounting.formatNumber(cus_qtypi,2);
                        document.getElementById('accVal').innerHTML = "&nbsp;"+cus_AA;
                        document.getElementById('category').innerHTML = "&nbsp;"+cus_type;


                        document.getElementById('cus_no').value = cus_no_tbl;
                        document.getElementById('cus_name').value = cus_name_tbl;
//                        alert(cus_name_tbl);
                        getAVGCostItemWise(cus_name_tbl);

                        show_item_receipt();
                        show_prd_order();
                        show_inv_trf();
                        show_stock_adjustment();
                        show_issueNote();
                    }

                    function show_tab(tab) {
                        $('.nav-pills a[href="#' + tab + '"]').tab('show');
                        //                        $('#'+tab)._toggleAttr('style');
                        if (tab=='itemRecript'){
                        $('#'+tab).attr('style','');
                        $('#produc_order').attr('style','display:none;');
                        $('#inv_trf').attr('style','display:none;');
                        $('#stk_adjust').attr('style','display:none;');
                        $('#issueNote').attr('style','display:none;');
                     
                        }
                        else if (tab=='produc_order'){
                        $('#'+tab).attr('style','');
                        $('#itemRecript').attr('style','display:none;');
                        $('#inv_trf').attr('style','display:none;');
                        $('#stk_adjust').attr('style','display:none;');
                        $('#issueNote').attr('style','display:none;');
                      
                        }
                        else if (tab=='inv_trf'){
                        $('#'+tab).attr('style','');
                        $('#itemRecript').attr('style','display:none;');
                        $('#produc_order').attr('style','display:none;');
                        $('#stk_adjust').attr('style','display:none;');
                        $('#issueNote').attr('style','display:none;');
                      
                        }
                        else if (tab=='stk_adjust'){
                        $('#'+tab).attr('style','');
                        $('#itemRecript').attr('style','display:none;');
                        $('#produc_order').attr('style','display:none;');
                        $('#inv_trf').attr('style','display:none;');
                        $('#issueNote').attr('style','display:none;');
                        
                        }
                        else if (tab=='issueNote'){
                        $('#'+tab).attr('style','');
                        $('#itemRecript').attr('style','display:none;');
                        $('#produc_order').attr('style','display:none;');
                        $('#inv_trf').attr('style','display:none;');
                        $('#stk_adjust').attr('style','display:none;');
                        }
                        
                    }

                    function getItemNameById() {

                        var item_id = document.getElementById('cus_no').value;

                        $.ajax({
                        url:'<?php echo base_url('Inventory_center_con/getItemNameById');?>',
                        type:'POST',
                        data: {
                            item_id:item_id
                        },
                            success: function (data) {
                            
                                var json_data = JSON.parse(data);
                                var subname2 = json_data[0]['subName2'];
                            //  alert(subname2);

                            //    show_item_receipt(subname2) 

                            }
                        });
                    }

                    /** Show details according to item name */

                    function show_item_receipt() {
                        var item_name = document.getElementById('cus_name').value;
                        // var item_name = subname2;
                        //cus_name =cus_name.replace(/\s/g, '');

                        //   alert(item_name);
                        // document.getElementById("JBOrder1_body").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
                        $.ajax({
                        url:'<?php echo base_url('Inventory_center_con/loadAll_itemReceipt');?>',
                        type:'POST',
                        data: {
                            item_name:item_name
                        },
                            success: function (data) {
                                // alert(data);
                                var str='';
                                if (data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                        "<td style='text-align:left;'>" + json_data[i].item_reciept_serial + "</td>" +
                                        "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].memo + "</td>" +
                                        "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].username + "</td>" +
                                        "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Item_receipt/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                        "</tr>";

                                    }

                                    $('#JBOrder1_body').empty();
                                    $('#JBOrder1_body').html(str);
                                }else {
                                    str="<tr></tr>";
                                    // $('#JBOrder1_body').html(str);
                                    $('#JBOrder1_body').empty();
                                }
                            }
                        });
                    };

                    function show_prd_order() {
                        var item_name = document.getElementById('cus_name').value;
                        // var item_name = subname2;
                        //cus_name =cus_name.replace(/\s/g, '');

                        //   alert(item_name);
                        // document.getElementById("JBOrder1_body").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
                        $.ajax({
                        url:'<?php echo base_url('Inventory_center_con/loadAll_prdOrder');?>',
                        type:'POST',
                        data: {
                            item_name:item_name
                        },
                            success: function (data) {
                                // alert(data);
                                var str='';
                                if (data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                        "<td style='text-align:left;'>" + json_data[i].serialNo + "</td>" +
                                        "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                        "<td style='text-align:left;'></td>" +
                                        "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].InputAmnt, 2, ',') + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].username + "</td>" +
                                        "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>item_transfer_con/selectItemTransfer/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                        "</tr>";

                                    }

                                    $('#Estimate1_body').empty();
                                    $('#Estimate1_body').html(str);
                                }else {
                                    str="<tr></tr>";
                                    // $('#JBOrder1_body').html(str);
                                    $('#Estimate1_body').empty();
                                }
                            }
                        });
                    };

                    function show_inv_trf() {
                        var item_name = document.getElementById('cus_name').value;
                        // var item_name = subname2;
                        //cus_name =cus_name.replace(/\s/g, '');

                        //   alert(item_name);
                        // document.getElementById("JBOrder1_body").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
                        $.ajax({
                        url:'<?php echo base_url('Inventory_center_con/loadAll_invTransfer');?>',
                        type:'POST',
                        data: {
                            item_name:item_name
                        },
                            success: function (data) {
                                // alert(data);
                                var str='';
                                if (data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                        "<td style='text-align:left;'>" + json_data[i].refNumber + "</td>" +
                                        "<td style='text-align:center;'>" + json_data[i].outDate + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].memo + "</td>" +
                                        "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].InputAmnt, 2, ',') + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].username + "</td>" +
                                        "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Stock_transfer_con/selectItem/"+json_data[i].refNumber+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                        "</tr>";

                                    }

                                    $('#ProformaInvoice1_body').empty();
                                    $('#ProformaInvoice1_body').html(str);
                                }else {
                                    str="<tr></tr>";
                                    // $('#JBOrder1_body').html(str);
                                    $('#ProformaInvoice1_body').empty();
                                }
                            }
                        });
                    };

                    function show_stock_adjustment() {
                        var item_name = document.getElementById('cus_name').value;
                        // var item_name = subname2;
                        //cus_name =cus_name.replace(/\s/g, '');

                        //   alert(item_name);
                        // document.getElementById("JBOrder1_body").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
                        $.ajax({
                        url:'<?php echo base_url('Inventory_center_con/loadAll_stockAdjusments');?>',
                        type:'POST',
                        data: {
                            item_name:item_name
                        },
                            success: function (data) {
                                // alert(data);
                                var str='';
                                if (data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                        "<td style='text-align:left;'>" + json_data[i].serialNo + "</td>" +
                                        "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].memo + "</td>" +
                                        "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].total, 2, ',') + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].username + "</td>" +
                                        "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Inv_adjustment/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                        "</tr>";

                                    }

                                    $('#Invoice1_body').empty();
                                    $('#Invoice1_body').html(str);
                                }else {
                                    str="<tr></tr>";
                                    // $('#JBOrder1_body').html(str);
                                    $('#Invoice1_body').empty();
                                }
                            }
                        });
                    };


                    function show_issueNote() {
                        var item_name = document.getElementById('cus_name').value;

                        console.log(item_name);
                        
                        // var item_name = subname2;
                        //cus_name =cus_name.replace(/\s/g, '');

                        //   alert(item_name);
                        // document.getElementById("JBOrder1_body").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
                        $.ajax({
                        url:'<?php echo base_url('Inventory_center_con/loadAll_issueNote');?>',
                        type:'POST',
                        data: {
                            item_name:item_name
                        },
                            success: function (data) {
                                // alert(data);
                                var str='';
                                if (data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                        "<td style='text-align:left;'>" + json_data[i].serialNo + "</td>" +
                                        "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].memo + "</td>" +
                                        "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                        "<td style='text-align:left;'>" + json_data[i].username + "</td>" +
                                        "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Issue_note_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                        "</tr>";

                                    }

                                    $('#CashInvoice1_body').empty();
                                    $('#CashInvoice1_body').html(str);
                                }else {
                                    str="<tr></tr>";
                                    // $('#JBOrder1_body').html(str);
                                    $('#CashInvoice1_body').empty();
                                }
                            }
                        });
                    };

                     /**************************************************************************/

                    function getAVGCostItemWise(ItemName){

                        var base_url = "<?PHP echo base_url();?>Inventory_center_con/getAvgCost";
                        $.post(base_url,{
                            itemName:ItemName

                        }, function(result){
                            document.getElementById('itemAVG').innerHTML = ":&nbsp;"+accounting.formatNumber(result,2);
                        });
                    }
                    function goEdit() {
                        var cus_id = document.getElementById('cus_no').value;

                        cus_id =cus_id.replace(/\s/g, '');

                        $('#edit_cus').attr('href','<?PHP echo base_url();?>Item_List_Controll/selectUpdate/'+cus_id);
                    }
                    function goCreate() {

                        $('#create_cus').attr('href','<?PHP echo base_url();?>Item_List_Controll/LoadItem_AddView');
                    }
                    /*===================== starting of js code for snapshot charts=============*/

                    $('#snapshot').click(function () {
                        $('#cus_panel').attr('style','display:none;');
                        $('#snapshot_panel').attr('style','');
                        $('#back').attr('style','margin-right: 16px !important;margin-top: 2px !important;');
                    });

                    $('#back').click(function () {
                        $('#cus_panel').attr('style','');
                        $('#snapshot_panel').attr('style','display:none;');
                        $('#back').attr('style','display:none;');
                    });

                    $("#dates").change(function () {
                        var from_date =$("#from").val();
                        var to_date =$("#to").val();
                        var cus_name =$("#customer2").val();

                        document.getElementById("newurl").src="<?PHP echo base_url();?>Snapshot_con/iframe_snap_1?from"+ encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
                    });

                    $('#customerName').change(function () {
                        document.getElementById('customer2').value = $('#customerName').val();
                        var from_date =$("#from").val();
                        var to_date =$("#to").val();
                        var cus_name =$("#customer2").val();
                        document.getElementById("newurl").src="<?PHP echo base_url();?>Snapshot_con/iframe_snap_1?from"+encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
                        document.getElementById("newurl2").src="<?PHP echo base_url();?>Customer_center_con/iframe_snap_sales?from"+encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
                    });

                    /*===================== ending of js code for snapshot charts=============*/
                </script>


                 <!-------------------------------------start column customization modules  ------------------------------->


                 <div id="modalCustomizeColumns" class="modal fade" role="dialog">
                    <div class="modal-dialog" style="border:8px solid #222d32;">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header " style="background:#222d32;color:white;">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Customize Columns</h4>
                            </div>
                            <div class="modal-body" id="errormodal2" style="text-align: left;max-height:400px;overflow:auto">
                                <p>Please select required columns</p>
                                <form id="customize_columns_show" >
                                

                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal"  class="btn btn-primary btn-flat " id="ok">Cancel</button>
                                <button type="button" class="btn bg-purple btn-flat customize_columns_btn_2" >Update</button>

                            </div>
                        </div>

                    </div>
                </div>



                 <script>
                 
                        function init_customize_colum(tbl,formType,margin=false){
                            var marginLeft  =   '20px';

                            if(margin){
                                marginLeft  =   '0px';
                            }
                            $(tbl+"_length").append('<button type="button" data-tbl="'+tbl+'" data-form="'+formType+'" class="btn btn-sm btn-flat bg-blue cutomize_cols" style="margin-left: '+marginLeft+';"><i class="fa fa-cogs"></i> Column Customize</button>');
                        }

                        $(".customize_columns_btn_2").on('click',function(){

                            var numberOfChecked = $('.col_cus_chk:checked').length;

                            // alert(numberOfChecked);

                            if (numberOfChecked > 8) {
                                show_error_msg_modal("Can not update, You have reached the maximum number of columns.");
                            } else {
                                $.ajax({
                                url: "<?php echo base_url("Column_customize_con/save_columns"); ?>",
                                type: 'POST',
                                data: $("#customize_columns_show").serialize(),
                                success: function (data) {
                                    var data_json   =   JSON.parse(data);
                                    $("#modalCustomizeColumns").modal('hide');

                                    show_error_msg_modal("Successfully update, Please refresh the page for changes.");
                                    
                                }
                                });
                            }
                            
                        })
                        $('body').on('click','.stock_cutomize_cols',function(){
                            var formName    =   $(this).attr('data-form');
                            var tblName     =   $(this).attr('data-tbl');

                            $.ajax({
                                    url: "<?php echo base_url("Column_customize_con/get_columns_active"); ?>",
                                    type: 'POST',
                                    data: {
                                        "formName": formName,
                                    },
                                    success: function (data) {
                                        var data_json   =   JSON.parse(data);
                                        $("#customize_columns_show").html('<input type="hidden" name="formName" value="'+formName+'"/>');
                                        $("#customize_columns_show").append('<input type="hidden" name="tblName" value="'+tblName+'"/>');

                                        $("#customize_columns_show").append('<table class="table" style="width:100%"><thead><tr><th>Column</th><th>Width</th></tr></thead><tbody>');
                                        for(var i=0;i<data_json.length;i++){
                                            var check_col   =   "";
                                            var disable_col   =   "";
                                            if(data_json[i]['enable']==1){check_col="checked";}
                                            if(data_json[i]['locked']==1){disable_col="disabled title='Locked Column Cannot Untick'";}

                                            var table_data  =   '<tr>';
                                            table_data      +=   '<td>';
                                            table_data      +=   '<input class="col_cus_chk" type="checkbox" name="check_column_cus_'+data_json[i]['id']+'" value="1"'+check_col+' '+disable_col+'/> ';
                                            table_data      +=   '<span>'+data_json[i]['column_alias']+'</span>';
                                            table_data      +=   '<input type="hidden" name="column_cus_id[]" value="'+data_json[i]['id']+'"/> ';
                                            table_data      +=   '</td>';
                                            table_data      +=   '<td>';
                                            table_data      +=   '<input type="text" name="check_width_cus_'+data_json[i]['id']+'" value="'+data_json[i]['width']+'"'+check_col+'/> ';
                                            table_data      +=   '</td>';
                                            table_data      +=   '</tr>';
                                            $("#customize_columns_show table").append(table_data);

                                            // $("#customize_columns_show").append('<input type="checkbox" name="check_column_cus_'+data_json[i]['id']+'" value="1"'+check_col+'/> ');
                                            // $("#customize_columns_show").append('<span>'+data_json[i]['column_alias']+'</span>');
                                            // $("#customize_columns_show").append('<input type="hidden" name="column_cus_id[]" value="'+data_json[i]['id']+'"/> ');
                                            // $("#customize_columns_show").append('<br/>');
                                        }
                                        $("#customize_columns_show").append('</tbody></table>');


                                        $("#modalCustomizeColumns").modal('show');
                                        
                                    }
                                });
                        });
                        function show_error_msg_modal(msg){
                            $("#alertErrorModal").modal('show');
                            $("#alert_error_modal_msg").html(msg);
                        }

                 </script>
                 <!-------------------------------------end column customization modules  ------------------------------->


            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
