<style>
    .control-label{
        font-size: 14px !important;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) MAIN-->
    <section class="content-header">
        <h1>
            <i class="fa  fa-map-marker fa-fw"></i>
            Bill
            <!--<small>it all starts here</small>-->
        </h1>
        <a href="#" class="pull-right" style="margin-top: -5px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box-">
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

            <div class="box-body well">
                <!--***********************Start creating your amazing application!**********************-->
                <div class="box box-primary col-sm-10">
                    <!-- form start -->
                    
                        
                    
                    <form autocomplete="off" id="bill" class="form-horizontal" action="<?php echo base_url('Bill_Controll/submitForm'); ?>" method="post" onsubmit="return checkEmpty();" onkeypress="return event.keyCode != 13;">
                        <input type="hidden" class="form-control" name="id_areaList" id="id_areaList" >
                        <?php echo form_error('id_areaList', '<div class="help-block validation_errors" style="color:red;"> ', '</div>'); ?>
<!--                        <div class="box  col-sm-10 well">-->
                        <div class="box-header with-border well">
                            <div>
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
                                <div class="col-sm-12 row" style="margin-top: -10px;">
                                    <div class="col-sm-4" style="margin-left: -10px;">
                                        <div class="form-group-sm col-sm-12 ">
                                            <label for="venName" class=" control-label">Vendor Name&nbsp; <span style="color:red;" >*</span>  </label>
                                            <!--<div class="col-sm-8  ">-->
                                            <select name="venName"  id="venName" class="form-control selectize" required="" onchange="set_venForGrid();addNewVender()" >
                                                <option></option>
                                                <option>Add New</option>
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
                                    <div class="col-sm-3">
                                        <div class="form-group-sm col-sm-12">
                                            <label for="class" class="control-label">Class&nbsp;  </label>
                                            <div class="">
                                                <select name="class"  id="class" class="form-control " onchange="addNewClass();" >
                                                    <option></option>
                                                    <option>Add New</option>
                                                    <?php
                                                    foreach ($classList as $list) {
                                                        ?>
                                                        <option  value="<?php echo $list->className; ?>"><?php echo $list->className; ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                                <?php echo form_error('class'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> <?php }?> ">
                                        <div class="form-group-sm col-sm-12">
                                            <label for="site" class="control-label">Site&nbsp;  </label>
                                            <!--<div class="col-sm-8">-->
                                            <select name="site"  id="site" class="form-control" onchange="addNewSite()" >
                                                <option></option>
                                                <!--<option>Add New</option>-->
                                                <?php if($_SESSION['session_user_data']['userAssignSite']>0){?>
                                                    <option disabled="true">Add New</option>
                                                <?php }else{?>
                                                    <option>Add New</option>

                                                <?php }?>
                                                <?php foreach ($siteList as $sites) { ?>
                                                    <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                            <?php echo form_error('site'); ?>
                                        </div>

                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group-sm col-sm-12 ">
                                            <label for="APacc" class="control-label">A/P Account<span style="color:red;">*</span></label>
                                            <div class="">
                                                <select name="APacc"  id="APacc" class="form-control " style="width: 140px;">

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
                                </div>
                            </div>
                        </div>
                        <!--box-header-->
                        <div class="box-body ">
                            <div class="col-sm-12">
                                <div class="col-sm-3 row" style="margin-top: -28px;">

                                    <div class="form-group-sm col-sm-12">
                                        <label for="add" class="control-label">
                                            Address &nbsp;
                                        </label>
                                        <!--<div class="col-sm-8">-->
                                <textarea id="address" name="address" class="form-control"
                                          placeholder="address" style="width: 231px; height: 84px;"></textarea>
                                        <?php // echo form_error('address'); ?>
                                    </div>
                                    <div class="form-group-sm col-sm-12 hide">
                                        
                                    </div>
                                </div>
                                <div class="col-sm-3"></div>
                                <div class="col-sm-3 pull-right" style="margin-top: -17px;">
                                    <div class="form-group">
                                        <label for="serialNo" class="col-sm-5 control-label">Bill No&nbsp;</label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="serialNo" id="serialNo" placeholder="serial No" value="<?php echo $serialNo[0]->max_id + 1; ?>" style="font-weight: bold" readonly>
                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');      ?>
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="serialNo" class="col-sm-5 control-label">Serial No&nbsp;</label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="serialNo2" id="serialNo2" placeholder="serial No" value="" style="font-weight: bold" >

                                        </div>
                                    </div>

                                    <!--                                    <div class="form-group hide">-->
                                    <!--                                        <label for="billNo" class="col-sm-4 control-label text-left" >Bill No&nbsp;</label>-->
                                    <!--                                        <div class="col-sm-8">-->
                                    <!--                                            <input type="text" class="form-control" name="billNo" id="billNo" placeholder="bill No">-->
                                    <!--                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                    <!--                                            --><?php //// echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');       ?>
                                    <!--                                            --><?php //echo form_error('billNo'); ?>
                                    <!--                                        </div>-->
                                    <!--                                    </div>-->

                                    <div class="form-group  ">
                                        <label for="Billdate" class="col-sm-5 control-label">Date &nbsp;<span style="color:red;" >*</span></label>
                                        <div class="col-sm-7 ">
                                            <!--<div class=" input-group">-->
                                            <input type="text" class="form-control date-picker" readonly="" value="<?php echo date('Y-m-d'); ?>" data-date-format="yyyy-mm-dd"  name="Billdate" id="Billdate" placeholder="" onchange="add_due_date();">

                                            <!--</div>-->
                                            <?php echo form_error('Billdate'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group" hidden="">
                                        <label for="ship_id" class="col-sm-5 control-label">Ship No&nbsp;</label>
                                        <div class="col-sm-7">
                                            <select name="ship_id" id="ship_id" class="form-control">
                                                <option></option>
                                                <?PHP foreach($shiplist as $s_list){?>
                                                    <option value="<?PHP echo $s_list->id;?>"><?PHP echo $s_list->shipment_no;?></option>
                                                <?PHP } ?>
                                            </select>
                                        </div>
                                        <input type="hidden"  id="ship_no"  name="ship_no" value=""/>
                                    </div>
                                    <div class="form-group  ">
                                        <label for="duedate" class="col-sm-5 control-label">Due Date&nbsp;
                                            <!--<span style="color:red;" >*</span>-->
                                        </label>
                                        <div class="col-sm-7 ">
                                            <!--<div class=" input-group">-->
                                            <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo date('Y-m-d'); ?>"  name="duedate" id="duedate" placeholder="">

                                            <!--</div>-->
                                            <?php echo form_error('duedate'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3 pull-right" style="margin-top: -17px;">
                                    <div class="form-group ">
                                        <div class="form-group">
                                        <label for="serialNo" class="col-sm-5 control-label">Manual No</label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="billNo2" id="billNo2" placeholder="Manual Bill No" value="" style="font-weight: bold" >
                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');      ?>
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="form-group hide">
                                        <label for="rep" class="col-sm-3 control-label">Rep&nbsp;  </label>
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
                                </div>

                            </div>

                            <div class="col-sm-12">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Amount" class="col-sm-2 control-label hide">Amount In Words&nbsp;</label>
                                        <div class="col-sm-10">
                                            <!--<input type="text" class="form-control" name="Amount" id="Amount" placeholder="amount">-->
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <ul class="nav nav-tabs">
                                <li class="active"><a data-toggle="tab" href="#Expenses">Expenses</a></li>
                                <!--<li><a data-toggle="tab" href="#aditionalInfo">Additional Info </a></li>-->

                            </ul>
                            <br>
                            <div id="Expenses" class="tab-pane fade in active">
                                <div class=" panel panel-body well ">                       
                                    <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                                    <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                                        <table id="my_data_table_3_bills" name="my_data_table_3_bill" class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;" class="form-group-sm">
                                                <tr>
                                                    <th style="text-align:center;width: 20%;" >Account</th>
                                                    <th style="text-align: center;width: 14%;">Amount</th>
                                                    <th style="text-align: center;width: 25%;">Memo</th>
                                                    <th style="text-align: center;width: 20%;">Vendor/Customer</th>
                                                    <th style="text-align: center;"> Class</th>
                                                    <th></th>   
                                                    <th class="hide" >userType</th>
<!--                                                    <th hidden="">userType</th>   -->
                                                    <!--<th>Action </th>-->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $account = $accountCmbData['rowCount'];
                                                for ($i = 0; $i < 2; $i++) {
                                                    ?>
                                                    <tr>
                                                        <td id="account_td<?php echo $i; ?>" ><select name="account_se<?php echo $i; ?>" class="form-control-sm selectize" id="account_se<?php echo $i; ?>"  style="width: 100%;" onchange="set_venForGrid2('<?php echo $i; ?>');loadVenderORcus('<?php echo $i; ?>');addNewClass();" >
                                                                <option></option>

                                                                <?php for ($j = 0; $j < $account; $j++) { ?>

                                                                    <option value="<?php echo $accountCmbData[$j]['value']; ?>"<?php ?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                                                <?PHP } ?>

                                                                <option></option>

                                                            </select></td>
                                                    <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;text-align: right;"  onchange="calculateTotAmount()" onblur="convertTo_decimalPlacess('amount_txt<?php echo $i; ?>')" onkeydown="validateNumber(event)" ></td><!-- onchange="calcRate('<?php // echo $i;               ?>')"  -->
                                                        <td id="memo_t<?php echo $i; ?>"><input type="text" id="memo_td<?php echo $i; ?>" name="memo_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 100%;"  > </td>
                                                        <td id="vender_td<?php echo $i; ?>" ><select name="vender_cus_se<?php echo $i; ?>" class="form-control-sm ab selectize" id="vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 100%" >
                                                                <option></option>    
                                                                <?PHP
                                                                foreach ($ven_cusList as $row) {
                                                                    ?>
                                                                    <option data-type=""  value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                                    <?PHP
                                                                }
                                                                ?>
                                                            </select></td>
                                                        <td  id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" >
                                                                <option> </option>
                                                                <?PHP
                                                                foreach ($classList as $row) {
                                                                    ?>
                                                                    <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                                    <?PHP
                                                                }
                                                                ?>
                                                            </select></td>

                                                        <td id="delete_td" class="text-blue text-right">
                                                            <button id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>');
                                                                        calculateTotAmount();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                        </td>
                                                        <td class="hide" id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>
                                                        <!--<td  hidden="" id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>-->


                                                    </tr>  
                                                    <?php
                                                }
                                                ?> 
                                            </tbody>

                                        </table>
                                        <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
<!--                                        <div class="form-group-sm col-sm-12">-->
<!--                                            <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>-->
                                            <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " style="margin-top: -30px;"><i class="fa fa-eraser"></i> Add Lines</button>
                                            <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->

<!--                                        </div>-->
                                    </div>
                                    <br><br>  <br><br>
                                    <div >

                                    </div>
                                    <div class="col-sm-12 row">

                                        <div class="col-sm-2">
                                            <label for="totalamountpaid" class="control-label">Total&nbsp;</label>
                                            <div class="">
                                                <input type="text" class="form-control" readonly="" name="totalamountpaid" id="totalamountpaid"  onchange="numToWords()" style="width: 171px;text-align:right; ">
                                                <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                                <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');      ?>
                                                <?php echo form_error('totalamountpaid'); ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-10">
                                            <label  id="words" class=" control-label" style="font-family: cursive;margin: 26px 0px 0px 38px;"> &nbsp;</label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="col-sm-12">
                                    <div class="col-sm-2" style="margin-top: -3px;margin-bottom: 15px;">
                                        <input type="checkbox" id="act_inact"> <button type="button" style="background-color: #eee;border-color: #eee;" class="btn" id="Purchase" disabled=""> Imports&nbsp; <i class="fa fa-arrow-right"></i></button>
                                    </div>
                                    <div id="importsHidModel" style="display: none;">
                                        <div class="<?php //if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="expectDateM">
                                            <label for="_Expectdate" id="_Expectdate" class=" control-label"><?php //if($cusHList[0]->expDatetitle==""){ ?>Expected Date&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                                            <!--<div class="col-sm-8 ">-->
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker" value="<?php //echo $to; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                                            </div>
                                            <?php echo form_error('expectdate'); ?>
                                            <!--</div>-->
                                        </div>

                                        <div class="<?php //if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="dueDateM">
                                            <label for="_duedate" id="_duedate" class="control-label"><?php //if($cusHList[0]->dueDatetitle==""){ ?>Due Date&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                                            <!--<div class="col-sm-8 ">-->
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker" value="<?php //echo $to; ?>" data-date-format="yyyy-mm-dd"  name="duedatep" id="duedate" placeholder="">

                                            </div>
                                            <?php echo form_error('duedate'); ?>
                                        </div>

                                        <div class="<?php //if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="fobM">
                                            <label for="fob" id="fob" class=" control-label"><?php //if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                                            <input type="text" class="form-control" name="fob" id="fob" >
                                            <?php echo form_error('fob'); ?>
                                        </div>

                                        <div class="<?php //if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="other1M">
                                            <label for="other1" id="other1" class=" control-label"><?php //if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                                            <input type="text" class="form-control" name="other1" id="other1" >
                                            <?php echo form_error('other1'); ?>
                                        </div>
                                        <div class="<?php //if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php //}else{?> <?php //}?>" id="other2M">
                                            <label for="_other2" id="_other2" class=" control-label"><?php //if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                                            <input type="text" class="form-control" name="other2" id="other2" >
                                            <?php echo form_error('other2'); ?>
                                            <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-2 hide">
                                    <input type="text" name="Purchase_status" id="Purchase_status" value="Local">
                                </div>
                            </div>
                            <div class="col-sm-12">

                                <div class="col-sm-2 ">

                                    <div class="form-group-sm col-sm-12">
                                        <label for="currency1"class=" control-label">Ex.Rate&nbsp;  </label>
<!--                                        <label for="currency" class=" control-label">Currency &nbsp;</label>-->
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
<!--                                        <label for="currency_md_txt" class="col-sm-4 control-label">Currency &nbsp;</label>-->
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
                                        <label for="rate" class="control-label">Rate&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" readonly="" class="form-control" style="text-align: right"
                                               name="rate" id="rate" onchange="rateForDecimal()">
                                        <?php echo form_error('rate'); ?>
                                        <!--</div>-->
                                    </div>
                                </div>
<!--                                <div class="col-sm-4">-->
<!--                                    <div class="form-group">-->
<!--                                        <label for="exRate" class="col-sm-6 control-label">Exchange Rate&nbsp;</label>-->
<!--                                        <div class="col-sm-5">-->
<!--                                            <input type="text" readonly=""  style="text-align: right" class="form-control" value="--><?php //echo number_format($_SESSION['session_user_data']['rate'], '2', '.', ','); ?><!--" name="exRate" id="exRate" placeholder="">-->
<!--                                            --><?php //echo form_error('exRate'); ?>
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
                                <div class="col-sm-10">
                                    <div class="form-group-sm col-sm-12">
                                        <label for="memo" class="control-label">Memo</label>
                                        <div class="">
                                            <?php echo form_error('memo'); ?>
                                            <input type="text" class="form-control" name="memo" id="memo" placeholder="memo">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div><!-- /.box-body -->
                        <div class="box-footer" >

                            <div class="col-sm-6 btn-toolbar" ></div>
                            <div class="col-sm-12 btn-toolbar pull-right" >
                                <!--                        <br>
                                                        <hr>-->
                                <div class="col-sm-3 btn-toolbar"></div>                      
                                <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                                <?php // if ($savePremision) { ?>
                                <button type="submit" value="print_preview" id="print_preview" onclick="//document.getElementById('bill').target='_blank'"  name="print_preview" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Save & Print</button>
                                <button type="submit" value="sv_c"  onclick="document.getElementById('bill').target=''"  name="save_close" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close</button>
                                <button type="submit"  value="sv_nw"  onclick="document.getElementById('bill').target=''"  name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>
                                <?php // } else {
                                ?>
                                <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                                <?php // }
                                ?>
                            </div>
                        </div>
                        <input type="hidden" value="2"  class="form-control"  name="rowCount" id="rowCount" >   
                        <input type="hidden"  class="form-control"  name="txtAccountType" id="txtAccountType" >   
                        <input type="hidden"  class="form-control"  name="txtuserType" id="txtuserType" >   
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
                                <label for="class_name" class="col-sm-3 control-label">Class Name &nbsp;<span
                                        style="color: red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="class_name" id="class_name"
                                           placeholder=" class name">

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
                                    <label for="lblClassDetails" id="lblClassDetails" class="col-sm- control-label">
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

                </div><!-- /.box -->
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

                    window.onload = function () {
                        $('#rowCount').hide();
                        $('#txtAccountType').hide();
                        $('#txtuserType').hide();
                    };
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
                        cell6.class = 'text-blue text-right';
                        cell6.style ='text-align:right;';
                        var cell7 = row.insertCell(6);
                        cell7.id = 'userType_t' + (item_row - 1);
//                        cell7.hidden="true";

                        cell1.innerHTML = "<select name='account_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='account_se" + (item_row - 1) + "' onchange='loadVenderORcus(" + (item_row - 1) + ");addNewClass();set_venForGrid2(" + (item_row - 1) + ")'  style='width: 100%;'  ><option></option><?php
                                                                $account = $accountCmbData['rowCount'];
                                                                for ($j = 0; $j < $account; $j++) {
                                                                    ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 100%;text-align: right;' onchange='calculateTotAmount()'  onblur='convertTo_decimalPlacess(\"amount_txt" + (item_row - 1) + "\");' onkeydown='validateNumber(event)'>"; //"amount_txt+(item_row - 1)+"
                        'calcRate(" + (item_row - 1) + ")'
                        cell3.innerHTML = "<input type='text' id='memo_td" + (item_row - 1) + "' name='memo_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 100%;'  >";
                        cell4.innerHTML = "<select name='vender_cus_se" + (item_row - 1) + "' class='form-control-sm ab selectize' id='vender_cus_se" + (item_row - 1) + "'  style='width: 100%;' onchange='isVenORcustomer(" + (item_row - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell5.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100%;height: 26px;' > <option> </option><?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell6.innerHTML = "<button id='btn_delete' name='btn_delete' type='button'onclick='deleteTableRow(" + (item_row - 1) + ");calculateTotAmount();' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button>";
                        cell7.innerHTML = "<input type='text'  id='userType_txt" + (item_row - 1) + "'  name='userType_txt" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
//                        cell7.innerHTML = "<input type='text' id='memo_td<?php echo $i; ?>' name='memo_td<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' onchange='isVenORcustomer("<?php echo $i; ?>")' style='font-size: 9;width: 200px;'  >";
                        cell7.hidden = true;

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
                        $('.selectize').select2();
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

                            if (items != "")
                            {
                                document.getElementById('class_se' + i).value = clz;
                            } else {
                                continue;
                            }

                        }
                    }
                    function checkEmptyFielss() {
                        var status = 'false';
                        if (validateDate()) {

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

							if(str==""){str="Zero";}
							output.textContent += str + ' cents Only ' ;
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


                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div> <!--/.box-->         

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
    var lockdate = "";
    var locked = "";

<?php
if (isset($this->lockeddate[0])) {
    echo "lockdate='" . $this->lockeddate[0]->lockdate . "';";
    echo "locked='" . $this->lockeddate[0]->status . "';";
}
?>

    function validateDate() {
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
    $('#ship_id').change(function () {

        /*Develop by Dinesh Lakmal
         * 2017-04-05*/
        document.getElementById('ship_no').value = $("#ship_id option:selected").text();

    });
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
</script>