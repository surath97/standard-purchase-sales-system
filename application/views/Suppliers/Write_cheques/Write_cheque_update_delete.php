<style>
    .text-center {
        text-align: center;
    }
    input[type=checkbox].switch + label {
        width: 34px;
        height: 14px;
        background: lightgray;
        display: inline-block;
        border-radius: 10px;
        position: relative;
        cursor: pointer;
        margin: 10px;
    }
    input[type=checkbox].switch + label:before, input[type=checkbox].switch + label:after {
        content: "";
        display: inline-block;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        position: absolute;
        top: -3px;
        left: 0;
        transition: all .2s;
    }
    input[type=checkbox].switch + label:after {
        box-shadow: 0px 1px 3px 0px rgba(0, 0, 0, 0.2), 0px 1px 1px 0px rgba(0, 0, 0, 0.14), 0px 2px 1px -1px rgba(0, 0, 0, 0.12);
    }
    input[type=checkbox].switch + label:before {
        background: lightgray;
        transform: scale3d(0, 0, 1);
    }
    input[type=checkbox].switch + label:active:before {
        transform: scale3d(3, 3, 1);
        opacity: 0;
    }
    input[type=checkbox].switch {
        display: none;
    }
    input[type=checkbox].switch:checked + label {
        background: rgba(3, 155, 229, 0.5);
    }
    input[type=checkbox].switch:checked + label:before, input[type=checkbox].switch:checked + label:after {
        left: 14px;
        background: #039be5;
    }
    input[type=checkbox].switch:disabled + label {
        opacity: 0.4;
        cursor: not-allowed;
    }
    input[type=checkbox].switch.green {
        display: none;
    }
    input[type=checkbox].switch.green:checked + label {
        background: rgba(4, 196, 52, 0.5);
    }
    input[type=checkbox].switch.green:checked + label:before, input[type=checkbox].switch.green:checked + label:after {
        background: #04c434;
    }
    input[type=checkbox].switch.red {
        display: none;
    }
    input[type=checkbox].switch.red:checked + label {
        background: rgba(244, 67, 54, 0.5);
    }
    input[type=checkbox].switch.red:checked + label:before, input[type=checkbox].switch.red:checked + label:after {
        background: #f44336;
    }
    .control-label{
        font-size: 14px!important;
        padding-top: 0px!important;
        text-align:left!important;
    }
    .form-control{
        border-radius:4px!important;
		padding-left: 8px!important;
		height:30px!important;
		width:100%!important;
    }
    .select2-selection{
        padding-left: 1px!important;
    }
    .select2-selection__rendered{
        padding-left: 8px!important;
        margin-top: -6px!important;
    }
    table td {
        padding: 0.5px !important;
    }
    .box-footer{
        border-top:none!important;
    }
    .box.box-primary {
        border-top-color: #3c8dbc00;
    }
    .select2-container .select2-selection--single{
		height:30px!important;
		width:100%!important;
	}
	.select2-container--default{
		width:100%!important;
	}
    .content-header .heading h1 {
        font-size: 24px;
        margin: 0;
        /* padding-top: 15px; */
    }
</style>
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="col-sm-4 heading" style="padding-bottom:15px;padding-left: 0px;">
            <h1>
                <i class="fa  fa-map-marker"></i>
                <?php
                    if($get_header[0]->pettyc=="petty"){
                        echo "Petty Cash";
                    }else{
                    ?>
                Write Cheques
                <?php } ?>
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-8 master-form-buttons">

            <a href="#" id="dateConElem" class="pull-right" style="margin: 20px 0;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>

            <label class="pull-right" style="margin: 20px 0;">

                <strong style="margin-right:10px;">
                    <span style="color:black;">
                        <i class="fa fa-user"></i> Saved User: &nbsp;
                    </span>
                    <?php if($get_header[0]->Update_User != ''){echo $get_header[0]->Update_User;}else{echo $get_header[0]->Save_User;}?>

                    <span style="color:black;padding-left:20px;">
                        <i class="fa fa-calendar"></i> Datetime: &nbsp;
                    </span>
                    <?php echo $get_header[0]->Save_Date_Time; ?>

                </strong>

            </label>

        </div>
    </section>


    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="">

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
            <div id="errorshow" class="alert alert-danger information col-sm-10" style="border: 2px solid rgb(204, 0, 51); padding: 10px 40px; border-radius: 10px; font-size: 16px;display:none; ">
                <i class="fa fa-thumbs-o-down fa-fw"></i>
                <span> <b>Warning</b></span>
                <div id="content-error"></div>
            </div>
            <div class="">
                <?PHP
                if($this->dateControlForm[16]->form == 'Write Cheques'){

                    $backDate = $this->dateControlForm[16]->backDate;
                    $forwardDate = $this->dateControlForm[16]->forwardDate;
                    $isCheckckb = $this->dateControlForm[16]->isCheckckb;
                }else{

                    $backDate =0;
                    $forwardDate =0;
                    $isCheckckb =0;
                }
                ?>

                <!--***********************Start creating your amazing application!**********************-->

                <form id="wc" class="form-horizontal validate-form" action="<?php echo base_url('Bank_con/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss()" onkeypress="return event.keyCode != 13;">
                <!-- <form id="wc" class="form-horizontal validate-form" action="<?php echo base_url('Bank_con/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss()"> -->

                    <div class="box box-primary col-sm-12" style="padding:15px;margin-bottom:5px;">

                        <input type="hidden" class="form-control" name="id_areaList" id="id_areaList" >
                        <input type="hidden" value="<?php echo $get_header[0]->ID; ?>" name="serial_no1" id="serial_no1" >
                        <?php echo form_error('id_areaList', '<div class="help-block validation_errors" style="color:red;"> ', '</div>'); ?>

                        <div class="col-sm-12" style="padding: 0 10px;">

                            <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                                <label for="bankAcc" class="control-label">Bank Acc<span style="color:red;" >*</span> </label>
                                <select name="bankAcc"  id="bankAcc" class="form-control " required="" onchange="" >
                                <option></option>
                                    <?php
                                    $Bankaccounts = $bankAcc['rowCount'];
                                    if($get_header[0]->pettyc=="petty"){
                                    for ($j = 0; $j < $Bankaccounts; $j++) {
                                        ?>
                                        <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"<?php
                                        if ($get_header[0]->Acc_Name == $bankAcc[$j]['value']) {
                                            echo 'selected';
                                        }else { echo'disabled';}
                                        ?> ><?php echo $bankAcc[$j]['text']; ?></option>
                                                <?php

                                        }

                                        }else{
                                        for ($j = 0; $j < $Bankaccounts; $j++) {
                                        ?>
                                        <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"<?php
                                        if ($get_header[0]->Acc_Name == $bankAcc[$j]['value']) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $bankAcc[$j]['text']; ?></option>
                                                <?php

                                        }
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('APacc'); ?>
                            </div>

                            <div class="col-sm-3 hide" style="padding-left: 0px;padding-right: 3px;">
                                <label for="className" class="control-label">Class&nbsp;  </label>
                                <select name="className"  id="className" class="form-control " onchange="" >
                                    <option></option>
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
                                    //
                                    ?>
                                </select>
                                <?php echo form_error('site'); ?>
                            </div>

                            <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;margin-bottom:15px">
                                <label for="site" class="control-label">Site&nbsp;<font color="red">*</font></label>
                                <select name="site"  id="site" class="form-control" required>
                                    <option></option>
                                    <?php
                                    foreach ($siteList as $list) {
                                        ?>
                                        <option  value="<?php echo $list->siteName; ?>"<?php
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
                            <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                <div class="col-sm-12">
                                    <div class="form-group   <?php if($get_header[0]->pettyc=="petty"){echo 'hidden';}?>">
                                        <label for="ship_id" class="control-label">Ship No&nbsp;</label>
                                            <select name="ship_id" id="ship_id" class="form-control">
                                                <?php if($get_header[0]->ship_no!=''){?>
                                                    <option value="<?PHP echo $get_header[0]->ship_id;?>" selected=""><?PHP echo $get_header[0]->ship_no;?></option>
                                                <?php }?>
                                                <?PHP foreach($shiplist as $s_list){?>
                                                    <option  value="<?PHP echo $s_list->id;?>"<?PHP if($get_header[0]->ship_no ==$s_list->shipment_no) echo 'hidden=""';?>><?PHP echo $s_list->shipment_no;?></option>
                                                <?PHP } ?>
                                            </select>
                                        <input type="hidden"  id="ship_no"  name="ship_no" />
                                    </div>
                                </div>
                            </div>



                        </div>

                        <div class="col-sm-12" style="padding: 0 10px;margin-top: -4px;">

                            <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                                <label for="payTo" class="control-label">Pay TO&nbsp;</label>
                                <select name="payTo"  id="payTo" class="form-control " required=""  onchange="isPayToVenORcus()" >
                                    <option></option>
                                    <!--<option>Add New</option> -->
                                    <?php
                                    foreach ($ven_cusList as $venders) {
                                        if (($get_header[0]->Name_Type == 'Vendor' AND $get_header[0]->Name_Vendor == $venders->ven_cus AND $venders->blist=1)
                                        OR ($get_header[0]->Name_Type == 'Customer' AND $get_header[0]->Name_Customer == $venders->ven_cus AND $venders->blist=1)
                                        OR $venders->blist!=1) {

                                        }else{
                                            continue;
                                        }


                                        if ($get_header[0]->Name_Type == 'Vendor') {
                                            ?>
                                            <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                            if ($get_header[0]->Name_Vendor == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $venders->ven_cus; ?></option>
                                                    <?php
                                                }
                                        else if($get_header[0]->Name_Type == 'Other Name') {
                                            ?>
                                            <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                            if ($get_header[0]->Name_Other_Name == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $venders->ven_cus; ?></option>
                                            <?php
                                        }
                                        else if($get_header[0]->Name_Type == 'Employee') {
                                            ?>
                                            <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                            if ($get_header[0]->Name_Employee == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $venders->ven_cus; ?></option>
                                            <?php
                                        } else {
                                                    ?>
                                            <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                            if ($get_header[0]->Name_Customer == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $venders->ven_cus; ?></option>
                                                    <?php
                                                }
                                            }
                                            ?>
                                </select>
                                <?php echo form_error('payTo'); ?>
                            </div>

                            <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                                <label for="memo" class="control-label">Memo</label>
                                <input type="text" class="form-control voidMemo" value="<?php echo $get_header[0]->Memo; ?>" name="memo" id="memo" placeholder="memo">
                                <?php echo form_error('memo'); ?>
                            </div>
                            <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                <label for="chequNo" class="control-label">
                                    <?php
                                    if($get_header[0]->pettyc=="petty"){
                                        echo "Voucher No&nbsp;";
                                    }else{
                                    ?>
                                    Cheque No&nbsp;
                                    <?php } ?>
                                </label>
                                <input type="text" class="form-control" value="<?php echo $get_header[0]->Cheque_No; ?>" name="chequNo" id="chequNo" placeholder="chequ no">
                                <?php echo form_error('chequNo'); ?>
                            </div>



                            <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                <label for="chequNo" class="control-label">
                                    <?php
                                    if($get_header[0]->pettyc=="petty"){
                                        echo "Petty Cash No &nbsp;";
                                    }else{
                                    ?>
                                    Write Cheque No&nbsp;
                                    <?php } ?>
                                </label>
                                <input type="text" class="form-control" readonly="" name="serialNo" id="serialNo" placeholder="serial No" value="<?php echo $get_header[0]->SerialNo; ?>" style="font-weight: bold;text-align: right">
                                <?php echo form_error('name'); ?>
                            </div>

                        </div>

                        <div class="col-sm-12" style="padding: 0 10px;margin-top: 4px;">

                            <div class="col-sm-6" style="padding-left: 0px;padding-right: 3px;padding-top: 20px;">
                                <div class="col-sm-2" style="padding-left: 0px;">
                                    <label for="Amount" class="control-label">Amount&nbsp;&nbsp;</label>
								</div>
								<div class="col-sm-10">
                                    <label  id="words" class=" control-label" style="font-family: cursive"> &nbsp;</label>
								</div>
                                <?php echo form_error('name'); ?>
                            </div>

                            <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                <label for="totalamountpaid" class="control-label">Total&nbsp;</label>
                                <input type="text" class="form-control" readonly="" style="text-align: right"  value="<?php echo number_format($get_header[0]->Amount, '2', '.', ','); ?>" name="totalamountpaid" id="totalamountpaid" placeholder="total" onchange="numToWords()">
                                <?php echo form_error('totalamountpaid'); ?>
                            </div>



                            <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                <div class="col-sm-12">
                                    <div class="form-group  <?php if($get_header[0]->pettyc=="petty"){echo 'hidden';}?>">
                                        <label for="chqueDate" class="control-label">Cheque Date&nbsp;</label>
                                        <div class=" input-group">
                                            <input type="text" class="form-control date-picker2 required " value="<?php echo $get_header[0]->Cheque_Date; ?>" data-date-format="yyyy-mm-dd"  name="chqueDate" id="chqueDate" placeholder="" <?php if( $get_header[0]->PD!="1"){echo "disabled";} ?>>
                                            <div class="input-group-addon">
                                                <input type="checkbox" id="c_date"  name="c_date" value="1" <?php if( $get_header[0]->PD=="1"){echo "checked";} ?>>
                                            </div>
                                        </div>
                                        <?php echo form_error('chqueDate'); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-2 pull-right" style="padding-left: 0px;padding-right: 3px;" <?php //if(empty($get_header[0]->pettyc) || $get_header[0]->pettyc == NULL){echo 'hidden';}?>>
                                <label for="date" class="control-label">Date &nbsp;<span style="color:red;" >*</span></label>
                                <div class=" input-group">
                                    <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="date" id="date" required="" value="<?php echo $get_header[0]->Date; ?>" placeholder="" onchange="validateDate();validatepostingDate();" >
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                                <?php echo form_error('date'); ?>
                            </div>

                        </div>

                    </div>


                        <div class="box box-primary col-sm-10" style="padding:0 15px;">

                            <!-- form start -->

                                <input id="voided" name="voided" type="hidden" />
                                <div id="updateModal" class="modal fade" role="dialog" >
                                    <?php
                                        if($get_header[0]->pettyc=="petty"){ ?>
                                            <input type="hidden" name="typ" value="petty"/>
                                        <?php }else { ?>
                                        <input type="hidden" name="typ" value=""/>
                                        <?php }
                                    ?>
                                    <div class="modal-dialog" style="border:8px solid #222d32;">

                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header " style="background:#222d32;color:white;" >
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                <h4 class="modal-title">Update Transaction</h4>
                                            </div>
                                            <div class="modal-body" id="errormodal" style="text-align: left;">
                                                <p>Are you sure you want to update this transaction.</p>
                                                <?php
                                                    if(count($setoff)>0){?>

                                                <p>This transaction has linked to other transactions are you sure you want to proceed?</p>

                                                <?php } ?>
                                            </div>
                                            <div class="modal-footer">
                                                <center><button type="submit"  id="update" name="update" value="update" class="btn btn-danger" >YES</button>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center>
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
                                            </div>
                                            <div class="modal-footer">
                                                <!-- <center><a href="<?php //echo base_url('Bank_con/DeleteWC/') . "/" . $get_header[0]->ID; ?>" ><button type="button" class="btn btn-danger" >YES</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center> -->
                                                <center><button type="submit" id="remove" name="remove" value="remove" class="btn btn-danger" >YES</button>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- <input type="hidden" class="form-control" name="id_areaList" id="id_areaList" > -->
                                <!-- <input type="hidden" value="<?php echo $get_header[0]->ID; ?>" name="serial_no1" id="serial_no1" >   -->
                                <!-- <?php echo form_error('id_areaList', '<div class="help-block validation_errors" style="color:red;"> ', '</div>'); ?> -->
                                <div class="box-body ">
                                    <div class="col-sm-12 hide">
                                        <div class="col-sm-4" >
                                            <!-- <div class="form-group ">
                                                <label for="bankAcc" class="col-sm-4 control-label">Bank Acc<span style="color:red;" >*</span> </label>
                                                <div class="col-sm-8  ">
                                                    <select name="bankAcc"  id="bankAcc" class="form-control " required="" onchange="" >
                                                    <option></option>
                                                        <?php
                                                        // $Bankaccounts = $bankAcc['rowCount'];
                                                        // if($get_header[0]->pettyc=="petty"){
                                                        // for ($j = 0; $j < $Bankaccounts; $j++) {
                                                        //     ?>
                                                        //     <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"<?php
                                                        //     if ($get_header[0]->Acc_Name == $bankAcc[$j]['value']) {
                                                        //         echo 'selected';
                                                        //     }else { echo'disabled';}
                                                        //     ?> ><?php //echo $bankAcc[$j]['text']; ?></option>
                                                        //             <?php

                                                        //     }

                                                        //     }else{
                                                        //     for ($j = 0; $j < $Bankaccounts; $j++) {
                                                        //     ?>
                                                        //     <option data="" value="<?php //echo $bankAcc[$j]['value']; ?>"<?php
                                                        //     if ($get_header[0]->Acc_Name == $bankAcc[$j]['value']) {
                                                        //         echo 'selected';
                                                        //     }
                                                        //     ?>><?php //echo $bankAcc[$j]['text']; ?></option>
                                                        //             <?php

                                                        //     }

                                                        // }
                                                        ?>
                                                    </select>
                                                    <?php //echo form_error('APacc'); ?>
                                                </div>
                                            </div> -->

                                            <div class="form-group ">
                                                <!-- <label for="payTo" class="col-sm-4 control-label">Pay TO&nbsp;</label>
                                                <div class="col-sm-8  ">
                                                    <select name="payTo"  id="payTo" class="form-control " required=""  onchange="isPayToVenORcus()" >
                                                        <option></option>
                                                        <?php
                                                        // foreach ($ven_cusList as $venders) {
                                                        //     if (($get_header[0]->Name_Type == 'Vendor' AND $get_header[0]->Name_Vendor == $venders->ven_cus AND $venders->blist=1)
                                                        //     OR ($get_header[0]->Name_Type == 'Customer' AND $get_header[0]->Name_Customer == $venders->ven_cus AND $venders->blist=1)
                                                        //     OR $venders->blist!=1) {

                                                        //     }else{
                                                        //         continue;
                                                        //     }


                                                        //     if ($get_header[0]->Name_Type == 'Vendor') {
                                                        //         ?>
                                                        //         <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                                        //         if ($get_header[0]->Name_Vendor == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                        //             echo 'selected';
                                                        //         }
                                                        //         ?>><?php echo $venders->ven_cus; ?></option>
                                                        //                 <?php
                                                        //             }
                                                        //     else if($get_header[0]->Name_Type == 'Other Name') {
                                                        //         ?>
                                                        //         <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                                        //         if ($get_header[0]->Name_Other_Name == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                        //             echo 'selected';
                                                        //         }
                                                        //         ?>><?php echo $venders->ven_cus; ?></option>
                                                        //         <?php
                                                        //     }
                                                        //     else if($get_header[0]->Name_Type == 'Employee') {
                                                        //         ?>
                                                        //         <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                                        //         if ($get_header[0]->Name_Employee == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                        //             echo 'selected';
                                                        //         }
                                                        //         ?>><?php echo $venders->ven_cus; ?></option>
                                                        //         <?php
                                                        //     } else {
                                                        //                 ?>
                                                        //         <option  data-type="<?php echo $venders->Type;?>"  value="<?php echo $venders->ven_cus; ?>"<?php
                                                        //         if ($get_header[0]->Name_Customer == $venders->ven_cus AND $venders->Type==$get_header[0]->Name_Type) {
                                                        //             echo 'selected';
                                                        //         }
                                                        //         ?>><?php echo $venders->ven_cus; ?></option>
                                                        //                 <?php
                                                        //             }
                                                        //         }
                                                                ?>
                                                    </select>
                                                    <?php echo form_error('payTo'); ?>
                                                </div> -->
                                            </div>

                                            <div class="form-group">
                                                <!-- <label for="totalamountpaid" class="col-sm-4 control-label">Total&nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" readonly="" style="text-align: right"  value="<?php //echo number_format($get_header[0]->Amount, '2', '.', ','); ?>" name="totalamountpaid" id="totalamountpaid" placeholder="total" onchange="numToWords()">
                                                    <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');         ?>
                                                    <?php //echo form_error('totalamountpaid'); ?>
                                                </div> -->
                                            </div>

                                        </div>

                                        <div class="col-sm-4">

                                            <div class="form-group">
                                                <!-- <label for="serialNo" class="col-sm-4 control-label">Serial No&nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" readonly="" name="serialNo" id="serialNo" placeholder="serial No" value="<?php echo $get_header[0]->SerialNo; ?>" style="font-weight: bold">
                                                    <?php //echo form_error('name'); ?>
                                                </div> -->
                                            </div>

                                            <div class="form-group ">
                                                <!-- <label for="chequNo" class="col-sm-4 control-label">
                                                    <?php
                                                    if($get_header[0]->pettyc=="petty"){
                                                        echo "Voucher No&nbsp;";
                                                    }else{
                                                    ?>
                                                    Cheque No&nbsp;
                                                    <?php } ?>
                                                </label>
                                                <div class="col-sm-8  ">
                                                    <input type="text" class="form-control" value="<?php echo $get_header[0]->Cheque_No; ?>" name="chequNo" id="chequNo" placeholder="chequ no">
                                                    <?php echo form_error('chequNo'); ?>
                                                </div> -->
                                            </div>

                                            <div class="form-group   <?php if($get_header[0]->pettyc=="petty"){echo 'hidden';}?>">
                                                <!-- <label for="ship_id" class="col-sm-4 control-label">Ship No&nbsp;</label>
                                                <div class="col-sm-8  ">
                                                    <select name="ship_id" id="ship_id" class="form-control">
                                                    <?php if($get_header[0]->ship_no!=''){?>
                                                    <option value="<?PHP echo $get_header[0]->ship_id;?>" selected=""><?PHP echo $get_header[0]->ship_no;?></option>
                                                    <?php }?>
                                                    <?PHP foreach($shiplist as $s_list){?>
                                                    <option  value="<?PHP echo $s_list->id;?>"<?PHP if($get_header[0]->ship_no ==$s_list->shipment_no) echo 'hidden=""';?>><?PHP echo $s_list->shipment_no;?></option>
                                                    <?PHP } ?>
                                                    </select>
                                                </div>
                                                <input type="hidden"  id="ship_no"  name="ship_no" /> -->
                                            </div>

                                        </div>

                                        <div class="col-sm-4">

                                            <div class="form-group hide">
                                                <label for="billNo" class="col-sm-4 control-label text-left" >Voucher No&nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control dissableSelect" value="<?php echo $get_header[0]->SerialNo; ?>" name="billNo" id="billNo" style="font-weight: bold" placeholder="bill No">
                                                    <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                                    <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');            ?>
                                                    <?php echo form_error('billNo'); ?>
                                                </div>
                                            </div>

                                            <!-- <div class="form-group  hide">
                                                <label for="date" class="col-sm-4 control-label">Date &nbsp;<span style="color:red;" >*</span></label>
                                                <div class="col-sm-8 ">
                                                    <div class=" input-group">
                                                        <input type="text" class="form-control date-picker" value="<?php echo $get_header[0]->Date; ?>" data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                                                        <div class="input-group-addon">
                                                            <i class="fa fa-calendar"></i>
                                                        </div>
                                                    </div>
                                                    <?php //echo form_error('date'); ?>
                                                </div>
                                            </div> -->

                                            <div class="form-group ">
                                                <!-- <label for="site" class="col-sm-4 control-label">Site&nbsp;  </label>
                                                <div class="col-sm-8  ">
                                                    <select name="site"  id="site" class="form-control " onchange="addNewSite()" >
                                                        <option></option>
                                                        <option>Add New</option>
                                                        <?php
                                                        foreach ($siteList as $list) {
                                                            ?>
                                                            <option  value="<?php echo $list->siteName; ?>"<?php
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
                                                </div> -->
                                            </div>

                                            <!-- <div class="form-group ">
                                                <label for="className" class="col-sm-4 control-label">Class&nbsp;  </label>
                                                <div class="col-sm-8  ">
                                                    <select name="className"  id="className" class="form-control " onchange="" >
                                                        <option></option>
                                                        <?php
                                                        // foreach ($classList as $list) {
                                                        //     ?>
                                                        //     <option  value="<?php //echo $list->className; ?>"<?php
                                                        //     if ($get_header[0]->Class == $list->className) {
                                                        //         echo 'selected';
                                                        //     }
                                                        //     ?>><?php //echo $list->className; ?></option>
                                                        //     <?php
                                                        // }
                                                        //
                                                        ?>
                                                    </select>
                                                    <?php //echo form_error('site'); ?>
                                                </div>
                                            </div> -->

                                        </div>

                                        <div class="col-sm-8">

                                            <div class="form-group">
                                                <!-- <label for="Amount" class="col-sm-2 control-label">Amount&nbsp;</label>
                                                <div class="col-sm-10">
                                                    <label  id="words" class=" control-label" style="font-family: cursive"> &nbsp;</label>
                                                    <?php //echo form_error('name'); ?>
                                                </div> -->
                                            </div>
                                            <div class="form-group">
                                                <!-- <label for="memo" class="col-sm-2 control-label">Memo</label>
                                                <div class="col-sm-10">
                                                    <?php //echo form_error('memo'); ?>
                                                    <input type="text" class="form-control voidMemo" value="<?php echo $get_header[0]->Memo; ?>" name="memo" id="memo" placeholder="memo">
                                                </div> -->
                                            </div>

                                        </div>

                                        <div class="col-sm-4">

                                            <div class="form-group  <?php if($get_header[0]->pettyc=="petty"){echo 'hidden';}?>">
                                                <!-- <label for="chqueDate" class="col-sm-4 control-label">Cheque Date&nbsp;</label>
                                                <div class="col-sm-8 ">
                                                    <div class=" input-group">
                                                        <input type="text" class="form-control date-picker2 required " value="<?php echo $get_header[0]->Cheque_Date; ?>" data-date-format="yyyy-mm-dd"  name="chqueDate" id="chqueDate" placeholder="" <?php if( $get_header[0]->PD!="1"){echo "disabled";} ?>>
                                                        <div class="input-group-addon">
                                                            <input type="checkbox" id="c_date"  name="c_date" value="1" <?php if( $get_header[0]->PD=="1"){echo "checked";} ?>>
                                                        </div>
                                                    </div>
                                                    <?php //echo form_error('chqueDate'); ?>
                                                </div> -->
                                            </div>

                                            <div class="form-group ">
                                                <!-- <label for="" class="col-sm-4 control-label">Create User </label>
                                                <div class="col-sm-8 ">
                                                    <div class=" input-group">
                                                        <input type="text" class="form-control" value="<?php if($get_header[0]->Update_User != ''){echo $get_header[0]->Update_User;}else{echo $get_header[0]->Save_User;}?>" readonly>
                                                    </div>
                                                </div> -->
                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-sm-12">


                                        <div class="col-sm-4">

                                            <div class="form-group hide">
                                                <label for="currency_md_txt" class="col-sm-4 control-label">Currency &nbsp;</label>
                                                <div class="col-sm-8">
                                                    <select name="currency_md_txt"  id="currency_md_txt" class="form-control" onchange="addCurrency()">
                                                        <option></option>
                                                        <?php
                                                        foreach ($currency as $row) {
                                                            ?>
                                                            <option value="<?php echo $row->curanSymble; ?>"<?php
                                                            if ($row->curanSymble == $_SESSION['session_user_data']['homeCurr']) {
                                                                echo 'selected';
                                                            }
                                                            ?> ><?php echo $row->curanSymble; ?></option>
                                                            <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <ul class="nav nav-tabs">
                                        <li class="active"><a data-toggle="tab" href="#Expenses">Expenses</a></li>
                                        <li class="<?php  if($get_header[0]->pettyc=="petty"){echo "hidden";}?>"><a data-toggle="tab" href="#items">Items</a></li>
                                    </ul>

                                    <br>

                                    <div class="box-body tab-content">
                                        <div id="Expenses" class="tab-pane fade in active">
                                            <div class=" panel panel-body well " style="margin-bottom: 0px;padding-top: 5px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
                                                <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                                                <div class="col-sm-12" style=" max-width: 450;padding-left: 5px;padding-right: 5px;">    <!--max-height: 300px; overflow-y: scroll;-->
                                                    <table style="table-layout: fixed" id="tableExp" name="my_data_table_3_bill" class="my_data_table_3_bill my_data_table table table-bordered table-striped table-hover table-responsive ">

                                                        <colgroup>
                                                            <col width="20%"/>
                                                            <col width="15%"/>
                                                            <col width="15%"/>
                                                            <col width="15%"/>
                                                            <!-- <col width="15%"/> -->
                                                            <col width="15%"/>
                                                            <col width="3%"/>
                                                        </colgroup>
                                                        <thead style="background-color: white;" class="form-group-sm">
                                                            <tr>
                                                                <th class="text-center">Account</th>
                                                                <th class="text-center">Amount</th>
                                                                <th class="text-center">Memo</th>
                                                                <th class="text-center">Name</th>
                                                                <th class="text-center hide">Class</th>
                                                                <th class="text-center"> Site</th>
                                                                <th class="text-center"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>


                                                            <?php
                                                            $account = $accountCmbData['rowCount'];
                                                            $rowCount = $get_Expence_table['numRow'];

                                                            if ($get_Item_table['numRow'] > $get_Expence_table['numRow']) {
                                                                $rowCount2 = $get_Item_table['numRow'];
                                                            } else {
                                                                $rowCount2 = $get_Expence_table['numRow'];
                                                            }

                                                            if ($rowCount < 1) {
                                                                ?>


                                                                <?php
                                                                $account = $accountCmbData['rowCount'];
                                                                for ($i = 0; $i < 2; $i++) {
                                                                    ?>
                                                                    <tr>
                                                                        <td id="account_td<?php echo $i; ?>" >
                                                                            <select name="account_se<?php echo $i; ?>" class="form-control-sm  selectize" id="account_se<?php echo $i; ?>"  style="width: 100%" onchange="loadVenderORcus('<?php echo $i; ?>')" >
                                                                                <option></option>

                                                                                <?php for ($j = 0; $j < $account; $j++) { ?>

                                                                                    <option value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                                                                <?PHP } ?>

                                                                                <!--                                                                    <option></option>-->

                                                                            </select>
                                                                        </td>
                                                                        <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;text-align: right;"  onchange="calcTot();" onblur="convertTo_decimalPlacess('amount_txt<?php echo $i; ?>');
                                                                                        calculateTotAmount('<?php echo $i; ?>');
                                                                                       "  ></td><!-- onchange="calcRate('<?php // echo $i;                                             ?>')"  -->
                                                                        <td id="memo_t<?php echo $i; ?>"><input type="text" id="memo_td<?php echo $i; ?>" name="memo_td<?php echo $i; ?>" class="form-control" rows="1" placeholder="" style="font-size:9;width: 100%"  > </td>
                                                                        <td id="vender_td<?php echo $i; ?>">
                                                                            <select name="vender_cus_se<?php echo $i; ?>" class="form-control-sm  ab selectize" id="vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 100%" >
                                                                                <option></option>
                                                                                <?PHP
                                                                                foreach ($ven_cusList as $row) {
                                                                                    if($row->blist==1){continue;}
                                                                                    ?>
                                                                                    <option data-type="<?php echo $row->Type;?>" value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                                                    <?PHP
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </td>
                                                                        <td id="class_td<?php echo $i; ?>" >
                                                                            <select name="class_se<?php echo $i; ?>" class="form-control-sm  " id="class_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" >
                                                                                <?PHP
                                                                                foreach ($classList as $row) {
                                                                                    ?>
                                                                                    <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                                                    <?PHP
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </td>
                                                                        <td id="site_td<?php echo $i; ?>" >
                                                                            <select name="site_se<?php echo $i; ?>" class="form-control-sm  " id="site_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" >
                                                                                <?PHP
                                                                                foreach ($siteList as $row) {
                                                                                    ?>
                                                                                    <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                                                    <?PHP
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </td>

                                                                        <td id="delete_td" class="text-blue text-center">
                                                                            <button id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>');
                                                                                            calcTot();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                                        </td>
                                                                        <td   id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm hidden" rows="1" placeholder="" style="font-size: 9;width: 100%"  > </td>
                                                                        <td id="accType_td<?php echo $i; ?>">

                                                                            <input type="text"  class="form-control-sm hidden" name="accType_txt<?php echo $i; ?>" id="accType_txt<?php echo $i; ?>" >



                                                                        </td>


                                                                    </tr>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>


                                                            <?php
                                                            $account = $accountCmbData['rowCount'];
                                                            $rowCount = $get_Expence_table['numRow'];

                                                            //if($get_Item_table['numRow']>$get_Expence_table['numRow']){
                                                            $rowCount2 = $get_Item_table['numRow'];
                                                            //}else{
                                                            $rowCount3 = $get_Expence_table['numRow'];
                                                            //}
                                                            $item = $accountCmbData['rowCount'];
                                                            for ($i = 0; $i < $rowCount; $i++) {
                                                                ?>
                                                                <tr>
                                                                    <td id="account_td<?php echo $i; ?>" ><select name="account_se<?php echo $i; ?>" class="form-control-sm selectize" id="account_se<?php echo $i; ?>"  style="width: 100%" onchange="loadVenderORcus('<?php echo $i; ?>')" >
                                                                            <option></option>

                                                                            <?php for ($j = 0; $j < $account; $j++) { ?>

                                                                                <option value="<?php echo $accountCmbData[$j]['value']; ?>"<?php
                                                                                if ($get_Expence_table['res'][$i]->Acc_Name == $accountCmbData[$j]['value']) {
                                                                                    echo 'selected';
                                                                                }
                                                                                ?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                                                                    <?PHP } ?>

                                                                            <!--                                                                    <option></option>-->

                                                                        </select></td>
                                                                    <td id="amout_td<?php echo $i; ?>"><input type="text" value="<?php echo number_format($get_Expence_table['res'][$i]->Amount, '2', '.', ','); ?>" class="form-control dissableSelect" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;text-align: right;"  onchange=""  onblur="convertTo_decimalPlacess('amount_txt<?php echo $i; ?>');
                                                                                calculateTotAmount('<?php echo $i; ?>');
                                                                                calcTot();"></td><!-- onchange="calcRate('<?php // echo $i;                                     ?>')"  -->
                                                                    <td id="memo_t<?php echo $i; ?>"><input type="text" value="<?php echo $get_Expence_table['res'][$i]->Memo; ?>" id="memo_td<?php echo $i; ?>" name="memo_td<?php echo $i; ?>" class="form-control dissableSelect voidMemo" rows="1" placeholder="" style="font-size: 9;width: 100%;"  > </td>
                                                                    <td id="vender_td<?php echo $i; ?>" ><select name="vender_cus_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 100%" >
                                                                            <option></option>
                                                                            <?PHP
                                                                            foreach ($ven_cusList as $row) {

                                                                                if (($get_Expence_table['res'][$i]->Customer_type == 'Vendor' AND $get_Expence_table['res'][$i]->Vendor_Job == $row->ven_cus AND $row->blist=1)
                                                                                OR ($get_Expence_table['res'][$i]->Customer_type == 'Customer' AND $get_Expence_table['res'][$i]->Customer_Job == $row->ven_cus AND $row->blist=1)
                                                                                OR $row->blist!=1) {

                                                                                }else{
                                                                                    continue;
                                                                                }

                                                                                if ($get_Expence_table['res'][$i]->Customer_type == 'Vendor') {
                                                                                        if ($row->Type == 'Vendor') {
                                                                                        ?>
                                                                                        <option data-type="<?php echo $row->Type;?>"  value="<?PHP echo $row->ven_cus ?>"<?php
                                                                                        if ($get_Expence_table['res'][$i]->Vendor_Job == $row->ven_cus) {
                                                                                            echo 'selected';
                                                                                        }
                                                                                        ?>><?PHP echo $row->ven_cus ?></option>
                                                                                                <?PHP
                                                                                        }
                                                                                    } else {
                                                                                        if ($row->Type == 'Customer') {
                                                                                            ?>
                                                                                        <option  data-type="<?php echo $row->Type;?>"  value="<?PHP echo $row->ven_cus ?>"<?php
                                                                                        if ($get_Expence_table['res'][$i]->Customer_Job == $row->ven_cus) {
                                                                                            echo 'selected';
                                                                                        }
                                                                                        ?>><?PHP echo $row->ven_cus ?></option>
                                                                                                <?PHP
                                                                                        }
                                                                                    }
                                                                           }
                                                                                    ?>
                                                                        </select></td>
                                                                    <td hidden id="class_td<?php echo $i; ?>" ><select name="class_se<?php echo $i; ?>" class="form-control-sm ab " id="class_se<?php echo $i; ?>"  style="width: 100%" >
                                                                            <?PHP
                                                                            foreach ($classList as $row) {
                                                                                ?>
                                                                                <option value="<?PHP echo $row->className ?>"<?php
                                                                                if ($get_Expence_table['res'][$i]->Class == $row->className) {
                                                                                    echo 'selected';
                                                                                }
                                                                                ?>><?PHP echo $row->className ?></option>
                                                                                        <?PHP
                                                                                    }
                                                                                    ?>
                                                                        </select></td>
                                                                    <td id="site_td<?php echo $i; ?>" ><select name="site_se<?php echo $i; ?>" class="form-control-sm ab " id="site_se<?php echo $i; ?>"  style="width: 100%" >
                                                                            <?PHP
                                                                            foreach ($siteList as $row) {
                                                                                ?>
                                                                                <option value="<?PHP echo $row->siteName ?>"<?php
                                                                                if ($get_Expence_table['res'][$i]->Site == $row->siteName) {
                                                                                    echo 'selected';
                                                                                }
                                                                                ?>><?PHP echo $row->siteName ?></option>
                                                                                        <?PHP
                                                                                    }
                                                                                    ?>
                                                                        </select></td>

                                                                    <td id="delete_td" class="text-blue text-center">
                                                                        <button id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>');calcTot(); $(this).parent().closest('tr').fadeOut();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                                    </td>
                                                                    <td class="hide"  id="userType_t<?php echo $i; ?>"><input type="text" value="<?php echo $get_Expence_table['res'][$i]->Customer_type; ?>" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 100%"  > </td>
                                                                    <td class="hide"  id="id_t<?php echo $i; ?>"><input type="text" value="<?php echo $get_Expence_table['res'][$i]->ID; ?>" id="id_txt<?php echo $i; ?>" name="id_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 100%"  > </td>
                                                                    <td class="hide" id="accType_td<?php echo $i; ?>"> <input type="text"  class="form-control-sm" name="accType_txt<?php echo $i; ?>" id="accType_txt<?php echo $i; ?>" value="<?php
                                                                        // if (strtolower($get_Expence_table['res'][$i]->Customer_type) == "customer" ) { // COMMENTED 2022/06/13 Ja000634
                                                                        if (strtolower($get_Expence_table['res'][$i]->Customer_type) == "customer" && ($get_Expence_table['res'][$i]->accountType) == "Account Receivable" ) { // ADDED 2022/06/13 Ja000634
                                                                            echo "receivable";
                                                                        } else if (strtolower($get_Expence_table['res'][$i]->Customer_type) == "vendor") {
                                                                            echo "payable";
                                                                        } else {
                                                                            echo ""; // COMMENTED 2022/06/13 Ja000634
                                                                        }
                                                                        ?>">


                                                                        <!-- 2023/03/17 - Ja000750 -->
                                                                        <input type='hidden'  id='budget_request_headerId<?php echo $i; ?>'  name='budget_request_headerId<?php echo $i; ?>' value="<?php echo $get_Expence_table['res'][$i]->budget_request_headerId;?>" class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                                                        <input type='hidden'  id='budget_request_serialNo<?php echo $i; ?>'  name='budget_request_serialNo<?php echo $i; ?>' value="<?php echo $get_Expence_table['res'][$i]->budget_request_serialNo;?>" class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                                                        <input type='hidden'  id='budget_request_gridId<?php echo $i; ?>'  name='budget_request_gridId<?php echo $i; ?>' value="<?php echo $get_Expence_table['res'][$i]->budget_request_gridId;?>" class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >


                                                                    </td>



                                                                </tr>
                                                                <?php
                                                            }
                                                            ?>
                                                        </tbody>

                                                        <!-- <tfoot class="no-padding">
                                                            <tr style="">
                                                                <td>
                                                                    <div class="col-sm-2">
                                                                        <?php IF( $get_header[0]->Type !='PayBill'){
                                                                            if($get_header[0]->Memo=='VOID'){
                                                                                ?>

                                                                                <?php
                                                                            }else{
                                                                                ?>
                                                                                <div class="">

                                                                                    <?php   if($get_header[0]->pettyc=="petty"){
                                                                                        ?>
                                                                                        <label for="k" id="f" class="control-label">Void&nbsp;</label>
                                                                                    <?php
                                                                                    }else if($get_header[0]->pettyc!="petty" && $get_header[0]->app!='T'){
                                                                                        ?>
                                                                                        <label for="k" id="f" class="control-label">Void Cheque&nbsp;</label>
                                                                                    <?php
                                                                                    }?>

                                                                                    <div class=" <?php if($get_header[0]->pettyc!="petty" && $get_header[0]->app=='T'){echo 'hide';} ?>">
                                                                                        <input type="checkbox" id="switch1" class='switch' value="1" onchange="void_transaction()" name="switch1" />
                                                                                        <label for="switch1"></label>
                                                                                    </div>
                                                                                </div>
                                                                                <?php
                                                                            }

                                                                        }?>
                                                                    </div>
                                                                </td>
                                                                <td></td>
                                                                <td>
                                                                    <label for="exRate" class="control-label" style="text-align:center!important">Ex.Rate&nbsp;</label>
                                                                    <div class=" input-group">
                                                                        <input type="text" readonly="" class="form-control" name="exRate"  id="exRate" placeholder="" value="<?php echo $_SESSION['session_user_data']['rate']; ?>">
                                                                        <div class="input-group-addon">
                                                                            <i class="">LKR</i>
                                                                        </div>
                                                                    </div>
                                                                    <?php echo form_error('exRate'); ?>
                                                                </td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td>
                                                                    <div class="col-sm-2">
                                                                        <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>

                                                                        <?php if (count($wctopaybill) < 1) {
                                                                            ?>
                                                                            <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right dissableInput"><i class="fa fa-eraser"></i> Add Lines</button>

                                                                        <?php } ?>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tfoot>     -->

                                                    </table>
                                                </div>
                                                <br><br>  <br><br>
                                                <div >

                                                </div>
                                                <div class="col-sm-12 no-padding">
                                                    <div class="col-sm-2">
                                                    <?php IF( $get_header[0]->Type !='PayBill'){
                                                            if($get_header[0]->Memo=='VOID'){
                                                                ?>

                                                                <?php
                                                            }else{
                                                                ?>
                                                                <div class="">

                                                                    <?php   if($get_header[0]->pettyc=="petty"){
                                                                        ?>
                                                                        <label for="k" id="f" class="control-label">Void&nbsp;</label>
                                                                    <?php
                                                                    }else if($get_header[0]->pettyc!="petty" && $get_header[0]->app!='T'){
                                                                        ?>
                                                                        <label for="k" id="f" class="control-label">Void Cheque&nbsp;</label>
                                                                    <?php
                                                                    }?>

                                                                    <div class=" <?php if($get_header[0]->pettyc!="petty" && $get_header[0]->app=='T'){echo 'hide';} ?>">
                                                                        <input type="checkbox" id="switch1" class='switch' value="1" onchange="void_transaction()" name="switch1" />
                                                                        <label for="switch1"></label>
                                                                    </div>
                                                                </div>
                                                                <?php
                                                            }

                                                        }?>
                                                    </div>
                                                    <div class="col-sm-2" style="margin-left:1.6%;">
                                                    </div>
                                                    <div class="col-sm-2 ">
                                                        <div class="">
                                                            <label for="exRate" class="control-label" style="text-align:center!important;">Ex.Rate&nbsp;</label>
                                                            <div class="">
                                                                <div class=" input-group">
                                                                    <input type="text" readonly="" class="form-control" name="exRate"  id="exRate" placeholder="" value="<?php echo $_SESSION['session_user_data']['rate']; ?>">
                                                                    <div class="input-group-addon">
                                                                        <i class="">LKR</i>
                                                                    </div>
                                                                </div>
                                                                <?php echo form_error('exRate'); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2">
                                                    </div>
                                                    <div class="col-sm-2">
                                                    </div>
                                                    <div class="col-sm-2 pull-right no-padding" >
                                                        <div class="">
                                                            <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>

                                                            <?php if (count($wctopaybill) < 1) {
                                                                ?>
                                                                <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right dissableInput" style="margin-right:10px;margin-top:-10px;"><i class="fa fa-eraser"></i> Add Lines</button>

                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <!--==============================================================Item Table================================-->
                                        <div id="items" class="tab-pane fade in  ">
                                            <div class=" panel panel-body well " style="margin-bottom: 0px;padding-top: 5px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
                                                <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                                                <div class="" style="width:inherit; max-width: 450;padding-left: 5px;padding-right: 5px;">
                                                    <table id="tableItem" name="my_data_table_3_item" class="my_data_table_3_item table table-bordered table-striped table-hover table-responsive ">
                                                        <colgroup>
                                                            <col width="20%"/>
                                                            <col width="15%"/>
                                                            <col width="10%"/>
                                                            <col width="10%"/>
                                                            <col width="10%"/>
                                                            <col width="15%"/>
                                                            <col width="15%"/>
                                                            <col width="3%"/>
                                                        </colgroup>
                                                        <thead style="background-color: white;" class="form-group-sm">
                                                            <tr>
                                                                <th class="text-center">Item</th>
                                                                <th class="text-center">Description</th>
                                                                <th class="text-center">Qty</th>
                                                                <th class="text-center">Cost</th>
                                                                <th class="text-center">Amount</th>
                                                                <th class="text-center"> Class</th>
                                                                <th class="text-center"> Site</th>
                                                                <!--<th>Vender/Customer</th>-->
                                                                <th class="text-center"></th>
                                                                <th class="hide">itemID</th>

                                                                <!--<th>Action </th>-->
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $rowCount = $get_Item_table['numRow'];
                                                            $item = $itemCmbData['rowCount'];
                                                            for ($i = 0; $i < $rowCount; $i++) {
                                                                ?>
                                                                <tr>
                                                                    <td id="itemCode_td<?php echo $i; ?>" >
                                                                        <select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>"  style="width:100%;height:30px;" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"> <!-- onchange="getDataTblOtherDetails-->
                                                                            <option></option>
                                                                            <option value="">Advance Search</option>
                                                                            <?php for ($j = 0; $j < $item; $j++) { ?>
                                                                                <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php
                                                                                if ($get_Item_table['res'][$i]->Item_name == $itemCmbData[$j]['value']) {
                                                                                    echo 'selected';
                                                                                }
                                                                                ?>><?php echo $itemCmbData[$j]['text']; ?></option>
                                                                                    <?PHP } ?>
                                                                            <option></option>
                                                                        </select></td>
                                                                    <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="width:100%;height:30px;font-size: 9"  ><?php echo $get_Item_table['res'][$i]->Description; ?></textarea>  </td>
                                                                    <td id="qty_td<?php echo $i; ?>"> <input type="number" value="<?php echo $get_Item_table['res'][$i]->Qty; ?>"  min="0.001" step="0.001" class="form-control-sm " name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onchange="calcTot();//calcAmount('<?php echo $i; ?>')"></td><!--onblur="calcAmount('<?php echo $i; ?>')" calculations(no) -->
                                                                    <td id="cost_td<?php echo $i; ?>"><input type="number" value="<?php echo $get_Item_table['res'][$i]->Rate; ?>" min="0" step="0.01" class="form-control-sm " name="cost_txt<?php echo $i; ?>" id="cost_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onchange="calcTot();//calcAmount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                      ?>')" -->
                                                                    <td id="amout_itm_td<?php echo $i; ?>"><input type="text" value="<?php echo number_format($get_Item_table['res'][$i]->Amount, '2', '.', ','); ?>" class="form-control-sm " name="amount_itm_txt<?php echo $i; ?>" id="amount_itm_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;"  onchange="calcTot();
                                                                                calculateTotAmount_items_grid()" onblur="calcTot();
                                                                                        convertTo_decimalPlacess('amount_itm_txt<?php echo $i; ?>')"  ></td><!--onblur="calcRate('<?php // echo $i;                             ?>')"-->
                                                                    <td id="class_itm_td<?php echo $i; ?>" >
                                                                        <select name="class_itm_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="class_itm_se<?php echo $i; ?>"  style="width:100%;height:30px;" >
                                                                            <?PHP
                                                                            foreach ($classList as $row) {
                                                                                ?>
                                                                                <option value="<?PHP echo $row->className ?>"<?php
                                                                                if ($get_Item_table['res'][$i]->Class == $row->className) {
                                                                                    echo 'selected';
                                                                                }
                                                                                ?>><?PHP echo $row->className ?></option>
                                                                                        <?PHP
                                                                                    }
                                                                                    ?>
                                                                        </select></td>
                                                                    <td id="site_itm_td<?php echo $i; ?>" >
                                                                        <select name="site_itm_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="site_itm_se<?php echo $i; ?>"  style="width:100%;height:30px;" ><option>
                                                                                <?PHP
                                                                                foreach ($siteList as $row) {
                                                                                    ?>
                                                                                <option value="<?PHP echo $row->siteName ?>"<?php
                                                                                if ($get_Item_table['res'][$i]->Site == $row->siteName) {
                                                                                    echo 'selected';
                                                                                }
                                                                                ?>><?PHP echo $row->siteName ?></option>
                                                                                        <?PHP
                                                                                    }
                                                                                    ?>
                                                                        </select></td>
                                    <!--                                                            <td id="Itm_vender_cus_td<?php echo $i; ?>" ><select name="Itm_vender_cus_se<?php echo $i; ?>" class="form-control-sm ab" id="Itm_vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 125px" >
                                                                            <option></option>
                                                                    <?PHP
                                                                    foreach ($ven_cusList as $row) {
                                                                        ?>
                                                                                                                                                                            <option data-type=""  value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                        </select></td>-->

                                                                    <td id="delete_itm_td"class="text-blue text-center">
                                                                        <button type="button" id="delete_itm_" name="delete_itm_" onclick="deleteTableRow_item('<?php echo $i; ?>');calcTot(); $(this).parent().closest('tr').fadeOut();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                                    </td>
                                                                    <td class="hide"  id="itemID_t<?php echo $i; ?>"><input type="text" value="<?php echo $get_Item_table['res'][$i]->ID; ?>" id="itemID_txt<?php echo $i; ?>" name="itemID_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>



                                                                </tr>
                                                                <?php
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <div >

                                                </div>
                                                <div class="col-sm-12" style="padding: 0;">
                                                    <div class="col-sm-2 ">
                                                    </div>
                                                    <div class="col-sm-2">
                                                    </div>
                                                    <div class="col-sm-2">
                                                    </div>
                                                    <div class="col-sm-2">
                                                    </div>
                                                    <div class="col-sm-2">
                                                    </div>
                                                    <div class="col-sm-2" style="padding: 0;">
                                                        <div class="form-group-sm col-sm-12" style="padding: 0;">
                                                            <label for="addLines_item" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                            <button type="button" onclick="addLines_Item();" class="btn btn-sm btn-success pull-right dissableInput"><i class="fa fa-eraser"></i> Add Lines</button>
                                                            <!-- <button type="button" value="addLines_item" id="addLines_item" name="addLines_item" class="btn btn-sm btn-success pull-right dissableInput"><i class="fa fa-eraser"></i> Add Lines</button> -->
                                                            <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <!--==============================================================Item Table================================-->
                                    </div>


                                </div>
                                <div class="box-footer" >

                                    <div class="col-sm-6 btn-toolbar" >

                                    <?php if($isReturnCheq > 0){?>
                                    <span style='font-size:23px;border-top:3px solid rgba(255,0,0,0.8);border-bottom:3px solid rgba(255,0,0,0.8);color: rgba(255,0,0,0.8);font-weight: bolder'>RETURN CHEQUE</span>
                                       <?php } ?>
                                       <?php IF( $get_header[0]->Type !='PayBill'){
                                            if($get_header[0]->Memo=='VOID'){
                                                ?>
                                                <div class="form-group-sm col-sm-12" >
                                                    <h1 style="color:red;border-top:3px solid red;border-bottom:3px solid red;text-align:center;width: 180px;margin-left: 10px;font-weight: bolder">VOIDED</h1>
                                                </div>
                                                <?php
                                            }else{
                                                ?>

                                                <?php
                                            }

                                        }?>
                                         <div class="col-sm-3 pull-right" style="padding-left: 0px;padding-right: 3px;">
                                    <?PHP
                                //if($get_header[0]->pettyc!="petty" && $get_header[0]->app=='T')
                                    if($get_header[0]->app=='T'){
                                        ?>
                                        <!-- <img src="<?php echo base_url("assets/img/approved stamp.jpg")?>" style="width: 150px;max-width: 100%;padding: 0px;"> -->
                                        <span style='font-size:23px;border-top:3px solid rgba(255,0,0,0.8);border-bottom:3px solid rgba(255,0,0,0.8);color: rgba(255,0,0,0.8);font-weight: bolder;'>APPROVED</span>
                                       <?PHP
                                    }else echo '';
                                ?>
                                    </div>
                                    </div>

                                    <?PHP //if($get_header[0]->pettyc!="petty" && $get_header[0]->app=='T')
                                        if($get_header[0]->app=='T'){
                                        ?>
                                        <script>

                                            $(document).ready(function () {
                                                $('.form-control').prop('readonly', true);
                                                $('.form-control').attr('readonly', 'readonly');
                                                $('.form-control-sm').attr('readonly', 'readonly');
                                                $('input[type="text"]').prop('readonly', true);
                                                $('input[type="number"]').prop('readonly', true);
                                                //$('button[type="button"]').attr('onclick', '');
                                                $('#bankAcc option:not(:selected)').attr('disabled', true);
                                                $('#payTo option:not(:selected)').attr('disabled', true);
                                                $('#site option:not(:selected)').attr('disabled', true);

                                                $('#chequNo').attr('readonly', true);
                                                $('#memo').attr('readonly', true);
                                                $('#date').attr('readonly', true);
                                                $('#ship_id option:not(:selected)').attr('disabled', true);
                                                $('.form-control-sm option:not(:selected)').attr('disabled', true);
                                                $('.selectize option:not(:selected)').attr('disabled', true);
                                                $('#tableExp input[type="text"]').prop('readonly', true);

                                                $('.btn').not('.no-disable').attr("type", "button");
                                                $('.btn').not('.no-disable').attr('disabled', 'disabled');
                                                $('.btn').not('.no-disable').prop('onclick',null).off('click');
                                            })


                                        </script>


                                        <?PHP
                                    }
                                    ?>


                                <?php  if($get_header[0]->Memo !='VOID'){ ?>

                                    <div class="col-sm-6 btn-toolbar">


                                        <?php if (count($wctopaybill) < 1) { ?>

                                            <br>
                                                <?php
                                               // before edited
                                               //if($get_header[0]->pettyc!="petty" && $get_header[0]->app=='T')
                                                if($get_header[0]->app=='T'){?>

                                                    <button class="btn new-btn print-form-btn pull-right  no-disable" name="print_preview_new" id="print_preview_new" onclick="document.getElementById('wc').target = ''" value="print_preview_new" type="submit"><i style="position: static" class="fa fa-print"></i>Print Preview</button>


                                                <?php }else{ ?>

                                            <!--<hr>-->
                                            <!--<div class="col-sm-6 btn-toolbar"></div>-->
                                            <?php if($isReturnCheq > 0){?>
                                            <button type="reset" value="reset" name="reset" class="btn btn-warning new-btn reset-form-btn pull-right " disabled><i class="fa fa-eraser"></i> Reset</button>
                                            <button class="btn new-btn print-form-btn pull-right  no-disable" name="print_preview_new" id="print_preview_new" onclick="document.getElementById('wc').target = ''" value="print_preview_new" type="submit"><i style="position: static" class="fa fa-print"></i>Print</button>
                                            <?php // if ($savePremision) {   ?>
                                            <button type="button" onclick="" disabled  onclick="document.getElementById('wc').target = ''" value="update" class="btn bg-purple new-btn update-form-btn pull-right"  >Update</button>
                                            <button onclick="" type="button" disabled id="delete" name="delete" value="Delete" class="btn btn-danger new-btn delete-form-btn pull-right"  <?php //if($getDelPerm[0]->writecheques == '0'){echo 'disabled';}?>>Delete</button>

                                            <?php }else{?>
                                                <button type="reset" value="reset" name="reset" class="btn btn-warning new-btn reset-form-btn pull-right "><i class="fa fa-eraser"></i> Reset</button>

                                                <?php  if ($this->editper[0]->writecheques == 1 && $this->printper[0]->writecheques == 1) {   ?>
                                                    <button class="btn btn-default new-btn print-form-btn pull-right  " name="update_print" id="update_print" onclick="document.getElementById('wc').target = ''" value="update_print" type="submit"><i style="position: static" class="fa fa-print"></i>Update & Print</button>
                                                <?php  }else if($this->printper[0]->writecheques == 1){  ?>
                                                    <button class="btn new-btn print-form-btn pull-right  no-disable" name="print_preview_new" id="print_preview_new" onclick="document.getElementById('wc').target = ''" value="print_preview_new" type="submit"><i style="position: static" class="fa fa-print"></i>Print</button>
                                                <?php  }  ?>

                                                <?php // if ($savePremision) {   ?>
                                                <button type="submit" onclick="//$('#updateModal').modal('show');"  onclick="//document.getElementById('wc').target = ''" value="update" name="update" class="btn bg-purple new-btn update-form-btn pull-right"  >Update</button>
                                                <button onclick="//$('#approveModall').modal('show');" type="submit" id="delete" name="delete" value="Delete" class="btn btn-danger new-btn delete-form-btn pull-right"  <?php //if($getDelPerm[0]->writecheques == '0'){echo 'disabled';}?>>Delete</button>
                                            <?php }?>

                                            <?php // } else {
                                            ?>

                                            <?php } ?>

                                                        <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                                            <?php
                                            // }
                                        } else {
                                            echo '<p>This Write Cheque Used To Pay a Pay Bill to make changes please change in the paybill number : ' . htmlentities($wctopaybill[0]->pb_id) . '</p>';
                                            ?>

                                            <a href="<?php echo base_url('Pay_bill_control/selectUpdate/'.$wctopaybill[0]->pb_id);?>" target="_blank"><button type="button" class="btn btn-info no-disable">View Paybill</button></a>

                                            <?php

                                        }

                                        ?>
                                        <!--</div>-->
                                    </div>

                                    <?php } ?>
                                </div>
                                <!-- <input type="text" value="<?php // echo $serialNo[0]->max_id + 1                       ?>"  name="serial_no " id="serial_no" >   -->
                                <input type="hidden" value="<?php echo $rowCount3 + 1; ?>"  class="form-control"  name="rowCount" id="rowCount" >
                                <input type="hidden" value="<?php echo $rowCount2 + 1; ?>"  class="form-control"  name="rowCoun_item" id="rowCoun_item" >
                                <input type="hidden"  class="form-control"  name="txtAccountType" id="txtAccountType" >
                                <input type="hidden"  class="form-control"  name="txtuserType" id="txtuserType" >
                                <input type="hidden"  class="form-control"  name="txtPayto_vencus" id="txtPayto_vencus" value="<?php echo $get_header[0]->Name_Type;?>" >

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
                                                <label for="modSite" class="col-sm-3 control-label">Site Name &nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="sitename" id="sitename" placeholder="">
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
                        </div>

                <script>
                    window.onload = function () {
                        //                        $('#rowCount').hide();
                        $('#txtAccountType').hide();
                        $('#txtuserType').hide();

                        numToWords();

                        var tableSize = $('.my_data_table_3_bill tbody tr').length;
                        // alert(tableSize);
                        for(var z=0;z<tableSize;z++){
                            loadReceivableOrPay(z);
                        }
                    };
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

                    var item_row = $('#tableExp tbody tr').length ; // get the length of thr table

                    $('#addLines').click(function () {
                        item_row++;
                        var table = document.getElementById("tableExp");
                        var row = table.insertRow(item_row);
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
                        cell6.id = 'delete_td' + (item_row - 1);
                        var cell7 = row.insertCell(6);
                        cell7.class = "text-blue text-right";
                        var cell8 = row.insertCell(7);
                        cell8.id = 'userType_t' + (item_row - 1);
                        var cell9 = row.insertCell(8);
                        var cell10 = row.insertCell(9);
                        cell10.id = 'accType_t' + (item_row - 1);


                        //                        cell7.hidden = "false";

                        cell1.innerHTML = "<select name='account_se" + (item_row - 1) + "'  class='form-control items selectize' id='account_se" + (item_row - 1) + "' onfocus='//setItem(" + (item_row - 1) + ")' onchange='loadVenderORcus(" + (item_row - 1) + ")'  style='width: 100%'  ><option></option><?php
                                $account = $accountCmbData['rowCount'];
                                for ($j = 0; $j < $account; $j++) {
                                    ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<input type='text' class='form-control' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 100%;text-align: right;' onblur='calcTot();convertTo_decimalPlacess(\"amount_txt" + (item_row - 1) + "\");calculateTotAmount(" + (item_row - 1) + ");'  >"; //onchange='calcRate(" + (item_row - 1) + ")'
//                        cell2.innerHTML = "<input type='text' class='form-control id='amount_txt" + (item_row - 1) + "' name='amount_txt" + (item_row - 1) + "'  style='width: 150px;text-align: right;'  >";
                        cell3.innerHTML = "<input type='text' id='memo_td" + (item_row - 1) + "' name='memo_td" + (item_row - 1) + "' class='form-control' rows='1' placeholder='' style='font-size: 9;width: 100%'  >";
                        cell4.innerHTML = "<select name='vender_cus_se" + (item_row - 1) + "' class='form-control ab selectize' id='vender_cus_se" + (item_row - 1) + "'  style='width: 100%' onchange='isVenORcustomer(" + (item_row - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { if($row->blist==1){continue;} ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell5.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control ab ' id='class_se" + (item_row - 1) + "'  style='width: 100%;' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell6.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control ab selectize' id='site_se" + (item_row - 1) + "'  style='width: 100%;' > <option value=''></option><?php foreach ($siteList as $row) { ?><option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?></select>";
                        cell7.innerHTML = '<td class="text-blue text-center"> <button id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow(' +(item_row - 1)+ ');calcTot();$(this).parent().closest(' + "'tr'" + ').fadeOut();" ><i class="fa fa-trash fa-lg text-blue text-right"> </i></button></td>';
                        cell8.innerHTML = "<input type='text'  id='userType_txt" + (item_row - 1) + "'  name='userType_txt" + (item_row - 1) + "' class='form-control' rows='1' placeholder='' style='font-size: 9;width: 100%;' >";

                        cell9.innerHTML = "<input type='text'   class='form-control' name='accType_txt" + (item_row - 1) + "' id='accType_txt" + (item_row - 1) + "' >";

                        // 2023/03/17 - Ja000750
                        cell9.innerHTML += "<input type='text'  id='budget_request_headerId" + (item_row - 1) + "'  name='budget_request_headerId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML += "<input type='text'  id='budget_request_serialNo" + (item_row - 1) + "'  name='budget_request_serialNo" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML += "<input type='text'  id='budget_request_gridId" + (item_row - 1) + "'  name='budget_request_gridId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.hidden = "true";

                        //                        cell7.innerHTML = "<input type='text' id='memo_td<?php echo $i; ?>' name='memo_td<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' onchange='isVenORcustomer("<?php echo $i; ?>")' style='font-size: 9;width: 200px;'  >";
                        $('#rowCount').val(item_row);
                        cell5.hidden =true;
                        cell8.hidden =true;
                        cell7.className = 'text-blue text-center';
                        cell9.hidden =true;
                        cell10.hidden =true;
                        addNewSite();
                        refreshAllSelect();
                        // $('.select2').select2();
                        $('.selectize').select2();
                    });
                    $('.selectize').select2();
                    function deleteTableRow_bill(num) {
                        document.getElementById('itemCode_se' + num).value = '';
                        document.getElementById('desc_td' + num).value = '';
                        document.getElementById('cost_txt' + num).value = '';
                        document.getElementById('amount_itm_txt' + num).value = '';
                        document.getElementById('class_itm_se' + num).value = '';
                        document.getElementById('site_itm_se' + num).value = '';
                        document.getElementById('userType_txt' + num).value = '';
                        calcTot();
                        refreshAllSelect();
                    }



                    var row_item = $('.my_data_table_3_item tbody tr').length;// get the length of thr  ITEM table
                    $('#addLines_item').click(function () {
                        row_item++;
                        var table = document.getElementById("tableItem");
                        var row = table.insertRow(row_item);
                        var cell1 = row.insertCell(0);
                        cell1.id = 'itemCode_td' + (row_item - 1);
                        var cell2 = row.insertCell(1);
                        cell2.id = 'desc_t' + (row_item - 1);
                        var cell3 = row.insertCell(2);
                        cell3.id = 'qty_td' + (row_item - 1);
                        var cell4 = row.insertCell(3);
                        cell4.id = 'cost_td' + (row_item - 1);
                        var cell5 = row.insertCell(4);
                        cell5.id = 'amout_itm_td' + (row_item - 1);
                        var cell6 = row.insertCell(5);
                        cell6.id = 'class_itm_td' + (row_item - 1);
                        var cell7 = row.insertCell(6);
                        cell7.id = 'site_itm_td' + (row_item - 1);
                        //                        var cell8 = row.insertCell(7);
                        //                        cell8.id = 'Itm_vender_cus_td' + (row_item - 1);
                        var cell8 = row.insertCell(7);
                        cell8.id = 'delete_itm_td' + (row_item - 1);
                        cell8.class = "text-blue text-right";


                        // var cell9 = row.insertCell(8);


                            //                        var cell7 = row.insertCell(6);
                            //                        cell7.id = 'userType_t' + (row_item - 1);
                                                    //                        cell7.hidden = "true";

                        cell1.innerHTML = "<select name='itemCode_se" + (row_item - 1) + "' class='form-control items selectize' id='itemCode_se" + (row_item - 1) + "'   style='width: 125px'  onchange='getDataTblOtherDetails(" + (row_item - 1) + ");calcTot();' ><option></option><option value=''>Advance Search</option><?php
                                $item = $itemCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                    ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<textarea id='desc_td" + (row_item - 1) + "' name='desc_td" + (row_item - 1) + "' class='form-control ' rows='1' placeholder='' style='font-size: 9'  ></textarea>";
                        cell3.innerHTML = "<input type='number' min='0.001' step='0.001'  class='form-control' name='qty_txt" + (row_item - 1) + "' id='qty_txt" + (row_item - 1) + "' style='width: 65px;text-align: right;' onchange='calcTot();//calculate_itemTbl_amount(" + (row_item - 1) + ")' >";
                        cell4.innerHTML = "<input type='text'  class='form-control' name='cost_txt" + (row_item - 1) + "' id='cost_txt" + (row_item - 1) + "' style='width: 75px;text-align: right;' onchange='calcTot();//calculate_itemTbl_amount(" + (row_item - 1) + ")'>";
                        cell5.innerHTML = "<input type='text' class='form-control' readonly='true' name='amount_itm_txt" + (row_item - 1) + "' id='amount_itm_txt" + (row_item - 1) + "' style='width: 150px;text-align: right;' onchange='calcTot();//calculateTotAmount(" + (row_item - 1) + ")' >"; //onchange='calcRate(" + (row_item - 1) + ")'
                        cell6.innerHTML = "<select name='class_itm_se" + (row_item - 1) + "' class='form-control ab' id='class_itm_se" + (row_item - 1) + "'  style='width: 100px' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell7.innerHTML = "<select name='site_itm_se" + (row_item - 1) + "' class='form-control ab' id='site_itm_se" + (row_item - 1) + "'  style='width: 100px' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                        //                        cell8.innerHTML = "<select name='Itm_vender_cus_se" + (row_item - 1) + "' class='form-control ab' id='Itm_vender_cus_se" + (row_item - 1) + "'  style='width: 125px' onchange='isVenORcustomer(" + (row_item - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell8.innerHTML = "<td class='text-blue text-center'> <button id='delete_itm_' name='delete_itm_' type='button'onclick='deleteTableRow_item(" + (row_item - 1) + ");calcTot();$(this).parent().closest(" + '"tr"' + ").fadeOut();' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";

                        $('.selectize').select2();
                        cell8.className = 'text-blue text-center';
                        $('#rowCoun_item').val(row_item);
                        refreshAllSelect();
                    });

                    function addLines_Item() {
                        console.log('hit');
                        var row_item = $('.my_data_table_3_item tbody tr').length;// get the length of thr  ITEM table
                        row_item++;
                        var table = document.getElementById("tableItem");
                        var row = table.insertRow(row_item);
                        $("#tableItem tbody").append(row);
                        var cell1 = row.insertCell(0);
                        cell1.id = 'itemCode_td' + (row_item - 1);
                        var cell2 = row.insertCell(1);
                        cell2.id = 'desc_t' + (row_item - 1);
                        var cell3 = row.insertCell(2);
                        cell3.id = 'qty_td' + (row_item - 1);
                        var cell4 = row.insertCell(3);
                        cell4.id = 'cost_td' + (row_item - 1);
                        var cell5 = row.insertCell(4);
                        cell5.id = 'amout_itm_td' + (row_item - 1);
                        var cell6 = row.insertCell(5);
                        cell6.id = 'class_itm_td' + (row_item - 1);
                        var cell7 = row.insertCell(6);
                        cell7.id = 'site_itm_td' + (row_item - 1);
                        var cell8 = row.insertCell(7);
                        cell8.id = 'delete_itm_td' + (row_item - 1);
                        cell8.class = "text-blue text-center";


                        // var cell9 = row.insertCell(8);

                        cell1.innerHTML = "<select name='itemCode_se" + (row_item - 1) + "' class='form-control-sm items selectize' id='itemCode_se" + (row_item - 1) + "'   style='width:100%;height:30px;'  onchange='getDataTblOtherDetails(" + (row_item - 1) + ");calcTot();' ><option></option><option value=''>Advance Search</option><?php
                                $item = $itemCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                    ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<textarea id='desc_td" + (row_item - 1) + "' name='desc_td" + (row_item - 1) + "' class='form-control ' rows='1' placeholder='' style='width:100%;height:30px;font-size: 9'  ></textarea>";
                        cell3.innerHTML = "<input type='number' min='0.001' step='0.001'  class='form-control' name='qty_txt" + (row_item - 1) + "' id='qty_txt" + (row_item - 1) + "' style='width:100%;height:30px;text-align: right;' onchange='calcTot();//calculate_itemTbl_amount(" + (row_item - 1) + ")' >";
                        cell4.innerHTML = "<input type='text'  class='form-control' name='cost_txt" + (row_item - 1) + "' id='cost_txt" + (row_item - 1) + "' style='width:100%;height:30px;text-align: right;' onchange='calcTot();//calculate_itemTbl_amount(" + (row_item - 1) + ")'>";
                        cell5.innerHTML = "<input type='text' class='form-control' name='amount_itm_txt" + (row_item - 1) + "' id='amount_itm_txt" + (row_item - 1) + "' style='width:100%;height:30px;text-align: right;' onchange='calcTot();//calculateTotAmount(" + (row_item - 1) + ")' >"; //onchange='calcRate(" + (row_item - 1) + ")'
                        cell6.innerHTML = "<select name='class_itm_se" + (row_item - 1) + "' class='form-control ab' id='class_itm_se" + (row_item - 1) + "'  style='width:100%;height:30px;' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell7.innerHTML = "<select name='site_itm_se" + (row_item - 1) + "' class='form-control ab' id='site_itm_se" + (row_item - 1) + "'  style='width:100%;height:30px;' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                        //                        cell8.innerHTML = "<select name='Itm_vender_cus_se" + (row_item - 1) + "' class='form-control ab' id='Itm_vender_cus_se" + (row_item - 1) + "'  style='width: 125px' onchange='isVenORcustomer(" + (row_item - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell8.innerHTML = "<button id='delete_itm_' name='delete_itm_' type='button'onclick='deleteTableRow_item(" + (row_item - 1) + ");calcTot();$(this).parent().closest(" + '"tr"' + ").fadeOut();' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button>";

                        $('.selectize').select2();
                        cell8.className = 'text-blue text-center';
                        $('#rowCoun_item').val(row_item);
                        refreshAllSelect();
                    }

                    function deleteTableRow(num) {// delete the expence grid
//                        alert(num);
                        var totalamountpaid = document.getElementById('totalamountpaid').value;
                        totalamountpaid = parseFloat(totalamountpaid.replace(/[^0-9-.]/g, ''));
                        var anount = document.getElementById('amount_txt' + num).value;
                        anount = parseFloat(anount.replace(/[^0-9-.]/g, ''));
                        if (totalamountpaid > 0) {
                            if (anount > 0) {
                                var total = totalamountpaid - anount;
                                document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                            }

                        }

                        document.getElementById('account_se' + num).value = '';
                        document.getElementById('amount_txt' + num).value = '';
                        document.getElementById('memo_td' + num).value = '';
                        document.getElementById('vender_cus_se' + num).value = '';
                        document.getElementById('accType_txt' + num).value = '';
//                        document.getElementById('vender_cus_se' + num).required = false;
                        document.getElementById('class_se' + num).value = '';
                        document.getElementById('site_se' + num).value = '';
                        calcTot();
                        refreshAllSelect();

                        // alert(document.getElementById('account_se' + num).value);

                    }
                    function deleteTableRow_item(num) {// delete the expence grid
//                        alert(num);
                        var totalamountpaid = document.getElementById('totalamountpaid').value;
                        totalamountpaid = parseFloat(totalamountpaid.replace(/[^0-9-.]/g, ''));
                        var anount = document.getElementById('amount_itm_txt' + num).value;
                        anount = parseFloat(anount.replace(/[^0-9-.]/g, ''));
                        if (totalamountpaid > 0) {
                            if (anount > 0) {
                                var total = totalamountpaid - anount;
                                document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                            }

                        }

                        document.getElementById('itemCode_se' + num).value = '';
                        document.getElementById('desc_td' + num).value = '';
                        document.getElementById('qty_txt' + num).value = '';
                        document.getElementById('cost_txt' + num).value = '';
                        document.getElementById('amount_itm_txt' + num).value = '';
                        document.getElementById('class_itm_se' + num).value = '';
                        document.getElementById('site_itm_se' + num).value = '';
                        calcTot();
                        refreshAllSelect();

                    }function addNewSite() {
                        if ($("#site :selected").text() == 'Add New') {
                            document.getElementById('lblsiteDetails').innerHTML = '';
                            $('#sitesModal').modal('show');
                        }else{

                        }
                        setClassSite();
                    }

                    $("#site").on('change',function () {

                        setClassSite();
                    });

                    $("#className").on('change',function () {
                        setClassSite();
                    });

                    function setClassSite() {

                        var tableSize = $('.my_data_table_3_bill tbody tr').length;

                        for(var z=0;z<tableSize;z++){
                            if($("#site_se"+z).val().trim()==''){
                                $("#site_se"+z).val($("#site").val());
                            }
                        }
                        var tableSize = $('.my_data_table_3_bill tbody tr').length;
                        // for(var z=0;z<tableSize;z++){
                        //     if($("#class_se"+z).val().trim()==''){
                        //         $("#class_se"+z).val($("#className").val());
                        //     }
                        // }
                        refreshAllSelect();

                        // ======================== ITEM GRID MHP (2021/09/30) Ja000097

                        var tableSize2 = $('#tableItem tbody tr').length;

                        // console.log("tableSize2 : "+tableSize2);

                        for(var bb=0;bb<tableSize2;bb++){
                            // if($("#site_itm_se"+bb).val().trim()=='' && $("#itemCode_se"+bb).val().trim()!=''){

                            // console.log("z : "+bb);
                            // console.log("bb : "+bb);

                            if($("#itemCode_se"+bb).val().trim()!=''){
                                $("#site_itm_se"+bb).val($("#site").val());
                            }
                        }
                        for(var cc=0;cc<tableSize2;cc++){
                            // if($("#class_itm_se"+cc).val().trim()=='' && $("#itemCode_se"+cc).val().trim()!=''){
                            if($("#itemCode_se"+cc).val().trim()!=''){
                                $("#class_itm_se"+cc).val($("#className").val());
                            }
                        }
                        // ======================== ITEM GRID MHP (2021/09/30) Ja000097

                    }
                    function checkEmptyFielss() {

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

                        var status_expense = 'false';
                        var status_item = 'false';

                        var tableSize_expense = $('.my_data_table_3_bill tr').length - 1;
                        var tableSize_item = $('.my_data_table_3_item tr').length - 1;

                        var bankAcc = document.getElementById('bankAcc').value;
                        var payTo = document.getElementById('payTo').value;
                        var date = document.getElementById('date').value;
                        var bill_No = document.getElementById('billNo').value;

                        if (bankAcc === "") {
                            alert('Please Enter Bank Account.');
                            validate_errors = true;
                            return false;
                        } else if (payTo == "") {
                            alert('Please Select pay to.');
                            validate_errors = true;
                            return false;
                        } else if (date == "") {
                            alert('Please Enter Date.');
                            validate_errors = true;
                            return false;
                        } else {

                            var form_status = '<?php echo $get_header[0]->pettyc; ?>';

                            if(form_status=='petty'){
                                for (var i = 0; i < tableSize_expense; i++) {

                                    if (document.getElementById('account_se' + i).value !== '') {
                                        status_expense = 'true';
                                    } else {
                                        // status_expense = 'false';
                                    }
                                }
                            }

                            else{

                                // EXPENSE GRID
                                for (var i = 0; i < tableSize_expense; i++) {

                                    if (document.getElementById('account_se' + i).value !== '') {
                                        status_expense = 'true';
                                    } else {
                                        // status_expense = 'false';
                                    }

                                    console.log('status_expense for : '+status_expense);

                                }

                                // ITEM GRID
                                for (var i = 0; i < tableSize_item; i++) {

                                    if (document.getElementById('itemCode_se' + i).value !== '') {
                                        status_item = 'true';
                                    } else {
                                        // status_item = 'false';
                                    }

                                    console.log('status_item for : '+status_item);

                                }

                            }

                            if(status_item=='true' || status_expense=='true'){
                                status = 'true';
                            }else{
                                // status = 'false';
                            }

                            console.log('status 3 : '+status);
                            console.log('status_expense 3 : '+status_expense);
                            console.log('status_item 3 : '+status_item);


                            for (var i = 0; i < tableSize_expense; i++) {
                                var ven_cus = document.getElementById('vender_cus_se' + i);
                                var objDDl = document.getElementById('account_se' + i);
                                var amount = document.getElementById('amount_txt' + i).value;
                                var acctype = document.getElementById('accType_txt' + i).value;
                                var objNAME = document.getElementById('vender_cus_se' + i);
                                objNAME = objNAME.options[objNAME.selectedIndex].value;
                                var venOrcus = document.getElementById('userType_txt' + i).value;


                                if (acctype == 'payable' && venOrcus != 'Vendor' && objNAME == "") {
                                    document.getElementById('content-error').innerHTML = 'Please select a Vendor Name for account payable entry';
                                    document.getElementById("errorshow").style.display = "block";
                                    $('#errorshow').fadeOut(5000);
                                    validate_errors = true;

                                    status = 'false';
                                    return false;
                                }
                                if (acctype == 'payable' && objNAME == "") {
                                    document.getElementById('content-error').innerHTML = 'Please select a Vendor Name for account payable entry';
                                    document.getElementById("errorshow").style.display = "block";
                                    $('#errorshow').fadeOut(5000);
                                    validate_errors = true;

                                    status = 'false';
                                    return false;
                                }

                                if (acctype == 'receivable' && venOrcus != 'Customer' && objNAME == "") {
                                    document.getElementById('content-error').innerHTML = 'Please select a Customer Name for account receivable entry';
                                    document.getElementById("errorshow").style.display = "block";
                                    $('#errorshow').fadeOut(5000);
                                    validate_errors = true;

                                    status = 'false';
                                    return false;
                                }
                                if (acctype == 'receivable' && objNAME == "") {
                                    // COMMENTED 2022/06/13 Ja000634
                                    // document.getElementById('content-error').innerHTML = 'Please select a Customer Name for account receivable entry';
                                    // document.getElementById("errorshow").style.display = "block";
                                    // $('#errorshow').fadeOut(5000);
                                    // validate_errors = true;
                                    // return false;
                                    // status = 'false';
                                }

                                if (status == 'true') {
                                    if (objDDl.options[objDDl.selectedIndex].value != "")
                                    {
                                        if (amount == "") {
                                            alert('Please Enter Amount.');
                                            validate_errors = true;

                                            status = 'false';
                                            return false;
                                        }

                                        status = 'true';


                                    } else {
                                        continue;
                                    }
                                }

                            }

                            if (status == 'true') {
                                validate_errors = false;

                                return true;
                            }else{
                                alert('Add at least one item to save');
                                validate_errors = true;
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
                        var main_memo =$("#memo").val();
                        if (total > 0) {
                            if (amount > 0) {

                                total = total - amount;
                                document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                                document.getElementById('amount_txt' + no).value = '';
                                calcTot();
                            }
                        }
//                        else {
//                            document.getElementById('amount_txt' + no).value = '';
//
//                        }
                        document.getElementById('memo_td' + no).value = main_memo;
                        //document.getElementById('class_se' + no).value = '';
                        var cmbAccSelectVal = document.getElementById('account_se' + no).value;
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
                                    document.getElementById('accType_txt' + no).value = json_value[1];

                                    document.getElementById('txtAccountType').value = json_value[1];
                                    for (var i = 0; i < json_value[0].length; i++) {
//                                        document.getElementById('userType_txt' + no).value = json_value[0][i].Type;
                                        str += "<option data-type=" + json_value[0][i].Type + " value='" + json_value[0][i].ven_cus + "'>" + json_value[0][i].ven_cus + "</option> ";
                                    }
                                    document.getElementById('vender_cus_se' + no).innerHTML = str;
                                    cheakAccountType(no);
                                    calcTot();
                                    addNewSite();
                                    refreshAllSelect();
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
                                document.getElementById('accType_txt' + no).value = '';
                            } else {
                                document.getElementById('amount_txt' + no).value = '';

                            }
                            cheakAccountType(no);
                            calcTot();
                            refreshAllSelect();
                        }

                    }


                    function loadReceivableOrPay(no) {
                        var cmbAccSelectVal = document.getElementById('account_se' + no).value;
                        $.ajax({
                            url: '<?php echo base_url("Bill_Controll/getVenderORcusDetails"); ?>',
                            type: 'POST',
                            data: {
                                "accountName": cmbAccSelectVal,
                            },
                            success: function (data) {
                                var json_value = JSON.parse(data);
                                document.getElementById('accType_txt' + no).value = json_value[1];
                                // calcTot();

                            }
                        });
                    }
                    function cheakAccountType(no) {

                        var foundNo = 0;
                        var changeText = '';
                        var opposit = '';
                        var tblLength = $('.my_data_table_3_bill tr').length; // get the length of thr table

                        var changedAccType = document.getElementById('accType_txt' + no).value;
                        if (changedAccType === 'payable' || changedAccType === 'receivable') {
                            if (changedAccType === 'payable') {
                                opposit = 'receivable';
                            } else {
                                opposit = 'payable';
                            }
                            foundNo = no;
                            foundText = document.getElementById('accType_txt' + no).value;

                            console.log(i);

                            for (var i = 0; i < tblLength-1; i++) {

                                console.log(i);

                                changeText = document.getElementById('accType_txt' + i).value;
                                if (foundNo == i) {
                                    continue;
                                } else {
                                    if (changeText === opposit || changedAccType===changeText) {
//                                $('#formError').modal('toggle');content-error.
//                                document.getElementById('erromsg').innerHTML = 'You cannot use more than one A/P or A/R account in the same transaction';
//                                alert('can not select borth recivable after payable');

                                        document.getElementById('content-error').innerHTML = 'You cannot use more than one A/P or A/R account in the same transaction';
                                        document.getElementById("errorshow").style.display = "block";
                                        $('#errorshow').fadeOut(5000);


                                        document.getElementById('account_se' + no).value = '';
                                        document.getElementById('accType_txt' + no).value = '';
                                        $(".selectize").select2();

                                        break;
                                    }
                                }
                            }

                        }
                    }

                    function numToWords3() {

                        var NUMBER2TEXT = {
                            ones: ['', ' One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'],
                            tens: ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'],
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

                            if (str == "") {
                                str = "Zero";
                            }
                            output.textContent += str + ' cents Only ';
//                            };

                        })(NUMBER2TEXT.ones, NUMBER2TEXT.tens, NUMBER2TEXT.sep);
//                    });
                    }

                    function numToWords2() {

                        var NUMBER2TEXT = {
                            ones: ['', ' One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'],
                            tens: ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'],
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

                            if (str == "") {
                                str = "Zero";
                            }
                            output.textContent = str + ' Rupees ';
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
                            tens: ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'],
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

                                if (str2 == '' || str2 == null) {
                                    str2 = "Zero";
                                }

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
//                    var total = 0;
                    function calculateTotAmount(no) {

//                        alert(no);
                        var totalamountpaid = document.getElementById('totalamountpaid').value;
                        totalamountpaid = (totalamountpaid.replace(/[^0-9-.]/g, ''));

                        if (totalamountpaid == '') {
                            totalamountpaid = 0.0;
                        }

                        totalamountpaid = parseFloat(totalamountpaid);
//                        totalamountpaid = parseFloat(totalamountpaid.replace(/[^0-9-.]/g, ''));
//                        alert(totalamountpaid);

//                        alert('tot' + totalamountpaid);

                        var amount = document.getElementById('amount_txt' + no).value;
                        amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
//                        alert('amount ' + amount);






//                         var total = parseFloat(totAmout) + parseFloat(amount);
                        var total = totalamountpaid + amount;

//                        alert(total);
                        document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                        calcTot();
                    }

                    function calcTot() {

                        var totalamount = 0;
                        var tableSize = $('.my_data_table_3_item tr').length - 1;

                        if (tableSize > 0) {
                            for (var i = 0; i < tableSize; i++) {
//                            var item = $("#account_se" + i + " :selected").text()
                                var itemcost = document.getElementById('cost_txt' + i).value;
                                itemcost = parseFloat(itemcost.replace(/[^0-9-.]/g, ''));

                                var itemqty = document.getElementById('qty_txt' + i).value;
                                itemqty = parseFloat(itemqty.replace(/[^0-9-.]/g, ''));

                                document.getElementById('amount_itm_txt' + i).value = accounting.formatNumber(itemqty * itemcost, 2, ",");
                                var item = document.getElementById('itemCode_se' + i).value;
                                //                            var account = document.getElementById('account_se' +i).value;
                                var totAmout = document.getElementById('amount_itm_txt' + i).value;
                                // alert(totAmout);

                                totAmout = parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                                if (isNaN(totAmout)) {
                                    totAmout = 0;
                                }
                                if (item != "") {
                                    if (totAmout != '') {
                                        totalamount += totAmout;
                                    } else {
                                        continue;
                                    }
                                } else {
                                    continue;
                                }
                            }
                        }
                        // var tableSize = $('.my_data_table tbody tr').length - 1;
                        var tableSize = $('.my_data_table tbody tr').length;

                        if (tableSize > 0) {

                            for (var i = 0; i < tableSize; i++) {
//                            var item = $("#account_se" + i + " :selected").text()
                                var itemcost = document.getElementById('amount_txt' + i).value;
                                itemcost = parseFloat(itemcost.replace(/[^0-9-.]/g, ''));

//                            var itemqty=document.getElementById('qty_txt' + i).value;
//                            itemqty = parseFloat(itemqty.replace(/[^0-9-.]/g, ''));

//                             document.getElementById('amount_itm_txt' + i).value=accounting.formatNumber(itemqty*itemcost, 2, ",");
                                var item = document.getElementById('account_se' + i).value;
//                            var account = document.getElementById('account_se' +i).value;
                                var totAmout = itemcost;
//                            totAmout = parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                                if (isNaN(totAmout)) {
                                    totAmout = 0;
                                }
                                if (item != "") {
                                    if (totAmout != '') {
                                        totalamount += totAmout;
                                    } else {
                                        continue;
                                    }
                                } else {
                                    continue;
                                }
                            }
                        }

                        document.getElementById('totalamountpaid').value = accounting.formatNumber(totalamount, 2, ",");
                        numToWords();
                    }
                    function calculateTotAmount_items_grid() {
//                        total = document.getElementById('totalamountpaid').value;
//                        total =parseFloat(total.replace(/[^0-9-.]/g, ''));
//                        var account
                        var tableSize = $('.my_data_table_3_item tr').length - 1;
                        for (var i = 0; i < tableSize; i++) {
//                            var item = $("#account_se" + i + " :selected").text()
                            var item = document.getElementById('itemCode_se' + i).value;
//                            var account = document.getElementById('account_se' +i).value;
                            var totAmout = document.getElementById('amount_itm_txt' + i).value;
                            totAmout = parseFloat(totAmout.replace(/[^0-9-.]/g, ''));

                            if (item != "") {
                                if (totAmout != '') {
                                    total += totAmout;
                                } else {
                                    continue;
                                }
                            } else {
                                continue;
                            }
                        }
                        document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                        numToWords();
                    }
                    function isVenORcustomer(no) {// this function in data table user select vender/customer combobox get is selected one is vender or customer
                        //                        alert('call');
                        var userType = $('#vender_cus_se' + no).find(':selected').attr('data-type');//--attr('data-type')-- 'data-type' is I add the new attribute for vender_cus_se combobox
                        document.getElementById('userType_txt' + no).value = userType;                                                                 //data-type=""  in vender_cus_se combobox

                    }

                    function getDataTblOtherDetails(no) {
                        var total = 0;
                        document.getElementById('desc_td' + no).value = '';
                        document.getElementById('cost_txt' + no).value = '';
                        document.getElementById('class_itm_se' + no).value = '';
                        document.getElementById('site_itm_se' + no).value = '';


                        total = document.getElementById('totalamountpaid').value;
                        total = parseFloat(total.replace(/[^0-9-.]/g, ''));

                        var amount = document.getElementById('amount_itm_txt' + no).value;
                        amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));

                        if (total === '') {
                            total = 0;
                        }
                        var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                        if (cmbSelectVal != '') {
                            $.ajax({
                                url: '<?php echo base_url("Invoice_control/getDataTblOtherDetails"); ?>',
                                type: 'POST',
                                data: {
                                    "cmbSelectVal": cmbSelectVal,
                                },
                                success: function (data) {
                                    var json_value = JSON.parse(data);
                                    //                                    document.getElementById('rate_txt' + no).value = json_value[0]['tax_rate'];
                                    document.getElementById('qty_txt' + no).value = 1;
                                    document.getElementById('desc_td' + no).value = json_value[0]['perDescription'];
                                    document.getElementById('cost_txt' + no).value = accounting.formatNumber(json_value[0]['percost'], 2, ",");
                                    document.getElementById('amount_itm_txt' + no).value = accounting.formatNumber(json_value[0]['percost'], 2, ","); // qty * cost
//                                    alert(json_value[0]['percost']);
                                    var totalAmount = total + parseFloat(json_value[0]['percost']);
//                                    alert(totalAmount);
                                    document.getElementById('totalamountpaid').value = accounting.formatNumber(totalAmount, 2, ",");
                                    setClassSite();
                                }
                            });
                            return;
                        } else {
                            document.getElementById('desc_td' + no).value = '';
                            document.getElementById('cost_txt' + no).value = '';
                            document.getElementById('class_itm_se' + no).value = '';
                            document.getElementById('site_itm_se' + no).value = '';


                            var total = document.getElementById('totalamountpaid').value;
                            total = parseFloat(total.replace(/[^0-9-.]/g, ''));

                            var amount = document.getElementById('amount_itm_txt' + no).value;
                            amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));

                            setClassSite();

                            if (total > 0) {
                                if (amount > 0) {
                                    total = total - amount;
                                    document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                                    document.getElementById('amount_itm_txt' + no).value = '';
                                }
                            } else {
                                document.getElementById('amount_itm_txt' + no).value = '';

                            }
                        }
                        calcTot();

                    }
                    function isPayToVenORcus(no) {// this function in data table user select vender/customer combobox get is selected one is vender or customer
                        var userType = $('#payTo').find(':selected').attr('data-type');//--attr('data-type')-- 'data-type' is I add the new attribute for vender_cus_se combobox
                        document.getElementById('txtPayto_vencus').value = userType; //data-type=""  in vender_cus_se combobox

                    }
                    function convertTo_decimalPlacess(position) {
//                        alert(position);
                        var amount = document.getElementById(position).value;
                        amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));

                        amount = parseFloat(amount);
                        document.getElementById(position).value = '';
                        amount = accounting.formatNumber(amount, 2, ",");
                        document.getElementById(position).value = amount;
                    }
                    function calculate_itemTbl_amount(no) {
                        var totalamountpaid = document.getElementById('totalamountpaid').value;
                        totalamountpaid = parseFloat(totalamountpaid.replace(/[^0-9-.]/g, ''));

                        var txt_amount = document.getElementById('amount_itm_txt' + no).value;
                        txt_amount = parseFloat(txt_amount.replace(/[^0-9-.]/g, ''));
                        totalamountpaid = totalamountpaid - txt_amount;


//                        alert('sdf');
                        var qty = document.getElementById('qty_txt' + no).value;
                        var cost = document.getElementById('cost_txt' + no).value;
                        cost = parseFloat(cost.replace(/[^0-9-.]/g, ''));
                        var amount = qty * cost;

                        totalamountpaid = parseFloat(totalamountpaid + amount);
//                         alert(totalamountpaid);
                        document.getElementById('totalamountpaid').value = accounting.formatNumber(totalamountpaid, 2, ",");
                        document.getElementById('amount_itm_txt' + no).value = accounting.formatNumber(amount, 2, ",");
                        ;
                    }



                </script>


                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div> <!--/.box-->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->



<script>

    function addSerialNumber(id) {

        var qty = document.getElementById("qty_txt" + id).value;
        document.getElementById("sRowCount").value = qty;
        document.getElementById("sId").value = id;
        document.getElementById("serialnumbers").innerHTML = "";
        for (i = 0; i < qty; i++) {
            document.getElementById("serialnumbers").innerHTML += '<input type="text" class="form-control col-sm-10" name="serialFormat" id="serialFormat' + i + '" /> ';
        }

        $("#serialNumber").modal("show");
    }

    function setSerialNumber() {
        var val = document.getElementById("serialNumberVal").value;

        val = val.replace("`", "");

        var qty = document.getElementById("sRowCount").value;
        for (i = 0; i < qty; i++) {
            if (document.getElementById('serialFormat' + i)) {
                if (document.getElementById('serialFormat' + i).value == val) {

                    $("#errorModal2").modal("show");
                    document.getElementById("errormodal2").innerHTML = "You have already used this Numbers. Numbers cannot be duplicated.";

                    return true;
                }

            }

        }

        for (i = 0; i < qty; i++) {
            if (document.getElementById('serialFormat' + i)) {
                if (document.getElementById('serialFormat' + i).value == "") {

                    document.getElementById('serialFormat' + i).value = val;
                    return true;
                }

            }

        }


    }

    function generateSerialNumber() {
        var sIndex = parseInt(document.getElementById("starting_index").value);
        var val = document.getElementById("serialNumberVal").value;

        val = val.replace("`", "");
        var qty = document.getElementById("sRowCount").value;

        if (isNaN(sIndex)) {
            sIndex = 0;
        }

        for (i = 0; i < qty; i++) {

            document.getElementById('serialFormat' + i).value = val + sIndex;
            sIndex++;

        }

    }

    function completeSerialNumber() {
        var sIndex = parseInt(document.getElementById("starting_index").value);
        //var val	=	document.getElementById("serialNumberVal").value;

        //val		=	val.replace("`","");
        var qty = document.getElementById("sRowCount").value;

        for (i = 0; i < qty; i++) {
            if (document.getElementById('serialFormat' + i)) {
                if (document.getElementById('serialFormat' + i).value == "") {

                    $("#errorModal2").modal("show");
                    document.getElementById("errormodal2").innerHTML = "Please provide serial number for all fields.";

                    return true;
                }

            }

        }

        var outputserial = "";

        for (i = 0; i < qty; i++) {
            if (document.getElementById('serialFormat' + i)) {
                if (document.getElementById('serialFormat' + i).value != "") {
                    var val2 = document.getElementById('serialFormat' + i).value;
                    val2 = val2.replace("`", "");
                    outputserial += val2 + "`";
                }

            }

        }

        var nowselect = document.getElementById("sId").value;
        var batchnum = document.getElementById("batchNumber").value;
        var serialExpiry = document.getElementById("serialNumberExpiry").value;

        document.getElementById('nserialnumbers' + nowselect).value = outputserial;
        document.getElementById('serialbatch' + nowselect).value = batchnum;
        document.getElementById('serialexpiry' + nowselect).value = serialExpiry;
        document.getElementById('qty_txt' + nowselect).readOnly = true;

    }


    function viewSerialNumber(id) {
        var seriallist = document.getElementById('nserialnumbers' + id).value;
        var serialbatchs = document.getElementById('serialbatch' + id).value;
        var serialexpirys = document.getElementById('serialexpiry' + id).value;
        var qty = document.getElementById('qty_txt' + id).value;
        document.getElementById("serialnumbersview").innerHTML = "";
        var res = seriallist.split("`");

        for (i = 0; i < res.length - 1; i++) {

            document.getElementById("serialnumbersview").innerHTML += '<input  value="' + res[i] + '" readonly type="text" class="form-control col-sm-10" name="serialFormatView" id="serialFormatView' + i + '" /> ';

        }


        document.getElementById("serialNumberExpiryview").value = serialexpirys;
        document.getElementById("batchNumberview").value = serialbatchs;

        $("#serialNumberView1").modal("show");


    }

</script>


<div id="generateSerialNum" class="modal fade" role="dialog" style="z-index:99999;" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Copy Lot/Serial Number</h4>
            </div>
            <div class="modal-body" id="generateSerialNum2" style="text-align: center;">
                <label for="starting_index">Starting Index:</label>

                <input type="text" class="form-control" value="100" name="starting_index" id="starting_index" />

            </div>
            <div class="modal-footer">
                <center><button type="button" class="btn btn-info" onclick="generateSerialNumber();" data-dismiss="modal">SET</button></center>
            </div>
        </div>

    </div>
</div>


<!-- <div id="approveModall" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;"> -->

        <!-- Modal content-->
        <!-- <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Are you sure you want to delete?</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: left;">
                <p>Clicking YES will delete this transaction permanently.</p>
            </div>
            <div class="modal-footer">
                <center><a href="<?php echo base_url('Grn_control/Delete/') . "/" . $get_Save1[0]->id; ?>" ><button type="button" class="btn btn-danger" >YES</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center>
            </div>
        </div>

    </div>
</div> -->



<div id="serialNumberView1" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Lot/Serial Number Tracking</h4>
            </div>
            <div class="modal-body" id="serialNumberView2" style="text-align: center;padding:0px;">
                <div class="col-sm-12"  style="padding:10px;">
                    <div class="col-sm-8" style="" >
                        <div>


                            <div class="panel panel-default" style="height:100%;">
                                <div class="panel-heading" >Lot/Serial Key No</div>

                                <div class="panel-body" style="height:360px;overflow:auto;" id="serialnumbersview">





                                </div>
                                <input type="hidden" value="0" id="sRowCountview" name="sRowCount" />
                                <input type="hidden" value="0" id="sIdview" name="sId" />
                            </div>
                            <center>


                            </center>



                        </div>

                    </div>
                    <div class="col-sm-4" style="">
                        <div class="panel panel-default" >


                            <div class="panel-heading">Expiry Date</div>
                            <div class="panel-body">

                                <input type="text" readonly class="form-control col-sm-10 date-picker" data-date-format="yyyy-mm-dd"  name="serialNumberExpiryview" id="serialNumberExpiryview" />

                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading">Batch Number</div>
                            <div class="panel-body">

                                <input type="text"  readonly class="form-control col-sm-10" name="batchNumberview" id="batchNumberview" />

                            </div>
                        </div>







                    </div>

                </div>



            </div>
            <div style="clear:both;"></div>
            <div class="modal-footer">

            </div>
        </div>

    </div>
</div>



<div id="serialNumber" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Lot/Serial Number Tracking</h4>
            </div>
            <div class="modal-body" id="serialNumber2" style="text-align: center;padding:0px;">
                <div class="col-sm-12"  style="background:#AAA;padding:10px;">
                    <div class="col-sm-8" >
                        <div>
                            <div class="col-sm-4 pull-left" style="font-size:16px;"><span> Lot/Serial Key: </span></div>

                            <div class="col-sm-8"><input type="text" class="form-control col-sm-10" name="serialNumberVal" id="serialNumberVal" /> </div>

                        </div>

                    </div>
                    <div class="col-sm-4"><button type="button" onclick="setSerialNumber();" class="btn bg-red" >Enter</button>&nbsp;<button type="button" class="btn bg-green" onclick="$('#generateSerialNum').modal('show');" ><i class="fa fa-angle-double-down" aria-hidden="true"></i> Copy</button></div>

                </div>
                <div style="clear:both;"></div>
                <div class="col-sm-12"  style="padding:10px;">
                    <div class="col-sm-8" style="" >
                        <div>


                            <div class="panel panel-default" style="height:100%;">
                                <div class="panel-heading" >Lot/Serial Key No</div>

                                <div class="panel-body" style="height:360px;overflow:auto;" id="serialnumbers">
                                    <input type="text" class="form-control col-sm-10" name="serialFormat" id="serialFormat" />
                                    <input type="text" class="form-control col-sm-10" name="serialFormat" id="serialFormat" />
                                    <input type="text" class="form-control col-sm-10" name="serialFormat" id="serialFormat" />





                                </div>
                                <input type="hidden" value="0" id="sRowCount" name="sRowCount" />
                                <input type="hidden" value="0" id="sId" name="sId" />
                            </div>
                            <center>


                            </center>



                        </div>

                    </div>
                    <div class="col-sm-4" style="">
                        <div class="panel panel-default" >


                            <div class="panel-heading">Expiry Date</div>
                            <div class="panel-body">

                                <input type="text" class="form-control col-sm-10 date-picker" data-date-format="yyyy-mm-dd"  name="serialNumberExpiry" id="serialNumberExpiry" />

                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading">Batch Number</div>
                            <div class="panel-body">

                                <input type="text" class="form-control col-sm-10" name="batchNumber" id="batchNumber" />

                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading">Action</div>
                            <div class="panel-body">

                                <button type="button" class="btn bg-teal col-sm-12" onclick="completeSerialNumber();"  data-dismiss="modal"  ><i class="fa fa-plus" aria-hidden="true"></i> Add</button><br/><br/>
                                <button type="button" class="btn bg-orange col-sm-12" data-dismiss="modal" ><i class="fa fa-close" aria-hidden="true"></i> Close</button>

                            </div>
                        </div>






                    </div>

                </div>



            </div>
            <div style="clear:both;"></div>
            <div class="modal-footer">

            </div>
        </div>

    </div>
</div>


<!-- $('.dissableSelect').prop('disabled', false);
$('#accName').prop('disabled', true);-->
<script>
    function void_transaction() {
//                $('input[type="checkbox"]').click(function(){

        if ($(this).prop("checked") == true) {

            alert("Checkbox is checked.");

        }

        else if ($(this).prop("checked") == false) {

            location.reload();

        }

//        });

//        var ExpenceTableSize = $('.my_data_table_3_bill tr').length - 1;
//        var item_tableSize = $('.my_data_table_3_item tr').length - 1;
//
//        for (var i = 0; i < ExpenceTableSize; i++) {
//
//            document.getElementById('amount_txt' + i) = '0.00';
//
//            if (document.getElementById('itemCode_se' + i) == '') {
//                status = 'true';
//            } else {
//                status = 'false';
//            }
//        }


    }

    $('#switch1').click(function () {
        var ExpenceTableSize = $('.my_data_table_3_bill tr').length - 1;
        var item_tableSize = $('.my_data_table_3_item tr').length - 1;

        if ($(this).prop("checked") == true) {

            for (var i = 0; i < ExpenceTableSize; i++) {
                document.getElementById('amount_txt' + i).value = '0.00';
                document.getElementById('totalamountpaid').value = '0.00';
            }

            for (var i = 0; i < item_tableSize; i++) {
                document.getElementById('qty_txt' + i).value = '0.00';
                document.getElementById('cost_txt' + i).value = '0.00';
                document.getElementById('amount_itm_txt' + i).value = '0.00';
            }
                document.getElementById("voided").value =   1;

                $("#page_navigation1").attr("id", "page_navigation1");
                $('.dissableInput').prop('disabled', true);
                $('.dissableSelect').prop('readonly', true);
                $('.voidMemo').prop('readonly', true);
                $('.voidMemo').val('VOID');

        }

        else if ($(this).prop("checked") == false) {

//            alert("Checkbox is unchecked." + ExpenceTableSize);
            $('.dissableInput').removeAttr("disabled");
            $('.dissableSelect').removeAttr("readonly");
            $('.voidMemo').removeAttr("readonly");
            $('.voidMemo').val('');
             location.reload();

        }

    });
</script>

<script>
    $('#c_date').click(function () {

        if ($('#c_date').is(':checked')){

            $('#chqueDate').removeAttr('disabled');
//       alert('hi');
        }else{
            $('#chqueDate').attr('disabled','disabled');
        }

    });


    function loadShimentNos(value) {
        /*Develop by Dinesh Lakmal
        * 2017-04-05*/
        var shipid = "<?PHP echo $get_header[0]->ship_id ?>";
        if (value != '') {
//        alert(value);
            $.ajax({
                url: "<?php echo base_url("Bank_con/get_selected__bank_values"); ?>",
                type: 'POST',
                data: {
                    "bankName": value,
                },
                success: function (data) {
//                                                alert(data);
                    var json_value = JSON.parse(data);

                    var str = "<option value=''></option>";
                    for (var i = 0; i < json_value.length; i++) {
                        if (i == 0) {
//                        str += "<option value=''></option>";
//                        str += "<option value=''>Add New</option>";

                        }
                        var selected='';
                        if(shipid == json_value[i].id){
                            selected ='selected';
                        }
                        str += "<option value='" + json_value[i].id + "'"+selected+">" + json_value[i].shipment_no + "</option> ";
                    }
                    $("#ship_id").html(str);
                    return;
                }
            });
        } else {
            var str = "<option value=''></option>";
//        str += "<option value=''>Add New</option>";
            $("#ship_id").html(str);
            return;
        }
    }

    $('#ship_id').change(function () {

        /*Develop by Dinesh Lakmal
         * 2017-04-05*/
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


<script>
    var lockdate = "";
    var locked = "";
    var postingdate = ""; // MHP 2022/05/24

    // MHP 2022/05/24
    <?php if(isset($this->lastpostingDate[0])){
        echo "postingdate='" . $this->lastpostingDate[0]->date . "';";
    }?>

    <?php
    if (isset($this->lockeddate[0])) {
        echo "lockdate='" . $this->lockeddate[0]->lockdate . "';";
        echo "locked='" . $this->lockeddate[0]->status . "';";
    }
    ?>

    function parseDate(str) {
        var mdy = str.split('-');
        return new Date(mdy[0], mdy[1] - 1, mdy[2]);
    }

    function datediff(first, second) {
        return Math.round((second - first) / (1000 * 60 * 60 * 24));
    }

    function validateDate() {

        console.log('period lock function');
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


<!-- // =========================================== 2023/03/20 - Ja000754 , Ja000755 - Budget Request Loading =============================================== // -->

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

<!-- // =========================================== 2023/03/20 - Ja000754 , Ja000755 - Budget Request Loading =============================================== // -->