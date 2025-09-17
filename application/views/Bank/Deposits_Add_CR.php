<?php

// Deposits add from Cheque Return (CR)
?>
<!-- Content Wrapper. Contains page content -->
<style>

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
    .control-label{
        text-align:left!important;
        font-size: 14px!important;
    }
    .form-control{
        border-radius:4px!important;
        padding-left: 8px!important;
        height:30px!important;
    }
    .select2-selection{
        padding-left: 1px!important; 
    }
    .select2-selection__rendered{
        padding-left: 8px!important;
        margin-top: -6px!important;
    }
    .select2-container .select2-selection--single{
		height:30px!important;
		width:100%!important;
	}
    table td {
        padding: 0.5px !important;
    }
    .box-footer{
        background-color: #f2f2f200!important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-briefcase"></i>
            Deposit
            <!--<small>it all starts here</small>-->
        </h1>
        <!--        <h1>
                    <i class="fa fa-plus"></i>
                    Purchase Requisition.
                    <small>it all starts here</small>
                </h1>-->
    </section>


    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <!--<div class="box">-->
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

                <br>
            </h5>
        </div>
           <?php
        }
        ?>
        <div class="/*box-body well*/ " style="">
            <!--***********************Start creating your amazing application!**********************-->
            <form class="form-horizontal validate-form" action="<?php echo base_url('Deposits_controll/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
                <input type="hidden" class="form-control" readonly="" name="writeChkId1" id="writeChkId1" value="<?php echo $serial;?>">
                <input type="hidden" value="<?php echo $paybillserial2; ?>" name="paybillserial2" id="paybillserial2" >
                <input type="hidden" value="<?php echo $wc_serial; ?>" name="wc_serial" id="wc_serial" >
                <input type="hidden" value="<?php echo "RC"; ?>" name="return_cheque" id="return_cheque" >
                <input type="hidden" value="<?php echo $rebankstatus; ?>" name="rebank" id="rebank" >
                <input type="hidden" value="<?php echo $formType; ?>" name="return_cheque_type" id="return_cheque_type" >
                <div class="box box-primary col-sm-10 well" style="padding-left: 0px;padding-right: 0px;padding-bottom: 14px;padding-top: 0px;margin-bottom: 5px;">
                    <!--<input type="text"   class="form-control" value="<?php ?>" name="deposit_id" id="deposit_id" >-->
                    <div class="/*box-header with-border*/ " >
                        <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                        <div class="">
                            <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->

                        </div>
                        <!--====================-->
                    </div><!-- /.box-header -->
                    <!-- form start -->  
                    <div class="col-sm-12" style="padding:0;">
                        <div class="col-sm-4" style="padding-left: 0px;margin-top: 5px;">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="depositTo" class=" control-label">Deposit To&nbsp;  </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="depositTo"  id="depositTo" class="form-control "  >
                                    <!-- <option value='<?php echo $bank; ?>'><?php echo $bank; ?></option>     -->
                                    <option value=""></option>
                                    <?php
                                    $Bankaccounts = $bankAcc['rowCount'];
                                    for ($j = 0; $j < $Bankaccounts; $j++) {
                                        ?>
                                        <option data="" value="<?php echo $bankAcc[$j]['value'];?>" <?php if($bankAcc[$j]['value'] == $bank ) {echo 'selected'; }?>><?php echo $bankAcc[$j]['text']; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('depositTo'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-4" style="margin-top: 5px;">
                            <div class="form-group-sm col-sm-12">
                                <label for="memo_hed" class="control-label">
                                    Memo &nbsp;
                                </label>
                                <!--<div class="col-sm-8">-->
                                <textarea id="memo_hed" name="memo_hed" style="height:90px!important;"  class="form-control"  value="<?php echo $memo_add ; ?>"  ><?php echo $memo_add ; ?></textarea>
                                <?php // echo form_error('address'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-4" style="padding-right: 0px;margin-top: 5px;">
                            <div class="form-group-sm col-sm-6 col-sm-offset-6">
                                <label for="serialno" class=" control-label"> Serial No&nbsp;<span style="color:red;" >*</span></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group" style="width:100%;">
                                    <input type="text" class="form-control "style="text-align: right" readonly="" value="<?php
                                    $num = $serialNo[0]->max_id + 1;
                                    $se = str_pad((int) $num, 4, "0", STR_PAD_LEFT);
                                    echo $se;
                                    ?>"   name="serialno" id="serialno" placeholder="" style="font-weight: bold">

                                </div>
                                <?php echo form_error('serialno'); ?>
                                <!--</div>-->
                            </div>

                            <div class="form-group-sm col-sm-6 col-sm-offset-6">
                                <label for="date" class=" control-label"> Date &nbsp;<span style="color:red;" >*</span></label>
                                
                                <div class=" input-group" style="width:100%;">
                                    <input type="text" readonly="" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $to; ?>"   name="date" id="date" style="background-color: #FFFFFF;" placeholder="">

                                    <?php echo form_error('date'); ?>                               
                                </div>  
                            </div>
                        </div>

                        <div class="col-sm-3 hide">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="currency_mainTxt" class=" control-label">Currency&nbsp;  </label>
                                <!--<div class="col-sm-8  ">-->
                                <select style="cursor:not-allowed" readonly="" name="currency_mainTxt"  id="currency_mainTxt" class="form-control "  onchange="addCurrency()" >
                                    <option selected=""  value="LKR">LKR</option>
                                <!--    <?php 
                                    foreach ($currency as $row) {
                                        ?>
                                    <option  disabled="" value="<?php echo $row->curanSymble; ?>"><?php echo $row->curanSymble; ?></option>
                                        <?php
                                    }
                                    ?> -->
                                </select>
                                <?php echo form_error('currency_mainTxt'); ?>
                                <!--</div>-->  
                            </div>
                        </div>
                        <div class="col-sm-3 hide">
                            <div class="form-group-sm col-sm-12">
                                <!-- <label for="ex_rate"  class=" control-label ">Exchange Rate&nbsp;</label> -->
                                <!--<div class="col-sm-8">-->
                                <!-- <input type="text" class="form-control" readonly="" style="text-align:right" name="ex_rate" id="ex_rate" > -->
                                <div class=" input-group">
                                    <!-- <input type="text" class="form-control" style="text-align: right" readonly="" value="<?php echo number_format($_SESSION['session_user_data']['rate'], '2', '.', ','); ?>" name="ex_rate" id="ex_rate" placeholder=""> -->
                                    <div class="input-group-addon">
                                        <i class="">LKR</i>
                                    </div>
                                </div>
                                <?php echo form_error('qty'); ?>
                                <!--</div>-->
                            </div> 
                        </div>
                        <!--                        <div class="col-sm-3"></div>-->
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12  pull-right ">
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        
                        <div class="col-sm-6">
                            <div class="col-sm-6"></div>
                            <!--<div class="col-sm-3"></div>-->                           
                            <div class="col-sm-6">
                                <div class="form-group-sm col-sm-12  ">
                                    
                                </div> 
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>


                    <!--==================================================================================Table====================================-->

                </div>
                <!--==================================================================================Table====================================-->
                <div class=" col-sm-12" style="padding:0;">
                    <?php  //print_r($head);
                   $Amout=$head[0]->Amount;
                   $Cheque_No=$head[0]->Cheque_No;
                   $Name_Type=$head[0]->Name_Type;
                   if($Name_Type=='Vendor') {
                      $name= $head[0]->Name_Vendor;
                      $selectedAccount="Account Payable";
                   }elseif ($Name_Type=='Customer') {
                        $name= $head[0]->Name_Customer;
                        $selectedAccount="Account Receivable";
                    }elseif ($Name_Type='Other Name') {
                        $name=$head[0]->Name_Other_Name;
                        $selectedAccount="Return cheque";
                    }elseif ($Name_Type=='employee') {
                        $name=$head[0]->name_employee;
                        $selectedAccount="Return cheque";
                    }

                    
                    
                //    echo $name.$selectedAccount.$Amout.'dddddddddddddddddddddd';
                    ?>
                    <!--                    <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-table fa-fw"></i> Table</h3>
                                        </div> -->
                    <div class=" panel panel-body well " style="padding:5px 5px 5px 5px;">                       
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                        <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;padding:0;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                            <table id="my_data_table_journal" name="my_data_table_journal" class="table table-bordered table-striped table-hover table-responsive ">
                                <colgroup>
                                    <col width="180px"/>
                                    <col width="130px"/>
                                    <col width="130px"/>
                                    <col width="170px"/>
                                    <col width="130px"/>
                                    <col width="130px"/>
                                    <col width="130px"/>
                                    <col width="100px"/>
                                    <col width="100px"/>
                                    <col width="50px"/>
                                </colgroup>
                                <thead style="background-color: white; " class="form-group-sm">
                                    <tr>
                                        <th style="text-align: center">From Account</th>
                                        <th style="text-align: center">Received From</th>   <!--name  This load vendor And Customer--> 

                                        <th style="text-align: center">Amount</th>  <!--Debit --> 
                                        <th style="text-align: center">Memo</th>
                                        <th style="text-align: center">Check No</th>   <!--Credit --> 

                                        <th style="text-align: center">Pay Method</th>  <!--Vat% --> 
                                        <th style="text-align: center">Class</th>   
                                        <th style="text-align: center">Site</th>   
                                        <th style="text-align: center">Rep</th>  <!--substitutes of Vat --> 
                                        <th style="text-align: center"></th>  
                                        <th hidden="" >Acc_Type</th>   
                                        <th hidden="" >ven_cus</th>   


                                    </tr>
                                </thead>

<?PHP
$acctype2="";
                                                                    foreach ($ven_cusList as $row) {
//                                                                        echo "<h1>".$accname."<><<< ".$row->ven_cus."</h1>";
                                                                        if($accname==$row->ven_cus){
                                                                            
                                                                            $acctype2=$row->Type;
                                                                            
                                                                            
                                                                        }
                                                                        
                                                                        
                                                                    }
                                                                       
                                                                        ?>


                                <tbody>
                                    <?php
                                    $account = $accountCmbData['rowCount'];
                                    $i=0;
                                    for ($i=0;  $i < 1; $i++){

                                        $grid_name_type = $get_Expence_table[$i]->Customer_type;
                                        if ($grid_name_type == 'Vendor') {
                                            $recievedFrom = $get_Expence_table[$i]->Vendor_Job;
                                        } else if($grid_name_type == 'Customer'){
                                            $recievedFrom = $get_Expence_table[$i]->Customer_Job;
                                        }

                                        // echo  'recievedFrom'.$recievedFrom;

                                        ?>
                                        <tr>
                                            <td id="account_td<?php echo $i; ?>" ><select  name="account_se<?php echo $i; ?>" class="form-control-sm items" id="account_se<?php echo $i; ?>"  style="width: 100%;height: 30px;" onchange="loadVenderORcus('<?php echo $i; ?>');"><!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                                                                   ?>');"-->
                                            <!--<td id="itemCode_td<?php // echo $i;                                                                   ?>" ><select name="itemCode_se<?php // echo $i;                                                                   ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                                                                   ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                                                                   ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                                                             ?>');">  onchange="getDataTblOtherDetails-->
                                                    
                                            
                                                    <?php for ($j = 0; $j < $account; $j++) { ?>
                                            <option value="<?php echo $accountCmbData[$j]['value']; ?>" <?php if($accfrom == $accountCmbData[$j]['value']){ echo 'selected';}?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                                    <?PHP } ?>

                                                </select></td>
                                            <td id="name_td<?php echo $i; ?>" ><select name="name_se<?php echo $i; ?>" class="form-control-sm ab" id="name_se<?php echo $i; ?>"  style="width: 100%;height: 30px;" onchange="isVenORcustomer('<?php echo $i; ?>')" > 
                                                    <!--<option data-type="<?php echo $acctype2; ?>" value='<?php echo $accname; ?>'><?php echo $accname; ?></option>-->
                                                    <option value=''>Select</option>
                                                <?PHP
                                                    foreach ($ven_cusList as $row) {
                                                        ?>
                                                    <option data-type="<?PHP echo $row->Type; ?>" <?php if($row->ven_cus==$accname){?>selected="" <?php } ?> value="<?PHP echo $row->ven_cus ?>"><?PHP echo $row->ven_cus ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>
                                                <td id="amount_td<?php echo $i; ?>"><input readonly="" type="text" value='<?php echo number_format($Amout,2); ?>'class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;height: 30px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calculateTotAmount('<?php echo $i; ?>')"  ></td>
                                            <td id="memo_td<?php echo $i; ?>"><textarea id="memo_txt<?php echo $i; ?>" name="memo_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width: 100%;height: 30px;"  ><?php echo $memo; ?></textarea>  </td>
                                            <td id="checkNo_td<?php echo $i; ?>"> <input type="text" value='<?php echo $Cheque_No; ?>' class="form-control-sm" name="checkNo_txt<?php echo $i; ?>" id="checkNo_txt<?php echo $i; ?>" style="width: 100%;height: 30px;text-align: right;"   ></td>
                                            <td id="payMethod_td<?php echo $i; ?>" ><select name="payMethod_se<?php echo $i; ?>" class="form-control-sm ab" id="payMethod_se<?php echo $i; ?>"  style="width: 100%;height: 30px;" > 
                                                    <option ></option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Cheque">Cheque</option>
                                                </select></td>
                                            <td id="class_td<?php echo $i; ?>" ><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100%;height: 30px;" > 
                                                    <?PHP
                                                    foreach ($classList as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>
                                            <td id="site_td<?php echo $i; ?>" ><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100%;height: 30px;" ><option>
                                                        <?PHP
                                                        foreach ($siteList as $row) {
                                                            ?>
                                                        <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                    </option> </select></td>
                                            <td id="rep_td<?php echo $i; ?>" ><select name="rep_se<?php echo $i; ?>" class="form-control-sm ab" id="rep_se<?php echo $i; ?>"  style="width: 100%;height: 30px;" ><option>
                                                        <?PHP
                                                        foreach ($repList as $row) {
                                                            ?>
                                                        <option value="<?PHP echo $row->cusInitial ?>"><?PHP echo $row->cusName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                    </option> </select></td>
                                            <!--<td id="vat_td<?php // echo $i;              ?>"> <input type="text" class="form-control-sm" name="vat_txt<?php // echo $i;              ?>" id="vat_txt<?php // echo $i;              ?>" style="width: 85px;text-align: right;" onblur="dataTBLsetDecimal_credit('<?php // echo $i;              ?>')" onchange="calculateTotCredit('<?php // echo $i;              ?>')"  ></td>-->

                                            <td class="text-blue text-right">
                                                <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                            </td>
                                            <td hidden="" id="<?php echo $i; ?>"> <input value="<?php echo $prev_serial; ?>" type="hidden" type="text"  class="form-control-sm" name="prev_serial<?php echo $i; ?>" id="prev_serial<?php echo $i; ?>" ></td>
                                            <td hidden="" id="<?php echo $i; ?>"> <input value="<?php echo $tbl_typ; ?>" type="hidden" type="text" class="form-control-sm" name="tbltype<?php echo $i; ?>" id="tbltype<?php echo $i; ?>" ></td>
                                           <td hidden="" id="<?php echo $i; ?>"> <input value="<?php echo $returned; ?>" type="hidden" type="text" class="form-control-sm" name="returned<?php echo $i; ?>" id="returned<?php echo $i; ?>" ></td>
                                            <td hidden="" id="accType_td<?php echo $i; ?>"> <input type="hidden"  class="form-control-sm" name="accType_txt<?php echo $i; ?>" id="accType_txt<?php echo $i; ?>" ></td>
                                            <td hidden=""  id="venCus_td<?php echo $i; ?>"> <input value="<?php echo $acctype2; ?>" type="hidden" class="form-control-sm" name="venCus_txt<?php echo $i; ?>" id="venCus_txt<?php echo $i; ?>" ></td>
                                            

                                        </tr>  
                                        <?php
                                    }
                                    ?> 
                                </tbody>
                                <tfoot class="no-padding">
                                        <tr style="">
                                            <td>
                                                <label for="exRate" class="control-label" style="text-align:center!important">Ex.Rate&nbsp;</label>
                                                <div class=" input-group">
                                                    <input type="text" class="form-control" style="text-align: right" readonly="" value="<?php echo number_format($_SESSION['session_user_data']['rate'], '2', '.', ','); ?>" name="ex_rate" id="ex_rate" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="">LKR</i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('exRate'); ?>
                                            </td>
                                            <td></td>
                                            <td>
                                                <label for="deposit_total" class="control-label" style="text-align:center!important">Deposit Total&nbsp;</label>
                                                <input type="text" class="form-control" readonly="" name="deposit_total" value='<?php echo $amount; ?>' id="deposit_total" style="text-align: right;width:-moz-available;width:-webkit-fill-available" >
                                                <?php echo form_error('deposit_total'); ?>
                                            </td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- <br><br>  <br><br> -->
                        <div >

                        </div>
                        <div class="col-sm-12 row">
                            <div class="col-sm-2" style="margin-left:-10px;">
                                <div class="form-group-sm col-sm-12">
                                    <!-- <label for="deposit_total" class=" control-label">Deposit Total&nbsp;</label> -->
                                    <!--<div class="col-sm-8">-->
                                    <!-- <input type="text" class="form-control" readonly="" name="deposit_total" value='<?php echo $amount; ?>' id="deposit_total" style="text-align: right;width:125px;" > -->
                                    <!-- <?php echo form_error('deposit_total'); ?> -->
                                    <!--</div>-->
                                </div>                                    
                            </div>
                            <!--                            <div class="col-sm-2">
                                                            <div class="form-group-sm col-sm-12">
                                                                <label for="tot_cr" class="control-label">Total Cr&nbsp;</label>
                                                                <div class="col-sm-8">
                                                                <input type="text" class="form-control" readonly="" style="text-align: right" value=""  name="tot_cr" id="tot_cr"  style="text-align: right">
                            <?php echo form_error('tot_cr'); ?>
                                                                </div>
                                                            </div>
                                                        </div>-->
                            <div class="col-sm-2 "></div>
                            <div class="col-sm-2 "></div>
                            <div class="col-sm-2"></div>
                            <div class="col-sm-2" >

                            </div>
                            <div class="col-sm-2 pull-right hide">
                                <div class="form-group-sm col-sm-12">
                                    <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                    <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                                </div>
                            </div>
                        </div>

                    </div>
                    <!--=========Table footer============-->
                </div>
                
                <div class="col-sm-12" style="background-color:white;padding:5px 5px 5px 5px;margin-top:-15px;">
                    <div class="col-sm-6 btn-toolbar" ></div>
                    <div class="col-sm-6 btn-toolbar" >
                        <!-- <br> -->
                        <!-- <hr> -->
                        <!--<div class="col-sm-6 btn-toolbar"></div>-->                      
                        <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                        <?php // if ($savePremision) { ?>
                        <button type="button" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>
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
                <div class="box-footer" >

                    
                </div>
        </div>
        <!--=========End Table footer============-->
        <!--        <div class="" >
                    <div class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">
                        <div class="col-sm-8 btn-toolbar  " >                            
                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
        
        <?php // if ($savePremision) { ?>
                            <button type="button" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>
                            <button type="submit" value="sv_c" name="save_close" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close</button>
                            <button type="submit"  value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>
        <?php // } else {
        ?>
                            <button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>
        <?php // }
        ?>
                        </div>
                    </div>
                </div>-->

        <!--==================================================================================Models====================================-->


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
        <!--======================model Vender List============================-->
        <div class="modal fade venderModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="venderModal" role="dialog">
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
                                        <label for="customer_mod_txt" class="col-sm-4 control-label">Vender&nbsp;<span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="customer_mod_txt" id="customer_mod_txt" onblur="isVenderExist()"  placeholder=" name">
                                            <?php echo form_error('customer_mod_txt'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="code_md_txt" class="col-sm-4 control-label">Code &nbsp;  </label>
                                        <div class="col-sm-8">
                                            <input type="text"  class="form-control" name="code_md_txt" id="code_md_txt" placeholder=" code">
                                            <?php echo form_error('code'); ?>
                                            <!--value="<?php // echo set_value('code_md_txt');                                                                                                                       ?>"-->
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="companyName_md_txt" class="col-sm-4 control-label">Company Name&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="companyName_md_txt" id="companyName_md_txt" placeholder=" company name">
                                            <?php echo form_error('companyName_md_txt'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="currency_md_txt" class="col-sm-4 control-label">Currency &nbsp;</label>
                                        <div class="col-sm-8">                                                
                                            <select name="currency_md_txt"  id="currency_md_txt" class="form-control" onchange="addCurrency()">
                                                <option></option> 
                                                <option>Add New</option>  
                                                <?php
                                                foreach ($currency as $row) {
                                                    ?>

                                                    <option value="<?php echo $row->curanSymble; ?>"><?php echo $row->curanSymble; ?></option>                                            

                                                    <?php
                                                }
                                                ?> 
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="contact_md_txt" class="col-sm-4 control-label">Contact&nbsp;<span style="color:red;" >*</span> </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="contact_md_txt" id="contact_md_txt" >
                                            <?php echo form_error('contact'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="k" id="f" class="col-sm-4 control-label">&nbsp;</label>
                                        <div class="col-sm-8 ">
                                            <label for="lblVenderListDetails" id="lblVenderListDetails" class="col-sm- control-label">&nbsp;</label>
                                        </div>
                                    </div>
                                </div><!--Ene one solumn display-->

                                <div class="col-sm-6">

                                    <div class="form-group">
                                        <label for="phone_md_txt" class="col-sm-3 control-label">Phone&nbsp;<span style="color:red;">*</span> </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="phone_md_txt" id="phone_md_txt" placeholder=" phone">
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="Fac_md_txt" class="col-sm-3 control-label">Fax &nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="Fac_md_txt" id="Fac_md_txt" placeholder=" fax">
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="Email_md_txt" class="col-sm-3 control-label">Email&nbsp;<span style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="email" class="form-control" name="Email_md_txt" id="Email_md_txt" placeholder=" email" onblur="checkEmail()">
                                            <?php echo form_error('Email_md_txt'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="address_mdtxt" class="col-sm-3 control-label">
                                            Address &nbsp;
                                        </label>
                                        <div class="col-sm-8">
                                            <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address"  ></textarea>
                                            <?php echo form_error('address'); ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div id="additionalInfo" class="tab-pane fade in">
                                <div class="col-sm-12">
                                    <div class="col-sm-6 ">
                                        <div class="form-group">
                                            <label for="mod_terms" class="col-sm-4 control-label">Terms&nbsp;</label>
                                            <div class="col-sm-8">
                                                <select name="mod_terms"  id="mod_terms" class="form-control" onchange="addTerms_mod()">
                                                    <option></option> 

                                                    <option > </option >
                                                    <option >Add New</option>  
                                                    <?php
                                                    foreach ($terms as $row) {
                                                        ?>

                                                        <option value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>                                            

                                                        <?php
                                                    }
                                                    ?> 
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 ">

                                        <div class="form-group">
                                            <label for="vat_no" class="col-sm-3 control-label">VAT No &nbsp;  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" style="text-align: right" name="vat_no" id="vat_no" placeholder=" vat no">
                                                <?php echo form_error('code'); ?>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="sat_no" class="col-sm-3 control-label">SVAT No&nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" style="text-align: right" name="sat_no" id="sat_no" placeholder=" sat no">
                                                <?php echo form_error('sat_no'); ?>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="crid_lim" class="col-sm-3 control-label">Credit Limit &nbsp;</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" style="text-align: right" name="crid_lim" id="crid_lim" placeholder="" onblur="convertDecimalPoint()">
                                                <?php echo form_error('crid_lim'); ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="flex-columns" >
                        <div class=" modal-footer">
                            <!--<div class="navbar-header">-->
                            <div class="col-sm-11">
                                <button type="button"  id="btnSaveVender" name="btnSaveVender" class="btn btn-info oredrBy "  onclick="saveVenderPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                <button type="button"  id="btnSaveVender" class="btn btn-success " data-dismiss="modal"  onclick="saveVenderPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <!--                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!--</div>-->
        <!--==================================================================================Models====================================-->
        <input type="hidden"   class="form-control"  name="rowCount" id="rowCount" >   
        <input type="hidden" value=""  class="form-control"  name="tblRWcount" id="tblRWcount" >   
        <!--</div>-->
        </form>  
        <!--</div>-->


        <script>
            window.onload = function () {
                addCurrency();
                var tableSize = $('#my_data_table_journal tbody tr').length;
                $('#rowCount').hide();
                $('#tblRWcount').val(tableSize);

            }
            function addCurrency() {
                var currency = document.getElementById("currency_mainTxt").value;

                if (currency !== '') {
                    $.ajax({
                        url: "<?php echo base_url("journal_controll/getCurrencyRate"); ?>",
                        type: 'POST',
                        data: {
                            "currency": currency,
                        },
                        success: function (data) {
//                                    alert(data);
                            var json_value = JSON.parse(data);
                            var rate = json_value[0]['rate'];
                            rate = accounting.formatNumber(rate, 2);
                            document.getElementById("ex_rate").value = rate;
                        }
                    });

                }
                //}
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
                                    document.getElementById("desc").value = '';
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

            var emailValid = '';
            function checkEmail() {

                var email = document.getElementById('Email_md_txt');
                var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                if (!filter.test(email.value)) {
                    document.getElementById('lblVenderListDetails').innerHTML = 'Please Enter valid email';
                    document.getElementById('lblVenderListDetails').style.color = "Red";
//                        alert('Please provide a valid email address');
                    email.focus;
                    emailValid = 'not_valid';
                }
            }

            function checkEmptyFielss() {
                var status = 'false';
                var depositTo = document.getElementById('depositTo').value;
                var tableSize = $('#my_data_table_journal tbody tr').length;
                for (var i = 0; i < tableSize; i++) {
                    var account = document.getElementById('account_se' + i).value;
                    var site = document.getElementById('site_se' + i).value;
                    ;
                    var name = document.getElementById('name_se' + i).value;
                    var accType = document.getElementById('accType_txt' + i).value;

                    if (account !== "")
                    {
//                        if (site == "") {
//                            alert('Please Select Site');
//                            return false;
//                            status = 'false';
//                        } else {
                            if (document.getElementById('payMethod_se' + i).value === '') {
                                alert('Please Select Pay Methord');
                                return false;

                            } else {

                                if (depositTo !== '') {
//                                for (var j = 0; j <= tableSize; j++) {
                                    var accType = document.getElementById('accType_txt' + i).value;
//                                    alert(accType);
                                    if (accType === 'payable' || accType === 'receivable') {

//                                        if (name === '' || name === 'Select') {
//                                            alert('Please Select Name');
//                                            return false;
//                                            status = 'false';
//
//                                        } else {
                                            status = 'true';
//                                        }

                                    } else {
                                        status = 'true';
                                    }
                                } else {
                                    alert('Please Select Deposit To');
                                    return false;
                                    status = 'false';

                                }
                            }
//                        }
                    } else {
                        continue;
                    }
                }
                if (status == 'true') {
//                    alert('insert data');
                } else {
                    alert('Add at least one item to save');
                    return false;
                }
            }

            function addNewSite() {
                if ($("#site :selected").text() == 'Add New') {
                    document.getElementById('lblsiteDetails').innerHTML = '';
                    $('#sitesModal').modal('show');
                }

                var tableSize = $('#my_data_table_3 tbody tr').length;
                var site = $("#site :selected").text();
//                            alert(tableSize);                           


                for (var i = 0; i < tableSize; i++) {
                    var items = document.getElementById('itemCode_se' + i).value;
//                        alert(objDDl);

                    if (items != "")
                    {
                        document.getElementById('site_se' + i).value = site;
                    } else {
                        continue;
                    }

                }
//                alert(tableSize);
//----------------------------------------------------------------------------------

            }

            function getUserOtherDetails() {
                var date = document.getElementById("date").value;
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
//                            var rate=;
                            document.getElementById('rate').value = json_value[0][0]['rate'];
                            document.getElementById('terms').value = json_value[0][0]['terms'];
                            var txtNetDu = json_value[0][0]['due'];
                            var dys = parseInt(txtNetDu);
                            if (dys == '' || dys <= 0) {

                            } else {
                                addDays(date, dys);
                            }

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



            function getDataTblOtherDetails(no) {
                var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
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
                        tblFooterDetails();
                        calcAmount(no);
                        addNewClass();
                        addNewSite();

                    }
                });
                return;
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

//            function calcTotalDebit(no) {
//                var totalDr = 0;
//                var totalCr = 0;
//                var tableSize = $('#my_data_table_3 tbody tr').length;
//                for ($i = 0; $i < tableSize; $i++) {
//                    var account = document.getElementById('account_se' + $i).value;
//                    var totDebit = document.getElementById('debit_txt' + $i).value;
//                    var totCredt = document.getElementById('creadit_txt' + $i).value;
//                    if (account != '') {
//
//                        totalDr += parseFloat(totDebit.replace(/[^0-9-.]/g, ''));
//                        totalCr += parseFloat(totCredt.replace(/[^0-9-.]/g, ''));
//                    } else {
//                        continue;
//                    }
//                }
//
//
////                $('#tot_dr' + no).val(accounting.formatNumber(totalDr, 2, ","););
////                $('#tot_cr' + no).val(accounting.formatNumber(totalCr, 2, ","););
//
//            }
//            function calculateTotCredit() {
//
//                var totCrdt = 0;
//                var tableSize = $('#my_data_table_journal tbody tr').length;
//                //                    alert(tableSize);
//                for (var i = 0; i < tableSize; i++) {
//                    var account = document.getElementById('account_se' + i).value;
//                    if (account !== '') {
//                        var crdt = document.getElementById('creadit_txt' + i).value;
//                        if (crdt !== '') {
//                            totCrdt += parseFloat(crdt.replace(/[^0-9-.]/g, ''));
//                        } else {
//                            continue;
//                        }
//                    } else {
//                        continue;
//                    }
//                }
//                $('#tot_cr').val(totCrdt.toLocaleString('en-US', {minimumFractionDigits: 2}));
//            }
            function calculateTotAmount() {

                var totAmo = 0;
                var tableSize = $('#my_data_table_journal tbody tr').length;
                //                    alert(tableSize);
                for (var i = 0; i < tableSize; i++) {
                    var account = document.getElementById('account_se' + i).value;
                    if (account !== '') {
                        var amou = document.getElementById('amount_txt' + i).value;
                        if (amou !== '') {
                            totAmo += parseFloat(amou.replace(/[^0-9-.]/g, ''));
                        } else {
                            continue;
                        }
                    } else {
                        continue;
                    }
                }
                $('#deposit_total').val(accounting.formatNumber(totAmo, 2, ","));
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

            var item_row = $('#my_data_table_journal tbody tr').length; // get the length of thr table
            $('#addLines').click(function () {
                item_row++;
                var table = document.getElementById("my_data_table_journal");
                var row = table.insertRow(item_row);
                $("#my_data_table_journal tbody").append(row);
                //                    row.setAttribute("class", "gradeX", 0);
                var cell1 = row.insertCell(0);
                var cell2 = row.insertCell(1);
                var cell3 = row.insertCell(2);
                var cell4 = row.insertCell(3);
                cell4.id = 'memo_td' + (item_row - 1);
                var cell5 = row.insertCell(4);
                var cell6 = row.insertCell(5);
                var cell7 = row.insertCell(6);
                var cell8 = row.insertCell(7);
                var cell9 = row.insertCell(8);
                var cell10 = row.insertCell(9);
                var cell11 = row.insertCell(10);
                cell11.hidden = "true"
                var cell12 = row.insertCell(11);
                cell12.hidden = "true"
                cell1.innerHTML = "<select name='account_se" + (item_row - 1) + "'  class='form-control-sm items' id='account_se" + (item_row - 1) + "'   style='width: 100%;height:30px;'  onchange='loadVenderORcus(" + (item_row - 1) + ");' ><option></option><?php
                                                $account = $accountCmbData['rowCount'];
                                                for ($j = 0; $j < $account; $j++) {
                                                    ?><option value='<?php echo $accountCmbData[$j]['value']; ?>'><?php echo $accountCmbData[$j]['text']; ?></option><?PHP } ?> </select>"; //onfocus='setItem(" + (item_row - 1) + ")'
                cell2.innerHTML = "<select name='name_se" + (item_row - 1) + "' class='form-control-sm ab' id='name_se" + (item_row - 1) + "'  style='width: 100%;height:30px;' onchange='isVenORcustomer(" + (item_row - 1) + ")'  > <option ></option><?PHP foreach ($ven_cusList as $row) { ?> <option data-type='' value='<?PHP echo $row->ven_cus ?>'><?PHP echo $row->ven_cus ?></option><?PHP } ?>   </select>";
                cell3.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 100%;height:30px;text-align: right;' onblur='dataTBLsetDecimal_amount(" + (item_row - 1) + ")' onchange='calculateTotAmount(" + (item_row - 1) + ")'>";
                cell4.innerHTML = "<textarea id='memo_txt" + (item_row - 1) + "'  name='memo_txt" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width: 100%;height:30px;'  ></textarea>";
                cell5.innerHTML = "<input type='text'   class='form-control-sm' name='checkNo_txt" + (item_row - 1) + "' id='checkNo_txt" + (item_row - 1) + "' style='width: 100%;height:30px;text-align: right;' >";
                cell6.innerHTML = "<select name='payMethod_se" + (item_row - 1) + "' class='form-control-sm ab' id='payMethod_se" + (item_row - 1) + "'  style='width: 100%;height:30px;' > <option ></option> <option value='Cach'>Cach</option> <option value='Cheque'>Cheque</option> </select>";
                cell7.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100%;height:30px;' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                cell8.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width: 100%;height:30px;' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                cell9.innerHTML = "<select name='rep_se" + (item_row - 1) + "' class='form-control-sm ab' id='rep_se" + (item_row - 1) + "'  style='width: 100%;height:30px;' > <option><?PHP foreach ($repList as $row) { ?> <option value='<?PHP echo $row->cusInitial ?>'><?PHP echo $row->cusName ?></option><?PHP } ?> </option> </select>";
//                cell5.innerHTML = "<input type='text'   class='form-control-sm' name='vat_txt" + (item_row - 1) + "' id='vat_txt" + (item_row - 1) + "' style='width: 85px;text-align: right;' onblur='dataTBLsetDecimal_credit(" + (item_row - 1) + ")' onchange='calculateTotCredit(" + (item_row - 1) + ")'>";
                cell10.innerHTML = "<td class='text-blue text-right'> <button type='button' onclick='deleteTableRow(" + (item_row - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                cell11.innerHTML = "<input type='text'   class='form-control-sm' name='accType_txt" + (item_row - 1) + "' id='accType_txt" + (item_row - 1) + "' >";
                cell12.innerHTML = "<input type='text'   class='form-control-sm' name='venCus_txt" + (item_row - 1) + "' id='venCus_txt" + (item_row - 1) + "' >";
                $('#rowCount').val(item_row);
                $('#tblRWcount').val(item_row);
            });

            function deleteTableRow(num) {
                document.getElementById('account_se' + num).value = '';
                document.getElementById('name_se' + num).value = '';
                document.getElementById('amount_txt' + num).value = '';
                document.getElementById('memo_txt' + num).value = '';
                document.getElementById('checkNo_txt' + num).value = '';
                document.getElementById('payMethod_se' + num).value = '';
                document.getElementById('class_se' + num).value = '';
                document.getElementById('site_se' + num).value = '';
                document.getElementById('rep_se' + num).value = '';
                document.getElementById('accType_txt' + num).value = '';
                document.getElementById('venCus_txt' + num).value = '';
                calculateTotAmount();

            }
            function dataTBLsetDecimal_amount(no) {
                var amo = document.getElementById('amount_txt' + no).value;

                document.getElementById("amount_txt" + no).value = '';
                amo = accounting.formatNumber(amo, 2, ",");
                document.getElementById("amount_txt" + no).value = amo;

            }

            function rateForDecimal() {
                var cdt = document.getElementById("rate").value;
                document.getElementById("rate").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("rate").value = cdt;
            }

            function convertDecimalPoint() {
                var cdt = document.getElementById("crid_lim").value;
//                           cdt=accounting.formatMoney(cdt);
                document.getElementById("crid_lim").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("crid_lim").value = cdt;
//                            alert(cdt);
            }
            var statusAccType = 'NotAllowed';
            function loadVenderORcus(no) {
                document.getElementById('venCus_txt' + no).value = '';
//                if (statusAccType === 'Allowed') {
                var cmbAccSelectVal = document.getElementById('account_se' + no).value;
                var res = cmbAccSelectVal.split(":"); // split the ":"
                var count = res.length - 1;
                var accountName = res[count ]; // this accountName variable get the last account name it meens get the sub account name.
                document.getElementById('name_se' + no).innerHTML = "";
                if (cmbAccSelectVal !== '') {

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
                            for (var i = 0; i < json_value[0].length; i++) {
                                str += "<option data-type=" + json_value[0][i].Type + " value='" + json_value[0][i].ven_cus + "'>" + json_value[0][i].ven_cus + "</option> ";
                            }


                            document.getElementById('name_se' + no).innerHTML = str;
                            cheakAccountType(no);// this function use to when user first select account recivable type account in a account combo box , them next time he can't select account payable type

                            calculateTotAmount();
                        }
                    });
                } else {
                    document.getElementById('venCus_txt' + no).value = '';
                    document.getElementById('accType_txt' + no).value = '';
                }
                return;
            }


            function cheakAccountType(no) {
                var foundNo = 0;
                var changeText = '';
                var opposit = '';
                var tblLength = $('#my_data_table_journal tbody tr').length; // get the length of thr table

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
                                alert('can not select borth recivable after payable');
                                document.getElementById('account_se' + no).value = '';
                                document.getElementById('accType_txt' + no).value = '';
                                break;
                            }
                        }
                    }

                }
            }
            function isVenORcustomer(no) {// this function in data table user select vender/customer combobox get is selected one is vender or customer
//                        alert('call');
                if (document.getElementById('name_se' + no).value === '' || document.getElementById('name_se' + no).value === 'Select') {
                    document.getElementById('venCus_txt' + no).value = '';

                } else {
                    var userType = $('#name_se' + no).find(':selected').attr('data-type');//--attr('data-type')-- 'data-type' is I add the new attribute for vender_cus_se combobox
                    document.getElementById('venCus_txt' + no).value = userType;

                }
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