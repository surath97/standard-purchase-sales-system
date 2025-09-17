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
        Item Profitability
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="0" data-table="table_report" data-table-cols="5"
      data-table-export-name="Item Profitability From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Item Profitability<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="5"
      data-table-export-name="Item Profitability From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Item Profitability<br>From - <?php echo $from ?> To - <?php echo $to ?>
      <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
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
            <form class="form-horizontal" action="" method="post">
              <div class="panel-body">
                <div class="col-sm-3">

                  <div class="form-group">
                    <label for="from" class="col-sm-4 control-label"> Filter</label>

                    <div class="col-sm-8 no-padding">
                      <select name="dates" id="erp_date_range_category_select" class="form-control required select2" >
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">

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
                <div class="col-sm-3">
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
                <div class="col-md-3">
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
              </div>
              <!-- /.box-body -->


              <!-- /.box-body -->


              <div class="box-footer hide">
                <div class="col-sm-4 btn-toolbar "></div>
                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                  <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                  <!--<button type="submit" disabled value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                  <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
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
                    <th style="text-align: center" >Item</th>
                    <th style="text-align: center;" >Act. Cost</th>
                    <th style="text-align: center" >Act. Revenue</th>
                    <th style="text-align: center" >(LKR) Diff</th>
                    <th style="text-align: center" >(%) Diff</th>
                  </tr>
                </thead>
                <tbody>

                  <?php
                  /*  echo "<pre>";
                  print_r($table_data);
                  echo "</pre>";*/

                  $prevItem   =   $table_data[0]->ItemName;
                  $actualCost =   0;
                  $avgCost    =   0;
                  $actualRev  =   0;
                  $amount     =   0;
                  $qty        =   0;
                  $avg        =   0;
                  $final_tot1 =   0;
                  $final_tot2 =   0;

                  foreach($table_data as $row){
                    if($row->Status=="yes"){
                      if($prevItem!=$row->ItemName){
                        if($actualRev>0 OR $actualCost>0 ){
                          ?>

                          <tr>
                            <td style="text-align: left" ><b><?php echo $prevItem;?></b></td>
                            <td style="text-align: right;" ><?php echo number_format($actualCost,2);?></td>
                            <td style="text-align: right" ><?php echo number_format($actualRev,2);?></td>
                            <td style="text-align: right" ><?php echo number_format($actualRev-$actualCost,2);?></td>
                            <td style="text-align: right" ><?php echo number_format((($actualRev-$actualCost)/$actualCost)*100,2);?> %</td>
                          </tr>

                        <?php   }
                        $prevItem=$row->ItemName;
                        $actualCost =   0;
                        $avgCost    =   0;
                        $actualRev  =   0;
                        $amount     =   0;
                        $qty        =   0;
                        $avg        =   0;
                      }

                      if($row->Type=="GRN" OR $row->Type=="WRITECHECK"){
                        $avg         =  ($amount)/$qty;

                        $amount +=   $row->Amount*$row->Quantity;
                        $qty    +=   $row->Quantity;

                        /*   $actualCost  -=   $row->Amount * $row->Quantity;
                        $actualRev   -=   $row->Amount * $row->Quantity;
                        */


                      }else if($row->Type=="GRNRT"){
                        $avg         =  ($amount)/$qty;

                        $amount -=   $row->Amount*$row->Quantity;
                        $qty    -=   $row->Quantity;

                        /*     $actualCost  +=   $row->Amount * $row->Quantity;
                        $actualRev   +=   $row->Amount * $row->Quantity;*/

                      }else if($row->Type=="INVOICE" OR $row->Type=="ISSU" OR $row->Type=="Cash Sales"){
                        $avg         =  ($amount)/$qty;

                        $amount     -=   $avg*$row->Quantity;
                        $qty        -=   $row->Quantity;

                        $actualCost  +=   $avg * $row->Quantity;
                        $actualRev   +=   $row->Amount * $row->Quantity;

                        $final_tot1  +=   $avg * $row->Quantity;
                        $final_tot2   +=   $row->Amount * $row->Quantity;

                      }else if($row->Type=="ISSURT"){

                        $avg         =  ($amount)/$qty;

                        $amount +=   $avg*$row->Quantity;
                        $qty    +=   $row->Quantity;

                        $actualCost  -=   $avg * $row->Quantity;
                        $actualRev   -=   $row->Amount * $row->Quantity;

                        $final_tot1  -=   $avg * $row->Quantity;
                        $final_tot2   -=   $row->Amount * $row->Quantity;

                      }

                      ?>


                      <?php
                    }
                  }

                  ?>

                  <tr class="pdf-header-1">
                    <td style="text-align: left" ><b>Final Total</b></td>
                    <td style="text-align: right;" ><b><?php echo number_format($final_tot1,2);?></b></td>
                    <td style="text-align: right" ><b><?php echo number_format($final_tot2,2);?></b></td>
                    <td style="text-align: right" ><b><?php echo number_format($final_tot2-$final_tot1,2);?></b></td>
                    <td style="text-align: right" ><b><?php echo number_format((($final_tot2-$final_tot1)/$final_tot1)*100,2);?> %</b></td>
                  </tr>


                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
    <div class="apnel-footer">
    </div>
  </div>
</section>
</div>

<script>
$(document).ready(function() {
  $('#example1').DataTable( {
    ordering: false,

    scrollCollapse: true,
    paging: false,
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        title: ' Item Profitability'
      }, 'print'

    ]
  } );
} );
</script>
