<style>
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
    /* .content .box{
        padding : 0 15px!important;
    } */
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header" style="padding-top: 15px;">
        <h1>
            <i class="fa  fa-map-marker"></i>
            Write Cheques
        </h1>
        <a href="#" class="pull-right" style="margin-top: -20px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
    </section>

    <section class="content">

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
                            <div id="content-error"></div>                       </div>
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


                    <!-- form start -->
                    <!-- <form autocomplete="off" id="wc" class="form-horizontal validate-form" action="<?php echo base_url('Bank_con/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss()" onkeypress="return event.keyCode != 13;"> -->
                    <form autocomplete="off" id="wc" class="form-horizontal" action="<?php echo base_url('Bank_con/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss()" onkeypress="return event.keyCode != 13;">

                        <div class="box box-primary col-sm-12" style="padding:15px;margin-bottom:5px;">

                            <input type="hidden" class="form-control" name="id_areaList" id="id_areaList" >
                            <input type="hidden" value="<?php echo $serialNo; ?> " name="serial_no1" id="serial_no1" >
                            <?php echo form_error('id_areaList', '<div class="help-block validation_errors" style="color:red;"> ', '</div>'); ?>

                            <div class="col-sm-12" style="padding: 0 10px;">

                                <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="bankAcc" class="control-label">Bank Acc<span style="color:red;" >*</span> </label>
                                    <select name="bankAcc"  id="bankAcc" class="form-control " required="" onchange="getSerialNew(this.value);">
                                        <option></option>
                                        <?php
                                        $Bankaccounts = $bankAcc['rowCount'];
                                        for ($j = 0; $j < $Bankaccounts; $j++) {
                                            if($bankAcc[$j]['wc_type']=='Write Cheque' || $bankAcc[$j]['wc_type']==''|| $bankAcc[$j]['wc_type']==null){
                                            ?>
                                            <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"><?php echo $bankAcc[$j]['text']; ?></option>
                                            <?php
                                        }}
                                        ?>
                                    </select>
                                    <?php echo form_error('APacc'); ?>
                                </div>

                                <div class="col-sm-2 hide" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="site" class="control-label">Class&nbsp;     <font color="red"><?php //if($this->siteValidate==1){echo "*";}?></font></label>
                                    <select name="className"  id="className" class="form-control " onchange="" <?php //if($this->siteValidate==1){echo " required";}?> >
                                        <option value=""></option>
                                        <?php
                                        foreach ($classList as $list) {
                                            ?>
                                            <option  value="<?php echo $list->className; ?>" <?php echo ($this->companyInfo['pref_class'] == $list->className? 'selected': '') ?>><?php echo $list->className; ?></option>
                                            <?php
                                        }
                                        //
                                        ?>
                                    </select>
                                    <?php echo form_error('className'); ?>
                                </div>

                                <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="site" class="control-label">Site&nbsp;     <font color="red">*</font></label>
                                    <select name="site"  id="site" class="form-control " onchange="//addNewSite()" required>
                                        <option></option>
                                        <?php
                                        foreach ($siteList as $list) {
                                            ?>
                                            <option  value="<?php echo $list->siteName; ?>" <?php echo ($this->companyInfo['pref_site'] == $list->siteName? 'selected': '') ?>><?php echo $list->siteName; ?></option>
                                            <?php
                                        }

                                        ?>
                                    </select>
                                    <?php echo form_error('site'); ?>
                                </div>

                                <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="ship_id" class="control-label">Ship No&nbsp;</label>
                                    <select name="ship_id" id="ship_id" class="form-control">
                                        <option></option>
                                        <?PHP foreach($shiplist as $s_list){?>
                                        <option value="<?PHP echo $s_list->id;?>"><?PHP echo $s_list->shipment_no;?></option>
                                        <?PHP } ?>
                                    </select>
                                    <input type="hidden"  id="ship_no"  name="ship_no" value=""/>
                                </div>

                                <!-- 2023/03/17 - Ja000750 -->
                                <div class="col-sm-2 hide">
                                    <div class="form-group-sm">
                                        <label for="load" class="">Load</label>
                                        <select class="form-control" name="load" id="load" onchange="loadForm(this.value);">
                                            <option></option>

                                        </select>
                                    </div>

                                </div>

                            </div>

                            <div class="col-sm-12" style="padding: 0 10px;margin-top: 4px;">

                                <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="payTo" class="control-label">Pay TO&nbsp;<span style="color:red;" >*</span> </label>
                                    <select name="payTo"  id="payTo" class="form-control " required="" onchange="isPayToVenORcus(0);getVenData(this.value);" >
                                        <option></option>
                                        <!--<option>Add New</option> -->
                                        <?php
                                        foreach ($ven_cusList as $venders) {
                                            if($venders->blist==1){continue;}
                                            ?>
                                            <option  data-type="<?php echo $venders->Type; ?>"  value="<?php echo $venders->ven_cus; ?>"><?php echo $venders->ven_cus; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('payTo'); ?>
                                </div>

                                <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="memo" class="control-label">Memo</label>
                                    <input type="text" class="form-control" name="memo" id="memo" placeholder="memo">
                                    <?php echo form_error('memo'); ?>
                                </div>

                                <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="chequNo" class="control-label">Cheque No&nbsp;  </label>
                                    <input type="text" class="form-control" name="chequNo" id="chequNo" placeholder="chequ no" onkeyup="//checkCHNo(event);" maxlength="6" onchange="validateCheqNo(this.value);">
                                    <?php echo form_error('rep'); ?>
                                </div>

                                <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="serialNo" class="control-label">WriteCheque No&nbsp;</label>
                                    <input type="text" class="form-control" readonly="" name="serialNo" id="serialNo" placeholder="serial No" value="<?php
                                    echo $serialNo;
                                    ?>" style="font-weight: bold;text-align:right">
                                    <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                    <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');         ?>
                                    <?php echo form_error('name'); ?>
                                </div>

                            </div>

                            <div class="col-sm-12" style="padding: 0 10px;margin-top: 4px;">

                                <div class="col-sm-6" style="padding-left: 0px;padding-right: 3px;">

                                    <div class="col-sm-12 no-padding" style="margin: 5px 0 10px;">

                                        <div class="col-sm-2" style="padding-left: 0px;">
                                            <label for="Amount" class="control-label text-left">Print Name&nbsp;</label>
                                        </div>
                                        <div class="col-sm-10">
                                            <label  id="PrintNameLabel" class=" control-label" style="font-family: cursive"> &nbsp;</label>
                                            <input type="hidden"  id="PrintName"  name="PrintName" />
                                        </div>
                                        <?php echo form_error('name'); ?>

                                    </div>

                                    <div class="col-sm-12 no-padding" style="margin-bottom:10px;">

                                        <div class="col-sm-2" style="padding-left: 0px;">
                                            <label for="Amount" class="control-label">Amount&nbsp;</label>
                                        </div>
                                        <div class="col-sm-10">
                                            <label  id="words" class=" control-label" style="font-family: cursive"> &nbsp;</label>
                                        </div>
                                        <?php echo form_error('name'); ?>

                                    </div>

                                </div>

                                <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="totalamountpaid" class="control-label">Total&nbsp;</label>
                                    <input type="text" class="form-control" value="0.00" readonly="" style="text-align: right" name="totalamountpaid" id="totalamountpaid"  onchange="numToWords()">
                                    <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i></div>-->
                                    <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');       ?>
                                    <?php echo form_error('totalamountpaid'); ?>
                                </div>

                                <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="chqueDate" class="control-label">Cheque Date&nbsp;</label>
                                    <div class=" input-group">
                                        <input type="text" class="form-control date-picker2 required" data-date-format="yyyy-mm-dd" value="<?php echo date('Y-m-d'); ?>" name="chqueDate" id="chqueDate" placeholder="" disabled>
                                        <div class="input-group-addon">
                                            <input type="checkbox" id="c_date" name="c_date" value="1">
                                        </div>
                                    </div>
                                    <?php echo form_error('chqueDate'); ?>
                                </div>

                                <div class="col-sm-2" style="padding-left: 0px;padding-right: 3px;">
                                    <label for="date" class="control-label">Date &nbsp;<span style="color:red;" >*</span></label>
                                    <div class=" input-group">
                                        <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="date" id="date" required="" value="<?php echo date('Y-m-d'); ?>" placeholder="" onchange="validateDate();validatepostingDate();">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                    </div>
                                    <?php echo form_error('date'); ?>
                                </div>

                            </div>

                        </div>


                    <div class="box box-primary col-sm-10" style="padding:0 15px !important;">

                        <div class="box-body ">
                            <div class="col-sm-12 hide">


                                <div class="col-sm-4 hide">
                                    <div class="form-group hide">
                                        <label for="billNo" class="col-sm-4 control-label text-left" >Voucher No&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="billNo" id="billNo" placeholder="bill No">
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');          ?>
                                            <?php echo form_error('billNo'); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4 hide">
                                    <div class="form-group  ">
                                        <label for="" class="col-sm-4 control-label">Create User </label>
                                        <div class="col-sm-8 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control" value="<?php echo $_SESSION['session_user_data']['userName'];?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-12 hide">

                                <div class="col-sm-4 hide">

                                    <div class="form-group hide">
                                        <label for="currency_md_txt" class="col-sm-4 control-label">Currency &nbsp;</label>
                                        <div class="col-sm-8">
                                            <select name="currency_md_txt"  id="currency_md_txt" class="form-control" onchange="addCurrency()" disabled>
                                                <option></option>
                                                <!--<option>Add New</option>-->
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
                               <li><a data-toggle="tab" href="#items">Items</a></li>
                            </ul>
                            <br>
                            <div class="box-body tab-content" style="padding-left: 0px;padding-bottom: 0px;padding-right: 0px;padding-top: 0px;">
                                <div id="Expenses" class="tab-pane fade in active">
                                    <div class=" panel panel-body well " style="margin-bottom: 0px;padding-top: 0px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">

                                        <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;padding-left: 5px;padding-right: 5px;">    <!--max-height: 300px; overflow-y: scroll;-->
                                            <table id="my_data_table_3_bill" name="my_data_table_3_bill" class="table-responsive-new my_data_table table table-bordered table-striped table-hover table-responsive ">
                                                <colgroup>
                                                    <col width="20%"/>
                                                    <col width="15%"/>
                                                    <col width="25%"/>
                                                    <col width="22%"/>
                                                    <col width="15%"/>
                                                    <!-- <col width="15%"/> -->
                                                    <col width="3%"/>
                                                </colgroup>
                                                <thead style="background-color: white;" class="form-group-sm">
                                                    <tr>
                                                        <th class="text-center">Account</th>
                                                        <th class="text-center">Amount</th>
                                                        <th class="text-center">Memo</th>
                                                        <th class="text-center">Name</th>
                                                        <th class="text-center hide">Class</th>
                                                        <th class="text-center">Site</th>
                                                        <th class="text-center"></th>
                                                        <th hidden></th>
                                                        <th hidden></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $account = $accountCmbData['rowCount'];
                                                    for ($i = 0; $i < 2; $i++) {
                                                        ?>
                                                        <tr>
                                                            <td id="account_td<?php echo $i; ?>" >
                                                                <select name="account_se<?php echo $i; ?>" class="form-control-sm " id="account_se<?php echo $i; ?>"  style="width: 100%" onchange="loadVenderORcus(<?php echo $i; ?>);" >
                                                                    <option></option>

                                                                    <?php for ($j = 0; $j < $account; $j++) { ?>

                                                                        <option value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                                                    <?PHP } ?>

                                                                    <!--                                                                    <option></option>-->

                                                                </select>
                                                            </td>
                                                            <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;text-align: right;"  onchange="/*calculateTotAmount('<?php // echo $i; ?>')*/" onblur="convertTo_decimalPlacess('amount_txt<?php echo $i; ?>');calculateTotAmount('<?php echo $i; ?>');calcTot();"  ></td><!-- onchange="calcRate('<?php // echo $i;                                             ?>')"  -->
                                                            <td id="memo_t<?php echo $i; ?>"><input type="text" id="memo_td<?php echo $i; ?>" name="memo_td<?php echo $i; ?>" class="form-control" rows="1" placeholder="" style="font-size: 9;width: 100%;"  > </td>
                                                            <td id="vender_td<?php echo $i; ?>" ><select name="vender_cus_se<?php echo $i; ?>" class="form-control-sm ab " id="vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 100%" >
                                                                    <option></option>
                                                                    <?PHP
                                                                    foreach ($ven_cusList as $row) {
                                                                        if($row->blist==1){continue;}
                                                                        ?>
                                                                        <option data-type=""  value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>
                                                            <td class="hide" id="class_td<?php echo $i; ?>" ><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" >
                                                                    <option value=""></option>
                                                                    <?PHP
                                                                    foreach ($classList as $row) {
                                                                        ?>
                                                                        <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>
                                                            <td id="site_td<?php echo $i; ?>" ><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" >
                                                                    <option value=""></option>
                                                                    <?PHP
                                                                    foreach ($siteList as $row) {
                                                                        ?>
                                                                        <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>

                                                            <td id="delete_td" class="text-blue text-center">
                                                                <button id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>');calcTot();$(this).parent().closest('tr').fadeOut();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                            </td>
                                                            <td  class="hide" id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>
                                                            <td class="hide" id="accType_td<?php echo $i; ?>">

                                                                <input type="text"  class="form-control-sm" name="accType_txt<?php echo $i; ?>" id="accType_txt<?php echo $i; ?>" >

                                                                <!-- 2023/03/17 - Ja000750 -->
                                                                <input type='text'  id='budget_request_headerId<?php echo $i; ?>'  name='budget_request_headerId<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                                                <input type='text'  id='budget_request_serialNo<?php echo $i; ?>'  name='budget_request_serialNo<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >
                                                                <input type='text'  id='budget_request_gridId<?php echo $i; ?>'  name='budget_request_gridId<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >

                                                            </td>


                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                </tbody>

                                                <!-- <tfoot class="no-padding">
                                                    <tr style="">
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            <label for="exRate" class="control-label" style="text-align:center!important">Ex.Rate&nbsp;</label>
                                                            <div class=" input-group">
                                                                <input type="text" class="form-control" style="text-align: right" readonly="" value="<?php echo number_format($_SESSION['session_user_data']['rate'], '2', '.', ','); ?>" name="exRate" id="exRate" placeholder="">
                                                                <div class="input-group-addon">
                                                                    <i class="">LKR</i>
                                                                </div>
                                                            </div>
                                                            <?php echo form_error('exRate'); ?>
                                                        </td>
                                                    </tr>
                                                </tfoot>     -->

                                            </table>
                                        </div>

                                        <div class="col-sm-12 no-padding">
                                            <div class="col-sm-3" style="margin-left:2%;"></div>
                                            <div class="col-sm-2 col-sm-offset-1" >
                                                <div class="form-group">
                                                    <label for="exRate" class="control-label" style="text-align:center!important">Ex.Rate&nbsp;</label>
                                                    <div class=" input-group">
                                                        <input type="text" class="form-control" style="text-align: right" readonly="" value="<?php echo number_format($_SESSION['session_user_data']['rate'], '2', '.', ','); ?>" name="exRate" id="exRate" placeholder="">
                                                        <div class="input-group-addon">
                                                            <i class="">LKR</i>
                                                        </div>
                                                    </div>
                                                    <?php echo form_error('exRate'); ?>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!--==============================================================Item Table================================-->
                                <div id="items" class="tab-pane fade in ">
                                    <div class=" panel panel-body well " style="margin-bottom: 0px;padding-top: 5px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
                                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                                        <div class="" style="width:inherit; max-width: 450; overflow-x: scroll;padding-left: 5px;padding-right: 5px;">
                                            <table id="my_data_table_3_item" name="my_data_table_3_item" class="my_data_table_3_item table table-bordered table-striped table-hover table-responsive ">
                                                <colgroup>
                                                    <col width="20%"/>
                                                    <col width="22%"/>
                                                    <col width="9%"/>
                                                    <col width="15%"/>
                                                    <col width="15%"/>
                                                    <!-- <col width="14%"/> -->
                                                    <col width="12%"/>
                                                    <col width="3%"/>
                                                </colgroup>
                                                <thead style="background-color: white;" class="form-group-sm">
                                                    <tr>
                                                        <th class="text-center" style="width: 20%;">Item</th>
                                                        <th class="text-center">Description</th>
                                                        <th class="text-center">Qty</th>
                                                        <th class="text-center">Cost</th>
                                                        <th class="text-center">Amount</th>
                                                        <th class="text-center hide"> Class</th>
                                                        <th class="text-center"> Site</th>
                                                        <th class="text-center"></th>

                                                        <!--<th hidden="">userType</th>-->
                                                        <!--<th>Action </th>-->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $item = $itemCmbData['rowCount'];
                                                    for ($i = 0; $i < 2; $i++) {
                                                        ?>
                                                        <tr>
                                                            <td id="itemCode_td<?php echo $i; ?>" >
                                                                <select name="itemCode_se<?php echo $i; ?>" class="form-control items " id="itemCode_se<?php echo $i; ?>"  style="width: 100%" onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                                                    <option></option>
                                                                    <?php for ($j = 0; $j < $item; $j++) { ?>
                                                                        <option value="<?php echo $itemCmbData[$j]['value']; ?>"><?php echo $itemCmbData[$j]['text']; ?></option>
                                                                    <?PHP } ?>

                                                                </select>
                                                            </td>
                                                            <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control" rows="1" placeholder="" style="font-size: 9;width:100%;"  ></textarea>  </td>
                                                            <td id="qty_td<?php echo $i; ?>"> <input type="number" min="0.001" step="0.001" class="form-control" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calcTot();"></td><!--onblur="calcAmount('<?php echo $i; ?>')" calculations(no) -->
                                                            <td id="cost_td<?php echo $i; ?>"><input type="text" min="0"  class="form-control" name="cost_txt<?php echo $i; ?>" id="cost_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calcTot();" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                               ?>')" -->
                                                            <td id="amout_itm_td<?php echo $i; ?>"><input type="text" class="form-control" readonly="true" name="amount_itm_txt<?php echo $i; ?>" id="amount_itm_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="/*calculateTotAmount_items_grid()*/" onblur="convertTo_decimalPlacess('amount_itm_txt<?php echo $i; ?>')"  ></td><!--onblur="calcRate('<?php // echo $i;                                           ?>')"-->
                                                            <td class="hide" id="class_itm_td<?php echo $i; ?>" ><select name="class_itm_se<?php echo $i; ?>" class="form-control ab" id="class_itm_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" >
                                                                    <?PHP
                                                                    foreach ($classList as $row) {
                                                                        ?>
                                                                        <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>
                                                            <td id="site_itm_td<?php echo $i; ?>" ><select name="site_itm_se<?php echo $i; ?>" class="form-control ab" id="site_itm_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" ><option>
                                                                        <?PHP
                                                                        foreach ($siteList as $row) {
                                                                            ?>
                                                                        <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>
                                                            

                                                            <td id="delete_itm_td"class="text-blue text-center">
                                                                <button type="button" id="delete_itm_" name="delete_itm_" onclick="deleteTableRow_item('<?php echo $i; ?>');calcTot();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                            </td>
                                                            <!--<td   id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>-->


                                                           </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>


                                    </div>
                                </div>
                                <!--==============================================================Item Table================================-->
                            </div>

                        </div><!-- /.box-body -->

                        <div class="box-footer" >

                            <div class="col-sm-6 btn-toolbar" >

                            </div>
                            <div class="col-sm- btn-toolbar" >

                                <button type="reset" value="reset" name="reset" class="btn btn-warning new-btn reset-form-btn pull-right "><i class="fa fa-eraser"></i> Reset</button>

                                <?php // if ($savePremision) {  ?>
                                <button type="submit" value="sv_c" name="save_close" onclick="document.getElementById('wc').target=''" class="btn btn-success new-btn saveclose-form-btn pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close</button>
                                <button type="submit"  value="sv_nw" name="save_new" onclick="document.getElementById('wc').target=''"  class="btn btn-info new-btn savenew-form-btn pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>
                                <button class="btn btn-default new-btn print-form-btn pull-right  " name="print_preview" onclick="document.getElementById('wc').target=''" id="print_preview" value="print_preview" type="submit"><i style="position: static" class="fa fa-print"></i>Save & Print</button>
                                <?php // } else {
                                ?>
                                <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                                <?php // }
                                ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <input type="hidden"  value="2" class="form-control"  name="rowCount" id="rowCount" >
                        <input type="hidden" value="2"  class="form-control"  name="rowCoun_item" id="rowCoun_item" >
                        <input type="hidden"  class="form-control"  name="txtAccountType" id="txtAccountType" >
                        <input type="hidden"  class="form-control"  name="txtuserType" id="txtuserType" >
                        <input type="hidden"  class="form-control"  name="txtPayto_vencus" id="txtPayto_vencus" >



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

                    var item_row = $('#my_data_table_3_bill tbody tr').length; // get the length of thr table
                      $('#addLines').click(function () {
                    addLineNew();
                });
                  function  addLineNew () {
                        item_row++;
                        var table = document.getElementById("my_data_table_3_bill");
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
                        cell7.id = 'userType_t' + (item_row - 1);
                        cell7.class = "text-blue text-right";
                        var cell8 = row.insertCell(7);
                        cell8.id = 'accType_t' + (item_row - 1);
                        var cell9 = row.insertCell(8);
                        cell9.id = 'accType_t' + (item_row - 1);

                        cell5.hidden = "true";




                        cell1.innerHTML = "<select name='account_se" + (item_row - 1) + "'  class='form-control-sm ' id='account_se" + (item_row - 1) + "' onfocus='setItem(" + (item_row - 1) + ")' onchange='loadVenderORcus(" + (item_row - 1) + ");'  style='width: 100%'  ><option></option><?php
                                $account = $accountCmbData['rowCount'];
                                for ($j = 0; $j < $account; $j++) {
                                    ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<input type='text' class='form-control' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 100%;text-align: right;' onblur='convertTo_decimalPlacess(\"amount_txt"+(item_row - 1)+"\");calculateTotAmount(" + (item_row - 1) + ");calcTot();'  >"; //onchange='calcRate(" + (item_row - 1) + ")'
//                        cell2.innerHTML = "<input type='text' class='form-control-sm id='amount_txt" + (item_row - 1) + "' name='amount_txt" + (item_row - 1) + "'  style='width: 150px;text-align: right;'  >";
                        cell3.innerHTML = "<input type='text' id='memo_td" + (item_row - 1) + "' name='memo_td" + (item_row - 1) + "' class='form-control' rows='1' placeholder='' style='font-size: 9;width: 100%;'  >";
                        cell4.innerHTML = "<select name='vender_cus_se" + (item_row - 1) + "' class='form-control-sm ab ' id='vender_cus_se" + (item_row - 1) + "'  style='width: 100%;height:26px;' onchange='isVenORcustomer(" + (item_row - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { if($row->blist==1){continue;} ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell5.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100%;height:26px;' > <option value=''></option><?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell6.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width: 100%;height:26px;' > <option value=''></option><?php foreach ($siteList as $row) { ?><option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?></select>";
                        cell7.innerHTML = '<td class="text-blue text-center"> <button id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow(' +(item_row - 1)+ ');calcTot();$(this).parent().closest(' + "'tr'" + ').fadeOut();" ><i class="fa fa-trash fa-lg text-blue text-right"> </i></button></td>';
                        cell8.innerHTML = "<input type='text'  id='userType_txt" + (item_row - 1) + "'  name='userType_txt" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML = "<input type='text'   class='form-control-sm' name='accType_txt" + (item_row - 1) + "' id='accType_txt" + (item_row - 1) + "' >";

                        // 2023/03/17 - Ja000750 - Budget Request Loading
                        cell9.innerHTML += "<input type='text'  id='budget_request_headerId" + (item_row - 1) + "'  name='budget_request_headerId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML += "<input type='text'  id='budget_request_serialNo" + (item_row - 1) + "'  name='budget_request_serialNo" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell9.innerHTML += "<input type='text'  id='budget_request_gridId" + (item_row - 1) + "'  name='budget_request_gridId" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";

                        cell9.hidden = true;

                       // $("#class_se" + (item_row - 1)).val($("#className").val());
                       // $("#site_se" + (item_row - 1)).val($("#site").val());
//                          cell7.innerHTML = "<input type='text' id='memo_td<?php echo $i; ?>' name='memo_td<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' onchange='isVenORcustomer("<?php echo $i; ?>")' style='font-size: 9;width: 200px;'  >";
                        $('#rowCount').val(item_row);

                        addNewSite();

                        cell7.className = 'text-blue text-center';
                        cell8.hidden =true;
                        cell9.hidden =true;
                        refreshAllSelect();
                      //  $('.select2').select2();
                    };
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

                    // var item_row = $('#my_data_table_3_item tbody tr').length; // get the length of thr table
                    //   $('#addLines').click(function () {
                    // // addLineNewItem();
                    // });
                    var row_item = $('#my_data_table_3_item tbody tr').length;// get the length of thr  ITEM table
                    $('#addLines_item').click(function () {
                        addLineNewItem();
                    });

                    function  addLineNewItem () {
                       row_item++;

                        var table = document.getElementById("my_data_table_3_item");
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
//                        var cell7 = row.insertCell(6);
//                        cell7.id = 'userType_t' + (row_item - 1);
                       cell6.hidden = "true";

                        cell1.innerHTML = "<select name='itemCode_se" + (row_item - 1) + "'  class='form-control items ' id='itemCode_se" + (row_item - 1) + "'   style='width:100%'  onchange='getDataTblOtherDetails(" + (row_item - 1) + ");' ><option></option><option value=''>Advance Search</option><?php
                                $item = $itemCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                    ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<textarea id='desc_td" + (row_item - 1) + "' name='desc_td" + (row_item - 1) + "' class='form-control' rows='1' placeholder='' style='font-size: 9'  ></textarea>";
                        cell3.innerHTML = "<input type='number' min='0.001' step='0.001'  class='form-control' name='qty_txt" + (row_item - 1) + "' id='qty_txt" + (row_item - 1) + "' style='width: 100%;text-align: right;' onchange='calculate_itemTbl_amount(" + (row_item - 1) + ")' >";
                        cell4.innerHTML = "<input type='text'  class='form-control' name='cost_txt" + (row_item - 1) + "' id='cost_txt" + (row_item - 1) + "' style='width: 100%;text-align: right;' onchange='calculate_itemTbl_amount(" + (row_item - 1) + ")'>";
                        cell5.innerHTML = "<input type='text' class='form-control' readonly='true' name='amount_itm_txt" + (row_item - 1) + "' id='amount_itm_txt" + (row_item - 1) + "' style='width: 100%;text-align: right;' onchange='calculateTotAmount(" + (row_item - 1) + ")' >"; //onchange='calcRate(" + (row_item - 1) + ")'
                        cell6.innerHTML = "<select name='class_itm_se" + (row_item - 1) + "' class='form-control ab' id='class_itm_se" + (row_item - 1) + "'  style='width: 100%' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell7.innerHTML = "<select name='site_itm_se" + (row_item - 1) + "' class='form-control ab' id='site_itm_se" + (row_item - 1) + "'  style='width: 100%' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
//                        cell8.innerHTML = "<select name='Itm_vender_cus_se" + (row_item - 1) + "' class='form-control ab' id='Itm_vender_cus_se" + (row_item - 1) + "'  style='width: 125px' onchange='isVenORcustomer(" + (row_item - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell8.innerHTML = "<td class='text-blue text-right'> <button id='delete_itm_' name='delete_itm_' type='button'onclick='deleteTableRow_item(" + (row_item - 1) + ");calcTot();' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                        cell8.className = 'text-blue text-center';
                        $('#rowCoun_item').val(row_item);
                   //      $('.select2').select2();
                        refreshAllSelect();
                    };



                    function deleteTableRow(num) {// delete the expence grid
//                        alert(num);
                        var totalamountpaid = document.getElementById('totalamountpaid').value;
                        totalamountpaid = parseFloat(totalamountpaid.replace(/[^0-9-.]/g, ''));
                        var anount = document.getElementById('amount_txt' + num).value;
                          anount = parseFloat(anount.replace(/[^0-9-.]/g, ''));
                        if (totalamountpaid > 0) {
                            if (anount > 0) {
                                var total =totalamountpaid - anount;
                                document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                            }

                        }

                        document.getElementById('account_se' + num).value = '';
                        document.getElementById('amount_txt' + num).value = '';
                        document.getElementById('memo_td' + num).value = '';
                        document.getElementById('vender_cus_se' + num).value = '';
                        document.getElementById('class_se' + num).value = '';
                        document.getElementById('site_se' + num).value = '';

                        // 2023/03/17 - Ja000750 - Budget Request Loading
                        $("#budget_request_headerId" + num).val('');
                        $("#budget_request_serialNo" + num).val('');
                        $("#budget_request_gridId" + num).val('');

                        refreshAllSelect();

//                        $('#account_td'+num).fadeOut();
//                        $('#amout_td'+num).fadeOut();
//                        $('#memo_t'+num).fadeOut();
//                        $('#vender_cus_se'+num).fadeOut();
//                        $('#class_td'+num).fadeOut();
//                        $('#delete_td'+num).fadeOut();
//                        $('#userType_t'+num).fadeOut();
//                        $('#accType_td'+num).fadeOut();

							calcTot();
                    }
                    function deleteTableRow_item(num) {// delete the expence grid
//                        alert(num);
                        var totalamountpaid = document.getElementById('totalamountpaid').value;
                        totalamountpaid = parseFloat(totalamountpaid.replace(/[^0-9-.]/g, ''));
                        var anount = document.getElementById('amount_itm_txt'+ num).value;
                          anount = parseFloat(anount.replace(/[^0-9-.]/g, ''));
                        if (totalamountpaid > 0) {
                            if (anount > 0) {
                                var total =totalamountpaid - anount;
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
                    }
                    function addNewSite() {

                        if ($("#site :selected").text() == 'Add New') {
                            document.getElementById('lblsiteDetails').innerHTML = '';
                            // $('#sitesModal').modal('show');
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
                        var tableSize = $('#my_data_table_3_bill tbody tr').length;
                        for(var z=0;z<tableSize;z++){

                            if($("#site_se"+z).val().trim()=='' && $("#account_se"+z).val().trim()!=''){
                                $("#site_se"+z).val($("#site").val());
                            }
                        }
                        var tableSize = $('#my_data_table_3_bill tbody tr').length;
                        for(var z=0;z<tableSize;z++){
                            if($("#class_se"+z).val().trim()=='' && $("#account_se"+z).val().trim()!=''){
                                $("#class_se"+z).val($("#className").val());
                            }
                        }

                        // ======================== ITEM GRID MHP (2021/09/30) Ja000097
                        var tableSize2 = $('#my_data_table_3_item tbody tr').length;
                        for(var z=0;z<tableSize2;z++){
                            // if($("#site_itm_se"+z).val().trim()=='' && $("#itemCode_se"+z).val().trim()!=''){
                            if($("#itemCode_se"+z).val().trim()!=''){
                                $("#site_itm_se"+z).val($("#site").val());
                            }
                        }
                        for(var z=0;z<tableSize2;z++){
                            // if($("#class_itm_se"+z).val().trim()=='' && $("#itemCode_se"+z).val().trim()!=''){
                            if($("#itemCode_se"+z).val().trim()!=''){
                                $("#class_itm_se"+z).val($("#className").val());
                            }
                        }
                        // ======================== ITEM GRID MHP (2021/09/30) Ja000097

                        refreshAllSelect();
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

                        var tableSize_expense = $('#my_data_table_3_bill tr').length - 1;
                        var tableSize_item = $('#my_data_table_3_item tr').length - 1;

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
                                    document.getElementById('content-error').innerHTML = '1 Please select a Vendor Name for account payable entry';
                                    document.getElementById("errorshow").style.display = "block";
                                    $('#errorshow').fadeOut(5000);
                                    validate_errors = true;
                                    return false;
                                    status = 'false';
                                }
                                if (acctype == 'payable' && objNAME == "") {
                                    document.getElementById('content-error').innerHTML = '2 Please select a Vendor Name for account payable entry';
                                    document.getElementById("errorshow").style.display = "block";
                                    $('#errorshow').fadeOut(5000);
                                    validate_errors = true;
                                    return false;
                                    status = 'false';
                                }

                                if (acctype == 'receivable' && venOrcus != 'Customer' && objNAME == "") {
                                    document.getElementById('content-error').innerHTML = '3 Please select a Customer Name for account receivable entry';
                                    document.getElementById("errorshow").style.display = "block";
                                    $('#errorshow').fadeOut(5000);
                                    validate_errors = true;
                                    return false;
                                    status = 'false';
                                }
                                if (acctype == 'receivable' && objNAME == "") {
                                    document.getElementById('content-error').innerHTML = '4 Please select a Customer Name for account receivable entry';
                                    document.getElementById("errorshow").style.display = "block";
                                    $('#errorshow').fadeOut(5000);
                                    validate_errors = true;
                                    return false;
                                    status = 'false';
                                }

                                if (status == 'true') {
                                    if (objDDl.options[objDDl.selectedIndex].value != "")
                                    {
                                        if (amount == "") {
                                            alert('Please Enter Amount.');
                                            validate_errors = true;
                                            return false;
                                            status = 'false';
                                        }

                                        status = 'true';


                                    } else {
                                        continue;
                                    }
                                }

                            }

                            console.log('status final : '+status);

                            if (status == 'true') {
                                validate_errors = false;
                                return true;
                            }else{
                                alert('Add at least one item to save');
                                return false;
                                validate_errors = true;
                            }
                        }
                    }

                    function checkEmptyFielss_OLD() {
//                        alert('etgergewrgergerg'); return false;
                        var status = 'false';
                          if(document.getElementById('totalamountpaid').value=="" || document.getElementById('totalamountpaid').value==0 ){
                                alert("Zero amount can not be saved !")
                                return false;
                            }

                        var tableSize = $('#my_data_table_3_bill tbody tr').length;
                        var item_tableSize = $('#my_data_table_3_item tbody tr').length;
                        var bankAcc = document.getElementById('bankAcc').value;
//                        alert(bankAcc);
                        var payTo = document.getElementById('payTo').value;
                        var date = document.getElementById('date').value;
                        var bill_No = document.getElementById('billNo').value;
                        if (bankAcc === "") {
//                            document.getElementById('error_').innerHTML = 'Please Enter Bank Account';
//                            if (vender == 'Select') {error_
                            alert('Please Enter Bank Account.');
                            validate_errors = true;
                            return false;
//                            }
                        } else if (payTo == "") {
                            alert('Please Select pay to.');
                            validate_errors = true;
                            return false;
                        } else if (date == "") {
                            alert('Please Enter Date.');
                            validate_errors = true;
                            return false;
                        } else {

                            for (var i = 0; i < tableSize; i++) {
                                if (document.getElementById('itemCode_se' + i) == '') {
                                    status = 'true';
                                } else {
                                    status = 'false';
                                }
                            }


                            for (var i = 0; i < tableSize; i++) {
                                var ven_cus = document.getElementById('vender_cus_se' + i);
                                var objDDl = document.getElementById('account_se' + i);
                                var amount = document.getElementById('amount_txt' + i).value;



//                                 alert(i);
//                                var objDDl = document.getElementById('account_se' + i);
//                                var site = document.getElementById('site_se' + i);
//                                var name = document.getElementById('name_se' + i);
                                var acctype=document.getElementById('accType_txt' + i).value;
                                var objNAME = document.getElementById('vender_cus_se' + i);
                                objNAME =   objNAME.options[objNAME.selectedIndex].value;
                                var venOrcus = document.getElementById('userType_txt' + i).value;


                                if(acctype=='payable' && venOrcus!='Vendor' && objNAME=="" ){

                            document.getElementById('content-error').innerHTML = 'Please select a Vendor Name for account payable entry';
                                document.getElementById("errorshow").style.display="block";
                                $('#errorshow').fadeOut(5000);

                               // alert('Debit & Credit Amount Not Balabce');
                               validate_errors = true;
                                return false;
                                status = 'false';
                                }
                                if(acctype=='payable'  && objNAME=="" ){

                            document.getElementById('content-error').innerHTML = 'Please select a Vendor Name for account payable entry';
                                document.getElementById("errorshow").style.display="block";
                                $('#errorshow').fadeOut(5000);

                               // alert('Debit & Credit Amount Not Balabce');
                               validate_errors = true;
                                return false;
                                status = 'false';
                                }

                            if(acctype=='receivable' && venOrcus!='Customer'  && objNAME=="" ){

                            document.getElementById('content-error').innerHTML = 'Please select a Customer Name for account receivable entry';
                                document.getElementById("errorshow").style.display="block";
                                $('#errorshow').fadeOut(5000);

                               // alert('Debit & Credit Amount Not Balabce');
                               validate_errors = true;
                                return false;
                                status = 'false';
                                }
                            if(acctype=='receivable'   && objNAME=="" ){

                            document.getElementById('content-error').innerHTML = 'Please select a Customer Name for account receivable entry';
                                document.getElementById("errorshow").style.display="block";
                                $('#errorshow').fadeOut(5000);

                               // alert('Debit & Credit Amount Not Balabce');
                               validate_errors = true;
                                return false;
                                status = 'false';
                                }

                                if (status == 'true') {



                                    if (objDDl.options[objDDl.selectedIndex].value != "")
                                    {
                                        if (amount == "") {
                                            alert('Please Enter Amount.');
                                            validate_errors = true;
                                            return false;
                                            status = 'false';
                                        }
//                                    if (ven_cus.options[ven_cus.selectedIndex].value === "") {
////                                        if (ven_cus.options[ven_cus.selectedIndex].value ==='Select') {
//                                        alert('Please Select Vender / Customer');
//                                        return false;
//                                        status = 'false';
////                                        }
//                                    }
//                                    else {
                                        status = 'true';
//                                    }


                                    } else {
                                        continue;
                                    }
                                }//
                            }
                            if (status == 'true') {
//                                alert('insert data');
                                validate_errors = false;
                                return true;
                            } else {
                                alert('Add at least one item to save');
                                validate_errors = true;
                                return false;
                            }
                        }
                    }

                    function loadVenderORcus(no) {

                        console.log('hit1');
                        var tableSize = $('#my_data_table_3_bill tbody tr').length;
                        if(no==tableSize-1){
                            addLineNew();
                        }
//                        document.getElementById('amount_txt' + no).value = '';
                        var main_memo =$("#memo").val();

                        var total = document.getElementById('totalamountpaid').value;
                        total = parseFloat(total.replace(/[^0-9-.]/g, ''));
                        var amount = document.getElementById('amount_txt' + no).value;
                        amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));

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
                                    "accountName": cmbAccSelectVal,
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
//                                    alert(str);
                                    document.getElementById('vender_cus_se' + no).innerHTML = str;
                                    cheakAccountType(no);
                                    calcTot();
                                    refreshAllSelect();
                                    setClassSite();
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
                            setClassSite();
                        }

                    }


                    function cheakAccountType(no) {
//                    alert(no);
                        var foundNo = 0;
                        var changeText = '';
                        var opposit = '';
                        var tblLength = $('#my_data_table_3_bill tbody tr').length; // get the length of thr table

                        var changedAccType = document.getElementById('accType_txt' + no).value;
                        if (changedAccType === 'payable' || changedAccType === 'receivable') {
                            if (changedAccType === 'payable') {
                                opposit = 'receivable';
                            } else {
                                opposit = 'payable';
                            }

                            foundNo = no;
                            foundText = document.getElementById('accType_txt' + no).value;
                            for (var i = 0; i < tblLength; i++) {
                                changeText = document.getElementById('accType_txt' + i).value;
                                if (foundNo == i) {
                                    continue;
                                } else {
                                    if (changeText === opposit || changedAccType===changeText) {
                                  /*      alert(changedAccType);
                                        alert(changeText);
                                        alert(i);
                                        alert(foundNo);*/

//                                $('#formError').modal('toggle');content-error.
//                                document.getElementById('erromsg').innerHTML = 'You cannot use more than one A/P or A/R account in the same transaction';
//                                alert('can not select borth recivable after payable');

                                        document.getElementById('content-error').innerHTML = 'Cannot use more than one A/P or A/R account in same transaction';
                                        document.getElementById("errorshow").style.display="block";
                                        $('#errorshow').fadeOut(5000);


                                        document.getElementById('account_se' + no).value = '';
                                        document.getElementById('accType_txt' + no).value = '';

                                        calcTot();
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
                    function calculateTotAmount(no) {

//                        alert(no);
                        var totalamountpaid = document.getElementById('totalamountpaid').value;
                        totalamountpaid =(totalamountpaid.replace(/[^0-9-.]/g, ''));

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

                    }


                    function calcTot(){

                        var totalamount=0;
                        var tableSize = $('.my_data_table_3_item tbody tr').length;
//                         console.log(tableSize);
                        for (var i = 0; i < tableSize; i++) {
//                            var item = $("#account_se" + i + " :selected").text()
                            var itemcost=document.getElementById('cost_txt' + i).value;
                            itemcost = parseFloat(itemcost.replace(/[^0-9-.]/g, ''));
//                            console.log(itemcost);
                            var itemqty=document.getElementById('qty_txt' + i).value;
                            itemqty = parseFloat(itemqty.replace(/[^0-9-.]/g, ''));
//                            console.log(itemqty);

                            document.getElementById('amount_itm_txt' + i).value=accounting.formatNumber(itemqty*itemcost, 2, ",");
                            var item = document.getElementById('itemCode_se' + i).value;
//                            var account = document.getElementById('account_se' +i).value;
                            var totAmout = document.getElementById('amount_itm_txt' + i).value;

                            totAmout = parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                            if(isNaN(totAmout)){totAmout=0;}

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

                        var tableSize = $('.my_data_table tbody tr').length;

                        for (var i = 0; i < tableSize; i++) {
//                            var item = $("#account_se" + i + " :selected").text()
                            var itemcost=document.getElementById('amount_txt' + i).value;
                            itemcost = parseFloat(itemcost.replace(/[^0-9-.]/g, ''));

//                            var itemqty=document.getElementById('qty_txt' + i).value;
//                            itemqty = parseFloat(itemqty.replace(/[^0-9-.]/g, ''));

//                             document.getElementById('amount_itm_txt' + i).value=accounting.formatNumber(itemqty*itemcost, 2, ",");
                            var item = document.getElementById('account_se' + i).value;
//                            var account = document.getElementById('account_se' +i).value;
                            var totAmout = itemcost;
//                            totAmout = parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                            if(isNaN(totAmout)){totAmout=0;}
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

                        document.getElementById('totalamountpaid').value = accounting.formatNumber(totalamount, 2, ",");
                        numToWords();

                    }
                    function isVenORcustomer(no) {// this function in data table user select vender/customer combobox get is selected one is vender or customer
//                        alert('call');
                        var userType = $('#vender_cus_se' + no).find(':selected').attr('data-type');//--attr('data-type')-- 'data-type' is I add the new attribute for vender_cus_se combobox
                        document.getElementById('userType_txt' + no).value = userType;                                                                 //data-type=""  in vender_cus_se combobox

                    }

                    function calculateTotAmount_items_grid() {
//                        total = document.getElementById('totalamountpaid').value;
//                        total =parseFloat(total.replace(/[^0-9-.]/g, ''));
//                        var account
                        var tableSize = $('#my_data_table_3_item tbody tr').length;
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
                        var tableSize = $('#my_data_table_3_item tbody tr').length;
                        if(no==tableSize-1){
                            addLineNewItem();
                        }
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
										calcTot();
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
                        setClassSite();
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
                        totalamountpaid =parseFloat(totalamountpaid.replace(/[^0-9-.]/g, ''));

                         var txt_amount = document.getElementById('amount_itm_txt' + no).value;
                        txt_amount =parseFloat(txt_amount.replace(/[^0-9-.]/g, ''));
                        totalamountpaid =totalamountpaid - txt_amount;


//                        alert('sdf');
                        var qty = document.getElementById('qty_txt' + no).value;
                        var cost = document.getElementById('cost_txt' + no).value;
                        cost = parseFloat(cost.replace(/[^0-9-.]/g, ''));
                        var amount = qty * cost;

                         totalamountpaid = parseFloat( totalamountpaid + amount);
//                         alert(totalamountpaid);
                        document.getElementById('totalamountpaid').value = accounting.formatNumber(totalamountpaid, 2, ",");
                        document.getElementById('amount_itm_txt' + no).value = accounting.formatNumber(amount, 2, ",");
                        ;
                    }



	function validateSerial(){
		var qty =	document.getElementById("sRowCount").value;


		for(z=0;z<qty;z++){
		val = document.getElementById('serialFormat'+z).value;
		for(i=0;i<qty;i++){

				if(document.getElementById('serialFormat'+i).value==val && document.getElementById('serialFormat'+i).value!="" && i!=z){
					document.getElementById('serialFormat'+i).value="";
					 $("#errorModal2").modal("show");
              document.getElementById("errormodal2").innerHTML     ="You have already used this Numbers. Numbers cannot be duplicated.";

					return true;
				}



		}



		}


	}

	function addSerialNumber(id){

		var qty = document.getElementById("qty_txt"+id).value;
		document.getElementById("sRowCount").value=qty;
		document.getElementById("sId").value=id;
		document.getElementById("serialnumbers").innerHTML="";
		for(i=0;i<qty;i++){
			document.getElementById("serialnumbers").innerHTML+='<input onchange="validateSerial();" type="text" class="form-control col-sm-10" name="serialFormat" id="serialFormat'+i+'" /> ';
		}

		$("#serialNumber").modal("show");
	}

	function setSerialNumber(){
		var val	=	document.getElementById("serialNumberVal").value;

		val		=	val.replace("`","");

		var qty =	document.getElementById("sRowCount").value;
		for(i=0;i<qty;i++){
			if(document.getElementById('serialFormat'+i)){
				if(document.getElementById('serialFormat'+i).value==val){

					 $("#errorModal2").modal("show");
              document.getElementById("errormodal2").innerHTML     ="You have already used this Numbers. Numbers cannot be duplicated.";

					return true;
				}

			}

		}

		for(i=0;i<qty;i++){
			if(document.getElementById('serialFormat'+i)){
				if(document.getElementById('serialFormat'+i).value==""){

					document.getElementById('serialFormat'+i).value=val;
					return true;
				}

			}

		}


	}

	function generateSerialNumber(){
		var sIndex = parseInt(document.getElementById("starting_index").value);
		var val	=	document.getElementById("serialNumberVal").value;

		val		=	val.replace("`","");
		var qty =	document.getElementById("sRowCount").value;

		if(isNaN(sIndex)){sIndex=0;}

			for(i=0;i<qty;i++){

					document.getElementById('serialFormat'+i).value=val+sIndex;
					sIndex++;

		}

	}

	function completeSerialNumber(){
		var sIndex = parseInt(document.getElementById("starting_index").value);
		var val	=	document.getElementById("serialNumberVal").value;

		val		=	val.replace("`","");
		var qty =	document.getElementById("sRowCount").value;

		for(i=0;i<qty;i++){
			if(document.getElementById('serialFormat'+i)){
				if(document.getElementById('serialFormat'+i).value==""){

					 $("#errorModal2").modal("show");
					document.getElementById("errormodal2").innerHTML     ="Please provide serial number for all fields.";

					return true;
				}

			}

		}

		var outputserial = "";

		for(i=0;i<qty;i++){
			if(document.getElementById('serialFormat'+i)){
				if(document.getElementById('serialFormat'+i).value!=""){
					var val2=document.getElementById('serialFormat'+i).value;
					val2 = val2.replace("`","");
					outputserial+= val2+"`";
				}

			}

		}

		var nowselect = document.getElementById("sId").value;
		var batchnum = document.getElementById("batchNumber").value;
		var serialExpiry = document.getElementById("serialNumberExpiry").value;

		document.getElementById('nserialnumbers'+nowselect).value = outputserial;
		document.getElementById('serialbatch'+nowselect).value = batchnum;
		document.getElementById('serialexpiry'+nowselect).value = serialExpiry;
		document.getElementById('qty_txt' + nowselect).readOnly = true;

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

				<button type="button" class="btn bg-teal col-sm-12" onclick="completeSerialNumber();"  data-dismiss="modal" ><i class="fa fa-plus" aria-hidden="true"></i> Add</button><br/><br/>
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






<?php
//BY NUSHKY LOAD PO TO GRN
?>
<script>
$('#c_date').click(function () {

   if ($('#c_date').is(':checked')){

       $('#chqueDate').removeAttr('disabled');
//       alert('hi');
   }else{
       $('#chqueDate').attr('disabled','disabled');
   }

});


function validateCheqNo(user) {

    if (user !== '') {

        $.ajax({
            url: '<?php echo base_url("Bank_con/validateChequeNo"); ?>',
            type: 'POST',
            data: {
                "chqno": user,
            },
            success: function (data) {
                if(data>0){
                document.getElementById("chequNo").value    =   "";
                alert("This cheque no already used");
                }
            }
        });

    }
}


function getVenData(user) {
    if (user !== '') {

        $.ajax({
            url: '<?php echo base_url("Purches_requsisition_control/getVenData"); ?>',
            type: 'POST',
            data: {
                "user": user,
            },
            success: function (data) {
                var json_value = JSON.parse(data);
                if(json_value[0]['printOnCheck']!=null){
                    document.getElementById('PrintNameLabel').innerHTML = json_value[0]['printOnCheck'];
                    document.getElementById('PrintName').value = json_value[0]['printOnCheck'];// document.getelementbyN
                }else{
                    document.getElementById('PrintNameLabel').innerHTML = '';

                    document.getElementById('PrintName').value = '';// document.getelementbyN
                }

            }
        });

    }
}

function checkCHNo(evt){
    var e = evt || window.event;
    var key = e.keyCode || e.which;
    var checkNo =$('#chequNo').val().length;

    if(checkNo > 6){
        alert('Cheque Number Should be Less than 7 Numbers..');
        e.returnValue = false;
        if (e.preventDefault) e.preventDefault();
    }

};

function getSerialNew(val){
    return;
    $.ajax({
        url: '<?php echo base_url("Write_cheques_controll/generateSerial"); ?>',
        type: 'POST',
        data: {
            "bankAcc": val,
        },
        success: function (data) {
            var json_value = JSON.parse(data);

            if(json_value[0]['startIndex']=='' || json_value[0]['startIndex']==null){

                $("#errorModal2").modal("show");
                document.getElementById("errormodal2").innerHTML     ="This account does not have a account code please update the account from chart of accounts master table to generate the serial number.<br/><br/><a href='<?php echo base_url();?>/Chatof_account_controll/selectUpdate/"+json_value[0]['accid']+"' target='_blank'><button class='btn btn-primary' type='button'>Open Account</button>";

            }

            document.getElementById("serialNo").value	=	json_value[0]['startIndex']+"-"+json_value[0]['max_id'];
            document.getElementById("chequNo").value	=	json_value['nextchqno'];
        }
    });
}

$("#bankAcc").on('change',function(){

    var accNameTxt  =   $("#bankAcc").val();

    $.ajax({
        url: '<?php echo base_url("Write_cheques_controll/getNextSerial"); ?>',
        type: 'POST',
        data: {
            "bankAcc": accNameTxt,
        },
        success: function (data) {
            var json_value = JSON.parse(data);
            document.getElementById("chequNo").value	=	json_value['nextchqno'];
        }
    });
});

function loadShimentNos(value) {
    if (value != '') {
        /*Develop by Dinesh Lakmal
         * 2017-04-05*/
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
                    str += "<option value='" + json_value[i].id + "'>" + json_value[i].shipment_no + "</option> ";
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

function isPayToVenORcus(no) {
    // this function in data table user select vender/customer combobox get is selected one is vender or customer
    var userType = $('#payTo').find(':selected').attr('data-type');//--attr('data-type')-- 'data-type' is I add the new attribute for vender_cus_se combobox
    document.getElementById('txtPayto_vencus').value = userType; //data-type=""  in vender_cus_se combobox

}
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



<!-- // =========================================== 2023/03/17 - Ja000750 - Budget Request Loading =============================================== // -->

<style>

    #BudgetRequestLoadingTable_length{
        margin-left: 18px;
    }

    #BudgetRequestLoadingTable_filter{
        margin-right: 63px;
    }

    #BudgetRequestLoadingTable_info{
        margin-left: 18px;
    }

    #BudgetRequestLoadingTable_paginate{
        margin-right: 18px;
    }

</style>

<script>

    function loadForm(typ) {
        if(typ=="Budget Request"){
            loadBudgetRequestForm();
        }
      }

    var BudgetRequestLoadingTable;
    window.onload = function() {

        BudgetRequestLoadingTable = $("#BudgetRequestLoadingTable").dataTable();

    }

    function loadBudgetRequestForm(){

        const vendorName = document.getElementById("payTo").value;

        if(vendorName!=""){
            $.ajax({
                url: "<?php echo base_url(); ?>Budget_request/loadBudgetRequestForm",
                sync: false,
                type: 'POST',
                data: {
                    'formName' : 'WC',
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
                'formName' : 'WC',
                'headerId' : headerId
            },
            success: function (data) {

                if(data){

                    var json_value      =   JSON.parse(data);

                    var tableSize = $('#my_data_table_3_bill tbody tr').length;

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
                            $("#userType_txt" + i).val('Vendor');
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
                            $("#userType_txt" + i).val('Vendor');
                            $("#budget_request_headerId" + i).val(budget_request_headerId);
                            $("#budget_request_serialNo" + i).val(budget_request_serialNo);
                            $("#budget_request_gridId" + i).val(budget_request_gridId);
                            $('.selectize').select2();

                        }

                        calculateTotAmount(i);

                    }


                    refreshAllSelect();


                }
            },
            complete: function(){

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

<!-- // =========================================== 2023/03/17 - Ja000750 - Budget Request Loading =============================================== // -->


