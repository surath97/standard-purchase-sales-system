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
        Slow Moving Items
      </h1>
    </div>
    <div class="col-sm-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="6"
      data-table-export-name="Slow Moving Items | From - <?php echo $from;?> To - <?php echo $to;?>"
      data-table-export-heading="Slow Moving Items From - <?php echo $from;?> To - <?php echo $to;?><br><?php echo !empty($numof) || !empty($limitNum)? '(': ''; echo !empty($limitNum) ? 'Number Of Items - '.$limitNum: '';?> <?php echo !empty($numof) ? 'Frequency - '.$numof: ''; ?> <?php echo !empty($numof) || !empty($limitNum)? ')': ''; ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="6" data-table-export-name="Slow Moving Items From - <?php echo $from;?> To - <?php echo $to;?>"
        data-table-export-heading="Slow Moving Items | From - <?php echo $from;?> To - <?php echo $to;?><br><?php echo !empty($numof) || !empty($limitNum)? '(': ''; echo !empty($limitNum) ? 'Number Of Items - '.$limitNum: '';?>
        <?php echo !empty($numof) ? 'Frequency - '.$numof: ''; ?>
        <?php echo !empty($numof) || !empty($limitNum)? ')': ''; ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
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
              <form class="form-horizontal" action="<?php echo base_url('Stock_reports_con/slowMovementReport'); ?>" method="post">
                <div class="box-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2" style="width : 14%;">
                    <div class="form-group">
                      <label for="dates" class="col-sm-12 ">Dates</label>
                      <div class="col-sm-12">
                        <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                          <?php foreach ($this->date_range_types as $value): ?>
                            <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'Today': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                          <?php endforeach; ?>
                        </select>
                        <?php echo form_error('dates'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2" style="width : 8%;">
                    <div class="form-group">
                      <label for="from" class="col-sm-12"> From </label>
                      <div class="col-sm-12 ">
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
                  <div class="col-sm-2" style="width : 8%;">
                    <div class="form-group">
                      <label for="to" class="col-sm-12"> To </label>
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
                  <div class="col-sm-3 hide">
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
                  <div class="col-sm-2" style="width : 8%;">
                    <div class="form-group">
                      <label for="acc" class="col-sm-12"> Frequency </label>
                      <div class="col-sm-12">
                        <input type="number" class="form-control text-right" name="numof" id="numof" value="<?php echo $numof; ?>" />
                        <?php echo form_error('numof'); ?>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-2" style="width : 8%;">
                    <div class="form-group">
                      <label for="acc" class="col-sm-12"> # items </label>
                      <div class="col-sm-12">
                        <input type="number" class="form-control text-right" name="limitNum" id="limitNum" value="<?php echo $limitNum; ?>" />
                        <?php echo form_error('numof'); ?>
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
                <div class="box-footer hide">
                  <div class="col-sm-4 btn-toolbar "></div>
                  <div class="col-sm-12 btn-toolbar col-sm-offset-6">
                    <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <button type="button" value="excel_report" name="excel_report" data-table="excel_tbl" data-table-cols="6"  data-table-landspace="0" data-table-export-name="Slow Moving Report"  data-table-export-heading="Slow Moving Report Between <?php echo $from;?> - <?php echo $to;?>" class="excel-export btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o "></i> Excel Report</button>
                    <button type="button" value="pdf_report" name="pdf_report" data-table="excel_tbl" data-table-cols="6"  data-table-landspace="0"  data-table-export-name="Slow Moving Report"  data-table-export-heading="Slow Moving Report Between <?php echo $from;?> - <?php echo $to;?>" class="pdf-export btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o "></i> PDF Report</button>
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
                    <tr>
                      <th style="text-align:center;" >Item Name</th>
                      <th style="text-align:center;" >Description</th>
                      <th style="text-align:center;" >Sales</th>
                      <th style="text-align:center;" >OnHand</th>
                      <th style="text-align:center;" >Last Invoice</th>
                      <th style="text-align:center;" >Unit</th>
                      <th hidden style="text-align: center;" ></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if (!empty($datalist)) {
                      $count = count($datalist);

                      foreach ($datalist as $t_data) {
                        ?>
                        <tr>
                          <td ><b><?php echo $t_data['item']; ?></b></td>
                          <td ><?php echo $t_data['perDescription']; ?></td>
                          <td style="text-align:right;" ><?php echo $t_data['actual_sales_qty']; ?></td>
                          <td style="text-align:right;" ><?php echo $t_data['actual_on_hand']; ?></td>
                          <td style="text-align:center;" ><?php echo $t_data['date']; ?></td>
                          <td style="text-align:left;" ><?php echo $t_data['unitOfMesher']; ?></td>
                          <td hidden class="text-blue text-right"  style="text-align: center" ><i class="fa fa-hand-o-up "></i></td>
                        </td>
                      </tr>
                    <?php }} ?>
                  </tbody>
                </table>
              </div>
            </div>
          <!-- </div> -->

        </div>
      </div><!-- /.box-body -->
      <div class="apnel-footer">
        <!--Footer-->
      </div><!-- /.box-footer-->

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
