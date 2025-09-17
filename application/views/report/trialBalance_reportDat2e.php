<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Trial Balance Report
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border"> 
                <h5 class=" box-title col-sm-11">
                    <?php 
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) { ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                    <?php 
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                        <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php $this->session->set_flashdata("error_msg", "");
                    } ?>
                <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body well">
                <!--***********************Start creating your amazing application!**********************-->
                <div class="box box-primary col-sm-10">
                    <div class="box-header with-border">
                        <!--<h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <div class="panel panel-primary">
                        <div class="panel-heading"><h4->Filter Panel</h4-></div>
                        <div class="panel-body">
                            <form class="form-horizontal" action="<?php echo base_url('Report/submitTrialBalanceReport'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="date" class="col-sm-4 control-label"> Date: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $date; ?>"data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('date'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div>
                                <!--/.box-footer-->
                            </form>
                        <!--<hr>-->
                        </div>                        
                    </div> 
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body">
                                <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center" >Account Name</th>
                                            <th style="text-align: center" >Debit</th>
                                            <th style="text-align: center" >Credit</th>
                                            <th style="text-align: center" >Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0; 
                                        $debit;
                                        $credit;
                                        $amount;

                                        $mainCredit=0;
                                        $mainDebit=0;
    //                                    $count = count($table_data);
										
										$new_array= array();
										$b=0;
										
										$sort[0]="Bank";
										$sort[1]="Account Receivable";
										$sort[2]="Other Current Asset";
										$sort[3]="Fixed Asset";
										$sort[4]="Account Payable";
										$sort[5]="Other Current Liability";
										$sort[6]="Income";
										$sort[7]="Long Term Liability";
										$sort[8]="Equity";
										$sort[9]="Cost of Goods Sold";
										$sort[10]="Expense";
										$sort[11]="Other Income";
										$sort[12]="Other Expense";
										$sort[13]="Other Asset";

										
										for($p=0;$p<14;$p++){
										foreach ($table_data as $row){
											if($row->accountType!=""){
												
											if($row->accountType==$sort[$p]){
											$new_array[$b]->accountName=$row->accountName;
											$new_array[$b]->accountSubName=$row->accountSubName;
											$new_array[$b]->accountType=$row->accountType;
											$new_array[$b]->accounttype=$row->accounttype;
											$new_array[$b]->other1=$row->other1;
											$row->accountType="";
											
											$b++;
											}
											}
                                                                                    }
										}
								
                                        if (!empty($new_array)) {
                                            foreach ($new_array as $t_data) {
//                                                $amount=0;
//                                                $debit = 0;
//                                                $credit=0;

                                                $amount = $t_data->other1;
                                                if($amount < 0){
                                                    $credit = ($amount * -1);
                                                    $credit = number_format($credit,'2','.',',');
                                                    $debit = '';
                                                    $mainCredit += $amount;
                                                }    
                                                else{
                                                    $debit = $amount;
                                                    $debit = number_format($debit,'2','.',',');
                                                    $credit= '';
                                                    $mainDebit += $amount;
                                                }    

                                            ?>
                                            <tr>
                                                <td ><?php echo $t_data->accountSubName; ?></td>
                                                <td style="text-align: right" ><?php echo $debit; ?></td>
                                                <td style="text-align: right" ><?php echo $credit; ?></td>
                                                   <td class="text-blue text-right">     
                                                       <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                           <input type="hidden" name="view_report" value="view_report" >
                                                           <input type="hidden" name="dates" value="All" >
                                                           <input type="hidden" name="from" value="1900-01-01" >
                                                           <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                           <input type="hidden" name="filter" value="<?php echo $t_data->accountSubName; ?>" >
                                                           
                                                      <!--<a type="button" href="<?php echo base_url( 'Bill_Controll/selectUpdate'). '/' .$list->SerialNo; ?>"><i class="fa fa-hand-o-up "></i></a>-->
                                                <!--<a type="button" href="<?php echo base_url('Transactionbyacc/selectView') . '?name=' . $t_data->accountSubName; ?>" target="_blank"><i class="fa fa-hand-o-up "></i></a>-->
                                                           <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                      </form>  
                                                  </td>
                                            </tr>

                                            <?php


                                        } ?>
                                                <tr>
                                                    <td style="text-align: center" colspan="4"></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center" ><b>Final Total</b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($mainDebit,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format(($mainCredit * -1),'2','.',','); ?></b></td>
                                                    <!--<td style="text-align: right"><b><?php echo number_format(($mainCredit * -1),'2','.',','); ?></b></td>-->
                                                    <td></td>
                                                </tr>
                                        <?php
                                    } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                </div><!-- /.box -->
                <!-- /.box -->

                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->