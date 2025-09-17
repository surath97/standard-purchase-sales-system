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
    .col-md-2,
    .col-sm-2,
    .col-lg-2 {
      width: 17.5%;
      padding: 0px 3px 0px 0px;
      *width: 17.5%;
    } 
  }
</style>
<div class="content-wrapper">
  <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Bank Reconciliation Detail
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="6"
      data-table-export-name="Bank Reconciliation Summary <?php if($bank){ echo $bank.' '; } ?> <?php echo $date ?>"
      data-table-export-heading="Bank Reconciliation Summary <?php if($bank){ echo ' - '.$bank.' '; } ?> (<?php echo $date ?>)"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="6"
      data-table-export-name="Bank Reconciliation Summary <?php if($bank){ echo $bank.' '; } ?> <?php echo $date ?>"
      data-table-export-heading="Bank Reconciliation Summary <?php if($bank){ echo ' - '.$bank.' '; } ?> (<?php echo $date ?>)"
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
            <form class="form-horizontal" action="<?php echo base_url('Report_three/submitBankReconciliationDetail'); ?>" method="post">
              <div class="panel-body"  style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="date" class="col-sm-12"> Banks</label>
                    <div class="col-sm-12">
                      <select name="bank_list"  id="bank_list" class="form-control required" onchange="load_Reconcildates_banl_vise()">
                        <option value=""  >-Select-</option>
                        <?php
                        if (!empty($bank_list)) {
                          foreach ($bank_list as $b) {
                            ?>
                            <option value="<?php echo $b->subName2; ?>" <?php if ($bank == $b->subName2) echo 'selected'; ?> ><?php echo $b->accountName; ?></option>

                            <?php
                          }
                        }
                        ?>
                      </select>
                      <?php echo form_error('bank_list'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="date" class="col-sm-12"> Date</label>
                    <div class="col-sm-12">
                      <select name="date_list" id="date_list" class="form-control required"  >
                        <option value=""  >-Select-</option>
                        <?php
                        if (!empty($date_list)) {
                          foreach ($date_list as $d) {
                            ?>
                            <option value="<?php echo $d->date; ?>" <?php if ($date == $d->date) echo 'selected'; ?> ><?php echo $d->date; ?></option>
                            <?php
                          }
                        }
                        ?>
                      </select>
                      <?php echo form_error('date_list'); ?>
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
              <script>
              function load_Reconcildates_banl_vise() {
                var bank_list = document.getElementById("bank_list").value;

                if (date_list !== '') {
                  $.ajax({
                    url: "<?php echo base_url("Report_three/load_Reconcildates_banl_vise"); ?>",
                    type: 'POST',
                    data: {
                      "bank_list": bank_list,
                    },
                    success: function (data) {
                      //                                                        alert(data);
                      var json_value = JSON.parse(data);
                      var option = '<option value=""  ></option>';
                      for (var i = 0; i < json_value.length; i++) {
                        option += "<option value='"+json_value[i]['date']+"'  >"+json_value[i]['date']+"</option>"

                      }
                      $("#date_list").html(option);
                    }
                  });

                }
              }
              </script>

              <div class="col-sm-12 btn-toolbar hide">
                <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat pull-right"><i class="fa fa-arrow-circle-up"></i> Reset</button>

                <button type="button" value="excel_report" name="excel_report" data-table="excel_tbl" data-table-cols="6"  data-table-landspace="1" data-table-export-name="Bank Reconciliation Details Report"  data-table-export-heading="Bank Reconciliation Details Report || Bank <?php if (!empty($table_data['basic_data'])) {echo $table_data['basic_data'][0]->accName;} ?> || Date - <?php if (!empty($table_data['basic_data'])) {echo $table_data['basic_data'][0]->date;} ?>" class="excel-export btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o "></i> Excel Report</button>
                <button type="button" value="pdf_report" name="pdf_report" data-table="excel_tbl" data-table-cols="6"  data-table-landspace="1"  data-table-export-name="Bank Reconciliation Details Report"  data-table-export-heading="Bank Reconciliation Details Report || Bank - <?php if (!empty($table_data['basic_data'])) {echo $table_data['basic_data'][0]->accName;} ?>  || Date - <?php if (!empty($table_data['basic_data'])) {echo $table_data['basic_data'][0]->date;} ?>" class="print-export btn bg-purple pull-right btn-flat"><i class="fa fa-print "></i> Print Report</button>

                <!--                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
               -->                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat  pull-right"><i class="fa fa-list "></i> View Report</button>
              </div>
            </form>
          </div>
        </div>
        <div class="clearfix"></div>
        <!-- <div class="panel-body well"> -->
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
            <div class="">
              <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                <thead>
                  <tr>
                    <th style="text-align: center" >Type</th>
                    <th style="text-align: center" >Date</th>
                    <th style="text-align: center" >Number</th>
                    <th style="text-align: center" >Cheque No</th>
                    <th style="text-align: center" >Name</th>
                    <th style="text-align: center" >Amount</th>
                    <th style="text-align: center" >Balance</th>
                    <th style="text-align: center" class="remove" ></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $regBalance = 0;
                  $today          =   date("Y-m-d");

                  //if (!empty($table_data['b_b_cheque_and_payments'])) {
                    ?>
                    <tr style="" class="pdf-header-2">
                      <td colspan="6"><b>Beginning Balance<?php // echo $table_data['cleared_balance'][0]->accName;                  ?></b></td>
                      <td style="text-align: right" ><b><?php echo number_format($table_data['b_b_cheque_and_payments'][0]->beginingBal, '2', '.', ','); ?></b></td>
                    </tr>
                    <tr>
                      <td colspan="6"><u>Cleared transaction</u></td>
                      <td style="text-align: right" ></td>
                    </tr>

                    <?php if (!empty($table_data['b_b_cheque_and_payments'])) { ?>
                      <tr>
                        <td  colspan="7"><b> Cheques and Payments - <?php echo count($table_data['b_b_cheque_and_payments']); ?> Items</b></td>
                      </tr>
                      <?php
                      $bb_c_p_balance = 0;
                      $tot_CPamount = 0;
                      foreach ($table_data['b_b_cheque_and_payments'] as $b_b_c_and_p) {
                        $bb_c_p_balance += $b_b_c_and_p->CPamount;
                        $tot_CPamount += $b_b_c_and_p->CPamount;
                        ?>
                        <tr>
                          <td><?php echo $b_b_c_and_p->type; ?>
                          </td>
                          <td style="text-align: center;background-color: <?php if ($b_b_c_and_p->date > $today) {echo $this->highlightedColor;} ?>" ><?php echo $b_b_c_and_p->date; ?></td>
                          <td style="text-align: right" ><?php echo $b_b_c_and_p->serial; ?></td>
                          <td style="text-align: right" ><?php echo $b_b_c_and_p->chequeNo; ?></td>
                          <td  ><?php echo $b_b_c_and_p->payee; ?></td>
                          <td style="text-align: right" ><?php echo number_format($b_b_c_and_p->CPamount, '2', '.', ','); ?></td>
                          <td style="text-align: right" ><?php echo number_format($bb_c_p_balance, '2', '.', ','); ?></td>
                          <td style="text-align: center" >
                            <form
                              action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                              method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $b_b_c_and_p->type;?>">
                            <input type="hidden" name="serialNo" value="<?php echo $b_b_c_and_p->serial;?>">
                            <input type="hidden" name="filter" value="<?php?>">
                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                        </tr>
                      <?php } ?>
                      <tr>
                        <td colspan="5"><b> Total Cheques and Payments - </b></td>
                        <td style="text-align: right" ><b><?php echo number_format($tot_CPamount, '2', '.', ','); ?></b></td>
                        <td style="text-align: right" ><b><?php echo number_format($bb_c_p_balance, '2', '.', ','); ?></b></td>
                      </tr>
                      <?php
                    }
                    ?>
                    <?php if (!empty($table_data['b_b_deposits_and_credits'])) { ?>
                      <tr>
                        <td  colspan="7"><b> Deposits and Credits - <?php echo count($table_data['b_b_deposits_and_credits']); ?> Items</b></td>
                      </tr>
                      <?php
                      $bb_d_c_balance = 0;
                      $tot_DCamount = 0;
                      foreach ($table_data['b_b_deposits_and_credits'] as $b_b_d_and_c) {
                        $bb_d_c_balance += $b_b_d_and_c->DCamount;
                        $tot_DCamount += $b_b_d_and_c->DCamount;
                        ?>
                        <tr>
                          <td ><?php echo $b_b_d_and_c->type; ?>
                          </td>
                          <td style="text-align: center;background-color: <?php if ($b_b_d_and_c->DCdate > $today) {echo $this->highlightedColor;} ?>" ><?php echo $b_b_d_and_c->DCdate; ?></td>
                          <td style="text-align: right" ><?php echo $b_b_d_and_c->serial; ?></td>
                          <td style="text-align: right" ><?php echo $b_b_d_and_c->chequeNo; ?></td>
                          <td  ><?php echo $b_b_d_and_c->payee; ?></td>
                          <td style="text-align: right" ><?php echo number_format($b_b_d_and_c->DCamount, '2', '.', ','); ?></td>
                          <td style="text-align: right" ><?php echo number_format($bb_d_c_balance, '2', '.', ','); ?></td>
                          <td style="text-align: center" >
                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $b_b_d_and_c->type;?>">
                            <input type="hidden" name="serialNo" value="<?php echo $b_b_d_and_c->serial;?>">
                            <input type="hidden" name="filter" value="<?php?>">
                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                        </tr>
                      <?php } ?>
                      <tr>
                        <td colspan="5"><b> Total Deposits and Credits - </b></td>
                        <td style="text-align: right" ><b><?php echo number_format($tot_DCamount, '2', '.', ','); ?></b></td>
                        <td style="text-align: right" ><b><?php echo number_format($bb_d_c_balance, '2', '.', ','); ?></b></td>
                      </tr>
                    <?php }
                    ?>

                    <tr>
                      <td colspan="5"><b><u>Total Cleared transaction</u></b></td>
                      <td style="text-align: right" ><b><?php echo number_format(($tot_DCamount + $tot_CPamount), '2', '.', ','); ?></b></td>
                      <td style="text-align: right" ><b><?php echo number_format(($bb_d_c_balance + $bb_c_p_balance), '2', '.', ','); ?></b></td>
                    </tr>
                    <tr class="pdf-header-2">
                      <td colspan="5"><b>Total Cleared Balance</b></td>
                      <td style="text-align: right" ><b><?php echo number_format(($tot_DCamount + $tot_CPamount + $table_data['b_b_cheque_and_payments'][0]->beginingBal), '2', '.', ','); ?></b></td>
                      <td style="text-align: right" ><b><?php echo number_format(($bb_d_c_balance + $bb_c_p_balance + $table_data['b_b_cheque_and_payments'][0]->beginingBal), '2', '.', ','); ?></b></td>
                    </tr>
                    <tr>
                      <td colspan="7"></td>
                    </tr>

                    <tr>
                      <td colspan="6"><u>Un-Cleared transaction</u></td>
                      <td style="text-align: right" ></td>
                    </tr>
                    <?php if (!empty($unclear_balance_cheques)) { ?>
                      <tr>
                        <td  colspan="7"><b> Cheques and Payments - <?php
                        if (count($unclear_balance_cheques) > 0) {
                          echo count($unclear_balance_cheques);
                        };
                        ?> Items</b></td>
                      </tr>
                      <?php
                      $cheB_c_p_balance = 0;
                      $tot_cb_CPamount = 0;
                      foreach ($unclear_balance_cheques as $c_b_c_and_p) {
                        $cheB_c_p_balance += $c_b_c_and_p->amount*-1;
                        $tot_cb_CPamount += $c_b_c_and_p->amount*-1;
                        ?>
                        <tr>
                          <td ><?php echo $c_b_c_and_p->type; ?>
                          </td>
                          <td style="text-align: center;background-color: <?php if ($c_b_c_and_p->date > $today) {echo $this->highlightedColor;} ?>" ><?php echo $c_b_c_and_p->date; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_c_and_p->serialNo; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_c_and_p->chkNo; ?></td>
                          <td  ><?php echo $c_b_c_and_p->payee; ?></td>
                          <td style="text-align: right" ><?php echo number_format($c_b_c_and_p->amount, '2', '.', ','); ?></td>
                          <td style="text-align: right" ><?php echo number_format($cheB_c_p_balance, '2', '.', ','); ?></td>
                          <td style="text-align: center" >
                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $c_b_c_and_p->type;?>">
                            <input type="hidden" name="serialNo" value="<?php echo $c_b_c_and_p->serialNo;?>">
                            <input type="hidden" name="filter" value="<?php?>">
                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                        </tr>
                      <?php } ?>
                      <tr class="pdf-header-2">
                        <td colspan="5"><b> Total Cheques and Payments - </b></td>
                        <td style="text-align: right" ><b><?php echo number_format($tot_cb_CPamount, '2', '.', ','); ?></b></td>
                        <td style="text-align: right" ><b><?php echo number_format($cheB_c_p_balance, '2', '.', ','); ?></b></td>
                      </tr>
                    <?php }
                    ?>



                    <?php if (!empty($unclear_balance_deposits)) { ?>
                      <tr>
                        <td  colspan="7"><b> Deposits and Credits - <?php echo count($unclear_balance_deposits); ?> Items</b></td>
                      </tr>
                      <?php
                      $cb_d_c_balance = 0;
                      $tot_cb_DCamount = 0;

                      
                    // $data = print_r($unclear_balance_deposits, true);
                    // echo '<pre>';
                    // echo $data;
                    // echo '</pre>';
                    // exit();

                      foreach ($unclear_balance_deposits as $c_b_d_and_c) {
                        $cb_d_c_balance += $c_b_d_and_c->amount;
                        $tot_cb_DCamount += $c_b_d_and_c->amount;



                        ?>
                        <tr>
                          <td ><?php echo $c_b_d_and_c->type; ?>
                          </td>
                          <td style="text-align: center;background-color: <?php if ($c_b_d_and_c->date > $today) {echo $this->highlightedColor;} ?>" ><?php echo $c_b_d_and_c->date; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_d_and_c->serialNo; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_d_and_c->chkNo; ?></td>
                          <td  ><?php echo $c_b_d_and_c->payee; ?></td>
                          <td style="text-align: right" ><?php echo number_format($c_b_d_and_c->amount, '2', '.', ','); ?></td>
                          <td style="text-align: right" ><?php echo number_format($cb_d_c_balance, '2', '.', ','); ?></td>
                          <td style="text-align: center" >
                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $c_b_d_and_c->type;?>">
                            <input type="hidden" name="serialNo" value="<?php echo $c_b_d_and_c->serial;?>">
                            <input type="hidden" name="filter" value="<?php?>">
                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                        </tr>
                      <?php } ?>
                      <tr class="pdf-header-2">
                        <td colspan="5"><b> Total Deposits and Credits - </b></td>
                        <td style="text-align: right" ><b><?php echo number_format($tot_cb_DCamount, '2', '.', ','); ?></b></td>
                        <td style="text-align: right" ><b><?php echo number_format($cb_d_c_balance, '2', '.', ','); ?></b></td>
                      </tr>
                      <?php
                    }

                    $tot_unCleared_transaction = $tot_cb_CPamount + $tot_cb_DCamount;
                    //                                                    $tot_cleared_transaction = $tot_DCamount + $tot_CPamount;
                    $tot_cleared_balance = $tot_DCamount + $tot_CPamount + $table_data['b_b_cheque_and_payments'][0]->beginingBal;
                    $tot_reg_balance = $tot_unCleared_transaction + $tot_cleared_balance;
                    ?>

                    <tr class="pdf-header-2">
                      <td colspan="5"><u>Total UN-Cleared transaction</u></td>
                      <td style="text-align: right" ><b><?php echo number_format(($tot_cb_CPamount + $tot_cb_DCamount), '2', '.', ','); ?></b></td>
                      <td style="text-align: right" ><b><?php echo number_format(($cheB_c_p_balance + $cb_d_c_balance), '2', '.', ','); ?></b></td>
                    </tr>
                    <tr>
                      <td colspan="5"><b> Registered Balance as of <?php
                      if (!empty($table_data['basic_data'])) {
                        echo $table_data['basic_data'][0]->date;
                      }
                      ?></b></td>
                      <?PHP
                      $regBalance = ($tot_cb_CPamount + $tot_cb_DCamount) + ($tot_DCamount + $tot_CPamount);
                      //                                            $total_cleared =($tot_DCamount + $tot_CPamount);
                      ?>
                      <td style="text-align: right" ><b><?php echo number_format(($tot_cb_CPamount + $tot_cb_DCamount) + ($tot_DCamount + $tot_CPamount)+ $table_data['b_b_cheque_and_payments'][0]->beginingBal, '2', '.', ','); ?></b></td>
                      <td style="text-align: right" ><b><?php echo number_format($tot_reg_balance, '2', '.', ',');$tot_reg_balance2=$tot_reg_balance; ?></b></td>
                    </tr>

                    <tr>
                      <td colspan="7"></td>
                    </tr>
                    <tr>
                      <td colspan="6"><u>New transaction</u></td>
                      <td style="text-align: right" ></td>
                    </tr>
                    <?php if (!empty($future_balance_cheques)) { ?>
                      <tr>
                        <td  colspan="7"><b> Cheques and Payments - <?php
                        if (count($future_balance_cheques) > 0) {
                          echo count($future_balance_cheques);
                        };
                        ?> Items</b></td>
                      </tr>
                      <?php
                      $cheB_c_p_balance = 0;
                      $tot_cb_CPamount = 0;

                      foreach ($future_balance_cheques as $c_b_c_and_p) {
                        $cheB_c_p_balance += $c_b_c_and_p->amount*-1;
                        $tot_cb_CPamount += $c_b_c_and_p->amount*-1;
                        ?>
                        <tr>
                          <td ><?php echo $c_b_c_and_p->type; ?>
                          </td>
                          <td style="text-align: center;background-color: <?php if ($c_b_c_and_p->date > $today) {echo $this->highlightedColor;} ?>" ><?php echo $c_b_c_and_p->date; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_c_and_p->serialNo; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_c_and_p->chkNo; ?></td>
                          <td  ><?php echo $c_b_c_and_p->payee; ?></td>
                          <td style="text-align: right" ><?php echo number_format($c_b_c_and_p->amount, '2', '.', ','); ?></td>
                          <td style="text-align: right" ><?php echo number_format($cheB_c_p_balance, '2', '.', ','); ?></td>
                          <td style="text-align: center" >
                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $c_b_c_and_p->type;?>">
                            <input type="hidden" name="serialNo" value="<?php echo $c_b_c_and_p->serialNo;?>">
                            <input type="hidden" name="filter" value="<?php?>">
                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                        </tr>
                      <?php } ?>
                      <tr class="pdf-header-2">
                        <td colspan="5"><b> Total Cheques and Payments - </b></td>
                        <td style="text-align: right" ><b><?php echo number_format($tot_cb_CPamount, '2', '.', ','); ?></b></td>
                        <td style="text-align: right" ><b><?php echo number_format($cheB_c_p_balance, '2', '.', ','); ?></b></td>
                      </tr>
                    <?php }
                    ?>
                    <!--NEW dEPOSITS-->
                    <?php if (!empty($future_balance_deposits)) { ?>
                      <tr>
                        <td  colspan="7"><b> Deposits and Credits - <?php echo count($future_balance_deposits); ?> Items</b></td>
                      </tr>
                      <?php
                      $cb_d_c_balance = 0;
                      $tot_cb_DCamount = 0;
                      $bb_c_p_balance = 0;
                      foreach ($future_balance_deposits as $c_b_d_and_c) {
                        $cb_d_c_balance += $c_b_d_and_c->amount;
                        $tot_cb_DCamount += $c_b_d_and_c->amount;
                        $tot_reg_balance2+=$c_b_d_and_c->amount;
                        ?>
                        <tr>
                          <td ><?php echo $c_b_d_and_c->type; ?></td>
                          <td style="text-align: center;background-color: <?php if ($c_b_d_and_c->date > $today) {echo $this->highlightedColor;} ?>" ><?php echo $c_b_d_and_c->date; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_d_and_c->serialNo; ?></td>
                          <td style="text-align: right" ><?php echo $c_b_d_and_c->chkNo; ?></td>
                          <td  ><?php echo $c_b_d_and_c->payee; ?></td>
                          <td style="text-align: right" ><?php echo number_format($c_b_d_and_c->amount, '2', '.', ','); ?></td>
                          <td style="text-align: right" ><?php echo number_format($tot_cb_DCamount, '2', '.', ','); ?></td>
                          <td style="text-align: center" >
                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $c_b_d_and_c->type;?>">
                            <input type="hidden" name="serialNo" value="<?php echo $c_b_d_and_c->serialNo;?>">
                            <input type="hidden" name="filter" value="<?php?>">
                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                        </tr>
                      <?php } ?>
                      <tr class="pdf-header-2">
                        <td colspan="5"><b> Total Deposits and Credits - </b></td>
                        <td style="text-align: right" ><b><?php echo number_format($tot_cb_DCamount, '2', '.', ','); ?></b></td>
                        <td style="text-align: right" ><b><?php echo number_format($cb_d_c_balance, '2', '.', ','); ?></b></td>
                      </tr>
                      <?php
                    }

                    $tot_unCleared_transaction = $tot_cb_CPamount + $tot_cb_DCamount;
                    //                                                    $tot_cleared_transaction = $tot_DCamount + $tot_CPamount;
                    $tot_cleared_balance = $tot_DCamount + $tot_CPamount + $table_data['b_b_cheque_and_payments'][0]->beginingBal;
                    $tot_reg_balance = $tot_unCleared_transaction + $tot_cleared_balance;
                    ?>


                    <!--===========================================================================================================================================-->
                    <tr class="pdf-header-1">
                      <td colspan="6"><b>Ending Balance </b></td>
                      <?PHP
                      $registedBalance = ($tot_cb_CPamount + $tot_cb_DCamount) + ($tot_DCamount + $tot_CPamount);
                      $registedBalance = (($tot_DCamount + $tot_CPamount)) - (((-1)* $tot_cb_CPamount) + $tot_cb_DCamount );

                      /*  echo $cheB_c_p_balance."<br/>";
                      echo $cb_d_c_balance."<br/>";
                      echo $tot_reg_balance2."<br/>";*/
                      ?>
                      <?php

                      ?>
                                          <td style="text-align: right"><b><?php echo number_format(( (($cheB_c_p_balance+$table_data['b_b_cheque_and_payments'][0]->beginingBal))+($tot_reg_balance2)) , '2', '.', ','); ?></b></td>
                                          <!--<td style="text-align: right" ><b><?php // echo number_format(($tot_cb_CPamount + $tot_cb_DCamount) + ($tot_DCamount + $tot_CPamount), '2', '.', ',');     ?></b></td>-->
                                          <!--<td style="text-align: right" ><b><?php // echo number_format(($registedBalance - ((-1)*$tot_cb_CPamount) )+ $tot_cb_DCamount, '2', '.', ',');     ?></b></td>-->
                                        </tr>







                                        <!--                                        <tr>
                                        <td ><b> Cleared Balance</b></td>
                                        <td style="text-align: right" ><span ><b>  <?php echo number_format($cleared_balance, '2', '.', ','); ?></b> </span></td>
                                      </tr>
                                      <tr>
                                      <td ></td>
                                      <td ></td>
                                    </tr>


                                    <tr>
                                    <td ><u>Uncleared transaction</u></td>
                                    <td style="text-align: right" ></td>
                                  </tr>
                                  <tr>
                                  <td > Cheque and Payments - <?php echo $table_data['begining_balance'][0]->CPitems_This_Not_Chk; ?> Items</td>
                                  <td style="text-align: right" ><?php echo number_format($table_data['begining_balance'][0]->CPamount_This_Not_Chk, '2', '.', ','); ?></td>
                                </tr>
                                <tr>
                                <td > Deposits and Credits - <?php echo $table_data['begining_balance'][0]->DCitems_This_Not_Chk; ?> Items</td>
                                <td style="text-align: right" ><?php echo number_format($table_data['begining_balance'][0]->DCamount_This_Not_Chk, '2', '.', ','); ?></td>
                              </tr>
                              <tr>
                              <td ><u>Total Cleared transaction</u></td>
                              <td style="text-align: right" ><span class="overline underline"> <?php echo number_format($total_uncleared_transaction, '2', '.', ','); ?></span></td>
                            </tr>
                            <tr>
                            <td ></td>
                            <td ></td>
                          </tr>
                          <tr>
                          <td ><b> Registered Balance as of <?php echo $table_data['cleared_balance'][0]->date; ?></b></td>
                          <td style="text-align: right" ><span ><b>  <?php echo number_format($registered_balance, '2', '.', ','); ?></b> </span></td>
                        </tr>

                        <tr>
                        <td ></td>
                        <td ></td>
                      </tr>


                      <tr>
                      <td ><u>New transaction</u></td>
                      <td style="text-align: right" ></td>
                      </tr>
                      <tr>
                      <td ></td>
                      <td ></td>
                      </tr>
                      <tr>
                      <td > Cheque and Payments - <?php echo $table_data['begining_balance'][0]->CPitems_This_Not_Chk; ?> Items</td>
                      <td style="text-align: right" ><?php echo number_format($table_data['begining_balance'][0]->CPamount_This_Not_Chk, '2', '.', ','); ?></td>
                      </tr>
                      <tr>
                      <td > Deposits and Credits - <?php echo $table_data['begining_balance'][0]->DCitems_This_Not_Chk; ?> Items</td>
                      <td style="text-align: right" ><?php echo number_format($table_data['begining_balance'][0]->DCamount_This_Not_Chk, '2', '.', ','); ?></td>
                      </tr>
                      <tr>
                      <td ><u>Total New transaction</u></td>
                      <td style="text-align: right" ><span class="overline underline"> <?php echo number_format($total_new_transaction, '2', '.', ','); ?></span></td>
                      </tr>-->

                      <!--                                        <tr>
                      <td ><b>Ending Balance</b></td>
                      <td style="text-align: right" ><b><?php echo number_format($ending_balance, '2', '.', ','); ?></b></td>
                      </tr>-->

                      <?php
                      //                                        }
                     // }
                    ?>
                </tbody>
              </table>
            </div>
            </div>
      </div>

    </div><!-- /.box -->
      <!-- /.box -->

      <!--*************************end of creating your amazing application!********************-->

    <div class="apnel-footer">
      <!--Footer-->
    </div><!-- /.box-footer-->


  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
