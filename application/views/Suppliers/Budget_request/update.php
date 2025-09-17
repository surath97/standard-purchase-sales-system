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

    table input, table select, table .select2-selection__rendered, table .select2-selection.select2-selection--single {
        padding: 1px !important;
        height: 30px !important;
        width: auto;
    }

</style>

<div class="content-wrapper" id="invoice2">

    <!-- Content Header (Page header) -->
    <section class="content-header">

        <div class="col-sm-2 heading" style="padding-bottom:15px;width:300px !important;">
            <h1>
                <i class="fa fa-briefcase"> </i> Update Budget Request
            </h1>
        </div>

        <div class="col-sm-12 p-0 master-form-buttons pull-right" style="width:auto !important;">

            <label class="pull-right" style="margin-top:15px;">

                <strong style="margin-right:0px;">

                    <span style="color:black;padding-left:20px;">
                        <i class="fa fa-money"></i>
                        Credit Limit: <a id="customerbalanz2" style="color:#222;">0.00</a>
                    </span>

                    <span style="color:black;padding-left:20px;">
                        <i class="fa fa-money"></i>
                        Rs: <a id="customerbalanz" style="color:#222;">0.00</a>
                    </span>

                </strong>

            </label>

            <a href="#" class="pull-right" style="margin:15px 20px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>

        </div>
    </section>

    <!-- Main content -->
    <section class="content">

        <!--<div class="box">-->
        <?php
            $success_msg = $this->session->flashdata('success_msg');
            $error_msg = $this->session->flashdata('error_msg');
            if (!empty($success_msg) || !empty($error_msg)) {
            ?>
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                    ?>
                        <div class="alert alert-info information col-sm-12" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px;">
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
                        <div class="alert alert-warning information  col-sm-12" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16p;">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>
                    <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->

            <?php
            }
        ?>

        <form id="invoice" autocomplete="off" class="form-horizontal validate-form" action="<?php echo base_url('Budget_request/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();" onkeypress="return event.keyCode != 13;">

            <!-- header card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">

                <!-- row 1 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="venName" class="col-sm-12 p-0">Vendor Name&nbsp;<span style="color:red;">*</span> </label>
                            <select name="venName" id="venName" class="form-control selectize" required="" onchange="addNewVender()">

                                <option></option>

                                <?php if ($this->saveper[0]->vendorlist==1) { ?> <option >Add New</option> <?php } ?>

                                <option value=''>Advance Search</option>

                                <?php foreach ($venderList as $venders) { ?>
                                    <option value="<?php echo $venders->venderName; ?>" <?php if($venders->venderName == $header_data[0]->venName) { echo 'selected'; } ?> ><?php echo $venders->venderName; ?></option>
                                <?php } ?>

                            </select>
                            <?php echo form_error('venName'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="class_name" class="col-sm-12 p-0">Class&nbsp;<span style="color:red;">*</span> </label>
                            <select name="class_name" id="class_name" class="form-control selectize" onchange="addNewClass()">
                                <option value=""></option>
                                <?php foreach ($classList as $clases) { ?>
                                    <option <?php if($clases->className == $header_data[0]->class) { echo 'selected'; } ?> value="<?php echo $clases->className; ?>"> <?php echo $clases->className; ?></option>
                                <?php } ?>
                            </select>
                            <?php echo form_error('class_name'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="site_name" class="col-sm-12 p-0">Site&nbsp;<span style="color:red;">*</span> </label>
                            <select name="site_name" id="site_name" class="form-control selectize" onchange="addNewSite();">
                                <option value=""></option>
                                <?php foreach ($siteList as $sites) { ?>
                                    <option <?php if($sites->siteName == $header_data[0]->site) { echo 'selected'; } ?> value="<?php echo $sites->siteName ?>" <?php if ($sites->siteName == 'Main Branch') {} ?>><?php echo $sites->siteName ?></option>
                                <?php } ?>
                            </select>
                            <?php echo form_error('site_name'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="serial_no" class="col-sm-12 p-0">BR No&nbsp;<span style="color:red;">*</span> </label>
                            <input type="text" name="serial_no" id="serial_no" class="form-control text-right" readonly value="<?php echo $header_data[0]->serialNo; ?>">
                            <?php echo form_error('serial_no'); ?>
                        </div>
                    </div>

                </div>

                <!-- row 2 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="vendor_address" class="col-sm-12 p-0">Address&nbsp; </label>
                            <input type="text" name="vendor_address" id="vendor_address" class="form-control" value="<?php echo $header_data[0]->address; ?>">
                            <?php echo form_error('vendor_address'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="memo" class="col-sm-12 p-0">Memo&nbsp; </label>
                            <input type="text" name="memo" id="memo" class="form-control" value="<?php echo $header_data[0]->memo; ?>">
                            <?php echo form_error('memo'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="budget_period" class="col-sm-12 p-0">Budget Period&nbsp;<span style="color:red;">*</span> </label>
                            <select name="budget_period" id="budget_period" class="form-control selectize" onchange="setRequiredFeilds(this.value);checkGridData();">
                                <option></option>
                                <?php foreach($BudgetPeriodList as $row){ ?>
                                    <option value="<?php echo $row; ?>" <?php if($row == $header_data[0]->budget_period) { echo 'selected'; } ?>><?php echo $row; ?></option>
                                <?php } ?>
                            </select>
                            <?php echo form_error('budget_period'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="date" class="col-sm-12 p-0">Date&nbsp; </label>
                            <input type="text" name="date" id="date" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $header_data[0]->date; ?>">
                            <?php echo form_error('date'); ?>
                        </div>
                    </div>

                </div>

                <!-- row 3 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="vendor_shipmentno" class="col-sm-12 p-0">Shipment No&nbsp;</label>
                            <select name="vendor_shipmentno" id="vendor_shipmentno" class="form-control selectize" onchange="">
                                <option></option>
                                <?php foreach($shipmentNoList as $row){ ?>
                                    <option value="<?php echo $row->shipment_no; ?>" <?php if($row->shipment_no == $header_data[0]->vendor_shipmentno) { echo 'selected'; } ?>><?php echo $row->shipment_no; ?></option>
                                <?php } ?>
                            </select>
                            <?php echo form_error('vendor_shipmentno'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="due_date" class="col-sm-12 p-0">Due Date&nbsp; </label>
                            <input type="text" name="due_date" id="due_date" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $header_data[0]->due_date; ?>">
                            <?php echo form_error('due_date'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="year" class="col-sm-12 p-0">Year&nbsp;<span style="color:red;">*</span> </label>
                            <input type="text" name="year" id="year" class="form-control" onchange="checkGridData();" value="<?php echo $header_data[0]->year; ?>">
                            <?php echo form_error('year'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="month" class="col-sm-12 p-0">Month&nbsp;<span id="month_required_star" style="color:red;"></span> </label>
                            <select name="month" id="month" class="form-control selectize" onchange="checkGridData();">
                                <option></option>
                                <?php foreach($monthsList as $key=>$row){ ?>
                                    <option value="<?php echo ($key+1)<10 ? $key+1 : $key+1 ; ?>" <?php if($key+1 == $header_data[0]->month) { echo 'selected'; } ?>><?php echo $row; ?></option>
                                <?php } ?>
                            </select>
                            <?php echo form_error('month'); ?>
                        </div>
                    </div>

                </div>

            </div>

            <!-- grid card -->
            <div id="">

			    <div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">

                    <div class=" panel panel-body well m-0">

                        <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">

                            <table id="my_data_table_budget_request" name="my_data_table_budget_request" class="table table-bordered table-striped table-hover table-responsive " style="margin-bottom:10px;">

                                <thead style="background-color: white; " class="form-group-sm">

                                    <tr>
                                        <th style="width : 250px !important;">Account</th>
                                        <th style="width : 150px !important;">Budgeted Amount</th>
                                        <th style="width : 150px !important;">Utilized Amount</th>
                                        <th style="width : 150px !important;">Balance Amount</th>
                                        <th style="width : 150px !important;">Amount</th>
                                        <th style="width : 150px !important;">Vendor/Customer</th>
                                        <th style="width : 150px !important;">Site</th>
                                        <th style="width : 150px !important;">Class</th>
                                        <th style="width : 40px !important;"></th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                        $account = $accountCmbData['rowCount'];
                                        for ($i = 0; $i < count($grid_data); $i++) {
                                    ?>
                                        <tr>

                                            <!-- Account -->
                                            <td>
                                                <select name="account_name<?php echo $i; ?>" id="account_name<?php echo $i; ?>" class="form-conrol selectize" onchange="loadVenderORcus('<?php echo $i; ?>');loadGridBudgetData(<?php echo $i; ?>);">
                                                    <option value=""></option>
                                                    <?php for ($j = 0; $j < $account; $j++) { ?>
                                                        <option value="<?php echo $accountCmbData[$j]['value']; ?>" <?php if($grid_data[$i]->account_name == $accountCmbData[$j]['value']){ echo 'selected'; } ?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </td>

                                            <!-- Budgeted Amount -->
                                            <td>
                                                <input type="text" name="budgeted_amount<?php echo $i; ?>" id="budgeted_amount<?php echo $i; ?>" class="form-control text-right" readonly value="<?php echo number_format($grid_data[$i]->budgeted_amount, 2); ?>">
                                            </td>

                                            <!-- Utilized Amount -->
                                            <td>
                                                <input type="text" name="utilized_amount<?php echo $i; ?>" id="utilized_amount<?php echo $i; ?>" class="form-control text-right" readonly value="<?php echo number_format($grid_data[$i]->utilized_amount, 2); ?>">
                                            </td>

                                            <!-- Balance Amount -->
                                            <td>
                                                <input type="text" name="balance_amount<?php echo $i; ?>" id="balance_amount<?php echo $i; ?>" class="form-control text-right" readonly value="<?php echo number_format($grid_data[$i]->balance_amount, 2); ?>">
                                            </td>

                                            <!-- Amount -->
                                            <td>
                                                <input type="text" name="amount<?php echo $i; ?>" id="amount<?php echo $i; ?>" class="form-control text-right" value="<?php echo number_format($grid_data[$i]->amount, 2); ?>" onchange='setDecimalPlaces(this.id);validateRequestedAmount("<?php echo $i; ?>");'>
                                                <input type="hidden" name="hidden_amount<?php echo $i; ?>" id="hidden_amount<?php echo $i; ?>" class="form-control text-right" value="<?php echo number_format($grid_data[$i]->amount, 2); ?>">
                                            </td>

                                            <!-- Vendor/Customer -->
                                            <td>
                                                <select name="vendor_customer_name<?php echo $i; ?>" id="vendor_customer_name<?php echo $i; ?>" class="form-control selectize" onchange='setVendorCustomerType(<?php echo $i; ?>)'>
                                                    <option value=""></option>

                                                    <?php foreach ($VenCusList as $persons) { ?>

                                                        <?php if($grid_data[$i]->account_type=="payable" && $persons->Type=='Vendor') { ?>

                                                            <option value="<?php echo $persons->ven_cus ?>" <?php if($grid_data[$i]->vendor_name == $persons->ven_cus){ echo 'selected'; } ?> data-type="<?php echo $persons->Type;?>"><?php echo $persons->ven_cus ?></option>

                                                        <?php } else if($grid_data[$i]->account_type=="receivable" && $persons->Type=='Customer') { ?>

                                                            <option value="<?php echo $persons->ven_cus ?>" <?php if($grid_data[$i]->customer_name == $persons->ven_cus){ echo 'selected'; } ?> data-type="<?php echo $persons->Type;?>"><?php echo $persons->ven_cus ?></option>

                                                        <?php } else if($grid_data[$i]->account_type==""){ ?>

                                                            <option value="<?php echo $persons->ven_cus ?>" <?php if($grid_data[$i]->customer_name == $persons->ven_cus || $grid_data[$i]->vendor_name == $persons->ven_cus){ echo 'selected'; } ?> data-type="<?php echo $persons->Type;?>"><?php echo $persons->ven_cus ?></option>

                                                        <?php } ?>

                                                    <?php } ?>

                                                </select>
                                            </td>

                                            <!-- Site -->
                                            <td>
                                                <select name="site_name<?php echo $i; ?>" id="site_name<?php echo $i; ?>" class="form-control selectize">
                                                    <option value="" selected></option>
                                                    <?php foreach ($siteList as $sites) { ?>
                                                        <option value="<?php echo $sites->siteName ?>" <?php if($grid_data[$i]->site_name == $sites->siteName){ echo 'selected'; } ?>><?php echo $sites->siteName ?></option>
                                                    <?php } ?>
                                                </select>
                                            </td>

                                            <!-- Class -->
                                            <td>
                                                <select name="class_name<?php echo $i; ?>" id="class_name<?php echo $i; ?>" class="form-control selectize">
                                                    <option value="" selected></option>
                                                    <?php foreach ($classList as $clases) { ?>
                                                        <option value="<?php echo $clases->className; ?>" <?php if($grid_data[$i]->class_name == $clases->className){ echo 'selected'; } ?>> <?php echo $clases->className; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </td>

                                            <td class="text-blue text-center">
                                                <button class="btn-grid-delete" type="button" onclick="deleteTableRow(<?php echo $i; ?>)" ><i class="fa fa-trash fa-lg text-blue text-right"> </i></button>
                                                <input type='hidden' id='account_type<?php echo $i; ?>' name='account_type<?php echo $i; ?>' value='<?php echo $grid_data[$i]->account_type; ?>' >
                                                <input type='hidden' id='vendor_customer_type<?php echo $i; ?>' name='vendor_customer_type<?php echo $i; ?>' value='<?php echo $grid_data[$i]->vendor_customer_type; ?>' >
                                            </td>

                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>

                                <tfoot class="no-padding">

                                    <tr style="">

                                        <td colspan="7" style="padding-top : 25px !important;">
                                            <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                                        </td>

                                        <td colspan="1" class="text-center" style="padding-top : 7px !important;">
                                            <br>
                                            <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i>
                                                Add Lines
                                            </button>
                                        </td>

                                    </tr>

                                </tfoot>

                            </table>

                        </div>

                    </div>

                </div>

            </div>
            <!-- /grid card -->


            <!-- footer card -->
            <div class="box col-sm-12" style="border:none;padding: 0;" >

                <!-- footer buttons -->
                <div class="box-footer" style="padding-top:0;padding-right:15px;">

                    <div class="col-sm-12 btn-toolbar">

                        <?php if($header_data[0]->app=='T'){ ?>

                            <button type="submit" value="print_preview" onclick="" id="print_preview" name="print_preview" class="btn btn-default pull-right " style="margin-top: 45px;margin-left: 50px;"><i class="fa fa-print" style="position: static"></i> Print </button>

                            <style>
                                .stamp{
                                    border-top: red solid 2px;
                                    border-bottom: red solid 2px;
                                    padding: 10px 15px;
                                }

                            </style>

                            <h2 class="text-red pull-right stamp">APPROVED</h2>



                        <?php }else{ ?>
                            <button type="reset" onclick="refreshPage();" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset
                            </button>

                            <button type="submit" value="update_print" onclick="" id="update_print" name="update_print" class="btn btn-default pull-right "><i class="fa fa-print" style="position: static"></i> Update & Print
                            </button>

                            <button type="submit" class="btn btn-danger pull-right " value="delete" name="delete" value="delete" type="button" onclick=""> Delete
                            </button>

                            <button type="submit" id="update" onclick="" name="update" value="update" class="btn bg-purple pull-right "> Update
                            </button>
                        <?php } ?>

                    </div>

                </div>

                <input type="hidden" value="<?php echo count($grid_data);?>" class="form-control" name="rowCount" id="rowCount">
                <input type="hidden" value="<?php echo $header_data[0]->id;?>" class="form-control" name="form_id" id="form_id">

            </div>

        </form>

        <!--==================================================================================Models====================================-->

        <!--======================model Site============================-->
        <form id="sitesModal_form" class="form-horizontal">
            <div class="modal fade sitesModal " tabindex="-1" data-backdrop="static" data-keyboard="false" id="sitesModal" role="dialog">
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
                                    <span id="errorMsg"></span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="telophone" class="col-sm-3 ">Telephone &nbsp;

                                </label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="telophone" id="telophone" placeholder="">

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="siteadd" class="col-sm-3 ">
                                    Address
                                </label>
                                <div class="col-sm-8">
                                    <textarea id="siteadd" name="siteadd" class="form-control" placeholder="address"></textarea>

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="k" id="f" class="col-sm-3 ">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>

                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSavesite" name="btnSavesite" class="btn btn-info oredrBy " onclick="saveSitePopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New
                                    </button>
                                    <button type="button" id="btnSavesite" class="btn btn-success " onclick="saveSitePopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close
                                    </button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

        <!--======================model Class============================-->
        <form id="ClassModal_form" class="form-horizontal">
            <div class="modal fade ClassModal " tabindex="-1" data-backdrop="static" data-keyboard="false" id="ClassModal" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center ">

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Class List</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="class_name" class="col-sm-3 ">Class Name &nbsp;<span style="color: red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="class_name" id="class_name" placeholder=" class name">
                                    <span id="errorMsg4"></span>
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
                                    <label for="lblClassDetails" id="lblClassDetails" class="col-sm- ">&nbsp;</label>
                                </div>


                            </div>

                            <div class="flex-columns">
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button" id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy " onclick="saveClassPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New
                                        </button>
                                        <button type="button" id="btnSaveClass" class="btn btn-success " onclick="saveClassPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close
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

        <!--==================================================================================Models====================================-->

        <script>
            window.onload = $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
        </script>

        <script>

            window.onload = function() {

            }

            function saveSitePopup(btnType) {
                var sitename = document.getElementById("sitename").value; // this is txtSite textbox value.
                var telophone = document.getElementById("telophone").value; //
                var siteadd = document.getElementById("siteadd").value; // .
                if (sitename != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveSitePopup"); ?>",
                        type: 'POST',
                        data: {
                            "sitename": sitename,
                            "telophone": telophone,
                            "siteadd": siteadd,
                        },
                        success: function(data) {
                            if (data == 'exist') {
                                document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Site Name Already Exist</span>';
                                document.getElementById('lblsiteDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblsiteDetails').style.color = "Green";
                                    $(".errorMsg").fadeOut(3000);
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('site'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = sitename;
                                    } else {
                                        newOption.innerText = sitename;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("sitesModal_form").reset();
                                    //                                        document.getElementById("sitename").value = '';
                                    //                                        document.getElementById("telophone").value = '';
                                    //                                        document.getElementById("siteadd").value = '';
                                    document.getElementById("site").value = sitename;
                                    addNewSite();
                                    if (btnType === 'save&Close') {
                                        $('#sitesModal').modal('hide');
                                    }

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }

                            }
                            return;
                        }
                    });
                } else {
                    //                        alert('name Requird...');
                    document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('lblsiteDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }

            function addNewSite() {
                if ($("#site_name :selected").text() == 'Add New') {
                    document.getElementById('lblsiteDetails').innerHTML = '';
                    $('#sitesModal').modal('show');
                }

                var tableSize = $('#my_data_table_budget_request tbody tr').length;
                var site_name = $("#site_name :selected").text();
                for (var i = 0; i < tableSize; i++) {
                    var account_name = document.getElementById('account_name' + i).value;
                    var old_site_name = document.getElementById('site_name' + i).value;
                    // if (account_name != "" && old_site_name == "") {
                    if (account_name != "") {
                        document.getElementById('site_name' + i).value = site_name;
                    } else {
                        continue;
                    }
                    console.log(i);
                }

            }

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
                        success: function(data) {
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
                                    } else {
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

            function addNewClass() {
                if ($("#class_name :selected").text() == 'Add New') {
                    document.getElementById('lblClassDetails').innerHTML = '';
                    $('#ClassModal').modal('show');
                }
                var tableSize = $('#my_data_table_budget_request tbody tr').length;
                var class_name = $("#class_name :selected").text().trim();

                for (var i = 0; i < tableSize; i++) {
                    var account_name = document.getElementById('account_name' + i).value;
                    // if (account_name != "" && document.getElementById('class_name' + i).value == '') {
                    if (account_name != "") {
                        document.getElementById('class_name' + i).value = class_name;
                        $('.selectize').select2();
                    } else {
                        continue;
                    }
                }
            }

            function checkEmptyFielss() {

                // MHP 2022/05/24
                if (validatepostingDate()) {

                } else {
                    return false;
                }

                var tableSize = $('#my_data_table_budget_request tbody tr').length;
                for (var i = 0; i < tableSize; i++) {

                }

                if (status == 'true') {

                } else {
                    showErrorModal("You cannot record a blank transaction, Fill in the appopriate fields and try again");
                    return false;
                }
            }

            function addNewVender() {
                console.log($("#venName :selected").text());
                if ($("#venName :selected").text() == 'Add New') {
                    $('#venderModalNew').modal('show');
                }
                getUserOtherDetails();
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
                        success: function(data) {
                            var json_value = JSON.parse(data);
                            document.getElementById('vendor_address').value = json_value[0][0]['address'];

                            var txtNetDu = (json_value[0][0]['due']?json_value[0][0]['due']:0);
                            var dys = parseInt(txtNetDu);

                            console.log(date, txtNetDu, dys);

                            if (dys == '' || dys <= 0) {
                            } else {
                                addDays(date, dys);
                            }
                            refreshAllSelect();
                        }
                    });
                }
            }



            var item_row = 2;
            $('#addLines').click(function() {
                addNewLine();
            });

            function addNewLine() {

                item_row = $('#my_data_table_budget_request tbody tr').length;

                console.log(item_row);

                item_row++;

                console.log(item_row);

                $('#tblRowCounting1').html(item_row);
                $('#tblRowCounting2').html(item_row);

                var table = document.getElementById("my_data_table_budget_request");
                var row = table.insertRow(item_row);
                $("#my_data_table_budget_request tbody").append(row);

                var cell1 = row.insertCell(0);
                var cell2 = row.insertCell(1);
                var cell3 = row.insertCell(2);
                var cell4 = row.insertCell(3);
                var cell5 = row.insertCell(4);
                var cell6 = row.insertCell(5);
                var cell7 = row.insertCell(6);
                var cell8 = row.insertCell(7);
                var cell9 = row.insertCell(8);

                cell1.innerHTML = "<select name='account_name" + (item_row - 1) + "' id='account_name" + (item_row - 1) + "' class='form-conrol selectize' onchange='loadVenderORcus(" + (item_row - 1) + ");loadGridBudgetData(" + (item_row - 1) + ");'><option value=''></option><?php for ($j = 0; $j < $account; $j++) { ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option> <?php } ?> </select>";
                cell2.innerHTML = "<input type='text' name='budgeted_amount" + (item_row - 1) + "' id='budgeted_amount" + (item_row - 1) + "' class='form-control text-right' readonly>";
                cell3.innerHTML = "<input type='text' name='utilized_amount" + (item_row - 1) + "' id='utilized_amount" + (item_row - 1) + "' class='form-control text-right' readonly>";
                cell4.innerHTML = "<input type='text' name='balance_amount" + (item_row - 1) + "' id='balance_amount" + (item_row - 1) + "' class='form-control text-right' readonly>";
                cell5.innerHTML = "<input type='text' name='amount" + (item_row - 1) + "' id='amount" + (item_row - 1) + "' class='form-control text-right' onchange='setDecimalPlaces(this.id);validateRequestedAmount(" + (item_row - 1) + ");'>";
                cell5.innerHTML += "<input type='hidden' name='hidden_amount" + (item_row - 1) + "' id='hidden_amount" + (item_row - 1) + "' class='form-control text-right'>";
                cell6.innerHTML = "<select name='vendor_customer_name" + (item_row - 1) + "' id='vendor_customer_name" + (item_row - 1) + "' class='form-control selectize' onchange='setVendorCustomerType(" + (item_row - 1) + ")'> <option value='></option> </select>";
                cell7.innerHTML = "<select name='site_name" + (item_row - 1) + "' id='site_name" + (item_row - 1) + "' class='form-control selectize'> <option value='' selected></option> <?php foreach ($siteList as $sites) { ?><option value='<?php echo $sites->siteName ?>' <?php if ($sites->siteName == 'Main Branch') {} ?>><?php echo $sites->siteName ?></option><?php } ?></select>";
                cell8.innerHTML = "<select name='class_name" + (item_row - 1) + "' id='class_name" + (item_row - 1) + "' class='form-control selectize'> <option value='' selected></option> <?php foreach ($classList as $clases) { ?> <option value='<?php echo $clases->className; ?>'> <?php echo $clases->className; ?></option><?php } ?> </select>";
                cell9.innerHTML = "<button class='btn-grid-delete' type='button'onclick='deleteTableRow(" + (item_row - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button>";
                cell9.innerHTML += "<input type='hidden' id='account_type"+( item_row -1 )+"' name='account_type"+( item_row -1 )+"' value='' >";
                cell9.innerHTML += "<input type='hidden' id='vendor_customer_type"+( item_row -1 )+"' name='vendor_customer_type"+( item_row -1 )+"' value='' >";
                cell9.className = "text-blue text-center";

                $('#rowCount').val(item_row);
                $('.selectize').select2();
            }

            $('.selectize').select2();

            function refreshPage() {
                window.parent.location = window.parent.location.href;
            }

            function deleteTableRow(num) {
                document.getElementById('account_name' + num).value = '';
                document.getElementById('budgeted_amount' + num).value = '';
                document.getElementById('utilized_amount' + num).value = '';
                document.getElementById('balance_amount' + num).value = '';
                document.getElementById('amount' + num).value = '';
                document.getElementById('vendor_customer_name' + num).value = '';
                document.getElementById('site_name' + num).value = '';
                document.getElementById('class_name' + num).value = '';
                document.getElementById('account_type' + num).value = '';
                document.getElementById('vendor_customer_type' + num).value = '';
                $(".selectize").select2();
                refreshAllSelect();

            }


            function addDays(date, days) {
                if (isNaN(days)) {
                    days = 0;
                }
                var result = new Date(date);
                result.setDate(result.getDate() + days);
                var month = result.getMonth();
                month = month + 1;

                var day = result.getDate();
                var year = result.getFullYear();

                if(month<10){ month = "0"+month}
                if(day<10){ day = "0"+day}

                document.getElementById('due_date').value = '';
                document.getElementById('due_date').value = year + '-' + month + '-' + day;
            }

        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </div>
    <!--/.box  comment By Dilan-->

</section><!-- /.content -->

<script>

    function loadVenderORcus(no) {

        var tableSize = $('#my_data_table_budget_request tbody tr').length;
        if(no==tableSize-1){
            addNewLine();
        }

        var cmbAccSelectVal = document.getElementById('account_name'+no).value;
        var res = cmbAccSelectVal.split(":");
        var count = res.length - 1;
        var accountName = res[count];
        document.getElementById('vendor_customer_name' + no).innerHTML = "";

        if (cmbAccSelectVal != '') {

            $.ajax({
                url: '<?php echo base_url("Bill_Controll/getVenderORcusDetails"); ?>',
                type: 'POST',
                data: {
                    "accountName": cmbAccSelectVal,
                },
                success: function (data) {
                    var json_value = JSON.parse(data);
                    var str = "<option value=''>Select</option>";
                    for (var i = 0; i < json_value[0].length; i++) {
                        str += "<option value='" + json_value[0][i].ven_cus + "' data-type='" + json_value[0][i].Type + "'>" + json_value[0][i].ven_cus + "</option> ";
                    }
                    document.getElementById('vendor_customer_name' + no).innerHTML = str;
                    document.getElementById('account_type' + no).value = json_value[1];
                    document.getElementById('vendor_customer_type' + no).value = '';
                    refreshAllSelect();
                    setClassSite();
                }
            });

            return;

        } else {

            setClassSite();
            refreshAllSelect();

        }



    }

    $("#site_name").on('change',function () {
        setClassSite();
    });

    $("#class_name").on('change',function () {
        setClassSite();
    });

    function setClassSite() {

        var tableSize = $('#my_data_table_budget_request tbody tr').length;

        for(var z=0;z<tableSize;z++){

            if($("#site_name"+z).val().trim()=='' && $("#account_name"+z).val().trim()!=''){
                $("#site_name"+z).val($("#site_name").val());
            }else{
                // $("#site_name"+z).val('');
            }

            if($("#class_name"+z).val().trim()=='' && $("#account_name"+z).val().trim()!=''){
                $("#class_name"+z).val($("#class_name").val());
            }else{
                // $("#class_name"+z).val('');
            }

            console.log(z);

        }

        refreshAllSelect();
    }

</script>


<!-- 2023/03/08 - Ja000744 -->
<script>

    function checkGridData() {

        var budget_period = $("#budget_period").val();
        var year = $("#year").val();
        var month = $("#month").val();

        switch(budget_period){

            case 'Monthly' :
                if(budget_period && budget_period=='Monthly' && year && month) {
                    addNewLine();
                }else{
                    $("#my_data_table_budget_request tbody").html("");
                }
                break;

            case 'Yearly' :
                if(budget_period && budget_period=='Yearly' && year ){
                    addNewLine();
                }else{
                    $("#my_data_table_budget_request tbody").html("");
                }
                break;

            default :
                $("#my_data_table_budget_request tbody").html("");
                break;

        }

    }

    function setRequiredFeilds(budget_period){

        switch(budget_period){

            case 'Monthly':
                $("#month").prop("required", true);
                $("#month").attr("required", true);
                $("#month_required_star").html('*');
                break;

            case 'Yearly':
                $("#month").prop("required", false);
                $("#month").attr("required", false);
                $("#month_required_star").html('');
                break;

            default:
                $("#month").prop("required", false);
                $("#month").attr("required", false);
                $("#month_required_star").html('');
                break;

        }

    }

    function loadGridBudgetData(index){

        var budget_period = $("#budget_period").val();
        var year = $("#year").val();
        var month = $("#month").val();

        if(budget_period && budget_period=='Yearly' && year ){

            loadGridBudgetDataAjax(index);

        } else if(budget_period && budget_period=='Monthly' && year && month) {

            loadGridBudgetDataAjax(index);

        }else{

        }

    }

    function loadGridBudgetDataAjax(index){

        var budget_period = $("#budget_period").val();
        var year = $("#year").val();
        var month = $("#month").val();
        var accountName = $("#account_name"+index).val();

        if(accountName){



            $.ajax({
                url: "<?php echo base_url(); ?>Budget_request/loadGridBudgetDataAjax",
                sync: false,
                type: 'POST',
                data: {
                    'budget_period' : budget_period,
                    'year' : year,
                    'month' : month,
                    'accountName' : accountName
                },
                success: function (data) {
                    if(data){
                        var json_value      =   JSON.parse(data);

                        var budgetedAmount = 0;

                        // if(budget_period=="Monthly"){

                            if(json_value.budgeted){
                                switch(month){
                                    case '1' :
                                        budgetedAmount = json_value.budgeted[0].mon1;
                                        break;

                                    case '2' :
                                        budgetedAmount = json_value.budgeted[0].mon2;
                                        break;

                                    case '3' :
                                        budgetedAmount = json_value.budgeted[0].mon3;
                                        break;

                                    case '4' :
                                        budgetedAmount = json_value.budgeted[0].mon4;
                                        break;

                                    case '5' :
                                        budgetedAmount = json_value.budgeted[0].mon5;
                                        break;

                                    case '6' :
                                        budgetedAmount = json_value.budgeted[0].mon6;
                                        break;

                                    case '7' :
                                        budgetedAmount = json_value.budgeted[0].mon7;
                                        break;

                                    case '8' :
                                        budgetedAmount = json_value.budgeted[0].mon8;
                                        break;

                                    case '9' :
                                        budgetedAmount = json_value.budgeted[0].mon9;
                                        break;

                                    case '10' :
                                        budgetedAmount = json_value.budgeted[0].mon10;
                                        break;

                                    case '11' :
                                        budgetedAmount = json_value.budgeted[0].mon11;
                                        break;

                                    case '12' :
                                        budgetedAmount = json_value.budgeted[0].mon12;
                                        break;

                                    default :
                                        budgetedAmount = json_value.budgeted[0].total;
                                        break;

                                }
                            }

                            $("#budgeted_amount"+index).val(accounting.formatNumber(budgetedAmount,2));
                            $("#utilized_amount"+index).val(accounting.formatNumber(json_value.utilized[0].balance,2));
                            $("#balance_amount"+index).val(accounting.formatNumber(budgetedAmount - json_value.utilized[0].balance,2));

                        // }else if(budget_period=="Yearly"){

                        // }
                    }
                },
                complete: function(){

                }
            });
        }else{

        }

    }

    function setDecimalPlaces(element){
        $("#"+element).val(accounting.formatNumber($("#"+element).val(),2));
    }

    function setVendorCustomerType(index){
        var vendor_customer_type = $("#vendor_customer_name"+index).find(':selected').attr('data-type');
        $("#vendor_customer_type"+index).val(vendor_customer_type);
    }

    function showErrorModal(text){
        $("#errorModalText").html(text);
        $('#errorModal').modal('show');
    }

    function validateRequestedAmount(index){

        let accountName, budgetedAmount, requestedAmount, budget_period, year, month;

        budget_period = $("#budget_period").val();
        year = $("#year").val();
        month = $("#month").val();
        accountName         = $('#account_name'+index).val();
        budgetedAmount      = $('#budgeted_amount'+index).val();
        hiddenRequestedAmount     = $('#hidden_amount'+index).val();
        requestedAmount     = $('#amount'+index).val();

        budgetedAmount = parseFloat(budgetedAmount.replace(/[^0-9-.]/g, ''));
        if(isNaN(budgetedAmount)){
            budgetedAmount = 0;
        }

        requestedAmount = parseFloat(requestedAmount.replace(/[^0-9-.]/g, ''));
        if(isNaN(requestedAmount)){
            requestedAmount = 0;
        }

        hiddenRequestedAmount = parseFloat(hiddenRequestedAmount.replace(/[^0-9-.]/g, ''));
        if(isNaN(hiddenRequestedAmount)){
            hiddenRequestedAmount = 0;
        }

        // 2023/03/30 - Ja000840  - Budget Request Amount Validation
        $.ajax({
            url: "<?php echo base_url(); ?>Budget_request/getMaxAmountAllowToRequest",
            sync: false,
            type: 'POST',
            data: {
                'budget_period' : budget_period,
                'year' : year,
                'month' : month,
                'accountName' : accountName
            },
            success: function (data) {
                if(data){
                    var json_value      =   JSON.parse(data);
                    var budgetedAmountForTheSelectedPeriod = json_value.budgetedAmountForTheSelectedPeriod;
                    var totalAlreadyRequestedAmount = json_value.totalAlreadyRequestedAmount;

                    var totalRequestedAmount = (totalAlreadyRequestedAmount+requestedAmount-hiddenRequestedAmount);

                    if(totalRequestedAmount > budgetedAmountForTheSelectedPeriod){
                        showErrorModal("You cannot request more than budgeted amount for the selected period");
                        $('#amount'+index).val(accounting.formatNumber(hiddenRequestedAmount, 2));
                    }else{
                        $('#hidden_amount'+index).val(accounting.formatNumber(requestedAmount, 2));
                    }

                }
            }
        });

        // if(budgetedAmount<requestedAmount){
        //     showErrorModal(`You cannot enter New Amount more than Budgeted Amount. Check ${accountName} account.`);
        //     $('#amount'+index).val(accounting.formatNumber(hiddenRequestedAmount,2));
        // }

    }

</script>

<div id="errorModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="errorModalText" style="text-align: center;">
                <p></p>
            </div>
            <div class="modal-footer">
                <center>
                    <button onclick="" data-dismiss="modal" class="btn btn-success">OK</button>
                </center>
            </div>
        </div>

    </div>
</div>
