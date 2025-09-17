<!-- Content Wrapper. Contains page content -->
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
    .col-sm-3
    {
      width: 17.5%;
      padding: 0px 3px 0px 0px;
      *width: 17.5%;
    } 
  }
  @media (min-width: 992px) {
    .col-sm-2
    {
      width: 14%;
      padding: 0px 3px 0px 0px;
      *width: 14%;
    } 
  }
  @media (min-width: 992px) {
    .col-sm-1
    {
      width: 8%;
      padding: 0px 3px 0px 0px;
      *width: 8%;
    } 
  }
</style>
<div class="content-wrapper">
  <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Open PO Detail 
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;"  data-table-landspace="1" data-table="table_report" data-table-cols="8"
      data-table-export-name="Open PO Detail Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Open PO Detail Report<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($stat) ? '(Status - '.strtoupper($stat).')': '');?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="8"
      data-table-export-name="Open PO Detail Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Open PO Detail Report<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($stat) ? '(Status - '.strtoupper($stat).')': '');?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;"  class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
            <form class="form-horizontal" action="<?php echo base_url('Open_reports_con/open_po_detail'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Dates</label>
                    <div class="col-sm-12">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required select2" >
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'Today': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-1">
                  <div class="form-group">
                    <label for="from" class="col-sm-12"> From </label>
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
                <div class="col-sm-1">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> To </label>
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
                <div class="col-md-2 hide">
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
                    <label for="from" class="col-sm-12"> Vendor </label>
                    <div class="col-sm-12">
                      <select class="form-control " name="vendorName" id="vendorName">
                        <option value=""  <?php if($vend == 'All')echo 'selected'; ?>> All</option>
                        <?php foreach($vendorList as $ven){ ?>
                          <option value="<?php echo $ven->venderName ?>" <?php if($vend == $ven->venderName)echo 'selected'; ?>><?php echo $ven->venderName ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <?php echo form_error('from'); ?>

                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="from" class="col-sm-12"> Status </label>
                    <div class="col-sm-12">
                      <select class="form-control " name="status" id="status">
                        <option value="" <?php if($stat == 'All')echo 'selected'; ?>> All</option>
                        <option value="open" <?php if($stat == 'open')echo 'selected'; ?>>Open</option>
                        <option value="close"  <?php if($stat == 'close')echo 'selected'; ?>>Close</option>
                      </select>
                    </div>
                    <?php echo form_error('from'); ?>

                  </div>
                </div>
                <!-- Search bar -->
                <div class="col-sm-3 pull-right">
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
                  <button type="button" onclick="tableToExcel('report_tbl', 'report_tbl', 'Open PO Detail Report.xls')"  value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                  <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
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
                    <th class="text-center">PO Number</th>
                    <th class="text-center">PO Date</th>
                    <th class="text-center">Vendor Name</th>
                    <th class="text-center">Item</th>
                    <th class="text-center">Site</th>
                    <th class="text-center">Class</th>
                    <th class="text-center">PO Qty</th>
                    <th class="text-center">Received Qty</th>
                    <th class="text-center">Balance Qty</th>
                    <th style="text-align: center" ></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $total_qty = 0;
                  $total_received_qty = 0;
                  $total_balanced = 0;
                  $balance=0;
                  $last_po  = '';
                  $first_entry  = true;
                  $last_tot_qty = 0;
                  $last_trans_qty = 0;

                  if (!empty($table_data)) {
                    foreach ($table_data as $t_data) {
                      //if($t_data->reject_status == 'No'){
                        $balance = ($t_data->total_qty-$t_data->transfered_qty);
                     // }else{
                      //  $balance = 0;
                      //}

                        if($t_data->serialNo!=$last_po){
                          if(!$first_entry){
                            ?>
                            <tr>
                              <td colspan="6" style="font-weight:bold"> Total</td>
                              <td style="text-align: right;font-weight:bold"> <?php echo number_format($last_tot_qty,'2','.',','); ?></td>
                              <td style="text-align: right;font-weight:bold"> <?php echo number_format($last_trans_qty,'2','.',','); ?></td>
                              <td style="text-align: right;font-weight:bold"> <?php echo number_format($last_tot_qty-$last_trans_qty,'2','.',','); ?></td>
                            </tr> 

                            <?php
                            $last_tot_qty = 0;
                            $last_trans_qty = 0;
                          }
                          ?>
                          <tr>
                            <td colspan="9" style="font-weight:bold"> <?php echo $t_data->serialNo; ?></td>
                          </tr> 

                          <?php
                          $last_po  = $t_data->serialNo;
                          $first_entry  = false;
                        }
                      ?>
                      <tr>
                        <td> <?php //echo $t_data->serialNo; ?></td>
                        <td style="text-align: center"> <?php echo $t_data->date; ?></td>
                        <td><?php echo $t_data->cusName; ?></td>
                        <td><?php echo $t_data->item; ?></td>
                        <td><?php echo $t_data->site; ?></td>
                        <td><?php echo $t_data->class; ?></td>
                        <td style="text-align: right"><?php echo number_format($t_data->total_qty,'2','.',','); ?></td>
                        <td style="text-align: right"><?php echo number_format($t_data->transfered_qty,'2','.',','); ?></td>
                        <td style="text-align: right"><?php echo number_format($balance,'2','.',','); ?></td>
                        <form action="<?php echo base_url('Transaction_acc_con/select_serial'); ?>" target='_blank' method="post">
                      <td  class="text-blue text-right"  style="text-align: center" > <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                        <input type='hidden' name='serial' id='serial' value='<?php echo $t_data->serialNo; ?>'>
                        <input type='hidden' name='type' id='type' value='purchase_order'>
                        </td>
                        </form>
                      </tr>
                      <?php
                      $total_amount += $t_data->total_qty;
                      $total_received_qty+=$t_data->transfered_qty;

                      $last_tot_qty += $t_data->total_qty;
                      $last_trans_qty+=$t_data->transfered_qty;
                      //                                                $total_balanced+=$t_data->total_qty-$t_data->transfered_qty;
                      $total_balanced+=$balance;

                    }
                    if(!$first_entry){
                            ?>
                      <tr>
                        <td colspan="6" style="font-weight:bold"> Total</td>
                        <td style="text-align: right;font-weight:bold"> <?php echo number_format($last_tot_qty,'2','.',','); ?></td>
                        <td style="text-align: right;font-weight:bold"> <?php echo number_format($last_trans_qty,'2','.',','); ?></td>
                        <td style="text-align: right;font-weight:bold"> <?php echo number_format($last_tot_qty-$last_trans_qty,'2','.',','); ?></td>
                      </tr> 

                      <?php
                      $last_tot_qty = 0;
                      $last_trans_qty = 0;
                    }
                    ?>
                    <tr>
                      <td style="text-align: center" colspan="7"></td>
                    </tr>
                    <tr class="pdf-header-1">
                      <td styles="text-align: center" colspan="6"><b>Total </b></td>
                      <td style="text-align: right" ><b><?php echo number_format($total_amount,'2','.',','); ?></b></td>
                      <td style="text-align: right" ><b><?php echo number_format($total_received_qty,'2','.',','); ?></b></td>
                      <td style="text-align: right" ><b><?php echo number_format($total_balanced,'2','.',','); ?></b></td>
                    </tr>
                    <?php
                  } ?>
                </tbody>
              </table>
            </div>
          </div>
      </div>
    <div class="apnel-footer"></div>
</section>
</div>

<a id="dlink"></a>
<script>
window.onload=function () {
  $(".selectize").select2();
}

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
