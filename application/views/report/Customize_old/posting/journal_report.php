<style>
.select2-container--default .select2-selection--single .select2-selection__arrow b{
  margin-top: 4px;
}
.select2-container--default .select2-selection--single
{
  border: 1px solid rgba(0,0,0,0.2);
  border-radius: 0px;
  height: 34px;
  padding-top: 6px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow{
  top: -2px
}
</style>
<div class="content-wrapper">
  <section class="content-header">
    <div class="col-md-4">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Customize Journal Report
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="7"
      data-table-export-name="Customize Journal Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading=" CustomizeJournal Report | From - <?php echo $from ?> To - <?php echo $to ?>
      <br><?php echo (!empty($filter) ? '(Filter - '.$filter.')': '');?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="7"
      data-table-export-name="Customize Journal Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Customize Journal Report | From - <?php echo $from ?> To - <?php echo $to ?>
      <br><?php echo (!empty($filter) ? '(Filter - '.$filter.')': '');?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content">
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
            <form class="form-horizontal" action="<?php echo base_url('customize/Jurnal_report_con/submitJurnalReport'); ?>" method="post">
              <div class="panel-body">
                <div class="col-md-3">
                  <script>

                  window.onload = function () {
                    var value = $('#dates').val();
                    //                                                alert(value);
                    var from, to;
                    var today = new Date();

                    var dd = today.getDate();
                    if (dd < 10)
                    dd = '0' + dd;

                    var mm = today.getMonth() + 1; //January is 0!
                    var yyyy = today.getFullYear();

                    today_date = yyyy + '-' + mm + '-' + dd;

                    var last_day = new Date(yyyy, mm, 0).getDate();
                    to = yyyy + '-' + (mm) + '-' + last_day;
                    from = yyyy + '-' + mm + '-01';
                    /* $('#from').val(from);
                    $('#to').val(to);*/
                  }

                  </script>
                  <div class="form-group">
                    <label for="dates" class="col-md-4 control-label ">Dates:</label>
                    <div class="col-md-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'All': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="from" class="col-md-4 control-label"> From:</label>
                    <div class="col-md-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="to" class="col-md-4 control-label"> To:</label>
                    <div class="col-md-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-search"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-3 no-padding">
                  <div class="">
                    <label for="branch" class="col-md-4 control-label">Filter:</label>
                    <div class="col-md-8 no-padding">
                      <select name="filter"  id="filter" class="form-control required">
                        <option value="All" <?php if ($filter == 'All') echo 'selected'; ?> >All</option>
                        <option value="GRN" <?php if ($filter == 'GRN') echo 'selected'; ?> >GRN</option>
                        <option value="PayBill" <?php if ($filter == 'PayBill') echo 'selected'; ?>>PayBill</option>
                        <option value="Bill" <?php if ($filter == 'Bill') echo 'selected'; ?>>Bill</option>
                        <option value="GRNRETURN" <?php if ($filter == 'GRNRETURN') echo 'selected'; ?>>GRNRETURN</option>
                        <option value="CashSales" <?php if ($filter == 'CashSales') echo 'selected'; ?>>CashSales</option>
                        <option value="Invoice" <?php if ($filter == 'Invoice') echo 'selected'; ?>>Invoice</option>
                        <option value="PayBill" <?php if ($filter == 'PayBill') echo 'selected'; ?>>PayBill</option>
                        <option value="CustomerPayment" <?php if ($filter == 'CustomerPayment') echo 'selected'; ?>>CustomerPayment</option>
                        <option value="sales Retrun" <?php if ($filter == 'sales Retrun') echo 'selected'; ?>>sales Retrun</option>
                        <option value="Write Check" <?php if ($filter == 'Write Check') echo 'selected'; ?>>Write Check</option>
                        <option value="Journal" <?php if ($filter == 'Journal') echo 'selected'; ?>>Journal</option>
                        <option value="Deposit" <?php if ($filter == 'Deposit') echo 'selected'; ?>>Deposit</option>
                        <option value="IssueNote" <?php if ($filter == 'IssueNote') echo 'selected'; ?>>IssueNote</option>
                        <option value="Assembly" <?php if ($filter == 'Assembly') echo 'selected'; ?>>Assembly</option>
                        <option value="Item Transfer" <?php if ($filter == 'Item Transfer') echo 'selected'; ?>>Item Transfer</option>
                        <option value="DisAssembly" <?php if ($filter == 'DisAssembly') echo 'selected'; ?>>DisAssembly</option>
                      </select>
                      <?php echo form_error('filter'); ?>
                    </div>
                  </div>
                </div>
              </div>

              <div class="box-footer hide">
                <div class="col-md-4 btn-toolbar "></div>
                <div class="col-md-8 btn-toolbar col-md-offset-6">
                  <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                  <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                  <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                  <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                </div>
              </div><!-- /.box-footer -->
            </form>
            <!--<hr>-->
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="panel-body well">
          <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
            <div class="">
              <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                <thead>
                  <tr>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Num</th>
                    <th>Description</th>
                    <th>Account</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th class="remove">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 0;
                  $type;
                  $total_debit = 0;
                  $total_credit = 0;
                  $final_debit_total = 0;
                  $final_credit_total = 0;
                  $count = count($table_data);
                  //                                    $panelty_and_exceed = 0;
                  //                                    $due_amount = 0;
                  //                                    $total_amount = 0;
                  //                                    $outstanding = 0;
                  if (!empty($table_data)) {
                    foreach ($table_data as $t_data) {
                      $i++;
                      $type = $t_data->type;
                      $serialNo = $t_data->serialNo;
                      $total_debit += $t_data->debit;
                      $total_credit += $t_data->credit;
                      //        echo $t_data['loan_no'];
                      //        echo '<pre>';        print_r($t_data);        exit();
                      $words = explode(" ", $t_data->date);
                      $date = $words[0];
                      ?>
                      <tr>
                        <td ><?php echo $t_data->type; ?></td>
                        <td ><?php echo $date; ?></td>
                        <td style="text-align: right" ><?php echo $t_data->serialNo; ?></td>
                        <td ><?php echo $t_data->accountType; ?></td>
                        <td ><?php echo $t_data->accountName; ?></td>
                        <td style="text-align: right"><?php echo number_format($t_data->debit,'2','.',','); ?></td>
                        <td style="text-align: right"><?php echo number_format($t_data->credit,'2','.',','); ?></td>
                        <td class="text-blue text-right">
                          <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                            <input type="hidden" name="view_report" value="view_report">
                            <input type="hidden" name="dates" value="All" >
                            <input type="hidden" name="from" value="1900-01-01" >
                            <input type="hidden" name="to" value="<?php echo $date; ?>" >
                            <input type="hidden" name="type" value="<?php echo $type; ?>" >
                            <input type="hidden" name="id" value="<?php echo $t_data->serialNo; ?>" >
                            <input type="hidden" name="serialNo" value="<?php echo $t_data->serialNo; ?>" >
                            <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                            <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>

                      </tr>

                      <?php
                      //                                        if( ($table_data[$i]->typ != $type) || ($table_data[$i]->serialNo != $serialNo) ){
                      if ($i == ($count) || (!empty($table_data[$i]) && (($table_data[$i]->type != $type) || ($table_data[$i]->serialNo != $serialNo)))) {
                        ?>
                        <?php if(number_format($total_debit, '2', '.', '') == number_format($total_credit, '2', '.', '')) { ?>
                          <tr class="pdf-header-2">
                            <td style="text-align: left" colspan="5"><b>Total</b></td>
                            <td style="text-align: right"><b><?php echo number_format($total_debit, '2', '.', ','); ?></b></td>
                            <td style="text-align: right"><b><?php echo number_format($total_credit, '2', '.', ','); ?></b></td>
                            <td></td>
                          </tr>

                        <?php } else{ ?>
                          <tr class="pdf-header-2">
                            <td style="text-align: left" colspan="5"><b>Total</b></td>
                            <td style="text-align: right;background-color: #FF83FA"><b><?php number_format($total_debit, '2', '.', ',').'AB'; ?></b></td>
                            <td style="text-align: right;background-color: #FF83FA"><b><?php  number_format($total_credit, '2', '.', ','); ?></b></td>
                            <td></td>
                          </tr>

                        <?php } ?>

                        <tr>
                          <td style="text-align: center" colspan="8"></td>
                        </tr>
                        <?php
                        $final_debit_total += $total_debit;
                        $final_credit_total += $total_credit;
                        $total_credit = $total_debit = 0;
                      }

                      if ($count == $i) {
                        ?>
                        <?php if (number_format($final_debit_total, '2', '.', '') == number_format($final_credit_total, '2', '.', '')) { ?>
                          <tr class="pdf-header-1">
                            <td style="text-align: left" colspan="5"><b>Final Total</b></td>
                            <td style="text-align: right"><b><?php echo number_format($final_debit_total, '2', '.', ','); ?></b></td>
                            <td style="text-align: right"><b><?php echo number_format($final_credit_total, '2', '.', ','); ?></b></td>
                            <td></td>
                          </tr>

                        <?php } else { ?>
                          <tr class="pdf-header-1">
                            <td style="text-align: center" colspan="5"><b>Final Total</b></td>
                            <td style="text-align: right;background-color: #FF3E96"><b><?php echo number_format($final_debit_total, '2', '.', ','); ?></b></td>
                            <td style="text-align: right;background-color:#FF3E96"><b><?php echo number_format($final_credit_total, '2', '.', ','); ?></b></td>
                            <td></td>
                          </tr>
                        <?php } ?>

                        <?php
                        break;
                      }
                    }
                  }
                  ?>
                  <!--                                    <tr>
                  <td>A/C Number</td>
                  <td>Closing Date</td>
                  <td>Name</td>
                  <td>Contact No</td>
                  <td>D/W</td>
                  <td>W/Date</td>
                  <td>Instalment</td>
                </tr>
                <tr>
                <td>A/C Number</td>
                <td>Closing Date</td>
                <td>Name</td>
                <td>Contact No</td>
                <td>D/W</td>
                <td>W/Date</td>
                <td>Instalment</td>
              </tr>-->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

</section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
  $(document).ready(function () {
    $('#table_report tbody tr td:last-child').addClass('remove');
  });
</script>
