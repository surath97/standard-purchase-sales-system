
<!-- Content Wrapper. Contains page content -->
<!--energy
server-->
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

    .control-label {
        font-size: 14px !important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 class="col-md-2">
            <i class="fa fa-briefcase"></i>
            Estimate
            <!--<small>it all starts here</small>-->
        </h1>
        <div class="col-md-8">
        <?php
        $success_msg = $this->session->flashdata('success_msg');
        $error_msg = $this->session->flashdata('error_msg');
        
        if (!empty($success_msg) || !empty($error_msg)) {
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
        </div>
        <a href="#" class="pull-right" style="margin-top: -5px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
    <br><br>
    </section>


    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <!--<div class="box">-->
        
        <div class="box box-primary box-body well">
            <!--***********************Start creating your amazing application!**********************-->
            <form autocomplete="off" id="invoice" class="form-horizontal "
                  action="<?php echo base_url('customer_controll/estimate_controll/submitForm'); ?>" method="post"
                  onsubmit="return checkEmptyFielss();" onkeypress="return event.keyCode != 13;">
                <div class="box  col-sm-10 well">
                    <input type="hidden" value="Invoice" name="format" id="format">
                    <div class="box-header with-border well">
                        <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                        <div class="">
                            <?PHP
                            if($this->dateControlForm[8]->form == 'Estimate'){

                                $backDate = $this->dateControlForm[8]->backDate;
                                $forwardDate = $this->dateControlForm[8]->forwardDate;
                                $isCheckckb = $this->dateControlForm[8]->isCheckckb;
                            }else{

                                $backDate =0;
                                $forwardDate =0;
                                $isCheckckb =0;
                            }
                            ?>
                            <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->
                            <div class="col-sm-12 row" style="margin-top: -10px;">
                                <!--<div class="col-sm-4">-->
                                <div class="col-sm-4" style="margin-left: -10px;">
                                    <div class="form-group-sm col-sm-12 ">
                                        <label for="venName" class=" control-label">Customer Name&nbsp;<span
                                                style="color:red;">*</span> </label>
                                        <!--<div class="col-sm-8  ">-->
                                        <select name="venName" id="venName" class="form-control selectize" required=""
                                                onchange="addNewVender()">
                                            <option></option>
                                            <option value="AddNew">Add New</option>
                                            <option value="">Customer Search</option>
                                            <?php
                                            foreach ($customerList as $list) {
                                                ?>
                                                <option
                                                    value="<?php echo $list->customer; ?>"><?php echo $list->customer; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <?php echo form_error('venName'); ?>
                                        <!--</div>-->
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div
                                        class="<?php if ($cusHList[0]->class == "1") { ?>form-group-sm col-sm-12 row <?php } else { ?> hidden<?php } ?>">
                                        <label for="clz"
                                               class=" control-label"><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php } else {
                                                echo htmlentities($cusHList[0]->classtitle);
                                            } ?></label>
                                        <!--<div class="col-sm-8">-->
                                        <select name="class" id="class" class="form-control" onchange="addNewClass()">
                                            <option></option>
                                            <!--<option>Add New</option>-->
                                            <?php
                                            foreach ($classList as $clases) {
                                                ?>

                                                <option
                                                    <?php if($this->companyInfo['pref_class']==$clases->className){echo "selected";}?> value="<?php echo $clases->className; ?>"><?php echo $clases->className; ?></option>

                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <?php echo form_error('class'); ?>

                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div
                                        class="form-group-sm col-sm-12 row <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">

                                        <label for="site"
                                               class="control-label"><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php } else {
                                                echo htmlentities($cusHList[0]->sitetitle);
                                            } ?> <font color="red"><?php if ($this->siteValidate == 1) {
                                                    echo "";
                                                } ?></font> </label>
                                        <!--<div class="col-sm-8">-->
                                        <select name="site" id="site" class="form-control"
                                                onchange="addNewSite();updateAllonHand();" <?php if ($this->siteValidate == 1) {
                                            echo "";
                                        } ?> >
                                            <option></option>
                                            <!--<option>Add New</option>-->
                                            <?php if ($_SESSION['session_user_data']['userAssignSite'] > 0) { ?>
                                                <!--<option disabled="true">Add New</option>-->
                                            <?php } else { ?>
                                                <!--<option>Add New</option>-->

                                            <?php } ?>
                                            <?php foreach ($siteList as $sites) { ?>
                                                <option
                                                    <?php if($this->companyInfo['pref_site']==$sites->siteName){echo "selected";}?> value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <?php echo form_error('site'); ?>
                                        <!--</div>-->
                                    </div>
                                </div>

                                <div class="col-sm-2 row pull-right " style="padding: 0px;">
                                    <div class="form-group-sm">
                                        <label for="loadFrom" class="col-sm-2 control-label">Load</label>
                                        <div class="col-sm-10">
                                            <select name="transFerTo" id="transFerTo" class="form-control pull-right" onchange="loadJobOrder();">
                                                <option></option>
                                                <option value="jobOrder">Job Order</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!--====================-->
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <div class="col-sm-12">
                        <div class="col-sm-3 row">

                            <div class="form-group-sm col-sm-12">
                                <label for="add" class="control-label">
                                    Address &nbsp;
                                </label>
                                <!--<div class="col-sm-8">-->
                                <textarea id="address" name="address" class="form-control" placeholder="address"
                                          style="width: 171px; height: 84px;"></textarea>
                                <?php // echo form_error('address'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                        <div class="col-sm-3  ">

                            <div class="form-group-sm row col-sm-12">
                                <label for="deliverDestination" class="control-label">
                                    Delivery Destination
                                </label>
                                <!--<div class="col-sm-8">-->
                                <textarea id="deliverDestination" name="deliverDestination" class="form-control"
                                          placeholder="deliver destination"
                                          style="width: 171px; height: 84px;"></textarea>

                            </div>
                        </div>
                        <div class="col-sm-4 ">
                        </div>
                        <div class="col-sm-2 pull-right ">
                            <div class="col-sm-12 pull-right " style="">
                                <div class="form-group-sm">
                                    <label for="serialno" class=" control-label " style="text-align: left;"> EST
                                        No&nbsp;<span style="color:red;"></span></label>
                                    <!--<div class="col-sm-8 ">-->
                                    <div class="">
                                        <input type="text" readonly class="form-control "
                                               style="text-align: right;margin-bottom: 12px;"
                                               value="<?php echo $serialNo; ?>" name="serialno" id="serialno"
                                               placeholder="">

                                    </div>
                                    <?php echo form_error('serialno'); ?>
                                    <!--</div>-->
                                </div>
                                <div class="form-group-sm ">
                                    <label for="date" class=" control-label " style="text-align: right;"> Date
                                        &nbsp;<span style="color:red;"></span></label>
                                    <!--<div class="col-sm-8 ">-->
                                    <div class="">
                                        <input type="text" class="form-control date-picker"
                                               data-date-format="yyyy-mm-dd" readonly value="<?php echo $to; ?>"
                                               name="date" id="date" placeholder="" style="background-color: #FFFFFF;">

                                    </div>
                                    <?php echo form_error('date'); ?>
                                </div>

                            </div>

                        </div>

                    </div>
                    <!--                    ==========================-->
                    <br>
                    <br>
                    <br>
                    <br>
                    <div class="box-header with-border">
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool cols" data-widget="collapse"
                                    data-toggle="tooltip" title="Add Header"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>

                    <div class="box-body ">

                        <div
                            class="<?php if ($cusHList[0]->orderBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="orderBy"
                                   class=" control-label"><?php if ($cusHList[0]->orderBytitle == "") { ?>Order By <?php } else {
                                    echo htmlentities($cusHList[0]->orderBytitle);
                                } ?> </label>
                            <!--<div class="col-sm-8">-->
                            <select name="orderBy" id="orderBy" class="form-control" onchange="addNewOredrBy()">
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
                            <!--</div>-->
                        </div>
                        <div
                            class="<?php if ($cusHList[0]->checkedBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="chackedBy"
                                   class=" control-label"><?php if ($cusHList[0]->checkedBytitle == "") { ?>Checked By <?php } else {
                                    echo htmlentities($cusHList[0]->checkedBytitle);
                                } ?> </label>
                            <br>
                            <select name="chackedBy" id="chackedBy" class="form-control" onchange="addNewCheckBy()">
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
                            <!--</div>-->
                        </div>

                        <div
                            class="<?php if ($cusHList[0]->buyer == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="byer"
                                   class=" control-label"><?php if ($cusHList[0]->buyertitle == "") { ?>Buyer <?php } else {
                                    echo htmlentities($cusHList[0]->buyertitle);
                                } ?> </label>
                            <!--<div class="col-sm-8">-->
                            <select name="byer" id="byer" class="form-control" onchange="addNewByearNew()">
                                <option></option>
                                <option>Add New</option>
                                <?php
                                foreach ($byer as $row) {
                                    ?>

                                    <option
                                        value="<?php echo $row->cusInitial; ?>"><?php echo $row->cusName; ?></option>

                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('byer'); ?>
                            <!--</div>-->
                        </div>


                        <div
                            class="<?php if ($cusHList[0]->shipVia == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="shipVia"
                                   class=" control-label"><?php if ($cusHList[0]->shipViatitle == "") { ?>Ship Via <?php } else {
                                    echo htmlentities($cusHList[0]->shipViatitle);
                                } ?> </label>
                            <!--<div class="col-sm-8">-->
                            <select name="shipVia" id="shipVia" class="form-control" onchange="addShipVia()">
                                <option></option>
                                <option>Add New</option>
                                <?php
                                foreach ($shipVia as $row) {
                                    ?>

                                    <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('shipVia'); ?>
                            <!--</div>-->
                        </div>
                        <!--</div>-->
                        <div
                            class="<?php if ($cusHList[0]->poNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="_pono"
                                   class="control-label"><?php if ($cusHList[0]->poNotitle == "") { ?>PO No <?php } else {
                                    echo htmlentities($cusHList[0]->poNotitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" name="pono" id="pono">
                            <?php echo form_error('pono'); ?>
                            <!--</div>-->
                        </div>
                        <div
                            class="<?php if ($cusHList[0]->other3 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="other3"
                                   class=" control-label"><?php if ($cusHList[0]->other3title == "") { ?>Other 3<?php } else {
                                    echo htmlentities($cusHList[0]->other3title);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" name="other3" id="other3">
                            <?php echo form_error('other3'); ?>
                            <!--</div>-->
                        </div>


                        <div
                            class="<?php if ($cusHList[0]->expDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="_Expectdate"
                                   class=" control-label"><?php if ($cusHList[0]->expDatetitle == "") { ?>Expected Date <?php } else {
                                    echo htmlentities($cusHList[0]->expDatetitle);
                                } ?></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                                <input type="text" class="form-control date-picker" value="<?php echo $to; ?>"
                                       data-date-format="yyyy-mm-dd" name="expectdate" id="expectdate" placeholder="">

                            </div>
                            <?php echo form_error('expectdate'); ?>
                            <!--</div>-->
                        </div>

                        <div
                            class="<?php if ($cusHList[0]->jobNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="jobNo"
                                   class=" control-label"><?php if ($cusHList[0]->jobNotitle == "") { ?>Job No <?php } else {
                                    echo htmlentities($cusHList[0]->jobNotitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <select name="jobNo" id="jobNo" class="form-control" onchange="addJobNo()">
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
                        <div
                            class="<?php if ($cusHList[0]->attent == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="attent"
                                   class=" control-label"><?php if ($cusHList[0]->attenttitle == "") { ?>Attent <?php } else {
                                    echo htmlentities($cusHList[0]->attenttitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" name="attent" id="attent">
                            <?php echo form_error('attent'); ?>
                            <!--</div>-->
                        </div>


                        <div
                            class="<?php if ($cusHList[0]->terms == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="terms"
                                   class=" control-label"><?php if ($cusHList[0]->termstitle == "") { ?>Terms <?php } else {
                                    echo htmlentities($cusHList[0]->termstitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <select name="terms" id="terms" class="form-control" onchange="addTerms_mod_frm()">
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
                        <div
                            class="<?php if ($cusHList[0]->dueDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="_duedate"
                                   class="control-label"><?php if ($cusHList[0]->dueDatetitle == "") { ?>Due Date <?php } else {
                                    echo htmlentities($cusHList[0]->dueDatetitle);
                                } ?></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class=" input-group">
                                <input type="text" class="form-control date-picker" value="<?php echo $to; ?>"
                                       data-date-format="yyyy-mm-dd" name="duedate" id="duedate" placeholder="">

                            </div>
                            <?php echo form_error('duedate'); ?>
                            <!--</div>-->
                        </div>


                        <div
                            class="<?php if ($cusHList[0]->deliverTo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="deliverTo"
                                   class="control-label"><?php if ($cusHList[0]->deliverTotitle == "") { ?>Deliver To <?php } else {
                                    echo htmlentities($cusHList[0]->deliverTotitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" name="deliverTo" id="deliverTo">
                            <?php echo form_error('deliverTo'); ?>
                            <!--</div>-->
                        </div>
                        <div
                            class="<?php if ($cusHList[0]->fob == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="fob"
                                   class=" control-label"><?php if ($cusHList[0]->fobtitle == "") { ?>FOB <?php } else {
                                    echo htmlentities($cusHList[0]->fobtitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" name="fob" id="fob">
                            <?php echo form_error('fob'); ?>
                        </div>
                        <!--                            <div class="form-group-sm row col-sm-12">
                                                            <label for="jobOrderNo" class="control-label">Job Order No&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
                            <?php echo form_error('jobOrderNo'); ?>
                                                            </div>
                                                        </div>-->


                        <div
                            class="<?php if ($cusHList[0]->other1 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="other1"
                                   class=" control-label"><?php if ($cusHList[0]->other1title == "") { ?>Other 1 <?php } else {
                                    echo htmlentities($cusHList[0]->other1title);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" name="other1" id="other1">
                            <?php echo form_error('other1'); ?>
                            <!--</div>-->
                        </div>
                        <div
                            class="<?php if ($cusHList[0]->other2 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                            <label for="_other2"
                                   class=" control-label"><?php if ($cusHList[0]->other2title == "") { ?>Other 2 <?php } else {
                                    echo htmlentities($cusHList[0]->other2title);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" name="other2" id="other2">
                            <?php echo form_error('other2'); ?>
                            <!--</div>-->
                        </div>

                        <div
                            class="form-group-sm  col-sm-2 hidden" id="job_order_id_div">
                            <label for="_other2"
                                   class=" control-label">Job Order No&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" readonly name="job_order_id" id="job_order_id">
                            <?php echo form_error('other2'); ?>
                            <!--</div>-->
                        </div>


                    </div>

                    <!--==================================================================================Table====================================-->

                </div>
                <!--==================================================================================Table====================================-->
                <div class="box-body col-sm-12">
                    <!--                    <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-table fa-fw"></i> Table</h3>
                                        </div> -->
                    <div class=" panel panel-body well ">
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                        <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">
                            <!--max-height: 300px; overflow-y: scroll;-->
                            <table id="my_data_table_3est" name="my_data_table_3invoice"
                                   class="table table-bordered table-striped table-hover table-responsive ">

                                <thead style="background-color: white; " class="form-group-sm">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Description</th>
                                    <th>OnHand</th>
                                    <th>Qty</th>
                                    <th>Rate</th>
                                    <th>Amount</th>
                                    <th <?php //if($cusHList[0]->discount=="1"){ ?><?php //}else{?> <?php //}?>><?php //if($cusHList[0]->discounttitle==""){ ?>Disc&nbsp;%&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>
                                    <th <?php if ($cusHList[0]->discount=="1"){ ?><?php }else{ ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{
                                        echo htmlentities($cusHList[0]->discounttitle);
                                        } ?></th>
                                    <th>Total</th>
                                    <th <?php if ($cusHList[0]->class=="1"){ ?><?php }else{ ?> hidden<?php } ?>><?php if ($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{
                                        echo htmlentities($cusHList[0]->classtitle);
                                        } ?></th>
                                    <th <?php if ($cusHList[0]->site=="1"){ ?><?php }else{ ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{
                                        echo htmlentities($cusHList[0]->sitetitle);
                                        } ?></th>
                                    <th <?php if ($cusHList[0]->unit=="1"){ ?><?php }else{ ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle==""){ ?>Unit&nbsp; <?php }else{
                                        echo htmlentities($cusHList[0]->unittitle);
                                        } ?></th>
                                    <th></th>
                                    <th hidden=""></th>
                                    <!--<th>Action </th>-->
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $item = $itemCmbData['rowCount'];
                                for ($i = 0;
                                $i < 2;
                                $i++) {
                                ?>
                                <tr>
                                    <td id="itemCode_td<?php echo $i; ?>"><select name="itemCode_se<?php echo $i; ?>"
                                                                                  class="form-control-sm items selectize"
                                                                                  id="itemCode_se<?php echo $i; ?>"
                                                                                  style="width: 125px"
                                                                                  onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                            <!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                       ?>');"-->
                                            <!--<td id="itemCode_td<?php // echo $i;                       ?>" ><select name="itemCode_se<?php // echo $i;                       ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                       ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                       ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                       ?>');">  onchange="getDataTblOtherDetails-->
                                            <option></option>
                                            <option value=''>Advance Search</option>

                                            <?php for ($j = 0;
                                            $j < $item;
                                            $j++) { ?>
                                            <option
                                                value="<?php echo $itemCmbData[$j]['value']; ?>"><?php echo $itemCmbData[$j]['text']; ?></option>
                                            <?PHP } ?>


                                        </select></td>
                                    <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>"
                                                                               name="desc_td<?php echo $i; ?>"
                                                                               class="form-control-sm" rows="1"
                                                                               placeholder=""
                                                                               style="font-size: 9"></textarea></td>
                                    <td id="onHand_td<?php echo $i; ?>">
                                        <?php if ($i == 0) { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly=''
                                               name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1"
                                               placeholder="" style="font-size: 9;width:80px;text-align:center"
                                               type="text"/>
                                        <?php } else { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly=''
                                               name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1"
                                               placeholder="" style="font-size: 9;width:80px;text-align:center"
                                               type="text"/>

                                        <?php } ?>
                                    </td>


                                    <td id="qty_td<?php echo $i; ?>"><input type="number" min="0.1" step="0.01"
                                                                            class="form-control-sm"
                                                                            name="qty_txt<?php echo $i; ?>"
                                                                            id="qty_txt<?php echo $i; ?>"
                                                                            style="width: 65px;text-align: center;"
                                                                            onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')" onkeydown="">
                                    </td>
                                    <!--onblur="calcAmount('<?php // echo $i;                                                                         ?>')" calculations(no) -->
                                    <td id="rate_td<?php echo $i; ?>"><input type="text" min="0" step="0.01"
                                                                             class="form-control-sm"
                                                                             name="rate_txt<?php echo $i; ?>"
                                                                             id="rate_txt<?php echo $i; ?>"
                                                                             style="width: 75px;text-align: right;"
                                                                             onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"
                                                                             onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')">
                                    </td>
                                    <!--onblur="calcAmount('<?php // echo $i;                                                                                                                  ?>')" -->
                                    <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                              name="amount_txt<?php echo $i; ?>"
                                                                              id="amount_txt<?php echo $i; ?>"
                                                                              style="width: 75px;text-align: right;"
                                                                              onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')"
                                                                              onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>');">
                                    </td>
                                    <!--onblur="calcRate('<?php // echo $i;                                                                                 ?>')"-->
                                    <td <?php if ($cusHList[0]->discount=="1"){ ?><?php }else{ ?> hidden<?php } ?>
                                        id="disRate_td<?php echo $i; ?>"><input type="number" min="0" step="0.01"
                                                                                class="form-control-sm"
                                                                                name="discountRate_txt<?php echo $i; ?>"
                                                                                id="discountRate_txt<?php echo $i; ?>"
                                                                                style="width: 85px;text-align: center;"
                                                                                onchange="calculateDiscount('<?php echo $i; ?>')">
                                    </td><!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->
                                    <td <?php if ($cusHList[0]->discount=="1"){ ?><?php }else{ ?> hidden<?php } ?>
                                        id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                                name="discount_td<?php echo $i; ?>"
                                                                                id="discount_td<?php echo $i; ?>"
                                                                                style="width: 75px;text-align: right;"
                                                                                onblur="discountTo_calcTotal('<?php echo $i; ?>')"
                                                                                onkeypress="return AllowNumericOnly(event)"
                                                                                readonly></td>
                                    <td id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                                name="totAmout_td<?php echo $i; ?>"
                                                                                id="totAmout_td<?php echo $i; ?>"
                                                                                style="width: 100px;text-align: right;"
                                                                                readonly></td>
                                    <td <?php if ($cusHList[0]->class=="1"){ ?><?php }else{ ?> hidden<?php } ?>
                                        id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>"
                                                                               class="form-control-sm ab"
                                                                               id="class_se<?php echo $i; ?>"
                                                                               style="width: 100px;height:26px;">
                                            <option> </option>
                                            <?PHP
                                            foreach ($classList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                            <?PHP
                                            }
                                            ?>
                                        </select></td>
                                    <td <?php if ($cusHList[0]->site=="1"){ ?><?php }else{ ?> hidden<?php } ?>
                                        id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>"
                                                                              class="form-control-sm ab"
                                                                              id="site_se<?php echo $i; ?>"
                                                                              style="width: 100px;height: 26px;">
                                            <option>
                                                <?PHP
                                                foreach ($siteList as $row) {
                                                ?>
                                            <option
                                                value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                            <?PHP
                                            }
                                            ?>
                                            </option> </select></td>

                                    <td <?php if ($cusHList[0]->unit=="1"){ ?><?php }else{ ?> hidden<?php } ?>
                                        id="unit_td<?php echo $i; ?>">
                                        <?php // print_r($unitList); ?>
                                        <select name="unit_se<?php echo $i; ?>" class="form-control-sm ab"
                                                id="unit_se<?php echo $i; ?>" style="width: 50px;height: 26px;">
                                            <option></option>
                                            <?PHP
                                            foreach ($unitList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
                                            <?PHP
                                            }
                                            ?>
                                        </select></td>
                                    <td class="text-blue text-right">
                                        <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')"><i
                                                class="fa fa-trash fa-lg"> </i></button><!--Row Delete button -->
                                    </td>
                                    <td hidden="" id="itm_type_td<?php echo $i; ?>"><input hidden="" type="text"
                                                                                           class="form-control-sm"
                                                                                           name="itm_type_txt<?php echo $i; ?>"
                                                                                           id="itm_type_txt<?php echo $i; ?>"
                                                                                           style="width: 75px;text-align: right;">
                                    </td>


                                </tr>
                                <?php
                                }
                                ?>
                                </tbody>
                            </table>
                            <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span
                                    id="tblRowCounting2">2</span> entries</p>
                        </div>
                        <br><br> <br><br>
                        <div>

                        </div>
                        <div class="col-sm-12 row">
                            <div class="col-sm-2 ">
                                <div class="form-group-sm col-sm-12">
                                    <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty
                                        &nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" style="text-align:center"
                                           name="qty" id="qty">
                                    <?php echo form_error('qty'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="amount" class=" control-label">Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" style="text-align: right" readonly="" class="form-control"
                                           name="amount" id="amount">
                                    <?php echo form_error('amount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div
                                class="col-sm-2  <?php if ($cusHList[0]->discount=="1"){ ?><?php }else{ ?> hidden<?php } ?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="discount"
                                           class=" control-label"><?php if ($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{
                                        echo htmlentities($cusHList[0]->discounttitle);
                                        } ?> </label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" name="discount" id="discount"
                                           style="text-align: right">
                                    <?php echo form_error('discount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div
                                class="col-sm-2  <?php if ($cusHList[0]->nbt=="1"){ ?><?php }else{ ?> hidden<?php } ?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="nbtTotal"
                                           class="control-label"><?php if ($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{
                                        echo htmlentities($cusHList[0]->nbttitle);
                                        } ?> Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" style="text-align: right"
                                           value="" name="nbtTotal" id="nbtTotal" style="text-align: right">
                                    <?php echo form_error('nbtTotal'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div
                                class="col-sm-2  <?php if ($cusHList[0]->vat=="1"){ ?><?php }else{ ?> hidden<?php } ?>">
                                <div class="form-group-sm col-sm-12 ">
                                    <label for="vatAmount"
                                           class="control-label"><?php if ($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{
                                        echo htmlentities($cusHList[0]->vattitle);
                                        } ?> Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" name="vatAmount" id="vatAmount"
                                           style="text-align: right">
                                    <?php echo form_error('vatAmount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                    <button type="button" value="addLines" id="addLines" name="addLines"
                                            class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add
                                        Lines
                                    </button>
                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                                </div>
                            </div>
                        </div>

                    </div>
                    <!--=========Table footer============-->

                    <!--<div class="panel panel-body well">cfgcgg </div>-->
                    <!--<div class="">-->
                    <!--                    <div class="box-primary">
                    
                                            <div class="col-sm-12 row bo">
                                            <div class="col-sm-2 ">
                    
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="currency" class=" control-label">Currency &nbsp;</label>
                                                    <div class="col-sm-8">
                                                    <input type="text" readonly="" class="form-control" value="" name="currency" id="currency" >
                    <?php echo form_error('currency'); ?>
                                                    </div>
                                                </div>
                    
                    
                    
                                            </div>
                                                <div class="col-sm-1">                               
                    
                                            </div>
                                                <div class="col-sm-2">                                
                    
                                                    <div class="form-group-sm col-sm-12">
                                                    <label for="rate" class="control-label">Rate&nbsp;</label>
                                                    <div class="col-sm-8">
                                                    <input type="text" class="form-control" style="text-align: right" readonly name="rate" id="rate" onchange="rateForDecimal()" >
                    <?php echo form_error('rate'); ?>
                                                    </div>
                                                </div>
                                            </div>
                    
                                            
                                            <div class="col-sm-3">                               
                    
                                            </div>
                                            <div class="col-sm-2 ">
                                                <div class="form-group-sm col-sm-12">
                                                        <label for="site" class="control-label">Site&nbsp;  </label>
                                                    <div class="col-sm-8">
                                                    <select name="site"  id="site" class="form-control" onchange="addNewSite()" >
                                                        <option></option>  
                                                        <option>Add New</option>  
                    <?php foreach ($siteList as $sites) { ?>
                                                                <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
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
                                                    <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                                                    <div class="col-sm-8">
                                                    <input type="text" class="form-control" style="text-align: right;" value="" name="totAmount" id="totAmount" >
                    <?php echo form_error('other1'); ?>
                                                    </div>
                                                </div>
                    
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-sm-12 row ">
                                            <div class="col-sm-3">
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="memo" class="control-label">Memo&nbsp;</label>
                                                    <div class="col-sm-8">
                                                    <textarea  class="form-control" name="memo" id="memo" style="width: max-content" ></textarea>
                    <?php echo form_error('memo'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-2"></div>
                                            <div class="col-sm-3">     
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="cmbAccount" class="control-label">Account &nbsp; </label>
                                                    <div class="col-sm-8">
                                                    <select name="cmbAccount"  id="cmbAccount" class="form-control" >
                    <?php
                    $item = $accountCmbData['rowCount'];
                    for ($j = 0;
                    $j < $item;
                    $j++) {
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
                                                    <label for="nbt" class="control-label">NBT % &nbsp; </label>
                                                    <div class="col-sm-8">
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
                                                </div>
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="vat" class="control-label">VAT%&nbsp;  </label>
                                                    <div class="col-sm-8">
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
                                            </div>
                                             
                                                                    </fieldset>
                                            <div class="col-sm-2">
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                                                    <div class="col-sm-8">
                                                    <input type="text" class="form-control" value="" style="text-align: right" name="subTot" id="subTot" >
                    <?php echo form_error('subTot'); ?>
                                                    </div>
                                                </div>
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                                                    <div class="col-sm-8">
                                                    <input type="text" class="form-control" readonly=""  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                    <?php echo form_error('txtTot'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                    
                    
                                    </div>-->
                    <div class="col-sm-12 row">
                        <div class="col-sm-2 ">
                            <div class="form-group-sm col-sm-12">
                                <label for="currency2" id="currency2" class=" control-label">Ex.Rate&nbsp;  </label>
                                <div class="input-group">
                                    <input type="text" class="form-control" readonly="" style="text-align:right"
                                           name="rate" id="rate" aria-describedby="sizing-addon1">
                                    <span class="input-group-addon" id="currency1"></span>
                                    <input type="hidden" name="currency" id="currency">
                                    <?php echo form_error('ex_rate'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-sm-2 ">

                            <div class="form-group-sm col-sm-12">
                                <label for="currency" class=" control-label">Currency &nbsp;</label>
                                <!--<div class="col-sm-8">
                                <input type="text" readonly="" class="form-control" name="currency" id="currency" >
                                <?php echo form_error('currency'); ?>
                                <!--</div>
                            </div>



                        </div>
                        <div class="col-sm-2">                                

                            <div class="form-group-sm col-sm-12">
                                <label for="rate" class="control-label">Rate&nbsp;</label>
                                <!--<div class="col-sm-8">
                                <input type="text" readonly="" class="form-control" name="rate" id="rate" >
                                <?php echo form_error('rate'); ?>
                                <!--</div>
                            </div>
                        </div>-->

                        <div class="col-sm-4">
                            <div class="form-group-sm col-sm-12 hide">
                                <label for="cmbAccount" class="control-label">Account &nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <select name="cmbAccount" id="cmbAccount" class="form-control">
                                    <?php
                                    $item = $accountCmbData['rowCount'];
                                    for ($j = 0;
                                    $j < $item;
                                    $j++) {
                                    ?>
                                    <option
                                        value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('nbt'); ?>
                                <!--</div>-->
                            </div>

                        </div>

                        <div class="col-sm-2">

                        </div>
                        <div class="col-sm-2 ">


                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="nbt" class="control-label">NBT % &nbsp; </label>
                                                            <div class="col-sm-8">
                                                            <select name="nbt"  id="nbt" class="form-control" >
                                                                <option></option>    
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
                                                        </div>-->


                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="vat" class="control-label">VAT&nbsp;  </label>
                                                            <div class="col-sm-8">
                                                            <select name="vat"  id="vat" class="form-control">
                                                                <option></option>  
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
                                                        </div>-->

                        </div>

                        <div class="col-sm-2 noPadd">
                            <div class="form-group-sm col-sm-12">
                                <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align: right;" value=""
                                       name="totAmount" id="totAmount">
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </div>
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="txtNbt" class="control-label">NBT&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="txtNbt" id="txtNbt" >
                            <?php echo form_error('txtNbt'); ?>
                                                            </div>
                                                        </div>-->
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="subTot" id="subTot" >
                            <?php echo form_error('subTot'); ?>
                                                            </div>
                                                        </div>-->
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="txtVat" class=" control-label">VAT&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="txtVat" id="txtVat" >
                            <?php echo form_error('txtVat'); ?>
                                                            </div>
                                                        </div>-->
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="txtTot" id="txtVat" >
                            <?php echo form_error('txtTot'); ?>
                                                            </div>
                                                        </div>-->
                        </div>
                    </div>
                    <!--</div>-->
                    <div class="col-sm-12 row ">
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12">
                                <label for="memo" class="control-label">Memo&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <textarea class="form-control" name="memo" id="memo"
                                          style="width: 507px; height: 88px;max-width:100%;"></textarea>
                                <?php echo form_error('memo'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <!--<div class="col-sm-2"></div>-->
                        <!--<div class="col-sm-2"></div>-->

                        <!--<fieldset>-->
                        <div class="col-sm-2 noPadd">
                            <div
                                class="form-group-sm col-sm-12  <?php if ($cusHList[0]->nbt=="1"){ ?><?php }else{ ?> hidden<?php } ?>">
                                <label for="nbt"
                                       class="control-label"><?php if ($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{
                                    echo htmlentities($cusHList[0]->nbttitle);
                                    } ?> % &nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <select name="nbt" id="nbt" class="form-control" onchange="calculateNbt()">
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
                                <!--</div>-->
                            </div>
                            <div
                                class="form-group-sm col-sm-12  <?php if ($cusHList[0]->vat=="1"){ ?><?php }else{ ?> hidden<?php } ?>">
                                <label for="vat"
                                       class="control-label"><?php if ($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{
                                    echo htmlentities($cusHList[0]->vattitle);
                                    } ?> % </label>
                                <!--<div class="col-sm-8">-->
                                <select name="vat" id="vat" class="form-control" onchange="calculateVat()">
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
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2 noPadd">
                            <div
                                class="form-group-sm col-sm-12  <?php if ($cusHList[0]->nbt=="1"){ ?><?php }else{ ?> hidden<?php } ?>">
                                <label for="txtNbt"
                                       class="control-label"><?php if ($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{
                                    echo htmlentities($cusHList[0]->nbttitle);
                                    } ?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="" name="txtNbt" id="txtNbt"
                                       onchange="totalNBT()" style="text-align: right">
                                <?php echo form_error('txtNbt'); ?>
                                <!--</div>-->
                            </div>
                            <div
                                class="form-group-sm col-sm-12 <?php if ($cusHList[0]->vat=="1"){ ?><?php }else{ ?> hidden<?php } ?>">
                                <label for="txtVat"
                                       class=" control-label"><?php if ($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{
                                    echo htmlentities($cusHList[0]->vattitle);
                                    } ?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="" name="txtVat" id="txtVat"
                                       style="text-align: right">
                                <?php echo form_error('txtVat'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <!--                        </fieldset>-->
                        <div class="col-sm-2 noPadd">
                            <div class="form-group-sm col-sm-12">
                                <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="" style="text-align: right"
                                       name="subTot" id="subTot">
                                <?php echo form_error('subTot'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12">
                                <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly=""
                                       style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot">
                                <?php echo form_error('txtTot'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                    </div>
                    <!--=========End Table footer============-->
                    <div class="box-footer">

                        <div class="col-sm-6 btn-toolbar"></div>
                        <div class="col-sm-6 btn-toolbar">
                            <br>
                            <hr>
                            <!--<div class="col-sm-6 btn-toolbar"></div>-->
                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i
                                    class="fa fa-eraser"></i> Reset
                            </button>

                            <?php // if ($savePremision) { ?>
                                <button type="submit" value="sv_c" name="save_close"
                                        onclick="document.getElementById('invoice').target = ''"
                                        class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up"
                                                                                style="position: static"></i> Save &
                                    Close
                                </button>
                                <button type="submit" value="sv_nw" name="save_new"
                                        onclick="document.getElementById('invoice').target = ''"
                                        class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up"
                                                                             style="position: static"></i> Save & New
                                </button>
                                <button type="submit" value="print_preview" id="print_preview" name="print_preview"
                                       
                                        class="btn btn-default pull-right  "><i class="fa fa-print"
                                                                                style="position: static"></i> Save &
                                    Print
                                </button>
                            <?php // } else {
                            ?>
                                <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                            <?php // }
                            ?>
                            <!--</div>-->
                        </div>
                    </div>
                    <input type="hidden" value="2" class="form-control" name="rowCount" id="rowCount">
                </div>
            </form>

                    <!--</div>-->
                    <!--==================================================================================Models====================================-->
                    <!--======================model Order By============================-->
                    <form id="orderByModal_form" class="form-horizontal">
                        <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
                             id="orderByModal">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content center">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Order By</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="txtoderByName" class="col-sm-3 control-label">Enter
                                                Name&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtoderByName"
                                                       id="txtoderByName">
                                                <label for="lblorderDetails" id="lblorderDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-sm-11">
                                            <button type="button" id="btnSaveOrder" class="btn btn-info oredrBy"
                                                    onclick="saveOrderByPopup('save&new')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & New
                                            </button>
                                            <button type="button" id="btnSaveOrder" class="btn btn-success oredrBy"
                                                    onclick="saveOrderByPopup('save&Close')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & Close
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                    <!--======================model Check By============================-->
                    <form id="checkByModal_form" class="form-horizontal">
                        <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
                             id="checkByModal" role="dialog">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content center">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Check By</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="txtCheckBy" class="col-sm-3 control-label">Enter
                                                Name&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtCheckBy"
                                                       id="txtCheckBy" onfocus="">

                                                <label for="lblCheckByDetails" id="lblCheckByDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-sm-11">
                                            <button type="button" id="btnSaveCheakBy" class="btn btn-info oredrBy"
                                                    onclick="saveCheakByPopup('save&new')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & New
                                            </button>
                                            <button type="button" id="btnSaveCheakBy" class="btn btn-success oredrBy"
                                                    onclick="saveCheakByPopup('save&Close')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & Close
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
                        <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
                             id="ByerModal" role="dialog">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content center">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Buyer</h4>
                                    </div>
                                    <div class="modal-body">

                                        <div class="form-group">
                                            <label for="txtoderByName" class="col-sm-3 control-label">Enter
                                                Name&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtByer" id="txtByer">
                                                <label for="lblByerDetails" id="lblByerDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="cdoderByName" class="col-sm-3 control-label">Enter
                                                Code&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="cdByer" id="cdByer">
                                                <label for="lblByerDetails1" id="lblByerDetails1"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-sm-11">
                                            <button type="button" id="btnSaveByer" class="btn btn-info "
                                                    onclick="saveByearPopup('save&new')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & New
                                            </button>
                                            <button type="button" id="btnSaveByer" class="btn btn-success "
                                                    onclick="saveByearPopup('save&Close')"><i
                                                    class="fa fa-arrow-circle-up"></i>Save & Close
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
                        <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
                             id="shipViaModal" role="dialog">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content center">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">ship Via</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="txtShipVia" class="col-sm-3 control-label">Enter
                                                Name&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtShipVia"
                                                       id="txtShipVia">
                                                <label for="lblShipViaDetails" id="lblShipViaDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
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
                        </div>
                    </form>
                    <!--======================model job No ============================-->
                    <form id="jobNoModal_form" class="form-horizontal">
                        <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
                             id="jobNoModal" role="dialog">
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
                                                <input type="text" class="form-control" name="jobNum" id="jobNum"
                                                       placeholder=" job No">
                                                <?php echo form_error('name'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="details" class="col-sm-3 control-label">Details&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="details" id="details"
                                                       placeholder=" details">
                                                <?php echo form_error('name'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="modVenName"
                                                   class="col-sm-3 control-label">Customer&nbsp;</label>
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
                                            <label for="modsite" class="col-sm-3 control-label">Site&nbsp;</label>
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
                                            <label for="start_dt" class="col-sm-3 control-label">Start
                                                Date&nbsp;</label>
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
                                            <label for="end_dt" class="col-sm-3 control-label">End Date&nbsp;</label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required"
                                                           data-date-format="yyyy-mm-dd" name="end_dt" id="end_dt"
                                                           placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--<label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- control-label">zc&nbsp;</label>-->
                                        </div>
                                        <div class="form-group">
                                            <label for="k" id="lblShipViaDetails" class="col-sm-3 control-label">
                                                &nbsp;</label>
                                            <div class="col-sm-8 ">
                                                <label for="lbljobNoDetails" id="lbljobNoDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-sm-11">
                                            <button type="button" id="btnSaveShipVia" class="btn btn-info oredrBy"
                                                    onclick="savejobNoPopup('save&new')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & New
                                            </button>
                                            <button type="button" id="btnSaveShipVia" class="btn btn-success "
                                                    onclick="savejobNoPopup('save&Close')"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & Close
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
                                            <label for="modtxCode" class="col-sm-3 control-label">Select Tax
                                                Code&nbsp;</label>
                                            <div class="col-sm-8">
                                                <select name="modtxCode" id="modtxCode" class="form-control">
                                                    <option></option>
                                                    <option value="NBT">NBT</option>
                                                    <option value="VAT">VAT</option>

                                                </select>

                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="txtrate" class="col-sm-3 control-label">Rate %&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtrate" id="txtrate"
                                                       style="text-align: right">
                                                <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label for="taxDesc" class="col-sm-3 control-label">
                                                Description
                                            </label>
                                            <div class="col-sm-8">
                                                <textarea id="taxDesc" name="taxDesc" class="form-control"
                                                          placeholder="description"></textarea>

                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="k" id="g" class="col-sm-3 control-label">&nbsp;</label>
                                            <div class="col-sm-8 ">
                                                <label for="lblTaxCodeDetails" id="lblTaxCodeDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="flex-columns">
                                        <div class=" modal-footer">
                                            <!--<div class="navbar-header">-->
                                            <div class="col-sm-11">
                                                <button type="button" id="btnSavetaxCode" name="btnSavetaxCode"
                                                        class="btn btn-info oredrBy "
                                                        onclick="savetaxCodePopup('save&new')"><i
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
                                            <label for="modSite" class="col-sm-3 control-label">Site Name &nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="sitename" id="sitename"
                                                       placeholder="">
                                                <span id="errorMsg"></span>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="telophone" class="col-sm-3 control-label">Telephone &nbsp;

                                            </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name="telophone" id="telophone"
                                                       placeholder="">

                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="siteadd" class="col-sm-3 control-label">
                                                Address
                                            </label>
                                            <div class="col-sm-8">
                                                <textarea id="siteadd" name="siteadd" class="form-control"
                                                          placeholder="address"></textarea>

                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                                            <div class="col-sm-8 ">
                                                <label for="lblsiteDetails" id="lblsiteDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="flex-columns">
                                        <div class=" modal-footer">
                                            <!--<div class="navbar-header">-->
                                            <div class="col-sm-11">
                                                <button type="button" id="btnSavesite" name="btnSavesite"
                                                        class="btn btn-info oredrBy "
                                                        onclick="saveSitePopup('save&new')"><i
                                                        class="fa fa-arrow-circle-up"></i> Save & New
                                                </button>
                                                <button type="button" id="btnSavesite" class="btn btn-success "
                                                        onclick="saveSitePopup('save&Close')"><i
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
                                            <label for="class_name" class="col-sm-3 control-label">Class Name
                                                &nbsp;<span style="color: red">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="class_name"
                                                       id="class_name" placeholder=" class name">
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
                                                <label for="lblClassDetails" id="lblClassDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>


                                        </div>

                                        <div class="flex-columns">
                                            <div class=" modal-footer">
                                                <!--<div class="navbar-header">-->
                                                <div class="col-sm-11">
                                                    <button type="button" id="btnSaveClass" name="btnSaveClass"
                                                            class="btn btn-info oredrBy "
                                                            onclick="saveClassPopup('save&new')"><i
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
                        <div class="modal fade currencyModal " style="z-index: 100000" tabindex="-1"
                             data-backdrop="static" data-keyboard="false" id="currencyModal" role="dialog">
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
                                                <label for="curr_" class="col-sm-4 control-label">Name &nbsp; <span
                                                        style="color:red;">*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="curr_name"
                                                           id="curr_name" placeholder=" currency name">
                                                    <?php echo form_error('name'); ?>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label for="curr_Symbols" class="col-sm-4 control-label">Symbols &nbsp;
                                                    <span style="color:red;">*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" maxlength="3"
                                                           name="curr_symbols" id="curr_Symbols" placeholder=" symbols">
                                                    <?php echo form_error('curr_Symbols'); ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="curr_rate" class="col-sm-4 control-label">Rate &nbsp; <span
                                                        style="color:red;">*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="number" class="form-control" name="curr_rate"
                                                           id="curr_rate"
                                                           onblur="vendorAdNwFunc_currAdNew_RateToDecimal()"
                                                           placeholder=" rate">
                                                    <?php echo form_error('rate'); ?>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label for="desc" class="col-sm-4 control-label">
                                                    Description &nbsp;
                                                </label>
                                                <div class="col-sm-8">
                                                    <textarea id="curr_description" name="curr_description"
                                                              class="form-control" placeholder="description"></textarea>
                                                    <?php echo form_error('curr_description'); ?>
                                                    <label for="currDetails" id="currDetails"
                                                           class="col-sm- control-label">&nbsp;</label>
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
                        <div class="modal fade FrmtermsModal " tabindex="-1" style="z-index: 100000"
                             data-backdrop="static" data-keyboard="false" id="FrmtermsModal" role="dialog">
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
                                                <input type="text" class="form-control" name="txtterms_frm"
                                                       id="txtterms_frm">
                                                <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label for="txtNetDu_frm" class="col-sm-3 control-label">Net Due
                                                In&nbsp;</label>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control" name="txtNetDu_frm"
                                                       id="txtNetDu_frm">
                                            </div>
                                            <label class="col-sm-3">days</label>

                                        </div>
                                        <div class="form-group">
                                            <label for="txtDisc_prsnt_frm" class="col-sm-3 control-label">Discount
                                                Percentage is&nbsp;</label>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control" name="txtDisc_prsnt_frm"
                                                       id="txtDisc_prsnt_frm">
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label for="txtDisc_paid_frm" class="col-sm-3 control-label">Discount if
                                                paid within&nbsp;</label>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control col-sm-8" name="txtDisc_paid_frm"
                                                       id="txtDisc_paid_frm">
                                                <label for="termsDetails_frm" id="termsDetails_frm"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                            <label class="col-sm-3">days</label>

                                        </div>
                                    </div>

                                    <div class="flex-columns">
                                        <div class=" modal-footer">
                                            <!--<div class="navbar-header">-->
                                            <div class="col-sm-11">
                                                <button type="button" id="btnSaveterms_frm" name="btnSaveterms_frm"
                                                        class="btn btn-info oredrBy "
                                                        onclick="saveTermsPopup_frm('save&new')"><i
                                                        class="fa fa-arrow-circle-up"></i> Save & New
                                                </button>
                                                <button type="button" id="btnSaveterms_frm" name="btnSaveterms_frm"
                                                        class="btn btn-success "
                                                        onclick="saveTermsPopup_frm('save&Close')"><i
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
                                            <label for="txtterms" class="col-sm-3 control-label">Terms&nbsp;</label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" name="txtterms" id="txtterms">
                                                <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label for="txtNetDu" class="col-sm-3 control-label">Net Due
                                                In&nbsp;</label>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control" name="txtNetDu" id="txtNetDu">
                                            </div>
                                            <label class="col-sm-3">days</label>

                                        </div>
                                        <div class="form-group">
                                            <label for="txtDisc_prsnt" class="col-sm-3 control-label">Discount
                                                Percentage is&nbsp;</label>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control" name="txtDisc_prsnt"
                                                       id="txtDisc_prsnt">
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label for="txtDisc_paid" class="col-sm-3 control-label">Discount if paid
                                                within&nbsp;</label>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control col-sm-8" name="txtDisc_paid"
                                                       id="txtDisc_paid">
                                                <label for="termsDetails" id="termsDetails"
                                                       class="col-sm- control-label">&nbsp;</label>
                                            </div>
                                            <label class="col-sm-3">days</label>

                                        </div>
                                    </div>

                                    <div class="flex-columns">
                                        <div class=" modal-footer">
                                            <!--<div class="navbar-header">-->
                                            <div class="col-sm-11">
                                                <button type="button" id="btnSaveterms" name="btnSaveterms"
                                                        class="btn btn-info oredrBy "
                                                        onclick="saveTermsPopup('save&new')"><i
                                                        class="fa fa-arrow-circle-up"></i> Save & New
                                                </button>
                                                <button type="button" id="btnSaveterms" name="btnSaveterms"
                                                        class="btn btn-success " onclick="saveTermsPopup('save&Close')">
                                                    <i class="fa fa-arrow-circle-up"></i> Save & Close
                                                </button>
                                                <!--                                </div>-->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                    <!--==================================================================================Models====================================-->
                    <!--<input type="hidden" value="2"  class="form-control"  name="rowCount" id="rowCount" >-->
                    <!--</div>-->
            </form>
            <!--</div>-->
            <!--======================model customer List============================-->



            <script>
                window.onload = function () {
                    //                    setItemComboWithSpace();
                    $('#rowCount').hide();
                    //                    dasableciescape();
//                    footerTxtZero();
//                    rateForDecimal();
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
                                    success: function (data) {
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
                            success: function (data) {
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
                                        }
                                        else {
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
                        //                        alert('name Requird...');
                        document.getElementById('lblorderDetails').innerHTML = '<span class="errorMsg">First Enter Name</span>';
                        document.getElementById('lblorderDetails').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);
                    }
                }
                function saveShipViaPopup(btnType) {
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
                                    document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Ship Name Already Exist</span>';
                                    document.getElementById('lblShipViaDetails').style.color = "Red";
                                    $(".errorMsg").fadeOut(3000);

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                        document.getElementById('lblShipViaDetails').style.color = "Lime";
                                        $(".errorMsg").fadeOut(3000);
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('shipVia'),
                                            newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined') {
                                            newOption.textContent = shipVia;
                                        }
                                        else {
                                            newOption.innerText = shipVia;
                                        }
                                        mySelect.appendChild(newOption);
//                                        document.getElementById("txtShipVia").value = '';
                                        document.getElementById("shipViaModal_form").reset();
                                        document.getElementById("shipVia").value = shipVia;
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
                        document.getElementById('lblShipViaDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                        document.getElementById('lblShipViaDetails').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);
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
                            success: function (data) {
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
                                        }
                                        else {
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
                    }
                    else if (txByer === '' && cdByer != '') {
                        document.getElementById('lblByerDetails').innerHTML = '<span class="errorMsg">Enter Name</span>';
                        document.getElementById('lblByerDetails').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);
                    }
                    else if (txByer != '' && cdByer === '') {
                        document.getElementById('lblByerDetails1').innerHTML = '<span class="errorMsg">Enter Code</span>';
                        document.getElementById('lblByerDetails1').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);
                    }
                    else {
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
                            success: function (data) {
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
                                            }
                                            else {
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
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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
                function saveCheakByPopup(btnType) {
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
                                        }
                                        else {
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
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">CustomerSave already Exist Plsase Enter Another Name</span>';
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
                    var status = 'false';
                    var tableSize = $('#my_data_table_3est tbody tr').length;
                    for (var i = 0; i < tableSize; i++) {
                        var objDDl = document.getElementById('itemCode_se' + i);
                        var site = document.getElementById('site_se' + i);
                        var clz = $("#class :selected").text();
                        var footerSite = $("#site :selected").text();
                        if (objDDl.options[objDDl.selectedIndex].value != "") {
                            if (clz != '') {
                               // document.getElementById('class_se' + i).value = clz;
                            }
                            if (footerSite != '') {
                                //document.getElementById('site_se' + i).value = footerSite;

                            }

                            var qtyy    =   $("#qty_txt"+i).val();

                            if(qtyy==""){
                                alert("Quantity empty for item "+objDDl.options[objDDl.selectedIndex].value);
                                return false;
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

                    var tableSize = $('#my_data_table_3est tbody tr').length;
                    var site = $("#site :selected").text();
//                            alert(tableSize);                           


                    for (var i = 0; i < tableSize; i++) {
                        var items = document.getElementById('itemCode_se' + i).value;
//                        alert(objDDl);

                        if (items != "" && document.getElementById('site_se' + i).value=='') {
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
                        success: function (data) {
                            var json_value = JSON.parse(data);

                            var rate = json_value[0]['rate'];
                            rate = accounting.formatNumber(rate, 2, ",");
                            document.getElementById('rate').value = rate;
//                            document.getElementById('terms').value = json_value[0][0]['terms'];
                        }
                    });

                }
                function getUserOtherDetails() {
                    var date = document.getElementById("date").value;
                    if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                        var user = document.getElementById('venName').value;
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
                            success: function (data) {
                                var json_value = JSON.parse(data);
//                            alert(json_value[2][0]);
                                document.getElementById('address').value = json_value[0][0]['address'];
                                document.getElementById('deliverDestination').value = json_value[0][0]['shipAddress'];
                                document.getElementById('currency').value = json_value[0][0]['carancy'];
                                document.getElementById('currency1').innerHTML = json_value[0][0]['carancy'];
                                document.getElementById('rate').value = accounting.formatNumber(json_value[0][0]['rate'], 2, ",");
                                document.getElementById('terms').value = json_value[0][0]['terms'];
                                document.getElementById('byer').value = json_value[0][0]['rep'];
                                var txtNetDu = json_value[0][0]['due'];
                                $("#attent").val(json_value[0][0]['contact']);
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
                function addNewClass() {
                    if ($("#class :selected").text() == 'Add New') {
                        document.getElementById('lblClassDetails').innerHTML = '';
                        $('#ClassModal').modal('show');
                    }
                    var tableSize = $('#my_data_table_3est tbody tr').length;
                    var clz = $("#class :selected").text();
//                            alert(tableSize);                           


                    for (var i = 0; i < tableSize; i++) {
                        var items = document.getElementById('itemCode_se' + i).value;
//                        alert(objDDl);

                        if (items != "" && document.getElementById('class_se' + i).value=='') {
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
//                                    $(".items" + no).html(str);
                        }
                    });
                }
                function getDataTblOtherDetails(no) {
//                    alert(no);
  var tableSize = $('#my_data_table_3est tbody tr').length;
                    if(no==tableSize-1){
                        addNewLine();
                    }
                    var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                    var venName = document.getElementById('venName').value;

                    $.ajax({
                        url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "cmbSelectVal": cmbSelectVal,
                            "cusName": venName
                        },
                        success: function (data) {
                            var json_value = JSON.parse(data);
                            document.getElementById('rate_txt' + no).value = json_value[0]['tax_rate'];
                            document.getElementById('class_se' + no).value = json_value[0]['class'];
                            document.getElementById('site_se' + no).value = json_value[0]['site'];
                            document.getElementById('qty_txt' + no).value = 1;
                            document.getElementById('desc_td' + no).value = json_value[0]['salesDescription'];
                            document.getElementById('discount_td' + no).value = json_value[0]['discount'];
//                            document.getElementById('onHand_input' + no).value = json_value[0]['onHand'];
//
//                             document.getElementById('qty_txt' + no).max = json_value[0]['onHand'];
//                            alert(json_value[0]['salesPrice']);
                            document.getElementById('itm_type_txt' + no).value = json_value[0]['itemType'];
                            document.getElementById('rate_txt' + no).value = accounting.formatNumber(json_value[0]['salesPrice'], 2, ",");
                            document.getElementById('unit_se' + no).value = json_value[0]['unitOfMesher'];

//                            tblFooterDetails();
                           getOnHand(no);
                            calcAmount(no);
                            addNewClass();
                            addNewSite();
                            refreshAllSelect();
                        }
                    });
                    return;
                }

                function updateAllonHand() {
                    var tableSize = $('#my_data_table_3est tbody tr').length;

                    for ($i = 0; $i < tableSize; $i++) {
//                        getOnHand($i);
                    }
                }

                function getOnHand(no) {


                    var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                    var site = document.getElementById('site').value;
                    $.ajax({
                        url: '<?php echo base_url("Get_item_data/getOnHandSite"); ?>?id=' + cmbSelectVal + '&site=' + site,
                        type: 'GET',
                        success: function (data) {
                            document.getElementById('onHand_input' + no).value = data;
                            if (document.getElementById('itm_type_txt' + no).value == "Service" || document.getElementById('itm_type_txt' + no).value == "Non-Inventory Part") {
                                document.getElementById('qty_txt' + no).max = false;
                            } else {
                                // document.getElementById('qty_txt' + no).max = data;
                            }


                        }
                    });
                }

                var qty;
                function calcAmount(no) {
                    var qty = $('#qty_txt' + no).val();
                    qty = parseFloat(qty.replace(/[^0-9-.]/g, ''));
                    var rate = $('#rate_txt' + no).val();
                    rate = parseFloat(rate.replace(/[^0-9-.]/g, ''));


                    var res = qty * rate;
//                    res = parseFloat(res).toFixed(2);
//                    $('#amount_txt' + no).val(res);
                    document.getElementById('amount_txt' + no).value = accounting.formatNumber(res, 2, ",")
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
                    var tableSize = $('#my_data_table_3est tbody tr').length;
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
                    disRate = parseFloat(disRate.replace(/[^0-9-.]/g, ''));
                    var prsentage = disRate / 100;
//                    alert(prsentage);
                    var res = amount * prsentage;
                    document.getElementById('discount_td' + no).value = accounting.formatNumber(res, 2, ",");
                    calcTotol(no);
                    footerTotAmount();
                    footerDiscount();
                    calculateNbt();
                    calculateVat();
                }
                function calcTotol(no) {
                    var amount = $('#amount_txt' + no).val();
                    amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    var discount = document.getElementById('discount_td' + no).value;
                    discount = parseFloat(discount.replace(/[^0-9-.]/g, ''));
                    var res = amount - discount;
                    document.getElementById('totAmout_td' + no).value = accounting.formatNumber(res, 2, ",");
                    ;

                }
                function footerTotAmount() {
                    var total = 0;
                    var tableSize = $('#my_data_table_3est tbody tr').length;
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
                    calculateNbt();
                    calculateVat();

//                    $('#subTot').val(accounting.formatNumber(total, 2, ","));
//                    $('#txtTot').val(accounting.formatNumber(total, 2, ","));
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
                    vat     =   RoundNum(vat,2);
                    $('#txtVat').val(accounting.formatNumber(vat, 2, ","));
                    $('#vatAmount').val(accounting.formatNumber(vat, 2, ","));
                    var vatTot = vat + tot;
                    $('#txtTot').val(accounting.formatNumber(vatTot, 2, ","));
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

                    var table = document.getElementById("my_data_table_3est");
                    var row = table.insertRow(item_row);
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

                    <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                    cell7.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                    cell8.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->class=="1"){ ?><?php }else{?>
                    cell10.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->site=="1"){ ?><?php }else{?>
                    cell11.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?>
                    cell12.hidden = true;
                    <?php }?>

                    cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='itemCode_se" + (item_row - 1) + "'   style='width: 125px'  onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><option value=''>Advance Search</option><?php
                            $item = $itemCmbData['rowCount'];
                            for ($j = 0; $j < $item; $j++) {
                            ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>"; //onfocus='setItem(" + (item_row - 1) + ")'
                    cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9'  ></textarea>";
                    cell3.innerHTML = "<input type='text' readonly='' name='onHand_input" + (item_row - 1) + "' class='form-control-sm ab' id='onHand_input" + (item_row - 1) + "'  style='width: 80px;text-align:center' onchange='footerTotAmount(" + (item_row - 1) + ");'/> ";
                    cell4.innerHTML = "<input type='number' min='0.01' step='0.01'  class='form-control-sm' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width: 65px;text-align: center;' onchange='calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")' onkeydown='' >";
                    cell5.innerHTML = "<input type='text' min='0' step='0.01' class='form-control-sm' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' onblur='setThousondSelaratorsForGridFeild(\"rate_txt" + (item_row - 1) + "\")' onchange='calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                    cell6.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' onblur='dataTBLsetDecimal_amount(" + (item_row - 1) + ")' onchange='calcRate(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                    cell7.innerHTML = "<input type='number' min='0' step='0.01'  class='form-control-sm' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width: 85px;text-align: center;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
                    cell8.innerHTML = "<input type='text' class='form-control-sm' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width: 75px;text-align: right;' onblur ='discountTo_calcTotal(" + (item_row - 1) + ")' readonly> ";
                    cell9.innerHTML = "<input type='text' class='form-control-sm' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width: 100px;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' readonly>";
                    cell10.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100px;height:26px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                    cell11.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width: 100px;height:26px;' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                    cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control-sm ab' id='unit_se" + (item_row - 1) + "'  style='width: 50px;height:26px;' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
                    cell13.innerHTML = "<td class='text-blue text-right'> <button type='button'onclick='deleteTableRow(" + (item_row - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                    cell14.innerHTML = "<input type='text'  class='form-control-sm hide' name='itm_type_txt" + (item_row - 1) + "' id='itm_type_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' >";
                    $('#rowCount').val(item_row);
                    $('.selectize').select2();
                };

                function addLineNew(item,qtyy,rate,dis_rate,discount,classs,site,unit,itemType,gridID,descitem) {
                    item_row++;

                    $('#tblRowCounting1').html(item_row);
                    $('#tblRowCounting2').html(item_row);

                    var table = document.getElementById("my_data_table_3est");
                    var row = table.insertRow(item_row);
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

                    <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                    cell7.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
                    cell8.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->class=="1"){ ?><?php }else{?>
                    cell10.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->site=="1"){ ?><?php }else{?>
                    cell11.hidden = true;
                    <?php }?>
                    <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?>
                    cell12.hidden = true;
                    <?php }?>

                    cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='itemCode_se" + (item_row - 1) + "'   style='width: 125px'  onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><?php
                            $item = $itemCmbData['rowCount'];
                            for ($j = 0; $j < $item; $j++) {
                            ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>"; //onfocus='setItem(" + (item_row - 1) + ")'
                    cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9'  ></textarea>";
                    cell3.innerHTML = "<input type='text' readonly='' name='onHand_input" + (item_row - 1) + "' class='form-control-sm ab' id='onHand_input" + (item_row - 1) + "'  style='width: 80px;text-align:center' onchange='footerTotAmount(" + (item_row - 1) + ");'/> ";
                    cell4.innerHTML = "<input type='number' min='0.01' step='0.01'  class='form-control-sm' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width: 65px;text-align: center;' onchange='calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")' onkeydown='' >";
                    cell5.innerHTML = "<input type='text' min='0' step='0.01' class='form-control-sm' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' onblur='setThousondSelaratorsForGridFeild(\"rate_txt" + (item_row - 1) + "\")' onchange='calcAmount(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                    cell6.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' onblur='dataTBLsetDecimal_amount(" + (item_row - 1) + ")' onchange='calcRate(" + (item_row - 1) + ");calculateDiscount(" + (item_row - 1) + ")'>";
                    cell7.innerHTML = "<input type='number' min='0' step='0.01'  class='form-control-sm' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width: 85px;text-align: center;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
                    cell8.innerHTML = "<input type='text' class='form-control-sm' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width: 75px;text-align: right;' onblur ='discountTo_calcTotal(" + (item_row - 1) + ")' readonly> ";
                    cell9.innerHTML = "<input type='text' class='form-control-sm' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width: 100px;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' readonly>";
                    cell10.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100px;height:26px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                    cell11.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width: 100px;height:26px;' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                    cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control-sm ab' id='unit_se" + (item_row - 1) + "'  style='width: 50px;height:26px;' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
                    cell13.innerHTML = "<td class='text-blue text-right'> <button type='button'onclick='deleteTableRow(" + (item_row - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                    cell14.innerHTML = "<input type='text'  class='form-control-sm hide' name='itm_type_txt" + (item_row - 1) + "' id='itm_type_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' ><input type='hidden'  class='form-control-sm hide' name='up_" + (item_row - 1) + "' id='up_" + (item_row - 1) + "' style='width: 75px;text-align: right;' value='"+gridID+"'>";
                    $('#rowCount').val(item_row);

                    $("#itemCode_se"+ (item_row - 1)).val(item);
                    $("#desc_td"+ (item_row - 1)).val(descitem);
                    $("#qty_txt"+ (item_row - 1)).val(qtyy);
                    $("#qty_txt"+ (item_row - 1)).attr('max',qtyy);
                    $("#rate_txt"+ (item_row - 1)).val(accounting.formatNumber(rate,2));
                    $("#discountRate_txt"+ (item_row - 1)).val(accounting.formatNumber(dis_rate,2));
                    $("#discount_td"+ (item_row - 1)).val(accounting.formatNumber(discount,2));
                    $("#class_se"+ (item_row - 1)).val(classs);
                    $("#site_se"+ (item_row - 1)).val(site);
                    $("#unit_se"+ (item_row - 1)).val(unit);
                    $("#itm_type_txt"+ (item_row - 1)).val(itemType);
                    addNewClass();
                    addNewSite();
                    calcAmount((item_row - 1));
                    getOnHand2(item_row - 1);
                    $('.selectize').select2();
                };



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

                    tblFooterDetails();
                    footerTotAmount();
                    calculateNbt();
                    footerDiscount();
                    $('.selectize').select2();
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
                    var tableSize = $('#my_data_table_3est tbody tr').length;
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
                    var cdt = document.getElementById("crid_lim").value;
//                           cdt=accounting.formatMoney(cdt);
                    document.getElementById("crid_lim").value = '';
                    cdt = accounting.formatNumber(cdt, 2, ",");
                    document.getElementById("crid_lim").value = cdt;
//                            alert(cdt);
                }
                function discountTo_calcTotal(no) {

                    var amount = document.getElementById('amount_txt' + no).value;
                    var discount = document.getElementById('discount_td' + no).value;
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

                function clearAddNewText(feild) {
                    if (document.getElementById(feild).value == 'AddNew') {
                        document.getElementById(feild).value = '';
                        document.getElementById(feild).text = '';

                    }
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


            <script>
                    

                function loadJobOrder(){
                    
                    var ven = document.getElementById("venName").value;
                    var job = document.getElementById("transFerTo").value;
                   
                    if(job==''){
                        return false;
                    }
                    if (ven == '') {
                        $("#errorMsg").modal('show');
                        $("#error_msg").html('<h3>Please select customer name</h3>');
                        
                    } else {

                        $.ajax({
                            url: "<?php echo base_url("Ajax_load_controller/get_job_order_list"); ?>",
                            type: 'POST',
                            data: {
                                "cusName": ven,
                                  
                            },
                                  
                            success: function (data) {
                                $("#joborder_List").html('');
                                var json_value  =   JSON.parse(data);

                                var invoice_list    =   "";

                                for(var i=0;i<json_value.length;i++){
                                    invoice_list    +=  "<tr>";
                                    invoice_list    +=  "<td>"+json_value[i]['serialNo']+"</td>";
                                    invoice_list    +=  "<td>"+json_value[i]['customerName']+"</td>";
                                    invoice_list    +=  "<td>"+accounting.formatNumber(json_value[i]['totalamount'],2,",")+"</td>";
                                    invoice_list    +=  '<td><button type="button" onclick="loadInvoiceData(this.id);" class="btn bg-maroon" id="'+json_value[i]['id']+'" style="width:100%;" data-dismiss="modal">Load</button></td>';
                                    invoice_list    +=  "<td><input type='hidden' value='"+json_value[i]['serialNo']+"' id='serialno_"+json_value[i]['id']+"' name='serialno_"+json_value[i]['id']+"'/></td>";
                                    invoice_list    +=  "</tr>";

                                }
                                $("#jobOrder").modal('show');
                                $("#joborder_List").html(invoice_list);
                            }
                        });
                    }
                }

                function loadInvoiceData(idd){
                    get_job_order_header(idd);
                    get_job_order_mid(idd);
                    get_job_order_grid(idd);
                }

                function get_job_order_header(idd) {
                    var serial_no = document.getElementById("serialno_"+idd).value;
                    if (serial_no == '') {
                        $("#errorMsg").modal('show');
                        $("#error_msg").html('<h3>Please select again</h3>');
                    } else {
                        $.ajax({
                            url: "<?php echo base_url("Ajax_load_controller/get_job_order_header"); ?>",
                            type: 'POST',
                            data: {
                                "id": idd,
                                "serial_no": serial_no,
                            },
                            success: function (data) {

                                var json_values =   JSON.parse(data);

                                $("#class").val(json_values['class']);
                                $("#memo").val(json_values['memo']);
                                $("#address").val(json_values['Address']);

                                $("#nbt").val(json_values['cmb2']);
                                $("#vat").val(json_values['cmb1']);
                            }
                        });
                    }
                }
                function get_job_order_grid(idd) {
                    //addLineNew
                    var serial_no = document.getElementById("serialno_"+idd).value;
                    if (serial_no == '') {
                        $("#errorMsg").modal('show');
                        $("#error_msg").html('<h3>Please select again</h3>');
                    } else {
                        $.ajax({
                            url: "<?php echo base_url("Ajax_load_controller/get_job_order_items"); ?>",
                            type: 'POST',
                            data: {
                                "id": idd,
                                "serial_no": serial_no,
                            },
                            success: function (data) {

                                var json_values =   JSON.parse(data);

                                var tableSize = $('#my_data_table_3est tbody tr').length;
                                for (var i = 0; i < tableSize; i++) {
                                    $('#itemCode_se' + i).val('');
                                    $(".selectize").select2();
                                    $('#itemCode_se' + i).parents('tr').hide();
                                }
                                for(var i =0;i<json_values.length;i++){

                                    var item_name       =   json_values[i]['item'];
                                    var qty             =   json_values[i]['qty'];
                                    var descitem        =   json_values[i]['desc'];
                                    var rate            =   json_values[i]['rate'];
                                    var discount_rate   =   json_values[i]['discount_rate'];
                                    var discount        =   json_values[i]['discount'];
                                    var site_grid       =   json_values[i]['site'];
                                    var class_grid      =   json_values[i]['class'];
                                    var unit_grid       =   json_values[i]['unit'];
                                    var item_type       =   json_values[i]['itemType'];
                                    var gridID          =   json_values[i]['gridID'];

                                    addLineNew(item_name,qty,rate,discount_rate,discount,class_grid,site_grid,unit_grid,item_type,gridID,descitem)

                                }
                                refreshAllSelect();
                            }
                        });
                    }
                }
                function get_job_order_mid(idd) {
                    var serial_no = document.getElementById("serialno_"+idd).value;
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
                            },
                            success: function (data) {

                                var json_values =   JSON.parse(data);

                                $("#orderBy").val(json_values['order_by']);
                                $("#chackedBy").val(json_values['checked_by']);
                                $("#byer").val(json_values['buyer']);
                                $("#shipVia").val(json_values['ship_via']);
                                $("#pono").val(json_values['po_no']);
                                $("#other3").val(json_values['other3']);
                                $("#jobNo").val(json_values['job_no']);
                                $("#attent").val(json_values['attent']);
                                $("#terms").val(json_values['terms']);

                                $("#duedate").datepicker("setDate",json_values['due_date'])
                                $("#expectdate").datepicker("setDate",json_values['expected'])

                                $("#deliverTo").val(json_values['deliver_to']);
                                $("#fob").val(json_values['FOB']);
                                $("#other1").val(json_values['other1']);
                                $("#other2").val(json_values['other2']);
                                $("#job_order_id_div").removeClass('hidden');
                                $("#job_order_id").val(json_values['serialNo']);

                                $(".date-picker").datepicker();
                            }
                        });
                    }
                }

                function updateAllonHand2() {

                    var tableSize = $('#my_data_table_3cinv tbody tr').length;
                    //                    alert(tableSize);
                    for ($i = 0; $i < tableSize; $i++) {


                        getOnHand2($i);
                    }

                }

                function getOnHand2(no) {


                    var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                    var site = document.getElementById('site_se' + no).value;
                    $.ajax({
                        url: '<?php echo base_url("Get_item_data/getOnHandSite"); ?>?id=' + cmbSelectVal + '&site=' + site,
                        type: 'GET',
                        success: function (data) {
                            var onhand_now  =   parseFloat(document.getElementById('qty_txt' + no).value);

                            document.getElementById('onHand_input' + no).value = data;
                            if (document.getElementById('itm_type_txt' + no).value == "Service"|| document.getElementById('itm_type_txt' + no).value == "Non-Inventory Part") {
                                document.getElementById('qty_txt' + no).max = false;
                            } else {
                                if(onhand_now>data){
                                  //  document.getElementById('qty_txt' + no).max = data;
                                }else{
                                    document.getElementById('qty_txt' + no).max = onhand_now;
                                }

                            }


                        }
                    });
                }
            </script>
            <div class="modal fade" id="errorMsg" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Validation Error</h4>
                        </div>
                        <div class="modal-body" id="error_msg">

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="jobOrder" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Select Job Orders </h4>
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
                    </div>
                </div>
            </div>

            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
</div> <!--/.box  comment By Dilan-->

</section><!-- /.content -->
</div>
<!--/.content-wrapper--> 