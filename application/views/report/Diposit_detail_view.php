<style>
.select2-container--default .select2-selection--single .select2-selection__arrow b{
    margin-top: 4px;
  }
  .select2-container--default .select2-selection--single
  {
    border: 1px solid rgba(0,0,0,0.2);
    border-radius: 4px;
    height: 34px;
    padding-top: 6px;
    padding-left: 1px;

  }
  span.select2.select2-container.select2-container--default {
      width: 100% !important;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow{
    top: -2px
  }
  .form-group-sm .form-control, .form-group .form-control, .form-control {
    padding: 6px !important;
    border-radius: 4px !important;
    height: 34px;
  }
@media (min-width: 992px) {
      .col-sm-2
      {
        width: 12.5%;
        padding: 0px 3px 0px 0px;
        *width: 12.5%;
      } 
    }
</style>
<div class="content-wrapper">
  <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Deposit Details
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="12"
      data-table-export-name="Deposit Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Deposit Details<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="12"
      data-table-export-name="Deposit Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Deposit Details<br>From - <?php echo $from ?> To - <?php echo $to ?>
      <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content" style="padding-top:10px;">
    <div class="sys-notifications">
      <?php
      $success_msg = $this->session->flashdata('success_msg');
      if (!empty($success_msg)) { ?>
        <div class="alert alert-info information col-md-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
          <i class="fa fa-thumbs-o-up fa-fw"></i>
          <?php echo $this->session->flashdata('success_msg'); ?>
        </div>
        <?php $this->session->set_flashdata("success_msg", "");
      } ?>
      <?php
      $error_msg = $this->session->flashdata('error_msg');
      if (!empty($error_msg)) { ?>
        <div class="alert alert-warning information col-md-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
          <i class="fa fa-thumbs-o-down fa-fw"></i>
          <?php echo $this->session->flashdata('error_msg'); ?>
        </div>
        <?php $this->session->set_flashdata("error_msg", "");
      } ?>
    </div>
    <div class="panel panel-primary">
      <div class="">
        <div class="">
          <div class="">
            <form class="form-horizontal" action="<?php echo base_url('Report_5/submit_diposit_detail'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Dates</label>
                    <div class="col-sm-12">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required selectize">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="from" class="col-sm-12"> From</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerFrom  required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> To</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerTo required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>
                <!-- <div class="col-sm-2 pull-right">
                  <div class="form-group">
                    <div class="col-md-12">
                      <div class=" input-group">
                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-search"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> -->
             
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Customer</label>
                    <div class="col-sm-12">
                      <select name="customer"  id="customer" class="form-control required selectize"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($customers)){
                          foreach($customers as $cus){ ?>
                            <option value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer )echo 'selected'; ?>  > <?php  echo $cus->cusName; ?></option>
                          <?php } } ?>
                      </select>
                      <?php echo form_error('customer'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="from" class="col-sm-12"> Class</label>
                    <div class="col-sm-12">
                      <select name="class"  id="class" class="form-control required selectize"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($classes) ){
                          foreach($classes as $cls){ ?>
                            <option value="<?php  echo $cls->className; ?>"  <?php if($cls->className == $class )echo 'selected'; ?>  > <?php  echo $cls->className; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('class'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> Site</label>
                    <div class="col-sm-12">
                      <select name="site"  id="site" class="form-control required selectize"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($sites) ){
                          foreach($sites as $site){ ?>
                            <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected )echo 'selected'; ?>  > <?php  echo $site->siteName; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('site'); ?>
                    </div>
                  </div>
                </div>

                <div class="col-sm-2 hidden">
                    <div class="form-group">
                        <label for="to" class="col-sm-12"> Accounts</label>
                        <div class="col-sm-12">
                            <select name="dipositAccount" id="dipositAccount" class="form-control required selectize">
                                <option value="All">All</option>
                                <?php foreach($dipositAccounts as $dipositAccount){ ?>
                                    <option value="<?php echo $dipositAccount->subName2; ?>" <?php if ($dipositAccount->subName2 == $dipositAccount_selected) echo 'selected'; ?>> <?php echo $dipositAccount->subName2; ?></option>
                                <?php } ?>
                            </select>
                            <?php echo form_error('site'); ?>
                        </div>
                    </div>
                  </div>
                                
                <div class="col-sm-2">
                    <div class="form-group"> 
                    <label class="control-label col-sm-12">Filter</label>
                    <div class="col-sm-12">
                        <select class="form-control" name="form_type" id="form_type">
                        <option value="All">All</option>
                        <option value="Deposit" <?php if($form_type=='Deposit'){ echo 'selected'; }?>>Deposit</option>
                        <option value="CusPayment" <?php if($form_type=='CusPayment'){ echo 'selected'; }?>>Customer Payment</option>
                        <option value="Cash_Invoice" <?php if($form_type=='Cash_Invoice'){ echo 'selected'; }?>>Cash Sales</option>
                        </select>
                    </div>
                    </div>
                </div>
                <!-- Search bar -->
                <div class="col-sm-2 pull-right">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> Search</label>
                    <div class="col-sm-12">
                      <!-- <div class="input-group"> -->
                        <input type="text"  data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-search"></i>
                        </div> -->
                      <!-- </div> -->
                    </div>
                  </div>
                </div>
              </div>
                    <div class="box-footer hide">
                      <div class="col-sm-4 btn-toolbar "></div>
                      <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                        <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                        <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                      </div>
                    </div>
                  </form>
                </div>
                <div class="">
                  <!-- <div class="panel-body well"> -->
                    <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
                      <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                        <thead>
                            <tr>
                                <th style="text-align: center">Type</th>
                                <th style="text-align: center">No</th>
                                <th style="text-align: center">Date</th>
                                <th style="text-align: center">Payment Method</th>
                                <th style="text-align: center">Cheque No</th>
                                <th style="text-align: center">Name</th>
                                <!-- <th style="text-align: center">Memo</th> -->
                                <th style="text-align: center">Class</th>
                                <th style="text-align: center">Site</th>
                                <th style="text-align: center">Rep</th>
                                <th style="text-align: center">Deposit To Account</th>
                                <th style="text-align: center">Debit</th>
                                <th style="text-align: center">Credit</th>
                                <th style="text-align: center"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;

                            $type = '';
                            $total_amount = 0;
                            $total_balance = 0;
                            $previousType = '';


                            $Debit_balance = 0;
                            $total_Debit = 0;

                            $Credit_balance = 0;
                            $total_Credit = 0;
                            $today          =   date("Y-m-d");


                            if (!empty($table_data)) {
                                foreach ($table_data as $t_data) {

                                    $i++;

                                    $Date = $t_data->date;
                                    $type = $t_data->serialNo;

                                    if ($i == 1) {
                            ?>
                                        <tr>
                                        <td></td>
                                            <td></td>
                                            <td></td>
                                            <!-- <td style="text-align: left"><b><?php echo $t_data->Type1;  ?></b></td>
                                            <td style="text-align: left"><b><?php echo $type; ?></b></td>
                                            <td style="width:9%;text-align: center;background-color: <?php if ($Date > $today) {
                                                                                                            echo $this->highlightedColor;
                                                                                                        } ?>"><b><?php echo $Date; ?></b></td> -->
                                            <td colspan="9"></td>
                                        </tr>
                                        <?php
                                    }

                                    if ($i > 1) {
                                        $previousType = $table_data[($i - 2)]->serialNo;
                                    }

                                    if (($previousType == $type) || ($i == 1)) {
                                        $Debit_balance += $t_data->Debit;
                                        $Credit_balance += $t_data->Credit;
                                        if ($type != "") {
                                        ?>
                                            <tr>
                                            <td style="text-align: left"><?php if($t_data->Type1=="Cash_Invoice"){ echo 'Cash Sales'; }else{echo $t_data->Type1; }  ?></td>
                                            <td style="text-align: left"><?php echo $type; ?></td>
                                            <td style="width:9%;text-align: center;background-color: <?php if ($Date > $today) {
                                                                                                            echo $this->highlightedColor;
                                                                                                        } ?>"><?php echo $Date; ?></td>
                                                <td style="text-align: left"><?php echo $t_data->payMethod;  ?> </td>
                                                <td style="text-align: right"> <?php echo $t_data->ChequeNo; ?></td>
                                                <td style="text-align: left"> <?php echo $t_data->Name; ?></td>
                                                <!-- <td style="text-align: left"> <?php echo $t_data->memo; ?></td> -->
                                                <td style="text-align: left"> <?php echo $t_data->Class; ?></td>
                                                <td style="text-align: left"> <?php echo $t_data->Site; ?></td>
                                                <td style="text-align: left"> <?php echo $t_data->Rep; ?></td>
                                                <td style="text-align: left"> <?php echo $t_data->DepositTo; ?></td>
                                                <td style="text-align: right"><?php echo number_format($t_data->Debit, '2', '.', ','); ?></td>
                                                <td style="text-align: right"> <?php echo number_format($t_data->Credit, '2', '.', ','); ?></td>
                                                <td class="text-blue text-right" style="text-align: center"><form target='_blank' action='<?php echo base_url("Transaction_con/select_id"); ?>' method='post'><button class="btn btn-link fa fa-hand-o-up "></button><input type='hidden' name='serial' id='serial' value='<?php echo $t_data->serialNo; ?>'><input type='hidden' name='type' id='type' value='<?php if($t_data->Type1 == 'CusPayment') {echo 'CUSTOMERPAYMENT';}else if($t_data->Type1 == 'Deposit'){ echo 'Deposite';}else if($t_data->Type1 == 'Cash_Invoice'){echo 'CASHINVOICE';} ?>'></form></td>
                                                
                                            </tr>
                                        <?php
                                        }
                                    } else { // if new type
                                        if ($previousType != "") {
                                        ?>
                                            <?php
                                            ?>
                                            <tr>
                                                <td colspan="10"></td>
                                                <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Debit_balance, '2', '.', ','); ?></b></td>
                                                <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Credit_balance, '2', '.', ','); ?></b></td>
                                            </tr>
                                        <?php
                                            $total_Debit += $Debit_balance;
                                            $Debit_balance = 0;
                                            $Debit_balance += $t_data->Debit;

                                            $total_Credit += $Credit_balance;
                                            $Credit_balance = 0;
                                            $Credit_balance += $t_data->Credit;
                                        }
                                        ?>
                                        <tr>
                                            <td colspan="11"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <!-- <td style="text-align: left"><?php echo $t_data->Type1;  ?></td>
                                            <td style="text-align: left"><?php echo $type; ?></td>
                                            <td style="width:9%; text-align: center;background-color: <?php if ($Date > $today) {
                                                                                                            echo $this->highlightedColor;
                                                                                                        } ?>"><?php echo $Date; ?></td> -->
                                            <td colspan="9"></td>
                                        </tr>
                                        <!--
                      <?php
                                        if ($type != "") { //add new line
                        ?>
                      < reult set frist row result set-->
                                        <tr>
                                          <td style="text-align: left"><?php if($t_data->Type1=="Cash_Invoice"){ echo 'Cash Sales'; }else{echo $t_data->Type1; }  ?></td>
                                            <td style="text-align: left"><?php echo $type; ?></td>
                                            <td style="width:9%;text-align: center;background-color: <?php if ($Date > $today) {
                                                                                                            echo $this->highlightedColor;
                                                                                                        } ?>"><?php echo $Date; ?></td>
                                            <td style="text-align: left"><?php echo $t_data->payMethod;  ?> </td>
                                            <td style="text-align: right"> <?php echo $t_data->ChequeNo; ?></td>
                                            <td style="text-align: left"> <?php echo $t_data->Name; ?></td>
                                            <!-- <td style="text-align: left"> <?php echo $t_data->memo; ?></td> -->
                                            <td style="text-align: left"> <?php echo $t_data->Class; ?></td>
                                            <td style="text-align: left"> <?php echo $t_data->Site; ?></td>
                                            <td style="text-align: left"> <?php echo $t_data->Rep; ?></td>
                                            <td style="text-align: left"> <?php echo $t_data->DepositTo; ?></td>
                                            <td style="text-align: right"><?php echo number_format($t_data->Debit, '2', '.', ','); ?></td>
                                            <td style="text-align: right"> <?php echo number_format($t_data->Credit, '2', '.', ','); ?></td>
                                            <td class="text-blue text-right" style="text-align: center"><form target='_blank' action='<?php echo base_url("Transaction_con/select_id"); ?>' method='post'><button class="btn btn-link fa fa-hand-o-up "></button><input type='hidden' name='serial' id='serial' value='<?php echo $t_data->serialNo; ?>'><input type='hidden' name='type' id='type' value='<?php if($t_data->Type1 == 'CusPayment') {echo 'CUSTOMERPAYMENT';}else if($t_data->Type1 == 'Deposit'){echo 'Deposite';}else if($t_data->Type1 == 'Cash_Invoice'){echo 'CASHINVOICE';}?>'></form></td>
                                        </tr>
                                <?php
                                            continue;
                                        }
                                    }

                                ?>

                            <?php


                                }
                                $total_Debit += $Debit_balance;

                                $total_Credit += $Credit_balance;

                            ?>

                            <tr>
                                <td colspan="10"></td>
                                <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Debit_balance, '2', '.', ','); ?></b></td>
                                <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Credit_balance, '2', '.', ','); ?></b></td>
                            </tr>
                            <tr>
                                <td colspan="11"></td>
                            </tr>
                            <tr class="pdf-header-1">
                                <td colspan="10"><b>Total</b></td>
                                <td style="border-top:2px solid #000;text-align: right"><b><u><?php echo number_format($total_Debit, '2', '.', ','); ?></u></b></td>
                                <td style="border-top:2px solid #000;text-align: right"><b><u><?php echo number_format($total_Credit, '2', '.', ','); ?></u></b></td>
                            </tr>
                        <?php
                            } ?>
                        </tbody>
                    </table>
                </div>
              </div>
            </div>
          </div>
    </section>
  </div>
  <script>
  $(document).ready(function () {
    $('.selectize').select2();
  });
  </script>
