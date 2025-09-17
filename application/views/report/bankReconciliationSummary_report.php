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
        width: 14.28571428571429%;
        padding: 0px 3px 0px 0px;
        *width: 14.28571428571429%;
      } 
    }
</style>
<div class="content-wrapper">
  <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Bank Reconciliation Summary
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="2"
      data-table-export-name="Bank Reconciliation Summary <?php if($bank){ echo $bank; } ?> <?php echo $date; ?>"
      data-table-export-heading="Bank Reconciliation Summary <?php if($bank){ echo ' - '.$bank.' '; } ?> (<?php echo $date ?>)"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="2"
      data-table-export-name="Bank Reconciliation Summary <?php if($bank){ echo $bank; } ?> <?php echo $date; ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('Report_three/submitBankReconciliationSummary'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="date" class="col-sm-12"> Banks</label>
                    <div class="col-sm-12">
                      <select name="bank_list"  id="bank_list" class="form-control required" onchange="load_Reconcildates_banl_vise()">
                        <option value=""  >-Select-</option>
                        <?php if(!empty($bank_list)){
                          foreach ($bank_list as $b){
                            ?>
                            <option value="<?php echo $b->subName2; ?>" <?php if($bank == $b->subName2 )echo 'selected'; ?> ><?php echo $b->accountName; ?></option>

                          <?php }} ?>
                        </select>
                        <?php echo form_error('bank_list'); ?>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="date" class="col-sm-12"> Date</label>
                      <div class="col-sm-12">
                        <select name="date_list"  id="date_list" class="form-control required">
                          <option value=""  >-Select-</option>
                          <?php  if(!empty($date_list)){
                            foreach ($date_list as $d){
                              ?>
                              <option value="<?php echo $d->date; ?>" <?php if($date == $d->date )echo 'selected'; ?> ><?php echo $d->date; ?></option>

                            <?php  }} ?>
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

                    <div class="col-sm-5 btn-toolbar hide">
                      <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                      <!--                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    -->                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                    <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                  </div>
                </div>
                <!-- /.box-footer -->
              </form>
              <!--<hr>-->
            </div>
          </div>
          
            <!-- <div class="panel-body well"> -->
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
              <div class="">
                <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                  <thead>
                  </thead>
                  <tbody>
                    <?php

                    $i = 0;
                    $debit;
                    $credit;
                    $amount;

                    $registed_Balance=0;
                    $mainCredit=0;
                    $mainDebit=0;

                    if (!empty($table_data['cleared_balance'])) {
                      //                                            foreach ($table_data as $t_data) {
                      $total_cleared_transaction = $table_data['cleared_balance'][0]->DCamount + ($table_data['cleared_balance'][0]->CPamount);
                      $cleared_balance = $total_cleared_transaction + $table_data['cleared_balance'][0]->beginingBal;

                      $total_uncleared_transaction = ($table_data['begining_balance'][0]->CPamount_This_Not_Chk*-1) + $table_data['begining_balance'][0]->DCamount_This_Not_Chk;
                      $registered_balance = $total_uncleared_transaction + $cleared_balance;

                      $total_new_transaction = 0;
                      $ending_balance = $total_new_transaction +$registered_balance;
                      ?>
                      <tr class="pdf-header-1">
                        <td ><b>Beginning Balance<?php // echo $table_data['cleared_balance'][0]->accName; ?></b></td>
                        <td style="text-align: right" ><b><?php echo number_format($table_data['cleared_balance'][0]->beginingBal,'2','.',','); ?></b></td>
                      </tr>
                      <tr>
                        <td ><u>Cleared transaction</u></td>
                        <td style="text-align: right" ></td>
                      </tr>
                      <tr>
                        <td > Cheques and Payments - <?php echo $table_data['cleared_balance'][0]->CPitems; ?> Items</td>
                        <td style="text-align: right" ><?php echo number_format($table_data['cleared_balance'][0]->CPamount,'2','.',','); ?></td>
                      </tr>
                      <tr>
                        <td > Deposits and Credits - <?php echo $table_data['cleared_balance'][0]->DCitems; ?> Items</td>
                        <td style="text-align: right" ><?php echo number_format($table_data['cleared_balance'][0]->DCamount,'2','.',','); ?></td>
                      </tr>
                      <tr>
                        <td ><u>Total Cleared transaction</u></td>
                        <td style="text-align: right" ><span class="overline underline"> <?php echo number_format($total_cleared_transaction ,'2','.',','); ?></span></td>
                      </tr>
                      <tr>
                        <td ></td>
                        <td ></td>
                      </tr>
                      <tr class="pdf-header-2">
                        <td ><b> Total Cleared Balance</b></td>
                        <td style="text-align: right" ><span ><b>  <?php echo number_format($table_data['cleared_balance'][0]->beginingBal + $total_cleared_transaction ,'2','.',','); ?></b> </span></td>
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
                        <td > Cheque and Payments - <?php echo count($unclear_balance_cheques); ?> Items</td>
                        <?php
                        $cheB_c_p_balance = 0;
                        $tot_cb_CPamount = 0;
                        foreach ($unclear_balance_cheques as $c_b_c_and_p) {
                          $cheB_c_p_balance += $c_b_c_and_p->amount*-1;
                          $tot_cb_CPamount += $c_b_c_and_p->amount*-1;
                          ?>
                        <?php } ?>
                        <td style="text-align: right" ><?php echo number_format($tot_cb_CPamount,'2','.',','); ?></td>
                      </tr>
                      <tr>
                        <td > Deposits and Credits - <?php echo count($unclear_balance_deposits); ?> Items</td>
                        <?php
                        $cheB_c_p_balance2 = 0;
                        $tot_cb_CPamount2 = 0;
                        foreach ($unclear_balance_deposits as $c_b_c_and_p) {
                          $cheB_c_p_balance2 += $c_b_c_and_p->amount;
                          $tot_cb_CPamount2 += $c_b_c_and_p->amount;
                          ?>
                        <?php } ?>
                        <td style="text-align: right" ><?php echo number_format($tot_cb_CPamount2,'2','.',','); ?></td>
                      </tr>
                      <tr>
                        <td ><u>Total UN-Cleared transaction</u></td>
                        <td style="text-align: right" ><span class="overline underline"> <?php echo number_format(($tot_cb_CPamount2 ) - ((-1)* $tot_cb_CPamount) ,'2','.',','); ?></span></td>
                      </tr>
                      <tr>
                        <td ></td>
                        <td ></td>
                      </tr>
                      <tr class="pdf-header-2">
                        <?PHP
                        $registed_Balance = ($total_cleared_transaction + (($tot_cb_CPamount2 ) - ((-1)* $tot_cb_CPamount) ));
                        ?>
                        <td ><b> Registered Balance as of <?php  echo $table_data['cleared_balance'][0]->date; ?></b></td>
                        <!--<td style="text-align: right" ><span ><b>  <?php // echo number_format( (($table_data['cleared_balance'][0]->DCamount_Not_Chk ) - ((-1)* $table_data['cleared_balance'][0]->CPamount_Not_Chk) + $total_cleared_transaction ),'2','.',','); ?></b> </span></td>-->
                        <td style="text-align: right" ><span ><b>  <?php echo number_format( (($table_data['cleared_balance'][0]->beginingBal +$total_cleared_transaction) + (($tot_cb_CPamount2 ) - ((-1)* $tot_cb_CPamount) )),'2','.',','); ?></b> </span></td>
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
                        <td > Cheque and Payments - <?php echo count($future_balance_cheques); ?> Items</td>

                        <?php
                        $cheB_c_p_balance = 0;
                        $tot_cb_CPamount = 0;

                        foreach ($future_balance_cheques as $c_b_c_and_p) {
                          $cheB_c_p_balance += $c_b_c_and_p->amount*-1;
                          $tot_cb_CPamount += $c_b_c_and_p->amount*-1;
                          ?>
                        <?php } ?>

                        <td style="text-align: right" ><?php echo number_format($cheB_c_p_balance,'2','.',','); ?></td>
                      </tr><!--
                      -->                                            <tr>
                      <td > Deposits and Credits - <?php echo count($future_balance_deposits); ?> Items</td>

                      <?php
                      $cheB_c_p_balance2 = 0;
                      $tot_cb_CPamount2 = 0;

                      foreach ($future_balance_deposits as $c_b_c_and_p) {
                        $cheB_c_p_balance2 += $c_b_c_and_p->amount;
                        $tot_cb_CPamount2 += $c_b_c_and_p->amount;
                        ?>
                      <?php } ?>
                      <td style="text-align: right" ><?php echo number_format($cheB_c_p_balance2,'2','.',','); ?></td>
                    </tr>
                    <tr>
                      <td ><u>Total New transaction</u></td>
                      <td style="text-align: right" ><span class="overline underline"> <?php echo number_format($cheB_c_p_balance2 - ( (-1)*$cheB_c_p_balance) ,'2','.',','); ?></span></td>
                    </tr>

                    <tr class="pdf-header-1">
                      <td ><b>Ending Balance </b></td>
                      <?PHP
                      //                                                $registed_Balance = (($table_data['cleared_balance'][0]->DCamount_Not_Chk ) - ((-1)* $table_data['cleared_balance'][0]->CPamount_Not_Chk) + $total_cleared_transaction );

                      ?>
                      <td style="text-align: right" ><b><?php echo number_format(($registed_Balance +($cheB_c_p_balance)) + $table_data['cleared_balance'][0]->beginingBal + $cheB_c_p_balance2,'2','.',','); ?></b></td>
                      <!--<td style="text-align: right" ><b><?php // echo number_format($registed_Balance ,'2','.',','); ?></b></td>-->
                      <!--<td style="text-align: right" ><b><?php // echo number_format($table_data['cleared_balance'][0]->beginingBal - ((-1)* $total_cleared_transaction),'2','.',','); ?></b></td>-->
                    </tr>

                    <?php


                    //                                        }

                  } ?>
                </tbody>
              </table>
            </div>
          </div>
        
      <!--*************************end of creating your amazing application!********************-->
    </div><!-- /.box-body -->
    <div class="apnel-footer">
      <!--Footer-->
    </div><!-- /.box-footer-->

</section><!-- /.content -->
</div> <!-- /.content-wrapper -->
