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
        Customize Trial Balance Report
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <!-- <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label> -->
      <button onclick="$('#notificationModal_2').modal('show');"  class="btn btn-info "><i class="fa fa-list "></i> View Report</button>
      
      <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="4"
      data-table-export-name="Trial Balance Report From - <?php echo $date2 ?> To - <?php echo $date ?>"
      data-table-export-heading="Trial Balance Report | From - <?php echo $date2 ?> To - <?php echo $date ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="4"
      data-table-export-name="Trial Balance Report From - <?php echo $date2 ?> To - <?php echo $date ?>"
      data-table-export-heading="Trial Balance Report | From - <?php echo $date2 ?> To - <?php echo $date ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('customize/Trial_Balance_con/submitTrialBalanceReportDate'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">


                <input type="hidden" name="show_given_date_data" id="show_given_date_data" value="F">
                <input type="hidden" name="last_posted_date" id="last_posted_date" value="<?php  echo $this->lastpostingDate[0]->date;?>">

                <div class="col-sm-2">
                  <?php
                    $dates = $this->input->post("dates");
                  ?>
                  <div class="form-group">
                    <label for="dates" class="col-sm-12">Dates</label>
                    <div class="col-sm-12">
                      <!-- <select name="dates"  id="erp_date_range_category_select" class="form-control required" onchange="">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'Today': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select> -->
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                          <?php foreach ($this->date_range_types as $value): ?>
                            <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'Today': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                          <?php endforeach; ?>
                        </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="date" class="col-sm-12"> From</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                      <input type="text" class="form-control date-picker erpDatePickerFrom required " value="<?php echo $from; ?>" data-date-format="yyyy-mm-dd" name="from" id="from" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('date2'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="date" class="col-sm-12"> To</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                      <input type="text" class="form-control date-picker erpDatePickerTo required " value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd" name="to" id="to" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('date'); ?>
                    </div>
                  </div>
                </div>
                <!-- <div class="col-sm-2">
                  <div class="form-group">
                    <div class="col-sm-12 no-padding">
                      <div class=" input-group">
                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-search"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> -->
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
                <div class="col-sm-8 btn-toolbar col-sm-offset-6 pull-right hide">
                  <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                  <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                </div>
              </div>
            </form>
          </div>
        </div>
          <div class="clearfix"></div>
          <!-- <div class="panel-body well"> -->
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
              <div class="">
                <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                  <thead>
                    <tr>
                    <th style="text-align: center" >Account Code</th>
                      <th style="text-align: center" >Account Name</th>
                      <th style="text-align: center" >Debit</th>
                      <th style="text-align: center" >Credit</th>
                      <!-- <th style="text-align: center;width:20%;" class="remove" >Action</th> -->
                      <th style="text-align: center" class="text-blue text-right remove"><i class="fa fa-hand-o-up "></i></th>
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
                            $new_array[$b]->acc_no=$row->acc_no;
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
                          <td ><?php echo $t_data->acc_no; ?></td>
                          <td ><?php echo $t_data->accountSubName; ?></td>
                          <td style="text-align: right" ><?php echo $debit; ?></td>
                          <td style="text-align: right" ><?php echo $credit; ?></td>
                          <td class="text-blue text-center">
                            <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                              <input type="hidden" name="view_report" value="view_report" >
                              <input type="hidden" name="dates" value="All" >
                              <input type="hidden" name="from" value="1900-01-01" >
                              <input type="hidden" name="to"  value="<?php echo $to; ?>" >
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
                      <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                      </tr>
                      <tr class="pdf-header-1">
                        <td style="text-align: left" colspan="2"><b>Final Total</b></td>
                        <td style="text-align: right"><b><?php echo number_format($mainDebit,'2','.',','); ?></b></td>
                        <td style="text-align: right"><b><?php echo number_format(($mainCredit * -1),'2','.',','); ?></b></td>
                        <td></td>
                      </tr>
                      <?php
                    } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
  $(document).ready(function () {
    $('#table_report tbody tr td:last-child').addClass('remove');
  });

  	window.onload = function () {
		// $('#notificationModal').modal('show');
		// $('#notificationModal_2').modal('show');
	}

</script>

<div id="notificationModal_2" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Notification</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <p>Your last postion date is <?php   echo $this->lastpostingDate[0]->date;?>. Therefore your Report Generate to till <?php echo $this->lastpostingDate[0]->date;?>. Do you want consider after posting date transactions? </p>
            </div>
            <div class="modal-footer">
                <center>
                    <button onclick="$('#show_given_date_data').val('T');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-success">OK</button>
                    <button onclick="$('#show_given_date_data').val('F');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-danger">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>
