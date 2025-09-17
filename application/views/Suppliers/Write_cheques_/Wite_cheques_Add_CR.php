<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-map-marker fa-fw"></i>
            Write Cheques
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box-">
            <!--            <div  class="alert alert-warning">
                            <strong id="error_" >Error!</strong> Indicates a dangerous or potentially negative action.
                        </div>-->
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
            <div class="box-body well">
                <!--***********************Start creating your amazing application!**********************-->
                <div class="box box-primary col-sm-10">
                    <!--                    <div class="box-header with-border">
                                            <h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>
                                        </div> /.box-header -->
                    <!-- form start -->
                    <form class="form-horizontal" action="<?php echo base_url('Bank_con/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss()" onkeypress="return event.keyCode != 13;">
                        <input type="hidden" class="form-control" name="id_areaList" id="id_areaList" >
                        <input type="hidden" value="<?php echo $serialNo[0]->max_id + 1 ?> " name="serial_no1" id="serial_no1" >

                        <input type="hidden" value="<?php echo $paybillserial; ?>" name="paybillserial" id="paybillserial" >
                        <input type="hidden" value="<?php echo $depositeserial; ?>" name="depositeserial" id="depositeserial" >
                        <input type="hidden" value="<?php echo "RC"; ?>" name="return_cheque" id="return_cheque" >
                        <?php echo form_error('id_areaList', '<div class="help-block validation_errors" style="color:red;"> ', '</div>'); ?>
                        <div class="box-body ">
                            <div class="col-sm-12" >
                                <div class="col-sm-4" >
                                    <div class="form-group ">
                                        <label for="bankAcc" class="col-sm-4 control-label">Bank Acc<span style="color:red;" >*</span> </label>
                                        <div class="col-sm-8  ">
                                            <select name="bankAcc"  id="bankAcc" class="form-control " required="" >
                                                    <option value="<?php echo $bank; ?>"><?php echo $bank; ?></option>    
                                                <?php
                                                $Bankaccounts = $bankAcc['rowCount'];
                                                for ($j = 0; $j < $Bankaccounts; $j++) {
                                                    ?>
                                                    <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"><?php echo $bankAcc[$j]['text']; ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                            <?php echo form_error('APacc'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label for="payTo" class="col-sm-4 control-label">Pay TO&nbsp;<span style="color:red;" >*</span> </label>
                                        <div class="col-sm-8  ">
                                            <select name="payTo"  id="payTo" class="form-control " required="" onchange="isPayToVenORcus()" >
                                                 <option value=""></option>
                                                <!--<option>Add New</option> -->
                                                <?php
                                                foreach ($ven_cusList as $venders) {
                                                    ?>
                                                    <option  data-type="<?php echo $venders->Type; ?>"  <?php if($venders->ven_cus==$accname){echo "selected";}; ?> value="<?php echo $venders->ven_cus; ?>"><?php echo $venders->ven_cus; ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                            <?php echo form_error('payTo'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="totalamountpaid" class="col-sm-4 control-label">Total&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" value="<?php echo $amount;?>" readonly="" style="text-align: right" name="totalamountpaid" id="totalamountpaid"  onchange="numToWords()">
                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i></div>-->
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');       ?>
                                            <?php echo form_error('totalamountpaid'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="serialNo" class="col-sm-4 control-label">Serial No&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" readonly="" name="serialNo" id="serialNo" placeholder="serial No" value="<?php
                                            echo $serialNo;
                                            //$num = $serialNo[0]->max_id + 1;
                                            //$se = str_pad((int) $num, 4, "0", STR_PAD_LEFT);
                                           // echo $se;
                                            ?>" style="font-weight: bold">
                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');         ?>
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label for="site" class="col-sm-4 control-label">Site&nbsp;   <font color="red"><?php if($this->siteValidate==1){echo "*";}?></font></label>
                                        <div class="col-sm-8  ">
                                            <select name="site"  id="site" class="form-control " onchange="addNewSite()"  <?php if($this->siteValidate==1){echo " required";}?>>
                                                <option></option>    
                                                <option>Add New</option> 
                                                <?php
                                                foreach ($siteList as $list) {
                                                    ?>
                                                    <option  value="<?php echo $list->siteName; ?>"><?php echo $list->siteName; ?></option>
                                                    <?php
                                                }
//                                                
                                                ?>
                                            </select>
                                            <?php echo form_error('site'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label for="pd_cheque" class="col-sm-4 control-label">PD Cheque&nbsp;  </label>
                                        <div class="col-sm-8  ">
                                            <input id="pd_cheque" value="chk" name="pd_cheque" type="checkbox" class="checkbox  " />
                                            <?php echo form_error('pd_cheque'); ?>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group ">
                                        <label for="billNo" class="col-sm-4 control-label text-left" >Voucher No&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="billNo" id="billNo" placeholder="bill No">
                                            <!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
                                            <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');          ?>
                                            <?php echo form_error('billNo'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group  ">
                                        <label for="date" class="col-sm-4 control-label">Date &nbsp;<span style="color:red;" >*</span></label>
                                        <div class="col-sm-8 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="date" id="date" required="" value="<?php echo date('Y-m-d'); ?>" placeholder="">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                            </div>
                                            <?php echo form_error('date'); ?>                               
                                        </div> 
                                    </div> 
                                    <div class="form-group ">
                                        <label for="chequNo" class="col-sm-4 control-label">Cheque No&nbsp;  </label>
                                        <div class="col-sm-8  ">
                                            <input type="text" class="form-control" name="chequNo" id="chequNo" placeholder="chequ no" value="<?php echo $checkno;?>">
                                            <?php echo form_error('rep'); ?>
                                        </div>
                                    </div>





                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="col-sm-8">
                                    <div class="form-group">
                                        <label for="Amount" class="col-sm-2 control-label">Amount&nbsp;</label>
                                        <div class="col-sm-10">
                                            <!--<input type="text" class="form-control" name="Amount" id="Amount" placeholder="amount">-->
                                            <label  id="words" class=" control-label" style="font-family: cursive"> &nbsp;</label>
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="memo" class="col-sm-2 control-label">Memo</label>
                                        <div class="col-sm-10">
                                            <?php echo form_error('memo'); ?>
                                            <input type="text" class="form-control" name="memo" id="memo" placeholder="memo">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group  ">
                                        <label for="chqueDate" class="col-sm-4 control-label">Cheque Date&nbsp;</label>
                                        <div class="col-sm-8 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd" value="<?php echo date('Y-m-d'); ?>" name="chqueDate" id="chqueDate" placeholder="">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                            </div>
                                            <?php echo form_error('chqueDate'); ?>                               
                                        </div> 
                                    </div>
                                    <!--                                    <div class="form-group">
                                                                            <label for="currency" class="col-sm-4 control-label">Currency&nbsp;</label>
                                                                            <div class="col-sm-8">
                                                                                <input type="text" class="form-control" name="currency" id="currency" placeholder="currency">
                                                                                <div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>
                                    <?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');           ?>
                                    <?php echo form_error('currency'); ?>
                                                                            </div>
                                                                        </div>-->
                                    <div class="form-group">
                                        <label for="currency_md_txt" class="col-sm-4 control-label">Currency &nbsp;</label>
                                        <div class="col-sm-8">                                                
                                            <select name="currency_md_txt"  id="currency_md_txt" class="form-control" onchange="addCurrency()">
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
                            <div class="box-body tab-content">
                                <div id="Expenses" class="tab-pane fade in active">
                                    <div class=" panel panel-body well ">                       
                                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                                        <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                                            <table id="my_data_table_3_bill" name="my_data_table_3_bill" class="my_data_table table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;" class="form-group-sm">
                                                    <tr>
                                                        <th >Account</th>
                                                        <th>Amount</th>
                                                        <th>Memo</th>
                                                        <th>Vender/Customer</th>
                                                        <th> Class</th>   
                                                        <th></th>   
                                                        <th hidden >userType</th>
                                                        <th hidden>Acc typ</th>
                                                        <!--<th>Action </th>-->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $account = $accountCmbData['rowCount'];
                                                    for ($i = 0; $i < 1; $i++) {
                                                        ?>
                                                        <tr>
                                                            <td id="account_td<?php echo $i; ?>" ><select name="account_se<?php echo $i; ?>" class="form-control-sm " id="account_se<?php echo $i; ?>"  style="width: 125px" onchange="loadVenderORcus('<?php echo $i; ?>')" > 
<!--                                                                   <option value="--><?php //echo $bank; ?><!--">--><?php //echo $accname; ?><!--</option>-->

                                                                    <?php for ($j = 0; $j < $account; $j++) { ?>

                                                                        <option value="<?php echo $accountCmbData[$j]['value']; ?>" <?php if($accfrom == $accountCmbData[$j]['value']){ echo 'selected';}?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                                                    <?PHP } ?>

                                                                    <!--                                                                    <option></option>-->

                                                                </select></td>
                                                            <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 150px;text-align: right;"  onchange="/*calculateTotAmount('<?php // echo $i; ?>')*/" onblur="convertTo_decimalPlacess('amount_txt<?php echo $i; ?>');calculateTotAmount('<?php echo $i; ?>');calcTot();"  value="<?php echo $amount; ?>" ></td><!-- onchange="calcRate('<?php // echo $i;                                             ?>')"  -->
                                                            <td id="memo_t<?php echo $i; ?>"><input type="text" value="<?php echo $memo2; ?>"  id="memo_td<?php echo $i; ?>" name="memo_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 200px;"  > </td>
                                                            <td id="vender_td<?php echo $i; ?>" ><select name="vender_cus_se<?php echo $i; ?>" class="form-control-sm ab" id="vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 125px" > 
                                                                    <option  data-type="<?PHP //echo $acctype2; ?>" value="<?php //echo $accname; ?>"><?php //echo $accname; ?></option>
                                                                    <?PHP
                                                                    foreach ($ven_cusList as $row) {
                                                                        ?>
                                                                        <option data-type="<?PHP echo $row->Type ?>" <?PHP if($row->ven_cus==$accname){echo "selected";} ?> value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>
                                                            <td id="class_td<?php echo $i; ?>" ><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100px" > 
                                                                    <?PHP
                                                                    foreach ($classList as $row) {
                                                                        ?>
                                                                        <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>

                                                            <td id="delete_td" class="text-blue text-right">
                                                                <button id="btn_delete" name="btn_delete" type="button" onclick="deleteTableRow('<?php echo $i; ?>');calcTot();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                            </td>
                                                            <td  hidden id="userType_t<?php echo $i; ?>"><input type="text" value="<?php echo $venData[0]->Type;?>" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>
                                                            <td hidden id="accType_td<?php echo $i; ?>"> <input type="text"  value="<?php if($accData[0]->accountType=="Account Payable"){ echo "payable";} if($accData[0]->accountType=="Account Receivable"){ echo "receivable";};?>" class="form-control-sm" name="accType_txt<?php echo $i; ?>" id="accType_txt<?php echo $i; ?>" ></td>


                                                        </tr>  
                                                        <?php
                                                    }
                                                    ?> 
                                                </tbody>

                                            </table>
                                        </div>
                                        <br><br>  <br><br>
                                        <div >

                                        </div>
                                        <div class="col-sm-12 row">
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
                                            <div class="col-sm-2">
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                    <button type="button" hidden value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right hidden"><i class="fa fa-eraser"></i> Add Lines</button>
                                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->

                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!--==============================================================Item Table================================-->
                                <div id="items" class="tab-pane fade in ">
                                    <div class=" panel panel-body well ">                       
                                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                                        <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">                        
                                            <table id="my_data_table_3_item" name="my_data_table_3_item" class="my_data_table_3_item table table-bordered table-striped table-hover table-responsive ">

                                                <thead style="background-color: white;" class="form-group-sm">
                                                    <tr>
                                                        <th >Item</th>
                                                        <th>Description</th>
                                                        <th>Qty</th>
                                                        <th>Cost</th>
                                                        <th>Amount</th>
                                                        <th> Class</th>   
                                                        <th> Site</th>   
                                                        <!--<th>Vender/Customer</th>-->
                                                        <th></th>   
														<th style="<?php if($this->serialKeyTracking[0]->value==0){echo 'display:none;';} ?>" >S/No</th>   
                                        <th hidden=""></th> 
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
                                                            <td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php echo $i; ?>"  style="width: 125px" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"><!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                               ?>');"-->
                                            <!--<td id="itemCode_td<?php // echo $i;                               ?>" ><select name="itemCode_se<?php // echo $i;                               ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                               ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                               ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                               ?>');">  onchange="getDataTblOtherDetails-->
                                                                    <option></option>

                                                                    <?php for ($j = 0; $j < $item; $j++) { ?>
                                                                        <option value="<?php echo $itemCmbData[$j]['value']; ?>"><?php echo $itemCmbData[$j]['text']; ?></option>
                                                                    <?PHP } ?> 


                                                                </select></td>
                                                            <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9"  ></textarea>  </td>
                                                            <td id="qty_td<?php echo $i; ?>"> <input type="number" min="1" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width: 65px;text-align: right;" onchange="calcTot();"></td><!--onblur="calcAmount('<?php echo $i; ?>')" calculations(no) -->
                                                            <td id="cost_td<?php echo $i; ?>"><input type="text" min="0"  class="form-control-sm" name="cost_txt<?php echo $i; ?>" id="cost_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onchange="calcTot();" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                               ?>')" -->
                                                            <td id="amout_itm_td<?php echo $i; ?>"><input type="text" class="form-control-sm" readonly="true" name="amount_itm_txt<?php echo $i; ?>" id="amount_itm_txt<?php echo $i; ?>" style="width: 150px;text-align: right;" onchange="/*calculateTotAmount_items_grid()*/" onblur="convertTo_decimalPlacess('amount_itm_txt<?php echo $i; ?>')"  ></td><!--onblur="calcRate('<?php // echo $i;                                           ?>')"-->
                                                            <td id="class_itm_td<?php echo $i; ?>" ><select name="class_itm_se<?php echo $i; ?>" class="form-control-sm ab" id="class_itm_se<?php echo $i; ?>"  style="width: 100px" > 
                                                                    <?PHP
                                                                    foreach ($classList as $row) {
                                                                        ?>
                                                                        <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>
                                                            <td id="site_itm_td<?php echo $i; ?>" ><select name="site_itm_se<?php echo $i; ?>" class="form-control-sm ab" id="site_itm_se<?php echo $i; ?>"  style="width: 100px" ><option>
                                                                        <?PHP
                                                                        foreach ($siteList as $row) {
                                                                            ?>
                                                                        <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                                        <?PHP
                                                                    }
                                                                    ?>
                                                                </select></td>
    <!--                                                            <td id="Itm_vender_cus_td<?php echo $i; ?>" ><select name="Itm_vender_cus_se<?php echo $i; ?>" class="form-control-sm ab" id="Itm_vender_cus_se<?php echo $i; ?>" onchange="isVenORcustomer('<?php echo $i; ?>')"  style="width: 125px" > 
                                                                    <option></option>    
                                                            <?PHP
//                                                            foreach ($ven_cusList as $row) {
                                                            ?>
                                                                                    <option data-type=""  value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                            <?PHP
//                                                            }
                                                            ?>
                                                                </select></td>-->

                                                            <td id="delete_itm_td"class="text-blue text-right">
                                                                <button type="button" id="delete_itm_" name="delete_itm_" onclick="deleteTableRow_item('<?php echo $i; ?>');calcTot();" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                                            </td>
                                                            <!--<td   id="userType_t<?php echo $i; ?>"><input type="text" id="userType_txt<?php echo $i; ?>" name="userType_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 70px;"  > </td>-->

																
											<td class="text-blue text-right" style="<?php if($this->serialKeyTracking[0]->value==0){echo 'display:none;';} ?>" >
                                               <center> <button type="button" onclick="addSerialNumber('<?php echo $i; ?>')" class="btn btn-primary"><i class="fa fa-plus fa-small" > </i></button><!--Row Delete button -->
                                            </center>
											</td> 

                                            <td hidden="" id="serialnumbers_td<?php echo $i; ?>">
											
											<input hidden="" type="text" class="form-control-sm" name="nserialnumbers<?php echo $i; ?>" id="nserialnumbers<?php echo $i; ?>" style="width: 75px;text-align: right;">
											<input hidden="" type="text" class="form-control-sm" name="serialexpiry<?php echo $i; ?>" id="serialexpiry<?php echo $i; ?>" style="width: 75px;text-align: right;">
											<input hidden="" type="text" class="form-control-sm" name="serialbatch<?php echo $i; ?>" id="serialbatch<?php echo $i; ?>" style="width: 75px;text-align: right;">
											
											</td>
                                                        </tr>  
                                                        <?php
                                                    }
                                                    ?> 
                                                </tbody>
                                            </table>
                                        </div>
                                        <br><br>  <br><br>
                                        <div >

                                        </div>
                                        <div class="col-sm-12 row">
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
                                            <div class="col-sm-2">
                                                <div class="form-group-sm col-sm-12">
                                                    <label for="addLines_item" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                    <button type="button" value="addLines_item" id="addLines_item" name="addLines_item" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->

                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!--==============================================================Item Table================================-->
                            </div>

                            <div class="col-sm-12">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="exRate" class="col-sm-4 control-label">Exchange Rate&nbsp;</label>
                                        <div class="col-sm-8">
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
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4"></div>

                            </div>        

                        </div><!-- /.box-body -->
                        <!--                        <div class="box-footer" >
                                                    <div class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">
                                                        <div class="col-sm-8 btn-toolbar  " >  
                                                            <button type="submit" value="remove" name="remove" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                                                            <button type="submit" value="submit" name="submit" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Save.</button>
                        
                                                        </div>
                                                    </div>
                                                </div>-->
                        <div class="box-footer" >

                            <div class="col-sm-6 btn-toolbar" ></div>
                            <div class="col-sm-6 btn-toolbar" >
                                <br>
                                <!--<hr>-->
                                <!--<div class="col-sm-6 btn-toolbar"></div>-->                      
                                <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                                <?php // if ($savePremision) {  ?>
                                <button type="submit" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Save & Print</button>
                                <button type="submit" value="sv_c" name="save_close" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close</button>
                                <button type="submit"  value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>
                                <?php // } else {
                                ?>
                                <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                                <?php // }
                                ?>
                                <!--</div>-->
                            </div>
                        </div>
        <!--                        <input type="text" value="<?php // echo $serialNo[0]->max_id + 1                            ?>"  name="serial_no " id="serial_no" >   -->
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
                        isPayToVenORcus();

                        //isVenORcustomer



						numToWords();
                        $('#txtAccountType').hide();
                        $('#txtuserType').hide();
                        var tblLength = $('#my_data_table_3_bill tbody tr').length;

                        for (var i = 0; i < tblLength; i++) {

                            isVenORcustomer(i);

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

                    var item_row = $('#my_data_table_3_bill tbody tr').length; // get the length of thr table
                    $('#addLines').click(function () {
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
                        cell6.class = "text-blue text-right";
                        var cell7 = row.insertCell(6);
                        cell7.id = 'userType_t' + (item_row - 1);
                        var cell8 = row.insertCell(7);
                        cell8.id = 'accType_t' + (item_row - 1);
//                        cell7.hidden = "false";

						
						 var cell9= row.insertCell(8);
					<?php if($this->serialKeyTracking[0]->value==0){?>
					
					cell9.hidden=true;
					
					<?php } ?>
                    var cell10 = row.insertCell(9); 
					
                        cell1.innerHTML = "<select name='account_se" + (item_row - 1) + "'  class='form-control-sm items' id='account_se" + (item_row - 1) + "' onfocus='setItem(" + (item_row - 1) + ")' onchange='loadVenderORcus(" + (item_row - 1) + ")'  style='width: 125px'  ><option></option><?php
                                $account = $accountCmbData['rowCount'];
                                for ($j = 0; $j < $account; $j++) {
                                    ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 150px;text-align: right;' onblur='convertTo_decimalPlacess(\"amount_txt"+(item_row - 1)+"\");calculateTotAmount(" + (item_row - 1) + ");calcTot();'  >"; //onchange='calcRate(" + (item_row - 1) + ")'
//                        cell2.innerHTML = "<input type='text' class='form-control-sm id='amount_txt" + (item_row - 1) + "' name='amount_txt" + (item_row - 1) + "'  style='width: 150px;text-align: right;'  >";
                        cell3.innerHTML = "<input type='text' id='memo_td" + (item_row - 1) + "' name='memo_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 200px;'  >";
                        cell4.innerHTML = "<select name='vender_cus_se" + (item_row - 1) + "' class='form-control-sm ab' id='vender_cus_se" + (item_row - 1) + "'  style='width: 125px' onchange='isVenORcustomer(" + (item_row - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell5.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100px' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell6.innerHTML = "<td class='text-blue text-right'> <button id='btn_delete' name='btn_delete' type='button'onclick='deleteTableRow(" +(item_row - 1)+ ");calcTot();' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                        cell7.innerHTML = "<input type='text'  id='userType_txt" + (item_row - 1) + "'  name='userType_txt" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 70px;' >";
                        cell8.innerHTML = "<input type='text'   class='form-control-sm' name='accType_txt" + (item_row - 1) + "' id='accType_txt" + (item_row - 1) + "' >";
						
						        cell9.innerHTML = "<td class='text-blue text-right'> <center><button type='button'  class='btn btn-primary' onclick='addSerialNumber(" + (item_row - 1) + ")'; ><i class='fa fa-plus fa-small'> </i></button></center></td>";
                    cell10.innerHTML = '<td class="text-blue text-right"> <input hidden="" type="text" class="form-control-sm" name="nserialnumbers' + (item_row - 1) + '" id="nserialnumbers' + (item_row - 1) + '" style="width: 75px;text-align: right;"><input hidden="" type="text" class="form-control-sm" name="serialexpiry' + (item_row - 1) + '" id="serialexpiry' + (item_row - 1) + '" style="width: 75px;text-align: right;"><input hidden="" type="text" class="form-control-sm" name="serialbatch' + (item_row - 1) + '" id="serialbatch' + (item_row - 1) + '" style="width: 75px;text-align: right;"></td>';
					
//                          cell7.innerHTML = "<input type='text' id='memo_td<?php echo $i; ?>' name='memo_td<?php echo $i; ?>' class='form-control-sm' rows='1' placeholder='' onchange='isVenORcustomer("<?php echo $i; ?>")' style='font-size: 9;width: 200px;'  >";
                        $('#rowCount').val(item_row);
                    });
                    function deleteTableRow_bill(num) {
                        document.getElementById('itemCode_se' + num).value = '';
                        document.getElementById('desc_td' + num).value = '';
                        document.getElementById('cost_txt' + num).value = '';
                        document.getElementById('amount_itm_txt' + num).value = '';
                        document.getElementById('class_itm_se' + num).value = '';
                        document.getElementById('site_itm_se' + num).value = '';
                        document.getElementById('userType_txt' + num).value = '';
                    }



                    var row_item = $('#my_data_table_3_item tbody tr').length;// get the length of thr  ITEM table
                    $('#addLines_item').click(function () {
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
//                        cell7.hidden = "true";

                        cell1.innerHTML = "<select name='itemCode_se" + (row_item - 1) + "'  class='form-control-sm items' id='itemCode_se" + (row_item - 1) + "'   style='width: 125px'  onchange='getDataTblOtherDetails(" + (row_item - 1) + ");' ><option></option><?php
                                $item = $itemCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                    ?><option value='<?php echo $itemCmbData[$j]['value']; ?>'><?php echo $itemCmbData[$j]['text']; ?></option><?PHP } ?> </select>";
                        cell2.innerHTML = "<textarea id='desc_td" + (row_item - 1) + "' name='desc_td" + (row_item - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9'  ></textarea>";
                        cell3.innerHTML = "<input type='number' min='1'  class='form-control-sm' name='qty_txt" + (row_item - 1) + "' id='qty_txt" + (row_item - 1) + "' style='width: 65px;text-align: right;' onchange='calculate_itemTbl_amount(" + (row_item - 1) + ")' >";
                        cell4.innerHTML = "<input type='text'  class='form-control-sm' name='cost_txt" + (row_item - 1) + "' id='cost_txt" + (row_item - 1) + "' style='width: 75px;text-align: right;' onchange='calculate_itemTbl_amount(" + (row_item - 1) + ")'>";
                        cell5.innerHTML = "<input type='text' class='form-control-sm' readonly='true' name='amount_itm_txt" + (row_item - 1) + "' id='amount_itm_txt" + (row_item - 1) + "' style='width: 150px;text-align: right;' onchange='calculateTotAmount(" + (row_item - 1) + ")' >"; //onchange='calcRate(" + (row_item - 1) + ")'
                        cell6.innerHTML = "<select name='class_itm_se" + (row_item - 1) + "' class='form-control-sm ab' id='class_itm_se" + (row_item - 1) + "'  style='width: 100px' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                        cell7.innerHTML = "<select name='site_itm_se" + (row_item - 1) + "' class='form-control-sm ab' id='site_itm_se" + (row_item - 1) + "'  style='width: 100px' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
//                        cell8.innerHTML = "<select name='Itm_vender_cus_se" + (row_item - 1) + "' class='form-control-sm ab' id='Itm_vender_cus_se" + (row_item - 1) + "'  style='width: 125px' onchange='isVenORcustomer(" + (row_item - 1) + ")'> <option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?> </option> </select>";
                        cell8.innerHTML = "<td class='text-blue text-right'> <button id='delete_itm_' name='delete_itm_' type='button'onclick='deleteTableRow_item(" + (row_item - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";

                        $('#rowCoun_item').val(row_item);
                    });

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


                    }
                    function addNewSite() {
                        if ($("#site :selected").text() == 'Add New') {
                            document.getElementById('lblsiteDetails').innerHTML = '';
                            $('#sitesModal').modal('show');
                        }
                    }
                    function checkEmptyFielss() {
//                        alert('etgergewrgergerg'); return false;
                        var status = 'false';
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
                            return false;
//                            }
                        } else if (payTo == "") {
                            alert('Please Select pay to.');
                            return false;
                        } else if (date == "") {
                            alert('Please Enter Date.');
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
                                return false;
                                status = 'false';
                                }
                
                            if(acctype=='receivable' && venOrcus!='Customer'  && objNAME=="" ){
                            
                            document.getElementById('content-error').innerHTML = 'Please select a Customer Name for account receivable entry';
                                document.getElementById("errorshow").style.display="block";
                                $('#errorshow').fadeOut(5000);
                                
                               // alert('Debit & Credit Amount Not Balabce');
                                return false;
                                status = 'false';
                                }
                                
                                if (status = 'true') {
                                    
                                    
                
                                    if (objDDl.options[objDDl.selectedIndex].value != "")
                                    {
                                        if (amount == "") {
                                            alert('Please Enter Amount.');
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
                            if (amount > 0) {

                                total = total - amount;
                                //document.getElementById('totalamountpaid').value = accounting.formatNumber(total, 2, ",");
                                //document.getElementById('amount_txt' + no).value = '';
								calcTot();
                            }
                        }
//                        else {
//                            document.getElementById('amount_txt' + no).value = '';
//
//                        }
                        //document.getElementById('memo_td' + no).value = '';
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
                                    document.getElementById('vender_cus_se' + no).innerHTML = str;
                                    cheakAccountType(no); 
									calcTot();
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
                        if (foundNo === i) {
                            continue;
                        } else {
                            if (changeText === opposit) {
//                                $('#formError').modal('toggle');content-error.
//                                document.getElementById('erromsg').innerHTML = 'You cannot use more than one A/P or A/R account in the same transaction';
//                                alert('can not select borth recivable after payable');
                                
                                 document.getElementById('content-error').innerHTML = 'You cannot use more than one A/P or A/R account in the same transaction';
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
            
                    ///-------------------------------------------------------------------------------------
//                    $(document).ready(function () {
                    function numToWords() {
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
                                var str2 = ' And Zero Cents';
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
                            }
                            else {
                                var str2 = '';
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



                            output.textContent = str + ' Rupees' + str2 + ' Only';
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
                        for (var i = 0; i < tableSize; i++) {
//                            var item = $("#account_se" + i + " :selected").text()
                            var itemcost=document.getElementById('cost_txt' + i).value;
                            itemcost = parseFloat(itemcost.replace(/[^0-9-.]/g, ''));
                            
                            var itemqty=document.getElementById('qty_txt' + i).value;
                            itemqty = parseFloat(itemqty.replace(/[^0-9-.]/g, ''));
                            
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



 <div id="errorModal2" class="modal fade" role="dialog" style="z-index:99999;" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Validation Error</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: center;">
      
		
      </div>
      <div class="modal-footer">
          <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
                                                                     </div>
																	 
																	 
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


</script>
