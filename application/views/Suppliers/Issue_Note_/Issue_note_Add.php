<!-- Content Wrapper. Contains page content -->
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
		line-height: 28px;
        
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
    /* label{margin-top : 5px;} */

    .btn{
        border-radius : 4px;
    }
    .btn-grid-delete {
        padding: 2.5px 7px;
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
    .select2-container--default .select2-selection--single {
        border: 1px solid #a1a1a1;
        border-radius: 4px !important;
        outline: 0;
    }
    .well{
        padding :10px 10px !important;
    }
    .box-footer{
        display : flex;
    }
    .col-sm-1,.col-sm-2,.col-sm-3,.col-sm-4,.col-sm-5,.col-sm-6,
    .col-sm-7,.col-sm-8,.col-sm-9,.col-sm-10,.col-sm-11{
        padding : 0 3px 0 0;
    }

    
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="col-sm-6 heading" style="padding-bottom:15px;">
            <h1>
                <i class="fa fa-briefcase"></i>
                Issue Notes
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-6 master-form-buttons">
            <a href="#"id="dateConElem" class="pull-right" style="margin: 15px 0;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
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

            <!--***********************Start creating your amazing application!**********************-->
        <form autocomplete="off" id="issue_note" class="form-horizontal validate-form" action="<?php echo base_url('Issue_note_controll/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();" onkeypress="return event.keyCode != 13;">
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">
                <?PHP
                    if($this->dateControlForm[4]->form == 'Issue Note'){

                        $backDate = $this->dateControlForm[4]->backDate;
                        $forwardDate = $this->dateControlForm[4]->forwardDate;
                        $isCheckckb = $this->dateControlForm[4]->isCheckckb;
                    }else{

                        $backDate =0;
                        $forwardDate =0;
                        $isCheckckb =0;
                    }
                ?>
                <!--row 1-->
                <div class="row" style="padding: 0 15px 0 15px;">
                    <div class="col-sm-4">
                        <div class="form-group-sm">
                            <label for="venName" class="  ">Customer Name <span style="color:red;" >*</span></label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="venName"  id="venName" class="form-control selectize"  required="" onchange="addNewCustomer()" >
                                <option></option>
                                <option>Add New</option>
                                <?php
                                foreach ($customerList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->customer; ?>"><?php echo $list->customer; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('venName'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="<?php if($cusHList[0]->class=="1"){ ?>form-group-sm<?php }else{?> hidden<?php }?>">
                            <label for="clz" class=" "><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
                            <select name="class"  id="class" class="form-control" onchange="addNewClass()">
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php
                                foreach ($classList as $clases) {
                                    ?>

                                    <option value="<?php echo $clases->className; ?>" <?php echo ($this->companyInfo['pref_class'] == $clases->className ? 'selected': '') ?>><?php echo $clases->className; ?></option>

                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('class'); ?>

                        </div>
                    </div>
                    <div class="col-sm-3  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?> ">
                        <div class="form-group-sm">
                            <label for="site" class=" "><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp;  <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?> <font color="red"><?php if($this->siteValidate==1){echo "*";}?></font></label>
                            <select name="site"  id="site" class="form-control" onchange="addNewSite();updateAllonHand();"   <?php if($this->siteValidate==1){echo " required";}?>>
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php if($_SESSION['session_user_data']['userAssignSite']>0){?>
                                    <!--<option disabled="true">Add New</option>-->
                                <?php }else{?>
                                    <!--<option>Add New</option>-->

                                <?php }?>
                                <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>" <?php echo ($this->companyInfo['pref_site'] == $sites->siteName? 'selected': '') ?>><?php echo $sites->siteName ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group-sm">
                            <label for="selLoad">Load</label>
                            <select name="selLoad" id="selLoad" class="form-control" onchange="loadJobCard()">
                                <option value=""></option>
                               
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- /row 1 -->
                    
                <!-- 2nd row -->  
                <div class="row" style="padding: 0 15px 0 15px;">
                    <div class="col-sm-4" style="">

                        <div class="form-group-sm" style="">
                            <label for="add" class=" ">
                                Address &nbsp;
                            </label>
                            <!--<div class="col-sm-8">-->
                            <textarea id="address" name="address" class="form-control" placeholder="address" style="width:100%;height: 86px;" ></textarea>
                            <?php // echo form_error('address'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="deliverDestination" class=" ">
                                Delivery Destination
                            </label>
                            <!--<div class="col-sm-8">-->
                            <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width:100%;height: 86px;" ></textarea>

                        </div>
                    </div>
                    <div class="col-sm-2 col-sm-offset-3">
                        <div class="form-group-sm ">
                            <label for="serialno" class="  " style="text-align: left;"> ISSN No&nbsp;<span style="color:red;" ></span></label>
                            <input type="text" class="form-control "style="text-align: right;margin-bottom: 12px;" readonly="" value="<?php echo $serialNo; ?>"  name="serialno" id="serialno" placeholder="">
                            <?php echo form_error('serialno'); ?>
                        </div>
                        <div class="form-group-sm ">
                            <label for="txtJobNo" class=" " style="text-align: left;"> Job No &nbsp;<span style="color:red;" ></span></label>
                            <input type="text" readonly="" class="form-control"  value=""   name="txtJobNo" id="txtJobNo" placeholder="" style="">
                            <?php echo form_error('txtJobNo'); ?>
                        </div>
                    </div>
                </div>
                <!-- /2nd row -->  
                <div class="box-header with-border hidden">
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Add Header"><i class="fa fa-minus"></i></button>
                    </div>
                </div>

                <div class="row" style="padding: 0 15px 0 15px;">

                    <div class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="orderBy" class="  "><?php if($cusHList[0]->orderBytitle==""){ ?>Order By <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
                        <select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
                            <option></option>

                            <?php
                            foreach ($orderBy as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('orderBy'); ?>
                    </div>

                    <div class="form-group-sm col-sm-2">
                        <label for="shipVia" class=" " style="text-align: left;"> Vehicle No &nbsp;<span style="color:red;" ></span></label>
                        <input type="text" class="form-control "style="text-align: right;" readonly=""  name="shipVia" id="shipVia" placeholder="">
                        <!-- <select name="shipVia" id="shipVia" class="form-control" onchange="addShipVia()">
                            <option value=""></option>
                            <option>Add New</option>
                                <?php
                                foreach ($shipVia as $row) {
                                    ?>

                                    <option value="<?php echo $row->vehicle_no; ?>"><?php echo $row->vehicle_no; ?></option>

                                    <?php
                                }
                            ?>
                        </select> -->
                        <?php echo form_error('shipVia'); ?>
                    </div>

                    <div class="<?php if($cusHList[0]->checkedBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="chackedBy" class=" "><?php if($cusHList[0]->checkedBytitle==""){ ?>Checked By <?php }else{ echo htmlentities($cusHList[0]->checkedBytitle); }?> </label>
                        <br>
                        <select name="chackedBy"  id="chackedBy" class="form-control" onchange="addNewCheckBy()">
                            <option></option>

                            <?php
                            foreach ($cheakBy as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('chackedBy'); ?>
                    </div>

                    <div class="form-group-sm col-sm-2">
                        <label for="txtRepairOrderDate" class=" " style="text-align: left;"> Repair Order Date &nbsp;<span style="color:red;" ></span></label>
                        <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $to; ?>"   name="txtRepairOrderDate" id="txtRepairOrderDate" placeholder="" style="background-color: #FFFFFF;">
                        <?php echo form_error('txtRepairOrderDate'); ?>
                    </div>

                    <div class="<?php if($cusHList[0]->buyer=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="byer" class=" "><?php if($cusHList[0]->buyertitle==""){ ?>Buyer <?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
                        <select name="byer"  id="byer" class="form-control" onchange="addNewByearNew()">
                            <option></option>
                            <option>Add New</option>
                            <?php
                            foreach ($byer as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('byer'); ?>
                    </div>

                    <div class="form-group-sm col-sm-2">
                        <label for="txtRequestDateTime" class=" " style="text-align: left;"> Request Date &nbsp;<span style="color:red;" ></span></label>
                        <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"   name="txtRequestDateTime" id="txtRequestDateTime" placeholder="" style="background-color: #FFFFFF;">
                        <?php echo form_error('txtRequestDateTime'); ?>
                    </div>
                    
                    <!-- <div class="<?php if($cusHList[0]->shipVia=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="shipVia" class=" "><?php if($cusHList[0]->shipViatitle==""){ ?>Ship Via <?php }else{ echo htmlentities($cusHList[0]->shipViatitle); }?> </label>
                        <select name="shipVia"  id="shipVia" class="form-control" onchange="addShipVia()">
                            <option></option>
                            <option>Add New</option>
                            <?php
                            foreach ($shipVia as $row) {
                                ?>

                                <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                                <?php
                            }
                            ?>
                        </select> -->
                        <?php echo form_error('shipVia'); ?>
                        <!--</div>-->
                    <!-- </div> -->
                            <!--</div>-->
                    <div class="<?php if($cusHList[0]->poNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="_pono" class=" "><?php if($cusHList[0]->poNotitle==""){ ?>PO No <?php }else{ echo htmlentities($cusHList[0]->poNotitle); }?></label>
                        <input type="text" class="form-control" name="pono" id="pono">
                        <?php echo form_error('pono'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="other3" class=" "><?php if($cusHList[0]->other3title==""){ ?>Other 3 <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
                        <input type="text" class="form-control" name="other3" id="other3" placeholder=" other 3">
                        <?php echo form_error('other3'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="_Expectdate" class=" "><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group w-100">
                            <input type="text" class="form-control date-picker" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">
                        </div>
                        <?php echo form_error('expectdate'); ?>
                        <!--</div>-->
                    </div>

                    <div class="form-group-sm col-sm-2">
                        <label for="selRepairOrderType" class=" " style="text-align: left;"> Repair Order Type &nbsp;<span style="color:red;" ></span></label>
                        <select name="selRepairOrderType" id="selRepairOrderType" class="form-control">
                            <option value=""></option>
                        </select>
                        <?php echo form_error('selRepairOrderType'); ?>
                    </div>

                    <div class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="jobNo" class=" "><?php if($cusHList[0]->jobNotitle==""){ ?>Job Nop; <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>
                        <!--<div class="col-sm-8">-->
                        <select name="jobNo"  id="jobNo" class="form-control" onchange="addJobNo()">
                            <option></option>
                            <option>Add New</option>
                            <?php foreach ($jobNo as $jobs) { ?>
                                <option value="<?php echo $jobs->jobNo ?>"><?php echo $jobs->jobNo ?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('jobNo'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->attent=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="attent" class=" "><?php if($cusHList[0]->attenttitle==""){ ?>Attent <?php }else{ echo htmlentities($cusHList[0]->attenttitle); }?></label>
                        <input type="text" class="form-control" name="attent" id="attent">
                        <?php echo form_error('attent'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="terms" class=" "><?php if($cusHList[0]->termstitle==""){ ?>Terms&nbsp; <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>
                        <select name="terms"  id="terms" class="form-control" onchange="addTerms_mod_frm()">
                            <option></option>
                            <option>Add New</option>
                            <?php
                            foreach ($terms as $row) {
                                ?>

                                <option value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('terms'); ?>
                        <!--</div>-->
                    </div>

                    <div class="form-group-sm col-sm-2">
                        <label for="txtOdoMeterRead" class=" " style="text-align: left;"> Odometer Reading (Km) &nbsp;<span style="color:red;" ></span></label>
                        <input type="text" class="form-control"   name="txtOdoMeterRead" id="txtOdoMeterRead" placeholder="" style="">
                        <?php echo form_error('txtOdoMeterRead'); ?>
                    </div>

                    <div class="form-group-sm col-sm-2">
                        <label for="date" class=" " style="text-align: left;"> Date &nbsp;<span style="color:red;" ></span></label>
                        <input type="text" readonly="" class="form-control date-picker" readonly="" data-date-format="yyyy-mm-dd" value="<?php echo $to; ?>"   name="date" id="date" placeholder="" style="background-color: #FFFFFF;">
                        <?php echo form_error('date'); ?>
                    </div>
                    <div class="form-group-sm col-sm-2">
                        <label for="selDop" class=" " style="text-align: left;"> DOP &nbsp;<span style="color:red;" ></span></label>
                        <select name="selDop" id="selDop" class="form-control">
                            <option value=""></option>
                        </select>
                        <?php echo form_error('selDop'); ?>
                    </div>

                    <div class="<?php if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>" hidden>
                        <label for="_duedate" class=" "><?php if($cusHList[0]->dueDatetitle==""){ ?>Due Date <?php }else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group w-100">
                            <input type="text" class="form-control date-picker" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                        </div>
                        <?php echo form_error('duedate'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                        <label for="deliverTo" class=" "><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                        <input type="text" class="form-control" name="deliverTo" id="deliverTo" >
                        <?php echo form_error('deliverTo'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                        <label for="fob" class=" "><?php if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                        <input type="text" class="form-control" name="fob" id="fob" >
                        <?php echo form_error('fob'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                        <label for="other1" class=" "><?php if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                        <input type="text" class="form-control" name="other1" id="other1" >
                        <?php echo form_error('other1'); ?>
                        <!--</div>-->
                    </div>
                    <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                        <label for="_other2" class="  "><?php if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                        <input type="text" class="form-control" name="other2" id="other2" >
                        <?php echo form_error('other2'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <div class="row hidden">
                    <div class="form-group-sm  col-sm-2 mb-0">
                        <label for="" class="  ">Create User </label>
                        <input type="text" class="form-control" value="<?php echo $_SESSION['session_user_data']['userName'];?>" readonly>
                    </div>
                </div>
                <!-- /header card -->
                
            </div>
                <!--==================================================================================Table====================================-->
            <div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">
                <div class=" panel panel-body well m-0">
                    <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">    <!--max-height: 300px; overflow-y: scroll;-->
                        <table id="my_data_table_3" name="my_data_table_3" class="table table-bordered table-striped table-hover table-responsive margin-bottom-0" style="table-layout: fixed">
                            

                            <thead style="background-color: white; " class="form-group-sm">
                                <tr>
                                    <th style="width:18% !important">Item Code</th>
                                    <th style="width:18% !important">Description</th>
                                    <th style="width:6% !important">Onhand</th>
                                    <th style="width:6% !important">Qty</th>
                                    <th class="hide">Rate</th>
                                    <th class="hide">Amount</th>
                                    <th  hidden <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount%&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>
                                    <th  hidden <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?></th>
                                    <th class="hide">Total</th>
                                    <th style="width:10% !important;text-align: center;" <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></th>
                                    <th style="width:10% !important;text-align: center;" <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?></th>
                                    <th <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->unittitle==""){ ?>Unit&nbsp; <?php }else{ echo htmlentities($cusHList[0]->unittitle); }?></th>
                                    <th style="width:3% !important"></th>
                                    <?php
                                    if($this->serialTracking){?>
                                        <th style="width:3% !important">SN</th>
                                    <?php } ?>
                                    <!--<th>Action </th>-->
                                </tr>
                            </thead>
                            <tbody id="testid">
                                <?php
                                    $item = $itemCmbData['rowCount'];
                                    for ($i = 0; $i < 2; $i++) {
                                ?>
                                    <tr>
                                        <td id="itemCode_td<?php echo $i; ?>" >
                                            <select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>"  style="" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"><!-- </select></td> onchange="getOtherDetails('<?php // echo $i;      ?>');"-->
                                                <!--<td id="itemCode_td<?php // echo $i;      ?>" ><select name="itemCode_se<?php // echo $i;      ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;      ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;      ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;      ?>');">  onchange="getDataTblOtherDetails-->
                                                <option></option>

                                                <?php for ($j = 0; $j < $item; $j++) { ?>
                                                    <option value="<?php echo $itemCmbData[$j]['value']; ?>"><?php echo $itemCmbData[$j]['text']; ?></option>
                                                <?PHP } ?>
                                            </select>
                                        </td>
                                        <td id="desc_t<?php echo $i; ?>">
                                            <textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;height:30px;"  ></textarea>  
                                        </td>
                                        <td id="onHand_td<?php echo $i; ?>" >
                                            <?php if ($i == 0) { ?>
                                                <input id="onHand_input<?php echo $i; ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;text-align:center" type="text" />
                                            <?php } else { ?>
                                                <input id="onHand_input<?php echo $i; ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;text-align:center" type="text"/>

                                            <?php } ?>
                                        </td>

                                        <td id="qty_td<?php echo $i; ?>"> 
                                            <input type="number"  step="any" min="0" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width: 100%;text-align: center;" onchange="calcAmount('<?php echo $i; ?>')">
                                        </td>                                                               
                                        <td class="hide" id="rate_td<?php echo $i; ?>">
                                            <input type="text" step="any" class="form-control-sm" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"  onchange="calcAmount('<?php echo $i; ?>')" >
                                        </td>                                                                                                            
                                        <td class="hide" id="amout_td<?php echo $i; ?>">
                                            <input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate('<?php echo $i; ?>')"  >
                                        </td>                                                                   
                                        <td  hidden <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?> id="disRate_td<?php echo $i; ?>"> 
                                            <input type="number" step="any" class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width: 85px;text-align: right;" onchange="calculateDiscount('<?php echo $i; ?>')"  >
                                        </td>
                                        <td  hidden <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?> id="discount_t<?php echo $i; ?>">
                                            <input type="text" class="form-control-sm" name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width: 75px;text-align: right;" onblur="discountTo_calcTotal('<?php echo $i; ?>')" onkeypress="return AllowNumericOnly(event)" readonly>
                                        </td>
                                        <td class="hide" id="totAmout_t<?php echo $i; ?>">
                                            <input type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" style="width: 100px;text-align: right;"  >
                                        </td>
                                        <td  <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?> id="class_td<?php echo $i; ?>" >
                                            <select name="class_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="class_se<?php echo $i; ?>"  style="width: 100%;" ><option> </option>
                                                <?PHP
                                                foreach ($classList as $row) {
                                                    ?>
                                                    <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                    <?PHP
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?> id="site_td<?php echo $i; ?>" >
                                            <select name="site_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="site_se<?php echo $i; ?>"  style="width: 100%;"   onchange="getOnHand(<?php echo $i; ?>);"><option>
                                                    <?PHP
                                                    foreach ($siteList as $row) {
                                                        ?>
                                                    <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                    <?PHP
                                                }
                                                ?>
                                                </option> 
                                            </select>
                                        </td>
                                        <td  <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?> id="unit_td<?php echo $i; ?>" >
                                            <select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 50px" >
                                                <option></option>
                                                <?PHP
                                                foreach ($unitList as $row) {
                                                    ?>
                                                    <option value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
                                                    <?PHP
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td class="text-blue text-center">
                                            <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                        </td>

                                        <td hidden="" id="itm_type_td<?php echo $i; ?>"><input hidden="" type="text" class="form-control-sm" name="itm_type_txt<?php echo $i; ?>" id="itm_type_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"><input hidden="" type="text"
                                                                                    class="form-control-sm"
                                                                                    name="up_<?php echo $i; ?>"
                                                                                    id="up_<?php echo $i; ?>"
                                                                                    style="text-align: right;" value=""><input hidden="" type="text"
                                                                                    class="form-control-sm"
                                                                                    name="serial_<?php echo $i; ?>"
                                                                                    id="serial_<?php echo $i; ?>"
                                                                                    style="text-align: right;" value=""></td>

                                        <td hidden="" id="itm_orderpoint_td<?php echo $i; ?>"><input hidden="" type="text" class="form-control-sm" name="itm_orderpoint_txt<?php echo $i; ?>" id="itm_orderpoint_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>

                                        <?php
                                        if($this->serialTracking){?>
                                        <td>
                                            <button onclick="selectSerial('<?php echo $i; ?>');" type="button" name="serial_add<?php echo $i;?>"  id="serial_add<?php echo $i;?>" class="btn btn-info btn-flat"><i class="fa fa-plus"></i></button>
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
                                        <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                        <!-- <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p> -->
                        <!--<div class="form-group-sm col-sm-12">-->
                        <!-- <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>-->
                        <!-- <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right" style="margin-top: -30px;"><i class="fa fa-eraser"></i> Add Lines</button> -->
                        <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->
                    </div>
                    <div class="col-sm-12 row hide">
                        <div class="col-sm-2 ">
                            <div class="form-group-sm col-sm-12">
                                <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align:center" name="qty" id="qty" >
                                <?php echo form_error('qty'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="amount" class=" control-label">Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" style="text-align: right" readonly="" class="form-control" name="amount" id="amount" >
                                <?php echo form_error('amount'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>">
                            <div class="form-group-sm col-sm-12">
                                <label for="discount" class=" control-label">Discount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" name="discount" id="discount" style="text-align: right" >
                                <?php echo form_error('discount'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                            <div class="form-group-sm col-sm-12" >
                                <label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> Total&nbsp;</label>
                                <input type="text" class="form-control" readonly="" style="text-align: right" value=""  name="nbtTotal" id="nbtTotal"  style="text-align: right">
                                <?php echo form_error('nbtTotal'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                            <div class="form-group-sm col-sm-12">
                                <label for="vatAmount" class="control-label">VAT Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" name="vatAmount" id="vatAmount" style="text-align: right" >
                                <?php echo form_error('vatAmount'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2">

                        </div>
                    </div>
                </div>
            </div>
            <!--=========Table footer============-->
            <div class="box col-sm-12" style="border:none;padding: 0 10px  0 15px;" >
                <div class="col-sm-12 row bo hidden">
                    <div class="col-sm-2 hidden">

                        <div class="form-group-sm col-sm-12">
                            <label for="currency" class=" control-label">Currency &nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" readonly="" class="form-control" name="currency" id="currency" >
                            <?php echo form_error('currency'); ?>
                            <!--</div>-->
                        </div>



                    </div>
                    <div class="col-sm-2 hidden">

                        <div class="form-group-sm col-sm-12">
                            <label for="rate" class="control-label">Rate&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" style="text-align: right" name="rate" id="rate" onchange="rateForDecimal()" >
                            <?php echo form_error('rate'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-2 hidden">

                    </div>

                    <div class="col-sm-2 hidden">

                    </div>


                    <div class="col-sm-offset-2 col-sm-2 noPadd hidden">
                        <div class="form-group-sm col-sm-12">
                            <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" readonly="" style="text-align: right;" value="" name="totAmount" id="totAmount" >
                            <?php echo form_error('other1'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                </div>
                <!--</div>-->
                <div class="row" style="padding: 10px 25px;">
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-sm-9">
                                <div class="form-group-sm">
                                    <label for="memo" class=" ">Memo&nbsp;</label>
                                    <textarea  class="form-control" name="memo" id="memo" style="width: 507px; height: 88px;max-width:100%;" ></textarea>
                                    <?php echo form_error('memo'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--<fieldset>-->
                    <div class="col-sm-2 hide">
                        <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                            <label for="nbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> % &nbsp; </label>
                            <select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
                                <option></option>
                                <option>Add New</option>

                                <?php
                                foreach ($tx_nbt as $nbt) {
                                    ?>
                                    <option value="<?php echo $nbt->rate; ?>"><?php echo $nbt->rate; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('nbt'); ?>
                        </div>
                        <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                            <label for="vat" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> %&nbsp;  </label>
                            <select name="vat"  id="vat" class="form-control" onchange="calculateVat()">
                                <option></option>
                                <option>Add New</option>
                                <?php
                                foreach ($tx__vat as $vat) {
                                    ?>
                                    <option value="<?php echo $vat->rate; ?>"><?php echo $vat->rate; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('vat'); ?>
                        </div>
                    </div>
                    <div class="col-sm-2 hide">
                        <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                            <label for="txtNbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?></label>
                            <input type="text" class="form-control" readonly="" value="" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right" >
                            <?php echo form_error('txtNbt'); ?>
                        </div>
                        <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                            <label for="txtVat" class=" control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?></label>
                            <input type="text" class="form-control" readonly="" value="" name="txtVat" id="txtVat"  style="text-align: right">
                            <?php echo form_error('txtVat'); ?>
                        </div>
                    </div>
                    <div class="col-sm-2 hide">
                        <div class="form-group-sm col-sm-12">
                            <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" readonly="" value="" style="text-align: right" name="subTot" id="subTot" >
                            <?php echo form_error('subTot'); ?>
                            <!--</div>-->
                        </div>
                        <div class="form-group-sm col-sm-12">
                            <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" readonly=""  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                            <?php echo form_error('txtTot'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    <div class="">

                    </div>
                
                    <div class="col-sm-6 btn-toolbar" style="padding:75px 0px 0 0" >
                        <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                        <?php if ($savePremision) { ?>
                            <button type="submit"   value="print_preview" id="print_preview" name="print_preview" onclick="//document.getElementById('issue_note').target='_blank'" class="btn btn-default pull-right"><i class="fa fa-print" style="position: static"></i> Save & Print</button>
                            <button type="submit" value="submit" onclick="document.getElementById('issue_note').target=''" name="submit" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Save & Close</button>
                            <button type="submit" value="submit2" onclick="document.getElementById('issue_note').target=''"  name="submit2" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                        <?php } else {
                            ?>
                            <button type="submit"   value="print_preview" id="print_preview" name="print_preview" onclick="//document.getElementById('issue_note').target='_blank'" class="btn btn-default pull-right"><i class="fa fa-print" style="position: static"></i> Save & Print</button>
                            <button type="submit" value="submit" onclick="document.getElementById('issue_note').target=''"  name="submit" class="btn btn-success pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                            <button type="submit" value="submit2" onclick="document.getElementById('issue_note').target=''"  name="submit2" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                        <?php }
                        ?>
                    </div>
                    </div>
            </div>
                <!--=========End Table footer============-->

                <!--==================================================================================Models====================================-->

                <!--======================model Order By============================-->
                <div  class="modal fade"  tabindex="-1"   data-backdrop="static" data-keyboard="false" id="orderByModal">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Order By</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtoderByName" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtoderByName" id="txtoderByName" >
                                        <label for="lblorderDetails" id="lblorderDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                     <button type="submit"   value="print_preview" id="print_preview" name="print_preview" onclick="document.getElementById('issue_note').target='_blank'" class="btn btn-default pull-right"><i class="fa fa-print" style="position: static"></i>print preview</button>
                                    <button type="button"  id="btnSaveOrder" class="btn btn-info oredrBy"  onclick="document.getElementById('issue_note').target='';saveOrderByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveOrder" class="btn btn-success oredrBy" data-dismiss="modal"  onclick="document.getElementById('issue_note').target='';saveOrderByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Check By============================-->
                <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="checkByModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Check By</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtCheckBy" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtCheckBy" id="txtCheckBy" >
                                        <label for="lblCheckByDetails" id="lblCheckByDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveCheakBy" class="btn btn-info oredrBy"  onclick="saveCheakByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveCheakBy" class="btn btn-success oredrBy" data-dismiss="modal"  onclick="saveCheakByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                    <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Byear============================-->
                <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="ByerModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Buyer</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtoderByName" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtByer" id="txtByer" >
                                        <label for="lblByerDetails1" id="lblByerDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveByer" class="btn btn-info "  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveByer" class="btn btn-success " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save & Close</button>
                                    <!--<button type="button"  id="btnSaveByer" class="btn btn-info " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save</button>-->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                
                    
                <!--======================model ship Via============================-->
                <!-- <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="shipViaModal" role="dialog">
                    <div class="modal-dialog"> -->

                        <!-- Modal content-->
                        <!-- <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">ship Via</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtShipVia" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtShipVia" id="txtShipVia" >
                                        <label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-info oredrBy"  onclick="saveShipViaPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-success oredrBy" data-dismiss="modal"  onclick="saveShipViaPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div> -->
                <!--======================model job No ============================-->
                <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="jobNoModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Job Number</h4>
                            </div>
                            <div class="modal-body">
                                <!--                                <div class="form-group">
                                                                    <label for="txtjobNo" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                                                    <div class="col-sm-8">
                                                                        <input type="text" class="form-control" name="txtjobNo" id="txtjobNo" >
                                                                        <label for="lblobNo" id="lblobNo" class="col-sm- control-label">&nbsp;</label>
                                                                    </div>
                                                                </div>-->
                                <div class="form-group">
                                    <label for="jobNum" class="col-sm-3 control-label">Job No&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="jobNum" id="jobNum" placeholder=" job No">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="details" class="col-sm-3 control-label">Details&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="details" id="details" placeholder=" details">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="modVenName" class="col-sm-3 control-label">Customer&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="modVenName"  id="modVenName" class="form-control  "onclick="addNewCustomer()"  >
                                            <option></option>
                                            <?php
                                            foreach ($venderList as $venders) {
                                                ?>
                                                <option  value="<?php echo $venders->cusName; ?>"><?php echo $venders->cusName; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="modsite" class="col-sm-3 control-label">Site&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="modsite"  id="modsite" class="form-control" >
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
                                    <label for="start_dt" class="col-sm-3 control-label">Start Date&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <div class=" input-group">
                                            <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd"  name="start_dt" id="start_dt" placeholder="">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="end_dt" class="col-sm-3 control-label">End Date&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <div class=" input-group">
                                            <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd"  name="end_dt" id="end_dt" placeholder="">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <!--<label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- control-label">zc&nbsp;</label>-->
                                </div>
                                <div class="form-group">
                                    <label for="k" id="lblShipViaDetails" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lbljobNoDetails" id="lbljobNoDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-info oredrBy"  onclick="savejobNoPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-success " data-dismiss="modal"  onclick="savejobNoPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!--======================model NBT tax Code Popup============================-->
                <div class="modal fade taxCodeModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="taxCodeModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Tax Code</h4>
                            </div>
                            <div class="modal-body">

                                <div class="form-group">
                                    <label for="modtxCode" class="col-sm-3 control-label">Select Tax Code&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="modtxCode"  id="modtxCode" class="form-control" >
                                            <option></option>
                                            <option value="NBT">NBT</option>
                                            <option value="VAT">VAT</option>

                                        </select>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="txtrate" class="col-sm-3 control-label">Rate %&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtrate" id="txtrate"  style="text-align: right">
                                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="taxDesc" class="col-sm-3 control-label">
                                        Description
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="taxDesc" name="taxDesc" class="form-control" placeholder="description"  ></textarea>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="k" id="g" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lblTaxCodeDetails" id="lblTaxCodeDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>

                            </div>

                            <div class="flex-columns" >
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button"  id="btnSavetaxCode" name="btnSavetaxCode" class="btn btn-info oredrBy "  onclick="savetaxCodePopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button"  id="btnSavetaxCode" class="btn btn-success " data-dismiss="modal"  onclick="savetaxCodePopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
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
                                    <label for="modSite" class="col-sm-3 control-label">Site Name &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="sitename" id="sitename" placeholder="">
                                        <span id="errorMsg"></span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="telophone" class="col-sm-3 control-label">Telephone &nbsp;

                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="telophone" id="telophone" placeholder="" >

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="siteadd" class="col-sm-3 control-label">
                                        Address
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="siteadd" name="siteadd" class="form-control" placeholder="address"  ></textarea>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>

                            </div>

                            <div class="flex-columns" >
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button"  id="btnSavesite" name="btnSavesite" class="btn btn-info oredrBy "  onclick="saveSitePopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button"  id="btnSavesite" class="btn btn-success " data-dismiss="modal"  onclick="saveSitePopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Class============================-->
                <div class="modal fade ClassModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="ClassModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Class List</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="class_name" class="col-sm-3 control-label">Class Name &nbsp;<span style="color: red">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="class_name" id="class_name" placeholder=" class name">
                                        <span id="errorMsg4"></span>
                                    </div>
                                </div>

                                <!--                                <div class="form-group">
                                                                    <label for="desc" class="col-sm-3 control-label">
                                                                        Description &nbsp;
                                                                    </label>
                                                                    <div class="col-sm-8">
                                                                        <textarea id="desc" name="desc" class="form-control" placeholder="description"  ></textarea>

                                                                    </div>
                                                                </div>-->
                                <div class="form-group">
                                    <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lblClassDetails" id="lblClassDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>


                                </div>

                                <div class="flex-columns" >
                                    <div class=" modal-footer">
                                        <!--<div class="navbar-header">-->
                                        <div class="col-sm-11">
                                            <button type="button"  id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy "  onclick="saveClassPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                            <button type="button"  id="btnSaveClass" class="btn btn-success " data-dismiss="modal"  onclick="saveClassPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                            <!--                                </div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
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
                                        <label for="curr_" class="col-sm-4 control-label">Name &nbsp; <span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="curr_name" id="curr_name" placeholder=" currency name">
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="curr_Symbols" class="col-sm-4 control-label">Symbols &nbsp; <span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" maxlength="3" name="curr_symbols" id="curr_Symbols" placeholder=" symbols">
                                            <?php echo form_error('curr_Symbols'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="curr_rate" class="col-sm-4 control-label">Rate &nbsp; <span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="number"   class="form-control" name="curr_rate" id="curr_rate" placeholder=" rate">
                                            <?php echo form_error('rate'); ?>
                                        </div>
                                    </div>




                                    <div class="form-group">
                                        <label for="desc" class="col-sm-4 control-label">
                                            Description &nbsp;
                                        </label>
                                        <div class="col-sm-8">
                                            <textarea id="curr_description" name="curr_description" class="form-control" placeholder="description"  ></textarea>
                                            <?php echo form_error('curr_description'); ?>
                                            <label for="currDetails" id="currDetails" class="col-sm- control-label">&nbsp;</label>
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
                                    <label for="txtterms_frm" class="col-sm-3 control-label">Terms&nbsp;</label>
                                    <div class="col-sm-7">
                                        <input type="text" class="form-control" name="txtterms_frm" id="txtterms_frm" >
                                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtNetDu_frm" class="col-sm-3 control-label">Net Due In&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtNetDu_frm" id="txtNetDu_frm" >
                                    </div>
                                    <label  class="col-sm-3">days</label>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_prsnt_frm" class="col-sm-3 control-label">Discount Percentage is&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtDisc_prsnt_frm" id="txtDisc_prsnt_frm" >
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_paid_frm" class="col-sm-3 control-label">Discount if paid within&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control col-sm-8" name="txtDisc_paid_frm" id="txtDisc_paid_frm" >
                                        <label for="termsDetails_frm" id="termsDetails_frm" class="col-sm- control-label">&nbsp;</label>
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
                                    <label for="txtterms" class="col-sm-3 control-label">Terms&nbsp;</label>
                                    <div class="col-sm-7">
                                        <input type="text" class="form-control" name="txtterms" id="txtterms" >
                                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtNetDu" class="col-sm-3 control-label">Net Due In&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtNetDu" id="txtNetDu" >
                                    </div>
                                    <label  class="col-sm-3">days</label>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_prsnt" class="col-sm-3 control-label">Discount Percentage is&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtDisc_prsnt" id="txtDisc_prsnt" >
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_paid" class="col-sm-3 control-label">Discount if paid within&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control col-sm-8" name="txtDisc_paid" id="txtDisc_paid" >
                                        <label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>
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
                <!--======================model Customer List============================-->

                <!--======================model Rep============================-->
                <div class="modal fade repModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="repModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Rep List</h4>
                            </div>
                            <div class="modal-body">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="rep_name" class="col-sm-4 control-label">Rep Name &nbsp; <span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="rep_name" id="rep_name" placeholder=" customer rep name" >
                                            <?php echo form_error('rep_name'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="initials" class="col-sm-4 control-label">Rep Initials &nbsp; <span style="color:red;" >*</span> </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="initials" id="initials" placeholder=" customer rep initials ">
                                            <?php echo form_error('initials'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="repType" class="col-sm-4 control-label">Rep Type &nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="repType" id="repType" placeholder=" customer rep type">
                                            <?php echo form_error('repType'); ?>
                                            <label for="repDetails" id="repDetails" class="col-sm- control-label">&nbsp;</label>
                                        </div>
                                    </div>


                                </div>

                                <div class="flex-columns" >
                                    <div class=" modal-footer">
                                        <!--<div class="navbar-header">-->
                                        <div class="col-sm-12">
                                            <button type="button"  id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy "  onclick="saveAddRepPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                            <button type="button"  id="btnSaveClass" class="btn btn-success " data-dismiss="modal"  onclick="saveAddRepPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                            <!--                                </div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!--==================================================================================Models====================================-->
                <input type="text" value="3"  class="form-control"  name="rowCount" id="rowCount" >
                <!--</div>-->
            </form>
            <!--</div>-->

            <!--======================model ship Via new============================-->
                
            <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
                             id="shipViaModal" role="dialog">
                         <form id="shipViaModal_form" class="form-horizontal">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content center">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Create Vehicle Register</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row col-sm-12">
					
                                            <div class="form-group ">
                                                <label class="col-sm-4" for="vehicle_no">Vehicle No </label>
                                                <div class="col-sm-8">
                                                    <input type="text"   class="form-control" name="vehicle_no" id="vehicle_no" value="<?php if(!empty($res[0]->vehicle_no)){echo $res[0]->vehicle_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('vehicle_no'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row col-sm-12">
                                        
                                            <div class="form-group ">
                                                <label class="col-sm-4" for="make_model">Vehicle Model/Make </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="make_model" id="make_model" value="<?php if(!empty($res[0]->make_model)){echo $res[0]->make_model;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('make_model'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row col-sm-12">
                                        
                                            <div class="form-group ">
                                                <label class="col-sm-4" for="engine_no">Engine No </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="engine_no" id="engine_no" value="<?php if(!empty($res[0]->engine_no)){echo $res[0]->engine_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('engine_no'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row col-sm-12">
                                        
                                            <div class="form-group ">
                                                <label class="col-sm-4" for="chasis_no">Chasis No </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="chasis_no" id="chasis_no" value="<?php if(!empty($res[0]->chasis_no)){echo $res[0]->chasis_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('chasis_no'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row col-sm-12">
                                        
                                            <div class="form-group ">
                                                <label class="col-sm-4" for="vehicle_color">Vehicle Color </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="vehicle_color" id="vehicle_color" value="<?php if(!empty($res[0]->vehicle_color)){echo $res[0]->vehicle_color;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('vehicle_color'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row col-sm-12">
                                        
                                            <div class="form-group ">
                                                <label class="col-sm-4" for="year_of_manuf">Year Of Manufacturing </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control date-picker" 
                                                                data-date-format="yyyy-mm-dd" name="year_of_manuf" id="year_of_manuf" value="<?php if(!empty($res[0]->year_of_manuf)){echo $res[0]->year_of_manuf;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                                    <span id="errorMsg"></span>
                                                    <?php echo form_error('year_of_manuf'); ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-sm-11">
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
                          </form>
                        </div>


            <script>
                window.onload = function () {
                    //                    setItemComboWithSpace();
                    $('#rowCount').hide();
                    //                    dasableciescape();
                    footerTxtZero();
//                    rateForDecimal();
                }
                function addRep() {
                    if ($("#mod_ref :selected").text() == 'Add New') {
                        document.getElementById('repDetails').innerHTML = '';
                        $('#repModal').modal('show');
                    }
                }
                function saveAddRepPopup() {
                    var rep_name = document.getElementById("rep_name").value;
                    var initials = document.getElementById("initials").value;
                    var repType = document.getElementById("repType").value;
                    if (rep_name !== '') {
                        if (initials !== '') {
                            $.ajax({
                                url: "<?php echo base_url("Customer_List_Control/saveRepPopup"); ?>",
                                type: 'POST',
                                data: {
                                    "rep_name": rep_name,
                                    "initials": initials,
                                    "repType": repType,
                                },
                                success: function (data) {
                                    //                                alert(data);
                                    if (data == 'TRUE') {
                                        document.getElementById('repDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('repDetails').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('mod_ref'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = rep_name;
                                        } else
                                        {
                                            newOption.innerText = rep_name;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("rep_name").value = '';
                                        document.getElementById("initials").value = '';
                                        document.getElementById("repType").value = '';
                                        document.getElementById("mod_ref").value = rep_name;

                                        //                                    var a = document.getElementById("lblErr");
                                        //                                    a.innerHTML = "This Account Name Allready Exist";
                                    } else {

                                    }
                                    return;
                                }
                            });

                        } else {
                            document.getElementById('repDetails').innerHTML = 'Enter Initials.';
                            document.getElementById('repDetails').style.color = "Red";

                        }

                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('repDetails').innerHTML = 'Enter rep Name.';
                        document.getElementById('repDetails').style.color = "Red";
                    }
                }
                function addCurrency() {
                    if ($("#currency_md_txt :selected").text() == 'Add New') {
                        document.getElementById('currDetails').innerHTML = '';
                        $('#currencyModal').modal('show');
                    }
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
                                        //                                alert(data);
                                        if (data == 'TRUE') {
                                            document.getElementById('currDetails').innerHTML = 'Data has been submitted!';
                                            document.getElementById('currDetails').style.color = "Lime";
                                            //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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

                                            //                                    var a = document.getElementById("lblErr");
                                            //                                    a.innerHTML = "This Account Name Allready Exist";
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
                        //                        alert('name Requird...');
                        document.getElementById('currDetails').innerHTML = 'Please Enter Currency Name.';
                        document.getElementById('currDetails').style.color = "Red";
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
//                                alert(data);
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
                function saveTermsPopup() {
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
                                    document.getElementById('termsDetails').innerHTML = 'term  Name Already Exist';
                                    document.getElementById('termsDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('termsDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('termsDetails').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('mod_terms');
                                        var frm_terms1 = document.getElementById('terms');
                                        newOption = document.createElement('option');
//                                            newOption2 = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = terms;
                                        } else
                                        {
                                            newOption.innerText = terms;
                                        }


                                        mySelect.appendChild(newOption);
                                        frm_terms1.appendChild(newOption);
                                        document.getElementById("txtterms").value = '';
                                        document.getElementById("mod_terms").value = terms;
                                        document.getElementById("terms").value = terms;

//                                    addDays(date, dys);
                                        var dys = parseInt(txtNetDu);
                                        if (dys == '' || dys <= 0) {

                                        } else {
                                            addDays(date, dys);
                                        }
                                    } else {

                                    }
                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('termsDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('termsDetails').style.color = "Red";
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
//                                alert(data);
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
                                    document.getElementById('termsDetails_frm').innerHTML = 'term  Name Already Exist';
                                    document.getElementById('termsDetails_frm').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('termsDetails_frm').innerHTML = 'Data has been submitted!';
                                        document.getElementById('termsDetails_frm').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('terms'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = terms;
                                        } else
                                        {
                                            newOption.innerText = terms;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("txtterms_frm").value = '';
                                        document.getElementById("txtNetDu_frm").value = '';
                                        document.getElementById("txtDisc_prsnt_frm").value = '';
                                        document.getElementById("txtDisc_paid_frm").value = '';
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
                        document.getElementById('termsDetails_frm').innerHTML = 'First Enter Name.';
                        document.getElementById('termsDetails_frm').style.color = "Red";
                    }
                }

                function savejobNoPopup() {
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
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lbljobNoDetails').innerHTML = 'Job Number Already Exist.';
                                    document.getElementById('lbljobNoDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lbljobNoDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lbljobNoDetails').style.color = "Green";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('jobNo'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = jobno;
                                        }
                                        else
                                        {
                                            newOption.innerText = jobno;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("jobNum").value = '';
                                        document.getElementById("details").value = '';
                                        document.getElementById("modVenName").value = '';
                                        document.getElementById("start_dt").value = '';
                                        document.getElementById("end_dt").value = '';
                                        document.getElementById("modsite").value = '';
                                        document.getElementById("jobNo").value = jobno;
                                    } else {

                                    }

                                }


                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lbljobNoDetails').innerHTML = 'First Enter Job Number.';
                        document.getElementById('lbljobNoDetails').style.color = "Red";
                    }
                }
                function saveOrderByPopup() {
                    var orderBy = document.getElementById("txtoderByName").value;// this is order by textbox value.
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (orderBy != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveOrderByPopup"); ?>",
                            type: 'POST',
                            data: {
                                "orderBy": orderBy,
                            },
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lblorderDetails').innerHTML = 'Order Name Already Exist';
                                    document.getElementById('lblorderDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblorderDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lblorderDetails').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('orderBy'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = orderBy;
                                        }
                                        else
                                        {
                                            newOption.innerText = orderBy;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("txtoderByName").value = '';
                                        document.getElementById("orderBy").value = orderBy;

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
                        document.getElementById('lblorderDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblorderDetails').style.color = "Red";
                    }
                }
                function saveShipViaPopup() {
                    var shipVia = document.getElementById("txtShipVia").value;// this is order by textbox value.
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (shipVia != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveShipViaPopup"); ?>",
                            type: 'POST',
                            data: {
                                "shipVia": shipVia,
                            },
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lblShipViaDetails').innerHTML = 'Ship Name Already Exist';
                                    document.getElementById('lblShipViaDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblShipViaDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lblShipViaDetails').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('shipVia'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = shipVia;
                                        }
                                        else
                                        {
                                            newOption.innerText = shipVia;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("txtShipVia").value = '';
                                        document.getElementById("shipVia").value = shipVia;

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
                        document.getElementById('lblShipViaDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblShipViaDetails').style.color = "Red";
                    }
                }
                function saveByearPopup() {
                    var txByer = document.getElementById("txtByer").value;// this is txtByer textbox value.
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (txByer != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveByearPopup"); ?>",
                            type: 'POST',
                            data: {
                                "txByer": txByer,
                            },
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lblByerDetails').innerHTML = 'Name Already Exist';
                                    document.getElementById('lblByerDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblByerDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lblByerDetails').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('byer'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = txByer;
                                        }
                                        else
                                        {
                                            newOption.innerText = txByer;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("txtByer").value = '';
                                        document.getElementById("byer").value = txByer;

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
                        document.getElementById('lblByerDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblByerDetails').style.color = "Red";
                    }
                }
                function savetaxCodePopup() {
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
                                    document.getElementById('lblTaxCodeDetails').innerHTML = 'Rate Value Already Exist';
                                    document.getElementById('lblTaxCodeDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {

                                        document.getElementById('lblTaxCodeDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lblTaxCodeDetails').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        if (txCode == 'NBT') {
                                            var mySelect = document.getElementById('nbt'),
                                                    newOption = document.createElement('option');

                                            if (typeof newOption.innerText === 'undefined')
                                            {
                                                newOption.textContent = txtrate;
                                            }
                                            else
                                            {
                                                newOption.innerText = txtrate;
                                            }
                                            mySelect.appendChild(newOption);
                                            document.getElementById("modtxCode").value = '';
                                            document.getElementById("txtrate").value = '';
                                            document.getElementById("taxDesc").value = '';
                                            document.getElementById("nbt").value = txtrate;
                                            document.getElementById("vat").value = '';
                                        } else {
                                            var mySelect = document.getElementById('vat'),
                                                    newOption = document.createElement('option');

                                            if (typeof newOption.innerText === 'undefined')
                                            {
                                                newOption.textContent = txtrate;
                                            }
                                            else
                                            {
                                                newOption.innerText = txtrate;
                                            }
                                            mySelect.appendChild(newOption);
                                            document.getElementById("modtxCode").value = '';
                                            document.getElementById("txtrate").value = '';
                                            document.getElementById("taxDesc").value = '';
                                            document.getElementById("vat").value = txtrate;
                                            document.getElementById("nbt").value = '';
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
                        document.getElementById('lblTaxCodeDetails').innerHTML = 'First Define rate.';
                        document.getElementById('lblTaxCodeDetails').style.color = "Red";
                    }
                }
                function saveSitePopup() {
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
                                    document.getElementById('lblsiteDetails').innerHTML = 'Site Name Already Exist';
                                    document.getElementById('lblsiteDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblsiteDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lblsiteDetails').style.color = "Green";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('site'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = sitename;
                                        }
                                        else
                                        {
                                            newOption.innerText = sitename;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("sitename").value = '';
                                        document.getElementById("telophone").value = '';
                                        document.getElementById("siteadd").value = '';
                                        document.getElementById("site").value = sitename;
                                        addNewSite();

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
                        document.getElementById('lblsiteDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblsiteDetails').style.color = "Red";
                    }
                }
                function saveClassPopup() {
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
                                    document.getElementById('lblClassDetails').innerHTML = 'Class Name Already Exist';
                                    document.getElementById('lblClassDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblClassDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lblClassDetails').style.color = "Green";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('class'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = classname;
                                        }
                                        else
                                        {
                                            newOption.innerText = classname;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("class_name").value = '';
//                                        document.getElementById("desc").value = '';
                                        document.getElementById("class").value = classname;
                                    } else {

                                    }
                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblClassDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblClassDetails').style.color = "Red";
                    }
                }
                function saveCheakByPopup() {
                    var txtCheckBy = document.getElementById("txtCheckBy").value;// this is txtByer textbox value.
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (txtCheckBy != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveCheakByPopup"); ?>",
                            type: 'POST',
                            data: {
                                "txtCheckBy": txtCheckBy,
                            },
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lblCheckByDetails').innerHTML = 'Name Already Exist';
                                    document.getElementById('lblCheckByDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblCheckByDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lblCheckByDetails').style.color = "Lime";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('chackedBy'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = txtCheckBy;
                                        }
                                        else
                                        {
                                            newOption.innerText = txtCheckBy;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("txtCheckBy").value = '';
                                        document.getElementById("chackedBy").value = txtCheckBy;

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
                        document.getElementById('lblCheckByDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblCheckByDetails').style.color = "Red";
                    }
                }
                var status = '';
                function isCustomerExist() {

                    var customer = document.getElementById("customer_mod_txt").value;
//                            alert(customer);
                    if (customer != '') {
                        $.ajax({
                            url: "<?php echo base_url("Customer_List_Control/isCustomerExist"); ?>",
                            type: 'POST',
                            data: {
                                "customer": customer,
                            },
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lblCustomerListDetails').innerHTML = 'Customer already Exist Plsase Enter Another Name';
                                    document.getElementById('lblCustomerListDetails').style.color = "Red";
//                                    alert('Vender already Exist Plsase Enter Another Name');
                                    status = 'exist';
                                } else {
                                    status = 'Notexist';
                                    document.getElementById('lblCustomerListDetails').innerHTML = "";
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
                    var email = document.getElementById('Email_md_txt');

                         var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                    if (!filter.test(email.value)) {
                        document.getElementById('lblCustomerListDetails').innerHTML = 'Please Enter valid email';
                        document.getElementById('lblCustomerListDetails').style.color = "Red";
//                        alert('Please provide a valid email address');
                        email.focus;
                        emailValid = 'not_valid';
                    } else {
                        emailValid = 'valid';
                        document.getElementById('lblCustomerListDetails').innerHTML = "";
                    }

                }

                function saveCustomerPopup() {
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
                    var ref = document.getElementById("mod_ref").value;
                    var vatNo = document.getElementById("vat_no_mod").value;
                    var satNo = document.getElementById("sat_no_mod").value;
                    var creadit_lim = document.getElementById("crid_lim_mod").value;

                    if (cus != '') {
//                     var status1 = isCustomerExist();// call
//                       if (status1 ==='true') {
                        if (contact != '') {
                            if (phone != '') {
                                if (email != '') {
                                    if (currency != '') {
                                        if (status == 'exist') {
                                            document.getElementById('lblCustomerListDetails').innerHTML = 'Customer already Exist Plsase Enter Another Name';
                                            document.getElementById('lblCustomerListDetails').style.color = "Red";
                                        } else {
                                            if (emailValid == 'not_valid') {
                                                document.getElementById('lblCustomerListDetails').innerHTML = 'Please Enter valid email';
                                                document.getElementById('lblCustomerListDetails').style.color = "Red";

                                            } else {
                                                $.ajax({
                                                    url: "<?php echo base_url("Invoice_control/saveCustomerPopup"); ?>",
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
                                                        "ref": ref,
                                                        "vatNo": vatNo,
                                                        "satNo": satNo,
                                                        "creadit_lim": creadit_lim,
                                                    },
                                                    success: function (data) {
                                                        if (data == 'TRUE') {
                                                            document.getElementById('lblCustomerListDetails').innerHTML = 'Data has been submitted!';
                                                            document.getElementById('lblCustomerListDetails').style.color = "green";
                                                            //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                                            var mySelect = document.getElementById('venName'), // form Customer Combo box
                                                                    newOption = document.createElement('option');

                                                            if (typeof newOption.innerText === 'undefined')
                                                            {
                                                                newOption.textContent = cus;
                                                            }
                                                            else
                                                            {
                                                                newOption.innerText = cus;
                                                            }
                                                            mySelect.appendChild(newOption);
                                                            document.getElementById("customer_mod_txt").value = '';
                                                            document.getElementById("code_md_txt").value = '';
                                                            document.getElementById("companyName_md_txt").value = '';
                                                            document.getElementById("currency_md_txt").value = '';
                                                            document.getElementById("contact_md_txt").value = '';
                                                            document.getElementById("phone_md_txt").value = '';
                                                            document.getElementById("Fac_md_txt").value = '';
                                                            document.getElementById("Email_md_txt").value = '';
                                                            document.getElementById("address_mdtxt").value = '';
                                                            document.getElementById("mod_terms").value = '';
                                                            document.getElementById("mod_ref").value = '';
                                                            document.getElementById("mod_ref").value = '';
                                                            document.getElementById("vat_no_mod").value = '';
//                                                            document.getElementById("creadit_lim").value = '';
                                                            document.getElementById("sat_no_mod").value = '';
                                                            document.getElementById("crid_lim_mod").value = '';
                                                            document.getElementById("venName").value = cus;
                                                            //                                    document.getElementById("venName").value = Venname;

                                                            //                                    var a = document.getElementById("lblErr");
                                                            //                                    a.innerHTML = "This Account Name Allready Exist";
                                                        } else {

                                                        }
                                                        return;
                                                    }
                                                });
                                            }
                                        }
                                    } else {
                                        document.getElementById('lblCustomerListDetails').innerHTML = 'Please Enter Currency';
                                        document.getElementById('lblCustomerListDetails').style.color = "Red";

                                    }
                                } else {
                                    document.getElementById('lblCustomerListDetails').innerHTML = 'Please Enter Email';
                                    document.getElementById('lblCustomerListDetails').style.color = "Red";
                                }


                            } else {
                                document.getElementById('lblCustomerListDetails').innerHTML = 'Please Enter Phone no';
                                document.getElementById('lblCustomerListDetails').style.color = "Red";
                            }

                        } else {
                            document.getElementById('lblCustomerListDetails').innerHTML = 'Please Enter Contact';
                            document.getElementById('lblCustomerListDetails').style.color = "Red";
                        }

//}

                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblCustomerListDetails').innerHTML = 'Please Enter Customer name';
                        document.getElementById('lblCustomerListDetails').style.color = "Red";
                    }
                }
                function dasableciescape() {
                    $(".cols").collapsible({
                        disabled: true
                    });
                }

                function checkEmptyFielss() {
                    var status = 'false';
                    if (validateDate()) {

                    } else {
                        return false;
                    }

                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    for (var i = 0; i < tableSize; i++) {
                        var objDDl = document.getElementById('itemCode_se' + i);
                        var site = document.getElementById('site_se' + i);
                        var clz = $("#class :selected").text();
                        var footerSite = $("#site :selected").text();
                        if (objDDl.options[objDDl.selectedIndex].value != "")
                        {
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
                                return false;
                            }

                            if(qtyy==0){
                                $("#loading_error p").html("<h5>Quantity 0 for item <b>"+objDDl.options[objDDl.selectedIndex].value+"<h5>");
                                $("#errorModal_loading").modal("show");
                                return false;
                            }


                            if (site.options[site.selectedIndex].value == "") {
                                alert('Please Select Site');
                                return false;
                                status = 'false';
                            } else {

                                status = 'true';
                            }
                            status = 'true';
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
				//	alert(document.getElementById("site").value );
                    if (document.getElementById("site").value == 'Add New') {
                        document.getElementById('lblsiteDetails').innerHTML = '';
                        $('#sitesModal').modal('show');
                    }

                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    var site = $("#site :selected").text();
                        //    alert(tableSize);


                    for (var i = 0; i < tableSize; i++) {
                        var items = document.getElementById('itemCode_se' + i).value;
//                        alert(objDDl);
                        if (items != "" ) {
                            document.getElementById('site_se' + i).value = site;
                        }
                            
                        var old_site    =   document.getElementById('site_se' + i).value;
                        if (items != "" && old_site=="") {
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
                function addNewCustomer() {
                    if ($("#venName :selected").text() == 'Add New') {
                        document.getElementById('lblVenderListDetails').innerHTML = '';
                        $('#venderModal').modal('show');
                    }
                    getUserOtherDetails();
                    rateForDecimal();
                    loadJobNo();
                }

                function getCurrencyRate(){

                }
                function getUserOtherDetails() {
                    var date = document.getElementById("date").value;
                    if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                        var user = document.getElementById('venName').value;
//                    var currncy= document.getElementById('currency').value;
//                    $currncy = $this->input->post('currncy');
//                    alert(user);
                        $.ajax({
                            url: '<?php echo base_url("Issue_note_controll/getCustomerDetails"); ?>',
                            type: 'POST',
                            data: {
                                "user": user,
//                            "currncy":currncy,
                            },
                            success: function (data) {
                                var json_value = JSON.parse(data);
//                            alert(json_value[2][0]);
                                document.getElementById('address').value = json_value[0][0]['address'];
                                document.getElementById('deliverDestination').value = json_value[0][0]['address'];
                                document.getElementById('currency').value = json_value[0][0]['carancy'];
//                            var rate=;
                                document.getElementById('rate').value = json_value[0][0]['rate'];
                                document.getElementById('terms').value = json_value[0][0]['terms'];
                                var txtNetDu = json_value[0][0]['due'];
                                var dys = parseInt(txtNetDu);
                                if (dys == '' || dys <= 0) {

                                } else {
                                    addDays(date, dys);
                                }
                                refreshAllSelect();
                            }

                        });
//                    getRate();
                    }
                }

                function loadJobNo(){

                    if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                        $("#selLoad").html("<option value=''></option>");
                        
                        var user = document.getElementById('venName').value;

                        $.ajax({
                            url: '<?php echo base_url("Issue_note_controll/LoadJobNoList"); ?>',
                            type: 'POST',
                            data: {
                                "user": user,
                            },
                            success: function (data) {
                                var json_value = JSON.parse(data);
                                
                                for (let x = 0; x < json_value.length; x++) {
                                    // alert(json_value[x]['jobNo']);
                                    $("#selLoad").append("<option value="+json_value[x]['jobNo']+">"+json_value[x]['jobNo']+"</option>");
                                }
                                
                                // refreshAllSelect();
                            }

                        });
                    }
                }

                function loadJobCard(){
                    var cusName = document.getElementById('venName').value;
                    var jobNo = document.getElementById('selLoad').value;

                    $.ajax({
                        url: "<?php echo base_url("Ajax_load_controller/get_job_card_list"); ?>",
                        type: 'POST',
                        data: {
                            "cusName": cusName,
                            "jobNumber":jobNo
                        },
                                
                        success: function (data) {
                            $("#joborder_List").html('');
                            var json_value  =   JSON.parse(data);

                            var invoice_list    =   "";
                            var j=0;
                            for(var i=0;i<json_value.length;i++){
                                invoice_list    +=  "<tr>";
                                invoice_list    +=  "<td style='text-align:center;'>"+json_value[i]['serialNo']+"</td>";
                                invoice_list    +=  "<td>"+json_value[i]['cusName']+"</td>";
                                invoice_list    +=  "<td style='text-align:right;'>"+accounting.formatNumber(json_value[i]['totalAmount4'],2,",")+"</td>";
                                // invoice_list    +=  '<td style="text-align:center;"><button type="button" onclick="loadInvoiceData(this.id);" class="btn bg-maroon" id="'+json_value[i]['id']+'" style="width:80%;" data-dismiss="modal">Load</button></td>';
                                invoice_list += '<td style="text-align:center;"><input onclick="" type="checkbox" id="chk' + i + '"></td>';
                                invoice_list    +=  "<td><input type='hidden' value='"+json_value[i]['serialNo']+"' id='serialno_" + i + "' name='serialno_" + i + "'/></td>";
                                invoice_list    +=  "</tr>";
                                j++;
                            }
                            $("#listTblLength").val(j);
                            $("#jobOrder").modal('show');
                            $("#joborder_List").html(invoice_list);
                        }
                    });
                }

                function loadInvoiceData(idd) {
                    var arrSerialNo = new Array();
                    var tableSize = document.getElementById('listTblLength').value;
                    
                    var slctd = "";
                    for (var i = 0; i < tableSize; i++) {
                      
                        if (document.getElementById('chk' + i).checked === true) {
                            
                            var serial = document.getElementById('serialno_' + i).value;
                           
                            // alert(serial);
                            if (slctd == '') {
                                get_job_order_header(i);
                            //     // get_job_order_mid(i);
                            }
                            get_job_card_grid(i);
                            arrSerialNo[i] = serial;
                            slctd = "true";
                        } 
                        // else {
                        //     continue;
                        // }
                    }

                    // get_job_order_header();
                    // get_job_order_mid(idd);
                    // get_job_order_grid(idd);
                }

                function get_job_order_header(idd) {
                var serial_no = document.getElementById("serialno_" + idd).value;
               
                if (serial_no == '') {
                    $("#errorMsg").modal('show');
                    $("#error_msg").html('<h3>Please select again</h3>');
                } else {
                    $.ajax({
                        url: "<?php echo base_url("Ajax_load_controller/get_job_card_header"); ?>",
                        type: 'POST',
                        data: {
                            "id": idd,
                            "serial_no": serial_no,
                        },
                        success: function(data) {

                            var json_values = JSON.parse(data);

                            $("#shipVia").val(json_values['vehicleNo']);
                            // $("#memo").val(json_values['memo']);
                            // $("#address").val(json_values['Address']);
                            // $("#job_no2").val(json_values['jobno2']);

                            // $("#nbt").val(json_values['cmb2']);
                            // $("#vat").val(json_values['cmb1']);

                            // var jobid = serial_no+',';
                            // $("#job_order_id").append(jobid);
                        }
                    });
                }
            }

            function get_job_order_mid(idd) {
                var serial_no = document.getElementById("serialno_" + idd).value;
                // var loadtype = document.getElementById("loadtype_" + idd).value;
                if (serial_no == '') {
                    $("#errorMsg").modal('show');
                    $("#error_msg").html('<h3>Please select again</h3>');
                } else {
                    $.ajax({
                        url: "<?php echo base_url("Ajax_load_controller/get_job_order_mid"); ?>",
                        type: 'POST',
                        data: {
                            "id": idd,
                            "serial_no": serial_no,
                            "loadtype": loadtype
                        },
                        success: function(data) {

                            var json_values = JSON.parse(data);

                            $("#orderBy").val(json_values['order_by']);
                            // $("#chackedBy").val(json_values['checked_by']);
                            // $("#byer").val(json_values['buyer']);
                            // $("#shipVia").val(json_values['ship_via']);
                            // $("#pono").val(json_values['po_no']);
                            // $("#other3").val(json_values['other3']);
                            // $("#jobNo").val(json_values['job_no']);
                            // $("#attent").val(json_values['attent']);
                            // $("#terms").val(json_values['terms']);

                            // $("#duedate").datepicker("setDate", json_values['due_date'])
                            // $("#expectdate").datepicker("setDate", json_values['expected'])

                            // $("#deliverTo").val(json_values['deliver_to']);
                            // $("#fob").val(json_values['FOB']);
                            // $("#other1").val(json_values['other1']);
                            // $("#other2").val(json_values['other2']);
                            // $("#job_order_id_div").removeClass('hidden');
                            // $("#job_order_id").val(json_values['serialNo']);
                            // $("#make_model").val(json_values['make_model']);
                            // $("#chasis_no").val(json_values['chasis_no']);
                            // $("#engine_no").val(json_values['engine_no']);
                            // $("#year_of_manuf").val(json_values['year_of_manuf']);
                            // $("#LastMileage").val(json_values['LastMileage']);

                            $(".date-picker").datepicker();
                        }
                    });
                }
            }

            function get_job_card_grid(idd) {
                //addLineNew
                var serial_no = document.getElementById("serialno_" + idd).value;
                var jobNo = $('#selLoad').val();
                if (serial_no == '') {
                    $("#errorMsg").modal('show');
                    $("#error_msg").html('<h3>Please select again</h3>');
                } else {
                    $.ajax({
                        url: "<?php echo base_url("Ajax_load_controller/get_job_card_items"); ?>",
                        type: 'POST',
                        data: {
                            "id": idd,
                            "serial_no": serial_no,
                        },
                        success: function(data) {

                            var json_values = JSON.parse(data);

                            if (json_values != '') {
                                $('#txtJobNo').val(jobNo);
                            }

                            // var tableSize = $('#my_data_table_3 tbody tr').length;
                            // for (var i = 0; i < tableSize; i++) {
                            //     $('#itemCode_se' + i).val('');
                            //     $(".selectize").select2();
                            //     $('#itemCode_se' + i).parents('tr').hide();
                            // }
                            //     for(var i =0;i<json_values.length;i++){

                            //         var item_name       =   json_values[i]['item'];
                            //         var qty             =   json_values[i]['qty'];
                            //         var descitem        =   json_values[i]['desc'];
                            //         var rate            =   json_values[i]['rate'];
                            //         var discount_rate   =   json_values[i]['discount_rate'];
                            //         var discount        =   json_values[i]['discount'];
                            //         var site_grid       =   json_values[i]['site'];
                            //         var class_grid      =   json_values[i]['class'];
                            //         var unit_grid       =   json_values[i]['unit'];
                            //         var item_type       =   json_values[i]['itemType'];
                            //         var gridID          =   json_values[i]['gridID'];

                            //         addLineNew(item_name,qty,rate,discount_rate,discount,class_grid,site_grid,unit_grid,item_type,gridID,descitem)

                            //     }
                            //     refreshAllSelect();
                            // }
                            for (var i = 0; i < json_values.length; i++) {
                                
                                var item_name = json_values[i]['item'];
                                var qty = json_values[i]['qty'];
                                var descitem = json_values[i]['desc'];
                                var rate = json_values[i]['rate'];
                                var discount_rate = json_values[i]['discount_rate'];
                                var discount = json_values[i]['discount'];
                                var site_grid = json_values[i]['site'];
                                var class_grid = json_values[i]['class'];
                                var unit_grid = json_values[i]['unit'];
                                var item_type = json_values[i]['itemType'];
                                var gridID = json_values[i]['gridID'];

                                var item = $("#itemCode_se" + i).val();
                                if (i < 2 && item == '') {
                                    $("#itemCode_se" + i).val(item_name);
                                    $("#desc_td" + i).val(descitem);
                                    $("#qty_txt" + i).val(qty);
                                    $("#qty_txt" + i).attr('max', qty);
                                    $("#rate_txt" + i).val(accounting.formatNumber(rate, 2));
                                    $("#discountRate_txt" + i).val(accounting.formatNumber(discount_rate, 2));
                                    $("#discount_td" + i).val(accounting.formatNumber(discount, 2));
                                    $("#class_se" + i).val(class_grid);
                                    $("#site_se" + i).val(site_grid);
                                    $("#unit_se" + i).val(unit_grid);
                                    $("#itm_type_txt" + i).val(item_type);
                                    $("#up_" + i).val(gridID);
                                    $("#serial_" + i).val(serial_no);
                                    // $("#loadform" + i).val(loadtype);
                                    $('#itemCode_se' + i + ' option:not(:selected)').attr('disabled', true);
                                    tblFooterDetails();
                                    getOnHand(i);
                                    calcAmount(i);
                                    addNewClass();
                                    addNewSite();
                                    // refreshAllSelect();
                                    $('.selectize').select2();
                                } else {
                                    addLineNew(item_name, qty, rate, discount_rate, discount, class_grid, site_grid, unit_grid, item_type, gridID, descitem, serial_no);
                                }
                            }
                            // refreshAllSelect();
                        }
                    });
                }
            }

            function addLineNew(item_name, qty, rate, discount_rate, discount, class_grid, site_grid, unit_grid, item_type, gridID, descitem, serial_no){
                item_row++;

                    $('#tblRowCounting1').html(item_row);
                    $('#tblRowCounting2').html(item_row);

                    var table = document.getElementById("my_data_table_3");
                    var row = table.insertRow(item_row);
                    $("#my_data_table_3 tbody").append(row);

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

                    <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                            cell7.hidden=true;
                                <?php }?>
                    cell7.hidden=true;
                    var cell8 = row.insertCell(7);
                    cell8.id = 'totAmout_t' + (item_row - 1);

                     <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                            cell8.hidden=true;
                                <?php }?>
                    cell8.hidden=true;
                    var cell9 = row.insertCell(8);
                    var cell10 = row.insertCell(9);
                     <?php if($cusHList[0]->class=="1"){ ?><?php }else{?>
                            cell10.hidden=true;
                                <?php }?>
                    var cell11 = row.insertCell(10);
                     <?php if($cusHList[0]->site=="1"){ ?><?php }else{?>
                            cell11.hidden=true;
                                <?php }?>
                    var cell12 = row.insertCell(11);
                     <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?>
                            cell12.hidden=true;
                                <?php }?>

                    var cell13 = row.insertCell(12);
                    cell13.style = 'text-align:center;';

					var cell14 = row.insertCell(13);
                    var cell15 = row.insertCell(14);
                    cell14.hidden   =   true;
                    cell15.hidden   =   true;

                    <?php if($this->serialTracking){?>
                    var cell16 = row.insertCell(15);
                    <?php } ?>

                    cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='itemCode_se" + (item_row - 1) + "'   style='width: 100%'  onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><?php
                                            $item = $itemCmbData['rowCount'];
                                            for ($j = 0; $j < $item; $j++) {
                                                ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>"; //onfocus='setItem(" + (item_row - 1) + ")'
                    cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width:100%;height:30px;'  ></textarea>";
					cell3.innerHTML = "<input type='text' readonly='' name='onHand_input" + (item_row - 1) + "' class='form-control-sm ab' id='onHand_input" + (item_row - 1) + "'  style='width: 100%;text-align:center' onchange='footerTotAmount(" + (item_row - 1) + ");'/> ";


				   cell4.innerHTML = "<input type='number' step='any'  class='form-control-sm' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width: 100%;text-align: center;' min='0' onchange='calcAmount(" + (item_row - 1) + ")' >";
                    cell5.innerHTML = "<input type='number' step='any' class='form-control-sm' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width:100%;text-align: right;' onblur='setThousondSelaratorsForGridFeild(\"rate_txt" + (item_row - 1) + "\")' onchange='calcAmount(" + (item_row - 1) + ")'>";
                    cell6.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width:100%;text-align: right;' onblur='dataTBLsetDecimal_amount(" + (item_row - 1) + ")' onchange='calcRate(" + (item_row - 1) + ")'>";
                    cell7.innerHTML = "<input type='number' step='any'  class='form-control-sm' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width:100%;text-align: right;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
                    cell8.innerHTML = "<input type='text' class='form-control-sm' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width:100%;text-align: right;' readonly> ";
                    cell9.innerHTML = "<input type='text' class='form-control-sm' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width:100%;;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' >";
                    cell10.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab selectize' id='class_se" + (item_row - 1) + "'  style='width: 100%;height: 26px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                    cell11.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab selectize' id='site_se" + (item_row - 1) + "'  style='width: 100%;height: 26px;'  onchange='getOnHand("+ (item_row - 1) +");' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                    cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control-sm ab' id='unit_se" + (item_row - 1) + "'  style='width: 50px' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
                    cell13.innerHTML = "<td class='text-blue' style='text-align:center !important;'> <button type='button'onclick='deleteTableRow(" + item_row + ")'; ><i class='fa fa-trash fa-lg text-blue'> </i></button></td>";

					cell14.innerHTML = "<input type='text'  class='form-control-sm hide' name='itm_type_txt" + (item_row - 1) + "' id='itm_type_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' ><input type='text'  class='form-control-sm' name='up_" + (item_row - 1) + "'  id='up_" + (item_row - 1) + "' style='text-align: right;' value='"+gridID+"'><input type='text'  class='form-control-sm' name='serial_" + (item_row - 1) + "'  id='serial_" + (item_row - 1) + "' style='text-align: right;' value='"+serial_no+"'>";

                    cell15.innerHTML = "<input type='text'  class='form-control-sm hide' name='itm_orderpoint_txt" + (item_row - 1) + "' id='itm_orderpoint_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' >";

                    <?php if($this->serialTracking){?>
                    cell16.innerHTML    =   '<button onclick="selectSerial(' + (item_row - 1) + ');" type="button" name="serial_add' + (item_row - 1) + '"  id="serial_add' + (item_row - 1) + '" class="btn btn-info btn-flat"><i class="fa fa-plus"></i></button> <input type="hidden" name="serial_list' + (item_row - 1) + '" id="serial_list' + (item_row - 1) + '" /><input type="hidden" name="serialized_' + (item_row - 1) + '" id="serialized_' + (item_row - 1) + '" />';
                    <?php } ?>


                    $('#rowCount').val(item_row);
					cell5.hidden = true;
                    cell6.hidden = true;
                    cell9.hidden = true;

                    $("#itemCode_se" + (item_row - 1)).val(item_name);
                    $("#desc_td" + (item_row - 1)).val(descitem);
                    $("#qty_txt" + (item_row - 1)).val(qty);
                    $("#qty_txt" + (item_row - 1)).attr('max', qty);
                    $("#rate_txt" + (item_row - 1)).val(accounting.formatNumber(rate, 2));
                    $("#discountRate_txt" + (item_row - 1)).val(accounting.formatNumber(discount_rate, 2));
                    $("#discount_td" + (item_row - 1)).val(accounting.formatNumber(discount, 2));
                    $("#class_se" + (item_row - 1)).val(class_grid);
                    $("#site_se" + (item_row - 1)).val(site_grid);
                    $("#unit_se" + (item_row - 1)).val(unit_grid);
                    $("#itm_type_txt" + (item_row - 1)).val(item_type);
                    $("#up_" + (item_row - 1)).val(gridID);
                    $("#serial_" + (item_row - 1)).val(serial_no);
                    // $("#loadform" + i).val(loadtype);
                    $('#itemCode_se' + (item_row - 1) + ' option:not(:selected)').attr('disabled', true);

                    tblFooterDetails();
                    getOnHand(item_row - 1);
                    calcAmount(item_row - 1);

                    $('.selectize').select2();
            }
                
                function addNewClass() {
                    if ($("#class :selected").text() == 'Add New') {
                        document.getElementById('lblClassDetails').innerHTML = '';
                        $('#ClassModal').modal('show');
                    }
                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    var clz = $("#class :selected").text();
//                            alert(tableSize);


                    for (var i = 0; i < tableSize; i++) {
                        var items = document.getElementById('itemCode_se' + i).value;
//                        alert(objDDl);

                        if (items != "")
                        {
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
                        data: {
                        },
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
//                                    $(".items" + no).html(str);
                        }
                    });
                }
                function getDataTblOtherDetails(no) {
                    var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                          var tableSize = $('#my_data_table_3 tbody tr').length;
                    if(no==tableSize-1){
                        addNewLine();
                    }
                    if(cmbSelectVal != '') {

                        $.ajax({
                            url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
                            type: 'POST',
                            data: {
                                "cmbSelectVal": cmbSelectVal,
                            },
                            success: function (data) {
                                var json_value = JSON.parse(data);
                                document.getElementById('rate_txt' + no).value = json_value[0]['percost'];
                                document.getElementById('class_se' + no).value = json_value[0]['class'];
                                document.getElementById('site_se' + no).value = json_value[0]['site'];
                                document.getElementById('qty_txt' + no).value = 1;

                                document.getElementById('itm_type_txt' + no).value = json_value[0]['itemType'];
                                document.getElementById('itm_orderpoint_txt' + no).value = json_value[0]['inventaryLable'];
                                <?php
                                if($this->serialTracking){?>
                                document.getElementById('serialized_' + no).value = json_value[0]['serialized'];
                                <?php } ?>
                                document.getElementById('desc_td' + no).value = json_value[0]['perDescription'];
                                document.getElementById('discount_td' + no).value = json_value[0]['discount'];
                                tblFooterDetails();
                                getOnHand(no);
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
//                            alert(json_value[0]['percost']);
                        document.getElementById('rate_txt' + no).value = '';
                        document.getElementById('unit_se' + no).value = '';
                        <?php
                        if($this->serialTracking){?>
                        document.getElementById('serialized_' + no).value = '';
                        <?php } ?>
                        refreshAllSelect();
                    }
                }
                var qty;
                function calcAmount(no) {
                    var qty = $('#qty_txt' + no).val();
                    var rate = $('#rate_txt' + no).val();
                    var res = qty * rate;
//                    res = parseFloat(res).toFixed(2);
//                    $('#amount_txt' + no).val(res);
                    document.getElementById('amount_txt' + no).value = res.toLocaleString('en-US', {minimumFractionDigits: 2});
//                    dataTBLsetDecimal_amount(no);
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
                    qty = $('#qty_txt' + no).val();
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
                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    //                    alert(tableSize);
                    for ($i = 0; $i < tableSize; $i++) {
                        var totDidc = document.getElementById('discount_td' + $i).value;
                        if (totDidc != '') {
                            discount += parseFloat(totDidc.replace(/[^0-9-.]/g, ''));
                        } else {
                            continue;
                        }
                    }
                    $('#discount').val(discount.toLocaleString('en-US', {minimumFractionDigits: 2}));
                }

                function calculateDiscount(no) {
                    var amount = $('#amount_txt' + no).val();
                    amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    var disRate = $('#discountRate_txt' + no).val();
                    var prsentage = disRate / 100;
                    var res = amount * prsentage;
                    document.getElementById('discount_td' + no).value = res;
                    calcTotol(no);
                    footerTotAmount();
                    footerDiscount();
                }
                function calcTotol(no) {
                    var amount = $('#amount_txt' + no).val();
                    amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    var discount = document.getElementById('discount_td' + no).value;
                    var res = amount - discount;
                    document.getElementById('totAmout_td' + no).value = res.toLocaleString('en-US', {minimumFractionDigits: 2});
                }
                function footerTotAmount() {
                    var total = 0;
                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    //                    alert(tableSize);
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

                //                var totAmo=$('#totAmount').text();
                function calculateNbt() {
                    var totAmo = document.getElementById('totAmount').value;
                    //                    alert(totAmo);
                    var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));
                    var nbtPrsent = $('#nbt').val();
                    var prsrntage = nbtPrsent / 100;
                    var nbt = tot * prsrntage;
                    nbt     =   RoundNum(nbt,2);
                    $('#txtNbt').val(nbt.toFixed(2));
                    $('#nbtTotal').val(nbt.toFixed(2));
                    var subTot = nbt + tot;
                    $('#subTot').val(subTot.toFixed(2));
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
                    vat     =   RoundNum(vat,2);
                    $('#txtVat').val(vat.toFixed(2));
                    $('#vatAmount').val(vat.toFixed(2));
                    var vatTot = vat + tot;
                    $('#txtTot').val(vatTot.toFixed(2));
                    addNewVAT();
                }




                var item_row = 2;
                $('#addLines').click(function () {
                    addNewLine();
                });
                function addNewLine() {
                    item_row++;

                    $('#tblRowCounting1').html(item_row);
                    $('#tblRowCounting2').html(item_row);

                    var table = document.getElementById("my_data_table_3");
                    var row = table.insertRow(item_row);
                    $("#my_data_table_3 tbody").append(row);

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

                    <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                            cell7.hidden=true;
                                <?php }?>
                    cell7.hidden=true;
                    var cell8 = row.insertCell(7);
                    cell8.id = 'totAmout_t' + (item_row - 1);

                     <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                            cell8.hidden=true;
                                <?php }?>
                    cell8.hidden=true;
                    var cell9 = row.insertCell(8);
                    var cell10 = row.insertCell(9);
                     <?php if($cusHList[0]->class=="1"){ ?><?php }else{?>
                            cell10.hidden=true;
                                <?php }?>
                    var cell11 = row.insertCell(10);
                     <?php if($cusHList[0]->site=="1"){ ?><?php }else{?>
                            cell11.hidden=true;
                                <?php }?>
                    var cell12 = row.insertCell(11);
                     <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?>
                            cell12.hidden=true;
                                <?php }?>

                    var cell13 = row.insertCell(12);
                    cell13.style = 'text-align:center;';

					var cell14 = row.insertCell(13);
                    var cell15 = row.insertCell(14);
                    cell14.hidden   =   true;
                    cell15.hidden   =   true;

                    <?php if($this->serialTracking){?>
                    var cell16 = row.insertCell(15);
                    <?php } ?>

                    cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='itemCode_se" + (item_row - 1) + "'   style='width: 100%'  onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><?php
                                            $item = $itemCmbData['rowCount'];
                                            for ($j = 0; $j < $item; $j++) {
                                                ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>"; //onfocus='setItem(" + (item_row - 1) + ")'
                    cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width:100%;height:30px;'  ></textarea>";
					cell3.innerHTML = "<input type='text' readonly='' name='onHand_input" + (item_row - 1) + "' class='form-control-sm ab' id='onHand_input" + (item_row - 1) + "'  style='width: 100%;text-align:center' onchange='footerTotAmount(" + (item_row - 1) + ");'/> ";


				   cell4.innerHTML = "<input type='number' step='any'  class='form-control-sm' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width: 100%;text-align: center;' min='0' onchange='calcAmount(" + (item_row - 1) + ")' >";
                    cell5.innerHTML = "<input type='number' step='any' class='form-control-sm' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width:100%;text-align: right;' onblur='setThousondSelaratorsForGridFeild(\"rate_txt" + (item_row - 1) + "\")' onchange='calcAmount(" + (item_row - 1) + ")'>";
                    cell6.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width:100%;text-align: right;' onblur='dataTBLsetDecimal_amount(" + (item_row - 1) + ")' onchange='calcRate(" + (item_row - 1) + ")'>";
                    cell7.innerHTML = "<input type='number' step='any'  class='form-control-sm' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width:100%;text-align: right;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
                    cell8.innerHTML = "<input type='text' class='form-control-sm' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width:100%;text-align: right;' readonly> ";
                    cell9.innerHTML = "<input type='text' class='form-control-sm' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width:100%;;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' >";
                    cell10.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100%;height: 26px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                    cell11.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width: 100%;height: 26px;'  onchange='getOnHand("+ (item_row - 1) +");' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                    cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control-sm ab' id='unit_se" + (item_row - 1) + "'  style='width: 50px' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
                    cell13.innerHTML = "<td class='text-blue' style='text-align:center !important;'> <button type='button'onclick='deleteTableRow(" + item_row + ")'; ><i class='fa fa-trash fa-lg text-blue'> </i></button></td>";

					cell14.innerHTML = "<input type='text'  class='form-control-sm hide' name='itm_type_txt" + (item_row - 1) + "' id='itm_type_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' >";

                    cell15.innerHTML = "<input type='text'  class='form-control-sm hide' name='itm_orderpoint_txt" + (item_row - 1) + "' id='itm_orderpoint_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' >";

                    <?php if($this->serialTracking){?>
                    cell16.innerHTML    =   '<button onclick="selectSerial(' + (item_row - 1) + ');" type="button" name="serial_add' + (item_row - 1) + '"  id="serial_add' + (item_row - 1) + '" class="btn btn-info btn-flat"><i class="fa fa-plus"></i></button> <input type="hidden" name="serial_list' + (item_row - 1) + '" id="serial_list' + (item_row - 1) + '" /><input type="hidden" name="serialized_' + (item_row - 1) + '" id="serialized_' + (item_row - 1) + '" />';
                    <?php } ?>


                    $('#rowCount').val(item_row);
					cell5.hidden = true;
                    cell6.hidden = true;
                    cell9.hidden = true;

                    $('.selectize').select2();
                };
                $('.selectize').select2();
                function refreshPage() {
                    window.parent.location = window.parent.location.href;
                }
                function deleteTableRow(num) {
//                            alert(num);
                    if (num < 3) {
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
                        tblFooterDetails();
                        footerTotAmount();
                        // calcAmount(no)
                        $('.selectize').select2();;
                        refreshAllSelect();


                    } else {
                        document.getElementById("my_data_table_3").deleteRow(+num);
                        item_row--;
                        $('#rowCount').val(item_row);
                        tblFooterDetails();
                        footerTotAmount();
                        refreshAllSelect();
//                            calcAmount(no);
                    }
                }
                function tblFooterDetails() {
                    var qty = 0;
                    var amount = 0;
                    var v2 = 0;
                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    for (var i = 0; i < tableSize; i++) {
                        if ($('#itemCode_se' + i).val() == '' || $('#itemCode_se' + i).val() == null) {
                            continue;
                        } else {
                            var val1 = $('#qty_txt' + i).val();
                            var amount1 = $('#amount_txt' + i).val();
//                            amount1.replace(/[^0-9-.]/g, '');
                            amount += parseInt(amount1.replace(/[^0-9-.]/g, ''));
                            qty += parseInt(val1);

                        }
                    }
//                    alert(qty);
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
                    var amount = document.getElementById('amount_txt' + no).value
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
                    alert(nbtTot);
                    $('#nbtTotal').val(nbtTot);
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
                    if(isNaN(days)){days=0;}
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
                    var cdt = document.getElementById("crid_lim_mod").value;
//                           cdt=accounting.formatMoney(cdt);
                    document.getElementById("crid_lim_mod").value = '';
                    cdt = accounting.formatNumber(cdt, 2, ",");
                    document.getElementById("crid_lim_mod").value = cdt;
//                            alert(cdt);
                }

            </script>


            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
        </div> <!--/.box  comment By Dilan-->

    </section><!-- /.content -->
</div>
<!--/.content-wrapper-->

    <script>
        var lockdate="";
        var locked="";

        <?php if(isset($this->lockeddate[0])){
        echo "lockdate='".$this->lockeddate[0]->lockdate."';";
        echo "locked='".$this->lockeddate[0]->status."';";
        }
        ?>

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


        function updateAllonHand() {

                        var tableSize = $('#my_data_table_3 tbody tr').length;
                        //                    alert(tableSize);
                        for ($i = 0; $i < tableSize; $i++) {


                            getOnHand($i);
                        }

                    }

                    function getOnHand(no) {


                        var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                        var site = document.getElementById('site_se' + no).value;
                        $.ajax({
                            url: '<?php echo base_url("Get_item_data/getOnHandSite"); ?>?id=' + cmbSelectVal + '&site=' + site,
                            type: 'GET',
                            success: function (data) {
                                document.getElementById('onHand_input' + no).value = data;
                                if (document.getElementById('itm_type_txt' + no).value == "Service") {
                                    document.getElementById('qty_txt' + no).max = false;
                                } else {
                                    document.getElementById('qty_txt' + no).max = data;
                                }


                            }
                        });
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
    </script>

    <div id="errorModal2" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">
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

<div class="modal fade" id="jobOrder" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Select Job Cards </h4>
            </div>
            <div class="modal-body" id="joborderlist11">
                <table aria-describedby="my_data_table_info" role="grid" id="my_data_table" name="purches_requestion"
                        class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">

                    <thead style="background-color: white;">
                    <tr role="row">
                        <th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 169px;"
                            colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting_asc">Serial No
                        </th>
                        <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1"
                            aria-controls="my_data_table" tabindex="0" class="sorting">Name
                        </th>
                        <th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1"
                            rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Total Value
                        </th>

                        <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1"
                            aria-controls="my_data_table" tabindex="0" class="sorting">Select
                        </th>
                        <th hidden></th>
                    </tr>
                    </thead>
                    <tbody id="joborder_List">


                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <input type="hidden" name="listTblLength" id="listTblLength" value="">
                <button type="button" onclick="loadInvoiceData();" class="btn bg-maroon" id="load_jo" data-dismiss="modal">Load Job Card</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
