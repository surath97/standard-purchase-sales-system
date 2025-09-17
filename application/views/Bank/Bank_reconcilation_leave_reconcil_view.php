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
    /*dilan my own table css*/
    /*    .table-fixed thead {
            width: 97%;
            width: 100%;
        }
        .table-fixed tbody {
            height: 500px;
            overflow-y: auto;
            width: 100%;
        }
        .table-fixed thead, .table-fixed tbody, .table-fixed tr, .table-fixed td, .table-fixed th {
            display: block;
        }
        .table-fixed tbody td, .table-fixed thead > tr> th {
            float: left;
            margin: 
            border-bottom-width: 0;
        }
    */
    .customize_colour{
        border: 2px solid #A9A9A9;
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


            </h5>
        </div>
        <div class="box-body well " style="background-color: white">
            <!--***********************Start creating your amazing application!**********************-->
            <form class="form-horizontal " action="<?php echo base_url('Bank_reconciliation_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">

                <div id="myModal" class="modal fade" role="dialog">
                    <div class="modal-dialog" style="border:8px solid #222d32;">

                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header" style="background:#222d32;color:white;">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Bank Reconciliation</h4>
                            </div>
                            <div class="modal-body">

                                <?php //START ?>



                                <div class="col-sm-4">
                                    <div class="form-group-sm col-sm-12 ">
                                        <label for="date" class=" control-label"> Date &nbsp;<span style="color:red;" >*</span></label>
                                        <!--<div class="col-sm-8 ">-->
                                        <div class=" input-group">
                                            <input type="text" class="form-control date-picker required customize_colour" data-date-format="yyyy-mm-dd" value="<?php echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->date; ?>"  name="date" id="date" placeholder="">
                                            <div class="input-group-addon customize_colour">
                                                <i class="fa fa-calendar "></i>
                                            </div>
                                        </div>
                                        <?php echo form_error('report_date'); ?>
                                        <!--</div>-->
                                    </div>
                                </div>


                                <div class="col-sm-4">
                                    <div class="form-group-sm col-sm-12">
                                        <label for="biginingBalance"  class=" control-label ">Beginning Balance&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" readonly="" class="form-control customize_colour" style="text-align:right" value="<?PHP // echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->beginingBal;?>" name="biginingBalance" id="biginingBalance" onblur="ConvertDecimalPoint('biginingBalance')" >
                                        <?php echo form_error('biginingBalance'); ?>
                                        <!--</div>-->
                                    </div> 
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group-sm col-sm-12">
                                        <label for="endBalance"  class=" control-label ">Ending Balance&nbsp;</label>
                                        <!--<div class="col-sm-8">-->
                                        <input type="text" class="form-control customize_colour" value="<?PHP echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->endingBal;?>" style="text-align:right" name="endBalance" id="endBalance">
                                        <?php echo form_error('endBalance'); ?>
                                        <!--</div>-->
                                    </div> 
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group-sm col-sm-12 ">
                                        <label for="bankAcc" class=" control-label">Bank Account&nbsp;  </label>
                                        <!--<div class="col-sm-8  ">-->
                                        <select name="bankAcc"  id="bankAcc" class="form-control customize_colour" onchange="fill_CheakPayments_and_DepositCredits_Grids()">
                                            <option value="<?php echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->accName;?>"><?php echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->accName;?></option>    
                                            <?php
                                            $Bankaccounts = $bankAcc['rowCount'];
                                            for ($j = 0; $j < $Bankaccounts; $j++) {
                                                ?>
                                            <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"<?PHP if($Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->accName == $bankAcc ){echo 'selected';}?>><?php echo $bankAcc[$j]['text']; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <?php echo form_error('bankAcc'); ?>
                                        <!--</div>-->
                                    </div>

                                </div>
                                <div class="col-sm-8">
                                    <br>
                                    <!--<br>-->
                                    <div class="form-group-sm col-sm-12 ">
                                        <div class="form-group-sm col-sm-12">
                                            <!--<label  id="lblLastReconciliation "  class=" control-label "></label>-->   
                                            <label for="lblLastReconciliation_model" id="lblLastReconciliation_model" style="font-size: 15px"  class="col-sm- control-label">&nbsp;</label>
                                        </div>
                                    </div>
                                </div>




                                <?php //END ?>
                                <br/><br/><br/>
                                <br/><br/><br/>
                            </div>
                            <div class="modal-footer">
                                <button  onclick="ConvertDecimalPoint('endBalance');
                                        fill_CheakPayments_and_DepositCredits_Grids();
                                        getBalanceDeffrent();"   type="button" class="btn btn-info" data-dismiss="modal">Continue</button>
                                <button    type="button" class="btn btn-warning" data-dismiss="modal">cancel</button>
                            </div>
                        </div>

                    </div>
                </div>





                <div class="box box-primary col-sm-10 well">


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
                                <label for="hideTransac_chk"  class=" control-label ">&nbsp;</label>
                                <div class="checkbox">
                                    <!--<label><input type="checkbox" onclick="hideTransactions_endDate()" id="hideTransac_chk" value="hideTransac">Hide transaction after the statement end date</label>-->
                                </div>
                            </div> 

                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12">
                                <label for="balanceDiff"  class=" control-label ">Balance Difference&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly=""  style="text-align:right" name="balanceDiff" id="balanceDiff" >
                                <?php echo form_error('qty'); ?>
                                <!--</div>-->
                            </div> 
                        </div>
                    </div>
                    <br>
                    <br>                    <br>
                    <br>
                    <div class="col-sm-9">
                        <ul class="nav nav-pills">

                            <li class="active"><a data-toggle="tab" href="#menu1">Deposits and Other Credits </a></li>
                            <li><a data-toggle="tab" href="#menu2">Cheques and Payments</a></li>
                        </ul>

                        <div class="tab-content">

                            <div id="menu1" class="tab-pane fade in active">
                                <div class="panel panel-default">

                                    <div  style=" height: 500px; overflow: scroll;">
                                        <table id="depositsAndOtherCredits_tbl" class="table table-fixed-header  table-striped table-bordered table-responsive  table-hover table-condensed"  width="100%" cellspacing="0">
                                            <thead >
                                                <tr>
                                                    <td  style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);" id="selectAll_deposit_td<?php echo $i; ?>"> <input type="checkbox" class="checkbox form-control-sm" name="selectAll_deposit" id="selectAll_deposit" onchange="calculateteAllDepositAmount()" ></td>

                                             <!--<th></th>-->
                                                    <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);" >Date</th>
                                                    <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);">Cheque#</th>
                                                    <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);">Payee</th>
                                                    <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);">Type</th>   
                                                    <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);text-align: right">Amount</th> 


                                                    <th hidden="" >Date1</th><th hidden="">Cheque1#</th><th hidden="">Payee1</th><th hidden="">Type1</th><th hidden="" style="text-align: right">Amount1</th> <th hidden="">serial</th><th hidden="">row ID</th> 


                                                </tr>
                                            </thead>

                                            <tbody>
											
										<?php
										$i=0;
										$clearedDP	=	0;
										$unclearDP	=	0;
										
											foreach( $Previous_Recon['CheakDeposit_db']['Deposits'] as $row){
												$checked	=	0;
												
												foreach( $Previous_Recon['leave_CheakDeposit_db']['leave_Deposit'] as $rowz){
													
													if((($rowz->pmtSerial==$row->serial AND $row->type=="PMT") OR ($rowz->billSerial==$row->serial AND $row->type=="BILLPMT") OR ($rowz->chkSerial==$row->serial AND $row->type=="CHK")  OR ($rowz->jrnlSerial==$row->serial AND $row->type=="GENJRNL")  OR ($rowz->depSerial==$row->serial AND $row->type=="DEP") ) AND $rowz->ticked=="T"){
														$checked=1;
														//$clearedDP	+=	$row->amount;	
														//$unclearDP	+=	$row->amount;
													}else{
														//$unclearDP	+=	$row->amount;
													}
													
												}
												
												if($checked==1){
													$clearedDP	+=	$row->amount;	
													$unclearDP	+=	$row->amount;
												}else{
													$unclearDP	+=	$row->amount;
												}
												$dateYear	=	explode(" ",$row->date);
												$dateYear	=	$dateYear[0];
												?>
											<tr >
                                                <td class='col-xs-0' style='max-width: 20px' id='chk_deposit_td<?php echo $i;?>'> <input style='max-width: 20px' type='checkbox' value='deposit<?php echo $i;?>' <?php if($checked==1){echo "checked";}?>  class='checkbox ' name='chk_deposit<?php echo $i;?>' id='chk_deposit<?php echo $i;?>' onchange='calculateDepositAmount(<?php echo $i;?>)' ></td>
                                                <td class='col-xs-2'  id='date_deposit_td<?php echo $i;?>'><?php echo $dateYear; ?></td>
                                                <td class='col-xs-1'  id='cheqe_deposit_td<?php echo $i;?>'><?php echo $row->chkNo; ?></td>
                                                <td class='col-xs-4'  id='payee_deposit_td<?php echo $i;?>'><?php echo $row->payee; ?></td>
                                                <td class='col-xs-2'  id='type_deposit_td<?php echo $i;?>'><?php echo $row->type; ?></td>
                                                <td class='col-xs-2'  style='text-align: right' id='amount_deposit_td<?php echo $i;?>'><?php echo number_format($row->amount,2); ?></td>
                                                <td hidden='' id='date_deposit_td_sv<?php echo $i;?>' ><input type='text' hidden='' value='<?php echo $dateYear; ?>' class='form-control-sm' name='date_dep_txt<?php echo $i;?>' id='date_dep_txt<?php echo $i;?>' > </td>
                                                <td hidden='' id='cheqe_deposit_td<?php echo $i;?>'><input hidden='' type='text' hidden='' value='<?php echo $row->chkNo; ?>' class='form-control-sm' name='cheqe_depNo_txt<?php echo $i;?>' id='cheqe_depNo_txt<?php echo $i;?>' > </td>
                                                <td hidden='' id='payee_deposit_td<?php echo $i;?>' ><input type='text' hidden=''  value='<?php echo $row->payee; ?>' class='form-control-sm' name='payee_dep_txt<?php echo $i;?>' id='payee_dep_txt<?php echo $i;?>' > </td>
                                                <td hidden='' id='type_dep_td<?php echo $i;?>' ><input type='text'  hidden='' value='<?php echo $row->type; ?>' class='form-control-sm' name='type_dep<?php echo $i;?>' id='type_dep<?php echo $i;?>'> </td>
                                                <td hidden='' id='amount_deposit_td<?php echo $i;?>' ><input type='text' hidden='' value='<?php echo ($row->amount); ?>' class='form-control-sm' name='amount_dep_txt<?php echo $i;?>' id='amount_dep_txt<?php echo $i;?>' > </td>
                                                <td hidden='' id='serialNo_dep_td<?php echo $i;?>' ><input  type='text' hidden=''  value='<?php echo $row->serial; ?>' class='form-control-sm' name='serialNo_dep<?php echo $i;?>' id='serialNo_dep<?php echo $i;?>' > </td>
                                                <td hidden='' id='rowID_dep_td<?php echo $i;?>' ><input  type='text' hidden=''  value='<?php echo $i;?>' class='form-control-sm' name='rowID_dep<?php echo $i;?>' id='rowID_dep<?php echo $i;?>'  > </td>
												<td id='type_dep_td<?php echo $i;?>' hidden=''><input type='text' hidden='' value='<?php echo $row->type; ?>' class='form-control-sm' name='type_dep"+ j +"' id='type_dep"+j+"' style='width: 75px;text-align: right;'> </td>
												<td id='serialNo_dep_td<?php echo $i;?>' hidden=''><input type='text'  hidden='' value='<?php echo $row->serial; ?>' class='form-control-sm' name='serialNo_dep"+j+"' id='serialNo_dep"+j+"' style='width: 75px;text-align: right;' > </td>
                                                </tr>
											<?php $i++;} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
							<?php echo "<h1>".$unclearDP."</h1>"; ?>
                            <div id="menu2" class="tab-pane fade">

                                <div  style=" height: 500px; overflow: scroll;">
                                    <table id="chequesAndPayments_tbl"  class="table table-fixed-header   table-striped table-bordered table-responsive  table-hover table-condensed"  width="100%" cellspacing="0" >
                                        <thead    >
                                            <tr>
                                                <td style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);" id="selectAll_Cheaks_td<?php echo $i; ?>"> <input type="checkbox" class="checkbox form-control-sm" name="selectAll_Cheaks" id="selectAll_Cheaks" onchange="calculateteAllCreditAmount()" ></td>

                                            <!--<th></th>-->
                                                <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);" >Date</th>
                                                <th  style="border-bottom: 1px solid rgba(0, 0, 0, 0.3); max-width: 10px">Cheque#</th>
                                                <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);">Payee</th>
                                                <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);">Type</th>   
                                                <th style="border-bottom: 1px solid rgba(0, 0, 0, 0.3);text-align: right">Amount</th> 


                                                <th hidden="" >Date1</th>
                                                <th hidden="">Cheque1#</th>
                                                <th hidden="">Payee1</th>
                                                <th hidden="">Type1</th>   
                                                <th hidden="" style="text-align: right">Amount1</th> 
                                                <th hidden="">serial</th> 
                                                <th hidden="">row ID</th> 
                                            </tr>
                                        </thead>
                                        <tbody>

										<?php
										$i=0;
											$clearedCK	=	0;
											$unclearCK	=	0;
											
											foreach( $Previous_Recon['CheakDeposit_db']['Cheques'] as $row){
												$checked	=	0;
												foreach( $Previous_Recon['leave_CheakDeposit_db']['leave_cheaks'] as $rowz){
													
													if((($rowz->chkSerial==$row->serial AND $row->type=="CHK") OR ($rowz->jrnlSerial==$row->serial  AND $row->type=="GENJRNL") OR ($rowz->billSerial==$row->serial AND $row->type=="BILLPMT") ) AND $rowz->ticked=="T"){
														$checked=1;
														//$unclearCK	+=	$row->amount;
														//$clearedCK	+=	$row->amount;
													}else{
														//$unclearCK	+=	$row->amount;
													}
													
												}
												
												if($checked==1){
													$clearedCK	+=	$row->amount;	
													$unclearCK	+=	$row->amount;
												}else{
													$unclearCK	+=	$row->amount;
												}
												
												$dateYear	=	explode(" ",$row->date);
												$dateYear	=	$dateYear[0];
												?>
											<tr>
                                                <td class='col-xs-0' style='max-width: 0px'   id='chk_credit_td<?php echo $i;?>'> <input type='checkbox'   <?php if($checked==1){echo "checked";}?>    name='chk_credit<?php echo $i;?>' id='chk_credit<?php echo $i;?>' onchange='calculateCreditAmount("<?php echo $i;?>")' ></td>
                                                <td class='col-xs-2' id='date_credit_td<?php echo $i;?>'><?php echo $dateYear; ?></td>
                                                <td class='col-xs-1' id='cheqe_credit_td<?php echo $i;?>'><?php echo $row->chkNo; ?></td>
                                                <td class='col-xs-4' id='payee_credit_td<?php echo $i;?>'><?php echo $row->payee; ?></td>
                                                <td class='col-xs-2' id='type_credit_td<?php echo $i;?>'><?php echo $row->type; ?></td>
                                                <td class='col-xs-2'  style='text-align: right' id='amount_credit_td<?php echo $i;?>'><?php echo number_format($row->amount,2); ?></td>
                                                <td hidden='' id='date_credit_td_sv<?php echo $i;?>' ><input type='text' hidden=''  value='<?php echo $dateYear; ?>' class='form-control-sm' name='date_credit_txt<?php echo $i;?>' id='date_credit_txt<?php echo $i;?>' style='width: 75px;text-align: right;'> </td>
                                                <td hidden='' id='cheqe_credit_td_sv<?php echo $i;?>'><input type='text' hidden='' value='<?php echo $row->chkNo; ?>' class='form-control-sm' name='cheqe_creditNo_txt<?php echo $i;?>' id='cheqe_creditNo_txt<?php echo $i;?>' > </td>
                                                <td hidden='' id='payee_credit_td_sv<?php echo $i;?>' ><input type='text' hidden=''  value='<?php echo $row->payee; ?>' class='form-control-sm' name='payee_credit_txt<?php echo $i;?>' id='payee_credit_txt<?php echo $i;?>' > </td>
                                                <td hidden='' id='type_credit_td_sv<?php echo $i;?>' ><input type='text'  hidden='' value='<?php echo $row->type; ?>' class='form-control-sm' name='type_credit<?php echo $i;?>' id='type_credit<?php echo $i;?>' > </td>
                                                <td hidden='' id='amount_credit_td_sv<?php echo $i;?>' ><input type='text' hidden='' value='<?php echo $row->amount; ?>' class='form-control-sm' name='amount_credit_txt<?php echo $i;?>' id='amount_credit_txt<?php echo $i;?>' > </td>
                                                <td hidden='' id='serialNo_credit_td_sv<?php echo $i;?>' ><input  type='text' hidden=''  value='<?php echo $row->serial; ?>' class='form-control-sm' name='serialNo_credit<?php echo $i;?>' id='serialNo_credit<?php echo $i;?>'  > </td>
                                                <td hidden='' id='rowID_credit_td_sv<?php echo $i;?>' ><input  type='text' hidden=''  value='<?php echo $i;?>' class='form-control-sm' name='rowID_credit<?php echo $i;?>' id='rowID_credit<?php echo $i;?>'  > </td>
                                                </tr>
											<?php $i++;} ?>
										</tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-sm-3 pull-right " >
                        <div class="col-sm-12">
                            <br/><br/>
                            <div class="">
                                <div class="form-group-sm col-sm-12">
                                    <label for="cleared_pay"  class=" control-label ">Cleared Payments&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input  type="text" class="form-control" readonly="" value="<?PHP echo number_format($clearedCK,2);//$Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->clearedBal;?>" style="text-align:right" name="cleared_pay" id="cleared_pay" onblur="ConvertDecimalPoint('cleared_pay')" >
                                    <?php echo form_error('cleared_pay'); ?>
                                    <!--</div>-->
                                </div> 
                                <div class="form-group-sm col-sm-12">
                                    <label for="un_cleared_pay"  class=" control-label ">UnCleared Payments&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align:right" value="<?PHP echo number_format($unclearCK,2);//$Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->clearedBal;?>" readonly="" name="un_cleared_pay" id="un_cleared_pay" onblur="ConvertDecimalPoint('un_cleared_pay')" >
                                    <?php echo form_error('un_cleared_pay'); ?>
                                    <!--</div>-->
                                </div>

                            </div>
                            <div class="">
                                <div class="form-group-sm col-sm-12">
                                    <label for="clearedDeposit"  class=" control-label ">Cleared Deposit&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align:right" readonly="" value="<?php echo number_format($clearedDP,2); ?>" name="clearedDeposit" id="clearedDeposit" onblur="ConvertDecimalPoint('clearedDeposit')" >
                                    <?php echo form_error('clearedDeposit'); ?>
                                    <!--</div>-->
                                </div> 
                                <div class="form-group-sm col-sm-12">
                                    <label for="un_clearedDeposit"  class=" control-label ">UnCleared Deposit&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align:right" readonly="" name="un_clearedDeposit" value="<?php echo  number_format($unclearDP,2); ?>" id="un_clearedDeposit" onblur="ConvertDecimalPoint('un_clearedDeposit')"  >
                                    <?php echo form_error('qty'); ?>
                                    <!--</div>-->
                                </div>

                            </div>
                            <div class="">
                                <div class="form-group-sm col-sm-12">
                                    <label for="cleard_balance"  class=" control-label ">Cleared Balance&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align:right" readonly="" name="cleard_balance" id="cleard_balance" onblur="ConvertDecimalPoint('cleard_balance')"  >
                                    <?php echo form_error('cleard_balance'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group-sm col-sm-12">
                                    <label for="bankAccBalance"  class=" control-label ">Bank Account Balance&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align:right" readonly="" name="bankAccBalance" id="bankAccBalance" onblur="ConvertDecimalPoint('bankAccBalance')"  value="<?PHP echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->endingBal;?>" >
                                    <?php echo form_error('bankAccBalance'); ?>
                                    <!--</div>-->
                                </div>

                            </div>


                            <div class="">
                                <div class="form-group-sm col-sm-12"> 
                                    <label for="lblNoOfCheaks" id="lblNoOfCheaks" class="col-sm- control-label">&nbsp;</label>
                                </div>
                            </div>
                            <div class="">
                                <div class="form-group-sm col-sm-12"> 
                                    <label for="lblNoOfDeposits" id="lblNoOfDeposits" class="col-sm- control-label">&nbsp;</label>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-sm-12">

                        <div class="col-sm-3"></div>
                        <div class="col-sm-3"></div>

                    </div>



                </div>

                <!--=========End Table footer============-->
                <div class="" >
                    <div  class="col-sm-12 pull-left" style="">
                        <div class="col-sm-8 btn-toolbar pull-right " >                            
                            <button type="submit" value="leave_Save" name="leave_Save" class="btn btn-danger pull-right "><i class="fa fa-eraser"></i> Leave & Save</button>

                            <?php if ($undoLastReconcil) { ?>
                                <button type="button" onclick="CALL_Undo_Last_Reconciliation_AlertModel()" value="undoLast_reconcil" name="undoLast_reconcil" class="btn btn-warning pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Undo last reconciliation</button>
                            <?php } else {
                                ?>
                                <button type="submit" onclick="alert('i am dissabled');" disabled="" value="undoLast_reconcil" name="undoLast_reconcil" class="btn btn-warning pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Undo last reconciliation</button>
                            <?php }
                            ?>
                            <button type="submit"  value="reconcil_now" name="reconcil_now" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Reconciliation Now</button>
                            <button type="button"  onclick="showModify();" class="btn bg-purple pull-right  "><i class="fa fa-refresh" style="position: static"></i>Modify</button>
                        </div>
                    </div>
                </div>
                <!--==================================================================================Models====================================-->
                <div class="modal fade" data-backdrop="static"  id="model_Undo_alert_Reconcil">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background-color: #46b8da">
                                <button type="button" class="close" data-dismiss="modal" hidden="" aria-hidden="false">×</button>
                                <h4 class="modal-title">Info!</h4>
                            </div>
                            <div class="modal-body ">
                                <center>   <p>Undoing a previous reconciliation also removes the cleared status of all its transactions.\n You will need to reconcile your previous statement again.</p></center>
                            </div>
                            <div class="modal-footer">
                                <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                <button type="button" class="btn btn-primary" onclick="Undo_Last_Reconciliation()">Yes</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->

                <div class="modal fade" data-backdrop="static"  id="model_Undo_alert_Reconcil_compleate">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background-color: #46b8da">
                                <button type="button" class="close" data-dismiss="modal" hidden="" aria-hidden="false">×</button>
                                <h4 class="modal-title">Info!</h4>
                            </div>
                            <div class="modal-body ">
                                <center>   <p>Undo Previous Reconciliation has completed</p></center>
                            </div>
                            <div class="modal-footer">
                                <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                <button type="button" class="btn btn-primary" data-dismiss="modal">ok</button>
                                <!--<button type="button" class="btn btn-danger" data-dismiss="modal">No</button>-->
                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->




                <!--==================================================================================Models====================================-->
                <!--// this hidden field data set for when we use this two hiren fiels value grid in model-->
                <input type="hidden"   class="form-control"  name="rowCountChque" id="rowCountChque" >   
                <input type="hidden" value=""  class="form-control"  name="rowCountDeposit" id="rowCountDeposit">   
                <input type="hidden" value=""  class="form-control"  name="bank_currency" id="bank_currency">   
                <input type="hidden" value=""  class="form-control"  name="count_credit" id="count_credit">   
                <input type="hidden" value=""  class="form-control"  name="count_deposit" id="count_deposit">   
                <!--</div>-->
            </form>  
            <!--</div>-->


            <script>


                function showModify()
                {
                    $("#myModal").modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                }
                function showSuccessMessage()
                {
                    document.getElementById("errormodal2").innerHTML = "Reconciled Successfully. Do you want to proceed with New Reconciliation";
                    $("#errorModal2").modal("show");

                }
				
				function calcAll(){
					var chequesAndPayments_tbl_Size = $('#chequesAndPayments_tbl tbody tr').length;
                    var depositsAndOtherCred_tbl_Size = $('#depositsAndOtherCredits_tbl tbody tr').length;
					 
					for(var i=0;i<chequesAndPayments_tbl_Size;i++){
						if(document.getElementById("chk_credit"+i).checked==true){
							calculateCreditAmount(i);
						}	
					}
					
					for(var i=0;i<depositsAndOtherCred_tbl_Size;i++){
						if(document.getElementById("chk_deposit"+i).checked==true){
							calculateDepositAmount(i);
						}
					}
					
					
					
					
			//		fill_CheakPayments_and_DepositCredits_Grids();
					//calculateCreditAmount
					
				}

                $(document).ready(function () {
                    
                    var saveSuccess = '<?php echo $saveSuccess; ?>';
                    if (saveSuccess == '') {
                        showSuccessMessage();
//                    showModify();
//                    alert('first');
                    } else {

//                    alert('insert one');
                    }

//                    $("#myModal").modal({
//                        backdrop: 'static',
//                        keyboard: false
//                    })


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
                    var bankAccount = '<?php echo $Previous_Recon['CheakDeposit_db']['leaveHeaderData'][0]->accName;?>';
					
                    //fill_CheakPayments_and_DepositCredits_Grids(bankAccount);

                    //                    $('#depositsAndOtherCredits_tbl').dataTable({
                    //                        border - color: black;
                    //                    });
					calcAll();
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
                    document.getElementById('lblLastReconciliation_model').innerHTML = '';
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

                        if (endingBalance > 0 || endingBalance < 0) {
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

//                                    $('#chequesAndPayments_tbl').html('');
                                    $("#chequesAndPayments_tbl tbody tr").remove();
                                    $("#depositsAndOtherCredits_tbl tbody tr").remove();
//                                    $('#depositsAndOtherCredits_tbl').html('');

                                    for (var i = 0; i < cheaksRowCount; i++) {
                                        totalAmountOfAllCheaks += parseFloat((json_value['ChequesAndPayments'][i]['amount']).replace(/[^0-9-.]/g, ''));
//                                        totalAmountOfAllCheaks += parseFloat(json_value['ChequesAndPayments'][i]['amount']);

                                        var myString = json_value['ChequesAndPayments'][i]['date'];
                                        var dateYear = myString.slice(0, 10);
                                        var creditStr = "<tr>" +
                                                "<td class='col-xs-0' style='max-width: 0px'   id='chk_credit_td" + i + "'> <input type='checkbox'    name='chk_credit" + i + "' id='chk_credit" + i + "' onchange='calculateCreditAmount(" + i + ")' ></td>" +
                                                " <td class='col-xs-2' id='date_credit_td" + i + "'>" + dateYear + "</td>" +
                                                "<td class='col-xs-1' id='cheqe_credit_td" + i + "'>" + json_value['ChequesAndPayments'][i]['chkNo'] + "</td>" +
                                                "<td class='col-xs-4' id='payee_credit_td" + i + "'>" + json_value['ChequesAndPayments'][i]['payee'] + "</td>" +
                                                "<td class='col-xs-2' id='type_credit_td" + i + "'>" + json_value['ChequesAndPayments'][i]['type'] + "</td>" +
                                                "<td class='col-xs-2'  style='text-align: right' id='amount_credit_td" + i + "'>" + accounting.formatNumber(json_value['ChequesAndPayments'][i]['amount'], 2, ",") + "</td>" +
                                                //hidden=''
                                                "<td hidden='' id='date_credit_td_sv" + i + "' ><input type='text' hidden=''  value='" + dateYear + "' class='form-control-sm' name='date_credit_txt" + i + "' id='date_credit_txt" + i + "' style='width: 75px;text-align: right;'> </td>" +
                                                "<td hidden='' id='cheqe_credit_td_sv" + i + "'><input type='text' hidden='' value='" + json_value['ChequesAndPayments'][i]['chkNo'] + "' class='form-control-sm' name='cheqe_creditNo_txt" + i + "' id='cheqe_creditNo_txt" + i + "' > </td>" +
                                                "<td hidden='' id='payee_credit_td_sv" + i + "' ><input type='text' hidden=''  value='" + json_value['ChequesAndPayments'][i]['payee'] + "' class='form-control-sm' name='payee_credit_txt" + i + "' id='payee_credit_txt" + i + "' > </td>" +
                                                "<td hidden='' id='type_credit_td_sv" + i + "' ><input type='text'  hidden='' value='" + json_value['ChequesAndPayments'][i]['type'] + "' class='form-control-sm' name='type_credit" + i + "' id='type_credit" + i + "' > </td>" +
                                                "<td hidden='' id='amount_credit_td_sv" + i + "' ><input type='text' hidden='' value='" + accounting.formatNumber(json_value['ChequesAndPayments'][i]['amount'], 2, ",") + "' class='form-control-sm' name='amount_credit_txt" + i + "' id='amount_credit_txt" + i + "' > </td>" +
                                                "<td hidden='' id='serialNo_credit_td_sv" + i + "' ><input  type='text' hidden=''  value='" + json_value['ChequesAndPayments'][i]['serial'] + "' class='form-control-sm' name='serialNo_credit" + i + "' id='serialNo_credit" + i + "'  > </td>" +
                                                "<td hidden='' id='rowID_credit_td_sv" + i + "' ><input  type='text' hidden=''  value='" + i + "' class='form-control-sm' name='rowID_credit" + i + "' id='rowID_credit" + i + "'  > </td>" +
                                                "</tr>";
                                        $('#chequesAndPayments_tbl tbody').append(creditStr);
                                        document.getElementById('un_cleared_pay').value = '';
                                    }
//                                    alert(accounting.formatNumber(totalAmountOfAllCheaks, 2, ","));
//                                    document.getElementById('un_cleared_pay').value = accounting.formatNumber(totalAmountOfAllCheaks, 2, ",");
                                    $('#un_cleared_pay').val(accounting.formatNumber(totalAmountOfAllCheaks, 2, ","));

                                    for (var j = 0; j < depositRowCount; j++) {
//                                        totalAmountOfAllDeposits += parseFloat(json_value['DepositsAndOtherCredits'][j]['amount']);

                                        totalAmountOfAllDeposits += parseFloat((json_value['DepositsAndOtherCredits'][j]['amount']).replace(/[^0-9-.]/g, ''));
                                        var depositStr = "<tr >" +
                                                "<td class='col-xs-0' style='max-width: 20px' id='chk_deposit_td" + j + "'> <input style='max-width: 20px' type='checkbox' value='deposit" + j + "'   class='checkbox ' name='chk_deposit" + j + "' id='chk_deposit" + j + "' onchange='calculateDepositAmount(" + j + ")' ></td>" +
                                                " <td class='col-xs-2'  id='date_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['date'] + "</td>" +
                                                "<td class='col-xs-1'  id='cheqe_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['chkNo'] + "</td>" +
                                                "<td class='col-xs-4'  id='payee_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['payee'] + "</td>" +
                                                "<td class='col-xs-2'  id='type_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['type'] + "</td>" +
                                                "<td class='col-xs-2'  style='text-align: right' id='amount_deposit_td" + j + "'>" + accounting.formatNumber(json_value['DepositsAndOtherCredits'][j]['amount'], 2, ",") + "</td>" +
                                                "<td hidden='' id='date_deposit_td_sv" + j + "' ><input type='text' hidden='' value='" + json_value['DepositsAndOtherCredits'][j]['date'] + "' class='form-control-sm' name='date_dep_txt" + j + "' id='date_dep_txt" + j + "' > </td>" +
                                                "<td hidden='' id='cheqe_deposit_td" + j + "'><input hidden='' type='text' hidden='' value='" + json_value['DepositsAndOtherCredits'][j]['chkNo'] + "' class='form-control-sm' name='cheqe_depNo_txt" + j + "' id='cheqe_depNo_txt" + j + "' > </td>" +
                                                "<td hidden='' id='payee_deposit_td" + j + "' ><input type='text' hidden=''  value='" + json_value['DepositsAndOtherCredits'][j]['payee'] + "' class='form-control-sm' name='payee_dep_txt" + j + "' id='payee_dep_txt" + j + "' > </td>" +
                                                "<td hidden='' id='type_dep_td" + j + "' ><input type='text'  hidden='' value='" + json_value['DepositsAndOtherCredits'][j]['type'] + "' class='form-control-sm' name='type_dep" + j + "' id='type_dep" + j + "'> </td>" +
                                                "<td hidden='' id='amount_deposit_td" + j + "' ><input type='text' hidden='' value='" + accounting.formatNumber(json_value['DepositsAndOtherCredits'][j]['amount'], 2, ",") + "' class='form-control-sm' name='amount_dep_txt" + j + "' id='amount_dep_txt" + j + "' > </td>" +
                                                "<td hidden='' id='serialNo_dep_td" + j + "' ><input  type='text' hidden=''  value='" + json_value['DepositsAndOtherCredits'][j]['serial'] + "' class='form-control-sm' name='serialNo_dep" + j + "' id='serialNo_dep" + j + "' > </td>" +
                                                "<td hidden='' id='rowID_dep_td" + j + "' ><input  type='text' hidden=''  value='" + j + "' class='form-control-sm' name='rowID_dep" + j + "' id='rowID_dep" + j + "'  > </td>" +
//                                                "<td id='type_dep_td" + j + "' hidden=''><input type='text' hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['type'] +"' class='form-control-sm' name='type_dep"+ j +"' id='type_dep"+j+"' style='width: 75px;text-align: right;'> </td>"+
//                                                "<td id='serialNo_dep_td" + j + "' hidden=''><input type='text'  hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['serial'] +"' class='form-control-sm' name='serialNo_dep"+j+"' id='serialNo_dep"+j+"' style='width: 75px;text-align: right;' > </td>"+
                                                "</tr>";
                                        $('#depositsAndOtherCredits_tbl tbody').append(depositStr);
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
//                                alert(data);
                                if (data === 'dont have bigiming bal') {
                                    document.getElementById('biginingBalance').value = '0.00';
                                    document.getElementById('cleard_balance').value = '0.00';
                                } else {
                                    var json_value = JSON.parse(data);
                                    var biginingBalance = accounting.formatNumber(json_value[0]['bal'], 2, ",");
//                                    alert(biginingBalance);
//                                    if (isNaN(biginingBalance) || biginingBalance == '') {
//                                        biginingBalance = 0;
//                                        
//                                    }

                                    document.getElementById('biginingBalance').value = biginingBalance;
                                    document.getElementById('cleard_balance').value = biginingBalance;
                                    var LastReconcil = json_value[0]['date'];
                                    document.getElementById('lblLastReconciliation').innerHTML = 'Last reconciled on : ' + LastReconcil;
                                    document.getElementById('lblLastReconciliation').style.color = "Navy";

//                                    alert(LastReconcil);
                                    document.getElementById('lblLastReconciliation_model').innerHTML = 'Last reconciled on : ' + LastReconcil;
                                    document.getElementById('lblLastReconciliation_model').style.color = "black";

                                    var date = new Date(LastReconcil);
                                    var month = (date.getMonth()+ 2);
                                    var lastDay = new Date(date.getFullYear(),month , 0);

//                                    alert(lastDay.getFullYear() + '-0' + month + '-' + lastDay.getDate());
                                    document.getElementById('date').value=(lastDay.getFullYear() + '-0' + month + '-' + lastDay.getDate());


                                    return;

                                    document.getElementById('cleared_pay').value = '';
                                    document.getElementById('clearedDeposit').value = '';
                                    document.getElementById('un_cleared_pay').value = '';
                                    document.getElementById('un_clearedDeposit').value = '';
                                }
                            }
                        });
                    } else {
//                        $('#chequesAndPayments_tbl').html('');
                        $("#chequesAndPayments_tbl tbody tr").remove();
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
                function calculateCreditAmount(id) { //Cheaks Selected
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
                        noOfCheakSelect--;
                    }
                    document.getElementById('un_cleared_pay').value = accounting.formatNumber(unClearedPayments, 2, ",");
                    document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                    document.getElementById('cleared_pay').value = accounting.formatNumber(cleared_credit, 2, ",");
                    document.getElementById('cleard_balance').value = accounting.formatNumber(cleardReduceValue, 2, ",");
                    document.getElementById('lblNoOfCheaks').innerHTML = 'No.of Chqs : ' + noOfCheakSelect;
                    document.getElementById('lblNoOfCheaks').style.color = "Navy";
                    $('#count_credit').val(noOfCheakSelect);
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
//                    if (isNaN(beginigBal) || beginigBal == '') {
//                        beginigBal = 0;
//
//                    }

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
//                        alert(clearBalance);
                        beginigBal -= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                        $('#selectAll_deposit').attr('checked', false);
                        numberOfDepositSelect--;
                        clearBalance = 0;
                        

                    }
                    document.getElementById('cleard_balance').value = '';
                    document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                    document.getElementById('un_clearedDeposit').value = accounting.formatNumber(unClearedDeposits, 2, ",");
                    document.getElementById('cleard_balance').value = accounting.formatNumber(beginigBal, 2, ",");
                    document.getElementById('clearedDeposit').value = accounting.formatNumber(cleared_deposit, 2, ",");
                    document.getElementById('lblNoOfDeposits').innerHTML = 'No.of Deposits : ' + numberOfDepositSelect;
                    $('#count_deposit').val(numberOfDepositSelect);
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
                    if (isNaN(beginigBal) || beginigBal == '') {
                        beginigBal = 0;

                    }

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
                        $('#count_deposit').val(numberOfDepositSelect);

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
                        $('#count_deposit').val(numberOfDepositSelect);
                        all_depositAmount = 0;
                    }
                }
                var all_creditAmount = 0;
                var clearedPay = 0;
                function calculateteAllCreditAmount() {
                    unClearedPayments = document.getElementById('un_cleared_pay').value;
                    unClearedPayments = parseFloat(unClearedPayments.replace(/[^0-9-.]/g, ''));
                    noOfCheakSelect = 0;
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
                        $('#count_credit').val(noOfCheakSelect);

                    } else {
                        document.getElementById('cleared_pay').value = '';
                        cleared_credit = all_creditAmount;
                        noOfCheakSelect = 0;
                        document.getElementById('lblNoOfCheaks').innerHTML = 'Number of Cheaks Selected : ' + noOfCheakSelect;
                        document.getElementById('lblNoOfCheaks').style.color = "Navy";
                        $('#count_credit').val(noOfCheakSelect);
                        cleardReduceValue = cleardReduceValue + clearedPay;
                        unClearedPayments = unClearedPayments + clearedPay;
                        balanceDifference = balanceDifference - clearedPay;
                        document.getElementById('cleard_balance').value = '';
                        document.getElementById('cleard_balance').value = accounting.formatNumber(cleardReduceValue, 2, ",");
                        document.getElementById('balanceDiff').value = accounting.formatNumber(balanceDifference, 2, ",");
                        document.getElementById('un_cleared_pay').value = accounting.formatNumber(unClearedPayments, 2, ",");
                        all_creditAmount = 0;
                        noOfCheakSelect--;
                    }
                }
                function getBalanceDeffrent() {
                    var BeginningBal = document.getElementById('biginingBalance').value;
                    var EndingBal = document.getElementById('endBalance').value;

                    BeginningBal = parseFloat(BeginningBal.replace(/[^0-9-.]/g, ''));
                    EndingBal = parseFloat(EndingBal.replace(/[^0-9-.]/g, ''));
                    var result = EndingBal - BeginningBal;
                    document.getElementById('balanceDiff').value = accounting.formatNumber(result, 2, ",");

                    document.getElementById('bankAccBalance').value = accounting.formatNumber(EndingBal, 2, ",");
                }
                function Undo_Last_Reconciliation() {
                    $('#model_Undo_alert_Reconcil').modal('hide');
                    $.ajax({
                        url: '<?php echo base_url("Bank_reconciliation_control/Undo_Last_Reconciliation "); ?>',
                        type: 'POST',
                        data: {
//                            "bankAccount": bankAccount,
                        },
                        success: function (data) {
                            if (data === 'Undo Previous Reconciliation failed') {
                                alert('Undo Previous Reconciliation failed');
                            } else if (data === 'Undo Previous Reconciliation has completed.') {
//                                alert('Undo Previous Reconciliation has completed.');
                                $('#model_Undo_alert_Reconcil_compleate').modal('show');
                            }
                        }
                    });
                }
                function CALL_Undo_Last_Reconciliation_AlertModel() {
                    $('#model_Undo_alert_Reconcil').modal('show');

                }

                function hideTransactions_endDate() {
                    var totalAmountOfAllCheaks = 0; // this total AmountOf AllCheaks will set in UnCleared Payments  text Box
                    var totalAmountOfAllDeposits = 0; //this total AmountOf AllDeposits will set in UnCleared Deposit  text Box
                    var date = $("#date").val();
                    var bankAccount = $("#bankAcc").val();
                    if ($("#hideTransac_chk").is(":checked")) {
                        $.ajax({
                            url: '<?php echo base_url("Bank_reconciliation_control/hideTransactions_endDate_chkIs_cheaked "); ?>',
                            type: 'POST',
                            data: {
                                "date": date,
                                "bankAccount": bankAccount,
                            },
                            success: function (data) {
                                $("#chequesAndPayments_tbl tbody tr").remove();
                                $("#depositsAndOtherCredits_tbl tbody tr").remove();

//                                $('#chequesAndPayments_tbl').html('');
//                                $('#depositsAndOtherCredits_tbl').html('');
//                                alert(data);
                                if (data !== '') {
                                    var json_value = JSON.parse(data);
                                    var cheaksRowCount = json_value['ChequesAndPayment_RW'];
                                    var depositRowCount = json_value['DepositsAndOtherCredits_RW'];
//                                    var table = document.getElementById("depositsAndOtherCredits_tbl");

                                    $('#rowCountChque').val(cheaksRowCount);// this hidden field data set for when we use this two hiren fiels value grid in model
                                    $('#rowCountDeposit').val(depositRowCount);

//                                    $('#chequesAndPayments_tbl').html('');
//                                    $('#depositsAndOtherCredits_tbl').html('');

                                    for (var i = 0; i < cheaksRowCount; i++) {
                                        totalAmountOfAllCheaks += parseFloat((json_value['ChequesAndPayment'][i]['amount']).replace(/[^0-9-.]/g, ''));
//                                        totalAmountOfAllCheaks += parseFloat(json_value['ChequesAndPayments'][i]['amount']);

                                        var myString = json_value['ChequesAndPayment'][i]['date'];
                                        var dateYear = myString.slice(0, 10);
                                        var creditStr = "<tr>" +
                                                "<td  style='max-width: 20px'  id='chk_credit_td" + i + "'> <input type='checkbox' value='Cheq" + i + "'   class='checkbox form-control-sm' name='chk_credit" + i + "' id='chk_credit" + i + "' onchange='calculateCreditAmount(" + i + ")' ></td>" +
                                                " <td  id='date_credit_td" + i + "'>" + dateYear + "</td>" +
                                                "<td id='cheqe_credit_td" + i + "'>" + json_value['ChequesAndPayment'][i]['chkNo'] + "</td>" +
                                                "<td id='payee_credit_td" + i + "'>" + json_value['ChequesAndPayment'][i]['payee'] + "</td>" +
                                                "<td id='type_credit_td" + i + "'>" + json_value['ChequesAndPayment'][i]['type'] + "</td>" +
                                                "<td style='text-align: right' id='amount_credit_td" + i + "'>" + accounting.formatNumber(json_value['ChequesAndPayment'][i]['amount'], 2, ",") + "</td>" +
                                                //hidden=''
                                                "<td hidden='' id='date_credit_td_sv" + i + "' ><input type='text' hidden='' value='" + dateYear + "' class='form-control-sm' name='date_credit_txt" + i + "' id='date_credit_txt" + i + "' style='width: 75px;text-align: right;'> </td>" +
                                                "<td hidden='' id='cheqe_credit_td_sv" + i + "'><input type='text' hidden='' value='" + json_value['ChequesAndPayment'][i]['chkNo'] + "' class='form-control-sm' name='cheqe_creditNo_txt" + i + "' id='cheqe_creditNo_txt" + i + "' > </td>" +
                                                "<td hidden='' id='payee_credit_td_sv" + i + "' ><input type='text' hidden=''  value='" + json_value['ChequesAndPayment'][i]['payee'] + "' class='form-control-sm' name='payee_credit_txt" + i + "' id='payee_credit_txt" + i + "' > </td>" +
                                                "<td hidden='' id='type_credit_td_sv" + i + "' ><input type='text'  hidden='' value='" + json_value['ChequesAndPayment'][i]['type'] + "' class='form-control-sm' name='type_credit" + i + "' id='type_credit" + i + "' > </td>" +
                                                "<td hidden='' id='amount_credit_td_sv" + i + "' ><input type='text' hidden='' value='" + accounting.formatNumber(json_value['ChequesAndPayment'][i]['amount'], 2, ",") + "' class='form-control-sm' name='amount_credit_txt" + i + "' id='amount_credit_txt" + i + "' > </td>" +
                                                "<td hidden='' id='serialNo_credit_td_sv" + i + "' ><input  type='text' hidden=''  value='" + json_value['ChequesAndPayment'][i]['serial'] + "' class='form-control-sm' name='serialNo_credit" + i + "' id='serialNo_credit" + i + "'  > </td>" +
                                                "<td hidden='' id='rowID_credit_td_sv" + i + "' ><input  type='text' hidden=''  value='" + i + "' class='form-control-sm' name='rowID_credit" + i + "' id='rowID_credit" + i + "'  > </td>" +
                                                "</tr>";
                                        $('#chequesAndPayments_tbl tbody').append(creditStr);
                                        document.getElementById('un_cleared_pay').value = '';
                                    }
//                                    alert(accounting.formatNumber(totalAmountOfAllCheaks, 2, ","));
//                                    document.getElementById('un_cleared_pay').value = accounting.formatNumber(totalAmountOfAllCheaks, 2, ",");
                                    $('#un_cleared_pay').val(accounting.formatNumber(totalAmountOfAllCheaks, 2, ","));

                                    for (var j = 0; j < depositRowCount; j++) {
//                                        totalAmountOfAllDeposits += parseFloat(json_value['DepositsAndOtherCredits'][j]['amount']);

                                        totalAmountOfAllDeposits += parseFloat((json_value['DepositsAndOtherCredits'][j]['amount']).replace(/[^0-9-.]/g, ''));
                                        var depositStr = "<tr >" +
                                                "<td  style='max-width: 20px' id='chk_deposit_td" + j + "'> <input type='checkbox' value='deposit" + j + "'   class='checkbox form-control-sm' name='chk_deposit" + j + "' id='chk_deposit" + j + "' onchange='calculateDepositAmount(" + j + ")' ></td>" +
                                                " <td id='date_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['date'] + "</td>" +
                                                "<td id='cheqe_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['chkNo'] + "</td>" +
                                                "<td id='payee_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['payee'] + "</td>" +
                                                "<td id='type_deposit_td" + j + "'>" + json_value['DepositsAndOtherCredits'][j]['type'] + "</td>" +
                                                "<td style='text-align: right' id='amount_deposit_td" + j + "'>" + accounting.formatNumber(json_value['DepositsAndOtherCredits'][j]['amount'], 2, ",") + "</td>" +
                                                "<td hidden='' id='date_deposit_td_sv" + j + "' ><input type='text' hidden='' value='" + json_value['DepositsAndOtherCredits'][j]['date'] + "' class='form-control-sm' name='date_dep_txt" + j + "' id='date_dep_txt" + j + "' > </td>" +
                                                "<td hidden='' id='cheqe_deposit_td" + j + "'><input type='text' hidden='' value='" + json_value['DepositsAndOtherCredits'][j]['chkNo'] + "' class='form-control-sm' name='cheqe_depNo_txt" + j + "' id='cheqe_depNo_txt" + j + "' > </td>" +
                                                "<td hidden='' id='payee_deposit_td" + j + "' ><input type='text' hidden=''  value='" + json_value['DepositsAndOtherCredits'][j]['payee'] + "' class='form-control-sm' name='payee_dep_txt" + j + "' id='payee_dep_txt" + j + "' > </td>" +
                                                "<td hidden='' id='type_dep_td" + j + "' ><input type='text'  hidden='' value='" + json_value['DepositsAndOtherCredits'][j]['type'] + "' class='form-control-sm' name='type_dep" + j + "' id='type_dep" + j + "'> </td>" +
                                                "<td hidden='' id='amount_deposit_td" + j + "' ><input type='text' hidden='' value='" + accounting.formatNumber(json_value['DepositsAndOtherCredits'][j]['amount'], 2, ",") + "' class='form-control-sm' name='amount_dep_txt" + j + "' id='amount_dep_txt" + j + "' > </td>" +
                                                "<td hidden='' id='serialNo_dep_td" + j + "' ><input  type='text' hidden=''  value='" + json_value['DepositsAndOtherCredits'][j]['serial'] + "' class='form-control-sm' name='serialNo_dep" + j + "' id='serialNo_dep" + j + "' > </td>" +
                                                "<td hidden='' id='rowID_dep_td" + j + "' ><input  type='text' hidden=''  value='" + j + "' class='form-control-sm' name='rowID_dep" + j + "' id='rowID_dep" + j + "'  > </td>" +
//                                                "<td id='type_dep_td" + j + "' hidden=''><input type='text' hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['type'] +"' class='form-control-sm' name='type_dep"+ j +"' id='type_dep"+j+"' style='width: 75px;text-align: right;'> </td>"+
//                                                "<td id='serialNo_dep_td" + j + "' hidden=''><input type='text'  hidden='' value='"+ json_value['DepositsAndOtherCredits'][j]['serial'] +"' class='form-control-sm' name='serialNo_dep"+j+"' id='serialNo_dep"+j+"' style='width: 75px;text-align: right;' > </td>"+
                                                "</tr>";
                                        $('#depositsAndOtherCredits_tbl tbody').append(depositStr);
                                    }
//                                    alert(totalAmountOfAllDeposits);
//                                    document.getElementById('un_cleared_pay').value = '';
//                        document.getElementById('un_clearedDeposit').value = '';
//                                    document.getElementById('un_clearedDeposit').value = accounting.formatNumber(totalAmountOfAllDeposits, 2, ",");
                                    $('#un_clearedDeposit').val(accounting.formatNumber(totalAmountOfAllDeposits, 2, ","));


                                }
                            }
                        });
                    } else {
//                         $('#chequesAndPayments_tbl').html('');
//                                    $('#depositsAndOtherCredits_tbl').html('');
//                        alert('Un cheak');
                        fill_CheakPayments_and_DepositCredits_Grids();
                    }


                }

            </script>


            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
    </section><!-- /.content -->
</div> <!--/.box  comment By Dilan-->
<div id="errorModal2" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"> Information </h4>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: center;">
                <p></p>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="showModify();" class="btn btn-info" data-dismiss="modal">Yes</button>
                <button type="button"  class="btn btn-default" data-dismiss="modal">No</button>
            </div>
        </div>

    </div>
</div>
<!--</div>--> 
<!--/.content-wrapper--> 