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
        Collection Aging Summary
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="7"
      data-table-export-name="Collection Aging Summary  From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Collection Aging Summary <br>From - <?php echo $from ?> To - <?php echo $to ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="7"
      data-table-export-name="Collection Aging Summary  From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Collection Aging Summary <br>From - <?php echo $from ?> To - <?php echo $to ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('Collection_report_con/submitCollectionAgingSummaryReport'); ?>" method="post">
              <div class="panel-body">
                <div class="col-sm-3">

                  <div class="form-group">
                    <label for="dates" class="col-sm-4 control-label ">Dates</label>
                    <div class="col-sm-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required select2" >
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

              <div class="box-footer hide">
                <div class="col-sm-4 btn-toolbar "></div>
                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                  <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                  <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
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
                    <th style="text-align: center" >Name</th>
                    <th style="text-align: center" >Total</th>
                    <th style="text-align: center" >Current</th>
                    <th style="text-align: center" >1-30</th>
                    <th style="text-align: center" >31-60</th>
                    <th style="text-align: center" >61-90</th>
                    <th style="text-align: center" >>90</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 0;

                  $tot_current = 0;
                  $tot__1To30 = 0;
                  $tot__31To60 = 0;
                  $tot__61To90 = 0;
                  $tot__gt90  = 0;
                  $tot_total  = 0;

                  $count = count($table_data);

                  if (!empty($table_data)) {


                    for ( $i =0; $i<$count; $i++) {
                      $current = 0;
                      $_1To30 = 0;
                      $_31To60 = 0;
                      $_61To90 = 0;
                      $_gt90  = 0;
                      $total  = 0;
                      $customerName = $table_data[$i]->CustomerName;

                      //                                                echo $i .' - '.($i - 1) .' - '.$customerName.' - '.$table_data[($i - 1)]->CustomerName.'<br>';
                      if($i == 0 || $table_data[($i - 1)]->CustomerName != $table_data[$i]->CustomerName ){

                        //                                                    echo $i .' - '.($i - 1) .' - '.$customerName.' - '.$table_data[($i - 1)]->CustomerName.'<br>';
                        foreach ($table_data as $t_data) {
                          //                                                        echo $t_data->CustomerName;
                          if( $t_data->CustomerName == $customerName ){
                            if( $t_data->invPayAmy > 0 ){
                              //                                                          echo 'sdfsf '.$table_data[$i]->period.'<br>';
                              //                                                            $period = $table_data[$i]->period;
                              $period = $t_data->period;
                              //                                                            $finalTotalAmount = $t_data->finalTotalAmount;
                              //                                                            echo $finalTotalAmount;
                              //                                                            echo $period;

                              switch ($period) {

                                case 'Current':
                                $current += $t_data->invPayAmy;
                                break;
                                case '1 - 30':
                                $_1To30 += $t_data->invPayAmy;
                                break;
                                case '31 - 60':
                                $_31To60 += $t_data->invPayAmy;
                                break;
                                case '61 - 90':
                                //                                                                    print_r($t_data);
                                //                                                                    echo $period.' - '.$t_data->finalTotalAmount.'<br>';
                                $_61To90 += $t_data->invPayAmy;
                                break;
                                case '> 90':
                                $_gt90 += $t_data->invPayAmy;
                                break;
                              }
                            }
                          }
                        }
                        $total = $current + $_1To30 + $_31To60 + $_61To90 + $_gt90;

                        $tot_current += $current;
                        $tot__1To30 +=  $_1To30 ;
                        $tot__31To60 += $_31To60;
                        $tot__61To90 += $_61To90;
                        $tot__gt90  +=  $_gt90  ;
                        $tot_total  +=  $total  ;
                        ?>


                        <tr>
                          <td><b><?php echo $customerName; ?></b></td>
                          <td style="text-align: right"><?php echo number_format($total,'2','.',','); ?></td>
                          <td style="text-align: right"><?php echo number_format($current,'2','.',','); ?></td>
                          <td style="text-align: right"><?php echo number_format($_1To30,'2','.',','); ?></td>
                          <td style="text-align: right"><?php echo number_format($_31To60,'2','.',','); ?></td>
                          <td style="text-align: right"><?php echo number_format($_61To90,'2','.',','); ?></td>
                          <td style="text-align: right"><?php echo number_format($_gt90,'2','.',','); ?></td>
                        </tr>

                        <?php
                      }
                      //                                                $i++;
                    }
                    ?>
                    <tr class="pdf-header-1">
                      <td><b>Total</b></td>
                      <td style="text-align: right"><b><?php echo number_format($tot_total,'2','.',','); ?></b></td>
                      <td style="text-align: right"><b><?php echo number_format($tot_current,'2','.',','); ?></b></td>
                      <td style="text-align: right"><b><?php echo number_format($tot__1To30,'2','.',','); ?></b></td>
                      <td style="text-align: right"><b><?php echo number_format($tot__31To60,'2','.',','); ?></b></td>
                      <td style="text-align: right"><b><?php echo number_format($tot__61To90,'2','.',','); ?></b></td>
                      <td style="text-align: right"><b><?php echo number_format($tot__gt90,'2','.',','); ?></b></td>
                    </tr>

                    <?php
                  }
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

</section><!-- /.content -->
</div> <!-- /.content-wrapper -->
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
        title: 'Collection Aging Summary'
      }, 'print'

    ]
  } );
} );
</script>
