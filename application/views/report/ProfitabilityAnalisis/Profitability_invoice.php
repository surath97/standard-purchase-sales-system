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
        Profitability Analysis - By Invoice
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="8"
      data-table-export-name="Profitability Analysis - By Invoice From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Profitability Analysis - By Invoice<br>From - <?php echo $from ?> To - <?php echo $to ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="8"
      data-table-export-name="Profitability Analysis - By Invoice From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Profitability Analysis - By Invoice<br>From - <?php echo $from ?> To - <?php echo $to ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('Profitability_analisis_con/submit_invoice_summary'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2" style="width : 14%;">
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
                <div class="col-sm-2" style="width : 8%;">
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
                <div class="col-sm-2" style="width : 8%;">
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
                <!-- Search Box -->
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
                  <!--                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                -->                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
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
                  <th style="text-align: center " >Number</th>
                  <th style="text-align: center" >Date</th>
                  <th style="text-align: center" >Name</th>
                  <th style="text-align: center" >Amount</th>
                  <th style="text-align: center" >Gross Revenue</th>
                  <th style="text-align: center" >Cost</th>
                  <th style="text-align: center" >Gross Profit</th>
                  <th style="text-align: center" >%</th>
                  <th class="text-blue text-right remove" style="text-align: center" ><i class="fa fa-hand-o-up "></i></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 0;

                $type = '';
                $total_amount = 0;
                $total_Amount = 0;
                $cost_amount = 0;

                $previousType = '';




                if (!empty($table_data)) {
                  foreach ($table_data as $t_data) {

                    $i++;
                    $type = $t_data->serialNo;

                    if ($i == 1){  // Only For the First row
                      ?>
                      <tr>
                        <td colspan="8"></td>
                        <td class="remove"></td>
                      </tr>
                      <?php
                    }
                    IF($i>1){

                      $previousType = $table_data[($i - 2)]->serialNo;
                    }
                    if( ($previousType == $type) || ($i == 1) ){

                      //                                                   only 1st row total balance
                      //                                                    $total_balance += $t_data->Total;
                      $total_Amount += (float)str_replace(",","",number_format($t_data->total,5));
                      $cost_amount += (float)str_replace(",","",number_format($t_data->cost,5));



                      if($type!=""){
                        ?>
                        <tr>
                          <td  style="text-align: left" > <?php echo $t_data->serialNo; ?></td>
                          <td  style="text-align: center" > <?php echo $t_data->date; ?></td>
                          <td  style="text-align: left" ><?php echo $t_data->name; ?> </td>
                          <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                          <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                          <td  style="text-align: right" > <?php echo number_format($t_data->cost,'2','.',','); ?></td>
                          <td  style="text-align: right" > <?php echo number_format($t_data->total-$t_data->cost,'2','.',','); ?></td>
                          <td  style="text-align: right" > <?php echo number_format((($t_data->total-$t_data->cost)/$t_data->total)*100,'2','.',',').'%'; ?></td>
                          <td style="text-align: center" class="remove">
                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="view_report" value="view_report">
                            <input type="hidden" name="dates" value="All">
                            <input type="hidden" name="from" value="<?php echo $from; ?>">
                            <input type="hidden" name="to" value="<?php echo $to; ?>">
                            <input type="hidden" name="type"
                            value="<?php echo $t_data->typ; ?>">
                            <input type="hidden" name="serialNo"
                            value="<?php echo $t_data->serialNo; ?>">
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
                  }
                  else { // if new type
                    if($previousType!=""){
                      ?>
                      <?php
                      $total_Amount += (float)str_replace(",","",number_format($t_data->total,5));
                      $cost_amount += (float)str_replace(",","",number_format($t_data->cost,5));


                    }
                    ?>
                    <tr>
                      <td colspan="8"></td>
                      <td class="remove"></td>
                    </tr>

                    <?php
                    if($type!=""){ //add new line
                      ?>
                      <tr>
                        <td  style="text-align: left" > <?php echo $t_data->serialNo; ?></td>
                        <td  style="text-align: center" > <?php echo $t_data->date; ?></td>
                        <td  style="text-align: left" ><?php echo $t_data->name; ?> </td>
                        <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                        <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                        <td  style="text-align: right" > <?php echo number_format($t_data->cost,'2','.',','); ?></td>
                        <td  style="text-align: right" > <?php echo number_format($t_data->total-$t_data->cost,'2','.',','); ?></td>
                        <td  style="text-align: right;<?php if((($t_data->total-$t_data->cost)/$t_data->total)<0){?>background-color:#fd8f00;<?php }?>" > <?php echo number_format((($t_data->total-$t_data->cost)/$t_data->total)*100,'2','.',',').'%'; ?></td>
                          <td style="text-align: center" class="remove">

                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="view_report" value="view_report">
                            <input type="hidden" name="dates" value="All">
                            <input type="hidden" name="from" value="<?php echo $from; ?>">
                            <input type="hidden" name="to" value="<?php echo $to; ?>">
                            <input type="hidden" name="type"
                            value="<?php echo $t_data->typ; ?>">
                            <input type="hidden" name="serialNo"
                            value="<?php echo $t_data->serialNo; ?>">
                            <input type="hidden" name="filter"
                            value="<?php // echo $t_data->accountSubName;
                            ?>">
                            <button type="submit"
                            class="btn btn-link fa fa-hand-o-up"></button>
                          </form>

                        </td>
                      </tr>
                      <?php
                      continue;
                    }
                  }

                  ?>

                  <?php
                }



                ?>
                <tr>
                  <td colspan="8"></td>
                  <td class="remove"></td>
                </tr>
                <tr class="pdf-header-2">
                  <td colspan="3" styles="text-align: center"><b>Total </b></td>
                  <td style="text-align: right" ><b><u><?php echo number_format($total_Amount,'2','.',','); ?></u></b></td>
                  <td style="text-align: right" ><b><u><?php echo number_format($total_Amount,'2','.',','); ?></u></b></td>
                  <td style="text-align: right" ><b><u><?php echo number_format($cost_amount,'2','.',','); ?></u></b></td>
                  <td style="text-align: right" ><b><u><?php echo number_format($total_Amount-$cost_amount,'2','.',','); ?></u></b></td>
                  <td style="text-align: right" ><b><u><?php echo number_format((($total_Amount-$cost_amount)/$total_Amount)*100,'2','.',','); ?>%</u></b></td>
                  <td class="remove"></td>
                </tr>
                <?php
              }
              ?>
              <tr>
                <th colspan="8">Other Transactions</th>
                <th class="remove"></th>
              </tr>

              <?php
              $i = 0;

              $type = '';
              $total_amount2 = 0;
              $total_Amount2 = 0;
              $cost_amount2 = 0;

              $previousType = '';




              if (!empty($table_data2)) {
                foreach ($table_data2 as $t_data) {

                  $i++;
                  $type = $t_data->serialNo;

                  if ($i == 1){  // Only For the First row
                    ?>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td colspan="2"></td>

                      <td></td>
                      <td></td>
                      <td></td>
                      <td class="remove"></td>
                    </tr>
                    <?php
                  }
                  IF($i>1){

                    $previousType = $table_data[($i - 2)]->serialNo;
                  }
                  if( ($previousType == $type) || ($i == 1) ){

                    //                                                   only 1st row total balance
                    //                                                    $total_balance += $t_data->Total;
                    $total_Amount2 += (float)str_replace(",","",number_format($t_data->total,5));
                    $cost_amount2 += (float)str_replace(",","",number_format($t_data->cost,5));


                    if($type!=""){
                      ?>
                      <tr>
                        <td  style="text-align: left" > <?php echo $t_data->serialNo; ?></td>
                        <td  style="text-align: center" > <?php echo $t_data->date; ?></td>
                        <td  style="text-align: left" > <?php echo $t_data->typ; ?></td>

                        <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                        <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                        <td  style="text-align: right" > <?php echo number_format($t_data->cost,'2','.',','); ?></td>
                        <td  style="text-align: right" > <?php echo number_format($t_data->total-$t_data->cost,'2','.',','); ?></td>
                        <td  style="text-align: right" > <?php echo number_format((($t_data->total-$t_data->cost)/$t_data->total)*100,'2','.',',').'%'; ?></td>
                        <td style="text-align: center" class="remove">

                          <form
                          action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                          method="post" target="_blank">
                          <input type="hidden" name="view_report" value="view_report">
                          <input type="hidden" name="dates" value="All">
                          <input type="hidden" name="from" value="<?php echo $from; ?>">
                          <input type="hidden" name="to" value="<?php echo $to; ?>">
                          <input type="hidden" name="type"
                          value="<?php echo $t_data->typ; ?>">
                          <input type="hidden" name="serialNo"
                          value="<?php echo $t_data->serialNo; ?>">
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
                }
                else { // if new type
                  if($previousType!=""){
                    ?>
                    <?php
                    $total_Amount2 += (float)str_replace(",","",number_format($t_data->total,5));
                    $cost_amount2 += (float)str_replace(",","",number_format($t_data->cost,5));


                  }
                  ?>
                  <tr>
                    <td></td>
                    <td></td>
                    <td colspan="2"></td>

                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="remove"></td>
                  </tr>

                  <?php
                  if($type!=""){ //add new line
                    ?>
                    <tr>
                      <td  style="text-align: left" > <?php echo $t_data->serialNo; ?></td>
                      <td style="text-align: center" > <?php echo $t_data->date; ?></td>
                      <td style="text-align: left" > <?php echo $t_data->typ; ?></td>

                      <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                      <td  style="text-align: right" > <?php echo number_format($t_data->total,'2','.',','); ?></td>
                      <td  style="text-align: right" > <?php echo number_format($t_data->cost,'2','.',','); ?></td>
                      <td  style="text-align: right" > <?php echo number_format($t_data->total-$t_data->cost,'2','.',','); ?></td>
                      <td  style="text-align: right;<?php if((($t_data->total-$t_data->cost)/$t_data->total)<0){?>background-color:#fd8f00;<?php }?>" > <?php echo number_format((($t_data->total-$t_data->cost)/$t_data->total)*100,'2','.',',').'%'; ?></td>
                        <td style="text-align: center" class="remove">

                          <form
                          action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                          method="post" target="_blank">
                          <input type="hidden" name="view_report" value="view_report">
                          <input type="hidden" name="dates" value="All">
                          <input type="hidden" name="from" value="<?php echo $from; ?>">
                          <input type="hidden" name="to" value="<?php echo $to; ?>">
                          <input type="hidden" name="type"
                          value="<?php echo $t_data->typ; ?>">
                          <input type="hidden" name="serialNo"
                          value="<?php echo $t_data->serialNo; ?>">
                          <input type="hidden" name="filter"
                          value="<?php // echo $t_data->accountSubName;
                          ?>">
                          <button type="submit"
                          class="btn btn-link fa fa-hand-o-up"></button>
                        </form>

                      </td>
                    </tr>
                    <?php
                    continue;
                  }
                }

                ?>

                <?php
              }



              ?>
              <tr>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="2"></td>

                <td></td>
                <td></td>
                <td></td>
                <td class="remove"></td>
              </tr>
              <tr class="pdf-header-2">
                <td styles="text-align: center"><b>Total </b></td>
                <td colspan="2"></td>

                <td style="text-align: right" ><b><u><?php echo number_format($total_Amount2,'2','.',','); ?></u></b></td>
                <td style="text-align: right" ><b><u><?php echo number_format($total_Amount2,'2','.',','); ?></u></b></td>
                <td style="text-align: right" ><b><u><?php echo number_format($cost_amount2,'2','.',','); ?></u></b></td>
                <td style="text-align: right" ><b><u><?php echo number_format($total_Amount2-$cost_amount2,'2','.',','); ?></u></b></td>
                <td style="text-align: right" ><b><u><?php echo number_format((($total_Amount2-$cost_amount2)/$total_Amount2)*100,'2','.',','); ?>%</u></b></td>
                <td class="remove"></td>
              </tr>
              <?php
            }
            ?>

            <tr class="pdf-header-1">
              <td styles="text-align: center"><b>Final Total </b></td>
              <td colspan="2"></td>

              <td style="text-align: right" ><b><u><?php echo number_format($total_Amount+$total_Amount2,'2','.',','); ?></u></b></td>
              <td style="text-align: right" ><b><u><?php echo number_format($total_Amount+$total_Amount2,'2','.',','); ?></u></b></td>
              <td style="text-align: right" ><b><u><?php echo number_format($cost_amount+$cost_amount2,'2','.',','); ?></u></b></td>
              <td style="text-align: right" ><b><u><?php echo number_format(($total_Amount-$cost_amount)+($total_Amount2-$cost_amount2),'2','.',','); ?></u></b></td>
              <td style="text-align: right" ><b><u><?php echo number_format(((($total_Amount-$cost_amount)+($total_Amount2-$cost_amount2))/($total_Amount-$total_Amount2))*100,'2','.',','); ?>%</u></b></td>
              <td class="remove"></td>
            </tr>

          </tbody>
        </table>
      </div>
    </div>
  <!-- </div> -->

</div>
</div>
<div class="apnel-footer">
</div>
</div>

</section>
</div>
<script>
$(document).ready(function() {
  /*    $('#example1').DataTable( {
  ordering: false,

  scrollCollapse: true,
  paging: false,
  dom: 'Bfrtip',
  buttons: [
  {
  extend: 'excelHtml5',
  title: 'Profitability Analysis - By Invoice'
}, 'print'

]
} );*/
} );
</script>
