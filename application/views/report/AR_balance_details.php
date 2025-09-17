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
        Customer Balance Details
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="8" data-table-export-name="Customer Balance Details From - <?php echo $from ?>  To - <?php echo $to ?> <?php echo !empty($customer)? $customer:'' ?>" data-table-export-heading="Customer Balance Details From - <?php echo $from ?>  To - <?php echo $to ?> <?php echo !empty($customer)? $customer:'' ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="8" data-table-export-name="Customer Balance Details From - <?php echo $from ?>  To - <?php echo $to ?> <?php echo !empty($customer)? $customer:'' ?>" data-table-export-heading="Customer Balance Details From - <?php echo $from ?>  To - <?php echo $to ?> <?php echo !empty($customer)? $customer:'' ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content" style="padding-top:10px;">
    <div class="sys-notifications">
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
    </div>
    <div class="panel panel-primary">
      <div class="">
        <div class="">
          <div class="">
            <div class="">
              <form class="form-horizontal" action="<?php echo base_url('Customer_reports/customerBalanceDetails'); ?>" method="post">
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="dates" class="col-sm-12 ">Dates </label>
                      <div class="col-sm-12">
                        <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                          <?php foreach ($this->date_range_types as $value): ?>
                            <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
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
                          <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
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
                      <div class="col-sm-12 ">
                        <div class=" input-group">
                          <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                          <!-- <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div> -->
                        </div>
                        <?php echo form_error('to'); ?>
                      </div>
                    </div>
                  </div>
                  <!-- <div class="col-sm-2">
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
                  </div> -->

                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="dates" class="col-sm-12 "> Name</label>
                      <div class="col-sm-12">
                        <select name="customer"  id="dates" class="form-control select2" style="width: 150px">
                          <option></option>
                          <?php foreach($customer_list as $cus) { ?>
                            <option value="<?php echo $cus->cusName ?>" <?php echo ($customer == $cus->cusName ? 'selected': '') ?>><?php echo $cus->cusName ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-2">
                      <div class="form-group">
                        <label for="site" class="col-sm-12 ">Site</label>
                        <div class="col-sm-12">
                          <select name="site"  id="site" class="form-control selectize" onchange="" >
                            <option>All</option>
                            <?php if(!empty($sites) ){
                            foreach($sites as $site){ ?>
                              <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected ) {echo 'selected';} ?>  > <?php  echo $site->siteName; ?></option>
                            <?php } }?>
                            </select>
                            <?php echo form_error('dates'); ?>
                          </div>
                        </div>
                    </div>


                    <div class="col-sm-2">
                      <div class="form-group">
                        <label for="dates" class="col-sm-12 ">Rep </label>
                        <div class="col-sm-12">
                          <select name="rep"  id="dates" class="form-control select2" style="width: 150px">
                            <option></option>
                            <?php foreach($rep_list as $row) { ?>
                              <option value="<?php echo $row->cusInitial ?>" <?php echo ($rep == $row->cusInitial? 'selected': '') ?>><?php echo $row->cusName ?></option>
                            <?php } ?>
                          </select>
                          <?php //echo form_error('dates'); ?>
                        </div>
                      </div>
                    </div>

                  <div class="col-sm-2 checkb">
                    <div class="form-group" style="margin: 2px 10px;color: #666;">
                      <input id="box-3" type="checkbox" name="nopd" id="nopd" value="1" <?php if($nopd==1){echo "checked";}?>>
                      <label for="box-3" style="color: #666;"><b>Without PD</b></label>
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

                  <style>

                  /*Checkboxes styles*/
                  .checkb input[type="checkbox"] { display: none; }

                  .checkb input[type="checkbox"] + label {
                    display: block;
                    position: relative;
                    padding-left: 35px;
                    margin-bottom: 20px;
                    font: 14px/20px 'Open Sans', Arial, sans-serif;
                    color: #ddd;
                    cursor: pointer;
                    -webkit-user-select: none;
                    -moz-user-select: none;
                    -ms-user-select: none;
                  }

                  .checkb input[type="checkbox"] + label:last-child { margin-bottom: 0; }

                  .checkb input[type="checkbox"] + label:before {
                    content: '';
                    display: block;
                    width: 20px;
                    height: 20px;
                    border: 1px solid #6cc0e5;
                    position: absolute;
                    left: 0;
                    top: 0;
                    opacity: .6;
                    -webkit-transition: all .12s, border-color .08s;
                    transition: all .12s, border-color .08s;
                  }

                  .checkb input[type="checkbox"]:checked + label:before {
                    width: 10px;
                    top: -5px;
                    left: 5px;
                    border-radius: 0;
                    opacity: 1;
                    border-top-color: transparent;
                    border-left-color: transparent;
                    -webkit-transform: rotate(45deg);
                    transform: rotate(45deg);
                  }
                  .dt-button{
                    display:none !important;
                  }
                  </style>

                  <div class="col-sm-6 pull-right hide" style="width: 595px">

                    <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <button type="button" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                    <button type="submit" name="submit"   value="create_report" formtarget="_blank"  class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    <button type="submit"  value="create_print" name="submit" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                    <button type="submit" id="view_report" value="view_report" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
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
                      <th style="text-align: center" >Customer</th>
                      <th style="text-align: center" >Type</th>
                      <th style="text-align: center" >Date</th>
                      <th style="text-align: center" >Number</th>
                      <th style="text-align: center" >Class</th>
                      <th style="text-align: center" >Site</th>
                      <th style="text-align: center" >Amount</th>
                      <th style="text-align: center" >Balance</th>
                      <th class="text-blue text-right" style="text-align: center" class="remove"><i class="fa fa-hand-o-up "></i></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $prev   =   "";
                    $final_total    =   0;
                    $sub_total      =   0;
                    $i              =   0;
                    $openingBal     =   0;
                    $v              =   0;
                    $today          =   date("Y-m-d");

                    foreach ($table_data as $row) {

                      if ($row->cusName != $prev) {

                        $openingBal = 0;
                        foreach ($opening_bal as $rw) {

                          if ($rw->cusName == $row->cusName) {
                            if ($row->debit != 0) {
                              $openingBal += $row->debit;
                            } else {
                              $openingBal += $row->credit * -1;
                            }

                            $openingBal =   ($row->total_cr* -1 )+($row->total_dbt);
                          }

                        }
                        $prev   =   $row->cusName;
                        $table_data[$v]->opening_bal   =   $openingBal;
                      }

                      $v++;
                    }
                    $v=0;
                    $prev   =   "";
                    foreach ($opening_bal as $row) {

                      if ($row->cusName != $prev) {

                        $openingBal = 0;
                        $av         =   false;
                        foreach ($table_data as $rw) {

                          if ($rw->cusName == $row->cusName) {
                            $av=true;
                          }

                        }

                        if ($row->debit != 0) {
                          $openingBal += $row->debit ;
                        } else {
                          $openingBal += $row->credit* -1;
                        }


                        $openingBal =   ($row->total_cr * -1)+($row->total_dbt);
                        $prev   =   $row->cusName;

                        if($av==false AND $openingBal!=0){
                          $new_val    =   count($table_data)+$v;
                          $table_data[$new_val]->cusName   =   $row->cusName;
                          $table_data[$new_val]->opening_bal   =   $openingBal;
                          $table_data[$new_val]->crdt   =   ($row->credit);
                          $table_data[$new_val]->dby   =   ($row->debit  * -1);
                        }

                      }

                      $v++;
                    }

                    $prev   =   "";

                    foreach($table_data as $row){
                      $openingBal    =   0;

                      if($row->debit!=0){
                        $base_amount    =   $row->debit;
                      }else{
                        $base_amount    =   $row->credit * -1;
                      }
                      if($row->cusName!=$prev){
                        $openingBal=0;
                        foreach($opening_bal as $rw){

                          if($rw->cusName==$row->cusName){

                            if($rw->debit!=0){
                              $openingBal    +=   $rw->debit ;
                            }else{
                              $openingBal    +=   $rw->credit* -1;
                            }
                            $openingBal =   ($rw->total_cr * -1)+($rw->total_dbt);
                          }
                        }
                        if($i!=0){
                          ?>
                          <tr>
                            <td style="text-align: left; text-decoration:unset;" colspan="6"><b>Total <?php echo $prev;?></b></td>
                            <td style="text-align: right; text-decoration:unset;"><b><?php echo number_format($sub_total,2);?></b></td>
                            <td style="text-align: right; text-decoration:unset;"><b><?php echo number_format($sub_total,2);?></b></td>
                            <td style="text-align: center; text-decoration:unset;"></td>
                          </tr>

                          <?php
                          $sub_total=0;
                        }
                        ?>
                        <tr>
                          <td style="text-align: center" colspan="9"></td>
                        </tr>
                        <tr>
                          <td style="text-align: left" colspan="6"><b><?php echo $row->cusName;?></b></td>
                          <td style="text-align: center" ></td>
                          <td style="text-align: center" ></td>
                          <td style="text-align: center" ></td>
                        </tr>
                        <?php
                        $prev=$row->cusName;
                        $sub_total          +=$openingBal;
                        $final_total         +=$openingBal;
                        ?>

                        <tr>
                          <td style="text-align: center" ></td>
                          <td style="text-align: left" >Opening Balance</td>
                          <td style="text-align: center" ><?php echo date("Y-m-d", strtotime("-1 days", strtotime($from)));?></td>
                          <td style="text-align: left"></td>
                          <td style="text-align: left"></td>
                          <td style="text-align: left"></td>
                          <td style="text-align: right"><?php echo number_format($openingBal,2);?></td>
                          <td style="text-align: right" ><?php echo number_format($openingBal,2);?></td>
                          <td style="text-align: center" >
                          </td>
                        </tr>

                        <?php
                      }

                      $sub_total          +=$base_amount;
                      $final_total         +=$base_amount;
                      if(!empty($row->type)) {
                        ?>

                        <tr>
                          <td style="text-align: center"></td>
                          <td style="text-align: left"><?php echo $row->type; ?></td>
                          <td style="text-align: center;background-color: <?php if ($row->date > $today) {echo $this->highlightedColor;} ?>"><?php echo $row->date; ?></td>
                          <td style="text-align: left"><?php echo $row->serialNo; ?></td>
                          <td style="text-align: left"><?php echo $row->class; ?></td>
                          <td style="text-align: left"><?php echo $row->site; ?></td>
                          <td style="text-align: right"><?php echo number_format($base_amount, 2); ?></td>
                          <td style="text-align: right"><?php echo number_format($sub_total, 2); ?></td>
                          <td style="text-align: center">

                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="view_report" value="view_report">
                            <input type="hidden" name="dates" value="All">
                            <input type="hidden" name="from" value="<?php echo $from; ?>">
                            <input type="hidden" name="to" value="<?php echo $to; ?>">
                            <input type="hidden" name="type"
                            value="<?php echo $row->type; ?>">
                            <input type="hidden" name="serialNo"
                            value="<?php if($row->type=="Customer Payment" || $row->type=="Customer Payment (OP)"){echo $row->system_id;}else{echo $row->serialNo;}; ?>">
                            <input type="hidden" name="filter"
                            value="<?php // echo $t_data->accountSubName;
                            ?>">
                            <button type="submit"
                            class="btn btn-link fa fa-hand-o-up"></button>
                          </form>

                        </td>
                      </tr>


                      <?php
                    }
                    $i++;
                  }
                  ?>

                  <tr>
                    <td style="text-align: left; text-decoration:unset;" colspan="6"><b>Total <?php echo $prev;?></b></td>
                    <td style="text-align: right; text-decoration:unset;"><b><?php echo number_format($sub_total,2);?></b></td>
                    <td style="text-align: right; text-decoration:unset;"><b><?php echo number_format($sub_total,2);?></b></td>
                    <td style="text-align: center; text-decoration:unset;"></td>
                  </tr>

                  <tr>
                    <td style="text-align: left" colspan="9"><b></b></td>
                  </tr>

                  <tr>
                    <td style="text-align: left; text-decoration:inherit;" colspan="6"><b> Total</b></td>
                    <td style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($final_total,2);?></b></td>
                    <td style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($final_total,2);?></b></td>
                    <td style="text-align: center; text-decoration:inherit;"></td>
                  </tr>

                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div><!-- /.box -->

    </div><!-- /.box-body -->
    <div class="apnel-footer">
      <!--Footer-->
    </div><!-- /.box-footer-->
  </div><!-- /.box -->

</section>
</div>
<script>
$(document).ready(function(){
  $('.select2').select2();
  $('#table_report tbody tr td:last-child').addClass('remove');
});
</script>
