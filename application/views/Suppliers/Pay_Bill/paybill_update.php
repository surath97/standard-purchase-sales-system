<?php 
	/* ***********
	*
	* redesigned by MHP 2021/03
	*
	************* */
?>

<!-- Content Wrapper. Contains page content JE -->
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
		width : auto;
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

<style>
    #totalpayment label{margin-bottom:5px;}
</style>

<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">

        <div class="col-sm-4 heading" style="padding-bottom:15px;">
            <h1>
                <i class="fa fa-briefcase"></i>
                Pay Bill
                <!--<small>it all starts here</small>-->
            </h1>
        </div>

        <div class="col-sm-8 master-form-buttons">

            <label class="pull-right" style="margin-top:15px;margin-right:0px;"> 
                <strong style="margin-right:0px;">
                    <span style="color:black;"> 
                        <i class="fa fa-user"></i> Saved User: &nbsp;
                    </span> 
                    <?php echo $pay1[0]->save_user;?>

                    <span style="color:black;padding-left:20px;"> 
                        <i class="fa fa-calendar"></i> Datetime: &nbsp;
                    </span> 
                    <?php echo $pay1[0]->save_datetime;?>
                </strong>
            </label>

            <a href="#" class="pull-right" style="margin: 15px 20px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
        
        </div>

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

        <!--***********************Start creating your amazing application!**********************-->
        <form class="form-horizontal " id='wc' action="<?php echo base_url('Pay_bill_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
            
            <?PHP
                if($this->dateControlForm[6]->form == 'Pay Bill'){

                    $backDate = $this->dateControlForm[6]->backDate;
                    $forwardDate = $this->dateControlForm[6]->forwardDate;
                    $isCheckckb = $this->dateControlForm[6]->isCheckckb;
                }else{

                    $backDate =0;
                    $forwardDate =0;
                    $isCheckckb =0;
                }
            ?>

            <!-- header card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">
                        

                <!-- row 1 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <!-- vendor name -->
                    <div class="col-sm-4">
                        <div class="form-group-sm">
                            <label for="filterBy" class=" ">Vendor Name&nbsp;  </label>
                            <select name="filterBy"  id="filterBy" class="form-control selectize"  >
                                <option value="<?php echo $pay1[0]->vender; ?>"><?php echo $pay1[0]->vender; ?></option>
                            </select>
                            <?php echo form_error('filterBy'); ?>
                        </div>
                    </div>

                    <!-- class -->
                    <div class="col-sm-3">
                        <div class="form-group-sm ">
                            <label for="className" class=" ">Class&nbsp;<span style="color:red;" ></span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="className"  id="className" class="form-control selectize" onchange="" >
                                <option value=""></option>

                                <?php
                                foreach($classList as $row){
                                    ?>
                                    <option value="<?php echo $row->className; ?>"  <?php if($row->className==$pay1[0]->class){echo "selected";}?>><?php echo $row->className; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('className'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <!-- site -->
                    <div class="col-sm-3">
                        <div class="form-group-sm ">
                            <label for="siteName" class=" ">Site&nbsp;<span style="color:red;" ></span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="siteName"  id="siteName" class="form-control selectize" onchange=""  >
                                <option value=""></option>
                                <?php
                                foreach($siteList as $row){
                                    ?>
                                    <option value="<?php echo $row->siteName; ?>" <?php if($row->siteName==$pay1[0]->site){echo "selected";}?> ><?php echo $row->siteName; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('siteName'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <!-- ap account -->
                    <div class="col-sm-2">
                        <div class="form-group-sm ">
                            <label for="A_P_acc" class=" ">A/P Account&nbsp;<span style="color:red;" >*</span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="A_P_acc"  id="A_P_acc" class="form-control " onchange="//loadAll_PayBill_toGrid()" required="" >
                                <option value="<?php echo $pay1[0]->ap_account; ?>"><?php echo $pay1[0]->ap_account; ?></option>   
                                <?php
                                $APaccounts = $a_pAccount['rowCount'];
                                for ($j = 0; $j < $APaccounts; $j++) {
                                    ?>
                                    <option data="" value="<?php echo $a_pAccount[$j]['value']; ?>"><?php echo $a_pAccount[$j]['text']; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('A_P_acc'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                </div>

                <!-- row 2 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <!-- payment account -->
                    <div class="col-sm-4">
                        <div class="form-group-sm ">
                            <label for="paymentAcc" class=" ">Payment Account&nbsp;<span style="color:red;" >*</span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <select readonly='' name="paymentAcc"  id="paymentAcc" class="form-control " required="" onchange="get_paymetAccountBalance();getSerialNew(this.value);">
                                <option value="<?php echo $pay1[0]->bank_account; ?>"><?php echo $pay1[0]->bank_account; ?></option>    
                                                                  
                                    <?php
                                $Bankaccounts = $bankAcc['rowCount'];
                                for ($j = 0; $j < $Bankaccounts; $j++) {
                                    ?>
                                    <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"><?php echo $bankAcc[$j]['text']; ?></option>
                                    <?php
                                }
                                ?>
                                
                            </select>
                            <?php echo form_error('paymentAcc'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-3 p-0">
                    
                        <div class="w-100">

                            <!-- balance -->
                            <div class="col-sm-6">
                                <div class="form-group-sm">
                                    <label for="balance"  class="  ">Balance&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" style="text-align:right" name="balance" id="balance" >
                                    <?php echo form_error('balance'); ?>
                                    <!--</div>-->
                                </div> 
                            </div>
                            
                        
                            <!-- exchange rate -->
                            <div class="col-sm-6">
                                <div class="form-group-sm ">
                                    <label for="ex_rate" id="lbl_ex_rate" class=" ">Exchange Rate&nbsp;  </label>
                                    <!--<div class="col-sm-8  ">-->
                                    <div class="input-group">
                                        <input type="text" class="form-control" readonly="" value="<?php echo number_format( $_SESSION['session_user_data']['rate'] , '2', '.', ',');?>"  style="text-align:right" name="ex_rate" id="ex_rate"  aria-describedby="sizing-addon1">
                                        <span class="input-group-addon" id="ex_rate_currency"><?php echo $homeCurrency[0]->curanSymble; ?></span>
                                        <?php echo form_error('ex_rate'); ?>
                                    </div>
                                </div>
                            </div>

                        </div>


                    </div>

                    <div class="col-sm-3 p-0">
                    
                        <div class="w-100">
                        
                            <!-- method -->
                            <div class="col-sm-6">
                                <div class="form-group-sm ">
                                    <label for="method_pay" class=" ">Method&nbsp; <span style="color:red;" >*</span>  </label>
                                    <!--<div class="col-sm-8  ">-->
                                    <select name="method_pay"  id="method_pay" class="form-control " required="">
                                        <option value="<?php echo $pay1[0]->payment_method; ?>"><?php echo $pay1[0]->payment_method; ?></option>  
                                        <option>Cheque</option>    
                                        <option>Credit Card</option>    
                                        <option>Direct Debit</option>    
                                        <option>Cash</option>    
                                        <option>Bank Transfer</option>

                                    </select>
                                    <?php echo form_error('method_pay'); ?>
                                    <!--</div>-->
                                </div>
                            </div>

                            <!-- cheque no -->
                            <div class="col-sm-6">
                                <div class="form-group-sm">
                                    <label for="balance"  class="  ">Cheque No&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" maxlength="6" value="<?php echo $pay1[0]->Cheque_No; ?>"  style="text-align:right" name="chequeno" id="chequeno" >
                                    <?php echo form_error('chequeno'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <!--<div class="col-sm-3"></div>-->
                        
                        </div>

                    </div>

                    <!-- voucher no -->
                    <div class="col-sm-2 hidden">
                        <div class="form-group-sm">
                            <label for="balance" re class="  ">Voucher No</label>
                            <!--<div class="col-sm-8">-->
                            <input class="form-control" disabled="" value="<?php echo $pay1[0]->chqserial; ?>" style="text-align:right"   type="text">
                                                            <!--</div>-->
                        </div> 
                    </div>

                    <!-- voucher no -->
                    <div class="col-sm-2">
                        <div class="form-group-sm">
                            <label for="chequeserial"  class="  ">Voucher No&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" value="<?php echo $pay1[0]->chqserial; ?>"  readonly style="" name="chequeserial" id="chequeno" >
                            <?php echo form_error('chequeserial'); ?>
                            <!--</div>-->
                        </div> 
                    </div>

                </div>

                <!-- row 3 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <!-- memo -->
                    <div class="col-sm-7">
                        <div class="form-group-sm ">
                            <label for="memo"  class="  ">Memo&nbsp;</label>
                            <textarea class="form-control" style="height:30px;" name="memo" id="memo" ><?php echo $pay1[0]->memo; ?></textarea>
                            <?php echo form_error('memo'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="w-100">
                            <div class="col-sm-6 col-sm-offset-6">
                                <div class="form-group-sm">
                                    <label for="report_date" class=" ">PD Cheque Date &nbsp;</label>
                                    <div class=" input-group">
                                        <input type="text" class="form-control date-picker2 required" <?php if ($pay1[0]->PD != 1) echo 'disabled=""'; ?>  data-date-format="yyyy-mm-dd" value="<?php echo$pay1[0]->PD_date; ?>"  name="pd_cheque_date" id="pd_cheque_date" placeholder="">
                                        <div class="input-group-addon">
                                            <input id="pd_cheque" value="chk" name="pd_cheque" type="checkbox" <?php if ($pay1[0]->PD == 1) echo 'checked="checked"'; ?> onclick="enablePdChequeDate();validatepostingDate()" class="form-group-sm "  />
                                        </div>
                                    </div>
                                    <?php echo form_error('report_date'); ?>
                                    <script>
                                        function enablePdChequeDate() {
                                            if (document.getElementById('pd_cheque').checked) {  $("#pd_cheque_date").removeAttr("disabled");
                                            } else {  $('#pd_cheque_date').prop('disabled', true); }
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- date -->
                    <div class="col-sm-2">
                        <div class="form-group-sm">
                            <label for="report_date" class=" "> Date &nbsp;<span style="color:red;" >*</span></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                                <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd" readonly="" value="<?php echo $pay1[0]->date; ?>"  name="report_date" id="report_date" placeholder="" onchange="validateDate();validatepostingDate();" >
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                            <?php echo form_error('report_date'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                </div>

                <input type="hidden" name="serialNo" id="serialNo" value="<?php echo $pay1[0]->id; ?>"/>
                    
                <!-- date filter -->
                <div class="col-sm-6 hidden">
                    <div class="form-group-sm col-sm-12 ">
                        <label for="reportrange" class=" "> Date Filter&nbsp;</label>
                        <!--<div class="col-sm-8 ">-->
                        <div id="reportrange" class="pull-right" style=" background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                            <span></span> <b class="caret"></b>
                        </div>
                        <?php echo form_error('reportrange'); ?>
                        <!--</div>-->
                    </div>
                </div>
                    
                <!--<div class="col-sm-3">
                    <div class="form-group">
                        <label for="reportrange" class=" "> Date Filter&nbsp;</label>
                        <label>Date range </label>
                        <div class="input-group">
                            <button class="btn btn-default pull-right" id="daterange-btn">
                                <i class="fa fa-calendar"></i> Date Filter
                                <i class="glyphicon glyphicon-calendar fa fa-caret-down"></i>
                            </button>
                        </div>
                    </div>
                </div>-->

            </div>
            <!-- /header card -->
                    
            <!-- grid card -->
            <div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">

                <div class=" panel panel-body well m-0">

                    <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">
                                
                        <table style="width:100%;" id="my_data_table_payBill" name="my_data_table_payBill" class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;margin-bottom:10px;">

                            <thead style="background-color: white; " class="form-group-sm">
                                <tr>
                                    <!--<th style="text-align: center;width:165px !important"></th>-->
                                    <th style="text-align: center;width:165px !important">Type</th>
                                    <th style="text-align: center;width:225px !important">Serial No</th>
                                    <th style="text-align: center;width:80px !important">Bill No</th>
                                    <th style="text-align: center;width:140px !important">Date Due</th>
                                    <th style="text-align: center;width:225px !important">Vender</th>

                                    <!--<th style="text-align: center;width:165px !important">Ref No</th>-->
                                    <!--<th style="text-align: center;width:165px !important">Type</th>-->
                                    <!--<th style="text-align: center;width:165px !important">Amt.Due</th>-->
                                    <!--<th style="text-align: center;width:165px !important">Credit Used</th>-->
                                    <th style="text-align: center;width:125px !important" hidden></th>
                                    <th style="text-align: center;width:150px !important">Credits</th>
                                    <th style="text-align: center;width:150px !important">Discount</th>
                                    <th style="text-align: center;width:150px !important">Payments</th>
                                    <th style="text-align: center;width:150px !important">Total Payment</th>
                                    <th style="text-align: center;width:40px !important"></th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php 
                                    $k=0;
                                    foreach($pay2 as $row){
                                        $type   =   "";
                                        if(!empty($row->serial_No)){
                                            $type   =   "GRN";
                                            $serial_no = $row->serial_No;
                                            $id = $this->db->query("SELECT id FROM grnsave1 WHERE serialNo = $row->serial_No")->result();
                                            $id = $id[0]->id;
                                            $url = "/Grn_control/selectUpdate/".$id;
                                        }
                                        if(!empty($row->bill_serial_No)){
                                            $type   =   "BILL";
                                            $serial_no = $row->bill_serial_No;
                                            $id = $this->db->query("SELECT id FROM bill_header WHERE serialNo = $row->bill_serial_No")->result();
                                            $id = $id[0]->id;
                                            $url = "/Bill_Controll/selectUpdate/".$id;
                                        }
                                        if(!empty($row->jurnal_No)){
                                            $type   =   "Journal";
                                            $serial_no = $row->jurnal_No;
                                            $url = "/journal_controll/selectUpdate/".$serial_no;
                                        }
                                        if(!empty($row->deposite_No)){
                                            $type   =   "Deposit";
                                            $serial_no = $row->deposite_No;
                                            $id = $this->db->query("SELECT id FROM deposit_header WHERE serialNo = $row->deposite_No")->result();
                                            $id = $id[0]->id;
                                            $url = "/Bank_con/SelectUpdate3/".$id;
                                        }
                                ?>
                                    <tr>

                                        <!--<td id='chk_td<?php echo $k;?>'><input type='checkbox' class='form-control-sm' name='chk_bx<?php echo $k;?>' id='chk_bx<?php echo $k;?>' onclick='is_checkStartCalculation(<?php echo $k;?>)' ></td>-->
                                        <td  id='dateDue_td<?php echo $k;?>'> <input  style="width:100%;" type='text' readonly='true' value='<?php echo $type; ?>' class='form-control-sm' name='bill_type_<?php echo $k;?>' id='dateDue_txt<?php echo $k;?>' style='width: 85px;text-align: center;'  ></td>
                                        <td  id='dateDue_td<?php echo $k;?>'> <input  style="width:100%;" type='text' readonly='true' value='<?php echo $row->serial_No; echo $row->bill_serial_No; echo $row->jurnal_No;  echo $row->deposite_No; ?>' class='form-control-sm' name='serial_<?php echo $k;?>' id='dateDue_txt<?php echo $k;?>' style='width: 85px;text-align: center;'  ></td>
                                        <td  id='dateDue_td<?php echo $k;?>'> <input  style="width:100%;" type='text' readonly='true' value='<?php echo $row->manualno; ?>' class='form-control-sm' name='billNo_<?php echo $k;?>' id='billNo_<?php echo $k;?>' style='width: 85px;text-align: center;'  ></td>
                                        <td  id='dateDue_td<?php echo $k;?>'> <input  style="width:100%;" type='text' readonly='true' value='<?php echo $row->due_date; ?>' class='form-control-sm' name='dateDue_txt<?php echo $k;?>' id='dateDue_txt<?php echo $k;?>' style='width: 85px;text-align: center;'  ></td>
                                        <td id='vender_td<?php echo $k;?>'> <input   style="width:100%;" type='text' readonly='' value='<?php echo $row->vender; ?>' class='form-control-sm' name='vender_txt<?php echo $k;?>' id='vender_txt<?php echo $k;?>' style='width: 175px;'  ></td>
                                        <!--<td id='refNo_td<?php echo $k;?>'> <input type='text' readonly='' value='<?php echo $row->due_date; ?>' class='form-control-sm' name='refNo_txt<?php echo $k;?>' id='refNo_txt<?php echo $k;?>' style='width: 50px;text-align: center;'  ></td>-->
                                        <!--<td id='type_td<?php echo $k;?>'> <input type='text' readonly='' value='<?php echo $row->due_date; ?>' class='form-control-sm' name='type_txt<?php echo $k;?>' id='type_txt<?php echo $k;?>' style='width: 85px;text-align: center;'  ></td>-->
                                        <!--<td id='amtDue_td<?php echo $k;?>'> <input type='text' readonly='' value='' class='form-control-sm' name='amtDue_txt<?php echo $k;?>' id='amtDue_txt<?php echo $k;?>' style='width: 125px;text-align: right;'  ></td>-->
                                        <!--<td id='creditUse_td<?php echo $k;?>'> <input type='text' readonly=''  class='form-control-sm' name='creditUse_txt<?php echo $k;?>' id='creditUse_txt<?php echo $k;?>' style='width: 125px;text-align: right;' ></td>-->
                                        <td id='upIDtd<?php echo $k;?>' hidden> <input type='hidden' class='form-control-sm' name='upID<?php echo $k;?>' id='upID<?php echo $k;?>' style='width: 125px;text-align: right;' onblur='setAmtTopayTototal(<?php echo $k;?>)' value='<?php echo $row->id; ?>' ></td>
                                        <td id='totPayment_td<?php echo $k;?>'> <input readonly  style="width:100%;text-align:right" type='text' value='<?php echo number_format($row->credit_used,2); ?>' class='form-control-sm' name='totPayment_txt<?php echo $k;?>' id='totPayment_txt<?php echo $k;?>' style='width: 125px;text-align: right;'  ></td>
                                        <td id='totPayment_td<?php echo $k;?>'> <input readonly  style="width:100%;text-align:right" type='text' value='<?php echo number_format($row->discount,2); ?>' class='form-control-sm' name='amtTopay_txt<?php echo $k;?>' id='amtTopay_txt<?php echo $k;?>' style='width: 125px;text-align: right;'  ></td>
                                        <td id='totPayment_td<?php echo $k;?>'> <input readonly  style="width:100%;text-align:right" type='text' value='<?php echo number_format($row->amount_pay-$row->discount,2); ?>' class='form-control-sm' name='amtTopay_txt<?php echo $k;?>' id='amtTopay_txt<?php echo $k;?>' style='width: 125px;text-align: right;'  ></td>
                                        <td id='totPayment_td<?php echo $k;?>'> <input readonly  style="width:100%;text-align:right" type='text' value='<?php echo number_format($row->total_amt,2); ?>' class='form-control-sm' name='totPayment_txt<?php echo $k;?>' id='totPayment_txt<?php echo $k;?>' style='width: 125px;text-align: right;'  ></td>
                                        <td class='text-center text-blue'>
                                            <a type='button' target='_blank' class='btn btn-sm' href='<?php echo base_url().$url; ?>' style='margin-right: 10px;'><i class='fa fa-hand-o-up '></i></a>
                                        </td>
                                    </tr>

                                <?php $k++;} ?>

                            </tbody>

                        </table>

                    </div>
                                
                </div>
                        
            </div>
            <!-- /grid card -->

                
            <!-- footer card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 0px 25px !important;border:none;margin-bottom:5px;">

                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-6">

                        <div class="form-group-sm ">                    
                        
                            <div class="box col-sm-12" style="padding : 10px 15px !important;border:none;box-shadow:none;background:#f5f5f5 !important;">            
                        
                                <div class="box-body">
                                    
                                    <div class="col-sm-12 p-0">
                                                
                                        <div class="w-100">

                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label for="">Discount Date</label><br>
                                                    <label class="" for="" style="border-bottom: #555 solid 1px;height:30px;width:95%;padding-top: 5px;" ><?php echo $pay1[0]->discount_date; ?></label>
                                                    <!-- <input type="hidden" name="discount_date" value="<?php // echo $pay1[0]->discount_date; ?>"> -->
                                                </div>
                                            </div>
                                            
                                            <div class="col-sm-3 ">
                                                <div class="form-group-sm">
                                                    <label for="">Discount Amount</label>
                                                    <input type="text" class="form-control EnableInvoiceOnly" readonly=""  style="text-align:right;max-width:100%;" onblur="setDecimalPointForInputFrilds('discount_amount')" name="discount_amount" id="discount_amount"  aria-describedby="sizing-addon1"  value="<?php echo number_format($pay1[0]->discount,2); // ?>">
                                                </div>
                                            </div> 

                                            <div class="col-sm-3 ">
                                                <div class="form-group-sm">
                                                    <label for="">Discount Account</label>
                                                    <input type="text" class="form-control EnableInvoiceOnly" readonly=""  style="text-align:left;max-width:100%;" onblur="setDecimalPointForInputFrilds('discount_amount')" name="discount_account" id="discount_account"  value="<?php echo $pay1[0]->discount_account; // ?>"> 
                                                </div>
                                            </div>    

                                        </div>           
                    
                                        <button type="button" style="margin-top:20px;" value="discountDone" name="discountDone" class="btn btn-bitbucket pull-right " onclick='applyDiscountAmount()'><i class="fa fa-check"></i> Done</button>
                                        
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-sm-6" style="padding-left:10px;" id="totalpayment">

                        <div class="form-group-sm">

                            <div class="box col-sm-12" style="padding : 10px 15px !important;border:none;box-shadow:none;background:#f5f5f5 !important;">
                                
                                <!-- MHP -->
                                <div class="box-header" style="padding-top:0;">
                                                        
                                    <b>Total Payment</b>
                                
                                </div>

                                <div class="box-body">

                                    <div class="col-sm-12 p-0">
                                        <div class="col-sm-4">
                                            <label for="" style="font-weight:normal;">Amount Due</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <label for="">
                                                <span style="font-size: small;font-family: sans-serif" id="lblamountDue">: <?php echo number_format($pay1[0]->amount_due,2); ?></span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 p-0">
                                        <div class="col-sm-4">
                                            <label for="" style="font-weight:normal;">Payment</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <label for="">
                                            <span style="font-size: small;font-family: sans-serif" id="lbltotalPayment4">: <?php echo number_format($pay1[0]->payment_am,2); ?></span>
                                            <input type="hidden" value="<?php echo $pay1[0]->payment_am;?>" name="paymentNew">
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 p-0">
                                        <div class="col-sm-4">
                                            <label for="" style="font-weight:normal;">Credit</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <label for="">
                                                <span style="font-size: small;font-family: sans-serif" id="lbltotalPayment4">: <?php echo number_format($pay1[0]->credit_am,2); ?></span>
                                                <input type="hidden" name="lblamountDue2" id="lblamountDue2"/>
                                                <input type="hidden" name="total_Amount3" id="total_Amount3"/>
                                                <input type="hidden" name="lbltotalPayment3" id="lbltotalPayment3"/>
                                                <input type="hidden" name="total_discount" id="total_discount"/>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 p-0">
                                        <div class="col-sm-4">
                                            <label for="" style="font-weight:normal;">Discount</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <label for="">
                                                <span style="font-size: small;font-family: sans-serif" id="footer__totalDisc">:  <?php echo number_format($pay1[0]->total_discount,2); ?></span>
                                                <input type="hidden" name="footer__totalDisc" id="footer__totalDisc"/>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 p-0">
                                        <div class="col-sm-4">
                                            <label for="" style="font-weight:normal;">Total Payment</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <label for="">
                                                <span style="font-size: small;font-family: sans-serif" id="lbltotalPayment">:  <?php echo number_format($pay1[0]->total_payment,2); ?></span>
                                                <input type="hidden" name="total_Amount" id="lbltotalPayment"/>
                                                <input type="hidden" name="lbltotalPayment2" id="lbltotalPayment2"/>
                                            </label>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <!--<div class="col-sm-6">
                                    <div class="form-group-sm col-sm-12 ">
                                        <br>
                                        <fieldset class=" well the-fieldset form-group-sm">
                                            <legend class="the-legend">Available Credits</legend>
                                            Number of credit available
                                            <span style="font-size: small;font-family: sans-serif" id="numberOfCrdt">         </span><br>
                                            This vendor has credit available
                                            <br>
                                            <br>
                                            <label for="" id="lblavailableBlance" style="font-size: x-large;font-family: sans-serif"  class="  ">0.00</label>
                                            <button type="button" value="setCredit" name="setCredit" class="btn btn-bitbucket pull-right "><i class="fa fa-credit-card"></i> Set Credit</button>
                                            <button> Creadit</button>
                                        </fieldset>
                                    </div>
                                </div>-->
                                <!--<div class="col-sm-6">
                                <div class="form-group-sm col-sm-12 ">
                                    <br>
                                    <fieldset class=" well the-fieldset form-group-sm">
                                        <legend class="the-legend">Total Payments</legend>
                                        <b>Amount Due</b>
                                        <span style="font-size: small;font-family: sans-serif" id="lblamountDue">:</span><br><br>
                                        <b>Credit Used</b>
                                        <span style="font-size: small;font-family: sans-serif" id="lblcreaditUse">:</span><br><br>
                                        <b>Total Payment</b>
                                        <span style="font-size: small;font-family: sans-serif" id="lbltotalPayment">:</span><br>
                                                                            This vendor has credit available
                                        <br>
                                        <label for="" id="lblavailableBlance" style="font-size: x-large;font-family: sans-serif"  class="  ">0.00</label>
                                        <button type="button" value="setCredit" name="setCredit" class="btn btn-bitbucket pull-right "><i class="fa fa-credit-card"></i> Set Credit</button>
                                        <button> Creadit</button>
                                    </fieldset>
                                </div>
                            </div>-->

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="box-footer" style="padding-bottom:15px;padding-top:15px;">

                        <div class="col-sm-6 btn-toolbar" ></div>

                        <div class="col-sm-6 btn-toolbar" >

                            <?php if(!$approved){?>
                            <?php if(($rec)<1){?>

                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                            <button   type="submit"   value="update_print" name="update_print" class="btn bg-default pull-right  "><i class="fa fa-print" style="position: static"></i> Print Preview</button>
                            <button type="button" onclick="$('#approveModall').modal('show');"  value="delete" name="delete" class="btn btn-danger pull-right  "><i class="fa fa-trash" style="position: static"></i> Delete</button>

                                                <button   type="submit"   value="update" name="update" class="btn bg-purple pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Update</button>
                                                
                            <?php // } else {
                            ?>
                            <?php }else{echo "<span style='font-size:23px;border-top:1px solid rgba(255,0,0,0.8);border-bottom:1px solid rgba(255,0,0,0.8);color: rgba(255,0,0,0.8);'>CLEARED</span>";} ?>
                            <?php }else{ ?>
                                <span style='font-size:23px;border-top:1px solid rgba(255,0,0,0.8);border-bottom:1px solid rgba(255,0,0,0.8);color: rgba(255,0,0,0.8);'>APPROVED</span>
                                <button   type="submit"   value="update_print" name="update_print" class="btn bg-default pull-right  "><i class="fa fa-print" style="position: static"></i> Print Preview</button>
                            <?php } ?>

                        </div>

                    </div>

                </div>

            </div>
            <!-- /footer card -->

            <!--=========End Table footer============-->
                <!--                <div class="" >
                                    <div class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">
                                        <div class="col-sm-8 btn-toolbar  " >                            
                                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                
                <?php // if ($savePremision) { ?>
                                            <button type="button" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>
                
                                            <button type="submit"  value="paySelectBill" name="paySelectBill" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Pay Selected Bill</button>
                <?php // } else {
                ?>
                                            <button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>
                <?php // }
                ?>
                                        </div>
                                </div>
            </div>-->
            
            <input type="hidden"  value="<?php echo count($pay2);?>"  class="form-control"  name="rowCount" id="rowCount" >   
            <input type="hidden" value="<?php echo count($pay2);?>"  class="form-control"  name="tblRWcount" id="tblRWcount" >  
            <input type="hidden" value=""  class="form-control"  name="curanSymble" id="curanSymble" >  
            <input type="hidden" value="<?php echo  $_SESSION['session_user_data']['homeCurr']; ?>"  class="form-control"  name="homeCurrency" id="homeCurrency" >  
        
        </form>  

        <script >

            window.onload = function () {
                // loadEmptyDatatable();
                // addCurrency();
                // var tableSize = $('#my_data_table_payBill tbody tr').length;
                // $('#rowCount').hide();
                // $('#tblRWcount').val(tableSize);
                $(".selectize").select2();
            };
            function loadEmptyDatatable() {
                for (var p = 0; p < 8; p++) {
                    var str = "<tr>" +
                            "<td></td>" +
                            "<td></td>" +
                            "<td></td>" +
                            "<td></td>" +
                            "<td></td>" +
                            "<td></td>" +
                            "<td></td>" +
                            "<td></td>" +
                            "<td></td>" +
                            "</tr>";
                    $('#my_data_table_payBill').append(str);
                }
            }
            //---------------------------filter date time picker required---------------------------------------------------------------------
            $(function () {

                function cb(start, end) {
                    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
                }
                cb(moment().subtract(29, 'days'), moment());
                $('#reportrange').daterangepicker({
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                    }
                }, cb);
            });
            //------------------------------------------------------------------------------------------------
            function addCurrency() {
                var currency = document.getElementById("currency_mainTxt").value;
                if (currency !== '') {
                    $.ajax({
                        url: "<?php echo base_url("journal_controll/getCurrencyRate"); ?>",
                        type: 'POST',
                        data: {
                            "currency": currency,
                        },
                        success: function (data) {
                                                //                 alert(data);
                            var json_value = JSON.parse(data);
                            var rate = json_value[0]['rate'];
                            rate = accounting.formatNumber(rate, 2);
                            document.getElementById("ex_rate").value = rate;
                        }
                    });
                }
                //}
            }
            function saveAddCurrencyPopup() {
                var curr_name = document.getElementById("curr_name").value;
                var curr_symbols = document.getElementById("curr_Symbols").value;
                var curr_rate = document.getElementById("curr_rate").value;
                var curr_description = document.getElementById("curr_description").value;
                if (curr_name !== '') {
                    if (curr_symbols !== '') {
                        if (curr_rate !== '') {

                            $.ajax({
                                url: "<?php echo base_url("Customer_List_Control/saveAddCurrencyPopup"); ?>",
                                type: 'POST',
                                data: {
                                    "curr_name": curr_name,
                                    "curr_symbols": curr_symbols,
                                    "curr_rate": curr_rate,
                                    "curr_description": curr_description,
                                },
                                success: function (data) {
                                                        //             alert(data);
                                    if (data == 'TRUE') {
                                        document.getElementById('currDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('currDetails').style.color = "Lime";
                                                            //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('currency_md_txt'),
                                                newOption = document.createElement('option');
                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = curr_symbols;
                                        } else
                                        {
                                            newOption.innerText = curr_symbols;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("curr_name").value = '';
                                        document.getElementById("curr_Symbols").value = '';
                                        document.getElementById("curr_rate").value = '';
                                        document.getElementById("curr_description").value = '';
                                        document.getElementById("currency_md_txt").value = curr_symbols;
                                                            //                 var a = document.getElementById("lblErr");
                                                            //                 a.innerHTML = "This Account Name Allready Exist";
                                    } else {

                                    }
                                    return;
                                }
                            });
                        } else {
                            document.getElementById('currDetails').innerHTML = 'Please Enter Rate.';
                            document.getElementById('currDetails').style.color = "Red";
                        }

                    } else {
                        document.getElementById('currDetails').innerHTML = 'Please Enter Symbol.';
                        document.getElementById('currDetails').style.color = "Red";
                    }

                } else {
                                        //     alert('name Requird...');
                    document.getElementById('currDetails').innerHTML = 'Please Enter Currency Name.';
                    document.getElementById('currDetails').style.color = "Red";
                }
            }




            function checkEmptyFielss() {
                return  true;
                var status = 'false';
                if(validateDate()){
                    
                }else{
                    return false;
                }

                if (validatepostingDate()) {

                } else {
                    return false;
                }

                            var tot_dr = document.getElementById('tot_dr').value;
                var tot_cr = document.getElementById('tot_cr').value;
                var tableSize = $('#my_data_table_journal tbody tr').length;
                for (var i = 0; i < tableSize; i++) {
                    var objDDl = document.getElementById('account_se' + i);
                    var site = document.getElementById('site_se' + i);
                    var name = document.getElementById('name_se' + i);
                    if (objDDl.options[objDDl.selectedIndex].value != "")
                    {
                        if (site.options[site.selectedIndex].value == "") {
                            alert('Please Select Site');
                            return false;
                            status = 'false';
                        } else {
                            if (tot_dr === tot_cr) {
                                if (name.options[name.selectedIndex].value === "") {
                                    alert('Please Select Name');
                                    return false;
                                    status = 'false';
                                } else {
                                    status = 'true';
                                }

                            } else {
                                alert('Debit & Credit Amount Not Balabce');
                                return false;
                                status = 'false';
                            }


                        }
                    } else {
                        continue;
                    }
                }
                if (status == 'true') {
                    alert('insert data');
                } else {
                    alert('Add at least one item to save');
                    return false;
                }
            }
            function getUserOtherDetails() {
                var date = document.getElementById("date").value;
                if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                    var user = document.getElementById('venName').value;
                    $.ajax({
                        url: '<?php echo base_url("Purches_requsisition_Control/getVenderOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "user": user,
                        },
                        success: function (data) {
                            var json_value = JSON.parse(data);
                                                //         alert(json_value[2][0]);
                            document.getElementById('address').value = json_value[0][0]['address'];
                            document.getElementById('deliverDestination').value = json_value[0][0]['shipAddress'];
                            document.getElementById('currency').value = json_value[0][0]['carancy'];
                                                //         var rate=;
                            document.getElementById('rate').value = json_value[0][0]['rate'];
                            document.getElementById('terms').value = json_value[0][0]['terms'];
                            var txtNetDu = json_value[0][0]['due'];
                            var dys = parseInt(txtNetDu);
                            if (dys == '' || dys <= 0) {

                            } else {
                                addDays(date, dys);
                            }

                        }
                    });
                                        // getRate();
                }
            }
            function addNewClass() {
                if ($("#class :selected").text() == 'Add New') {
                    document.getElementById('lblClassDetails').innerHTML = '';
                    $('#ClassModal').modal('show');
                }
                var tableSize = $('#my_data_table_3 tbody tr').length;
                var clz = $("#class :selected").text();
                for (var i = 0; i < tableSize; i++) {
                    var items = document.getElementById('itemCode_se' + i).value;
                    if (items != "")
                    {
                        document.getElementById('class_se' + i).value = clz;
                    } else {
                        continue;
                    }

                }
            }



            function getDataTblOtherDetails(no) {
                var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                $.ajax({
                    url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
                    type: 'POST',
                    data: {
                        "cmbSelectVal": cmbSelectVal,
                    },
                    success: function (data) {
                        var json_value = JSON.parse(data);
                        document.getElementById('rate_txt' + no).value = json_value[0]['tax_rate'];
                        document.getElementById('class_se' + no).value = json_value[0]['class'];
                        document.getElementById('site_se' + no).value = json_value[0]['site'];
                        document.getElementById('qty_txt' + no).value = 1;
                        document.getElementById('desc_td' + no).value = json_value[0]['perDescription'];
                        document.getElementById('discount_td' + no).value = json_value[0]['discount'];
                        tblFooterDetails();
                        calcAmount(no);
                        addNewClass();
                        addNewSite();
                    }
                });
                return;
            }
            var qty;
            function calcAmount(no) {
                var qty = $('#qty_txt' + no).val();
                var rate = $('#rate_txt' + no).val();
                var res = qty * rate;
                document.getElementById('amount_txt' + no).value = res.toLocaleString('en-US', {minimumFractionDigits: 2});
                tblFooterDetails();
                calcTotol(no);
                footerTotAmount();
                footerDiscount();
            }

            function calculateTotCredit() {

                var totCrdt = 0;
                var tableSize = $('#my_data_table_journal tbody tr').length;
                                    // alert(tableSize);
                for (var i = 0; i < tableSize; i++) {
                    var account = document.getElementById('account_se' + i).value;
                    if (account !== '') {
                        var crdt = document.getElementById('creadit_txt' + i).value;
                        if (crdt !== '') {
                            totCrdt += parseFloat(crdt.replace(/[^0-9-.]/g, ''));
                        } else {
                            continue;
                        }
                    } else {
                        continue;
                    }
                }
                $('#tot_cr').val(totCrdt.toLocaleString('en-US', {minimumFractionDigits: 2}));
            }
            function calculateTotDebit() {

                var totDebit = 0;
                var tableSize = $('#my_data_table_journal tbody tr').length;
                for (var i = 0; i < tableSize; i++) {
                    var account = document.getElementById('account_se' + i).value;
                    if (account !== '') {
                        var debit = document.getElementById('debit_txt' + i).value;
                        if (debit !== '') {
                            totDebit += parseFloat(debit.replace(/[^0-9-.]/g, ''));
                        } else {
                            continue;
                        }
                    } else {
                        continue;
                    }
                }
                $('#tot_dr').val(totDebit.toLocaleString('en-US', {minimumFractionDigits: 2}));
            }


            function footerTotAmount() {
                var total = 0;
                var tableSize = $('#my_data_table_3 tbody tr').length;
                for ($i = 0; $i < tableSize; $i++) {
                    var totAmout = document.getElementById('totAmout_td' + $i).value;
                    if (totAmout != '') {
                        total += parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                    } else {
                        continue;
                    }
                }
                $('#totAmount').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                $('#subTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                $('#txtTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                $('#txtVat').val('0.00');
                $('#txtNbt').val('0.00');
            }




            function dataTBLsetDecimal_debit(no) {
                var dr = document.getElementById('debit_txt' + no).value;
                document.getElementById("debit_txt" + no).value = '';
                dr = accounting.formatNumber(dr, 2, ",");
                document.getElementById("debit_txt" + no).value = dr;
            }
            function dataTBLsetDecimal_credit(no) {
                var cr = document.getElementById('creadit_txt' + no).value
                document.getElementById("creadit_txt" + no).value = '';
                cr = accounting.formatNumber(cr, 2, ",");
                document.getElementById("creadit_txt" + no).value = cr;
            }

            function rateForDecimal() {
                var cdt = document.getElementById("rate").value;
                document.getElementById("rate").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("rate").value = cdt;
            }

            function convertDecimalPoint() {
                var cdt = document.getElementById("crid_lim").value;
                                    //        cdt=accounting.formatMoney(cdt);
                document.getElementById("crid_lim").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("crid_lim").value = cdt;
                                    //         alert(cdt);
            }
            function loadAll_PayBill_toGrid() {
                var APaccount = document.getElementById("A_P_acc").value;
                var fillBy_vendor = document.getElementById("filterBy").value;
                if (APaccount !== '') {
                    $.ajax({
                        url: '<?php echo base_url("Pay_bill_control/loadAll_PayBill_toGrid"); ?>',
                        type: 'POST',
                        data: {
                            "APaccount": APaccount,
                            "fillBy_vendor": fillBy_vendor,
                        },
                        success: function (data) {
                            $("#my_data_table_payBill tbody tr").remove();
                            if (data == 'emptyArray') {
                                for (var p = 0; p < 8; p++) {
                                    var str = "<tr>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "<td></td>" +
                                            "</tr>";
                                    $('#my_data_table_payBill').append(str);
                                }

                            } else {
                                var json_value = JSON.parse(data);
                                var arrLength = json_value['rows'];
                                document.getElementById('tblRWcount').value = arrLength;
                                for (var p = 0; p < arrLength; p++) {
                                    var str = "<tr>" +
                                            "<td id='chk_td" + p + "'><input type='checkbox' class='form-control-sm' name='chk_bx" + p + "' id='chk_bx" + p + "' onclick='is_checkStartCalculation(" + p + ")' ></td>" +
                                            "<td  id='dateDue_td" + p + "'> <input type='text' readonly='true' value='" + json_value['sql'][p]['date'] + "' class='form-control-sm' name='dateDue_txt" + p + "' id='dateDue_txt" + p + "' style='width: 85px;text-align: center;'  ></td>" +
                                            "<td id='vender_td" + p + "'> <input type='text' readonly='' value='" + json_value['sql'][p]['cusName'] + "' class='form-control-sm' name='vender_txt" + p + "' id='vender_txt" + p + "' style='width: 175px;'  ></td>" +
                                            "<td id='refNo_td" + p + "'> <input type='text' readonly='' value='" + json_value['sql'][p]['serialNo'] + "' class='form-control-sm' name='refNo_txt" + p + "' id='refNo_txt" + p + "' style='width: 50px;text-align: center;'  ></td>" +
                                            "<td id='type_td" + p + "'> <input type='text' readonly='' value='" + json_value['sql'][p]['comeFrom'] + "' class='form-control-sm' name='type_txt" + p + "' id='type_txt" + p + "' style='width: 85px;text-align: center;'  ></td>" +
                                            "<td id='amtDue_td" + p + "'> <input type='text' readonly='' value='" + accounting.formatNumber(json_value[p], 2, ",") + "' class='form-control-sm' name='amtDue_txt" + p + "' id='amtDue_txt" + p + "' style='width: 125px;text-align: right;'  ></td>" +
                                            "<td id='creditUse_td" + p + "'> <input type='text' readonly=''  class='form-control-sm' name='creditUse_txt" + p + "' id='creditUse_txt" + p + "' style='width: 125px;text-align: right;' ></td>" +
                                            "<td id='amtTopay_td" + p + "'> <input type='text' class='form-control-sm' name='amtTopay_txt" + p + "' id='amtTopay_txt" + p + "' style='width: 125px;text-align: right;' onblur='setAmtTopayTototal(" + p + ")' ></td>" +
                                            "<td id='totPayment_td" + p + "'> <input type='text' readonly='' class='form-control-sm' name='totPayment_txt" + p + "' id='totPayment_txt" + p + "' style='width: 125px;text-align: right;'  ></td>" +
                                            "</tr>";
                                    $('#my_data_table_payBill').append(str);
                                }
                            }
                            getselectedcurrncy(APaccount);
                        }
                    });
                } else {
                    $("#my_data_table_payBill tbody tr").remove();
                    for (var p = 0; p < 8; p++) {
                        var str = "<tr>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "</tr>";
                        $('#my_data_table_payBill').append(str);
                    }
                }
            }
            function setAmtTopayTototal(no){
                            var amtTopay= document.getElementById('amtTopay_txt' +no).value ;
                            amtTopay = parseFloat(amtTopay.replace(/[^0-9-.]/g, ''));
                            amtTopay = accounting.formatNumber(amtTopay, 2, ",");
                            document.getElementById('amtTopay_txt' +no).value =amtTopay;
                            document.getElementById('totPayment_txt' +no).value =amtTopay;
                //               alert(amtTopay);
            }
            function getselectedcurrncy(APaccount) {
                $.ajax({
                    url: '<?php echo base_url("Pay_bill_control/getselectedcurrncy"); ?>',
                    type: 'POST',
                    data: {
                        "APaccount": APaccount,
                    },
                    success: function (data) {
                        if (data == 'Apacc do not have currency') {

                        } else {
                            var json_value = JSON.parse(data);
                            document.getElementById('lbl_ex_rate').innerHTML = 'Exchange.Rate 1 ' + json_value[0]['curanSymble'] + '&nbsp;&nbsp;&nbsp;&nbsp; =';
                            document.getElementById('ex_rate').value = accounting.formatNumber(json_value[0]['rate'], 2, ",");
                            document.getElementById('curanSymble').value = json_value[0]['curanSymble'];

                        }
                        return;
                    }
                });
            }
            var amountDue = 0;
            var crdtUse = 0;
            var totPayment = 0;
                //                var totalPayment = 0;
            function is_checkStartCalculation(num) {
                var amt_due = document.getElementById('amtDue_txt' + num).value;
                amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
                document.getElementById('amtTopay_txt' + num).value = accounting.formatNumber(amt_due, 2, ",");
                document.getElementById('totPayment_txt' + num).value = accounting.formatNumber(amt_due, 2, ",");
                var vendor = document.getElementById('vender_txt' + num).value;

                if (document.getElementById('chk_bx' + num).checked) { //if checkse get the available credit
                    if (vendor != '' && vendor != 'null') {
                        $.ajax({
                            url: '<?php echo base_url("Pay_bill_control/getCreadits"); ?>',
                            type: 'POST',
                            data: {
                                "vendor": vendor,
                            },
                            success: function (data) {

                                if (data == 'vender Do not have creadit') {
                                    document.getElementById('creditUse_txt' + num).value = '0.00';
                                    document.getElementById('lblavailableBlance').innerHTML = '0.00';
                                    document.getElementById('numberOfCrdt').innerHTML = '';
                                } else {
                                    var json_value = JSON.parse(data);
                //                     alert(json_value['amount']);
                                    document.getElementById('lblavailableBlance').innerHTML = accounting.formatNumber(json_value['amount'], 2, ",");
                                    document.getElementById('numberOfCrdt').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b> ' + json_value['noOfcreadit'] + '</b>';
                                    if (json_value['noOfcreadit'] < 2) {
                //                         document.getElementById('creditUse_txt' + num).value = accounting.formatNumber(json_value['amount'], 2, ","); // temparary coment
                                        crdtUse += json_value['amount'];
                                        var amt_due = document.getElementById('amtDue_txt' + num).value;
                                        amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
                                        var creaditUse = parseFloat(json_value['amount']);
                                        amt_due = amt_due - creaditUse;
                //                         amountDue +=amt_due;// footer calculation
                                        document.getElementById('amtTopay_txt' + num).value = accounting.formatNumber(amt_due, 2, ",");
                                        var amtTopay = document.getElementById('amtTopay_txt' + num).value;
                                        amtTopay = parseFloat(amtTopay.replace(/[^0-9-.]/g, ''));
                                        var totalPay = amtTopay + parseFloat(json_value['amount']);
                                        totPayment += totalPay;
                                        document.getElementById('totPayment_txt' + num).value = accounting.formatNumber(totalPay, 2, ",");
                                    } else {
                //                         document.getElementById('creditUse_txt' + num).value = '0.00';// temparary coment
                                    }
                                }
                //                 calculateTotalPayments(num);
                //     amountDue += amt_due;
                //     crdtUse += creditUse;
                //     totPayment += totalPayment;
                //                 document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(crdtUse, 2, ",");
                                document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(totPayment, 2, ",");
                            }
                        });
                    }
                //     crdtUse = document.getElementById('creditUse_txt'+num).value;

                //     crdtUse = parseFloat(crdtUse.replace(/[^0-9-.]/g, ''));
                //     totalPayment = document.getElementById('creditUse_txt' + num).value;
                //     totalPayment = parseFloat(totalPayment.replace(/[^0-9-.]/g, ''));
                    amountDue += amt_due;

                //     alert('creditUse_txt' + num);
                //     crdtUse += crdtUse;
                //     totPayment += totalPayment;
                //     document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(crdtUse, 2, ",");
                } else {// unchecked. 
                    amountDue -= amt_due;
                    document.getElementById('creditUse_txt' + num).value = '0.00';
                    document.getElementById('totPayment_txt' + num).value = '0.00';
                    document.getElementById('amtTopay_txt' + num).value = '0.00';
                    document.getElementById('lblavailableBlance').innerHTML = '0.00';
                    document.getElementById('numberOfCrdt').innerHTML = '';
                }
                document.getElementById('lblamountDue').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(amountDue, 2, ",");
                document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(crdtUse, 2, ",");
                document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(totPayment, 2, ",");
            }

            function calcutate_TotPayment(no) {
                var amt_due = document.getElementById('amtDue_txt' + no).value;
                amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
                // alert(amt_due);

                // var creditUse = document.getElementById('creditUse_txt' + no).value;// temparary coment
                creditUse = parseFloat(creditUse.replace(/[^0-9-.]/g, ''));
                // alert(creditUse);

                var result = amt_due + creditUse;
                // alert(result);
                document.getElementById('totPayment_txt' + no).value = accounting.formatNumber(result, 2, ",");
            }
            var amt_due = 0;
            var creditUse = 0;
            var totalPayment = 0;
            function calculateTotalPayments(no) {
                amt_due = document.getElementById('amtDue_txt' + no).value;
                amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
                creditUse = document.getElementById('creditUse_txt' + no).value;
                creditUse = parseFloat(creditUse.replace(/[^0-9-.]/g, ''));
                totalPayment = document.getElementById('creditUse_txt' + no).value;
                totalPayment = parseFloat(totalPayment.replace(/[^0-9-.]/g, ''));
                amt_due += amt_due;
                creditUse += creditUse;
                totalPayment += totalPayment;
                document.getElementById('lblamountDue').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(amt_due, 2, ",");
                document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(creditUse, 2, ",");
                document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(totalPayment, 2, ",");
                // }
            }


        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!--/.box  comment By Dilan-->

<script>
                                        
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
            $('.date-picker2').datepicker({
                format: 'yyyy-mm-dd',
            });
            $('#dateConIcon').attr('class','fa fa-circle text-success');
            $('#dateConWord').html('Date Control is Active.');

        }else{
            $('.date-picker2').datepicker();
            $('#dateConIcon').attr('class','fa fa-circle text-danger');
            $('#dateConWord').html('Date Control is Inactive.');
        }

    });

</script>                          
                                    
<div id="approveModall" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Are you sure you want to delete?</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: left;">
                <p>Clicking YES will delete this transaction permanently.</p>
            </div>
            <div class="modal-footer">
                <center><a href="<?php echo base_url('Pay_bill_control/Delete/')."/".$pay1[0]->id;  ?>" ><button type="button" class="btn btn-danger" >YES</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center>
            </div>
        </div>
    </div>
</div>

<script>
    var lockdate = "";
    var locked = "";
    var postingdate = "";

    <?php
    if (isset($this->lockeddate[0])) {
        echo "lockdate='" . $this->lockeddate[0]->lockdate . "';";
        echo "locked='" . $this->lockeddate[0]->status . "';";
    }
    ?>

    <?php if(isset($this->lastpostingDate[0])){
        echo "postingdate='" . $this->lastpostingDate[0]->date . "';";
    }?>

    function parseDate(str) {
        var mdy = str.split('-');
        return new Date(mdy[0], mdy[1] - 1, mdy[2]);
    }

    function datediff(first, second) {
        return Math.round((second - first) / (1000 * 60 * 60 * 24));
    }

    function validateDate() {

        var dt = new Date();

        var dt2 = dt.getFullYear() + "-" + (dt.getMonth() + 1) + "-" + dt.getDate();
        var dt1 = $("#report_date").val();
        var diff = datediff(parseDate(dt2), parseDate(dt1));

        if (diff < 0) {
            /*$("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "You cannot backdate the transaction";

            $('#date').datepicker("setDate", dt2);
            return false;*/
        }

        var date = document.getElementById("report_date").value;
        if (date < lockdate && locked == 1) {
            $("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "Period Locked. Changes prior to and including " + lockdate + " are not permitted";

            return false;
        } else {
            return true;
        }

    }
</script>

<div id="errorModal2" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Validation Error</h4>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: center;">
                <p></p>
            </div>
            <div class="modal-footer">
                <center>
                    <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
                </center>
            </div>
        </div>
    </div>
</div>

<div id="errorModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: center;">
                <p></p>
            </div>
            <div class="modal-footer">
                <center>
                    <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
                </center>
            </div>
        </div>
    </div>
</div>

<script>

    function get_paymetAccountBalance() {
        var account = document.getElementById('paymentAcc').value;
        if (account != '') {
            $.ajax({
                url: '<?php echo base_url("Pay_bill_control/get_paymetAccountBalance"); ?>',
                type: 'POST',
                data: {
                    "account": account,
                },
                success: function (data) {
                    var json_value = JSON.parse(data);
                    var balaceAmo = json_value[0]['other1'];
                    if (balaceAmo > 0) {

                        balaceAmo = accounting.formatNumber(balaceAmo, 2);
                        document.getElementById('balance').value = balaceAmo;
                        $('#balance').css({ 'color': 'black'});
                    } else {

                        balaceAmo = accounting.formatNumber(balaceAmo, 2);
                        document.getElementById('balance').value = balaceAmo;
                        $('#balance').css({ 'color': 'red'});
                    }

                }

            });
        } else {
            document.getElementById('balance').value = '0.00';
            $('#balance').css({ 'color': 'black'});
        }

    }

    function getSerialNew(val){
        // return;
        $.ajax({
            url: '<?php echo base_url("Write_cheques_controll/generateSerial"); ?>',
            type: 'POST',
            data: {
                "bankAcc": val,
            },
            success: function (data) {
                var json_value = JSON.parse(data);
                
                if(json_value[0]['startIndex']=='' || json_value[0]['startIndex']==null){
                    
                    // $("#errorModal2").modal("show");
                    // document.getElementById("errormodal2").innerHTML     ="This account does not have a account code please update the account from chart of accounts master table to generate the serial number.<br/><br/><a href='<?php echo base_url();?>/Chatof_account_controll/selectUpdate/"+json_value[0]['accid']+"' target='_blank'><button class='btn btn-primary' type='button'>Open Account</button>";
                    // json_value[0]['startIndex']='';
                    // document.getElementById("chqserial").value	='';

                }else{
                    // document.getElementById("chqserial").value	=	json_value[0]['startIndex']+"-"+json_value[0]['max_id'];
                }
                document.getElementById("chequeno").value	=	json_value['nextchqno'];

            }
        });
    }

    function validatepostingDate() {
        var date = document.getElementById("report_date").value;
        if (date < postingdate) {
            $("#errorModal3").modal("show");
            document.getElementById("errormodal3").innerHTML = "Posting Date Locked. Changes prior to and including " + postingdate + " are not permitted";
            var date = (new Date()).toISOString().split('T')[0];
            document.getElementById("report_date").value = date;
            return false;
        } else {
            return true;
        }

    }

</script>