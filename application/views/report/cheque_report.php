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
    <div class="col-md-6">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Cheque & Voucher Printing Report
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="0" data-table="table_report" data-table-cols="2"
      data-table-export-name="Sale by Customer Summary From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Sale by Customer Summary<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class_selected) ? '(Class - '.$class_selected: ''); echo (!empty($class_selected)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="2"
      data-table-export-name="Sale by Customer Summary From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Sale by Customer Summary<br>From - <?php echo $from ?> To - <?php echo $to ?>
      <?php echo (!empty($class_selected) ? '(Class - '.$class_selected: ''); echo (!empty($class_selected)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('Report/submitChequeReport'); ?>" method="post">
              <div class="panel-body">
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="dates" class="col-sm-4 control-label ">Dates</label>
                    <div class="col-sm-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="from" class="col-sm-4 control-label"> From</label>
                    <div class="col-sm-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerFrom  required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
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
                    <label for="to" class="col-sm-4 control-label"> To</label>
                    <div class="col-sm-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerTo required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-3 pull-right">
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
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <!--<label for="branch" class="col-sm-4 control-label">Filter</label>-->
                    <div class="col-sm-8 no-padding">
                      <!--                                                <select name="filter"  id="filter" class="form-control required">
                      <option value="All" <?php if($filter == 'All') echo 'selected'; ?> >All</option>
                      <option value="GRN" <?php if($filter == 'GRN') echo 'selected'; ?> >GRN</option>
                      <option value="PayBill" <?php if($filter == 'PayBill') echo 'selected'; ?>>PayBill</option>
                      <option value="Bill" <?php if($filter == 'Bill') echo 'selected'; ?>>Bill</option>
                      <option value="GRNRETURN" <?php if($filter == 'GRNRETURN') echo 'selected'; ?>>GRNRETURN</option>
                      <option value="CashSales" <?php if($filter == 'CashSales') echo 'selected'; ?>>CashSales</option>
                      <option value="Invoice" <?php if($filter == 'Invoice') echo 'selected'; ?>>Invoice</option>
                      <option value="PayBill" <?php if($filter == 'PayBill') echo 'selected'; ?>>PayBill</option>
                      <option value="CustomerPayment" <?php if($filter == 'CustomerPayment') echo 'selected'; ?>>CustomerPayment</option>
                      <option value="sales Retrun" <?php if($filter == 'sales Retrun') echo 'selected'; ?>>sales Retrun</option>
                      <option value="Write Check" <?php if($filter == 'Write Check') echo 'selected'; ?>>Write Check</option>
                      <option value="Journal" <?php if($filter == 'Journal') echo 'selected'; ?>>Journal</option>
                      <option value="Deposit" <?php if($filter == 'Deposit') echo 'selected'; ?>>Deposit</option>
                      <option value="IssueNote" <?php if($filter == 'IssueNote') echo 'selected'; ?>>IssueNote</option>
                      <option value="Assembly" <?php if($filter == 'Assembly') echo 'selected'; ?>>Assembly</option>
                      <option value="Item Transfer" <?php if($filter == 'Item Transfer') echo 'selected'; ?>>Item Transfer</option>
                      <option value="DisAssembly" <?php if($filter == 'DisAssembly') echo 'selected'; ?>>DisAssembly</option>
                    </select>-->
                    <?php // echo form_error('filter'); ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- /.box-body -->

            <div class="box-footer hide">
              <p>Recommend to use only Chrome Browser for printing cheques or vouchers</p>
              <div class="col-sm-4 btn-toolbar "></div>
              <div class="col-sm-12 btn-toolbar col-sm-offset-6">
                <button  class="btn bg-purple pull-left btn-flat" onclick='$("#learnMore").modal("show");return false;'><i class="fa fa-info "></i> Learn More</button>

                <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                <!--                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>-->
                <!--<button type="submit" value="print" name="print" class="btn bg-olive pull-right btn-flat"><i class="fa fa-credit-card"></i> Print Cheque</button>-->
                <a href="<?php echo base_url();?>Softwares/ChequePrinting.rar"><button type="button" class="btn bg-red pull-right btn-flat"><i class="fa fa-list "></i> Download Cheque Printing Software</button></a>
                <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
              </div>
            </div><!-- /.box-footer -->
          </form>
          <!--<hr>-->
        </div>
      </div>
      <div class="">
        <div class="panel-body well">
          <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
            <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Pay To</th>
                  <th>Bank</th>
                  <th>Amount</th>
                  <th>A/C Payee</th>
                  <th style="text-align: right">Action</th>
                  <!--<th style="text-align: right">Credit</th>-->
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 0; $type; $total_debit = 0; $total_credit = 0; $final_debit_total = 0; $final_credit_total = 0;
                $count = count($table_data);
                $today          =   date("Y-m-d");
                //                                    $panelty_and_exceed = 0;
                //                                    $due_amount = 0;
                //                                    $total_amount = 0;
                //                                    $outstanding = 0;
                //                                    echo "<pre>";
                //                                    print_r($table_data);
                if (!empty($table_data)) {
                  $payTo="";
                  $payBank="";
                  $z=0;
                  foreach ($table_data as $t_data) {
                    $i++;
                    $z++;
                    $type = $t_data->typ;
                    $serialNo = $t_data->serialNo;
                    $total_debit += $t_data->Debit;
                    $total_credit += $t_data->credit;
                    //        echo $t_data['loan_no'];
                    //        echo '<pre>';        print_r($t_data);        exit();
                    $words = explode(" ", $t_data->date);
                    $date = $words[0];


                    if($type=="Write Check"){
                      if($payTo==""){
                        if($t_data->subName!=""){$payTo=$t_data->subName;}
                        if($t_data->subName2!=""){$payTo=$t_data->subName2;}
                      }
                    }else{
                      if($payTo==""){
                        if($t_data->subName!=""){$payTo=$t_data->desc;}
                        $t_data->desc="";
                      }
                    }
                    if($t_data->Debit==0){$t_data->Debit="";}
                    if($t_data->credit==0){$t_data->credit="";}

                    if($t_data->typ=="Write Check"){$t_data->typ="Cheque";}
                    if($t_data->typ=="PayBill"){$t_data->typ="Bill Pmt -Cheque";}
                    if($payBank==""){
                      $payBank=$t_data->accountType;;
                    }
                    ?>


                    <?php
                    //                                        if( ($table_data[$i]->typ != $type) || ($table_data[$i]->serialNo != $serialNo) ){
                    if( $i == ($count) || (!empty($table_data[$i]) && (($table_data[$i]->typ != $type) || ($table_data[$i]->serialNo != $serialNo))) ){ ?>


                      <tr>
                        <td style="background-color: <?php if ($date > $today) {echo $this->highlightedColor;} ?>"  id="datec<?php echo $z;?>"><?php echo $date; ?></td>
                        <td id="paytoc<?php echo $z;?>"><?php echo $payTo; ?></td>
                        <td id="bankc<?php echo $z;?>" ><?php echo $payBank; ?></td>
                        <td id="amountc<?php echo $z;?>" style="text-align: right" ><?php echo number_format($total_credit,'2','.',','); ?></td>
                        <td  ><select class="form-control" id="accpc<?php echo $z;?>" name=""><option>YES</option><option>NO</option></select></td>
                        <td style="text-align: right"><button onclick="print(<?php echo $z;?>);" value="print" name="print" class="btn bg-olive pull-right btn-flat"><i class="fa fa-credit-card"></i> Print</button></td>
                        <!--<td style="text-align: right"><?php echo number_format($t_data->credit,'2','.',','); ?></td>-->
                      </tr>
                      <?php
                      $payTo="";
                      $payBank="";
                      ?>

                      <!--                                            <tr>
                      <td style="text-align: center" colspan="5"><b>Total</b></td>
                      <td style="text-align: right"><b><?php echo number_format($total_debit,'2','.',','); ?></b></td>
                      <td style="text-align: right"><b><?php echo number_format($total_credit,'2','.',','); ?></b></td>
                    </tr>-->
                    <tr>
                      <td style="text-align: center" colspan="7"></td>
                    </tr>
                    <?php
                    $final_debit_total += $total_debit;
                    $final_credit_total += $total_credit;
                    $total_credit = $total_debit = 0;
                  }

                  if($count == $i){ ?>
                    <!--                                            <tr>
                    <td style="text-align: center" colspan="5"><b>Final Total</b></td>
                    <td style="text-align: right"><b><?php echo number_format($final_debit_total,'2','.',','); ?></b></td>
                    <td style="text-align: right"><b><?php echo number_format($final_credit_total,'2','.',','); ?></b></td>
                  </tr>-->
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

<script>
function print(id){
  var date=document.getElementById("datec"+id).innerHTML;
  var payto=document.getElementById("paytoc"+id).innerHTML;
  var bank=document.getElementById("bankc"+id).innerHTML;
  var amount=document.getElementById("amountc"+id).innerHTML;
  var acp=document.getElementById("accpc"+id).value;
  document.getElementById("printpreview").src="<?php echo base_url();?>Cheque_print/PrintCheque/"+id+"?date="+date+"&payto="+payto+"&bank="+bank+"&amount="+amount+"&acp="+acp;
  $("#printModal").modal("show");
}
function printTrue(){
  document.getElementById("printpreview").src=document.getElementById("printpreview").src+"&print=yes";
  $("#printModal").modal("show");

  print
}
</script>
<div id="printModal" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Print Cheque</h4>
      </div>
      <div class="modal-body">
        <iframe id="printpreview"  style="border: 0px none; width: 100%; height: 250px; overflow: hidden;"></iframe>
      </div>
      <div class="modal-footer">
        <center><button onclick="printTrue();" type="button" class="btn btn-info" data-dismiss="modal">Print This</button></center>
      </div>
    </div>

  </div>
</div>
<div id="learnMore" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Printing Instructions</h4>
      </div>
      <div class="modal-body">
        <p>Use <b>Chrome</b> Browser for proper alignments in printing cheque </p>
        <p>Set margin to none in chrome printing option</p>
        <p><b>Page Settings</b></p>
        <p>8.27 in x 11.69 in</p>
      </div>
      <div class="modal-footer">
        <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
</div>
