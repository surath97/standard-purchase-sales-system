

<?php
	/* ***********
	*
	* redesigned by MHP 2021/03
	*
	************* */
?>

<!--energy-->
<style>

    .btn-brown {
        background: #18677A;
        border: 1px solid #18677A;
        color: white;
    }

    .btn-brown:hover, .btn-brown:active {
        background: #105160;
        border: 1px solid #105160;
        color: white;
    }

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

        <div class="col-sm-2 heading" style="padding-bottom:15px;width:110px !important;">
            <h1>
                <i class="fa fa-briefcase"></i>
                Invoice
                <!--<small>it all starts here</small>-->
            </h1>
        </div>

        <div class="col-sm-12 p-0 master-form-buttons pull-right" style="width:auto !important;">

            <label class="pull-right" style="margin-top:15px;">

                <strong style="margin-right:0px;">

                    <span style="color:black;">
                        <i class="fa fa-user"></i> Received By: &nbsp;
                    </span>
                    <?php echo $get_invoice1_header[0]->username;?>

                    <span style="color:black;padding-left:20px;">
                        <i class="fa fa-calendar"></i> Date & time: &nbsp;
                    </span>
                    <?php echo $get_invoice1_header[0]->datetime;;?>

                    <span style="color:black;padding-left:20px;">
                        <i class="fa fa-money"></i>
                        Customer Balance: <a id="customerbalanz" style="color:#222;">0.00</a>
                    </span>

                    <span style="color:black;padding-left:20px;">
                        <i class="fa fa-money"></i>
                        Credit Limit: <a id="customerbalanz2" style="color:#222;">0.00</a>
                    </span>

                </strong>

            </label>

            <a href="#" class="pull-right" style="margin:15px 20px 15px 0;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>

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

                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                    ?>
                        <div class="alert alert-info information col-sm-12" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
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
                        <div class="alert alert-warning information col-sm-12" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>
                    <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>

            <?php
            }
        ?>


        <?PHP
            if ($this->dateControlForm[10]->form == 'Invoice') {
                $backDate = $this->dateControlForm[10]->backDate;
                $forwardDate = $this->dateControlForm[10]->forwardDate;
                $isCheckckb = $this->dateControlForm[10]->isCheckckb;
            } else {
                $backDate = 0;
                $forwardDate = 0;
                $isCheckckb = 0;
            }
        ?>


        <form autocomplete="off" id="invoice" class="form-horizontal " action="<?php echo base_url('Invoice_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();" onkeypress="return event.keyCode != 13;">

            <input type="hidden" value="<?php echo $get_invoice1_header[0]->id; ?>" class="form-control" name="id" id="id" placeholder="">

            <!-- header card -->
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">

                <!-- row 1 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <!--<div class="col-sm-4">-->
                    <div class="col-sm-4">
                        <div class="form-group-sm  ">
                            <label for="venName" class=" ">Customer Name&nbsp;<span style="color:red;">*</span> </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="venName" id="venName" required="" class="form-control selectize" onchange="addNewVender()">
                                <option></option>
                                <?php if ($this->saveper[0]->customerlist==1) { ?> <option >Add New</option> <?php } ?>
                                <option value=''>Customer Search</option>
                                <?php
                                foreach ($customerList as $list) {
                                    if ($list->blacklisted == '0' || ($list->customer == $get_invoice1_header[0]->cusName)) {
                                ?>
                                        <option value="<?php echo $list->customer; ?>" <?php
                                                                                        if ($get_invoice1_header[0]->cusName == $list->customer) {
                                                                                            echo 'selected';
                                                                                        }
                                                                                        ?>><?php echo $list->customer; ?></option>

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
                            <label for="clz" class=" "><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                                                                                                            } else {
                                                                                                                                echo htmlentities($cusHList[0]->classtitle);
                                                                                                                            }
                                                                                                                                ?></label>
                            <!--<div class="col-sm-8">-->
                            <select name="class" id="class" class="form-control selectize" onchange="addNewClass()">
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php
                                foreach ($classList as $clases) {
                                ?>

                                    <option value="<?php echo $clases->className; ?>" <?php
                                                                                        if ($get_invoice1_header[0]->class == $clases->className) {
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

                    <div class="col-sm-4">
                        <!--                                    <div class="form-group-sm col-sm-12 row">-->
                        <div class="form-group-sm ">
                            <label for="site" class=""><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                                                                                                        } else {
                                                                                                                            echo htmlentities($cusHList[0]->sitetitle);
                                                                                                                        }
                                                                                                                            ?><font color="red"><?php
                                                                                                                                                if ($this->siteValidate == 1) {
                                                                                                                                                    echo "*";
                                                                                                                                                }
                                                                                                                                                ?></font> </label>
                            <!--<div class="col-sm-8">-->
                            <select name="site" id="site" class="form-control" onchange="addNewSite();
                                updateAllonHand();" <?php
                                                    if ($this->siteValidate == 1) {
                                                        echo " required";
                                                    }
                                                    ?>>
                                <!-- <option value="<?php //echo $get_invoice4_footer[0]->footer_cmb; ?>"><?php //echo $get_invoice4_footer[0]->footer_cmb; ?></option> -->
                                <option></option>
                                <?php if ($_SESSION['session_user_data']['userAssignSite'] > 0) { ?>
                                    <!--<option disabled="true">Add New</option>-->
                                <?php } else { ?>
                                    <!--<option>Add New</option>-->

                                <?php } ?>
                                <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>" <?php if($sites->siteName == $get_invoice4_footer[0]->footer_cmb){echo 'selected';}?>><?php echo $sites->siteName ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                            <!--</div>-->
                        </div>
                        <!--                                    </div>-->
                    </div>

                    <div class="col-sm-3 row pull-right hide">
                        <div class="form-group-sm">
                            <label for="transFerTo" class="col-sm-6 ">Transfer To&nbsp;</label>
                            <div class="col-sm-6">
                                <select name="transFerTo" id="transFerTo" class="form-control pull-right" onchange="transferPurchaseRequisition()">
                                    <option></option>
                                    <option value="po">Sales Return</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- row 2 -->
                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="col-sm-4">
                        <div class="form-group-sm">
                            <label for="add" class="">
                                Address &nbsp;
                            </label>
                            <!--<div class="col-sm-8">-->
                            <textarea id="address" name="address" class="form-control" placeholder="address" style="width: 100%; height: 84px;"><?php echo $get_invoice1_header[0]->Address; ?></textarea>
                            <?php // echo form_error('address');
                            ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="form-group-sm ">
                            <label for="deliverDestination" class="">
                                Delivery Destination
                            </label>
                            <!--<div class="col-sm-8">-->
                            <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 100%; height: 84px;"><?php echo $get_invoice2_mid[0]->del_destination; ?></textarea>

                        </div>
                    </div>

                    <script>
                        var prevsitename = "";
                        var prevproducttype = "";
                    </script>

                    <div class="col-sm-3" style="display: none">
                        <div class="form-group-sm">
                            <label for="cmbAccount" class="">Account &nbsp; </label>
                            <!--<div class="col-sm-8">-->
                            <select name="cmbAccount" id="cmbAccount" class="form-control" style="width: 150px">
                                <?php
                                $item = $accountCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                ?>
                                    <option value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('nbt'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-2 col-sm-offset-2">

                        <div class="">

                            <div class="form-group-sm " style="">
                                <label for="serialno" class="  " style="text-align: left;"> INV No&nbsp;<span style="color:red;"></span></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class="">
                                    <input type="text" readonly="" class="form-control " style="text-align: right;" value="<?php echo $get_invoice1_header[0]->serialNo; ?>" name="serialno" id="serialno" placeholder="">

                                </div>
                                <?php echo form_error('serialno'); ?>
                                <!--</div>-->
                            </div>

                            <div class="form-group-sm">
                                <label for="date" class="  " style="text-align: left;"> Date &nbsp;<span style="color:red;"></span></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class="">
                                    <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $get_invoice1_header[0]->date; ?>" readonly name="date" id="date" onchange="validateDate();addTerms_mod_frm();validatepostingDate();" placeholder="" style="background-color: #FFFFFF;">

                                </div>
                                <?php echo form_error('date'); ?>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="box-header with-border hidden">
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Add Header"><i class="fa fa-minus"></i></button>
                    </div>
                </div>

                <!-- fields row -->
                <div class="box-body p-0">

                    <!--                        <div class="col-sm-2">-->

                    <div class="<?php if ($cusHList[0]->checkedBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                        <label for="chackedBy" class=" "><?php if ($cusHList[0]->checkedBytitle == "") { ?>Checked By <?php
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

                                <option value="<?php echo $row->name; ?>" <?php
                                                                            if ($get_invoice2_mid[0]->checked_by == $row->name) {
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

                    <div class="<?php if ($cusHList[0]->buyer == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" >
                        <label for="byer" class=" "><?php if ($cusHList[0]->buyertitle == "") { ?>Buyer <?php
                                                                                                                    } else {
                                                                                                                        echo htmlentities($cusHList[0]->buyertitle);
                                                                                                                    }
                                                                                                                        ?> </label>
                        <!--<div class="col-sm-8">-->
                        <select name="byer" id="byer" class="form-control" onchange="addNewByearNew()">
                            <option></option>
                            <?php if ($this->saveper[0]->replist==1) { ?> <option >Add New</option> <?php } ?>
                            <?php
                            foreach ($byer as $row) {
                            ?>

                                <option value="<?php echo $row->cusInitial; ?>" <?php
                                                                                if ($get_invoice2_mid[0]->buyer == $row->cusInitial) {
                                                                                    echo 'selected';
                                                                                }
                                                                                ?>><?php echo $row->cusName; ?></option>

                            <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('byer'); ?>
                        <!--</div>-->
                    </div>
                    <!--                        </div>-->

                    <!--<div class="col-sm-2">-->
                    <div class="<?php if ($cusHList[0]->shipVia == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" hidden>
                        <label for="shipVia" class=" ">Ship Via</label>
                        <!--<div class="col-sm-8">-->
                        <select name="shipVia" id="shipVia" class="form-control" onchange="addShipVia()">
                            <option></option>
                            <option>Add New</option>
                            <?php
                            foreach ($shipVia as $row) {
                            ?>

                                <option value="<?php echo $row->name; ?>" <?php
                                                                            if ($get_invoice2_mid[0]->ship_via == $row->name) {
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


                    <div class="<?php if ($cusHList[0]->orderBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" >
                        <label for="orderBy" class=" "><?php if ($cusHList[0]->orderBytitle == "") { ?>Recieved By <?php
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

                                <option value="<?php echo $row->name; ?>" <?php
                                                                            if ($get_invoice2_mid[0]->order_by == $row->name) {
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

                    <div class="<?php if ($cusHList[0]->poNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" >
                         <label for="_pono" class=""><?php if ($cusHList[0]->poNotitle == "") { ?>PO No <?php
                                                                                                                } else {
                                                                                                                    echo htmlentities($cusHList[0]->poNotitle);
                                                                                                                }
                                                                                                                    ?></label>

                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->po_no; ?>" name="pono" id="pono">
                        <?php echo form_error('pono'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if ($cusHList[0]->other3 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" >
                        <label for="other3" class=" "><?php if ($cusHList[0]->other3title == "") { ?>Other 3 <?php
                                                                                                                        } else {
                                                                                                                            echo htmlentities($cusHList[0]->other3title);
                                                                                                                        }
                                                                                                                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" value="<?php echo $get_invoice2_mid[0]->other3; ?>" class="form-control" name="other3" id="other3">
                        <?php echo form_error('other3'); ?>
                        <!--</div>-->
                    </div>


                    <!--</div>-->
                    <!--<div class="col-sm-2">-->
                    <div class="<?php if ($cusHList[0]->expDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" >
                        <label for="_Expectdate" class=" "><?php if ($cusHList[0]->expDatetitle == "") { ?>Expected Date <?php
                                                                                                                                    } else {
                                                                                                                                        echo htmlentities($cusHList[0]->expDatetitle);
                                                                                                                                    }
                                                                                                                                        ?></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group w-100">
                            <input type="text" value="<?php echo $get_invoice2_mid[0]->expected; ?>" data-date-format="yyyy-mm-dd" class="w-100 form-control date-picker" name="expectdate" id="expectdate" placeholder="">

                        </div>
                        <?php echo form_error('expectdate'); ?>
                        <!--</div>-->
                    </div>


                    <div class="<?php if ($cusHList[0]->jobNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" >
                        <label for="jobNo" class=" "><?php if ($cusHList[0]->jobNotitle == "") { ?>Job No<?php
                                                                                                                    } else {
                                                                                                                        echo htmlentities($cusHList[0]->jobNotitle);
                                                                                                                    }
                                                                                                                        ?></label>
                        <!--<div class="col-sm-8">-->
                        <select name="jobNo" id="jobNo" class="form-control" onchange="addJobNo()">
                            <option></option>
                            <option>Add New</option>
                            <?php foreach ($jobNo as $jobs) { ?>
                                <option value="<?php echo $jobs->jobNo ?>" <?php
                                                                            if ($get_invoice2_mid[0]->job_no == $jobs->jobNo) {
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

                    <div class="<?php if ($cusHList[0]->attent == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>" >
                        <label for="attent" class=" "><?php if ($cusHList[0]->attenttitle == "") { ?>Attent <?php
                                                                                                                        } else {
                                                                                                                            echo htmlentities($cusHList[0]->attenttitle);
                                                                                                                        }
                                                                                                                            ?></label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->attent; ?>" name="attent" id="attent">
                        <?php echo form_error('attent'); ?>
                        <!--</div>-->
                    </div>


                    <!--</div>-->
                    <!--<div class="col-sm-2">-->
                    <div class="<?php if ($cusHList[0]->terms == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                        <label for="terms" class=" "><?php if ($cusHList[0]->termstitle == "") { ?>Terms <?php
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

                                <option value="<?php echo $row->terms; ?>" <?php
                                                                            if ($get_invoice2_mid[0]->terms == $row->terms) {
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
                    <div class="<?php if ($cusHList[0]->dueDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                        <label for="_duedate" class=""><?php if ($cusHList[0]->dueDatetitle == "") { ?>Due Date<?php
                                                                                                                        } else {
                                                                                                                            echo htmlentities($cusHList[0]->dueDatetitle);
                                                                                                                        }
                                                                                                                            ?></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group w-100">
                            <input type="text" class="form-control w-100 date-picker" value="<?php echo $get_invoice2_mid[0]->due_date; ?>" data-date-format="yyyy-mm-dd" name="duedate" id="duedate" placeholder="">

                        </div>
                        <?php echo form_error('duedate'); ?>
                        <!--</div>-->
                    </div>


                </div>


            </div>

            <!-- grid card -->
			<div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">

                <div class=" panel panel-body well m-0">

                    <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">

                        <!--max-height: 300px; overflow-y: scroll;-->
                        <table id="my_data_table_3inv" name="my_data_table_3invoice" class="table table-bordered table-striped table-hover table-responsive " style="margin-bottom:10px;">

                            <thead style="background-color: white; " class="form-group-sm">

                                <tr>

                                    <th style="width:225px !important;">Item Code</th>

                                    <th style="width:400px !important;">Description</th>
                                    <th  style="width:85px !important;">OnHand</th>
                                    <th style="width:85px !important;">Qty</th>
                                    <th style="width:110px !important;">Rate</th>
                                    <th  style="width:140px !important;">Amount</th>
                                    <th style="width:60px !important;" <?php //if ($cusHList[0]->discount == "1") {
                                        ?><?php //} else {
                                            ?> <?php //}
                                                ?>><?php //if ($cusHList[0]->discounttitle == "") {
                                                    ?>Disc&nbsp;%&nbsp; <?php
                                                                        //                                            } else {
                                                                        //                                                echo htmlentities($cusHList[0]->discounttitle) . "%";
                                                                        //                                            }
                                                                        ?></th>
                                    <th style="width:80px !important;" <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                                                                                                                                                                                    } else {
                                                                                                                                                                                        echo htmlentities($cusHList[0]->discounttitle);
                                                                                                                                                                                    }
                                                                                                                                                                                        ?></th>
                                    <th style="width:160px !important;">Total</th>
                                    <th style="width:140px !important;" hidden><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                                                                                                                                                            } else {
                                                                                                                                                                                echo htmlentities($cusHList[0]->classtitle);
                                                                                                                                                                            }
                                                                                                                                                                                ?></th>
                                    <th style="width:140px !important;" <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                                                                                                                                                        } else {
                                                                                                                                                                            echo htmlentities($cusHList[0]->sitetitle);
                                                                                                                                                                        }
                                                                                                                                                                            ?></th>
                                    <th style="width:80px !important;" <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php
                                                                                                                                                                        } else {
                                                                                                                                                                            echo htmlentities($cusHList[0]->unittitle);
                                                                                                                                                                        }
                                                                                                                                                                            ?></th>
                                    <th style="width:38px !important;"></th>
                                    <th style="width:225px !important;" hidden=""></th>
                                    <th style="width:225px !important;" hidden=""></th>
                                    <th style="width:225px !important;" hidden=""></th>
                                    <?php
                                    if ($this->serialTracking) { ?>
                                        <th style="width:38px !important;">SN</th>
                                    <?php } ?>
                                    <!--<th>Action </th>-->

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                    $numInvoice = $get_invoice3_table['numRow'];
                                    $item = $itemCmbData['rowCount'];
                                    $site_sel = '';
                                    $qtyy = 0;
                                    $amount0 = 0;
                                    $tot0 = 0;
                                    $disc0 = 0;

                                    for ($i = 0; $i < $numInvoice; $i++) {
                                        $serialList =   $get_invoice3_table['res'][$i]->other3_20;
                                ?>

                                    <tr>

                                        <!--<td id="itemCode_td<?php // echo $i;
                                                                ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;
                                                                                                                                                                ?>"  style="width: 125px" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"> </select></td>onchange="getOtherDetails('<?php // echo $i;
                                                                                                                                                                                                                                                                                            ?>');"-->
                                        <td id="itemCode_td<?php echo $i; ?>"><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>" style="width:100%;height:30px;" onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                                <!--onchange="getDataTblOtherDetails-->
                                                <option></option>
                                                <option value=''>Advance Search</option>
                                                <option value="<?php echo $get_invoice3_table['res'][$i]->item; ?>" selected><?php echo $get_invoice3_table['res'][$i]->item; ?></option>
                                                <?php for ($j = 0; $j < $item; $j++) { ?>
                                                    <option value="<?php echo $itemCmbData[$j]['value']; ?>"><?php echo $itemCmbData[$j]['text']; ?></option>
                                                <?PHP } ?>

                                                <?php //for ($j = 0; $j < $item; $j++) {
                                                    //if ($itemCmbData[$j]['blacklisted'] == '0' || ($itemCmbData[$j]['value'] == $get_invoice3_table['res'][$i]->item)) {

                                                ?>

                                                        <!-- <option value="<?php echo $itemCmbData[$j]['value']; ?>" <?php
                                                                                                                    if ($get_invoice3_table['res'][$i]->item == $itemCmbData[$j]['value']) {
                                                                                                                        $serialized = $itemCmbData[$j]['serialized'];
                                                                                                                        echo 'selected';
                                                                                                                    } else if (!empty($serialList)) {
                                                                                                                        echo "disabled";
                                                                                                                    }
                                                                                                                    ?>><?php echo $itemCmbData[$j]['text']; ?></option> -->

                                                <?PHP //}
                                               // } ?>

                                                <!--<option></option>-->


                                            </select></td>
                                        <?php
                                        $rate = $get_invoice3_table['res'][$i]->rate_3;
                                        $qty = $get_invoice3_table['res'][$i]->qty_2;
                                        $amount = $rate * $qty;
                                        $amount0 += $amount;
                                        $qtyy += $qty;
                                        $dis = $get_invoice3_table['res'][$i]->discount_6;
                                        $disc0 += $dis;
                                        $tot = $amount - $dis;
                                        //                                                $tot0   +=$tot;
                                        ?>
                                        <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="width:100%;height:30px;font-size: 9"><?php echo $get_invoice3_table['res'][$i]->des_1; ?></textarea> </td>

                                        <td  id="onHand_td<?php echo $i; ?>">
                                            <?php if ($i == 0) { ?>
                                                <input id="onHand_input<?php echo $i; ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;height:30px;text-align:center" type="text" value="<?php echo $get_invoice3_table['res'][$i]->on_hand_max; ?>" />
                                            <?php } else { ?>
                                                <input id="onHand_input<?php echo $i; ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;height:30px;text-align:center" type="text" value="<?php echo $get_invoice3_table['res'][$i]->on_hand_max; ?>" />

                                            <?php } ?>
                                        </td>


                                        <td id="qty_td<?php echo $i; ?>"> <input type="number" <?php if (!empty($serialList)) {
                                                                                                    echo "readonly";
                                                                                                } ?> value="<?php echo ($get_invoice3_table['res'][$i]->unitMqty); ?>" min="0.1" step="0.01" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" max="<?php if ($get_invoice3_table['res'][$i]->type == "Service" || $get_invoice3_table['res'][$i]->type == "Non-Inventory Part") {
                                                                                                                                                                                                                                                                                        } else {
                                                                                                                                                                                                                                                                                            echo $get_invoice3_table['res'][$i]->on_hand_max + $get_invoice3_table['res'][$i]->unitMqty;
                                                                                                                                                                                                                                                                                        } ?>" style="width:100%;height:30px;text-align: center;" oninvalid="set_custom_validation('<?php echo $i; ?>');" onchange="set_custom_validation('<?php echo $i; ?>');calcAmount('<?php echo $i; ?>');
                                                    validateRO('<?php echo $i; ?>');"></td>
                                        <!--onblur="calcAmount('<?php // echo $i;
                                                                ?>')" calculations(no) -->
                                        <td id="rate_td<?php echo $i; ?>"><input type="text" value="<?php echo number_format($get_invoice3_table['res'][$i]->unitMrate, '2', '.', ','); ?>" min="0" step="0.1" class="form-control-sm" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')" onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"></td>
                                        <!--onblur="calcAmount('<?php // echo $i;
                                                                ?>')" -->
                                        <td  id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" value="<?php echo number_format($amount, '2', '.', ','); ?>" id="amount_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')" onblur="setThousondSelaratorsForGridFeild('amount_txt<?php echo $i; ?>')"></td>
                                        <td  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?> id="disRate_td<?php echo $i; ?>"> <input type="text" value="<?php echo number_format($get_invoice3_table['res'][$i]->dis_rate_5, '2', '.', ','); ?>" min="0" step="0.1" class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: center;" onchange="calculateDiscount('<?php echo $i; ?>')" onblur="setThousondSelaratorsForGridFeild('discountRate_txt<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"></td>
                                        <td  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?> id="discount_t<?php echo $i; ?>"><input type="text" value="<?php echo number_format($get_invoice3_table['res'][$i]->discount_6, '2', '.', ','); ?>" class="form-control-sm" name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onblur="setThousondSelaratorsForGridFeild('discount_td<?php echo $i; ?>')"></td>
                                        <td id="totAmout_t<?php echo $i; ?>"><input type="text" value="<?php echo number_format($tot, '2', '.', ','); ?>" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onblur="setThousondSelaratorsForGridFeild('totAmout_td<?php echo $i; ?>')" readonly></td>
                                        <td hidden id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="class_se<?php echo $i; ?>" style="width:100%;height:30px;">
                                                <option> </option>
                                                <?PHP
                                                foreach ($classList as $row) {
                                                ?>
                                                    <option value="<?PHP echo $row->className ?>" <?php
                                                                                                    if ($get_invoice3_table['res'][$i]->class_13 == $row->className) { //dis_rate_5
                                                                                                        echo 'selected';
                                                                                                    }
                                                                                                    ?>><?PHP echo $row->className ?></option>
                                                <?PHP
                                                }
                                                ?>
                                            </select></td>
                                        <td <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?> id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>" style="width:100%;height:30px;" onchange="getOnHand(<?php echo $i; ?>);">
                                                <option <?php if (!empty($serialList)) {
                                                            echo "disabled";
                                                        } ?>></option>
                                                <?PHP
                                                foreach ($siteList as $row) {
                                                ?>
                                                    <option value="<?PHP echo $row->siteName ?>" <?php
                                                                                                    if ($get_invoice3_table['res'][$i]->site_16 == $row->siteName) {
                                                                                                        echo 'selected';
                                                                                                    } else if (!empty($serialList)) {
                                                                                                        echo "disabled";
                                                                                                    }
                                                                                                    ?>><?PHP echo $row->siteName ?></option>
                                                <?PHP
                                                }
                                                ?>
                                            </select></td>
                                        <!--<td   <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>  id="unit_td<?php echo $i; ?>" ><input type="text" readonly="" name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 50px;height: 26px;" value="<?php echo $get_invoice3_table['res'][$i]->unit_15; ?>" />
                                        </td>-->
                                        <td hidden="" id="itm_type_td<?php echo $i; ?>"><input type="text" readonly="" name="itm_type_txt<?php echo $i; ?>" class="form-control-sm ab" id="itm_type_txt<?php echo $i; ?>" style="width:100%;height:30px;" value="<?php echo $get_invoice3_table['res'][$i]->type; ?>" />
                                        </td>
                                        <td  <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?> id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>" style="width:100%;height:30px;">
                                                <option></option>
                                                <?PHP
                                                foreach ($unitList as $row) {
                                                ?>
                                                    <option value="<?PHP echo $row->unitName ?>" <?php
                                                                                                    if ($get_invoice3_table['res'][$i]->unit_15 == $row->unitName) {
                                                                                                        echo 'selected';
                                                                                                    }
                                                                                                    ?>><?PHP echo $row->unitName ?></option>
                                                <?PHP
                                                }
                                                ?>
                                            </select></td>
                                        <td class="text-blue text-center">
                                            <button class="btn-grid-delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>')"><i class="fa fa-trash fa-lg"> </i></button>
                                            <!--Row Delete button -->
                                        </td>
                                        <td hidden="" id="up_td<?php echo $i; ?>"><input type="hidden" value="<?php echo $get_invoice3_table['res'][$i]->up; ?>" class="form-control-sm" name="up<?php echo $i; ?>" id="up<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;"></td>
                                        <td hidden="" id="itm_orderpoint_td<?php echo $i; ?>"><input hidden="" type="text" class="form-control-sm" name="itm_orderpoint_txt<?php echo $i; ?>" id="itm_orderpoint_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;"></td>

                                        <?php
                                        if ($this->serialTracking) { ?>
                                            <td>
                                                <button onclick="selectSerial('<?php echo $i; ?>');" type="button" name="serial_add<?php echo $i; ?>" id="serial_add<?php echo $i; ?>" class="btn btn-info btn-flat btn-sm"><i class="fa fa-plus"></i></button>
                                                <input type="hidden" name="serial_list<?php echo $i; ?>" id="serial_list<?php echo $i; ?>" value="<?php echo $serialList; ?>" />
                                                <input type="hidden" name="serialized_<?php echo $i; ?>" id="serialized_<?php echo $i; ?>" value="<?php echo $serialized; ?>" />
                                            </td>
                                        <?php } ?>

                                    </tr>

                                <?php
                                    }
                                ?>

                            </tbody>

                            <tfoot class="no-padding">

                                <tr style="">

                                    <td colspan="3" style="padding-top : 25px !important;">
                                        <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1"><?PHP echo $get_invoice3_table['numRow']; ?></span> of <span id="tblRowCounting2"><?PHP echo $get_invoice3_table['numRow']; ?></span> entries</p>
                                    </td>

                                    <td  class="text-center" style="padding-top : 7px !important;">
                                        <label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" class="form-control" readonly="" value="<?php echo number_format($qtyy, '2', '.', ','); ?>" style="text-align:center" name="qty" id="qty">
                                        <?php echo form_error('qty'); ?>
                                        <!--</div>-->
                                    </td>

                                    <td></td>

                                    <td class="text-center" style="padding-top : 7px !important;">
                                        <label for="amount" class=" ">Amount&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" style="text-align: right" readonly="" value="<?php echo number_format($amount0, '2', '.', ','); ?>" class="form-control" name="amount" id="amount">
                                        <?php echo form_error('amount'); ?>
                                        <!--</div>-->
                                    </td>

                                    <td hidden class="text-center" style="padding-top : 7px !important;">

                                    </td>

                                    <td hidden></td>
                                    <td ></td>
                                    <td class="text-center" style="padding-top : 7px !important;">
                                        <label for="discount" class=" "><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                                        } else {
                                            echo htmlentities($cusHList[0]->discounttitle);
                                        }
                                            ?> </label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" class="form-control" readonly="" name="discount" value="<?php echo number_format($disc0, '2', '.', ','); ?>" id="discount" style="text-align: right">
                                        <?php echo form_error('discount'); ?>
                                        <!--</div>-->
                                    </td>



                                    <td class="text-center" style="padding-top : 7px !important;">
                                        <label for="totAmount" class="">Total Amount&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" class="form-control" style="text-align: right;" value="<?php echo number_format($get_invoice4_footer[0]->totalAmount, '2', '.', ','); ?>" name="totAmount" readonly id="totAmount">
                                        <?php echo form_error('other1'); ?>
                                        <!--</div>-->
                                    </td>



                                    <td colspan="2" class="text-right" style="padding-top : 7px !important;">
                                        <button type="button" value="addLines" id="addLines" name="addLines" style="margin-top:20px" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                                    </td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>


                    <div class="col-sm-12 row hidden">

                        <div class="col-sm-2  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                            <div class="form-group-sm col-sm-12">
                                <label for="nbtTotal" class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->nbttitle);
                                }
                                    ?> Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align: right" value="<?php echo number_format($get_invoice4_footer[0]->totalAmount1, '2', '.', ','); ?>" name="nbtTotal" id="nbtTotal" style="text-align: right">
                                <?php echo form_error('nbtTotal'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-2  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="vatAmount" class=""><?php if ($cusHList[0]->vattitle == "") { ?>VAT <?php
                                } else {
                                    echo htmlentities($cusHList[0]->vattitle);
                                }
                                    ?> Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="<?php echo number_format($get_invoice4_footer[0]->totalAmount3, '2', '.', ','); ?>" name="vatAmount" id="vatAmount" style="text-align: right">
                                <?php echo form_error('vatAmount'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="addLines" class="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>

                                <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                            </div>
                        </div>

                    </div>

                </div>

            </div>
            <!-- /grid card -->

            <!--=========Table footer============-->

                <!--<div class="panel panel-body well">cfgcgg </div>-->
                <!--<div class="">-->
                <!--<div class="box-primary">

                <div class="col-sm-12 row bo">
                <div class="col-sm-2 ">

                    <div class="form-group-sm col-sm-12">
                        <label for="currency" class=" ">Currency &nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control"  readonly="" value="<?php echo $get_invoice2_mid[0]->carancy; ?>" name="currency" id="currency"  >
                        <?php echo form_error('currency'); ?>
                                </div>
                            </div>
                        </div>
                            <div class="col-sm-1"></div>
                            <div class="col-sm-2">

                                <div class="form-group-sm col-sm-12">
                                <label for="rate" class="">Rate&nbsp;</label>
                                <div class="col-sm-8">
                                <input type="text" class="form-control"  value="<?php echo number_format($get_invoice1_header[0]->crate, '2', '.', ','); ?>" style="text-align: right" readonly name="rate" id="rate" onchange="rateForDecimal()" >
                                <?php echo form_error('rate'); ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-3">

                        </div>
                        <div class="col-sm-2 ">
                            <div class="form-group-sm col-sm-12">
                                    <label for="site" class="">Site&nbsp;  </label>
                                <div class="col-sm-8">
                                <select name="site"  id="site" class="form-control" onchange="addNewSite()" >
                                    <option></option>
                                    <option>Add New</option>
                                    <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>"<?php
                                    if ($sites->siteName === $site_sel) {
                                        echo 'selected';
                                    }
                                    ?>><?php echo $sites->siteName ?></option>
                                        <?php
                                    }
                                        ?>
                                </select>
                                    <?php echo form_error('site'); ?>
                                </div>
                            </div>



                        </div>

                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="totAmount" class="">Total Amount&nbsp;</label>
                                <div class="col-sm-8">
                                <input type="text" class="form-control" style="text-align: right;" value="<?php echo number_format($tot0, '2', '.', ','); ?>" name="totAmount" id="totAmount" >
                                <?php echo form_error('other1'); ?>
                                </div>
                            </div>

                        </div>
                    </div>
                    </div>
                    <div class="col-sm-12 row ">
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="memo" class="">Memo&nbsp;</label>
                                <div class="col-sm-8">
                                <textarea  class="form-control" name="memo" id="memo" style="width: max-content" ></textarea>
                                <?php echo form_error('memo'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2"></div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="cmbAccount" class="">Account &nbsp; </label>
                                <div class="col-sm-8">
                                <select name="cmbAccount"  id="cmbAccount" class="form-control" >
                                <?php
                                $item = $accountCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                ?>
                                                    <option value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                    <?php
                                }
                                    ?>
                                </select>
                                <?php echo form_error('nbt'); ?>
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-2"></div>

                        <fieldset>
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="nbt" class="">NBT % &nbsp; </label>
                                <div class="col-sm-8">
                                <select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
                                    <option></option>
                                    <option>Add New</option>

                                    <?php
                                    foreach ($tx_nbt as $nbt) {
                                    ?>
                                    <option value="<?php echo $nbt->rate; ?>"<?php
                                    if ($nbt->rate === $get_invoice4_footer[0]->cmb2) {
                                        echo 'selected';
                                    }
                                    ?>><?php echo $nbt->rate; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                    <?php echo form_error('nbt'); ?>
                                </div>
                            </div>
                            <div class="form-group-sm col-sm-12">
                                <label for="vat" class="">VAT%&nbsp;  </label>
                                <div class="col-sm-8">
                                <select name="vat"  id="vat" class="form-control" onchange="calculateVat()">
                                    <option></option>
                                    <option>Add New</option>
                                        <?php
                                        foreach ($tx__vat as $vat) {
                                        ?>
                                        <option value="<?php echo $vat->rate; ?>"<?php
                                        if ($get_invoice4_footer[0]->cmb1 == $vat->rate) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $vat->rate; ?></option>
                                            <?php
                                        }
                                            ?>
                                </select>
                                <?php echo form_error('vat'); ?>
                                </div>
                            </div>
                        </div>

                        </fieldset>
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="subTot" class=" ">Sub Total&nbsp;</label>
                                <div class="col-sm-8">
                                <input type="text" class="form-control" value="<?php echo number_format($get_invoice4_footer[0]->subTotal, '2', '.', ','); ?>" style="text-align: right" name="subTot" id="subTot" >
                                <?php echo form_error('subTot'); ?>
                                </div>
                            </div>
                            <div class="form-group-sm col-sm-12">
                                <label for="txtTot" class="-sm">Total&nbsp;</label>
                                <div class="col-sm-8">
                                <input type="text" class="form-control" readonly="" value="<?php echo number_format($get_invoice4_footer[0]->totalAmount4, '2', '.', ','); ?>" style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                                <?php echo form_error('txtTot'); ?>
                                </div>
                            </div>
                        </div>
                    </div>


            </div>-->

            <!-- footer card -->
            <div class="box col-sm-12" style="border:none;padding: 0;">

                <!-- footer input fields -->
                <div class="row " style="padding: 10px 55px;">

                    <div class="col-sm-6">

                        <div class="row">

                            <div class="col-sm-3">

                                <div class="form-group-sm col-sm-12 hide">
                                    <label for="currency" class=" ">Currency &nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" readonly="" class="form-control" value="<?php echo $get_invoice2_mid[0]->carancy; ?>" name="currency0" id="currency0">
                                    <?php echo form_error('currency'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm">
                                    <label for="currency2" id="currency2" class=" ">Ex.Rate&nbsp; </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" readonly="" style="text-align:right" name="rate" id="rate" aria-describedby="sizing-addon1" value="<?php echo number_format($get_invoice2_mid[0]->rate, '2', '.', ','); ?>" />
                                        <span class="input-group-addon" id="currency1"><?php echo $get_invoice2_mid[0]->carancy; ?></span>
                                        <input type="hidden" name="currency" id="currency" value="<?php echo $get_invoice2_mid[0]->carancy; ?>">
                                        <?php echo form_error('ex_rate'); ?>
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-2 hidden">
                                <div class="form-group-sm col-sm-12 hide">
                                    <label for="rate" class="">Rate&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" readonly="" class="form-control" value="<?php echo number_format($get_invoice1_header[0]->crate, '2', '.', ','); ?>" name="rate0" id="rate0">
                                    <?php echo form_error('rate'); ?>
                                    <!--</div>-->
                                </div>
                            </div>

                            <script>
                                var nowTot = "<?php echo $get_invoice4_footer[0]->totalAmount; ?>";
                            </script>

                        </div>

                        <div class="row">
                            <div class="col-sm-9">
                                <div class="form-group-sm">
                                    <label for="memo" class="">Memo&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <textarea class="form-control" name="memo" id="memo" style="width:100%; height: 88px;max-width:100%;"><?php echo $get_invoice1_header[0]->memo; ?></textarea>
                                    <?php echo form_error('memo'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-sm-6">

                        <div class="row">

                            <!--<fieldset>-->
                            <div class="col-sm-3 col-sm-offset-2 noPadd">
                                <br>
                                <div class="form-group-sm ">
                                    <label for="discount_Prsent" class="">Discount %&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" value="<?php echo number_format($get_invoice4_footer[0]->footer_discount_prsent, 2); ?>" name="discount_Prsent" id="discount_Prsent" onblur="calculate_footer_Discount_underPercentage()" style="text-align: right">
                                    <?php echo form_error('discount_Prsent'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                    <label for="txtNbt" class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp;% <?php
                                                                                                                                            } else {
                                                                                                                                                echo htmlentities($cusHList[0]->nbttitle);
                                                                                                                                            }
                                                                                                                                                ?></label>
                                    <!--<div class="col-sm-8">-->
                                    <select name="nbt" id="nbt" class="form-control" onchange="calculateNbt()">
                                    <option value="0" selected></option>
                                        <!-- <option>Add New</option> -->

                                        <?php
                                        foreach ($tx_nbt as $nbt) {
                                        ?>
                                            <option value="<?php echo $nbt->rate; ?>" <?php
                                                                                        if ($nbt->rate === $get_invoice4_footer[0]->cmb2) {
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

                                <div class="form-group-sm <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                    <label for="txtVat" class=" "><?php if ($cusHList[0]->vattitle == "") { ?>VAT %<?php
                                                                                                                            } else {
                                                                                                                                echo htmlentities($cusHList[0]->vattitle);
                                                                                                                            }
                                                                                                                                ?></label>
                                    <!--<div class="col-sm-8">-->
                                    <select name="vat" id="vat" class="form-control" onchange="calculateVat()">
                                    <option value="0" selected></option>
                                        <!-- <option>Add New</option> -->
                                        <?php
                                        foreach ($tx__vat as $vat) {
                                        ?>
                                            <option value="<?php echo $vat->rate; ?>" <?php
                                                                                        if ($get_invoice4_footer[0]->cmb1 == $vat->rate) {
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
                                <br>
                                <div class="form-group-sm ">
                                    <label for="footer_Discount" class="">Discount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" value="<?php echo number_format($get_invoice4_footer[0]->footer_discount, 2); ?>" name="footer_Discount" id="footer_Discount" onchange="totalNBT();calculate_footer_Discount()" style="text-align: right">
                                    <?php echo form_error('txtNbt'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                    <label for="nbt" class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                                                                                                                                        } else {
                                                                                                                                            echo htmlentities($cusHList[0]->nbttitle);
                                                                                                                                        }
                                                                                                                                            ?> <!--% &nbsp;---> </label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" readonly="" value="<?php echo number_format($get_invoice4_footer[0]->NBT_Tot, 2); ?>" class="form-control" value="" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right">
                                    <?php echo form_error('txtNbt'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                    <label for="vat" class=""><?php if ($cusHList[0]->vattitle == "") { ?>VAT <?php
                                                                                                                        } else {
                                                                                                                            echo htmlentities($cusHList[0]->vattitle);
                                                                                                                        }
                                                                                                                            ?> <!--% &nbsp;---></label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" readonly="" class="form-control" value="<?php echo number_format($get_invoice4_footer[0]->taxAmount, 2); ?>" name="txtVat" id="txtVat" style="text-align: right">
                                    <?php echo form_error('txtVat'); ?>
                                    <!--</div>-->
                                </div>

                            </div>


                            <div class="col-sm-4 noPadd p-0">
                                <br>
                                <div class="form-group-sm ">
                                    <label for="footer_Discount_Subtotal" class=" ">Sub Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" value="<?php echo number_format($get_invoice4_footer[0]->footer_discount_subTot, 2); ?>" style="text-align: right" name="footer_Discount_Subtotal" id="footer_Discount_Subtotal">
                                    <?php echo form_error('footer_Discount_Subtotal'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm">
                                    <label for="subTot" class=" ">Sub Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" readonly class="form-control" value="<?php echo number_format($get_invoice4_footer[0]->subTotal, '2', '.', ','); ?>" style="text-align: right" name="subTot" id="subTot">
                                    <?php echo form_error('subTot'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm">
                                    <label for="txtTot" class="-sm">Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" readonly class="form-control" value="<?php echo number_format($get_invoice4_footer[0]->totalAmount4, '2', '.', ','); ?>" style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot">
                                    <?php echo form_error('txtTot'); ?>
                                    <!--</div>-->
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!--footer buttons-->
                <div class="box-footer p-0">

                    <div class="col-sm-6 btn-toolbar">

                        <div class="w-100">

                            <div class="col-sm-3" style="margin:0 0 15px 30px;">

                                <div class="form-group-sm" >

                                    <?PHP //print_r($checkIsTransToDP_SRTN);
                                    ?>
                                    <!-- <label for="memo" class="">Void&nbsp;</label>-->
                                    <?php
                                    if ($checkIsTransToDP_SRTN[0]->allTrns > 0) {
                                        if ($get_invoice1_header[0]->voidStatus == 1) {
                                            echo "<h1 style='color:red;border-top:1px solid red;border-bottom:1px solid red;text-align:center;width: 180px;margin-left: 162px;'>VOIDED</h1>";
                                        }
                                    } else {
                                        if ($get_invoice1_header[0]->voidStatus == 0 && empty($cusToInvoice)) {
                                    ?>

                                            <button type="button" class="btn bg-red pull-left
                                            <?PHP if ($checkIsTransToDP_SRTN[0]->allTrns > 0) {
                                                if ($get_invoice1_header[0]->voidStatus == 1) {
                                                    echo 'disabled';
                                                }
                                            } else {
                                                echo '';
                                            } ?>" name="voCheck" value="voCheck" id="<?PHP if ($checkIsTransToDP_SRTN[0]->allTrns > 0) {
                                                if ($get_invoice1_header[0]->voidStatus == 1) {
                                                    echo 'nonvoid';
                                                }
                                            } else {
                                                echo 'voCheck';
                                            } ?>" onclick="voidInvoice();">VOID</button>

                                            <input type="hidden" id="voidStatus" name="voidStatus" value="<?php echo ($get_invoice1_header[0]->voidStatus == 1); ?>">

                                    <?php } else if ($get_invoice1_header[0]->voidStatus == 1) {
                                            echo "<h1 style='color:red;border-top:1px solid red;border-bottom:1px solid red;text-align:center;width: 180px;margin-left: 162px;'>VOIDED</h1>";
                                        }
                                    } ?>



                                </div>
                            </div>

                            <div class="col-sm-8">
                            </div>

                        </div>

                    </div>

                    <div class="col-sm-6 btn-toolbar">

                        <?php if (!empty($cusToInvoice)) { ?>
                            <h3 style="text-align:center;border-bottom: 1px solid red;color:red;border-top: 1px solid red;">USED FOR PAYMENTS
                        </h3>

                        <div class="btn-group pull-right">
                            <button <?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="button" class="btn btn-default pull-right" data-toggle="dropdown">
                                <i class="fa fa-print"></i> Print Preview <span class="caret"></span></button>
                            <ul class="dropdown-menu" role="menu" style="width:200px">
                                <li>
                                    <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:50%;" value="invoice" onclick="//document.getElementById('invoice').target = '_blank'" id="print_preview_new" name="print_preview_new" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Invoice</button>
                                </li>
                                <li>
                                    <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:50%;" value="Tax" onclick="//document.getElementById('invoice').target = '_blank'" id="print_preview_new" name="print_preview_new" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Tax Invoice</button>
                                </li>
                                <li>
                                    <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:100%;" value="Vat" onclick="//document.getElementById('invoice').target = '_blank'" id="print_preview_new" name="print_preview_new" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Vat Invoice</button>
                                </li>
                                <li>
                                    <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:100%;" value="Incl" onclick="//document.getElementById('invoice').target = '_blank'" id="print_preview_new" name="print_preview_new" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Vat Inclusive</button>
                                </li>
                            </ul>
                        </div>

                        <!--<button type="submit"  value="update_print" onclick="//document.getElementById('invoice').target = '_blank'" id="update_print" name="update_print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print Preview</button>-->

                        <?php } else { ?>

                            <button <?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="button" value="remove" name="remove" onclick="reset_page()" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                            <!-- <div class="btn-group pull-right">
                                <button <?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="button" class="btn btn-default pull-right" data-toggle="dropdown">
                                    <i class="fa fa-print"></i> Print <span class="caret"></span></button>
                                <ul class="dropdown-menu" role="menu" style="width:200px">
                                    <li>
                                        <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:50%;" value="invoice" onclick="//document.getElementById('invoice').target = '_blank'" id="update_print" name="update_print" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Invoice</button>
                                    </li>
                                    <li>
                                        <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:50%;" value="Tax" onclick="//document.getElementById('invoice').target = '_blank'" id="update_print" name="update_print" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Tax Invoice</button>
                                    </li>
                                    <li>
                                        <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:100%;" value="Vat" onclick="//document.getElementById('invoice').target = '_blank'" id="update_print" name="update_print" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Vat Invoice</button>
                                    </li>
                                    <li>
                                        <button<?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="width:100%;" value="Incl" onclick="//document.getElementById('invoice').target = '_blank'" id="update_print" name="update_print" class="btn btn-default  "><i class="fa fa-print" style="position: static"></i> Vat Inclusive</button>
                                    </li>
                                </ul>
                            </div> -->
                            <button <?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" style="" value="invoice" onclick="//document.getElementById('invoice').target = '_blank'" id="update_print" name="update_print" class="btn btn-default  pull-right "><i class="fa fa-print" style="position: static"></i> Print</button>
                            <button <?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> type="submit" name="update" value="update" onclick="//document.getElementById('invoice').target='_blank'" class="btn bg-purple pull-right "> Update</button>
                            <button <?php if ($get_invoice1_header[0]->voidStatus == 1) { ?> disabled="" <?php } ?> onclick="$('#approveModall').modal('show');" type="button" name="delete" value="delete" class="btn bg-red pull-right "> Delete</button>



                        <?php }  ?>

                    </div>

                </div>

            </div>
            <input type="hidden" class="form-control" name="txtcusCreditLimit" id="txtcusCreditLimit">
            <input type="hidden" class="form-control" name="txtcusBalance" id="txtcusBalance">
            <input type="hidden" value="2" class="form-control" name="rowCount" id="rowCount">

        </form>

        <script>
            function voidInvoice() {
                var tableSize = $('#tblRowCounting1').text();

                document.getElementById("voidStatus").value = "1";
                document.getElementById("voCheck").disabled = true;
                //                            alert(tableSize);

                for (var i = 0; i < tableSize; i++) {
                    $('#qty_txt' + i).val(0);
                    //                                 $('#qty_txt'+i).attr('max','0');
                    document.getElementById('qty_txt' + i).min = '0';
                    document.getElementById('qty_txt' + i).disabled = true;
                    document.getElementById('addLines').disabled = true;
                    $('#voidStatus').val('1');
                    calcAmount(i);
                }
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
                                    <label for="lblorderDetails" id="lblorderDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveOrder" class="btn btn-info oredrBy" onclick="saveOrderByPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button" id="btnSaveOrder" class="btn btn-success oredrBy" onclick="saveOrderByPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model Check By============================-->
        <form id="checkByModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="checkByModal" role="dialog">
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
                                    <input type="text" class="form-control" name="txtCheckBy" id="txtCheckBy" onfocus="">

                                    <label for="lblCheckByDetails" id="lblCheckByDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveCheakBy" class="btn btn-info oredrBy" onclick="saveCheakByPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button" id="btnSaveCheakBy" class="btn btn-success oredrBy" onclick="saveCheakByPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model Byear============================-->
        <form id="ByerModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="ByerModal" role="dialog">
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
                                    <label for="lblByerDetails" id="lblByerDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="cdoderByName" class="col-sm-3 ">Enter Code&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="cdByer" id="cdByer">
                                    <label for="lblByerDetails1" id="lblByerDetails1" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveByer" class="btn btn-info " onclick="saveByearPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button" id="btnSaveByer" class="btn btn-success " onclick="saveByearPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>Save & Close</button>
                                <!--<button type="button"  id="btnSaveByer" class="btn btn-info " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save</button>-->
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model ship Via============================-->
        <form id="shipViaModal_form" class="form-horizontal">
                        <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
                             id="shipViaModal" role="dialog">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content center">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Create Vehicle Register <span name="lblShipViaDetails" id="lblShipViaDetails" style="padding-left:10px;"><span></h4>

                                    </div>
                                    <div class="modal-body" style="padding-left:15px;">
                                    <div class="row ">
                                        <div class=" col-sm-12">
                                            <div class="form-group ">
                                                <label class="col-sm-4" for="vehicle_no">Customer Name </label>
                                                <div class="col-sm-8">
                                                    <input type="text" id="txtcusName" class="form-control" name="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" col-sm-12">

                                            <div class="form-group ">
                                                <label class="col-sm-4" for="vehicle_no">Vehicle No </label>
                                                <div class="col-sm-8">
                                                    <input type="text"   class="form-control" name="vehicle_no" id="M_vehicle_no" value="<?php if(!empty($res[0]->vehicle_no)){echo $res[0]->vehicle_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('vehicle_no'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class=" col-sm-12">

                                            <div class="form-group ">
                                                <label class="col-sm-4" for="make_model">Vehicle Model/Make </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="make_model" id="M_make_model" value="<?php if(!empty($res[0]->make_model)){echo $res[0]->make_model;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('make_model'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class=" col-sm-12">

                                            <div class="form-group ">
                                                <label class="col-sm-4" for="engine_no">Engine No </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="engine_no" id="M_engine_no" value="<?php if(!empty($res[0]->engine_no)){echo $res[0]->engine_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('engine_no'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class=" col-sm-12">

                                            <div class="form-group ">
                                                <label class="col-sm-4" for="chasis_no">Chasis No </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="chasis_no" id="M_chasis_no" value="<?php if(!empty($res[0]->chasis_no)){echo $res[0]->chasis_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('chasis_no'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class=" col-sm-12">

                                            <div class="form-group ">
                                                <label class="col-sm-4" for="vehicle_color">Vehicle Color </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="vehicle_color" id="M_vehicle_color" value="<?php if(!empty($res[0]->vehicle_color)){echo $res[0]->vehicle_color;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('vehicle_color'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class=" col-sm-12">

                                            <div class="form-group ">
                                                <label class="col-sm-4" for="year_of_manuf">Year Of Manufacturing </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control"
                                                                 name="year_of_manuf" id="M_year_of_manuf" value="<?php if(!empty($res[0]->year_of_manuf)){echo $res[0]->year_of_manuf;}?>" required="" placeholder="" maxlength="4" onkeypress="allowNumbersOnly(event)" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('year_of_manuf'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-sm-12" style="margin-left:15px;">
                                            <button type="button" id="btnSaveShipVia" class="btn btn-info oredrBy"
                                                    onclick="saveShipViaPopup('save&new')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & New
                                            </button>
                                            <button type="button" id="btnSaveShipVia" class="btn btn-success oredrBy"
                                                    onclick="saveShipViaPopup('save&Close')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & Close
                                            </button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </form>
        <!--======================model job No ============================-->
        <form id="jobNoModal_form" class="form-horizontal">
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" id="jobNoModal" role="dialog">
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
                                    <input type="text" class="form-control" name="jobNum" id="jobNum" placeholder=" job No">
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="details" class="col-sm-3 ">Details&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="details" id="details" placeholder=" details">
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="modVenName" class="col-sm-3 ">Customer&nbsp;</label>
                                <div class="col-sm-8">
                                    <select name="modVenName" id="modVenName" class="form-control  " onclick="addNewvender()">
                                        <option></option>
                                        <?php
                                        foreach ($venderList as $venders) {
                                        ?>
                                            <option value="<?php echo $venders->cusName; ?>"><?php echo $venders->cusName; ?></option>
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
                                            <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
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
                                        <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd" name="start_dt" id="start_dt" placeholder="">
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
                                        <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd" name="end_dt" id="end_dt" placeholder="">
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
                                    <label for="lbljobNoDetails" id="lbljobNoDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveShipVia" class="btn btn-info oredrBy" onclick="savejobNoPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button" id="btnSaveShipVia" class="btn btn-success " onclick="savejobNoPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
        <!--======================model NBT tax Code Popup============================-->
        <form id="taxCodeModal_form" class="form-horizontal">
            <div class="modal fade taxCodeModal " tabindex="-1" data-backdrop="static" data-keyboard="false" id="taxCodeModal" role="dialog">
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
                                    <input type="text" class="form-control" name="txtrate" id="txtrate" style="text-align: right">
                                    <!--<label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>-->
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="taxDesc" class="col-sm-3 ">
                                    Description
                                </label>
                                <div class="col-sm-8">
                                    <textarea id="taxDesc" name="taxDesc" class="form-control" placeholder="description"></textarea>

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="k" id="g" class="col-sm-3 ">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lblTaxCodeDetails" id="lblTaxCodeDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                            </div>

                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSavetaxCode" name="btnSavetaxCode" class="btn btn-info oredrBy " onclick="savetaxCodePopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button" id="btnSavetaxCode" class="btn btn-success " onclick="savetaxCodePopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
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
                                    <button type="button" id="btnSavesite" name="btnSavesite" class="btn btn-info oredrBy " onclick="saveSitePopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button" id="btnSavesite" class="btn btn-success " onclick="saveSitePopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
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
                                        <button type="button" id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy " onclick="saveClassPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button" id="btnSaveClass" class="btn btn-success " onclick="saveClassPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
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
            <div class="modal fade currencyModal " style="z-index: 100000" tabindex="-1" data-backdrop="static" data-keyboard="false" id="currencyModal" role="dialog">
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
                                    <label for="curr_" class="col-sm-4 ">Name &nbsp; <span style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="curr_name" id="curr_name" placeholder=" currency name">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="curr_Symbols" class="col-sm-4 ">Symbols &nbsp; <span style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" maxlength="3" name="curr_symbols" id="curr_Symbols" placeholder=" symbols">
                                        <?php echo form_error('curr_Symbols'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="curr_rate" class="col-sm-4 ">Rate &nbsp; <span style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="number" class="form-control" name="curr_rate" id="curr_rate" onblur="vendorAdNwFunc_currAdNew_RateToDecimal()" placeholder=" rate">
                                        <?php echo form_error('rate'); ?>
                                    </div>
                                </div>




                                <div class="form-group">
                                    <label for="desc" class="col-sm-4 ">
                                        Description &nbsp;
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="curr_description" name="curr_description" class="form-control" placeholder="description"></textarea>
                                        <?php echo form_error('curr_description'); ?>
                                        <label for="currDetails" id="currDetails" class="col-sm- ">&nbsp;</label>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-columns">
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-12">
                                        <button type="button" id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy " onclick="saveAddCurrencyPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button" id="btnSaveClass" class="btn btn-success " onclick="saveAddCurrencyPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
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
            <div class="modal fade FrmtermsModal " tabindex="-1" style="z-index: 100000" data-backdrop="static" data-keyboard="false" id="FrmtermsModal" role="dialog">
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
                                    <input type="text" class="form-control" name="txtDisc_prsnt_frm" id="txtDisc_prsnt_frm">
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="txtDisc_paid_frm" class="col-sm-3 ">Discount if paid within&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control col-sm-8" name="txtDisc_paid_frm" id="txtDisc_paid_frm">
                                    <label for="termsDetails_frm" id="termsDetails_frm" class="col-sm- ">&nbsp;</label>
                                </div>
                                <label class="col-sm-3">days</label>

                            </div>
                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSaveterms_frm" name="btnSaveterms_frm" class="btn btn-info oredrBy " onclick="saveTermsPopup_frm('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button" id="btnSaveterms_frm" name="btnSaveterms_frm" class="btn btn-success " onclick="saveTermsPopup_frm('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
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
            <div class="modal fade termsModal " tabindex="-1" style="z-index: 100000" data-backdrop="static" data-keyboard="false" id="termsModal" role="dialog">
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
                                <label for="txtDisc_prsnt" class="col-sm-3 ">Discount Percentage is&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control" name="txtDisc_prsnt" id="txtDisc_prsnt">
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="txtDisc_paid" class="col-sm-3 ">Discount if paid within&nbsp;</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control col-sm-8" name="txtDisc_paid" id="txtDisc_paid">
                                    <label for="termsDetails" id="termsDetails" class="col-sm- ">&nbsp;</label>
                                </div>
                                <label class="col-sm-3">days</label>

                            </div>
                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSaveterms" name="btnSaveterms" class="btn btn-info oredrBy " onclick="saveTermsPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button" id="btnSaveterms" name="btnSaveterms" class="btn btn-success " onclick="saveTermsPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

        <!--</div>-->
        <!--==================================================================================Models====================================-->
        <!--<input type="hidden" value="2"  class="form-control"  name="rowCount" id="rowCount" >-->
        <!--</div>-->
        <!-- </form> -->
        <!--======================model customer List============================-->

        <!--</div>-->
        <script>
        window.onload = $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
        </script>
        <script>
                function allowNumbersOnly(e) {
                    var code = (e.which) ? e.which : e.keyCode;
                    if (code > 31 && (code < 48 || code > 57)) {
                        e.preventDefault();
                    }
                }
                $(document).ready(function(){
                    var cusName = $('#venName').val();
                    document.getElementById("txtcusName").value = cusName;
                });
            </script>

        <script>
            window.onload = function() {
                document.getElementById('rowCount').value = document.getElementById("my_data_table_3inv").rows.length;
                //                    setItemComboWithSpace();
                $('#rowCount').hide();
                <?php if (!empty($cusToInvoice)) { ?>
                    $("#invoice input").prop("readonly", true);
                    $("#invoice textarea").prop("readonly", true);
                    $("#invoice button").attr("onclick", "");
                    $("#invoice button").attr("onblur", "");
                    $("#invoice select option").not(":selected").prop("disabled", true);
                    $(".date-picker").datepicker("remove");

                <?php } ?>
                //                    dasableciescape();
                //                    footerTxtZero();
                //                    rateForDecimal();
                <?php
                if (isset($get_invoice1_header[0]->cusName)) {
                    echo ' loadInvoice("' . $get_invoice1_header[0]->cusName . '");';
                }
                ?>
                getUserOtherDetails2();
                getUserOtherDetails();
            }

            function reset_page() {
                location.reload();
            }

            function addCurrency() {
                if ($("#currency_md_txt :selected").text() == 'Add New') {
                    document.getElementById('currDetails').innerHTML = '';
                    $('#currencyModal').modal('show');
                }
            }

            function vendorAdNwFunc_currAdNew_RateToDecimal() {
                var curRate = document.getElementById("curr_rate").value;
                //                           cdt=accounting.formatMoney(cdt);
                document.getElementById("curr_rate").value = '';
                curRate = accounting.formatNumber(curRate, 2, ",");
                document.getElementById("curr_rate").value = curRate;
                //                            alert(cdt);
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
                                success: function(data) {
                                    //                                alert(data);
                                    if (data == 'TRUE') {
                                        document.getElementById('currDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                        document.getElementById('currDetails').style.color = "Green";
                                        $(".errorMsg").fadeOut(3000);
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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
                                        //                                            document.getElementById("curr_name").value = '';
                                        //                                            document.getElementById("curr_Symbols").value = '';
                                        //                                            document.getElementById("curr_rate").value = '';
                                        //                                            document.getElementById("curr_description").value = '';
                                        document.getElementById("currency_md_txt").value = curr_symbols;
                                        document.getElementById("rate").value = curr_rate;
                                        if (btnType === 'save&Close') {
                                            $('#currencyModal').modal('hide');
                                        }

                                        //                                    var a = document.getElementById("lblErr");
                                        //                                    a.innerHTML = "This Account Name Allready Exist";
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
                    //                        alert('name Requird...');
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
                        success: function(data) {
                            //                                alert(data);
                            var json_value = JSON.parse(data);
                            var Du_date = json_value[0]['S_NetDue'];
                            var dys = parseInt(Du_date); // cact number to int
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
                        success: function(data) {
                            if (data == 'exist') {
                                document.getElementById('termsDetails').innerHTML = '<span class="errorMsg">term  Name Already Exist</span>';
                                document.getElementById('termsDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('termsDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('termsDetails').style.color = "Green";
                                    $(".errorMsg").fadeOut(3000);
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('mod_terms');
                                    var frm_terms1 = document.getElementById('terms');
                                    newOption = document.createElement('option');
                                    //                                            newOption2 = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = terms;
                                    } else {
                                        newOption.innerText = terms;
                                    }


                                    mySelect.appendChild(newOption);
                                    frm_terms1.appendChild(newOption);
                                    document.getElementById("termsModal_form").reset();
                                    //                                        document.getElementById("txtterms").value = '';
                                    document.getElementById("mod_terms").value = terms;
                                    document.getElementById("terms").value = terms;

                                    //                                    addDays(date, dys);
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
                    //                        alert('name Requird...');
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
                        success: function(data) {
                            //                                alert(data);
                            var json_value = JSON.parse(data);
                            var Du_date = json_value[0]['S_NetDue'];
                            var dys = parseInt(Du_date); // cact number to int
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
                        success: function(data) {
                            if (data == 'exist') {
                                document.getElementById('termsDetails_frm').innerHTML = '<span class="errorMsg">term  Name Already Exist</span>';
                                document.getElementById('termsDetails_frm').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('termsDetails_frm').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('termsDetails_frm').style.color = "Green";
                                    $(".errorMsg").fadeOut(3000);
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('terms'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = terms;
                                    } else {
                                        newOption.innerText = terms;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("FrmtermsModal_form").reset();
                                    //                                        document.getElementById("txtterms_frm").value = '';
                                    //                                        document.getElementById("txtNetDu_frm").value = '';
                                    //                                        document.getElementById("txtDisc_prsnt_frm").value = '';
                                    //                                        document.getElementById("txtDisc_paid_frm").value = '';
                                    document.getElementById("terms").value = terms;

                                    var dys = parseInt(txtNetDu);
                                    if (dys == '' || dys <= 0) {

                                    } else {
                                        addDays(date, dys);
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
                //                    document.getElementById('termsDetails').innerHTML = '';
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
                        success: function(data) {
                            if (data == 'exist') {
                                document.getElementById('lbljobNoDetails').innerHTML = '<span class="errorMsg">Job Number Already Exist</span>';
                                document.getElementById('lbljobNoDetails').style.color = "Red";


                            } else {
                                if (data == 'TRUE') {
                                    document.getElementById('lbljobNoDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lbljobNoDetails').style.color = "Green";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('jobNo'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = jobno;
                                    } else {
                                        newOption.innerText = jobno;
                                    }
                                    mySelect.appendChild(newOption);
                                    //                                        document.getElementById("jobNum").value = '';
                                    //                                        document.getElementById("details").value = '';
                                    //                                        document.getElementById("modVenName").value = '';
                                    //                                        document.getElementById("start_dt").value = '';
                                    //                                        document.getElementById("end_dt").value = '';
                                    //                                        document.getElementById("modsite").value = '';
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
                    //                        alert('name Requird...');
                    document.getElementById('lbljobNoDetails').innerHTML = '<span class="errorMsg">First Enter Job Number</span>';
                    document.getElementById('lbljobNoDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);

                }
            }

            function saveOrderByPopup(btnType) {
                var orderBy = document.getElementById("txtoderByName").value; // this is order by textbox value.
                //                    document.getElementById('termsDetails').innerHTML = '';
                if (orderBy != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveOrderByPopup"); ?>",
                        type: 'POST',
                        data: {
                            "orderBy": orderBy,
                        },
                        success: function(data) {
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
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('orderBy'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = orderBy;
                                    } else {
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
                    //                        alert('name Requird...');
                    document.getElementById('lblorderDetails').innerHTML = '<span class="errorMsg">First Enter Name</span>';
                    document.getElementById('lblorderDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }

            function saveShipViaPopup(btnType) {
                    // var shipVia = document.getElementById("txtShipVia").value;// this is order by textbox value.
                    //                    document.getElementById('termsDetails').innerHTML = '';

                    var vehicle_no = document.getElementById("M_vehicle_no").value;
                    var make_model = document.getElementById("M_make_model").value;
                    var engine_no = document.getElementById("M_engine_no").value;
                    var chasis_no = document.getElementById("M_chasis_no").value;
                    var vehicle_color = document.getElementById("M_vehicle_color").value;
                    var year_of_manuf = document.getElementById("M_year_of_manuf").value;

                    var cusName = $('#venName').val();

                    if (cusName == '') {
                        // document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Please Select a Customer</span>';
                        // document.getElementById('lblShipViaDetails').style.color = "Red";
                        // $(".errorMsg").fadeOut(3000);
                            Swal.fire(
                            'Please Select a Customer!',
                            '',
                            'warning'
                            )
                    } else {

                            if (vehicle_no != '') {
                            $.ajax({
                                url: "<?php echo base_url("Purches_requsisition_Control/saveShipViaPopup"); ?>",
                                type: 'POST',
                                data: {
                                    "vehicle_no": vehicle_no,
                                    "make_model": make_model,
                                    "engine_no": engine_no,
                                    "chasis_no": chasis_no,
                                    "vehicle_color": vehicle_color,
                                    "year_of_manuf": year_of_manuf,
                                    "cusName":cusName,
                                },
                                success: function (data) {
                                    if (data == 'exist') {
                                        // document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Ship Name Already Exist</span>';
                                        // document.getElementById('lblShipViaDetails').style.color = "Red";
                                        // $(".errorMsg").fadeOut(3000);
                                        Swal.fire(
                                        'Vehicle No Already Exist!',
                                        '',
                                        'warning'
                                        )

                                    } else {
                                        if (data == 'TRUE') {
                                            // document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                            // document.getElementById('lblShipViaDetails').style.color = "Lime";
                                            // $(".errorMsg").fadeOut(3000);
                                            Swal.fire(
                                            'Successfully Saved!',
                                            '',
                                            'success'
                                            )
                                            //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                            var mySelect = document.getElementById('shipVia'),
                                                newOption = document.createElement('option');

                                            if (typeof newOption.innerText === 'undefined') {
                                                newOption.textContent = vehicle_no;
                                            }
                                            else {
                                                newOption.innerText = vehicle_no;
                                            }
                                            mySelect.appendChild(newOption);
    //                                        document.getElementById("txtShipVia").value = '';
                                            document.getElementById("shipViaModal_form").reset();
                                            document.getElementById("shipVia").value = vehicle_no;
                                            document.getElementById("make_model").value = make_model;
                                            document.getElementById("engine_no").value = engine_no;
                                            document.getElementById("chasis_no").value = chasis_no;
                                            // document.getElementById("vehicle_color").value = vehicle_color;
                                            document.getElementById("year_of_manuf").value = year_of_manuf;
                                            if (btnType === 'save&Close') {
                                                $('#shipViaModal').modal('hide');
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
                            // document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Enter Vehicle No.</span>';
                            // document.getElementById('lblShipViaDetails').style.color = "Red";
                            // $(".errorMsg").fadeOut(3000);
                            Swal.fire(
                            'Enter Vehicle No!',
                            '',
                            'warning'
                            )
                        }
                    }

                }

            function saveByearPopup(btnType) {
                var txByer = document.getElementById("txtByer").value;
                var cdByer = document.getElementById("cdByer").value;
                //// this is txtByer textbox value.
                //                    document.getElementById('termsDetails').innerHTML = '';
                if (txByer != '' && cdByer != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveByearPopup"); ?>",
                        type: 'POST',
                        data: {
                            "txByer": txByer,
                            "cdByer": cdByer
                        },
                        success: function(data) {
                            if (data === 'exist') {
                                alert('Exists!');
                                document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Name or Code Already Exist</span>';
                                document.getElementById('lblByerDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data === 'TRUE') {
                                    document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblByerDetails').style.color = "Lime";
                                    $(".errorMsg").fadeOut(3000);
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('byer'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = txByer;
                                    } else {
                                        newOption.innerText = txByer;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("ByerModal_form").reset();
                                    //                                        document.getElementById("txtByer").value = '';
                                    document.getElementById("byer").value = txByer;
                                    if (btnType === 'save&Close') {
                                        $('#ByerModal').modal('hide');
                                    }

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {
                                    document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblByerDetails').style.color = "Red";
                                    $(".errorMsg").fadeOut(3000);
                                }

                            }
                            return;
                        }
                    });
                } else if (txByer === '' && cdByer != '') {
                    document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Enter Name</span>';
                    document.getElementById('lblByerDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                } else if (txByer != '' && cdByer === '') {
                    document.getElementById('lblByerDetails1').innerHTML = '<span class="errorMsg">Enter Code</span>';
                    document.getElementById('lblByerDetails1').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                } else {
                    //                        alert('name Requird...');
                    document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Enter Name</span>';
                    document.getElementById('lblByerDetails').style.color = "Red";
                    document.getElementById('lblByerDetails1').innerHTML = '<span class="errorMsg">Enter Code</span>';
                    document.getElementById('lblByerDetails1').style.color = "Red";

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
                        success: function(data) {
                            if (data == 'exist4') {
                                //                                    document.getElementById('lblTaxCodeDetails').innerHTML = '<span class="errorMsg">Rate Value Already Exist</span>';
                                //                                    document.getElementById('lblTaxCodeDetails').style.color = "Red";
                                //                                    $(".errorMsg").fadeOut(3000);

                            } else {
                                if (data == 'TRUE') {

                                    document.getElementById('lblTaxCodeDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblTaxCodeDetails').style.color = "Lime";
                                    $(".errorMsg").fadeOut(3000);
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    if (txCode == 'NBT') {
                                        var mySelect = document.getElementById('nbt'),
                                            newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined') {
                                            newOption.textContent = txtrate;
                                        } else {
                                            newOption.innerText = txtrate;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("taxCodeModal_form").reset();
                                        //                                            document.getElementById("modtxCode").value = '';
                                        //                                            document.getElementById("txtrate").value = '';
                                        //                                            document.getElementById("taxDesc").value = '';
                                        document.getElementById("nbt").value = txtrate;
                                        //                                            document.getElementById("vat").value = '';
                                    } else {
                                        var mySelect = document.getElementById('vat'),
                                            newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined') {
                                            newOption.textContent = txtrate;
                                        } else {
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
                    document.getElementById('lblTaxCodeDetails').innerHTML = '<span class="errorMsg">First Define rate.</span>';
                    document.getElementById('lblTaxCodeDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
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

            function saveCheakByPopup(btnType) {
                var txtCheckBy = document.getElementById("txtCheckBy").value; // this is txtByer textbox value.
                //                    document.getElementById('termsDetails').innerHTML = '';
                if (txtCheckBy != '') {
                    $.ajax({
                        url: "<?php echo base_url("Purches_requsisition_Control/saveCheakByPopup"); ?>",
                        type: 'POST',
                        data: {
                            "txtCheckBy": txtCheckBy,
                        },
                        success: function(data) {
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
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('chackedBy'),
                                        newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined') {
                                        newOption.textContent = txtCheckBy;
                                    } else {
                                        newOption.innerText = txtCheckBy;
                                    }
                                    mySelect.appendChild(newOption);
                                    //                                        document.getElementById("txtCheckBy").value = '';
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
                    //                        alert('name Requird...');
                    document.getElementById('lblCheckByDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                    document.getElementById('lblCheckByDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                }
            }
            var status = '';

            function isVenderExist() {

                var customer = document.getElementById("customer_mod_txt").value;
                //                            alert(customer);
                if (customer != '') {
                    $.ajax({
                        url: "<?php echo base_url("Customer_List_Control/isCustomerExist"); ?>",
                        type: 'POST',
                        data: {
                            "customer": customer,
                        },
                        success: function(data) {
                            if (data == 'exist') {
                                document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Vender already Exist Plsase Enter Another Name</span>';
                                document.getElementById('lblVenderListDetails').style.color = "Red";
                                //                                    alert('Vender already Exist Plsase Enter Another Name');
                                $(".errorMsg").fadeOut(3000);
                                status = 'exist';
                            } else {
                                setCompanyName();
                            }
                            return;
                        }
                    });
                }
                //                            alert('please Enter Customer');
            }

            function setCompanyName() {
                var name = document.getElementById('customer_mod_txt').value;
                document.getElementById('companyName_md_txt').value = '';
                document.getElementById('companyName_md_txt').value = name;
            }
            var emailValid = '';

            function checkEmail() {

                var email = document.getElementById('Email_md_txt').value;
                //                    alert(email.value);

                var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;

                if (!filter.test(email)) {
                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter valid email</span>';
                    document.getElementById('lblVenderListDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);

                    //                        alert('Please provide a valid email address');
                    email.focus;
                    emailValid = 'not_valid';
                } else {
                    emailValid = 'valid';
                }
            }

            function dasableciescape() {
                $(".cols").collapsible({
                    disabled: true
                });
            }

            function checkEmptyFielss() {

                var tableSize = $('#my_data_table_3inv tbody tr').length;
                for (var i = 0; i < tableSize; i++) {

                    // calcAmount(i);
                }

                var cusCreditLimit = $('#txtcusCreditLimit').val();
                cusCreditLimit = parseFloat(cusCreditLimit.replace(/[^0-9-.]/g, ''));



                var cusBalanceAmount = $('#txtcusBalance').val();
                cusBalanceAmount = parseFloat(cusBalanceAmount.replace(/[^0-9-.]/g, ''));

                var invTotalAmt = $('#txtTot').val();
                invTotalAmt = parseFloat(invTotalAmt.replace(/[^0-9-.]/g, ''));

                // alert(cusCreditLimit+" "+invTotalAmt+" "+cusBalanceAmount);

                if (cusCreditLimit != 0 && cusCreditLimit != '' && cusCreditLimit != null) {
                    if (invTotalAmt>cusBalanceAmount) {
                        $('#CreditAgingModal').modal('show');
                        return false;
                    }
                }

                var CrLimitTot = 0;
                CrLimitTot = document.getElementById("txtTot").value;
                //                    alert(CrLimitTot);
                CrLimitTot = parseFloat(CrLimitTot.replace(/[^0-9-.]/g, ''));

                //                    alert(CrLimitTot+customerBalance);
                //                    alert(crLimit);

                nowTot = parseFloat(nowTot.replace(/[^0-9-.]/g, ''));
                if (crLimit > 0) {
                    if (((CrLimitTot - nowTot) + customerBalance) > crLimit) {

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

                var tableSize = $('#my_data_table_3inv tbody tr').length;
                for (var i = 0; i < tableSize; i++) {
                    var objDDl = document.getElementById('itemCode_se' + i);
                    var site = document.getElementById('site_se' + i);
                    var clz = $("#class :selected").text();
                    var footerSite = $("#site :selected").text();
                    if (objDDl.options[objDDl.selectedIndex].value != "") {


                        <?php
                        if ($this->serialTracking) { ?>
                            var serialized = document.getElementById('serialized_' + i).value;
                            var serialList = document.getElementById('serial_list' + i).value;

                            if (serialized == "1" && serialList == "") {
                                alert("Please select serial number for item " + objDDl.options[objDDl.selectedIndex].value);
                                return false;
                            }


                        <?php } ?>

                        var qtyy = $("#qty_txt" + i).val();

                        if (qtyy == "") {
                            alert("Quantity empty for item " + objDDl.options[objDDl.selectedIndex].value);
                            return false;
                        }

                        if (clz != '') {
                            // document.getElementById('class_se' + i).value = clz;
                        }
                        if (footerSite != '') {
                            //document.getElementById('site_se' + i).value = footerSite;

                        }

                        if (site.options[site.selectedIndex].value == "") {
                            //                                alert('Please Select Site');
                            //                                return false;
                            //                                status = 'false';
                            status = 'true';
                        } else {

                            status = 'true';
                        }
                    } else {
                        continue;
                    }
                }
                if (status == 'true') {
                    //                        alert('insert data');
                } else {
                    alert('Add at least one item to save');
                    return false;
                }
                // if(document.getElementById("site").value==""){
                //    alert('Please select the site');
                //   return false;
                // }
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

            function addNewByear() {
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

                var tableSize = $('#my_data_table_3inv tbody tr').length;
                var site = $("#site :selected").text();
                //                            alert(tableSize);


                for (var i = 0; i < tableSize; i++) {
                    var items = document.getElementById('itemCode_se' + i).value;
                    //                        alert(objDDl);

                    var old_site = document.getElementById('site_se' + i).value;
                    if (items != "" && old_site == "") {
                        document.getElementById('site_se' + i).value = site;
                        getOnHand(i);
                    } else {
                        continue;
                    }

                }
                //                alert(tableSize);
                //----------------------------------------------------------------------------------

            }

            function addShipVia() {
                if ($("#shipVia :selected").text() === 'Add New') {
                    document.getElementById('lblShipViaDetails').innerHTML = '';
                    $('#shipViaModal').modal('show');
                }
                getVehicleOtherDetails();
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
                    $('#venderModal').modal('show');
                }
                getUserOtherDetails();
                rateForDecimal();
            }

            function getCurrencyRate(currency) {
                $.ajax({
                    url: '<?php echo base_url("Invoice_control/getSelectedCurrencyToRate"); ?>',
                    type: 'POST',
                    data: {
                        "currency": currency,
                    },
                    success: function(data) {
                        var json_value = JSON.parse(data);

                        var rate = json_value[0]['rate'];
                        rate = accounting.formatNumber(rate, 2, ",");
                        document.getElementById('rate').value = rate;
                        //                            document.getElementById('terms').value = json_value[0][0]['terms'];
                    }
                });

            }
            var crLimit = 0;

            function getUserOtherDetails() {
                var date = document.getElementById("date").value;
                if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                    var user = document.getElementById('venName').value;
                    document.getElementById("txtcusName").value = user;
                    //                    var currncy= document.getElementById('currency').value;
                    //                    $currncy = $this->input->post('currncy');
                    //                    alert(user);
                    $.ajax({
                        url: '<?php echo base_url("Invoice_control/getVenderOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "user": user,
                            //                            "currncy":currncy,
                        },
                        success: function(data) {
                            var json_value = JSON.parse(data);
                            //                            alert(json_value[2][0]);
                            // document.getElementById('address').value = json_value[0][0]['address'];
                            // document.getElementById('deliverDestination').value = json_value[0][0]['shipAddress'];
                            document.getElementById('currency').value = json_value[0][0]['carancy'];
                            document.getElementById('rate').value = accounting.formatNumber(json_value[0][0]['rate'], 2, ",");
                            document.getElementById("customerbalanz2").innerHTML = accounting.formatNumber(json_value[0][0]['CreditLimit'], 2, ",");
                            crLimit = json_value[0][0]['CreditLimit'];
                            crLimit = parseFloat(crLimit.replace(/[^0-9-.]/g, ''));
                            // document.getElementById('terms').value = json_value[0][0]['terms'];
                            // document.getElementById('byer').value = json_value[0][0]['rep'];
                            crLimit = json_value[0][0]['CreditLimit'];
                            // $("#attent").val(json_value[0][0]['contact']);
                            var txtNetDu = json_value[0][0]['due'];
                            var dys = parseInt(txtNetDu);
                            if (dys == '' || dys <= 0) {

                            } else {
                                addDays(date, dys);
                            }
                            document.getElementById("customerbalanz").innerHTML = accounting.formatNumber(0, 2, ",");
                            loadInvoice(user);
                            loadCusInvoiceBalanceDetails(user,crLimit);
                            refreshAllSelect();
                        }
                    });
                    //                    getRate();
                }
            }

            function getVehicleOtherDetails() {
                var date = document.getElementById("date").value;
                if ($("#shipVia :selected").text() !== 'Add New' && $("#shipVia :selected").text() !== '') {
                    var shipVia = document.getElementById('shipVia').value;
                    // console.log(shipVia);
                    //   var currncy= document.getElementById('currency').value;
                    //   $currncy = $this->input->post('currncy');
                    //   alert(user);
                    $.ajax({
                        url: '<?php echo base_url("customer_controll/Job_order_controll/getVehicleOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "shipVia": shipVia,
                        //  "currncy":currncy,
                        },
                        success: function (data) {
                            //
                            var json_value = JSON.parse(data);
                                // console.log(json_value);
                            $('#make_model').val(json_value[0]['make_model']);
                            $('#engine_no').val(json_value[0]['engine_no']);
                            $('#chasis_no').val(json_value[0]['chasis_no']);
                            $('#vehicle_color').val(json_value[0]['vehicle_color']);
                            $('#year_of_manuf').val(json_value[0]['year_of_manuf']);
                            // document.getElementById('make_model').value = json_value[0]['make_model'];
                            // document.getElementById('engine_no').value = json_value[0]['engine_no'];

                            // $("#attent").val(json_value[0][0]['contact']);
                            // var txtNetDu = json_value[0][0]['due'];
                            // var dys = parseInt(txtNetDu);
                            // if (dys == '' || dys <= 0) {

                            // } else {
                            //     addDays(date, dys);
                            // }

                            refreshAllSelect();
                        }
                    });
            //                    getRate();
                }
            }

            function getUserOtherDetails2() {
                var date = document.getElementById("date").value;
                if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                    var user = document.getElementById('venName').value;
                    $.ajax({
                        url: '<?php echo base_url("Invoice_control/getVenderOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "user": user,
                        },
                        success: function(data) {
                            var json_value = JSON.parse(data);
                            document.getElementById("customerbalanz2").innerHTML = accounting.formatNumber(json_value[0][0]['CreditLimit'], 2, ",");
                            crLimit = json_value[0][0]['CreditLimit'];

                        }
                    });
                }
            }

            function addNewClass() {
                if ($("#class :selected").text() == 'Add New') {
                    document.getElementById('lblClassDetails').innerHTML = '';
                    $('#ClassModal').modal('show');
                }
                var tableSize = $('#my_data_table_3inv tbody tr').length;
                var clz = $("#class :selected").text();
                //                            alert(tableSize);


                for (var i = 0; i < tableSize; i++) {
                    var items = document.getElementById('itemCode_se' + i).value;
                    //                        alert(objDDl);

                    if (items != "" && document.getElementById('class_se' + i).value == '') {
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
                    success: function(data) {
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
                        //                                    $(".items" + no).html(str);
                    }
                });
            }

            function updateAllonHand() {

                var tableSize = $('#my_data_table_3inv tbody tr').length;
                //                    alert(tableSize);
                for ($i = 0; $i < tableSize; $i++) {


                    getOnHand($i);
                }

            }

            function getDataTblOtherDetails(no) {
                //                    alert(no);
                var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                var venName = document.getElementById('venName').value;
                if (cmbSelectVal != '') {
                    $.ajax({
                        url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "cmbSelectVal": cmbSelectVal,
                            "cusName": venName
                        },
                        success: function(data) {
                            var json_value = JSON.parse(data);
                            document.getElementById('rate_txt' + no).value = json_value[0]['tax_rate'];
                            document.getElementById('class_se' + no).value = json_value[0]['class'];
                            document.getElementById('site_se' + no).value = json_value[0]['site'];
                            document.getElementById('qty_txt' + no).value = 1;
                            document.getElementById('desc_td' + no).value = json_value[0]['salesDescription'];
                            //                            document.getElementById('onHand_input' + no).value = json_value[0]['onHand'];
                            //
                            //                             document.getElementById('qty_txt' + no).max = json_value[0]['onHand'];
                            document.getElementById('qty_txt' + no).max = 0;
                            document.getElementById('discount_td' + no).value = json_value[0]['discount'];
                            //                            alert(json_value[0]['percost']);
                            document.getElementById('unit_se' + no).value = json_value[0]['unitOfMesher'];
                            document.getElementById('itm_orderpoint_txt' + no).value = json_value[0]['inventaryLable'];
                            document.getElementById('rate_txt' + no).value = accounting.formatNumber(json_value[0]['salesPrice'], 2, ",");
                            document.getElementById('itm_type_txt' + no).value = json_value[0]['itemType'];
                            <?php
                            if ($this->serialTracking) { ?>
                                document.getElementById('serialized_' + no).value = json_value[0]['serialized'];
                            <?php } ?>
                            //                            document.getElementById('rate_txt'+ no).value = accounting.formatNumber(json_value[0]['percost'], 2, ",");
                            //                            tblFooterDetails();
                            getOnHand(no);
                            calcAmount(no);
                            addNewClass();
                            addNewSite();
                            $(".selectize").select2();
                            refreshAllSelect();


                        }
                    });
                    return;
                } else {
                    document.getElementById('rate_txt' + no).value = '';
                    document.getElementById('class_se' + no).value = '';
                    document.getElementById('site_se' + no).value = '';
                    document.getElementById('qty_txt' + no).value = '';
                    document.getElementById('desc_td' + no).value = '';
                    document.getElementById('discount_td' + no).value = '';
                    document.getElementById('discountRate_txt' + no).value = '';
                    <?php
                    if ($this->serialTracking) { ?>
                        document.getElementById('serialized_' + no).value = '';
                    <?php } ?>
                    document.getElementById('amount_txt' + no).value = '';
                    document.getElementById('totAmout_td' + no).value = '';
                    //                            alert(json_value[0]['percost']);
                    document.getElementById('rate_txt' + no).value = '';
                    document.getElementById('unit_se' + no).value = '';
                    $(".selectize").select2();
                    refreshAllSelect();
                }
            }


            function getOnHand(no) {


                var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                var site = document.getElementById('site_se' + no).value;
                $.ajax({
                    url: '<?php echo base_url("Get_item_data/getOnHandSite"); ?>?id=' + cmbSelectVal + '&site=' + site,
                    type: 'GET',
                    success: function(data) {
                        document.getElementById('onHand_input' + no).value = data;
                        if (document.getElementById('itm_type_txt' + no).value == "Service" || document.getElementById('itm_type_txt' + no).value == "Non-Inventory Part") {
                            document.getElementById('qty_txt' + no).max = false;
                        } else {
                            document.getElementById('qty_txt' + no).max = data;
                        }
                        set_custom_validation(no);

                    }
                });
            }
            var qty;

            function calcAmount(no) {

                //alert(no);
                var qty = $('#qty_txt' + no).val();
                qty = parseFloat(qty.replace(/[^0-9-.]/g, ''));

                var rate = $('#rate_txt' + no).val();
                rate = parseFloat(rate.replace(/[^0-9-.]/g, ''));


                var res = qty * rate;
                //                    res = parseFloat(res).toFixed(2);
                //                    $('#amount_txt' + no).val(res);
                document.getElementById('amount_txt' + no).value = accounting.formatNumber(res, 2, ",")
                //                    dataTBLsetDecimal_amount(no);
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
                amo = parseFloat(amo.replace(/[^0-9-.]/g, ''));
                qty = $('#qty_txt' + no).val();
                qty = parseFloat(qty.replace(/[^0-9-.]/g, ''));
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
                var tableSize = $('#my_data_table_3inv tbody tr').length;
                //                    alert(tableSize);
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
                document.getElementById('discount').value = 0;
                $('#discount').val(discount.toLocaleString('en-US', {
                    minimumFractionDigits: 2
                }));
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
                disRate = parseFloat(disRate.replace(/[^0-9-.]/g, ''));
                var prsentage = disRate / 100;
                //                    alert(prsentage);
                var res = amount * prsentage;
                document.getElementById('discount_td' + no).value = accounting.formatNumber(res, 2, ",");
                calcTotol(no);
                footerTotAmount();
                footerDiscount();
                calculate_footer_Discount_underPercentage();
                calculateNbt();
                calculateVat();
            }

            function calcTotol(no) {

                var amount = $('#amount_txt' + no).val(); //amount_txt1
                //alert(amount);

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
                //alert(res);
                document.getElementById('totAmout_td' + no).value = accounting.formatNumber(res, 2, ",");


            }

            function footerTotAmount() {
                var total = 0;
                var tableSize = $('#my_data_table_3inv tbody tr').length;
                //                    alert(tableSize);
                for ($i = 0; $i < tableSize; $i++) {
                    var totAmout = document.getElementById('totAmout_td' + $i).value;
                    if (totAmout != '') {
                        total += parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                    } else {
                        continue;
                    }
                }
                $('#totAmount').val(accounting.formatNumber(total, 2, ","));
                calculate_footer_Discount_underPercentage();
                calculateNbt();
                calculateVat();

                //                    $('#subTot').val(accounting.formatNumber(total, 2, ","));
                //                    $('#txtTot').val(accounting.formatNumber(total, 2, ","));
            }

            //                var totAmo=$('#totAmount').text();
            function calculateNbt() {
                //                    var totAmo = document.getElementById('totAmount').value;
                var totAmo = document.getElementById('footer_Discount_Subtotal').value;
                //                    alert(totAmo);
                var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));
                var nbtPrsent = $('#nbt').val();
                var prsrntage = nbtPrsent / 100;
                var nbt = tot * prsrntage;
                nbt = RoundNum(nbt, 2);

                $('#txtNbt').val(accounting.formatNumber(nbt, 2, ","));
                $('#nbtTotal').val(accounting.formatNumber(nbt, 2, ","));
                var subTot = nbt + tot;
                $('#subTot').val(accounting.formatNumber(subTot, 2, ","));
                //                    $('#subTot').val(subTot.toFixed(2));
                calculateVat();
                addNewNBT();
            }

            function calculateVat() {
                var subtot = document.getElementById('subTot').value;
                var tot = parseFloat(subtot.replace(/[^0-9-.]/g, ''));
                //                    alert(tot);
                var vatPrsent = $('#vat').val();
                var prsrntage = vatPrsent / 100;
                var vat = tot * prsrntage;
                vat = RoundNum(vat, 2);
                $('#txtVat').val(accounting.formatNumber(vat, 2, ","));
                $('#vatAmount').val(accounting.formatNumber(vat, 2, ","));
                var vatTot = vat + tot;
                $('#txtTot').val(accounting.formatNumber(vatTot, 2, ","));
                addNewVAT();
            }




            //var item_row = 2;

            $('#addLines').click(function() {

                var item_row = document.getElementById("my_data_table_3inv").rows.length;
                item_row--;
                $('#tblRowCounting1').html(item_row);
                $('#tblRowCounting2').html(item_row);

                //                    alert(item_row);
                var table = document.getElementById("my_data_table_3inv");
                var row = table.insertRow(item_row);
                $("#my_data_table_3inv tbody").append(row);
                //                    row.setAttribute("class", "gradeX", 0);
                var cell1 = row.insertCell(0);
                var cell2 = row.insertCell(1);
                cell2.id = 'desc_t' + (item_row - 1);
                var cell3 = row.insertCell(2);
                var cell4 = row.insertCell(3);
                var cell5 = row.insertCell(4);
                var cell6 = row.insertCell(5);
                var cell7 = row.insertCell(6);
                cell7.id = 'discount_t' + (item_row - 1);
                var cell8 = row.insertCell(7);
                cell8.id = 'totAmout_t' + (item_row - 1);
                var cell9 = row.insertCell(8);
                var cell10 = row.insertCell(9);
                var cell11 = row.insertCell(10);
                var cell12 = row.insertCell(11);
                var cell13 = row.insertCell(12);
                var cell14 = row.insertCell(13);
                var cell15 = row.insertCell(14);

                cell10.hidden = true;
                cell14.hidden = true;
                cell15.hidden = true;

                // cell6.hidden = true;
                // cell7.hidden = true;
                // cell8.hidden = true;

                // cell3.hidden = true;
                // cell10.hidden = true;
                // cell11.hidden = true;
                // cell12.hidden = true;

                //cell14.hidden   =   true;
                <?php if ($this->serialTracking) { ?>
                    var cell16 = row.insertCell(15);
                <?php } ?>

                cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='itemCode_se" + (item_row - 1) + "'   style='width:100%;height:30px;'  onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><option value=''>Advance Search</option><?php
                                                                                                                                                                                                                                                                                                                                    $item = $itemCmbData['rowCount'];
                                                                                                                                                                                                                                                                                                                                    for ($j = 0; $j < $item; $j++) {
                                                                                                                                                                                                                                                                                                                                        if ($itemCmbData[$j]['blacklisted'] == '0') {
                                                                                                                                                                                                                                                                                                                                    ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP }
                                                                                                                                                                                                                                                                                                                                                                                                                                        } ?> </select>"; //onfocus='setItem(" + (item_row - 1) + ")'
                cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='width:100%;height:30px;font-size: 9'  ></textarea>";
                cell3.innerHTML = "<input type='text' readonly='' name='onHand_input" + (item_row - 1) + "' class='form-control-sm ab ' id='onHand_input" + (item_row - 1) + "'  style='width:100%;height:30px;text-align:center' onchange='footerTotAmount(" + (item_row - 1) + ");'/> ";
                cell4.innerHTML = "<input type='number' min='0.1' step='0.01'  class='form-control-sm' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: center;'  oninvalid='set_custom_validation(" + (item_row - 1) + ");' onchange='set_custom_validation(" + (item_row - 1) + ");calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")' >";
                cell5.innerHTML = "<input type='text' min='0' step='0.01' class='form-control-sm' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onblur='setThousondSelaratorsForGridFeild(\"rate_txt" + (item_row - 1) + "\")' onchange='calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                cell6.innerHTML = "<input type='text' class='form-control-sm ' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onblur='setThousondSelaratorsForGridFeild(" + (item_row - 1) + ")' onchange='calcRate(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                cell7.innerHTML = "<input type='text' min='0' step='0.01'  class='form-control-sm ' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: center;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
                cell8.innerHTML = "<input type='text' class='form-control-sm ' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onblur ='discountTo_calcTotal(" + (item_row - 1) + ")' > ";
                cell9.innerHTML = "<input type='text' class='form-control-sm' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' readonly>";
                cell10.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab selectize ' id='class_se" + (item_row - 1) + "'  style='width:100%;height:30px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                cell11.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab ' id='site_se" + (item_row - 1) + "'  style='width:100%;height:30px;' onchange='getOnHand(" + (item_row - 1) + ");' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control-sm ab ' id='unit_se" + (item_row - 1) + "'  style='width:100%;height:30px;' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
                //                    cell12.innerHTML = "<input  type='text' readonly='' name='unit_se" + (item_row - 1) + "' class='form-control-sm ab' id='unit_se" + (item_row - 1) + "'  style='width: 50px;height:26px;' />";

                cell13.innerHTML = "<td class='text-blue text-center'> <button class='btn-grid-delete' type='button'onclick='deleteTableRow(" + (item_row - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                cell14.innerHTML = ' <input type="hidden" readonly="" name="itm_type_txt' + (item_row - 1) + '" class="form-control-sm ab" id="itm_type_txt' + (item_row - 1) + '"  style="width:100%;height:30px;" /> </td>';
                cell15.innerHTML = "<input type='text'  class='form-control-sm hide' name='itm_orderpoint_txt" + (item_row - 1) + "' id='itm_orderpoint_txt" + (item_row - 1) + "' style='width:100%;height:30px;text-align: right;' >";

                <?php if ($this->serialTracking) { ?>
                    cell16.innerHTML = '<button onclick="selectSerial(' + (item_row - 1) + ');" type="button" name="serial_add' + (item_row - 1) + '"  id="serial_add' + (item_row - 1) + '" class="btn btn-info btn-flat btn-sm"><i class="fa fa-plus"></i></button> <input type="hidden" name="serial_list' + (item_row - 1) + '" id="serial_list' + (item_row - 1) + '" /><input type="hidden" name="serialized_' + (item_row - 1) + '" id="serialized_' + (item_row - 1) + '" />';
                <?php } ?>
                item_row++;
                cell13.className = 'text-blue text-center';
                $('#rowCount').val(item_row);
                document.getElementById('rowCount').value = item_row;
                $('.selectize').select2();
            });
            $('.selectize').select2();

            function refreshPage() {
                window.parent.location = window.parent.location.href;
            }

            function deleteTableRow(num) {
                //                            alert(num);
                //                    if (num < 3) {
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
                <?php if ($this->serialTracking) { ?>
                    $("#serial_list" + num).val('');
                    $("#serialized_" + num).val('');
                <?php } ?>

                tblFooterDetails();
                footerTotAmount();
                calculateNbt();
                footerDiscount();
                $(".selectize").select2();
                refreshAllSelect();

                //                            calcAmount(no);


                //                    } else {
                //                        document.getElementById("my_data_table_3").deleteRow(+num);
                //                        item_row--;
                //                        $('#rowCount').val(item_row);
                //                        tblFooterDetails();
                //                        footerTotAmount();
                ////                            calcAmount(no);
                //                    }
            }

            function tblFooterDetails() {
                var qty = 0;
                var amount = 0;
                var v2 = 0;
                var tableSize = $('#my_data_table_3inv tbody tr').length;
                for (var i = 0; i < tableSize; i++) {
                    if ($('#itemCode_se' + i).val() == '' || $('#itemCode_se' + i).val() == null) {
                        continue;
                    } else {
                        var val1 = $('#qty_txt' + i).val();
                        var amount1 = $('#amount_txt' + i).val();
                        //                            amount1.replace(/[^0-9-.]/g, '');
                        amount += parseFloat(amount1.replace(/[^0-9-.]/g, ''));
                        qty += parseFloat(val1);

                    }
                }
                //                    alert(qty);
                $('#qty').val(qty);

                $('#amount').val(amount.toLocaleString('en-US', {
                    minimumFractionDigits: 2
                })); // this amount is rata table total amount text box is amount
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
                //                    var rate = document.getElementById('rate_txt'+no).value
                //                     document.getElementById("rate_txt"+no).value = '';
                //                      rate = accounting.formatNumber(rate, 2, ",");
                //                      document.getElementById("rate_txt"+no).value = rate;

            }

            function totalNBT() {

                var nbtTot = document.getElementById('txtNbt').value;
                //                    alert(nbtTot);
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
            //                    var formDate = document.getElementById("date").value;
            //                    var dt = new Date();
            //                    dt.setDate(dt.getDate() + 5);
            //                    alert(dt);
            //                }
            function addDays(date, days) {
                if (isNaN(days)) {
                    days = 0;
                }
                //                    alert(date);
                //                    alert(days+'days');

                var result = new Date(date);
                //                    alert(result);
                result.setDate(result.getDate() + days);
                //                    alert(result);



                var month = result.getMonth();
                month = month + 1;
                var day = result.getDate();
                var year = result.getFullYear();
                //                    alert( year+'-'+month+'-'+day );

                //                    var dueDate = year+'-'+month+'-'+day;
                document.getElementById('duedate').value = '';
                document.getElementById('duedate').value = year + '-' + month + '-' + day;
            }

            function convertDecimalPoint() {
                var cdt = document.getElementById("crid_lim").value;
                //                           cdt=accounting.formatMoney(cdt);
                document.getElementById("crid_lim").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("crid_lim").value = cdt;
                //                            alert(cdt);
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
                footerDiscount();
                calcTotol(no);
                footerTotAmount();
            }

            function transferPurchaseRequisition() {
                $transFerTo = $("#transFerTo").val();
                //                    alert($transFerTo);
                if ($transFerTo !== '') {
                    if ($transFerTo == 'po') {
                        $("#Purches_requsisition").submit();

                    }

                }
            }

            function setThousondSelaratorsForGridFeild(position) {
                //                    var textVal = document.getElementById(position).value;// $(position).val();
                //                    textVal = accounting.formatNumber(textVal, 2, ",");
                //                    alert(textVal);
                //                    document.getElementById(position).value = '';
                //                    document.getElementById(position).value = textVal;


                //                    $(position).val();
                //                    alert(position);
                //                    var amount = document.getElementById('amount_txt' + no).value;
                //                    document.getElementById("amount_txt" + no).value = '';
                //                    amount = accounting.formatNumber(amount, 2, ",");
                //                    document.getElementById("amount_txt" + no).value = amount;
                //
                var amount = document.getElementById(position).value;
                amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                //                    alert(position);
                amount = parseFloat(amount);
                document.getElementById(position).value = '';
                amount = accounting.formatNumber(amount, 2, ",");
                //                    alert(amount);
                document.getElementById(position).value = amount;


            }
        </script>


        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->


    </section><!-- /.content -->

</div>
<!--/.content-wrapper-->


<script>
    var customerBalance = 0;

    function loadInvoice(user) {
        customerBalance = 0;

        $("#my_data_table_CuustomerPayment tbody tr").remove();
        var cusID = $('#cusID').val();

        $.ajax({
            url: '<?php echo base_url("customer_controll/Customer_payment_control/getInvoiceAccordingToCustomer"); ?>',
            type: 'POST',
            data: {
                "user": user,
                "cusID": cusID,
            },
            success: function(data) {
                if (data != '') {

                    $("#my_data_table_CuustomerPayment tbody tr").remove();
                    if (data === 'does_Not_Have_Data') {
                        $("#my_data_table_CuustomerPayment tbody tr").remove();
                    } else {
                        var json_value = JSON.parse(data);
                        var arrLength = json_value.length;
                        var rowNum = 0;
                        if (json_value != "undefined" && json_value != null && json_value.length > 0) {
                            for (var p = 0; p < arrLength; p++) {
                                //                                            console.log(json_value);
                                if (json_value[p]['customer_Payment'][0] != null && json_value[p]['customer_Payment'][0] != '' && json_value[p]['customer_Payment'][0] != "undefined") {

                                    if (
                                        json_value[p]['customer_Payment'][0]['Amount'] == null ||
                                        json_value[p]['customer_Payment'][0]['Amount'] == '' ||
                                        json_value[p]['customer_Payment'][0]['Amount'] == 0 ||
                                        json_value[p]['customer_Payment'][0]['Due'] == null ||
                                        json_value[p]['customer_Payment'][0]['Due'] == '' ||
                                        json_value[p]['customer_Payment'][0]['Due'] == 0
                                    ) {
                                        continue;
                                    } else {
                                        customerBalance += parseFloat(json_value[p]['customer_Payment'][0]['Due']);
                                        rowNum++;
                                    }
                                } else {
                                    continue;
                                }
                            }
                        } else {}
                    }

                }
                get_avail_balance(user);
            }
        });
    }


    // -------By Prakash--------------------------------
    var subTotal = 0;
    function loadCusInvoiceBalanceDetails(user,crLimit){
        var today = $('#date').val();
        $.ajax({
            url: '<?php echo base_url("Invoice_control/getCusCreditAgingDetails"); ?>',
            type: 'POST',
            data: {
                "customer": user,
                "nopd":"1",
            },
            success: function(data) {
                var json_value = JSON.parse(data);
                var due_date;
                var baseAmount;
                var cusBalAmt = 0;
                console.log(json_value);
                // totalAmount = 0;
                if (json_value != '') {
                    for (var j = 0; j < json_value.length; j++) {
                        // if (json_value[j]['type'] == 'Invoice') {
                            // console.log(json_value[j]['type']);
                            if (json_value[j]['debit'] != '0') {
                                baseAmount = json_value[j]['debit'];
                            }else{
                                baseAmount = json_value[j]['credit']* -1;
                            }

                            subTotal+=parseFloat(baseAmount);

                            if (baseAmount != '0') {
                                if (json_value[j]['due_date'] == '') {
                                    due_date = json_value[j]['date'];
                                }else{
                                    due_date = json_value[j]['due_date'];
                                }

                                var start = new Date(due_date);
                                var end = new Date(today);

                                // end - start returns difference in milliseconds
                                var diff = new Date(end - start);

                                // get days
                                var days = diff/1000/60/60/24;
                                if (days < 0) {
                                    days = '0';
                                }

                            }

                        // }
                    }


                    crLimit = parseFloat(crLimit.replace(/[^0-9-.]/g, ''));

                    var invTotAmount = $('#txtTot').val();
                    invTotAmount = parseFloat(invTotAmount.replace(/[^0-9-.]/g, ''));



                    if (crLimit != '0' && crLimit != '' && crLimit != null) {
                        cusBalAmt = (crLimit)-(subTotal)+invTotAmount;
                    } else {
                        cusBalAmt = 0;
                    }

                    $('#txtcusCreditLimit').val(crLimit);
                    $('#txtcusBalance').val(cusBalAmt);

                    console.log(crLimit+'-'+subTotal+'-'+invTotAmount+'-'+cusBalAmt+'-'+subTotal);

                    // if (creditAging != '' && creditAging != null && creditAging != 0) {
                    //     if (days > creditAging) {
                    //         $('#CreditAgingModal').modal({
                    //             backdrop: 'static',
                    //             keyboard: false
                    //         });
                    //         $('#CreditAgingModal').modal('show');

                    //     }
                    // }
                }else{
                    // alert('empty');
                    console.log('empty');
                }

            }
        });
    }


    function get_avail_balance(user) {
        var totalAmount = 0;
        $.ajax({
            url: '<?php echo base_url("customer_controll/Customer_payment_control/get_available_balance"); ?>',
            type: 'POST',
            data: {
                "user": user,
            },
            success: function(data) {

                if (data == 'available_balanceEmpty') {} else {
                    var json_value = JSON.parse(data);
                    totalAmount = 0;
                    for (var j = 0; j < json_value.length; j++) {
                        totalAmount += parseFloat(json_value[j]['Total_Amount']);
                    }
                    totalAmount = 0;
                    for (var j = 0; j < json_value.length; j++) {
                        totalAmount += parseFloat(json_value[j]['Total_Amount']);
                    }
                    //                                alert(customerBalance-totalAmount);
                    customerBalance = customerBalance - totalAmount;
                }
                if (customerBalance < 0) {
                    document.getElementById("customerbalanz").style.color = "rgb(171, 27, 27)";
                    document.getElementById("customerbalanz").innerHTML = accounting.formatNumber(customerBalance, 2, ",");
                } else {
                    document.getElementById("customerbalanz").style.color = "#222";
                    document.getElementById("customerbalanz").innerHTML = accounting.formatNumber(customerBalance, 2, ",");
                }
            }
        });

    }
</script>

<script>
    var lockdate = "";
    var locked = "";
    var postingdate = ""; // MHP 2022/05/24

    <?php
    if (isset($this->lockeddate[0])) {
        echo "lockdate='" . $this->lockeddate[0]->lockdate . "';";
        echo "locked='" . $this->lockeddate[0]->status . "';";
    }
    ?>

    // MHP 2022/05/24
    <?php if(isset($this->lastpostingDate[0])){
        echo "postingdate='" . $this->lastpostingDate[0]->date . "';";
    }?>

    function validateDate() {
        var date = document.getElementById("date").value;
        if (date < lockdate && locked == 1) {
            $("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "Period Locked. Changes prior to and including " + lockdate + " are not permitted";

            return false;
        } else {
            return true;
        }

    }

    function getSerialNo() {
        var site = document.getElementById('site').value;
        var jobMethod = document.getElementById('productType').value;
        prevsitename = site;
        prevproducttype = jobMethod;
        $.ajax({
            url: '<?php echo base_url("invoice_control/getSerialNoFormat"); ?>',
            type: 'POST',
            data: {
                "site": site,
                "type": jobMethod,
            },
            success: function(data) {
                if (data != "/") {
                    document.getElementById("serialno").value = data;
                } else {
                    document.getElementById("serialno").value = "";
                }
            }
        });
        return;
    }


    function validateRO(no) {


        var onHandRO = document.getElementById('onHand_input' + no).value;
        var itemTypeRO = document.getElementById('itm_type_txt' + no).value;
        var orderPointRO = document.getElementById('itm_orderpoint_txt' + no).value;
        var qtyRO = document.getElementById('qty_txt' + no).value;

        if (itemTypeRO != "Service" && itemTypeRO != "Non-Inventory Part") {
            if ((onHandRO - qtyRO) <= orderPointRO) {
                $("#errorModalRO").modal("show");
            }
        }

    }

    function clearAddNewText(feild) {
        if (document.getElementById(feild).value == 'AddNew') {
            document.getElementById(feild).value = '';
            document.getElementById(feild).text = '';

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
                <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
            </div>
        </div>

    </div>
</div>

<div id="errorModal3" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="errormodal33" style="text-align: center;">
                <p>You are about to change the site / product type this event will change the serial No of transaction are you sure you want to proceed?</p>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="getSerialNo();" class="btn btn-info" data-dismiss="modal">OK</button>
                <button type="button" onclick="document.getElementById('site').value = prevsitename;
                        document.getElementById('productType').value = prevproducttype;" class="btn btn-info" data-dismiss="modal">Cancel</button>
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
            <div class="modal-body" id="errormodal" style="text-align: center;">
                <p>Clicking YES will delete this transaction</p>
                <p><?php echo $cusToInvoice; ?></p>
            </div>
            <div class="modal-footer">
                <center><a href="<?php echo base_url('Invoice_control/DeleteInvoice/') . "/" . $get_invoice2_mid[0]->id; ?>"><button type="button" class="btn btn-danger">YES</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center>
            </div>
        </div>

    </div>
</div>

<div id="errorModalRO" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Information</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <p>You have reached the minimum reorder point</p>
            </div>
            <div class="modal-footer">
                <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="crlimitModal" role="dialog">

    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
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

<script>
    function calculate_footer_Discount_underPercentage() {
        $('#footer_Discount').val('0.00');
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
        //                    alert(tbl_footerDescount);



        var totAmo = document.getElementById('totAmount').value;
        var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));
        //                    alert(tot);

        var discPrsent = $('#discount_Prsent').val();
        if (discPrsent == '') {
            discPrsent = '0.00';

        }
        discPrsent = parseFloat(discPrsent.replace(/[^0-9-.]/g, ''));
        discPrsent = (discPrsent / 100);
        //                    alert(discPrsent);

        var prsrntage = tot * discPrsent;
        //                    var nbt = tot * prsrntage;
        $('#footer_Discount').val(accounting.formatNumber(prsrntage, 2, ","));
        //                    $('#nbtTotal').val(accounting.formatNumber(nbt, 2, ","));
        var subTot = tot - prsrntage;
        //                    var subTot = prsrntage + tot;
        $('#footer_Discount_Subtotal').val(accounting.formatNumber(subTot, 2, ","));

        var footer_Dis = document.getElementById('footer_Discount').value;
        footer_Dis = parseFloat(footer_Dis.replace(/[^0-9-.]/g, ''));

        // tbl_footerDescount = tbl_footerDescount + footer_Dis;
        $('#discount').val(accounting.formatNumber(tbl_footerDescount, 2, ","));

        //                    $('#subTot').val(subTot.toFixed(2));
        calculateNbt();
        calculateVat();
        //                    addNewNBT();
    }

    function calculate_footer_Discount() {
        //=====supun 2021-01-06
        var total = $('#totAmount').val();
        total = parseFloat(total.replace(/[^0-9-.]/g, ''));

        var disc_val = $('#footer_Discount').val();
        disc_val = parseFloat(disc_val.replace(/[^0-9-.]/g, ''));

        var tbl_footerDescount = document.getElementById('discount').value;
        tbl_footerDescount = parseFloat(tbl_footerDescount.replace(/[^0-9-.]/g, ''));

        if (disc_val == '') {
            disc_val = 0.00;
        }
        if (tbl_footerDescount == '') {
            tbl_footerDescount = 0.00;
        }

        if (disc_val > total) {
            $('#footer_Discount').val('0.00');
            alert('Discount should be less than Total');
        } else {
            $('#footer_Discount').val(accounting.formatNumber(disc_val, 2, ","));
            var percent = disc_val / total;
            $('#discount_Prsent').val(accounting.formatNumber((percent * 100), 2, ","));
            var sub_tot = total - disc_val;
            $('#footer_Discount_Subtotal').val(accounting.formatNumber(sub_tot, 2, ","));

            // MHP (2021/09/29) - Ja000072
            var grid_footer_total_discount_amount = 0;
            var tableSize = $('#my_data_table_3inv tbody tr').length;
            for ($i = 0; $i < tableSize; $i++) {
                var itemdiscountamount = document.getElementById('discount_td' + $i).value;
                if (itemdiscountamount != '') {
                    grid_footer_total_discount_amount += parseFloat(itemdiscountamount.replace(/[^0-9-.]/g, ''));
                } else {
                    continue;
                }
            }

            // tbl_footerDescount = tbl_footerDescount + disc_val;
            tbl_footerDescount = grid_footer_total_discount_amount + disc_val;
            $('#discount').val(accounting.formatNumber(tbl_footerDescount, 2, ","));

            calculateNbt();
            calculateVat();
        }
    }

    $(function() {
        var isOnDateCon = '<?PHP echo $isCheckckb; ?>';
        /*Develop by Dinesh Lakmal
         * 2017-06-22*/
        if (isOnDateCon == '1') {
            $('.date-picker').datepicker({
                format: 'yyyy-mm-dd',
                startDate: '-<?PHP echo $backDate; ?>d',
                endDate: '+<?PHP echo $forwardDate; ?>d',
                autoclose: true
            });
            $('#dateConIcon').attr('class', 'fa fa-circle text-success');
            $('#dateConWord').html('Date Control is Active.');

        } else {

            $('#dateConIcon').attr('class', 'fa fa-circle text-danger');
            $('#dateConWord').html('Date Control is Inactive.');
        }

    });
</script>

<script>
    function set_custom_validation(val) {
        if (document.getElementById("qty_txt" + val)) {
            var obj = document.getElementById("qty_txt" + val);

            if (parseFloat(obj.value) > parseFloat(obj.max)) {
                obj.setCustomValidity('Not enough on hand balance to proceed transaction');
            } else {
                obj.setCustomValidity('');
            }
        }
    }
</script>

<div id="CreditAgingModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Credit Limit Exeeds</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <p>This Customer has exeeded his current credit limit.Please enter a customer payment or increase the credit limit amount</p>
            </div>
            <div class="modal-footer">
                <center>
                    <a href="<?php echo base_url("Customer_center_con"); ?>" class="btn btn-info">OK</a>
                </center>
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


<!-- ======================================== 2023/01/25 - MASC000067 ======================================== -->

<script>

    const Memorize = () => {
        $('#MemorizeModal').modal('show');
    }

    const doMemorize = () => {

    }

    const checkMemorize = () => {

        let memorize_name = $("#memorize_name").val();
        let memorize_how_often_word = $("#memorize_how_often_word").val();
        let memorize_start_date = $("#memorize_start_date").val();
        let memorize_end_date = $("#memorize_end_date").val();

        // console.log(memorize_name, memorize_how_often_word, memorize_start_date, memorize_end_date);

        if( memorize_name=="" || memorize_start_date=="" || memorize_end_date=="" ){

            if(memorize_how_often_word=="Never"){

            }else{
                let errorText = document.createElement("p");
                errorText.className = "text-red text-bold text-center";
                errorText.textContent = "Enter All feilds";
                document.getElementById("MemorizeModal_body").append(errorText);
                return false;
            }

        }else{

            return true;

        }

    }


</script>


