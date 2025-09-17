<?php 
	/* ***********
	*
	* redesigned by MHP 2021/03
	*
	************* */
?>

<script>

    window.onload = function () {
        enable_or_dissable_ChequeDate();

        <?php if($bank_reconciled!=0){ ?>
            // $('#Purches_requsisition').find('input, textarea, button, select').attr('disabled','disabled');
            $('#Purches_requsisition').find('input, textarea, button, select').not('#up_id').attr('disabled','disabled');
        <?php } ?>

    }

</script>

<!--server-->
<style>
    .the-legend {
        border-style: none;
        border-width: 0;
        font-size: 14px;
        line-height: 20px;
        margin-bottom: 0;
    }
    .the-fieldset {
        border: 2px groove threedface #444;
        -webkit-box-shadow:  0px 0px 0px 0px #000;
        box-shadow:  0px 0px 0px 0px #000;
    }
    input[type='number'] {
    -moz-appearance:textfield;
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
    }
    .{
        font-size: 14px !important;
    }
</style>

<!-- MHP -->
<style>

    .popover-title {
        background: #05056b; 
        font-size: 18px;
        text-align: center;
        color: white;
    }
    .alertBtn{
        padding:5px 25px 5px 25px;
    }
    #aa{
        background-color: pink;
        width: 100px;
        margin-left: 0px;
        color: black;
        text-align: left;
        font-weight: bold;
        padding: 4px;
        /*text-transform: uppercase;*/
        font-family: Verdana, Arial, Helvetica, sans-serif;
        font-size: xx-small;
    }
    #space{
        width:3px;
    }
    .hidden{
        display:none;
    }
    .show{
        visibility: visible;
    }
    .right-align{
        text-align: right;
    }
    .content-header{
        padding : 0 15px;
    }

    .content-header .heading , .content-header .master-list-buttons{
        margin : 0px;
        padding: 0px;
    }
    .content-header .heading h1{
        font-size : 24px;
        margin : 0;
        padding-top: 15px;
    }
    .content-header .master-form-buttons{
        padding-right : 0px;
    }

    .content-header .master-form-buttons label{
        height : auto;
        margin : 10px 3px 10px 0;
    }
    .content-header .master-form-buttons label.last{
        height : auto;
        margin : 10px 0px 10px 0;
    }

    .content .box{
        padding : 20px 20px;
        margin : 0;
    }
    .card-left{padding-right:10px;}
    .card-right{padding-left:10px;}
    .content table thead{
        background-color: white;
    }
    .panel .panel-heading{
        font-weight: bold;
    }
    .form-group-sm{
        margin-bottom : 5px;
    }
    .form-group{
        margin-bottom : 15px;
    }
    textarea.form-control , textarea.form-control-sm{

        border: 1px solid #a1a1a1;
        outline: 0;

        font-size: 14px !important;
        padding : 5px 8px;
        border-radius : 4px !important;
    }
    .form-group-sm .form-control, .form-group .form-control, .form-control , .form-control-sm {

        border: 1px solid #a1a1a1;
        outline: 0;

        font-size: 14px !important;
        padding : 5px 8px;
        border-radius : 4px !important;
    }
    .form-group.last{
        margin-bottom : 6px;
    }
    label {
        display: inline-block;
        max-width: 100%;
        margin: 0;
        font-weight: 700;
    }
    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single{

        border: 1px solid #a1a1a1;
        outline: 0;

        padding:5px 8px;
        border: 1px solid #d2d6de;
        border-radius : 4px;
        height:30px;
    }
    .select2-selection__arrow{
        height:30px !important; 
    }
    .select2-container .select2-selection--single .select2-selection__rendered{
        padding-left : 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered{
        /* line-height: 28px; */
        
    }
    .select2-container{
        width : 100%!important;
    }
    .has-feedback label ~ .form-control-feedback {
        top: 20px;
    }
    .p-0{padding:0 !important;}
    .m-0{margin:0 !important;}
    .w-100{width:100% !important;}
    .margin-right{
        margin-right:5px !important;
    }

    .btn{
        border-radius : 4px;
    }
    .btn-toolbar>.btn{
		margin-left: 3px;
	}
    .master-form-buttons::after {
        content: "";
        display: block;
        clear: both;
    }
    table{
        margin-bottom : 10px;
    }
    table td {
        padding: 0.5px !important;
    }
    td{
        text-align : left;
    }
    th{
        text-align : center;
    }
    .btn-grid-delete {
        padding: 3px 7px;
    }
    .select2-container--default .select2-selection--single {
        border: 1px solid #a1a1a1;
        border-radius: 4px !important;
        outline: 0;
    }
    .well{
        padding :10px 10px !important;
    }
    .box-footer{
        /* display : flex; */
    }
    .col-sm-1,.col-sm-2,.col-sm-3,.col-sm-4,.col-sm-5,.col-sm-6,
    .col-sm-7,.col-sm-8,.col-sm-9,.col-sm-10,.col-sm-11{
        padding : 0 3px 0 0;
    }
</style>
<style>
    /* table input,table select,table .select2-selection__rendered, table .select2-selection.select2-selection--single{
        padding:1px !important;
        height : 25px !important;
    }
    table textarea{
        padding:1px !important;
        height : 25px !important; */
        /* make this style inline */
    /* }
    table .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: -1px !important;
    } */

    table input,table select,table .select2-selection__rendered, table .select2-selection.select2-selection--single{
        /* padding:1px !important; */
        height : 30px !important;
    }
    table textarea{
        /* padding:1px !important; */
        /* height : 25px !important; */
        /* make this style inline */
    }
    table .select2-container--default .select2-selection--single .select2-selection__arrow {
        /* top: -1px !important; */
    }

</style>

<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">

        <div class="col-sm-4 heading" style="padding-bottom:15px;">
            <h1>
                <i class="fa fa-briefcase"></i>
                Customer Payment
                <!--<small>it all starts here</small>-->
            </h1>
        </div>

        <div class="col-sm-12 p-0 master-form-buttons pull-right" style="width:auto !important;">

            <label class="pull-right" style="margin-top:15px;"> 

                <strong style="margin-right:0px;">

                    <span style="color:black;"> 
                        <i class="fa fa-user"></i> Saved User: &nbsp;
                    </span> 
                    <?php echo $jour1[0]->username;?>

                    <span style="color:black;padding-left:20px;"> 
                        <i class="fa fa-calendar"></i> Datetime: &nbsp;
                    </span> 
                    <?php echo $jour1[0]->datetime;;?>
                    
                </strong>

            </label>

            <a href="#" class="pull-right" style="margin:15px 20px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
            
        </div>
        
        <!--<h1>
            <i class="fa fa-plus"></i>
            Purchase Requisition.
            <small>it all starts here</small>
        </h1>-->

    </section>


    <!-- Main content -->
    <section class="content">

        <!--<div class="box">-->
        <?php
            $success_msg = $this->session->flashdata('success_msg');
            $error_msg = $this->session->flashdata('error_msg');
            if (empty($success_msg) && empty($error_msg) && false) {
            ?>
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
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

                    <br>
                </h5>
            </div>
            <?php
            }
        ?>

        <?PHP
            if($this->dateControlForm[15]->form == 'Customer Payment'){

                $backDate = $this->dateControlForm[15]->backDate;
                $forwardDate = $this->dateControlForm[15]->forwardDate;
                $isCheckckb = $this->dateControlForm[15]->isCheckckb;
            }else{

                $backDate =0;
                $forwardDate =0;
                $isCheckckb =0;
            }
        ?>


        <form id="Purches_requsisition" class="form-horizontal " action="<?php echo base_url('customer_controll/Customer_payment_control/submitForm'); ?>" method="post" onsubmit="return  checkValues();" >

            <!-- header card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">   

                <!-- row 1 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <!-- Received From -->
                    <div class="col-sm-3">
                        <div class="form-group-sm ">
                            <label for="receive_from" class=" ">Received From&nbsp; <span style="color:red;" >*</span></label>
                            <input type="text" class="form-control" readonly=""  value="<?php echo $jour1[0]->cusname; ?>"  name="receive_from" id="receive_from" >
                            <!--<div class="col-sm-8  ">-->
                            <!--                                <select name="receive_from"  id="receive_from" disabled class="form-control" onchange="getCustomerOtherDetails()" >
                            <option value="<?php //echo $jour1[0]->cusname; ?>"><?php //echo $jour1[0]->cusname; ?></option>    -->
                            <?php
                            //                                    foreach ($receivedFrom as $list) {
                            ?>
                            <!--<option data-cusid="<?php //echo $list->cusnum; ?>" value="<?php //echo $list->cusName; ?>"><?php //echo $list->cusName; ?></option>-->
                            <?php
                            //}
                            ?>
                            </select>
                            <?php echo form_error('receive_from'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    
                    <!-- Class -->
                    <div class="col-sm-3">
                        <div class="form-group-sm ">
                            <label for="class" class=" ">Class&nbsp;  </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="class"  id="class" class="form-control " style="width:100%">
                                <option value="<?php echo $jour1[0]->class; ?>"><?php echo $jour1[0]->class; ?></option>
                                <?PHP
                                foreach ($classList as $row) {
                                    ?>
                                    <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                    <?PHP
                                }
                                ?>
                            </select>
                            <?php echo form_error('class'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    
                    <!-- Site -->
                    <div class="col-sm-3">
                        <div class="form-group-sm ">
                            <label for="site" class=" ">Site&nbsp;  </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="site"  id="site" class="form-control " style="width:100%">
                                <option value="<?php echo $jour1[0]->site; ?>"><?php echo $jour1[0]->site; ?></option>
                                <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <!-- Customer Balance -->
                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="cus_balance"  class="  ">Customer Balance&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" readonly="" style="text-align:right" onfocus="this.blur()"  name="cus_balance" id="cus_balance" >
                            <?php echo form_error('cus_balance'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                </div>
                
                <input type="hidden" name="allsetoff" id="allsetoff" />
                <input type="hidden" value="<?php echo $up_id;?>" name="up_id" id="up_id"/>

                <!-- row 2 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <!-- Deposit To -->
                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="depositTo" class=" ">Deposit To&nbsp; <span style="color:red;" >*</span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="depositTo"  id="depositTo" class="form-control " required="" style="width:100%">
                                <option value="<?php echo $jour1[0]->depositto; ?>"><?php echo $jour1[0]->depositto; ?></option>
                                <?php
                                $rowCount = count($bankAcc);
                                for ($j = 0; $j < $rowCount; $j++) {
                                    ?>
                                    <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"><?php echo $bankAcc[$j]['text']; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('depositTo'); ?>
                            <!--</div>-->
                        </div>

                    </div>

                    <div class="col-sm-3">
                        <div class="w-100">

                            <!-- ex rate -->
                            <div class="col-sm-6">
                                <div class="form-group-sm">
                                    <label for="ex_rate" id="lbl_ex_rate" class=" ">EX.Rate&nbsp;  </label>
                                    <!--<div class="col-sm-8  ">-->
                                    <div class="input-group">
                                        <input type="text" class="form-control" readonly="" value="<?php echo $jour1[0]->ex_rate;?>"  style="text-align:right" name="ex_rate" id="ex_rate"  aria-describedby="sizing-addon1">
                                        <span class="input-group-addon" id="ex_rate_currency">LKR</span>
                                        <?php echo form_error('ex_rate'); ?>
                                    </div>
                                </div>
                                <br>
                            </div>

                            <!-- Amount -->
                            <div class="col-sm-6">
                                <div class="form-group-sm">
                                    <label for="amount" class=" ">Amount&nbsp; <span style="color:red;" >*</span> </label>
                                    <!--<div class="col-sm-8  ">-->
                                    <div class="input-group">
                                        <span class="input-group-addon" id="amount_currency"><?php echo $homeCurrency[0]->curanSymble; ?></span>
                                        <input type="text" class="form-control" readonly value="<?php echo number_format($jour1[0]->amount-$jour1[0]->total_discount,2); ?>"  style="text-align:right" name="amount" id="amount"  aria-describedby="sizing-addon1"  onkeypress="/*return isNumber(event)*/" onblur="setDecimalPointForInputFrilds('amount')" onchange="amount_relatedCalculations()">
                                    </div>
                                    <?php echo form_error('amount'); ?>
                                </div>
                            </div>



                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="w-100">
                        
                            <!-- Pmt.Method -->
                            <div class="col-sm-6">
                                <div class="form-group-sm ">
                                    <label for="pmt_methord" class=" ">Pmt.Method&nbsp;  </label>
                                    <!--<div class="col-sm-8  ">-->
                                    <select name="pmt_methord"  id="pmt_methord" class="form-control " >
                                        <!--<option value="--><?php //echo $jour1[0]->pmtmethod; ?><!--">--><?php //echo $jour1[0]->pmtmethod; ?><!--</option>-->
                                        <option value="Cheque"<?php if($jour1[0]->pmtmethod == 'Cheque') echo 'selected'; ?>>Cheque</option>
                                        <option value="Credit / Debit Card" <?php if($jour1[0]->pmtmethod == 'Credit / Debit Card') echo 'selected'; ?>>Credit / Debit Card</option>
                                        <option value="Cash" <?php if($jour1[0]->pmtmethod == 'Cash') echo 'selected'; ?>>Cash</option>
                                        <option value="Direct Bank Transfer" <?php if($jour1[0]->pmtmethod == 'Direct Bank Transfer') echo 'selected'; ?>>Direct Bank Transfer</option>

                                    </select>
                                    <?php echo form_error('pmt_methord'); ?>
                                    <!--</div>-->
                                </div>
                            </div>

                            <!-- Cheque/Card No -->
                            <div class="col-sm-6">
                                <div class="form-group-sm">
                                    <label for="cheque_or_card"  class="  ">Cheque/Card No&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align:right" name="cheque_or_card" id="cheque_or_card"  value="<?php echo $jour1[0]->cardno; ?>" maxlength="6">
                                    <?php echo form_error('qty'); ?>
                                    <!--</div>-->
                                </div> 
                            </div>
                        
                        </div>
                    </div>

                    <!-- cus pay no (Serial No) -->
                    <div class="col-sm-3">
                        <div class="form-group-sm ">
                            <label for="amount" class=" ">Cus Pay No&nbsp; <span style="color:red;" >*</span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <div class="input-group w-100">
                                <input type="text" class="form-control w-100"  readonly value="<?php echo $jour1[0]->serialNo; ?>" name="serialNo" required=""  id="serialNo" >
                            </div>
                            <?php echo form_error('serialNo'); ?>
                        </div>
                    </div>

                </div>

                <!-- row 3 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <!-- Memo -->
                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="memo" class=" ">Memo &nbsp;</label>
                            <!--<div class="col-sm-8 ">-->
                            <div class="">
                                <textarea class="form-control"  name="memo" id="memo" style="height:30px;"><?php echo $jour1[0]->memo; ?></textarea>
                            </div>
                            <?php echo form_error('memo'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="w-100">
                        
                            <!-- Receipt Number -->
                            <div class="col-sm-6">
                                <div class="form-group-sm">
                                    <label for="rnumber" class=" ">Receipt Number&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" value="<?php echo $jour1[0]->reciptNum; ?>"  name="rnumber" id="rnumber" placeholder="Receipt Number">
                                    <?php echo form_error('rnumber'); ?>
                                    <!--</div>-->
                                </div>
                            </div>

                            <!-- Rep -->
                            <div class="col-sm-6">
                                <div class="form-group-sm ">
                                    <label for="rep" class=" ">Rep&nbsp;  </label>
                                    <!--<div class="col-sm-8  ">-->
                                    <select name="rep"  id="rep" class="form-control " style="width:100%">
                                        <option value="<?php echo $jour1[0]->rep; ?>"><?php echo $jour1[0]->rep; ?></option>
                                        <?PHP
                                        foreach ($repList as $row) {
                                            ?>
                                            <option value="<?PHP echo $row->cusInitial ?>"><?PHP echo $row->cusInitial ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('rep'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                        
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="w-100">
                        
                            <!-- System ID -->
                            <div class="col-sm-6">
                                <div class="form-group-sm">
                                    <label for="sytemid" class=" "> System ID &nbsp;<span style="color:red;" ></span></label>
                                    <!--<div class="col-sm-8 ">-->
                                    <div class="">
                                        <input type="text" class="form-control" value="<?php echo $jour1[0]->paybillno; ?>"  readonly name="sytemid" id="sytemid" placeholder="">

                                    </div>
                                    <?php echo form_error('sytemid'); ?>
                                    <!--</div>-->
                                </div>
                            </div>

                            <!-- PD Cheque Date -->
                            <div class="col-sm-6">
                                <div class="form-group-sm ">
                                    <label for="report_date" class=" ">PD Cheque Date &nbsp;</label>
                                    <!--<div class="col-sm-8 ">-->
                                    <div class=" input-group">
                                        <input type="text" class="form-control date-picker2 required" value="<?php echo $jour1[0]->expdate1; ?>" data-date-format="yyyy-mm-dd"   name="report_date" id="report_date" placeholder="">
                                        <div class="input-group-addon">
                                            <!--<i class="fa fa-calendar"></i>-->
                                            <input type="checkbox" value="pdCheque"  name="pd_cheque" id="pd_cheque"  onclick="enable_or_dissable_ChequeDate()" <?php if( $jour1[0]->PD==1){echo "checked";} ?>>
                                        </div>
                                    </div>
                                    <?php echo form_error('report_date'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                        
                        </div>
                    </div>

                    <!-- date -->
                    <div class="col-sm-3">
                            <div class="form-group-sm ">
                            <label for="date" class=" "> Date &nbsp;<span style="color:red;" >*</span></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                                <input type="text" class="form-control date-picker required" value="<?php echo $jour1[0]->date; ?>" data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="" onchange="validateDate();validatepostingDate();">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                            <?php echo form_error('report_date'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                </div>

                

                

            </div>
            <!-- /header card -->

            <!-- grid card -->
			<div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">

                <div class=" panel panel-body well m-0">

                    <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">

                        <table id="my_data_table_CuustomerPayment" name="my_data_table_CuustomerPayment" class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;margin-bottom:10px;">

                            <thead style="background-color: white; " class="form-group-sm">
                                <tr>

                                    <th style="width:140px !important">Date</th>   
                                    <th style="width:165px !important">Type</th>   
                                    <th style="width:165px !important">Number</th>   
                                    <th style="width:150px !important">Amount</th>
                                    <th style="width:150px !important">Discount</th>
                                    <th style="width:150px !important">Payment</th>

                                </tr>
                            </thead>

                            <tbody>
                                <?php 
                                foreach($jour2 as $row){if($row->payment>0){?>
                                
                                <tr>
                                    <td style="padding:5px !important;text-align:center;" ><?php echo $row->date; ?></td>
                                    <td style="padding:5px !important;"><?php echo $row->type; ?></td>
                                    <td style="padding:5px !important;" ><?php echo $row->Invoice_number; ?><?php echo $row->wc_number; ?><?php echo $row->jurnal_number; ?></td>
                                    <td style="padding:5px !important;text-align:right;"><?php echo number_format($row->payment,2); ?></td>
                                    <td style="padding:5px !important;text-align:right;"><?php echo number_format($row->discount,2); ?></td>
                                    <td style="padding:5px !important;text-align:right;"><?php echo number_format($row->newpayment-$row->discount,2); ?></td>
                                    
                                </tr>
                                
                                    
                                <?php }}?>
                            </tbody>

                        </table>

                    </div>
                            
                </div>
                       
            </div>
            <!-- /grid card -->

            <!-- footer card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">

                <div class="row" style="padding: 0;">

                    <div class="col-sm-3">
                        <div class="form-group-sm col-sm-12">
                            <label for="tot_cr" id="lbl_tot_cr" class=" ">Total Credit&nbsp;  </label>
                            <!--<div class="col-sm-8  ">-->
                            <div class="input-group">
                                <input type="text" class="form-control" readonly=""  style="text-align:right" name="tot_cr" id="tot_cr"  value="<?php echo number_format($credit_amount,2);?>">
                            </div>
                        </div>
                    </div>
                            
                        
                    <!--<div class="col-sm-3"></div>-->
                        <!-- <div class="col-sm-6">
                        <div class="form-group-sm  form-horizontal">
                            <fieldset class=" well the-fieldset form-group-sm">
                                <legend class="the-legend">Amount for Select Invoice</legend>
                                <div class="col-sm-12 form-group ">
                                    <div class="form-group-sm col-sm-12">
                                    <label for="amount_due" class="col-sm-4 ">Amount Due&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" readonly="" name="amount_due" onfocus="this.blur()" id="amount_due" style="text-align: right" >
                                        <?php echo form_error('amount_due'); ?>
                                    </div>
                                    </div>                                    
                                </div>

                                <div class="col-sm-12 form-group ">
                                    <div class="form-group-sm col-sm-12">
                                    <label for="applid" class="col-sm-4 ">Applied&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" readonly="" onfocus="this.blur()" name="applid" id="applid" style="text-align: right" >
                                        <?php echo form_error('applid'); ?>
                                    </div>
                                    </div>                                    
                                </div>
                                <div class="col-sm-12 form-group ">
                                    <div class="form-group-sm col-sm-12">
                                    <label for="over_payment" class="col-sm-4 ">Over payment amount&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" readonly="" onfocus="this.blur()" name="over_payment" id="over_payment" style="text-align: right" >
                                        <?php echo form_error('over_payment'); ?>
                                    </div>
                                    </div>                                    
                                </div>
                            </fieldset>
                        </div>
                    </div>-->

                    <!--=========End Table footer============-->
                        <!--                <div class="" >
                                            <div class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">
                                                <div class="col-sm-8 btn-toolbar  " >                            
                                                    <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                        
                        <?php // if ($savePremision) { ?>
                                                    <button type="button" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>
                                                    <button type="submit" value="sv_c" name="save_close" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & Closed</button>
                                                    <button type="submit"  value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>
                        <?php // } else {
                        ?>
                                                    <button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>
                        <?php // }
                        ?>
                                                </div>
                                            </div>
                    </div>-->

                    <div class="col-sm-9">

                        <div class="box-footer p-0" >

                            <div class="col-sm-12 btn-toolbar" style="padding-top:15px;" >
                                <!--<div class="col-sm-6 btn-toolbar"></div>-->                      
                                <!-- <button type="button" onclick="getCustomerOtherDetails();" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>-->

                                <?php // if ($savePremision) { ?>
                                <?php if(!isset($rec)){$rec="";} if(($rec)<1){?>
                                    <button type="submit" value="update_print" onclick="document.getElementById('Purches_requsisition').target = ''"  id="update_print" name="update_print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i> Print</button>
                                
                                <button onclick="$('#approveModall').modal('show');" type="button"  value="delete" name="delete" class="btn btn-danger pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Delete</button>
                                <button type="submit" value="update" onclick="document.getElementById('Purches_requsisition').target = ''"  name="update" class="btn bg-purple pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Update</button>
                                <?php }else{echo "<span style='font-size:23px;border-top:1px solid rgba(255,0,0,0.8);border-bottom:1px solid rgba(255,0,0,0.8);color: rgba(255,0,0,0.8);'>CLEARED</span>";} ?>

                                <?php // } else {
                                ?>
                                <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                                <?php // }
                                ?>
                                <!--</div>-->
                                
                            </div>

                        </div>

                    </div>

                </div>

            </div>
            <!-- /footer card -->

        </form>



        <!--======================model Currency============================-->
        <div class="modal fade currencyModal " style="z-index: 100000" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="currencyModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content center ">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Currency List</h4>
                    </div>
                    <div class="modal-body">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="curr_" class="col-sm-4 ">Name &nbsp; <span style="color:red;" >*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="curr_name" id="curr_name" placeholder=" currency name">
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>


                            <div class="form-group">
                                <label for="curr_Symbols" class="col-sm-4 ">Symbols &nbsp; <span style="color:red;" >*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" maxlength="3" name="curr_symbols" id="curr_Symbols" placeholder=" symbols">
                                    <?php echo form_error('curr_Symbols'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="curr_rate" class="col-sm-4 ">Rate &nbsp; <span style="color:red;" >*</span></label>
                                <div class="col-sm-8">
                                    <input type="number"   class="form-control" name="curr_rate" id="curr_rate" placeholder=" rate">
                                    <?php echo form_error('rate'); ?>
                                </div>
                            </div>




                            <div class="form-group">
                                <label for="desc" class="col-sm-4 ">
                                    Description &nbsp;
                                </label>
                                <div class="col-sm-8">
                                    <textarea id="curr_description" name="curr_description" class="form-control" placeholder="description"  ></textarea>
                                    <?php echo form_error('curr_description'); ?>
                                    <label for="currDetails" id="currDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>
                        </div>

                        <div class="flex-columns" >
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-12">
                                    <button type="button"  id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy "  onclick="saveAddCurrencyPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveClass" class="btn btn-success " data-dismiss="modal"  onclick="saveAddCurrencyPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!--======================model Main  FORM  Terms============================// form Terms window pop main form terms cmb add new func-->
        <div class="modal fade FrmtermsModal " tabindex="-1"  style="z-index: 100000"  data-backdrop="static" data-keyboard="false" id="FrmtermsModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content center ">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Terms</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="txtterms_frm" class="col-sm-3 ">Terms&nbsp;</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control" name="txtterms_frm" id="txtterms_frm" >    
                                <!--<label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>-->
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="txtNetDu_frm" class="col-sm-3 ">Net Due In&nbsp;</label>
                            <div class="col-sm-5">
                                <input type="text" class="form-control" name="txtNetDu_frm" id="txtNetDu_frm" >    
                            </div>
                            <label  class="col-sm-3">days</label> 

                        </div>
                        <div class="form-group">
                            <label for="txtDisc_prsnt_frm" class="col-sm-3 ">Discount Percentage is&nbsp;</label>
                            <div class="col-sm-5">
                                <input type="text" class="form-control" name="txtDisc_prsnt_frm" id="txtDisc_prsnt_frm" >    
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="txtDisc_paid_frm" class="col-sm-3 ">Discount if paid within&nbsp;</label>
                            <div class="col-sm-5">
                                <input type="text" class="form-control col-sm-8" name="txtDisc_paid_frm" id="txtDisc_paid_frm" >  
                                <label for="termsDetails_frm" id="termsDetails_frm" class="col-sm- ">&nbsp;</label>
                            </div>
                            <label  class="col-sm-3">days</label> 

                        </div>
                    </div>

                    <div class="flex-columns" >
                        <div class=" modal-footer">
                            <!--<div class="navbar-header">-->
                            <div class="col-sm-11">
                                <button type="button"  id="btnSaveterms_frm" name="btnSaveterms_frm" class="btn btn-info oredrBy "  onclick="saveTermsPopup_frm()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button"  id="btnSaveterms_frm" name="btnSaveterms_frm" class="btn btn-success " data-dismiss="modal"  onclick="saveTermsPopup_frm()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <!--                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--======================model  Terms============================// this Terms window pop up when user click vender add new vender list window inside terms-->
        <div class="modal fade termsModal " tabindex="-1"  style="z-index: 100000"  data-backdrop="static" data-keyboard="false" id="termsModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content center ">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Terms</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="txtterms" class="col-sm-3 ">Terms&nbsp;</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control" name="txtterms" id="txtterms" >    
                                <!--<label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>-->
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="txtNetDu" class="col-sm-3 ">Net Due In&nbsp;</label>
                            <div class="col-sm-5">
                                <input type="text" class="form-control" name="txtNetDu" id="txtNetDu" >    
                            </div>
                            <label  class="col-sm-3">days</label> 

                        </div>
                        <div class="form-group">
                            <label for="txtDisc_prsnt" class="col-sm-3 ">Discount Percentage is&nbsp;</label>
                            <div class="col-sm-5">
                                <input type="text" class="form-control" name="txtDisc_prsnt" id="txtDisc_prsnt" >    
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="txtDisc_paid" class="col-sm-3 ">Discount if paid within&nbsp;</label>
                            <div class="col-sm-5">
                                <input type="text" class="form-control col-sm-8" name="txtDisc_paid" id="txtDisc_paid" >  
                                <label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>
                            </div>
                            <label  class="col-sm-3">days</label> 

                        </div>
                    </div>

                    <div class="flex-columns" >
                        <div class=" modal-footer">
                            <!--<div class="navbar-header">-->
                            <div class="col-sm-11">
                                <button type="button"  id="btnSaveterms" name="btnSaveterms" class="btn btn-info oredrBy "  onclick="saveTermsPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button"  id="btnSaveterms" name="btnSaveterms" class="btn btn-success " data-dismiss="modal"  onclick="saveTermsPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <!--                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--======================model Vender List============================-->
        <div class="modal fade venderModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="venderModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content center ">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Vender List</h4>
                    </div>
                    <div class="modal-body">
                        <!-- Start=============================  -->
                        <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#addressInfo">Address Info</a></li>
                            <li><a data-toggle="tab" href="#additionalInfo">Additional Info</a></li>

                        </ul>
                        <br>
                        <div class="box-body tab-content">
                            <div id="addressInfo" class="col-sm-12 tab-pane fade in active">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="customer_mod_txt" class="col-sm-4 ">Vender&nbsp;<span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="customer_mod_txt" id="customer_mod_txt" onblur="isVenderExist()"  placeholder=" name">
                                            <?php echo form_error('customer_mod_txt'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="code_md_txt" class="col-sm-4 ">Code &nbsp;  </label>
                                        <div class="col-sm-8">
                                            <input type="text"  class="form-control" name="code_md_txt" id="code_md_txt" placeholder=" code">
                                            <?php echo form_error('code'); ?>
                                            <!--value="<?php // echo set_value('code_md_txt');                                                                                                                                                                                                                                                                                                                               ?>"-->
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="companyName_md_txt" class="col-sm-4 ">Company Name&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="companyName_md_txt" id="companyName_md_txt" placeholder=" company name">
                                            <?php echo form_error('companyName_md_txt'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="currency_md_txt" class="col-sm-4 ">Currency &nbsp;</label>
                                        <div class="col-sm-8">                                                
                                            <select name="currency_md_txt"  id="currency_md_txt" class="form-control" onchange="addCurrency()">
                                                <option></option> 
                                                <option>Add New</option>  
                                                <?php
                                                foreach ($currency as $row) {
                                                    ?>

                                                    <option value="<?php echo $row->curanSymble; ?>"><?php echo $row->curanSymble; ?></option>                                            

                                                    <?php
                                                }
                                                ?> 
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="contact_md_txt" class="col-sm-4 ">Contact&nbsp;<span style="color:red;" >*</span> </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="contact_md_txt" id="contact_md_txt" >
                                            <?php echo form_error('contact'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="k" id="f" class="col-sm-4 ">&nbsp;</label>
                                        <div class="col-sm-8 ">
                                            <label for="lblVenderListDetails" id="lblVenderListDetails" class="col-sm- ">&nbsp;</label>
                                        </div>
                                    </div>
                                </div><!--Ene one solumn display-->

                                <div class="col-sm-6">

                                    <div class="form-group">
                                        <label for="phone_md_txt" class="col-sm-3 ">Phone&nbsp;<span style="color:red;">*</span> </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="phone_md_txt" id="phone_md_txt" placeholder=" phone">
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="Fac_md_txt" class="col-sm-3 ">Fax &nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="Fac_md_txt" id="Fac_md_txt" placeholder=" fax">
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="Email_md_txt" class="col-sm-3 ">Email&nbsp;<span style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="email" class="form-control" name="Email_md_txt" id="Email_md_txt" placeholder=" email" onblur="checkEmail()">
                                            <?php echo form_error('Email_md_txt'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="address_mdtxt" class="col-sm-3 ">
                                            Address &nbsp;
                                        </label>
                                        <div class="col-sm-8">
                                            <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address"  ></textarea>
                                            <?php echo form_error('address'); ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div id="additionalInfo" class="tab-pane fade in">
                                <div class="col-sm-12">
                                    <div class="col-sm-6 ">
                                        <div class="form-group">
                                            <label for="mod_terms" class="col-sm-4 ">Terms&nbsp;</label>
                                            <div class="col-sm-8">
                                                <select name="mod_terms"  id="mod_terms" class="form-control" onchange="addTerms_mod()">
                                                    <option></option> 

                                                    <option > </option >
                                                    <option >Add New</option>  
                                                    <?php
                                                    foreach ($terms as $row) {
                                                        ?>

                                                        <option value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>                                            

                                                        <?php
                                                    }
                                                    ?> 
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 ">

                                        <div class="form-group">
                                            <label for="vat_no" class="col-sm-3 ">VAT No &nbsp;  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" style="text-align: right" name="vat_no" id="vat_no" placeholder=" vat no">
                                                <?php echo form_error('code'); ?>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="sat_no" class="col-sm-3 ">SVAT No&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" style="text-align: right" name="sat_no" id="sat_no" placeholder=" sat no">
                                                <?php echo form_error('sat_no'); ?>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="crid_lim" class="col-sm-3 ">Credit Limit &nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" style="text-align: right" name="crid_lim" id="crid_lim" placeholder="" onblur="convertDecimalPoint()">
                                                <?php echo form_error('crid_lim'); ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="flex-columns" >
                        <div class=" modal-footer">
                            <!--<div class="navbar-header">-->
                            <div class="col-sm-11">
                                <button type="button"  id="btnSaveVender" name="btnSaveVender" class="btn btn-info oredrBy "  onclick="saveVenderPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button"  id="btnSaveVender" class="btn btn-success " data-dismiss="modal"  onclick="saveVenderPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <!--                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


                
        <input type="hidden"   class="form-control"  name="rowCount" id="rowCount" >   
        <input type="hidden" value=""  class="form-control"  name="tblRWcount" id="tblRWcount" >   
        <input type="hidden" value=""  class="form-control"  name="currency" id="currency" >   
        <input type="hidden" value=""  class="form-control"  name="cusID" id="cusID" >   
        <input type="hidden" value="<?php echo $homeCurrency[0]->curanSymble; ?>"  class="form-control"  name="home_currency" id="home_currency" >   
        <!--</div>-->
        <!-- </form>   -->
        <!--</div>-->


        <script>
            var lastclickedcheckbox=-1;
            $(document).ready(function(){
            //                    alert(lastclickedcheckbox);
                $("input, textarea, select").click(
                        function(){
                            $(this).siblings('.validation_errors').remove('');
                            $(this).parent().siblings('.validation_errors').remove('');
                        }
                );
            });
            
            function isNumber(evt) {
                evt = (evt) ? evt : window.event;
                var charCode = (evt.which) ? evt.which : evt.keyCode;
                if (charCode == 110 ) {
                //    to allow decimal
                    return true;
                }
                if (charCode > 31 && (charCode < 48 || charCode > 57) ) {
                    return false;
                }
                return true;
            }

            function getCustomerOtherDetails() {

                $('#cusID').val($('#receive_from').find('option:selected').data('cusid'));// this is Received From cmb data attribute data
                var user = document.getElementById('receive_from').value;
                $('#amount').val('0.00');
                $('#amount_due').val('0.00');
                $('#applid').val('0.00');
                $('#over_payment').val('0.00');
                $('#cus_balance').val('0.00');
                if (user != '') {
                    $.ajax({
                        url: '<?php echo base_url("customer_controll/Customer_payment_control/getUserOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "user": user,
                        },
                        success: function (data) {
                            if (data == 'resultEmpty') {
                            } else {
                                var json_value = JSON.parse(data);
                                var rate = accounting.formatNumber(json_value[0]['rate'], 2, ",");
                                document.getElementById('amount_currency').innerHTML = json_value[0]['carancy'];
                                document.getElementById('lbl_ex_rate').innerHTML = 'Ex.Rate 1 ' + json_value[0]['carancy'];
                                document.getElementById('currency').value = json_value[0]['carancy'];
                                $('#rep').val(json_value[0]['rep']);
                                $('#ex_rate').val(rate);
                            }
                        }
                    });
                //                        get_avail_balance(user);
                    loadInvoice(user);
                } else {
                    $('#my_data_table_CuustomerPayment').html('');
                }
            }

            function get_avail_balance(user) {
                lastclickedcheckbox=-1;
                var totalAmount = 0;
                    var table_data="";
                document.getElementById("setcredittable").innerHTML="";
                    var ld=1;
                $.ajax({
                    url: '<?php echo base_url("customer_controll/Customer_payment_control/get_available_balance"); ?>',
                    type: 'POST',
                    data: {
                        "user": user,
                    },
                    success: function (data) {
                        
                        if (data == 'available_balanceEmpty') {
                            document.getElementById('lblavailableBlance').innerHTML = '0.00';
                        } else {
                            var json_value = JSON.parse(data);
                            totalAmount=0;
                            for (var j = 0; j < json_value.length; j++) {
                                totalAmount += parseFloat(json_value[j]['Total_Amount']);
                            }
                            
                            
                            totalAmount=0;
                            for (var j = 0; j < json_value.length; j++) {
                                totalAmount += parseFloat(json_value[j]['Total_Amount']);
                                if(json_value[j]['status']=="CusPay"){json_value[j]['status']="Payment";}
                                if(json_value[j]['status']=="SalesReturn"){json_value[j]['status']="Sales Return";}
                                if(json_value[j]['status']=="jurnal"){json_value[j]['status']="Journal";}
                                if(json_value[j]['status']=="Deposite"){json_value[j]['status']="Deposit";}
                        //                                    if(json_value[j]['status']=="CusPay"){json_value[j]['status']="Payment";}
                                
                                if(ld==1){document.getElementById("setcredittable").innerHTML+="<tr><td><input type='checkbox' name='chk_st"+j+"' id='chk_st"+j+"' onclick='setoffcr("+j+");' /></td><td style='text-align:center;'><input type='hidden' name='setoffdate"+j+"' value='"+json_value[j]['Date']+"'/>"+json_value[j]['Date']+"</td><td style='text-align:center;'><input type='hidden' name='setoffserial"+j+"' id='setoffserial"+j+"' value='"+json_value[j]['SerialNo']+"'/>"+json_value[j]['SerialNo']+"</td><td style='text-align:center;'><input type='hidden' id='setoffstatus"+j+"' name='setoffstatus"+j+"' value='"+json_value[j]['status']+"'/>"+json_value[j]['status']+"</td><td style='text-align:right;'><input type='hidden' name='setofftotal"+j+"' value='"+json_value[j]['Total_Amount']+"'/>"+accounting.formatNumber(json_value[j]['Full_Amount'], 2, ",")+"</td><td  style='text-align:right;'  ><input type='hidden' name='setoffbalance"+j+"'  id='setoffbalance"+j+"' value='"+json_value[j]['Total_Amount']+"'/><span id='newpaysclbl"+j+"'>"+accounting.formatNumber(json_value[j]['Total_Amount'], 2, ",")+"</span></td><td><input type='text' max='"+ json_value[j]['Total_Amount'] +"' class='form-control' id='newpaysc"+j+"' style='text-align:right;' onblur='toNumberFormat(this,this.value);' /></td></tr>";}

                        //                                     alert(table_data);
                            }
                            
                            document.getElementById("setcredittable").innerHTML+="<input type='hidden' name='numFields' id='numFields' value='"+json_value.length+"'/>";
                            
                            customerBalance=customerBalance-totalAmount;
                                $('#cus_balance').val(accounting.formatNumber(customerBalance, 2, ","));
                            document.getElementById('lblavailableBlance').innerHTML = accounting.formatNumber(totalAmount, 2, ",");
                        }
                    }
                });
                
                //                     if(table_data!=""){document.getElementById("setcredittable").innerHTML=table_data;}
                //                     alert(table_data);
            }
                            function Create2DArray(rows) {
            var arr = [];

            for (var i=0;i<rows;i++) {
                arr[i] = [];
            }

            return arr;
            }

            function setOff(){
            if(lastclickedcheckbox>-1){
            var tblSize = $('#setcrtable tbody tr').length;
            // alert(tblSize);
            var val2    =   parseFloat(document.getElementById("crinuse_txt"+lastclickedcheckbox).value.replace(",",""));
            if(isNaN(val2)){val2=0;}
            var totalam=0;
            totalam=totalam+val2;
            var dueAmt    =   parseFloat(document.getElementById("amtDue_txt"+lastclickedcheckbox).value.replace(",",""));
                                for (var i = 0; i < tblSize; i++) {
                                    if (document.getElementById('chk_st' + i).checked) {
                                        
                                        var val1    =   parseFloat(document.getElementById("newpaysc"+i).value.replace(",",""));
                                
            //                   
                                
                                var val3    =   parseFloat(document.getElementById("newpaysclbl"+i).innerHTML.replace(",",""));
                                                    
                                if(isNaN(val1)){val1=0;}
                                
                                if(isNaN(val3)){val3=0;}
                                
                                if(val1>val3){
                                
                                val1=val3;
                                document.getElementById("newpaysc"+i).value=accounting.formatNumber((val1), 2, ",");
                                document.getElementById("setoffbalance"+i).value=accounting.formatNumber((val1), 2, ",");
                                
                                    
                                }
            //                    alert(val1+"  _"+val2+"")
                                totalam=totalam+val1;    
                                if(totalam>dueAmt){ 
                            var dif=totalam-dueAmt;
                            val1=val1-dif;
                            totalam=totalam-dif;     
                            }else{
                                
                            }
                                document.getElementById("newpaysclbl"+i).innerHTML=accounting.formatNumber((val3-val1),2,",");           
                                document.getElementById("setoffbalance"+i).value=accounting.formatNumber((val3-val1),2,",");    
                                document.getElementById("allsetoff").value+=val1+"#%"+document.getElementById("setoffserial"+i).value+"#%"+document.getElementById("setoffstatus"+i).value+"#%"+document.getElementById("type_txt"+lastclickedcheckbox).value+"#%"+document.getElementById("number_txt"+lastclickedcheckbox).value+",";
                                        
                        }
                        
                        document.getElementById("newpaysc"+i).value=accounting.formatNumber((0), 2, ",");
                                    
                    }
                    document.getElementById("crinuse_txt"+lastclickedcheckbox).value=accounting.formatNumber((totalam), 2, ",");
                    
                    
                    amount_relatedCalculations();
                lastclickedcheckbox=-1;
            }else{
            //    $("#myModal2").modal("show");
                
                    }
            }

            //                var preval=[];
                            var preval  =Create2DArray(10);
                            var prevcost=[];
                            function setoffcr(id){
                                if(lastclickedcheckbox>-1){
                                    if (document.getElementById('chk_st' + id).checked) {
                                                document.getElementById("newpaysc"+id).value=accounting.formatNumber(document.getElementById("newpaysclbl"+id).innerHTML.replace(",",""), 2, ",");
                                            }else{
                                                document.getElementById("newpaysc"+id).value=accounting.formatNumber((0), 2, ",");
                                                
                        }
                                        }else{
            //                                document.getElementById('chk_st' + id).checked=false;
                                        }
            return;
            //                    alert(lastclickedcheckbox);
                                if(lastclickedcheckbox>-1){
                            if (document.getElementById('chk_st' + id).checked) {
                                //preval[id][id]="1";
            //                       alert(preval[id][id]);
            //                       alert(accounting.formatNumber(document.getElementById("newpaysclbl"+id).innerHTML.replace(",",""), 2, ","));
                            document.getElementById("newpaysc"+id).value=accounting.formatNumber(document.getElementById("newpaysclbl"+id).innerHTML.replace(",",""), 2, ",");
                                if(lastclickedcheckbox>-1){
            //                        alert(parseFloat(document.getElementById("newpaysc"+id).value.replace(",",""))+parseFloat(document.getElementById("crinuse_txt"+lastclickedcheckbox).value.replace(",","")));
                                
                                var val1    =   parseFloat(document.getElementById("newpaysc"+id).value.replace(",",""));
                                
                            
                                var val2    =   parseFloat(document.getElementById("crinuse_txt"+lastclickedcheckbox).value.replace(",",""));
                                var val3    =   parseFloat(document.getElementById("newpaysclbl"+id).innerHTML.replace(",",""));
                                                    
                                if(isNaN(val1)){val1=0;}
                                if(isNaN(val2)){val2=0;}
                                if(isNaN(val3)){val3=0;}
                                if(val1>val3){
                                
                                val1=val3;
                                document.getElementById("newpaysc"+id).value=accounting.formatNumber((val1), 2, ",");
                                    
                                    
                                }
                                
                            
            //                document.getElementById("crinuse_txt"+lastclickedcheckbox).value=accounting.formatNumber((val1+val2), 2, ",");
                    }       
            //        document.getElementById("newpaysclbl"+id).innerHTML=accounting.formatNumber((document.getElementById("newpaysclbl"+id).innerHTML-val1), 2, ",");;
                }else{
                    document.getElementById("newpaysc"+id).value=accounting.formatNumber((0), 2, ",");
                    
            //                            document.getElementById("crinuse_txt"+lastclickedcheckbox).value=accounting.formatNumber((document.getElementById("crinuse_txt"+lastclickedcheckbox).value.replace(",","")-document.getElementById("newpaysc"+id).value.replace(",","")),2,",");

                }
                                }       
                }
                    var customerBalance = 0;
                            function loadInvoice(user) {
                                customerBalance=0;

                                $("#my_data_table_CuustomerPayment tbody tr").remove();
                                var cusID = $('#cusID').val();
                            
                                $.ajax({
                                    url: '<?php echo base_url("customer_controll/Customer_payment_control/getInvoiceAccordingToCustomer"); ?>',
                                    type: 'POST',
                                    data: {
                                        "user": user,
                                        "cusID": cusID,
                                    },
                                    success: function (data) {  
                                        if (data != '') {

                                            $("#my_data_table_CuustomerPayment tbody tr").remove();
                                            if (data === 'does_Not_Have_Data') {
                                                $("#my_data_table_CuustomerPayment tbody tr").remove();
                                            } else {
                                                var json_value = JSON.parse(data);
                                                var arrLength = json_value.length;
            //                                    alert(json_value);
            //                                    console.log(json_value);
                                                var rowNum = 0;
                                                if (json_value != "undefined" && json_value != null && json_value.length > 0) {
                                                    for (var p = 0; p < arrLength; p++) {
            //                                            console.log(json_value);
                                                        if (json_value[p]['customer_Payment'][0] != null && json_value[p]['customer_Payment'][0] != '' && json_value[p]['customer_Payment'][0] != "undefined") {
                                                            
                                                            if (
                                                                    json_value[p]['customer_Payment'][0]['Amount'] == null 
                                                                    || json_value[p]['customer_Payment'][0]['Amount'] == '' 
                                                                    || json_value[p]['customer_Payment'][0]['Amount'] == 0
                                                                    || json_value[p]['customer_Payment'][0]['Due'] == null 
                                                                    || json_value[p]['customer_Payment'][0]['Due'] == '' 
                                                                    || json_value[p]['customer_Payment'][0]['Due'] == 0
                                                                    ) {
                                                                continue;
                                                            } else {
                                                                var Str = "<tr>" +
                                                                        "<td class='center' id='chk_td" + rowNum + "'><input type='checkbox' class='form-control-sm' name='chk_bx" + rowNum + "' id='chk_bx" + rowNum + "' onclick='calculatePayment2(" + rowNum +");' ></td>" +
                                                                        "<td  id='date_td" + rowNum + "'> <input type='text' readonly='true'onfocus='this.blur()' value='" + json_value[p]['customer_Payment'][0]['date'] + "' class='form-control-sm ' data-date-format='yyyy-mm-dd'  name='date_txt" + rowNum + "' id='date_txt" + rowNum + "' style='width: 100%;text-align: right;'  ></td>" +
                                                                        "<td  id='type_td" + rowNum + "'> <input type='text' readonly='true' onfocus='this.blur()' value='" + json_value[p]['customer_Payment'][0]['Type'] + "' class='form-control-sm ' data-date-format='yyyy-mm-dd'  name='type_txt" + rowNum + "' id='type_txt" + rowNum + "' style='width: 100%;text-align: right;'  ></td>" +
                                                                        "<td id='number_td" + rowNum + "'> <input type='text' readonly='' onfocus='this.blur()' value='" + json_value[p]['customer_Payment'][0]['serialNo'] + "' class='form-control-sm' name='number_txt" + rowNum + "' id='number_txt" + rowNum + "' style='width: 80px;text-align: right;'  ></td>" +
                                                                        "<td id='origAmt_td" + rowNum + "'> <input type='text' readonly='' onfocus='this.blur()' value='" + accounting.formatNumber(json_value[p]['customer_Payment'][0]['Amount'], 2, ",") + "' class='form-control-sm' name='origAmt_txt" + rowNum + "' id='origAmt_txt" + rowNum + "' style='width: 100%;text-align: right;'  ></td>" +
                                                                        "<td id='amtDue_td" + rowNum + "'> <input type='text' readonly='' onfocus='this.blur()' value='" + accounting.formatNumber(json_value[p]['customer_Payment'][0]['Due'], 2, ",") + "' class='form-control-sm' name='amtDue_txt" + rowNum + "' id='amtDue_txt" + rowNum + "' style='width: 100%;text-align: right;'  ></td>" +
                                                                        "<td id='crinuse_td" + rowNum + "'> <input type='text' readonly='' onfocus='this.blur()' class='form-control-sm' name='crinuse_txt" + rowNum + "' id='crinuse_txt" + rowNum + "' style='width: 80px;text-align: right;'  ></td>" +
                                                                        "<td id='newPayment_td" + rowNum + "'> <input type='text'  class='form-control-sm' name='newPayment_txt" + rowNum + "' id='newPayment_txt" + rowNum + "' style='width: 100%;text-align: right;' onkeypress='/*return isNumber(event)*/' onblur='cheak_amount_graterthan_newAmo(" + rowNum + ")' ></td>" +
                                                                        "</tr>";
                                                                $('#my_data_table_CuustomerPayment').append(Str);
                                                                customerBalance += parseFloat(json_value[p]['customer_Payment'][0]['Due']);
                                                                rowNum++;
                                                            }
                                                        } else {
                                                            continue;
                                                        }
                                                    }
            //                                        $('#cus_balance').val(accounting.formatNumber(customerBalance, 2, ","));
                                                    document.getElementById('tblRWcount').value = rowNum;
                                                } else {
                                                }
                                            }

                                        }
                                        get_avail_balance(user);
                                    }
                                });
                            }
                            
                            function toNumberFormat(id,val){
                            
                            id.value=accounting.formatNumber(val, 2, ",");
                            
                }
                            function setDecimalPointForInputFrilds(feildID) {
                                var number = document.getElementById(feildID).value;
                                if(number == ''){number = 0;}
                                document.getElementById(feildID).value = accounting.formatNumber(number, 2, ",");
                            }
                            function setGridDecimalPointForInputFrilds(feildID, rowID) {
                                var number = document.getElementById(feildID);
                                var decimalNo = accounting.formatNumber(number, 2, ",");
                                document.getElementById(feildID + rowID).value = decimalNo;
                            }
                            function enable_or_dissable_ChequeDate() {
                                if (document.getElementById('pd_cheque').checked) {
                                    document.getElementById("report_date").readOnly = false;
                                    $('#report_date').prop('disabled', false);
                                } else {
                                    document.getElementById("report_date").readOnly = true;
                                    $('#report_date').prop('disabled', true);
                                }
                            }

                            function amount_relatedCalculations() {
                                var begining_amount = 0;
                                var total_amount_due = 0;
                                var amountDue = 0;
                                var amount = 0;
                                var final_amount = 0;
                                var footerAmount_due = 0; // this variable get the amount of the if grid row cheakBox   cheak
                                var tblSize = $('#my_data_table_CuustomerPayment tbody tr').length;

                                amount = document.getElementById('amount').value;
                                amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                                begining_amount = amount;
                                
                                for (var i = 0; i < tblSize; i++) {
                                    document.getElementById('newPayment_txt' + i).value = accounting.formatNumber(0, 2, ",");
                                    $("#chk_bx" + i).prop("checked", false);
                                    // HAVE FUCTURE WORK
                                    $('#amount_due').val(accounting.formatNumber(0, 2, ","));
                                    $('#applid').val(accounting.formatNumber(0, 2, ","));
                                    $('#over_payment').val(accounting.formatNumber(0, 2, ","));
                                }

                                if (amount > 0) {
                                    for (var j = 0; j < tblSize; j++) {
                                        amountDue = document.getElementById('amtDue_txt' + j).value;
                                        amountDue = parseFloat(amountDue.replace(/[^0-9-.]/g, ''));
                                        var setofff = 0;
                                        setofff = document.getElementById('crinuse_txt' + j).value;
                                        setofff = parseFloat(setofff.replace(/[^0-9-.]/g, ''));
                                        
                                        amountDue =amountDue-setofff;
                                        if (amount <= amountDue) {
                                            total_amount_due += amountDue;
            //                                alert(amountDue);
            //                                alert(total_amount_due);

                                            document.getElementById('newPayment_txt' + j).value = accounting.formatNumber(amount, 2, ",");
                                            amount = 0;
                                            $("#chk_bx" + j).prop("checked", true);
                                            break;
                                        } else if (amount > amountDue) {
                                            total_amount_due += amountDue;
            //                                alert(amountDue);
            //                                alert(total_amount_due);
                                            amount = amount - amountDue;
                                            document.getElementById('newPayment_txt' + j).value = accounting.formatNumber(amountDue, 2, ",");
                                            $("#chk_bx" + j).prop("checked", true);
                                        }
                                    }
                                    $('#amount_due').val(accounting.formatNumber(total_amount_due, 2, ","));
                                    final_amount = begining_amount - amount;
                                    $('#applid').val(accounting.formatNumber(final_amount, 2, ","));
                                    $('#over_payment').val(accounting.formatNumber((amount), 2, ","));
                                } else {
            //                        for (var i = 0; i < tblSize; i++) {
            //                            document.getElementById('newPayment_txt' + i).value = accounting.formatNumber(0, 2, ",");
            //                            $("#chk_bx" + i).prop("checked", false);
            //                            // HAVE FUCTURE WORK
            //                            $('#amount_due').val(accounting.formatNumber(0, 2, ","));
            //                            $('#applid').val(accounting.formatNumber(0, 2, ","));
            //                            $('#over_payment').val(accounting.formatNumber(0, 2, ","));
            //                        }
                                }

                                return;

            //                    remainAmount = document.getElementById('amount').value; // first  i set total amount for remain value.
            //                    remainAmount = parseFloat(remainAmount.replace(/[^0-9-.]/g, ''));
                                remainAmount = amount;
                                if ($('#receive_from').val() != '') {
                                    $('#applid').val(accounting.formatNumber(amount, 2, ","));
                                    $('#over_payment').val('');
                                } else {
                                    $('#over_payment').val(accounting.formatNumber(amount, 2, ","));
                                    $('#applid').val('');
                                }
                                if (amount > 0) {
                                    if ($('#receive_from').val() != '') {
                                        for (var j = 0; j < tblSize; j++) {
                                            var amountDue = document.getElementById('amtDue_txt' + j).value;
                                            amountDue = parseFloat(amountDue.replace(/[^0-9-.]/g, ''));
                                            if (amount <= amountDue) {
                                                remainAmount = 0;
                                                amount = 0;
                                                document.getElementById('newPayment_txt' + j).value = accounting.formatNumber(amount, 2, ",");
                                                $("#chk_bx" + j).prop("checked", true);
                                                if ($("#chk_bx" + j).prop("checked", true)) {
                                                    footerAmount_due += amountDue;
                                                    $('#amount_due').val('0.00');
                                                }
                                                document.getElementById('over_payment').value = '0.00';
                                                CalculateTotal_dueAmount_if_Chkbox_Cheaked();
                                                break;
                                            } else if (amount > amountDue) {
                                                amount = amount - amountDue;
                                                document.getElementById('newPayment_txt' + j).value = accounting.formatNumber(amountDue, 2, ",");
                                                remainAmount = amount;
                                                $("#chk_bx" + j).prop("checked", true);
                                                if ($("#chk_bx" + j).prop("checked", true)) {
                                                    footerAmount_due += amountDue;
                                                }
                                                $('#amount_due').val(accounting.formatNumber(footerAmount_due, 2, ","));
                                                CalculateTotal_dueAmount_if_Chkbox_Cheaked();
                                            }
                                        }
                                        if (amount < amountDue) {
                                            remainAmount = amount;
                                            $('#over_payment').val(accounting.formatNumber(amount, 2, ","));
                                        } else {
                                            remainAmount = amount;
                                            $('#over_payment').val(accounting.formatNumber(amount, 2, ","));
                                        }
                                    }
                                }
                            }
                            function checkValues(){
                                if(validateDate()){
                                    
                                }else{
                                    return false;
                                }

                                // MHP 2022/05/24
                                if (validatepostingDate()) {

                                } else {
                                    return false;
                                }

                                var tblSize = $('#my_data_table_CuustomerPayment tbody tr').length;
                                var total = $('#amount').val();
                                total = parseFloat(total.replace(/[^0-9-.]/g, ''));
                                var total2=0;
                                for (var i = 0; i < tblSize; i++) {
            //                        if(!calculatePayment(i)){
            //                
            //                        return false;
            //                    }

                                if (document.getElementById('chk_bx' + i).checked) {
                                    var tot2=document.getElementById('newPayment_txt' + i).value;
                                    tot2 = parseFloat(tot2.replace(/[^0-9-.]/g, ''));
                                    total2=total2+tot2;
                                    
                        }
                                    
                    }
                    if(total2>total){ $("#chk_bx" + i).prop("checked", false);
                                        $("#myModal").modal('show');
            //                            alert('You have not enough balance to pay');
                                        return false;}
                                
                }
                            function calculatePayment(chk_rw_id) {

            //                    var total_amount_due = $('#amount_due').val();
            //
            //                    if (document.getElementById('chk_bx' + chk_rw_id).checked) {
            //                        alert('sdfgf');
            //
            //                    } else {
            //                        alert('no');
            //                    }


                                var applid = $('#applid').val();
                                applid = parseFloat(applid.replace(/[^0-9-.]/g, ''));
                                var footreAmountDue = $('#amount_due').val();
                                footreAmountDue = parseFloat(footreAmountDue.replace(/[^0-9-.]/g, ''));
                                var newPayment = $('#newPayment_txt' + chk_rw_id).val();
                                newPayment = parseFloat(newPayment.replace(/[^0-9-.]/g, ''));
            //                    alert('newPayment '+newPayment);
                                var amountDue = $('#amtDue_txt' + chk_rw_id).val();
                                amountDue = parseFloat(amountDue.replace(/[^0-9-.]/g, ''));
                                var over_payment = $('#over_payment').val();
                                over_payment = parseFloat(over_payment.replace(/[^0-9-.]/g, ''));
                                
                                
                                    
                                if (document.getElementById('chk_bx' + chk_rw_id).checked) {
                                    
                                    if( over_payment <= 0 ){
                                        $("#chk_bx" + chk_rw_id).prop("checked", false);
                                        $("#myModal").modal('show');
            //                            alert('You have not enough balance to pay');
                                        return false;
                                    }
                                    //add new payment
                                    if (amountDue <= over_payment) {
                                        
                                        document.getElementById('newPayment_txt' + chk_rw_id).value = accounting.formatNumber((amountDue), 2, ",");
                                        reset_footer_data();
            //                            alert('dff');
                                        return true;
                                        /*
                                        $('#newPayment_txt' + chk_rw_id).val(accounting.formatNumber(amountDue, 2, ","));
                                        over_payment = over_payment - amountDue;
                                        $('#over_payment').val(accounting.formatNumber(over_payment, 2, ","));
                                        var tooter_amountDue = footreAmountDue + amountDue;
                                        $('#amount_due').val(accounting.formatNumber(tooter_amountDue, 2, ","));
                                        $('#applid').val(accounting.formatNumber((applid + amountDue), 2, ","));
                            */
                                    } else {
            //                            if (over_payment > 0) {
                                            if (amountDue > over_payment) {
                                                
            //                                    document.getElementById('newPayment_txt' + chk_rw_id).value = accounting.formatNumber(over_payment, 2, ",");
            //                                    $("#chk_bx" + chk_rw_id).prop("checked", true);
            //                                    over_payment = 0;
            //                                    $('#over_payment').val(accounting.formatNumber(over_payment, 2, ","));
            //                                    alert('You can not apply an amount greater than the total payment plus any existing credits');
            //                                    $('#chk_bx' + chk_rw_id).attr('checked', false);

                                                $('#newPayment_txt' + chk_rw_id).val(accounting.formatNumber(over_payment, 2, ","));
                                                reset_footer_data();
                                                return true;
                                                /*
                                                var current_new_payment = over_payment;
                                                over_payment = over_payment - over_payment;
                                                $('#over_payment').val(accounting.formatNumber(over_payment, 2, ","));
                                                
                                                var tooter_amountDue = footreAmountDue + amountDue;
                                                $('#amount_due').val(accounting.formatNumber(tooter_amountDue, 2, ","));
                                                $('#applid').val(accounting.formatNumber((applid + current_new_payment), 2, ","));
                                                */
                                            
                                            }

            //                            }
                                    }
            //                        CalculateTotal_dueAmount_if_Chkbox_Cheaked();
                                } else {
                                    //if unchecked
            //                        alert('hi');
                                    if ($('#receive_from').val() != '') {
            //                            alert('newPayment ' + newPayment);
                                        var tooter_amountDue = footreAmountDue - amountDue;
                                        $('#amount_due').val(accounting.formatNumber(tooter_amountDue, 2, ","));
                                        var overPay = over_payment + newPayment;
            //                            alert('amountDue ' + amountDue);
                                        $('#over_payment').val(accounting.formatNumber(overPay, 2, ","));
            //                            alert('newPayment ' + newPayment);
                                        $('#applid').val(accounting.formatNumber((applid - newPayment), 2, ","));
                                        document.getElementById('newPayment_txt' + chk_rw_id).value = '0.00';
                                    }
            //                            amount_relatedCalculations();
            return true;
                                }
                            }
                            
                            
                            //
                            
                            
                            function calculatePayment2(chk_rw_id) {
                                lastclickedcheckbox=chk_rw_id;
            //                    alert(lastclickedcheckbox);
            //                    var total_amount_due = $('#amount_due').val();
            //
            //                    if (document.getElementById('chk_bx' + chk_rw_id).checked) {
            //                        alert('sdfgf');
            //
            //                    } else {
            //                        alert('no');
            //                    }


                                var applid = $('#applid').val();
                                applid = parseFloat(applid.replace(/[^0-9-.]/g, ''));
                                var footreAmountDue = $('#amount_due').val();
                                footreAmountDue = parseFloat(footreAmountDue.replace(/[^0-9-.]/g, ''));
                                var newPayment = $('#newPayment_txt' + chk_rw_id).val();
                                newPayment = parseFloat(newPayment.replace(/[^0-9-.]/g, ''));
            //                    alert('newPayment '+newPayment);
                                var amountDue = $('#amtDue_txt' + chk_rw_id).val();
                                amountDue = parseFloat(amountDue.replace(/[^0-9-.]/g, ''));
                                var over_payment = $('#over_payment').val();
                                over_payment = parseFloat(over_payment.replace(/[^0-9-.]/g, ''));
                                
                                
                                    
                                if (document.getElementById('chk_bx' + chk_rw_id).checked) {
                                    
                                    if( over_payment <= 0 ){
            //                            $("#chk_bx" + chk_rw_id).prop("checked", false);
            //                            $("#myModal").modal('show'); 
            ////                            alert('You have not enough balance to pay');
            //                            return;
                                    }
                                    //add new payment
                                    if (amountDue <= over_payment) {
                                        
                                        document.getElementById('newPayment_txt' + chk_rw_id).value = accounting.formatNumber((amountDue), 2, ",");
                                        reset_footer_data();
            //                            alert('dff');
                                        return;
                                        /*
                                        $('#newPayment_txt' + chk_rw_id).val(accounting.formatNumber(amountDue, 2, ","));
                                        over_payment = over_payment - amountDue;
                                        $('#over_payment').val(accounting.formatNumber(over_payment, 2, ","));
                                        var tooter_amountDue = footreAmountDue + amountDue;
                                        $('#amount_due').val(accounting.formatNumber(tooter_amountDue, 2, ","));
                                        $('#applid').val(accounting.formatNumber((applid + amountDue), 2, ","));
                            */
                                    } else {
            //                            if (over_payment > 0) {
                                            if (amountDue > over_payment) {
                                                
            //                                    document.getElementById('newPayment_txt' + chk_rw_id).value = accounting.formatNumber(over_payment, 2, ",");
            //                                    $("#chk_bx" + chk_rw_id).prop("checked", true);
            //                                    over_payment = 0;
            //                                    $('#over_payment').val(accounting.formatNumber(over_payment, 2, ","));
            //                                    alert('You can not apply an amount greater than the total payment plus any existing credits');
            //                                    $('#chk_bx' + chk_rw_id).attr('checked', false);

                                                $('#newPayment_txt' + chk_rw_id).val(accounting.formatNumber(over_payment, 2, ","));
                                                reset_footer_data();
                                                return;
                                                /*
                                                var current_new_payment = over_payment;
                                                over_payment = over_payment - over_payment;
                                                $('#over_payment').val(accounting.formatNumber(over_payment, 2, ","));
                                                
                                                var tooter_amountDue = footreAmountDue + amountDue;
                                                $('#amount_due').val(accounting.formatNumber(tooter_amountDue, 2, ","));
                                                $('#applid').val(accounting.formatNumber((applid + current_new_payment), 2, ","));
                                                */
                                            
                                            }

            //                            }
                                    }
            //                        CalculateTotal_dueAmount_if_Chkbox_Cheaked();
                                } else {
                                    //if unchecked
            //                        alert('hi');
                                    if ($('#receive_from').val() != '') {
            //                            alert('newPayment ' + newPayment);
                                        var tooter_amountDue = footreAmountDue - amountDue;
                                        $('#amount_due').val(accounting.formatNumber(tooter_amountDue, 2, ","));
                                        var overPay = over_payment + newPayment;
            //                            alert('amountDue ' + amountDue);
                                        $('#over_payment').val(accounting.formatNumber(overPay, 2, ","));
            //                            alert('newPayment ' + newPayment);
                                        $('#applid').val(accounting.formatNumber((applid - newPayment), 2, ","));
                                        document.getElementById('newPayment_txt' + chk_rw_id).value = '0.00';
                                    }
            //                            amount_relatedCalculations();
                                }
                            }
                            
                            
                            function cheak_amount_graterthan_newAmo(chk_rw_id) {
            //                    alert('sdfsf');
                                var cus_ented_Amount = $('#amount').val();
                                cus_ented_Amount = parseFloat(cus_ented_Amount.replace(/[^0-9-.]/g, ''));
                                
                                var amt_due = $('#amtDue_txt' + chk_rw_id).val();
                                amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
                                
                                var footreAmountDue = $('#amount_due').val();
                                footreAmountDue = parseFloat(footreAmountDue.replace(/[^0-9-.]/g, ''));
                                var current_over_payment = $('#over_payment').val();
                                current_over_payment = parseFloat(current_over_payment.replace(/[^0-9-.]/g, ''));
                                var applid = $('#applid').val();
                                applid = parseFloat(applid.replace(/[^0-9-.]/g, ''));
                                
                                var number = document.getElementById('newPayment_txt' + chk_rw_id).value;
                                number = parseFloat(number.replace(/[^0-9-.]/g, ''));
            //                    alert(number);
                                
                                if(isNaN(number)) {
                                    // if empty
                                    $("#chk_bx" + chk_rw_id).prop("checked", false);
            //                        alert ("here");
                                    document.getElementById('newPayment_txt' + chk_rw_id).value = 0.00;
            //return; 
                                    reset_footer_data();
                                    return;
            //                        alert ("after return");
                                }
                                if (amt_due != '') {
                                    //get REAL over_payment
                                    var real_over_payment = get_real_over_payment(chk_rw_id);
                                    if (number > real_over_payment) {  //DO TOMORROW
            //                        if (number > current_over_payment) {
                                        
                                        $("#chk_bx" + chk_rw_id).prop("checked", false);
                                        document.getElementById('newPayment_txt' + chk_rw_id).value = 0.00;
                                        reset_footer_data();

            //                            footreAmountDue = footreAmountDue - amt_due;
            //                            $('#amount_due').val(accounting.formatNumber(footreAmountDue, 2, ","));
            //
            //                            //do
            //                            var total_applid = 0;
            ////                            var total_selected_new_payment = 0;
            //                            var tblSize = $('#my_data_table_CuustomerPayment tbody tr').length;
            //                            for (var j = 0; j < tblSize; j++) {
            //                                if ($("#chk_bx" + j).prop("checked", true)) {
            //                                    var selected_amt_due = $('#newPayment_txt' + j).val();
            //                                    selected_amt_due = parseFloat(selected_amt_due.replace(/[^0-9-.]/g, ''));
            //                                    total_applid += selected_amt_due;
            //                                    
            ////                                    var selected_new_payment = $('#amtDue_txt' + j).val();
            ////                                    selected_new_payment = parseFloat(selected_new_payment.replace(/[^0-9-.]/g, ''));
            ////                                    total_selected_new_payment += selected_new_payment;
            //                                }
            //                            }
            //                            $('#applid').val(accounting.formatNumber((total_applid + current_new_payment), 2, ","));
            //                            
            //                            current_over_payment = cus_ented_Amount - total_applid;
            //                            $('#over_payment').val(accounting.formatNumber(current_over_payment, 2, ","));

                                        $("#myModal").modal("show");
                                        return;
                                    }    
                                    else if (number > amt_due) {
                                        
                                        $("#chk_bx" + chk_rw_id).prop("checked", false);
                                        document.getElementById('newPayment_txt' + chk_rw_id).value = 0.00;
                                        reset_footer_data();
                                        
                                        
            //                            footreAmountDue = footreAmountDue - amt_due;
            //                            $('#amount_due').val(accounting.formatNumber(footreAmountDue, 2, ","));
            //
            //                            //do
            //                            var total_applid = 0;
            ////                            var total_selected_new_payment = 0;
            //                            var tblSize = $('#my_data_table_CuustomerPayment tbody tr').length;
            //                            for (var j = 0; j < tblSize; j++) {
            //                                if ($("#chk_bx" + j).prop("checked", true)) {
            //                                    var selected_amt_due = $('#newPayment_txt' + j).val();
            //                                    selected_amt_due = parseFloat(selected_amt_due.replace(/[^0-9-.]/g, ''));
            //                                    total_applid += selected_amt_due;
            //                                    
            ////                                    var selected_new_payment = $('#amtDue_txt' + j).val();
            ////                                    selected_new_payment = parseFloat(selected_new_payment.replace(/[^0-9-.]/g, ''));
            ////                                    total_selected_new_payment += selected_new_payment;
            //                                }
            //                            }
            //                            $('#applid').val(accounting.formatNumber((total_applid + current_new_payment), 2, ","));
            //                            
            //                            current_over_payment = cus_ented_Amount - total_applid;
            //                            $('#over_payment').val(accounting.formatNumber(current_over_payment, 2, ","));
                                        
                                        alert('Entered no is greater than the Due amount');
                                        return;
                                    }    
            //                        if (cus_ented_Amount < amt_due) {
            //                            alert('You can not apply an amount greater than the total payment plus any existing credits');
            //                            $('#chk_bx' + chk_rw_id).attr('checked', false);
            //                            document.getElementById('newPayment_txt' + chk_rw_id).value = '0.00';
            //                        } 
                                    else {
                                        document.getElementById('newPayment_txt' + chk_rw_id).value = accounting.formatNumber((number), 2, ",");
                                        $("#chk_bx" + chk_rw_id).prop("checked", true);
                                        reset_footer_data();
                                        // check if entered number > amt_due
            //                            if( amt_due > number){

                                            /*
                                            current_over_payment = current_over_payment - number;
                                            $('#over_payment').val(accounting.formatNumber(current_over_payment, 2, ","));

                                            footreAmountDue = footreAmountDue + amt_due;
                                            $('#amount_due').val(accounting.formatNumber(footreAmountDue, 2, ","));
                                            
                                            applid += number;
                                            $('#applid').val(accounting.formatNumber((applid + current_new_payment), 2, ","));
                                            $("#chk_bx" + chk_rw_id).prop("checked", true);
                                            */
            //                            }else{
            //                                
            //                                current_over_payment = current_over_payment - number;
            //                                $('#over_payment').val(accounting.formatNumber(current_over_payment, 2, ","));
            //
            //                                footreAmountDue = footreAmountDue + amt_due;
            //                                $('#amount_due').val(accounting.formatNumber(footreAmountDue, 2, ","));
            //                                
            //                                applid += number;
            //                                $('#applid').val(accounting.formatNumber((applid + current_new_payment), 2, ","));
            ////                               
            //                                
            //                            }
            //                            current_over_payment -= number;
            //                            var decimalNo = accounting.formatNumber(number, 2, ",");
            //                            document.getElementById('newPayment_txt' + chk_rw_id).value = decimalNo;
                                    }
                                } 
                            }
                            
                            function reset_footer_data(){
                                
                                var cus_ented_Amount = $('#amount').val();
                                cus_ented_Amount = parseFloat(cus_ented_Amount.replace(/[^0-9-.]/g, ''));
                                
                                var total_applid = 0;
                                var total_selected_amt_due = 0;
                                var tblSize = $('#my_data_table_CuustomerPayment tbody tr').length;
                                
                                for (var j = 0; j < tblSize; j++) {
                                    if ($("#chk_bx" + j).is(":checked")) {
                                    
                                        var selected_new_payment = $('#newPayment_txt' + j).val();
                                        selected_new_payment = parseFloat(selected_new_payment.replace(/[^0-9-.]/g, ''));
                                        total_applid += selected_new_payment;

                                        var selected_amt_due = $('#amtDue_txt' + j).val();
                                        selected_amt_due = parseFloat(selected_amt_due.replace(/[^0-9-.]/g, ''));
                                        total_selected_amt_due += selected_amt_due;
            //                             alert(j+ ' total_selected_amt_due '+ total_selected_amt_due);
                                    }
                                }
                                
                                $('#applid').val(accounting.formatNumber((total_applid), 2, ","));
                                $('#amount_due').val(accounting.formatNumber((total_selected_amt_due), 2, ","));

                                current_over_payment = cus_ented_Amount - total_applid;
                                $('#over_payment').val(accounting.formatNumber(current_over_payment, 2, ","));
                                return true;
                            }
                            
                            function get_real_over_payment(chk_rw_id){
            //                    alert(chk_rw_id);
                                var cus_entered_Amount = $('#amount').val();
                                cus_entered_Amount = parseFloat(cus_entered_Amount.replace(/[^0-9-.]/g, ''));
                                
                                var total_applid = 0;
                                var tblSize = $('#my_data_table_CuustomerPayment tbody tr').length;
                                
                                for (var j = 0; j < tblSize; j++) {
                                    if ( (j != chk_rw_id) && ($("#chk_bx" + j).is(":checked")) ) {
                                    
                                        var selected_new_payment = $('#newPayment_txt' + j).val();
                                        selected_new_payment = parseFloat(selected_new_payment.replace(/[^0-9-.]/g, ''));
                                        total_applid += selected_new_payment;
            //                            alert(total_applid +'= total_applid - selected_new_payment = '+ selected_new_payment);
                                    }
                                }
                                var real_over_payment = cus_entered_Amount - total_applid;
            //                    alert(chk_rw_id + ' = chk_rw_id - real_over_payment = ' + real_over_payment);
                                return real_over_payment;
                            }
                            
                            function CalculateTotal_dueAmount_if_Chkbox_Cheaked() {
                                var dueAmount = 0;
                                var tblSize = $('#my_data_table_CuustomerPayment tbody tr').length;
                                for (var k = 0; k < tblSize; k++) {
                                    var Grid_amount_due = document.getElementById('amtDue_txt' + k).value; // when user check uncheak the grid check boxcess then change the  footer "Amount Due " text box
                                    Grid_amount_due = parseFloat(Grid_amount_due.replace(/[^0-9-.]/g, ''));

                                    if (document.getElementById('chk_bx' + k).checked) {
                                        dueAmount += Grid_amount_due;
                                    } else {
                                        continue;
                                    }
                                }
                                $('#amount_due').val(accounting.formatNumber(dueAmount, 2, ","));
                            }
                            
                            
                            
                            
                            function calculateOverPayment() {
                                var amt_due = $('#amtDue_txt').val();
                                amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
                                if (amt_due !== '') {
                                    var applied = $('#applid').val();
                                    applied = parseFloat(applied.replace(/[^0-9-.]/g, ''));
                                    if (amt_due <= applied) {
                                        alert(applied);
                                        alert(applied);
                                        applied = applied - amt_due;
                                        $('#over_payment').val(applied.formatNumber(applied, 2, ","));
                                    } else {
                                        $('#over_payment').val('0.00');
                                    }
                                }
                            }


        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!--/.box  comment By Dilan--> 


<div id="myModal" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Warning</h4>
      </div>
      <div class="modal-body">
        <p>You cannot apply an amount greater than the total payment plus any existing credit.</p>
      </div>
      <div class="modal-footer">
          <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
</div>


<div id="myModal2" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Warning</h4>
      </div>
      <div class="modal-body">
        <p>Please select a invoice first to setoff.</p>
      </div>
      <div class="modal-footer">
          <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
</div>


<script>
    var lockdate="";
    var locked="";
    var postingdate = ""; // MHP 2022/05/24

    <?php if(isset($this->lockeddate[0])){
      echo "lockdate='".$this->lockeddate[0]->lockdate."';";  
      echo "locked='".$this->lockeddate[0]->status."';";  
    }
    ?>

    // MHP 2022/05/24
    <?php if(isset($this->lastpostingDate[0])){
        echo "postingdate='" . $this->lastpostingDate[0]->date . "';";
    }?>
                                        
    function validateDate(){
        var date=document.getElementById("date").value;
        if(date<lockdate && locked==1){
             $("#errorModal2").modal("show");
              document.getElementById("errormodal2").innerHTML     ="Period Locked. Changes prior to and including "+lockdate+" are not permitted";
            
            return false;
        }else{
            return true;
        }
        
    }
    $(function() {
        var isOnDateCon = '<?PHP echo $isCheckckb; ?>';
        /*Develop by Dinesh Lakmal
         * 2017-06-22*/
        if(isOnDateCon == '1'){
            $('.date-picker').datepicker({
                format: 'yyyy-mm-dd',
                startDate: '-<?PHP echo $backDate; ?>d',
                endDate: '+<?PHP echo $forwardDate; ?>d',
                autoclose: true
            });
            $('.date-picker2').datepicker();
            $('#dateConIcon').attr('class','fa fa-circle text-success');
            $('#dateConWord').html('Date Control is Active.');

        }else{
            $('.date-picker2').datepicker();
            $('#dateConIcon').attr('class','fa fa-circle text-danger');
            $('#dateConWord').html('Date Control is Inactive.');
        }

    });
</script>
                                                                                                    <div id="errorModal2" class="modal fade" role="dialog" >
<div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Validation Error</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: center;">
        <p></p>
      </div>
      <div class="modal-footer">
          <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
</div>
                                    
<div id="approveModall" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Are you sure you want to delete?</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: center;">
                <p>Clicking YES will delete this transaction</p>
                <p><?php echo $errorMsg; ?></p>
            </div>
            <div class="modal-footer">
                <center><a href="<?php echo base_url('customer_controll/Customer_payment_control/Delete/')."/".$jour1[0]->paybillno;  ?>" ><button type="button" class="btn btn-danger" >YES</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center>
            </div>
        </div>

    </div>
</div>

<script>

    // MHP 2022/05/24
    function validatepostingDate() {
        var date = document.getElementById("date").value;
        if (date < postingdate) {
            $("#errorModal3").modal("show");
            document.getElementById("errormodal3").innerHTML = "Posting Date Locked. Changes prior to and including " + postingdate + " are not permitted";
            var date = (new Date()).toISOString().split('T')[0];
            document.getElementById("date").value = date;
            return false;
        } else {
            return true;
        }
    }

</script>