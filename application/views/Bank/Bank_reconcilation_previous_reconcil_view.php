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

</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-briefcase"></i>
            Bank Reconciliation 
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
        <div class="box-body well " style="background-color: white">
            <!--***********************Start creating your amazing application!**********************-->
            <form class="form-horizontal " action="<?php echo base_url('Bank_reconciliation_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
                <div class="box box-primary col-sm-10 well">
                    <div class=" with-border " >
                        <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                        <div class="">
                            <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->

                        </div>
                        <!--====================-->
                    </div><!-- /.box-header -->
                    <!-- form start -->     
                    <?php echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData']['accName']; ?>
                    <?php print_r($Previous_Recon[0]); ?>
                    <div class="col-sm-12">
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <?php print_r($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->differencBal); ?>
                                <label for="bankAcc" class=" control-label">Bank Account&nbsp;  </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="bankAcc"  id="bankAcc" class="form-control " onchange="fill_CheakPayments_and_DepositCredits_Grids()">
                                    <option></option>    
                                    <?php
                                    $Bankaccounts = $bankAcc['rowCount'];
                                    for ($j = 0; $j < $Bankaccounts; $j++) {
                                        ?>
                                        <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"<?php
                                        if ($bankAcc[$j]['value'] == $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->accName) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $bankAcc[$j]['text']; ?></option>
                                                <?php
                                            }
                                            ?>
                                </select>
                                <?php echo form_error('bankAcc'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="date" class=" control-label"> Date &nbsp;<span style="color:red;" >*</span></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group">
                                    <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd" value="<?php echo $monthEndDate; ?>"  name="date" id="date" placeholder="">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                                <?php echo form_error('report_date'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="biginingBalance"  class=" control-label ">Beginning Balance&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" readonly="" class="form-control" style="text-align:right" value=" <?php echo number_format($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->beginingBal, 2, '.', ','); ?>" name="biginingBalance" id="biginingBalance" onblur="ConvertDecimalPoint('biginingBalance')" >
                                <?php echo form_error('biginingBalance'); ?>
                                <!--</div>-->
                            </div> 
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="endBalance"  class=" control-label ">Ending Balance&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" style="text-align:right" value=" <?php echo number_format($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->endingBal, 2, '.', ','); ?>" name="endBalance" id="endBalance" onblur="ConvertDecimalPoint('endBalance');
                                        fill_CheakPayments_and_DepositCredits_Grids();
                                        getBalanceDeffrent();"  >
                                       <?php echo form_error('endBalance'); ?>
                                <!--</div>-->
                            </div> 
                        </div>


                    </div>

                    <div class="col-sm-12">
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12">
                                <!--<label  id="lblLastReconciliation "  class=" control-label "></label>-->   
                                <label for="lblLastReconciliation" id="lblLastReconciliation" class="col-sm- control-label">&nbsp;</label>
                            </div> 
                        </div>
                        <div class="col-sm-6"></div>
                    </div>
                    <div class="col-sm-12">
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12">
                                <label for="ex_rate"  class=" control-label ">&nbsp;</label>
                                <div class="checkbox">
                                    <label><input type="checkbox" value="">Hide transaction after the statement end date</label>
                                </div>
                            </div> 

                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12">
                                <label for="balanceDiff"  class=" control-label ">Balance Difference&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value=" <?php echo number_format($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->differencBal, 2, '.', ','); ?>" style="text-align:right" name="balanceDiff" id="balanceDiff" >
                                <?php echo form_error('qty'); ?>
                                <!--</div>-->
                            </div> 
                        </div>
                    </div>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <div class="col-sm-12">

                        <div class="col-sm-6">
                            <ul> Cheaks and Payments </ul>
                            <div class="panel panel-default">
                                <table class="table table-striped table-bordered table-responsive table-striped table-hover"   width="100%" cellspacing="0" style="table-layout:fixed;overflow-y:auto;">
                                    <thead >
                                        <tr>
                                            <td style="max-width: 20px" id="selectAll_Cheaks_td<?php echo $i; ?>"> <input type="checkbox" class="checkbox form-control-sm" name="selectAll_Cheaks" id="selectAll_Cheaks" onchange="calculateteAllCreditAmount()" ></td>
                                            <th></th>
                                            <th >Date</th>
                                            <th>Cheque#</th>
                                            <th>Payee</th>
                                            <th>Type</th>   
                                            <th style="text-align: right">Amount</th> 


                                            <th  hidden="">Date1</th>
                                            <th hidden="">Cheque1#</th>
                                            <th hidden="">Payee1</th>
                                            <th hidden="">Type1</th>   
                                            <th hidden="" style="text-align: right">Amount1</th> 
                                            <th hidden="">serial</th> 



                                        </tr>
                                    </thead>

                                </table>
                                <div  style=" height: 500px; overflow: scroll;">
                                    <table id="chequesAndPayments_tbl" class="table table-fixed-header  table-striped table-bordered table-responsive  table-hover table-condensed"  width="100%" cellspacing="0">
<!--                                        <thead>
                                            <tr>
                                                <td id="selectAll_Cheaks_td<?php echo $i; ?>"> <input type="checkbox" class="checkbox form-control-sm" name="selectAll_Cheaks" id="selectAll_Cheaks" onchange="calculateteAllCreditAmount()"></td>
                                               <th></th>
                                                <th>Date</th>
                                                <th>Cheque#</th>
                                                <th>Payee</th>
                                                <th>Type</th>   
                                                <th>Amount</th> 
                                            </tr>
                                        </thead>-->

                                        <tbody>

                                            <?php
                                            $cheu_length = $Previous_Recon['CheakDeposit_db']['Cheq_RW'];
                                            $cheu_data = $Previous_Recon['CheakDeposit_db']['Cheques'];
                                            $cheu_leave_data = $Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'];
                                            $cheu_leave_length = $Previous_Recon['leave_CheakDeposit_db']['leave_cheaks_RW'];
//                                             echo $Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][0]->type;
//                                            echo $Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][0]->chkSerial;
//                                            echo $cheu_leave_length;
                                            echo '<br>';
//                                            echo $Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][1]->type;
//                                            echo $Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][0]->jrnlSerial;
                                            echo $Previous_Recon['CheakDeposit_db']['Cheques'][2]->serial;
                                            if (!empty($cheu_length)) {
                                                for ($k = 0; $k < $cheu_length; $k++) {
                                                    if (!empty($cheu_data)) {//foreach ($cheu_leave_data as $leave_data) 
                                                        ?>
                                                        <tr>
                                                            <td style="max-width: 20px"  id="chk_credit_td" > 
                                                                <input type="checkbox"
                                                                <?php
                                                                for ($j = 0; $j < $cheu_leave_length; $j++) {
                                                                    if (($Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][$j]->type == $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->type)) {
                                                                        if ($Previous_Recon['leave_CheakDeposit_db']['leave_Deposit'][$j]->type == 'CHK') {

                                                                            if ($Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][$j]->chkSerial == $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->serial) {
                                                                                echo "checked";
                                                                            }
                                                                        } else if ($Previous_Recon['leave_CheakDeposit_db']['leave_Deposit'][$j]->type == 'GENJRNL') {
                                                                            if ($Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][$j]->jrnlSerial == $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->serial) {
                                                                                echo "checked";
                                                                            }
                                                                        } else if ($Previous_Recon['leave_CheakDeposit_db']['leave_Deposit'][$j]->type == 'BILLPMT') {
                                                                            if ($Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][$j]->billSerial == $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->serial) {
                                                                                echo "checked";
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                                                                       class="checkbox form-control-sm" name="chk_credit<?php echo $k; ?>" id="chk_credit<?php echo $k; ?>"  onchange="calculateCreditAmount(<?php echo $k; ?>)" >
                                                            </td>
                                                            <td  id="date_credit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->date; ?></td>
                                                            <td id="cheqe_credit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->chkNo; ?></td>
                                                            <td id="payee_credit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->payee; ?></td>
                                                            <td id="type_credit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->type; ?></td>
                                                            <td style="text-align: right" id="amount_credit_td<?php echo $k; ?>"><?php echo number_format($Previous_Recon['CheakDeposit_db']['Cheques'][$k]->amount, 2, '.', ','); ?></td>

                                                            <!--flowing this  hidden fields are used to save this table data in to database-->

                                                            <td hidden=""  id="date_credit_td_sv<?php echo $k; ?>"><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->date; ?>" class="form-control-sm" name="date_credit_txt" id="date_credit_txt"></td>
                                                            <td hidden=""  id="cheqe_credit_td_sv<?php echo $k; ?>"><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->chkNo; ?>" class="form-control-sm" name="cheqe_creditNo_txt" id="cheqe_creditNo_txt"></td>
                                                            <td hidden=""  id="payee_credit_td_sv<?php echo $k; ?>"><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->payee; ?>" class="form-control-sm" name="payee_credit_txt" id="payee_credit_txt"></td>
                                                            <!--<td id="type_credit_td_sv<?php echo $k; ?>"><input type="text" hidden="" value="<?php // echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->type;   ?>" class="form-control-sm" name="type_credit_txt" id="type_credit_txt"></td>-->
                                                            <td hidden=""  id="type_credit_td<?php echo $k; ?>"  hidden=""><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->type; ?>" class="form-control-sm" name="type_credit" id="type_credit" style="width: 75px;text-align: right;"> </td>
                                                            <td hidden=""  style="text-align: right" id="amount_credit_td_sv<?php echo $k; ?>"><input type="text" hidden="" value="<?php echo number_format($Previous_Recon['CheakDeposit_db']['Cheques'][$k]->amount, 2, '.', ','); ?>" class="form-control-sm" name="amount_credit_txt" id="amount_credit_txt"></td>


                                                            <td  hidden=""  id="serialNo_credit_td<?php echo $k; ?>" ><input hidden=""  type="text" value="<?php echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->serial; ?>" class="form-control-sm" name="serialNo_credit<?php echo $k; ?>" id="serialNo_credit<?php echo $k; ?>" style="width: 75px;text-align: right;" > </td>

                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <ul>Deposits and Other Credits</ul>
                            <div class="panel panel-default">
                                <!--<div  style=" height: 50px; overflow: scroll;">-->
                                <table class="table table-striped table-bordered table-responsive table-striped table-hover"   width="100%" cellspacing="0" style="table-layout:fixed;overflow-y:auto;">
                                    <thead >
                                        <tr>
                                            <td style="max-width: 20px" id="selectAll_deposit_td<?php echo $i; ?>"> <input type="checkbox" class="checkbox form-control-sm" name="selectAll_deposit" id="selectAll_deposit" onchange="calculateteAllDepositAmount()" ></td>
                                            <!--<th></th>-->
                                            <th >Date</th>
                                            <th>Cheque#</th>
                                            <th>Payee</th>
                                            <th>Type</th>   
                                            <th style="text-align: right">Amount</th> 
                                            <th hidden="">Type1</th> 
                                            <th hidden="">serial</th> 
                                        </tr>
                                    </thead>

                                </table>
                                <!--</div>-->
                                <div  style=" height: 500px; overflow: scroll;">
                                    <table id="depositsAndOtherCredits_tbl"  class="table table-striped table-bordered table-responsive table-striped table-hover"  width="100%" cellspacing="0" style=" table-layout:fixed; height:150px; overflow-y:auto;">
    <!--                                    <thead style="z-index: 1" >
                                            <tr>
                                                <td id="selectAll_deposit_td<?php // echo $i;                                                                           ?>"> <input type="checkbox" class="checkbox form-control-sm" name="selectAll_deposit" id="selectAll_deposit" ></td>
                                               <th></th>
                                                <th>Date</th>
                                                <th style="min-width: ">Cheque#</th>
                                                <th>Payee</th>
                                                <th>Type</th>   
                                                <th>Amount</th> 
                                            </tr>
                                        </thead>-->

                                        <tbody>

                                            <?php
                                            $deposits_length = $Previous_Recon['CheakDeposit_db']['Deposit_RW'];
                                            $deposits_data = $Previous_Recon['CheakDeposit_db']['Deposits'];
                                            $cheu_deposits_length = $Previous_Recon['leave_CheakDeposit_db']['leave_Deposit_RW'];
//                                            echo $cheu_data;
                                            if (!empty($deposits_length)) {
                                                for ($k = 0; $k < $deposits_length; $k++) {
                                                    if (!empty($deposits_data)) {
                                                        ?>
                                                        <tr>
                                                            <td style="max-width: 20px"  id="chk_deposit_td" > <input type="checkbox"  
                                                                <?php
                                                                for ($j = 0; $j < $cheu_deposits_length; $j++) {
                                                                    if (($Previous_Recon['leave_CheakDeposit_db']['leave_Deposit'][$j]->type == $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->type)) {

                                                                        if ($Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'][$j]->chkSerial == $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->serial) {
                                                                            echo "checked";
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                                                                                                                      class="checkbox form-control-sm" name="chk_deposit<?php echo $k; ?>" id="chk_deposit<?php echo $k; ?>"  onchange="calculateDepositAmount(<?php echo $k; ?>)" ></td>
                                                            <td  id="date_deposit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->date; ?></td>
                                                            <td id="cheqe_deposit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->chkNo; ?></td>
                                                            <td id="payee_deposit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->payee; ?></td>
                                                            <td id="type_deposit_td<?php echo $k; ?>"><?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->type; ?></td>
                                                            <td style="text-align: right" id="amount_deposit_td<?php echo $k; ?>"><?php echo number_format($Previous_Recon['CheakDeposit_db']['Deposits'][$k]->amount, 2, '.', ','); ?></td>
                                                            
                                                            <td hidden="" id="date_deposit_td_sv<?php echo $k; ?>"><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->date; ?>" class="form-control-sm" name="date_dep_txt" id="date_dep_txt"></td>
                                                            <td hidden="" id="cheqe_deposit_td<?php echo $k; ?>"><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->chkNo; ?>" class="form-control-sm" name="cheqe_depNo_txt" id="cheqe_depNo_txt"></td>
                                                            <td hidden="" id="payee_deposit_td<?php echo $k; ?>"><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->payee; ?>" class="form-control-sm" name="payee_dep_txt" id="payee_dep_txt"></td>
                                                            <!--<td id="type_credit_td_sv<?php echo $k; ?>"><input type="text" hidden="" value="<?php // echo $Previous_Recon['CheakDeposit_db']['Cheques'][$k]->type;   ?>" class="form-control-sm" name="type_credit_txt" id="type_credit_txt"></td>-->
                                                            <td hidden="" id="type_dep_td<?php echo $k; ?>"  hidden=""><input type="text" hidden="" value="<?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->type; ?>" class="form-control-sm" name="type_dep" id="type_dep" style="width: 75px;text-align: right;"> </td>
                                                            <td hidden=""  style="text-align: right" id="amount_deposit_td<?php echo $k; ?>"><input hidden="" type="text"  value="<?php echo number_format($Previous_Recon['CheakDeposit_db']['Deposits'][$k]->amount, 2, '.', ','); ?>" class="form-control-sm" name="amount_dep_txt" id="amount_dep_txt"></td>


                                                            <td hidden=""  id="serialNo_dep_td<?php echo $k; ?>" ><input hidden=""  type="text" value="<?php echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->serial; ?>" class="form-control-sm" name="serialNo_dep<?php echo $k; ?>" id="serialNo_dep<?php echo $k; ?>" style="width: 75px;text-align: right;" > </td>

                                                            
                                                            <!--<td id="type_dep_td//<?php // echo $k; ?>"  hidden=""><input type="text" hidden="" value="<?php // echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->type; ?>" class="form-control-sm" name="type_dep" id="type_dep" style="width: 75px;text-align: right;"> </td>-->
                                                            <!--<td  id="serialNo_dep_td<?php // echo $k; ?>" hidden=""><input  type="text" hidden="" value="<?php // echo $Previous_Recon['CheakDeposit_db']['Deposits'][$k]->serial; ?>" class="form-control-sm" name="serialNo_dep<?php // echo $k; ?>" id="serialNo_dep<?php // echo $k; ?>" style="width: 75px;text-align: right;" > </td>-->

                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

                    <div class="col-sm-12">
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12"> 
                                <label for="lblNoOfCheaks" id="lblNoOfCheaks" class="col-sm- control-label">&nbsp;</label>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12"> 
                                <label for="lblNoOfDeposits" id="lblNoOfDeposits" class="col-sm- control-label">&nbsp;</label>
                            </div>
                        </div>
                        <div class="col-sm-3"></div>
                        <div class="col-sm-3"></div>

                    </div>
                    <div class="col-sm-12">
<?php echo number_format($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->differencBal, 2, '.', ','); ?>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="cleared_pay"  class=" control-label ">Cleared Payments&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input  type="text" class="form-control" readonly="" style="text-align:right" value="<?php echo number_format($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->totalCredits, 2, '.', ','); ?>"  name="cleared_pay" id="cleared_pay" onblur="ConvertDecimalPoint('cleared_pay')" >
                                <?php echo form_error('cleared_pay'); ?>
                                <!--</div>-->
                            </div> 
                            <div class="form-group-sm col-sm-12">
                                <label for="un_cleared_pay"  class=" control-label ">UnCleared Payments&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" style="text-align:right" readonly="" name="un_cleared_pay" id="un_cleared_pay" onblur="ConvertDecimalPoint('un_cleared_pay')" >
                                <?php echo form_error('un_cleared_pay'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="clearedDeposit"  class=" control-label ">Cleared Deposit&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" style="text-align:right" readonly="" value="<?php echo number_format($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->totalDeposit, 2, '.', ','); ?>"  name="clearedDeposit" id="clearedDeposit" onblur="ConvertDecimalPoint('clearedDeposit')" >
                                <?php echo form_error('clearedDeposit'); ?>
                                <!--</div>-->
                            </div> 
                            <div class="form-group-sm col-sm-12">
                                <label for="un_clearedDeposit"  class=" control-label ">UnCleared Deposit&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" style="text-align:right" readonly="" name="un_clearedDeposit" id="un_clearedDeposit" onblur="ConvertDecimalPoint('un_clearedDeposit')"  >
                                <?php echo form_error('qty'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="cleard_balance"  class=" control-label ">Cleared Balance&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" style="text-align:right" readonly="" value=" <?php echo number_format($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->clearedBal, 2, '.', ',') ?>"  name="cleard_balance" id="cleard_balance" onblur="ConvertDecimalPoint('cleard_balance')"  >
                                <?php echo form_error('cleard_balance'); ?>
                                <!--</div>-->
                            </div>

                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="bankAccBalance"  class=" control-label ">Bank Account Balance&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" style="text-align:right" readonly="" name="bankAccBalance" id="bankAccBalance" onblur="ConvertDecimalPoint('bankAccBalance')"  >
                            <?php echo form_error('bankAccBalance'); ?>
                                                            </div>
                                                        </div>-->

                        </div>

                    </div>



                </div>

                <!--=========End Table footer============-->
                <div class="" >
                    <div  class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">
                        <div class="col-sm-8 btn-toolbar  " >                            
                            <button type="submit" value="leave_Save" name="leave_Save" class="btn btn-danger pull-right "><i class="fa fa-eraser"></i> Leave & Save</button>

                            <?php // if ($savePremision) {         ?>
                                <!--<button type="button" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>-->
                            <button type="submit" value="sv_c" name="save_close" class="btn btn-warning pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Undo last reconciliation</button>
                            <button type="submit"  value="reconcil_now" name="reconcil_now" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Reconciliation Now</button>
                            <?php // } else {
                            ?>
                            <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                            <?php // }
                            ?>
                        </div>
                    </div>
                </div>
                <!--==================================================================================Models====================================-->





                <!--</div>-->
                <!--==================================================================================Models====================================-->
                <!--// this hidden field data set for when we use this two hiren fiels value grid in model-->
                <input type="text"   class="form-control"  name="rowCountChque" id="rowCountChque" >   
                <input type="text" value=""  class="form-control"  name="rowCountDeposit" id="rowCountDeposit">   
                <input type="text" value=""  class="form-control"  name="bank_currency" id="bank_currency">   
                <!--</div>-->
            </form>  
            <!--</div>-->


            <script>
                window.onload = function () {

                }

                $(document).ready(function () {

                    $('body').on('click', '#selectAll_deposit', function () {// when user click deposits And OtherCredits table select all this will fire
                        if ($(this).hasClass('allChecked')) {
                            $('input[type="checkbox"]', '#depositsAndOtherCredits_tbl').prop('checked', false);
                            $('#selectAll_deposit').attr('checked', false);
                        } else {
                            $('input[type="checkbox"]', '#depositsAndOtherCredits_tbl').prop('checked', true);
                        }
                        $(this).toggleClass('allChecked');
                    })


                    $('body').on('click', '#selectAll_Cheaks', function () {
                        if ($(this).hasClass('allChecked')) {
                            $('input[type="checkbox"]', '#chequesAndPayments_tbl').prop('checked', false);
                            $('#selectAll_Cheaks').attr('checked', false);
                        } else {
                            $('input[type="checkbox"]', '#chequesAndPayments_tbl').prop('checked', true);
                        }
                        $(this).toggleClass('allChecked');
                    })
                });
                window.onload = function () {

                    //                    $('#depositsAndOtherCredits_tbl').dataTable({
                    //                        border - color: black;
                    //                    });
                    var chequesAndPayments_tbl_Size = $('#chequesAndPayments_tbl tbody tr').length;
                    var depositsAndOtherCred_tbl_Size = $('#depositsAndOtherCredits_tbl tbody tr').length;
                    //                    $('#rowCount').hide();
                    $('#rowCountChque').val(chequesAndPayments_tbl_Size);
                    $('#rowCountDeposit').val(depositsAndOtherCred_tbl_Size);

                }
                function ConvertDecimalPoint(fieldID) {
                    var cdt = document.getElementById(fieldID).value;
                    document.getElementById(fieldID).value = '';
                    cdt = accounting.formatNumber(cdt, 2, ",");
                    document.getElementById(fieldID).value = cdt;
                }
                function fill_CheakPayments_and_DepositCredits_Grids() {
                    var totalAmountOfAllCheaks = 0; // this total AmountOf AllCheaks will set in UnCleared Payments  text Box
                    var totalAmountOfAllDeposits = 0; //this total AmountOf AllDeposits will set in UnCleared Deposit  text Box
                    document.getElementById('un_cleared_pay').value = '';
//                    document.getElementById('endBalance').value = '';
                    document.getElementById('un_clearedDeposit').value = '';
                    document.getElementById('lblLastReconciliation').innerHTML = '';
                    var bankAccount = document.getElementById('bankAcc').value;
                    var endingBalance = document.getElementById('endBalance').value;
                    endingBalance = parseFloat(endingBalance.replace(/[^0-9-.]/g, ''));

                    if (bankAccount !== '') {
                        $.ajax({///------------------ this get currency
                            url: '<?php echo base_url("Bank_reconciliation_control/getSelectedAccountCurrency "); ?>',
                            type: 'POST',
                            data: {
                                "bankAccount": bankAccount,
                            },
                            success: function (data) {

                                var json_value = JSON.parse(data);
//                                    var biginingBalance = accounting.formatNumber(json_value[0]['bal'], 2, ",");
                                var currency = json_value[0]['currency'];
                                $('#bank_currency').val(currency);
//                                    alert(currency);
//                                    document.getElementById('biginingBalance').value = biginingBalance;
                            }
                        });

                        if (endingBalance > 0) {
                            $.ajax({///------------------ this load 2 grid according to Bank name
                                url: '<?php echo base_url("Bank_reconciliation_control/getCheakPayments_and_DepositCredits"); ?>',
                                type: 'POST',
                                data: {
                                    "bankAccount": bankAccount,
                                },
                                success: function (data) {
                                    //                                    alert(json_value['ChequesAndPayments'][i]['date']);
                                    //                                    alert(data);
                                    var json_value = JSON.parse(data);
                                    var cheaksRowCount = json_value['ChequesAndPayments_RW'];
                                    var depositRowCount = json_value['DepositsAndOtherCredits_RW'];
                                    var table = document.getElementById("depositsAndOtherCredits_tbl");

                                    $('#rowCountChque').val(cheaksRowCount);// this hidden field data set for when we use this two hiren fiels value grid in model
                                    $('#rowCountDeposit').val(depositRowCount);

                                    $('#chequesAndPayments_tbl').html('');
                                    $('#depositsAndOtherCredits_tbl').html('');

                                    for (var i = 0; i < cheaksRowCount; i++) {
                                        totalAmountOfAllCheaks += parseFloat((json_value['ChequesAndPayments'][i]['amount']).replace(/[^0-9-.]/g, ''));
//                                        totalAmountOfAllCheaks += parseFloat(json_value['ChequesAndPayments'][i]['amount']);

                                        var myString = json_value['ChequesAndPayments'][i]['date'];
                                        var dateYear = myString.slice(0, 10);
                                        var creditStr = "<tr>" +
                                                "<td style='max-width: 20px'  id='chk_credit_td" + i + "'> <input type='checkbox' value='Cheq"+i+"'   class='checkbox form-control-sm' name='chk_credit" + i + "' id='chk_credit" + i + "' onchange='calculateCreditAmount(" + i + ")' ></td>" +
                                                " <td  id='date_credit_td" + i + "'>" + dateYear + "</td>" +
                                                "<td id='cheqe_credit_td" + i + "'>" + json_value['ChequesAndPayments'][i]['chkNo'] + "</td>" +
                                                "<td id='payee_credit_td" + i + "'>" + json_value['ChequesAndPayments'][i]['payee'] + "</td>" +
                                                "<td id='type_credit_td" + i + "'>" + json_value['ChequesAndPayments'][i]['type'] + "</td>" +
                                                "<td style='text-align: right' id='amount_credit_td" + i + "'>" + accounting.formatNumber(json_value['ChequesAndPayments'][i]['amount'], 2, ",") + "</td>" +
                                                
                                                
                                                //hidden=''
                                                "<td hidden='' id='date_credit_td_sv" + i+ "' ><input type='text' hidden=''  value='"+dateYear+"' class='form-control-sm' name='date_credit_txt"+ i +"' id='date_credit_txt"+i+"' style='width: 75px;text-align: right;'> </td>"+
                                                "<td hidden='' id='cheqe_credit_td_sv" + i+ "'><input type='text' hidden='' value='"+ json_value['ChequesAndPayments'][i]['chkNo']+"' class='form-control-sm' name='cheqe_creditNo_txt"+ i +"' id='cheqe_creditNo_txt"+i+"' > </td>"+
                                                "<td hidden='' id='payee_credit_td_sv" + i+ "' ><input type='text' hidden=''  value='"+json_value['ChequesAndPayments'][i]['payee'] +"' class='form-control-sm' name='payee_credit_txt"+ i +"' id='payee_credit_txt"+i+"' > </td>"+
                                                "<td hidden='' id='type_credit_td_sv" + i+ "' ><input type='text'  hidden='' value='"+json_value['ChequesAndPayments'][i]['type']+"' class='form-control-sm' name='type_credit"+ i +"' id='type_credit"+i+"' > </td>"+
                                                "<td hidden='' id='amount_credit_td_sv" + i+ "' ><input type='text' hidden='' value='"+accounting.formatNumber(json_value['ChequesAndPayments'][i]['amount'], 2, ",")+"' class='form-control-sm' name='amount_credit_txt"+ i +"' id='amount_credit_txt"+i+"' > </td>"+
                                                "<td hidden='' id='serialNo_credit_td_sv" +i+ "' ><input  type='text' hidden=''  value='"+json_value['ChequesAndPayments'][i]['serial']+"' class='form-control-sm' name='serialNo_credit"+i+"' id='serialNo_credit"+i+"'  > </td>"+
                                                
                                                
                                                "</tr>";
                                        $('#chequesAndPayments_tbl').append(creditStr);
                                        document.getElementById('un_cleared_pay').value = '';
                                    }
//                                    alert(accounting.formatNumber(totalAmountOfAllCheaks, 2, ","));
//                                    document.getElementById('un_cleared_pay').value = accounting.formatNumber(totalAmountOfAllCheaks, 2, ",");
                                    $('#un_cleared_pay').val(accounting.formatNumber(totalAmountOfAllCheaks, 2, ","));

                                    for (var j = 0; j < depositRowCount; j++) {
//                                        totalAmountOfAllDeposits += parseFloat(json_value['DepositsAndOtherCredits'][j]['amount']);

                                        totalAmountOfAllDeposits += parseFloat((json_value['DepositsAndOtherCredits'][j]['amount']).replace(/[^0-9-.]/g, ''));
                                        var depositStr = "<tr >" +
                                                "<td  style='max-width: 20px' id='chk_deposit_td" + j + "'> <input type='checkbox' value='deposit"+j+"'   class='checkbox form-control-sm' name='chk_deposit" + j + "' id='chk_deposit" + j + "' onchange='calculateDepositAmount(" + j + ")' ></td>" +
                                                " <td id='date_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['date'] + "</td>" +
                                                "<td id='cheqe_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['chkNo'] + "</td>" +
                                                "<td id='payee_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['payee'] + "</td>" +
                                                "<td id='type_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['type'] + "</td>" +
                                                "<td style='text-align: right' id='amount_deposit_td" + j + "'>" + accounting.formatNumber(json_value['DepositsAndOtherCredits'][j]['amount'], 2, ",") + "</td>" +
                                                
                                                "<td hidden='' id='date_deposit_td_sv" + j+ "' ><input type='text' hidden='' value='"+json_value['DepositsAndOtherCredits'][j]['date']+"' class='form-control-sm' name='date_dep_txt"+ j +"' id='date_dep_txt"+j+"' > </td>"+
                                                "<td hidden='' id='cheqe_deposit_td" + j+ "'><input type='text' hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['chkNo'] +"' class='form-control-sm' name='cheqe_depNo_txt"+ j +"' id='cheqe_depNo_txt"+j+"' > </td>"+
                                                "<td hidden='' id='payee_deposit_td" + j+ "' ><input type='text' hidden=''  value='"+ json_value['DepositsAndOtherCredits'][j]['payee'] +"' class='form-control-sm' name='payee_dep_txt"+ j +"' id='payee_dep_txt"+j+"' > </td>"+
                                                "<td hidden='' id='type_dep_td" + j+ "' ><input type='text'  hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['type'] +"' class='form-control-sm' name='type_dep"+ j +"' id='type_dep"+j+"'> </td>"+
                                                "<td hidden='' id='amount_deposit_td" + j+ "' ><input type='text' hidden='' value='"+accounting.formatNumber(json_value['DepositsAndOtherCredits'][j]['amount'], 2, ",") +"' class='form-control-sm' name='amount_dep_txt"+ j +"' id='amount_dep_txt"+j+"' > </td>"+
                                                "<td hidden='' id='serialNo_dep_td" +j+ "' ><input  type='text' hidden=''  value='"+ json_value['DepositsAndOtherCredits'][j]['serial']+"' class='form-control-sm' name='serialNo_dep"+j+"' id='serialNo_dep"+j+"' > </td>"+
                                                
                                                
//                                                "<td id='type_dep_td" + j + "' hidden=''><input type='text' hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['type'] +"' class='form-control-sm' name='type_dep"+ j +"' id='type_dep"+j+"' style='width: 75px;text-align: right;'> </td>"+
//                                                "<td id='serialNo_dep_td" + j + "' hidden=''><input type='text'  hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['serial'] +"' class='form-control-sm' name='serialNo_dep"+j+"' id='serialNo_dep"+j+"' style='width: 75px;text-align: right;' > </td>"+
                                                "</tr>";
                                        $('#depositsAndOtherCredits_tbl').append(depositStr);
                                    }
//                                    document.getElementById('un_cleared_pay').value = '';
//                        document.getElementById('un_clearedDeposit').value = '';
//                                    document.getElementById('un_clearedDeposit').value = accounting.formatNumber(totalAmountOfAllDeposits, 2, ",");
                                    $('#un_clearedDeposit').val(accounting.formatNumber(totalAmountOfAllDeposits, 2, ","));

                                }
                            });

                        } else {
                        }

                        $.ajax({///------------------ this get begining balance
                            url: '<?php echo base_url("Bank_reconciliation_control/getBeginingBalance "); ?>',
                            type: 'POST',
                            data: {
                                "bankAccount": bankAccount,
                            },
                            success: function (data) {
                                if (data === 'dont have bigiming bal') {
                                    document.getElementById('biginingBalance').value = '';
                                    document.getElementById('cleard_balance').value = '';
                                } else {
                                    var json_value = JSON.parse(data);
                                    var biginingBalance = accounting.formatNumber(json_value[0]['bal'], 2, ",");
                                    document.getElementById('biginingBalance').value = biginingBalance;
                                    document.getElementById('cleard_balance').value = biginingBalance;
                                    var LastReconcil = json_value[0]['date'];
                                    document.getElementById('lblLastReconciliation').innerHTML = 'Last reconciled on : ' + LastReconcil;
                                    document.getElementById('lblLastReconciliation').style.color = "Navy";

                                    document.getElementById('cleared_pay').value = '';
                                    document.getElementById('clearedDeposit').value = '';
//                                    document.getElementById('cleard_balance').value = '';
                                    document.getElementById('un_cleared_pay').value = '';
                                    document.getElementById('un_clearedDeposit').value = '';
//                                    document.getElementById('un_clearedDeposit').value = '';
                                    return;
                                }
                            }
                        });
                    } else {
                        $('#chequesAndPayments_tbl').html('');
                        $('#depositsAndOtherCredits_tbl').html('');
                        $('#endBalance').val('');
                        $('#balanceDiff').val('');
                        $('#biginingBalance').val('');
                        $('#cleard_balance').val('');
                        $('#un_cleared_pay').val('');
                        $('#un_clearedDeposit').val('');
//                        $('#ControlName').val('');
                    }
                }
                //                ---------------------------------------start crleard calculations----------------------------------------------------------
                var beginigBal = 0;
                var clearBalance = 0;
                var cleared_credit = 0;
                var noOfCheakSelect = 0;
                var cleardReduceValue = 0;
                var balanceDifference = 0;
                var unClearedPayments = 0;
                function calculateCreditAmount(id) {
                    unClearedPayments = document.getElementById('un_cleared_pay').value;
                    unClearedPayments = parseFloat(unClearedPayments.replace(/[^0-9-.]/g, ''));

                    balanceDifference = document.getElementById('balanceDiff').value;
                    balanceDifference = parseFloat(balanceDifference.replace(/[^0-9-.]/g, ''));

                    cleardReduceValue = document.getElementById('cleard_balance').value;
                    cleardReduceValue = parseFloat(cleardReduceValue.replace(/[^0-9-.]/g, ''));

                    var amount = document.getElementById("amount_credit_td" + id).innerHTML;

                    if (document.getElementById("chk_credit" + id).checked) {
                        cleared_credit += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        $('#selectAll_Cheaks').attr('checked', true);
                        noOfCheakSelect++;
                        document.getElementById('cleard_balance').value = '';
                        cleardReduceValue -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        balanceDifference += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        unClearedPayments -= parseFloat(amount.replace(/[^0-9-.]/g, ''));

                    } else {
                        cleared_credit -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        balanceDifference -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        $('#selectAll_Cheaks').attr('checked', false);
                        cleardReduceValue += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        unClearedPayments += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    }
                    document.getElementById('un_cleared_pay').value = accounting.formatNumber(unClearedPayments, 2, ",");
                    document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                    document.getElementById('cleared_pay').value = accounting.formatNumber(cleared_credit, 2, ",");
                    document.getElementById('cleard_balance').value = accounting.formatNumber(cleardReduceValue, 2, ",");
                    document.getElementById('lblNoOfCheaks').innerHTML = 'Number of Cheaks Selected : ' + noOfCheakSelect;
                    document.getElementById('lblNoOfCheaks').style.color = "Navy";
                }

//                var beginigBal = 0;
//                var clearBalance = 0;
                var cleared_deposit = 0;
                var numberOfDepositSelect = 0;
                var unClearedDeposits = 0;
                function calculateDepositAmount(num) {
                    balanceDifference = document.getElementById('balanceDiff').value;
                    balanceDifference = parseFloat(balanceDifference.replace(/[^0-9-.]/g, ''));

                    unClearedDeposits = document.getElementById('un_clearedDeposit').value;
                    unClearedDeposits = parseFloat(unClearedDeposits.replace(/[^0-9-.]/g, ''));

                    beginigBal = document.getElementById('biginingBalance').value;
                    beginigBal = parseFloat(beginigBal.replace(/[^0-9-.]/g, ''));

                    clearBalance = document.getElementById('cleard_balance').value;
                    clearBalance = parseFloat(clearBalance.replace(/[^0-9-.]/g, ''));

                    var amount = document.getElementById("amount_deposit_td" + num).innerHTML;

                    if ($('#chk_deposit' + num).is(':checked')) {
                        cleared_deposit += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        balanceDifference -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        unClearedDeposits -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        $('#selectAll_deposit').attr('checked', true);
                        numberOfDepositSelect++;
                        document.getElementById('cleard_balance').value = '';
                        beginigBal = beginigBal + cleared_deposit;
                    } else {
                        balanceDifference += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        unClearedDeposits += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        cleared_deposit -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        document.getElementById('cleard_balance').value = '';
                        beginigBal = clearBalance;
                        beginigBal -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        $('#selectAll_deposit').attr('checked', false);
                        numberOfDepositSelect--;

                    }
                    document.getElementById('cleard_balance').value = '';
                    document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                    document.getElementById('un_clearedDeposit').value = accounting.formatNumber(unClearedDeposits, 2, ",");
                    document.getElementById('cleard_balance').value = accounting.formatNumber(beginigBal, 2, ",");
                    document.getElementById('clearedDeposit').value = accounting.formatNumber(cleared_deposit, 2, ",");
                    document.getElementById('lblNoOfDeposits').innerHTML = 'Number of Deposits Selected : ' + numberOfDepositSelect;
                    document.getElementById('lblNoOfDeposits').style.color = "Navy";

                }
                //       -------------------------------------------------------------------------------------------------
                var all_depositAmount = 0;
                var clearDeposit = 0;
                function calculateteAllDepositAmount() {
                    var clearBalance = document.getElementById('cleard_balance').value;
                    clearBalance = parseFloat(clearBalance.replace(/[^0-9-.]/g, ''));
                    numberOfDepositSelect = 0;
                    clearDeposit = document.getElementById('clearedDeposit').value;
                    clearDeposit = parseFloat(clearDeposit.replace(/[^0-9-.]/g, ''));

                    unClearedDeposits = document.getElementById('un_clearedDeposit').value;
                    unClearedDeposits = parseFloat(unClearedDeposits.replace(/[^0-9-.]/g, ''));

                    beginigBal = document.getElementById('biginingBalance').value;
                    beginigBal = parseFloat(beginigBal.replace(/[^0-9-.]/g, ''));

                    balanceDifference = document.getElementById('balanceDiff').value;
                    balanceDifference = parseFloat(balanceDifference.replace(/[^0-9-.]/g, ''));

                    var tableSize = $('#depositsAndOtherCredits_tbl tbody tr').length;
                    if ($('#selectAll_deposit').is(':checked')) {
                        for (var x = 0; x < tableSize; x++) {
                            var amount = document.getElementById("amount_deposit_td" + x).innerHTML;
                            all_depositAmount += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                            balanceDifference -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                            unClearedDeposits -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                            numberOfDepositSelect++;
                        }
                        beginigBal = beginigBal + all_depositAmount;
//                        balanceDifference = balanceDifference - all_depositAmount;
                        document.getElementById('un_clearedDeposit').value = accounting.formatNumber(unClearedDeposits, 2, ",");
                        document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                        document.getElementById('cleard_balance').value = accounting.formatNumber(beginigBal, 2, ",");
                        document.getElementById('clearedDeposit').value = accounting.formatNumber(all_depositAmount, 2, ",");
                        cleared_deposit = all_depositAmount;
                        document.getElementById('lblNoOfDeposits').innerHTML = 'Number of Deposits Selected : ' + numberOfDepositSelect;
                        document.getElementById('lblNoOfDeposits').style.color = "Navy";

                    } else {
                        document.getElementById('clearedDeposit').value = '';
                        cleared_deposit = all_depositAmount;
                        balanceDifference = balanceDifference + clearDeposit;
                        unClearedDeposits = unClearedDeposits + clearDeposit;
                        document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                        document.getElementById('un_clearedDeposit').value = accounting.formatNumber(unClearedDeposits, 2, ",");
                        document.getElementById('cleard_balance').value = accounting.formatNumber(beginigBal, 2, ",");
                        numberOfDepositSelect = 0;
                        document.getElementById('lblNoOfDeposits').innerHTML = 'Number of Deposits Selected : ' + '0';
                        document.getElementById('lblNoOfDeposits').style.color = "Navy";
                        all_depositAmount = 0;
                    }
                }
                var all_creditAmount = 0;
                var clearedPay = 0;
                function calculateteAllCreditAmount() {
                    unClearedPayments = document.getElementById('un_cleared_pay').value;
                    unClearedPayments = parseFloat(unClearedPayments.replace(/[^0-9-.]/g, ''));

                    balanceDifference = document.getElementById('balanceDiff').value;
                    balanceDifference = parseFloat(balanceDifference.replace(/[^0-9-.]/g, ''));
//                    cleardReduceValue =
                    clearedPay = document.getElementById('cleared_pay').value;
                    clearedPay = parseFloat(clearedPay.replace(/[^0-9-.]/g, ''));

                    cleardReduceValue = document.getElementById('cleard_balance').value;
                    cleardReduceValue = parseFloat(cleardReduceValue.replace(/[^0-9-.]/g, ''));

                    var tableSize = $('#chequesAndPayments_tbl tbody tr').length;
                    if ($('#selectAll_Cheaks').is(':checked')) {
                        for (var y = 0; y < tableSize; y++) {
                            var amount = document.getElementById("amount_credit_td" + y).innerHTML;
                            all_creditAmount += parseFloat(amount.replace(/[^0-9-.]/g, ''));
                            unClearedPayments -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                            noOfCheakSelect++;
                        }
                        cleared_credit = all_creditAmount;
//                        unClearedPayments = unClearedPayments - all_creditAmount;
                        cleardReduceValue = cleardReduceValue - all_creditAmount;
                        balanceDifference = balanceDifference + all_creditAmount;
                        document.getElementById('un_cleared_pay').value = accounting.formatNumber(unClearedPayments, 2, ",");
                        document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                        document.getElementById('cleard_balance').value = accounting.formatNumber(cleardReduceValue, 2, ",");
                        document.getElementById('cleared_pay').value = accounting.formatNumber(all_creditAmount, 2, ",");
                        document.getElementById('lblNoOfCheaks').innerHTML = 'Number of Cheaks Selected : ' + noOfCheakSelect;
                        document.getElementById('lblNoOfCheaks').style.color = "Navy";
                    } else {
                        document.getElementById('cleared_pay').value = '';
                        cleared_credit = all_creditAmount;
                        noOfCheakSelect = 0;
                        document.getElementById('lblNoOfCheaks').innerHTML = 'Number of Cheaks Selected : ' + noOfCheakSelect;
                        document.getElementById('lblNoOfCheaks').style.color = "Navy";
                        cleardReduceValue = cleardReduceValue + clearedPay;
                        unClearedPayments = unClearedPayments + clearedPay;
                        balanceDifference = balanceDifference - clearedPay;
                        document.getElementById('cleard_balance').value = '';
                        document.getElementById('cleard_balance').value = accounting.formatNumber(cleardReduceValue, 2, ",");
                        document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                        document.getElementById('un_cleared_pay').value = accounting.formatNumber(unClearedPayments, 2, ",");
                        all_creditAmount = 0;
                    }
                }
                function getBalanceDeffrent() {
                    var BeginningBal = document.getElementById('biginingBalance').value;
                    var EndingBal = document.getElementById('endBalance').value;

                    BeginningBal = parseFloat(BeginningBal.replace(/[^0-9-.]/g, ''));
                    EndingBal = parseFloat(EndingBal.replace(/[^0-9-.]/g, ''));
                    var result = EndingBal - BeginningBal;
                    document.getElementById('balanceDiff').value = accounting.formatNumber(result, 2, ",");
                }

            </script>


            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
    </section><!-- /.content -->
</div> <!--/.box  comment By Dilan-->

<!--</div>--> 
<!--/.content-wrapper--> 