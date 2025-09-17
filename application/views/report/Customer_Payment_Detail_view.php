<!-- Content Wrapper. Contains page content -->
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
        Customer Payment Detail
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="10"
      data-table-export-name="Customer Payment Detail From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Customer Payment Detail<br>From - <?php echo $from ?> To - <?php echo $to ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="10"
      data-table-export-name="Customer Payment Detail From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Customer Payment Detail<br>From - <?php echo $from ?> To - <?php echo $to ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('Report_con_6/submit_Customer_Payment_Detail'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Dates</label>
                    <div class="col-sm-12">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required select2" >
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
                    <label for="to" class="col-sm-12"> Cheque Date</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required" value="<?php echo $chdate; ?>" data-date-format="yyyy-mm-dd"  name="chdate" id="chdate" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="from" class="col-sm-12">Name</label>
                    <div class="col-sm-12">
                      <select name="customer"  id="customer" class="form-control required select2"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($customers) ){
                          foreach($customers as $cus){ ?>
                            <option value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer )echo 'selected'; ?>> <?php  echo $cus->cusName; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('customer'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="to" class="col-sm-12">Bank</label>
                    <div class="col-sm-12">
                      <select name="bank"  id="bank" class="form-control required select2"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($Banks) ){
                          foreach($Banks as $ban){ ?>
                            <option value="<?php  echo $ban->bankName; ?>" <?php if($ban->bankName == $bank )echo 'selected'; ?>  > <?php  echo $ban->bankName; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('customer'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="to" class="col-sm-12">Rep</label>
                    <div class="col-sm-12">
                      <select name="rep"  id="rep" class="form-control required select2">
                        <option value="All" >All</option>
                        <option value="Unclassified" <?php if($rep == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                        <?php if(!empty($RepList) ){
                          foreach($RepList as $val){ ?>
                            <option value="<?php  echo $val->cusInitial; ?>" <?php if($val->cusInitial == $rep )echo 'selected'; ?>  > <?php  echo $val->cusName; ?></option>
                          <?php } }?>
                        </select>
                        <?php echo form_error('customer'); ?>
                      </div>
                    </div>
                  </div>
                   <!-- search bar -->
                   <div class="col-sm-2">
                        <div class="form-group">
                            <label for="to" class="col-sm-12"> Search</label>
                            <div class="col-sm-12">
                                <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                                <!-- <div class="input-group-addon">
                                    <i class="fa fa-search"></i>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>

                    <!--/.box-body-->


                    <div class="box-footer hide">
                      <div class="col-sm-4 btn-toolbar "></div>
                      <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                        <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                        <button type="button" onclick="tableToExcel('cpdr', 'cpdr', 'Customer Payment Detail.xls')" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                        <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                      </div>
                    </div><!-- /.box-footer -->
                  </form>
                  <!--<hr>-->
                </div>
              </div>
              <div class="clearfix"></div>
              <!-- <div class="panel-body well"> -->
                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
                  <div class="">
                    <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                      <thead>
                        <tr>
                          <th style=" text-align: center " >Transaction No</th>
                          <th style=" text-align: center" >Transaction Date</th>
                          <th style=" text-align: center" >Payment Method</th>
                          <th style=" text-align: center" >Received from</th>
                          <th style=" text-align: center" >Bank</th>
                          <th style=" text-align: center" class="remove" >Class</th>
                          <th style=" text-align: center" >Site</th>
                          <th style=" text-align: center">Rep</th>
                          <th style=" text-align: center">Cheque No</th>
                          <th style=" text-align: center">Cheque Date</th>
                          <th style=" text-align: center">Amount</th>
                          <th style="text-align: center" ></th>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;

                          $type = '';
                          $total_amount = 0;
                          $total_balance = 0;
                          $previousType = '';




                          if (!empty($table_data)) {
                            foreach ($table_data as $t_data) {

                              $i++;
                              $type = $t_data->TransactionNo;
                              //                                                $Date = $t_data->Date;

                              if ($i == 1){  // Only For the First row
                                ?>
                                <!--                                                        <tr>
                                <td style="text-align: center"><?php echo $type; ?></td>
                                <td style="text-align: center"><?php echo $Date; ?></td>
                                <td colspan="7"></td>
                              </tr>-->
                              <?php
                              //                                                    continue;
                            }// end of first column


                            // for other rows
                            IF($i>1){ // new add ------**

                              $previousType = $table_data[($i - 2)]->TransactionNo;
                            }
                            //                                                echo '$previousType='.($i-1).' '.$previousType;
                            if( ($previousType == $type) || ($i == 1) ){



                              $total_balance += $t_data->Amount;

                              //                                                     $Credit_balance += $t_data->Credit;

                              //
                              if($type!=""){
                                ?>
                                <!--all rows data view row reject one data set // allowed another data set-->
                                <tr>
                                  <td  style="text-align: left" > <?php echo $t_data->TransactionNo;  ?></td>
                                  <td  style="text-align: center" > <?php echo $t_data->TransactionDate; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->PaymentMethod; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->ReceivedFrom; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->DepositAC; ?></td>
                                  <td  style="text-align: left" class="remove" > <?php echo $t_data->Class; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->Site; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->Rep; ?></td>
                                  <td  style="text-align: right" > <?php echo $t_data->ChequeNo; ?></td>
                                  <td  style="text-align: center" > <?php echo $t_data->ChequeDate; ?></td>
                                  <td  style="text-align: right" ><b> <?php echo number_format($t_data->Amount,'2','.',','); ?></b></td>
                                  <td  class="text-blue text-right"  style="text-align: center" ><form target='_blank' action='<?php echo base_url("Transaction_con/select_id");?>' method='post'><button class="btn btn-link fa fa-hand-o-up "></button><input type='hidden' name='serial' id='serial' value='<?php echo $t_data->TransactionNo;?>'><input type='hidden' name='type' id='type' value='Customer payment'></form></td>
                                </tr>
                                <?php
                              }

                            }
                            else { // if new type
                              if($previousType!=""){
                                //                                 --------- over one recode end type total
                                ?>
                                <?php
                                //                                                            echo "<pre>";
                                //                                                            print_r($t_data);
                                //                                                            ?>
                                <!--                                                         <tr>
                                <td colspan="6"></td>
                                <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                              </tr>-->
                              <?php

                              $total_amount += $total_balance;
                              $total_balance = 0;
                              $total_balance +=$t_data->Amount;

                            }
                            ?>
                            <!--                                                        <tr>
                            <td style="text-align: center" ><?php echo $type; ?></td>
                            <td style="text-align: center" ><?php echo $Date; ?></td>
                            <td colspan="7"></td>
                          </tr>-->
                          <!--
                          <?php
                          if($type!=""){ //add new line
                          ?>
                          <!--  1< reult set frist row result set-->

                          <tr>
                            <td  style="text-align: left" > <?php echo $t_data->TransactionNo;  ?></td>
                            <td  style="text-align: center" > <?php echo $t_data->TransactionDate; ?></td>
                            <td  style="text-align: left" > <?php echo $t_data->PaymentMethod; ?></td>
                            <td  style="text-align: left" > <?php echo $t_data->ReceivedFrom; ?></td>
                            <td  style="text-align: left" > <?php echo $t_data->DepositAC; ?></td>
                            <td  style="text-align: left" class="remove" > <?php echo $t_data->Class; ?></td>
                            <td  style="text-align: left" > <?php echo $t_data->Site; ?></td>
                            <td  style="text-align: left" > <?php echo $t_data->Rep; ?></td>
                            <td  style="text-align: right" > <?php echo $t_data->ChequeNo; ?></td>
                            <td  style="text-align: center" > <?php echo $t_data->ChequeDate; ?></td>
                            <td  style="text-align: right" ><b> <?php echo number_format($t_data->Amount,'2','.',','); ?></b></td>
                            <td  class="text-blue text-right"  style="text-align: center" ><form target='_blank' action='<?php echo base_url("Transaction_con/select_id");?>' method='post'><button class="btn btn-link fa fa-hand-o-up "></button><input type='hidden' name='serial' id='serial' value='<?php echo $t_data->TransactionNo;?>'><input type='hidden' name='type' id='type' value='Customer payment'></form></td>
                                
                          </tr>

                          <?php
                          continue;
                          //                                                    break;
                        }
                      }

                      ?>

                      <?php


                    } // end of for loop



                    // $total_NBT += $NBT_balance;


                    $total_amount += $total_balance;




                    ?>
                    <!--last data set last row  total amount-->


                    <!--                                                            <tr>
                    <td colspan="6"></td>
                    <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                  </tr>-->
                  <!-- external row -->

                  <!--all  recode totals----->
                  <tr class="pdf-header-1">
                    <td colspan="9"><b>Total</b></td>
                    <td class="remove"></td>
                    <td style="border-top:2px solid #000; border-bottom:2px solid #000; text-align: right" ><b><?php echo number_format($total_amount,'2','.',','); ?></b></td>
                  </tr>
                  <?php
                } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    <!--*************************end of creating your amazing application!********************-->
    </div><!-- /.box-body -->
    <div class="apnel-footer">
      <!--Footer-->
    </div><!-- /.box-footer-->

  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<a id="dlink" style="display:none;"></a>

<script>
var tableToExcel = (function () {
  var uri = 'data:application/vnd.ms-excel;base64,'
  , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
  , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
  , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
  return function (table, name, filename) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }

    document.getElementById("dlink").href = uri + base64(format(template, ctx));
    document.getElementById("dlink").download = filename;
    document.getElementById("dlink").click();

  }
})()
</script>
