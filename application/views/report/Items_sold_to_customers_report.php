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
  <section class="content-header">
    <div class="col-md-6">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Items Sold to Customers
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button"  style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="9"
      data-table-export-name="Items Sold to Customers From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Items Sold to Customers<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  style="border-radius: 4px;" data-table="table_report" data-table-cols="9"
      data-table-export-name="Items Sold to Customers From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Items Sold to Customers<br>From - <?php echo $from ?> To - <?php echo $to ?>
      <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form"  style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
            <form class="form-horizontal" action="<?php echo base_url('Report_two/submititems_sold_to_customersReport'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Dates</label>
                    <div class="col-sm-12">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required" >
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
                    <label for="from" class="col-sm-12  "> From</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerFrom required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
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
                    <label for="to" class="col-sm-12 "> To</label>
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
                <!-- <div class="col-sm-2">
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
                      <select name="customer"  id="customer" class="form-control required"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($customers)){
                          foreach($customers as $cus){ ?>
                            <option value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer ) {echo 'selected'; }?>  > <?php  echo $cus->cusName; ?></option>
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
                      <select name="class"  id="class" class="form-control required"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <option value="Unclassified" <?php if($class == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                        <?php if(!empty($classes) ){
                          foreach($classes as $cls){ ?>
                            <option value="<?php  echo $cls->className; ?>"  <?php if($cls->className == $class ) {echo 'selected';} ?>  > <?php  echo $cls->className; ?></option>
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
                      <select name="site"  id="site" class="form-control required"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <option value="Unclassified" <?php if($site_selected == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                        <?php if(!empty($sites) ){
                          foreach($sites as $site){ ?>
                            <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected ) {echo 'selected';} ?>  > <?php  echo $site->siteName; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('site'); ?>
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
                    <!-- /.box-body -->


              <div class="box-footer hide">
                <div class="col-sm-4 btn-toolbar "></div>
                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                  <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                  <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                  <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                  <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                </div>
              </div><!-- /.box-footer -->
            </form>
            <!--<hr>-->
          </div>
        </div>
        
          <!-- <div class="panel-body well"> -->
        <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
          <div class="">
            <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-bordered" id="table_report">
              <thead>
                <tr>
                  <th style="text-align: center" >Customer Code</th>
                  <th style="text-align: center" >Name</th>
                  <th style="text-align: center" >Date</th>
                  <th style="text-align: center" >Type</th>
                  <th style="text-align: center" >Number</th>
                  <!--<th style="text-align: center" >Memo</th>-->
                  <th style="text-align: center" >Item Code</th>
                  <th style="text-align: center" >Item Description</th>
                  <!--                                        <th style="text-align: center" >Item</th>-->
                  <th style="text-align: center" >Qty</th>
                  <th style="text-align: center" >Amount</th>
                  <!--                                        <th style="text-align: center" >Balance</th>-->
                  <th style="text-align: center" class="text-blue text-right remove"><i class="fa fa-hand-o-up "></i>  </th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 0;

                $type = '';
                $total_amount = 0;
                $total_balance = 0;
                $total_qty = 0;
                $final_total_qty = 0;

                if (!empty($table_data)) {
                  $j=0;
                  foreach ($table_data as $t_data) {
                    //                                            $j;
                    //                                            foreach ($customers as $cus){
                    //                                                if($t_data->Customer==$cus->cusName){
                    //                                                        $total_balance += $t_data->ItemTotalAmount;
                    //                                                        $total_qty += $t_data->Qty;
                    //                                                        if ($j>=2 && $customers[$j-1]->cusName==$cus->cusName){
                    //                                                            ?>
                    <!--                                                            <tr>-->
                    <!--                                                                <td>--><?PHP ////echo $cus->cc; ?><!--</td>-->
                    <!--                                                                <td> --><?PHP ////echo $cus->cusName; ?><!-- </td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Type; ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Date; ?><!--</td>-->
                    <!--                                                                <td style="text-align: right" > --><?php //echo $t_data->SerialNo; ?><!--</td>-->
                    <!--                                                                <!--<td> --><?php //// echo $t_data->Memo; ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Class; ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Site; ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Item; ?><!--</td>-->
                    <!--                                                                <td style="text-align: right"> --><?php //echo $t_data->Qty; ?><!--</td>-->
                    <!--                                                                <td style="text-align: right"> --><?php //echo number_format($t_data->ItemTotalAmount,'2','.',','); ?><!--</td>-->
                    <!--                                                                <td style="text-align: right">--><?php //echo number_format($total_balance,'2','.',','); ?><!--</td>-->
                    <!--                                                                <td style="text-align: center">-->
                    <!--                                                                    <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
                    <!--                                                                        <input type="hidden" name="type" value="--><?php //echo $t_data->Type; ?><!--" >-->
                    <!--                                                                        <!--<input type="hidden" name="serialNo" value="--><?php //echo $t_data->id2; ?><!--" >-->
                    <!--                                                                        <input type="hidden" name="serialNo" value="--><?php //echo $t_data->SerialNo; ?><!--" >-->
                    <!--                                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
                    <!--                                                                    </form>-->
                    <!--                                                                </td>-->
                    <!--                                                            </tr>-->
                    <!--                                                            --><?PHP
                    //                                                        }else {
                    //                                                            ?>
                    <!--                                                            <tr>-->
                    <!--                                                                <td>--><?PHP //echo $cus->cc; ?><!--</td>-->
                    <!--                                                                <td> --><?PHP //echo $cus->cusName; ?><!-- </td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Type; ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Date; ?><!--</td>-->
                    <!--                                                                <td style="text-align: right"> --><?php //echo $t_data->SerialNo; ?><!--</td>-->
                    <!--                                                                <!--<td> --><?php //// echo $t_data->Memo;
                    //                                                                ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Class; ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Site; ?><!--</td>-->
                    <!--                                                                <td> --><?php //echo $t_data->Item; ?><!--</td>-->
                    <!--                                                                <td style="text-align: right"> --><?php //echo $t_data->Qty; ?><!--</td>-->
                    <!--                                                                <td style="text-align: right"> --><?php //echo number_format($t_data->ItemTotalAmount, '2', '.', ','); ?><!--</td>-->
                    <!--                                                                <td style="text-align: right">--><?php //echo number_format($total_balance, '2', '.', ','); ?><!--</td>-->
                    <!--                                                                <td style="text-align: center">-->
                    <!--                                                                    <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--"-->
                    <!--                                                                          method="post"-->
                    <!--                                                                          target="_blank">-->
                    <!--                                                                        <input type="hidden"-->
                    <!--                                                                               name="type"-->
                    <!--                                                                               value="--><?php //echo $t_data->Type; ?><!--">-->
                    <!--                                                                        <!--<input type="hidden" name="serialNo" value="--><?php //echo $t_data->id2; ?><!--" >-->
                    <!--                                                                        <input type="hidden"-->
                    <!--                                                                               name="serialNo"-->
                    <!--                                                                               value="--><?php //echo $t_data->SerialNo; ?><!--">-->
                    <!--                                                                        <button type="submit"-->
                    <!--                                                                                class="btn btn-link fa fa-hand-o-up"></button>-->
                    <!--                                                                    </form>-->
                    <!--                                                                </td>-->
                    <!--                                                            </tr>-->
                    <!--                                                            --><?php
                    //                                                        }
                    //                                                }
                    //                                                $j++;
                    //                                            }
                    $i++;
                    $type = $t_data->Customer;
                    $cuscc = $t_data->CustomerCode;

                    if ($i == 1){  // Only For the First Row
                      ?>
                        <!-- <tr>
                            <td style="text-align: center;"><?PHP //echo $cuscc; ?></td>
                            <td><b><?php //echo $type; ?></b></td>
                            <td colspan="8"></td>
                        </tr> -->
                        <tr>
                          <td style="text-align: left;"><?PHP echo $t_data->CustomerCode;?> </td>
                          <td style="text-align: left;"><?PHP echo $type;?> </td>
                          <td style="text-align: center;"> <?php echo $t_data->Date; ?></td>
                          <td> <?php echo $t_data->Type; ?></td>
                          <td style="text-align: left" > <?php echo $t_data->SerialNo; ?></td>
                          <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                          <!--                                                    <td> --><?php ////echo $t_data->Class; ?><!--</td>-->
                          <td style="text-align: left;"> <?php echo $t_data->Item; ?></td>
                          <td style="text-align: left;"> <?php echo $t_data->ItemDes; ?></td>
                          <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                          <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                          <!--                                                    <td style="text-align: right">--><?php //echo number_format($total_balance,'2','.',','); ?><!--</td>-->
                          <td style="text-align: center">
                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                              <input type="hidden" name="type" value="<?php echo $t_data->Type; ?>" >
                              <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id2; ?>" >-->
                              <input type="hidden" name="serialNo" value="<?php echo $t_data->SerialNo; ?>" >
                              <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                            </form>
                          </td>
                        </tr>
                      <?php
                       $total_balance += $t_data->ItemTotalAmount;
                       $total_qty += $t_data->Qty;
                      continue;
                    }// end of first row


                    // for other rows
                    IF($i>1){
                      $previousType = $table_data[($i - 2)]->Customer;
                    }
                    //                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                    //                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                    if( ($i == 1)  || ($previousType == $type) ){
                      $total_balance += $t_data->ItemTotalAmount;
                      $total_qty += $t_data->Qty;
                      ?>

                      <tr>
                        <td style="text-align: left;"><?PHP echo $t_data->CustomerCode;?> </td>
                        <td style="text-align: left;"><?PHP echo $type;?> </td>
                        <td style="text-align: center;"> <?php echo $t_data->Date; ?></td>
                        <td> <?php echo $t_data->Type; ?></td>
                        <td style="text-align: left" > <?php echo $t_data->SerialNo; ?></td>
                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                        <!--                                                    <td> --><?php ////echo $t_data->Class; ?><!--</td>-->
                        <td style="text-align: left;"> <?php echo $t_data->Item; ?></td>
                        <td style="text-align: left;"> <?php echo $t_data->ItemDes; ?></td>
                        <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                        <!--                                                    <td style="text-align: right">--><?php //echo number_format($total_balance,'2','.',','); ?><!--</td>-->
                        <td style="text-align: center">
                          <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $t_data->Type; ?>" >
                            <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id2; ?>" >-->
                            <input type="hidden" name="serialNo" value="<?php echo $t_data->SerialNo; ?>" >
                            <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                      </tr>
                      <?php
                    }
                    else { // if new type

                      ?>
                      <tr class="pdf-header-2">
                        <td colspan="7"><b><?php echo 'Total '. $previousType; ?></b></td>
                        <td style="text-align: right"><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                        <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                        <td style="text-align: right"><b><?php //echo number_format($total_balance,'2','.',','); ?></b></td>
                      </tr>
                      <tr>
                        <td colspan="9"></td>
                      </tr>
                      <?php
                      $total_amount += $total_balance;
                      $total_balance = 0;
                      $total_balance += $t_data->ItemTotalAmount;

                      $final_total_qty += $total_qty;
                      $total_qty = 0;
                      $total_qty += $t_data->Qty;
                      ?>
                      <!--                                                <tr>-->
                      <!--                                                    <td colspan="9"></td>-->
                      <!--                                                </tr>-->
                      <!--                                                <tr>-->
                      <!--                                                    <td>--><?PHP //echo $t_data->CustomerCode;?><!--</td>-->
                      <!--                                                    <td><b>--><?php //echo $type; ?><!--</b></td>-->
                      <!--                                                    <td colspan="8"></td>-->
                      <!--                                                </tr>-->
                      <?php

                      ?>
                      <tr>
                        <td style="text-align: left;"><?PHP echo $t_data->CustomerCode;?> </td>
                        <td style="text-align: left;"><?PHP echo $type;?> </td>
                        <td style="text-align: center;"> <?php echo $t_data->Date; ?></td>
                        <td> <?php echo $t_data->Type; ?></td>
                        <td style="text-align: left" > <?php echo $t_data->SerialNo; ?></td>
                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                        <!--                                                    <td> --><?php ////echo $t_data->Class; ?><!--</td>-->
                        <td style="text-align: left;"> <?php echo $t_data->Item; ?></td>
                        <td style="text-align: left;"> <?php echo $t_data->ItemDes; ?></td>
                        <td style="text-align: right;"> <?php echo $t_data->Qty; ?></td>
                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                        <!--                                                    <td style="text-align: right">--><?php //echo number_format($total_balance,'2','.',','); ?><!--</td>-->
                        <td style="text-align: center">
                          <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                            <input type="hidden" name="type" value="<?php echo $t_data->Type; ?>" >
                            <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id2; ?>" >-->
                            <input type="hidden" name="serialNo" value="<?php echo $t_data->SerialNo; ?>" >
                            <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                      </tr>
                      <?php
                      continue;
                      //                                                //                                                    break;
                    }
                  } // end of for loop
                  $total_amount += $total_balance;
                  $final_total_qty += $total_qty;
                  ?>
                  <tr class="pdf-header-2">
                    <td colspan="7"><b><?php echo 'Total '. $type; ?></b></td>
                    <td style="text-align: right"><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                    <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                    <td style="text-align: right"><b><?php //echo number_format($total_balance,'2','.',','); ?></b></td>
                  </tr>
                  <tr>
                    <td style="text-align: center" colspan="9"></td>
                  </tr>
                  <tr class="pdf-header-1">
                    <td colspan="7" styles="text-align: center"><b>Total </b></td>
                    <td style="text-align: right" ><b><u><?php echo number_format($final_total_qty,'2','.',','); ?></u></b></td>
                    <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                    <td style="text-align: right" ><b><u><?php //echo number_format($total_amount,'2','.',','); ?></u></b></td>
                  </tr>
                  <?php
                } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div><!-- /.box -->
  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
    <script>
    $(document).ready(function () {
      $('#table_report tbody tr td:last-child').addClass('remove');
    });
    </script>
