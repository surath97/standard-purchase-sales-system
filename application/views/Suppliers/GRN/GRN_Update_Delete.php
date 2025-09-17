<?php 
	/* ***********
	*
	* redesigned by MHP 2021/03
	*
	************* */
?>

<style>

    #aa {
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

    #space {
        width: 3px;
    }

    . {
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

<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">

        <div class="col-sm-2 heading" style="padding-bottom:15px;width:160px !important;">
            <h1 >
                <i class="fa fa-briefcase"></i>
                GRN
                <!--<small>it all starts here</small>-->
            </h1>
        </div>

        <div class="col-sm-12 p-0 master-form-buttons pull-right" style="width:auto !important;">

            <label class="pull-right" style="margin-top:15px;"> 

                <strong style="margin-right:0px;">

                    <span style="color:black;"> 
                        <i class="fa fa-user"></i> Saved User: &nbsp;
                    </span> 
                    <?php echo $get_Save1[0]->username;?>

                    <span style="color:black;padding-left:20px;"> 
                        <i class="fa fa-calendar"></i> Datetime: &nbsp;
                    </span> 
                    <?php echo $get_Save1[0]->datetime;;?>

                    <span style="color:black;padding-left:20px;"> 
                        <i class="fa fa-money"></i>
                        Rs: <a id="customerbalanz" style="color:#222;">0.00</a>
                    </span>

                    <span style="color:black;padding-left:20px;"> 
                        <i class="fa fa-money"></i>
                        Credit Limit: <a id="customerbalanz2" style="color:#222;">0.00</a>
                        <input type="hidden" id="txtcustomerbalanz2">
                    </span>
                    
                </strong>

            </label>

            <a href="#" class="pull-right" style="margin:15px 20px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
            
        </div>

    </section>


    <!-- Main content -->
    <section class="content">

        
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
                        <div class="alert alert-info information col-sm-10"
                             style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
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
                        <div class="alert alert-warning information col-sm-10"
                             style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>
                    <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>
                </h5>
                <!--                <div class="box-tools pull-right">
                                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                                </div>-->
            </div>
            <?php
            }
        ?>

       
        <!--***********************Start creating your amazing application!**********************-->
        <form id="Purches_requsisition" class="form-horizontal "
                action="<?php echo base_url('Grn_control/submitForm'); ?>" method="post" autocomplete="off"
                onsubmit="return checkEmptyFielss();" onkeypress="return event.keyCode != 13;">

            <input type="hidden" value="<?php echo $get_Save1[0]->id; ?>" class="form-control" name="id" id="id"
                    placeholder="">

            <!-- header card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">

                <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->

                <?PHP
                    if($this->dateControlForm[2]->form == 'GRN'){

                        $backDate = $this->dateControlForm[2]->backDate;
                        $forwardDate = $this->dateControlForm[2]->forwardDate;
                        $isCheckckb = $this->dateControlForm[2]->isCheckckb;
                    }else{

                        $backDate =0;
                            $forwardDate =0;
                            $isCheckckb =0;
                        }
                ?>

                <?PHP $prtQty =  $resultIsTransToGRNRTN[0]->prtQty;?>

                <!-- row 1 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-4">
                        <div class="form-group-sm ">
                            <label for="venName" class=" ">Vendor Name&nbsp; <span
                                    style="color:red;">*</span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="venName" id="venName" class="form-control selectize" required=""
                                    onchange="addNewVender()">
                                <option></option>
                                <?php if ($this->saveper[0]->vendorlist==1) { ?> <option >Add New</option> <?php } ?>
                                <option value=''>Advance Search</option>
                                <?php
                                foreach ($venderList as $venders) {

                                    if ($venders->blacklisted == '0' || ($venders->venderName == $get_Save1[0]->cusName)) {
                                        ?>
                                        <option value="<?php echo $venders->venderName; ?>"<?php
                                        if ($get_Save1[0]->cusName == $venders->venderName) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $venders->venderName; ?></option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('venName'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-3 hide">
                        <div class="<?php if ($cusHList[0]->class == "1") { ?>form-group-sm <?php } else { ?> hidden<?php } ?>">
                            <label for="clz"
                                    class=" "><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->classtitle);
                                }
                                ?></label>
                            <!--<div class="col-sm-8">-->
                            <select name="class" id="class" class="form-control" onchange="addNewClass()">
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php
                                foreach ($classList as $clases) {
                                    ?>

                                    <option value="<?php echo $clases->className; ?>" <?php
                                    if ($get_Save1[0]->class == $clases->className) {
                                        echo 'selected';
                                    }
                                    ?>><?php echo $clases->className; ?></option>

                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('class'); ?>

                        </div>
                    </div>

                    <div class="col-sm-3  <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?> ">
                        <div class="form-group-sm">
                            <label for="site"
                                    class=""><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->sitetitle);
                                }
                                ?> <font color="red"><?php if($this->siteValidate==1){echo "*";}?></font>
                            </label>
                            <!--<div class="col-sm-8">-->
                            <select name="site"
                                    id="site" <?php if($this->siteValidate==1){echo " required";}?>
                                    class="form-control" onchange="addNewSite()">
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php if ($_SESSION['session_user_data']['userAssignSite'] > 0) { ?>
                                    <!--<option disabled="true">Add New</option>-->
                                <?php } else { ?>
                                <!--  <option>Add New</option>-->

                                <?php } ?>
                                <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>"<?php
                                    if ($get_Save4[0]->footer_cmb == $sites->siteName) {
                                        echo 'selected';
                                    }
                                    ?>><?php echo $sites->siteName ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    
                    <div class="col-sm-2 row pull-right hide">
                        <div class="form-group-sm">
                            <label for="transFerTo" class="">Transfer To&nbsp;</label>
                            <div class="">
                                <select name="transFerTo" id="transFerTo" class="form-control pull-right"
                                        onchange="transferPurchaseRequisition()">
                                    <option></option>
                                    <!--                                                <option value="GRN">GRN</option>-->
                                    <!--                                                <option value="IssueNote">Issue Note</option>-->
                                    <!--                                                <option value="JobOrder">Job Order</option>-->
                                    <!--                                                <option value="Multi">Multi</option>-->
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 row hide" >
                        <label for="cmbAccount" class="col-sm-4 ">Account &nbsp; </label>
                        <div class="col-sm-8">
                            <select name="cmbAccount" id="cmbAccount" class="form-control" 
                                    style="width: 200px" onchange="get_ID_accordingToSIndex()">
                                <option
                                    value="<?php echo $get_account[0]->acc; ?>"><?php echo $get_account[0]->acc; ?></option>
                                <?php
                                $item = $accountCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                    ?>
                                    <option
                                        value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- row 2 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-4">
                        <div class="form-group-sm ">
                            <label for="add" class="">
                                Address &nbsp;
                            </label>
                            <!--<div class="col-sm-8">-->
                            <textarea id="address" name="address" class="form-control"
                                        placeholder="address" style="width: 100%; height: 84px;"><?php echo $get_Save1[0]->Address; ?></textarea>
                            <?php // echo form_error('address'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="deliverDestination" class="">
                                Delivery Destination
                            </label>
                            <!--<div class="col-sm-8">-->
                            <textarea id="deliverDestination" name="deliverDestination" class="form-control"
                                        placeholder="deliver destination" style="width: 100%; height: 84px;"><?php echo $get_Save2[0]->del_destination; ?></textarea>
                        </div>
                    </div>

                    <div class="col-sm-2 col-sm-offset-1 ">

                        <div class="form-group-sm">
                            <label for="ship_id" class="">Ship No&nbsp;</label>
                            <div class="">
                                <select name="ship_id" id="ship_id" class="form-control">
                                    <option></option>
                                    <?PHP foreach($shiplist as $s_list){?>
                                    <option value="<?PHP echo $s_list->id;?>" <?PHP if($get_Save4[0]->ship_no ==$s_list->shipment_no) echo 'selected';?>><?PHP echo $s_list->shipment_no;?></option>
                                    <?PHP } ?>
                                </select>
                            </div>
                            <input type="hidden"  id="ship_no"  name="ship_no" value=""/>
                        </div>

                        <?PHP
                            //print_r($resultIsApprove);
                            if($resultIsApprove =='T'){
                        ?>
                            <img src="<?php echo base_url("assets/img/approved stamp.jpg")?>" style="width: 100px">
                        <?PHP
                            }else echo '';
                        ?>
                    </div>

                    <div class="col-sm-2" style="">

                        <div class="">

                            <div class="form-group-sm">
                                <label for="serialno" class="  " style="text-align: left;">
                                    GRN No&nbsp;<span style="color:red;"></span></label>
                                <div class="" >
                                    <input type="text" class="form-control "
                                            style="text-align: right;" readonly=""
                                            value="<?php echo $get_Save1[0]->serialNo; ?>" name="serialno"
                                            id="serialno" placeholder="">

                                </div>
                                <?php echo form_error('serialno'); ?>
                                <!--</div>-->
                            </div>

                            <div class="form-group-sm ">
                                <label for="date" class="  " style="text-align: left;"> Date
                                    &nbsp;<span style="color:red;"></span></label>
                                <div class="">
                                    <input type="text" class="form-control date-picker" readonly=""
                                            data-date-format="yyyy-mm-dd" value="<?php echo $get_Save1[0]->date; ?>"
                                            name="date" id="date" placeholder="" onchange="validateDate();validatepostingDate();//addTerms_mod_frm()" />

                                </div>
                                <?php echo form_error('date'); ?>
                            </div>

                        </div>

                    </div>

                </div>

                    
                <div class="box-header with-border hidden">
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool cols" data-widget="collapse"
                                data-toggle="tooltip" title="Add Header"><i class="fa fa-plus"></i></button>
                    </div>
                </div>

                <div class="box-body p-0">

                    <div class="<?php if ($cusHList[0]->orderBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="orderByM">
                        <label for="orderBy" id="orderBy"
                                class=" "><?php if ($cusHList[0]->orderBytitle == "") { ?>Order By <?php
                            } else {
                                echo htmlentities($cusHList[0]->orderBytitle);
                            }
                            ?> </label>
                        <!--<div class="col-sm-8">-->
                        <select name="orderBy" id="orderBy" class="form-control" onchange="addNewOredrBy()">
                            <option></option>

                            <?php
                            foreach ($orderBy as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"<?php
                                if ($get_Save2[0]->order_by == $row->name) {
                                    echo 'selected';
                                }
                                ?>><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select>

                        <?php echo form_error('orderBy'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->checkedBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="checkedByM">
                        <label for="chackedBy" id="chackedBy"
                                class=" "><?php if ($cusHList[0]->checkedBytitle == "") { ?>Checked By <?php
                            } else {
                                echo htmlentities($cusHList[0]->checkedBytitle);
                            }
                            ?> </label>
                        <br>
                        <select name="chackedBy" id="chackedBy" class="form-control" onchange="addNewCheckBy()">
                            <option></option>

                            <?php
                            foreach ($cheakBy as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"<?php
                                if ($get_Save2[0]->checked_by == $row->name) {
                                    echo 'selected';
                                }
                                ?>><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('chackedBy'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->buyer == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="byerM">
                        <label for="byer" id="byer"
                                class=" "><?php if ($cusHList[0]->buyertitle == "") { ?>Buyer <?php
                            } else {
                                echo htmlentities($cusHList[0]->buyertitle);
                            }
                            ?> </label>
                        <!--<div class="col-sm-8">-->
                        <select name="byer" id="byer" class="form-control" onchange="addNewByearNew()">
                            <option></option>
                            <?php if ($this->saveper[0]->replist ==1 ){ ?> <option>Add New</option>  <?php } ?>
                            <?php
                            foreach ($byer as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"<?php
                                if ($get_Save2[0]->buyer == $row->name) {
                                    echo 'selected';
                                }
                                ?>><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('byer'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->shipVia == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="shipViaM" hidden>
                        <label for="shipVia" id="shipVia"
                                class=" "><?php if ($cusHList[0]->shipViatitle == "") { ?>Ship Via <?php
                            } else {
                                echo htmlentities($cusHList[0]->shipViatitle);
                            }
                            ?> </label>
                        <!--<div class="col-sm-8">-->
                        <select name="shipVia" id="shipVia" class="form-control" onchange="addShipVia()">
                            <option></option>
                            <option>Add New</option>
                            <?php
                            foreach ($shipVia as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"<?php
                                if ($get_Save2[0]->ship_via == $row->name) {
                                    echo 'selected';
                                }
                                ?>><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('shipVia'); ?>
                        <!--</div>-->
                    </div>

                    <!--</div>-->

                    <div class="<?php if ($cusHList[0]->poNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="ponoM">
                        <label for="_pono" id="_pono"
                                class=""><?php if ($cusHList[0]->poNotitle == "") { ?>PO No <?php
                            } else {
                                echo htmlentities($cusHList[0]->poNotitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" name="pono" id="pono" value="<?php echo $get_Save2[0]->po_no;?>">
                        <?php echo form_error('pono'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->other3 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="other3M">
                        <label for="other3" id="other3"
                                class=" "><?php if ($cusHList[0]->other3title == "") { ?>Other 3; <?php
                            } else {
                                echo htmlentities($cusHList[0]->other3title);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" name="other3" id="other3" placeholder=" other 3" value="<?php echo $get_Save2[0]->other3;?>">
                        <?php echo form_error('other3'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->expDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="expectDateM">
                        <label for="_Expectdate" id="_Expectdate"
                                class=" "><?php if ($cusHList[0]->expDatetitle == "") { ?>Expected Date; <?php
                            } else {
                                echo htmlentities($cusHList[0]->expDatetitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group w-100">
                            <input type="text" class="form-control date-picker  w-100"
                                    value="<?php echo $get_Save2[0]->expected; ?>" data-date-format="yyyy-mm-dd"
                                    name="expectdate" id="expectdate" placeholder="">

                        </div>
                        <?php echo form_error('expectdate'); ?>
                        <!--</div>-->
                    </div>

                    <!--<div class="form-group-sm row col-sm-12">
                        <label for="_duedate" class=""> Due Date &nbsp;</label>
                        <div class="col-sm-8 ">
                        <div class=" input-group">
                            <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">
                        </div>
                        <?php echo form_error('duedate'); ?>
                        </div>
                    </div>-->

                    <div class="<?php if ($cusHList[0]->jobNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="jobNoM">
                        <label for="jobNo" id="jobNo"
                                class=" "><?php if ($cusHList[0]->jobNotitle == "") { ?>Job No <?php
                            } else {
                                echo htmlentities($cusHList[0]->jobNotitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <select name="jobNo" id="jobNo" class="form-control" onchange="addJobNo()">
                            <option></option>
                            <option>Add New</option>
                            <?php foreach ($jobNo as $jobs) { ?>
                                <option value="<?php echo $jobs->jobNo ?>"<?php
                                if ($get_Save2[0]->job_no == $jobs->jobNo) {
                                    echo 'selected';
                                }
                                ?>><?php echo $jobs->jobNo ?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('jobNo'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->attent == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="attentM">
                        <label for="attent"
                                class=" "><?php if ($cusHList[0]->attenttitle == "") { ?>Attent <?php
                            } else {
                                echo htmlentities($cusHList[0]->attenttitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" name="attent" id="attent" value="<?php echo $get_Save2[0]->attent; ?>">
                        <?php echo form_error('attent'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->terms == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="termsM">
                        <label for="terms" id="terms"
                                class=" "><?php if ($cusHList[0]->termstitle == "") { ?>Terms&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->termstitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <select name="terms" id="terms" class="form-control" onchange="addTerms_mod_frm()">
                            <option></option>
                            <option>Add New</option>
                            <?php
                            foreach ($terms as $row) {
                                ?>

                                <option value="<?php echo $row->terms; ?>"<?php
                                if ($get_Save2[0]->terms == $row->terms) {
                                    echo 'selected';
                                }
                                ?>><?php echo $row->terms; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('terms'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->dueDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="dueDateM">
                        <label for="_duedate" id="_duedate"
                                class=""><?php if ($cusHList[0]->dueDatetitle == "") { ?>Due Date <?php
                            } else {
                                echo htmlentities($cusHList[0]->dueDatetitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group w-100">
                            <input type="text" class="form-control date-picker w-100"
                                    value="<?php echo $get_Save2[0]->due_date; ?>" data-date-format="yyyy-mm-dd"
                                    name="duedate" id="duedate" placeholder="">

                        </div>
                        <?php echo form_error('duedate'); ?>
                        <!--</div>-->
                    </div>

                    <div class="form-group-sm col-sm-2">
                        <label for="piinvoiceid" class=""> PO No &nbsp;</label>
                        <div class=" input-group w-100">
                            <input type="text" class="form-control w-100"  readonly   value="<?php echo $get_Save2[0]->poid; ?>" name="poid" id="poid" placeholder="">
                        </div>
                    </div>

                    <!-- <div class="form-group-sm row col-sm-12">
                        <label for="fob" class=" ">FOB&nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" name="fob" id="fob" >
                        <?php echo form_error('fob'); ?>
                        </div>
                    </div>-->

                    <div class="<?php if ($cusHList[0]->deliverTo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="deliverM">
                        <label for="deliverTo" id="deliverTo"
                                class=""><?php if ($cusHList[0]->deliverTotitle == "") { ?>Deliver To <?php
                            } else {
                                echo htmlentities($cusHList[0]->deliverTotitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" value="<?php echo $get_Save2[0]->deliver_to; ?>"
                                name="deliverTo" id="deliverTo">
                        <?php echo form_error('deliverTo'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->fob == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="fobM">
                        <label for="fob" id="fob"
                                class=" "><?php if ($cusHList[0]->fobtitle == "") { ?>FOB&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->fobtitle);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" value="<?php echo $get_Save2[0]->FOB; ?>" name="fob"
                                id="fob">
                        <?php echo form_error('fob'); ?>
                        <!--</div>-->
                    </div>

                    <!-- <div class="form-group-sm row col-sm-12">
                        <label for="jobOrderNo" class="">Job Order No&nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
                        <?php echo form_error('jobOrderNo'); ?>
                        </div>
                    </div>-->

                    <div class="<?php if ($cusHList[0]->other1 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="other1M">
                        <label for="other1" id="other1"
                                class=" "><?php if ($cusHList[0]->other1title == "") { ?>Other 1&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->other1title);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" value="<?php echo $get_Save2[0]->other1; ?>"
                                name="other1" id="other1">
                        <?php echo form_error('other1'); ?>
                        <!--</div>-->
                    </div>

                    <div class="<?php if ($cusHList[0]->other2 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>"
                        id="other2M">
                        <label for="_other2" id="_other2"
                                class=" "><?php if ($cusHList[0]->other2title == "") { ?>Other 2&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->other2title);
                            }
                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" value="<?php echo $get_Save2[0]->other2; ?>"
                                name="other2" id="other2">
                        <?php echo form_error('other2'); ?>
                        <!--</div>-->
                    </div>

                </div>

            </div>
            <!-- /header card -->


            <!-- grid card -->
			<div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">
                    
                <!--<div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-table fa-fw"></i> Table</h3>
                </div> -->

                <div class=" panel panel-body well m-0">

                    <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">
                            
                        <!--max-height: 300px; overflow-y: scroll;-->
                        <table id="my_data_table_33" name="my_data_table_3"
                                class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;margin-bottom:10px;">

                            <thead style="background-color: white; " class="form-group-sm">
                                
                                <tr>

                                    <th style="width:225px !important">Item Code</th>
                                    <th style="width:225px !important">Description</th>
                                    <th style="width:75px !important">Qty</th>
                                    <th style="width:100px !important">Rate</th>
                                    <th style="width:125px !important">Amount</th>
                                    <th style="width:60px !important" <?php //if ($cusHList[0]->discount == "1") { ?><?php //} else { ?> <?php //} ?>><?php //if ($cusHList[0]->discounttitle == "") { ?>Disc&nbsp;%&nbsp; <?php
                                        //} else {
                                        //    echo htmlentities($cusHList[0]->discounttitle) . "%";
                                        //}
                                        ?></th>
                                    <th style="width:70px !important" <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->discounttitle);
                                        }
                                        ?></th>
                                    <th style="width:125px !important">Total</th>
                                    <th style="width:125px !important" hidden><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->classtitle);
                                        }
                                        ?></th>
                                    <th style="width:125px !important" <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->sitetitle);
                                        }
                                        ?></th>
                                    <!--<th style="width:225px !important">up</th>-->
                                    <th style="width:85px !important" <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->unittitle);
                                        }
                                        ?></th>
                                    <th style="width:38px !important"></th>
                                    <th style="width:225px !important" hidden=""></th>
                                    <?php
                                    if($this->serialTracking){?>
                                        <th style="width:38px !important">SN</th>
                                    <?php } ?>
                                    <!--<th>Action </th>-->

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                    $rowCount = $get_Save3['numRow'];
                                    $item = $itemCmbData['rowCount'];
                                                        //                 $item = $itemCmbData['rowCount'];
                                    for ($i = 0; $i < $rowCount; $i++) {
                                    $serialList =   $get_Save3['res'][$i]->other3_20;
                                ?>

                                    <tr>

                                        <td id="itemCode_td<?php echo $i; ?>"><select
                                                name="itemCode_se<?php echo $i; ?>"
                                                class="form-control-sm items selectize"
                                                id="itemCode_se<?php echo $i; ?>" style="width:100%;height:30px;"
                                                onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                                <option></option>
                                                <option value=''>Advance Search</option>
                                                <option value="<?php echo $get_Save3['res'][$i]->item; ?>" selected><?php echo $get_Save3['res'][$i]->item; ?></option> 
                                                
                                                <?php for ($j = 0; $j < $item; $j++) { ?>
                                                    <option value="<?php echo $itemCmbData[$j]['value']; ?>"><?php echo $itemCmbData[$j]['text']; ?></option>
                                                <?PHP } ?>
                                                
                                                <!--<option></option>-->

                                                </select>
                                        </td>

                                        <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>"
                                                                                   name="desc_td<?php echo $i; ?>"
                                                                                   class="form-control-sm" rows="1"
                                                                                   placeholder=""
                                                                                   style="width:100%;height:30px;font-size: 9"><?php echo $get_Save3['res'][$i]->des_1; ?></textarea>
                                        </td>

                                        <td id="qty_td<?php echo $i; ?>"><input type="number"  <?php if(!empty($serialList)){echo "readonly";}?>
                                                                                value="<?php echo $get_Save3['res'][$i]->qty_2; ?>"
                                                                                 step="0.01" class="form-control-sm"
                                                                                name="qty_txt<?php echo $i; ?>"
                                                                                id="qty_txt<?php echo $i; ?>"
                                                                                style="width:100%;height:30px;text-align: center;"
                                                                                min="0"
                                                                                onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')">
                                        </td>

                                        <!--onblur="calcAmount('<?php // echo $i; 
                                                                                                                    ?>')" calculations(no) -->
                                        <td id="rate_td<?php echo $i; ?>"><input type="text"
                                                                                 value="<?php echo number_format($get_Save3['res'][$i]->rate_3, '2', '.', ','); ?>"
                                                                                 min="0" step="any"
                                                                                 class="form-control-sm"
                                                                                 name="rate_txt<?php echo $i; ?>"
                                                                                 id="rate_txt<?php echo $i; ?>"
                                                                                 style="width:100%;height:30px;text-align: right;"
                                                                                 onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"
                                                                                 onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')">
                                        </td>

                                        <!--onblur="calcAmount('<?php // echo $i;    
                                                                                                                                                          ?>')" -->
                                        <td id="amout_td<?php echo $i; ?>"><input type="text"
                                                                                  value="<?php echo number_format($get_Save3['res'][$i]->amount_4, '2', '.', ','); ?>"
                                                                                  class="form-control-sm"
                                                                                  name="amount_txt<?php echo $i; ?>"
                                                                                  id="amount_txt<?php echo $i; ?>"
                                                                                  style="width:100%;height:30px;text-align: right;"
                                                                                  onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')"
                                                                                  onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')">
                                        </td>

                                        <!--onblur="calcRate('<?php // echo $i;   
                                                                                                                          ?>')"-->
                                        <td <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                            id="disRate_td<?php echo $i; ?>"><input type="number"
                                                                                    value="<?php echo number_format($get_Save3['res'][$i]->dis_rate_5, '2', '.', ','); ?>"
                                                                                    min="0" step="any"
                                                                                    class="form-control-sm"
                                                                                    name="discountRate_txt<?php echo $i; ?>"
                                                                                    id="discountRate_txt<?php echo $i; ?>"
                                                                                    style="width:100%;height:30px;text-align: center;"
                                                                                    onchange="calculateDiscount('<?php echo $i; ?>')">
                                        </td>
                                        
                                        <!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->

                                        <td <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                            id="discount_t<?php echo $i; ?>"><input type="text"
                                                                                    value="<?php echo number_format($get_Save3['res'][$i]->discount_6, '2', '.', ','); ?>"
                                                                                    class="form-control-sm"
                                                                                    name="discount_td<?php echo $i; ?>"
                                                                                    id="discount_td<?php echo $i; ?>"
                                                                                    style="width:100%;height:30px;text-align: right;"
                                                                                    onblur="discountTo_calcTotal('<?php echo $i; ?>')"
                                                                                    onkeypress="return AllowNumericOnly(event)"
                                                                                    >
                                        </td>

                                        <td id="totAmout_t<?php echo $i; ?>"><input type="text"
                                                                                    value="<?php echo number_format($get_Save3['res'][$i]->sub_tot_7, '2', '.', ','); ?>"
                                                                                    class="form-control-sm"
                                                                                    name="totAmout_td<?php echo $i; ?>"
                                                                                    id="totAmout_td<?php echo $i; ?>"
                                                                                    style="width:100%;height:30px;text-align: right;" readonly>
                                        </td>

                                        <td hidden
                                            id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>"
                                                                                   class="form-control-sm ab"
                                                                                   id="class_se<?php echo $i; ?>"
                                                                                   style="width:100%;height:30px;">
                                                <option></option>
                                                <?PHP
                                                foreach ($classList as $row) {
                                                    ?>
                                                    <option value="<?PHP echo $row->className ?>"<?php
                                                    if ($get_Save3['res'][$i]->class_13 == $row->className) {
                                                        echo 'selected';
                                                    }
                                                    ?>><?PHP echo $row->className ?></option>
                                                    <?PHP
                                                }
                                                ?>
                                            </select>
                                        </td>

                                        <td <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>
                                            id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>"
                                                                                  class="form-control-sm ab"
                                                                                  id="site_se<?php echo $i; ?>"
                                                                                  style="width:100%;height:30px;">
                                                <option  <?php if(!empty($serialList)){echo "disabled";}?>></option>
                                                    <?PHP
                                                    foreach ($siteList as $row) {
                                                    ?>
                                                <option value="<?PHP echo $row->siteName ?>" <?php
                                                if ($get_Save3['res'][$i]->site_16 == $row->siteName) {
                                                    echo 'selected';
                                                }else if(!empty($serialList)){echo "disabled";}
                                                ?>><?PHP echo $row->siteName ?></option>
                                                <?PHP
                                                }
                                                ?>
                                                 </select>
                                        </td>

                                        <td class="hide" id="up_div<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                            name="up<?php echo $i; ?>"
                                                                            id="up<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;text-align: right;"
                                                                            value="<?php echo $get_Save3['res'][$i]->up; ?>">
                                        </td>

                                        <td <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>
                                            id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>"
                                                                                  class="form-control-sm ab"
                                                                                  id="unit_se<?php echo $i; ?>"
                                                                                  style="width:100%;height:30px;">
                                                <option></option>
                                                <?PHP
                                                foreach ($unitList as $row) {
                                                    ?>
                                                    <option
                                                        value="<?PHP echo $row->unitName ?>"
                                                        <?PHP if ($get_Save3['res'][$i]->unit_15 == $row->unitName) {
                                                        echo 'selected';
                                                        }
                                                    ?>><?PHP echo $row->unitName ?></option>
                                                    <?PHP
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        
                                        <td class="text-blue text-center">
                                            <button class="btn-grid-delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>')"><i
                                                    class="fa fa-trash fa-lg"> </i></button><!--Row Delete button -->
                                        </td>

                                        <td id="itm_type_td<?php echo $i; ?>" hidden=""><input class="form-control-sm"
                                                                                               name="itm_type_txt<?php echo $i; ?>"
                                                                                               id="itm_type_txt<?php echo $i; ?>"
                                                                                               style="width:100%;height:30px;text-align: right;"
                                                                                               hidden="" type="text"
                                                                                               value="<?php echo $get_Save3['res'][$i]->type; ?>">
                                        </td>

                                        <?php if($this->serialTracking){?>

                                        <td>
                                            <button onclick="addSerial('<?php echo $i; ?>');" type="button" name="serial_add<?php echo $i;?>"  id="serial_add<?php echo $i;?>" class="btn btn-info btn-flat btn-sm"><i class="fa fa-plus"></i></button>
                                            <input type="hidden" name="serial_list<?php echo $i;?>" id="serial_list<?php echo $i;?>" value="<?php echo $serialList;?>"/>
                                            <input type="hidden" name="serialized_<?php echo $i;?>" id="serialized_<?php echo $i;?>" value="<?php echo $serialized;?>"/>
                                        </td>

                                        <?php } ?>

                                    </tr>

                                <?php
                                    }
                                ?>

                            </tbody>

                            <tfoot class="no-padding">

                                <tr style="">

                                    <td colspan="2" style="padding-top : 25px !important;">
                                        <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1"><?PHP echo $get_Save3['numRow'];?></span> of <span id="tblRowCounting2"><?PHP echo $get_Save3['numRow'];?></span> entries</p>
                                    </td>

                                    <td  class="text-center" style="padding-top : 7px !important;">
                                        <label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty
                                        &nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" class="form-control" value="<?php echo $get_Save4[0]->qty; ?>"
                                            readonly="" style="text-align:center" name="qty" id="qty">
                                        <?php echo form_error('qty'); ?>
                                        <!--</div>-->
                                    </td>

                                    <td></td>

                                    <td class="text-center" style="padding-top : 7px !important;">
                                        <label for="amount" class=" ">Amount&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" style="text-align: right"
                                            value="<?php echo number_format($get_Save4[0]->amount, '2', '.', ','); ?>"
                                            readonly="" class="form-control" name="amount" id="amount">
                                        <?php echo form_error('amount'); ?>
                                        <!--</div>-->
                                    </td>

                                    <td></td>

                                    <td class="text-center" style="padding-top : 7px !important;">
                                        <label for="discount" class=" ">Discount&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" class="form-control"
                                            value="<?php echo number_format($get_Save4[0]->discount, '2', '.', ','); ?>"
                                            readonly="" name="discount" id="discount" style="text-align: right">
                                        <?php echo form_error('discount'); ?>
                                        <!--</div>-->
                                    </td>

                                    <td class="text-center" style="padding-top : 7px !important;">
                                        <label for="totAmount" class="">Total Amount&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" class="form-control" readonly=""
                                            value="<?php echo number_format($get_Save4[0]->totalAmount, '2', '.', ','); ?>"
                                            style="text-align: right;" value="" name="totAmount" id="totAmount">
                                        <?php echo form_error('other1'); ?>
                                    </td>

                                    <td colspan="4" class="text-right" style="padding-top : 7px !important;">
                                        <button type="button" value="addLines" id="addLines" name="addLines" style="margin-top:20px"
                                                class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add
                                            Lines
                                        </button>
                                    </td>

                                </tr>

                            </tfoot>

                        </table>

                        
                        
                    </div>

                        
                    <div class="col-sm-12 row hidden">
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="nbtTotal" class="">NBT Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control"
                                        value="<?php echo number_format($get_Save4[0]->totalAmount1, '2', '.', ','); ?>"
                                        readonly="" style="text-align: right" value="" name="nbtTotal" id="nbtTotal"
                                        style="text-align: right">
                                <?php echo form_error('nbtTotal'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="vatAmount" class="">VAT Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control"
                                        value="<?php echo number_format($get_Save4[0]->taxAmount, '2', '.', ','); ?>"
                                        readonly="" name="vatAmount" id="vatAmount" style="text-align: right">
                                <?php echo form_error('vatAmount'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2  <?PHP if($prtQty >0 || $resultIsApprove =='T') echo 'hide'; else echo '';?>">
                            <div class="form-group-sm col-sm-12">
                                <label for="addLines" class="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                
                                <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- /grid card -->

            <!-- footer card -->
            <div class="box col-sm-12" style="border:none;padding: 0;" >
                        
                <!--<div class="col-sm-2 ">

                    <div class="form-group-sm col-sm-12">
                        <label for="currency" class=" ">Currency &nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" readonly="" class="form-control"
                                value="<?php echo $get_Save2[0]->carancy; ?>" name="currency" id="currency">
                        <?php echo form_error('currency'); ?>
                        </div>
                    </div>


                </div>
                <div class="col-sm-2">

                    <div class="form-group-sm col-sm-12">
                        <label for="rate" class="">Rate&nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control"
                                value="<?php echo number_format($get_Save2[0]->rate, '2', '.', ','); ?>"
                                style="text-align: right" name="rate" id="rate" onchange="rateForDecimal()">
                        <?php echo form_error('rate'); ?>
                        </div>
                    </div>
                </div>-->

                <!-- footer input fields -->
                <div class="row " style="padding: 10px 55px;">
                    
                    <div class="col-sm-6">
                    
                        <div class="row">

                             <div class="col-sm-3">
                                <div class="form-group-sm">
                                    <label for="currency2" id="currency2" class=" ">Ex.Rate&nbsp;  </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" readonly="" style="text-align:right" name="rate" id="rate" value="<?php echo number_format($get_Save2[0]->rate, '2', '.', ','); ?>"  aria-describedby="sizing-addon1">
                                        <span class="input-group-addon" id="currency1"><?php echo $get_Save2[0]->carancy; ?></span>
                                        <input type="hidden" name="currency" value="<?php echo $get_Save2[0]->carancy; ?>" id="currency">
                                        <?php echo form_error('ex_rate'); ?>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-9">
                                <div class="form-group-sm">
                                    <label for="memo" class="">Memo&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <textarea class="form-control" name="memo" id="memo"
                                              style="width: 100%; height: 88px;max-width:100%;"><?php echo $get_Save1[0]->memo; ?></textarea>
                                    <?php echo form_error('memo'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                        </div>  
                                
                        <!--<div class="form-group-sm col-sm-12">
                            <label for="txtNbt" class="">NBT&nbsp;</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="txtNbt" id="txtNbt" >
                            <?php echo form_error('txtNbt'); ?>
                                </div>
                        </div>-->
                        <!--<div class="form-group-sm col-sm-12">
                            <label for="subTot" class=" ">Sub Total&nbsp;</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="subTot" id="subTot" >
                            <?php echo form_error('subTot'); ?>
                            </div>
                        </div>-->
                        <!--<div class="form-group-sm col-sm-12">
                            <label for="txtVat" class=" ">VAT&nbsp;</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="txtVat" id="txtVat" >
                            <?php echo form_error('txtVat'); ?>
                            </div>
                        </div>-->
                        <!--<div class="form-group-sm col-sm-12">
                            <label for="txtTot" class="-sm">Total&nbsp;</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="txtTot" id="txtVat" >
                            <?php echo form_error('txtTot'); ?>
                            </div>
                        </div>-->

                    </div>

                    <div class="col-sm-6">
                        
                        <div class="row ">

                            <div class="col-sm-2 col-sm-offset-3 noPadd">

                                <div class="form-group-sm" style="">
                                    <label for="discount_Prsent" class="">Discount %&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" value="<?php echo number_format($get_Save4[0]->footer_discount_prsent, 2); ?>" name="discount_Prsent" id="discount_Prsent" onblur="calculate_footer_Discount_underPercentage()" style="text-align: right" >
                                    <?php echo form_error('discount_Prsent'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>" style="">
                                    <label for="nbt"
                                           class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->nbttitle);
                                        }
                                        ?> % &nbsp; </label>
                                    <!--<div class="col-sm-8">-->
                                    <select name="nbt" id="nbt" class="form-control" onchange="calculateNbt()">
                                    <option value="0" selected></option>
                                        <!-- <option>Add New</option> -->

                                        <?php
                                        foreach ($tx_nbt as $nbt) {
                                            ?>
                                            <option value="<?php echo $nbt->rate; ?>"<?php
                                            if ($get_Save4[0]->cmb2 == $nbt->rate) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $nbt->rate; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('nbt'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>" style="">
                                    <label for="vat"
                                           class=""><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->vattitle);
                                        }
                                        ?> %</label>
                                    <!--<div class="col-sm-8">-->
                                    <select name="vat" id="vat" class="form-control" onchange="calculateVat()">
                                    <option value="0" selected></option>
                                        <!-- <option>Add New</option> -->
                                        <?php
                                        foreach ($tx__vat as $vat) {
                                            ?>
                                            <option value="<?php echo $vat->rate; ?>"<?php
                                            if ($get_Save4[0]->cmb1 == $vat->rate) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $vat->rate; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('vat'); ?>
                                    <!--</div>-->
                                </div>

                            </div>

                            <div class="col-sm-3 noPadd">

                                <div class="form-group-sm" style="">
                                    <label for="footer_Discount" class="">Discount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" value="<?php echo number_format($get_Save4[0]->footer_discount, 2); ?>" name="footer_Discount" id="footer_Discount" onchange="totalNBT();calculate_footer_Discount_underType();" style="text-align: right" >
                                    <?php echo form_error('txtNbt'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>" style="">
                                    <label for="txtNbt"
                                           class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->nbttitle);
                                        }
                                        ?></label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control"
                                           value="<?php echo number_format($get_Save4[0]->totalAmount1, '2', '.', ','); ?>"
                                           readonly="" name="txtNbt" id="txtNbt" onchange="totalNBT()"
                                           style="text-align: right">
                                    <?php echo form_error('txtNbt'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>" style="">
                                    <label for="txtVat"
                                           class=" "><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->vattitle);
                                        }
                                        ?></label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control"
                                           value="<?php echo number_format($get_Save4[0]->totalAmount3, '2', '.', ','); ?>"
                                           readonly="" name="txtVat" id="txtVat" style="text-align: right">
                                    <?php echo form_error('txtVat'); ?>
                                    <!--</div>-->
                                </div>

                            </div>
                            
                            <div class="col-sm-4 noPadd p-0">

                                <div class="form-group-sm">
                                    <label for="footer_Discount_Subtotal" class=" ">Sub Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" value="<?php echo number_format($get_Save4[0]->footer_discount_subTot, 2); ?>" style="text-align: right" name="footer_Discount_Subtotal" id="footer_Discount_Subtotal" >
                                    <?php echo form_error('footer_Discount_Subtotal'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm">
                                    <label for="subTot" class=" ">Sub Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly=""
                                           value="<?php echo number_format($get_Save4[0]->subTotal, '2', '.', ','); ?>"
                                           style="text-align: right" name="subTot" id="subTot">
                                    <?php echo form_error('subTot'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm">
                                    <label for="txtTot" class="-sm">Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly=""
                                           value="<?php echo number_format($get_Save4[0]->totalAmount4, '2', '.', ','); ?>"
                                           style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot">
                                    <?php echo form_error('txtTot'); ?>
                                    <!--</div>-->
                                </div>

                            </div>
                        </div>

                    </div>

                </div>
                
                <!-- footer buttons -->
                <div class="box-footer" style="padding-top:0;padding-right:15px;">

                    <div class="col-sm-6 btn-toolbar"></div>

                    <div class="col-sm-6 btn-toolbar">
                        
                        <!--<div class="col-sm-6 btn-toolbar"></div>-->
                        <button type="reset" onclick="refreshPage();" value="reset" name="reset" class="btn btn-warning pull-right "><i
                                class="fa fa-eraser"></i> Reset
                        </button>


                        <?PHP if($resultIsApprove =='T'){
                        ?>

                        <?PHP
                        }else {
                        ?>

                        <?PHP

                        }?>
                        <?PHP if($prtQty >0 || $resultIsApprove =='T'){
                        ?>

                        <script>
                            $('.form-control').prop('readonly', true);
                            $('.form-control').attr('readonly', 'readonly');
                            $('.form-control-sm').attr('readonly', 'readonly');
                            $('input[type="text"]').prop('readonly', true);
                            $('input[type="number"]').prop('readonly', true);
                            //$('button[type="button"]').attr('onclick', '');
                            $('#venName option:not(:selected)').attr('disabled', true);
                            $('#class option:not(:selected)').attr('disabled', true);
                            $('#site option:not(:selected)').attr('disabled', true);
                            $('#date').attr('class', 'form-control');
                            $('#expectdate').attr('class', 'form-control');
                            $('#duedate').attr('class', 'form-control');
                            $('#orderBy option:not(:selected)').attr('disabled', true);
                            $('#chackedBy option:not(:selected)').attr('disabled', true);
                            $('#terms option:not(:selected)').attr('disabled', true);
                            $('#nbt option:not(:selected)').attr('disabled', true);
                            $('#vat option:not(:selected)').attr('disabled', true);
                            $('.form-control-sm option:not(:selected)').attr('disabled', true);
                            $('.selectize option:not(:selected)').attr('disabled', true);
                            $('#Purches_requsisition input[type="text"]').prop('readonly', true);
                        </script>
                        
                        <button type="submit"  value="update_printview" onclick="//document.getElementById('Purches_requsisition').target = '_blank'" id="update_printview" name="update_printview" class="btn btn-default pull-right" <?php if($this->printper[0]->grn!=1){echo 'disabled'; } ?>><i class="fa fa-print" style="position: static"></i> Print</button>

                        <?PHP
                        }else{
                        ?>

                        <button type="submit" value="update_print"
                                onclick="//document.getElementById('Purches_requsisition').target = '_blank'"
                                id="update_print" name="update_print" class="btn btn-default pull-right "><i
                                class="fa fa-print" style="position: static" <?php if($this->printper[0]->grn!=1){echo 'disabled'; } ?> ></i> Print
                        </button>

                        <!-- <button type="submit" value="update_print"
                                onclick="//document.getElementById('Purches_requsisition').target = '_blank'"
                                id="update_print" name="update_print" class="btn btn-default pull-right "><i
                                class="fa fa-print" style="position: static"></i>Update & Print
                        </button> -->

                        <?PHP
                        } ?>
                        <?php if (strtolower($get_Save1[0]->username) == strtolower($_SESSION['session_user_data']['userName']) OR $this->usertypemain == "admin") { ?>

                        <button class="btn btn-danger pull-right <?PHP if($prtQty >0 || $resultIsApprove =='T') echo 'disabled'; else echo ''; ?>" name="remove" value="remove" type="button"
                                onclick="<?PHP if($prtQty >0 || $resultIsApprove =='T') echo ''; else echo '$(\'#approveModall\').modal(\'show\')'; ?>;"> Delete
                        </button>
                        <button type="<?PHP if($prtQty >0 || $resultIsApprove =='T') echo 'button'; else echo 'submit'; ?>" id="update"
                                onclick="document.getElementById('Purches_requsisition').target = ''" name="update"
                                value="update" class="btn bg-purple pull-right <?PHP if($prtQty >0 || $resultIsApprove =='T') echo 'disabled'; else echo ''; ?>"> Update
                        </button>


                        <?php }
                        ?>
                        <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                        <?php // }
                        ?>

                    </div>

                </div>

                <input type="hidden" class="form-control hidden" name="rowCount" id="rowCount">

            </div>

        </form>

        
        <!-- ===================Error Modal===================-->
        <div id="errorModal_loading" class="modal fade in" role="dialog">
            <div class="modal-dialog" style="border:8px solid #222d32;">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header " style="background:#222d32;color:white;">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Information Error</h4>
                    </div>
                    <div class="modal-body" id="loading_error" style="text-align: center;">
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
        <!-- ===================End Error Modal===================-->

        <script>
            function get_ID_accordingToSIndex() {
                //  alert('data');
                var account_name = document.getElementById('cmbAccount').value;
                //  alert(account_name);
                $.ajax({
                    url: '<?PHP echo base_url('Grn_control/getId'); ?>',
                    type: 'POST',
                    data: {
                        "account_name": account_name
                    },
                    success: function (data) {
                        //  alert(data);
                        var json_value = JSON.parse(data);
                        //  alert(json_value);
                        var s_index = json_value [0]['startingIdx'];
                        var s_id = json_value [0]['id'];
                        // alert(s_index);
                        var newID = s_index + '/000';
                        //  alert(newID);
                        document.getElementById('serialno').value = newID;

                    }
                });
                // return;
            }
            window.onload = function () {
                var item_row = $('#my_data_table_33 tbody tr').length;
                document.getElementById('rowCount').value = item_row;
                get_cr_limit();
                                    // setItemComboWithSpace();
                // $('#rowCount').hide();

                                    // dasableciescape();
                // footerTxtZero();
                // rateForDecimal();
            }
            function addCurrency() {
                if ($("#currency_md_txt :selected").text() == 'Add New') {
                    document.getElementById('currDetails').innerHTML = '';
                    $('#currencyModal').modal('show');
                }
            }
            function vendorAdNwFunc_currAdNew_RateToDecimal() {
                var curRate = document.getElementById("curr_rate").value;
                //        cdt=accounting.formatMoney(cdt);
                document.getElementById("curr_rate").value = '';
                curRate = accounting.formatNumber(curRate, 2, ",");
                document.getElementById("curr_rate").value = curRate;
                //         alert(cdt);
            }
            function saveAddCurrencyPopup(btnType) {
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
                                        document.getElementById('currDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                        document.getElementById('currDetails').style.color = "Green";
                                        $(".errorMsg").fadeOut(3000);
                                                            //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('currency_md_txt');
                                        var mainRate = document.getElementById('rate');
                                        newOption = document.createElement('option');
                                        newRateOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined') {
                                            newOption.textContent = curr_symbols;
                                        } else {
                                            newOption.innerText = curr_symbols;
                                        }

                                        if (typeof newRateOption.innerText === 'undefined') {
                                            newRateOption.textContent = curr_rate;
                                        } else {
                                            newRateOption.innerText = curr_rate;
                                        }
                                        mySelect.appendChild(newOption);
                                        mainRate.appendChild(newRateOption);
                                        document.getElementById("currencyModal_form").reset();
                //                         document.getElementById("curr_name").value = '';
                //                         document.getElementById("curr_Symbols").value = '';
                //                         document.getElementById("curr_rate").value = '';
                //                         document.getElementById("curr_description").value = '';
                                        document.getElementById("currency_md_txt").value = curr_symbols;
                                        document.getElementById("rate").value = curr_rate;
                                        if (btnType === 'save&Close') {
                                            $('#currencyModal').modal('hide');
                                        }

                                                            //                 var a = document.getElementById("lblErr");
                                                            //                 a.innerHTML = "This Account Name Allready Exist";
                                    } else {

                                    }
                                    return;
                                }
                            });

                        } else {
                            document.getElementById('currDetails').innerHTML = '<span class="errorMsg">Please Enter Rate.</span>';
                            document.getElementById('currDetails').style.color = "Red";
                            $(".errorMsg").fadeOut(3000);

                        }

                    } else {
                        document.getElementById('currDetails').innerHTML = '<span class="errorMsg">Please Enter Symbol.</span>';
                        document.getElementById('currDetails').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);

                    }

                } else {
                                        //     alert('name Requird...');
                    document.getElementById('currDetails').innerHTML = '<span class="errorMsg">Please Enter Currency Name.</span>';
                    document.getElementById('currDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }

            //                ==============// Under Terms window pop up when user click vender add new vender list window inside terms-->
            function addTerms_mod() {
                var termsText = document.getElementById("mod_terms").value;
                if ($("#mod_terms :selected").text() == 'Add New') {
                    document.getElementById('termsDetails').innerHTML = '';
                    $('#termsModal').modal('show');
                } else {
                    var date = document.getElementById("date").value;

                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/GetTermsTodue"); ?>",
                        type: 'POST',
                        data: {
                            "termsText": termsText,
                        },
                        success: function (data) {
                //             alert(data);
                            var json_value = JSON.parse(data);
                            var Du_date = json_value[0]['S_NetDue'];
                            var dys = parseInt(Du_date);// cact number to int
                            addDays(date, dys);

                            var textb = document.getElementById("terms");
                            var mod_term = $("#mod_terms :selected").text();
                            var option = document.createElement("option");
                            option.text = mod_term;
                            option.value = mod_term;
                            option.selected = "selected";

                            textb.add(option, null);


                        }
                    });
                }
            }
            function saveTermsPopup(btnType) {
                var terms = document.getElementById("txtterms").value;
                var txtNetDu = document.getElementById("txtNetDu").value;
                var txtDisc_prsnt = document.getElementById("txtDisc_prsnt").value;
                var txtDisc_paid = document.getElementById("txtDisc_paid").value;
                var date = document.getElementById("date").value;

                if (terms != '') {
                    $.ajax({
                        url: "<?php echo base_url("Customer_List_Control/saveTermsPopup"); ?>",
                        type: 'POST',
                        data: {
                            "terms": terms,
                            "txtNetDu": txtNetDu,
                            "txtDisc_prsnt": txtDisc_prsnt,
                            "txtDisc_paid": txtDisc_paid,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('termsDetails').innerHTML = '<span class="errorMsg">term  Name Already Exist</span>';
                                document.getElementById('termsDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('termsDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('termsDetails').style.color = "Green";
                                    $(".errorMsg").fadeOut(3000);
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('mod_terms');
                                    var frm_terms1 = document.getElementById('terms');
                                    newOption = document.createElement('option');
                //                         newOption2 = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = terms;
                                    } else {
                                        newOption.innerText = terms;
                                    }


                                    mySelect.appendChild(newOption);
                                    frm_terms1.appendChild(newOption);
                                    document.getElementById("termsModal_form").reset();
                //                     document.getElementById("txtterms").value = '';
                                    document.getElementById("mod_terms").value = terms;
                                    document.getElementById("terms").value = terms;

                //                 addDays(date, dys);
                                    var dys = parseInt(txtNetDu);
                                    if (dys == '' || dys <= 0) {

                                    } else {
                                        addDays(date, dys);
                                    }
                                    if (btnType === 'save&Close') {
                                        $('#termsModal').modal('hide');
                                    }
                                } else {

                                }
                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('termsDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('termsDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            //==========================//END Above Terms window pop up when user click vender add new vender list window inside terms-->
            function addTerms_mod_frm() {
                var termsText = document.getElementById("terms").value;
                if ($("#terms :selected").text() == 'Add New') {
                    document.getElementById('termsDetails_frm').innerHTML = '';
                    $('#FrmtermsModal').modal('show');
                } else {
                    var date = document.getElementById("date").value;

                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/GetTermsTodue"); ?>",
                        type: 'POST',
                        data: {
                            "termsText": termsText,
                        },
                        success: function (data) {
                //             alert(data);
                            var json_value = JSON.parse(data);
                            var Du_date = json_value[0]['S_NetDue'];
                            var dys = parseInt(Du_date);// cact number to int
                            addDays(date, dys);

                        }
                    });
                }
            }
            function saveTermsPopup_frm() {
                var terms = document.getElementById("txtterms_frm").value;
                var txtNetDu = document.getElementById("txtNetDu_frm").value;
                var txtDisc_prsnt = document.getElementById("txtDisc_prsnt_frm").value;
                var txtDisc_paid = document.getElementById("txtDisc_paid_frm").value;
                var date = document.getElementById("date").value;

                if (terms != '') {
                    $.ajax({
                        url: "<?php echo base_url("Customer_List_Control/saveTermsPopup"); ?>",
                        type: 'POST',
                        data: {
                            "terms": terms,
                            "txtNetDu": txtNetDu,
                            "txtDisc_prsnt": txtDisc_prsnt,
                            "txtDisc_paid": txtDisc_paid,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('termsDetails_frm').innerHTML = '<span class="errorMsg">term  Name Already Exist</span>';
                                document.getElementById('termsDetails_frm').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('termsDetails_frm').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('termsDetails_frm').style.color = "Green";
                                    $(".errorMsg").fadeOut(3000);
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('terms'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = terms;
                                    } else {
                                        newOption.innerText = terms;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("FrmtermsModal_form").reset();
                //                     document.getElementById("txtterms_frm").value = '';
                //                     document.getElementById("txtNetDu_frm").value = '';
                //                     document.getElementById("txtDisc_prsnt_frm").value = '';
                //                     document.getElementById("txtDisc_paid_frm").value = '';
                                    document.getElementById("terms").value = terms;

                                    var dys = parseInt(txtNetDu);
                                    if (dys == '' || dys <= 0) {

                                    } else {
                                        addDays(date, dys);
                                    }


                                                        //                 var a = document.getElementById("lblErr");
                                                        //                 a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('termsDetails_frm').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('termsDetails_frm').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }

            function savejobNoPopup(btnType) {
                var jobno = document.getElementById("jobNum").value;
                var details = document.getElementById("details").value;
                var customer = document.getElementById("modVenName").value;
                var site = document.getElementById("modsite").value;
                var startDT = document.getElementById("start_dt").value;
                var endDT = document.getElementById("end_dt").value;
                                    // document.getElementById('termsDetails').innerHTML = '';
                if (jobno != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveJobNoPopup"); ?>",
                        type: 'POST',
                        data: {
                            "jobno": jobno,
                            "details": details,
                            "customer": customer,
                            "site": site,
                            "startDT": startDT,
                            "endDT": endDT,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lbljobNoDetails').innerHTML = '<span class="errorMsg">Job Number Already Exist</span>';
                                document.getElementById('lbljobNoDetails').style.color = "Red";


                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lbljobNoDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lbljobNoDetails').style.color = "Green";
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('jobNo'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = jobno;
                                    }
                                    else {
                                        newOption.innerText = jobno;
                                    }
                                    mySelect.appendChild(newOption);
                //                     document.getElementById("jobNum").value = '';
                //                     document.getElementById("details").value = '';
                //                     document.getElementById("modVenName").value = '';
                //                     document.getElementById("start_dt").value = '';
                //                     document.getElementById("end_dt").value = '';
                //                     document.getElementById("modsite").value = '';
                                    document.getElementById("jobNoModal_form").reset();
                                    document.getElementById("jobNo").value = jobno;
                                    if (btnType === 'save&Close') {
                                        $('#jobNoModal').modal('hide');
                                    }
                                } else {

                                }

                            }


                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lbljobNoDetails').innerHTML = '<span class="errorMsg">First Enter Job Number</span>';
                    document.getElementById('lbljobNoDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);

                }
            }
            function saveOrderByPopup(btnType) {
                var orderBy = document.getElementById("txtoderByName").value;// this is order by textbox value. 
                                    // document.getElementById('termsDetails').innerHTML = '';
                if (orderBy != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveOrderByPopup"); ?>",
                        type: 'POST',
                        data: {
                            "orderBy": orderBy,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lblorderDetails').innerHTML = '<span class="errorMsg">Order Name Already Exist</span>';
                                document.getElementById('lblorderDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lblorderDetails').innerHTML = '';
                                    document.getElementById('lblorderDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblorderDetails').style.color = "Lime";
                                    $(".errorMsg").fadeOut(3000);
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('orderBy'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = orderBy;
                                    }
                                    else {
                                        newOption.innerText = orderBy;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("txtoderByName").value = '';
                                    document.getElementById("orderBy").value = orderBy;

                                    if (btnType === 'save&Close') {
                                        $('#orderByModal').modal('hide');
                                    }

                                } else {

                                }

                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lblorderDetails').innerHTML = '<span class="errorMsg">First Enter Name</span>';
                    document.getElementById('lblorderDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            function saveShipViaPopup(btnType) {
                var shipVia = document.getElementById("txtShipVia").value;// this is order by textbox value. 
                                    // document.getElementById('termsDetails').innerHTML = '';
                if (shipVia != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveShipViaPopup"); ?>",
                        type: 'POST',
                        data: {
                            "shipVia": shipVia,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Ship Name Already Exist</span>';
                                document.getElementById('lblShipViaDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblShipViaDetails').style.color = "Lime";
                                    $(".errorMsg").fadeOut(3000);
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('shipVia'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = shipVia;
                                    }
                                    else {
                                        newOption.innerText = shipVia;
                                    }
                                    mySelect.appendChild(newOption);
                //                     document.getElementById("txtShipVia").value = '';
                                    document.getElementById("shipViaModal_form").reset();
                                    document.getElementById("shipVia").value = shipVia;
                                    if (btnType === 'save&Close') {
                                        $('#shipViaModal').modal('hide');
                                    }

                                                        //                 var a = document.getElementById("lblErr");
                                                        //                 a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }

                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('lblShipViaDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            function saveByearPopup(btnType) {
                var txByer = document.getElementById("txtByer").value;// this is txtByer textbox value. 
                                    // document.getElementById('termsDetails').innerHTML = '';
                if (txByer != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveByearPopup"); ?>",
                        type: 'POST',
                        data: {
                            "txByer": txByer,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Name Already Exist</span>';
                                document.getElementById('lblByerDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblByerDetails').style.color = "Lime";
                                    $(".errorMsg").fadeOut(3000);
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('byer'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = txByer;
                                    }
                                    else {
                                        newOption.innerText = txByer;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("ByerModal_form").reset();
                //                     document.getElementById("txtByer").value = '';
                                    document.getElementById("byer").value = txByer;
                                    if (btnType === 'save&Close') {
                                        $('#ByerModal').modal('hide');
                                    }

                                                        //                 var a = document.getElementById("lblErr");
                                                        //                 a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }

                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">First Enter Name</span>';
                    document.getElementById('lblByerDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            function savetaxCodePopup(btnType) {
                var txCode = document.getElementById("modtxCode").value;
                var txtrate = document.getElementById("txtrate").value;
                var taxDesc = document.getElementById("taxDesc").value;
                if (txtrate != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/savetaxCodePopup"); ?>",
                        type: 'POST',
                        data: {
                            "txCode": txCode,
                            "txtrate": txtrate,
                            "taxDesc": taxDesc,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lblTaxCodeDetails').innerHTML = '<span class="errorMsg">Rate Value Already Exist</span>';
                                document.getElementById('lblTaxCodeDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {

                                    document.getElementById('lblTaxCodeDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblTaxCodeDetails').style.color = "Lime";
                                    $(".errorMsg").fadeOut(3000);
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    if (txCode == 'NBT') {
                                        var mySelect = document.getElementById('nbt'),
                                            newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined') {
                                            newOption.textContent = txtrate;
                                        }
                                        else {
                                            newOption.innerText = txtrate;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("taxCodeModal_form").reset();
                //                         document.getElementById("modtxCode").value = '';
                //                         document.getElementById("txtrate").value = '';
                //                         document.getElementById("taxDesc").value = '';
                                        document.getElementById("nbt").value = txtrate;
                //                         document.getElementById("vat").value = '';
                                    } else {
                                        var mySelect = document.getElementById('vat'),
                                            newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined') {
                                            newOption.textContent = txtrate;
                                        }
                                        else {
                                            newOption.innerText = txtrate;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("modtxCode").value = '';
                                        document.getElementById("txtrate").value = '';
                                        document.getElementById("taxDesc").value = '';
                                        document.getElementById("vat").value = txtrate;
                                        document.getElementById("nbt").value = '';
                                    }
                                    if (btnType === 'save&Close') {
                                        $('#taxCodeModal').modal('hide');
                                    }

                                                        //                 var a = document.getElementById("lblErr");
                                                        //                 a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }

                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lblTaxCodeDetails').innerHTML = '<span class="errorMsg">First Define rate.</span>';
                    document.getElementById('lblTaxCodeDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            function saveSitePopup(btnType) {
                var sitename = document.getElementById("sitename").value;// this is txtSite textbox value. 
                var telophone = document.getElementById("telophone").value;//  
                var siteadd = document.getElementById("siteadd").value;// . 
                if (sitename != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveSitePopup"); ?>",
                        type: 'POST',
                        data: {
                            "sitename": sitename,
                            "telophone": telophone,
                            "siteadd": siteadd,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Site Name Already Exist</span>';
                                document.getElementById('lblsiteDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblsiteDetails').style.color = "Green";
                                    $(".errorMsg").fadeOut(3000);
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('site'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = sitename;
                                    }
                                    else {
                                        newOption.innerText = sitename;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("sitesModal_form").reset();
                //                     document.getElementById("sitename").value = '';
                //                     document.getElementById("telophone").value = '';
                //                     document.getElementById("siteadd").value = '';
                                    document.getElementById("site").value = sitename;
                                    addNewSite();
                                    if (btnType === 'save&Close') {
                                        $('#sitesModal').modal('hide');
                                    }

                                                        //                 var a = document.getElementById("lblErr");
                                                        //                 a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }

                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('lblsiteDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            function saveClassPopup(btnType) {
                var classname = document.getElementById("class_name").value;
                // var desc = document.getElementById("desc").value;//   
                if (classname != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveClassPopup"); ?>",
                        type: 'POST',
                        data: {
                            "classname": classname,
                //             "desc": desc,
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
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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
                //                     document.getElementById("class_name").value = '';
                //                     document.getElementById("desc").value = '';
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
                                        //     alert('name Requird...');
                    document.getElementById('lblClassDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('lblClassDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            function saveCheakByPopup(btnType) {
                var txtCheckBy = document.getElementById("txtCheckBy").value;// this is txtByer textbox value. 
                                    // document.getElementById('termsDetails').innerHTML = '';
                if (txtCheckBy != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveCheakByPopup"); ?>",
                        type: 'POST',
                        data: {
                            "txtCheckBy": txtCheckBy,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lblCheckByDetails').innerHTML = '<span class="errorMsg">Name Already Exist</span>';
                                document.getElementById('lblCheckByDetails').style.color = "Red";

                                $(".errorMsg").fadeOut(3000);


                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lblCheckByDetails').innerHTML = '';
                                    document.getElementById('lblCheckByDetails').style.color = "";
                                    document.getElementById('lblCheckByDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblCheckByDetails').style.color = "Lime";
                                    $(".errorMsg").fadeOut(3000);
                                    document.getElementById("checkByModal_form").reset();
                                                        //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('chackedBy'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = txtCheckBy;
                                    }
                                    else {
                                        newOption.innerText = txtCheckBy;
                                    }
                                    mySelect.appendChild(newOption);
                //                     document.getElementById("txtCheckBy").value = '';
                                    document.getElementById("checkByModal_form").reset();
                                    document.getElementById("chackedBy").value = txtCheckBy;

                                    if (btnType === 'save&Close') {
                                        $('#checkByModal').modal('hide');
                                    }

                                } else {
                                    document.getElementById("checkByModal_form").reset();
                                }
                            }
                            return;
                        }
                    });
                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lblCheckByDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('lblCheckByDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            var status = '';
            function isVenderExist() {

                var customer = document.getElementById("customer_mod_txt").value;
                //         alert(customer);
                if (customer != '') {
                    $.ajax({
                        url: "<?php echo base_url("Vender_List_Control/isVenderExist"); ?>",
                        type: 'POST',
                        data: {
                            "customer": customer,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Vender already Exist Plsase Enter Another Name</span>';
                                document.getElementById('lblVenderListDetails').style.color = "Red";
                //                 alert('Vender already Exist Plsase Enter Another Name');
                                $(".errorMsg").fadeOut(3000);
                                status = 'exist';
                            } else {
                                setCompanyName();
                            }
                            return;
                        }
                    });
                }
                //         alert('please Enter Customer');
            }
            function setCompanyName() {
                var name = document.getElementById('customer_mod_txt').value;
                document.getElementById('companyName_md_txt').value = '';
                document.getElementById('companyName_md_txt').value = name;
            }
            var emailValid = '';
            function checkEmail() {

                var email = document.getElementById('Email_md_txt').value;
                // alert(email.value);

                var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;

                if (!filter.test(email)) {
                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter valid email</span>';
                    document.getElementById('lblVenderListDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);

                //     alert('Please provide a valid email address');
                    email.focus;
                    emailValid = 'not_valid';
                } else {
                    emailValid = 'valid';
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
                //  var status1 = isCustomerExist();// call
                //    if (status1 ==='true') {
                //     if (contact != '') {
                //         if (phone != '') {
                //             if (email != '') {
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
                //                         "ref": ref,
                                        "vatNo": vatNo,
                                        "satNo": satNo,
                                        "creadit_lim": creadit_lim,
                                    },
                                    success: function (data) {
                                                            //             alert(data);
                                        if (data == 'TRUE') {
                                            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                            document.getElementById('lblVenderListDetails').style.color = "Green";
                                            $(".errorMsg").fadeOut(3000);
                                                                //                 document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                            var mySelect = document.getElementById('venName'); // form Customer Combo box
                                            var adrs = document.getElementById('address'); // form Customer Combo box
                                            newOption = document.createElement('option');
                                            AddressnewOption = document.createElement('option');
                //                                         AddressnewOption = document.createElement('option');

                                            if (typeof newOption.innerText === 'undefined') {
                                                newOption.textContent = cus;
                                            }
                                            else {
                                                newOption.innerText = cus;
                                            }
                                            if (typeof AddressnewOption.innerText === 'undefined') {
                                                AddressnewOption.textContent = address;
                                            }
                                            else {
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
                //             } else {
                //                 document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Email</span>';
                //                 document.getElementById('lblVenderListDetails').style.color = "Red";
                //                 $(".errorMsg").fadeOut(3000);
                //             }

                //         } else {
                //             document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Phone no</span>';
                //             document.getElementById('lblVenderListDetails').style.color = "Red";
                //             $(".errorMsg").fadeOut(3000);
                //         }

                //     } else {
                //         document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Contact</span>';
                //         document.getElementById('lblVenderListDetails').style.color = "Red";
                //         $(".errorMsg").fadeOut(3000);
                //     }}



                } else {
                                        //     alert('name Requird...');
                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Vender name</span>';
                    document.getElementById('lblVenderListDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            function dasableciescape() {
                $(".cols").collapsible({
                    disabled: true
                });
            }
            function checkEmptyFielss() {
                CrLimitTot = document.getElementById("txtTot").value;
                // alert(CrLimitTot+"-"+crlimit);

                CrLimitTot = parseFloat(CrLimitTot.replace(/[^0-9-.]/g, ''));

                var creditLimit = document.getElementById("txtcustomerbalanz2").value;
                    creditLimit = parseFloat(creditLimit.replace(/[^0-9-.]/g, ''));

                var total2 = +CrLimitTot + +crbal;

                if (creditLimit > 0 ) {
                    if (total2 > creditLimit) {

                        $("#crlimitModal").modal("show");
                        return false;
                    }
                }
                var status = 'false';
                if (validateDate()) {

                } else {
                    return false;
                }

                // MHP 2022/05/24
                if (validatepostingDate()) {

                } else {
                    return false;
                }

                var tableSize = $('#my_data_table_33 tbody tr').length;
                for (var i = 0; i < tableSize; i++) {
                    var objDDl = document.getElementById('itemCode_se' + i);
                    var site = document.getElementById('site_se' + i);
                    var clz = $("#class :selected").text();
                    var footerSite = $("#site :selected").text();
                    if (objDDl.options[objDDl.selectedIndex].value != "") {
                        <?php
                        if($this->serialTracking){?>
                        var serialized = document.getElementById('serialized_' + i).value;
                        var serialList = document.getElementById('serial_list' + i).value;

                        if(serialized=="1" && serialList=="")
                        {
                            alert("Please select serial number for item "+objDDl.options[objDDl.selectedIndex].value);
                            return false;
                        }


                        <?php } ?>

                        if (clz != '') {
                            // document.getElementById('class_se' + i).value = clz;
                        }
                        if (footerSite != '') {
                            //  document.getElementById('site_se' + i).value = footerSite;

                        }


                        var qtyy    =   $("#qty_txt"+i).val();

                        if(qtyy==""){
                            $("#loading_error p").html("<h5>Quantity empty for item <b>"+objDDl.options[objDDl.selectedIndex].value+"<h5>");
                            $("#errorModal_loading").modal("show");
                            $("#qty_txt"+i).focus();
                            return false;
                        }
                        if(qtyy==0){
                            $("#loading_error p").html("<h5>Quantity 0 for item <b>"+objDDl.options[objDDl.selectedIndex].value+"<h5>");
                            $("#errorModal_loading").modal("show");
                            $("#qty_txt"+i).focus();
                            return false;
                        }


                        if (site.options[site.selectedIndex].value == "") {
                //             alert('Please Select Site');
                //             return false;
                //             status = 'false';
                            status = 'true';
                        } else {

                            status = 'true';
                        }
                    } else {
                        continue;
                    }
                }
                if (status == 'true') {
                //     alert('insert data');
                } else {
                    $("#loading_error p").html("<h5>Add atleast one item to save<h5>");
                    $("#errorModal_loading").modal("show");
                    return false;
                }
            }
            function addNewOredrBy() {
                if ($("#orderBy :selected").text() == 'Add New') {
                    document.getElementById('lblorderDetails').innerHTML = '';
                    $('#orderByModal').modal('show');
                }
            }
            function addNewCheckBy() {
                if ($("#chackedBy :selected").text() == 'Add New') {
                    document.getElementById('lblCheckByDetails').innerHTML = '';
                    $('#checkByModal').modal('show');
                }
            }
            function addNewByearNew() {
                if ($("#byer :selected").text() == 'Add New') {
                    document.getElementById('lblByerDetails').innerHTML = '';
                    $('#ByerModal').modal('show');
                }
            }
            function addNewSite() {
                if ($("#site :selected").text() == 'Add New') {
                    document.getElementById('lblsiteDetails').innerHTML = '';
                    $('#sitesModal').modal('show');
                }

                var tableSize = $('#my_data_table_33 tbody tr').length;
                var site = $("#site :selected").text();
                //         alert(tableSize);                           
                // alert(tableSize);

                for (var i = 0; i < tableSize; i++) {
                    var items = document.getElementById('itemCode_se' + i).value;
                //     alert(objDDl);

                    var old_site    =   document.getElementById('site_se' + i).value;
                    if (items != "" && old_site=="") {
                        document.getElementById('site_se' + i).value = site;
                    } else {
                        continue;
                    }

                }
                //                alert(tableSize);
                //----------------------------------------------------------------------------------

            }
            function addShipVia() {
                if ($("#shipVia :selected").text() == 'Add New') {
                    document.getElementById('lblShipViaDetails').innerHTML = '';
                    $('#shipViaModal').modal('show');
                }
            }
            function addTerms() {
                if ($("#terms :selected").text() == 'Add New') {
                    document.getElementById('termsDetails').innerHTML = '';
                    $('#termsModal').modal('show');
                }
            }
            function addJobNo() {
                if ($("#jobNo :selected").text() == 'Add New') {
                    document.getElementById('lbljobNoDetails').innerHTML = '';
                    $('#jobNoModal').modal('show');
                }
            }
            function addNewNBT() {
                if ($("#nbt :selected").text() == 'Add New') {
                    document.getElementById('lblTaxCodeDetails').innerHTML = '';
                    $('#taxCodeModal').modal('show');
                }
            }
            function addNewVAT() {
                if ($("#vat :selected").text() == 'Add New') {
                    document.getElementById('lblTaxCodeDetails').innerHTML = '';
                    $('#taxCodeModal').modal('show');
                }
            }
            function addNewVender() {
                if ($("#venName :selected").text() == 'Add New') {
                    document.getElementById('lblVenderListDetails').innerHTML = '';
                    $('#venderModalNew').modal('show');
                }
                getUserOtherDetails();
                rateForDecimal();
            }
            function getCurrencyRate(currency) {
                $.ajax({
                    url: '<?php echo base_url("Purches_requsisition_Control/getSelectedCurrencyToRate"); ?>',
                    type: 'POST',
                    data: {
                        "currency": currency,
                    },
                    success: function (data) {
                        var json_value = JSON.parse(data);

                        var rate = json_value[0]['rate'];
                        rate = accounting.formatNumber(rate, 2, ",");
                        document.getElementById('rate').value = rate;
                //         document.getElementById('terms').value = json_value[0][0]['terms'];
                    }
                });

            }
            function getUserOtherDetails() {
                var date = document.getElementById("date").value;
                if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                    var user = document.getElementById('venName').value;
                // var currncy= document.getElementById('currency').value;
                // $currncy = $this->input->post('currncy');
                // alert(user);
                    $.ajax({
                        url: '<?php echo base_url("Purches_requsisition_Control/getVenderOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "user": user,
                //         "currncy":currncy,
                        },
                        success: function (data) {
                            var json_value = JSON.parse(data);
                //         alert(json_value[2][0]);
                            document.getElementById('address').value = json_value[0][0]['address'];
                            document.getElementById('deliverDestination').value = json_value[0][0]['shipAddress'];
                            document.getElementById('currency').value = json_value[0][0]['carancy'];
                            document.getElementById('currency1').innerHTML = json_value[0][0]['carancy'];
                            document.getElementById('rate').value = accounting.formatNumber(json_value[0][0]['rate'], 2, ",");
                            document.getElementById('terms').value = json_value[0][0]['terms'];
                            var txtNetDu = json_value[0][0]['due'];
                            $("#attent").val(json_value[0][0]['contact']);
                            var dys = parseInt(txtNetDu);
                            if (dys == '' || dys <= 0) {

                            } else {
                                addDays(date, dys);
                            }
                            get_cr_limit();

                        }
                    });
                // getRate();
                }
            }
            var crlimit =   0;
            var crbal =   0;
            function get_cr_limit() {
                var date = document.getElementById("date").value;
                if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                    var user = document.getElementById('venName').value;
                    $.ajax({
                        url: '<?php echo base_url("Pay_bill_control/get_vender_balance"); ?>',
                        type: 'POST',
                        data: {
                            "venName": user,
                            "acc": document.getElementById("cmbAccount").value,
                        },
                        success: function (data) {
                            var json_value = JSON.parse(data);
                            document.getElementById('customerbalanz').innerHTML = accounting.formatNumber(json_value['balance'],2);
                            document.getElementById('customerbalanz2').innerHTML = accounting.formatNumber(json_value['crLimit'],2);
                            document.getElementById('txtcustomerbalanz2').value = accounting.formatNumber(json_value['crLimit'],2);
                            crbal       =   json_value['balance'];
                            crlimit     =   json_value['crLimit'];
                        }
                    });
                }
            }
            function addNewClass() {
                if ($("#class :selected").text() == 'Add New') {
                    document.getElementById('lblClassDetails').innerHTML = '';
                    $('#ClassModal').modal('show');
                }
                var tableSize = $('#my_data_table_33 tbody tr').length;
                var clz = $("#class :selected").text();
                //         alert(tableSize);                           


                for (var i = 0; i < tableSize; i++) {
                    var items = document.getElementById('itemCode_se' + i).value;
                //     alert(objDDl);

                    if (items != "") {
                        document.getElementById('class_se' + i).value = clz;
                    } else {
                        continue;
                    }

                }
            }


            function setItem(no) {
                $.ajax({
                    url: '<?php echo base_url("Purches_requsisition_Control/getItemComboWithSpace"); ?>',
                    type: 'POST',
                    data: {},
                    success: function (data) {
                        var words = 0;
                        var json_value = JSON.parse(data);
                        var str = "<option value=''></option>";
                        for (var i = 0; i < json_value.length; i++) {
                            var value = json_value[i].subName2;
                            words = value.split(":").length;
                            var count = parseFloat(words) - 1;
                            switch (count) {
                                case 0:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                                    break;
                                case 1:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;' + json_value[i].subName + "</option> ";
                                    break;
                                case 2:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                    break;
                                case 3:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                    break;
                                case 4:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                    break;
                                case 5:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                    break;
                                case 6:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                    break;
                                case 7:
                                    str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                    break;
                            }
                        }
                        $("#itemCode_se" + no).html(str);
                //                 $(".items" + no).html(str);
                    }
                });
            }
            function getDataTblOtherDetails(no) {
                // alert(no);
                var cmbSelectVal = document.getElementById('itemCode_se' + no).value;

                if(cmbSelectVal != '') {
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
                            document.getElementById('itm_type_txt' + no).value = json_value[0]['itemType'];
                //         alert(json_value[0]['percost']);
                            document.getElementById('rate_txt' + no).value = accounting.formatNumber(json_value[0]['percost'], 2, ",");
                            document.getElementById('unit_se' + no).value = json_value[0]['unitOfMesher'];
                            <?php
                            if($this->serialTracking){?>
                            document.getElementById('serialized_' + no).value = json_value[0]['serialized'];
                            <?php } ?>
                //         tblFooterDetails();
                            calcAmount(no);
                            addNewClass();
                            addNewSite();
                            refreshAllSelect();

                        }
                    });
                    return;
                }else {
                    document.getElementById('rate_txt' + no).value = '';
                    document.getElementById('class_se' + no).value = '';
                    document.getElementById('site_se' + no).value = '';
                    document.getElementById('qty_txt' + no).value = '';
                    document.getElementById('desc_td' + no).value = '';
                    document.getElementById('discount_td' + no).value = '';
                    document.getElementById('discountRate_txt' + no).value = '';

                    document.getElementById('amount_txt' + no).value = '';
                    document.getElementById('totAmout_td' + no).value = '';
                    <?php
                    if($this->serialTracking){?>
                    document.getElementById('serialized_' + no).value = '';
                    <?php } ?>
                //         alert(json_value[0]['percost']);
                    document.getElementById('rate_txt' + no).value = '';
                    document.getElementById('unit_se' + no).value = '';
                    refreshAllSelect();

                }
            }
            var qty;
            function calcAmount(no) {
                var qty = $('#qty_txt' + no).val();
                qty = parseFloat(qty.replace(/[^0-9-.]/g, ''));
                var rate = $('#rate_txt' + no).val();
                rate = parseFloat(rate.replace(/[^0-9-.]/g, ''));
                

                var res = qty * rate;
                // res = parseFloat(res).toFixed(2);
                // $('#amount_txt' + no).val(res);
                document.getElementById('amount_txt' + no).value = accounting.formatNumber(res, 2, ",")
                // dataTBLsetDecimal_amount(no);

                calculateDiscount(no);
                tblFooterDetails();
                calcTotol(no);
                footerTotAmount();
                footerDiscount();
            }
            var qty;
            var amo;
            var totqty;
            var rate;
            function calcRate(no) {
                amo = $('#amount_txt' + no).val();
                amo =  parseFloat(amo.replace(/[^0-9-.]/g, ''));
                qty = $('#qty_txt' + no).val();
                qty =  parseFloat(qty.replace(/[^0-9-.]/g, ''));
                rate = amo / qty;
                var ratedesiml = parseFloat(rate).toFixed(2);
                //                  va
                $('#rate_txt' + no).val(ratedesiml);

                tblFooterDetails();
                calcTotol(no);
                footerTotAmount();
                footerDiscount();
            }
            function footerDiscount() {
                var discount = 0;
                var tableSize = $('#my_data_table_33 tbody tr').length;
                                    // alert(tableSize);
                for ($i = 0; $i < tableSize; $i++) {
                    var itemFeeld = document.getElementById('itemCode_se' + $i).value;
                    if (itemFeeld === '') {

                    } else {
                        var totDidc = document.getElementById('discount_td' + $i).value;
                        if (totDidc != '') {
                            discount += parseFloat(totDidc.replace(/[^0-9-.]/g, ''));
                        } else {
                            continue;
                        }
                    }

                }
                $('#discount').val(discount.toLocaleString('en-US', {minimumFractionDigits: 2}));
            }
            function footerTotalDiscount(no) {
                var itemFeeld = document.getElementById('itemCode_se' + no).value;
                if (itemFeeld != '') {

                }


            }

            function calculateDiscount(no) {
                var amount = $('#amount_txt' + no).val();
                amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                var disRate = $('#discountRate_txt' + no).val();
                var prsentage = disRate / 100;
                // alert(prsentage);
                var res = amount * prsentage;
                document.getElementById('discount_td' + no).value = accounting.formatNumber(res, 2, ",");
                calcTotol(no);
                footerTotAmount();
                footerDiscount();
                calculateNbt();
                calculateVat();
                calculate_footer_Discount_underPercentage();
            }
            function calcTotol(no) {
                var amount = $('#amount_txt' + no).val();

                amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                if (isNaN(amount)) {
                    amount = 0;
                }

                var discount = document.getElementById('discount_td' + no).value;

                discount = parseFloat(discount.replace(/[^0-9-.]/g, ''));
                if (isNaN(discount)) {
                    discount = 0;
                }


                var res = amount - discount;
                document.getElementById('totAmout_td' + no).value = accounting.formatNumber(res, 2, ",");
                ;

            }
            function footerTotAmount() {
                var total = 0;
                var tableSize = $('#my_data_table_33 tbody tr').length;
                                    // alert(tableSize);
                for ($i = 0; $i < tableSize; $i++) {
                    var totAmout = document.getElementById('totAmout_td' + $i).value;
                    if (totAmout != '') {
                        total += parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                    } else {
                        continue;
                    }
                }
                $('#totAmount').val(accounting.formatNumber(total, 2, ","));
                calculateNbt();
                calculateVat();

                // $('#subTot').val(accounting.formatNumber(total, 2, ","));
                // $('#txtTot').val(accounting.formatNumber(total, 2, ","));
            }

            //                var totAmo=$('#totAmount').text();
            function calculateNbt() {
                //var totAmo = document.getElementById('totAmount').value;
                var totAmo = document.getElementById('footer_Discount_Subtotal').value;
                                    // alert(totAmo);
                var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));
                var nbtPrsent = $('#nbt').val();
                var prsrntage = nbtPrsent / 100;
                var nbt = tot * prsrntage;
                nbt     =   RoundNum(nbt,2);
                $('#txtNbt').val(accounting.formatNumber(nbt, 2, ","));
                $('#nbtTotal').val(accounting.formatNumber(nbt, 2, ","));
                var subTot = nbt + tot;
                $('#subTot').val(accounting.formatNumber(subTot, 2, ","));
                // $('#subTot').val(subTot.toFixed(2));
                calculateVat();
                addNewNBT();
            }
            function calculateVat() {
                var subtot = document.getElementById('subTot').value;
                var tot = parseFloat(subtot.replace(/[^0-9-.]/g, ''));
                                    // alert(tot);
                var vatPrsent = $('#vat').val();
                var prsrntage = vatPrsent / 100;
                var vat = tot * prsrntage;
                vat     =   RoundNum(vat,2);
                $('#txtVat').val(accounting.formatNumber(vat, 2, ","));
                $('#vatAmount').val(accounting.formatNumber(vat, 2, ","));
                var vatTot = vat + tot;
                $('#txtTot').val(accounting.formatNumber(vatTot, 2, ","));
                addNewVAT();
            }


            var item_row = $('#my_data_table_33 tbody tr').length;
            $('#addLines').click(function () {
                item_row++;

                $('#tblRowCounting1').html(item_row);
                $('#tblRowCounting2').html(item_row);
                var table = document.getElementById("my_data_table_33");
                var row = table.insertRow(item_row);
                $("#my_data_table_33 tbody").append(row);
                                    // row.setAttribute("class", "gradeX", 0);
                var cell1 = row.insertCell(0);
                var cell2 = row.insertCell(1);
                cell2.id = 'desc_t' + (item_row - 1);
                var cell3 = row.insertCell(2);
                var cell4 = row.insertCell(3);
                var cell5 = row.insertCell(4);
                var cell6 = row.insertCell(5);
                var cell7 = row.insertCell(6);
                cell7.id = 'discount_t' + (item_row - 1);

                <?php if($cusHList[0]->discount == "1"){ ?><?php }else{?>
                cell6.hidden = true;
                <?php }?>

                <?php if($cusHList[0]->discount == "1"){ ?><?php }else{?>
                cell7.hidden = true;
                <?php }?>

                var cell8 = row.insertCell(7);
                cell8.id = 'totAmout_t' + (item_row - 1);
                var cell9 = row.insertCell(8);
                var cell10 = row.insertCell(9);
                var cell11 = row.insertCell(10);
                var cell12 = row.insertCell(11);

                cell9.hidden = true;

                <?php if($cusHList[0]->site == "1"){ ?><?php }else{?>
                cell10.hidden = true;
                <?php }?>

                <?php if($cusHList[0]->unit == "1"){ ?><?php }else{?>
                cell12.hidden = true;
                <?php }?>

                var cell13 = row.insertCell(12);
                var cell14 = row.insertCell(13);
                cell14.hidden   =   true;
                <?php if($this->serialTracking){?>
                var cell15 = row.insertCell(14);
                <?php } ?>

                cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='itemCode_se" + (item_row - 1) + "'   style='width:100%;height:30px;'  onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><option value=''>Advance Search</option><?php
                        $item = $itemCmbData['rowCount'];
                        for ($j = 0; $j < $item; $j++) {
                    if($itemCmbData[$j]['blacklisted']=='0'){
                        ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } }?> </select>"; //onfocus='setItem(" + (item_row - 1) + ")'
                cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='width:100%;height:30px;font-size: 9'  ></textarea>";
                cell3.innerHTML = "<input type='number' min='0' step='0.01'  class='form-control-sm' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: center;' onchange='calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")' >";
                cell4.innerHTML = "<input type='text' min='0' step='any' class='form-control-sm' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onblur='setThousondSelaratorsForGridFeild(\"rate_txt" + (item_row - 1) + "\")' onchange='calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                cell5.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onblur='dataTBLsetDecimal_amount(" + (item_row - 1) + ")' onchange='calcRate(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                cell6.innerHTML = "<input type='number' min='0' step='any'  class='form-control-sm' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: center;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
                cell7.innerHTML = "<input type='text' class='form-control-sm' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onblur ='discountTo_calcTotal(" + (item_row - 1) + ")'> ";
                cell8.innerHTML = "<input type='text' class='form-control-sm' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' >";
                cell9.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width:100%;height:30px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                cell10.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width:100%;height:30px;' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                cell11.innerHTML = "<input type='text' class='form-control-sm' name='up" + (item_row - 1) + "' id='up" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' >";
                cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control-sm ab' id='unit_se" + (item_row - 1) + "'  style='width:100%;height:30px;' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
                cell13.innerHTML = "<td class='text-blue text-right'> <button class='btn-grid-delete' type='button'onclick='deleteTableRow(" + (item_row - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                cell14.innerHTML = '<input class="form-control-sm" name="itm_type_txt' + (item_row - 1) + '" id="itm_type_txt' + (item_row - 1) + '" style="width: 75px;text-align: right;" type="text"  hidden="">';
                cell13.className = 'text-blue text-center';         
                <?php if($this->serialTracking){?>
                cell15.innerHTML    =   '<button onclick="addSerial(' + (item_row - 1) + ');" type="button" name="serial_add' + (item_row - 1) + '"  id="serial_add' + (item_row - 1) + '" class="btn btn-info btn-flat btn-sm"><i class="fa fa-plus"></i></button> <input type="hidden" name="serial_list' + (item_row - 1) + '" id="serial_list' + (item_row - 1) + '" /><input type="hidden" name="serialized_' + (item_row - 1) + '" id="serialized_' + (item_row - 1) + '" />';
                <?php } ?>

                cell11.hidden = true;

                $('#rowCount').val(item_row);

                $('.selectize').select2();
            });
            $('.selectize').select2();
            function refreshPage() {
                window.parent.location = window.parent.location.href;
            }
            function deleteTableRow(num) {
                // var up_num   =   $("#up"+num).val();

                // validate_up("GRN",up_num,num);
                deleteTableNew(num);
            }

            function deleteTableNew(num){

                document.getElementById('itemCode_se' + num).value = '';
                document.getElementById('desc_td' + num).value = '';
                document.getElementById('qty_txt' + num).value = '';
                document.getElementById('rate_txt' + num).value = '';
                document.getElementById('amount_txt' + num).value = '';
                document.getElementById('discountRate_txt' + num).value = '';
                document.getElementById('discount_td' + num).value = '';
                document.getElementById('totAmout_td' + num).value = '';
                document.getElementById('class_se' + num).value = '';
                document.getElementById('site_se' + num).value = '';
                document.getElementById('unit_se' + num).value = '';
                <?php if($this->serialTracking){?>
                $("#serial_list"+num).val('');
                $("#serialized_"+num).val('');
                <?php } ?>

                $(".selectize").select2();
                calcAmount(num);
            }
            function tblFooterDetails() {
                var qty = 0;
                var amount = 0;
                var v2 = 0;
                var tableSize = $('#my_data_table_33 tbody tr').length;
                for (var i = 0; i < tableSize; i++) {
                    if ($('#itemCode_se' + i).val() == '' || $('#itemCode_se' + i).val() == null) {
                        continue;
                    } else {
                        var val1 = $('#qty_txt' + i).val();
                        var amount1 = $('#amount_txt' + i).val();
                //         amount1.replace(/[^0-9-.]/g, '');
                        amount += parseInt(amount1.replace(/[^0-9-.]/g, ''));
                        // qty += parseInt(val1);
                        qty += parseFloat(val1);
                    }
                }
                $('#qty').val(qty);
                $('#amount').val(amount.toLocaleString('en-US', {minimumFractionDigits: 2}));// this amount is rata table total amount text box is amount 
            }
            function footerTxtZero() {
                $('#txtVat').val('0.00');
                $('#txtNbt').val('0.00');
                $('#subTot').val('0.00');
                $('#txtTot').val('0.00');
                $('#totAmount').val('0.00');
            }
            function dataTBLsetDecimal_amount(no) {
                var amount = document.getElementById('amount_txt' + no).value;
                document.getElementById("amount_txt" + no).value = '';
                amount = accounting.formatNumber(amount, 2, ",");
                document.getElementById("amount_txt" + no).value = amount;

            }
            function dataTBLsetDecimal_rate(no) {
                // var rate = document.getElementById('rate_txt'+no).value
                //  document.getElementById("rate_txt"+no).value = '';
                //   rate = accounting.formatNumber(rate, 2, ",");
                //   document.getElementById("rate_txt"+no).value = rate;

            }
            function totalNBT() {

                var nbtTot = document.getElementById('txtNbt').value;
                // alert(nbtTot);
                $('#nbtTotal').val(accounting.formatNumber(nbtTot, 2, ","));
            }
            function setCompany() {
                var ven = document.getElementById('Venname').value;
                document.getElementById('companyName').value = ven
            }
            function rateForDecimal() {
                var cdt = document.getElementById("rate").value;
                document.getElementById("rate").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("rate").value = cdt;
            }
            //                function terms_DuDateCalc() {
                                // var formDate = document.getElementById("date").value;
                                // var dt = new Date();
                                // dt.setDate(dt.getDate() + 5);
                                // alert(dt);
            //                }
            function addDays(date, days) {
                // alert(date);
                // alert(days+'days');

                var result = new Date(date);
                // alert(result);
                result.setDate(result.getDate() + days);
                // alert(result);


                var month = result.getMonth();
                month = month + 1;
                var day = result.getDate();
                var year = result.getFullYear();
                // alert( year+'-'+month+'-'+day );

                // var dueDate = year+'-'+month+'-'+day;
                document.getElementById('duedate').value = '';
                document.getElementById('duedate').value = year + '-' + month + '-' + day;
            }

            function convertDecimalPoint() {
                var cdt = document.getElementById("crid_lim").value;
                //        cdt=accounting.formatMoney(cdt);
                document.getElementById("crid_lim").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("crid_lim").value = cdt;
                //         alert(cdt);
            }
            function discountTo_calcTotal(no) {

                var amount = document.getElementById('amount_txt' + no).value;


                amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                if (isNaN(amount)) {
                    amount = 0;
                }


                var discount = document.getElementById('discount_td' + no).value;


                discount = parseFloat(discount.replace(/[^0-9-.]/g, ''));
                if (isNaN(discount)) {
                    discount = 0;
                }


                var result = amount - discount;
                result = accounting.formatNumber(result, 2, ",");
                document.getElementById("totAmout_td" + no).value = result;
                calculate_footer_Discount_underPercentage();
                footerDiscount();
                calcTotol(no);
                footerTotAmount();
            }
            function transferPurchaseRequisition() {
                $transFerTo = $("#transFerTo").val();
                // alert($transFerTo);
                if ($transFerTo !== '') {
                    if ($transFerTo == 'po') {
                        $("#Purches_requsisition").submit();

                    }

                }
            }
            function setThousondSelaratorsForGridFeild(position) {
                // var textVal = document.getElementById(position).value;// $(position).val();
                // textVal = accounting.formatNumber(textVal, 2, ",");
                // alert(textVal);
                // document.getElementById(position).value = '';
                // document.getElementById(position).value = textVal;


                // $(position).val();
                // alert(position);
                // var amount = document.getElementById('amount_txt' + no).value;
                // document.getElementById("amount_txt" + no).value = '';
                // amount = accounting.formatNumber(amount, 2, ",");
                // document.getElementById("amount_txt" + no).value = amount;
                // 
                var amount = document.getElementById(position).value;
                amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                // alert(position);
                amount = parseFloat(amount);
                document.getElementById(position).value = '';
                amount = accounting.formatNumber(amount, 2, ",");
                // alert(amount);
                document.getElementById(position).value = amount;


            }


        </script>

        <!--==================================================================================Models====================================-->


        <!--======================model Order By============================-->
        <form id="orderByModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="orderByModal">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Order By</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="txtoderByName" class="col-sm-3 ">Enter Name&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="txtoderByName" id="txtoderByName">
                                    <label for="lblorderDetails" id="lblorderDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveOrder" class="btn btn-info oredrBy"
                                        onclick="saveOrderByPopup('save&new')"><i class="fa fa-arrow-circle-up"></i>
                                    Save & New
                                </button>
                                <button type="button" id="btnSaveOrder" class="btn btn-success oredrBy"
                                        onclick="saveOrderByPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                    Save & Close
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model Check By============================-->
        <form id="checkByModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="checkByModal"
                 role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Check By</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="txtCheckBy" class="col-sm-3 ">Enter Name&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="txtCheckBy" id="txtCheckBy"
                                           onfocus="">

                                    <label for="lblCheckByDetails" id="lblCheckByDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveCheakBy" class="btn btn-info oredrBy"
                                        onclick="saveCheakByPopup('save&new')"><i class="fa fa-arrow-circle-up"></i>
                                    Save & New
                                </button>
                                <button type="button" id="btnSaveCheakBy" class="btn btn-success oredrBy"
                                        onclick="saveCheakByPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                    Save & Close
                                </button>
                                <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model Byear============================-->
        <form id="ByerModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="ByerModal"
                 role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Buyer</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="txtoderByName" class="col-sm-3 ">Enter Name&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="txtByer" id="txtByer">
                                    <label for="lblByerDetails1" id="lblByerDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveByer" class="btn btn-info "
                                        onclick="saveByearPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save
                                    & New
                                </button>
                                <button type="button" id="btnSaveByer" class="btn btn-success "
                                        onclick="saveByearPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>Save
                                    & Close
                                </button>
                                <!--<button type="button"  id="btnSaveByer" class="btn btn-info " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save</button>-->
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model ship Via============================-->
        <form id="shipViaModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="shipViaModal"
                 role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">ship Via</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="txtShipVia" class="col-sm-3 ">Enter Name&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="txtShipVia" id="txtShipVia">
                                    <label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveShipVia" class="btn btn-info oredrBy"
                                        onclick="saveShipViaPopup('save&new')"><i class="fa fa-arrow-circle-up"></i>
                                    Save & New
                                </button>
                                <button type="button" id="btnSaveShipVia" class="btn btn-success oredrBy"
                                        onclick="saveShipViaPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                    Save & Close
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model job No ============================-->
        <form id="jobNoModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="jobNoModal"
                 role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Job Number</h4>
                        </div>
                        <div class="modal-body">
                            <!--                                <div class="form-group">
                                                                <label for="txtjobNo" class="col-sm-3 ">Enter Name&nbsp;</label>
                                                                <div class="col-sm-8">
                                                                    <input type="text" class="form-control" name="txtjobNo" id="txtjobNo" >   
                                                                    <label for="lblobNo" id="lblobNo" class="col-sm- ">&nbsp;</label>
                                                                </div>
                                                            </div>-->
                            <div class="form-group">
                                <label for="jobNum" class="col-sm-3 ">Job No&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="jobNum" id="jobNum"
                                           placeholder=" job No">
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="details" class="col-sm-3 ">Details&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="details" id="details"
                                           placeholder=" details">
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="modVenName" class="col-sm-3 ">Customer&nbsp;</label>
                                <div class="col-sm-8">
                                    <select name="modVenName" id="modVenName" class="form-control  "
                                            onclick="addNewvender()">
                                        <option></option>
                                        <?php
                                        foreach ($venderList as $venders) {
                                            ?>
                                            <option
                                                value="<?php echo $venders->cusName; ?>"><?php echo $venders->cusName; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="modsite" class="col-sm-3 ">Site&nbsp;</label>
                                <div class="col-sm-8">
                                    <select name="modsite" id="modsite" class="form-control">
                                        <option></option>
                                        <?php foreach ($siteList as $sites) { ?>
                                            <option
                                                value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="start_dt" class="col-sm-3 ">Start Date&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <div class=" input-group">
                                        <input type="text" class="form-control date-picker required"
                                               data-date-format="yyyy-mm-dd" name="start_dt" id="start_dt"
                                               placeholder="">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="end_dt" class="col-sm-3 ">End Date&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <div class=" input-group">
                                        <input type="text" class="form-control date-picker required"
                                               data-date-format="yyyy-mm-dd" name="end_dt" id="end_dt" placeholder="">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                    </div>
                                </div>
                                <!--<label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- ">zc&nbsp;</label>-->
                            </div>
                            <div class="form-group">
                                <label for="k" id="lblShipViaDetails" class="col-sm-3 ">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lbljobNoDetails" id="lbljobNoDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveShipVia" class="btn btn-info oredrBy"
                                        onclick="savejobNoPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save
                                    & New
                                </button>
                                <button type="button" id="btnSaveShipVia" class="btn btn-success "
                                        onclick="savejobNoPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                    Save & Close
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model NBT tax Code Popup============================-->
        <form id="taxCodeModal_form" class="form-horizontal">
            <div class="modal fade taxCodeModal " tabindex="-1" data-backdrop="static" data-keyboard="false"
                 id="taxCodeModal" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center ">

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Tax Code</h4>
                        </div>
                        <div class="modal-body">

                            <div class="form-group">
                                <label for="modtxCode" class="col-sm-3 ">Select Tax Code&nbsp;</label>
                                <div class="col-sm-8">
                                    <select name="modtxCode" id="modtxCode" class="form-control">
                                        <option></option>
                                        <option value="NBT">NBT</option>
                                        <option value="VAT">VAT</option>

                                    </select>

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="txtrate" class="col-sm-3 ">Rate %&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="txtrate" id="txtrate"
                                           style="text-align: right">
                                    <!--<label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>-->
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="taxDesc" class="col-sm-3 ">
                                    Description
                                </label>
                                <div class="col-sm-8">
                                    <textarea id="taxDesc" name="taxDesc" class="form-control"
                                              placeholder="description"></textarea>

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="k" id="g" class="col-sm-3 ">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lblTaxCodeDetails" id="lblTaxCodeDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                            </div>

                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSavetaxCode" name="btnSavetaxCode"
                                            class="btn btn-info oredrBy " onclick="savetaxCodePopup('save&new')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & New
                                    </button>
                                    <button type="button" id="btnSavetaxCode" class="btn btn-success "
                                            onclick="savetaxCodePopup('save&Close')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & Close
                                    </button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model Site============================-->
        <form id="sitesModal_form" class="form-horizontal">
            <div class="modal fade sitesModal " tabindex="-1" data-backdrop="static" data-keyboard="false"
                 id="sitesModal" role="dialog">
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
                                    <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="sitename" id="sitename"
                                           placeholder="">
                                    <span id="errorMsg4"></span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="telophone" class="col-sm-3 ">Telephone &nbsp;

                                </label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="telophone" id="telophone"
                                           placeholder="">

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="siteadd" class="col-sm-3 ">
                                    Address
                                </label>
                                <div class="col-sm-8">
                                    <textarea id="siteadd" name="siteadd" class="form-control"
                                              placeholder="address"></textarea>

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="k" id="f" class="col-sm-3 ">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                            </div>

                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSavesite" name="btnSavesite"
                                            class="btn btn-info oredrBy " onclick="saveSitePopup('save&new')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & New
                                    </button>
                                    <button type="button" id="btnSavesite" class="btn btn-success "
                                            onclick="saveSitePopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                        Save & Close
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
        <!--======================model Currency============================-->
        <form id="currencyModal_form" class="form-horizontal">
            <div class="modal fade currencyModal " style="z-index: 100000" tabindex="-1" data-backdrop="static"
                 data-keyboard="false" id="currencyModal" role="dialog">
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
                                    <label for="curr_" class="col-sm-4 ">Name &nbsp; <span
                                            style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="curr_name" id="curr_name"
                                               placeholder=" currency name">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="curr_Symbols" class="col-sm-4 ">Symbols &nbsp; <span
                                            style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" maxlength="3" name="curr_symbols"
                                               id="curr_Symbols" placeholder=" symbols">
                                        <?php echo form_error('curr_Symbols'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="curr_rate" class="col-sm-4 ">Rate &nbsp; <span
                                            style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="number" class="form-control" name="curr_rate" id="curr_rate"
                                               onblur="vendorAdNwFunc_currAdNew_RateToDecimal()" placeholder=" rate">
                                        <?php echo form_error('rate'); ?>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="desc" class="col-sm-4 ">
                                        Description &nbsp;
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="curr_description" name="curr_description" class="form-control"
                                                  placeholder="description"></textarea>
                                        <?php echo form_error('curr_description'); ?>
                                        <label for="currDetails" id="currDetails" class="col-sm- ">
                                            &nbsp;</label>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-columns">
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-12">
                                        <button type="button" id="btnSaveClass" name="btnSaveClass"
                                                class="btn btn-info oredrBy "
                                                onclick="saveAddCurrencyPopup('save&new')"><i
                                                class="fa fa-arrow-circle-up"></i> Save & New
                                        </button>
                                        <button type="button" id="btnSaveClass" class="btn btn-success "
                                                onclick="saveAddCurrencyPopup('save&Close')"><i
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
        <!--======================model Main  FORM  Terms============================// form Terms window pop main form terms cmb add new func-->
        <form id="FrmtermsModal_form" class="form-horizontal">
            <div class="modal fade FrmtermsModal " tabindex="-1" style="z-index: 100000" data-backdrop="static"
                 data-keyboard="false" id="FrmtermsModal" role="dialog">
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
                                    <input type="text" class="form-control" name="txtterms_frm" id="txtterms_frm">
                                    <!--<label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>-->
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="txtNetDu_frm" class="col-sm-3 ">Net Due In&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control" name="txtNetDu_frm" id="txtNetDu_frm">
                                </div>
                                <label class="col-sm-3">days</label>

                            </div>
                            <div class="form-group">
                                <label for="txtDisc_prsnt_frm" class="col-sm-3 ">Discount Percentage is&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control" name="txtDisc_prsnt_frm"
                                           id="txtDisc_prsnt_frm">
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="txtDisc_paid_frm" class="col-sm-3 ">Discount if paid within&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control col-sm-8" name="txtDisc_paid_frm"
                                           id="txtDisc_paid_frm">
                                    <label for="termsDetails_frm" id="termsDetails_frm" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                                <label class="col-sm-3">days</label>

                            </div>
                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSaveterms_frm" name="btnSaveterms_frm"
                                            class="btn btn-info oredrBy " onclick="saveTermsPopup_frm('save&new')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & New
                                    </button>
                                    <button type="button" id="btnSaveterms_frm" name="btnSaveterms_frm"
                                            class="btn btn-success " onclick="saveTermsPopup_frm('save&Close')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & Close
                                    </button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model  Terms============================// this Terms window pop up when user click vender add new vender list window inside terms-->
        <form id="termsModal_form" class="form-horizontal">
            <div class="modal fade termsModal " tabindex="-1" style="z-index: 100000" data-backdrop="static"
                 data-keyboard="false" id="termsModal" role="dialog">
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
                                    <input type="text" class="form-control" name="txtterms" id="txtterms">
                                    <!--<label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>-->
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="txtNetDu" class="col-sm-3 ">Net Due In&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control" name="txtNetDu" id="txtNetDu">
                                </div>
                                <label class="col-sm-3">days</label>

                            </div>
                            <div class="form-group">
                                <label for="txtDisc_prsnt" class="col-sm-3 ">Discount Percentage
                                    is&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control" name="txtDisc_prsnt" id="txtDisc_prsnt">
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="txtDisc_paid" class="col-sm-3 ">Discount if paid
                                    within&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control col-sm-8" name="txtDisc_paid"
                                           id="txtDisc_paid">
                                    <label for="termsDetails" id="termsDetails" class="col-sm- ">
                                        &nbsp;</label>
                                </div>
                                <label class="col-sm-3">days</label>

                            </div>
                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSaveterms" name="btnSaveterms"
                                            class="btn btn-info oredrBy " onclick="saveTermsPopup('save&new')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & New
                                    </button>
                                    <button type="button" id="btnSaveterms" name="btnSaveterms" class="btn btn-success "
                                            onclick="saveTermsPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                        Save & Close
                                    </button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model Vender List============================-->
        <form id="vendormod" class="form-horizontal">
            <div class="modal fade venderModal  " tabindex="-1" data-backdrop="static" data-keyboard="false"
                 id="venderModal" role="dialog">
                <!--<form id="vendormodWWW">-->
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
                                            <label for="customer_mod_txt"
                                                   class="col-sm-4 ">Vender&nbsp;<span
                                                    style="color:red;">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="customer_mod_txt"
                                                       id="customer_mod_txt" onblur="isVenderExist()"
                                                       placeholder=" name">
                                                <?php echo form_error('customer_mod_txt'); ?>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="code_md_txt" class="col-sm-4 ">Code
                                                &nbsp;  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="code_md_txt"
                                                       id="code_md_txt" placeholder=" code">
                                                <?php echo form_error('code'); ?>
                                                <!--value="<?php // echo set_value('code_md_txt');                                                                             ?>"-->
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="companyName_md_txt" class="col-sm-4 ">Company Name&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="companyName_md_txt"
                                                       id="companyName_md_txt" placeholder=" company name">
                                                <?php echo form_error('companyName_md_txt'); ?>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="currency_md_txt" class="col-sm-4 ">Currency
                                                &nbsp;<span style="color:red;">*</span></label>
                                            <div class="col-sm-8">
                                                <select name="currency_md_txt" id="currency_md_txt" class="form-control"
                                                        onchange="addCurrency()">
                                                    <option></option>
                                                    <option>Add New</option>
                                                    <?php
                                                    foreach ($currency as $row) {
                                                        ?>

                                                        <option
                                                            value="<?php echo $row->curanSymble; ?>"><?php echo $row->curanSymble; ?></option>

                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="contact_md_txt"
                                                   class="col-sm-4 ">Contact&nbsp;<span style="color:red;">*</span>
                                            </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="contact_md_txt"
                                                       id="contact_md_txt">
                                                <?php echo form_error('contact'); ?>
                                            </div>
                                        </div>
                                        <!--                                        <div class="form-group">
                                                                                    <label for="k" id="f" class="col-sm-0 ">&nbsp;</label>
                                                                                    <div class="col-sm-12 ">
                                                                                        <label for="lblVenderListDetails" id="lblVenderListDetails" class="col-sm- ">&nbsp;</label>
                                                                                    </div>
                                                                                </div>-->
                                    </div><!--Ene one solumn display-->

                                    <div class="col-sm-6">

                                        <div class="form-group">
                                            <label for="phone_md_txt" class="col-sm-3 ">Phone&nbsp;<span
                                                    style="color:red;">*</span> </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="phone_md_txt"
                                                       id="phone_md_txt" placeholder=" phone">
                                                <?php echo form_error('name'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="Fac_md_txt" class="col-sm-3 ">Fax &nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="Fac_md_txt"
                                                       id="Fac_md_txt" placeholder=" fax">
                                                <?php echo form_error('name'); ?>
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="Email_md_txt" class="col-sm-3 ">Email&nbsp;<span
                                                    style="color:red;">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="email" class="form-control" name="Email_md_txt"
                                                       id="Email_md_txt" placeholder=" email" onblur="checkEmail()">
                                                <?php echo form_error('Email_md_txt'); ?>
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="address_mdtxt" class="col-sm-3 ">
                                                Address &nbsp;
                                            </label>
                                            <div class="col-sm-8">
                                                <textarea id="address_mdtxt" name="address_mdtxt" class="form-control"
                                                          placeholder="address"></textarea>
                                                <?php echo form_error('address'); ?>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <!--<label for="k" id="f" class="col-sm- ">&nbsp;</label>-->
                                            <div class="col-sm-12 ">
                                                <label for="lblVenderListDetails" id="lblVenderListDetails"
                                                       class="col-sm- ">&nbsp;</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="additionalInfo" class="tab-pane fade in">
                                    <div class="col-sm-12">
                                        <div class="col-sm-6 ">
                                            <div class="form-group">
                                                <label for="mod_terms"
                                                       class="col-sm-4 ">Terms&nbsp;</label>
                                                <div class="col-sm-8">
                                                    <select name="mod_terms" id="mod_terms" class="form-control"
                                                            onchange="addTerms_mod()">
                                                        <option></option>

                                                        <option></option>
                                                        <option>Add New</option>
                                                        <?php
                                                        foreach ($terms as $row) {
                                                            ?>

                                                            <option
                                                                value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

                                                            <?php
                                                        }
                                                        ?>
                                                    </select>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 ">

                                            <div class="form-group">
                                                <label for="vat_no" class="col-sm-3 ">VAT No
                                                    &nbsp;  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" style="text-align: right"
                                                           name="vat_no" id="vat_no" placeholder=" vat no">
                                                    <?php echo form_error('code'); ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="sat_no" class="col-sm-3 ">SVAT No&nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" style="text-align: right"
                                                           name="sat_no" id="sat_no" placeholder=" sat no">
                                                    <?php echo form_error('sat_no'); ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="crid_lim" class="col-sm-3 ">Credit Limit
                                                    &nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" style="text-align: right"
                                                           name="crid_lim" id="crid_lim" placeholder=""
                                                           onblur="convertDecimalPoint()">
                                                    <?php echo form_error('crid_lim'); ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSaveVender" name="btnSaveVender"
                                            class="btn btn-info oredrBy " onclick="saveVenderPopup('save&new')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & New
                                    </button>
                                    <button type="button" id="btnSaveVender" class="btn btn-success "
                                            onclick="saveVenderPopup('save&Close')"><i
                                            class="fa fa-arrow-circle-up"></i> Save & Close
                                    </button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!--</form>-->
            </div>
        </form>

        
        <!--==================================================================================Models====================================-->

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!--/.box  comment By Dilan-->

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

<div id="approveModall" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Are you sure you want to delete?</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: left;">
                <p>Clicking YES will delete this transaction permanently.</p>
            </div>
            <div class="modal-footer">
                <center><a href="<?php echo base_url('Grn_control/Delete/') . "/" . $get_Save1[0]->id; ?>">
                        <button type="button" class="btn btn-danger">YES</button>
                    </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    <button type="button" class="btn btn-info" data-dismiss="modal">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>

<script>
    function changeFilds() {

        var pur_val = $('#Purchase').val();
        //alert(pur_val);

        if (pur_val == 'Local') {

            $('#orderByM').attr('style', '');
            $('#checkedByM').attr('style', '');
            $('#byerM').attr('style', '');
            $('#shipViaM').attr('style', '');
            $('#ponoM').attr('style', '');
            $('#other3M').attr('style', '');

            //$('#other3M').attr('style','display:none;');
            $('#jobNoM').attr('style', '');
            $('#attentM').attr('style', '');
            $('#termsM').attr('style', '');
            $('#deliverM').attr('style', '');

            document.getElementById('orderBy').innerHTML = 'Order By &nbsp;';
            document.getElementById('chackedBy').innerHTML = 'Checked By &nbsp;';
            document.getElementById('byer').innerHTML = 'Buyer &nbsp;';
            document.getElementById('shipVia').innerHTML = 'Ship Via &nbsp;';
            document.getElementById('_pono').innerHTML = 'PO No &nbsp;';
            document.getElementById('other3').innerHTML = 'Other 3 &nbsp;';

            document.getElementById('_Expectdate').innerHTML = 'Expected Date &nbsp;';
            document.getElementById('jobNo').innerHTML = 'Job No &nbsp;';
            document.getElementById('attent').innerHTML = 'Attent &nbsp;';
            document.getElementById('terms').innerHTML = 'Terms &nbsp;';
            document.getElementById('_duedate').innerHTML = 'Due Date &nbsp;';
            document.getElementById('deliverTo').innerHTML = 'Deliver To &nbsp;';

            document.getElementById('fob').innerHTML = 'FOB &nbsp;';
            document.getElementById('other1').innerHTML = 'Other 1 &nbsp;';
            document.getElementById('_other2').innerHTML = 'Other 2 &nbsp;';
        }
        else if (pur_val == 'Imports') {

            $('#orderByM').attr('style', 'display:none;');
            $('#checkedByM').attr('style', 'display:none;');
            $('#byerM').attr('style', 'display:none;');
            $('#shipViaM').attr('style', 'display:none;');
            $('#ponoM').attr('style', 'display:none;');
            $('#other3M').attr('style', 'display:none;');

            //$('#other3M').attr('style','display:none;');
            document.getElementById('_Expectdate').innerHTML = 'Cusdec Date &nbsp;';
            $('#jobNoM').attr('style', 'display:none;');
            $('#attentM').attr('style', 'display:none;');
            $('#termsM').attr('style', 'display:none;');
            document.getElementById('_duedate').innerHTML = 'Cusdec Reg Date &nbsp;';
            $('#deliverM').attr('style', 'display:none;');

            document.getElementById('fob').innerHTML = 'Cusdec No &nbsp;';
            document.getElementById('other1').innerHTML = 'Cusdec Serial ID &nbsp;';
            document.getElementById('_other2').innerHTML = 'Cusdec Office ID &nbsp;';


        }
    }
    $('#ship_id').change(function () {

        /*Develop by Dinesh Lakmal
         * 2017-04-05*/
        document.getElementById('ship_no').value = $("#ship_id option:selected").text();

    });

    $(document).ready(function () {
        document.getElementById('ship_no').value = $("#ship_id option:selected").text();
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


    function calculate_footer_Discount_underPercentage() {
        var tbl_footerDescount = document.getElementById('discount').value;
        tbl_footerDescount = parseFloat(tbl_footerDescount.replace(/[^0-9-.]/g, ''));

        var footer_Discount = document.getElementById('footer_Discount').value;
        footer_Discount = parseFloat(footer_Discount.replace(/[^0-9-.]/g, ''));
        if (footer_Discount == '') {
            footer_Discount = '0.00';
        }
        if (tbl_footerDescount == '') {
            tbl_footerDescount = '0.00';
        }

        tbl_footerDescount = tbl_footerDescount - footer_Discount;
                            // alert(tbl_footerDescount);


        var totAmo = document.getElementById('totAmount').value;
        var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));
                            // alert(tot);

        var discPrsent = $('#discount_Prsent').val();
        if (discPrsent == '') {
            discPrsent = '0.00';

        }
        discPrsent = parseFloat(discPrsent.replace(/[^0-9-.]/g, ''));
        discPrsent = (discPrsent / 100);
                            // alert(discPrsent);

        var prsrntage = tot * discPrsent;
                            // var nbt = tot * prsrntage;
        $('#footer_Discount').val(accounting.formatNumber(prsrntage, 2, ","));
                            // $('#nbtTotal').val(accounting.formatNumber(nbt, 2, ","));
        var subTot = tot - prsrntage;
                            // var subTot = prsrntage + tot;
        $('#footer_Discount_Subtotal').val(accounting.formatNumber(subTot, 2, ","));

        var footer_Dis = document.getElementById('footer_Discount').value;
        footer_Dis = parseFloat(footer_Dis.replace(/[^0-9-.]/g, ''));

        tbl_footerDescount = tbl_footerDescount + footer_Dis;
        $('#discount').val(accounting.formatNumber(tbl_footerDescount, 2, ","));

        set_dis_total();
        calculateNbt();
        calculateVat();

                            // addNewNBT();
    }


    function set_dis_total() {
        var tableSize = $('#my_data_table_33 tbody tr').length;
        var dis_total   =   0;
        for (var i = 0; i < tableSize; i++) {
            var dis_single  =   $("#discount_td"+i).val();
            if(dis_single!=""){
                dis_single      =   parseFloat(dis_single.replace(/[^0-9-.]/g, ''));


                dis_total       +=  dis_single;
            }
        }

        var footer_Dis = document.getElementById('footer_Discount').value;
        footer_Dis = parseFloat(footer_Dis.replace(/[^0-9-.]/g, ''));

        dis_total           =   dis_total+footer_Dis;

        $('#discount').val(accounting.formatNumber(dis_total, 2, ","));
    }
</script>
<div class="modal fade" id="crlimitModal" role="dialog">

    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Information</h4>
            </div>
            <div class="modal-body" id="" style="text-align: left;">
                <p>You have exceeded the credit limit for this customer. You cannot proceed this transaction.</p>
            </div>
            <div class="modal-footer">
                <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
            </div>
        </div>

    </div>
</div>

<!-- MHP -->
<script>

    /* Automatically update value of subtotal after discount% in footer */
    function calculate_footer_Discount_underType() {
        var totAmo = document.getElementById('totAmount').value;
        var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));

        var footer_Dis = document.getElementById('footer_Discount').value;
        footer_Dis = parseFloat(footer_Dis.replace(/[^0-9-.]/g, ''));

        var subTot = tot - footer_Dis;
        $('#footer_Discount_Subtotal').val(accounting.formatNumber(subTot, 2, ","));

        calculateNbt();
        calculateVat();
}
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
        var dt1 = $("#date").val();
        var diff = datediff(parseDate(dt2), parseDate(dt1));

        if (diff < 0) {
            /*$("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "You cannot backdate the transaction";

            $('#date').datepicker("setDate", dt2);
            return false;*/
        }

        var date = document.getElementById("date").value;
        if (date < lockdate && locked == 1) {
            $("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "Period Locked. Changes prior to and including " + lockdate + " are not permitted";

            return false;
        } else {
            return true;
        }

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