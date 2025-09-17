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
        Stock Valuation Summary
      </h1>
    </div>
    <div class="col-sm-6 pull-right" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="5" data-table-export-name="Stock Valuation Summary As Of <?php echo $to; echo (!empty($cus)? ' ('.$cus.')': '');?>" data-table-export-heading="Stock Valuation Summary As Of - <?php echo $to ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="5" data-table-export-name="Stock Valuation Summary As Of <?php echo $to ?>" data-table-export-heading="Stock Valuation Summary As Of - <?php echo $to ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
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
              <form class="form-horizontal" action="<?php echo base_url('Reports_con_8/submitReport'); ?>" method="post">
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-4 hide">
                    <div class="form-group">
                      <label for="from" class="col-sm-4 control-label"> From:</label>
                      <div class="col-sm-8 ">
                        <div class="input-group">
                          <input type="text" class="form-control date-picker required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                          <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div>
                        </div>
                        <?php echo form_error('from'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="to" class="col-sm-12"> To</label>
                      <div class="col-sm-12">
                        <div class="input-group">
                          <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                          <!-- <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div> -->
                        </div>
                        <?php echo form_error('to'); ?>
                      </div>
                    </div>
                  </div>
                  <!-- Item Category -->
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="cat" class="col-sm-12 ">Item Category</label>
                      <div class="col-sm-12">
                        <select name="catName"  id="catName" class="form-control selectize" >
                          <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                          <?php if(!empty($itemCat)){
                            foreach($itemCat as $cus){ ?>
                              <option value="<?php  echo $cus->catName; ?>"  <?php if($cus->catName == $cat ) {echo 'selected'; }?>  > <?php  echo $cus->catName; ?></option>
                            <?php } } ?>
                        </select>
                        <?php echo form_error('catName'); ?>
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


                  <!-- <div class="col-sm-3 pull-right hide">
                    <div class="">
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

                </div>
                <div class="box-footer hide">
                  <div class="col-sm-4 btn-toolbar "></div>
                  <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                    <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    <button type="button" onclick="tableToExcel('stockreport', 'stockreport', 'Stock Valuation Summary.xls');" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                    <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                    <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                  </div>
                </div><!-- /.box-footer -->
              </form>
            </div>
          </div>
          <div class="clearfix"></div>
          <!-- <div class="panel-body well"> -->
          <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
            <div class="">
              <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                <thead>
                  <th style="text-align: center" >Name</th>
                  <th style="text-align: center;width: 350px;" >Description</th>
                  <th style="text-align: center" >OnHand</th>
                  <th style="text-align: center" >AVG. Cost</th>
                  <th style="text-align: center" >Asset Value</th>
                  <th style="text-align: center;width:3%" ></th>
                </thead>
                <tbody>
                  <?php

                  if(count($table_data)==0){
                    // echo "<h4 style='color:red;'>No Details Found!</h4>";
                  }
                  else
                  {
                    $t_hand=0;
                    $t_tot=0;
                    foreach($names as $names)
                    {


                      $date=0;
                      $rate=0;
                      $qty=0;
                      $amount=0;
                      $onhand=0;
                      $asset=0;
                      $avg=0;
                      foreach($table_data as $data)
                      {
                        if($names->ItemName == $data->ItemName)
                        {
                          //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                          if($data->Type == 'GRN' OR $data->Type == 'WRITECHECK'  OR $data->Type == 'Stock Adjustment')
                          {
                            $rate = $data->Amount;
                            $qty  = $data->Quantity;
                            if($data->Type == 'Stock Adjustment'){
                              $amount= $rate;
                            }else{
                              $amount= $rate * $qty;
                            }
                            $onhand+=$qty;
                            $asset += $amount;
                            $avg = $asset / $onhand;
                            //echo "GRN____   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                          }
                          elseif($data->Type == 'ISSURT')
                          {
                            $rate = $avg;
                            $qty  = $data->Quantity;
                            $amount= $rate * $qty;
                            $onhand+=$qty;
                            $asset += $amount;

                          }
                          else//($data->Type == 'INVOICE')
                          {
                            $rate = $avg;//$data->Amount;
                            $qty  = $data->Quantity;
                            $amount= $rate * $qty;
                            $onhand-=$qty;
                            $asset -= $amount;
                          }
                        }
                        else
                        {
                          continue;
                        }
                      }
                      ?>
                      <tr class="new_class">
                        <td><?php echo $names->ItemName;?></td>
                        <td><?php echo $names->Description;?></td>
                        <td class="text-right"><?php echo $onhand;?></td>
                        <td class="text-right"><?php echo  number_format($avg,'2','.',',');?></td>
                        <td class="text-right"><?php echo number_format($asset,'2','.',',');?></td>
                        <td  class="text-blue text-right" style="text-align: center" ><form action="<?php echo base_url('Reports_con_9'); ?>" method="post" target="_blank">
                                <input type="hidden" name="view_report" value="view_report">
                                <input type="hidden" name="dates" value="All">
                                <input type="hidden" name="from" value="<?php echo $from; ?>">
                                <input type="hidden" name="to" value="<?php echo $to; ?>">
                                <input type="hidden" name="item" value="<?php echo $names->ItemName; ?>">
                                <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                              </form></td>
                      </tr>
                      <?php
                      $t_hand+=$onhand;
                      $t_tot +=$asset;

                    }?>
                    <tr class="pdf-header-1">
                      <th colspan="2">Total</th>
                      <th style="text-align: right;"><?php echo $t_hand;?></th>
                      <th style="text-align: right;"> </th>
                      <th style="text-align: right;"><?php echo number_format($t_tot   ,'2','.',',');?></th>
                    </tr>
                    <?php
                  }?>

                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div><!-- /.box -->

        <!--*************************end of creating your amazing application!********************-->
    </div><!-- /.box-body -->
    <div class="apnel-footer">
      <!--Footer-->
    </div><!-- /.box-footer-->
  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<a id="dlink"  style="display:none;"></a>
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
