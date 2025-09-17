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
    <div class="col-sm-4">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Stock Aging Summary
      </h1>
    </div>
    <div class="col-sm-6 pull-right" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table="table_report" data-table-cols="6" data-table-export-name="Stock Aging Summary From - <?php echo $from;?> To - <?php echo $to;?>" data-table-export-heading="Stock Aging Summary | From - <?php echo $from;?> To - <?php echo $to;?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="6" data-table-export-name="Stock Aging Summary From - <?php echo $from;?> To - <?php echo $to;?>" data-table-export-heading="Stock Aging Summary | From - <?php echo $from;?> To - <?php echo $to;?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content">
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
            <form class="form-horizontal" action="<?php echo base_url('Stock_reports_con/stockAgingReportSummary'); ?>" method="post">
              <div class="panel-body">
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="dates" class="col-sm-4 control-label ">Dates:</label>
                    <div class="col-sm-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required" onchange="change_datePickers();">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="from" class="col-sm-4 control-label"> From:</label>
                    <div class="col-sm-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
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
                    <label for="to" class="col-sm-4 control-label"> To:</label>
                    <div class="col-sm-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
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
                </div>
              </div>
              <div class="box-footer hide">
                <div class="col-sm-4 btn-toolbar "></div>
                <div class="col-sm-12 btn-toolbar col-sm-offset-6">
                  <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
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
                    <th style="text-align:center;" >Item Name</th>
                    <th style="text-align:center;" >1-30</th>
                    <th style="text-align:center;" >31-60</th>
                    <th style="text-align:center;" >61-90</th>
                    <th style="text-align:center;" >>90</th>
                    <th style="text-align:center;" >Total</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $prevType	=	"No Data";
                  $aging1	=	0;
                  $aging2	=	0;
                  $aging3	=	0;
                  $aging4	=	0;
                  $agingt	=	0;
                  $onhand	=	0;
                  if (!empty($datalist)) {
                    $count = count($datalist);

                    $prevType	=	"";
                    $i			=	0;
                    $aging1	=	0;
                    $aging2	=	0;
                    $aging3	=	0;
                    $aging4	=	0;
                    $agingt	=	0;
                    $onhand	=	0;
                    foreach ($datalist as $t_data) {

                      if($i==0){
                        $onhand	=	$t_data->on_hand;
                        $prevType=$t_data->subName2;
                      }


                      if($prevType!=$t_data->subName2 AND $i!=0){
                        $onhand	=	$t_data->on_hand;

                        ?>

                        <tr>
                          <td ><b><?php echo $prevType; ?></b></td>
                          <td style="text-align:center;" ><?php echo $aging1; ?></td>
                          <td style="text-align:center;" ><?php echo $aging2; ?></td>
                          <td style="text-align:center;" ><?php echo $aging3; ?></td>
                          <td style="text-align:center;"><?php echo $aging4; ?></td>
                          <td style="text-align:center;"><?php echo $aging1+$aging2+$aging3+$aging4; ?></td>

                        </td>
                      </tr>

                      <?php
                      $aging1	=	0;
                      $aging2	=	0;
                      $aging3	=	0;
                      $aging4	=	0;
                      $agingt	=	0;
                      $prevType=$t_data->subName2;}


                      if($onhand!=0){
                        $num1	=	$onhand;

                        if($onhand>$t_data->totalQty){
                          $num2	=	$t_data->totalQty;
                        }else{
                          $num2	=	$onhand;
                        }

                        $now = time();
                        $your_date = strtotime($t_data->date);
                        $datediff = $now - $your_date;

                        $days	= floor($datediff / (60 * 60 * 24));

                        if($days<=30){
                          $aging1	+=	$num2;
                        }elseif($days<=60){
                          $aging2	+=	$num2;
                        }elseif($days<=90){
                          $aging3	+=	$num2;
                        }else{
                          $aging4	+=	$num2;
                        }
                        $onhand	=	$onhand-$num2;


                      }


                      ?>

                      <?php $i++;}} ?>
                      <tr>
                        <td ><b><?php echo $prevType; ?></b></td>
                        <td  style="text-align:center;"><?php echo $aging1; ?></td>
                        <td style="text-align:center;" ><?php echo $aging2; ?></td>
                        <td  style="text-align:center;"><?php echo $aging3; ?></td>
                        <td  style="text-align:center;"><?php echo $aging4; ?></td>
                        <td  style="text-align:center;"><?php echo $aging1+$aging2+$aging3+$aging4; ?></td>

                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div><!-- /.box-body -->
      <div class="apnel-footer">
        <!--Footer-->
      </div><!-- /.box-footer-->
    </div><!-- /.box -->

  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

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
