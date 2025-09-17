<?php
	/* ***********
	*
	* redesigned by MHP 2021/03
	*
	************* */
?>


<style>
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
	.flex{
		display:flex;
		justify-content :center;
		align-items:center;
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

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) MAIN-->
    <section class="content-header">
        <div class="col-sm-2 heading" style="padding-bottom:15px;width:160px !important;">
            <h1>
            <i class="fa  fa-map-marker fa-fw"></i>
            Bill
            <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-12 p-0 master-form-buttons pull-right" style="width:auto !important;">
            <a href="#" class="pull-right" style="margin:15px 0;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">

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

        <form autocomplete="off" id="bill" class="form-horizontal" action="<?php echo base_url('Bill_Controll/submitForm'); ?>" method="post" onsubmit="return checkEmpty();" onkeypress="return event.keyCode != 13;">

            <!-- header card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">

                <input type="hidden" class="form-control" name="id_areaList" id="id_areaList" >

                <?php echo form_error('id_areaList', '<div class="help-block validation_errors" style="color:red;"> ', '</div>'); ?>

                <?PHP
                    if($this->dateControlForm[5]->form == 'Bill'){

                    $backDate = $this->dateControlForm[5]->backDate;
                    $forwardDate = $this->dateControlForm[5]->forwardDate;
                    $isCheckckb = $this->dateControlForm[5]->isCheckckb;
                    }else{

                    $backDate =0;
                    $forwardDate =0;
                    $isCheckckb =0;
                    }
                ?>

                <!-- row 1 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-4">
                        <div class="form-group-sm ">
                        <label for="venName" class=" ">Vendor Name&nbsp; <span style="color:red;" >*</span>  </label>
                        <!--<div class="col-sm-8  ">-->
                        <select name="venName"  id="venName" class="form-control selectize" required="" onchange="set_venForGrid();addNewVender()" >
                            <option></option>
                            <?php if ($this->saveper[0]->vendorlist==1) { ?> <option >Add New</option> <?php } ?>
                            <option value="">Advance Search</option>
                            <?php
                            foreach ($venderList as $venders) {
                            ?>
                            <option  value="<?php echo $venders->venderName; ?>"><?php echo $venders->venderName; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('venName'); ?>
                        <span id="venError" style="color: red;"></span>
                        <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-3 hide">
                        <div class="form-group-sm">
                        <label for="class" class="">Class&nbsp;  </label>
                        <div class="">
                            <select name="class"  id="class" class="form-control " onchange="addNewClass();" >
                            <option></option>
                            <!--<option>Add New</option>-->
                            <?php
                            foreach ($classList as $list) {
                                ?>
                                <option <?php if($this->companyInfo['pref_class']==$list->className){echo 'selected';}?>  value="<?php echo $list->className; ?>"><?php echo $list->className; ?></option>
                                <?php
                            }
                            ?>
                            </select>
                            <?php echo form_error('class'); ?>
                        </div>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                        <label for="site" class="">Site&nbsp;<span style="color: red;">*</span></label>
                        <!--<div class="col-sm-8">-->
                        <select name="site" id="site" class="form-control" required onchange="addNewSite()">
                            <option></option>
                            <!--<option>Add New</option>-->
                            <?php if($_SESSION['session_user_data']['userAssignSite']>0){?>
                            <option disabled="true">Add New</option>
                            <?php }else{?>
                            <!--<option>Add New</option>-->

                            <?php }?>
                            <?php foreach ($siteList as $sites) { ?>
                            <option <?php if($this->companyInfo['pref_site']==$sites->siteName){echo 'selected';}?>  value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                            <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('site'); ?>
                        </div>

                    </div>

                    <div class="col-sm-2 hide">
                        <div class="form-group-sm">
                            <label for="load" class="">Load</label>
                            <select class="form-control" name="load" id="load" onchange="loadForm(this.value);">
                                <option></option>
                                <option value="Service PO">Service PO</option>

                                <?php if($this->pref_budget_control==1){ ?>
                                    <option value="Budget Request">Budget Request</option>
                                <?php } ?>

                            </select>
                        </div>

                        <input type="hidden" name="SPO_SerialNo" id="SPO_SerialNo">

                    </div>

                </div>

                <!-- row 2 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-4" style="">
                        <div class="form-group-sm">
                            <label for="add" class="">
                            Address &nbsp;
                            </label>
                            <!--<div class="col-sm-8">-->
                            <textarea id="address" name="address" class="form-control"
                            placeholder="address" style="width: 100%; height: 84px;"></textarea>
                            <?php // echo form_error('address'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="memo" class="">Memo</label>
                            <div class="">
                            <textarea style="width:100%;height: 84px;" type="text" class="form-control" name="memo" id="memo" placeholder="memo"></textarea>
                            <?php echo form_error('memo'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-2 col-sm-offset-1" style="">

                        <div class="form-group-sm">
                            <div class="">
                                <label for="serialNo" class="">Manual No</label>
                                <div class="">
                                    <input type="text" class="form-control" name="billNo2" id="billNo2" placeholder="Manual Bill No" value="" style="font-weight: bold" >
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group hide">
                            <label for="rep" class="col-sm-3 ">Rep&nbsp;  </label>
                            <div class="col-sm-9  ">
                                <select name="rep"  id="rep" class="form-control " >
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php
                                foreach ($repList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->cusName; ?>"><?php echo $list->cusName; ?></option>
                                    <?php
                                }
                                ?>
                                </select>
                                <?php echo form_error('rep'); ?>
                            </div>
                        </div>

                        <div class="form-group-sm">
                            <label for="APacc" class="">A/P Account<span style="color:red;">*</span></label>
                            <div class="">
                                <select name="APacc"  id="APacc" class="form-control " style="">

                                    <?php
                                    $APaccounts = $a_pAccount['rowCount'];
                                    for ($j = 0; $j < $APaccounts; $j++) {
                                        ?>
                                        <option data="" value="<?php echo $a_pAccount[$j]['value']; ?>"><?php echo $a_pAccount[$j]['text']; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('APacc'); ?>
                                <span id="APError" style="color: red;"></span>
                            </div>
                        </div>

                    </div>

                    <div class="col-sm-2" style="">

                        <div class="form-group-sm">
                            <label for="serialNo" class=" ">Bill No&nbsp;</label>
                            <div class="">
                            <input type="text" class="form-control" name="serialNo" id="serialNo" placeholder="serial No" value="<?php echo $serialNo[0]->max_id + 1; ?>" style="font-weight: bold; text-align:right;" readonly>
                            <?php echo form_error('name'); ?>
                            </div>
                        </div>

                        <div class=" hide">
                            <label for="serialNo" class="">Serial No&nbsp;</label>
                            <div class="">
                            <input type="text" class="form-control" name="serialNo2" id="serialNo2" placeholder="serial No" value="" style="font-weight: bold" >
                            </div>
                        </div>

                        <div class="form-group-sm">
                            <label for="Billdate" class="">Date &nbsp;<span style="color:red;" >*</span></label>
                            <div class="">
                            <input type="text" class="form-control date-picker" readonly="" value="<?php echo date('Y-m-d'); ?>" data-date-format="yyyy-mm-dd"  name="Billdate" id="Billdate" placeholder="" onchange="add_due_date();validateDate();validatepostingDate();">
                            <?php echo form_error('Billdate'); ?>
                            </div>
                        </div>



                    </div>

                </div>

                <!-- row 3 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-2">
                        <div class="form-group-sm" >
                            <label for="ship_id" class="">Ship No&nbsp;</label>
                            <div class="">
                                <select name="ship_no" id="ship_no" class="form-control">
                                    <option></option>
                                    <?PHP foreach($shiplist as $s_list){?>
                                    <option value="<?PHP echo $s_list->shipment_no;?>"><?PHP echo $s_list->shipment_no;?></option>
                                    <?PHP } ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-2">
                        <div class="form-group-sm">
                            <label for="duedate" class="">Due Date&nbsp;</label>
                            <div class="">
                            <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo date('Y-m-d'); ?>"  name="duedate" id="duedate" placeholder="">
                            <?php echo form_error('duedate'); ?>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- /header card -->

            <div class="col-sm-12 hidden">
                <div class="form-group">
                <label for="Amount" class="col-sm-2  hide">Amount In Words&nbsp;</label>
                <div class="col-sm-10">
                    <!--<input type="text" class="form-control" name="Amount" id="Amount" placeholder="amount">-->
                    <?php echo form_error('name'); ?>
                </div>
                </div>
            </div>


            <ul class="nav nav-tabs hidden">
                <li class="active"><a data-toggle="tab" href="#Expenses">Expenses</a></li>
                <!--<li><a data-toggle="tab" href="#aditionalInfo">Additional Info </a></li>-->
            </ul>


            <!-- <div id="Expenses" class="tab-pane fade in active"> -->
            <!-- grid card -->
			<div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">

                <div class=" panel panel-body well m-0">

                    <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">

                        <table id="my_data_table_3_bills" name="my_data_table_3_bill" class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;margin-bottom:10px;">

                            <colgroup>
                                <col width="20%"/>
                                <col width="15%"/>
                                <col width="22%"/>
                                <col width="23%"/>
                                <!-- <col width="15%"/> -->
                                <col width="17%"/>
                                <col width="3%"/>
                            </colgroup>

                            <thead style="background-color: white;" class="form-group-sm">

                                <tr>
                                    <th style="text-align:center;" >Account</th>
                                    <th style="text-align: center;">Amount</th>
                                    <th style="text-align: center;">Memo</th>
                                    <th style="text-align: center;">Vendor/Customer</th>
                                    <!-- <th style="text-align: center;">Class</th> -->
                                    <th style="text-align: center;"> Site</th>
                                    <th></th>
                                    <th class="hide" >userType</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                    $account = $accountCmbData['rowCount'];
                                    for ($i = 0; $i < 2; $i++) {
                                ?>

                                    <tr>

                                        <td id="account_td<?php echo $i; ?>" ><select name="account_se<?php echo $i; ?>" class="form-control-sm selectize" id="account_se<?php echo $i; ?>"  style="width: 100%;height:30px;" onchange="set_venForGrid2('<?php echo $i; ?>');loadVenderORcus('<?php echo $i; ?>');" >
                                            <option></option>

                                            <?php for ($j = 0; $j < $account; $j++) { ?>

                                            <option value="<?php echo $accountCmbData[$j]['value']; ?>"<?php ?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                            <?PHP } ?>

                                            <option></option>

                                            </select>
                                        </td>

                                        <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;height:30px;text-align: right;"  onchange="calculateTotAmount()" onblur="convertTo_decimalPlacess('amount_txt<?php echo $i; ?>')" </td><!--onkeydown="validateNumber(event)" >--><!-- onchange="calcRate('<?php // echo $i;               ?>')"  -->
                                        <td id="memo_t<?php echo $i; ?>"><input type="text" id="memo_td<?php echo $i; ?>" name="memo_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 100%;height:30px;"  > </td>

                                        <td id="vender_td<?php echo $i; ?>" ><select name="vender_cus_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 100%;height:30px;" >
                                            <option></option>
                                            <?PHP
                                            foreach ($ven_cusList as $row) {
                                                ?>
                                                <option data-type=""  value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                <?PHP
                                            }
                                            ?>
                                            </select>
                                        </td>

                                        <td hidden id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100%;height:30px;" >
                                            <option> </option>
                                            <?PHP
                                            foreach ($classList as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                <?PHP
                                            }
                                            ?>
                                            </select>
                                        </td>

                                        <td  id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100%;height:30px;" >
                                            <option></option>
                                            <?PHP
                                            foreach ($siteList as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                <?PHP
                                            }
                                            ?>
                                            </select>
                                        </td>

                                        <td id="delete_td" class="text-blue text-right">
                                            <button class="btn-grid-delete" id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>');
                                                calculateTotAmount();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                        </td>

                                        <td class="hide" id="userType_t<?php echo $i; ?>">
                                            <input type="hidden" id="serial_grid_<?php echo $i; ?>" name="serial_grid_<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  >
                                            <input type="hidden" id="up_grid_<?php echo $i; ?>" name="up_grid_<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  >

                                            <input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  >

                                            <!-- 2023/03/10 - Ja000748 -->
                                            <input type='text'  id='budget_request_headerId<?php echo $i; ?>'  name='budget_request_headerId<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                            <input type='text'  id='budget_request_serialNo<?php echo $i; ?>'  name='budget_request_serialNo<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                            <input type='text'  id='budget_request_gridId<?php echo $i; ?>'  name='budget_request_gridId<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >

                                        </td>

                                        <!--<td  hidden="" id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>-->


                                    </tr>

                                <?php
                                    }
                                ?>

                            </tbody>

                            <tfoot class="no-padding">

                                <tr style="">

                                    <td style="padding-top : 25px !important;">
                                        <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                                    </td>

                                    <td  class="text-center" style="padding-top : 7px !important;">
                                        <label for="totalamountpaid" class="">Total&nbsp;</label>
                                        <div class="">
                                            <input type="text" class="form-control" readonly="" name="totalamountpaid" id="totalamountpaid"  onchange="numToWords()" style="width: 171px;text-align:right; ">
                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');      ?>
                                            <?php echo form_error('totalamountpaid'); ?>
                                        </div>
                                    </td>

                                    <td colspan="3">
                                        <label  id="words" class=" " style="font-family: cursive;margin: 26px 0px 0px 38px;"> &nbsp;</label>
                                    </td>

                                </tr>

                            </tfoot>

                        </table>

                        <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right hidden " style="margin-top: -30px;"><i class="fa fa-eraser"></i> Add Lines</button>

                    </div>

                </div>

            </div>
            <!-- /grid card -->

            <!-- footer card -->
			<div class="box col-sm-12" style="border:none;padding: 0;box-shadow:none" >

                <!-- footer import -->
                <div class="row " style="padding: 15px 40px 0px 40px;">

                    <div class="col-sm-2" style="margin-bottom: 15px;">
                        <input type="checkbox" id="act_inact"> <button type="button" style="background-color: #eee;border-color: #eee;" class="btn" id="Purchase" disabled=""> Imports&nbsp; <i class="fa fa-arrow-right"></i></button>
                    </div>

                    <div id="importsHidModel" style="display: none;">

                        <div class="<?php //if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="expectDateM">
                            <label for="_Expectdate" id="_Expectdate" class=" "><?php //if($cusHList[0]->expDatetitle==""){ ?>Expected Date&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                            <input type="text" class="form-control date-picker" value="<?php //echo $to; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                            </div>
                            <?php echo form_error('expectdate'); ?>
                            <!--</div>-->
                        </div>

                        <div class="<?php //if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="dueDateM">
                            <label for="_duedate" id="_duedate" class=""><?php //if($cusHList[0]->dueDatetitle==""){ ?>Due Date&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                            <input type="text" class="form-control date-picker" value="<?php //echo $to; ?>" data-date-format="yyyy-mm-dd"  name="duedatep" id="duedate" placeholder="">

                            </div>
                            <?php echo form_error('duedate'); ?>
                        </div>

                        <div class="<?php //if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="fobM">
                            <label for="fob" id="fob" class=" "><?php //if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                            <input type="text" class="form-control" name="fob" id="fob" >
                            <?php echo form_error('fob'); ?>
                        </div>

                        <div class="<?php //if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="other1M">
                            <label for="other1" id="other1" class=" "><?php //if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                            <input type="text" class="form-control" name="other1" id="other1" >
                            <?php echo form_error('other1'); ?>
                        </div>

                        <div class="<?php //if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="other2M">
                            <label for="_other2" id="_other2" class=" "><?php //if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                            <input type="text" class="form-control" name="other2" id="other2" >
                            <?php echo form_error('other2'); ?>
                            <!--</div>-->
                        </div>

                    </div>

                </div>

                <div class="col-sm-2 hide">
                    <input type="text" name="Purchase_status" id="Purchase_status" value="Local">
                </div>

                <!-- footer input fields -->
				<div class="row " style="padding: 0px 40px 10px 40px;">

                    <div class="col-sm-6">

                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="currency1"class=" ">Ex.Rate&nbsp;  </label>
                                <!--                                        <label for="currency" class=" ">Currency &nbsp;</label>-->
                                <div class="input-group">
                                    <input type="text" class="form-control" readonly="" style="text-align:right" name="exRate" id="rate"  aria-describedby="sizing-addon1">
                                    <span class="input-group-addon" id="currency1"></span>
                                    <?php echo form_error('ex_rate'); ?>
                                </div>
                                <input type="hidden" name="currency" id="currency">
                                <!--                                        <input type="text" readonly="" class="form-control" name="currency"-->
                                <!--                                               id="currency">-->
                                <!--                                        --><?php //echo form_error('currency'); ?>
                            </div>
                        </div>

                        <!--                                <div class="col-sm-4">-->
                            <!--                                    <div class="form-group">-->
                            <!--                                        <label for="currency_md_txt" class="col-sm-4 ">Currency &nbsp;</label>-->
                            <!--                                        <div class="col-sm-8">-->
                            <!--                                            <select name="currency_md_txt"  id="currency_md_txt" class="form-control" onchange="addCurrency()">-->
                            <!--                                                <option></option>-->
                            <!--                                                <!--<option>Add New</option>-->
                            <!--                                                --><?php
                            //                                                foreach ($currency as $row) {
                            //                                                    ?>
                            <!---->
                            <!--                                                    <option value="--><?php //echo $row->curanSymble; ?><!--"--><?php
                            //                                                    if ($row->curanSymble == $_SESSION['session_user_data']['homeCurr']) {
                            //                                                        echo 'selected';
                            //                                                    }
                            //                                                    ?><!-- >--><?php //echo $row->curanSymble; ?><!--</option>-->
                            <!---->
                            <!--                                                    --><?php
                            //                                                }
                            //                                                ?>
                            <!--                                            </select>-->
                            <!--                                        </div>-->
                            <!--                                    </div>-->
                        <!--                                </div>-->

                        <div class="col-sm-2 hide">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="rate" class="">Rate&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" readonly="" class="form-control" style="text-align: right"
                                name="rate" id="rate" onchange="rateForDecimal()">
                                <?php echo form_error('rate'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <!--                                <div class="col-sm-4">-->
                            <!--                                    <div class="form-group">-->
                            <!--                                        <label for="exRate" class="col-sm-6 ">Exchange Rate&nbsp;</label>-->
                            <!--                                        <div class="col-sm-5">-->
                            <!--                                            <input type="text" readonly=""  style="text-align: right" class="form-control" value="--><?php //echo number_format($_SESSION['session_user_data']['rate'], '2', '.', ','); ?><!--" name="exRate" id="exRate" placeholder="">-->
                            <!--                                            --><?php //echo form_error('exRate'); ?>
                            <!--                                        </div>-->
                            <!--                                    </div>-->
                        <!--                                </div>-->

                    </div>

                    <div class="col-sm-6">

                        <div class="box-footer p-0" >

                            <div class="col-sm-12 p-0 btn-toolbar pull-right" style="margin-top:10px;">

                                <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                                <?php // if ($savePremision) { ?>
                                <button type="submit" value="print_preview" id="print_preview" onclick="//document.getElementById('bill').target='_blank'"  name="print_preview" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i> Save & Print</button>
                                <button type="submit" value="sv_c"  onclick="document.getElementById('bill').target=''"  name="save_close" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Save & Close</button>
                                <button type="submit"  value="sv_nw"  onclick="document.getElementById('bill').target=''"  name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Save & New</button>
                                <?php // } else {
                                ?>
                                <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                                <?php // }
                                ?>

                            </div>

                        </div>

                    </div>

                </div>



                <input type="hidden" value="2"  class="form-control"  name="rowCount" id="rowCount" >
                <input type="hidden"  class="form-control"  name="txtAccountType" id="txtAccountType" >
                <input type="hidden"  class="form-control"  name="txtuserType" id="txtuserType" >

            </div>
            <!-- /footer card -->

        </form>


        <!--==================================================================================Models====================================-->
        <!--======================model Site============================-->
        <div class="modal fade sitesModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="sitesModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content center ">

                    <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Site List</h4>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="modSite" class="col-sm-3 ">Site Name &nbsp;</label>
                            <div class="col-sm-8">
                            <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="sitename" id="sitename" placeholder="">
                            <span id="errorMsg4"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="telophone" class="col-sm-3 ">Telephone &nbsp;

                            </label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="telophone" id="telophone" placeholder="" >

                            </div>
                        </div>
                        <div class="form-group">
                            <label for="siteadd" class="col-sm-3 ">
                            Address
                            </label>
                            <div class="col-sm-8">
                            <textarea id="siteadd" name="siteadd" class="form-control" placeholder="address"  ></textarea>

                            </div>
                        </div>
                        <div class="form-group">
                            <label for="k" id="f" class="col-sm-3 ">&nbsp;</label>
                            <div class="col-sm-8 ">
                            <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- ">&nbsp;</label>
                            </div>
                        </div>

                    </div>

                    <div class="flex-columns" >
                    <div class=" modal-footer">
                        <!--<div class="navbar-header">-->
                        <div class="col-sm-8">
                        <button type="button"  id="btnSavesite" name="btnSavesite" class="btn btn-info oredrBy "  onclick="saveSitePopup()" ><i class="fa fa-arrow-circle-up"></i> Save</button>
                        <button type="button"   class="btn btn-default" data-dismiss="modal">Close</button>
                        <!--                                </div>-->
                        </div>
                    </div>
                    </div>

                </div>

            </div>
        </div>

        <form id="ClassModal_form" class="form-horizontal">
            <div class="modal fade ClassModal " tabindex="-1" data-backdrop="static" data-keyboard="false"
                    id="ClassModal" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center ">

                        <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Class List</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="class_name" class="col-sm-3 ">Class Name &nbsp;<span
                                style="color: red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="class_name" id="class_name"
                                    placeholder=" class name">
                                    <span id="errorMsg"></span>
                                </div>
                            </div>

                            <!--                                <div class="form-group">
                            <label for="desc" class="col-sm-3 ">
                            Description &nbsp;
                            </label>
                            <div class="col-sm-8">
                            <textarea id="desc" name="desc" class="form-control" placeholder="description"  ></textarea>

                                </div>
                            </div>-->
                            <div class="form-group">
                                <label for="k" id="f" class="col-sm-3 ">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lblClassDetails" id="lblClassDetails" class="col-sm- ">
                                    &nbsp;</label>
                                </div>
                            </div>

                            <div class="flex-columns">
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button" id="btnSaveClass" name="btnSaveClass"
                                        class="btn btn-info oredrBy " onclick="saveClassPopup('save&new')"><i
                                        class="fa fa-arrow-circle-up"></i> Save & New
                                        </button>
                                        <button type="button" id="btnSaveClass" class="btn btn-success "
                                        onclick="saveClassPopup('save&Close')"><i
                                        class="fa fa-arrow-circle-up"></i> Save & Close
                                        </button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
        <!--==================================================================================Models End====================================-->

        <!--======================model Vender List============================-->

        <!--</div>-->
        <!--==================================================================================Models====================================-->

        <script>


            function saveClassPopup(btnType) {
              var classname = document.getElementById("class_name").value;
              //                    var desc = document.getElementById("desc").value;//
              if (classname != '') {
                $.ajax({
                  url: "<?php echo base_url("Purches_requsisition_Control/saveClassPopup"); ?>",
                  type: 'POST',
                  data: {
                    "classname": classname,
                    //                                "desc": desc,
                  },
                  success: function (data) {
                    if (data === 'exist') {
                      document.getElementById('lblClassDetails').innerHTML = '<span class="errorMsg">Class Name Already Exist</span>';
                      document.getElementById('lblClassDetails').style.color = "Red";
                      $(".errorMsg").fadeOut(3000);

                    } else {
                      if (data == 'TRUE') {
                        document.getElementById('lblClassDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                        document.getElementById('lblClassDetails').style.color = "Green";
                        $(".errorMsg").fadeOut(3000);
                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                        var mySelect = document.getElementById('class');
                        newOption = document.createElement('option');

                        if (typeof newOption.innerText === 'undefined') {
                          newOption.textContent = classname;
                        }
                        else {
                          newOption.innerText = classname;
                        }
                        mySelect.appendChild(newOption);
                        document.getElementById("ClassModal_form").reset();
                        //                                        document.getElementById("class_name").value = '';
                        //                                        document.getElementById("desc").value = '';
                        document.getElementById("class").value = classname;
                        if (btnType === 'save&Close') {
                          $('#ClassModal').modal('hide');
                        }
                      } else {

                      }
                    }
                    return;
                  }
                });
              } else {
                //                        alert('name Requird...');
                document.getElementById('lblClassDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                document.getElementById('lblClassDetails').style.color = "Red";
                $(".errorMsg").fadeOut(3000);
              }
            }
            function add_due_date() {
              var Billdate = $('#Billdate').val();
              $('#duedate').val(Billdate);
            }

            function addNewVender() {
              if ($("#venName :selected").text() == 'Add New') {
                document.getElementById('lblVenderListDetails').innerHTML = '';
                $('#venderModalNew').modal('show');
              }
              getUserOtherDetails();
              rateForDecimal();
            }

            function saveVenderPopup(btnType) {
              var cus = document.getElementById("customer_mod_txt").value;
              var code = document.getElementById("code_md_txt").value;
              var companyName = document.getElementById("companyName_md_txt").value;
              var currency = document.getElementById("currency_md_txt").value;
              var contact = document.getElementById("contact_md_txt").value;
              var phone = document.getElementById("phone_md_txt").value;
              var fax = document.getElementById("Fac_md_txt").value;
              var email = document.getElementById("Email_md_txt").value;
              var address = document.getElementById("address_mdtxt").value;
              var terms = document.getElementById("mod_terms").value;
              var vatNo = document.getElementById("vat_no").value;
              var satNo = document.getElementById("sat_no").value;
              var creadit_lim = document.getElementById("crid_lim").value;

              if (cus != '') {
                //                     var status1 = isCustomerExist();// call
                //                       if (status1 ==='true') {
                if (contact != '') {
                  if (phone != '') {
                    if (email != '') {
                      if (currency != '') {
                        if (status == 'exist') {
                          document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Vender already Exist Plsase Enter Another Name</span>';
                          document.getElementById('lblVenderListDetails').style.color = "Red";
                          $(".errorMsg").fadeOut(3000);
                        } else {
                          if (emailValid == 'not_valid') {
                            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter valid email</span>';
                            document.getElementById('lblVenderListDetails').style.color = "Red";
                            $(".errorMsg").fadeOut(3000);

                          } else {
                            $.ajax({
                              url: "<?php echo base_url("Purches_requsisition_Control/saveVenderPopup"); ?>",
                              type: 'POST',
                              data: {
                                "cus": cus,
                                "code": code,
                                "companyName": companyName,
                                "currency": currency,
                                "contact": contact,
                                "phone": phone,
                                "fax": fax,
                                "email": email,
                                "address": address,
                                "terms": terms,
                                "vatNo": vatNo,
                                "satNo": satNo,
                                "creadit_lim": creadit_lim,
                              },
                              success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                  document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                  document.getElementById('lblVenderListDetails').style.color = "Green";
                                  $(".errorMsg").fadeOut(3000);
                                  //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                  var mySelect = document.getElementById('venName'); // form Customer Combo box
                                  var adrs = document.getElementById('address'); // form Customer Combo box
                                  newOption = document.createElement('option');
                                  AddressnewOption = document.createElement('option');
                                  //                                                            AddressnewOption = document.createElement('option');

                                  if (typeof newOption.innerText === 'undefined')
                                  {
                                    newOption.textContent = cus;
                                  }
                                  else
                                  {
                                    newOption.innerText = cus;
                                  }
                                  if (typeof AddressnewOption.innerText === 'undefined')
                                  {
                                    AddressnewOption.textContent = address;
                                  }
                                  else
                                  {
                                    AddressnewOption.innerText = address;
                                  }

                                  mySelect.appendChild(newOption);
                                  adrs.appendChild(AddressnewOption);
                                  document.getElementById("vendormod").reset();
                                  document.getElementById('venName').value = cus;
                                  document.getElementById('address').value = address;
                                  document.getElementById('currency').value = currency;
                                  getCurrencyRate(currency);

                                  if (btnType === 'save&Close') {
                                    $('#venderModal').modal('hide');
                                  }


                                } else {
                                  document.getElementById("vendormod").reset();

                                }
                                return;
                              }
                            });
                          }
                        }
                      } else {
                        document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Currency</span>';
                        document.getElementById('lblVenderListDetails').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);

                      }
                    } else {
                      document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Email</span>';
                      document.getElementById('lblVenderListDetails').style.color = "Red";
                      $(".errorMsg").fadeOut(3000);
                    }


                  } else {
                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Phone no</span>';
                    document.getElementById('lblVenderListDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                  }

                } else {
                  document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Contact</span>';
                  document.getElementById('lblVenderListDetails').style.color = "Red";
                  $(".errorMsg").fadeOut(3000);
                }

                //}

              } else {
                //                        alert('name Requird...');
                document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Vender name</span>';
                document.getElementById('lblVenderListDetails').style.color = "Red";
                $(".errorMsg").fadeOut(3000);
              }
            }

            var item_row = $('#my_data_table_3_bills tbody tr').length; // get the length of thr table

            $('#addLines').click(function () {
              addLineNew();
            });

            function addLineNew(){
                item_row++;

                $('#tblRowCounting1').html(item_row);
                $('#tblRowCounting2').html(item_row);
                var table = document.getElementById("my_data_table_3_bills");
                var row = table.insertRow(item_row);
                $("#my_data_table_3_bills tbody").append(row);
                var cell1 = row.insertCell(0);
                cell1.id = 'account_td' + (item_row - 1);
                var cell2 = row.insertCell(1);
                cell2.id = 'amout_td' + (item_row - 1);
                var cell3 = row.insertCell(2);
                cell3.id = 'memo_t' + (item_row - 1);
                var cell4 = row.insertCell(3);
                cell4.id = 'vender_td' + (item_row - 1);
                var cell5 = row.insertCell(4);
                cell5.id = 'class_td' + (item_row - 1);
                var cell6 = row.insertCell(5);

                cell6.id = 'site_td' + (item_row - 1);


                var cell7 = row.insertCell(6);
                cell7.id = 'delete_td' + (item_row - 1);
                cell7.class = 'text-blue text-right';
                cell7.style ='text-align:right;';
                var cell8 = row.insertCell(7);
                cell8.id = 'userType_t' + (item_row - 1);
                //                        cell7.hidden="true";

                cell1.innerHTML = "<select name='account_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='account_se" + (item_row - 1) + "' onchange='loadVenderORcus(" + (item_row - 1) + ");addNewClass();set_venForGrid2(" + (item_row - 1) + ");checkAccountType(" + (item_row - 1) + ");/* 2023/03/17 - Ja000753 */'  style='width:100%;height:30px;'  ><option></option><?php
                $account = $accountCmbData['rowCount'];
                for ($j = 0; $j < $account; $j++) {
                    ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                    cell2.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onchange='calculateTotAmount()'  onblur='convertTo_decimalPlacess(\"amount_txt" + (item_row - 1) + "\");' >"; //"amount_txt+(item_row - 1)+"
                    'calcRate(" + (item_row - 1) + ")'
                    cell3.innerHTML = "<input type='text' id='memo_td" + (item_row - 1) + "' name='memo_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width:100%;height:30px;'  >";
                    cell4.innerHTML = "<select name='vender_cus_se" + (item_row - 1) + "' class='form-control-sm ab selectize' id='vender_cus_se" + (item_row - 1) + "'  style='width:100%;height:30px;' onchange='isVenORcustomer(" + (item_row - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                    cell5.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width:100%;height:30px;' > <option> </option><?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                    cell6.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab selectize' id='site_se" + (item_row - 1) + "'  style='width:100%;height:30px;' > <option> </option><?php foreach ($siteList as $row) { ?><option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?></select>";
                    cell7.innerHTML = "<button class='btn-grid-delete' id='btn_delete' name='btn_delete' type='button'onclick='deleteTableRow(" + (item_row - 1) + ");calculateTotAmount();' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button>";
                    cell8.innerHTML = "<input type='hidden' id='up_grid_" + (item_row - 1) + "'  name='up_grid_" + (item_row - 1) + "' /> <input type='hidden' id='serial_grid_" + (item_row - 1) + "'  name='serial_grid_" + (item_row - 1) + "' />  <input type='text'  id='userType_txt" + (item_row - 1) + "'  name='userType_txt" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                    //                        cell7.innerHTML = "<input type='text' id='memo_td<?php echo $i; ?>' name='memo_td<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' onchange='isVenORcustomer("<?php echo $i; ?>")' style='font-size: 9;width: 200px;'  >";

                    // 2023/03/10 - Ja000748 - Budget Request Loading
                    cell8.innerHTML += "<input type='text'  id='budget_request_headerId" + (item_row - 1) + "'  name='budget_request_headerId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                    cell8.innerHTML += "<input type='text'  id='budget_request_serialNo" + (item_row - 1) + "'  name='budget_request_serialNo" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                    cell8.innerHTML += "<input type='text'  id='budget_request_gridId" + (item_row - 1) + "'  name='budget_request_gridId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";

                    cell8.hidden = true;
                    cell5.hidden = true;

                    $('#rowCount').val(item_row);
                    $('.selectize').select2();
                };
                function deleteTableRow(num) {
                    //                        if (num < 3) {
                    document.getElementById('account_se' + num).value = '';
                    document.getElementById('amount_txt' + num).value = '';
                    document.getElementById('memo_td' + num).value = '';
                    document.getElementById('vender_cus_se' + num).value = '';
                    document.getElementById('class_se' + num).value = '';
                    document.getElementById('userType_txt' + num).value = '';
                    document.getElementById('site_se' + num).value = '';

                    // 2023/03/10 - Ja000748 - Budget Request Loading
                    $("#budget_request_headerId" + num).val('');
                    $("#budget_request_serialNo" + num).val('');
                    $("#budget_request_gridId" + num).val('');

                    $("#up_grid_"+num).val('');
                    $("#serial_grid_"+num).val('');
                    $('.selectize').select2();
                    refreshAllSelect();
                    //                        } else {
                    //                            document.getElementById("my_data_table_3_bill").deleteRow(+num);
                    //                            item_row--;
                    //                            $('#rowCount').val(item_row);
                    //                        }
                }
                function addNewSite() {
                    if ($("#site :selected").text() == 'Add New') {
                    document.getElementById('lblsiteDetails').innerHTML = '';
                    $('#sitesModal').modal('show');
                    }

                    var tableSize = $('#my_data_table_3_bills tbody tr').length;
                    var site = $("#site :selected").text();
                    //                            alert(tableSize);


                    for (var i = 0; i < tableSize; i++) {
                        var items = document.getElementById('account_se' + i).value;
                        //                        alert(objDDl);

                        if (items != "" && document.getElementById('site_se' + i).value==''){
                            document.getElementById('site_se' + i).value = site;
                        } else {
                            continue;
                        }

                    }

                    refreshAllSelect();
                }
                function addNewClass() {
                    if ($("#class :selected").text() == 'Add New') {
                    document.getElementById('lblClassDetails').innerHTML = '';
                    $('#ClassModal').modal('show');
                    }
                    var tableSize = $('#my_data_table_3_bills tbody tr').length;
                    var clz = $("#class :selected").text();
                    var st = $("#site :selected").text();
                    //                            alert(tableSize);


                    for (var i = 0; i < tableSize; i++) {
                    var items = document.getElementById('account_se' + i).value;
                    //                        alert(objDDl);

                    if (items != "")
                    {
                        if(document.getElementById('class_se' + i).value==''){
                        document.getElementById('class_se' + i).value = clz;
                        }

                        if(document.getElementById('site_se' + i).value==''){
                        document.getElementById('site_se' + i).value = st;
                        }
                    } else {
                        continue;
                    }

                    }
                    refreshAllSelect();
                }
                function checkEmptyFielss() {
                    var status = 'false';
                    if (validateDate()) {

                    } else {
                    return false;
                    }

                    if (validatepostingDate()) {

                    } else {
                        return false;
                    }

                    var tableSize = $('#my_data_table_3_bills tbody tr').length;
                    var vender = document.getElementById('venName').value;
                    var AP_acc = document.getElementById('APacc').value;
                    var Bill_date = document.getElementById('Billdate').value;
                    var bill_No = document.getElementById('billNo').value;
                    //                        if (vender == "") {
                    ////                            if (vender == 'Select') {
                    //                            alert('Please Enter Vender.');
                    //                            return false;
                    ////                            }
                    //                        } else
                    if (AP_acc == "") {
                    alert('Please Enter A/P Account.');
                    return false;
                    } else if (Bill_date == "") {
                    alert('Please Enter Bill Date.');
                    return false;
                    } else {
                    for (var i = 0; i < tableSize; i++) {
                        var ven_cus = document.getElementById('vender_se' + i);
                        var objDDl = document.getElementById('account_se' + i);
                        var amount = document.getElementById('amount_txt' + i).value;
                        if (objDDl.options[objDDl.selectedIndex].value != "")
                        {
                        if (amount == "") {
                            alert('Please Enter Amount.');
                            return false;
                            status = 'false';
                        }
                        if (ven_cus.options[ven_cus.selectedIndex].value === "") {
                            //                                        if (ven_cus.options[ven_cus.selectedIndex].value ==='Select') {
                            alert('Please Select Vender / Customer');
                            return false;
                            status = 'false';
                            //                                        }
                        }
                        else {
                            status = 'true';
                        }
                        } else {
                        continue;
                        }
                    }
                    if (status == 'true') {
                        //                                alert('insert data');
                        return true;
                    } else {
                        alert('Add at least one item to save');
                        return false;
                    }
                    }
                }
                function loadVenderORcus(no) {
                    //                        document.getElementById('amount_txt' + no).value = '';
                    var total = document.getElementById('totalamountpaid').value;
                    total = parseFloat(total.replace(/[^0-9-.]/g, ''));
                    var amount = document.getElementById('amount_txt' + no).value;
                    amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    if (total > 0) {
                    total = total - amount;
                    document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                    document.getElementById('amount_txt' + no).value = '';

                    } else {
                    document.getElementById('amount_txt' + no).value = '';

                    }
                    document.getElementById('memo_td' + no).value = '';
                    document.getElementById('class_se' + no).value = '';
                    var cmbAccSelectVal = document.getElementById('account_se' + no).value;
                    if (cmbAccSelectVal != "") {
                    calculateTotAmount();
                    } else {
                    document.getElementById('amount_txt' + no).value = 0;
                    calculateTotAmount();
                    }
                    var res = cmbAccSelectVal.split(":"); // split the ":"
                    var count = res.length - 1;
                    var accountName = res[count ]; // this accountName variable get the last account name it meens get the sub account name.
                    document.getElementById('vender_cus_se' + no).innerHTML = "";

                    if (cmbAccSelectVal != '') {

                    $.ajax({
                        url: '<?php echo base_url("Bill_Controll/getVenderORcusDetails"); ?>',
                        type: 'POST',
                        data: {
                        "accountName": accountName,
                        },
                        success: function (data) {
                        //                                alert(data);
                        var json_value = JSON.parse(data);
                        var str = "<option value=''>Select</option>";
                        document.getElementById('txtAccountType').value = json_value[1];
                        for (var i = 0; i < json_value[0].length; i++) {
                            str += "<option data-type=" + json_value[0][i].Type + " value='" + json_value[0][i].ven_cus + "'>" + json_value[0][i].ven_cus + "</option> ";
                        }
                        document.getElementById('vender_cus_se' + no).innerHTML = str;
                        }
                    });
                    return;

                    } else {
                    var total = document.getElementById('totalamountpaid').value;
                    var amount = document.getElementById('amount_txt' + no).value;
                    total = parseFloat(total.replace(/[^0-9-.]/g, ''));
                    amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    if (total > 0) {
                        total = total - amount;
                        document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                        document.getElementById('amount_txt' + no).value = '';

                    } else {
                        document.getElementById('amount_txt' + no).value = '';

                    }
                    }
                }
                //                    function loadVenderORcus(no) {
                //                        var cmbAccSelectVal = document.getElementById('account_se' + no).value;
                //                        var res = cmbAccSelectVal.split(":"); // split the ":"
                //                        var count = res.length - 1;
                //                        var accountName = res[count ]; // this accountName variable get the last account name it meens get the sub account name.
                //                        document.getElementById('vender_cus_se' + no).innerHTML = "";
                //                        $.ajax({
                //                            url: '<?php echo base_url("Bill_Controll/getVenderORcusDetails"); ?>',
                //                            type: 'POST',
                //                            data: {
                //                                "accountName": accountName,
                //                            },
                //                            success: function (data) {
                ////                                alert(data);
                //                                var json_value = JSON.parse(data);
                //                                var str = "<option value=''>Select</option>";
                //                                document.getElementById('txtAccountType').value = json_value[1];
                //                                for (var i = 0; i < json_value[0].length; i++) {
                //                                    str += "<option data-type=" + json_value[0][i].Type + " value='" + json_value[0][i].ven_cus + "'>" + json_value[0][i].ven_cus + "</option> ";
                //                                }
                //                                document.getElementById('vender_cus_se' + no).innerHTML = str;
                //                            }
                //                        });
                //                        return;
                //                    }


                function numToWords3() {

                    var NUMBER2TEXT = {
                    ones: ['', ' One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'],
                    tens: ['', '', 'Twenty', 'Thirty', 'Fourty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'],
                    sep: ['', ' Thousand ', ' Million ', ' Billion ', ' Trillion ', ' Quadrillion ', ' Quintillion ', ' Sixtillion ']
                    };

                    (function (ones, tens, sep) {

                    var input = document.getElementById('totalamountpaid'),
                    output = document.getElementById('words');

                    //                            function aaa() {
                    //                            input.onchange = function () {
                    var val = input.value,
                    arr = [],
                    arr2 = [],
                    str = '',
                    i = 0;

                    if (val.length === 0) {
                        output.textContent = 'No amount paid';
                        return;
                    }

                    val = val.replace(/,/g, '');
                    if (isNaN(val)) {
                        output.textContent = 'Invalid input.';
                        return;
                    }


                    val = val.toString();

                    var valArray = val.split('\.', 2); //splits val into two seperate integers, whole numbers and decimals, in an array.
                    //                                alert(valArray);

                    val = valArray[1]; //this is the whole number
                    var val2 = valArray[0]; //this should be the decimals

                    if (val2 != null && val2 != '') {


                    }
                    else {
                        var str2 = 'Zero';
                    }

                    while (val) {
                        arr.push(val % 1000);
                        val = parseInt(val / 1000, 10);
                    }

                    while (arr.length) {
                        str = (function (a) {
                        var x = Math.floor(a / 100),
                        y = Math.floor(a / 10) % 10,
                        z = a % 10;

                        return (x > 0 ? ones[x] + '  Hundred ' : '') +
                        (y >= 2 ? tens[y] + ' ' + ones[z] : ones[10 * y + z]);
                        })(arr.shift()) + sep[i++] + str;
                    }

                    if(str==""){str="Zero";}
                    output.textContent += str + ' cents Only ' ;
                    //                            };

                    })(NUMBER2TEXT.ones, NUMBER2TEXT.tens, NUMBER2TEXT.sep);
                    //                    });
                }

                function numToWords2() {

                    var NUMBER2TEXT = {
                    ones: ['', ' One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'],
                    tens: ['', '', 'Twenty', 'Thirty', 'Fourty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'],
                    sep: ['', ' Thousand ', ' Million ', ' Billion ', ' Trillion ', ' Quadrillion ', ' Quintillion ', ' Sixtillion ']
                    };

                    (function (ones, tens, sep) {

                    var input = document.getElementById('totalamountpaid'),
                    output = document.getElementById('words');

                    //                            function aaa() {
                    //                            input.onchange = function () {
                    var val = input.value,
                    arr = [],
                    arr2 = [],
                    str = '',
                    i = 0;

                    if (val.length === 0) {
                        output.textContent = 'No amount paid';
                        return;
                    }

                    val = val.replace(/,/g, '');
                    if (isNaN(val)) {
                        output.textContent = 'Invalid input.';
                        return;
                    }


                    val = val.toString();

                    var valArray = val.split('\.', 2); //splits val into two seperate integers, whole numbers and decimals, in an array.
                    //                                alert(valArray);

                    val = valArray[0]; //this is the whole number
                    var val2 = valArray[1]; //this should be the decimals

                    if (val2 != null && val2 != '') {


                    }
                    else {
                        var str2 = 'Zero';
                    }

                    while (val) {
                        arr.push(val % 1000);
                        val = parseInt(val / 1000, 10);
                    }

                    while (arr.length) {
                        str = (function (a) {
                        var x = Math.floor(a / 100),
                        y = Math.floor(a / 10) % 10,
                        z = a % 10;

                        return (x > 0 ? ones[x] + '  Hundred ' : '') +
                        (y >= 2 ? tens[y] + ' ' + ones[z] : ones[10 * y + z]);
                        })(arr.shift()) + sep[i++] + str;
                    }

                    if(str==""){str="Zero";}
                    output.textContent = str + ' Rupees ' ;
                    //                            };

                    })(NUMBER2TEXT.ones, NUMBER2TEXT.tens, NUMBER2TEXT.sep);
                    //                    });
                }

                ///-------------------------------------------------------------------------------------
                //                    $(document).ready(function () {
                function numToWords() {
                    //-----------EDIT BY NUSHKY---------------//

                    numToWords2();
                    numToWords3();

                    return false;

                    //---------------------------------------


                    var NUMBER2TEXT = {
                    ones: ['', ' One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'],
                    tens: ['', '', 'Twenty', 'Thirty', 'Fourty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'],
                    sep: ['', ' Thousand ', ' Million ', ' Billion ', ' Trillion ', ' Quadrillion ', ' Quintillion ', ' Sixtillion ']
                    };

                    (function (ones, tens, sep) {

                    var input = document.getElementById('totalamountpaid'),
                    output = document.getElementById('words');

                    //                            function aaa() {
                    //                            input.onchange = function () {
                    var val = input.value,
                    arr = [],
                    arr2 = [],
                    str = '',
                    i = 0;

                    if (val.length === 0) {
                        output.textContent = 'No amount paid';
                        return;
                    }

                    val = val.replace(/,/g, '');
                    if (isNaN(val)) {
                        output.textContent = 'Invalid input.';
                        return;
                    }


                    val = val.toString();

                    var valArray = val.split('\.', 2); //splits val into two seperate integers, whole numbers and decimals, in an array.
                    //                                alert(valArray);

                    val = valArray[0]; //this is the whole number
                    var val2 = valArray[1]; //this should be the decimals

                    if (val2 != null && val2 != '') {
                        //                                    convert the decimals here
                        var str2 = '';
                        //-------------------------edit by Dilan-----------
                        //                                    while (arr.length) {
                        //                                    str2 = (function (a) {
                        //                                        var x = Math.floor(a / 100),
                        //                                                y = Math.floor(a / 10) % 10,
                        //                                                z = a % 10;
                        //
                        //                                        return (x > 0 ? ones[x] + '  Hundred ' : '') +
                        //                                                (y >= 2 ? tens[y] + ' ' + ones[z] : ones[10 * y + z]);
                        //                                    })(arr.shift()) + sep[i++] + str2+'cents';
                        //                                }
                        //------------------------------------

                        while (val2) {
                        arr.push(val2 % 1000);
                        val2 = parseInt(val2 / 1000, 10);
                        }

                        while (arr.length) {
                        str2 = (function (a) {
                            var x = Math.floor(a / 100),
                            y = Math.floor(a / 10) % 10,
                            z = a % 10;

                            return (x > 0 ? ones[x] + '  Hundred ' : '') +
                            (y >= 2 ? tens[y] + ' ' + ones[z] : ones[10 * y + z]);
                        })(arr.shift()) + sep[i++] + str2;
                        }

                        if(str2=='' || str2==null){str2="Zero";}

                    }
                    else {
                        var str2 = 'Zero';
                    }

                    while (val) {
                        arr.push(val % 1000);
                        val = parseInt(val / 1000, 10);
                    }

                    while (arr.length) {
                        str = (function (a) {
                        var x = Math.floor(a / 100),
                        y = Math.floor(a / 10) % 10,
                        z = a % 10;

                        return (x > 0 ? ones[x] + '  Hundred ' : '') +
                        (y >= 2 ? tens[y] + ' ' + ones[z] : ones[10 * y + z]);
                        })(arr.shift()) + sep[i++] + str;
                    }



                    output.textContent = str + ' Rupees ' + str2 + ' cents Only';
                    //                            };

                    })(NUMBER2TEXT.ones, NUMBER2TEXT.tens, NUMBER2TEXT.sep);
                    //                    });
                }
                ///-------------------------------------------------------------------------------------
                //                    var total = 0;
                function calculateTotAmount() {
                    var total = 0;
                    //                        var account
                    var tableSize = $('#my_data_table_3_bills tbody tr').length;
                    for (var i = 0; i < tableSize; i++) {
                    var account = $("#account_se" + i + " :selected").text()
                    //                            var account = document.getElementById('account_se' +i).value;
                    var totAmout = document.getElementById('amount_txt' + i).value;
                    document.getElementById('amount_txt' + i).value = accounting.formatNumber(totAmout, 2, ",");

                    if (account != "") {
                        if (totAmout != '') {
                        total += parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                        } else {
                        continue;
                        }
                    } else {
                        continue;
                    }
                    }
                    $('#totalamountpaid').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    numToWords();
                    //                            $('#subTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    //                            $('#txtTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    //                            $('#txtVat').val('0.00');
                    //                            $('#txtNbt').val('0.00');
                }
                function isVenORcustomer(no) {// this function in data table user select vender/customer combobox get is selected one is vender or customer
                    //                        alert('call');
                    var userType = $('#vender_cus_se' + no).find(':selected').attr('data-type');//--attr('data-type')-- 'data-type' is I add the new attribute for vender_cus_se combobox
                    document.getElementById('userType_txt' + no).value = userType;                                                                 //data-type=""  in vender_cus_se combobox

                }
                function convertTo_decimalPlacess(position) {
                    //                        alert(position);
                    var amount = document.getElementById(position).value;
                    //                        alert(amount);
                    amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));

                    amount = parseFloat(amount);
                    document.getElementById(position).value = '';
                    amount = accounting.formatNumber(amount, 2, ",");
                    document.getElementById(position).value = amount;
                }



        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->



    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->


<script>


        var dataTable1;
        var BudgetRequestLoadingTable;

        window.onload=function () {
            $('#rowCount').hide();
            $('#txtAccountType').hide();
            $('#txtuserType').hide();
            BudgetRequestLoadingTable = $("#BudgetRequestLoadingTable").dataTable();
            dataTable1  =   $("#inquiry_load").dataTable();
        }


    $(document).ready(function(){
      $('input').iCheck({
        checkboxClass: 'icheckbox_minimal-green',
        radioClass: 'iradio_minimal-red',
        increaseArea: '20%' // optional
      });
    });

    $('input[id="act_inact"]').on('ifChecked', function (event) {

      $('#Purchase').removeAttr('disabled','');
      $('#Purchase_status').val('Import');
    });
    $('input[id="act_inact"]').on('ifUnchecked', function (event) {

      $('#Purchase').attr('disabled','')
      $('#Purchase_status').val('Local');
      $('#importsHidModel').hide("fast");
    });


    $('#Purchase').click(function () {

      document.getElementById('_Expectdate').innerHTML = 'Cusdec Date &nbsp;';
      document.getElementById('_duedate').innerHTML = 'Cusdec Reg Date &nbsp;';

      document.getElementById('fob').innerHTML = 'Cusdec No &nbsp;';
      document.getElementById('other1').innerHTML = 'Cusdec Serial ID &nbsp;';
      document.getElementById('_other2').innerHTML = 'Cusdec Office ID &nbsp;';
      $('#importsHidModel').toggle("fast");

    });
    function getUserOtherDetails() {
      //        var date = document.getElementById("date").value;
      if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
        var user = document.getElementById('venName').value;
        //                    var currncy= document.getElementById('currency').value;
        //                    $currncy = $this->input->post('currncy');
        //                    alert(user);
        $.ajax({
          url: '<?php echo base_url("Purches_requsisition_Control/getVenderOtherDetails"); ?>',
          type: 'POST',
          data: {
            "user": user,
            //                            "currncy":currncy,
          },
          success: function (data) {
            var json_value = JSON.parse(data);
            //                            alert(json_value[2][0]);
            document.getElementById('address').value = json_value[0][0]['address'];
            document.getElementById('currency').value = json_value[0][0]['carancy'];
            document.getElementById('currency1').innerHTML = json_value[0][0]['carancy'];
            document.getElementById('rate').value = accounting.formatNumber(json_value[0][0]['rate'], 2, ",");
            //                    document.getElementById('terms').value = json_value[0][0]['terms'];
            //                    var txtNetDu = json_value[0][0]['due'];
            //                    var dys = parseInt(txtNetDu);
            //                    if (dys == '' || dys <= 0) {
            //
            //                    } else {
            //                        addDays(date, dys);
            //                    }

          }
        });
        //                    getRate();
      }
    }
    function rateForDecimal() {
      //        var cdt = document.getElementById("rate").value;
      //        document.getElementById("rate").value = '';
      //        cdt = accounting.formatNumber(cdt, 2, ",");
      //        document.getElementById("rate").value = cdt;
    }
    function validateNumber(evt) {
      var e = evt || window.event;
      var key = e.keyCode || e.which;

      if (!e.shiftKey && !e.altKey && !e.ctrlKey &&
        // numbers
        key >= 48 && key <= 57 ||
        // Numeric keypad
        key >= 96 && key <= 105 ||
        // Backspace and Tab and Enter
        key == 8 || key == 9 || key == 13 ||
        // Home and End
        key == 35 || key == 36 ||
        // left and right arrows
        key == 37 || key == 39 ||
        // Del and Ins
        key == 46 || key == 45) {
          // input is VALID
        }
        else {
          // input is INVALID
          e.returnValue = false;
          if (e.preventDefault) e.preventDefault();
          //                                alert('only can use numbers here.');
        }
      }
      function checkEmpty(){
        if(document.getElementById('totalamountpaid').value=="" || document.getElementById('totalamountpaid').value==0 ){
          alert("Zero amount bills can not be saved !")
          return false;
        }

        if ($("#venName :selected").text() == '') {

          $('#venName').css('border:1px solid red;');
          $('#venError').html('Required.');
          return false;
        }
        if($("#APacc").val() == ''){

          $('#APacc').attr('style','width: 140px;border:1px solid red;');
          $('#APError').html('Required.');
          return false;
        }

      }
      $('#APacc').change(function () {

        if ($("#APacc").val() != '') {

          $('#APacc').attr('style','width: 140px;');
          $('#APError').html('');
        }
      });
      //    $('#ship_id').change(function () {
      //
      //        /*Develop by Dinesh Lakmal
      //         * 2017-04-05*/
      //        document.getElementById('ship_no').value = $("#ship_id option:selected").text();
      //
      //    });
      function set_venForGrid(){

        var tableSize = $('#my_data_table_3_bills tbody tr').length;
        var clz = $("#venName :selected").text();

        for (var i = 0; i < tableSize; i++) {
          //          var items = document.getElementById('vender_cus_se' + i).value;
          var cmbAccSelectVal = document.getElementById('account_se' + i).value;
          var cmbAccSelectVal2 = document.getElementById('vender_cus_se' + i).value;

          if (cmbAccSelectVal != "" && cmbAccSelectVal2=="") {
            // document.getElementById('vender_cus_se' + i).value = clz;
          } else {
            continue;
          }

        }
        $('.selectize').select2();
      }

      function set_venForGrid2(i){

        var tableSize = $('#my_data_table_3_bills tbody tr').length;
        if(i==tableSize-1){
          addLineNew();
        }
        var clz = $("#venName :selected").text();


        var cmbAccSelectVal = document.getElementById('account_se' + i).value;
        var cmbAccSelectVal2 = document.getElementById('vender_cus_se' + i).value;
        //alert(cmbAccSelectVal);
        if (cmbAccSelectVal != "" && cmbAccSelectVal2=="") {
          // document.getElementById('vender_cus_se' + i).value = clz;
        }


        $('.selectize').select2();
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
          $('#dateConIcon').attr('class','fa fa-circle text-success');
          $('#dateConWord').html('Date Control is Active.');

        }else{

          $('#dateConIcon').attr('class','fa fa-circle text-danger');
          $('#dateConWord').html('Date Control is Inactive.');
        }

      });

      $('.selectize').select2();

      function loadForm(typ) {
        if(typ=="Service PO"){
          load_inquiry_list();
        }
        else if(typ=="Budget Request"){
            loadBudgetRequestForm();
        }
      }


      function load_inquiry_list() {

        var ven=$("#venName").val();
        if(ven==''){
          alert("Please select a vendor name");
          return false;
        }
        $.ajax({
          url: '<?php echo base_url("Service_po_controll/get_servicepo_list"); ?>',
          type: 'POST',
          data: {
            "load": "list",
            "vendor": ven,
          },
          success: function (data) {
            var json_value = JSON.parse(data);
            dataTable1.fnDestroy();
            $("#inquiry_load_body").html('');

            for(var i = 0 ; i <=json_value.length; i++){
              if(typeof(json_value[i]) != "undefined" && json_value[i] !== null) {

                var tr_row  =   '<tr>';
                tr_row     +=   '<td><input type="checkbox" class="load_check" value="'+json_value[i]['SerialNo']+'" id="load_check_'+i+'" name="load_check_'+i+'" /> </td>';
                tr_row     +=   '<td>'+json_value[i]['SerialNo']+'</td>';
                tr_row     +=   '<td>'+json_value[i]['Vendor_Job']+'</td>';
                tr_row     +=   '<td class="text-right">'+accounting.formatNumber(json_value[i]['Amount'],2)+'</td>';
                tr_row     +=   '</tr>';

                $("#inquiry_load_body").append(tr_row);
              }
            }


            dataTable1  =   $("#inquiry_load").dataTable();

            $("#load_inquiry_modal").modal('show');
          }
        });
      }


      function load_inquiry_data() {
        $("#load_inquiry_modal").modal('hide');
        dataTable1.fnDestroy();

        var selected = [];
        $('#inquiry_load .load_check:checked').each(function() {
          selected.push($(this).attr('name'));
        });

        var inquery_list    =   "";

        for(var i=0;i<selected.length;i++){
          var id  =   selected[i];

          if(isset($("#"+id))) {
            var obj =   $("#"+id);

            obj_val =   obj.val();

            var obj_val =   obj_val.replace("$$","");

            inquery_list    +=  (obj_val+"$$");

          }
        }

        var ven=$("#venName").val();
        if(ven==''){
          alert("Please select a vendor name");
          return false;
        }

        if(inquery_list!=''){

          $.ajax({
            url: '<?php echo base_url("Service_po_controll/get_servicepo_data"); ?>',
            type: 'POST',
            data: {
              "list": inquery_list,
              "vendor": ven,
            },
            success: function (data) {

              +console.log(data);

              var json_data = JSON.parse(data);
              var json_value = json_data.expences;
              var tableSize = $('#my_data_table_3_bills tbody tr').length;
              var tableId     =   0;

              for(var i = 0 ; i <=json_value.length; i++){
                if(typeof(json_value[i]) != "undefined" && json_value[i] !== null) {

                  if(tableId>=tableSize){
                    addLineNew();
                  }

                  deleteTableRow(tableId);

                  var accName       =   json_value[i]["Acc_Name"];
                  var amount        =   json_value[i]["Amount"];
                  var venName       =   json_value[i]["Vendor_Job"];
                  var serialNo      =   json_value[i]["SerialNo"];
                  var up            =   json_value[i]["up"];
                  var id            =   json_value[i]["ID"];


                  $("#account_se"+tableId).val(accName);
                  $("#amount_txt"+tableId).val(accounting.formatNumber(amount,2));
                  $("#vender_cus_se"+tableId).val((venName));
                  $("#up_grid_"+tableId).val((up));
                  $("#serial_grid_"+tableId).val((serialNo));
                  $("#userType_txt"+tableId).val("Vendor");
                  $("#memo_td"+tableId).val(json_value[i]["Memo"]);
                  $("#class_se"+tableId).val(json_value[i]["Class"]);
                  $("#site_se"+tableId).val(json_value[i]["Site"]);

                  calculateTotAmount();

                  $(".selectize").select2();

                  tableId++;
                }
              }

              var headers_values = json_data.header[0];
              $('#class').val(headers_values.Class);
              $('#site').val(headers_values.Site);
              $('#billNo2').val(headers_values.Bill_No2);
              $('#address').val(headers_values.Address);
              $('#memo').val(headers_values.Memo);
              $('#SPO_SerialNo').val(headers_values.SerialNo);
              $('#ship_no').val((headers_values.ship_no ? headers_values.ship_no : ''));
              refreshAllSelect();
            }


          });
        }


      }


      function isset(obj) {
        if(typeof(obj) != "undefined" && obj !== null) {
          return true;
        }else{
          return false;
        }
      }
</script>



<div id="load_inquiry_modal" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
        <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Load Service PO</h4>
        </div>
        <div class="modal-body" id="errormodal" style="text-align: left;">
        <table class="table" style="width:100%;" id="inquiry_load">
            <thead>
            <tr>
                <th></th>
                <th>Serial No</th>
                <th>Vendor</th>
                <th>Amount</th>
            </tr>
            </thead>
            <tbody id="inquiry_load_body">

            </tbody>
        </table>
        </div>
        <div class="modal-footer">
        <div class="pull-right">
            <button type="button" class="btn btn-gray btn-flat" onclick="load_inquiry_data();"><i class="fa fa-upload"></i> Load Service PO</button>
        </div>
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
        var dt1 = $("#Billdate").val();
        var diff = datediff(parseDate(dt2), parseDate(dt1));

        if (diff < 0) {
            /*$("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "You cannot backdate the transaction";

            $('#date').datepicker("setDate", dt2);
            return false;*/
        }

        var date = document.getElementById("Billdate").value;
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
    function validatepostingDate() {
        var date = document.getElementById("Billdate").value;
        if (date < postingdate) {
            $("#errorModal3").modal("show");
            document.getElementById("errormodal3").innerHTML = "Posting Date Locked. Changes prior to and including " + postingdate + " are not permitted";
            var date = (new Date()).toISOString().split('T')[0];
            document.getElementById("Billdate").value = date;
            return false;
        } else {
            return true;
        }

    }
</script>



<!-- // =========================================== 2023/03/10 - Ja000748 - Budget Request Loading =============================================== // -->

<style>

    #BudgetRequestLoadingTable_length{
        margin-left: 18px;
    }

    #BudgetRequestLoadingTable_filter{
        margin-right: 18px;
    }

    #BudgetRequestLoadingTable_info{
        margin-left: 18px;
    }

    #BudgetRequestLoadingTable_paginate{
        margin-right: 18px;
    }

</style>

<script>



    function loadBudgetRequestForm(){

        const vendorName = document.getElementById("venName").value;

        if(vendorName!=""){
            $.ajax({
                url: "<?php echo base_url(); ?>Budget_request/loadBudgetRequestForm",
                sync: false,
                type: 'POST',
                data: {
                    'formName' : 'Bill',
                    'vendorName' : vendorName
                },
                success: function (data) {

                    document.getElementById("BudgetRequestLoadingTbody").innerHTML = "";

                    BudgetRequestLoadingTable.fnDestroy();


                    var str = "";

                    if(data){

                        var json_value      =   JSON.parse(data);

                        json_value.forEach((row)=>{
                            str += "<tr>";
                            str += "<td> " + row['budget_request_serialNo'] + " </td>";
                            str += "<td> " + row['vender_name'] + " </td>";
                            str += "<td> " + accounting.formatNumber(row['amount'], 2, ",") + " </td>";
                            str += "<td> <button type='button' onclick='loadBRData(this.id);' class='btn bg-maroon' id='" + row['budget_request_headerId'] + "' style='width:100%;' data-dismiss='modal'>Load</button> </td>";
                            str += "</tr>";
                        });

                        document.getElementById("BudgetRequestLoadingTbody").innerHTML = str;


                    }
                },
                complete: function(){
                    $('#BudgetRequestLoadingModal').modal('show');

                    BudgetRequestLoadingTable = $("#BudgetRequestLoadingTable").dataTable();
                }
            });
        }

    }

    function loadBRData(headerId){

        $.ajax({
            url: "<?php echo base_url(); ?>Budget_request/loadBRData",
            sync: false,
            type: 'POST',
            data: {
                'formName' : 'Bill',
                'headerId' : headerId
            },
            success: function (data) {

                if(data){

                    var json_value      =   JSON.parse(data);

                    var tableSize = $('#my_data_table_3_bills tbody tr').length;

                    for (var i = 0; i < json_value.length; i++) {

                        var loaded_form_accountName = json_value[i]['loaded_form_accountName'];
                        var amount = json_value[i]['amount'];
                        var transfered_amount = json_value[i]['transfered_amount'];
                        var balance = json_value[i]['balance'];
                        var vendor_customer_name = json_value[i]['vendor_customer_name'];
                        var site_name = json_value[i]['site_name'];
                        var class_name = json_value[i]['class_name'];

                        var budget_request_headerId = json_value[i]['budget_request_headerId'];
                        var budget_request_serialNo = json_value[i]['budget_request_serialNo'];
                        var budget_request_gridId = json_value[i]['budget_request_gridId'];

                        if (i < 2) {

                            $("#account_se" + i).val(loaded_form_accountName);
                            $('#account_se' + i + ' option:not(:selected)').attr('disabled', true);
                            $("#amount_txt" + i).val(accounting.formatNumber(balance, 2));
                            $("#amount_txt" + i).attr('max', balance);
                            $("#vender_cus_se" + i).val(vendor_customer_name);
                            $("#site_se" + i).val(site_name);
                            $("#class_se" + i).val(class_name);
                            $("#budget_request_headerId" + i).val(budget_request_headerId);
                            $("#budget_request_serialNo" + i).val(budget_request_serialNo);
                            $("#budget_request_gridId" + i).val(budget_request_gridId);
                            $('.selectize').select2();

                        } else {

                            addLineNew();

                            $("#account_se" + i).val(loaded_form_accountName);
                            $('#account_se' + i + ' option:not(:selected)').attr('disabled', true);
                            $("#amount_txt" + i).val(accounting.formatNumber(balance, 2));
                            $("#amount_txt" + i).attr('max', balance);
                            $("#vender_cus_se" + i).val(vendor_customer_name);
                            $("#site_se" + i).val(site_name);
                            $("#class_se" + i).val(class_name);
                            $("#budget_request_headerId" + i).val(budget_request_headerId);
                            $("#budget_request_serialNo" + i).val(budget_request_serialNo);
                            $("#budget_request_gridId" + i).val(budget_request_gridId);
                            $('.selectize').select2();

                        }
                    }

                    refreshAllSelect();


                }
            },
            complete: function(){
                calculateTotAmount();
            }
        });

    }

</script>

<div id="BudgetRequestLoadingModal" class="modal fade in" role="dialog" style="display: hidden;" aria-hidden="false">
    <div class="modal-dialog" >
        <div class="modal-content">
            <div class="modal-header " >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Load Budget Request</h4>
            </div>
            <div class="modal-body" id="BudgetRequestLoadingmodal">
                <table class="table table-bordered table-striped table-hover table-responsive  no-footer dataTable" id="BudgetRequestLoadingTable">
                    <thead>
                        <tr>
                            <th>Serial No</th>
                            <th>Vendor Name</th>
                            <th>Amount</th>
                            <th>Load</th>
                        </tr>
                    </thead>
                    <tbody id="BudgetRequestLoadingTbody">

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- // =========================================== 2023/03/10 - Ja000748 - Budget Request Loading =============================================== // -->


<!-- // =========================================== 2023/03/17 - Ja000753 - Budget Request Loading =============================================== // -->

<script>

    function checkAccountType(index){

        <?php if($this->pref_budget_control==1){ ?>

            var accountName = $('#account_se'+index).val();
            var loadingOption = $('#loading_option').val();

            if(accountName && loadingOption!='Budget Request'){

                $.ajax({
                    url: "<?php echo base_url(); ?>Purches_requsisition_Control/checkAccountType",
                    sync: false,
                    type: 'POST',
                    data: {
                        'accountName' : accountName
                    },
                    success: function (data) {

                        if(data){
                            var json_value      =   JSON.parse(data);
                            const accountType = json_value[0]['accountType'];

                            if(accountType=='Income'||accountType=='Other Income'||accountType=='Expense'||accountType=='Other Expense'||accountType=='Cost of Goods Sold'){

                                deleteTableRow(index);
                                $("#errorModal2").modal("show");
                                document.getElementById("errormodal2").innerHTML = "budget control is activated. Please load from Budget Request Form.";
                                return false;

                            }else{
                                return true;
                            }

                        }

                    }
                });

            }

        <?php } ?>
    }

</script>

<!-- // =========================================== 2023/03/17 - Ja000753 - Budget Request Loading =============================================== // -->
