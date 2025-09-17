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

    <!-- Content Header (Page header) -->
    <section class="content-header">

        <div class="col-sm-2 heading" style="padding-bottom:15px;width:160px !important;">
            <h1>
            <i class="fa  fa-map-marker fa-fw"></i>
            Bill
            <!--<small>it all starts here</small>-->
            </h1>
        </div>

        <div class="col-sm-12 p-0 master-form-buttons pull-right" style="width:auto !important;">

            <label class="pull-right" style="margin-top:15px;">

                <strong style="margin-right:0px;">

                    <span style="color:black;">
                        <i class="fa fa-user"></i> Saved User: &nbsp;
                    </span>
                    <?php echo $get_header[0]->Save_User;?>

                    <span style="color:black;padding-left:20px;">
                        <i class="fa fa-calendar"></i> Datetime: &nbsp;
                    </span>
                    <?php echo $get_header[0]->Save_Date_Time;;?>

                </strong>

            </label>

            <a href="#" class="pull-right" style="margin: 15px 20px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>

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

            <input type="hidden" class="form-control"<?php echo $get_header[0]->SerialNo; ?>  name="bill_id" id="bill_id" >

            <?php // echo form_error('id_areaList', '<div class="help-block validation_errors" style="color:red;"> ', '</div>'); ?>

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

            <!-- header card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">

                <!-- row 1 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-4">
                        <div class="form-group-sm">
                            <label for="venName" class="">Vendor Name&nbsp;<font color="red">*</font></label>
                            <div class="">
                                <select name="venName" required id="venName" class="form-control selectize" onchange="addNewVender()">
                                <option></option>
                                <?php if ($this->saveper[0]->vendorlist==1) { ?> <option >Add New</option> <?php } ?>
                                <?php
                                foreach ($venderList as $venders) {
                                    if ($venders->blacklisted == '0' || ($venders->venderName == $get_header[0]->Name_Vendor)) {
                                    ?>
                                    <option value="<?php echo $venders->venderName; ?>" <?php
                                    if ($get_header[0]->Name_Vendor == $venders->venderName) {
                                        echo 'selected';
                                    }
                                    ?>><?php echo $venders->venderName; ?></option>
                                    <?php
                                    }
                                }
                                ?>
                                </select>
                                <?php echo form_error('venName'); ?>
                                <span id="venError" style="color: red;"></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 hide">
                        <div class="form-group-sm">
                            <label for="class" class="">Class&nbsp;  </label>
                            <div class="">
                                <select name="class"  id="class" class="form-control " >
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php
                                foreach ($classList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->className; ?>"<?php
                                    if ($get_header[0]->Class == $list->className) {
                                    echo 'selected';
                                    }
                                    ?>><?php echo $list->className; ?></option>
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
                            <label for="site" class="">Site&nbsp;<font color="red"><?php if($this->siteValidate==1){echo "*";}?></font></label>
                            <div class="">
                                <select name="site"  id="site" class="form-control " onchange="addNewSite()"<?php if($this->siteValidate==1){echo " required";}?>>
                                <option></option>
                                <?php
                                foreach ($siteList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->siteName; ?>" <?php
                                    if ($get_header[0]->Site == $list->siteName) {
                                    echo 'selected';
                                    }
                                    ?>><?php echo $list->siteName; ?></option>
                                    <?php
                                }
                                //
                                ?>
                                </select>
                                <?php echo form_error('site'); ?>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-2">
                        <div class="form-group-sm">
                            <label for="APacc" class="">A/P Account&nbsp; <span style="color:red;" >*</span> </label>
                            <div class="">
                                <select name="APacc"  id="APacc" class="form-control " style="">
                                <option></option>
                                <?php
                                $APaccounts = $a_pAccount['rowCount'];
                                for ($j = 0; $j < $APaccounts; $j++) {
                                    ?>
                                    <option data="" value="<?php echo $a_pAccount[$j]['value']; ?>"<?php
                                    if ($get_header[0]->Acc_Name == $a_pAccount[$j]['value']) {
                                    echo 'selected';
                                    }
                                    ?> ><?php echo $a_pAccount[$j]['text']; ?></option>
                                    <?php
                                }
                                ?>
                                </select>
                                <?php echo form_error('APacc'); ?>
                                <span id="APError" style="color: red;"></span>
                            </div>
                        </div>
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
                            placeholder="address" style="width: 100%; height: 84px;"> <?PHP echo $get_header[0]->Address; ?></textarea>
                            <?php // echo form_error('address'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3" style="">
                        <div class="form-group-sm">
                            <label for="memo" class="">Memo</label>
                            <div class="">
                            <?php echo form_error('memo'); ?>
                            <textarea style="width:100%;height: 84px;" class="form-control" name="memo" id="memo" placeholder="Memo"><?PHP echo $get_header[0]->Memo; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-2 col-sm-offset-1" style="">

                        <div class=" form-group-sm ">
                            <div class="">
                            <label for="serialNo" class="">Manual No</label>
                            <div class="">
                                <input type="text" class="form-control" name="billNo2" id="billNo2"  placeholder="Manual Bill No" value="<?php echo $get_header[0]->Bill_No2;?>" style="font-weight: bold" >
                                <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');      ?>
                                <?php echo form_error('name'); ?>
                            </div>
                            </div>
                        </div>

                        <div class="form-group hide">
                            <label for="rep" class="col-sm-3 ">Rep&nbsp;  </label>
                            <div class="col-sm-9  ">
                                <select name="rep"  id="rep" class="form-control " >
                                <option></option>
                                <?php if ($this->saveper[0]->replist ==1 ){ ?> <option>Add New</option>  <?php } ?>
                                <?php
                                foreach ($repList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->cusName; ?>"<?php
                                    if ($get_header[0]->Ref == $list->cusName) {
                                    echo 'selected';
                                    }
                                    ?>><?php echo $list->cusName; ?></option>
                                    <?php
                                }
                                ?>
                                </select>
                                <?php echo form_error('rep'); ?>
                            </div>
                        </div>

                    </div>

                    <div class="col-sm-2" style="">

                        <div class="form-group-sm">
                            <label for="serialNo" class="">Bill No&nbsp;</label>
                            <div class="">
                            <input type="text" class="form-control" name="serialNo" readonly="" id="serialNo" placeholder="serial No" value="<?php echo $get_header[0]->SerialNo; ?>" style="font-weight: bold">
                            <?php echo form_error('name'); ?>
                            </div>
                        </div>

                        <div class="hide">
                            <label for="serialNo" class="">Serial No&nbsp;</label>
                            <div class="">
                            <input type="text" class="form-control" name="serialNo2"  id="serialNo2" placeholder="serial No" value="<?php echo $get_header[0]->serialNo2; ?>" style="font-weight: bold">
                            </div>
                        </div>

                        <div class="form-group-sm">
                            <label for="Billdate" class="">Date &nbsp;<span style="color:red;" >*</span></label>
                            <div class="">
                            <input type="text" value="<?php echo $get_header[0]->Date; ?>" class="form-control date-picker"  readonly="" data-date-format="yyyy-mm-dd"  name="Billdate" id="Billdate" onchange="/*add_due_date();*/validateDate();validatepostingDate();">
                            <?php echo form_error('Billdate'); ?>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- row 3 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-2">
                        <div class="form-group-sm">
                            <label for="duedate" class="">Due Date&nbsp;
                            </label>
                            <div class="">
                                <input type="text" value="<?php echo $get_header[0]->Due_Date; ?>"  class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">
                                <?php echo form_error('duedate'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-2">
                        <div class=" form-group-sm" >
                            <label for="ship_id" class=" ">Ship No&nbsp;</label>
                            <div class="">
                                <select name="ship_no" id="ship_no" class="form-control" style="width: 100%;">
                                    <option></option>
                                    <?php if($get_header[0]->ship_no!=''){?>
                                    <option value="<?PHP echo $get_header[0]->ship_no;?>" selected=""><?PHP echo $get_header[0]->ship_no;?></option>
                                    <?php }?>
                                    <?PHP foreach($shiplist as $s_list){?>
                                    <option  value="<?PHP echo $s_list->shipment_no;?>"<?PHP if($get_header[0]->ship_no ==$s_list->shipment_no) echo 'hidden=""';?>><?PHP echo $s_list->shipment_no;?></option>
                                    <?PHP } ?>
                                </select>
                            </div>
                            <input type="hidden"  id="shipNoOld"  name="shipNoOld" value="<?PHP echo $get_header[0]->ship_no;?>"/>
                        </div>
                    </div>

                </div>

            </div>
            <!-- header card -->

            <div class="col-sm-12 hidden">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="Amount" class="col-sm-2  hide">Amount In Words&nbsp;</label>
                        <div class="col-sm-10">
                            <!--<input type="text" class="form-control" name="Amount" id="Amount" placeholder="amount">-->
                            <?php echo form_error('name'); ?>
                        </div>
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

                        <table id="my_data_table_3_bills" name="my_data_table_3_bill" class="table table-bordered table-striped table-hover table-responsive "  style="table-layout: fixed;">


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
                                  <th style="text-align:center;width: 20%;" >Account</th>
                                  <th style="text-align: center;width: 14%;">Amount</th>
                                  <th style="text-align: center;width: 25%;">Memo</th>
                                  <th style="text-align: center;width: 20%;">Vendor/Customer</th>
                                  <!-- <th style="text-align: center;"> Class</th> -->
                                  <th style="text-align: center;"> Site</th>
                                  <th></th>
                                  <th hidden="">userType</th>
                                  <th hidden="">up_id</th>
                                  <!--<th>Action </th>-->
                              </tr>
                          </thead>

                            <tbody>

                                <?php
                                    $rowCount = $get_table['numRow'];
                                    $item = $accountCmbData['rowCount'];
                                    for ($i = 0; $i < $rowCount; $i++) {
                                ?>

                                    <tr>

                                        <td id="account_td<?php echo $i; ?>" ><select name="account_se<?php echo $i; ?>" class="form-control-sm selectize" id="account_se<?php echo $i; ?>"  style="width:100%;height:30px;" onchange="loadVenderORcus('<?php echo $i; ?>');checkAccountType(<?php echo $i; ?>);/* 2023/03/17 - Ja000753 */" >
                                            <option></option>

                                            <?php for ($j = 0; $j < $item; $j++) { ?>

                                            <option value="<?php echo $accountCmbData[$j]['value']; ?>"<?php
                                            if ($get_table['res'][$i]->Acc_Name == $accountCmbData[$j]['value']) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                            <?PHP } ?>

                                            <option></option>

                                            </select></td>
                                            <td id="amout_td<?php echo $i; ?>"><input type="text" value="<?php echo number_format($get_table['res'][$i]->Amount, '2', '.', ','); ?>" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;"  onchange="calculateTotAmount()"</td> <!--onkeydown="validateNumber(event)"--> <!-- onchange="calcRate('<?php // echo $i;           ?>')"  -->
                                            <td id="memo_t<?php echo $i; ?>"><input type="text" value="<?php echo $get_table['res'][$i]->Memo; ?>" id="memo_td<?php echo $i; ?>" name="memo_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;height:30px;"  > </td>
                                            <td id="vender_td<?php echo $i; ?>" ><select name="vender_cus_se<?php echo $i; ?>" class="form-control-sm ab" id="vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width:100%;height:30px;" >
                                            <option></option>
                                            <?PHP
                                            foreach ($ven_cusList as $row) {
                                                if ($get_table['res'][$i]->Customer_type == 'Vendor') {
                                                ?>
                                                <option data-type=""  value="<?PHP echo $row->ven_cus ?>"<?php
                                                if ($get_table['res'][$i]->Vendor_Job == $row->ven_cus) {
                                                    echo 'selected';
                                                }
                                                ?>><?PHP echo $row->ven_cus ?></option>
                                                <?PHP
                                                } else {
                                                ?>
                                                <option data-type=""  value="<?PHP echo $row->ven_cus ?>"<?php
                                                if ($get_table['res'][$i]->Customer_Job == $row->ven_cus) {
                                                    echo 'selected';
                                                }
                                                ?>><?PHP echo $row->ven_cus ?></option>
                                                <?PHP
                                                }
                                            }
                                            ?>
                                            </select>
                                        </td>

                                        <td hidden id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width:100%;height:30px;" >
                                            <option> </option>
                                            <?PHP
                                            foreach ($classList as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->className ?>"<?php
                                                if ($get_table['res'][$i]->Class == $row->className) {
                                                echo 'selected';
                                                }
                                                ?>><?PHP echo $row->className ?></option>
                                                <?PHP
                                            }
                                            ?>
                                            </select>
                                        </td>

                                        <td id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width:100%;height:30px;" >
                                            <option> </option>
                                            <?PHP
                                            foreach ($siteList as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->siteName ?>"<?php
                                                if ($get_table['res'][$i]->Site == $row->siteName) {
                                                echo 'selected';
                                                }
                                                ?>><?PHP echo $row->siteName ?></option>
                                                <?PHP
                                            }
                                            ?>
                                            </select>
                                        </td>

                                        <td id="delete_td" class="text-blue text-right">
                                            <button class="btn-grid-delete" id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                        </td>

                                        <td  hidden="" id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>
                                        <td hidden=""  id="up_id_td<?php echo $i; ?>">

                                          <input type="text" value="<?php echo $get_table['res'][$i]->ID; ?>"  id="up_id<?php echo $i; ?>" name="up_id<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  >

                                          <!-- 2023/03/10 - Ja000748 -->
                                          <input type='text'  id='budget_request_headerId<?php echo $i; ?>'  name='budget_request_headerId<?php echo $i; ?>' value="<?php echo $get_table['res'][$i]->budget_request_headerId;?>" class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                          <input type='text'  id='budget_request_serialNo<?php echo $i; ?>'  name='budget_request_serialNo<?php echo $i; ?>' value="<?php echo $get_table['res'][$i]->budget_request_serialNo;?>" class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                          <input type='text'  id='budget_request_gridId<?php echo $i; ?>'  name='budget_request_gridId<?php echo $i; ?>' value="<?php echo $get_table['res'][$i]->budget_request_gridId;?>" class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >

                                        </td>


                                    </tr>

                                <?php
                                }
                                ?>

                            </tbody>

                            <tfoot class="no-padding">

                                <tr style="">

                                    <td  style="padding-top : 25px !important;">
                                        <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                                    </td>

                                    <td  class="text-center" style="padding-top : 7px !important;">
                                        <label for="totalamountpaid" class="">Total&nbsp;</label>
                                        <div class="">
                                            <input type="text" class="form-control" readonly="" style="text-align: right" value="<?php echo number_format($get_header[0]->Amount, '2', '.', ','); ?>" name="totalamountpaid" id="totalamountpaid" placeholder="total" onchange="numToWords()">
                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');        ?>
                                            <?php echo form_error('totalamountpaid'); ?>
                                        </div>
                                    </td>

                                    <td colspan="3">
                                        <label  id="words" class=" " style="font-family: cursive;margin: 26px 0px 0px 10px;"> &nbsp;</label>
                                        <?php echo form_error('name'); ?>
                                    </td>

                                    <td colspan="2">
                                        <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right <?PHP if ($billPaid) echo 'hide'; ?>" style="margin-top: 20px;"><i class="fa fa-eraser"></i> Add Lines</button>
                                    </td>


                                </tr>

                            </tfoot>

                        </table>


                        <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->

                    </div>

                </div>

            </div>
            <!-- /grid card -->


            <!-- footer card -->
			<div class="box col-sm-12" style="border:none;padding: 0;box-shadow:none" >

                <!-- footer import -->
                <div class="row " style="padding: 15px 40px 0px 40px;">

                    <div class="col-sm-2" style=";margin-bottom: 15px;">
                        <input type="checkbox" id="act_inact" <?php if($get_header[0]->purchase=="Import"){echo "checked";}?>> <button type="button" style="background-color: #eee;border-color: #eee;" class="btn" id="Purchase"  <?php if($get_header[0]->purchase<>"Import"){echo "disabled";}?>> Imports&nbsp; <i class="fa fa-arrow-right"></i></button>
                    </div>

                    <div id="importsHidModel" style="display: none;">

                        <div class="<?php //if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="expectDateM">
                            <label for="_Expectdate" id="_Expectdate" class=" "><?php //if($cusHList[0]->expDatetitle==""){ ?>Expected Date&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                                <input type="text" class="form-control date-picker" value="<?php echo $get_header[0]->expected; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                            </div>
                            <?php echo form_error('expectdate'); ?>
                            <!--</div>-->
                        </div>

                        <div class="<?php //if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="dueDateM">
                            <label for="_duedate" id="_duedate" class=""><?php //if($cusHList[0]->dueDatetitle==""){ ?>Due Date&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                                <input type="text" class="form-control date-picker" value="<?php echo $get_header[0]->due_datep; ?>" data-date-format="yyyy-mm-dd"  name="duedatep" id="duedate" placeholder="">

                            </div>
                            <?php echo form_error('duedate'); ?>
                        </div>

                        <div class="<?php //if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="fobM">
                            <label for="fob" id="fob" class=" "><?php //if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                            <input type="text" class="form-control" name="fob" id="fob" value="<?php echo $get_header[0]->FOB; ?>">
                            <?php echo form_error('fob'); ?>
                        </div>

                        <div class="<?php //if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="other1M">
                            <label for="other1" id="other1" class=" "><?php //if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                            <input type="text" class="form-control" name="other1" id="other1" value="<?php echo $get_header[0]->other1; ?>">
                            <?php echo form_error('other1'); ?>
                        </div>

                        <div class="<?php //if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="other2M">
                            <label for="_other2" id="_other2" class=" "><?php //if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                            <input type="text" class="form-control" name="other2" id="other2" value="<?php echo $get_header[0]->other2; ?>" >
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
                                <label for="currency1" id="currency1" class=" ">Ex.Rate&nbsp;  </label>
                                <!--                                        <label for="currency" class=" ">Currency &nbsp;</label>-->
                                <div class="input-group">
                                    <input type="text" class="form-control" readonly="" style="text-align:right" name="exRate" id="rate" value="<?PHP echo $get_header[0]->Exchange_Rate; ?>"  aria-describedby="sizing-addon1">
                                    <span class="input-group-addon" id="currency">LKR</span>
                                    <?php echo form_error('ex_rate'); ?>
                                    <input type="hidden" name="currency" id="currency" value="LKR">
                                </div>
                            </div>
                        </div>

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

                        <div class="col-sm-10">
                            <?PHP if ($billPaid) {
                            ?>
                            <img src="<?PHP echo base_url(); ?>assets/status_img/paid_rubber-stamp-small.jpg" alt="Paid Stamp" style="width: 100px;height: 70px;position: absolute;margin: 15px 10px 10px 124px; z-index: 9999">
                            <?PHP
                            }
                            ?>
                        </div>

                    </div>

                    <div class="col-sm-6">

                        <div class="box-footer p-0" style="margin-top:15px;margin-right: -10px;">

                            <div class="col-sm-2 btn-toolbar" ><?php if( $get_header[0]->app=="T" ) { ?><br> <h3 style="text-decoration: underline overline;color: red"> Approved </h3> <?php }?>
                                <?php if(  $get_header[0]->landedID!="") { ?> <h4 style="text-decoration: underline overline;color: red">Use For Landed Costing</h4> <?php }?>

                            </div>


                            <div class="col-sm-10 btn-toolbar" >


                                <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                                <?php // if ($savePremision) { ?>
                                <!--								--><?php //if(($rec)<1){?>
                                <?PHP if ($billPaid || $get_header[0]->app=="T" || $get_header[0]->landedID!="") {?>

                                    <button type="submit"  value="print_preview_new" onclick="//document.getElementById('bill').target = '_blank'" id="print_preview_new" name="print_preview_new" class="btn btn-default pull-right no-disable "><i class="fa fa-print" style="position: static"></i> Print Preview</button>


                                    <?php
                                }else { ?>
                                    <!-- <button type="<?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'button'; else echo 'submit'; ?>"
                                    value="update_print"
                                    onclick="//document.getElementById('bill').target = '_blank'"
                                    id="update_print" name="update_print"
                                    class="btn btn-default pull-right  <?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'disabled'; else echo ''; ?>">
                                    <i class="fa fa-print" style="position: static"></i>Update & Print
                                    </button> -->

                                    <button type="<?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'button'; else echo 'submit'; ?>"
                                    value="update_print"
                                    onclick="//document.getElementById('bill').target = '_blank'"
                                    id="update_print" name="update_print"
                                    class="btn btn-default pull-right  <?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'disabled'; else echo ''; ?>">
                                    <i class="fa fa-print" style="position: static"></i> Print
                                    </button>

                                    <button class="btn btn-danger pull-right <?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'disabled'; ?>"
                                    name="remove" value="remove"
                                    type="<?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'button'; else echo 'submit'; ?>"
                                    onclick="return confirm('Do you want to delete Bill ?')"> Delete
                                    </button>
                                    <button type="<?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'button'; else echo 'submit'; ?>"
                                    id="update" name="update"
                                    onclick="document.getElementById('bill').target = ''" value="update"
                                    class="btn bg-purple pull-right  <?PHP if ($billPaid || $get_header[0]->app == "T" || $get_header[0]->landedID != "") echo 'disabled'; else echo ''; ?>">
                                     Update
                                    </button>
                                    <?php // } else {
                                    }
                                    ?>
                                    <!--								--><?php //} ?>
                                    <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                                    <?php // }
                                    ?>
                            </div>

                        </div>

                        <input type="hidden" value="<?php echo $rowCount; ?>"  class="form-control"  name="rowCount" id="rowCount" >
                        <input type="hidden"  class="form-control"  name="txtAccountType" id="txtAccountType" >
                        <input type="hidden"  class="form-control"  name="txtuserType" id="txtuserType" >

                    </div>

                </div>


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
        <!--==================================================================================Models End====================================-->


        <!--======================model Vender List============================-->


        <!--</div>-->
        <!--==================================================================================Models====================================-->


        <script>
                  function add_due_date(){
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

                      if (items != "")
                      {
                        document.getElementById('site_se' + i).value = site;
                      } else {
                        continue;
                      }

                    }

                  }
                  function addNewClass() {
                    if ($("#class :selected").text() == 'Add New') {
                      document.getElementById('lblClassDetails').innerHTML = '';
                      $('#ClassModal').modal('show');
                    }
                    var tableSize = $('#my_data_table_3_bills tbody tr').length;
                    var clz = $("#class :selected").text();
                    //                            alert(tableSize);


                    for (var i = 0; i < tableSize; i++) {
                      var items = document.getElementById('account_se' + i).value;
                      //                        alert(objDDl);

                      if (items != "" && document.getElementById('class_se' + i).value=='')
                      {
                        document.getElementById('class_se' + i).value = clz;
                      } else {
                        continue;
                      }

                    }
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
                      //                        if (contact != '') {
                      //                            if (phone != '') {
                      //                                if (email != '') {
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
                                //                                            "ref": ref,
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
                      //                                } else {
                      //                                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Email</span>';
                      //                                    document.getElementById('lblVenderListDetails').style.color = "Red";
                      //                                    $(".errorMsg").fadeOut(3000);
                      //                                }
                      //
                      //
                      //                            } else {
                      //                                document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Phone no</span>';
                      //                                document.getElementById('lblVenderListDetails').style.color = "Red";
                      //                                $(".errorMsg").fadeOut(3000);
                      //                            }
                      //
                      //                        } else {
                      //                            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Contact</span>';
                      //                            document.getElementById('lblVenderListDetails').style.color = "Red";
                      //                            $(".errorMsg").fadeOut(3000);
                      //                        }

                      //}

                    } else {
                      //                        alert('name Requird...');
                      document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Vender name</span>';
                      document.getElementById('lblVenderListDetails').style.color = "Red";
                      $(".errorMsg").fadeOut(3000);
                    }
                  }

                  window.onload = function () {
                    $('#rowCount').hide();
                    $('#txtAccountType').hide();
                    $('#txtuserType').hide();
                    numToWords();
                    <?PHP if ($billPaid || $get_header[0]->app=="T" || $get_header[0]->landedID!="") {?>

                      $("#bill input").prop("readonly",true);
                      $("#bill textarea").prop("readonly",true);
                      $("#bill select option").not(":selected").prop("disabled",true);
                      $("#bill button").not(".no-disable").prop("disabled",true);
                      <?php } ?>
                    };
                    var item_row = $('#my_data_table_3_bills tbody tr').length; // get the length of thr table
                    $('#addLines').click(function () {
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
                      cell7.style = 'text-align:right;';

                      var cell8 = row.insertCell(7);
                      cell8.id = 'userType_t' + (item_row - 1);
                      cell8.hidden = "true";
                      cell5.hidden = "true";

                      var cell9 = row.insertCell(8);
                      cell9.id = 'up_id_td' + (item_row - 1);


                      //                        cell8.hidden = "true";

                      cell1.innerHTML = "<select name='account_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='account_se" + (item_row - 1) + "' onchange='loadVenderORcus(" + (item_row - 1) + ");checkAccountType(" + (item_row - 1) + ");/* 2023/03/17 - Ja000753 */'  style='width:100%;height:30px;'  ><option></option><?php
                      $account = $accountCmbData['rowCount'];
                      for ($j = 0; $j < $account; $j++) {
                        ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onchange='calculateTotAmount()'  >"; //onchange='calcRate(" + (item_row - 1) + ")'
                        cell3.innerHTML = "<input type='text' id='memo_td" + (item_row - 1) + "' name='memo_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width:100%;height:30px;'  >";
                        cell4.innerHTML = "<select name='vender_cus_se" + (item_row - 1) + "' class='form-control-sm ab' id='vender_cus_se" + (item_row - 1) + "'  style='width:100%;height:30px;' onchange='isVenORcustomer(" + (item_row - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell5.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width:100%;height:30px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell6.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width:100%;height:30px;' ><option> </option> <?php foreach ($siteList as $row) { ?><option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?></select>";
                        cell7.innerHTML = "<td class='text-blue text-right'> <button class='btn-grid-delete' id='btn_delete' name='btn_delete' type='button'onclick='deleteTableRow(" +  (item_row - 1) + ");' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                        cell8.innerHTML = "<input type='text'  id='userType_txt" + (item_row - 1) + "' hidden='' name='userType_txt" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML = "<input type='text'  id='up_id" + (item_row - 1) + "' hidden='' name='up_id" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";

                        // 2023/03/10 - Ja000748
                        cell9.innerHTML += "<input type='text'  id='budget_request_headerId" + (item_row - 1) + "'  name='budget_request_headerId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML += "<input type='text'  id='budget_request_serialNo" + (item_row - 1) + "'  name='budget_request_serialNo" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML += "<input type='text'  id='budget_request_gridId" + (item_row - 1) + "'  name='budget_request_gridId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.hidden = "true";

                        //                        cell7.innerHTML = "<input type='text' id='memo_td<?php echo $i; ?>' name='memo_td<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' onchange='isVenORcustomer("<?php echo $i; ?>")' style='font-size: 9;width: 200px;'  >";
                        $('#rowCount').val(item_row);
                        $('.selectize').select2();
                      });
                      function deleteTableRow(num) {
                        //                        if (num < 3) {
                        document.getElementById('account_se' + num).value = '';
                        document.getElementById('amount_txt' + num).value = '';
                        document.getElementById('memo_td' + num).value = '';
                        document.getElementById('vender_cus_se' + num).value = '';
                        document.getElementById('class_se' + num).value = '';
                        document.getElementById('site_se' + num).value = '';
                        $('.selectize').select2();
                        refreshAllSelect();
                        //                        } else {
                        //                            document.getElementById("my_data_table_3_bill").deleteRow(+num);
                        //                            item_row--;
                        //                            $('#rowCount').val(item_row);
                        //                        }
                        calculateTotAmount();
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

                          if (items != "" && document.getElementById('site_se' + i).value=='')
                          {
                            document.getElementById('site_se' + i).value = site;
                          } else {
                            continue;
                          }

                        }
                        refreshAllSelect();

                      }
                      function checkEmptyFielss() {
                        var status = 'false';
                        if(validateDate()){

                        }else{
                          return false;
                        }
                        var tableSize = $('#my_data_table_3_bills tbody tr').length;
                        var vender = document.getElementById('venName').value;
                        var AP_acc = document.getElementById('APacc').value;
                        var Bill_date = document.getElementById('Billdate').value;
                        var bill_No = document.getElementById('billNo').value;
                        if (vender == "") {
                          //                            if (vender == 'Select') {
                          alert('Please Enter Vender.');
                          return false;
                          //                            }
                        } else if (AP_acc == "") {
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
                        var cmbAccSelectVal = document.getElementById('account_se' + no).value;
                        if(cmbAccSelectVal!=""){calculateTotAmount();}else{document.getElementById('amount_txt' + no).value=0;calculateTotAmount();}
                        var res = cmbAccSelectVal.split(":"); // split the ":"                         var count = res.length - 1;
                        var count = res.length - 1;
                        var accountName = res[count ]; // this accountName variable get the last account name it meens get the sub account name.
                        document.getElementById('vender_cus_se' + no).innerHTML = "";
                        $.ajax({
                          url: '<?php echo base_url("Bill_Controll/getVenderORcusDetails"); ?>', type: 'POST',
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
                        addNewSite();
                        addNewClass();
                        refreshAllSelect();
                        return;
                      }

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
                          document.getElementById('amount_txt' + i).value =accounting.formatNumber(totAmout, 2, ",");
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



        </script>



        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->


<script>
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

                  if ($("#venName :selected").text() == '') {

                    $('#venError').css('border:red;');
                    $('#venError').html('Vendor Name Required.');
                    return false;
                  }
                  if($("#APacc :selected").text() == ''){

                    $('#APError').css('border:red;');
                    $('#APError').html('A/P Account Required.');
                    return false;
                  }

                }
                //    $('#ship_id').change(function () {
                //
                //        /*Develop by Dinesh Lakmal
                //         * 2017-04-05*/
                //        document.getElementById('ship_no').value = $("#ship_id option:selected").text();
                //
                //    });

                $(document).ready(function () {
                  //        document.getElementById('ship_no').value = $("#ship_id option:selected").text();
                });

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
</script>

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
