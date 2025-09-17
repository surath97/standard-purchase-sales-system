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
        Open Purchase Request Report
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="0" data-table="table_report" data-table-cols="2"
      data-table-export-name="Open Purchase Request Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Open Purchase Request Report<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($stat) ? '(Status - '.strtoupper($stat).')': '');?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="2"
      data-table-export-name="Open Purchase Request Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Open Purchase Request Report<br>From - <?php echo $from ?> To - <?php echo $to ?>
      <?php echo (!empty($stat) ? '(Status - '.strtoupper($stat).')': '');?>"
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
      <form class="form-horizontal" action="<?php echo base_url('Report_three/submitOpenPurchaseRequestReport'); ?>" method="post">
        <div class="">
          <div class="">
            <div class="">
              <div class="panel-body">
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="dates" class="col-sm-4 control-label ">Dates</label>
                    <div class="col-sm-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required" onchange="//change_datePickers();">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="from" class="col-sm-4 control-label"> From: </label>
                    <div class="col-sm-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerFrom required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="to" class="col-sm-4 control-label"> To: </label>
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
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="vendeorName" class="col-sm-4 control-label ">Vendor</label>
                    <div class="col-sm-8 no-padding">
                      <select name="vendeorName"  id="vendeorName" class="form-control required" onchange="">
                        <option value="All" <?php if($vend==''){echo 'selected';} ?>>All</option>
                        <?php foreach($vendorList as $ven){ ?>
                          <option value="<?php echo $ven->venderName ?>" <?php if($vend==$ven->venderName){ echo 'selected';} ?>><?php echo $ven->venderName ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="status" class="col-sm-4 control-label ">Status</label>
                    <div class="col-sm-8 no-padding">
                      <select name="status"  id="status" class="form-control required" onchange="">
                        <option value="" <?php if($stat==''){ echo 'selected';}?>>All</option>
                        <option value="open" <?php if($stat=='open'){ echo 'selected';}?>>Open</option>
                        <option value="closed" <?php if($stat=='closed'){ echo 'selected';}?>>Closed</option>
                      </select>
                    </div>
                  </div>
                </div>


              </div>

              <!-- /.box-body -->

              <div class="box-footer hide">
                <div class="col-sm-4 btn-toolbar ">




                </div>
                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                  <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                  <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                  <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                </div>
              </div><!-- /.box-footer -->

              <!--<hr>-->
            </div>
          </div>
          <div class="">
            <div class="panel-body well">
              <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
                <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                  <thead>
                    <tr>
                      <th>PR No</th>
                      <th style="text-align: center">Date</th>
                      <th>Vendor Name</th>
                      <th style="text-align: right">Total Value</th>
                      <th style="text-align: right">Received Value</th>
                      <th style="text-align: right">Balance </th>
                      <th style="text-align: right" class="remove">Action </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $r=0;
                    if (!empty($table_data)) {
                      $total_amount = 0;
                      $totalReceived = 0;
                      $totalValue = 0;
                      foreach ($table_data as $t_data) {
                        $total_po = 0;
                        $balance = 0;
                        $status2 = '';


                        foreach($total as $tdata){
                          if($t_data->serialNo == $tdata->prID){
                            //     echo 't';
                            $total_po = $total_po + $tdata->total;
                            $balance = $t_data->totalAmount4 - $total_po;

                            if($balance == 0){
                              $status2 = 'closed';
                            }else{
                              $status2 = 'open';
                            }



                          }else{
                            //                                                    $total_po = 0;
                            //                                                    $balance=0;
                          }

                        }

                        ?>
                        <?php if($status==('' || NULL)){ ?>
                          <tr class="">
                            <td  style="text-align: center"><?php echo $t_data->serialNo; ?></td>
                              <td style="text-align: center"><?php echo $t_data->date; ?></td>
                              <td><?php echo $t_data->cusName; ?></td>
                              <td style="text-align: right"><?php echo number_format($t_data->totalAmount4, '2', '.', ','); ?></td>
                              <td style="text-align: right"><?php echo number_format($total_po, '2', '.', ','); ?></td>
                              <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('Purches_requsisition_Control/selectUpdate') . '/' . $t_data->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                <input name="<?php 'totalPO' .$t ?>" type="hidden" value="<?php echo $total_po ?>"/>
                                <input name="<?php 'balance' .$t ?>" type="hidden" value="<?php echo $balance ?>"/>
                              </td>
                            </tr> <?php }?><?php
                            $total_amount += $t_data->Amount;
                            //    $totalReceived+=$total_po;
                            $totalReceived+=$total_po;
                            $totalValue+=$t_data->totalAmount4;
                            if($status == 'closed'){
                              $total_amount = 0;
                            }else{
                              $total_amount+=$balance;
                            }

                          }// end of for loop
                          ?>
                          <tr class="pdf-header-1">
                            <td style="text-align: center"><b>Total</b></td>
                            <td style="text-align: center" colspan="2"></td>
                            <td style="text-align: right" ><b><?php  echo number_format($totalValue, '2', '.', ','); ?></td>
                              <td style="text-align: right" ><b><?php  echo number_format($totalReceived, '2', '.', ','); ?></td>
                                <td style="text-align: right" ><b><?php  echo number_format($total_amount, '2', '.', ','); ?></td>
                                  <td style="text-align: left" colspan="1"></b></td>
                                </tr>
                            <?php }
                            ?>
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
  </form>
</section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
$(document).ready(function() {
  $('#table_report tbody tr td:last-child').addClass('remove');
});
</script>
