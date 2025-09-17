<?php
/**
 * User/Developer: Kasun lalendra
 * Date: 29/01/2018
 * Time: 2:54 PM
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
        width: 202px !important;
        /*margin-left: -21px !important;*/
    }
</style>
<script>
    window.onload= $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
</script>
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
                    <div class="col-sm-5" style="margin-top: -19px;">
                        <div class="btn-group " role="group" style="margin-left: -21px;">
                            <!--<div class="col-sm-1 pull-right">-->
                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                New Transaction
                                <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('Invoice_Cuscontrol/LoadAddInvoicetView'); ?>">Non VAT Invoice</a></li>
<!--                                <li><a href="<?php echo base_url('Bank_con/createPettyCash'); ?>">Petty Cash</a></li>
                                <li><a href="<?php echo base_url('Bank_con/LoadFundTransferView'); ?>">Fund Transfer</a></li>
                                <li><a href="<?php echo base_url('Bank_con/loadAdd_Deposit_view'); ?>">Deposits</a></li>
                                <li><a href="<?php echo base_url('Payment_to_deposit_controler/loadAdd_Deposit_view'); ?>">Payment To Deposits</a></li>
                                <li><a href="<?php echo base_url('Return_check_con'); ?>">Return Check</a></li>-->
                            </ul>
                            <!--</div>-->
                        </div>
                    </div>
                </h5>
                <div class="box-tools pull-right">
                </div>
            </div>
            <div class="box-body well">

                <div class="col-sm-12 animated zoomIn" style="padding: 0px;">
                    <!--                    <div class="">-->

                    <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                    <div class="col-sm-3" style="margin-left: -24px;">
                        <ul class="nav nav-tabs">
<!--                            <li class="active" id="cus_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#Expenses"><span>Customer</span></a></li>-->
                            <li class="active" id="trans_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#items"><span>Transactions</span></a></li>

                        </ul>
                        <div class="tab-content" style="border: 1px solid #e3dddd;">
                            <div id="items" class="tab-pane fade in active" style="overflow: auto;overflow-x:hidden;height: 697px;">
                                <ul class="nav nav-pills nav-stacked">
                                    <li class="active"><a data-toggle="tab" href="#customerPay" onclick="show_tab('customerPay');">Non VAT Invoice</a></li>
<!--                                    <li><a data-toggle="tab" href="#job_order" onclick="show_tab('job_order');">Petty Cash</a></li>
                                    <li><a data-toggle="tab" href="#estimate" onclick="show_tab('estimate');">Fund Transfer</a></li>
                                    <li><a data-toggle="tab" href="#proforma_invoice" onclick="show_tab('proforma_invoice');">Deposits</a></li>-->
<!--                                    <li><a data-toggle="tab" href="#invoice" onclick="show_tab('invoice');">Payment To Deposits</a></li>-->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 pull-right" style=" padding: 0px;">
                        <div class="panel" id="trans_panel" >
                            <div class="panel panel-body tab-content">
                                <div class="row" style="margin-top: -26px;">
                                    <div id="customerPay" class="col-sm-12 tab-pane fade in " >
                                        <br>
                                        <table id="my_data_table" name="Invoice" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>user Name</th>
                                            <th>Amount</th>   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadInvoice)) {
                                            foreach ($loadInvoice as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName ?></td>
                                                    
                                                    <td><?php echo $list->username ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('Invoice_Cuscontrol/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                    </div>
<!--                                    <div id="job_order" class="col-sm-12 tab-pane fade in active" style="display: none;">
                                        <br>
                                        <table id="my_data_table1" name="Bill_list" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center">Serial No</th>
                                                <th style="text-align: center">Date</th>
                                                <th style="text-align: center">Voucher No</th>
                                                <th style="text-align: center">Bank Account</th>
                                                <th style="text-align: center">Pay To</th>
                                                <th style="text-align: center">Amount</th>
                                                <th style="text-align: center">Action </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            if (!empty($PettyCash)) {
                                                foreach ($PettyCash as $list) {
                                                    ?>
                                                    <tr>
                                                        <td style="text-align: center;"> <?php echo $list->SerialNo; ?></td>
                                                        <td> <?php echo $list->date; ?></td>
                                                        <td> <?php echo $list->Cheque_No; ?></td>
                                                        <td> <?php echo $list->Acc_Name; ?></td>
                                                        <td>
                                                            <?php
                                                            if(empty($list->payTo)){ echo $list->payTo1;}else{ echo $list->payTo;}
                                                            if(empty($list->payTo) && empty($list->payTo1))echo $list->otherName;
                                                            ?>
                                                        </td>
                                                        <td style="text-align: right"> <?php echo  number_format( $list->Amount, '2', '.', ','); ?></td>

                                                        <td style="text-align: center;" class="text-blue text-right">
                                                            <a type="button" href="<?php echo base_url('Bank_con/SelectUpdate/')."/".$list->ID; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                            <a type="button" href="<?php // echo base_url('Bank_con/selectUpdate').'/'.$list->ID; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                            <button type="button" onclick="load_this_area(this);"><i class="fa fa-hand-o-up "></i></button>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>-->
<!--                                    <div id="estimate" class="col-sm-12 tab-pane fade in" style="display: none;">
                                        <br>
                                        <table id="my_data_table11" name="vender_list" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <th>Serial No</th>
                                                <th>Date</th>
                                                <th>Fund From</th>
                                                <th>Fund To</th>
                                                <th>Currency</th>
                                                <th>Amount</th>
                                                <th>Action </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            if (!empty($listCom)) {
                                                foreach ($listCom as $list_item) {
                                                    ?>
                                                    <tr>
                                                        <td style="text-align: center;"> <?php echo $list_item->serialNo;?></td>
                                                        <td> <?php echo $list_item->date; ?></td>
                                                        <td> <?php echo $list_item->transFrom; ?></td>
                                                        <td> <?php echo $list_item->transTo; ?></td>
                                                        <td> <?php echo $list_item->currency; ?></td>

                                                        <?php $amount=$list_item->transAmount; ?>
                                                        <td class="text-right"> <?php echo number_format($amount, 2, '.', ',')?></td>
                                                        <td style="text-align: center;" class="text-blue text-right">
                                                            <a type="button" href="<?php echo base_url('Bank_con/fundSummery').'/'.$list_item->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div> End Invoice Table-->
<!--                                    <div id="proforma_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                                        <br>
                                        <table id="my_data_table2" name="journal" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color:white">
                                            <tr>

                                                <th>Serial No</th>
                                                <th>Date</th>
                                                <th>Deposit To</th>
                                                <th>User</th>
                                                <th>Total </th>
                                                <th>Action </th>

                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            if (!empty($deposits)) {
                                                foreach ($deposits as $list) {
                                                    ?>
                                                    <tr>
                                                        <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                                                        <td> <?php echo $list->date; ?></td>
                                                        <td> <?php echo $list->depositTo; ?></td>
                                                        <td> <?php echo $list->user; ?></td>
                                                        <td style="text-align: right;"> <?php echo number_format( $list->total, 2, '.', ','); ?></td>
                                                        <td> <?php // echo $list->deposit_total; ?></td>
                                                        <td style="text-align: center;" class="text-blue text-right">
                                                            <a type="button" href="<?php echo base_url("Bank_con/SelectUpdate3")."/".$list->ID;?>"><i class="fa fa-hand-o-up "></i></a>
                                                            <a type="button" href="<?php // echo base_url('Bank_con/selectUpdate').'/'.$list->ID; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div> End Estimate Table-->
<!--                                    <div id="invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                                        <br>
                                        <table id="my_data_table3" name="journal" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color:white">
                                            <tr>

                                                <th>Serial No</th>
                                                <th>Date</th>
                                                <th>Deposit To</th>
                                                <th>User</th>
                                                <th>Total </th>
                                                <th>Action </th>

                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            if (!empty($deposits)) {
                                                foreach ($deposits as $list) {
                                                    ?>
                                                    <tr>
                                                        <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                                                        <td> <?php echo $list->date; ?></td>
                                                        <td> <?php echo $list->depositTo; ?></td>
                                                        <td> <?php echo $list->user; ?></td>
                                                        <td> <?php echo number_format( $list->total, 2, '.', ','); ?></td>
                                                        <td> <?php // echo $list->deposit_total; ?></td>
                                                        <td style="text-align: center;" class="text-blue text-right">
                                                            <a type="button" href="<?php echo base_url("Bank_con/SelectUpdate3")."/".$list->ID;?>"><i class="fa fa-hand-o-up "></i></a>
                                                            <a type="button" href="<?php // echo base_url('Bank_con/selectUpdate').'/'.$list->ID; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div> End Proforma Invoice Table-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--                    </div>-->
                </div>
                <script>

//                    $('#trans_tab').click(function () {
//                        $('#trans_panel').attr('style','');
//                        $('#cus_panel').attr('style','display:none;');
//
//                        $('#snapshot_panel').attr('style','display:none;');
//                        $('#back').attr('style','display:none;');
//
//                    });
//                    $('#cus_tab').click(function () {
//                        $('#cus_panel').attr('style','');
//                        $('#trans_panel').attr('style','display:none;');
//                    });
                    $(document).ready(function(){
                        $('#my_data_table7').DataTable();
                    });
                    $(document).ready(function(){
                        //below code will hide pagination and other some parts from data table
                        $('.dataTables_filterinput[type="search"]').css(
                            {'width':'350px !important','display':'inline-block'}

                        );
                        $('#my_data_table_cus_length').addClass('hide');
                        $('#my_data_table_cus_info').addClass('hide');
                        $('#my_data_table_cus_paginate').addClass('hide');
                        $('#my_data_table_cus_filter').attr('style','margin-left: -122px');
                        $('#my_data_table7_filter').attr('style','margin-left: 90px');
                        $('#my_data_table1_filter').attr('style','margin-left: 90px');
                        $('#my_data_table11_filter').attr('style','margin-left: 90px');
                        $('#my_data_table2_filter').attr('style','margin-left: 90px');
                        $('#my_data_table_filter').attr('style','margin-left: 90px');
                        $('#my_data_table3_filter').attr('style','margin-left: 90px');
                        $('#my_data_table4_filter').attr('style','margin-left: 90px');
                        $('#my_data_table5_filter').attr('style','margin-left: 90px');
                        $('#my_data_table6_filter').attr('style','margin-left: 90px');
//                        $('#form-control input-sm').attr('style','margin-left: -70px');

                    });

                    function show_detail(id) {

                        var cus_code_tbl = document.getElementById('cus_code'+id).innerHTML;
                        var cus_name_tbl = document.getElementById('cus_name'+id).value;
                        var com_name_tbl =document.getElementById('com_name'+id).innerHTML;
                        var cus_add_tbl =document.getElementById('cus_add'+id).innerHTML;
                        var con_person_tbl =document.getElementById('con_person'+id).innerHTML;
                        var cus_phone_tbl =document.getElementById('cus_phone'+id).innerHTML;
                        var cus_fax_tbl =document.getElementById('cus_fax'+id).innerHTML;
                        var cus_email_tbl =document.getElementById('cus_email'+id).innerHTML;
                        var cus_no_tbl =document.getElementById('cus_id'+id).innerHTML;

                        document.getElementById('code').innerHTML = cus_code_tbl;
                        document.getElementById('com_name').innerHTML = com_name_tbl;
                        document.getElementById('addr').innerHTML = cus_add_tbl;
                        document.getElementById('con_person').innerHTML = con_person_tbl;
                        document.getElementById('phone').innerHTML = cus_phone_tbl;
                        document.getElementById('fax').innerHTML = cus_fax_tbl;
                        document.getElementById('email').innerHTML = cus_email_tbl;

                        document.getElementById('cus_no').value = cus_no_tbl;
                        document.getElementById('cus_name').value = cus_name_tbl;
//                        showjob(cus_name_tbl);
                        showjb();showEsti();showProIn();showIn();showCashIn();showSVAT();showSalere();showDis();showCusPay();

                    }
                    function goEdit() {
                        var cus_id = document.getElementById('cus_no').value;

                        cus_id =cus_id.replace(/\s/g, '');
//                        document.getElementById('edit_cus');
                        $('#edit_cus').attr('href','<?PHP echo base_url();?>Customer_list_control/selectUpdate/'+cus_id);
                    }

                    function show_tab(tab) {

                        $('.nav-pills a[href="#' + tab + '"]').tab('show');
//                        $('#'+tab)._toggleAttr('style');
                        if (tab=='job_order'){

                            $('#'+tab).attr('style','');
                            $('#estimate').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='estimate'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='proforma_invoice'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#estimate').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='invoice'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#estimate').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='cash_invoice'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#estimate').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='svat_invoice'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#estimate').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='sales_return'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#estimate').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='dispatch_note'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#estimate').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#customerPay').attr('style','display:none;');
                        }
                        else if (tab=='customerPay'){
                            $('#'+tab).attr('style','');
                            $('#job_order').attr('style','display:none;');
                            $('#estimate').attr('style','display:none;');
                            $('#proforma_invoice').attr('style','display:none;');
                            $('#invoice').attr('style','display:none;');
                            $('#cash_invoice').attr('style','display:none;');
                            $('#svat_invoice').attr('style','display:none;');
                            $('#sales_return').attr('style','display:none;');
                            $('#dispatch_note').attr('style','display:none;');
                        }
                    }
                    //get the customer specific details using ajax into clicked table

                    function showCusPay() {

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_customerPayment');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';

                                if(data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusname + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/Customer_payment_control/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#customerPay1_body').empty();
                                    $('#customerPay1_body').html(str);
                                }else {

                                    str="<tr>No data available in table</tr>";
                                    $('#customerPay1_body').empty();
                                }
                            }
                        });
                    };

                    function showjb() {

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_JobOrder');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';
                                if (data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/job_order_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#JBOrder1_body').empty();
                                    $('#JBOrder1_body').html(str);
                                }else {

                                    str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
                                    $('#JBOrder1_body').empty();
                                }
                            }
                        });
                    };

                    function showIn() {

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_Incoice');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';

                                if(data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Invoice_control/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#Invoice1_body').empty();
                                    $('#Invoice1_body').html(str);
                                }
                                else {

                                    str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
                                    $('#Invoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showEsti() {

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id =cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_Estimate');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';
                                if(data!='NV') {

                                    if(data!='NV') {
                                        var json_data = JSON.parse(data);

                                        for (var i = 0; i < json_data.length; i++) {
                                            str += "<tr>" +
                                                "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                                "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                                "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                                "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/Estimate_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                                "</tr>";



                                        }
                                        $('#Estimate1_body').empty();
                                        $('#Estimate1_body').html(str);
                                    }else {

                                        str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
                                        $('#Estimate1_body').empty();
                                    }
                                }
                            }
                        });
                    };

                    function showProIn() {

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id =cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_ProformaInvoice');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';
                                if(data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/proforma_invoice_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#ProformaInvoice1_body').empty();
                                    $('#ProformaInvoice1_body').html(str);
                                }
                                else {

                                    str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
                                    $('#ProformaInvoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showCashIn() {

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id =cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_CashInvoice');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';
                                if(data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/Cash_invoice_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#CashInvoice1_body').empty();
                                    $('#CashInvoice1_body').html(str);
                                }
                                else {

                                    str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
                                    $('#CashInvoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showSVAT() {

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id =cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_svatIncoice');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';
                                if(data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Svat_invoice/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";



                                    }
                                    $('#SVATInvoice1_body').empty();
                                    $('#SVATInvoice1_body').html(str);
                                }
                                else {

                                    str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
                                    $('#SVATInvoice1_body').empty();
                                }
                            }
                        });
                    };

                    function showSalere() {

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id =cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_SalesReturn');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';
                                if(data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center; class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/Sales_return_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                                            "</tr>";
                                    }
                                    $('#SalesReturn1_body').empty();
                                    $('#SalesReturn1_body').html(str);
                                }
                                else {

                                    str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
                                    $('#SalesReturn1_body').empty();
                                }
                            }
                        });
                    };

                    function showDis() {

                        var cus_id = document.getElementById('cus_no').value;
                        cus_id =cus_id.replace(/\s/g, '');

                        var cus_name = document.getElementById('cus_name').value;
//                        cus_name =cus_name.replace(/\s/g, '');

//                        alert(cus_name);
                        $.ajax({
                            url:'<?php echo base_url('Customer_center_con/loadAll_DispatchNote');?>',
                            type:'POST',
                            data: {
                                cus_name:cus_name
                            },
                            success: function (data) {
//                                alert(data);
                                var str='';
                                if(data!='NV') {
                                    var json_data = JSON.parse(data);

                                    for (var i = 0; i < json_data.length; i++) {
                                        str += "<tr>" +
                                            "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                                            "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
//                                            "<td>" + json_data[i].cusName + "</td>" +
                                            "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                                            "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/dispatch_note_controll/selectUpdate/"+json_data[i].id+"'></a></td>" +
                                            "</tr>";
                                    }
                                    $('#DispatchNote1_body').empty();
                                    $('#DispatchNote1_body').html(str);
                                }
                                else {

                                    str="<tr></tr>";
//                                    $('#JBOrder1_body').html(str);
//                                    alert('hiii');
                                    $('#DispatchNote1_body').empty();
                                }
                            }
                        });
                    };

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

//        $("#customer2").val()=$('#customerName').val();
                        document.getElementById('customer2').value = $('#customerName').val();

                        var from_date =$("#from").val();
                        var to_date =$("#to").val();
                        var cus_name =$("#customer2").val();
//        alert(cus_name);

                        document.getElementById("newurl").src="<?PHP echo base_url();?>Snapshot_con/iframe_snap_1?from"+encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
                        document.getElementById("newurl2").src="<?PHP echo base_url();?>Customer_center_con/iframe_snap_sales?from"+encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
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
